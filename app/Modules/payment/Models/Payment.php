<?php

namespace App\Modules\Payment\Models;

use App\Libraries\CommonFunction;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\GroupPayment\Models\GroupPayment;
use App\Modules\Pilgrim\Models\PilgrimPriorityGovt;
use App\Modules\Pilgrim\Models\PilgrimPriorityPrivate;
use App\Modules\Sb\Models\Sb;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Modules\Pilgrim\Models\Notification;
use Illuminate\Support\Facades\Session;

class Payment extends Model {

    protected $table = 'payment';
    protected $fillable = [
        'pilgrim_id',
        'payment_type',
        'amount',
        'details',
        'bank_id',
        'branch_id',
        'branch_code',
        'received_by',
        'received_at',
        'confirmed_by',
        'confirmed_at',
        'payment_status'
    ];

    public static function boot() {
        if (Auth::user()) {
            parent::boot();
            // Before update
            static::creating(function ($post) {
                $post->created_by = CommonFunction::getUserId();
                $post->updated_by = CommonFunction::getUserId();
            });

            static::updating(function ($post) {
                $post->updated_by = CommonFunction::getUserId();
            });
        }
    }

    public function getApprovedVoucherList() {
        $data = GroupPayment::leftJoin('pilgrims', function($join) {
            $join->on('pilgrims.group_payment_id', '=', 'group_payment.id');
            $join->on('pilgrims.is_archived', '=', DB::raw(0));
        })
            ->leftJoin('payment_status', 'pilgrims.payment_status', '=', 'payment_status.id')
            ->where('group_payment.bank_id', '=', Auth::user()->user_sub_type)
            ->where('group_payment.branch_id', '=', Auth::user()->bank_branch_id)
            ->where('group_payment.payment_status', 12) //12 for paid payment status
            ->groupBY('group_payment.id')
            ->orderBY('group_payment.updated_at', 'desc')
            ->get(['group_payment.id', 'group_payment.name', 'group_payment.tracking_no', 'payment_status.status_name as payment_status',
                DB::raw('count(pilgrims.id) as pilgrims')]);
        return $data;
    }

    public function approveTransaction($paymentId) {
        Session::flash('error', 'Single Payment not allowed Code P1002');
        return redirect('payment');

        // Start transaction!
        DB::beginTransaction();

        try {
            $payment = Payment::findOrFail($paymentId);
            if ($payment->payment_status != 11) {
                DB::rollback();
                Session::flash('error', 'Payment Not Approved (Payment status invalid), Please Try again');
                return redirect('payment');
            }
            $payment->confirmed_by = Auth::user()->id;
            $payment->confirmed_at = date('Y-m-d H:i:s');
            $payment->payment_status = 12; //12 for paid status
            $payment->save();

            $this->updatePilgrimSerialNo($payment->pilgrim_id);

            $report_data = array(
                'pilgrim_id' => $payment->pilgrim_id,
                'status_id' => 1,
                'details' => 'This is a new Pilgrim'
            );
            Sb::create($report_data);

            //sms notification
            $notification = new Notification();
            $notification->sendPaidSMS($payment->pilgrim_id, $payment->bank_id);


            // for single certificate (Disabled due to decision)
            //PdfGenerator::createSingleCertificate($payment->pilgrim_id);
        } catch (ValidationException $e) {
            // Rollback and then redirect
            // back to form with errors
            DB::rollback();
            return false;
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
        DB::commit();
        return true;
    }

    public function approveGroupTransaction($group_payment_id) {

        try {
            $notification = new Notification();
            $voucherInfo = GroupPayment::where('group_payment.id', $group_payment_id)->first(['payment_status','bank_id']);   //bank id find
            if ($voucherInfo->payment_status != 11) {
                Session::flash('error', 'Payment Not Approved (Payment status invalid), Please Try again');
                return redirect('payment');
            }
            DB::beginTransaction();
            // updating group_payment table with payment status 12
            GroupPayment::where('id', $group_payment_id)->update([
                'confirmed_by' => Auth::user()->id,
                'confirmed_at' => date('Y-m-d H:i:s'),
                'payment_status' => 12
            ]);

            // updating Payment table with payment status 12
            Payment::where('group_payment_id', $group_payment_id)->update([
                'confirmed_by' => Auth::user()->id,
                'confirmed_at' => date('Y-m-d H:i:s'),
                'payment_status' => 12
            ]);
            // for group/voucher certificate
            PdfGenerator::createGroupCertificate($group_payment_id);

            $pilgrims = Pilgrim::where(['group_payment_id'=> $group_payment_id,'is_archived'=>0])->get();
            foreach ($pilgrims as $pilgrim) {

                if ($pilgrim->payment_status != 11) {
                    DB::rollback();
                    return false;
                }
                if($this->updatePilgrimSerialNo($pilgrim)) {
                    Sb::create(array(
                        'pilgrim_id' => $pilgrim->id,
                        'status_id' => 1,
                        'details' => 'Payment approved'
                    ));
                    //sms notification
                    $notification->sendPaidSMS($pilgrim->id, $voucherInfo->bank_id);
                }else{
                    DB::rollback();
                    return false;
                }
            }
            DB::commit();
            return true;

        } catch (ValidationException $e) {
            DB::rollback();
            return false;
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
    }

    public function getGroupVoucherPendingList() {
        $data = GroupPayment::leftJoin('pilgrims', function($join) {
            $join->on('pilgrims.group_payment_id', '=', 'group_payment.id');
            $join->on('pilgrims.is_archived', '=', DB::raw(0));
        })
            ->leftJoin('payment_status', 'pilgrims.payment_status', '=', 'payment_status.id')
            ->where('group_payment.bank_id', '=', Auth::user()->user_sub_type)
            ->where('group_payment.branch_id', '=', Auth::user()->bank_branch_id)
            ->where('pilgrims.payment_status', 11) //11 for pending payment status
            ->where('group_payment.payment_status', 11) //11 for pending payment status
            ->groupBY('group_payment.id')
            ->get(['group_payment.id', 'group_payment.name', 'group_payment.tracking_no', 'payment_status.status_name as payment_status',
                DB::raw('count(pilgrims.id) as pilgrims')]);
        return $data;
    }

    public function updatePilgrimSerialNo($pilgrim)
    {
        try {
            $priority = null;
            if ($pilgrim->is_govt == 'Government') {
                PilgrimPriorityGovt::create(['id' => DB::raw('ifnull((select MAX(id) from pilgrim_priority_govt a1),0)+1'), 'pilgrim_id' => $pilgrim->id]);
                $priority = PilgrimPriorityGovt::where('pilgrim_id', $pilgrim->id)->first();
            } elseif ($pilgrim->is_govt == 'Private') {
                PilgrimPriorityPrivate::create(['id' => DB::raw('ifnull((select MAX(id) from pilgrim_priority_private a1),0)+1'), 'pilgrim_id' => $pilgrim->id]);
                $priority = PilgrimPriorityPrivate::where('pilgrim_id', $pilgrim->id)->first();
            }
            if ($priority) {
                $pilgrim->serial_no=$priority->id;
                $pilgrim->payment_status=12;
                $pilgrim->payment_by=CommonFunction::getUserId();
                $pilgrim->sb_status_id=1;
                $pilgrim->sb_status_by=CommonFunction::getUserId();
                $pilgrim->save();
                return true;
            } else {
                return false;
            }
        }catch (\Exception $e) {
            return false;
        }
    }

    /*     * ********************** Model Payment Class ends here *************************** */
}
