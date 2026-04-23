<?php
/**
 * Created by PhpStorm.
 * User: habib
 * Date: 5/11/16
 * Time: 6:09 PM
 */

namespace App\Modules\Sb\Models;


use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class SbCsv extends Model {

    protected $table = 'sb_csv';
    protected $fillable = [
        'tracking_no',
        'district_id',
        'sb_user_id',
        'ref_no',
        'is_archived',
        'status'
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