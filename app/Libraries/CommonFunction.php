<?php

namespace App\Libraries;

use App\AuditLog;
use App\Modules\Files\Controllers\FilesController;
use App\Modules\Files\Models\ImgAuthFile;
use App\Modules\Files\Models\ImgBCertificate;
use App\Modules\Files\Models\ImgPilgrim;
use App\Modules\Files\Models\ImgUserProfile;
use App\Modules\Group\Models\Group;
use App\Modules\Payment\Models\BankBranch;
use App\Modules\Payment\Models\PdfFiles;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Registration\Models\Registration;
use App\Modules\RegistrationVoucher\Models\PdfGenerator;
use App\Modules\Settings\Models\Configuration;
use App\Modules\Settings\Models\AgencyListing;
use App\Modules\Users\Models\SbDistricts;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;
use App\Modules\Users\Models\UserTypes;
use App\Modules\Pilgrim\Models\Occupation;

class CommonFunction
{

    /**
     * @param Carbon|string $updated_at
     * @param string $updated_by
     * @return string
     * @internal param $Users->id /string $updated_by
     */
    public static function showAuditLog($updated_at = '', $updated_by = '')
    {
        try {
            $update_was = 'Unknown';
            if ($updated_at && $updated_at > '0') {
                $update_was = Carbon::createFromFormat('Y-m-d H:i:s', $updated_at)->diffForHumans();
            }

            $user_name = 'Unknown';
            if ($updated_by) {
                $name = User::where('id', $updated_by)->first();
                if ($name) {
                    $user_name = $name->user_full_name;
                }
            }
            return '<span class="help-block">Last updated : <i>' . $update_was . '</i> by <b>' . $user_name . '</b></span>';
        } catch (\Exception $e) {
            if (env('APP_DEBUG')) {
                dd($e);
            } else {
                return 'Some errors occurred (code:790)';
            }
        }
    }

    public static function updatedOn($updated_at = '')
    {
        try {
            $update_was = '';
            if ($updated_at && $updated_at > '0') {
                $update_was = Carbon::createFromFormat('Y-m-d H:i:s', $updated_at)->diffForHumans();
            }
            return $update_was;
        } catch (\Exception $e) {
            if (env('APP_DEBUG')) {
                dd($e);
            } else {
                return 'Some errors occurred (code:791)';
            }
        }
    }

    public static function updatedBy($updated_by = '')
    {
        $user_name = 'Unknown';
        if ($updated_by) {
            $name = User::find($updated_by);
            if ($name) {
                $user_name = $name->user_full_name;
            }
        }
        return $user_name;
    }

    public static function getUserId()
    {

        if (Auth::user()) {
            return Auth::user()->id;
        } else {
            return 0;
        }
    }

    public static function getUserTypeWithZero()
    {

        if (Auth::user()) {
            return Auth::user()->user_type;
        } else {
            return 0;
        }
    }

    public static function getUserSubTypeWithZero()
    {

        if (Auth::user()) {
            return Auth::user()->user_sub_type;
        } else {
            return 0;
        }
    }

    public static function getUserType()
    {

        if (Auth::user()) {
            return Auth::user()->user_type;
        } else {
            // return 1;
            dd('Invalid User Type');
        }
    }

    public static function getUserStatus()
    {

        if (Auth::user()) {
            return Auth::user()->user_status;
        } else {
            // return 1;
            dd('Invalid User Type');
        }
    }

    public static function convertUTF8($string)
    {
//        $string = 'u0986u09a8u09c7u09beu09dfu09beu09b0 u09b9u09c7u09beu09b8u09beu0987u09a8';
        $string = preg_replace('/u([0-9a-fA-F]+)/', '&#x$1;', $string);
        return html_entity_decode($string, ENT_COMPAT, 'UTF-8');
    }

    public static function showDate($updated_at = '')
    {
        try {
            $update_was = 'N/A';
            if ($updated_at && $updated_at > '0' && $updated_at != '0000-00-00 00:00:00') {
                $update_was = Carbon::createFromFormat('Y-m-d H:i:s', $updated_at)->diffForHumans();
            }
            return '<span class="help-block"><i>' . $update_was . '</i></span>';
        } catch (\Exception $e) {
            if (env('APP_DEBUG')) {
                dd($e);
            } else {
                return 'Some errors occurred (code:792)';
            }
        }
    }

