@extends('layouts.plane')

@section ('body')

<style type="text/css">
    body {
        background: url('assets/images/top_bg.jpg') no-repeat scroll 0 0 !important;
    }
    
    *{margin:0; padding:0; outline:none}
    fieldset{border:0}
    a{text-decoration:none; color:#000;}
    p{color:#000; font-size:13px;}

    .clear{
        clear:both;
    }

    body {
        font-size:12px;
        color:#000;
        font-family:Arial, Helvetica, sans-serif;
    }
    .q-support {
        padding:20px 20px;
        text-align: left;
        height: 500px;
    }
    .item-s h3{
        font-size:16px;
        line-height:20px;
        padding-bottom:6px;
        text-decoration:underline;
        color:#039;
        font-style:italic;
        text-align: left;
    }
    .item-s p{
        font-size:12px;
        line-height:20px;
        padding-bottom:20px;
        text-align: justify;
    }
    .q-support p a{
        font-size:17px;
        color:#1953a1;
        line-height:30px;
    }
    .q-support p a:hover{
        text-decoration:underline;
        color:#039;
    }
    .q-support h2{
        color:#0a6829;
        font-size:25px;
        padding-bottom:3px;
        margin-bottom:6px;
        border-bottom:1px solid #e1dede;
        text-shadow:0px 1px 0px #999;
    }
    .item-s p span{
        font-size:15px;
        color:#05326e;
    }
        .company-info {
        color: #333;
        font-size: 12px;
        font-weight: normal;
        padding-bottom: 3px;
        padding-top: 2px;
        text-align: center;
    }
    .less-padding {
        padding: 1px;
        margin: 0px !important;
    }
</style>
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
<header style="width: 100%; height: auto; background: azure; opacity:0.7;">
    <div class="col-md-12 text-center">
        <div class="col-md-4"></div>
        <div class="col-md-4"  style="margin-top:5px;">
            <img width="70" alt="Logo" src="assets/images/logo.gif"/>
            <h3 class="less-padding">{!!trans('messages.prp_owner')!!}</h3>
            <hr class="hr" />
            <h4><strong>{{$title_txt}}</strong></h4>
        </div>
        <div class="col-md-4"></div>
    </div>
    <div class="clearfix"> <br></div>   
</header>


<div class="container">
    <div class="row">
        <div class="q-support">

            <div class="item-s">
                <h2 id="itsupport">To whom should I contact for technical support?</h2>
                <p class="panel-body">
                    <strong>Business Automation Ltd.</strong> provides technical support for Investor eService. You can contact with the respective officer for your necessary technical support during office hour. <br>
                    <span>Phone: +88-02-9587353, Ext.1802.</span><br>
                    <span>Fax: +880-2-914-3656</span><br>
                    <span>Mobile: +8801755676725</span><br>
                    <span>Email: support@batworld.com </span><br>
                    Online Support portal: <b><a href="http://support.batworld.com" target="_blank">http://support.batworld.com</a></b>
                </p>
            </div>

            <div class="col-md-12">
                <a href="/login"><input type="button" class="btn btn-lg btn-success" value="Go Back to Login"/></a>
            </div>          

        </div>
    </div>

</div>
<div id="footer">
    <div>
        <br/>
        <hr class=" less-padding"/>
        <p class="company-info">
            <em>Managed by Business Automation Ltd. on behalf of Ministry of Religious Affairs, Bangladesh.</em>
        </p>
    </div>
</div>
@endsection 

@section ('footer-script')
<script src="{{ asset("assets/scripts/Chart.min.js") }}" src="" type="text/javascript"></script>
<script src="{{ asset("assets/scripts/chart-data.js") }}" src="" type="text/javascript"></script>
@endsection