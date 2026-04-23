<?php

Route::group(array('module' => 'AppSettings', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\AppSettings\Controllers'), function() {

    /* Starting of AppSettings related functions */

    Route::get('app-information/list', "AppSettingsController@listAppNotice");
    Route::post('app-information/get-app-information-data', "AppSettingsController@getAppNoticeData");

    Route::get('app-information/create-app-information', 'AppSettingsController@createAppNotice');
    Route::post('app-information/store-app-information', 'AppSettingsController@storeAppNotice');

    Route::get('app-information/edit-app-information/{id}', 'AppSettingsController@editAppNotice');
    Route::patch('app-information/update-app-information/{id}', 'AppSettingsController@updateAppNotice');

    Route::get('app-information/view-app-information/{id}', 'AppSettingsController@viewAppNotice');
    
    /* Ending of AppSettings related functions */

    Route::resource('app-information', 'AppSettingsController');
});
