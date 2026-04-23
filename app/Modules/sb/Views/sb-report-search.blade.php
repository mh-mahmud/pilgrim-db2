@extends('layouts.admin')

@section('page_heading',trans('messages.sb_report'))

@section('content')
    <?php
    $accessMode = ACL::getAccsessRight('sb');
    if (!ACL::isAllowed($accessMode, 'V'))
        die('no access right!');
    ?>
    <div class="col-lg-12">
        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        <div class="panel panel-info">
            <div class="panel-heading">
                Search SB report
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">

                <div class="box box-primary">
                    {!! Form::open(['url' => 'sb/search-report-by-ref-no', 'method' => 'post', 'class' => 'form', 'id'=>'group_pilgrim_search','role' => 'form']) !!}
                    <div class="box-body">
                        <div class="col-md-12">
                            <div class="form-group {{$errors->has('reference_no') ? 'has-error' : ''}}">
                                <div class="col-md-3">
                                    {!! Form::text('reference_no',$reference_no,['class'=>'required form-control','placeholder'=>'Enter Reference No','required'=>'required']) !!}
                                    <span class="input-group-btn"></span>
                                    {!! $errors->first('reference_no','<span class="text-danger">:message</span>') !!}
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-success btn-flat" id="reference_no_search">
                                        <i class="fa fa-search"></i> Search
                                    </button>
                                </div>
                            </div>

                            <div class="clearfix"></div>
                            <div class="col-md-12">
                                <br/>
                                @if(isset($error_msg))
                                @if($error_msg != '')
                                    <div class="alert alert-danger alert-dismissible">
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                        {!! $error_msg !!}
                                    </div>
                                @endif
                                @endif
                            </div>

                        </div>

                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
            <!-- tracking searching part end here-->
            <!-- Tracking table starting-->
            @if(!empty($pilgrimInfo))
                <section class="content">
                    <div class="row">
                        {!! Form::open(['url' => 'sb/send-publish-sb-report','method' => 'post','id' => 'sendPublish'])!!}
                        @if(count($pilgrimInfo)>0)
                            @foreach($pilgrimInfo as $pilgrim)
                                <div class="col-sm-12" style="clear: both;">

                                    <div class="panel-body">
                                        <div class="col-md-2">

                                            <img src='{!! $pilgrim_pic[$pilgrim->id] !!}' class="profile-user-img img-responsive img-circle"  alt="Pilgrim Picture" id="uploaded_pic"  style="width: 100px !important;"/>
                                        </div>
                                        <div class="col-md-4">
                                            <dl class="dl-horizontal">
                                                <dt>Tracking ID :</dt>
                                                <dd>{!!$pilgrim->tracking_no!!}</dd>
                                                <dt>Full Name :</dt>
                                                <dd>{!!$pilgrim->full_name_english!!}</dd>
                                                <dt>Present Address :</dt>
                                                @if(!empty($pilgrim->district) AND !empty($pilgrim->police_station))
                                                    <dd>{!! $pilgrim->district !!}-{!! $pilgrim->post_code !!}</dd>
                                                @endif

                                                @if(!empty($pilgrim->per_district) AND !empty($pilgrim->per_police_station))
                                                    <dt>Permanent Address :</dt>
                                                    <dd>{!! $pilgrim->per_district !!}-{!! $pilgrim->per_post_code !!}</dd>
                                                @endif
                                            </dl>
                                        </div>
                                        <div class="col-md-4">
                                            <dl class="dl-horizontal">
                                                <dt>Status :</dt>
                                                <dd>{!!$pilgrim->status_en!!}</dd>

                                                <dt>Details :</dt>
                                                <dd>{!! $sb_details[$pilgrim->id] !!}</dd>
                                            </dl>
                                        </div>
                                        <div class="col-md-2">
                                            <dl class="dl-horizontal">
                                                <a href="{!! url('pilgrim-profile/'.Encryption::encodeId($pilgrim->id))!!}" target="_blank" class="btn btn-primary btn-sm pull-right">Open</a>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                                <div class="col-sm-12" style="clear: both;">
                                    <div class="col-md-8"></div>
                                    <div class="col-md-4">
                                    @if(Auth::user()->user_type=='7x713')
                                        <button name="report_type" value="send" type="submit" class="btn btn-success btn-default ">
                                            <i class="fa fa-send"></i> Send
                                        </button>
                                    @endif
                                    @if(Auth::user()->user_type=='7x712' || Auth::user()->user_type=='7x711')
                                        <button name="report_type" value="publish" type="submit" class="btn btn-warning btn-default ">
                                            <i class="fa fa-draft"></i> Publish
                                        </button>
                                    @endif
                                    </div>
                                </div>
                                <input type="hidden" name="reference_no" value="{!! Encryption::encode($reference_no) !!}">
                        @endif
                        {!! Form::close()!!}

                    </div>

                </section>
            @endif
        </div>   <!-- /.row -->
    </div>   <!-- /.row -->
@endsection
@section('footer-script')
    <script type="text/javascript">
        $(document).ready(function () {
            $('.datepicker').datetimepicker({
                viewMode: 'years',
                format: 'DD-MMM-YYYY',
                maxDate: (new Date()),
                minDate: '01/01/1956'
            });

            $('#group_pilgrim_search').on('submit', function () {
                var tracking_no = $('input[name="tracking_no"]').val();
                if (tracking_no.trim() == '') {
                    $('input[name="tracking_no"]').addClass('error');
                    return false;
                } else {
                    $('input[name="tracking_no"]').removeClass('error');
                }
            });


            $('#payment_done').on('submit', function () {
                var unchecked = false;
                $(".i_agree_checkbox").each(function (i, input) {
                    if ($(input).is(':checked') == false) {
                        $(input).parent().addClass('error');
                        unchecked = true;
                    } else {
                        $(input).parent().removeClass('error');
                    }
                });
                if (unchecked) {
                    return false;
                }
            });

            $("#payment_done").validate({
                errorPlacement: function () {
                    return false;
                }
            });
        });
    </script>
@endsection