<?php

namespace App\Modules\CentralBank\Controllers;

use App;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Settings\Models\Bank;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class CentralBankController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    /* Start of Central Collection Bank related functions */

    public function index() {
        return view("CentralBank::bank-list");
    }

    public function getAllBanksData() {
        $mode = ACL::getAccsessRight('central-bank', 'V');
        $banks = Bank::orderBy('bank.name', 'asc')
                ->get(['bank.id', 'name', 'code', 'phone', 'email', 'is_active']);

        return Datatables::of($banks)
                        ->addColumn('action', function ($banks) use ($mode) {
                            if ($banks->is_active == 1) {
                                $change_status_to = 'Deactivate';
                                $btn_class = 'btn-danger';
                            } else {
                                $change_status_to = 'Activate';
                                $btn_class = 'btn-success';
                            }
                            if ($mode) {
                                return '<a href="' . url('central-bank/change-status/' . Encryption::encodeId($banks->id)) .
                                '" class="btn btn-xs ' . $btn_class . '">' . $change_status_to . '</a>';
                            }else{
                                return '';
                            }
                        })
                        ->editColumn('is_active', function($banks) {
                            $status = ($banks->is_active == 1) ? 'Active' : 'Inactive';
                            $class = ($banks->is_active == 1) ? 'text-success' : 'text-danger';
                            return "<span class='$class'><b>" . $status . "</b></span>";
                        })
                        ->removeColumn('id')
                        ->make(true);
    }

    public function changeBankStatus($bank_id) {
        $decoded_id = Encryption::decodeId($bank_id);
        if (!ACL::getAccsessRight('central-bank', 'E'))
            die('no access right!');
        try {
            $bank_status = Bank::where('id', $decoded_id)->pluck('is_active');

            if ($bank_status == 1) {
                $is_active = 0;
                $flash = 'error';
                $msg = 'deactivated';
            } else {
                $is_active = 1;
                $flash = 'success';
                $msg = 'activated';
            }
            
            Bank::where('id', $decoded_id)->update([
                'is_active' => $is_active,
                'updated_by' => CommonFunction::getUserId(),
            ]);
            
            \Session::flash($flash, "The bank has been $msg successfully!");
            return redirect('central-bank/list-of-banks');
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.' . $e->getMessage());
            return Redirect::back()->withInput();
        }
    }

    /* End of Central Collection Bank related functions */

    /*     * *******************End of Controller******************** */
}
