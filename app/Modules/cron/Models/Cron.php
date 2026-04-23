<?php namespace App\Modules\Dashboard\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cron extends Model {

    protected $table = 'notifications';
    protected $fillable = [
        'source','ref_id','destination','is_sent','msg_type','sent_on','template_id','created_by','updated_by'
    ];

}
