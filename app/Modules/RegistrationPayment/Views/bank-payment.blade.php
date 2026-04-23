@extends('layouts.admin')

@section('page_heading',trans('messages.payment_form'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('registration-payment');
if (!ACL::isAllowed($accessMode, 'V'))
    die('no access right!');
?>
<style>
    .payment-font{
        font-size: 13px !important;
    }
    .top-border{
        border-top: 1px solid silver; padding: 5px 0;
    }
    .dl-horizontal dd {
        width: 100% !important;
    }
    .font-bold{ font-weight: bold;
    }
</style>


<div class="col-lg-12">
    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            {!!trans('messages.new_payment_and_group_payment')!!}
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">

            <div class="box box-primary">
                {!! Form::open(['url' => '/registration-payment/search-payment', 'method' => 'post', 'class' => 'form', 'id'=>'group_pilgrim_search','role' => 'form']) !!}
                <div class="box-body">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="col-md-4">
                                {!! Form::text('tracking_no',Request::get('tracking_no'),['class'=>'required form-control','placeholder'=>'Enter Registration Voucher No']) !!}
                                <span class="input-group-btn"></span>
                                {!! $errors->first('tracking_no','<span class="text-danger">:message</span>') !!}
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-success btn-flat" id="tracking_no_search">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-md-12">
                            <br/>
                            {!! Session::has('warning-message') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("warning-message") .'</div>' : '' !!}
                        </div>
                    </div>

                    <div class="col-md-12"></div>
                    <div class="col-md-12 text-center">
                        @if(isset($voucher_info->tracking_no))
                        @if(empty($voucherDetailInfos))
                        <span class="text-info" style="font-size: 16px"><b> Voucher No.: {!! $voucher_info->tracking_no !!} </b></span>
                        @endif {{-- no pilgrim attached --}}
                        @endif {{--tracking no found--}}
                    </div>
                    <br/><br/><br/>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
        <!------------------------------------- tracking searching part end here--------------------------------------------------------------->


        <!---------------------------------------------Starting Tabular Information about Pilgrims---------------------------------------------->

        @if(!empty($voucherDetailInfos))
        <section class="content">
            <div class="row">
                @if(count($voucherDetailInfos)>0)
                <?php $count_govt = 0; ?>
                <?php $count_private = 0; ?>
                <?php $total_amount_paid = 0; ?>
                <?php $total_amount_payable = 0; ?>
                <?php $total_pilgrim = 0; ?>

                <div class="col-sm-12" style="clear: both; line-height: 1.7;">
                    <div class="col-md-12 text-center top-border text-success" style="font-weight: bold; font-size: 16px;">
                       Registration Voucher Information
                        <span class="text-info" style="font-size: 16px"><b> [ Voucher No.: {!! $voucher_info->tracking_no !!} ] </b></span>
                    </div>



                    <div class="col-md-12 ">
                        <div class="col-md-2"></div>
                        <div class="col-md-4">
                            <span>Voucher Name : </span>
                            <span class="font-bold">{!!$voucher_info->name!!}</span>
                        </div>
                        <div class="col-md-6">
                            <span>Depositor's Name  : </span>
                            <span class="font-bold">{!!$voucher_info->depositor_name!!}</span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="col-md-2"></div>
                        <div class="col-md-4">
                            <span>Package : </span>
                            <span class="font-bold">{!!$voucher_info->package_name!!}</span>
                        </div>
                        <div class="col-md-6">
                            <span>Management : </span>
                            <span class="font-bold">{!!$voucher_info->is_govt!!}</span>
                        </div>
                    </div>
                </div>

                @foreach($voucherDetailInfos as $pilgrim)
                <?php $total_pilgrim++; ?>
                @if($pilgrim->is_govt=='Private')
                <?php $count_govt++; ?>
                @elseif($pilgrim->is_govt=='Government')
                <?php $count_private++; ?>
                @endif

                <div class="col-md-12">
                    <div class="col-sm-12" style="clear: both;">
                        <div class="col-md-12 top-border" style=" ">
                            <div class="col-md-2">
                                @if(isset($pilgrim_pic[$pilgrim->id]))
                                        <img src="{{ $pilgrim_pic[$pilgrim->id] }}" alt="Picture" class="profile-user-img img-responsive img-circle" style="width: 50%">
                                <h5 class="text-center">{!!$pilgrim->full_name_english!!}</h5>

                                <p class="text-muted text-center">{!! $pilgrim->police_station!!}, {!! $pilgrim->district !!}</p>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <dl class="dl-horizontal payment-font">
                                    <dt>Tracking No :</dt>
                                    <dd><strong class="text-primary ">{!!$pilgrim->tracking_no!!}</strong> </dd>
                                    <dt>Serial No :</dt>
                                    <dd>
                                        @if($pilgrim->is_govt=='Private')
                                                NG-
                                            @elseif($pilgrim->is_govt=='Government')
                                                G-
                                            @endif
                                        {!!$pilgrim->serial_no!!}
                                    </dd>
                                    <dt>Pilgrim Name :</dt>
                                    <dd>{!!$pilgrim->full_name_english!!}</dd>
                                    @if(!empty($pilgrim->birth_date))
                                    <dt>Date of Birth :</dt>
                                    <dd>{!! CommonFunction::changeDateFormat($pilgrim->birth_date) !!}</dd>
                                    @endif

                                    <dt>Mobile :</dt>
                                    <dd>{!!$pilgrim->mobile!!}</dd>
                                    @if($pilgrim->national_id)
                                        <dt>National ID :</dt>
                                        <dd>{!!  $pilgrim->national_id !!} </dd>
                                    @elseif($pilgrim->birth_certificate)
                                        <dt>Birth Certificate ID :</dt>
                                        <dd>{!! $pilgrim->birth_certificate !!}</dd>
                                    @else {{-- No identification--}}
                                    <dt class="text-danger">National ID :</dt>
                                    <dd class="text-danger">No Identification Found</dd>
                                    @endif {{-- check NID / DOB --}}

                                    @if($pilgrim->passport_no)
                                        <dt>Passport No. :</dt>
                                        <dd>{!!$pilgrim->passport_no!!}</dd>
                                        <dt>Passport Expired Date :</dt>
                                        <dd>{!!$pilgrim->pass_exp_date!!}</dd>
                                    @else
                                        <?php $passMode = CommonFunction::passportMode(); ?>
                                        @if($passMode=='1')
                                            <dt class="text-danger">Passport No. :</dt>
                                            <dd class="text-danger">Passport information not found</dd>
                                        @else {{--$passMode != 1 --}}
                                        <dt>Passport No. :</dt>
                                        <dd></dd>
                                        @endif {{-- End of checking $passmode --}}
                                    @endif {{-- checking passport info --}}

                                </dl>
                            </div>
                            <div class="col-md-4">
                                <dl class="dl-horizontal payment-font">

                                    <dt>Package Amount :</dt>
                                    <dd>{!!number_format($pilgrim->package_amount,2)!!}</dd>
                                    <dt>Adjustable Amount :</dt>
                                    <dd>{!!number_format($pilgrim->adjusted_amount,2)!!}</dd>
                                    @if($pilgrim->prv_pkg_amt_2gvt>0)
                                        <dt>Pvt. Package Amount to Govt :</dt>
                                        <dd>{!!number_format($pilgrim->prv_pkg_amt_2gvt,2)!!}</dd>
                                    @endif
                                    <dt>Remaining Amount :</dt>
                                    <dd>{!!number_format($pilgrim->remaining_amount,2)!!}</dd>
                                    <dt>Payable Fees :</dt>
                                    <dd>{!!number_format(($pilgrim->package_amount - $pilgrim->adjusted_amount),2)!!}</dd>
                                    <dd>
                                        @if(!$pilgrim->national_id && ($voucher_info->reg_payment_status==0))
                                        <a href="{!! url('pilgrim-profile/'.Encryption::encodeId($pilgrim->id))!!}" target="_blank" class="btn btn-primary btn-sm pull-right">Open</a>
                                        @endif {{-- checking empty NID --}}
                                    </dd>
                                </dl>
                            </div>
                        </div><!-- /.box-body -->

                    </div>
                </div>
                @endforeach {{-- payment info --}}
                @endif {{-- checking payment info exists --}}

                <?php
                if (count($paid_pilgrim_ids) > 0) {
                    echo '<div class="col-md-6 col-md-offset-3"><h4>Following Pilgrims are already paid:</h4>';
                    foreach ($paid_pilgrim_ids as $paid_pilgrims) {
                        foreach ($paid_pilgrims as $paid_pilgrim) {
                            echo '<hr/> Name: ' . $paid_pilgrim->full_name_english . '<br/>';
                            echo 'Tracking No: ' . $paid_pilgrim->tracking_no . '';
                            echo '<a href="' . url('pilgrim-profile/' . Encryption::encodeId($paid_pilgrim->id)) . '" target="_blank" class="btn btn-danger btn-sm pull-right">Open</a>';
                        }
                    }
                    echo '<h4>Please advice your client to remove those pilgrims from payment voucher</h4>';
                    echo '</div>';
                } else {
                    ?>
                    @if($voucher_info->reg_payment_status==0)
                    <div class="col-md-8 col-md-offset-2">
                        @if(Auth::user()->user_type == '11x421'){{-- Only bank user can received payment --}}
                        @if(count($voucherDetailInfos)>0)
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                Voucher Confirmation
                            </div>
                            {!! Form::open(['url' => 'registration-payment/submit-registration-voucher/','method' => 'post','id' => 'payment_done'])!!}
                            {!! Form::hidden('last_updated_at', Encryption::encodeId($voucher_info->updated_at)) !!}
                            {!! Form::hidden('last_updated_by', Encryption::encodeId($voucher_info->updated_by)) !!}
                            <div class="panel-body">
                                <div class="col-md-12" style="border-top: 1px solid silver">
                                    <label class="pull-left text-left text-success">Total Package Amount:</label>
                                    <span class="pull-right text-right text-success">{!! number_format($voucher_info->total_package_amount,2)!!}</span>
                                    <input type="hidden" name="total_package_amount" value="{{Encryption::encodeId($voucher_info->total_package_amount)}}">
                                </div>
                                <div class="col-md-12" style="border-top: 1px solid silver">
                                    <label class="pull-left text-left text-warning">Total Adjustable Amount:</label>
                                    <span class="pull-right text-right text-warning">{!! number_format($voucher_info->total_adjusted_amount,2)!!} </span>
                                    <input type="hidden" name="total_adjustable_amount" value="{{Encryption::encodeId($voucher_info->total_adjusted_amount)}}">
                                </div>
                                <div class="col-md-12" style="border-top: 1px solid silver">
                                    <label class="pull-left text-left text-primary">Total Payable Amount:</label>
                                    <span class="pull-right text-right"><b class="text-primary">{!! number_format(($voucher_info->total_prv_pkg_amt_2gvt+$voucher_info->total_remaining_amount),2)!!}</b> </span>
                                    <input type="hidden" name="total_payable_amount" value="{{Encryption::encodeId($voucher_info->total_prv_pkg_amt_2gvt+$voucher_info->total_remaining_amount)}}">

                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12" style="border-top: 1px solid silver;padding-top: 5px;">
                                    <label class="pull-left text-left">Transaction Ref. No/Scroll No.: </label>
                                    <span class="pull-right text-right">{!! Form::text('ref_no', '',['class'=>'form-control required']) !!}</span>
                                </div>
                                @if($pin_code->pin !=0 )
                                <div class="clearfix"></div><br/>
                                <div class="col-md-12" style="border-top: 1px solid silver;padding-top: 5px;">
                                    <label class="pull-left text-left">Pin: </label>
                                    <span class="pull-right text-right">{!! Form::text('pin', '',['class'=>'form-control required']) !!}</span>
                                </div>

                                @else {{-- $pin_code->pin == 0 --}}
                                    <span style="color: red;">  This voucher has been changed, please ask for the revise voucher! </span>
                                @endif {{-- pin code --}}

                                <div class="clearfix"></div><br/>
                                <div class="col-md-12" style="border-top: 1px solid silver;padding-top: 5px;">
                                    @if($voucher_info->is_govt == 'Private'){{-- For Private Voucher amount message --}}

                                        প্রাক্‌-নিবন্ধনের {!! number_format($voucher_info->total_adjusted_amount,2) !!} টাকা সমন্বয় করার পরে
                                        @if($voucher_info->total_prv_pkg_amt_2gvt>0)
                                             বাকি {!! number_format($voucher_info->total_prv_pkg_amt_2gvt,2) !!}  টাকা {!! $voucher_info->govt_bank_name !!} এর হিসাব নম্বর {!! $voucher_info->govt_bank_account_name !!} তে জমা হবে,
                                        @endif
                                        বাকি {!! number_format($voucher_info->total_remaining_amount,2) !!} টাকা {!! $voucher_info->pvt_self_bank_name !!} এর হিসাব নং {!! $voucher_info->pvt_self_bank_account_no !!} তে জমা হবে

                                    @else  {{-- For Govt Voucher amount message --}}
                                         প্রাক্‌-নিবন্ধনের {!! number_format($voucher_info->total_adjusted_amount,2) !!} টাকা সমন্বয় করে বাকি {!! number_format($voucher_info->total_remaining_amount,2) !!} টাকা {!! $voucher_info->govt_bank_name !!} এর হিসাব নম্বর {!! $voucher_info->govt_bank_account_name !!} তে জমা হবে

                                    @endif
                                </div>
                                <div class="clearfix"></div><br/>
                                <div class="col-md-12" style="border-top: 1px solid silver;padding-top: 5px;">
                                   {!! $voucher_info->tracking_no !!} নং  ভাউচারের  {!! $total_pilgrim !!}  জন হজ্জযাত্রীর প্রাক্‌-নিবন্ধন তথ্যের সাথে পাসপোর্টে বর্ণিত ব্যক্তির তথ্য একই কিনা তা মিলিয়ে সঠিক পাওয়া গেল।
                                    <div class="text-center">
                                        <input type="checkbox" class=" i_agree_checkbox" id="i_agree_all">
                                        <label for="i_agree_all">I Agree</label>
                                    </div>
                                </div>
                            </div>
                           @if($voucher_info->is_govt == 'Private' && $voucher_info->payement_allowed_pvt !=1 )
                            <div class=" alert alert-danger">
                                Payment collection mode off for private pilgrims.
                            </div>
                            @elseif($voucher_info->is_govt == 'Government' && $voucher_info->payement_allowed_govt !=1 )
                            <div class=" alert alert-danger">
                                Payment collection mode off for government pilgrims.
                            </div>
                            @else
                            <div class="panel-footer text-center">
                                @if(ACL::getAccsessRight('registration-payment','IP'))
                                {!! Form::hidden('tracking_no', Encryption::encodeId($voucher_info->tracking_no)) !!}
                                <button type="submit" class="btn btn-success btn-lg getPayment" title="Payment Submit">
                                    <i class="fa fa-check"></i> Payment
                                </button>
                                @endif
                            </div>
                            @endif {{-- checking if payment conditions are all okay --}}
                            {!! Form::close()!!}
                        </div>

                        @else {{-- $pilgrim < 0 no pilgrim found --}}
                        <div class="alert alert-warning">
                            <div class="text-warning text-center">
                                {!!Html::image('assets/images/warning.png') !!}
                                <b>The voucher has no pilgrim attached to it.</b><br/><br/>
                            </div>
                        </div>
                        @endif {{-- checking $payment)info --}}

                        @else {{-- Auth::user()->user_type != '11x421'  --}}
                        <div class="alert alert-warning">
                            <div class="text-warning text-center">
                                {!!Html::image('assets/images/warning.png') !!}
                                <br/>
                                <b>Payment can be collected by only bank user</b>
                            </div>
                        </div>
                        @endif {{-- checking Auth::user()->user_type == '11x421'  --}}
                     </div>
                    </div>
                    @elseif($voucher_info->reg_payment_status==11)
                    <div class="text-warning text-center">
                        {!!Html::image('assets/images/warning.png') !!}
                        <br/>
                        <b>Payment already done, But not approved.</b>
                    </div>
                    @elseif($voucher_info->reg_payment_status==12)
                    <div class="text-success text-center">
                        {!!Html::image('assets/images/ok.png') !!}
                        Payment already received by {!! $voucher_info->bank_name.', Branch Code: '.$voucher_info->branch_code.', Ref No. : '.$voucher_info->ref_no !!}
                        <br/>
                    </div>
                    @else
                    <span class="text-danger">Error(Payment Status: {{$voucher_info->reg_payment_status}}) </span>
                    @endif {{-- checking $payment_status --}}

                <?php } ?>
            </div>

        </section>
        @endif {{-- !empty($payments_info) --}}
    </div>   <!-- /.row -->
</div>   <!-- /.row -->
@endsection
@section('footer-script')
<script type="text/javascript">
    $(document).ready(function () {
        $('.datepicker').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: (new Date()),
            minDate: '01/01/1956'
        });

        $('#group_pilgrim_search').on('submit', function () {
            var tracking_no = $('input[name="tracking_no"]').val();
            if (tracking_no.trim() == '') {
                $('input[name="tracking_no"]').addClass('error');
                return false;
            } else {
                $('input[name="tracking_no"]').removeClass('error');
            }
        });


        $('#payment_done').on('submit', function () {
            var unchecked = false;
            $(".i_agree_checkbox").each(function (i, input) {
                if ($(input).is(':checked') == false) {
                    $(input).parent().addClass('error');
                    unchecked = true;
                } else {
                    $('.getPayment').prop('disabled', true);
                    $(input).parent().removeClass('error');
                }
            });
            if (unchecked) {
                return false;
            } else {
                return true;
            }
        });

        $("#payment_done").validate({
            errorPlacement: function () {
                return false;
            }
        });
    });
</script>
@endsection