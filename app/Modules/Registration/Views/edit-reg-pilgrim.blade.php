@extends('layouts.admin')

@section('content')

<style>
    .dl-horizontal dt{
        width: 175px;
    }
    .dl-horizontal dd {
        margin-left: 190px;
    }
</style>

<?php

use Carbon\Carbon;

$accessMode = ACL::getAccsessRight('reg-application');
if (!ACL::isAllowed($accessMode, 'E'))
    die('no access right!');
?>
<section class="col-md-12">
    <div class="row">
        <!-- Horizontal Form -->
        <div class="panel panel-primary">
            <div class="panel-heading">
                Update information of: <b>{!!$pilgrim->tracking_no!!}</b>
            </div><!-- /.panel-heading -->

            <div class="panel-body">
                {{--<div class="alert alert-danger">--}}
                {{--<ul>--}}
                {{--@foreach ($errors->all() as $error)--}}
                {{--<li>{{ $error }}</li>--}}
                {{--@endforeach--}}
                {{--</ul>--}}
                {{--</div>--}}
                {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
                {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

                <!-- form start -->
                {!! Form::open(array('url' => 'registration/application/update-reg-data/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'pilgrim-registration-edit',
                'enctype' =>'multipart/form-data', 'files' => 'true')) !!}

                {!! Form::hidden('last_updated_at', Encryption::encodeId($pilgrim->updated_at)) !!}
                {!! Form::hidden('last_updated_by', Encryption::encodeId($pilgrim->updated_by)) !!}
                <div class="col-md-12">
                    <div class="col-md-7">
                        <div class="panel panel-green">
                            <div class="panel-heading">
                                <h3 class="panel-title">Personal Information </h3>
                            </div>
                            <div class="panel-body">

                                <div class="col-md-12">
                                    <dl class="dl-horizontal">
                                        <dt>Tracking no :</dt>
                                        <dd><b>{{ $pilgrim->tracking_no }}</b></dd>
                                        <dt>Date of Birth :</dt>
                                        <dd>
                                            <?php $dob = (CommonFunction::changeDateFormat($pilgrim->birth_date) == '') ? $pilgrim->birth_date : CommonFunction::changeDateFormat($pilgrim->birth_date); ?>
                                            <b>{{ $dob }}</b>
                                            <br/>
                                        </dd>

                                        @if($pilgrim->national_id)
                                        <dt>National ID :</dt>
                                        <dd>
                                            {!!$pilgrim->national_id!!}
                                        </dd>
                                        <br/>
                                        @endif {{-- cheking NID --}}
                                            @if($pilgrim->identity=='NID')
                                            <div class="panel panel-default">
                                            <div class="panel-heading" style="background-color: #d9edf7;border-color: #bce8f1;color:black;">
                                                <h3 class="panel-title">Re-validation of NID</h3>
                                            </div>
                                            <div class="panel-body">
                                            <div class="col-sm-7">
                                            <label>Enter first four digit of NID: </label>
                                                <input type="text" id="re_NID" placeholder="Four digit" class="form-control" style="width: 45% !important;float:left;" maxlength="4" value="<?php echo substr($pilgrim->national_id,0,4);?>">
                                                <b style="line-height: 32px;">&nbsp;{!! (strlen($pilgrim->national_id)==17)?substr($pilgrim->national_id,4,13):$pilgrim->national_id !!}</b>
                                            </div>
                                            <div class="col-sm-5">
                                            <label>DOB: </label>
                                            <div class="re_dob input-group date">
                                            <?php $prev_birth_date = CommonFunction::changeDateFormat($pilgrim->birth_date);?>
                                                {!! Form::text('re_dob', $prev_birth_date, ['class' => 're_dob form-control input-sm','id'=>'re_DOB']) !!}
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                            </div>
                                            <div class="row">
                                            <div class="col-sm-11 col-sm-offset-1" style="margin-top: 8px !important;padding-top:10px">
                                                <button id="re_validate_nid" type="button" class="btn btn-primary btn-xs">Re-Validate NID</button>
                                                <span class="re-validate-nid text-green">
                                                    <?php
                                                    if ($pilgrim->is_revalidated_nid == 1) {
                                                        echo "<b>Last re-validated " . Carbon::createFromFormat('Y-m-d H:i:s', $pilgrim->revalidate_at)->diffForHumans() . "</b>";
                                                    }
                                                    ?>
                                                </span>
                                            </div>
                                                </div>
                                            </div>
                                            </div>
                                            @endif

                                        <dt>Name in Bengali :</dt>
                                        <dd>{!!$pilgrim->full_name_bangla!!}</dd>
                                        <dt>Name in English :</dt>
                                        <dd>{!!$pilgrim->full_name_english!!}</dd>
                                        <dt>Father's Name (Bangla) :</dt>
                                        <dd>{!!$pilgrim->father_name!!}</dd>
                                        <dt>Mother's Name (Bangla) :</dt>
                                        <dd>{!!$pilgrim->mother_name!!}</dd>
                                        <dt>Father's Name :<br/>
                                        <span style="font-size: 9px; color: grey"> [In English according to Passport]</span> </dt>
                                        <dd>
                                            <div class="form-group {{$errors->has('father_name') ? 'has-error' : ''}}">
                                                <div class="col-md-12">
                                                    {!! Form::text('father_name',$pilgrim->father_name_english,['class'=>'form-control input-sm required',
                                                    'placeholder'=>'Father Name']) !!}
                                                    {!! $errors->first('father_name','<span class="help-block">:message</span>') !!}
                                                </div>
                                            </div>
                                        </dd>
                                        <dt>Mother's Name :<br/>
                                        <span style="font-size: 9px; color: grey"> [In English according to Passport]</span>
                                        </dt>
                                        <dd>
                                            <div class="form-group {{$errors->has('mother_name') ? 'has-error' : ''}}">
                                                <div class="col-md-12">
                                                    {!! Form::text('mother_name',$pilgrim->mother_name_english,['class'=>'form-control input-sm required',
                                                    'placeholder'=>'Mother Name']) !!}
                                                    {!! $errors->first('mother_name','<span class="help-block">:message</span>') !!}
                                                </div>
                                            </div>
                                        </dd>
                                        <dt>Gender :</dt>
                                        <dd>{!!$pilgrim->gender!!}</dd>
                                        <dt>Management :</dt>
                                        <dd>{!!$pilgrim->is_govt!!}</dd>
                                    </dl>
                                </div>
                                <?php
                                $age = Carbon::createFromFormat('Y-m-d', $pilgrim->birth_date)->diffInYears();
                                ?>
                                @if($age < 18 or $pilgrim->gender == 'female')
                                    <?php
                                    if ($pilgrim->gender == 'female') {
                                        $maharam_caption = 'Maharam';
                                    } else {
                                        $maharam_caption = 'Guardian';
                                    }
                                    ?>
                                    <div class="form-group {{$errors->has('dependent_id') ? 'has-error' : ''}}">
                                        {!! Form::label('maharam',$maharam_caption,['class'=>'col-md-4 control-label']) !!}
                                        <div class="col-md-8">
                                            <div class="col-md-12 input-group custom-search-form">
                                                <input name="maharam_tracking_no" type="text" class="form-control input-sm engOnly required" placeholder="Enter Maharam tracking no" id="maharam_tracking_no" value="{{ $pilgrim->maharam_tracking_no }}">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-sm btn-default" type="button" id="search_maharam_btn">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="text-danger" id="maharam_error"></span>                                          {{--'placeholder'=>'Enter Mahram tracking no']) !!}--}}
                                            <span class="text-info" id="maharam_name">
                                            @if($pilgrim->maharam_name!=null)
                                                {!! 'Full Name: <b>'.$pilgrim->maharam_name.'</b>' !!}
                                            @endif
                                            </span>
                                            <input type="hidden" id="maharamID" name="maharamID" value="{{ Encryption::encodeId($pilgrim->maharamID) }}">
                                            {!! $errors->first('maharam','<span class="help-block">:message</span>') !!}
                                        </div>
                                     </div>
                                    <div class="form-group {{$errors->has('maharam_relation') ? 'has-error' : ''}}">
                                        {!! Form::label('maharam_relation','Relationship',['class'=>'col-md-4 control-label']) !!}
                                        <div class="col-md-8">
                                            {!! Form::select('maharam_relation', $maharam_relationship, $pilgrim->maharam_relation, ['class' => 'form-control required']) !!}
                                            <span class="text-danger"></span>
                                            {!! $errors->first('maharam_relation','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group {{$errors->has('mobile') ? 'has-error' : ''}}">
                                    {!! Form::label('mobile','Mobile',['class'=>'col-md-4 control-label']) !!}
                                    <div class="col-md-8">
                                        {!! Form::text('mobile',$pilgrim->mobile,['class'=>'form-control input-sm required mobile_number_validation',
                                        'placeholder'=>'Mobile', 'data-rule-maxlength'=>'14']) !!}
                                        <span class="text-danger mobile_number_error"></span>
                                        {!! $errors->first('mobile','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="form-group {{$errors->has('occupation') ? 'has-error' : ''}}">
                                    {!! Form::label('occupation','Occupation',['class'=>'col-md-4 control-label']) !!}
                                    <div class="col-md-8">
                                        {!! Form::select('occupation', $occupation, $pilgrim->occupation, ['class' => 'form-control required']) !!}
                                        <span class="text-danger"></span>
                                        {!! $errors->first('occupation','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="form-group {{$errors->has('marital_status') ? 'has-error' : ''}}">
                                    {!! Form::label('marital_status','Marital Status',['class'=>'col-md-4 control-label']) !!}
                                    <div class="col-md-8">
                                        {!!  Form::select('marital_status', [''=>'Select One','Married'=>'Married','Unmarried'=>'Unmarried','Others'=>'Others'], $pilgrim->marital_status, ['class' => 'form-control required','id'=>'marital_status_check']) !!}
                                        <span class="text-danger"></span>
                                        {!! $errors->first('marital_status','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <?php
                                $display = (strtolower($pilgrim->marital_status) == "married") ? 'block' : 'none';
                                ?>
                                <div class="form-group {{$errors->has('spouse_name') ? 'has-error' : ''}}" id="spouse_section" style="display: {{ $display }}">
                                    {!! Form::label('spouse_name','Spouse Name',['class'=>'col-md-4 control-label']) !!}
                                    <div class="col-md-8">
                                        {!! Form::text('spouse_name',$pilgrim->spouse_name,['class'=>'form-control input-sm required bnEng',
                                        'placeholder'=>'Spouse Name']) !!}
                                        <span class="text-danger"></span>
                                        {!! $errors->first('spouse_name','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="panel panel-yellow">
                            <div class="panel-heading">
                                <h3 class="panel-title">Picture</h3>
                            </div>
                            <div class="panel-body">
                                <div class="row text-center">
                                    <div class="progress hidden pull-right" id="upload_progress" style="width: 50%;">
                                        <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    {!! '<img src="' . $profile_pic . '" class="profile-user-img img-responsive img-circle"  alt="Profile Picture" id="uploaded_pic"  width="200"/>' !!}
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <div class="col-md-4"></div>
                                        <div class="col-md-8">
                                            <div id="pilgrim_err" style="color: red;"></div>
                                            <br/>
                                            <input type="hidden" class="upload_flags" value="0">
                                            {!! Form::file('picture',['class'=>'col-md-12', 'onchange' => "readURL(this);" , 'id' => 'picture','data-ref'=>''.Request::segment(4).'','data-type'=>'pilgrim','data-track_id'=>$pilgrim->tracking_no]) !!}
                                            <button class="btn btn-xs btn-primary hidden change_btn" type="button">Change</button>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <br/>
                                        <span style="font-size: 12px; color: grey">
                                            {{ $image_config }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                $passMode = CommonFunction::passportMode();
                if ($passMode === true)
                    $requiredPassInfo = 'required';
                else
                    $requiredPassInfo = '';
                ?>
                <div class="col-md-12">
                    <div class="col-md-7">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <h3 class="panel-title">Passport Information (In English)</h3>
                            </div>
                            <div class="panel-body">
                                <div class="form-group {{$errors->has('pass_type') ? 'has-error' : ''}}">
                                    {!! Form::label('pass_type','Passport Type',['class'=>'col-md-5 control-label']) !!}
                                    <div class="col-md-7">
                                        {!! Form::select('pass_type', $passport_type, $pilgrim->pass_type, ['class' => 'form-control input-sm required '.$requiredPassInfo]) !!}
                                        {!! $errors->first('pass_type','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="form-group {{$errors->has('passport_no') ? 'has-error' : ''}}">
                                    {!! Form::label('passport_no','Passport No.',['class'=>'col-md-5 control-label']) !!}
                                    <div class="col-md-7">
                                        {!! Form::text('passport_no',$pilgrim->passport_no, ['data-rule-maxlength'=>'20', 'placeholder' => 'Passport No.',
                                        'class' => 'form-control input-sm '.$requiredPassInfo]) !!}
                                        {!! $errors->first('passport_no','<span class="help-block">:message</span>') !!}
                                        <p class="text-danger pss-error"></p>
                                    </div>
                                </div>

                                <div class="form-group {{$errors->has('pass_issue_date') ? 'has-error' : ''}}">
                                    {!! Form::label('pass_issue_date','Date of Issue',['class'=>'col-md-5 control-label']) !!}
                                    <div class=" col-md-7">
                                        <div class="pass_issue_date input-group date col-md-7">
                                            <?php $issue_date = ($pilgrim->pass_issue_date == '') ? '' : CommonFunction::changeDateFormat($pilgrim->pass_issue_date); ?>
                                            {!! Form::text('pass_issue_date',  $issue_date, ['class' => 'form-control  input-sm '.$requiredPassInfo]) !!}
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                            {!! $errors->first('pass_issue_date','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group {{$errors->has('pass_exp_date') ? 'has-error' : ''}}">
                                    {!! Form::label('pass_exp_date','Date of Expiry',['class'=>'col-md-5 control-label']) !!}
                                    <div class="col-md-7">
                                        <div class="pass_exp_date2 input-group date col-md-7">
                                            <?php
                                            $exp_date = ($pilgrim->pass_exp_date == null) ? null : CommonFunction::changeDateFormat($pilgrim->pass_exp_date);
                                            ?>
                                            {!! Form::text('pass_exp_date', $exp_date, ['class' => 'pass_exp_date2 form-control input-sm '.$requiredPassInfo]) !!}
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                            {!! $errors->first('pass_exp_date','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group {{$errors->has('pass_issue_place_id') ? 'has-error' : ''}}">
                                    {!! Form::label('pass_issue_place','Place of Passport Issue',['class'=>'col-md-5 control-label']) !!}
                                    <div class="col-md-7">
                                        {!! Form::select('pass_issue_place_id', $passport_issue_places, $pilgrim->pass_issue_place_id, ['placeholder'=> 'Select One', 'class' => 'form-control input-sm pass_district '.$requiredPassInfo]) !!}
                                        {!! $errors->first('pass_issue_place_id','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <br/>
                                    <h5><b>স্থায়ী ঠিকানা (পাসপোর্ট অনুযায়ী) :</b> </h5>
                                    <hr/>
                                </div>

                                <div class="form-group {{$errors->has('pass_district') ? 'has-error' : ''}}">
                                    {!! Form::label('pass_district','District',['class'=>'col-md-5 control-label']) !!}
                                    <div class="col-md-7">
                                        {!! Form::select('pass_district', $district_eng, $pilgrim->pass_district, ['class' => 'form-control input-sm pass_district '.$requiredPassInfo]) !!}
                                        {!! $errors->first('pass_district','<span class="help-block">:message</span>') !!}
                                        {!! Form::hidden('hidden_district_3', $pilgrim->pass_thana, ['class' => 'hidden_district']) !!}
                                    </div>
                                </div>

                                <div class="form-group {{$errors->has('pass_thana') ? 'has-error' : ''}}">
                                    {!! Form::label('pass_thana','Police Station',['class'=>'col-md-5 control-label']) !!}
                                    <div class="col-md-7">
                                        {!! Form::select('pass_thana', [], $pilgrim->pass_thana, ['class' => 'form-control input-sm police_station '.$requiredPassInfo ,
                                        'placeholder'=>'নির্বাচন করুন','id'=>'pass_thana']) !!}
                                        {!! $errors->first('pass_thana','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>


                                <div class="form-group {{$errors->has('pass_village') ? 'has-error' : ''}}">
                                    {!! Form::label('pass_village','Address',['class'=>'col-md-5 control-label']) !!}
                                    <div class="col-md-7">
                                        {!! Form::text('pass_village',$pilgrim->pass_village,['class'=>'form-control bnEng input-sm '.$requiredPassInfo,
                                        'placeholder'=>'Address  (Maximum 150 characters)', 'data-rule-maxlength'=>'150']) !!}
                                        {!! $errors->first('pass_village','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>

                                <div class="form-group {{$errors->has('pass_post_code') ? 'has-error' : ''}}">
                                    {!! Form::label('pass_post_code','Post Code',['class'=>'col-md-5 control-label']) !!}
                                    <div class="col-md-7">
                                        {!! Form::text('pass_post_code',$pilgrim->pass_post_code, ['class' => 'form-control input-sm number '.$requiredPassInfo,
                                        'placeholder'=>'Post Code', 'data-rule-maxlength'=>'30']) !!}
                                        {!! $errors->first('pass_post_code','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-footer">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('/registration/application/view/'.$id) }}">
                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                </div>
                <div class="col-md-7">

                    {!! CommonFunction::showAuditLog($pilgrim->updated_at, $pilgrim->updated_by) !!}
                </div>
                @if(ACL::getAccsessRight('reg-application','E'))
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Update</button>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
{!! Form::close() !!}<!-- /.form end -->
</div>
</section>
@endsection


@section('footer-script')
<script>
    $("#leader_id").change(function () {
        $(this).parent().find('.loading_data').hide();
        var self = $(this);
        //alert("hi");
        var group_id = $(this).val();
        var app_id = '<?php echo Request::segment(3); ?>';
        $.ajax({
            type: "GET",
            url: "<?php echo url(); ?>/pilgrim/check-leadership",
            data: {group_id: group_id, app_id: app_id},
            success: function (res) {
                if (res > 0) {
                    $('#leader_id option').prop("selected", false);
//                            $('#leader_id').attr("disabled", true);
                    $('#leader_id option[value="{{ $pilgrim->group_id }}"]').prop("selected", true);
                    $('.cs-error').html('Assigned as a group leader!');
                } else {
//                            $('#leader_id').attr("disabled", false);
                    // self.next().show();
                }
                $(this).parent().find('.loading_data').hide();


            }
        });
    }
    );

    $(document).ready(
            function () {
                $("#pilgrim-registration-edit").validate({
                    errorPlacement: function () {
                        return false;
                    }
                });
                $('.current_address').on('click', function () {
                    if ($('.current_address:checked').val()) {
                        $(".currentAddress").hide();
                    } else {
                        $(".currentAddress").show();
                    }
                });
                $("#leader_id").change(function () {
                    $(this).parent().find('.loading_data').hide();
                    var group_id = $(this).val();
                    var pilgrimId = '<?php echo $pilgrim->id; ?>';
                    var self = $(this);
                    if (group_id.length) {
                        $(this).after('<span class="loading_data">Loading...</span>');
                        $.ajax({
                            type: "GET",
                            url: "<?php echo url(); ?>/pilgrim/get-dependent-pilgrim",
                            data: {groupId: group_id, pilgrimId: pilgrimId},
                            success: function (response) {
//                                console.log(response);
                                var option = '<option value="">Select One</option>';
                                if (response.responseCode == 1) {
                                    $.each(response.data, function (id, value) {
                                        if (id == '{{ $pilgrim->dependent_id }}') {
                                            option += '<option value="' + id + '" selected>' + value + '</option>';
                                        } else {
                                            option += '<option value="' + id + '">' + value + '</option>';
                                        }
                                    });
                                }
                                $("#dependent_id").html(option);
                                self.next().hide();
                            }
                        });
                    }
                });

                $("#leader_id").trigger('change');

                $(".district").change(function () {
//                        $('.loading_data')
                    $(this).after('<span class="loading_data">Loading...</span>');
                    var districtId = $(this).val();
                    var self = $(this);
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/settings/get-police-stations",
                        data: {
                            districtId: districtId
                        },
                        success: function (response) {
                            var option = '<option value="">Select One</option>';
                            if (response.responseCode == 1) {
                                $.each(response.data, function (id, value) {
                                    var selected = self.parent().find('.hidden_district').val() == value ? 'selected = "selected"' : '';
                                    option += '<option value="' + value + '" ' + selected + '>' + value + '</option>';
                                });
                            }
                            $(self).parent().parent().parent().find(".police_station").html(option);
                            $(self).next().hide();
                        }
                    });
                });
                $(".district").trigger('change');

                $("#pass_district").change(function () {
                    $(this).after('<span class="loading_data">Loading...</span>');
                    var districtId = $(this).val();
                    var self = $(this);
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/settings/get-police-stations-with-id",
                        data: {
                            districtId: districtId,
                            lang: 'en'
                        },
                        success: function (response) {
                            var option = '<option value="">Select One</option>';
                            if (response.responseCode == 1) {
                                $.each(response.data, function (id, value) {
                                    var selected = self.parent().find('.hidden_district').val() == id ? 'selected = "selected"' : '';
                                    option += '<option value="' + id + '" ' + selected + '>' + value + '</option>';
                                });
                            }
                            $(self).parent().parent().parent().find(".police_station").html(option);
                            $(self).next().hide();
                        }
                    });
                });
                $("#pass_district").trigger('change');
                $("#per_police_station").trigger('change');
            });



    $(document).ready(function () {
        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = today.getMonth();
        var dd = today.getDate();
        $('.pass_issue_date').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: (new Date()),
            minDate: '01/01/' + (yyyy - 6)
        });
<?php $startDate = (!empty($season_info->pass_expire_date) ? Carbon::parse($season_info->pass_expire_date)->format('d-M-Y') : '') ?>

        {{--var min = "{{Carbon::parse($season_info->pass_expire_date)->format('F d, Y')}}"; --}}
        $('.pass_exp_date2').datetimepicker({
            viewMode: 'months',
                    format: 'DD-MMM-YYYY',
//            maxDate: new Date('01/01/' + (yyyy + 6))
//            minDate: new Date(min)
        });
        // for re-enter DOB
         $('.re_dob').datetimepicker({
             viewMode: 'months',
                     format: 'DD-MMM-YYYY',
    //            maxDate: new Date('01/01/' + (yyyy + 6))
    //            minDate: new Date(min)
         });
        {{--$('.pass_exp_date2').val('{{$exp_date}}'); --}}
    });
            $(function () {
                $("#marital_status_check").on('change',function(){
                    var marital_status = $(this).val();
                    if(marital_status==='Married'){
                        $("#spouse_section").show();
                    }else{
                        $("#spouse_section").hide();
                    }
                });
                $("#marital_status_check").trigger('change');

                $('#maharam_tracking_no').on('blur', function () {
                    $("#search_maharam_btn").trigger('click');
                });
                $("#search_maharam_btn").on('click', function () {
                    var maharam_tracking_no = $('#maharam_tracking_no').val().trim();
                    $("#maharam_error").html('loading...');
                    if (maharam_tracking_no == '') {
                        $("#maharam_error").html('Please enter maharam tracking no');
                    } else {
                        $.ajax({
                            type: "GET",
                            url: "<?php echo url(); ?>/registration/application/ajax/search-maharam-by-tracking-no",
                            data: {
                                maharam_tracking_no: maharam_tracking_no
                            },
                            success: function (response) {
                                if (response.responseCode == 1) {
                                    $("#maharam_name").html(response.data.pilgrim_name);
                                    $("#maharamID").val(response.data.pilgrimID);
                                    $("#maharam_error").html('');
                                } else if (response.responseCode == 0) {
                                    $("#maharam_error").html(response.data);
                                    $("#maharam_name").html('');
                                    $("#maharamID").val('');
                                }
                                $(self).parent().parent().parent().find(".police_station").html(option);
                                $(self).next().hide();
                            }
                        });
                    }
                });
                function checkNID() {
                    var re_validate_response = $(".re-validate-nid");
                    var tracking_no = "{{Encryption::encodeId($pilgrim->tracking_no)}}";
                    var re_nid = $("#re_NID").val();
                    var re_dob = $("#re_DOB").val();

                    if(re_nid.trim()=='' || re_dob.trim()==''){
                        alert("Please enter valid NID and DOB");
                    }else if(re_nid.length!=4){
                      alert("Please enter first four digits of NID");
                    }else{
                        re_validate_response.html('<b>Please wait..</b>');
                        $("#re_validate_nid").prop('disabled', true);
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/registration/application/ajax/re-validate-nid",
                        data: {
                            tracking_no: tracking_no,
                            re_nid:re_nid,
                            re_dob:re_dob
                        },
                        success: function (response) {
                            if (response.responseCode == 1) {
                                re_validate_response.html('<span class="text-success"><b>'+response.flash_msg+'</b></span>');
                                window.location.reload();
                            }
                            else if (response.responseCode == -1) {
                                re_validate_response.html('<span class="text-info"><b>'+response.flash_msg+'</b></span>');
                                myVar = setTimeout(checkNID, 5000);
                            }
                            else if (response.responseCode == -9) {
                                re_validate_response.html('<span class="text-info"><b>'+response.flash_msg+'</b></span>');
                                $("#re_validate_nid").prop('disabled', false);
                               // myVar = setTimeout(checkNID, 5000);
                            }
                             else if (response.responseCode == -5) {
                                $("#re_validate_nid").prop('disabled', false);
                                 re_validate_response.html('<span class="text-info"><b>'+response.flash_msg+'</b></span>');
                             }
                             else if (response.responseCode == 0) {
                                re_validate_response.html('<span class="text-info"><b>'+response.flash_msg+'</b></span>');
                                myVar = setTimeout(checkNID, 5000);
                            } else {
                                myVar = setTimeout(checkNID, 5000);
                                re_validate_response.html('<span class="text-info"><b>'+response.flash_msg+'</b></span>');
                            }
                        }
                    });
                    }
                }
                $("#re_validate_nid").on('click', function () {
                    checkNID();
                })
            });
</script>
@endsection <!--- footer script--->
