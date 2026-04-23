@extends('layouts.admin')

@section('page_heading',trans('messages.muallem_list'))

@section('content')

<?php
$accessMode = ACL::getAccsessRight('muallem');
if (!ACL::isAllowed($accessMode, 'V'))
    die('No access right!');
?>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="">
                @if(ACL::getAccsessRight('muallem','A'))
                <a class="" href="{{ url('/registration/muallem/create-muallem') }}">
                    {!! Form::button('<i class="fa fa-plus"></i> '.trans('messages.muallem_form'), array('type' => 'button', 'class' => 'btn btn-default')) !!}
                </a>
                @endif {{-- checking ACL --}}
            </div>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Muallem's Name</th>
                            <th>Muallem Number</th>
                            <th>Phone No.</th>
                            <th>Status</th>
                            <th>Last Updated On</th>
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
                url: '{{url("registration/muallem/get-muallem-data")}}',
                method: 'post',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'mua_name', name: 'mua_name'},
                {data: 'mua_no', name: 'mua_no'},
                {data: 'mua_phone', name: 'mua_phone'},
                {data: 'is_active', name: 'is_active'},
                {data: 'mua_last_update', name: 'mua_last_update'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            "aaSorting": []
        });

    });
</script>
@endsection
