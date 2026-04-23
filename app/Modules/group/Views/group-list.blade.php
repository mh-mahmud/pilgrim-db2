@extends('layouts.admin')

@section('page_heading',trans('messages.group_list'))

@section('content')
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="">
                <a class="" href="{{ url('/group/create') }}">
                    {!! Form::button('<i class="fa fa-plus"></i> '.trans('messages.group_form'), array('type' => 'button', 'class' => 'btn btn-default')) !!}
                </a>
            </div>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Group Name</th>
                            <th>Management</th>
                            <th>Leader Name</th>
                            <th>Total Pilgrims</th>
                            <th>Paid Pilgrim</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div> <!-- /.table-responsive -->
        </div> <!-- /.panel-body -->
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
                url: '{{url("group/get-row-details-data")}}',
                method:'post',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'group_name', name: 'group_name'},
                {data: 'is_govt', name: 'is_govt'},
                {data: 'full_name_english', name: 'full_name_english'},
                {data: 'Pilgrims', name: 'Pilgrims'},
                {data: 'PaidPilgrim', name: 'PaidPilgrim'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            "aaSorting": []
        });

    });
</script>
@endsection
