<?php

namespace App\Console\Commands;

use App\Modules\Dashboard\Models\AppUsers;
use App\Modules\Dashboard\Models\DoRequestDetails;
use App\Modules\Dashboard\Models\DoRequestMaster;
use App\Modules\Dashboard\Models\HmisPilgrims;
use App\Modules\Dashboard\Models\EhajData;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Settings\Models\HajjSessions;
use App\Modules\Group\Models\Group;
use App\Modules\Payment\Models\RefundRequest;
use App\Modules\RegistrationPayment\Models\RegistrationPayment;
use App\Modules\RegistrationVoucher\Models\RegVoucher;
use App\Modules\RegistrationVoucher\Models\RegVoucherDetails;
use App\Modules\GroupPayment\Models\GroupPayment;
use App\Modules\Payment\Models\Payment;
use App\Modules\Sb\Models\SbCsv;
use App\Modules\Sb\Models\CsvDetails;
use App\Modules\Sb\Models\Sb;
use App\Modules\TransferPilgrim\Models\TransferPilgrim;
use App\Modules\TransferPilgrim\Models\TransferPilgrimRecords;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/*
 * Need to check all necessary column exist in database table
 * Need to check the archived_by enum field are ok
 */


/*
1. All registered pilgrim in PRP will be archived [DONE]
2. All replaced by pilgrim in PRP will be archived [DONE]
3. All pilgrim in HMIS will be archived
4. All refunded pilgrim in PRP will be archived [DONE]
5. All drafted data will be archived [DONE]
 */
