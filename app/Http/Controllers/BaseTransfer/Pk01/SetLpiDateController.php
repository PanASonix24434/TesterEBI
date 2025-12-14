<?php

namespace App\Http\Controllers\BaseTransfer\Pk01;

use App\Enums\BaseTransferStatus;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\BaseTransfer\BaseTransferApp;
use App\Models\BaseTransfer\BaseTransferDoc;
use App\Models\BaseTransfer\BaseTransferLog;
use App\Models\CodeMaster;
use App\Models\Helper;
use App\Models\LandingBase;
use App\Models\ProfileUser;
use App\Models\Systems\AuditLog;
use App\Models\User;
use App\Models\Vessel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SetLpiDateController extends Controller
{
    protected $positiveStatuses = [BaseTransferStatus::STA_PENETAPANTARIKH->value];

    protected $negativeStatuses = [];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = User::find(Auth::id());
        $helper = new Helper();
        $applicationType = CodeMaster::where('type','application_type')->where('code',BaseTransferApp::CODEPK01)->first();

        $mergedStatuses = array_merge($this->positiveStatuses, $this->negativeStatuses);
        $statusesId = CodeMaster::where('type','base_transfer_status')->whereIn('name',$mergedStatuses)->get()->pluck('id')->toArray();

        $applications = Application::leftJoin('vessels','vessels.id','applications.vessel_id')
        ->leftJoin('code_masters as app_type','app_type.id','applications.application_type_id')
        ->leftJoin('code_masters as app_status','app_status.id','applications.application_status_id')
        ->where('applications.application_type_id',$applicationType->id)
        ->whereIn('applications.application_status_id',$statusesId);

        if($user->username != '111111111111'){
            $applications->where('applications.entity_id',$user->entity_id);
        }

        $applications->select(
            'applications.id',
            'applications.reference_no',
            'vessels.registration_no',
            'vessels.zone',
            'app_type.name as app_name',
            'applications.submitted_at',
            'app_status.name as status', //name_ms for pemohon, name for pegawai
            'applications.application_status_id'
            )
        ->sortable();

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();
            
        //----------------start statusIds--------------------
        $positiveStatusIds = CodeMaster::where('type','base_transfer_status') //used at logs
        ->whereIn('name',$this->positiveStatuses)->select('id')->get();
        $negativeStatusIds = CodeMaster::where('type','base_transfer_status') //used at logs
        ->whereIn('name',$this->negativeStatuses)->select('id')->get();
        //----------------end statusIds--------------------

        return view('app.base_transfer.pk01.setlpidate.index', [
            'applications' => $applications->orderBy('applications.submitted_at','desc')->paginate(10),
            'applicationType' => $applicationType,
            'moduleName' => $moduleName,
            'positiveStatusIds' => $positiveStatusIds,
            'negativeStatusIds' => $negativeStatusIds,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request,string $id)
    {
        $user = User::find(Auth::id());
        $helper = new Helper();
        $applicationType = CodeMaster::where('type','application_type')->where('code',BaseTransferApp::CODEPK01)->first();

        $app = Application::find($id);
        $baseTransferApp = BaseTransferApp::where('application_id',$id)->first();
        
        $owner = User::select('id','name','username as ic_no','email')->find($app->user_id);
        $ownerProfile = ProfileUser::where('user_id',$app->user_id)->latest()->first();
        
        $allVessel = Vessel::where('user_id',$owner->id)->get();
        $vessel = Vessel::find($app->vessel_id);
        $base = LandingBase::find($vessel->base_id);

        $docs = BaseTransferDoc::where('application_id',$id)->get();

        $logs = BaseTransferLog::leftJoin('code_masters','code_masters.id','base_transfer_logs.application_status_id')
        ->leftJoin('users','users.id','base_transfer_logs.created_by')
        ->where('application_id',$id)
        ->where('is_editing',false)
        ->orderBy('updated_at')
        ->select('base_transfer_logs.*','code_masters.name as status_name','users.name as actor_name')->get();

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();
        
        return view('app.base_transfer.pk01.setlpidate.show', [
            'id' => $id,
            'app' => $app,
            'baseTransferApp' => $baseTransferApp,
            'owner' => $owner,
            'ownerProfile' => $ownerProfile,
            'allVessel' => $allVessel,
            'vessel' => $vessel,
            'base' => $base,
            'docs' => $docs,
            'logs' => $logs,

            'applicationType' => $applicationType,
            'moduleName' => $moduleName,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();

        try{
            $helper = new Helper();
            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_SEMAKANVESEL->value);

            $app = Application::find($id);
            $app->application_status_id = $statusId;
            $transferApplication = BaseTransferApp::where('application_id',$id)->first();
            if($request->inspection_confirm_flag == 'sah'){
                $transferApplication->check_date_locked = $transferApplication->check_date_suggestion;
                $transferApplication->check_time_locked = $transferApplication->check_time_suggestion;
                $transferApplication->check_location_locked = $transferApplication->check_location_suggestion;
            }
            elseif($request->inspection_confirm_flag == 'pinda'){
                $transferApplication->check_date_locked = $request->inspection_date_new;
                $transferApplication->check_time_locked = $request->inspection_time_new;
                $transferApplication->check_location_locked = $request->inspection_location_new;
            }

            $transferApplication->updated_by = Auth::id();
            $transferApplication->save();
            
            $app->updated_by = Auth::id();
            $app->save();

            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_PENETAPANTARIKH->value);
            $transferLog = new BaseTransferLog();
            $transferLog->application_id = $app->id;
            $transferLog->application_status_id = $statusId;
            if($request->inspection_confirm_flag == 'sah'){
                $transferLog->action = BaseTransferLog::ACT_SAH;
            }elseif($request->inspection_confirm_flag == 'pinda'){
                $transferLog->action = BaseTransferLog::ACT_PINDA;
            }
            $transferLog->remark = $request->remark;
            $transferLog->created_by = Auth::id();
            $transferLog->updated_by = Auth::id();
            $transferLog->save();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01setlpidate', 'update', $audit_details);

            DB::commit();

            return redirect()->route('basetransfer.setlpidate.index')->with('alert', 'Permohonan berjaya dihantar !!');
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01setlpidate', 'update', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan Gagal Dihantar !!');
        }
    }
}
