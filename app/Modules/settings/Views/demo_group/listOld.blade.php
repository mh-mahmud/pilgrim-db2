<div class="panel panel-primary">
    <div class="panel-heading">
        <div class="">
            @if(ACL::getAccsessRight('settings','A'))
            <a class="" href="{{ url('/settings/create-demo-group/'.$encodedSessionId) }}">
                {!! Form::button('<i class="fa fa-plus"></i><b> ' .trans('messages.new_demo_group').'</b>', array('type' => 'button', 'class' => 'btn btn-info')) !!}
            </a>
                <button data-toggle="modal" data-target="#agentModal" class="btn btn-default" id="agentMdal">Add Agency</button>
            @endif
        </div>
    </div>
    <!-- /.panel-heading -->
    <div class="panel-body">
        <!-- Modal for add agent-->
        <div class="modal fade" id="agentModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    {!! Form::open(array('url' => 'settings/assign-agency-in-list/'.Request::segment(3),'method' => 'post', 'class' => 'form-horizontal', 'id' => 'assignInGroup')) !!}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel">Add agency for this session</h4>
                    </div>
                    <div class="modal-body">
                        <div id="dateContainer">
                            {{--//--}}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Assign</button>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        {{--modal end--}}

        <div class="table-responsive">
            <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Session</th>
                        <th>Management</th>
                        <th>List Type</th>
                        <th>Quota</th>
                        <th>Pilgrims</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div><!-- /.table-responsive -->
        {{--agency listing start--}}
        <div class="table-responsive">
            <table id="list" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Session</th>
                    <th>Management</th>
                    <th>List Type</th>
                    <th>Quota</th>
                    <th>Pilgrims</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div><!-- /.table-responsive -->

        {{--agency listing end--}}

    </div><!-- /.panel-body -->
</div><!-- /.panel -->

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
            }, function(data) {
//                jQuery('#dateContainer').html(data);
                var html = [];
                for(var i in data){
                    html.push("<input type='checkbox' value='"+data[i]['id']+"' name='agency[]'>"+data[i]['name']+"<br>");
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
                    d.sessionId = '{{ $sessionId }}'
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
    });
</script>
@endsection