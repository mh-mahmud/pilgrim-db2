@extends('layouts.admin')

@section("content")
    <?php
    $accessMode = ACL::getAccsessRight('user');
    if (!ACL::isAllowed($accessMode, 'V'))
        die('no access right!');
    ?>

    @if(Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif
    @if(Session::has('error'))
        <div class="alert alert-warning"> {{ Session::get('error') }}	</div>
    @endif

    <div class="panel panel-primary">

        <div class="panel-heading">
            <div> <strong>Change districts for {!! $userInfo->user_full_name !!} ({!! $userInfo->user_email !!})</strong></div>
        </div>

        {!! Form::open(array('url' => '/users/save-change-sb-districts/'.Encryption::encodeId($userInfo->id),'method' => 'post', 'class' => 'form-horizontal', 'id' => 'create_user_form',
        'enctype' =>'multipart/form-data', 'files' => 'true')) !!}

        <div class="panel-body">
            <div class="col-md-6">

                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger">
                        <ul>
                            <li>{{ $error }}</li>
                        </ul>
                    </div>
                @endforeach
                {{--Multiple Selection For SB Division office--}}
                <div class="form-group has-feedback {{ $errors->has('districts') ? 'has-error' : ''}}" id="sb_division_office">
                    <label  class="col-lg-3 text-left required-star"> জেলা</label>
                    <div class="col-lg-9">
                        {!! Form::select('districts[]', $districts, $sbDistricts, ['class'=>'form-control required', 'id'=>"district-multiple",'multiple'=>"multiple"]) !!}
                        @if($errors->first('districts'))
                            <span  class="control-label">
                        <em><i class="fa fa-times-circle-o"></i> {{ $errors->first('districts','') }}</em>
                    </span>
                        @endif
                    </div>
                </div>


            </div>

            <div class='clearfix'></div>
            <div class="form-group col-md-8">
                <div class="col-md-2">
                    <a href="{{url('users/lists')}}">
                        <button type="button" class="btn btn-block btn-default"><i class="fa fa-times"></i> <b>Close</b></button>
                    </a>
                </div>
                <div class="col-md-2 col-md-offset-6">
                    @if(ACL::getAccsessRight('user','A'))
                        <button type="submit" class="btn btn-block btn-primary" id="submit_btn" ><b>Save</b></button>
                    @endif
                </div>
            </div>

            <div class="clearfix"></div>
        </div> <!--/panel-body-->
        {{--<input type="hidden" name="_token" value="{{ csrf_token() }}">--}}
        {!! Form::close() !!}

    </div>

@endsection

@section('footer-script')

    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.devbridge-autocomplete/1.2.24/jquery.autocomplete.min.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
    <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

    <script>




    </script>
@endsection
