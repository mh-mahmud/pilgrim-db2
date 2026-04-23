<?php

namespace App\Modules\Package\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class HajjPackages extends Model {

    protected $table = 'hajj_packages';
    protected $fillable = array(
        'id',
        'sessions_id',
        'agency_id',
        'caption',
        'duration',
        'package_amount',
        'package_value',
        'state',
        'is_archived',
        'flight_depart_bd',
        'flight_depart_sa',
        'flight_return_sa',
        'flight_return_bd',
        'meal',
        'meal_in_mina',
        'sacrifice',
        'fitra',
        'guide',
        'mecca_house_1',
        'mec1_location',
        'mec1_distance',
        'mec1_meal_br',
        'mec1_meal_lu',
        'mec1_meal_di',
        'mecca_house_2',
        'mec2_location',
        'mec2_distance',
        'mec2_meal_br',
        'mec2_meal_lu',
        'mec2_meal_di',
        'medina_house',
        'med_distance',
        'med_meal_br',
        'med_meal_lu',
        'med_meal_di',
        'other_facilities',
        'is_govt',
    );

    public static function boot() {
        parent::boot();
        static::creating(function($post) {
            $post->created_by = CommonFunction::getUserId();
            $post->updated_by = CommonFunction::getUserId();
        });

        static::updating(function($post) {
            $post->updated_by = CommonFunction::getUserId();
        });
    }

    /*     * ******************End of Model Class***************** */
}
