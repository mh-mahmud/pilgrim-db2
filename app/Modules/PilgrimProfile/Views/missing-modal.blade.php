<style>
    textarea{resize:none;}
</style>
<div class="modal fade" id="luggage_missing_modal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">
                    Luggage Detail
                    <span class="loading" style="display: none;">
                        {!! Html::image("assets/images/ajax-loader.gif", "Loading...") !!}
                    </span>
                </h4>
            </div>
            <div class="modal-body">
                {!! Form::open(['url' => '/pilgrim-profile/store-luggage-missing','method' => 'post','id' => 'missingForm'])!!}

                <div class="row">
                    <div class="col-sm-12 form-group">
                        {!! Form::label('remarks','Remarks:',['class'=>'col-sm-5']) !!}
                        <div class="col-sm-6" style="padding-left: 0px; padding-right: 0px;">
                            {!! Form::textarea('remarks', '',['class'=>'col-sm-6 form-control','id'=>'remarks']) !!}
                            {!! $errors->first('remarks','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <input type="hidden" name="pid" value="{{Encryption::encodeId($pilgrim->pid)}}">
                    <input type="hidden" name="pilgrim_id" value="{{Encryption::encodeId($pilgrim->id)}}">
                </div>
                <div class="msg"></div>
                {!! Form::close()!!}
                <div class="luggage-missing"></div>
                <div class="loading"><br/><span class="msg1 text-info"></span></div>
            </div>
            <div class="modal-footer">
                <div class="cs-error"></div>
                <button type="button" class="btn btn-primary submit_missing_data">Save</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="pilgrim_missing_modal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">
                    Pilgrim Lost/Missing
                    <span class="loading" style="display: none;">
                        {!! Html::image("assets/images/ajax-loader.gif", "Loading...") !!}
                    </span>
                </h4>
            </div>
            <div class="modal-body">
                {!! Form::open(['url' => '/pilgrim-profile/store-pilgrim-missing','method' => 'post','id' => 'missingPilgrimForm'])!!}

                <div class="row">
                    <div class="col-sm-12 form-group">
                        {!! Form::label('remarks','Remarks & Contact information:',['class'=>'col-sm-5']) !!}
                        <div class="col-sm-6" style="padding-left: 0px; padding-right: 0px;">
                            {!! Form::textarea('remarks', '',['class'=>'col-sm-6 form-control','id'=>'remarks1']) !!}
                            {!! $errors->first('remarks','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <input type="hidden" name="pid" value="{{Encryption::encodeId($pilgrim->pid)}}">
                    <input type="hidden" name="pilgrim_id" value="{{Encryption::encodeId($pilgrim->id)}}">
                </div>
                <div class="msg"></div>
                {!! Form::close()!!}
                <div class="luggage-missing"></div>
                <div class="loading"><br/><span class="msg1 text-info"></span></div>
            </div>
            <div class="modal-footer">
                <div class="cs-error"></div>
                <button type="button" class="btn btn-primary submit_pilgrim_missing">Save</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="sms_sending_modal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">
                    SMS
                    <span class="loading" style="display: none;">
                        {!! Html::image("assets/images/ajax-loader.gif", "Loading...") !!}
                    </span>
                </h4>
            </div>
            <div class="modal-body">
                {!! Form::open(['url' => '/pilgrim-profile/store-sms','method' => 'post','id' => 'smsForm'])!!}

                <div class="row">
                    <?php
                    $mobile = str_replace('+','',$pilgrim->mobile);
                    ?>
                    <div class="col-sm-12 form-group">
                        {!! Form::label('mobile','Mobile:',['class'=>'col-sm-5']) !!}
                        <div class="col-sm-6" style="padding-left: 0px; padding-right: 0px;">
                            {!! Form::text('mobile', $mobile,['class'=>'col-sm-6 form-control','id'=>'mobile']) !!}
                            {!! $errors->first('mobile','<span class="help-block">:mobile</span>') !!}
                        </div>
                    </div>
                    <div class="col-sm-12 form-group">
                        {!! Form::label('remarks3','Message:',['class'=>'col-sm-5']) !!}
                        <div class="col-sm-6" style="padding-left: 0px; padding-right: 0px;">
                            {!! Form::textarea('sms', '',['class'=>'col-sm-6 form-control','id'=>'sms','maxlength' => 160]) !!}
                            {!! $errors->first('sms','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <input type="hidden" name="pid" value="{{Encryption::encodeId($pilgrim->pid)}}">
                    <input type="hidden" name="pilgrim_id" value="{{Encryption::encodeId($pilgrim->id)}}">
                </div>
                <div class="msg"></div>
                {!! Form::close()!!}
                <div class="luggage-missing"></div>
                <div class="loading"><br/><span class="msg1 text-info"></span></div>
            </div>
            <div class="modal-footer">
                <div class="cs-error"></div>
                <button type="button" class="btn btn-primary submit_sms_data">Save</button>
            </div>
        </div>
    </div>
</div>