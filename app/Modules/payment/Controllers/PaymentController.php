<?php

namespace App\Modules\payment\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Modules\GroupPayment\Models\GroupPayment;
use App\Modules\payment\Models\Config;
use App\Modules\payment\Models\Payment;
use App\Modules\Payment\Models\PdfGenerator;
use App\Modules\Payment\Models\RefundRequest;
use App\Modules\Pilgrim\Models\Notification;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Payment\Models\PdfFiles;
use App\Modules\Payment\Models\BankBranch;
use App\Modules\Pilgrim\Models\PilgrimPriorityGovt;
use App\Modules\Pilgrim\Models\PilgrimPriorityPrivate;
use App\Modules\RegistrationVoucher\Models\RegVoucher;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Settings\Models\Bank;
use App\Modules\Users\Models\UsersModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Libraries\Encryption;
use yajra\Datatables\Datatables;
use Maatwebsite\Excel\Excel;

class PaymentController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            \App::setLocale(Session::get('lang'));
        ACL::db_reconnect();
    }

    public function index() {
        return view("payment::pilgrim-list-bank");
    }

    public function create() {
        return view("payment::bank-payment");
    }

    public function searchPayment(Request $request) {
        if (!ACL::getAccsessRight('bankPayment', 'IP'))
            die('no access right!');
        $tracking_no = trim($request->get('tracking_no'));
        $prepix = substr($tracking_no, 0, 1);
        if ($prepix == 'G') {
            $payment_type = 1;
        } else {
            Session::flash('warning-message', 'Voucher not found, please try again [PC3001].');
            return redirect('payment/create')->withInput();
        }
        $paid_pilgrim_ids = array();
        $this->validate($request, [
            'tracking_no' => 'required'
        ]);


        // getting voucher info
        $voucher_info = GroupPayment::leftJoin('bank as b', 'group_payment.voucher_bank_id', '=', 'b.id')
            ->where('tracking_no', $tracking_no)
            ->first([
                'b.id as bank_id',
                'group_payment.id as id',
                'b.name as bank_name',
                'group_payment.branch_code as branch_code',
                'group_payment.ref_no',
                'group_payment.tracking_no',
                'group_payment.payment_status as payment_status',
                'group_payment.updated_at',
                'group_payment.updated_by',
                'group_payment.is_govt'
            ]);

        if (!$voucher_info) {
            Session::flash('warning-message', 'Voucher not found.');
            return redirect('payment/create')->withInput();
        }

        $pdf_info = PdfGenerator::where([
            'pdf_type' => 2,
            'ref_id' => $voucher_info->id,
            'status' => 1
        ])->first();
        if (!$pdf_info) {
            Session::flash('warning-message', 'Voucher not created yet. Please generate a Voucher first.');
            return redirect('payment/create')->withInput();
        }
        $userBankBranchInfo= BankBranch::where('id',Auth::user()->bank_branch_id)->first();
        if (!isset($userBankBranchInfo->id)) {
            Session::flash('error', 'Your branch is not allowed or you did not set your branch yet.[PC9001].');
            return redirect('payment/create')->withInput();
        }
        // getting payment or pilgrims info
        $pilgrims = Pilgrim::where('group_payment_id', $voucher_info->id)
            ->where("pilgrims.is_archived", 0)
            ->get();
        // getting pilgrims_pic
        foreach ($pilgrims as $pilgrim) {
            $paid_pilgrim_id = $this->is_NID_DOB_paid($pilgrim->id, $pilgrim->birth_date, $pilgrim->national_id, $pilgrim->birth_certificate);
            if (count($paid_pilgrim_id) > 0) {
                $paid_pilgrim_ids[] = $paid_pilgrim_id;
            }
            $pilgrim_pic[$pilgrim->id] = CommonFunction::getPicture('pilgrim', $pilgrim->id);
        }

        $fees = (object) [];
        $fees->REG_FEES = Config::where('caption', 'REG_FEES')->pluck('value');
        $fees->REG_DEPOSIT = Config::where('caption', 'REG_DEPOSIT')->pluck('value');
        $fees->REG_FEES_PRIVATE = Config::where('caption', 'REG_FEES_PRIVATE')->pluck('value');
        $fees->REG_DEPOSIT_PRIVATE = Config::where('caption', 'REG_DEPOSIT_PRIVATE')->pluck('value');
        // get payment voucher pin id
        $pin_code = PdfGenerator::where('pdf_type', 2)->where('ref_id',  $voucher_info->id)->first(['pin']);

        if($voucher_info->is_govt == 'Private') {
            $conf = Configuration::where('caption', 'PRE_REG_PRIVATE_PERIOD')->first();
        }elseif($voucher_info->is_govt == 'Government'){
            $conf = Configuration::where('caption', 'PRE_REG_GOVT_PERIOD')->first();
        }else{
            $conf = [];
        }
        $exist_quota_11 = Pilgrim::where('payment_status',11)->where('is_govt',$voucher_info->is_govt)->where('pilgrims.is_archived',0)->count();
        $exist_quota_12 = Pilgrim::where('payment_status',12)->where('is_govt',$voucher_info->is_govt)->where('pilgrims.is_archived',0)->count();
        return view('payment::bank-payment',
            compact(
                'pilgrims','fees', 'pilgrim_pic', 'voucher_info','paid_pilgrim_ids',
                'pin_code','conf','exist_quota_12','exist_quota_11'
            )
        );
    }

    public function is_NID_DOB_paid($id, $birth_date, $national_id, $birth_certificate) {
        $data = Pilgrim::where('id', '!=', $id)
            ->where(['birth_date' => $birth_date])
            ->where('pilgrims.is_archived',0)
            ->where(function($query) {
                $query->orWhere('payment_status', 11);
                $query->orWhere('payment_status', 12);
            })
            ->where(function($query) use($birth_certificate, $national_id) {
                $query->orWhere(['identity' => 'NID', 'national_id' => $national_id])
                    ->orWhere(['identity' => 'DOB', 'birth_certificate' => $birth_certificate]);
            })
            ->get(['id', 'tracking_no', 'full_name_english', 'identity', 'national_id', 'birth_certificate']);
        return $data;
    }

    public function submitGroupPayment(Request $request) {

        if (!ACL::getAccsessRight('bankPayment', 'IP'))
            die('no access right!');

        $this->validate($request, [
            'tracking_no' => 'required',
            'ref_no' => 'required'
        ]);

        $voucher_info = GroupPayment::where('tracking_no', Encryption::decodeId($request->get('tracking_no')))
            ->first();
        $management_type = $voucher_info->is_govt;
        $payment_submit_mode = 0;
        if($management_type=='Private'){
            $payment_submit_mode = Configuration::where('caption','PRIVATE_DATA_ENTRY_MODE')->pluck('value2');
        }elseif($management_type=='Government'){
            $payment_submit_mode = Configuration::where('caption','GOVT_DATA_ENTRY_MODE')->pluck('value2');
        }else{
            Session::flash('error', 'Invalid management [PC5002]');
            return redirect('payment')->withInput();
        }
        if($payment_submit_mode != 1){
            Session::flash('error', "Payment receive mode off for $management_type [PC5003]");
            return redirect('payment')->withInput();
        }
        if(Auth::user()->user_type != '11x421') {
            Session::flash('error', 'Payment can be collected by only bank user');
            return redirect('payment/create')->withInput();
        }

        $userBankBranchInfo= BankBranch::where('id',Auth::user()->bank_branch_id)->first();
        if (!isset($userBankBranchInfo->id)) {
            Session::flash('error', 'Your branch is not allowed or you did not set your branch yet. [PC9001].');
            return redirect('payment/create')->withInput();
        }

        CommonFunction::createAuditLog('payment.group-payment',$request);

        $pin_code = PdfGenerator::where('pdf_type', 2)->where('ref_id', $voucher_info->id)->pluck('pin');
        if ((!$request->has('pin') || $pin_code != $request->get('pin') || $pin_code == 0)) {
            Session::flash('error', 'Invalid Pin Number for ' . $voucher_info->tracking_no . ' or voucher data has been changed.');
            return redirect('payment')->withInput();
        }
        $ref_no = trim($request->get('ref_no'));
        $last_updated_at = Encryption::decodeId($request->get('last_updated_at'));
        $last_updated_by = Encryption::decodeId($request->get('last_updated_by'));

        $is_govt = $voucher_info->is_govt;
        if($is_govt == 'Private') {
            $conf = Configuration::where('caption', 'PRE_REG_PRIVATE_PERIOD')->first();
        }elseif($is_govt == 'Government'){
            $conf = Configuration::where('caption', 'PRE_REG_GOVT_PERIOD')->first();
        }else{
            Session::flash('error', 'Invalid Management Type GPC 1001.');
            return redirect('payment')->withInput();
        }


        $exist_quota_11 = Pilgrim::where('payment_status',11)->where('is_govt',$is_govt)->where('pilgrims.is_archived',0)->count();
        $exist_quota_12 = Pilgrim::where('payment_status',12)->where('is_govt',$is_govt)->where('pilgrims.is_archived',0)->count();

        $total_pilgrim = Pilgrim::where('group_payment_id', $voucher_info->id)->where("pilgrims.is_archived", '=', 0)->count();
        $total_exist = $total_pilgrim + $exist_quota_11+$exist_quota_12;
        $available = $conf->value3 - ($exist_quota_11+$exist_quota_12);

        if($total_exist > $conf->value3) {
            Session::flash('error', 'Total quota for '.$is_govt.' is '.$conf->value3.', Till now Pre-registered pilgrims is '.$exist_quota_12.' and '.$exist_quota_11.' pilgrims are in-process. Available quota is : '.$available);
            return redirect('payment');
        }elseif(date('Y-m-d H:i:s') < $conf->value || date('Y-m-d H:i:s') > $conf->value2){
            Session::flash('error', 'Transaction fail, Date expired ('.$conf->value .'to'. $conf->value2.')');
            return redirect('payment');
        }else {
            try {


                $REG_FEES = Config::where('caption', 'REG_FEES')->pluck('value');
                $REG_DEPOSIT = Config::where('caption', 'REG_DEPOSIT')->pluck('value');
                $REG_FEES_PRIVATE = Config::where('caption', 'REG_FEES_PRIVATE')->pluck('value');
                $REG_DEPOSIT_PRIVATE = Config::where('caption', 'REG_DEPOSIT_PRIVATE')->pluck('value');

                DB::beginTransaction();
                $group_payment_id = $voucher_info->id;
                // getting payment or pilgrims info
                $Pilgrims = Pilgrim::where('group_payment_id', $group_payment_id)
                    ->where("pilgrims.is_archived", 0)
                    ->get();
                //updating payment information or status

                $count = 0;
                $total_amount = 0;
                foreach ($Pilgrims as $pilgrim) {
                    $count++;
                    if ($pilgrim->payment_status != 0) {
                        DB::rollback();
                        Session::flash('error', 'Payment Not Done (Payment status invalid), Please Try again');
                        return redirect('payment');
                    }
                    $pilgrim->payment_status = 11;
                    $pilgrim->payment_by = Auth::user()->id;
                    $pilgrim->save();

                    $payment = Payment::firstOrNew(['pilgrim_id' => $pilgrim->id]);
                    $payment->pilgrim_id = $pilgrim->id;
                    $payment->payment_type = 'FEE+DEPOSIT';

                    //govt or private fees with details
                    if ($pilgrim->is_govt == 'Government') {
                        $total_amount += $payment->amount = $REG_FEES + $REG_DEPOSIT;
                        $payment->details = "{'REG_FEES':$REG_FEES,'REG_DEPOSIT':$REG_DEPOSIT}";
                    } elseif ($pilgrim->is_govt == 'Private') {
                        $total_amount += $payment->amount = $REG_FEES_PRIVATE + $REG_DEPOSIT_PRIVATE;
                        $payment->details = "{'REG_FEES_PRIVATE':$REG_FEES_PRIVATE,'REG_DEPOSIT_PRIVATE':$REG_DEPOSIT_PRIVATE}";
                    }

                    $payment->group_payment_id = $group_payment_id;
                    $payment->bank_id = $userBankBranchInfo->bank_id;
                    $payment->branch_id = $userBankBranchInfo->id;
                    $payment->branch_code = $userBankBranchInfo->code;
                    $payment->received_by = Auth::user()->id;
                    $payment->received_at = date('Y-m-d H:i:s');
                    $payment->payment_status = 11; //11 for pending status (Please Show The payment_status table for details)
                    $payment->ref_no = $ref_no;
                    $payment->save();

                    $paymentUpdate = Payment::find($payment->id);
                    $paymentUpdate->trnx_id = strtoupper(CommonFunction::generateTrackingID('T', $payment->id)); //transaction id will be update
                    $paymentUpdate->save();
                }

                if ($payment) {
                    // updating group payment payment_status and ref_no
                    $update = GroupPayment::where('id', $group_payment_id)
                        ->where('updated_at', $last_updated_at)
                        ->where('updated_by', $last_updated_by)
                        ->update([
                            'payment_status' => 11,
                            'ref_no' => $ref_no,
                            'amount' => $total_amount,
                            'total_pilgrim' => $count,
                            'bank_id' => $userBankBranchInfo->bank_id,
                            'branch_id' => $userBankBranchInfo->id,
                            'branch_code' => $userBankBranchInfo->code,
                            'received_by' => Auth::user()->id,
                            'received_at' => date('Y-m-d H:i:s')
                        ]);
                    if ($update) {
                        DB::commit();
                        Session::flash('success', 'Payment Registered Successfully. But need to be approved.');
                        return redirect('payment');
                    }
                    DB::rollback();
                    Session::flash('error', 'Payment Not Done (Somebody updated this data), Please Try again');

                } else {
                    DB::rollback();
                    Session::flash('error', 'Payment Not Registered successfully, Please Try again');
                }

            } catch (ValidationException $e) {
                DB::rollback();
                Session::flash('error', 'Payment Not Done, Please Try again');
            } catch (\Exception $e) {
                DB::rollback();
                Session::flash('error', 'Payment Not Done, Please Try again');
            }
        }
        DB::rollback();
        Session::flash('error', 'Payment Not Registered successfully, Please Try again');
        return redirect('payment');
    }

    public function approveGroupPayment($id, Payment $payment, Request $request) {
        if (!ACL::getAccsessRight('bankPayment', 'AP'))
            die('no access right!');
        // checking payment approve mode
        $group_payment_id = Encryption::decodeId($id);
        $voucher_info=GroupPayment::find($group_payment_id);
        $management_type = $voucher_info->is_govt;
        $payment_approve_mode = 0;
        if($management_type=='Private'){
            $payment_approve_mode = Configuration::where('caption','PRIVATE_DATA_ENTRY_MODE')->pluck('value3');
        }elseif($management_type=='Government'){
            $payment_approve_mode = Configuration::where('caption','GOVT_DATA_ENTRY_MODE')->pluck('value3');
        }else{
            Session::flash('error', 'Invalid management [PC5004]');
            return redirect('payment')->withInput();
        }
        if($payment_approve_mode != 1){
            Session::flash('error', "Payment approve mode off for $management_type [PC5006]");
            return redirect('payment')->withInput();
        }

        CommonFunction::createAuditLog('payment.approve-group-payment',$request, $group_payment_id);
        if ($payment->approveGroupTransaction($group_payment_id)) {
            Session::flash('success', 'Payment Approved Successfully');
        } else {
            Session::flash('error', 'Payment Not Approved Unfortunately, Please Try again');
        }
        return redirect('payment');
    }

    /* For showing vouchers to specific  Bank Users */

    public function getVoucherDataForBank(Payment $payment) {
        $mode = ACL::getAccsessRight('bankPayment', 'V');
        $groups = $payment->getGroupVoucherPendingList();

        return Datatables::of($groups)
            ->addColumn('action', function ($groups) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('payment/view-voucher/' . Encryption::encodeId($groups->id)) . '" class="btn btn-xs btn-primary">'
                    . '<i class="fa fa-folder-open-o"></i> Open</a>';
                } else
                    return '';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function getVoucherApprovedDataForBank(Payment $payment) {
        $mode = ACL::getAccsessRight('bankPayment', 'V');
        $groups = $payment->getApprovedVoucherList();

        return Datatables::of($groups)
            ->addColumn('action', function ($groups) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('payment/view-voucher/' . Encryption::encodeId($groups->id)) . '" class="btn btn-xs btn-primary">'
                    . '<i class="fa fa-folder-open-o"></i> Open</a>';
                } else
                    return '';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function voucherView($group_payment_id) {
        $group_payment_id = Encryption::decodeId($group_payment_id);
        $group_info = GroupPayment::where('id', $group_payment_id)->first();

        $pdf_info_paid = [];
        if ($group_info->payment_status == 12)
            $pdf_info_paid = PdfGenerator::createGroupCertificate($group_payment_id);


        $pilgrims = Pilgrim::where('group_payment_id', $group_payment_id)
            ->where("pilgrims.is_archived", '=', 0)
            ->get(['id', 'full_name_english', 'tracking_no', 'national_id', 'birth_date', 'mobile', 'father_name',
                'village_ward', 'police_station', 'district', 'post_code', 'gender', 'occupation', 'is_govt', 'pilgrims.payment_status',
                'passport_no', 'pass_type', 'pass_exp_date', 'pass_village', 'pass_thana', 'pass_district', 'pass_post_code']);
        $configuration = Config::lists('value', 'caption');
        $pdf_base_path = Config::where('caption', 'PDF_BASE_PATH')->pluck('value');

        return view('payment::group-view', compact('group_info', 'pilgrims', 'group_payment_id', 'configuration', 'pdf_info_paid','pdf_base_path'));
    }

    public function printGroupPaidVoucher($id) {
        $p_id = Encryption::decodeId($id);
        $pdf = PdfFiles::where('pdf_generator_id', $p_id)
            ->orderBy('id', 'desc')
            ->first(['file_name', 'details']);

        if ($pdf) {
            $pdf->file_name .= '.pdf';
            $file_contents = $pdf->details;
            return response($file_contents)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', 'application/pdf')
                ->header('Content-length', strlen($file_contents))
                ->header('Content-Disposition', 'attachment; filename=' . $pdf->file_name)
                ->header('Content-Transfer-Encoding', 'binary');
        }
    }

    public function rejectGroupPayment($id) {
        if (!ACL::getAccsessRight('bankPayment', 'AP'))
            die('no access right!');
        $group_payment_id = Encryption::decodeId($id);

        // get voucher info
        $voucher_info = GroupPayment::where('id', $group_payment_id)->first();
        if (Auth::user()->user_sub_type != $voucher_info->bank_id || Auth::user()->bank_branch_id != $voucher_info->branch_id) {
            Session::flash('error', 'You are not authorized to reject the payment.');
            return redirect('payment/');
        }

        DB::beginTransaction();
        try {
            // update pilgrims payment status
            Pilgrim::where('group_payment_id', $group_payment_id)
                ->where('payment_status', 11)
                ->update(['payment_status' => 0]);

            // update group payment table
            GroupPayment::where('id', $group_payment_id)
                ->where('payment_status', 11)
                ->update([
                    'payment_status' => 0,
                ]);
            // update payment table
            Payment::where('group_payment_id', $group_payment_id)
                ->where('payment_status', 11)
                ->update([
                    'payment_status' => 0,
                ]);
        } catch (ValidationException $e) {
            DB::rollback();
            return false;
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
        DB::commit();
        Session::flash('success', 'Rejected successfully.');
        return redirect('payment/');
    }


    /**
     * @param $id
     * @return bool|Redirect
     */
    public function refundRequest($id) {
        if (!ACL::getAccsessRight('bankPayment', 'RR'))
            die('no access right!');
        $pilgrimId = Encryption::decodeId($id);

        // get pilgrim info
        $pilgrimInfo = Pilgrim::where('id', $pilgrimId)->where('pilgrims.is_archived',0)->first();

        //What do based on reg_payment_status
        if($pilgrimInfo->reg_payment_status>0){
            Session::flash('error', 'Already registered pilgrim is not eligible for refund request.');
            return Redirect::back()->withInput();
        }

        $is_dependent = Pilgrim::where(['dependent_id'=>$pilgrimInfo->id, 'is_archived'=>0])->get(['tracking_no','dependent_id','maharam_id','payment_status']);
        if($is_dependent){
            $dependent_tracking_no = '';
            foreach($is_dependent as $dependent){
                if($dependent->dependent_id == $dependent->maharam_id && (!($dependent->payment_status == '-11' || $dependent->payment_status == '-12'))) {
                    $dependent_tracking_no .= $dependent_tracking_no != '' ? ',' . $dependent->tracking_no : $dependent->tracking_no;
                }

            }

            if($dependent_tracking_no != '') {
                Session::flash('error', 'Refund Request not possible. Another pilgrim dependent on this. (Dependent Tracking no: ' . $dependent_tracking_no . ').');
                return redirect('payment/');
            }
        }
        $paymentInfo = Payment::where('pilgrim_id',$pilgrimId)->where('payment_type','FEE+DEPOSIT')->first();
        $decrementFees= Configuration::where('caption','REFUND_PROCESS_FEE')->pluck('value');
        DB::beginTransaction();
        try {
            // update pilgrims payment status
            RefundRequest::create([
                'pilgrim_id'=>$pilgrimInfo->id,
                'bank_id'=>$paymentInfo->bank_id,
                'branch_id'=>$paymentInfo->branch_id,
                'branch_code'=>$paymentInfo->branch_code,
                'refund_type'=>'DEPOSIT',
                'serial'=>$pilgrimInfo->serial_no,
                'is_govt'=>$pilgrimInfo->is_govt,
                'amount'=>$paymentInfo->amount-$decrementFees,
                'refund_status'=>-11
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
        DB::commit();
        Notification::sendRefundSMS($pilgrimInfo->id, 'REFUND_REQ');
        Session::flash('success', 'Refund Request accept successfully.');
        return Redirect::back();
    }
    public function cancelRefundRequest($id) {
        if (!ACL::getAccsessRight('bankPayment', 'RC'))
            die('no access right!');
        $refundRequestId = Encryption::decodeId($id);
        try {
            $refundRequest = RefundRequest::findOrfail($refundRequestId);
            if($refundRequest->refund_status == '-11'){
                $refundRequest->refund_status = '-1';
                $refundRequest->save();
                Session::flash('success', 'Refund Request Cancel successfully.');
                return Redirect::back();

            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    /**
     * @param $id
     * @return mixed
     */
    public function approvedRefundRequest($id) {
        if (!ACL::getAccsessRight('bankPayment', 'ARR'))
            die('no access right!');
        $config=Configuration::where('caption','DATABASE_MODE')->pluck('value');
        if($config == 'PRODUCTION'){
            if(Auth::user()->user_email != 'nazmulchp@yahoo.com'){
                Session::flash('error', 'Only Nazmul can approved the refund request.');
                return Redirect::back()->withInput();
            }
        }
        $refundRequestId = Encryption::decodeId($id);

        DB::beginTransaction();
        try {
            $refundRequest = RefundRequest::findOrfail($refundRequestId);
            $refundRequest->refund_status='-12';
            $refundRequest->save();
            if($refundRequest->is_govt == 'Private'){
                $pilgrimPriorityPvt= PilgrimPriorityPrivate::where('pilgrim_id',$refundRequest->pilgrim_id)->first();
                if($pilgrimPriorityPvt){
                    PilgrimPriorityPrivate::where('pilgrim_id',$pilgrimPriorityPvt->pilgrim_id)->update(['void_id'=>1]);

                }
            }else{
                $pilgrimPriorityGovt= PilgrimPriorityGovt::where('pilgrim_id',$refundRequest->pilgrim_id)->first();
                if($pilgrimPriorityGovt){
                    PilgrimPriorityGovt::where('pilgrim_id',$pilgrimPriorityGovt->pilgrim_id)->update(['void_id'=>1]);

                }
            }



            $pilgrimInfo = Pilgrim::findOrfail($refundRequest->pilgrim_id);

            if($pilgrimInfo->reg_voucher_id)
            {
                RegVoucher::where('id', $pilgrimInfo->reg_voucher_id)->update(['is_locked' => 0]);
                PdfGenerator::where('ref_id', $pilgrimInfo->reg_voucher_id)->where('pdf_type',6)->update(['status' => 0,'pin' => '']);
            }


            $pilgrimInfo->serial_no=0;
            $pilgrimInfo->payment_status='-12';
            $pilgrimInfo->pilgrim_listing_id=0;
            $pilgrimInfo->is_registrable=0;
            $pilgrimInfo->reg_voucher_id=0;
            $pilgrimInfo->save();

        } catch (\Exception $e) {
            DB::rollback();
            //echo $e->getMessage();exit;
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
        DB::commit();
        Notification::sendRefundSMS($refundRequest->pilgrim_id, 'REFUNDED');
        Session::flash('success', 'Refund Request Approved successfully.');
        return Redirect::back()->withInput();
    }
    public function rejectRefundRequest($id) {
        if (!ACL::getAccsessRight('bankPayment', 'RRR'))
            die('no access right!');
        $config=Configuration::where('caption','DATABASE_MODE')->pluck('value');
        if($config == 'PRODUCTION'){
            if(Auth::user()->user_email != 'nazmulchp@yahoo.com'){
                Session::flash('error', 'Only Nazmul can reject the refund request.');
                return Redirect::back()->withInput();
            }
        }
        $refundRequestId = Encryption::decodeId($id);
        try {
            $refundRequest = RefundRequest::findOrfail($refundRequestId);
            if($refundRequest->refund_status == '-11'){
                $refundRequest->refund_status = '-2';
                $refundRequest->save();
                Session::flash('success', 'Refund Request Rejected successfully.');
                return Redirect::back();
            }
        } catch (\Exception $e) {
            //echo $e->getMessage();exit;
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    /* Start of Branch related functions */

    public function branch() {
        return view("payment::branch.list");
    }

    public function createBranch() {
        $auth_users_bank_id = Auth::user()->user_sub_type;
        $bank_name = Bank::where('id',$auth_users_bank_id)->pluck('name');
        $districts = AreaInfo::where('area_type', 2)->orderBy('area_nm', 'asc')->lists('area_nm', 'area_id')->all();
        return view("payment::branch.create", compact('districts', 'bank_name'));
    }

    public function getBranchDetailsData() {
//        $mode = ACL::getAccsessRight('bankPayment', 'E');
        $branch = BankBranch::leftJoin('area_info as ai1', 'bank_branches.district', '=', 'ai1.area_id')
            ->leftJoin('area_info as ai2', 'bank_branches.thana', '=', 'ai2.area_id')
            ->orderBy('bank_branches.updated_at', 'desc')
            ->where('bank_id', Auth::user()->user_sub_type)
            ->where('is_active', 1)
            ->get(['bank_branches.id', 'bank_id', 'name', 'code', 'ai1.area_nm as district', 'ai2.area_nm as thana', 'address', 'manager_name', 'manager_mobile',
                'bank_branches.updated_at as update_date']);

        return Datatables::of($branch)
            ->addColumn('action', function ($branch) {
//                            if ($mode) {
                return '<a href="/payment/edit-branch/' . Encryption::encodeId($branch->id) .
                '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a> ';
//                            } else {
//                                return '';
//                            }
            })
            ->editColumn('update_date', function ($branch) {
                return CommonFunction::changeDateFormat(substr($branch->update_date, 0, 10));
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function storeBranch(Request $request) {
//        if (!ACL::getAccsessRight('bankPayment', 'A'))
//            die('no access right!');
        $this->validate($request, [
            'name' => 'required',
            'code' => 'required',
            'district' => 'required',
            'thana' => 'required',
            'address' => 'required',
            'manager_name' => 'required',
            'manager_mobile' => 'required|regex:/^(?:\+?88)?01[15-9]\d{8}$/'
        ]);

        $insert = BankBranch::create(
            array(
                'bank_id' => Auth::user()->user_sub_type,
                'name' => $request->get('name'),
                'code' => $request->get('code'),
                'district' => $request->get('district'),
                'thana' => $request->get('thana'),
                'address' => $request->get('address'),
                'manager_name' => $request->get('manager_name'),
                'manager_mobile' => $request->get('manager_mobile'),
                'created_by' => CommonFunction::getUserId()
            ));

        Session::flash('success', 'Data is stored successfully!');
        return redirect('/payment/edit-branch/' . Encryption::encodeId($insert->id));
    }

    public function editBranch($encrypted_id) {
        $id = Encryption::decodeId($encrypted_id);

        $data = BankBranch::where('id', $id)->first();
        $districts = AreaInfo::where('area_type', 2)->orderBy('area_nm', 'asc')->lists('area_nm', 'area_id')->all();
        $thanas = AreaInfo::where('area_type', 3)
            ->where('pare_id', $data->district)
            ->orderBy('area_nm', 'asc')->lists('area_nm', 'area_id')->all();

        $auth_users_bank_id = Auth::user()->user_sub_type;
        $bank_name = Bank::where('id',$auth_users_bank_id)->pluck('name');

        $branch_users = UsersModel::orderBy('user_full_name', 'asc')
            ->where('user_sub_type', Auth::user()->user_sub_type)
            ->where('bank_branch_id', $id)
            ->where('is_approved', 1)
            ->where('user_type', '11x421')
            ->get(['user_full_name', 'user_email', 'user_phone']);

        return view("payment::branch.edit", compact('data', 'encrypted_id', 'districts', 'thanas', 'bank_name', 'branch_users'));
    }

    public function updateBranch($id, Request $request) {
//        if (!ACL::getAccsessRight('bankPayment', 'E'))
//            die('no access right!');
        $branch_id = Encryption::decodeId($id);

        $this->validate($request, [
            'name' => 'required',
            'code' => 'required',
            'district' => 'required',
            'thana' => 'required',
            'address' => 'required',
            'manager_name' => 'required',
            'manager_mobile' => 'required|regex:/^(?:\+?88)?01[15-9]\d{8}$/'
        ]);

        BankBranch::where('id', $branch_id)->update([
            'bank_id' => Auth::user()->user_sub_type,
            'name' => $request->get('name'),
            'code' => $request->get('code'),
            'district' => $request->get('district'),
            'thana' => $request->get('thana'),
            'address' => $request->get('address'),
            'district' => $request->get('district'),
            'manager_name' => $request->get('manager_name'),
            'manager_mobile' => $request->get('manager_mobile'),
            'updated_by' => CommonFunction::getUserId()
        ]);

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/payment/edit-branch/' . $id);
    }

    public function getThanaByDistrictId(Request $request) {
        $id = $request->get('id');
        $list = AreaInfo::where('pare_id', $id)->get(['area_id', 'area_nm']);
        $data = ['responseCode' => 1, 'data' => $list];
        if ($id) {
            return response()->json($data);
        } else {
            return '';
        }
    }

    public function checkUniqueBankCode(Request $request) {
        $branch_id = '';
        if (!empty($request->get('enc_branch_id'))) {
            $branch_id = Encryption::decodeId($request->get('enc_branch_id'));
        }
        $code = $request->get('code');
        $bank_id = $request->get('enc_bank_id');
        if ($branch_id != '') {
            $if_unique_code = BankBranch::where('code', $code)
                ->where('bank_id', $bank_id)
                ->where('id','!=', $branch_id)
                ->count();
        } else {
            $if_unique_code = BankBranch::where('code', $code)->where('bank_id', $bank_id)->count();
        }
        return $if_unique_code;
    }

    public function getBranchUsersData() {
//        $mode = ACL::getAccsessRight('bankPayment', 'E');
        $branch_users = UsersModel::orderBy('user_full_name', 'asc')
            ->where('user_type', '11x421')
            ->orWhere('user_type', '11x422')
            ->where('user_sub_type', Auth::user()->user_sub_type)
            ->where('code', Auth::user()->code)
            ->where('is_active', 1)
            ->get(['bank_branches.id', 'bank_id', 'name', 'code', 'ai1.area_nm as district', 'ai2.area_nm as thana', 'address', 'manager_name', 'manager_mobile',
                'bank_branches.updated_at as update_date']);

        return Datatables::of($branch_users)
            ->removeColumn('id')
            ->make(true);
    }

    /*
     * bank branch list download
     */
    public function downloadBranchList(Excel $excel)
    {
        $bank_id = Auth::user()->user_sub_type;
        $branch_info = BankBranch::leftJoin('area_info as dist','bank_branches.district','=','dist.area_id')
                        ->leftJoin('area_info as thana','bank_branches.thana','=','thana.area_id')
                        ->where('bank_branches.bank_id',$bank_id)
                        ->get(['bank_branches.name as branch_name','bank_branches.code as branch_code','bank_branches.address as address','bank_branches.manager_name as manager_name','bank_branches.manager_mobile as manager_mobile','dist.area_nm as district','thana.area_nm as thana']);
        $cout = 1;

        foreach ($branch_info as $record)
        {
            $excelData[$cout]['Branch Name'] = $record->branch_name;
            $excelData[$cout]['Branch Code'] = $record->branch_code;
            $excelData[$cout]['District'] = $record->district;
            $excelData[$cout]['Thana'] = $record->thana;
            $excelData[$cout]['Address'] = $record->address;
            $excelData[$cout]['Manager Name'] = $record->manager_name;
            $excelData[$cout]['Managers Mobile'] = $record->manager_mobile;
            $cout++;
        }

        $excel->create('bank_branch_' . date('YmdHis') . '_list', function($excel) use($excelData) {
            $excel->sheet('Sheetname', function($sheet) use($excelData) {
                $sheet->fromArray($excelData);
            });
        })->export('xls');
    }

    public function uploadBranchModal()
    {
        return view("payment::branch.branch-upload-modal");
    }

    /*
     * New updated bank branch list update
     */
    public function uploadBranchList(Request $request)
    {
        $this->validate($request, [
            'branch_info_list' => 'required'
        ]);

        $data = $request->all();
        $file = $data['branch_info_list'];
        $file_mime = $file->getMimeType();
        $mimes = array('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'application/vnd.ms-office', 'text/plain', 'text/csv', 'text/tsv');
        if (in_array($file_mime, $mimes)) {
            if (!empty($file)) {
                $filename = $file->getClientOriginalName();
                $fileOnlyName = pathinfo($filename, PATHINFO_FILENAME);
                $savedPath = 'bank_branch_upload/'; // upload path
                $extension = $file->getClientOriginalExtension(); // getting image extension
                $onlyFileName = $fileOnlyName . '_' . rand(11111, 99999);
                $fileName = $onlyFileName . '.' . $extension; // renameing image
                $path = public_path($savedPath);
                $file->move($path, $fileName);
                $filePath = Encryption::encode($savedPath . $fileName);
                return redirect('/payment/upload-verification/' . $filePath);
            } else {
                Session::flash('error', 'Sorry! Something Wrong.');
                return redirect('/payment/branch');
            }
        } else {
            Session::flash('error', 'csv or xls or xlsx file supported only!');
            return redirect('/payment/branch');
        }
    }

    public function uploadBranchVerifications(Excel $excel, $path) {
        $has_error_rec = false;

        //$getFilePath = Session::get('excelDataPath');
        $getFilePath = Encryption::decode($path);
        if (!file_exists($getFilePath)) {
            Session::flash('error', 'Sorry! File is not exist.');
            return redirect('/payment/branch');
        }
        $excelUrl = $path;
        $excelData = $excel->selectSheetsByIndex(0)->load($getFilePath)->get();
        if (!empty($excelData)) {
            $firstrow = $excelData->first()->toArray();
            $heading = array('branch_name', 'branch_code', 'district', 'thana', 'address', 'manager_name', 'managers_mobile');
            foreach ($firstrow as $key => $column_firstrow) {
                if (!in_array($key, $heading)) {
                    Session::flash('error', 'Your file header is not correct, please upload a valid file');
                    return redirect('/payment/branch');
                }
            }
            $count_status = array();
            foreach ($excelData as $key => $excelDetails) {

            }
        } else {
            Session::flash('error', 'Your file is empty, please upload a valid file');
            return redirect('/payment/branch');
        }

        //$sbStatusAll = SbStatus::where('id', '!=', 1)->lists('status', 'status_code');

        return view("payment::branch.upload-verification", compact('excelData', 'excelUrl', 'count_status','has_error_rec'));
    }

    public function saveVerifications(Excel $excel, Request $request)
    {
        try {
            $data = $request->all();
            if (!empty($data['excelUrl']))
            {
                $getFilePath = Encryption::decode($data['excelUrl']);
                if (!file_exists($getFilePath))
                {
                    Session::flash('error', 'Sorry! File is not exist.');
                    return redirect('/payment/branch');
                }
            }
            else
            {
                Session::flash('error', 'Sorry! File is not exist.');
                return redirect('/payment/branch');
            }



            $extension = pathinfo($getFilePath, PATHINFO_EXTENSION);
            $excelData = $excel->selectSheetsByIndex(0)->load($getFilePath)->get();
            DB::beginTransaction();
            $failRecords = array();
            $successRedords = array();

            foreach ($excelData as $excelRow)
            {
                $branchCode = BankBranch::firstOrNew(['code' => $excelRow->branch_code,'bank_id' => Auth::user()->user_sub_type]);
                $branchCode->name = $excelRow->branch_name;
                $branchCode->code = $excelRow->branch_code;
                $district_id = AreaInfo::where('area_nm',$excelRow->district)->pluck('area_id');
                $thana_id = AreaInfo::where('area_nm',$excelRow->thana)->pluck('area_id');
                $branchCode->district = $district_id;
                $branchCode->thana = $thana_id;
                $branchCode->address = $excelRow->address;
                $branchCode->manager_name = $excelRow->manager_name;
                $branchCode->manager_mobile = $excelRow->managers_mobile;
                $branchCode->save();
            }
            DB::commit();
            Session::flash('success', "Branch information updated successfully.");

            return redirect('/payment/branch');
        }
        catch (\Exception $e)
        {
            DB::rollback();
            //echo $e->getMessage() . '-' . $e->getLine();
            Session::flash('error', 'Sorry! Somthing Wrong.- ['.$e->getMessage() . '-' . $e->getLine().']');
            return redirect('/payment/branch');
        }
    }

    /* End of Branch related functions */

    /*     * ********************** Controller Class ends here *************************** */
}