<?php

namespace App\Http\Controllers;

use App;
use App\Libraries\ACL;
use App\Libraries\Encryption;
use App\Libraries\CommonFunction;
use App\Modules\Dashboard\Models\Dashboard;
use App\Modules\Settings\Models\Agency;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Settings\Models\HajjSessions;
use App\Modules\Settings\Models\SecurityProfile;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Users\Models\Bank;
use App\Modules\Users\Models\UsersModel;
use App\Modules\Users\Models\FailedLogin;
use App\Modules\Users\Models\UserTypes;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Mews\Captcha\Facades\Captcha;
use App\Modules\Settings\Models\Security;
use GuzzleHttp;
use Mockery\CountValidator\Exception;

class LoginController extends Controller
{

    public function index()
    {

        Session::put('active_session_name', HajjSessions::where('state', 'active')->pluck('caption'));
        if (auth()->check()) {
            return redirect('dashboard');
        }
        $list = null;
        $noticeData = App\Modules\Web\Controllers\WebController::getDashboardObjectsJson('NOTICE_PUBLIC');
        $notice = [];
        if ($noticeData) {
            $noticeDecodedData = json_decode($noticeData);
            $notice = $noticeDecodedData->json;
        }

        $trainingData = DB::table('trainings')->where('user_types','like','%public%')
                        ->where('status','active')
                        ->orderBy('created_at','desc')
                        ->get();
        if (!Session::has("DB_MODE")) {
            $dbMode = Configuration::where('caption', 'DATABASE_MODE')->first();
            Session::put("DB_MODE", $dbMode->value);
        }

        $district = AreaInfo::where('area_type', 2)->orderBy('area_nm_ban', 'asc')->lists('area_nm_ban', 'area_id')->all();
        $police_station = AreaInfo::where('area_type', 3)->orderBy('area_nm_ban', 'asc')->lists('area_nm_ban', 'area_id')->all();

        return view('login', compact('list', 'notice', 'district', 'eng_district', 'police_station', 'trainingData'));
    }

//    public function getPoliceStationData(Request $request)
//    {
//        $id = $request->get('id');
//        $list = AreaInfo::where('pare_id' . '', $id)->get(['aarea_id', 'area_nm_ban']);
//        $data = ['responseCode' => 1, 'data' => $list];
//        if ($id) {
//            return response()->json($data);
//        } else {
//            return '';
//        }
//    }

