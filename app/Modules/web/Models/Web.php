<?php namespace App\Modules\Web\Models;

use Illuminate\Database\Eloquent\Model;

class Web extends Model {


    protected $table = 'pilgrims';
    protected $fillable = array(
        'group_id',
        'tracking_no',
        'identity',
        'full_name_bangla',
        'full_name_english',
        'father_name',
        'mother_name',
        'occupation',
        'birth_date',
        'mobile',
        'passport_no',
        'pass_type',
        'pass_issue_date',
        'pass_exp_date',
        'pass_issue_place',
        'pass_district',
        'pass_thana',
        'pass_village',
        'pass_post_code',
        'village_ward',
        'police_station',
        'district',
        'post_code',
        'per_village_ward',
        'per_police_station',
        'per_district',
        'per_post_code',
        'national_id',
        'birth_certificate',
        'gender',
        'marital_status',
        'user_type',
        'user_sub_type',
        'is_archived',
        'created_by',
        'updated_by',
        'is_govt',
        'sb_status_id',
        'sb_status_by',
        'payment_by',
        'payment_status',
        'serial_no',
        'group_payment_id',
        'dependent_id',
        'nationality2',
        'resident',
        'draft_data_validity',
    );


}
