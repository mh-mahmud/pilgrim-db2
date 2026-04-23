<?php namespace App\Modules\Payment\Models;

use Illuminate\Database\Eloquent\Model;

class Config extends Model {

    protected $table = 'configuration';
    protected $fillable = [
        'caption',
        'value',
        'details'
    ];

}
