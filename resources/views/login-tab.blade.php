<style type="text/css">
    .top-buffer { margin-top:10px; }
    .advance{
        cursor: pointer;
    }
    .collapsed > .fa-arrow-up::before{
        content: "";
    }

.widget-custom{
    border: 1px solid;
    border-color: #E3E3E3;
    padding: 10px 0;
}
    .vk_ard::before {
        border-top: 16px solid #e5e5e5;
        top: 6px;
    }
    .vk_ard::after, .vk_ard::before, .vk_aru::after, .vk_aru::before {
        border-left: 32px solid rgba(229, 229, 229, 0);
        border-right: 32px solid rgba(229, 229, 229, 0);
    }
    .vk_ard::after, .vk_ard::before, .vk_aru::after, .vk_aru::before {
        content: " ";
        height: 0;
        left: 0;
        position: absolute;
        width: 0;
    }
    .vk_ard::after {
        border-top: 16px solid #fff;
    }
    .vk_ard::after {
        top: 0;
    }
    .vk_ard::after, .vk_ard::before, .vk_aru::after, .vk_aru::before {
        border-left: 32px solid rgba(229, 229, 229, 0);
        border-right: 32px solid rgba(229, 229, 229, 0);
    }
    .vk_ard::after, .vk_ard::before, .vk_aru::after, .vk_aru::before {
        content: " ";
        height: 0;
        left: 0;
        position: absolute;
        width: 0;
    }
    ._LJ._qxg .vk_ard, ._LJ._qxg .vk_aru {
        margin-left: 15px;
    }
    .vk_ard, .vk_aru {
        height: 6px;
        width: 64px;
        margin-top: 10px;
    }
    .vk_ard, .vk_aru {
        background-color: #e5e5e5;
        margin-left: auto;
        margin-right: auto;
        position: relative;
    }
    .vk_ard {
        top: -11px;
    }
