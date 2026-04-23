<?php

namespace App\Modules\Dashboard\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Libraries\CommonFunction;

class DoRequestMaster extends Model {

    protected $table = 'do_request_master';

    public function __construct(){
        $this->table = env('HMIS_DB').'.'.$this->table;
    }

    /********************End of Model Class*****************/
}