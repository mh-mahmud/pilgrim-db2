<?php

Route::group(array('module' => 'Sb', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\Sb\Controllers'), function() {

    /*
     * * datatable
     * */
    Route::get('sb/get-pilgrim-list/{param}', "SbController@getPilgrimList");
    Route::post('sb/get-pilgrim-list/{param}', "SbController@getPilgrimList");
    Route::post('sb/ajax/{type}', 'SbController@ajax');

    Route::get('sb/get-pilgrim-ModalList/{param}', "SbController@getPilgrimModalList");
    Route::post('sb/get-pilgrim-ModalList/{param}', "SbController@getPilgrimModalList");

    Route::get('sb/create/{id}', 'SbController@create');

    Route::get('sb/search', 'SbController@searchPilgrim');


    Route::post('sb/search-pilgrim', 'SbController@searchPilgrim');
    Route::post('sb/submit-sb-report', 'SbController@submitSbReport'); //for store the fees
    Route::post('sb/search-report-by-ref-no', 'SbController@searchReportByRefNo');
    Route::post('sb/send-publish-sb-report', 'SbController@sendPublishSbReport');
    Route::get('sb/send-publish-single-report/{pilgrim_id}', 'SbController@sendPublishSingleReport');


    Route::get('sb/newAssign', 'SbController@newAssign');
    Route::get('sb/switchAssigned/{pilgrim_id}', 'SbController@switchAssigned');
    Route::get('sb/test', 'SbController@getListNew');

    Route::get('sb/import-verification', 'SbController@importVerifications');
    Route::post('sb/upload-csv-file', 'SbController@uploadCsvFile');
    Route::get('sb/upload-verification/{path}', 'SbController@uploadVerifications');
    Route::get('sb/verification-view/{id}', 'SbController@sbVerificationView');
    Route::post('sb/approveVerification/{id}', 'SbController@approveVerification');
    Route::post('sb/downloadSbCsv/{id}', 'SbController@downloadSbCsv');
    Route::post('sb/save-verification-data', 'SbController@saveVerifications');
    Route::get('/sb/get-sb-user-by-district-id', 'SbController@get_sb_user_by_district_id');

    Route::get('sb/csv-list', 'SbController@csvList');
    Route::get('sb/csv-list/get-csv-list-data', 'SbController@getCsvListData');
    Route::post('sb/download-sb-data', 'SbController@countDownloadSbData');

    // Starts VR Download
    Route::get('sb/download-vr', 'SbController@downloadVerificationReport');
    Route::get('sb/download-sb-data/{status_id}/{season_id}/{loadfile}', 'SbController@downloadSbData');

    Route::resource('sb', 'SbController');
});
