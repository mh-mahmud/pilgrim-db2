@extends('layouts.admin')

@section('page_heading',trans('messages.pilgrim_list_sb'))

@section('content')
    <?php $accessMode=ACL::getAccsessRight('sb');
    if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
    ?>
    <div class="col-lg-12">

        <!-- Modal -->
        <div class="modal fade" id="ProjectModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" id="frmAddProject1"></div>
            </div>
        </div>


        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
        <div class="panel panel-primary">
            <div class="panel-heading">

                <div class="col-md-6">
                    SB Pilgrim Verification
                </div>
                {!! Form::open(['url' => 'sb/search','method' => 'get','id' => 'sb-search'])!!}
                <div class="col-md-6 input-group custom-search-form">
                <span class="input-group-addon">
                    <i class="fa fa-list"></i>
                </span>
                    <input name="q" type="text" class="form-control input-sm" placeholder="Search Pilgrim by Tracking no/NID/Birth Certificate...">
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
                <div class="panel-body">
                    <form id="search-form" class="form-inline" role="form" method="POST">
                        <div class="form-group">
                            <label for="district">Address Type: </label>
                            {!! Form::select('address_type', ['Permanent'=>'Permanent', 'Present'=>'Present'], '', ['class'=>'form-control', 'id'=>"address_type"]) !!}

                        </div>
                        <div class="form-group">
                            <label for="district">District: </label>
                            {{ $district_name->area_nm_ban }}
                        </div>
                        <div class="form-group">
                            <label for="email">Thana</label>
                            {!! Form::select('thana', $thana, '', $attributes = array('class'=>'form-control', 'id'=>"thana")) !!}
                        </div>
                        <button class="btn btn-primary" type="submit">Search</button>
                    </form>
                </div>

                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        @foreach($sb_status as $status)
                            <li class="{{ ($status->id == 2 && Auth::user()->user_type=='7x713') ? 'active' : '' }}">
                                <a data-toggle="tab" href="#status_{{$status->id}}" aria-expanded="true">
                                    {!! Session::get('lang')=='en'? $status->status_en:$status->status !!}
                                </a>
                            </li>
                        @endforeach
                        <li class="">
                            <a data-toggle="tab" href="#status_6" aria-expanded="false">
                                Manage
                            </a>
                        </li>

                    </ul>
                    <br/>
                    <div class="tab-content">

                        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                        @foreach($sb_status as $status)
                            <div id="status_{{$status->id}}" class="tab-pane {{ ($status->id == 2 && Auth::user()->user_type=='7x713') ? 'active' : '' }}">
                                <table id="list_{{$status->id}}" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <th>Tracking Id</th>
                                        <th>Pilgrim Name</th>
                                        <th>Assig. No</th>
                                        <th>Invs. No</th>
                                        <th>Status</th>
                                        <th>Age</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        @endforeach

                        <div id="status_6" class="tab-pane">

                            <div class="box box-primary">
                                {!! Form::open(['url' => 'sb/search-report-by-ref-no', 'method' => 'post', 'class' => 'form', 'id'=>'group_pilgrim_search','role' => 'form']) !!}
                                <div class="box-body">
                                    <div class="col-md-12">
                                        <div class="form-group {{$errors->has('reference_no') ? 'has-error' : ''}}">
                                            <div class="col-md-3">
                                                {!! Form::text('reference_no',Request::get('reference_no'),['class'=>'required form-control','placeholder'=>'Enter Investigation Ref. No','required'=>'required']) !!}
                                                <span class="input-group-btn"></span>
                                                {!! $errors->first('reference_no','<span class="text-danger">:message</span>') !!}
                                            </div>
                                            <div class="col-md-3">
                                                <button type="submit" class="btn btn-success btn-flat" id="reference_no_search">
                                                    <i class="fa fa-search"></i> Search
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                {!! Form::close() !!}
                            </div>
                            </br></br></br>
                            <div class="box box-primary">
                                <div class="box-body">
                                    <div class="col-md-12">
                                        @if(!empty($invstRefNo))
                                            <table class="table table-striped table-bordered dt-responsive">
                                                <tr>
                                                    <th>Investigation Ref. No</th>
                                                    <th>Districts</th>
                                                    <th>No. of Report</th>
                                                    <th>Last Update</th>
                                                </tr>
                                                @foreach($invstRefNo as $refNo)
                                                    <tr>
                                                        <td>{!! $refNo->InvstRefNo !!}</td>
                                                        <td>{!! $refNo->Districts !!}</td>
                                                        <td>{!! $refNo->NoOfReport !!}</td>
                                                        <td>{!! $refNo->lastUpdate !!}</td>
                                                    </tr>
                                                @endforeach
                                            </table>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div><!-- /.tab-content -->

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

    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>
    <script>
        $(document).ready(function(){
            $("#check_all").on("click", function(){
                $(".sb_pilgim_assign_checkbox").prop('checked', $(this).prop('checked'));
            });
        });
    </script>

    <script>
        $(function(){
            var pilgrims_id = [];
            $("#t").on('click', function(){
                var selected = false;
                $('.sb_pilgim_assign_checkbox:checked').each(function(i, checkbox){
                    pilgrims_id[i] = checkbox.value;
                    selected = true;
                });
                if (!selected){
                    alert("Please select pilgrim");
                    return false;
                }
                openMdoal1('.addProjectModal', '#frmAddProject1');
            });
        });
        // JS file

        function openMdoal1(link, div){

//            else {
            $(link).on('click', function (e) {
                e.preventDefault();
//                    $('#' + div).html('<div style="text-align:center;"><img src="../img/spinner.gif"/><br/><br/><h3 class="text-primary">Loading Form...</h3></div>');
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
//            }
        }

        $(function() {
            var count = 1;
            @foreach($sb_status as $status)

            var oTable_{{$status->id}} = $('#list_{{$status->id}}').DataTable({
                dom: "<'row'<'col-xs-12'<'col-xs-6'l><'col-xs-6'p>>r>" +
                "<'row'<'col-xs-12't>>" +
                "<'row'<'col-xs-12'<'col-xs-6'i><'col-xs-6'p>>>",
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{url("sb/get-pilgrim-list/". $status->id)}}',
                    method: 'POST',
                    data: function (d) {
                        d._token = $('input[name="_token"]').val();
                        d.district = "<?php echo $district_name->area_id; ?>"
                        d.address_type = $('#address_type option:selected').val();
                        d.thana = $('#thana option:selected').val();
                    }
                },
                columns: [
                    {data: 'tracking_no', name: 'tracking_no'},
                    {data: 'full_name_english', name: 'full_name_english'},
                    {data: 'sb_ref_no_1', name: 'sb_ref_no_1'},
                    {data: 'sb_ref_no_2', name: 'sb_ref_no_2'},
                    {data: 'sb_data_status', name: 'sb_data_status'},
                    {data: 'age', name: 'age'},
                    {data: 'district', name: 'district'},
                    {data: 'is_govt', name: 'is_govt'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ],
                "aaSorting": []
            });
            count++;
            @endforeach
            $('#search-form').on('submit', function(e) {
//                        for(i=1; i<count; count++) {
//                            oTable_+i.draw();
//                        }
                        oTable_2.draw();
                        oTable_3.draw();
                        oTable_4.draw();
                        oTable_5.draw();
                        e.preventDefault();
                    });
        });
    </script>
@endsection