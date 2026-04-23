@extends('layouts.admin')

@section('content')

{!! Session::has('success') ? '<div class="alert alert-success alert-dismissible">
    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
 {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
 @if(Auth::user()->is_approved != 1 or Auth::user()->is_approved !=true)
  <div class="col-sm-3">
<img width="200" src="assets/images/alarm_clock_time_bell_wait-512.png">
  </div>
  <div class="col-sm-9">
  <div class="panel panel-danger">
      <div class="panel-heading">
          <h3 class="panel-title">Please see this instruction</h3>
      </div>
      <div class="panel-body">
         <strong class="text-danger">
            Kindly contact to System Administrator or IT Help Desk officer to approve your account. <br/>
            You will get all the available functionality once your account is approved!<br/><br/><br/>
          </strong>
          <strong>
            Thank you!<br/>
            Hajj Pilgrim Pre-registration System
          </strong>
      </div>
  </div>
  </div>
@else

<div class="col-sm-12">
@if($dbMode!='PRODUCTION')
<div class="row">
<span class="text-danger huge">You are connected to {!! $dbMode !!} Database!</span>
</div>
@endif
    <div class="row">
        <!--Widget start-->
        @if($widgetsGroup)
            @foreach($widgetsGroup as $widget)
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-{{ !empty($widget->theme) ? $widget->theme :'default' }}">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="{!! !empty($widget->icon) ? $widget->icon : 'fa fa-th-list' !!} fa-3x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="h3">{!! $widget->value !!}</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12 text-right">
                                    <div>
                                        {!!$widget->caption!!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="{{url($widget->url)}}" target="_blank">
                            <div class="panel-footer">
                                <span class="pull-left">{!!trans('messages.details')!!}</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
         @endif
         <!--Widget End -->


        </div>
    <!-- /.row -->
</div>

<!-- charts -->
<div class="col-sm-1"></div>
<div class="col-sm-10">
    @if($notice)
    <div class="row">
        <?php
        $arr = $notice;
        echo '<table class="table basicDataTable">';
            echo "<caption>Notice & Instructions:</caption><tbody>";
            foreach ($arr as $value) {
                echo "<tr><td width='150px'>$value->Date</td><td><span class='text-$value->importance'><a href='".url('support/view-notice/'.\App\Libraries\Encryption::encodeId($value->id))."'> <b>$value->heading</b></a></span></td></tr>";
            }
        echo '</tbody></table>';
        ?>

    </div>
    @endif
    <div class="row">
        @if($dashboardObject && count($dashboardObject)>0)
                @include('dashboard::mis-info')
        @else
            <div class="">
                {!! Html::image("assets/images/pre_registration_step.png", "pre-registration steps",['class'=>'img-responsive']) !!}
            </div>
        @endif
        <!-- /.col-lg-6 -->
    </div>
    <!-- /.row -->
</div>

<div class="col-sm-1"></div>

 @endif
<div class="col-sm-12">{!! $log !!}</div>
@endsection

