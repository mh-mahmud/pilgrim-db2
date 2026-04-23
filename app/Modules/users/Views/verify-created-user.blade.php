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
                {!! Form::open(array('url' => '/users/created-user-verification/'.$encrypted_token,'method' => 'patch', 'class' => 'form-horizontal',
                'id'=> 'vreg_form')) !!}

                <div class="col-md-12 col-sm-12">
                    <h3>প্রাক্‌-নিবন্ধন সিস্টেম ব্যবহারের শর্তাবলী</h3>
                    প্রাক্‌-নিবন্ধন সিস্টেম ব্যবহার করার জন্য কর্তৃপক্ষ নির্ধারিত শর্তাবলী নিম্নরূপ - 
                    <ul>
                        <li>ব্যবহারকারী হিসেবে যাবতীয় তথ্যাবলী সঠিকভাবে প্রদান করা হয়েছে।</li>
                        <li>আমি নিজে <!--ব্যবহারকারী হিসাবে তথ্যপূরণ করেছি এবং--> এই তথ্যাবলীর দায়-দায়িত্ব গ্রহণ করবো। কোন তথ্য ভুল প্রদান করা হলে তা নিজ দায়িত্বে সংশোধন করবো।</li>
                        <li>প্রাক্‌-নিবন্ধন সিস্টেমের পাসওয়ার্ড মন্ত্রণালয় বা তাদের নিযুক্ত আইটি প্রতিষ্ঠান কোনভাবেই আমার কাছে চাইবে না, সুতরাং কারো কাছেই ইউজারনেইম ও পাসওয়ার্ড প্রদান করবো না।</li>
                        <li>এই পাসওয়ার্ড ব্যবহার করে যাবতীয় তথ্য প্রাদান করার দায়িত্ব সংশ্লিষ্ট ব্যবহারকারীর। এই বিষয়ে প্রাক্‌-নিবন্ধন সিস্টেম, ধর্ম মন্ত্রণালয় বা তাদের নিযুক্ত আইটি প্রতিষ্ঠান কোন ভাবেই দায়িত্ব বহন করবে না।</li>
                    </ul>
                </div>

                <div class="col-md-8"><br/></div>

                <div class="col-md-12">                    
                    <label>
                        {!! Form::checkbox('user_agreement', 1, null,  ['class'=>'required']) !!} 
                        &nbsp;
                        আমি উপোরক্ত শর্তাবলী পড়ে ও বুঝে, একমত পোষণ করে, ধর্ম মন্ত্রণালয়ের প্রাক্‌-নিবন্ধন সিস্টেমের ব্যবহারকারী হওয়ার সম্মতি প্রদান করছি।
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

<script>
$(function () {
    var _token = $('input[name="_token"]').val();
    $("#vreg_form").validate({
        errorPlacement: function () {
            return false;
        }
    });
});
</script>

<style>
    input[type="checkbox"].error{
        outline: 1px solid red
    }
</style>
@endsection