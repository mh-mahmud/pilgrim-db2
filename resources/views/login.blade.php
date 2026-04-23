@extends((( isset($_GET['app_key']) ) ? 'layouts.mobile' : 'layouts.plane' ))

@section ('body')
    <style>
        body {
            background: url('{{url()}}/assets/images/top_bg.jpg') no-repeat scroll 0 0;
        }
        .box-div {
            background: #d8eff7  none repeat scroll 0 0;
            border-radius: 8px;
        }
        .hr{
            border-top: 1px solid #d3d3d3;
            box-shadow: 0 1px #fff inset;
            margin: 0px;
            padding: 0px;
        }
        .company-info {
            color: #333;
            font-size: 12px;
            font-weight: normal;
            padding-bottom: 3px;
            padding-top: 2px;
            text-align: center;
        }
        .less-padding {
            padding: 1px;
            margin: 0px !important;
        }
        .top-border{
            border-top: 1px #1E398C solid !important;
            padding-bottom: 5px !important;
            margin-bottom: 5px !important;
            margin-top: 0px !important;
        }
        .col-md-offset-1{
            margin-left: 3.33%;
        }
        .text-left{
            text-align: left !important;
        }
        #public-training .glyphicon{
            padding-right: 20px!important;
        }
    </style>
    <script>
        function changeCaptcha() {
            $.ajax({
                type: "GET",
                url: '<?php echo url(); ?>/re-captcha',
                success: function (data) {
                    $("#rowCaptcha").html(data);
                }
            });
        }
    </script>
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

    <header style="width: 100%; height: auto; opacity:0.7;">
        <div class="col-md-12 text-center">
            <div class="col-md-4"></div>
            <div class="col-md-4"  style="margin-top:5px;">

                {!! Html::image('assets/images/govt_logo.png') !!}
                <h3 class="less-padding">{!!trans('messages.prp_owner')!!}</h3>
                <hr class="hr" />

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

    <div class="container" style="margin-top:20px;">

        <!-- Modal for udc login -->
        <div id="myModal" class="modal fade" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title text-center">লগিন বিষয়ক নির্দেশনা</h4>
                    </div>
                    <div class="modal-body">
                        <p>আপনি যদি <strong> ইউ.ডি.সি. এর নিজস্ব ব্যবহারকারী </strong> হন, তবে নিম্নোক্ত ধাপগুলো অনুসরণ করে প্রাক্‌-নিবন্ধন সিস্টেমে প্রবেশ করতে পারবেন।</p>
                        <ul style="list-style-type: none">
                            <li>১. ইউ.ডি.সি. এর পোর্টালের নিজস্ব ব্যবহারকারী হিসেবে আপনার ইউজার আইডি ও পাসওয়ার্ড দিয়ে ইউ.ডি.সি-র সিস্টেমে লগিন করুন। </li>
                            <li>২. ড্যাশবোর্ডের মেনু থেকে "ই-সেবা" চিহ্নিত বাটনের উপর মাউসের কার্সর (Cursor) ধরুন। </li>
                            <li>৩. "অন্যান্য সার্ভিস" চিহ্নিত আরেকটি বাটন দেখা যাবে, সেখানে ক্লিক করুন। </li>
                            <li>৪. পেইজ লোড হওয়ার পর "হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেম" বাটনে ক্লিক করুন। আপনাকে সরাসরি প্রাক্‌-নিবন্ধন সিস্টেমে প্রবেশ করিয়ে দেওয়া হবে। </li>
                            <li>৫. লগিন সংক্রান্ত কোন প্রশ্ন থাকলে আমাদের হেল্প-লাইন 09602666707 নম্বরে ফোন করুন। </li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info" onclick="window.location = 'http://dcms.e-service.gov.bd/home/login/'"><b>UDC User Login</b></button>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">

            <div class="col-md-11 col-md-offset-1">

                <div class="col-md-9">
                    @include('login-tab')
                </div>


                {{--<div class="col-md-2"></div>--}}
                <div class="col-md-3 box-div">
                    <div class="text-center">
                        <h3>User Access</h3>
                    </div>
                    <div class="pannel">
                        @if (count($errors))
                            <ul class="alert alert-danger">
                                @foreach($errors->all() as $error)
                                    <li>{!!$error!!}</li>
                                @endforeach
                            </ul>
                        @endif
                        {!!session()->has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'.session('success') .'</div>' : '' !!}
                        {!!session()->has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. session('error') .'</div>' : '' !!}
                        {!! Form::open(array('url' => 'login/check','method' => 'post', 'class' => '')) !!}
                        <fieldset>
                            <div class="form-group">
                                <input class="form-control" placeholder="E-mail" required name="email" value="{{old('email')}}" type="email" autofocus>
                            </div>
                            <div class="form-group">
                                <input class="form-control" placeholder="Password" required name="password" type="password">
                            </div>
                            <?php if (Session::get('hit') >= 3) { ?>
                            <div class="form-group">
                                <span id="rowCaptcha"><?php echo Captcha::img(); ?></span> <img onclick="changeCaptcha();" src="assets/images/refresh.png" class="reload" alt="Reload" />
                            </div>
                            <div class="form-group" style="margin-top: 15px;">
                                <input class="form-control required" required placeholder="Enter captcha code" name="captcha" type="text">
                            </div>
                            <?php } ?>
                            <div class="form-group">
                                <div class="col-md-12" style="padding: 0px !important; white-space: nowrap">
                                    <button type="submit" class="btn btn-primary pull-right"><b>Login</b></button>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <a href="#" class="pull-right" type="button" data-toggle="modal" data-target="#myModal">UDC User Login</a>
                                </div>
                                <div class="col-md-12 clearfix"><br/></div>
                                <div class="col-md-12">
                                <span class="pull-right">
                                    {!! link_to('forget-password', 'Forget Password?', array("class" => "text-right")) !!}
                                </span>
                                    <br/>
                                <span class="pull-right">
                                    New User? {!! link_to('users/create', 'Sign Up', array("class" => " ")) !!}
                                </span>
                                    <br/>
                                    <div class="pull-right">
                                        {!! link_to('users/support', 'Need Help?', array("class" => "text-right")) !!}
                                    </div>
                                </div>
                            </div>

                            <div class="clearfix"><br/><br/></div>
                            <br/><br/>
                            <div class="text-right">
                                <span style="font-size: smaller">Managed By</span>
                                <br/>
                                {!!  Html::image('assets/images/eserve.png','eserve logo',['width'=>'100']) !!}
                            </div>
                        </fieldset>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="footer">
        <div>
            <br/>
            <hr class="less-padding"/>
            <p class="company-info">
                <em>Managed by Business Automation Ltd. on behalf of Ministry of Religious Affairs, Bangladesh.</em>
            </p>
        </div>
    </div>
@stop
@section('footer-script')
    @include('partials.datatable-scripts')
    <script>
        $(document).ready(function () {
            $('.datepicker').datetimepicker({
                viewMode: 'years',
                format: 'DD-MMM-YYYY',
                maxDate: (new Date()),
                minDate: '01/01/1905'
            });
        });
        $(function () {
            $('#tracking_no').on('keyup change',function () {
                var tracking_no = $('#tracking_no').val();
                tracking_no = tracking_no.replace(/[^\w]/gi, '');
                return  $(this).val(tracking_no.toUpperCase());
            });
            $('.notice_heading').click(function () {
                $(this).parent().parent().find('.details').show();
                return false;
            });
//            #### training details information
            $('.training_heading').click(function () {
                $(this).hide();
                $(this).parent().parent().find('.training_details').show();
                return false;
            });

            $('#hal_nagat').click(function () {
                $('#loadHalNagatDiv').load('{{URL::to("/web/get-halnagat-info/PRE_HALNAGAT")}}');
            });
            $('#hajj_2016').click(function () {
                $('#loadHalNagatDivReg').load('{{URL::to("/web/get-halnagat-info/REG_HALNAGAT")}}');

            });
            $("#search-tab").on('click',function(){
                $("#dashboard_objects").html('loading...');
                if($("#dashboard_objects").length){
                    $.ajax({
                        type: "GET",
                        data:{
                            key:'AGENCY'
                        },
                        url: "<?php echo url(); ?>/web/get-object",
                        success: function (response) {
                            if (response.responseCode == 1) {
                                $("#dashboard_objects").html(response.data);
                            } else if (response.responseCode == 0) {
                                $("#dashboard_objects").html(response.data);
                            }
                        }
                    });
                }
            });


            $('.dod').each(function () {
                var obj = $(this);
                $.ajax({
                    type: "GET",
                    data:{
                        key: $(this).attr('id')
                    },
                    url: "<?php echo url(); ?>/web/page-object",
                    success: function (response) {
//                    console.log(response);
                        if (response.responseCode == 1) {
                            obj.html(response.data);
                        } else if (response.responseCode == 0) {
                            obj.html(response.data);
                        }
                    }
                });
            });
            $('.more_text a').click(function () {
                $('.more').removeClass('hidden');
                $(this).hide();
            });

            $('.clear').click(function () {
                $('#myForm').trigger("reset");
            });

            $('.house_picture').click(function () {
                $.ajax({
                    type: "GET",
//                    url: '/pilgrim-profile/view-nid-source/' + $(this).attr('nid') + '/' + $(this).attr('birthdate'),
                    url: '/web/get-picture',
                    data: {
                        picture_id : $('.house_picture').data('id'),
                        picture_type: 'house'
                    },
                    success: function (html_data) {
                        if (html_data != '')
                        {
                            $("#images").html(html_data);
                            $('#house_picture_modal').modal();
                        }
                    }
                });
            })


        });

//        Training Schedule for public users
        $(document).on('click','.scheduleDetails',function(e){
            btn = $(this);
            btn_content = btn.html();
            btn.html('<i class="fa fa-spinner fa-spin"></i> &nbsp;'+btn_content);
            var training_id = btn.attr('id');
            $.ajax({
                url: '/training-public/get-training-public-schedule',
                type: 'GET',
                data: {
                    training_id: training_id
                },
                success: function (response) {
                    btn.html(btn_content);
                    $(".scheduleInfo").html(response);
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(errorThrown);

                },
                beforeSend: function (xhr) {
                    console.log('before send');
                },
                complete: function () {
                    //completed
                }
            });
        });

//        Training application form for public users
        $(document).on('click','.applyForTraining',function(e){


            var schedule_id = $(this).attr('id');

            btn = $(this);
            btn_content = btn.html();
            btn.html('<i class="fa fa-spinner fa-spin"></i> &nbsp;'+btn_content);

            $.ajax({
                url: '/training-public/application-form',
                type: 'GET',
                data: {
                    //_token: $('input[name="_token"]').val(),
                    schedule_id: schedule_id
                },
                success: function (response) {
                    btn.html(btn_content);
                    $(".scheduleInfo").html(response);
                    $(".scheduleInfo").load();

                    // Triggering on datepicker on-success
                    $('.datepicker').datetimepicker({
                        viewMode: 'years',
                        format: 'DD-MMM-YYYY',
                        maxDate: (new Date()),
                        minDate: '01/01/1905'
                    });
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(errorThrown);

                },
                beforeSend: function (xhr) {
                    console.log('before send'.xhr);
                },
                complete: function () {
                    //completed
                }
            });
        });

//          email validation function
            function isValidEmailAddress(emailAddress) {
                var pattern = /^([a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+(\.[a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+)*|"((([ \t]*\r\n)?[ \t]+)?([\x01-\x08\x0b\x0c\x0e-\x1f\x7f\x21\x23-\x5b\x5d-\x7e\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|\\[\x01-\x09\x0b\x0c\x0d-\x7f\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))*(([ \t]*\r\n)?[ \t]+)?")@(([a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.)+([a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.?$/i;
                return pattern.test(emailAddress);
            };

//        phone Number Validation function
            function isValidPhoneNumber(phoneNumber) {
                var phone_pattern = /^(?:\+88|01)?(?:\d{11}|\d{13})$/;
                return phone_pattern.test(phoneNumber);
            };

//          Training Application form submit procedure
            $(document).on('click','.trainingFormSubmit',function(e){
                var name = $("input[name=name]").val();
                var email = $("input[name=email]").val();
                var phone = $("input[name=phone]").val();
                var district = $("input[name=district]").val();
                var trainee_nid = $("input[name=trainee_nid]").val();
                var bank = $("input[name=bank]").val();
                var agency = $("input[name=agency_license]").val();
                if( name == ''){
                    $("input[name=name]").addClass('error');
                    return false;
                }
                else {
                    $("input[name=name]").removeClass('error');
                }
                if( email == '' || !isValidEmailAddress(email))
                {
                    $("input[name=email]").addClass('error');
                    return false;
                }
                else {
                    $("input[name=email]").removeClass('error');
                }
                if( phone == '' || !isValidPhoneNumber(phone)){
                    $("input[name=phone]").addClass('error');
                    return false;
                }
                else {
                    $("input[name=phone]").removeClass('error');
                }
                if(district == ''){
                    $("input[name=district]").addClass('error');
                    return false;
                }
                else {
                    $("input[name=district]").removeClass('error');
                }
                if(trainee_nid == '' || !$.isNumeric($("input[name=trainee_nid]").val())){
                    $("input[name=trainee_nid]").addClass('error');
                    return false;
                }
                else {
                    $("input[name=agency_license]").removeClass('error');
                }
                if(bank!=undefined){
                    if(bank==''){
                        $("input[name=bank]").addClass('error');
                        return false;
                    }
                    else {
                        $("input[name=bank]").removeClass('error');
                    }
                }

                if(agency!=undefined) {
                    if (agency == '' || !$.isNumeric($("input[name=agency_license]").val())) {
                        $("input[name=agency_license]").addClass('error');
                        return false;
                    }
                    else {
                        $("input[name=agency_license]").removeClass('error');
                    }
                }

                $.ajax({
                    type:"POST",
                    url:'/apply',
                    data:$("#training-form").serialize(),
                    dataType: 'json',
                    success: function (response) {
                        if (response.responseCode == 1) {
                            $(".scheduleInfo").html(response.msg);
                        } else if (response.responseCode == 0) {
                            $(".scheduleInfo").html(response.msg);
                        }
                        else if (response.responseCode == 2) {
                            //alert(response.msg);
                            $('#err_msg').html(response.msg);
                            $('.err_msg_hide').show();
                        }
                        else if (response.responseCode == 3) {
                            //alert(response.msg);
                            $('#err_msg').html(response.msg);
                            $('.err_msg_hide').show();
                        }
                        else if (response.responseCode == 4) {
                            //alert(response.msg);
                            $('#err_msg').html(response.msg);
                            $('.err_msg_hide').show();
                        }
                        else if (response.responseCode == 5) {
                            $('#err_msg').html(response.msg);
                            $('.err_msg_hide').show();
                        }
                    },
                    error: function(data){
                    }
                })
            });

        function loadObject(key){
            var obj = $('.'+key);
            obj.after('<span class="loading_data">Loading...</span>');
            $.ajax({
                type: "GET",
                data: {
                    key: key
                },
                url: "<?php echo url(); ?>/web/get-object",
                success: function (response) {
                    if (response.responseCode == 1) {
                        obj.html(response.data);
                    } else if (response.responseCode == 0) {
                        obj.html(response.data);
                    }

                    $('#'+obj.find('.dataTable').attr('id')).dataTable({
                        "lengthChange": false,
                        'displayLength':15,
                        "dom": '<"top">t<"bottom"ifp><"clear">'
                    });
                    obj.next().hide();
                }
            });
        }


    </script>

    @if(env('CHAT_ENABLED') && (env('APP_MODE') != $uat_app_mode))

            <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
            var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
            s1.async=true;
            s1.src='https://embed.tawk.to/57666101ec8ca2561a06eafb/default';
            s1.charset='UTF-8';
            s1.setAttribute('crossorigin','*');
            s0.parentNode.insertBefore(s1,s0);
        })();
    </script>
    <!--End of Tawk.to Script-->

    @endif

@endsection