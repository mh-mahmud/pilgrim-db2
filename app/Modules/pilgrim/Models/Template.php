<?php

namespace App\Modules\Pilgrim\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model {

    protected $table = 'templates';
    protected $fillable = array(
         'caption',
         'details'
    );



    /*     * ******************End of Model Class***************** */
}
