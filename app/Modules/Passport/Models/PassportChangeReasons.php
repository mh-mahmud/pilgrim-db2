<?php

namespace App\Modules\Passport\Models;

use Illuminate\Database\Eloquent\Model;

class PassportChangeReasons extends Model {

    protected $table = 'passport_interchange_reason';
    protected $fillable = array(
        'id',
        'type',
        'reason_en',        
        'reason_bn', 
        'is_active',
    );

    /*     * ******************End of Model Class***************** */
}
