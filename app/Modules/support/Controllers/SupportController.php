<?php

namespace App\Modules\Support\Controllers;

use App\Http\Controllers\Controller;
use App\Libraries\CommonFunction;
use App\Libraries\Encryption;
use App\Libraries\ImageProcessing;
use App\Modules\Files\Models\ImgPilgrim;
use App\Modules\Pilgrim\Controllers\PilgrimController;
use App\Modules\Pilgrim\Models\Pilgrim;
use App\Modules\Pilgrim\Models\PilgrimNid;
use App\Modules\Settings\Models\Area;
use App\Modules\Support\Models\Notification;
use App\Modules\Support\Models\PdfGenerator;
use App\Modules\Support\Models\Feedback;
use App\Modules\Support\Models\FeedbackTopics;
use App\Modules\faq\Models\Faq;
use App\Modules\faq\Models\FaqTypes;
use App\Modules\Settings\Models\Notice;
use App\Modules\Users\Models\AreaInfo;
use App\Modules\Users\Models\FailedLogin;
use App\Modules\Users\Models\SbDistricts;
use App\Modules\Users\Models\UsersModel;
use App\Modules\Users\Models\UserTypes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use yajra\Datatables\Datatables;

class SupportController extends Controller {

    public function __construct() {
        if (Session::has('lang'))
            App::setLocale(Session::get('lang'));
    }



    public function menu() {
        $user_type = Auth::user()->user_type;
        return view("support::help.menu",compact('user_type'));
    }


    public function nid_status() {

        return view("support::nid-status-list");
    }

    public function getNidStatusDetailsData() {
        if (Auth::user()->user_type == '1x101' || Auth::user()->user_type == '2x203' || Auth::user()->user_type == '2x202') {
            $pilgrimNid = PilgrimNid::orderBy('created_at', 'desc')
                ->limit(50)->get(['id', 'nid', 'name', 'dob', 'verification_flag', 'submitted_at']);
        } else {
            $users_id = Auth::user()->id;
            $pilgrimNid = PilgrimNid::orderBy('created_at', 'desc')
                ->where('created_by', '=', $users_id)
                ->limit(50)->get(['id', 'nid', 'name', 'dob', 'verification_flag', 'submitted_at']);
        }
        return Datatables::of($pilgrimNid)
            ->addColumn('action', function ($pilgrimNid) {
                if ($pilgrimNid->verification_flag == -9)
                {
                    return '<a href="' . url('support/re_submit_nid_status/' . Encryption::encodeId($pilgrimNid->id)) . '" class="btn btn-xs btn-danger" onclick="return confirm(\'Are you sure you re-submit it ?\');">Re-submit</a> &nbsp;';
                }
                else
                {
                    return '<a href="javascript:void(0);" id="n_'.Encryption::encodeId($pilgrimNid->nid).'"  url="'.url('/registration/application/view-nid-source').'" nid="'.Encryption::encodeId($pilgrimNid->nid).'" birthdate="'.Encryption::encodeId($pilgrimNid->dob).'" class="btn btn-xs btn-primary nidinfo" ><i class="fa fa-eye"></i> View NID</a>';
                }

            })
            ->addColumn('dob', function ($pilgrimNid) {
                return $pilgrimNid->dob;
            })
            ->addColumn('verification_flag', function ($pilgrimNid) {
                if ($pilgrimNid->verification_flag == 0 || $pilgrimNid->verification_flag == -1) {
                    return 'In Process';
                } elseif ($pilgrimNid->verification_flag == 1) {
                    return 'Successful';
                } elseif ($pilgrimNid->verification_flag == -9) {
                    return 'Failed';
                } else {
                    return $pilgrimNid->verification_flag;
                }
            })
            ->addColumn('submitted_at', function ($pilgrimNid) {
                return CommonFunction::updatedOn($pilgrimNid->submitted_at);
            })
            ->removeColumn('id')
            ->make(true);
    }

    public function reSubmitNidStatus($id) {
        $decoded_id = Encryption::decodeId($id);
        $reSubmitNidStatus = PilgrimNid::where('id', $decoded_id)
            ->update(['verification_flag'=>0,'no_of_try'=>0]);
        if ($reSubmitNidStatus) {
            Session::flash('success', 'Successfully NID re-submited.');
        } else {
            Session::flash('error', 'Sorry ! NID re-submit is failed.');
        }
        return Redirect('support/nid_status');
    }

    public function searchNid(Request $request, PilgrimNid $pilgrimNid) {
        $search_result = $pilgrimNid->getSearchList(trim($request->get('q')));
        return view("support::search-nid-list", compact('search_result'));
    }

