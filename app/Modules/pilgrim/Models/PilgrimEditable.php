<?php

namespace App\Modules\Pilgrim\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class PilgrimEditable extends Model {

    protected $table = 'pilgrims';
    protected $fillable = array(
        'group_id',
        'identity',
        'occupation',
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
        'birth_certificate',
        'gender',
        'marital_status',
        'user_type',
        'user_sub_type',
        'created_by',
        'updated_by',
        'sb_status_id',
        'sb_status_by',
        'group_payment_id',
        'district_id',
        'per_district_id',
        'thana_id',
        'per_thana_id',
    );

    public static function boot() {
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


    /*     * ******************End of Model Class***************** */
}
