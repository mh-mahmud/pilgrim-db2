@extends('layouts.admin')

@section('page_heading',trans('messages.agency_info_update_verify'))

@section('content')
    <?php $accessMode=ACL::getAccsessRight('settings');
    if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
    ?>
    <div class="col-lg-12">
        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        <div class="panel panel-primary">
            <div class="panel-heading">
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                {!! Form::open(array('url' => 'settings/agency/agency-wise-info-update/'.Request::segment(5),'method' => 'post', 'class' => 'form-horizontal', 'id' => 'agencyInfoVerify')) !!}
        <div class="col-lg-4">
            @if(!empty($count_status))
                <ul class="list-group">
                    <?php $total_count = 0; ?>
                    @foreach($count_status as $stKey=>$eachCount)
                        <li class="list-group-item"><span class="badge">{{$eachCount}}</span> {{$stKey}}</li>
                        <?php $total_count += $eachCount; ?>
                    @endforeach
                        <li class="list-group-item"><span class="badge">{{$total_count}}</span> মোট</li>
                </ul>
            @endif
        </div>

                <input type="hidden" name="excelUrl" value="{{Encryption::encode($excelUrl)}}"/>
                <div class="table-responsive" style="clear:both">
                    <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>License No</th>
                            <th>No of Pilgrim</th>
                            <th>No of Guide</th>
                            <th>No of Monazzem</th>
                            <th>No of Sticker</th>
                            <th>No of NRB Passport</th>
                            <th>No of Exchange Pilgrim</th>
                        </tr>
                        </thead>
                        <tbody>
                        <div class="errormsg"></div>
                            @foreach($excelData as $excelRow)
                                <tr>
                                    <td>{{$excelRow->license_no}}</td>
                                    <td>{{$excelRow->no_of_pilgrim}}</td>
                                    <td>{{$excelRow->no_of_guide}}</td>
                                    <td>{{$excelRow->no_of_monazzem}}</td>
                                    <td>{{$excelRow->no_of_sticker}}</td>
                                    <td>{{$excelRow->no_of_nrb_passport}}</td>
                                    <td>{{$excelRow->no_of_exchange_pilgrim}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-md-12">
                    <div class="pull-left">
                        <a href="{{URL::to('settings/view-session/'.Request::segment(5))}}" class="btn btn-default">Cancel</a>
                    </div>
                    <div class="pull-right">
                        <button type="submit" id="saveCsvData" class="btn btn-primary">Update</button>
                    </div>
                </div>
                {!! Form::close() !!}<!-- /.form end -->

            </div>
            <!-- /.panel-body -->
        </div>
        <!-- /.panel -->
    </div>
    <!-- /.col-lg-12 -->

@endsection

@section('footer-script')

    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.devbridge-autocomplete/1.2.24/jquery.autocomplete.min.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
    <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

    <script>
        $(document).ready(function () {
            $("#saveCsvData").on('click', function () {
                var errorCheck = 0;
                var district = $('#district').val();
                var sbUser = $('#sbUser').val();
                var sbRefNo = $('#sb-ref-no').val();
                if (district.trim() == '') {
                    alert("Please select a district");
                    $('#district').addClass('error');
                    return false;
                } else {
                    $('#district').removeClass('error');
                }

                if (sbUser.trim() == '') {
                    alert("Please select a sb user");
                    $('#sbUser').addClass('error');
                    return false;
                } else {
                    $('#sbUser').removeClass('error');
                }

                if (sbRefNo.trim() == '') {
                    alert("Please enter sv ref. no name");
                    $('#sb-ref-no').addClass('error');
                    return false;
                } else {
                    $('#sb-ref-no').removeClass('error');
                }

                $('.userResults').each(function() {
                    var totalCount = $(this).val().length;
                    if(totalCount < 1 ) {
                        $(this).addClass('error');
                        errorCheck = 1;
                    }
                    else {
                        $(this).removeClass('error');
                    }

                });
                if(errorCheck === 1)
                return false;

            });




            $("#district").change(function () {
                var self = $(this);
                var districtId = $('#district').val();
                if (districtId !== '') {
                    $(this).after('<span class="loading_data">Loading...</span>');
                    $("#loaderImg").html("<img style='margin-top: -15px;' src='<?php echo url(); ?>/public/assets/images/ajax-loader.gif' alt='loading' />");
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/sb/get-sb-user-by-district-id",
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
                            $("#sbUser").html(option);
                            self.next().hide();
                        }
                    });
                }
            });
            $("#district").trigger('change');
        });

    </script>
@endsection
