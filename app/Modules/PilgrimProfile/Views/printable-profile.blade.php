
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Profile of {{ $pilgrimInfo->full_name }}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ asset("assets/stylesheets/styles.css") }}" media="all" />

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body onload="window.print();">
<style>
    @page {
        size: 21cm 29.7cm;
        /*margin: 30mm 45mm 30mm 45mm; /* change the margins as you want them to be. */
    }
    *{
        font-size: 13px;
    }
    .table > thead > tr > th, .table > tbody > tr > th, .table > tfoot > tr > th, .table > thead > tr > td, .table > tbody > tr > td, .table > tfoot > tr > td {
        padding: 4px;
    }
</style>
<br/>
<div class="container">
    <div class="wrapper">
        <!-- Main content -->
        <section class="invoice">

            <!-- info row -->
            <div class="row invoice-info">

                <div class="col-sm-3 invoice-col" style="float: left;width:30%;text-align: center;">
                    <img src="{{ $pilgrim_image }}" class="img-responsive" width="100px" style="text-align: center;margin:0 auto;"/>

                    <h4>{{ $pilgrimInfo->full_name }}</h4>
                    <span>{{ $pilgrimInfo->pass_thana.', '.$pilgrimInfo->pass_district }}</span><br/>
                    <span>PID: {{ $pilgrimInfo->pilgrim_PID }}</span><br/>
                    <span>Mobile: {{ $pilgrimInfo->mobile }}</span><br/>
                    <span>Maktab No.: {{ $pilgrimInfo->muallem_no }}</span>
                </div>

                <!-- /.col -->
                <div class="col-sm-8 invoice-col" style="float: left;width:70%;">
                    <table class="table table-striped table-bordered" cellpadding="1px">
                        <tr>
                            <td>Son/Daughter of: </td>
                            <td>{{ $pilgrimInfo->father_name }} & {{ $pilgrimInfo->mother_name }}</td>
                        </tr>
                        <tr>
                            <td>Gender: </td>
                            <td>{{ ucfirst($pilgrimInfo->gender) }}</td>
                        </tr>
                        @if($pilgrimInfo->gender=='female')
                            <tr>
                                <td>Husband: </td>
                                <td>{{ $pilgrimInfo->husband_name }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td>Passport No: </td>
                            <td>{{ $pilgrimInfo->passport_no }}</td>
                        </tr>
                        <tr>
                            <td>House Info: </td>
                            <td>{{ "H#".$pilgrimInfo->house_no. " (".$pilgrimInfo->room_no.'), '.$pilgrimInfo->house_name.', '.$pilgrimInfo->house_area.', '.$pilgrimInfo->city }}</td>
                        </tr>
                        <tr>
                            <td>BD Mobile No: </td>
                            <td>{{ $pilgrimInfo->mobile }}</td>
                        </tr>
                        <tr>
                            <td>KSA Mobile No: </td>
                            <td>{{ $pilgrimInfo->ksa_mobile_no }}</td>
                        </tr>

                        <tr>
                            <td>Emergency Contact: </td>
                            <td>{{ $pilgrimInfo->emergency_address }}</td>
                        </tr>

                        <tr>
                            <td>Guide: </td>
                            <td>{{ $pilgrimInfo->guide_name.', PID: '.$pilgrimInfo->guide_pid.', Phone: '.$pilgrimInfo->guide_phone }}</td>
                        </tr>
                        <tr>
                            <td>Muallem Info: </td>
                            <td>{{ $pilgrimInfo->muallem_name.', Muallem No: '.$pilgrimInfo->muallem_no.', Phone: '.$pilgrimInfo->muallem_mobile }}</td>
                        </tr>
                        <tr>
                            <td>Monazzam Name: </td>
                            <td>@if(isset($monazzem->monazzem_name)){{ $monazzem->monazzem_name }} @endif</td>
                        </tr>
                        @if(isset($pilgrimInfo->agency_name))
                            <tr>
                                <td>Agency Info: </td>
                                <td>{{ $pilgrimInfo->agency_name.', Phone: '.$pilgrimInfo->agency_phone.', License: '.$pilgrimInfo->agency_license }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
                <!-- /.col -->

            </div>
            <!-- /.row -->

        </section>
        <!-- /.content -->
    </div>
    <!-- ./wrapper -->
</div>


</body>
</html>
