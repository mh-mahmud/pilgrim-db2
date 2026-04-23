<?php

Route::group(array('module' => 'CentralBank', 'middleware' => ['auth', 'checkAdmin', 'XssProtection'], 'namespace' => 'App\Modules\CentralBank\Controllers'), function() {

    /* Starting of Central Collection Bank related functions */

    Route::get('central-bank/list-of-banks', "CentralBankController@index");
    Route::post('central-bank/get-all-bank-data', "CentralBankController@getAllBanksData");

    Route::get('central-bank/change-status/{id}', 'CentralBankController@changeBankStatus');

    /* Ending of Central Collection Bank related functions */

    Route::resource('central-bank', 'CentralBankController');
});
