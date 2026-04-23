<?php

Route::group(array('module' => 'payment', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\payment\Controllers'), function() {


    Route::post('payment/get-pilgrim-list/{param}', "PaymentController@getPilgrimList");

    Route::post('payment/search-payment', 'PaymentController@searchPayment');
    Route::post('payment/submit-payment', 'PaymentController@submitPayment'); //for store the fees
    Route::post('payment/submit-group-payment', 'PaymentController@submitGroupPayment'); //for store the fees of group
    Route::get('payment/search-payment', function() {
        return redirect('payment/create');
    });
    Route::get('payment/approve/{id}', 'PaymentController@approvePayment');

    Route::post('payment/approve-payment/{group_payment_id}', 'PaymentController@approveGroupPayment');
    Route::post('payment/reject-payment/{group_payment_id}', 'PaymentController@rejectGroupPayment');
    Route::get('payment/refund-request/{id}', 'PaymentController@refundRequest');
    Route::get('payment/cancel-refund-request/{id}', 'PaymentController@cancelRefundRequest');
    Route::get('payment/approved-refund-request/{id}', 'PaymentController@approvedRefundRequest');
    Route::get('payment/reject-refund-request/{id}', 'PaymentController@rejectRefundRequest');

    Route::get('payment/view-voucher/{group_payment_id}', 'PaymentController@voucherView');

    /*     * For Bank Users* */
    Route::get('payment/voucher-list-bank/', 'PaymentController@groupVoucherListForBank');
    Route::post('payment/get-voucher-data-for-bank/', 'PaymentController@getVoucherDataForBank');
    Route::post('payment/get-voucher-approved-data-for-bank/', 'PaymentController@getVoucherApprovedDataForBank');
    Route::get('payment/print-group-paid-voucher/{group_payment_id}', 'PaymentController@printGroupPaidVoucher');
    /*     * End of routes for  Bank Users* */

    //******Start of Branch ****//
    Route::get('payment/branch', "PaymentController@branch");
    Route::get('payment/create-branch', "PaymentController@createBranch");
    Route::get('payment/edit-branch/{id}', "PaymentController@editBranch");
    Route::patch('payment/store-branch', "PaymentController@storeBranch");
    Route::patch('payment/update-branch/{id}', "PaymentController@updateBranch");

    Route::get('payment/branch-list/download', "PaymentController@downloadBranchList");
    Route::get('payment/branch/upload-modal', "PaymentController@uploadBranchModal");
    Route::post('payment/branch-list/upload', "PaymentController@uploadBranchList");
    Route::get('payment/upload-verification/{path}', "PaymentController@uploadBranchVerifications");
    Route::post('payment/save-verification-data', 'PaymentController@saveVerifications');

    Route::get('payment/get-branch-details-data', "PaymentController@getBranchDetailsData");
    Route::get('payment/get-branch-users-data', "PaymentController@getBranchUsersData");
    Route::post('/payment/get-thana-by-district-id', "PaymentController@getThanaByDistrictId");
    Route::get('payment/check-unique-code', "PaymentController@checkUniqueBankCode");
    //******End of Branch ****//

    Route::resource('payment', 'PaymentController');

    /*     * ******************End of Route Group******************* */
});
