<div class="panel-info">
    <div class="content">
        <div class="col-md-12">


            @if($flights)
                <div class="tab-pane  fade active in" id="trip">
                    <br/>
                    <div class="col-sm-6">
                        <h4 class="text-info">হজ ফ্লাইট</h4>
                        @if($flights && $flights->is_publish_flight=='Yes' || $flights->actualHajjFlight>0)
                            রেফারেন্স নম্বর : {{$flights->trip_no}} <br/>

                            @if($flight_data)
                                {{$flights->actualHajjFlight == 0?'সম্ভাব্য':''}}  ফ্লাইট: {{$flight_data->flight_code}} ({{$flight_data->route}})<br/>
                                <span class="small" style="color: gray;">{{$flight_data->flight_status}} {{$flight_data->flightTime}}</span> <br/>
                                <a href="https://www.flightradar24.com/flight/{{$flight_data->flightrader24code}}" target="_blank">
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
                            @if($flights->Location_maps)
                                <a href="https://www.google.com/maps/place/{{$flights->Location_maps}}" target="_blank">
                                    <img src="{{url('assets/images/google_maps1.png')}}" alt="Google MAP" width="75px">
                                </a>
                                @if($house_pictures)
                                    <button class="btn btn-xs btn-default house_picture" data-id="{{$house_pictures}}" type="button">
                                        বাড়ির ছবি
                                    </button>
                                @endif
                            @endif
                        @else
                            <span class="text-warning">হজ এজেন্টের নিকট থেকে বাড়ির তথ্য পাওয়া যায় নাই</span>
                        @endif

                    </div>
                    <div class="col-sm-6">
                        <h4 class="text-info">ফিরতি ফ্লাইট</h4>
                        @if($flights && $flights->rtn_is_publish_flight=='Yes')
                            রেফারেন্স নম্বর : {{$flights->rtn_trip_no}} <br/>
                            @if($return_flight_data)
                                ফ্লাইট: {{$return_flight_data->flight_code}} ({{$return_flight_data->route}})<br/>
                                <span class="small" style="color: gray;">{{$return_flight_data->flight_status}} {{$return_flight_data->flightTime}}</span> <br/>
                                <a href="https://www.flightradar24.com/flight/{{$return_flight_data->flightrader24code}}" target="_blank">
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

            </div>
        </div>
        <div class="col-md-12"><br/></div>

    </div>
</div>

