@extends('layouts.admin')

@section('page_heading',trans('messages.group_form'))

@section('content')

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            {{--{!!trans('messages.group_form')!!}--}}
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => 'group/store-group','method' => 'post', 'class' => 'form-horizontal', 'id' => 'groupCreateForm',
            'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
            <div class="box-body">

                <div class="management_group form-group col-md-8 {{$errors->has('management') ? 'has-error' : ''}}">
                    {!! Form::label('management','Management: ',['class'=>'col-md-4 control-label']) !!}
                    <div class="col-md-6">
                        <select class="form-control management chosen" name="management" id="management">
                                @if(Session::get('management_type')=='Private')
                                    <option value="Private">Private</option>
                                @elseif(Session::get('management_type')=='Government')
                                    <option value="Government">Government</option>
                                @endif;
                        </select>
                        {!! $errors->first('management','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="form-group col-md-8 {{$errors->has('group_name') ? 'has-error' : ''}}">
                    {!! Form::label('group_name','Name of Group: ',['class'=>'col-md-4 control-label']) !!}
                    <div class="col-md-6">
                        {!! Form::text('group_name',null,['class'=>'form-control required','placeholder'=>'Required (In English)', 
                        'data-rule-maxlength'=>'60']) !!}
                        {!! $errors->first('group_name','<span class="help-block">:message</span>') !!}
                    </div>
                </div>
                
                <div class="form-group col-md-8 {{$errors->has('details') ? 'has-error' : ''}}">
                    {!! Form::label('details','Details: ',['class'=>'col-md-4 control-label']) !!}
                    <div class="col-md-6">
                        {!! Form::text('details',null,['class'=>'form-control required textOnlyEng','placeholder'=>'Required (in English)',
                        'data-rule-maxlength'=>'255']) !!}
                        {!! $errors->first('details','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

                <div class="leader_id_group form-group col-md-8 {{$errors->has('leader_id') ? 'has-error' : ''}}">
                    {!! Form::label('leader_id','Leader: ',['class'=>'col-md-4 control-label']) !!}
                    <div class="col-md-6">
                        {!! Form::select('leader_id', $leader, null, ['class' => 'form-control leader_id chosen']) !!}
                        {!! $errors->first('leader_id','<span class="help-block">:message</span>') !!}
                    </div>
                </div>

            </div><!-- /.box-body -->

            <div class="col-md-12">

                <a href="{{ url('/group') }}">
                    {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                </a>
                <button type="submit" class="btn btn-primary pull-right next">
                    <i class="fa fa-chevron-circle-right"></i>Save</button>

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
    $(document).ready(
            function () {


                $("#management").change(function () {
                    $(this).after('<span class="loading_data">Loading...</span>');
                    var is_govt = $(this).val();
                    var self = $(this);
                    $.ajax({
                        type: "GET",
                        url: "<?php echo url(); ?>/group/group-leader-list",
                        data: {
                            is_govt: is_govt
                        },
                        success: function (response) {
                            var option = '<option value="">Select One</option>';
                            if (response.responseCode == 1) {
                                $.each(response.data, function (id, value) {
                                    option += '<option value="' + id + '">' + value + '</option>';
                                });
                            }
                            $("#leader_id").html(option);
                            $(self).next().hide();
                        }
                    });
                });
                $("#management").trigger('change');

                $("#groupCreateForm").validate({
                    errorPlacement: function () {
                        return false;
                    }
                });
            });
</script>
@endsection <!--- footer script--->