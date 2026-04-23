<?php

namespace App\Modules\Settings\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;


class PilgrimListing extends Model {

    protected $table = 'pilgrim_listing';
    protected $fillable = array(
        'name', 'session_id','is_registrable','sb_status_id','registration_start','registration_end', 'payement_allowed','payment_approved','is_govt', 'listing_type', 'quota', 'created_by', 'updated_by','status','sb_verification','purpose'
    );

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

    public function getList($session_id) {
        $data = PilgrimListing::leftJoin('hajj_sessions', 'pilgrim_listing.session_id', '=', 'hajj_sessions.id')
                ->leftJoin('pilgrims','pilgrim_listing.id','=','pilgrims.pilgrim_listing_id')
                ->where('hajj_sessions.id', $session_id)
                ->groupBy('pilgrim_listing.id')
                ->orderBy('name')
                ->get([
            'pilgrim_listing.id',
            'pilgrim_listing.name',
            'hajj_sessions.caption as session',
            'hajj_sessions.caption as session',
            'pilgrim_listing.is_govt',
            'pilgrim_listing.listing_type',
            'pilgrim_listing.quota',
            \DB::raw('count(pilgrims.id) Pilgrims')
        ]);

        return $data;
    }

}
