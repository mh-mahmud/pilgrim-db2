<?php

namespace App\Modules\Dashboard\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Libraries\CommonFunction;

class EhajData extends Model {

    protected $table = 'ehaj_data';

    public function __construct(){
        $this->table = env('HMIS_DB').'.'.$this->table;
    }

    /********************End of Model Class*****************/
}