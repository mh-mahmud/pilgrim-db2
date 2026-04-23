<?php

namespace App\Modules\Sb\Controllers;

use App;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Libraries\ACL;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Sb\Models\Sb;
use App\Modules\Sb\Models\SbCsv;
use App\Modules\Sb\Models\CsvDetails;
use App\Modules\Sb\Models\SbStatus;
use App\Modules\Settings\Models\HajjSessions;
use App\Modules\Settings\Models\PilgrimListing;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Users\Models\SbDistricts;
use App\Modules\Users\Models\UsersModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use yajra\Datatables\Datatables;
use ValidatesRequests;
use Maatwebsite\Excel\Excel;

class SbController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }

    public function index() {
        $areaField = 'area_nm_ban';
        $areaFieldId = 'area_id';
        $thana = ['' => 'All'];
        $sb_status = SbStatus::where('id', '!=', 1)->get();
        if (Auth::user()->user_type == '7x712') {
            $invstRefNo = Pilgrim::leftJoin('area_info', 'sb_district_id', '=', 'area_id')
                    ->where('sb_data_status', 'Sent')
                    ->whereIn('sb_status_id', [3, 4, 5])
                    ->where('sb_ref_no_2', '!=', '')
                    ->where('pilgrims.is_archived',0)
                    ->groupBy('sb_ref_no_2')
                    ->take(100)
                    ->get(['sb_ref_no_2 AS InvstRefNo', DB::raw('GROUP_CONCAT(DISTINCT `area_nm`) AS Districts, COUNT(`id`) AS NoOfReport, MAX(`updated_at`) AS lastUpdate')]);
            $districts = AreaInfo::where('area_type', 2)->orderBy($areaField)->lists($areaField, $areaFieldId)->all() + ['0' => 'None'];
            return view("sb::pilgrim-list-admin", compact('sb_status', 'districts', 'thana', 'invstRefNo'));
        } else if (Auth::user()->user_type == '7x711') {
            $sbDistrict = SbDistricts::where('user_id', Auth::user()->id)->lists('district_id', 'district_id');
            $invstRefNo = Pilgrim::leftJoin('area_info', 'sb_district_id', '=', 'area_id')
                    ->where('sb_data_status', 'Sent')
                    ->whereIn('sb_status_id', [3, 4, 5])
                    ->where('sb_ref_no_2', '!=', '')
                    ->whereIn('pilgrims.sb_district_id', $sbDistrict)
                    ->where('pilgrims.is_archived',0)
                    ->groupBy('sb_ref_no_2')
                    ->take(100)
                    ->get(['sb_ref_no_2 AS InvstRefNo', DB::raw('GROUP_CONCAT(DISTINCT `area_nm`) AS Districts, COUNT(`id`) AS NoOfReport, MAX(`updated_at`) AS lastUpdate')]);
            $districts = SbDistricts::LeftJoin('area_info', 'area_info.area_id', '=', 'sb_districts.district_id')
                            ->where('user_id', Auth::user()->id)
                            ->where('area_type', 2)
                            ->orderBy($areaField)
                            ->lists($areaField, $areaFieldId)
                            ->all() + ['0' => 'None'];
            return view("sb::pilgrim-list-admin", compact('sb_status', 'districts', 'thana', 'invstRefNo'));
        } else {
            $invstRefNo = Pilgrim::leftJoin('area_info', 'sb_district_id', '=', 'area_id')
                    ->where("sb_data_status", 'Draft')
                    ->whereIn('sb_status_id', [3, 4, 5])
                    ->where('sb_ref_no_2', '!=', '')
                    ->where('pilgrims.is_archived',0)
                    ->groupBy('sb_ref_no_2')
                    ->take(100)
                    ->get(['sb_ref_no_2 AS InvstRefNo', DB::raw('GROUP_CONCAT(DISTINCT `area_nm`) AS Districts, COUNT(`id`) AS NoOfReport, MAX(`updated_at`) AS lastUpdate')]);

            $district_name = AreaInfo::where('area_id', Auth::user()->district)->first();
            $thana = ['' => 'All'] + AreaInfo::where(['area_type' => 3, 'pare_id' => Auth::user()->district])->orderBy($areaField)->lists($areaField, $areaFieldId)->all() + ['0' => 'None'];
            return view("sb::pilgrim-list", compact('sb_status', 'districts', 'thana', 'district_name', 'invstRefNo'));
        }
    }

    public function csvList() {
        return view("sb::cvs-list");
    }

    public function getCsvListData(Sb $sb, Request $request) {
        $mode = ACL::getAccsessRight('sb', 'V');
        $list = $sb->getCvsList();
        return Datatables::of($list)
                        ->editColumn('status', function ($list) {
                            if ($list->status == 0) {
                                return 'Initiated';
                            } elseif ($list->status == 1) {
                                return 'New Uploaded';
                            } else {
                                return 'Not define';
                            }
                        })->editColumn('created_at', function ($list) {
                            return CommonFunction::updatedOn($list->created_at);
                        })
                        ->addColumn('action', function ($list) use ($mode) {
                            if ($mode) {
                                $button = '<a href="' . url('sb/verification-view/' . Encryption::encodeId($list->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                                return $button;
                            } else
                                return '';
                        })
                        ->removeColumn('id')
                        ->make(true);
    }

    public function importVerifications() {
        return view("sb::import-verification");
    }

    public function uploadCsvFile(Request $request) {
        $this->validate($request, [
            'import_police_verification' => 'required'
        ]);


        $data = $request->all();
        $file = $data['import_police_verification'];
        $file_mime = $file->getMimeType();
        $mimes = array('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/plain', 'text/csv', 'text/tsv');
        if (in_array($file_mime, $mimes)) {
            if (!empty($file)) {
                $filename = $file->getClientOriginalName();
                $fileOnlyName = pathinfo($filename, PATHINFO_FILENAME);
                $savedPath = 'sbupload/'; // upload path
                $extension = $file->getClientOriginalExtension(); // getting image extension
                $onlyFileName = $fileOnlyName . '_' . rand(11111, 99999);
                $fileName = $onlyFileName . '.' . $extension; // renameing image
                $path = public_path($savedPath);
                $file->move($path, $fileName);
                //Session::set('excelDataPath', $savedPath . $fileName);
                $filePath = Encryption::encode($savedPath . $fileName);
                return redirect('/sb/upload-verification/' . $filePath);
            } else {
                Session::flash('error', 'Sorry! Something Wrong.');
                return redirect('/sb/csv-list');
            }
        } else {
            Session::flash('error', 'csv or xls or xlsx file supported only!');
            return redirect('/sb/csv-list');
        }
    }

    public function uploadVerifications(Excel $excel, $path) {
        $districts = AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC');
        $has_error_rec = false;
        if(Auth::user()->user_type == "7x713")
        {
            $districts = $districts->where('area_id',Auth::user()->district);
        }
        $districts = $districts->lists('area_nm', 'area_id')->all();

        $districts2 = ['' => 'Select one'] + $districts;
        //$getFilePath = Session::get('excelDataPath');
        $getFilePath = Encryption::decode($path);
        if (!file_exists($getFilePath)) {
            Session::flash('error', 'Sorry! File is not exist.');
            return redirect('/sb/csv-list');
        }
        $excelUrl = $path;
        $excelData = $excel->selectSheetsByIndex(0)->load($getFilePath)->get();
        if (!empty($excelData)) {
            $firstrow = $excelData->first()->toArray();
            $heading = array('vr_no', 'tracking_no', 'pilgrimnameinbangla', 'result', 'memo_no', 'memo_date');
            foreach ($firstrow as $key => $column_firstrow) {
                if (!in_array($key, $heading)) {
                    Session::flash('error', 'Your file header is not correct, please upload a valid file');
                    return redirect('/sb/csv-list');
                }
            }
            $count_status = array();
            foreach ($excelData as $key => $excelDetails) {

                $vr_no = $excelDetails->vr_no;
                $vr_noExp = explode('-', $vr_no);
                if (count($vr_noExp) > 1) {
                    $serial_no = $vr_noExp[1];
                } else {
                    $serial_no = $vr_no;
                }
                $pilgrimInfo = array();

                /*
                $hmis_pilgrim = DB::table(HMIS_DB . '.hmis_pilgrims')->where('tracking_no', $excelDetails->tracking_no)->first(['id', 'full_name_bangla']);
                if(isset($hmis_pilgrim->id))
                {
                    $pilgrimInfo = $hmis_pilgrim;
                }
                else
                {
                    $pilgrimInfo = Pilgrim::where('tracking_no', $excelDetails->tracking_no)->where('pilgrims.is_archived',0)->first(['id', 'full_name_bangla']);
                }
                */

                $pilgrimInfo = Pilgrim::where('tracking_no', $excelDetails->tracking_no)->where('pilgrims.is_archived',0)->first(['id', 'full_name_bangla']);
                if(!isset($pilgrimInfo->id))
                {
                    $has_error_rec = true;
                }



                /*
                if ($this->isHMIS($excelDetails->tracking_no)) {
                    $pilgrimInfo = DB::table(HMIS_DB . '.hmis_pilgrims')->where('tracking_no', $excelDetails->tracking_no)
                            ->first(['id', 'full_name_bangla']);
                } else {
                    $pilgrimInfo = Pilgrim::where('tracking_no', $excelDetails->tracking_no)
                            ->where('serial_no', $serial_no)
                            ->first(['id', 'full_name_bangla']);
                }
                */

                $sbStatusInfo = SbStatus::where('status_code', $excelDetails->result)->first(['id', 'status']);
                if (!empty($excelDetails->result))
                {
                    isset($count_status[$excelDetails->result]) ? $count_status[$excelDetails->result] ++ : $count_status[$excelDetails->result] = 1;
                }
                $pilgrimIn[$excelDetails->tracking_no] = $pilgrimInfo;
                $sbStatus[$excelDetails->tracking_no] = $sbStatusInfo;
            }
        } else {
            Session::flash('error', 'Your file is empty, please upload a valid file');
            return redirect('/sb/csv-list');
        }

        $sbStatusAll = SbStatus::where('id', '!=', 1)->lists('status', 'status_code');

        return view("sb::upload-verification", compact('excelData', 'districts', 'districts2', 'pilgrimIn', 'sbStatus', 'sbStatusAll', 'excelUrl', 'count_status','has_error_rec'));
    }

    private function districtValidationByTrackingNumber($tracking_no,$district_id)
    {
        return Pilgrim::where('tracking_no',$tracking_no)
            ->where(function($query) use($district_id) {
                if ($district_id)
                {
                    $query->orWhere('pass_district', $district_id);
                    $query->orWhere('district_id', $district_id);
                }
            })
            ->count();
    }

    public function saveVerifications(Excel $excel, Request $request, SbCsv $sbCSV) {

        $this->validate($request, [
            'district' => 'required',
            'sbUser' => 'required',
            'refNo' => 'required'
        ]);


        try {
            $data = $request->all();
            if (!empty($data['excelUrl']))
            {
                $getFilePath = Encryption::decode($data['excelUrl']);
                if (!file_exists($getFilePath))
                {
                    Session::flash('error', 'Sorry! File is not exist.');
                    return redirect('/sb/csv-list');
                }
            }
            else
            {
                Session::flash('error', 'Sorry! File is not exist.');
                return redirect('/sb/csv-list');
            }

            if(Auth::user()->user_type == "7x713" && $request->get('district') != Auth::user()->district)
            {
                Session::flash('error', 'Sorry! District not match.[DIS1001]');
                return redirect('/sb/csv-list');
            }



            $extension = pathinfo($getFilePath, PATHINFO_EXTENSION);
            $excelData = $excel->selectSheetsByIndex(0)->load($getFilePath)->get();
            $sbCSV->district_id = $request->get('district');
            $sbCSV->sb_user_id = $request->get('sbUser');
            $sbCSV->ref_no = $request->get('refNo');
            $sbCSV->file_ext = $extension;
            $sbCSV->status = 0;
            $sbCSV->save();
            $newTracking_no = CommonFunction::generateTrackingID('S', $sbCSV->id);
            $sbCSV->tracking_no = strtoupper($newTracking_no);
            $sbCSV->save();

            DB::beginTransaction();
            $failRecords = array();
            $successRedords = array();


            foreach ($excelData as $excelRow)
            {
                $tracking_no = $excelRow->get('tracking_no');
                $getPilgrim = Pilgrim::where('tracking_no', $tracking_no)->where('pilgrims.is_archived',0)->first();

                /*
                $getPilgrim = array();
                $hmis_pilgrim = DB::table(HMIS_DB . '.hmis_pilgrims')->where('tracking_no', $tracking_no)->first();
                if(isset($hmis_pilgrim->id))
                {
                    $getPilgrim = $hmis_pilgrim;
                }
                else
                {
                    $getPilgrim = Pilgrim::where('tracking_no', $tracking_no)->where('pilgrims.is_archived',0)->first();
                }
                */

                /*
                if ($this->isHMIS($tracking_no)) {
                    $getPilgrim = DB::table(HMIS_DB . '.hmis_pilgrims')->where('tracking_no', $tracking_no)->first();
                } else {
                    $getPilgrim = Pilgrim::where('tracking_no', $tracking_no)->first();
                }
                */


                if($getPilgrim)
                {
                    $results = $excelRow->result;
                    /*
                     * if investigator is Special Branch of Police Field Investigator (SB) , then the district of pilgrim and his distict should be match
                     */
                    if(Auth::user()->user_type == "7x713")
                    {
                        if(!$this->districtValidationByTrackingNumber($excelRow->tracking_no,Auth::user()->district))
                        {
                            Session::flash('error', 'Sorry! District not match.[DIS1002]');
                            return redirect('/sb/csv-list');
                        }
                    }

                    $getSbStutusId = SbStatus::where('status_code', $results)->first(['id']);
                    $CsvDetails = new CsvDetails();
                    $CsvDetails->sb_csv_id = $sbCSV->id;
                    $CsvDetails->pilgrim_id = $getPilgrim->id;
                    $CsvDetails->sb_status_id = $getSbStutusId->id;
                    $CsvDetails->tracking_no = strtoupper($excelRow->tracking_no);
                    $CsvDetails->serial_no = $excelRow->vr_no;
                    $CsvDetails->name = $excelRow->pilgrimnameinbangla;
                    $CsvDetails->result = $results;
                    $CsvDetails->ref_no = $excelRow->memo_no;
                    $CsvDetails->date = $excelRow->memo_date;
                    $CsvDetails->save();
                    $successRedords[$tracking_no] = $excelRow;
                }
                else
                {
                    $failRecords[$tracking_no] = $excelRow;
                }
            }
            $msg = "You have ";
            if($successRedords)
            {
                $msg .= $this->getSbExcelMessage($successRedords,$excel,$newTracking_no,$extension,$recordType='success');
            }
            if($failRecords)
            {
                if($msg !== "You have ")
                {
                    $msg.=', and ';
                }
                $msg .= $this->getSbExcelMessage($failRecords,$excel,$newTracking_no,$extension,$recordType='fail');
            }
            /*
            $msg = "You have";
            if ($successRedords)
            {
                $cout = 1;
                $excelSuccessData = [
                    [
                        'Tracking No',
                        'Serial no',
                        'Name',
                        'Result',
                        'Ref. No',
                        'Date'
                    ]
                ];
                foreach($successRedords as $failRecord)
                {
                    $excelSuccessData[$cout][] = $failRecord->tracking_no;
                    $excelSuccessData[$cout][] = $failRecord->vr_no;
                    $excelSuccessData[$cout][] = $failRecord->pilgrimnameinbangla;
                    $excelSuccessData[$cout][] = $failRecord->result;
                    $excelSuccessData[$cout][] = $failRecord->memo_no;
                    $excelSuccessData[$cout][] = $failRecord->memo_date;
                    $cout++;
                }

                $excel->create('sb_' . $newTracking_no . '_success', function($excel) use($excelSuccessData) {
                    $excel->sheet('Sheetname', function($sheet) use($excelSuccessData) {
                        $sheet->fromArray($excelSuccessData);
                    });
                })->store($extension, public_path('/sbupload/'));

                $msg.=' ' . count($successRedords) . ' success records , you can download <a href="/sbupload/sb_' . $newTracking_no . '_success.' . $extension . '" title="Download success records">click here</a>';
            }
            if ($failRecords) {

                $cou = 1;
                $excelErrorData = [
                    [
                        'Tracking No',
                        'Serial no',
                        'Name',
                        'Result',
                        'Ref. No',
                        'Date'
                    ]
                ];
                foreach ($failRecords as $failRecord) {
                    $excelErrorData[$cou][] = $failRecord->tracking_no;
                    $excelErrorData[$cou][] = $failRecord->vr_no;
                    $excelErrorData[$cou][] = $failRecord->pilgrimnameinbangla;
                    $excelErrorData[$cou][] = $failRecord->result;
                    $excelErrorData[$cou][] = $failRecord->memo_no;
                    $excelErrorData[$cou][] = $failRecord->memo_date;
                    $cou++;
                }

                $excel->create('sb_' . $newTracking_no . '_error', function($excel) use($excelErrorData) {
                    $excel->sheet('Sheetname', function($sheet) use($excelErrorData) {
                        $sheet->fromArray($excelErrorData);
                    });
                })->store($extension, public_path('/sbupload/'));
                if ($msg !== 'You have')
                    $msg.=', and ';
                $msg.= ' ' . count($failRecords) . ' failed records, you can download <a href="/sbupload/sb_' . $newTracking_no . '_error.' . $extension . '" title="Download fail records">click here</a>.';
            }

            */


            rename("{$getFilePath}", public_path('/sbupload/sb_') . "{$newTracking_no}_uploaded.{$extension}");
            DB::commit();
            Session::flash('success', $msg);

            return redirect('/sb/csv-list');
        }
        catch (\Exception $e)
        {
            DB::rollback();
            //echo $e->getMessage() . '-' . $e->getLine();
            Session::flash('error', 'Sorry! Somthing Wrong.- ['.$e->getMessage() . '-' . $e->getLine().']');
            return redirect('/sb/csv-list');
        }
    }


    private function getSbExcelMessage($redords,$excel,$tracking_no,$extension,$recordType='')
    {
        $excelData = [
            [
                'Tracking No',
                'Serial no',
                'Name',
                'Result',
                'Ref. No',
                'Date'
            ]
        ];

        $count = 1;
        foreach($redords as $record)
        {
            $excelData[$count][] = $record->tracking_no;
            $excelData[$count][] = $record->vr_no;
            $excelData[$count][] = $record->pilgrimnameinbangla;
            $excelData[$count][] = $record->result;
            $excelData[$count][] = $record->memo_no;
            $excelData[$count][] = $record->memo_date;
            $count++;
        }

        $excel->create('sb_' . $tracking_no . '_success', function($excel) use($excelData) {
            $excel->sheet('Sheetname', function($sheet) use($excelData) {
                $sheet->fromArray($excelData);
            });
        })->store($extension, public_path('/sbupload/'));

        $total_records = count($excelData) - 1;
        if($recordType == 'success')
        {
            $msg = $total_records . ' success records , you can download <a href="/sbupload/sb_' . $tracking_no . '_success.' . $extension . '" title="Download success records">click here</a>';
        }
        else
        {
            $msg = $total_records . ' failed records, you can download <a href="/sbupload/sb_' . $tracking_no . '_error.' . $extension . '" title="Download fail records">click here</a>.';
        }
        return $msg;
    }

    public function sbVerificationView($id) {
        $csvId = Encryption::decodeId($id);
        $getCsvInfo = SbCsv::LeftJoin('area_info', 'area_info.area_id', '=', 'sb_csv.district_id')
                ->leftJoin('users', 'users.id', '=', 'sb_csv.sb_user_id')
                ->where('sb_csv.id', $csvId)
                ->orderBy('sb_csv.id', 'ASC')
                ->first(['sb_csv.tracking_no', 'sb_csv.district_id', 'sb_csv.sb_user_id', 'sb_csv.ref_no', 'sb_csv.file_ext', 'sb_csv.created_by', 'sb_csv.status', 'sb_csv.created_by', 'area_info.area_nm', 'area_info.area_nm_ban', 'users.user_full_name']);



        $getCsvDetails = CsvDetails::where('sb_csv_id', $csvId)->orderBy('id', 'ASC')->get();

        //dd($csvId);

        $count_status = array();
        if (!empty($getCsvDetails)) {
            foreach ($getCsvDetails as $sbStatusInfo) {
                isset($count_status[$sbStatusInfo->result]) ? $count_status[$sbStatusInfo->result] ++ : $count_status[$sbStatusInfo->result] = 1;
            }
        }
        return view("sb::sb-verification-vew", compact('getCsvDetails', 'getCsvInfo', 'count_status'));
    }

    public function downloadSbCsv(Excel $excel, $id, Request $request) {
        $csvId = Encryption::decodeId($id);
        $getCsvInfo = SbCsv::where('id', $csvId)->first(['tracking_no']);
        $data = $request->all();

        $cou = 1;
        $excelErrorData = [
            [
                'Tracking No',
                'Serial no',
                'Name',
                'Result',
                'Ref. No',
                'Date'
            ]
        ];

        if (!empty($data['selectSBReport'])) {
            foreach ($data['selectSBReport'] as $selectSBReport) {
                $getCsvDetails = CsvDetails::where('sb_csv_id', $csvId)->where('tracking_no', $selectSBReport)->orderBy('id', 'ASC')->get();
                foreach ($getCsvDetails as $failRecord) {
                    $excelErrorData[$cou][] = $failRecord->tracking_no;
                    $excelErrorData[$cou][] = $failRecord->serial_no;
                    $excelErrorData[$cou][] = $failRecord->name;
                    $excelErrorData[$cou][] = $failRecord->result;
                    $excelErrorData[$cou][] = $failRecord->ref_no;
                    $excelErrorData[$cou][] = $failRecord->date;
                    $cou++;
                }
            }
        } else {
            $getCsvDetails = CsvDetails::where('sb_csv_id', $csvId)->orderBy('id', 'ASC')->get();
            foreach ($getCsvDetails as $failRecord) {
                $excelErrorData[$cou][] = $failRecord->tracking_no;
                $excelErrorData[$cou][] = $failRecord->serial_no;
                $excelErrorData[$cou][] = $failRecord->name;
                $excelErrorData[$cou][] = $failRecord->result;
                $excelErrorData[$cou][] = $failRecord->ref_no;
                $excelErrorData[$cou][] = $failRecord->date;
                $cou++;
            }
        }

        $excel->create('sb_csv_download', function($excel) use($excelErrorData) {
            $excel->sheet('Sheetname', function($sheet) use($excelErrorData) {
                $sheet->fromArray($excelErrorData);
            });
        })->export('xls');
    }

    public function approveVerification($id) {
        try {
            $csvId = Encryption::decodeId($id);
            $getCsvInfo = SbCsv::where('id', $csvId)->orderBy('id', 'ASC')->first();
            $getCsvDetails = CsvDetails::leftJoin('sb_status', 'sb_status.id', '=', 'sb_csv_details.sb_status_id')
                    ->where('sb_csv_details.sb_csv_id', $csvId)->orderBy('id', 'ASC')
                    ->get(['sb_csv_details.*', 'sb_status.id as sb_status_id']);

            DB::beginTransaction();
            foreach ($getCsvDetails as $singleData) {

                $vr_noExp = explode('-', $singleData->serial_no);
                if (count($vr_noExp) > 1) {
                    $serial_no = $vr_noExp[1];
                } else {
                    $serial_no = $singleData->serial_no;
                }

                /*
                $hmis_pilgrim = DB::table(HMIS_DB . '.hmis_pilgrims')->where('tracking_no', $singleData->tracking_no)->first();
                if($hmis_pilgrim)
                {
                    $pilgrim = $hmis_pilgrim;
                    DB::table(HMIS_DB . '.hmis_pilgrims')->where('tracking_no', $singleData->tracking_no)->update(array(
                        'sb_status_id' => $singleData->sb_status_id,
                        'sb_status_by' => Auth::user()->id,
                        'sb_ref_no_2' => $singleData->ref_no,
                        'sb_data_status' => 'Published',
                        'updated_by' => CommonFunction::getUserId()
                    ));
                }
                */

                $prp_pilgrim = Pilgrim::where('tracking_no', $singleData->tracking_no)->where('pilgrims.is_archived',0)->first();
                if($prp_pilgrim)
                {
                    $pilgrim = $prp_pilgrim;
                    $pilgrim->sb_status_id = $singleData->sb_status_id;
                    $pilgrim->sb_status_by = Auth::user()->id;
                    $pilgrim->sb_ref_no_2 = $singleData->ref_no;
                    $pilgrim->sb_data_status = 'Published';
                    $pilgrim->save();
                }
                if(isset($pilgrim) && $pilgrim)
                {
                    $sb = New Sb();
                    $sb->pilgrim_id = $pilgrim->id;
                    $sb->status_id = $singleData->sb_status_id;
                    $sb->sb_ref_no = $singleData->ref_no;
                    $sb->details = '';
                    $sb->save();
                }
            }
            if (isset($sb) && $sb) {
                $getCsvInfo->status = 1;
                $getCsvInfo->save();
                DB::commit();
                Session::flash('success', 'Successfully SB Report approved.');
                return redirect('sb/csv-list');
            }
            Session::flash('error', 'Operation Failed.');
            return redirect('/sb/csv-list');
        } catch (\Exception $e) {
            DB::rollback();
            echo 'Error Code'.$e->getCode().' Message'.$e->getMessage() . '-' . $e->getLine();
            dd($e);
            exit;
            Session::flash('error', 'Sorry! Something Wrong.');
            return redirect('/sb/csv-list');
        }
    }

    //When completing registration, to get thana after selecting district by UNO user
    public function get_sb_user_by_district_id(Request $request) {
        $district_id = $request->get('districtId');
        $sbUsers = UsersModel::where('district', $district_id)->whereIn('user_type', array('7x711', '7x712', '7x713'))->orderBy('id', 'ASC')->lists('user_full_name', 'id');
        $data = ['responseCode' => 1, 'data' => $sbUsers];
        return response()->json($data);
    }

    public function getPilgrimList($param, Sb $sb, Request $request) {
        $mode = ACL::getAccsessRight('sb', 'V');
        $list = $sb->getList($param, $request);
        return Datatables::of($list, $param)
//                        ->filter(function ($instance) use ($request) {
//                            if ($request->has('district')) {
//                                $instance->collection = $instance->collection->filter(function ($row) use ($request) {
//                                    if($request->get('address_type')=='Permanent')
//                                        return Str::contains($row['per_district'], $request->get('district')) ? true : false;
//                                    else
//                                        return Str::contains($row['district'], $request->get('district')) ? true : false;
//                                });
//                            }
//
//                            if ($request->has('thana')) {
//                                $instance->collection = $instance->collection->filter(function ($row) use ($request) {
//
//                                    if($request->get('address_type')=='Permanent')
//                                        return Str::contains($row['per_police_station'], $request->get('thana')) ? true : false;
//                                    else
//                                        return Str::contains($row['police_station'], $request->get('thana')) ? true : false;
//
//                                });
//                            }
//                        })
                        ->addColumn('action', function ($list) use ($param, $mode) {
                            if ($mode) {
                                $button = '<a href="' . url('pilgrim-profile/' . Encryption::encodeId($list->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                                return $button;
                            } else
                                return '';
                        })
                        ->addColumn('age', function ($list) {

                            return Carbon::createFromFormat('Y-m-d', $list->birth_date)->diffInYears() . 'Y';
                        })
                        ->addColumn('district', function ($list) {
                            $resident = $list->resident != 'Bangladeshi' ? ' (' . $list->nationality2 . ')' : '';
                            return $list->police_station . ', ' . $list->district . '<br/>' . $resident;
                        })
                        ->editColumn('is_govt', function ($list) {
                            return $list->is_govt . '-' . $list->serial_no;
                        })
                        ->removeColumn('id')
                        ->make(true);
    }

    public function getPilgrimModalList($param, Sb $sb, Request $request) {
        $mode = ACL::getAccsessRight('sb', 'V');
        $list = $sb->getListNew($request);
        return Datatables::of($list, $param)
                        ->addColumn('#', function ($list) {
                            return '<input type="checkbox" value="' . $list->id . '" class="sb_pilgim_assign_checkbox" name="pilgrimIds[]">';
                        })
                        ->addColumn('age', function ($list) {
                            return Carbon::createFromFormat('Y-m-d', $list->birth_date)->diffInYears() . 'Y';
                        })
                        ->addColumn('district', function ($list) {
                            return $list->police_station . ', ' . $list->district;
                        })
                        ->editColumn('is_govt', function ($list) {
                            return $list->is_govt . '-' . $list->serial_no;
                        })
                        ->addColumn('action', function ($list) use ($param, $mode) {
                            if ($mode) {
                                $button = '<a href="' . url('pilgrim-profile/' . Encryption::encodeId($list->id)) . '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
                                return $button;
                            } else
                                return '';
                        })
                        ->removeColumn('id', 'police_station')
                        ->make(true);
    }

    public function create($id) {
        $pilgrim_id = Encryption::decodeId($id);
        $pilgrim_pic = CommonFunction::getPicture('pilgrim', $pilgrim_id);
        $pilgrim_info = Pilgrim::where("id", $pilgrim_id)
                        ->where('pilgrims.is_archived',0)
                        ->where("pilgrims.is_archived", 0)->first();
        $sb_status = ['' => 'Select one'] + SbStatus::where('id', '!=', 1)->lists('status', 'id')->all();
        return view('sb::sb-status', compact('pilgrim_info', 'sb_status', 'pilgrim_pic'));
    }

    public function submitSbReport(Request $request) {
        if (!ACL::getAccsessRight('sb', 'RU'))
            die('no access right!');

        $this->validate($request, [
            'sb_status' => 'required',
            'reference' => 'required',
            'tracking_no' => 'required',
            'pilgrim_id' => 'required',
        ]);
        try {
            DB::beginTransaction();
            $tracking_no = Encryption::decodeId($request->get('tracking_no'));
            $pilgrim_id = Encryption::decodeId($request->get('pilgrim_id'));
            $getPilgrim = Pilgrim::where('tracking_no', $tracking_no)->where('pilgrims.is_archived',0)->first();


            if ($pilgrim_id == $getPilgrim->id) {

                $pilgrim = Pilgrim::findOrFail($getPilgrim->id);
                $pilgrim->sb_status_id = $request->get('sb_status');
                $pilgrim->sb_status_by = Auth::user()->id;
                $pilgrim->sb_ref_no_2 = $request->get('reference');

                if ($request->get('report_type') == 'send') {
                    $pilgrim->sb_data_status = 'Sent';
                } else {
                    $pilgrim->sb_data_status = 'Draft';
                }
                $pilgrim->save();
                $sb = New Sb();
                $sb->pilgrim_id = $getPilgrim->id;
                $sb->status_id = $request->get('sb_status');
                $sb->sb_ref_no = $request->get('reference');
                $sb->details = $request->get('details');
                $sb->save();
                if ($sb) {
                    Session::flash('success', 'SB Report Insert Successfully');
                } else {
                    Session::flash('error', 'Sorry data not Inserted, Please Try again');
                }
            } else {
                Session::flash('error', "Don't try to bad request. You are noticed.");
            }
            DB::commit();
            return redirect('pilgrim-profile/' . Encryption::encodeId($pilgrim_id));
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Sorry! Something Wrong.');
            return redirect('/reports/create');
        }
    }

    public function searchPilgrim(Request $request, Sb $sb) {
        $search_result = $sb->getSearchList($request->get('q'));
        return view("sb::search-list", compact('search_result'));
    }

    public function newAssign() {
        $areaField = 'area_nm_ban';
        $areaId = 'area_id';
        $sb_status = SbStatus::where('id', '=', 1)->get();
        $thana = ['' => 'All'];
        $user = ['' => 'All'];
        if (Auth::user()->user_type == '7x712') {
            $districtWithId = ['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy($areaField)->lists($areaField, $areaId)->all();
        } else if (Auth::user()->user_type == '7x711') {
            $districtWithId = ['' => 'Select one'] + SbDistricts::where('user_id', Auth::user()->id)
                            ->where('area_type', 2)
                            ->leftjoin('area_info', 'area_info.area_id', '=', 'sb_districts.district_id')
                            ->orderBy($areaField)->lists($areaField, $areaId)
                            ->all();
        } else {
            $district_name = AreaInfo::where('area_id', Auth::user()->district)->first();
            if ($district_name) {
                $district_name = $district_name->area_nm_ban;
            }
            $thana = ['' => 'All'] + AreaInfo::where(['area_type' => 3, 'pare_id' => Auth::user()->district])->orderBy($areaField)->lists($areaField, $areaField)->all();
            ;
        }
        return view('sb::assign-new-pilgrim', compact('sb_status', 'districts', 'districtWithId', 'thana', 'user', 'district_name'));
    }

    public function ajax($type, Request $request) {
        if ($type == 'sb-assign-pilgrim') {
            if (!ACL::getAccsessRight('sb', 'AS'))
                die('no access right!');
            $pilgrims_id = $request->get('pilgrims_id');
            $dataSb = array(
                'district_id' => $request->get('districtId'),
                'assigned_to' => $request->get('userId'),
                'status_id' => 2,
                'details' => $request->get('comment'),
                'sb_ref_no' => $request->get('reference'),
                'created_by' => CommonFunction::getUserId()
            );
            $dataPilgrim = array(
                'sb_district_id' => $request->get('districtId'),
                'sb_assigned_to' => $request->get('userId'),
                'sb_status_id' => 2,
                'sb_data_status' => 'Draft',
                'sb_status_by' => CommonFunction::getUserId(),
                'sb_ref_no_1' => $request->get('reference'),
                'updated_by' => CommonFunction::getUserId()
            );
            foreach ($pilgrims_id as $pl_id) {
                $dataSb['pilgrim_id'] = $pl_id;
                $insert = Sb::create($dataSb);
                $update = Pilgrim::where('id', $pl_id)->where('pilgrims.is_archived',0)->update($dataPilgrim);
            }

            Session::flash('success', 'Successfully Assigned the Pilgrims.');
        } elseif ($type == 'sb-switch-assigned-pilgrim') {
            if (!ACL::getAccsessRight('sb', 'E'))
                die('no access right!');
            $dataSb = array(
                'pilgrim_id' => $request->get('pilgrim_id'),
                'district_id' => $request->get('districtId'),
                'assigned_to' => $request->get('userId'),
                'status_id' => 2,
                'details' => $request->get('comment'),
                'sb_ref_no' => $request->get('reference'),
                'created_by' => CommonFunction::getUserId()
            );
            $dataPilgrim = array(
                'sb_district_id' => $request->get('districtId'),
                'sb_assigned_to' => $request->get('userId'),
                'sb_status_id' => 2,
                'sb_data_status' => 'Draft',
                'sb_status_by' => CommonFunction::getUserId(),
                'sb_ref_no_1' => $request->get('reference'),
                'sb_ref_no_2' => '',
                'updated_by' => CommonFunction::getUserId()
            );
            $insert = Sb::create($dataSb);
            $update = Pilgrim::where('id', $request->get('pilgrim_id'))->where('pilgrims.is_archived',0)->update($dataPilgrim);
            Session::flash('success', 'Save Change Succesfully.');
        }
        $data = ['responseCode' => 1, 'data' => array()];
        return response()->json($data);
    }

    public function switchAssigned() {
        $areaField = 'area_nm_ban';
        $areaId = 'area_id';
        $sb_status = SbStatus::where('id', '=', 1)->get();
        $thana = ['' => 'All'];
        $user = ['' => 'All'];
        $districtWithId = []; //['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy($areaField)->lists($areaField, $areaId)->all();
        if (Auth::user()->user_type == '7x712') {
            $districts = ['' => 'All'] + AreaInfo::where('area_type', 2)->orderBy($areaField)->lists($areaField, $areaField)->all();
        } else if (Auth::user()->user_type == '7x711') {
            $districts = ['' => 'All'] + SbDistricts::where('user_id', Auth::user()->id)
                            ->where('area_type', 2)
                            ->leftjoin('area_info', 'area_info.area_id', '=', 'sb_districts.district_id')
                            ->orderBy($areaField)->lists($areaField, $areaField)->all();
        } else {
            $district_name = AreaInfo::where('area_id', Auth::user()->district)->first();
            if ($district_name) {
                $district_name = $district_name->area_nm_ban;
            }
            $thana = ['' => 'All'] + AreaInfo::where(['area_type' => 3, 'pare_id' => Auth::user()->district])->orderBy($areaField)->lists($areaField, $areaField)->all();
            ;
        }
        return view('sb::switch-assigned-pilgrim', compact('sb_status', 'districts', 'districtWithId', 'thana', 'user', 'district_name'));
    }

    public function searchReportByRefNo(Request $request) {

        $reference_no = trim($request->get('reference_no'));
        $this->validate($request, [
            'reference_no' => 'required'
        ]);
        $pilgrimInfo = array();
        $sb_details = array();
        $pilgrim_pic = array();
        // getting  pilgrims info for sb admin or sbp or zonal user
        if (Auth::user()->user_type == '7x712' || Auth::user()->user_type == '7x711') {
            $pilgrimInfo = Pilgrim::leftJoin('sb_status', 'sb_status.id', '=', 'pilgrims.sb_status_id')
                    ->where('sb_ref_no_2', $reference_no)
                    ->whereIn('sb_status_id', [3, 4, 5])
                    ->where("sb_data_status", 'Sent')
                    ->where('pilgrims.is_archived',0)
                    ->select('pilgrims.*', 'sb_status.status_en')
                    ->get();
        } else if (Auth::user()->user_type == '7x713') {
            $pilgrimInfo = Pilgrim::leftJoin('sb_status', 'sb_status.id', '=', 'pilgrims.sb_status_id')
                    ->where('sb_ref_no_2', $reference_no)
                    ->whereIn('sb_status_id', [3, 4, 5])
                    ->Where(function($query) {
                        $query->where('pilgrims.sb_district_id', Auth::user()->district)
                        ->orwhere('pilgrims.sb_assigned_to', Auth::user()->id);
                    })
                    ->where("sb_data_status", 'Draft')
                    ->where('pilgrims.is_archived',0)
                    ->select('pilgrims.*', 'sb_status.status_en')
                    ->get();
        } else {
            
        }
        $error_msg = '';
        if (count($pilgrimInfo) > 0) {
            foreach ($pilgrimInfo as $pilgrim) {
                $sb_details[$pilgrim->id] = Sb::where('pilgrim_id', $pilgrim->id)
                        ->orderBy('created_at', 'desc')
                        ->pluck('details');
                $pilgrim_pic[$pilgrim->id] = CommonFunction::getPicture('pilgrim', $pilgrim->id);
            }
        } else {
            $error_msg = 'Pilgrims not found by the Investigation Ref. No.';
        }
        return view('sb::sb-report-search', compact('pilgrimInfo', 'pilgrim_pic', 'sb_details', 'reference_no', 'error_msg'));
    }

    public function sendPublishSbReport(Request $request) {
        $this->validate($request, [
            'reference_no' => 'required'
        ]);
        $reference_no = Encryption::decode($request->get('reference_no'));

        $pilgrimInfo = null;
        if (Auth::user()->user_type == '7x712' || Auth::user()->user_type == '7x711') {
            $update = Pilgrim::where('sb_ref_no_2', $reference_no)
                    ->where("sb_data_status", 'Sent')
                    ->whereIn('sb_status_id', [3, 4, 5])
                    ->where('pilgrims.is_archived',0)
                    ->update(['sb_data_status' => 'Published']);

            Session::flash('success', 'Report Published Successfully');
        } else if (Auth::user()->user_type == '7x713') {
            CommonFunction::createAuditLog('SB.send-report', $request);
            $update = Pilgrim::where('sb_ref_no_2', $reference_no)
                    ->where("sb_data_status", 'Draft')
                    ->whereIn('sb_status_id', [3, 4, 5])
                    ->where('pilgrims.is_archived',0)
                    ->update(['sb_data_status' => 'Sent']);
            Session::flash('success', 'Report Sent Successfully');
        } else {
            
        }
        return view('sb::sb-report-search', compact('reference_no'));
    }

    public function sendPublishSingleReport($pilgrim_id, Request $request) {

        $id = Encryption::decodeId($pilgrim_id);
        if (Auth::user()->user_type == '7x712' || Auth::user()->user_type == '7x711') {
            $update = Pilgrim::where('id', $id)
                    ->where("sb_data_status", 'Sent')
                    ->where('pilgrims.is_archived',0)
                    ->whereIn('sb_status_id', [3, 4, 5])
                    ->update(['sb_data_status' => 'Published']);

            Session::flash('success', 'Report Published Successfully');
        } else if (Auth::user()->user_type == '7x713') {
            CommonFunction::createAuditLog('SB.send-report', $request, $id);
            $update = Pilgrim::where('id', $id)
                    ->where("sb_data_status", 'Draft')
                    ->where('pilgrims.is_archived',0)
                    ->whereIn('sb_status_id', [3, 4, 5])
                    ->update(['sb_data_status' => 'Sent']);
            Session::flash('success', 'Report Sent Successfully');
        } else {
            
        }
        return redirect('pilgrim-profile/' . Encryption::encodeId($id));
    }

    public function downloadVerificationReport() {
        $statuses = SbStatus::where('downloadable', '1')
                ->get(['status_code', 'id']);

        $seasons = HajjSessions::where('state', 'active')
                ->orderBy('state')
                ->get(['id', 'caption'])
                ->all();

        return view("sb::download-vr", compact('statuses', 'seasons'));
    }
    
    private function downloadQuery($status_id, $season_id,$loadfile=1)
    {
        $master_table = '';
        $join = '';
        $and = ' AND sb.status = 1';

        if(Auth::user()->user_type == "7x713")
        {
            $district_id = Auth::user()->district;
            $and = " AND sb.status = 1 and (p.district_id = $district_id OR p.pass_district = $district_id)" ;
        }

        $limit = ($loadfile <= 1) ? "LIMIT 60000" : "LIMIT 60000,200000";
        $where = " WHERE p.reg_payment_status=12";

        /*
        if($season_id >= 1)
        {
            $master_table = HMIS_DB.'.hmis_pilgrims p';
        }
        else
        {
            $master_table = 'pilgrims p';
        }
        */

        $master_table = 'pilgrims p';
        if($season_id == 1)
        {
            if($status_id == 16)
            {
                /*
                $join .= " INNER JOIN sb_csv_details scd ON scd.tracking_no=p.tracking_no";
                $join .= " INNER JOIN sb_csv sb ON sb.id=scd.sb_csv_id";
                $and .= ' AND p.serial_no = 0';
                $where = " WHERE 1 ";
                */
                $join .= " LEFT JOIN sb_csv_details scd ON scd.tracking_no=p.tracking_no";
                $join .= " LEFT JOIN sb_csv sb ON sb.id=scd.sb_csv_id";
                $where = " WHERE 1 ";
                $and = '';
            }
            else
            {
                $join .= " LEFT JOIN sb_csv_details scd ON scd.tracking_no=p.tracking_no AND scd.sb_status_id = '$status_id'";
                $join .= " LEFT JOIN sb_csv sb ON sb.id=scd.sb_csv_id";
            }
        }
        else
        {
            $join .= " LEFT JOIN sb_csv_details scd ON scd.tracking_no=p.tracking_no AND scd.sb_status_id = '$status_id'";
            $join .= " LEFT JOIN sb_csv sb ON sb.id=scd.sb_csv_id";
        }
        $sql = "SELECT
                    (CASE WHEN p.is_govt='Government' THEN CONCAT('G-',p.serial_no) ELSE CONCAT('NG-',p.serial_no) END) 'PreRegSerial',
                        p.tracking_no 'TrackingNo',
                        full_name_bangla 'PilgrimNameinBangla',
                        full_name_english 'PilgrimNameinEnglish',
                        father_name 'FatherName',
                        IFNULL(pf.name_ban,'') Occupation,
                        birth_date DoB,
                        (CASE WHEN national_id IS NULL THEN birth_certificate ELSE national_id END) 'NID_BRN',
                        a1.area_nm_ban 'PerDistrict',
                        a2.area_nm_ban 'PermanentThana',
                        REPLACE(REPLACE(CONCAT(pass_village,'; ',a2.area_nm,'; ',a1.area_nm),'\n',' '),',',';') 'PermanentAddress',
                        p.mobile Mobile,
                        REPLACE(REPLACE(CONCAT(village_ward,'; ',police_station,'; ',district),'\n',' '),',',';') 'PresentAddress',
                        scd.result
                        FROM $master_table
                        LEFT JOIN area_info a1 ON p.pass_district=a1.area_id AND a1.area_type=2
                        LEFT JOIN area_info a2 ON p.pass_thana=a2.area_id AND a2.area_type=3
                        LEFT JOIN agency ha ON p.reg_agency_id=ha.id
                        LEFT JOIN occupation pf ON p.occupation=pf.id
                        $join
                        $where
                        $and
                    ORDER BY p.serial_no $limit";

        return $sql;
    }

    public function downloadSbData($status_id, $season_id, $loadfile = 0, Excel $excel) {

        $query = $this->downloadQuery($status_id, $season_id,$loadfile);
        $data = DB::select($query);

        $cout = 1;
        $excelData = [
            [
                'Pre-Reg. Serial',
                'Tracking No',
                'Pilgrim Name in Bangla',
                'Pilgrim Name in English',
                'Father Name',
                'Occupation',
                'DoB',
                'NID/BRN',
                'Per District',
                'Permanent Thana',
                'Permanent Address',
                'Mobile',
                'Present Address',
                'Result'
            ]
        ];
        if(isset($data[0]))
        {
            foreach ($data as $record)
            {
                $excelData[$cout][] = $record->PreRegSerial;
                $excelData[$cout][] = $record->TrackingNo;
                $excelData[$cout][] = $record->PilgrimNameinBangla;
                $excelData[$cout][] = $record->PilgrimNameinEnglish;
                $excelData[$cout][] = $record->FatherName;
                $excelData[$cout][] = $record->Occupation;
                $excelData[$cout][] = $record->DoB;
                $excelData[$cout][] = $record->NID_BRN;
                $excelData[$cout][] = $record->PerDistrict;
                $excelData[$cout][] = $record->PermanentThana;
                $excelData[$cout][] = $record->PermanentAddress;
                $excelData[$cout][] = $record->Mobile;
                $excelData[$cout][] = $record->PresentAddress;
                $excelData[$cout][] = $record->result;
                $cout++;
            }
        }

        //dd($excelData);


        $excel->create('sb_' . date('YmdHis') . '_list', function($excel) use($excelData) {
            $excel->sheet('Sheetname', function($sheet) use($excelData) {
                $sheet->fromArray($excelData);
            });
        })->export('xls');
    }

    public function isHMIS($trakingId) {
        $firstCharacter = substr($trakingId, 0, 1);
        return ($firstCharacter == 'H') ? true : false;
    }

    public function countDownloadSbData(Request $request) {
        $status_id = $request->get('sb_status');
        $season_id = $request->get('season');
        $master_table = '';
        $join = '';
        $and = ' AND sb.status = 1';

        if(Auth::user()->user_type == "7x713")
        {
            $district_id = Auth::user()->district;
            $and = " AND sb.status = 1 and (p.district_id = $district_id OR p.pass_district = $district_id)" ;
        }
        $where = " WHERE p.reg_payment_status=12";

        /*
        if($season_id >= 1)
        {
            $master_table = HMIS_DB.'.hmis_pilgrims p';
        }
        else
        {
            $master_table = 'pilgrims p';
        }
        */

        $master_table = 'pilgrims p';
        if($season_id == 1)
        {
            if($status_id == 16)
            {
                $join .= " LEFT JOIN sb_csv_details scd ON scd.tracking_no=p.tracking_no";
                $join .= " LEFT JOIN sb_csv sb ON sb.id=scd.sb_csv_id";
                #$and .= ' AND p.serial_no = 0';
                $where = " WHERE 1 ";
                $and = '';
            }
            else
            {
                $join .= " LEFT JOIN sb_csv_details scd ON scd.tracking_no=p.tracking_no AND scd.sb_status_id = '$status_id'";
                $join .= " LEFT JOIN sb_csv sb ON sb.id=scd.sb_csv_id";
            }
        }
        else
        {
            $join .= " LEFT JOIN sb_csv_details scd ON scd.tracking_no=p.tracking_no AND scd.sb_status_id = '$status_id'";
            $join .= " LEFT JOIN sb_csv sb ON sb.id=scd.sb_csv_id";
        }
        $sql = "SELECT COUNT(p.id) as total_rows FROM $master_table
                        $join
                        $where
                        $and";

        
        $res = DB::select($sql);
        return isset($res[0]->total_rows) ? $res[0]->total_rows : 0;
    }

    /*     * ****************************************End of Controller Class************************************************* */
}
