@extends('layouts.admin')

@section('page_heading',trans('messages.bank_acc'))

@section('content')

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            {!!trans('messages.bank_acc_edit')!!}
        </div>
        <!-- /.panel-heading -->
        @if(Session::has('message'))
        <span style="color:green">{!! Session::get('message');!!}</span>
        @endif
        <div class="panel-body">
            {!! Form::open(array('url' => 'registration/reg-voucher/bank-acc-update/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'groupCreateForm','enctype' =>'multipart/form-data', 'files' => 'true')) !!}
            <div class="box-body">
                <div class="form-group col-md-8 {{$errors->has('bank_id') ? 'has-error' : ''}}">
                    {!! Form::label('bank_id','Bank: ',['class'=>'col-md-4 control-label']) !!}
                    <div class="col-md-6">
                        {!! Form::select('bank_id', $bank_list, $bankAccountEdit->bank_id, ['class' => 'form-control required', 'id' => 'bank_id']) !!}
                        {!! $errors->first('bank_id','<span class="help-block">:message</span>') !!}
                    </div>
                </div>
                <div class="form-group col-md-8 {{$errors->has('branch') ? 'has-error' : ''}}">
                    {!! Form::label('branch','Branch : ',['class'=>'col-md-4 control-label']) !!}
                    <div class=" col-md-6">
                        {!! Form::select('branch', $branches, $bankAccountEdit->branch_id, ['class' => 'form-control required', 'id' => 'branch']) !!}
                        {!! $errors->first('branch','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-8 {{$errors->has('account_holder') ? 'has-error' : ''}}">
                    {!! Form::label('account_holder','Account Name: ',['class'=>'col-md-4 control-label']) !!}
                    <div class="col-md-6">
                        {!! Form::text('account_holder',$bankAccountEdit->account_holder,['class'=>'form-control required','placeholder'=>'Required (In English)', 
                        'data-rule-maxlength'=>'60']) !!}
                        {!! $errors->first('account_holder','<span class="help-block">:message</span>') !!}
                    </div>
                </div>


                <div class="form-group col-md-8 {{$errors->has('account_no') ? 'has-error' : ''}}">
                    {!! Form::label('account_no','Acc No : ',['class'=>'col-md-4 control-label']) !!}
                    <div class="col-md-6">
                        {!! Form::text('account_no',$bankAccountEdit->account_no,['class'=>'form-control required','placeholder'=>'Required (In Number)', 
                        'data-rule-maxlength'=>'60']) !!}
                        {!! $errors->first('account_no','<span class="help-block">:message</span>') !!}
                    </div>
                </div>



                <div class="col-md-12">
                    <div class="col-md-2">
                        <a href="{{ url('registration/reg-voucher/bank-acc-list') }}">
                            {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                        </a>
                    </div>
                    <div class="col-md-6">
                        {!! CommonFunction::showAuditLog($bankAccountEdit->updated_at, $bankAccountEdit->updated_by) !!}
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary pull-right next">
                            <i class="fa fa-chevron-circle-right"></i> Save</button>
                    </div>
                </div>



            </div><!-- /.box-body -->

            <div class="col-md-12">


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
            $("#bankAccForm").validate({
                errorPlacement: function () {
                    return false;
                }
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
                        url: "<?php echo url(); ?>/registration/reg-voucher/get-branch-by-bank-id",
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
    </script>
@endsection <!--- footer script--->