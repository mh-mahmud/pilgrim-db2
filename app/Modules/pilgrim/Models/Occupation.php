<?php

namespace App\Modules\Pilgrim\Models;

use Illuminate\Database\Eloquent\Model;

class Occupation extends Model {

    protected $table = 'occupation';
    protected $fillable = array(
         'id',
         'name',
         'name_ban',
    );


    /*     * ******************End of Model Class***************** */
}
