@extends('layouts.admin')

@section('page_heading',trans('messages.reg_pilgrim_list_bank'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('registration-payment');
if (!ACL::isAllowed($accessMode, 'V'))
    die('no access right!');
?>
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="">
                @if(Auth::user()->user_type == '11x421')
                <a class="" href="{{ url('/registration-payment/create') }}">
                    {!! Form::button('<i class="fa fa-plus"></i> <strong>Create Registration Payment </strong>', array('type' => 'button', 'class' => 'btn btn-info')) !!}
                </a>
                @endif
            </div>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">

            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a data-toggle="tab" href="#tab_1" aria-expanded="true">
                            {!!Html::image('assets/images/warning.png') !!}
                            Pending Voucher
                        </a>
                    </li>
                    <li class="results_tab">
                        <a data-toggle="tab" href="#tab_4" aria-expanded="false">
                            {!!Html::image('assets/images/ok.png') !!}
                            Approved Voucher
                        </a>
                    </li>
                </ul>
                <div class="tab-content">

                    <div id="tab_1" class="tab-pane active">
                        <div class="table-responsive">
                            <table id="pending_list_for_group" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead class="alert alert-warning">
                                    <tr>
                                        <th>Voucher  Name</th>
                                        <th>Voucher  No</th>
                                        <th>No. of Pilgrims</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div><!-- /.tab-pane -->


                    <div id="tab_4" class="tab-pane">
                        <div class="results">
                            <div class="table-responsive">
                                <table id="approved_list_for_group" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                    <thead class="alert alert-success">
                                        <tr>
                                            <th>Voucher  Name</th>
                                        <th> Voucher  No.</th>
                                        <th>No. of Pilgrims</th>
                                        <!--<th>Payment Status</th>-->
                                        <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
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

        $('#pending_list_for_group').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{url("registration-payment/get-voucher-data-for-bank")}}',
                 method:'post',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'name', name: 'name'},
                {data: 'tracking_no', name: 'tracking_no'},
                {data: 'pilgrims', name: 'pilgrims'},
//                {data: 'payment_status', name: 'payment_status'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            "aaSorting": []
        });

        $('#approved_list_for_group').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{url("registration-payment/get-voucher-approved-data-for-bank")}}',
                 method:'post',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
              {data: 'name', name: 'name'},
                {data: 'tracking_no', name: 'tracking_no'},
                {data: 'pilgrims', name: 'pilgrims'},
//                {data: 'payment_status', name: 'payment_status'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            "aaSorting": []
        });

    });
</script>
@endsection
