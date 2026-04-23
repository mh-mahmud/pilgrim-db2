@extends('layouts.admin')

@section('page_heading',trans('messages.registered_pilgrim_list')." for ". session('active_session_name'))

@section('content')

    {{--<style>--}}
        {{--.modal-content {--}}
            {{--height: 225px !important;--}}
        {{--}--}}
    {{--</style>--}}

    <?php
    $accessMode = ACL::getAccsessRight('reg-application');
    if (!ACL::isAllowed($accessMode, 'V'))
        die('no access right!');
    ?>
    <div class="col-lg-12">
        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        <div class="panel panel-primary">

            {{--registration modal--}}
            <div class="modal fade" id="registration_modal" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">

                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">
                                Pilgrim Registration
                            <span class="loading" style="display: none;">
                                {!! Html::image("assets/images/ajax-loader.gif", "Loading...") !!}
                            </span>
                            </h4>

                        </div>
                        <div class="modal-body">
                            <form action="#" id="registration_form">
                                <div class="row">
                                    <div class="col-sm-12 form-group tracking_no {{$errors->has('Tracking No') ? 'has-error' : ''}}">
                                        {!! Form::label('tracking_no','Tracking No:',['class'=>'col-sm-5']) !!}
                                        <div class="col-sm-6" style="padding-left: 0px; padding-right: 0px;">
                                            {!! Form::text('tracking_no', '',['class'=>'col-sm-6 form-control required tracking_no search-with ','id'=>'tracking_no']) !!}
                                            {!! $errors->first('tracking_no','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>

                                    <div class="col-sm-12 form-group passport_no {{$errors->has('Passport No') ? 'has-error' : ''}}">
                                        {!! Form::label('passport_no','Passport No:',['class'=>'col-sm-5']) !!}
                                        <div class="col-sm-6" style="padding-left: 0px; padding-right: 0px;">
                                            {!! Form::text('passport_no', '',['class'=>'col-sm-6 form-control required passport_no search-with','id'=>'passport_no']) !!}
                                            {!! $errors->first('passport_no','<span class="help-block">:message</span>') !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="msg"></div>

                                <div class="">
                                    <span class="text-warning text-center">
                                        অনুগ্রহ করে হজযাত্রীর জন্য যাবতীয় তথ্য সঠিকভাবে বানান অনুসরণ করে পূরণ করুন। <br/>
                                        কোন তথ্যে ভুল থাকলে তা পরবর্তীকালে সংশোধন করা সম্ভব নাও হতে পারে।
                                        </span>
                                    </div>
                            </form>

                            <div class="viewPilgrim"></div>
                            <div class="loading"><br/><span class="msg1 text-info"></span></div>
                        </div>
                        <div class="modal-footer">
                            <div class="cs-error"></div>
                            @if(ACL::getAccsessRight('reg-application','A'))
                                <button type="button" class="btn btn-primary submit_registration">Search</button>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
            {{--registration modal end--}}

            <div class="panel-heading">
                <div class="col-md-6">
                    @if(ACL::getAccsessRight('reg-application','A'))
                        {!! Form::button('<i class="fa fa-plus"></i> '.trans('messages.new_registration'), array('type' => 'button', 'class' => 'btn btn-default','data-toggle'=>'modal','data-target'=>'#registration_modal')) !!}
                    @endif
                </div>
                {!! Form::open(['url' => 'registration/application/search','method' => 'get','id' => 'sb-search'])!!}
                <div class="col-md-6 input-group custom-search-form">
            <span class="input-group-addon">
                <i class="fa fa-list"></i>
            </span>
                    <input name="q" type="text" class="form-control input-sm" placeholder="Search Pilgrim by Tracking no/NID">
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
                    <table id="list" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>SerialNo</th>
                            <th>Tracking ID</th>
                            <th>Season</th>
                            <th>Name</th>
                            <th>Voucher ID</th>
                            <th>Location</th>
                            <th>Status</th>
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

@endsection

@section('footer-script')

    @include('partials.datatable-scripts')
    {{--<script src="{{ asset("assets/scripts/datatable/handlebars.js") }}" type="text/javascript"></script>--}}

    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
    <script>
        var _token = $('input[name="_token"]').val();
        $(function () {

            $('#list').DataTable({
                iDisplayLength: 25,
                processing: true,
                serverSide: true,
                searching: false,
                ajax: {
                    url: '{{url("registration/application/get-eligible-pilgrim-list")}}',
                    method: 'post',
                    data: function (d) {
                        d._token = $('input[name="_token"]').val();
                    }
                },
                columns: [
                    {data: 'serial_no', name: 'serial_no'},
                    {data: 'tracking_no', name: 'tracking_no'},
                    {data: 'hajj_session', name: 'hajj_session'},
                    {data: 'name_age', name: 'name_age'},
                    {data: 'reg_voucher_tracking_no', name: 'reg_voucher_tracking_no'},
                    {data: 'location', name: 'location'},
                    {data: 'payment_status_name', name: 'payment_status_name'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ],
                "aaSorting": []
            });
        });

        $(function () {
            $('.submit_registration').on('click', function () {
                $('.loading').show();
                var tracking_no = $("#tracking_no").val().trim();
                var passport_no = $("#passport_no").val().trim();
                // validation
                $('.search-with').each(function (i, element) {
                    if ($(element).val() == '') {
                        $(element).addClass('error');
                    } else {
                        $(element).removeClass('error');
                    }
                });
                if (tracking_no == '' || passport_no == '') {
                    $('.cs-error').html('Please enter tracking and passport number.');
                    $('.loading').hide();
                } else if (!passport_no.match('^[A-Z]{2}[0-9]{7}$') || !passport_no.length == 9) {
                    $('.cs-error').html('Please enter valid Passport No.');
                    $('.loading').hide();
                } else {
                    $('.cs-error').html('');
                    $('.loading').show();
                    $.ajax({
                        url: '/registration/application/ajax/check-pilgrim-info',
                        type: 'GET',
                        async: true,
                        data: {
                            _token: _token,
                            tracking_no: tracking_no,
                            passport_no: passport_no
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.responseCode == 1) {
                                $('.loading').hide();
                                $('.cs-error').css({
                                    color: 'green'
                                });
                                $('.cs-error').html("Redirecting.....");
                                window.location = '/registration/application/create/' + response.data.pilgrim_id + '/' + response.data.passport_no;
                            } else if (response.responseCode == 0) {
                                $('.loading').hide();
                                $('.cs-error').html(response.data);
                            }
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            alert(errorThrown);
                            console.log(errorThrown);
                        }
                    });
                }
            });

        });

    </script>
@endsection
