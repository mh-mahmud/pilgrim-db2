<?php

namespace App\Modules\Settings\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LoginController;
use App\Libraries\CommonFunction;
use App\Libraries\ACL;
use App\Libraries\Encryption;
use App\Modules\Dashboard\Models\Dashboard;
use App\Modules\Monazzem\Models\Monazzem;
use App\Modules\Payment\Models\BankBranch;
use App\Modules\Payment\Models\Payment;
use App\Modules\Payment\Models\PdfGenerator;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\RegistrationVoucher\Models\RegVoucher;
use App\Modules\RegistrationVoucher\Models\RegVoucherDetails;
use App\Modules\Sb\Models\SbStatus;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Settings\Models\HajjSessions;
use App\Modules\Settings\Models\AgencyType;
use App\Modules\Settings\Models\AgencyListing;
use App\Modules\Settings\Models\Area;
use App\Modules\Settings\Models\PilgrimListing;
use App\Modules\Settings\Models\Notification;
use App\Modules\Settings\Models\FaqTypes;
use App\Modules\Settings\Models\Security;
use App\Modules\Settings\Models\Notice;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Users\Models\UsersModel;
use App\Modules\Users\Models\UserTypes;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Excel;
use Mockery\CountValidator\Exception;
use Session;
use App\Modules\Settings\Models\Bank as Bank;
use App\Modules\Settings\Models\Agency;
use App\Modules\Settings\Models\Uisc;
use yajra\Datatables\Datatables;

