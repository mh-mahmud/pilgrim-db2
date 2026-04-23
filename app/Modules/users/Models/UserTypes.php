<?php

namespace App\Modules\Users\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class UserTypes extends Model {

    protected $table = 'user_types';
    protected $fillable = array(
        'id',
        'type_name',
        'is_registarable',
        'access_code',
        'permission_json',
        'status',
        'security_profile_id',
        'auth_token_type',
        'db_access_data',
        'max_sign_up',
        'user_manual_name',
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

    /*     * ********************** UserTypes Model Class ends here *************************** */
}
