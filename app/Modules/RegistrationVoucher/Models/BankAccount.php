<?php

namespace App\Modules\RegistrationVoucher\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model {

    protected $table = 'bank_account';
    protected $fillable = array(
        'id',
        'account_holder',
        'account_no',        
        'bank_id',        
        'branch_id',
        'is_govt',        
        'user_type',
        'user_sub_type',
        'status',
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
