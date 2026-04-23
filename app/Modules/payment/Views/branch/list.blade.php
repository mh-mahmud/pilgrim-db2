@extends('layouts.admin')

@section('page_heading',trans('messages.branch_list'))

@section('content')
<?php
//$accessMode = ACL::getAccsessRight('bankPayment');
//if (!ACL::isAllowed($accessMode, 'V'))
//    die('no access right!');
?>
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <!-- Modal -->
    <div class="modal fade" id="ProjectModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="frmAddProject"></div>
        </div>
    </div>

    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="pull-left">
               {{-- @if(ACL::getAccsessRight('bankPayment','A')) --}}
                <a class="" href="{{ url('/payment/create-branch') }}">
                    {!! Form::button('<i class="fa fa-plus"></i> '.trans('messages.new_branch'), array('type' => 'button', 'class' => 'btn btn-info')) !!}
                </a>
               {{-- @endif --}}
            </div>
            <div class="pull-right">
                <div class="col-md-6">
                    <a class="btn btn-default addProjectModal" data-toggle="modal" data-target="#ProjectModal" href="{!! url('/payment/branch/upload-modal') !!}"
                       onclick="openModal('.addProjectModal', '#frmAddProject')">
                        <i class="fa fa-upload"></i> {{ trans('messages.upload_branch_list') }}
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ url('/payment/branch-list/download') }}" class="btn btn-success">{!! trans('messages.download_branch_list') !!} <i class="fa fa-download"></i></a>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                            <th>District</th>
                            <th>Thana</th>
                            <th>Last Update Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div><!-- /.table-responsive -->
        </div><!-- /.panel-body -->
    </div><!-- /.panel -->
</div><!-- /.col-lg-12 -->

@endsection

@section('footer-script')
@include('partials.datatable-scripts')

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>
<script>
    $(function () {
        $('#list').DataTable({
            processing: true,
            serverSide: true,            
            aaSorting: [],
            ajax: {
                url: '{{url("payment/get-branch-details-data")}}',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'name', name: 'name'},
                {data: 'code', name: 'code'},
                {data: 'district', name: 'district'},
                {data: 'thana', name: 'thana'},
                {data: 'update_date', name: 'update_date'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ]
        });
    });
    function openModal(link, div) {
        $(link).on('click', function (e) {
            e.preventDefault();
            $(div).html('<div style="text-align:center;"><h3 class="text-primary">Loading Form...</h3></div>');
            $(div).load(
                    $(this).attr('href'),
                    function (response, status, xhr) {
                        if (status === 'error') {
                            alert('error');
                            $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                        }
                        return this;
                    }
            );
        });
    }
</script>

<style>
    radio .error {
       outline-color: red;
    }
</style>
@endsection
