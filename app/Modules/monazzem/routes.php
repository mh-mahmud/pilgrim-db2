<?php

Route::group(array('module' => 'Monazzem', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\Monazzem\Controllers'), function() {

    /* Starting of Monazzem related functions */

    Route::get('registration/monazzem/list-monazzem', "MonazzemController@listMonazzem");
    Route::post('registration/monazzem/get-monazzem-data', "MonazzemController@getMonazzemData");

    Route::get('registration/monazzem/create-monazzem', 'MonazzemController@createMonazzem');
    Route::post('registration/monazzem/store-monazzem', 'MonazzemController@storeMonazzem');

    Route::get('registration/monazzem/edit-monazzem/{id}', 'MonazzemController@editMonazzem');
    Route::patch('registration/monazzem/update-monazzem/{id}', 'MonazzemController@updateMonazzem');

    Route::get('registration/monazzem/view-monazzem/{id}', 'MonazzemController@viewMonazzem');
    Route::get('registration/monazzem/check-passport_no', "MonazzemController@checkPassportNo");
    /* Ending of Monazzem related functions */

    Route::resource('registration/monazzem', 'MonazzemController');
});