<?php




Route::group(array('module' => 'web', 'middleware' => ['XssProtection'], 'namespace' => 'App\Modules\Web\Controllers'), function() {

    Route::get('web/pilgrim-search','WebController@index');
    /*Route::post('web/pilgrim-advanced-search','WebController@pilgrimAdvancedSearch');*/
    Route::get('web/load-hal-nagat-div','WebController@loadHalNagatDiv');
    Route::get('web/get-object','WebController@loadDashboardObjectsList');
    Route::get('web/get-halnagat-info/{type}','WebController@loadDashboardObjectsChart');
    Route::get('web/page-object','WebController@loadPageObjects');

    Route::get('web/get-picture/','WebController@getPicture');

//    public training Schedule
    Route::get('training-public/get-training-public-schedule', "WebController@getTrainingPublicSchedule");
    Route::get('training-public/application-form', "WebController@applyForm");
    Route::post('apply', "WebController@applyPublicTraining");

    //For Mobile Version
    Route::get('mobile/pilgrim-search/{TrackingNo}','WebController@mobilePilgrimSearch');
    Route::get('pilgrim-death-certificate/{id}', 'WebController@pilgrimDeathCertificate');
    Route::get('docs/{pdfType}/{tracking_no}', 'WebController@_docs');
});
