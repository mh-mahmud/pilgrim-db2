@extends('layouts.admin')

@section('page_heading',trans('messages.reg_voucher_list'))

@section('content')

    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        {!! Form::open(array('url' => 'registration/reg-voucher/add-pilgrim-by-serial/'.Request::segment(4),'method' => 'post', 'class' => 'form-horizontal', 'id' => 'addToTripByPP')) !!}
        <div class="modal-header">
            <!-- Modal -->
            <div class="modal fade" id="ProjectModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="frmAddProject"></div>
                </div>
            </div>
            <div class="modal fade" id="ProjectModalEdit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="frmAddProjectEdit"></div>
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel">Add Pilgrim By Serial No.</h4>
                    </div>
                    <div class="modal-body">
                        <label class="required-star">Pilgrims Serial No : </label>
                        <input type="text" name="pilgrim_serial" class="form-control" required="required" />
                    </div>
                    <p class="text-warning text-left">&nbsp;&nbsp;&nbsp;Add pilgrim by serial no. <b>Example:</b> 1-10,12,14  <br/>&nbsp;&nbsp;&nbsp;(Any agency can add pilgrim by pilgrim serial no.)</p>
                    <div class="modal-footer">
                        @if(ACL::getAccsessRight('reg-voucher','E'))
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        {{--modal end--}}

        <div class="panel panel-primary">
            <div class="panel-heading">

                <div class="row">
                    <div class="col-md-3">
                        <b>Voucher  Name :</b>
                        {{ $voucherInfo->name }}
                    </div>
                    <div class="col-md-6">
                        <b>Voucher  No :</b>
                        {{ $voucherInfo->tracking_no }}
                    </div>
                    <div class="col-md-3 text-right">
                    @if($voucherInfo->reg_payment_status == 0)
                        @if($regPaymentInfo->is_locked == 1)
                            <div class="">
                                <a href="{{url('registration/reg-voucher/voucher/unlock/'.Encryption::encodeId($regPaymentInfo->id))}}"  class="btn btn-info">
                                    {!! Html::image("assets/images/lock-icon2.png", "Unlocked",['title'=>'Click to unlock']) !!}
                                    Click to unlock
                                </a>
                            </div>
                        @else
                            <div class="">
                                <a href="{{url('registration/reg-voucher/voucher/lock/'.Encryption::encodeId($regPaymentInfo->id))}}" class="btn btn-info">
                                    {!! Html::image("assets/images/Lock-icon_2.png", "Locked",['title'=>'Click to lock']) !!}
                                    Click to lock
                                </a>
                            </div>
                        @endif
                    @endif
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-12">

                        <div class="row">
                            <div class="col-md-6">
                                <dl class="dl-horizontal">
                                    <dt>Voucher Name: </dt>
                                    <dd>{{$regPaymentInfo->name}}</dd>
                                    <dt>Depositor Name : </dt>
                                    <dd>{{$regPaymentInfo->depositor_name}}</dd>
                                    <dt>Address : </dt>
                                    <dd>{{$regPaymentInfo->depositor_address}}</dd>

                                    <dt>Management: </dt>
                                    <dd>{{$regPaymentInfo->is_govt}}</dd>


                                    <dt>Package : </dt>
                                    <dd><code>{{$regPaymentInfo->package_caption}}</code></dd>
                                    <dt>Package Amount : </dt>
                                    <dd><code>{{number_format($regPaymentInfo->package_amount)}} Tk</code> </dd>


                                    <dt>Bank Name: </dt>
                                    <dd>{{$regPaymentInfo->bank_name}}</dd>
                                    <dt>Branch Name: </dt>
                                    <dd>{{$regPaymentInfo->branch_name}}({{$regPaymentInfo->branch_code}})</dd>
                                    <dt>Account Holder: </dt>
                                    <dd>{{$regPaymentInfo->acc_holder}}</dd>
                                    <dt>Account No.: </dt>
                                    <dd>{{$regPaymentInfo->acc_no}}</dd>



                                </dl>
                            </div>
                            <div class="col-md-4">
                                <dl class="dl-horizontal">
                                    <dt>Deposit Date : </dt>
                                    <dd>{{$regPaymentInfo->voucher_date}}</dd>
                                    <dt>Mobile No.: </dt>
                                    <dd>{{$regPaymentInfo->depositor_mobile}}</dd>
                                    <dt>Total Pilgrims: </dt>
                                    <dd>{{$regPaymentInfo->total_pilgrim}}</dd>
                                </dl>
                            </div>
                            <div class="col-md-2">
                                <dl class="dl-horizontal">
                                    @if($regPaymentInfo->reg_payment_status==0)
                                        @if(!($pdf_info AND $pdf_info->pin>0))
                                            @if($regPaymentInfo->is_locked == 0)
                                                @if(count($pilgrims) == 0)
                                                <div class="editable">
                                                @if(ACL::getAccsessRight('reg-voucher','E'))
                                                    <a class="btn btn-sm btn-default addProjectModalEdit" data-toggle="modal" data-target="#ProjectModalEdit" href="{!! url('registration/reg-voucher/edit-paid-voucher/'.Encryption::encodeId($voucherInfo->id)) !!}"
                                                       onclick="openMdoalEdit('.addProjectModalEdit', '#frmAddProjectEdit')"><i class="fa fa-edit"></i> Edit Voucher</a>
                                                @endif
                                                </div>
                                                @endif
                                            @endif
                                        @endif
                                    @endif
                                </dl>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <?php $sl = 0; ?>
                            @if(count($pilgrims)==0)
                                <div class="text-center text-danger"> <h4>No pilgrim found.</h4></div>
                            @else
                                <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">


                                    <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Tracking No</th>
                                        <th>Name</th>
                                        <th>NID/DOB</th>
                                        <th class="text-right">Amount</th>
                                        @if($voucherInfo->reg_payment_status == 0)
                                            @if($regPaymentInfo->is_locked == 0)
                                                <th class="text-right">Action</th>
                                            @endif
                                        @endif
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($pilgrims as $pilgrim)
                                        <tr>
                                            <td>{!! ++$sl !!}</td>
                                            <td>{!! $pilgrim->tracking_no !!}</td>
                                            <td>{!! $pilgrim->full_name_english !!}</td>
                                            <td>
                                                @if($pilgrim->identity=='NID')
                                                    {{ $pilgrim->national_id }}
                                                @elseif($pilgrim->identity=='DOB')
                                                    {{ $pilgrim->birth_certificate }}
                                                @endif
                                            </td>

                                            <td style="text-align: right">
                                                {{number_format($regPaymentInfo->package_amount)}}
                                            </td>

                                            @if($voucherInfo->reg_payment_status == 0 && $voucherInfo->is_locked == 0 && ($pilgrim->maharam_id == 0 || $pilgrim->purpose == 'special'))
                                                @if(!($pdf_info AND $pdf_info->pin!=0))
                                                <td class="text-right">
                                                    <div class="editable">
                                                        <button class="btn btn-sm btn-danger remove_pilgrim" type="button" id="{!! Encryption::encodeId($pilgrim->id) !!}"> <i class="fa fa-close"></i></button>
                                                    </div>
                                                </td>
                                                @endif
                                            @endif
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div><!-- /.table-responsive -->
                    </div>
                </div>
            </div>
            <div class="panel-footer">
                <div class="container-fluid">
                    <div class='msg pull-left'>
                        Maximum {{ $configuration['MAX_PILGRIM_PER_VOUCHER'] }} pilgrims in each voucher
                    </div>
                    <div class="pull-right">
                        @if($regPaymentInfo->is_locked == 0 && $voucherInfo->reg_payment_status == 0 && $sl<$configuration['MAX_PILGRIM_PER_VOUCHER'])
                            <div>
                                @if(!($pdf_info AND $pdf_info->pin!=0))
                                    <div class="editable">
                                    @if(ACL::getAccsessRight('reg-voucher','A'))
                                        <button data-toggle="modal" data-target="#myModal2" class="btn btn-primary addProjectModa2"><i class="fa fa-plus"></i>&nbsp;Add Pilgrim By Serial</button>
                                        <a class="btn btn-primary addProjectModal" data-toggle="modal" data-target="#ProjectModal" href="{!! url('/registration/reg-voucher/add-pilgrim-to-voucher').'/'.Request::segment(4) !!}"
                                           onclick="openMdoal('.addProjectModal', '#frmAddProject')"><i class="fa fa-pencil"></i> Add Pilgrim</a>
                                    @endif
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($voucherInfo->reg_payment_status == 11)
                <div class="panel panel-success">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            Waiting for Payment Approval
                        </h4>
                    </div>
                </div>
            @endif

        </div>
        {{--<div id="printDiv" class="hidden">--}}
        {{--@include('GroupPayment::group-voucher')--}}
        {{--</div>--}}

        <div class="modal-footer">

            <div class="col-md-12">
                <div class="col-md-1">
                    <a href="{{ url('/registration/reg-voucher') }}" id="closeBtn" class="btn btn-default"><i class="fa fa-times"></i> Close</a>
                </div>

                {{--<a href="#" id="printBtn" class="btn btn-default" onclick="printdiv()"><i class="glyphicon glyphicon-print"></i> Print Payment Voucher</a>--}}
                <div class="col-md-4">
                <span class="loading" style="display: none;">
                    {!! Html::image("assets/images/ajax-loader.gif", "loading") !!}
                    Loading...
                </span>

                    {{--@if($regPaymentInfo->is_locked == 1)--}}
                    {{--Locked!!--}}
                    {{--@endif--}}


                    @if($pdf_info AND $pdf_info->pin>0 AND $voucherInfo->reg_payment_status<=0)
                        <div class="generate_div">
                            {{--<a class="btn btn-default" href="{{url('/registration/reg-voucher/print/'.Encryption::encodeId($pdf_info->id))}}">--}}
                                {{--<button type="button" class="btn btn-default">--}}
                                    {{--<i class="fa fa-print"></i> Print--}}
                                {{--</button>--}}
                            {{--</a>--}}
                            <a target="_blank" href="<?php echo $pdf_base_path.$pdf_info->file_path;?>">
                                <button type="button" class="btn btn-default">
                                    <i class="fa fa-print"></i> Print
                                </button>
                            </a>
                            <button type="button" class="btn btn-default regenerate">
                                <i class="fa fa-print"></i> Re-generate Voucher
                            </button>
                        </div>
                        {{--\\--}}
                    @else
                        @if(count($pilgrims)>0)
                            @if($voucherInfo->reg_payment_status == 0)
                                 @if($pdf_info){{--if pdf available --}}
                                    @if($pdf_info->status==1 && $regPaymentInfo->is_locked ==1)
                                        <div class="generate_div">
                                                <button type="button" class="btn btn-default regenerate">
                                                    <i class="fa fa-print"></i> Re-generate Voucher
                                                </button>

                                        </div>
                                    @else
                                        @if($regPaymentInfo->is_locked == 1)
                                            <div class="generate_div">
                                                <button type="button" class="btn btn-default regenerate">
                                                    <i class="fa fa-print"></i> Re-generate Voucher
                                                </button>
                                            </div>
                                        @endif
                                    @endif
                                @else {{--if pdf not available--}}
                                    @if($regPaymentInfo->is_locked == 1)
                                        <div class="generate_div">
                                            <button type="button" class="btn btn-default regenerate">
                                                <i class="fa fa-print"></i>  Generate Voucher
                                            </button>
                                        </div>
                                    @endif
                                @endif
                            @endif
                        @endif

                    @endif

                </div>

                @if($voucherInfo->reg_payment_status == 12)
                    @if($paid_pdf_info && $paid_pdf_info->status == 0)
                        This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($paid_pdf_info->created_at) !!}. It may take some time, Once the voucher is ready you will be notified by sms.
                    @elseif($paid_pdf_info && $paid_pdf_info->status == 1)
                        <div>
                            {{--<a href="{!! url('registration/reg-voucher/print/'.Encryption::encodeId($paid_pdf_info->id)) !!}" id="printBtn" class="btn btn-default">--}}
                                {{--<i class="glyphicon glyphicon-print"></i> Print Registration Certificate--}}
                            {{--</a>--}}
                            <a target="_blank" href="<?php echo $pdf_base_path.$paid_pdf_info->file_path;?>" id="printBtn" class="btn btn-default">
                                <i class="glyphicon glyphicon-print"></i> Print Registration Certificate
                            </a>
                        </div>
                    @elseif($paid_pdf_info && $paid_pdf_info->status == -1)
                        Your generated pdf voucher for download will be available shortly. Please try after some time.
                    @elseif ($paid_pdf_info && $paid_pdf_info->status == -9)
                        This voucher has been submitted for pdf generation {!! CommonFunction::updatedOn($paid_pdf_info->created_at) !!}. We are experiencing some error during pdf voucher generation process. Please submit a support request.
                    @else

                    @endif

                @endif

            </div>

        </div>
    </div>
    {!! Form::close() !!}
