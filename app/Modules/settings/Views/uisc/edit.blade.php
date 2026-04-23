@extends('layouts.admin')

@section('page_heading',trans('messages.uisc_edit'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('settings');
if (!ACL::isAllowed($accessMode, 'E'))
    die('no access right!');
?>
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.uisc_edit')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/settings/update-uisc/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'uisc-info',
            'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}

            <div class="form-group col-md-12 {{$errors->has('name') ? 'has-error' : ''}}">
                {!! Form::label('name','Name: ',['class'=>'col-md-2  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('name', $data->name, ['class'=>'form-control textOnly required', 'data-rule-maxlength'=>'100']) !!}
                    {!! $errors->first('name','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('code') ? 'has-error' : ''}}">
                {!! Form::label('code','Code: ',['class'=>'col-md-2  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('code', $data->code, ['class'=>'form-control required', 'data-rule-maxlength'=>'100']) !!}
                    {!! $errors->first('code','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('email') ? 'has-error' : ''}}">
                {!! Form::label('email','Email: ',['class'=>'col-md-2 required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('email', $data->email, ['class'=>'form-control email required', 'data-rule-maxlength'=>'60']) !!}
                    {!! $errors->first('email','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('phone') ? 'has-error' : ''}}">
                {!! Form::label('phone','Mobile: ',['class'=>'col-md-2 required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('phone', $data->phone, ['class'=>'form-control required mobile_number_validation', 'maxlength'=>"20", 'minlength'=>"11"]) !!}
                    <span class="text-danger mobile_number_error"></span>
                    {!! $errors->first('phone','<span class="help-block">:message</span>') !!}
                    <span class="text-danger mobile_number_error"></span>
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('location') ? 'has-error' : ''}}">
                {!! Form::label('location','Location: ',['class'=>'col-md-2  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('location', $data->location, ['class'=>'form-control required', 'data-rule-maxlength'=>'100']) !!}
                    {!! $errors->first('location','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-2">
                    <a href="{{ url('/settings/uisc') }}">
                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                </div>
                <div class="col-md-6 col-md-offset-1">
                    {!! CommonFunction::showAuditLog($data->updated_at, $data->updated_by) !!}
                </div>
                <div class="col-md-2">
                    @if(ACL::getAccsessRight('settings','A'))
                    <button type="submit" class="btn btn-primary pull-right">
                        <i class="fa fa-chevron-circle-right"></i> Save</button>
                    @endif
                </div>
            </div>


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
        $("#uisc-info").validate({
            errorPlacement: function () {
                return false;
            }
        });
    });
</script>
@endsection <!--- footer script--->