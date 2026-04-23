<?php

namespace App\Modules\Dashboard\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Libraries\CommonFunction;

class AppUsers extends Model {

    protected $table = 'app_users';

    public function __construct(){
        $this->table = env('HMSDB').'.'.$this->table;
    }

    /********************End of Model Class*****************/
}