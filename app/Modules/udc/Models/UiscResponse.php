<?php namespace App\Modules\Udc\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class UiscResponse extends Model {

    protected $table = 'uisc_response';
    protected $fillable = [
        'id',
        'caption',
        'responses',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];

    public static function boot()
    {
        parent::boot();
        // Before update
        static::creating(function($post)
        {
            $post->created_by = CommonFunction::getUserId();
            $post->updated_by = CommonFunction::getUserId();
        });

        static::updating(function($post)
        {
            $post->updated_by = CommonFunction::getUserId();
        });

    }
}
