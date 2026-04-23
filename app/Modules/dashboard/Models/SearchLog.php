<?php namespace App\Modules\Dashboard\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Request;

class SearchLog extends Model {

    protected $table = 'search_log';


    public static function newLog($needle, $source, $is_found, Request $request)
    {
        $a = SearchLog::insert([
            'source_page' => $source,
            'needle' => $needle,
            'ip' => $request->ip(),
            'is_found' => $is_found,
            'created_at' => Carbon::now()
        ]);
        return $a;
    }
/********************End of Model Class*****************/
}
