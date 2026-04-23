<?php

Route::group(array('module' => 'RegistrationPayment', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\RegistrationPayment\Controllers'), function() {

    Route::post('registration-payment/search-payment', 'RegistrationPaymentController@searchPayment');
    Route::get('registration-payment/search-payment', function() {
        return redirect('registration-payment/create');
    });

//  List of Registration Payments
    Route::post('registration-payment/get-voucher-data-for-bank/', 'RegistrationPaymentController@getVoucherDataForBank');
    Route::post('registration-payment/get-voucher-approved-data-for-bank/', 'RegistrationPaymentController@getVoucherApprovedDataForBank');

//  To store the fees of registration
    Route::post('registration-payment/submit-registration-voucher', 'RegistrationPaymentController@submitRegistrationVoucher');

    Route::post('registration-payment/approve-payment/{reg_voucher_id}', 'RegistrationPaymentController@approveRegistrationVoucher');
    Route::post('registration-payment/reject-payment/{reg_voucher_id}', 'RegistrationPaymentController@rejectRegistrationVoucher');

    Route::get('registration-payment/view-voucher/{reg_voucher_id}', 'RegistrationPaymentController@voucherView');
    Route::get('registration-payment/print-group-paid-voucher/{reg_voucher_id}', 'RegistrationPaymentController@printGroupPaidVoucher');


    Route::resource('registration-payment', 'RegistrationPaymentController');

    /*     * ***********************************************************End of Route Group****************************************************************** */
});
