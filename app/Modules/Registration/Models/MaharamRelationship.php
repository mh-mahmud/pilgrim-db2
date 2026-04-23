<?php namespace App\Modules\Registration\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MaharamRelationship extends Model {

	//
    protected $table = 'maharam_relationship';

    protected $filable = [];

    public static function boot() {
        if(Auth::user()) {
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
