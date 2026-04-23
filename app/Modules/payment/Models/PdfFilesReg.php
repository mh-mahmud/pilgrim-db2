<?php

namespace App\Modules\Payment\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class PdfFilesReg extends Model {

    protected $table = 'pdf_files_reg';
    protected $fillable = array(
        'id',
        'file_name',
        'file_path',
        'created_at',
        'updated_at',
        'pdf_generator_id',
        'details',
        'is_moved'
    );


    /*     * ********************** Model Class ends here *************************** */
}
