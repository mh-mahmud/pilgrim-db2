<?php

namespace App\Modules\Web\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Dashboard\Models\DashboardObjectDynamic;
use App\Modules\Dashboard\Models\SearchLog;
use App\Modules\Monazzem\Models\Monazzem;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Pilgrim\Models\PilgrimNid;
use App\Modules\Settings\Models\Agency;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Settings\Models\HajjSessions;
use App\Modules\Training\Models\TrainingParticipants;
use App\Modules\Training\Models\TrainingSchedule;
use App\Modules\TransferPilgrim\Models\TransferPilgrimRecords;
use App\Modules\Users\Models\UsersModel;
use App\Modules\Web\Models\Web;
use App\Modules\Payment\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Mockery\CountValidator\Exception;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Settings\Models\Bank;

class WebController extends Controller {

    /**
     * Display a Pilgrim Profile via Tracking no.
     *
     * @param Request $request
     * TracingNo $request->get('q')
     * @return Response
     */
    public function index(Request $request)
    {

        if(isset($_GET['app_key']) && isset($_GET['q'])){
            $app_key = $_GET['app_key'];
            $app_key_count = DB::table(env('HMSDB').'.app_users')
                ->where('reg_key', $app_key)
                ->where('is_archived', 0)
                ->whereRaw(DB::raw('LOWER(tracking_no)="'.$_GET['q'].'"'))
                ->count();
            if($app_key_count==0){
                return "Invalid app key";
            }
        }


        if(!Session::has('active_session_name')) {
            Session::put('active_session_name', HajjSessions::where('state', 'active')->pluck('caption'));
        }
        $this->validate($request, ['q' => 'required']);
        $key = strtoupper(trim($request->get('q')));
        $key = preg_replace('/[^A-Za-z0-9]/', '', $key);
        $passport=$key;
//            $key = str_replace('O', '0', $key);
        $request->replace(['q'=>$key]);

        $list = null; // $userModel->loginChart();
        $noticeData = WebController::getDashboardObjectsJson('NOTICE_PUBLIC');

        $notice = [];
        if($noticeData) {
            $noticeDecodedData = json_decode($noticeData);
            $notice = $noticeDecodedData->json;
        }

        /**
         * Some condition and validation about the Tracking no.
         */
        $length = strlen($key);
        $prefix = substr(strtoupper($key),0,1);
        if(is_numeric($key)){
            if($length==13 || $length==17){
                $error_msg = 'search with NID is not available! Please see the bellow text:';
            } else {
                $error_msg = 'search with Serial No is not available! Please see the bellow text:';
            }
            return view('login', compact('list', 'notice', 'error_msg','district','police_station'));
        }else if($length >13 || $length<5){
            $error_msg = 'Pilgrim Tracking No is not valid! Please see the bellow text:';
            return view('login', compact('list', 'notice', 'error_msg','district','police_station'));
        }

        /**
         * Have to search the Tracking no in HMIS
         */
        $isHmisPilgrim = true;
        $pilgrimInfo = DB::table(env('HMIS_DB').'.hmis_pilgrims')
            ->leftJoin('users', 'users.id', '=', 'hmis_pilgrims.hmis_created_by')
            ->leftJoin('sb_status as sb', 'hmis_pilgrims.sb_status_id', '=', 'sb.id')
            ->leftJoin('sb_csv_details as sbd', 'hmis_pilgrims.tracking_no', '=', 'sbd.tracking_no')
            ->leftJoin('maharam_relationship as mr','mr.id','=','hmis_pilgrims.maharam_relation')
            ->where('hmis_pilgrims.tracking_no', $key)
            ->where('hmis_pilgrims.is_batch_archived', 0)
            ->orWhere('hmis_pilgrims.passport_no', $passport)
            ->first(
                ['users.user_full_name',
                    'users.user_email',
                    'users.user_phone',
                    'hmis_pilgrims.*',
                    'sb.status_en','sb.publish as sb_publish','sbd.updated_at as sb_updated_at',
                    'mr.name as maraharam_relation'
                ]);
        $monazzemInfo='';
        $guideInfo='';
        $tripInfos='';
        $moallem='';



        if(!$pilgrimInfo) {
            /**
             * If not found the pilgrim in HMIS then search in PRP
             */
            $pilgrimOtherInfo = array();
            $isHmisPilgrim = false;
            $pilgrimInfo = $this->getPreRegisteredPilgrimInfo($key);
        }
        else{
            $pilgrimOtherInfo = $this->getOthersInfo($pilgrimInfo);
            $image_data=DB::table(HMIS_DB . '.hmis_pilgrim_img')
                ->whereIn('pilgrim_id',[$pilgrimOtherInfo->guide_id])
                ->groupBy('pilgrim_id')
                ->get();
            $images = [];
            foreach($image_data as $data){
                $images[$data->pilgrim_id] = $data->details;
            }

            $govtAgencyInfo=Configuration::where('caption','GOVT_PILGRIM_AGENCY')->pluck('details');

        }

        if($pilgrimInfo) {
            $flights = $this->getFlights($pilgrimInfo->id);
            if ($flights) {
                if ($flights->actualHajjFlight > 0) {
                    $flight_id = $flights->actualHajjFlight;
                } else {
                    $flight_id = $flights->hajjFlight;
                }
                $flight_data = $this->getFlightData($flight_id);
                $return_flight_data = $this->getFlightData($flights->returnFlight);

                $house_pictures = $this->getHousePicture($flights->house_id);
                if($house_pictures){
                    $house_pictures=Encryption::encodeId($house_pictures);
                }
            }
        }

        $is_transferred = '';
        $profile_pic = '';
        if ($pilgrimInfo) {

            /**
             * Profile picture have to take from HMIS when pilgrims are selected from HMIS
             * other wise take from PRP
             */
            $profile_pic = CommonFunction::getPicture('pilgrim', $pilgrimInfo->id, $isHmisPilgrim);

            $bank = [];
            $relatedPilgrims = [];
            $regAgencyInfo = [];
            if($isHmisPilgrim || $pilgrimInfo->reg_payment_status == 11 || $pilgrimInfo->reg_payment_status == 12) {

                /**
                 * Unit members and agency information for HMIS/PRP
                 */

                if($isHmisPilgrim){ // related pilgrims for hmis pilgrims

                    if($pilgrimInfo->reg_voucher_id>0) {
                        $relatedPilgrims = DB::table(env('HMIS_DB') . '.hmis_pilgrims')
                            ->where('reg_voucher_id', $pilgrimInfo->reg_voucher_id)
                            ->where('id', '!=', $pilgrimInfo->id)
                            ->where('is_batch_archived', '=', 0)
                            ->orderBy('flag', 'desc')
                            ->orderBy('full_name_english')
                            ->get([
                                'full_name_english',
                                'police_station',
                                'district',
                                'id',
                                DB::raw('(`id` = ' . $pilgrimInfo->maharam_id . ') as flag')]);

                    }elseif($pilgrimInfo->pilgrim_type_id == 4 OR $pilgrimInfo->pilgrim_type_id == 6 ){
                        /**
                         * 4/6 for GUIDE pilgrim
                         */
                        $relatedPilgrims = DB::table(env('HMIS_DB') . '.hmis_pilgrims')
                            ->where('guide_id', '=', $pilgrimInfo->id)
                            ->where('id', '!=', $pilgrimInfo->id)
                            ->where('is_batch_archived', '=', 0)
                            ->orderBy('full_name_english')
                            ->get([
                                'full_name_english',
                                'police_station',
                                'district',
                                'id',
                                DB::raw('0 as flag')]);
                    }
                    $regAgencyInfo = Agency::find($pilgrimInfo->hmis_agency_id);

                }else { //related pilgrims for registered pilgrims

                    $is_transferred = TransferPilgrimRecords::where('pilgrim_id',$pilgrimInfo->id)->count();
                    if ($pilgrimInfo->reg_voucher_id > 0) {
                        $relatedPilgrims = Pilgrim::where('reg_voucher_id', $pilgrimInfo->reg_voucher_id)
                            ->where('id', '!=', $pilgrimInfo->id)
                            ->where('pilgrims.is_archived',0)
                            ->orderBy('flag', 'desc')
                            ->orderBy('full_name_english')
                            ->get([
                                'pilgrims.full_name_english',
                                'pilgrims.police_station',
                                'pilgrims.district',
                                'pilgrims.id',
                                DB::raw('(`id` = ' . $pilgrimInfo->maharam_id . ') as flag')]);
                    }
                    $regAgencyInfo = Agency::find($pilgrimInfo->reg_agency_id);
                }

            }elseif($pilgrimInfo->payment_status==11 || $pilgrimInfo->payment_status == 12){
                /**
                 * Bank information for pre-registered pilgrims only
                 * Agency info for Pre-registered pilgrims only
                 */
                $agencyInfo = Agency::leftJoin('pilgrims', 'agency.id', '=', 'pilgrims.pre_reg_agency_id')
                    ->where('pilgrims.is_govt', 'Private')
                    ->where('pilgrims.tracking_no', $key)
                    ->first(['agency.name as agency_name', 'agency.license_no']);

                $bank = Payment::leftJoin('bank','bank_id','=','bank.id')
                    ->leftJoin('bank_branches as bb', function($query){
                        $query->on('payment.branch_code','=','bb.code');
                        $query->on('payment.bank_id','=','bb.bank_id');
                    })
                    ->where('pilgrim_id',$pilgrimInfo->id)
                    ->first(['bank.name','bb.name as branch','bank.website','payment.received_at','payment.confirmed_at']);
            }else{
                $bank = '';
            }
            if($regAgencyInfo) {
                $monazzemInfo = $this->getMonazzemInfo($regAgencyInfo->id);
            }else{
                $monazzemInfo = '';
            }
            $is_replaced = DB::table(env('HMIS_DB').'.replace_request')
                ->where('tracking_no',$pilgrimInfo->tracking_no)
                ->where('is_approved',1)
                ->count();

            //Visa Information
            $visaInfo = DB::select(DB::raw("select * from (
select hajj_id application_id, concat(first_name, ' ', familly_name) Name, status status, 1 as ord 
from ".env('HMIS_DB').".ehaj_data
where passport_no='$pilgrimInfo->passport_no' and is_archived = 0
union all
select hajj_id application_id, concat(first_name, ' ', family_name) Name, hajj_status status, 2 as ord
from ".env('HMIS_DB').".do_request_details
where passport_no='$pilgrimInfo->passport_no' and is_archived = 0) t order by ord, application_id desc limit 1"));
            SearchLog::newLog($key, 'login-page', 1, $request);
            return view('login', compact('list', 'notice', 'pilgrimInfo', 'profile_pic', 'agencyInfo','bank','is_transferred','relatedPilgrims','regAgencyInfo','isHmisPilgrim','pilgrimOtherInfo','govtAgencyInfo','images','flights','flight_data','return_flight_data','monazzemInfo','house_pictures','visaInfo','is_replaced'));
        } else {
            SearchLog::newLog($key, 'login-page', 0, $request);
            $error_msg = 'Pilgrim not found!';
            return view('login', compact('list', 'notice', 'error_msg','district','police_station'));
        }
    }


    private function getFlights($pilgrim_id)
    {
        $flights = DB::select(DB::raw("select h.id house_id, t.flight_id hajjFlight,fp.flight_id actualHajjFlight, h.house_no, rt.flight_id returnFlight,
 concat(h.house_no,' - ',h.house_name,', ',h.first_lease, ', ',h.house_area,', ',h.area) house, concat(h.latitude,',',h.longitude) `Location_maps`
 , t.is_publish_building, rt.is_publish_building rtn_is_publish_building,t.is_publish_flight, rt.is_publish_flight rtn_is_publish_flight
 ,t.trip_no, date_format(t.trip_date,'%d %M') trip_date, rt.trip_no rtn_trip_no, date_format(rt.trip_date,'%d %M') rtn_trip_date
    ,mu.id as muallem_id, mu.mua_name as muallem_name, mu.mua_no as muallem_no, mu.mua_phone as muallem_mobile
from ".env('HMIS_DB').".hmis_pilgrims p
left join ".env('HMIS_DB').".trip_master t on p.bd_to_ksa_id=t.id
left join ".env('HMIS_DB').".houses h on t.house_id=h.id
left join ".env('HMIS_DB').".flight_passenger_passports fp on fp.passport_no=p.passport_no
left join ".env('HMIS_DB').".trip_master rt on p.ksa_to_bd_id=rt.id
left join muallem mu on h.muallem=mu.id
where p.id=$pilgrim_id and p.is_batch_archived = 0  group by p.id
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
from ".env('HMIS_DB').".flights f
left join ".env('HMIS_DB').".flight_cities origin on f.departure_city=origin.id
left join ".env('HMIS_DB').".flight_cities dest on f.arrival_city=dest.id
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
            $flight = DB::select(DB::raw("select group_concat(id) pictures from ".env('HMIS_DB').".house_image hi where hi.house_id=$id and img_type='house'"));
            if(isset($flight[0]))
                return $flight[0]->pictures;
        }
        return null;
    }

    private function getOthersInfo($pilgrimInfo)
    {
        $result = DB::table(HMIS_DB . '.hmis_pilgrims')
            ->leftJoin(HMIS_DB . '.hmis_pilgrims as guide', function($join)
            {
                $join->on('hmis_pilgrims.guide_id', '=', 'guide.id');
                $join->on('hmis_pilgrims.guide_id', '!=', 'hmis_pilgrims.id');
            })
            ->where('hmis_pilgrims.id',$pilgrimInfo->id)
            ->where('hmis_pilgrims.is_batch_archived',0)
            ->first([
                'hmis_pilgrims.id as pilgrim_id',
                'guide.id as guide_id',
                'guide.pid as guide_pid',
                'guide.full_name_english as guide_name',
                'guide.ksa_mobile_no as guide_mobile'
            ]);
        return $result;
    }

    private function getMonazzemInfo($id)
    {
        if($id >0) { //agency id
            $data = DB::select(DB::raw("SELECT m.monazzem_passport,m.monazzem_name,m.monazzem_mobile_bd,m.monazzem_mobile_sa, hp.id,pi.details
FROM `monazzem` m
left join ".HMIS_DB.".`hmis_pilgrims` as hp on m.monazzem_passport = hp.passport_no
left join ".HMIS_DB.".hmis_pilgrim_img pi on hp.id=pi.pilgrim_id
where m.agency_id=$id"));
            if(isset($data[0]))
                return $data[0];
        }
        return [];
    }

    private function getPreRegisteredPilgrimInfo($key)
    {
        return Web::leftJoin('group_payment', 'group_payment.id', '=', 'pilgrims.group_payment_id')
            ->leftJoin('users', 'users.id', '=', 'pilgrims.created_by')
            ->leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.payment_status')
            ->leftJoin('pilgrim_listing', 'pilgrims.pilgrim_listing_id', '=', 'pilgrim_listing.id')
            ->leftJoin('agency', 'pilgrims.reg_agency_id', '=', 'agency.id')
            ->leftJoin('sb_status as sb', 'pilgrims.sb_status_id', '=', 'sb.id')
            ->leftJoin('sb_csv_details as sbd', 'pilgrims.tracking_no', '=', 'sbd.tracking_no')
            ->leftJoin('maharam_relationship as mr', 'mr.id', '=', 'pilgrims.maharam_relation')
            //->where('pilgrims.tracking_no', $key)

            ->where(function($query) use ($key)
            {
                $query->where('pilgrims.tracking_no', $key)
                    ->orWhere('pilgrims.passport_no', $key);
            })

            ->where('pilgrims.is_archived', 0)
            ->first(
                ['users.user_full_name',
                    'users.user_email',
                    'users.user_phone',
                    'pilgrims.*',
                    'group_payment.tracking_no as voucher',
                    'group_payment.id as voucher_id',
                    'payment_status.status_name as payment_status_name',
                    'pilgrim_listing.is_registrable as eligible',
                    'pilgrim_listing.registration_end',
                    'agency.name as agency_name',
                    'sb.status_en', 'sb.publish as sb_publish','sbd.updated_at as sb_updated_at',
                    'mr.name as maraharam_relation', 'pilgrims.gender as relation_gender'
                ]);
    }


    public function pilgrimAdvancedSearch(Request $request){
        // try {
        $data = $request->all();
        $filter_pid_nid = $data['filter_pid'];
        $filter_name = $data['filter_name'];
        $filter_f_name = $data['filter_f_name'];
        $filter_gender = $data['filter_gender'];
        $district = $data['district'];
        $police_station = $data['police_station'];
        $filter_age = $data['filter_age'];
        $filter_age_to = $data['filter_age_to'];

        $whereCondition = [];
        /*if($filter_pid_nid !=''){ $whereCondition['pilgrims.national_id'] = $filter_pid_nid; }*/
        if($filter_name !=''){ $whereCondition['pilgrims.full_name_english'] = $filter_name; }
        if($filter_f_name !=''){ $whereCondition['pilgrims.father_name'] = $filter_f_name; }
        if($filter_gender !=''){ $whereCondition['pilgrims.gender'] = $filter_gender; }
        if($district !=''){ $whereCondition['pilgrims.district_id'] = $district; }
        if($police_station !=''){ $whereCondition['pilgrims.thana_id'] = $police_station; }
        $whereCondition['pilgrims.is_archived'] = 0;


        /*if($filter_age !=''){ $whereCondition['pilgrims.full_name_english'] = $filter_age; }*/
        if($filter_age_to !=''){
            $ageTo = $filter_age_to;
        }else{
            $ageTo = Carbon::now()->format('Y-m-d');
        }
        $pilgrimInfo = Web::leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.payment_status')->where($whereCondition);
        if($filter_pid_nid !=''){
            $pilgrimInfo->where('pilgrims.national_id','=',$filter_pid_nid);
            $pilgrimInfo->orWhere('pilgrims.tracking_no','=',$filter_pid_nid);
        }
        if($filter_age !=''){
            $pilgrimInfo->where('pilgrims.birth_date','>=',$filter_age);
            $pilgrimInfo->where('pilgrims.birth_date','<=',$ageTo);
        }
        $result = $pilgrimInfo->limit(100)->get();
        $pilgrimInfod = array();
        if(!empty($result)){
            foreach($result as $pilgrimIns){
                $pilgrimInfod[]['img'] = CommonFunction::getPicture('pilgrim', $pilgrimIns->id);
            }
            $data = ['responseCode' => 1, 'msg' => 'Successfully getting data!','pilgrimInfo'=>$result,'pilgrimImg'=>$pilgrimInfod,'test'=>$ageTo];
        } else {
            $data = ['responseCode' => 0, 'msg' => 'Error sending data'];
        }

//        } catch (\Exception $e) {
//            $data = ['responseCode' => 0, 'msg' => 'Error sending data'];
//        }


        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function loadHalNagatDiv() {
        $userModel = new UsersModel();
        $list = $userModel->loginChart();
        return view('login-dashboard', compact('list'));
    }

    public static function getDashboardObjectsJson($key){
        $data = array('responseCode'=>0,'data'=>'');
        $response = '';
        $object_details = DashboardObjectDynamic::where('key',$key)->first();
        if($object_details) {
            if ($object_details->updated_at && $object_details->updated_at > '0') {
                $extended_time = Carbon::parse($object_details->updated_at)->addSeconds($object_details->time_limit);
            }else{
                $extended_time = Carbon::now();
            }

            if($extended_time<=Carbon::now()){ // limited time over
                $sql = $object_details->query;
                $response = json_encode(DB::select(DB::raw($sql)));
                DashboardObjectDynamic::where('key',$key)->update([
                    'response'=>$response,
                    'updated_at'=>Carbon::now()
                ]);
            }else{
                // limited time is not over
                $response = $object_details->response;
            };
            $return_response = json_encode(array(
                'key'=>$key,
                'title'=>$object_details->title,
                'layout'=>$object_details->layout,
                'json'=>json_decode($response)
            ));
            return $return_response;
        }else{
            return null;
        }
    }

    public static function getPageTitles($key){
        $object_details = DashboardObjectDynamic::where('pages','like', "%".$key."]%")->get(['title','key']);
        if($object_details) {

//            $return_response = json_encode(array(
//                    'key'=>$key,
//                    'title'=>$object_details->title
//            ));
            return $object_details;
        }else{
            return null;
        }
    }

    public function loadPageObjects(Request $request)
    {
        $key = $request->get('key');
        $response = $this->getPageTitles($key);
        if($response){
            $result = json_decode($response);
            $HtmlData='';
            foreach($result as $row){
                $HtmlData .= '<div class="'.$row->key.'" id="'.$row->key.'" ><a href="#'.$row->key.'" onclick="loadObject(\''.$row->key.'\')"><div class="text-center widget-custom"><div>' .$row->title. '</div><div class="vk_ard"></div></div></a>';

                $HtmlData.='</div>';
            }
            return array('responseCode'=>1,'data'=>$HtmlData);
        }else{
            return array('responseCode'=>0,'data'=>'Data not found.');
        }
    }



    public function loadDashboardObjectsList(Request $request){
        $key = $request->get('key');
        $response = $this->getDashboardObjectsJson($key);
        $result = json_decode($response);
//        dd($response);
        if($response!=null){
            $HtmlData = '<h3 style="text-align: center;">' .$result->title. '</h3>';
            $HtmlData .= createHTMLTable($result->json,255);
            return array('responseCode'=>1,'data'=>$HtmlData);
        }else{
            return array('responseCode'=>0,'data'=>'Data not found.');
        }
    }


    public function loadDashboardObjectsChart($key){
        $result = json_decode($this->getDashboardObjectsJson($key));
        if($result!=null){
            if($key=='PRE_HALNAGAT'){
                return view('login-dashboard', compact('result'));
            }elseif($key=='REG_HALNAGAT'){
                return view('login-dashboard', compact('result'));
            }
        }else{
            return 'Data not found.';
        }
    }

    public function mobilePilgrimSearch($tracking_no){
        Session::put('active_session_name', HajjSessions::where('state','active')->pluck('caption'));
        $key = $tracking_no;

        $list = null; // $userModel->loginChart();
        $noticeData = WebController::getDashboardObjectsJson('NOTICE_PUBLIC');

        $notice = [];
        if($noticeData) {
            $noticeDecodedData = json_decode($noticeData);
            $notice = $noticeDecodedData->json;
        }

        /**
         * Some condition and validation about the Tracking no.
         */
        $length = strlen($key);
        $prefix = substr(strtoupper($key),0,1);
        if(is_numeric($key)){
            if($length==13 || $length==17){
                $error_msg = 'search with NID is not available! Please see the bellow text:';
            } else {
                $error_msg = 'search with Serial No is not available! Please see the bellow text:';
            }
            return view('login', compact('list', 'notice', 'error_msg','district','police_station'));
        }else if($length >13 || $length<5){
            $error_msg = 'Pilgrim Tracking No is not valid! Please see the bellow text:';
            return view('login', compact('list', 'notice', 'error_msg','district','police_station'));
        }else if(!($prefix =='N' || $prefix =='M' || $prefix =='H') || hexdec(substr($key,1))<=0) {
            $error_msg = 'Invalid Pilgrim Tracking No!  Please see the bellow text:';
            return view('login', compact('list', 'notice', 'error_msg','district','police_station'));
        }

        /**
         * Have to search the Tracking no in HMIS
         */
        $isHmisPilgrim = true;
        $pilgrimInfo = DB::table(env('HMIS_DB').'.hmis_pilgrims')
            ->leftJoin('users', 'users.id', '=', 'hmis_pilgrims.hmis_created_by')
            ->leftJoin('sb_status as sb', 'hmis_pilgrims.sb_status_id', '=', 'sb.id')
            ->leftJoin('sb_csv_details as sbd', 'hmis_pilgrims.tracking_no', '=', 'sbd.tracking_no')
            ->leftJoin('maharam_relationship as mr','mr.id','=','hmis_pilgrims.maharam_relation')
            ->where('hmis_pilgrims.tracking_no', $key)
            ->where('hmis_pilgrims.is_batch_archived', 0)
            ->first(
                ['users.user_full_name',
                    'users.user_email',
                    'users.user_phone',
                    'hmis_pilgrims.*',
                    'sb.status_en','sb.publish as sb_publish','sbd.updated_at as sb_updated_at',
                    'mr.name as maraharam_relation'
                ]);
        $monazzemInfo='';
        $guideInfo='';
        $tripInfos='';
        $moallem='';

        if(!$pilgrimInfo) {
            /**
             * If not found the pilgrim in HMIS then search in PRP
             */
            $pilgrimOtherInfo = array();
            $isHmisPilgrim = false;
            $pilgrimInfo = Web::leftJoin('group_payment', 'group_payment.id', '=', 'pilgrims.group_payment_id')
                ->leftJoin('users', 'users.id', '=', 'pilgrims.created_by')
                ->leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.payment_status')
                ->leftJoin('pilgrim_listing', 'pilgrims.pilgrim_listing_id', '=', 'pilgrim_listing.id')
                ->leftJoin('agency', 'pilgrims.reg_agency_id', '=', 'agency.id')
                ->leftJoin('sb_status as sb', 'pilgrims.sb_status_id', '=', 'sb.id')
                ->leftJoin('sb_csv_details as sbd', 'pilgrims.tracking_no', '=', 'sbd.tracking_no')
                ->leftJoin('maharam_relationship as mr', 'mr.id', '=', 'pilgrims.maharam_relation')
                ->where('pilgrims.tracking_no', $key)
                ->where('pilgrims.is_archived', 0)
                ->first(
                    ['users.user_full_name',
                        'users.user_email',
                        'users.user_phone',
                        'pilgrims.*',
                        'group_payment.tracking_no as voucher',
                        'group_payment.id as voucher_id',
                        'payment_status.status_name as payment_status_name',
                        'pilgrim_listing.is_registrable as eligible',
                        'pilgrim_listing.registration_end',
                        'agency.name as agency_name',
                        'sb.status_en', 'sb.publish as sb_publish','sbd.updated_at as sb_updated_at',
                        'mr.name as maraharam_relation', 'pilgrims.gender as relation_gender'
                    ]);

        }
        else{
            $pilgrimOtherInfo=DB::table(HMIS_DB . '.hmis_pilgrims')
                ->leftJoin(HMIS_DB . '.hmis_pilgrims as guide', function($join)
                {
                    $join->on('hmis_pilgrims.guide_id', '=', 'guide.id');
                    $join->on('hmis_pilgrims.guide_id', '!=', 'hmis_pilgrims.id');
                })
                ->leftJoin(HMIS_DB . '.hmis_pilgrims as monazzem', function($join2)
                {
                    $join2->on('monazzem.hmis_agency_id', '=', 'hmis_pilgrims.hmis_agency_id');
                    $join2->on('monazzem.pilgrim_type_id', '=', DB::raw('(CASE WHEN hmis_pilgrims.is_govt = "Private" THEN 3 ELSE 5 END)'));
                })
                ->leftJoin(HMIS_DB . '.trip_master as hajj_tm', function($join3)
                {
                    $join3->on('hajj_tm.id', '=', 'hmis_pilgrims.bd_to_ksa_id');
                    $join3->where('hajj_tm.trip_type_id','=',1);
                })
                ->leftJoin(HMIS_DB . '.trip_master as return_tm', function($join3)
                {
                    $join3->on('return_tm.id', '=', 'hmis_pilgrims.ksa_to_bd_id');
                    $join3->where('return_tm.trip_type_id','=',4);
                })
                ->leftJoin(HMIS_DB . '.flights as hajj_flights', 'hajj_flights.id', '=', 'hajj_tm.flight_id')
                ->leftJoin(HMIS_DB . '.flights as return_flights', 'return_flights.id', '=', 'return_tm.flight_id')
                ->leftJoin(HMIS_DB . '.houses as hajjHouse', 'hajjHouse.id', '=', 'hajj_tm.house_id')
                ->leftJoin('muallem', 'muallem.id', '=', 'hajjHouse.muallem')
                ->where('hmis_pilgrims.id',$pilgrimInfo->id)
                ->where('hmis_pilgrims.is_batch_archived',0)
                ->first([
                    'hmis_pilgrims.id as pilgrim_id',
                    'monazzem.id as monazzem_id',
                    'monazzem.pid as monazzem_pid',
                    'monazzem.full_name_english as monazzem_name',
                    'monazzem.ksa_mobile_no as monazzem_mobile',
                    'guide.id as guide_id',
                    'guide.pid as guide_pid',
                    'guide.full_name_english as guide_name',
                    'guide.ksa_mobile_no as guide_mobile',
                    'hajj_tm.id as hajj_trip_id',
                    'hajj_tm.trip_no as hajj_trip_no',
                    'hajj_tm.trip_date as hajj_trip_date',
                    'hajj_tm.is_publish_flight',
                    'hajj_tm.is_publish_building',
                    'hajj_flights.flight_code as hajj_flight_no',
                    'return_tm.id as return_trip_id',
                    'return_tm.trip_no as return_trip_no',
                    'return_tm.trip_date as return_trip_date',
                    'return_flights.flight_code as return_flight_no',
                    DB::raw('CONCAT(" House No:",hajjHouse.house_no," - ",hajjHouse.house_name,", ",hajjHouse.area,", ",hajjHouse.city) as hajj_house_location'),
                    'muallem.id as muallem_id',
                    'muallem.mua_name as muallem_name',
                    'muallem.mua_no as muallem_no',
                    'muallem.mua_phone as muallem_mobile'
                ]);
            $image_data=DB::table(HMIS_DB . '.hmis_pilgrim_img')
                ->whereIn('pilgrim_id',[$pilgrimOtherInfo->guide_id,$pilgrimOtherInfo->monazzem_id])
                ->groupBy('pilgrim_id')
                ->get();
            $images = [];
            foreach($image_data as $data){
                $images[$data->pilgrim_id] = $data->details;
            }

            $govtAgencyInfo=Configuration::where('caption','GOVT_PILGRIM_AGENCY')->pluck('details');
//            dd($govtAgencyInfo);

//            dd($images);


        }

        $is_transferred = '';
        $profile_pic = '';
        if ($pilgrimInfo) {

            /**
             * Profile picture have to take from HMIS when pilgrims are selected from HMIS
             * other wise take from PRP
             */
            $profile_pic = CommonFunction::getPicture('pilgrim', $pilgrimInfo->id, $isHmisPilgrim);


            $bank = [];
            $relatedPilgrims = [];
            $regAgencyInfo = [];
            if($isHmisPilgrim || $pilgrimInfo->reg_payment_status == 11 || $pilgrimInfo->reg_payment_status == 12) {

                /**
                 * Unit members and agency information for HMIS/PRP
                 */

                if($isHmisPilgrim){ // related pilgrims for hmis pilgrims

                    if($pilgrimInfo->reg_voucher_id>0) {
                        $relatedPilgrims = DB::table(env('HMIS_DB') . '.hmis_pilgrims')
                            ->where('reg_voucher_id', $pilgrimInfo->reg_voucher_id)
                            ->where('id', '!=', $pilgrimInfo->id)
                            ->orderBy('flag', 'desc')
                            ->orderBy('full_name_english')
                            ->get([
                                'full_name_english',
                                'police_station',
                                'district',
                                'id',
                                DB::raw('(`id` = ' . $pilgrimInfo->maharam_id . ') as flag')]);

                    }elseif($pilgrimInfo->pilgrim_type_id == 4 OR $pilgrimInfo->pilgrim_type_id == 6 ){
                        /**
                         * 4/6 for GUIDE pilgrim
                         */
                        $relatedPilgrims = DB::table(env('HMIS_DB') . '.hmis_pilgrims')
                            ->where('guide_id', '=', $pilgrimInfo->id)
                            ->where('id', '!=', $pilgrimInfo->id)
                            ->orderBy('full_name_english')
                            ->get([
                                'full_name_english',
                                'police_station',
                                'district',
                                'id',
                                DB::raw('0 as flag')]);
                    }
                    $regAgencyInfo = Agency::find($pilgrimInfo->hmis_agency_id);

                }else { //related pilgrims for registered pilgrims

                    $is_transferred = TransferPilgrimRecords::where('pilgrim_id',$pilgrimInfo->id)->count();
                    if ($pilgrimInfo->reg_voucher_id > 0) {
                        $relatedPilgrims = Pilgrim::where('reg_voucher_id', $pilgrimInfo->reg_voucher_id)
                            ->where('id', '!=', $pilgrimInfo->id)
                            ->where('pilgrims.is_archived',0)
                            ->orderBy('flag', 'desc')
                            ->orderBy('full_name_english')
                            ->get([
                                'pilgrims.full_name_english',
                                'pilgrims.police_station',
                                'pilgrims.district',
                                'pilgrims.id',
                                DB::raw('(`id` = ' . $pilgrimInfo->maharam_id . ') as flag')]);
                    }
                    $regAgencyInfo = Agency::find($pilgrimInfo->reg_agency_id);
                }

            }elseif($pilgrimInfo->payment_status==11 || $pilgrimInfo->payment_status == 12){
                /**
                 * Bank information for pre-registered pilgrims only
                 * Agency info for Pre-registered pilgrims only
                 */
                $agencyInfo = Agency::leftJoin('pilgrims', 'agency.id', '=', 'pilgrims.pre_reg_agency_id')
                    ->where('pilgrims.is_govt', 'Private')
                    ->where('pilgrims.tracking_no', $key)
                    ->where('pilgrims.is_archived', 0)
                    ->first(['agency.name as agency_name', 'agency.license_no']);

                $bank = Payment::leftJoin('bank','bank_id','=','bank.id')
                    ->leftJoin('bank_branches as bb', function($query){
                        $query->on('payment.branch_code','=','bb.code');
                        $query->on('payment.bank_id','=','bb.bank_id');
                    })
                    ->where('pilgrim_id',$pilgrimInfo->id)
                    ->first(['bank.name','bb.name as branch','bank.website','payment.received_at','payment.confirmed_at']);
            }else{
                $bank = '';
            }


            return view('mobile-login-search', compact('list', 'notice', 'pilgrimInfo', 'profile_pic', 'agencyInfo','bank','is_transferred','relatedPilgrims','regAgencyInfo','isHmisPilgrim','pilgrimOtherInfo','govtAgencyInfo','images'));
        } else {
            $error_msg = 'Pilgrim not found!';
            return view('login', compact('list', 'notice', 'error_msg','district','police_station'));
        }
    }

    public function getPicture(Request $request){
//        dd($request->all());
        $picture_type =  $request->get('picture_type');

        switch($picture_type){
            case 'house':
                $picture_id = Encryption::decodeId($request->get('picture_id'));
                $data = DB::select(DB::raw("SELECT details FROM ".env('HMIS_DB') . ".house_image where id in (".$picture_id.') limit 10'));
                if($data) {
                    echo '<div class="row">';
                    foreach ($data as $row){
                        echo '<div style="margin: 10px;" class=" text-center"><img src="'.$row->details.'" alt="image" width="100%"></div> ';
                    }
                    echo '</div>';
                }
                break;

            default:
                return $picture_type .' type not found!';
        }
    }


    public function pilgrimDeathCertificate($id)
    {
        $pilgrim_id = Encryption::decodeId($id);
        $pilgrim_img = DB::table(env('HMIS_DB').'.hmis_pilgrim_death_image')->where('pilgrim_id', $pilgrim_id);
        if ($pilgrim_img->count() > 0) {
            header('Content-Type:image/png');
            header( 'Content-Description: File Transfer' );
            header( 'Content-Disposition: attachment; filename=death-certificate-' . $pilgrim_id.'.jpg');
            echo  file_get_contents($pilgrim_img->pluck('details'));
        } else {
            echo  'Birth Certificate Not Found.';
        }
    }

    public function getTrainingPublicSchedule(Request $request)
    {
        $training_id = Encryption::decodeId($request->get('training_id'));
        if(!$training_id)
        {
            return 'Invalid data!!!';
        }
        date_default_timezone_set('Asia/Dhaka');
        $date = date('Y-m-d H:i:s', time());
        $schedule_list = TrainingSchedule::where('training_id',$training_id)
            ->leftJoin('trainings','training_schedule.training_id','=','trainings.id')
            ->where('training_schedule.start_time', '>', $date)
            ->where('training_schedule.status','1')
            ->orderBy('training_schedule.start_time','asc')
            ->get(['training_schedule.id','training_schedule.trainer_name','training_schedule.location','training_schedule.start_time','training_schedule.end_time','trainings.title as training_title','trainings.public_user_types as public_user_types']);
        return view('Training::public-training.schedule', compact('schedule_list'));

    }

    public function applyForm(Request $request)
    {
        $schedule_id = Encryption::decodeId($request->get('schedule_id'));
        $training_info = TrainingSchedule::leftJoin('trainings','trainings.id','=','training_schedule.training_id')
                        ->where('training_schedule.id',$schedule_id)->first(['trainings.public_user_types','location','trainings.title as title', 'training_schedule.total_seats as total_seats', 'trainings.user_types as user_types', 'training_schedule.start_time as start_time','training_schedule.end_time as end_time']);
        $user_type = explode(",",$training_info->user_types);
        $total_participants = TrainingParticipants::where('training_schedule_id',$schedule_id)->whereIn('status',[1,2,3,4])->count();
        $scheduleData = TrainingSchedule::where('id',$schedule_id)->first(['total_seats','start_time']);
        //		get the current time and date


        $info['total_applied'] = TrainingParticipants::where('training_schedule_id',$schedule_id)->whereIn('status',[1,2,3,4])->count();
        $info['total_verified'] = TrainingParticipants::where('training_schedule_id',$schedule_id)->whereIn('status',[2,3,4])->count();
        $districts = AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm', 'area_nm')->all();
        $bank = Bank::orderBy('id', 'desc')->lists('name', 'name')->all();




        date_default_timezone_set('Asia/Dhaka');
        $current_time = date('Y-m-d h:i:s', time());
        if(!$schedule_id)
        {
            return 'Invalid data!!!';
        }
        else if($total_participants >= $scheduleData['total_seats'])
        {
            return "<span class='text-danger'>Sorry, All seat has been booked!!!</span>";
        }
        else if(strtotime($current_time) >= strtotime($scheduleData['start_time']))
        {
            return "<span class='text-danger'>Sorry, Booking time already over!!!</span>";
        }

        return view('Training::public-training.apply',compact('schedule_id','training_info','user_type','info', 'districts', 'bank'));
    }

    public function applyPublicTraining(Request $request)
    {
        $schedule_id = Encryption::decodeId($request->get('schedule_id'));
        $training_info = TrainingSchedule::leftJoin('trainings','trainings.id','=','training_schedule.training_id')
            ->where('training_schedule.id',$schedule_id)->first(['trainings.user_types as user_types','training_schedule.total_seats']);
        $user_type = explode(",",$training_info->user_types);
        $rules = [
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|min:11|max:14',
            'district' => 'required',
            'trainee_nid' => 'digits_between:10,17|required|numeric',
            'dob' => 'required',
            'g-recaptcha-response' => 'required'
        ];
        if (array_intersect($user_type, CommonFunction::bankUser())) {
            $rules['bank'] = 'required';
        }

        $agency_name = '';
        if (array_intersect($user_type, CommonFunction::agencyUser()))
        {
            $agency_name = Agency::where('license_no','=',$request->get('agency_license'))->where('is_active',1)->pluck('name');
            if ($agency_name == null){
                return response()->json(['responseCode' => 4, 'msg' =>'Agency licence that you inserted is not valid or agency is inactive!!!']);
            }
            $rules['agency_license'] = 'required|numeric|digits:4';
        }


        $validator = Validator::make($request->all(),$rules);
        $total_participants = TrainingParticipants::where('training_schedule_id',$schedule_id)->whereIn('status',[1,2,3,4])->count();
        $current_training_id = TrainingSchedule::where('id', $schedule_id)->pluck('training_id');
    

        $trainee_exist = TrainingParticipants::leftJoin('training_schedule','training_participants.training_schedule_id','=','training_schedule.id')
                        ->where('training_schedule.training_id',$current_training_id)
                        ->where('training_participants.email',$request->get('email'))
                        ->whereIn('training_participants.status',['1,2,3,4'])
                        ->count();


        if($total_participants >= $training_info->total_seats)
        {
            return response()->json(['responseCode' => 5, 'msg' =>'Sorry, All seat has been booked!!!']);
        }
        else if($validator->fails()) {
            return response()->json(['responseCode' => 2, 'msg' =>'Please insert all information carefully.']);
        }
        else if ($trainee_exist > 0) {
            return response()->json(['responseCode' => 3, 'msg' => 'You have already applied to this training.']);
        }

        try{
            TrainingParticipants::create(
                array(
                    'training_schedule_id' => $schedule_id,
                    'name' => $request->get('name'),
                    'email' => $request->get('email'),
                    'mobile' => $request->get('phone'),
                    'district' => $request->get('district'),
                    'trainee_nid' => $request->get('trainee_nid'),
                    'bank' => $request->get('bank'),
                    'agency_license' => $request->get('agency_license'),
                    'agency_name' => $agency_name,
                    'dob' => date('Y-m-d',strtotime($request->get('dob'))),
                ));
            $data = ['responseCode' => 1, 'msg' => '<span class="text-success"><b>Thank You. You are successfully registered in this Training.<b></span>'];

        }
        catch (Exception $e) {
            $data = ['responseCode' => 0, 'msg' => '<span class="text-success"><b>Something was wrong. Please try again.<span class="text-success"><b>'];
        }
        return response()->json($data);
    }

    public function _docs($pdfType,$tracking_no)
    {
        switch ($pdfType)
        {
            case 'prp.tr.cert.u':
            case 'prp.tr.cert.t':
            case 'prp.tr.cert.l':
            case 'prp.tr.cert.i.u':
            case 'prp.tr.cert.i.t':
            case 'prp.tr.cert.i.l':

                $downloadLink = $this->downloadTrainingCertificate($pdfType,$tracking_no);
                if ($downloadLink!= '')
                {
                    /*
                    header("Content-type: application/pdf");
                    header("Content-Disposition: inline; filename=filename.pdf");
                    @readfile($downloadLink);
                    */
                    //return redirect($downloadLink);

                    //$downloadLink = str_replace('http:','',$downloadLink);
                    return view('Training::view-certificate', compact('downloadLink'));
                }
                else
                {
                    dd("No result found!");
                }
                break;
            case 'pv':
                //code to be executed if n=label2;
                break;
            case 'pc':
                //code to be executed if n=label3;
                break;
            case 'rv':
                //code to be executed if n=label3;
                break;
            case 'rc':
                //code to be executed if n=label3;
                break;
            default:
                $reg_key = "";
        }
    }

    private function downloadTrainingCertificate($pdfType,$tracking_no)
    {
        $reg_key = 'p1816-t18-c518t-9693a205';

        $data = array();
        $data['data'] = array(
            'reg_key'=>$reg_key,       // Authentication key
            'pdf_type'=>$pdfType,         // letter type
            'doc_id'=>$tracking_no,          //doc_id
        );
        $data1 = json_encode($data);

        $baseUrle = env('PDF_API_BASE_URL');

        //$url = "https://pdfservice.pilgrimdb.org:8092/api/get-download-path?requestData=$data1";
        $url = "{$baseUrle}api/get-download-path?requestData=$data1";

        $ch = curl_init();
        curl_setopt ($ch, CURLOPT_URL, $url);
        curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 150);
        curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            echo curl_error($ch);
            echo "\n<br />";
            $response = '';
        } else {
            curl_close($ch);
        }

        if (!is_string($response) || !strlen($response)) {
            echo "Failed to get contents.";
            $response = '';
        }
        $dataResponse = json_decode($response);
        if (!empty($dataResponse->response) && $dataResponse->status == 200){

            $downloadLink = $dataResponse->response->download_link;

        }
        else{
            $downloadLink = '';
        }
        return $downloadLink;
    }

    /*     * *******************End of Controller Class********************* */
}