<?php

namespace App\Modules\Payment\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RefundRequest extends Model {

    protected $table = 'refund_request';
    protected $fillable = [
        'id',
        'pilgrim_id',
        'bank_id',
        'branch_id',
        'branch_code',
        'refund_type',
        'serial',
        'is_govt',
        'amount',
        'refund_status',
        'is_archived',
        'is_approved',
        'created_by',
        'updated_by',
    ];

    public static function boot() {
        if (Auth::user()) {
            parent::boot();
            // Before update
            static::creating(function ($post) {
                $post->updated_by = CommonFunction::getUserId();
                $post->created_by = CommonFunction::getUserId();
            });

            static::updating(function ($post) {
                $post->updated_by = CommonFunction::getUserId();
            });
        }
    }
    /*     * ********************** Model Class ends here *************************** */
}
