@extends('layouts.admin')

@section('page_heading',trans('messages.pilgrim_form_title'))

@section('content')
    <?php $accessMode=ACL::getAccsessRight('pilgrim');
    if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
    ?>

    <div class="col-md-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        <div class="panel panel-primary">
            <div class="panel-heading">
                {!!trans('messages.pilgrim_form_for_pre_registration')!!}
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                {!! Form::open(array('url' => '#pilgrim/verify-nid-submit','method' => 'post', 'class' => 'form-horizontal', 'id' => 'pilgrim-info')) !!}
                <div class="box-body">
                    <div class="col-md-12">
                        <div class="row">
                            <h4>Pre-Registration Process</h4>
                            <div class="btn-group btn-breadcrumb">
                                <span class="btn btn-primary custom-font">Submission of Application with NID</span>
                                <span class="btn btn-warning custom-font"> Payment of application fees with haj deposit to designated bank</span>
                                <span class="btn btn-default custom-font">Confirmation with serial number by SMS</span>
                            </div>
                            <hr/>
                        </div>
                    </div>

                    <div class="col-sm-6">

                        <div class="form-group col-sm-12">
                            {!! Form::label('','Resident: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7 radio">
                                <label class="col-sm-7">
                                    <input type="radio" checked="" value="Bangladeshi" name="nationality_type" class="required nationality_type">
                                    Bangladeshi
                                </label>
                                <label class="col-sm-5">
                                    <input type="radio" value="0" name="nationality_type" class="nationality_type">
                                    <span title="Non Residential Bangladeshi">NRB</span>
                                </label>
                            </div>
                        </div>
                        <div class="nationality_div form-group col-sm-12 {{$errors->has('nationality') ? 'has-error' : ''}}" style="display: none;">
                            {!! Form::label('nationality','Residence: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7">
                                {!! Form::select('nationality', $nationality, null, ['class' => 'form-control']) !!}
                                {!! $errors->first('nationality','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                        <div class="form-group col-sm-12 {{$errors->has('dob') ? 'has-error' : ''}}">
                            {!! Form::label('dob','Date of Birth: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7">
                                <div class="datepicker input-group date col-sm-8">
                                    {!! Form::text('dob', '', ['class'=>'form-control required']) !!}
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                                </div>

                            </div>
                        </div>

                        <div class="form-group col-sm-12">
                            {!! Form::label('gender','Gender: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7 radio">
                                <label class="col-sm-7">
                                    <input type="radio" checked="" value="male" name="gender" class="gender">
                                    Male
                                </label>
                                <label class="col-sm-5">
                                    <input type="radio" value="female" name="gender" class="gender">
                                    Female
                                </label>
                            </div>
                        </div>

                        <div class="form-group col-sm-12">
                            {!! Form::label('','Type: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7 radio">
                                <label class="col-sm-7">
                                    <input type="radio" checked="" value="0" name="is_group" class="is_group individual">
                                    <span class="individual_text">Individual</span>
                                </label>
                                <label class="col-sm-5">
                                    <input type="radio" value="1" name="is_group" class="is_group group_CK">
                                    Group
                                </label>
                            </div>
                        </div>

                        <div class="leader_id_group form-group col-sm-12 {{$errors->has('leader_id') ? 'has-error' : ''}}" style="display:none">
                            {!! Form::label('leader_id','Group: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7">
                                {!! Form::select('leader_id', $group, null, ['class' => 'form-control leader_id chosen']) !!}
                                {!! $errors->first('leader_id','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>

                        <div class="form-group col-sm-12 management_div">
                            {!! Form::label('','Management: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7 radio">
                                <label class="col-sm-7">
                                    <input type="radio" value="Private" name="is_govt" <?php echo (Session::get('management_type')=='Private')?' checked="checked" ':'disabled="disabled"';?>>
                                    Private
                                </label>
                                <label class="col-sm-5">
                                    <input type="radio" value="Government" name="is_govt" <?php echo (Session::get('management_type')=='Government')?' checked="checked" ':'disabled="disabled"';?>>
                                    Government
                                </label>
                            </div>
                        </div>



                        <div class="form-group col-sm-12 {{$errors->has('identity') ? 'has-error' : ''}}">
                            {!! Form::label('identity','Identity: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7 radio">
                                <label class="col-sm-5">
                                    <input type="radio" checked="checked" value="NID" name="identity" class="identity identity_NID">
                                    <span class="NID_text">NID</span>
                                </label>
                                <label class="col-sm-7">
                                    <input type="radio" value="DOB" name="identity" class="identity identity_DOB">
                                    <span class="identity_DOB_text">Birth Certificate</span>
                                </label>
                                {!! $errors->first('identity','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>

                        <div class="nid_field form-group col-sm-12 {{$errors->has('nid') ? 'has-error' : ''}}">
                            {!! Form::label('nid','National ID No.: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7">
                                {!! Form::text('nid','', ['class' => 'form-control required','placeholder'=>'National ID No.', 'data-rule-maxlength'=>'20']) !!}
                                {!! $errors->first('nid','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                        <div class="birth_id_field form-group col-sm-12 {{$errors->has('nid') ? 'has-error' : ''}}" style="display: none;">
                            {!! Form::label('birth_id','Birth Certificate No: ',['class'=>'col-sm-5']) !!}
                            <div class="col-sm-7">
                                {!! Form::text('birth_id','', ['class' => 'form-control required','placeholder'=>'Birth Registration Number', 'data-rule-maxlength'=>'20']) !!}

                                {!! $errors->first('birth_id','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                        <div class="pilgrim_exist_status text-center text-danger"></div>
                    </div>

                    <div class="col-sm-6">
                        <ul style="list-style-type: none; font-size: 13px;">
                            <li> ১. যে সমস্ত হজযাত্রীর বয়স ১৮ বা তদুর্ধ্ব তাদের রেজিষ্ট্রেশনের জন্য জাতীয় পরিচয়পত্র বাধ্যতামূলক এবং যাদের বয়স ১৮ বছরের নীচে তারা অভিভাবকের সাথে জন্মনিবন্ধন সনদের কপিসহ আবেদনপত্র পূরণ করবেন।
                                সরকারের সিদ্ধান্ত মোতাবেক এই তথ্য জাতীয় পরিচয় পত্রের তথ্যভান্ডার (এনআইডি) ও পুলিশের বিশেষ শাখার মাধ্যমে যাচাই করা হবে।
                            </li>
                            <li>&nbsp;</li>
                            <li>২. সরকার নির্ধারিত ফি ও অগ্রীম জামানত নির্ধারিত ব্যাংকে জমা প্রদানের সাথে সাথে ধর্ম বিষয়ক মন্ত্রণালয়ের অধীন কেন্দ্রীয় প্রাক্‌-নিবন্ধন সার্ভার থেকে স্বয়ংক্রিয় পদ্ধতিতে প্রাক্‌-নিবন্ধন ক্রমিক প্রদান করা  হবে।</li>
                            <li>&nbsp;</li>
                            <li>৩. যদি কোন হজযাত্রী হজে যেতে আগ্রহী না হন তাহলে অগ্রিম নিবন্ধিত জামানত (নির্ধারিত সার্ভিস ফি ব্যতীত) ফেরত নিতে পারবেন, তবে এক্ষেত্রে তাদের জামানত বাবদ জমাকৃত টাকার মধ্য হতে প্রসেসিং ফি কর্তন করে
                                অবশিষ্ট টাকা ফেরত প্রদান করা হবে।</li>
                            <li>&nbsp;</li>
                            <li> ৪. প্রাক্‌-নিবন্ধন সংক্রান্ত যেকোন প্রশ্নে, হজ তথ্য সেবাকেন্দ্রে  (ফোন নম্বর: 09602666707) যোগাযোগ করুন।</li>
                        </ul>
                    </div>

                </div><!-- /.box-body -->

                <span class="col-sm-12">

                    <a href="{{ url('/pilgrim') }}">
                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                    <span class="text-center text-danger">
                        <?php
                        $date = \App\Modules\Settings\Models\Configuration::getLastDate();
                        ?>
                        @if($date->Government)
                            Last date of payment for Government:
                            <strong>{{CommonFunction::changeDateFormat($date->Government)}}</strong>
                            and
                        @endif
                        @if($date->Private)
                            Private: <strong>{{CommonFunction::changeDateFormat($date->Private)}}</strong>
                        @endif
                    </span>
                    @if(ACL::getAccsessRight('pilgrim','A'))
                        <button type="submit" class="btn btn-primary pull-right next" data-toggle="modal" data-target="#captchaModal">
                            <i class="fa fa-chevron-circle-right"></i>
                            Next
                        </button>
                @endif
            </div><!-- /.box-footer -->

            {!! Form::close() !!}<!-- /.form end -->

            <div class="overlay" style="display: none;">
                <i class="fa fa-refresh fa-spin"></i>
            </div>
        </div><!-- /.box -->
    </div>
    <div class="col-md-12">
        <!-- Modal -->
        <div class="modal fade" id="captchaModal" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">

                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">


                            {!! Html::image("assets/images/ec.png", "EC",['width'=>'50']) !!}
                            জাতীয় পরিচয়পত্র যাচাই
                        <span class="loading" style="display: none;">
                            {!! Html::image("assets/images/ajax-loader.gif", "Loading...") !!}
                        </span>
                        </h4>

                    </div>
                    <div class="modal-body">
                        <form action="#" id="captcha_form">
                            <div class="captcha_div">

                                <div class="col-sm-12 form-group nid {{$errors->has('retype_nid') ? 'has-error' : ''}}">
                                    {!! Form::label('retype_nid','Re-type NID:',['class'=>'col-sm-5']) !!}
                                    <div class="col-sm-6" style="padding-left: 0px; padding-right: 0px;">
                                        {!! Form::text('retype_nid', '',['class'=>'col-sm-6 form-control required retype_nid ','ondrop'=>'return false;']) !!}
                                        {!! $errors->first('retype_nid','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="col-sm-12 form-group {{$errors->has('retype_dob') ? 'has-error' : ''}}">
                                    {!! Form::label('retype_dob','Re-type Date of Birth:',['class'=>'col-sm-5']) !!}
                                    <div class="datepicker input-group date col-sm-6">
                                        {!! Form::text('retype_dob', '',['class'=>'form-control required retype_dob datepicker']) !!}
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                        {!! $errors->first('retype_dob','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                {!! Form::hidden('captcha', '1231223544',['class'=>'form-control required captcha']) !!}

                                <div class="msg"></div>

                                <label class="cs-label">
                                    {!! Form::checkbox('user_attention', 1, null,  ['class'=>'required user_attention']) !!}
                                    আমি এই মর্মে প্রত্যয়ন করছি যে, এই হজ যাত্রী একজন বাংলাদেশী মুসলিম এবং প্রদত্ত তথ্যাবলী সত্য। উক্ত আবেদনের বিপরীতে অবশ্যই নির্ধারিত সময়ের মধ্যে সরকার নির্দেশিত অর্থ ব্যাংকে জমাদান করা হবে।
                                </label>
                            </div>


                        </form>
                        <div class="viewPilgrim"></div>
                        <div class="loading"><br/><span class="msg1 text-info"></span></div>
                    </div>
                    <div class="modal-footer">

                    <span class="loading pull-left text-success">
                        জাতীয় পরিচয়পত্রের সার্ভারে সংযোগের জন্য অপেক্ষা করছি, <span class="msg2">০</span> সেকেন্ড পার হয়েছে।
                    </span>
                        <div class="cs-error"></div>
                        @if(ACL::getAccsessRight('pilgrim','A'))
                            <button type="button" class="btn btn-primary submit_captcha">Submit</button>
                        @endif

                        </div>
                        <br /><h4 class="text-left">Pre-registration steps:</h4>
                        <div class="alert alert-info text-left">
                            <ol>
                                <li>Submission of Application with NID</li>
                                <li>Create Payment voucher</li>
                                <li>Submit payment voucher in Selected Bank for Serial no.</li>
                            </ol>

                        <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection



@section('footer-script')

    <script>
        var _token = $('input[name="_token"]').val();
        var jsajax;
        var age = -1;
        var submit_time = new Date();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(function() {
            // $("#pilgrim-info").validate({
            //     errorPlacement: function () {
            //         return false;
            //     }
            // });
            $('#pilgrim-info').submit(function() {
                return false;
            });

            $('#captcha_form').submit(function() {
                $('.submit_captcha').trigger('click');
                return false;
            });


            $('.is_group').click(function() {
                if ($('.is_group:checked').val() == 1) {
                    $('.leader_id_group').slideDown('slow');

                    $('.management_div').slideDown('slow');
                    $('.leader_id').val('');
                    $('.leader_id').addClass('required');
                } else {
                    $('.management_div').slideDown('slow');
                    $('.leader_id_group').slideUp('slow');
                    $('.leader_id').removeClass('required');
                }
            });
            $('.identity').click(function() {
                if ($(this).val() == 'DOB') {
                    $('.nid_field').slideUp('fast');
                    $('.nid_field input').prop('disabled', true);

                    $('.birth_id_field').slideDown('slow');
                    $('.birth_id_field input').prop('disabled', false);
                } else {
                    $('.birth_id_field').slideUp('fast');
                    $('.birth_id_field input').prop('disabled', true);

                    $('.nid_field').slideDown('slow');
                    $('.nid_field input').prop('disabled', false);
                }
            });
            $('.identity:checked').trigger('click');


            function checkDuplicatePilgrim(){
                var identity_type = $('input[name="identity"]:checked').val();
                var DOB = $('input[name="dob"]').val();
                var NID_OR_DOB_ID = '';
                if(identity_type=="NID"){
                    NID_OR_DOB_ID = $("#nid").val();
                }else if(identity_type=="DOB"){
                    NID_OR_DOB_ID = $("#birth_id").val();
                }
                var res = null;
                if(NID_OR_DOB_ID == '' || DOB == ''){
                    return;
                }
                $.ajax({
                    url: '/pilgrim/ajax/check-duplicate-pilgrim',
                    type: 'POST',
                    async: false,
                    data: {
                        _token: _token,
                        identity_type: identity_type,
                        NID_OR_DOB_ID: NID_OR_DOB_ID,
                        DOB: DOB
                    },
                    dataType: 'json',
                    success: function(response) {
//                    console.log(response);
                        if (response.responseCode == 1) {
                            $('.pilgrim_exist_status').html(response.data);
                            res= false;
                        } else {
                            $('.pilgrim_exist_status').html("");
                            res = true;
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert(errorThrown);
                        console.log(errorThrown);
                    }
                });
                return res;
            }

            $('.next').click(function() {
                if(checkDuplicatePilgrim()==false){
                    return false;
                }
                var retype_nid = $('#nid').val();
                var retype_birth = $('#birth_id').val();

                if ($('.identity').is(':checked') && retype_nid != '') {
                    $('.nid').show();
                    $('.bid').hide();
                }

                $('.loading').hide();
                if (age == -1) {
                    alert('Please Select your Birth date');
                    return false;
                }

                if ($('.nationality_type:checked').val() != 'Bangladeshi') {
                    if($('#nationality').val() == ''){
                        alert('Select Residence / 2nd Nationality');
                        return false;
                    }
                    if($('#leader_id').val() == '' || $('.group_CK').is(':checked')==false){
                        alert('You should select any group. NRB must group with Resident Bangladeshi');
                        return false;
                    }
                    if($('.identity:checked').val() == 'DOB') {
                        if($('#birth_id').val() == ''){
                            alert('Birth ID can not be null');
                            return false;
                        }
                        checkDOB();
                        return false;
                    }
                }

                if (age < 18 || $('.gender:checked').val() == 'female') {
                    if ($('.leader_id').val() == '') {
                        alert("Under 18 years old or Female pilgrim can't go alone. Please Select a Group");
                        return false;
                    } else {
                        if ($('.identity:checked').val() == 'DOB') {
                            checkDOB();
                            return false;
                        }
                    }
                }
                if(retype_nid == '')
                {
                    alert("NID is required");
                    return false;
                }
                $(".viewPilgrim").html('');
                $(".captcha_div").show();
                $('.submit_captcha').prop('disabled', false);
                $('.submit_captcha').show();
                $.ajax({
                    url: '/pilgrim/ajax/get-captcha',
                    type: 'POST',
                    data: {
                        _token: _token
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.responseCode == 1) {
                            $('.captcha_image').html(response.data);
                        } else {
                            alert('Data Not Found');
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert(errorThrown);
                        console.log(errorThrown);
                    }
                });

            });
            $('.submit_captcha').click(function() {
                submit_time = new Date();
                if ($('#nid').val() != $("#retype_nid").val()) {
                    $(".cs-error").html("National ID No. is mismatched!");
                    return false;
                } else {
                    $(".cs-error").html("");
                }
                if($('#dob').val() != $("#retype_dob").val()){
                    $(".cs-error").html("Date of Birth is mismatched!");
                    return false;
                }else{
                    $(".cs-error").html("");
                }

                if ($('.user_attention:checked').val() != 1) {
                    alert('Please confirm the above condition!');
                    return false;
                }

                if ($('.retype_nid').val().length == 17 || $('.retype_nid').val().length == 13 || $('.retype_nid').val().length == 10) {
                    $.ajax({
                        url: '/pilgrim/ajax/verify-captcha',
                        type: 'POST',
                        data: {captcha: $('.captcha').val(), _token: _token},
                        dataType: 'json',
                        success: function(response) {
                            $('.submit_captcha').prop('disabled', false);
                            $('.loading').hide();
                            if (response.responseCode == 1) {
//                                console.log(response);
                                if (response.verified) {
                                    $('.msg').html('');
                                    checkNID(); //call to Check NID function to verify the NID in server
                                } else {
                                    $('.msg').html('<hr/><code>' + response.data + '</code>');
                                    $('.captcha_image').html(response.data);
                                }
                                $('.captcha').val('');
                                $('.loading').hide();
                            } else {
                                alert('Data Not Found');
                                return false;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            alert(errorThrown);
                            console.log(errorThrown);
                        },
                        beforeSend: function(xhr) {
                            $('.submit_captcha').prop('disabled', true);
                            $('.loading').show();
                        }
                    });
                    $('.captcha').val('');
                } else {
                    alert('Invalid NID length. It should be 10, 13 or 17 digits.');
                }
            });
            function NIDSumitionAge(){
                var date1=new Date();
                return Math.floor((date1-submit_time)/1000);
            }
            function checkNID() {
                $('.captcha_image').html(' ');
                $('.captcha_div').hide();
                var nid = $('#nid').val();
                var dob = $('#dob').val();
                if(dob == '' || nid == ''){
                    alert('NID or DOB is not available!');
                    return '';
                }

                var re_nid = $('#retype_nid').val();
                var re_dob = $('#retype_dob').val();
                if(re_nid == '' || re_dob == ''){
                    return '';
                }

                /// Check nid and dob for modal-box

                $('.submit_captcha').prop('disabled', true);
                $('.submit_captcha').hide();

//                if($('.identity:checked').val()=='DOB'){
//                    alert('under 18');
//                    $.get('pilgrim-form', function (data) {
//                        $(".viewPilgrim").html(data);
//                    });
//                }else {
                var data = $('#pilgrim-info').serialize();
                $('.msg2').html('');
                $('.loading').show();
                jsajax = $.ajax({
                    url: '/pilgrim/verify-nid',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        $(".viewPilgrim").text(response.flash_msg);
                        if (response.responseCode == 1)
                        {

                            if (response.identity == 'DOB') {
                                window.location.replace(response.data);
                            } else {

                                if (response.data) {
                                    $.get(response.data, function(data) {
                                        $('.loading').hide();
                                        $('.msg').html('');
                                        $(".viewPilgrim").html(data);
                                    });
                                } else {
                                    alert('Some error!');
                                }

                            }

                        } else if (response.responseCode == 2) {
                            $('.pilgrim-infos').html('');
                            $(".cs-error").html("Gender information not matching properly");
                            if (response.identity == 'DOB') {
                                window.location.replace(response.data);
                            } else {

                                if (response.data) {
                                    $.get(response.data, function(data) {
                                        $('.loading').hide();
                                        $('.msg').html('');
                                        $(".viewPilgrim").html(data);
                                    });
                                } else {
                                    alert('Some error!');
                                }

                            }
                        }
                        else if (response.responseCode == -1 || response.responseCode == 0)
                        {
                            if(NIDSumitionAge()>60*3){
                                $('.msg1').html('Its been 3 minute already!<br />We will try to verify for you, when server is available<br /><b>You can try again after some time...</b>');
                            }else if(NIDSumitionAge()>60*2){
                                $('.msg1').html('ইতিমধ্যে ২ মিনিট পার হয়েছে! কিছুক্ষণ পরে আবার চেষ্টা করুন...');
                            }else if(NIDSumitionAge()>60){
                                $('.msg1').html('এক মিনিট ইতিমধ্যে হয়েছে! আপনি একটু বেশি অপেক্ষা করতে পারেন..');
                            }else if(NIDSumitionAge()>30){
                                $('.msg1').html('দয়াকরে অপেক্ষা করুন, এরজন্য কিছু সময় লাগতে পারে।');
                            } else {
                                $('.msg1').html('জাতীয় পরিচয়পত্র সার্ভার থেকে প্রতিক্রিয়ার জন্য অপেক্ষা করছি। অনুগ্রহ করে অপেক্ষা করুন...');
                            }
                            $('.msg2').html(NIDSumitionAge());
                            myVar = setTimeout(checkNID, 8000);
                        } else if (response.responseCode == -10)
                        {
                            $('.loading').hide();
                            return;
                        }
                        else if (response.responseCode == -9)
                        {
                            $('.loading').hide();
                            return;
                        }


                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        //  alert(errorThrown);
                        console.log(errorThrown);
                    },
                    beforeSend: function(xhr) {
                        $('.loading').show();
                    }
                });

//                }
            }

            function checkDOB() {
                if($('#birth_id').val() == ''){
                    alert('Birth ID can not be null');
                    return false;
                }
                var data = $('#pilgrim-info').serialize();
                $('.loading').show();

                $.ajax({
                    url: '/pilgrim/verify-nid',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        if (response.responseCode == 1)
                        {
                            $('.loading').hide();
                            if (response.identity == 'DOB') {
                                window.location.replace(response.data);
                            } else {
                                alert('Some error!');
                            }

                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert(errorThrown);
                        console.log(errorThrown);
                    },
                    beforeSend: function(xhr) {
                        $('.loading').show();
                    }
                });

//                }
            }


        });

        $(document).ready(function()
        {
            $('.datepicker').datetimepicker({
                viewMode: 'years',
                format: 'DD-MMM-YYYY',
                maxDate: (new Date()),
                minDate: '01/01/1905'
            });

            $('#dob').blur(function() {
                if ($(this).val() == '') {
                    age = -1;
                } else {
                    age = getAge($(this).val());
                    if (age < 18) {
                        $('.individual').prop('disabled', true);
                        $('.group_CK').prop("checked", true);
                        $('.group_CK').trigger('click');
//                        $('.group_CK').trigger('click');
                        $('.individual_text').html('<del>' + $('.individual_text').text() + '</del>');

                        $('.identity_NID').trigger('click');
                        $('.identity_DOB').prop('disabled', false);
                        $('.identity_DOB_text').html($('.identity_DOB_text').text());


                        /* For NID TEXT*/

//                    $('.identity_NID').prop('disabled', true);
//                    $('.identity_NID').html('<del>' + $('.NID_text').text() + '</del>');
//
//                    $('.identity_DOB').trigger('click');
                        /* End For NID TEXT by habib*/


                    } else {
                        $('.identity_DOB').prop('disabled', true);
                        $('.identity_NID').trigger('click');
                        if($('.nationality_type:checked').val() == 'Bangladeshi'){
                            $('.individual').prop('disabled', false);
                            $('.individual_text').html($('.individual_text').text());
                            $('.identity_DOB_text').html('<del>' + $('.identity_DOB_text').text() + '</del>');
                        }
                    }

                    if ($('.nationality_type:checked').val() != 'Bangladeshi') {
                        $('.identity_DOB').prop('disabled', false);
                        $('.identity_DOB_text').html($('.identity_DOB_text').text());
                    }

                    if ($('.gender:checked').val() == 'female') {
                        $('.group_CK').prop("checked", true);
                        $('.group_CK').trigger('click');
                        $('.individual').prop('disabled', true);
                        $('.individual_text').html('<del>' + $('.individual_text').text() + '</del>');
                    }
                }
            });
            function getAge(dateString) {
                var today = new Date();
                var birthDate = new Date(dateString.replace(/-/g, '/'));
                var age = today.getFullYear() - birthDate.getFullYear();
                var m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                return age;
            }
            $('#dob').trigger('blur');

            $('.nationality_type').change(function() {
                if ($('.nationality_type:checked').val() == 'Bangladeshi') {
                    $('#nationality').val('');
                    $('.nationality_div').slideUp();
                    $('input.individual').prop('disabled', false);
                } else {
                    $('.nationality_div').slideDown();
                    $('.nationality_div select').prop('required', true);
                    $('input.individual').prop('disabled', true);
                    $('input.group_CK').prop('checked', true);
                    $('input.group_CK').trigger('click');
                }
                $('#dob').trigger('blur');
            });
            $('.nationality_type').trigger('change');

            $('.gender').change(function() {
                $('#dob').trigger('blur');

            });
            $('.gender').trigger('change');

            $('.leader_id').change(function() {
                if ($(this).val() != '') {
                    $('.management_div').slideUp();
                } else {
                    $('.management_div').slideDown();
                }
            });

            $('.individual').prop('checked', true);
        });

        $(document).on('hide.bs.modal', '#captchaModal', function() {
            $("#retype_nid,#retype_dob").val('');
            try{
                jsajax.abort();
            }catch(e){
            }
        });

        @if(Session::get('DB_MODE')!='UAT')
            $(document).ready(function () {
                $('.retype_nid').bind('copy paste', function (e) {
                    alert('Please use keyboard for NID input');
                    e.preventDefault();
                });
            });
        @endif


    </script>
    @endsection <!--- footer script--->