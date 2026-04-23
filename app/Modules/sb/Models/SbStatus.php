<?php namespace App\Modules\Sb\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SbStatus extends Model {

    protected $table = 'sb_status';
    protected $fillable = [
        'id',
        'status_code',
        'status',
        'status_en',
        'is_active',
        'publish',
        'downloadable'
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
