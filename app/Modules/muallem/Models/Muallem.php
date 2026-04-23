<?php

namespace App\Modules\Muallem\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class Muallem extends Model {

    protected $table = 'muallem';
    protected $fillable = array(
        'id',
        'agency_id',
        'mua_name',
        'mua_no',
        'mua_phone',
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
