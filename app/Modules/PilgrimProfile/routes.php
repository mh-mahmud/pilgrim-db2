<?php

Route::group(array('module' => 'PilgrimProfile', 'middleware' => ['auth','checkAdmin','XssProtection'],  'namespace' => 'App\Modules\PilgrimProfile\Controllers'), function() {


    // Print
    Route::get('pilgrim-profile/print/{id}', "PilgrimProfileController@printPilgrimProfile");

    //operation
    Route::post('pilgrim-profile/save-death-pilgrim/{id}',"PilgrimProfileController@saveDeathPilgrim");
    Route::get('pilgrim-profile/approved-death-pilgrim/{id}',"PilgrimProfileController@approveDeathPilgrim");
    Route::get('pilgrim-profile/reject-death-pilgrim/{id}',"PilgrimProfileController@rejectDeathPilgrim");
    Route::post('pilgrim-profile/store-luggage-missing', "PilgrimProfileController@storeLuggageMissingInfo");
    Route::post('pilgrim-profile/luggage-found', "PilgrimProfileController@setLuggageFound");
    Route::post('pilgrim-profile/store-pilgrim-missing', "PilgrimProfileController@storePilgrimMissingInfo");
    Route::post('pilgrim-profile/pilgrim-found', "PilgrimProfileController@setPilgrimFound");
    Route::get('pilgrim-profile/get-house-picture/','PilgrimProfileController@getHousePicture1');
    //view


    Route::get('pilgrim-profile/view-nid-source/{nid}/{birthdate}', "PilgrimProfileController@getNidSource");
    Route::get('pilgrim-profile/view/{id}', "PilgrimProfileController@view");
    Route::get('pilgrim-profile/{id}', "PilgrimProfileController@view");
    Route::get('pilgrim-profile/{id}/{redirect_uri}', "PilgrimProfileController@view");
    Route::get('pilgrim-profile/{id}/{redirect_uri}/{redirect_param}', "PilgrimProfileController@view");

    //Route::post('death/save-death-pilgrim/{id}', "MissingController@saveDeathPilgrim");
    Route::post('pilgrim-profile/store-sms', "PilgrimProfileController@storeSms");


    /*     * ************************End of Route Groups************************* */
});
