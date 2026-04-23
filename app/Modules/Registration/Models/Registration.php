<?php namespace App\Modules\Registration\Models;

use App\Libraries\CommonFunction;
use App\Modules\Pilgrim\Models\Pilgrim;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Registration extends Model {

	//
    protected $table = 'pilgrims';

    protected $filable = ['reg_updated_by','is_registrable'];

    public static function boot() {
        if(Auth::user()) {
            parent::boot();
            // Before update
            static::creating(function ($post) {
                $post->reg_created_by = CommonFunction::getUserId();
                $post->reg_updated_by = CommonFunction::getUserId();
            });

            static::updating(function ($post) {
                $post->reg_updated_by = CommonFunction::getUserId();
            });
        }
    }

    public function getList() {
        $fields = [
            'pilgrims.id',
            'pilgrims.is_govt',
            'pilgrims.tracking_no',
            'full_name_bangla',
            'full_name_english',
            'national_id',
            'birth_date',
            'serial_no',
            'resident',
            'nationality2',
            'district',
            'pilgrims.payment_status',
            'pilgrims.created_by',
            'rv.tracking_no as reg_voucher_tracking_no',
            'payment_status.status_name as payment_status_name',
            'hs.caption as hajj_session',
        ];

        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $result = Registration::
            leftJoin('registration_voucher as rv', 'rv.id', '=', 'pilgrims.reg_voucher_id')
            ->leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.reg_payment_status')
            ->leftJoin('pilgrim_listing as pl', 'pl.id', '=', 'pilgrims.pilgrim_listing_id')
            ->leftJoin('hajj_sessions as hs', 'hs.id', '=', 'pl.session_id')
            ->where('pilgrims.is_registrable',1)
            ->where('pilgrims.serial_no','>',0)
            ->where('pilgrims.is_archived',0)
            ->where('pilgrims.deleted',0)
            ->where(function($query) {
                $users_type = Auth::user()->user_type;
                $type = explode('x', $users_type);
                if ($type[0] == '12') { // 12 is for Agency Users
                    $query->where('pilgrims.reg_user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('pilgrims.reg_agency_id', '=', Auth::user()->user_sub_type)
                        ->where('pilgrims.is_govt', 'Private');
                }else {
                    $query->where('pilgrims.is_govt', 'Government')
                        ->where('pilgrims.reg_user_type', Auth::user()->user_type)
                        // needed to discuss
                        ->where('pilgrims.reg_agency_id', 0);
                }
            })
            ->orderBy('pilgrims.reg_created_at', 'desc')
            ->get($fields);
        return $result;
    }

    public function getRegPilgrimList($is_govt) {
        $fields = [
            'pilgrims.id',
            'pilgrims.is_govt',
            'pilgrims.tracking_no',
            'full_name_bangla',
            'full_name_english',
            'national_id',
            'birth_date',
            'serial_no',
            'resident',
            'pilgrims.serial_no',
            'nationality2',
            'district',
            'pilgrims.reg_payment_status',
            'registration_voucher.tracking_no as voucher',
            'pilgrim_listing.purpose',
        ];

        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $result = Registration::leftJoin('registration_voucher', 'registration_voucher.id', '=', 'pilgrims.reg_voucher_id')
            ->leftJoin('pilgrim_listing', 'pilgrim_listing.id', '=', 'pilgrims.pilgrim_listing_id')
            ->orderBy('pilgrims.created_at', 'desc')
            ->where('pilgrims.is_archived',0)
            ->where('pilgrims.is_registrable','=', \DB::raw('1'))
            ->where('pilgrims.reg_voucher_id', '=', 0)
            ->where(function($query){
                $query->where('pilgrims.maharam_id', '=', 0);
                $query->orWhere('pilgrim_listing.purpose', '=', 'special');
            })
            ->where('pilgrims.reg_payment_status', '=', 0)
            ->where('pilgrims.is_govt','=',$is_govt)
            ->where(function($query) use ($users_type, $type, $is_govt)
            {
                if ($type[0] == '10')
                { // 10 is for DC User/UNO/UDC
                    $query->where('pilgrims.reg_user_type', Auth::user()->user_type)
                        ->where('pilgrims.reg_agency_id', 0);
                }
                else
                {
                    $query->where('pilgrims.reg_user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('pilgrims.reg_agency_id', '=', Auth::user()->user_sub_type);
                }
            })
            ->get($fields);
        return $result;
    }

    public function getSearchList($search_text) {
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $returnData = Registration::leftJoin('pilgrim_groups', 'pilgrim_groups.id', '=', 'pilgrims.group_id')
            ->leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.reg_payment_status')
            ->leftJoin('pilgrim_listing as pl', 'pl.id', '=', 'pilgrims.pilgrim_listing_id')
            ->leftJoin('hajj_sessions as hs', 'hs.id', '=', 'pl.session_id')
            ->orderBy('pilgrims.created_at', 'desc')
            ->where(function($query) use ($search_text){
                $query->orWhere('tracking_no', "$search_text")
                ->orWhere('national_id', "$search_text");
            })
            ->where('pilgrims.is_archived',0)
            ->where(function($query) use ($users_type, $type)
            {
                if ($type[0] == '10')
                { // 10 is for DC User/UNO/UDC
                    $query->where('pilgrims.reg_user_type', Auth::user()->user_type)
                        ->where('pilgrims.reg_agency_id', 0);
                }
                else
                {
                        $query->where('pilgrims.reg_user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('pilgrims.reg_agency_id', '=', Auth::user()->user_sub_type);
                }
            })
            ->where('pilgrims.is_registrable',1)
            ->limit(100)
            ->get([
                'pilgrims.id',
                'tracking_no',
                'full_name_english',
                'father_name',
                'national_id',
                'mobile',
                'birth_date',
                'pilgrims.is_govt',
                'serial_no',
                'father_name',
                'district',
                'payment_status',
                'pilgrims.created_by',
                'pilgrim_groups.group_name',
                'payment_status.status_name as payment_status_name',
                'hs.caption as hajj_session',
            ]);
        return $returnData;
    }

    public static function isPassportUnique($passport_no){
        $count = Registration::where('passport_no',$passport_no)
                    ->where('is_registrable',1)
                    ->where('pilgrims.is_archived',0)
                    ->count();
            return $count==0;
    }

    public static function getEligiblePilgrimsForRegVoucher($users_type, $type, $management, $pilgrims){
        return  Pilgrim::leftJoin('pilgrim_listing', 'pilgrim_listing.id', '=', 'pilgrims.pilgrim_listing_id')
            ->where(function($query1) use ($users_type, $type, $management)
            {
                $query1 ->where([
                    'pilgrims.is_archived' => 0,
                    'pilgrims.reg_payment_status' => 0,
                    'pilgrims.is_registrable'=> \DB::raw('1'),
                    'pilgrims.reg_voucher_id'=> 0,
                    'pilgrims.is_govt'=>$management
                ]);
                if ($type[0] == '10'){ // 10 is for DC User/UNO/UDC
                    $query1->where('pilgrims.reg_user_type', Auth::user()->user_type)
                        ->where('pilgrims.reg_agency_id', 0);
                }else{
                    $query1->where('pilgrims.reg_user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('pilgrims.reg_agency_id', '=', Auth::user()->user_sub_type);
                }
            })
            ->where(function($query2) use ($pilgrims)
            {
                $query2->where(function($query3) use ($pilgrims)
                {
                    $query3->whereIn('pilgrims.id', $pilgrims)
                        ->where(function($query4){
                            $query4->where('pilgrims.gender', 'male')
                            ->where(function($query5){
                            //    $query5->where('pilgrims.gender', 'male')
                                $query5->where('pilgrims.identity', 'NID');
                            })
                            ->orWhere(function($query7){
                              //  $query7->where('pilgrims.gender', 'male')
                                $query7->where('pilgrims.identity', 'DOB')
                                    ->where('pilgrims.nationality2', '!=','""');
                            })
                            ->orWhere('pilgrim_listing.purpose', '=', 'special');
                        });
                });
                $query2->orWhere(function($query6) use ($pilgrims)
                {
                    $query6->whereIn('pilgrims.maharam_id', $pilgrims);
                });
            })->get(['pilgrims.id']);
    }

    public static function getRootEligiblePilgrimsForRegVoucher($users_type, $type, $management, $range_sql){
        return  Pilgrim::where([
            'pilgrims.is_archived' => 0,
            'pilgrims.maharam_id' => 0,
            'pilgrims.reg_payment_status' => 0,
            'pilgrims.is_registrable'=> \DB::raw('1'),
            'pilgrims.reg_voucher_id'=> 0,
            'pilgrims.is_govt'=>$management
        ])
            ->whereRaw($range_sql)
            ->where(function($query) use ($users_type, $type)
            {
                if ($type[0] == '10'){ // 10 is for DC User/UNO/UDC
                    $query->where('pilgrims.reg_user_type', Auth::user()->user_type)
                        ->where('pilgrims.reg_agency_id', 0);
                }else{
                    $query->where('pilgrims.reg_user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('pilgrims.reg_agency_id', '=', Auth::user()->user_sub_type);
                }
            });
    }

}
