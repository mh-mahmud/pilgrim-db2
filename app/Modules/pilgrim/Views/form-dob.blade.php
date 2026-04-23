@extends('layouts.admin')

{{--Pilgrim Registration For Children (Under 18 Years Old)--}}


{{--@section('page_heading',trans('messages.pilgrim_dob'))--}}


@section('content')

<?php
$accessMode = ACL::getAccsessRight('pilgrim');
if (!ACL::isAllowed($accessMode, 'V'))
    die('no access right!');

$objRequest = Encryption::decode($object);
$objRequest = json_decode($objRequest);
?>
<section class="col-md-12">
    <div class="row">

        <!-- Horizontal Form -->
        <div class="panel panel-primary">
            <div class="panel-heading">
                @if($objRequest->nationality_type != 'Bangladeshi')
                <b> Non-Resident Bangladeshi ({{$objRequest->nationality}})</b>
                @else
                <b> New Pilgrim Registration</b> (Under 18 years age)
                @endif
                @include('partials.fonts')
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="col-md-12">
                    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
                    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}


                    {!! Form::open(array('url' => 'pilgrim/pilgrim-reg-dob','method' => 'patch', 'class' => 'form-horizontal', 'id' => 'pilgrim_registration',
                    'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
                    {!! Form::hidden('object',$object) !!}


                    <div class="box-body">
                        <div class="col-md-6">
                            <div class="form-group {{$errors->has('birth_certificate_id') ? 'has-error' : ''}}">
                                {!! Form::label('birth_certificate_id','Birth Registration Number',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::label('birth_certificate_text', $objRequest->birth_id, ['class'=>'col-md-5 control-label']) !!}
                                </div>
                            </div>

                            <div class="form-group {{$errors->has('birth_date') ? 'has-error' : ''}}">
                                {!! Form::label('birth_date','Date of Birth',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('birth_date',$objRequest->dob,['class'=>'form-control required','readonly']) !!}
                                    {!! $errors->first('birth_date','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            @if($objRequest->is_group != '0')
                            <div class="form-group {{$errors->has('leader_id') ? 'has-error' : ''}}">
                                {!! Form::label('leader_id','Group',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::select('leader_id',$leader, $objRequest->leader_id, ['class' => 'form-control required']) !!}
                                    {!! $errors->first('leader_id','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                            @endif

                            <div class="form-group {{$errors->has('full_name_bangla') ? 'has-error' : ''}}">
                                {!! Form::label('full_name_bangla','Name in Bengali',['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('full_name_bangla','' ,['class'=>'form-control bnEng textOnly required font-text','placeholder'=>'Full Name in Bengali',
                                    'data-rule-maxlength'=>'255']) !!}
                                    {!! $errors->first('full_name_bangla','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group {{$errors->has('full_name_english') ? 'has-error' : ''}}">
                                {!! Form::label('full_name_english','Name in English',['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('full_name_english','',['class'=>'form-control required','placeholder'=>'Full Name in English', 'data-rule-maxlength'=>'70']) !!}
                                    {!! $errors->first('full_name_english','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group {{$errors->has('father_name') ? 'has-error' : ''}}">
                                {!! Form::label('father_name',"Father’s Name in Bengali", ['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('father_name','',['class'=>'form-control bnEng required font-text','placeholder'=>"Father's Name", 'data-rule-maxlength'=>'255']) !!}
                                    {!! $errors->first('father_name','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group {{$errors->has('mother_name') ? 'has-error' : ''}}">
                                {!! Form::label('mother_name',"Mother's Name in Bengali",['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('mother_name','',['class'=>'form-control bnEng required font-text','placeholder'=>"Mother's Name", 'data-rule-maxlength'=>'255' ]) !!}
                                    {!! $errors->first('mother_name','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group {{$errors->has('occupation') ? 'has-error' : ''}}">
                                {!! Form::label('occupation','Occupation',['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::select('occupation',$occupations, null, ['class' => 'form-control required',  'placeholder'=>'Select One']) !!}
                                    {!! $errors->first('occupation','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group {{$errors->has('mobile') ? 'has-error' : ''}}">
                                {!! Form::label('mobile','Mobile Number',['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('mobile','',['class'=>'form-control required mobile_number_validation','placeholder'=>'Mobile Number', 'data-rule-maxlength'=>'11']) !!}
                                    <span class="text-danger mobile_number_error"></span>
                                    {!! $errors->first('mobile','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="clearfix"><br/></div>

                        </div>

                        <div class="col-md-6">
                            <div style="font-size: medium"><b>Current Address (in Bangladesh)</b></div>
                            <div class="clearfix"><br/></div>

                            <div class="form-group {{$errors->has('district') ? 'has-error' : ''}}">
                                {!! Form::label('district','District',['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::select('district', $district, null, ['class' => 'form-control required' , 'placeholder'=>'Select One']) !!}
                                    {!! $errors->first('district','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                            <div class="form-group {{$errors->has('police_station') ? 'has-error' : ''}}">
                                {!! Form::label('police_station','Police Station',['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::select('police_station', $police_station, null, ['class' => 'form-control required' , 'placeholder'=>'Select One']) !!}
                                    {!! $errors->first('police_station','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                            <div class="form-group {{$errors->has('village_ward') ? 'has-error' : ''}}">
                                {!! Form::label('village_ward','Address',['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('village_ward','',['class'=>'form-control required bnEng font-text','placeholder'=>'Address (Maximum 150 characters)',
                                    'data-rule-maxlength'=>'150']) !!}
                                    {!! $errors->first('village_ward','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                            <div class="form-group {{$errors->has('post_code') ? 'has-error' : ''}}">
                                {!! Form::label('post_code','Post Code',['class'=>'col-md-5 control-label required-star']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('post_code','', ['class' => 'form-control number','placeholder'=>'Post Code',
                                    'data-rule-maxlength'=>'30']) !!}
                                    {!! $errors->first('post_code','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-sm-12">
                                <label class="col-sm-10">
                                    <input type="checkbox"  value="1" name="current_address" class="current_address">
                                    Same as Current address
                                </label>
                            </div>

                            <hr/>
                            <div class="currentAddress">
                                <div style="font-size: medium"><b>Permanent Address (in Bangladesh)</b></div>
                                <div class="clearfix"><br/></div>

                                <div class="form-group {{$errors->has('per_district') ? 'has-error' : ''}}">
                                    {!! Form::label('per_district','District',['class'=>'col-md-5 control-label required-star']) !!}
                                    <div class="col-md-7">
                                        {!! Form::select('per_district', $district, null, ['class' => 'form-control required' , 'placeholder'=>'Select One']) !!}
                                        {!! $errors->first('per_district','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="form-group {{$errors->has('per_police_station') ? 'has-error' : ''}}">
                                    {!! Form::label('per_police_station','Police Station',['class'=>'col-md-5 control-label required-star']) !!}
                                    <div class="col-md-7">
                                        {!! Form::select('per_police_station', $police_station, null, ['class' => 'form-control required' , 'placeholder'=>'Select One']) !!}
                                        {!! $errors->first('per_police_station','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="form-group {{$errors->has('per_village_ward') ? 'has-error' : ''}}">
                                    {!! Form::label('per_village_ward','Address',['class'=>'col-md-5 control-label required-star']) !!}
                                    <div class="col-md-7">
                                        {!! Form::text('per_village_ward','',['class'=>'form-control bnEng required font-text','placeholder'=>'Address  (Maximum 150 characters)',
                                        'data-rule-maxlength'=>'150']) !!}
                                        {!! $errors->first('per_village_ward','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="form-group {{$errors->has('per_post_code') ? 'has-error' : ''}}">
                                    {!! Form::label('per_post_code','Post Code',['class'=>'col-md-5 control-label required-star']) !!}
                                    <div class="col-md-7">
                                        {!! Form::text('per_post_code','', ['class' => 'form-control number','placeholder'=>'Post Code',
                                        'data-rule-maxlength'=>'30']) !!}
                                        {!! $errors->first('per_post_code','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>

                                <div class="clearfix"><br/></div>
                            </div>
                        </div>

                    </div><!-- /.box-body -->
                    <div class="clearfix"></div>
                    <div class="row">
                        <div class="row text-center" style="margin: 0 auto;">
                            <div class="progress hidden  pull-left" id="upload_progress" style="width: 50%;">
                                <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="col-md-4">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h3 class="panel-title">{!! Form::label('birth_certificate','Birth Reg Certificate',['class'=>' control-label required-star']) !!}</h3>
                                    </div>

                                    <div class="panel-body">
                                        <div class="form-group {{$errors->has('birth_certificate') ? 'has-error' : ''}}">
                                            <div class="col-md-12">
                                                <div id="birth_crt_tmp_err" style="color: red;"></div>
                                                <input type="hidden" class="upload_flags" value="0">
                                                <img id="birth_certificate_show" src="" class="profile-user-img img-responsive hidden"/><br/>
                                                {!! Form::file('birth_certificate', ['onchange' => 'readBirthCertificate(this);', 'class' => '','data-type'=>'birth_crt_tmp','data-ref'=>Encryption::encodeId($objRequest->birth_id)]) !!}
                                                <button class="btn btn-xs btn-primary hidden change_btn" type="button">Change</button>
                                                {!! $errors->first('birth_certificate','<span class="help-block">:message</span>') !!}
                                                </br>
                                                <span style="font-size: 12px; color: grey">
                                                    {{ $doc_config }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if($objRequest->nationality_type != 'Bangladeshi')
                            <div class="col-md-4">
                                <div class="panel panel-default">

                                    <div class="panel-heading">
                                        <h3 class="panel-title">{!! Form::label('nrb','Passport/Document of '.$objRequest->nationality .' recidence',['class'=>'control-label required-star']) !!}</h3>

                                    </div>

                                    <div class="panel-body">
                                        <div class="form-group {{$errors->has('profile_pic') ? 'has-error' : ''}}">
                                            <div class="col-md-12">
                                                <div id="pilgrim_nrb_tmp_err" style="color: red;"></div>
                                                <input type="hidden" class="upload_flags" value="0">
                                                <img id="uploaded_nrb" src="" class="profile-user-img img-responsive hidden"/><br/>
                                                {!! Form::file('pilgrim_nrb', ['onchange' => 'readNRBFile(this);','class' => '','data-type'=>'pilgrim_nrb_tmp','data-ref'=>Encryption::encodeId($objRequest->birth_id)]) !!}
                                                <button class="btn btn-xs btn-primary hidden change_btn" type="button">Change</button>
                                                {!! $errors->first('profile_pic','<span class="help-block">:message</span>') !!}
                                                </br>
                                                <span style="font-size: 12px; color: grey">
                                                    {{ $doc_config }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="col-md-4">
                                <div class="panel panel-default">

                                    <div class="panel-heading">
                                        <h3 class="panel-title">{!! Form::label('profile_pic','Profile Picture',['class'=>'control-label required-star']) !!}</h3>
                                    </div>

                                    <div class="panel-body">
                                        <div class="form-group {{$errors->has('profile_pic') ? 'has-error' : ''}}">
                                            <div class="col-md-12">
                                                <div id="pilgrim_pic_tmp_err" style="color: red;"></div>
                                                <input type="hidden" class="upload_flags" value="0">
                                                <img id="profile_pic_show" src="" class="profile-user-img img-responsive img-circle hidden"/><br/>
                                                {!! Form::file('profile_pic', ['onchange' => 'readProfilePicture(this);','class' => '','data-type'=>'pilgrim_pic_tmp','data-ref'=>Encryption::encodeId($objRequest->birth_id)]) !!}
                                                <button class="btn btn-xs btn-primary hidden change_btn" type="button">Change</button>
                                                {!! $errors->first('profile_pic','<span class="help-block">:message</span>') !!}
                                                </br>
                                                <span style="font-size: 12px; color: grey">
                                                    {{ $image_config }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {{--<button type="reset" class="btn btn-default">Cancel</button>--}}
                    @if(ACL::getAccsessRight('pilgrim','A'))
                    <button type="submit" class="btn btn-primary pull-right">Submit</button>
                    @endif
                </div><!-- /.box-footer -->

                {!! Form::close() !!}<!-- /.form end -->

            </div><!-- /.box -->

        </div>
        {{--<div class="col-md-6">--}}
        {{--<div class="form-group">--}}
        {{--<div class="col-md-5"></div>--}}
        {{--<div class="col-md-7" style="margin:400px 0px 20px 0px; width:450px; height:300px;">--}}
        {{--<object  width="450" height="300" data="" id="birth_certificate_show"></object>--}}
        {{--</div>--}}
        {{--</div>--}}

        {{--<div class="form-group">--}}
        {{--<div class="col-md-5"></div>--}}
        {{--<div class="col-md-7">--}}
        {{--<object  width="200" height="100" data="" id="profile_picture_show"></object>--}}
        {{--</div>--}}
        {{--</div>--}}
        {{--</div>--}}
    </div>
</div>
</section>

@endsection

@section('footer-script')
<script>
    //        $(document).ready(function () {
    //            $('#keyboard_layout').hide();
    //            $('.keyboard').click(function () {
    //                $('#keyboard_layout').toggle('fast');
    //                $('#keyboard_selected').toggle('fast');
    //            });
    //        });
</script>

{!! Html::script('assets/scripts/bt.js')!!}
<script>
    $('.font-text').keypress(function (event) {
        return KeyBoardPress(event);
    });
    $('.font-text').keydown(function (event) {
        return KeyBoardDown(event);
    });
    $('.keyboar_layout:checked').trigger('click');//for set default keyboard

    $('.keyboard').click(function () {
        $('#keyboard_layout').css('display', 'inline');
    });
    $('.keyboar_layout').click(function () {
        $('#keyboard_layout').css('display', 'none');
    });



    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).ready(function () {
        var _token = $('input[name="_token"]').val();
        $('#police_station').attr("disabled", true);
        $('#per_police_station').attr("disabled", true);

        $('#district').change(function () {
            $(this).after('<span class="loading_data">Loading...</span>');
            var self = $(this);
            var id = $(this).val();
            $('#police_station').html('<option value="">Please wait</option>');
            $.post('/pilgrim/get-police-station', {id: id, _token: _token}, function (response) {

                if (response.responseCode == 1) {
                    var option = '<option value="">Select One</option>';
                    if (response.data.length >= 1) {
                        $.each(response.data, function (id, value) {
                            option += '<option value="' + value.area_id + '">' + value.area_nm_ban + '</option>';
                        });
                    }
                    $('#police_station').attr("disabled", false);
                    $('#police_station').html(option);
                    $('#police_station').trigger('change');

                } else {
                    $('#police_station').html('<option value="">Select One</option>');
                }
                self.next().hide();
            });
        });
        $('#per_district').change(function () {
            var id = $(this).val();
            $(this).after('<span class="loading_data">Loading...</span>');
            var self = $(this);
            $('#per_police_station').html('<option value="">Please wait</option>');
            $.post('/pilgrim/get-police-station', {id: id, _token: _token}, function (response) {

                if (response.responseCode == 1) {
                    var option = '<option value="">নির্বাচন করুন</option>';
                    if (response.data.length >= 1) {
                        $.each(response.data, function (id, value) {
                            option += '<option value="' + value.area_id + '">' + value.area_nm_ban + '</option>';
                        });
                    }
                    $('#per_police_station').attr("disabled", false);
                    $('#per_police_station').html(option);
                    $('#per_police_station').trigger('change');

                } else {
                    $('#per_police_station').html('<option value="">নির্বাচন করুন</option>');
                }
                self.next().hide();
            });
        });
    });
    function readProfilePicture(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('#profile_pic_show')
                        .attr('src', e.target.result)
                //.width(400)
                //.height(50);
                uploadFiles(e.target.result, input, 'profile_pic_show');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    function readNRBFile(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('#uploaded_nrb')
                        .attr('src', e.target.result);
                uploadFiles(e.target.result, input, 'uploaded_nrb');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    function readBirthCertificate(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('#birth_certificate_show')
                        .attr('src', e.target.result)
                //.width(400)
                //.height(50);
                uploadFiles(e.target.result, input, 'birth_certificate_show');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    $(document).ready(function () {
        $("#pilgrim_registration").validate({
            errorPlacement: function () {
                return false;
            }
        });

        $('.current_address').on('click', function () {
            if ($('.current_address:checked').val()) {
//                $(".currentAddress").hide();
                $("#per_district").val('');
                $("#per_police_station").val('');
                $("#per_village_ward").val('');
                $("#per_post_code").val('');
                $("#per_district").prop('disabled', true);
                $("#per_police_station").prop('disabled', true);
                $("#per_village_ward").prop('disabled', true);
                $("#per_post_code").prop('disabled', true);
            } else {
                $("#per_district").prop('disabled', false);
                $("#per_police_station").prop('disabled', false);
                $("#per_village_ward").prop('disabled', false);
                $("#per_post_code").prop('disabled', false);
            }
        });

        var today = new Date();
        var yyyy = today.getFullYear();
        $('.datepicker').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: (new Date()),
            minDate: '01/01/' + (yyyy - 18)
        });



        $("#pilgrim_registration").on('submit', function () {
            // flag for error detect
            var error = false;
            $(".upload_flags").each(function (i, flags) {
                if ($(flags).val() == 0) {
                    $(flags).parent().find('input[type="file"]').addClass('error');
                    error = true;
                }
            });
            if (error) {
                return false;
            } else {
                return true;
            }
        });

    });

</script>
@endsection