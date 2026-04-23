@extends('layouts.admin')

@section('page_heading',trans('messages.voucher_list'))

@section('content')
    <?php
    $accessMode = ACL::getAccsessRight('registration-payment');
    if (!ACL::isAllowed($accessMode, 'V'))
        die('no access right!');
    ?>
    <div class="col-lg-12">
        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        <div class="panel panel-primary">


            <div class="panel-heading">
            <span class="">
                <b>Voucher Name :</b>  {{ $voucher_info->name }}
            </span>
            <span class="text-right">
                <b>Voucher No :</b> {{ $voucher_info->tracking_no }}
            </span>
            <span class="text-right">
                Ref. NO.: {!! $voucher_info->ref_no !!}
            </span>
            </div>


            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Tracking No</th>
                                    <th>Name</th>
                                    <th>National ID / Birth Reg. No.</th>
                                    <th>Status</th>
                                </tr>
                                </thead>

                                <tbody>
                                <?php
                                $hasError = false;
                                ?>
                                @foreach($pilgrims as $pilgrim)
                                    <tr>
                                        <td>{!! $pilgrim->tracking_no !!}</td>
                                        <td>{!! $pilgrim->full_name_english !!}</td>
                                        <td>{!! $pilgrim->national_id !!}</td>
                                        <td>
                                            <?php
                                            if ($pilgrim->reg_payment_status == 11) {
                                                echo "Waiting for approval";
                                            } else if ($pilgrim->reg_payment_status == 12) {
                                                $hasError = true;
                                                echo "Paid";
                                            } else {
//                                            $hasError = true;
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>

                            </table>
                        </div><!-- /.table-responsive -->
                    </div>
                </div>
            <span class="">
                {{--{!! dd($voucher_info) !!}--}}
                <div class="row-fluid">
                    <div class="col-sm-2">
                        <b>
                            Total Pilgrim: {!! $voucher_info->total_pilgrim !!}
                        </b>
                    </div>
                    <div class="col-sm-3">
                        <b>
                            Total Package: {!! number_format($voucher_info->total_package_amount,2) !!}
                        </b>
                    </div>
                    <div class="col-sm-3">
                        <b>
                            Total Adjustable: {!! number_format($voucher_info->total_adjusted_amount,2) !!}
                        </b>
                    </div>
                    <div class="col-sm-3">
                        <b>
                            Total Paid: {!! number_format(($voucher_info->total_prv_pkg_amt_2gvt+$voucher_info->total_remaining_amount),2) !!}
                        </b>
                    </div>
                    </br>
                    </br>
                    @if($voucher_info->reg_payment_status== 11)
                        <span class="text-right">
                        <div class="clearfix"></div><br/>
                        <div class="col-md-12" style="border-top: 1px solid silver;padding-top: 5px;">
                            @if($voucher_info->received_by!=Auth::user()->id AND $voucher_info->reg_payment_status == 11)
                                আমি  &nbsp;{{ $voucher_info->tracking_no }}  নং ভাউচারের {{  $voucher_info->total_pilgrim }} জন হজযাত্রীর ফর্মের সাথে জন্ম নিবন্ধন সনদ / পাসপোর্ট / জাতীয় পরিচয়পত্র সঠিক পেয়েছি।
                                &nbsp;
                                <input type="checkbox" class=" i_agree_checkbox" id="i_agree_all">
                                <label for="i_agree_all">I Agree</label>
                            @endif
                        </div>
                    </span>
                    @endif
                </div>

                <div class="panel-footer">
                    <span class="">
                        <a href="{{ url('registration-payment') }}" id="closeBtn" class="btn btn-default"><i class="fa fa-times"></i> Close</a>
                    </span>

                    <span class="pull-right col-md-8">
                        @if($voucher_info->reg_payment_status == 12)
                            @if($pdf_info_paid->status == 0)
                                This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($pdf_info_paid->created_at) !!}. It may take some time, Once the voucher is ready you will be notified by sms.
                            @elseif($pdf_info_paid->status==1)
                                <div class="pull-right">
                                    <a target="_blank" href="<?php echo $pdf_base_path.$pdf_info_paid->file_path;?>" id="printBtn" class="btn btn-default">
                                        <i class="glyphicon glyphicon-print"></i> Print Registration Certificate
                                    </a>
                                </div>
                            @elseif($pdf_info_paid->status==-1)
                                Your generated pdf voucher for download will be available shortly. Please try after some time.
                            @elseif ($pdf_info_paid->status==-9)
                                This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($pdf_info_paid->created_at) !!}. We are experiencing some error during pdf voucher generation process. Please submit a support request.
                            @else
                            @endif

                        @endif
                        @if(ACL::getAccsessRight('registration-payment','AP'))
                            @if($voucher_info->received_by!=Auth::user()->id AND $voucher_info->voucher_receive_branch_id == $userBankBranchInfo->id  AND $voucher_info->reg_payment_status == 11 AND !$hasError)
                                {!! Form::open(['url' => 'registration-payment/approve-payment/'.Request::segment(3), 'method' => 'post', 'class' => 'form-horizontal col-md-3', 'role' => 'form']) !!}
                                <button type="submit" class="btn btn-success"  id="approveBtn">
                                    <i class="fa fa-check"></i> Approve</button>
                                {!! Form::close() !!}
                            @endif
                        @endif
                        {!! Form::open(['url' => 'registration-payment/reject-payment/'.Request::segment(3), 'method' => 'post', 'class' => 'form-horizontal col-md-3', 'role' => 'form']) !!}
                        @if(ACL::getAccsessRight('registration-payment','RP'))
                            @if($voucher_info->voucher_receive_branch_id == $userBankBranchInfo->id AND $voucher_info->reg_payment_status == 11)
                               <button type="submit" class="btn btn-danger"   onclick="return confirm('Are you sure to reject?')" id="rejectBtn" >
                                    <i class="fa fa-warning"></i> Reject</button>
                            @endif
                        @endif
                        {!! Form::close() !!}

                    </span>
                </div>

            </div>
        </div>
        @endsection

        @section('footer-script')

            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>

            @include('partials.datatable-scripts')
            <script>
                $(function () {
                    $('#list').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: '{{url("reg-voucher/get-voucher-details-data")}}',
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

                    $('#approveBtn').on('click', function () {
                        if ($(".i_agree_checkbox").is(':checked') == false) {
                            $(".i_agree_checkbox").parent().addClass('error');
                            return false;
                        } else {
                            $(".i_agree_checkbox").parent().removeClass('error');
                            return true;
                        }
                    });
                });
            </script>
            @endsection <!--- footer-script--->