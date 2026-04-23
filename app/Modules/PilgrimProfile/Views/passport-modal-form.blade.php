<div class="modal-dialog modal-lg">
    <div class="modal-content">
        {!! Form::open(array('url' => "pilgrim/passport-update-request",'method' => 'post', 'class' => 'form-horizontal', 'id' => 'passport-update-request')) !!}
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
            <h4 class="modal-title" id="myModalLabel">Update Passport</h4>
        </div>

        <div class="modal-body">
            <input type="hidden" name="pilgrimId" id="pilgrimId" value=""/>
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-12">
                        <div class="row">
                            <div id="passportInfo">
                                <div class="col-md-12">
                                    <label  class="col-lg-2 text-left"> Passport No: </label>
                                    <div class="col-lg-4 passport_no">@if($passportInfo->passport_no){{$passportInfo->passport_no}}@else N/A @endif</div>
                                    <label  class="col-lg-2 text-left"> Issue date: </label>
                                    <div class="col-lg-4">@if($passportInfo->pass_issue_date){{$passportInfo->pass_issue_date}}@else N/A @endif</div>
                                </div>

                                <div class="col-md-12">
                                    <label  class="col-lg-2 text-left"> Exp date: </label>
                                    <div class="col-lg-4">@if($passportInfo->pass_exp_date){{$passportInfo->pass_exp_date}}@else N/A @endif</div>
                                    <label  class="col-lg-2 text-left">Issue place: </label>
                                    <div class="col-lg-4 pass_issue_place">@if($passportInfo->pass_issue_place){{$passportInfo->pass_issue_place}}@else N/A @endif</div>
                                </div>

                                <div class="col-md-12">
                                    <label  class="col-lg-2 text-left"> Passport type: </label>
                                    <div class="col-lg-4 pass_type">@if($passportInfo->pass_type){{$passportInfo->pass_type}}@else N/A @endif</div>
                                    <label  class="col-lg-2 text-left"> Post code: </label>
                                    <div class="col-lg-4 pass_post_code">@if($passportInfo->pass_post_code){{$passportInfo->pass_post_code}}@else N/A @endif</div>
                                </div>

                                <div class="col-md-12">
                                    <label  class="col-lg-2 text-left"> Village: </label>
                                    <div class="col-lg-4 pass_village">@if($passportInfo->pass_village){{$passportInfo->pass_village}}@else N/A @endif</div>
                                    <label  class="col-lg-2 text-left"> District: </label>
                                    <div class="col-lg-4 pass_district">@if($passportInfo->pass_district_name){{$passportInfo->pass_district_name}}@else N/A @endif</div>
                                </div>

                                <div class="col-md-12">
                                    <label  class="col-lg-2 text-left"> Thana: </label>
                                    <div class="col-lg-3 pass_thana">@if($passportInfo->pass_thana_name){{$passportInfo->pass_thana_name}}@else N/A @endif</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="well">
                            <div class="form-group">
                                {!! Form::label('pass_type','Passport Type',['class'=>'col-lg-2 text-left']) !!}
                                <div class="col-lg-3 {{$errors->has('pass_type') ? 'has-error': ''}}">
                                    {!! Form::select('pass_type', $passport_type, '', ['class' => 'form-control input-sm required']) !!}
                                    {!! $errors->first('pass_type','<span class="help-block">:message</span>') !!}
                                </div>
                                {!! Form::label('passport_no','Passport No.',['class'=>'col-lg-2 text-left']) !!}
                                <div class="col-md-3 {{$errors->has('passport_no') ? 'has-error': ''}}">
                                    {!! Form::text('passport_no','', ['data-rule-maxlength'=>'20',
                                    'class' => 'form-control input-sm required']) !!}
                                    {!! $errors->first('passport_no','<span class="help-block">:message</span>') !!}
                                    <p class="text-danger pss-error"></p>
                                </div>
                            </div>

                            <div class="form-group">
                                {!! Form::label('pass_issue_date','Date of Issue',['class'=>'col-lg-2 text-left']) !!}
                                <div class="col-lg-3 {{$errors->has('pass_issue_date') ? 'has-error': ''}}">
                                    <div class="pass_issue_date input-group date col-md-12">
                                        {!! Form::text('pass_issue_date',  '', ['class' => 'form-control  input-sm required']) !!}
                                        <span class="input-group-addon">
                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                    </span>
                                        {!! $errors->first('pass_issue_date','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                                {!! Form::label('pass_exp_date','Date of Expiry',['class'=>'col-lg-2 text-left']) !!}
                                <div class="col-md-3 {{$errors->has('pass_exp_date') ? 'has-error': ''}}">
                                    <div class="pass_exp_date2 input-group date col-md-12">
                                        {!! Form::text('pass_exp_date', '', ['class' => 'pass_exp_date2 form-control input-sm required']) !!}
                                        <span class="input-group-addon">
                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                    </span>
                                        {!! $errors->first('pass_exp_date','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                            </div>

                            <div class="form-group {{$errors->has('pass_issue_place') ? 'has-error': ''}}">
                                {!! Form::label('pass_issue_place','Place of Issuing Authority',['class'=>'col-lg-2 text-left']) !!}
                                <div class="col-md-3">
                                    {!! Form::text('pass_issue_place',  '', ['data-rule-maxlength'=>'40', 'class' => 'form-control input-sm required']) !!}
                                    {!! $errors->first('pass_issue_place','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>

                            <div class="col-md-12">
                                <br/>
                                <h5><b>স্থায়ী ঠিকানা (পাসপোর্ট অনুযায়ী):</b> </h5>
                                <hr/>
                            </div>

                            <div class="form-group">
                                {!! Form::label('pass_district','District',['class'=>'col-lg-2 text-left']) !!}
                                <div class="col-lg-3 {{$errors->has('pass_district') ? 'has-error': ''}}">
                                    {!! Form::select('pass_district', $district_eng, '', ['class' => 'form-control input-sm pass_district required']) !!}
                                    {!! $errors->first('pass_district','<span class="help-block">:message</span>') !!}
                                </div>
                                {!! Form::label('pass_thana','Police Station',['class'=>'col-lg-2 text-left']) !!}
                                <div class="col-lg-3 {{$errors->has('pass_thana') ? 'has-error': ''}}">
                                    {!! Form::select('pass_thana', [], '', ['class' => 'form-control input-sm police_station required' ,
                                       'placeholder'=>'নির্বাচন করুন','id'=>'pass_thana']) !!}
                                    {!! $errors->first('pass_thana','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                            <div class="form-group">
                                {!! Form::label('pass_village','Address',['class'=>'col-lg-2 text-left']) !!}
                                <div class="col-lg-3 {{$errors->has('pass_village') ? 'has-error': ''}}">
                                    {!! Form::text('pass_village','',['class'=>'form-control bnEng input-sm required',
                                    'placeholder'=>'Address  (Maximum 150 characters)', 'data-rule-maxlength'=>'150']) !!}
                                    {!! $errors->first('pass_village','<span class="help-block">:message</span>') !!}
                                </div>
                                {!! Form::label('pass_post_code','Post Code',['class'=>'col-lg-2 text-left']) !!}
                                <div class="col-lg-3 {{$errors->has('pass_post_code') ? 'has-error': ''}}">
                                    {!! Form::text('pass_post_code','', ['class' => 'form-control input-sm number required',
                                    'placeholder'=>'Post Code', 'data-rule-maxlength'=>'30']) !!}
                                    {!! $errors->first('pass_post_code','<span class="help-block">:message</span>') !!}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            @if(ACL::getAccsessRight('pilgrim','E'))
                <button type="submit" value="Done" class="btn btn-primary" id="passPortEdit">Update Request</button>
            @endif
        </div>
        {!! Form::close() !!}<!-- /.form end -->
    </div>
</div>