<?php

namespace App\Modules\Monazzem\Controllers;

use App;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Monazzem\Models\Monazzem;
use App\Modules\Settings\Models\Agency;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class MonazzemController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    /* Start of Monazzem related functions */

    public function listMonazzem() {
        $monazzems = Monazzem::where('agency_id', '=', Auth::user()->user_sub_type)->first(['id']);
        if (count($monazzems) > 0) {
            if (!ACL::getAccsessRight('monazzem', 'E'))
                die('no access right!');
            return Redirect::to('registration/monazzem/edit-monazzem/' . Encryption::encodeId($monazzems->id));
        }
        else {
            if (!ACL::getAccsessRight('monazzem', 'A'))
                die('no access right!');
            return Redirect::to('registration/monazzem/create-monazzem');
        }
    }

    public function getMonazzemData() {
        $mode = ACL::getAccsessRight('monazzem', 'V');
        $monazzems = Monazzem::leftJoin('agency', 'monazzem.agency_id', '=', 'agency.id')
                ->orderBy('monazzem.monazzem_name', 'asc')
                ->where('agency_id', Auth::user()->user_sub_type)
                ->get(['monazzem.id', 'monazzem_name', 'monazzem_father', 'monazzem_passport', 'monazzem_dob', 'monazzem_mobile_bd']);

        return Datatables::of($monazzems)
                        ->addColumn('action', function ($monazzems) use ($mode) {
                            if ($mode) {
                                return '<a href="' . url('registration/monazzem/edit-monazzem/' . Encryption::encodeId($monazzems->id)) .
                                        '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                            } else {
                                return '';
                            }
                        })
                        ->removeColumn('id')
                        ->make(true);
    }

    public function createMonazzem() {
        $monazzems = Monazzem::where('agency_id', '=', Auth::user()->user_sub_type)->first(['id']);
        if (count($monazzems) > 0) {
            if (!ACL::getAccsessRight('monazzem', 'E'))
                die('no access right!');
            return Redirect::to('registration/monazzem/edit-monazzem/' . Encryption::encodeId($monazzems->id));
        }
        else {
            if (!ACL::getAccsessRight('monazzem', 'A'))
                die('no access right!');
            $agency_info = Agency::where('id', Auth::user()->user_sub_type)->first();
            return view("monazzem::monazzem.form-create", compact('agency_info'));
        }
    }

    public function storeMonazzem(Request $request) {
        if (!ACL::getAccsessRight('monazzem', 'A'))
            die('no access right!');
        $this->validate($request, [
//            'sessions_id' => 'required',
            'name_in_arabia' => '',
            'monazzem_no' => 'required',
            'license_issue_date' => 'required|date',
            'license_expire_date' => 'required|date',
            'iata_no' => '',
            'iata_issue_date' => 'date',
            'iata_expired_date' => 'date',
            'agency_road' => 'required',
            'post_box' => '',
            'post_code' => '',
            'phone' => 'required',
            'agency_email' => 'required|email',
            'agency_fax' => '',
            'agency_website' => '',
            'monazzem_name' => 'required',
            'monazzem_father' => 'required',
            'monazzem_grandpa' => '',
            'monazzem_ancestry' => '',
            'monazzem_passport' => 'required',
            'monazzem_nationality' => 'required',
            'monazzem_nid' => 'required|digits_between:10,17|unique',
            'monazzem_dob' => 'required|date',
            'mona_building' => 'required',
            'mona_road' => 'required',
            'mona_post_box' => '',
            'mona_post_code' => '',
            'mona_phone' => 'required',
            'mona_fax' => '',
            'monazzem_mobile_bd' => 'required|regex:/^(?:\+?88)?01[15-9]\d{8}$/',
            'monazzem_mobile_sa' => 'required',
        ]);

        try {
            $agency_id = Auth::user()->user_sub_type;

            $iataIssueDate = !empty($request->get('iata_issue_date')) ? CommonFunction::changeDateFormat($request->get('iata_issue_date'), true) : '';
            $iataExpireDate = !empty($request->get('iata_expired_date')) ? CommonFunction::changeDateFormat($request->get('iata_expired_date'), true) : '';

            Agency::where('id', $agency_id)->update([
                'name_in_arabia' => $request->get('name_in_arabia'),
                'monazzem_no' => $request->get('monazzem_no'),
                'license_issue_date' => CommonFunction::changeDateFormat($request->get('license_issue_date'), true),
                'license_expire_date' => CommonFunction::changeDateFormat($request->get('license_expire_date'), true),
                'iata_no' => $request->get('iata_no'),
                'iata_issue_date' => $iataIssueDate,
                'iata_expired_date' => $iataExpireDate,
                'agency_road' => $request->get('agency_road'),
                'post_box' => $request->get('post_box'),
                'post_code' => $request->get('post_code'),
                'phone' => $request->get('phone'),
                'email' => $request->get('agency_email'),
                'agency_fax' => $request->get('agency_fax'),
                'agency_website' => $request->get('agency_website'),
                'updated_by' => CommonFunction::getUserId()
            ]);

            $monazzem = Monazzem::create(
                            array(
                                'agency_id' => $agency_id,
                                'monazzem_name' => $request->get('monazzem_name'),
                                'monazzem_father' => $request->get('monazzem_father'),
                                'monazzem_grandpa' => $request->get('monazzem_grandpa'),
                                'monazzem_ancestry' => $request->get('monazzem_ancestry'),
                                'monazzem_passport' => $request->get('monazzem_passport'),
                                'monazzem_nationality' => $request->get('monazzem_nationality'),
                                'monazzem_nid' => $request->get('monazzem_nid'),
                                'monazzem_dob' => CommonFunction::changeDateFormat($request->get('monazzem_dob'), true),
                                'mona_building' => $request->get('mona_building'),
                                'mona_road' => $request->get('mona_road'),
                                'mona_post_box' => $request->get('mona_post_box'),
                                'mona_post_code' => $request->get('mona_post_code'),
                                'mona_phone' => $request->get('mona_phone'),
                                'mona_fax' => $request->get('mona_fax'),
                                'monazzem_mobile_bd' => $request->get('monazzem_mobile_bd'),
                                'monazzem_mobile_sa' => $request->get('monazzem_mobile_sa'),
                                'created_by' => CommonFunction::getUserId()
            ));

            Session::flash('success', 'Data is stored successfully!');
            return redirect('registration/monazzem/edit-monazzem/' . Encryption::encodeId($monazzem->id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return redirect('registration/monazzem/create-monazzem');
        }
    }

    public function editMonazzem($id) {
        $decoded_id = Encryption::decodeId($id);
        if (!ACL::getAccsessRight('monazzem', 'E'))
            die('no access right!');

        $data = Monazzem::where('id', $decoded_id)->first();
        $agency_info = Agency::where('id', Auth::user()->user_sub_type)->first();
        return view("monazzem::monazzem.form-edit", compact('id', 'data', 'agency_info'));
    }

    public function updateMonazzem($id, Request $request) {
        if (!ACL::getAccsessRight('monazzem', 'E'))
            die('no access right!');
        $this->validate($request, [
//            'sessions_id' => 'required',
            'name_in_arabia' => '',
            'monazzem_no' => 'required',
            'license_issue_date' => 'required|date',
            'license_expire_date' => 'required|date',
            'iata_no' => '',
            'iata_issue_date' => 'date',
            'iata_expired_date' => 'date',
            'agency_road' => 'required',
            'post_box' => '',
            'post_code' => '',
            'phone' => 'required',
            'agency_email' => 'required|email',
            'agency_fax' => '',
            'agency_website' => '',
            'monazzem_name' => 'required',
            'monazzem_father' => 'required',
            'monazzem_grandpa' => '',
            'monazzem_ancestry' => '',
            'monazzem_passport' => 'required',
            'monazzem_nationality' => 'required',
            'monazzem_nid' => 'required|digits_between:10,17|numeric',
            'monazzem_dob' => 'required|date',
            'mona_building' => 'required',
            'mona_road' => 'required',
            'mona_post_box' => '',
            'mona_post_code' => '',
            'mona_phone' => 'required',
            'mona_fax' => '',
            'monazzem_mobile_bd' => 'required|regex:/^(?:\+?88)?01[15-9]\d{8}$/',
            'monazzem_mobile_sa' => 'required',
        ]);

        $decoded_id = Encryption::decodeId($id);

        $agency_id = Auth::user()->user_sub_type;

        $iataIssueDate = !empty($request->get('iata_issue_date')) ? CommonFunction::changeDateFormat($request->get('iata_issue_date'), true) : '';
        $iataExpireDate = !empty($request->get('iata_expired_date')) ? CommonFunction::changeDateFormat($request->get('iata_expired_date'), true) : '';

        Agency::where('id', $agency_id)->update([
            'name_in_arabia' => $request->get('name_in_arabia'),
            'monazzem_no' => $request->get('monazzem_no'),
            'license_issue_date' => CommonFunction::changeDateFormat($request->get('license_issue_date'), true),
            'license_expire_date' => CommonFunction::changeDateFormat($request->get('license_expire_date'), true),
            'iata_no' => $request->get('iata_no'),
            'iata_issue_date' => $iataIssueDate,
            'iata_expired_date' => $iataExpireDate,
            'agency_road' => $request->get('agency_road'),
            'post_box' => $request->get('post_box'),
            'post_code' => $request->get('post_code'),
            'phone' => $request->get('phone'),
            'email' => $request->get('agency_email'),
            'agency_fax' => $request->get('agency_fax'),
            'agency_website' => $request->get('agency_website'),
            'updated_by' => CommonFunction::getUserId()
        ]);

        $update = Monazzem::where('id', $decoded_id)->update([
            'agency_id' => $agency_id,
            'monazzem_name' => $request->get('monazzem_name'),
            'monazzem_father' => $request->get('monazzem_father'),
            'monazzem_grandpa' => $request->get('monazzem_grandpa'),
            'monazzem_ancestry' => $request->get('monazzem_ancestry'),
            'monazzem_passport' => $request->get('monazzem_passport'),
            'monazzem_nationality' => $request->get('monazzem_nationality'),
            'monazzem_nid' => $request->get('monazzem_nid'),
            'monazzem_dob' => CommonFunction::changeDateFormat($request->get('monazzem_dob'), true),
            'mona_building' => $request->get('mona_building'),
            'mona_road' => $request->get('mona_road'),
            'mona_post_box' => $request->get('mona_post_box'),
            'mona_post_code' => $request->get('mona_post_code'),
            'mona_phone' => $request->get('mona_phone'),
            'mona_fax' => $request->get('mona_fax'),
            'monazzem_mobile_bd' => $request->get('monazzem_mobile_bd'),
            'monazzem_mobile_sa' => $request->get('monazzem_mobile_sa'),
            'updated_by' => CommonFunction::getUserId()
        ]);
        if ($update) {
            Session::flash('success', 'Data is stored successfully!');
        } else {
            Session::flash('error', "Sorry! Update operation failed!");
        }
        return redirect('registration/monazzem/edit-monazzem/' . $id);
    }

    public function viewMonazzem($id) {
        if (!ACL::getAccsessRight('monazzem', 'V'))
            die('no access right!');
        $decoded_id = Encryption::decodeId($id);

        $data = Monazzem::where('id', $decoded_id)->first();
        $agency_info = Agency::where('id', $data->agency_id)->first();

        return view("monazzem::monazzem.form-view", compact('id', 'data', 'agency_info'));
    }

    public function checkPassportNo(Request $request) {
        $monazzem_id = '';
        if (!empty($request->get('enc_monazzem_id'))) {
            $monazzem_id = Encryption::decodeId($request->get('enc_monazzem_id'));
        }
        $passport_no = $request->get('passport_no');
        if ($monazzem_id) {
            $if_existed_pass = Monazzem::where('monazzem_passport', $passport_no)
                    ->where('id', '!=', $monazzem_id)
                    ->count();
        } else {
            $if_existed_pass = Monazzem::where('monazzem_passport', $passport_no)->count();
        }
        return $if_existed_pass;
    }

    /* End of Monazzem related functions */

    /*     * *******************End of Controller******************** */
}
