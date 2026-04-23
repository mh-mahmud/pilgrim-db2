<?php

Route::group(array('module' => 'GroupPayment', 'middleware' => ['auth','checkAdmin','XssProtection'],  'namespace' => 'App\Modules\GroupPayment\Controllers'), function() {

    Route::get('group-payment/', 'GroupPaymentController@index');
    Route::get('group-payment/get-row-details-data/', 'GroupPaymentController@getRowDetailsData');
    Route::get('group-payment/get-voucher-details-data/', 'GroupPaymentController@getVoucherDetailsData');
    Route::get('group-payment/print/{group_payment_id}', 'GroupPaymentController@printVoucher');
    Route::post('group-payment/check-pdf-status', 'GroupPaymentController@checkPdfStatus');
    Route::get('group-payment/generate/{group_payment_id}', 'GroupPaymentController@generateVoucher');
    Route::get('group-payment/print-paid-voucher/{group_payment_id}', 'GroupPaymentController@printPaidVoucher');
// route
    Route::get('group-payment/add-pilgrim-to-voucher/{group_payment_id}', 'GroupPaymentController@loadAddPilgrim');
    Route::get('group-payment/new-payment', 'GroupPaymentController@loadNewGroupPayment');
    
    Route::get('/group-payment/get-bank-by-thana-id', 'GroupPaymentController@get_bank_by_thana_id');

    Route::post('group-payment/create', 'GroupPaymentController@create');
    Route::get('group-payment/view/{group_payment_id}', 'GroupPaymentController@voucherView');
    Route::get('group-payment/edit-paid-voucher/{group_payment_id}', 'GroupPaymentController@editPaidVoucher');
    Route::post('group-payment/saveVoucherEdit', 'GroupPaymentController@saveVoucherEdit');
    Route::post('group-payment/ajax/{type}', 'GroupPaymentController@ajax');
    Route::post('group-payment/ajax/{param}', 'GroupPaymentController@ajaxRequest');

    #Route::get('group-payment/voucher-unlock/{param}', 'GroupPaymentController@voucherUnlock');
    Route::get('group-payment/pre-reg-voucher/voucher/{param1}/{param2}', 'GroupPaymentController@voucherUnlock');

    /********************End of Route Group********************/
});