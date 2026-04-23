<?php

namespace App\Console\Commands;

use App\Modules\Payment\Models\PdfFiles;
use App\Modules\Payment\Models\PdfFilesReg;
use App\Modules\Payment\Models\PdfGenerator;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class FileTransfer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'file:transfer {limit}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'File storage for application files';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */



    public function handle()
    {
        $limit = $this->argument('limit');
        $this->transferToFTP('PdfFiles',$limit,'ftp');
        $this->transferToFTP('PdfFilesReg',$limit,'ftp');
    }


    private function transferToFTP($table='PdfFiles',$limit=10,$location='ftp')
    {
        $start_with = 0;
        $files = array();

        if($table == 'PdfFiles')
        {
            $files = PdfFiles::Join('pdf_generator', 'pdf_generator.id', '=', 'pdf_files.pdf_generator_id')
                ->where('is_moved', 0)
                ->where('pdf_generator.status',1)
                ->whereIn('pdf_generator.pdf_type',[2,4])
                ->skip($start_with)->take($limit)->orderBy('id','asc')
                ->get(['pdf_generator.pdf_type','pdf_generator.created_at','pdf_files.id','pdf_files.file_name','pdf_files.details','pdf_files.pdf_generator_id']);

        }
        else if($table == 'PdfFilesReg')
        {
            $files = PdfFilesReg::Join('pdf_generator', 'pdf_generator.id', '=', 'pdf_files_reg.pdf_generator_id')
                ->where('is_moved', 0)
                ->where('pdf_generator.status',1)
                ->whereIn('pdf_generator.pdf_type',[6,8])
                ->skip($start_with)->take($limit)->orderBy('id','asc')
                ->get(['pdf_generator.pdf_type','pdf_generator.created_at','pdf_files_reg.id','pdf_files_reg.file_name','pdf_files_reg.details','pdf_files_reg.pdf_generator_id']);

        }


        if($files)
        {
            foreach($files as $file)
            {
                $dest_folder1 = date('Y',strtotime($file->created_at));
                $dest_folder2 = date('md',strtotime($file->created_at));

                if(!$file->details)
                {
                    continue;
                }

                if($file->pdf_type == 2)
                {
                    $dir = 'pre_reg/vouvher/'.$dest_folder1.'/'.$dest_folder2.'/';
                }
                else if($file->pdf_type == 4)
                {
                    $dir = 'pre_reg/certificate/'.$dest_folder1.'/'.$dest_folder2.'/';
                }
                else if($file->pdf_type == 6)
                {
                    $dir = 'reg/vouvher/'.$dest_folder1.'/'.$dest_folder2.'/';
                }
                else if($file->pdf_type == 8)
                {
                    $dir = 'reg/certificate/'.$dest_folder1.'/'.$dest_folder2.'/';
                }
                else
                {
                    continue;
                }
                try
                {
                    DB::beginTransaction();

                    $file_name = $dir.$file->file_name;
                    Storage::disk($location)->put($file_name, $file->details);

                    if($table == 'PdfFiles')
                    {
                        PdfFiles::where('id',$file->id)->update([
                            'is_moved' => 1,
                            'file_path' => $file_name,
                            'details' => ''
                        ]);
                    }
                    else if($table == 'PdfFilesReg')
                    {
                        PdfFilesReg::where('id',$file->id)->update([
                            'is_moved' => 1,
                            'file_path' => $file_name,
                            'details' => ''
                        ]);
                    }

                    PdfGenerator::where('id',$file->pdf_generator_id)->update([
                        'file_path' => $file_name,
                    ]);

                    DB::commit();
                }
                catch (\Exception $e)
                {
                    DB::rollback();
                    #dd($e->getMessage());
                }
            }
        }
    }
}
