<?php

namespace App\Modules\Passport\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PassportInterchangeMaster extends Model {

    protected $table = 'passport_interchange_master';
    protected $fillable = array(
        'id',
        'receive_reason_id',
        'no_of_pilgrim',
        'locker_no',
        'comment',
        'status',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at'
    );


    public static function boot() {
        if(Auth::user()) {
            parent::boot();
            // Before update
            static::creating(function($post) {
                $post->created_by = CommonFunction::getUserId();
                $post->updated_by = CommonFunction::getUserId();
            });

            static::updating(function($post) {
                $post->updated_by = CommonFunction::getUserId();
            });
        }
    }


    public function getPassportMasterData($type=null) {
        DB::statement(DB::raw('set @rownum=0'));
        $data = PassportInterchangeMaster::leftJoin('passport_interchange_reason', 'passport_interchange_reason.id', '=', 'passport_interchange_master.receive_reason_id')
            ->leftJoin('passport_interchange_details','passport_interchange_details.master_id','=','passport_interchange_master.id')
            ->where('passport_interchange_reason.type', $type)
            ->orderBy('passport_interchange_master.created_at', 'desc')
            ->groupBy('passport_interchange_master.id')
            ->get([DB::raw('@rownum  := @rownum  + 1 AS rownum'),'passport_interchange_master.*','passport_interchange_reason.reason_bn','passport_interchange_reason.reason_en',DB::raw('group_concat(passport_interchange_details.passport_no SEPARATOR ", ") as passports')]);
        return $data;
    }


    /*     * ******************End of Model Class***************** */
}