    public static function checkUpdate($model, $id, $updated_at)
    {
        if ($model::where('updated_at', $updated_at)->find($id)) {
            return true;
        } else {
            return false;
        }
    }

    /* This function determines if an user is an admin or sub-admin
     * Based On User Type
     *  */

    public static function isAdmin()
    {
        $user_type = Auth::user()->user_type;
        /*
         * 1_101 for System Admin
         * 10_412 for UDC ADmin
         * 11x422 for Bank Admin
         * 12x431 for Haj Agency Admin
         * 13_415 for IF Admin
         * 3x301 for Hajj Office Admin
         * 5_506 for UNO Admin
         * 10x411 for DC Office Admin
         * 7x712 for SB Admin
         */
        if ($user_type == '1x101' || $user_type == '2x201' || $user_type == '10x411' || $user_type == '3x304' || $user_type == '12x431' || $user_type == '11x422' || $user_type == '7x712' || $user_type == '4x401') {
            return true;
        } else {
            return false;
        }
    }

    public static function isSB()
    {
        $user_type = Auth::user()->user_type;
        /*
         * 7_711 for SB Admin
         * 7_712 for SB Field (SB)
         * 7_713 for SB Field Investigator (SB)
         */
        if ($user_type == '7x712' || $user_type == '7x713') {
            return true;
        } else {
            return false;
        }
    }

    public static function isDistrictSB($userId = null, $districtId = null)
    {

        $getDistricts = SbDistricts::where('user_id', $userId)
            ->get();
        foreach ($getDistricts as $district) {
            if ($district->district_id == $districtId) {
                return true;
            }
        }
        return false;
    }

    public static function isBank()
    {
        $user_type = Auth::user()->user_type;
        if ($user_type == '11x421' || $user_type == '11x422') {
            return true;
        } else {
            return false;
        }
    }

    public static function changeDateFormat($datePicker, $mysql = false, $with_time = false)
    {
        try {
            if ($mysql) {
                if ($with_time) {
                    return Carbon::createFromFormat('Y-m-d H:i:s', $datePicker)->format('d-M-Y');
                } else {
                    return Carbon::createFromFormat('d-M-Y', $datePicker)->format('Y-m-d');
                }
            } else {
                return Carbon::createFromFormat('Y-m-d', $datePicker)->format('d-M-Y');
            }
        } catch (\Exception $e) {
            if (env('APP_DEBUG')) {
                dd($e);
            } else {
                return $datePicker; //'Some errors occurred (code:793)';
            }
        }
    }

    public static function age($birthDate)
    {
        try {
            $year = '';
            if ($birthDate) {
                $year = Carbon::createFromFormat('Y-m-d', $birthDate)->diff(Carbon::now())->format('%y years, %m months and %d days');
            }
            return $year;
        } catch (\Exception $e) {
            if (env('APP_DEBUG')) {
                dd($e);
            } else {
                return 'Some errors occurred (code:794)';
            }
        }
    }

    public static function getFieldName($id, $field, $search, $table)
    {
        try {
            if ($id == NULL || $id == '') {
                return '';
            } else {
                return DB::table($table)->where($field, $id)->pluck($search);
            }
        } catch (\Exception $e) {
            if (env('APP_DEBUG')) {
                dd($e);
            } else {
                return 'Some errors occurred (code:795)';
            }
        }
    }

