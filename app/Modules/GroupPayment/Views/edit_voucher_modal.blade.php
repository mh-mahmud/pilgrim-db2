{!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal')) !!}
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel">Edit Voucher</h4>
</div>

<div class="modal-body">
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="voucher_name" class="col-md-4">Voucher Name: </label>
                    <div class="col-md-6">
                        <input class="form-control required" placeholder="Voucher Name" name="voucher_name" type="text"
                               id="voucher_name" value="{{$groupPaymentInfo->name}}">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group ">
                    <label for="deposit_date" class="col-md-4">Deposit Date: </label>
                    <div class="col-md-6">
                        <input class="form-control datepicker required" placeholder="Deposit Date" name="deposit_date" type="text"
                               id="deposit_date" value="{{$groupPaymentInfo->voucher_date}}">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="district_name" class="col-md-4">District: </label>
                    <div class="col-md-6">
                        {!! Form::select('district_id', $district_list, $groupPaymentInfo->district_id, ['class' => 'form-control input-sm','id'=>'district_id']) !!}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="thana_name" class="col-md-4">Thana: </label>
                    <div class="col-md-6">
                        {!! Form::select('thana_id', [], '', $attributes = array('class'=>'form-control required', 'placeholder' => 'Select One', 'id'=>"thana_id")) !!}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="bank_name" class="col-md-4">Bank Name: </label>
                    <div class="col-md-6">
                        {!! Form::select('bank_branch_id', [], '', $attributes = array('class'=>'form-control required', 'placeholder' => 'Select One', 'id'=>"bank_branch_id")) !!}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="depositor_name" class="col-md-4">Depositor Name: </label>
                    <div class="col-md-6">
                        <input class="form-control required"  placeholder="Depositor Name" name="depositor_name" type="text" id="depositor_name" value="{{$groupPaymentInfo->depositor_name}}">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="depositor_mobile_no" class="col-md-4">Mobile No.: </label>
                    <div class="col-md-6">
                        <input class="form-control required mobile_number_validation" value="{{$groupPaymentInfo->depositor_mobile}}" placeholder="Depositor Mobile No."
                               name="depositor_mobile_no" type="text" id="depositor_mobile_no">
                        <span class="text-danger mobile_number_error"></span>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label for="depositor_name" class="col-md-4">Address: </label>
                    <div class="col-md-6">
                        <input class="form-control required"  placeholder="Depositor Address" name="depositor_address" type="text" id="depositor_address" value="{{$groupPaymentInfo->depositor_address}}">
                    </div>
                </div>
            </div>
        </div>
    </div>



</div>
<div class="modal-footer">
    <span id="group_payment_message" class=" pull-left text-danger"></span>
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    <button type="button" value="Done" class="btn btn-primary" id="voucher_edit">Save Change</button>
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

        <!-- On district changes Thana has been changed -->
        $("#district_id").change(function () {
            var self = $(this);
            var districtId = $('#district_id').val();
            if (districtId !== '') {
                $(this).after('<span class="loading_data">Loading...</span>');
                $("#loaderImg").html("<img style='margin-top: -15px;' src='<?php echo url(); ?>/public/assets/images/ajax-loader.gif' alt='loading' />");
                $.ajax({
                    type: "GET",
                    url: "<?php echo url(); ?>/users/get-thana-by-district-id",
                    data: {
                        districtId: districtId
                    },
                    success: function (response) {
                        var option = '<option value="">Select One</option>';
                        if (response.responseCode == 1) {
                            $.each(response.data, function (id, value) {
                                if (id == '{{$groupPaymentInfo->thana_id}}'){
                                    option += '<option value="'+ id + '" selected>' + value + '</option>';
                                }
                                else {
                                    option += '<option value="' + id + '">' + value + '</option>';
                                }
                            });
                        }
                        $("#thana_id").html(option);
                        self.next().hide();
                        $("#thana_id").trigger('change');
                    }
                });
            }
        });
        $("#district_id").trigger('change');

        <!-- On district changes Thana has been changed function closed-->

        <!-- On Thana changes Bank has been changed -->
        $("#thana_id").change(function () {
            var self = $(this);
            var thanaId = $('#thana_id').val();
            if (thanaId !== '') {
                $(this).after('<span class="loading_data">Loading...</span>');
                $("#loaderImg").html("<img style='margin-top: -15px;' src='<?php echo url(); ?>/public/assets/images/ajax-loader.gif' alt='loading' />");
                $.ajax({
                    type: "GET",
                    url: "<?php echo url(); ?>/group-payment/get-bank-by-thana-id",
                    data: {
                        thanaId: thanaId
                    },
                    success: function (response) {
                        var option = '<option value="">Select One</option>';
                        if (response.responseCode == 1) {
                            $.each(response.data, function (id, value) {
                                if (id == '{{$groupPaymentInfo->bank_branch_id}}'){
                                    option += '<option value="'+ id + '" selected>' + value + '</option>';
                                }
                                else {
                                    option += '<option value="' + id + '">' + value + '</option>';
                                }
                            });
                        }
                        $("#bank_branch_id").html(option);
                        self.next().hide();
                    }
                });
            }
        });


        <!-- On Thana changes Bank has been changed function closed-->

        $("#voucher_edit").on('click', function () {
            var _token = $('input[name="_token"]').val();
            var voucher_name = $('#voucher_name').val();
            var deposit_date = $('#deposit_date').val();
            var district_id = $('#district_id').val();
            var thana_id = $('#thana_id').val();
            var bank_branch_id = $('#bank_branch_id').val();
            var depositor_name = $('#depositor_name').val();
            var depositor_address = $('#depositor_address').val();
            var depositor_mobile_no = $('#depositor_mobile_no').val();
            var group_payment_id = "<?php echo $group_payment_id; ?>";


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
            if (district_id.trim() == '') {
                alert("Please enter District");
                $('#district_id').addClass('error');
                return false;
            } else {
                $('#district_id').removeClass('error');
            }

            if (thana_id.trim() == '') {
                alert("Please enter Thana");
                $('#thana_id').addClass('error');
                return false;
            } else {
                $('#thana_id').removeClass('error');
            }
            if (bank_branch_id.trim() == '') {
                alert("Please select bank name");
                $('#bank_branch_id').addClass('error');
                return false;
            } else {
                $('#bank_branch_id').removeClass('error');
            }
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


            $.ajax({
                url: base_url + '/group-payment/saveVoucherEdit',
                type: 'post',
                data: {
                    _token: _token,
                    group_payment_id: group_payment_id,
                    voucher_name: voucher_name,
                    deposit_date: deposit_date,
                    district_id:district_id,
                    thana_id:thana_id,
                    bank_branch_id: bank_branch_id,
                    depositor_name: depositor_name,
                    depositor_address: depositor_address,
                    depositor_mobile_no: depositor_mobile_no
                },
                dataType: 'json',
                success: function (response) {
                    // success
                    if (response.responseCode == 1) {
                        window.location = base_url + "/group-payment/view/" + response.data.updateId;
                    }else {
                        // what do when response code is zero(0)
                        $("#group_payment_message").html(response.data.message);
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
//        var minDate = yyyy + "-" + mm + "-" + dd;
        $('.datepicker').datetimepicker({
            viewMode: 'years',
            format: 'YYYY-MM-DD'
//            minDate: minDate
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
