<?php

namespace App\Modules\RegistrationPayment\Models;

use App\Modules\Payment\Models\BankBranch;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Libraries\CommonFunction;
use App\Modules\RegistrationVoucher\Models\RegVoucher;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Pilgrim\Models\Notification;
use App\Modules\Payment\Models\PdfGenerator;
use App\Modules\Pilgrim\Models\PilgrimPriorityGovt;
use App\Modules\Pilgrim\Models\PilgrimPriorityPrivate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class RegistrationPayment extends Model {

    protected $table = 'registration_payment';
    protected $fillable = array(
        'id',
        'pilgrim_id',
        'payment_type',
        'trnx_id',
        'package_amount',
        'adjusted_amount',
        'prv_pkg_amt_2gvt',
        'remaining_amount',
        'details',
        'reg_voucher_id',
        'bank_id',
        'branch_code',
        'is_archived',
        'received_by',
        'received_at',
        'confirmed_by',
        'confirmed_at',
        'reg_payment_status',
        'created_by',
        'updated_by',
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

    public function getVoucherPendingList() {
        $userBankBranchInfo= BankBranch::where('bank_id', Auth::user()->user_sub_type)
            ->where(function($query)
            {
                $query->where('code', Auth::user()->code)
                    ->orWhere('id', Auth::user()->bank_branch_id);
            })
            ->first();
        $data = RegVoucher::leftJoin('pilgrims', function($join) {
            $join->on('pilgrims.reg_voucher_id', '=', 'registration_voucher.id');
            $join->on('pilgrims.is_archived', '=', DB::raw(0));
        })
            ->leftJoin('payment_status', 'pilgrims.reg_payment_status', '=', 'payment_status.id')
            ->where('registration_voucher.voucher_receive_bank_id', '=', $userBankBranchInfo->bank_id)
            ->where('registration_voucher.voucher_receive_branch_id', '=', $userBankBranchInfo->id)
            ->where('pilgrims.reg_payment_status', 11) //11 for pending payment status
            ->where('registration_voucher.reg_payment_status', 11) //11 for pending payment status
            ->groupBY('registration_voucher.id')
            ->get(['registration_voucher.id', 'registration_voucher.name', 'registration_voucher.tracking_no', 'payment_status.status_name as payment_status',
                DB::raw('count(pilgrims.id) as pilgrims')]);
        return $data;
    }

    public function getApprovedVoucherList() {
        $userBankBranchInfo= BankBranch::where('bank_id', Auth::user()->user_sub_type)
            ->where(function($query)
            {
                $query->where('code', Auth::user()->code)
                    ->orWhere('id', Auth::user()->bank_branch_id);
            })
            ->first();
        $data = RegVoucher::leftJoin('pilgrims', function($join) {
            $join->on('pilgrims.reg_voucher_id', '=', 'registration_voucher.id');
            $join->on('pilgrims.is_archived', '=', DB::raw(0));
        })
            ->leftJoin('payment_status', 'pilgrims.reg_payment_status', '=', 'payment_status.id')
            ->where('registration_voucher.voucher_receive_bank_id', '=', $userBankBranchInfo->bank_id)
            ->where('registration_voucher.voucher_receive_branch_id', '=', $userBankBranchInfo->id)
            ->where('registration_voucher.reg_payment_status', 12) //12 for paid payment status
            ->groupBY('registration_voucher.id')
            ->orderBY('registration_voucher.updated_at', 'desc')
            ->get(['registration_voucher.id', 'registration_voucher.name', 'registration_voucher.tracking_no', 'payment_status.status_name as payment_status',
                DB::raw('count(pilgrims.id) as pilgrims')]);
        return $data;
    }

    public function approveTransaction($reg_voucher_id) {

        try {
            $voucherInfo = RegVoucher::findOrFail($reg_voucher_id);
            DB::beginTransaction();

            if ($voucherInfo->reg_payment_status != 11) {
                DB::rollback();
                Session::flash('error', 'Payment Not Approved (Payment status invalid), Please Try again');
                return redirect('registration-payment');
            }
            // updating registration_voucher table with payment status 12
            $voucherInfo->reg_payment_status=12;
            $voucherInfo->confirmed_by=CommonFunction::getUserId();
            $voucherInfo->confirmed_at=Carbon::now();
            $voucherInfo->save();

            // updating RegistrationPayment table with payment status 12
            RegistrationPayment::where('reg_voucher_id', $reg_voucher_id)->update([
                'reg_payment_status' => 12
            ]);

            $notification = new Notification();
            $voucher_receive_bank_id = $voucherInfo->voucher_receive_bank_id;
            $pilgrims = Pilgrim::where(['reg_voucher_id' => $reg_voucher_id, 'is_archived' => 0])->get();

            foreach ($pilgrims as $pilgrim) {
                if ($pilgrim->reg_payment_status != 11) {
                    DB::rollback();
                    return false;
                }
            // before testing feedback the SMS sending is off
                $notification->sendRegPaidSMS($pilgrim->id, $voucher_receive_bank_id);
            }
            PdfGenerator::createRegCertificate($reg_voucher_id);

            // update pilgrims reg_payment_status field
            Pilgrim::where('reg_voucher_id', $reg_voucher_id)->update(['reg_payment_status' => 12]);
            DB::commit();
            return true;

        } catch (ValidationException $e) {
            DB::rollback();
            echo $e->getMessage().' Line='.$e->getLine();
            exit;
            return false;
        } catch (\Exception $e) {
            DB::rollback();
            echo $e->getMessage().' Line='.$e->getLine();
            exit;
            return false;
        }
    }


    public static function createGroupCertificate($reg_voucher_id){
        $voucherInfo = RegVoucher::findOrFail($reg_voucher_id);
        if($voucherInfo->reg_payment_status == 12){
            $pdf_info_paid = PdfGenerator::where('ref_id',$reg_voucher_id)
                ->where('pdf_type',8)->first();
            if(!$pdf_info_paid) {
                PdfGenerator::create([
                    'ref_id' => $reg_voucher_id,
                    'pdf_type' => 8,
                    'status' => 0
                ]);
                //Also have to create document for all of the pilgrims of this group
                $pilgrims = Pilgrim::where('reg_voucher_id', $reg_voucher_id)->get();
                if ($pilgrims) {
                    foreach ($pilgrims as $pilgrim) {
                        PdfGenerator::create([
                            'ref_id' => $pilgrim->id,
                            'pdf_type' => 7,
                            'status' => 0
                        ]);
                    }
                }
            }
        }
        return PdfGenerator::where('ref_id',$reg_voucher_id)
            ->where('pdf_type',8)->first();
    }

//    public function updatePilgrimSerialNo($pilgrim_id) {
//        try {
//            $pilgrim = Pilgrim::findOrFail($pilgrim_id);
//
//            if ($pilgrim->is_govt == 'Government') {
//                PilgrimPriorityGovt::create(['id' => DB::raw('ifnull((select MAX(id) from pilgrim_priority_govt a1),0)+1'), 'pilgrim_id' => $pilgrim->id]);
//                $priority = PilgrimPriorityGovt::where('pilgrim_id', $pilgrim->id)->first();
//            } elseif ($pilgrim->is_govt == 'Private') {
//                PilgrimPriorityPrivate::create(['id' => DB::raw('ifnull((select MAX(id) from pilgrim_priority_private a1),0)+1'), 'pilgrim_id' => $pilgrim->id]);
//                $priority = PilgrimPriorityPrivate::where('pilgrim_id', $pilgrim->id)->first();
//            } else {
//                $priority = null;
//            }
//            if ($priority) {
//                Pilgrim::findOrFail($pilgrim->id)->update(
//                    [
//                        'serial_no' => $priority->id,
//                        'reg_payment_status' => 12, //12 for Paid status
//                        'reg_payment_by' => CommonFunction::getUserId(),
//                        'sb_status_id' => 1,
//                        'sb_status_by' => CommonFunction::getUserId()
//                    ]
//                );
//                return true;
//            } else {
//                return false;
//            }
//        } catch (\Exception $e) {
//            return false;
//        }
//    }

    /*     * *************************************************End of Model Class********************************************************** */
}
