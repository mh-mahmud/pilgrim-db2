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
                {!! Form::open(['url' => 'pilgrim/search','method' => 'get','id' => 'sb-search'])!!}
                <div class="col-md-6 input-group custom-search-form">

                </div>
                {!! Form::close()!!}
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                {!! Form::open(array('url' => 'sb/save-verification-data/','method' => 'post', 'class' => 'form-horizontal', 'id' => 'sbDetails',
                'enctype' =>'multipart/form-data', 'files' => 'true')) !!}

                {{--Multiple Selection For SB Division office--}}
        <div class="col-lg-8">
            @if(Auth::user()->user_type !='3x300') {{-- For MoRA/HO/HAAB --}}
            <div id="" class="">
                <div class="form-group has-feedback {{ $errors->has('district') ? 'has-error' : ''}}">
                    <label  class="col-lg-3 text-left required-star"> District</label>
                    <div class="col-lg-6">
                        {!! Form::select('district', $districts2, Auth::user()->district, ['class'=>'form-control required', 'id'=>"district"]) !!}
                        @if($errors->first('district'))
                            <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('district','') }}</em>
                    </span>
                        @endif
                    </div>
                </div>
                <div class="form-group{{ $errors->has('sbUser') ? 'has-error' : ''}}" id="sb_user">
                    <label  class="col-lg-3 text-left required-star"> SB User</label>
                    <div class="col-lg-6">
                        {!! Form::select('sbUser', [], '', $attributes = array('class'=>'form-control required',
                        'placeholder' => 'Select User', 'id'=>"sbUser")) !!}
                        @if($errors->first('sbUser'))
                            <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('sbUser','') }}</em>
                    </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <div class="form-group{{ $errors->has('refNo') ? 'has-error' : ''}}" id="sb_ref_no">
                <label  class="col-lg-3 text-left required-star"> SB Ref.no</label>
                <div class="col-lg-6">
                    {!! Form::text('refNo', '', ['class'=>'form-control required', 'id'=>"sb-ref-no"]) !!}
                    @if($errors->first('refNo'))
                        <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('refNo','') }}</em>
                    </span>
                    @endif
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

                <input type="hidden" name="excelUrl" value="{{$excelUrl}}"/>
                <div class="table-responsive" style="clear:both">
                    <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>Serial No</th>
                            <th>Tracking ID</th>
                            <th>Name</th>
                            <th>Results</th>
                            <th>Ref. No</th>
                            <th>Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        <div class="errormsg"></div>
                            @foreach($excelData as $excelRow)
                                <tr>
                                    <td @if(empty($pilgrimIn[$excelRow->tracking_no])) class="error" @endif>{{$excelRow->vr_no}}</td>
                                    <td @if(empty($pilgrimIn[$excelRow->tracking_no])) class="error" @endif>{{$excelRow->tracking_no}}</td>
                                    <td>{{$excelRow->pilgrimnameinbangla}} @if(!empty($pilgrimIn[$excelRow->tracking_no])) {{'( '.$pilgrimIn[$excelRow->tracking_no]->full_name_bangla.' )'}} @endif</td>
                                    <td @if(empty($sbStatus[$excelRow->tracking_no])) class="error" @endif>@if(!empty($sbStatus[$excelRow->tracking_no])) {{$sbStatus[$excelRow->tracking_no]->status}}
                                        @else
                                            {!! Form::select("UserResults[$excelRow->tracking_no]", $sbStatusAll, '', $attributes = array('class'=>'form-control required userResults',
      'placeholder' => 'User Results')) !!}
                                        @endif
                                    </td>
                                    <td>{{$excelRow->memo_no}}</td>
                                    <td>{{$excelRow->memo_date}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-md-12">
                    <div class="pull-left">
                        <a href="{{URL::to('/sb/csv-list')}}" class="btn btn-default">Cancel</a>
                    </div>
                    <div class="pull-right">
                        @if(!$has_error_rec)
                            <button type="submit" id="saveCsvData" class="btn btn-primary">Save & Draft</button>
                        @endif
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
