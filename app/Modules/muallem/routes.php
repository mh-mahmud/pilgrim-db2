<?php

Route::group(array('module' => 'Muallem', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\Muallem\Controllers'), function() {

    /* Starting of Muallem related functions */
    Route::get('registration/muallem', "MuallemController@listMuallem");
    Route::post('registration/muallem/get-muallem-data', "MuallemController@getMuallemData");

    Route::get('registration/muallem/create-muallem', 'MuallemController@createMuallem');
    Route::post('registration/muallem/store-muallem', 'MuallemController@storeMuallem');

    Route::get('registration/muallem/edit-muallem/{id}', 'MuallemController@editMuallem');
    Route::patch('registration/muallem/update-muallem/{id}', 'MuallemController@updateMuallem');

    Route::get('registration/muallem/view-muallem/{id}', 'MuallemController@viewMuallem');
    /* Ending of Muallem related functions */

    Route::resource('registration/muallem', 'MuallemController@listMuallem');
});