<?php

Route::group(array('module' => 'Agency', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\Agency\Controllers'), function() {

    /*     * ****Starting of Agency related routes *** */
    Route::get('agency/agency-list', "AgencyController@agencyList");
    Route::get('agency/create-agency', "AgencyController@createAgency");
    Route::get('agency/edit-agency/{id}', "AgencyController@editAgency");

    Route::patch('agency/store-agency', "AgencyController@storeAgency");
    Route::patch('agency/update-agency/{id}', "AgencyController@updateAgency");

    Route::get('agency/get-agency-details-data', "AgencyController@getAgencyDetailsData");

    Route::post('agency/store-doc/{agency_id}', "AgencyController@storeDoc");
    Route::get('agency/view-doc/{file_id}', "AgencyController@viewDoc");
    /*     * ****Starting of Agency related routes *** */

    Route::resource('agency', 'AgencyController');
});
