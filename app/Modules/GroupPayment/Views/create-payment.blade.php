{!! Form::open(array('url' => '#','method' => 'patch', 'class' => 'form-horizontal', 'id'=>'payment_voucher_form')) !!}
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel">Create Voucher</h4>
</div>

<div class="modal-body">
    <script>
        $(document).ready(function(){
        $('.mobile_number_validation').on('blur', function(){
        var mobile_validation_err = '';
                var mobile_number = $(this).val();
                var first_digit = mobile_number.substring(0, 1);
                var first_two_digit = mobile_number.substring(0, 2);
                var first_four_digit = mobile_number.substring(0, 5);
                var regexp = /^[+]*[(]{0,1}[0-9]{1,3}[)]{0,1}[-\s\./0-9]*$/g;
                // if first two digit is 01
                if (!mobile_number.match(regexp)){
        mobile_validation_err = 'Mobile number is invalid';
        } else if (mobile_number.length < 11){
        mobile_validation_err = 'Mobile number should be minimum 11 digit';
        } else if (first_two_digit == '01'){
        if (mobile_number.length != 11){
        mobile_validation_err = 'Mobile number should be 11 digit';
        }
        }
        // if first two digit is +880
        else if (first_four_digit == '+8801'){
        if (mobile_number.length != 14){
        mobile_validation_err = 'Mobile number should be 14 digit';
        }
        }
        // if first digit is only
        else if (first_digit == '+'){
        // Mobile number will be ok
        } // matching pattern
        else{
        mobile_validation_err = 'Please enter valid Mobile number';
        }

        if (mobile_validation_err.length > 0){
        $('.mobile_number_error').html(mobile_validation_err);
                $(this).addClass('error');
        } else{
        $('.mobile_number_error').html('');
                $(this).removeClass('error');
        }
        });
        });</script>
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="voucher_name" class="col-md-4">Voucher Name: </label>
                    <div class="col-md-6">
                        <input class="form-control required" placeholder="Voucher Name" name="voucher_name" type="text" id="voucher_name"
                               maxlength="100"/>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group ">
                    <label for="deposit_date" class="col-md-4">Deposit Date: </label>
                    <div class="col-md-6">
                        <input class="form-control datepicker required" placeholder="Deposit Date" name="deposit_date" type="text" id="deposit_date"/>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="district_name" class="col-md-4">District: </label>
                    <div class="col-md-6">
                        {!! Form::select('district_id', $district_list, Auth::user()->district, ['class' => 'form-control input-sm','id'=>'district_id']) !!}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="thana_name" class="col-md-4">Thana: </label>
                    <div class="col-md-6">
                        {!! Form::select('thana_id', [], Auth::user()->thana, $attributes = array('class'=>'form-control required', 'placeholder' => 'Select One', 'id'=>"thana_id")) !!}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="bank_name" class="col-md-4">Bank Name: </label>
                    <div class="col-md-6">
                        {!! Form::select('bank_branch_id', [],'', $attributes = array('class'=>'form-control required', 'placeholder' => 'Select One', 'id'=>"bank_branch_id")) !!}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="depositor_name" class="col-md-4">Depositor Name: </label>
                    <div class="col-md-6">
                        <input class="form-control required" value="{!! Auth::user()->user_full_name !!}" placeholder="Depositor Name" name="depositor_name" type="text" id="depositor_name">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="depositor_mobile_no" class="col-md-4">Mobile No.: </label>
                    <div class="col-md-6">
                        <input class="form-control required mobile_number_validation" value="{!! Auth::user()->user_phone !!}" placeholder="Depositor Mobile No."
                               name="depositor_mobile_no" type="text" id="depositor_mobile_no" maxlength="16"/>
                        <span class="text-danger mobile_number_error"></span>
                    </div>
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('is_govt') ? 'has-error' : ''}}">
                {!! Form::label('is_govt','Management: ',['class'=>'col-md-2']) !!}
                <div class="col-md-8 radio">
                    <label>
                        <input type="radio" value="Private" name="is_govt" id="is_govt" <?php echo (Session::get('management_type') == 'Private') ? ' checked="" ' : 'disabled="disabled"'; ?>>
                        Private
                    </label>
                    <label>
                        <input type="radio" value="Government" name="is_govt" id="is_govt" <?php echo (Session::get('management_type') == 'Government') ? ' checked="" ' : 'disabled="disabled"'; ?>>
                        Government
                    </label>
                </div>
            </div>

            <div class="col-md-10">
                <div class="form-group">
                    <label for="depositor_name" class="col-md-2">Address: </label>
                    <div class="col-md-9">
                        {{--<textarea class="form-control required" placeholder="Depositor Address" name="depositor_address" id="depositor_address" cols="6" rows="2"></textarea>--}}
                        <input class="form-control required"  placeholder="Depositor Address" name="depositor_address" type="text"
                               id="depositor_address" maxlength="255"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <span id="group_payment_message" class=" pull-left text-danger"></span>
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    <button type="button" value="Done" class="btn btn-primary" id="voucher_create">Create</button>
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
            {{--$('#list').DataTable({--}}
            {{--processing: true, --}}
            {{--serverSide: true, --}}
            {{--bPaginate:false, --}}
            {{--ajax: {--}}
            {{--url: '{{url("group-payment/get-row-details-data")}}', --}}
            {{--data: function (d) {--}}
            {{--d._token = $('input[name="_token"]').val(); --}}
            {{--}--}}
            {{--}, --}}
            {{--columns: [--}}
            {{--{data: 'full_name_english', name: 'full_name_english'}, --}}
            {{--{data: 'father_name', name: 'father_name'}, --}}
            {{--{data: 'group_name', name: 'group_name'}, --}}
            {{--{data: 'add', name: 'add', orderable: false, searchable: false}--}}
            {{--], --}}
            {{--"aaSorting": []--}}
            {{--}); --}}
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
                                    if (id == '{{Auth::user()->thana}}'){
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
                                        option += '<option value="' + id + '">' + value + '</option>';
                                    });
                                }
                                $("#bank_branch_id").html(option);
                                self.next().hide();
                            }
                        });
                    }
                });


            <!-- On Thana changes Bank has been changed function closed-->

            $("#voucher_create").on('click', function () {
            var _token = $('input[name="_token"]').val();
                    var voucher_name = $('#voucher_name').val();
                    var deposit_date = $('#deposit_date').val();
                    var district_id = $('#district_id').val();
                    var thana_id = $('#thana_id').val();
                    var bank_branch_id = $('#bank_branch_id').val();
                    var depositor_name = $('#depositor_name').val();
                    var depositor_address = $('#depositor_address').val();
                    var depositor_mobile_no = $('#depositor_mobile_no').val();
                    var is_govt = $('#is_govt:checked').val();
                    var pilgrims_id = [];
                    var selected = false;
//            $('.pilgrim_id_voucher:checked').each(function (i, checkbox) {
//                pilgrims_id[i] = checkbox.value;
//                selected = true;
//            });

                    if (voucher_name.trim() == '') {
            alert("Please enter voucher name");
                    $('#voucher_name').addClass('error');
                    return false;
            } else {
            $('#voucher_name').removeClass('error');
            }

            if (deposit_date.trim() == '') {
            alert("Please enter Deposited date");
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
            alert("Please enter Bank");
                    $('#bank_branch_id').addClass('error');
                    return false;
            } else {
            $('#bank_branch_id').removeClass('error');
            }

            if (depositor_name.trim() == '') {
            alert("Please enter Depositor Name");
                    $('#depositor_name').addClass('error');
                    return false;
            } else {
            $('#depositor_name').removeClass('error');
            }

            if (depositor_address.trim() == '') {
            alert("Please enter Depositor Address");
                    $('#depositor_address').addClass('error');
                    return false;
            } else {
            $('#depositor_address').removeClass('error');
            }
            if (depositor_mobile_no.trim() == '' || $(".mobile_number_validation").hasClass('error')) {
            alert("Please enter Depositor Mobile number");
                    $('#depositor_mobile_no').addClass('error');
                    return false;
            }
            else {
            $('#depositor_mobile_no').removeClass('error');
            }

//            if (!selected) {
//                alert("Please select pilgrim");
//                return false;
//            }

            $.ajax({
            url: base_url + '/group-payment/create',
                    type: 'post',
                    data: {
                    _token: _token,
                            pilgrims_id: pilgrims_id,
                            voucher_name: voucher_name,
                            deposit_date:deposit_date,
                            district_id:district_id,
                            thana_id:thana_id,
                            bank_branch_id:bank_branch_id,
                            depositor_name:depositor_name,
                            depositor_address:depositor_address,
                            depositor_mobile_no:depositor_mobile_no,
                            is_govt:is_govt
                    },
                    dataType: 'json',
                    success: function (response) {
                        // success
                        if (response.responseCode == 1) {
                        window.location = base_url + "/group-payment/view/" + response.data.insertId;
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
                    // on checked
                    $("body").on('click', '.pilgrim_id_voucher', function () {
            var selected = false;
                    $('.pilgrim_id_voucher:checked').each(function (i, checkbox) {
            selected = true;
            });
            });
            });
                    $(document).ready(function () {

            var today = new Date();
                    var yyyy = today.getFullYear();
                    var mm = today.getMonth() + 1;
                    if (mm < 10){
            mm = '0' + mm;
            }
            var dd = today.getDate();
                    if (dd < 10){
            dd = '0' + dd;
            }
            var minDate = yyyy + "-" + mm + "-" + dd;
                    $('.datepicker').datetimepicker({
            viewMode: 'years',
                    format: 'YYYY-MM-DD',
                    minDate: minDate

            });
            });</script>
@section('footer-script')
@include('partials.datatable-scripts')
<script>
                    $(document).ready(
                    function () {
                    $("#payment_voucher_form").validate({
                    errorPlacement: function () {
                    return false;
                    }
                    });
                    });
</script>

@endsection <!--- footer-script--->
