@extends('layouts.admin')

@section('page_heading',trans('messages.pilgrim_list'))

@section('content')
<?php $accessMode=ACL::getAccsessRight('pilgrim');
if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
?>
    <div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        <div class="panel panel-default">
            <div class="panel-heading">
                    <div class="">
                        <a class="" href="{{ url('/pilgrim/create') }}">
                            {!! Form::button('<i class="fa fa-plus"></i> Add New Pilgrim', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                        </a>
                    </div>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="table-responsive">
                    <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Tracking Id</th>
                                <th>Name</th>
                                <th>Father's Name</th>
                                <th>District</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; ?>
                            @foreach($getList as $row)
                                <tr>
                                        <td>{!! $i++ !!}</td>
                                        <td>{!! $row->full_name_english !!}</td>
                                        <td>{!! $row->father_name !!}</td>
                                        <td>{!!($row->district) !!}</td>
                                        <td></td>
                                    <td>
                                        @if(ACL::getAccsessRight('pilgrim','E'))
                                        <a href="{!! url('pilgrim/pilgrim-form-edit/'. Encryption::encodeId($row->id)) !!}" class="btn btn-xs btn-primary">
                                          <i class="fa fa-edit"></i> Edit
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.table-responsive -->
            </div>
            <!-- /.panel-body -->
        </div>
        <!-- /.panel -->
    </div>
    <!-- /.col-lg-12 -->

@endsection

@section('footer-script')
<script src="{{ asset("assets/scripts/datatable/jquery.dataTables.min.js") }}" src="" type="text/javascript"></script>
<script src="{{ asset("assets/scripts/datatable/dataTables.bootstrap.min.js") }}" src="" type="text/javascript"></script>
<script src="{{ asset("assets/scripts/datatable/dataTables.responsive.min.js") }}" src="" type="text/javascript"></script>
<script src="{{ asset("assets/scripts/datatable/responsive.bootstrap.min.js") }}" src="" type="text/javascript"></script>
    <script>

        $(function () {
            $('#list').DataTable({
                "paging": true,
                "lengthChange": true,
                "ordering": true,
                "info": false,
                "autoWidth": false,
                "iDisplayLength":20
            });
        });

    </script>
@endsection
