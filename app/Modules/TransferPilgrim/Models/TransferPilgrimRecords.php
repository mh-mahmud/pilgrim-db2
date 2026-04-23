<?php

namespace App\Modules\TransferPilgrim\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class TransferPilgrimRecords extends Model
{

    protected $table = 'transfer_pilgrim_records';
    protected $fillable = [
        'id',
        'transfer_id',
        'pilgrim_id',
        'created_by',
        'created_at'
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
