@extends('layouts.admin')

@section('page_heading',trans('messages.agency_form'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('agency-mgt');
if (!ACL::isAllowed($accessMode, 'A'))
    die('no access right!');
?>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.agency_form')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="col-lg-10">
                {!! Form::open(array('url' => '/agency/store-agency','method' => 'patch', 'class' => 'form-horizontal', 'id' => 'agency-info',
                'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}


                <div class="form-group col-md-12 {{$errors->has('name') ? 'has-error' : ''}}">
                    {!! Form::label('name','Name: ',['class'=>'col-md-4  required-star']) !!}
                    <div class="col-md-6">
                        {!! Form::text('name', '', ['class'=>'form-control bnEng required', 'data-rule-maxlength'=>'100']) !!}
                        {!! $errors->first('name','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('license_no') ? 'has-error' : ''}}">
                    {!! Form::label('license_no','License No: ',['class'=>'col-md-4  required-star']) !!}
                    <div class="col-md-6">
                        {!! Form::text('license_no', '', ['class'=>'form-control required', 'data-rule-maxlength'=>'4']) !!}
                        {!! $errors->first('license_no','<span class="help-block">:message</span>') !!}
                    </div>
                </div>


                <div class="form-group col-md-12 {{$errors->has('email') ? 'has-error' : ''}}">
                    {!! Form::label('email','Email: ',['class'=>'col-md-4  required-star']) !!}
                    <div class="col-md-6">
                        {!! Form::text('email', '', ['class'=>'form-control email required', 'data-rule-maxlength'=>'60']) !!}
                        {!! $errors->first('email','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('phone') ? 'has-error' : ''}}">
                    {!! Form::label('phone','Phone: ',['class'=>'col-md-4  required-star']) !!}
                    <div class="col-md-6">
                        {!! Form::text('phone', '', ['class'=>'form-control required bnEng', 'maxlength'=>"50",'data-rule-maxlength'=>'60']) !!}
                        {!! $errors->first('phone','<span class="help-block">:message</span>') !!}
                        <span class="text-danger mobile_number_error"></span>
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('agency_road') ? 'has-error' : ''}}">
                    {!! Form::label('agency_road','House / Road: ',['class'=>'col-md-4 font-ok required-star']) !!}
                    <div class="col-md-6">
                        {!! Form::text('agency_road', null, ['class'=>'form-control bnEng required input-sm','placeholder'=>'Enter address of the agency',
                        'data-rule-maxlength'=>'255']) !!}
                        {!! $errors->first('agency_road','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('location') ? 'has-error' : ''}}">
                    {!! Form::label('location','Location: ',['class'=>'col-md-4']) !!}
                    <div class="col-md-6">
                        {!! Form::text('location', '', ['class'=>'form-control bnEng','data-rule-maxlength'=>'100']) !!}
                        {!! $errors->first('location','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('post_box') ? 'has-error' : ''}}">
                    {!! Form::label('post_box','Post Box: ',['class'=>'col-md-4 font-ok']) !!}
                    <div class="col-md-4">
                        {!! Form::text('post_box',null,['class'=>'form-control number input-sm','placeholder'=>'Post Box',
                        'data-rule-maxlength'=>'11']) !!}
                        {!! $errors->first('post_box','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('post_code') ? 'has-error' : ''}}">
                    {!! Form::label('post_code','Post Code: ',['class'=>'col-md-4 font-ok']) !!}
                    <div class="col-md-4">
                        {!! Form::text('post_code',null,['class'=>'form-control number input-sm','placeholder'=>'Post Code',
                        'data-rule-maxlength'=>'11']) !!}
                        {!! $errors->first('post_code','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('agency_fax') ? 'has-error' : ''}}">
                    {!! Form::label('agency_fax','Fax Number: ',['class'=>'col-md-4 font-ok']) !!}
                    <div class="col-md-4">
                        {!! Form::text('agency_fax',null,['class'=>'form-control number input-sm','placeholder'=>'Fax No.',
                        'data-rule-maxlength'=>'11']) !!}
                        {!! $errors->first('agency_fax','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('agency_website') ? 'has-error' : ''}}">
                    {!! Form::label('agency_website','Website Address: ',['class'=>'col-md-4 font-ok']) !!}
                    <div class="col-md-4">
                        {!! Form::text('agency_website',null,['class'=>'form-control input-sm',
                        'placeholder'=>'Ex.: www.example.com.', 'data-rule-maxlength'=>'40']) !!}
                        {!! $errors->first('agency_website','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('license_issue_date') ? 'has-error' : ''}}">
                    {!! Form::label('license_issue_date','Date of issuing license: ',['class'=>'col-md-4 font-ok required-star']) !!}
                    <div class="col-md-6">
                        <div class="datepicker input-group date col-sm-8">
                            {!! Form::text('license_issue_date',null,['class'=>'form-control input-sm required datepicker','placeholder'=>'Pick from Calender', 
                            'data-rule-maxlength'=>'11']) !!}
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>
                        {!! $errors->first('license_issue_date','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('license_expire_date') ? 'has-error' : ''}}">
                    {!! Form::label('license_expire_date','Date of expiring license: ',['class'=>'col-md-4 font-ok required-star']) !!}
                    <div class="col-md-6">
                        <div class="datepicker_future input-group date col-sm-8">
                            {!! Form::text('license_expire_date',null,['class'=>'form-control input-sm required datepicker_future','placeholder'=>'Pick from Calender', 
                            'data-rule-maxlength'=>'11']) !!}
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>
                        {!! $errors->first('license_expire_date','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('iata_no') ? 'has-error' : ''}}">
                    {!! Form::label('iata_no','IATA Number: ',['class'=>'font-ok col-md-4 ']) !!}
                    <div class="col-md-4">
                        {!! Form::text('iata_no',null,['class'=>'form-control number input-sm','placeholder'=>'IATA No.',
                        'data-rule-maxlength'=>'11']) !!}
                        {!! $errors->first('iata_no','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('iata_issue_date') ? 'has-error' : ''}}">
                    {!! Form::label('iata_issue_date','Date of issuing IATA No.: ',['class'=>'col-md-4 font-ok']) !!}
                    <div class="col-md-6">
                        <div class="datepicker input-group date col-sm-8">
                            {!! Form::text('iata_issue_date',null,['class'=>'form-control input-sm datepicker','placeholder'=>'Pick from Calender', 
                            'data-rule-maxlength'=>'11']) !!}
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>
                        {!! $errors->first('iata_issue_date','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('iata_expired_date') ? 'has-error' : ''}}">
                    {!! Form::label('iata_expired_date','Date of expiring IATA No.: ',['class'=>'col-md-4 font-ok']) !!}
                    <div class="col-md-6">
                        <div class="datepicker_future input-group date col-sm-8">
                            {!! Form::text('iata_expired_date',null,['class'=>'form-control input-sm datepicker_future','placeholder'=>'Pick from Calender', 
                            'data-rule-maxlength'=>'11']) !!}
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>
                        {!! $errors->first('iata_expired_date','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-12 {{$errors->has('is_govt') ? 'has-error' : ''}}">
                    {!! Form::label('is_govt','Management: ',['class'=>'col-md-4']) !!}
                    <div class="col-md-6 radio">
                        <label>
                            <input type="radio" checked="" value="Private" name="is_govt">
                            Private</label>
                        <label>
                            <input type="radio" value="Government" name="is_govt">
                            Government</label>
                    </div>
                </div>


                <div class="col-md-12">
                    <a href="{{ url('/agency/agency-list') }}">
                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>

                    @if(ACL::getAccsessRight('agency-mgt','A'))
                    <button type="submit" class="btn btn-primary pull-right">
                        <i class="fa fa-chevron-circle-right"></i> Save</button>
                    @endif
                </div><!-- /.box-footer -->

                {!! Form::close() !!}<!-- /.form end -->

                <div class="overlay" style="display: none;">
                    <i class="fa fa-refresh fa-spin"></i>
                </div>
            </div><!-- /.box -->
        </div>
    </div>
</div>

@endsection


@section('footer-script')

<script>
    var _token = $('input[name="_token"]').val();

    var age = -1;
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        $("#agency-info").validate({
            errorPlacement: function () {
                return false;
            }
        });

        $('.datepicker').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: (new Date()),
            minDate: '01/01/1970'
        });

        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = today.getMonth();
        var dd = today.getDate();

        $('.datepicker_future').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: '12/31/' + (yyyy + 5),
            minDate: (mm + 1) + '/' + dd + '/' + (yyyy)
        });
    });
</script>
@endsection <!--- footer script--->