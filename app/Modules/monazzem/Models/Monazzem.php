<?php

namespace App\Modules\Monazzem\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class Monazzem extends Model {

    protected $table = 'monazzem';
    protected $fillable = array(
        'id',
        'agency_id',
        'monazzem_name',
        'monazzem_father',
        'monazzem_grandpa',
        'monazzem_ancestry',
        'monazzem_passport',
        'monazzem_nationality',
        'monazzem_nid',
        'monazzem_dob',
        'mona_building',
        'mona_road',
        'mona_post_box',
        'mona_post_code',
        'mona_phone',
        'mona_fax',
        'monazzem_mobile_bd',
        'monazzem_mobile_sa',
        'is_locked',
        'is_archived',
        'is_active',
        'created_by',
        'updated_by',
    );

    public static function boot() {
        parent::boot();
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
