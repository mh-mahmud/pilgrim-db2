<?php namespace App\Modules\Registration\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Group\Models\Group;
use App\Modules\Payment\Models\Config;
use App\Modules\Payment\Models\Payment;
use App\Modules\Payment\Models\PdfGenerator;
use App\Modules\Payment\Models\RefundRequest;
use App\Modules\Pilgrim\Controllers\PilgrimController;
use App\Modules\Pilgrim\Models\Occupation;
use App\Modules\Pilgrim\Models\PassportPlace;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Registration\Models\MaharamRelationship;
use App\Modules\Registration\Models\Registration;
use App\Modules\Registration\Models\RegPilgrimNid;
use App\Modules\RegistrationPayment\Models\RegistrationPayment;
use App\Modules\Sb\Models\Sb;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Settings\Models\HajjSessions;
use App\Modules\Users\Models\AreaInfo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;
use App\Modules\Settings\Models\Agency;

class RegistrationController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
        ACL::db_reconnect();
    }
    public function index()
    {
        return view("Registration::pilgrim-list");
    }

    /**
     * Getting eligible pilgrim list
     * @param Registration $registrationModel
     * @return
     */
    public function getEligiblePilgrimList(Registration $registrationModel){
        $mode = ACL::getAccsessRight('reg-application', 'V');
        $eligible_pilgrim_list = $registrationModel->getList();
        return Datatables::of($eligible_pilgrim_list)
            ->addColumn('action', function ($pilgrim) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('pilgrim-profile/' . Encryption::encodeId($pilgrim->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a> &nbsp;';
                } else
                    return '';
            })
            ->addColumn('serial_no', function ($pilgrim) {
                if ($pilgrim->serial_no == 0) {
                    return '<span class="text-warning">Draft</span>';
                } else {
                    $prefix = ($pilgrim->is_govt=='Private' ? 'NG-':'G-');
                    return '<span class="text-success"><b>' .$prefix. $pilgrim->serial_no . '</b></span>';
                }
            })
            ->addColumn('location', function ($pilgrim) {
                if ($pilgrim->resident != 'Bangladeshi') {
                    return $pilgrim->district . ' (' . $pilgrim->nationality2 . ')';
                } else {
                    return $pilgrim->district;
                }
            })
            ->addColumn('name_age', function ($pilgrim) {
                return $pilgrim->full_name_english . ' (' . Carbon::createFromFormat('Y-m-d', $pilgrim->birth_date)->diffInYears() . 'Y' . ')';
            })
            ->editColumn('group_name', function ($pilgrim) {
                return trim(mb_substr(str_pad($pilgrim->group_name . "", 10, ' '), 0, 10));
            })
            ->removeColumn('id', 'birth_date', 'district','is_govt')
            ->make(true);
    }

    /*
     * @param $id -> Encoded PilgrimID
     *
     */
    public function create($id) {
        $decoded_pilgrim_id = Encryption::decodeId($id);
        if (!ACL::getAccsessRight('reg-application', 'A',$decoded_pilgrim_id))
            die('no access right!');
        if(Session::get('management_type')!='Government'){
            if(!CommonFunction::check_agency_reg_ability()){
                \Session::flash('error', 'The agency is not eligible for registraion. (error code: RC458)');
                return redirect('/dashboard');
            }
        }
        
        $image_config = CommonFunction::getImageConfig('IMAGE_SIZE');
        $profile_pic = CommonFunction::getPicture('pilgrim', $decoded_pilgrim_id);
        $pilgrim = Pilgrim::where('pilgrims.id',$decoded_pilgrim_id)->where('pilgrims.is_archived',0)
        ->leftJoin('pilgrims as pilgrims2','pilgrims.dependent_id','=','pilgrims2.id')
        ->first(['pilgrims.*','pilgrims2.tracking_no as depends_on_tracking_no',
            'pilgrims2.id as depends_on_pilgrim_id',
            'pilgrims2.is_registrable as depends_on_is_registrable',
            'pilgrims2.full_name_english as depends_on_full_name']);
        $season_info = HajjSessions::where('id',Session::get('active_session'))->first();
        // getting occupation list
        $occupation = ['' => 'Select One'] + Occupation::orderBy('name')->lists('name', 'id')->all();
        $groupId = $pilgrim->group_id;
        $district = [$pilgrim->district => $pilgrim->district] + AreaInfo::where('area_type', 2)->orderBy('area_nm_ban', 'asc')->lists('area_nm_ban', 'area_id')->all();
        $district_eng = ['' => 'Select One'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'asc')->lists('area_nm', 'area_id')->all();
        $maharam_relationship = ['' => 'Select One'] + MaharamRelationship::orderBy('name')->lists('name', 'id')->all();
        $passport_issue_places = PassportPlace::lists('place','id');
        $self = $pilgrim->identity == 'NID' ? ['' => 'None'] : [];
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);

        if ($type[0] == '10')
        { // 10 is for DC User/UNO/UDC
            $leader = $self + Group::orderBy('group_name')
                    ->where('user_type', Auth::user()->user_type)
                    ->where('user_sub_type', Auth::user()->user_sub_type)
                    ->where('is_govt', '=', $pilgrim->is_govt)
                    ->lists('group_name', 'id')->all();
        }
        else
        {
            $leader = $self + Group::orderBy('group_name')
                    ->where('user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                    ->where('user_sub_type', '=', Auth::user()->user_sub_type)
                    ->where('is_govt', '=', $pilgrim->is_govt)
                    ->lists('group_name', 'id')->all();
        }

        $passport_type = ['' => 'Select One', 'ordinary' => 'Ordinary', 'official' => 'Official', 'diplomatic' => 'Diplomatic'];
        return view("Registration::reg-pilgrim", compact('id', 'pilgrim', 'leader', 'district', 'district_eng', 'passport_type', 'passport_issue_places', 'profile_pic', 'image_config', 'dependable_list', 'occupation','maharam_relationship','season_info'));
    }

    /*
     * @param $id
     *
     */
    public function edit($id) {
        $decoded_pilgrim_id = Encryption::decodeId($id);
        if (!ACL::getAccsessRight('reg-application', 'E',$decoded_pilgrim_id))
            die('no access right!');
        if(Session::get('management_type')!='Government'){
            if(!CommonFunction::check_agency_reg_ability()){
                \Session::flash('error', 'The agency is not eligible for registraion. (error code: RC451)');
                return redirect('/dashboard');
            }
        }
        if(!CommonFunction::is_pilgrim_editable(Encryption::decodeId($id))){
            \Session::flash('error', 'The pilgrim can not edit, because it is already added in a registration voucher.');
            return redirect('pilgrim-profile/'.$id);
        }
        $image_config = CommonFunction::getImageConfig('IMAGE_SIZE');
        /* have to add checklist or Permission of edit */
        $profile_pic = CommonFunction::getPicture('pilgrim', $decoded_pilgrim_id);
        $season_info = HajjSessions::where('id',Session::get('active_session'))->first();
        $pilgrim = Pilgrim::where('pilgrims.id',$decoded_pilgrim_id)
            ->leftJoin('pilgrims as pl2','pl2.id','=','pilgrims.maharam_id')
            ->first(['pilgrims.*','pl2.full_name_english as maharam_name','pilgrims.maharam_id as maharamID','pl2.tracking_no as maharam_tracking_no']);
        $occupation = ['' => 'Select One'] + Occupation::orderBy('name_ban')->lists('name_ban', 'id')->all();
        $maharam_relationship = ['' => 'Select One'] + MaharamRelationship::orderBy('name')->lists('name', 'id')->all();

        // getting dependent pilgrims list
        $groupId = $pilgrim->group_id;
        $dependable_list = Pilgrim::where('group_id', '=', $groupId)
            ->where('id', '!=', $decoded_pilgrim_id)
            ->where("is_archived", 0)
            ->where("deleted", 0)
            ->where("payment_status", 0)
            ->where('gender', '=', 'male')
            ->where('birth_date', '<', DB::raw('date_add(now(), interval -18 year)'))
            ->lists('full_name_bangla', 'id');

        $passport_issue_places = PassportPlace::lists('place','id');
        $district = [$pilgrim->district => $pilgrim->district] + AreaInfo::where('area_type', 2)->orderBy('area_nm_ban', 'asc')->lists('area_nm_ban', 'area_nm_ban')->all();
        $district_eng = ['' => 'Select One'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'asc')->lists('area_nm', 'area_id')->all();

        $self = $pilgrim->identity == 'NID' ? ['' => 'None'] : [];
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);

        if ($type[0] == '10')
        { // 10 is for DC User/UNO/UDC
            $leader = $self + Group::orderBy('group_name')
                    ->where('user_type', Auth::user()->user_type)
                    ->where('user_sub_type', Auth::user()->user_sub_type)
                    ->where('is_govt', '=', $pilgrim->is_govt)
                    ->lists('group_name', 'id')->all();
        }
        else
        {
            $leader = $self + Group::orderBy('group_name')
                    ->where('user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                    ->where('user_sub_type', '=', Auth::user()->user_sub_type)
                    ->where('is_govt', '=', $pilgrim->is_govt)
                    ->lists('group_name', 'id')->all();
        }

        $passport_type = ['' => 'Select One', 'ordinary' => 'Ordinary', 'official' => 'Official', 'diplomatic' => 'Diplomatic'];

        return view("Registration::edit-reg-pilgrim", compact('id', 'pilgrim', 'leader', 'passport_issue_places', 'district', 'district_eng', 'passport_type', 'profile_pic', 'image_config', 'dependable_list', 'occupation','maharam_relationship','season_info'));
    }


    public function storeRegData($id,$passport_no, Request $request){
        $decoded_pilgrim_id = Encryption::decodeId($id);
        if (!ACL::getAccsessRight('reg-application', 'A',$decoded_pilgrim_id))
            die('no access right!');
        try {
            if (Session::get('management_type') != 'Government') {
                if (!CommonFunction::check_agency_reg_ability()) {
                    \Session::flash('error', 'The agency is not eligible for registraion. (error code: RC452)');
                    return redirect('/dashboard');
                }
            }

            $rules = [
                'mother_name' => 'required',
                'mobile' => 'required',
                'marital_status' => 'required',
                'pass_type' => 'required',
                'passport_no' => 'required',
                'pass_issue_date' => 'required',
                'pass_exp_date' => 'required',
                'pass_issue_place_id' => 'required',
                'pass_district' => 'required',
                'pass_thana' => 'required',
                'pass_village' => 'required',
                'pass_post_code' => 'required'
            ];
            $is_passport_unique = Registration::isPassportUnique($request->get('passport_no'));
            if (!$is_passport_unique) {
                \Session::flash('error', 'Please enter valid passport number.');
                return redirect('registration/application/create/' . $id . '/' . $passport_no)->withInput();
            }

            $pilgrim_info = Registration::where('id', $decoded_pilgrim_id)->where('is_archived',0)->first(['gender', 'birth_date']);
            // for marital status
            if (strtolower($request->get('marital_status')) == 'married') {
                $rules['spouse_name'] = 'required';
            }
            if ($pilgrim_info->gender == 'female' || Carbon::createFromFormat('Y-m-d', $pilgrim_info->birth_date)->diffInYears() < 18) {
                $rules['maharam_tracking_no'] = 'required';
                $rules['maharam_relation'] = 'required';
                // validating mahramID
                $mahramID = $request->get('maharamID');
                if ($mahramID == '') {
                    \Session::flash('error', 'Please select maharam.');
                    return redirect('registration/application/create/' . $id . '/' . $passport_no)->withInput();
                } else {
                    // verify maharam
                    $is_eligible_maharam = Registration::
                    where('id', Encryption::decodeId($mahramID))
                        ->where('gender', 'male')
                        ->where('is_registrable', 1)
                        ->where('is_archived',0)
                        ->where('birth_date', '<=', DB::raw('date_add(now(), interval -18 year)'))->get();
                    if (count($is_eligible_maharam) == 0) {
                        \Session::flash('error', 'Please select maharam.');
                        return redirect('registration/application/create/' . $id . '/' . $passport_no)->withInput();
                    }
                }
            }
            $this->validate($request, $rules);
            if ($request->get('passport_no') != Encryption::decodeId($passport_no)) {
                \Session::flash('error', 'You passport does not matched.');
                return redirect('registration/application/create/' . $id . '/' . $passport_no)->withInput();
            }
            $pilgrim = Registration::
            where(function ($query) {
                    $users_type = Auth::user()->user_type;
                    $type = explode('x', $users_type);
                    if ($type[0] == '12') { // 12 is for Agency Users
                        $query->where('pilgrims.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                            ->where('pilgrims.pre_reg_agency_id', '=', Auth::user()->user_sub_type)
                            ->where('pilgrims.is_govt', 'Private');
                    } else {
                        $query->where('pilgrims.is_govt', 'Government');
                    }
                })
                ->leftJoin('pilgrim_listing as pl', 'pilgrims.pilgrim_listing_id', '=', 'pl.id')
                ->leftJoin('hajj_sessions as hs', 'pl.session_id', '=', 'hs.id')
                ->where('pl.is_registrable', 1)
                ->where('pl.listing_type', 'primary')
                ->where('hs.state', 'active')
                ->where('pilgrims.is_archived',0)
                ->where('pilgrims.id', $decoded_pilgrim_id)
                ->first(['hs.pass_expire_date']);
            if (count($pilgrim) == 0) {
                \Session::flash('error', 'You are not eligible for registration.');
            } elseif (CommonFunction::changeDateFormat($request->get('pass_exp_date'), true) < $pilgrim->pass_expire_date) {
                \Session::flash('error', 'Passport expire date must be greater than ' . $pilgrim->pass_expire_date);
                return redirect('registration/application/create/' . $id . '/' . $passport_no)->withInput();
            } else {
                $passport_validation_mode = Configuration::where('caption', 'REG_PASSPORT_VALIDATION')->pluck('value');
                if ($passport_validation_mode == 0) {
                    $pass_issue_date = CommonFunction::changeDateFormat($request->get('pass_issue_date'), true);
                    $pass_exp_date = CommonFunction::changeDateFormat($request->get('pass_exp_date'), true);
                    $pilgrim_data = array(
                        'father_name_english' => $request->get('father_name'),
                        'mother_name_english' => $request->get('mother_name'),
                        'mobile' => $request->get('mobile'),
                        'marital_status' => $request->get('marital_status'),
                        'spouse_name' => $request->get('spouse_name'),
                        'occupation' => $request->get('occupation'),
                        'pass_type' => $request->get('pass_type'),
                        'passport_no' => $request->get('passport_no'),
                        'pass_issue_date' => $pass_issue_date,
                        'pass_exp_date' => $pass_exp_date,
                        'pass_issue_place_id' => $request->get('pass_issue_place_id'),
                        'pass_district' => $request->get('pass_district'),
                        'pass_thana' => $request->get('pass_thana'),
                        'pass_village' => $request->get('pass_village'),
                        'pass_post_code' => $request->get('pass_post_code'),
                        'is_registrable' => 1,
                        'reg_user_type' => Auth::user()->user_type,
                        'user_sub_type' => Auth::user()->user_sub_type,
                        'reg_created_by' => Auth::user()->id,
                        'reg_updated_by' => Auth::user()->id,
                        'reg_created_at' => Carbon::now()
                    );
                    // For agency type
                    if (Auth::user()->user_type == '12x431' || Auth::user()->user_type == '12x432') {
                        $pilgrim_data['reg_agency_id'] = Auth::user()->user_sub_type;
                    }else{
                        // For all other government type of users
                        $pilgrim_data['reg_agency_id'] = 0;
                    }
                    if ($pilgrim_info->gender == 'female' && strtolower($request->get('marital_status')) == 'married') {
                        $pilgrim_data['husband_name'] = $request->get('husband_name');
                    }
                    if ($pilgrim_info->gender == 'female' || Carbon::createFromFormat('Y-m-d', $pilgrim_info->birth_date)->diffInYears() < 18) {
                        $pilgrim_data['maharam_id'] = Encryption::decodeId($request->get('maharamID'));
                        $pilgrim_data['maharam_relation'] = $request->get('maharam_relation');
                    }
                    // when passport validation is off
                    Registration::where('id', $decoded_pilgrim_id)
                        ->update($pilgrim_data);
                    \Session::flash('success', 'Registration successfull.');
                } elseif ($passport_validation_mode == 1) {
                    // when passport validation is on

                }
            }
            return redirect('registration/application');
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return redirect('registration/application');
        }
    }


    public function updateRegData($id,Request $request){

        $decoded_pilgrim_id = Encryption::decodeId($id);
        if (!ACL::getAccsessRight('reg-application', 'E',$decoded_pilgrim_id))
            die('no access right!');
        try{
        if(Session::get('management_type')!='Government'){
            if(!CommonFunction::check_agency_reg_ability()){
                \Session::flash('error', 'The agency is not eligible for registraion. (error code: RC453)');
                return redirect('/dashboard');
            }
        }
        if(!CommonFunction::is_pilgrim_editable(Encryption::decodeId($id))){
            \Session::flash('error', 'The pilgrim can not edit, because it is already added in a registration voucher.');
            return redirect('pilgrim-profile/'.$id);
        }

        $mobile_no_validate = CommonFunction::validateMobileNumber($request->get('mobile'));
        if ($mobile_no_validate != 'ok') {
            \Session::flash('error', $mobile_no_validate);
            return redirect('pilgrim-profile/edit/' . $id)->withInput();
        }

        $rules = [
            'mother_name' => 'required',
            'mobile' => 'required|min:11',
            'marital_status' => 'required',
            'pass_type' => 'required',
            'passport_no' => 'required',
            'pass_issue_date' => 'required',
            'pass_exp_date' => 'required',
            'pass_issue_place_id' => 'required',
            'pass_district' => 'required',
            'pass_thana' => 'required',
            'pass_village' => 'required',
            'pass_post_code' => 'required'
        ];
        $pilgrim_info = Registration::where('pilgrims.id',$decoded_pilgrim_id)
            ->leftJoin('pilgrim_listing as pl','pilgrims.pilgrim_listing_id','=','pl.id')
            ->leftJoin('hajj_sessions as hs','pl.session_id','=','hs.id')
            ->where('pilgrims.is_archived',0)
            ->first(['gender','birth_date','hs.pass_expire_date']);

         if(!$pilgrim_info)
         {
             \Session::flash('error', 'Request information is invalid!!!');
             return redirect('registration/application');
         }


        // When pilgrim is married
        if(strtolower($request->get('marital_status'))=='married'){
            $rules['spouse_name'] = 'required';
            $spouse_name = $request->get('spouse_name');
        } else {
            $spouse_name = "";
        }
        if($pilgrim_info->gender=='female' || Carbon::createFromFormat('Y-m-d', $pilgrim_info->birth_date)->diffInYears()<18){
            $rules['maharam_tracking_no'] = 'required';
            $rules['maharam_relation'] = 'required';
            $mahramID = $request->get('maharamID');
            if($mahramID==''){
                \Session::flash('error', 'Please select maharam.');
                return redirect('registration/application/edit/'.$id);
            }else{
                // verify maharam
                $is_eligible_maharam = Registration::
                where('id',Encryption::decodeId($mahramID))
                    ->where('gender','male')
                    ->where('is_registrable',1)
                    ->where('birth_date', '<=', DB::raw('date_add(now(), interval -18 year)'))->get();
                if(count($is_eligible_maharam)==0){
                    \Session::flash('error', 'Please select maharam.');
                    return redirect('registration/application/edit/'.$id)->withInput();
                }
            }
        }
        $this->validate($request, $rules);
        $passport_validation_mode = Configuration::where('caption','REG_PASSPORT_VALIDATION')->pluck('value');
        if($passport_validation_mode==0){
            $pass_issue_date = CommonFunction::changeDateFormat($request->get('pass_issue_date'), true);
            $pass_exp_date = CommonFunction::changeDateFormat($request->get('pass_exp_date'), true);
            if($pass_exp_date < $pilgrim_info->pass_expire_date){
                \Session::flash('error', 'Passport expire date must be greater than '.$pilgrim_info->pass_expire_date);
                return redirect('registration/application/edit/'.$id)->withInput();
            }
            $pilgrim_data = array(
                'father_name_english' => $request->get('father_name'),
                'mother_name_english' => $request->get('mother_name'),
                'mobile' => $request->get('mobile'),
                'marital_status' => $request->get('marital_status'),
                'spouse_name' => $spouse_name,
                'occupation' => $request->get('occupation'),
                'pass_type' => $request->get('pass_type'),
                'passport_no' => $request->get('passport_no'),
                'pass_issue_date' => $pass_issue_date,
                'pass_exp_date' => $pass_exp_date,
                'pass_issue_place_id' => $request->get('pass_issue_place_id'),
                'pass_district' => $request->get('pass_district'),
                'pass_thana' => $request->get('pass_thana'),
                'pass_village' => $request->get('pass_village'),
                'pass_post_code' => $request->get('pass_post_code'),
                'is_registrable' => 1
            );
            if($pilgrim_info->gender=='female' && strtolower($request->get('marital_status'))=='married'){
                $pilgrim_data['husband_name'] = $request->get('husband_name');
            }
            if($pilgrim_info->gender=='female' || Carbon::createFromFormat('Y-m-d', $pilgrim_info->birth_date)->diffInYears()<18){
                $pilgrim_data['maharam_id'] = Encryption::decodeId($request->get('maharamID'));
                $pilgrim_data['maharam_relation'] = $request->get('maharam_relation');
            }
            // when passport validation is off
            Registration::where('id',$decoded_pilgrim_id)
                ->update($pilgrim_data);
            \Session::flash('success', 'Information updated successfully.');
        }elseif($passport_validation_mode==1){
            // when passport validation is on
        }
        return redirect('registration/application/edit/'.$id);
        } catch (\ValidationException $e) {
        }catch (\Exception $e) {
            return redirect('registration/application/edit/'.$id);
        }
    }

    public function canRefund($pilgrimID){
        $count = RefundRequest::where('pilgrim_id',$pilgrimID)->count();
        if($count>0){
            return RefundRequest::where('pilgrim_id',$pilgrimID)->whereIn('refund_status',[-11,-12])->count()==0;
        }
        return true;
    }

    /**
     * @parm $id -> PilgrimID
     */

    public function view($id)
    {
        $pilgrim_id = Encryption::decodeId($id);
        if (!ACL::getAccsessRight('reg-application', 'V',$pilgrim_id))
            die('no access right!');
        if(Session::get('management_type')!='Government'){
            if(!CommonFunction::check_agency_reg_ability()){
                \Session::flash('error', 'The agency is not eligible for registraion. (error code: RC454)');
                return redirect('/dashboard');
            }
        }
        $pilgrim = Pilgrim::leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.payment_status')
            ->leftJoin('group_payment', 'group_payment.id', '=', 'pilgrims.group_payment_id')
            ->leftJoin('area_info', 'area_info.area_id', '=', 'pilgrims.sb_district_id')
            ->leftJoin('area_info as ai_dist', 'ai_dist.area_id', '=', 'pilgrims.pass_district')
            ->leftJoin('area_info as ai_thana', 'ai_thana.area_id', '=', 'pilgrims.pass_thana')
            ->leftJoin('users', 'users.id', '=', 'pilgrims.sb_assigned_to')
            ->leftJoin('users as sb_user', 'sb_user.id', '=', 'pilgrims.sb_status_by')
            ->leftJoin('area_info as sb_district', 'sb_district.area_id', '=', 'sb_user.district')
            ->leftJoin('sb_status', 'sb_status.id', '=', 'pilgrims.sb_status_id')
            ->leftJoin('pilgrim_listing', 'pilgrims.pilgrim_listing_id', '=', 'pilgrim_listing.id')
            ->leftJoin('registration_voucher as rv', 'rv.id', '=', 'pilgrims.reg_voucher_id')
            ->leftJoin('occupation as oc', 'pilgrims.occupation', '=', 'oc.id')
            ->leftJoin('pilgrims as pl2','pl2.id','=','pilgrims.maharam_id')
            ->leftJoin('maharam_relationship as mr','pilgrims.maharam_relation','=','mr.id')
            ->where('pilgrims.id', $pilgrim_id)
            ->where('pilgrims.is_archived', 0)
            ->first([
                'pilgrim_listing.name as listedIn','pilgrim_listing.sb_verification as sb_verification',
                'payment_status.status_name as payment_status_name','users.user_full_name', 'area_info.area_nm',
                'area_info.area_nm_ban', 'pilgrims.*', 'group_payment.tracking_no as voucher',
                'group_payment.id as voucher_id', 'sb_status.status as sb_status', 'sb_status.status_en as sb_status_en',
                'ai_dist.area_nm as district_name','ai_thana.area_nm as thana_name','rv.tracking_no as reg_voucher_tracking_no',
                'oc.name as occupation', 'pl2.full_name_english as maharam_name','mr.name as maharam_relation','sb_user.user_full_name as sb_full_name','sb_district.area_nm_ban as sb_district_name']);
        if(!$pilgrim || $pilgrim->is_archived!=0){
            \Session::flash('error', 'Invalid pilgrim ID or pilgrim is archived.');
            return redirect()->back();
        }


        $profile_pic = CommonFunction::getPicture('pilgrim', $pilgrim_id);
        $birth_crt = CommonFunction::getPicture('birth_crt', $pilgrim_id);
        $nationality2 = CommonFunction::getPicture('nationality2', $pilgrim_id);

        $configuration = Config::lists('value', 'caption');

        $paymentInfo = Payment::leftJoin('payment_status', 'payment_status.id', '=', 'payment.payment_status')
            ->where('pilgrim_id', $pilgrim_id)
            ->orderBy('payment.created_at', 'desc')
            ->groupBy('payment_status.id')
            ->get();
        $reg_paymentInfo = RegistrationPayment::
            leftJoin('registration_voucher as rv', 'rv.id', '=', 'registration_payment.reg_voucher_id')
            ->leftJoin('hajj_packages', 'hajj_packages.id', '=', 'rv.hajj_package_id')
            ->LeftJoin('hajj_sessions','hajj_sessions.id','=','hajj_packages.sessions_id')
            ->leftJoin('bank_account as bap', 'bap.id', '=', 'rv.bank_account_id')
            ->leftJoin('bank as bpself', 'bpself.id', '=', 'rv.bank_id')
            ->leftJoin('bank_branches as bbpself', 'bbpself.id', '=', 'rv.branch_id')
            ->leftJoin('bank as bankGovt', 'bankGovt.id', '=', 'rv.session_bank_id')
            ->leftJoin('bank_branches as bankBrachGovt', 'bankBrachGovt.id', '=', 'rv.session_branch_id')

            ->leftJoin('payment_status', 'payment_status.id', '=', 'registration_payment.reg_payment_status')
            ->leftJoin('bank as receiveBank', 'receiveBank.id', '=', 'rv.voucher_receive_bank_id')
            ->leftJoin('bank_branches as receiveBranch', 'receiveBranch.id', '=', 'rv.voucher_receive_branch_id')
            ->leftJoin('users as receiveUser', 'receiveUser.id', '=', 'rv.received_by')
            ->leftJoin('users as rejectUser', 'rejectUser.id', '=', 'rv.rejected_by')
            ->leftJoin('users as confirmUser', 'confirmUser.id', '=', 'rv.confirmed_by')
            ->where('pilgrim_id', $pilgrim_id)
            ->first([
                'rv.*',
                'bpself.id as pvt_self_bank_id',
                'bpself.name as pvt_self_bank_name',
                'bbpself.name as pvt_self_bank_branch_name',
                'bap.account_no as pvt_self_bank_account_no',
                'bap.account_holder as pvt_self_bank_account_holder',
                'bankGovt.name as govt_bank_name',
                'bankBrachGovt.name as govt_branch_name',
                'rv.session_account_number as govt_bank_account_name',

                'registration_payment.*',
                'receiveBank.name as receive_bank_name',
                'receiveBranch.name as receive_branch_name',
                'receiveUser.user_full_name as receive_by_username',
                'rejectUser.user_full_name as reject_by_username',
                'confirmUser.user_full_name as confirm_by_username',
                'registration_payment.payment_type',
                'payment_status.status_name as reg_payment_status_name'
            ]);
        /*$refundInfo = RefundRequest::leftJoin('payment_status', 'payment_status.id', '=', 'refund_request.refund_status')
            ->where('pilgrim_id',$pilgrim_id)
            ->select('refund_request.*','payment_status.status_name')
            ->first();
        dd($refundInfo);*/
        $refundInfoLastTwo = RefundRequest::leftJoin('payment_status', 'payment_status.id', '=', 'refund_request.refund_status')
            ->where('pilgrim_id', $pilgrim_id)
            ->orderBy('refund_request.id','DESC')
            ->select('refund_request.*', 'payment_status.status_name')
            ->limit(2);
        $canRefund = $this->canRefund($pilgrim_id);
        if (Auth::user()->user_type == '7x712') {
            $sbReportInfo = Sb::leftJoin('sb_status', 'sb_status.id', '=', 'sb_report.status_id')
                ->leftJoin('pilgrims as pilgrims', 'pilgrims.id', '=', 'sb_report.pilgrim_id')
                ->where('pilgrim_id', $pilgrim_id)
                ->orderBy('sb_report.created_at', 'desc')
                ->get(['sb_status.status', 'sb_status.status_en', 'sb_report.status_id', 'sb_report.details', 'sb_report.sb_ref_no', 'pilgrims.sb_ref_no_1', 'sb_report.updated_by', 'sb_report.updated_at']);
        } else if (Auth::user()->user_type == '7x713') {
            $sbReportInfo = Sb::leftJoin('sb_status', 'sb_status.id', '=', 'sb_report.status_id')
                ->join('pilgrims as pilgrims', function($join) {
                    $join->on('pilgrims.id', '=', 'sb_report.pilgrim_id');
                })
                ->Where(function($query)use ($pilgrim) {
                    if (Auth::user()->id == $pilgrim->sb_assigned_to) {

                    } else {
                        $query->where('sb_report.created_by', Auth::user()->id);
                    }
                })
                ->where('pilgrim_id', $pilgrim_id)
                ->orderBy('sb_report.created_at', 'desc')
                ->get(['sb_status.status', 'sb_status.status_en', 'sb_report.status_id', 'sb_report.details', 'sb_report.sb_ref_no', 'pilgrims.sb_ref_no_1', 'sb_report.updated_by', 'sb_report.updated_at']);
        } else {
            $sbReportInfo = Sb::leftJoin('sb_status', 'sb_status.id', '=', 'sb_report.status_id')
                ->join('pilgrims as pilgrims', function($join) {
                    $join->on('pilgrims.id', '=', 'sb_report.pilgrim_id');
                    $join->on('pilgrims.sb_data_status', '=', DB::raw("'Published'"));
                })
                ->where('pilgrim_id', $pilgrim_id)
                ->orderBy('sb_report.created_at', 'desc')->limit(1)
                ->get(['sb_status.status', 'sb_status.status_en', 'sb_report.status_id', 'sb_report.details', 'sb_report.sb_ref_no', 'pilgrims.sb_ref_no_1', 'sb_report.updated_by', 'sb_report.updated_at']);
        }
        $bank_payment = Payment::leftJoin('bank', 'payment.bank_id', '=', 'bank.id')
            ->leftJoin('users', 'payment.confirmed_by', '=', 'users.id')
            ->where('pilgrim_id', $pilgrim_id)
            ->first(['payment.id as payment_id', 'bank.name as bank_name', 'payment.branch_code', 'payment.ref_no', 'payment.created_at as trxn_period',
                'payment.details as payment_details', 'users.user_full_name as bank_user_name', 'users.code']);

        //$pdfGenerator = [];
        //(Disabled due to decision)
        /*if ($pilgrim->reg_payment_status == 12)
            $pdfGenerator = PdfGenerator::createSingleRegCertificate($pilgrim_id);*/
        $regAgencyInfo = Agency::find($pilgrim->reg_agency_id);
        return view("Registration::view-pilgrim", compact('pilgrim', 'paymentInfo','reg_paymentInfo', 'refundInfoLastTwo', 'sbReportInfo', 'bank_payment', 'profile_pic', 'birth_crt', 'nationality2', 'configuration','regAgencyInfo','canRefund'));
    }


    /**
     * @param $param
     * @param Request $request
     * @return array
     */
    public function ajaxRequest($param,Request $request){

        if($param=='check-pilgrim-info'){
            $tracking_no = trim($request->get('tracking_no'));
            $passport_no = trim($request->get('passport_no'));
            $tracking_no_initial = substr($tracking_no,0,1);
            if($tracking_no==''){
                $data = ['responseCode' => 0, 'data' => 'Please enter tracking no.'];
            }elseif($tracking_no_initial!='M' && $tracking_no_initial!='N'){
                $data = ['responseCode' => 0, 'data' => 'Please enter valid tracking no.'];
            }else{
                $users_type = Auth::user()->user_type;
                $type = explode('x', $users_type);
                //with tracking no and passport no
                $result = Registration::
                leftJoin('pilgrim_listing as pl','pilgrims.pilgrim_listing_id','=','pl.id')
                    ->leftJoin('hajj_sessions as hs','pl.session_id','=','hs.id')
                    ->where('tracking_no',$tracking_no)
                    ->where('pilgrims.is_archived',0)
                    ->where(function($query) use ($type) {
                        if ($type[0] == '12') { // 12 is for Agency Users
                            $query->where('pilgrims.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                                ->where('pilgrims.pre_reg_agency_id', '=', Auth::user()->user_sub_type)
                                ->where('pilgrims.is_govt', 'Private');
                        }else {
                            $query->where('pilgrims.is_govt', 'Government');
                        }
                    })
                    ->first(['pilgrims.id as id','pilgrims.payment_status','pilgrims.sb_status_id as pilgrim_sb_status_id','pl.is_registrable as listing_is_registrable',
                        'pl.listing_type as listing_type','hs.state as session_state',
                        'pilgrims.is_registrable as pilgrims_is_registrable',
                        'pl.registration_start','pl.registration_end','pl.sb_verification as pl_sb_verification',
                        'pl.sb_status_id as required_sb_status_id','pilgrims.pilgrim_listing_id as pilgrim_listing_id','pl.session_id as active_season']);

                if(count($result)>0){
                    if($result->pilgrims_is_registrable==1){
                        $data = ['responseCode' => 0, 'data' => "The pilgrim is already registered."];
                    }elseif ($result->pilgrim_listing_id <=0 ){
                        $data = ['responseCode' => 0, 'data' => "The tracking number is not selected for the ". session('active_session_name')];
                    }
                    elseif ($result->active_season != session('active_session')){
                        $data = ['responseCode' => 0, 'data' => "The tracking number is not selected for the ". session('active_session_name')];
                    }
                    elseif($result->payment_status!=12){
                        $data = ['responseCode' => 0, 'data' => "Unpaid pilgrim is not allowed for registration."];
                    }elseif(  date('Y-m-d H:i:s') < $result->registration_start || date('Y-m-d H:i:s') > $result->registration_end){
                        $data = ['responseCode' => 0, 'data' => "Registration period is : ".$result->registration_start.' - '.$result->registration_end];
                    }elseif($result->listing_is_registrable==0){
                        $data = ['responseCode' => 0, 'data' => "The pilgrim list is not eligible for registration."];
                    }elseif($result->session_state!='active'){
                        $data = ['responseCode' => 0, 'data' => "The pilgrim is not in current season"];
                    }elseif($result->pl_sb_verification==1 && strpos($result->required_sb_status_id,"$result->pilgrim_sb_status_id")===false){
                        $data = ['responseCode' => 0, 'data' => "The pilgrim  is not verified by SB(Special Branch of Police)"];
                    }else{
                        $passport_validation_mode = Configuration::where('caption','REG_PASSPORT_VALIDATION')->pluck('value');
                        if($passport_validation_mode==0){
                            // when passport validation is off
                            $data = ['responseCode' => 1, 'data' => array('passport_no'=>Encryption::encodeId($passport_no),'pilgrim_id'=>Encryption::encodeId($result->id))];
                        }elseif($passport_validation_mode==1){
                            // when passport validation is on
                            $data = ['responseCode' => 0, 'data' => "Passport validation required, please contact with your system admin."];
                        }
                    }
                }else{
                    $data = ['responseCode' => 0, 'data' => "The pilgrim not found with tracking no: ".$tracking_no];
                }
            }
        }

        //searching maharam by tracking no
        elseif($param=='search-maharam-by-tracking-no'){
            $tracking_no = trim($request->get('maharam_tracking_no'));
            $self_tracking_no = trim($request->get('self_tracking_no'));
            $tracking_no_initial = substr($tracking_no,0,1);

            if($tracking_no==''){
                $data = ['responseCode' => 0, 'data' => "Please enter valid Tracking no."];
            }elseif($tracking_no==$self_tracking_no){
                $data = ['responseCode' => 0, 'data' => 'You can not be maharam of yourself.'];
            }elseif($tracking_no_initial!='M' && $tracking_no_initial!='N'){
                $data = ['responseCode' => 0, 'data' => 'Please enter valid Tracking no.'];
            }else{
                $pilgrim = Registration::where('tracking_no',trim($tracking_no))
                    ->where('reg_user_type',Auth::user()->user_type)
                    ->where('reg_agency_id',Auth::user()->user_sub_type)->first();
                if(count($pilgrim)==0){
                    $data = ['responseCode' => 0, 'data' => "Pilgrim not found."];
                }elseif($pilgrim->is_registrable==0){
                    $data = ['responseCode' => 0, 'data' => 'The pilgrim is not registered.'];
                }elseif($pilgrim->gender=='female' || Carbon::createFromFormat('Y-m-d', $pilgrim->birth_date)->diffInYears()<18){
                    $data = ['responseCode' => 0, 'data' => 'Female and minor pilgrim can not be assign as Maharam.'];
                }
                else{
                    $data = ['responseCode' => 1, 'data' => array('pilgrim_name'=>"Full Name: <b>".$pilgrim->full_name_english.'</b>','pilgrimID'=>Encryption::encodeId($pilgrim->id))];
                }
            }
        }elseif($param=='re-validate-nid'){
            $tracking_no = $request->get('tracking_no');
            $decoded_tracking_no = Encryption::decodeId($tracking_no);
            $re_nid = $request->get('re_nid');
            $re_dob = CommonFunction::changeDateFormat($request->get('re_dob'),true);
            $get_pilgrim_info = Registration::where('tracking_no',$decoded_tracking_no)->first(['national_id','id','birth_date']);
            if(isset($get_pilgrim_info) && count($get_pilgrim_info)) {
            if($re_nid=='' || $re_dob==''){
                $data = ['responseCode' => -5, 'data' => '', 'identity' => 'NID',
                    'flash_msg' => 'Please enter valid NID and DOB.'];
            }elseif(strlen($re_nid)!=4){
                $data = ['responseCode' => -5, 'data' => '', 'identity' => 'NID',
                    'flash_msg' => 'Please enter first four digits of NID.'];
            }else {
                // checking is already exist in reg_pilgrims_nid table
                if(strlen($get_pilgrim_info->national_id)==17){
                    $re_nid = $re_nid.(substr($get_pilgrim_info->national_id,4,13));
                }else{
                    $re_nid = $re_nid.$get_pilgrim_info->national_id;
                }
                $response = RegPilgrimNid::where(['nid' => $re_nid, 'dob' => $re_dob])->first(['verification_flag', 'responses', 'id']);
                if (!$response) {
                    //if not found the nid than insert the NID
                    $newNid = array('nid' => $re_nid, 'dob' => $re_dob, 'verification_flag' => 0);
                    try {
                        RegPilgrimNid::create($newNid);
                    } catch (\Exception $e) {
                        //
                    }
                    $data = ['responseCode' => 0, 'data' => '', 'identity' => 'NID',
                        'flash_msg' => 'Initiated..'];
                } else {
                    if ($response->verification_flag == 0) { // Just inserted
                        $data = ['responseCode' => 0, 'data' => '', 'identity' => 'NID',
                            'flash_msg' => 'initiated, please wait..'];
                    } elseif ($response->verification_flag == 1) { // Valid NID
                        $res = $this->getNidData($re_nid, $re_dob, $get_pilgrim_info->national_id, $get_pilgrim_info->birth_date);
                        $data = ['responseCode' => 1, 'data' => $res, 'identity' => 'NID',
                            'flash_msg' => $res];
                    } elseif ($response->verification_flag == -1) { // Sent to EC Server
                        $data = ['responseCode' => -1, 'data' => '', 'identity' => 'NID',
                            'flash_msg' => 'Sent to EC Server, please wait..'];
                    } else { // Invalid NID
                        RegPilgrimNid::where('id', $response->id)
                            ->update(['verification_flag' => 0, 'no_of_try' => 0]);
                        $data = ['responseCode' => -9, 'data' => '', 'identity' => 'NID',
                            'flash_msg' => 'Invalid NID or DOB.'];
//                        'flash_msg' => 'NID re-submitted.'];
                    }
                }
            }
            }else{
                $data = ['responseCode' => 0, 'data' => '', 'identity' => 'NID',
                    'flash_msg' => 'Invalid pilgrim information.'];
            }
        }else{

        }
        return $data;
    }

    public function searchPilgrim(Request $request, Registration $registration){
        $search_result = $registration->getSearchList(trim($request->get('q')));
        return view("Registration::search-list", compact('search_result'));
    }

    public function getNidData($nid,$dob,$prev_nid, $prev_dob) {
        // set condition for query
        $condition = ['nid' => $nid, 'dob' => $dob, 'verification_flag' => 1];
    try{
        // if response found
        if (RegPilgrimNid::where($condition)->count() >= 1) {
            $result = RegPilgrimNid::where($condition)->first(['responses']);
            $nidDataDecoded = json_decode($result->responses);
            if ($nidDataDecoded != null && $nidDataDecoded->return) {
                $nidData = (object) $this->obj2ArrayForNID($nidDataDecoded->return);
                if ($nidData == null) {
                    RegPilgrimNid::where('nid', $nid)->where('dob', $dob)->update(['verification_flag' => '0', 'no_of_try' => '0']);
                    return 'NID Data is Invalid, we have re-send NID for verification! (209)';
                }else{
                    //updating pilgrim full_name_english and DOB
                    Pilgrim::where('national_id',$prev_nid)->where('birth_date',$prev_dob)
                        ->update([
                            'national_id'=>$nid,
                            'full_name_english'=>$nidData->full_name_english,
                            'full_name_bangla'=>$nidData->full_name_bangla,
                            'birth_date'=>$nidData->birth_date,
                            'is_revalidated_nid'=>1,
                            'revalidate_at'=>Carbon::now(),
                        ]);
                    return "Updated Successfully.";
                }
            } else {
                return 'NID Data Not Valid.';
            }
        } else {
            return 'NID Data Not Found';
        }
        } catch (ValidationException $e) {
    echo $e;
    return null;
    } catch (\Exception $e) {
        echo $e;
        return null;
}
    }

    public function obj2ArrayForNID($nidData) {
        try {
            $date_birth = explode('T', $nidData->dob);
            $response = [
                'full_name_bangla' => CommonFunction::convertUTF8($nidData->name),
                'full_name_english' => $nidData->nameEn,
                'father_name' => CommonFunction::convertUTF8($nidData->father),
                'mother_name' => CommonFunction::convertUTF8($nidData->mother),
                'birth_date' => $date_birth[0]
            ];
            return $response;
        } catch (ValidationException $e) {
            echo $e;
            return null;
        } catch (\Exception $e) {
            echo $e;
            return null;
        }
    }


    public function getNidSource($nid,$birthdate)
    {
        $obj = new PilgrimController();
        return $obj->getNidSource($nid,$birthdate);
    }
}
