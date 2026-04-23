<?php

namespace App\Modules\Agency\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class FileTypes extends Model {

    protected $table = 'agency_file_types';
    protected $fillable = array(
        'id',
        'name',
        'created_by',
        'updated_by'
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
