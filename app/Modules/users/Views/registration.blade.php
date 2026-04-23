@extends('layouts.front')

@section("content")
    <?php
    $dev_app_mode = 80;
    $uat_app_mode = 50;
    $training_app_mode = 60;
    $live_app_mode = 80;
    $live_prps_app_mode = 90;

    $title_txt = trans('messages.prp_home_title_u');
    if(env('APP_MODE') == $uat_app_mode)
    {
        $title_txt = trans('messages.prp_home_title_u');
    }
    else if(env('APP_MODE') == $training_app_mode)
    {
        $title_txt = trans('messages.prp_home_title_t');
    }
    ?>

<header style="width: 100%; height: auto; opacity:0.8;">
    <div class="col-md-12 text-center">
        <div class="col-md-4"></div>
        <div class="col-md-4"  style="margin-top:5px;">
            <span  style="opacity: 1.0 !important;">
                <img width="70" alt="Logo" src="/assets/images/govt_logo.png"/>
            </span>
            <h3 class="less-padding">{!!trans('messages.prp_owner')!!}</h3>
            <hr class="hr " />
            <h4><strong>{{$title_txt}}</strong></h4>
        </div>
        <div class="col-md-4"></div>
    </div>
    <div class="clearfix"> <br></div>   
</header>

<div class="col-md-12">
    <div class="col-md-1"></div>
    <div class="col-md-10">
        <hr class="top-border"/>
    </div>
    <div class="col-md-1"></div>
</div>

