<?php namespace App\Modules\Udc\Models;

use Illuminate\Database\Eloquent\Model;

class Udc extends Model {

    protected $table = 'sb_report';
    protected $fillable = [
        'pilgrim_id',
        'sb_status',
        'assigned_to',
        'district_id',
        'details',
        'sb_ref_no'
    ];


}
