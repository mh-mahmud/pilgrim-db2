@extends('layouts.admin')

@section('page_heading',trans('messages.session_edit'))

@section('content')

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.session_edit')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => 'settings/update-session/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'sessionEditForm',
            'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
            <div class="box-body">

                <div class="form-group col-md-8 {{$errors->has('caption') ? 'has-error' : ''}}">
                    {!! Form::label('caption','Season Name: ',['class'=>'col-md-6 control-label required-star']) !!}
                    <div class="col-md-6">
                        {!! Form::text('caption', $sessions->caption,['class'=>'form-control bnEng required','placeholder'=>'Enter Season Name', 'data-rule-maxlength'=>'20']) !!}
                        {!! $errors->first('caption','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="col-md-12 col-lg-12">
                    <div class="panel panel-info">
                        <div class="col-lg-12">
                            <h5><b>MoRA Central Bank A/C for Govt. Pilgrims</b></h5>
                        </div>
                        <div class="panel-body">
                            <div class="form-group col-md-8 {{$errors->has('bank_id_govt') ? 'has-error' : ''}}">
                                {!! Form::label('bank_id_govt','Bank: ',['class'=>'col-md-6 control-label required-star']) !!}
                                <div class="col-md-6">
                                    {!! Form::select('bank_id_govt', $bank_list, $sessions->bank_id_govt, ['class' => 'form-control required', 'id' => 'bank_id']) !!}
                                    {!! $errors->first('bank_id_govt','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-md-8 {{$errors->has('branch_id_govt') ? 'has-error' : ''}}">
                                {!! Form::label('branch_id_govt','Branch: ',['class'=>'col-md-6 control-label required-star']) !!}
                                <div class=" col-md-6  ">
                                    {!! Form::select('branch_id_govt', $branch_list_govt, $sessions->branch_id_govt, ['class' => 'form-control required', 'id' => 'branch']) !!}
                                    {!! $errors->first('branch_id_govt','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                            <div class="form-group col-md-8 {{$errors->has('account_number_govt') ? 'has-error' : ''}}">
                                {!! Form::label('account_number_govt','A/C No.:',['class'=>'col-md-6 control-label required-star']) !!}
                                <div class="col-md-6">
                                    {!! Form::text('account_number_govt', $sessions->account_number_govt,['class'=>'form-control required','placeholder'=>'Enter Account Number', 'data-rule-maxlength'=>'25']) !!}
                                    {!! $errors->first('account_number_govt','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--========== Private area start =========-->
                <div class="col-md-12 col-lg-12">
                    <div class="panel panel-success">
                        <div class="col-lg-12">
                            <h5><b>MoRA Central Bank A/C for Non-Government Pilgrims</b></h5>
                        </div>
                        <div class="panel-body">

                            <div class="form-group col-md-8 {{$errors->has('bank_id_pvt') ? 'has-error' : ''}}">
                                {!! Form::label('bank_id_pvt','Bank : ',['class'=>'col-md-6 control-label required-star']) !!}
                                <div class="col-md-6">
                                    {!! Form::select('bank_id_pvt', $bank_list, $sessions->bank_id_pvt, ['class' => 'form-control required', 'id' => 'bank_id_pvt']) !!}
                                    {!! $errors->first('bank_id_pvt','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-md-8 {{$errors->has('branch_id_pvt') ? 'has-error' : ''}}">
                                {!! Form::label('branch_id_pvt','Branch: ',['class'=>'col-md-6 control-label required-star']) !!}
                                <div class=" col-md-6
                                     ">
                                    {!! Form::select('branch_id_pvt', $branch_list_pvt, $sessions->branch_id_pvt, ['class' => 'form-control required', 'id' => 'branch_id_pvt']) !!}
                                    {!! $errors->first('branch_id_pvt','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                            <div class="form-group col-md-8 {{$errors->has('account_number_pvt') ? 'has-error' : ''}}">
                                {!! Form::label('account_number_pvt','A/C No.: ',['class'=>'col-md-6 control-label required-star']) !!}
                                <div class="col-md-6">
                                    {!! Form::text('account_number_pvt', $sessions->account_number_pvt,['class'=>'form-control required','placeholder'=>'Enter Account Number', 'data-rule-maxlength'=>'25']) !!}
                                    {!! $errors->first('account_number_pvt','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ========= Private area end ========= -->


                    <div class="form-group col-md-8 {{$errors->has('min_pkg_amt_private') ? 'has-error' : ''}}">
                        {!! Form::label('min_pkg_amt_private','Minimum package amount: ',['class'=>'col-md-6 control-label required-star']) !!}
                        <div class="col-md-6">
                            {!! Form::text('min_pkg_amt_private', $sessions->min_pkg_amt_private,['class'=>'form-control required','placeholder'=>'Enter Minimum package amount for private', 'data-rule-maxlength'=>'25']) !!}
                            {!! $errors->first('min_pkg_amt_private','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-8 {{$errors->has('prv_pkg_amt_2gvt') ? 'has-error' : ''}}">
                        {!! Form::label('prv_pkg_amt_2gvt','Amount from private package to Govt. : ',['class'=>'col-md-6 control-label required-star']) !!}
                        <div class="col-md-6">
                            {!! Form::text('prv_pkg_amt_2gvt', $sessions->prv_pkg_amt_2gvt,['class'=>'form-control required','placeholder'=>'Enter Private package amount to govt', 'data-rule-maxlength'=>'25']) !!}
                            {!! $errors->first('prv_pkg_amt_2gvt','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-8 {{$errors->has('adjustable_amount_govt') ? 'has-error' : ''}}">
                        {!! Form::label('adjustable_amount_govt','Adjustable Amount Govt. : ',['class'=>'col-md-6  required-star control-label']) !!}
                        <div class="col-md-6">
                            {!! Form::text('adjustable_amount_govt', $sessions->adjustable_amount_govt, ['class'=>'form-control required']) !!}
                            {!! $errors->first('adjustable_amount_govt','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-8 {{$errors->has('adjustable_amount_pvt') ? 'has-error' : ''}}">
                        {!! Form::label('adjustable_amount_pvt','Adjustable Amount Pvt. : ',['class'=>'col-md-6  required-star control-label']) !!}
                        <div class="col-md-6">
                            {!! Form::text('adjustable_amount_pvt', $sessions->adjustable_amount_pvt, ['class'=>'form-control required']) !!}
                            {!! $errors->first('adjustable_amount_pvt','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-8 {{$errors->has('payement_allowed_govt') ? 'has-error' : ''}}">
                        {!! Form::label('payement_allowed_govt','Payment allowed Govt. : ',['class'=>'col-md-6 control-label required-star']) !!}
                        <div class="col-md-6">
                            <label>{!! Form::radio('payement_allowed_govt',  '1',  $sessions->payement_allowed_govt=='1'?true:'', ['class' => ' required area_type']) !!} Yes  </label>&nbsp;&nbsp;
                            <label>{!! Form::radio('payement_allowed_govt', '0',$sessions->payement_allowed_govt=='0'?true:'', ['class' => 'required area_type']) !!} No </label>&nbsp;&nbsp;
                            {!! $errors->first('payement_allowed_govt','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-8 {{$errors->has('payement_allowed_pvt') ? 'has-error' : ''}}">
                        {!! Form::label('payement_allowed_pvt','Payment allowed for Pvt. : ',['class'=>'col-md-6 control-label required-star']) !!}
                        <div class="col-md-6">
                            <label>{!! Form::radio('payement_allowed_pvt',  '1',  $sessions->payement_allowed_pvt=='1'?true:'', ['class' => ' required area_type']) !!} Yes  </label>&nbsp;&nbsp;
                            <label>{!! Form::radio('payement_allowed_pvt', '0',$sessions->payement_allowed_pvt=='0'?true:'', ['class' => 'required area_type']) !!} No </label>&nbsp;&nbsp;
                            {!! $errors->first('payement_allowed_pvt','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-8 {{$errors->has('payment_approved_govt') ? 'has-error' : ''}}">
                        {!! Form::label('payment_approved_govt','Payment approved for Govt. : ',['class'=>'col-md-6 control-label required-star']) !!}
                        <div class="col-md-6">
                            <label>{!! Form::radio('payment_approved_govt',  '1',  $sessions->payment_approved_govt=='1'?true:'', ['class' => ' required area_type']) !!} Yes  </label>&nbsp;&nbsp;
                            <label>{!! Form::radio('payment_approved_govt', '0',$sessions->payment_approved_govt=='0'?true:'', ['class' => 'required area_type']) !!} No </label>&nbsp;&nbsp;
                            {!! $errors->first('payment_approved_govt','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-8 {{$errors->has('payment_approved_pvt') ? 'has-error' : ''}}">
                        {!! Form::label('payment_approved_pvt','Payment approved for Pvt. : ',['class'=>'col-md-6 control-label required-star']) !!}
                        <div class="col-md-6">
                            <label>{!! Form::radio('payment_approved_pvt',  '1',  $sessions->payment_approved_pvt=='1'?true:'', ['class' => ' required area_type']) !!} Yes  </label>&nbsp;&nbsp;
                            <label>{!! Form::radio('payment_approved_pvt', '0',$sessions->payment_approved_pvt=='0'?true:'', ['class' => 'required area_type']) !!} No </label>&nbsp;&nbsp;
                            {!! $errors->first('payment_approved_pvt','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>


                    <div class="form-group col-md-12 {{$errors->has('pass_expire_date') ? 'has-error' : ''}}">
                        {!! Form::label('pass_expire_date','Passport expire date :',['class'=>'col-md-4 control-label font-ok required-star']) !!}
                        <div class="col-md-6">
                            <div class="datepicker_future input-group date col-sm-8">
                                <?php
                                $exp_date = ($sessions->pass_expire_date == null || $sessions->pass_expire_date == 0) ? null : CommonFunction::changeDateFormat($sessions->pass_expire_date);
                                ?>
                                {!! Form::text('pass_expire_date', $exp_date, ['class'=>'form-control input-sm required datepicker_future','placeholder'=>'Pick from Calender']) !!}
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            {!! $errors->first('pass_expire_date','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>



                    <div class="form-group col-md-8 {{$errors->has('state') ? 'has-error' : ''}}">
                        {!! Form::label('state','Status: ',['class'=>'col-md-6 control-label required-star']) !!}
                        <div class="col-md-6">
                            {!! Form::radio('state', 'inactive',  $sessions->state == 'inactive', ['class' => ' required']) !!} Inactive <br/>
                            {!! Form::radio('state', 'active', $sessions->state == 'active', ['class' => 'required']) !!} Active<br/>
                            {!! Form::radio('state', 'published',  $sessions->state == 'published', ['class' => 'required']) !!} Published
                            {!! $errors->first('state','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <!--                <div class="form-group col-md-8 {{$errors->has('archived') ? 'has-error' : ''}}">
                                        {!! Form::label('archived','Archived: ',['class'=>'col-md-6 control-label required-star']) !!}
                                        <div class="col-md-6">
                                            {!! Form::checkbox('archived', 1,  $sessions->archived, ['class'=>'required']) !!}
                                            {!! $errors->first('archived','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>-->

                </div><!-- /.box-body -->

                <div class="col-md-12">
                    <div class="col-md-3">
                        <a href="{{ url('/settings/list-session') }}">
                            {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                        </a>
                    </div>
                    <div class="col-md-7">
                        {!! CommonFunction::showAuditLog($sessions->updated_at, $sessions->updated_by) !!}
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary pull-right next">
                            <i class="fa fa-chevron-circle-right"></i> Save</button>
                    </div>
                </div><!-- /.box-footer -->

                {!! Form::close() !!}<!-- /.form end -->

                <div class="overlay" style="display: none;">
                    <i class="fa fa-refresh fa-spin"></i>
                </div>
            </div><!-- /.box -->
        </div>
    </div>

    @endsection


    @section('footer-script')

    <script>
        $(document).ready(function () {
            $("#sessionEditForm").validate({
                errorPlacement: function () {
                    return false;
                }
            });

            var today = new Date();
            var yyyy = today.getFullYear();
            $('.datepicker_future').datetimepicker({
                viewMode: 'years',
                format: 'DD-MMM-YYYY'
            });
        });

        $(document).ready(function () {
            $("#bank_id").change(function () {
                var self = $(this);
                var bankId = $('#bank_id').val();
                if (bankId !== '') {
                    $(this).after('<span class="loading_data">Loading...</span>');
                    $("#loaderImg").html("<img style='margin-top: -15px;' src='<?php echo url(); ?>/public/assets/images/ajax-loader.gif' alt='loading' />");
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/settings/get-branch-by-bank-id",
                        data: {
                            bankId: bankId
                        },
                        success: function (response) {
                            var option = '<option value="">Select One</option>';
                            if (response.responseCode == 1) {
                                $.each(response.data, function (id, value) {
                                    option += '<option value="' + id + '">' + value + '</option>';
                                });
                            }
                            $("#branch").html(option);
                            self.next().hide();
                        }
                    });
                }
            });
            $("#district").trigger('change');
        });

        $(document).ready(function () {
            $("#bank_id_pvt").change(function () {
                var self = $(this);
                var bankId = $('#bank_id_pvt').val();
                if (bankId !== '') {
                    $(this).after('<span class="loading_data">Loading...</span>');
                    $("#loaderImg").html("<img style='margin-top: -15px;' src='<?php echo url(); ?>/public/assets/images/ajax-loader.gif' alt='loading' />");

                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/settings/get-branch-by-bank-id",
                        data: {
                            bankId: bankId
                        },
                        success: function (response) {
                            var option = '<option value="">Select One</option>';
                            if (response.responseCode == 1) {
                                $.each(response.data, function (id, value) {
                                    option += '<option value="' + id + '">' + value + '</option>';
                                });
                            }
                            $("#branch_id_pvt").html(option);
                            self.next().hide();
                        }
                    });
                }
            });
            $("#district").trigger('change');
        });
    </script>
    @endsection <!--- footer script--->