    public function sms_status() {
        return view("support::sms-status-list");
    }

    public function getNotificationDetailsData(Notification $notificationModel) {
        $notification = $notificationModel->getNotificationList();
        return Datatables::of($notification)
            ->addColumn('action', function ($notification) {
                if ($notification->is_sent == 1)
                    return '<a href="' . url('support/re_send_sms_status/' . Encryption::encodeId($notification->id)) . '" class="btn btn-xs btn-primary">Re-send</a> &nbsp;';
                else
                    return '';
            })
            ->editColumn('source', function ($notification) {
                return substr($notification->source, 0, 30) . '.......';
            })
            ->editColumn('created_at', function ($notification) {
                return CommonFunction::updatedOn($notification->created_at);
            })
            ->editColumn('sent_on', function ($notification) {
                return CommonFunction::updatedOn($notification->sent_on);
            })
            ->make(true);
    }

    public function reSendSMSStatus($id) {
        $decoded_id = Encryption::decodeId($id);

        $preSMS = Notification::findOrFail($decoded_id);
        $insert = Notification::create([
            'source' => $preSMS->source,
            'ref_id' => $preSMS->ref_id,
            'destination' => $preSMS->destination,
            'is_sent' => 0,
            'sent_on' => $preSMS->sent_on,
            'no_of_try' => $preSMS->no_of_try,
            'msg_type' => $preSMS->msg_type,
            'template_id' => $preSMS->template_id,
        ]);

        if ($insert) {
            Session::flash('success', 'Successfully SMS re-sent.');
        } else {
            Session::flash('error', 'Sorry ! SMS re-sent is failed.');
        }
        return Redirect('support/sms_status');
    }

    public function searchSMS(Request $request, Notification $notification) {
        $search_result = $notification->getSearchList(trim($request->get('q')));
        return view("support::search-sms-list", compact('search_result'));
    }

    public function pdf_status() {

        return view("support::pdf-status-list");
    }

    public function getPdfStatusDetailsData(PdfGenerator $pdfGenerator) {
        $pdfGeneratorInfo = $pdfGenerator->getPDFGenerateList();
        return Datatables::of($pdfGeneratorInfo)
            ->addColumn('action', function ($pdfGeneratorInfo) {
                return '<a href="' . url('support/re_pdf_status/' . Encryption::encodeId($pdfGeneratorInfo->id)) . '" class="btn btn-xs btn-primary">Re-generate</a> &nbsp;';
            })
            ->editColumn('created_at', function ($pdfGeneratorInfo) {
                return CommonFunction::updatedOn($pdfGeneratorInfo->created_at);
            })
            ->editColumn('updated_at', function ($pdfGeneratorInfo) {
                return CommonFunction::updatedOn($pdfGeneratorInfo->updated_at);
            })
            ->make(true);
    }

    public function reGeneratePdfStatus($id) {
        $decoded_id = Encryption::decodeId($id);
        $pdfReGenerate = PdfGenerator::where('id', $decoded_id)
            ->decrement('no_of_try', 1, ['status' => 0]);
        if ($pdfReGenerate) {
            Session::flash('success', 'PDF re-generation has been complete successfully.');
        } else {
            Session::flash('error', 'Sorry! PDF re-generation has been failed.');
        }
        return Redirect('support/pdf_status');
    }

    public function searchPdf(Request $request, PdfGenerator $pdfGenerator) {
        $search_result = $pdfGenerator->getSearchList(trim($request->get('q')));
        return view("support::search-pdf-list", compact('search_result'));
    }

    public function maintenance() {

        return view("support::maintenance-form");
    }

    public function resetUserLog(Request $request) {

        $update = FailedLogin::where('remote_address', $request->get('user_ip'))
            ->orWhere('user_email', $request->get('user_email'))
            ->update([
                'is_archived' => 1
            ]);
        if ($update) {
            Session::flash('success', 'Successfully reset user log.');
        } else {
            Session::flash('error', 'Sorry! Nothing have to reset.');
        }
        return Redirect('support/maintenance');
    }

    /* Start of Feedback related functions */

    public function feedback() {
        return view("support::feedback.list");
    }

    public function createFeedback() {
        $topics = FeedbackTopics::lists('name', 'id');

        $sysAdmin_email = [(object) ['user_email' => 'prp@hajj.gov.bd']];

        return view("support::feedback.create", compact('topics', 'sysAdmin_email'));
    }

