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
            docprint.document.write('<html><head><title>Pilgrim Pre-registration System</title>');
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
        <table class="table table-responsive" width='100%'>
            <thead>
                <tr>
                    <th colspan="3" class="center-text">
                        <strong class="header-font"> হজ প্রাক্‌-নিবন্ধনের আবেদন ফি তথ্য</strong>
                        <br/><strong>(ব্যাংকে সংরক্ষণ করার জন্য)</strong>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 0; ?>
                <?php $total_amount = 0; ?>
                @foreach($pilgrims as $pilgrim)
                @if($pilgrim->is_govt == 'Government')
                    <?php
                    $total_amount += ($configuration['REG_FEES'] + $configuration['REG_DEPOSIT']);
                    ?>
                @elseif($pilgrim->is_govt == 'Private')
                    <?php
                    $total_amount += ($configuration['REG_FEES_PRIVATE'] + $configuration['REG_DEPOSIT_PRIVATE']);
                    ?>
                @endif
                <?php $i++; ?>
                <tr <?php if ($pilgrim->national_id == '') { ?> style="border: 2px grey dashed !important;" <?php } ?> >
                    <td width="8%" class="botton-border">
                        <?php $profile_pic = CommonFunction::getPicture('pilgrim', $pilgrim->id); ?>
                        <img src="{{ $profile_pic }}" class=" img-responsive"  alt="Profile Picture" id="uploaded_pic"  width="75px" />
                        {!! Html::image("qrcode/$pilgrim->tracking_no.png", "qrcode",['class'=>'qrcode img-responsive', 'width'=>"60px" ]) !!}
                    </td>
                    <td class="botton-border" style="width: 50%;">
                        <dl class="horizontal">
                            <dt>ট্র্যাকিং নং: </dt>
                            <dd> {{ $pilgrim->tracking_no}}</dd>
                            <dt>নাম: </dt>
                            <dd> {{ $pilgrim->full_name_english}}</dd>
                            <dt>জন্ম তারিখ: </dt>
                            @if(isset($pilgrim->birth_date))
                            <dd> {!! CommonFunction::changeDateFormat($pilgrim->birth_date) !!}</dd>
                            @endif
                            <dt>মোবাইল: </dt>
                            <dd> {{ $pilgrim->mobile}}</dd>
                            <dt>পিতার নাম: </dt>
                            <dd> {{ $pilgrim->father_name}}</dd>
                            <dt>ঠিকানা: </dt>
                            <dd> {{ $pilgrim->village_ward}}, {{ $pilgrim->police_station}},
                                {{ $pilgrim->district}} - {{ $pilgrim->post_code}}</dd>
                            <dt>লিঙ্গ : </dt>
                            <dd> {{ ucfirst($pilgrim->gender) }}</dd>
                        </dl>
                    </td>
                    <td class="botton-border">
                        <dl class="horizontal">
                            <dt>পাসপোর্ট নং :</dt>
                            <dd>{!!$pilgrim->passport_no!!} ({!! ucfirst($pilgrim->pass_type)!!})</dd>
                            <dt>মেয়াদ উত্তীর্ন তাং :</dt>
                            @if($pilgrim->pass_exp_date)
                            <dd>{!! CommonFunction::changeDateFormat($pilgrim->pass_exp_date)!!}</dd>
                            @endif
                            <dt> ঠিকানা :</dt>
                            <dd>{!!$pilgrim->pass_village!!}, {!! $pilgrim->pass_thana!!}</dd>
                            <dd>{!! $pilgrim->pass_district !!}-{!! $pilgrim->pass_post_code !!}</dd>
                            <dt> ব্যবস্থাপনা :</dt>
                            <dd>
                                @if($pilgrim->is_govt == 'Private')
                                <!--Private--> বেসরকারী
                                @else
                                <!--Government--> সরকারী
                                @endif
                            <dt>পেশা : </dt>
                            <dd> {{ $pilgrim->occupation}}</dd>
                            </dd>
                        </dl>
                        @if ($pilgrim->national_id == '')
                        <span style="color: black !important; text-align:center !important; font-size: larger !important;">
                            <strong> ব্যাংক কর্তৃপক্ষ কর্তৃক তথ্যাবলী (জন্ম নিবন্ধন / পাসপোর্ট) যাচাই প্রয়োজন </strong>
                        </span>
                        @endif
                    </td>

                    @endforeach
                <tr>
                    <td colspan="3">
                        <span style="font-size: 13px !important;">বিশেষ দ্রষ্টব্য :</span>
                        <ul style=" list-style-type: none;">
                            <li>১. এই আবেদনপত্র কোনভাবেই আপনাকে নিবন্ধনের নিশ্চয়তা প্রদান করবে না।</li>
                            <li>২.সরকার নির্ধারিত প্রাক্‌-নিবন্ধন ফি গ্রহণকারী ব্যাংকে আবেদনপত্রসহ টাকা জমা দেওয়ার পর, সংশ্লিষ্ট
                                ব্যাংক কর্তৃক প্রাক্‌-নিবন্ধন ব্যবস্থাপনা সিস্টেমে টাকা জমাদানের স্বীকৃতি প্রদানের পর আপনার প্রাক্‌-নিবন্ধন সম্পন্ন হবে।</li>
                            <li>৩. প্রাক্‌-নিবন্ধন সম্পন্ন হলে সিস্টেমে প্রদত্ত আপনার মোবাইলে SMS এর মাধ্যমে একটি প্রাক্‌-নিবন্ধন সিরিয়াল নম্বর জানানো হবে।</li>
                            <li>৪. প্রাক্‌-নিবন্ধনের ডাটা এন্ট্রির দুই (২) কার্যদিবসের মধ্যে ব্যাংকে টাকা জমা না হলে স্বয়ংক্রিয়ভাবে ঐ এন্ট্রি বাতিল হয়ে যাবে।
                                এবং এজন্য কোন প্রকার নোটিশ প্রদান করা হবে না। সেক্ষেত্রে আবার নতুন করে আবেদন করতে হবে। </li>
                            <li>৫. প্রাক্‌-নিবন্ধনের জন্য {{CommonFunction::convert2Bangla($i)}} জন হাজীর বিপরীতে অগ্রীম {{CommonFunction::convert2Bangla($total_amount-$configuration['REG_FEES']*$i) }} টাকা (পরবর্তীতে হজ প্যাকেজের সাথে সমন্বয়যোগ্য)
                                এবং সার্ভিস চার্জ বাবদ  {{ CommonFunction::convert2Bangla($configuration['REG_FEES']*$i) }}  টাকা (অফেরতযোগ্য) হিসাবে
                                মোট  {{   CommonFunction::convert2Bangla(($total_amount)) }}  টাকা জমা প্রদান করতে হবে।
                            </li>
                            <li>৬. হজযাত্রীদের প্রাক্‌-নিবন্ধন সিস্টেমে হেল্প লাইনে যোগাযোগের জন্য ফোন করুন। নম্বর: 09602666707 </li>
                        </ul>
                    </td>
                </tr>
            </tbody>
        </table>

        <hr/>

        <table class="table table-responsive no-margin-table" width='100%'>
            <tr><td>
                    <table class="table table-responsive no-margin-table cash" width='100%'>
                        <thead>
                            <tr>
                                <th colspan="2" class="header-font">
                                    হজ প্রাক্‌-নিবন্ধীকরণের জন্য ব্যাংক ডিপোজিট স্লিপ <br>
                                    (<span style="font-weight: normal">Group: {{ $group_info->name }}</span>
                                    [{{ $group_info->tracking_no }}] এর {{ $i }} জন আবেদনকারীর বিপরীতে)
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="pull-right">তারিখ </td>
                                <td width='30%'>
                                    <table class="table table-stripped grey-font no-margin-table" width='100%'>
                                        <tbody>
                                            <tr>
                                             @if(isset($group_info->voucher_date))
                                                <td>{!!  CommonFunction::changeDateFormat($group_info->voucher_date); !!}</td>
                                                @else
                                                <td>_ _</td>
                                                <td>/</td>
                                                <td>_ _</td>
                                                <td>/</td>
                                                <td>_ _ _ _</td>
                                                @endif
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>

                            <tr>
                                <td>ব্যাংকের নাম: <span class="normal-text">
                                 @if(isset($group_info->name))
                                 {!! $group_info->name !!}
                                 @else
                                .........................................................................................
                                @endif
                                </span></td>
                                <td width="35%">শাখা: <span class="normal-text">
                                @if(isset($group_info->voucher_branch_name))
                                {!! $group_info->voucher_branch_name !!}
                                @else
                                ...................................................
                                @endif

                                 </span></td>
                            </tr>

                            <tr>
                                <td>অ্যাকাউন্টের নাম: <span class="normal-text"> ................................................................................. </span></td>
                                <td>অ্যাকাউন্ট নং: <span class="normal-text"> ................................ </span></td>
                            </tr>
                        </tbody>
                    </table>
                </td></tr>
            <tr><td>
                    <table class="table table-bordered cash" width='98%'>
                        <tbody>
                            <tr class="center-text">
                                <td width='47%' >বিবরণ</td>
                                <td>ক্যাশ ডিপোজিট</td>
                                <td colspan="4"> টাকা</td>
                                <td>পয়সা</td>
                            </tr>

                            <tr>
                                <td>&nbsp</td>
                                <td class="normal-text"> ৳১০০০ X </td>
                                <td width='7%'>&nbsp</td>
                                <td width='7%'>&nbsp</td>
                                <td width='7%'>&nbsp</td>
                                <td width='7%'>&nbsp</td>
                                <td>&nbsp</td>
                            </tr>
                            <tr>
                                <td>&nbsp</td>
                                <td class="normal-text"> ৳৫০০ X </td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                            </tr>
                            <tr>
                                <td>&nbsp</td>
                                <td class="normal-text"> </td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                            </tr>
                            <tr>
                                <td>&nbsp</td>
                                <td class="normal-text">  </td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                                <td>&nbsp</td>
                            </tr>
                            <tr>
                                <td>কথায়: </td>
                                <td> মোট </td>
                                <?php
                                $total_amount = number_format($total_amount, 2);
                                $total_amount = str_replace(",", "", $total_amount);
                                $total_amount = str_pad($total_amount, 12, "0", STR_PAD_LEFT);

                                $flagNumber = 1;
                                $total_amount_tens = substr($total_amount, -2);
                                $total_amount_ten_thousands = substr($total_amount, -6, 3);
                                $total_amount_lakh = substr($total_amount, -8, 2);
                                $st = strlen($total_amount);
                                $total_amount_crore = substr($total_amount, -10, 2);
                                $total_amount_billion = substr($total_amount, 0, $st - 10);

                                if ($total_amount_billion > 0) {
                                    $flagNumber = 1;
                                } else {
                                    $total_amount_billion = "";
                                    $flagNumber = 0;
                                }

                                if ($total_amount_crore > 0 || $flagNumber == 1) {
                                    $flagNumber = 1;
                                } else {
                                    $total_amount_crore = "";
                                    $flagNumber = 0;
                                }

                                if ($total_amount_lakh > 0 || $flagNumber == 1) {
                                    $flagNumber = 1;
                                } else {
                                    $total_amount_lakh = "";
                                    $flagNumber = 0;
                                }
                                ?>

                                <td class="normal-text">
                                    <font face="Nikosh">
                                    {{ CommonFunction::convert2Bangla($total_amount_billion)}}
                                    </font></td>
                                <td class="normal-text">
                                    <font face="Nikosh">
                                    {{CommonFunction::convert2Bangla($total_amount_crore)}}
                                    </font></td>
                                <td class="normal-text">
                                    <font face="Nikosh">
                                    {{CommonFunction::convert2Bangla($total_amount_lakh)}}
                                    </font></td>
                                <td class="normal-text">
                                    <font face="Nikosh">
                                    {{CommonFunction::convert2Bangla($total_amount_ten_thousands) }}
                                    </font></td>
                                <td class="normal-text">
                                    <font face="Nikosh">
                                    {{CommonFunction::convert2Bangla($total_amount_tens)}}
                                    </font></td>
                            </tr>

                        </tbody>
                    </table>
                </td></tr>
            <tr><td>
                    <table class="table table-borderless cash" width='100%'>
                        <tbody>
                            <tr>
                                <td colspan="2">জমাদানকারীর নাম: </td>
                                <td colspan="5" style="border: 1px solid #ddd !important"> {!! $group_info->depositor_name !!} </td>
                            </tr>
                            <tr>
                                <td colspan="2">জমাদানকারীর ঠিকানা / NID: </td>
                                <td colspan="5" style="border: 1px solid #ddd !important">  {!! $group_info->depositor_address !!}  </td>
                            </tr>
                            <tr>
                                <td colspan="2">জমাদানকারীর মোবাইল নং: </td>
                                <td colspan="5" style="border: 1px solid #ddd !important">  {!! $group_info->depositor_mobile !!}  </td>
                            </tr>

                            <tr><td colspan="7"><br/> </td></tr>
                            <tr><td colspan="7"><br/> </td></tr>

                            <tr>
                                <td colspan="2">জমাদানকারীর স্বাক্ষর: </td>
                                <td colspan="3">গ্রহীতার স্বাক্ষর:
                                    &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp;
                                </td>
                                <td colspan="2"> অনুমোদনকারীর স্বাক্ষর </td>
                            </tr>
                        </tbody>
                    </table>
                </td></tr>
        </table>
    </div>

</body>