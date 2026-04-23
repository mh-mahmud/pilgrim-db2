@extends('layouts.admin')

@section('page_heading',trans('messages.dash_obj'))

@section('content')
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.dash_obj_edit')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/settings/update-dash-obj/'.$_id,'method' => 'patch', 'class' => 'form-horizontal smart-form', 'id' => 'dash-obj-info',
            'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}


            <div class="form-group col-md-8 {{$errors->has('db_obj_title') ? 'has-error' : ''}}">
                {!! Form::label('db_obj_title','Dashboard Object Title: ',['class'=>'col-md-5  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('db_obj_title', $data->db_obj_title,['class'=>'form-control required', 'data-rule-maxlength'=>'60']) !!}
                    {!! $errors->first('db_obj_title','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-8 {{$errors->has('db_obj_caption') ? 'has-error' : ''}}">
                {!! Form::label('db_obj_caption','Dashboard Object Caption: ',['class'=>'col-md-5  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('db_obj_caption', $data->db_obj_caption, ['class'=>'form-control required', 'data-rule-maxlength'=>'60']) !!}
                    {!! $errors->first('db_obj_caption','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <?php
            $db_obj_type_arr = array(
                '' => 'Select One',
                'LIST' => 'LIST',
                'DETAILS' => 'DETAILS',
                'widget' => 'widget',
            );
            ?>
            <div class="form-group col-md-8 {{$errors->has('db_obj_type') ? 'has-error' : ''}}">
                {!! Form::label('db_obj_type','Dashboard Object Type: ',['class'=>'col-md-5  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::select('db_obj_type', $db_obj_type_arr, $data->db_obj_type, array('class'=>'form-control required')) !!}
                    {!! $errors->first('db_obj_type','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-8 {{$errors->has('db_obj_para1') ? 'has-error' : ''}}">
                {!! Form::label('db_obj_para1','Dashboard Object Parameter: ',['class'=>'col-md-5  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::textarea('db_obj_para1', $data->db_obj_para1, ['class'=>'form-control bnEng required', 'size' => "10x10"]) !!}
                    {!! $errors->first('db_obj_para1','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-8 {{$errors->has('db_user_type') ? 'has-error' : ''}}">
                {!! Form::label('db_user_type','Dashboard User Type: ',['class'=>'col-md-5  required-star']) !!}
                <div class="col-md-7">
                    {!! Form::text('db_user_type', $data->db_user_type, ['class'=>'form-control bnEng required', 'data-rule-maxlength'=>'40']) !!}
                    {!! $errors->first('db_user_type','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-2">
                    <a href="{{ url('/settings/dash-obj') }}">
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

@include('partials.datatable-scripts')

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

<script>
    $(function () {
        $("#dash-obj-info").validate({
            errorPlacement: function () {
                return false;
            }
        });
        $('.datepicker').datetimepicker({
            format: 'LT'
        });
    });
</script>
@endsection
