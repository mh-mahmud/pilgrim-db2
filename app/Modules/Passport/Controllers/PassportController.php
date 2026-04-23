<?php

namespace App\Modules\Passport\Controllers;

use App;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Passport\Models\PassportChangeReasons;
use App\Modules\Passport\Models\PassportInterchangeDetails;
use App\Modules\Passport\Models\PassportInterchangeMaster;
use App\Modules\Pilgrim\Models\Pilgrim;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class PassportController extends Controller
{

    public function __construct()
    {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    /* Start of Passport related functions */

    public function passportReceiveList()
    {
        if (!ACL::getAccsessRight('passport-management', 'V'))
            die('no access right!');
        return view("Passport::receive-passport-list");
    }

    public function getRowDetailsData(PassportInterchangeMaster $passportMaster, Request $request)
    {
        $type = $request->get('type');
        $getRow = $passportMaster->getPassportMasterData($type);
        return Datatables::of($getRow)
            ->addColumn('action', function ($getRow) use ($type) {
                if ($type == 1) {
                    return '<a href="' . url('passport-management/receive-details/' . Encryption::encodeId($getRow->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                } else if ($type == 2) {
                    return '<a href="' . url('passport-management/return-details/' . Encryption::encodeId($getRow->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                }
            }
            )
            ->editColumn('passports', function ($getRow) {
                if (strlen($getRow->passports) > 20) {
                    $title = substr($getRow->passports, 0, 20) . '...';
                    $text = $getRow->passports;

                    $str = '<span class="text-info">
                            <a class="notice_heading" href="javascript:void(0);" onclick="togglePassportList(' . $getRow->id . '); return false;">
                                <b>' . $title . '</b>
                            </a>
                        </span>
                        <br/>
                        <span style="display:none;" class="details span_id_' . $getRow->id . '" >
                            ' . $text . '
                        </span>';
                } else {
                    $text = $getRow->passports;

                    $str = '<span style="" class="details">
                            ' . $text . '
                            </span>';
                }
                return $str;
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function receivePassportDetails($id)
    {
        if (!ACL::getAccsessRight('passport-management', 'V'))
            die('no access right!');

        $decodedId = Encryption::decodeId($id);
        $receivePassportDetails = PassportInterchangeMaster::leftjoin('passport_interchange_reason', 'passport_interchange_reason.id', '=', 'passport_interchange_master.receive_reason_id')
            ->select('passport_interchange_master.*', 'passport_interchange_reason.reason_bn')
            ->findOrFail($decodedId);

        $pilgrims = PassportInterchangeDetails::where('master_id', $decodedId)
            ->leftJoin('pilgrims', 'pilgrims.id', '=', 'passport_interchange_details.pilgrim_id')
            ->get(['pilgrims.id as pilgrim_id', 'full_name_english', 'tracking_no', 'national_id', 'birth_certificate', 'identity', 'mobile', 'passport_interchange_details.*']);

        return view("Passport::receive-passport-details", compact('receivePassportDetails', 'pilgrims'));
    }

    public function receivePassportForm()
    {
        if (!ACL::getAccsessRight('passport-management', 'RC'))
            die('no access right!');

        $reasons = ['' => 'Select One'] + PassportChangeReasons::where('type', 1)->lists('reason_bn', 'id')->all();
        return view("Passport::receive-passport-form", compact('reasons'));
    }

    public function passportReceiveAutoSuggest()
    {
        $term = str_replace(' ', '', Input::get('q'));
        $search_datas = Pilgrim::leftJoin('pilgrim_listing', 'pilgrim_listing.id', '=', 'pilgrims.pilgrim_listing_id')
            ->leftJoin('hajj_sessions', 'hajj_sessions.id', '=', 'pilgrim_listing.session_id')
            ->where('hajj_sessions.id', '=', Session::get('active_session'))
            ->where('pilgrims.reg_payment_status', '=', 12)
            ->where('pilgrims.is_archived', 0)
            ->where('pilgrims.serial_no', '>', 0)
            ->where('pilgrims.is_registrable', '=', \DB::raw('1'))
            ->where('pilgrims.passport_last_status', '=', 2)// 2 means passport are available in pilgrim
            ->where('pilgrims.passport_no', 'LIKE', '%' . $term . '%')
            ->get(['pilgrims.*']);

        foreach ($search_datas as $key => $value):
            $key = $value->passport_no;
            $passportNo = $value->passport_no;
            $viewData = $value->full_name_english . " (" . $passportNo . ")";
            $valueAndView = $key . '|' . $viewData;
            echo "$valueAndView\n";
        endforeach;
    }


    public function passportAddToChartReceive(Request $request)
    {
        if (!ACL::getAccsessRight('passport-management', 'RC'))
            die('no access right!');
        $pilgrimInfo = Pilgrim::leftJoin('pilgrim_listing', 'pilgrim_listing.id', '=', 'pilgrims.pilgrim_listing_id')
            ->leftJoin('hajj_sessions', 'hajj_sessions.id', '=', 'pilgrim_listing.session_id')
            ->where('hajj_sessions.id', '=', Session::get('active_session'))
            ->where('pilgrims.reg_payment_status', '=', 12)
            ->where('pilgrims.is_archived', 0)
            ->where('pilgrims.serial_no', '>', 0)
            ->where('pilgrims.is_registrable', '=', \DB::raw('1'))
            ->where('pilgrims.passport_no', '=', $request->get('scan_id'))
            ->first(['pilgrims.*']);


        if(count($pilgrimInfo)>0){
            if ($pilgrimInfo->passport_last_status != 2) {
                Session::flash('error', 'This passport already received !');
                return redirect()->back();
            }
        }

        try {
            $pilgrimData = array();
            if(count($pilgrimInfo)>0){
                $key = $pilgrimInfo->passport_no;
                $pilgrimData['key'] = $key;
                $pilgrimData['pilgrim_id'] = $pilgrimInfo->id;
                $pilgrimData['tracking_no'] = strtoupper($pilgrimInfo->tracking_no);
                $pilgrimData['serial_no'] = $pilgrimInfo->serial_no;
                $pilgrimData['full_name_english'] = $pilgrimInfo->full_name_english;
                $pilgrimData['passport_no'] = $pilgrimInfo->passport_no;
                $pilgrimData['mobile'] = $pilgrimInfo->mobile;
            }
            else{
                $pilgrimData['passport_no'] = $pilgrimData['key'] = $key= $request->get('scan_id');
            }

            if (Session::get("receivePassports.$key")) {
                Session::flash('error', 'It is already scanned, please save the scanned passports.');
                return redirect()->back();
            }
            Session::put("receivePassports.$key", $pilgrimData);
            return redirect()->back();

        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function passportRemoveFromChartReceive(Request $request)
    {
        if (!ACL::getAccsessRight('passport-management', 'RC'))
            die('no access right!');
        try {
            $key = Encryption::decodeId($request->get('key'));
            Session::forget("receivePassports.$key");
            return redirect()->back();

        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function saveReceivePassport(Request $request)
    {
        if (!ACL::getAccsessRight('passport-management', 'RC'))
            die('no access right!');
        $this->validate($request, [
            'reasons' => 'required',
            'locker' => 'required',
            'comment' => 'required'
        ]);

        try {
            DB::beginTransaction();
            $passportMasterData = new PassportInterchangeMaster();
            $passportMasterData->receive_reason_id = $request->get('reasons');
            $passportMasterData->no_of_pilgrim = count(Session::get("receivePassports"));
            $passportMasterData->locker_no = $request->get('locker');
            $passportMasterData->comment = $request->get('comment');
            $passportMasterData->lot_status = 1;
            $insert = $passportMasterData->save();
            if ($insert) {
                foreach (Session::get("receivePassports") as $data) {
                    $passportDetailsData = new PassportInterchangeDetails();
                    $passportDetailsData->pilgrim_id = (isset($data['pilgrim_id']))? $data['pilgrim_id']:0;
                    $passportDetailsData->master_id = $passportMasterData->id;
                    $passportDetailsData->passport_no = $data['passport_no'];
                    $passportDetailsData->status = 1;
                    $detailInsert = $passportDetailsData->save();
                    if(isset($data['pilgrim_id'])){
                        Pilgrim::where('id', $data['pilgrim_id'])->where('pilgrims.is_archived',0)
                            ->update([
                                'passport_master_id' => $passportMasterData->id,
                                'passport_last_status' => 1
                            ]);
                    }
                }
            }
            if ($detailInsert && $insert) {
                DB::commit();
                Session::forget("receivePassports");
                Session::flash('success', 'Passsports Received successfully');
                return redirect()->back();
            }
            DB::rollback();
            Session::flash('error', 'Sorry! Operation failed.');
            return Redirect::back()->withInput();
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }


    public function passportReturnList()
    {
        if (!ACL::getAccsessRight('passport-management', 'V'))
            die('no access right!');
        return view("Passport::return-passport-list");
    }


    public function returnPassportDetails($id)
    {
        if (!ACL::getAccsessRight('passport-management', 'V'))
            die('no access right!');
        $decodedId = Encryption::decodeId($id);
        $returnPassportDetails = PassportInterchangeMaster::leftjoin('passport_interchange_reason', 'passport_interchange_reason.id', '=', 'passport_interchange_master.receive_reason_id')
            ->select('passport_interchange_master.*', 'passport_interchange_reason.reason_bn')
            ->findOrFail($decodedId);
        $pilgrims = PassportInterchangeDetails::where('master_id', $decodedId)
            ->leftJoin('pilgrims', 'pilgrims.id', '=', 'passport_interchange_details.pilgrim_id')
            ->get(['pilgrims.id as pilgrim_id', 'full_name_english', 'tracking_no', 'national_id', 'birth_certificate', 'identity', 'mobile', 'passport_interchange_details.*']);

        return view("Passport::return-passport-details", compact('returnPassportDetails', 'pilgrims'));
    }

    public function returnPassportForm()
    {
        if (!ACL::getAccsessRight('passport-management', 'RT'))
            die('no access right!');
        $reasons = ['' => 'Select One'] + PassportChangeReasons::where('type', 2)->lists('reason_bn', 'id')->all();
        return view("Passport::return-passport-form", compact('reasons'));
    }


    public function passportReturnAutoSuggest()
    {
        $term = str_replace(' ','',Input::get('q'));
        $search_datas = Pilgrim::leftJoin('pilgrim_listing', 'pilgrim_listing.id', '=', 'pilgrims.pilgrim_listing_id')
            ->leftJoin('hajj_sessions', 'hajj_sessions.id', '=', 'pilgrim_listing.session_id')
            ->where('hajj_sessions.id', '=', Session::get('active_session'))
            ->where('pilgrims.reg_payment_status', '=', 12)
            ->where('pilgrims.is_archived', 0)
            ->where('pilgrims.serial_no', '>', 0)
            ->where('pilgrims.is_registrable', '=', \DB::raw('1'))
            ->where('pilgrims.passport_last_status', '=', 1)// 1 means passport are available in management
            ->where('pilgrims.passport_no', 'LIKE', '%' . $term . '%')
            ->get(['pilgrims.*']);

        foreach ($search_datas as $key => $value):
            $key = $value->passport_no;
            $passportNo = $value->passport_no;
            $viewData = $value->full_name_english . " (" . $passportNo . ")";
            $valueAndView = $key . '|' . $viewData;
            echo "$valueAndView\n";
        endforeach;
    }


    public function passportAddToChartReturn(Request $request)
    {
        if (!ACL::getAccsessRight('passport-management', 'RT'))
            die('no access right!');
        $pilgrimInfo = Pilgrim::leftJoin('pilgrim_listing', 'pilgrim_listing.id', '=', 'pilgrims.pilgrim_listing_id')
            ->leftJoin('hajj_sessions', 'hajj_sessions.id', '=', 'pilgrim_listing.session_id')
            ->leftJoin('passport_interchange_master as pim','pim.id','=','pilgrims.passport_master_id')
            ->where('hajj_sessions.id', '=', Session::get('active_session'))
            ->where('pilgrims.reg_payment_status', '=', 12)
            ->where('pilgrims.is_archived', 0)
            ->where('pilgrims.serial_no', '>', 0)
            ->where('pilgrims.is_registrable', '=', \DB::raw('1'))
            ->where('pilgrims.passport_no', '=', $request->get('scan_id'))
            ->first(['pilgrims.*','pim.locker_no']);
        if(count($pilgrimInfo)>0){
            if ($pilgrimInfo->passport_last_status != 1) {
                Session::flash('error', 'This passport not available in management store !');
                return redirect()->back();
            }
        }
        else{
            $is_received = PassportInterchangeDetails::where('passport_no', '=', $request->get('scan_id'))
                                ->first();
            if (!count($is_received)>0) {
                Session::flash('error', 'This passport not available in management store !');
                return redirect()->back();
            }
        }

        try {
            $pilgrimData = array();
            if(count($pilgrimInfo)>0){
                $key = $pilgrimInfo->passport_no;
                $pilgrimData['key'] = $key;
                $pilgrimData['key'] = $key;
                $pilgrimData['pilgrim_id'] = $pilgrimInfo->id;
                $pilgrimData['tracking_no'] = strtoupper($pilgrimInfo->tracking_no);
                $pilgrimData['serial_no'] = $pilgrimInfo->serial_no;
                $pilgrimData['full_name_english'] = $pilgrimInfo->full_name_english;
                $pilgrimData['passport_no'] = $pilgrimInfo->passport_no;
                $pilgrimData['mobile'] = $pilgrimInfo->mobile;
                $pilgrimData['locker_no'] = $pilgrimInfo->locker_no;
            }
            else{
                $pilgrimData['passport_no'] = $pilgrimData['key'] = $key= $request->get('scan_id');
            }
            if (Session::get("returnPassports.$key")) {
                Session::flash('error', 'It is already scanned, please save the scanned passports.');
                return redirect()->back();
            }
            Session::put("returnPassports.$key", $pilgrimData);
            return redirect()->back();

        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function passportRemoveFromChartReturn(Request $request)
    {
        if (!ACL::getAccsessRight('passport-management', 'RT'))
            die('no access right!');
        try {
            $key = Encryption::decodeId($request->get('key'));
            Session::forget("returnPassports.$key");
            return redirect()->back();

        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }


    public function saveReturnPassport(Request $request)
    {
        if (!ACL::getAccsessRight('passport-management', 'RT'))
            die('no access right!');
        $this->validate($request, [
            'reasons' => 'required',
            'locker' => 'required',
            'comment' => 'required'
        ]);

        try {
            DB::beginTransaction();
            $passportMasterData = new PassportInterchangeMaster();
            $passportMasterData->receive_reason_id = $request->get('reasons');
            $passportMasterData->no_of_pilgrim = count(Session::get("returnPassports"));
            $passportMasterData->locker_no = $request->get('locker');
            $passportMasterData->comment = $request->get('comment');
            $passportMasterData->lot_status = 2;
            $insert = $passportMasterData->save();
            if ($insert) {
                foreach (Session::get("returnPassports") as $data) {
                    $passportDetailsData = new PassportInterchangeDetails();
                    $passportDetailsData->pilgrim_id = (isset($data['pilgrim_id'])) ? $data['pilgrim_id']:0;
                    $passportDetailsData->master_id = $passportMasterData->id;
                    $passportDetailsData->passport_no = $data['passport_no'];
                    $passportDetailsData->status = 2;
                    $detailInsert = $passportDetailsData->save();
                    if(isset($data['pilgrim_id'])){
                        Pilgrim::where('id', $data['pilgrim_id'])->where('pilgrims.is_archived',0)
                            ->update([
                                'passport_master_id' => $passportMasterData->id,
                                'passport_last_status' => 2
                            ]);
                    }

                }
            }
            if ($detailInsert && $insert) {
                DB::commit();
                Session::forget("returnPassports");
                Session::flash('success', 'Passsports Returned successfully');
                return redirect()->back();
            }
            DB::rollback();
            Session::flash('error', 'Sorry! Operation failed.');
            return Redirect::back()->withInput();
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    /* End of Passport related functions */

    /*     * *******************End of Controller******************** */
}