    public function check(Request $request, UsersModel $usersModel, $rqstlth = 0)
    {
        try {
            $rules = [
                'email' => 'required|email',
                'password' => 'required|max:30',
            ];
            if (Session::get('hit') >= 3) {
                $rules = ['captcha' => 'required|captcha'];
            }
            $messages = [
                'captcha' => 'Invalid :attribute code'
            ];
            $this->validate($request, $rules, $messages);

            if (!$this->_checkAttack($request)) {
                return redirect()->back()->withInput();
            }
            if (Auth::attempt([
                'user_email' => $request->get('email'),
                'password' => $request->get('password')
            ])
            ) {
                $this->killUserSession(Auth::user()->id);
                UsersModel::where('id', Auth::user()->id)->update(['login_token' => Encryption::encode(Session::getId())]);

                if (Auth::user()->is_approved == 1 && Auth::user()->user_status != 'active') {
                    Auth::logout();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'The user is not active, please contact with system admin.');
                }

                if (!$this->_checkSecurityProfile($request)) {
                    Auth::logout();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Security profile does not support login from this network or time [SP2001]');
                }


                $loginAccess = $this->_protectLogin(Auth::user()->user_type); //login protected for UDC
                if ($loginAccess == false) {
                    //UDC can't login into system
                    return redirect('/login');
                }

                $userTypeRootStatus = $this->_checkUserTypeRootActivation(Auth::user()->user_type, Auth::user()->user_sub_type);
                if ($userTypeRootStatus == false) {
                    return redirect('/login');
                }

                $appStatus = $this->_checkAppMode(Auth::user()->user_type); //check app code like 80/90 for production server
                if ($appStatus == false) {
                    return redirect('/login');
                }

                ACL::db_reconnect();
                $this->entryAccessLog();
                $this->_setCaption($usersModel);
                if ($this->_setSession() == false) {
                    Auth::logout();
                    return redirect('/login');
                }

                if (Auth::user()->first_login == 0 || Auth::user()->is_approved != 1) {
                    if (Auth::user()->first_login == 0) {
                        UsersModel::where('id', Auth::user()->id)->update(['first_login' => 1]);
                    }
                    return redirect()
                        ->intended('/users/profileinfo')
                        ->with('success', trans('messages.welcome'));
                } else {
                    $user_type = UserTypes::where('id', Auth::user()->user_type)->first();
                    if (($user_type->auth_token_type == 'mandatory') || ($user_type->auth_token_type == 'optional' && Auth::user()->auth_token_allow == 1)) {
                        UsersModel::where('id', Auth::user()->id)->update(['auth_token' => 'will get a code soon']);
                        return redirect()
                            ->intended('/users/two-step')
                            ->with('success', 'Logged in successfully, Please verify the 2nd steps.');
                    } else {
                        if($user_type->access_code == 'HMIS') {
//                            Auth::logout();
                            return redirect('/hmis/login-request');
                        }


                        return redirect()
                            ->intended('/dashboard')
                            ->with('success', 'Logged in successfully, Welcome to Pilgrims Pre-registration platform');
                    }
                }
            }
            if (Session::has('hit')) {
                Session::put('hit', Session::get('hit') + 1);
            } else {
                Session::put('hit', 1);
            }
            $this->_failedLogin($request);
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Invalid email or password');
        } catch (\Exception $e) {
            Auth::logout();
            return redirect('/login');
        }
    }

    private function _setSession()
    {
        try {
            if (Auth::user()->is_approved == 1 && Auth::user()->user_status == 'active') {
                Session::put('lang', Auth::user()->user_language);
                App::setLocale(Session::get('lang'));
                Session::put('hit', 0);

                $user_type = Auth::user()->user_type;
                $user_type_explode = explode('x', $user_type);

                if ($user_type_explode[0] == 12) {
                    if (!(Auth::user()->user_sub_type) or Auth::user()->user_sub_type == 0) {
                        Session::flash('error', 'Agency no found!');
                        return false;
                    }
                    $management_type = Agency::where('id', Auth::user()->user_sub_type)->first(['is_govt'])->is_govt;
                    Session::put('management_type', $management_type);
                } else {
                    Session::put('management_type', 'Government');
                }

                if ($user_type_explode[0] == '1') {
                    Session::put('mysql_access', 'mysql-005');
                } elseif ($user_type_explode[0] == '7') {
                    Session::put('mysql_access', 'mysql-003');
                } else {
                    Session::put('mysql_access', 'mysql-main');
                }

                //            for user report module
                Session::put('sess_user_id', Auth::user()->id);
                Session::put('sess_user_type', Auth::user()->user_type);
                Session::put('sess_user_sub_type', Auth::user()->user_sub_type);
                Session::put('sess_code', Auth::user()->code);
                Session::put('sess_district', Auth::user()->district);
                Session::put('sess_thana', Auth::user()->thana);
                Session::put('active_session', HajjSessions::where('state', 'active')->pluck('id'));
                Session::put('active_session_name', HajjSessions::where('state', 'active')->pluck('caption'));
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Invalid session ID!');
            return false;
        }
        return true;
    }

    private function _setCaption($usersModel)
    {
        /*
         * for user caption (like: Bank name/agency name/udc name etc)
         */

        $caption_name = '';
        $userAdditionalInfo = $usersModel->getUserSpecialFields(Auth::user());
        if (count($userAdditionalInfo) >= 1 && $userAdditionalInfo[0]['value']) {
            $caption_name .= ' - ';
            if (Auth::user()->user_type == '7x711' || Auth::user()->user_type == '7x712' || Auth::user()->user_type == '7x713') {
                $caption_name .= UserTypes::where('id', Auth::user()->user_type)->pluck('type_name') . ', ';
            }

            $caption_name .= $userAdditionalInfo[0]['value']; //$userAdditionalInfo[0]['caption'] . ': ' .
            if (strlen($caption_name) > 45) {
                $caption_name = substr($caption_name, 0, 43) . '..';
            }
        } else {
            $caption_name .= ' - ' . Auth::user()->user_email;
        }
        Session::put('caption_name', $caption_name);
    }


    public function logout()
    {

        if (Auth::user()) {
            UsersModel::where('id', Auth::user()->id)->update(['login_token' => '']);
        }
        $this->entryAccessLogout();
        Session::getHandler()->destroy(Session::getId());
        Session::flush();
        Auth::logout();
        return redirect('/login');
    }

    /**
     * Entry access for Login
     * Insert login info in user_logs table
     */
    public function entryAccessLog()
    {
        // access_log table.
        $str_random = str_random(10);
        $insert_id = DB::table('user_logs')->insertGetId(
            array(
                'user_id' => Auth::user()->id,
                'login_dt' => date('Y-m-d H:i:s'),
                'ip_address' => \Request::getClientIp(),
                'access_log_id' => $str_random
            )
        );

        Session::put('access_log_id', $str_random);
    }

    /**
     * Entry access for Logout
     * update logout time in user_logs table
     */
    public function entryAccessLogout()
    {
        $access_log_id = Session::get('access_log_id');
        DB::table('user_logs')->where('access_log_id', $access_log_id)->update(['logout_dt' => date('Y-m-d H:i:s')]);
    }

    public function reCaptcha()
    {
        return Captcha::img();
    }


    private function _checkAppMode($userType)
    {
        $user_type = $userType;
        $typeArr = explode('x', $userType);
        $userType = $typeArr[0];
        $appMode = env('APP_MODE');
        Session::put('APP_MODE', $appMode);
        $dbMode = Configuration::where('caption', 'DATABASE_MODE')->first();
        Session::put("DB_MODE", $dbMode->value);
        if ($dbMode->value == 'PRODUCTION') {
            if ($appMode == '90') {
                /*
                 * SysAdmin, SB, Bank, IT help desk, and MoRA can login in PRPS/90
                 */
                if ($userType == '1' OR $userType == '7' OR $userType == '11' OR $userType == '2' OR $user_type == '3x305') {
                    return $this->_checkHTTP('PRODUCTION');
                }
            } else if ($appMode == '80') {
                /*
                 * SB, Bank can't login in PRP/80
                 */
                if ($userType == '7' OR $userType == '11') {
                    Auth::logout();
                    Session::flash('error', 'Permission Denied, you are not authorised to access this server!. For more information please contact with hajj call center. code :LC1001');
                    return false;
                } else {
                    return $this->_checkHTTP('PRODUCTION');
                }
            } else {
                Auth::logout();
                Session::flash('error', 'Invalid App Mode Settings ' . $appMode . '. For more information please contact with hajj call center. code :LC1002');
                return false;
            }
        } else {
            return true;
        }
        Auth::logout();
        Session::flash('error', 'Permission Denied! For more information please contact with hajj call center.code :LC1003');
        return false;
    }

    private function _checkHTTP($dbMode = false)
    {
        //return true;
        $ref = 'http';
        if (isset($_SERVER['REQUEST_SCHEME'])) {
            $ref = $_SERVER['REQUEST_SCHEME'];
        } elseif (isset($_SERVER['SERVER_REFERER'])) {
            $ref = $_SERVER['SERVER_REFERER'];
        } elseif (isset($_SERVER['HTTP_REFERER'])) {
            $ref = $_SERVER['HTTP_REFERER'];
        } else {
            Auth::logout();
            Session::flash('error', 'Invalid URL/Protocol ' . $ref . '? code: LC1004');
            return false;
        }
        $protocol = 'http';
        if (strlen($ref) > 4) $protocol = substr($ref, 0, 5) == 'https' ? 'https://' : 'http://';
        $httpType = Configuration::where('caption', 'HTTP_TYPE')->first();
        $httpType = $httpType->value;
        if ($dbMode == 'PRODUCTION') {
            if ($protocol == 'https://') {
                return true;
            } else {
                Auth::logout();
                Session::flash('error', 'Insecure connection/Protocol ' . $protocol . ', For more information please contact with hajj call center. Code code: LC1005');
                return false;
            }
        } else {
            if ($httpType) {
                if ($protocol == $httpType) {
                    return true;
                } else {
                    Auth::logout();
                    Session::flash('error', 'Insecure connection/Protocol ' . $protocol . ' instead of ' . $httpType . ', For more information please contact with hajj call center. Code LC106');
                    return false;
                }
            } else {
                return true;
            }
        }
    }

    private function _checkUserTypeRootActivation($userType = null, $userSubType = null)
    {
        $typeArr = explode('x', $userType);
        $userTypeId = $typeArr[0];
        // for checking user type status
        $userTypeInfo = UserTypes::where('id', $userType)->first();
        if ($userTypeInfo->status != "active") {
            Auth::logout();
            Session::flash('error', 'The user is not active, please contact with system admin');
            return false;
        }
        // for checking bank and agency status
        if ($userTypeId == '11') {
            if (!$userSubType > 0) {
                Auth::logout();
                Session::flash('error', 'Bank Id not set properly, please contact with system admin');
                return false;
            }
            $bankInfo = Bank::find($userSubType);
            if ($bankInfo->is_active == '0') {
                Auth::logout();
                Session::flash('error', 'The user is not active, please contact with system admin');
                return false;
            }
        } else if ($userTypeId == '12') {
            if (!$userSubType > 0) {
                Auth::logout();
                Session::flash('error', 'Agency not set yet, please contact with system admin');
                return false;
            }
            $agencyInfo = Agency::find($userSubType);
            if ($agencyInfo->is_active == '0') {
                Auth::logout();
                Session::flash('error', 'The user is not active, please contact with system admin');
                return false;
            }

            if (env('APP_MODE', 50) != 50) {
                $count = UsersModel::where(['user_type' => Auth::user()->user_type, 'user_sub_type' => Auth::user()->user_sub_type, 'user_status' => 'active'])->count();
                if ($count > CommonFunction::maxAgencyUser()) {
                    Auth::logout();
                    Session::flash('error', 'You have exceeded maximum no. of active users. Please contact call center (UC350)');
                    return false;
                }
            }
        }
        return true;
    }

    private function _failedLogin($request)
    {
        $ip_address = $request->ip();
        $user_email = $request->get('email');
        FailedLogin::create(['remote_address' => $ip_address, 'user_email' => $user_email]);
    }

    private function _checkAttack($request)
    {
        try {
            $ip_address = $request->ip();
            $user_email = $request->get('email');
            $count = FailedLogin::where('remote_address', "$ip_address")
                ->where('is_archived', 0)
                ->where('created_at', '>', DB::raw('DATE_ADD(now(),INTERVAL -20 MINUTE)'))
                ->count();
            if ($count > 20) {
                Session::flash('error', 'Invalid Login session. Please try after 10 to 20 minute [LC6091]');
                return false;
            } else {
                $count = FailedLogin::where('remote_address', "$ip_address")
                    ->where('is_archived', 0)
                    ->where('created_at', '>', DB::raw('DATE_ADD(now(),INTERVAL -60 MINUTE)'))
                    ->count();
                if ($count > 40) {
                    Session::flash('error', 'Invalid Login session. Please try after 30 to 60 minute [LC6092]');
                    return false;
                } else {
                    $count = FailedLogin::where('user_email', $user_email)
                        ->where('is_archived', 0)
                        ->where('created_at', '>', DB::raw('DATE_ADD(now(),INTERVAL -10 MINUTE)'))
                        ->count();
                    if ($count > 6) {
                        Session::flash('error', 'Invalid Login session. Please try after 5 to 10 minute 1002');
                        return false;
                    }
                }
            }

            /*
            // single query for support all query result

                             select count(last_twenty.id) as se_id, count(last_sixty.id) as thri_id
                from `failed_login_history`
                left join  failed_login_history as last_twenty on(last_twenty.id=failed_login_history.id and last_twenty.`created_at` > DATE_ADD(now(),INTERVAL -20 MINUTE))
                left join  failed_login_history as last_sixty on(last_sixty.id=failed_login_history.id and last_sixty.`created_at` > DATE_ADD(now(),INTERVAL -60 MINUTE))
                where failed_login_history.`remote_address` = '127.0.0.1'
                    and failed_login_history.`is_archived` = 0
                    and(last_sixty.id is not null OR last_twenty.id is not null);

             */

        } catch (\Exception $e) {
            Session::flash('error', 'Login session exception. Please try after 5 to 10 minute 1003');
            return false;
        }
        return true;
    }

    private function _protectLogin($type = false)
    {
        if ($type == '10x414') {// For UDC users
            Auth::logout();
            Session::flash('error', 'This url do not allow your access.');
            return false;
        } else {
            return true;
        }
    }

    private function _checkSubType($request)
    {
        $sub_type_id = Auth::user()->user_sub_type;
        $user_type = Auth::user()->user_type;
        $type = explode('x', $user_type);
        if ($type[0] == 11 || $type[0] == 7 || $type[0] == 12) {
            if ($sub_type_id > 0) {
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }

    public function _checkSecurityProfile($request, $ip_param = '')
    {
        $security_id = Auth::user()->security_profile_id;
        if ($security_id == 0 || $security_id == '') {
            $security_id = UserTypes::where('id', Auth::user()->user_type)->first()->security_profile_id;
        }
        if ($security_id) {
            $security = SecurityProfile::where(['id' => $security_id, 'active_status' => 'yes'])->first();
            if ($security) {
                if ($ip_param) {
                    $ip = $ip_param;
                } else {
                    $ip = $request->ip();
                }
                if ($ip == '127.0.0.1' || $ip == '::1') {
                    $ip = '0.0.0.0';
                }
                $net = '0.0.0.0';
                $nets = explode('.', $ip);
                $weekName = strtoupper(date('D'));
                if (count($nets) == 4) {
                    $net = $nets[0] . '.' . $nets[1] . '.' . $nets[2] . '.0';
                }
                if ($security->allowed_remote_ip == '' || $security->allowed_remote_ip == '0.0.0.0' || !(strpos($security->allowed_remote_ip, $net) === false) || !(strpos($security->allowed_remote_ip, $ip) === false)) {
                    if (strpos($security->week_off_days, $weekName) === false) {
                        if (time() >= strtotime($security->work_hour_start) && time() <= strtotime($security->work_hour_end)) {
                            return true;
                        }
                    }
                }
            }
        }
        return false;
    }

    public static function killUserSession($user_id)
    {
        $sessionID = UsersModel::where('id', $user_id)->pluck('login_token');
        if (!empty($sessionID)) {
            $sessionID = App\Libraries\Encryption::decode($sessionID);
            Session::getHandler()->destroy($sessionID);
        }
        UsersModel::where('id', $user_id)->update(['login_token' => '']);
    }


    public function viewDetails($db_obj_caption)
    {
       // $reportHelper = new ReportHelper();
        $dashDetails = Dashboard::where('db_obj_caption', $db_obj_caption)->first();
        if ($dashDetails) {
            $title = $dashDetails->db_obj_title;

            $data = [];
            $SQL = CommonFunction::ConvParaEx($dashDetails->db_obj_para1, $data);
            try {
                $recordSet = DB::select(DB::raw($SQL));
                return view('view-details', compact('recordSet', 'db_obj_caption', 'title'));
            } catch (QueryException $e) {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function hmisLogin()
    {
        try{
            $hmis_url = Configuration::where('caption','HMIS_PATH')->pluck('value');
            $can_login_hmis = UserTypes::where('id', Auth::user()->user_type)->pluck('hmis_login');



            if (!$can_login_hmis) {
                Session::flash('error', 'You are not permitted to login in HMIS');
                return redirect('dashboard');
            } else {
                if(Auth::user()->login_token==''){
                    Session::flash('error', 'Your login token expired, please login again.');
                    return redirect('dashboard');
                }else{
                    $requestWith = Encryption::encode(Auth::user()->id).'$$$'. Encryption::encode(Auth::user()->login_token.'~~'.time());
//                $requestWith = Encryption::encode(Auth::user()->id).'---'.Auth::user()->login_token;

                    $access_code = UserTypes::where('id', Auth::user()->user_type)->pluck('access_code');
                    if($access_code == 'HMIS'){
                        Auth::logout();
                    }
                    return redirect($hmis_url.'hmis/login-from-reg?data='.$requestWith);
                }
            }
        }catch (Exception $e){
            echo $e->getMessage();
        }
    }


    public function allClassRoute(){
        $controllers = [];

        foreach (Route::getRoutes()->getRoutes() as $route)
        {
            $action = $route->getAction();

            if (array_key_exists('controller', $action))
            {
                // You can also use explode('@', $action['controller']); here
                // to separate the class name from the method
                $controllers[] = $action['controller'];
            }
        }
        dd($controllers);
    }
    /* End of Controller Class */

}
