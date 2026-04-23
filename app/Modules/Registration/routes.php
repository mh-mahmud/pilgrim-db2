<?php
Route::group(array('module' => 'Registration', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\Registration\Controllers'), function() {
    Route::get('registration/application','RegistrationController@index');
    Route::get('registration/application/create/{pilgrim_id}/{passport_no}','RegistrationController@create');
    Route::get('registration/application/ajax/{type}','RegistrationController@ajaxRequest');
//    Route::get('registration/application/view/{pilgrimID}','RegistrationController@view');
    Route::get('registration/application/create/{pilgrimID}','RegistrationController@create');
    Route::get('registration/application/edit/{pilgrimID}','RegistrationController@edit');
    Route::patch('registration/application/store-reg-data/{pilgrimID}/{tracking_no}','RegistrationController@storeRegData');
    Route::patch('registration/application/update-reg-data/{pilgrimID}','RegistrationController@updateRegData');
    Route::post('registration/application/get-eligible-pilgrim-list','RegistrationController@getEligiblePilgrimList');
    Route::get('registration/application/search','RegistrationController@searchPilgrim');
//    Route::resource('registration', 'RegistrationController');
});

Route::group(array('module' => 'Registration', 'middleware' => ['auth', 'XssProtection'], 'namespace' => 'App\Modules\Registration\Controllers'), function() {
    Route::get('registration/application/view/{pilgrimID}', 'RegistrationController@view');
});