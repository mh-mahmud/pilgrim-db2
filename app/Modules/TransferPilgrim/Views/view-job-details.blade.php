@extends('layouts.admin')

@section('page_heading',trans('messages.transfer_voucher'))

@section('content')

    <?php
    $accessMode = ACL::getAccsessRight('transfer');
    if (!(ACL::isAllowed($accessMode, 'V') || ACL::isAllowed($accessMode, 'TM')))
        die('No access right!');
    $transferMode=CommonFunction::checkTransferModePeriod();
    ?>

    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        @if($transferMode)
          {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        @endif
        <div class="modal-header">
            <!-- Modal -->
            <div class="modal fade" id="ProjectModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="frmAddProject"></div>
                </div>
            </div>
            <div class="modal fade" id="ProjectModalEdit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="frmAddProjectEdit"></div>
                </div>
            </div>
        </div>
        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-md-4">
                        <b>Job  Name :</b>
                        {{ $jobInfo->job_name }}
                    </div>
                    <div class="col-md-4">
                        <b>Job  No :</b>
                        {{ $jobInfo->tracking_no }}
                    </div>
                    <div class="col-md-4 text-right">
                        @if(count($pilgrims) !==0 && $transferMode)
                            @if($jobInfo->agency_id_from == Auth::user()->user_sub_type)
                                @if($jobInfo->status_id == 0)
                                    @if($jobInfo->is_locked == 1)
                                        <div class="generate_div">
                                            {!! Html::image("assets/images/lock-icon2.png", "Locked",['title'=>'locked']) !!}
                                            <a class="btn btn-info" href="{{url('transfer/job/unlock/'.Encryption::encodeId($jobInfo->id))}}">
                                                Click to unlock this job.
                                            </a>
                                        </div>
                                    @else
                                        <div class="generate_div">
                                            {!! Html::image("assets/images/lock-icon2.png", "Locked",['title'=>'locked','height'=>'32','width'=>'32',]) !!}
                                            <a class="btn btn-info" href="{{url('transfer/job/lock/'.Encryption::encodeId($jobInfo->id))}}">
                                                Click to lock this job.
                                            </a>
                                        </div>
                                    @endif
                                @endif
                            @endif
                        @endif
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-12">

                        <div class="row">
                            <div class="col-md-4">
                                <dl class="dl-horizontal">
                                    <dt>Job Name: </dt>
                                    <dd> {{ $jobInfo->job_name }}</dd>
                                    <dt>Tracking No: </dt>
                                    <dd> {{ $jobInfo->tracking_no }}</dd>
                                    <dt>Job Status : </dt>
                                    <dd>{{$jobInfo->status_name}}</dd>
                                    <dt>No of Pilgrims : </dt>
                                    <dd>{{$jobInfo->NoOfPilgrim}}</dd>
                                    <div class="text-info">
                                        <dt>Registered Pilgrims : </dt>
                                        <dd>{{$jobInfo->no_reg_pilgrims}}</dd>
                                    </div>
                                    <div class="text-warning">
                                        <dt>Pre-Registered Pilgrims : </dt>
                                        <dd>{{$jobInfo->no_pre_reg_pilgrims}}</dd>
                                    </div>

                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="dl-horizontal">
                                    <dt>Sender Agency Name : </dt>
                                    <dd>{{$jobInfo->agency_name_from}}</dd>
                                    <dt>Sender Agency HL No : </dt>
                                    <dd>{{$jobInfo->license_no_from}}</dd>
                                    <dt>Recevier Agency Name : </dt>
                                    <dd>{{$jobInfo->agency_name_to}}</dd>
                                    <dt>Recevier Agency HL No : </dt>
                                    <dd>{{$jobInfo->license_no_to}}</dd>

                                </dl>
                            </div>
                            <div class="col-md-2">
                                <dl class="dl-horizontal">
                                    {{--  @if($jobInfo->payment_status==0) --}}
                                    {{-- @if(!($pdf_info AND $pdf_info->pin>0)) --}}
                                    @if($jobInfo->is_locked == 0 && $transferMode && $jobInfo->agency_id_from == Auth::user()->user_sub_type)
                                        @if($jobInfo->status_id == 0)
                                            <div class="editable">
                                                @if(ACL::getAccsessRight('transfer','E'))
                                                    <a class="btn btn-sm btn-default addProjectModalEdit" data-toggle="modal" data-target="#ProjectModalEdit"
                                                       href="{!! url('transfer/edit-job/'.$id) !!}" onclick="openModalEdit('.addProjectModalEdit', 'frmAddProjectEdit')">
                                                        <i class="fa fa-edit"></i><b> Edit Job</b></a>
                                                @endif {{-- checked ACL permission --}}
                                            </div>
                                        @endif
                                    @endif
                                    {{-- @endif --}}
                                    {{-- @endif --}}
                                </dl>
                            </div>

                        </div>
                        <div class="table-responsive">
                            <?php $sl = 0; ?>
                            @if(count($pilgrims)==0)
                                <div class="text-center text-danger"> <h4>No pilgrim found.</h4></div>
                            @else
                                <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">


                                    <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Tracking No</th>
                                        <th>Name</th>
                                        <th>NID/DOB</th>
                                        <th>Status</th>
                                        @if($jobInfo->job_status == 0)
                                            <th>Action</th>
                                        @endif
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($pilgrims as $pilgrim)
                                        <tr class="{!! ($pilgrim->reg_payment_status == 12 )? 'text-danger':'' !!}">
                                            <td>{!! ++$sl; !!}</td>
                                            <td>{!! $pilgrim->tracking_no !!}</td>
                                            <td>{!! $pilgrim->full_name_english !!}</td>
                                            <td>
                                                @if($pilgrim->identity=='NID')
                                                    {{ $pilgrim->national_id }}
                                                @elseif($pilgrim->identity=='DOB')
                                                    {{ $pilgrim->birth_certificate }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($pilgrim->reg_payment_status=='12')
                                                    Registered ( {{$pilgrim->reg_tracking_number}} )
                                                @else
                                                    Pre-registered
                                                @endif
                                            </td>
                                            @if($jobInfo->is_locked == 0 && $jobInfo->agency_id_from == Auth::user()->user_sub_type)
                                                @if($jobInfo->status_id == 0)
                                                    <td>
                                                        <div class="editable">
                                                            @if(ACL::getAccsessRight('transfer','E') && $transferMode)
                                                                <button class="btn btn-sm btn-danger remove_pilgrim" type="button" id="{!! Encryption::encodeId($pilgrim->pilgrim_id) !!}">
                                                                    <i class="fa fa-close"></i></button>
                                                            @endif {{-- checked ACL --}}
                                                        </div>
                                                    </td>
                                                @else
                                                    <td></td>
                                                @endif
                                            @else
                                                <td></td>
                                            @endif
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div><!-- /.table-responsive -->
                    </div>
                </div>
            </div>
            <div class="panel-footer">  <span class='msg'>
                <cite><b>Created By</b></cite>
                    {{$jobInfo->createdUser}} at {{$jobInfo->created_at}}
                    @if($jobInfo->senderUser)
                        <cite><b>Sent By</b></cite>
                        {{$jobInfo->senderUser}} at {{$jobInfo->sent_at}}
                    @endif
                    @if($jobInfo->acceptDeclineUser)
                        @if($jobInfo->status_id==2 || $jobInfo->approveRejectUser)
                            <cite><b>Accepted By</b> </cite>
                        @else
                            <cite><b>Declined By</b> </cite>
                        @endif
                        {{$jobInfo->acceptDeclineUser}} at {{$jobInfo->accept_decline_at}}
                    @endif
                    @if($jobInfo->approveRejectUser)
                        @if($jobInfo->status_id==3)
                            <cite><b>Approved By</b></cite>
                        @else
                            <cite><b>Rejected By</b></cite>
                        @endif
                        {{$jobInfo->approveRejectUser}} at {{$jobInfo->approve_reject_at}}
                    @endif
            </span>
            </div>

            @if($jobInfo->status_id == 1)
                <div class="panel panel-success">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            Waiting for Transfer Accept
                        </h4>
                    </div>
                </div>
            @elseif($jobInfo->status_id == 2)
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            Waiting for Transfer approve
                        </h4>
                    </div>
                </div>
            @endif

        </div>

        <div class="modal-footer">
            <div class="col-md-12">
                <div class="col-md-1">
                    <a href="@if(Auth::user()->user_type == '3x305'){{ url('transfer/approve-reject') }}@else{{ url('transfer') }}@endif" id="closeBtn" class="btn btn-default"><i class="fa fa-times"></i> Close</a>
                </div>
                <div class="col-md-4">
                <span class="loading" style="display: none;">
                    {!! Html::image("assets/images/ajax-loader.gif", "loading") !!}
                    Loading...
                </span>

                </div>
                <div class="col-md-7">
                    @if($jobInfo->agency_id_from == Auth::user()->user_sub_type && $transferMode)
                        @if($jobInfo->status_id == 0)
                            @if($jobInfo->is_locked == 0)
                                <div>
                                    <div class="editable">
                                        @if(ACL::getAccsessRight('transfer','A'))


                                            <a class="btn btn-info addProjectModal" data-toggle="modal"  data-target="#ProjectModal" href="{!! url('transfer/add-pilgrim-to-job').'/'.Request::segment(3).'/'.Encryption::encodeId(1) !!}"
                                               onclick="openMdoal('.addProjectModal', '#frmAddProject')">
                                                <i class="fa fa-pencil"></i> Add Pre-Registered Pilgrim
                                            </a>


                                            <a class="btn btn-primary addProjectModal" data-toggle="modal"  data-target="#ProjectModal" href="{!! url('transfer/add-pilgrim-to-job').'/'.Request::segment(3).'/'.Encryption::encodeId(2) !!}"
                                               onclick="openMdoal('.addProjectModal', '#frmAddProject')">
                                                <i class="fa fa-pencil"></i> Add Registered Pilgrim
                                            </a>
                                        @endif {{-- checked ACL --}}
                                    </div>
                                </div>
                            @else
                                <div>
                                    <div class="editable">
                                        @if(ACL::getAccsessRight('transfer','TS'))
                                            <a class="btn btn-primary" onclick="return confirm('Are you sure to submit ?')" href="{{url('transfer/send-job/'.Encryption::encodeId($jobInfo->id))}}">
                                                <i class="fa fa-send"></i> Submit
                                            </a>
                                        @endif {{-- checked ACL --}}
                                    </div>
                                </div>
                            @endif
                        @elseif($jobInfo->status_id == 1)
                            <div>
                                <div class="editable">
                                    @if(ACL::getAccsessRight('transfer','TS'))
                                        <a class="btn btn-primary" onclick="return confirm('Are you sure to cancel ?')" href="{{url('transfer/cancel-job/'.Encryption::encodeId($jobInfo->id))}}">
                                            <i class="fa fa-power-off"></i> Cancel
                                        </a>
                                    @endif {{-- checked ACL --}}
                                </div>
                            </div>
                        @endif
                    @endif

                    @if($jobInfo->status_id == 1  && $jobInfo->agency_id_to == Auth::user()->user_sub_type && $jobInfo->is_locked == 1)
                        {!! Form::open(array('url' => 'transfer/accept-decline-job/'.Encryption::encodeId($jobInfo->id),'method' => 'patch', 'class' => 'form-horizontal')) !!}
                        <div>
                            @if(ACL::getAccsessRight('transfer','TA'))
                                <button type="submit" class="btn btn-success" name="acc-dec-btn" value="{{Encryption::encodeId(1)}}">
                                    <i class="fa fa-save"></i> Accept
                                </button>
                                <button type="submit" class="btn btn-warning" name="acc-dec-btn" value="{{Encryption::encodeId(0)}}">
                                    <i class="fa fa-remove"></i> Decline
                                </button>
                            @endif {{-- checked ACL --}}
                        </div>
                        {!! Form::close() !!}
                    @endif

                    @if($jobInfo->status_id == 2  && Auth::user()->user_type == '3x305' && $jobInfo->is_locked == 1)
                        {!! Form::open(array('url' => 'transfer/approved-reject-job/'.Encryption::encodeId($jobInfo->id),'method' => 'patch', 'class' => 'form-horizontal')) !!}
                        <div>
                            @if(ACL::getAccsessRight('transfer','TAM'))
                                <button type="submit" class="btn btn-success" name="app-rej-btn" value="{{Encryption::encodeId(1)}}">
                                    <i class="fa fa-save"></i> Approve
                                </button>
                                <button type="submit" class="btn btn-warning" name="app-rej-btn" value="{{Encryption::encodeId(0)}}">
                                    <i class="fa fa-remove"></i> Reject
                                </button>
                            @endif {{-- checked ACL --}}
                        </div>
                        {!! Form::close() !!}
                    @endif
                </div>
            </div>
        </div>
        @endsection

        @section('footer-script')

            @include('partials.datatable-scripts')

            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>

            <script>
                function openMdoal(link, div) {
                    $(link).on('click', function (e) {
                        e.preventDefault();
                        $('#' + div).html('<div style="text-align:center;"><br/><br/><h3 class="text-primary">Loading Form...</h3></div>');
                        $('#' + div).load(
                                $(this).attr('href'),
                                function (response, status, xhr) {
                                    if (status === 'error') {
                                        //console.log('got here');
                                        $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                                    }
                                    return this;
                                }
                        );
                    });
                }

                $(document).ready(function () {
                    $(".remove_pilgrim").on('click', function () {
                        var con = confirm("Are you sure to remove it?");
                        if (!con) {
                            return false;
                        }
                        var self = $(this);
                        var _token = $('input[name="_token"]').val();
                        var pilgrim_id = $(this).attr('id');
                        $.ajax({
                            url: base_url + '/transfer/ajax/remove-pilgrim-from-job',
                            type: 'post',
                            data: {
                                _token: _token,
                                pilgrim_id: pilgrim_id,
                                job_id: '{{ Request::segment(3) }}'
                            },
                            dataType: 'json',
                            success: function (response) {
                                // success
                                if (response.responseCode == 1) {
                                    self.parent().parent().hide();
                                    window.location.reload();
                                } else {
                                }
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                console.log(errorThrown);
                            },
                            beforeSend: function (xhr) {
                                console.log('before send');
                            },
                            complete: function () {
                                //completed
                            }
                        });
                    });

                });

                function openModalEdit(link, div) {
                    $(link).on('click', function (e) {
                        e.preventDefault();
                        $('#' + div).html('<div style="text-align:center;"><br/><br/><h3 class="text-primary">Loading Form...</h3></div>');
                        $('#' + div).load(
                                $(this).attr('href'),
                                function (response, status, xhr) {
                                    if (status === 'error') {
                                        //console.log('got here');
                                        $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                                    }
                                    return this;
                                }
                        );
                    });
                }





                $('#ProjectModal').on('hidden.bs.modal', function () {
                    location.reload();
                })


            </script>
            @endsection <!--- footer-script--->