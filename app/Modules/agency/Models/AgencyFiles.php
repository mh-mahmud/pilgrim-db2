<?php

namespace App\Modules\Agency\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class AgencyFiles extends Model {

    protected $table = 'agency_files';
    protected $fillable = array(
        'id',
        'agency_id',
        'caption',        
        'details',        
        'file_type',        
        'tag',        
        'is_locked',
        'is_archived',
        'is_active',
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
