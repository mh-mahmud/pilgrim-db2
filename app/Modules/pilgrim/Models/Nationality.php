<?php

namespace App\Modules\Pilgrim\Models;

use Illuminate\Database\Eloquent\Model;

class Nationality extends Model {

    protected $table = 'nationality';
    protected $fillable = array(
         'id',
         'nationality'
    );


    /*     * ******************End of Model Class***************** */
}
