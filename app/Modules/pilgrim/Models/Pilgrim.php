<?php

namespace App\Modules\Pilgrim\Models;

use App\Libraries\CommonFunction;
use App\Modules\Files\Models\ImgPilgrim;
use App\Modules\Registration\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Pilgrim extends Model {

    protected $table = 'pilgrims';
    protected $fillable = array(
        'group_id',
        'tracking_no',
        'identity',
        'full_name_bangla',
        'full_name_english',
        'father_name',
        'mother_name',
        'occupation',
        'birth_date',
        'mobile',
        'passport_no',
        'pass_type',
        'pass_issue_date',
        'pass_exp_date',
        'pass_issue_place',
        'pass_district',
        'pass_thana',
        'pass_village',
        'pass_post_code',
        'village_ward',
        'police_station',
        'district',
        'post_code',
        'per_village_ward',
        'per_police_station',
        'per_district',
        'per_post_code',
        'national_id',
        'birth_certificate',
        'gender',
        'spouse_name',
        'marital_status',
        'user_type',
        'user_sub_type',
        'reg_user_type',
        'reg_user_sub_type',
        'is_archived',
        'created_by',
        'updated_by',
        'is_govt',
        'sb_status_id',
        'sb_status_by',
        'payment_by',
        'payment_status',
        'serial_no',
        'group_payment_id',
        'reg_payment_id',
        'reg_payment_status',
        'reg_voucher_id',
        'dependent_id',
        'nationality2',
        'resident',
        'draft_data_validity',
        'transfer_stage_status',
        'pre_reg_agency_id',
        'district_id',
        'per_district_id',
        'thana_id',
        'per_thana_id',
    );

    public static function boot() {
        if(Auth::user()) {
            parent::boot();
            // Before update
            static::creating(function ($post) {
                $post->created_by = CommonFunction::getUserId();
                $post->updated_by = CommonFunction::getUserId();
            });

            static::updating(function ($post) {
                $post->updated_by = CommonFunction::getUserId();
            });
        }
    }

    public function getPilgrimList($not_paid=false, $is_govt='') {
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
            'is_registrable',
            'pilgrims.payment_status',
            'pilgrims.created_by',
            'pilgrim_groups.group_name',
            'group_payment.tracking_no as voucher',
            'payment_status.status_name as payment_status_name'
        ];

        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $result = Pilgrim::leftJoin('pilgrim_groups', 'pilgrim_groups.id', '=', 'pilgrims.group_id')
            ->leftJoin('group_payment', 'group_payment.id', '=', 'pilgrims.group_payment_id')
            ->leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.payment_status')
            ->orderBy('pilgrims.created_at', 'desc')
            ->where('pilgrims.is_archived',0)
            ->where(function($query) use ($users_type, $type, $not_paid, $is_govt)
            {
                if ($users_type == '1x101')
                { //system admin
                    // no condition for system admin
                }
                else if ($type[0] == '10')
                { // 10 is for DC User/UNO/UDC
                    $query->where('pilgrims.user_type', Auth::user()->user_type)
                        ->where('pilgrims.pre_reg_agency_id', 0)
                        ->where('pilgrims.created_by', Auth::user()->id);
                }
                else
                {
                    $query->where('pilgrims.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('pilgrims.pre_reg_agency_id', '=', Auth::user()->user_sub_type);
                }

                if($not_paid)
                {
                    $query->where('pilgrims.payment_status', 0);
                    $query->where('pilgrims.group_payment_id', 0);
                    $passMode=CommonFunction::passportMode();
                    if($passMode=='1') {
                        $query->where('pilgrims.passport_no', '!=', '');
                    }
                }
                if($is_govt != '')
                {
                    $query->where('pilgrims.dependent_id', 0);
                    $query->where('pilgrims.gender', 'male');
                    $query->where('pilgrims.identity', 'NID');
                    $query->where('pilgrims.is_govt', $is_govt);
                }


            })
            ->get($fields);
        return $result;
    }



    public function oldGetRegPilgrimList($not_paid=false, $is_govt='') {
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
        ];

        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $result = Pilgrim::leftJoin('registration_voucher', 'registration_voucher.id', '=', 'pilgrims.reg_voucher_id')
            ->leftJoin('pilgrim_listing', 'pilgrim_listing.id', '=', 'pilgrims.pilgrim_listing_id')
            ->orderBy('pilgrims.created_at', 'desc')
            ->where('pilgrims.is_archived',0)
            ->where('pilgrims.serial_no','>',0)
            //->where('pilgrim_listing.listing_type','=','primary')
            ->where('pilgrims.is_registrable','=', \DB::raw('1'))
            ->where(function($query) use ($users_type, $type, $not_paid, $is_govt)
            {
                if ($type[0] == '10')
                { // 10 is for DC User/UNO/UDC
                    $query->where('pilgrims.user_type', Auth::user()->user_type)
                        ->where('pilgrims.pre_reg_agency_id', Auth::user()->user_sub_type);
                }
                else
                {
                    $query->where('pilgrims.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('pilgrims.pre_reg_agency_id', '=', Auth::user()->user_sub_type);
                }

                if($not_paid)
                {
                    $query->where('pilgrims.reg_payment_status', 0);
                    $query->where('pilgrims.reg_voucher_id', 0);
                    $passMode=CommonFunction::passportMode();
                    if($passMode=='1') {
                        $query->where('pilgrims.passport_no', '!=', '');
                    }
                }
                if($is_govt != '')
                {
                    $query->where('pilgrims.dependent_id', 0);
                    $query->where('pilgrims.identity', 'NID');
                    $query->where('pilgrims.is_govt', $is_govt);
                }


            })
            ->get($fields);
        return $result;
    }

//
//    public function getRegPilgrimList() {
//        $fields = [
//            'pilgrims.id',
//            'pilgrims.is_govt',
//            'pilgrims.tracking_no',
//            'full_name_bangla',
//            'full_name_english',
//            'national_id',
//            'birth_date',
//            'serial_no',
//            'resident',
//            'nationality2',
//            'district',
//            'pilgrims.reg_payment_status',
//            'pilgrims.created_by',
//            'registration_voucher.tracking_no as voucher',
//
//        ];
//
//        $result = Pilgrim::leftJoin('registration_voucher', 'registration_voucher.id', '=', 'pilgrims.reg_payment_id')
//            ->orderBy('pilgrims.created_at', 'desc')
//            ->where('pilgrims.is_archived',0)
//            ->get($fields)
//        ->take(20);
//        return $result;
//    }

    public function getPilgrimNidList() {
        $fields = [
            'pilgrims.id',
            'national_id',
            'birth_date',
            'submitted_at',
            'pilgrims.created_by'
        ];
        $result = PilgrimNid::orderBy('pilgrims.created_at', 'desc')
            ->get($fields);
        return $result;
    }

    public function getSearchList($search_text) {
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $returnData = Pilgrim::leftJoin('pilgrim_groups', 'pilgrim_groups.id', '=', 'pilgrims.group_id')
            ->leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.payment_status')
            ->orderBy('pilgrims.created_at', 'desc')
            ->Where(function($query) use ($search_text) {
                return $query->like('full_name_english', $search_text)
                    ->orWhere('tracking_no', "$search_text")
                    ->orWhere('national_id', "$search_text");
            })
            ->where('pilgrims.is_archived',0)
            ->where(function($query) use ($users_type, $type)
            {
                if ($type[0] == '10')
                { // 10 is for DC User/UNO/UDC
                    $query->where('pilgrims.user_type', Auth::user()->user_type)
                        ->where('pilgrims.pre_reg_agency_id', 0);
                }
                else
                {
                    $query->where('pilgrims.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('pilgrims.pre_reg_agency_id', '=', Auth::user()->user_sub_type);
                }
            })
            ->limit(100)
            ->get([
                'pilgrims.id',
                'tracking_no',
                'full_name_english',
                'father_name',
                'national_id',
                'mobile',
                'birth_date',
                'serial_no',
                'father_name',
                'district',
                'payment_status',
                'pilgrims.created_by',
                'pilgrim_groups.group_name',
                'payment_status.status_name as payment_status_name'
            ]);
        return $returnData;
    }


    public static function getEligiblePilgrimsForPreRegVoucher($users_type, $type, $management, $pilgrims){
        return  Pilgrim::where(function($query1) use ($users_type, $type, $management)
            {
                $query1->where([
                    'is_archived'=>0,
                    'group_payment_id'=>0,
                    'payment_status'=>0,
                    'is_govt'=>$management
                ]);
                if ($type[0] == '10')
                { // 10 is for DC User/UNO/UDC
                    $query1->where('pilgrims.user_type', Auth::user()->user_type)
                        ->where('pilgrims.pre_reg_agency_id', 0);
                }
                else
                {
                    $query1->where('pilgrims.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('pilgrims.pre_reg_agency_id', '=', Auth::user()->user_sub_type);
                }
            })
            ->where(function($query2) use ($pilgrims)
                {
                    $query2->where(function($query3) use ($pilgrims)
                    {
                        $query3->whereIn('id', $pilgrims)
                            ->where('pilgrims.identity', 'NID')
                            ->where('pilgrims.dependent_id', 0)
                            ->where('pilgrims.gender', 'male');

                    });
                    $query2->orWhere(function($query4) use ($pilgrims)
                    {
                        $query4->whereIn('dependent_id', $pilgrims);
                            //->whereNotIn('id', $pilgrims);
                    });
                })

            ->get(['pilgrims.id']);
    }
    public static function checkImageAndPermanentAddress($pilgrims){

        $failTrackingNo='';
        foreach($pilgrims as $pilgrim){
            $pilgrimInfo=Pilgrim::find($pilgrim->id);
            $profile_pic = ImgPilgrim::where(['ref_id' => $pilgrim->id])
                ->where(function($query){
                    $query->whereNotNull('details')
                    ->where('details','!=','');
                })
                ->count();

            // If pilgrim pic or district, thana id is not set yet
            if(!$profile_pic || (!$pilgrimInfo->per_district_id || !$pilgrimInfo->per_thana_id || !$pilgrimInfo->district_id || !$pilgrimInfo->thana_id)){
                $failTrackingNo.=$pilgrimInfo->tracking_no.', ';
            }
        }
        if($failTrackingNo == ''){
            return true;
        }
        $failTrackingNo = chop($failTrackingNo,", ");
        return $failTrackingNo;
    }

//    public static function getRootEligiblePilgrimsForPreRegVoucher($users_type, $type, $management, $range_sql){
//        return  Pilgrim::where([
//            'pilgrims.is_archived' => 0,
//            'pilgrims.maharam_id' => 0,
//            'pilgrims.reg_payment_status' => 0,
//            'pilgrims.is_registrable'=> \DB::raw('1'),
//            'pilgrims.reg_voucher_id'=> 0,
//            'pilgrims.is_govt'=>$management
//        ])
//            ->whereRaw($range_sql)
//            ->where(function($query) use ($users_type, $type)
//            {
//                if ($type[0] == '10'){ // 10 is for DC User/UNO/UDC
//                    $query->where('pilgrims.reg_user_type', Auth::user()->user_type)
//                        ->where('pilgrims.reg_user_sub_type', Auth::user()->user_sub_type);
//                }else{
//                    $query->where('pilgrims.reg_user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
//                        ->where('pilgrims.reg_user_sub_type', '=', Auth::user()->user_sub_type);
//                }
//            });
//    }


    public function getPilgrimListForTransfer($job_id='',$job_type='') {

        $fields = [
            'pilgrims.id',
            'pilgrims.tracking_no',
            'pilgrims.full_name_bangla',
            'pilgrims.full_name_english',
            'pilgrims.national_id',
            'pilgrims.birth_date',
            'pilgrims.serial_no',
            'payment_status.status_name as payment_status_name',
            'pilgrims.reg_payment_status'
        ];
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $result = Pilgrim::leftJoin('pilgrim_groups', 'pilgrim_groups.id', '=', 'pilgrims.group_id')
            ->leftJoin('group_payment', 'group_payment.id', '=', 'pilgrims.group_payment_id')
            ->leftJoin('payment_status', 'payment_status.id', '=', 'pilgrims.payment_status')
            ->leftJoin(HMIS_DB . '.hmis_pilgrims','hmis_pilgrims.ref_pilgrim_id','=','pilgrims.id');
            //->leftJoin('pilgrim_listing', 'pilgrim_listing.id', '=', 'pilgrims.pilgrim_listing_id')
			//->leftJoin('hajj_sessions', 'hajj_sessions.id', '=', 'pilgrim_listing.session_id')
        if($job_type == 1)
        {
            $result = $result->where('pilgrims.reg_payment_status',0)
            ->where('pilgrims.reg_voucher_id',0);
        }
        else if($job_type == 2)
        {
            $result = $result->where('pilgrims.reg_payment_status',12)
                ->where('pilgrims.reg_voucher_id','!=',0)
                ->whereNull('hmis_pilgrims.pid');
        }
        $result = $result->orderBy('pilgrims.created_at', 'desc')
            ->where('pilgrims.is_archived',0)
            ->where('pilgrims.payment_status',12)
            ->where('pilgrims.transfer_id',0)
//            ->where('pilgrims.reg_payment_status',0)
//            ->where('pilgrims.reg_voucher_id',0)
			->where('pilgrims.serial_no','>',0)
			//->where('pilgrim_listing.is_registrable',1)
            ->where(function($query) use ($users_type, $type,$job_type)
            {
                if ($type[0] == '10')
                { // 10 is for DC User/UNO/UDC
                    $query->where('pilgrims.user_type', Auth::user()->user_type)
                        ->where('pilgrims.pre_reg_agency_id', 0);
                }
                else
                {
                    if($job_type == 1)
                    {
                        $query->where('pilgrims.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                            ->where('pilgrims.pre_reg_agency_id', '=', Auth::user()->user_sub_type);
                    }
                    else if($job_type == 2)
                    {
                        $query->where('pilgrims.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                            ->where('pilgrims.reg_agency_id', '=', Auth::user()->user_sub_type);
                    }
                }
            })
            ->get($fields);
//        dd($result);
        return $result;
    }

    public function scopeLike($query, $field, $value)
    {
        return $query->where($field, 'LIKE', "%$value%");
    }

    public function scopeOrLike($query, $field, $value)
    {
        return $query->orWhere($field, 'LIKE', "%$value%");
    }

    public function showCreationInfo($updated_at = '', $updated_by = '')
    {
        $update_was = 'Unknown';
        if ($updated_at) {
            $update_was = Carbon::createFromFormat('Y-m-d H:i:s', $updated_at)->diffForHumans();
        }

        $user_name = 'Unknown';
        if ($updated_by)
        {
            $name = User::where('id', $updated_by)->first();
            if ($name)
            {
                $user_name = $name->user_full_name;
            }
        }
        return '<span class="help-block">Created on : <i>' . $update_was . '</i> by <b>' . $user_name . '</b></span>';
    }

    /*     * ******************End of Model Class***************** */
}
