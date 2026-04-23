<?php namespace App\Modules\Training\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Modules\Settings\Models\Agency;
use App\Modules\Settings\Models\Bank;
use App\Modules\Training\Models\Training;
use App\Modules\Training\Models\TrainingSchedule;
use App\Modules\Training\Models\TrainingVenue;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Users\Models\UsersModel;
use App\Modules\Users\Models\UserTypes;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use phpDocumentor\Reflection\Types\Null_;
use yajra\Datatables\Datatables;
use Illuminate\Support\Facades\Auth;
use App\Modules\Training\Models\TrainingParticipants;
use Maatwebsite\Excel\Excel;

class TrainingController extends Controller {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public $email_sender_add = 'prp@hajj.gov.bd';
	public function __construct()
	{
		if (Session::has('lang'))
			\App::setLocale(Session::get('lang'));

		set_time_limit(-1);
		$email_user = ENV('MAIL_USERNAME', 'prp@hajj.gov.bd');
		$this->email_sender_add = ENV('MAIL_FROM', $email_user);
	}

	public function index()
	{
		return view("Training::index");
	}

	public function getTrainingDetailsData()
	{
		$training_list = Training::all();
		return Datatables::of($training_list)
			->editColumn('user_types',function($training_list){
				$user_types = $training_list->user_types;
				$all_user_type = explode(',',$user_types);
				$type_name = UserTypes::whereIn('id', $all_user_type)->first([DB::raw("GROUP_CONCAT(type_name) as types")]);
				if(in_array('public',$all_user_type)){
					$type_name ='Public, '.$type_name->types;
				}else{
					$type_name = $type_name->types;
				}
				return "<span>". $type_name ."</span>";
			})
			->editColumn('description', function($training_list) {

				//return substr($training_list->description, 0, 50) . '...';
				return $training_list->description;
			})
			->addColumn('action', function ($training_list) {
				return '<a href="' . url('training/view/' . Encryption::encodeId($training_list->id)) .
				'" class="btn btn-xs btn-info"><i class="fa fa-folder-open-o"></i> Open</a>';
			})
			->removeColumn('id')
			->make(true);
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		$userTypes = ['public' => 'Public'] + UserTypes::where('status','active')->lists('type_name', 'id')->all();
		$status = ['active' => 'Active','inactive' => 'Inactive'];
		return view("Training::create",compact("userTypes","status"));
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store(Request $request)
	{
		$this->validate($request, [
			'user_types' => 'required',
			'title' => 'required',
			'description' => 'required',
			'status' => 'required',
		]);

		$user_types = $request->get('user_types');
		$public_user = UserTypes::whereIn('id',$user_types)
			->lists('type_name', 'id')
			->all();
		$public_user = implode(",",$public_user);

		$user_types = implode(",",$user_types);

		try {
			$insert = Training::create(
				array(
					'user_types' => $user_types,
					'public_user_types' => $public_user,
					'title' => $request->get('title'),
					'description' => $request->get('description'),
					'status' => $request->get('status'),
					'created_by' => CommonFunction::getUserId()
				));

			Session::flash('success', 'Data is stored successfully!');
			return redirect('/training/view/'. Encryption::encodeId($insert->id));
		} catch (\Exception $e) {
			Session::flash('error', 'Sorry! Somthing Wrong.');
			return Redirect::back()->withInput();
		}
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{

		$training_id = Encryption::decodeId($id);
		$training = Training::where('id', $training_id)
			->first();
		$user_types = $training->user_types;
		$all_user_type = explode(',',$user_types);
		$type_name = UserTypes::whereIn('id', $all_user_type)->first([DB::raw("GROUP_CONCAT(type_name) as types")]);
		if(in_array('public',$all_user_type)){
			$type_name ='Public, '.$type_name->types;
		}else{
			$type_name = $type_name->types;
		}
		return view("Training::view", compact('training','type_name'));
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		$training_id = Encryption::decodeId($id);
		$training = Training::where('trainings.id', $training_id)
			->first();
		$userTypes = ['' => 'Select User Type','public' => 'Public'] + UserTypes::where('status','active')->lists('type_name', 'id')->all();
		$training_types = explode(",", $training->user_types);
		$select = array();
		foreach ($training_types as $training_type){
			$select[] = $training_type;
		}
		$status = ['active' => 'Active','inactive' => 'Inactive'];
		return view("Training::edit", compact('training','status','userTypes','select'));
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update(Request $request, $id)
	{
		$training_id = Encryption::decodeId($id);
		$this->validate($request, [
			'user_types' => 'required',
			'title' => 'required',
			'description' => 'required',
			'status' => 'required',
		]);

		$user_types = $request->get('user_types');

		$public_user = UserTypes::whereIn('id',$user_types)
			->lists('type_name', 'id')
			->all();
		$user_types= implode(",",$user_types);
		$public_user = implode(",",$public_user);
		try {
			Training::where('id', $training_id)->update(array(
					'user_types' => $user_types,
					'public_user_types' => $public_user,
					'title' => $request->get('title'),
					'description' => $request->get('description'),
					'status' => $request->get('status'),
					'updated_by' => CommonFunction::getUserId()
				));

			Session::flash('success', 'Data is stored successfully!');
			return redirect('/training/view/'. Encryption::encodeId($training_id));
		} catch (\Exception $e) {
			Session::flash('error', 'Sorry! Something Wrong.');
			return Redirect::back()->withInput();
		}
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		//
	}

	public function scheduleList()
	{
		return view("Training::schedule.list");
	}

	public function createSchedule()
	{
		$training_lists = Training::where('status', '=', 'active')
			->orderBy('title')
			->select(DB::raw('CONCAT(title," - ",public_user_types) AS title'), 'id')
			->lists('title', 'id')->all();

		$status = ['1' => 'Active','0' => 'Inactive'];
		return view("Training::schedule.create", compact('training_lists','status'));
	}

	public function storeSchedule(Request $request){
		$this->validate($request, [
			'training_id' => 'required',
			'trainer_name' => 'required',
			'venue_name' => 'required',
			'total_seats' => 'required | numeric | min:2',
			'location' => 'required',
			'start_time' => 'required',
			'end_time' => 'required',
			'status' => 'required',
		]);

		try {
			$insert = TrainingSchedule::create(
				array(
					'training_id' => $request->get('training_id'),
					'trainer_name' => $request->get('trainer_name'),
					'venue' => $request->get('venue_name'),
					'total_seats' => $request->get('total_seats'),
					'location' => $request->get('location'),
					'start_time' => date('Y-m-d H:i:s', strtotime($request->get('start_time'))),
					'end_time' => date('Y-m-d H:i:s', strtotime($request->get('end_time'))),
					'created_by' => CommonFunction::getUserId()
				));

			Session::flash('success', 'Data is stored successfully!');
			return redirect('/training-schedule/view/'. Encryption::encodeId($insert->id));
		}
		catch (\Exception $e) {
			Session::flash('error', 'Sorry! Something Wrong.');
			return Redirect::back()->withInput();
		}
	}

	### All Training Schedule for IT admin
	public function getTrainingScheduleData()
	{
		$schedule_list = TrainingSchedule::leftJoin('trainings','training_schedule.training_id','=','trainings.id')
			->orderBy('created_at','desc')
			->get(['training_schedule.*','trainings.title as training_title', 'trainings.public_user_types as user_type']);

		return Datatables::of($schedule_list)
			->editColumn('status',function($data){
					$status = ($data->status == 1) ? 'Active' : 'Inactive';
					$class = ($data->status == 1) ? 'text-success' : 'text-danger';
					return "<span class='$class'>". $status ."</span>";
			})
			->editColumn('trainer_name',function($data){
					$trainer_name = $data->trainer_name;
					return "<span>". $trainer_name ."</span>";
			})
			->editColumn('venue_name',function($data){
					$venue_name = $data->venue;
					return "<span>". $venue_name ."</span>";
			})
			->editColumn('time', function($data) {
				$start_time = !empty($data->start_time) ? date('h:i A', strtotime($data->start_time)) : '';
				$end_time = !empty($data->end_time) ? date('h:i A', strtotime($data->end_time)) : '';

				return "<span>". $start_time ."<span> to </span>". $end_time ."</span>";
			})
			->editColumn('date', function($data) {
				$start_date = !empty($data->start_time) ? date('jS M Y', strtotime($data->start_time)) : '';
				return "<span>". $start_date ."</span>";
			})
			->addColumn('action', function ($data) {
					$return = '<a href="' . url('training-schedule/view/' . Encryption::encodeId($data->id)) .
					'" class="btn btn-xs btn-info"><i class="fa fa-folder-open-o"></i> Open</a> ';

					/*if(time() >= strtotime($data->start_time))
					{
						
						if($data->certificate !=  '') {
							$return .= '&nbsp;&nbsp;<a target="_blank" href="'.$data->certificate.'" class="btn btn-xs btn-primary download_crt" id="dl_'.Encryption::encodeId($data->id).'">&nbsp; Download Certificate</a>';
						}
						else {
							$return .= '<span id="ddl_'.Encryption::encodeId($data->id).'">&nbsp;&nbsp;<a href="javascript:void(0);" class="btn btn-xs btn-primary get_crt" id="'.Encryption::encodeId($data->id).'">&nbsp; Get Certificate</a></span>';
						}

					}*/

					return $return;
			})
			->removeColumn('id')
			->make(true);
	}
	
	### Training Material Schedule
	public function getTrainingMaterialScheduleData(Request $request)
	{
		$training_id = Encryption::decodeId($request->get('training_id'));
		$schedule_list = TrainingSchedule::join('trainings','training_schedule.training_id','=','trainings.id')
			->leftJoin('training_participants', function($join)
			{
				$join->on('training_participants.training_schedule_id', '=', 'training_schedule.id');
				$join->on('training_participants.user_id', '=', DB::raw(Auth::user()->id));
			})
			->where('trainings.id',$training_id)
			//->where('trainings.user_types','like','%'.Auth::user()->user_type.'%')->orWhere('trainings.user_types','like','%public%')
			->orderBy('created_at','desc')
			->groupBy('training_schedule.id')
			->get(['training_schedule.*','trainings.title as training_title','trainings.user_types as training_user_type','training_participants.user_id', 'training_participants.status as participant_status']);

		return Datatables::of($schedule_list)

			->editColumn('venue_name',function($data){
				return "<span>". $data->venue ."</span>";
			})
            ->editColumn('trainer_name',function($data){
				return "<span>". $data->trainer_name ."</span>";
			})
			->editColumn('total_seats',function($data){
				return "<span>". $data->total_seats ."</span>";
			})
			->editColumn('location',function($data){
				return "<span>". $data->location ."</span>";
			})
			->editColumn('start_date', function($data) {
				$start_date = !empty($data->start_time) ? date('jS F Y', strtotime($data->start_time)) : '';
				return $start_date;
			})
			->editColumn('time', function($data) {
				$start_time = !empty($data->start_time) ? date('h:i A', strtotime($data->start_time)) : '';
				$end_time = !empty($data->end_time) ? date('h:i A', strtotime($data->end_time)) : '';
				return "<span>". $start_time ."</span> to <br/>$end_time";
			})
			->editColumn('status',function($data){
				$status = ($data->status == 1) ? 'Active' : 'Inactive';
				$class = ($data->status == 1) ? 'text-success' : 'text-danger';
				return "<span class='$class'>". $status ."</span>";
			})
			->addColumn('action', function ($data) {
				$return = '<a href="' . url('training-schedule/view/' . Encryption::encodeId($data->id)) .
				'" class="btn btn-xs btn-info"><i class="fa fa-folder-open-o"></i> Open</a>';
				if(!in_array(Auth::user()->user_type, CommonFunction::trainingAdmin()))
				{
					if(Auth::user()->id == $data->user_id && in_array($data->participant_status, array('1','2','3','4')))
					{
						$return .= '&nbsp;&nbsp;<a href="javascript:void(0);" class="btn btn-xs btn-success">&nbsp; Applied</a>';
					}
					else
					{
						$return .= '&nbsp;&nbsp;<a href="javascript:void(0);" class="btn btn-xs btn-info applyfortraining" id="'.Encryption::encodeId($data->id).'" tid="'.Encryption::encodeId($data->training_id).'"><i class="fa fa-folder-open-o"></i> Apply</a>';
					}
				}

				return $return;
			})
			->removeColumn('id')
			->make(true);
	}

	public function applyForTraining(Request $request)
	{
		$user_type = explode('x',Auth::user()->user_type);
		if ($user_type[0] == '11'){
			$bank_id = Auth::user()->user_sub_type;
			$bank = Bank::where('id',$bank_id)->pluck('name');
		}
		else {
			$bank = null;
		}
		if ($user_type[0] == '12'){
			$agency_id = Auth::user()->user_sub_type;
			$agency_name = Agency::where('license_no','=',$agency_id)->pluck('name');
		}
		else {
			$agency_id = null;
            $agency_name = null;
		}
		$district = AreaInfo::where('area_id',Auth::user()->district)->pluck('area_nm');
		$data = array();
		$schedule_id = Encryption::decodeId($request->get('schedule_id'));

		$total_participants = TrainingParticipants::where('training_schedule_id',$schedule_id)->whereIn('status', [1,2,3,4])->count();

		$current_training_id = TrainingSchedule::where('id', $schedule_id)->pluck('training_id');
		$trainee_exist = TrainingParticipants::leftJoin('training_schedule','training_participants.training_schedule_id','=','training_schedule.id')
                        ->where('training_schedule.training_id',$current_training_id)
                        ->where('training_participants.email', Auth::user()->user_email)
                        ->whereIn('training_participants.status',['1,2,3,4'])
                        ->count();
		//dd($trainee_exist);
		$scheduleData = TrainingSchedule::where('id',$schedule_id)->first(['total_seats','start_time']);
//		get the current time and date
		date_default_timezone_set('Asia/Dhaka');
		$current_time = date('Y-m-d h:i:s', time());

		if($total_participants >= $scheduleData['total_seats'])
		{
			$data = ['responseCode' => 2, 'msg' => 'All seat has been booked!!!'];
		}
		else if(strtotime($current_time) >= strtotime($scheduleData['start_time']))
		{
			$data = ['responseCode' => 3, 'msg' => 'Booking time already overed!!!'];
		}
		else if($trainee_exist > 0)
		{
			$data = ['responseCode' => 4, 'msg' => 'You have already applied to this training.!!!'];
		}
		else
		{
			if (Auth::user())
			TrainingParticipants::create([
				'training_schedule_id'=> $schedule_id,
				'user_id'=>Auth::user()->id,
				'name' => Auth::user()->user_full_name,
				'email' => Auth::user()->user_email,
				'mobile' => Auth::user()->user_phone,
				'trainee_nid' => Auth::user()->user_nid,
				'district' => $district,
				'agency_name' => $agency_name,
				'agency_license' => $agency_id,
				'bank' => $bank,
				'dob' => Auth::user()->user_DOB,
				'status' => 1,
			]);
			$data = ['responseCode' => 1, 'msg' => 'Your booking has been done successfully'];
		}

		return response()->json($data);
	}

	public function viewSchedule($id)
	{
		$schedule_id = Encryption::decodeId($id);
		$training_schedule = TrainingSchedule::leftJoin('trainings','training_schedule.training_id','=','trainings.id')
			->where('training_schedule.id', $schedule_id)
			->first(['training_schedule.*', 'trainings.title as training_title', 'trainings.public_user_types']);

		return view("Training::schedule.view", compact('training_schedule'));
	}

	public function editSchedule($id)
	{
		$schedule_id = Encryption::decodeId($id);
		$training_lists = Training::where('status', '=', 'active')
			->orderBy('title')
			->select(DB::raw('CONCAT(title," - ",public_user_types) AS title'), 'id')
			->lists('title', 'id')->all();


		$status = ['1' => 'Active','0' => 'Inactive'];
		$training_schedule = TrainingSchedule::where('training_schedule.id', $schedule_id)
							->first();
		return view('Training::schedule.edit',compact('training_schedule','training_lists','status'));
	}

	public function updateSchedule(Request $request, $id)
	{
		$schedule_id = Encryption::decodeId($id);

		$this->validate($request, [
			'training_id' => 'required',
			'venue_name' => 'required',
			'trainer_name' => 'required',
			'total_seats' => 'required | numeric | min:2',
			'location' => 'required',
			'start_time' => 'required',
			'end_time' => 'required',
			'status' => 'required',
		]);
		try {
			$training = Training::leftJoin('training_schedule', 'training_schedule.training_id', '=', 'trainings.id')
				->leftJoin('training_participants', 'training_participants.training_schedule_id', '=', 'training_schedule.id')
				->where('training_participants.training_schedule_id',$schedule_id)
				->first(['trainings.title','training_schedule.start_time','training_schedule.location']);

			/*
			if((strtotime($request->get('start_time')) - strtotime($training->start_time)) !=0) {
				$trainee_list = TrainingParticipants::where('training_schedule_id',$schedule_id)
					->get(['email']);
				$body_msg = trans('messages.hajj_training_schedule_change_subject')."
				<br/><br/><br/>
				".trans('messages.hajj_training_subject')." ".$training->title."<br/>"
					.trans('messages.hajj_training_date_time')." ".date('Y-m-d h:i a',strtotime($request->get('start_time')))." - ".date('Y-m-d h:i a',strtotime($request->get('end_time')))."<br/>"
					.trans('messages.hajj_training_locatione')." ".$training->location;

				$data = array(
					'header' => 'Training',
					'param' => $body_msg
				);

				foreach ($trainee_list as $trainee) {
					$email = $trainee->email;
					\Mail::send('Training::message', $data, function ($message) use ($email) {
						$message->from($this->email_sender_add, 'Hajj training system')
							->to($email)
							->subject(trans('messages.hajj_training_decline_subject'));
					});
				}
			}
			*/

			TrainingSchedule::where('id', $schedule_id)->update(
				array(
					'training_id' => $request->get('training_id'),
					'venue' => $request->get('venue_name'),
					'trainer_name' => $request->get('trainer_name'),
					'total_seats' => $request->get('total_seats'),
					'location' => $request->get('location'),
					'start_time' => date('Y-m-d H:i:s', strtotime($request->get('start_time'))),
					'end_time' => date('Y-m-d H:i:s', strtotime($request->get('end_time'))),
					'updated_by' => CommonFunction::getUserId(),
					'status'=>$request->get('status')
				));

			Session::flash('success', 'Data is stored successfully!');
			return redirect('/training-schedule/edit/'. Encryption::encodeId($schedule_id));
		}
		catch (\Exception $e) {
			Session::flash('error', 'Sorry! Something Wrong.');
			return Redirect::back()->withInput();
		}
	}


	public function trainingList()
	{
		return view("Training::material-list");
	}

	/*
	 * Trainee list download as CSV
	 */
	public function downloadTraineeList($id,Excel $excel)
	{
		$schedule_id = Encryption::decodeId($id);

		$participantInfo = TrainingParticipants::where('training_schedule_id',$schedule_id)
				->whereIn('status',[1,2,3])
				->get();
		
		$cout = 1;

		foreach ($participantInfo as $record)
		{
			$excelData[$cout]['Participant Name'] = $record->name;
			$excelData[$cout]['Email'] = $record->email;
			$excelData[$cout]['Mobile No'] = $record->mobile;
			$excelData[$cout]['District Name'] = $record->district;
			if($record->bank != "")
			{
				$excelData[$cout]['Bank Name'] = $record->bank;
			}
			else if($record->agency_name != "")
			{
				$excelData[$cout]['Agency Name'] = $record->agency_name;
			}
			if ($record->agency_license != "")
			{
				$excelData[$cout]['Agency Code'] = $record->agency_license;
			}
			$cout++;
		}


		$excel->create('trainee_' . date('YmdHis') . '_list', function($excel) use($excelData) {
			$excel->sheet('Sheetname', function($sheet) use($excelData) {
				$sheet->fromArray($excelData);
			});
		})->export('xls');
	}

	public function getTrainingData()
	{
		$tList = Training::where('user_types','like','%'.Auth::user()->user_type.'%')->orderBy('created_at','desc')->get();
//		->orWhere('user_types','like','%public%')
		return Datatables::of($tList)
			->editColumn('title',function($data){
				return "<span>". $data->title ."</span>";
			})
			->editColumn('description',function($data){
				return "<span>". $data->description ."</span>";
			})
			->editColumn('status',function($data){
				$status = ($data->status == 'active') ? 'Active' : 'Inactive';
				$class = ($data->status == 'active') ? 'text-success' : 'text-danger';
				return "<span class='$class'>". $status ."</span>";
			})
			->addColumn('action', function ($data) {
				return  '<a href="' . url('training/view/' . Encryption::encodeId($data->id)) .
				'" class="btn btn-xs btn-info"><i class="fa fa-folder-open-o"></i> Open</a>';
			})
			->removeColumn('id')
			->make(true);
	}
	
	public function getTraineeList(Request $request)
	{
		$schedule_id = Encryption::decodeId($request->get('schedule_id'));
		DB::statement(DB::raw('set @rownum=0'));
		$traineeList = TrainingParticipants::where('training_schedule_id',$schedule_id)
						->get([
							DB::raw('@rownum  := @rownum  + 1 AS rownum'),
							'training_participants.*'
						]);
		return Datatables::of($traineeList)
			->editColumn('serial', function($data){
				return $data->rownum;
			})
			->editColumn('organization', function($data){
				if (!empty($data->bank)){
					$organization = $data->bank;
				}
				else if (!empty($data->agency_license)){
					$organization = "<span>". $data->agency_name ."<b> (" . $data->agency_license .")</b></span>";
				}
				else{
					$organization = '';
				}
				return $organization;
			})
			->editColumn('status', function($data){
				if ($data->status == 1){
					return "<span class='text-info status'>Applied</span>";
				}
				elseif($data->status == 2){
					return "<span class='text-success status'>Verified</span>";
				}
				elseif($data->status == 3){
					return "<span class='text-success status'>Participated</span>";
				}
				elseif($data->status == 0){
					return "<span class='text-danger status'>Declined</span>";
				}
				elseif($data->status == 4){
					return "<span class='text-danger status'>Declined(Abs.)</span>";
				}
			})
			->addColumn('action', function($traineeList){
				$action = '<a href="' . url('training-participant/view/' . Encryption::encodeId($traineeList->id)) .
					'" class="btn btn-xs btn-info"><i class="fa fa-folder-open-o"></i> Open</a>';
				if ($traineeList->status == 1){
					$action .= '<span id="phase_'.Encryption::encodeId($traineeList->id).'">&nbsp;&nbsp;<a href="'.url('training/decline-from-training/' . Encryption::encodeId($traineeList->id)).'" class="btn btn-xs btn-danger" id="'.Encryption::encodeId($traineeList->id).'">&nbsp; Decline</a>';
					$action .= '&nbsp;&nbsp;<a href="'.url('training/verify-training-applicant/' . Encryption::encodeId($traineeList->id)).'" class="btn btn-xs btn-success" id="'.Encryption::encodeId($traineeList->id).'">&nbsp; Verify &nbsp;</a></span>';
				}
				else if ($traineeList->status == 2)
				{
					$action .= '<span id="phase_'.Encryption::encodeId($traineeList->id).'">&nbsp;&nbsp;<a href="javascript:void(0);"  class="btn btn-xs btn-danger absentParticipant" id="'.Encryption::encodeId($traineeList->id).'">&nbsp; Decline</a>';
					$action .= '&nbsp;&nbsp;<a href="javascript:void(0);" class="btn btn-xs btn-primary presentParticipant" id="'.Encryption::encodeId($traineeList->id).'">&nbsp; Participate &nbsp;</a></span>';
				}
				return $action;
			})
			->removeColumn('id')
			->make(true);
	}

	public function participantView(Request $request, $id)
	{
		$participant_id = Encryption::decodeId($id);
		$traineeInfo = TrainingParticipants::leftJoin('users','training_participants.user_id','=','users.id')
			->leftJoin('training_schedule','training_participants.training_schedule_id','=','training_schedule.id')
			->leftJoin('area_info as district_info','users.district','=','district_info.area_id')
			->where('training_participants.id',$participant_id)
			->first(['training_participants.*','training_schedule.start_time as training_start_time','users.user_full_name as user_full_name','users.user_email as user_email','users.user_phone as user_mobile','users.user_nid as user_nid','users.user_DOB as user_DOB','district_info.area_nm as district_name']);



		return view('Training::trainee-view', compact("traineeInfo"));
	}

	public function declineFromTraining($participant_id,Request $request)
	{
		$participant_id = Encryption::decodeId($participant_id);
		$data = array();
		try {
			TrainingParticipants::where('id', $participant_id)->update(array('status' => 0));

			$participant = TrainingParticipants::where('id', $participant_id)->first();
			$email = 'anamul@batworld.com';
			if($participant->user_id == 0)
			{
				$email = $participant->email;
			}
			else
			{
				$users = UsersModel::where('id', $participant->user_id)->first();
				$email = $users->user_email;
			}

			//$email = 'zaman@batworld.com';

			$training = Training::leftJoin('training_schedule', 'training_schedule.training_id', '=', 'trainings.id')
				->leftJoin('training_participants', 'training_participants.training_schedule_id', '=', 'training_schedule.id')
				->where('training_participants.training_schedule_id',$participant->training_schedule_id)
				->first(['trainings.title','training_schedule.start_time','training_schedule.end_time','training_schedule.location']);

			$data = ['responseCode' => 1, 'msg' => 'Participant has been successfully declined from this training','html'=>''];

			$body_msg = trans('messages.hajj_decline_msg')."
			<br/><br/><br/>
			".trans('messages.hajj_training_subject')." ".$training->title."<br/>"
			.trans('messages.hajj_training_date_time')." ".date('Y-m-d h:i a',strtotime($training->start_time))." - ".date('Y-m-d h:i a',strtotime($training->end_time))."<br/>"
			.trans('messages.hajj_training_locatione')." ".$training->location;

			$data = array(
				'header' => 'Decline training application',
				'param' => $body_msg
			);

			\Mail::send('Training::message', $data, function ($message) use ($email) {
				$message->from($this->email_sender_add, 'Hajj training system')
					->to($email)
					->subject(trans('messages.hajj_training_decline_subject'));
			});
		}
		catch (\Exception $e) {
			//$data = ['responseCode' => 1, 'msg' => 'Something went wrong [AJAX_DEC]'.$e->getMessage(),'html'=>''];
			//$data = ['responseCode' => 1, 'msg' => 'Something went wrong [AJAX_VAR]'.$e->getMessage(),'html'=>''];
			\Session::flash('error', 'Something went wrong [AJAX_VAR]'.$e->getMessage());
			return Redirect::back();
		}
		//return response()->json($data);
		Session::flash('success', 'Successfully Updated Information!');
		return Redirect::back();
	}

	public function verifyTrainingApplicant($participant_id,Request $request)
	{
		$participant_id = Encryption::decodeId($participant_id);
		$data = array();
		try {
			TrainingParticipants::where('id', $participant_id)->update(array('status' => 2));

			$participant = TrainingParticipants::where('id', $participant_id)->first();
			$email = 'anamul@batworld.com';
			if($participant->user_id == 0)
			{
				$email = $participant->email;
			}
			else
			{
			  $users = UsersModel::where('id', $participant->user_id)->first();
			  $email = $users->user_email;
			}

			//$email = 'zaman@batworld.com';

			$training = Training::leftJoin('training_schedule', 'training_schedule.training_id', '=', 'trainings.id')
				->leftJoin('training_participants', 'training_participants.training_schedule_id', '=', 'training_schedule.id')
				->where('training_participants.training_schedule_id',$participant->training_schedule_id)
				->first(['trainings.title','training_schedule.start_time','training_schedule.end_time','training_schedule.location']);


			$action = '<span id="phase_2'.$request->get('participant_id').'">&nbsp;&nbsp;<a href="javascript:void(0);" class="btn btn-xs btn-danger absentParticipant" id="'.$request->get('participant_id').'">&nbsp; Decline</a>';
			$action .= '&nbsp;&nbsp;<a href="javascript:void(0);" class="btn btn-xs btn-primary presentParticipant" id="'.$request->get('participant_id').'">&nbsp; Participate &nbsp;</a></span>';
			$data = ['responseCode' => 1, 'msg' => 'Participant is verified for this training','html'=>$action];

			$body_msg = trans('messages.hajj_verify_msg')."
			<br/><br/><br/>
			".trans('messages.hajj_training_subject')." ".$training->title."<br/>"
				.trans('messages.hajj_training_date_time')." ".date('Y-m-d h:i a',strtotime($training->start_time))." - ".date('Y-m-d h:i a',strtotime($training->end_time))."<br/>"
				.trans('messages.hajj_training_locatione')." ".$training->location;



			$data = array(
				'header' => 'Verified training application',
				'param' => $body_msg
			);

			\Mail::send('Training::message', $data, function ($message) use ($email) {
				$message->from($this->email_sender_add, 'Hajj training system')
					->to($email)
					->subject(trans('messages.hajj_training_verify_subject'));
			});
		}
		catch (\Exception $e) {
			//$data = ['responseCode' => 1, 'msg' => 'Something went wrong [AJAX_VAR]'.$e->getMessage(),'html'=>''];
			\Session::flash('error', 'Something went wrong [AJAX_VAR]'.$e->getMessage());
			return Redirect::back();
		}
		//return response()->json($data);
		Session::flash('success', 'Successfully Updated Information!');
		return Redirect::back();
	}

	public function presentParticipant(Request $request)
	{
		$participant_id = Encryption::decodeId($request->get('participant_id'));
		TrainingParticipants::where('id', $participant_id)->update(array('status' => 3));
		$data = ['responseCode' => 1, 'msg' => 'Participant is attended to this training','html'=>''];
		return response()->json($data);
	}

	public function absentParticipant(Request $request)
	{
		$participant_id = Encryption::decodeId($request->get('participant_id'));
		TrainingParticipants::where('id', $participant_id)->update(array('status' => 4));
		$data = ['responseCode' => 1, 'msg' => 'Participant is absent in the training','html'=>''];
		return response()->json($data);
	}
	private function trainingCertApiRequest($app_id,$action='',$pdfurl='')
	{
		$pdf_type = env('TRAINING_PDF_TYPE');
		$reg_key = env('TRAINING_PDF_REG_KEY');

		//$pdf_type = 'prp.tr.cert.u';
		//$reg_key = 'p1816-t18-c518t-9693a205';



		$data = array();
		$data['data'] = array(
			'reg_key'=>$reg_key,       // Authentication key
			'pdf_type'=>$pdf_type,         // letter type
			'ref_id'=>$app_id,          //app_id
			'param'=>array(
				'app_id'=>$app_id  // app_id
			)
		);

		$data1 = json_encode($data);

		$url = '';

		if($action == "job-status")
		{
			#$url = "https://pdfservice.pilgrimdb.org:8092/api/job-status?requestData=$data1";
			#$url = "https://192.168.151.110:8093/api/job-status?requestData=$data1";
			#$url = "https://192.168.151.110:8093/api/job-status?requestData=$data1";
			$url = "{$pdfurl}api/job-status?requestData=$data1";
		}
		else if($action == "new-job")
		{
			#$url = "https://pdfservice.pilgrimdb.org:8092/api/new-job?requestData=$data1";
			#$url = "https://192.168.151.110:8093/api/new-job?requestData=$data1";
			#$url = "https://192.168.151.110:8093/api/new-job?requestData=$data1";
			$url = "{$pdfurl}api/new-job?requestData=$data1";
		}
		else
		{
			return false;
		}



		$ch = curl_init();
		curl_setopt ($ch, CURLOPT_URL, $url);
		curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 150);
		curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		$response = curl_exec($ch);
		if (curl_errno($ch))
		{
			echo curl_error($ch);
			echo "\n<br />";
			$response = '';
		}
		else
		{
			curl_close($ch);
		}
		$dataResponse = json_decode($response);
		return $dataResponse;
	}

	public function ajaxCertificateLetter(Request $request)
	{
		/*
		 * API request for certificate generation will done here
		 */
		$training_participant_id = Encryption::decodeId($request->get('training_participant_id'));
		$pdfurl = $request->get('pdfurl');
		$this->trainingParCertApiRequest($training_participant_id,'new-job',$pdfurl);
		$data = ['responseCode' => 1, 'msg' => 'Certificate generation on process!!!'];
		return response()->json($data);
	}

	/**
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
     */
	public function ajaxCertificateFeedback(Request $request)
	{
		$training_participant_id = Encryption::decodeId($request->get('training_participant_id'));
		$pdfurl = $request->get('pdfurl');
		$response = $this->trainingParCertApiRequest($training_participant_id,'job-status',$pdfurl);



		/*
		 * API request for certificate generation will done here
		 */

		if (!empty($response->response) && $response->response->status == 0)
		{
			// work next
			$data = ['responseCode' => 1, 'flag' => '2','id'=> '','certificate' => ''];
		}
		elseif(!empty($response->response) && $response->response->status == 1)
		{
			$data = ['responseCode' => 1, 'flag' => '1','id' => $request->get('training_participant_id'),'certificate' => $response->response->download_link];
			TrainingParticipants::where('id',$training_participant_id)->update(['certificate'=>$response->response->download_link]);
		}
		else
		{
			$data = ['responseCode' => 1, 'flag' => '2','id'=> '','certificate' => ''];
		}
		return response()->json($data);
	}


	public function updateDownloadPanel(Request $request)
	{
		$certificate = $request->get('certificate');
		$training_participant_id = $request->get('training_participant_id');
		$return = '';
		$return .= '&nbsp;&nbsp;<a target="_blank" href="'.$certificate.'" class="btn btn-primary download_crt" id="dl_'.$training_participant_id.'">&nbsp; Download Certificate</a>';
		$return .= '<span id="ddl_'.$training_participant_id.'">&nbsp;&nbsp;<a href="javascript:void(0);" class="btn btn-warning get_crt" id="'.$training_participant_id.'">&nbsp; Re Generate</a></span>';
		return $return;
	}


	public function ajaxTrCertificateLetter(Request $request)
	{
		/*
		 * API request for certificate generation will done here
		 */
		$training_schedule_id = Encryption::decodeId($request->get('training_schedule_id'));
		$pdfurl = $request->get('pdfurl');
		$this->trainingCertApiRequest($training_schedule_id,'new-job',$pdfurl);
		$data = ['responseCode' => 1, 'msg' => 'Certificate generation on process!!!'];
		return response()->json($data);
	}

	/**
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
     */
	public function ajaxTrCertificateFeedback(Request $request)
	{
		$training_schedule_id = Encryption::decodeId($request->get('training_schedule_id'));
		$pdfurl = $request->get('pdfurl');
		$response = $this->trainingCertApiRequest($training_schedule_id,'job-status',$pdfurl);



		/*
		 * API request for certificate generation will done here
		 */

		if (!empty($response->response) && $response->response->status == 0)
		{
			// work next
			$data = ['responseCode' => 1, 'flag' => '2','id'=> '','certificate' => ''];
		}
		elseif(!empty($response->response) && $response->response->status == 1)
		{
			$data = ['responseCode' => 1, 'flag' => '1','id' => $request->get('training_schedule_id'),'certificate' => $response->response->download_link];
			TrainingSchedule::where('id',$training_schedule_id)->update(['certificate'=>$response->response->download_link]);
		}
		else
		{
			$data = ['responseCode' => 1, 'flag' => '2','id'=> '','certificate' => ''];
		}
		return response()->json($data);
	}


	public function updateTrDownloadPanel(Request $request)
	{
		$certificate = $request->get('certificate');
		$training_schedule_id = $request->get('training_schedule_id');
		$return = '';
		$return .= '&nbsp;&nbsp;<a target="_blank" href="'.$certificate.'" class="btn btn-danger download_crt" id="dl_'.$training_schedule_id.'">&nbsp; Download Certificate</a>';
		$return .= '<span id="ddl_'.$training_schedule_id.'">&nbsp;&nbsp;<a href="javascript:void(0);" class="btn btn-warning get_crt" id="'.$training_schedule_id.'">&nbsp; Re Generate</a></span>';
		return $return;
	}

	private function trainingParCertApiRequest($app_id,$action='',$pdfurl='')
	{
		$pdf_type = env('TRAINING_PART_PDF_TYPE');
		$reg_key = env('TRAINING_PDF_REG_KEY');

		//$pdf_type = 'prp.tr.cert.i.u';
		//$reg_key = 'p1816-t18-c518t-9693a205';



		$data = array();
		$data['data'] = array(
			'reg_key'=>$reg_key,       // Authentication key
			'pdf_type'=>$pdf_type,         // letter type
			'ref_id'=>$app_id,          //app_id
			'param'=>array(
				'app_id'=>$app_id  // app_id
			)
		);

		$data1 = json_encode($data);

		$url = '';

		if($action == "job-status")
		{
			#$url = "https://pdfservice.pilgrimdb.org:8092/api/job-status?requestData=$data1";
			#$url = "https://192.168.151.110:8093/api/job-status?requestData=$data1";
			#$url = "https://192.168.151.110:8093/api/job-status?requestData=$data1";
			$url = "{$pdfurl}api/job-status?requestData=$data1";
		}
		else if($action == "new-job")
		{
			#$url = "https://pdfservice.pilgrimdb.org:8092/api/new-job?requestData=$data1";
			#$url = "https://192.168.151.110:8093/api/new-job?requestData=$data1";
			#$url = "https://192.168.151.110:8093/api/new-job?requestData=$data1";
			$url = "{$pdfurl}api/new-job?requestData=$data1";
		}
		else
		{
			return false;
		}



		$ch = curl_init();
		curl_setopt ($ch, CURLOPT_URL, $url);
		curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 150);
		curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		$response = curl_exec($ch);
		if (curl_errno($ch))
		{
			echo curl_error($ch);
			echo "\n<br />";
			$response = '';
		}
		else
		{
			curl_close($ch);
		}
		$dataResponse = json_decode($response);
		return $dataResponse;
	}

}