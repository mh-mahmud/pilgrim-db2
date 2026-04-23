@if(!empty($getList))

    <div class="panel-heading">
        <div class="row">
            &nbsp;Group Member List
            @if(count($voucher_addable_pilgrim)>0)
                <a data-toggle="modal" data-target="#ProjectModal" href="{{ url('group/pre-reg-voucher-create/').'/'.Request::segment(3) }}" class="btn btn-primary pull-right" style="margin-right: 5px;" onclick="openMdoal('.addProjectModal', '#frmAddProject')">
                    <i class="glyphicon glyphicon-plus-sign"></i> Pre-Reg. Voucher Create
                </a>
                {{--<a data-toggle="modal" data-target="#ProjectModal" href="{{url('group/reg-voucher-create/').'/'.Request::segment(3)}}" class="btn btn-primary pull-right" style="margin-right: 5px;" onclick="openMdoal('.addProjectModal', '#frmAddProject')">--}}
                {{--<i class="glyphicon glyphicon-plus-sign"></i>  Reg. Voucher Create</a>--}}
            @endif

        </div>
    </div><!-- /.panel-heading -->

    <div class="panel-body">
        @foreach($getList as $row)
            <?php //dd($row);exit;?>
            @if(!empty($row->pilgrim_id))
                <div class="col-lg-4 col-md-6">
                    <div class="panel <?php echo ($group->leader_id==$row->pilgrim_id)?'panel-success':'panel-default';?>">
                        <div class="panel-heading">
                            <div class="row" style="min-height: 90px;">
                                <div class="col-xs-3">
                                    <?php
                                    $pilgrim_pic = CommonFunction::getPicture('pilgrim', $row->pilgrim_id);
                                    ?>
                                    <img src="{{ $pilgrim_pic }}" class=" img-responsive"  alt="Pilgrim Picture" id="pilgrim_pic" />
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="text-left">
                                        {!! $row->pilgrim_name !!} &nbsp;<?php echo ($group->leader_id==$row->pilgrim_id)?'(Leader)':'';?> </br>
                                        <b>Date of Birth:  </b>
                                        @if(isset($row->pilgrim_dob))
                                            {!! CommonFunction::changeDateFormat($row->pilgrim_dob); !!}
                                        @endif
                                        <br/>
                                        <b>Tracking No: </b> {{ $row->tracking_no}} </br>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        $encoded_pilgrim_id = \App\Libraries\Encryption::encodeId($row->pilgrim_id);
                        ?>
                        <div class="panel-footer">
                            <a href="{{url('/pilgrim-profile/'.$encoded_pilgrim_id)}}">
                                <span class="pull-left">{!!trans('messages.details')!!}</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </a>
                        </div>
                    </div>
                    <div class="clearfix"><br/></div>
                </div>
            @endif
        @endforeach
    </div> <!-- /.panel-body -->
@endif