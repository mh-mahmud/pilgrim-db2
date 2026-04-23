<?php

namespace App\Modules\Payment\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BankBranch extends Model {

    protected $table = 'bank_branches';
    protected $fillable = [
        'id',
        'bank_id',
        'name',
        'code',
        'district',
        'thana',
        'address',
        'manager_name',
        'manager_mobile',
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
