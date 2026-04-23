@extends('layouts.admin')

@section('page_heading',trans('messages.passport_management'))


@section('content')
    <style type="text/css">
        .ac_results ul{
            padding-left: 0px;
        }
        .ac_results ul li {
            text-decoration: none;
            list-style-type: none !important;
            padding: 10px;
            cursor: pointer;
            box-shadow: 2px 2px 2px 1px rgba(0, 0, 0, 0.2);
            /*border-bottom: 1px gray solid;*/
        }
        .ac_results{
            background-color: #ffffff;
            width: 28.3% !important;
            top: 225px;
            left: 555.609px;
            border-style: ridge;
            z-index: 9999;
        }
    </style>
    <?php
    $accessMode = ACL::getAccsessRight('passport-management');
    if (!ACL::isAllowed($accessMode, 'RT'))
        die('no access right!');
    ?>

    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        <div class="panel panel-primary">
            <div class="panel-heading">
                <b> {!!trans('messages.passport_return')!!} </b>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="col-lg-12">
                    {!! Form::open(array('url' => 'passport-management/add-to-chart-return','method' => 'post', 'class' => 'form-horizontal', 'id' => 'passport-info',
                    'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}

                    <div class="form-group col-md-10 {{$errors->has('scan') ? 'has-error' : ''}}">
                        {!! Form::label('scan','Scan Passport: ',['class'=>'col-md-4 required-star']) !!}
                        <div class="col-md-6 input-group">
                            {!! Form::text('scan_id', null, array('class' => 'form-control required input-sm scan','autofocus'=>'yes','id'=>'auto_search_passport', 'placeholder' => 'Start Typing Pilgrim Passport No...')) !!}

                            <p class="empty-message"></p>
                        </div>
                    </div>
                    {!! Form::close() !!}
                    @if(Session::get('returnPassports'))
                        <div class="col-md-12">
                            <table class="table table-bordered table-responsive dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th># SL No.</th>
                                    <th>Tracking No</th>
                                    <th>Name</th>
                                    <th>Passport No</th>
                                    <th>Mobile</th>
                                    <th>Locker No</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i=0; $j=0;$class=array('1'=>'alert-active','2'=>'alert-success','3'=>'alert-info','4'=>'alert-warning','5'=>'alert-danger')  ?>

                                @foreach(Session::get("returnPassports") as $data)
                                    {!! Form::open(array('url' => 'passport-management/remove-from-chart-return','method' => 'post','id' => 'passport-info-remove')) !!}
                                    <input type="hidden" name="key" value="{{Encryption::encodeId($data['key'])}}">
                                    <tr class="{{$class[++$j]}}">
                                        <td scope="row">{{++$i}}</td>
                                        <td>@if(isset($data['tracking_no'])){{$data['tracking_no']}}@endif</td>
                                        <td>@if(isset($data['full_name_english'])){{$data['full_name_english']}}@endif</td>
                                        <td>@if(isset($data['passport_no'])){{$data['passport_no']}}@endif</td>
                                        <td>@if(isset($data['mobile'])){{$data['mobile']}}@endif</td>
                                        <td>@if(isset($data['locker_no'])){{$data['locker_no']}}@endif</td>
                                        <td>
                                            <button class="btn btn-xs btn-danger" type="submit">
                                                <i class="fa fa-close"></i></button>
                                        </td>
                                    </tr>
                                    {!! Form::close() !!}
                                    <?php
                                    if($j==5)
                                        $j=0;
                                    ?>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        {!! Form::open(array('url' => 'passport-management/save-return-passport','method' => 'post', 'id' => 'passport-info-detail')) !!}

                        <div class="form-group col-md-10 {{$errors->has('reasons') ? 'has-error' : ''}}">
                            {!! Form::label('reasons','Scan Purpose: ',['class'=>'col-md-4  required-star']) !!}
                            <div class="col-md-6">
                                {!! Form::select('reasons', $reasons, '', ['class'=>'form-control required', 'data-rule-maxlength'=>'11']) !!}
                                {!! $errors->first('reasons','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                        <?php // dd($errors); ?>
                        <div class="form-group col-md-10 {{$errors->has('locker') ? 'has-error' : ''}}">
                            {!! Form::label('locker','Locker No: ',['class'=>'col-md-4  required-star']) !!}
                            <div class="col-md-6">
                                {!! Form::textarea('locker', '', $attributes = array('class'=>'form-control required', 'id'=>"locker_id", 'rows'=>"3")) !!}
                                {!! $errors->first('locker','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                        <div class="form-group col-md-10 {{$errors->has('comment') ? 'has-error' : ''}}">
                            {!! Form::label('comment','Comment: ',['class'=>'col-md-4  required-star']) !!}
                            <div class="col-md-6">
                                {!! Form::textarea('comment', '', $attributes = array('class'=>'form-control required', 'id'=>"comment_id", 'rows'=>"3")) !!}
                                {!! $errors->first('comment','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>

                        <div class="col-md-8">
                            <a href="{{ url('dashboard') }}">
                                {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                            </a>

                            @if(ACL::getAccsessRight('passport-management','RC'))
                                <button type="submit" class="btn btn-primary pull-right">
                                    <i class="fa fa-chevron-circle-right"></i> Save</button>
                            @endif
                        </div><!-- /.box-footer -->

                        {!! Form::close() !!}<!-- /.form end -->
                    @endif
                    <div class="overlay" style="display: none;">
                        <i class="fa fa-refresh fa-spin"></i>
                    </div>
                </div><!-- /.box -->
            </div>
        </div>
    </div>

@endsection


@section('footer-script')
    <script src="{{ asset("assets/scripts/jquery-migrate-1.1.1.js") }}"></script>
    <script src="{{ asset("assets/scripts/jquery-ui.min.js") }}"></script>
    <link rel="stylesheet" href="{{ url('assets/stylesheets/jquery-ui-1.11.4.css') }}">
    <script>
        $(document).ready(function () {
            $("#passport-info-detail").validate({
                errorPlacement: function () {
                    return false;
                }
            });

        });
    </script>
    <script>
        $(document).ready(function() {
            // Eliminating space
            $("#auto_search_passport").on('keyup',function(){
                var main_text = $(this).val();
                $(this).val(main_text.replace(' ',''));
            });
            //Auto Complete for Passport Search
            $("#auto_search_passport").autocomplete("{{url('passport-management/passport-return-auto-suggest')}}", {
                width: 260,
                matchContains: true,
                queryDelay: 0,
                formatItem: function (row) {
                    return row[1];
                }
            });
            //Submit Search Passport Form
            $("#auto_search_passport").result(function (event, data, formatted) {
                $("#passport-info").submit();
            });
        });
    </script>
    @endsection <!--- footer script--->