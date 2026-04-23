@extends('layouts.admin')

@section('page_heading',trans('messages.muallem_form'))

@section('content')

<?php
$accessMode = ACL::getAccsessRight('muallem');
if (!ACL::isAllowed($accessMode, 'A'))
    die('no access right!');
?>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.muallem')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => 'registration/muallem/store-muallem','method' => 'post', 'class' => 'form-horizontal', 'id' => 'muallemForm',
            'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
            <div class="col-md-12">
                <div class="box-body">
                    <div class="form-group col-md-12 {{$errors->has('mua_name') ? 'has-error' : ''}}">
                        {!! Form::label('mua_name','মুয়াল্লেমের নাম: ',['class'=>'col-md-4 required-star font-ok']) !!}
                        <div class="col-md-6">
                            {!! Form::text('mua_name',null, ['class'=>'form-control required input-sm','placeholder'=>'Enter name of the Muallem',
                            'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('mua_name','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mua_no') ? 'has-error' : ''}}">
                        {!! Form::label('mua_no','মুয়াল্লেমের নাম্বার: ',['class'=>'col-md-4 required-star font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('mua_no',null,['class'=>'form-control number required input-sm','placeholder'=>'Muallem No.',
                            'data-rule-maxlength'=>'11']) !!}
                            {!! $errors->first('mua_no','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mua_phone') ? 'has-error' : ''}}">
                        {!! Form::label('mua_phone','ফোন নম্বর (সৌদি আরব): ',['class'=>'col-md-4 required-star font-ok']) !!}
                        <div class="col-md-3">
                            {!! Form::text('mua_phone', null,['class'=>'form-control bnEng required input-sm',
                            'placeholder'=>'Muallem mobile in Saudi Arab.',
                            'data-rule-maxlength'=>'40']) !!}
                            {!! $errors->first('mua_phone','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <a href="{{ url('/registration/muallem') }}">
                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                    @if(ACL::getAccsessRight('muallem','A'))
                    <button type="submit" class="btn btn-primary pull-right next">
                        <i class="fa fa-chevron-circle-right"></i>Save</button>
                    @endif {{-- checking ACL --}}
                </div>

            </div>
            {!! Form::close() !!}<!-- /.form end -->
        </div>
    </div>
</div>
@endsection


@section('footer-script')
<script>
    $(document).ready(function () {
        $("#muallemForm").validate({
            errorPlacement: function () {
                return false;
            }
        });
    });
</script>
@endsection <!--- footer script--->