<?php

namespace App\Modules\Payment\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class PdfFiles extends Model {

    protected $table = 'pdf_files';
    protected $fillable = array(
        'id',
        'file_name',
        'file_path',
        'created_at',
        'pdf_generator_id',
        'details',
        'is_moved'
    );


    /*     * ********************** Model Class ends here *************************** */
}
