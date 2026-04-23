@extends('layouts.admin')

@section('page_heading',trans('messages.voucher_list'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('group-payment');
if (!ACL::isAllowed($accessMode, 'A'))
    die('no access right!');
?>
<div class="col-lg-12">
    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    {{--voucher modal--}}
    <!-- Modal -->
    <div class="modal fade" id="ProjectModal_add_pilgrim" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="frmAddProject_add_pilgrim"></div>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="ProjectModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="frmAddProject"></div>
        </div>
    </div>

    {{--voucher modal end--}}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="">
                <?php
                 $data_entry_mode = 0;
                 use App\Modules\Settings\Models\Configuration;
                 $management_type =  \Illuminate\Support\Facades\Session::get('management_type');
                 if($management_type=='Private'){
                    $data_entry_mode = Configuration::where('caption','PRIVATE_DATA_ENTRY_MODE')->pluck('value');
                 }elseif($management_type=='Government'){
                    $data_entry_mode = Configuration::where('caption','GOVT_DATA_ENTRY_MODE')->pluck('value');
                 }
                 if($data_entry_mode==1){
                ?>
                @if(ACL::isAllowed($accessMode, 'A'))
                    <a class="btn btn-default addProjectModal" data-toggle="modal" data-target="#ProjectModal" href="{!! url('group-payment/new-payment') !!}"
                       onclick="openMdoal('.addProjectModal', '#frmAddProject')"><i class="fa fa-plus"></i> {{ trans('messages.new_voucher')  }}
                    </a>
                @endif
                   <?php
                   }
                   ?>
            </div>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Voucher Name</th>
                            <th>Voucher No</th>
                            <th>No. of Pilgrims</th>
                            <th>Management</th>
                            <th>Payment Status</th>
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

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
<script>
    $(function () {
        $('#list').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{url("group-payment/get-voucher-details-data")}}',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'name', name: 'name'},
                {data: 'tracking_no', name: 'tracking_no'},
                {data: 'pilgrims', name: 'pilgrims'},
                {data: 'is_govt', name: 'is_govt'},
                {data: 'payment_status', name: 'payment_status'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ]
        });
    });

    function openMdoal(link, div) {
        $(link).on('click', function (e) {
            e.preventDefault();
            $('#' + div).html('<div style="text-align:center;"><h3 class="text-primary">Loading Form...</h3></div>');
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
@endsection
