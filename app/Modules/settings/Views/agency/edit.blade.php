@extends('layouts.admin')

@section('page_heading',trans('messages.agency_edit'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('settings');
if (!ACL::isAllowed($accessMode, 'E'))
    die('no access right!');
?>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.agency_edit')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/settings/update-agency/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'agency-info',
            'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}

            <div class="form-group col-md-12 {{$errors->has('name') ? 'has-error' : ''}}">
                {!! Form::label('name','Name: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('name',$data->name, ['class'=>'form-control bnEng required','data-rule-maxlength'=>'60']) !!}
                    {!! $errors->first('name','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('license_no') ? 'has-error' : ''}}">
                {!! Form::label('license_no','License No: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('license_no', $data->license_no, ['class'=>'form-control required','data-rule-maxlength'=>'4']) !!}
                    {!! $errors->first('license_no','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('email') ? 'has-error' : ''}}">
                {!! Form::label('email','Email: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('email',$data->email, ['class'=>'form-control email required','data-rule-maxlength'=>'60']) !!}
                    {!! $errors->first('email','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('phone') ? 'has-error' : ''}}">
                {!! Form::label('phone','Phone: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('phone',$data->phone, ['class'=>'form-control required bnEng', 'maxlength'=>"50",'data-rule-maxlength'=>'60']) !!}
                    {!! $errors->first('phone','<span class="help-block">:message</span>') !!}
                    <span class="text-danger mobile_number_error"></span>
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('agency_road') ? 'has-error' : ''}}">
                {!! Form::label('agency_road','House / Road: ',['class'=>'col-md-4 font-ok required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('agency_road', $data->agency_road, ['class'=>'form-control bnEng required input-sm','placeholder'=>'Enter address of the agency',
                    'data-rule-maxlength'=>'255']) !!}
                    {!! $errors->first('agency_road','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('location') ? 'has-error' : ''}}">
                {!! Form::label('location','Location: ',['class'=>'col-md-4']) !!}
                <div class="col-md-6">
                    {!! Form::text('location', $data->location, ['class'=>'form-control bnEng','data-rule-maxlength'=>'100']) !!}
                    {!! $errors->first('location','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('post_box') ? 'has-error' : ''}}">
                {!! Form::label('post_box','Post Box: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('post_box',$data->post_box,['class'=>'form-control number input-sm','placeholder'=>'Post Box',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('post_box','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('post_code') ? 'has-error' : ''}}">
                {!! Form::label('post_code','Post Code: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('post_code',$data->post_code,['class'=>'form-control number input-sm','placeholder'=>'Post Code',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('post_code','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('agency_fax') ? 'has-error' : ''}}">
                {!! Form::label('agency_fax','Fax Number: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('agency_fax',$data->agency_fax,['class'=>'form-control number input-sm','placeholder'=>'Fax No.',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('agency_fax','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('agency_website') ? 'has-error' : ''}}">
                {!! Form::label('agency_website','Website Address: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('agency_website',$data->agency_website,['class'=>'form-control input-sm',
                    'placeholder'=>'Ex.: www.example.com.', 'data-rule-maxlength'=>'40']) !!}
                    {!! $errors->first('agency_website','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('license_issue_date') ? 'has-error' : ''}}">
                {!! Form::label('license_issue_date','Date of issuing license: ',['class'=>'col-md-4 font-ok required-star']) !!}
                <div class="col-md-6">
                    <div class="datepicker input-group date col-sm-8">
                        <?php
                        $license_issue_date = !empty($data->license_issue_date) ? CommonFunction::changeDateFormat($data->license_issue_date) : '';
                        ?>
                        {!! Form::text('license_issue_date', $license_issue_date, ['class'=>'form-control input-sm required datepicker',
                        'placeholder'=>'Pick from Calender', 'data-rule-maxlength'=>'11']) !!}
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
                    <?php
                    $license_expire_date = !empty($data->license_expire_date) ? CommonFunction::changeDateFormat($data->license_expire_date) : '';
                    ?>
                    <div class="datepicker_future input-group date col-sm-8">
                        {!! Form::text('license_expire_date', $license_expire_date, ['class'=>'form-control input-sm required datepicker_future',
                        'placeholder'=>'Pick from Calender', 'data-rule-maxlength'=>'11']) !!}
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                    {!! $errors->first('license_expire_date','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('iata_no') ? 'has-error' : ''}}">
                {!! Form::label('iata_no','IATA Number: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('iata_no',$data->iata_no,['class'=>'form-control number input-sm','placeholder'=>'IATA No.',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('iata_no','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('iata_issue_date') ? 'has-error' : ''}}">
                {!! Form::label('iata_issue_date','Date of issuing IATA No. : ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-6">
                    <div class="datepicker input-group date col-sm-8">
                        <?php
                        $iata_issue_date = !empty($data->iata_issue_date) ? CommonFunction::changeDateFormat($data->iata_issue_date) : '';
                        ?>
                        {!! Form::text('iata_issue_date',$iata_issue_date,
                        ['class'=>'form-control input-sm datepicker','placeholder'=>'Pick from Calender', 
                        'data-rule-maxlength'=>'11']) !!}
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                    {!! $errors->first('iata_issue_date','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('iata_expired_date') ? 'has-error' : ''}}">
                {!! Form::label('iata_expired_date','Date of expiring IATA No. : ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-6">
                    <div class="datepicker_future input-group date col-sm-8">
                        <?php
                        $iata_expired_date = !empty($data->iata_expired_date) ? CommonFunction::changeDateFormat($data->iata_expired_date) : '';
                        ?>
                        {!! Form::text('iata_expired_date', $iata_expired_date,
                        ['class'=>'form-control input-sm ','placeholder'=>'Pick from Calender', 
                        'data-rule-maxlength'=>'101']) !!}
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                    {!! $errors->first('iata_expired_date','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('is_govt') ? 'has-error' : ''}}">
                {!! Form::label('is_govt','Management: ',['class'=>'col-md-4']) !!}
                <div class="col-md-6">
                    {!! $data->is_govt!!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('no_of_pilgrim') ? 'has-error' : ''}}">
                {!! Form::label('no_of_pilgrim','No of Pilgrim: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('no_of_pilgrim',$data->no_of_pilgrim,['class'=>'form-control input-sm','placeholder'=>'No of Pilgrim',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('no_of_pilgrim','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('no_of_guide') ? 'has-error' : ''}}">
                {!! Form::label('no_of_guide','No of Guide: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('no_of_guide',$data->no_of_guide,['class'=>'form-control input-sm','placeholder'=>'No of Guide',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('no_of_guide','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('no_of_monazzem') ? 'has-error' : ''}}">
                {!! Form::label('no_of_monazzem','No of Monazzem: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('no_of_monazzem',$data->no_of_monazzem,['class'=>'form-control input-sm','placeholder'=>'No of Monazzem',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('no_of_monazzem','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('no_of_sticker') ? 'has-error' : ''}}">
                {!! Form::label('no_of_sticker','No of Sticker: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('no_of_sticker',$data->no_of_sticker,['class'=>'form-control input-sm','placeholder'=>'No of Sticker',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('no_of_sticker','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('no_of_foreign_passport') ? 'has-error' : ''}}">
                {!! Form::label('no_of_foreign_passport','No of NRB Passport: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('no_of_foreign_passport',$data->no_of_foreign_passport,['class'=>'form-control input-sm','placeholder'=>'No of Foreign Passport',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('no_of_foreign_passport','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('no_of_exchange_pilgrim') ? 'has-error' : ''}}">
                {!! Form::label('no_of_exchange_pilgrim','No of Exchange Pilgrim: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('no_of_exchange_pilgrim',$data->no_of_exchange_pilgrim,['class'=>'form-control input-sm','placeholder'=>'No of Exchange Pilgrim',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('no_of_exchange_pilgrim','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('is_active') ? 'has-error' : ''}}">
                {!! Form::label('is_active','Active Status: ',['class'=>'col-md-4 required-star ']) !!}
                <div class="col-md-6">
                    <label>{!! Form::radio('is_active', '1',  $data->is_active  == '1', ['class'=>' ']) !!} Active</label>
                    &nbsp;&nbsp;
                    <label>{!! Form::radio('is_active', '0',  $data->is_active  == '0',  ['class'=>' ']) !!} Inactive</label>
                    {!! $errors->first('is_active','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-2">
                    <a href="{{ url('/settings/agency') }}">
                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                </div>
                <div class="col-md-6">
                    {!! CommonFunction::showAuditLog($data->updated_at, $data->updated_by) !!}
                </div>
                <div class="col-md-2">
                    @if(ACL::getAccsessRight('settings','E'))
                    <button type="submit" class="btn btn-primary pull-right">
                        <i class="fa fa-chevron-circle-right"></i> Save</button>
                    @endif
                </div>
            </div>


            {!! Form::close() !!}<!-- /.form end -->

            <div class="overlay" style="display: none;">
                <i class="fa fa-refresh fa-spin"></i>
            </div>
        </div><!-- /.box -->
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