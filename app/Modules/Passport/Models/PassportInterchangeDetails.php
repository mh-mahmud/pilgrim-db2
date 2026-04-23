<?php

namespace App\Modules\Passport\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class PassportInterchangeDetails extends Model {

    protected $table = 'passport_interchange_details';
    protected $fillable = array(
        'id',
        'pilgrim_id',
        'master_id',
        'passport_no',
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

    /*     * ******************End of Model Class***************** */
}
