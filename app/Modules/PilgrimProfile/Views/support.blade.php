<div class="panel panel-primary">
    <div class="panel-heading">
        Support for IT help-desk
    </div>
    <div class="panel-body">
        <div class="well">
            <span><a href="" id="sms_sending" class="btn btn-xs btn-info sms_sending_btn" data-toggle="modal" data-target="#sms_sending_modal"><i class="fa fa-plus"></i>  Send SMS</a></span>
        </div>

        @if(ACL::getAccsessRight('pilgrim','SP'))

        <div class="well">
            <span><a href="" id="pilgrim_missing" class="btn btn-xs btn-info luggage_missing_form_btn" data-toggle="modal" data-target="#pilgrim_missing_modal"><i class="fa fa-plus"></i>  Pilgrim Missing</a></span>
            <br/>
            <br/>
            @if($pilgrimMissing)
                <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <tr>
                        <th>Date</th>
                        <th>Remarks</th>
                        <th class="text-center">Action</th>
                    </tr>
                    <tbody>
                    @foreach($pilgrimMissing as $lg)
                        <tr>
                            <td>{{date('d-M-Y',strtotime($lg->missing_date))}}</td>
                            <td>{{$lg->remarks}}</td>
                            <td class="text-center">
                                @if($lg->status == 1)
                                <a href="javascript:void(0);"  id="{{Encryption::encodeId($lg->id)}}" class="btn btn-xs btn-info pilgrim_found_form_btn">
                                    Found
                                </a>
                                @else
                                    Found @ {{date('d-M-Y',strtotime($lg->updated_at))}}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        <div class="well">
            <span><a href="" id="luggage_missing" class="btn btn-xs btn-primary luggage_missing_form_btn" data-toggle="modal" data-target="#luggage_missing_modal"><i class="fa fa-plus"></i> Luggage Missing</a></span>
            <br/>
            <br/>
            @if($luggage)
                <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <tr>
                        <th>Date</th>
                        <th>Remarks</th>
                        <th class="text-center">Action</th>
                    </tr>
                    <tbody>
                    @foreach($luggage as $lg)
                        <tr>
                            <td>{{date('d-M-Y',strtotime($lg->missing_date))}}</td>
                            <td>{{$lg->remarks}}</td>
                            <td class="text-center">
                                @if($lg->status == 1)
                                    <a href="javascript:void(0);"  id="{{Encryption::encodeId($lg->id)}}" class="btn btn-xs btn-info luggage_found_form_btn">
                                        Delivered
                                    </a>
                                @else
                                    Delivered @ {{date('d-M-Y',strtotime($lg->updated_at))}}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        @endif

    </div>

    @if(ACL::getAccsessRight('pilgrim','SP'))
    <div class="panel-footer">

        <div class="row">
        <div class="col-md-5">
            @if($pilgrim->is_death!=0)
            <label>Death Information</label>

            <div class="col-md-10">
                <strong>Date:</strong>
                {!!$pilgrim->death_date!!}
            </div>
            <div class="col-md-10">
                <strong>Location:</strong>
                {!!$pilgrim->death_location!!}
            </div>
            <div class="col-md-10">
                <strong>Reason:</strong>
                {!!$pilgrim->death_reason!!}
            </div>
            <div class="col-md-10">
                <strong>Remarks:</strong>
                {!!$pilgrim->death_remarks!!}
            </div>
            <div class="col-md-10">
                <a href="{{ $pilgrim->death_certificate }}" target="_blank" class="btn btn-default btn-sm">Death Certificate</a>
            </div>
            @endif
        </div>
            <div class="col-md-7">
                @if($pilgrim->is_death==1)
                    <div class="alert alert-danger"><strong>This pilgrim has been died.</strong><br/> Information submitted by {{$pilgrim->deathSubmitUser}} at {{$pilgrim->death_submitted_at}}</div>
                    @if(ACL::getAccsessRight('deathPilgrim','AP') )
                        <a href="{{URL::to('/pilgrim-profile/approved-death-pilgrim/'.Encryption::encodeId($pilgrim->id))}}" class="btn btn-sm btn-success"><i class="fa fa-check"></i> Approve</a>
                        <a href="{{URL::to('/pilgrim-profile/reject-death-pilgrim/'.Encryption::encodeId($pilgrim->id))}}" class="btn btn-sm btn-danger"><i class="fa fa-times"></i> Reject</a>
                    @endif

                @elseif($pilgrim->is_death==2 || $pilgrim->is_death==-2 )
                    <div class="alert alert-danger">
                        <strong>This pilgrim has been died.</strong><br/>
                        @if($pilgrim->death_submitted_by !=0)
                            Information submitted by {{$pilgrim->deathSubmitUser}} at {{$pilgrim->death_submitted_at}}
                        @endif
                        <br/>
                        @if($pilgrim->death_approved_reject_by !=0)
                            @if($pilgrim->is_death==2)
                                Approved By
                            @else
                                Rejected By
                            @endif
                            {{$pilgrim->deathApproveRejectUser}} at {{$pilgrim->death_approved_reject_at}}
                        @endif
                        @if($pilgrim->is_death==-2 && ACL::getAccsessRight('deathPilgrim','IDP'))
                            <a class="btn btn-warning death_pilgrim" data-toggle="modal" data-target="#death_pilgrim">
                                <i class="fa fa-user-times"></i> Death Pilgrim
                            </a>
                        @endif
                    </div>
                @elseif(($pilgrim->is_death==0 || $pilgrim->is_death==-2) && ACL::getAccsessRight('deathPilgrim','IDP'))
                    <a class="btn btn-warning death_pilgrim" data-toggle="modal" data-target="#death_pilgrim">
                        <i class="fa fa-user-times"></i> Death Pilgrim
                    </a>
                @endif
            </div>
        </div>


    </div>
    @endif


