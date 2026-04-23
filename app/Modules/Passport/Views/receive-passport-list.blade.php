@extends('layouts.admin')

@section('page_heading',trans('messages.passport_receive'))

@section('content')
    <?php
    $accessMode = ACL::getAccsessRight('passport-management');
    if (!ACL::isAllowed($accessMode, 'V'))
        die('no access right!');
    ?>

    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="">
                    @if(ACL::getAccsessRight('passport-management','RC'))
                        <a class="" href="{{ url('passport-management/receive') }}">
                            {!! Form::button('<i class="fa fa-plus"></i> <strong>Create Receive Passport Lot </strong>', array('type' => 'button', 'class' => 'btn btn-info')) !!}
                        </a>
                    @endif
                </div>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">

                <div class="tab-content">
                    <div class="table-responsive">
                        <table id="receive_passport_list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                            <thead class="alert alert-info">
                            <tr>
                                <th>#SL No.</th>
                                <th>Receive Reason</th>
                                <th>No. of Pilgrims</th>
                                <th>Passports</th>
                                <th>Locker No.</th>
                                <th>Comment</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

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

            $('#receive_passport_list').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{url("passport-management/get-row-details-data")}}',
                    method:'post',
                    data: function (d) {
                        d._token = $('input[name="_token"]').val();
                        d.type=1;
                    }
                },
                columns: [
                    {data: 'rownum', name: 'rownum'},
                    {data: 'reason_bn', name: 'reason_bn'},
                    {data: 'no_of_pilgrim', name: 'no_of_pilgrim'},
                    {data: 'passports', name: 'passports'},
                    {data: 'locker_no', name: 'locker_no'},
                    {data: 'comment', name: 'comment'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ],
                "aaSorting": []
            });

        });

        function togglePassportList(id)
        {
            $('.span_id_'+id).toggle();
        }



    </script>
@endsection
