<?php

namespace App\Modules\AppSetings\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class AppNotice extends Model {

    protected $table = 'hms_information_format';
    protected $fillable = array(
        'IF_ID',
        'IF_INFO_FOR',
        'IF_TITEL_EN',
        'IF_TITEL_BN',
        'IF_DETAILS_EN',
        'IF_DETAILS_BN',
        'IF_LOCATION_LAT',
        'IF_LOCATION_LON',
        'IF_LANGUAGE',
        'IF_IMAGE',
        'IF_VIDEO',
        'IF_AUDIO',
        'IF_UPDATE_DATE',
        'IF_UPDATE_BY',
        'IF_SORT_ORDER'
    );

    public static function boot() {
        parent::boot();
        static::creating(function($post) {
            $post->IF_UPDATE_BY = CommonFunction::getUserId();
        });

        static::updating(function($post) {
            $post->IF_UPDATE_BY = CommonFunction::getUserId();
        });
    }

    /*     * ******************End of Model Class***************** */
}
