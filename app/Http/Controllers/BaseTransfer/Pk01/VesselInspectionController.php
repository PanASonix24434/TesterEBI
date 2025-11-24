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
use App\Models\Inspection;
use App\Models\LandingBase;
use App\Models\LPI\LpiEngine;
use App\Models\LPI\LpiEquipment;
use App\Models\LPI\LpiInspection;
use App\Models\LPI\LpiVessel;
use App\Models\ProfileUser;
use App\Models\Systems\AuditLog;
use App\Models\User;
use App\Models\Vessel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VesselInspectionController extends Controller
{
    protected $positiveStatuses = [BaseTransferStatus::STA_SEMAKANVESEL->value];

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

        return view('app.base_transfer.pk01.vesselinspection.index', [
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

        //lpi
        $inspection = Inspection::where('vessel_id',$app->vessel_id)->where('application_id',$id)->latest()->first();
        $lpiInspection = null;
        $lpiVessel = null;
        $lpiEngine = null;
        $lpiEquipment = null;
        if($inspection){
            $lpiInspection = LpiInspection::where('inspection_id',$inspection->id)->latest()->first();
            if($lpiInspection){
                $lpiVessel = LpiVessel::where('lpi_inspection_id',$lpiInspection->id)->latest()->first();
                $lpiEngine = LpiEngine::where('lpi_inspection_id',$lpiInspection->id)->latest()->first();
                $lpiEquipment = LpiEquipment::where('lpi_inspection_id',$lpiInspection->id)->latest()->first();
            }
        }
        //lpi
        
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
        
        return view('app.base_transfer.pk01.vesselinspection.show', [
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

            //lpi
            'inspection' => $inspection,
            'lpiInspection' => $lpiInspection,
            'lpiVessel' => $lpiVessel,
            'lpiEngine' => $lpiEngine,
            'lpiEquipment' => $lpiEquipment,
            //lpi

            'applicationType' => $applicationType,
            'moduleName' => $moduleName,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updatevessel(Request $request, string $id)
    {
        DB::beginTransaction();

        try{
            $helper = new Helper();
            // $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_SOKONGANDAERAH);

            $app = Application::find($id);
            // $app->application_status_id = $statusId;
            $app->updated_by = Auth::id();
            $app->save();

            $transferApplication = BaseTransferApp::where('application_id',$id)->first();
            $transferApplication->updated_by = Auth::id();
            $transferApplication->save();

            $inspection = Inspection::where('application_id',$id)->latest()->first();
            $lpiInspection = null;
            $lpiVessel = null;
            if($inspection){
                $lpiInspection = LpiInspection::where('inspection_id',$inspection->id)->latest()->first();
                if($lpiInspection){
                    $lpiVessel = LpiVessel::where('lpi_inspection_id',$lpiInspection->id)->latest()->first();
                }
            }
            else{
                $inspection = new Inspection();
                $inspection->application_id = $id;
                $inspection->vessel_id = $app->vessel_id;
                $inspection->created_by = Auth::id();
                $inspection->updated_by = Auth::id();
                $inspection->save();
            }

            if($lpiInspection == null){
                $lpiInspection = new LpiInspection();
                $lpiInspection->inspection_id = $inspection->id;
                $lpiInspection->created_by = Auth::id();
                $lpiInspection->updated_by = Auth::id();
                $lpiInspection->save();
            }
            if($lpiVessel == null){
                $lpiVessel = new LpiVessel();
                $lpiVessel->lpi_inspection_id = $lpiInspection->id;
                $lpiVessel->created_by = Auth::id();
            }

            $lpiVessel->width_marker_nail = $request->width_marker_nail;
            $lpiVessel->width_marker_nail_comment = $request->width_marker_nail_comment;
            
            $lpiVessel->pilot_house_paint_true = $request->pilot_house_paint_true;
            $lpiVessel->pilot_house_paint_bright = $request->pilot_house_paint_bright;
            $lpiVessel->pilot_house_has_zone_code = $request->pilot_house_has_zone_code;
            $lpiVessel->pilot_house_alphabet = $request->pilot_house_alphabet;
            $lpiVessel->pilot_house_on_roof = $request->pilot_house_on_roof;
            $lpiVessel->pilot_house_comment = $request->pilot_house_comment;
            
            $lpiVessel->iron_hammer_marker = $request->iron_hammer_marker;
            $lpiVessel->iron_hammer_alphabet = $request->iron_hammer_alphabet;
            $lpiVessel->iron_hammer_comment = $request->iron_hammer_comment;
            
            $lpiVessel->registration_number_is_punch = $request->registration_number_is_punch;
            $lpiVessel->registration_number_is_paint = $request->registration_number_is_paint;
            $lpiVessel->registration_number_comment = $request->registration_number_comment;
            
            $lpiVessel->tinplate = $request->tinplate;
            $lpiVessel->tinplate_no = $request->tinplate_no;
            
            $lpiVessel->has_qr_code = $request->has_qr_code;
            $lpiVessel->qr_code_is_working = $request->qr_code_is_working;
            if ($request->hasFile('qr_picture_path')) {
                $qrPicturePath = $request->file('qr_picture_path')->store('basetransfer/lpi', 'public');
                $lpiVessel->qr_picture_path = $qrPicturePath;
            }
            $lpiVessel->qr_picture_comment = $request->qr_picture_comment;
            
            $lpiVessel->has_white_stripes = $request->has_white_stripes;
            $lpiVessel->white_stripes_is_bright = $request->white_stripes_is_bright;
            $lpiVessel->net_drum_quantity = $request->net_drum_quantity;
            $lpiVessel->pukat_tunda_comment = $request->pukat_tunda_comment;
            
            $lpiVessel->length_udv = $request->length_udv;
            $lpiVessel->width_udv = $request->width_udv;
            $lpiVessel->depth_udv = $request->depth_udv;
            $lpiVessel->grt_total = $request->grt_total;
            $lpiVessel->gt_amount = $request->gt_total;
            
            $lpiVessel->ugv_a = $request->ugv_a;
            $lpiVessel->ugv_b = $request->ugv_b;
            $lpiVessel->ugv_c = $request->ugv_c;
            $lpiVessel->ugv_d = $request->ugv_d;
            $lpiVessel->ugv_e = $request->ugv_e;
            $lpiVessel->ugv_f = $request->ugv_f;
            
            if ($request->hasFile('tinplate_path')) {
                $tinplatePath = $request->file('tinplate_path')->store('basetransfer/lpi', 'public');
                $lpiVessel->tinplate_path = $tinplatePath;
            }
            if ($request->hasFile('vessel_picture_left_path')) {
                $vesselPictureLeftPath = $request->file('vessel_picture_left_path')->store('basetransfer/lpi', 'public');
                $lpiVessel->vessel_picture_left_path = $vesselPictureLeftPath;
            }
            if ($request->hasFile('vessel_picture_right_path')) {
                $vesselPictureRightPath = $request->file('vessel_picture_right_path')->store('basetransfer/lpi', 'public');
                $lpiVessel->vessel_picture_right_path = $vesselPictureRightPath;
            }
            if ($request->hasFile('vessel_picture_front_path')) {
                $vesselPictureFrontPath = $request->file('vessel_picture_front_path')->store('basetransfer/lpi', 'public');
                $lpiVessel->vessel_picture_front_path = $vesselPictureFrontPath;
            }
            if ($request->hasFile('vessel_picture_back_path')) {
                $vesselPictureBackPath = $request->file('vessel_picture_back_path')->store('basetransfer/lpi', 'public');
                $lpiVessel->vessel_picture_back_path = $vesselPictureBackPath;
            }
            if ($request->hasFile('vessel_picture_overall_path')) {
                $vesselPictureOverallPath = $request->file('vessel_picture_overall_path')->store('basetransfer/lpi', 'public');
                $lpiVessel->vessel_picture_overall_path = $vesselPictureOverallPath;
            }

            $lpiVessel->updated_by = Auth::id();
            $lpiVessel->save();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01vesselinspection', 'updatevessel', $audit_details);

            DB::commit();

            return redirect()->route('basetransfer.vesselinspection.show',$id)->with('alert', 'Permohonan Berjaya Disimpan !!');
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01vesselinspection', 'updatevessel', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan Gagal Disimpan !!');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateengine(Request $request, string $id)
    {
        DB::beginTransaction();

        try{
            $helper = new Helper();

            $app = Application::find($id);
            $app->updated_by = Auth::id();
            $app->save();

            $transferApplication = BaseTransferApp::where('application_id',$id)->first();
            $transferApplication->updated_by = Auth::id();
            $transferApplication->save();

            $inspection = Inspection::where('application_id',$id)->latest()->first();
            $lpiInspection = null;
            $lpiEngine = null;
            if($inspection){
                $lpiInspection = LpiInspection::where('inspection_id',$inspection->id)->latest()->first();
                if($lpiInspection){
                    $lpiEngine = LpiEngine::where('lpi_inspection_id',$lpiInspection->id)->latest()->first();
                }
            }
            else{
                $inspection = new Inspection();
                $inspection->application_id = $id;
                $inspection->vessel_id = $app->vessel_id;
                $inspection->created_by = Auth::id();
                $inspection->updated_by = Auth::id();
                $inspection->save();
            }

            if($lpiInspection == null){
                $lpiInspection = new LpiInspection();
                $lpiInspection->inspection_id = $inspection->id;
                $lpiInspection->created_by = Auth::id();
                $lpiInspection->updated_by = Auth::id();
                $lpiInspection->save();
            }
            if($lpiEngine == null){
                $lpiEngine = new LpiEngine();
                $lpiEngine->lpi_inspection_id = $lpiInspection->id;
                $lpiEngine->created_by = Auth::id();
            }

            $lpiEngine->engine_brand = $request->engine_brand;
            $lpiEngine->engine_model = $request->engine_model;
            $lpiEngine->engine_has_turbo = $request->engine_has_turbo;
            $lpiEngine->turbo_hp = $request->turbo_hp;
            $lpiEngine->engine_no = $request->engine_no;
            $lpiEngine->has_pev = $request->has_pev;
            $lpiEngine->pev_no = $request->pev_no;
            
            if ($request->hasFile('engine_picture_path')) {
                $enginePicturePath = $request->file('engine_picture_path')->store('basetransfer/lpi', 'public');
                $lpiEngine->engine_picture_path = $enginePicturePath;
            }
            if ($request->hasFile('engine_no_picture_path')) {
                $engineNoPicturePath = $request->file('engine_no_picture_path')->store('basetransfer/lpi', 'public');
                $lpiEngine->engine_no_picture_path = $engineNoPicturePath;
            }
            if ($request->hasFile('pev_no_picture_path')) {
                $pevNoPicturePath = $request->file('pev_no_picture_path')->store('basetransfer/lpi', 'public');
                $lpiEngine->pev_no_picture_path = $pevNoPicturePath;
            }
            if ($request->hasFile('turbo_picture_path')) {
                $turboPicturePath = $request->file('turbo_picture_path')->store('basetransfer/lpi', 'public');
                $lpiEngine->turbo_picture_path = $turboPicturePath;
            }

            $lpiEngine->engine_brand_additional = $request->engine_brand_additional;
            $lpiEngine->engine_model_additional = $request->engine_model_additional;
            $lpiEngine->engine_has_turbo_additional = $request->engine_has_turbo_additional;
            $lpiEngine->turbo_hp_additional = $request->turbo_hp_additional;
            $lpiEngine->engine_no_additional = $request->engine_no_additional;
            $lpiEngine->has_pev_additional = $request->has_pev_additional;
            $lpiEngine->pev_no_additional = $request->pev_no_additional;
            
            if ($request->hasFile('engine_picture_path_additional')) {
                $enginePicturePathAdditional = $request->file('engine_picture_path_additional')->store('basetransfer/lpi', 'public');
                $lpiEngine->engine_picture_path_additional = $enginePicturePathAdditional;
            }
            if ($request->hasFile('engine_no_picture_path_additional')) {
                $engineNoPicturePathAdditional = $request->file('engine_no_picture_path_additional')->store('basetransfer/lpi', 'public');
                $lpiEngine->engine_no_picture_path_additional = $engineNoPicturePathAdditional;
            }
            if ($request->hasFile('pev_no_picture_path_additional')) {
                $pevNoPictureCommentAdditional = $request->file('pev_no_picture_path_additional')->store('basetransfer/lpi', 'public');
                $lpiEngine->pev_no_picture_path_additional = $pevNoPictureCommentAdditional;
            }
            if ($request->hasFile('turbo_picture_path_additional')) {
                $turboPicturePathAdditional = $request->file('turbo_picture_path_additional')->store('basetransfer/lpi', 'public');
                $lpiEngine->turbo_picture_path_additional = $turboPicturePathAdditional;
            }

            $lpiEngine->updated_by = Auth::id();
            $lpiEngine->save();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01vesselinspection', 'updateengine', $audit_details);

            DB::commit();

            return redirect()->route('basetransfer.vesselinspection.show',$id)->with('alert', 'Permohonan Berjaya Disimpan !!');
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01vesselinspection', 'updateengine', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan Gagal Disimpan !!');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateequipment(Request $request, string $id)
    {
        DB::beginTransaction();

        try{
            $helper = new Helper();

            $app = Application::find($id);
            $app->updated_by = Auth::id();
            $app->save();

            $transferApplication = BaseTransferApp::where('application_id',$id)->first();
            $transferApplication->updated_by = Auth::id();
            $transferApplication->save();

            $inspection = Inspection::where('application_id',$id)->latest()->first();
            $lpiInspection = null;
            $lpiEquipment = null;
            if($inspection){
                $lpiInspection = LpiInspection::where('inspection_id',$inspection->id)->latest()->first();
                if($lpiInspection){
                    $lpiEquipment = LpiEquipment::where('lpi_inspection_id',$lpiInspection->id)->latest()->first();
                }
            }
            else{
                $inspection = new Inspection();
                $inspection->application_id = $id;
                $inspection->vessel_id = $app->vessel_id;
                $inspection->created_by = Auth::id();
                $inspection->updated_by = Auth::id();
                $inspection->save();
            }

            if($lpiInspection == null){
                $lpiInspection = new LpiInspection();
                $lpiInspection->inspection_id = $inspection->id;
                $lpiInspection->created_by = Auth::id();
                $lpiInspection->updated_by = Auth::id();
                $lpiInspection->save();
            }
            if($lpiEquipment == null){
                $lpiEquipment = new LpiEquipment();
                $lpiEquipment->lpi_inspection_id = $lpiInspection->id;
                $lpiEquipment->created_by = Auth::id();
            }

            $lpiEquipment->main_equipment_id = $request->main_equipment_id;
            $lpiEquipment->additional_equipment_id = $request->additional_equipment_id;

            $lpiEquipment->updated_by = Auth::id();
            $lpiEquipment->save();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01vesselinspection', 'updateequipment', $audit_details);

            DB::commit();

            return redirect()->route('basetransfer.vesselinspection.show',$id)->with('alert', 'Permohonan Berjaya Disimpan !!');
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01vesselinspection', 'updateequipment', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan Gagal Disimpan !!');
        }
    }
}
