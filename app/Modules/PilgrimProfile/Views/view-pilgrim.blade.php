@extends('layouts.admin')
<?php
use Carbon\Carbon;
$user_type_explode = explode('x', Auth::user()->user_type);
if (is_array($user_type_explode) && array_key_exists(0, $user_type_explode)) {
    $user_type = $user_type_explode[0];
}
?>
@section('content')
    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="row">
        <div class="full col-sm-12">
            <div class="hidden">
                {!! Session::has('hiddenMsg') ? Session::get("hiddenMsg") : '' !!}
            </div>
            @if (count($errors) > 0)
                <div class="alert alert-danger alert-dismissible">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="panel panel-primary">

                <!-- .panel-heading -->
                <div class="panel-heading">
                    <div class="row text-center">
                        <b>Profile of {!!$pilgrim->full_name_english!!}</b>
                    </div>
                </div>

                <div class="panel-body">
                    <span class="full col-sm-12">

                        {{--left sided info--}}
                        <div class="col-sm-3">
                            <div class="panel panel-info">
                                <br/>
                                <div class="col-md-12">
                                    <div class="panel-thumbnail">
                                        <img class="img-responsive profile-user-img"
                                             src="{{ ($profile_pic =='' || $profile_pic==null)?url('assets/images/default_profile.jpg'):$profile_pic }}">
                                    </div>
                                </div>
                                <div class="panel-body  text-center">
                                    <p class="lead">{!!$pilgrim->full_name_english!!}</p>
                                    <p> {!! $pilgrim->per_police_station!!},
                                        {!! $pilgrim->per_district !!}-{!! $pilgrim->per_post_code !!}</p>
                                    <span>
                                    @if(ACL::getAccsessRight('pilgrim','V') && $pilgrim->national_id)
                                            <a href="javascript:void(0);"
                                               url="{!! url('pilgrim-profile/view-nid-source') !!}"
                                               nid="{!! Encryption::encode($pilgrim->national_id) !!}"
                                               birthdate="{!! Encryption::encode($pilgrim->birth_date) !!}"
                                               class="btn btn-xs btn-default nidinfo">
                                            <i class="fa fa-eye"></i>
                                            View NID
                                        </a>
                                        @endif
                                </span>
                                </div>
                            </div>
                            <ul class="list-group">
                                <li class="list-group-item text-center">
                                    Tracking ID:
                                    <strong>{!! strtoupper($pilgrim->tracking_no)!!}</strong>
                                </li>
                                <?php
                                $prefix = ($pilgrim->is_govt == 'Private' ? 'NG-' : 'G-');
                                ?>
                                @if($pilgrim->serial_no > 0)
                                    <li class="list-group-item text-center">
                                        Serial No:
                                        <strong>{!! $prefix . strtoupper($pilgrim->serial_no)!!}</strong>
                                    </li>
                                @endif
                            @if(!$pilgrim->national_id)
                                @if($birth_crt)
                                    <li class="list-group-item text-center">
                                        <a href="{{ $birth_crt  }}" target="_blank"
                                           class="btn btn-xs btn-default">
                                            Birth Reg Certificate
                                        </a>
                                        <br/>
                                    </li>
                                @endif
                                @if($nationality2)
                                    <li class="list-group-item text-center">
                                        <a href="{{ $nationality2  }}" target="_blank"
                                           class="btn btn-xs btn-default">
                                            NRB Passport Copy
                                        </a>
                                    </li>
                                @endif
                            @endif




                            </ul>
                        </div>

                        {{--Right sided info--}}
                        <div class="col-sm-9">
                            <div class="col-sm-12">
                                <div id="accordion" class="panel-group">

                                    {{--Basic information--}}
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a href="#collapseOne" data-toggle="collapse" aria-expanded="true"
                                                   class="">Basic Information</a>
                                            </h4>
                                        </div>
                                        <div class="panel-collapse collapse in" id="collapseOne" aria-expanded="true"
                                             style="">
                                            <div class="panel-body">
                                                <div class="col-md-12">
                                                    <div class="col-md-6">
                                                        <strong> Name in Bengali:</strong>
                                                        {!!$pilgrim->full_name_bangla!!}
                                                        <br/>
                                                        <strong> Father's Name:</strong>
                                                        {!!$pilgrim->father_name!!}
                                                        <br/>

                                                        @if($pilgrim->spouse_name)
                                                            <strong>Spouse Name: </strong>
                                                            {!!$pilgrim->spouse_name!!}
                                                            <br/>
                                                        @endif
                                                        @if($pilgrim->occupation)
                                                            <strong>Occupation: </strong>
                                                            {!!$pilgrim->occupation!!}
                                                            <br/>
                                                        @endif

                                                        @if($pilgrim->birth_certificate)
                                                            <strong>Birth Registration Number:</strong>
                                                            {!! $pilgrim->birth_certificate !!}
                                                            <br/>
                                                        @endif
                                                        @if($pilgrim->national_id)
                                                            <strong>
                                                                National ID:</strong>
                                                            {!! $pilgrim->national_id !!}
                                                            <br/>
                                                        @endif
                                                        <strong> Type:</strong>
                                                        @if($pilgrim->group_id>0)
                                                            Group
                                                        @else
                                                            Individual
                                                        @endif
                                                        <br/>
                                                        @if($pilgrim->voucher)
                                                            <strong>
                                                                Pre-reg voucher:</strong>
                                                            {!! $pilgrim->voucher !!}
                                                            <br/>
                                                        @endif
                                                        <br/>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <br/>
                                                        <strong>Mother Name:</strong>
                                                        {!!$pilgrim->mother_name!!}
                                                        <br/>
                                                        <strong>Date of Birth:</strong>
                                                        @if(isset($pilgrim->birth_date))
                                                            {!!CommonFunction::changeDateFormat($pilgrim->birth_date)!!}
                                                        @endif
                                                        <br/>
                                                        <small>({!!CommonFunction::age($pilgrim->birth_date)!!}Old.)
                                                        </small>
                                                        <br/>

                                                        <strong>Gender:</strong>
                                                        {!! ucfirst($pilgrim->gender) !!}
                                                        <br/>
                                                        <strong>Management:</strong>
                                                        {!! ucfirst($pilgrim->is_govt) !!}
                                                        <br/>

                                                        @if($pilgrim->reg_voucher)
                                                        <strong>Reg voucher:</strong>
                                                        {!! ucfirst($pilgrim->reg_voucher) !!}
                                                        <br/>
                                                        @endif



                                                    </div>

                                                </div>

                                                <div class="col-md-12"><br/></div>

                                                {{--contact information--}}
                                                <div class="col-md-6">
                                                    <label>Contact Information</label>

                                                    <div class="col-md-10">
                                                        <strong>Mobile:</strong>
                                                        {!!$pilgrim->mobile!!}

                                                        {{--SB Report--}}
                                                        <br/><br/>
                                                        @if($pilgrim->sb_publish==1)
                                                            <label>পুলিশ প্রতিবেদন :</label>
                                                            <strong>
                                                                {!! $pilgrim->sb_status_en !!}
                                                                @if($pilgrim->sb_updated_at && $pilgrim->sb_updated_at>0)
                                                                    <span class="help-block">
                                                            <small>
                                                                (Updated at {{CommonFunction::changeDateFormat($pilgrim->sb_updated_at,true,true)}}
                                                            </small>
                                                        </span>
                                                                @endif
                                                            </strong>
                                                        @endif
                                                    </div>

                                                </div>

                                                    <div class="col-md-6">
                                                        @if($pilgrim->is_registrable===1)
                                                            <br/>
                                                            {{--passport info--}}
                                                            <strong>Passport No:</strong>
                                                            {!!$pilgrim->passport_no!!}
                                                            <br/>
                                                            <strong>Passport Type:</strong>
                                                            {!! ucfirst($pilgrim->pass_type) !!}
                                                            <br/>

                                                            @if($pilgrim->pass_exp_date)
                                                                <strong>Passport Expire Date:</strong>
                                                                @if(isset($pilgrim->pass_exp_date))
                                                                    {!!CommonFunction::changeDateFormat($pilgrim->pass_exp_date)!!}
                                                                @endif
                                                            @endif
                                                        @endif
                                                        @if($pilgrim->nationality2)
                                                            <br>
                                                            <strong>Second Nationality:</strong>
                                                            {!!$pilgrim->nationality2!!}
                                                        @endif
                                                    </div>

                                                <div class="col-md-12"><br/></div>
                                                <div class="col-md-12">
                                                    <label>Address</label>
                                                </div>

                                                {{--Address--}}
                                                <div class="col-md-12">
                                                    <div class="col-md-12">
                                                        @if(!($pilgrim->pass_village=='' || $pilgrim->pass_thana_name=='' || $pilgrim->pass_district_name=='' || $pilgrim->pass_post_code))
                                                            <strong>Passport Address:</strong>
                                                            {!! $pilgrim->pass_village!!}, {!! $pilgrim->pass_thana_name!!},
                                                            {!! $pilgrim->pass_district_name !!}
                                                            -{!! $pilgrim->pass_post_code !!}
                                                        @endif
                                                    </div>
                                                    <div class="col-md-12">
                                                        <strong>Present Address:</strong>
                                                        {!!$pilgrim->village_ward!!}, {!! $pilgrim->police_station!!},
                                                        {!! $pilgrim->district !!}-{!! $pilgrim->post_code !!}
                                                    </div>

                                                    <div class="col-md-12">
                                                        <strong>Permanent Address:</strong>
                                                        {!!$pilgrim->per_village_ward!!}
                                                        , {!! $pilgrim->per_police_station!!},
                                                        {!! $pilgrim->per_district !!}-{!! $pilgrim->per_post_code !!}
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    {{--Payment Information--}}
                                    {{--pre registration--}}
                                    <div class="panel panel-info">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Pre-registration Payment</h3>
                                        </div> <!-- /.panel-heading -->
                                        @if( ($pilgrim->payment_status == 12) OR ($pilgrim->payment_status == 11) OR ($pilgrim->payment_status == -11) OR ($pilgrim->payment_status == -12) ) {{-- 11 For Unpaid/Pending. 12 For Paid--}}
                                        <div class="panel-body">
                                                <table class="table table-bordered table-striped">
                                                    @if($refundInfoLastTwo->count()!=0)
                                                        @foreach($refundInfoLastTwo->get() as $key=>$refundInfo)
                                                            <tr class="{{$refundInfo->refund_status != -12 ? 'bg-danger':''}}">
                                                                <td>
                                                                    Refund Requested
                                                                    {!! CommonFunction::updatedOn($refundInfo->created_at) !!}
                                                                    <br/>by
                                                                    <b>{!! CommonFunction::updatedBy($refundInfo->created_by) !!}</b>
                                                                    of {{ $bank_payment->bank_name }}
                                                                    @if($bank_payment->code)
                                                                        ({{ $bank_payment->code }})
                                                                    @endif
                                                                    @if( $refundInfo->refund_status == -12)
                                                                        <br/>Refund Approved at
                                                                        {!! CommonFunction::updatedOn($refundInfo->updated_at) !!}
                                                                        by
                                                                        <b>{!! CommonFunction::updatedBy($refundInfo->updated_by) !!}</b>
                                                                    @endif
                                                                </td>
                                                                <td>{!! $refundInfo->refund_type !!}</td>
                                                                <td colspan="2">
                                                                    <code>{!! number_format($refundInfo->amount) !!} </code><br/>{!! $refundInfo->status_name !!}
                                                                </td>
                                                                </td>

                                                                @if( $refundInfo->refund_status == -11 AND $refundInfo->created_by == Auth::user()->id)
                                                                    @if(ACL::getAccsessRight('bankPayment','RC'))
                                                                        <td>
                                                                            <a onclick="return confirm('Are you sure to cancel refund request for this Tracking no: {{$pilgrim->tracking_no }}?');"
                                                                               href="{{url('payment/cancel-refund-request/' . Encryption::encodeId($refundInfo->id))}}"
                                                                               class="btn btn-sm btn-warning"><i
                                                                                        class="fa fa-remove"></i> Cancel
                                                                                Refund</a>
                                                                        </td>
                                                                    @endif
                                                                @else
                                                                    <td>&nbsp;</td>
                                                                @endif

                                                                @if(Auth::user()->user_type=='3x305')
                                                                    @if( $refundInfo->refund_status == -11 AND $refundInfo->created_by != Auth::user()->id)
                                                                        <td>
                                                                            @if(ACL::getAccsessRight('bankPayment','ARR'))
                                                                                <a onclick="return confirm('Are you sure to approve refund request for this Tracking no: {{$pilgrim->tracking_no }}?');"
                                                                                   href="{{url('payment/approved-refund-request/' . Encryption::encodeId($refundInfo->id))}}"
                                                                                   class="btn btn-sm btn-success"><i
                                                                                            class="fa fa-check"></i> Approve
                                                                                    Refund</a>
                                                                            @endif
                                                                            @if(ACL::getAccsessRight('bankPayment','RRR'))
                                                                                <a onclick="return confirm('Are you sure to reject refund request for this Tracking no: {{$pilgrim->tracking_no }}?');"
                                                                                   href="{{url('payment/reject-refund-request/' . Encryption::encodeId($refundInfo->id))}}"
                                                                                   class="btn btn-sm btn-danger"><i
                                                                                            class="fa fa-remove"></i> Reject
                                                                                    Refund</a>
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
                                                @if($paymentInfo->count())
                                                <table class="table table-bordered table-striped">
                                                        @foreach($paymentInfo as $payment)
                                                        <tr class="{{$payment->payment_status!=12 ? 'bg-danger':''}}">
                                                                <td>
                                                                    Payment received
                                                                    {!! CommonFunction::updatedOn($payment->received_at) !!}
                                                                    <br/>by
                                                                    <b>{!! CommonFunction::updatedBy($payment->received_by) !!}</b>
                                                                    of {{ $bank_payment->bank_name }}
                                                                    @if($bank_payment->code)
                                                                        ({{ $bank_payment->code }})
                                                                    @endif
                                                                    @if( $payment->payment_status == 12)
                                                                        <br/>Payment Approved at
                                                                        {!! CommonFunction::updatedOn($payment->confirmed_at) !!}
                                                                        by
                                                                        <b>{!! CommonFunction::updatedBy($payment->confirmed_by) !!}</b>
                                                                    @endif
                                                                </td>
                                                                <td>{!! $payment->payment_type !!}</td>
                                                                <td colspan="2">
                                                                    <code>{!! number_format($payment->amount) !!}</code><br/>{!! $pilgrim->payment_status_name !!}
                                                                </td>

                                                            @if(CommonFunction::isBank())
                                                                @if(($payment->payment_status == 12 AND ($payment->received_by == Auth::user()->id OR $payment->confirmed_by == Auth::user()->id)))
                                                                    @if(ACL::getAccsessRight('bankPayment','RR'))
                                                                        @if($canRefund)
                                                                            <td>
                                                                                    <a onclick="return confirm('Are you sure to Refund request for this Tracking no: {{$pilgrim->tracking_no }}?');"
                                                                                       href="{{url('payment/refund-request/' . Encryption::encodeId($pilgrim->id))}}"
                                                                                       class="btn btn-sm btn-danger"><i
                                                                                                class="fa fa-check"></i>
                                                                                        Refund Request</a></td>
                                                                        @endif
                                                                    @endif
                                                                @endif
                                                            @endif
                                                            </tr>
                                                    @endforeach
                                                    </table>
                                            @endif
                                            </div>
                                        @else
                                            <p class="text-danger text-center">{!!Html::image('assets/images/warning.png') !!}
                                                Not payment yet!</p>
                                        @endif
                                    </div>

                                    {{--Registration info--}}
                                    @if($pilgrim->is_registrable===1)
                                        <div class="panel panel-info">
                                            <div class="panel-heading">
                                                <h3 class="panel-title">Registration Payment</h3>
                                            </div> <!-- /.panel-heading -->
                                            <div class="panel-body">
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

                                                                প্রাক্‌-নিবন্ধনের {!! number_format($reg_paymentInfo->adjusted_amount,2) !!}
                                                                টাকা সমন্বয় করার পরে
                                                                @if($reg_paymentInfo->prv_pkg_amt_2gvt>0)
                                                                    বাকি {!! number_format($reg_paymentInfo->prv_pkg_amt_2gvt,2) !!}
                                                                    টাকা {!! $reg_paymentInfo->govt_bank_name !!} এর হিসাব
                                                                    নম্বর {!! $reg_paymentInfo->govt_bank_account_name !!}তে
                                                                    জমা হয়েছে,
                                                                @endif
                                                                বাকি {!! number_format($reg_paymentInfo->remaining_amount,2) !!}
                                                                টাকা {!! $reg_paymentInfo->pvt_self_bank_name !!} এর হিসাব
                                                                নং {!! $reg_paymentInfo->pvt_self_bank_account_no !!} তে জমা
                                                                হয়েছে।
                                                                @else  {{-- For Govt Voucher amount message --}}
                                                                প্রাক্‌-নিবন্ধনের {!! number_format($reg_paymentInfo->adjusted_amount,2) !!}
                                                                টাকা সমন্বয় করে
                                                                বাকি {!! number_format($reg_paymentInfo->remaining_amount,2) !!}
                                                                টাকা {!! $reg_paymentInfo->govt_bank_name !!} এর হিসাব
                                                                নম্বর {!! $reg_paymentInfo->govt_bank_account_name !!} তেজমা
                                                                হয়েছে।
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                <code>
                                                                    {!! $reg_paymentInfo->package_amount -$reg_paymentInfo->adjusted_amount  !!}
                                                                    {!! $reg_paymentInfo->reg_payment_status_name !!}
                                                                </code>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                @else
                                                    <p class="text-danger text-center">{!!Html::image('assets/images/warning.png') !!}
                                                        Not payment yet!</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    {{--Payment information end--}}

                                    {{--verification reporting--}}
                                    @if( $pilgrim->payment_status == 12 && in_array(Auth::user()->user_type, array('7x711','7x712','7x713','3x305','2x202','2x203','1x101'))) {{--For Paid--}}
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
                                                                        by
                                                                        <b>{!! CommonFunction::updatedBy($sbReport->updated_by) !!}</b>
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
                                                    <p class="alert alert-danger">{!!Html::image('assets/images/warning.png') !!}
                                                        No SB Information!</p>
                                                @endif

                                                @if(ACL::getAccsessRight('sb','E'))
                                                    @if(Auth::user()->user_type=='7x712')

                                                        @if($pilgrim->sb_verification == 1)
                                                            <a class="btn btn-primary" data-toggle="modal"
                                                               data-target="#ProjectModal1"
                                                               href="{!! url('sb/switchAssigned/'.Request::segment(3)) !!}"
                                                               onclick="openMdoal1('.addProjectModal', '#frmAddProject1')"
                                                               id=""><i class="fa fa-Assing"></i> Change Field
                                                                Investigator</a>
                                                        @endif
                                                    @elseif(Auth::user()->user_type=='7x711')
                                                        @if(CommonFunction::isDistrictSB(Auth::user()->id, $pilgrim->sb_district_id))
                                                            @if($pilgrim->sb_verification == 1)
                                                                <a class="btn btn-primary" data-toggle="modal"
                                                                   data-target="#ProjectModal1"
                                                                   href="{!! url('sb/switchAssigned/'.Request::segment(3)) !!}"
                                                                   onclick="openMdoal1('.addProjectModal', '#frmAddProject1')"
                                                                   id=""><i class="fa fa-Assing"></i> Change Field
                                                                    Investigator</a>
                                                            @endif
                                                        @endif
                                                    @else
                                                    @endif
                                                @endif
                                            </div>
                                            {{--end for all type of SB user--}}
                                        @else
                                            {{--for 3x305, 2x202,  2x203, 1x101--}}
                                            @if(Auth::user()->user_type=='3x305' || Auth::user()->user_type=='2x202' || Auth::user()->user_type=='2x203' || Auth::user()->user_type=='1x101')
                                                <div class="panel-body">
                                                    <div class="text-center">
                                                        @if($pilgrim->sb_data_status == 'Published')
                                                            SB Report for ({{$pilgrim->full_name_english}}) is
                                                            ({{$pilgrim->sb_status_en}}) submitted by
                                                            ({{ $pilgrim->sb_full_name }})
                                                            of({{$pilgrim->sb_district_name}}
                                                            )on {!! CommonFunction::updatedOn($pilgrim->updated_at) !!}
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
                                        @endif
                                    </div>
                                    @endif
                                    {{--verification report end--}}

                                    @if($user_type==='12')
                                        {{--Agency Information--}}
                                        <div class="panel panel-success">
                                            <div class="panel-heading">
                                                <h3 class="panel-title">Agency Information</h3>
                                            </div> <!-- /.panel-heading -->
                                            <div class="panel-body">
                                                @if($pre_reg_agency_info!='')
                                                    <b>Pre-registration</b>
                                                    @if($pre_reg_agency_info!='')
                                                        <div class="well well-sm">
                                                            <p class="text-center">
                                                                <mark><b>{!! $pre_reg_agency_info->name!!}</b></mark>
                                                                ,
                                                                <span>লাইসেন্স নং : {!! $pre_reg_agency_info->license_no!!}</span>,
                                                                <small><b>Contact: </b></small>
                                                                <span>{!! $pre_reg_agency_info->phone.', '.$pre_reg_agency_info->email!!}</span>
                                                                {!! $pre_reg_agency_info->location!!}
                                                            </p>
                                                        </div>
                                                    @endif
                                                @endif
                                                <div class="clearfix"></div>
                                                @if($reg_agency_info!='')
                                                    <b>Registration</b>
                                                    <div class="well well-sm">
                                                        <p class="text-center">
                                                            <mark><b>{!! $reg_agency_info->name!!}</b></mark>
                                                            ,
                                                            <span>লাইসেন্স নং : {!! $reg_agency_info->license_no!!}</span>,
                                                            <small><b>Contact: </b></small>
                                                            <span>{!! $reg_agency_info->phone.', '.$reg_agency_info->email!!}</span>
                                                            {!! $reg_agency_info->location!!}
                                                        </p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    {{--Agency Information end--}}
                                    @elseif($user_type==='10' || $user_type==='4')
                                        {{--Govt. User Information--}}
                                        <div class="panel panel-success">
                                            <div class="panel-heading">
                                                <h3 class="panel-title">Govt. User Information</h3>
                                            </div> <!-- /.panel-heading -->
                                            <div class="panel-body">
                                                @if($pre_reg_govt_user!='')
                                                    <b>Pre-registration ({{$pre_reg_govt_user->user_type_name}})</b>
                                                    @if($pre_reg_govt_user!='')
                                                        <div class="well well-sm">
                                                            <p class="text-center">
                                                                Pre registered by <b>{{$pre_reg_govt_user->user_full_name}}</b>,
                                                                <small><b>Contact: </b></small>
                                                                <span>{!! $pre_reg_govt_user->user_phone.', '.$pre_reg_govt_user->user_email!!}</span>,
                                                                {!! $pre_reg_govt_user->district!!}
                                                            </p>
                                                        </div>
                                                    @endif
                                                @endif
                                                <div class="clearfix"></div>
                                                    @if($reg_govt_user!='')
                                                        <b>Registration ({{$reg_govt_user->user_type_name}})</b>
                                                        @if($reg_govt_user!='')
                                                            <div class="well well-sm">
                                                            <p class="text-center">
                                                                Pre registered by <b>{{$reg_govt_user->user_full_name}}</b>,
                                                                <small><b>Contact: </b></small>
                                                                <span>{!! $reg_govt_user->user_phone.', '.$reg_govt_user->user_email!!}</span>,
                                                                {!! $reg_govt_user->district!!}
                                                            </p>
                                                        </div>
                                                        @endif
                                                    @endif
                                            </div>
                                        </div>
                                        {{--Agency Information end--}}
                                    @endif

                                </div>
                            </div>
                        </div>

                        <span class="pull-right">
                            @if(ACL::getAccsessRight('pilgrim','E'))
                                @if($pilgrim->is_registrable==0 && $pilgrim->group_payment_id==0 && $pilgrim->payment_status==0)
                                    <a href="{{url('pilgrim/edit/'.Encryption::encodeId($pilgrim->id))}}"
                                       class="btn btn-primary">
                                            <i class="glyphicon glyphicon-edit"></i> Edit</a>
                                @elseif($pilgrim->is_registrable==1 && $pilgrim->reg_voucher_id==0 && $pilgrim->reg_payment_status==0)
                                    <a href="{{url('registration/application/edit/'.Encryption::encodeId($pilgrim->id))}}"
                                       class="btn btn-primary">
                                            <i class="glyphicon glyphicon-edit"></i> Edit</a>
                                @endif
                            @endif

                            @if(Auth::user()->id===$pilgrim->created_by)
                                @if($pilgrim->group_payment_id > 0 and $pilgrim->is_registrable==0 and $pilgrim->payment_status==0)
                                    <a href="{!! url('group-payment/view').'/'.Encryption::encodeId($pilgrim->group_payment_id) !!}"
                                       class="btn btn-default">
                                            <i class="fa fa-eye"></i> Pre-registration Voucher
                                    </a>
                                @elseif($pilgrim->reg_voucher_id > 0 and $pilgrim->is_registrable==1 and $pilgrim->reg_payment_status==0)
                                    <a href="{!! url('registration/reg-voucher/view').'/'.Encryption::encodeId($pilgrim->reg_voucher_id) !!}"
                                       class="btn btn-default">
                                            <i class="fa fa-eye"></i> Registration Voucher
                                    </a>
                                @endif
                                @if($pilgrim->is_archived==0)
                                    {!! CommonFunction::deletePilgrim($pilgrim->id) !!}
                                @endif
                            @endif
                        </span>
                    </span>
                        <!-- .panel-body -->
                </div>
            </div>
        </div><!-- /.panel -->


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

        <div style=" text-align: center !important;">
            <span style=" color: gray">
                Last updated
                {{Carbon::createFromFormat('Y-m-d H:i:s', @$pilgrim->updated_at)->diffForHumans() }}
                 by
                @if( $pilgrim->created_by == '')
                    Unknown
                @else
                    {{ CommonFunction::getFieldName($pilgrim->updated_by, 'id', 'user_full_name', 'users') }}
                @endif
            </span>
        </div>
        <br/>

    </div><!-- /.full col-sm-12 -->
    </div>
@endsection

@section('footer-script')
    <script>
        function openModal(link, div) {
            $(link).on('click', function (e) {
                e.preventDefault();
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

        $(function () {
            $(document).ready(function () {
                $("#passport-update-request").validate({
                    errorPlacement: function () {
                        return false;
                    }
                });
                $(".form").validate({
                    errorPlacement: function () {
                        return false;
                    }
                });

                $("#updatePassport").click(function () {
                    var pilgrimId = $(this).data('pilgrim-id');
                    $('#pilgrimId').val($(this).data('pilgrim-id'));
                    $('#updatePassportModal').modal('show');
                });


                var today = new Date();
                var yyyy = today.getFullYear();
                var mm = today.getMonth() + 1;
                if (mm < 10) {
                    mm = '0' + mm;
                }
                var dd = today.getDate();
                if (dd < 10) {
                    dd = '0' + dd;
                }
                var minDate = yyyy + "-" + mm + "-" + dd;
                $('.datepicker').datetimepicker({
                    viewMode: 'years',
                    format: 'YYYY-MM-DD',
                    minDate: -0,
                    maxDate: (new Date())

                });
                $('.re_dob').datetimepicker({
                    viewMode: 'months',
                    format: 'YYYY-MM-DD'
                });

                var today = new Date();
                var yyyy = today.getFullYear();
                var mm = today.getMonth();
                var dd = today.getDate();
                var pass_expire_date = '<?php echo $pass_expire_date; ?>';
                $('.pass_issue_date').datetimepicker({
                    viewMode: 'years',
                    format: 'DD-MMM-YYYY',
                    maxDate: (new Date()),
                    minDate: '01/01/' + (yyyy - 6)
                });

                $('.pass_exp_date2').datetimepicker({
                    viewMode: 'months',
                    format: 'DD-MMM-YYYY',
                    minDate: pass_expire_date
                });

                $(".pilgrim_file_view_btn").on('click', function () {
                    var file = $(this).data('img');
                    var type = $(this).data('type');
                    $("." + type).html('<br/><img src="' + file + '" width="100%" height="auto" class="img-responsive img-thumbnail">');
                    return false;
                });

                $("#pass_district").change(function () {
                    $(this).after('<span class="loading_data">Loading...</span>');
                    var districtId = $(this).val();
                    var self = $(this);
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/pilgrim/get-police-stations-with-id",
                        data: {
                            districtId: districtId,
                            lang: 'en'
                        },
                        success: function (response) {
                            //console.log(response);
                            var option = '<option value="">Select One</option>';
                            if (response.responseCode == 1) {
                                $.each(response.data, function (id, value) {
                                    var selected = self.parent().find('.hidden_district').val() == id ? 'selected = "selected"' : '';
                                    option += '<option value="' + id + '" ' + selected + '>' + value + '</option>';
                                });
                            }
                            $(self).parent().parent().parent().find(".police_station").html(option);
                            $(self).next().hide();
                        }
                    });
                });

            })
        })

        $(function () {
            $(".nidinfo").on('click', function () {

                btn_content = $(".nidinfo").html();
                $(".nidinfo").html('<i class="fa fa-spinner fa-spin"></i> &nbsp;Loading...');

                if (!$(this).attr('nid')) {
                    alert('NID not exist');
                    $(".nidinfo").html(btn_content);
                    return false;
                }

                $.ajax({
                    type: "GET",
                    url: '/pilgrim-profile/view-nid-source/' + $(this).attr('nid') + '/' + $(this).attr('birthdate'),
                    success: function (html_data) {
                        if (html_data != '') {
                            $("#nid_pilgrim_info").html(html_data);
                            $('#nidinfoModal').modal();
                            $(".nidinfo").html(btn_content);
                        }
                    }
                });
            });

            $(".submit_missing_data").on('click', function () {
                if (!$('#remarks').val()) {
                    alert('Remarks should be given remarks');
                    return false;
                }

                $('.submit_missing_data').attr('disabled', 'disabled');
                $('#missingForm').submit();
            });

            $(".luggage_found_form_btn").on('click', function () {

                var _token = $('input[name="_token"]').val();
                var id = $(this).attr('id');

                if (!confirm('Are you sure to have found this luggage?')) {
                    return false;
                }


                $.ajax({
                    url: '/pilgrim-profile/luggage-found',
                    type: 'post',
                    data: {
                        '_token': _token,
                        'id': id
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        //console.log(errorThrown);

                    },
                    beforeSend: function (xhr) {
                        //console.log('before send');
                    },
                    complete: function () {
                        //completed
                    }
                });


            });
            $(".submit_pilgrim_missing").on('click', function () {
                if (!$('#remarks1').val()) {
                    alert('Remarks should be given');
                    return false;
                }
                $('.submit_pilgrim_missing').attr('disabled', 'disabled');
                $('#missingPilgrimForm').submit();
            });

            $(".pilgrim_found_form_btn").on('click', function () {

                var _token = $('input[name="_token"]').val();
                var id = $(this).attr('id');

                if (!confirm('Are you sure to have found this Pilgrim?')) {
                    return false;
                }


                $.ajax({
                    url: '/pilgrim-profile/pilgrim-found',
                    type: 'post',
                    data: {
                        '_token': _token,
                        'id': id
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        //console.log(errorThrown);

                    },
                    beforeSend: function (xhr) {
                        //console.log('before send');
                    },
                    complete: function () {
                        //completed
                    }
                });

            });
        });

        $(".submit_sms_data").on('click', function () {
            if (!$('#mobile').val()) {
                alert('Mobile number should be given');
                return false;
            }
            if (!$('#sms').val()) {
                alert('SMS content should be given');
                return false;
            }
            $('.submit_sms_data').attr('disabled', 'disabled');
            $('#smsForm').submit();
        });

        $(function () {
            $(document).ready(function () {
                $('.house_picture').click(function () {
                    $.ajax({
                        type: "GET",
//                    url: '/pilgrim-profile/view-nid-source/' + $(this).attr('nid') + '/' + $(this).attr('birthdate'),
                        url: 'get-house-picture',
                        data: {
                            picture_id: $('.house_picture').data('id'),
                            picture_type: 'house'
                        },
                        success: function (html_data) {
                            if (html_data != '') {
                                $("#images").html(html_data);
                                $('#house_picture_modal').modal();
                            }
                        }
                    });
                })
            })
        });


    </script>

@endsection
