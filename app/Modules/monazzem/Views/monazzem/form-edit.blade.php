@extends('layouts.admin')
<?php
$accessMode = ACL::getAccsessRight('monazzem');
if (!ACL::isAllowed($accessMode, 'E'))
    die('no access right!');
?>
@section('page_heading',trans('messages.monazzem_form'))

@section('content')
<style>
    .font-ok {font-weight: normal !important;}
</style>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.monazzem')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => 'registration/monazzem/update-monazzem/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'monazzemForm',
            'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
            <div class="col-md-12">
                <div class="col-md-12">
                    <h4>এজেন্সি সংক্রান্ত তথ্যাবলী</h4>
                    <hr/>
                </div>

                <div class="box-body">
                    <div class="form-group col-md-12 {{$errors->has('name') ? 'has-error' : ''}}">
                        {!! Form::label('name','এজেন্সির নাম (ইংরেজী): ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-4">
                            {!! $agency_info->name !!}
                        </div>
                    </div>
                    <div class="form-group col-md-12 {{$errors->has('name_in_arabia') ? 'has-error' : ''}}">
                        {!! Form::label('name_in_arabia','এজেন্সির নাম (আরবী): ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-4">
                            {!! Form::text('name_in_arabia',$agency_info->name_in_arabia,['class'=>'form-control  input-sm bnEng', 'dir'=>'rtl',
                            'placeholder'=>'Enter Name of the Agency in Arabia', 'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('name_in_arabia','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('monazzem_no') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_no','মোনাজ্জেম নম্বর: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! Form::text('monazzem_no',$agency_info->monazzem_no,['class'=>'form-control number required input-sm','placeholder'=>'Monazzem Number',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('monazzem_no','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('license_no') ? 'has-error' : ''}}">
                        {!! Form::label('license_no','হজ্জ লাইসেন্স নম্বর: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! $agency_info->license_no !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('license_issue_date') ? 'has-error' : ''}}">
                        {!! Form::label('license_issue_date','লাইসেন্স ইস্যুর তারিখ: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-4">
                            <div class="datepicker input-group date col-sm-8">
                                <?php
                                $license_issue_date = !empty($agency_info->license_issue_date) ? CommonFunction::changeDateFormat($agency_info->license_issue_date) : '';
                                ?>
                                {!! Form::text('license_issue_date', $license_issue_date,
                                ['class'=>'form-control input-sm required datepicker','placeholder'=>'Pick from Calender', 'data-rule-maxlength'=>'11']) !!}
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            {!! $errors->first('license_issue_date','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('license_expire_date') ? 'has-error' : ''}}">
                        {!! Form::label('license_expire_date','মেয়াদ উত্তীর্ণের তারিখ: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-4">
                            <?php
                            $license_expire_date = !empty($agency_info->license_expire_date) ? CommonFunction::changeDateFormat($agency_info->license_expire_date) : '';
                            ?>
                            <div class="datepicker_future input-group date col-sm-8">
                                {!! Form::text('license_expire_date', $license_expire_date,
                                ['class'=>'form-control input-sm required datepicker_future','placeholder'=>'Pick from Calender', 
                                'data-rule-maxlength'=>'11']) !!}
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            {!! $errors->first('license_expire_date','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('iata_no') ? 'has-error' : ''}}">
                        {!! Form::label('iata_no','IATA নম্বর: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('iata_no',$agency_info->iata_no,['class'=>'form-control number input-sm','placeholder'=>'IATA No.',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('iata_no','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('iata_issue_date') ? 'has-error' : ''}}">
                        {!! Form::label('iata_issue_date','IATA ইস্যুর তারিখ: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-4">
                            <div class="datepicker input-group date col-sm-8">
                                <?php
                                $iata_issue_date = !empty($agency_info->iata_issue_date) ? CommonFunction::changeDateFormat($agency_info->iata_issue_date) : '';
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
                        {!! Form::label('iata_expired_date','IATA উত্তীর্ণের তারিখ: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-4">
                            <div class="datepicker_future input-group date col-sm-8">
                                <?php
                                $iata_expired_date = !empty($agency_info->iata_expired_date) ? CommonFunction::changeDateFormat($agency_info->iata_expired_date) : '';
                                ?>
                                {!! Form::text('iata_expired_date', $iata_expired_date,
                                ['class'=>'form-control input-sm datepicker_future','placeholder'=>'Pick from Calender', 
                                'data-rule-maxlength'=>'101']) !!}
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            {!! $errors->first('iata_expired_date','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                </div>

                <div class="col-md-12">
                    <h4>এজেন্সির ঠিকানা সংক্রান্ত তথ্য</h4>
                    <hr/>
                </div>

                <div class="box-body">
                    <div class="form-group col-md-12 {{$errors->has('agency_road') ? 'has-error' : ''}}">
                        {!! Form::label('agency_road','সড়ক নম্বর: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-6">
                            {!! Form::text('agency_road', $agency_info->agency_road, ['class'=>'form-control required input-sm','placeholder'=>'Enter address of the agency',
                            'data-rule-maxlength'=>'255']) !!}
                            {!! $errors->first('agency_road','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('post_box') ? 'has-error' : ''}}">
                        {!! Form::label('post_box','পোস্ট বক্স নম্বর: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('post_box',$agency_info->post_box,['class'=>'form-control number input-sm','placeholder'=>'Post Box',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('post_box','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('post_code') ? 'has-error' : ''}}">
                        {!! Form::label('post_code','পোস্ট কোড নম্বর: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('post_code',$agency_info->post_code,['class'=>'form-control number input-sm','placeholder'=>'Post Code',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('post_code','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('phone') ? 'has-error' : ''}}">
                        {!! Form::label('phone','টেলিফোন নম্বর: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! Form::text('phone',$agency_info->phone,['class'=>'form-control number required input-sm','placeholder'=>'Phone No.',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('phone','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('agency_fax') ? 'has-error' : ''}}">
                        {!! Form::label('agency_fax','ফ্যাক্স নম্বর: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('agency_fax',$agency_info->agency_fax,['class'=>'form-control number input-sm','placeholder'=>'Fax No.',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('agency_fax','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('agency_email') ? 'has-error' : ''}}">
                        {!! Form::label('agency_email','ইমেইল নম্বর: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! Form::text('agency_email',$agency_info->email,['class'=>'form-control email required input-sm','placeholder'=>'Email.',
                            'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('agency_email','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('agency_website') ? 'has-error' : ''}}">
                        {!! Form::label('agency_website','ওয়েবসাইট ঠিকানা: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('agency_website',$agency_info->agency_website,['class'=>'form-control input-sm',
                            'placeholder'=>'Ex.: www.example.com.', 'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('agency_website','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                </div>

                <div class="col-md-12">
                    <h4>মোনাজ্জেম সংক্রান্ত তথ্যাবলী</h4>
                    <hr/>
                </div>

                <div class="box-body">
                    <div class="form-group col-md-12 {{$errors->has('monazzem_name') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_name','মোনাজ্জেমের নাম (পাসপোর্ট অনুযায়ী): ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-4">
                            {!! Form::text('monazzem_name',$data->monazzem_name,['class'=>'form-control required input-sm','placeholder'=>'Enter Name of the Monazzem',
                            'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('monazzem_name','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <div class="form-group col-md-12 {{$errors->has('monazzem_father') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_father','পিতার নাম: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-4">
                            {!! Form::text('monazzem_father',$data->monazzem_father,['class'=>'form-control required input-sm','placeholder'=>'Enter Name of the Father of Monazzem',
                            'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('monazzem_father','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <div class="form-group col-md-12 {{$errors->has('monazzem_grandpa') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_grandpa','দাদার নাম: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-4">
                            {!! Form::text('monazzem_grandpa',$data->monazzem_grandpa,['class'=>'form-control input-sm','placeholder'=>'Enter Name of the Grandfather of Monazzem',
                            'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('monazzem_grandpa','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <div class="form-group col-md-12 {{$errors->has('monazzem_ancestry') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_ancestry','বংশের নাম: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-4">
                            {!! Form::text('monazzem_ancestry',$data->monazzem_ancestry,['class'=>'form-control input-sm','placeholder'=>'Enter Name of the Ancestry of Monazzem',
                            'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('monazzem_ancestry','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('monazzem_passport') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_passport','পাসপোর্ট নম্বর (এম.আর.পি): ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! Form::text('monazzem_passport',$data->monazzem_passport,['class'=>'form-control required input-sm','placeholder'=>'Passport No.',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('monazzem_passport','<span class="help-block">:message</span>') !!}
                            <p class="text-danger pss-error"></p>
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('monazzem_nationality') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_nationality','জাতীয়তা: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! Form::text('monazzem_nationality',$data->monazzem_nationality,['class'=>'form-control required input-sm','placeholder'=>'Nationality.',
                            'data-rule-maxlength'=>'20']) !!}
                            {!! $errors->first('monazzem_nationality','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('monazzem_nid') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_nid','জাতীয় পরিচয়পত্র: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! Form::text('monazzem_nid',$data->monazzem_nid,['class'=>'form-control number required input-sm','placeholder'=>'NID No.',
                            'data-rule-maxlength'=>'20']) !!}
                            {!! $errors->first('monazzem_nid','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('monazzem_dob') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_dob','জন্ম তারিখ: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-4">
                            <?php
                            $monazzem_dob = !empty($data->monazzem_dob) ? CommonFunction::changeDateFormat($data->monazzem_dob) : '';
                            ?>
                            <div class="datepicker_dob input-group date col-sm-8">
                                {!! Form::text('monazzem_dob', $monazzem_dob,
                                ['class'=>'form-control input-sm required datepicker_dob','placeholder'=>'Pick from Calender', 'id' => 'monazzem_dob',
                                'data-rule-maxlength'=>'11']) !!}
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            {!! $errors->first('monazzem_dob','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                </div>

                <div class="col-md-12">
                    <h4>মোনাজ্জেমের ঠিকানা সংক্রান্ত তথ্য</h4>
                    <hr/>
                </div>

                <div class="box-body">
                    <div class="form-group col-md-12 {{$errors->has('mona_building') ? 'has-error' : ''}}">
                        {!! Form::label('mona_building','বিল্ডিং নম্বর: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-6">
                            {!! Form::text('mona_building',$data->mona_building, ['class'=>'form-control required input-sm','placeholder'=>'Enter address of the agency',
                            'data-rule-maxlength'=>'255']) !!}
                            {!! $errors->first('mona_building','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mona_road') ? 'has-error' : ''}}">
                        {!! Form::label('mona_road','সড়ক নম্বর: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-6">
                            {!! Form::text('mona_road', $data->mona_road, ['class'=>'form-control required input-sm','placeholder'=>'Enter address of the agency',
                            'data-rule-maxlength'=>'255']) !!}
                            {!! $errors->first('mona_road','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mona_post_box') ? 'has-error' : ''}}">
                        {!! Form::label('mona_post_box','পোস্ট বক্স নম্বর: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('mona_post_box',$data->mona_post_box,['class'=>'form-control number input-sm','placeholder'=>'Post Box',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('mona_post_box','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mona_post_code') ? 'has-error' : ''}}">
                        {!! Form::label('mona_post_code','পোস্ট কোড নম্বর: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('mona_post_code',$data->mona_post_code,['class'=>'form-control number input-sm','placeholder'=>'Post Code',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('mona_post_code','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mona_phone') ? 'has-error' : ''}}">
                        {!! Form::label('mona_phone','টেলিফোন নম্বর: ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! Form::text('mona_phone',$data->mona_phone,['class'=>'form-control number required input-sm','placeholder'=>'Phone No.',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('mona_phone','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mona_fax') ? 'has-error' : ''}}">
                        {!! Form::label('mona_fax','ফ্যাক্স নম্বর: ',['class'=>'col-md-4 font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('mona_fax',$data->mona_fax,['class'=>'form-control number input-sm','placeholder'=>'Fax No.',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('mona_fax','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('monazzem_mobile_bd') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_mobile_bd','মোবাইল নম্বর (বাংলাদেশ): ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! Form::text('monazzem_mobile_bd',$data->monazzem_mobile_bd,['class'=>'form-control mobile_number_validation required input-sm','placeholder'=>'Monazzem mobile in Bangladesh.',
                            'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('monazzem_mobile_bd','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('monazzem_mobile_sa') ? 'has-error' : ''}}">
                        {!! Form::label('monazzem_mobile_sa','মোবাইল নম্বর (সৌদি আরব): ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-3">
                            {!! Form::text('monazzem_mobile_sa', $data->monazzem_mobile_sa,['class'=>'form-control bnEng required input-sm','placeholder'=>'Monazzem mobile in Saudi Arab.',
                            'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('monazzem_mobile_sa','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                </div>


                <div class="col-md-12">
                    <div class="col-md-3">
                        <a href="{{ url('registration/monazzem/list-monazzem') }}">
                            {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                        </a> </div>
                    <div class="col-md-5">
                        {!! CommonFunction::showAuditLog($data->updated_at, $data->updated_by) !!}
                    </div>
                    <div class="col-md-2">
                        @if(ACL::getAccsessRight('monazzem','E'))
                        <button type="submit" class="btn btn-primary pull-right next">
                            <i class="fa fa-chevron-circle-right"></i>Save</button>
                        @endif
                    </div>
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
    $(document).ready(function () {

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

        $('.datepicker_dob').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: (mm + 1) + '/' + dd + '/' + (yyyy - 18),
            minDate: (mm + 1) + '/' + dd + '/' + (yyyy - 100)
        });
        var mona_dob = '<?php echo $monazzem_dob?>';
        $('#monazzem_dob').val(mona_dob);

        $('.datepicker_future').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: '12/31/' + (yyyy + 5),
            minDate: (mm + 1) + '/' + dd + '/' + (yyyy)
        });

        $("#monazzemForm").validate({
            errorPlacement: function () {
                return false;
            }
        });

        $('input:radio[name="fitra"]').click(function (e) {
//        e.preventDefault();
            if (this.checked && this.value == 'yes') {
                $('#mecca_2_div').removeClass('hidden');
                $('#mecca_house_2').addClass('required');
                $('#mec2_distance').addClass('required');
                $('#mec2_max_pilgrim').addClass('required');
            }
            else {
                $('#mecca_2_div').addClass('hidden');
                $('#mecca_house_2').removeClass('required');
                $('#mec2_distance').removeClass('required');
                $('#mec2_max_pilgrim').removeClass('required');
            }
        });
        $('input:radio[name="fitra"]').trigger('click');
    });

    $("#monazzem_passport").blur(function () {
        var passport_no = $(this).val().trim();
        var enc_monazzem_id = '<?php echo $id; ?>';
        if (passport_no != '') {
            $(this).after('<span class="loading_data">Loading...</span>');
            var self = $(this);
            if (passport_no.match('^[A-Z]{2}[0-9]{7}$') && passport_no.length == 9) {
                $.ajax({
                    type: "GET",
                    url: "<?php echo url(); ?>/registration/monazzem/check-passport_no",
                    data: {passport_no: passport_no,
                        enc_monazzem_id: enc_monazzem_id
                    },
                    success: function (res) {
                        if (res > 0) {
                            $('.btn-primary').attr("disabled", true);
                            $('.pss-error').html('The passport no has already been taken.');
                        } else {
                            $('.btn-primary').attr("disabled", false);
                            $('.pss-error').html('');
                        }
                        self.next().hide();
                    }
                });
            } else {
                self.next().hide();
                $('.pss-error').html('Valid passport number required!');
                $('.btn-primary').attr("disabled", true);
            }
        }
    }
    );
</script>

<style>
    input[type=radio] .error,  input[type=checkbox] .error{
        outline: 1px solid red
    }
</style>
@endsection <!--- footer script--->