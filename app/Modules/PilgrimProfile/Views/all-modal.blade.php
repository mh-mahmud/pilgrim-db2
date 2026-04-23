
<div class="modal fade" id="will_not_perform_modal" role="dialog">
    <?php if($pilgrim->will_not_perform == 0){ ?>
    <div class="modal-dialog">
        {!! Form::open(array('url' => "pilgrim/will-not-perform-hajj/".\App\Libraries\Encryption::encodeId($pilgrim->id),'method' => 'post', 'class' => 'form-horizontal form')) !!}

        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">
                    Will not perform Hajj
                </h4>
            </div>
            <div class="modal-body">
                <div class="panel panel-info-">
                    <div class="panel-body">
                        <div class="form-group">
                            <?php
                            $reasons = [
                                    '' => 'Select one',
                                    'Death' => 'Death',
                                    'Serious ill' => 'Serious illness',
                                    'Others' => 'Others'
                            ];
                            ?>
                            {!! Form::label('reason','Reason of not perform to hajj: ',['class'=>'col-md-6 text-left']) !!}
                            <div class="col-md-6 {{$errors->has('reason') ? 'has-error': ''}}">
                                {!! Form::select('reason', $reasons, '', ['class' => 'form-control input-sm required']) !!}
                                {!! $errors->first('reason','<span class="help-block">:message</span>') !!}
                                <br>
                                <span class="alert-warning">NOTE: হজ যাত্রী পরিবর্তন করার জন্য আপনাকে অবশ্যই Reason এর স্থানে Death অথবা Serious Illness সিলেক্ট করতে হবে। Others অপশন সিলেক্ট করা হলে আপনি হজ যাত্রী পরিবর্তন করার জন্য আবেদন করতে পারবেন না।</span>
                            </div>
                        </div>
                        <div class="form-group">
                            {!! Form::label('will_not_perform','Agreement ',['class'=>'col-md-6 text-left']) !!}
                            <div class="col-md-6 {{$errors->has('will_not_perform') ? 'has-error': ''}}">
                                {!! Form::checkbox('will_not_perform', 1, true, ['class' => 'form-control input-sm required']) !!}
                                {!! $errors->first('will_not_perform','<span class="help-block">:message</span>') !!}
                                <p class="text-danger pss-error"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" value="Done" class="btn btn-primary" id="passPortEdit">Submit Request</button>
            </div>
        </div>
        {!! Form::close() !!}<!-- /.form end -->
    </div>
    <?php } ?>
</div>


