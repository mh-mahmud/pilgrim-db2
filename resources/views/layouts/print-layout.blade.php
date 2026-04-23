<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en" class="no-js">
<!--<![endif]-->
<head>
    <meta charset="utf-8"/>
    <title>..::Pilgrim-DB</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <meta content="" name="description"/>
    <meta content="" name="author"/>

    <link rel="stylesheet" href="{{ asset("assets/stylesheets/styles.css") }}" />
    <link rel="stylesheet" href="{{ asset("assets/scripts/datatable/dataTables.bootstrap.min.css") }}" />
    <link rel="stylesheet" href="{{ asset("assets/scripts/datatable/responsive.bootstrap.min.css") }}" />

    <link rel="stylesheet" href="{{ asset("assets/stylesheets/bootstrap-datetimepicker.css") }}" />

    <link rel="stylesheet" href="{{ asset("assets/stylesheets/custom.css") }}" />

</head>
<body>
@yield('body')
<!-- jQuery -->
<script src="{{ asset("assets/scripts/jquery.min.js") }}" src="" type="text/javascript"></script>

<script src="{{ asset("assets/scripts/config.js") }}"></script>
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
<script src="{{ asset("assets/scripts/moment.min.js") }}"></script>
<script src="{{ asset("assets/scripts/bootstrap-datetimepicker.js") }}"></script>
<script type="text/javascript">
var base_url ='{{url()}}';
</script>
<script src="{{ asset("assets/scripts/image-processing.js") }}"></script>

@yield('footer-script')
</body>
</html>