</div>



<div class="modal fade" id="death_pilgrim" role="dialog">
    <div class="modal-dialog">
        {!! Form::open(array('url' => "pilgrim-profile/save-death-pilgrim/".\App\Libraries\Encryption::encodeId($pilgrim->id),'method' => 'post', 'class' => 'form-horizontal form','files'=>true)) !!}

        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">
                    Death Pilgrim
                </h4>
            </div>
            <div class="modal-body">
                <div class="panel panel-info-">
                    <div class="panel-body">
                        <?php
                        $locations=['Jeddah'=>'Jeddah','Makkah'=>'Makkah','Madina'=>'Madina','Mina'=>'Mina','Arafah'=>'Arafah'];
                        $reasons=['Accident'=>'Accident','Heart Attack'=>'Heart Attack','Normal'=>'Normal','Others'=>'Others'];
                        ?>
                        <div class="form-group">
                            {!! Form::label('death_date','Death Date: ',['class'=>'col-md-4 text-left']) !!}
                            <div class="col-md-6 {{$errors->has('death_date') ? 'has-error': ''}}">
                                {!! Form::text('death_date', null, ['id'=>'death_date', 'class' => 'form-control datepicker input-sm required', 'placeholder' => '2016-06-25']) !!}
                                {!! $errors->first('death_date','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                        <div class="form-group">
                            {!! Form::label('location','Location: ',['class'=>'col-md-4  required-star']) !!}
                            <div class="col-md-6 {{$errors->has('location') ? 'has-error': ''}}">
                                {!! Form::select('location', $locations, '', ['class'=>'form-control required']) !!}
                                {!! $errors->first('location','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                        <div class="form-group">
                            {!! Form::label('reason','Death Reason: ',['class'=>'col-md-4  required-star']) !!}
                            <div class="col-md-6 {{$errors->has('reasons') ? 'has-error': ''}}">
                                {!! Form::select('reasons', $reasons, '', ['class'=>'form-control required']) !!}
                                {!! $errors->first('reasons','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                        <div class="form-group">
                            {!! Form::label('file_upload','Upload File: ',['class'=>'col-md-4  required-star']) !!}
                            <div class="col-md-6 {{$errors->has('file_upload') ? 'has-error': ''}}">
                                {!! Form::file('file_upload', '', '', ['class'=>'form-control required']) !!}
                                {!! $errors->first('file_upload','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                        <div class="form-group">
                            {!! Form::label('remarks','Remarks: ',['class'=>'col-md-4  required-star']) !!}
                            <div class="col-md-6 {{$errors->has('remarks') ? 'has-error': ''}}">
                                <textarea name="remarks" rows="3" cols="30" id="remarks2" class="form-control required"></textarea>
                                {!! $errors->first('remarks','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" value="Done" class="btn btn-primary" id="passPortEdit">Submit Request</button>
            </div>
        </div>
        {!! Form::close() !!}<!-- /.form end -->
    </div>
</div>
