@extends('layouts.admin')

@section('page_heading',trans('messages.edit_app_information'))

@section('content')
<style>
    .font-ok {font-weight: normal !important;}
</style>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.edit_app_information')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => 'app-information/update-app-information/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'appNoticeForm',

            'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
            <div class="col-md-12">
                <div class="col-md-12">
                    <h4>Edit App Information</h4>
                    <hr/>
                </div>

                <div class="box-body">

            <div class="box-body">
                                <div class="form-group col-md-12 {{$errors->has('caption') ? 'has-error' : ''}}">
                                    {!! Form::label('info_category','Category: ',['class'=>'font-ok col-md-4 font-ok required-star']) !!}
                                    <div class="col-md-6">
                                        {!! Form::select('info_category',$info_categories,$data->IF_INFO_FOR,['class'=>'form-control required input-sm']) !!}
                                        {!! $errors->first('info_category','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="form-group col-md-12 {{$errors->has('caption') ? 'has-error' : ''}}">
                                    {!! Form::label('title_en','Title (English): ',['class'=>'font-ok col-md-4 font-ok']) !!}
                                    <div class="col-md-6">
                                        {!! Form::text('title_en',$data->IF_TITEL_EN,['class'=>'form-control input-sm bnEng','placeholder'=>'Enter Title(English)']) !!}
                                        {!! $errors->first('title_en','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="form-group col-md-12 {{$errors->has('caption') ? 'has-error' : ''}}">
                                    {!! Form::label('title_bn','Title(Bengali): ',['class'=>'font-ok col-md-4 font-ok']) !!}
                                    <div class="col-md-6">
                                        {!! Form::text('title_bn',$data->IF_TITEL_BN,['class'=>'form-control input-sm bnEng','placeholder'=>'Enter Title(Bengali)']) !!}
                                        {!! $errors->first('title_bn','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>

                                <div class="form-group col-md-12 {{$errors->has('details') ? 'has-error' : ''}}">
                                    {!! Form::label('details_en','Details(English): ',['class'=>'col-md-4 font-ok']) !!}
                                    <div class="col-md-6">
                                        <textarea class="form-control wysihtml5-editor-en" name="details_en" cols="10" rows="5" placeholder="Enter Details(English)" id="db_obj_para1" style="margin: 0px -0.296875px 0px 0px; width: 440px; height: 114px;">
                                        {!! trim($data->IF_DETAILS_EN) !!}
                                        </textarea>
                                        {!! $errors->first('details_en','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>

                                <div class="form-group col-md-12 {{$errors->has('details') ? 'has-error' : ''}}">
                                    {!! Form::label('details_bn','Details(Bengali): ',['class'=>'col-md-4 font-ok']) !!}
                                    <div class="col-md-6">
                                        <textarea class="form-control wysihtml5-editor-bn" name="details_bn" cols="10" rows="5" placeholder="Enter Details(Bengali)" id="db_obj_para1" style="margin: 0px -0.296875px 0px 0px; width: 440px; height: 114px;">
                                        {!! trim($data->IF_DETAILS_BN) !!}
                                         </textarea>
                                        {!! $errors->first('details_bn','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <a href="{{ url('app-information/list') }}">
                                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                                    </a>
                                    <button type="submit" class="btn btn-primary pull-right next">
                                    <i class="fa fa-chevron-circle-right"></i> Update</button>
                                </div><!-- /.box-footer -->

                {!! Form::close() !!}<!-- /.form end -->

                <div class="overlay" style="display: none;">
                    <i class="fa fa-refresh fa-spin"></i>
                </div>
            </div><!-- /.box -->
        </div>
    </div>
</div>
@endsection


@section('footer-script')
<script>
    $(document).ready(function () {


        $("#appNoticeForm").validate({
            errorPlacement: function () {
                return false;
            }
        });
    });
</script>

<style>
    input[type=radio] .error,  input[type=checkbox] .error{
        outline: 1px solid red
    }
</style>
@endsection <!--- footer script--->