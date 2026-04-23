<?php
$accessMode = ACL::getAccsessRight('transfer');
if (!ACL::isAllowed($accessMode, 'AE'))
    die('No access right!');
?>

{!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal')) !!}
<input type="hidden" name="job_type" value="{{$job_type}}">
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel">Add pilgrim to job</h4>
</div>
<div class="modal-body">
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Tracking No</th>
                        <th>National Id</th>
                        <th>Status</th>
                        <th>Add to Job</th>
                    </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div><!-- /.table-responsive -->
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    @if(ACL::getAccsessRight('transfer','A'))
        <button type="button" value="Done" class="btn btn-primary add_pilgrim_to_job disabled" id="{!! $job_id !!}">Add</button>
    @endif
</div>
{!! Form::close() !!}

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>

<script type="text/javascript">

    $(document).ready(function () {
        var job_id = <?php echo Encryption::decodeId($job_id); ?>;
        var job_type = <?php echo Encryption::decodeId($job_type); ?>;
        $('#list').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{url("transfer/get-row-details-data/")}}',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                    d.job_id=job_id ;
                    d.job_type=job_type ;

                    //console.log(job_type)
                }
            },
            columns: [
                {data: 'full_name_english', name: 'full_name_english'},
                {data: 'tracking_no', name: 'tracking_no'},
                {data: 'national_id', name: 'national_id'},
                {data: 'pilgrim_status', name: 'pilgrim_status'},
                {data: 'add', name: 'add', orderable: false, searchable: false}
            ],
            "aaSorting": []
        });
        $(".add_pilgrim_to_job").on('click', function () {
            $(".add_pilgrim_to_job").prop("disabled", true);
            var _token = $('input[name="_token"]').val();
            var job_id = $(this).attr('id');
            var pilgrims_id = [];
            var selected = false;
            $('.pilgrim_id_voucher:checked').each(function (i, checkbox) {
                pilgrims_id[i] = checkbox.value;
                selected = true;
            });

            if (job_id == '') {
                return false;
            }

            if (!selected) {
                alert("Please select pilgrim");
                return false;
            }
            $.ajax({
                url: base_url + '/transfer/ajax/add-pilgrim-to-job',
                type: 'post',
                data: {
                    _token: _token,
                    pilgrims_id: pilgrims_id,
                    job_id: job_id
                },
                dataType: 'json',
                success: function (response) {
                    // success

                    if (response.responseCode == 1) {
                        window.location.reload();
                    } else {
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(errorThrown);

                },
                beforeSend: function (xhr) {
                    console.log('before send');
                },
                complete: function () {
                    //completed
                }
            });
        });

        // on checked
        $("body").on('click', '.pilgrim_id_voucher', function () {
            var selected = false;
            $('.pilgrim_id_voucher:checked').each(function (i, checkbox) {
                selected = true;
            });
            if (selected) {
                $(".add_pilgrim_to_job").removeClass('disabled');
            } else {
                $(".add_pilgrim_to_job").addClass('disabled');
            }
        });

    });
</script>
@section('footer-script')
    @include('partials.datatable-scripts')
    <script>
        $(function () {

        });
    </script>

    @endsection <!--- footer-script--->
