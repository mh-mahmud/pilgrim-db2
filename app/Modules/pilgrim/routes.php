<?php

Route::group(array('module' => 'Pilgrim', 'middleware' => ['auth','XssProtection'], 'namespace' => 'App\Modules\Pilgrim\Controllers'), function() {


    Route::get('pilgrim/view-nid-source/{nid}/{birthdate}', "PilgrimController@getNidSource");
    Route::get('registration/application/view-nid-source/{nid}/{birthdate}','PilgrimController@getNidSource');

    Route::get('pilgrim/view/{id}/{url1}/{url2}', "PilgrimController@view");
    Route::get('pilgrim/view/{id}/{any}', "PilgrimController@view");
    Route::get('pilgrim/view/{id}', "PilgrimController@view");

    Route::get('pilgrim/check-leadership', "PilgrimController@checkLeadership");
    Route::get('pilgrim/get-dependent-pilgrim', 'PilgrimController@getDependableList');



});


Route::group(array('module' => 'Pilgrim', 'middleware' => ['auth', 'checkAdmin','XssProtection'], 'namespace' => 'App\Modules\Pilgrim\Controllers'), function() {

    Route::post('pilgrim/verify-nid', 'PilgrimController@verifyNid');
    Route::get('pilgrim/create-pilgrim', 'PilgrimController@createPilgrim');
    Route::post('pilgrim/ajax/{param}', 'PilgrimController@ajaxRequest');


    /*
     * datatable
     */
    Route::post('pilgrim/get-row-details-data', "PilgrimController@getRowDetailsData");
    Route::get('pilgrim/get-row-details-data', "PilgrimController@getRowDetailsData");
    Route::get('pilgrim/search', 'PilgrimController@searchPilgrim');
    Route::post('/pilgrim/get-police-station', "PilgrimController@getPoliceStationData");
    /*
     * By Tonoy Bhai
     */
    Route::get('pilgrim/pilgrim-form/{object}', "PilgrimController@pilgrimForm");
    Route::post('pilgrim/pilgrim-store', 'PilgrimController@pilgrimStore');
    Route::patch('pilgrim/pilgrim-reg-dob', 'PilgrimController@pilgrimRegDOB');
    Route::get('pilgrim/edit/{id}', 'PilgrimController@pilgrimEdit');
    Route::patch('pilgrim/update/{id}', 'PilgrimController@pilgrimUpdate');
    Route::post('pilgrim/update-paid/{id}', 'PilgrimController@pilgrimUpdateForPaid');

    Route::get('pilgrim/pilgrim-form-view', "PilgrimController@pilgrimFormView");
    Route::get('insert-nid', "PilgrimController@insertNid");

    Route::get('pilgrim/get-nid-data/{object}', "PilgrimController@getNidData");

    Route::get('pilgrim/view-nid', "PilgrimController@viewNid");
    Route::get('pilgrim/print-pilgrim/{id}', "PilgrimController@printPilgrim");
    Route::get('pilgrim/nid-list/', 'PilgrimController@nidList');
    Route::post('pilgrim/get-row-details-nid-data/', 'PilgrimController@getRowDetailsNidData');
    /*
     * Direct Api calling
     */
    Route::get('pilgrim/api-fetch/{object}', "PilgrimController@directApi");
// Check passport no
    Route::get('pilgrim/check-passport_no', "PilgrimController@checkPassportNo");
    Route::get('pilgrim/remove-pilgrim/{id}', "PilgrimController@removePilgrim");
    //end
    Route::resource('pilgrim', 'PilgrimController');
});


