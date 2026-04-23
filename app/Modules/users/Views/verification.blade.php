@extends('layouts.front')

@section("content")

<div class="container" style="margin-top:30px;">
    <div class="row">
        <div class="col-md-10 col-md-offset-1" style="background: snow; opacity:0.88; border-radius:8px;">
            <h3 class="text-center">Verification</h3>
            @if(Session::has('success'))<div class="alert alert-success">{{ Session::get('success') }}</div>@endif
            @if(Session::has('error')) <div class="alert alert-warning">{{ Session::get('error') }}</div>@endif             
            <hr/>
            <div class="col-md-12 col-sm-12">
                {!! Form::open(array('url' => '/users/verification_store/'.$confirmationCode,'method' => 'patch', 'class' => 'form-horizontal',
                'id'=> 'vreg_form')) !!}
                <div class="col-md-6 col-sm-6">
                    <fieldset>
                        @if($user_type == '11x420') {{--For Bank--}}
                        <div class="form-group has-feedback {{ $errors->has('group_id') ? 'has-error' : ''}}">
                            <label  class="col-lg-3 text-left required-star"> ব্যাংক</label>
                            <div class="col-lg-9">
                                {{--{!! Form::text('group_name', $value = null, $attributes = array('class'=>'form-control required bank',--}}
                                {{--'placeholder'=>'Enter the Name of the Bank','id'=>"group_name",'onblur'=>'checkAutoComplete(this,"bank")')) !!}--}}
                                {!! Form::select('group_id', $bank_list, '', ['class'=>'form-control required', 'id'=>"group_id"]) !!}
{{--                                {!! Form::hidden('group_id','',array('class'=>'group_name_hidden required','id'=>'group_id')) !!}--}}
                                @if($errors->first('group_id'))
                                <span  class="control-label">
                                    <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('group_id','') }}</em>
                                </span>
                                @endif 
                                <p class="empty-message"></p>
                            </div>
                        </div>

                        <div class="form-group has-feedback {{ $errors->has('code') ? 'has-error' : ''}}">
                            <label  class="col-lg-3 text-left required-star"> ব্র্যাঞ্চ কোড</label>
                            <div class="col-lg-9">
                                {!! Form::text('code', $value = null, $attributes = array('class'=>'form-control required',
                                'placeholder'=>'Enter the Branch Code of the Bank','id'=>"code")) !!}
                                @if($errors->first('code'))
                                <span  class="control-label">
                                    <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('code','') }}</em>
                                </span>
                                @endif 
                            </div>
                        </div>
                        @endif

                        @if($user_type == '12x430') {{--For Hajj Agency--}}
                        <div class="form-group has-feedback {{ $errors->has('group_id') ? 'has-error' : ''}}">
                            <label  class="col-lg-3 text-left required-star"> এজেন্সি</label>
                            <!--<span id="loaderImg"></span>-->
                            <div class="col-lg-9">
                                {!! Form::text('group_id', $value = null, $attributes = array('class'=>'form-control required agency',
                                'placeholder'=>'Enter the Name of the Agency','id'=>"group_name",'onblur'=>'checkAutoComplete(this,"agency")')) !!}
                                {!! Form::hidden('group_id','',array('class'=>'group_name_hidden','id'=>'group_id')) !!}
                                @if($errors->first('group_id'))
                                <span  class="control-label">
                                    <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('group_id','') }}</em>
                                </span>
                                @endif  
                                <p class="empty-message"></p>
                            </div>
                        </div>
                        @endif

                        @if($user_type !='3x300') {{-- For MoRA/HO/HAAB --}}
                        <div class="form-group has-feedback {{ $errors->has('district') ? 'has-error' : ''}}">
                            <label  class="col-lg-3 text-left required-star"> জেলা</label>
                            <div class="col-lg-9">
                                {!! Form::select('district', $districts, '', ['class'=>'form-control required', 'id'=>"district"]) !!}                   
                                @if($errors->first('district'))
                                <span  class="control-label">
                                    <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('district','') }}</em>
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group has-feedback {{ $errors->has('thana') ? 'has-error' : ''}}">
                            <label  class="col-lg-3 text-left required-star"> থানা</label>
                            <div class="col-lg-9">
                                {!! Form::select('thana', [], '', $attributes = array('class'=>'form-control required', 
                                'placeholder' => 'Select district first', 'id'=>"thana")) !!}                   
                                @if($errors->first('thana'))
                                <span  class="control-label">
                                    <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('thana','') }}</em>
                                </span>
                                @endif  
                            </div>
                        </div>
                        @endif

                        @if($user_type == '10x414') {{--For UISC / UDC--}}
                        <div class="form-group has-feedback {{ $errors->has('group_id') ? 'has-error' : ''}}">
                            <label  class="col-lg-3 text-left required-star">ইউ.ডি.সি.</label>
                            <div class="col-lg-9 ui-widget">
                                {!! Form::text('group_name', $value = null, $attributes = array('class'=>'form-control required uisc',
                                'placeholder'=>'Enter the Name of the UISC','id'=>"group_name",'onblur'=>'checkAutoComplete(this,"UISC")')) !!}
                                {!! Form::hidden('group_id','',array('class'=>'group_name_hidden required','id'=>'group_id')) !!}
                                @if($errors->first('group_id'))
                                <span class="control-label">
                                    <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('group_id','') }}</em>
                                </span>
                                @endif  
                                <p class="empty-message"></p>
                            </div>
                        </div>

                        <div class="form-group has-feedback {{ $errors->has('code') ? 'has-error' : ''}}">
                            <label  class="col-lg-3 text-left required-star"> কোড</label>
                            <div class="col-lg-9">
                                {!! Form::text('code', $value = null, $attributes = array('class'=>'form-control required',
                                'placeholder'=>'Enter the Code of the UDC','id'=>"code")) !!}
                                @if($errors->first('code'))
                                <span  class="control-label">
                                    <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('code','') }}</em>
                                </span>
                                @endif 
                            </div>
                        </div>
                        @endif

                        <div class="form-group has-feedback {{ $errors->has('details') ? 'has-error' : ''}}">
                            <label  class="col-lg-3 text-left required-star"> মন্তব্য</label>
                            <div class="col-lg-9">
                                {!! Form::textarea('details', $value = null, $attributes = array('size' => '30x4','class'=>'form-control required',
                                'placeholder'=>'Details Information','id'=>"details")) !!}                           
                                @if($errors->first('details'))
                                <span  class="control-label">
                                    <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('details','') }}</em>
                                </span>
                                @endif                          
                            </div>
                        </div>
                    </fieldset>
                </div>

                <div class="col-md-6 col-sm-6">
                    <h3>প্রাক্‌-নিবন্ধন সিস্টেম ব্যবহারের শর্তাবলী</h3>
                    প্রাক্‌-নিবন্ধন সিস্টেম ব্যবহার করার জন্য কর্তৃপক্ষ নির্ধারিত শর্তাবলী নিম্নরূপ - 
                    <ul>
                        <li>ব্যবহারকারী হিসেবে যাবতীয় তথ্যাবলী সঠিকভাবে প্রদান করা হয়েছে।</li>
                        <li>আমি নিজে ব্যবহারকারী হিসাবে তথ্যপূরণ করেছি এবং এই তথ্যাবলীর দায়-দায়িত্ব গ্রহণ করবো।</li>
                        <li>প্রাক্‌-নিবন্ধন সিস্টেমের পাসওয়ার্ড মন্ত্রণালয় বা তাদের নিযুক্ত আইটি প্রতিষ্ঠান কোনভাবেই আমার কাছে চাইবে না, সুতরাং কারো কাছেই ইউজারনেইম ও পাসওয়ার্ড প্রদান করবো না।</li>
                        <li>এই পাসওয়ার্ড ব্যবহার করে যাবতীয় তথ্য প্রাদান করার দায়িত্ব সংশ্লিষ্ট ব্যবহারকারীর। এই বিষয়ে প্রাক্‌-নিবন্ধন সিস্টেম, ধর্ম মন্ত্রণালয় বা তাদের নিযুক্ত আইটি প্রতিষ্ঠান কোন ভাবেই দায়িত্ব বহন করবে না।</li>
                    </ul>
                </div>

                <div class="col-md-8"><br/></div>
                
                <div class="col-md-12">                    
                    <label>
                        {!! Form::checkbox('user_agreement', 1, null,  ['class'=>'required']) !!} 
                        &nbsp;
                        আমি উপরোক্ত শর্তাবলী পড়ে ও বুঝে, একমত পোষণ করে, ধর্ম মন্ত্রণালয়ের প্রাক্‌-নিবন্ধন সিস্টেমের ব্যবহারকারী হওয়ার সম্মতি প্রদান করছি।
                    </label>
                </div>
                
                <div class="col-md-8"><br/></div>

                <div class="col-md-8 col-md-offset-2">
                    <div class="form-group">
                        <div class="col-lg-5 col-lg-offset-3">
                            <button type="submit" class="btn btn-block btn-primary btn-large"><b>Save and Continue</b></button>
                        </div>
                    </div>
                    <div class="col-md-8"><br/></div>
                    <div class="form-group">
                        <div class="col-lg-12 col-lg-offset-3">
                            Already have an account? <b>{!! link_to('users/login', 'Login', array('class' => '')) !!}</b>
                        </div>
                    </div>             
                </div>             

                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <!--</form>-->
                {!! Form::close() !!}
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
</div>
@endsection 

@section('footer-script')
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.devbridge-autocomplete/1.2.24/jquery.autocomplete.min.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script>
$(function () {
    var _token = $('input[name="_token"]').val();
    $("#vreg_form").validate({
        errorPlacement: function () {
            return false;
        }
    });
    $(".uisc").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: "{{url('users/get-uisc')}}",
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
            } else {
                $(".empty-message").empty();
            }
        },
        select: function (event, data) {
            $('.group_name_hidden').val(data.item.id);
        }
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
    $(".agency").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: "{{url('users/get-agency')}}",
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
            } else {
                $(".empty-message").empty();
            }
        },
        select: function (event, data) {
            $('.group_name_hidden').val(data.item.id);
        }
    });
});
$(document).ready(function () {
    $("#district").change(function () {
        var districtId = $('#district').val();
        $(this).after('<span class="loading_data">Loading...</span>');
        var self = $(this);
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
                $(self).next().hide();
            }
    });
    });


});
</script>

<style>
    input[type="checkbox"].error{
        outline: 1px solid red
    }
</style>
@endsection