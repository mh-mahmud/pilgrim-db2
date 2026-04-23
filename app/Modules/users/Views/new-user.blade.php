@extends('layouts.admin')

@section("content")
<style>
    .text-left { font-weight: normal; }
</style>


<?php
$accessMode = ACL::getAccsessRight('user');
if (!ACL::isAllowed($accessMode, 'V'))
    die('no access right!');
?>

@if(Session::has('success'))<div class="alert alert-success">{{ Session::get('success') }}</div>@endif
@if(Session::has('error'))<div class="alert alert-warning">{{ Session::get('error') }}</div>@endif

<div class="panel panel-primary">

    <div class="panel-heading">
        <div> <strong>{{trans('messages.new_user')}}</strong></div>
    </div>

    {!! Form::open(array('url' => '/users/store-new-user','method' => 'patch', 'class' => 'form-horizontal', 'id' => 'create_user_form',
    'enctype' =>'multipart/form-data', 'files' => 'true')) !!}

    <div class="panel-body">
        <div class="col-md-6">
            @foreach ($errors->all() as $error)
            <div class="alert alert-danger">
                <ul>
                    <li>{{ $error }}</li>
                </ul>
            </div>
            @endforeach

            <div class="form-group has-feedback {{ $errors->has('user_full_name') ? 'has-error' : ''}}">
                <label  class="col-md-5 text-left required-star">নাম</label>
                <div class="col-md-7">
                    {!! Form::text('user_full_name', $value = null, $attributes = array('class'=>'form-control textOnly required','placeholder'=>'Enter your Name',
                    'id'=>"user_full_name", 'data-rule-maxlength'=>'50')) !!}
                    @if($errors->first('user_full_name'))
                    <span class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('user_full_name','') }}</em>
                    </span>
                    @endif
                </div>
            </div>

            <div class="form-group has-feedback {{ $errors->has('user_type') ? 'has-error' : ''}}">
                <label  class="col-md-5 text-left required-star">ব্যবহারকারীর ধরণ</label>
                <div class="col-md-7">
                    {!! Form::select('user_type', $value = $user_types, '', $attributes = array('class'=>'form-control required',
                    'placeholder' => 'Select One', 'id'=>"user_type")) !!}
                    @if($errors->first('user_type'))
                    <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('user_type','') }}</em>
                    </span>
                    @endif
                </div>
            </div>

            <div class="form-group has-feedback {{ $errors->has('user_nid') ? 'has-error' : ''}}">
                <label  class="col-md-5 text-left required-star">জাতীয় পরিচয়পত্রের নম্বর</label>
                <div class="col-md-7">
                    {!! Form::text('user_nid', $value = null, $attributes = array('class'=>'form-control number required','placeholder'=>'Enter your National ID No.',
                    'id'=>"user_nid", 'data-rule-maxlength'=>'20')) !!}
                    @if($errors->first('user_nid'))
                    <span class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('user_nid','') }}</em>
                    </span>
                    @endif
                </div>
            </div>

            <div class="form-group has-feedback {{$errors->has('user_DOB') ? 'has-error' : ''}}">
                {!! Form::label('user_DOB','জন্ম তারিখ',['class'=>'col-md-5 text-left required-star']) !!}
                <div class="col-md-7">
                    <div class="datepicker input-group date" data-date="12-03-2015" data-date-format="dd-mm-yyyy">
                        {!! Form::text('user_DOB', '', ['class'=>'form-control required']) !!}
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                </div>
            </div>

            <div class="form-group has-feedback {{ $errors->has('user_phone') ? 'has-error' : ''}}">
                <label  class="col-md-5 text-left required-star">মোবাইল নাম্বার</label>
                <div class="col-md-7">
                    {!! Form::text('user_phone', $value = null, $attributes = array('class'=>'form-control number digits required', 'maxlength'=>"11", 'minlength'=>"11",
                    'placeholder'=>'Enter your Mobile Number','id'=>"user_phone", 'data-rule-maxlength'=>'16')) !!}
                    @if($errors->first('user_phone'))
                    <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('user_phone','') }}</em>
                    </span>
                    @endif
                </div>
            </div>

            <div class="form-group has-feedback {{ $errors->has('user_email') ? 'has-error' : ''}}">
                <label  class="col-md-5 text-left  required-star">ইমেইল অ্যাড্রেস </label>
                <div class="col-md-7">
                    {!! Form::text('user_email', $value = null, $attributes = array('class'=>'form-control email required',
                    'placeholder'=>'Enter your Email Address','id'=>"user_email", 'data-rule-maxlength'=>'60')) !!}
                    @if($errors->first('user_email'))
                    <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('user_email','') }}</em>
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">

            @if($logged_user_type == '1x101' OR $logged_user_type == '2x201') {{--For System Admin and IT admin--}}
            <div class="form-group has-feedback{{ $errors->has('group_id') ? 'has-error' : ''}}" id="bank_div">
                <label  class="col-lg-4 text-left required-star"> ব্যাংক</label>
                <div class="col-lg-8">
                    {{--{!! Form::text('group_name', $value = null, $attributes = array('class'=>'form-control required bank',--}}
                    {{--'placeholder'=>'Enter the Name of the Bank','id'=>"group_name",'onblur'=>'checkAutoComplete(this,"bank")')) !!}--}}
                    {!! Form::select('group_id', $bank_list, '', ['class'=>'form-control required bank_id_select', 'id'=>"group_id"]) !!}
                    @if($errors->first('group_id'))
                    <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('group_id','') }}</em>
                    </span>
                    @endif
                    <p class="empty-message"></p>
                </div>
            </div>
            @endif

            @if($logged_user_type == '1x101' OR $logged_user_type == '2x201') {{--For System Admin and IT admin--}}
            <div class="form-group has-feedback{{ $errors->has('airlines') ? 'has-error' : ''}}" id="airlines_div">
                <label  class="col-lg-4 text-left required-star"> এয়ারলাইনস</label>
                <div class="col-lg-8">
                    {!! Form::select('airlines', $airlines, null, ['class'=>'form-control', 'id'=>"airlines"]) !!}
                    @if($errors->first('airlines'))
                    <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('airlines','') }}</em>
                    </span>
                    @endif
                    <p class="empty-message"></p>
                </div>
            </div>
            @endif

            @if($logged_user_type == '11x422' OR $logged_user_type == '1x101' OR $logged_user_type == '2x201') {{-- 11x422 For Bank--}}
            <div class="form-group has-feedback {{ $errors->has('code') ? 'has-error' : ''}}" id="code_div">
                <label  class="col-lg-4 text-left required-star"> ব্যাংক শাখা </label>
                <div class="col-lg-8">
                    {{--{!! Form::text('code', $value = null, $attributes = array('class'=>'form-control required',--}}
                    {{--'placeholder'=>'Enter the Branch Code of the Bank','id'=>"code", 'data-rule-maxlength'=>'100')) !!}--}}
                        {!! Form::select('bank_branch_id', $branch_list, '', ['class'=>'form-control required', 'id'=>"bank_branch_id"]) !!}

                    @if($errors->first('code'))
                    <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('code','') }}</em>
                    </span>
                    @endif
                    <p class="text-danger code-error"></p>
                </div>
            </div>
            @endif

            {{--Multiple Selection For SB Division office--}}
            <div class="form-group hidden has-feedback {{ $errors->has('districts') ? 'has-error' : ''}}" id="sb_division_office">
                <label  class="col-lg-4 text-left required-star"> জেলা</label>
                <div class="col-lg-8">
                    {!! Form::select('districts[]', $districts, '', ['class'=>'form-control required', 'id'=>"district-multiple",'multiple'=>"multiple"]) !!}
                    @if($errors->first('districts'))
                    <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('districts','') }}</em>
                    </span>
                    @endif
                </div>
            </div>

            @if($logged_user_type !='3x300') {{-- For MoRA/HO/HAAB --}}
            <div id="district_thana" class="hidden">
                <div class="form-group has-feedback {{ $errors->has('district') ? 'has-error' : ''}}">
                    <label  class="col-lg-4 text-left required-star"> জেলা</label>
                    <div class="col-lg-8">
                        {!! Form::select('district', $districts2, Auth::user()->district, ['class'=>'form-control required', 'id'=>"district"]) !!}
                        @if($errors->first('district'))
                        <span  class="control-label">
                            <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('district','') }}</em>
                        </span>
                        @endif
                    </div>
                </div>
                <div class="form-group has-feedback {{ $errors->has('thana') ? 'has-error' : ''}}">
                    <label  class="col-lg-4 text-left required-star"> থানা</label>
                    <div class="col-lg-8">
                        {!! Form::select('thana', [], '', $attributes = array('class'=>'form-control required',
                        'placeholder' => 'Select district first', 'id'=>"thana")) !!}
                        @if($errors->first('thana'))
                        <span  class="control-label">
                            <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('thana','') }}</em>
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class='clearfix'></div>
        <div class="form-group col-md-12">
            <div class="col-md-2">
                <a href="{{url('users/lists')}}">
                    <button type="button" class="btn btn-block btn-default"><i class="fa fa-times"></i> <b>Close</b></button>
                </a>
            </div>
            <div class="col-md-2 col-md-offset-6">
                @if(ACL::getAccsessRight('user','A'))
                <button type="submit" class="btn btn-block btn-primary" id="submit_btn" ><b>Save</b></button>
                @endif
            </div>
        </div>

        <div class="clearfix"></div>
    </div> <!--/panel-body-->
    {{--<input type="hidden" name="_token" value="{{ csrf_token() }}">--}}
    {!! Form::close() !!}

