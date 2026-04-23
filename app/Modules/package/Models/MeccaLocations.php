<?php

namespace App\Modules\Package\Models;

use Illuminate\Database\Eloquent\Model;

class MeccaLocations extends Model {

    protected $table = 'mecca_locations';
    protected $fillable = array(
        'id',
        'name',
        'name_bangla',
    );

    /*     * ******************End of Model Class***************** */
}
