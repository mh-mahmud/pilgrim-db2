<?php

namespace App\Modules\Agency\Controllers;

use App;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Agency\Models\AgencyFiles;
use App\Modules\Agency\Models\FileTypes;
use App\Modules\Settings\Models\Agency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class AgencyController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    /* Start of Agency related functions */

    public function agencyList() {
        $getList = Agency::all();
        return view("agency::agency.list", compact('getList'));
    }

    public function getAgencyDetailsData() {
        $agency = Agency::get(['id', 'name', 'license_no', 'phone', 'email']);
        $mode = ACL::getAccsessRight('agency-mgt', 'E');
        return Datatables::of($agency)
                        ->addColumn('action', function ($agency) use ($mode) {
                            if ($mode) {
                                return '<a href="/agency/edit-agency/' . Encryption::encodeId($agency->id) .
                                        '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> <b>Open<b/></a>';
                            } else {
                                return '';
                            }
                        })
                        ->removeColumn('id')
                        ->make(true);
    }

    public function createAgency() {
        return view("agency::agency.create");
    }

    public function storeAgency(Request $request) {
        if (!ACL::getAccsessRight('agency-mgt', 'A'))
            die('no access right!');
        $this->validate($request, [
            'name' => 'required',
            'license_no' => 'required',
            'email' => 'required|email',
            'phone' => 'required|Max:50|regex:/[0-9+,-]$/',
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
            return redirect('/agency/edit-agency/' . Encryption::encodeId($insert->id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Somthing Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function editAgency($id) {
        $agency_id = Encryption::decodeId($id);
        $data = Agency::where('agency.id', $agency_id)
                ->first();

        $docs = AgencyFiles::leftJoin('agency_file_types', 'agency_files.file_type', '=', 'agency_file_types.id')
                ->where('agency_id', $agency_id)
                ->get(['agency_files.id', 'caption', 'details', 'tag', 'agency_file_types.name as file_type_name']);
        $file_types = ['' => 'Select One'] + FileTypes::lists('name', 'id')->all();
        return view("agency::agency.edit", compact('data', 'id', 'docs', 'file_types'));
    }

    public function updateAgency($id, Request $request) {
        if (!ACL::getAccsessRight('agency-mgt', 'E'))
            die('no access right!');
        $agency_id = Encryption::decodeId($id);

        $iataIssueDate = !empty($request->get('iata_issue_date')) ? CommonFunction::changeDateFormat($request->get('iata_issue_date'), true) : '';
        $iataExpireDate = !empty($request->get('iata_expired_date')) ? CommonFunction::changeDateFormat($request->get('iata_expired_date'), true) : '';

        $this->validate($request, [
            'name' => 'required',
            'license_no' => 'required',
            'email' => 'required|email',
            'phone' => 'required|Max:50|regex:/[0-9+,-]$/',
            'is_active' => 'required',
            'license_issue_date' => 'required|date',
            'license_expire_date' => 'required|date',
            'iata_no' => '',
            'iata_issue_date' => '',
            'iata_expired_date' => '',
            'agency_road' => 'required',
            'post_box' => '',
            'post_code' => '',
            'agency_fax' => '',
            'agency_website' => '',
        ]);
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
            'is_active' => $request->get('is_active'),
            'agency_road' => $request->get('agency_road'),
            'post_box' => $request->get('post_box'),
            'post_code' => $request->get('post_code'),
            'agency_fax' => $request->get('agency_fax'),
            'agency_website' => $request->get('agency_website'),
            'updated_by' => CommonFunction::getUserId()
        ]);

        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/agency/edit-agency/' . $id);
    }

    public function storeDoc(Request $request, $agency_id) {
        if (!ACL::getAccsessRight('agency-mgt', 'A'))
            die('no access right!');
        $this->validate($request, [
            'caption' => 'required',
            'file_type' => 'required',
            'tag' => 'required',
            'document' => 'required'
        ]);
        $agency_doc = $request->file('document');
        $mime_type = $agency_doc->getClientOriginalExtension();
        if ($mime_type == 'pdf' || $mime_type == 'png' || $mime_type == 'jpg') {
            $doc_blob = file_get_contents($request->file('document'));
        }
        try {
            AgencyFiles::create(
                    array(
                        'agency_id' => Encryption::decodeId($agency_id),
                        'caption' => $request->get('caption'),
                        'file_type' => $request->get('file_type'),
                        'tag' => $request->get('tag'),
                        'details' => $doc_blob,
                        'created_by' => CommonFunction::getUserId()
            ));

            Session::flash('success', 'Doc  is stored successfully!');
            return redirect('/agency/edit-agency/' . ($agency_id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Somthing Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function viewDoc($file_id) {
        $decoded_id = Encryption::decodeId($file_id);
        $doc_info = AgencyFiles::where('id', $decoded_id)->first(['caption', 'details']);

        if ($doc_info) {
            return response($doc_info->details)
                            ->header('Cache-Control', 'no-cache private')
                            ->header('Content-Description', 'File Transfer')
                            ->header('Content-Type', 'application/pdf')
                            ->header('Content-length', strlen($doc_info->details))
                            ->header('Content-Disposition', 'attachment; filename=' . str_replace(' ', '-', $doc_info->caption) . '.pdf')
                            ->header('Content-Transfer-Encoding', 'binary');
        }
    }

    /* End of Agency related functions */

    /*     * *******************End of Controller******************** */
}
