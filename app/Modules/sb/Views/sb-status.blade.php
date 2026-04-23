@extends('layouts.admin')

@section('page_heading',trans('messages.sb_report'))

@section('content')
<?php $accessMode=ACL::getAccsessRight('sb');
if(!ACL::isAllowed($accessMode,'RU')) die('no access right!');
?>
    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        <div class="panel panel-info">
            <div class="panel-heading">
                {!!trans('messages.new_sb_report')!!}
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">

                <div class="box box-primary">

                </div>
            </div>
            <!-- tracking searching part end here-->
            <!-- Tracking table starting-->
            @if(!empty($pilgrim_info))
                <section class="content">
                    <div class="row">
                        <div class="col-md-3">
                            {{-- Html::image("assets/images/profile.jpg", "Picture",['class'=>'profile-user-img img-responsive img-circle']) --}}
                            {!! '<img src="' . $pilgrim_pic . '" class="profile-user-img img-responsive img-circle"  alt="Pilgrim Picture" id="uploaded_pic"  width="200" />' !!}
                            <br/><p class="text-center">Tracking No: <strong class="text-primary ">{!!$pilgrim_info->tracking_no!!}</strong></p>

                        </div>
                        <div class="col-md-5">
                            <dl class="dl-horizontal">
                                <dt>Tracking ID :</dt>
                                <dd>{!!$pilgrim_info->tracking_no!!}</dd>
                                <dt>Full Name :</dt>
                                <dd>{!!$pilgrim_info->full_name_english!!}</dd>
                                <dt>Bangla :</dt>
                                <dd>{!!$pilgrim_info->full_name_bangla!!}</dd>
                                <dt>Father Name :</dt>
                                <dd>{!!$pilgrim_info->father_name!!}</dd>
                                <dt>Mother Name :</dt>
                                <dd>{!!$pilgrim_info->mother_name!!}</dd>
                                <dt>Occupation :</dt>
                                <dd>{!!$pilgrim_info->occupation!!}</dd>
                                <dt>Date of Birth :</dt>
                                <dd>{!!$pilgrim_info->birth_date!!}</dd>
                                <dt>Mobile :</dt>
                                <dd>{!!$pilgrim_info->mobile!!}</dd>
                                @if($pilgrim_info->passport_no)
                                    <dt>Passport No. :</dt>
                                    <dd>{!!$pilgrim_info->passport_no!!}</dd>
                                @endif
                                @if($pilgrim_info->district)
                                    <dt>Address :</dt>
                                    <dd>{!!$pilgrim_info->village_ward!!}, {!! $pilgrim_info->police_station!!}</dd>
                                    <dd>{!! $pilgrim_info->district !!}-{!! $pilgrim_info->post_code !!}</dd>
                                @endif
                                @if($pilgrim_info->birth_certificate)
                                    <dt>Birth Certificate ID :</dt>
                                    <dd>{!! $pilgrim_info->birth_certificate !!}</dd>
                                @endif
                                @if($pilgrim_info->national_id)
                                    <dt>National ID :</dt>
                                    <dd>{!! $pilgrim_info->national_id !!}</dd>
                                @endif
                                <dt>Gender :</dt>
                                <dd>{!! $pilgrim_info->gender !!}</dd>
                                <dt>Marital Status :</dt>
                                <dd>{!!$pilgrim_info->marital_status!!}</dd>
                            </dl>
                        </div><!-- /.box-body -->
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            @if($pilgrim_info->sb_status==0)
                                <div class="panel panel-default">
                                    {!! Form::open(['url' => 'sb/submit-sb-report/','method' => 'post','id' => 'nid-info'])!!}
                                    <div class="panel-body">
                                        {{--<div class="col-md-6">--}}
                                            <div class="form-group {{$errors->has('sb_status') ? 'has-error' : ''}}">
                                                <label>Select Status: </label>
                                                {!! Form::select('sb_status',$sb_status,'', ['class'=>'form-control']) !!}
                                                {!! $errors->first('sb_status','<span class="help-block">:message</span>') !!}
                                            </div>
                                            <div class="form-group {{$errors->has('reference') ? 'has-error' : ''}}">
                                                <label>Investigation Ref. No.</label>
                                                {!! Form::text('reference','',['class'=>'form-control']) !!}
                                                {!! $errors->first('reference','<span class="help-block">:message</span>') !!}
                                            </div>
                                            <div class="form-group">
                                                <label>Comments</label>
                                                {!! Form::textarea('details','',['class'=>'form-control','rows'=>3]) !!}
                                            </div>
                                        {{--</div>--}}

                                        <div class="panel-footer">
                                            {!! Form::hidden('tracking_no', Encryption::encodeId($pilgrim_info->tracking_no)) !!}
                                            {!! Form::hidden('pilgrim_id', Encryption::encodeId($pilgrim_info->id)) !!}

                                            <div class="pull-left">
                                                <?php
                                                $url = 'pilgrim-profile/'.Encryption::encodeId($pilgrim_info->id);
                                                ?>
                                                <a href="{{url($url)}}" id="closeBtn" class="btn btn-default"><i class="fa fa-times"></i> Close</a>
                                            </div>

                                            <div class="pull-right">
                                                @if(ACL::getAccsessRight('sb','RU'))
                                                <button name="report_type" value="send" type="submit" class="btn btn-success btn-default ">
                                                    <i class="fa fa-send"></i> Send
                                                </button>
                                                <button name="report_type" value="save_as_draft" type="submit" class="btn btn-warning btn-default">
                                                    <i class="fa fa-draft"></i> Save as Draft
                                                </button>
                                                @endif
                                            </div>

                                        </div>
                                        {!! Form::close()!!}
                                    </div>
                                    {{--</div>--}}
                                </div>
                            @endif
                        </div>
                </section>
            @endif
        </div>   <!-- /.row -->
    </div>   <!-- /.row -->
@endsection
