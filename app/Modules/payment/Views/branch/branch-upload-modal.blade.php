<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel">Branch List Upload</h4>
</div>
{!! Form::open(array('url' => 'payment/branch-list/upload','method' => 'post', 'class' => 'form-horizontal', 'id' => 'bulkUpload',
            'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
<div class="modal-body">
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group {{$errors->has('full_name_bangla') ? 'has-error' : ''}}">
                {!! Form::label('branch_info_list','Upload Branch Information List',['class'=>'col-sm-4 control-label']) !!}
                <div class="col-sm-8">
                    {!! Form::file('branch_info_list', '' ,['class'=>'form-control required','placeholder'=>'Import police verification']) !!}
                    {!! $errors->first('branch_info_list','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="alert alert-warning">
                <strong>Warning!</strong> Upload only csv file or xls file or xlsx file. Your can see sample file, <a href="/sample_bank_info_file.xls" title="Sample file">click here</a>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success pull-right">Upload</button>
</div>
{!! Form::close() !!}

<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"/>