    public function getFeedbackDetailsData() {
        $feedbacks = Feedback::leftJoin('feedback_topics', 'feedback.topic_id', '=', 'feedback_topics.id')
            ->where('created_by', Auth::user()->id)
            ->where('parent_id', 0)
            ->orderBy('feedback.created_at', 'desc')
            ->get(['feedback.id as feedback_id', 'feedback_topics.name as topic_name', 'description', 'status', 'priority',
                'feedback.created_by as feedbackCreator', 'feedback.reply_notification as reply_notification', 'feedback.created_at as created', 'feedback.updated_at as updated']);
        $functionUrl = '';

        return Datatables::of($feedbacks)
            ->addColumn('action', function ($feedbacks) {
                global $functionUrl;
                if ($feedbacks->status == 'draft' && $feedbacks->feedbackCreator == Auth::user()->id) {
                    $functionUrl = 'edit-feedback';
                } else {
                    $functionUrl = 'view-feedback';
                }
                return '<a href="/support/' . $functionUrl . '/' . Encryption::encodeId($feedbacks->feedback_id) .
                '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
            })
            ->editColumn('status', function ($feedbacks) {
                $class = ($feedbacks->reply_notification == 1) ? 'label label-pill label-primary' : '';
                return "<span class='$class'>".ucfirst($feedbacks->status)."</span>";
            })
            ->editColumn('created', function ($feedbacks) {
                return CommonFunction::changeDateFormat(substr($feedbacks->created, 0, 10));
            })
            ->editColumn('updated', function ($feedbacks) {
                $class = ($feedbacks->reply_notification == 1) ? 'label label-pill label-info' : '';
                $update_date = CommonFunction::changeDateFormat(substr($feedbacks->updated, 0, 10)) . ' ' . substr($feedbacks->updated, -8);
                return "<span class='$class'>".$update_date."</span>";
            })
            ->editColumn('description', function ($feedbacks) {
                global $functionUrl;
                return mb_substr($feedbacks->description, 0, 100) . "... "
                . "<a href='/support/" . $functionUrl . "/" . Encryption::encodeId($feedbacks->feedback_id) . "'>"
                . "See more"
                . "</a>";
            })
            ->removeColumn('feedback_id')
            ->make(true);
    }

    public function getUncategorizedFeedbackData($flag) {
        if ($flag == 'submitted_to') {
            $assigned_to = Auth::user()->id;
        } elseif ($flag == 'unassigned') {
            $assigned_to = 0;
        }
        $feedbacks = Feedback::leftJoin('feedback_topics', 'feedback.topic_id', '=', 'feedback_topics.id')
            ->where('assigned_to', $assigned_to)
            ->where('parent_id', 0)
            ->where('status', '!=', 'draft')
            ->where('status', '!=', 'closed')
            ->where('status', '!=', 'rejected')
            ->where('status', '!=', 'canceled')
            ->orderBy('feedback.created_at', 'desc')
            ->get(['feedback.id as feedback_id', 'feedback_topics.name as topic_name', 'description', 'status', 'priority',
                'feedback.created_by as feedbackCreator', 'feedback.is_notify as is_notify', 'feedback.created_at as created', 'feedback.updated_at as updated']);
//dd($feedbacks);
        $functionUrl = '';

        return Datatables::of($feedbacks)
            ->addColumn('action', function ($feedbacks) {
                global $functionUrl;
                if ($feedbacks->status == 'draft' AND $feedbacks->feedbackCreator == Auth::user()->id) {
                    $functionUrl = 'edit-feedback';
                } else {
                    $functionUrl = 'view-feedback';
                }
                return '<a href="/support/' . $functionUrl . '/' . Encryption::encodeId($feedbacks->feedback_id) .
                '" class="btn btn-xs btn-primary"><i class="fa fa-folder-open-o"></i> Open</a>';
            })
            ->editColumn('status', function ($feedbacks) {
                $class = ($feedbacks->is_notify == 1) ? 'label label-pill label-primary' : '';
                return "<span class='$class'>".ucfirst($feedbacks->status)."</span>";
            })
            ->editColumn('created', function ($feedbacks) {
                $class = ($feedbacks->is_notify == 1) ? 'label label-pill label-info' : '';
                $created = CommonFunction::changeDateFormat(substr($feedbacks->created, 0, 10));
                return "<span class='$class'>".$created."</span>";
            })
            ->editColumn('updated', function ($feedbacks) {
                $class = ($feedbacks->is_notify == 1) ? 'label label-pill label-info' : '';
                $update_date = CommonFunction::changeDateFormat(substr($feedbacks->updated, 0, 10)) . ' ' . substr($feedbacks->updated, -8);
                return "<span class='$class'>".$update_date."</span>";
            })
            ->editColumn('description', function ($feedbacks) {
                global $functionUrl;
                return mb_substr($feedbacks->description, 0, 100) . "... "
                . "<a href='/support/" . $functionUrl . "/" . Encryption::encodeId($feedbacks->feedback_id) . "'>"
                . "See more"
                . "</a>";
            })
            ->removeColumn('feedback_id')
            ->make(true);
    }

