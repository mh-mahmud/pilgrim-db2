<?php

namespace App\Modules\Dashboard\Controllers;

use App;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Modules\Dashboard\Models\Dashboard;
use App\Modules\Dashboard\Models\DashboardObjectDynamic;
use App\Modules\Settings\Models\Configuration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller {

    public function __construct() {
        if (Session::has('lang')) App::setLocale(Session::get('lang'));
        ACL::db_reconnect();
    }

    public function index(Dashboard $dashboard) {
        $list = [];
        $dashboardObject = [];
        $log=date('H:i:s', time());
        $dbMode = Session::get('DB_MODE');
        //list($type,$code) = explode('x', Auth::user()->user_type);
        $widgetsGroup = $dashboard->getWidget();
        $log.=' - '. date('H:i:s', time());
        $dashboardObject = $dashboard->getDashboardObject();
        $notice = CommonFunction::getNotice(1);
        $log.=' - '. date('H:i:s', time());
        return view("dashboard::index", compact('widgetsGroup','list','dashboardObject','log','dbMode','notice'));
    }



}
