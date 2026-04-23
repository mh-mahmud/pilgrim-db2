<?php $accessMode=ACL::getAccsessRight('pilgrim');
if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
?>
<section class="content-header">
    <h1></h1>
</section>
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <!-- Horizontal Form -->
            <div class="box box-info">
                <div class="box-header with-border">
                    <h4 class="box-title">Pilgrim Form View</h4>
                </div><!-- /.box-header -->
                <!-- form start -->
                {!! Form::open(array('url' => '','method' => '', 'class' => 'form-horizontal', 'id' => 'pilgrim_registration',
                'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
                <div class="box-body">

                    <div class="form-group {{$errors->has('full_name_bangla') ? 'has-error' : ''}}">
                        {!! Form::label('full_name_bangla','Name in Bengali',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('full_name_bangla', $nidData->full_name_bangla ,['class'=>'form-control required','placeholder'=>'Full Name in Bengali']) !!}
                            {!! $errors->first('full_name_bangla','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('full_name_english') ? 'has-error' : ''}}">
                        {!! Form::label('full_name_english','Name in English',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('full_name_english',$nidData->full_name_english,['class'=>'form-control required','placeholder'=>'Full Name in English']) !!}
                            {!! $errors->first('full_name_english','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('father_name') ? 'has-error' : ''}}">
                        {!! Form::label('father_name',"Father's Name", ['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('father_name',$nidData->father_name,['class'=>'form-control required','placeholder'=>"Father's Name"]) !!}
                            {!! $errors->first('father_name','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('mother_name') ? 'has-error' : ''}}">
                        {!! Form::label('mother_name',"Mother's Name",['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('mother_name',$nidData->mother_name,['class'=>'form-control required','placeholder'=>"Mother's Name"]) !!}
                            {!! $errors->first('mother_name','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('occupation') ? 'has-error' : ''}}">
                        {!! Form::label('occupation','Occupation',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('occupation', [''=>'Select One','1'=>'Student', '4'=>'Doctor','4'=>'Engineering'], $nidData->occupation, ['class' => 'form-control required']) !!}
                            {!! $errors->first('occupation','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('birth_date') ? 'has-error' : ''}}">
                        {!! Form::label('birth_date','Date of Birth',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('birth_date', $nidData->birth_date, $attributes = array('class'=>'form-control required datepicker',
                            'placeholder'=>'Date of Birth','id'=>"birth_date", 'readonly' => "readonly")) !!}
                            {!! $errors->first('occupation','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('mobile') ? 'has-error' : ''}}">
                        {!! Form::label('mobile','Mobile Number',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('mobile',$nidData->mobile,['class'=>'form-control required','placeholder'=>'Mobile Number']) !!}
                            {!! $errors->first('mobile','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('village_ward') ? 'has-error' : ''}}">
                        {!! Form::label('village_ward','Address',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('village_ward',$nidData->village_ward,['class'=>'form-control required','placeholder'=>'Address']) !!}
                            {!! $errors->first('village_ward','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('police_station') ? 'has-error' : ''}}">
                        {!! Form::label('police_station','Police Station',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('police_station', [''=>'Select One','1'=>'Rampura', '4'=>'Kawranbazar','4'=>'Mohakhali'], $nidData->police_station, ['class' => 'form-control required']) !!}
                            {!! $errors->first('police_station','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('district') ? 'has-error' : ''}}">
                        {!! Form::label('district','District',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('district', [''=>'Select One','1'=>'Rampura', '4'=>'Kawranbazar','4'=>'Mohakhali'], $nidData->district, ['class' => 'form-control required']) !!}
                            {!! $errors->first('district','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('post_code') ? 'has-error' : ''}}">
                        {!! Form::label('post_code','Post Code',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('post_code',$nidData->post_code, ['class' => 'form-control required number','placeholder'=>'Post Code']) !!}
                            {!! $errors->first('post_code','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('national_id') ? 'has-error' : ''}}">
                        {!! Form::label('national_id','National ID',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('national_id',$nidData->national_id, ['class' => 'form-control required','placeholder'=>'National ID']) !!}
                            {!! $errors->first('national_id','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('gender') ? 'has-error' : ''}}">
                        {!! Form::label('gender','Gender',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('gender', [''=>'Select One','1'=>'Male', '2'=>'Female','3'=>'Other'], $nidData->gender, ['class' => 'form-control required']) !!}
                            {!! $errors->first('gender','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('marital_status') ? 'has-error' : ''}}">
                        {!! Form::label('marital_status','Marital Status',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('marital_status', [''=>'Select One','1'=>'Married', '2'=>'Unmarried','3'=>'Single'], $nidData->marital_status, ['class' => 'form-control required']) !!}
                            {!! $errors->first('marital_status','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                </div><!-- /.box-body -->

                <div class="box-footer">
                    <button type="reset" class="btn btn-default">Cancel</button>
                    @if(ACL::getAccsessRight('pilgrim','E'))
                    <button type="submit" class="btn btn-info pull-right">Edit</button>
                    @endif
                </div><!-- /.box-footer -->

                {!! Form::close() !!}<!-- /.form end -->
            </div><!-- /.box -->
        </div>
        <div class="col-md-6"></div>
    </div>
</section>

<script>

    $('#pilgrim_registration').find('input:not([type=checkbox],[type=from], [type=hidden]), button').each(function () {
        $(this).replaceWith("<span><b>" + this.value + "</b></span>");
    });
    $('#pilgrim_registration').find('textarea').each(function () {
        $(this).replaceWith("<span class=\"col-md-3\"><b>" + this.value + "</b></span>");
    });
    $("#pilgrim_registration").find('select').replaceWith(function () {
        var selectedText = $(this).find('option:selected').text();
        var selectedTextBold = "<b>" + selectedText + "</b>";
        return selectedTextBold;
    });

   $(document).ready(function () {
        $('.datepicker').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: (new Date()),
            minDate: '01/01/1956'
        });
    });

</script>