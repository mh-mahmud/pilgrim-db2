<?php

namespace App\Modules\Pilgrim\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class PassportPlace extends Model {

    protected $table = 'passport_issue_places';
    protected $fillable = array(
        'id',
        'place',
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
