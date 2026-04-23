@extends('layouts.admin')

@section('page_heading',trans('messages.transfer'))

@section('content')

<?php
$accessMode = ACL::getAccsessRight('transfer');
if (!ACL::isAllowed($accessMode, 'TM'))
    die('No access right!');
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
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a data-toggle="tab" href="#tab_1" aria-expanded="true">
                                {!!Html::image('assets/images/warning.png') !!}
                                Pending
                            </a>
                        </li>
                        <li class="results_tab">
                            <a data-toggle="tab" href="#tab_2" aria-expanded="false">
                                {!!Html::image('assets/images/ok.png') !!}
                                Approved
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div id="tab_1" class="tab-pane active">
                            <div class="table-responsive">
                                <table id="list" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <th>Tracking No.</th>
                                        <th>Job Name</th>
                                        <th>Pilgrim Count</th>
                                        <th>Sender Agency</th>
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
                                <table id="list2" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
                                    <thead class="alert alert-success">
                                    <tr>
                                        <th>Tracking No.</th>
                                        <th>Job Name</th>
                                        <th>Pilgrim Count</th>
                                        <th>Sender Agency</th>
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
            $('#list').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{url("transfer/get-transfer-approve-reject-list")}}',
                    data: function (d) {
                        d._token = $('input[name="_token"]').val();
                    }
                },
                columns: [
                    {data: 'tracking_no', name: 'tracking_no'},
                    {data: 'job_name', name: 'job_name'},
                    {data: 'NoOfPilgrim', name: 'NoOfPilgrim'},
                    {data: 'sender_info', name: 'sender_info'},
                    {data: 'receiver_info', name: 'receiver_info'},
                    {data: 'status_name', name: 'status_name'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ]
            });

            $('#list2').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{url("transfer/get-transfer-approved-list")}}',
                    data: function (d) {
                        d._token = $('input[name="_token"]').val();
                    }
                },
                columns: [
                    {data: 'tracking_no', name: 'tracking_no'},
                    {data: 'job_name', name: 'job_name'},
                    {data: 'NoOfPilgrim', name: 'NoOfPilgrim'},
                    {data: 'sender_info', name: 'sender_info'},
                    {data: 'receiver_info', name: 'receiver_info'},
                    {data: 'status_name', name: 'status_name'},
                    {data: 'action-approve', name: 'action-approve', orderable: false, searchable: false}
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
