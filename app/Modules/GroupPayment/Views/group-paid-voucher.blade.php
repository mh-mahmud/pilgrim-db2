<head>
    <meta charset="utf-8"/>
    <title>..::Pilgrim-DB</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <meta content="" name="description"/>
    <meta content="" name="author"/>

    <link rel="stylesheet" href="{{ asset("assets/stylesheets/styles.css") }}" />
    <link rel="stylesheet" href="{{ asset("assets/scripts/datatable/dataTables.bootstrap.min.css") }}" />
    <link rel="stylesheet" href="{{ asset("assets/scripts/datatable/responsive.bootstrap.min.css") }}" />

    <link type="text/css" href="{{ asset("assets/stylesheets/print.css") }}" />
    <script>
        var baseUrl = '<?php echo url(); ?>';
        function printdiv() {
            var disp_setting = "toolbar=yes,location=no,directories=yes,menubar=yes,";
            disp_setting += "scrollbars=yes,width=940, height=748, left=0, top=0";
            var docprint = window.open("", "", disp_setting);
            var content_value = document.getElementById("printDiv").innerHTML;
            docprint.document.open();
            docprint.document.write('<html><head><title>Pilgrim Registration System</title>');
            docprint.document.write('<link rel="stylesheet" type="text/css" href="' + baseUrl + '/assets/stylesheets/styles.css"  media="print">');
            docprint.document.write('<link type="text/css" href="' + baseUrl + '/assets/stylesheets/print.css"   media="all"/>');
            docprint.document.write('</head><body onLoad="self.print()">');
            window.close();
            docprint.document.write(content_value);
            docprint.document.write('</body></html>');
            docprint.document.close();
            docprint.focus();
        }
    </script>
</head>

