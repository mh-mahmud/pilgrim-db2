<div class="panel-footer">
    <div class="content">
        <div class="col-md-2">
            <a class="btn btn-default" id="printBtn" href="{{url($redirect['redirect_uri'].'/'.$redirect['redirect_param'])}}"><i class="fa fa-times"></i> Close</a>
        </div>

        <div class="col-md-4">
            {!! CommonFunction::showAuditLog($pilgrim->hmis_updated_at, $pilgrim->hmis_updated_by) !!}
        </div>
        <div class="com-md-9 text-right">
            @if($pilgrim->will_not_perform == 0 && $pilgrim->is_replaced==0)
                <a class="btn btn-danger will_not_perform" data-toggle="modal" data-target="#will_not_perform_modal">
                    <i class="fa fa-times"></i> Will not perform Hajj
                </a>
            @endif
            @if($pilgrim->will_not_perform == 1 && $pilgrim->reason != 'Others' && ($pilgrim->replace_request_id == 0 && $pilgrim->is_replaced == 0))
                <a class="btn btn-success replacement" href="{{url('replacement/create/'.Encryption::encodeId($pilgrim->id))}}">
                    <i class="fa fa-random"></i> Apply for Replacement
                </a>
            @endif

            {{--Passport request button start--}}
            @if((!$getRequestStatus) || in_array($getRequestStatus->request_status, [2,3]))
                @if(ACL::getAccsessRight('pilgrim','E') && $pilgrim->serial_no != 0)
                    <a href="javascript:void(0)" data-pilgrim-id="{{Encryption::encodeId($pilgrim->id)}}" id="updatePassport" class="btn btn-primary">
                        <i class="fa fa-refresh"></i> Passport change request
                    </a>
                @endif
            @else
                @if($getRequestStatus->request_status == 1)
                    <a href="{{url('pilgrim/cancel-update-request/'.Encryption::encodeId($getRequestStatus->id))}}" style="margin-left:10px;" onClick="return confirm('Are you sure?');" class="btn btn-danger"><i class="fa fa-times"></i> Cancel update request</a>
                @endif
            @endif
            {{--passport request button end--}}


            @if(ACL::getAccsessRight('pilgrim','E'))
                <a href="{{ url('pilgrim/edit/'.Encryption::encodeId($pilgrim->id)) }}" class="btn btn-primary">
                    <i class="fa fa-edit"></i> Edit
                </a>
            @endif
        </div>
    </div>
    <div class="clearfix">&nbsp;</div>
</div>