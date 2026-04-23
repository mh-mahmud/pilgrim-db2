@extends('layouts.admin')

@section('page_heading',trans('messages.pdf_status'))

@section('content')
    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        <div class="panel panel-primary">
            <div class="panel-heading">
                {!! Form::open(['url' => 'support/search-pdf','method' => 'get','id' => 'sb-search'])!!}
                <div class="col-md-6 input-group custom-search-form">
                <span class="input-group-addon">
                    <i class="fa fa-list"></i>
                </span>
                    <input name="q" type="text" class="form-control input-sm" value="{{Request::get('q')}}" placeholder="Search by Reference Id">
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
                <div class="table-responsive">
                    <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>Id</th>
                            <th>PDF Type</th>
                            <th>Reference Id</th>
                            <th>No. Of Try</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($search_result as $row)
                            <tr>
                                <td>{!! $row->id !!}</td>
                                <td>{!! $row->pdf_type !!}</td>
                                <td>{!! $row->tracking_no !!}</td>
                                <td>{!! $row->no_of_try !!}</td>
                                <td>{!! $row->status !!}</td>
                                <td>{!! CommonFunction::updatedOn($row->created_at) !!}</td>
                                <td>{!! CommonFunction::updatedOn($row->updated_at) !!}</td>
                                <td>
                                    <?php
                                        echo '<a href="' . url('support/re_pdf_status/' . Encryption::encodeId($row->id)) . '" class="btn btn-xs btn-primary">Re-generate</a> &nbsp;';
                                    ?>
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
    {{--<script src="{{ asset("assets/scripts/datatable/handlebars.js") }}" type="text/javascript"></script>--}}
    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
    <script>

        $(function() {
            $('#list').DataTable();

        });

    </script>
@endsection
