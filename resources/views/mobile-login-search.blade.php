<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Pilgrim Profile</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <meta content="" name="description"/>
    <meta content="" name="author"/>
    <link rel="stylesheet" href="{{ asset("assets/stylesheets/styles.css") }}" />
</head>
<body>
    {{--login search--}}

<div class="panel-body">
    @if(isset($pilgrimInfo))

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

        <div class="col-md-4">
            @if(isset($profile_pic))
                <img src="{{ $profile_pic }}" alt="Picture" class="profile-user-img img-responsive img-circle">
                <h3 class="profile-username text-center">{!!$pilgrimInfo->full_name_english!!}</h3>

                <p class="text-muted text-center">{!! $pilgrimInfo->police_station!!}, {!! $pilgrimInfo->district !!}</p>
            @endif
        </div>
        <div class="col-md-8">
        <table class="table">
            <tr>
                <th>ট্র্যাকিং নম্বর :</th>
                <td>{!!strtoupper($pilgrimInfo->tracking_no)!!}</td>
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
                    <td>{!! mobileMask($pilgrimInfo->national_id) !!}</td>
                </tr>
                @endif
                <tr>
                    <th>মোবাইল :</th>
                    <td>{!! mobileMask($pilgrimInfo->mobile) . $pilgrimInfo->sb_publish !!} </td>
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

                @if($pilgrimInfo->reg_payment_status == 12 OR $isHmisPilgrim)

                @else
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
                <dl class="dl-horizontal profile">
                    <dt>২০১৬ সালের  কোটা</dt>
                    <dd></dd>
                    <dt>সরকারী : </dt>
                    <dd> ৫,২০০</dd>
                    <dt>বেসরকারী : </dt>
                    <dd> ৯৬,৫৫৮</dd>
                </dl>
            @endif
        </div>
        <!-- /.table-responsive -->

        <div class="col-md-12">
            @if(($pilgrimInfo->reg_payment_status==12 || $pilgrimInfo->reg_payment_status==11 || $isHmisPilgrim))

                @if($regAgencyInfo)
                    <div class="well well-sm">
                        <h2 class="text-center shadow">{!! $regAgencyInfo->name!!}</h2>
                        <p class="text-center">
                            <span>হজ লাইসেন্স নং : {!! $regAgencyInfo->license_no!!}</span>
                            <br/>
                            <span>ফোন: {!! $regAgencyInfo->phone.', ইমেইল: '.$regAgencyInfo->email!!}</span><br/>
                            {!! $regAgencyInfo->location!!}
                        </p>
                    </div>
                    <div class="clearfix"></div>
                @elseif(isset($govtAgencyInfo) && $govtAgencyInfo)
                    <div class="well well-sm">
                        <?php
                            $govtInfo=json_decode($govtAgencyInfo);
                        ?>
                        <h2 class="text-center shadow">{!! $govtInfo->name!!}</h2>
                        <p class="text-center">
                            <span>Address : {!! $govtInfo->address!!}</span>
                            <br/>
                            <span>Contact: {!! $govtInfo->contact!!}
                        </p>
                    </div>
                    <div class="clearfix"></div>
                @endif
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
        @if($pilgrimOtherInfo)
            @include('pilgrim-more-info-mobile')
        @endif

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
            <!-- jQuery -->
            <script src="{{ asset("assets/scripts/jquery.min.js") }}" src="" type="text/javascript"></script>

            <!-- Bootstrap Core JavaScript -->
            <script src="{{ asset("assets/scripts/bootstrap.min.js") }}" src="" type="text/javascript"></script>
</body>
</html>