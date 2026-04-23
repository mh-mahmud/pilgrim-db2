@extends('layouts.admin')

@section('page_heading',trans('messages.branch_form'))

@section('content')
<?php
//$accessMode = ACL::getAccsessRight('BankPayment');
//if (!ACL::isAllowed($accessMode, 'A'))
//    die('no access right!');
?>
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.branch_form')!!} of {{$bank_name}}</b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/payment/store-branch','method' => 'patch', 'class' => 'form-horizontal smart-form', 'id' => 'branch-info',
            'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}

            <div class="form-group col-md-8 {{$errors->has('code') ? 'has-error' : ''}}">
                {!! Form::label('code','Code: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('code', '', ['class'=>'form-control required', 'data-rule-maxlength'=>'20']) !!}
                    {!! $errors->first('code','<span class="help-block">:message</span>') !!}
                    <p class="text-danger code-error"></p>
                </div>
            </div>

            <div class="form-group col-md-8 {{$errors->has('name') ? 'has-error' : ''}}">
                {!! Form::label('name','Branch Name: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('name', '', ['class'=>'form-control  required',  'data-rule-maxlength'=>'40']) !!}
                    {!! $errors->first('name','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            {!! Form::hidden('bank_id', Auth::user()->user_sub_type, ['id' => 'bank_id']) !!}
            <div class="form-group col-md-8 {{$errors->has('district') ? 'has-error' : ''}}">
                {!! Form::label('district','District: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::select('district',$districts, null, array('class'=>'form-control required', 'placeholder'=>'Select One')) !!}
                    {!! $errors->first('district','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="form-group col-md-8 {{$errors->has('thana') ? 'has-error' : ''}}">
                {!! Form::label('thana','Thana: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::select('thana', [], null, array('class'=>'form-control required', 'placeholder' => 'Select district first', 'disabled')) !!}
                    {!! $errors->first('thana','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-8 {{$errors->has('address') ? 'has-error' : ''}}">
                {!! Form::label('address','Address: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('address', '', ['class'=>'form-control  required', 'data-rule-maxlength'=>'100']) !!}
                    {!! $errors->first('address','<span class="help-block">:message</span>') !!}
                </div>
            </div>           

            <div class="form-group col-md-8 {{$errors->has('manager_name') ? 'has-error' : ''}}">
                {!! Form::label('manager_name',"Manager's Name: ",['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('manager_name', '', ['class'=>'form-control  required', 'data-rule-maxlength'=>'40']) !!}
                    {!! $errors->first('manager_name','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="form-group col-md-8 {{$errors->has('manager_mobile') ? 'has-error' : ''}}">
                {!! Form::label('manager_mobile', "Manager's Mobile: ",['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('manager_mobile', '', ['class'=>'form-control mobile_number_validation required']) !!}
                    {!! $errors->first('manager_mobile','<span class="help-block">:message</span>') !!}
                    <span class="text-danger mobile_number_error"></span>
                </div>
            </div>

            <div class="col-md-12">
                <a href="{{ url('/payment/branch') }}">
                    {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                </a>
                {{--  @if(ACL::getAccsessRight('payment','A')) --}}
                <button type="submit" class="btn btn-primary pull-right" id="submit_btn">
                    <i class="fa fa-chevron-circle-right"></i> Save</button>
                {{-- @endif --}}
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
    var _token = $('input[name="_token"]').val();

    var age = -1;
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        $("#branch-info").validate({
            errorPlacement: function () {
                return false;
            }
        });
    });

    $('#district').change(function () {
        $(this).after('<span class="loading_data">Loading...</span>');
        var self = $(this);
        var id = $(this).val();
        $('#thana').html('<option value="">Please wait</option>');
        $.post('/payment/get-thana-by-district-id', {id: id, _token: _token}, function (response) {
            if (response.responseCode == 1) {
                var option = '<option value="">Select One</option>';
                if (response.data.length >= 1) {
                    $.each(response.data, function (id, value) {
                        option += '<option value="' + value.area_id + '">' + value.area_nm + '</option>';
                    });
                }
                $('#thana').attr("disabled", false);
                $('#thana').html(option);
                $('#thana').trigger('change');
            } else {
                $('#thana').html('<option value="">Select One</option>');
            }
            self.next().hide();
        });
    });

    $("#code").blur(function () {
        var code = $(this).val().trim();
        var enc_bank_id = '<?php echo Auth::user()->user_sub_type; ?>';
        var enc_branch_id = '';
        if (code != '') {
            $(this).after('<span class="loading_data">Loading...</span>');
            var self = $(this);
            if (code.length > 0 && code.length < 12) {
                $.ajax({
                    type: "GET",
                    url: "<?php echo url(); ?>/payment/check-unique-code",
                    data: {code: code,
                        enc_bank_id: enc_bank_id,
                        enc_branch_id: enc_branch_id
                    },
                    success: function (res) {
                        if (res > 0) {
                            $('#submit_btn').attr("disabled", true);
                            $('.code-error').html('This code has already been used.');
                        } else {
                            $('#submit_btn').attr("disabled", false);
                            $('.code-error').html('');
                        }
                        self.next().hide();
                    }
                });
            } else {
                self.next().hide();
                $('.code-error').html('Code number should be at least 1 character to maximum  11 characters!');
                $('#submit_btn').attr("disabled", true);
            }
        }
    });
</script>
@endsection <!--- footer script--->