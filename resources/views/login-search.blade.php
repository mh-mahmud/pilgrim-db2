
<div class="panel-body">
    @if(isset($pilgrimInfo))
        <style>
            dt{
                color: gray;
                font-weight: normal;
                width: 40%;
            }
            dt, dd{
                border-top: 1px solid #ddd;
                /*line-height: 1.42857;*/
                line-height: 0.8;
                padding: 5px;
                vertical-align: top;
            }
            dd p{
                line-height: 1.5;
            }
            .profile{
                background-color: #f5f5f5;
                border-bottom-left-radius: 3px;
                border-bottom-right-radius: 3px;
                /*border-top: 1px solid #ddd;*/
                padding: 10px 15px;
            }
            .shadow{
                text-shadow: 2px 2px 5px gray;
            }
            .profile_tbl th{
                text-align: right;
                color: gray;
                font-weight: normal;
                width: 50%;
            }
        </style>
        @if(isset($pilgrimInfo->is_death) && $pilgrimInfo->is_death==2)

            <div class="alert col-md-12 text-center" style="background-color: black;color:white;font-size: 14px;">
                আমরা অত্যন্ত দুঃখের সাথে জানাচ্ছি যে, উক্ত হাজী  <strong>{{ \App\Libraries\CommonFunction::changeDateFormat($pilgrimInfo->death_date) }}</strong> তারিখে ইন্তেকাল করেন <br/> (ইন্না লিল্লাহি ওয়া ইন্না ইলায়হি রাজিউন)।
                <br/>
                <a class="btn btn-link" href="{{url('pilgrim-death-certificate/'.Encryption::encodeId($pilgrimInfo->id))}}">Download Death Certificate</a>
            </div>
        @else
            @if(isset($is_replaced) && $is_replaced>0)
                <div class="alert alert-danger col-md-12 text-center">
                    হজ এজেন্সী কর্তৃক আপনার হজ নিবন্ধন বাতিল করা হয়েছে।
                </div>
            @else
                @if($pilgrimInfo->reg_payment_status == 12 OR $isHmisPilgrim)
                    <div class="alert alert-success col-md-12 text-center"> হজ {{session('active_session_name')}} এর জন্য {!!$pilgrimInfo->is_govt == 'Government'?'সরকারি ':'বেসরকারি'!!} ব্যবস্থাপনার মাধ্যমে নিবন্ধিত।</div>
                @elseif($pilgrimInfo->reg_payment_status == 11)
                    <div class="alert alert-success col-md-12 text-center"> হজ {{session('active_session_name')}} এর জন্য {!!$pilgrimInfo->is_govt == 'Government'?'সরকারি ':'বেসরকারি'!!} ব্যবস্থাপনার মাধ্যমে নিবন্ধন প্রক্রিয়াধীন ।</div>
                @elseif(isset($pilgrimInfo->eligible) && $pilgrimInfo->eligible == 1)
                    <div class="alert alert-warning col-md-12 text-center">
                        হজ {!! session('active_session_name') !!} এর {!!$pilgrimInfo->is_govt == 'Government'?'সরকারি ':'বেসরকারি'!!} ব্যবস্থাপনায নিবন্ধনের জন্য নির্বাচিত।
                        <br/>
                        <?php
                        $printableDate = \App\Libraries\CommonFunction::changeDateFormat($pilgrimInfo->registration_end,true,true);
                        ?>
                        আপনার হজযাত্রা নিশ্চিত করার জন্য <span class="alert-link">{!! $printableDate !!}</span> এর মধ্যে দ্রুত টাকা জমা দিন।
                    </div>
                @endif
            @endif
        @endif
        <div class="col-md-4">

            @if(isset($profile_pic))
                @if(!isset($_GET['app_key']))
                    <img src="{{ $profile_pic }}" alt="Picture" class="profile-user-img img-responsive img-circle">
                @endif

                <h3 class="profile-username text-center">{!!$pilgrimInfo->full_name_english!!}</h3>

                <p class="text-muted text-center">{!! $pilgrimInfo->police_station!!}, {!! $pilgrimInfo->district !!}</p>
            @endif
        </div>
        <div class="col-md-8">


            <table class="table table-condensed profile_tbl">

                        <tr>
                            <th>{{strtoupper(trim(Request::get('q'))) != strtoupper($pilgrimInfo->tracking_no) ?'পাসপোর্ট নম্বর':' ট্র্যাকিং নম্বর'}}:</th>
                            <td>{!!strtoupper(trim(Request::get('q')))!!}</td>
                        </tr>
                        @if(isset($pilgrimInfo->session_value))
                        <tr>
                                <th>নিবন্ধভুক্ত হজ :</th>
                                <td>{!! $pilgrimInfo->session_value !!}</td>
                            @endif
                        </tr>
                            @if(isset($pilgrimInfo->pid))
                                <tr>
                                    <th>পিআইডি :</th>
                                <td>{!! $pilgrimInfo->pid !!}</td>
                                </tr>
                            @endif

                            @if($pilgrimInfo->national_id)
                            <tr>
                                <th>জাতীয় পরিচয়পত্র :</th>
                                <td>
                                @if(isset($_GET['app_key']))
                                    {!! $pilgrimInfo->national_id !!}
                                @else
                                    {!! mobileMask($pilgrimInfo->national_id) !!}
                                @endif
                                </td>
                            </tr>
                            @endif

                            <tr>
                                <th>মোবাইল :</th>
                                <td>
                                @if(isset($_GET['app_key']))
                                    {!! $pilgrimInfo->mobile !!}
                                @else
                                    {!! mobileMask($pilgrimInfo->mobile) !!}
                                @endif
                                </td>
                            </tr>

                            @if(($pilgrimInfo->serial_no>0 || $isHmisPilgrim) && $pilgrimInfo->sb_publish==1)
                                <tr>
                                    <th>পুলিশ প্রতিবেদন :</th>
                                    <td>
                                        {!! $pilgrimInfo->status_en !!}
                                        @if($pilgrimInfo->sb_updated_at && $pilgrimInfo->sb_updated_at>0)
                                            <span class="help-block">
                                                <small>
                                                    (Last Update date: {{\App\Libraries\CommonFunction::changeDateFormat($pilgrimInfo->sb_updated_at,true,true)}})
                                                </small>
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endif

                            @if(isset($pilgrimInfo->maraharam_name))
                                @if($pilgrimInfo->relation_gender == 'male')
                                <tr>
                                    <th>অবিভাবক :</th>
                                    <td>{{$pilgrimInfo->maraharam_name}} ({{$pilgrimInfo->maraharam_relation}})</td>
                                </tr>
                                @endif

                            @endif

                            @if($pilgrimInfo->reg_payment_status == 12)
                            <tr>
                                <th>নিবন্ধনের তারিখ :</th>
                                <td>{!! \App\Libraries\CommonFunction::changeDateFormat($pilgrimInfo->reg_created_at,true,true)!!}</td>
                            </tr>
                            @endif
            </table>




                @if($pilgrimInfo->reg_payment_status == 12 OR $isHmisPilgrim)
                    @if($relatedPilgrims && count($relatedPilgrims)>0)
                        <h5 class="text-center">দলভুক্ত সদস্য :</h5>
                        <?php
                        $count = 0;
                        $more = false;
                        $hide = 0;
                        ?>
                        @foreach($relatedPilgrims as $voucherInfo)
                            <?php ++$count; ?>
                            @if($count <= 2)
                                <div class="col-sm-12" style="padding: 6px 0;border-top: 1px #ddd solid;">
                                    <div class="col-sm-4">
                                        <span class="text-right" style="float: right">
                                        @if(!isset($_GET['app_key']))
                                            <img src="{{ CommonFunction::getPicture('pilgrim', $voucherInfo->id, $isHmisPilgrim) }}" alt="{!!$voucherInfo->full_name_english!!}" class="img-responsive img-circle" width="40"></span>
                                        @endif
                                    </div>

                                    @if(isset($_GET['app_key']))
                                        <a href="{{url('web/pilgrim-search?q='.$pilgrimInfo->tracking_no)}}">
                                    @endif
                                        <div class="col-sm-8">
                                            {!!$voucherInfo->full_name_english!!}<br/>
                                            {!! $voucherInfo->police_station!!}, {!! $voucherInfo->district !!} <br/>
                                            @if($voucherInfo->flag==1)
                                                <i class="fa fa-user fa-fw"></i>
                                                <span style="color: gray;"> Mahram as {{$pilgrimInfo->maraharam_relation}}</span>
                                            @endif
                                        </div>
                                    @if(isset($_GET['app_key']))
                                        </a>
                                    @endif
                                </div>
                            @else
                                <?php $more = true; $hide++?>
                                <span class="more hidden">

                                    <div class="col-sm-12" style="padding: 6px 0;border-top: 1px #ddd solid;">
                                        <div class="col-sm-4">
                                        @if(!isset($_GET['app_key']))
                                            <span class="text-right" style="float: right"><img src="{{ CommonFunction::getPicture('pilgrim', $voucherInfo->id, $isHmisPilgrim) }}" alt="{!!$voucherInfo->full_name_english!!}" class="img-responsive img-circle" width="40"></span>
                                        @endif
                                        </div>
                                        @if(isset($_GET['app_key']))
                                            <a href="{{url('web/pilgrim-search?q='.$pilgrimInfo->tracking_no)}}">
                                        @endif
                                        <div class="col-sm-8">
                                            {!!$voucherInfo->full_name_english!!}<br/>
                                            {!! $voucherInfo->police_station!!}, {!! $voucherInfo->district !!} <br/>
                                        </div>
                                        @if(isset($_GET['app_key']))
                                            </a>
                                        @endif
                                    </div>
                                </span>
                            @endif
                        @endforeach
                        @if($more)<div class="more_text"><a style="float: right;" href="#more">আরো  ({{CommonFunction::convert2Bangla($hide)}}) জন</a></div>@endif
                    @else
                        <h5 class="text-center">আপনি একক হজ যাত্রী হিসাবে নিবন্ধিত হয়েছেন। </h5>
                    @endif
                @else

                <table class="table table-condensed profile_tbl">
                    @if($pilgrimInfo->serial_no>0)
                        <tr>
                            <th>প্রাক্‌-নিবন্ধন নং:</th>
                            <td><span class="text-danger">{!!$pilgrimInfo->is_govt.'-'.$pilgrimInfo->serial_no!!}</span></td>
                        </tr>
                    @else
                        <tr>
                            <th>স্ট্যাটাস:</th>
                            <td>{!!$pilgrimInfo->is_govt !!}</td>
                        </tr>
                    @endif

                    @if(isset($pilgrimInfo->payment_status_name))
                        <tr>
                            <th>পেমেন্টের অবস্থা :</th>
                            <td>{!!$pilgrimInfo->payment_status_name !!}</td>
                        </tr>
                    @endif


                        <tr>
                            <th>ধরণ :</th>
                            @if($pilgrimInfo->group_id>0)
                                <td>দল</td>
                            @else
                                <td>একক</td>
                            @endif
                        </tr>

                    @endif
                </table>



            @if($pilgrimInfo->reg_payment_status<11 && !$isHmisPilgrim)
                <table class="table table-condensed profile_tbl">
                    <tr>
                        <th colspan="2" style="text-align: center !important;">২০১৬ সালের  কোটা</th>
                    </tr>
                    <tr>
                        <th>সরকারী : </th>
                        <td> ৫,২০০</td>
                    </tr>
                    <tr>
                        <th>বেসরকারী : </th>
                        <td> ৯৬,৫৫৮</td>
                    </tr>
                </table>
            @endif
        </div>
        <!-- /.table-responsive -->

        <div class="col-md-12">
            @if(($pilgrimInfo->reg_payment_status==12 || $pilgrimInfo->reg_payment_status==11 || $isHmisPilgrim))

                <div class="well well-sm">
                    @if($regAgencyInfo)
                        <h2 class="text-center shadow">{!! $regAgencyInfo->name!!}</h2>
                        <p class="text-center">
                            <span>হজ লাইসেন্স নং : {!! $regAgencyInfo->license_no!!}</span>
                            <br/>
                            <span>ফোন: {!! $regAgencyInfo->phone.', ইমেইল: '.$regAgencyInfo->email!!}</span><br/>
                            {!! $regAgencyInfo->location!!}
                        </p>
                    @elseif(isset($govtAgencyInfo) && $govtAgencyInfo)
                        <?php
                        $govtInfo=json_decode($govtAgencyInfo);
                        ?>
                        <h2 class="text-center shadow">{!! $govtInfo->name!!}</h2>
                        <p class="text-center">
                            <span>Address : {!! $govtInfo->address!!}</span>
                            <br/>
                            <span>Contact: {!! $govtInfo->contact!!}</span>
                        </p>
                    @endif

                    @if($pilgrimOtherInfo)
                        @include('pilgrim-more-info')
                    @endif
                </div>
                <div class="clearfix"></div>
            @elseif($pilgrimInfo->payment_status == 11 && $bank)
                <h5>নিম্নোক্ত ব্যাঙ্কের মাধ্যমে আপনার প্রাক-নিবন্ধন প্রক্রিয়াধীন আছে:</h5>
                <blockquote>
                    <p>
                        <em>Process started {!! Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $bank->received_at)->diffForHumans() !!}</em>
                        by
                        <a target="_blank" href="{{getWebLink($bank->website)}}">{{$bank->name}}</a> {!! ' ('.$bank->branch.')' !!}
                    </p>

                </blockquote>
            @elseif($pilgrimInfo->payment_status == 12 && $bank)
                <h5>নিম্নোক্ত ব্যাঙ্কের মাধ্যমে আপনার প্রাক-নিবন্ধন সম্পন্ন হয়েছে :</h5>
                <blockquote>
                    <p>
                        <em>Confirmed {!! Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $bank->confirmed_at)->diffForHumans() !!}</em>
                        by
                        <a target="_blank" href="{{getWebLink($bank->website)}}">{{$bank->name}}</a> {!! ' ('.$bank->branch.')' !!}
                    </p>
                </blockquote>
            @else

            @endif
        </div>
        <div class="col-md-12">
            @if($pilgrimInfo->reg_payment_status==12)

            @else

                @if(isset($agencyInfo))
                    @if($is_transferred && $is_transferred>0)
                        <h5>আপনার তথ্য নিবন্ধনের জন্য নিম্নোক্ত হজ এজেন্সিতে স্থানান্তরিত হয়েছ</h5>
                    @else
                        <h5>আপনার প্রাক-নিবন্ধন তথ্য পূরণ করেছেন:</h5>
                    @endif
                    <blockquote>
                        <small>
                            <cite>{!! $pilgrimInfo->user_full_name !!}</cite>
                            @if($pilgrimInfo->is_govt == 'Private')
                                ({!!$agencyInfo->agency_name.'-'.$agencyInfo->license_no!!})
                            @endif
                            -
                            <?php
                            if(isset($pilgrimInfo->created_at))
                                if ($pilgrimInfo->created_at && $pilgrimInfo->created_at) {
                                    echo Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $pilgrimInfo->created_at)->diffForHumans();
                                }
                            ?>
                            <br/>যোগাযোগ : <a href="mailto:{{$pilgrimInfo->user_email}}">{{$pilgrimInfo->user_email}}</a>
                            ({{$pilgrimInfo->user_phone}})
                        </small>
                    </blockquote>

                @endif
            @endif

        </div>


        <br/><br/>
        <br/>
        <div class="col-md-12">
            <h5>আরো তথ্য জানতে যোগাগোগ করুন:</h5>
            <blockquote>
                <small>হজ তথ্য সেবা কেন্দ্রের ফোন নং: ০৯৬০২৬৬৬৭০৭</small>
                <small>ইমেইল আড্রেস : prp@hajj.gov.bd</small>
                <small>স্কাইপ : <a href="skype:hajjcallcenter?chat">Chat with Help Desk</a> </small>
            </blockquote>
        </div>
        <!-- /.panel-body -->
    @else
        <p style="text-align: justify;font-size: 12px;color:gray;">
            প্রাক-নিবন্ধন সার্ভারে "পিলগ্রিম অনুসন্ধান" ক্লিক করে ট্র্যাকিং নম্বরটি প্রদানপূর্বক সার্চ করলে, উক্ত ট্র্যাকিং নম্বরের বিপরীতে এন্ট্রিকৃত তথ্য দেখা যাবে। প্রতিটি হজযাত্রার আবেদনকে আলাদাভাবে সনাক্ত করে দাপ্তরিত কাজের সুবিধার্তে একটি  নম্বর সিস্টেম হতে দেয়া হয়, যা ট্র্যাকিং নম্বর নামে পরিচিত। আপনি আপনার ট্র্যাকিং নম্বরটি না জানলে, অনুগ্রহ করে যে নিবন্ধন স্থান হতে আপনার আবেদন করেছেন, তাদের সাথে যোগাযোগ করে ট্র্যাকিং নম্বরটি জেনে নেবেন। প্রাক-নিবন্ধনের পেমেন্ট ভাউচার, প্রাক-নিবন্ধন সনদ, নিবন্ধনের ভাউচার বা নিবন্ধন সনদে ও ট্র্যাকিং নম্বরটি পাবেন।
        </p>


        <div class="dod" id="dod_search">
            Loading...
        </div>
    @endif

</div>
