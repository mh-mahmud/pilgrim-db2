<?php namespace App\Modules\Registration\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RegPilgrimNid extends Model {

    protected $table = 'reg_pilgrims_nid';
    protected $fillable = [
        'nid','dob',
        'name',
        'no_of_try',
        'updated_by',
        'is_locked',
        'verification_flag'
    ];



    public function getSearchList($search_text) {
        if(Auth::user()->user_type=='1x101' || Auth::user()->user_type=='2x203' ||Auth::user()->user_type=='2x202'){
            $returnData = PilgrimNid::orderBy('created_at', 'desc')
                ->where('nid', $search_text)
                ->get(['id', 'nid', 'name', 'dob', 'verification_flag', 'submitted_at']);
        }else {
            $users_id = Auth::user()->id;
            $returnData = PilgrimNid::orderBy('created_at', 'desc')
                ->where('created_by', '=', $users_id)
                ->where('nid', '=', $search_text)
                ->get(['id', 'nid', 'name', 'dob', 'verification_flag', 'submitted_at']);
        }
        return $returnData;
    }


    public static function boot()
    {
        parent::boot();
        // Before update
        static::creating(function($post)
        {
            $post->created_by = CommonFunction::getUserId();
            $post->updated_by = CommonFunction::getUserId();
        });

        static::updating(function($post)
        {
            $post->updated_by = CommonFunction::getUserId();
        });

    }

}
