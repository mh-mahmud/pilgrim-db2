@extends('layouts.admin')

@section('page_heading',trans('messages.reg_voucher_list')." for ". session('active_session_name'))

@section('content')
    <div class="col-lg-12">
        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}


        <div class="modal fade" id="ProjectModal_add_pilgrim" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" id="frmAddProject_add_pilgrim"></div>
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="ProjectModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" id="frmAddProject"></div>
            </div>
        </div>

        {{--voucher modal end--}}

        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="">


                    <a class="btn btn-default addProjectModal" data-toggle="modal" data-target="#ProjectModal" href="{!! url('/registration/reg-voucher/new-payment') !!}"
                       onclick="openMdoal('.addProjectModal', '#frmAddProject')"><i class="fa fa-plus"></i> {{ trans('messages.new_voucher') }}</a>

                </div>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="table-responsive">
                    <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>Voucher Name</th>
                            <th>Voucher No</th>
                            <th>No. of Pilgrims</th>
                            <th>Management</th>
                            <th>Payment Status</th>
                            <th>Package</th>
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
                    url: '{{url("/registration/reg-voucher/get-voucher-details-data")}}',
                    data: function (d) {
                        d._token = $('input[name="_token"]').val();
                    }
                },
                columns: [
                    {data: 'name', name: 'name'},
                    {data: 'tracking_no', name: 'tracking_no'},
                    {data: 'pilgrims', name: 'pilgrims'},
                    {data: 'is_govt', name: 'is_govt'},
                    {data: 'payment_status', name: 'payment_status'},
                    {data: 'package', name: 'package'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ]
            });
        });



        function openMdoal(link, div) {
            $(link).on('click', function (e) {
                e.preventDefault();
                $('#' + div).html('<div style="text-align:center;"><h3 class="text-primary">Loading Form...</h3></div>');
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
