<?php
$user_type = Auth::user()->user_type;
$type = explode('x', $user_type);
?>
@if(Auth::user()->user_status='active')
<div class="navbar-default sidebar" role="navigation">
    <div class="sidebar-nav navbar-collapse">
        <ul class="nav" id="side-menu">
            <br />
            @if(Session::get('APP_MODE')<80)
            <span class="text-danger">Connected to Test Server</span>
            @endif
            <br/>
            @if(Session::get('DB_MODE')!='PRODUCTION')
            <span class="text-danger">{{ Session::get('mysql_access') }} Connected {{ Session::get('DB_MODE') }} Database </span>
            @endif

            <li class="{{ (Request::is('/dashboard') ? 'active' : '') }}">
                <a href="{{ url ('/dashboard') }}"><i class="fa fa-dashboard fa-fw"></i>
                    <!--Dashboard-->{!!trans('messages.dashboard')!!}
                </a>
            </li>
            @if(Auth::user()->is_approved == 1)


            @if($user_type == '2x202' || $type[0] == 4)
            <li class="{{ (Request::is('/hmis') ? 'active' : '') }}">
                <a href=""><i class="fa fa-file-powerpoint-o  fa-fw"></i>
                    <!--Settings--> {!!trans('messages.passport_management')!!}
                    <span class="fa arrow"></span></a>

                <ul class="nav nav-second-level">
                    <li class="{{ (Request::is('passport-management/receive-list') ? 'active' : '') }}">
                        <a href="{{ url ('passport-management/receive-list') }}"><i class="fa  fa-hand-o-right"></i>
                            {!!trans('messages.passport_receive')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('passport-management/return-list') ? 'active' : '') }}">
                        <a href="{{ url ('passport-management/return-list') }}"><i class="fa fa-hand-o-left"></i>
                            {!!trans('messages.passport_return')!!}
                        </a>
                    </li>
                </ul>
            </li>
            @endif {{--  cheking type 2 and  --}}
            

            {{-- 3x301, 3x302 are For Hajj Office admin and user, 3x304 is HAAB, 3x305 is MoRA--}}
            @if($user_type == '3x301' OR $user_type == '3x302' OR $user_type == '3x304' OR $user_type == '3x305' OR $user_type == '1x101' OR $user_type == '6x601' OR $user_type == '6x602')
            <li class="{{ (Request::is('/agency/') ? 'active' : '') }}">
                <a href="{{ url ('/agency/agency-list') }}"><i class="fa fa-bank fa-fw"></i>
                    {!!trans('messages.hajj_agency')!!}
                </a>
            </li>
            @endif

            @if($type[0] == 10 || $type[0] == 12 || $type[0] == 4)  {{-- 12 is For Hajj Agency, 10 UNO,DC,UDC etc type users --}}
            <li class="{{ (Request::is('/pilgrim') ? 'active' : '') }}">
                <a href="{{ url ('/pilgrim') }}"><i class="fa fa-empire fa-fw"></i>
                    <!--Settings--> {!!trans('messages.pilgrim_pre_reg')!!}
                    <span class="fa arrow"></span></a>

                <ul class="nav nav-second-level">
                    <li class="{{ (Request::is('/pilgrim') ? 'active' : '') }}">
                        <a href="{{ url ('/pilgrim') }}"><i class="fa  fa-space-shuttle fa-fw"></i>
                            {!!trans('messages.pre_registered')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/pilgrim/nid-list') ? 'active' : '') }}">
                        <a href="{{ url ('/pilgrim/nid-list') }}"><i class="fa fa-file-text fa-fw"></i>
                            {!!trans('messages.nid_status')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/group') ? 'active' : '') }}">
                        <a href="{{ url ('/group') }}"><i class="fa fa-users fa-fw"></i>
                            {!!trans('messages.group')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/group-payment') ? 'active' : '') }}">
                        <a href="{{ url ('/group-payment') }}"><i class="fa fa-file-text fa-fw"></i>
                            {!!trans('messages.group_voucher')!!}
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            {{-- 12(Hajj Agency), 3x305(MoRa), 1x101 Sys Admin --}}
            @if($type[0] == 10 || ($type[0] == 12 && CommonFunction::check_agency_reg_ability()) || $type[0] == 4  || $user_type == '1x101')
            <li class="{{ (Request::is('/agency') ? 'active' : '') }}">

                <a href="{{ url ('/agency') }}"><i class="fa fa-rebel fa-fw"></i>
                    {!!trans('messages.pil_registration')!!}
                    <span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">

                    @if($type[0] == 10 || ($type[0] == 12 && CommonFunction::check_agency_reg_ability()) || $type[0] == 4)
                    <li class="{{ (Request::is('/application/') ? 'active' : '') }}">
                        <a href="{{ url ('registration/application') }}">
                            <i class="fa  fa-money fa-fw"></i> {!!trans('messages.application')!!}
                        </a>
                    </li>
                    @endif {{-- cheking type 10, 12, 4 --}}

                    @if(($type[0] == 12 && CommonFunction::check_agency_reg_ability()))
                    <li class="{{ (Request::is('registration/reg-voucher/bank-acc-list') ? 'active' : '') }}">
                        <a href="{{ url ('registration/reg-voucher/bank-acc-list') }}">
                            <i class="fa  fa-money fa-fw"></i> {!!trans('messages.bank_acc')!!}
                        </a>
                    </li>
                    @endif {{-- cheking type 12 --}}

                    @if($type[0] == 12 || $user_type == '1x101')
                    <li class="{{ (Request::is('registration/package/') ? 'active' : '') }}">
                        <a href="{{ url ('/registration/package/list-packages') }}">
                            <i class="fa fa-delicious fa-fw"></i>  {!!trans('messages.package')!!}
                        </a>
                    </li>
                    @endif {{-- cheking type 12, 1, 3x305 --}}

                    @if($type[0] == 10 || $type[0] == 12 || $type[0]== 4)
                    <li class="{{ (Request::is('/registration/reg-voucher/') ? 'active' : '') }}">
                        <a href="{{ url ('registration/reg-voucher/') }}">
                            <i class="fa fa-file-pdf-o fa-fw"></i> {!!trans('messages.reg_vouch')!!}
                        </a>
                    </li>
                    @endif {{-- cheking type 12 --}}
                    @if($user_type == '1x101')
                    <li class="{{ (Request::is('registration/muallem/') ? 'active' : '') }}">
                        <a href="{{ url ('registration/muallem/') }}">
                            <i class="fa fa-moon-o fa-fw"></i>  {!!trans('messages.muallem')!!}
                        </a>
                    </li>
                    @endif {{-- cheking type 1 --}}
                </ul>
            </li>
            @endif


            {{-- 12 is For Hajj Agency  --}}
            @if($type[0] == 12)
            <li class="{{ (Request::is('/transfer/') ? 'active' : '') }}">
                <a href="{{ url ('/transfer') }}">
                    <i class="fa fa-connectdevelop fa-fw"></i> {!!trans('messages.transfer')!!}
                </a>
            </li>
            @endif {{-- Checked If logged user is an agency user --}}

            @if($user_type == '3x305') {{--For MoRA users--}}
            <li class="{{ (Request::is('/transfer/approve-reject/') ? 'active' : '') }}">
                <a href="{{ url ('/transfer/approve-reject') }}">
                    <i class="fa fa-connectdevelop fa-fw"></i> {!!trans('messages.transfer')!!}
                </a>
            </li>
            @endif

            @if($type[0] == 12)
                <li class="{{ (Request::is('registration/monazzem/') ? 'active' : '') }}">
                    <a href="{{ url ('registration/monazzem/list-monazzem') }}">
                        <i class="fa  fa-user-plus fa-fw"></i> {!!trans('messages.monazzem')!!}
                    </a>
                </li>
            @endif

            @if($user_type == '7x711' OR $user_type == '7x712' OR $user_type == '7x713') {{--For SB users--}}
            
                @if($user_type == '7x713') {{--For SB  Field Investigators--}}
                    <li class="{{ (Request::is('/sb') ? 'active' : '') }}">
                        <a href="{{ url ('/sb') }}"><i class="fa fa-user fa-fw"></i> {!!trans('messages.sb')!!}</a>
                    </li>
                @endif
            
                @if($user_type == '7x711' OR $user_type == '7x712' OR $user_type == '7x713') {{--For SB users--}}
                    <li class="{{ (Request::is('/sb/csv-list') ? 'active' : '') }}">
                        <a href="{{ url ('/sb/csv-list') }}"><i class="fa fa-cloud-upload"></i> {!!trans('messages.bulk_upload')!!}</a>
                    </li>
                @endif
            @endif

            <li class="{{ (Request::is('reports') ? 'active' : '') }}">
                <a href="{{ url ('reports') }}"><i class="fa fa-book fa-fw"></i> {!!trans('messages.reports')!!}</a>
            </li>

            @if($user_type == '13x131') {{--For Central Collection Bank users--}}
            <li class="{{ (Request::is('/central-bank') ? 'active' : '') }}">
                <a href="{{ url ('/central-bank') }}"><i class="fa fa-bank fa-fw"></i> {!!trans('messages.bank_list')!!}</a>
            </li>
            @endif

            @if(Auth::user()->user_type == '1x101') {{-- For System Admin --}}
            <li class="{{ (Request::segment(1)=='settings') ? 'active' : '' }}">
                <a href="{{ url ('/settings') }}"><i class="fa fa-wrench fa-fw"></i>
                    <!--Settings--> {!!trans('messages.settings')!!}
                    <span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <li class="{{ (Request::is('/settings/agency') ? 'active' : '') }}">
                        <a href="{{ url ('/settings/agency') }}">
                            <!--Agency--> {!!trans('messages.agency')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/settings/area') ? 'active' : '') }}">
                        <a href="{{ url ('/settings/area-list') }}">
                            <!--UISC--> {!!trans('messages.area')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/settings/bank-list') ? 'active' : '') }}">
                        <a href="{{ url ('/settings/bank-list') }}">
                            <!--Bank--> {!!trans('messages.bank')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/settings/configuration') ? 'active' : '') }}">
                        <a href="{{ url ('/settings/configuration') }}">
                            <!--Configuration--> {!!trans('messages.config')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/faq/faq-cat') ? 'active' : '') }}">
                        <a href="{{ url ('/faq/faq-cat') }}">
                            <!--FAQ--> {!!trans('messages.faq_cat')!!}
                        </a>
                    </li>
                    {{--<li class="{{ (Request::is('/support') ? 'active' : '') }}">--}}
                        {{--<a href="{{ url ('/support/image-processing') }}"></i>--}}
                            {{--{!!trans('messages.image_processing')!!}--}}
                        {{--</a>--}}
                    {{--</li>--}}
                    <li class="{{ (Request::is('/settings/dash-obj') ? 'active' : '') }}">
                        <a href="{{ url ('/settings/dash-obj') }}">
                            <!--FAQ--> {!!trans('messages.dash_obj')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/settings/notice') ? 'active' : '') }}">
                        <a href="{{ url ('/settings/notice') }}">
                            <!--Notification--> {!!trans('messages.notice')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/settings/notification') ? 'active' : '') }}">
                        <a href="{{ url ('/settings/notification') }}">
                            <!--Notification--> {!!trans('messages.notify')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/settings/') ? 'active' : '') }}">
                        <a href="{{ url ('settings/server-info') }}">
                            {!!trans('messages.server_info')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/settings/') ? 'active' : '') }}">
                        <a href="{{ url ('settings/list-session') }}">
                            {!!trans('messages.session')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/settings/uisc') ? 'active' : '') }}">
                        <a href="{{ url ('/settings/uisc') }}">
                            <!--UISC--> {!!trans('messages.uisc')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/settings/user-types') ? 'active' : '') }}">
                        <a href="{{ url ('/settings/user-type') }}">
                            <!--UISC--> {!!trans('messages.user_type')!!}
                        </a>
                    </li>
                    <!--                     <li class="{{ (Request::is('/settings/security') ? 'active' : '') }}">
                                            <a href="{{ url ('/settings/security') }}">
                                                UISC {!!trans('messages.security')!!}
                                            </a>
                                        </li>-->
                </ul>
            </li>
            @endif
            @if($type[0] == 1 || $type[0] == 2)  {{-- 12 is For Hajj Agency, 10 UNO,DC,UDC etc type users --}}
            <li class="{{ (Request::is('/support') ? 'active' : '') }}">
                <a href="{{ url ('/support') }}"><i class="fa fa-user fa-fw"></i>
                    <!--Settings--> {!!trans('messages.support')!!}
                    <span class="fa arrow"></span></a>

                <ul class="nav nav-second-level">
                    <li class="{{ (Request::is('/support') ? 'active' : '') }}">
                        <a href="{{ url ('/support/maintenance') }}"><i class="fa fa-gears fa-fw"></i>
                            {!!trans('messages.maintenance')!!}
                        </a>
                    </li>
                    {{--<li class="{{ (Request::is('/support') ? 'active' : '') }}">--}}
                    {{--<a href="{{ url ('/support/image-processing') }}"><i class="fa fa-gears fa-fw"></i>--}}
                    {{--{!!trans('messages.image_processing')!!}--}}
                    {{--</a>--}}
                    {{--</li>--}}
                    <li class="{{ (Request::is('/support') ? 'active' : '') }}">
                        <a href="{{ url ('/support/nid_status') }}"><i class="fa  fa-space-shuttle fa-fw"></i>
                            {!!trans('messages.nid_status')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/support') ? 'active' : '') }}">
                        <a href="{{ url ('/support/pdf_status') }}"><i class="fa fa-file-text fa-fw"></i>
                            {!!trans('messages.pdf_status')!!}
                        </a>
                    </li>
                    <li class="{{ (Request::is('/support') ? 'active' : '') }}">
                        <a href="{{ url ('/support/sms_status') }}"><i class="fa fa-envelope-square fa-fw"></i>
                            {!!trans('messages.sms_status')!!}
                        </a>
                    </li>
                </ul>
            </li>
            @endif
            @if(in_array($user_type, CommonFunction::trainingAdmin()))
                <li class="{{ (Request::is('/Training') ? 'active' : '') }}">
                    <a href=""><i class="fa fa-file-powerpoint-o  fa-fw"></i>
                        {!!trans('messages.training')!!}
                        <span class="fa arrow"></span>
                    </a>
                    <ul class="nav nav-second-level">
                        <li class="{{ (Request::is('Training') ? 'active' : '') }}">
                            <a href="{{ url ('/Training') }}"><i class="fa  fa-hand-o-right"></i>
                                {!!trans('messages.training_material')!!}
                            </a>
                        </li>
                        <li class="{{ (Request::is('training/schedule') ? 'active' : '') }}">
                            <a href="{{ url ('/training/schedule') }}"><i class="fa   fa-calendar"></i>
                                {!!trans('messages.training_schedule')!!}
                            </a>
                        </li>
                    </ul>
                </li>
                @else

                    <li class="{{ (Request::is('/Training') ? 'active' : '') }}">
                        <a href=""><i class="fa fa-file-powerpoint-o  fa-fw"></i>
                            {!!trans('messages.training')!!}
                            <span class="fa arrow"></span>
                        </a>
                        <ul class="nav nav-second-level">
                            <li class="{{ (Request::is('Training') ? 'active' : '') }}">
                                <a href="{{ url ('/Training/material-list') }}"><i class="fa  fa-hand-o-right"></i>
                                    {!!trans('messages.training_material')!!}
                                </a>
                            </li>
                        </ul>
                    </li>


            @endif

            <!--11x421, 11x422 are for Bank-->
            @if($user_type == '11x421'  OR $user_type == '11x422')
            <li class="{{ (Request::is('/payment') ? 'active' : '') }}">
                <a href="{{ url ('/payment') }}"><i class="fa fa-money fa-fw"></i>
                    {!!trans('messages.bank_payment')!!}
                    <span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <li {{ (Request::is('/payment') ? 'class="active"' : '') }}>
                        <a href="{{ url ('/payment') }}"><i class="fa fa-bar-chart-o fa-fw"></i>
                            {!!trans('messages.pilgrim_pre_reg')!!}
                        </a>
                    </li>
                    <li {{ (Request::is('/registration-payment') ? 'class="active"' : '') }}>
                        <a href="{{ url ('/registration-payment') }}"><i class="fa  fa-line-chart fa-fw"></i>
                            {!!trans('messages.pil_registration')!!}
                        </a>
                    </li>
                </ul>
                @endif

                @if($user_type == '11x422') {{-- For Bank Admin --}}
            <li {{ (Request::is('/payment/payment/branch') ? 'class="active"' : '') }}>
                <a href="{{ url ('/payment/branch') }}"><i class="fa fa-bank"></i>
                    {!!trans('messages.branch')!!}
                </a>
            </li>
            @endif


            @if(CommonFunction::isAdmin())
            <li class="{{ (Request::is('/users/lists') ? 'active' : '') }}">
                <a href="{{ url ('/users/lists') }}"><i class="fa fa-group fa-fw"></i> {!!trans('messages.users')!!}</a>
            </li>
            @endif

            @if($user_type == '1x101'  OR $user_type == '2x202' OR $user_type == '2x203' OR $user_type == '3x300' OR $user_type == '3x305')
            <li class="{{ (Request::is('search') ? 'active' : '') }}">
                <a href="{{ url ('search') }}"><i class="fa fa-search-plus fa-fw"></i> {!!trans('messages.search')!!}</a>
            </li>
            @endif
            <li class="{{ (Request::is('/support/feedback') ? 'active' : '') }}">
                <a href="{{ url ('/support/feedback') }}"><i class="fa fa-support"></i>
                    <!--Dashboard-->{!!trans('messages.feedback')!!}
                </a>
            </li>
            @if(env('APP_DEBUG'))
            <li>
                <span class="text text-center text-danger">Running on Debug mode</span>
            </li>

            @endif
            @endif

        </ul>

        <div class="panel panel-default sidefooter">

            <div class="panel-header text-center">
                <br/>Implemented by<br/>
                {!!  Html::image('assets/images/mora.png','eserve logo',['width'=>'75']) !!}<br/>
                Managed by<br/>
                {!!  Html::image('assets/images/eserve.png','eserve logo',['width'=>'75']) !!}<br/>
                Supported by <br/>
                <div class="">
                    {!!  Html::image('assets/images/haab.png','HAAB logo',['width'=>'50']) !!}
                    {!!  Html::image('assets/images/a2i.jpg','A2I logo',['width'=>'50']) !!}
                </div>

            </div>
            <div class="panel-body">
                <small>Developed By <a href="http://batworld.com" target="_blank">Business Automation Ltd</a> in association with OCPL.</small>
            </div>
        </div>
    </div>
    <!-- /.sidebar-collapse -->
</div><!-- /.navbar-static-side -->
@endif
