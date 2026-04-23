@extends('layouts.admin')

@section('content')


<section class="col-md-12">
    <div class="row">

        <!-- Horizontal Form -->
        <div class="panel panel-primary">
            <div class="panel-heading">
                <b style="font-size: large">Edit Group Information : {{$group->group_name}}</b>
            </div><!-- /.panel-heading -->

            <div class="panel-body">
                <div class="col-md-10">
                    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
                    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

                    <!-- form start -->
                    {!! Form::open(array('url' => 'group/group-update/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'pilgrim-registration-edit',
                    'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
                    <div class="box-body">

                        <div class="form-group">
                            {!! Form::label('management','Management',['class'=>'col-sm-3 control-label']) !!}
                            <div class="col-sm-2 control-label">
                                 {{$group->is_govt}}
                            </div>
                        </div>
                        <div class="form-group {{$errors->has('leader_id') ? 'has-error' : ''}}">
                            {!! Form::label('leader_id','Leader ID',['class'=>'col-sm-3 control-label']) !!}
                            <div class="col-sm-7">
                                {!! Form::select('leader_id', $leader, $group->leader_id, ['class' => 'form-control input-sm']) !!}
                                {!! $errors->first('leader_id','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>

                        <div class="form-group {{$errors->has('group_name') ? 'has-error' : ''}}">
                            {!! Form::label('group_name','Name of Group: ',['class'=>'col-md-3 control-label']) !!}
                            <div class="col-md-7">
                                {!! Form::text('group_name',$group->group_name,['class'=>'form-control input-sm required',
                                'data-rule-maxlength'=>'60',  'placeholder'=>'Group Name (In English)']) !!}
                                {!! $errors->first('group_name','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>

                        <div class="form-group {{$errors->has('details') ? 'has-error' : ''}}">
                            {!! Form::label('details','Details: ',['class'=>'col-md-3 control-label']) !!}
                            <div class="col-md-7">
                                {!! Form::text('details',$group->details,['class'=>'form-control input-sm textOnlyEng required','placeholder'=>'Group Details',
                                'data-rule-maxlength'=>'255']) !!}
                                {!! $errors->first('details','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>

                        <div class="box-footer">
                            <div class="col-md-12">
                                <div class="col-md-2">
                                <a href="{{ url('/group/') }}">
                                    {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                                </a>
                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    {!! CommonFunction::showAuditLog($group->updated_at, $group->updated_by) !!}
                                </div>
                                <div class="col-md-2">
                                <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Save</button>
                                </div>
                            </div>
                        </div>

                    </div><!-- /.box -->

                    {!! Form::close() !!}<!-- /.form end -->

                </div>
            </div>
        </div>
</section>
<!--SMALL PILGRIM FORM ENDS -->
@endsection


@section('footer-script')
<script>
    $(document).ready(
            function () {
                $("#pilgrim-registration-edit").validate({
                    errorPlacement: function () {
                        return false;
                    }
                });
            });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('#uploaded_pic')
                        .attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection <!--- footer script--->