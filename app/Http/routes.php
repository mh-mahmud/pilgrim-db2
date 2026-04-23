<?php
/* -------------Route for login-logout-------------- */


use Illuminate\Support\Facades\Mail;

get('hmis/login-request', 'LoginController@hmisLogin')->middleware('auth');

Route::get('/', 'LoginController@index');

//Route::get('/login', 'LoginController@index');
Route::get('/login', 'LoginController@index');

Route::post('/login/check', 'LoginController@check');
Route::get('/login/check', function(){
    return redirect('login');
});
Route::get('/logout', 'LoginController@logout');
Route::get('re-captcha', 'LoginController@reCaptcha');

Route::get('get-routes', 'LoginController@allClassRoute');

//Route::post('/get-police-station', "LoginController@getPoliceStationData");

//---------------end login-logout route-------------

/*
 * For language changes
 */
Route::get('language/{lan}', function ($lang) {
    App::setLocale($lang);
    Session::put('lang', $lang);
    \App\Modules\Users\Models\UsersModel::setLanguage($lang);
    return redirect()->back();
});

Route::get('load-test/', 'LoadTestController@loadTest');
Route::get('load-test/{param}', 'LoadTestController@loadTest');

Route::get('load-test/{param1}/{param2}/{loop}/{break_point}/{delay}', 'LoadTestController@loadTest');

Route::get('change-text', 'LoadTestController@changeText');
Route::post('change-text', 'LoadTestController@changeText');
Route::patch('change-text', 'LoadTestController@changeText');
Route::put('change-text', 'LoadTestController@changeText');

Route::get('view-details/{db_obj_caption}', 'LoginController@viewDetails');
Route::get('mail/unsubscribe/{email}',function ($email) {

  echo "Your email: $email has been unsubscribed.";

});

//Route::get('file-transfer/move-to-path/{type}/{start_with}/{limit}', 'FileTransferController@moveToPath');

/*

Route::get('mail/queue',function () {
    $email = 'anowar.cst@gmail.com';
    $body_msg = "Test Queue: আপনার অ্যাকাউন্টটি সফলভাবে সক্রিয় করা হয়েছে। <br/><br/>ধন্যবাদ। <br/>হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ ";
    $body_msg = "Test Queue: আপনার অ্যাকাউন্টটি সফলভাবে সক্রিয় করা হয়েছে। <br/><br/>ধন্যবাদ। <br/>হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম কর্তৃপক্ষ ";
    $data = array(
        'header' => 'Pilgrim-DB Account Verification',
        'param' => $body_msg
    );
    Mail::queue('users::message', $data, function ($message) use ($email) {
        $message->to($email)
            ->subject('হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমের অ্যাকাউন্ট সক্রিয়করণ');
    });

    return 'email will be sent in 5 seconds.';
});
*/