    public function storeFeedback(Request $request) {
        $this->validate($request, [
            'topic_id' => 'required',
            'description' => 'required'
        ]);

        if ($request->get('sent') == 'sent') {
            $status = 'submitted';
            $functionUrl = 'view-feedback';
        } elseif ($request->get('draft') == 'draft') {
            $status = 'draft';
            $functionUrl = 'edit-feedback';
        }
        try {
            $insert = Feedback::create(
                array(
                    'topic_id' => $request->get('topic_id'),
                    'description' => $request->get('description'),
                    'priority' => $request->get('priority'),
                    'status' => $status,
                    'created_by' => CommonFunction::getUserId()
                ));

            Session::flash('success', 'Data is stored successfully!');
            return redirect('/support/' . $functionUrl . '/' . Encryption::encodeId($insert->id));
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Sorry! Something went wrong.');
            return Redirect::back()
                ->withInput();
        }
    }

    public function editFeedback($encrypted_id) {
        $id = Encryption::decodeId($encrypted_id);
        $data = Feedback::where('id', $id)->first();
        $topics = FeedbackTopics::lists('name', 'id');

        $sysAdmin_email = [(object) ['user_email' => 'prp@hajj.gov.bd']];

        return view("support::feedback.edit", compact('data', 'encrypted_id', 'topics', 'sysAdmin_email'));
    }

    public function updateFeedback($id, Request $request) {
        $feedback_id = Encryption::decodeId($id);

        $this->validate($request, [
            'topic_id' => 'required',
            'description' => 'required',
        ]);

        if ($request->get('sent') == 'sent') {
            $status = 'submitted';
            $functionUrl = 'view-feedback';
        } elseif ($request->get('draft') == 'draft') {
            $status = 'draft';
            $functionUrl = 'edit-feedback';
        }

        Feedback::where('id', $feedback_id)->update([
            'topic_id' => $request->get('topic_id'),
            'description' => $request->get('description'),
            'priority' => $request->get('priority'),
            'status' => $status,
//            'updated_by' => CommonFunction::getUserId()
        ]);
        Session::flash('success', 'Data has been changed successfully.');
        return redirect('/support/' . $functionUrl . '/' . $id);
    }

    public function viewFeedback($encrypted_id) {
        $id = Encryption::decodeId($encrypted_id);
        $data = Feedback::where('id', $id)->first();

        //update notification data, after the assignee see the notification
        if ($data->assigned_to == Auth::user()->id){
            DB::table('feedback')
                ->where('id', $id)
                ->update(['is_notify'=>0]);
        }
        // update reply notification, if the feedback creator view the data
        if ($data->created_by == Auth::user()->id){
            Feedback::where('id', $id)
                    ->update(['reply_notification'=>0]);
        }
        $topics = FeedbackTopics::lists('name', 'id');

        $replies = Feedback::leftJoin('users', 'feedback.created_by', '=', 'users.id')
            ->where('parent_id', $id)
            ->groupBy('feedback.id')
            ->orderBy('feedback.created_at', 'desc')
            ->get(['description', 'feedback.created_at as time',
                'users.id as replier_id', 'users.user_full_name as replied_by']);

        $user_types = UserTypes::orderBy('type_name')
            ->where('id', '2x202') // 2x202 is for IT help desk
            ->orWhere('id', '2x203') // 2x203 is for call center users
            ->orWhere('id', '1x101') // 1x101 is for System Admin
            ->lists('type_name', 'id');

        return view("support::feedback.view", compact('data', 'encrypted_id', 'topics', 'replies', 'user_types'));
    }

