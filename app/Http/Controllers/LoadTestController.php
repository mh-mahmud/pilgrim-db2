<?php

namespace App\Http\Controllers;

use App\Libraries\CommonFunction;
use App\Modules\Files\Models\ImgPilgrim;
use App\Modules\Payment\Models\Payment;
use App\Modules\Pilgrim\Controllers\PilgrimController;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Pilgrim\Models\PilgrimNid;
use App\Modules\Users\Models\UsersModel;
use Carbon\Carbon;

use App\Http\Requests;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LoadTestController extends PilgrimController
{
    /**
     * Display a listing of the resource.
     *
     * @param int $param = process id
     * @param int $param2 0=random, 1=govt., 2=private
     * @param int $loop
     * @param int $break_point
     * @param int $delay
     * @return \Illuminate\Http\Response
     * @internal param int $count
     */
    public function loadTest($param = 1, $param2 = 0, $loop = 1, $break_point = 0, $delay = 0)
    {
return 'wwe';
        for($i=1; $i<=2; $i++):
            $t = 'N4AAA'.$i;
        $a = DB::select(DB::raw("INSERT INTO `pilgrims` (`tracking_no`, `serial_no`, `group_id`, `identity`, `birth_date`, `national_id`, `birth_certificate`, `full_name_bangla`, `full_name_english`, `father_name`, `mother_name`, `occupation`, `mobile`, `passport_no`, `pass_issue_date`, `pass_exp_date`, `pass_issue_place`, `pass_type`, `pass_post_code`, `pass_village`, `pass_thana`, `pass_district`, `per_village_ward`, `per_police_station`, `per_district`, `per_post_code`, `village_ward`, `police_station`, `district`, `post_code`, `gender`, `marital_status`, `dependent_id`, `e_tin`, `payment_status`, `payment_by`, `sb_status_id`, `sb_status_by`, `sb_district_id`, `sb_thana_id`, `sb_assigned_to`, `sb_ref_no_1`, `sb_ref_no_2`, `sb_data_status`, `created_at`, `created_by`, `updated_at`, `updated_by`, `is_locked`, `is_archived`, `user_type`, `user_sub_type`, `is_govt`, `deleted`, `group_payment_id`, `nationality2`, `resident`, `draft_data_validity`, `district_id`, `thana_id`, `per_district_id`, `per_thana_id`, `area_processed`, `pilgrim_listing_id`)
'$t', '6', '0', 1, '1971-02-15', '19711317964197545', '', 'মোঃ রফিকুল ইসলাম', 'Md Rafiqul Islam', 'আব্দুর রাজ্জাক', 'নূরজাহান বেগম', 'ব্যবসা', '+8801822141954', 'GD5554516', '2016-04-05', '2016-07-06', 'adsfd', 1, '6545', 'Ward', 'Daganbhuiyan', 'Feni', 'বাসা/হোল্ডিং:বেপারী বাড়ী,  গ্রাম/রাস্তা:999', 'মতলব উত্তর', 'চাঁদপুর', '3643', 'বাসা/হোল্ডিং:বেপারী বাড়ী,  গ্রাম/রাস্তা:999        ,  সাদুল্যাপুর', 'চাঁদপুর সদর', 'চাঁদপুর', '3643', 'male', 'Unmarried', '0', '', '12', '63', '1', '63', NULL, NULL, NULL, NULL, NULL, 1, '2016-04-05 15:29:09', '49', '2016-04-10 13:15:30', '49', '0', '0', '12x431', '4', 1, 1, '118', '', 'Bangladeshi', '2016-04-09', '456', '457', '456', '0', '-1', '24'
)"));
//        print_r($a);
            endfor;

        return '='.$i.'ex';
        DB::beginTransaction();
        for($i=1; $i<=$loop; $i++):
            try {
                $imgPilgrim = new ImgPilgrim();
                $max = PilgrimNid::where(['verification_flag' => 1])->count('id');
                $rand = rand(1, $max);

                $result = PilgrimNid::where(['verification_flag' => 1])->limit($rand, 1)->first(['responses']);
                if ($result) {
                    $nidData = json_decode($result->responses);
                    if ($nidData != null) {
                        $nidPicture = '';
                        //Pilgrim image assignment
                        if (isset($nidData->return->photo)) {
                            $nidPicture = 'data:image/jpeg;base64,' . $nidData->return->photo;
                        }

                        $demographicInformation = $nidData->return;
                        $nidData = $this->obj2ArrayForNID($demographicInformation);
                        if ($nidData == null || !isset($nidData->full_name_bangla) || ($nidData->full_name_bangla == '')) {
                            $nidData = $this->obj2ArrayForPartialNID($result->responses);
                        }

                        $nidData['group_id'] = '';
                        $nidData['identity'] = 'NID';
                        if ($param2 == 1) {
                            $nidData['is_govt'] = 'Government';
                        } else if ($param2 == 2) {
                            $nidData['is_govt'] = 'Private';
                        } else {
                            $nidData['is_govt'] = $rand % 2 == 0 ? 'Private' : 'Government';
                        }

                        $nidData['user_type'] = '0x000';
                        $nidData['user_sub_type'] = '';
                        $nidData['created_by'] = $param;
                        $nidData['updated_by'] = $param2;
                        $nidData['occupation'] = "$$param$";

                        $nidData['resident'] = 'Bangladeshi';
                        $nidData['photo'] = '';


                        $pilgrim = Pilgrim::create($nidData);
                        $tracking_no = $this->getTrackingNo($pilgrim->id);

                        $files_data = array(
                            'ref_id' => $pilgrim->id,
                            'tracking_no' => $tracking_no,
                            'details' => $nidPicture
                        );

                        Pilgrim::findOrFail($pilgrim->id)->update(
                            [
                                'tracking_no' => $tracking_no
                            ]
                        );

                        $count = DB::table('img_pilgrim')->where(['ref_id' => $pilgrim->id])->count();
                        if ($count == 0) {
                            if ($nidPicture != '') {
                                $imgPilgrim->create($files_data);
                            }
                        } else {
                            $imgPilgrim->where(array('ref_id' => $pilgrim->id, 'tracking_no' => $tracking_no))->update($files_data);
                        }


                        DB::table('pdf_generator')->insert([
                            'pdf_type' => 3,
                            'ref_id' => $pilgrim->id,
                            'status' => 0
                        ]);

                        DB::table('payment')->insert([
                            'pilgrim_id' => $pilgrim->id,
                            'payment_type' => 'FEE+DEPOSIT',
                            'amount' => 30001,
                            'bank_id' => 30001,
                            'branch_code' => 30001,
                            'payment_status' => 12,
                            'ref_no' => 30001,
                            'trnx_id' => 30001,
                            'details' => "{'REG_FEES_PRIVATE':1,'REG_DEPOSIT_PRIVATE':30000}	",
                            'received_at' => Carbon::now(),
                            'created_at' => Carbon::now(),
                            'confirmed_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                            'created_by' => $param,
                        ]);

                        $payment = new Payment();
                        if ($payment->updatePilgrimSerialNo($pilgrim->id)) {
                            if($i == $break_point){
                                DB::rollback();
                                echo 'roll-backed at: '. $break_point;
                                break;
                            }else {
                                //DB::commit();
                            }
                            $pilgrimData = Pilgrim::find($pilgrim->id);
                            echo 'param=' . $param . '<br/>';
                            echo 'param2=' . $param2 . '<br/>';
                            print_r($pilgrimData->getOriginal());
                        } else {
                            DB::rollback();
//                            dd('fail');
                            echo 'fail';
                        }
                    } else {
//                        dd($rand . ': parse error');
                        echo ($rand . ': parse error');
                    }
                } else {
//                    dd('NID not found');
                    echo 'NID not found';
                }

            } catch (ValidationException $e) {
                DB::rollback();
                return false;
            } catch (\Exception $e) {
                DB::rollback();
                return false;
            }
            sleep($delay);
        endfor;
        DB::commit();
    }

    /**
     * @param Request $request
     * @return string
     */
    public function changeText(Request $request)
    {

//        if($request->has('text')) {
//            dd($request->all());
//        }
        if($request->has('text')){
            $param = $request->get("text");
        }else{
            $param  = ', u0997u09cdu09b0u09beu09ae/u09b0u09beu09b8u09cdu09a4u09be:999, u09a1u09beu0995u0998u09b0:u09aau09c2u09b0u09cdu09ac u09b0u09c2u09aau09b8u09be-9241, u09b0u09c2u09aau09b8u09be, u0996u09c1u09b2u09a8u09be';
            $param  .= '===u0997u09cdu09b0u09beu09ae/u09b0u09beu09b8u09cdu09a4u09be:999, u09a8u09beu0987u09b9u09beu099fu09bf, u09a1u09beu0995u0998u09b0:u09aau09c2u09b0u09cdu09ac u09b0u09c2u09aau09b8u09be-9241, u09b0u09c2u09aau09b8u09be, u0996u09c1u09b2u09a8u09be';
        }
        echo CommonFunction::convertUTF8($param);
        return view('test-form');
    }
}
