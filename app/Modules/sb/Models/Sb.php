<?php namespace App\Modules\Sb\Models;

use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Settings\Models\PilgrimListing;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Users\Models\SbDistricts;
use Illuminate\Database\Eloquent\Model;
use App\Libraries\CommonFunction;
use Illuminate\Support\Facades\Auth;
use App\Modules\Sb\Models\SbCsv;
use App\Modules\Settings\Models\Configuration;
use Illuminate\Support\Facades\DB;

class Sb extends Model {

    protected $table = 'sb_report';
    protected $fillable = [
        'pilgrim_id',
        'sb_status',
        'assigned_to',
        'district_id',
        'details',
        'is_archived',
        'sb_ref_no'
    ];

    public static function boot()
    {
        parent::boot();
        // Before update
        static::creating(function($post)
        {
            $post->created_by = CommonFunction::getUserId();
            $post->updated_by = CommonFunction::getUserId();
        });

        static::updating(function($post)
        {
            $post->updated_by = CommonFunction::getUserId();
        });

    }

    public function getList($sb_status, $request)
    {
        $districtId='pilgrims.district_id';
        $thanaId='pilgrims.thana_id';
        $districtValue='pilgrims.district';
        $thanaValue='pilgrims.police_station';
        if($request->get('address_type')=='Permanent'){
            $districtId='pilgrims.per_district_id';
            $thanaId='pilgrims.per_thana_id';
            $districtValue='pilgrims.per_district';
            $thanaValue='pilgrims.per_police_station';
        }
        return Pilgrim::where('pilgrims.sb_status_id',$sb_status)
            ->where('pilgrims.is_archived',0)
            ->where('pilgrims.payment_status',12)
            ->Where(function($query)
            {
                if(Auth::user()->user_type=='7x712'){

                }else if(Auth::user()->user_type=='7x711') {
                    $sbDistrict=SbDistricts::where('user_id',Auth::user()->id)->lists('district_id', 'district_id');
                    $query->whereIn('pilgrims.sb_district_id', $sbDistrict);
                }else {
                    $query->where('pilgrims.sb_district_id',Auth::user()->district)
                        ->where(function ($query) {
                            $query->where('pilgrims.sb_assigned_to',Auth::user()->id)
                                ->orwhere('pilgrims.sb_assigned_to',0);
                        });

                }
            })
            ->Where(function($query) use ($request){
                if( $request->get('district') == 0){
                    $query->where('identity', 'NID');
                }
            })
            ->Where(function($query) use ($request, $districtId, $thanaId,$districtValue,$thanaValue)
            {
                if($request->has('district')){
                    $query->Where(function($query) use ($request, $districtId,$districtValue) {
                        $district_name = AreaInfo::where('area_id',$request->get('district'))->pluck('area_nm_ban');
                        $query->where($districtId, $request->get('district'));
                        $query->orWhere($districtValue, $district_name);
                    });
                }
                if($request->has('thana')){
                    $query->Where(function($query) use ($request,  $thanaId,$thanaValue) {
                        $thana_name = AreaInfo::where('area_id',$request->get('thana'))->pluck('area_nm_ban');
                        $query->where($thanaId, $request->get('thana'));
                        $query->orWhere($thanaValue, $thana_name);
                    });

                }
            })
            ->take(5000)
            ->get(
                [
                    'pilgrims.id as id',
                    'full_name_english',
                    'tracking_no',
                    'pilgrims.sb_ref_no_1',
                    'pilgrims.sb_ref_no_2',
                    'pilgrims.sb_data_status',
                    DB::raw($districtValue.' district'),
                    DB::raw($thanaValue.' police_station'),
                    'birth_date',
                    'resident',
                    'nationality2',
                    'is_govt'
                ]
            );

    }

