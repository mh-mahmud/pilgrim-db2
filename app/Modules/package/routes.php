<?php

Route::group(array('module' => 'Package', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\Package\Controllers'), function() {

    /* For Package */
    Route::get('registration/package/list-packages', "PackageController@listPackages");
    Route::post('registration/package/get-hajj-packages-data', "PackageController@getHajjPackagesData");

    Route::get('registration/package/create-packages', 'PackageController@createPackages');
    Route::post('registration/package/store-packages', 'PackageController@storePackages');

    Route::get('registration/package/edit-packages/{id}', 'PackageController@editPackages');
    Route::patch('registration/package/update-packages/{id}', 'PackageController@updatePackages');

    Route::get('registration/package/view-packages/{id}', "PackageController@viewPackages");
    /* End of Package */

    Route::resource('registration/package', 'PackageController');
});
