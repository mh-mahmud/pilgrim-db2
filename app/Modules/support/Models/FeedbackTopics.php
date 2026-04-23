<?php

namespace App\Modules\Support\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class FeedbackTopics extends Model {

    protected $table = 'feedback_topics';
    protected $fillable = array(
        'id',
        'name'
    );

/*End of model class*/
}