<?php

namespace App\Modules\Sb\Models;


use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class CsvDetails extends Model {

    protected $table = 'sb_csv_details';
    protected $fillable = [
        'sb_csv_id',
        'tracking_no',
        'serial_no',
        'name',
        'result',
        'ref_no',
        'date',
        'created_by',
        'is_archived',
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