@extends('layouts.admin')

@section('page_heading',trans('messages.image_processing'))

@section('content')

    <div class="col-lg-12">

        {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
        {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

        <div class="panel panel-primary">
            <div class="panel-heading">
                {{--{!!trans('messages.group_form')!!}--}}
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                {!! Form::open(array('url' => 'support/start-image-processing','method' => 'post', 'class' => 'form-horizontal', 'id' => 'reset-user-log-form',
                'enctype' =>'multipart/form-data', 'files' => 'true')) !!}
                <div class="box-body">

                    <div class="form-group col-md-6">
                        <div class="col-md-6">
                        <a  href="{{ url('/dashboard') }}">
                            {!! Form::button('<i class="fa fa-times"></i> Close', array('type' => 'button', 'class' => 'btn btn-default')) !!}
                        </a>
                        </div>
                        <div class="col-md-6">
                        <button type="submit" class="btn btn-primary pull-right" name="start">
                            <i class="fa fa-refresh"></i> Start Processing</button>
                        </div>
                    </div>

                </div><!-- /.box-body -->

                <div class="col-md-12">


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

    </script>
@endsection <!--- footer script--->