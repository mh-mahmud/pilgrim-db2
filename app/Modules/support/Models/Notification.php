<?php

namespace App\Modules\Support\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Notification extends Model {

    protected $table = 'notifications';
    protected $fillable = array(
        'id','source','ref_id', 'destination','is_sent','sent_on','msg_type','template_id','response','created_by', 'updated_by'
    );

    public function getNotificationList() {
        $fields = [
            'id',
            'source',
            'destination',
            'is_sent',
            'no_of_try',
            'sent_on',
            'created_at',
            'msg_type',
            'template_id'
        ];

        $result = Notification::where('is_locked',0)
                    ->orderBy('id','desc')
                    ->take(100)
                    ->get($fields);
        return $result;
    }
    public function getSearchList($search_text) {
        $fields = [
            'id',
            'source',
            'destination',
            'is_sent',
            'no_of_try',
            'sent_on',
            'created_at',
            'msg_type',
            'template_id'
        ];
        $result = Notification::orderBy('id','desc')
            ->where('destination', '=', $search_text)
            ->get($fields);
        return $result;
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