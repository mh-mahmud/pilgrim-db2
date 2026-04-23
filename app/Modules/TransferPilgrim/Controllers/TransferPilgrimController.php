<?php

namespace App\Modules\TransferPilgrim\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Settings\Models\Agency;
use App\Modules\TransferPilgrim\Models\TransferPilgrim;
use App\Modules\TransferPilgrim\Models\TransferPilgrimRecords;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class TransferPilgrimController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    // Transfer List For MoRA
    public function transferApproveReject() {
        if (!ACL::getAccsessRight('transfer', 'TM'))
            die('no access right!');
        return view("TransferPilgrim::transfer-approve-reject-list");
    }

    // Transfer pending List For MoRA

    public function transferApproveRejectList(Request $request, TransferPilgrim $transfer) {
        $mode = ACL::getAccsessRight('transfer', 'TM');
        $list = $transfer->getTransferApprovedRejectList();
        return Datatables::of($list)
            ->addColumn('action', function ($list) use($mode) {
                if ($mode) {
                    return '<a href="' . url('transfer/view-job-details/' . Encryption::encodeId($list->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a> &nbsp;';
                } else
                    return '';
            })
            ->removeColumn('id')
            ->make(true);
    }

    // Transfer approved list for MoRA
    public function transferApprovedList(Request $request, TransferPilgrim $transfer) {
        $mode = ACL::getAccsessRight('transfer', 'TM');
        $list = $transfer->getTransferApprovedList();
        return Datatables::of($list)
            ->addColumn('action-approve', function ($list) use($mode) {
                if ($mode) {
                    return '<a href="' . url('transfer/view-job-details/' . Encryption::encodeId($list->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a> &nbsp;';
                } else {
                    return '';
                }
            })
            ->removeColumn('id')
            ->make(true);
    }

    // Transfer List for Agency
    public function transferList() {
        if (!ACL::getAccsessRight('transfer', 'V'))
            die('no access right!');
        return view("TransferPilgrim::transfer-list");
    }

    // Transfer Incoming & Outgoing list for Agency
    public function transferPilgrimList($flag, Request $request, TransferPilgrim $transfer) {
        $mode = ACL::getAccsessRight('transfer', 'V');
        $list = $transfer->getTransferPilgrimList($flag);

        return Datatables::of($list)
            ->addColumn('action', function ($list) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('transfer/view-job-details/' . Encryption::encodeId($list->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a> &nbsp;';
                } else {
                    return '';
                }
            })
            ->removeColumn('id')
            ->make(true);
    }


    public function loadNewJob() {
        if (!ACL::getAccsessRight('transfer', 'A'))
            die('no access right!');
        $agency_list = ['' => 'Select one'] + Agency::orderBy('name', 'ASC')->lists('name', 'id')->all();
        return view('TransferPilgrim::new-job', compact('agency_list'));
    }

    public function validateAutoCompleteData(Request $request, $type) {
        if ($type == 'agency') {
            $name = $request->get('name');
            $count = Agency::where('name', 'LIKE', '%' . $name . '%')
                ->orWhere('license_no', 'LIKE', '%' . $name . '%')
                ->count();
        }
        if ($count > 0) {
            $count = 1;
        } else {
            $count = 0;
        }
        return $data = ['responseCode' => 1, 'data' => array('exist' => $count)];
    }

    // This is to get data for Auto-complete functionality
    public function getAgencylist(Request $request) {
        $results = Agency:: where('agency.id', '!=', Auth::user()->user_sub_type)
            ->leftJoin('agency_listing as al','al.agency_id','=','agency.id')
            ->where('agency.name', 'LIKE', '%' . $request->get('q') . '%')
            ->where('al.hajj_session_id',Session::get('active_session'))
            ->orWhere('agency.license_no', 'LIKE', '%' . $request->get('q') . '%')
            ->get(['agency.name', 'agency.license_no', 'agency.id']);

        $data = array();
        foreach ($results as $key => $value) {
            $data[] = array('value' => $value->license_no . ' ' . $value->name, 'id' => $value->id);
        }
        return json_encode($data);
    }

    public function saveNewJob(Request $request) {
        if (!ACL::getAccsessRight('transfer', 'AE'))  // AE means Add and Edit permission
            die('no access right!');
        $transferData = array(
            'job_name' => $request->get('job_name'),
            'agency_id_to' => $request->get('agency_id_to'),
            'status_id' => 0
        );

        try {
            DB::beginTransaction();
            $transferInsert = TransferPilgrim::create($transferData);
            if ($transferInsert) {
                $tracking_no = CommonFunction::generateTrackingID('T', $transferInsert->id);
                $transferInsert->tracking_no = strtoupper($tracking_no);
                $transferInsert->agency_id_from = Auth::user()->user_sub_type;
                $transferInsert->save();
                Session::flash('success', 'Transfer Job created successfully.');
            }
            $data = ['responseCode' => 1, 'data' => array('insertId' => Encryption::encodeId($transferInsert->id))];
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data = ['responseCode' => 0, 'data' => array('insertId' => '')];
            return response()->json($data);
        }
    }

    public function viewJobDetails($id) {
        if (!(ACL::getAccsessRight('transfer', 'V') || ACL::getAccsessRight('transfer', 'TM')))
            die('no access right!');
        $job_id = Encryption::decodeId($id);
        $jobInfo = TransferPilgrim::where('transfer.id', $job_id)
            ->Join('transfer_pilgrim_records', 'transfer_pilgrim_records.transfer_id', '=', 'transfer.id')
            ->Join('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
            ->LeftJoin('agency as sender', 'sender.id', '=', 'transfer.agency_id_from')
            ->LeftJoin('agency as receiver', 'receiver.id', '=', 'transfer.agency_id_to')
            ->LeftJoin('transfer_status', 'transfer_status.id', '=', 'transfer.status_id')
            ->LeftJoin('users as createUser', 'createUser.id', '=', 'transfer.created_by')
            ->LeftJoin('users as senderUser', 'senderUser.id', '=', 'transfer.sent_by')
            ->LeftJoin('users as acceptDeclineUser', 'acceptDeclineUser.id', '=', 'transfer.accept_decline_by')
            ->LeftJoin('users as approveRejectUser', 'approveRejectUser.id', '=', 'transfer.approve_reject_by')
            ->where('pilgrims.is_archived',0)
            ->select(
                'transfer.*',
                'sender.name as agency_name_from',
                'sender.license_no as license_no_from',
                'receiver.name as agency_name_to',
                'receiver.license_no as license_no_to',
                'transfer_status.status_name',
                'createUser.user_email as createdUser',
                'senderUser.user_email as senderUser',
                'acceptDeclineUser.user_email as acceptDeclineUser',
                'approveRejectUser.user_email as approveRejectUser',
                DB::raw('COUNT(`pilgrim_id`) AS NoOfPilgrim'),
                DB::raw('sum(IF(reg_payment_status =12, 1,0)) as no_reg_pilgrims'),
                DB::raw('sum(IF(payment_status =12 AND reg_payment_status !=12, 1,0)) as no_pre_reg_pilgrims')
            )
            ->first();

        $pilgrims = TransferPilgrimRecords::where('transfer_pilgrim_records.transfer_id', $job_id)
            ->Join('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
            ->LeftJoin('registration_voucher as rv', 'rv.id', '=', 'pilgrims.reg_voucher_id')
            ->where('pilgrims.is_archived',0)
            ->get([
                'transfer_pilgrim_records.*',
                'full_name_english',
                'pilgrims.tracking_no',
                'national_id',
                'identity',
                'birth_certificate',
                'birth_date',
                'mobile',
                'pilgrims.reg_payment_status',
                'rv.tracking_no as reg_tracking_number'
            ]);


        return view('TransferPilgrim::view-job-details', compact('pilgrims', 'jobInfo', 'id'));
    }

    public function editJob($id) {
        if (!ACL::getAccsessRight('transfer', 'E'))
            die('no access right!');
        $decoded_id = Encryption::decodeId($id);
        $transferInfo = TransferPilgrim::join('transfer_pilgrim_records','transfer_pilgrim_records.transfer_id','=','transfer.id')
            ->Join('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
            ->leftJoin('agency', 'transfer.agency_id_to', '=', 'agency.id')
            ->where('transfer.id', $decoded_id)
            ->where('pilgrims.is_archived',0)
            ->first(['job_name', 'agency.id as agency_id', 'agency.name as predefined_agency']);

        return view('TransferPilgrim::edit-job-modal', compact('transferInfo', 'id'));
    }

    public function updateJob(Request $request) {
        if (!ACL::getAccsessRight('transfer', 'E'))
            die('no access right!');
        $decoded_id = Encryption::decodeId($request->get('job_id'));

        $transferData = TransferPilgrim::findOrFail($decoded_id);

        $data = ['responseCode' => -1, 'data' => array('updatedId' => $decoded_id)];

        if ($transferData->status_id != 0) {
            Session::flash('error', 'The transfer job is no more in initial stage!');
            $data = ['responseCode' => 0, 'data' => array('updatedId' => $decoded_id)];
        }

        $transferData->job_name = $request->get('job_name');
        $transferData->agency_id_to = $request->get('agency_id_to');
        $transferData->agency_id_from = Auth::user()->user_sub_type;
        $update = $transferData->save();

        if ($update) {
            Session::flash('success', 'Transfer Job is changed  successfully.');
            $data = ['responseCode' => 1, 'data' => array('updatedId' => $request->get('job_id'))];
        }
        return response()->json($data);
    }

    public function loadAddPilgrim($job_id,$job_type) {
        return view('TransferPilgrim::add-pilgrim-modal', compact('job_id','job_type'));
    }

    public function getRowDetailsData(Request $request, Pilgrim $pilgrim, TransferPilgrimRecords $transferPilgrim) {
        if (!ACL::getAccsessRight('transfer', 'V'))
            die('no access right!');

        $pilgrims = $pilgrim->getPilgrimListForTransfer($request->get('job_id'),$request->get('job_type'));

        return Datatables::of($pilgrims)
            ->addColumn('add', function ($pilgrims) {
                return '<input type="checkbox" value="' . Encryption::encodeId($pilgrims->id) . '" class="pilgrim_id_voucher">';
            })
            ->addColumn('pilgrim_status', function ($pilgrims) {
//                return $pilgrims->reg_payment_status;
                if($pilgrims->reg_payment_status == 12) return 'Registered';
                else return 'Pre-registered';
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function ajax($type, Request $request, TransferPilgrim $transfer) {
        if ($type == 'remove-pilgrim-from-job') {
            $pilgrim_id = Encryption::decodeId($request->get('pilgrim_id'));
            $job_id = Encryption::decodeId($request->get('job_id'));
            $jobInfo = TransferPilgrim::findOrFail($job_id);
            $data = ['responseCode' => 1, 'data' => array('')];
            if ($jobInfo->is_locked > 0) {
                \Session::flash('error', 'Job is locked, please unlocked the job.');
                return response()->json($data);
            }
            if ($jobInfo->status_id != 0) {
                \Session::flash('error', 'You can not remove the pilgrim, the job is not in initiate state.');
                return response()->json($data);
            }

            //removed from job and pilgrim table
            $delete = TransferPilgrimRecords::where('transfer_id', $job_id)->where('pilgrim_id', $pilgrim_id)->delete();
            $update = Pilgrim::where('id', $pilgrim_id)->where('is_archived', 0)->update(['transfer_id' => 0]);

            $data = ['responseCode' => 1, 'data' => array($pilgrim_id)];
            Session::flash('success', 'Pilgrim removed from job successfully.');
        } elseif ($type == 'add-pilgrim-to-job') {
            $job_id = Encryption::decodeId($request->get('job_id'));
            $pilgrims_ids = $request->get('pilgrims_id');
            $jobInfo = TransferPilgrim::findOrFail($job_id);

            if ($jobInfo->is_locked > 0) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'Job is locked, please unlocked the job.');
                return response()->json($data);
            }
            if ($jobInfo->status_id != 0) {
                $data = ['responseCode' => 1, 'data' => array('')];
                \Session::flash('error', 'You can not remove the pilgrim, the job is not in initiate state.');
                return response()->json($data);
            }

            $data = ['responseCode' => 1, 'data' => array($job_id)];
            foreach ($pilgrims_ids as $pilgrimId) {
                $pilgrimId = Encryption::decodeId($pilgrimId);
                TransferPilgrimRecords::create([
                    'transfer_id' => $job_id,
                    'pilgrim_id' => $pilgrimId
                ]);
                Pilgrim::where('id', $pilgrimId)->where('is_archived',0)->update(array('transfer_id' => $job_id));
            }
            Session::flash('success', 'Job voucher updated successfully.');
        }
        return response()->json($data);
    }

    public function jobLockUnlock($type, $id) {
        if (!ACL::getAccsessRight('transfer', 'E'))
            die('no access right!');
        try{
            $job_id = Encryption::decodeId($id);
            $jobInfo = TransferPilgrim::findOrFail($job_id);
            if ($type == 'unlock') {
                if ($jobInfo->status_id == 0 || $jobInfo->status_id == -2 || $jobInfo->status_id == -3) {
                    $jobInfo->is_locked = 0;
                    $jobInfo->save();
                    Session::flash('success', 'Job unlocked successfully');
                } else {
                    Session::flash('error', 'You can not unlock job, the job is not in initiate state.');
                }
            } elseif ($type == 'lock') {
                if ($jobInfo->status_id == 0 || $jobInfo->status_id == -2 || $jobInfo->status_id == -3) {
                    $jobInfo->is_locked = 1;
                    $jobInfo->save();
                    Session::flash('success', 'Job locked successfully');
                } else {
                    Session::flash('error', 'You can not unlock job, the job is not in initiate state.');
                }
            }
            return redirect()->back();
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function sendJob($id) {
        if (!ACL::getAccsessRight('transfer', 'TS'))
            die('no access right!');
        try{
            $job_id = Encryption::decodeId($id);
            $jobInfo = TransferPilgrim::findOrFail($job_id);

            // check any pilgrim form those pilgrim are imported in HMIS
            $pilgrims = TransferPilgrimRecords::where('transfer_pilgrim_records.transfer_id', $job_id)
                ->leftJoin('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
                ->leftJoin(HMIS_DB . '.hmis_pilgrims', 'hmis_pilgrims.ref_pilgrim_id', '=', 'pilgrims.id')
                ->whereNotNull('pid')
                ->count();
            if($pilgrims>0){
                Session::flash('error', 'Operation Failed ! Some pilgrims are imported in HMIS [TP9050].');
                return redirect()->back();
            }


            if ($jobInfo->is_locked == 1) {
                $jobInfo->status_id = 1;
                $jobInfo->sent_by = CommonFunction::getUserId();
                $jobInfo->sent_at = Carbon::now();
                $jobInfo->save();
                Session::flash('success', 'Job sent successfully');
            } else {
                Session::flash('error', 'You can not send job, the job is not in initiate state.');
            }
            return redirect()->back();
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function cancelJob($id) {
        if (!ACL::getAccsessRight('transfer', 'TS'))
            die('no access right!');
        try{
            $job_id = Encryption::decodeId($id);
            $jobInfo = TransferPilgrim::findOrFail($job_id);
            if ($jobInfo->is_locked == 1 && $jobInfo->status_id == 1) {
                $jobInfo->status_id = 0;
                $jobInfo->is_locked = 0;
                $jobInfo->sent_by = 0;
                $jobInfo->sent_at = '0000-00-00 00:00:00';
                $jobInfo->save();
                Session::flash('success', 'Job cancel successfully');
            } else {
                Session::flash('error', 'You can not cancel job, the job is not in initiate state.');
            }
            return redirect()->back();
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function acceptDeclineJob($id, Request $request) {
        if (!ACL::getAccsessRight('transfer', 'TA'))
            die('no access right!');

        try {
            DB::beginTransaction();
            $job_id = Encryption::decodeId($id);
            $flag = Encryption::decodeId($request->get('acc-dec-btn'));
            $jobInfo = TransferPilgrim::findOrFail($job_id);
            $pilgrimInfo = TransferPilgrimRecords::where('transfer_id', $job_id)->get();

            if ($jobInfo->is_locked == 1 && $jobInfo->status_id == 1) {
                if ($flag == 0) {
                    $jobInfo->status_id = -2;
                    $jobInfo->is_locked = 0;
                    $jobInfo->accept_decline_by = CommonFunction::getUserId();
                    $jobInfo->accept_decline_at = Carbon::now();
                    $jobInfo->save();

                    foreach ($pilgrimInfo as $pilgrim) {
                        Pilgrim::where('id', $pilgrim->pilgrim_id)
                            ->update([
                                'transfer_id' => 0
                            ]);
                    }
                    Session::flash('success', 'Job rejected successfully');
                } elseif ($flag == 1) {

                    // check any pilgrim form those pilgrim are imported in HMIS
                    $pilgrims = TransferPilgrimRecords::where('transfer_pilgrim_records.transfer_id', $job_id)
                        ->leftJoin('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
                        ->leftJoin(HMIS_DB . '.hmis_pilgrims', 'hmis_pilgrims.ref_pilgrim_id', '=', 'pilgrims.id')
                        ->whereNotNull('pid')
                        ->count();
                    if($pilgrims>0){
                        Session::flash('error', 'Operation Failed ! Some pilgrims are imported in HMIS [TP9051].');
                        return redirect()->back();
                    }


                    $jobInfo->status_id = 2;
                    $jobInfo->accept_decline_by = CommonFunction::getUserId();
                    $jobInfo->accept_decline_at = Carbon::now();
                    $jobInfo->save();
                    Session::flash('success', 'Job accepted successfully');
                } else {
                    Session::flash('error', 'Nothing is done.');
                }
            } else {
                Session::flash('error', 'The job is not in accept/decline state.');
            }

            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    public function approvedRejectJob($id, Request $request) {

        try {
            DB::beginTransaction();
            $job_id = Encryption::decodeId($id);
            $flag = Encryption::decodeId($request->get('app-rej-btn'));
            $jobInfo = TransferPilgrim::findOrFail($job_id);
            $pilgrimInfo = TransferPilgrimRecords::where('transfer_id', $job_id)->get();

            if ($jobInfo->is_locked == 1 && $jobInfo->status_id == 2) {
                if ($flag == 0) {
                    if (!ACL::getAccsessRight('transfer', 'TRM'))
                        die('no access right!');

                    $jobInfo->status_id = -3;
                    $jobInfo->is_locked = 0;
                    $jobInfo->approve_reject_by = CommonFunction::getUserId();
                    $jobInfo->approve_reject_at = Carbon::now();
                    $jobInfo->save();

                    foreach ($pilgrimInfo as $pilgrim) {
                        Pilgrim::where('id', $pilgrim->pilgrim_id)
                            ->update([
                                'transfer_id' => 0
                            ]);
                    }
                    Session::flash('success', 'Job rejected successfully');
                } elseif ($flag == 1) {
                    if (!ACL::getAccsessRight('transfer', 'TAM'))
                        die('no access right!');

                    // check any pilgrim form those pilgrim are imported in HMIS
                    $pilgrims = TransferPilgrimRecords::where('transfer_pilgrim_records.transfer_id', $job_id)
                        ->Join('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
                        ->leftJoin(HMIS_DB . '.hmis_pilgrims', 'hmis_pilgrims.ref_pilgrim_id', '=', 'pilgrims.id')
                        ->where('pilgrims.is_archived',0)
                        ->whereNotNull('pid')
                        ->count();
                    if($pilgrims>0){
                        Session::flash('error', 'Operation Failed ! Some pilgrims are imported in HMIS [TP9052].');
                        return redirect()->back();
                    }


                    $jobInfo->status_id = 3;
                    $jobInfo->approve_reject_by = CommonFunction::getUserId();
                    $jobInfo->approve_reject_at = Carbon::now();
                    $jobInfo->save();
                    $acceptUserInfo = TransferPilgrim::where('transfer.id', $job_id)
                        ->Join('transfer_pilgrim_records','transfer_pilgrim_records.transfer_id','=','transfer.id')
                        ->Join('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
                        ->LeftJoin('users as acceptUser', 'acceptUser.id', '=', 'transfer.accept_decline_by')
                        ->select('acceptUser.user_type', 'acceptUser.user_sub_type', 'transfer.*')
                        ->groupBy('transfer.id')
                        ->first();
                    foreach ($pilgrimInfo as $pilgrim) {

                        $pilgrimData=Pilgrim::findOrfail($pilgrim->pilgrim_id);

                        if($pilgrimData->reg_payment_status == 12 || $pilgrimData->reg_payment_status == '12') {
                            $pilgrimData->reg_user_type = $acceptUserInfo->user_type;
                            $pilgrimData->pre_reg_agency_id= $acceptUserInfo->user_sub_type;
                            $pilgrimData->user_type = $acceptUserInfo->user_type;
                            $pilgrimData->reg_agency_id = $acceptUserInfo->user_sub_type;
                            $pilgrimData->transfer_stage_status = 2;
                        }else{
                            $pilgrimData->user_type = $acceptUserInfo->user_type;
                            $pilgrimData->pre_reg_agency_id= $acceptUserInfo->user_sub_type;
                            $pilgrimData->transfer_stage_status = 1;
                        }
                        $pilgrimData->transfer_id = 0;
                        $pilgrimData->save();
                    }
                    Session::flash('success', 'Job approved successfully');
                } else {
                    Session::flash('error', 'Nothing is done.');
                }
            } else {
                Session::flash('error', 'The job is not in approve/reject state.');
            }
            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Sorry! Something is Wrong.');
            return Redirect::back()->withInput();
        }
    }

    /*     * **********************************End of Controller Class****************************************** */
}