@endsection

@section('footer-script')

    @include('partials.datatable-scripts')

    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>

    <script>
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
        function openMdoalEdit(link, div) {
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

            $(".remove_pilgrim").on('click', function () {
                var con = confirm("Are you want to delete?");
                if (!con) {
                    return false;
                }
                var self = $(this);
                var _token = $('input[name="_token"]').val();
                var pilgrim_id = $(this).attr('id');
                $.ajax({
                    url: base_url + '/registration/reg-voucher/ajax/remove-pilgrim-from-voucher',
                    type: 'post',
                    data: {
                        _token: _token,
                        pilgrim_id: pilgrim_id,
                        reg_payment_id: '{{ Request::segment(4) }}'
                    },
                    dataType: 'json',
                    success: function (response) {
                        // success
                        if (response.responseCode == 1) {
                            self.parent().parent().hide();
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

        });

        var pdf_flag = 0;
        var pdf_type = 0;
        var is_first_call = 0;
        $(function () {

            $('.regenerate').on('click', function () {

                var count = <?php echo $sl;?>;
                var total_pilgrims = <?php echo $regPaymentInfo->total_pilgrim;?>;

                if(total_pilgrims != count){
                    alert('Added pilgrims not equal to voucher total pilgrims limit!');
                    return false;
                }
                $('.loading').show();
                $('.add_pilgrim_div').hide();
                $('.generate_div').hide();

                $('.editable').hide();
                pdf_type = 6;
                pdf_flag = 1;
                is_first_call = 1;
                checkgenerator();

            });
            var myVar = '';
            function checkgenerator() {
                var _token = $('input[name="_token"]').val();
                $.ajax({
                    url: '/registration/reg-voucher/check-pdf-status',
                    type: 'POST',
                    data: {
                        reg_voucher_id: '{{ Request::segment(4) }}',
                        pdf_type: pdf_type,
                        pdf_flag: pdf_flag,
                        is_first_call : is_first_call,
                        _token: _token},
                    dataType: 'json',
                    success: function (response) {
//                        console.log(response);
                        if (response.responseCode == 1) {
                            if (response.data == 1) {

                                $('.editable').hide();
                                $('.loading').hide();
                                $('.msg').html('');
                                //window.location.replace("{{url('registration/reg-voucher/print')}}" + '/' + response.id);
                                window.location.reload();

                            } else if (response.data == -9) {
                                $('.loading').hide();
                                $('.msg').html('Whoops there was some problem please contact with system admin.');
                            } else if (response.data == -8) {
                                $('.loading').hide();
                                $('.msg').html('This voucher is not locked yet ! Please lock the voucher first.');
                            } else {
                                is_first_call = 0;
                                pdf_flag = 2;
                                myVar = setTimeout(checkgenerator, 3000);
                            }
                        } else if (response.responseCode == -5) {
                            $('.msg').addClass('text-danger');
                            $('.loading').hide();
                            $('.msg').html(response.data);
                        }
                        else if (response.responseCode == -15) {
                            $('.msg').addClass('text-danger');
                            $('.loading').hide();
                            $('.msg').html('Added pilgrims not equal to voucher total pilgrims limit!');
                        }
                        else {
                            $('.msg').html('Some thing is wrong! code 109');
                            return false;
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        alert(errorThrown);
                        console.log(errorThrown);
                    },
                    beforeSend: function (xhr) {
                        $('.loading').show();
                    }
                });
            }
        });
    </script>
@endsection {{-- footer-script --}}
