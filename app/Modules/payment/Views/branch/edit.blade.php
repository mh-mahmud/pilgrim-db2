@extends('layouts.admin')

@section('page_heading',trans('messages.branch_edit'))

@section('content')
<?php
//$accessMode = ACL::getAccsessRight('BankPayment');
//if (!ACL::isAllowed($accessMode, 'E'))
//    die('no access right!');
?>
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.branch_edit')!!} of {{$bank_name}} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/payment/update-branch/'.$encrypted_id,'method' => 'patch', 'class' => 'form-horizontal smart-form', 'id' => 'branch-info',
            'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}

            <div class="form-group col-md-8 {{$errors->has('code') ? 'has-error' : ''}}">
                {!! Form::label('code','Code: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('code', $data->code, ['class'=>'form-control required', 'data-rule-maxlength'=>'20']) !!}
                    {!! $errors->first('code','<span class="help-block">:message</span>') !!}
                    <p class="text-danger code-error"></p>
                </div>
            </div>

            <div class="form-group col-md-8 {{$errors->has('name') ? 'has-error' : ''}}">
                {!! Form::label('name','Branch Name: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('name', $data->name, ['class'=>'form-control required',  'data-rule-maxlength'=>'40']) !!}
                    {!! $errors->first('name','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            {!! Form::hidden('bank_id', $data->bank_id, ['id' => 'bank_id']) !!}
            <div class="form-group col-md-8 {{$errors->has('district') ? 'has-error' : ''}}">
                {!! Form::label('district','District: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::select('district',$districts, $data->district, array('class'=>'form-control required')) !!}
                    {!! $errors->first('district','<span class="help-block">:message</span>') !!}
                    {!! Form::hidden('hidden_district', $data->district, ['class' => 'hidden_district', 'id' => 'hidden_district']) !!}
                </div>
            </div>
            <div class="form-group col-md-8 {{$errors->has('thana') ? 'has-error' : ''}}">
                {!! Form::label('thana','Thana: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::select('thana', $thanas, $data->thana, array('class'=>'form-control required', 'readonly')) !!}
                    {!! $errors->first('thana','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-8 {{$errors->has('address') ? 'has-error' : ''}}">
                {!! Form::label('address','Address: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('address', $data->address, ['class'=>'form-control required','data-rule-maxlength'=>'100']) !!}
                    {!! $errors->first('address','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-8 {{$errors->has('manager_name') ? 'has-error' : ''}}">
                {!! Form::label('manager_name',"Manager's Name: ",['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('manager_name', $data->manager_name, ['class'=>'form-control required', 'data-rule-maxlength'=>'40']) !!}
                    {!! $errors->first('manager_name','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="form-group col-md-8 {{$errors->has('manager_mobile') ? 'has-error' : ''}}">
                {!! Form::label('manager_mobile', "Manager's Mobile: ",['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('manager_mobile', $data->manager_mobile, ['class'=>'form-control mobile_number_validation required',
                    'data-rule-maxlength'=>'16']) !!}
                    {!! $errors->first('manager_mobile','<span class="help-block">:message</span>') !!}
                    <span class="text-danger mobile_number_error"></span>
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-2">
                    <a href="{{ url('/payment/branch') }}">
                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                </div>
                <div class="col-md-6 col-md-offset-1">
                    {!! CommonFunction::showAuditLog($data->updated_at, $data->updated_by) !!}
                </div>
                <div class="col-md-2">
                    {{-- @if(ACL::getAccsessRight('payment','E')) --}}
                    <button type="submit" class="btn btn-primary pull-right" id="submit_btn">
                        <i class="fa fa-chevron-circle-right"></i> Save</button>
                    {{-- @endif --}}
                </div>
            </div>

            {!! Form::close() !!}<!-- /.form end -->

            <div class="overlay" style="display: none;">
                <i class="fa fa-refresh fa-spin"></i>
            </div>
        </div><!-- /.box -->
    </div>


</div>

@if(count($branch_users) > 0)
<div class="col-lg-12">
    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class=""><b>List of Branch Users</b></div>
        </div><!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($branch_users as $user)
                        <tr>
                            <th>{{$user->user_full_name}}</th>
                            <th>{{$user->user_email}}</th>
                            <th>{{$user->user_phone}}</th>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div><!-- /.table-responsive -->
        </div><!-- /.panel-body -->
    </div><!-- /.panel -->
</div><!-- /.col-lg-12 -->
@endif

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
                $('#thana').attr("readonly", false);
                $('#thana').html(option);
                $('#thana').trigger('change');
            }
            self.next().hide();
        });
    });

    $("#code").blur(function () {
        var code = $(this).val().trim();
        var enc_bank_id = '<?php echo $data->bank_id; ?>';
        var enc_branch_id = '<?php echo $encrypted_id; ?>';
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