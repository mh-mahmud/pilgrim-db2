@extends('layouts.admin')

@section('page_heading',trans('messages.settings'))

@section('content')

    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        <div class="panel panel-primary">
            <div class="panel-heading">
                <b> {!!trans('messages.pre-registration-settings')!!} </b>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                {!! Form::open(array('url' => 'settings/save-pre-registration-settings','method' => 'post', 'class' => 'form-horizontal', 'id' => 'packagesCreateForm',
                'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
                <div class="col-md-12">
                    <div class="col-md-10">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <b> Government </b>
                            </div>
                        </div>
                        <div class="box-body">

                            <div class="form-group col-md-8 {{$errors->has('government_pilgrim_entry') ? 'has-error' : ''}}">
                                {!! Form::label('pirgrimEntry','Pilgrim Entry: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    <label class="radio-inline">
                                        <input type="radio" name="government_pilgrim_entry" id="government_pilgrim_entry1" value="1" {{$GOVT_DATA_ENTRY_MODE->value=='1' ? 'checked="checked"' : ''}}>Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="government_pilgrim_entry" id="government_pilgrim_entry2" value="0" {{$GOVT_DATA_ENTRY_MODE->value=='0' ? 'checked="checked"' : ''}}>No
                                    </label>
                                    {!! $errors->first('government_pilgrim_entry','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-md-8 {{$errors->has('government_pilgrim_quata') ? 'has-error' : ''}}">
                                {!! Form::label('pirgrim-quata','Pilgrim Quota: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::number('government_pilgrim_quata',$PRE_REG_GOVT_PERIOD->value3,['class'=>'form-control required','placeholder'=>'Government pilgrim Quota',
                                    'data-rule-maxlength'=>'7']) !!}
                                    {!! $errors->first('government_pilgrim_quata','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>


                            <div class="form-group col-md-8 {{$errors->has('government_pilgrim_period_from') ? 'has-error' : ''}}">
                                {!! Form::label('govt-entry-period','Entry Period: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    <div class="col-md-12">
                                        <div class="col-md-2">
                                            {!! Form::label('from','From ',['class'=>'control-label']) !!}
                                        </div>
                                        <div class="col-md-10">
                                            {!! Form::text('government_pilgrim_period_from',$PRE_REG_GOVT_PERIOD->value,['class'=>'form-control required bnEng']) !!}
                                        </div>
                                    </div>
                                    {!! $errors->first('government_pilgrim_period_from','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                            <div class="form-group col-md-8 {{$errors->has('government_pilgrim_period_to') ? 'has-error' : ''}}">
                                {!! Form::label('','',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    <div class="col-md-12">
                                        <div class="col-md-2">
                                            {!! Form::label('to','To ',['class'=>'control-label']) !!}
                                        </div>
                                        <div class="col-md-10">
                                            {!! Form::text('government_pilgrim_period_to',$PRE_REG_GOVT_PERIOD->value2,['class'=>'form-control required bnEng']) !!}
                                        </div>
                                    </div>
                                    {!! $errors->first('government_pilgrim_period_to','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                        </div><!-- /.box-body -->
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="col-md-10">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <b> Private </b>
                            </div>
                        </div>
                        <div class="box-body">

                            <div class="form-group col-md-8 {{$errors->has('private_pilgrim_entry') ? 'has-error' : ''}}">
                                {!! Form::label('pirgrimEntry','Pilgrim Entry: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    <label class="radio-inline">
                                        <input type="radio" name="private_pilgrim_entry" id="pvt-pilgrim-entry1" value="1" {{$PRIVATE_DATA_ENTRY_MODE->value=='1' ? 'checked="checked"' : ''}}>Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="private_pilgrim_entry" id="pvt-pilgrim-entry2" value="0" {{$PRIVATE_DATA_ENTRY_MODE->value=='0' ? 'checked="checked"' : ''}}>No
                                    </label>
                                    {!! $errors->first('private_pilgrim_entry','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>


                              <div class="form-group col-md-8 {{$errors->has('private_pilgrim_entry') ? 'has-error' : ''}}">
                                                            {!! Form::label('pirgrimEntry','Bank Receive: ',['class'=>'col-md-5 control-label']) !!}
                                                            <div class="col-md-7">
                                                                <label class="radio-inline">
                                                                    <input type="radio" name="private_bank_receive"  value="1" {{$PRIVATE_DATA_ENTRY_MODE->value2=='1' ? 'checked="checked"' : ''}}>Yes
                                                                </label>
                                                                <label class="radio-inline">
                                                                    <input type="radio" name="private_bank_receive" value="0" {{$PRIVATE_DATA_ENTRY_MODE->value2=='0' ? 'checked="checked"' : ''}}>No
                                                                </label>
                                                                {!! $errors->first('private_pilgrim_entry','<span class="help-block">:message</span>') !!}
                                                            </div>
                   </div>


                  <div class="form-group col-md-8 {{$errors->has('private_pilgrim_entry') ? 'has-error' : ''}}">
                                                                               {!! Form::label('pirgrimEntry','Bank Approve: ',['class'=>'col-md-5 control-label']) !!}
                                                                               <div class="col-md-7">
                                                                                   <label class="radio-inline">
                                                                                       <input type="radio" name="private_bank_approve" value="1" {{$PRIVATE_DATA_ENTRY_MODE->value3=='1' ? 'checked="checked"' : ''}}>Yes
                                                                                   </label>
                                                                                   <label class="radio-inline">
                                                                                       <input type="radio" name="private_bank_approve"  value="0" {{$PRIVATE_DATA_ENTRY_MODE->value3=='0' ? 'checked="checked"' : ''}}>No
                                                                                   </label>
                                                                                   {!! $errors->first('private_pilgrim_entry','<span class="help-block">:message</span>') !!}
                                                                               </div>
                  </div>


                            <div class="form-group col-md-8 {{$errors->has('private_pilgrim_quata') ? 'has-error' : ''}}">
                                {!! Form::label('pirgrim-quata','Pilgrim Quota: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::number('private_pilgrim_quata',$PRE_REG_PRIVATE_PERIOD->value3,['class'=>'form-control required','placeholder'=>'Private pilgrim Quota',
                                    'data-rule-maxlength'=>'6']) !!}
                                    {!! $errors->first('private_pilgrim_quata','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-md-8 {{$errors->has('private_pilgrim_period_from') ? 'has-error' : ''}}">
                                {!! Form::label('govt-entry-period','Entry Period: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    <div class="col-md-12">
                                        <div class="col-md-2">
                                            {!! Form::label('from','From ',['class'=>'control-label']) !!}
                                        </div>
                                        <div class="col-md-10">
                                            {!! Form::text('private_pilgrim_period_from',$PRE_REG_PRIVATE_PERIOD->value,['class'=>'form-control required bnEng']) !!}
                                        </div>
                                    </div>
                                    {!! $errors->first('private_pilgrim_period_from','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                            <div class="form-group col-md-8 {{$errors->has('private_pilgrim_period_to') ? 'has-error' : ''}}">
                                {!! Form::label('','',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    <div class="col-md-12">
                                        <div class="col-md-2">
                                            {!! Form::label('to','To ',['class'=>'control-label']) !!}
                                        </div>
                                        <div class="col-md-10">
                                            {!! Form::text('private_pilgrim_period_to',$PRE_REG_PRIVATE_PERIOD->value2,['class'=>'form-control required bnEng']) !!}
                                        </div>
                                    </div>
                                    {!! $errors->first('private_pilgrim_period_to','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-md-8 {{$errors->has('private_pilgrim_quata_per_agency') ? 'has-error' : ''}}">
                                {!! Form::label('pirgrim-quata','Maximum Pilgrim Entry Per Agency: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::number('private_pilgrim_quata_per_agency',$PER_PRIVATE_AGENCY_MAX_ENTRY->value,['class'=>'form-control required','placeholder'=>'Private pilgrim Quota per agency',
                                    'data-rule-maxlength'=>'6']) !!}
                                    {!! $errors->first('private_pilgrim_quata_per_agency','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                        </div><!-- /.box-body -->
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="col-md-10">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <b> General </b>
                            </div>
                        </div>
                        <div class="box-body">

                            <div class="form-group col-md-8 {{$errors->has('maximum_pilgrim_per_user_per_day') ? 'has-error' : ''}}">
                                {!! Form::label('pirgrim-quata','Maximum Pilgrim Entry for User Per Day: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::number('maximum_pilgrim_per_user_per_day',$PER_USER_PER_DAY_MAX_ENTRY->value,['class'=>'form-control required','placeholder'=>'Pilgrim Quota for user per day',
                                    'data-rule-maxlength'=>'7']) !!}
                                    {!! $errors->first('maximum_pilgrim_per_user_per_day','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                        </div><!-- /.box-body -->
                    </div>
                </div>


                <div class="col-md-12">
                    <div class="col-md-10">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <b>Security Profile for {!! $defaultSecurity->caption !!}</b>
                            </div>
                        </div>
                        <div class="box-body">

                            <div class="form-group col-md-8 {{$errors->has('ip') ? 'has-error' : ''}}">
                                {!! Form::label('ip','IP: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('ip',$defaultSecurity->ips,['class'=>'form-control required bnEng','placeholder'=>'0.0.0.0',
                                    'data-rule-maxlength'=>'100']) !!}
                                    {!! $errors->first('ip','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-md-8 {{$errors->has('week_off_days') ? 'has-error' : ''}}">
                                {!! Form::label('week_off_days','Week Off Days: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('week_off_days',$defaultSecurity->week_off_days,['class'=>'form-control required bnEng','placeholder'=>'0.0.0.0',
                                    'data-rule-maxlength'=>'50']) !!}
                                    {!! $errors->first('week_off_days','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-md-8 {{$errors->has('work_hour_start') ? 'has-error' : ''}}">
                                {!! Form::label('work_hour_start','Work Hour Start: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('work_hour_start',$defaultSecurity->work_hour_start,['class'=>'form-control required bnEng','placeholder'=>'09:00:00']) !!}
                                    {!! $errors->first('work_hour_start','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-md-8 {{$errors->has('work_hour_end') ? 'has-error' : ''}}">
                                {!! Form::label('work_hour_end','Work Hour End: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    {!! Form::text('work_hour_end',$defaultSecurity->work_hour_end,['class'=>'form-control required bnEng','placeholder'=>'05:00:00']) !!}
                                    {!! $errors->first('work_hour_end','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="form-group col-md-8 {{$errors->has('security_status') ? 'has-error' : ''}}">
                                {!! Form::label('security_status','Security Status: ',['class'=>'col-md-5 control-label']) !!}
                                <div class="col-md-7">
                                    <label class="radio-inline">
                                        <input type="radio" name="security_status" id="security_status1" value="yes" {{$defaultSecurity->status=='yes' ? 'checked="checked"' : ''}}>Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="security_status" id="security_status2" value="no" {{$defaultSecurity->status=='no' ? 'checked="checked"' : ''}}>No
                                    </label>
                                    {!! $errors->first('security_status','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                        </div><!-- /.box-body -->
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="col-md-8">.
                        </br>
                        <div class="col-md-4">
                            <a href="{{ url('/agency/list-packages') }}">
                                {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                            </a>
                        </div>
                        <div class="col-md-4">
                            <label>{!! Form::checkbox('is_logout',true,['class'=>'form-control']) !!} Logout all user.</label>
                        </div>
                        <div class="col-md-4">

                            <button type="submit" class="btn btn-primary pull-right next">
                                <i class="fa fa-chevron-circle-right"></i> Save
                            </button>
                        </div>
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

    <script>
        $(document).ready(function () {
            $("#packagesCreateForm").validate({
                errorPlacement: function () {
                    return false;
                }
            });
        });
    </script>
    @endsection <!--- footer script--->