</div>

@endsection

@section('footer-script')

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.devbridge-autocomplete/1.2.24/jquery.autocomplete.min.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(function () {
    var _token = $('input[name="_token"]').val();
    $("#create_user_form").validate({
        errorPlacement: function () {
            return false;
        }
    });
});

$(document).ready(function () {
    var today = new Date();
    var yyyy = today.getFullYear();
    $('.datepicker').datetimepicker({
        viewMode: 'years',
        format: 'DD-MMM-YYYY',
        maxDate: (new Date()),
        minDate: '01/01/' + (yyyy - 60)
    });
});

$(document).ready(function () {
    $("#district").change(function () {
        var self = $(this);
        var districtId = $('#district').val();
        if (districtId !== '') {
            $(this).after('<span class="loading_data">Loading...</span>');
            $("#loaderImg").html("<img style='margin-top: -15px;' src='<?php echo url(); ?>/public/assets/images/ajax-loader.gif' alt='loading' />");
            $.ajax({
                type: "GET",
                url: "<?php echo url(); ?>/users/get-thana-by-district-id",
                data: {
                    districtId: districtId
                },
                success: function (response) {
                    var option = '<option value="">Select One</option>';
                    if (response.responseCode == 1) {
                        $.each(response.data, function (id, value) {
                            option += '<option value="' + id + '">' + value + '</option>';
                        });
                    }
                    $("#thana").html(option);
                    self.next().hide();
                }
            });
        }
    });
    $("#district").trigger('change');
});