    public function storeFeedbackReply(Request $request) {

        //dd(Encryption::decodeId($request->get('parent_feedback')));
        $this->validate($request, [
            'topic_id' => 'required',
            'description' => 'required'
        ]);


        $feedback_id = Encryption::decodeId($request->get('parent_feedback'));

        if ($request->get('reply') == 'reply') {
            $status = 'replied';
        }
        $parent_id = Encryption::decodeId($request->get('parent_feedback')); // feedback id for which reply has been given
        Feedback::create(
            array(
                'topic_id' => $request->get('topic_id'),
                'description' => $request->get('description'),
                'parent_id' => $parent_id, // feedback id for which reply has been given
                'status' => $status,
                'created_by' => CommonFunction::getUserId()
            ));
        Feedback::where('id',$parent_id)->update(['reply_notification' => 1, 'is_notify' => 1]);

        $assignment_status = Feedback::where('id', $feedback_id)->pluck('assigned_to');
        if ($assignment_status == 0) {
            Feedback::where('id', $feedback_id)->update([
                'user_sub_type' => Auth::user()->user_sub_type,
                'status' => 'replied',
                'assigned_to' => CommonFunction::getUserId(),
                'updated_by' => CommonFunction::getUserId()
            ]);
        }

        Session::flash('success', 'Data is stored successfully!');
        return redirect('/support/view-feedback/' . $request->get('parent_feedback'));
    }

    public function assignFeedback($id, Request $request) {
        $this->validate($request, [
            'user_sub_type' => 'required',
            'assigned_to' => 'required',
        ]);

        $feedback_id = Encryption::decodeId($id);
        $assignment_status = Feedback::where('id', $feedback_id)->pluck('assigned_to');

        if ($assignment_status != 0) {
            Session::flash('error', 'Another user already has been assigned to this feedback!');
        } else {
            Feedback::where('id', $feedback_id)->update([
                'user_sub_type' => $request->get('user_sub_type'),
                'assigned_to' => $request->get('assigned_to'),
                'is_notify' => 1,
                'updated_by' => CommonFunction::getUserId()
            ]);

            Session::flash('success', 'User has been assigned successfully!');
        }
        return redirect('/support/view-feedback/' . $id);
    }

    public function changeFeedbackStatus(Request $request) {
        $this->validate($request, [
            'parent_id' => 'required',
        ]);

        $feedback_id = Encryption::decodeId($request->get('parent_id'));

        if ($request->get('rejected') == 'rejected') {
            $status = 'rejected';
        } else if ($request->get('resolved') == 'resolved') {
            $status = 'resolved';
        } else if ($request->get('canceled') == 'canceled') {
            $status = 'canceled';
        } else if ($request->get('closed') == 'closed') {
            $status = 'closed';
        }

        Feedback::where('id', $feedback_id)->update([
            'status' => $status,
            'updated_by' => CommonFunction::getUserId()
        ]);

        Session::flash('success', 'Data is stored successfully!');
        return redirect('/support/view-feedback/' . $request->get('parent_id'));
    }

    /* End of Feedback related functions */

    public function help($module = '') {
        $faqs = Faq::leftJoin('faq_multitypes', 'faq.id', '=', 'faq_multitypes.faq_id')
            ->leftJoin('faq_types', 'faq_multitypes.faq_type_id', '=', 'faq_types.id')
            ->where('status', 'public')
            ->where('faq_types.name', $module)
            ->get(['question', 'answer', 'status', 'faq_type_id as types', 'name as faq_type_name', 'faq.id as id']);

        $existedFaqType = FaqTypes::where('name', $module)->pluck('name');
        if (empty($existedFaqType)) {
            FaqTypes::create(
                array(
                    'name' => ucfirst($module),
                    'created_by' => CommonFunction::getUserId()
                ));
        }

        $logged_in_user_type = Auth::user()->user_type;
        $user_manual = UserTypes::where('id', $logged_in_user_type)
            ->pluck('user_manual_name');
        if ($faqs == null) {
            Session::flash('error', 'Sorry, there is no help available for this module!');
        }

        return view("support::help.help", compact('faqs', 'user_manual'));
    }

    public function getTypeWiseUser(Request $request) {
        $userSubType = $request->get('userSubType');
        $data = ['responseCode' => 0, 'data' => ''];

        $typewise_users = UsersModel::select('id', DB::raw('CONCAT(user_full_name, " (", user_email, ")") AS user_full_name'))
            ->where('user_type', $userSubType)
            ->lists('user_full_name', 'id');

        if ($typewise_users) {
            $data = ['responseCode' => 1, 'data' => $typewise_users];
        }
        return response()->json($data);
    }

    /* Start of Notice related functions */

    public function viewNotice($encrypted_id) {
        $id = Encryption::decodeId($encrypted_id);
        $data = Notice::where('id', $id)->first();
        $notice = CommonFunction::getNotice(1);
        return view("support::notice.view", compact('data', 'encrypted_id', 'notice'));
    }

    /* End of Notice related functions */

    /* Start Area ID Processing of Pilgrim */

