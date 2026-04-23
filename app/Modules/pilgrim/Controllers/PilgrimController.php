<?php

namespace App\Modules\Pilgrim\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Http\Requests\PilgrimRequest;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Libraries\ImageProcessing;
use App\Modules\Files\Controllers\FilesController;
use App\Modules\Files\Models\ImgPilgrim;
use App\Modules\Files\Models\ImgUserProfile;
use App\Modules\GroupPayment\Models\GroupPayment;
use App\Modules\Payment\Models\PdfGenerator;
use App\Modules\Payment\Models\RefundRequest;
use App\Modules\Pilgrim\Models\Nationality;
use App\Modules\Pilgrim\Models\PassportPlace;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Pilgrim\Models\PilgrimEditable;
use App\Modules\Pilgrim\Models\PilgrimNid;
use App\Modules\Group\Models\Group;
use App\Modules\Pilgrim\Models\Notification;
use App\Modules\Pilgrim\Models\Template;
use App\Modules\Pilgrim\Models\Occupation;
use App\Modules\Sb\Models\Sb;
use App\Modules\Settings\Models\Agency;
use App\Modules\Settings\Models\Area;
use App\Modules\Settings\Models\HajjSessions;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Payment\Models\Config;
use App\Modules\Settings\Models\Configuration;
use Carbon\Carbon;
use App\Modules\Payment\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class PilgrimController extends Controller
{

    public function __construct()
    {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    public function index()
    {
        return view("pilgrim::pilgrim-list");
    }

    public function nidList()
    {
        return view("pilgrim::pilgrim-nid-list");
    }

    public function getRowDetailsNidData()
    {
        $users_id = Auth::user()->id;
        $pilgrimNid = PilgrimNid::orderBy('created_at', 'desc')
            ->where('created_by', '=', $users_id)
            ->limit(300)->get(['id', 'nid', 'name', 'dob', 'verification_flag', 'submitted_at']);

        return Datatables::of($pilgrimNid)
            ->addColumn('action', function ($pilgrimNid) {
                if ($pilgrimNid->verification_flag == -9)
                {
                    return '<a href="' . url('support/re_submit_nid_status/' . Encryption::encodeId($pilgrimNid->id)) . '" class="btn btn-xs btn-danger" onclick="return confirm(\'Are you sure you re-submit it ?\');">Re-submit</a> &nbsp;';
                }
                else
                {
                    return '<a href="javascript:void(0);" id="n_'.Encryption::encodeId($pilgrimNid->nid).'"  url="'.url('/registration/application/view-nid-source').'" nid="'.Encryption::encodeId($pilgrimNid->nid).'" birthdate="'.Encryption::encodeId($pilgrimNid->dob).'" class="btn btn-xs btn-primary nidinfo" ><i class="fa fa-eye"></i> View NID</a>';
                }

            })
            ->addColumn('dob', function ($pilgrimNid) {
                return CommonFunction::changeDateFormat($pilgrimNid->dob);
            })
            ->addColumn('verification_flag', function ($pilgrimNid) {
                if ($pilgrimNid->verification_flag == 0 || $pilgrimNid->verification_flag == -1) {
                    return '<span class="text-info">In Process (' . $pilgrimNid->verification_flag . ')</span>';
                } elseif ($pilgrimNid->verification_flag == 1) {
                    return '<span class="text-success">Successful</span>';
                } elseif ($pilgrimNid->verification_flag == -9) {
                    return '<span class="text-danger">Failed</span>';
                } else {
                    return $pilgrimNid->verification_flag;
                }
            })
            ->addColumn('submitted_at', function ($pilgrimNid) {
                return CommonFunction::updatedOn($pilgrimNid->submitted_at);
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function getRowDetailsData(Pilgrim $pilgrimModel)
    {
        $mode = ACL::getAccsessRight('pilgrim', 'V');
        $pilgrim = $pilgrimModel->getPilgrimList();
        return Datatables::of($pilgrim)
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
                    $prefix = ($pilgrim->is_govt == 'Private' ? 'NG-' : 'G-');
                    return '<span class="text-success"><b>' . $prefix . $pilgrim->serial_no . '</b></span>';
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
            ->removeColumn('id', 'birth_date', 'district', 'is_govt')
            ->make(true);
    }

    public function removePilgrim($id = false)
    {
        if (!ACL::getAccsessRight('pilgrim', 'D'))
            die('no access right!');
        $pilgrim = Encryption::decodeId($id);
        $ifLeader = Group::where(array('leader_id' => $pilgrim))->first();
        if (empty($ifLeader)) {
            $pilgrimRecord = Pilgrim::where(array('id' => $pilgrim, 'created_by' => Auth::user()->id, 'payment_status' => '0', 'group_payment_id' => '0'))->update(['is_archived' => 1, 'deleted' => 1]);
            if ($pilgrimRecord) {
                \Session::flash('success', 'Successfully Deleted the pilgrim information.');
                return redirect('pilgrim');
            } else {
                \Session::flash('error', 'The pilgrims information changed before, please try again.');
                return redirect('pilgrim-profile/' . $id);
            }
        } else {
            \Session::flash('error', 'Whoops, looks like something went wrong.');
            return redirect('pilgrim-profile/' . $id);
        }
    }

    public function CheckDuplicatePilgrim($identity_type, $NID_OR_DOB_ID, $birth_date)
    {
        // Check Duplicate Pilgrim
        $user_type = Auth::user()->user_type;
        $user_sub_type = 0;
        if (Session::get('management_type') == 'Private') {
            $user_sub_type = Auth::user()->user_sub_type;
        }
        $birth_date = CommonFunction::changeDateFormat($birth_date, true);
        $count = 1;
        if ($identity_type == 'NID') {
            $count = Pilgrim::where("payment_status", ">", 0)
                ->where("identity", '=', 'NID')
                ->where("national_id", '=', $NID_OR_DOB_ID)
                ->where("is_archived", '=', 0)
                ->count();
            if ($count == 0) {
                $count = Pilgrim::where("payment_status", "=", 0)
                    ->where("identity", '=', 'NID')
                    ->where("national_id", '=', $NID_OR_DOB_ID)
                    ->where("user_type", '=', $user_type)
                    ->where("pre_reg_agency_id", '=', $user_sub_type)
                    ->where("is_archived", '=', 0)
                    ->count();
                if ($count == 0) {
                    $count = Pilgrim::where("payment_status", "=", -11)
                        ->where("identity", '=', 'NID')
                        ->where("national_id", '=', $NID_OR_DOB_ID)
                        ->where("is_archived", '=', 0)
                        ->count();
                }
            }
        } elseif ($identity_type == 'DOB') {
            $count = Pilgrim::where("payment_status", ">", 0)
                ->where("identity", '=', 'DOB')
                ->where("birth_certificate", '=', $NID_OR_DOB_ID)
                ->where("birth_date", '=', $birth_date)
                ->where("is_archived", '=', 0)
                ->count();
            if ($count == 0) {
                $count = Pilgrim::where("payment_status", "=", 0)
                    ->where("identity", '=', 'DOB')
                    ->where("birth_certificate", '=', $NID_OR_DOB_ID)
                    ->where("birth_date", '=', $birth_date)
                    ->where("user_type", '=', $user_type)
                    ->where("pre_reg_agency_id", '=', $user_sub_type)
                    ->where("is_archived", '=', 0)
                    ->count();

                if ($count == 0) {
                    $count = Pilgrim::where("payment_status", "=", -11)
                        ->where("identity", '=', 'DOB')
                        ->where("birth_certificate", '=', $NID_OR_DOB_ID)
                        ->where("birth_date", '=', $birth_date)
                        ->where("is_archived", '=', 0)
                        ->count();
                }
            }
        }
        return ($count != 0);
    }

    public function ajaxRequest($param, Request $request)
    {
        $data = ['responseCode' => 0];
        switch ($param) {
            case 'get-captcha':
                $res = time();//captcha_img();
                $data = ['responseCode' => 1, 'data' => $res];
                break;
            case 'check-duplicate-pilgrim':
                // to verify duplicate pilgrim entry
                $pilgrim_exist = $this->CheckDuplicatePilgrim($request->get('identity_type'), $request->get('NID_OR_DOB_ID'), $request->get('DOB'));
                if ($pilgrim_exist == true) {
                    $data = ['responseCode' => 1, 'data' => "জাতীয় পরিচয়পত্র নম্বরটি ইতোমধ্যে ব্যবহৃত হয়েছে"];
                } else {
                    $data = ['responseCode' => 0, 'data' => ""];
                }
                break;
            case 'verify-captcha':
                $rules = ['retype_nid' => 'required', 'retype_dob' => 'required'];
                $validator = \Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    $data = ['responseCode' => 1, 'verified' => true, 'data' => ''];
                } else {
                    $data = ['responseCode' => 0, 'verified' => true, 'data' => ''];
                }
                break;
        }

        return response()->json($data);
    }

    public function create()
    {
        if (!ACL::getAccsessRight('pilgrim', 'A'))
            die('no access right!');
        if (CommonFunction::is_entryRestricted(Session::get('management_type'))) {
            return redirect('pilgrim');
        }
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);

        if ($type[0] == '10') { // 10 is for DC User/UNO/UDC
            $group = ['' => 'Create new Group or Select Group'] + Group::orderBy('group_name')
                    ->where('user_type', Auth::user()->user_type)
                    ->where('user_sub_type', Auth::user()->user_sub_type)
                    ->selectRaw('CONCAT(group_name, " - ", id) as group_name, id')
                    ->lists('group_name', 'id')
                    ->all();
        } else {
            $group = ['' => 'Create new Group or Select Group'] + Group::orderBy('group_name')
                    ->where('user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                    ->where('user_sub_type', '=', Auth::user()->user_sub_type)
                    ->selectRaw('CONCAT(group_name, " - ", id) as group_name, id')
                    ->lists('group_name', 'id')
                    ->all();
        }

        $nationality = ['' => 'Select One'] + Nationality::orderBy('nationality')
                ->lists('nationality', 'nationality')->all();

        $management = 'Government';
        if ($users_type == '12x431' || $users_type == '12x432') {
            $management = Agency::where('id', Auth::user()->user_sub_type)->pluck('is_govt');
        }

        return view("pilgrim::form-basic", compact('group', 'nationality', 'management'));
    }

    public function verifyNid(Request $request)
    {

        if ($request->get('identity') == 'NID') {
            $this->validate($request, [
                'nid' => 'required',
                'dob' => 'required',
                'identity' => 'required',
            ]);
        } else {
            $this->validate($request, [
                'birth_id' => 'required',
                'dob' => 'required',
                'identity' => 'required',
            ]);
        }

        $nid = trim($request->get('nid'));
        $dob = trim($request->get('dob'));
        $request_data = $request->all();
        $date_birth = CommonFunction::changeDateFormat($dob, true);
        if (strlen($nid) == 13) {
            $birth = explode('-', $date_birth);
            $nid = $birth[0] . $nid;
        }
        $request_data['nid'] = $nid;
        $object = Encryption::encode(json_encode($request_data));
        if ($request->get('identity') != 'NID') {
            $res = url('pilgrim/pilgrim-form/' . $object);
            $data = ['responseCode' => 1, 'data' => $res, 'identity' => 'DOB'];
        } else {
            //condition work for NID only
            $response = PilgrimNid::where(['nid' => $nid, 'dob' => $date_birth])->first(['verification_flag', 'responses']);
            if (!$response) { //No response, so insert new NID
                //if not found the nid than insert the NID
                $newNid = array('nid' => $nid, 'dob' => $date_birth, 'verification_flag' => 0);
                try {
                    PilgrimNid::create($newNid);
                } catch (\Exception $e) {
                    //
                }

                $configuration = Configuration::where('caption', '=', 'NID_MODE')->pluck('value');
                if ($configuration == 1) {
                    $data = ['responseCode' => -1, 'data' => '', 'identity' => 'NID',
                        'flash_msg' => 'আপনার জাতীয় পরিচয়পত্রের তথ্য যাচাইয়ের জন্য পাঠানো হয়েছে, অনুগ্রহ করে অপেক্ষা করুন।'];
                } else {
                    $data = ['responseCode' => -1, 'data' => '', 'identity' => 'NID',
                        'flash_msg' => 'আপনার জাতীয় পরিচয়পত্রের তথ্য যাচাইয়ের জন্য পাঠানো হয়েছে, অনুগ্রহ করে অপেক্ষা করুন।'];
                }
            } else {
                if ($response->verification_flag == 0) { // Just inserted
                    $data = ['responseCode' => 0, 'data' => '', 'identity' => 'NID',
                        'flash_msg' => 'আপনার জাতীয় পরিচয়পত্রের তথ্য যাচাইয়ের জন্য পাঠানো হয়েছে, অনুগ্রহ করে অপেক্ষা করুন।'];
                } elseif ($response->verification_flag == 1) { // Valid NID
                    $res = 'get-nid-data/' . $object;
                    $data = ['responseCode' => 1, 'data' => $res, 'identity' => 'NID',
                        'flash_msg' => 'NID Found valid. Information is being fetched...'];
                } elseif ($response->verification_flag == -1) { // Sent to EC Server
                    $data = ['responseCode' => -1, 'data' => '', 'identity' => 'NID',
                        'flash_msg' => 'আপনার জাতীয় পরিচয়পত্রের তথ্য যাচাইয়ের জন্য পাঠানো হয়েছে, অনুগ্রহ করে অপেক্ষা করুন।'];
                } else { // Invalid NID
                    PilgrimNid::where('id', $response->id)
                        ->update(['verification_flag' => 0, 'no_of_try' => 0]);
                    $data = ['responseCode' => -9, 'data' => '', 'identity' => 'NID',
                        'flash_msg' => 'NID re-submitted. Please try again after sometime or try another.'];
                }
            }
        }
        return response()->json($data);
    }

    public function insertNid()
    {
        if (!ACL::getAccsessRight('pilgrim', 'A'))
            die('no access right!');
        $inputData['responses'] = file_get_contents(public_path('hello.json'));
        $inputData['name'] = 'Test';
        PilgrimNid::create($inputData);
    }

    public function getNidData($object)
    {
        $request = Encryption::decode($object);
        $request = json_decode($request);
        $nid = $request->nid;
        $dob = CommonFunction::changeDateFormat($request->dob, true);

        $condition = ['nid' => $nid, 'dob' => $dob, 'verification_flag' => 1];

        if (PilgrimNid::where($condition)->count() >= 1) {

            $result = PilgrimNid::where($condition)->first(['responses']);


            $nidDataDecoded = json_decode($result->responses);
            if ($nidDataDecoded != null && $nidDataDecoded->return) {
                $nidData = (object)$this->obj2ArrayForNID($nidDataDecoded->return);

                if ($nidData == null || !isset($nidData->full_name_bangla)) {
                    PilgrimNid::where('nid', $nid)->where('dob', $dob)->update(['verification_flag' => '0', 'no_of_try' => '0']);
                    return 'NID Data is Invalid, we have re-send NID for verification! (209)';
                } else {
                    $nidPicture = 'data:image/jpeg;base64,' . $nidDataDecoded->return->photo;
                    $gender = $request->gender;
                    return view("pilgrim::view-nid", compact('nidData', 'object', 'nidPicture', 'pilgrim', 'gender'));
                }
            } else {
                $nidData = (object)$this->obj2ArrayForPartialNID($result->responses);

                if ($nidData == null) {
                    return 'NID Data Not Valid.';
                } else {
                    $nidPicture = '';
                    if ($nidData->photo)
                        $nidPicture = 'data:image/jpeg;base64,' . $nidData->photo;

                    $gender = $request->gender;
                    return view("pilgrim::view-nid", compact('nidData', 'object', 'nidPicture', 'pilgrim', 'gender'));
                }
            }
        } else {
            return 'NID Data Not Found';
        }
    }

    public function obj2ArrayForPartialNID($nidData)
    {
        try {
            $parAddress = $this->explodeAddress(CommonFunction::convertUTF8($this->parsePartialNID($nidData, 'permanentAddress')));
            $preAddress = $this->explodeAddress(CommonFunction::convertUTF8($this->parsePartialNID($nidData, 'presentAddress')));
            $date_birth = explode('T', $this->parsePartialNID($nidData, 'dob'));

            $response = [
                'full_name_bangla' => CommonFunction::convertUTF8($this->parsePartialNID($nidData, 'name')),
                'full_name_english' => $this->parsePartialNID($nidData, 'nameEn'),
                'father_name' => CommonFunction::convertUTF8($this->parsePartialNID($nidData, 'father')),
                'mother_name' => CommonFunction::convertUTF8($this->parsePartialNID($nidData, 'mother')),
                'birth_date' => $date_birth[0],
                'per_village_ward' => $parAddress['village_ward'],
                'per_police_station' => $parAddress['thana'],
                'per_district' => $parAddress['district'],
                'per_post_code' => $parAddress['post_code'],
                'village_ward' => $preAddress['village_ward'],
                'police_station' => $preAddress['thana'],
                'district' => $preAddress['district'],
                'post_code' => $preAddress['post_code'],
                'national_id' => $this->parsePartialNID($nidData, 'nid'),
                'gender' => $this->parsePartialNID($nidData, 'gender'),
                'spouse_name' => CommonFunction::convertUTF8($this->parsePartialNID($nidData, 'spouse')),
                'photo' => $this->parsePartialNID($nidData, 'photo'),
                'marital_status' => '', //$nidData->maritialStatus
                'mobile' => '', //$nidData->mobileNo,
                'occupation' => '', //CommonFunction::convertUTF8($nidData->occupation),
            ];
            if ($response['full_name_english'] != '' && $response['full_name_bangla'] != '' && $response['mother_name'] != '' && $response['father_name'] != '' && $response['birth_date'] != '' && $response['national_id'] != '') {

                return $response;
            } else {
                return null;
            }
        } catch (\Exception $e) {
            return null;
        }
    }

    public function parsePartialNID($data, $key)
    {
        $tag = '"' . $key . '":"';
        $i = strpos($data, $tag);
        if ($i > 0) {
            $k = 0;
            while ($k < 100) {
                $j = strpos($data, '"', $i + 1 + strlen($tag));
                if ($j > 0) {
                    if (substr($data, $j - 1, 1) == '\\') {
                        $k++;
                        continue;
                    } else {
                        return substr($data, $i + strlen($tag), $j - ($i + strlen($tag)));
                    }
                } else {
                    break;
                }
            }
        }
        return '';
    }

    public function pilgrimForm($object)
    {

        $image_config = CommonFunction::getImageConfig('IMAGE_SIZE');
        $doc_config = CommonFunction::getImageConfig('DOC_IMAGE_SIZE');

        $leader = ['' => 'Select One'] + Group::orderBy('group_name')
                ->where('user_sub_type', '=', Auth::user()->user_sub_type)
                ->selectRaw('CONCAT(group_name, " - ", id) as group_name, id')
                ->lists('group_name', 'id')
                ->all();
        $district = AreaInfo::where('area_type', 2)->orderBy('area_nm_ban', 'asc')->lists('area_nm_ban', 'area_id')->all();
        $police_station = AreaInfo::where('area_type', 3)->orderBy('area_nm_ban', 'asc')->lists('area_nm_ban', 'area_id')->all();

        $occupations = Occupation::lists('name_ban', 'name_ban');
        return view("pilgrim::form-dob", compact('object', 'leader', 'district', 'police_station', 'occupations', 'image_config', 'doc_config'));
    }

    public function pilgrimStore(Request $request, ImgPilgrim $imgPilgrim, Notification $notification)
    {
        if (!ACL::getAccsessRight('pilgrim', 'A'))
            die('no access right!');
        CommonFunction::createAuditLog('pilgrim.add-NID', $request);
        try {

            DB::beginTransaction();
            $this->validate($request, ['mobile' => 'required', 'object' => 'required']);

            $objRequest = Encryption::decode($request->get('object'));
            $objRequest = json_decode($objRequest);

            $nid = $objRequest->nid;
            $dob = CommonFunction::changeDateFormat($objRequest->dob, true);
            $is_group = $objRequest->is_group;
            $group_id = $is_group > 0 ? $objRequest->leader_id : 0;
            $identity = $objRequest->identity;
            $is_govt = $objRequest->is_govt;

            $nationality2 = trim($objRequest->nationality);

            list($year, $month, $day) = explode('-', $dob);

            $age = Carbon::createFromDate($year, $month, $day)->diff(Carbon::now())->format('%y');
            if ($age > 17 && $identity != 'NID') {

                Session::flash('error', 'Sorry Data not saved! (Invalid National ID)');
                return redirect('pilgrim');
            }
            if ($identity != 'NID' || $nid == '') {
                Session::flash('error', 'Sorry Data not saved! (Invalid National ID)');
                return redirect('pilgrim');
            }

            if ($objRequest->nationality_type != 'Bangladeshi' && $nationality2 == '') {
                Session::flash('error', 'Sorry Data not saved! (Invalid Nationality)');
                return redirect('pilgrim');
            }

            if ($objRequest->gender != 'male' && ($group_id == 0 || $group_id == '')) {
                Session::flash('error', 'Sorry Data not saved! (Invalid Group)');
                return redirect('pilgrim');
            }

            if ($group_id > 0) {
                $is_govt = Group::where('pilgrim_groups.id', '=', $group_id)
                    ->pluck('is_govt');
            }
            if (Session::get('management_type') == 'Private') {
                $is_govt = 'Private';
            } elseif (Session::get('management_type') == 'Government') {
                $is_govt = 'Government';
            }

            if ($is_govt == '') {
                Session::flash('error', 'Sorry Data not saved! (Invalid Management)');
                return redirect('pilgrim');
            }
            if (CommonFunction::is_entryRestricted($is_govt)) {
                Session::flash('error', 'Quota is over or Date expired, Please contact your system admin. (code:508)');
                return redirect('pilgrim');
            }
            $pilgrim_id = '';
            $condition = ['nid' => $nid, 'dob' => $dob];
            if (PilgrimNid::where($condition)->count() >= 1) {

                $result = PilgrimNid::where($condition)->first(['responses']);
                $nidData = json_decode($result->responses);
                $nidPicture = '';
                //Pilgrim image assignment
                if (is_object($nidData) && is_object($nidData->return)) {
                    if (isset($nidData->return->photo)) {
                        $nidPicture = 'data:image/jpeg;base64,' . $nidData->return->photo;
                    }
                    $demographicInformation = $nidData->return;
                    $nidData = $this->obj2ArrayForNID($demographicInformation);
                    if ($dob != $nidData['birth_date']) {
                        Session::flash('error', 'Sorry Data not saved! (Invalid Date of Birth)');
                        return redirect('pilgrim');
                    }
                } else {
                    $nidData = null;
                }
                if ($nidData == null || !isset($nidData->full_name_bangla) || ($nidData->full_name_bangla == '')) {
                    $nidData = $this->obj2ArrayForPartialNID($result->responses);
                    if (isset($nidData['photo'])) {
                        $nidPicture = 'data:image/jpeg;base64,' . $nidData['photo'];
                    }
                }

                if ($nidData['gender'] != $objRequest->gender) {
                    Session::flash('error', 'Sorry Data not saved! (Gender mitch match)');
                    return redirect('pilgrim');
                }
                $nidData['mobile'] = $request->get('mobile');
                $nidData['marital_status'] = $request->get('marital_status');
                $nidData['national_id'] = $nid;
                $nidData['group_id'] = $group_id;
                $nidData['identity'] = $identity;
                $nidData['is_govt'] = $is_govt;
                $nidData['nationality2'] = $nationality2;
                $nidData['user_type'] = Auth::user()->user_type;
                $nidData['user_sub_type'] = Auth::user()->user_sub_type;
                $nidData['pre_reg_agency_id'] = 0;
                if (Session::get('management_type') == 'Private') {
                    $nidData['pre_reg_agency_id'] = Auth::user()->user_sub_type;
                }
                $nidData['created_by'] = Auth::user()->id;
                $nidData['updated_by'] = Auth::user()->id;
                $nidData['resident'] = $objRequest->nationality_type;
                $nidData['draft_data_validity'] = Configuration::getLastDate($is_govt);

                $check_duplicate_pilgrim = $this->CheckDuplicatePilgrim($identity, $nid, $objRequest->dob);

                if ($check_duplicate_pilgrim == true) {
                    Session::flash('error', 'Pilgrim already registered.');
                    return redirect("pilgrim");
                }
                // ==== Present & Permanent District & Thana saving ====
                $thana_id = null;
                $district_id = AreaInfo::where('area_nm_ban', trim($nidData['district']))->where('area_type', 2)->pluck('area_id');
                if ($district_id != null) {
                    $nidData['district_id'] = $district_id;
                    $thana_id = AreaInfo::where('area_nm_ban', trim($nidData['police_station']))->where('pare_id', $district_id)->where('area_type', 3)->pluck('area_id');
                    if ($thana_id != null) {
                        $nidData['thana_id'] = $thana_id;
                    }
                }
                $per_thana_id = null;
                $per_district_id = AreaInfo::where('area_nm_ban', trim($nidData['per_district']))->where('area_type', 2)->pluck('area_id');
                if ($per_district_id != null) {
                    $nidData['per_district_id'] = $per_district_id;
                    $per_thana_id = AreaInfo::where('area_nm_ban', trim($nidData['per_police_station']))->where('pare_id', $per_district_id)->where('area_type', 3)->pluck('area_id');
                    if ($per_thana_id != null) {
                        $nidData['per_thana_id'] = $per_thana_id;
                    }
                }
                $nidData['area_processed'] = $district_id != null && $per_district_id != null && $thana_id != null && $per_thana_id != null ? 1 : -1;
                // ==== End ====

                if ($pilgrim = Pilgrim::create($nidData)) {

                    if ($group_id == '' && $objRequest->is_group == 1) {
                        $group = Group::create([
                            'leader_id' => $pilgrim->id,
                            'group_name' => 'Group of ' . $nidData['full_name_english'],
                            'is_govt' => $is_govt,
                            'details' => '-',
                            'user_type' => Auth::user()->user_type,
                            'user_sub_type' => Auth::user()->user_sub_type
                        ]);
                        $group_id = $group->id;

                    }
                    $tracking_no = $this->getTrackingNo($pilgrim->id);
                    Pilgrim::findOrFail($pilgrim->id)->update([
                        'tracking_no' => strtoupper($tracking_no),
                        'group_id' => $group_id
                    ]);
                    $pilgrim_id = $pilgrim->id;
                    /*
                     * store pilgrim image with API
                     */
                    $img_config = CommonFunction::getImageDocConfig('IMAGE_SIZE');
                    $img_size_limit = $img_config['IMAGE_MAX_SIZE'] * 2 * 1024;
                    if (strlen($nidPicture) > $img_size_limit) {
                        $nidPicture = "data:image/jpeg;base64," . base64_encode(ImageProcessing::resizeBase64WH($nidPicture, $img_config['IMAGE_MAX_WIDTH'], $img_config['IMAGE_MAX_HEIGHT']));
                    }
                    $files_data = array(
                        'ref_id' => $pilgrim_id,
                        'tracking_no' => strtoupper($tracking_no),
                        'details' => $nidPicture
                    );
                    $files = new FilesController();
                    $img_obj = ImgPilgrim::firstOrNew(['ref_id' => $pilgrim_id]);
                    $files->putPicture($img_obj, $files_data);
                    /*
                     * end
                     */

                    $notification->sendRegSMS($pilgrim_id);


                    Session::flash('success', 'Pilgrim Information has been inserted!');
                } else {
                    Session::flash('error', 'Pilgrim Data Not inserted! Please Try again');
                }
            } else {
                Session::flash('error', 'Pilgrim Data Not inserted! Please Try again');
            }
            DB::commit();
            return redirect($pilgrim_id == '' ? 'pilgrim' : 'pilgrim/edit/' . Encryption::encodeId($pilgrim_id));
        } catch (\Exception $e) {
            DB::rollback();
            if (env('APP_DEBUG')) {
                Session::flash('error', 'Sorry! Something went Wrong. code:PC101' . $e->getMessage());
                dd($e);
            } else {
                Session::flash('error', 'Sorry! Something went Wrong. code:PC101');
            }
            return redirect('pilgrim/create');
        }
    }

    public function pilgrimRegDOB(PilgrimRequest $request, FilesController $files)
    {
        if (!ACL::getAccsessRight('pilgrim', 'A'))
            die('no access right!');
        CommonFunction::createAuditLog('pilgrim.add-DOB', $request);
        try {

            DB::beginTransaction();

            $mobile_no_validate = CommonFunction::validateMobileNumber($request->get('mobile'));

            if ($mobile_no_validate != 'ok') {
                \Session::flash('error', $mobile_no_validate);
                return redirect('pilgrim/pilgrim-form/' . $request->get('object'))->withInput();
            }
            $inputRequest = $this->getPilgrimRequests($request);

            if (substr($inputRequest['mobile'], 0, 2) == '01') {
                $inputRequest['mobile'] = '+88' . $inputRequest['mobile'];
            } else {
                $inputRequest['mobile'] = $inputRequest['mobile'];
            }
            $objRequest = Encryption::decode($request->get('object'));
            $objRequest = json_decode($objRequest);

            $is_group = $objRequest->is_group;
            $group_id = $is_group > 0 ? $objRequest->leader_id : 0;
            $identity = $objRequest->identity;
            $is_govt = $objRequest->is_govt;
            $nationality2 = trim($objRequest->nationality);
            list($year, $month, $day) = explode('-', CommonFunction::changeDateFormat($objRequest->dob, true));
            $age = Carbon::createFromDate($year, $month, $day)->diff(Carbon::now())->format('%y');

            if ($age > 17 && $nationality2 == '') {
                Session::flash('error', 'Sorry Data not saved! (Invalid Nationality)');
                return redirect()->back()->withInput();
            }
            if ($identity != 'DOB') {
                Session::flash('error', 'Sorry Data not saved! (Invalid National ID)');
                return redirect()->back()->withInput();
            }

            if ($objRequest->nationality_type != 'Bangladeshi' && $nationality2 == '') {
                Session::flash('error', 'Sorry Data not saved! (Invalid Nationality)');
                return redirect()->back()->withInput();
            }

            if ($objRequest->gender != 'male' && ($group_id == 0 || $group_id == '')) {
                Session::flash('error', 'Sorry Data not saved! (Invalid Group)');
                return redirect()->back()->withInput();
            }
            if ($group_id > 0) {
                $is_govt = Group::where('pilgrim_groups.id', '=', $group_id)
                    ->pluck('is_govt');
            }
            if (Session::get('management_type') == 'Private') {
                $is_govt = 'Private';
            } elseif (Session::get('management_type') == 'Government') {
                $is_govt = 'Government';
            }
            if ($is_govt == '') {
                Session::flash('error', 'Sorry Data not saved! (Invalid Management)');
                return redirect()->back()->withInput();
            }
            if (CommonFunction::is_entryRestricted($is_govt)) {
                Session::flash('error', 'Quota is over or Date expired, Please contact your system admin. (code:507)');
                return redirect('pilgrim');
            }
            $inputRequest['birth_certificate'] = $objRequest->birth_id;
            $inputRequest['birth_date'] = CommonFunction::changeDateFormat($objRequest->dob, true);
            $inputRequest['group_id'] = $objRequest->leader_id;
            $inputRequest['identity'] = $objRequest->identity;
            $inputRequest['is_govt'] = $is_govt;
            $inputRequest['nationality2'] = $nationality2;
            $inputRequest['gender'] = $objRequest->gender;

            $inputRequest['marital_status'] = '';
            $inputRequest['created_by'] = Auth::user()->id;
            $inputRequest['user_type'] = Auth::user()->user_type;
            $inputRequest['user_sub_type'] = Auth::user()->user_sub_type;
            $inputRequest['resident'] = $objRequest->nationality_type;
            $inputRequest['dependent_id'] = 0;
            $nidData['draft_data_validity'] = Configuration::getLastDate($is_govt);


            // checking duplidate entry
            $check_duplicate_pilgrim = $this->CheckDuplicatePilgrim($identity, $objRequest->birth_id, $objRequest->dob);


            if ($check_duplicate_pilgrim == true) {
                Session::flash('error', 'Pilgrim already registered.');
                return redirect("pilgrim");
            }

            if ($inputRequest['current_address'] == 1) {
                $inputRequest['per_district'] = $inputRequest['district'];
                $inputRequest['per_police_station'] = $inputRequest['police_station'];
                $inputRequest['per_village_ward'] = $inputRequest['village_ward'];
                $inputRequest['per_post_code'] = $inputRequest['post_code'];
            }
            $inputRequest['pre_reg_agency_id'] = 0;
            if (Session::get('management_type') == 'Private') {
                $inputRequest['pre_reg_agency_id'] = Auth::user()->user_sub_type;
            }

            // ==== Present & Permanent District & Thana saving ====
            $thana_id = null;
            $district_id = AreaInfo::where('area_nm_ban', trim($inputRequest['district']))->where('area_type', 2)->pluck('area_id');
            if ($district_id != null) {
                $inputRequest['district_id'] = $district_id;
                $thana_id = AreaInfo::where('area_nm_ban', trim($inputRequest['police_station']))->where('pare_id', $district_id)->where('area_type', 3)->pluck('area_id');
                if ($thana_id != null) {
                    $inputRequest['thana_id'] = $thana_id;
                }
            }
            $per_thana_id = null;
            $per_district_id = AreaInfo::where('area_nm_ban', trim($inputRequest['per_district']))->where('area_type', 2)->pluck('area_id');
            if ($per_district_id != null) {
                $inputRequest['per_district_id'] = $per_district_id;
                $per_thana_id = AreaInfo::where('area_nm_ban', trim($inputRequest['per_police_station']))->where('pare_id', $per_district_id)->where('area_type', 3)->pluck('area_id');
                if ($per_thana_id != null) {
                    $inputRequest['per_thana_id'] = $per_thana_id;
                }
            }
            $inputRequest['area_processed'] = $district_id != null && $per_district_id != null && $thana_id != null && $per_thana_id != null ? 1 : -1;
            // ==== End ====

            $pilgrim = Pilgrim::create($inputRequest);


            $tracking_no = $this->getTrackingNo($pilgrim->id, 'dob');
            Pilgrim::findOrFail($pilgrim->id)->update([
                'tracking_no' => strtoupper($tracking_no)
            ]);


            Session::flash('success', 'Thanks for registration!');

            $template = Template::find(1)->toArray();

            $data = [
                'token_no' => $tracking_no,
                'pilgrim' => $pilgrim->full_name_english,
                'birth_date' => $objRequest->dob,
                'validity' => CommonFunction::changeDateFormat(Configuration::getLastDate($is_govt))
            ];
            $smsData['msg_type'] = 'SMS';
            $smsData['ref_id'] = $pilgrim->id;
            $smsData['source'] = CommonFunction::ConvParaEx($template['details'], $data);
            $smsData['destination'] = $request->get('mobile');
            $smsData['is_sent'] = 0;
            $smsData['template_id'] = 1;

            Notification::create($smsData);

            $files->transferTmpFile(array('nid' => $inputRequest['birth_certificate'], 'type' => 'birth_crt_tmp', 'ref_id' => $pilgrim->id));
            $files->transferTmpFile(array('nid' => $inputRequest['national_id'], 'type' => 'birth_crt_tmp', 'ref_id' => $pilgrim->id));
            $files->transferTmpFile(array('nid' => $inputRequest['birth_certificate'], 'type' => 'pilgrim_pic_tmp', 'ref_id' => $pilgrim->id));
            $files->transferTmpFile(array('nid' => $inputRequest['national_id'], 'type' => 'profile_pic_tmp', 'ref_id' => $pilgrim->id));
            $files->transferTmpFile(array('nid' => $inputRequest['birth_certificate'], 'type' => 'pilgrim_nrb_tmp', 'ref_id' => $pilgrim->id));

            DB::commit();

            return redirect('pilgrim/edit/' . Encryption::encodeId($pilgrim->id));
        } catch (\Exception $e) {
            DB::rollback();
            if (env('APP_DEBUG')) {
                Session::flash('error', 'Sorry! Something went Wrong. code:PC102' . $e->getMessage());
            } else {
                Session::flash('error', 'Sorry! Something went Wrong. code:PC102');
            }
            return redirect('pilgrim/create');
        }
    }

    public function getTrackingNo($id, $check = 'NID')
    {
        if ($check == 'NID') {
            return CommonFunction::generateTrackingID('N', $id);
        } else {
            return CommonFunction::generateTrackingID('M', $id);
        }
    }

    public function fileUpload($request, $pilgrims_id)
    {
        $birth_certificate = $request->file('birth_certificate');
        $unique_prefix = uniqid();
        $birth_certificate->move('pilgrims/upload', $unique_prefix . $birth_certificate->getClientOriginalName());
        Pilgrim::where('id', $pilgrims_id)->update([
            'birth_certificate' => $unique_prefix . $birth_certificate->getClientOriginalName(),
        ]);
    }

    public function getPilgrimRequests($request)
    {
        $pilgrims_data = array(
            'full_name_bangla' => $request->get('full_name_bangla'),
            'full_name_english' => $request->get('full_name_english'),
            'father_name' => $request->get('father_name'),
            'mother_name' => $request->get('mother_name'),
            'occupation' => $request->get('occupation'),
            'birth_date' => $request->get('birth_date'),
            'mobile' => $request->get('mobile'),
            'passport_no' => $request->get('passport_no'),
            'pass_type' => $request->get('pass_type'),
            'pass_issue_date' => $request->get('pass_issue_date'),
            'pass_exp_date' => $request->get('pass_exp_date'),
            'pass_issue_place' => $request->get('pass_issue_place'),
            'village_ward' => $request->get('village_ward'),
            'police_station' => CommonFunction::getFieldName($request->get('police_station'), 'area_id', 'area_nm_ban', 'area_info'),
            'district' => CommonFunction::getFieldName($request->get('district'), 'area_id', 'area_nm_ban', 'area_info'),
            'post_code' => $request->get('post_code'),
            'per_village_ward' => $request->get('per_village_ward'),
            'per_police_station' => CommonFunction::getFieldName($request->get('per_police_station'), 'area_id', 'area_nm_ban', 'area_info'),
            'per_district' => CommonFunction::getFieldName($request->get('per_district'), 'area_id', 'area_nm_ban', 'area_info'),
            'per_post_code' => $request->get('per_post_code'),
            'national_id' => $request->get('national_id'),
            'gender' => $request->get('gender'),
            'marital_status' => $request->get('marital_status'),
            'dependent_id' => $request->get('dependent_id'),
            'e_tin' => $request->get('e_tin'),
            'current_address' => $request->get('current_address')
        );
        return $pilgrims_data;
    }

    public function pilgrimEdit($id)
    {
        $decoded_pilgrim_id = Encryption::decodeId($id);
        if (!ACL::getAccsessRight('pilgrim', 'E', $decoded_pilgrim_id))
            die('no access right!');

        // Edit check
        if (Configuration::getFirstRowByCaption('PAID_PILGRIM_EDITABLE')->value == 1) { //config for edit mode true or false
            $checkGroupPaymentId = Pilgrim::where('id', '=', $decoded_pilgrim_id)
                ->where(function ($query) {
                    $query->where('group_payment_id', '>', 0);
                    $query->where('payment_status', '!=', 12);
                })
                ->count();
        } else {
            $checkGroupPaymentId = Pilgrim::where('id', '=', $decoded_pilgrim_id)->where('group_payment_id', '>', 0)->count();
        }
        if ($checkGroupPaymentId == 1) {
            \Session::flash('error', 'You have already added in a payment voucher.');
            return redirect('pilgrim-profile/' . $id);
        }

        $image_config = CommonFunction::getImageConfig('IMAGE_SIZE');
        /* have to add checklist or Permission of edit */
        $profile_pic = CommonFunction::getPicture('pilgrim', $decoded_pilgrim_id);
        $pilgrim = Pilgrim::findOrFail($decoded_pilgrim_id);
        $occupation = ['' => 'Select One'] + Occupation::orderBy('name')->lists('name_ban', 'id')->all();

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

        if (Configuration::getFirstRowByCaption('PAID_PILGRIM_EDITABLE')->value == 1) { //config for edit mode true or false
            if (!($pilgrim->payment_status == 0 || $pilgrim->payment_status == 12)) {
                return redirect('pilgrim')->with('error', "Can't Edit this Pilgrim due to Payment or Permission.");
            }
        } else {
            if ($pilgrim->payment_status >= 11) {
                return redirect('pilgrim')->with('error', "Can't Edit this Pilgrim due to Payment or Permission.");
            }
        }

        $passport_issue_places = PassportPlace::lists('place', 'id');
        $district = [$pilgrim->district => $pilgrim->district] + AreaInfo::where('area_type', 2)->orderBy('area_nm_ban', 'asc')->lists('area_nm_ban', 'area_nm_ban')->all();
        $district_eng = ['' => 'Select One'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'asc')->lists('area_nm', 'area_nm')->all();

        $self = $pilgrim->identity == 'NID' ? ['' => 'None'] : [];
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);

        if ($type[0] == '10') { // 10 is for DC User/UNO/UDC
            $leader = $self + Group::orderBy('group_name')
                    ->where('user_type', Auth::user()->user_type)
                    ->where('user_sub_type', Auth::user()->user_sub_type)
                    ->where('is_govt', '=', $pilgrim->is_govt)
                    ->lists('group_name', 'id')->all();
        } else {
            $leader = $self + Group::orderBy('group_name')
                    ->where('user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                    ->where('user_sub_type', '=', Auth::user()->user_sub_type)
                    ->where('is_govt', '=', $pilgrim->is_govt)
                    ->lists('group_name', 'id')->all();
        }

        $passport_type = ['' => 'Select One', 'ordinary' => 'Ordinary', 'official' => 'Official', 'diplomatic' => 'Diplomatic'];
        // dd($pilgrim);
        return view("pilgrim::form-edit-basic", compact('id', 'pilgrim', 'leader', 'passport_issue_places', 'district', 'district_eng', 'passport_type', 'profile_pic', 'image_config', 'dependable_list', 'occupation', 'passport_expire_date'));
    }

    public function getPoliceStationData(Request $request)
    {
        $id = $request->get('id');
        $list = AreaInfo::where('pare_id' . '', $id)->get(['area_id', 'area_nm_ban']);
        $data = ['responseCode' => 1, 'data' => $list];
        if ($id) {
            return response()->json($data);
        } else {
            return '';
        }
    }

    public function pilgrimUpdate($id, Request $request)
    {
        $decoded_pilgrim_id = Encryption::decodeId($id);

        if (!ACL::getAccsessRight('pilgrim', 'E', $decoded_pilgrim_id))
            die('no access right!');

        //        update check
        //        $is_editable = Configuration::getFirstRowByCaption('PAID_PILGRIM_EDITABLE')->value;
        //        if( $is_editable == 1) { //config for edit mode true or false
        //            $checkGroupPaymentId = Pilgrim::where('id', '=', $decoded_pilgrim_id)
        //                ->where(function ($query) {
        //                    $query->where('group_payment_id', '>', 0);
        //                    $query->where('payment_status', '!=', 12);
        //                })
        //                ->count();
        //        }else{
        //}


        $checkGroupPaymentId = Pilgrim::where('id', '=', $decoded_pilgrim_id)->where('group_payment_id', '>', 0)->count();
        if ($checkGroupPaymentId == 1) {
            \Session::flash('error', 'You have already added in a payment voucher.');
            return redirect('pilgrim-profile/' . $id);
        }
        CommonFunction::createAuditLog('pilgrim.edit', $request);

        $mobile_no_validate = CommonFunction::validateMobileNumber($request->get('mobile'));
        if ($mobile_no_validate != 'ok') {
            \Session::flash('error', $mobile_no_validate);
            return redirect('pilgrim/edit/' . $id)->withInput();
        }
        $pilgrim = Pilgrim::findOrFail($decoded_pilgrim_id);

        // validation for group, depends on, female
        if ((strtolower($pilgrim->gender) == 'female' || Carbon::createFromFormat('Y-m-d', $pilgrim->birth_date)->diffInYears() < 18) && $request->leader_id == '') {
            \Session::flash('error', "You should select a group.");
            return redirect('pilgrim/edit/' . $id)->withInput();
        }
        $ifLeader = Group::where(array('leader_id' => $pilgrim->id))->first();
        if ($request->leader_id != $pilgrim->group_id && $ifLeader) {
            \Session::flash('error', "You have already assigned as a group leader, you can't change the group.")->withInput();
            return redirect('pilgrim/edit/' . $id)->withInput();
        }
        // getting dependent pilgrims list
        $groupId = $pilgrim->group_id;
        $passMode = CommonFunction::passportMode();
        $pass_issue_date = '';
        $pass_exp_date = '';
        if ($request->get('pass_issue_date')) {
            $pass_issue_date = CommonFunction::changeDateFormat($request->get('pass_issue_date'), true);
        }
        if ($request->get('pass_exp_date')) {
            $pass_exp_date = CommonFunction::changeDateFormat($request->get('pass_exp_date'), true);
        }

        if ($pass_issue_date > date('Y-m-d')) {
            Session::flash('error', 'Passport issue date cannot be greater than the current date');
            return redirect('pilgrim/edit/' . $id)->withInput();
        }
        if ($pass_exp_date != '') {
            $ses_pass_expire_date = HajjSessions::where('id', Session::get('active_session'))->pluck('pass_expire_date');
            if ($pass_exp_date < $ses_pass_expire_date) {
                Session::flash('error', 'Passport expire date should be greater than or equal ' . $ses_pass_expire_date);
                return redirect('pilgrim/edit/' . $id)->withInput();
            }
        }

        $rules = array(
            'marital_status' => 'required',
            'mobile' => 'required',
            'district' => 'required',
            'village_ward' => 'required',
            'police_station' => 'required',
            'per_district' => 'required',
            'per_police_station' => 'required',
            'per_village_ward' => 'required',
            'per_post_code' => 'required',
        );
        if(CommonFunction::age($pilgrim->birth_date) <= 18 || $pilgrim->gender == 'female' || $pilgrim->nationality2!='') {
            $rules['dependent_id'] = 'required';
        }
        $additional_rules = array();
        if ($passMode == 1) {
            $additional_rules = [
                'passport_no' => 'required|unique:pilgrims,passport_no,' . $pilgrim->passport_no . ',passport_no',
                'pass_type' => 'required',
                'pass_issue_date' => 'required',
                'pass_exp_date' => 'required',
                'pass_issue_place_id' => 'required',
                'pass_district' => 'required',
                'pass_thana' => 'required',
                'pass_village' => 'required',
            ];
        }

        // For leader
        if ($groupId != 0 && $pilgrim->payment_status == 0) {
            $additional_rules['leader_id'] = 'required';
        }

        // For marital_status
        if ($request->get('marital_status') == 'Married') {
            $additional_rules['spouse_name'] = 'required';
        }

        // if nationality2 has data then validate
        if($pilgrim->nationality2) {
            $additional_rules['dependent_id'] = 'required';
        }

        $rules = array_merge($rules, $additional_rules);
        $this->validate($request, $rules);

        if ($request->get('passport_no') != '') {
            $is_pattern_valid = preg_match_all('/[A-Z]{2}[0-9]{7}$/', $request->get('passport_no'));//ddd
            if ($is_pattern_valid == 0) {
                \Session::flash('error', 'Passport pattern is invalid.');
                return redirect('pilgrim/edit/' . $id)->withInput();
            }

            // Duplicate passport checking
            $if_existed_pass = Pilgrim::where('passport_no', $request->get('passport_no'))
                ->where('id', '!=', $decoded_pilgrim_id)
                ->count();
            if ($if_existed_pass > 0) {
                \Session::flash('error', 'The passport number already taken.');
                return redirect('pilgrim/edit/' . $id)->withInput();
            }
        }

        $decoded_pilgrim_id = Encryption::decodeId($id);
        if (substr($request->get('mobile'), 0, 2) == '01') {
            $mobile = '+88' . $request->get('mobile');
        } else {
            $mobile = $request->get('mobile');
        }

        $update_data = [
            'mobile' => $mobile,
            'occupation' => $request->get('occupation'),
            'marital_status' => $request->get('marital_status'),
            'district' => $request->get('district'),
            'police_station' => $request->get('police_station'),
            'village_ward' => $request->get('village_ward'),
            'post_code' => $request->get('post_code'),
            'passport_no' => $request->get('passport_no'),
            'pass_type' => $request->get('pass_type'),
            'pass_issue_date' => $pass_issue_date,
            'pass_exp_date' => $pass_exp_date,
            'pass_issue_place_id' => $request->get('pass_issue_place_id'),
            'pass_district' => $request->get('pass_district'),
            'pass_thana' => $request->get('pass_thana'),
            'pass_village' => $request->get('pass_village'),
            'pass_post_code' => $request->get('pass_post_code'),
            'spouse_name' => $request->get('spouse_name'),
            'updated_by' => CommonFunction::getUserId()
        ];
        $update_data ['group_id'] = $request->get('leader_id');
        $update_data ['dependent_id'] = $request->get('dependent_id') == '' ? 0 : $request->get('dependent_id');


        if ($request->get('current_address') == 1) {
            $update_data['per_district'] = $request->get('district');
            $update_data['per_police_station'] = $request->get('police_station');
            $update_data['per_village_ward'] = $request->get('village_ward');
            $update_data['per_post_code'] = $request->get('post_code');
        } elseif (!empty($request->get('per_district')) && !empty($request->get('per_post_code'))) {
            $update_data['per_district'] = $request->get('per_district');
            $update_data['per_police_station'] = $request->get('per_police_station');
            $update_data['per_village_ward'] = $request->get('per_village_ward');
            $update_data['per_post_code'] = $request->get('per_post_code');
        } else {
            //Parmanent address  will be not change in else part
        }

        $last_updated_at = Encryption::decodeId($request->get('last_updated_at'));
        $last_updated_by = Encryption::decodeId($request->get('last_updated_by'));

        // ==== Present & Permanent District & Thana Updating ====
        $thana_id = null;
        $district_id = AreaInfo::where('area_nm_ban', trim($request->get('district')))->where('area_type', 2)->pluck('area_id');
        if ($district_id != null) {
            $update_data['district_id'] = $district_id;
            $thana_id = AreaInfo::where('area_nm_ban', trim($request->get('police_station')))->where('pare_id', $district_id)->where('area_type', 3)->pluck('area_id');
            if ($thana_id != null) {
                $update_data['thana_id'] = $thana_id;
            }
        }
        $per_thana_id = null;
        $per_district_id = AreaInfo::where('area_nm_ban', trim($request->get('per_district')))->where('area_type', 2)->pluck('area_id');
        if ($per_district_id != null) {
            $update_data['per_district_id'] = $per_district_id;
            $per_thana_id = AreaInfo::where('area_nm_ban', trim($request->get('per_police_station')))->where('pare_id', $per_district_id)->where('area_type', 3)->pluck('area_id');
            if ($per_thana_id != null) {
                $update_data['per_thana_id'] = $per_thana_id;
            }
        }
        $update_data['area_processed'] = $district_id != null && $per_district_id != null && $thana_id != null && $per_thana_id != null ? 1 : -1;
        // ==== End ====

        $update = PilgrimEditable::where('id', $decoded_pilgrim_id)
            ->where('updated_at', $last_updated_at)
            ->where('updated_by', $last_updated_by)
            ->update($update_data);
        if ($update <= 0) {
            Session::flash('error', 'Data has been changed in the mean time, saving failed. Please check and try again only if necessary.');
            return redirect('pilgrim/edit/' . $id);
        }
        Session::flash('success', 'Group Payment Registered Successfully. But need to be approved.');
        GroupPayment::where('id', $groupId)->update([
            'updated_at' => Carbon::now()
        ]);
        \Session::flash('success', 'Successfully Updated Information!');
        return redirect('pilgrim/edit/' . $id);
    }


    public function pilgrimUpdateForPaid($id, Request $request)
    {
        $decoded_pilgrim_id = Encryption::decodeId($id);
        if (!ACL::getAccsessRight('pilgrim', 'E', $decoded_pilgrim_id))
            die('no access right!');

        //        update check
        $is_editable = Configuration::getFirstRowByCaption('PAID_PILGRIM_EDITABLE')->value;
        if ($is_editable == 1) { //config for edit mode true or false
            $checkGroupPaymentId = Pilgrim::where('id', '=', $decoded_pilgrim_id)
                ->where(function ($query) {
                    $query->where('group_payment_id', '>', 0);
                    $query->where('payment_status', '!=', 12);
                })
                ->count();
        } else {
            $checkGroupPaymentId = Pilgrim::where('id', '=', $decoded_pilgrim_id)->where('group_payment_id', '>', 0)->count();
        }
        if ($checkGroupPaymentId == 1) {
            \Session::flash('error', 'You have already added in a payment voucher.');
            return redirect('pilgrim-profile/' . $id);
        }
        CommonFunction::createAuditLog('pilgrim.edit', $request);

        $mobile_no_validate = CommonFunction::validateMobileNumber($request->get('mobile'));
        if ($mobile_no_validate != 'ok') {
            \Session::flash('error', $mobile_no_validate);
            return redirect('pilgrim/edit/' . $id)->withInput();
        }
        $pilgrim = Pilgrim::findOrFail($decoded_pilgrim_id);

        $passMode = CommonFunction::passportMode();
        $pass_issue_date = '';
        $pass_exp_date = '';
        if ($request->get('pass_issue_date')) {
            $pass_issue_date = CommonFunction::changeDateFormat($request->get('pass_issue_date'), true);
        }
        if ($request->get('pass_exp_date')) {
            $pass_exp_date = CommonFunction::changeDateFormat($request->get('pass_exp_date'), true);
        }
        if ($passMode == 1) {

            $this->validate($request, [
                'mobile' => 'required',
                'district' => 'required',
                'police_station' => 'required',
                'village_ward' => 'required',
                'passport_no' => 'required|unique:pilgrims,passport_no,' . $pilgrim->passport_no . ',passport_no',
                'pass_type' => 'required',
                'pass_issue_date' => 'required',
                'pass_exp_date' => 'required',
                'pass_issue_place' => 'required',
                'pass_district' => 'required',
                'pass_thana' => 'required',
                'pass_village' => 'required',
            ]);
        } else {
            $common = [
                'mobile' => 'required',
                'district' => 'required',
                // 'hidden_district_2' => 'required',
                'village_ward' => 'required',
                'police_station' => 'required'
            ];

            $this->validate($request, $common);
        }
        $decoded_pilgrim_id = Encryption::decodeId($id);
        if (substr($request->get('mobile'), 0, 2) == '01') {
            $mobile = '+88' . $request->get('mobile');
        } else {
            $mobile = $request->get('mobile');
        }

        $update_data = [
            'mobile' => $mobile,
            'occupation' => $request->get('occupation'),
            'marital_status' => $request->get('marital_status'),
            'district' => $request->get('district'),
            'police_station' => $request->get('police_station'),
            'village_ward' => $request->get('village_ward'),
            'post_code' => $request->get('post_code'),
            'passport_no' => $request->get('passport_no'),
            'pass_type' => $request->get('pass_type'),
            'pass_issue_date' => $pass_issue_date,
            'pass_exp_date' => $pass_exp_date,
            'pass_issue_place' => $request->get('pass_issue_place'),
            'pass_district' => $request->get('pass_district'),
            'pass_thana' => $request->get('pass_thana'),
            'pass_village' => $request->get('pass_village'),
            'pass_post_code' => $request->get('pass_post_code'),
            'updated_by' => CommonFunction::getUserId()
        ];

        $last_updated_at = Encryption::decodeId($request->get('last_updated_at'));
        $last_updated_by = Encryption::decodeId($request->get('last_updated_by'));
        $update = PilgrimEditable::where('id', $decoded_pilgrim_id)
            ->where('updated_at', $last_updated_at)
            ->where('updated_by', $last_updated_by)
            ->update($update_data);
        if ($update <= 0) {
            Session::flash('error', 'Data has been changed in the mean time, saving failed. Please check and try again only if necessary.');
            return redirect('pilgrim/edit/' . $id);
        }
        GroupPayment::where('id', $pilgrim->group_id)->update([
            'updated_at' => Carbon::now()
        ]);
        Session::flash('success', 'Successfully Updated Information!');
        return redirect('pilgrim/edit/' . $id);
    }

    public function pilgrimFormView()
    {
        $encrypted_pilgrim_id = Encryption::encodeId(1);
        $decoded_pilgrim_id = Encryption::decodeId($encrypted_pilgrim_id);
        $pilgrim_user = Pilgrim::findOrFail($decoded_pilgrim_id);
        $occupations = Occupation::lists('name_ban', 'name_ban');
        return view("pilgrim::form-view", compact('pilgrim_user', 'occupations'));
    }

    public function obj2ArrayForNID($nidData)
    {
        try {
            $parAddress = $this->explodeAddress(CommonFunction::convertUTF8($nidData->permanentAddress));
            $preAddress = $this->explodeAddress(CommonFunction::convertUTF8($nidData->presentAddress));
            $date_birth = explode('T', $nidData->dob);
            $response = [
                'full_name_bangla' => CommonFunction::convertUTF8($nidData->name),
                'full_name_english' => $nidData->nameEn,
                'father_name' => CommonFunction::convertUTF8($nidData->father),
                'mother_name' => CommonFunction::convertUTF8($nidData->mother),
                'birth_date' => $date_birth[0],
                'per_village_ward' => $parAddress['village_ward'],
                'per_police_station' => $parAddress['thana'],
                'per_district' => $parAddress['district'],
                'per_post_code' => $parAddress['post_code'],
                'village_ward' => $preAddress['village_ward'],
                'police_station' => $preAddress['thana'],
                'district' => $preAddress['district'],
                'post_code' => $preAddress['post_code'],
                'national_id' => $nidData->nid,
                'gender' => $nidData->gender,
                'spouse_name' => isset($nidData->spouse) ? CommonFunction::convertUTF8($nidData->spouse) : '',
                'marital_status' => '', //$nidData->maritialStatus
                'mobile' => '', //$nidData->mobileNo,
                'occupation' => '', //CommonFunction::convertUTF8($nidData->occupation),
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

    public function explodeAddress($address)
    {
        $adl = 4;
        $permanentAddress = explode(',', $address);
        if (count($permanentAddress) <= 1) {
            return [
                'village_ward' => $address,
                'thana' => '',
                'district' => '',
                'post_code' => '',
            ];
        }
        if (count($permanentAddress) > 1) {
            $data['district'] = trim($permanentAddress[count($permanentAddress) - 1]);
        } else {
            $data['district'] = '';
        }
        if (count($permanentAddress) > 3) {
            $data['thana'] = trim($permanentAddress[count($permanentAddress) - 2]);
            $per_post_office = trim($permanentAddress[count($permanentAddress) - 3]);
            $per_post_codes = explode('-', $per_post_office);
            if (count($per_post_codes) > 1) {
                $data['post_code'] = trim($per_post_codes[count($per_post_codes) - 1]);
                if (!is_numeric(CommonFunction::convert2English($data['post_code'])) && count($permanentAddress) > 4) {

                    $per_post_office = trim($permanentAddress[count($permanentAddress) - 4]);
                    $per_post_codes = explode('-', $per_post_office);
                    if (is_numeric(CommonFunction::convert2English(trim($per_post_codes[count($per_post_codes) - 1])))) {
                        $data['post_code'] = trim($per_post_codes[count($per_post_codes) - 1]);
                        $data['thana'] = trim($permanentAddress[count($permanentAddress) - 3]);
                        $adl = 5;
                    }
                }
                $data['post_code'] = CommonFunction::convert2English($data['post_code']);
            } else {
                $data['post_code'] = '';
            }
        } else {
            $data['thana'] = '';
            $data['post_code'] = '';
        }
        $data['village_ward'] = $permanentAddress[0];
        for ($i = 1; $i <= count($permanentAddress) - $adl; $i++) {
            $data['village_ward'] .= ', ' . $permanentAddress[$i];
        }
        if ($adl == 5) {
            $data['village_ward'] .= ', ' . trim($permanentAddress[count($permanentAddress) - 2]);
        }
        return $data;
    }

    /**
     * @param $address from NID address
     * @return array of Address
     * @created April 17, 2016 17:01
     *
     */
    public static function explodeAddressUpdated($address)
    {
        $address = preg_replace('/[\n\r]/', '', $address);
        $expAddress = explode(',', $address);

        $data = [
            'village_ward' => $address,
            'thana' => '',
            'district' => '',
            'post_code' => '',
            'thana_id' => '',
            'district_id' => '',
        ];
        if (count($expAddress) <= 1) {
            return $data;
        }

        $district = trim(last($expAddress));
        $areaDistrict = Area::where(['area_nm_ban' => $district])->where('area_type', 2)->first();
        if ($areaDistrict) {
            $data['district'] = $district;
            $data['district_id'] = $areaDistrict->area_id;
            $data['village_ward'] = preg_replace("/$district/", ' ', $data['village_ward']);


            $tmpAddress = $expAddress;
            unset($tmpAddress[count($expAddress) - 1]);
            $data['village_ward'] = implode(',', $tmpAddress);
            $thanaFlag = 2;

            if (isset($expAddress[count($expAddress) - $thanaFlag])) {
                $thana = trim($expAddress[count($expAddress) - $thanaFlag]);
                $thana_id_tmp = Area::where(['area_nm_ban' => $thana, 'pare_id' => $data['district_id']])->where('area_type', 3)->first();
                if ($thana_id_tmp) {
                    $data['thana'] = $thana;
                    $data['police_station'] = $thana;
                    $data['thana_id'] = $thana_id_tmp->area_id;

                    unset($tmpAddress[count($expAddress) - $thanaFlag]);
                    $data['village_ward'] = implode(',', $tmpAddress);

                } else {
                    $thanaFlag = 3;
                    if (isset($expAddress[count($expAddress) - $thanaFlag])) {
                        $thana = trim($expAddress[count($expAddress) - $thanaFlag]);
                        $thana_id_tmp = Area::where(['area_nm_ban' => $thana, 'pare_id' => $data['district_id']])->where('area_type', 3)->first();
                        if ($thana_id_tmp) {
                            $data['thana'] = $thana;
                            $data['police_station'] = $thana;
                            $data['thana_id'] = $thana_id_tmp->area_id;

                            unset($tmpAddress[count($expAddress) - $thanaFlag]);
                            $data['village_ward'] = implode(',', $tmpAddress);
                        }
                    }
                }
            }
            if ($thanaFlag > 0 AND count($expAddress) > 1) {
                if (isset($expAddress[count($expAddress) - $thanaFlag - 1])) {
                    $postOffice = trim($expAddress[count($expAddress) - $thanaFlag - 1]);
                    $tmpPostOffice = explode('-', $postOffice);
                    if (is_numeric(CommonFunction::convert2English(trim(last($tmpPostOffice))))) {
                        $postCode = trim(last($tmpPostOffice));
                    } else {
                        $postCode = 0;
                    }
                    $data['post_code'] = $postCode;
                }
            }

        }
        $data['village_ward'] = preg_replace('/  /', '', $data['village_ward']);
        return $data;
    }

    public function canRefund($pilgrimID){
        $count = RefundRequest::where('pilgrim_id',$pilgrimID)->count();
        if($count>0){
            return RefundRequest::where('pilgrim_id',$pilgrimID)->whereIn('refund_status',[-11,-12])->count()==0;
        }
        return true;
    }
    public function view($id)
    {
        $pilgrim_id = Encryption::decodeId($id);
        $pilgrim = Pilgrim::leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.payment_status')
            ->leftJoin('group_payment', 'group_payment.id', '=', 'pilgrims.group_payment_id')
            ->leftJoin('area_info', 'area_info.area_id', '=', 'pilgrims.sb_district_id')
            ->leftJoin('users', 'users.id', '=', 'pilgrims.sb_assigned_to')
            ->leftJoin('sb_status', 'sb_status.id', '=', 'pilgrims.sb_status_id')
            ->leftJoin('pilgrim_listing', 'pilgrims.pilgrim_listing_id', '=', 'pilgrim_listing.id')
            ->where('pilgrims.id', $pilgrim_id)
            ->where('pilgrims.is_archived', 0)
            ->first(['pilgrim_listing.name as listedIn', 'pilgrim_listing.sb_verification as sb_verification', 'payment_status.status_name as payment_status_name', 'users.user_full_name', 'area_info.area_nm', 'area_info.area_nm_ban', 'pilgrims.*', 'group_payment.tracking_no as voucher', 'group_payment.id as voucher_id', 'sb_status.status as sb_status', 'sb_status.status_en as sb_status_en']);
        //dd($pilgrim->occupation);

        if (!$pilgrim || $pilgrim->is_archived != 0) {
            \Session::flash('error', 'Invalid pilgrim ID or pilgrim is archived.');
            return redirect()->back();
        }
        if (isset($pilgrim->is_registrable) && $pilgrim->is_registrable == 1) {
            return redirect('registration/application/view/' . Encryption::encodeId($pilgrim->id));
        }
        $is_bangla = ($pilgrim->reg_payment_status == 0) ? true : false;
        $pilgrim->occupation = CommonFunction::getOccupation($pilgrim->occupation,$is_bangla);
        $profile_pic = CommonFunction::getPicture('pilgrim', $pilgrim_id);
        $birth_crt = CommonFunction::getPicture('birth_crt', $pilgrim_id);
        $nationality2 = CommonFunction::getPicture('nationality2', $pilgrim_id);

        $configuration = Config::lists('value', 'caption');

        /*
         * generate qrcode
         */
        if (!file_exists('qrcode/' . $pilgrim->tracking_no . '.png')) {
            $renderer = new \BaconQrCode\Renderer\Image\Png();
            $renderer->setHeight(100);
            $renderer->setWidth(100);
            $writer = new \BaconQrCode\Writer($renderer);
            $qrText = $pilgrim->tracking_no . '-' . str_replace('-', '', $pilgrim->birth_date);
            $writer->writeFile($qrText, 'qrcode/' . $pilgrim->tracking_no . '.png');
        }
        /*
         * end
         */
        $paymentInfo = Payment::leftJoin('payment_status', 'payment_status.id', '=', 'payment.payment_status')
            ->where('pilgrim_id', $pilgrim_id)
            ->orderBy('payment.created_at', 'desc')
            ->groupBy('payment_status.id')
            ->get();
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
                ->join('pilgrims as pilgrims', function ($join) {
                    $join->on('pilgrims.id', '=', 'sb_report.pilgrim_id');
                })
                ->Where(function ($query) use ($pilgrim) {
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
                ->join('pilgrims as pilgrims', function ($join) {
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
        /*if ($pilgrim->payment_status == 12)
            $pdfGenerator = PdfGenerator::createSingleCertificate($pilgrim_id);*/
        return view("pilgrim::view-pilgrim", compact('pilgrim', 'paymentInfo', 'refundInfoLastTwo', 'sbReportInfo', 'bank_payment', 'profile_pic', 'birth_crt', 'nationality2', 'configuration','canRefund'));
    }

    public function checkLeadership(Request $request)
    {
        $app_id = Encryption::decodeId($request->get('app_id'));
        return Group::where('leader_id', $app_id)->count();
    }

    public function printPilgrim($id)
    {
        $decoded_id = Encryption::decodeId($id);
        $pilgrim = Pilgrim::where('id', $decoded_id)->first();
        $bank_payment = Payment::leftJoin('bank', 'payment.bank_id', '=', 'bank.id')
            ->where('pilgrim_id', $decoded_id)->first();
        return view('pilgrim::bank-voucher', compact('pilgrim', 'bank_payment'));
    }

    public function checkPassportNo(Request $request)
    {
        $pilgrim_id = '';
        if (!empty($request->get('enc_pilgrim_id'))) {
            $pilgrim_id = Encryption::decodeId($request->get('enc_pilgrim_id'));
        }
        $passport_no = $request->get('passport_no');

        $is_passport_valid = preg_match_all('/[A-Z]{2}[0-9]{7}$/', $passport_no);
        if ($is_passport_valid == 0) {
            return json_encode(array(
                'responseCode' => 0,
                'message' => 'Passport pattern invalid.'
            ));
        }

        if ($pilgrim_id) {
            $if_existed_pass = Pilgrim::where('passport_no', $passport_no)
                ->where('id', '!=', $pilgrim_id)
                ->count();
        } else {
            $if_existed_pass = Pilgrim::where('passport_no', $passport_no)->count();
        }
        return json_encode(array(
            'responseCode' => 1,
            'message' => '',
            'count' => $if_existed_pass
        ));
    }

    public function searchPilgrim(Request $request, Pilgrim $pilgrim)
    {
        $search_result = $pilgrim->getSearchList(trim($request->get('q')));
        return view("pilgrim::search-list", compact('search_result'));
    }

    public function getDependableList(Request $request)
    {
        $groupId = $request->get('groupId');
        $pilgrimId = $request->get('pilgrimId');
        $data = ['responseCode' => 0, 'data' => ''];
        $dependent = Pilgrim::where('group_id', '=', $groupId)
            ->where('id', '!=', $pilgrimId)
            ->where("is_archived", 0)
            ->where("deleted", 0)
            ->where('payment_status', 0)
            ->where('gender', '=', 'male')
            ->where('identity', '=', 'NID')
            ->where('birth_date', '<', DB::raw('date_add(now(), interval -18 year)'))
            ->lists('full_name_bangla', 'id');

        if ($dependent) {
            $data = ['responseCode' => 1, 'data' => $dependent];
        }
        return response()->json($data);
    }

    public function getNidSource($nid, $birthdate)
    {
        $nid = Encryption::decodeId($nid);
        $birthdate = Encryption::decodeId($birthdate);
        $nidData = DB::table('pilgrims_nid')->where('nid', 'like', $nid)->where('dob', '=', $birthdate)->select('responses')->first();


        if (!$nidData) {
            return 'NID Data not found';
        }
        try {
            $pecah = json_decode($nidData->responses);

            $str1 = "";
            $str2 = "";
            $tableS = "<table style='border:0px;width:100%;'>";
            $tableE = "</table>";
            $string = "Pilgrim Information has been updated!!!";

            if (isset($pecah->return) && $pecah->return) {
                foreach ($pecah->return as $key => $value) {
                    if ($key == "operationResult") {
                        continue;
                    }

                    $label = (string)$key;
                    $v = (string)$value;

                    if ($key == "photo") {
                        $nidPicture = 'data:image/jpeg;base64,' . $v;

                        $str2 .= "<tr>";
                        $str2 .= '<td><label>' . ucfirst($key) . '</label></td>';
                        $str2 .= '<td><img src="' . $nidPicture . '" alt="pilgrim image" class="profile-user-img img-responsive img-circle"/></td>';
                        $str2 .= "</tr>";
                        continue;
                    }


                    $str1 .= "<tr>";
                    $str1 .= '<td><label>' . ucfirst($label) . '</label></td>';
                    $str1 .= '<td>' . CommonFunction::convertUTF8($v) . '</td>';
                    $str1 .= "</tr>";
                }
                $string = $tableS . $str2 . $str1 . $tableE;
            }
        } catch (\Exception $e) {

            $string = "Something went wrong!!!" . $e->getMessage();
        }

        return $string;
    }

    /*     * *******************End of Controller******************** */
}
