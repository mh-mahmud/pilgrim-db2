@extends('layouts.admin')

@section('page_heading',trans('messages.pilgrim_list_sb'))

@section('content')
<?php $accessMode=ACL::getAccsessRight('sb');
if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
?>
    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        <div class="panel panel-primary">
            <div class="panel-heading">

                <div class="col-md-6">
                    SB Pilgrim Verification
                </div>
                {!! Form::open(['url' => 'sb/search','method' => 'get','id' => 'sb-search'])!!}
                    <div class="col-md-6 input-group custom-search-form">
                        <span class="input-group-addon">
                            <a href="{{url('sb')}}"><i class="fa fa-repeat" title="Goto list"></i></a>
                        </span>
                        <input name="q" value="{!! Request::get('q') !!}" type="text" class="form-control input-sm" placeholder="Search Pilgrim by Tracking no/Name/NID...">
                        <span class="input-group-btn">
                            <button class="btn btn-sm btn-default" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </span>
                    </div>
                {!! Form::close()!!}
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">

                <div class="nav-tabs-custom">
                    <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Tracking Id</th>
                                <th>Pilgrim Name</th>
                                <th>Father Name</th>
                                <th>Assignment No</th>
                                <th>Age</th>
                                <th>Location</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($search_result as $row)
                            <tr>
                                <td>{!! $row->tracking_no !!}</td>
                                <td>{!! $row->full_name_english !!}</td>
                                <td>{!! $row->father_name !!}</td>
                                <td>{!! $row->sb_ref_no_1 !!}</td>
                                <td>{!! \Carbon\Carbon::createFromFormat('Y-m-d', $row->birth_date)->diffInYears() . 'Y'; !!}</td>
                                <td>{!! $row->district !!}</td>
                                <td>{!! $row->is_govt !!}</td>

                                <td>{!! $row->status !!}</td>
                                <td>
                                    <a href="{!! url('pilgrim-profile/'. Encryption::encodeId($row->id)) !!}" class="btn btn-xs btn-primary">
                                       <i class="fa fa-folder-open-o"></i> Open
                                    </a>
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
    @include('partials.datatable-scripts')
    <script>

        $(function() {
            $('#list').DataTable();

        });

    </script>
@endsection
