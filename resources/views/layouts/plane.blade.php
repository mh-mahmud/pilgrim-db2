<?php echo
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header('Content-Type: text/html');?>



<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en" class="no-js">
    <!--<![endif]-->
    <head>
        <meta charset="utf-8"/>
        <title>{!!trans('messages.app_title')!!}</title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <meta content="" name="description"/>
        <meta content="" name="author"/>

        <link rel="stylesheet" href="{{ asset("assets/stylesheets/styles.css") }}" />
        <link rel="stylesheet" href="{{ asset("assets/scripts/datatable/dataTables.bootstrap.min.css") }}" />
        <link rel="stylesheet" href="{{ asset("assets/scripts/datatable/responsive.bootstrap.min.css") }}" />

        <link rel="stylesheet" href="{{ asset("assets/stylesheets/bootstrap-datetimepicker.css") }}" />

        <link rel="stylesheet" href="{{ asset("assets/stylesheets/custom.css") }}" />
        <noscript>Sorry, your browser does not support JavaScript!</noscript>
        {{--hmis login modal--}}
        {{--<div id="hmis_login" class="modal fade" role="dialog">--}}
            {{--<div class="modal-dialog">--}}
                {{--<div class="modal-content">--}}
                    {{--<div class="modal-header">--}}
                    {{--<button type="button" class="close" data-dismiss="modal">&times;</button>--}}
                       {{--<h4 class="modal-title text-left">HMIS Login</h4>--}}
                    {{--</div>--}}
                    {{--<div class="modal-body">--}}
                        {{-------}}
                    {{--</div>--}}
                    {{--<div class="modal-footer">--}}
                        {{--<button type="button" class="btn btn-default">Login</button>--}}
                    {{--</div>--}}
                {{--</div>--}}
            {{--</div>--}}
        {{--</div>--}}
        {{--login modal end--}}
    </head>
    <body>
        @yield('body')
        @include('layouts.image_config')
        <!-- jQuery -->
        <script src="{{ asset("assets/scripts/jquery.min.js") }}" src="" type="text/javascript"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="{{ asset("assets/scripts/bootstrap.min.js") }}" src="" type="text/javascript"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="{{ asset("assets/scripts/metis-menu.min.js") }}" src="" type="text/javascript"></script>

        <!-- Morris Charts JavaScript -->
        <script src="{{ asset("assets/scripts/raphael-min.js") }}" src="" type="text/javascript"></script>

        <script src="{{ asset("assets/scripts/metis-menu.min.js") }}"></script>
        <!-- Custom Theme JavaScript -->
        <script src="{{ asset("assets/scripts/sb-admin-2.js") }}" src="" type="text/javascript"></script>


        <script src="{{ asset("assets/scripts/jquery.validate.js") }}"></script>
        <script src="{{ asset("assets/scripts/moment.js") }}"></script>
        <script src="{{ asset("assets/scripts/bootstrap-datetimepicker.js") }}"></script>

        <script src="{{ asset("assets/scripts/image-processing.js") }}"></script>

        @yield('footer-script')

        <script  type="text/javascript">
$("input[type=text]:not([class*='textOnly'],[class*='email'],[class*='number'],[class*='bnEng'],[class*='textOnlyEng'],[class*='datepicker'],\n\
[class*='mobile_number_validation'])").addClass('engOnly');
        </script>

        @if(Auth::user())
            <script type="text/javascript">
                var setSession = '';
                function getSession(){
                    $.get("/users/get-user-session", function(data, status){
                        if(data.responseCode == 1) {
                            setSession = setTimeout(getSession, 60000);
                        }else{
                            alert('Your session has been closed. Please login again');
                            window.location.replace('/login');
                        }
                    });
                }
                setSession = setTimeout(getSession, 60000);

                $('.submit_btn').click(function () {
                    $("#payment_done").validate({
                        errorPlacement: function () {
                            return false;
                        }
                    });
                    $(this).prop('disabled', true);
                    return true;
                })
            </script>
        @endif
    </body>
</html>