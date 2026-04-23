<?php

namespace App\Modules\AppSettings\Controllers;

use App;
use App\Http\Controllers\Controller;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\AppSetings\Models\AppNotice;
use App\Modules\Settings\Models\Agency;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class AppSettingsController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    /* Start of AppSettings related functions */

    public function listAppNotice() {
        return view("AppSettings::appNotice.app-information-list");
    }

    public function getAppNoticeData() {
        $notice = AppNotice::orderBy('hms_information_format.IF_TITEL_EN', 'ASC')
                ->get(['IF_ID', 'IF_INFO_FOR', 'IF_TITEL_EN', 'IF_DETAILS_EN']);

        return Datatables::of($notice)
                        ->editColumn('IF_DETAILS_EN',function($notice){
                            return implode(' ',array_slice(explode(' ',$notice->IF_DETAILS_EN),0,20)).'...';
                        })
                        ->addColumn('action', function ($notice) {
                            return '<a href="' . url('app-information/edit-app-information/' . Encryption::encodeId($notice->IF_ID)) .
                                    '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                        })
                        ->removeColumn('IF_ID')
                        ->make(true);
    }

    public function createAppNotice() {
        $info_categories = \DB::table('hms_information_type')->lists('IF_INFO_FOR','IF_INFO_FOR');
        return view("AppSettings::appNotice.form-create",compact('info_categories'));
    }

    public function storeAppNotice(Request $request) {
        $this->validate($request, [
            'info_category' => 'required'
        ]);
        try {
            $appNotice = AppNotice::create(
                            array(
                                'IF_INFO_FOR'    => $request->get('info_category'),
                                'IF_TITEL_EN'    => $request->get('title_en'),
                                'IF_TITEL_BN'    => $request->get('title_bn'),
                                'IF_DETAILS_EN'     => $request->get('details_en'),
                                'IF_DETAILS_BN'     => $request->get('details_bn'),
                                'IF_UPDATE_BY' => CommonFunction::getUserId()
            ));
            Session::flash('success', 'Data is stored successfully!');
            return redirect('app-information/edit-app-information/' . Encryption::encodeId($appNotice->id));
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return redirect('app-information/create-app-information');
        }
    }

    public function editAppNotice($id) {
        $info_categories = \DB::table('hms_information_type')->lists('IF_INFO_FOR','IF_INFO_FOR');
        $decoded_id = Encryption::decodeId($id);
        $data = AppNotice::where('IF_ID', $decoded_id)->first();
        return view("AppSettings::appNotice.form-edit", compact('id', 'data', 'info_categories'));
    }

    public function updateAppNotice($id, Request $request) {
        $this->validate($request, [
            'info_category' => 'required'
        ]);

        $decoded_id = Encryption::decodeId($id);
        $update = AppNotice::where('IF_ID', $decoded_id)->update([
            'IF_INFO_FOR'    => $request->get('info_category'),
            'IF_TITEL_EN'    => $request->get('title_en'),
            'IF_TITEL_BN'    => $request->get('title_bn'),
            'IF_DETAILS_EN'     => $request->get('details_en'),
            'IF_DETAILS_BN'     => $request->get('details_bn'),
            'IF_UPDATE_BY' => CommonFunction::getUserId()
        ]);
        if ($update) {
            Session::flash('success', 'Data is stored successfully!');
        } else {
            Session::flash('error', "Sorry! Update operation failed!");
        }
        return redirect('app-information/edit-app-information/' . $id);
    }

    public function viewAppNotice($id) {
        $decoded_id = Encryption::decodeId($id);

        $data = AppNotice::where('IF_ID', $decoded_id)->first();
        $agency_info = Agency::where('id', Auth::user()->user_sub_type)->first();
        return view("AppSettings::appNotice.form-view", compact('id', 'data', 'agency_info'));
    }
    /* End of AppSettings related functions */

    /*     * *******************End of Controller******************** */
}
