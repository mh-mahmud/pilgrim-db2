@extends('layouts.admin')

@section('content')

    <section class="col-md-12">
        <!-- Modal -->
        <div class="modal fade" id="ProjectModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" id="frmAddProject1"></div>
            </div>
        </div>
        <div class="row"><!-- Horizontal Form -->
            {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
            {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
            <div class="panel">
                <div class="panel-body">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <?php
                            $user_type_explode = explode('x', Auth::user()->user_type);
                            if (is_array($user_type_explode) && array_key_exists(0, $user_type_explode)) {
                                $user_type = $user_type_explode[0];
                            }
                            ?>
                            <h3 class="panel-title">Profile of {!!$pilgrim->full_name_english!!}</h3>
                        </div> <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="col-md-2 profileIMG">
                                <div class="col-md-12">
                                    <img src="{{ $profile_pic }}" alt="Picture" class="profile-user-img img-responsive img-circle">
                                </div>
                                <div class="col-md-12">
                                    {!!$pilgrim->full_name_english!!}
                                </div>
                                <div class="shortinfo">
                                    {!! $pilgrim->per_police_station!!},
                                    {!! $pilgrim->per_district !!}-{!! $pilgrim->per_post_code !!}
                                </div>
                                <div class="col-md-12 text-center">
                                    {!! Html::image("qrcode/$pilgrim->tracking_no.png", "qrcode",['class'=>'qrcode img-responsive']) !!}
                                </div>
                                <div class="col-md-12" style="padding-left:0px;">
                                    <a href="javascript:void(0);" url="{!! url('/registration/application/view-nid-source') !!}"  nid="{!! Encryption::encodeId($pilgrim->national_id) !!}" birthdate="{!! Encryption::encodeId($pilgrim->birth_date) !!}"  class="btn btn-default nidinfo">
                                        <i class="fa fa-eye"></i> View NID</a>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <dl class="dl-horizontal fieldline">
                                    <dt>Tracking ID :</dt>
                                    <dd>{!!$pilgrim->tracking_no!!}</dd>
                                    <dt>Name in Bengali :</dt>
                                    <dd>{!!$pilgrim->full_name_bangla!!}</dd>
                                    <dt>Father's Name :</dt>
                                    <dd>{!!$pilgrim->father_name!!}</dd>
                                    <dt>Mother's Name :</dt>
                                    <dd>{!!$pilgrim->mother_name!!}</dd>
                                    @if($pilgrim->occupation)
                                        <dt>Occupation :</dt>
                                        <dd>{!!$pilgrim->occupation!!}</dd>
                                    @endif
                                    <dt>Date of Birth :</dt>
                                    <dd>
                                        @if(isset($pilgrim->birth_date))
                                            {!!CommonFunction::changeDateFormat($pilgrim->birth_date)!!}
                                        @endif
                                        <br/><small>({!!CommonFunction::age($pilgrim->birth_date)!!} Old.)</small>
                                    </dd>
                                    <dt>Mobile :</dt>
                                    <dd>{!!$pilgrim->mobile!!}</dd>
                                    @if($pilgrim->maharam_name!=null)
                                        <dt>Maharam Name :</dt>
                                        <dd>{!!$pilgrim->maharam_name.'('.$pilgrim->maharam_relation.')'!!}</dd>
                                    @endif
                                    @if($pilgrim->national_id)
                                        <dt>National ID :</dt>
                                        <dd>{!! $pilgrim->national_id !!}</dd>
                                    @endif
                                    @if($pilgrim->birth_certificate)
                                        <dt>Birth Registration Number :</dt>
                                        <dd>{!! $pilgrim->birth_certificate !!}</dd>
                                    @endif
                                    <dt>Gender :</dt>
                                    <dd>{!! $pilgrim->gender!!}</dd>
                                    @if($pilgrim->marital_status)
                                        <dt>Marital Status :</dt>
                                        <dd>{!!$pilgrim->marital_status!!}</dd>
                                    @endif

                                    @if($pilgrim->voucher)
                                        <dt>Voucher No. :</dt>
                                        <dd>{!!$pilgrim->voucher!!}</dd>
                                    @endif


                                    <dt>Type :</dt>
                                    @if($pilgrim->group_id>0)
                                        <dd>Group</dd>
                                    @else
                                        <dd>Individual</dd>
                                    @endif
                                </dl>
                            </div>


                            <div class="col-md-5  fieldline">
                                <dl class="dl-horizontal">
                                    <dt>Present Address :</dt>
                                    <dd>{!!$pilgrim->village_ward!!}, {!! $pilgrim->police_station!!}</dd>
                                    <dd>{!! $pilgrim->district !!}-{!! $pilgrim->post_code !!}</dd>

                                    <dt>Permanent Address :</dt>
                                    <dd>{!!$pilgrim->per_village_ward!!}, {!! $pilgrim->per_police_station!!}</dd>
                                    <dd>{!! $pilgrim->per_district !!}-{!! $pilgrim->per_post_code !!}</dd>

                                    @if(!empty($pilgrim->passport_no))
                                        <dt>Passport No :</dt>
                                        <dd>{!!$pilgrim->passport_no!!}</dd>
                                        <dt>Passport Type:</dt>
                                        <dd>{!!$pilgrim->pass_type!!}</dd>
                                        @if($pilgrim->pass_exp_date)
                                            <dt>Passport Expire Date :</dt>
                                            @if(isset($pilgrim->pass_exp_date))
                                                <dd>{!!CommonFunction::changeDateFormat($pilgrim->pass_exp_date)!!}</dd>
                                            @endif
                                        @endif
                                        <dt>Passport Address:</dt>
                                        <dd>{!!$pilgrim->pass_village!!}, {!! $pilgrim->pass_thana!!}</dd>
                                        <dd>{!! $pilgrim->pass_district !!}-{!! $pilgrim->pass_post_code !!}</dd>
                                    @else
                                        <?php $passMode = CommonFunction::passportMode(); ?>
                                        @if($passMode=='1')
                                            <dt>&nbsp;</dt><dd></dd>
                                            <dt>{!!Html::image('assets/images/warning.png') !!}</dt>
                                            <dd><b>Passport information not found!</b></dd>
                                            <dt>&nbsp;</dt><dd></dd>
                                        @else
                                            <dt>&nbsp;</dt><dd></dd>
                                            <dt></dt>
                                            <dd></dd>
                                            <dt>&nbsp;</dt><dd></dd>
                                        @endif
                                    @endif

                                    @if($pilgrim->serial_no>0)
                                        <dt>Serial No :</dt>
                                        <dd><span class="text-danger">{!!$pilgrim->is_govt.'-'.$pilgrim->serial_no!!}</span></dd>
                                    @else
                                        <dt>Management :</dt>
                                        <dd>{!!$pilgrim->is_govt !!}</dd>
                                    @endif
                                    @if($pilgrim->listedIn)
                                        <dt>Listed In :</dt>
                                        <dd><span class="text-danger">{!!$pilgrim->listedIn!!}</span></dd>
                                    @endif
                                    @if(!empty($pilgrim->nationality2))
                                        <dt>Second Nationality :</dt>
                                        <dd>{!!$pilgrim->nationality2!!}</dd>
                                    @endif
                                    @if($pilgrim->reg_voucher_tracking_no!=null)
                                        <dt>Reg. Voucher ID :</dt>
                                        <dd>{!! $pilgrim->reg_voucher_tracking_no !!}</dd>
                                    @endif
                                </dl>
                            </div>
                        </div>

                    </div>

                    @if( ($pilgrim->payment_status == 12) OR ($pilgrim->payment_status == 11) OR ($pilgrim->payment_status == -11) OR ($pilgrim->payment_status == -12) ) {{--11 For Unpaid. 12For Paid--}}
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h3 class="panel-title">Payment information</h3>
                        </div> <!-- /.panel-heading -->
                        <div class="panel-body">
                            @if($refundInfoLastTwo->count()!=0)
                                <table class="table table-bordered table-striped">
                                    @foreach($refundInfoLastTwo->get() as $key=>$refundInfo)
                                        <tr class="{{$refundInfo->refund_status != -12 ? 'bg-danger':''}}">
                                            <td>
                                                Refund Requested
                                                {!! CommonFunction::updatedOn($refundInfo->created_at) !!}
                                                <br/>by <b>{!! CommonFunction::updatedBy($refundInfo->created_by) !!}</b>
                                                of {{ $bank_payment->bank_name }}
                                                @if($bank_payment->code)
                                                    ({{ $bank_payment->code }})
                                                @endif
                                                @if( $refundInfo->refund_status == -12)
                                                    <br/>Refund Approved at
                                                    {!! CommonFunction::updatedOn($refundInfo->updated_at) !!}
                                                    by <b>{!! CommonFunction::updatedBy($refundInfo->updated_by) !!}</b>
                                                @endif
                                            </td>
                                            <td>{!! $refundInfo->refund_type !!}</td>
                                            <td colspan="2"><code>{!! number_format($refundInfo->amount) !!} </code><br/>{!! $refundInfo->status_name !!}</td></td>

                                            @if( $refundInfo->refund_status == -11 AND $refundInfo->created_by == Auth::user()->id)
                                                @if(ACL::getAccsessRight('bankPayment','RC'))
                                                    <td>
                                                        <a  onclick="return confirm('Are you sure to cancel refund request for this Tracking no: {{$pilgrim->tracking_no }}?');" href="{{url('payment/cancel-refund-request/' . Encryption::encodeId($refundInfo->id))}}" class="btn btn-sm btn-warning"><i class="fa fa-remove"></i> Cancel Refund</a>
                                                    </td>
                                                @endif
                                            @endif

                                            @if(Auth::user()->user_type=='3x305')
                                                @if( $refundInfo->refund_status == -11 AND $refundInfo->created_by != Auth::user()->id)
                                                    <td>
                                                        @if(ACL::getAccsessRight('bankPayment','ARR'))
                                                            <a  onclick="return confirm('Are you sure to approve refund request for this Tracking no: {{$pilgrim->tracking_no }}?');" href="{{url('payment/approved-refund-request/' . Encryption::encodeId($refundInfo->id))}}" class="btn btn-sm btn-success"><i class="fa fa-check"></i> Approve Refund</a>
                                                        @endif
                                                        @if(ACL::getAccsessRight('bankPayment','RRR'))
                                                            <a  onclick="return confirm('Are you sure to reject refund request for this Tracking no: {{$pilgrim->tracking_no }}?');" href="{{url('payment/reject-refund-request/' . Encryption::encodeId($refundInfo->id))}}" class="btn btn-sm btn-danger"><i class="fa fa-remove"></i> Reject Refund</a>
                                                        @endif
                                                    </td>
                                                @endif
                                            @endif
                                        </tr>
                                        @endforeach
                                </table>
                            @endif
                        </div>
                        <div class="panel-body">
                            <div class="row-fluid"><h4>Pre-registration Payment</h4></div>
                            @if($paymentInfo->count())
                                <table class="table table-bordered table-striped">
                                    @foreach($paymentInfo as $payment)
                                        <tr class="{{$payment->payment_status!=12 ? 'bg-danger':''}}">
                                            <td>
                                                Payment received
                                                {!! CommonFunction::updatedOn($payment->received_at) !!}
                                                <br/>by <b>{!! CommonFunction::updatedBy($payment->received_by) !!}</b>
                                                of {{ $bank_payment->bank_name }}
                                                @if($bank_payment->code)
                                                    ({{ $bank_payment->code }})
                                                @endif
                                                @if( $payment->payment_status == 12)
                                                    <br/>Payment Approved at
                                                    {!! CommonFunction::updatedOn($payment->confirmed_at) !!}
                                                    by <b>{!! CommonFunction::updatedBy($payment->confirmed_by) !!}</b>
                                                @endif
                                            </td>
                                            <td>{!! $payment->payment_type !!}</td>
                                            <td colspan="2"><code>{!! number_format($payment->amount) !!}</code><br/>{!! $pilgrim->payment_status_name !!}</td>


                                            @if(CommonFunction::isBank())
                                                @if( $payment->payment_status == 11 AND $payment->received_by != Auth::user()->id && $payment->group_payment_id==0)
                                                    <td><a onclick="return confirm('Are you sure to Approve payment for this Tracking no: {{$pilgrim->tracking_no }}?');"  href="{{url('payment/approve/' . Encryption::encodeId($pilgrim->id, 'paymentKey'))}}" class="btn btn-sm btn-success"><i class="fa fa-check"></i> Approve Payment</a></td>
                                                @endif
                                                @if(($payment->payment_status == 12 AND ($payment->received_by == Auth::user()->id OR $payment->confirmed_by == Auth::user()->id)))
                                                    @if(ACL::getAccsessRight('bankPayment','RR'))
                                                        @if($canRefund)
                                                            <td><a onclick="return confirm('Are you sure to Refund request for this Tracking no: {{$pilgrim->tracking_no }}?');" href="{{url('payment/refund-request/' . Encryption::encodeId($pilgrim->id))}}" class="btn btn-sm btn-danger"><i class="fa fa-check"></i> Refund Request</a></td>
                                                        @endif
                                                    @endif
                                                @endif
                                            @endif
                                        </tr>
                                    @endforeach
                                </table>
                            @endif
                        </div>

                        <div class="panel-body">
                            <div class="row-fluid"><h4>Registration Payment</h4></div>
                            @if(count($reg_paymentInfo))
                                <table class="table table-bordered table-striped">
                                    <tr class="{{$reg_paymentInfo->reg_payment_status!=12 ? 'bg-danger':''}}">
                                        <td width="28%">
                                            Payment received
                                            {!! CommonFunction::updatedOn($reg_paymentInfo->received_at) !!}
                                            <br/>by <b>{!! $reg_paymentInfo->receive_by_username !!}</b>
                                            of {{ $reg_paymentInfo->receive_bank_name }}
                                            @if( $reg_paymentInfo->reg_payment_status == 12)
                                                <br/>Payment Approved at
                                                {!! CommonFunction::updatedOn($reg_paymentInfo->confirmed_at) !!}
                                                by <b>{!! $reg_paymentInfo->confirm_by_username !!}</b>
                                            @endif
                                        </td>
                                        <td>{!! $reg_paymentInfo->payment_type !!}</td>
                                        <td width="50%">
                                            @if($reg_paymentInfo->is_govt == 'Private'){{-- For Private Voucher amount message --}}

                                            প্রাক্‌-নিবন্ধনের {!! number_format($reg_paymentInfo->adjusted_amount,2) !!} টাকা সমন্বয় করার পরে
                                            @if($reg_paymentInfo->prv_pkg_amt_2gvt>0)
                                                বাকি {!! number_format($reg_paymentInfo->prv_pkg_amt_2gvt,2) !!}  টাকা {!! $reg_paymentInfo->govt_bank_name !!} এর হিসাব নম্বর {!! $reg_paymentInfo->govt_bank_account_name !!} তে জমা হয়েছে,
                                            @endif
                                            বাকি {!! number_format($reg_paymentInfo->remaining_amount,2) !!} টাকা {!! $reg_paymentInfo->pvt_self_bank_name !!} এর হিসাব নং {!! $reg_paymentInfo->pvt_self_bank_account_no !!} তে জমা হয়েছে।

                                            @else  {{-- For Govt Voucher amount message --}}
                                            প্রাক্‌-নিবন্ধনের {!! number_format($reg_paymentInfo->adjusted_amount,2) !!} টাকা সমন্বয় করে বাকি {!! number_format($reg_paymentInfo->remaining_amount,2) !!} টাকা {!! $reg_paymentInfo->govt_bank_name !!} এর হিসাব নম্বর {!! $reg_paymentInfo->govt_bank_account_name !!} তে জমা হয়েছে।

                                            @endif
                                        </td>
                                        <td align="center">
                                            <code>
                                                {!! $reg_paymentInfo->package_amount -$reg_paymentInfo->adjusted_amount  !!}
                                                {!! $reg_paymentInfo->reg_payment_status_name !!}
                                            </code>
                                        </td>
                                        @if(CommonFunction::isBank())
                                            @if( $payment->payment_status == 11 AND $payment->received_by != Auth::user()->id && $payment->group_payment_id==0)
                                                <td><a onclick="return confirm('Are you sure to Approve payment for this Tracking no: {{$pilgrim->tracking_no }}?');"  href="{{url('payment/approve/' . Encryption::encodeId($pilgrim->id, 'paymentKey'))}}" class="btn btn-sm btn-success"><i class="fa fa-check"></i> Approve Payment</a></td>
                                            @endif
                                            @if(($payment->payment_status == 12 AND ($payment->received_by == Auth::user()->id OR $payment->confirmed_by == Auth::user()->id)))
                                                @if(ACL::getAccsessRight('bankPayment','RR'))
                                                    <td><a onclick="return confirm('Are you sure to Refund request for this Tracking no: {{$pilgrim->tracking_no }}?');" href="{{url('payment/refund-request/' . Encryption::encodeId($pilgrim->id))}}" class="btn btn-sm btn-danger"><i class="fa fa-check"></i> Refund Request</a></td>
                                                @endif
                                            @endif
                                        @endif
                                    </tr>
                                </table>
                            @else
                                {{--if there have no payment info--}}
                            @endif
                        </div>

                        <div class="panel-body">
                            <div class="row-fluid"><h4>Hajj Agency Information</h4></div>
                            @if(isset($regAgencyInfo) && session('management_type')=='Private')
                                <div class="well well-sm">
                                    <p class="text-center">
                                        <mark><b>{!! $regAgencyInfo->name!!}</b></mark>,
                                        <span>লাইসেন্স নং : {!! $regAgencyInfo->license_no!!}</span>,
                                        <small><b>Contact: </b></small>
                                        <span>{!! $regAgencyInfo->phone.', '.$regAgencyInfo->email!!}</span>
                                        {!! $regAgencyInfo->location!!}
                                    </p>
                                </div>
                                <div class="clearfix"></div>
                            @endif
                        </div>
                    </div>
                    @else
                        <p class="alert alert-danger">{!!Html::image('assets/images/warning.png') !!} Not payment yet!</p>
                    @endif
                    <div style="width: 100%;">
                        @if($pilgrim->birth_certificate)
                            <a data-img="{{ $birth_crt  }}" data-type="birth_cert_file" href="" id="Birth"  class="btn btn-primary pilgrim_file_view_btn">
                                Birth Reg Certificate
                            </a><br/>
                            <div class="birth_cert_file" width="100%"></div><br/>
                        @endif
                        @if($pilgrim->nationality2)
                            <a data-img="{{ $nationality2  }}" data-type="nationality2_file" href="" id="NRB File"  class="btn btn-primary pilgrim_file_view_btn">
                                NRB Passport Copy
                            </a>
                            <div class="nationality2_file" width="100%"></div>
                        @endif
                    </div>

                    @if( $pilgrim->payment_status == 12) {{--For Paid--}}
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <h3 class="panel-title">Verification Report</h3>
                            </div> <!-- /.panel-heading -->
                            @if(Auth::user()->user_type == '7x711' || Auth::user()->user_type == '7x712' || Auth::user()->user_type == '7x713')
                                <div class="panel-body">
                                    <div class="text-center">
                                        @if($pilgrim->user_full_name)
                                            Assigned to {{ $pilgrim->user_full_name }}
                                            @if($pilgrim->area_nm_ban)
                                                &nbsp;under SB office {{$pilgrim->area_nm_ban}}
                                            @endif
                                        @else
                                            @if($pilgrim->area_nm_ban)
                                                Assigned to SB/DSB office {{$pilgrim->area_nm_ban}}
                                            @endif
                                        @endif
                                    </div>
                                    @if($paymentInfo->count())
                                        <table class="table table-bordered table-striped">
                                            <tr>
                                                <th>Provided</th>
                                                <th>Status</th>
                                                <th>Assignment No</th>
                                                <th>Invest. Ref. No</th>
                                                <th>Details</th>
                                            </tr>
                                            @foreach($sbReportInfo as $sbReport)
                                                @if($sbReport->status_id >1)
                                                    <tr class="{{$sbReport->report_id==12 ? 'bg-danger':''}}">
                                                        <td>
                                                            Provided {!! CommonFunction::updatedOn($sbReport->updated_at) !!}
                                                            by <b>{!! CommonFunction::updatedBy($sbReport->updated_by) !!}</b>
                                                        </td>
                                                        <td>
                                                            <strong>
                                                                {{Session::get('lang')=='en'? $sbReport->status_en:$sbReport->status}}
                                                            </strong>

                                                        </td>
                                                        <td>{!! $sbReport->sb_ref_no_1 !!}</td>
                                                        <td>{!! $sbReport->sb_ref_no !!}</td>
                                                        <td>{!! $sbReport->details !!}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </table>
                                    @else
                                        <p class="alert alert-danger">{!!Html::image('assets/images/warning.png') !!} No SB Information!</p>
                                    @endif

                                    @if(ACL::getAccsessRight('sb','E'))
                                        @if(Auth::user()->user_type=='7x712')

                                            @if($pilgrim->sb_verification == 1)
                                                <a class="btn btn-primary" data-toggle="modal" data-target="#ProjectModal1" href="{!! url('sb/switchAssigned/'.Request::segment(3)) !!}" onclick="openMdoal1('.addProjectModal', '#frmAddProject1')" id=""><i class="fa fa-Assing"></i>  Change Field Investigator</a>
                                            @endif
                                        @elseif(Auth::user()->user_type=='7x711')
                                            @if(CommonFunction::isDistrictSB(Auth::user()->id, $pilgrim->sb_district_id))
                                                @if($pilgrim->sb_verification == 1)
                                                    <a class="btn btn-primary" data-toggle="modal" data-target="#ProjectModal1" href="{!! url('sb/switchAssigned/'.Request::segment(3)) !!}" onclick="openMdoal1('.addProjectModal', '#frmAddProject1')" id=""><i class="fa fa-Assing"></i>  Change Field Investigator</a>
                                                @endif
                                            @endif
                                        @else
                                        @endif
                                    @endif
                                </div>
                                {{--end for all type of SB user--}}
                            @else
                                {{--end for all type of user without SB user--}}
                                <div class="panel-body">
                                    <div class="text-center">
                                        @if($pilgrim->sb_data_status == 'Published')
                                            SB Report for ({{$pilgrim->full_name_english}}) is ({{$pilgrim->sb_status_en}}) submitted by ({{ $pilgrim->sb_full_name }}) of ({{$pilgrim->sb_district_name}}) on {!! CommonFunction::updatedOn($pilgrim->updated_at) !!}

                                        @else
                                            @if($pilgrim->user_full_name)
                                                Assigned to {{ $pilgrim->user_full_name }}
                                                @if($pilgrim->area_nm_ban)
                                                    &nbsp;under SB office {{$pilgrim->area_nm_ban}}
                                                @endif
                                            @else
                                                @if($pilgrim->area_nm_ban)
                                                    Assigned to SB/DSB office {{$pilgrim->area_nm_ban}}
                                                @endif
                                            @endif
                                        @endif
                                    </div>
                                </div>

                            @endif
                        </div>
                    @endif
                    <div id="printDiv" class="hidden">
                        {{--@if( $pilgrim->payment_status == 12 ) --}}{{--For Paid--}}
                        {{--@include('pilgrim::bank-paid-voucher')--}}
                        {{--@else--}}
                        {{--@include('pilgrim::bank-voucher')--}}
                        {{--@endif--}}
                    </div>

                    <div class="panel-footer">
                        <div>
                        <span class="text-left">
                            <a href="{{ url('registration/application') }}" id="printBtn" class="btn btn-default"><i class="fa fa-times"></i> Close</a>
                        </span>
                        <span class="pull-right">
                        @if(!(CommonFunction::isBank())) {{--Not For Bank--}}
                            @if( $pilgrim->reg_payment_status == 12 ) {{--For Paid--}}
                            {{--@if(($user_type==2 || $user_type==4 || $user_type==11 || $user_type==12 || $user_type==10))--}}
                            {{--@if($pdfGenerator->status == 0)--}}
                            {{--@if($pdfGenerator->no_of_try>3)--}}
                            {{--This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($pdfGenerator->created_at) !!}. It has failed, Please submit a support request.--}}
                            {{--@else--}}
                            {{--This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($pdfGenerator->created_at) !!}. It may take some time, Once the voucher is ready you will be notified by sms.--}}
                            {{--@endif--}}
                            {{--@elseif($pdfGenerator->status == 1)--}}
                            {{--<a href="{{url('registration/reg-voucher/print/'.Encryption::encodeId($pdfGenerator->id))}}" id="" class="btn btn-default" ><i class="glyphicon glyphicon-print"></i> Print Registration Certificate</a>--}}
                            {{--@elseif($pdfGenerator->status == -1)--}}
                            {{--@if($pdfGenerator->no_of_try>3)--}}
                            {{--This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($pdfGenerator->created_at) !!}. It has failed, Please submit a support request.--}}
                            {{--@else--}}
                            {{--Your generated pdf voucher for download will be available shortly. Please try after some time.--}}
                            {{--@endif--}}
                            {{--@elseif ($pdfGenerator->status == -9)--}}
                            {{--This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($pdfGenerator->created_at) !!}. We are experiencing some error during pdf voucher generation process. Please submit a support request.--}}
                            {{--@else--}}
                            {{--@endif--}}
                            {{--@endif--}}
                            @else {{--If Not Paid--}}
                            @if(($user_type==2 || $user_type==11 || $user_type==12))
                                @if($pilgrim->reg_voucher_id > 0)
                                    <a href="{!! url('registration/reg-voucher/view').'/'.Encryption::encodeId($pilgrim->reg_voucher_id) !!}" class="btn btn-default">
                                        <i class="fa fa-eye"></i> Open Voucher</a>
                                @else
                                    @if((CommonFunction::passportMode()==1 && $pilgrim->passport_no) OR CommonFunction::passportMode()==0)  {{--If passport information is provided--}}
                                    <a href="{{url('registration/reg-voucher')}}" id="printBtn" class="btn btn-primary"><i class="fa fa-location-arrow"></i> Payment</a>
                                    @endif {{--end of passport condition--}}
                                @endif
                            @endif {{--end of group_payment_id condition--}}
                            @endif {{--end of payment_status condition--}}
                            @else
                                @if($pilgrim->reg_payment_status == 12) {{--For Paid--}}
                                @if(($user_type==2 || $user_type==11 || $user_type==12))
                                    {{--@if($pdfGenerator->status ==1)--}}

                                        {{--<a href="{{url('registration/reg-voucher/print/'.Encryption::encodeId($pdfGenerator->id))}}" id="" class="btn btn-default" ><i class="glyphicon glyphicon-print"></i> Print Registration Certificate</a>--}}
                                    {{--@else--}}
                                        {{--Certificate Pending--}}
                                    {{--@endif--}}
                                @endif
                                @endif
                            @endif
                            @if(($pilgrim->reg_payment_status == 0 && !(CommonFunction::isBank())) && $pilgrim->reg_voucher_id==0)
                                @if(ACL::getAccsessRight('reg-application','E'))
                                    <a href="{{url('registration/application/edit/'.Encryption::encodeId($pilgrim->id))}}" class="btn btn-primary">
                                        <i class="glyphicon glyphicon-edit"></i> Edit</a>
                                @endif
                            @endif
                            @if($pilgrim->sb_status_id>2 and $pilgrim->sb_status_id<6)
                                @if($pilgrim->sb_status_by == Auth::user()->id AND  $pilgrim->sb_data_status == 'Draft')
                                    <a href="{{url('sb/send-publish-single-report/'.Encryption::encodeId($pilgrim->id))}}" class="btn btn-success btn-default">
                                        <i class="fa fa-send"></i> Send Report
                                    </a>
                                @elseif(Auth::user()->user_type == '7x712' AND  $pilgrim->sb_data_status == 'Sent')

                                    <a href="{{url('sb/send-publish-single-report/'.Encryption::encodeId($pilgrim->id))}}" class="btn btn-warning btn-default">
                                        <i class="fa fa-ok"></i> Publish Report
                                    </a>
                                @elseif(Auth::user()->user_type == '7x711' AND  $pilgrim->sb_data_status == 'Sent')
                                    @if(CommonFunction::isDistrictSB(Auth::user()->id, $pilgrim->sb_district_id))
                                        <a href="{{url('sb/send-publish-single-report/'.Encryption::encodeId($pilgrim->id))}}" class="btn btn-warning btn-default">
                                            <i class="fa fa-ok"></i> Publish Report
                                        </a>
                                    @endif
                                @endif
                            @endif
                            @if($pilgrim->is_archived==0)
                                {!! CommonFunction::deletePilgrim($pilgrim->id) !!}
                            @endif
                        </span>
                        </div>
                        <div style=" text-align: center !important;">
                            <span style="  color: gray">
                                Created on:
                                @if( $pilgrim->created_at == '')
                                    Not Determined
                                @else
                                    {{ $pilgrim->created_at }}
                                @endif
                                by
                                @if( $pilgrim->created_by == '')
                                    Unknown
                                @else
                                    {{ CommonFunction::getFieldName($pilgrim->created_by, 'id', 'user_full_name', 'users') }}
                                @endif
                            </span>

                        </div>
                    </div>
                </div>
            </div>
            <!-- panel body--->
        </div>
        </div>

        <div class="col-md-12">
            <!-- Modal -->
            <div class="modal fade" id="nidinfoModal" role="dialog">
                <div class="modal-dialog">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">
                                NID Source Information
                            </h4>
                        </div>
                        <div class="modal-body">
                            <div id="nid_pilgrim_info">

                            </div>
                            <div class="clearfix">&nbsp;</div>
                            <div class="clearfix">&nbsp;</div>
                        </div>
                        <div class="modal-footer">
                            &nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection @section('footer-script')
    <script>
        function openMdoal1(link, div) {
            $(link).on('click', function(e) {
                e.preventDefault();
                $(div).load(
                        $(this).attr('href'),
                        function(response, status, xhr) {
                            if (status === 'error') {
                                //console.log('got here');
                                $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                            }
                            return this;
                        }
                );
            });
        }

        $(function() {
            $(document).ready(function() {
                $(".pilgrim_file_view_btn").on('click', function() {
                    var file = $(this).data('img');
                    var type = $(this).data('type');
                    $("." + type).html('<br/><img src="' + file + '" width="100%" height="auto" class="img-responsive img-thumbnail">');
                    return false;
                });
            })
        })


        $(function () {
            $(document).ready(function () {
                $(".nidinfo").on('click', function () {



                    btn_content = $(".nidinfo").html();
                    $(".nidinfo").html('<i class="fa fa-spinner fa-spin"></i> &nbsp;Loading...');


                    $.ajax({
                        type: "GET",
                        url: '/registration/application/view-nid-source/'+$(this).attr('nid')+'/'+$(this).attr('birthdate'),
                        success: function(html_data) {
                            if (html_data != '')
                            {
                                $("#nid_pilgrim_info").html(html_data);
                                $('#nidinfoModal').modal();
                                $(".nidinfo").html(btn_content);
                            }
                        }
                    });
                });
            })
        });


    </script>
    @endsection
            <!--- footer script--->