@extends('layouts.admin')

@section('page_heading',trans('messages.voucher_list'))

@section('content')
    <?php
    if(!ACL::getAccsessRight('group-payment', 'V'))
        die("No access right");
    ?>
    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        {!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal')) !!}
        <div class="modal-header">
            <!-- Modal -->
            <div class="modal fade" id="ProjectModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="frmAddProject"></div>
                </div>
            </div>
            <div class="modal fade" id="ProjectModalEdit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="frmAddProjectEdit"></div>
                </div>
            </div>
        </div>
        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-md-3">
                        <b>Voucher  Name :</b>
                        {{ $groupPaymentInfo->name }}
                    </div>
                    <div class="col-md-6">
                        <b>Voucher  No :</b>
                        {{ $groupPaymentInfo->tracking_no }}
                    </div>



                    <!-- -->


                    <div class="col-md-3 text-right">
                            @if($voucherInfo->payment_status == 0 && ACL::getAccsessRight('group-payment', 'E'))
                                @if($voucherInfo->is_locked == 1)
                                    <div class="">
                                        <a href="{{url('group-payment/pre-reg-voucher/voucher/unlock/'.Encryption::encodeId($voucherInfo->id))}}"  class="btn btn-info">
                                            {!! Html::image("assets/images/lock-icon2.png", "Unlocked",['title'=>'Click to unlock']) !!}
                                            Click to unlock
                                        </a>
                                    </div>
                                @else
                                    <div class="">
                                        <a href="{{url('group-payment/pre-reg-voucher/voucher/lock/'.Encryption::encodeId($voucherInfo->id))}}" class="btn btn-info">
                                            {!! Html::image("assets/images/Lock-icon_2.png", "Locked",['title'=>'Click to lock']) !!}
                                            Click to lock
                                        </a>
                                    </div>
                                @endif
                            @endif
                    </div>



                    <!-- -->



                </div>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-12">

                        <div class="row">
                            <div class="col-md-5">
                                <dl class="dl-horizontal">
                                    <dt>Voucher Name: </dt>
                                    <dd>{{$groupPaymentInfo->name}}</dd>
                                    <dt>Bank Name : </dt>
                                    <dd>{{$groupPaymentInfo->bank_name}}</dd>
                                    <dt>Depositor Name : </dt>
                                    <dd>{{$groupPaymentInfo->depositor_name}}</dd>
                                    <dt>Address : </dt>
                                    <dd>{{$groupPaymentInfo->depositor_address}}</dd>

                                </dl>
                            </div>
                            <div class="col-md-5">
                                <dl class="dl-horizontal">
                                    <dt>Deposit Date : </dt>
                                    <dd>{{$groupPaymentInfo->voucher_date}}</dd>
                                    <dt>Branch  Name : </dt>
                                    <dd>{{$groupPaymentInfo->bank_branch_name}}</dd>
                                    <dt>Mobile No.: </dt>
                                    <dd>{{$groupPaymentInfo->depositor_mobile}}</dd>
                                    <dt>Management: </dt>
                                    <dd>{{$groupPaymentInfo->is_govt}}</dd>

                                </dl>
                            </div>
                            <div class="col-md-2">
                                <dl class="dl-horizontal">
                                    @if($voucherInfo->payment_status==0 && count($pilgrims)===0)
                                        @if(!($pdf_voucher_info AND $pdf_voucher_info->pin>0))
                                            <div class="editable">
                                                @if(ACL::getAccsessRight('group-payment', 'E'))
                                                    <a class="btn btn-sm btn-default addProjectModalEdit" data-toggle="modal" data-target="#ProjectModalEdit" href="{!! url('group-payment/edit-paid-voucher/'.Encryption::encodeId($groupPaymentInfo->id)) !!}"
                                                       onclick="openMdoalEdit('.addProjectModalEdit', '#frmAddProjectEdit')"><i class="fa fa-edit"></i> Edit Voucher</a>
                                                @endif
                                            </div>
                                        @endif
                                    @endif
                                </dl>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <?php $sl=0; ?>
                            @if(count($pilgrims)===0)
                                <div class="text-center text-danger"> <h4>No pilgrim found.</h4></div>
                            @else
                                <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">


                                    <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Tracking No</th>
                                        <th>Name</th>
                                        <th>NID/DOB</th>
                                        @if($groupPaymentInfo->payment_status == 0)
                                            <th>Action</th>
                                        @endif
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($pilgrims as $pilgrim)
                                        <tr>
                                            <td>{!! ++$sl !!}</td>
                                            <td>{!! $pilgrim->tracking_no !!}</td>
                                            <td>{!! $pilgrim->full_name_english !!}</td>
                                            <td>
                                                @if($pilgrim->identity=='NID')
                                                    {{ $pilgrim->national_id }}
                                                @elseif($pilgrim->identity=='DOB')
                                                    {{ $pilgrim->birth_certificate }}
                                                @endif
                                            </td>

                                            @if($voucherInfo->payment_status == 0)
                                                <td>
                                                    @if($pilgrim->dependent_id ==0 && $voucherInfo->is_locked == 0)
                                                        @if(!($pdf_voucher_info AND $pdf_voucher_info->pin>0))
                                                            <div class="editable">
                                                                @if(ACL::getAccsessRight('group-payment', 'E'))
                                                                    <button class="btn btn-sm btn-danger remove_pilgrim" type="button" id="{!! Encryption::encodeId($pilgrim->id) !!}"> <i class="fa fa-close"></i></button>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @endif
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div><!-- /.table-responsive -->
                    </div>
                </div>
            </div>
            <div class="panel-footer">
                <span class='msg'>
                    Maximum {{ $configuration['MAX_PILGRIM_PER_VOUCHER'] }} pilgrims in each voucher
                </span>
            </div>

            @if($groupPaymentInfo->payment_status == 11)
                <div class="panel panel-success">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            Waiting for Payment Approval
                        </h4>
                    </div>
                </div>
            @endif


        </div>
        {{--<div id="printDiv" class="hidden">--}}
        {{--@include('GroupPayment::group-voucher')--}}
        {{--</div>--}}

        <div class="modal-footer">
            <div class="col-md-12">
                <div class="col-md-1">
                    <a href="{{ url('group-payment') }}" id="closeBtn" class="btn btn-default"><i class="fa fa-times"></i> Close</a>
                </div>
                {{--<a href="#" id="printBtn" class="btn btn-default" onclick="printdiv()"><i class="glyphicon glyphicon-print"></i> Print Payment Voucher</a>--}}
                <div class="col-md-4">
                <span class="loading" style="display: none;">
                     {!! Html::image("assets/images/ajax-loader.gif", "loading") !!}
                    Loading...
                </span>
                <a target="_blank" style="display: none;" id="printPreRegVoucher" href="">
                    <button type="button" class="btn btn-default">
                        <i class="fa fa-print"></i> Print
                    </button>
                </a>
                    @if($pdf_voucher_info AND $pdf_voucher_info->pin>0 AND $groupPaymentInfo->payment_status<=0)

                        <div class="generate_div">
                            {!! Html::image("assets/images/lock-icon2.png", "Locked",['title'=>'locked']) !!}

                            <!--

                            <a href="{{url('group-payment/voucher-unlock/'.Encryption::encodeId($groupPaymentInfo->id))}}">
                                Click to unlock this voucher.
                            </a>

                            -->
                            @if($pdf_voucher_info->status==1 && $pdf_voucher_info->pin>0)
                                <a target="_blank" href="<?php echo $pdf_base_path.$pdf_voucher_info->file_path;?>">
                                    <button type="button" class="btn btn-default">
                                        <i class="fa fa-print"></i> Print
                                    </button>
                                </a>
                            @endif
                        </div>
                    @else
                        @if(count($pilgrims)!=0 && $voucherInfo->payment_status < 11 && $voucherInfo->is_locked == 1)
                                @if($pdf_voucher_info)
                                    @if($pdf_voucher_info->status==1)
                                        @if($pdf_voucher_info->pin>0)
                                            <div class="generate_div">
                                            <a href="{{url('group-payment/print/'.Encryption::encodeId($pdf_voucher_info->id))}}">
                                                <button type="button" class="btn btn-default">
                                                    <i class="fa fa-print"></i> Print
                                                </button>
                                            </a>
                                            <button type="button" class="btn btn-default regenerate">
                                                <i class="fa fa-print"></i> Re-generate Payment Voucher
                                            </button>
                                        </div>
                                        @else
                                            <div class="generate_div">
                                                 <button type="button" class="btn btn-default regenerate">
                                                    <i class="fa fa-print"></i> Re-generate Payment Voucher
                                                </button>
                                            </div>
                                        @endif
                                    @else
                                        <div class="generate_div">
                                            <button type="button" class="btn btn-default regenerate">
                                                <i class="fa fa-print"></i> Generate Payment Voucher
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    <div class="generate_div">
                                        <button type="button" class="btn btn-default regenerate">
                                            <i class="fa fa-print"></i> Generate Payment Voucher
                                        </button>
                                    </div>
                                @endif
                        @endif

                    @endif

                </div>
                <div class="col-md-7">

                    @if(count($pilgrims)!=0)
                        @if($groupPaymentInfo->payment_status < 11)
                            @if($pdf_voucher_info)
                                @if($pdf_voucher_info->status!=1 && $pdf_voucher_info->no_of_try>3)
                                    This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($pdf_voucher_info->created_at) !!}. It has failed, Please submit a support request.
                                @endif
                            @endif
                        @endif
                    @endif
                    @if($groupPaymentInfo->payment_status == 12)
                        @if($group_certificate_info->status == 0)
                            This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($group_certificate_info->created_at) !!}. It may take some time, Once the voucher is ready you will be notified by sms.
                        @elseif($group_certificate_info->status == 1)
                            <div>
                                {{--<a href="{!! url('group-payment/print/'.Encryption::encodeId($group_certificate_info->id)) !!}" id="printBtn" class="btn btn-default">--}}
                                <a target="_blank" href="<?php echo $pdf_base_path.$pdf_certificate_info->file_path;?>" id="printBtn" class="btn btn-default">
                                    <i class="glyphicon glyphicon-print"></i> Print Pre-Registration Certificate
                                </a>
                            </div>
                        @elseif($group_certificate_info->status == -1)
                            Your generated pdf voucher for download will be available shortly. Please try after some time.
                        @elseif ($group_certificate_info->status == -9)
                            This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($group_certificate_info->created_at) !!}. We are experiencing some error during pdf voucher generation process. Please submit a support request.
                        @else
                        @endif

                    @endif
                    @if($voucherInfo->is_locked == 0 && $voucherInfo->payment_status == 0 && $sl<$configuration['MAX_PILGRIM_PER_VOUCHER'])
                        <div>
                            @if(!($pdf_voucher_info AND $pdf_voucher_info->pin>0))
                                <div class="editable">
                                    @if(ACL::getAccsessRight('group-payment', 'E'))
                                        <a class="btn btn-primary addProjectModal" data-toggle="modal" data-target="#ProjectModal" href="{!! url('group-payment/add-pilgrim-to-voucher').'/'.Request::segment(3) !!}"
                                           onclick="openMdoal('.addProjectModal', '#frmAddProject')"><i class="fa fa-pencil"></i> Add Pilgrim
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

            </div>
        </div>
        {!! Form::close() !!}
        @endsection

        @section('footer-script')

            @include('partials.datatable-scripts')

            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>

            <script>
                // JS file

                function openMdoal(link, div) {
                    $(link).on('click', function (e) {
                        e.preventDefault();
                        $('#' + div).html('<div style="text-align:center;"><img src="../img/spinner.gif"/><br/><br/><h3 class="text-primary">Loading Form...</h3></div>');
                        $(div).load(
                                $(this).attr('href'),
                                function (response, status, xhr) {
                                    if (status === 'error') {
                                        //console.log('got here');
                                        $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                                    }
                                    return this;
                                }
                        );
                    });
                }
                function openMdoalEdit(link, div) {
                    $(link).on('click', function (e) {
                        e.preventDefault();
                        $('#' + div).html('<div style="text-align:center;"><img src="../img/spinner.gif"/><br/><br/><h3 class="text-primary">Loading Form...</h3></div>');
                        $(div).load(
                                $(this).attr('href'),
                                function (response, status, xhr) {
                                    if (status === 'error') {
                                        //console.log('got here');
                                        $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                                    }
                                    return this;
                                }
                        );
                    });
                }
                $(document).ready(function () {
                    $("#printPreRegVoucher").hide();
                    $(".remove_pilgrim").on('click', function () {
                        var con = confirm("Are you want to delete?");
                        if (!con) {
                            return false;
                        }
                        var self = $(this);
                        var _token = $('input[name="_token"]').val();
                        var pilgrim_id = $(this).attr('id');
                        $.ajax({
                            url: base_url + '/group-payment/ajax/remove-pilgrim-from-voucher',
                            type: 'post',
                            data: {
                                _token: _token,
                                pilgrim_id: pilgrim_id,
                                group_payment_id: '{{ Request::segment(3) }}'
                            },
                            dataType: 'json',
                            success: function (response) {
                                // success
                                if (response.responseCode == 1) {
                                    self.parent().parent().hide();
                                    window.location.reload();
                                } else {
                                    window.location.reload();
                                }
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

                });

                var pdf_flag = 0;
                var pdf_type = 0;
                $(function() {

                    $('.regenerate').on('click', function () {
                        $('.loading').show();
                        $('.add_pilgrim_div').hide();
                        $('.generate_div').hide();

                        $('.editable').hide();
                        pdf_type = 2;
                        pdf_flag = 1;
                        checkgenerator();

                    });
                    var myVar ='';
                    function checkgenerator() {
                        var _token = $('input[name="_token"]').val();
                        $.ajax({
                            url: '/group-payment/check-pdf-status',
                            type: 'POST',
                            data: {
                                payment_id: '{{ Request::segment(3) }}',
                                pdf_type:pdf_type,
                                pdf_flag:pdf_flag,
                                _token: _token},
                            dataType: 'json',
                            success: function (response) {
                                console.log(response);
                                //return;
                                if (response.responseCode == 1) {
                                    if (response.data == 1) {
                                        $('.editable').hide();
                                        $('.loading').hide();
                                        $('.msg').html('');
                                        $("#printPreRegVoucher").show();
                                        console.log(response.download_link);
                                        $("#printPreRegVoucher").attr('href',response.download_link);
                                    } else if (response.data == -9) {
                                        $('.loading').hide();
                                        $('.msg').html('Whoops there was some problem please contact with system admin.');
                                    } else{
                                        pdf_flag = 2;
                                        myVar = setTimeout(checkgenerator, 3000);
                                    }
                                }else if (response.responseCode == -5) {
                                    $('.msg').addClass('text-danger');
                                    $('.loading').hide();
                                    $('.msg').html("<b>"+response.data+"</b>");
                                }
                                else if (response.responseCode == -11) {
                                    $('.msg').addClass('text-danger');
                                    $('.loading').hide();
                                    $('.msg').html("<b>"+response.data+"</b>");
                                }
                                else {
                                    $('.msg').html('Some thing is wrong! code 109');
                                    return false;
                                }
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                alert(errorThrown);
                                console.log(errorThrown);
                            },
                            beforeSend: function (xhr) {
                                $('.loading').show();
                            }
                        });
                    }
                });

                $(function () {
                    $('#list').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: '{{url("group-payment/get-voucher-details-data")}}',
                            data: function (d) {
                                d._token = $('input[name="_token"]').val();
                            }
                        },
                        columns: [
                            {data: 'name', name: 'name'},
                            {data: 'tracking_no', name: 'tracking_no'},
                            {data: 'pilgrims', name: 'pilgrims'},
                            {data: 'action', name: 'action', orderable: false, searchable: false}
                        ]
                    });
                });
            </script>
            @endsection <!--- footer-script--->