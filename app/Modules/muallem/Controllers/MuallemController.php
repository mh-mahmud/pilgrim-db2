<?php

namespace App\Modules\Muallem\Controllers;

use App;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Muallem\Models\Muallem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class MuallemController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    /* Starting of Muallem related functions */

    public function listMuallem() {
        if (!ACL::getAccsessRight('muallem', 'V'))
            die('You have no access right! Please contact with system admin if you have any query.');
        return view("muallem::muallem-list");
    }

    public function getMuallemData() {
        $mode = ACL::getAccsessRight('muallem', 'V');

        $muallems = Muallem::orderBy('muallem.mua_no', 'asc')
                ->where('muallem.is_archived', 0)
                ->get(['muallem.id', 'mua_name', 'mua_no', 'mua_phone', 'is_active', 'muallem.updated_at as mua_last_update']);

        return Datatables::of($muallems)
                        ->addColumn('action', function ($muallems) use ($mode) {
                            if ($mode) {
                                return '<a href="' . url('registration/muallem/edit-muallem/' . Encryption::encodeId($muallems->id)) .
                                        '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                            } else {
                                return '';
                            }
                        })
                        ->editColumn('mua_last_update', function ($muallems) {
                            return CommonFunction::changeDateFormat(substr($muallems->mua_last_update, 0, 10))
                                    . ' at ' . substr($muallems->mua_last_update, 11, 8);
                        })
                        ->editColumn('is_active', function ($muallems) {
                            if ($muallems->is_active == '1') {
                                $status = 'Active';
                                $class = 'text-success';
                            } else {
                                $status = 'Inactive';
                                $class = 'text-warning';
                            }
                            return '<b class=" ' . $class . ' ">' . $status . '</b>';
                        })
                        ->removeColumn('id')
                        ->make(true);
    }

    public function createMuallem() {
        if (!ACL::getAccsessRight('muallem', 'A'))
            die('You have no access right! Please contact with system admin if you have any query.');
        return view("muallem::form-create", compact(''));
    }

    public function storeMuallem(Request $request) {
        if (!ACL::getAccsessRight('muallem', 'A'))
            die('You have no access right! Please contact with system admin if you have any query.');

        $this->validate($request, [
            'mua_name' => 'required',
            'mua_no' => 'required',
            'mua_phone' => 'required',
        ]);
        try {

            $muallem = Muallem::create(
                            array(
                                'mua_name' => $request->get('mua_name'),
                                'mua_no' => $request->get('mua_no'),
                                'mua_phone' => $request->get('mua_phone'),
                                'created_by' => CommonFunction::getUserId()
            ));

            if ($muallem) {
                Session::flash('success', 'Data is stored successfully!');
                return redirect('/registration/muallem/edit-muallem/' . Encryption::encodeId($muallem->id));
            } else {
                Session::flash('error', "Sorry! Update operation failed!");
                return redirect('/registration/muallem/create-muallem/');
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return redirect('registration/create-muallem');
        }
    }

    public function editMuallem($id) {
        if (!ACL::getAccsessRight('muallem', 'E'))
            die('You have no access right! Please contact with system admin if you have any query.');

        $decoded_id = Encryption::decodeId($id);
        $data = Muallem::where('id', $decoded_id)->first();

        return view("muallem::form-edit", compact('id', 'data'));
    }

    public function updateMuallem($id, Request $request) {
        if (!ACL::getAccsessRight('muallem', 'E'))
            die('You have no access right! Please contact with system admin if you have any query.');

        $this->validate($request, [
            'mua_name' => 'required',
            'mua_no' => 'required',
            'mua_phone' => 'required',
        ]);

        $decoded_id = Encryption::decodeId($id);

        $update = Muallem::where('id', $decoded_id)->update([
            'mua_name' => $request->get('mua_name'),
            'mua_no' => $request->get('mua_no'),
            'mua_phone' => $request->get('mua_phone'),
            'is_active' => $request->get('is_active'),
            'updated_by' => CommonFunction::getUserId()
        ]);
        if ($update) {
            Session::flash('success', 'Data is changed successfully!');
        } else {
            Session::flash('error', "Sorry! Update operation failed!");
        }
        return redirect('/registration/muallem/edit-muallem/' . $id);
    }

    public function viewMuallem($id) {
        if (!ACL::getAccsessRight('muallem', 'V'))
            die('You have no access right! Please contact with system admin if you have any query.');

        $decoded_id = Encryption::decodeId($id);

        $data = Muallem::where('id', $decoded_id)->first();

        return view("muallem::form-view", compact('id', 'data'));
    }

    /* Ending of Muallem related functions */

    /*     * *******************End of Controller******************** */
}
