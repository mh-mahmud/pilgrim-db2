<?php

Route::group(array('module' => 'Passport', 'middleware' => ['auth','checkAdmin',  'XssProtection'], 'namespace' => 'App\Modules\Passport\Controllers'), function() {

    /*     * ****Starting of Passport Receive routes *** */
    Route::get('passport-management/receive-list', "PassportController@passportReceiveList");
    Route::post('passport-management/get-row-details-data', 'PassportController@getRowDetailsData');
    Route::get('passport-management/receive', "PassportController@receivePassportForm");
    Route::get('passport-management/receive-details/{id}', "PassportController@receivePassportDetails");
    Route::get('passport-management/passport-receive-auto-suggest', "PassportController@passportReceiveAutoSuggest");
    Route::post('passport-management/add-to-chart-receive', "PassportController@passportAddToChartReceive");
    Route::post('passport-management/remove-from-chart-receive', "PassportController@passportRemoveFromChartReceive");
    Route::post('passport-management/save-receive-passport', "PassportController@saveReceivePassport");
    /*     * ****Ending of Passport Receive routes *** */

    /*     * ****Starting of Passport Receive routes *** */
    Route::get('passport-management/return-list', "PassportController@passportReturnList");
    Route::get('passport-management/return', "PassportController@returnPassportForm");
    Route::get('passport-management/return-details/{id}', "PassportController@returnPassportDetails");
    Route::get('passport-management/passport-return-auto-suggest', "PassportController@passportReturnAutoSuggest");
    Route::post('passport-management/add-to-chart-return', "PassportController@passportAddToChartReturn");
    Route::post('passport-management/remove-from-chart-return', "PassportController@passportRemoveFromChartReturn");
    Route::post('passport-management/save-return-passport', "PassportController@saveReturnPassport");
    /*     * ****Ending of Passport Receive routes *** */




    Route::resource('hmis/passport', 'PassportController@passportList');
});
