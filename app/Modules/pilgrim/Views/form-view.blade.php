
                {!! Form::open(array('url' => '','method' => '', 'class' => 'form-horizontal', 'id' => 'pilgrim_registration',
                'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
                <div class="box-body">

                    <div class="form-group {{$errors->has('full_name_bangla') ? 'has-error' : ''}}">
                        {!! Form::label('full_name_bangla','Name in Bengali',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('full_name_bangla', $pilgrim_user->full_name_bangla ,['class'=>'form-control required','placeholder'=>'Full Name in Bengali']) !!}
                            {!! $errors->first('full_name_bangla','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('full_name_english') ? 'has-error' : ''}}">
                        {!! Form::label('full_name_english','Name in English',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('full_name_english',$pilgrim_user->full_name_english,['class'=>'form-control required','placeholder'=>'Full Name in English']) !!}
                            {!! $errors->first('full_name_english','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('father_name') ? 'has-error' : ''}}">
                        {!! Form::label('father_name',"Father's Name",['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('father_name',$pilgrim_user->father_name,['class'=>'form-control required','placeholder'=>"Father's Name"]) !!}
                            {!! $errors->first('father_name','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('mother_name') ? 'has-error' : ''}}">
                        {!! Form::label('mother_name',"Mother's Name",['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('mother_name',$pilgrim_user->mother_name,['class'=>'form-control required','placeholder'=>"Mother's Name"]) !!}
                            {!! $errors->first('mother_name','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('occupation') ? 'has-error' : ''}}">
                        {!! Form::label('occupation','Occupation',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('occupation', $occupations, $pilgrim_user->occupation, ['class' => 'form-control required']) !!}
                            {!! $errors->first('occupation','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('birth_date') ? 'has-error' : ''}}">
                        {!! Form::label('birth_date','Date of Birth',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('birth_date', $pilgrim_user->birth_date, $attributes = array('class'=>'form-control required datepicker',
                            'placeholder'=>'Date of Birth','id'=>"birth_date", 'readonly' => "readonly")) !!}
                            {!! $errors->first('occupation','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('mobile') ? 'has-error' : ''}}">
                        {!! Form::label('mobile','Mobile Number',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('mobile',$pilgrim_user->mobile,['class'=>'form-control required','placeholder'=>'Mobile Number']) !!}
                            {!! $errors->first('mobile','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('passport_no') ? 'has-error' : ''}}">
                        {!! Form::label('passport_no','Passport No.',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('passport_no',$pilgrim_user->passport_no,['class'=>'form-control required','placeholder'=>'Passport No.']) !!}
                            {!! $errors->first('passport_no','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('village_ward') ? 'has-error' : ''}}">
                        {!! Form::label('village_ward','Address',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('village_ward',$pilgrim_user->village_ward,['class'=>'form-control required','placeholder'=>'Address']) !!}
                            {!! $errors->first('village_ward','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('police_station') ? 'has-error' : ''}}">
                        {!! Form::label('police_station','Police Station',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('police_station', [''=>'Select One','1'=>'Rampura', '4'=>'Kawranbazar','4'=>'Mohakhali'], $pilgrim_user->police_station, ['class' => 'form-control required']) !!}
                            {!! $errors->first('police_station','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('district') ? 'has-error' : ''}}">
                        {!! Form::label('district','District',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('district', [''=>'Select One','1'=>'Rampura', '4'=>'Kawranbazar','4'=>'Mohakhali'], $pilgrim_user->district, ['class' => 'form-control required']) !!}
                            {!! $errors->first('district','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('post_code') ? 'has-error' : ''}}">
                        {!! Form::label('post_code','Post Code',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('post_code',$pilgrim_user->post_code, ['class' => 'form-control required number','placeholder'=>'Post Code']) !!}
                            {!! $errors->first('post_code','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('national_id') ? 'has-error' : ''}}">
                        {!! Form::label('national_id','National ID',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('national_id',$pilgrim_user->national_id, ['class' => 'form-control required','placeholder'=>'National ID']) !!}
                            {!! $errors->first('national_id','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('gender') ? 'has-error' : ''}}">
                        {!! Form::label('gender','Gender',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('gender', [''=>'Select One','1'=>'Male', '2'=>'Female','3'=>'Other'], $pilgrim_user->gender, ['class' => 'form-control required']) !!}
                            {!! $errors->first('gender','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('marital_status') ? 'has-error' : ''}}">
                        {!! Form::label('marital_status','Marital Status',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('marital_status', [''=>'Select One','1'=>'Married', '2'=>'Unmarried','3'=>'Single'], $pilgrim_user->marital_status, ['class' => 'form-control required']) !!}
                            {!! $errors->first('marital_status','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('dependent_id') ? 'has-error' : ''}}">
                        {!! Form::label('dependent_id','Dependent ID',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::select('dependent_id', [''=>'Select One','1'=>'1', '2'=>'2','3'=>'3'], $pilgrim_user->dependent_id, ['class' => 'form-control required']) !!}
                            {!! $errors->first('dependent_id','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('e_tin') ? 'has-error' : ''}}">
                        {!! Form::label('e_tin','E-TIN',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::text('e_tin',$pilgrim_user->e_tin, ['class' => ' form-control required','placeholder'=>'E-TIN']) !!}
                            {!! $errors->first('e_tin','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group {{$errors->has('birth_certificate') ? 'has-error' : ''}}">
                        {!! Form::label('birth_certificate','Birth Reg Certificate',['class'=>'col-sm-4 control-label']) !!}
                        <div class="col-sm-8">
                            {!! Form::file('birth_certificate', $value = null, $attributes = array('class'=>'',
                            'id'=>"birth_certificate")) !!}
                            {!! $errors->first('birth_certificate','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <?php $file_url = url() . '/pilgrims/upload/' . $pilgrim_user->birth_certificate; ?><br />
                    <div class="form-group col-sm-12">
                        <object  width="450" height="300" data="<?php //echo $file_url; ?>"></object>
                    </div>
                </div><!-- /.box-body -->

                <div class="box-footer">
                    <button type="button" class="btn btn-default">Cancel</button>
                    @if(ACL::getAccsessRight('pilgrim','E'))
                         <button type="button" class="btn btn-info pull-right">Edit</button>
                    @endif
                </div><!-- /.box-footer -->

                {!! Form::close() !!}<!-- /.form end -->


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