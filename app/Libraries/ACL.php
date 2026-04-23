<?php

namespace App\Libraries;

use App\Modules\Payment\Models\BankBranch;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Settings\Models\Agency;
use App\Modules\Settings\Models\Bank;
use App\Modules\Users\Models\UserLogs;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ACL {

    public static function db_reconnect() {
        if (Session::get('DB_MODE') == 'PRODUCTION') {
            //    DB::purge('mysql-main');
//        DB::setDefaultConnection('mysql-main');
            // DB::setDefaultConnection(Session::get('mysql_access'));
        }
    }

    public static function hasUserModificationRight($user_type, $right, $id) {
        try {
            if (($user_type == '1x101') || ($right != 'E' && $user_type != '1x101'))
                return true;

            $user = User::select('user_type', 'user_sub_type', 'district')->findOrFail($id);
            switch ($user_type) {
                case '10x411': // for DC, UNO, IFA, UDC
                    if (($user->district == Auth::user()->district) && ($user->user_type == '10x411' || $user->user_type == '10x412' || $user->user_type == '10x413' || $user->user_type == '10x414'))
                        return true;
                    break;
                case '11x422': // for Bank Admin and user
                    if (($user->user_sub_type == Auth::user()->user_sub_type) && ($user->user_type == '11x421' || $user->user_type == '11x422'))
                        return true;
                    break;
                case '12x431': // for Agency Admin and user
                    if (($user->user_sub_type == Auth::user()->user_sub_type) && ($user->user_type == '12x431' || $user->user_type == '12x432'))
                        return true;
                    break;
                case '7x712':// for SB admin & user
                    if ($user->user_type == '7x711' || $user->user_type == '7x712' || $user->user_type == '7x713')
                        return true;
                    break;
                case '3x304':// for HABB Admin can edit only Agency user.
                    if ($user->user_type == '12x431' || $user->user_type == '12x432')
                        return true;
                    break;
                case '4x401':// for Hajj office can edit only hajj office user.
                    if ($user->user_type == '4x401' || $user->user_type == '4x402')
                        return true;
                    break;
                default:
                //
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function hasPilgrimModificationRight($user_type, $right, $id) {
        try {
            if ($right != 'E')
                return true;
            $pilgrim = Pilgrim::select('user_type', 'user_sub_type', 'payment_status')->findOrFail($id);
            if (!($pilgrim->payment_status == 0 || $pilgrim->payment_status == 12))
                return false;
            switch ($user_type) {
                case '10x414':
                case '10x411':
                case '10x413': // for DC, IFA, UDC
                    if ($pilgrim->user_type == $user_type && $pilgrim->user_sub_type == Auth::user()->user_sub_type)
                        return true;
                    break;
                case '12x432':
                case '12x431': // for Agency Admin and user
                    if (($pilgrim->user_sub_type == Auth::user()->user_sub_type) && ($pilgrim->user_type == '12x431' || $pilgrim->user_type == '12x432'))
                        return true;
                    break;
                case '4x401'://
                case '4x402':// Hajj Office User, Admin
                    if ($pilgrim->user_type == '4x401' || $pilgrim->user_type == '4x402')
                        return true;
                    break;
                default:
                //
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function getAccsessRight($module, $right = '', $id = null) {
        $accessRight = '';
        if (Auth::user() && Auth::user()->is_approved == 1) {
            $user_type = Auth::user()->user_type;
        } else {
            die('You are not authorized user or your session has been expired! error 9999');
        }
        switch ($module) {
            case 'settings':
                if ($user_type == '1x101') {
                    $accessRight = 'AVE';
                }
                break;
            case 'faq':
                if ($user_type == '1x101') {
                    $accessRight = 'AVE';
                }else if($user_type == '2x202' ||$user_type == '2x205'){
                    $accessRight = 'V';
                }
                break;
            case 'user':
                if ($user_type == '1x101' || $user_type == '2x201' || $user_type == '10x411' || $user_type == '11x422' || $user_type == '7x712' || $user_type == '4x401') {
                    $accessRight = 'AVER';
                } else if ($user_type == '12x431' || $user_type == '3x304') {
                    $accessRight = 'AVER';
                }
                if ($id != null && !(strpos($accessRight, $right) === false)) {
                    if (ACL::hasUserModificationRight($user_type, $right, $id) == false)
                        return false;
                }
                break;
            case 'report':
                if ($user_type == '1x101' || $user_type == '15x151') {
                    $accessRight = 'AVE';
                } else {
                    $accessRight = 'V';
                }
                break;
            case 'pilgrim':
                if ($user_type == '10x411' || $user_type == '10x412' || $user_type == '12x431' || $user_type == '12x432' || $user_type == '10x414' || $user_type == '10x413' || $user_type == '4x401' || $user_type == '4x402') {
                    $accessRight = 'AVED';
                }
                if ($id != null && !(strpos($accessRight, $right) === false)) {
                    if (ACL::hasPilgrimModificationRight($user_type, $right, $id) == false)
                        return false;
                }
                break;

            case 'group-payment'://pre registration voucher
                if ($user_type == '10x411' || $user_type == '10x412' || $user_type == '10x413' || $user_type == '10x414' || $user_type == '4x401' || $user_type == '4x402' || $user_type == '12x431' || $user_type == '12x432') {
                    $accessRight = 'AEV';
                }else{

                }
                break;
            case 'search':
                if ($user_type == '1x101' || $user_type == '2x202' || $user_type == '2x203') {
                    $accessRight = 'AVE';
                } else if ($user_type == '3x300' || $user_type == '3x305') {
                    $accessRight = 'V';
                } else {
                    
                }
                break;
            case 'bankPayment':
                if ($user_type == '11x422' || $user_type == '11x421') {
                    $accessRight = 'VIPAPRCRR';
                } else if ($user_type == '3x305') {
                    $accessRight = 'RRRARR';
                } else {
                    
                }
                break;
            case 'regPayment':
                if ($user_type == '11x422' || $user_type == '11x421') {
                    $accessRight = 'VIPAP';
                } else {
                    
                }
                break;
            case 'sb':
                if ($user_type == '7x712' OR $user_type == '7x711') {
                    $accessRight = 'ASVE';
                } else if ($user_type == '7x713') {
                    $accessRight = 'VRU';
                }
                break;
            case 'sbusr':
                if($user_type == '7x713' OR $user_type == '7x712' OR $user_type == '7x711'){
                    $accessRight = 'ASVE';
                }
                break;
            case 'reg-application':
                if ($user_type == '4x401' || $user_type == '4x402' || $user_type == '10x411' || $user_type == '10x412' || $user_type == '10x413' || $user_type == '10x414' || $user_type == '12x431' || $user_type == '12x432') {
                    $accessRight = 'AVE';
                } else if($user_type=='2x202' OR $user_type == '2x203' OR $user_type == '3x300' OR $user_type == '3x305' OR $user_type == '1x101' OR $user_type == '11x421' OR $user_type == '11x422') {
                    $accessRight = 'V';
                }
                break;
            case 'monazzem':
                if ($user_type == '12x431' || $user_type == '12x432') {
                    $accessRight = 'AVE';
                } else if($user_type=='1x101') {
                     $accessRight = 'V';
                }
                break;

            case 'muallem':
                if ($user_type == '1x101') {
                    $accessRight = 'AVE';
                }
                break;

            case 'package':
                if ($user_type == '1x101' || $user_type == '12x431' || $user_type == '12x432') {
                    $accessRight = 'AVE';
                }
                break;
            case 'reg-voucher':
                if ($user_type == '12x431' || $user_type == '12x432' || $user_type == '10x411' || $user_type == '10x412' || $user_type == '10x413' || $user_type == '10x414' || $user_type == '4x401' || $user_type == '4x402') {
                    $accessRight = 'AVE';
                }
                break;
            case 'reg-bank-account':
                if ($user_type == '12x431' || $user_type == '12x432') {
                    $accessRight = 'AVE';
                }
                break;
            case 'central-bank':
                if ($user_type == '13x131') {
                    $accessRight = 'AVE';
                }
                break;
            case 'registration-payment':
                if ($user_type == '11x421') {
                    $accessRight = 'VIPAPRP';
                } elseif ($user_type == '11x422') {
                    $accessRight = 'VAPRP';
                }
                break;
            case 'transfer':
                if ($user_type == '12x431' || $user_type == '12x432') {
                    $accessRight = 'AEVTSTATR';
                } else if ($user_type == '3x305') {
                    $accessRight = 'TMTAMTRM';
                }
                break;
            case 'agency-mgt':
                if ($user_type == '1x101' || $user_type == '6x601' || $user_type == '6x602' || $user_type == '3x301' OR $user_type == '3x302' OR $user_type == '3x304' OR $user_type == '3x305') {
                    $accessRight = 'AEV';
                } else {
                    
                }
                break;
            case 'passport-management':
                if ($user_type == '2x202' OR $user_type == '4x401' OR $user_type == '4x402') {
                    $accessRight = 'VRCRT';
                } else {

                }
                break;
            case 'recog-voucher':
                if ($user_type == '12x431' || $user_type == '12x432') {
                    $accessRight = 'AEV';
                } else {

                }
                break;
            case 'Training':
                if ($user_type == '2x202' || $user_type == '2x203' || $user_type == '4x401') {
                    $accessRight = 'AVER';
                }
                break;


            default:
                $accessRight = '';
        }
        if ($right != '') {
            if (strpos($accessRight, $right) === false) {
                return false;
            } else {
                return true;
            }
        } else {
            return $accessRight;
        }
    }

    public static function isAllowed($accessMode, $right) {
        if (strpos($accessMode, $right) === false) {
            return false;
        } else {
            return true;
        }
    }

    function getDbUserName() {
        return 'suadmin';
    }

    function getDbUserPassword() {
        return 'Alter@!@#';
    }

    function getSubTypeInfo($table_name, $sub_type_id) {
        
    }

    function sbDistrictInfo($user_id) {
        
    }

    public static function getUserDetails($user_id, $user_type, $user_sub_type) {

        $userDeatilsArr = array();
        $userSubTypeInfo = array();

        switch ($user_type) {
            case '1x101': //System Admin
                break;  // No Subtype

            case '12x431':   //Hajj Agency Admin & User
            case '12x432':
            case '12x430':
                $userSubTypeInfo = Agency::where('id', $user_sub_type)->first();
                if ($userSubTypeInfo) {
                    $userDeatilsArr["Sub Type Name"] = $userSubTypeInfo->name;
                    $userDeatilsArr["License No."] = $userSubTypeInfo->license_no;
                    $userDeatilsArr["Phone"] = $userSubTypeInfo->phone;
                    $userDeatilsArr["Email"] = $userSubTypeInfo->email;
                    $userDeatilsArr["Location"] = $userSubTypeInfo->location;
                    $userDeatilsArr["Management"] = $userSubTypeInfo->is_govt;
                    $is_active = $userSubTypeInfo->is_active;
                    $isActiveArr = array("Inactive", "Active");
                    $userDeatilsArr["Active Status"] = $isActiveArr[$is_active];
                }
                break;

            case '10x411': // DC
            case '10x412': // UNO
            case '10x413': // IF
            case '10x414': // UDC
                break; // No Subtype

            case '11x421': // Bank User
            case '11x422': // Bank Admin

                $userSubTypeInfo = Bank::where('id', $user_sub_type)->first();
                $branchInfo = BankBranch::leftJoin('users','users.bank_branch_id','=','bank_branches.id')->where('users.id',$user_id)->first(['bank_branches.name','bank_branches.code']);


                if ($userSubTypeInfo) {
                    $userDeatilsArr["Sub Type Name"] = $userSubTypeInfo->name;
                    $userDeatilsArr["Branch Name"] = isset($branchInfo->name) ? ($branchInfo->name.' ('.$branchInfo->code.')') : '';
                    $userDeatilsArr["Location"] = $userSubTypeInfo->location;
                    $userDeatilsArr["Address"] = $userSubTypeInfo->address;
                    $userDeatilsArr["Phone"] = $userSubTypeInfo->phone;
                    $userDeatilsArr["Email"] = $userSubTypeInfo->email;
                    $userDeatilsArr["Website"] = $userSubTypeInfo->website;
                    $is_active = $userSubTypeInfo->is_active;
                    $isActiveArr = array("Inactive", "Active");
                    $userDeatilsArr["Active Status"] = $isActiveArr[$is_active];
                }
                break;

            case '7x711': // SB Zonal User
            case '7x712': // SB Admin
            case '7x713': // SB Field Investigator
                break; // No sub-type but for SB Zonal User have to consider district SB_Districts

            case '3x304': // HABB
            case '2x203': // CALL CENTER
            case '3x300': // MORA
            case '2x202': // IT Help Desk
                break; // No Sub-type
            default:
                $accessRight = '';
        }


        $user_logs = UserLogs::where('user_id', '=', $user_id)
                ->orderBy('user_logs.id', 'desc')
                ->first();
        if ($user_logs) {
            $userDeatilsArr["Last Login"] = $user_logs->login_dt;
            $userDeatilsArr["Last Log Out"] = $user_logs->logout_dt;
            $userDeatilsArr["IP Address"] = $user_logs->ip_address;
        }

        return $userDeatilsArr;
    }

}
