@extends('layouts.admin')

@section('page_heading',trans('messages.uisc_form'))

@section('content')
<?php $accessMode=ACL::getAccsessRight('settings');
if(!ACL::isAllowed($accessMode,'A')) die('no access right!');
?>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
           <b> {!!trans('messages.uisc_form')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/settings/store-uisc','method' => 'patch', 'class' => 'form-horizontal', 'id' => 'uisc-info',
            'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}


            <div class="form-group col-md-12 {{$errors->has('name') ? 'has-error' : ''}}">
                {!! Form::label('name','Name: ',['class'=>'col-md-2  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::text('name', '', ['class'=>'form-control textOnly required', 'data-rule-maxlength'=>'100']) !!}
                </div>
            </div>
            
            <div class="form-group col-md-12 {{$errors->has('code') ? 'has-error' : ''}}">
                {!! Form::label('code','Code: ',['class'=>'col-md-2  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::text('code', '', ['class'=>'form-control required', 'data-rule-maxlength'=>'100']) !!}
                </div>
            </div>
            
            <div class="form-group col-md-12 {{$errors->has('email') ? 'has-error' : ''}}">
                {!! Form::label('email','Email: ',['class'=>'col-md-2  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::text('email', '', ['class'=>'form-control email required', 'data-rule-maxlength'=>'60']) !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('phone') ? 'has-error' : ''}}">
                {!! Form::label('phone','Phone: ',['class'=>'col-md-2  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::text('phone', '', ['class'=>'form-control required digits', 'maxlength'=>"11", 'minlength'=>"7"]) !!}
                </div>
            </div>

            
            <div class="form-group col-md-12 {{$errors->has('location') ? 'has-error' : ''}}">
                {!! Form::label('location','Location: ',['class'=>'col-md-2 required-star']) !!}
                <div class="col-md-8">
                    {!! Form::text('location', '', ['class'=>'form-control required', 'data-rule-maxlength'=>'100']) !!}
                </div>
            </div>

            <div class="col-md-12">
                <a href="{{ url('/settings/uisc') }}">
                    {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                </a>
                @if(ACL::getAccsessRight('settings','A'))
                <button type="submit" class="btn btn-primary pull-right">
                    <i class="fa fa-chevron-circle-right"></i> Save</button>
                @endif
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
        $("#uisc-info").validate({
            errorPlacement: function () {
                return false;
            }
        });
    });
</script>
@endsection <!--- footer script--->