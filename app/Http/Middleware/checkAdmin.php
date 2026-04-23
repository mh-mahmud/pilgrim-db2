<?php

namespace App\Http\Middleware;

use App\Libraries\CommonFunction;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\LoginController;

class checkAdmin {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {
        $LgController = new LoginController;
        if (!$LgController->_checkSecurityProfile($request)) {
            Auth::logout();
            return redirect('/login')
                            ->with('error', 'Security profile does not support in this time for operation.');
        }

        $user_type = Auth::user()->user_type;
        $user = explode("x", $user_type); // $user[0] array index stored the users level id
        $uri = $request->segment(1);
        switch (true) {
            case ($uri == 'settings' and $user_type == '1x101'):
                return $next($request); // allowed system admin users to access settings module
                break;
            case ($uri == 'faq' and ($user_type == '1x101') || $user_type == '2x202' ||$user_type == '2x205'):
                return $next($request); // allowed system admin, IT help desk, Help desk users to access settings module
                break;
            case ($uri == 'sb' and $user[0] == '7'):
                return $next($request); // allowed sb users to access sb module
                break;
            case ($uri == 'pilgrim' and ( $user[0] == '10' || $user[0] == '12' || $user[0] == '4')):
                return $next($request); // allowed common users or agency users to access pilgrim module
                break;
            case ($uri == 'payment' and ( $user[0] == '11' || $user[0] == '3' )):
                return $next($request); // allowed bank users to access payment module
                break;
            case ($uri == 'group-payment' and ( $user[0] == '4' || $user[0] == '10' || $user[0] == '12')):
                return $next($request); // Allowed for agency and all other govt users
                break;
            case ($uri == 'registration-payment' and ($user_type=='11x421' || $user_type=='11x422')):
                return $next($request); // allowed bank admin and users those can access payment module
                break;
            case ($uri == 'group' and ($user[0] == '1' ||$user[0] == '4' || $user[0] == '10' || $user[0] == '12')):
                return $next($request); // allowed system admin users or common users or agency users  to access group payment module
                break;
            case ($uri == 'agency' and ( $user[0] == '3' || $user[0] == '1' ||  $user[0] == '6')):
                return $next($request); // allowed HHAB, MoRA, Hajj Office IT admin, SysAdmin users  to access agency module
                break;
            case ($uri == 'search' and ( $user[0] == '1' || $user[0] == '2' || $user[0] == '3' )):
                return $next($request); // allowed system admin, call center, Mora,Habb to access search module
                break;
            case ($uri == 'users' and ( $user[0] == '1' || $user[0] == '2' || $user[0] == '4' || $user[0] == '10' || $user[0] == '3' || $user[0] == '12' || $user[0] == '11' || $user[0] == '7'  || $user[0] == '13' || $user[0] == '6' || $user[0] == '15')):
                //case ($uri == 'users' and ($user_type == '1x101' || $user_type == '10x411' || $user_type == '3x304' ||  $user_type == '12x431' || $user_type == '11x422' || $user_type == '7x712' || $user_type == '4x401')):
                return $next($request); // allowed System admin, DC, HABB, Agency, Bank, SB  to access User module
                break;
            case ($uri == 'app-information' and ( $user[0] == '1')):
                return $next($request); // allowed sysAdmin users to access App Notice module
                break;
            case ($uri == 'central-bank' and ( $user[0] == '13')):
                return $next($request); // allowed Central Collection Bank users to access the respective module
                break;
            case ($uri == 'registration-payment' and ( $user[0] == '11')):
                return $next($request); // allowed Bank admin and  users to access the respective module
                break;
            case ($uri == 'transfer' and ( $user[0] == '12' || $user_type == '3x305' )):
                return $next($request); // allowed Agency and MoRA to access the respective module
                break;
            case ($uri == 'registration'):
                $uri_2 = $request->segment(2);
                switch(true){
                    case ($uri_2=='application' && ($user[0] == '10' || ($user[0] == '12' && CommonFunction::check_agency_reg_ability()) || $user[0] == '4' || $user_type=='2x202')):
                        return $next($request);// allowed DC,UNO,UDC,IF,Agency*,Govt. Hajj office can access respective module
                        break;
                    case (($uri_2=='monazzem') && ($user_type=='1x101' || $user[0] == '12')):
                        return $next($request);// allowed Agency,sysAdmin can access respective module
                        break;
                    case ($uri_2=='package') && ($user_type == '1x101' || $user[0] == '12'):
                        return $next($request);// allowed Agency,MoRA,sysAdmin can access respective module
                        break;
                    case ($uri_2=='reg-voucher' && ($user[0] == '10' || $user[0] == '12' || $user[0] == '4')):
                        return $next($request);// allowed DC,UNO,UDC,IF,Agency,Govt. Hajj office can access respective module
                        break;
                    case ($uri_2=='reg-bank-account' && ($user[0] == '12')):
                        return $next($request);// allowed Agency can access respective module
                        break;
                    case (($uri_2 == 'muallem') && ($user_type == '1x101')):
                        return $next($request); // allowed sysAdmin to access respective module
                        break;
                    default:
                        Session::flash('error', 'Invalid URL ! error code(' . $uri.'/'.$uri_2. '-' . $user[0] . ')    ');
                        return redirect('dashboard');
                }
                break;
            case ($uri == 'passport-management' and ($user_type == '2x202' ||  $user[0] == '4')):
                return $next($request); // allowed Govt Hajj office and IT users to access the respective module.
                break;
            case ($uri == 'pilgrim-profile'):// Pilgrim Profile
                return $next($request);
                break;
            default:
                Session::flash('error', 'Invalid URL ! error code(' . $uri . '-' . $user[0] . ')    ');
                return redirect('dashboard');
        }

        return $next($request);
    }

}
