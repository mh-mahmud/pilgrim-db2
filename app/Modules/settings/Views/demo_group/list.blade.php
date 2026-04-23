<!-- Modal for add agent-->
<div class="modal fade" id="agentModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        {!! Form::open(array('url' => 'settings/assign-agency-in-list-form/'.Request::segment(3),'method' => 'get', 'class' => 'form-horizontal', 'id' => 'assignInGroup')) !!}
        <div class="modal-content" id="frmAddAgency">


        </div>
        {!! Form::close() !!}
    </div>
</div>
<div class="panel panel-primary">
    <div class="panel-heading">

        <div class="">
            @if(ACL::getAccsessRight('settings','A'))
            <a class="" href="{{ url('/settings/create-demo-group/'.$encodedSessionId) }}">
                {!! Form::button('<i class="fa fa-plus"></i><b> ' .trans('messages.new_demo_group').'</b>', array('type' => 'button', 'class' => 'btn btn-info')) !!}
            </a>
            {{--<button data-toggle="modal" data-target="#agentModal" class="btn btn-default" id="agentMdal">Add Agency</button>--}}
            @endif
        </div>

    </div>
    <!-- /.panel-heading -->

    <div class="panel-body">
        <div class="table-responsive">
            <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Season</th>
                        <th>Management</th>
                        <th>List Type</th>
                        <th>Quota / Limit</th>
                        <th>Pilgrims</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div><!-- /.table-responsive -->

    </div><!-- /.panel-body -->
</div><!-- /.panel -->

{{--agency info upload madal--}}
<div class="modal fade" id="agency_info_upload" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
      {!! Form::open(array('url' => 'settings/agency/upload-agency-info/'.Request::segment(3),'method' => 'post', 'class' => 'form-horizontal', 'id' => 'agencyInfoUpload',
          'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Upload Agency info</h4>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    {!! Form::label('import_agency_info','Select Agency info',['class'=>'col-sm-4 control-label']) !!}
                    <div class="col-sm-8">
                        {!! Form::file('import_agency_info', '' ,['class'=>'form-control required']) !!}
                        {!! $errors->first('import_agency_info','<span class="help-block">:message</span>') !!}
                    </div>
                </div>
                <div class="alert alert-warning">
                    <strong>Warning!</strong> Upload only csv file or xls file or xlsx file. Your can see sample file, <a href="/agency_info_sample_file.xls" title="Sample file">click here</a>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Upload</button>
      </div>
    </div>
    {!! Form::close() !!}
  </div>
</div>
{{--madal end--}}

<div class="panel panel-primary">
    <div class="panel-heading">

        <div class="">
            @if(ACL::getAccsessRight('settings','A'))
            <div class="editable">
                <a class="btn btn-default addProjectModal" data-toggle="modal" data-target="#agentModal" href="{!! url('settings/assign-agency-in-list-load/'.Request::segment(3))!!}"
                   onclick="openMdoal('.addProjectModal', '#agentModal')"><i class="fa fa-pencil"></i> Add Agency
                </a>
            @if($agency_count)
                <a role="button" style="color:#fff;text-decoration:none;font-weight:bold;" class="btn btn-link" href="{{ url('settings/agency/download-agency-info-excel/'.Request::segment(3)) }}"><i aria-hidden="true" class="fa fa-cloud-download"></i> Download</a>
                   <button type="button" style="color:#fff;text-decoration:none;font-weight:bold;"  class="btn btn-link" data-toggle="modal" data-target="#agency_info_upload">
                   <i aria-hidden="true" class="fa fa-cloud-upload"></i> Upload
                   </button>
                   @endif
            </div>
            {{--<button data-toggle="modal" data-target="#agentModal" class="btn btn-default" id="agentMdal">Add Agency</button>--}}
            @endif
        </div>

    </div>
    <!-- /.panel-heading -->

    <div class="panel-body">
        <div class="panel-heading">
            {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
            {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}
            {!! Session::has('warning') ? '<div class="alert alert-warning alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("warning") .'</div>' : '' !!}
        </div>


        {{--agency listing start--}}
        <div class="table-responsive">
            <table id="listTwo" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                <h4>Agency listing for this season</h4>
                <br>

                <thead>
                    <tr>
                        <th>License</th>
                        <th>Agency Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div><!-- /.table-responsive -->

        {{--agency listing end--}}


        {{--<div class="col-md-12">--}}
        {{--<span class="pull-left">--}}
        {{--<a href="{{url('settings/list-session')}}" id="printBtn" class="btn btn-default"><i class="fa fa-times"></i> Close</a>--}}
        {{--</span>--}}
        {{--</div>--}}
    </div><!-- /.panel-body -->
</div><!-- /.panel -->



<div style="margin-bottom: 100px;"></div>
@section('footer-script')
@include('partials.datatable-scripts')

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

<script>
    $(document).ready(function () {
        $(document).on('click', '#agentMdal', function (e) {

            var BASE = '{{url("settings/get-agency-list/")}}';
            e.preventDefault();
            $.post(BASE, {
                "_token": "{{ csrf_token() }}"
            }, function (data) {
//                jQuery('#dateContainer').html(data);
                var html = [];
                for (var i in data) {
                    html.push("<input type='checkbox' value='" + data[i]['id'] + "' name='agency[]'>" + data[i]['name'] + "<br>");
                }
                $('#dateContainer').html(html.join(''));
            });
        });

    });
</script>
<script>

    $(function () {
        $('#list').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{url("settings/get-demo-group-data")}}',
                data: function (d) {
                    d.sessionId = '{{ $encodedSessionId }}'
                }
            },
            columns: [
                {data: 'name'},
                {data: 'session'},
                {data: 'is_govt'},
                {data: 'listing_type'},
                {data: 'quota'},
                {data: 'Pilgrims'},
                {data: 'action', orderable: false, searchable: false}
            ]
        });

        $('#listTwo').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{url("settings/get-assigned-agency-data/".Request::segment(3))}}',
                data: function (d) {
                    d.sessionId = '{{ $encodedSessionId }}'
                }
            },
            columns: [
                {data: 'license_no', name: 'license_no'},
                {data: 'name', name: 'name'},
                {data: 'id', name: 'id'}
            ]
        });

    });
    // JS file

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