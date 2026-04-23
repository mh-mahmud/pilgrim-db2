<?php

namespace App\Modules\Settings\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Agency extends Model {

    protected $table = 'agency';
    protected $fillable = array(
        'id',
        'name',
        'name_in_arabia',
        'license_no',
        'license_issue_date',
        'license_expire_date',
        'iata_no',
        'iata_issue_date',
        'iata_expired_date',
        'location',
        'agency_road',
        'post_box',
        'post_code',
        'email',
        'phone',
        'agency_fax',
        'agency_website',
        'monazzem_no',
        'no_of_pilgrims',
        'is_govt',
        'created_by',
        'updated_by',
    );

    public static function boot()
    {
        parent::boot();
        // Before update
        static::creating(function($post)
        {
            $post->created_by = CommonFunction::getUserId();
            $post->updated_by = CommonFunction::getUserId();
        });

        static::updating(function($post)
        {
            $post->updated_by = CommonFunction::getUserId();
        });

    }

}
