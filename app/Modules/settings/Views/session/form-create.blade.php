@extends('layouts.admin')

@section('page_heading',trans('messages.session_form'))

@section('content')
<?php $accessMode=ACL::getAccsessRight('settings');
if(!ACL::isAllowed($accessMode,'A')) die('no access right!');
?>
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.session_form')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => 'settings/store-session','method' => 'post', 'class' => 'form-horizontal', 'id' => 'sessionCreateForm',
            'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
            <div class="box-body">

                <div class="form-group col-md-8 {{$errors->has('caption') ? 'has-error' : ''}}">
                    {!! Form::label('caption','Season Name: ',['class'=>'col-md-4 control-label']) !!}
                    <div class="col-md-6">
                        {!! Form::text('caption',null,['class'=>'form-control bnEng required','placeholder'=>'Enter Season Name', 'data-rule-maxlength'=>'20']) !!}
                        {!! $errors->first('caption','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

            </div><!-- /.box-body -->

            <div class="col-md-12">

                <a href="{{ url('/settings/list-session') }}">
                    {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                </a>
                @if(ACL::getAccsessRight('settings','A'))
                <button type="submit" class="btn btn-primary pull-right next">
                    <i class="fa fa-chevron-circle-right"></i>Save</button>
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
    $(document).ready(function () {
        $("#sessionCreateForm").validate({
            errorPlacement: function () {
                return false;
            }
        });
    });
</script>
@endsection <!--- footer script--->