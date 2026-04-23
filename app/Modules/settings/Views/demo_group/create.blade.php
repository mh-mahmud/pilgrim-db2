@extends('layouts.admin')

@section('page_heading',trans('messages.demo_group_form'))

@section('content')
<?php $accessMode=ACL::getAccsessRight('settings');
if(!ACL::isAllowed($accessMode,'V')) die('no access right!');
?>
<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
           <b> {!!trans('messages.demo_group_form')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => '/settings/store-demo-group/'.$session,'method' => 'post', 'class' => 'form-horizontal', 'id' => 'agency-info',
             'role' => 'form')) !!}


            <div class="form-group col-md-12 {{$errors->has('name') ? 'has-error' : ''}}">
                {!! Form::label('name','Name: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::text('name', '', ['class'=>'form-control required']) !!}
                    {!! $errors->first('name','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="form-group col-md-12 {{$errors->has('listing_type') ? 'has-error' : ''}}">
                {!! Form::label('is_govt','Management: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    <label>{!! Form::radio('is_govt',  'Government',  null, ['class' => ' required area_type']) !!} Government  </label>&nbsp;&nbsp;
                    <label>{!! Form::radio('is_govt', 'Private', null, ['class' => 'required area_type']) !!} Private </label>&nbsp;&nbsp;

                    {!! $errors->first('is_govt','<span class="help-block">:message</span>') !!}
                </div>
            </div>



            <div class="form-group col-md-12 {{$errors->has('listing_type') ? 'has-error' : ''}}">
                {!! Form::label('listing_type','Listing Type: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    <label>{!! Form::radio('listing_type',  'primary',  null, ['class' => ' required area_type']) !!} Primary  </label>&nbsp;&nbsp;
                    <label>{!! Form::radio('listing_type', 'waiting', null, ['class' => 'required area_type']) !!} Waiting </label>&nbsp;&nbsp;
                    <label> {!! Form::radio('listing_type', 'blocked',  null, ['class' => 'required area_type']) !!} Blocked </label>

                    {!! $errors->first('listing_type','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('quota') ? 'has-error' : ''}}">
                {!! Form::label('quota','Quota: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::number('quota', '', ['class'=>'form-control required number']) !!}
                    {!! $errors->first('quota','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('sb-field-investigation') ? 'has-error' : ''}}">
                {!! Form::label('sb-field-investigation','SB Field Investigation: ',['class'=>'col-md-4']) !!}
                <div class="col-md-8">
                    <label>{!! Form::radio('sb_verification',  '1', 'true', ['class' => 'sb_field_inv required area_type']) !!} Yes  </label>&nbsp;&nbsp;
                    <label>{!! Form::radio('sb_verification', '0','false' , ['class' => 'sb_field_inv required area_type']) !!} No </label>&nbsp;&nbsp;
                    {!! $errors->first('sb-field-investigation','<span class="help-block">:message</span>') !!}
                </div>
            </div>

            <div class="for_sb_field_inv" style="display: none">
                <div class="form-group col-md-12 {{$errors->has('quota') ? 'has-error' : ''}}">
                    {!! Form::label('','SB status: ',['class'=>'col-md-4']) !!}
                    <div class="col-md-8">
                        @foreach($sb_status as $key => $value)
                            <label>
                                {!! Form::checkbox('sb_status_id[]', $key,'',['class'=>'sbstatus']) !!} {{$value}}</br>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="form-group col-md-12 {{$errors->has('is_registrable') ? 'has-error' : ''}}">
                {!! Form::label('is_registrable','Is Registrable: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    <label>{!! Form::radio('is_registrable',  '1',  '', ['class' => ' required area_type']) !!} Yes  </label>&nbsp;&nbsp;
                    <label>{!! Form::radio('is_registrable', '0','', ['class' => 'required area_type']) !!} No </label>&nbsp;&nbsp;
                    {!! $errors->first('is_registrable','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="form-group col-md-12 {{$errors->has('registration_start') ? 'has-error' : ''}}">
                {!! Form::label('registration_start','Registration Start: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::datetime('registration_start', '', ['class'=>'form-control required datetimepicker']) !!}
                    {!! $errors->first('registration_start','<span class="help-block">:message</span>') !!}
                </div>
            </div>
            <div class="form-group col-md-12 {{$errors->has('registration_end') ? 'has-error' : ''}}">
                {!! Form::label('registration_end','Registration End: ',['class'=>'col-md-4  required-star']) !!}
                <div class="col-md-8">
                    {!! Form::datetime('registration_end', '', ['class'=>'form-control required datetimepicker']) !!}
                    {!! $errors->first('registration_end','<span class="help-block">:message</span>') !!}
                </div>
            </div>




            <div class="col-md-12">
                <a href="{{ url('/settings/view-session/'.$session) }}">
                    {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                </a>

                @if(ACL::getAccsessRight('settings','A'))
                <button type="submit" class="btn btn-primary pull-right">
                    <i class="fa fa-chevron-circle-right"></i> Save</button>
                @endif
            </div><!-- /.box-footer -->

            {!! Form::close() !!}<!-- /.form end -->

            <div class="overlay" style="display: none;">
                <i class="fa fa-refresh fa-spin"></i>
            </div>
        </div><!-- /.box -->
    </div>
</div>

@endsection


@section('footer-script')

<script>
    var _token = $('input[name="_token"]').val();

    var age = -1;
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        $("#agency-info").validate({
            errorPlacement: function () {
                return false;
            }
        });

        $(document).on('click', '.sb_field_inv', function (e) {
            sb_field_inv =  $(this).val();
            if(sb_field_inv == 1){
                $('.for_sb_field_inv').show();
            }
            else{
                $( ".sbstatus" ).prop( "checked", false );
                $('.for_sb_field_inv').hide();
            }
        });

        // Date Time picker for Registration Start and End
        $('.datetimepicker').datetimepicker({
            viewMode: 'months',
            sideBySide: true,
            format:'YYYY-MM-DD HH:mm'
        });

    });
</script>
@endsection <!--- footer script--->