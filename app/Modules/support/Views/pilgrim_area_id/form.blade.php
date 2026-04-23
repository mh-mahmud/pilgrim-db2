@extends('layouts.admin')

@section('page_heading',trans('messages.pilgrim_area_id_processing'))

@section('content')
<!--    --><?php //$accessMode=ACL::getAccsessRight('support');
//    if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
    ?>
    <style>
        .panel-primary-custom{
            border-color:#fff;
        }
    </style>

    <div class="col-md-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        <div class="panel panel-primary">
            <div class="panel-heading">
            </div>

            <div class="panel-body">

                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class=" {!! (Request::segment(2)=='pilgrim-area-id-process' OR Request::segment(2)=='')?'active':'' !!}">
                            <a data-toggle="tab" href="#list_1" aria-expanded="true">
                                Process
                            </a>
                        </li>
                        <li class=" {!! (Request::segment(2)=='auto-correction')?'active':'' !!}">
                            <a data-toggle="tab" href="#list_3" aria-expanded="true">
                                Auto Correction
                            </a>
                        </li>

                        <li class=" {!! (Request::segment(2)=='get-single-pilgrim' OR Request::segment(2)=='save-single-pilgrim-district' OR Request::segment(2)=='pilgrim-single')?'active':'' !!}">
                            <a data-toggle="tab" href="#list_2" aria-expanded="true">
                                Manual Process
                            </a>
                        </li>

                    </ul>
                    <div class="tab-content">
                        <div id="list_1" class="tab-pane {!! (Request::segment(2)=='pilgrim-area-id-process' OR Request::segment(2)=='')?'active':'' !!}">
                            <div class="panel panel-primary panel-primary-custom">

                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="row">
                                        <!--1x101 System Admin,, 2x202 Help Desk, 2x203 Call Center-->

                                        <div class="col-md-12">

                                            {!! Form::open(array('url' => '/support/update-area-id','method' => 'patch', 'class' => 'form-horizontal smart-form', 'id' => 'area-id-process',
                                            'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}

                                            <div class="form-group col-md-5 {{$errors->has('limit') ? 'has-error' : ''}}">
                                                {!! Form::label('limit', trans('messages.pilgrim_area_id_processing_form') ,['class'=>'col-md-9  required-star']) !!}
                                                <div class="col-md-3">
                                                    {!! Form::text('limit', null, array('class'=>'form-control number required', 'placeholder' => 'Limit')) !!}
                                                    {!! $errors->first('limit','<span class="help-block">:message</span>') !!}
                                                </div>
                                            </div>

                                            <div class="form-group  col-md-3">
                                                <button type="submit" name="Process" value="Process" class="btn btn-primary pull-left">
                                                    <i class="fa fa-play-circle"></i>
                                                    <b>Process</b></button>
                                            </div>
                                            {!! Form::close() !!}<!-- /.form end -->
                                        </div>


                                    </div>
                                </div>
                                <!-- /.panel-body -->
                            </div>
                        </div>
                        <div id="list_3" class="tab-pane  {!! (Request::segment(2)=='auto-correction')?'active':'' !!}">

                            <div class="panel">
                                <div class="panel-body">
                                    <div class="col-md-12">
                                        {!! Form::open(array('url' => '/support/auto-correction','method' => 'post', 'class' => 'form-horizontal',
                                        'role' => 'form')) !!}

                                        <div class="form-group col-md-5 {{$errors->has('limit') ? 'has-error' : ''}}">
                                            {!! Form::label('offset', 'Limit' ,['class'=>'col-md-8  required-star']) !!}
                                            <div class="col-md-4">
                                                {!! Form::text('limit', Request::get('limit'), array('class'=>'form-control number required', 'placeholder' => 'limit')) !!}
                                                {!! $errors->first('limit','<span class="help-block">:message</span>') !!}
                                            </div>
                                        </div>

                                        <div class="form-group  col-md-3">
                                            <button type="submit" class="btn btn-success pull-left">
                                                <i class="fa fa-play-circle"></i>
                                                <b>Correct</b>
                                            </button>
                                        </div>
                                        {!! Form::close() !!}<!-- /.form end -->
                                    </div>
                                    <div class="col-md-12">
                                        Auto correction for error data (-1)
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="list_2" class="tab-pane  {!! (Request::segment(2)=='get-single-pilgrim' OR Request::segment(2)=='save-single-pilgrim-district' OR Request::segment(2)=='pilgrim-single')?'active':'' !!}">

                            <div class="panel panel-primary panel-primary-custom">
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            {!! Form::open(array('url' => '/support/get-single-pilgrim','method' => 'patch', 'class' => 'form-horizontal smart-form', 'id' => 'area-id-process',
                                            'role' => 'form')) !!}

                                            <div class="form-group col-md-5 {{$errors->has('offset') ? 'has-error' : ''}}">
                                                {!! Form::label('offset', 'Pilgrims Offset Number' ,['class'=>'col-md-8  required-star']) !!}
                                                <div class="col-md-4">
                                                    {!! Form::text('offset', Request::get('offset'), array('class'=>'form-control number required', 'placeholder' => 'Offset')) !!}
                                                    {!! $errors->first('offset','<span class="help-block">:message</span>') !!}
                                                </div>
                                            </div>

                                            <div class="form-group  col-md-3">
                                                <button type="submit" name="Process" value="Process" class="btn btn-default pull-left">
                                                    <i class="fa fa-play-circle"></i>
                                                    <b>Next</b></button>
                                            </div>
                                            {!! Form::close() !!}<!-- /.form end -->
                                        </div>
                                        @if(isset($pilgrimStatus['singlePilgrim']))
                                            <div class="col-md-12">
                                                <?php  $pilgrim = $pilgrimStatus['singlePilgrim'];
                                                $usersData = $pilgrimStatus['users'];
                                                ?>
                                                {!! Form::open(array('url' => '/support/save-single-pilgrim-district','method' => 'patch', 'class' => 'form-horizontal smart-form', 'id' => 'dash-obj-info',
                                                'role' => 'form')) !!}

                                                <dl class="dl-horizontal">
                                                    <dt>Tracking ID :</dt>
                                                    <dd>{!!$pilgrim->tracking_no!!}</dd>
                                                    <dt>Full Name :</dt>
                                                    <dd>{!!$pilgrim->full_name_english!!}</dd>
                                                    <dt>Bangla :</dt>
                                                    <dd>{!!$pilgrim->full_name_bangla!!}</dd>
                                                    <dt>Birth Date :</dt>
                                                    <dd>{!! CommonFunction::changeDateFormat($pilgrim->birth_date)!!}</dd>
                                                    <dt>Mobile :</dt>
                                                    <dd>{!!$pilgrim->mobile!!}</dd>

                                                    @if($pilgrim->national_id)
                                                        <dt>National ID :</dt>
                                                        <dd>{!! $pilgrim->national_id !!}</dd>
                                                    @endif

                                                    <dt>Permanent Address :</dt>
                                                    <dd>{!! $pilgrim->per_village_ward!!}<br/> {!! $pilgrim->per_police_station!!}<br/> {!! $pilgrim->per_district !!}</dd>


                                                    <dt>Present Address :</dt>
                                                    <dd>{!! $pilgrim->village_ward!!}<br/>{!! $pilgrim->police_station!!}<br/> {!! $pilgrim->district !!}</dd>


                                                    <hr/>



                                                    <dt>NID Permanent Address :</dt>
                                                    @if(!empty( $nidData['permanent_address']))
                                                        <dd>{!!  $nidData['permanent_address'] !!}</dd>
                                                    @else
                                                        &nbsp;
                                                    @endif

                                                    <dt>NID Present Address :</dt>
                                                    @if(!empty($nidData['present_address']))
                                                        <dd>{!! $nidData['present_address'] !!}</dd>
                                                    @else
                                                        &nbsp;
                                                    @endif

                                                    @if($usersData)
                                                        <dt>Created By :</dt>
                                                        <dd>{!! $usersData->user_full_name!!}, {!! $usersData->user_email!!},
                                                            {!! $usersData->user_phone!!}
                                                        </dd>
                                                    @endif
                                                </dl>

                                                <div class="form-group col-md-8 {{$errors->has('permanent_district') ? 'has-error' : ''}}">
                                                    {!! Form::label('permanent_district','Permanent District: ',['class'=>'col-md-5']) !!}
                                                    <div class="col-md-7">
                                                        {!! Form::select('permanent_district', $districts, $pilgrim->per_district_id, ['class'=>'form-control', 'id'=>"permanent_district"]) !!}
                                                        {!! $errors->first('permanent_district','<span class="help-block">:message</span>') !!}
                                                    </div>
                                                </div>

                                                <div class="form-group col-md-8 {{$errors->has('permanent_thana') ? 'has-error' : ''}}">
                                                    {!! Form::label('permanent_thana','Permanent Thana: ',['class'=>'col-md-5']) !!}
                                                    <div class="col-md-7">
                                                        {!! Form::select('permanent_thana',['' => 'Select thana'], null, array('class'=>'form-control')) !!}
                                                        {!! $errors->first('permanent_thana','<span class="help-block">:message</span>') !!}
                                                    </div>
                                                </div>


                                                <div class="form-group col-md-8 {{$errors->has('present_district') ? 'has-error' : ''}}">
                                                    <input type="hidden" name="pilgrimId" value="{{Encryption::encodeId($pilgrim->id)}}">
                                                    {!! Form::label('present_district','Present District: ',['class'=>'col-md-5']) !!}
                                                    <div class="col-md-7">
                                                        {!! Form::select('present_district', $districts, $pilgrim->district_id, ['class'=>'form-control', 'id'=>"present_district"]) !!}
                                                        {!! $errors->first('present_district','<span class="help-block">:message</span>') !!}
                                                    </div>
                                                </div>

                                                <div class="form-group col-md-8 {{$errors->has('present_thana') ? 'has-error' : ''}}">
                                                    {!! Form::label('present_thana','Present Thana: ',['class'=>'col-md-5']) !!}
                                                    <div class="col-md-7">
                                                        {!! Form::select('present_thana',['' => 'Select thana'], $pilgrim->thana_id, array('class'=>'form-control')) !!}
                                                        {!! $errors->first('present_thana','<span class="help-block">:message</span>') !!}
                                                    </div>
                                                </div>
                                                <div class="col-md-7">
                                                    <a href="{{ url('support/pilgrim-area-id-process') }}">
                                                        {!! Form::hidden('offset',Request::get('offset')) !!}
                                                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                                                    </a>
                                                    <button type="submit" class="btn btn-primary pull-right">
                                                        <i class="fa fa-chevron-circle-right"></i> Save</button>
                                                </div><!-- /.box-footer -->

                                                {!! Form::close() !!}<!-- /.form end -->
                                            </div>
                                        @else

                                            <div class="col-md-12">
                                                <br/>
                                                Manual Process for Not processed pilgrim data (-2)
                                            </div>
                                        @endif
                                    </div>

                                </div>
                                <!-- /.panel-body -->
                            </div>
                        </div>

                    </div>
                </div>


            </div>

            <div class="panel-body">
                <div class="col-md-12">
                    <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                        <caption>NID Area processed</caption>
                        <thead>
                        <tr>
                            <th>Total Pilgrims</th>
                            <th>Not Processed (0)</th>
                            <th class="success">Processed (1)</th>
                            <th>Processed with Error (-1)</th>
                            <th>Processed with Error (-2)</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="info">{!! $pilgrimStatus['total'] !!}</td>
                            <td class="danger">{!! $pilgrimStatus['not_processed'] !!}</td>
                            <td class="success">{!! $pilgrimStatus['processed'] !!}</td>
                            <td class="warning text-danger">{!! $pilgrimStatus['processed_with_error'] !!}</td>
                            <td class="bg-danger text-danger">{!! $pilgrimStatus['processed_with_error2'] !!}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer-script')
    <script>
        $(document).ready(function () {
            $("#area-id-process").validate({
                errorPlacement: function () {
                    return false;
                }
            });
        });

        $(document).ready(function () {
            $("#present_district").change(function () {
                var self = $(this);
                var districtId = $('#present_district').val();
                if (districtId !== '') {
                    $(this).after('<span class="loading_data">Loading...</span>');
                    $("#loaderImg").html("<img style='margin-top: -15px;' src='<?php echo url(); ?>/public/assets/images/ajax-loader.gif' alt='loading' />");
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/support/get-thana-by-district-id",
                        data: {
                            districtId: districtId,
                            lang :'bn'
                        },
                        success: function (response) {
                            var option = '<option value="">Select One</option>';
                            if (response.responseCode == 1) {
                                $.each(response.data, function (id, value) {
                                    var selected ='';
                                    @if(isset($pilgrim))
                                        selected = (id == '{{$pilgrim->thana_id}}') ? "selected":"";
                                    @endif
                                        option += '<option value="' + id + '" ' + selected +'>' + value + '</option>';
                                });
                            }
                            console.log(option);
                            $("#present_thana").html(option);
                            self.next().hide();
                        }
                    });
                }
            });
            $("#present_district").trigger('change');
            $("#permanent_district").change(function () {
                var self = $(this);
                var districtId = $('#permanent_district').val();
                if (districtId !== '') {
                    $(this).after('<span class="loading_data">Loading...</span>');
                    $("#loaderImg").html("<img style='margin-top: -15px;' src='<?php echo url(); ?>/public/assets/images/ajax-loader.gif' alt='loading' />");
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/support/get-thana-by-district-id",
                        data: {
                            districtId: districtId
                        },
                        success: function (response) {
                            var option = '<option value="">Select One</option>';
                            if (response.responseCode == 1) {
                                $.each(response.data, function (id, value) {
                                    var selected = '';
                                    @if(isset($pilgrim))
                                        selected = (id == '{{$pilgrim->per_thana_id}}') ? "selected":"";
                                    @endif
                                        option += '<option value="' + id + '" ' + selected +'>' + value + '</option>';
                                });
                            }
//                            console.log(option);
                            $("#permanent_thana").html(option);
                            self.next().hide();
                        }
                    });
                }
            });
            $("#permanent_district").trigger('change');
        });
        $(document).ready(function () {
            $("#dash-obj-info").validate({
                errorPlacement: function () {
                    return false;
                }
            });
        });
    </script>
@endsection