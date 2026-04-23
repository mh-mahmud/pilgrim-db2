@extends('layouts.admin')

@section('page_heading',trans('messages.package_view'))

@section('content')

<?php
$accessMode = ACL::getAccsessRight('package');
if (!ACL::isAllowed($accessMode, 'V'))
    die('no access right!');
?>

<style>
    .font-ok {font-weight: normal !important;}
    .line-smaller {line-height: 0.1 !important}
</style>

<section class="col-md-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.package_view')!!} </b>
        </div> <!-- /.panel-heading -->

        <div class="panel-body">
            {!! Form::open(array('url' => '','method' => '', 'class' => 'form-horizontal', 'id' => 'packagesViewForm', 'files' => 'true')) !!}
            <div class="col-md-12">

                <div class="col-md-12">
                    <h4><strong>প্যাকেজ সংক্রান্ত তথ্যাবলী</strong></h4>
                    <hr/>
                </div>

                <div class="box-body">
                    <div class="form-group col-md-12 {{$errors->has('sessions_id') ? 'has-error' : ''}}">
                        {!! Form::label('sessions_id','হিজরী: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-4">
                            {!! Form::select('sessions_id', $hajj_session, $package->sessions_id, ['class' => 'form-control required']) !!}
                            {!! $errors->first('sessions_id','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('caption') ? 'has-error' : ''}}">
                        {!! Form::label('caption','প্যাকেজের নাম: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-4">
                            {!! Form::text('caption',$package->caption, ['class'=>'form-control required input-sm bnEng','placeholder'=>'Enter Package Caption', 'data-rule-maxlength'=>'20']) !!}
                            {!! $errors->first('caption','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('duration') ? 'has-error' : ''}}">
                        {!! Form::label('duration','কত দিনের প্যকেজ: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-7">
                            <span class="col-md-2">
                                {!! Form::text('duration',$package->duration,['class'=>'form-control number required input-sm','placeholder'=>'Days',
                                'data-rule-maxlength'=>'11']) !!}
                            </span>
                            দিনের
                            {!! $errors->first('duration','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('flight_depart') ? 'has-error' : ''}}">
                        {!! Form::label('flight_depart','ফ্লাইটে যাওয়া: ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <div class="col-md-6">
                                <div class="panel panel-info line-smaller">
                                    <div class="panel-body">
                                        <label>{!! Form::radio('flight_depart_bd', 'Dhaka',  $package->flight_depart_bd  == 'Dhaka', ['class'=>' ']) !!} ঢাকা</label>
                                        &nbsp;&nbsp;
                                        <label>{!! Form::radio('flight_depart_bd', 'Chittagong',  $package->flight_depart_bd  == 'Chittagong', ['class'=>'']) !!} চট্টগ্রাম</label>
                                        &nbsp;&nbsp;
                                        <label>{!! Form::radio('flight_depart_bd', 'Sylhet',  $package->flight_depart_bd  == 'Sylhet', ['class'=>' ']) !!} সিলেট</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-1 text-center" style="padding-top: 20px;">
                                থেকে 
                            </div>
                            <div class="col-md-5">
                                <div class="panel panel-info line-smaller">
                                    <div class="panel-body">
                                        <label>{!! Form::radio('flight_depart_sa', 'Jeddah',  $package->flight_depart_sa  == 'Jeddah',['class'=>' ']) !!} জেদ্দা</label>
                                        &nbsp;&nbsp;
                                        <label>{!! Form::radio('flight_depart_sa', 'Medina',  $package->flight_depart_sa  == 'Medina', ['class'=>' ']) !!} মদীনা</label>
                                        {!! $errors->first('flight_depart_bd','<span class="help-block">:message</span>') !!}
                                        {!! $errors->first('flight_depart_sa','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('flight_return') ? 'has-error' : ''}}">
                        {!! Form::label('flight_return','ফ্লাইটে আসা: ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <div class="col-md-5">
                                <div class="panel panel-success line-smaller">
                                    <div class="panel-body">
                                        <label>{!! Form::radio('flight_return_sa', 'Jeddah',  $package->flight_return_sa  == 'Jeddah',['class'=>' ']) !!} জেদ্দা</label>
                                        &nbsp;&nbsp;
                                        <label>{!! Form::radio('flight_return_sa', 'Medina',  $package->flight_return_sa  == 'Medina', ['class'=>' ']) !!} মদীনা</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-1 text-center" style="padding-top: 20px;">
                                থেকে 
                            </div> 
                            <div class="col-md-6">
                                <div class="panel panel-success line-smaller">
                                    <div class="panel-body">
                                        <label>{!! Form::radio('flight_return_bd', 'Dhaka',  $package->flight_return_bd  == 'Dhaka',['class'=>' ']) !!} ঢাকা</label>
                                        &nbsp;&nbsp;
                                        <label>{!! Form::radio('flight_return_bd', 'Chittagong',  $package->flight_return_bd  == 'Chittagong', ['class'=>' ']) !!} চট্টগ্রাম</label>
                                        &nbsp;&nbsp;
                                        <label>{!! Form::radio('flight_return_bd', 'Sylhet',  $package->flight_return_bd  == 'Sylhet', ['class'=>' ']) !!} সিলেট</label>
                                        {!! $errors->first('flight_return_sa','<span class="help-block">:message</span>') !!}
                                        {!! $errors->first('flight_return_bd','<span class="help-block">:message</span>') !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('sacrifice') ? 'has-error' : ''}}">
                        {!! Form::label('sacrifice','কুরবানী: ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <label>{!! Form::radio('sacrifice', 'included',  $package->sacrifice  == 'included', ['class'=>' ']) !!} অন্তর্ভুক্ত</label>
                            &nbsp;&nbsp;
                            <label>{!! Form::radio('sacrifice', 'not_included',  $package->sacrifice  == 'not_included',  ['class'=>' ']) !!} অন্তর্ভুক্ত নয় </label>
                            {!! $errors->first('sacrifice','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('meal_in_mina') ? 'has-error' : ''}}">
                        {!! Form::label('meal_in_mina','মিনায় অবস্থাকালীন আহার: ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <label>{!! Form::radio('meal_in_mina', 'included',  $package->meal_in_mina  == 'included', ['class'=>' ']) !!} অন্তর্ভুক্ত</label>
                            &nbsp;&nbsp;
                            <label>{!! Form::radio('meal_in_mina', 'not_included',  $package->meal_in_mina  == 'not_included',  ['class'=>' ']) !!} অন্তর্ভুক্ত নয় </label>
                            {!! $errors->first('meal_in_mina','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('fitra') ? 'has-error' : ''}}">
                        {!! Form::label('fitra','মক্কার বাড়ি (ফিতরা): ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <label>
                                <input type="radio" name="fitra" value="yes" <?php echo $package->fitra == 'yes' ? 'checked="checked"' : ''; ?>/>
                                হ্যাঁ </label>
                            &nbsp;&nbsp;
                            <label>
                                <input type="radio" name="fitra" value="no" <?php echo $package->fitra == 'no' ? 'checked="checked"' : ''; ?>/>
                                না </label>
                            {!! $errors->first('fitra','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('guide') ? 'has-error' : ''}}">
                        {!! Form::label('guide','গাইড: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-7">
                            <div class="col-md-1">
                                সর্বোচ্চ
                            </div>
                            <div class="col-md-1 text-center">
                                {!! Form::text('guide',$package->guide,['class'=>'form-control number required input-sm','placeholder'=>'No.',
                                'data-rule-maxlength'=>'11']) !!}
                            </div>
                            <div class="col-md-3 text-left">
                                জনের জন্য
                            </div>
                            {!! $errors->first('guide','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('package_amount') ? 'has-error' : ''}}">
                        {!! Form::label('package_amount','নিবন্ধনের সময় ব্যাংকে প্রদেয় প্যাকেজ মূল্য: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-7">
                            <span class="col-md-4">
                                {!! Form::text('package_amount',$package->package_amount,['class'=>'form-control number  input-sm','placeholder'=>'Package Price', 
                                'data-rule-maxlength'=>'11']) !!}
                            </span> টাকা
                            {!! $errors->first('package_amount','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('package_value') ? 'has-error' : ''}}">
                        {!! Form::label('package_value','প্যাকেজ মূল্য: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-7">
                            <span class="col-md-4">
                                {!! Form::text('package_value',$package->package_value,['class'=>'form-control number  input-sm','placeholder'=>'Package Price', 
                                'data-rule-maxlength'=>'11']) !!}
                            </span> টাকা
                            {!! $errors->first('package_value','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <h4>মক্কায় প্রথম আবাসস্থল</h4>
                    <hr/>
                </div>

                <div class="box-body">
                    <div class="form-group col-md-12 {{$errors->has('mecca_house_1') ? 'has-error' : ''}}">
                        {!! Form::label('mecca_house_1','মক্কার (বাড়ি-১): ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <label>{!! Form::radio('mecca_house_1', 'hotel',  $package->mecca_house_1  == 'hotel', ['class'=>' ']) !!} হোটেল </label>
                            &nbsp;&nbsp;
                            <label>{!! Form::radio('mecca_house_1', 'house',  $package->mecca_house_1  == 'house',  ['class'=>' ']) !!} বাড়ি </label>
                            {!! $errors->first('mecca_house_1','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mec1_location') ? 'has-error' : ''}}">
                        {!! Form::label('mec1_location','এলাকা: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-4">
                            {!! Form::select('mec1_location', $mec_location, $package->mec1_location, ['class' => 'form-control required']) !!}
                            {!! $errors->first('mec1_location','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mec1_distance') ? 'has-error' : ''}}">
                        {!! Form::label('mec1_distance','হারাম শরীফ হতে বাড়ি / হোটেলের সর্বোচ্চ দূরত্ব: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-7">
                            <span class="col-md-4">
                                {!! Form::text('mec1_distance',$package->mec1_distance,['class'=>'form-control number required input-sm','placeholder'=>'In kilometers',
                                'data-rule-maxlength'=>'11']) !!}
                            </span> মিটার
                            {!! $errors->first('mec1_distance','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('mec1_meal') ? 'has-error' : ''}}">
                        {!! Form::label('mec1_meal','আহার: ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <label>{!! Form::checkbox('mec1_meal_br', '1', $package->mec1_meal_br  == '1',  ['class'=>' ']) !!} সকালের নাস্তা </label>
                            &nbsp;&nbsp;
                            <label>{!! Form::checkbox('mec1_meal_lu', '1', $package->mec1_meal_lu  == '1',  ['class'=>' ']) !!} দুপুরের খাবার </label>
                            &nbsp;&nbsp;
                            <label>{!! Form::checkbox('mec1_meal_di', '1', $package->mec1_meal_di  == '1',  ['class'=>' ']) !!} রাতের খাবার </label>
                            {!! $errors->first('mec1_meal','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                </div>

                <div id="mecca_2_div" class="<?php
                if ($package->fitra == 'no') {
                    echo 'hidden';
                };
                ?>">
                    <div class="col-md-12">
                        <h4>মক্কায় দ্বিতীয় আবাসস্থল</h4>
                        <hr/>
                    </div>

                    <div class="box-body">
                        <div class="form-group col-md-12 {{$errors->has('mecca_house_2') ? 'has-error' : ''}}">
                            {!! Form::label('mecca_house_2','মক্কার (বাড়ি-২): ',['class'=>'col-md-5  ']) !!}
                            <div class="col-md-7">
                                <label>{!! Form::radio('mecca_house_2', 'hotel',  $package->mecca_house_2  == 'hotel', ['class'=>'']) !!} হোটেল </label>
                                &nbsp;&nbsp;
                                <label>{!! Form::radio('mecca_house_2', 'house',  $package->mecca_house_2  == 'house',  ['class'=>'']) !!} বাড়ি </label>
                                {!! $errors->first('mecca_house_2','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>

                        <div class="form-group col-md-12 {{$errors->has('mec2_location') ? 'has-error' : ''}}">
                            {!! Form::label('mec2_location','এলাকা: ',['class'=>'col-md-5 ']) !!}
                            <div class="col-md-4">
                                {!! Form::select('mec2_location', $mec_location, $package->mec2_location, ['class' => 'form-control required']) !!}
                                {!! $errors->first('mec2_location','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>

                        <div class="form-group col-md-12 {{$errors->has('mec2_distance') ? 'has-error' : ''}}">
                            {!! Form::label('mec2_distance','হারাম শরীফ হতে বাড়ি / হোটেলের সর্বোচ্চ দূরত্ব: ',['class'=>'col-md-5 ']) !!}
                            <div class="col-md-7">
                                <span class="col-md-4">
                                    {!! Form::text('mec2_distance',$package->mec2_distance,['class'=>'form-control number  input-sm','placeholder'=>'In kilometers',
                                    'data-rule-maxlength'=>'11']) !!}
                                </span> মিটার
                                {!! $errors->first('mec2_distance','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>

                        <div class="form-group col-md-12 {{$errors->has('mec2_meal') ? 'has-error' : ''}}">
                            {!! Form::label('mec2_meal','আহার: ',['class'=>'col-md-5  ']) !!}
                            <div class="col-md-7">
                                <label>{!! Form::checkbox('mec2_meal_br', '1', $package->mec2_meal_br  == '1',  ['class'=>' ']) !!} সকালের নাস্তা </label>
                                &nbsp;&nbsp;
                                <label>{!! Form::checkbox('mec2_meal_lu', '1', $package->mec2_meal_lu  == '1',  ['class'=>' ']) !!} দুপুরের খাবার </label>
                                &nbsp;&nbsp;
                                <label>{!! Form::checkbox('mec2_meal_di', '1', $package->mec2_meal_di  == '1',  ['class'=>' ']) !!} রাতের খাবার </label>
                                {!! $errors->first('mec2_meal','<span class="help-block">:message</span>') !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <h4>মদীনায় আবাসস্থল</h4>
                    <hr/>
                </div>

                <div class="box-body">
                    <div class="form-group col-md-12 {{$errors->has('medina_house') ? 'has-error' : ''}}">
                        {!! Form::label('medina_house','মদীনার বাড়ির ধরন: ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <label>{!! Form::radio('medina_house', 'hotel',  $package->medina_house  == 'hotel',  ['class'=>' ']) !!} হোটেল </label>
                            &nbsp;&nbsp;
                            <label>{!! Form::radio('medina_house', 'house', $package->medina_house  == 'house',  ['class'=>'']) !!} বাড়ি </label>
                            {!! $errors->first('medina_house','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('med_distance') ? 'has-error' : ''}}">
                        {!! Form::label('med_distance','হারাম শরীফ হতে বাড়ি / হোটেলের সর্বোচ্চ দূরত্ব: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-7">
                            <span class="col-md-4">
                                {!! Form::text('med_distance',$package->med_distance,['class'=>'form-control number required input-sm','placeholder'=>'In kilometers',
                                'data-rule-maxlength'=>'11']) !!}
                            </span>মিটার
                            {!! $errors->first('med_distance','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('med_meal') ? 'has-error' : ''}}">
                        {!! Form::label('med_meal','আহার: ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <label>{!! Form::checkbox('med_meal_br', '1', $package->med_meal_br  == '1',  ['class'=>'']) !!} সকালের নাস্তা </label>
                            &nbsp;&nbsp;
                            <label>{!! Form::checkbox('med_meal_lu', '1', $package->med_meal_lu  == '1',  ['class'=>'']) !!} দুপুরের খাবার </label>
                            &nbsp;&nbsp;
                            <label>{!! Form::checkbox('med_meal_di', '1', $package->med_meal_di  == '1',  ['class'=>'']) !!} রাতের খাবার </label>
                            {!! $errors->first('med_meal','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('other_facilities') ? 'has-error' : ''}}">
                        {!! Form::label('other_facilities','অন্যান্য সুবিধাদি: ',['class'=>'col-md-5 ']) !!}
                        <div class="col-md-7">
                            {!! Form::textarea('other_facilities',$package->other_facilities,['class'=>'form-control input-sm bnEng','placeholder'=>'Other facilities in the Package',
                            'data-rule-maxlength'=>'255', 'size' => '10x3']) !!}
                            {!! $errors->first('other_facilities','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('state') ? 'has-error' : ''}}">
                        {!! Form::label('state','স্ট্যাটাস: ',['class'=>'col-md-5  ']) !!}
                        <div class="col-md-7">
                            <label>{!! Form::radio('state', 'inactive',  $package->state  == 'inactive', ['class'=>' ',]) !!} Inactive </label>
                            &nbsp;&nbsp;
                            <label>{!! Form::radio('state', 'published',  $package->state  == 'published',  ['class'=>' ']) !!} Published </label>
                            {!! $errors->first('state','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                </div>

                <div class="overlay" style="display: none;">
                    <i class="fa fa-refresh fa-spin"></i>
                </div>
            </div><!-- /.panel-body -->

            <div class="col-md-12">
                <span class="pull-left">
                    <a href="{{url('registration/package/list-packages')}}" id="closeBtn" class="btn btn-default"><i class="fa fa-times"></i> Close</a>
                </span>
                @if($logged_user_type == '1x101' || $logged_user_type == '3x305' || $logged_user_type == '12x432' || $logged_user_type == '12x431')
                <span class="pull-right">
                    @if(ACL::getAccsessRight('package','E'))
                    <a href="{{url('registration/package/edit-packages/'.Encryption::encodeId($package->id))}}" class="btn btn-primary">
                        <i class="glyphicon glyphicon-edit"></i> Edit</a>
                    @endif
                </span>
                @endif {{-- checking logged user is admin or MoRA  or Hajj agency admin or Hajj agency user---}}
            </div>

            {!! Form::close() !!}<!-- /.form end -->
        </div>
    </div>
</section>
@endsection

@section('footer-script')
<script>
    $(document).ready(function () {
        $("label").addClass('font-ok');
    });

    $('#packagesViewForm').find('input:not([type=checkbox], [type=radio], [type=hidden]), button').each(function () {
        $(this).replaceWith("<span>" + this.value + "</span>");
    });
    $('#packagesViewForm').find('textarea').each(function () {
        $(this).replaceWith("<span>" + this.value + "</span>");
    });
    $("#packagesViewForm").find('select').replaceWith(function () {
        var selectedText = $(this).find('option:selected').text();
        return selectedText;
    });
    $('#packagesViewForm').find('input[type=radio], input[type=checkbox]').each(function () {
        $(this).prop('disabled', true);
    });
</script>
@endsection <!--- footer script--->
