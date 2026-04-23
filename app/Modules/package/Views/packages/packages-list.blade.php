@extends('layouts.admin')

@section('page_heading',trans('messages.package_list')." for ". session('active_session_name'))

@section('content')

<?php
$accessMode = ACL::getAccsessRight('package');
if (!ACL::isAllowed($accessMode, 'V'))
    die('no access right!');
?>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="">
                @if($logged_user_type == '1x101' || $logged_user_type == '3x305' || $logged_user_type == '12x432' || $logged_user_type == '12x431')
                <a class="" href="{{ url('registration/package/create-packages') }}">
                    {!! Form::button('<i class="fa fa-plus"></i> '.trans('messages.package_form'), array('type' => 'button', 'class' => 'btn btn-default')) !!}
                </a>
                @endif {{-- checking logged user is admin or MoRA or Hajj agency admin or Hajj agency user--}}
            </div>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Hajj Session</th>
                            <th>Package Title</th>
                            <th>Duration</th>
                            <th>Amount</th>
                            <th>Status</th>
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
                url: '{{url("registration/package/get-hajj-packages-data")}}',
                method: 'post',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'session', name: 'session'},
                {data: 'caption', name: 'caption'},
                {data: 'duration', name: 'duration'},
                {data: 'package_amount', name: 'package_amount'},
                {data: 'state', name: 'state'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            "aaSorting": []
        });

    });
</script>
@endsection
