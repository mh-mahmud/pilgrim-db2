<?php namespace App\Modules\Udc\Controllers;

use App\Http\Controllers\LoginController;
use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Libraries\Encryption;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Settings\Models\HajjSessions;
use App\Modules\Udc\Models\UiscResponse;
use App\Modules\Settings\Models\Uisc;
use App\Modules\Users\Models\UsersModel;
use App\Modules\Users\Models\UserTypes;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UdcController extends Controller {


	public function index($auth_token, Client $client,Request $request)
	{
		try {
            $loginObj = new \App\Http\Controllers\LoginController();
            // API base url
            $api_base_url = 'http://dcms.e-service.gov.bd';

            // API login authentication with auth token
            $api_login_url = $api_base_url . '/api/api/login/' . $auth_token;
            Session::put('caption_name', '');

            $res = $client->request('GET', $api_login_url);
            $response = json_decode($res->getBody());

            // send udc response data
            $udc_response_data = array(
                'caption' => $response->data->email,
                'responses' => $res->getBody()
            );
            $this->sendUdcResponseData($udc_response_data);

            // when response is one
            if ($response->status == 1) {
                $UDC_PASS = Configuration::where("caption", "UDC_PASS")->pluck('value');
                $token_no = hash('SHA256', "-" . $response->data->email . "-");
                $encrypted_token = Encryption::encodeId($token_no);

                // District and Thana checked in our area_table to verify user district or thana.


                // If thana or district not detected s/he will redirected to help desk

                // check user exist or not
                // get district id
//            $district = AreaInfo::where('area_nm_ban',$response->data->zilla)->first();
//            if($district){
//                $district_id = $district->area_id;
//            }else{
//                $district_id = null;
//            }
//            // get thana id
//            $thana = AreaInfo::where('area_nm_ban',$response->data->upazila)->first();
//            if($thana){
//                $thana_id = $thana->area_id;
//            }else{
//                $thana_id = null;
//            }
//            //
//            if($district_id==null || $thana_id==null){
//                return redirect('users/helpdesk-contact');
//            }

                if (isset($response->data->dob) && $response->data->dob != null) {
                    list($day, $month, $year) = explode('-', $response->data->dob);
                    $birth_date = $year . '-' . $month . '-' . $day;
                } else {
                    $birth_date = '';
                }

                $uisc_data = array(
                    'name' => $response->data->name_bn,
                    'location' => $response->data->upazila . ', ' . $response->data->zilla,
                    'phone' => $response->data->mobile,
                    'udc_name' => $response->data->udc_name,
                    'union' => $response->data->unionname,
                    'present_address' => $response->data->present_address,
                    'email' => $response->data->email
                );
                $user_data = array(
                    'user_full_name' => $response->data->name_bn,
                    'user_phone' => $response->data->phone,
                    'user_email' => $response->data->email,
                    'user_hash' => $encrypted_token,
                    'user_type' => '10x414',
                    'password' => Hash::make($UDC_PASS),
                    'user_gender' => ucfirst($response->data->gender),
                    'user_social_type' => '',
                    'user_nid' => $response->data->national_id_no,
                    'user_DOB' => $birth_date,
                    'is_approved' => 1,
                    'user_agreement' => 0,
                    'first_login' => 0,
                    'user_verification' => 'yes'
                );
                // count from uisc table
                $count_uisc = Uisc::where(['email' => $response->data->email])->count();
                if ($count_uisc == 0) {
                    $uisc_user = Uisc::create($uisc_data);
                    $user_data['user_sub_type'] = $uisc_user->id;
                    $user_data['user_status'] = 'active';
                    $user_data['code'] = "UDC_" . $uisc_user->id;
                    UsersModel::create($user_data);
                } else {
                    Uisc::where(['email' => $response->data->email])->update($uisc_data);
                    UsersModel::where(['user_email' => $response->data->email])->update($user_data);
                }


                if (Auth::attempt([
                    'user_email' => $response->data->email,
                    'password' => $UDC_PASS,
                ])
                ) {
                    if (Auth::user()->user_status != "active") {
                        Auth::logout();
                        echo '<script>alert("Your UDC is not-active. Please contact with System Admin."); window.location.replace("http://dcms.e-service.gov.bd/home");</script>';
                        die('Your UDC is not-active.');
                    }

                    $userTypeInfo = UserTypes::where('id', Auth::user()->user_type)->first();
                    if ($userTypeInfo->status != "active") {
                        Auth::logout();
                        echo '<script>alert("UDC entry is restricted. Please try again letter."); window.location.replace("http://dcms.e-service.gov.bd/home");</script>';
                        die('UDC entry is restricted.');
                    }
                    LoginController::killUserSession(Auth::user()->id);
                    UsersModel::where('id', Auth::user()->id)->update(['login_token' => Encryption::encode(Session::getId())]);
                    Session::put('udc_token', $response->data->token);
                    $loginObj->entryAccessLog();


                    if (!$loginObj->_checkSecurityProfile($request, $_SERVER['REMOTE_ADDR'])) {
                        Auth::logout();
                        echo '<script>alert("Security Profile not matched"); window.location.replace("http://dcms.e-service.gov.bd/home");</script>';
                        die('Security Profile not matched');
                    }
                    //            for user report module
                    Session::put('management_type', 'Government');
                    Session::put('sess_user_id', Auth::user()->id);
                    Session::put('sess_user_type', Auth::user()->user_type);
                    Session::put('sess_user_sub_type', Auth::user()->user_sub_type);
                    Session::put('sess_code', Auth::user()->code);
                    Session::put('sess_district', Auth::user()->district);
                    Session::put('sess_thana', Auth::user()->thana);
                    Session::put('active_session', HajjSessions::where('state','active')->pluck('id'));
                    Session::put('active_session_name', HajjSessions::where('state','active')->pluck('caption'));

                    return redirect()
                        ->intended('/dashboard')
                        ->with('success', ' Logged in successfully');
                } else {
                    Auth::logout();
                    // invalid credentials
                    echo 'no';
                }
            } else {
                Auth::logout();
                echo '<script>alert("Login information invalid! code UC102"); window.location.replace("http://dcms.e-service.gov.bd/home");</script>';
                die('Login information invalid! code UC102');
            }
        }catch (\Exception $e) {
            Auth::logout();
            echo '<script>alert("Login information invalid or something went wrong! code UC101"); window.location.replace("http://dcms.e-service.gov.bd/home");</script>';
            die('Login information invalid or something went wrong! code UC101');
        }
	}


	public function sendUdcResponseData($udc_response_data)
	{
        // insert uisc data
        UiscResponse::create($udc_response_data);
	}




}
