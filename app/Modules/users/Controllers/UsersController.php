<?php

namespace App\Modules\Users\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LoginController;
use App\Http\Requests\profileEditRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\faq\Models\Faq;
use App\Modules\Files\Controllers\FilesController;
use App\Modules\Payment\Models\BankBranch;
use App\Modules\Pilgrim\Models\Notification;
use App\Modules\Settings\Models\Agency;
use App\Modules\Settings\Models\Bank;
use App\Modules\Users\Models\FailedLogin;
use App\Modules\Users\Models\SbDistricts;
use App\Modules\Users\Models\UsersModelEditable;
use App\Modules\Users\Models\UsersModel;
use App\Modules\Users\Models\UserTypes;
use App\Modules\Users\Models\UserLogs;
use App\Modules\Users\Models\Uisc;
use App\Modules\Users\Models\AreaInfo;
use Carbon\Carbon;
use DB;
use Hash;
use Illuminate\Http\Request AS Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use yajra\Datatables\Datatables;

class UsersController extends Controller
{

    public $email_sender_add = 'prp@hajj.gov.bd';

    public function __construct()
    {
        if (Session::has('lang'))
            \App::setLocale(Session::get('lang'));

        set_time_limit(-1);
        $email_user = ENV('MAIL_USERNAME', 'prp@hajj.gov.bd');
        $this->email_sender_add = ENV('MAIL_FROM', $email_user);
    }

    public function getRowDetailsData(UsersModel $user)
    {
        $mode = ACL::getAccsessRight('user', 'V');
        $userList = $user->getUserList();
        return Datatables::of($userList)
            ->addColumn('action', function ($userList) use ($mode) {
                if ($mode) {
                    if (Auth::user()->user_type == '1x101' && !empty($userList->login_token)) {
                        $force_log_out_btn = '<a href="' . url('/users/force-logout/' . Encryption::encodeId($userList->id)) .
                            '" class="btn btn-xs btn-danger" ><i class="fa fa-sign-out"></i> Force Log out</a>';
                    } else {
                        $force_log_out_btn = '';
                    }

                    return '<a href="' . url('users/view/' . Encryption::encodeId($userList->id)) . '" class="btn btn-xs btn-primary open" ><i class="fa fa-folder-open-o"></i> Open</a>'
                    . ' ' . $force_log_out_btn;
                } else
                    return '';
            })
            ->editColumn('user_first_login', '{!! CommonFunction::showDate($user_first_login) !!}')
            ->editColumn('user_status', function ($userList) {
                if ($userList->user_status == 'inactive') {
                    $activate = 'class="text-danger" ';
                } else {
                    $activate = 'class="text-success" ';
                }
                return '<span ' . $activate . '><b>' . $userList->user_status . '</b></span>';
            })
            ->editColumn('type_name', function ($userList) {
                if (($userList->user_sub_type != null || $userList->user_sub_type != 0) &&
                    ($userList->type_name == 'Bank User' || $userList->type_name == 'Bank Admin')
                ) {
                    $bank_name = Bank::where('id', $userList->user_sub_type)->pluck('name');
                    return $userList->type_name . ' [' . $bank_name . ']';
                } else {
                    return $userList->type_name;
                }
            })
            ->removeColumn('id', 'is_sub_admin')
            ->make(true);
    }

