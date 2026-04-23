@extends('layouts.admin')

@section('page_heading',trans('messages.edit_user_type'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('settings');
if (!ACL::isAllowed($accessMode, 'E')) {
    die('no access right!');
}
?>
<div class="col-lg-12">


    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.edit_user_type')!!} of {{ $data->type_name }} </b>
        </div>

        <!-- Modal to send notification -->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
                                              {!! Form::open(array('url' => '/settings/send-notificaton/'.Encryption::encodeId($data->id),'method' => 'post', 'class' => 'form-horizontal','role' => 'form')) !!}
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Send Notification</h4>
              </div>
              <div class="modal-body">
                <div class="row">
                        <div class="form-group col-md-12 {{$errors->has('type_name') ? 'has-error' : ''}}">
                            {!! Form::label('message','Message: ',['class'=>'col-md-3']) !!}
                            <div class="col-md-6">
                                {!! Form::textarea('message','', ['class'=>'form-control required','cols'=>15,'required'=>'required']) !!}
                                {!! $errors->first('message','<span class="help-block">:message</span>') !!}
                            </div>
                            <div class="clearfix"></div><br/>
                            {!! Form::label('priority','Priority: ',['class'=>'col-md-3']) !!}
                            <div class="col-md-6">
                                {!! Form::select('priority',['0','1','2','4','5','6','7','8','9','10'],0, ['class'=>'form-control required','cols'=>15,'required'=>'required']) !!}
                                {!! $errors->first('priority','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Send</button>
              </div>
              {!! Form::close() !!}
            </div>
          </div>
        </div>


        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/settings/update-user-type/'.Encryption::encodeId($data->id),'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'userTypeForm',
            'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}

            <div class="form-group col-md-12 {{$errors->has('type_name') ? 'has-error' : ''}}">
                {!! Form::label('type_name','Type Name: ',['class'=>'col-md-3']) !!}
                <div class="col-md-6">
                    {!! Form::text('type_name', $data->type_name, ['class'=>'form-control', 'data-rule-maxlength'=>'40']) !!}
                    {!! $errors->first('type_name','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('security_profile') ? 'has-error' : ''}}">
                {!! Form::label('security_profile','Security Profile: ',['class'=>'col-md-3  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::select('security_profile', $security_profiles, $data->security_profile_id, ['class' => 'form-control']) !!}
                    {!! $errors->first('security_profile','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('auth_token_type') ? 'has-error' : ''}}">
                {!! Form::label('auth_token_type','Auth Token Type: ',['class'=>'col-md-3  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::select('auth_token_type', ['optional'=>'optional','mandatory'=>'mandatory'], $data->auth_token_type, ['class' => 'form-control']) !!}
                    {!! $errors->first('auth_token_type','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('db_access_data') ? 'has-error' : ''}}">
                {!! Form::label('db_access_data','DB Access Data: ',['class'=>'col-md-3']) !!}
                <div class="col-md-6">
                    {!! Form::input('password', 'db_access_data', Encryption::decode($data->db_access_data), ['class'=>'form-control',
                    'data-rule-maxlength'=>'120']) !!}
                    {!! $errors->first('db_access_data','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('user_manual_name') ? 'has-error' : ''}}">
                {!! Form::label('user_manual_name','User Manual Name: ',['class'=>'col-md-3']) !!}
                <div class="col-md-6">
                    {!! Form::text('user_manual_name', $data->user_manual_name, ['class'=>'form-control bnEng', 'data-rule-maxlength'=>'40']) !!}
                    {!! $errors->first('user_manual_name','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="form-group col-md-12 {{$errors->has('maxmimum_sign_up') ? 'has-error' : ''}}">
                {!! Form::label('maxmimum_sign_up','Maximum Sign Up: ',['class'=>'col-md-3']) !!}
                <div class="col-md-6">
                    {!! Form::text('maxmimum_sign_up', $data->max_sign_up, ['class'=>'form-control bnEng', 'data-rule-maxlength'=>'5']) !!}
                    {!! $errors->first('maxmimum_sign_up','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('status') ? 'has-error' : ''}}">
                {!! Form::label('status','User Status: ',['class'=>'col-md-3']) !!}
                <div class="col-md-6">
                    {!! Form::select('status', ['active'=>'active','inactive'=>'inactive'], $data->status, ['class' => 'form-control']) !!}
                    {!! $errors->first('status','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="col-md-12">
                <div class="col-md-3">
                    <a href="{{ url('/settings/user-type') }}">
                        {!! Form::button('<i class="fa fa-times"></i> <b>Close</b>', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                </div>
                <div class="col-md-6">
                    @if($data->updated_at  &&  $data->updated_at> '0')
                    {!! CommonFunction::showAuditLog($data->updated_at, $data->updated_by) !!}
                    @endif
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#myModal">
                      Send Notification
                    </button>

                </div>
                @if(ACL::getAccsessRight('settings','E'))
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary pull-right">
                        <i class="fa fa-chevron-circle-right"></i> Update</button>
                </div>
                @endif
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
        $("#userTypeForm").validate({
            errorPlacement: function () {
                return false;
            }
        });
    });
</script>
@endsection <!--- footer script--->