class SettingsController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            \App::setLocale(Session::get('lang'));
        ACL::db_reconnect();
    }

    public function index() {
        return view("settings::index");
    }

    public function bank() {

        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $getList = Bank::all();
        return view("settings::bank.list", compact('getList'));
    }

    public function createBank() {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        return view("settings::bank.form-basic");
    }

    public function storeBank(Request $request) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');

        $this->validate($request, [
            'name' => 'required',
            'code' => 'required',
            'location' => 'required',
            'email' => 'required|email',
            'phone' => 'required|Max:20|bd_phone',
            'location' => 'required',
        ]);
        try {
            $insert = Bank::create(
                array(
                    'name' => $request->get('name'),
                    'code' => $request->get('code'),
                    'email' => $request->get('email'),
                    'phone' => $request->get('phone'),
                    'location' => $request->get('location'),
                    'address' => $request->get('address'),
                    'website' => $request->get('website')
                ));

            Session::flash('success', 'Data is stored successfully!');
            return redirect('/settings/edit-bank/' . Encryption::encodeId($insert->id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function editBank($id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $bank_id = Encryption::decodeId($id);
        $data = Bank::where('id', $bank_id)->first();

        return view("settings::bank.edit", compact('data', 'id'));
    }

    public function updateBank($id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');

        $bank_id = Encryption::decodeId($id);
        $this->validate($request, [
            'name' => 'required',
            'code' => 'required',
            'email' => 'required|email',
            'phone' => 'required|bd_phone',
            'location' => 'required',
        ]);
//        $bankData= Bank::find($bank_id);
//        $bankData->name=$request->get('name');
//        $bankData->code=$request->get('code');
//        $bankData->location=$request->get('location');
//        $bankData->email=$request->get('email');
//        $bankData->phone=$request->get('phone');
//        $bankData->address=$request->get('address');
//        $bankData->website=$request->get('website');
//        $bankData->save();
//


        Bank::where('id', $bank_id)->update([
            'name' => $request->get('name'),
            'code' => $request->get('code'),
            'location' => $request->get('location'),
            'email' => $request->get('email'),
            'phone' => $request->get('phone'),
            'address' => $request->get('address'),
            'website' => $request->get('website')
        ]);

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/settings/edit-bank/' . $id);
    }

    public function viewBank($id) {
        $bank_id = Encryption::decodeId($id);
        $data = Bank::where('id', $bank_id)->first();

        $getList = Payment::groupBy('payment_status')
            ->get(['payment_type', 'payment_status', DB::raw('sum(amount) amount'), DB::raw('count(distinct branch_code) noOfBranch')]);

        return view("settings::bank.view", compact('data', 'id', 'bank_id', 'getList'));
    }

    /* Start of Agency related functions */

    public function agency() {
        $getList = Agency::all();
        return view("settings::agency.list", compact('getList'));
    }

    public function getAgencyDetailsData() {
        $agency = Agency::get(['id', 'name', 'license_no', 'phone', 'email', 'location']);
        $mode = ACL::getAccsessRight('settings', 'E');
        return Datatables::of($agency)
            ->addColumn('action', function ($agency) use ($mode) {
                if ($mode) {
                    $monazzem_id = Monazzem::where('agency_id', $agency->id)->pluck('id');

                    $monazzem_info = !empty($monazzem_id) ? '<a href="/registration/monazzem/view-monazzem/' . Encryption::encodeId($monazzem_id) .
                        '" class="btn btn-xs btn-success"><i class="fa fa-user-md "></i> <b>Monazzem<b/></a>' : '';

                    return '<a href="/settings/edit-agency/' . Encryption::encodeId($agency->id) .
                    '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> <b>Open<b/></a>'
                    . '&nbsp; ' . $monazzem_info;
                } else
                    return '';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function createAgency() {
        return view("settings::agency.create");
    }

    public function storeAgency(Request $request) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $this->validate($request, [
            'name' => 'required',
            'license_no' => 'required',
            'email' => 'required|email',
            'phone' => 'required|Max:20|bd_phone',
            'license_issue_date' => 'required|date',
            'license_expire_date' => 'required|date',
            'iata_no' => '',
            'iata_issue_date' => 'date',
            'iata_expired_date' => 'date',
            'is_govt' => 'required',
            'agency_road' => 'required',
            'post_box' => '',
            'post_code' => '',
            'agency_fax' => '',
            'agency_website' => '',
        ]);
        try {
            $iataIssueDate = !empty($request->get('iata_issue_date')) ? CommonFunction::changeDateFormat($request->get('iata_issue_date'), true) : '';
            $iataExpireDate = !empty($request->get('iata_expired_date')) ? CommonFunction::changeDateFormat($request->get('iata_expired_date'), true) : '';

            $insert = Agency::create(
                array(
                    'name' => $request->get('name'),
                    'license_no' => $request->get('license_no'),
                    'email' => $request->get('email'),
                    'phone' => $request->get('phone'),
                    'location' => $request->get('location'),
                    'license_issue_date' => CommonFunction::changeDateFormat($request->get('license_issue_date'), true),
                    'license_expire_date' => CommonFunction::changeDateFormat($request->get('license_expire_date'), true),
                    'iata_no' => $request->get('iata_no'),
                    'iata_issue_date' => $iataIssueDate,
                    'iata_expired_date' => $iataExpireDate,
                    'agency_road' => $request->get('agency_road'),
                    'post_box' => $request->get('post_box'),
                    'post_code' => $request->get('post_code'),
                    'agency_fax' => $request->get('agency_fax'),
                    'agency_website' => $request->get('agency_website'),
                    'created_by' => CommonFunction::getUserId(),
                    'is_govt' => $request->get('is_govt')
                ));

            Session::flash('success', 'Data is stored successfully!');
            return redirect('/settings/edit-agency/' . Encryption::encodeId($insert->id));
        } catch (\Exception $e) {
            //dd($e->getMessage().''.$e->getLine());
            Session::flash('error', 'Sorry! Something went wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function editAgency($id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $agency_id = Encryption::decodeId($id);
        $data = Agency::leftJoin('agency_listing as al', 'al.agency_id', '=', 'agency.id')
            ->where('agency.id', $agency_id)
            ->orderBy('al.created_at', 'desc')
            ->first();
        return view("settings::agency.edit", compact('data', 'id'));
    }

    public function updateAgency($id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $agency_id = Encryption::decodeId($id);

        $this->validate($request, [
            'name' => 'required',
            'license_no' => 'required',
            'email' => 'required|email',
            'phone' => 'required|Max:20|bd_phone',
            'license_issue_date' => 'required|date',
            'license_expire_date' => 'required|date',
            'iata_no' => '',
            'iata_issue_date' => 'date',
            'iata_expired_date' => 'date',
            'agency_road' => 'required',
            'post_box' => '',
            'post_code' => '',
            'agency_fax' => '',
            'agency_website' => '',
            'is_active' => 'required',
        ]);

        $iataIssueDate = !empty($request->get('iata_issue_date')) ? CommonFunction::changeDateFormat($request->get('iata_issue_date'), true) : '';
        $iataExpireDate = !empty($request->get('iata_expired_date')) ? CommonFunction::changeDateFormat($request->get('iata_expired_date'), true) : '';

        Agency::where('id', $agency_id)->update([
            'name' => $request->get('name'),
            'license_no' => $request->get('license_no'),
            'email' => $request->get('email'),
            'phone' => $request->get('phone'),
            'license_issue_date' => CommonFunction::changeDateFormat($request->get('license_issue_date'), true),
            'license_expire_date' => CommonFunction::changeDateFormat($request->get('license_expire_date'), true),
            'iata_no' => $request->get('iata_no'),
            'iata_issue_date' => $iataIssueDate,
            'iata_expired_date' => $iataExpireDate,
            'location' => $request->get('location'),
            'agency_road' => $request->get('agency_road'),
            'post_box' => $request->get('post_box'),
            'post_code' => $request->get('post_code'),
            'agency_fax' => $request->get('agency_fax'),
            'agency_website' => $request->get('agency_website'),
            'is_active' => $request->get('is_active'),
            'updated_by' => CommonFunction::getUserId()
        ]);


        AgencyListing::where('hajj_session_id', Session::get('active_session'))
            ->where('agency_id', $agency_id)
            ->update([
                'no_of_pilgrim' => $request->get('no_of_pilgrim'),
                'no_of_guide' => $request->get('no_of_guide'),
                'no_of_monazzem' => $request->get('no_of_monazzem'),
                'no_of_sticker' => $request->get('no_of_sticker'),
                'no_of_foreign_passport' => $request->get('no_of_foreign_passport'),
                'no_of_exchange_pilgrim' => $request->get('no_of_exchange_pilgrim'),
            ]);

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/settings/edit-agency/' . $id);
    }

    /* End of Agency related functions */

    public function uisc() {
        return view("settings::uisc.list");
    }

    public function createUisc() {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        return view("settings::uisc.create");
    }

    public function getUiscDetailsData() {
        $mode = ACL::getAccsessRight('settings', 'V');
        $uisc = Uisc::get(['id', 'name', 'code', 'phone', 'email', 'location']);
//        dd($uisc);
        return Datatables::of($uisc)
            ->addColumn('action', function ($uisc) use ($mode) {
                if ($mode) {
                    return '<a href="/settings/edit-uisc/' . Encryption::encodeId($uisc->id) .
                    '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                } else
                    return '';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function storeUisc(Request $request) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $this->validate($request, [
            'name' => 'required',
            'code' => 'required',
            'email' => 'required|email',
            'phone' => 'required|Max:20|bd_phone',
            'location' => 'required',
        ]);
        try {
            $insert = Uisc::create(
                array(
                    'name' => $request->get('name'),
                    'code' => $request->get('code'),
                    'email' => $request->get('email'),
                    'phone' => $request->get('phone'),
                    'location' => $request->get('location'),
                    'created_by' => CommonFunction::getUserId()
                ));

            Session::flash('success', 'Data is stored successfully!');
            return redirect('/settings/edit-uisc/' . Encryption::encodeId($insert->id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function editUisc($id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $uisc_id = Encryption::decodeId($id);
        $data = Uisc::where('id', $uisc_id)->first();

        return view("settings::uisc.edit", compact('data', 'id'));
    }

    public function updateUisc($id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');

        if (substr($request->get('phone'), 0, 2) == '01') {
            $phone_no = '+88' . $request->get('phone');
        } else {
            $phone_no = $request->get('phone');
        }

        $uisc_id = Encryption::decodeId($id);

        $this->validate($request, [
            'name' => 'required',
            'code' => 'required',
            'email' => 'required|email',
            'phone' => 'required|Max:20|bd_phone',
            'location' => 'required',
        ]);

        Uisc::where('id', $uisc_id)->update([
            'name' => $request->get('name'),
            'code' => $request->get('code'),
            'email' => $request->get('email'),
            'phone' => $phone_no,
            'location' => $request->get('location'),
            'updated_by' => CommonFunction::getUserId()
        ]);

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/settings/edit-uisc/' . $id);
    }

    public function getPoliceStations(Request $request) {
        // no need ACL cause of public path to access by  more user
//        if (!ACL::getAccsessRight('settings', 'V'))
//            die('no access right!');

        if ($request->get('lang') && $request->get('lang') == 'en') {
            $areaField = 'area_info.area_nm';
        } else {
            $areaField = 'area_info.area_nm_ban';
        }

        $data = ['responseCode' => 0, 'data' => ''];
        $area = AreaInfo::where($areaField, $request->get('districtId'))->where('area_type', 2)->first();
        if ($area) {
            $area_id = $area->area_id;
            $get_data = AreaInfo::where('pare_id', DB::raw($area_id))
                ->whereNotNull($areaField)
                ->where('area_type', 3)
                ->select($areaField)
                ->orderBy($areaField)
                ->lists($areaField);

            $data = ['responseCode' => 1, 'data' => $get_data];
        }
        return response()->json($data);
    }

    public function getPoliceStationsWithId(Request $request) {
        // no need ACL cause of public path to access by more user
//        if (!ACL::getAccsessRight('settings', 'V'))
//            die('no access right!');

        if ($request->get('lang') && $request->get('lang') == 'en') {
            $areaField = 'area_info.area_id';
            $areaValue = 'area_info.area_nm';
            $area_select = array('area_info.area_nm', 'area_info.area_id');
        } else {
            $areaField = 'area_info.area_id';
            $areaValue = 'area_info.area_nm_ban';
            $area_select = 'area_info.area_nm_ban,area_info.area_id';
            $area_select = array('area_info.area_nm_ban', 'area_info.area_id');
        }

        $data = ['responseCode' => 0, 'data' => ''];
        $area = AreaInfo::where($areaField, $request->get('districtId'))->where('area_type', 2)->first();
        if ($area) {
            $area_id = $area->area_id;
            $get_data = AreaInfo::where('pare_id', DB::raw($area_id))
                ->whereNotNull($areaField)
                ->where('area_type', 3)
                ->select($area_select)
                ->orderBy($areaField)
                ->lists('area_info.area_nm', 'area_info.area_id');
//                ->lists($areaField, $areaValue);

            $data = ['responseCode' => 1, 'data' => $get_data];
        }
        return response()->json($data);
    }

    public function getThana(Request $request) {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');

        if ($request->get('lang') && $request->get('lang') == 'en') {
            $areaField = 'area_info.area_nm';
        } else {
            $areaField = 'area_info.area_nm_ban';
        }

        $data = ['responseCode' => 0, 'data' => ''];
        $get_data = AreaInfo::where('pare_id', $request->get('districtId'))
            ->whereNotNull($areaField)
            ->where('area_type', 3)
            ->orderBy($areaField)
            ->lists($areaField, 'area_id');
        $data = ['responseCode' => 1, 'data' => $get_data];
        return response()->json($data);
    }

    public function getDistrictUser(Request $request) {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $area_id = $request->get('districtId');
        $get_data = UsersModel::where('district', '=', $area_id)
            ->where(function ($query) {
                return $query->where('user_type', '=', '7x713');
            })
            ->select('user_full_name', 'id')
            ->orderBy('user_full_name')
            ->lists('user_full_name', 'id');
        $data = ['responseCode' => 1, 'data' => $get_data];
        return response()->json($data);
    }

    public function areaList() {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $getList = Area::leftJoin('area_info as ai', 'area_info.pare_id', '=', 'ai.area_id')
            ->get(['area_info.*', 'ai.area_nm as pare_area_nm']);
        return view("settings::area.list", compact('getList'));
    }

    public function createArea() {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $divisions = ['' => 'Select one'] + Area::orderBy('area_nm')
                ->where('pare_id', 0)->lists('area_nm', 'area_id')->all();

        return view("settings::area.form-basic", compact('divisions'));
    }

    public function storeArea(Request $request) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $this->validate($request, [
            'area_nm' => 'required',
            'area_nm_ban' => 'required',
        ]);
        try {
            $area_type = $request->get('area_type');
            if ($area_type == 1) { //for division
                $parent_id = 0;
            } elseif ($area_type == 2) { // for district
                $parent_id = $request->get('division');
            } elseif ($area_type == 3) { //for thana
                $parent_id = $request->get('district');
            }

            $insert = Area::create([
                'area_type' => $area_type,
                'pare_id' => $parent_id,
                'area_nm' => $request->get('area_nm'),
                'area_nm_ban' => $request->get('area_nm_ban'),
            ]);

            Session::flash('success', 'Data is stored successfully!');
            return redirect('/settings/edit-area/' . Encryption::encodeId($insert->id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function editArea($id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $area_id = Encryption::decodeId($id);

        $data = Area::leftJoin('area_info as ai', 'area_info.pare_id', '=', 'ai.area_id')
            ->where('area_info.area_id', $area_id)
            ->get(['area_info.*', 'ai.pare_id as division_id'])[0];

        $divisions = ['' => 'Select one'] + Area::orderBy('area_nm')
                ->where('pare_id', 0)->lists('area_nm', 'area_id')->all();

        return view("settings::area.edit", compact('data', 'id', 'divisions'));
    }

    public function updateArea($id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $area_id = Encryption::decodeId($id);

        $this->validate($request, [
            'area_nm' => 'required',
            'area_nm_ban' => 'required',
        ]);

        $area_type = $request->get('area_type');
        if ($area_type == 1) { //for division
            $parent_id = 0;
        } elseif ($area_type == 2) { // for district
            $parent_id = $request->get('division');
        } elseif ($area_type == 3) { //for thana
            $parent_id = $request->get('district');
        }

        Area::where('area_id', $area_id)->update([
            'area_type' => $area_type,
            'pare_id' => $parent_id,
            'area_nm' => $request->get('area_nm'),
            'area_nm_ban' => $request->get('area_nm_ban'),
        ]);

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/settings/edit-area/' . $id);
    }

    public function get_district_by_division_id(Request $request) {
        $divisionId = $request->get('divisionId');

        $districts = AreaInfo::where('PARE_ID', $divisionId)->orderBy('AREA_NM', 'ASC')->lists('AREA_NM', 'AREA_ID');
        $data = ['responseCode' => 1, 'data' => $districts];
        return response()->json($data);
    }

    public function getAreaData() {
        $areas =Area::leftJoin('area_info as ai', 'area_info.pare_id', '=', 'ai.area_id')
            ->get(['area_info.*', DB::raw('ifnull(ai.area_nm,area_info.area_nm) as pare_area_nm')]);
        $mode = ACL::getAccsessRight('settings', 'E');

        return Datatables::of($areas)
            ->addColumn('action', function ($areas) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('settings/edit-area/' . Encryption::encodeId($areas->area_id)) .
                    '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                } else
                    return '';
            })
            ->editColumn('area_type', function ($areas) {
                if ($areas->area_type == 1) {
                    return 'Division';
                } elseif ($areas->area_type == 2) {
                    return 'District';
                } elseif ($areas->area_type == 3) {
                    return 'Thana';
                }
            })
            ->removeColumn('area_id')
            ->make(true);
    }

    /*
     * Demographic Groups
     */

    public function demoGroupList() {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        return view("settings::demo_group.list");
    }

    public function userType() {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $getList = UserTypes::leftJoin('security_assign as sa', 'sa.id', '=', 'user_types.security_profile_id')
            ->get(['user_types.id', 'type_name', 'security_profile_id', 'auth_token_type', 'db_access_data', 'sa.caption', 'user_types.status']);
        return view("settings::user_type.list", compact('getList'));
    }

    /*
     * edit user type
     */

    public function editUserType($id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $id = Encryption::decodeId($id);
        $security_profiles = Security::orderBy('caption', 'ASC')
            ->lists('caption', 'id');
        $data = UserTypes::where('id', $id)->first();
        return view("settings::user_type.edit", compact('data', 'security_profiles'));
    }

    /*
     * edit user type
     */

    public function updateUserType($encoded_id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $this->validate($request, [
            'type_name' => 'required',
            'auth_token_type' => 'required',
        ]);
        CommonFunction::createAuditLog('userType.edit', $request);
        $id = Encryption::decodeId($encoded_id);
        $update_data = array(
            'type_name' => $request->get('type_name'),
            'security_profile_id' => $request->get('security_profile'),
            'auth_token_type' => $request->get('auth_token_type'),
            'db_access_data' => Encryption::encode($request->get('db_access_data')),
            'user_manual_name' => $request->get('user_manual_name'),
            'max_sign_up' => $request->get('maxmimum_sign_up'),
            'status' => $request->get('status'),
            'updated_by' => CommonFunction::getUserId(),
        );
        $data = UserTypes::where('id', $id)
            ->update($update_data);

        if ($request->get('status') == 'inactive') {
            $user_ids = UsersModel::where('user_type', $id)->get(['id']);
            foreach ($user_ids as $user_id) {
                \App\Http\Controllers\LoginController::killUserSession($user_id);
            }
        }

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('settings/edit-user-type/' . $encoded_id);
    }

    public function getDemoGroupData(PilgrimListing $group, Request $request) {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $session_id = Encryption::decodeId($request->get('sessionId'));
        $groups = $group->getList($session_id);

        return Datatables::of($groups)
            ->addColumn('action', function ($groups) {
                return '<a href="' . url('settings/demo-group-edit/' . Encryption::encodeId($groups->id)) .
                '" class="btn btn-xs btn-info"><i class="fa fa-folder-open-o"></i> Open</a>';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function createDemoGroup($session) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $sb_status = SbStatus::orderBy('id')
            ->lists('status_en', 'id')
            ->all();
        return view("settings::demo_group.create", compact('session', 'sb_status'));
    }

    public function storeDemoGroup($session, Request $request) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $decoded_session = Encryption::decodeId($session);
        $this->validate($request, [
            'name' => 'required',
            'listing_type' => 'required',
            'quota' => 'required',
            'is_govt' => 'required',
            'is_registrable' => 'required',
            'registration_start' => 'required',
            'registration_end' => 'required',
        ]);
        try {

            $sb_status_id = '';
            if ($request->get('sb_status_id')) {
                $sb_status_id = implode(',', $request->get('sb_status_id'));
            }
//            if ($this->checkQuota($request, $decoded_session)) {
            $insert = PilgrimListing::create([
                'name' => $request->get('name'),
                'session_id' => $decoded_session,
                'is_govt' => $request->get('is_govt'),
                'listing_type' => $request->get('listing_type'),
                'quota' => $request->get('quota'),
                'sb_verification' => $request->get('sb_verification'),
                'sb_status_id' => $sb_status_id,
                'is_registrable' => $request->get('is_registrable'),
                'registration_start' => $request->get('registration_start'),
                'registration_end' => $request->get('registration_end'),
                'updated_by' => Auth::user()->id
            ]);


            Session::flash('success', 'Data is stored successfully!');
            return redirect('/settings/demo-group-edit/' . Encryption::encodeId($insert->id));
//            } else {
//                return redirect()->back()
//                                ->withInput()
//                                ->with('error', "Quota can't be exceed from total Quota allocation.");
//            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return Redirect::back()->withInput();
        }
    }
//
//    public function checkQuota(Request $request) {
//        $agency_type = AgencyType::findOrFail($request->get('agency_type_id'));
//        if ($request->get('quota') < $agency_type->quota) {
//            $sum = PilgrimListing::where('agency_type_id', $request->get('agency_type_id'))->sum('quota');
//            if ($request->get('quota') <= ($agency_type->quota - $sum)) {
//                return true;
//            } else {
//                return false;
//            }
//        } else {
//            return false;
//        }
//    }

    public function buildSQLRange($range, $field) {
        $cond = '';
        $ranges = explode(',', trim($range));
        $ins = '';
        for ($i = 0; $i < count($ranges); $i++) {
            $betw = explode('-', $ranges[$i]);
            if (count($betw) == 2) {
                if ($betw[1] - $betw[0] > 0 && $betw[1] - $betw[0] < 2001) {
                    $cond .= (strlen($cond) > 0 ? " OR $field BETWEEN " : " $field BETWEEN ") . $betw[0] . ' AND ' . $betw[1];
                }
            } else {
                $ins .= (strlen($ins) > 0 ? ',' : '') . $ranges[$i];
            }
        }
        if (strlen($ins) > 0) {
            $cond .= (strlen($cond) > 0 ? " OR $field IN(" : " $field IN(") . $ins . ')';
        }
        return trim($cond);
    }

    public function assignPilgrimInList(Request $request, $id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $pilgrim_list_id = Encryption::decodeId($id);
        try {
            DB::beginTransaction();
            $management_type = $request->get('management_type');
            $serial_sql = $this->buildSQLRange($request->get('pilgrim_sr_no'), 'serial_no');
            $pilgrims_list = DB::update(DB::raw("update pilgrims set pilgrim_listing_id='$pilgrim_list_id' where is_govt='$management_type' and is_archived=0 and pilgrim_listing_id=0 and ($serial_sql)"));
            CommonFunction::createAuditLog('add_to_pilgrim_list', $request);
            DB::commit();
            Session::flash('success', $pilgrims_list . ' row updated.');
            return redirect("/settings/demo-group-edit/" . $id);
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Something went wrong!');
            return redirect('settings/demo-group-edit/' . $id);
        }
    }

    public function assignPilgrimInListRemove(Request $request, $id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $pilgrim_list_id = Encryption::decodeId($id);
        try {
            DB::beginTransaction();
            $management_type = $request->get('management_type');
            $serial_sql = $this->buildSQLRange($request->get('pilgrim_sr_no'), 'serial_no');
            $pilgrims_list = DB::select(DB::raw("select * from pilgrims where is_govt='$management_type' and pilgrim_listing_id='$pilgrim_list_id' and ($serial_sql)"));
            $remove_counter = 0;
            $total_pilgrim = count($pilgrims_list);

            if($total_pilgrim>0){
                foreach($pilgrims_list as $key=>$pilgrim){
                    if(!($pilgrim->reg_payment_status==11 || $pilgrim->reg_payment_status==12)){

                        $reg_voucher_id = $pilgrim->reg_voucher_id;

                        // updating pilgrim_listing_id, is_registrable, reg_voucher_id
                        $selected_pilgrim = Pilgrim::find($pilgrim->id);
                        $selected_pilgrim->is_registrable=0;
                        $selected_pilgrim->pilgrim_listing_id=0;
                        $selected_pilgrim->reg_voucher_id=0;
                        $update_status = $selected_pilgrim->save();
                        if($update_status){
                            $remove_counter++;
                        }

                        // update pin and unlock voucher
                        RegVoucher::where('id', $reg_voucher_id)->update(array('is_locked' => 0));
                        PdfGenerator::where('pdf_type', 6)
                            ->where('ref_id', $reg_voucher_id)
                            ->update(['pin' => '0']);
                        // delete reg voucher details
                        RegVoucherDetails::where([
                            'pilgrim_id'=>$pilgrim->id,
                            'reg_voucher_id'=>$reg_voucher_id,
                        ])->delete();
                    }
                }
            }
            // audit log write
            CommonFunction::createAuditLog('remove_from_pilgrim_list', $request);
            DB::commit();
            Session::flash('success',"Total <b>$remove_counter of $total_pilgrim</b> pilgrims removed.");
            return redirect("/settings/demo-group-edit/" . $id);
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Something Wrong!');
            return redirect('settings/demo-group-edit/' . $id);
        }
    }

    public function demoGroupEdit($id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        /* have to add checklist or Permission of edit */
        $decoded_group_id = Encryption::decodeId($id);
        $data = PilgrimListing::find($decoded_group_id);
        $pilgrims_list = Pilgrim::where('pilgrim_listing_id', $decoded_group_id)
                    ->where('pilgrims.is_archived',0)
                    ->orderBy('serial_no')
                    ->get([
                        'id',
                        'tracking_no',
                        'serial_no',
                        'national_id',
                        'full_name_english',
                        'is_govt'
                    ]);
        $session_id = $data->session_id;
        $encoded_session_id = Encryption::encodeId($session_id);
        $sb_status = SbStatus::orderBy('id')
            ->lists('status_en', 'id');
        return view("settings::demo_group.edit", compact('id', 'data', 'encoded_session_id', 'pilgrims_list', 'sb_status'));
    }

    public function loadAgencypage($id) {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        return view("settings::demo_group.add_agency_modal")->with('session_id', $id);
    }

    public function getRowDetailsData($id) {
        $mode = ACL::getAccsessRight('settings', 'V');
        $hajj_session_id = Encryption::decodeId($id);
        $agency = Agency::leftJoin('agency_listing as al', function ($query) use ($hajj_session_id) {
            $query->on('agency.id', '=', 'al.agency_id');
            $query->on('al.hajj_session_id', '=', DB::raw($hajj_session_id));
        })->where('al.id')
            ->where('agency.is_active', '=', \DB::raw('1'))
            ->get(['agency.id', 'agency.name', 'agency.license_no']);
        return Datatables::of($agency)
            ->addColumn('id', function ($agency)  use ($mode)  {
                if ($mode) {
                    return '<input  type="checkbox" name="agency[]" value="' . $agency->id . '" class="agency_id_voucher">';
                }else return '';
            })
            ->make(true);
    }

    public function getAssignedAgency($id) {
        $mode = ACL::getAccsessRight('settings', 'V');
        $hajj_session_id = Encryption::decodeId($id);
        $agency = AgencyListing::join('agency', 'agency_listing.agency_id', '=', 'agency.id')
            ->join('hajj_sessions', 'agency_listing.hajj_session_id', '=', 'hajj_sessions.id')
            ->where('agency_listing.hajj_session_id', '=', $hajj_session_id)
            ->where('agency.is_active', '=', \DB::raw('1'))
            ->orderBy('agency.license_no')
            ->get(['agency.id', 'agency.name', 'agency.license_no', 'agency_listing.id as agency_listing_id']);
        return Datatables::of($agency)
            ->addColumn('id', function ($agency) use ($mode) {
                if ($mode) {
                    return '<a  target="_blank" href="/settings/edit-agency/' . Encryption::encodeId($agency->id) .
                    '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> <b>Open<b/></a>
                            <a href="' . url('settings/agency-listing-delete/' . Encryption::encodeId($agency->agency_listing_id)) . '" onclick="return confirm(\'Are you sure to delete ?\')"  class="btn btn-xs btn-danger"><i class="fa fa-remove"></i></a> &nbsp;';
                }else return '';
            })
            ->make(true);
    }

    public function getAssignedAgencyDelete($id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        AgencyListing::find(Encryption::decodeId($id))->delete();
        Session::flash('warning', 'Agency remove from this session');
        return redirect()->back();
    }

    public function getAgencyList() {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $agency = Agency::get(['id', 'name']);
        return $agency;
//
//        foreach ($agency as $item) {
//            echo $projects = "<input type='checkbox' name='agency[]' value='". $item->id ."'>" . $item->name ."<br>";
//        }
    }

    public function assignAgencyInList(Request $request, $id) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $pilgrim_list_id = Encryption::decodeId($id);
        try {
            DB::beginTransaction();
            foreach ($request->get('agency') as $agency) {
                AgencyListing::insert(array(
                    'hajj_session_id' => $pilgrim_list_id,
                    'agency_id' => $agency,
                    'created_by' => Auth::user()->id
                ));
            }
            DB::commit();
            Session::flash('success', 'Agency added in this session.');
            return redirect('/settings/view-session/' . $id);
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('success', 'Something Wrong!');
            return redirect('/settings/view-session/' . $id);
        }
    }

    public function assignedList($id) {
        /* have to add checklist or Permission of edit */
        $mode = ACL::getAccsessRight('settings', 'V');
        $decoded_group_id = Encryption::decodeId($id);
        $data = PilgrimListing::find($decoded_group_id);
        $pilgrims_list = Pilgrim::where('pilgrim_listing_id', $decoded_group_id)->orderBy('serial_no')->get(['id', 'tracking_no', 'serial_no', 'national_id', 'full_name_english', 'is_govt']);
        $session_id = $data->session_id;
        $encoded_session_id = Encryption::encodeId($session_id);
        return Datatables::of($pilgrims_list)
            ->removeColumn('id')
            ->addColumn('action', function ($pilgrims_list)use ($mode) {
                if ($mode) {
                    return $button = '<a href="' . url('pilgrim-profile/' . Encryption::encodeId($pilgrims_list->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                }else return '';
            })
            ->make(true);
    }

    public function demoGroupUpdate($id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $decoded_group_id = Encryption::decodeId($id);
        $this->validate($request, [
            'name' => 'required',
            'listing_type' => 'required',
            'quota' => 'required',
            'sb_verification' => 'required',
            'is_registrable' => 'required',
            'registration_start' => 'required',
            'registration_end' => 'required',
            'purpose' => 'required',
//            'adjustable_amount' => 'required|numeric'
        ]);
        $session_id = Encryption::decodeId($request->get('session_id'));
        $sb_status_id = '';
        if ($request->get('sb_status_id')) {
            $sb_status_id = implode(',', $request->get('sb_status_id'));
        }

        $data = PilgrimListing::find($decoded_group_id)->update([
            'name' => $request->get('name'),
            'listing_type' => $request->get('listing_type'),
            'quota' => $request->get('quota'),
            'sb_verification' => $request->get('sb_verification'),
            'sb_status_id' => $sb_status_id,
            'is_registrable' => $request->get('is_registrable'),
            'registration_start' => $request->get('registration_start'),
            'registration_end' => $request->get('registration_end'),
//              'adjustable_amount' => $request->get('adjustable_amount'),
            'updated_by' => Auth::user()->id,
            'status' => $request->get('status'),
            'purpose' => $request->get('purpose'),
        ]);
        Session::flash('success', 'Successfully Saved!');
        return redirect('/settings/demo-group-edit/' . $id);
    }

    /* Start of Session related functions */

    public function getHajjSessionsData() {
        $hajjSessions = HajjSessions::orderBy('caption', 'asc')->get(['id', 'caption', 'state']);
        $mode = ACL::getAccsessRight('settings', 'V');
        return Datatables::of($hajjSessions)
            ->addColumn('action', function ($hajjSessions) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('settings/view-session/' . Encryption::encodeId($hajjSessions->id)) .
                    '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                } else
                    return '';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function listSession() {
        return view("settings::session.session-list");
    }

    public function createSession() {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        return view("settings::session.form-create");
    }

    public function storeSession(Request $request) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $this->validate($request, [
            'caption' => 'required||unique:hajj_sessions,caption',
        ]);
        try {
            $insert = HajjSessions::create(
                array(
                    'caption' => $request->get('caption'),
                    'state' => 'inactive',
                    'created_by' => CommonFunction::getUserId()
                ));

            Session::flash('success', 'Data is stored successfully!');
            return redirect('/settings/view-session/' . Encryption::encodeId($insert->id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function editSession($id) {        
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $decoded_id = Encryption::decodeId($id);
        $sessions = HajjSessions::find($decoded_id);
        $bank_list = ['' => 'Select One'] + Bank::orderBy('name', 'ASC')->lists('name', 'id')->all();
        $branch_list_govt = ['' => 'Select One'] + BankBranch::where('bank_id', '=', $sessions->bank_id_govt)
                ->leftJoin('users','users.bank_branch_id','=','bank_branches.id')
                ->where('users.user_status','Active')
                ->orderBy('bank_branches.name', 'ASC')
                ->lists('bank_branches.name', 'bank_branches.id')
                ->all();
        $branch_list_pvt = ['' => 'Select One'] + BankBranch::where('bank_id', '=', $sessions->bank_id_pvt)
                ->leftJoin('users','users.bank_branch_id','=','bank_branches.id')
                ->where('users.user_status','Active')
                ->orderBy('bank_branches.name', 'ASC')
                ->lists('bank_branches.name', 'bank_branches.id')
                ->all();
        return view("settings::session.form-edit", compact('id', 'sessions', 'bank_list', 'branch_list_govt', 'branch_list_pvt'));
    }

    public function updateSession($id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');

        $decoded_id = Encryption::decodeId($id);
        $session = HajjSessions::where('id', $decoded_id)->pluck('caption');

        $this->validate($request, [
            'caption' => 'required||unique:hajj_sessions,caption,' . $session . ',caption',
            'state' => 'required',
            'bank_id_govt' => 'required',
//            'branch_id_govt' => 'required',
            'account_number_govt' => 'required',
            'bank_id_pvt' => 'required',
//            'branch_id_pvt' => 'required',
            'account_number_pvt' => 'required',
            'min_pkg_amt_private' => 'required|numeric',
            'prv_pkg_amt_2gvt' => 'required|numeric',
            'adjustable_amount_govt' => 'required|numeric',
            'adjustable_amount_pvt' => 'required|numeric',
            'pass_expire_date' => 'required'
        ]);

        $activeSeason = HajjSessions::where('id','!=', $decoded_id)->where('state', 'active')->count();
        if($activeSeason>0){
            Session::flash('error', 'More than one season can not be active at a time.');
            return redirect('/settings/edit-session/' . $id);
        }
        HajjSessions::where('id', $decoded_id)->update([
            'caption' => $request->get('caption'),
            'state' => $request->get('state'),
            'bank_id_govt' => $request->get('bank_id_govt'),
            'branch_id_govt' => $request->get('branch_id_govt'),
            'account_number_govt' => $request->get('account_number_govt'),
            'bank_id_pvt' => $request->get('bank_id_pvt'),
            'branch_id_pvt' => $request->get('branch_id_pvt'),
            'account_number_pvt' => $request->get('account_number_pvt'),
            'min_pkg_amt_private' => $request->get('min_pkg_amt_private'),
            'prv_pkg_amt_2gvt' => $request->get('prv_pkg_amt_2gvt'),
            'adjustable_amount_govt' => $request->get('adjustable_amount_govt'),
            'adjustable_amount_pvt' => $request->get('adjustable_amount_pvt'),
            'payement_allowed_govt' => $request->get('payement_allowed_govt'),
            'payement_allowed_pvt' => $request->get('payement_allowed_pvt'),
            'payment_approved_govt' => $request->get('payment_approved_govt'),
            'payment_approved_pvt' => $request->get('payment_approved_pvt'),
            'pass_expire_date' => CommonFunction::changeDateFormat($request->get('pass_expire_date'), true),
            'updated_by' => CommonFunction::getUserId()
        ]);

        Session::flash('success', 'Data is stored successfully!');
        return redirect('/settings/view-session/' . $id);
    }

    public function viewSession($id) {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $decoded_id = Encryption::decodeId($id);
        $hajj_sessions = HajjSessions::find($decoded_id);
        $agency_type_quota = PilgrimListing::where('pilgrim_listing.session_id', $decoded_id)
            ->groupBy('pilgrim_listing.is_govt')
            ->get(['is_govt', DB::raw('sum(pilgrim_listing.quota) as total_quota')]);
        $agency_count = AgencyListing::where('hajj_session_id', $decoded_id)->count();
        return view("settings::session.view-session", compact('hajj_sessions', 'id', 'decoded_id', 'agency_type_quota', 'agency_count'));
    }

    /* End of Session related functions */

    public function configuration() {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $getList = Configuration::where('is_locked', '=', 0)->get();
        return view("settings::config.list", compact('getList'));
    }

    public function editConfiguration($id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $config_id = Encryption::decodeId($id);
        $data = Configuration::where('id', $config_id)->first();
        return view("settings::config.edit", compact('data', 'id'));
    }

    public function moreConfig() {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        if (Auth::user()->user_email == 'shoeb@batworld.com' || Auth::user()->user_email == 'mitul@batworld.com' || Auth::user()->user_email == 'mithu@batworld.com') {
            $getList = Configuration::where('is_locked', '=', 1)->get();
            return view("settings::config.list", compact('getList'));
        } else {
            Session::flash('error', 'Not permitted!');
            return redirect()->back();
        }
    }

    public function updateConfig($id, Request $request) {

        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');


        $config_id = Encryption::decodeId($id);

        $this->validate($request, ['value' => 'required']);

        Configuration::where('id', $config_id)->update([
            'value' => $request->get('value'),
            'details' => $request->get('details'),
            'value2' => $request->get('value2'),
            'value3' => $request->get('value3'),
            'updated_by' => CommonFunction::getUserId()
        ]);


        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/settings/edit-config/' . $id);
    }

    public function preRegistrationSettings() {

        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');

        if (Auth::user()->user_email == 'shoeb@batworld.com' || Auth::user()->user_email == 'mitul@batworld.com') {
            $GOVT_DATA_ENTRY_MODE = Configuration::where('caption', 'GOVT_DATA_ENTRY_MODE')->first();
            $PRE_REG_GOVT_PERIOD = Configuration::where('caption', 'PRE_REG_GOVT_PERIOD')->first();
            $PRIVATE_DATA_ENTRY_MODE = Configuration::where('caption', 'PRIVATE_DATA_ENTRY_MODE')->first();
            $PRE_REG_PRIVATE_PERIOD = Configuration::where('caption', 'PRE_REG_PRIVATE_PERIOD')->first();
            $PER_PRIVATE_AGENCY_MAX_ENTRY = Configuration::where('caption', 'PER_PRIVATE_AGENCY_MAX_ENTRY')->first();
            $PER_USER_PER_DAY_MAX_ENTRY = Configuration::where('caption', 'PER_USER_PER_DAY_MAX_ENTRY')->first();
            $defaultSecurity = Security::where('id', 1)->first();

            return view("settings::config.pre-registration-settings", compact('GOVT_DATA_ENTRY_MODE', 'PRE_REG_GOVT_PERIOD', 'PRIVATE_DATA_ENTRY_MODE', 'PRE_REG_PRIVATE_PERIOD', 'PER_PRIVATE_AGENCY_MAX_ENTRY', 'PER_USER_PER_DAY_MAX_ENTRY', 'defaultSecurity'));
        } else {
            Session::flash('error', 'Not permitted!');
            return redirect()->back();
        }
    }

    public function savePreRegistrationSettings(Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        CommonFunction::createAuditLog('config.edit.major', $request);
        $this->validate($request, [
            'government_pilgrim_entry' => 'required',
            'government_pilgrim_quata' => 'required|numeric',
            'government_pilgrim_period_from' => 'required|date_format:Y-m-d H:i:s',
            'government_pilgrim_period_to' => 'required|date_format:Y-m-d H:i:s',
            'private_pilgrim_entry' => 'required',
            'private_pilgrim_quata' => 'required|numeric',
            'private_pilgrim_period_from' => 'required|date_format:Y-m-d H:i:s',
            'private_pilgrim_period_to' => 'required|date_format:Y-m-d H:i:s',
            'private_pilgrim_quata_per_agency' => 'required|numeric',
            'maximum_pilgrim_per_user_per_day' => 'required|numeric',
            'ip' => 'required',
            'week_off_days' => 'required',
            'work_hour_start' => 'required',
            'work_hour_end' => 'required',
            'security_status' => 'required'
        ]);

        Configuration::where('caption', 'GOVT_DATA_ENTRY_MODE')->update([
            'value' => $request->get('government_pilgrim_entry'),
            'updated_by' => CommonFunction::getUserId()
        ]);
        Configuration::where('caption', 'PRE_REG_GOVT_PERIOD')->update([
            'value' => $request->get('government_pilgrim_period_from'),
            'value2' => $request->get('government_pilgrim_period_to'),
            'value3' => $request->get('government_pilgrim_quata'),
            'updated_by' => CommonFunction::getUserId()
        ]);
        Configuration::where('caption', 'PRIVATE_DATA_ENTRY_MODE')->update([
            'value' => $request->get('private_pilgrim_entry'),
            'value2' => $request->get('private_bank_receive'),
            'value3' => $request->get('private_bank_approve'),
            'updated_by' => CommonFunction::getUserId()
        ]);
        Configuration::where('caption', 'PRE_REG_PRIVATE_PERIOD')->update([
            'value' => $request->get('private_pilgrim_period_from'),
            'value2' => $request->get('private_pilgrim_period_to'),
            'value3' => $request->get('private_pilgrim_quata'),
            'updated_by' => CommonFunction::getUserId()
        ]);
        Configuration::where('caption', 'PER_PRIVATE_AGENCY_MAX_ENTRY')->update([
            'value' => $request->get('private_pilgrim_quata_per_agency'),
            'updated_by' => CommonFunction::getUserId()
        ]);
        Configuration::where('caption', 'PER_USER_PER_DAY_MAX_ENTRY')->update([
            'value' => $request->get('maximum_pilgrim_per_user_per_day'),
            'updated_by' => CommonFunction::getUserId()
        ]);

        Security::where('id', 1)->update([
            'ips' => $request->get('ip'),
            'week_off_days' => $request->get('week_off_days'),
            'work_hour_start' => $request->get('work_hour_start'),
            'work_hour_end' => $request->get('work_hour_end'),
            'status' => $request->get('security_status'),
            'updated_by' => CommonFunction::getUserId()
        ]);

        if ($request->get('is_logout')) {
            $users = UsersModel::where('login_token', '!=', '')->where('id', '!=', Auth::user()->id)->get();
            foreach ($users as $user):
                LoginController::killUserSession($user->id);
            endforeach;
        }

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/settings/pre-registration-settings');
    }

    public function notification() {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $getList = Notification::where('is_locked', 0)
            ->orderBy('id', 'desc')
            ->take(100)
            ->get();
        return view("settings::notify.list", compact('getList'));
    }

    public function viewNotify($id) {
        $notify_id = Encryption::decodeId($id);
        $data = Notification::where('id', $notify_id)->first();
        return view("settings::notify.view", compact('data', 'id', '$notify_id'));
    }


    /* Start of Notice related functions */

    public function notice() {
        return view("settings::notice.list");
    }

    public function createNotice() {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        return view("settings::notice.create", compact(''));
    }

    public function getNoticeDetailsData() {
        $mode = ACL::getAccsessRight('settings', 'E');
        $notice = Notice::orderBy('notice.updated_at', 'desc')
            ->get(['notice.id', 'heading', 'details', 'importance', 'status', 'notice.updated_at as update_date']);

        return Datatables::of($notice)
            ->addColumn('action', function ($notice) use ($mode) {
                if ($mode) {
                    return '<a href="/settings/edit-notice/' . Encryption::encodeId($notice->id) .
                    '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a> ';
                } else {
                    return '';
                }
            })
            ->editColumn('update_date', function ($notice) {
                return CommonFunction::changeDateFormat(substr($notice->update_date, 0, 10));
            })
            ->editColumn('status', function ($notice) {
                return ucfirst($notice->status);
            })
            ->editColumn('importance', function ($notice) {
                return ucfirst($notice->importance);
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function storeNotice(Request $request) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $this->validate($request, [
            'heading' => 'required',
            'details' => 'required',
            'status' => 'required',
            'importance' => 'required',
        ]);
        try {
            $insert = Notice::create(
                array(
                    'heading' => $request->get('heading'),
                    'details' => $request->get('details'),
                    'status' => $request->get('status'),
                    'importance' => $request->get('importance'),
                    'created_by' => CommonFunction::getUserId()
                ));

            Session::flash('success', 'Data is stored successfully!');
            return redirect('/settings/edit-notice/' . Encryption::encodeId($insert->id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function editNotice($encrypted_id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $id = Encryption::decodeId($encrypted_id);
        $data = Notice::where('id', $id)->first();

        return view("settings::notice.edit", compact('data', 'encrypted_id'));
    }

    public function updateNotice($id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $faq_id = Encryption::decodeId($id);

        $this->validate($request, [
            'heading' => 'required',
            'details' => 'required',
            'status' => 'required',
            'importance' => 'required',
        ]);

        Notice::where('id', $faq_id)->update([
            'heading' => $request->get('heading'),
            'details' => $request->get('details'),
            'status' => $request->get('status'),
            'importance' => $request->get('importance'),
            'updated_by' => CommonFunction::getUserId()
        ]);

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/settings/edit-notice/' . $id);
    }

    /* End of Notice related functions */


    /* Start of Security related functions */

    public function security() {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $user_types = UserTypes::lists('type_name', 'id');
        return view("settings::security.list", compact('user_types'));
    }

    public function getSecurityData() {
        $mode = ACL::getAccsessRight('settings', 'V');
        $_data = Security::get(['id', 'profile_name', 'allowed_remote_ip', 'week_off_days', 'work_hour_start', 'work_hour_end', 'active_status']);

        return Datatables::of($_data)
            ->addColumn('action', function ($_data) use ($mode) {
                if ($_data->id != 1) {
                    if($mode){
                        return '<a href="/settings/edit-security/' . Encryption::encodeId($_data->id) .
                        '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> <b>Open<b/></a>';
                    }else return '';
                }
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function storeSecurity(Request $request) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        $this->validate($request, [
            'profile_name' => 'required',
            'allowed_remote_ip' => 'required',
            'week_off_days' => 'required',
        ]);

        Security::create(
            array(
                'profile_name' => $request->get('profile_name'),
                'user_type' => $request->get('user_type'),
                'user_email' => $request->get('user_email'),
                'allowed_remote_ip' => $request->get('allowed_remote_ip'),
                'week_off_days' => $request->get('week_off_days'),
                'work_hour_start' => $request->get('work_hour_start'),
                'work_hour_end' => $request->get('work_hour_end'),
                'active_status' => $request->get('active_status'),
                'created_by' => CommonFunction::getUserId()
            ));

        Session::flash('success', 'Data is stored successfully!');
        return redirect('/settings/security');
    }

    public function editSecurity($_id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $id = Encryption::decodeId($_id);
        $data = Security::where('id', $id)->first();
        $user_types = UserTypes::lists('type_name', 'id');
        return view("settings::security.edit", compact('data', '_id', 'user_types'));
    }

    public function updateSecurity($id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $_id = Encryption::decodeId($id);

        $this->validate($request, [
            'profile_name' => 'required',
            'allowed_remote_ip' => 'required',
            'week_off_days' => 'required',
        ]);

        Security::where('id', $_id)->update([
            'profile_name' => $request->get('profile_name'),
            'user_type' => $request->get('user_type'),
            'user_email' => $request->get('user_email'),
            'allowed_remote_ip' => $request->get('allowed_remote_ip'),
            'week_off_days' => $request->get('week_off_days'),
            'work_hour_start' => $request->get('work_hour_start'),
            'work_hour_end' => $request->get('work_hour_end'),
            'active_status' => $request->get('active_status'),
            'updated_by' => CommonFunction::getUserId()
        ]);

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/settings/security');
    }

    /* End of Security related functions */

    /* Start of Server Inforelated functions */

    public function serverInfo(Request $request) {
        $getList = [
            [
                'caption' => 'Server Status',
                'function' => 'command:apache-status,whoami'
            ],
            [
                'caption' => 'Database',
                'function' => 'command:mysql_stat,show global status,show processlist,show table status,show full processlist'
            ],
            [
                'caption' => 'Process Status',
                'function' => 'command:NID process Status,PDF Gen Status'
            ],
            [
                'caption' => 'env file',
                'function' => "DB Host : " . env('DB_HOST') .
                    '<br/>User : ' . env('DB_USERNAME') .
                    '<br/>Database : ' . env('DB_DATABASE') .
                    '<br/>' .
                    '<br/>Mail Driver : ' . env('MAIL_DRIVER') .
                    '<br/>Mail Host : ' . env('MAIL_HOST') .
                    '<br/>Mail Port : ' . env('MAIL_PORT') .
                    '<br/>' .
                    '<br/>Recaptcha Public Key : ' . env('RECAPTCHA_PUBLIC_KEY') .
                    '<br/>Recaptcha Private Key : ' . env('RECAPTCHA_PRIVATE_KEY')
            ],
            [
                'caption' => 'php Info',
                'function' => 'command:phpinfo'
            ]
        ];
        return view("settings::server-info.list", compact('getList'));
    }

    public function getCommandResult(Request $request) {
        $command = $request->get('command');
        $output = '';
        $dboutput = '';
        $result = null;
        echo 'Executing command ' . $command . ' at ' . date('h:i:s.u T', time()) . '<br />';
        if (Auth::user()->user_type == '1x101') {
            switch ($command) {
                case 'NID process Status':
                    $result = DB::select(DB::raw("select 'In last 60 Minutes' as Period, verification_flag status, count(id) as noOfNID from pilgrims_nid where submitted_at > date_add(now(), interval -60 minute) group by Period,verification_flag
union all
select 'Total' as Period, verification_flag status, count(id) as noOfNID from pilgrims_nid group by Period,verification_flag"));
                    $dboutput = count($result);
                    break;
                case 'PDF Gen Status':
                    $result = DB::select(DB::raw("select 'In last 60 Minutes' as Period, status, pdf_type, count(id) as noOfDoc from pdf_generator where created_at > date_add(now(), interval -60 minute) group by Period, status, pdf_type
union all
select 'Total' as Period, status, pdf_type, count(id) as noOfDoc from pdf_generator  group by Period, status, pdf_type"));
                    $dboutput = count($result);
                    break;
                case 'phpinfo':
                    phpinfo();
                    break;
                case 'apache-status':
                    $output = shell_exec('apachectl status');
                    break;
                case 'whoami':
                    $output = shell_exec('whoami');
                    $output .= '<br />' . $request->ip();
                    break;
                case 'show processlist':
                case 'show table status':
                case 'show full processlist':
                case 'show global status':
                    $result = DB::select(DB::raw($command));
                    $dboutput = count($result);
                    break;
                case 'top':
                    $output = shell_exec('top');
                    break;
                case 'dir':
                    $output = shell_exec('dir');
                    break;
                case 'mysql_stat':
                    $link = mysqli_connect(env('DB_HOST'), env('DB_USERNAME'), env('DB_PASSWORD'));
                    $status = explode('  ', mysqli_stat($link));
                    echo '<pre>';
                    print_r($status);
                    $dboutput = '-1';
                    echo '</pre>';
                    break;
                default:
                    $output = 'command : ' . $command . ' not found!';
                    break;
            }
        } else {
            $output = 'User ' . Auth::user()->user_full_name . ' has no access to execute this command!';
        }
        if ($output) {
            echo "<div><pre>$output</pre></div>";
        } elseif ($dboutput != '') {
            if ($dboutput > 0) {
                echo createHTMLTable($result);
            } elseif ($dboutput < 0) {
                //system table
            } else {
                echo "<pre><strong><em>$command</em></strong> has no result!</pre>";
            }
        } else {
            echo "<pre>command <strong><em>$command</em></strong> has no response text!</pre>";
        }
        echo '<br />Executed on ' . date('h:i:s.u T', time());
        return '';
    }

    public function sendNotificationToUserType(Request $request, $userType) {
        $userTypeDecoded = Encryption::decodeId($userType);
        try {
            if (Auth::user()->user_type == '1x101') {
                $users = User::where('user_type', $userTypeDecoded)->get(['id', 'user_type', 'user_email', 'user_phone']);
                if (isset($users) && count($users) > 0) {
                    foreach ($users as $user) {
                        $smsData['source'] = $request->get('message');
                        $smsData['destination'] = $user->user_phone;
                        $smsData['msg_type'] = 'SMS';
                        $smsData['ref_id'] = $user->id;
                        $smsData['is_sent'] = 0;
                        $smsData['priority'] = $request->get('priority');
                        Notification::create($smsData);
                    }
                }
                Session::flash("success", 'Sent notification.');
            } else {
                Session::flash("error", 'No access right');
            }
            return redirect('settings/edit-user-type/' . $userType);
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return redirect('settings/edit-user-type/' . $userType);
        }
    }

    /* End of Server Inforelated functions */


    /* Start of dashboard Object related functions */

    public function dashboardObj() {
        $getList = Dashboard::orderBy('db_obj_caption')
            ->get(['id', 'db_obj_title', 'db_obj_caption', 'db_obj_type', 'db_user_type']);
        return view("settings::dashboard_obj.list", compact('getList'));
    }

    public function createDashboardObj() {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');
        return view("settings::dashboard_obj.create", compact(''));
    }

    public function storeDashboardObj(Request $request) {
        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');

        $this->validate($request, [
            'db_obj_title' => 'required',
            'db_obj_caption' => 'required',
            'db_obj_type' => 'required',
            'db_obj_para1' => 'required',
            'db_user_type' => 'required',
        ]);

        $insert = Dashboard::create(
            array(
                'db_obj_title' => $request->get('db_obj_title'),
                'db_obj_caption' => $request->get('db_obj_caption'),
                'db_obj_type' => $request->get('db_obj_type'),
                'db_obj_para1' => $request->get('db_obj_para1'),
                'db_user_type' => $request->get('db_user_type'),
                'updated_by' => CommonFunction::getUserId()
            ));

        Session::flash('success', 'Data is stored successfully!');
        return redirect('/settings/edit-dash-obj/' . Encryption::encodeId($insert->id));
    }

    public function editDashboardObj($_id) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $id = Encryption::decodeId($_id);
        $data = Dashboard::where('id', $id)->first();
        $user_types = UserTypes::lists('type_name', 'id');
        return view("settings::dashboard_obj.edit", compact('data', '_id', 'user_types'));
    }

    public function updateDashboardObj($id, Request $request) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $_id = Encryption::decodeId($id);
        $this->validate($request, [
            'db_obj_title' => 'required',
            'db_obj_caption' => 'required',
            'db_obj_type' => 'required',
            'db_obj_para1' => 'required',
            'db_user_type' => 'required',
        ]);

        Dashboard::where('id', $_id)->update([
            'db_obj_title' => $request->get('db_obj_title'),
            'db_obj_caption' => $request->get('db_obj_caption'),
            'db_obj_type' => $request->get('db_obj_type'),
            'db_obj_para1' => $request->get('db_obj_para1'),
            'db_user_type' => $request->get('db_user_type'),
            'updated_by' => CommonFunction::getUserId()
        ]);

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/settings/edit-dash-obj/' . $id);
    }

    public function getBranchByBankId(Request $request) {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $bank_id = $request->get('bankId');

        $branches = BankBranch::where('bank_id', $bank_id)
            ->leftJoin('users','users.bank_branch_id','=','bank_branches.id')
            ->where('users.user_status','Active')
            ->orderBy('bank_branches.name', 'ASC')->lists('bank_branches.name', 'bank_branches.id');
        $data = ['responseCode' => 1, 'data' => $branches];
        return response()->json($data);
    }

    public function uploadAgencyInfo($session_id, Request $request) {

        if (!ACL::getAccsessRight('settings', 'A'))
            die('no access right!');

        $this->validate($request, [
            'import_agency_info' => 'required'
        ]);

        $data = $request->all();
        $file = $data['import_agency_info'];
        $file_mime = $file->getMimeType();
        $mimes = array('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/plain', 'text/csv', 'text/tsv');
        if (in_array($file_mime, $mimes)) {
            if (!empty($file)) {
                $filename = $file->getClientOriginalName();
                $fileOnlyName = pathinfo($filename, PATHINFO_FILENAME);
                $savedPath = 'agencyInfoUpload/'; // upload path
                $extension = $file->getClientOriginalExtension(); // getting image extension
                $onlyFileName = $fileOnlyName . '_' . rand(11111, 99999);
                $fileName = $onlyFileName . '.' . $extension; // rename of file name
                $path = public_path($savedPath);
                $file->move($path, $fileName);
                $filePath = $savedPath . $fileName;

                // redirect view agency wise information
                return redirect('/settings/agency/agency-wise-info-verification/' . Encryption::encode($filePath) . '/' . $session_id);


                return redirect('/settings/view-session/' . $session_id);
            } else {
                Session::flash('error', 'Sorry! Something went wrong.');
                return redirect('/settings/view-session/' . $session_id);
            }
        } else {
            Session::flash('error', 'csv or xls or xlsx file supported only!');
            return redirect('/settings/view-session/' . $session_id);
        }
    }

    public function agencyInfoVerification($getFilePath, $session_id, Excel $excel) {

        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');

        $filePath = Encryption::decode($getFilePath);
        $excelUrl = $filePath;
        // getting information form excel file
        if (!file_exists($filePath)) {
            Session::flash('error', 'Sorry! File is not exist.');
            return redirect('/settings/view-session/' . $session_id);
        }
        $excelData = $excel->selectSheetsByIndex(0)->load($filePath)->get();
        if (!empty($excelData) && $excelData->count() > 0) {
            $firstrow = $excelData->first()->toArray();
            $heading = array(
                'license_no',
                'no_of_pilgrim',
                'no_of_guide',
                'no_of_monazzem',
                'no_of_sticker',
                'no_of_nrb_passport',
                'no_of_exchange_pilgrim'
            );
            foreach ($firstrow as $key => $column_firstrow) {
                if (!in_array($key, $heading)) {
                    Session::flash('error', 'Your file is header is not correct, please upload a valid file');
                    return redirect('settings/view-session/' . $session_id);
                }
            }
        } else {
            Session::flash('error', 'Something went wrong!');
            return redirect('settings/view-session/' . $session_id);
        }

        return view('settings::demo_group.agency-info-verify', compact('excelUrl', 'excelData'));
    }

    public function agencyInfoUpdate($session_id, Request $request, Excel $excel) {
        if (!ACL::getAccsessRight('settings', 'E'))
            die('no access right!');
        $filePath = Encryption::decode($request->get('excelUrl'));
        $excelUrl = $filePath;

        // getting information form excel file
        if (!file_exists($filePath)) {
            Session::flash('error', 'Sorry! File is not exist.');
            return redirect('/settings/view-session/' . $session_id);
        }
        $excelData = $excel->selectSheetsByIndex(0)->load($filePath)->get();
        if (!empty($excelData)) {
            // verify columns or header of the XLS file
            $firstrow = $excelData->first()->toArray();
            $heading = array(
                'license_no',
                'no_of_pilgrim',
                'no_of_guide',
                'no_of_monazzem',
                'no_of_sticker',
                'no_of_nrb_passport',
                'no_of_exchange_pilgrim'
            );
            foreach ($firstrow as $key => $column_firstrow) {
                if (!in_array($key, $heading)) {
                    Session::flash('error', 'Your file is header is not correct, please upload a valid file');
                    return redirect('settings/view-session/' . $session_id);
                }
            }
            // if file headers are ok, then update corrosponding listing information
            $counter = 0;
            foreach ($excelData as $key => $row) {

                // get agency id by licence no
                $agency_info = Agency::where('license_no', $row->license_no)->first(['id']);
                if ($agency_info) {
                    $update = AgencyListing::where('hajj_session_id', Encryption::decodeId($session_id))
                        ->where('agency_id', $agency_info->id)
                        ->update([
                            'no_of_pilgrim' => $row->no_of_pilgrim,
                            'no_of_guide' => $row->no_of_guide,
                            'no_of_monazzem' => $row->no_of_monazzem,
                            'no_of_sticker' => $row->no_of_sticker,
                            'no_of_foreign_passport' => $row->no_of_nrb_passport,
                            'no_of_exchange_pilgrim' => $row->no_of_exchange_pilgrim,
                        ]);
                    if ($update) {
                        $counter++;
                    }
                }
            }
            Session::flash('success', "Total updated<b> $counter</b>  agency and not updated <b>" . (count($excelData) - $counter) . "</b> agency information.");
            return redirect('settings/view-session/' . $session_id);
        } else {
            Session::flash('error', 'Something went wrong!');
            return redirect('settings/view-session/' . $session_id);
        }
    }

    public function downloadAgencyInfo($session_id, Excel $excel) {
        if (!ACL::getAccsessRight('settings', 'V'))
            die('no access right!');
        $session_agency_data = AgencyListing::where('hajj_session_id', Encryption::decodeId($session_id))
            ->leftJoin('agency', 'agency.id', '=', 'agency_listing.agency_id')
            ->get([
                'agency.license_no',
                'agency_listing.no_of_pilgrim',
                'agency_listing.no_of_guide',
                'agency_listing.no_of_monazzem',
                'agency_listing.no_of_sticker',
                'agency_listing.no_of_foreign_passport',
                'agency_listing.no_of_exchange_pilgrim',
            ]);
        $cout = 1;
        $excelData = [
            [
                'license_no',
                'no_of_pilgrim',
                'no_of_guide',
                'no_of_monazzem',
                'no_of_sticker',
                'no_of_nrb_passport',
                'no_of_exchange_pilgrim',
            ]
        ];
        foreach ($session_agency_data as $agencyInfo) {
            $excelData[$cout][] = $agencyInfo->license_no;
            $excelData[$cout][] = $agencyInfo->no_of_pilgrim;
            $excelData[$cout][] = $agencyInfo->no_of_guide;
            $excelData[$cout][] = $agencyInfo->no_of_monazzem;
            $excelData[$cout][] = $agencyInfo->no_of_sticker;
            $excelData[$cout][] = $agencyInfo->no_of_foreign_passport;
            $excelData[$cout][] = $agencyInfo->no_of_exchange_pilgrim;
            $cout++;
        }

        $downloadable_file_name = 'agency_listing_info_' . date('Y_m_d');
        $excel->create($downloadable_file_name, function ($excel) use ($excelData) {
            $excel->sheet('Sheetname', function ($sheet) use ($excelData) {
                $sheet->fromArray($excelData);
            });
        })->download('xlsx');
    }

    /* End of dashboard Object related functions */

    /*     * ****************************** End of Users Controller Class ********************************** */
}
