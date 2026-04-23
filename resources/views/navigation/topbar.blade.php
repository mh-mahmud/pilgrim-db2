<div class="navbar-header">
    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
    </button>
</div>
<!-- /.navbar-header -->
<div class="navbar-header">
    {!!  Html::image('assets/images/govt_logo.png','Logo',['width'=>50,'style'=>'margin: 0px 0 0 10px !important;']) !!}
</div>


<?php
    $branch_id = Auth::user()->bank_branch_id;
    $branch_name = DB::select("SELECT name FROM bank_branches WHERE id='".$branch_id."'");
?>

<div class="navbar-header header-caption">
    <b>{{trans('messages.app_title').Session::get('caption_name')}} {{ isset($branch_name[0]->name) ? '[ '.$branch_name[0]->name . ' ]'  : "" }}</b>
</div>

<div class="navbar-header header-caption">
    {{--<a href="{{ url('hmis/login') }}" type="button" class="btn btn-primary btn-sm">HMIS Login</a>--}}

</div>
<ul class="nav navbar-top-links navbar-right">

    <li class="dropdown">
        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
            <i class="fa fa-language fa-fw"></i> {!! App::getLocale()=='bn'?'Bangla':'English'!!} <i class="fa fa-caret-down"></i>
        </a>
        <ul class="dropdown-menu dropdown-tasks language">
            <li>
                <a href="{{ url('language/bn') }}">
                    <div>
                        <i class="fa fa-bold fa-fw"></i> Bangla
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ url('language/en') }}">
                    <div>
                        <i class="fa fa-tumblr fa-fw"></i> English

                    </div>
                </a>
            </li>
        </ul>
        <!-- /.dropdown-tasks -->
    </li>

    <li class="dropdown">
        <a class="dropdown-toggle" data-toggle="dropdown" href="#">

                <i class="fa fa-user "></i>
            {!! Auth::user()->user_full_name !!}  <i class="fa fa-caret-down"></i>
        </a>
        <ul class="dropdown-menu dropdown-user">
            @if(CommonFunction::canGoInHMIS())
                <li><a href="{{ url('hmis/login-request') }}" target="_blank"><i class="glyphicon glyphicon-new-window"></i> HMIS Login</a></li>
                <li class="divider"></li>
            @else
                <li class="divider"></li>
            @endif
            <li><a href="{{ url('users/profileinfo') }}"><i class="fa fa-user fa-fw"></i> User Profile</a>
            </li>
            <li><a href="{{ url('logout') }}"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
            </li>
        </ul>
        <!-- /.dropdown-user -->
    </li>
    <!-- /.dropdown -->


</ul>
<!-- /.navbar-top-links -->