    public function getListNew($request)
    {
        $districtId='pilgrims.district_id';
        $thanaId='pilgrims.thana_id';
        $districtValue='pilgrims.district';
        $thanaValue='pilgrims.police_station';
        if($request->get('address_type')=='Permanent'){
            $districtId='pilgrims.per_district_id';
            $thanaId='pilgrims.per_thana_id';
            $districtValue='pilgrims.per_district';
            $thanaValue='pilgrims.per_police_station';
        }
        return PilgrimListing::where('pilgrim_listing.sb_verification',1)
            ->join('pilgrims','pilgrims.pilgrim_listing_id','=','pilgrim_listing.id')
            ->where('pilgrims.sb_status_id', 1)
            ->where('pilgrims.is_archived',0)
            ->where('pilgrims.payment_status',12)

            ->Where(function($query) use ($request){
                if( $request->get('district') == 0){
                    $query->where('identity', 'NID');
                }
            })
            ->Where(function($query) use ($request, $districtId, $thanaId,$districtValue,$thanaValue)
            {
                if($request->has('district')){
                    $query->Where(function($query) use ($request, $districtId,$districtValue) {
                        $district_name = AreaInfo::where('area_id',$request->get('district'))->pluck('area_nm_ban');
                        $query->where($districtId, $request->get('district'));
                        $query->orWhere($districtValue, $district_name);
                    });
                }
                if($request->has('thana')){
                    $query->Where(function($query) use ($request,  $thanaId,$thanaValue) {
                        $thana_name = AreaInfo::where('area_id',$request->get('thana'))->pluck('area_nm_ban');
                        $query->where($thanaId, $request->get('thana'));
                        $query->orWhere($thanaValue, $thana_name);
                    });

                }
            })
            ->take(5000)
            ->get(
                [
                    'pilgrims.id as id',
                    'pilgrims.full_name_english',
                    'pilgrims.tracking_no',
                    'pilgrims.father_name',
                    DB::raw($districtValue.' district'),
                    DB::raw($thanaValue.' police_station'),
                    'pilgrims.birth_date',
                    'pilgrims.is_govt'
                ]
            );

    }


    public function getSearchList($search_text)
    {

        $search_text = trim($search_text);
        $returnData = Pilgrim::leftJoin('sb_status','pilgrims.sb_status_id','=','sb_status.id')
            ->orderBy('full_name_english')
            ->where('pilgrims.payment_status',12)
            ->where('pilgrims.is_archived',0)
            ->where(function($query)
            {
            // This code for the  SB user to view self district Pilgrim with restriction

//                if(Auth::user()->user_type=='7x712'){
//
//                }
//                else if(Auth::user()->user_type=='7x711') {
//                    $sbDistrict=SbDistricts::where('user_id',Auth::user()->id)->lists('district_id', 'district_id');
//                        $query->whereIn('pilgrims.sb_district_id', $sbDistrict);
//                }else {
//                    $query->where('pilgrims.sb_district_id',Auth::user()->district)
//                        ->where('pilgrims.sb_assigned_to', Auth::user()->id)
//                        ->orwhere('pilgrims.sb_assigned_to', 0);
//                }
            })
            ->where(function($query) use ($search_text) {
                return $query->where('tracking_no',$search_text)
                    ->orWhere('national_id',"$search_text")
                    ->orWhere('birth_certificate',"$search_text");
            })
            ->limit(100)
            ->get(
                [
                    'pilgrims.id',
                    'full_name_english',
                    'tracking_no',
                    'father_name',
                    'sb_ref_no_1',
                    'district',
                    'police_station',
                    'birth_date',
                    'is_govt',
                    'status','status_en',

                ]
            );
        return $returnData;
    }

    public function getCvsList()
    {

        $result=  SbCsv::leftJoin('area_info', 'area_info.area_id', '=', 'sb_csv.district_id');
        if(Auth::user()->user_type == "7x713")
        {
            $result = $result->Join('users', 'users.id', '=', 'sb_csv.sb_user_id');
        }
        else
        {
            $result = $result->leftJoin('users', 'users.id', '=', 'sb_csv.sb_user_id');
        }

        $result = $result->leftJoin('users as createdUser', 'createdUser.id', '=', 'sb_csv.created_by')
                     ->orderBy('id', 'DESC')
                    ->get(['sb_csv.*','area_info.area_nm_ban as district_name','users.user_full_name as user_name','createdUser.user_full_name as created_by']);
        return $result;
    }

}
