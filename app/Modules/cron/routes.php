<?php

Route::group(array('module' => 'Cron', 'namespace' => 'App\Modules\Cron\Controllers'), function() {


    Route::get('cron/send-sms', 'CronController@sendSms');
    Route::get('cron/pull-nid-data', 'CronController@pullNidData');

    Route::resource('cron', 'CronController');
});
