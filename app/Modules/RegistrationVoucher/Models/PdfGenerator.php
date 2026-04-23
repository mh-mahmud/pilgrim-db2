<?php

namespace App\Modules\RegistrationVoucher\Models;

use App\Libraries\CommonFunction;
use App\Modules\RegistrationVoucher\Models\RegVoucher;
use App\Modules\Pilgrim\Models\Pilgrim;
use Illuminate\Database\Eloquent\Model;

class PdfGenerator extends Model {

    protected $table = 'pdf_generator';
    protected $fillable = [
        'pdf_type',
        'ref_id',
        'status',
        'no_of_try',
        'pin'
    ];

    public static function boot() {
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

    public static function createGroupCertificate($group_id){
        if (!ACL::getAccsessRight('reg-voucher', 'A'))
            die('no access right!');
        $group = RegVoucher::findOrFail($group_id);
        if($group->payment_status == 12){
            $pdf_info_paid = PdfGenerator::where('ref_id',$group_id)
                ->where('pdf_type',4)->first();
            if(!$pdf_info_paid) {
                PdfGenerator::create([
                    'ref_id' => $group_id,
                    'pdf_type' => 4,
                    'status' => 0
                ]);
                //Also have to create document for all of the pilgrims of this group
                $pilgrims = Pilgrim::where('group_id', $group_id)->get();
                if ($pilgrims) {
                    foreach ($pilgrims as $pilgrim) {
                        PdfGenerator::create([
                            'ref_id' => $pilgrim->id,
                            'pdf_type' => 3,
                            'status' => 0
                        ]);
                    }
                }
            }
        }
        return PdfGenerator::where('ref_id',$group_id)
            ->where('pdf_type',4)->first();
    }
    public static function createSingleCertificate($pilgrim_id){
        if (!ACL::getAccsessRight('reg-voucher', 'A'))
            die('no access right!');
        $pdf_info_paid = PdfGenerator::where('ref_id',$pilgrim_id)
            ->where('pdf_type',3)->first();
        if(!$pdf_info_paid) {
            PdfGenerator::create([
                'pdf_type' => 3,
                'ref_id' => $pilgrim_id,
                'status' => 0
            ]);
        }

        return PdfGenerator::where('ref_id',$pilgrim_id)
            ->where('pdf_type',3)->first();
    }
    /*     * ********************** Model Class ends here *************************** */
}
