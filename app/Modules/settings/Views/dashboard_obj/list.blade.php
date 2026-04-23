@extends('layouts.admin')

@section('page_heading',trans('messages.dash_obj_list'))

@section('content')

<?php
$accessMode = ACL::getAccsessRight('settings');
if (!ACL::isAllowed($accessMode, 'V'))
    die('no access right!');
?>

<section class="col-md-12">
    <div class="panel panel-primary">
        <div class="panel-heading">
            @if(ACL::getAccsessRight('settings','A'))
            <a class="" href="{{ url('/settings/create-dash-obj') }}">
                {!! Form::button('<i class="fa fa-plus"></i> '.trans('messages.new_dash_obj'), array('type' => 'button', 'class' => 'btn btn-info')) !!}
            </a>
            @endif
        </div><!-- /.panel-heading -->
        <div class="panel-body">
            {!! Session::has('success') ? '<div class="alert alert-success alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("success") .'</div>' : '' !!}
            {!! Session::has('error') ? '<div class="alert alert-danger alert-dismissible"><button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>'. Session::get("error") .'</div>' : '' !!}

            <div class="table-responsive">
                <table id="list" class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Dashboard Object Title</th>
                            <th>Caption</th>
                            <th>Object Type</th>
                            <th>User Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    
                    @if(!empty($getList))
                    <tbody>
                        @foreach($getList as $item)
                        <tr>
                            <td> {{ $item->db_obj_title }} </td>
                            <td> {{ $item->db_obj_caption }} </td>
                            <td> {{ $item->db_obj_type }} </td>
                            <td> {{ $item->db_user_type }} </td>
                            <td>                                
                                @if(ACL::getAccsessRight('settings','V'))
                                <a href="{!! url('settings/edit-dash-obj/'. Encryption::encodeId($item->id)) !!}" class="btn btn-xs btn-primary">
                                    <i class="fa fa-folder-open-o"></i> Open
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    @endif
                    
                </table>
            </div> <!-- /.table-responsive -->
        </div> <!-- /.panel-body -->
    </div><!-- /.panel -->

</section>

@endsection

@section('footer-script')

@endsection
