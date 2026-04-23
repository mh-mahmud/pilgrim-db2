@extends('layouts.front')

@section("content")
    <?php
    $dev_app_mode = 80;
    $uat_app_mode = 50;
    $training_app_mode = 60;
    $live_app_mode = 80;
    $live_prps_app_mode = 90;

    $title_txt = trans('messages.prp_home_title_u');
    if(env('APP_MODE') == $uat_app_mode)
    {
        $title_txt = trans('messages.prp_home_title_u');
    }
    else if(env('APP_MODE') == $training_app_mode)
    {
        $title_txt = trans('messages.prp_home_title_t');
    }
    ?>

<header style="width: 100%; height: auto; opacity:0.7;">
    <div class="col-md-12 text-center">
        <div class="col-md-4"></div>
        <div class="col-md-4"  style="margin-top:5px;">
            <img width="70" alt="Logo" src="/assets/images/govt_logo.png"/>
            <h3 class="less-padding">{!!trans('messages.prp_owner')!!}</h3>
            <hr class="hr" />
            <h4><strong>{{$title_txt}}</strong></h4>
        </div>
        <div class="col-md-4"></div>
    </div>
    <div class="clearfix"> <br></div>   
</header>

<div class="col-md-12">
    <div class="col-md-1"></div>
    <div class="col-md-10">
        <hr class="top-border"/>
    </div>
    <div class="col-md-1"></div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <?php
            //$report = new \App\Libraries\ReportHelper();
            \App\Libraries\CommonFunction::report_gen($db_obj_caption, $recordSet, $title, '');
            ?>
        </div>
    </div>
</div>
@endsection