<?php

Route::group(array('module' => 'Settings', 'middleware' => ['auth', 'checkAdmin','XssProtection'], 'namespace' => 'App\Modules\Settings\Controllers'), function() {

  //****** Bank List ****//
  Route::get('settings/bank-list', "SettingsController@bank");
  Route::get('settings/create-bank', "SettingsController@createBank");
  Route::get('settings/edit-bank/{id}', "SettingsController@editBank");
  Route::get('settings/view-bank/{id}', "SettingsController@viewBank");

  Route::patch('settings/store-bank', "SettingsController@storeBank");
  Route::post('settings/update-bank/{id}', "SettingsController@updateBank");

  //****** Agency List ****//
  Route::get('settings/agency', "SettingsController@agency");
  Route::get('settings/create-agency', "SettingsController@createAgency");
  Route::get('settings/edit-agency/{id}', "SettingsController@editAgency");

  Route::patch('settings/store-agency', "SettingsController@storeAgency");
  Route::patch('settings/update-agency/{id}', "SettingsController@updateAgency");

  Route::get('settings/get-agency-details-data', "SettingsController@getAgencyDetailsData");

  //****** UISC List ****//
  Route::get('settings/uisc', "SettingsController@uisc");
  Route::get('settings/create-uisc', "SettingsController@createUisc");
  Route::get('settings/edit-uisc/{id}', "SettingsController@editUisc");

  Route::patch('settings/store-uisc', "SettingsController@storeUisc");
  Route::patch('settings/update-uisc/{id}', "SettingsController@updateUisc");

  Route::get('settings/get-uisc-details-data', "SettingsController@getUiscDetailsData");



  //****** Area Info ****//
  Route::get('settings/area-list', "SettingsController@areaList");
  Route::get('settings/create-area', "SettingsController@createArea");
  Route::get('settings/edit-area/{id}', "SettingsController@editArea");

  Route::post('settings/store-area', "SettingsController@storeArea");
  Route::patch('settings/update-area/{id}', "SettingsController@updateArea");

  Route::get('settings/get-area-data', "SettingsController@getAreaData");

  /*
   * Demographic Group
   */

  Route::get('settings/demo-group', 'SettingsController@demoGroupList');
  Route::get('settings/create-demo-group/{id}', 'SettingsController@createDemoGroup');
  Route::post('settings/store-demo-group/{id}', 'SettingsController@storeDemoGroup');
  Route::get('settings/demo-group-edit/{id}', 'SettingsController@demoGroupEdit');
  Route::patch('settings/demo-group-update/{id}', 'SettingsController@demoGroupUpdate');
  Route::get('settings/get-demo-group-data', "SettingsController@getDemoGroupData");

  Route::get('settings/add-pilgrim-to-group', "SettingsController@addPilgrimInGroup");
  Route::post('settings/assign-pilgrim-in-list/{id}', "SettingsController@assignPilgrimInList");
  Route::post('settings/assign-pilgrim-in-list-remove/{id}', "SettingsController@assignPilgrimInListRemove");
  Route::post('settings/get-pilgrim-list-by-group/{id}', "SettingsController@assignedList");

  Route::post('settings/get-agency-list/', 'SettingsController@getAgencyList');
  Route::get('settings/assign-agency-in-list-form/{id}', "SettingsController@assignAgencyInList");
  Route::get('settings/assign-agency-in-list-load/{id}', "SettingsController@loadAgencypage");
  Route::get('settings/get_agency_data/{id}', "SettingsController@getRowDetailsData");
  Route::get('settings/get-assigned-agency-data/{id}', "SettingsController@getAssignedAgency");
  Route::get('settings/agency-listing-delete/{id}', "SettingsController@getAssignedAgencyDelete");



  /* For Session */
  Route::get('settings/list-session', "SettingsController@listSession");
  Route::get('settings/get-hajj-sessions-data', "SettingsController@getHajjSessionsData");

  Route::get('settings/create-session', 'SettingsController@createSession');
  Route::post('settings/store-session', 'SettingsController@storeSession');

  Route::get('settings/edit-session/{id}', 'SettingsController@editSession');
  Route::patch('settings/update-session/{id}', 'SettingsController@updateSession');

  Route::get('settings/view-session/{id}', "SettingsController@viewSession");



  //****** Config List ****//
  Route::get('settings/configuration', "SettingsController@configuration");
  Route::get('settings/edit-config/{id}', "SettingsController@editConfiguration");
  Route::patch('settings/update-config/{id}', "SettingsController@updateConfig");
  Route::get('settings/more-config', "SettingsController@moreConfig");
  Route::get('settings/pre-registration-settings', "SettingsController@preRegistrationSettings");
  Route::post('settings/save-pre-registration-settings', "SettingsController@savePreRegistrationSettings");

  //****** Notify List ****//
  Route::get('settings/notification', "SettingsController@notification");
  Route::get('settings/view-notify/{id}', "SettingsController@viewNotify");



  //***********User Types
  Route::get('settings/user-type', "SettingsController@userType");
  Route::get('settings/edit-user-type/{id}', "SettingsController@editUserType");
  Route::patch('settings/update-user-type/{id}', "SettingsController@updateUserType");

  Route::post('settings/send-notificaton/{userType}', "SettingsController@sendNotificationToUserType");

  //****** Security List ****//
  Route::get('settings/security', "SettingsController@security");
  Route::patch('settings/store-security', "SettingsController@storeSecurity");
  Route::get('settings/edit-security/{id}', "SettingsController@editSecurity");
  Route::post('settings/get-security-data', "SettingsController@getSecurityData");
  Route::patch('settings/update-security/{id}', "SettingsController@updateSecurity");

  //****** Server Info ****//
  Route::get('settings/server-info', "SettingsController@serverInfo");
  Route::get('settings/get-command-result', "SettingsController@getCommandResult");

  //****** Notice ****//
  Route::get('settings/notice', "SettingsController@Notice");
  Route::get('settings/create-notice', "SettingsController@createNotice");
  Route::get('settings/edit-notice/{id}', "SettingsController@editNotice");
  Route::patch('settings/store-notice', "SettingsController@storeNotice");
  Route::patch('settings/update-notice/{id}', "SettingsController@updateNotice");

  Route::get('settings/get-notice-details-data', "SettingsController@getNoticeDetailsData");

  //****** Dashboard Object ****//
  Route::get('settings/dash-obj', "SettingsController@dashboardObj");
  Route::get('settings/create-dash-obj', "SettingsController@createDashboardObj");
  Route::get('settings/edit-dash-obj/{id}', "SettingsController@editDashboardObj");
  Route::patch('settings/store-dash-obj', "SettingsController@storeDashboardObj");
  Route::patch('settings/update-dash-obj/{id}', "SettingsController@updateDashboardObj");

  Route::get('settings/get-branch-by-bank-id', 'SettingsController@getBranchByBankId');

  post('settings/agency/upload-agency-info/{SeasonID}','SettingsController@uploadAgencyInfo');
  get('settings/agency/agency-wise-info-verification/{filePath}/{SeasonID}','SettingsController@agencyInfoVerification');
  post('settings/agency/agency-wise-info-update/{SeasonID}','SettingsController@agencyInfoUpdate');
  get('settings/agency/download-agency-info-excel/{SeasonID}','SettingsController@downloadAgencyInfo');

  Route::resource('settings/', "SettingsController");
  /*     * ***********************End of Group Route file***************************** */
});

// some route which are used in different module
Route::group(array('module' => 'Settings', 'middleware' => ['auth','XssProtection'], 'namespace' => 'App\Modules\Settings\Controllers'), function() {

  Route::get('/settings/get-district-by-division-id', 'SettingsController@get_district_by_division_id');
  Route::get('settings/get-police-stations', 'SettingsController@getPoliceStations');
  Route::get('settings/get-police-stations-with-id', 'SettingsController@getPoliceStationsWithId');
  Route::get('settings/get-thana', 'SettingsController@getThana');
  Route::get('settings/get-district-user', 'SettingsController@getDistrictUser');
});