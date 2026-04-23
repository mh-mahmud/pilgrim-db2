<?php

namespace App\Modules\RegistrationVoucher\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use DB;
use Illuminate\Support\Facades\Auth;

class RegVoucherDetails extends Model {

    protected $table = 'registration_voucher_details';
    //protected $fillable = array(
//        'id',
//        'pilgrim_id',
//        'reg_voucher_id',
//        'package_amount',
//        'adjusted_amount',
//        'prv_pkg_amt_2gvt',
//        'reg_payment_status',
//        'is_locked',
//        'bank_id',
//        'branch_code',
//        'bank_account_id',
//        'hajj_package_id',
//        'ref_no',
//        'amount',
//        'total_pilgrim',
//        'voucher_branch_name',
//        'voucher_date',
//        'voucher_bank_id',
//        'depositor_name',
//        'depositor_address',
//        'depositor_mobile',
//        'received_by',
//        'received_at',
//        'confirmed_by',
//        'confirmed_at',
//        'created_by',
//        'created_at',
//        'updated_by',
//        'updated_at'
   // );

    public static function boot() {
        parent::boot();
        // Before update
        static::creating(function($post) {
            $post->created_by = CommonFunction::getUserId();
            $post->updated_by = CommonFunction::getUserId();
        });

        static::updating(function($post) {
            $post->updated_by = CommonFunction::getUserId();
        });
    }




    /*     * ********************** Model Class ends here *************************** */
}
