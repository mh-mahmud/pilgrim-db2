<?php

// With Authorization (Login is required)

Route::group(array('module' => 'Users', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\Users\Controllers'), function() {

    /* User related */
    Route::get('/users/lists', "UsersController@lists");
    Route::get('users/view/{id}', "UsersController@view");
    Route::patch('/users/update/{id}', "UsersController@update");

    Route::get('/users/edit/{id}', "UsersController@edit");
    Route::get('/users/change-sb-districts/{id}', "UsersController@changeSbDistricts");
    Route::post('/users/save-change-sb-districts/{id}', "UsersController@saveChangeSbDistricts");
    Route::get('/users/activate/{id}', "UsersController@activate");
    Route::get('/users/isApproved/{id}', "UsersController@isApproved");
    Route::get('/users/make-sub-admin/{id}', "UsersController@makeSubAdmin");

    Route::get('/users/force-logout/{id}', 'UsersController@forceLogout');
    /* End of User related */

    /* New User Creation by Admin */
    Route::get('users/create-new-user', "UsersController@createNewUser");
    Route::patch('/users/store-new-user', "UsersController@storeNewUser");
    Route::get('users/check-unique-code', "UsersController@checkUniqueBankCode");
    /* End of New User Creation by Admin */

    Route::get('/users/logout', "UsersController@logout");

    /* User profile update */
    Route::get('users/profileinfo', "UsersController@profileinfo");
    Route::patch('users/profile_update', [
        'uses' => 'UsersController@profile_update'
    ]);

    /* Reset Password from profile and Admin list */
    Route::patch('users/update-password-from-profile', "UsersController@updatePassFromProfile");
    Route::get('users/reset-password/{confirmationCode}', [
        'as' => 'confirmation_path',
        'uses' => 'UsersController@resetPassword'
    ]);

    /*
     * datatable
     */
    Route::post('users/get-row-details-data', "UsersController@getRowDetailsData");
    Route::get('users/get-access-log-data', "UsersController@getAccessLogData");

//    user approval or reject
    Route::post('/users/approve/{id}', "UsersController@approveUser");
    Route::post('/users/reject/{id}', "UsersController@rejectUser");

    Route::get('/users/two-step/{type?}', 'UsersController@twoStep');
    Route::patch('/users/check-two-step', 'UsersController@checkTwoStep');
    Route::patch('/users/verify-two-step', 'UsersController@verifyTwoStep');
    Route::get('/users/extent-verification-time/{user_id}', 'UsersController@extentVerificationTime');
    //Mail Re-sending by admin

    Route::get('users/get-user-session', 'UsersController@getUserSession');
    Route::get('users/resendMailByAdmin/{email}', "UsersController@resendMailByAdmin");
});

// Without Authorization (Login is not required)

Route::group(array('module' => 'Users', 'middleware' => ['XssProtection'], 'namespace' => 'App\Modules\Users\Controllers'), function() {

    Route::get('/users/login', function () {
        return redirect('login');
    });

    Route::get('/users/message', "UsersController@message");
    Route::get('users/message/{confirmationCode}', [
        'as' => 'confirmation_path',
        'uses' => 'UsersController@message'
    ]);

    Route::get('/users/create', [
        'as' => 'user_create_url',
        'uses' => 'UsersController@create'
    ]);
    Route::patch('/users/store', "UsersController@store");

    // verification
    Route::get('/users/verify-created-user/{encrypted_token}', "UsersController@verifyCreatedUser");
    Route::patch('/users/created-user-verification/{encrypted_token}', "UsersController@createdUserVerification");

    Route::get('users/verification/{confirmationCode}', [
        'as' => 'confirmation_path',
        'uses' => 'UsersController@verification'
    ]);
    Route::patch('users/verification_store/{confirmationCode}', [
        'as' => 'confirmation_path',
        'uses' => 'UsersController@verification_store'
    ]);

    Route::get('/users/get-thana-by-district-id', 'UsersController@get_thana_by_district_id');

    //Mail Re-sending
    Route::get('users/reSendEmail', "UsersController@reSendEmail");
    Route::patch('users/reSendEmailConfirm', "UsersController@reSendEmailConfirm");




    Route::get('users/support', "UsersController@support");
    Route::get('users/helpdesk-contact', "UsersController@helpdeskContact");

    //Forget Password
    Route::get('forget-password', "UsersController@forgetPassword");
    Route::patch('users/reset-forgotten-password', "UsersController@resetForgottenPass");
    Route::get('users/verify-forgotten-pass/{token_no}', "UsersController@verifyForgottenPass");

    Route::get('/users/get-uisc', 'UsersController@getUISClist');
    Route::get('/users/get-bank', 'UsersController@getBanklist');
    Route::get('users/get-bank-branch-list', 'UsersController@getBankBranchList');
    Route::post('/users/validateAutoCompleteData/{type}', 'UsersController@validateAutoCompleteData');
    Route::get('/users/get-agency', 'UsersController@getAgencylist');
    Route::get('/users/resendMail', 'UsersController@resendMail');

    /*     * ********************** End of Route Group *********************** */
});
