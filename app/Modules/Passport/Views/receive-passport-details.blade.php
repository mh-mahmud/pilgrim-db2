@extends('layouts.admin')

@section('page_heading',trans('messages.passport_receive'))

@section('content')

    <?php
    $accessMode = ACL::getAccsessRight('passport-management');
    if (!ACL::isAllowed($accessMode, 'V'))
        die('no access right!');
    ?>

    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        {!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal')) !!}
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
                    <div class="col-md-6">
                        <b>{!!trans('messages.passport_receive_details')!!} </b>
                    </div>

                </div>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-12">

                        <div class="row">
                            <div class="col-md-12">
                                <dl class="dl-horizontal">
                                    <dt>Received Reason : </dt>
                                    <dd>{{ $receivePassportDetails->reason_bn }}</dd>
                                    <dt> No. Of Pilgrims : </dt>
                                    <dd>{{$receivePassportDetails->no_of_pilgrim}}</dd>
                                    <dt>Locker No : </dt>
                                    <dd>{{$receivePassportDetails->locker_no}}</dd>

                                    <dt>Comment : </dt>
                                    <dd>{{$receivePassportDetails->comment}}</dd>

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
                                        <th>#SL No</th>
                                        <th>Tracking No</th>
                                        <th>Name</th>
                                        <th>NID/DOB</th>
                                        <th>Passport No</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($pilgrims as $pilgrim)
                                        <tr>
                                            <td>{!! ++$sl !!}</td>
                                            <td>{!! $pilgrim->tracking_no !!}</td>
                                            <td>{!! $pilgrim->full_name_english !!}</td><td>
                                                @if($pilgrim->identity=='NID')
                                                    {{ $pilgrim->national_id }}
                                                @elseif($pilgrim->identity=='DOB')
                                                    {{ $pilgrim->birth_certificate }}
                                                @endif
                                            </td>
                                            <td>{!! $pilgrim->passport_no !!}</td>
                                            <td>
                                                @if($pilgrim->pilgrim_id !=0)
                                                    <a target="_blank" href="{{ url('registration/application/view/'.Encryption::encodeId($pilgrim->pilgrim_id)) }}">
                                                        <button class="btn btn-xs btn-primary" type="button" id="btn_open"><i class="fa fa-folder-open"></i> Open</button>
                                                    </a>
                                                @endif
                                            </td>

                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div><!-- /.table-responsive -->
                    </div>

                    <div class="col-md-12">
                        <div class="col-md-4">
                            <a href="{{ url('passport-management/receive-list') }}">
                                {!! Form::button('<i class="fa fa-times"></i> <b>Close</b>', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                            </a>
                        </div>
                        <div class="col-md-6">
                            <span class="help-block">Passport Returned <i>{!! CommonFunction::updatedOn($receivePassportDetails->updated_at) !!}</i> by <b>{!! CommonFunction::updatedBy($receivePassportDetails->updated_by) !!}</b></span>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    {!! Form::close() !!}
@endsection

@section('footer-script')

    @include('partials.datatable-scripts')

@endsection {{-- footer-script --}}
