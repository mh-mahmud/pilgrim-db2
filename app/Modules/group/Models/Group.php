<?php

namespace App\Modules\Group\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use DB;
use Illuminate\Support\Facades\Auth;

class Group extends Model {

    protected $table = 'pilgrim_groups';
    protected $fillable = array(
        'id',
        'group_name',
        'user_type',
        'user_sub_type',
        'leader_id',
        'is_archived',
        'details',
        'is_govt'
    );

    public static function boot() {
        parent::boot();
        static::creating(function($post) {
            $post->created_by = CommonFunction::getUserId();
            $post->updated_by = CommonFunction::getUserId();
        });

        static::updating(function($post) {
            $post->updated_by = CommonFunction::getUserId();
        });
    }

    public function getList() {
        $user_sub_type = Auth::user()->user_sub_type;
        $user_type = Auth::user()->user_type;
        $type = explode('x', $user_type);

        if ($type[0] == '10') { // 10 is for DC User
            $data = Group::orderBy('pilgrim_groups.id', 'DESC')
                //->leftJoin('pilgrims','pilgrims.id','=','pilgrim_groups.leader_id')
                ->leftJoin('pilgrims', function($join){
                    $join->on('pilgrims.id','=','pilgrim_groups.leader_id');
                    $join->on('pilgrims.is_archived','=',DB::raw(0));
                })
                ->leftJoin('pilgrims as pilgrims2', function($join){
                    $join->on('pilgrims2.group_id','=','pilgrim_groups.id');
                    $join->on('pilgrims2.is_archived','=',DB::raw(0));
                })
                ->groupBy('pilgrim_groups.id')
                ->where('pilgrim_groups.user_type', Auth::user()->user_type)
                ->where('pilgrim_groups.user_sub_type', $user_sub_type)
                ->where('pilgrim_groups.is_archived', 0)
                ->get(['pilgrim_groups.is_govt','pilgrim_groups.id', 'pilgrim_groups.group_name','pilgrims.full_name_english',DB::raw('count(distinct pilgrims2.id) as Pilgrims'),DB::raw('sum(case when pilgrims2.payment_status in(11,12) then 1 else 0 end) as PaidPilgrim')]);
        }else{

            $data = Group::orderBy('pilgrim_groups.id', 'DESC')
                //->leftJoin('pilgrims','pilgrims.id','=','pilgrim_groups.leader_id')

                ->leftJoin('pilgrims', function($join){
                    $join->on('pilgrims.id','=','pilgrim_groups.leader_id');
                    $join->on('pilgrims.is_archived','=',DB::raw(0));
                })

                ->leftJoin('pilgrims as pilgrims2', function($join){
                    $join->on('pilgrims2.group_id','=','pilgrim_groups.id');
                    $join->on('pilgrims2.is_archived','=',DB::raw(0));
                })
                ->groupBy('pilgrim_groups.id')
                ->where('pilgrim_groups.user_type', 'like', "$type[0]x" . substr($type[1], 0, 2) . "_")
                ->where('pilgrim_groups.user_sub_type', $user_sub_type)
                ->where('pilgrim_groups.is_archived', 0)
                ->get(['pilgrim_groups.is_govt','pilgrim_groups.id', 'pilgrim_groups.group_name','pilgrims.full_name_english',DB::raw('count(distinct pilgrims2.id) as Pilgrims'),DB::raw('sum(case when pilgrims2.payment_status in(11,12) then 1 else 0 end) as PaidPilgrim')]);
        }
        return $data;
    }

    /*     * ******************End of Model Class***************** */
}
