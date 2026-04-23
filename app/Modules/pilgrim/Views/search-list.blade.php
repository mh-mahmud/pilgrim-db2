@extends('layouts.admin')

@section('page_heading',trans('messages.pilgrim_list'))

@section('content')
<?php $accessMode=ACL::getAccsessRight('pilgrim');
if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
?>
    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        <div class="panel panel-primary">
            <div class="panel-heading">

                <div class="col-md-6">
                    <a class="" href="{{ url('/pilgrim/create') }}">
                        {!! Form::button('<i class="fa fa-plus"></i> '.trans('messages.pilgrim_form'), array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                </div>
                {!! Form::open(['url' => 'pilgrim/search','method' => 'get','id' => 'sb-search'])!!}
                    <div class="col-md-6 input-group custom-search-form">
                        <span class="input-group-addon">
                            <a href="{{url('pilgrim')}}"><i class="fa fa-repeat" title="Goto list"></i></a>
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
                                <th>Serial No</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Group Name</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($search_result as $row)
                            <tr>
                                <td>{!! $row->tracking_no !!}</td>
                                <td>
                                    @if($row->serial_no == 0)
                                        <span class="text-warning">Draft</span>
                                    @else
                                        <span class="text-success"><b>{{$row->serial_no}}</b></span>
                                    @endif
                                </td>
                                <td>{!! $row->full_name_english !!}</td>
                                <td>{!! \Carbon\Carbon::createFromFormat('Y-m-d', $row->birth_date)->diffInYears() . 'Y'; !!}</td>
                                <td>{!! $row->group_name !!}</td>
                                <td>{!! $row->district !!}</td>
                                <td>
                                    {!! $row->payment_status_name !!}
                                </td>
                                <td>
                                    @if(ACL::getAccsessRight('pilgrim','V'))
                                    <a href="{!! url('pilgrim-profile/'. Encryption::encodeId($row->id)) !!}" class="btn btn-xs btn-primary">
                                       <i class="fa fa-folder-open-o"></i> Open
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
    @include('partials.datatable-scripts')
    <script>

        $(function() {
            $('#list').DataTable();

        });

    </script>
@endsection
