<?php

namespace App\Modules\RegistrationPayment\Models;

use App\Libraries\CommonFunction;
use Illuminate\Database\Eloquent\Model;

class PdfFilesReg extends Model {

    protected $table = 'pdf_files_reg';
    protected $fillable = [
        'file_name',
        'file_path',
        'details',
        'ref_id'
    ];


    /*     * ********************** Model Class ends here *************************** */
}
