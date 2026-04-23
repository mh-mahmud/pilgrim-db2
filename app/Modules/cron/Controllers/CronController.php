<?php

namespace App\Modules\Cron\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Modules\Dashboard\Models\Cron;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Session;

class CronController extends Controller {

    public function index() {
        echo 'nothing';
    }

    /**
     * @param Cron $cron Eloquent Model for Notification table
     * @param Client $client for get the API Calling..
     */
    public function sendSms(Cron $cron, Client $client) {
        $jobList = $cron::where('msg_type', 'SMS')->where('is_sent', 0)->get();

        if ($jobList) {
            foreach ($jobList as $job) {
                $msgBody = $job->source;
                $number = $job->destination;

                $res = $client->request('GET', 'http://202.4.119.45:777/syn_sms_gw/index.php?txtMessage=' . $msgBody . '&msisdn=' . $number . '&usrname=business_automation&password=bus_auto@789_admin');
                $response = json_decode($res->getBody());

                if ($response->is_success == 1) {
                    $notification = $cron::find($job->id);
                    $notification->is_sent = 1; //1= sms has been sent
                    $notification->sent_on = Carbon::now()->toDateTimeString();
                    $notification->response = $res->getBody();
                    $notification->save();
                } else {
                    $notification = $cron::find($job->id);
                    $notification->response = $res->getBody();
                    $notification->save();
                }
            }
        }
    }

    public function pullNidData() {
        /*
         * have to get pilgrim_nid data max-5
         * update there status as verification_flag=-1 (data sent for server)
         * Call the NID api & get the data in json
         * update the pilgrim_nid table with response & verification_flag=1
         */
        dd('function pullNidData() Not available!');
//        $pilgrimList = PilgrimNid::limit(5)->orderBy('id', 'desc')->get();
//
//        if ($pilgrimList) {
//            foreach ($pilgrimList as $pilgrim) {
//                PilgrimNid::findOrFail($pilgrim->id)->where('verification_flag', 0)->update([
//                    'verification_flag' => -1
//                ]);
//
////                $res = $client->request('GET', 'http://202.4.119.45:777/syn_sms_gw/index.php?txtMessage=' . $pilgrim->nid . '&msisdn=' . $pilgrim->dob .'&usrname=business_automation&password=bus_auto@789_admin');
//
//                $responses = json_encode($res);
//
//                PilgrimNid::where($nid_request)->where('verification_flag', -1)->update([
//                    'verification_flag' => 1,
//                    'responses' => $responses
//                ]);
//            }
//        }

    }

}