<div class="container" style="margin-top:30px;">
    <div class="row">
        <div class="col-md-10 col-md-offset-1" style="background: azure; opacity:0.9; border-radius:8px;">
            <h3 class="text-center">নিবন্ধন করুন</h3>
            @if(Session::has('success'))
            <div class="alert alert-success">
                {!!Session::get('success') !!}
                {!! link_to('users/resendMail?tmp='.Input::get('tmp'), 'Resend Email', array('class' => 'btn btn-primary btn-sm')) !!}
                <!--user_email-->
            </div>
            @endif
            @if(Session::has('verifyNo'))
            <div class="alert alert-warning text-center">
                {{ Session::get('verifyNo') }}
                {!! link_to('users/resendMail', 'Resend Email', array('class' => 'btn btn-primary btn-sm')) !!}
                <!--user_email-->
            </div>
            @endif
            @if(Session::has('verifyYes'))
            <div class="alert alert-danger text-center">
                {{ Session::get('verifyYes') }}
                {!! link_to('forget-password', 'Reset Password', array('class' => 'btn btn-primary btn-sm')) !!}
                <!--user_email-->
            </div>
            @endif
            @if(Session::has('error'))
            <div class="alert alert-warning">
                {{ Session::get('error') }}
            </div>
            @endif
            <hr/>
            <div class="col-md-6 col-sm-6">

                {!! Form::open(array('url' => '/users/store','method' => 'patch', 'class' => 'form-horizontal', 'id' => 'reg_form',
                'enctype' =>'multipart/form-data', 'files' => 'true')) !!}

                <fieldset>
                    <div class="form-group has-feedback {{ $errors->has('user_full_name') ? 'has-error' : ''}}">
                        <label  class="col-md-4 text-left required-star">নাম</label>

                        <div class="col-md-8">
                            {!! Form::text('user_full_name', $value = null, $attributes = array('class'=>'form-control textOnly required','placeholder'=>'Enter your Name',
                            'id'=>"user_full_name")) !!}
                            <span class="glyphicon glyphicon-user form-control-feedback"></span>
                            @if($errors->first('user_full_name'))
                            <span class="control-label">
                                <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('user_full_name','') }}</em>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group has-feedback {{ $errors->has('user_type') ? 'has-error' : ''}}">
                        <label  class="col-md-4 text-left required-star">ব্যবহারকারীর ধরণ</label>
                        <div class="col-md-8">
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
                        <label  class="col-md-4 text-left required-star">জাতীয় পরিচয়পত্রের নম্বর</label>
                        <div class="col-md-8">
                            {!! Form::text('user_nid', $value = null, $attributes = array('class'=>'form-control required','placeholder'=>'Enter your National ID No.','id'=>"user_nid")) !!}
                            <span class="glyphicon glyphicon-flag form-control-feedback"></span>
                            @if($errors->first('user_nid'))
                            <span class="control-label">
                                <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('user_nid','') }}</em>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group has-feedback {{$errors->has('user_DOB') ? 'has-error' : ''}}">
                        {!! Form::label('user_DOB','জন্ম তারিখ',['class'=>'col-md-4 text-left required-star']) !!}
                        <div class="col-md-8">
                            <div class="datepicker input-group date" data-date="12-03-2015" data-date-format="dd-mm-yyyy">
                                {!! Form::text('user_DOB', '', ['class'=>'form-control required']) !!}
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>

                        </div>
                    </div>

                    <div class="form-group has-feedback {{ $errors->has('user_phone') ? 'has-error' : ''}}">
                        <label  class="col-md-4 text-left required-star">মোবাইল নাম্বার</label>
                        <div class="col-md-8">
                            {!! Form::text('user_phone', $value = null, $attributes = array('class'=>'form-control required mobile_number_validation', 'maxlength'=>"20",
                            'placeholder'=>'Enter your Mobile Number','id'=>"user_phone")) !!}
                            <span class="text-danger mobile_number_error"></span>
                            <span class="glyphicon glyphicon-phone form-control-feedback"></span>
                            @if($errors->first('user_phone'))
                            <span  class="control-label">
                                <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('user_phone','') }}</em>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group has-feedback {{ $errors->has('user_email') ? 'has-error' : ''}}">
                        <label  class="col-md-4 text-left  required-star">ইমেইল অ্যাড্রেস </label>
                        <div class="col-md-8">
                            {!! Form::text('user_email', $value = null, $attributes = array('class'=>'form-control email required',
                            'placeholder'=>'Enter your Email Address','id'=>"user_email")) !!}
                            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                            @if($errors->first('user_email'))
                            <span  class="control-label">
                                <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('user_email','') }}</em>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group has-feedback {{ $errors->has('authorization_file') ? 'has-error' : ''}}">
                        <label  class="col-md-4 text-left">অনুমতিপত্র</label>

                        <div class="col-md-8">
                            <div id="auth_file_tmp_err" style="color: red;"></div>
                            <img src="" class="profile-user-img img-responsive hidden"  alt="Profile Picture" id="uploaded_pic"  style='height: 150px;width: 100%'/>
                            {!! Form::file('authorization_file',['onchange'=>'readURL(this)','data-type'=>'auth_file_tmp','style'=>'width:100%']) !!}
                            <button class="btn btn-xs btn-primary hidden change_btn" type="button">Change</button>
                            <span style="font-size: 9px; color: grey">
                                {{ $doc_config }}
                            </span>
                            @if($errors->first('authorization_file'))
                            <span  class="control-label">
                                <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('authorization_file','') }}</em>
                            </span>
                            @endif
                            <br/>
                            <a href="/assets/images/sample_auth_letter.png" target="_blank"> Download a sample copy </a>
                            <br/>
                            <div class="progress hidden" id="upload_progress">
                                <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" 
                                     style="width: 100%">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right  {{$errors->has('g-recaptcha-response') ? 'has-error' : ''}}">
                        <div class="col-md-12">
                            {!! Recaptcha::render() !!}
                            {!! $errors->first('g-recaptcha-response','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <div class='clearfix'></div>
                    <div class="form-group">
                        <div class="col-md-4 col-md-offset-8">
                            <button type="submit" class="btn btn-block btn-primary"><b>Submit</b></button>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group">
                        <div class="col-md-12 col-md-offset-2">
                            Already have an account? <b>{!! link_to('users/login', 'Login', array('class' => '')) !!}</b>
                        </div>
                    </div>
                </fieldset>


                {{--<input type="hidden" name="_token" value="{{ csrf_token() }}">--}}
                {!! Form::close() !!}
                <div class="clearfix"></div>
            </div>
            <div class="col-md-6 col-sm-6" style="border-left:1px grey dotted;">
                <div id="tips">
                    <h4>সাইন-আপ সম্পর্কিত পরামর্শ</h4>
                    <hr>
                    <!--                    <h6>আপনি এখানে গুগল অ্যাকাউন্টের মাধ্যমে সাইন-আপ করতে পারবেন এবং আমরা সেটারই পরামর্শ দিয়ে থাকি। </h6>
                                        গুগল অ্যাকাউন্টের মাধ্যমে সাইন-আপ করার জন্য নিম্নোক্ত ধাপগুলো অনুসরণ করতে পারেন।
                                        <ul style="list-style-type: none;">
                                            <li>১. উপরে বামে লাল বাটনটিতে ক্লিক করুন।</li>
                                            <li>২. যদি আপনি গুগলে সাইন-ইন করা অবস্থায় না থাকেন, তাহলে আপনাকে সাইন-ইন করে নিতে হবে।</li>
                                            <li>৩. আপনি যদি ইতোমধ্যে গুগলে সাইন ইন করা অবস্থায় থাকেন, তাহলে আপনার অথ্যগুলো গুগল থেকে সরাসরি ফর্মে চলে আসবে।</li>
                                            <li>৪. কোন তথ্য বাদ পড়ে গেলে সেগুলো ফর্মে যোগ করুন, এবং "নিবন্ধন" বাটনে ক্লিক করুন।</li>
                                        </ul>-->

                    <!--<br>-->

                    <h5> আপনি <!--গুগল অ্যাকাউন্ট ব্যবহার করতে না চাইলে--> নিম্নোক্ত ধাপগুলো অনুসরণ করে ফর্মটি পূরণ করুন।</h5>
                    <ul style="list-style-type: none;">
                        <li>১. প্রতিটি ঘর উপযুক্ত তথ্যসহ পূরণ করুন।</li>
                        <li>২.জাতীয় পরিচয়পত্রের নম্বর (NID) সঠিকভাবে পূরণ করতে হবে। এটি নির্বাচন কমিশনের ডাটাবেজ থেকে স্বয়ংক্রিয়ভাবে সত্যায়িত হয়ে আসবে।</li>
                        <li>৩. অনুমতি পত্রের স্ক্যান করা কপি আপলোড করুন। NID দেওয়ার পরেই অনুমতিপত্র আপলোড করা যাবে। </li>
                        <!--<li>৩. ছবি আপলোড করুন।</li>-->
                    </ul>

                    <!--            <h6>ব্যবহারকারীর ধরণ (User Type) কি হবে? </h6>
                                        <ul>
                                            <li>১. আপনি যদি সাধারণ ব্যবহারকারী হন, তবে বহিরাগত ব্যবহারকারী (External User) নির্বাচন করুন।</li>
                                            <li>২. যদি আপনি স্বরাষ্ট্র-মন্ত্রাণালয়ের নিজস্ব ব্যবহারকারী হন, তবে অভ্যন্তরীণ ব্যবহারকারী (External User) নির্বাচন করুন।</li>
                                        </ul> -->
                    <br/>
                    <h5> অনুমতি পত্র (Authorization Letter) কী?</h5>
                    <p>
                        আপনি যে প্রতিষ্ঠানের পক্ষে কাজ করতে চান, সেই প্রতিষ্ঠানটির ব্যবস্থাপনা পরিচালক / প্রধান ব্যক্তি কর্তৃক স্বাক্ষরিত একটি সম্মতি পত্র,
                        যা তাদের Letter Head প্যাডে প্রিন্ট করা হয়ে থাকে।
                    </p>

                    <!--                     <h6> ছবির মাপ / ধরণ কি হবে এবং কেন লাগবে?</h6>
                                                <p>
                                                    ছবিটি আপনার প্রোফাইলে বিভিন্ন সময় ব্যবহার করা হবে এবং এটি ১৫০ x ১৭৫ পিক্সেল (পাসপোর্ট সাইজ) gif, jpg অথবা png ফরম্যাটে সর্বোচ্চ ৫০ কিলোবাইটের ভিতরে হতে হবে।
                                                    <br> আপনি গুগল অ্যাকাউন্ট ব্যবহার করলে আলাদা করে ছবি প্রয়োজন হবে না।
                                                </p> -->
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>

@endsection

@section('footer-script')
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(function () {
        var _token = $('input[name="_token"]').val();
        $("#reg_form").validate({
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
</script>
@endsection