    public function pilgrimAreaIdProcess() {
        $pilgrimStatus ['total'] = Pilgrim::where(['identity' => 'NID', 'is_archived'=>0])->count();
        $pilgrimStatus ['processed'] = Pilgrim::where(['area_processed'=> 1, 'identity' => 'NID', 'is_archived'=>0])->count();
        $pilgrimStatus['not_processed']  = Pilgrim::where(['area_processed'=> 0, 'identity' => 'NID', 'is_archived'=>0])->count();
        $pilgrimStatus['processed_with_error']  = Pilgrim::where(['area_processed'=> -1, 'identity' => 'NID', 'is_archived'=>0])->count();
        $pilgrimStatus['processed_with_error2'] = Pilgrim::where(['area_processed' => -2, 'identity' => 'NID', 'is_archived'=>0])->count();

        return view("support::pilgrim_area_id.form", compact('pilgrimStatus'));
    }

    public function updatePilgrimAreaId(Request $request) {
        $this->validate($request, [
            'limit' => 'required',
        ]);
        $limit = $request->get('limit');

        try {
            $pilgrims = Pilgrim::where(['area_processed'=> 0, 'identity' => 'NID', 'is_archived'=>0])->limit($limit)->get();
            if ($pilgrims) {
                foreach ($pilgrims as $pilgrim) {
                    $district_id = AreaInfo::where('area_nm_ban', trim($pilgrim->district))->where('area_type', 2)->pluck('area_id');
                    $per_district_id = AreaInfo::where('area_nm_ban', trim($pilgrim->per_district))->where('area_type', 2)->pluck('area_id');
                    Pilgrim::where('id', $pilgrim->id)->update([
                        'district_id' => $district_id,
                        'per_district_id' => $per_district_id
                    ]);

                    $pilgrim = Pilgrim::findOrFail($pilgrim->id);
                    $thana_id = AreaInfo::where('area_nm_ban', trim($pilgrim->police_station))->where('pare_id', $pilgrim->district_id)->where('area_type', 3)->pluck('area_id');
                    $per_thana_id = AreaInfo::where('area_nm_ban', trim($pilgrim->per_police_station))->where('pare_id', $pilgrim->per_district_id)->where('area_type', 3)->pluck('area_id');

                    Pilgrim::where('id', $pilgrim->id)->update([
                        'thana_id' => $thana_id,
                        'per_thana_id' => $per_thana_id,
                    ]);

                    $pilgrim = Pilgrim::findOrFail($pilgrim->id);
                    if ($pilgrim->district_id > 0 && $pilgrim->thana_id > 0 && $pilgrim->per_district_id > 0 && $pilgrim->per_thana_id > 0) {
                        $area_processed = 1;

                    } else {
                        $area_processed = -1;
                    }
                    Pilgrim::where('id', $pilgrim->id)->update([
                        'area_processed' => $area_processed,
                    ]);

                }
                Session::flash('success', 'Data of ' . $limit . ' pilgrims are processed successfully!');
            } else {
                Session::flash('error', 'Data of all pilgrims are already processed!');
            }
//            return redirect('/support/pilgrim-area-id-process');
            return redirect('support/pilgrim-area-id-process')->withInput();
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');
            return redirect('support/pilgrim-area-id-process')->withInput();
        }
    }

