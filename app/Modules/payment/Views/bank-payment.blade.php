@extends('layouts.admin')

@section('page_heading',trans('messages.payment_form'))

@section('content')
    <?php
    $accessMode = ACL::getAccsessRight('bankPayment');
    if (!ACL::isAllowed($accessMode, 'V'))
        die('no access right!');
    ?>
    <div class="col-lg-12">
        @if(!isset($payment_type))
            {!! $payment_type = '' !!}
        @endif
        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        <div class="panel panel-info">
            <div class="panel-heading">
                {!!trans('messages.new_payment_and_group_payment')!!}
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">

                <div class="box box-primary">
                    {!! Form::open(['url' => '/payment/search-payment', 'method' => 'post', 'class' => 'form', 'id'=>'group_pilgrim_search','role' => 'form']) !!}
                    <div class="box-body">
                        <div class="col-md-12">
                            <div class="form-group {{$errors->has('payment_type') ? 'has-error' : ''}}">
                                <div class="col-md-3">
                                    {!! Form::text('tracking_no',Request::get('tracking_no'),['class'=>'required form-control','placeholder'=>'Enter Voucher No']) !!}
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

                        <div class="col-md-4"></div>
                        <div class="col-md-4"><b>
                                @if($payment_type==1)
                                    Voucher No.: {!! $voucher_info->tracking_no !!}
                                @endif
                            </b> </div>
                        <br/><br/><br/>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
            <!-- tracking searching part end here-->
            <!-- Tracking table starting-->
            @if(!empty($pilgrims))
                <section class="content">
                    <div class="row">
                        @if(count($pilgrims)>0)
                            <?php $count_govt = 0; ?>
                            <?php $count_private = 0; ?>
                            <?php $total_amount = 0; ?>
                            <?php $total_pilgrim = 0; ?>
                            @foreach($pilgrims as $payment_info)
                                <?php $total_pilgrim++; ?>
                                @if($payment_info->is_govt=='Private')
                                    <?php $count_govt++; ?>
                                @elseif($payment_info->is_govt=='Government')
                                    <?php $count_private++; ?>
                                @endif
                                <div class="col-sm-12" style="clear: both;">

                                    <div class="col-md-3">
                                        <img src='{!! $pilgrim_pic[$payment_info->id] !!}' class="profile-user-img img-responsive img-circle"  alt="Pilgrim Picture" id="uploaded_pic"  width="200" />
                                        <br/><p class="text-center">Tracking No: <strong class="text-primary ">{!!$payment_info->tracking_no!!}</strong></p>
                                    </div>
                                    <div class="col-md-9" style="border-top: 1px solid silver;padding: 5px 0;">
                                        <div class="col-md-6">
                                            <dl class="dl-horizontal">
                                                <dt>Tracking ID :</dt>
                                                <dd>{!!$payment_info->tracking_no!!}</dd>
                                                <dt>Full Name :</dt>
                                                <dd>{!!$payment_info->full_name_english!!}</dd>
                                                <dt>Bangla :</dt>
                                                <dd>{!!$payment_info->full_name_bangla!!}</dd>
                                                <dt>Father Name :</dt>
                                                <dd>{!!$payment_info->father_name!!}</dd>
                                                <dt>Mother Name :</dt>
                                                <dd>{!!$payment_info->mother_name!!}</dd>
                                                <dt>Occupation :</dt>
                                                <dd>{!!$payment_info->occupation!!}</dd>
                                                <dt>Date of Birth :</dt>
                                                <dd>{!!$payment_info->birth_date!!}</dd>
                                                <dt>Mobile :</dt>
                                                <dd>{!!$payment_info->mobile!!}</dd>
                                                @if($payment_info->national_id)
                                                    <dt></dt>
                                                    <dd><span class="text-center">
                                    <img width="30" alt="Verified By Election Commission" src="/assets/images/ec.png"  title="Verified By Election Commission" />
                                    </span></dd>
                                                @endif
                                            </dl>
                                        </div>
                                        <div class="col-md-6">
                                            <dl class="dl-horizontal">

                                                {{--{!! dd($payment_info) !!}--}}
                                                @if($payment_info->district)
                                                    <dt>Address :</dt>
                                                    <dd>{!!$payment_info->village_ward!!}, {!! $payment_info->police_station !!}</dd>
                                                    <dd>{!! $payment_info->district !!}-{!! $payment_info->post_code !!}</dd>
                                                @endif
                                                @if($payment_info->national_id)
                                                    <dt>National ID :</dt>
                                                    <dd>{!! $payment_info->national_id !!}</dd>
                                                @elseif($payment_info->birth_certificate)
                                                    <dt>Birth Certificate ID :</dt>
                                                    <dd>{!! $payment_info->birth_certificate !!}</dd>
                                                @else
                                                    <dt class="text-danger">National ID :</dt>
                                                    <dd class="text-danger">No Identification Found</dd>
                                                @endif


                                                @if($payment_info->passport_no)
                                                    <dt>Passport No. :</dt>
                                                    <dd>{!!$payment_info->passport_no!!}</dd>
                                                @else
                                                    <?php $passMode = CommonFunction::passportMode(); ?>
                                                    @if($passMode=='1')
                                                        <dt class="text-danger">Passport No. :</dt>
                                                        <dd class="text-danger">Passport information not found</dd>
                                                    @else
                                                        <dt>Passport No. :</dt>
                                                        <dd></dd>
                                                    @endif
                                                @endif

                                                <dt>Gender :</dt>
                                                <dd>{!! $payment_info->gender !!}</dd>
                                                <dt>Marital Status :</dt>
                                                <dd>{!!$payment_info->marital_status!!}</dd>

                                                @if($payment_info->is_govt == 'Government')
                                                    <dt>Registration Fees :</dt>
                                                    <dd>{!! $fees->REG_FEES !!}</dd>
                                                    <dt>Registration Deposit :</dt>
                                                    <dd>{!! $fees->REG_DEPOSIT !!}</dd>
                                                    <?php
                                                    $total_amount += ($fees->REG_FEES + $fees->REG_DEPOSIT);
                                                    ?>
                                                @else
                                                    <dt>Registration Fees :</dt>
                                                    <dd>{!! $fees->REG_FEES_PRIVATE !!}</dd>
                                                    <dt>Registration Deposit :</dt>
                                                    <dd>{!! $fees->REG_DEPOSIT_PRIVATE !!}</dd>
                                                    <?php
                                                    $total_amount += ($fees->REG_FEES_PRIVATE + $fees->REG_DEPOSIT_PRIVATE);
                                                    ?>
                                                @endif

                                                <dd>
                                                    @if(!$payment_info->national_id && ($voucher_info->payment_status==0 OR $voucher_info->payment_status ==''))
                                                        <a href="{!! url('pilgrim-profile/'.Encryption::encodeId($payment_info->id))!!}" target="_blank" class="btn btn-primary btn-sm pull-right">Open</a>
                                                    @endif
                                                </dd>
                                            </dl>
                                        </div>
                                        @if(!$payment_info->national_id && ($voucher_info->payment_status==0 OR $voucher_info->payment_status ==''))
                                            <div class="col-md-12">
                                                <div class="text-center">
                                                    <span style="color: darkred"> এই হজযাত্রীর তথ্য NID কর্তৃক verify হয় নাই বিধায় Open বাটনে ক্লিক করে  প্রোফাইল থেকে সনদ পরীক্ষা করে নিচের অপশনে ক্লিক করুন। </span>
                                                    <br/><input type="checkbox" class="required i_agree_checkbox" id="all_doc_verify_{!! $payment_info->id !!}">
                                                    <label for="all_doc_verify_{!! $payment_info->id !!}">I have verified all the documents and its seems to be a valid document.</label>
                                                </div>
                                            </div>
                                        @endif
                                    </div><!-- /.box-body -->

                                </div>
                            @endforeach
                        @endif
                        <?php
                        if(count($paid_pilgrim_ids)>0){
                            echo '<div class="col-md-6 col-md-offset-3"><h4>Following Pilgrims are already paid:</h4>';
                            foreach($paid_pilgrim_ids as $paid_pilgrims){
                                foreach($paid_pilgrims as $paid_pilgrim){
                                    echo '<hr/> Name: '.$paid_pilgrim->full_name_english.'<br/>';
                                    echo 'Tracking No: '.$paid_pilgrim->tracking_no.'';
                                    echo '<a href="'. url('pilgrim-profile/'.Encryption::encodeId($paid_pilgrim->id)).'" target="_blank" class="btn btn-danger btn-sm pull-right">Open</a>';
                                }
                            }
                            echo '<h4>Please advice your client to remove those pilgrims from payment voucher</h4>';
                            echo '</div>';
                        }else{
                        ?>
                        @if($voucher_info->payment_status==0 OR $voucher_info->payment_status =='')
                            <div class="col-md-6 col-md-offset-3">
                                @if(Auth::user()->user_type == '11x421'){{-- Only bank user can received payment --}}
                                    @if(count($pilgrims)>0)
                                        <div class="panel panel-success">
                                            <div class="panel-heading">
                                                Voucher Confirmation
                                            </div>
                                            {!! Form::open(['url' => 'payment/submit-group-payment/','method' => 'post','id' => 'payment_done'])!!}
                                            {!! Form::hidden('last_updated_at', Encryption::encodeId($voucher_info->updated_at)) !!}
                                            {!! Form::hidden('last_updated_by', Encryption::encodeId($voucher_info->updated_by)) !!}
                                            <div class="panel-body">
                                                <div class="col-md-12" style="border-top: 1px solid silver">
                                                    <label class="pull-left text-left">Total:</label>
                                                    <span class="pull-right text-right">{!! number_format($total_amount)!!}</span>
                                                </div>
                                                <div class="clearfix"></div>
                                                <div class="col-md-12" style="border-top: 1px solid silver;padding-top: 5px;">
                                                    <label class="pull-left text-left">Transaction Ref. No/Scroll No.: </label>
                                                    <span class="pull-right text-right">{!! Form::text('ref_no', '',['class'=>'form-control required']) !!}</span>
                                                </div>
                                                @if($pin_code->pin!=0)
                                                    <div class="clearfix"></div><br/>
                                                    <div class="col-md-12" style="border-top: 1px solid silver;padding-top: 5px;">
                                                        <label class="pull-left text-left">Pin: </label>
                                                        <span class="pull-right text-right">{!! Form::text('pin', '',['class'=>'form-control required']) !!}</span>
                                                    </div>
                                                @else
                                                    This voucher has been changed, please ask for the revise voucher!
                                                @endif
                                                <div class="clearfix"></div><br/>
                                                <div class="col-md-12" style="border-top: 1px solid silver;padding-top: 5px;">
                                                    {!! $voucher_info->tracking_no !!} নং  ভাউচারের  {!! $total_pilgrim !!}  জন হজ্জযাত্রীর ফর্মের সাথে জন্ম নিবন্ধন সনদ / পাসপোর্ট / জাতীয় পরিচয়পত্র সঠিক পেয়েছি
                                                    <div class="text-center">
                                                        <input type="checkbox" class="i_agree_checkbox" id="i_agree_all">
                                                        <label for="i_agree_all">I Agree</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                            CommonFunction::passportMode();

                                            $total_exist = $total_pilgrim+$exist_quota_11+$exist_quota_12;
                                            $available = $conf->value3 - ($exist_quota_11+$exist_quota_12);
                                            ?>
                                            @if($total_exist > $conf->value3)
                                                <div class=" alert alert-danger">
                                                    Total quota for {{$is_govt}} is {{$conf->value3}}, Till now Pre-registered pilgrims is {{$exist_quota_12}} and {{$exist_quota_11}} pilgrims are in-process.
                                                    Available quota is : {{$available}}
                                                </div>
                                            @elseif(date('Y-m-d H:i:s') < $conf->value || date('Y-m-d H:i:s') > $conf->value2)
                                                <div class=" alert alert-danger">
                                                    Date expired ({{$conf->value}} to {{$conf->value2}})
                                                </div>
                                            @else
                                                <div class="panel-footer text-center">
                                                    {!! Form::hidden('tracking_no', Encryption::encodeId($voucher_info->tracking_no)) !!}
                                                    <button type="submit" class="btn btn-success btn-lg getPayment" title="Payment Submit" disabled>
                                                        <i class="fa fa-check"></i> Payment
                                                    </button>
                                                </div>
                                            @endif
                                            {!! Form::close()!!}
                                        </div>
                                    @else
                                        <div class="text-warning text-center">
                                            {!!Html::image('assets/images/warning.png') !!}
                                            <br/>
                                            <b>The group has no pilgrims.</b><br/><br/>
                                        </div>
                                    @endif
                                @else
                                    <div class="text-warning text-center">
                                        {!!Html::image('assets/images/warning.png') !!}
                                        <br/>
                                        <b>Payment can be collected by only bank user</b>
                                    </div>
                                @endif
                            </div>
                        @elseif($voucher_info->payment_status==11)
                            <div class="text-warning text-center">
                                {!!Html::image('assets/images/warning.png') !!}
                                <br/>
                                <b>Payment already done, But not approved.</b>
                            </div>
                        @elseif($voucher_info->payment_status==12)
                            <div class="text-success text-center">
                                {!!Html::image('assets/images/ok.png') !!}
                                Payment already received by {!! $voucher_info->bank_name.', Branch Code: '.$voucher_info->branch_code.', Ref No. : '.$voucher_info->ref_no !!}
                                <br/>
                            </div>
                        @else
                            <span class="text-danger">Error(Payment Status: {{$voucher_info->payment_status}}) </span>
                        @endif

                        <?php } ?>
                    </div>

                </section>
            @endif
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


            $(".i_agree_checkbox").on('click',verifyAgree);
            $("input[name=ref_no],input[name=pin]").on('keyup',verifyAgree);

            function verifyAgree(){
                var verified = true;
                $('.getPayment').prop('disabled', true);
                $("input[name=ref_no],input[name=pin]").each(function(){
                    if ($(this).val() == '') {
                        verified = false;
                    }
                });
                $(".i_agree_checkbox").each(function(i,input){
                    if ($(input).is(':checked') == false) {
                        verified = false;
                    }
                });
                if(verified){
                    $('.getPayment').prop('disabled', false);
                }
            }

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

                if(unchecked) {
                    return false;
                }else {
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