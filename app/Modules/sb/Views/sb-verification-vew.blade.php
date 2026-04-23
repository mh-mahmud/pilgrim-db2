@extends('layouts.admin')

@section('page_heading',trans('messages.pilgrim_list_sb'))

@section('content')
    <?php $accessMode=ACL::getAccsessRight('sb');
    if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
    ?>

    <div class="col-lg-12">
        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="container">
                    <?php
                        $urlUploaded = "/sbupload/sb_{$getCsvInfo->tracking_no}_uploaded.{$getCsvInfo->file_ext}";
                        $urlSuccess = "/sbupload/sb_{$getCsvInfo->tracking_no}_success.{$getCsvInfo->file_ext}";
                        $urlError = "/sbupload/sb_{$getCsvInfo->tracking_no}_error.{$getCsvInfo->file_ext}";
                    ?>
                    {{file_exists($urlUploaded)}}
                    @if(file_exists(public_path($urlUploaded)))
                        <a href="{{$urlUploaded}}" class="btn btn-link" style="color:#fff;text-decoration:none;font-weight:bold;" role="button"><i class="fa fa-cloud-download" aria-hidden="true"></i> Uploaded File</a>
                    @endif
                    @if(file_exists(public_path($urlSuccess)))
                        <a href="{{$urlSuccess}}" class="btn btn-link" style="color:#fff;text-decoration:none;font-weight:bold;" role="button"><i class="fa fa-cloud-download" aria-hidden="true"></i> Success File</a>
                    @endif
                    @if(file_exists(public_path($urlError)))
                        <a href="{{$urlError}}" class="btn btn-link" style="color:#fff;text-decoration:none;font-weight:bold;" role="button"><i class="fa fa-cloud-download" aria-hidden="true"></i> Error File</a>
                    @endif
                </div>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                {{--Multiple Selection For SB Division office--}}
                <div class="col-lg-8">
                    <div class="form-group" style="clear: both">
                        <label  class="col-lg-4 text-left"> District</label>
                        <div class="col-lg-6">
                            {{$getCsvInfo->area_nm}}
                            ( {{$getCsvInfo->area_nm_ban}} )
                        </div>
                    </div>

                    <div class="form-group" style="clear: both">
                        <label  class="col-lg-4 text-left"> SB User</label>
                        <div class="col-lg-6">
                            {{$getCsvInfo->user_full_name}}
                        </div>
                    </div>
                    <div class="form-group" style="clear: both">
                        <label  class="col-lg-4 text-left"> SB Ref.no</label>
                        <div class="col-lg-6">
                            {{$getCsvInfo->ref_no}}
                        </div>
                    </div>
                    <div class="form-group" style="clear: both">
                        <label  class="col-lg-4 text-left"> Tracking ID</label>
                        <div class="col-lg-6">
                            {{$getCsvInfo->tracking_no}}
                        </div>
                    </div>
                </div>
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

                <div class="table-responsive" style="clear:both">
                    <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>Tracking ID</th>
                            <th>Serial No</th>
                            <th>Name</th>
                            <th>Results</th>
                            <th>Ref. No</th>
                            <th>Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        <div class="errormsg"></div>
                        @foreach($getCsvDetails as $getCsvDetail)
                            <tr>
                                <td>{{$getCsvDetail->tracking_no}}</td>
                                <td>{{$getCsvDetail->serial_no}}</td>
                                <td>{{$getCsvDetail->name}}</td>
                                <td>{{$getCsvDetail->result}}</td>
                                <td>{{$getCsvDetail->ref_no}}</td>
                                <td>{{$getCsvDetail->date}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="col-md-12">
                    <div class="pull-left">
                        <a href="{{URL::to('/sb/csv-list')}}" class="btn btn-default">Close</a>
                    </div>
                    <div class="text-right" style="">
                        @if($getCsvInfo->created_by!=Auth::user()->id && $getCsvInfo->status==0)
                            {!! Form::open(['url' => 'sb/approveVerification/'.Request::segment(3), 'method' => 'post', 'class' => 'form-horizontal col-md-2', 'role' => 'form']) !!}
                            <button type="submit" class="btn btn-success"  id="approveBtn">
                                <i class="fa fa-check"></i> Approve</button>
                            {!! Form::close() !!}
                        @endif
                    </div>
                </div>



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

        $("#downloadCsv").on('click', function () {
            var checkedboxesCount = document.querySelectorAll('input[name="selectSBReport[]"]:checked').length;
            for(var i=0, n=checkboxesaa.length;i<n;i++) {
                getSelected.push(checkboxesaa[i].value);
            }
            $.ajax({
                type: "POST",
                url: "<?php echo url(); ?>/sb/downloadSbCsv/",
                data: {
                    selectedSB: getSelected
                },
                success: function (response) {

                }
            });
            console.log('fasdf');
            return false;
        });

        /*function selectAllSV(source) {
            checkboxes = document.getElementsByName('selectSBReport[]');
            for(var i=0, n=checkboxes.length;i<n;i++) {
                checkboxes[i].checked = source.checked;
            }
        }

        function eachSelect(source){
            var selectAlld = document.getElementsByName('selectAll[]');
            var checkboxesCount = document.getElementsByName('selectSBReport[]').length;
            var checkedboxesCount = document.querySelectorAll('input[name="selectSBReport[]"]:checked').length;
            if(checkboxesCount == checkedboxesCount){
                selectAlld[0].checked = true;
            }
        }*/
    </script>
@endsection