</style>
<div class="nav-tabs-custom">
    <div class="panel panel-info">
        <div class="panel-heading" >

            <ul class="nav nav-tabs">
                @if(env('APP_MODE') == $uat_app_mode)
                <span  style="color:red;">{!!trans('messages.prp_uat_msg')!!}</span>
                <div style="clear: both;color:red;"></div>
                @endif


                @if(env('APP_MODE') == $training_app_mode)
                    <span  style="color:red;">{!!trans('messages.prp_training_msg')!!}</span>
                    <div style="clear: both;color:red;"></div>
                @endif

                @if(env('APP_MODE') != $training_app_mode)
                <li class=" {!! (Request::segment(2)=='index' OR Request::segment(2)=='')?'active':'' !!}">
                    <a data-toggle="tab" href="#list_1" aria-expanded="true">
                        <i class="fa fa-clock-o"></i>
                        নোটিস
                    </a>
                </li>
                <li class=" {!! (Request::segment(2)=='pilgrim-search')?'active':'' !!}" id="search-tab">
                    <a data-toggle="tab" href="#list_2" aria-expanded="true">
                        <i class="fa fa-user"></i>
                        পিলগ্রিম অনুসন্ধান
                    </a>
                </li>
                <li class=" {!! (Request::segment(2)=='hal_nagat')?'active':'' !!}">
                    <a data-toggle="tab" href="#list_3" aria-expanded="true" id="hal_nagat">
                        <i class="fa fa-bar-chart-o"></i>
                        প্রাক্-নিবন্ধন
                    </a>
                </li>
                <li class=" {!! (Request::segment(2)=='hajj_2016')?'active':'' !!}">
                    <a data-toggle="tab" href="#list_4" aria-expanded="true" id="hajj_2016">
                        <i class="fa fa-bar-chart-o"></i>
                        হজ ২০১৬
                    </a>
                </li>
                @endif

                <li class="{!! ((Request::segment(2)=='training') || (env('APP_MODE') == $training_app_mode))?'active':'' !!}"   >
                    <a data-toggle="tab" href="#list_5" aria-expanded="true" id="training">
                        <i class="fa fa-pencil-square-o"></i>
                        প্রশিক্ষণ
                    </a>
                </li>

                <li class="{!! ((Request::segment(2)=='training_video') || (env('APP_MODE') == $training_app_mode))?'active':'' !!}"   >
                    <a data-toggle="tab" href="#list_6" aria-expanded="true" id="training_video">
                        <i class="fa fa-file-video-o"></i>
                        প্রশিক্ষনের জন্য নিবন্ধন পদ্ধতির (ভিডিও)
                    </a>
                </li>

            </ul>
        </div>
        <div class="panel-body">
            <div class="tab-content">

                @if(env('APP_MODE') != $training_app_mode)
                <div id="list_1" class="tab-pane {!! (Request::segment(2)=='index' OR Request::segment(2)=='')?'active':'' !!}">

                    <div class="panel-body">

                        <div class="row">

                            @if($notice)
                                <div class="col-md-12">
                                    <?php
                                    $arr = $notice;
                                    echo '<table class="table basicDataTable">';
                                    foreach ($arr as $value) {

                                        echo "<tr><td width='150px'>$value->Date</td><td><span class='text-$value->importance'><a href='#' class='notice_heading'> <b>$value->heading</b></a></span><span class='details' style='display: none;'><br/>$value->details</span></td></tr>";
                                    }
                                    echo '</tbody></table>';
                                    ?>
                                </div>
                            @endif

                            <div class="panel panel-body">

                            </div><!-- /.panel-body -->
                        </div>
                    </div>
                    <!-- /.panel-body -->
                    <div class="dod" id="dod_notice">
                        DOD loading...
                    </div>
                </div>
                <div id="list_2" class="tab-pane {!! (Request::segment(2)=='pilgrim-search')?'active':'' !!}">

                    {!! isset($error_msg)? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. $error_msg .'</div>' : '' !!}

                    {!! Form::open(['url' => 'web/pilgrim-search','method' => 'get','id' => 'pilgrim-search'])!!}
                    <div class="col-md-2"></div>
                    <div class="col-md-8 input-group custom-search-form">
                        <span class="input-group-addon">
                           Search
                        </span>
                        <input name="q" type="text" id="tracking_no" class="form-control input-sm" value="{{trim(Request::get('q'))}}" placeholder="Search by Tracking No. or Passport no">
                        <span class="input-group-btn">
                            <button class="btn btn-sm btn-default" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </span>
                    </div>
                    {!! Form::close()!!}
                            <!-- /.panel-heading -->
                    @include('login-search')
                </div>
                <div id="list_3" class="tab-pane">
                    <div class="panel-body">

                        <div id="loadHalNagatDiv">
                            <input type="hidden" value="1" class="before_load">
                            Loading3...
                        </div>
                        <div class="dod" id="dod_pre_registration">
                            Loading2...
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <div id="list_4" class="tab-pane">
                    <div id="loadHalNagatDivReg">
                        <input type="hidden" value="1" class="before_load2">
                        Loading0...
                    </div>

                    <div class="dod" id="dod_registration">
                        Loading1...
                    </div>
                </div>
                @endif


                <div id="list_5" class="tab-pane {!! (env('APP_MODE') == $training_app_mode)?'active':'' !!}">
                    <div class="panel-body">
                        <div class="row">
                            @if(!empty($trainingData))
                                <div class="col-md-12">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>বিষয়</th>
                                                <th>ব্যবহারকারীর ধরন</th>
                                                <th>সময়সূচি</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($trainingData as $training)
                                                <tr>
                                                    <td width="65%">
                                                        <span class="text-info">{!! $training->title !!}</span><span><div style="clear: both;"></div><button type='button' class='btn btn-default btn-xs training_heading'>বিস্তারিত</button></span>
                                                        <span class="training_details" style="display:none;clear: both;">{!! $training->description !!}</span>
                                                    </td>
                                                    <td width="25%">{!! $training->public_user_types !!}</td>
                                                    <td width="10%">
                                                        <span class="schedule">
                                                            <a href="#schedule-box" class="btn btn-xs btn-primary scheduleDetails" id="{{ \App\Libraries\Encryption::encodeId($training->id) }}"><i class="fa fa-clock-o"></i> সময়সূচি</a>
                                                        </span>
                                                        <span class="schedule_details" style="display:none;"></span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="col-md-12">
                                    <div class="well well-sm">
                                        <span><p class="lead text-center text-info">বর্তমানে কোন প্রশিক্ষণ সূচি নেই,<br>নতুন সময়সূচি খুব তাড়াতাড়ি  প্রকাশ করা হবে । </p></span>
                                    </div>
                                </div>
                            @endif
                            <div class="panel panel-body"></div>
                        </div>
                    </div>
                    <div class="scheduleInfo" id="schedule-box">
                    </div>
                </div>

                <!-- video panel -->
                <div id="list_6" class="tab-pane {!! (env('APP_MODE') == $training_app_mode)?'active':'' !!}">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-1"></div>
                            <div class="col-md-10">
                                <iframe width="560" height="315" src="https://www.youtube.com/embed/b0TF3Iq3ZJ4" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <div class="col-md-1"></div>
                        </div>
                    </div>
                </div>
                <!-- end video panel -->

            </div>
            @if(env('APP_MODE') == $uat_app_mode)
            <div style="clear: both;margin-top: 10px;">&nbsp;</div>
            <span style="color:red;">{!!trans('messages.prp_uat_msg')!!}</span>
            <div style="clear: both;color:red;"></div>
            @endif

            @if(env('APP_MODE') == $training_app_mode)
                <div style="clear: both;margin-top: 10px;">&nbsp;</div>
                <span  style="color:red;">{!!trans('messages.prp_training_msg')!!}</span>
                <div style="clear: both;color:red;"></div>
            @endif
        </div>
    </div>
</div>
<input type="hidden" name="_token" value="{{ csrf_token() }}">