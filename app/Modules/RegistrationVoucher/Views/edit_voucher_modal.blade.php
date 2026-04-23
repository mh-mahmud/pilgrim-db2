{!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal')) !!}
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    @if(ACL::getAccsessRight('reg-voucher','E'))
        <h4 class="modal-title" id="myModalLabel">Edit Voucher</h4>
    @endif
</div>

<div class="modal-body">
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="voucher_name" class="col-md-4">Voucher Name: </label>
                    <div class="col-md-6">
                        <input class="form-control required" placeholder="Voucher Name" name="voucher_name" type="text"
                               id="voucher_name" value="{{$regPaymentInfo->name}}">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group ">
                    <label for="deposit_date" class="col-md-4">Deposit Date: </label>
                    <div class="col-md-6">
                        <input class="form-control datepicker required" placeholder="Deposit Date" name="deposit_date" type="text" 
                               id="deposit_date" value="{{$regPaymentInfo->voucher_date}}">
                    </div>
                </div>
            </div>
            {{--Only for private agency--}}
            @if(Session::get('management_type') == 'Private')
            <div class="col-md-6">
            <div class="form-group">
                <label for="branch_name" class="col-md-4">Bank Account Details: </label>
                <div class="col-md-6">
                    {!! Form::select('bank_id', $account_list,'', ['class' => 'form-control input-md','id'=>'bank_id']) !!}
                </div>
            </div>
        </div>
            @endif
        <div class="col-md-6">
            <div class="form-group">
                <label for="branch_name" class="col-md-4">Package Name: </label>
                <div class="col-md-6">
                    {!! Form::select('hajj_pcz_id', $hajj_packz,'', ['class' => 'form-control input-md','id'=>'hajj_pcz_id']) !!}
                </div>
            </div>
        </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="depositor_name" class="col-md-4">Depositor Name: </label>
                    <div class="col-md-6">
                        <input class="form-control required"  placeholder="Depositor Name" name="depositor_name" type="text" id="depositor_name" value="{{$regPaymentInfo->depositor_name}}">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="depositor_mobile_no" class="col-md-4">Mobile No.: </label>
                    <div class="col-md-6">
                        <input class="form-control required mobile_number_validation" value="{{$regPaymentInfo->depositor_mobile}}" placeholder="Depositor Mobile No."
                               name="depositor_mobile_no" type="text" id="depositor_mobile_no">
                        <span class="text-danger mobile_number_error"></span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="voucher_name" class="col-md-4">Total Pilgrims: </label>
                    <div class="col-md-6">
                        <input class="form-control required"  value="{{$regPaymentInfo->total_pilgrim}}" placeholder="Number of pilgrims" name="total_pilgrim" type="number" id="total_pilgrim"
                               maxlength="15"/>
                    </div>
                </div>
            </div>
            <div class="col-md-10">
                <div class="form-group">
                    <label for="depositor_name" class="col-md-2">Address: </label>
                    <div class="col-md-9">
                        {{--<textarea class="form-control required" placeholder="Depositor Address" name="depositor_address" id="depositor_address" cols="6" rows="2"></textarea>--}}
                        <input class="form-control required"   name="depositor_address" type="text"
                               id="depositor_address" value="{{$regPaymentInfo->depositor_address}}" maxlength="255"/>
                    </div>
                </div>
            </div>
        </div>
    </div>



</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    @if(ACL::getAccsessRight('reg-voucher','E'))
        <button type="button" value="Done" class="btn btn-primary" id="voucher_edit">Save</button>
    @endif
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
        openMdoal('.addProjectModal', '#frmAddProject');

        $("#voucher_edit").on('click', function () {
            var _token = $('input[name="_token"]').val();
            var voucher_name = $('#voucher_name').val();
            var deposit_date = $('#deposit_date').val();
            var bank_account_id = $('#bank_id').val();
            var hajj_pcz_id = $('#hajj_pcz_id').val();
            var depositor_name = $('#depositor_name').val();
            var depositor_address = $('#depositor_address').val();
            var depositor_mobile_no = $('#depositor_mobile_no').val();
            var total_pilgrim = $('#total_pilgrim').val();
            var reg_payment_id = "<?php echo $reg_payment_id; ?>";


            if (voucher_name.trim() == '') {
                alert("Please enter voucher name");
                $('#voucher_name').addClass('error');
                return false;
            } else {
                $('#voucher_name').removeClass('error');
            }
            if (deposit_date.trim() == '') {
                alert("Please enter deposite date");
                $('#deposit_date').addClass('error');
                return false;
            } else {
                $('#deposit_date').removeClass('error');
            }


//                if (!bank_account_id) {
//                    alert("Please select bank name");
//                    $('#bank_id').addClass('error');
//                    return false;
//                } else {
//                    $('#bank_id').removeClass('error');
//                }


            if (depositor_name.trim() == '') {
                alert("Please enter depositor name");
                $('#depositor_name').addClass('error');
                return false;
            } else {
                $('#depositor_name').removeClass('error');
            }
            if (depositor_address.trim() == '') {
                alert("Please enter address name");
                $('#depositor_address').addClass('error');
                return false;
            } else {
                $('#depositor_address').removeClass('error');
            }
            if (depositor_mobile_no.trim() == '') {
                alert("Please enter mobile no.");
                $('#depositor_mobile_no').addClass('error');
                return false;
            } else {
                $('#depositor_mobile_no').removeClass('error');
            }
            if (total_pilgrim.trim() == '') {
                alert("Please enter the number of pilgrims");
                $('#total_pilgrim').addClass('error');
                return false;
            } else {
                if(total_pilgrim > <?php echo $configuration['MAX_PILGRIM_PER_VOUCHER'];?> || total_pilgrim <= 0){
                    alert("Given number of pilgrims not allowed!");
                    $('#total_pilgrim').addClass('error');
                    return false;
                }
                else{
                    $('#total_pilgrim').removeClass('error');
                }

            }
            $("#voucher_edit").prop("disabled", true);
            $.ajax({
                url: base_url + '/registration/reg-voucher/saveVoucherEdit',
                type: 'post',
                data: {
                    _token: _token,
                    reg_payment_id: reg_payment_id,
                    voucher_name: voucher_name,
                    deposit_date: deposit_date,
                    bank_account_id:bank_account_id,
                    hajj_pcz_id:hajj_pcz_id,
                    depositor_name: depositor_name,
                    depositor_address: depositor_address,
                    depositor_mobile_no: depositor_mobile_no,
                    total_pilgrim:total_pilgrim
                },
                dataType: 'json',
                success: function (response) {
                    // success
                    if (response.responseCode == 1) {
                        window.location = base_url + "/registration/reg-voucher/view/" + response.data.updateId;
                    } else if (response.responseCode == -1){
                        alert("Invalid Number of pilgrims.")
                    }else{}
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

    });
    $(document).ready(function () {
        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = today.getMonth() + 1;
        var dd = today.getDate();
        if (mm < 10) {
            mm = '0' + mm;
        }
        var dd = today.getDate();
        if (dd < 10) {
            dd = '0' + dd;
        }
        var minDate = yyyy + "-" + mm + "-" + dd;
        $('.datepicker').datetimepicker({
            viewMode: 'years',
            format: 'YYYY-MM-DD',
            minDate: minDate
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
