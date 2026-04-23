<?php

namespace App\Modules\RegistrationVoucher\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Registration\Models\Registration;
use App\Modules\RegistrationPayment\Models\PdfFilesReg;
use App\Modules\RegistrationVoucher\Models\BankAccount;
use App\Modules\RegistrationVoucher\Models\RegVoucher;
use App\Modules\Package\Models\HajjPackages;
use App\Modules\Payment\Models\BankBranch;
use App\Modules\Payment\Models\Config;
use App\Modules\Payment\Models\PdfGenerator;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\RegistrationVoucher\Models\RegVoucherDetails;
use App\Modules\Settings\Models\Bank;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Settings\Models\HajjSessions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use DB;
use Carbon\Carbon;
use yajra\Datatables\Datatables;

class RegistrationVoucherController extends Controller
{
    public function __construct()
    {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }
    /* Starting of Bank Account Related Functions */

    public function createBankAccount()
    {
        if (!ACL::getAccsessRight('reg-bank-account', 'A'))
            die('no access right!');
        $bank_list = ['' => 'Select one'] + Bank::orderBy('name', 'ASC')->where('is_active',1)->lists('name', 'id')->all();

        return view('RegistrationVoucher::bankAccount.account-create', compact('bank_list'));
    }

    public function bankAccountStore(Request $request)
    {
        if (!ACL::getAccsessRight('reg-bank-account', 'A'))
            die('no access right!');
        $this->validate($request, [
            'account_holder' => 'required',
            'account_no' => 'required',
            'bank_id' => 'required'
        ]);
        try {
            $insert = BankAccount::create(
                array(
                    'account_holder' => $request->get('account_holder'),
                    'account_no' => $request->get('account_no'),
                    'bank_id' => $request->get('bank_id'),
                    'branch_id' => $request->get('branch'),
                    'is_govt' => session::get('management_type'),
                    'user_type' => Auth::user()->user_type,
                    'user_sub_type' => Auth::user()->user_sub_type,
                    'created_by' => CommonFunction::getUserId(),
                ));

            Session::flash('success', 'Data is stored successfully!');
            return redirect('registration/reg-voucher/bank-acc-edit/' . Encryption::encodeId($insert->id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Somthing Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function bankAccountListShow()
    {
        if (!ACL::getAccsessRight('reg-bank-account', 'V'))
            die('no access right!');
        $bankAccounts = BankAccount::leftJoin('bank', 'bank_account.bank_id', '=', 'bank.id')
            ->leftJoin('bank_branches', 'bank_account.branch_id', '=', 'bank_branches.id')
            ->where('bank_account.user_sub_type', '=', Auth::user()->user_sub_type)
            ->where('bank_account.status', '=', 1)
            ->get(['bank_account.id', 'account_holder', 'account_no', 'bank.name as bank_name', 'bank_branches.name as bank_branch']);
        return view('RegistrationVoucher::bankAccount.account-list')->with('bankAccounts', $bankAccounts);
    }

    public function isBankAccEditable($id)
    {
        $tracking_nos = RegVoucher::where('bank_account_id', $id)
            ->where('is_locked', 1)
            ->get(['tracking_no']);
        return $tracking_nos;
    }

    public function bankAccountEdit($id)
    {
        if (!ACL::getAccsessRight('reg-bank-account', 'E'))
            die('You have no access right!');

        $decoded_id = Encryption::decodeId($id);

        $used_in = $this->isBankAccEditable($decoded_id);
        $no_of_voucher = count($used_in);
        $i = 0;
        if ($no_of_voucher > 0) {
            $tracking_nos = '';
            foreach ($used_in as $usage) {
                $i++;
                $tracking_nos .= $usage->tracking_no;
                if ($i < $no_of_voucher) {
                    $tracking_nos .= ', ';
                }
            }
            Session::flash('error', "Sorry, you can not change this account as this is used in locked registration voucher(s) with tracking number $tracking_nos!");
            return redirect('registration/reg-voucher/bank-acc-list');
        }

        $bank_list = ['' => 'Select one'] + Bank::orderBy('name', 'ASC')->where('is_active',1)->lists('name', 'id')->all();

        $bankAccountEdit = BankAccount::find($decoded_id);
        $branches = BankBranch::where('bank_id', $bankAccountEdit->bank_id)
            ->orderBy('name', 'ASC')
            ->lists('name', 'id');

        return view('RegistrationVoucher::bankAccount.account-edit', compact('id', 'bank_list', 'branches', 'bankAccountEdit'));
    }

    public function bankAccountUpdate(request $request, $id)
    {
        if (!ACL::getAccsessRight('reg-bank-account', 'E'))
            die('no access right!');

        $this->validate($request, [
            'account_holder' => 'required',
            'account_no' => 'required',
            'bank_id' => 'required'
        ]);

        $decoded_id = Encryption::decodeId($id);

        $used_in = $this->isBankAccEditable($decoded_id);
        $no_of_voucher = count($used_in);
        $i = 0;
        if ($no_of_voucher > 0) {
            $tracking_nos = '';
            foreach ($used_in as $usage) {
                $i++;
                $tracking_nos .= $usage->tracking_no;
                if ($i < $no_of_voucher) {
                    $tracking_nos .= ', ';
                }
            }
            Session::flash('error', "Sorry, you can not change this account as this is used in locked registration voucher(s) with tracking number $tracking_nos!");
            return redirect('registration/reg-voucher/bank-acc-list');
        }


        $update = BankAccount::where('id', $decoded_id)->update([
            'account_holder' => $request->get('account_holder'),
            'account_no' => $request->get('account_no'),
            'bank_id' => $request->get('bank_id'),
            'branch_id' => $request->get('branch'),
            'is_govt' => session::get('management_type'),
            'user_type' => Auth::user()->user_type,
            'user_sub_type' => Auth::user()->user_sub_type,
            'updated_by' => CommonFunction::getUserId()
        ]);
        if ($update) {
            Session::flash('success', 'Data is stored successfully!');
        } else {
            Session::flash('error', "Sorry! Update operation failed!");
        }

        return redirect('registration/reg-voucher/bank-acc-edit/' . $id);
    }

    public function getBranchByBankId(Request $request)
    {
        $bank_id = $request->get('bankId');

        $branches = BankBranch::where('bank_id', $bank_id)
            ->orderBy('name', 'ASC')
            ->lists('name', 'id');
        $data = ['responseCode' => 1, 'data' => $branches];
        return response()->json($data);
    }

    /* Ending of Bank Account Related Functions */

    /* Starting of Registration Related Functions */

    public function index()
    {
        if (!ACL::getAccsessRight('reg-voucher', 'V'))
            die('no access right!');
        return view("RegistrationVoucher::list");
    }

    public function getVoucherDetailsData(Pilgrim $pilgrim, RegVoucher $regVoucher)
    {
        $mode = ACL::getAccsessRight('reg-voucher', 'V');
        $groups = $regVoucher->getListForRegVoucher();
        return Datatables::of($groups)
            ->addColumn('action', function ($groups) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('registration/reg-voucher/view/' . Encryption::encodeId($groups->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                } else {
                    return '';
                }
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function loadNewVoucher()
    {
        if (!ACL::getAccsessRight('reg-voucher', 'V'))
            die('no access right!');
        if (Auth::user()->user_type == '12x432' || Auth::user()->user_type == '12x431') {
            $hajj_packz = ['' => 'Select one'] + HajjPackages::orderBy('caption', 'ASC')
                    ->select(DB::raw('CONCAT(caption, " - ", package_amount, " Tk") AS full_packz_info'), 'id')
                    ->where('state', '=', 'published')
                    ->where('is_govt', '=', session('management_type'))
                    ->where('sessions_id', '=', session('active_session'))
                    ->where('agency_id', Auth::user()->user_sub_type)
                    ->lists('full_packz_info', 'id')
                    ->all();
        } else {
            $hajj_packz = ['' => 'Select one'] + HajjPackages::orderBy('caption', 'ASC')
                    ->select(DB::raw('CONCAT(caption, " - ", package_amount, " Tk") AS full_packz_info'), 'id')
                    ->where('state', '=', 'published')
                    ->where('is_govt', '=', session('management_type'))
                    ->where('sessions_id', '=', session('active_session'))
                    ->lists('full_packz_info', 'id')
                    ->all();
        }
        $account_list = ['' => 'Select one'] + BankAccount::leftJoin('bank', 'bank_account.bank_id', '=', 'bank.id')
                ->leftJoin('bank_branches', 'bank_account.branch_id', '=', 'bank_branches.id')
                ->orderBy('bank.name', 'ASC')
                ->select(DB::raw('CONCAT(bank.name," - ",account_no, " - ", account_holder) AS full_acc_info'), 'bank_account.id')
                ->where('user_sub_type', '=', Auth::user()->user_sub_type)
                ->lists('full_acc_info', 'bank_account.id')
                ->all();
        $configuration = Config::lists('value', 'caption');
        return view('RegistrationVoucher::create-payment', compact('account_list', 'hajj_packz', 'configuration'));
    }

    public function getTrackingNo($id)
    {
        return CommonFunction::generateTrackingID('R', $id);
    }

    public function create(Request $request)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'A'))
            die('no access right!');
        $validator = Validator::make($request->all(), [
            'voucher_name' => 'required',
            'deposit_date' => 'required',
            'total_pilgrim' => 'required'
        ]);
//        $validator = $this->validate($request, [
//            'total_pilgrim' => 'required',
//            'voucher_name' => 'required',
//            'deposit_date' => 'required',
//            'hajj_pcz_id' => 'required'
//        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }

        $configuration = Config::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->first();
        if ($request->get('total_pilgrim') > $configuration->value || $request->get('total_pilgrim') < 1) {
            $data = ['responseCode' => -1, 'data' => array('errMsg' => 'Number of total pilgrims is invalid.')];
            return response()->json($data);
        }

        $is_govt = Session::get('management_type');
        $session_bank_info = HajjPackages::where('hajj_packages.id', '=', $request->get('hajj_pcz_id'))
            ->LeftJoin('hajj_sessions', 'hajj_sessions.id', '=', 'hajj_packages.sessions_id')
            ->first(['hajj_sessions.bank_id_govt', 'hajj_sessions.branch_id_govt']);


        $voucher_data = array(
            'user_type' => Auth::user()->user_type,
            'user_sub_type' => Auth::user()->user_sub_type,
            'name' => $request->get('voucher_name'),
            'voucher_date' => $request->get('deposit_date'),
            'hajj_package_id' => $request->get('hajj_pcz_id'),
            'depositor_name' => $request->get('depositor_name'),
            'depositor_address' => $request->get('depositor_address'),
            'depositor_mobile' => $request->get('depositor_mobile_no'),
            'total_pilgrim' => $request->get('total_pilgrim'),
            'is_govt' => $is_govt,
            'bank_id' => 0,
            'branch_id' => 0,
            'bank_account_id' => 0,
            'Voucher_bank_id' => 0,
            'voucher_branch_id' => 0
        );

        if ($is_govt == 'Private') {
            $bank_info = BankAccount::where('id', '=', $request->get('bank_account_id'))->first(['bank_id', 'branch_id']);
            $voucher_data['bank_id'] = $bank_info->bank_id;    // account info in which money will be deposite.
            $voucher_data['branch_id'] = $bank_info->branch_id;
            $voucher_data['bank_account_id'] = $request->get('bank_account_id');
            $voucher_data['Voucher_bank_id'] = $bank_info->bank_id; // branch info who collect the money.
            $voucher_data['voucher_branch_id'] = $bank_info->branch_id;
        } elseif ($is_govt == 'Government') {
            $voucher_data['Voucher_bank_id'] = $session_bank_info->bank_id_govt;
            $voucher_data['voucher_branch_id'] = $session_bank_info->branch_id_govt;
        }

        try {
            DB::beginTransaction();
            $regVoucher = RegVoucher::create($voucher_data);
            if ($regVoucher) {
                $tracking_no = $this->getTrackingNo($regVoucher->id);
                RegVoucher::findOrFail($regVoucher->id)->update([
                    'tracking_no' => strtoupper($tracking_no)
                ]);
                Session::flash('success', 'Registration voucher created successfully.');
            }
            $data = ['responseCode' => 1, 'data' => array('insertId' => Encryption::encodeId($regVoucher->id))];
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data = ['responseCode' => 0, 'data' => array('insertId' => '')];
            return response()->json($data);
        }
    }

    public function voucherView($reg_voucher_id)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'V'))
            die('no access right!');
        $reg_voucher_id = Encryption::decodeId($reg_voucher_id);
        $voucherInfo = RegVoucher::where('id', $reg_voucher_id)->where('is_archived',0)->first();

        if(!$voucherInfo)
        {
            Session::flash('error', "Sorry! Voucher is invalid!!!");
            return redirect('registration/reg-voucher');
        }


        $paid_pdf_info = null;
        if ($voucherInfo->reg_payment_status == 12) {
            $paid_pdf_info = PdfGenerator::where('ref_id', $reg_voucher_id)->where('pdf_type', 8)->first();
        }
        $pdf_info = PdfGenerator::where('ref_id', $reg_voucher_id)->where('pdf_type', 6)->first();
        $pilgrims = Pilgrim::where('reg_voucher_id', $reg_voucher_id)
            ->leftJoin('pilgrim_listing', 'pilgrim_listing.id', '=', 'pilgrims.pilgrim_listing_id')
            ->where("pilgrims.is_archived", '=', 0)
            ->get(['pilgrims.*',
                'pilgrim_listing.purpose'
            ]);


        $regPaymentInfo = RegVoucher::leftJoin('bank_account', 'registration_voucher.bank_account_id', '=', 'bank_account.id')
            ->leftJoin('hajj_packages', 'registration_voucher.hajj_package_id', '=', 'hajj_packages.id')
            ->leftJoin('bank', 'bank.id', '=', 'registration_voucher.voucher_bank_id')
            ->leftJoin('bank_branches', 'bank_branches.id', '=', 'registration_voucher.voucher_branch_id')
            ->where('registration_voucher.is_archived',0)
            ->select('registration_voucher.*', 'bank.name as bank_name', 'bank_branches.name as branch_name', 'bank_branches.code as branch_code', 'hajj_packages.caption as package_caption', 'hajj_packages.package_amount AS package_amount', 'bank_account.account_no as acc_no', 'bank_account.account_holder as acc_holder')
            ->find($reg_voucher_id);


        $configuration = Config::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->lists('value', 'caption');
        $season_data = HajjSessions::findOrFail(session('active_session'));
        $pdf_base_path = Config::where('caption', 'PDF_BASE_PATH')->pluck('value');
        return view('RegistrationVoucher::view', compact('voucherInfo', 'pilgrims', 'pdf_base_path', 'reg_payment_id', 'regPaymentInfo', 'configuration', 'pdf_info', 'season_data', 'bank_for_govt', 'branch_for_govt', 'paid_pdf_info'));
    }

    public function saveVoucherEdit(Request $request, RegVoucher $RegVoucher)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'E'))
            die('no access right!');
        $configuration = Config::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->first();
        if ($request->get('total_pilgrim') > $configuration->value || $request->get('total_pilgrim') < 1) {
            $data = ['responseCode' => -1, 'data' => array('errMsg' => 'Number of total pilgrims is invalid.')];
            return response()->json($data);
        }

        $reg_voucher_id = Encryption::decodeId($request->get('reg_payment_id'));
        $is_govt = Session::get('management_type');
        /*
        $session_bank_info = HajjPackages::where('hajj_packages.id', '=', $request->get('hajj_pcz_id'))
            ->LeftJoin('hajj_sessions', 'hajj_sessions.id', '=', 'hajj_packages.sessions_id')
            ->first(['hajj_sessions.bank_id_govt', 'hajj_sessions.branch_id_govt']);
        */
        $voucher_data = array(
            'user_type' => Auth::user()->user_type,
            'user_sub_type' => Auth::user()->user_sub_type,
            'name' => $request->get('voucher_name'),
            'voucher_date' => $request->get('deposit_date'),
            'hajj_package_id' => $request->get('hajj_pcz_id'),
            'depositor_name' => $request->get('depositor_name'),
            'depositor_address' => $request->get('depositor_address'),
            'depositor_mobile' => $request->get('depositor_mobile_no'),
            'total_pilgrim' => $request->get('total_pilgrim'),
            'bank_id' => 0,
            'branch_id' => 0,
            'bank_account_id' => 0,
            'Voucher_bank_id' => 0,
            'voucher_branch_id' => 0
        );
        if ($is_govt == 'Private') {
            $bank_info = BankAccount::where('id', '=', $request->get('bank_account_id'))->first(['bank_id', 'branch_id']);
            $voucher_data['bank_id'] = $bank_info->bank_id;
            $voucher_data['branch_id'] = $bank_info->branch_id;
            $voucher_data['bank_account_id'] = $request->get('bank_account_id');
            $voucher_data['voucher_bank_id'] = $bank_info->bank_id;
            $voucher_data['voucher_branch_id'] = $bank_info->branch_id;
        } elseif ($is_govt == 'Government') {
            $session_bank_info = HajjPackages::where('hajj_packages.id', '=', $request->get('hajj_pcz_id'))
                ->LeftJoin('hajj_sessions', 'hajj_sessions.id', '=', 'hajj_packages.sessions_id')
                ->first(['hajj_sessions.bank_id_govt', 'hajj_sessions.branch_id_govt']);

            $voucher_data['voucher_bank_id'] = $session_bank_info->bank_id_govt;
            $voucher_data['voucher_branch_id'] = $session_bank_info->branch_id_govt;
        }

        $voucher_is_locked = RegVoucher::where('id', $reg_voucher_id)->first(['is_locked']);
        $is_locked = PdfGenerator::where(['pdf_type' => 6, 'ref_id' => $reg_voucher_id])->first();
        if ($is_locked && $is_locked->pin > 0) {
            $data = ['responseCode' => 1, 'data' => array('updateId' => Encryption::encodeId($reg_voucher_id))];
            \Session::flash('error', 'Voucher is locked, please unlocked the voucher.');
        } else {
            if ($voucher_is_locked->is_locked == 1) {
                $data = ['responseCode' => 1, 'data' => array('updateId' => Encryption::encodeId($reg_voucher_id))];
                \Session::flash('error', 'Voucher is locked, please unlocked the voucher.');
            } else {
                $regPayment = RegVoucher::where('id', $reg_voucher_id)
                    ->update($voucher_data);
                if ($regPayment) {
                    Session::flash('success', 'Registration voucher is changed successfully.');
                    $data = ['responseCode' => 1, 'data' => array('updateId' => Encryption::encodeId($reg_voucher_id))];
                }
            }
        }
        return response()->json($data);
    }

    public function getRowDetailsData(Request $request, Registration $registration)
    {
        $mode = ACL::getAccsessRight('reg-voucher', 'A');
        $regPaymentInfo = RegVoucher::find($request->get('reg_payment_id'));
        $pilgrims = $registration->getRegPilgrimList($regPaymentInfo->is_govt);
        return Datatables::of($pilgrims)
            ->addColumn('add', function ($pilgrims) use ($mode) {
                if ($mode) {
                    return '<input type="checkbox" value="' . Encryption::encodeId($pilgrims->id) . '" class="pilgrim_id_voucher">';
                } else {
                    return '';
                }
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function loadAddPilgrim($reg_payment_id)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'A'))
            die('no access right!');
        return view('RegistrationVoucher::add_pilgrim_modal', compact('reg_payment_id'));
    }

    public function editPaidVoucher($reg_payment_id)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'E'))
            die('no access right!');
        $reg_payment_id = Encryption::decodeId($reg_payment_id);
        $regPaymentInfo = RegVoucher::leftJoin('bank_account', 'registration_voucher.bank_account_id', '=', 'bank_account.id')
            ->leftJoin('bank', 'bank_account.bank_id', '=', 'bank.id')
            ->leftJoin('hajj_packages', 'registration_voucher.hajj_package_id', '=', 'hajj_packages.id')
            ->select('registration_voucher.*', DB::raw('CONCAT(hajj_packages.caption, " - ", hajj_packages.package_amount, " Tk") AS package_caption'), DB::raw('CONCAT(bank.name," - ",bank_account.account_no, " - ", bank_account.account_holder) AS account_info'), 'bank_account.account_no as acc_no')
            ->find($reg_payment_id);
        if (Auth::user()->user_type == '12x432' || Auth::user()->user_type == '12x431') {
            $hajj_packz = [$regPaymentInfo->hajj_package_id => $regPaymentInfo->package_caption] + HajjPackages::orderBy('caption', 'ASC')
                    ->select(DB::raw('CONCAT(caption, " - ", package_amount, " Tk") AS full_packz_info'), 'id')
                    ->where('state', '=', 'published')->where('is_govt', '=', session('management_type'))
                    ->where('sessions_id', '=', session('active_session'))
                    ->where('agency_id', Auth::user()->user_sub_type)
                    ->lists('full_packz_info', 'id')
                    ->all();
        } else {
            $hajj_packz = [$regPaymentInfo->hajj_package_id => $regPaymentInfo->package_caption] + HajjPackages::orderBy('caption', 'ASC')
                    ->select(DB::raw('CONCAT(caption, " - ", package_amount, " Tk") AS full_packz_info'), 'id')
                    ->where('state', '=', 'published')
                    ->where('is_govt', '=', session('management_type'))
                    ->where('sessions_id', '=', session('active_session'))
                    ->lists('full_packz_info', 'id')
                    ->all();
        }
        $account_list = [$regPaymentInfo->bank_account_id => $regPaymentInfo->account_info] + BankAccount::leftJoin('bank', 'bank_account.bank_id', '=', 'bank.id')
                ->leftJoin('bank_branches', 'bank_account.branch_id', '=', 'bank_branches.id')
                ->orderBy('bank.name', 'ASC')
                ->select(DB::raw('CONCAT(bank.name," - ",account_no, " - ", account_holder) AS full_acc_info'), 'bank_account.id')
                ->where('user_sub_type', '=', Auth::user()->user_sub_type)
                ->lists('full_acc_info', 'bank_account.id')
                ->all();
        $bank_list = [''] + Bank::orderBy('name', 'ASC')->lists('name', 'id')->all();
        $reg_payment_id = Encryption::encodeId($reg_payment_id);
        $configuration = Config::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->lists('value', 'caption');
        return view('RegistrationVoucher::edit_voucher_modal', compact('reg_payment_id', 'configuration', 'bank_list', 'regPaymentInfo', 'hajj_packz', 'account_list'));
    }



    public function ajax($operationType, Request $request, RegVoucher $RegVoucher)
    {
        //to remove voucher

        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $management=Session::get('management_type');

        if ($operationType == 'remove-pilgrim-from-voucher') {
            if (!ACL::getAccsessRight('reg-voucher', 'E'))
                die('no access right!');
            $reg_payment_id = Encryption::decodeId($request->get('reg_payment_id'));
            $pilgrim_id = Encryption::decodeId($request->get('pilgrim_id'));

            $pdf_info = PdfGenerator::where(['pdf_type' => 6, 'ref_id' => $reg_payment_id])->first();
            $voucher_is_locked = RegVoucher::where('id', $reg_payment_id)->first(['is_locked']);
            if ($pdf_info && $pdf_info->pin > 0) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Voucher is locked, please unlocked the voucher.');
                return response()->json($data);
            } else {

                $checkPaymentStatus = Pilgrim::where('id', '=', $pilgrim_id)->where('pilgrims.is_archived',0)->where('reg_payment_status', '>', 0)->count();
                if ($checkPaymentStatus > 0) {
                    $data = ['responseCode' => 1, 'data' => array('')];
                    \Session::flash('error', 'You can not remove the pilgrim, the pilgrims payment already submitted.');
                    return response()->json($data);
                }

                if ($voucher_is_locked->is_locked == 1) {
                    $data = ['responseCode' => 1, 'data' => array('')];
                    \Session::flash('error', 'You can not remove the pilgrim, the voucher is locked!.');
                    return response()->json($data);
                } else {
                    // double query to be merge on single query.
//                    Pilgrim::where('id', $pilgrim_id)->update(['reg_voucher_id' => 0]);
//                    Pilgrim::where('maharam_id', $pilgrim_id)->where('id', '!=', $pilgrim_id)->update(array('reg_voucher_id' => 0));

                    // pilgrim will be removed from reg voucher and also maharam pilgrim will be removed
                    Pilgrim::where(function($query) use ($pilgrim_id)
                    {
                        $query->where('id', $pilgrim_id)
                            ->where('is_govt', '=', session('management_type'))
                            ->where(['is_archived'=>0,'reg_payment_status'=>0]);
                    })
                        ->orWhere(function($query2) use ($pilgrim_id)
                        {
                            $query2->where('maharam_id', $pilgrim_id)
                                ->where('id', '!=', $pilgrim_id)
                                ->where('is_govt', '=', session('management_type'))
                                ->where(['is_archived'=>0,'reg_payment_status'=>0]);
                        })
                        ->where('pilgrims.is_archived',0)
                        ->update(['reg_voucher_id' => 0]);


                    $data = ['responseCode' => 1, 'data' => array($pilgrim_id)];
                    RegVoucher::where('id', $reg_payment_id)->update([
                        'updated_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id
                    ]);
                    PdfGenerator::where('pdf_type', 6)
                        ->where('ref_id', $reg_payment_id)
                        ->update(['pin' => '0']);
                    Session::flash('success', 'Pilgrim removed from voucher successfully.');
                }
            }
        } elseif ($operationType == 'add-pilgrim') {

            if (!ACL::getAccsessRight('reg-voucher', 'A'))
                die('no access right!');


            $pilgrims_ids = $request->get('pilgrims_id');
            $reg_payment_id = Encryption::decodeId($request->get('reg_payment_id'));
            $voucherInfo = RegVoucher::where('id', $reg_payment_id)->first();
            $is_locked = PdfGenerator::where(['pdf_type' => 6, 'ref_id' => $reg_payment_id])->first();


            #$configuration = Config::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->first();
            if ($is_locked && $is_locked->pin > 0) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Voucher is locked, please unlocked the voucher.');
                return response()->json($data);
            }

            $pilgrims=array();
            foreach($pilgrims_ids as $eachId){
                $pilgrims[]=Encryption::decodeId($eachId);
            }

            $checkPaymentStatus = Pilgrim::whereIn('id', $pilgrims)->where('reg_payment_status', '>', 0)->where('pilgrims.is_archived',0)->count();

            if ($checkPaymentStatus > 0) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Those pilgrim information has been changed, please try again.');
                return response()->json($data);
            }

            if ($voucherInfo->is_locked == 1) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'You can not add pilgrim, the voucher is locked!.');
                return response()->json($data);
            }

            // check number of pilgrims to be add
            $totalNoOfPilgrims =  count(Registration::getEligiblePilgrimsForRegVoucher($users_type,$type, $management,$pilgrims));

            $existing_added_pilgrims = Pilgrim::where('reg_voucher_id', $reg_payment_id)->where('pilgrims.is_archived',0)->count();
            $number_of_pilgrims = $totalNoOfPilgrims + $existing_added_pilgrims;
            if ($number_of_pilgrims > $voucherInfo->total_pilgrim) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Voucher limit overflow,  Maximum ' . $voucherInfo->total_pilgrim . ' pilgrims in this voucher');
            } // end check number of pilgrims condition
            else {
                $data = ['responseCode' => 1, 'data' => array($reg_payment_id)];

                $updateable_pilgrims = Registration::getEligiblePilgrimsForRegVoucher($users_type,$type, $management,$pilgrims);
                $update = Pilgrim::whereIn('id',$updateable_pilgrims)->update([
                    'pilgrims.reg_voucher_id' => $reg_payment_id,
                ]);

                RegVoucher::where('id', $reg_payment_id)->update([
                    'updated_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id
                ]);
                PdfGenerator::where('pdf_type', 6)
                    ->where('ref_id', $reg_payment_id)
                    ->update(['pin' => '0']);
                Session::flash('success', 'Registration voucher updated successfully.');
            }
        } elseif ($type == 'get-voucher') {
            if (!ACL::getAccsessRight('reg-voucher', 'E'))
                die('no access right!');
            $reg_payment_id = Encryption::decodeId($request->get('reg_payment_id'));
            $pilgrims_id = $request->get('pilgrims_id');

            $data = ['responseCode' => 1, 'data' => array($reg_payment_id)];
            Pilgrim::whereIn('id', $pilgrims_id)
                ->where('pilgrims.is_archived',0)
                ->update(array('reg_voucher_id' => $reg_payment_id)); //fff

            Session::flash('success', 'Registration voucher updated successfully.');
        }
        //$data = ['responseCode' => 1, 'data' => ''];
        return response()->json($data);
    }

    public function addPilgrimBySerial(Request $request, $id)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'E'))
        {
            die('You have You have no access right! Please contact with system admin if you have any query.');
        }
        $reg_payment_id = Encryption::decodeId($id);
        $voucherInfo = RegVoucher::where('id', $reg_payment_id)->first();
        $pilgrim_serial = $request->get('pilgrim_serial');

        try
        {
            $range_sql = trim(CommonFunction::buildSQLRange($pilgrim_serial,'pilgrims.serial_no'));
            if($range_sql=='')
            {
                Session::flash('error', 'Invalid PID range:'.$request->get('pids'));
                return redirect('registration/reg-voucher/view/' . $id);
            }

            $users_type = Auth::user()->user_type;
            $type = explode('x', $users_type);
            $management=Session::get('management_type');


            if(!$management)
            {
                Session::flash('error', 'Management Issue [MAN1001]:'.$request->get('pids'));
                return redirect('registration/reg-voucher/view/' . $id);
            }

            $pilgrims_ids = Pilgrim::where([
                'is_archived' => 0,
                'reg_payment_status' => 0,
                'is_registrable'=> \DB::raw('1'),
                'reg_voucher_id'=> 0,
                'is_govt'=>$management
            ])->whereRaw($range_sql)->get(['id']);

            foreach($pilgrims_ids as $Ids)
            {
                $pilgrims[] = $Ids->id;
            }

            $checkPaymentStatus = Pilgrim::whereIn('id', $pilgrims)->where('reg_payment_status', '>', 0)->where('pilgrims.is_archived',0)->count();
            if ($checkPaymentStatus > 0)
            {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Those pilgrim information has been changed, please try again.');
                return response()->json($data);
            }
            if ($voucherInfo->is_locked == 1)
            {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'You can not add pilgrim, the voucher is locked!.');
                return response()->json($data);
            }

            // check number of pilgrims to be add
            $totalNoOfPilgrims =  count(Registration::getEligiblePilgrimsForRegVoucher($users_type,$type, $management,$pilgrims));
            $existing_added_pilgrims = Pilgrim::where('reg_voucher_id', $reg_payment_id)->where('pilgrims.is_archived',0)->count();
            $number_of_pilgrims = $totalNoOfPilgrims + $existing_added_pilgrims;

            if ($number_of_pilgrims > $voucherInfo->total_pilgrim)
            {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Voucher limit overflow,  Maximum ' . $voucherInfo->total_pilgrim . ' pilgrims in this voucher');
                // end check number of pilgrims condition
            }
            else
            {
                $data = ['responseCode' => 1, 'data' => array($reg_payment_id)];

                DB::beginTransaction();
                $updateable_pilgrims = Registration::getEligiblePilgrimsForRegVoucher($users_type,$type, $management,$pilgrims);
                Pilgrim::whereIn('id',$updateable_pilgrims)->update([
                    'pilgrims.reg_voucher_id' => $reg_payment_id,
                ]);

                RegVoucher::where('id', $reg_payment_id)->update([
                    'updated_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id
                ]);
                PdfGenerator::where('pdf_type', 6)
                    ->where('ref_id', $reg_payment_id)
                    ->update(['pin' => '0']);
                DB::commit();
                Session::flash('success', 'Registration voucher updated successfully.');
                return redirect('registration/reg-voucher/view/' . $id);
            }
        }
        catch (\Exception $e)
        {
            dd($e->getMessage().'-Line: '.$e->getLine());
            DB::rollback();
            Session::flash('error', 'Something went wrong [RVC9050].');
            return redirect('registration/reg-voucher/view/' . $id);
        }
    }
    public function voucherUnlock($type, $id)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'E'))
            die('no access right!');
        $voucher_id = Encryption::decodeId($id);
        $reg_payment = RegVoucher::findOrFail($voucher_id);
        if ($type == 'unlock') {
            if ($reg_payment->reg_payment_status == 0) {
                RegVoucher::where('id', $voucher_id)->update(array('is_locked' => 0));
                PdfGenerator::where('pdf_type', 6)
                    ->where('ref_id', $voucher_id)
                    ->update(['pin' => '0']);
                Session::flash('success', 'Voucher unlocked');
            } else {
                Session::flash('error', 'Payment status has been changed.');
            }
        } elseif ($type == 'lock') {
            if ($reg_payment->reg_payment_status == 0) {
                RegVoucher::where('id', $voucher_id)->update(array('is_locked' => 1));
                PdfGenerator::where('pdf_type', 6)
                    ->where('ref_id', $voucher_id)
                    ->update(['pin' => '0']);
                Session::flash('success', 'Voucher Locked');
            } else {
                Session::flash('error', 'Payment status has been changed.');
            }
        }

        return redirect()->back();
    }

    public function checkPdfStatus(Request $request)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'V'))
            die('no access right!');

        $reg_voucher_id = Encryption::decodeId($request->get('reg_voucher_id'));
        $voucherInfo = RegVoucher::findOrFail($reg_voucher_id);

        // Checking total pilgrim satisfies voucher total pilgrim
        $total_pilgrim = Pilgrim::where('reg_voucher_id', $reg_voucher_id)->where('pilgrims.is_archived',0)->count();
        if ($voucherInfo->total_pilgrim != $total_pilgrim) {
            $data = ['responseCode' => -15, 'data' => ''];
            return response()->json($data);
        }

        //Checking isLocked
        if ($voucherInfo->is_locked != 1) {
            $data = ['responseCode' => 1, 'data' => -8];
            return response()->json($data);
        }

        // MAX_PILGRIM_PER_VOUCHER
        $voucherDetails = 0;
        $max_pilgrim_per_voucher = Configuration::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->pluck('value');

        $pdf_type = $request->get('pdf_type');
        $pdf_flag = $request->get('pdf_flag');
        if ($pdf_flag > 2) return -9;

        if ($total_pilgrim > $max_pilgrim_per_voucher) {
            // -5 for maximum pilgrim exceeded
            $data = ['responseCode' => -5, 'data' => "<b>Maximum $max_pilgrim_per_voucher pilgrims in each voucher.</b>"];
        } else {

            // Everything OK, no proceed
            $pdf_info = PdfGenerator::where('ref_id', $reg_voucher_id)
                ->where('pdf_type', $pdf_type)->first();
            if (!$pdf_info) {
                // create new
                PdfGenerator::create([
                    'ref_id' => $reg_voucher_id,
                    'pdf_type' => $pdf_type,
                    'status' => 0
                ]);
            } elseif (($pdf_info->status == 1 && $pdf_flag == 1) || ($pdf_info->status != 1 && $pdf_info->no_of_try > 3)) {
                // re-Generate
                PdfGenerator::where([
                    'ref_id' => $reg_voucher_id,
                    'pdf_type' => $pdf_type
                ])->update(['status' => 0, 'no_of_try' => 0]);
            }

            // is first call
            if ($request->get('is_first_call') == 1) {
                $voucherDetails = RegVoucher::insertVoucherDetails($reg_voucher_id);
            }
            // getting pdf generator new/updated status
            $pdf_info = PdfGenerator::where('ref_id', $reg_voucher_id)
                ->where('pdf_type', $pdf_type)->first();
            if ($voucherDetails) {
                $data = ['responseCode' => 1, 'data' => $pdf_info->status, 'voucherDetails' => $voucherDetails, 'id' => Encryption::encodeId($pdf_info->id)];
            } else {
                $data = ['responseCode' => 1, 'data' => $pdf_info->status, 'id' => Encryption::encodeId($pdf_info->id)];
            }
            \Session::flash('success', 'PDF has been generated successfully.');
        }
        return response()->json($data);
    }

    public function printVoucher($id)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'V'))
            die('no access right!');
        $p_id = Encryption::decodeId($id);
        $pdf = PdfFilesReg::where('pdf_generator_id', $p_id)
            ->orderBy('id', 'desc')
            ->first(['file_name', 'details']);

        if ($pdf) {
            $pdf->file_name;
            $file_contents = $pdf->details;
            return response($file_contents)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', 'application/pdf')
                ->header('Content-length', strlen($file_contents))
                ->header('Content-Disposition', 'attachment; filename=' . $pdf->file_name)
                ->header('Content-Transfer-Encoding', 'binary');
        } else {
            Session::flash('error', 'PDF not generated yet! error code(80' . $p_id . ')');
            return redirect()->back();
        }
    }


    /*
    public function addPilgrimBySerialX(Request $request, $id)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'E'))
            die('You have You have no access right! Please contact with system admin if you have any query.');
        $reg_payment_id = Encryption::decodeId($id);
        $voucherInfo = RegVoucher::where('id', $reg_payment_id)->first();
        $pilgrim_serial = $request->get('pilgrim_serial');


        try {
            $range_sql = trim(CommonFunction::buildSQLRange($pilgrim_serial,'pilgrims.serial_no'));


            if($range_sql==''){
                Session::flash('error', 'Invalid PID range:'.$request->get('pids'));
                return redirect('registration/reg-voucher/view/' . $id);
            }
            $users_type = Auth::user()->user_type;
            $type = explode('x', $users_type);
            $management=Session::get('management_type');

            if(!$management)
            {
                Session::flash('error', 'Management Issue [MAN1001]:'.$request->get('pids'));
                return redirect('registration/reg-voucher/view/' . $id);
            }

            $pilgrims = Registration::getRootEligiblePilgrimsForRegVoucher($users_type,$type,$management,$range_sql)
                ->get(['pilgrims.id']);


            // check number of pilgrims to be add
            $check_number_of_pilgrims =  count(Registration::getEligiblePilgrimsForRegVoucher($users_type,$type, $management,$pilgrims));
            $existing_added_pilgrims = Pilgrim::where('reg_voucher_id', $reg_payment_id)->where('pilgrims.is_archived',0)->count();
            $number_of_pilgrims = $check_number_of_pilgrims + count($pilgrims) + $existing_added_pilgrims;
            if ($number_of_pilgrims > $voucherInfo->total_pilgrim) {
                \Session::flash('error', 'Voucher limit overflow,  Maximum ' . $voucherInfo->total_pilgrim . ' pilgrims in this voucher');
                return redirect('registration/reg-voucher/view/' . $id);
            } // end check number of pilgrims condition
            else {
                DB::beginTransaction();
                $updateable_pilgrims = Registration::getEligiblePilgrimsForRegVoucher($users_type,$type, $management,$pilgrims);
                $update = Pilgrim::whereIn('id',$updateable_pilgrims)->update([
                    'pilgrims.reg_voucher_id' => $reg_payment_id,
                ]);
                RegVoucher::where('id', $reg_payment_id)->update([
                    'updated_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id
                ]);
                PdfGenerator::where('pdf_type', 6)
                    ->where('ref_id', $reg_payment_id)
                    ->update(['pin' => '0']);
                Session::flash('success', 'Registration voucher updated successfully.');
                DB::commit();
                return redirect('registration/reg-voucher/view/' . $id);
            }
        } catch (\Exception $e) {
            dd($e->getMessage().'-Line: '.$e->getLine());
            DB::rollback();
            Session::flash('error', 'Something went wrong [RVC9050].');
            return redirect('registration/reg-voucher/view/' . $id);
        }
    }
    */
    /* End of Registration Related Functions */
    /*     * ******************************** End of Controller Class *********************** */
}
