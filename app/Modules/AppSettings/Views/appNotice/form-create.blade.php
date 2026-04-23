@extends('layouts.admin')

@section('page_heading',trans('messages.App_information'))

@section('content')
<style>
    .font-ok {font-weight: normal !important;}
</style>

<div class="col-lg-12">

    {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
    {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

    <div class="panel panel-primary">
        <div class="panel-heading">
            <b> {!!trans('messages.App_information')!!} </b>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            {!! Form::open(array('url' => 'app-information/store-app-information','method' => 'post', 'class' => 'form-horizontal', 'id' => '',
            'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
            <div class="col-md-12">

                <div class="col-md-12">
                    <h4>Information Create</h4>
                    <hr/>
                </div>
                <div class="box-body">
                    <div class="form-group col-md-12 {{$errors->has('caption') ? 'has-error' : ''}}">
                        {!! Form::label('info_category','Category: ',['class'=>'font-ok col-md-4 font-ok required-star']) !!}
                        <div class="col-md-6">
                            {!! Form::select('info_category',$info_categories,'',['class'=>'form-control required input-sm']) !!}
                            {!! $errors->first('info_category','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <div class="form-group col-md-12 {{$errors->has('caption') ? 'has-error' : ''}}">
                        {!! Form::label('title_en','Title (English): ',['class'=>'font-ok col-md-4 font-ok required-star']) !!}
                        <div class="col-md-6">
                            {!! Form::text('title_en',null,['class'=>'form-control required input-sm bnEng','placeholder'=>'Enter Title(English)']) !!}
                            {!! $errors->first('title_en','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>
                    <div class="form-group col-md-12 {{$errors->has('caption') ? 'has-error' : ''}}">
                        {!! Form::label('title_bn','Title(Bengali): ',['class'=>'font-ok col-md-4 font-ok required-star']) !!}
                        <div class="col-md-6">
                            {!! Form::text('title_bn',null,['class'=>'form-control required input-sm bnEng','placeholder'=>'Enter Title(Bengali)']) !!}
                            {!! $errors->first('title_bn','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('details') ? 'has-error' : ''}}">
                        {!! Form::label('details_en','Details(English): ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-6">
                            <textarea class="form-control required wysihtml5-editor-en" name="details_en" cols="10" rows="5" placeholder="Enter Details(English)" id="db_obj_para1" style="margin: 0px -0.296875px 0px 0px; width: 440px; height: 114px;"> </textarea>
                            {!! $errors->first('details_en','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>

                    <div class="form-group col-md-12 {{$errors->has('details') ? 'has-error' : ''}}">
                        {!! Form::label('details_bn','Details(Bengali): ',['class'=>'col-md-4 font-ok required-star']) !!}
                        <div class="col-md-6">
                            <textarea class="form-control required wysihtml5-editor-bn" name="details_bn" cols="10" rows="5" placeholder="Enter Details(Bengali)" id="db_obj_para1" style="margin: 0px -0.296875px 0px 0px; width: 440px; height: 114px;"> </textarea>
                            {!! $errors->first('details_bn','<span class="help-block">:message</span>') !!}
                        </div>
                    </div>





                <div class="col-md-12">
                    <a href="{{ url('app-information/list') }}">

                        {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                    </a>
                    <button type="submit" class="btn btn-primary pull-right next">
                        <i class="fa fa-chevron-circle-right"></i>Save</button>
                </div><!-- /.box-footer -->

                {!! Form::close() !!}<!-- /.form end -->

                <div class="overlay" style="display: none;">
                    <i class="fa fa-refresh fa-spin"></i>
                </div>
            </div><!-- /.box -->
        </div>
    </div>
</div>
@endsection


@section('footer-script')
<link rel="stylesheet" href="{{ asset("assets/stylesheets/bootstrap3-wysihtml5.min.css") }}">
<script src="{{ asset("assets/scripts/bootstrap3-wysihtml5.all.min.js") }}" type="text/javascript"></script>
<script>
    $(document).ready(function () {

        $('.datepicker').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: (new Date()),
            minDate: '01/01/1970'
        });
        
        var today = new Date();
        var yyyy = today.getFullYear();
        $('.datepicker_future').datetimepicker({
            viewMode: 'years',
            format: 'DD-MMM-YYYY',
            maxDate: '01/01/' + (yyyy + 5),
            minDate: (new Date())
        });

        $("#monazzemForm").validate({
            errorPlacement: function () {
                return false;
            }
        });

        $('input:radio[name="fitra"]').click(function (e) {
//        e.preventDefault();
            if (this.checked && this.value == 'yes') {
                $('#mecca_2_div').removeClass('hidden');
                $('#mecca_house_2').addClass('required');
                $('#mec2_distance').addClass('required');
                $('#mec2_max_pilgrim').addClass('required');
            }
            else {
                $('#mecca_2_div').addClass('hidden');
                $('#mecca_house_2').removeClass('required');
                $('#mec2_distance').removeClass('required');
                $('#mec2_max_pilgrim').removeClass('required');
            }
        });
        $('input:radio[name="fitra"]').trigger('click');
    });

    $("#monazzem_passport").blur(function () {
        var passport_no = $(this).val().trim();
        var enc_pilgrim_id = '<?php // echo $id;    ?>';
        if (passport_no != '') {
            $(this).after('<span class="loading_data">Loading...</span>');
            var self = $(this);
            if (passport_no.match('^[A-Z]{2}[0-9]{7}$') && passport_no.length == 9) {
                $.ajax({
                    type: "GET",
                    url: "<?php echo url(); ?>/App_noice/check-passport_no",
                    data: {passport_no: passport_no,
//                    enc_pilgrim_id: enc_pilgrim_id
                    },
                    success: function (res) {
                        if (res > 0) {
                            $('.btn-primary').attr("disabled", true);
                            $('.pss-error').html('The passport no has already been taken.');
                        } else {
                            $('.btn-primary').attr("disabled", false);
                            $('.pss-error').html('');
                        }
                        self.next().hide();
                    }
                });
            } else {
                self.next().hide();
                $('.pss-error').html('Valid passport number required!');
                $('.btn-primary').attr("disabled", true);
            }
        }
    }
    );
    $(function () {
        $(".wysihtml5-editor-en").wysihtml5();
    });
    $(function () {
        $(".wysihtml5-editor-bn").wysihtml5();
    });
</script>
<style>
    input[type=radio] .error,  input[type=checkbox] .error{
        outline: 1px solid red
    }
</style>
@endsection <!--- footer script--->