<?php
$accessMode = ACL::getAccsessRight('reg-voucher');
if (!ACL::isAllowed($accessMode, 'A'))
    die('no access right!');
?>
{!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal')) !!}
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel">Add pilgrim to voucher</h4>
</div>
<div class="modal-body">
    {{--<div class="row">--}}
    {{--<div class="col-md-12">--}}
    {{--<div class="form-group">--}}
    {{--<label for="voucher_name" class="col-md-2">Voucher Name: </label>--}}
    {{--<div class="col-md-4">--}}
    {{--<input class="form-control required" placeholder="Voucher Name" name="voucher_name" type="text" id="voucher_name">--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--<hr/>--}}
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Serial No</th>
                            <th>Tracking No</th>
                            <th>National Id</th>
                            <th>Add to Voucher</th>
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
    <button type="button" value="Done" class="btn btn-primary add_pilgrim_to_voucher disabled" id="{!! $reg_payment_id !!}">Add</button>
</div>
{!! Form::close() !!}

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>

<script type="text/javascript">
    // JS file
    function openMdoal(link, div) {
        $(link).on('click', function (e) {
            e.preventDefault();
            $('#' + div).html('<div style="text-align:center;"><img src="../img/spinner.gif"/><br/><br/><h3 class="text-primary">Loading Form...</h3></div>');
            $(div).load(
                    $(this).attr('href'),
                    function (response, status, xhr) {
                        if (status === 'error') {
                            //console.log('got here');
                            $(div).html('<p>Sorry, but there was an error:' + xhr.status + ' ' + xhr.statusText + '</p>');
                        }
                        return this;
                    }
            );
        });
    }

    $(document).ready(function () {

        openMdoal('.ProjectModal_add_pilgrim', '#frmAddProject_add_pilgrim');
        var reg_payment_id = '<?php echo Encryption::decodeId($reg_payment_id); ?>';
        $('#list').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{url("/registration/reg-voucher/get-row-details-data/")}}',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                    d.reg_payment_id=reg_payment_id ;
                }
            },
            columns: [
                {data: 'full_name_english', name: 'full_name_english'},
                {data: 'serial_no', name: 'serial_no'},
                {data: 'tracking_no', name: 'tracking_no'},
                {data: 'national_id', name: 'national_id'},
                {data: 'add', name: 'add', orderable: false, searchable: false}
            ],
            "aaSorting": []
        });
        $(".add_pilgrim_to_voucher").on('click', function () {
            var _token = $('input[name="_token"]').val();
            var reg_payment_id = $(this).attr('id');
            var pilgrims_id = [];
            var selected = false;
            $('.pilgrim_id_voucher:checked').each(function (i, checkbox) {
                pilgrims_id[i] = checkbox.value;
                selected = true;
            });

            if (reg_payment_id == '') {
                return false;
            }

            if (!selected) {
                alert("Please select pilgrim");
                return false;
            }
            $(".add_pilgrim_to_voucher").prop("disabled", true);
            $.ajax({
                url: base_url + '/registration/reg-voucher/ajax/add-pilgrim',
                type: 'post',
                data: {
                    _token: _token,
                    pilgrims_id: pilgrims_id,
                    reg_payment_id: reg_payment_id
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
                $(".add_pilgrim_to_voucher").removeClass('disabled');
            } else {
                $(".add_pilgrim_to_voucher").addClass('disabled');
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
