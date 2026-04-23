<?php

namespace App\Modules\Group\Controllers;

use App;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\GroupPayment\Models\GroupPayment;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Group\Models\Group;
use App\Modules\Registration\Models\Registration;
use App\Modules\RegistrationVoucher\Models\BankAccount;
use App\Modules\RegistrationVoucher\Models\RegVoucher;
use App\Modules\Settings\Models\Bank;
use App\Modules\Package\Models\HajjPackages;
use App\Modules\Payment\Models\Config;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Users\Models\AreaInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use yajra\Datatables\Datatables;

class GroupController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    public function index() {
        return view("group::group-list");
    }

    public function getRowDetailsData(Group $group) {
        $groups = $group->getList();

        return Datatables::of($groups)
            ->addColumn('action', function ($groups) {
                return '<a href="' . url('group/view/' . Encryption::encodeId($groups->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function create() {
        $leader = ['' => 'Select One'];
        return view("group::form-create", compact('leader'));
    }

    public function storeGroup(Request $request) {
        $this->validate($request, [
            'group_name' => 'required',
            'management' => 'required',
            'details' => 'required',
        ]);
        if(Session::get('management_type')=='Private'){
            $is_govt = 'Private';
        }elseif(Session::get('management_type')=='Government'){
            $is_govt = 'Government';
        }

        $count = 1;
        if($request->get('leader_id')!=''){
            $count = Pilgrim::where('id', $request->get('leader_id'))
                ->where('is_archived', 0)->count();
        }

        if ($count) {
                    $insert = Group::create(
                        array(
                            'group_name' => $request->get('group_name'),
                            'leader_id' => $request->get('leader_id'),
                            'is_govt' => $is_govt,
                            'details' => $request->get('details'),
                            'user_type' => Auth::user()->user_type,
                            'user_sub_type' => Auth::user()->user_sub_type,
                            'created_by' => CommonFunction::getUserId()
                        ));

                    Pilgrim::where('id', $request->get('leader_id'))->where('is_archived', 0)->update([
                        'group_id' => $insert->id
                    ]);

                    Session::flash('success', 'Data is stored successfully!');
                    $url = "/group/group-edit/" . Encryption::encodeId($insert->id);
            }else {
                Session::flash('error', 'Invalid information [GC1001]!');
                $url = "group";
            }
        return redirect($url);

    }

    public function groupEdit($id) {
        /* have to add checklist or Permission of edit */
        $decoded_group_id = Encryption::decodeId($id);
        $group = Group::find($decoded_group_id);
        // leader can be only over 18 years old & only male.

        /*
        $leader = [''=>'None']+Pilgrim::where('group_id', '=', $decoded_group_id)
            ->where("is_archived", 0)
            ->where('gender', '=', 'male')
            ->where('birth_date', '<', DB::raw('date_add(now(), interval -18 year)'))
            ->orderBy('full_name_english')
            ->lists('full_name_english', 'id')->all();
        */

        $user_sub_type = 0;
        if (Session::get('management_type') == 'Private') {
            $user_sub_type = Auth::user()->user_sub_type;
        }
        $leader= ['' => 'Select One'] + Pilgrim::whereIn('group_id',[0,$decoded_group_id])
            ->where('user_type',Auth::user()->user_type)
            ->where('pre_reg_agency_id',$user_sub_type)
            ->where("is_archived", 0)
            ->where('gender', '=', 'male')
            ->where("is_govt", Session::get('management_type'))
            ->where('payment_status', 0)
            ->where('birth_date', '<', DB::raw('date_add(now(), interval -18 year)'))
            ->orderBy('full_name_english')
            ->lists('full_name_english', 'id')
            ->all();
        return view("group::form-edit", compact('id', 'group', 'leader'));
    }

    public function groupUpdate($id, Request $request) {
        $this->validate($request, [
            'group_name' => 'required',
            'details' => 'required',
        ]);

        $decoded_group_id = Encryption::decodeId($id);
        $count = 1;
        if($request->get('leader_id')!=''){
            $count = Pilgrim::where('id', $request->get('leader_id'))
                ->where('is_archived', 0)->count();
        }
        if($count){
            Group::where('id', $decoded_group_id)
                ->update([
                    'leader_id' => $request->get('leader_id'),
                    'group_name' => $request->get('group_name'),
                    'details' => $request->get('details'),
                    'updated_by' => CommonFunction::getUserId()
                ]);
            Pilgrim::where('id', $request->get('leader_id'))
                    ->update(['group_id' => $decoded_group_id]);
        }else {
            Session::flash('error', 'Invalid information [GC1002]');
            return redirect('group');
        }

        \Session::flash('success', 'Successfully Edited!');
        return redirect('group/group-edit/' . $id);
    }

    public function view($id) {
        $group_id = Encryption::decodeId($id);
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $management = Session::get('management_type');
        $group = Group::find($group_id);
        $group_leader = Pilgrim::where('id', $group->leader_id)->first(['full_name_english as leader', 'tracking_no']);
        //dd($group_leader);
        //$getList = Group::leftJoin('pilgrims', 'pilgrim_groups.id', '=', 'pilgrims.group_id')
        $getList = Group::leftJoin('pilgrims', function($join)
        {
            $join->on('pilgrim_groups.id', '=', 'pilgrims.group_id');
            $join->on('pilgrims.is_archived','=',DB::raw(0));
        })
            ->leftJoin('img_pilgrim', 'img_pilgrim.ref_id', '=', 'pilgrims.id')
            ->where('pilgrim_groups.id', $group_id)
            ->where('pilgrim_groups.is_archived', 0)
            ->get(['pilgrims.id as pilgrim_id', 'pilgrims.full_name_english as pilgrim_name', 'pilgrims.birth_date as pilgrim_dob', 'pilgrims.tracking_no',
                'img_pilgrim.details as pilgrim_picture']);
        $group_wise_pilgrims = array();
        foreach($getList as $key=>$pilgrim){
            $group_wise_pilgrims[] = $pilgrim->pilgrim_id;
        }
        $voucher_addable_pilgrim = Pilgrim::getEligiblePilgrimsForPreRegVoucher($users_type,$type, $management,$group_wise_pilgrims);
        return view("group::view-group", compact('group', 'group_leader', 'getList','voucher_addable_pilgrim'));
    }

    public function loadPreRegVoucherCreate($group_id) {
        $bank_list = ['' => 'Select one'] + Bank::where('is_active',0)->orderBy('name', 'ASC')->lists('name', 'id')->all();
        $district_list = ['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm', 'area_id')->all();
        return view('group::load-pre-reg-voucher-create', compact('group_id','bank_list','district_list'));
    }

    public function loadRegVoucherCreate()
    {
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
        return view('group::load-reg-voucher-create', compact('account_list', 'hajj_packz', 'configuration'));
    }

    public function preRegVoucherSave(Request $request, GroupPayment $groupPayment) {
        $data_entry_mode = 0;
        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $management = Session::get('management_type');

        $group_id=Encryption::decodeId($request->get('group_id'));
        $pilgrims=Pilgrim::where('group_id', $group_id)->get(['id']);

        // Data entry mode
        if($management=='Private'){
            $data_entry_mode = Configuration::where('caption','PRIVATE_DATA_ENTRY_MODE')->pluck('value');
        }elseif($management=='Government'){
            $data_entry_mode = Configuration::where('caption','GOVT_DATA_ENTRY_MODE')->pluck('value');
        }
        if($data_entry_mode==0){
            return response()->json(['responseCode' => 0, 'data' => array('insertId' =>'')]);
        }

        //$configuration = Config::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->first();
        $updateable_pilgrims = Pilgrim::getEligiblePilgrimsForPreRegVoucher($users_type,$type, $management,$pilgrims);

        /*$totalNoOfpilgrims =  count($updateable_pilgrims);
        if ($totalNoOfpilgrims>$configuration->value) {
            $data = ['responseCode' => -1, 'data' => array('errMsg' => 'Pilgrim Limit Overflow, Maximum can be '.$configuration->value.'.')];
            return response()->json($data);
        }*/
        $hasImagePermanentAddress = Pilgrim::checkImageAndPermanentAddress($updateable_pilgrims);
        if ($hasImagePermanentAddress !== true) {
            $msg='Those pilgrims ['.$hasImagePermanentAddress.'] image or permanent address not set yet , please try again.';
            $data = ['responseCode' => -1, 'data' => array('errMsg' => $msg)];
            return response()->json($data);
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
            'is_govt'               => $management
        );

        try{
            DB::beginTransaction();
            $groupPayment = GroupPayment::create($voucher_data);
            if ($groupPayment) {
                $tracking_no = CommonFunction::generateTrackingID('G', $groupPayment->id);
                GroupPayment::findOrFail($groupPayment->id)->update([
                    'tracking_no' => strtoupper($tracking_no)
                ]);
                Session::flash('success', 'Pre-registration voucher created successfully.');
            }
            $data = ['responseCode' => 1, 'data' => array('insertId' => Encryption::encodeId($groupPayment->id))];

            // pilgrim will be added to pre-reg voucher and also dependent will be added


            $updateable_pilgrims = Pilgrim::getEligiblePilgrimsForPreRegVoucher($users_type,$type, $management,$pilgrims);
            $update=Pilgrim::whereIn('id',$updateable_pilgrims)->update(['group_payment_id'=>$groupPayment->id]);

            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollback();
            $data = ['responseCode' => 0, 'data' => array('insertId' =>'')];
            return response()->json($data);
        }

    }

    public function regVoucherSave(Request $request)
    {
        if (!ACL::getAccsessRight('reg-voucher', 'A'))
            die('no access right!');
        $validator = Validator::make($request->all(), [
            'voucher_name' => 'required',
            'deposit_date' => 'required',
            'total_pilgrim' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }

        $users_type = Auth::user()->user_type;
        $type = explode('x', $users_type);
        $management = Session::get('management_type');
        $group_id = Encryption::decodeId($request->get('group_id'));
        $pilgrims=Pilgrim::where('group_id', $group_id)->get(['id']);
        $totalNoOfpilgrims =  count(Registration::getEligiblePilgrimsForRegVoucher($users_type,$type, $management,$pilgrims));
        $configuration = Config::where('caption', 'MAX_PILGRIM_PER_VOUCHER')->first();
        if ($request->get('total_pilgrim') > $configuration->value || $request->get('total_pilgrim') < 1) {
            $data = ['responseCode' => -1, 'data' => array('errMsg' => 'Number of total pilgrims is invalid.')];
            return response()->json($data);
        }
        if ($totalNoOfpilgrims>$configuration->value) {
            $data = ['responseCode' => -1, 'data' => array('errMsg' => 'Pilgrim Limit Overflow, Maximum can be '.$configuration->value.'.')];
            return response()->json($data);
        }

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
            'is_govt' => $management,
            'bank_id' => 0,
            'branch_id' => 0,
            'bank_account_id' => 0,
            'Voucher_bank_id' => 0,
            'voucher_branch_id' => 0
        );

        if ($management == 'Private') {
            $bank_info = BankAccount::where('id', '=', $request->get('bank_account_id'))->first(['bank_id', 'branch_id']);
            $voucher_data['bank_id'] = $bank_info->bank_id;
            $voucher_data['branch_id'] = $bank_info->branch_id;
            $voucher_data['bank_account_id'] = $request->get('bank_account_id');
            $voucher_data['Voucher_bank_id'] = $bank_info->bank_id;
            $voucher_data['voucher_branch_id'] = $bank_info->branch_id;
        } elseif ($management == 'Government') {
            $voucher_data['Voucher_bank_id'] = $session_bank_info->bank_id_govt;
            $voucher_data['voucher_branch_id'] = $session_bank_info->branch_id_govt;
        }

        try {
            DB::beginTransaction();
            $regVoucher = RegVoucher::create($voucher_data);
            if ($regVoucher) {
                $tracking_no = CommonFunction::generateTrackingID('R', $regVoucher->id);
                RegVoucher::findOrFail($regVoucher->id)->update([
                    'tracking_no' => strtoupper($tracking_no)
                ]);
                Session::flash('success', 'Registration voucher created successfully.');
            }

            $updateable_pilgrims = Registration::getEligiblePilgrimsForRegVoucher($users_type,$type, $management,$pilgrims);
            $update=Pilgrim::whereIn('id',$updateable_pilgrims)->update(['reg_voucher_id' => $regVoucher->id]);

            $data = ['responseCode' => 1, 'data' => array('insertId' => Encryption::encodeId($regVoucher->id))];
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            dd($e->getMessage().'-Line: '.$e->getLine());
            DB::rollback();
            $data = ['responseCode' => 0, 'data' => array('insertId' => '')];
            return response()->json($data);
        }
    }


//  get the list of group leader
    public function groupLeaderList(Request $request)
    {
        $user_sub_type = 0;
        if (Session::get('management_type') == 'Private') {
            $user_sub_type = Auth::user()->user_sub_type;
        }

        $get_data= Pilgrim::where('group_id', 0)
            ->where('user_type',Auth::user()->user_type)
            ->where('pre_reg_agency_id',$user_sub_type)
            ->where("is_archived", 0)
            ->where('gender', '=', 'male')
            ->where("is_govt", Session::get('management_type'))
            ->where('payment_status', 0)
            ->where('birth_date', '<', DB::raw('date_add(now(), interval -18 year)'))
            ->orderBy('full_name_english')
            ->lists('full_name_english', 'id')
            ->all();

        $data = ['responseCode' => 1, 'data' => $get_data];
        return response()->json($data);
    }
    /*     * *******************End of Controller******************** */
}
