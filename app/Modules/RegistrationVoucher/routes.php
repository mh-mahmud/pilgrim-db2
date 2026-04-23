<?php

Route::group(array('module' => 'RegistrationVoucher', 'middleware' => ['auth', 'XssProtection','checkAdmin'], 'namespace' => 'App\Modules\RegistrationVoucher\Controllers'), function() {

    /* Starting of Bank Account Related routes */
    Route::get('registration/reg-voucher/bank-acc-create', "RegistrationVoucherController@createBankAccount");
    Route::post('registration/reg-voucher/bank-acc-store', "RegistrationVoucherController@bankAccountStore");
    Route::get('registration/reg-voucher/bank-acc-list', "RegistrationVoucherController@bankAccountListShow");
    Route::get('registration/reg-voucher/bank-acc-edit/{id}', "RegistrationVoucherController@bankAccountEdit");
    Route::patch('registration/reg-voucher/bank-acc-update/{id}', "RegistrationVoucherController@bankAccountUpdate");

    Route::get('/registration/reg-voucher/get-branch-by-bank-id', 'RegistrationVoucherController@getBranchByBankId');
    /* Ending of Bank Account Related routes */

    /*     * *****Start registration voucher -route ****** */

    Route::get('registration/reg-voucher', 'RegistrationVoucherController@index');
    Route::get('registration/reg-voucher/new-payment', 'RegistrationVoucherController@loadNewVoucher');
    Route::post('registration/reg-voucher/create', 'RegistrationVoucherController@create');
    Route::get('registration/reg-voucher/view/{group_payment_id}', 'RegistrationVoucherController@voucherView');
    Route::get('registration/reg-voucher/add-pilgrim-to-voucher/{payment_id}', 'RegistrationVoucherController@loadAddPilgrim');
    Route::post('registration/reg-voucher/add-pilgrim-by-serial/{payment_id}', "RegistrationVoucherController@addPilgrimBySerial");
    Route::get('registration/reg-voucher/get-row-details-data/', 'RegistrationVoucherController@getRowDetailsData');
    Route::post('registration/reg-voucher/ajax/{type}', 'RegistrationVoucherController@ajax');
    Route::get('registration/reg-voucher/edit-paid-voucher/{group_payment_id}', 'RegistrationVoucherController@editPaidVoucher');
    Route::post('registration/reg-voucher/saveVoucherEdit', 'RegistrationVoucherController@saveVoucherEdit');
    Route::get('registration/reg-voucher/get-voucher-details-data/', 'RegistrationVoucherController@getVoucherDetailsData');
    Route::get('registration/reg-voucher/voucher/{param1}/{param2}', 'RegistrationVoucherController@voucherUnlock');
    Route::post('registration/reg-voucher/check-pdf-status', 'RegistrationVoucherController@checkPdfStatus');
    Route::get('registration/reg-voucher/print/{reg_voucher_id}', 'RegistrationVoucherController@printVoucher');

    /*     * *****End of registration voucher -route ****** */


    Route::resource('registration/reg-voucher', 'RegistrationVoucherController@index');
});
