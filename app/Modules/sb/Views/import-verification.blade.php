<?php
$accessMode = ACL::getAccsessRight('sbusr');
if (!ACL::isAllowed($accessMode, 'A'))
    die('No access right!');
?>

<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel">CSV Verification</h4>
</div>
{!! Form::open(array('url' => 'sb/upload-csv-file/','method' => 'post', 'class' => 'form-horizontal', 'id' => 'bulkUpload',
            'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
<div class="modal-body">
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group {{$errors->has('full_name_bangla') ? 'has-error' : ''}}">
                {!! Form::label('import_police_verification','Import police verification',['class'=>'col-sm-4 control-label']) !!}
                <div class="col-sm-8">
                    {!! Form::file('import_police_verification', '' ,['class'=>'form-control required','placeholder'=>'Import police verification']) !!}
                    {!! $errors->first('import_police_verification','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="alert alert-warning">
                <strong>Warning!</strong> Upload only csv file or xls file or xlsx file. Your can see sample file, <a href="/sample_file.xls" title="Sample file">click here</a>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    @if(ACL::getAccsessRight('sb','A'))
        <button type="submit" class="btn btn-info pull-right">Upload</button>
    @endif
</div>
{!! Form::close() !!}

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>


