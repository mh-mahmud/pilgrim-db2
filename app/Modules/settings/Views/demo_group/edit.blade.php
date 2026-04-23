@extends('layouts.admin')

@section('page_heading',trans('messages.demo_group_edit'))

@section('content')
<?php $accessMode=ACL::getAccsessRight('settings');
if(!ACL::isAllowed($accessMode,'E')) die('no access right!');
?>
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">


        {{--add pilgrim in group modal--}}
                <!-- Button trigger modal -->
        <!-- Modal -->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    {!! Form::open(array('url' => 'settings/assign-pilgrim-in-list/'.Request::segment(3),'method' => 'post', 'class' => 'form-horizontal', 'id' => 'assignInGroup')) !!}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel">Add Pilgrim in Group</h4>
                    </div>
                    <div class="modal-body">
                        <label class="required-star">Pilgrims Serial Number : </label>
                        <input type="text" name="pilgrim_sr_no" class="form-control" required="required" />
                    </div>
                    <p class="text-warning text-left">&nbsp;&nbsp;&nbsp;<b>Example:</b> 1-500, 2000
                    </br><span style="font-size: 12px;">&nbsp;&nbsp;&nbsp;
                            You can add pilgrims by selecting a range of serial no,
                            or writing serial numbers individually.</span></p>

                    <input type="hidden" value="{!! $data->is_govt !!}" name="management_type">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Assign</button>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        {{--modal end--}}

        {{--modal for remove --}}
        <div class="modal fade" id="myModalRemove" tabindex="-1" role="dialog" aria-labelledby="myModalLabelRemove">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    {!! Form::open(array('url' => 'settings/assign-pilgrim-in-list-remove/'.Request::segment(3),'method' => 'post', 'class' => 'form-horizontal', 'id' => 'assignInGroup')) !!}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel">Remove pilgrim from list</h4>
                    </div>
                    <div class="modal-body">
                        <label class="required-star">Pilgrims Serial Number : </label>
                        <input type="text" name="pilgrim_sr_no" class="form-control" required="required" />
                        </br>
                        <p class="text-warning text-left">&nbsp;<b>Example:</b> 1-500, 2000
                            </br><span style="font-size: 12px;">You can add pilgrims by selecting a range of serial no,
                            or writing serial numbers individually.</span></p>
                    </div>
                    <input type="hidden" value="{!! $data->is_govt !!}" name="management_type">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Remove</button>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        {{--modal2 end--}}




        <div class="panel-heading">
            <b> {!!trans('messages.demo_group_edit')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/settings/demo-group-update/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'agency-info',
             'role' => 'form')) !!}


            <div class="form-group col-md-12 {{$errors->has('name') ? 'has-error' : ''}}">
                {!! Form::label('name','Name: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">

                    {!! Form::hidden('session_id', Encryption::encodeId($data->session_id), ['class'=>'form-control required']) !!}

                    {!! Form::text('name', $data->name, ['class'=>'form-control required']) !!}
                    {!! $errors->first('name','<span class="help-block">:message</span>') !!}
                </div>
            </div>


            <div class="form-group col-md-12 {{$errors->has('listing_type') ? 'has-error' : ''}}">
                {!! Form::label('is_govt','Management: ',['class'=>'col-md-4 ']) !!}
                <div class="col-md-8">
                    <label>{{$data->is_govt}}</label>

                    {!! $errors->first('is_govt','<span class="help-block">:message</span>') !!}
                </div>
            </div>


            <div class="form-group col-md-12 {{$errors->has('listing_type') ? 'has-error' : ''}}">
                {!! Form::label('listing_type','Listing Type: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    <label>{!! Form::radio('listing_type',  'primary',  $data->listing_type=='primary'?true:'', ['class' => ' required area_type']) !!} Primary  </label>&nbsp;&nbsp;
                    <label>{!! Form::radio('listing_type', 'waiting',$data->listing_type=='waiting'?true:'', ['class' => 'required area_type']) !!} Waiting </label>&nbsp;&nbsp;
                    <label> {!! Form::radio('listing_type', 'blocked',  $data->listing_type=='blocked'?true:'', ['class' => 'required area_type']) !!} Blocked </label>

                    {!! $errors->first('listing_type','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('sb-field-investigation') ? 'has-error' : ''}}">
                {!! Form::label('sb-field-investigation','SB Field Investigation: ',['class'=>'col-md-4']) !!}
                <div class="col-md-8">
                    <label>{!! Form::radio('sb_verification',  '1',  $data->sb_verification=='1'?true:'', ['class' => 'sb_field_inv required area_type']) !!} Yes  </label>&nbsp;&nbsp;
                    <label>{!! Form::radio('sb_verification', '0',$data->sb_verification=='0'?true:'', ['class' => 'sb_field_inv required area_type']) !!} No </label>&nbsp;&nbsp;
                    {!! $errors->first('sb-field-investigation','<span class="help-block">:message</span>') !!}
                </div>
            </div>


            <div class="for_sb_field_inv" style="{{$data->sb_verification!='1'?'display: none':''}}">
                <div class="form-group col-md-12 {{$errors->has('quota') ? 'has-error' : ''}}">
                    {!! Form::label('','SB status: ',['class'=>'col-md-4']) !!}
                    <div class="col-md-8">
                        <?php $sb_status_id = explode(',', $data->sb_status_id);?>
                        @foreach($sb_status as $key => $value)
                            <label>
                                {!! Form::checkbox('sb_status_id[]', $key,in_array($key,$sb_status_id)?true:false,['class'=>'sbstatus']) !!} {{$value}}</br>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>


            <div class="form-group col-md-12 {{$errors->has('quota') ? 'has-error' : ''}}">
                {!! Form::label('quota','Quota/Limit: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::number('quota', $data->quota, ['class'=>'form-control required number']) !!}
                    {!! $errors->first('quota','<span class="help-block">:message</span>') !!}
                </div>
            </div>


            <div class="form-group col-md-12 {{$errors->has('is_registrable') ? 'has-error' : ''}}">
                {!! Form::label('is_registrable','Is Registrable: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    <label>{!! Form::radio('is_registrable',  '1',  $data->is_registrable=='1'?true:'', ['class' => ' required area_type']) !!} Yes  </label>&nbsp;&nbsp;
                    <label>{!! Form::radio('is_registrable', '0',$data->is_registrable=='0'?true:'', ['class' => 'required area_type']) !!} No </label>&nbsp;&nbsp;
                    {!! $errors->first('is_registrable','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="form-group col-md-12 {{$errors->has('registration_start') ? 'has-error' : ''}}">
                {!! Form::label('registration_start','Registration Start: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::datetime('registration_start', $data->registration_start, ['class'=>'form-control datetimepicker required']) !!}
                    {!! $errors->first('registration_start','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="form-group col-md-12 {{$errors->has('registration_end') ? 'has-error' : ''}}">
                {!! Form::label('registration_end','Registration End: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::datetime('registration_end', $data->registration_end, ['class'=>'form-control datetimepicker required']) !!}
                    {!! $errors->first('registration_end','<span class="help-block">:message</span>') !!}
                </div>
            </div>



            <div class="form-group col-md-12 {{$errors->has('listing_type') ? 'has-error' : ''}}">
                {!! Form::label('listing_type','Status: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    <label>{!! Form::radio('status',  '0',  $data->status=='0'?true:'', ['class' => ' required area_type']) !!} Unpublish  </label>&nbsp;&nbsp;
                    <label>{!! Form::radio('status', '1',$data->status=='1'?true:'', ['class' => 'required area_type']) !!} Private </label>&nbsp;&nbsp;
                    <label> {!! Form::radio('status', '2',  $data->status=='2'?true:'', ['class' => 'required area_type']) !!} Publish </label>

                    {!! $errors->first('status','<span class="help-block">:message</span>') !!}
                </div>
            </div>

             <div class="form-group col-md-12 {{$errors->has('purpose') ? 'has-error' : ''}}">
                {!! Form::label('purpose','Purpose: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    <label>{!! Form::radio('purpose',  'general',  $data->purpose=='general'?true:'', ['class' => ' required area_type']) !!} General  </label>&nbsp;&nbsp;
                    <label>{!! Form::radio('purpose', 'special',$data->purpose=='special'?true:'', ['class' => 'required area_type']) !!} Special </label>&nbsp;&nbsp;

                    {!! $errors->first('purpose','<span class="help-block">:message</span>') !!}
                </div>
            </div>


            <div class="col-md-12">
                <div class="col-md-2">
                    <a href="{{ url('/settings/view-session/'.$encoded_session_id) }}">
                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                </div>
                <div class="col-md-6 col-md-offset-1">
                    {!! CommonFunction::showAuditLog($data->updated_at, $data->updated_by) !!}
                </div>
                <div class="col-md-2">
                @if(ACL::getAccsessRight('settings','E'))
                <button type="submit" class="btn btn-primary pull-right">
                    <i class="fa fa-chevron-circle-right"></i> Save</button>
                </div>
                @endif
            </div>

            {!! Form::close() !!}<!-- /.form end -->

            <div class="overlay" style="display: none;">
                <i class="fa fa-refresh fa-spin"></i>
            </div>
        </div><!-- /.box -->
    </div>
<div class="clearfix"></div><br/>
    <div class="panel panel-primary">
        <div class="panel-heading">
            @if($data->status != 2)
                <button data-toggle="modal" data-target="#myModal" class="btn btn-default">Add Pilgrim</button>
                <button data-toggle="modal" data-target="#myModalRemove" class="btn btn-danger">Remove Pilgrim</button>
            @endif
        </div>
        <div class="panel-body">

            <table id="listing" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                <thead>
                <tr>
                    <th>Management</th>
                    <th>Serial No</th>
                    <th>Pilgrim's Name</th>
                    <th>Tracking No</th>
                    <th>NID</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>

                </tbody>
            </table>




        </div>
        </div>
</div>

@endsection


@section('footer-script')
@include('partials.datatable-scripts')

<script>
    var _token = $('input[name="_token"]').val();

    var age = -1;
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        $("#agency-info").validate({
            errorPlacement: function () {
                return false;
            }
        });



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
        $(document).on('click', '.sb_field_inv', function (e) {
            sb_field_inv =  $(this).val();
            if(sb_field_inv == 1){
                $('.for_sb_field_inv').show();
            }
            else{
                $( ".sbstatus" ).prop( "checked", false );
                $('.for_sb_field_inv').hide();
            }
        });
    });
</script>
<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

<script>
    $(function () {
        $('#listing').DataTable({
            iDisplayLength: 25,
            processing: true,
            serverSide: true,
            searching: true,
            ajax: {
                url: '{{url("settings/get-pilgrim-list-by-group/".Request::segment(3))}}',
                method:'post',
                data: function (d) {
                    d._token = $('input[name="_token"]').val();
                }
            },
            columns: [
                {data: 'is_govt', name: 'is_govt'},
                {data: 'serial_no', name: 'serial_no'},
                {data: 'full_name_english', name: 'full_name_english'},
                {data: 'tracking_no', name: 'tracking_no'},
                {data: 'national_id', name: 'national_id'},
                {data: 'action', name: 'action'}],
            "aaSorting": []
        });
    });

    $(document).ready(function () {
        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = today.getMonth();
        var dd = today.getDate();

        $('.datetimepicker').datetimepicker({
            viewMode: 'months',
            sideBySide: true,
            format:'YYYY-MM-DD HH:mm'
        });
    });
</script>
@endsection <!--- footer script--->