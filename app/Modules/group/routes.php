<?php

Route::group(array('module' => 'Group', 'middleware' => ['auth','checkAdmin','XssProtection'], 'namespace' => 'App\Modules\Group\Controllers'), function() {

    Route::get('group/create-group', 'GroupController@createGroup');
    Route::post('group/store-group', 'GroupController@storeGroup');

    Route::get('group/group-edit/{id}', 'GroupController@groupEdit');
    Route::patch('group/group-update/{id}', 'GroupController@groupUpdate');
    
    /*
     * datatable
     */
    Route::get('group/group-leader-list', "GroupController@groupLeaderList");
    Route::post('group/get-row-details-data', "GroupController@getRowDetailsData");

    Route::get('group/group-form/{object}', "GroupController@groupForm");


    Route::get('group/group-form-view', "GroupController@groupFormView");

    Route::get('group/view/{id}', "GroupController@view");
    Route::get('group/print-group/{id}', "GroupController@printGroup");

    // Voucher Routes

    // route
    Route::get('group/pre-reg-voucher-create/{group_id}', 'GroupController@loadPreRegVoucherCreate');
    Route::post('group/pre-reg-voucher-save', 'GroupController@preRegVoucherSave');
    Route::get('group/reg-voucher-create/{group_id}', 'GroupController@loadRegVoucherCreate');
    Route::post('group/reg-voucher-save', 'GroupController@regVoucherSave');
//    Route::post('group-payment/create', 'GroupPaymentController@create');
//    Route::get('group-payment/view/{group_payment_id}', 'GroupPaymentController@voucherView');
//    Route::get('group-payment/edit-paid-voucher/{group_payment_id}', 'GroupPaymentController@editPaidVoucher');
//    Route::post('group-payment/saveVoucherEdit', 'GroupPaymentController@saveVoucherEdit');
//    Route::post('group-payment/ajax/{type}', 'GroupPaymentController@ajax');
//    Route::post('group-payment/ajax/{param}', 'GroupPaymentController@ajaxRequest');

    Route::get('group-payment/voucher-unlock/{param}', 'GroupPaymentController@voucherUnlock');




    Route::resource('group', 'GroupController');
});