$(".bank").autocomplete({
    source: function (request, response) {
        $.ajax({
            url: "{{url('users/get-bank')}}",
            dataType: "json",
            data: {
                q: request.term
            },
            success: function (data) {
                response(data);
            }
        });
    },
    response: function (event, ui) {
        if (ui.content.length === 0) {
            $(".empty-message").text("No results found");
            $(".bank").addClass("required error");
        } else {
            $(".empty-message").empty();
            $(".bank").removeClass("required error");
        }
    },
    select: function (event, data) {
        $('.group_name_hidden').val(data.item.id);
    }
});

$("#user_type").change(function () {
    var selected_u_type = $('#user_type').val();
    var logged_in_u_type = '<?php echo $logged_user_type ?>';
    if (logged_in_u_type == '1x101' || logged_in_u_type == '2x201') /*Sys Admin and IT admin*/
    {
        if (selected_u_type == '11x422') {  // 11x422 is bank admin
            $('#code_div').show();
            $('#code').addClass('required');
            $('#bank_div').show();
            $('#group_id').addClass('required');
            $('#airlines_div').hide();
            $('#airlines').removeClass('required');
            $('#sb_division_office').addClass('hidden');
            $('#district_thana').removeClass('hidden');
        } else if (selected_u_type == '7x711') { // 7x711 is SB Division Office               
            $('#airlines_div').hide();
            $('#airlines').removeClass('required');
            $('#code_div').hide();
            $('#code').removeClass('required');
            $('#bank_div').hide();
            $('#group_id').removeClass('required');
            $('#sb_division_office').removeClass('hidden');
            $('#district_thana').addClass('hidden');
        } else if (selected_u_type == '6x606') // 6x606 is Airlines (Flight Management)
        {
            $('#airlines_div').show();
            $('#airlines').addClass('required');
            $('#code_div').hide();
            $('#code').removeClass('required');
            $('#bank_div').hide();
            $('#group_id').removeClass('required');
            $('#sb_division_office').addClass('hidden');
            $('#district_thana').addClass('hidden');
            $('#district').removeClass('required');
            $('select#district option').removeAttr("selected");
            $('#thana').removeClass('required');
        }
        else {
            $('#airlines_div').hide();
            $('#airlines').removeClass('required');
            $('#code_div').hide();
            $('#code').removeClass('required');
            $('#bank_div').hide();
            $('#group_id').removeClass('required');
            $('#sb_division_office').addClass('hidden');
            $('#district_thana').removeClass('hidden');
        }

    }
    else if (logged_in_u_type == '7x712') // SB Admin
    {
        if (selected_u_type == '7x711') // 7x711 is SB Division Office
        {
            $('#code_div').hide();
            $('#bank_div').hide();
            $('#group_id').removeClass('required');
            $('#sb_division_office').removeClass('hidden');
            $('#district_thana').addClass('hidden');
        }
        else {
            $('#code_div').hide();
            $('#bank_div').hide();
            $('#group_id').removeClass('required');
            $('#sb_division_office').addClass('hidden');
            $('#district_thana').removeClass('hidden');
        }
    } else if (logged_in_u_type == '10x411') {
        $('#district_thana').removeClass('hidden');
        $("#district").trigger('change');
    }
});
$('#user_type').trigger('change');

$("#code").blur(function () {
    var code = $(this).val().trim();
    if (code.length > 0 && code.length < 12) {
        $('.code-error').html('');
        $('#submit_btn').attr("disabled", false);
    } else {
        $('.code-error').html('Code number should be at least 1 character to maximum  11 characters!');
        $('#submit_btn').attr("disabled", true);
    }
});

$(".bank_id_select").on('change',function(){
    var bank_id = $(this).val();
    $.ajax({
        url: "{{url('users/get-bank-branch-list')}}",
        method: "get",
        dataType: "json",
        data: {
            bank_id:bank_id
        },
        success: function (data) {
            var result = '<option value="">Select One</option>';
            for(var i=0;i<data.length;i++){
                result+='<option value="'+data[i].id+'">'+data[i].name+'</option>';
            }
            $("#bank_branch_id").html(result);
        }
    });
});

</script>
@endsection
