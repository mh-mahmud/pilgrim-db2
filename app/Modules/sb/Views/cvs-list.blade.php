@extends('layouts.admin')

@section('page_heading',trans('messages.bulk_upload')." for ". session('active_session_name'))

@section('content')
<div class="col-lg-12">
    {{--\App\Libraries\CommonFunction::generateTrackingID('g',255642441)--}}
    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    
    <!-- Modal -->
    <div class="modal fade" id="ProjectModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="frmAddProject"></div>
        </div>
    </div>

<!-- Download Modal -->
    <div class="modal fade" id="DownloadModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="downloadVR"></div>
        </div>
    </div>

    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="">

                <?php
                $data_entry_mode = 0;

                use App\Modules\Settings\Models\Configuration;

                $management_type = \Illuminate\Support\Facades\Session::get('management_type');
                if ($management_type == 'Private') {
                    $data_entry_mode = Configuration::where('caption', 'PRIVATE_DATA_ENTRY_MODE')->pluck('value');
                } elseif ($management_type == 'Government') {
                    $data_entry_mode = Configuration::where('caption', 'GOVT_DATA_ENTRY_MODE')->pluck('value');
                }
				$data_entry_mode = 1;
                if ($data_entry_mode == 1) {
                    ?>
                <a class="btn btn-default addProjectModal" data-toggle="modal" data-target="#ProjectModal" href="{!! url('/sb/import-verification') !!}"
                       onclick="openModal('.addProjectModal', '#frmAddProject')"><i class="fa fa-plus"></i> {{ trans('messages.vr_upload') }}</a>
                       <?php
                   }
                   ?>
                
                <a class="btn btn-info downloadVR" data-toggle="modal" data-target="#DownloadModal" href="{!! url('/sb/download-vr') !!}"
                       onclick="openModal('.downloadVR', '#downloadVR')"><i class="fa fa-download"></i>
                    <strong>{{ trans('messages.vr_download') }}</strong></a>
            </div>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Tracking No.</th>
                            <th>District</th>
                            <th>User Name</th>
                            <th>Reference No.</th>
                            <th>Status.</th>
                            <th>Created By</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div><!-- /.table-responsive -->
        </div><!-- /.panel-body -->
    </div><!-- /.panel -->
</div><!-- /.col-lg-12 -->

@endsection

@section('footer-script')
@include('partials.datatable-scripts')

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
<script>
    $(function () {
        $('#list').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{url("/sb/csv-list/get-csv-list-data")}}',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'tracking_no', name: 'tracking_no'},
                {data: 'district_name', name: 'district_name'},
                {data: 'user_name', name: 'user_name'},
                {data: 'ref_no', name: 'ref_no'},
                {data: 'status', name: 'status'},
                {data: 'created_by', name: 'created_by'},
                {data: 'created_at', name: 'created_at'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ]
        });
    });

    function openModal(link, div) {
        $(link).on('click', function (e) {
            e.preventDefault();
            $(div).html('<div style="text-align:center;"><h3 class="text-primary">Loading Form...</h3></div>');
            $(div).load(
                    $(this).attr('href'),
                    function (response, status, xhr) {
                        if (status === 'error') {
                            alert('error');
                            $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                        }
                        return this;
                    }
            );
        });
    }
</script>
@endsection
