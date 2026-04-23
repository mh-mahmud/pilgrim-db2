@extends('layouts.admin')

@section('page_heading',trans('messages.session_view'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('settings');
if (!ACL::isAllowed($accessMode, 'V'))
    die('no access right!');
?>
<section class="col-md-12">
    <div class="col-md-12">
        <div class="col-md-6">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <b>{!! trans('messages.session_view') !!}</b>
                </div> <!-- /.panel-heading -->

                <div class="panel-body">
                    <div class="col-md-12 ">
                        <label for="name" class="col-md-4">Season Name: </label>
                        <div class="col-md-6"> {!!$hajj_sessions->caption!!}</div>
                    </div>

                    <div class="col-md-12 ">
                        <label for="name" class="col-md-4">Status: </label>
                        <div class="col-md-6"> {!!$hajj_sessions->state!!}</div>
                    </div>

                </div><!-- /.box -->
                <div class="panel-footer">
                    @if(ACL::getAccsessRight('settings','E'))
                    <a href="{{url('settings/edit-session/'.Encryption::encodeId($hajj_sessions->id))}}" class="btn btn-sm btn-default">
                        <i class="glyphicon glyphicon-edit"></i><b> Edit Season</b></a>
                    @endif
                </div>
            </div>

        </div>
        <div class="col-md-6">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <b>Management-wise Assigned Pilgrims</b>
                </div>
                <div class="panel-body">
                    <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="55%">
                        <thead>
                            <tr>
                                <th>Management</th>
                                <th>Pilgrims</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($agency_type_quota as $quota)
                            <tr>
                                <td>{{$quota->is_govt}}</td>
                                <td>{{$quota->total_quota}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    {{-- Demographical List --}}
    @include('settings::demo_group.list', ['sessionId' => $decoded_id, 'encodedSessionId' => $id])
    <h1></h1>

</div>
</section>

@endsection

@section('footer-script')
<script>
    $(document).ready(function () {

    });

</script>
@endsection <!--- footer script--->