    public static function getPicture($type, $ref_id, $is_hmis = false)
    {
        if ($is_hmis) {
            $pic = DB::table(env('HMIS_DB') . '.hmis_pilgrim_img')->where(['pilgrim_id' => $ref_id])->first(['details']);
            if ($pic)
                return $pic->details;
            return '';
        }
        $files = new FilesController();
        $img_data = $files->getFile(['type' => $type, 'ref_id' => $ref_id]);
        $json_data = json_decode($img_data->getContent());
        if ($json_data->responseCode == 1) {
            $base64 = $json_data->data;
        } else {
            $path = 'assets/images/no_image.png';
            if($type=='user'){
                $path = 'default_profile_picture.jpeg';
            }
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        return $base64;
    }

    public static function getResourcePath($pdf_type = 0, $ref_id = 0, $pdf_generator_id = 0)
    {
        $pdf_base_path = Configuration::where('caption', 'PDF_BASE_PATH')->pluck('value');
        if ($pdf_generator_id == 0) {
            $condition = ['pdf_type' => $pdf_type, 'ref_id' => $ref_id];
        } else {
            $condition = ['id' => $pdf_generator_id];
        }
        $pdf_info = PdfGenerator::where($condition);
        if ($pdf_info->count() >= 1) {
            $pdf_info = $pdf_info->first();
            if ($pdf_info->file_path != NULL) {
                return $pdf_base_path . $pdf_info->file_path;
            } else {
                // Get file form files
                $pdf_file = PdfFiles::where('pdf_generator_id', $pdf_info->id)->first();
                if ($pdf_file != null) {
                    return $pdf_base_path . $pdf_file->file_path;
                }
            }
        }
        return false;

    }

    public static function convert2Bangla($eng_number)
    {
        $eng = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];
        $ban = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return str_replace($eng, $ban, $eng_number);
    }

