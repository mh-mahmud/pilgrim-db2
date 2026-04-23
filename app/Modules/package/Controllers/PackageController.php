<?php

namespace App\Modules\Package\Controllers;

use App;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Package\Models\HajjPackages;
use App\Modules\Package\Models\MeccaLocations;
use App\Modules\RegistrationVoucher\Models\RegVoucher;
use App\Modules\Settings\Models\HajjSessions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class PackageController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    /* Starting of Package related functions */

    public function listPackages() {
        $logged_user_type = Auth::user()->user_type;
        return view("package::packages.packages-list", compact('logged_user_type'));
    }

    public function getHajjPackagesData() {
        $logged_user_type = Auth::user()->user_type;
        $user_type = explode('x', $logged_user_type);

        if ($user_type[0] == '12') {
            $agency_id = Auth::user()->user_sub_type;
        } elseif ($logged_user_type == '1x101' || $logged_user_type == '3x305') {
            $agency_id = 0;
        } else {
            Session::flash('error', 'Unauthorized Access!');
            return redirect('login');
        }

        $hajjPackages = HajjPackages::leftJoin('hajj_sessions', 'hajj_packages.sessions_id', '=', 'hajj_sessions.id')
                ->orderBy('hajj_packages.caption', 'asc')
                ->where('agency_id', $agency_id)
                ->where('hajj_packages.archived', 0)
                ->where('hajj_sessions.state','active')
                ->get(['hajj_packages.id', 'hajj_sessions.caption as session', 'duration', 'hajj_packages.caption', 'package_amount', 'hajj_packages.state']);
                $mode = ACL::getAccsessRight('package', 'V');
            return Datatables::of($hajjPackages)
            ->addColumn('action', function ($hajjPackages) use ($mode) {
                if ($mode) {
                    return '<a href="' . url('registration/package/view-packages/' . Encryption::encodeId($hajjPackages->id)) .
                            '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                } else
                    return '';
            })
            ->editColumn('state', function ($hajjPackages) {
                return ucfirst($hajjPackages->state);
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function createPackages() {
        $hajj_session = HajjSessions::orderBy('caption')
                ->where('state', 'active')
                ->lists('caption', 'id')
                ->all();
        $mec_location = ['' => 'নির্বাচন করুন'] + MeccaLocations::orderBy('name_bangla')->lists('name_bangla','id')->all();
        return view("package::packages.form-create", compact('hajj_session', 'mec_location'));
    }

    public function storePackages(Request $request) {
        if (!ACL::getAccsessRight('package', 'A'))
            die('no access right!');

        $logged_user_type = Auth::user()->user_type;
        $user_type = explode('x', $logged_user_type);

        if ($user_type[0] == '12') {
            $agency_id = Auth::user()->user_sub_type;
            $is_govt = 'Private';
        } elseif ($logged_user_type == '1x101' || $logged_user_type == '3x305') {
            $agency_id = 0;
            $is_govt = 'Government';
        } else {
            Session::flash('error', 'Unauthorized Access!');
            return redirect('login');
        }

        $minAmount = HajjSessions::where('id', session('active_session'))->pluck('min_pkg_amt_private');
        if ($request->get('package_amount') < $minAmount) {
            return redirect()->back()->withInput()->withErrors(['package_amount' => 'Minimum Package amount ' . $minAmount]);
        }

        $this->validate($request, [
            'sessions_id' => 'required',
            'caption' => 'required',
            'duration' => 'required',
            'flight_depart_bd' => 'required',
            'flight_depart_sa' => 'required',
            'flight_return_sa' => 'required',
            'flight_return_bd' => 'required',
            'meal_in_mina' => 'required',
            'sacrifice' => 'required',
            'fitra' => 'required',
            'guide' => 'required',
            'mecca_house_1' => 'required',
            'mec1_location' => 'required',
            'mec1_distance' => 'required',
            'medina_house' => 'required',
            'med_distance' => 'required',
            'package_amount' => 'required',
            'package_value' => 'required',
        ]);

        try {
            $package = HajjPackages::create(
                            array(
                                'sessions_id' => $request->get('sessions_id'),
                                'agency_id' => $agency_id,
                                'caption' => $request->get('caption'),
                                'duration' => $request->get('duration'),
                                'package_amount' => $request->get('package_amount'),
                                'package_value' => $request->get('package_value'),
                                'flight_depart_bd' => $request->get('flight_depart_bd'),
                                'flight_depart_sa' => $request->get('flight_depart_sa'),
                                'flight_return_sa' => $request->get('flight_return_sa'),
                                'flight_return_bd' => $request->get('flight_return_bd'),
                                'sacrifice' => $request->get('sacrifice'),
                                'meal_in_mina' => $request->get('meal_in_mina'),
                                'fitra' => $request->get('fitra'),
                                'guide' => $request->get('guide'),
                                'mecca_house_1' => $request->get('mecca_house_1'),
                                'mec1_location' => $request->get('mec1_location'),
                                'mec1_distance' => $request->get('mec1_distance'),
                                'mec1_meal_br' => $request->get('mec1_meal_br'),
                                'mec1_meal_lu' => $request->get('mec1_meal_lu'),
                                'mec1_meal_di' => $request->get('mec1_meal_di'),
                                'mecca_house_2' => $request->get('mecca_house_2'),
                                'mec2_location' => $request->get('mec2_location'),
                                'mec2_distance' => $request->get('mec2_distance'),
                                'mec2_meal_br' => $request->get('mec2_meal_br'),
                                'mec2_meal_lu' => $request->get('mec2_meal_lu'),
                                'mec2_meal_di' => $request->get('mec2_meal_di'),
                                'medina_house' => $request->get('medina_house'),
                                'med_distance' => $request->get('med_distance'),
                                'med_meal_br' => $request->get('med_meal_br'),
                                'med_meal_lu' => $request->get('med_meal_lu'),
                                'med_meal_di' => $request->get('med_meal_di'),
                                'other_facilities' => $request->get('other_facilities'),
                                'is_govt' => $is_govt,
                                'state' => 'inactive',
                                'created_by' => CommonFunction::getUserId()
            ));
            if($package) {
                Session::flash('success', 'Data is stored successfully!');
                return redirect('registration/package/edit-packages/' . Encryption::encodeId($package->id));
            }
        } catch (\Exception $e) {
            Session::flash('error', CommonFunction::showErrorPublic($e->getMessage()));
            return redirect('registration/package/create-packages')->withInput();
        }
    }

    public function isPackageEditable($package_id) {
        $tracking_nos = RegVoucher::where('hajj_package_id', $package_id)
                ->where('is_locked', 1)
                ->get(['tracking_no']);
        return $tracking_nos;
    }

    public function editPackages($id) {
        if (!ACL::getAccsessRight('package', 'E'))
            die('no access right!');

        $decoded_id = Encryption::decodeId($id);

        $used_in = $this->isPackageEditable($decoded_id);
        $no_of_voucher = count($used_in);
        $i = 0;
        if ($no_of_voucher > 0) {
            $tracking_nos = '';
            foreach ($used_in as $usage) {
                $i++;
                $tracking_nos .= $usage->tracking_no;
                if ($i < $no_of_voucher) {
                    $tracking_nos .= ', ';
                }
            }
            Session::flash('error', "Sorry, you can not change this package as this is used in locked registration voucher(s) with tracking number $tracking_nos!");
            return redirect('registration/package/view-packages/' . $id);
        }

        $package = HajjPackages::where('hajj_packages.id', $decoded_id)
                ->first();

        $hajj_session = HajjSessions::orderBy('caption')
                ->where('state', 'active')
                ->lists('caption', 'id')
                ->all();

        $mec_location = ['' => 'নির্বাচন করুন'] + MeccaLocations::orderBy('name_bangla')->lists('name_bangla','id')->all();
       
        return view("package::packages.form-edit", compact('id', 'package', 'hajj_session', 'mec_location'));
    }

    public function updatePackages($id, Request $request) {
        if (!ACL::getAccsessRight('package', 'E'))
            die('no access right!');

        $logged_user_type = Auth::user()->user_type;
        $user_type = explode('x', $logged_user_type);

        if ($user_type[0] == '12') {
            $agency_id = Auth::user()->user_sub_type;
            $is_govt = 'Private';
        } elseif ($logged_user_type == '1x101' || $logged_user_type == '3x305') {
            $agency_id = 0;
            $is_govt = 'Government';
        } else {
            Session::flash('error', 'Unauthorized Access!');
            return redirect('login');
        }

        $minAmount = HajjSessions::where('id', session('active_session'))->pluck('min_pkg_amt_private');
        if ($request->get('package_amount') < $minAmount) {
            return redirect()->back()->withInput()->withErrors(['package_amount' => 'Minimum Package amount ' . $minAmount]);
        }

        $this->validate($request, [
            'sessions_id' => 'required',
            'caption' => 'required',
            'duration' => 'required',
            'flight_depart_bd' => 'required',
            'flight_depart_sa' => 'required',
            'flight_return_sa' => 'required',
            'flight_return_bd' => 'required',
            'meal_in_mina' => 'required',
            'sacrifice' => 'required',
            'fitra' => 'required',
            'guide' => 'required',
            'mecca_house_1' => 'required',
            'mec1_location' => 'required',
            'mec1_distance' => 'required',
            'medina_house' => 'required',
            'med_distance' => 'required',
            'state' => 'required',
            'package_amount' => 'required',
            'package_value' => 'required',
        ]);

        $decoded_id = Encryption::decodeId($id);

        $used_in = $this->isPackageEditable($decoded_id);
        $no_of_voucher = count($used_in);
        $i = 0;
        if ($no_of_voucher > 0) {
            $tracking_nos = '';
            foreach ($used_in as $usage) {
                $i++;
                $tracking_nos .= $usage->tracking_no;
                if ($i < $no_of_voucher) {
                    $tracking_nos .= ', ';
                }
            }
            Session::flash('error', "Sorry, you can not change this package as this is used in locked registration voucher(s) with tracking number $tracking_nos!");
            return redirect('registration/package/view-packages/' . $id);
        }

        $update = HajjPackages::where('id', $decoded_id)->update([
            'sessions_id' => $request->get('sessions_id'),
            'agency_id' => $agency_id,
            'caption' => $request->get('caption'),
            'duration' => $request->get('duration'),
            'package_amount' => $request->get('package_amount'),
            'package_value' => $request->get('package_value'),
            'flight_depart_bd' => $request->get('flight_depart_bd'),
            'flight_depart_sa' => $request->get('flight_depart_sa'),
            'flight_return_sa' => $request->get('flight_return_sa'),
            'flight_return_bd' => $request->get('flight_return_bd'),
            'sacrifice' => $request->get('sacrifice'),
            'meal_in_mina' => $request->get('meal_in_mina'),
            'fitra' => $request->get('fitra'),
            'guide' => $request->get('guide'),
            'mecca_house_1' => $request->get('mecca_house_1'),
            'mec1_location' => $request->get('mec1_location'),
            'mec1_distance' => $request->get('mec1_distance'),
            'mec1_meal_br' => $request->get('mec1_meal_br'),
            'mec1_meal_lu' => $request->get('mec1_meal_lu'),
            'mec1_meal_di' => $request->get('mec1_meal_di'),
            'mecca_house_2' => $request->get('mecca_house_2'),
            'mec2_location' => $request->get('mec2_location'),
            'mec2_distance' => $request->get('mec2_distance'),
            'mec2_meal_br' => $request->get('mec2_meal_br'),
            'mec2_meal_lu' => $request->get('mec2_meal_lu'),
            'mec2_meal_di' => $request->get('mec2_meal_di'),
            'medina_house' => $request->get('medina_house'),
            'med_distance' => $request->get('med_distance'),
            'med_meal_br' => $request->get('med_meal_br'),
            'med_meal_lu' => $request->get('med_meal_lu'),
            'med_meal_di' => $request->get('med_meal_di'),
            'other_facilities' => $request->get('other_facilities'),
            'is_govt' => $is_govt,
            'state' => $request->get('state'),
            'updated_by' => CommonFunction::getUserId()
        ]);
        if ($update) {
            Session::flash('success', 'Data is stored successfully!');
        } else {
            Session::flash('error', "Sorry! Update operation failed!");
        }
        return redirect('registration/package/edit-packages/' . $id);
    }

    public function viewPackages($id) {
        $decoded_id = Encryption::decodeId($id);

        $package = HajjPackages::where('hajj_packages.id', $decoded_id)
                ->first();

        $hajj_session = ['' => 'নির্বাচন করুন'] + HajjSessions::orderBy('caption')
                        ->where('state', 'active')
                        ->lists('caption', 'id')
                        ->all();

        $mec_location = ['' => 'নির্বাচন করুন'] + MeccaLocations::orderBy('name_bangla')->lists('name_bangla','id')->all();

        $logged_user_type = Auth::user()->user_type;

        if ($package) {
            return view("package::packages.view-packages", compact('package', 'hajj_session', 'mec_location', 'logged_user_type'));
        } else {
            Session::flash('error', 'There seems to be something wrong with the data. Please contact with system admin for more details.');
            return redirect('registration/package/list-packages');
        }
    }

    /* Ending of Package related functions */

    /*     * *******************End of Controller******************** */
}
