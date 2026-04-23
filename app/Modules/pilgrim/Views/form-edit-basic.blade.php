@extends('layouts.admin')

@section('content')
    <?php
    $accessMode = ACL::getAccsessRight('pilgrim');
    if (!ACL::isAllowed($accessMode, 'E'))
        die('no access right!');
    ?>
    <section class="col-md-12">
        <div class="row">
            <!-- Horizontal Form -->
            <div class="panel panel-primary">
                <div class="panel-heading">
                    Edit Information of: <b>{!!$pilgrim->full_name_bangla!!}</b>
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
                    @if($pilgrim->payment_status == 0)
                        {!! Form::open(array('url' => 'pilgrim/update/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'pilgrim-registration-edit',
                        'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
                    @else
                        {!! Form::open(array('url' => 'pilgrim/update-paid/'.$id,'method' => 'post', 'class' => 'form-horizontal', 'id' => 'pilgrim-registration-edit',
                        'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
                    @endif

                    {!! Form::hidden('last_updated_at', Encryption::encodeId($pilgrim->updated_at)) !!}
                    {!! Form::hidden('last_updated_by', Encryption::encodeId($pilgrim->updated_by)) !!}
                    <div class="col-md-12">
                        <div class="col-md-6">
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

                                            <dt>Name in Bengali :</dt>
                                            <dd>{!!$pilgrim->full_name_bangla!!}</dd>
                                            <dt>Name in English :</dt>
                                            <dd>{!!$pilgrim->full_name_english!!}</dd>
                                            <dt>Father's Name :</dt>
                                            <dd>{!!$pilgrim->father_name!!}</dd>
                                            @if($pilgrim->national_id)
                                                <dt>National ID :</dt>
                                                <dd>{!!$pilgrim->national_id!!}</dd>
                                            @endif
                                            <dt>Gender :</dt>
                                            <dd>{!!$pilgrim->gender!!}</dd>
                                            <dt>Management :</dt>
                                            <dd>{!!$pilgrim->is_govt!!}</dd>
                                        </dl>
                                    </div>


                                    @if($pilgrim->payment_status ==0)
                                        <div class="form-group {{$errors->has('leader_id') ? 'has-error' : ''}}">
                                            {!! Form::label('leader_id','Group',['class'=>'col-md-4 control-label']) !!}
                                            <div class="col-md-8">
                                                {!! Form::select('leader_id', $leader, $pilgrim->group_id, ['class' => 'form-control input-sm']) !!}
                                                {!! $errors->first('leader_id','<span class="help-block">:message</span>') !!}
                                                <div id="leader_not_found"></div>
                                            </div>
                                        </div>
                                        <div class="form-group {{$errors->has('dependent_id') ? 'has-error' : ''}}">
                                            {!! Form::label('dependent_id', ($pilgrim->gender=='female') ? 'Maharam' : 'Depends on',['class'=>'col-md-4 control-label']) !!}
                                            @if(CommonFunction::age($pilgrim->birth_date) <= 18 or $pilgrim->gender == 'female')
                                                <div class="col-md-8">
                                                    {!! Form::select('dependent_id', [], $pilgrim->dependent_id, ['class' => 'form-control input-sm required', 'placeholder'=>'Select one','id'=>'dependent_id']) !!}
                                                    {!! $errors->first('dependent_id','<span class="help-block">:message</span>') !!}
                                                </div>
                                            @else
                                                <div class="col-md-8">
                                                    {!! Form::select('dependent_id', [], $pilgrim->dependent_id, ['class' => ($pilgrim->nationality2!='') ? 'form-control input-sm required' : 'form-control input-sm', 'placeholder'=>'Select one','id'=>'dependent_id']) !!}
                                                    {!! $errors->first('dependent_id','<span class="help-block">:message</span>') !!}
                                                </div>
                                            @endif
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
                                            {!! Form::select('occupation', $occupation, $pilgrim->occupation, ['class' => 'form-control']) !!}
                                            <span class="text-danger"></span>
                                            {!! $errors->first('occupation','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>
                                    <div class="form-group {{$errors->has('marital_status') ? 'has-error' : ''}}">
                                        {!! Form::label('marital_status','Marital Status',['class'=>'col-md-4 control-label']) !!}
                                        <div class="col-md-8">
                                            {!!  Form::select('marital_status', [''=>'Select One','Married'=>'Married','Unmarried'=>'Unmarried','Others'=>'Others'], $pilgrim->marital_status, ['class' => 'form-control required']) !!}
                                            <span class="text-danger"></span>
                                            {!! $errors->first('marital_status','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>
                                    <div class="form-group {{$errors->has('spouse_name') ? 'has-error' : ''}}" id="spouse_section" style="display: none;">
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

                        <div class="col-md-6">
                            <div class="panel panel-yellow">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Picture</h3>
                                </div>
                                <div class="panel-body" style="min-height: 441px;">
                                    <div class="row text-center">
                                        <div class="progress hidden pull-right" id="upload_progress"
                                             style="width: 50%;">
                                            <div class="progress-bar progress-bar-striped active" role="progressbar"
                                                 aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"
                                                 style="width: 100%">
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
                                                @if($pilgrim->payment_status ==0)
                                                    <input type="hidden" class="upload_flags" value="0">
                                                    {!! Form::file('picture',['class'=>'col-md-12', 'onchange' => "readURL(this);" , 'id' => 'picture','data-ref'=>''.Request::segment(3).'','data-type'=>'pilgrim','data-track_id'=>$pilgrim->tracking_no]) !!}
                                                    <button class="btn btn-xs btn-primary hidden change_btn"
                                                            type="button">Change
                                                    </button>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <br/>
                                            <span style="font-size: 12px;">
                                                <p class="text-info">{{ $image_config }}</p>
                                        </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="col-md-6">
                            <div class="panel panel-green">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Current Address</h3>
                                </div>
                                <div class="panel-body">

                                    <div class="form-group {{$errors->has('district') ? 'has-error' : ''}}">
                                        {!! Form::label('district','District',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::select('district', $district, $pilgrim->district, ['class' => 'form-control input-sm required district' , 'id'=>'district']) !!}
                                            {!! $errors->first('district','<span class="help-block">:message</span>') !!}
                                            {!! Form::hidden('hidden_district_2', $pilgrim->police_station, ['class' => 'hidden_district']) !!}
                                        </div>
                                    </div>

                                    <div class="form-group {{$errors->has('police_station') ? 'has-error' : ''}}">
                                        {!! Form::label('police_station','Police Station',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::select('police_station', [], $pilgrim->police_station, ['class' => 'form-control input-sm required police_station' ,
                                            'placeholder'=>'নির্বাচন করুন','id'=>'police_station']) !!}
                                            {!! $errors->first('police_station','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                    <div class="form-group {{$errors->has('village_ward') ? 'has-error' : ''}}">
                                        {!! Form::label('village_ward','Address',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::text('village_ward',$pilgrim->village_ward,['class'=>'form-control bnEng input-sm required',
                                            'placeholder'=>'Address  (Maximum 150 characters)', 'data-rule-maxlength'=>'150']) !!}
                                            {!! $errors->first('village_ward','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>
                                    <div class="form-group {{$errors->has('post_code') ? 'has-error' : ''}}">
                                        {!! Form::label('post_code','Post Code',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::text('post_code',$pilgrim->post_code, ['class' => 'form-control input-sm number required',
                                            'placeholder'=>'Post Code', 'data-rule-maxlength'=>'30']) !!}
                                            {!! $errors->first('post_code','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                    @if($pilgrim->payment_status == 0 &&  $pilgrim->identity == 'DOB')
                                        <div class="form-group col-sm-12">
                                            <label class="col-sm-10">
                                                <input type="checkbox" value="1" name="current_address"
                                                       class="current_address">
                                                Same as Current address
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 currentAddress" id="per_address_div">
                            <div class="panel panel-success">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Permanent Address </h3>
                                </div>
                                <div class="panel-body">
                                    <div class="form-group {{$errors->has('per_district') ? 'has-error' : ''}}">
                                        {!! Form::label('per_district','District',['class'=>'col-md-4 control-label']) !!}
                                        <div class="col-md-8">
                                            {!! Form::select('per_district', $district, $pilgrim->per_district, ['class' => 'form-control input-sm required district']) !!}
                                            {!! $errors->first('per_district','<span class="help-block">:message</span>') !!}
                                            {!! Form::hidden('hidden_district_1', $pilgrim->per_police_station, ['class' => 'hidden_district']) !!}
                                        </div>
                                    </div>

                                    <div class="form-group {{$errors->has('per_police_station') ? 'has-error' : ''}}">
                                        {!! Form::label('per_police_station','Police Station',['class'=>'col-md-4 control-label']) !!}
                                        <div class="col-md-8">
                                            {!! Form::select('per_police_station', [], $pilgrim->per_police_station, ['class' => 'form-control input-sm required police_station' ,
                                            'placeholder'=>'নির্বাচন করুন']) !!}
                                            {!! $errors->first('per_police_station','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                    <div class="form-group {{$errors->has('per_village_ward') ? 'has-error' : ''}}">
                                        {!! Form::label('per_village_ward','Address',['class'=>'col-md-4 control-label']) !!}
                                        <div class="col-md-8">
                                            {!! Form::text('per_village_ward',$pilgrim->per_village_ward,['class'=>'form-control input-sm bnEng required',
                                            'placeholder'=>'Address (Maximum 150 characters)', 'data-rule-maxlength'=>'150']) !!}
                                            {!! $errors->first('per_village_ward','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>
                                    <div class="form-group {{$errors->has('per_post_code') ? 'has-error' : ''}}">
                                        {!! Form::label('per_post_code','Post Code',['class'=>'col-md-4 control-label']) !!}
                                        <div class="col-md-8">
                                            {!! Form::text('per_post_code',$pilgrim->per_post_code, ['class' => 'form-control input-sm number required',
                                            'placeholder'=>'Post Code', 'data-rule-maxlength'=>'30']) !!}
                                            {!! $errors->first('per_post_code','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    $passMode = CommonFunction::passportMode(); ?>
                    @if($passMode === true)
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Passport Information (In English)
                                    </h3>
                                </div>
                                <div class="panel-body">
                                    <div class="form-group {{$errors->has('passport_no') ? 'has-error' : ''}}">
                                        {!! Form::label('passport_no','Passport No.',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::text('passport_no',$pilgrim->passport_no, ['data-rule-maxlength'=>'20',
                                            'class' => 'form-control input-sm required']) !!}
                                            {!! $errors->first('passport_no','<span class="help-block">:message</span>') !!}
                                            <p class="text-danger pss-error"></p>
                                        </div>
                                    </div>
                                    <div class="form-group {{$errors->has('pass_type') ? 'has-error' : ''}}">
                                        {!! Form::label('pass_type','Passport Type',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::select('pass_type', $passport_type, $pilgrim->pass_type, ['class' => 'form-control input-sm ']) !!}
                                            {!! $errors->first('pass_type','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                    <div class="form-group {{$errors->has('pass_issue_date') ? 'has-error' : ''}}">
                                        {!! Form::label('pass_issue_date','Date of Issue',['class'=>'col-md-5 control-label']) !!}
                                        <div class=" col-md-7">
                                            <div class="pass_issue_date input-group date col-md-7">
                                                <?php $issue_date = ($pilgrim->pass_issue_date == '') ? '' : CommonFunction::changeDateFormat($pilgrim->pass_issue_date); ?>
                                                {!! Form::text('pass_issue_date',  $issue_date, ['class' => 'form-control  input-sm ']) !!}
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
                                            <div class="pass_exp_date  input-group date col-md-7">
                                                <?php
                                                $exp_date = ($pilgrim->pass_exp_date == null || $pilgrim->pass_exp_date == 0) ? null : CommonFunction::changeDateFormat($pilgrim->pass_exp_date);
                                                ?>
                                                {!! Form::text('pass_exp_date', $exp_date, ['class' => 'form-control input-sm required']) !!}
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
                                            {!! Form::select('pass_issue_place_id', $passport_issue_places, $pilgrim->pass_issue_place_id, ['placeholder'=> 'Select One', 'class' => 'form-control input-sm pass_district required']) !!}
                                            {!! $errors->first('pass_issue_place_id','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                    <div class="form-group {{$errors->has('pass_district') ? 'has-error' : ''}}">
                                        {!! Form::label('pass_district','District',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::select('pass_district', $district_eng, $pilgrim->pass_district, ['class' => 'form-control input-sm pass_district required']) !!}
                                            {!! $errors->first('pass_district','<span class="help-block">:message</span>') !!}
                                            {!! Form::hidden('hidden_district_3', $pilgrim->pass_thana, ['class' => 'hidden_district']) !!}
                                        </div>
                                    </div>

                                    <div class="form-group {{$errors->has('pass_thana') ? 'has-error' : ''}}">
                                        {!! Form::label('pass_thana','Police Station',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::select('pass_thana', [], $pilgrim->pass_thana, ['class' => 'form-control input-sm police_station required' ,
                                            'placeholder'=>'নির্বাচন করুন','id'=>'pass_thana']) !!}
                                            {!! $errors->first('pass_thana','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                    <div class="form-group {{$errors->has('pass_village') ? 'has-error' : ''}}">
                                        {!! Form::label('pass_village','Address',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::text('pass_village',$pilgrim->pass_village,['class'=>'form-control engOnly input-sm required',
                                            'placeholder'=>'Address  (Maximum 150 characters)', 'data-rule-maxlength'=>'150']) !!}
                                            {!! $errors->first('pass_village','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                    <div class="form-group {{$errors->has('pass_post_code') ? 'has-error' : ''}}">
                                        {!! Form::label('pass_post_code','Post Code',['class'=>'col-md-5 control-label']) !!}
                                        <div class="col-md-7">
                                            {!! Form::text('pass_post_code',$pilgrim->pass_post_code, ['class' => 'form-control input-sm number required',
                                            'placeholder'=>'Post Code', 'data-rule-maxlength'=>'30']) !!}
                                            {!! $errors->first('pass_post_code','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="panel-footer">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ url('/pilgrim-profile/'.$id) }}">
                            {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                        </a>
                    </div>
                    <div class="col-md-7">

                        {!! CommonFunction::showAuditLog($pilgrim->updated_at, $pilgrim->updated_by) !!}
                    </div>
                    @if(ACL::getAccsessRight('pilgrim','E'))
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Save
                            </button>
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

        $("#passport_no").blur(function () {
                    var passport_no = $(this).val().trim();
                    var enc_pilgrim_id = '<?php echo $id; ?>';
                    $('.pss-error').html('');
                    var self = $(this);
                    if (passport_no != '') {
                        $(this).after('<span class="loading_data">Loading...</span>');
//                        if (passport_no.match('^[A-Z]{2}[0-9]{7}$') && passport_no.length == 9) {
                            $.ajax({
                                type: "GET",
                                dataType: "json",
                                url: "<?php echo url(); ?>/pilgrim/check-passport_no",
                                data: {
                                    passport_no: passport_no,
                                    enc_pilgrim_id: enc_pilgrim_id
                                },
                                success: function (res) {
                                console.log(res);
                                    if(res.responseCode==1){
                                        if (res.count> 0) {
                                            $('.pss-error').html('The passport no has already been taken.');
                                        }
                                    }else{
                                        $('.pss-error').html(res.message);
                                    }
                                    self.next().hide();
                                }
                            });
//                        }else {
//                            self.next().hide();
//                            $('.pss-error').html('Valid passport number required!');
//                        }
                        }
                }
        );

        $("#leader_id").change(function () {
                    $(this).parent().find('.loading_data').hide();
                    var self = $(this);
                    var group_id = $(this).val();
                    var app_id = '<?php echo Request::segment(3); ?>';
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/pilgrim/check-leadership",
                        data: {group_id: group_id, app_id: app_id},
                        success: function (res) {
                            if (res > 0) {
                                $('#leader_id option').prop("selected", false);
                                $('#leader_id option[value="{{ $pilgrim->group_id }}"]').prop("selected", true);
                                $('.cs-error').html('Assigned as a group leader!');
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
                                    if (response.data.length == 0) {
                                        $('#leader_not_found').html("Leader not found for this selected group.");
                                    }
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
                            url: "<?php echo url(); ?>/settings/get-police-stations",
                            data: {
                                districtId: districtId,
                                lang: 'en'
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
                            $('.pass_exp_date').datetimepicker({
                                viewMode: 'years',
                                format: 'DD-MMM-YYYY',
                                maxDate: '12/31/' + (yyyy + 6),
                                minDate: (mm + 1) + '/' + dd + '/' + (yyyy)
                            });

                            $("#marital_status").on('change',function(){
                                var marital_status = $(this).val();
                                if(marital_status==='Married'){
                                    $("#spouse_section").show();
                                }else{
                                    $("#spouse_section").hide();
                                }
                            });

                            $("#marital_status").trigger('change');

                        });
    </script>
@endsection <!--- footer script--->
