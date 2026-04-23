<?php

Route::group(array('module' => 'udc','middleware' => ['XssProtection'], 'namespace' => 'App\Modules\Udc\Controllers'), function() {

    Route::get('udc/{auth_token}', 'UdcController@index');

});	