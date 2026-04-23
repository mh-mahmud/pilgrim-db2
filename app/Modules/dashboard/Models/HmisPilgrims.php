<?php

namespace App\Modules\Dashboard\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Libraries\CommonFunction;

class HmisPilgrims extends Model {

    protected $table = 'hmis_pilgrims';

    public function __construct(){
        $this->table = env('HMIS_DB').'.'.$this->table;
    }

    /********************End of Model Class*****************/
}