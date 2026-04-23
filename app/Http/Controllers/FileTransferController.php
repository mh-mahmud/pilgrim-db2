<?php

namespace App\Http\Controllers;

use App\Modules\Payment\Models\PdfFiles;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FileTransferController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param string $type
     * @param int $start_with
     * @param int $limit
     * @return \Illuminate\Http\Response
     */
    public function moveToPath($type = 'PDF', $start_with = 0, $limit =5)
    {
        switch($type) {
            case 'PDF' :
            case 'pdf' :
                $this->movePdfFiles($start_with,$limit);
                break;

        }

    }

    /**
     * @param $start_with
     * @param $limit
     */
    private function movePdfFiles($start_with, $limit)
    {
        $dir = Carbon::now()->format('Y/d').'/';
        $files = PdfFiles::where('is_moved', 0)->skip($start_with)->take($limit)->get(['id','file_name','details','pdf_generator_id']);
        $count = 0;
        foreach($files as $file):
            $file_name = $dir.$file->file_name;
            Storage::disk('local')->put($file_name, $file->details);
//            PdfFiles::where('id',$file->id)->update([
//                'storage_path' => $file_name,
//                'is_moved' => 1,
//                'details' => ''
//            ]);
            $count++;
//        echo Storage::disk('local')->toot();
//        dd(Storage::disk('local')->getDriver()->getAdapter()->getPathPrefix());
//        dd(Storage::disk('local')->getObject());
        endforeach;

        echo '<p><var>'.$count.'</var> files has been moved in: <var>'.$dir.'</var> directory in storage.</p>';

    }

}
