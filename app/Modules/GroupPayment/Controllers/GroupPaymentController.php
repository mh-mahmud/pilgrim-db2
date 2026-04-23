<?php

namespace App\Modules\GroupPayment\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\GroupPayment\Models\GroupPayment;
use App\Modules\Payment\Models\BankBranch;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Payment\Models\Config;
use App\Modules\Payment\Models\PdfGenerator;
use App\Modules\Payment\Models\PdfFiles;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Users\Models\Bank;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class GroupPaymentController extends Controller
{

    public function __construct()
    {
        if (Session::has('lang'))
            \App::setLocale(Session::get('lang'));
    }

    public function index()
    {
        if (!ACL::getAccsessRight('group-payment', 'V'))
            die('no access right!');
        return view("GroupPayment::list");
    }

    public function getVoucherDetailsData(Pilgrim $pilgrim, GroupPayment $groupPayment)
    {
        $mode = ACL::getAccsessRight('group-payment', 'V');
        $groups = $groupPayment->getList();
        return Datatables::of($groups)
            ->addColumn('action', function ($groups) use ($mode) {
                return $mode==true?'<a href="' . url('group-payment/view/' . Encryption::encodeId($groups->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>':'';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function getTrackingNo($id)
    {
        return CommonFunction::generateTrackingID('G', $id);
    }

    public function create(Request $request)
    {
        // In case of no access right
        if(!ACL::getAccsessRight('group-payment', 'A')){
            return response()->json(['responseCode' => 0, 'data' => array('message'=>'No access right.')]);
        }
        $data_entry_mode = 0;
        $management_type = Session::get('management_type');
        if ($management_type == 'Private') {
            $data_entry_mode = Configuration::where('caption', 'PRIVATE_DATA_ENTRY_MODE')->pluck('value');
        } elseif ($management_type == 'Government') {
            $data_entry_mode = Configuration::where('caption', 'GOVT_DATA_ENTRY_MODE')->pluck('value');
        }
        if ($data_entry_mode == 0) {
            return response()->json(['responseCode' => 0, 'data' => array('insertId' => '')]);
        }
        if($request->get('bank_branch_id') > 0)
        {
            $bank = Bank::join('bank_branches','bank_branches.bank_id','=','bank.id')->where('bank_branches.id',$request->get('bank_branch_id'))->first(['bank.id','bank_branches.code','bank_branches.name']);
        }
        $voucher_bank_id = (isset($bank->id) && $bank->id > 0) ? $bank->id : 0;
        $voucher_branch_code = (isset($bank->code) && $bank->code != "") ? $bank->code : '';
        $voucher_branch_name = (isset($bank->name) && $bank->name != "") ? $bank->name : '';


        $voucher_data = array(
            'user_type'             => Auth::user()->user_type,
            'user_sub_type'         => Auth::user()->user_sub_type,
            'name'                  => $request->get('voucher_name'),
            'voucher_date'          => $request->get('deposit_date'),
            'voucher_bank_id'       => $voucher_bank_id,
            'voucher_branch_id'     => $request->get('bank_branch_id'),
            'voucher_branch_code'   => $voucher_branch_code,
            'voucher_branch_name'   => $voucher_branch_name,
            'depositor_name'        => $request->get('depositor_name'),
            'depositor_address'     => $request->get('depositor_address'),
            'depositor_mobile'      => $request->get('depositor_mobile_no'),
            'is_govt'               => $management_type
        );

        try {
            DB::beginTransaction();
            $groupPayment = GroupPayment::create($voucher_data);
            if ($groupPayment) {
                $tracking_no = $this->getTrackingNo($groupPayment->id);
                GroupPayment::findOrFail($groupPayment->id)->update([
                    'tracking_no' => strtoupper($tracking_no)
                ]);
                Session::flash('success', 'Payment voucher created successfully.');
            }
            $data = ['responseCode' => 1, 'data' => array('insertId' => Encryption::encodeId($groupPayment->id))];
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data = ['responseCode' => 0, 'data' => array('insertId' => '')];
            DB::commit();
            return response()->json($data);
        }

    }

    public function voucherView($group_payment_id)
    {
        if(!ACL::getAccsessRight('group-payment', 'V'))
            die("No access right");
        $group_payment_id = Encryption::decodeId($group_payment_id);
        $pdf_voucher_info = PdfGenerator::where('ref_id', $group_payment_id)->where('pdf_type', 2)->first();
        $pdf_certificate_info = PdfGenerator::where('ref_id', $group_payment_id)->where('pdf_type', 4)->first();
        $group_certificate_info = PdfGenerator::createGroupCertificate($group_payment_id);

        $voucherInfo = GroupPayment::where('id', $group_payment_id)->where('is_archived',0)->first();
        if(!$voucherInfo)
        {
            Session::flash('error', "Sorry! Voucher is invalid!!!");
            return redirect('registration/reg-voucher');
        }

        $pilgrims = Pilgrim::where('group_payment_id', $group_payment_id)
            ->where("pilgrims.is_archived", '=', 0)
            ->get(['id', 'full_name_english', 'tracking_no', 'national_id', 'birth_date', 'mobile', 'father_name',
                'village_ward', 'police_station', 'district', 'post_code', 'gender', 'occupation', 'is_govt', 'dependent_id',
                'passport_no', 'pass_type', 'pass_exp_date', 'pass_village', 'pass_thana', 'pass_district', 'pass_post_code', 'identity', 'birth_certificate']);

        if (!$pilgrims) {
            Session::flash('error', 'Invalid information');
            return redirect('group-payment');
        }

        $groupPaymentInfo = GroupPayment::select('group_payment.*', 'bank.name as bank_name', 'bank_branches.name as bank_branch_name')
            ->leftJoin('bank_branches', 'group_payment.voucher_branch_id', '=', 'bank_branches.id')
            ->leftJoin('bank', 'bank.id', '=', 'bank_branches.bank_id')
            ->find($group_payment_id);
        $configuration = Config::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->lists('value', 'caption');
        $pdf_base_path = Config::where('caption', 'PDF_BASE_PATH')->pluck('value');
        return view('GroupPayment::view', compact('pdf_certificate_info','voucherInfo','group_info', 'pilgrims', 'group_payment_id', 'groupPaymentInfo', 'configuration', 'pdf_voucher_info', 'group_certificate_info','pdf_base_path'));
    }

    public function editPaidVoucher($group_payment_id)
    {
        if(!ACL::getAccsessRight('group-payment', 'E'))
            die("No access right");
        $voucher_id = Encryption::decodeId($group_payment_id);
        $groupPaymentInfo = GroupPayment::select('group_payment.*','bank.name as bank_name', 'bank_branches.id as bank_branch_id', 'district.area_id as district_id', 'thana.area_id as thana_id')
            ->leftJoin('bank_branches', 'group_payment.voucher_branch_id', '=', 'bank_branches.id')
            ->leftJoin('bank', 'bank.id', '=', 'bank_branches.bank_id')
            ->leftJoin('area_info as district', 'bank_branches.district', '=', 'district.area_id')
            ->leftJoin('area_info as thana', 'bank_branches.thana', '=', 'thana.area_id')
            ->where('group_payment.id',$voucher_id)
            ->first();
        $district_list = ['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm', 'area_id')->all();
        return view('GroupPayment::edit_voucher_modal', compact('group_payment_id', 'bank_list', 'district_list', 'groupPaymentInfo'));
    }

    public function saveVoucherEdit(Request $request, GroupPayment $groupPayment)
    {
        // In case of no access right
        if(!ACL::getAccsessRight('group-payment', 'E')){
            return response()->json(['responseCode' => 0, 'data' => array('message'=>'No access right.')]);
        }
        $encodedId = $request->get('group_payment_id');
        $group_payment_id = Encryption::decodeId($encodedId);

        if($request->get('bank_branch_id') > 0)
        {
            $bank = Bank::join('bank_branches','bank_branches.bank_id','=','bank.id')->where('bank_branches.id',$request->get('bank_branch_id'))->first(['bank.id','bank_branches.code','bank_branches.name']);
        }
        $voucher_bank_id = (isset($bank->id) && $bank->id > 0) ? $bank->id : 0;
        $voucher_branch_code = (isset($bank->code) && $bank->code != "") ? $bank->code : '';
        $voucher_branch_name = (isset($bank->name) && $bank->name != "") ? $bank->name : '';

        $voucher_data = array(
            'user_type' => Auth::user()->user_type,
            'user_sub_type' => Auth::user()->user_sub_type,
            'name' => $request->get('voucher_name'),
            'voucher_date' => $request->get('deposit_date'),
            'voucher_bank_id'       => $voucher_bank_id,
            'voucher_branch_id'     => $request->get('bank_branch_id'),
            'voucher_branch_code'   => $voucher_branch_code,
            'voucher_branch_name'   => $voucher_branch_name,
            'depositor_name' => $request->get('depositor_name'),
            'depositor_address' => $request->get('depositor_address'),
            'depositor_mobile' => $request->get('depositor_mobile_no')
        );
        $is_locked = PdfGenerator::where(['pdf_type' => 2, 'ref_id' => $group_payment_id])->first();
        if ($is_locked && $is_locked->pin > 0) {
            $data = ['responseCode' => 1, 'data' => array('updateId' => $encodedId)];
            \Session::flash('error', 'Voucher is locked, please unlocked the voucher.');
        } else {
            $groupPayment = GroupPayment::where('id', $group_payment_id)
                ->update($voucher_data);
            if ($groupPayment) {
                Session::flash('success', 'Payment voucher is changed successfully.');
                $data = ['responseCode' => 1, 'data' => array('updateId' => $encodedId)];
            }
        }
        return response()->json($data);
    }

    public function getRowDetailsData(Request $request, Pilgrim $pilgrim, GroupPayment $groupPayment)
    {
        $mode = ACL::getAccsessRight('group-payment', 'E');
        $groupPaymentInfo = GroupPayment::find($request->get('group_payment_id'));
        $pilgrims = $pilgrim->getPilgrimList(true, $groupPaymentInfo->is_govt);
        return Datatables::of($pilgrims)
            ->addColumn('add', function ($pilgrims) use ($mode) {
                return $mode==true?'<input type="checkbox" value="' . $pilgrims->id . '" class="pilgrim_id_voucher">':'';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function loadAddPilgrim($group_payment_id)
    {
        return view('GroupPayment::add_pilgrim_modal', compact('group_payment_id'));
    }

    public function loadNewGroupPayment()
    {
        if(!ACL::getAccsessRight('group-payment', 'E'))
            die("No access right.");
        $district_list = ['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm', 'area_id')->all();
        $bank_list = ['' => 'Select one'] + Bank::where('is_active', 1)->orderBy('name', 'ASC')->lists('name', 'id')->all();
        return view('GroupPayment::create-payment', compact('district_list', 'bank_list'));
    }

    //    Get bank list by Thana Id
    public function get_bank_by_thana_id(Request $request)
    {
        $thana_id = $request->get('thanaId');
        $bank_lists = BankBranch::
            join('bank', 'bank.id', '=', 'bank_branches.bank_id')
            ->join('users','users.bank_branch_id','=','bank_branches.id')
            ->where('bank_branches.thana', '=', $thana_id)
            ->where('users.user_status', '=', 'active')
            ->groupBy('bank_branch_id')
            ->orderBy('bank.name', 'ASC')
            ->get([DB::raw("CONCAT(bank.name,' - ',bank_branches.name) AS bank_branch_name"), 'bank_branches.id AS bank_branch_id']);
        $b_list = array();
        if(count($bank_lists)>0){
            foreach ($bank_lists as $key=>$bank_list) {
                $b_list[$bank_list->bank_branch_id] = $bank_list->bank_branch_name;
            }
        }
        $data = ['responseCode' => 1, 'data' => $b_list];
        return response()->json($data);
    }

    public function ajax($operationType, Request $request, GroupPayment $groupPayment)
    {
        $data_entry_mode = 0;
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $management = Session::get('management_type');
//         to remove voucher
        if ($operationType == 'remove-pilgrim-from-voucher') {
            if (!ACL::getAccsessRight('group-payment', 'E')){
                $data = ['responseCode' => 0, 'data' => array('message'=>'No access right.')];
                \Session::flash('error', 'No access right.');
                return response()->json($data);
            }
            $group_payment_id = Encryption::decodeId($request->get('group_payment_id'));
            $pilgrim_id = Encryption::decodeId($request->get('pilgrim_id'));

            $is_locked = PdfGenerator::where(['pdf_type' => 2, 'ref_id' => $group_payment_id])->first();
            if ($is_locked && $is_locked->pin > 0) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Voucher is locked, please unlocked the voucher.');
                return response()->json($data);
            } else {
                $checkPaymentStatus = Pilgrim::where('id', '=', $pilgrim_id)->where('payment_status', '>', 0)->where('is_archived', 0)->count();
                if ($checkPaymentStatus > 0) {
                    $data = ['responseCode' => 1, 'data' => array('')];
                    \Session::flash('error', 'You can not remove the pilgrim, the pilgrims payment already submitted.');
                    return response()->json($data);
                }

                // pilgrim will be removed from pre-reg voucher and also dependent will be removed
                Pilgrim::where(function ($query) use ($pilgrim_id) {
                    $query->where('id', $pilgrim_id)
                        ->where(['is_archived' => 0, 'payment_status' => 0]);
                })
                    ->orWhere(function ($query2) use ($pilgrim_id) {
                        $query2->where('dependent_id', $pilgrim_id)
                            ->where('id', '!=', $pilgrim_id)
                            ->where(['is_archived' => 0, 'payment_status' => 0]);
                    })
                    ->update(['group_payment_id' => 0]);   //fff   if dependent are in different voucher then a problem occurred that is, different voucher pilgrim will be removed

                $data = ['responseCode' => 1, 'data' => array($pilgrim_id)];
                GroupPayment::where('id', $group_payment_id)->update([
                    'updated_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id
                ]);
                PdfGenerator::where('pdf_type', 2)
                    ->where('ref_id', $group_payment_id)
                    ->update(['pin' => '0']);
                Session::flash('success', 'Pilgrim removed from voucher successfully.');
            }
        }elseif ($operationType == 'add-pilgrim') {
            if (!ACL::getAccsessRight('group-payment', 'E')){
                $data = ['responseCode' => 0, 'data' => array('message'=>'No access right.')];
                \Session::flash('error', 'No access right.');
                return response()->json($data);
            }

            $group_payment_id = Encryption::decodeId($request->get('group_payment_id'));
            $pilgrims_ids = $request->get('pilgrims_id');
            $is_locked = PdfGenerator::where(['pdf_type' => 2, 'ref_id' => $group_payment_id])->first();
            if ($is_locked && $is_locked->pin > 0) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Voucher is locked, please unlocked the voucher.');
                return response()->json($data);
            }

            $checkPaymentStatus = Pilgrim::whereIn('id', $pilgrims_ids)->where('payment_status', '>', 0)->where('is_archived', 0)->count();
            if ($checkPaymentStatus > 0) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Those pilgrim information has been changed, please try again.');
                return response()->json($data);
            }

            $data = ['responseCode' => 1, 'data' => array($group_payment_id)];
            $updateable_pilgrims = Pilgrim::getEligiblePilgrimsForPreRegVoucher($users_type, $type, $management, $pilgrims_ids);
            $hasImagePermanentAddress = Pilgrim::checkImageAndPermanentAddress($updateable_pilgrims);
            if ($hasImagePermanentAddress !== true) {
                $data = ['responseCode' => 1, 'data' => array('')];
                $msg='Those pilgrims ['.$hasImagePermanentAddress.'] Image, Permanent or Present address not set yet, update those information and try again.';
                \Session::flash('error', $msg);
                return response()->json($data);
            }

            $update = Pilgrim::whereIn('id', $updateable_pilgrims)->update(['group_payment_id' =>$group_payment_id]);

            GroupPayment::where('id', $group_payment_id)->update([
                'updated_at' => Carbon::now(),
                'updated_by' => Auth::user()->id
            ]);
            PdfGenerator::where('pdf_type', 2)
                ->where('ref_id', $group_payment_id)
                ->update(['pin' => '0']);
            Session::flash('success', 'Payment voucher updated successfully.');
        }
        return response()->json($data);
    }

    public function printVoucher($id)
    {
        $p_id = Encryption::decodeId($id);
        $pdf_file_path = CommonFunction::getResourcePath(0,0,$p_id);
        if($pdf_file_path==false){
            dd('Sorry File has been moved or corrupted. Please contact with system admin. PDF code: 8001');
        }else{

            //$url = "https://cdn-pdf.pilgrimdb.org:8055/developer_uat/2016/1022/79_moha.al_636127303230151094.pdf";
            $ch = curl_init();
            curl_setopt ($ch, CURLOPT_URL, $pdf_file_path);
            curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 150);
            curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            $response = curl_exec($ch);
            return response($response)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', 'application/pdf')
                ->header('Content-length', strlen($response))
                ->header('Content-Disposition', 'attachment; filename=' . $id.'.pdf')
                ->header('Content-Transfer-Encoding', 'binary');
        }

    }

    public function checkPdfStatus(Request $request)
    {
        // In case of no access right
        if (!ACL::getAccsessRight('group-payment', 'E')){
            $data = ['responseCode' => -11, 'data' => "No access right, please contact with sys. admin."];// -11 for no access right
            \Session::flash('error', 'No access right.');
            return response()->json($data);
        }
        $group_payment_id = Encryption::decodeId($request->get('payment_id'));

        // count pilgrim
        $total_pilgrim = Pilgrim::where('group_payment_id', $group_payment_id)->where('is_archived', 0)->count();
        $max_pilgrim_per_voucher = Configuration::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->pluck('value');
        $pdf_type = $request->get('pdf_type');
        $pdf_flag = $request->get('pdf_flag');

        if ($pdf_flag > 2) return -9;

        $pdf_info = PdfGenerator::where('ref_id', $group_payment_id)
            ->where('pdf_type', $pdf_type)->first();

        if (!$pdf_info) { // Create New
            PdfGenerator::create([
                'ref_id' => $group_payment_id,
                'pdf_type' => $pdf_type,
                'status' => 0
            ]);
            $pdf_info = PdfGenerator::where('ref_id', $group_payment_id)
                ->where('pdf_type', $pdf_type)->first();

        }elseif (($pdf_info->status == 1 && $pdf_flag == 1) || ($pdf_info->status != 1 && $pdf_info->no_of_try >3)) {
            // Re-Generating group payment voucher
            PdfGenerator::where([
                'ref_id' => $group_payment_id,
                'pdf_type' => $pdf_type
            ])->update(['status' => 0, 'no_of_try' => 0]);
            $pdf_info = PdfGenerator::where('ref_id', $group_payment_id)
                        ->where('pdf_type', $pdf_type)->first();
        }
        if($total_pilgrim>$max_pilgrim_per_voucher){
            // -5 -> maximum pilgrim exceeded
            $data = ['responseCode' => -5, 'data' => "Maximum $max_pilgrim_per_voucher pilgrims in each voucher"];
        } else {
            $pdf_file_path = CommonFunction::getResourcePath(0,0,$pdf_info->id);
            $data = ['responseCode' => 1, 'data' => $pdf_info->status, 'id' => Encryption::encodeId($pdf_info->id),'download_link'=>$pdf_file_path];
        }
        return response()->json($data);
    }

    public function generateVoucher($group_payment_id)
    {
        if (!ACL::getAccsessRight('group-payment', 'E'))
            die("No access right.");
        $group_payment_id = Encryption::decodeId($group_payment_id);
        PdfGenerator::create([
            'ref_id' => $group_payment_id,
            'pdf_type' => 2,
            'status' => 0,
            'created_by' => Auth::user()->id
        ]);
        return redirect('group-payment/view/' . Encryption::encodeId($group_payment_id));
    }

    public function printPaidVoucher($group_payment_id)
    {
        $group_payment_id = Encryption::decodeId($group_payment_id);
        $group_info = GroupPayment::where('id', $group_payment_id)->first();

        $pilgrims = Pilgrim::
        leftJoin('payment', 'payment.pilgrim_id', '=', 'pilgrims.id')
            ->where('pilgrims.group_payment_id', $group_payment_id)
            ->where("pilgrims.is_archived", '=', 0)
            ->get(['pilgrims.id as id', 'full_name_english', 'tracking_no', 'national_id', 'birth_date', 'mobile', 'father_name',
                'village_ward', 'police_station', 'district', 'post_code', 'gender', 'occupation', 'is_govt',
                'passport_no', 'pass_type', 'pass_exp_date', 'pass_village', 'pass_thana', 'pass_district', 'pass_post_code', 'payment.confirmed_at',
                'pilgrims.serial_no']);

        $voucherInfo = GroupPayment::leftJoin('payment_status', 'payment_status.id', '=', 'group_payment.payment_status')
            ->leftJoin('users', 'group_payment.confirmed_by', '=', 'users.id')
            ->leftJoin('bank', 'group_payment.bank_id', '=', 'bank.id')
            ->where('group_payment.id', $group_payment_id)
            ->orderBy('group_payment.created_at', 'desc')
            ->first(['group_payment.id as payment_id', 'bank.name as bank_name', 'group_payment.branch_code', 'group_payment.ref_no', 'group_payment.created_at as trxn_period',
                'users.user_full_name as bank_user_name']);

        $configuration = Config::lists('value', 'caption');
        return view('GroupPayment::group-paid-voucher', compact('group_info', 'pilgrims', 'configuration', 'voucherInfo'));
    }

    public function voucherUnlockX($id)
    {
        if (ACL::getAccsessRight('group-payment', 'E'))
            die("No access right.");
        $voucher_id = Encryption::decodeId($id);
        $group_payment = GroupPayment::findOrFail($voucher_id);
        if ($group_payment->payment_status == 0) {
            PdfGenerator::where(['ref_id' => $voucher_id, 'pdf_type' => 2])->update(['pin' => 0]);
            Session::flash('success', 'Voucher unlocked');
        } else {
            Session::flash('error', 'Payment status has been changed.');
        }
        return redirect()->back();
    }

    public function voucherUnlock($type, $id)
    {
        if (!ACL::getAccsessRight('group-payment', 'E'))
            die("No access right.");
        $voucher_id = Encryption::decodeId($id);
        $group_payment = GroupPayment::findOrFail($voucher_id);
        if ($type == 'unlock') {
            if ($group_payment->payment_status == 0) {
                GroupPayment::where('id', $voucher_id)->update(array('is_locked' => 0));
                PdfGenerator::where('pdf_type', 2)
                    ->where('ref_id', $voucher_id)
                    ->update(['pin' => '0']);
                Session::flash('success', 'Voucher unlocked');
            } else {
                Session::flash('error', 'Payment status has been changed.');
            }
        } elseif ($type == 'lock') {
            if ($group_payment->payment_status == 0) {
                GroupPayment::where('id', $voucher_id)->update(array('is_locked' => 1));
                PdfGenerator::where('pdf_type', 2)
                    ->where('ref_id', $voucher_id)
                    ->update(['pin' => '0']);
                Session::flash('success', 'Voucher Locked');
            } else {
                Session::flash('error', 'Payment status has been changed.');
            }
        }
        return redirect()->back();
    }

    /*     * ********************** Controller Class ends here *************************** */
}