    // act as the function of registration
    public function create()
    {
        $doc_config = CommonFunction::getImageConfig('DOC_IMAGE_SIZE');
        $user_types = UserTypes::where('is_registarable', 1)->lists('type_name', 'id');
        return view("users::registration", compact("user_types", "doc_config"));
    }

// user store function from front end sign up
    public function store(Request $request)
    {
        // ACL not required
//        if(!ACL::getAccsessRight('user','A')) die ('no access right!');
        $this->validate($request, [
            'user_full_name' => 'required|alphaspace',
            'user_type' => 'required',
            'user_nid' => 'digits_between:10,17|required|numeric|unique:users',
            'user_DOB' => 'required|date',
//            'user_phone' => 'required|regex:/^(?:\+?88)?01[15-9]\d{8}$/',
            'user_phone' => 'required|bd_mobile',
            'user_email' => 'required|email',
            //  'g-recaptcha-response' => 'required|recaptcha',
            'g-recaptcha-response' => 'required'
        ]);

        try {
            $mobile_no = $request->get('user_phone');
            if (substr($request->get('user_phone'), 0, 2) == '01') {
                $mobile_no = '+88' . $request->get('user_phone');
            }
            $requestEmail = $request->get('user_email');
            $result = DB::table('users')->where('user_email', '=', $requestEmail)->first();
            if ($result) {
                if ($result->user_verification == 'no') {
                    \Session::flash('error', 'You are already registered, please enter your email to get verification link again.');
                    return redirect('forget-password');
                } else if ($result->user_verification == 'yes') {
                    \Session::flash('verifyYes', 'Sorry, You are already registered. Did you forget your password?');
                    return redirect('users/create');
                }
            }

            $this->validate($request, [
                'user_email' => 'required|email|unique:users'
            ]);
            $token_no = hash('SHA256', "-" . $request->get('user_email') . "-" . time());
            $encrypted_token = Encryption::encode($token_no);

            // Checking Maximum no of user can not be more than max configuration.
            $maxUserRange = UserTypes::where('id', $request->get('user_type'))->pluck('max_sign_up');

            $existNoOfUsers = UsersModel::where('user_type', $request->get('user_type'))->count();
            if ($existNoOfUsers >= $maxUserRange) {
                \Session::flash('error', "Maximum allowed sign-up at a time is over, please try after few hour or contact to call center for more information.  code UC1001");
                return Redirect::back();
            }
            // End of max user checking

            UsersModel::create(
                array(
                    'user_full_name' => $request->get('user_full_name'),
                    'user_nid' => $request->get('user_nid'), //National ID No.
                    'user_DOB' => CommonFunction::changeDateFormat($request->get('user_DOB'), true),
                    'user_phone' => $mobile_no,
                    'user_email' => $request->get('user_email'),
                    'user_hash' => $token_no,
                    'user_type' => $request->get('user_type'),
                    'user_social_type' => '',
                    'user_status' => 'inactive',
                    'user_agreement' => 0,
                    'first_login' => 1,
                    'user_verification' => 'no',
                    'user_hash_expire_time' => new Carbon('+6 hours')
                )
            );

            $email = $request->get('user_email');
            $verify_link = 'users/verification/' . ($encrypted_token);

            $body_msg = "হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমে অ্যাকাউন্ট খোলার অনুরোধ করার জন্য আপনাকে ধন্যবাদ। <br/>
                                  আপনার ইমেইল অ্যাকাউন্টটি যাচাই করার জন্য নিম্নোক্ত লিংকে ক্লিক করুন।  লিংকটির মেয়াদ ছয় ঘন্টা।

                                <br/> <a href='" . url($verify_link) . "'>আপনার প্রদত্ত ইমেইল অ্যাকাউন্টটি নিশ্চিত করুন</a>";

            $data = array(
                'header' => 'Please verify your email address',
                'param' => $body_msg
            );

            \Mail::send('users::message', $data, function ($message) use ($email) {
                $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                    ->to($email)
                    ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের ইমেইল অ্যাকাউন্ট যাচাই (পুনরায় প্রেরণকৃত)');
            });

            \Session::flash('success', 'Thanks for signing up! Activation link has been sent to your email, please check in your Inbox/Spam box.');
            $ecptEmail = Encryption::encodeId($email);
            return redirect('users/create?tmp=' . $ecptEmail);
        } catch (\Exception $e) {
            dd($e->getMessage());
            Session::flash('error', 'Sorry! Something went Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function resendMailByAdmin($userEmail, Request $request)
    {
        try {

            $email = Encryption::decode($userEmail);
            $result = UsersModel::where('user_email', '=', $email)->first();

            $verification_status = $result->user_verification;
            $encrypted_token = Encryption::encode($result->user_hash);
            $verify_link = 'users/verification/' . ($encrypted_token);

            if ($result->is_approved == 1) {
                $verify_link = 'users/verify-created-user/' . ($encrypted_token);
            }

            if ($verification_status == 'no') {
                UsersModel::where('id', $result->id)->update(['user_hash_expire_time' => Carbon::now()->addHour(1)]);

                $body_msg = "হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমে অ্যাকাউন্ট খোলার অনুরোধ করার জন্য আপনাকে ধন্যবাদ। <br/>
                                  আপনার ইমেইল অ্যাকাউন্টটি নিশ্চিত করার জন্য নিম্নোক্ত লিংকে ক্লিক করুন। লিংকটির মেয়াদ ছয় ঘন্টা।
                                <br/> <a href='" . url($verify_link) . "'>আপনার প্রদত্ত ইমেইল অ্যাকাউন্টটি নিশ্চিত করুন</a>";

                $data = array(
                    'header' => 'Please verify your email address',
                    'param' => $body_msg
                );

                \Mail::send('users::message', $data, function ($message) use ($email) {
                    $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                        ->to($email)
                        ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের ইমেইল অ্যাকাউন্ট যাচাই (পুনরায় প্রেরণকৃত)');
                });

                \Session::flash("success", "Email has been sent successfully...");
            }
            return redirect::back();
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return redirect::back()->withInput();
        }
    }

    public function resendMail(Request $request)
    {
        try {

            $email = Encryption::decodeId(Input::get('tmp'));
            $result = DB::table('users')
                ->where('user_email', '=', $email)->first();

            $ACTIVE_STATUS = $result->user_status;
            $encrypted_token = Encryption::encode($result->user_hash);
            $verify_link = 'users/verification/' . ($encrypted_token);


            if ($ACTIVE_STATUS == 'inactive') {

                $body_msg = "হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমে অ্যাকাউন্ট খোলার অনুরোধ করার জন্য আপনাকে ধন্যবাদ। <br/>
                                  আপনার ইমেইল অ্যাকাউন্টটি নিশ্চিত করার জন্য নিম্নোক্ত লিংকে ক্লিক করুন। লিংকটির মেয়াদ ছয় ঘন্টা।
                                <br/> <a href='" . url($verify_link) . "'>আপনার প্রদত্ত ইমেইল অ্যাকাউন্টটি নিশ্চিত করুন</a>";

                $data = array(
                    'header' => 'Please verify your email address',
                    'param' => $body_msg
                );

                \Mail::send('users::message', $data, function ($message) use ($email) {
                    $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                        ->to($email)
                        ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের ইমেইল অ্যাকাউন্ট যাচাই (পুনরায় প্রেরণকৃত)');
                });

                \Session::flash("success", "An email has been re-sent to your address.<br/>
                                Please check the newest email and follow the instructions to complete the sign up process.<br/>
                                Thank you!<br/>");
            } elseif ($ACTIVE_STATUS == 'active') {

                $body_msg = "আপনার অ্যাকাউন্টটি ইতোমধ্যে সক্রিয় করা হয়েছে। বিস্তারিত তথ্যের জন্য অনুগ্রহপূর্বক পূর্ববর্তী ইমেইল চেক করুন।<br/>
                        ধন্যবাদান্তে, <br/> হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ";

                $data = array(
                    'header' => 'Account Activation Information',
                    'param' => $body_msg
                );

                \Mail::send('users::message', $data, function ($message) use ($email) {
                    $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                        ->to($email)
                        ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমে অ্যাকাউন্ট সক্রিয়করণ');
                });

                \Session::flash('success', 'Please check your email for new update!');
            }

            $ecptEmail = Encryption::encodeId($email);
            return redirect('users/create?tmp=' . $ecptEmail);
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function edit($id)
    {
        $user_id = Encryption::decodeId($id);
//        ACL must be modified for IT admin edit permission
//        if (!ACL::getAccsessRight('user', 'E', $user_id))
//            die('no access right!');
        $users = UsersModel::where('id', $user_id)->first();
        list($user_type) = explode('x', $users->user_type);
        $districts = ['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm', 'area_id')->all();
        $logged_in_user_type = CommonFunction::getUserType();
        if ($user_type == '11') {
            $bank_name = Bank::where('id', $users->user_sub_type)->pluck('name');
        } else {
            $bank_name = '';
        }
        $user_type_part = explode('x', $logged_in_user_type);
        $edit_user_type = UserTypes::where('id', $users->user_type)->pluck('type_name');

        $IT_users = array('2x201', '2x202', '2x203', '2x205');
        if ($logged_in_user_type == '2x201') { // 2x201 for IT admin
            if (in_array($users->user_type, $IT_users)) {
                $user_types = [$users->user_type => $edit_user_type] + UserTypes::where('id', 'LIKE', "$user_type_part[0]x" . substr($user_type_part[1], 0, 2) . "_")
                        ->orderBy('type_name')->lists('type_name', 'id')
                        ->all();
            } else {
                $user_types = [$users->user_type => $edit_user_type];
            }
        } else {
            $user_types = [$users->user_type => $edit_user_type] + UserTypes::where('id', 'LIKE', "$user_type_part[0]x" . substr($user_type_part[1], 0, 2) . "_")
                    ->where('id', 'NOT LIKE', "$user_type_part[0]_" . substr($user_type_part[1], 0, 2) . "0")
                    ->where('id', '!=', '1X101')
                    ->orderBy('type_name')->lists('type_name', 'id')
                    ->all();
        }
        $branch_list = array();
        if ($user_type == '11') {
            $branch_list = BankBranch::where('bank_id', $users->user_sub_type)->select(DB::raw("concat(name,' - ',code) as name, id"))->orderBy('name', 'ASC')->lists('name', 'id')->all();
        }
        return view('users::edit', compact("users", "user_types", 'logged_in_user_type', 'districts', 'bank_name', 'branch_list'));
    }

    public function changeSbDistricts($id, UsersModel $usersModel)
    {
        if (!ACL::getAccsessRight('user', 'E'))
            die('no access right!');
        $userId = Encryption::decodeId($id);
        $userInfo = $usersModel->getUserRow($userId);
        $sbDistricts = SbDistricts::where('user_id', $userId)
            ->leftJoin('area_info', 'area_info.area_id', '=', 'sb_districts.district_id')
            ->orderBy('area_nm', 'ASC')->lists('area_id')->all();
        $districts = AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm', 'area_id')->all();

        return view('users::change-sb-districts', compact("userInfo", 'districts', 'sbDistricts'));
    }

    public function saveChangeSbDistricts($id, Request $request)
    {
        if (!ACL::getAccsessRight('user', 'E'))
            die('no access right!');
        $userId = Encryption::decodeId($id);
        $delete = SbDistricts::where('user_id', $userId)->delete();
        $districts = $request->get('districts');
        if ($districts) {
            foreach ($districts as $district) {
                if ($district != '') {
                    $insert = SbDistricts::create(array(
                        'user_id' => $userId,
                        'district_id' => $district,
                        'created_by' => Auth::user()->id
                    ));
                }
            }
        }
        if ($insert || $delete) {
            \Session::flash('success', "Successfully updated SB zonal user districts");
        } else {
            \Session::flash('error', "Operation failed");
        }
        return redirect('users/view/' . $id);
    }

    public function update($id, UserUpdateRequest $request)
    {
        $user_id = Encryption::decodeId($id);
//          ACL must be modified for IT admin update permission
//        if (!ACL::getAccsessRight('user', 'E', $user_id))
//            die('no access right!');
        try {
            CommonFunction::createAuditLog('user.edit', $request);
            $mobile_no_validate = CommonFunction::validateMobileNumber($request->get('user_phone'));
            if ($mobile_no_validate != 'ok') {
                \Session::flash('error', $mobile_no_validate);
                return redirect('users/edit/' . $id)->withInput();
            }
            if (substr($request->get('user_phone'), 0, 2) == '01') {
                $mobile_no = '+88' . $request->get('user_phone');
            } else {
                $mobile_no = $request->get('user_phone');
            }

            UsersModelEditable::find($user_id)->update([
                'user_full_name' => $request->get('user_full_name'),
                'user_type' => $request->get('user_type'),
                'user_phone' => $mobile_no,
                'district' => $request->get('district'),
                'thana' => $request->get('thana'),
                'updated_by' => CommonFunction::getUserId(),
            ]);

            $user_data = UsersModel::where('id', $user_id)->first();

            list($user_type) = explode('x', $user_data->user_type);

            if ($user_type == '7') {
                $request->get('district');
                UsersModelEditable::find($user_id)->update([
                    'user_sub_type' => $request->get('district'),
                    'district' => $request->get('district')
                ]);
            } elseif ($user_type == '11') {
                UsersModelEditable::find($user_id)->update([
                    'bank_branch_id' => $request->get('bank_branch_id')
                ]);
            }
            \Session::flash('success', "User's profile has been updated successfully!");
            return redirect('users/edit/' . $id);
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function activate($id)
    {
//        if(!ACL::getAccsessRight('user','E')) die ('no access right!');
        $user_id = Encryption::decodeId($id);
        try {
            $user = UsersModel::where('id', $user_id)->first();
            $user_active_status = $user->user_status;

            if ($user_active_status == 'active') {
                UsersModel::where('id', $user_id)->update(['user_status' => 'inactive']);
                \Session::flash('error', "User's Profile has been deactivated Successfully!");
            } else {

                // Agency user can active a single user at a time.
                $user_type = explode('x', $user->user_type);
                if ($user_type[0] == '12') {
                    $isGovt = Agency::where('id', $user->user_sub_type)
                        ->pluck('is_govt');
                    if ($isGovt == 'Private') {
                        $anotherUser = UsersModel::where('id', '!=', $user->id)
                            ->where('user_status', 'active')
                            ->where('user_sub_type', $user->user_sub_type)
                            ->Where(function ($query) {
                                $query->where('user_type', '12x431')
                                    ->orwhere('user_type', '12x432');
                            })
                            ->first();
                        if ($anotherUser) {
                            \Session::flash('error', "Already have a user with : $anotherUser->user_email, Not more than one user can be activated at a time for a hajj agency.");
                            return redirect()->back();
                        }
                    }
                }

                UsersModel::where('id', $user_id)->update(['user_status' => 'active']);
                \Session::flash('success', "User's profile has been activated successfully!");

                $email = UsersModel::where('id', $user_id)->pluck('user_email');

                $body_msg = "আপনার অ্যাকাউন্টটি সফলভাবে সক্রিয় করা হয়েছে। <br/><br/>ধন্যবাদ। <br/>হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ ";

                $data = array(
                    'header' => 'Pilgrim-DB Account Verification',
                    'param' => $body_msg
                );

                \Mail::send('users::message', $data, function ($message) use ($email) {
                    $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                        ->to($email)
                        ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের অ্যাকাউন্ট সক্রিয়করণ');
                });
            }
            LoginController::killUserSession($user_id);
            return redirect('users/lists/');
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.' . $e->getMessage());
            return Redirect::back()->withInput();
        }
    }

    public function approveUser($id, Request $request)
    {
//        ACL must be checked for user approved case of IT admin
        if (!ACL::getAccsessRight('user', 'A')) {
            die('no access right!');
        }
        try {
            $user_id = Encryption::decodeId($id);
            $user = UsersModel::find($user_id);
            // code for HABB user

            if (!(Auth::user()->user_type == '1x101' || Auth::user()->user_type == '10x411' || Auth::user()->user_type == '12x431' || Auth::user()->user_type == '11x422')) {
                Session::flash('error', "Your have no right to approve it.");
                return redirect('users/lists');
            }

            // Agency user can active a single user at a time.
            $user_type = explode('x', $user->user_type);
            if ($user_type[0] == '12') {
                $isGovt = Agency::where('id', $user->user_sub_type)
                    ->pluck('is_govt');
                if ($isGovt == 'Private') {
                    $anotherUser = UsersModel::where('id', '!=', $user->id)
                        ->where('user_status', 'active')
                        ->where('user_sub_type', $user->user_sub_type)
                        ->Where(function ($query) {
                            $query->where('user_type', '12x431')
                                ->orwhere('user_type', '12x432');
                        })
                        ->first();
                    if ($anotherUser) {
                        \Session::flash('error', "Already have a user with: $anotherUser->user_email, Not more than one user can be activated at a time for a hajj agency. In future, we may allow more user per hajj agency");
                        return redirect('users/lists');
                    }
                }
            }
            $user->user_status = 'active';
            $user->is_approved = 1;
            if ($request->get('user_type')) {
                $user->user_type = $request->get('user_type');
            }

            if ($user->user_type == "10x412") { //for UNO
                $user->user_sub_type = $user->thana;
            }
            $user->save();
            /*
             * The user will be logout forcely if he loggedin
             */
            $this->sessionUserLogout($user_id);


            \Session::flash('success', "The user has been approved successfully!");

            $email = $user->user_email;

            $body_msg = "আপনার অ্যাকাউন্টটি সফলভাবে অনুমোদিত হয়েছে।<br/> অনুগ্রহ করে ব্যবহারের শর্তাবলী যথাযথভাবে অনুসরণ করুন।
                                <br/><br/>ধন্যবাদ। <br/>হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ";

            $data = array(
                'header' => 'Pilgrim-DB Account Verification',
                'param' => $body_msg
            );

            \Mail::send('users::message', $data, function ($message) use ($email) {
                $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                    ->to($email)
                    ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের অ্যাকাউন্ট অনুমোদন');
            });
            return redirect('users/lists');
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    private function sessionUserLogout($user_id)
    {
        $loginController = new LoginController();
        $loginController::killUserSession($user_id);
    }

    public function rejectUser($id, Request $request)
    {
        if (!ACL::getAccsessRight('user', 'E'))
            die('no access right!');

        try {
            $user_id = Encryption::decodeId($id);
            $reject_reason = $request->get('reject_reason');

            if (!(Auth::user()->user_type == '1x101' || Auth::user()->user_type == '10x411' || Auth::user()->user_type == '12x431' || Auth::user()->user_type == '11x422')) {
                Session::flash('error', "Your have no right to approve it.");
                return redirect('users/lists');
            }
            UsersModel::where('id', $user_id)->update([
                'user_status' => 'rejected',
                'user_status_comment' => $reject_reason,
                'is_approved' => 0
            ]);
            \Session::flash('error', "User's Profile has been Rejected Successfully!");

            $email = UsersModel::where('id', $user_id)->pluck('user_email');

//            $body_msg = "অনিবার্য কারণবশতঃ আপনার অ্যাকাউন্টটি বাতিল করা হয়েছে। <br/><br/>ধন্যবাদ। <br/>হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ";
            $body_msg = $reject_reason . " কারণবশতঃ আপনার অ্যাকাউন্টটি বাতিল করা হয়েছে। <br/><br/>ধন্যবাদ। <br/>হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ";

            $data = array(
                'header' => 'Pilgrim-DB Account Verification',
                'param' => $body_msg
            );


            \Mail::send('users::message', $data, function ($message) use ($email) {
                $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                    ->to($email)
                    ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের অ্যাকাউন্ট প্রসঙ্গে');
            });

            return redirect('users/lists');
        } catch (\Exception $e) {
            dd($e->getMessage() . '-' . $e->getLine());
            Session::flash('error', 'Sorry! Something went wrong.');
            return Redirect::back();
        }
    }

    public function makeSubAdmin($id)
    {
        if (!ACL::getAccsessRight('user', 'E'))
            die('no access right!');
        $user_id = Encryption::decodeId($id);
        $user_adminship_status = UsersModel::where('id', $user_id)->pluck('is_sub_admin');

        if ($user_adminship_status == 0) {
            UsersModel::where('id', $user_id)->update(['is_sub_admin' => 1]);
            \Session::flash('success', "Admin permission is given to the specific user.");
        } else {
            UsersModel::where('id', $user_id)->update(['is_sub_admin' => 0]);
            \Session::flash('error', "Admin Permission is revoked from the specific user.");
        }
        return redirect('users/lists/');
    }

    public function reSendEmail()
    {
        return view('users::resend_email');
    }

    public function reSendEmailConfirm(Request $request)
    {
        $this->validate($request, [
            'user_email' => 'required|email',
        ]);

        try {
            $result = UsersModel::where('user_email', '=', Input::get('user_email'))->first();

            $ACTIVE_STATUS = $result->user_status;
            $email = $request->get('user_email');
            $encrypted_token = Encryption::encode($result->user_hash);
            $verify_link = 'users/verification/' . ($encrypted_token);

            if ($result->is_approved == 1) {
                $verify_link = 'users/verify-created-user/' . ($encrypted_token);
            }

            if ($ACTIVE_STATUS == 'inactive') {

                $body_msg = "হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমে অ্যাকাউন্ট খোলার অনুরোধ করার জন্য আপনাকে ধন্যবাদ। <br/>
                                  আপনার ইমেইল অ্যাকাউন্টটি নিশ্চিত করার জন্য নিম্নোক্ত লিংকে ক্লিক করুন। লিংকটির মেয়াদ ছয় ঘন্টা।
                                <br/> <a href='" . url($verify_link) . "'>আপনার প্রদত্ত ইমেইল অ্যাকাউন্টটি নিশ্চিত করুন</a>";

                $data = array(
                    'header' => 'Please verify your email address',
                    'param' => $body_msg
                );

                \Mail::send('users::message', $data, function ($message) use ($email) {
                    $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                        ->to($email)
                        ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের ইমেইল অ্যাকাউন্ট যাচাই (পুনরায় প্রেরণকৃত)');
                });

                \Session::flash('success', 'An email has been re-send to your address.<br/>
                                Please check the newest email and follow the instructions to complete the sign up process.<br/>
                                Thank you!');
            } elseif ($ACTIVE_STATUS == 'active') {

                $body_msg = "আপনার অ্যাকাউন্টটি ইতোমধ্যে সক্রিয় করা হয়েছে। বিস্তারিত তথ্যের জন্য অনুগ্রহপূর্বক পূর্ববর্তী ইমেইল চেক করুন।<br/>
                        ধন্যবাদান্তে, <br/> হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ";

                $data = array(
                    'header' => 'Account Activation Information',
                    'param' => $body_msg
                );

                \Mail::send('users::message', $data, function ($message) use ($email) {
                    $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                        ->to($email)
                        ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমে অ্যাকাউন্ট সক্রিয়করণ');
                });
                \Session::flash('success', 'Please check your email for new update!');
            }

            return redirect('login');
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function message()
    {
        return view('users::message');
    }

    public function view($id, UsersModel $usersModel)
    {
        $user_id = Encryption::decodeId($id);

        $profile_pic = CommonFunction::getPicture('user', $user_id);
        $auth_file = CommonFunction::getPicture('auth_file', $user_id);
        $user = $usersModel->getUserRow($user_id);
        $userMoreInfo = ACL::getUserDetails($user->id, $user->user_type, $user->user_sub_type);
        $user_type_part = explode('x', $user->user_type);
        if (count($user_type_part) > 1) {
            $user_types = UserTypes::where('id', 'LIKE', "$user_type_part[0]_" . substr($user_type_part[1], 0, 2) . "_")
                ->where('id', 'NOT LIKE', "$user_type_part[0]_" . substr($user_type_part[1], 0, 2) . "0")
                ->where('status', 'active')
                ->orderBy('type_name')
                ->lists('type_name', 'id');
            return view('users::view-printable', compact("user", "user_types", "profile_pic", "auth_file", "userMoreInfo"));
        } else {
            Session::flash('error', 'User Type not defined.');
            return redirect('users/lists');
        }
    }

    public function verification($confirmationCode)
    {
        $user = UsersModel::where('user_hash', Encryption::decode($confirmationCode))->first();
        if (!$user) {
//            dd(Encryption::decode($confirmationCode));
            \Session::flash('error', 'Invalid Token! Please resend email verification link.');
            return redirect('login');
        }
        $currentTime = new Carbon;
        $validateTime = $user->user_hash_expire_time;
        // echo 'current= '.$currentTime.'desired= '.$validateTime;exit;

        if ($currentTime > $validateTime) {
            Session::flash('error', 'Verification link is expired (validity period 6 hrs). Please try again!');
            return redirect('/login');
        }

        $user_type = $user->user_type;
        $districts = ['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm', 'area_id')->all();
        $bank_list = ['' => 'Select one'] + Bank::orderBy('name', 'ASC')->lists('name', 'id')->all();
        if ($user->user_verification != 'yes') {
            $districts = ['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'asc')->lists('area_nm', 'area_id')->all();
            return view('users::verification', compact('user_type', 'confirmationCode', 'districts', 'bank_list'));
        } else {
            \Session::flash('error', 'Invalid Token! Please sign up again.');
            return redirect('users/reSendEmail');
        }
    }

    //When completing registration, to get thana after selecting district by UNO user
    public function get_thana_by_district_id(Request $request)
    {
        $district_id = $request->get('districtId');

        $thanas = AreaInfo::where('PARE_ID', $district_id)->orderBy('AREA_NM', 'ASC')->lists('AREA_NM', 'AREA_ID');
        $data = ['responseCode' => 1, 'data' => $thanas];
        return response()->json($data);
    }

    function verification_store($confirmationCode, Request $request, UsersModel $usersmodel, FilesController $files)
    {

        $this->validate($request, [
            'details' => 'required',
            'user_agreement' => 'required',
        ]);
        try {
            $TOKEN_NO = Encryption::decode($confirmationCode);
            if (!$TOKEN_NO) {
                \Session::flash('error', 'Invalid token!');
                return redirect()->back();
            }
            $user = UsersModel::where('user_hash', $TOKEN_NO)->first();
            $email = $user->user_email;
            $user_password = str_random(10);

            if (!$user) {
                \Session::flash('error', 'Invalid token! No user found by this token.');
                return redirect()->back();
            }

            // Agency user can active a single user for private and 5 user for govt. at a time.
            $user_type = explode('x', $user->user_type);
            if ($user_type[0] == '12') {
                if (!$request['group_id']) {
                    \Session::flash('error', "No agency selected.");
                    return Redirect::back();
                }
                $isGovt = Agency::where('id', $request['group_id'])
                    ->pluck('is_govt');
                $anotherUser = UsersModel::where('id', '!=', $user->id)
                    ->where('user_status', 'active')
                    ->where('user_sub_type', $request['group_id'])
                    ->Where(function ($query) {
                        $query->where('user_type', '12x431')
                            ->orwhere('user_type', '12x432');
                    })
                    ->count();

                if ($isGovt == 'Private') {
                    if ($anotherUser) {
                        \Session::flash('error', "Not more than one user can be activated at a time for Non-government hajj agency.");
                        return Redirect::back();
                    }
                } else {
                    if ($anotherUser > 5) {
                        \Session::flash('error', "Not more than 5 user can be activated at a time for Government hajj agency.");
                        return Redirect::back();
                    }
                }
            }
            //End of hajj agency condition.

            if ($user->user_type == '7x712' OR $user->user_type == '7x713' OR $user->user_type == '7x710' OR $user->user_type == '10x411' OR $user->user_type == '10x410') {
                $group_id = $request->get('district');
            } else if ($user->user_type == '10x412') {
                $group_id = $request->get('thana');
            } else {
                $group_id = $request->get('group_id');
            }
            $data = array(
                'user_sub_type' => $group_id,
                'district' => $request->get('district'),
                'thana' => $request->get('thana'),
                'code' => $request->get('code'),
                'details' => $request->get('details'),
                'user_agreement' => $request->get('user_agreement'),
                'password' => Hash::make($user_password),
                'user_verification' => 'yes',
                'user_hash' => '',
                'user_first_login' => Carbon::now()
            );

            UsersModel::where('id', $user->id)->update($data);
//            $usersmodel->chekced_verified($TOKEN_NO, $data);


            $body_msg = "আপনার অ্যাকাউন্টের পাসওয়ার্ড: <strong><code>" . $user_password . '</code></strong>';
            $body_msg .= "<br/>এটি সিস্টেম হতে সরাসরি প্রদত্ত, যা কেউ জানেন না। তবুও নিরাপত্তার স্বার্থে আপনি সিস্টেমে ঢোকার পর অবশ্যই তা পরিবর্তন করতে হবে।";
            $body_msg .= "<br/><br/><br/>ধন্যবাদান্তে, <br/> হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ";

            $email_data = array(
                'header' => 'Account Access Information',
                'param' => $body_msg
            );

            \Mail::send('users::message', $email_data, function ($message) use ($email) {
                $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                    ->to($email)
                    ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের অ্যাকাউন্ট সম্পর্কিত তথ্য');
            });

            // transfer files_tmp to img_pilgrim
            $transfer_status = $files->transferTmpFile(array('nid' => $user->user_nid, 'type' => 'auth_file_tmp', 'ref_id' => $user->id));
//            if($transfer_status===false){
//                Session::flash('error', 'File transfer not complete. Please contact with system admin [UC6050].');
//                return redirect('login');
//            }
            \Session::flash('success', 'Thanks for signing up! Please check your email for the  account activation message.');
            return redirect('login');
        } catch (\Exception $e) {
//            dd($e->getMessage().'Line: '.$e->getLine());
            Session::flash('error', 'Sorry! Something is Wrong. Please contact with system admin.');
            return redirect('login');
        }
    }

    public function profileinfo(FilesController $files)
    {
        $users = UsersModel::find(Auth::user()->id);
        $profile_pic = CommonFunction::getPicture('user', Auth::user()->id);
        $auth_file = CommonFunction::getPicture('auth_file', Auth::user()->id);
        $user_type_info = UserTypes::where('id', $users->user_type)->first();
        $image_config = CommonFunction::getImageConfig('IMAGE_SIZE');
        $doc_config = CommonFunction::getImageConfig('DOC_IMAGE_SIZE');

        //user specialization or additional info like bank name, agency name
        $additional_info = UsersModel::getUserSpecialFields($users);

        $districts = ['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm', 'area_id')->all();

        $logging['fails'] = FailedLogin::where('user_email', $users->user_email)
            ->orderBy('id', 'desc')
            ->take(10)
            ->get(['remote_address as IP ', 'created_at as Time']);

        return view('users::profileinfo', compact('users', 'additional_info', 'districts', 'profile_pic', 'auth_file', 'image_config', 'doc_config', 'user_type_info', 'logging'));
    }

    public function profile_update(profileEditRequest $request)
    {
        $this->validate($request, [
            'user_full_name' => 'required',
            'user_DOB' => 'required',
            'user_phone' => 'required|bd_mobile',
        ]);

        // if user phone or allow two step disables
        if (Auth::user()->user_phone != $request->get('user_phone') || (Auth::user()->auth_token_allow == 1 and $request->get('auth_token_allow') == 0)) {
            $encodedRequest = Encryption::encode(json_encode($request->all()));
            return redirect('/users/two-step/profile-update?req=' . $encodedRequest);
        }
        try {
            $auth_token_allow = 0;
            if ($request->get('auth_token_allow') == '1') {
                $auth_token_allow = 1;
            }

            if (substr($request->get('user_phone'), 0, 2) == '01') {
                $mobile_no = '+88' . $request->get('user_phone');
            } else {
                $mobile_no = $request->get('user_phone');
            }
            $type = explode('x', Auth::user()->user_type);
            $is_address_change = 0;
            if (in_array($type[0], CommonFunction::firstTimeAddressChangeUserType())) {
                if ($request->get('district') != "" || $request->get('thana') != "") {
                    $is_address_change = 1;
                }
            }
            $userData = UsersModelEditable::find(Auth::user()->id);
            $userData->user_full_name = $request->get('user_full_name');
            $userData->auth_token_allow = $auth_token_allow;
            $userData->user_DOB = Carbon::createFromFormat('d-M-Y', $request->get('user_DOB'))->format('Y-m-d');
            $userData->user_phone = $mobile_no;
            $userData->is_address_change = $is_address_change;
            $userData->district = $request->get('district');
            $userData->thana = $request->get('thana');
            if ($userData->user_status == "rejected") {
                $userData->user_status = 'inactive';
                $userData->user_sub_type = $request->get('agency_id');

            }
            $userData->save();

            \Session::flash('success', 'Your profile has been updated successfully.');
            return redirect('users/profileinfo');
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    //Reset password from user list by Admin
    public function resetPassword($id)
    {
        if (!ACL::getAccsessRight('user', 'R'))
            die('no access right!');
        try {
            $user_id = Encryption::decodeId($id);
            $password = str_random(10);

            $user_active_status = DB::table('users')->where('id', $user_id)->pluck('user_status');
            $email_address = DB::table('users')->where('id', $user_id)->pluck('user_email');

            if ($user_active_status == 'active') {
                UsersModel::where('id', $user_id)->update([
                    'password' => Hash::make($password)
                ]);

                $body_msg = '<span style="color:#000;text-align:justify;"><b>';
                $body_msg .= 'অভিনন্দন!</b><br/><br/>';
                $body_msg .= 'প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃক আপনার পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে।';
                $body_msg .= '<br/>নতুন পাসওয়ার্ড : <code>' . $password . '</code>';
                $body_msg .= '</span><br/><br/><br/>';
                $body_msg .= 'এটি সিস্টেম হতে সরাসরি প্রদত্ত, যা কেউ জানেন না। তবুও নিরাপত্তার স্বার্থে আপনি সিস্টেমে ঢোকার পর অবশ্যই তা পরিবর্তন করতে হবে।';
                $body_msg .= '<br/><br/><br/>ধন্যবাদান্তে,<br/>';
                $body_msg .= '<b>হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ</b>';


                $data = array(
                    'header' => 'Password Reset Information',
                    'param' => $body_msg
                );


                \Mail::send('users::message', $data, function ($message) use ($email_address) {
                    $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                        ->to($email_address)
                        ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের পাসওয়ার্ড রিসেট সংক্রান্ত তথ্য');
                });

                \Session::flash('success', "User's password has been reset successfully! An email has been sent to the user!");
            } else {
                \Session::flash('error', "User profile has not been activated yet! Password can not be changed");
            }
            return redirect('users/lists');
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.' . $e->getMessage());
            return Redirect::back()->withInput();
        }
    }

    public function updatePassFromProfile(Request $request)
    {
        $this->validate($request, [
            'user_old_password' => 'required',
            'user_new_password' => [
                'required',
                'min:6',
                'regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[$@$!%*#?&])[A-Za-z\d$@$!%*#?&]{6,}$/'
            ],
            'user_confirm_password' => [
                'required',
                'same:user_new_password',
            ]
        ]);

        try {
            $old_password = $request->get('user_old_password');
            $new_password = $request->get('user_new_password');

            $password_match = UsersModel::where('id', Auth::user()->id)->pluck('password');
            $password_chk = Hash::check($old_password, $password_match);

            if ($password_chk == true) {
                UsersModel::where('id', Auth::user()->id)
                    ->update(array('password' => Hash::make($new_password)));

                Auth::logout();
                $loginObj = new LoginController();
                $loginObj->entryAccessLogout();

                \Session::flash('success', 'Your password has been changed successfully! Please login with the new password.');
                return redirect('login');
            } else {
                \Session::flash('error', 'Password do not match');
                return Redirect('users/profileinfo#tab_2')->with('status', 'error');
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function forgetPassword()
    {
        return view('users::forgetPassword');
    }

    //For Forget Password functionality
    public function resetForgottenPass(Request $request)
    {
        $this->validate($request, [
            'user_email' => 'required|email',
            'g-recaptcha-response' => 'required'
        ]);

        try {
            $email = $request->get('user_email');
            $users = DB::table('users')
                ->where('user_email', $email)
                ->first();
            if (!empty($users)) {
                $user_type = $users->user_type;
                if ($user_type == '10x410' || $user_type == '12x430' || $users->user_verification != 'yes') {
                    $this->resendMailByAdmin(Encryption::encode($email), $request);
                    \Session::flash('success', 'Activation link has been sent to your email, please check in your Inbox/Spam box.');
                    return redirect()->back();
                } else {
                    if ($user_type == '10x414') { // 10x414 for UDC
                        \Session::flash('error', 'Retrieval of forgotten password option is not applicable for UDC users');
                        return Redirect('forget-password')->with('status', 'error');
                    } //* UDC users have no password */
                    else if ($users->user_verification == 'yes' && $users->user_status == 'active') {
                        $token_no = $users->id . '-' . rand(19191, 99199) . '-' . time();
                        $update_token_in_db = array(
                            'user_hash' => $token_no,
                        );
                        DB::table('users')
                            ->where('user_email', $email)
                            ->update($update_token_in_db);

                        $encrypted_token = Encryption::encode($token_no);
                        $verify_link = 'users/verify-forgotten-pass/' . ($encrypted_token);

                        $body_msg = "হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমে সম্প্রতি কেউ আপনার অ্যাকাউন্টের পাসওয়ার্ড পুনরুদ্ধারের জন্য অনুরোধ করেছেন।
                                            যদি আপনি এই অনুরোধটি করে থাকেন, তাহলে নিচের লিংকটিতে ক্লিক করে পাসওয়ার্ড পুনরায় সেট করে নিতে পারেন।
                                            <br/><br/> <a href='" . url($verify_link) . "'>পাসওয়ার্ড পুনরায় সেট করুন</a>";
                        $body_msg .= "<br/><br/>আপনি যদি এই অনুরোধটি না করে থাকেন, আপনার কোন পদক্ষেপ নিতে হবে না।
                                              এই লিংকটির মেয়াদ আজকের মধ্যে শেষ হবে।
                              <br/><br/>আপনার অ্যাকাউন্টটি সুরক্ষিত রাখতে, দয়া করে কাউকে এই ইমেইল ফরোয়ার্ড করবেন না।
                                            আপনার কোন সহায়তা প্রয়োজন হলে, সিস্টেম অ্যাডমিনের সাথে যোগাযোগ করুন।
                              <br/><br/>ধন্যবাদান্তে,<br/> হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ।";

                        $data = array(
                            'header' => 'Pilgrim Database Management System password reset',
                            'param' => $body_msg
                        );

                        \Mail::send('users::message', $data, function ($message) use ($email) {
                            $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                                ->to($email)
                                ->subject('ভুলে যাওয়া পাসওয়ার্ড পুনরুদ্ধার');
                        });
                        //no-reply@hajj.gov.bd
                        \Session::flash('success', 'Please check your email(Inbox/Spam) to verify Password Change');
                        return redirect('login');
                    } else {
                        \Session::flash('error', 'Your user is not active or not verified');
                        return redirect()->back();
                    }
                }
            } else {
                \Session::flash('error', 'No user with this email is existed in our current database. Please sign-up first');
                return redirect()->back();
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return redirect::back();
        }
    }

    // Forgotten Password reset after verification
    function verifyForgottenPass($token_no)
    {

        try {
            if (!$token_no) {
                \Session::flash('error', 'Invalid token!');
                return redirect('login');
            }
            $TOKEN_NO = Encryption::decode($token_no);
            $user = UsersModel::where('user_hash', $TOKEN_NO)->first();
            if ($user) {
                $fetched_email_address = $user->user_email;

                $user_password = str_random(10);

                DB::table('users')
                    ->where('id', $user->id)
                    ->update(array('password' => Hash::make($user_password), 'user_hash' => $user->id . time()));

                $body_msg = "আপনার নতুন পাসওয়ার্ড: <strong><code>" . $user_password . '</code></strong>';
                $body_msg .= "<br/>এটি সিস্টেম হতে সরাসরি প্রদত্ত, যা কেউ জানেন না। তবুও নিরাপত্তার স্বার্থে আপনি সিস্টেমে ঢোকার পর অবশ্যই তা পরিবর্তন করতে হবে।
                                                <br/><br/>ধন্যবাদান্তে, <br/> হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ";

                $data = array(
                    'header' => 'Your New Password Details',
                    'param' => $body_msg
                );
                \Mail::send('users::message', $data, function ($message) use ($fetched_email_address) {
                    $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                        ->to($fetched_email_address)
                        ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের পাসওয়ার্ড পরিবর্তন');
                });


                \Session::flash('success', 'Your password has been reset successfully! Please check your mail for access information.');
                return redirect('login');
            } else { /* If User couldn't be found */
                \Session::flash('error', 'Invalid token!');
                return redirect('login');
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function lists(UsersModel $usersmodel)
    {
        if (!CommonFunction::isAdmin()) {
            Session::flash('error', 'Permission Denied');
            return redirect('dashboard');
        }

        $logged_in_user_type = Auth::user()->user_type;
        return view('users::user_list', compact('logged_in_user_type'))
            ->with('title', 'User List');
    }

    // for adding new users from Authentic Admin's end
    public function createNewUser()
    {
        if (!ACL::getAccsessRight('user', 'A'))
            die('no access right!');

        $logged_user_type = Auth::user()->user_type;

        $user_type_part = explode('x', $logged_user_type);

        if ($logged_user_type == '1x101') { // 1x101 is Sys Admin
            $user_types = UserTypes::where('is_registarable', '=', '4')
                ->orderBy('type_name')
                ->lists('type_name', 'id');
        } elseif ($logged_user_type == '2x201') { // 2x201 is Sys Admin
            $user_types = UserTypes::where('is_registarable', '4')
                ->whereNotIn('id', ['1x101', '2x201'])
                ->orderBy('type_name')
                ->lists('type_name', 'id');
        } else {
            $user_types = UserTypes::where('id', 'LIKE', "$user_type_part[0]x" . substr($user_type_part[1], 0, 2) . "_")
                ->where('id', 'NOT LIKE', "$user_type_part[0]_" . substr($user_type_part[1], 0, 2) . "0")// to skip user id ending with zero(0)
                ->where('is_registarable', '!=', -1)
                ->orderBy('type_name')
                ->lists('type_name', 'id');
        }
        $airlines = [
            '' => 'Select One',
            1 => 'Biman Bangladesh Airlines',
            2 => 'Saudi Airlines',
        ];
        $districts = AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm', 'area_id')->all();
        $districts2 = ['' => 'Select one'] + $districts;
        $bank_list = ['' => 'Select one'] + Bank::orderBy('name', 'ASC')->lists('name', 'id')->all();
        $branch_list = array('' => 'Select One');
        if (Auth::user()->user_type == '11x422') {
            $branch_list = ['' => 'Select one'] + BankBranch::where('bank_id', Auth::user()->user_sub_type)->orderBy('name', 'ASC')->lists('name', 'id')->all();
        }
        return view("users::new-user", compact("user_types", "logged_user_type", "districts", 'districts2', "bank_list", 'airlines', 'branch_list'));
    }

// user store function form backend by admin
    public function storeNewUser(Request $request)
    {
        if (!ACL::getAccsessRight('user', 'A'))
            die('no access right!');
        $rules = [
            'user_full_name' => 'required',
            'user_type' => 'required',
            'user_nid' => 'digits_between:10,17|required|numeric|unique:users',
            'user_DOB' => 'required|date',
            'user_phone' => 'required',
            'user_email' => 'required|email|unique:users'
        ];

        CommonFunction::createAuditLog('user.add', $request);
        if ($request->get('user_type') != '7x711' && $request->get('user_type') != '12x431' && $request->get('user_type') != '12x432' &&
            $request->get('user_type') != '11x422' && $request->get('user_type') != '11x421' && $request->get('user_type') != '4x401' &&
            $request->get('user_type') != '4x402' && $request->get('user_type') != '6x606'
        ) {
            $rules['district'] = 'required';
            $rules['thana'] = 'required';
        }
        if ($request->get('user_type') == '7x711') {
            $rules['districts'] = 'required';
        }
        $this->validate($request, $rules);

        if ($request->get('user_type') == '7x711') {
            $district = '';
        } else {
            $district = $request->get('district');
        }

        try {
            $token_no = hash('SHA256', "-" . $request->get('user_email') . "-" . time());
            $encrypted_token = Encryption::encode($token_no);
            $_type = $request->get('user_type');
            $districts = $request->get('districts');
            if (Auth::user()->user_type == '1x101' || Auth::user()->user_type == '2x201') { //System admin and IT admin
                $created_user_sub_type = $request->get('group_id');
                if ($_type == '6x606') { // Airlines user
                    $created_user_sub_type = $request->get('airlines');
                }
            } else if ($_type == '7x711' || $_type == '7x712' || $_type == '7x713') { //sb
                if ($_type == '7x711') {
                    $created_user_sub_type = $districts[0];
                } else {
                    $created_user_sub_type = $request->get('district');
                }
            } else {
                $created_user_sub_type = Auth::user()->user_sub_type;
            }
            if ($request->get('user_type') == '12x431' || $request->get('user_type') == '12x432') {
                $users_type = $request->get('user_type');
                $type = explode('x', $users_type);
                $total_user = UsersModel::where('user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                    ->where('user_sub_type', '=', $created_user_sub_type)
                    ->count();
                if ($total_user >= CommonFunction::maxAgencyUser()) {
                    Session::flash('error', 'Sorry! Your user limit has been exceed.');
                    return Redirect::back()->withInput();
                }
            }
            $data = array(
                'user_full_name' => $request->get('user_full_name'),
                'user_nid' => $request->get('user_nid'),
                'user_DOB' => CommonFunction::changeDateFormat($request->get('user_DOB'), true),
                'user_phone' => $request->get('user_phone'),
                'user_email' => $request->get('user_email'),
                'user_hash' => $token_no,
                'user_type' => $request->get('user_type'),
                'user_sub_type' => $created_user_sub_type, // for bank user, bank id will be inserted here
                'district' => $district,
                'thana' => $request->get('thana'),
                'user_social_type' => '',
                'user_status' => 'active',
                'is_approved' => 1,
                'user_agreement' => 0,
                'first_login' => 0,
                'user_verification' => 'no',
                'user_hash_expire_time' => new Carbon('+6 hours'),
                'bank_branch_id' => $request->get('bank_branch_id')//for bank user, bank branch id will be inserted here
            );

            if (Auth::user()->user_type == '1x101' || Auth::user()->user_type == '11x422') {
                $data['code'] = BankBranch::where('id', $request->get('bank_branch_id'))->pluck('code');

            }

            $user_data = UsersModel::create($data);

            $user_id = $user_data->id;

            if ($request->get('user_type') == '7x711' AND $districts) {
                foreach ($districts as $district) {
                    if ($district != '') {
                        SbDistricts::create(array(
                            'user_id' => $user_id,
                            'district_id' => $district,
                            'created_by' => Auth::user()->id
                        ));
                    }
                }
            }

            $email = $request->get('user_email');
            $verify_link = 'users/verify-created-user/' . ($encrypted_token);

            $body_msg = "হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমে অ্যাকাউন্ট খোলার অনুরোধ করার জন্য আপনাকে ধন্যবাদ। <br/>
                                  আপনার ইমেইল অ্যাকাউন্টটি নিশ্চিত করার জন্য নিম্নোক্ত লিংকে ক্লিক করুন। লিংকটির মেয়াদ ছয় ঘন্টা।
                                <br/> <a href='" . url($verify_link) . "'>আপনার প্রদত্ত ইমেইল অ্যাকাউন্টটি নিশ্চিত করুন</a>";

            $data = array(
                'header' => 'Please verify your email address',
                'param' => $body_msg
            );

            \Mail::send('users::message', $data, function ($message) use ($email) {
                $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                    ->to($email)
                    ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের অ্যাকাউন্ট সম্পর্কিত তথ্য');
            });

            \Session::flash('success', 'User has been created successfully! An email has been sent to the user for account activation.');
            return redirect('users/create-new-user');
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.' . $e->getMessage());
            return Redirect::back()->withInput();
        }
    }

    // Verifying new users created by admin
    public function verifyCreatedUser($encrypted_token)
    {
        if (!$encrypted_token) {
            \Session::flash('error', 'Invalid Token. Please try again...');
            return redirect('login');
        }
        try {
            $user = UsersModel::where('user_hash', Encryption::decode($encrypted_token))->first();
            if (!$user) {
                \Session::flash('error', 'Invalid Token. Please try again...');
                return redirect('login');
            }
            $currentTime = new Carbon;

            if ($currentTime >= $user->user_hash_expire_time) {
                Session::flash('error', 'Verifying link is expired (Validity period is 6 hours). Please sign-up again to continue.');
                return redirect('\login');
            }

            if ($user->user_verification == 'no') {
                return view('users::verify-created-user', compact('encrypted_token'));
            } else {
                \Session::flash('error', 'Invalid Token! Please sign-up again to continue');
                return redirect('users/reSendEmail');
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back();
        }
    }

    function createdUserVerification($encrypted_token, Request $request, UsersModel $usersmodel)
    {
        $user = UsersModel::where('user_hash', Encryption::decode($encrypted_token))->first();
        $email = $user->user_email;
        $user_password = str_random(10);
        try {
            if (!$user) {
                \Session::flash('error', 'Invalid token! Please sign up again to complete the process');
                return redirect('create');
            }

            $this->validate($request, [
                'user_agreement' => 'required',
            ]);

            $data = array(
                'user_agreement' => $request->get('user_agreement'),
                'password' => Hash::make($user_password),
                'user_verification' => 'yes',
                'user_hash' => $user->id . time()
            );

//            $usersmodel->chekced_verified($encrypted_token, $data);

            UsersModel::where('id', $user->id)->update($data);

            $body_msg = "আপনার পাসওয়ার্ড: <strong><code>" . $user_password . '</code></strong>';
            $body_msg .= "<br/>এটি সিস্টেম হতে সরাসরি প্রদত্ত, যা কেউ জানেন না। তবুও নিরাপত্তার স্বার্থে আপনি সিস্টেমে ঢোকার পর অবশ্যই তা পরিবর্তন করতে হবে।
                                                <br/><br/>ধন্যবাদান্তে, <br/> হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ";

            $email_data = array(
                'header' => 'Account Access Information',
                'param' => $body_msg
            );
            \Mail::send('users::message', $email_data, function ($message) use ($email) {
                $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                    ->to($email)
                    ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের অ্যাকাউন্ট সম্পর্কিত তথ্য');
            });

            \Session::flash('success', 'An account activation message has been sent to your email address. Please check your email');
            return redirect('login');
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function support()
    {
        $faqs = Faq::leftJoin('faq_multitypes', 'faq.id', '=', 'faq_multitypes.faq_id')
            ->leftJoin('faq_types', 'faq_multitypes.faq_type_id', '=', 'faq_types.id')
            ->where('status', 'public')
            ->where('faq_types.name', 'login')
            ->get(['question', 'answer', 'status', 'faq_type_id as types', 'name as faq_type_name', 'faq.id as id']);

        return view("users::support", compact('faqs'));
    }

    public function helpdeskContact()
    {
        return view("users::helpdesk-contact");
    }

    public function getUISClist(Request $request)
    {
        $results = Uisc::where('name', 'LIKE', '%' . $request->get('q') . '%')->get(['name', 'id']);

        $data = array();
        foreach ($results as $key => $value) {
            $data[] = array('value' => $value->name, 'id' => $value->id);
        }
        return json_encode($data);
    }

    public function getBanklist(Request $request)
    {
        $results = Bank::where('name', 'LIKE', '%' . $request->get('q') . '%')->get(['name', 'id']);

        $data = array();
        foreach ($results as $key => $value) {
            $data[] = array('value' => $value->name, 'id' => $value->id);
        }

        return json_encode($data);
    }

    /**
     * To get Branches list according to bankID
     * @param Request $request
     * @return string
     */
    public function getBankBranchList(Request $request)
    {
        $branch_list = BankBranch::where('bank_id', $request->get('bank_id'))->orderBy('name', 'ASC')->get(['name', 'id']);

        $data = array();
        foreach ($branch_list as $key => $value) {
            $data[] = array('name' => $value->name, 'id' => $value->id);
        }

        return json_encode($data);
    }

    public function validateAutoCompleteData(Request $request, $type)
    {
        if ($type == 'agency') {
            $group_id = $request->get('group_id');
            $count = Agency::where(['id' => $group_id])->count();
        } else if ($type == 'UISC') {
            $agency_name = $request->get('UISC_name');
            $count = Uisc::where(['name' => $agency_name])->count();
        }
        if ($count > 0) {
            $count = 1;
        } else {
            $count = 0;
        }
        return $data = ['responseCode' => 1, 'data' => array('exist' => $count)];
    }

    public function getAgencylist(Request $request)
    {
        $results = Agency::where('name', 'LIKE', '%' . $request->get('q') . '%')
            ->orWhere('license_no', 'LIKE', '%' . $request->get('q') . '%')
            ->get(['name', 'license_no', 'id']);

        $data = array();
        foreach ($results as $key => $value) {
            $data[] = array('value' => $value->license_no . ' ' . $value->name, 'id' => $value->id);
        }
        return json_encode($data);
    }

    public function getAccessLogData()
    {
        $user_logs = UserLogs::where('user_id', '=', Auth::user()->id)
            ->limit(20)
            ->orderBy('user_logs.id', 'desc')
            ->get(['user_id', 'ip_address', 'login_dt', 'logout_dt']);


        return Datatables::of($user_logs)
            ->removeColumn('user_id')
            ->make(true);
    }

    public function twoStep()
    {
        return view("users::two-step");
    }

    public function checkTwoStep(Request $request)
    {
        try {
            $steps = $request->get('steps');
            $code = rand(1000, 9999);
            $body_msg = "Security code for 2nd step login is: <strong><code>" . $code . "</code></strong>";

            $user_email = Auth::user()->user_email;
            $user_phone = Auth::user()->user_phone;
            $token = $code . '-' . Auth::user()->id;
            $encrypted_token = Encryption::encode($token);
            UsersModelEditable::where('user_email', $user_email)->update(['auth_token' => $encrypted_token]);

            if ($steps == 'email') {
                $email_data = array(
                    'header' => 'Information',
                    'param' => $body_msg
                );
                \Mail::send('users::message', $email_data, function ($message) use ($user_email) {
                    $message->from($this->email_sender_add, 'Hajj Pre-registration system')
                        ->to($user_email)
                        ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের অ্যাকাউন্ট সম্পর্কিত তথ্য');
                });
            } else {
                $notification = new Notification();
                $notification->sendSecondStepSMS($code);
            }
            if ($request->get('req_dta') != null) {
                $req_dta = $request->get('req_dta');
                return view("users::check-two-step", compact('steps', 'user_email', 'user_phone', 'req_dta'));
            } else {
                return view("users::check-two-step", compact('steps', 'user_email', 'user_phone'));
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function verifyTwoStep(Request $request)
    {
        $this->validate($request, [
            'security_code' => 'required',
        ]);
        try {
            $security_code = trim($request->get('security_code'));
            $user_id = Auth::user()->id;
            $token = $security_code . '-' . $user_id;
            $encrypted_token = Encryption::encode($token);
            $count = UsersModel::where('id', $user_id)->where(['auth_token' => $encrypted_token])->count();
            UsersModel::where('id', $user_id)->update(['auth_token' => '']);

            // Profile updated related
            if ($request->get('req_dta') != null) {
                $req_dta = (array)json_decode(Encryption::decode($request->get('req_dta')));

                if ($count > 0) {
                    //=====================updating information=========================
                    $auth_token_allow = 0;
                    if (isset($req_dta['auth_token_allow']) == '1') {
                        $auth_token_allow = 1;
                    }

                    if (substr($req_dta['user_phone'], 0, 2) == '01') {
                        $mobile_no = '+88' . $req_dta['user_phone'];
                    } else {
                        $mobile_no = $req_dta['user_phone'];
                    }
                    $type = explode('x', Auth::user()->user_type);
                    $is_address_change = 0;
                    if (in_array($type[0], CommonFunction::firstTimeAddressChangeUserType())) {
                        if (isset($req_dta['district']) || isset($req_dta['thana'])) {
                            $is_address_change = 1;
                        }
                    }
                    $userData = UsersModelEditable::find(Auth::user()->id);
                    $userData->user_full_name = $req_dta['user_full_name'];
                    $userData->auth_token_allow = $auth_token_allow;
                    $userData->user_DOB = Carbon::createFromFormat('d-M-Y', $req_dta['user_DOB'])->format('Y-m-d');
                    $userData->user_phone = $mobile_no;
                    $userData->is_address_change = $is_address_change;
                    $userData->district = $req_dta['district'];
                    $userData->thana = $req_dta['thana'];
                    $userData->save();
                    //----------------------end----------------------------
                    Session::flash('success', "Updated profile successfully");
                    return redirect('users/profileinfo');
                } else {
                    Session::flash('error', "Security Code doesn't match.");
                    return redirect('/users/two-step/profile-update?req=' . $request->get('req_dta'));
                }
            } else {
                // Default two step verification
                if ($count > 0) {
                    Session::flash('success', "Security match successfully! Welcome to Pilgrims Pre-registration platform");
                    return redirect('dashboard');
                } else {

                    Session::flash('error', "Security Code doesn't match.");
                    return redirect('users/two-step');
                }
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }



    public function forceLogout($user_id)
    {
        $id = Encryption::decodeId($user_id);
        $loginController = new LoginController();
        $loginController::killUserSession($id);
        Session::flash('success', "User has been successfully logged out by force!");
        return redirect('users/lists');
    }

    public function extentVerificationTime($user_id)
    {
        UsersModel::where('id', Encryption::decodeId($user_id))->update(['user_hash_expire_time' => Carbon::now()->addHour(1)]);
        return redirect()->back();
    }

    public function getUserSession(Request $request)
    {
        if (Auth::user()) {
            $checkSession = UsersModel::where(['id' => Auth::user()->id, 'login_token' => Encryption::encode(Session::getId())])->count();
            if ($checkSession >= 1) {
                $data = ['responseCode' => 1, 'data' => 'matched'];
            } else {
                Auth::logout();
                $data = ['responseCode' => -1, 'data' => 'not matched'];
            }
        } else {
            Auth::logout();
            $data = ['responseCode' => -1, 'data' => 'closed'];
        }

        $LgController = new LoginController;
        if (!$LgController->_checkSecurityProfile($request)) {
            Auth::logout();
            $data = ['responseCode' => -1, 'data' => 'Security Profile does not matched'];
        }

        return response()->json($data);
    }
    /*     * ******************* End of Users Controller Class ********************** */
}
