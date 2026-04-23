<?php namespace App\Modules\Pilgrim\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class PilgrimPriorityPrivate extends Model {

    protected $table = 'pilgrim_priority_private';
    protected $fillable = ['id','pilgrim_id','created_by','updated_by'];


    public static function boot()
    {
        if (Auth::user()) {
            parent::boot();
            // Before update
            static::creating(function ($post) {
                $post->created_by = CommonFunction::getUserId();
                $post->updated_by = CommonFunction::getUserId();
            });

            static::updating(function ($post) {
                $post->updated_by = CommonFunction::getUserId();
            });

        }
    }

}
