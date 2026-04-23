@extends('layouts.admin')

@section('page_heading',trans('messages.agency_edit'))

@section('content')
<?php
$accessMode = ACL::getAccsessRight('agency-mgt');
if (!ACL::isAllowed($accessMode, 'E')) {
    die('no access right!');
}
?>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> Change Information of {!!$data->name!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/agency/update-agency/'.$id,'method' => 'patch', 'class' => 'form-horizontal', 'id' => 'agency-info',
            'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}

            <div class="form-group col-md-12 {{$errors->has('name') ? 'has-error' : ''}}">
                {!! Form::label('name','Name: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('name',$data->name, ['class'=>'form-control bnEng required','data-rule-maxlength'=>'60']) !!}
                    {!! $errors->first('name','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('license_no') ? 'has-error' : ''}}">
                {!! Form::label('license_no','License No: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('license_no', $data->license_no, ['class'=>'form-control required','data-rule-maxlength'=>'4']) !!}
                    {!! $errors->first('license_no','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('email') ? 'has-error' : ''}}">
                {!! Form::label('email','Email: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('email',$data->email, ['class'=>'form-control email required','data-rule-maxlength'=>'60']) !!}
                    {!! $errors->first('email','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('phone') ? 'has-error' : ''}}">
                {!! Form::label('phone','Phone: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('phone',$data->phone, ['class'=>'form-control required bnEng', 'maxlength'=>"50",'data-rule-maxlength'=>'60']) !!}
                    {!! $errors->first('phone','<span class="help-block">:message</span>') !!}
                    <span class="text-danger mobile_number_error"></span>
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('agency_road') ? 'has-error' : ''}}">
                {!! Form::label('agency_road','House / Road: ',['class'=>'col-md-4 font-ok required-star']) !!}
                <div class="col-md-6">
                    {!! Form::text('agency_road', $data->agency_road, ['class'=>'form-control bnEng required input-sm','placeholder'=>'Enter address of the agency',
                    'data-rule-maxlength'=>'255']) !!}
                    {!! $errors->first('agency_road','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('location') ? 'has-error' : ''}}">
                {!! Form::label('location','Location: ',['class'=>'col-md-4']) !!}
                <div class="col-md-6">
                    {!! Form::text('location', $data->location, ['class'=>'form-control bnEng','data-rule-maxlength'=>'100']) !!}
                    {!! $errors->first('location','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('post_box') ? 'has-error' : ''}}">
                {!! Form::label('post_box','Post Box: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('post_box',$data->post_box,['class'=>'form-control number input-sm','placeholder'=>'Post Box',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('post_box','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('post_code') ? 'has-error' : ''}}">
                {!! Form::label('post_code','Post Code: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('post_code',$data->post_code,['class'=>'form-control number input-sm','placeholder'=>'Post Code',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('post_code','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('agency_fax') ? 'has-error' : ''}}">
                {!! Form::label('agency_fax','Fax Number: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('agency_fax',$data->agency_fax,['class'=>'form-control number input-sm','placeholder'=>'Fax No.',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('agency_fax','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('agency_website') ? 'has-error' : ''}}">
                {!! Form::label('agency_website','Website Address: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('agency_website',$data->agency_website,['class'=>'form-control input-sm',
                    'placeholder'=>'Ex.: www.example.com.', 'data-rule-maxlength'=>'40']) !!}
                    {!! $errors->first('agency_website','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('license_issue_date') ? 'has-error' : ''}}">
                {!! Form::label('license_issue_date','Date of issuing license: ',['class'=>'col-md-4 font-ok required-star']) !!}
                <div class="col-md-6">
                    <div class="datepicker input-group date col-sm-8">
                        <?php
                        $license_issue_date = !empty($data->license_issue_date) ? CommonFunction::changeDateFormat($data->license_issue_date) : '';
                        ?>
                        {!! Form::text('license_issue_date', $license_issue_date, ['class'=>'form-control input-sm required datepicker',
                        'placeholder'=>'Pick from Calender', 'data-rule-maxlength'=>'11']) !!}
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                    {!! $errors->first('license_issue_date','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('license_expire_date') ? 'has-error' : ''}}">
                {!! Form::label('license_expire_date','Date of expiring license: ',['class'=>'col-md-4 font-ok required-star']) !!}
                <div class="col-md-6">
                    <?php
                    $license_expire_date = !empty($data->license_expire_date) ? CommonFunction::changeDateFormat($data->license_expire_date) : '';
                    ?>
                    <div class="datepicker_future input-group date col-sm-8">
                        {!! Form::text('license_expire_date', $license_expire_date, ['class'=>'form-control input-sm required datepicker_future',
                        'placeholder'=>'Pick from Calender', 'data-rule-maxlength'=>'11']) !!}
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                    {!! $errors->first('license_expire_date','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('iata_no') ? 'has-error' : ''}}">
                {!! Form::label('iata_no','IATA Number: ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-4">
                    {!! Form::text('iata_no',$data->iata_no,['class'=>'form-control number input-sm','placeholder'=>'IATA No.',
                    'data-rule-maxlength'=>'11']) !!}
                    {!! $errors->first('iata_no','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('iata_issue_date') ? 'has-error' : ''}}">
                {!! Form::label('iata_issue_date','Date of issuing IATA No. : ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-6">
                    <div class="datepicker input-group date col-sm-8">
                        <?php
                        $iata_issue_date = !empty($data->iata_issue_date) ? CommonFunction::changeDateFormat($data->iata_issue_date) : '';
                        ?>
                        {!! Form::text('iata_issue_date',$iata_issue_date,
                        ['class'=>'form-control input-sm datepicker','placeholder'=>'Pick from Calender', 
                        'data-rule-maxlength'=>'11']) !!}
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                    {!! $errors->first('iata_issue_date','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('iata_expired_date') ? 'has-error' : ''}}">
                {!! Form::label('iata_expired_date','Date of expiring IATA No. : ',['class'=>'col-md-4 font-ok']) !!}
                <div class="col-md-6">
                    <div class="datepicker_future input-group date col-sm-8">
                        <?php
                        $iata_expired_date = !empty($data->iata_expired_date) ? CommonFunction::changeDateFormat($data->iata_expired_date) : '';
                        ?>
                        {!! Form::text('iata_expired_date', $iata_expired_date,
                        ['class'=>'form-control input-sm ','placeholder'=>'Pick from Calender', 
                        'data-rule-maxlength'=>'101']) !!}
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                    {!! $errors->first('iata_expired_date','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('is_active') ? 'has-error' : ''}}">
                {!! Form::label('is_active','Active Status: ',['class'=>'col-md-4 required-star ']) !!}
                <div class="col-md-6">
                    <label>{!! Form::radio('is_active', '1',  $data->is_active  == '1', ['class'=>' ']) !!} Active</label>
                    &nbsp;&nbsp;
                    <label>{!! Form::radio('is_active', '0',  $data->is_active  == '0',  ['class'=>' ']) !!} Inactive</label>
                    {!! $errors->first('is_active','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('is_govt') ? 'has-error' : ''}}">
                {!! Form::label('is_govt','Management: ',['class'=>'col-md-4']) !!}
                <div class="col-md-6">
                    {!! $data->is_govt!!}
                </div>
            </div>

            <div class="col-md-12 clearfix"><br/></div>

            <div class="col-md-12">
                <div class="col-md-2">
                    <a href="{{ url('/agency/agency-list') }}">
                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                </div>
                <div class="col-md-6">
                    {!! CommonFunction::showAuditLog($data->updated_at, $data->updated_by) !!}
                </div>
                <div class="col-md-2">
                    {{-- @if(ACL::getAccsessRight('agency-mgt','E')) --}}
                    <button type="submit" class="btn btn-primary pull-right">
                        <i class="fa fa-chevron-circle-right"></i> Save</button>
                    {{-- @endif --}}
                </div>
            </div>
            {!! Form::close() !!}<!-- /.form end -->

            <div class="overlay" style="display: none;">
                <i class="fa fa-refresh fa-spin"></i>
            </div>
        </div><!-- /.box -->
    </div>

    <div class="panel panel-info">

        <!-- Modal to add doc -->
        <div class="modal fade" id="add_doc_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel">Add Document</h4>
                    </div>
                    {!! Form::open(array('url' => 'agency/store-doc/'.$id,'method' => 'post', 'class' => 'form-horizontal', 'id' => 'agency-doc',
                    'enctype' =>'multipart/form-data', 'files' => 'true', 'role' => 'form')) !!}
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-12 {{$errors->has('caption') ? 'has-error' : ''}}">
                                {!! Form::label('caption','Caption: ',['class'=>'col-md-4  required-star']) !!}
                                <div class="col-md-6">
                                    {!! Form::text('caption','', ['class'=>'form-control required bnEng','data-rule-maxlength'=>'100']) !!}
                                </div>
                            </div>
                            <div class="form-group col-md-12 {{$errors->has('file_type') ? 'has-error' : ''}}">
                                {!! Form::label('file_type','File Type: ',['class'=>'col-md-4  required-star']) !!}
                                <div class="col-md-6">
                                    {!! Form::select('file_type', $file_types, '', ['class'=>'form-control required','data-rule-maxlength'=>'10']) !!}
                                </div>
                            </div>
                            <div class="form-group col-md-12 {{$errors->has('tag') ? 'has-error' : ''}}">
                                {!! Form::label('tag','Tags: ',['class'=>'col-md-4  required-star']) !!}
                                <div class="col-md-6">
                                    {!! Form::textarea('tag','', ['class'=>'form-control required bnEng','data-rule-maxlength'=>'100', 'size' => '10x2']) !!}
                                </div>
                            </div>
                            <div class="form-group col-md-12 {{$errors->has('document') ? 'has-error' : ''}}">
                                {!! Form::label('document','Document: ',['class'=>'col-md-4  required-star']) !!}
                                <div class="col-md-6">
                                    {!! Form::file('document',null, ['class'=>'form-control required']) !!}                                    
                                    <span style="font-size: 9px; color: grey;">[File Format: *.pdf] </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>

        <div class="panel-heading">
            @if(ACL::getAccsessRight('agency-mgt','A'))
            {!! Form::button('<i class="fa fa-plus"></i><b> ' .trans('messages.add_doc').'</b>', array('type' => 'button', 'class' => 'btn btn-primary',
            'data-toggle'=>'modal','data-target'=>'#add_doc_modal')) !!}
            @endif
        </div><!-- /.panel-heading -->
        @if(count($docs) > 0)
        <div class="panel-body">
            <table id="listDoc" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Caption</th>
                        <th>File Types</th>
                        <th>Tags</th>
                        <th>View</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($docs as $doc)
                    <?php $doc_id = Encryption::encodeId($doc->id) ?>
                    <tr>
                        <td>{!! $doc->caption !!}</td>
                        <td>{!! $doc->file_type_name !!}</td>
                        <td>{!! $doc->tag !!}</td>
                        <td><a href="{{ url('/files/download/agency_file/'.$doc_id)}}" target="_blank"> Click here to Download </a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div><!-- /panel-body -->
        @endif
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
        $("#agency-doc").validate({
            errorPlacement: function () {
                return false;
            }
        });
        
                $('.datepicker').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: (new Date()),
            minDate: '01/01/1970'
        });

        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = today.getMonth();
        var dd = today.getDate();

        $('.datepicker_future').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: '12/31/' + (yyyy + 5),
            minDate: (mm + 1) + '/' + dd + '/' + (yyyy)
        });
    });

    $(function () {
        $('#listDoc').DataTable({
            "paging": true,
            "lengthChange": true,
            "ordering": true,
            "info": false,
            "autoWidth": false,
            "iDisplayLength": 20
        });
    });
</script>
@endsection <!--- footer script--->