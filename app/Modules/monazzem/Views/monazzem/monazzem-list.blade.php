@extends('layouts.admin')

@section('page_heading',trans('messages.monazzem_list')." for ". session('active_session_name'))

@section('content')

<?php
$accessMode = ACL::getAccsessRight('monazzem');
if (!ACL::isAllowed($accessMode, 'V'))
    die('No access right!');
?>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="">
                @if(ACL::getAccsessRight('monazzem','A'))
                <a class="" href="{{ url('/registration/monazzem/create-monazzem') }}">
                    {!! Form::button('<i class="fa fa-plus"></i> '.trans('messages.monazzem_form'), array('type' => 'button', 'class' => 'btn btn-default')) !!}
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
                            <th>Monazzem's Name</th>
                            <th>Father's Name</th>
                            <th>Passport No.</th>
                            <th>Date of Birth</th>
                            <th>Mobile No.</th>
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
                url: '{{url("registration/monazzem/get-monazzem-data")}}',
                method: 'post',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'monazzem_name', name: 'monazzem_name'},
                {data: 'monazzem_father', name: 'monazzem_father'},
                {data: 'monazzem_passport', name: 'monazzem_passport'},
                {data: 'monazzem_dob', name: 'monazzem_dob'},
                {data: 'monazzem_mobile_bd', name: 'monazzem_mobile_bd'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            "aaSorting": []
        });

    });
</script>
@endsection
