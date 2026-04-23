<?php

namespace App\Modules\RegistrationPayment\Controllers;

use App;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Modules\Payment\Models\BankBranch;
use App\Modules\RegistrationPayment\Models\PdfFilesReg;
use App\Modules\RegistrationVoucher\Models\RegVoucher;
use App\Modules\payment\Models\Config;
use App\Modules\RegistrationPayment\Models\RegistrationPayment;
use App\Modules\Payment\Models\PdfGenerator;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\RegistrationVoucher\Models\RegVoucherDetails;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Libraries\Encryption;
use yajra\Datatables\Datatables;

class RegistrationPaymentController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
        ACL::db_reconnect();
    }

    public function index() {
        if(!CommonFunction::checkUserBranch()) die ("Your branch is not available in the system [RPC1070]");
        return view("RegistrationPayment::pilgrim-list-bank");
    }

    public function create() {
        if(!CommonFunction::checkUserBranch()) die ("Your branch is not available in the system [RPC1071]");
        return view("RegistrationPayment::bank-payment");
    }

    public function searchPayment(Request $request) {
        if (!ACL::getAccsessRight('registration-payment', 'IP'))
            die('no access right!');

        if(!CommonFunction::checkUserBranch()) die ("Your branch is not available in the system [RPC1072]");
        try{
            $tracking_no = trim($request->get('tracking_no'));
            $prefix = substr($tracking_no, 0, 1);

            if ($prefix != 'R') {
                Session::flash('warning-message', "Sorry Voucher couldn't be searched for wrong tracking ID or you are in wrong place (error:p203).");
                return redirect('registration-payment/create')->withInput();
            }
            $this->validate($request, [
                'tracking_no' => 'required'
            ]);
            // getting registration voucher info
            $voucher_info = RegVoucher::leftJoin('hajj_packages', 'hajj_packages.id', '=', 'registration_voucher.hajj_package_id')
                ->LeftJoin('hajj_sessions','hajj_sessions.id','=','hajj_packages.sessions_id')
                ->leftJoin('bank_account as bap', 'bap.id', '=', 'registration_voucher.bank_account_id')
                ->leftJoin('bank as bpself', 'bpself.id', '=', 'registration_voucher.bank_id')
                ->leftJoin('bank_branches as bbpself', 'bbpself.id', '=', 'registration_voucher.branch_id')
                ->leftJoin('agency', 'agency.id', '=', 'hajj_packages.agency_id')
                ->leftJoin('bank as bankGovt', 'bankGovt.id', '=', 'registration_voucher.session_bank_id')
                ->leftJoin('bank_branches as bankBrachGovt', 'bankBrachGovt.id', '=', 'registration_voucher.session_branch_id')
                ->where('registration_voucher.tracking_no', trim($request->get('tracking_no')))
                ->where('registration_voucher.is_locked',1)
                ->first([
                    'bpself.id as pvt_self_bank_id',
                    'bpself.name as pvt_self_bank_name',
                    'bbpself.name as pvt_self_bank_branch_name',
                    'bap.account_no as pvt_self_bank_account_no',
                    'bap.account_holder as pvt_self_bank_account_holder',
                    'bankGovt.name as govt_bank_name',
                    'bankBrachGovt.name as govt_branch_name',
                    'registration_voucher.session_account_number as govt_bank_account_name',
                    'agency.name as agency_name',
                    'hajj_packages.caption as package_name',
                    'hajj_packages.package_amount',
                    'hajj_sessions.payement_allowed_govt',
                    'hajj_sessions.payement_allowed_pvt',
                    'hajj_sessions.payment_approved_govt',
                    'hajj_sessions.payment_approved_pvt',
                    'registration_voucher.*',
                ]);
            if (!$voucher_info) {
                Session::flash('warning-message', 'Voucher not found[RPC6001].');
                return redirect('registration-payment/create')->withInput();
            }
            if ($voucher_info->is_govt == 'Private' && $voucher_info->voucher_bank_id != Auth::user()->user_sub_type) {
                Session::flash('warning-message', 'You have no right to collect the payment for given voucher[RPC7082].');
                return redirect('registration-payment/create')->withInput();
            }


            $payment_mode=0;
            if ($voucher_info->is_govt == 'Private') {
                $payment_mode=$voucher_info->payement_allowed_pvt;
            } elseif ($voucher_info->is_govt == 'Government') {
                $payment_mode=$voucher_info->payement_allowed_govt;
            } else {
                Session::flash('error', 'Invalid management [RPC5055]');
                return redirect('registration-payment')->withInput();
            }

            if ($payment_mode != 1) {
                Session::flash('error', "Payment receive mode off for $voucher_info->is_govt [RPC5003]");
                return redirect('registration-payment')->withInput();
            }


            $pdf_info = PdfGenerator::where([
                'pdf_type' => 6, // previously created Registration Voucher
                'ref_id' => $voucher_info->id,
                'status' => 1
            ])->first();
            if (!$pdf_info) {
                Session::flash('warning-message', 'Voucher is not created yet. Please create a Voucher first.');
                return redirect('registration-payment/create')->withInput();
            }

            // getting voucher details info for payment search
            $voucherDetailInfos = RegVoucherDetails::LeftJoin('pilgrims','pilgrims.id','=','registration_voucher_details.pilgrim_id')
                ->where('registration_voucher_details.reg_voucher_id',$voucher_info->id)
                ->get(['pilgrims.*','package_amount','adjusted_amount','prv_pkg_amt_2gvt','remaining_amount']);
            $paid_pilgrim_ids=array();
            // getting pilgrims_pic
            foreach ($voucherDetailInfos as $pilgrim) {
                $paid_pilgrim_id = $this->is_NID_DOB_paid($pilgrim->id, $pilgrim->identity, $pilgrim->birth_date, $pilgrim->national_id, $pilgrim->birth_certificate);
                if (count($paid_pilgrim_id) > 0) {
                    $paid_pilgrim_ids[] = $paid_pilgrim_id;
                }
                $pilgrim_pic[$pilgrim->id] = CommonFunction::getPicture('pilgrim', $pilgrim->id);
            }

            // get payment voucher pin id
            $pin_code = PdfGenerator::where('pdf_type', 6) // 6 is for registration voucher
            ->where('ref_id', $voucher_info->id)->first(['pin']);


            return view('RegistrationPayment::bank-payment',
                compact('voucherDetailInfos', 'pilgrim_pic', 'voucher_info', 'paid_pilgrim_ids', 'pin_code'));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function is_NID_DOB_paid($id, $identity, $birth_date, $national_id, $birth_certificate) {
        $data = Pilgrim::where('id', '!=', $id)
            ->where(['birth_date' => $birth_date])
            ->where('pilgrims.is_archived',0)
            ->where(function($query) {
                $query->orWhere('reg_payment_status', 11);
                $query->orWhere('reg_payment_status', 12);
            })
            ->where(function($query) use($birth_certificate, $national_id) {
                $query->orWhere(['identity' => 'NID', 'national_id' => $national_id])
                    ->orWhere(['identity' => 'DOB', 'birth_certificate' => $birth_certificate]);
            })
            ->get(['id', 'tracking_no', 'full_name_english', 'identity', 'national_id', 'birth_certificate']);
        return $data;
    }

    public function submitRegistrationVoucher(Request $request) {
        if (!ACL::getAccsessRight('registration-payment', 'IP'))
            die('no access right!');
        if(!CommonFunction::checkUserBranch()) die ("Your branch is not available in the system [RPC1073]");
        $this->validate($request, [
            'tracking_no' => 'required',
            'ref_no' => 'required'
        ]);
        $voucherTrackingNo= Encryption::decodeId($request->get('tracking_no'));

        try{
            $voucher_info = RegVoucher::leftJoin('hajj_packages', 'hajj_packages.id', '=', 'registration_voucher.hajj_package_id')
                ->LeftJoin('hajj_sessions','hajj_sessions.id','=','hajj_packages.sessions_id')
                ->leftJoin('bank_account as bap', 'bap.id', '=', 'registration_voucher.bank_account_id')
                ->leftJoin('bank as bpself', 'bpself.id', '=', 'registration_voucher.bank_id')
                ->leftJoin('bank_branches as bbpself', 'bbpself.id', '=', 'registration_voucher.branch_id')
                ->leftJoin('agency', 'agency.id', '=', 'hajj_packages.agency_id')
                ->leftJoin('bank as bankGovt', 'bankGovt.id', '=', 'registration_voucher.session_bank_id')
                ->leftJoin('bank_branches as bankBrachGovt', 'bankBrachGovt.id', '=', 'registration_voucher.session_branch_id')
                ->where('registration_voucher.tracking_no',$voucherTrackingNo )
                ->where('registration_voucher.is_locked',1)
                ->first([
                    'bpself.id as pvt_self_bank_id',
                    'bpself.name as pvt_self_bank_name',
                    'bbpself.name as pvt_self_bank_branch_name',
                    'bap.account_no as pvt_self_bank_account_no',
                    'bap.account_holder as pvt_self_bank_account_holder',
                    'bankGovt.name as govt_bank_name',
                    'bankBrachGovt.name as govt_branch_name',
                    'registration_voucher.session_account_number as govt_bank_account_name',
                    'agency.name as agency_name',
                    'hajj_packages.caption as package_name',
                    'hajj_packages.package_amount',
                    'hajj_sessions.payement_allowed_govt',
                    'hajj_sessions.payement_allowed_pvt',
                    'hajj_sessions.payment_approved_govt',
                    'hajj_sessions.payment_approved_pvt',
                    'registration_voucher.*',
                ]);
            if (!$voucher_info) {
                Session::flash('warning-message', 'Voucher not found [RPC6002].');
                return redirect('registration-payment/create')->withInput();
            }
            // private voucher can be collected by specific bank
            if ($voucher_info->is_govt == 'Private' && $voucher_info->voucher_bank_id != Auth::user()->user_sub_type) {
                Session::flash('warning-message', 'You have no right to collect the payment for given voucher[RPC7083].');
                return redirect('registration-payment/create')->withInput();
            }

            $payment_mode=0;
            if ($voucher_info->is_govt == 'Private') {
                $payment_mode=$voucher_info->payement_allowed_pvt;
            } elseif ($voucher_info->is_govt == 'Government') {
                $payment_mode=$voucher_info->payement_allowed_govt;
            } else {
                Session::flash('error', 'Invalid management [RPC5002]');
                return redirect('registration-payment')->withInput();
            }

            if ($payment_mode != 1) {
                Session::flash('error', "Payment receive mode off for $voucher_info->is_govt [RPC5003]");
                return redirect('registration-payment')->withInput();
            }
            if (Auth::user()->user_type != '11x421') {
                Session::flash('error', 'Registration payment can be collected by only bank user');
                return redirect('registration-payment/create')->withInput();
            }

            $pin_code = PdfGenerator::where('pdf_type', 6)->where('ref_id', $voucher_info->id)->pluck('pin');
            if ((!$request->has('pin') || $pin_code != $request->get('pin') || $pin_code == 0)) {
                Session::flash('error', 'Invalid Pin Number for ' . $voucher_info->tracking_no . ' or voucher data has been changed.');
                return redirect('registration-payment')->withInput();
            }
            $ref_no = $request->get('ref_no');
            $last_updated_at = Encryption::decodeId($request->get('last_updated_at'));
            $last_updated_by = Encryption::decodeId($request->get('last_updated_by'));
            $total_package_amount_decoded = Encryption::decodeId($request->get('total_package_amount'));
            $total_adjustable_amount_decoded = Encryption::decodeId($request->get('total_adjustable_amount'));
            $total_payable_amount_decoded = Encryption::decodeId($request->get('total_payable_amount'));

            if ($last_updated_by != $voucher_info->updated_by || $last_updated_at != $voucher_info->updated_at) {
                Session::flash('error', 'Registration voucher information is updated [RPC5010]');
                return redirect('registration-payment/create')->withInput();
            }


            if ($voucher_info->total_package_amount != $total_package_amount_decoded || $voucher_info->total_adjusted_amount != $total_adjustable_amount_decoded || ($voucher_info->total_prv_pkg_amt_2gvt+$voucher_info->total_remaining_amount) != $total_payable_amount_decoded) {
                Session::flash('error', 'Voucher amount is changed [RPC5020], Please try again.');
                return redirect('registration-payment/create')->withInput();
            }

            // getting voucher details info for payment search
            $voucherDetailInfos = RegVoucherDetails::LeftJoin('pilgrims','pilgrims.id','=','registration_voucher_details.pilgrim_id')
                ->where('registration_voucher_details.reg_voucher_id',$voucher_info->id)
                ->get(['pilgrims.*','package_amount','adjusted_amount','prv_pkg_amt_2gvt','remaining_amount']);

            CommonFunction::createAuditLog('registration-payment.registration-payment', $request);


                $userBankBranchInfo = BankBranch::where('bank_id', Auth::user()->user_sub_type)->where('code', Auth::user()->code)->first();
                $no_of_pilgrim=0;
                DB::beginTransaction();
                //updating payment information or status
                foreach ($voucherDetailInfos as $pilgrim) {
                    $no_of_pilgrim++;
                    $pilgrimSelf = Pilgrim::findOrFail($pilgrim->id);
                    $pilgrimSelf->reg_payment_status = 11;
                    $pilgrimSelf->reg_payment_by = CommonFunction::getUserId();
                    $pilgrimSelf->save();

                    $regPayment = RegistrationPayment::firstOrNew(['pilgrim_id' => $pilgrim->id]);
                    $regPayment->pilgrim_id = $pilgrim->id;
                    $regPayment->payment_type = 'REGISTRATION';
                    $regPayment->package_amount = $pilgrim->package_amount;
                    $regPayment->adjusted_amount = $pilgrim->adjusted_amount;
                    $regPayment->prv_pkg_amt_2gvt = $pilgrim->prv_pkg_amt_2gvt;
                    $regPayment->remaining_amount = $pilgrim->remaining_amount;

                    $regPayment->reg_voucher_id = $voucher_info->id;   //fff
                    $regPayment->bank_id = $userBankBranchInfo->bank_id;
                    $regPayment->branch_id = $userBankBranchInfo->id;
                    $regPayment->reg_payment_status = 11; //11 for pending status (Please Show The payment_status table for details)
                    $regPayment->ref_no = $ref_no;
                    $regPayment->save();
                    $regPayment->trnx_id = strtoupper(CommonFunction::generateTrackingID('Z', $regPayment->id)); //transaction id will be update
                    $regPayment->save();
                }
                // update voucher info
                if ($regPayment) {
                    $update = RegVoucher::where('id', $voucher_info->id)
                        ->where('updated_at', $last_updated_at)
                        ->where('updated_by', $last_updated_by)
                        ->update([
                            'reg_payment_status' => 11,
                            'ref_no' => $ref_no,
                            'voucher_receive_bank_id' => $userBankBranchInfo->bank_id,
                            'voucher_receive_branch_id' => $userBankBranchInfo->id,
                            'received_by' => CommonFunction::getUserId(),
                            'received_at' => Carbon::now()
                        ]);

                    if ($update <= 0) {
                        DB::rollback();
                        Session::flash('error', 'Payment Not Done (Somebody updated this data)[RPC5025], Please Try again');
                        return redirect('registration-payment');
                    }
                    Session::flash('success', 'Registration Payment is received Successfully. But need to be approved.');
                    DB::commit();
                    return redirect('registration-payment');
                } else {
                    DB::rollback();
                    Session::flash('error', 'Unfortunately some error has been occured [RPC5030]. Please try again');
                    return redirect('registration-payment');
                }
        } catch (ValidationException $e) {
            Session::flash('error', 'Payment Not Done, Please Try again [RPC5045]');
            return redirect('registration-payment');
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Payment Not Done, Please Try again [RPC5040]');
            return redirect('registration-payment');
        }
    }

    public function approveRegistrationVoucher($id, RegistrationPayment $payment, Request $request) {
        if (!ACL::getAccsessRight('registration-payment', 'AP'))
            die('no access right!');
        if(!CommonFunction::checkUserBranch()) die ("Your branch is not available in the system [RPC1074]");
        // checking payment approve mode
        $voucherId= Encryption::decodeId($id);
        try{
            $voucher_info = RegVoucher::leftJoin('hajj_packages', 'hajj_packages.id', '=', 'registration_voucher.hajj_package_id')
                ->LeftJoin('hajj_sessions','hajj_sessions.id','=','hajj_packages.sessions_id')
                ->leftJoin('bank_account as bap', 'bap.id', '=', 'registration_voucher.bank_account_id')
                ->leftJoin('bank as bpself', 'bpself.id', '=', 'registration_voucher.bank_id')
                ->leftJoin('bank_branches as bbpself', 'bbpself.id', '=', 'registration_voucher.branch_id')
                ->leftJoin('agency', 'agency.id', '=', 'hajj_packages.agency_id')
                ->leftJoin('bank as bankGovt', 'bankGovt.id', '=', 'registration_voucher.session_bank_id')
                ->leftJoin('bank_branches as bankBrachGovt', 'bankBrachGovt.id', '=', 'registration_voucher.session_branch_id')
                ->where('registration_voucher.id',$voucherId )
                ->where('registration_voucher.is_locked',1)
                ->first([
                    'bpself.id as pvt_self_bank_id',
                    'bpself.name as pvt_self_bank_name',
                    'bbpself.name as pvt_self_bank_branch_name',
                    'bap.account_no as pvt_self_bank_account_no',
                    'bap.account_holder as pvt_self_bank_account_holder',
                    'bankGovt.name as govt_bank_name',
                    'bankBrachGovt.name as govt_branch_name',
                    'registration_voucher.session_account_number as govt_bank_account_name',
                    'agency.name as agency_name',
                    'hajj_packages.caption as package_name',
                    'hajj_packages.package_amount',
                    'hajj_sessions.payement_allowed_govt',
                    'hajj_sessions.payement_allowed_pvt',
                    'hajj_sessions.payment_approved_govt',
                    'hajj_sessions.payment_approved_pvt',
                    'registration_voucher.*',
                ]);

            if (!$voucher_info) {
                Session::flash('warning-message', 'Voucher not found [RPC6003].');
                return redirect('registration-payment/create')->withInput();
            }

            if ($voucher_info->is_govt == 'Private' && $voucher_info->voucher_bank_id != Auth::user()->user_sub_type) {
                Session::flash('warning-message', 'You have no right to approve the  voucher[RPC7084].');
                return redirect('registration-payment/create')->withInput();
            }

            $payment_mode=0;
            if ($voucher_info->is_govt == 'Private') {
                $payment_mode=$voucher_info->payment_approved_pvt;
            } elseif ($voucher_info->is_govt == 'Government') {
                $payment_mode=$voucher_info->payment_approved_govt;
            } else {
                Session::flash('error', 'Invalid management [RPC5002]');
                return redirect('registration-payment')->withInput();
            }

            if ($payment_mode != 1) {
                Session::flash('error', "Payment approve mode off for $voucher_info->is_govt [RPC5003]");
                return redirect('registration-payment')->withInput();
            }
            $userBankBranchInfo= BankBranch::where('bank_id',Auth::user()->user_sub_type)->where('code',Auth::user()->code)->first();
            if ($voucher_info->voucher_receive_branch_id != $userBankBranchInfo->id || $voucher_info->voucher_receive_bank_id != $userBankBranchInfo->bank_id) {
                Session::flash('error', 'You are not authorized branch [PRC5003].');
                return redirect('registration-payment/create')->withInput();
            }

            CommonFunction::createAuditLog('registration-payment.approve-registration-payment', $request, $voucher_info->id);
            if ($payment->approveTransaction($voucher_info->id)) {
                Session::flash('success', 'Payment is Approved Successfully');
            } else {
                Session::flash('error', 'Unfortunately payment do not get approved. Please Try again');
            }
            return redirect('registration-payment');
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Payment Not Done, Please Try again [RPC5048]');
            return redirect('registration-payment');
        }
    }

    public function rejectRegistrationVoucher($id) {
        if (!ACL::getAccsessRight('registration-payment', 'RP'))
            die('no access right!');

        if(!CommonFunction::checkUserBranch()) die ("Your branch is not available in the system [RPC1075]");

        $reg_voucher_id = Encryption::decodeId($id);
        try{

            // get voucher info
            $voucher_info = RegVoucher::leftJoin('hajj_packages', 'hajj_packages.id', '=', 'registration_voucher.hajj_package_id')
                ->LeftJoin('hajj_sessions','hajj_sessions.id','=','hajj_packages.sessions_id')
                ->leftJoin('bank_account as bap', 'bap.id', '=', 'registration_voucher.bank_account_id')
                ->leftJoin('bank as bpself', 'bpself.id', '=', 'registration_voucher.bank_id')
                ->leftJoin('bank_branches as bbpself', 'bbpself.id', '=', 'registration_voucher.branch_id')
                ->leftJoin('agency', 'agency.id', '=', 'hajj_packages.agency_id')
                ->leftJoin('bank as bankGovt', 'bankGovt.id', '=', 'registration_voucher.session_bank_id')
                ->leftJoin('bank_branches as bankBrachGovt', 'bankBrachGovt.id', '=', 'registration_voucher.session_branch_id')
                ->where('registration_voucher.id',$reg_voucher_id )
                ->where('registration_voucher.is_locked',1)
                ->first([
                    'bpself.id as pvt_self_bank_id',
                    'bpself.name as pvt_self_bank_name',
                    'bbpself.name as pvt_self_bank_branch_name',
                    'bap.account_no as pvt_self_bank_account_no',
                    'bap.account_holder as pvt_self_bank_account_holder',
                    'bankGovt.name as govt_bank_name',
                    'bankBrachGovt.name as govt_branch_name',
                    'registration_voucher.session_account_number as govt_bank_account_name',
                    'agency.name as agency_name',
                    'hajj_packages.caption as package_name',
                    'hajj_packages.package_amount',
                    'hajj_sessions.payement_allowed_govt',
                    'hajj_sessions.payement_allowed_pvt',
                    'hajj_sessions.payment_approved_govt',
                    'hajj_sessions.payment_approved_pvt',
                    'registration_voucher.*',
                ]);

            if (!$voucher_info) {
                Session::flash('warning-message', 'Voucher not found [RPC6004].');
                return redirect('registration-payment/create')->withInput();
            }

            if ($voucher_info->is_govt == 'Private' && $voucher_info->voucher_bank_id != Auth::user()->user_sub_type) {
                Session::flash('warning-message', 'You have no right to reject the voucher[RPC7085].');
                return redirect('registration-payment/create')->withInput();
            }

            $userBankBranchInfo= BankBranch::where('bank_id',Auth::user()->user_sub_type)->where('code',Auth::user()->code)->first();

            if ($voucher_info->voucher_receive_branch_id != $userBankBranchInfo->id || $voucher_info->voucher_receive_bank_id != $userBankBranchInfo->bank_id) {
                Session::flash('error', 'You are not authorized to reject the payment.');
                return redirect('registration-payment/');
            }

            DB::beginTransaction();
            // update pilgrims payment status
            Pilgrim::where('reg_voucher_id', $reg_voucher_id)
                ->where('reg_payment_status', 11)
                ->where('pilgrims.is_archived',0)
                ->update(['reg_payment_status' => 0,'reg_payment_by' => 0]);

            // update group payment table
            RegVoucher::where('id', $reg_voucher_id)
                ->where('reg_payment_status', 11)
                ->update([
                    'reg_payment_status' => 0,
                    'ref_no' => 0,
                    'amount' => 0,
                    'voucher_receive_bank_id' => 0,
                    'voucher_receive_branch_id' => 0,
                    'rejected_by' => CommonFunction::getUserId(),
                    'rejected_at' => 0,
                ]);
            // update payment table
            RegistrationPayment::where('reg_voucher_id', $reg_voucher_id)
                ->where('reg_payment_status', 11)
                ->update([
                    'reg_payment_status' => 0,
                ]);
            DB::commit();
            Session::flash('success', 'Rejected successfully.');
            return redirect('registration-payment/');

        } catch (ValidationException $e) {
            DB::rollback();
            Session::flash('error', 'Sorry! validation error occurred.');
            return Redirect::back()->withInput();
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    /* For showing vouchers to specific  Bank Users */

    public function getVoucherDataForBank(RegistrationPayment $payment) {
        $mode = ACL::getAccsessRight('registration-payment', 'V');
        $groups = $payment->getVoucherPendingList();

        return Datatables::of($groups)
            ->addColumn('action', function ($groups) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('registration-payment/view-voucher/' . Encryption::encodeId($groups->id)) . '" class="btn btn-xs btn-primary">'
                    . '<i class="fa fa-folder-open-o"></i> Open</a>';
                } else
                    return '';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function getVoucherApprovedDataForBank(RegistrationPayment $payment) {
        $mode = ACL::getAccsessRight('registration-payment', 'V');
        $groups = $payment->getApprovedVoucherList();

        return Datatables::of($groups)
            ->addColumn('action', function ($groups) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('registration-payment/view-voucher/' . Encryption::encodeId($groups->id)) . '" class="btn btn-xs btn-primary">'
                    . '<i class="fa fa-folder-open-o"></i> Open</a>';
                } else
                    return '';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function voucherView($reg_voucher_id) {
        $reg_voucher_id = Encryption::decodeId($reg_voucher_id);
        $voucher_info = RegVoucher::where('id', $reg_voucher_id)->first();

        if(!CommonFunction::checkUserBranch()) die ("Your branch is not available in the system [RPC1075]");

        $userBankBranchInfo= BankBranch::where('bank_id',Auth::user()->user_sub_type)->where('code',Auth::user()->code)->first();
        $pdf_info_paid = [];
        if ($voucher_info->reg_payment_status == 12){
            $pdf_info_paid = PdfGenerator::createRegCertificate($reg_voucher_id);
        }

        $pilgrims = Pilgrim::where('reg_voucher_id', $reg_voucher_id)
            ->where("pilgrims.is_archived", '=', 0)
            ->get(['id', 'full_name_english', 'tracking_no', 'national_id', 'birth_date', 'mobile', 'father_name',
                'village_ward', 'police_station', 'district', 'post_code', 'gender', 'occupation', 'is_govt', 'pilgrims.reg_payment_status',
                'passport_no', 'pass_type', 'pass_exp_date', 'pass_village', 'pass_thana', 'pass_district', 'pass_post_code']);

        $configuration = Config::lists('value', 'caption');
        $pdf_base_path = Config::where('caption', 'PDF_BASE_PATH')->pluck('value');

        return view('RegistrationPayment::voucher-view', compact('voucher_info','userBankBranchInfo', 'pilgrims', 'reg_voucher_id', 'configuration', 'pdf_info_paid','pdf_base_path'));
    }

    public function printGroupPaidVoucher($id) {
        $p_id = Encryption::decodeId($id);
        $pdf = PdfFilesReg::where('pdf_generator_id', $p_id)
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


    /*     * ********************** Controller Class ends here *************************** */
}
