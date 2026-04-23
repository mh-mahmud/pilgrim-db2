<?php

namespace App\Modules\RegistrationVoucher\Models;

use App\Libraries\CommonFunction;
use App\Modules\Pilgrim\Models\Pilgrim;
use Illuminate\Database\Eloquent\Model;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class RegVoucher extends Model {

    protected $table = 'registration_voucher';
    protected $fillable = array(
        'id',
        'name',
        'tracking_no',
        'user_type',
        'user_sub_type',
        'is_govt',
        'reg_payment_status',
        'is_locked',
        'bank_id',
        'branch_id',
        'bank_account_id',
        'hajj_package_id',
        'ref_no',
        'amount',
        'total_pilgrim',
        'voucher_branch_name',
        'voucher_date',
        'Voucher_bank_id',
        'voucher_branch_id',
        'voucher_receive_bank_id',
        'voucher_receive_branch_id',
        'depositor_name',
        'depositor_address',
        'depositor_mobile',
        'is_archived',
        'received_by',
        'received_at',
        'confirmed_by',
        'confirmed_at',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at'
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

        $data = RegVoucher::leftJoin('pilgrims', 'pilgrims.group_payment_id', '=', 'registration_voucher.id')
            ->leftJoin('payment_status', 'registration_voucher.reg_payment_status', '=', 'payment_status.id')
            ->groupBY('registration_voucher.id')
            ->where(function($query) use ($users_type, $type) {
                if ($users_type == '1x101') { //system admin
                    // no condition for system admin
                } else if ($type[0] == '12') {

                    $query->where('registration_voucher.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('registration_voucher.user_sub_type', '=', Auth::user()->user_sub_type)
                    ;
                } else {
                    $query->where('registration_voucher.user_type', Auth::user()->user_type)
                        ->where('registration_voucher.user_sub_type', Auth::user()->user_sub_type)
                        ->where('registration_voucher.created_by', '=', Auth::user()->id)
                    ;
                }
            })
            ->orderBy('registration_voucher.created_by', 'desc')
            ->get(['registration_voucher.id', 'registration_voucher.name','registration_voucher.is_govt', 'registration_voucher.tracking_no', 'payment_status.status_name as payment_status', DB::raw('count(pilgrims.id) as pilgrims')]);
        return $data;
    }

    public function getListForRegVoucher() {
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);

        $data = RegVoucher::leftJoin('pilgrims', function($join)
            {
                $join->on('pilgrims.reg_voucher_id', '=', 'registration_voucher.id');
                $join->on('pilgrims.is_archived','=',DB::raw(0));
            })
            //leftJoin('pilgrims', 'pilgrims.reg_voucher_id', '=', 'registration_voucher.id')
            ->leftJoin('payment_status', 'registration_voucher.reg_payment_status', '=', 'payment_status.id')
            ->leftJoin('hajj_packages', 'registration_voucher.hajj_package_id', '=', 'hajj_packages.id')
            ->leftJoin('hajj_sessions', 'hajj_packages.sessions_id', '=', 'hajj_sessions.id')
            ->groupBY('registration_voucher.id')
            ->where('hajj_packages.sessions_id','=',session('active_session'))
            ->where('registration_voucher.is_archived',0)
            ->where(function($query) use ($users_type, $type) {
                if ($type[0] == '12') {
                    $query->where('registration_voucher.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                        ->where('registration_voucher.user_sub_type', '=', Auth::user()->user_sub_type)
                    ;
                } else {
                    $query->where('registration_voucher.user_type', Auth::user()->user_type)
                        ->where('registration_voucher.user_sub_type', Auth::user()->user_sub_type)
                        ->where('registration_voucher.created_by', '=', Auth::user()->id)
                    ;
                }
            })
            ->orderBy('registration_voucher.created_by', 'desc')
            ->get(['registration_voucher.id', 'registration_voucher.name','registration_voucher.is_govt', 'registration_voucher.tracking_no', 'payment_status.status_name as payment_status', DB::raw('count(pilgrims.id) as pilgrims'), 'hajj_packages.caption as package']);
//        dd($data);
        return $data;
    }

    /**
     * @param $reg_voucher_id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public static function insertVoucherDetails($reg_voucher_id) {

        $voucher_info = RegVoucher::leftJoin('hajj_packages', 'hajj_packages.id', '=', 'registration_voucher.hajj_package_id')
            ->LeftJoin('hajj_sessions','hajj_sessions.id','=','hajj_packages.sessions_id')
            ->leftJoin('bank_account as bap', 'bap.id', '=', 'registration_voucher.bank_account_id')
            ->leftJoin('bank as bpself', 'bpself.id', '=', 'bap.bank_id')
            ->leftJoin('bank as bg', 'bg.id', '=', 'hajj_sessions.bank_id_govt')
            ->leftJoin('bank as bp', 'bp.id', '=', 'hajj_sessions.bank_id_pvt')
            ->leftJoin('agency', 'agency.id', '=', 'hajj_packages.agency_id')
            ->leftJoin('bank_branches as bbpself', 'bbpself.code', '=', 'registration_voucher.branch_id')
            ->where('registration_voucher.id',$reg_voucher_id)
            ->first([
                'bpself.id as pvt_self_bank_id',
                'bpself.name as pvt_self_bank_name',
                'bbpself.name as pvt_self_bank_branch_name',
                'agency.name as agency_name',
                'bap.account_holder as pvt_self_bank_account_name',
                'bap.account_no as pvt_self_bank_account_no',
                'hajj_packages.caption as package_name',
                'hajj_packages.package_amount',
                'hajj_sessions.bank_id_govt',
                'hajj_sessions.bank_id_pvt',
                'hajj_sessions.branch_id_govt',
                'hajj_sessions.branch_id_pvt',
                'hajj_sessions.account_number_govt',
                'hajj_sessions.account_number_pvt',
                'hajj_sessions.min_pkg_amt_private',
                'hajj_sessions.prv_pkg_amt_2gvt',
                'hajj_sessions.adjustable_amount_govt',
                'hajj_sessions.adjustable_amount_pvt',
                'hajj_sessions.payement_allowed_govt',
                'hajj_sessions.payement_allowed_pvt',
                'hajj_sessions.payment_approved_govt',
                'hajj_sessions.payment_approved_pvt',
                'registration_voucher.id as id',
                'registration_voucher.name as voucher_name',
                'registration_voucher.branch_id',
                'registration_voucher.ref_no',
                'registration_voucher.tracking_no',
                'registration_voucher.depositor_name',
                'registration_voucher.reg_payment_status as reg_payment_status',
                'registration_voucher.updated_at',
                'registration_voucher.updated_by',
                'registration_voucher.is_govt'
            ]);

        $paymentPilgrimsInfo = Pilgrim::where('reg_voucher_id', $voucher_info->id)->where("pilgrims.is_archived", '=', 0)->get();

        $total_package_amount = 0;
        $total_adjusted_amount = 0;
        $total_prv_pkg_amt_2gvt = 0;
        $total_remaining_amount = 0;
        $no_of_pilgrim=0;
        DB::beginTransaction();
        $delete= RegVoucherDetails::where('reg_voucher_id',$reg_voucher_id)->delete();

        foreach ($paymentPilgrimsInfo as $pilgrim) {
            $no_of_pilgrim++;

            // Calculation amount for master voucher information

            if ($pilgrim->is_govt == 'Government') {
                $total_package_amount += $voucher_info->package_amount;
                $total_adjusted_amount += $voucher_info->adjustable_amount_govt;
                $total_remaining_amount += $voucher_info->package_amount - $voucher_info->adjustable_amount_govt;
            } elseif ($pilgrim->is_govt == 'Private') {
                $total_package_amount += $voucher_info->package_amount;
                $total_adjusted_amount += $voucher_info->adjustable_amount_pvt;
                $total_prv_pkg_amt_2gvt += $voucher_info->prv_pkg_amt_2gvt;
                $total_remaining_amount += $voucher_info->package_amount - ($voucher_info->adjustable_amount_pvt + $voucher_info->prv_pkg_amt_2gvt);
            }

            // Store Voucher Details Data

            $voucherDetails = new RegVoucherDetails();
            $voucherDetails->pilgrim_id = $pilgrim->id;
            $voucherDetails->reg_voucher_id = $reg_voucher_id;
            $voucherDetails->package_amount = $voucher_info->package_amount;
            if ($pilgrim->is_govt == 'Government') {
                $voucherDetails->adjusted_amount = $voucher_info->adjustable_amount_govt;
                $voucherDetails->prv_pkg_amt_2gvt = 0;
                $voucherDetails->remaining_amount = $voucher_info->package_amount - $voucher_info->adjustable_amount_govt;
            } elseif ($pilgrim->is_govt == 'Private') {
                $voucherDetails->adjusted_amount = $voucher_info->adjustable_amount_pvt;
                $voucherDetails->prv_pkg_amt_2gvt = $voucher_info->prv_pkg_amt_2gvt;
                $voucherDetails->remaining_amount = $voucher_info->package_amount - ($voucher_info->adjustable_amount_pvt + $voucher_info->prv_pkg_amt_2gvt);
            }
            $insert=$voucherDetails->save();
        }

        if($insert){
            $regVoucherMasterData = RegVoucher::findOrFail($reg_voucher_id);
            //$regVoucherMasterData->total_pilgrim = $no_of_pilgrim;
            $regVoucherMasterData->total_package_amount = $total_package_amount;
            $regVoucherMasterData->total_adjusted_amount = $total_adjusted_amount;
            $regVoucherMasterData->total_prv_pkg_amt_2gvt = $total_prv_pkg_amt_2gvt;
            $regVoucherMasterData->total_remaining_amount = $total_remaining_amount;
            if ($pilgrim->is_govt == 'Government') {
                $regVoucherMasterData->session_bank_id = $voucher_info->bank_id_govt;
                $regVoucherMasterData->session_branch_id = $voucher_info->branch_id_govt;
                $regVoucherMasterData->session_account_number =$voucher_info->account_number_govt;
            } elseif ($pilgrim->is_govt == 'Private') {
                $regVoucherMasterData->session_bank_id = $voucher_info->bank_id_pvt;
                $regVoucherMasterData->session_branch_id = $voucher_info->branch_id_pvt;
                $regVoucherMasterData->session_account_number =$voucher_info->account_number_pvt;
            }
            $update = $regVoucherMasterData->save();
        }


        if($insert && $update){
            DB::commit();
            return true;
        }
        else{
            DB::rollback();
            return false;
        }

    }





    /*     * ********************** Model Class ends here *************************** */
}