    /**
     * @param Request $request
     * @param int $offset
     * @return \BladeView|bool|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function getSinglePilgrim(Request $request, $offset = 0)
    {

        if($request->has('offset')){
            $offset = $request->get('offset');
        }
        try {
            $districts = ['' => 'Select one'] + AreaInfo::where('area_type', 2)->orderBy('area_nm', 'ASC')->lists('area_nm_ban', 'area_id')->all();
            $pilgrimStatus['singlePilgrim'] = Pilgrim::where(['area_processed' => -2, 'identity' => 'NID', 'is_archived'=>0])
                ->skip($offset)
                ->first();

            if($pilgrimStatus['singlePilgrim']) {
                $pilgrimStatus['users'] = UsersModel::where('id',$pilgrimStatus['singlePilgrim']->created_by)->first();
                $nidDataRaw = PilgrimNid::where('nid', $pilgrimStatus['singlePilgrim']->national_id)->where('dob', $pilgrimStatus['singlePilgrim']->birth_date)->where('verification_flag',1)->orderBy('id','desc')->first();
                if (!$nidDataRaw) {
                    Session::flash('error', 'NID information not found for this pilgrim. NID:'.$pilgrimStatus['singlePilgrim']->national_id.' and Birth date: '.$pilgrimStatus['singlePilgrim']->birth_date);
                    return Redirect::to('support/pilgrim-single')->withInput();
                }
//                echo 'NID:'.$pilgrimStatus['singlePilgrim']->full_name_bangla.' and Birth date: '.$pilgrimStatus['singlePilgrim']->birth_date;
//                echo 'NID:'.$pilgrimStatus['singlePilgrim']->district.' and Birth date: '.$pilgrimStatus['singlePilgrim']->per_district;
//                dd($nidDataRaw);
                $dataDecoded = json_decode($nidDataRaw->responses);
                if ($dataDecoded === null || !is_object($dataDecoded) ) {
                    $nidData['permanent_address'] = CommonFunction::convertUTF8($this->parsePartialNID($nidDataRaw->responses, 'permanentAddress'));
                    $nidData['present_address'] = CommonFunction::convertUTF8($this->parsePartialNID($nidDataRaw->responses, 'presentAddress'));
                } else{
                    $nidData['permanent_address'] = CommonFunction::convertUTF8($dataDecoded->return->permanentAddress);
                    $nidData['present_address'] = CommonFunction::convertUTF8($dataDecoded->return->presentAddress);
                }

                $pilgrimStatus ['total'] = Pilgrim::where(['identity' => 'NID', 'is_archived'=>0])->count();
                $pilgrimStatus ['processed'] = Pilgrim::where(['area_processed' => 1, 'identity' => 'NID', 'is_archived'=>0])->count();
                $pilgrimStatus['not_processed'] = Pilgrim::where(['area_processed' => 0, 'identity' => 'NID', 'is_archived'=>0])->count();
                $pilgrimStatus['processed_with_error'] = Pilgrim::where(['area_processed' => -1, 'identity' => 'NID', 'is_archived'=>0])->count();
                $pilgrimStatus['processed_with_error2'] = Pilgrim::where(['area_processed' => -2, 'identity' => 'NID', 'is_archived'=>0])->count();

                return view("support::pilgrim_area_id.form", compact('pilgrimStatus', 'districts', 'nidData','offset'));

            }else{
                Session::flash('error', 'Pilgrim not found with this offset.');

                return redirect('support/pilgrim-single')->withInput();
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.');

            return redirect()->back()->withInput();
        }
    }

    public function saveSinglePilgrimDistrict(Request $request)
    {
        $offset = $request->get('offset');
        try {
            //   dd($request->all());
            $district = AreaInfo::where('area_id',$request->get('present_district'))->pluck('area_nm_ban');
            $thana = AreaInfo::where('area_id',$request->get('present_thana'))->pluck('area_nm_ban');
            $per_district = AreaInfo::where('area_id',$request->get('permanent_district'))->pluck('area_nm_ban');
            $per_thana = AreaInfo::where('area_id',$request->get('permanent_thana'))->pluck('area_nm_ban');

            Pilgrim::where('id', Encryption::decodeId($request->get('pilgrimId')))->update([
                'district' => $district,
                'police_station' => $thana,
                'per_district' => $per_district,
                'per_police_station' => $per_thana,
                'district_id' => $request->get('present_district'),
                'thana_id' => $request->get('present_thana'),
                'per_district_id' => $request->get('permanent_district'),
                'per_thana_id' => $request->get('permanent_thana'),
                'area_processed' => 1,
            ]);
            Session::flash('success', 'Pilgrims address change successfully!');

            return redirect('support/get-single-pilgrim?offset='.$offset);

        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.'.$e->getMessage());
            return redirect('support/pilgrim-single')->withInput();
//            return redirect('support/get-single-pilgrim/'.$offset)->withInput();
        }
    }

    public function autoCorrection(Request $request)
    {
        try {
            $pilgrims = Pilgrim::where(['area_processed' => -1, 'is_archived'=>0])->limit($request->get('limit'))->orderBy('id')->get();
            if ($pilgrims) {
                $count = 0;
                foreach ($pilgrims as $pilgrim) {
//                $nidDataRaw = PilgrimNid::select('responses')->where('nid', '19624717554663682')->where('dob', '1962-08-09')->first();
                    $nidDataRaw = PilgrimNid::where('nid', $pilgrim->national_id)->where('dob', $pilgrim->birth_date)->where('verification_flag',1)->orderBy('id','desc')->first();
                    if ($nidDataRaw) {

                        $dataDecoded = json_decode($nidDataRaw->responses);
                        if ($dataDecoded === null || !is_object($dataDecoded)) {
                            $nidData['permanent_address'] = CommonFunction::convertUTF8($this->parsePartialNID($nidDataRaw->responses, 'permanentAddress'));
                            $nidData['present_address'] = CommonFunction::convertUTF8($this->parsePartialNID($nidDataRaw->responses, 'presentAddress'));
                        } else {
                            $nidData['permanent_address'] = CommonFunction::convertUTF8($dataDecoded->return->permanentAddress);
                            $nidData['present_address'] = CommonFunction::convertUTF8($dataDecoded->return->presentAddress);
                        }

                        if (!empty($nidData['permanent_address']) || !empty($nidData['present_address'])) {
                            $address = PilgrimController::explodeAddressUpdated($nidData['present_address']);
                            unset($address['thana']);
                            $address2 = PilgrimController::explodeAddressUpdated($nidData['permanent_address']);
                            unset($address2['thana']);

                            $perAddress = [];
                            foreach ($address2 as $k => $v) {
                                $perAddress['per_' . $k] = $v;
                            }

                            Pilgrim::where('id', $pilgrim->id)->update($address);
                            Pilgrim::where('id', $pilgrim->id)->update($perAddress);

                            $pilgrimGet = Pilgrim::findOrFail($pilgrim->id);
                            if ($pilgrimGet->district_id > 0 && $pilgrimGet->thana_id > 0 && $pilgrimGet->per_district_id > 0 && $pilgrimGet->per_thana_id > 0) {
                                $area_processed = 1;
                            } else {
                                $area_processed = -2;
                            }
                            Pilgrim::where('id', $pilgrimGet->id)->update([
                                'area_processed' => $area_processed,
                            ]);

                            ++$count;
//                    $pilgrim = Pilgrim::findOrFail($pilgrim->id);
//                    echo '<pre>';print_r($address);print_r($perAddress); echo '<hr/>';
                        }
                    }
                }

                Session::flash('success', 'Thana/Police Station has been changed successfully! for '.$count.' pilgrims');
            }else{
                Session::flash('error', 'No pilgrims found!');
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Sorry! Something went wrong.'.$e->getMessage());
        }
        return redirect('support/auto-correction')->withInput();
    }

    public function imageProcessing(){
        return view("support::image-processing");
    }

    public function startImageProcessing(){
        // updating image_size field
        $images_id = ImgPilgrim::where('image_size',0)->get(['id']);
        $count = count($images_id);
        if($count>0){
            foreach($images_id as $key=>$value){
                \DB::statement("UPDATE img_pilgrim SET image_size=LENGTH(details) WHERE id='$value->id'");
            }
        }

        $img_config = CommonFunction::getImageDocConfig('IMAGE_SIZE');
        $img_size_limit = $img_config['IMAGE_MAX_SIZE']*2*1024;
//dd($img_config);
        // resize images
        $base64_images= ImgPilgrim::where('image_size','>=',$img_size_limit)->get(['id','details'])->take(100);
        if(count($base64_images)>0){
            foreach($base64_images as $key=>$value){
                $new_base64_img = "data:image/jpeg;base64,".base64_encode(ImageProcessing::resizeBase64WH($value->details,$img_config['IMAGE_MAX_WIDTH'],$img_config['IMAGE_MAX_HEIGHT']));
                ImgPilgrim::where('id',$value->id)
                    ->update(['details'=>$new_base64_img]);
                \DB::statement("UPDATE img_pilgrim SET image_size=LENGTH(details) WHERE id='$value->id'");
            }
            Session::flash('success', "Processed ".count($base64_images)." images.");
//                    Session::flash('success', "Processed ".count($base64_images)." images.".json_encode($base64_images));
        }else{
            Session::flash('error', 'All image has been processed.');
        }
        return redirect('support/image-processing');
    }

    /* End Area ID Processing of Pilgrim */

    public function getThanaByDistrictId(Request $request) {
        $district_id = $request->get('districtId');

        if($request->get('lang')=='en'){
            $filed = 'area_nm';
        }else{
            $filed = 'area_nm_ban';
        }
        $thanas = AreaInfo::where(['pare_id' => $district_id, 'area_type'=>3])->orderBy($filed, 'ASC')->lists($filed, 'area_id');
        $data = ['responseCode' => 1, 'data' => $thanas];
        return response()->json($data);
    }

    public function parsePartialNID($data, $key) {
        $tag = '"' . $key . '":"';
        $i = strpos($data, $tag);
        if ($i > 0) {
            $k = 0;
            while ($k < 100) {
                $j = strpos($data, '"', $i + 1 + strlen($tag));
                if ($j > 0) {
                    if (substr($data, $j - 1, 1) == '\\') {
                        $k++;
                        continue;
                    } else {
                        return substr($data, $i + strlen($tag), $j - ($i + strlen($tag)));
                    }
                } else {
                    break;
                }
            }
        }
        return '';
    }


    /*     * *******************End of Controller******************** */
}