    public static function convert2English($ban_number)
    {
        $eng = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];
        $ban = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return str_replace($ban, $eng, $ban_number);
    }

    public static function generateTrackingID($prefix, $id)
    {
        $prefix = strtoupper($prefix);
        $str = $id . date('Y') . mt_rand(0, 9);
        if ($prefix == 'M' || $prefix == 'N') {
            if (strlen($str) > 12) {
                $str = substr($str, strlen($str) - 12);
            }
        } elseif ($prefix == 'G') {
            if (strlen($str) > 10) {
                $str = substr($str, strlen($str) - 10);
            }
        } elseif ($prefix == 'T') {
            if (strlen($str) > 12) {
                $str = substr($str, strlen($str) - 12);
            }
        } else {
            if (strlen($str) > 14) {
                $str = substr($str, strlen($str) - 14);
            }
        }
        return $prefix . dechex($str);
    }

    /** Created by Monir */
    public static function payMode()
    {
        $payMode = Configuration::where('caption', 'SINGLE_PAYMENT')->first();
        if ($payMode->value) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @return bool
     */
    public static function passportMode()
    {
        $passportMode = Configuration::where('caption', 'PASSPORT_REQUIRED')->first();
        if ($passportMode->value == '1') {
            return true;
        } else {
            return false;
        }
    }
    /**
     * @return bool
     */
    public static function checkTransferModePeriod()
    {
        $transferConfig = Configuration::where('caption', 'TRANSFER_MODE_PERIOD')->first();
        if ($transferConfig->value == '1' && (date('Y-m-d H:i:s') >= $transferConfig->value2) && (date('Y-m-d H:i:s') <= $transferConfig->value3)) {
            return true;
        }else {
            Session::flash('error', 'Transfer mode off or date expired, Please contact with system admin. (code:CF620)');
            return false;
        }
    }

    public static function is_entryRestricted($management = 'Private')
    {
        $start = (new Carbon('now'))->hour(0)->minute(0)->second(0);
        $end = (new Carbon('now'))->hour(23)->minute(59)->second(59);
        $todayEntry = Pilgrim::whereBetween('created_at', [$start, $end])->where(['is_archived' => 0, 'created_by' => Auth::user()->id])->count();
        $userMaxEntry = Configuration::where('caption', 'PER_USER_PER_DAY_MAX_ENTRY')->pluck('value');
        if ($todayEntry >= $userMaxEntry) {
            Session::flash('error', 'Your per-day pilgrim entry quota is: ' . $userMaxEntry . ' has been finished, Please try again tomorrow.(code:CF008)');
            return true;
        }
        if ($management == 'Private') {
            if (Configuration::where('caption', 'PRIVATE_DATA_ENTRY_MODE')->pluck('value') != 1) {
                Session::flash('error', 'Private pilgrim entry is not allowed, Please follow the news in Haj website. (code:CF009)');
                return true;
            }
            //commented code cause of has a chance of incorrect record select

//            $todayAgencyEntry = Pilgrim::where('is_archived',0)
//            ->Where(function($query)
//            {
//                $query->orWhere('user_type',Auth::user()->user_type)
//                    ->orWhere('user_sub_type',Auth::user()->user_sub_type);
//            })->count();


            //next code which is required to implement.

            $users_type = Auth::user()->user_type;
            $type = explode('x', $users_type);

            $todayAgencyEntry = Pilgrim::where('is_archived', 0)
                ->Where(function ($query) use ($type) {
                    if ($type[0] == '12') { // 10 is for DC User/UNO/UDC
                        $query->where('pilgrims.user_type', '12x431');
                        $query->orWhere('pilgrims.user_type', '12x432');
                    } else {
                        $query->where('pilgrims.user_type', Auth::user()->user_type);
                    }
                })
                ->where('pilgrims.user_sub_type', Auth::user()->user_sub_type)
                ->where('pilgrims.reg_payment_status', '=', 0)
                ->count();

            $agencyMaxEntry = Configuration::where('caption', 'PER_PRIVATE_AGENCY_MAX_ENTRY')->pluck('value');
            if ($todayAgencyEntry >= $agencyMaxEntry) {
                Session::flash('error', 'Agency pilgrim entry quota is: ' . $agencyMaxEntry . '(' . $todayAgencyEntry . ')' . 'has been finished, Please try again tomorrow.(code:CF010)');
                return true;
            }
            $mode = Configuration::where('caption', 'PRE_REG_PRIVATE_PERIOD')->first();
        } elseif ($management == 'Government') {
            if (Configuration::where('caption', 'GOVT_DATA_ENTRY_MODE')->pluck('value') != 1) {
                Session::flash('error', 'Government pilgrim entry is not allowed, Please follow the news in Haj website. (code:CF011)');
                return true;
            }
                $mode = Configuration::where('caption', 'PRE_REG_GOVT_PERIOD')->first();
        } else {
            Session::flash('error', 'Invalid Management ' . $management . '  (code:CF012)');
            return true;
        }
        $quota = Pilgrim::where(['is_govt' => $management, 'is_archived' => 0])
            ->whereIn('payment_status', [11, 12])
            ->count();
        if ($mode) {
            if ((date('Y-m-d H:i:s') >= $mode->value) && (date('Y-m-d H:i:s') <= $mode->value2) && ($quota < $mode->value3)) {
                return false; //no restriction for entry only...
            } else {
                Session::flash('error', "Total Pilgrim Quota $mode->value3 , already registered or payment in-process is $quota or Date expired ($mode->value - $mode->value2), Please contact your system admin. (code:CF013)");
                return true;
            }
        }
        Session::flash('error', 'Total Pilgrim Quota is over or Date expired, Please contact your system admin. (code:CF099)');
        return true;
    }

    public static function getImageConfig($type)
    {
        extract(CommonFunction::getImageDocConfig());
        $config = Configuration::where('caption', $type)->pluck('details');
//        $reportHelper = new ReportHelper();
//        [File Format: *.jpg / *.png Dimension: {$height}x{$width}px File size($filesize)KB]
        if ($type == 'IMAGE_SIZE') {
            $data['width'] = ($IMAGE_WIDTH - ($IMAGE_WIDTH * $IMAGE_DIMENSION_PERCENT) / 100) . '-' . ($IMAGE_WIDTH + ($IMAGE_WIDTH * $IMAGE_DIMENSION_PERCENT) / 100);
            $data['height'] = ($IMAGE_HEIGHT - ($IMAGE_HEIGHT * $IMAGE_DIMENSION_PERCENT) / 100) . '-' . ($IMAGE_HEIGHT + ($IMAGE_HEIGHT * $IMAGE_DIMENSION_PERCENT) / 100);
            $data['variation'] = $IMAGE_DIMENSION_PERCENT;
            $data['filesize'] = $IMAGE_SIZE;
        } elseif ($type == 'DOC_IMAGE_SIZE') {
            $data['width'] = ($DOC_WIDTH - ($DOC_WIDTH * $IMAGE_DIMENSION_PERCENT) / 100) . '-' . ($DOC_WIDTH + ($DOC_WIDTH * $IMAGE_DIMENSION_PERCENT) / 100);
            $data['height'] = ($DOC_HEIGHT - ($DOC_HEIGHT * $IMAGE_DIMENSION_PERCENT) / 100) . '-' . ($DOC_HEIGHT + ($DOC_HEIGHT * $IMAGE_DIMENSION_PERCENT) / 100);
            $data['variation'] = $DOC_DIMENSION_PERCENT;
            $data['filesize'] = $DOC_SIZE;
        }
        $string = self::ConvParaEx($config, $data);
        return $string;
    }

    public static function deletePilgrim($pilgrim = false)
    {
        $ifLeader = Group::where(array('leader_id' => $pilgrim))->first();
        if (empty($ifLeader)) {
            $pilgrimRecord = Pilgrim::where(array('id' => $pilgrim, 'created_by' => Auth::user()->id, 'payment_status' => ' <10', 'group_payment_id' => '0'))->first();
            if ($pilgrimRecord) {

                if (ACL::getAccsessRight('pilgrim', 'D'))
                    return ' <a href="' . url('pilgrim/remove-pilgrim/' . Encryption::encodeId($pilgrim)) . '" onclick="return confirm(\'Are you sure to archive this pilgrim ?\');" class="btn btn-bg btn-danger pull-right" style="margin:0px 5px;"><i class="fa fa-trash-o"></i> Delete</a>';
                else
                    return '';
            } else {
                return false;
            }
        }
    }

    public static function validateMobileNumber($mobile_no)
    {
        $mobile_validation_err = '';
        $first_digit = substr($mobile_no, 0, 1);
        $first_two_digit = substr($mobile_no, 0, 2);
        $first_four_digit = substr($mobile_no, 0, 5);
        // if first two digit is 01
        if (strlen($mobile_no) < 11) {
            $mobile_validation_err = 'Mobile number should be minimum 11 digit';
        } elseif ($first_two_digit == '01') {
            if (strlen($mobile_no) != 11) {
                $mobile_validation_err = 'Mobile number should be 11 digit';
            }
        } // if first two digit is +880
        else if ($first_four_digit == '+8801') {
            if (strlen($mobile_no) != 14) {
                $mobile_validation_err = 'Mobile number should be 14 digit';
            }
        } // if first digit is only
        else if ($first_digit == '+') {
            // Mobile number will be ok
        } else {
            $mobile_validation_err = 'Please enter valid Mobile number';
        }

        if (strlen($mobile_validation_err) > 0) {
            return $mobile_validation_err;
        } else {
            return 'ok';
        }
    }

    public static function getImageDocConfig()
    {
        $config = array();
        $config['IMAGE_DIMENSION'] = Configuration::where('caption', 'IMAGE_SIZE')->pluck('value');
        $config['IMAGE_SIZE'] = Configuration::where('caption', 'IMAGE_SIZE')->pluck('value2');

        // Image size
        $split_img_size = explode('-', $config['IMAGE_SIZE']);
        $config['IMAGE_MIN_SIZE'] = $split_img_size[0];
        $config['IMAGE_MAX_SIZE'] = $split_img_size[1];

        // image dimension
        $split_img_dimension = explode('x', $config['IMAGE_DIMENSION']);
        $split_img_variation = explode('~', $split_img_dimension[1]);
        $config['IMAGE_WIDTH'] = $split_img_dimension[0];
        $config['IMAGE_HEIGHT'] = $split_img_variation[0];
        $config['IMAGE_DIMENSION_PERCENT'] = $split_img_variation[1];

        //image max/min width and height
        $config['IMAGE_MIN_WIDTH'] = $split_img_dimension[0] - (($split_img_dimension[0] * $split_img_variation[1]) / 100);
        $config['IMAGE_MAX_WIDTH'] = $split_img_dimension[0] + (($split_img_dimension[0] * $split_img_variation[1]) / 100);

        $config['IMAGE_MIN_HEIGHT'] = $split_img_variation[0] - (($split_img_variation[0] * $split_img_variation[1]) / 100);
        $config['IMAGE_MAX_HEIGHT'] = $split_img_variation[0] + (($split_img_variation[0] * $split_img_variation[1]) / 100);

        //========================= image config end =====================
        // for doc file
        $config['DOC_DIMENSION'] = Configuration::where('caption', 'DOC_IMAGE_SIZE')->pluck('value');
        $config['DOC_SIZE'] = Configuration::where('caption', 'DOC_IMAGE_SIZE')->pluck('value2');

        // Doc size
        $split_doc_size = explode('-', $config['DOC_SIZE']);
        $config['DOC_MIN_SIZE'] = $split_doc_size[0];
        $config['DOC_MAX_SIZE'] = $split_doc_size[1];

        // doc dimension
        $split_doc_dimension = explode('x', $config['DOC_DIMENSION']);
        $split_doc_variation = explode('~', $split_doc_dimension[1]);
        $config['DOC_WIDTH'] = $split_doc_dimension[0];
        $config['DOC_HEIGHT'] = $split_doc_variation[0];
        $config['DOC_DIMENSION_PERCENT'] = $split_doc_variation[1];

        //doc max/min width and height
        $config['DOC_MIN_WIDTH'] = $split_doc_dimension[0] - (($split_doc_dimension[0] * $split_doc_variation[1]) / 100);
        $config['DOC_MAX_WIDTH'] = $split_doc_dimension[0] + (($split_doc_dimension[0] * $split_doc_variation[1]) / 100);

        $config['DOC_MIN_HEIGHT'] = $split_doc_variation[0] - (($split_doc_variation[0] * $split_doc_variation[1]) / 100);
        $config['DOC_MAX_HEIGHT'] = $split_doc_variation[0] + (($split_doc_variation[0] * $split_doc_variation[1]) / 100);

        return $config;
    }

    static function getName4SMS($name)
    {
        if (strlen($name) > 15) {
            $names = explode(' ', $name);
            if (count($names) > 2) {
                $name = $names[0] . ' ' . $names[1];
            }
        }
        if (strlen($name) > 15) {
            $name = substr($name, 0, 14) . '.';
        }
        return $name;
    }

    public static function createAuditLog($module, $request, $id = '')
    {
        $data = $request->all();
        if ($id) {
            $data['id'] = $id;
        }
        try {
            unset($data['_token']);
            unset($data['_method']);
            unset($data['selected_file']);
            unset($data['TOKEN_NO']);
        } catch (\Exception $e) {
            echo 'Something wrong for audit log';
        }
        $details = json_encode($data);
        try {
            $sessionID = AuditLog::create([
                'remote_ip' => $request->ip(),
                'module' => $module,
                'details' => $details
            ]);
        } catch (\Exception $e) {
            echo 'Something wrong for audit log';
        }
    }

    public static function getNotice($flag = 0)
    {
        if ($flag == 1) {
            $list = DB::select(DB::raw("SELECT date_format(updated_at,'%d %M, %Y') `Date`,heading,details,importance,id, case when importance='Top' then 1 else 0 end Priority FROM notice where status='public' or status='private' order by Priority desc, updated_at desc LIMIT 10"));
        } else {
            $list = DB::select(DB::raw("SELECT date_format(updated_at,'%d %M, %Y') `Date`,heading,details,importance,id, case when importance='Top' then 1 else 0 end Priority FROM notice where status='public' order by Priority desc, updated_at desc LIMIT 10"));
        }
        return $list;
    }

    public static function buildSQLRange($range, $field, $max_range = 2001)
    {
        $cond = '';
        $ranges = explode(',', trim($range));
        $ins = '';
        for ($i = 0; $i < count($ranges); $i++) {
            $betw = explode('-', $ranges[$i]);
            if (count($betw) == 2) {
                if ($betw[1] - $betw[0] > 0 && $betw[1] - $betw[0] < $max_range) {
                    $cond .= (strlen($cond) > 0 ? " OR $field BETWEEN " : " $field BETWEEN ") . $betw[0] . ' AND ' . $betw[1];
                }
            } else {
                $ins .= (strlen($ins) > 0 ? ',' : '') . $ranges[$i];
            }
        }
        if (strlen($ins) > 0) {
            $cond .= (strlen($cond) > 0 ? " OR $field IN(" : " $field IN(") . $ins . ')';
        }
        return trim($cond);
    }

    public static function check_agency_reg_ability()
    {
        $active_season = \Session::get('active_session');
        $count = AgencyListing::
        where('hajj_session_id', $active_season)
            ->where('agency_id', Auth::user()->user_sub_type)
            ->count();
        return $count != 0;
    }

    /**
     * Checking is pilgrim editable
     * @param $tracking_no
     */
    public static function is_pilgrim_editable($pilgrim_id = '')
    {
        $count = Registration::where('id', $pilgrim_id)->where('reg_voucher_id', 0)->count();
        if ($count == 1) {
            return true;
        } else {
            return false;
        }
    }

    public static function checkUserBranch()
    {
        $userBankBranchInfo = BankBranch::where('bank_id', Auth::user()->user_sub_type)
            ->where(function($query)
            {
                $query->where('code', Auth::user()->code)
                    ->orWhere('id', Auth::user()->bank_branch_id);
            })
            ->first();
        if ($userBankBranchInfo) {
            return true;
        } else {
            return false;
        }
    }

    public static function showErrorPublic($param, $msg = 'Sorry! Something went wrong!')
    {
        $j = strpos($param, '(SQL:');
        if ($j > 15) {
            $param = substr($param, 8, $j - 9);
        } else {
            //
        }
        return $msg . $param;
    }

    public static function maxAgencyUser()
    {
        $max = Configuration::where('caption', 'MAX_AGENCY_USER')->pluck('value');
        return $max != null ? $max : 1;
    }

    public static function canGoInHMIS()
    {
        $can_hmis_login = UserTypes::where('id', Auth::user()->user_type)->pluck('hmis_login');
        if ($can_hmis_login == 1) {
            $userType = explode('x', Auth::user()->user_type);
            if ($userType[0] == '12') {
                if (self::check_agency_reg_ability()) {
                    return true;
                } else {
                    return false;
                }
            } else {
                return true;
            }

        } else {
            return false;
        }
    }

//   ConvParaEx function imported from Report Helper Libraries
    public static function ConvParaEx($sql, $data, $sm = '{$', $em = '}', $optional = false)
    {
        $sql = ' ' . $sql;
        $start = strpos($sql, $sm);
        $i = 0;
        while ($start > 0) {
            if ($i++ > 20) {
                return $sql;
            }
            $end = strpos($sql, $em, $start);
            if ($end > $start) {
                $filed = substr($sql, $start + 2, $end - $start - 2);
                if (strtolower(substr($filed, 0, 8)) == 'optional') {
                    $optionalCond = self::ConvParaEx(substr($filed, 9), $data, '[$', ']', true);
                    $sql = substr($sql, 0, $start) . $optionalCond . substr($sql, $end + 1);
                } else {
                    $inputData = self::getData($filed, $data, substr($sql, 0, $start));
                    if ($optional && (($inputData == '') || ($inputData == "''"))) {
                        $sql = '';
                        break;
                    } else {
                        $sql = substr($sql, 0, $start) . $inputData . substr($sql, $end + 1);
                    }
                }
            }
            $start = strpos($sql, $sm);
        }
        return trim($sql);
    }

    public static function getData($filed, $data, $prefix = null)
    {
        $filedKey = explode('|', $filed);
        $val = trim($data[$filedKey[0]]);
        if (!is_numeric($val)) {
            if ($prefix) {
                $prefix = strtoupper(trim($prefix));
                if (substr($prefix, strlen($prefix) - 3) == 'IN(') {
                    $vals = explode(',', $val);
                    $val = '';
                    for ($i = 0; $i < count($vals); $i++) {
                        if (is_numeric($vals[$i])) {
                            $val .= (strlen($val) > 0 ? ',' : '') . $vals[$i];
                        } else {
                            $val .= (strlen($val) > 0 ? ',' : '') . "'" . $vals[$i] . "'";
                        }
                    }
                } elseif (!(substr($prefix, strlen($prefix) - 1) == "'" || substr($prefix, strlen($prefix) - 1) == "%")) {
                    $val = "'" . $val . "'";
                }
            }
        }
        if ($val == '') $val = "''";
        return $val;
    }

    public static function report_gen($id, $data, $report_title, $link = '', $heading = '')
    {
        $dataTablePara = '';
        $showaction = false;
        $cols = array();
        $count = 0;
        if ($link) {
            $json_data = json_decode($link);
            if (!empty($json_data)) {
                foreach ($json_data as $jrow) {
                    if ($jrow->type == 'link') {
                        $showaction = true;
                    } else if ($jrow->type == 'dataTable') {
                        $dataTablePara = $jrow->properties;
                    } else if ($jrow->type == 'column') {
                        $cols[$jrow->ID]['caption'] = $jrow->caption;
                        $cols[$jrow->ID]['style'] = $jrow->style;
                    } else {
                        $showaction = true;
                    }
                }
            }
        }
        ?>
        <div class="graph_box">
            <?php if ($heading) { ?>
                <div class="report_heading">
                    <div><?php echo $heading; ?></div>
                </div>
            <?php } ?>
            <?php if (count($data) > 0) { ?>
                <table id="report_data" class="table-rpt-border table table-responsive table-condensed">
                    <thead>
                    <tr>
                        <?php
                        foreach ($data[0] as $key => $value) {
                            echo '<th';
                            if (isset($cols[$key]['style']))
                                echo ' style="' . $cols[$key]['style'] . '"';
                            echo '>';
                            echo isset($cols[$key]['caption']) ? $cols[$key]['caption'] : $key;
                            echo '</th>';
                        }
                        if ($showaction) {
                            echo '<th>Action</th>';
                        }
                        ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sl = 0;
                    foreach ($data as $row):
                        $rowdata = array();
                        if ($sl % 2 == 0) {
                            $row_bg_color = 'style="background-color:#FAFAFA"';
                        } else {
                            $row_bg_color = 'style=""';
                        }
                        if ($count >= 250) {
                            echo '<tfoot><tr><td colspan="5"><b>Showing ' . 250 . ' rows out of total ' . count($data) . '! Please export as CSV to show all data.</b></td></tr></tfoot>';
                            break;
                        }
                        $count++;
                        ?>
                        <tr <?php echo $row_bg_color; ?>>
                            <?php
                            foreach ($row as $key => $field_value):
                                //echo '<td>';
                                $td_align = is_numeric($field_value) ? 'text-align:center;' : '';
                                echo '<td';
                                if (isset($cols[$key]['style']))
                                    echo ' style="' . $cols[$key]['style'] . ';"';
                                echo '>';
                                echo formatTDValue($field_value);
//                                if (is_numeric($field_value)) {
//                                    echo '<span style="text-align:center;width:100%;float: left;">' . $field_value . '&nbsp;</span>';
//                                } else {
//                                    echo $field_value . '&nbsp;';
//                                }
                                echo '</td>';
                                if ($link) {
                                    $rowdata[$key] = $field_value;
                                }
                            endforeach;
                            if ($showaction) {
                                echo '<td>';
                                foreach ($json_data as $jrow) {
                                    if ($jrow->type == 'link') {
                                        $rowdata['baseurl'] = base_url();
                                        echo '<a href="' . ConvPara($jrow->url, $rowdata) . '">' . $jrow->caption . '</a>&nbsp;';
                                    } else if ($jrow->type == 'dataTable') {

                                    } else {
                                        print_r($jrow);
                                    }
                                }
                                echo '</td>';
                            }
                            ?>
                        </tr>
                        <?php
                        $sl++;
                    endforeach;
                    if ($count <= 250) {
                        echo '<tfoot><tr><td colspan="5">Showing ' . $count . ' rows out of total ' . count($data) . ' Records</td></tr></tfoot>';
                    } ?>
                    </tbody>
                </table>

            <?php
            } else {
                echo '<h4 style="text-align: center;color: gray">Data Not Found!</h4>';
            }
            ?>
        </div>

        <?php
        return $count;
    }

    public static function firstTimeAddressChangeUserType()
    {
        return array(10, 12);
    }

    /*
     * 2x202 for IT Help Desk
     * 4x401 for Govt. Haj Office Admin
     * 2x203 for Call Center
     */
    public static function trainingAdmin()
    {
        return ['2x202','2x203','4x401'];
    }

    public static function agencyUser()
    {
        return ['12x431','12x432']; //Hajj Agency admin & user
    }

    public static function bankUser()
    {
        return ['11x421','11x422']; // Bank Admin and User
    }

    public static function getOccupation($occupation='',$is_bangla=false)
    {
        if (is_numeric($occupation))
        {
            $obj = Occupation::where('id',$occupation)->first(['name','name_ban']);
            return $is_bangla ? $obj->name_ban : $obj->name;
        }
        else
        {
            return $occupation;
        }
    }

    /*     * ****************************End of Class***************************** */
}
