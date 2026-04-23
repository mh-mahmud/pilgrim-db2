<?php

namespace App\Modules\GroupPayment\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use DB;
use Illuminate\Support\Facades\Auth;

class GroupPayment extends Model {

    protected $table = 'group_payment';
    protected $fillable = array(
        'id',
        'name',
        'tracking_no',
        'user_type',
        'user_sub_type',
        'voucher_date',
        'branch_code',
        'bank_id',
        'branch_id',
        'voucher_bank_id',
        'voucher_branch_id',
        'voucher_branch_code',
        'voucher_branch_name',
        'depositor_name',
        'depositor_address',
        'depositor_mobile',
        'is_archived',
        'is_govt',
        'is_locked'
    );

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

    public function getList() {
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);

        $data = GroupPayment::leftJoin('pilgrims', function($join)
        {
            $join->on('pilgrims.group_payment_id', '=', 'group_payment.id');
            $join->on('pilgrims.is_archived','=',DB::raw(0));
        })
        //leftJoin('pilgrims', 'pilgrims.group_payment_id', '=', 'group_payment.id')
        ->leftJoin('payment_status', 'group_payment.payment_status', '=', 'payment_status.id')
        ->groupBY('group_payment.id')
        ->where('group_payment.is_archived',0)
        ->where(function($query) use ($users_type, $type) {
            if ($users_type == '1x101') { //system admin
                // no condition for system admin
            } else if ($type[0] == '10') { // 10 is for DC User

                $query->where('group_payment.user_type', Auth::user()->user_type)
                    ->where('group_payment.user_sub_type', Auth::user()->user_sub_type);
            } else {
                $query->where('group_payment.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                ->where('group_payment.user_sub_type', '=', Auth::user()->user_sub_type)
                ;
            }
        })
        ->get(['group_payment.id', 'group_payment.name','group_payment.is_govt', 'group_payment.tracking_no', 'payment_status.status_name as payment_status', DB::raw('count(pilgrims.id) as pilgrims')]);
        return $data;
    }

    /*     * ********************** Model Class ends here *************************** */
}
