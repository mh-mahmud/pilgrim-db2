<div class="row">
    <div class="col-lg-12">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs">
            @if($pilgrimOtherInfo->guide_id || $pilgrimOtherInfo->muallem_id)
                <li class="active in"><a href="#monazzemGuide" data-toggle="tab" aria-expanded="false"> গাইড ও মোনাজ্জেম তথ্য </a></li>
            @endif
            @if(isset($flights))
                <li class=""><a href="#trip" data-toggle="tab" aria-expanded="false">ভ্রমণ সংক্রান্ত তথ্য </a></li>
            @endif
            @if(false)
                <li class=""><a href="#muallem" data-toggle="tab" aria-expanded="true">বিবিধ তথ্য </a></li>
            @endif
        </ul>

        <!-- Tab panes -->
        <div class="tab-content">
            @if($pilgrimOtherInfo->guide_id || $pilgrimOtherInfo->muallem_id)
                <div class="tab-pane fade active in" id="monazzemGuide">
                    <br/>
                    <div class="col-sm-6">
                        <div class="col-sm-4">
                            @if(isset($images[$pilgrimOtherInfo->guide_id]))
                                @if(!isset($_GET['app_key']))
                                    <img src="{{ $images[$pilgrimOtherInfo->guide_id] }}" alt="{!! $pilgrimOtherInfo->guide_name !!}" class="img-responsive img-circle" width="80">
                                @endif
                            @endif
                        </div>

                        <div class="col-sm-8">
                            <h4 class="text-info">হজ গাইড </h4>
                            @if($pilgrimOtherInfo->guide_id)
                                {{$pilgrimOtherInfo->guide_name}}
                                <br/>
                                PID: {{$pilgrimOtherInfo->guide_pid}}
                                <br/>ফোন : {{$pilgrimOtherInfo->guide_mobile}}
                            @else
                                <span class="text-warning">হজ এজেন্টের নিকট থেকে  তথ্য পাওয়া যায় নাই </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="col-sm-4">
                            @if(isset($monazzemInfo) && ($monazzemInfo->id >0))
                                <img src="{{ $monazzemInfo->details }}" alt="{!! $monazzemInfo->monazzem_name !!}" class="img-responsive img-circle" width="80">
                            @endif
                        </div>
                        <div class="col-sm-8">
                            <h4 class="text-info">মোনাজ্জেম</h4>
                            {{@$monazzemInfo->monazzem_name}}<br/>
                            ফোন: {{@$monazzemInfo->monazzem_mobile_bd}}<br/>
                            সৌদি: {{@$monazzemInfo->monazzem_mobile_sa}}
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-12">
                        <hr/>
                    </div>
                    <div class="col-sm-6">
                        <div class="col-sm-4">
                            <br/>
                            <h3>{{@$flights->muallem_no}}</h3>
                        </div>
                        <div class="col-sm-8">
                            <h4 class="text-info">মক্তব /মোয়াল্লেম </h4>
                            @if(@$flights->muallem_id)
                                {{@$flights->muallem_name}}<br/>
                                ফোন {{@$flights->muallem_mobile}}
                            @else
                                <span class="text-warning">হজ এজেন্টের নিকট থেকে  তথ্য পাওয়া যায় নাই</span>
                            @endif
                        </div>
                    </div>
                </div>

            @endif

            @if(isset($flights))
                {{--{{dd($flight_data)}}--}}
                <div class="tab-pane fade" id="trip">
                    <br/>
                    <div class="col-sm-6">
                        <h4 class="text-info">হজ ফ্লাইট</h4>
                        @if($flights && $flights->is_publish_flight=='Yes' || $flights->actualHajjFlight>0)
                            রেফারেন্স নম্বর : {{$flights->trip_no}} <br/>
                            তারিখ : {{$flights->trip_date}} <br/>

                            @if($flight_data)
                                ফ্লাইট: {{$flight_data->flight_code}} ({{$flight_data->route}})<br/> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                {{$flight_data->flight_status}} {{$flight_data->flightTime}} <br/>
                                <a href="https://www.flightradar24.com/flight/{{$flight_data->flightrader24code}}" target="_blank">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <img src="{{url('assets/images/flight_rader.png')}}" alt="FlightRader24" width="150px">
                                </a>
                            @else
                                <span class="text-warning">হজ এজেন্টের নিকট থেকে ফ্লাইট এর তথ্য পাওয়া যায় নাই</span>
                            @endif
                        @else
                            <span class="text-warning">হজ এজেন্টের নিকট থেকে ফ্লাইট এর তথ্য পাওয়া যায় নাই</span>
                        @endif
                        <br/>
                        <h4 class="text-info">মক্কার বাড়ি</h4>
                        @if($flights->is_publish_building=='Yes' || $flights->actualHajjFlight>0)
                            {{$flights->house}}
                            <br/>
                            <a href="https://www.google.com/maps/place/{{$flights->Location_maps}}" target="_blank">
                                <img src="{{url('assets/images/google_maps1.png')}}" alt="Google MAP" width="75px">
                            </a>
                        @else
                            <span class="text-warning">হজ এজেন্টের নিকট থেকে বাড়ির তথ্য পাওয়া যায় নাই</span>
                        @endif

                    </div>
                    <div class="col-sm-6">
                        <h4 class="text-info">ফিরতি ফ্লাইট</h4>
                        @if($flights && $flights->rtn_is_publish_flight=='Yes')
                            রেফারেন্স নম্বর : {{$flights->rtn_trip_no}} <br/>
                            তারিখ : {{$flights->rtn_trip_date}} <br/>
                            @if($return_flight_data)
                                ফ্লাইট: {{$return_flight_data->flight_code}} ({{$return_flight_data->route}})<br/> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                {{$return_flight_data->flight_status}} {{$return_flight_data->flightTime}} <br/>
                                <a href="https://www.flightradar24.com/flight/{{$return_flight_data->flightrader24code}}" target="_blank">
                                    &nbsp;&nbsp;&nbsp;
                                    <img src="{{url('assets/images/flight_rader.png')}}" alt="FlightRader24" width="150px">
                                </a>
                            @else
                                <span class="text-warning">হজ এজেন্টের নিকট থেকে ফ্লাইট এর তথ্য পাওয়া যায় নাই</span>
                            @endif
                        @else
                            <span class="text-warning">হজ এজেন্টের নিকট থেকে ফ্লাইট এর তথ্য পাওয়া যায় নাই</span>
                        @endif
                    </div>
                </div>
            @endif

            @if(false)
                <div class="tab-pane fade" id="muallem">
                    Others information will be write here

                </div>
            @endif
        </div>
    </div>
    <!-- /.col-lg-6 -->

</div>