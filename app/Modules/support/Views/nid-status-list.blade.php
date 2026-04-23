@extends('layouts.admin')

@section('page_heading',trans('messages.nid_status'))

@section('content')
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
    <div class="panel panel-primary">
        <div class="panel-heading">
            {!! Form::open(['url' => 'support/search-nid','method' => 'get','id' => 'sb-search'])!!}
            <div class="col-md-6 input-group custom-search-form">
                <span class="input-group-addon">
                    <i class="fa fa-list"></i>
                </span>
                <input name="q" type="text" class="form-control input-sm" value="{{Request::get('q')}}" placeholder="Search by National Id">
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
                        <th>National Id</th>
                        <th>Name</th>
                        <th>Date of Birth</th>
                        <th>Verification Flag</th>
                        <th>Submitted Date</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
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

<div class="col-md-12">
    <!-- Modal -->
    <div class="modal fade" id="nidinfoModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">
                        NID Source Information
                    </h4>
                </div>
                <div class="modal-body">
                    <div id="nid_pilgrim_info">

                    </div>
                    <div class="clearfix">&nbsp;</div>
                    <div class="clearfix">&nbsp;</div>
                </div>
                <div class="modal-footer">
                    &nbsp;
                </div>
            </div>
        </div>
    </div>
</div>

@endsection



@section('footer-script')

@include('partials.datatable-scripts')
{{--<script src="{{ asset("assets/scripts/datatable/handlebars.js") }}" type="text/javascript"></script>--}}
<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

<script>

    $(document).on('click','.nidinfo',function(e){


        //btn_content = $(this).html();
        $(this).html('<i class="fa fa-spinner fa-spin"></i> &nbsp;Loading...');

        $.ajax({
            type: "GET",
            url: '/registration/application/view-nid-source/'+$(this).attr('nid')+'/'+$(this).attr('birthdate'),
            success: function(html_data) {
                if (html_data != '')
                {
                    $("#nid_pilgrim_info").html(html_data);
                    $('#nidinfoModal').modal();
                    $(".nidinfo").html('<i class="fa fa-eye"></i> View NID');
                }
            }
        });
    });

</script>
<script>
    $(function () {

        $('#list').DataTable({
            iDisplayLength: 50,
            processing: true,
            serverSide: true,
            searching: true,
            ajax: {
                url:  '{{url("support/get-row-details-nid_status")}}',
                method:'post',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'nid', name: 'nid'},
                {data: 'name', name: 'name'},
                {data: 'dob', name: 'dob'},
                {data: 'verification_flag', name: 'verification_flag'},
                {data: 'submitted_at', name: 'submitted_at'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            "aaSorting": []
        });
    });





</script>
@endsection
