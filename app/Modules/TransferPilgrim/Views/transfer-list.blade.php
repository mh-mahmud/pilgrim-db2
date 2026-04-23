@extends('layouts.admin')

@section('page_heading',trans('messages.transfer'))

@section('content')

<?php
$accessMode = ACL::getAccsessRight('transfer');
if (!ACL::isAllowed($accessMode, 'V'))
    die('No access right!');
$transferMode=CommonFunction::checkTransferModePeriod();
?>
    <div class="col-lg-12">
        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}


        <!-- Modal -->
        <div class="modal fade" id="ProjectModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" id="frmAddProject"></div>
            </div>
        </div>

        {{--voucher modal end--}}

        <div class="panel panel-primary">
            <div class="panel-heading">
                @if(Auth::user()->user_type !== '3x305')
                    <div class="">
                        @if(ACL::getAccsessRight('transfer','AE') && $transferMode)
                        <a class="btn btn-default addProjectModal" data-toggle="modal" data-target="#ProjectModal" href="{!! url('transfer/new-job') !!}"
                           onclick="openMdoal('.addProjectModal', '#frmAddProject')"><i class="fa fa-plus"></i> {{ trans('messages.new_jobs')  }}</a>
                       @endif
                    </div>
                @endif
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a data-toggle="tab" href="#tab_1" aria-expanded="true">
                                {!!Html::image('assets/images/warning.png') !!}
                                Outgoing Pilgrim List
                            </a>
                        </li>
                        <li class="results_tab">
                            <a data-toggle="tab" href="#tab_2" aria-expanded="false">
                                {!!Html::image('assets/images/ok.png') !!}
                                Incoming Pilgrim List
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">

                        <div id="tab_1" class="tab-pane active">
                            <div class="table-responsive">
                                <table id="list1" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                    <thead class="alert alert-info">
                                    <tr>
                                        <th>Tracking No.</th>
                                        <th>Job Name</th>
                                        <th>Pilgrim Count</th>
                                        <th>Receiver Agency</th>
                                        <th>Transfer Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div><!-- /.table-responsive -->
                        </div><!-- /.tab-pane -->


                        <div id="tab_2" class="tab-pane">
                            <div class="table-responsive">
                                <table id="list2" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                    <thead class="alert alert-success">
                                    <tr>
                                        <th>Tracking No.</th>
                                        <th>Job Name</th>
                                        <th>Pilgrim Count</th>
                                        <th>Sender Agency</th>
                                        <th>Transfer Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div><!-- /.table-responsive -->
                        </div><!-- /.tab-pane -->

                    </div><!-- /.tab-content -->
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
            $('#list1').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{url("transfer/get-transfer-list/1")}}',
                    data: function (d) {
                        d._token = $('input[name="_token"]').val();
                    }
                },
                columns: [
                    {data: 'tracking_no', name: 'tracking_no'},
                    {data: 'job_name', name: 'job_name'},
                    {data: 'NoOfPilgrim', name: 'NoOfPilgrim'},
                    {data: 'agency_info', name: 'agency_info'},
                    {data: 'status_name', name: 'status_name'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ]
            });
            $('#list2').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{url("transfer/get-transfer-list/2")}}',
                    data: function (d) {
                        d._token = $('input[name="_token"]').val();
                    }
                },
                columns: [
                    {data: 'tracking_no', name: 'tracking_no'},
                    {data: 'job_name', name: 'job_name'},
                    {data: 'NoOfPilgrim', name: 'NoOfPilgrim'},
                    {data: 'agency_info', name: 'agency_info'},
                    {data: 'status_name', name: 'status_name'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ]
            });
        });


        function openMdoal(link, div) {
            $(link).on('click', function (e) {
                e.preventDefault();
                $('#' + div).html('<div style="text-align:center;"><br/><br/><h3 class="text-primary">Loading Form...</h3></div>');
                $(div).load(
                        $(this).attr('href'),
                        function (response, status, xhr) {
                            if (status === 'error') {
                                $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                            }
                            return this;
                        }
                );
            });
        }

    </script>
@endsection