<body onload="printdiv()">
    <div class="a4" id="printDiv">

        <style>
            .a4 {
                width: 700px !important;
            }
            .a4 *{
                font-size: 12px !important;
                font-weight: bold;
            }
            .header-font {
                font-size: 14px !important;
                text-align: center !important;
            }
            td {
                border-top: none !important;
            }
            .a4 hr {
                border: 1px #000 dashed;
            }
            .normal-text {
                font-weight: normal;
            }
            .grey-font {
                color: silver;
                text-align: center;
            }
            .grey-font td {
                padding: 2px !important;
            }
            .horizontal dt {
                float: left;
                clear: left;
                text-align: right;
                text-overflow: ellipsis;
                white-space: nowrap;
                margin-right: 3px;
            }
            .center-text {
                text-align: center;
            }
            .cash td{
                line-height: 4px !important;
            }
            .no-margin-table{
                margin-bottom: 0px;
                margin: 0px;
            }
            .botton-border{
                border-bottom: 1px #ddd solid;
            }
        </style>

        <table class="table table-responsive" width='800'>
            <thead>
                <tr>
                    <th colspan="3" class="center-text">
                        <strong class="header-font"> হজের প্রাক্‌-নিবন্ধনের নিশ্চয়তাপত্র</strong>
                        <br/><strong > (হজযাত্রী কর্তৃক সংরক্ষণের জন্য) </strong>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 0; ?>
                @foreach($pilgrims as $pilgrim)
                <?php $i++; ?>
                <tr>
                <td colspan="3">
                টাকা জমা দেয়ার তারিখ ও সময় :
                <?php $date = new DateTime($pilgrim->confirmed_at);
                echo $date->format('d-M-Y h:i:s a');
                ?>
                <br/>
                প্রাক্‌-নিবন্ধন সিরিয়াল নাম্বার : {{ $pilgrim->is_govt.'-'.$pilgrim->serial_no }}
                </td>
                </tr>
                <tr>
                    <td width="8%">
                        <?php $profile_pic = CommonFunction::getPicture('pilgrim', $pilgrim->id); ?>
                        <img src="{{ $profile_pic }}" class=" img-responsive"  alt="Profile Picture" id="uploaded_pic"  width="75px" />
                        {!! Html::image("qrcode/$pilgrim->tracking_no.png", "qrcode",['class'=>'qrcode img-responsive', 'width'=>"60px" ]) !!}
                    </td>
                    <td class="botton-border" width="350px">
                    <table>
                    <tr>
                    <td>ট্র্যাকিং নং: {{ $pilgrim->tracking_no}}</td>
                    </tr>
                    <tr>
                    <td>নাম: {{ $pilgrim->full_name_english}}</td>
                    </tr>
                    <tr>
                    <td>জন্ম তারিখ:
                    @if(isset($pilgrim->birth_date))
                    {!! CommonFunction::changeDateFormat($pilgrim->birth_date) !!}
                    @endif
                    </td>
                    </tr>
                    <tr>
                    <td>মোবাইল: {{ $pilgrim->mobile}}</td>
                    </tr>
                    <tr>
                    <td>পিতার নাম:  {{ $pilgrim->father_name}}</td>
                    </tr>
                    <tr>
                    <td>ঠিকানা:
                    {{ $pilgrim->village_ward}}, {{ $pilgrim->police_station}},
                    {{ $pilgrim->district}} - {{ $pilgrim->post_code}}
                    </td>
                    </tr>
                    </table>
                    </td>
                    <td class="botton-border">
                    <table>
                    <tr>
                    <td>পাসপোর্ট নং : {!!$pilgrim->passport_no!!} ({!! ucfirst($pilgrim->pass_type) !!})</td>
                    </tr>
                    <tr>
                    <td>মেয়াদ উত্তীর্ন তাং : :
                    @if($pilgrim->pass_exp_date)
                    {!! CommonFunction::changeDateFormat($pilgrim->pass_exp_date)!!}
                    @endif
                    </td>
                    </tr>
                    <tr>
                    <td>ঠিকানা :
                    {!!$pilgrim->pass_village!!}, {!! $pilgrim->pass_thana!!}
                    {!! $pilgrim->pass_district !!}-{!! $pilgrim->pass_post_code !!}
                    </td>
                    </tr>

                    <tr>
                    <td>
                    পেশা : {{ $pilgrim->occupation}}
                    </td>
                    </tr>
                    <tr>
                    <td>
                    লিঙ্গ : {{ ucfirst($pilgrim->gender) }}
                    </td>
                    </tr>
                    <tr>
                    <td>
                    @if ($pilgrim->national_id == '')
                    <span style="color: black !important; text-align:center !important; font-size: larger !important;">
                        <strong> ব্যাংক কর্তৃপক্ষ কর্তৃক তথ্যাবলী (জন্ম নিবন্ধন / পাসপোর্ট) যাচাই প্রয়োজন </strong>
                    </span>
                    @endif
                    </td>
                    </tr>
                    </table>
                    </td>
                    </tr>
                    @endforeach
            </tbody>
        </table>

        <table class="table table-responsive" width='100%'>
            <tbody>
                <tr>
                    <td>
                        <table class="table table-responsive cash" width='100%'>
                            <tbody>
                                <tr>
                                    @if($pilgrim->is_govt == 'Private')
                                    <?php $pre = 'P' ?>
                                    @else
                                    <?php $pre = 'G' ?>
                                    @endif
                                    <td>ব্যাংকের রেফারেন্স নাম্বার: {{$pre }}-{{ $voucherInfo->ref_no }}</td>
                                </tr>
                                <tr>
                                    <td>ব্যাংক: {{ $voucherInfo->bank_name}} </td>
                                    <td>ব্রাঞ্চ কোড: {{ $voucherInfo->branch_code}}</td>
                                </tr>
                                <tr>
                                    <?php
                                    $time = substr($voucherInfo->trxn_period, 11);
                                    $date = substr($voucherInfo->trxn_period, 0, 10);
                                    ?>
                                    <td>তারিখ: 
                                        @if(isset($date))
                                        {!! CommonFunction::changeDateFormat($date) !!}
                                        @endif
                                    </td>
                                    <td>সময়: {!! $time !!}</td>
                                </tr>
                                <tr>
                                    <td>প্রাক্‌-নিবন্ধন ব্যবস্থার সিরিয়াল নাম্বার: {{ $pilgrim->serial_no}}</td>
                                    <td>বিস্তারিত: {{ $voucherInfo->payment_details}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td colspan="3">
                        <span style="font-size: 13px !important;">বিশেষ দ্রষ্টব্য :</span> 
                        <ul style=" list-style-type: none;">
                            <li>১. আপনার প্রাক্‌-নিবন্ধন আবেদন গ্রহণ  করা হয়েছে। আপনার আবেদন {{ CommonFunction::convert2Bangla(date("Y")) }} সালের জন্য নির্বাচিত হলে,
                                পূর্ণাঙ্গ প্যাকেজের মূল্য পরিশোধের পরেই শুধুমাত্র চূড়ান্ত নিবন্ধন হবে।</li>
                            <li>২. হজ নীতিমালার আলোকে প্রাক্‌-নিবন্ধনর নম্বর চলতি বছরের হজে নির্বাচিত হলে আপনি (প্রাক্‌-নিবন্ধন ব্যবস্থায় প্রদত্ত) আপনার মোবাইলে একটি SMS পাবেন।</li>
                            <li>৩. SMS পাবার পর হজ এজেন্সি নির্ধারন করে তাদের প্যাকেজ মূল্য অনুযায়ী উক্ত এজেন্সির ব্যাংক অ্যাকাউন্টে টাকা জমা পরিশোধ করতে হবে। 
                                সংশ্লিষ্ট এজেন্সি কর্তৃক নির্ধারিত সময়ের মধ্যে আপনার নিবন্ধন নিশ্চিত করে নেবেন।</li>
                            <li>৪. হজ্ নীতিমালার অনুচ্ছেদ ৩.১.১ হতে ৩.১.১৪ পর্যন্ত ধারার আলোকে প্রাক্‌-নিবন্ধন চলবে বিধায় সকলকে উক্ত ধারাসমূহ পড়ার জন্য অনুরোধ করা হচ্ছে।</li>
                            <li>৫. হজ নিবন্ধন নম্বর কোনভাবেই হস্তান্তরযোগ্য নহে। </li>
                            <li>৬. হজ নিবন্ধন ফি (সার্ভিস চার্জ ব্যতীত) পরিচালক (হজ অফিস, ঢাকা) এর অনুমোদন সাপেক্ষে ফেরত যোগ্য।</li>
                            <li> ৭. প্রাক্‌-নিবন্ধন ব্যবস্থায় নিবন্ধিত হজযাত্রীদের নির্বাচন প্রক্রিয়া ধর্ম মন্ত্রণালয় কর্তৃক নির্ধারিত হবে এবং তা চূড়ান্ত বলে বিবেচিত। 
                                অপেক্ষমান নিবন্ধিত হজযাত্রীগণের জন্য হজ নীতিমালার ---- অনুচ্ছেদ অনুসৃত হবে। </li>
                            <li> 8. ব্যাংক কর্তৃক টাকা জমার নিশ্চয়তা প্রদান করণের পরেই  প্রাক্‌-নিবন্ধনের সিরিয়াল নাম্বার সিস্টেম হতে স্বয়ংক্রিয়ভাবে দেয়া হয়, যেখানে কোন ব্যক্তির পরিবর্তন / হস্তক্ষেপ করার সুযোগ নেই।</li>
                        </ul>
                    </td>
                </tr>
                <tr>
                    <td colspan="3">
                        <span style="font-size: 13px !important;">পরবর্তী করণীয় :</span>
                        <ul style=" list-style-type: none;">
                            <li>
                                হজযাত্রী প্রেরণের ক্ষেত্রে সৌদি সরকার থেকে নির্ধারিত কোটা পাওয়ার পর ধর্ম বিষয়ক মন্ত্রণালয় হজ প্যাকেজ ঘোষণা, হজযাত্রী প্রেরণের জন্য সরকার কর্তৃক অনুমোদিত বেসরকারি হজ এজেন্সির তালিকা এবং অগ্রিম নিবন্ধিত হজযাত্রীর তালিকা প্রকাশ করবে। 
                                প্রকাশিত তালিকার হজযাত্রীগণকে ঘোষিত প্যাকেজ অনুযায়ী সরকারি ব্যবস্থাপনায় নির্ধারিত ব্যাংক এবং বেসরকারি ব্যবস্থাপনায় সরকার কর্তৃক অনুমোদিত বেসরকারি হজ এজেন্সির মধ্য থেকে পছন্দমত এজেন্সি ও হজ প্যাকেজ নির্বাচনপূর্বক নির্ধারিত হজ প্যাকেজের অবশিষ্ট টাকা সরকার নির্ধারিত সময়ের মধ্যে প্রদান করার জন্য ধর্ম বিষয়ক মন্ত্রণালয় নির্দেশ প্রদান করবে, অন্যথায় পিলগ্রিম আইডি প্রদান করা হবে না। 
                                বেসরকারি এজেন্সি কর্তৃক ঘোষিত প্যাকেজ এবং হজযাত্রীদের সাথে তাদের সম্পাদিত চুক্তির অনুলিপি ধর্ম বিষয়ক মন্ত্রণালয়ে প্রেরণ করবে।
                            </li>
                            <li>
                                নির্ধারিত সময়ের মধ্যে হজ অফিস/এজেন্সিসমূহ উক্ত হজযাত্রীদের আবেদন অনলাইনে গ্রহন করে এবং হজ প্যাকেজে ঘোষিত টাকা পরিশোধ সাপেক্ষে তাকে হজযাত্রী হিসাবে গ্রহণ করার জন্য নিশ্চিত করলে হজযাত্রীকে হজ ব্যবস্থাপনা সিস্টেমে (এইচএমআইএস) তার পিলগ্রিম আইডি প্রদান করা হবে।
                            </li>
                            <li> প্রাক্‌-নিবন্ধন সংক্রান্ত যেকোন প্রশ্নে, হজযাত্রীদের প্রাক্‌-নিবন্ধন হেল্প লাইনে (নম্বর: 09602666707) যোগাযোগ করুন।</li>
                        </ul>
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="table table-borderless" width='100%'>
            <tbody>      
                <tr>
                    <td width="500px"> &nbsp;</td>
                    <td style="text-align: center">            
                        {{ $voucherInfo->bank_user_name}}
                        <hr style="border: 1px solid grey; margin: 0; padding: 0;" />
                        {{ $voucherInfo->bank_name}}
                    </td>
                </tr>
            </tbody>
        </table>

    </div>