class PilgrimArchive extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pilgrim:archive {limit}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'pilgrim for 2016';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    private $session_id = 2;

    public function __construct()
    {
        $hajj = HajjSessions::where('state','active')->first();
        $this->session_id = $hajj->id;
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */

    private function archiveRegisteredPilgrim()
    {
        Pilgrim::where('reg_payment_status','>',0)
            ->where('is_archived',0)
            ->where('is_govt','Private')
            ->update(['is_archived'=>1,'session_id'=> $this->session_id,'hmis_pilgrim_id'=>0,'archived_by'=>'Registered']);

    }

    private function archiveByReplaceTrackingId($limit=1000)
    {
        $and = " and p.is_govt = 'Private'";
        $HMIS_DB = env('HMIS_DB');
        $inc = 0;
        try
        {
            $sql = "select rr.pilgrim_id as hmis_pilgrim_id,
                           p.tracking_no
                from `".$HMIS_DB."`.`replace_request` as rr
                inner join pilgrims as p on p.tracking_no = rr.tracking_no
                where rr.is_approved = 1 and p.hmis_pilgrim_id=0 $and group by p.tracking_no limit $limit";
            $pilgrims =DB::select($sql);


            if($pilgrims)
            {
                foreach($pilgrims as $pgs)
                {
                    $inc++;
                    DB::beginTransaction();

                    $prp['session_id'] = 2;
                    $prp['hmis_pilgrim_id'] = $pgs->hmis_pilgrim_id;
                    $prp['archived_by'] = 'ReplaceTrackingNumber';
                    $prp['is_archived'] = 1;
                    Pilgrim::where('tracking_no', $pgs->tracking_no)->update($prp);
                    DB::commit();
                    echo 'Archived by Replace Tracking Number ( '.$pgs->tracking_no.' ) : '.$inc.PHP_EOL;
                }
            }
        }
        catch(\Exception $e)
        {
            DB::rollback();
        }
    }

    private function archiveRefundedPilgrim()
    {
        try
        {
            Pilgrim::where('payment_status','-12')->where('is_archived','0')->where('is_govt','Private')->update(['is_archived'=>1,'archived_by'=>'Refunded']);
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }

    private function archiveDraftPilgrim($limit)
    {
        try
        {
            Pilgrim::where('payment_status',0)->where('is_archived',0)->skip(0)->take($limit)->update(['is_archived'=>1,'deleted'=>1,'archived_by'=>'Unpaid']);
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }

    private function archiveForeignDbPilgrim()
    {
        HmisPilgrims::where('is_archived', 0)->update(['is_archived'=>1,'is_batch_archived' =>1]);
        EhajData::where('is_archived', 0)->update(['is_archived'=>1]);
        DoRequestMaster::where('is_archived', 0)->update(['is_archived'=>1]);
        DoRequestDetails::where('is_archived', 0)->update(['is_archived'=>1]);
        AppUsers::where('is_archived', 0)->update(['is_archived'=>1]);
    }

    public function handle()
    {
        $limit = $this->argument('limit');
        $this->archiveRegisteredPilgrim($limit);
        $this->archiveByReplaceTrackingId($limit);
        $this->archiveRefundedPilgrim();
        $this->archiveDraftPilgrim($limit);
        $this->archiveForeignDbPilgrim();

        /*
         * Pilgrim related others table archive
         */
        $this->archiveGroupPayment($limit);
        $this->archivePayment($limit);
        $this->archiveRefundRequest();
        $this->archiveRegistrationPayment($limit);
        $this->archiveRegistrationVoucher($limit);
        $this->archiveSbReport($limit);
        $this->archiveTransferPilgrim($limit);
    }

    private function archiveGroupPayment($limit)
    {
        try
        {
            $gp = Pilgrim::where('group_payment_id','>',0)->where('is_archived',1)->groupBy('group_payment_id')->skip(0)->take($limit)->lists('group_payment_id', 'group_payment_id')->all();
            if($gp)
            {
                GroupPayment::whereIn('id',$gp)->update(['is_archived'=>1]);
            }
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }
    private function archivePayment($limit)
    {
        try
        {
            $rr = Pilgrim::join('payment as pa','pa.pilgrim_id','=','pilgrims.id')
                ->where('pilgrims.is_archived',1)
                ->where('pa.is_archived',0)
                ->skip(0)->take($limit)
                ->lists('pilgrims.id', 'pilgrims.id')->all();
            if($rr)
            {
                Payment::whereIn('pilgrim_id',$rr)->update(['is_archived'=>1]);
            }
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }
    private function archiveRefundRequest()
    {
        try
        {
            $rr = Pilgrim::join('refund_request as rr','rr.pilgrim_id','=','pilgrims.id')
                ->where('pilgrims.is_archived',1)
                ->lists('pilgrims.id', 'pilgrims.id')->all();
            if($rr)
            {
                RefundRequest::whereIn('pilgrim_id',$rr)->update(['is_archived'=>1]);
            }
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }
    private function archiveRegistrationPayment($limit)
    {
        try
        {
            $rp = Pilgrim::join('registration_payment as rp','rp.pilgrim_id','=','pilgrims.id')
                ->where('pilgrims.is_archived',1)->where('rp.is_archived',0)->skip(0)->take($limit)->lists('pilgrims.id', 'pilgrims.id')->all();

            if($rp)
            {
                RegistrationPayment::whereIn('pilgrim_id',$rp)->update(['is_archived'=>1]);
            }
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }
    private function archiveRegistrationVoucher($limit)
    {
        try
        {
            $reg_vou_ids = Pilgrim::join('registration_voucher as rv','rv.id','=','pilgrims.reg_voucher_id')
                ->where('pilgrims.is_archived',1)->where('rv.is_archived',0)->groupBy('pilgrims.reg_voucher_id')->skip(0)->take($limit)->lists('pilgrims.reg_voucher_id', 'pilgrims.reg_voucher_id')->all();

            if($reg_vou_ids)
            {
                RegVoucher::whereIn('id',$reg_vou_ids)->update(['is_archived'=>1]);
                RegVoucherDetails::whereIn('reg_voucher_id',$reg_vou_ids)->update(['is_archived'=>1]);
            }
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }
    private function archiveSbReport($limit)
    {
        try
        {
            SbCsv::where('is_archived',0)->skip(0)->take($limit)->update(['is_archived'=>1]);
            CsvDetails::where('is_archived',0)->skip(0)->take($limit)->update(['is_archived'=>1]);
            Sb::where('is_archived',0)->skip(0)->take($limit)->update(['is_archived'=>1]);
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }
    private function archiveTransferPilgrim($limit)
    {
        try
        {
            $tpr = Pilgrim::join('transfer_pilgrim_records as tpr','tpr.pilgrim_id','=','pilgrims.id')
                ->where('pilgrims.is_archived',1)->skip(0)->take($limit)->lists('tpr.id', 'tpr.id')->all();

            if($tpr)
            {
                TransferPilgrimRecords::whereIn('id',$tpr)->update(['is_archived'=>1]);
                $tids = TransferPilgrimRecords::whereIn('id',$tpr)->groupBy('transfer_id')->lists('transfer_id', 'transfer_id')->all();
                if($tids)
                {
                    TransferPilgrim::whereIn('id',$tids)->update(['is_archived'=>1]);
                }
            }
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }
    ////////////////////////////////////////////

    /*
    private function archiveByTrackingId($limit=1000)
    {
        $and = " and p.is_govt = 'Private'";
        $HMIS_DB = env('HMIS_DB');
        $inc = 0;
        try
        {
            $sql = "select hp.id as hmis_pilgrim_id,
                       p.id as pilgrim_id,
                       hp.session_id,
                       p.tracking_no
                from `".$HMIS_DB."`.`hmis_pilgrims` as hp
                inner join pilgrims as p on p.tracking_no = hp.tracking_no
                where hp.is_batch_archived = 0 and p.hmis_pilgrim_id=0 $and limit $limit";
            $pilgrims =DB::select($sql);

            if($pilgrims)
            {
                foreach($pilgrims as $pgs)
                {
                    $inc++;
                    DB::beginTransaction();

                    $prp['session_id'] = $pgs->session_id;
                    $prp['hmis_pilgrim_id'] = $pgs->hmis_pilgrim_id;
                    $prp['archived_by'] = 'TrackingNumber';
                    $prp['is_archived'] = 1;
                    Pilgrim::where('id', $pgs->pilgrim_id)->update($prp);

                    HmisPilgrims::where('id', $pgs->hmis_pilgrim_id)->update(['is_archived'=>1,'is_batch_archived' =>1]);

                    DB::commit();

                    echo 'Archived by Tracking Number ( '.$pgs->tracking_no.' ) : '.$inc.PHP_EOL;
                }
            }
        }
        catch(\Exception $e)
        {
            DB::rollback();
        }
    }
    private function archiveByNID($limit=1000)
    {
        $and = " and p.is_govt = 'Private'";
        $HMIS_DB = env('HMIS_DB');
        $inc=0;
        try
        {
            $sql = "select hp.id as hmis_pilgrim_id,
                       p.id as pilgrim_id,
                       hp.session_id,
                       p.national_id
                from `".$HMIS_DB."`.`hmis_pilgrims` as hp
                inner join pilgrims as p on p.national_id = hp.national_id
                where hp.is_batch_archived = 0 and p.is_archived=0 and hp.tracking_no like 'H%' $and limit $limit";
            $pilgrims =DB::select($sql);

            if($pilgrims)
            {
                foreach($pilgrims as $pgs)
                {
                    $inc++;
                    DB::beginTransaction();

                    $prp['session_id'] = $pgs->session_id;
                    $prp['hmis_pilgrim_id'] = $pgs->hmis_pilgrim_id;
                    $prp['archived_by'] = 'NID';
                    $prp['is_archived'] = 1;
                    Pilgrim::where('id', $pgs->pilgrim_id)->update($prp);
                    HmisPilgrims::where('id', $pgs->hmis_pilgrim_id)->update(['is_archived'=>1,'is_batch_archived' =>1]);
                    DB::commit();

                    echo 'Archived by NID ( '.$pgs->national_id.' ) : '.$inc.PHP_EOL;
                }
            }
        }
        catch(\Exception $e)
        {
            DB::rollback();
        }
    } // 1st character is H
    private function archiveByBirthCertificate($limit=1000)
    {
        $and = " and p.is_govt = 'Private'";
        $HMIS_DB = env('HMIS_DB');
        $inc = 0;
        try
        {
            $sql = "select hp.id as hmis_pilgrim_id,
                       p.id as pilgrim_id,
                       hp.session_id,
                       p.birth_certificate
                from `".$HMIS_DB."`.`hmis_pilgrims` as hp
                inner join pilgrims as p on p.birth_certificate = hp.birth_certificate
                where hp.is_batch_archived = 0 and p.is_archived=0 and hp.tracking_no like 'H%' $and limit $limit";
            $pilgrims =DB::select($sql);

            if($pilgrims)
            {
                foreach($pilgrims as $pgs)
                {
                    $inc++;
                    DB::beginTransaction();

                    $prp['session_id'] = $pgs->session_id;
                    $prp['hmis_pilgrim_id'] = $pgs->hmis_pilgrim_id;
                    $prp['archived_by'] = 'BirthCertificate';
                    $prp['is_archived'] = 1;
                    Pilgrim::where('id', $pgs->pilgrim_id)->update($prp);

                    HmisPilgrims::where('id', $pgs->hmis_pilgrim_id)->update(['is_archived'=>1,'is_batch_archived' =>1]);

                    DB::commit();

                    echo 'Archived by Birth Certificate ( '.$pgs->birth_certificate.' ) : '.$inc.PHP_EOL;
                }
            }
        }
        catch(\Exception $e)
        {
            DB::rollback();
        }
    }  // 1st character is H
    private function archiveUnpaidPilgrim($limit)
    {
        try
        {
            Pilgrim::where('payment_status',0)->where('is_archived',0)->skip(0)->take($limit)->update(['is_archived'=>1,'deleted'=>1,'archived_by'=>'Unpaid']);
        }
        catch(\Exception $e)
        {
            echo $e->getMessage();
        }
    }
    private function archiveRegisteredNotImported($limit)
    {
        Pilgrim::where('reg_payment_status','>',0)
                    ->where('is_archived',0)
                    ->where('is_govt','Private')
                    ->update(['is_archived'=>1,'session_id'=>2,'hmis_pilgrim_id'=>0,'archived_by'=>'RegNotImported']);
    }
    private function archiveDuplicatePaymentPilgrim()
    {
        Pilgrim::where('is_archived','101')->update(['is_archived'=>1,'session_id'=>2,'archived_by' => 'DupPayment']);
    }
    */
}