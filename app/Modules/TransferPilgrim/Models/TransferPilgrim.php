<?php namespace App\Modules\TransferPilgrim\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransferPilgrim extends Model {



    protected $table = 'transfer';
    protected $fillable = array(
        'id',
        'tracking_no',
        'job_name',
        'agency_id_from',
        'agency_id_to',
        'is_forced',
        'is_locked',
        'job_status',
        'sent_by',
        'sent_at',
        'accept_decline_by',
        'accept_decline_at',
        'approve_reject_by',
        'approve_reject_at',
    );

    public static function boot() {
        if(Auth::user()) {
            parent::boot();
            // Before update
            static::creating(function($post) {
                $post->created_by = CommonFunction::getUserId();
                $post->updated_by = CommonFunction::getUserId();
            });

            static::updating(function($post) {
                $post->updated_by = CommonFunction::getUserId();
            });
        }
    }

    public function getTransferApprovedRejectList()
    {
        return TransferPilgrim::where('transfer_status.status_name', 'accepted')
            ->Join('transfer_pilgrim_records','transfer_pilgrim_records.transfer_id','=','transfer.id')
            ->Join('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
            ->LeftJoin('agency as sender','sender.id','=','transfer.agency_id_from')
            ->LeftJoin('agency as receiver','receiver.id','=','transfer.agency_id_to')
            ->LeftJoin('transfer_status','transfer_status.id','=','transfer.status_id')
            ->where('pilgrims.is_archived',0)
            ->groupBy('transfer.id')
            ->get(['transfer.*',
                   'sender.name as agency_name_from',
                   'sender.license_no as license_no_from',
                   'receiver.name as agency_name_to',
                   'receiver.license_no as license_no_to',
                   'transfer_status.status_name',
                   DB::raw('CONCAT(sender.license_no, " - ", sender.name) AS sender_info'),
                   DB::raw('CONCAT(receiver.license_no, " - ", receiver.name) AS receiver_info'),
                   DB::raw('COUNT(`pilgrim_id`) AS NoOfPilgrim')
            ]);

    }
	
	public function getTransferApprovedList()
    {
        return TransferPilgrim::where('transfer_status.status_name', 'Approved')
            ->Join('transfer_pilgrim_records','transfer_pilgrim_records.transfer_id','=','transfer.id')
            ->Join('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
            ->LeftJoin('agency as sender','sender.id','=','transfer.agency_id_from')
            ->LeftJoin('agency as receiver','receiver.id','=','transfer.agency_id_to')
            ->LeftJoin('transfer_status','transfer_status.id','=','transfer.status_id')
            ->where('pilgrims.is_archived',0)
            ->groupBy('transfer.id')
            ->get(['transfer.*',
                   'sender.name as agency_name_from',
                   'sender.license_no as license_no_from',
                   'receiver.name as agency_name_to',
                   'receiver.license_no as license_no_to',
                   'transfer_status.status_name',
                   DB::raw('CONCAT(sender.license_no, " - ", sender.name) AS sender_info'),
                   DB::raw('CONCAT(receiver.license_no, " - ", receiver.name) AS receiver_info'),
                   DB::raw('COUNT(`pilgrim_id`) AS NoOfPilgrim')
            ]);

    }

    public function getTransferPilgrimList($flag=1)
    {
        if($flag == 1){
            return TransferPilgrim::where('agency_id_from', Auth::user()->user_sub_type)
                ->Join('transfer_pilgrim_records', 'transfer_pilgrim_records.transfer_id', '=', 'transfer.id')
                ->Join('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
                ->LeftJoin('agency', 'agency.id', '=', 'transfer.agency_id_to')
                ->LeftJoin('transfer_status', 'transfer_status.id', '=', 'transfer.status_id')
                ->where('pilgrims.is_archived',0)
                ->groupBy('transfer.id')
                ->get([
                    'transfer.*',
                    'transfer_status.status_name',
                    DB::raw('COUNT(`pilgrim_id`) AS NoOfPilgrim'),
                    DB::raw('CONCAT(agency.license_no, " - ", agency.name) AS agency_info')
                ]);
        }else {
            return TransferPilgrim::where('agency_id_to', Auth::user()->user_sub_type)
                ->Join('transfer_pilgrim_records', 'transfer_pilgrim_records.transfer_id', '=', 'transfer.id')
                ->Join('pilgrims', 'pilgrims.id', '=', 'transfer_pilgrim_records.pilgrim_id')
                ->LeftJoin('agency', 'agency.id', '=', 'transfer.agency_id_from')
                ->LeftJoin('transfer_status', 'transfer_status.id', '=', 'transfer.status_id')
                ->where('pilgrims.is_archived',0)
                ->groupBy('transfer.id')
                ->get([
                    'transfer.*',
                    'transfer_status.status_name',
                    DB::raw('COUNT(`pilgrim_id`) AS NoOfPilgrim'),
                    DB::raw('CONCAT(agency.license_no, " - ", agency.name) AS agency_info')
                ]);
        }
    }



}
