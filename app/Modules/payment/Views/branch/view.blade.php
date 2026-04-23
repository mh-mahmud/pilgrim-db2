@extends('layouts.admin')

@section('page_heading',trans('messages.notice'))
<link rel="stylesheet" href="{{ asset("assets/stylesheets/AdminLTE.min.css") }}" />

@section('content')
<style>
    /*        .direct-chat-messages{
                overflow: visible !important;
            }*/
</style>
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.notice_view')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/settings/update-notice/'.$encrypted_id,'method' => 'patch', 'class' => 'form-horizontal smart-form', 'id' => 'notice-info',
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
                    {!! Form::select('thana', $thanas, $data->thana, array('class'=>'form-control required')) !!}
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
                    {!! Form::text('manager_mobile', $data->manager_mobile, ['class'=>'form-control number required', 'data-rule-maxlength'=>'16']) !!}
                    {!! $errors->first('manager_mobile','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            {!! Form::close() !!}<!-- /.form end -->

            <div class="overlay" style="display: none;">
                <i class="fa fa-refresh fa-spin"></i>
            </div>
        </div><!-- /.box -->
    </div>

    @endsection


    @section('footer-script')
    <script>
        $('#notice-info').find('input:not([type=checkbox], [type=radio], [type=hidden], [type=button])').each(function () {
            $(this).replaceWith("<span><b>" + this.value + "</b></span>");
        });
        $('#notice-info').find('textarea').each(function () {
            $(this).replaceWith("<span class=\"span3\"><b>" + this.value + "</b></span>");
        });
        $("#notice-info").find('select').replaceWith(function () {
            return $(this).find('option:selected').text();
        });
    </script>
    @endsection <!--- footer script--->