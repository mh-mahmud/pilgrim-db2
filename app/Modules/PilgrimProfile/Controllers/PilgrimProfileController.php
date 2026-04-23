<?php

namespace App\Modules\PilgrimProfile\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Payment\Models\Payment;
use App\Modules\Payment\Models\RefundRequest;
use App\Modules\Pilgrim\Models\HmisPilgrimImg;
use App\Modules\Pilgrim\Models\PilgrimDeathImage;
use App\Modules\dashboard\Models\Notification;
use App\Modules\RegistrationPayment\Models\RegistrationPayment;
use App\Modules\Sb\Models\Sb;
use App\User;
use Illuminate\Http\Request;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Replacement\Models\Replacement;
use App\Modules\Pilgrim\Models\RequestPassportUpdate;
use App\Modules\Users\Models\AreaInfo;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;

class PilgrimProfileController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    /**
     * @param $pilgrimID
     * @return bool
     */
    public function canRefund($pilgrimID){
        $count = RefundRequest::where('pilgrim_id',$pilgrimID)->count();
        if($count>0){
            return RefundRequest::where('pilgrim_id',$pilgrimID)->whereIn('refund_status',[-11,-12])->count()==0;
        }
        return true;
    }

    public function view($id, $redirect_uri = '',$redirect_param = '') {
        $redirect['redirect_uri'] = $redirect_uri;
        $redirect['redirect_param'] = $redirect_param;


        $pilgrim_id = Encryption::decodeId($id);

        $pilgrim = Pilgrim::leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.payment_status')
            ->leftJoin('group_payment', 'group_payment.id', '=', 'pilgrims.group_payment_id')
            ->leftJoin('area_info', 'area_info.area_id', '=', 'pilgrims.sb_district_id')
            ->leftJoin('area_info as ai_dist', 'ai_dist.area_id', '=', 'pilgrims.pass_district')
            ->leftJoin('area_info as ai_thana', 'ai_thana.area_id', '=', 'pilgrims.pass_thana')
            ->leftJoin('users', 'users.id', '=', 'pilgrims.sb_assigned_to')
            ->leftJoin('users as sb_user', 'sb_user.id', '=', 'pilgrims.sb_status_by')
            //->leftJoin('users as updated_by_user', 'updated_by_user.id', '=', 'pilgrims.updated_by')
            ->leftJoin('area_info as sb_district', 'sb_district.area_id', '=', 'sb_user.district')
            ->leftJoin('sb_status', 'sb_status.id', '=', 'pilgrims.sb_status_id')
            ->leftJoin('sb_csv_details as sbd', 'pilgrims.tracking_no', '=', 'sbd.tracking_no')
            ->leftJoin('pilgrim_listing', 'pilgrims.pilgrim_listing_id', '=', 'pilgrim_listing.id')
            ->leftJoin('registration_voucher as rv', 'rv.id', '=', 'pilgrims.reg_voucher_id')
            ->leftJoin('occupation as oc', 'pilgrims.occupation', '=', 'oc.id')
            ->leftJoin('pilgrims as pl2','pl2.id','=','pilgrims.maharam_id')
            ->leftJoin('maharam_relationship as mr','pilgrims.maharam_relation','=','mr.id')
            ->where('pilgrims.id', $pilgrim_id)
            ->where('pilgrims.is_archived', 0)
            ->first([
                // pilgrim listing
                'pilgrim_listing.name as listedIn',
                'pilgrim_listing.sb_verification as sb_verification',

                'payment_status.status_name as payment_status_name',
                'users.user_full_name',

                // area info
                'area_info.area_nm',
                'area_info.area_nm_ban',

                'pilgrims.*',

                //group payment
                'group_payment.tracking_no as voucher',
                'group_payment.id as voucher_id',

                //sb related
                'sb_status.status as sb_status',
                'sb_status.publish as sb_publish',
                'sb_status.status_en as sb_status_en',
                'sbd.updated_at as sb_updated_at',

                'ai_dist.area_nm as district_name',
                'ai_thana.area_nm as thana_name',
                'rv.tracking_no as reg_voucher_tracking_no',
                'oc.name as occupation',
                'pl2.full_name_english as maharam_name',
                'mr.name as maharam_relation',
                'sb_user.user_full_name as sb_full_name',
                'sb_district.area_nm_ban as sb_district_name',
                'rv.tracking_no as reg_voucher',

                //updated by user info
                //'updated_by_user.user_full_name as updatedByUser'
            ]);

        // Pre registration agency information
        $pre_reg_agency_info = '';
        if($pilgrim->pre_reg_agency_id) {
            $pre_reg_agency_info = DB::table('agency')->where('id', $pilgrim->pre_reg_agency_id)->first();
        }


        // Registration agency information
        $reg_agency_info = '';
        if($pilgrim->reg_agency_id) {
            $reg_agency_info = DB::table('agency')->where('id', $pilgrim->reg_agency_id)->first();
        }

        // for govt user
        $user_type_explode = explode('x',Auth::user()->user_type);
        $pre_reg_govt_user = '';
        $reg_govt_user = '';
        if($user_type_explode[0]==='10' || $user_type_explode[0]==='4'){
            if($pilgrim->created_by>0){
            $pre_reg_govt_user = User::leftJoin('user_types','user_types.id','=','users.user_type')
                                ->leftJoin('area_info as district','district.area_id','=','users.district')
                                ->where('users.id',$pilgrim->created_by)
                                ->first([
                                    'user_types.type_name as user_type_name',
                                    'users.user_full_name',
                                    'users.user_phone',
                                    'users.user_email',
                                    'district.area_nm as district'
                                ]);
            }

            if($pilgrim->reg_created_by>0){
                $reg_govt_user = User::leftJoin('user_types','user_types.id','=','users.user_type')
                    ->leftJoin('area_info as district','district.area_id','=','users.district')
                    ->where('users.id',$pilgrim->reg_created_by)
                    ->first([
                        'user_types.type_name as user_type_name',
                        'users.user_full_name',
                        'users.user_phone',
                        'users.user_email',
                        'district.area_nm as district'
                    ]);
            }

        }

        if (!$pilgrim || $pilgrim->is_archived != 0) {
            \Session::flash('error', 'Invalid pilgrim ID or pilgrim is archived.');
            return redirect()->back();
        }

        $profile_pic = CommonFunction::getPicture('pilgrim', $pilgrim_id);
        $birth_crt = CommonFunction::getPicture('birth_crt', $pilgrim_id);
        $nationality2 = CommonFunction::getPicture('nationality2', $pilgrim_id);

        $activeSessionId = Session::get('active_session');
        $pass_expire_date = DB::table('hajj_sessions')->where('id',$activeSessionId)->pluck('pass_expire_date');

        // Bank Payment
        $bank_payment = Payment::leftJoin('bank', 'payment.bank_id', '=', 'bank.id')
            ->leftJoin('users', 'payment.confirmed_by', '=', 'users.id')
            ->where('pilgrim_id', $pilgrim_id)
            ->first(['payment.id as payment_id', 'bank.name as bank_name', 'payment.branch_code', 'payment.ref_no', 'payment.created_at as trxn_period',
                'payment.details as payment_details', 'users.user_full_name as bank_user_name', 'users.code']);

        // Pre registration Payment Info
        $paymentInfo = Payment::leftJoin('payment_status', 'payment_status.id', '=', 'payment.payment_status')
            ->where('pilgrim_id', $pilgrim_id)
            ->orderBy('payment.created_at', 'desc')
            ->groupBy('payment_status.id')
            ->get();

        // registration payment info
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
        // Refund related info
        $refundInfoLastTwo = RefundRequest::leftJoin('payment_status', 'payment_status.id', '=', 'refund_request.refund_status')
            ->where('pilgrim_id', $pilgrim_id)
            ->orderBy('refund_request.id','DESC')
            ->select('refund_request.*', 'payment_status.status_name')
            ->limit(2);

        $canRefund = $this->canRefund($pilgrim_id);

        // SB related information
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


        return view("PilgrimProfile::view-pilgrim", compact('pilgrim', 'profile_pic', 'birth_crt', 'nationality2',
            'pass_expire_date', 'pre_reg_agency_info','preRegagencyUser','reg_agency_info','RegagencyUser','refundInfoLastTwo','canRefund','paymentInfo','bank_payment','reg_paymentInfo','sbReportInfo','pre_reg_govt_user','reg_govt_user'));
    }


    public function getNidSource($nid, $birthdate) {
        $nid = Encryption::decode($nid);
        $birthdate = Encryption::decode($birthdate);
        $nidData = DB::table('pilgrims_nid')->where('nid', 'like', $nid)->where('dob', '=', $birthdate)->select('responses')->first();
        if ($nidData) {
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

                    $label = (string) $key;
                    $v = (string) $value;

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
        } else {
            $string = 'Data not found!';
        }
        return $string;
    }

    public function saveDeathPilgrim($id, Request $request)
    {
        $this->validate($request, [
            'file_upload' => 'required|mimes:jpeg,png',
            'death_date' => 'required',
            'location' => 'required',
            'reasons' => 'required',
        ]);
        if (!ACL::getAccsessRight('deathPilgrim', 'IDP'))
            die('no access right!');

        try{

            $inputData=$request->all();
            $pilgrim=Pilgrim::findOrFail(Encryption::decodeId($id));
            $image=$inputData['file_upload'];
            $img_size_limit = 512*1024;
            if (file_exists($image)) {
                $mime_type = $image->getMimeType();
                $deathPicture = "data:$mime_type;base64," . base64_encode(file_get_contents($image));
                if (strlen($deathPicture) > $img_size_limit){
                    $resizedImg = ImageProcessing::resizeBase64WH($deathPicture,960,720);
                    $deathPicture = "data:$mime_type;base64," . base64_encode($resizedImg);
                }
                $pilgrimDeathImage = PilgrimDeathImage::firstOrNew(['pilgrim_id'=>$pilgrim->id]);
                $pilgrimDeathImage->pilgrim_id=$pilgrim->id;
                $pilgrimDeathImage->details=$deathPicture;
                $insert=$pilgrimDeathImage->save();
            }
            if($insert){
                $pilgrim->is_death= 1;
                $pilgrim->death_date= $inputData['death_date'];
                $pilgrim->death_location= $inputData['location'];
                $pilgrim->death_reason= $inputData['reasons'];
                $pilgrim->death_remarks= $inputData['remarks'];
                $pilgrim->death_submitted_by= CommonFunction::getUserId();
                $pilgrim->death_submitted_at=Carbon::now();
                $update = $pilgrim->save();
            }
            if($update)
                Session::flash('success', 'Successfully death information submitted.');
            else
                Session::flash('error', 'Operation Failed [PPC5002]');

            return redirect()->back()->withInput();

        } catch (\Exception $e) {
            DB::rollBack();
            Session::flash('error','Something went wrong [PPC5003]');
            Session::flash('hiddenMsg','Something went wrong!['.$e->getMessage().'] at line no: '.$e->getLine());
            return redirect()->back()->withInput();
        }

    }
    public function approveDeathPilgrim($id)
    {
        if (!ACL::getAccsessRight('deathPilgrim', 'AP'))
            die('no access right!');
        try{
            $pilgrim=Pilgrim::findOrFail(Encryption::decodeId($id));
            $pilgrim->is_death=2;
            $pilgrim->death_approved_reject_by=CommonFunction::getUserId();
            $pilgrim->death_approved_reject_at=Carbon::now();
            $update=$pilgrim->save();
            if($update)
                Session::flash('success', 'Successfully death information approved');
            else
                Session::flash('error', 'Operation Failed [PPC5004]');
            return redirect()->back()->withInput();

        } catch (\Exception $e) {
            DB::rollBack();
            Session::flash('error','Something went wrong [PPC5005]');
            Session::flash('hiddenMsg','Something went wrong!['.$e->getMessage().'] at line no: '.$e->getLine());
            return redirect()->back()->withInput();
        }

    }
    public function rejectDeathPilgrim($id)
    {
        if (!ACL::getAccsessRight('deathPilgrim', 'AP'))
            die('no access right!');
        try{
            $pilgrim=Pilgrim::findOrFail(Encryption::decodeId($id));
            $pilgrim->is_death=-2;
            $pilgrim->death_approved_reject_by=CommonFunction::getUserId();
            $pilgrim->death_approved_reject_at=Carbon::now();
            $update=$pilgrim->save();
            if($update)
                Session::flash('success', 'Successfully death information rejected');
            else
                Session::flash('error', 'Operation Failed [PPC5006]');
            return redirect()->back()->withInput();

        } catch (\Exception $e) {
            DB::rollBack();
            Session::flash('error','Something went wrong [PPC5007]');
            Session::flash('hiddenMsg','Something went wrong!['.$e->getMessage().'] at line no: '.$e->getLine());
            return redirect()->back()->withInput();
        }

    }


    public function storeLuggageMissingInfo(Request $request)
    {
        if(!ACL::getAccsessRight('pilgrim','SP'))
            dd('Invalid Access');

        $data['missing_date'] = Carbon::now();
        $data['remarks'] = $request->get('remarks');
        $data['pid'] = Encryption::decodeId($request->get('pid'));
        $data['pilgrim_id'] = Encryption::decodeId($request->get('pilgrim_id'));
        $data['created_at'] = date('Y-m-d H:i:s',time());
        $data['created_by'] = CommonFunction::getUserId();

        if(DB::table('luggage_missing')->insertGetId($data))
        {
            Session::flash('success', 'Missing Information has been saved.!');
        }
        else
        {
            Session::flash('error', 'Missing Information has not been saved!');
        }
        return redirect::back();
    }


    public function setLuggageFound(Request $request)
    {
        $id = Encryption::decodeId($request->get('id'));
        $status = DB::table('luggage_missing')->where('id',$id)
            ->update(['status' => 2,'updated_at' => date('Y-m-d H:i:s'),'updated_by' => CommonFunction::getUserId()]);

        if($status)
        {
            Session::flash('success', 'This luggage missing information has been resolved.');
        }
        else
        {
            Session::flash('error', 'This luggage missing information has not been resolved!');
        }
        return 'success';
    }

    public function storePilgrimMissingInfo(Request $request)
    {
        if(!ACL::getAccsessRight('pilgrim','SP'))
            dd('Invalid Access');

        $data['missing_date'] = date('Y-m-d H:i:s',time());
        $data['remarks'] = $request->get('remarks');
        $data['pid'] = Encryption::decodeId($request->get('pid'));
        $data['pilgrim_id'] = Encryption::decodeId($request->get('pilgrim_id'));
        $data['created_at'] = date('Y-m-d H:i:s',time());
        $data['created_by'] = CommonFunction::getUserId();

        if(DB::table('pilgrims_lost')->insertGetId($data))
        {
            Session::flash('success', 'Pilgrim Lost Information has been saved.!');
        }
        else
        {
            Session::flash('error', 'Pilgrim Lost Information has not been saved!');
        }
        return redirect::back();
    }

    public function setPilgrimFound(Request $request)
    {
        $id = Encryption::decodeId($request->get('id'));
        $status = DB::table('pilgrims_lost')->where('id',$id)
            ->update(['status' => 2,'updated_at' => date('Y-m-d H:i:s'),'updated_by' => CommonFunction::getUserId()]);

        if($status)
        {
            Session::flash('success', 'This Pilgrim Lost information has been resolved.');
        }
        else
        {
            Session::flash('error', 'This Pilgrim Lost information has not been resolved!');
        }
        return 'success';
    }



    /**
     * @param $id (Encrypted)
     */
    public function printPilgrimProfile($id){
        /*
        if(!(Auth::user()->user_type=='15x151' || Auth::user()->user_type=='2x205' || Auth::user()->user_type=='2x202' || Auth::user()->user_type=='2x203')){
            die("No access right.");
        }
        */
        $pilgrim_id = Encryption::decodeId($id);

        $pilgrim_image = HmisPilgrimImg::where('pilgrim_id',$pilgrim_id)->pluck('details');

        $pilgrimInfo=DB::table('hmis_pilgrims')
            ->leftJoin('hmis_pilgrims as guide', function($join)
            {
                $join->on('hmis_pilgrims.guide_id', '=', 'guide.id');
                $join->on('hmis_pilgrims.guide_id', '!=', 'hmis_pilgrims.id');
            })
            ->leftJoin('hmis_pilgrims as monazzem', function($join2)
            {
                $join2->on('monazzem.hmis_agency_id', '=', 'hmis_pilgrims.hmis_agency_id');
                $join2->on('monazzem.pilgrim_type_id', '=', DB::raw('(CASE WHEN hmis_pilgrims.is_govt = "Private" THEN 3 ELSE 5 END)'));
            })
            ->leftJoin('trip_master as tm', function($join3)
            {
                $join3->on('tm.id', '=', 'hmis_pilgrims.bd_to_ksa_id');
                $join3->where('tm.trip_type_id','=',1);
            })
            ->leftJoin('flights', 'flights.id', '=', 'tm.flight_id')
            ->leftJoin('houses', 'houses.id', '=', 'tm.house_id')
            ->leftJoin(PRP_DB.'.muallem', 'muallem.id', '=', 'houses.muallem')
            ->leftJoin(PRP_DB.'.area_info as ai_dis', 'hmis_pilgrims.pass_district', '=', 'ai_dis.area_id')
            ->leftJoin(PRP_DB.'.area_info as ai_thana', 'hmis_pilgrims.pass_thana', '=', 'ai_thana.area_id')
            ->leftJoin(PRP_DB.'.agency','hmis_pilgrims.hmis_agency_id','=','agency.id')
            ->leftJoin('house_floor_room_pilgrims as room', function($join4)
            {
                $join4->on('room.pilgrim_id', '=', 'hmis_pilgrims.id');
                $join4->on('room.house_id','=','houses.id');
            })
            ->leftJoin('house_rooms', 'house_rooms.id', '=', 'room.room_id')
            ->where('hmis_pilgrims.id',$pilgrim_id)
            ->first([
                // Pilgrim Info
                'hmis_pilgrims.id as pilgrim_id',
                'hmis_pilgrims.pid as pilgrim_PID',
                'hmis_pilgrims.full_name_english as full_name',
                'hmis_pilgrims.father_name_english as father_name',
                'hmis_pilgrims.mother_name_english as mother_name',
                'hmis_pilgrims.gender',
                'hmis_pilgrims.husband_name',
                'hmis_pilgrims.passport_no',
                'hmis_pilgrims.emergency_address',
                'hmis_pilgrims.mobile',
                'hmis_pilgrims.ksa_mobile_no',
                'hmis_pilgrims.hmis_agency_id',

                // Monazzem Info
                'monazzem.id as monazzem_id',
                'monazzem.pid as monazzem_pid',
                'monazzem.full_name_english as monazzem_name',

                // Guide Info
                'guide.id as guide_id',
                'guide.pid as guide_pid',
                'guide.full_name_english as guide_name',
                'guide.ksa_mobile_no as guide_phone',

                'tm.id as trip_id',
                'tm.trip_no',
                'tm.trip_date',
                'flights.flight_code as flight_no',

                // Muallem info
                'muallem.id as muallem_id',
                'muallem.mua_name as muallem_name',
                'muallem.mua_no as muallem_no',
                'muallem.mua_phone as muallem_mobile',

                // Area Info
                'ai_dis.area_nm as pass_district',
                'ai_thana.area_nm as pass_thana',

                // House Info
                'houses.house_no',
                'houses.house_name',
                'houses.city',
                'houses.house_area',

                //room info
                'house_rooms.room_no',
                'room.id as rid', 'house_rooms.id as hid',

                // Agency Info
                'agency.name as agency_name',
                'agency.phone as agency_phone',
                'agency.license_no as agency_license',
            ]);


        $agency_id = $pilgrimInfo->hmis_agency_id;
        $monazzem = '';
        if($pilgrimInfo->hmis_agency_id) {
            $agency_info = DB::table(PRP_DB . '.agency')->where('id', $agency_id)->first();
            $monazzem = CommonFunction::getMonazzemInfo($pilgrimInfo->hmis_agency_id);
        }

        return view('PilgrimProfile::printable-profile',compact('pilgrimInfo','pilgrim_image','monazzem'));
    }




    private function getFlights($pilgrim_id)
    {
        $flights = DB::select(DB::raw("
select h.id house_id, t.flight_id hajjFlight,fp.flight_id actualHajjFlight, h.house_no, rt.flight_id returnFlight,
 concat(h.house_no,' - ',h.house_name,', ',h.first_lease, ', ',h.house_area,', ',h.area,ifnull(concat(' (',h.arabic_house_address,')'),'')) house, concat(h.latitude,',',h.longitude) `Location_maps`
 , t.is_publish_building, rt.is_publish_building rtn_is_publish_building,t.is_publish_flight, rt.is_publish_flight rtn_is_publish_flight
 ,t.trip_no, date_format(t.trip_date,'%d %M') trip_date, rt.trip_no rtn_trip_no, date_format(rt.trip_date,'%d %M') rtn_trip_date
    ,mu.id as muallem_id, mu.mua_name as muallem_name, mu.mua_no as muallem_no, mu.mua_phone as muallem_mobile
from hmis_pilgrims p
left join trip_master t on p.bd_to_ksa_id=t.id
left join houses h on t.house_id=h.id
left join flight_passenger_passports fp on fp.passport_no=p.passport_no
left join trip_master rt on p.ksa_to_bd_id=rt.id
left join `".env('PRP_DB')."`.muallem mu on h.muallem=mu.id
where p.id=$pilgrim_id group by p.id
"));
        if($flights)
            return $flights[0];
        return [];
    }

    private function getFlightData($id)
    {
        if($id >0) {
            $flight = DB::select(DB::raw("select f.flight_code, date_format(ifnull(ifnull(f.departure_actual_time,f.departure_revise_schedule),f.departure_time),'%d %M %H:%i') flightTime,
concat(origin.name,' - ',dest.name) route,f.flight_status
from flights f
left join flight_cities origin on f.departure_city=origin.id
left join flight_cities dest on f.arrival_city=dest.id
where f.id=$id"));
            if ($flight) {
                if ($flight[0]->flight_code) {
                    $flightcode = trim($flight[0]->flight_code);
                    $num = substr($flightcode, 3);
                    settype($num, "integer");
                    $flight[0]->flightrader24code = strtolower(substr($flightcode, 0, 2) . $num);
                }
            }
            if(isset($flight[0]))
                return $flight[0];
        }
        return [];
    }

    private function getHousePicture($id)
    {
        if($id >0) {
            $house = DB::select(DB::raw("select group_concat(id) pictures from house_image hi where hi.house_id=$id and img_type='house'"));
            if(isset($house[0]))
                return $house[0]->pictures;
        }
        return null;
    }





    private function isBdNumber($number)
    {
        $bdprefix = ['+88','880','017','016','011','015','018','019'];
        $number_prefix = substr($number, 0, 3);
        return in_array($number_prefix, $bdprefix) ? true : false;
    }

    private function formatBDNumber($number)
    {
        $bdprefix = ['880'];
        $number_prefix = substr($number, 0, 3);
        return in_array($number_prefix, $bdprefix) ? '+'.$number : $number;
    }
    public function storeSms(Request $request)
    {
        $pid = Encryption::decodeId($request->get('pid'));
        $number = str_replace('+','',$request->get('mobile'));

        $data['source'] = $request->get('sms');
        $data['destination'] = $number;
        $data['is_sent'] = 0;
        $data['msg_type'] = 'SMS';
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_by'] = CommonFunction::getUserId();
        $data['priority'] = 1;

        if($this->isBdNumber($number))
        {
            $data['destination'] = $this->formatBDNumber($number);
            if(Notification::insert($data))
            {
                Session::flash('success', 'SMS has been sent successfully!');
            }
            else
            {
                Session::flash('error', 'SMS has not been sent yet!');
            }
        }
        else
        {
            if(DB::table('sms')->insertGetId($data))
            {
                Session::flash('success', 'SMS has been sent successfully!');
            }
            else
            {
                Session::flash('error', 'SMS has not been sent yet!');
            }
        }
        return redirect::back();
    }





    /*     * *****************************The controller class ends here****************************** */
}
