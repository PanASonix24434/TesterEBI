<?php

namespace App\Http\Controllers\BaseTransfer\Pk01;

use App\Http\Controllers\Controller;
use App\Models\BaseTransfer\BaseTransferApp;
use App\Models\BaseTransfer\BaseTransferDoc;
use App\Models\BaseTransfer\BaseTransferLog;
use App\Models\BaseTransfer\BaseTransferType;
use App\Models\CodeMaster;
use App\Models\Helper;
use App\Models\LandingBase;
use App\Models\Systems\AuditLog;
use App\Models\User;
use App\Models\Vessel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HqSupportController extends Controller
{
    protected $positiveStatuses = ['SOKONGAN HQ','SOKONGAN HQ (KELULUSAN)'];

    protected $negativeStatuses = ['SOKONGAN HQ - TIDAK LENGKAP', 'SOKONGAN HQ - TIDAK LENGKAP (KELULUSAN)'];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = User::find(Auth::id());
        $helper = new Helper();
        $transferType = BaseTransferType::where('code',BaseTransferType::CODEPK01)->first();

        $mergedStatuses = array_merge($this->positiveStatuses, $this->negativeStatuses);
        $statusesId = CodeMaster::where('type','base_transfer_status')->whereIn('name',$mergedStatuses)->get()->pluck('id')->toArray();

        $applications = BaseTransferApp::leftJoin('vessels','vessels.id','base_transfer_apps.vessel_id')
        ->leftJoin('base_transfer_types','base_transfer_types.id','base_transfer_apps.base_transfer_type_id')
        ->leftJoin('code_masters','code_masters.id','base_transfer_apps.base_transfer_status_id')
        ->where('base_transfer_type_id',$transferType->id)
        ->whereIn('base_transfer_apps.base_transfer_status_id',$statusesId);

        if($user->username != '111111111111'){
            $applications->where('ori_state_id',$user->entity_id);
        }

        $applications->select(
            'base_transfer_apps.id',
            'base_transfer_apps.reference_number',
            'vessels.registration_no',
            'vessels.zone',
            'base_transfer_types.name as app_name',
            'base_transfer_apps.submitted_at',
            'code_masters.name as status',
            'base_transfer_apps.base_transfer_status_id'
            )
        ->sortable();

        $applicationType = $transferType;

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
        $statuseKelulusanId = CodeMaster::where('type','base_transfer_status')->where('name','SOKONGAN HQ (KELULUSAN)')->first()->id;

        return view('app.base_transfer.pk01.hqsupport.index', [
            'applications' => $applications->orderBy('base_transfer_apps.created_at','desc')->paginate(10),
            'applicationType' => $applicationType,
            'moduleName' => $moduleName,
            'positiveStatusIds' => $positiveStatusIds,
            'negativeStatusIds' => $negativeStatusIds,
            
            'statuseKelulusanId' => $statuseKelulusanId,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request,string $id)
    {
        $user = User::find(Auth::id());
        $helper = new Helper();
        $applicationType = BaseTransferType::where('code',BaseTransferType::CODEPK01)->first();

        $app = BaseTransferApp::where('base_transfer_apps.id',$id)
        ->select('base_transfer_apps.*')
        ->first();

        $owner = User::select('id','name','username as ic_no','email')->find($app->user_id);
        $allVessel = Vessel::where('user_id',$owner->id)->get();
        $vessel = Vessel::find($app->vessel_id);
        $base = LandingBase::find($vessel->base_id);

        $docs = BaseTransferDoc::where('base_transfer_app_id',$id)->get();

        $logs = BaseTransferLog::leftJoin('code_masters','code_masters.id','base_transfer_logs.base_transfer_status_id')
        ->leftJoin('users','users.id','base_transfer_logs.created_by')
        ->where('base_transfer_app_id',$id)
        ->where('is_editing',false)
        ->orderBy('updated_at')
        ->select('base_transfer_logs.*','code_masters.name as status_name','users.name as actor_name')->get();

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();
        
        return view('app.base_transfer.pk01.hqsupport.show', [
            'id' => $id,
            'app' => $app,
            'owner' => $owner,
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
     * Display the specified resource.
     */
    public function show2(Request $request,string $id)
    {
        $user = User::find(Auth::id());
        $helper = new Helper();
        $applicationType = BaseTransferType::where('code',BaseTransferType::CODEPK01)->first();

        $app = BaseTransferApp::where('base_transfer_apps.id',$id)
        ->select('base_transfer_apps.*')
        ->first();

        $owner = User::select('id','name','username as ic_no','email')->find($app->user_id);
        $allVessel = Vessel::where('user_id',$owner->id)->get();
        $vessel = Vessel::find($app->vessel_id);
        $base = LandingBase::find($vessel->base_id);

        $docs = BaseTransferDoc::where('base_transfer_app_id',$id)->get();

        $logs = BaseTransferLog::leftJoin('code_masters','code_masters.id','base_transfer_logs.base_transfer_status_id')
        ->leftJoin('users','users.id','base_transfer_logs.created_by')
        ->where('base_transfer_app_id',$id)
        ->where('is_editing',false)
        ->orderBy('updated_at')
        ->select('base_transfer_logs.*','code_masters.name as status_name','users.name as actor_name')->get();

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();
        
        return view('app.base_transfer.pk01.hqsupport.show2', [
            'id' => $id,
            'app' => $app,
            'owner' => $owner,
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
            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status','KEPUTUSAN HQ (KEBENARAN)');
            $statusId2 = $helper->getCodeMasterIdByTypeName('base_transfer_status','SEMAKAN HQ');

            $transferApplication = BaseTransferApp::find($id);
            if($request->review_flag == 1){
                $transferApplication->base_transfer_status_id = $statusId;
            }
            elseif($request->review_flag == 0){
                $transferApplication->base_transfer_status_id = $statusId2;
            }

            $transferApplication->updated_by = Auth::id();
            $transferApplication->save();

            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status','SOKONGAN HQ');
            $transferLog = new BaseTransferLog();
            $transferLog->base_transfer_app_id = $transferApplication->id;
            $transferLog->base_transfer_status_id = $statusId;
            if($request->review_flag == 1){
                if($request->support_flag == 1) $transferLog->action = BaseTransferLog::ACT_SOKONG;
                if($request->support_flag == 0) $transferLog->action = BaseTransferLog::ACT_TIDAK_SOKONG;
            }elseif($request->review_flag == 0){
                $transferLog->action = BaseTransferLog::ACT_TIDAK_LENGKAP;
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

            return redirect()->route('basetransfer.hqsupport.index')->with('alert', 'Permohonan berjaya dihantar !!');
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

    /**
     * Update the specified resource in storage.
     */
    public function update2(Request $request, string $id)
    {
        DB::beginTransaction();

        try{
            $helper = new Helper();
            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status','KEPUTUSAN HQ (KELULUSAN)');
            $statusId2 = $helper->getCodeMasterIdByTypeName('base_transfer_status','SEMAKAN HQ (KELULUSAN)');

            $transferApplication = BaseTransferApp::find($id);
            if($request->review_flag == 1){
                $transferApplication->base_transfer_status_id = $statusId;
            }
            elseif($request->review_flag == 0){
                $transferApplication->base_transfer_status_id = $statusId2;
            }

            $transferApplication->updated_by = Auth::id();
            $transferApplication->save();

            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status','SOKONGAN HQ (KELULUSAN)');
            $transferLog = new BaseTransferLog();
            $transferLog->base_transfer_app_id = $transferApplication->id;
            $transferLog->base_transfer_status_id = $statusId;
            if($request->review_flag == 1){
                if($request->support_flag == 1) $transferLog->action = BaseTransferLog::ACT_SOKONG;
                if($request->support_flag == 0) $transferLog->action = BaseTransferLog::ACT_TIDAK_SOKONG;
            }elseif($request->review_flag == 0){
                $transferLog->action = BaseTransferLog::ACT_TIDAK_LENGKAP;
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

            return redirect()->route('basetransfer.hqsupport.index')->with('alert', 'Permohonan berjaya dihantar !!');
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
