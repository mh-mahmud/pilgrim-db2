<?php

Route::group(array('module' => 'TransferPilgrim', 'middleware' => ['auth', 'XssProtection','checkAdmin'], 'namespace' => 'App\Modules\TransferPilgrim\Controllers'), function() {


    /* Start of Pilgrim Transfer for Agency */
    Route::get('transfer', "TransferPilgrimController@transferList");
    Route::get('transfer/get-transfer-list/{flag}', "TransferPilgrimController@transferPilgrimList");
    Route::get('transfer/new-job', 'TransferPilgrimController@loadNewJob');

    Route::get('/transfer/validate-auto-complete-data/{agency}', 'TransferPilgrimController@validateAutoCompleteData');
    Route::get('/transfer/get-agency', 'TransferPilgrimController@getAgencylist');
    Route::post('transfer/create-job', 'TransferPilgrimController@saveNewJob');

    Route::get('transfer/edit-job/{transfer_id}', 'TransferPilgrimController@editJob');
    Route::post('transfer/update-job/', 'TransferPilgrimController@updateJob');

    Route::get('transfer/view-job-details/{job_id}', 'TransferPilgrimController@viewJobDetails');
    Route::get('transfer/add-pilgrim-to-job/{job_id}/{job_type}', 'TransferPilgrimController@loadAddPilgrim');
    Route::get('transfer/get-row-details-data/', 'TransferPilgrimController@getRowDetailsData');
    Route::get('transfer/ajax/add-pilgrim', 'TransferPilgrimController@getRowDetailsData');
    Route::post('transfer/ajax/{type}', 'TransferPilgrimController@ajax');

    Route::get('transfer/job/{param1}/{param2}', 'TransferPilgrimController@jobLockUnlock');
    Route::get('transfer/send-job/{job_id}', 'TransferPilgrimController@sendJob');
    Route::get('transfer/cancel-job/{job_id}', 'TransferPilgrimController@cancelJob');
    Route::patch('transfer/accept-decline-job/{job_id}', 'TransferPilgrimController@acceptDeclineJob');
    Route::patch('transfer/approved-reject-job/{job_id}', 'TransferPilgrimController@approvedRejectJob');

    Route::get('transfer/approve-reject', "TransferPilgrimController@transferApproveReject"); // for MoRA
    Route::get('transfer/get-transfer-approve-reject-list', "TransferPilgrimController@transferApproveRejectList");  // for MoRA
	Route::get('transfer/get-transfer-approved-list', "TransferPilgrimController@transferApprovedList");

    /* Ending  of Pilgrim Transfer for Agency */
});
