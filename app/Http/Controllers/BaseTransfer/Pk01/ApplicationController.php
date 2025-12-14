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
use App\Models\ProfileUsers;
use App\Models\ReferenceNumber;
use App\Models\Systems\AuditLog;
use App\Models\User;
use App\Models\Vessel;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $helper = new Helper();
        $applicationType = CodeMaster::where('type','application_type')->where('code',BaseTransferApp::CODEPK01)->first();

        $applications = Application::leftJoin('vessels','vessels.id','applications.vessel_id')
        ->leftJoin('code_masters as app_type','app_type.id','applications.application_type_id')
        ->leftJoin('code_masters as app_status','app_status.id','applications.application_status_id')
        ->where('applications.application_type_id',$applicationType->id)
        //TODO: Pemilik/Pengurus
        ->where('applications.user_id',Auth::id())
        ->select(
            'applications.id',
            'applications.reference_no',
            'vessels.registration_no',
            'vessels.zone',
            'app_type.name as app_name',
            'applications.submitted_at',
            'app_status.name_ms as status', //name_ms for pemohon, name for pegawai
            'applications.application_status_id'
            );

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();

        //extra data
        $statusDisimpanId = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_DISIMPAN->value);
        $statusTidakLengkapId = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_TDKLNGKP->value);

        return view('app.base_transfer.pk01.application.index', [
            'applications' => $applications->orderBy('applications.created_at','desc')->paginate(10),
            'applicationType' => $applicationType,
            'moduleName' => $moduleName,
            'statusDisimpanId' => $statusDisimpanId,
            'statusTidakLengkapId' => $statusTidakLengkapId,
        ]);
    }

    public function create()
    {
        $vessels = Vessel::leftJoin('landing_bases','landing_bases.id','vessels.main_landing_base_id')
            ->leftJoin('code_masters as district','district.id','landing_bases.district_id')
            ->leftJoin('code_masters as state','state.id','district.parent_id')
            ->leftJoin('profile_users as profile','profile.user_id','vessels.user_id')
            //TODO: Pemilik/Pengurus
            ->where('vessels.user_id', Auth::id())
            ->select(
                'vessels.id',
                'vessels.registration_no',
                'landing_bases.id as landing_base_id',
                'landing_bases.district_id',
                'landing_bases.state_id'
            )
            ->get();
        $ownerProfile = ProfileUsers::where('user_id',Auth::id())->latest()->first();
        
        $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
        $districts = CodeMaster::where('type', 'district')->orderBy('parent_id')->orderBy('code')->get();
        $bases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->orderBy('name')->get();
        return view('app.base_transfer.pk01.application.create', [
            'vessels' => $vessels,
            'ownerProfile' => $ownerProfile,
            'states' => $states,
            'districts' => $districts,
            'bases' => $bases,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try{
            $helper = new Helper();
            $charsToTrim = " \n\r\t\v\0,";
            $appTypeId = $helper->getCodeMasterIdByTypeCode('application_type',BaseTransferApp::CODEPK01);
            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_DISIMPAN->value);

            $vessel = Vessel::find($request->selVessel);

            $application = new Application();
            $application->application_type_id = $appTypeId;
            $application->user_id = $vessel->user_id;
            $application->vessel_id = $request->selVessel;
            $application->application_status_id = $statusId;
            $application->created_by = Auth::id();
            $application->updated_by = Auth::id();
            $application->save();

            $baseTransferApp = new BaseTransferApp();
            $baseTransferApp->application_id  = $application->id;
            
            $baseTransferApp->address1 = strtoupper(trim($request->address1, $charsToTrim));
            $baseTransferApp->address2 = strtoupper(trim($request->address2, $charsToTrim));
            $baseTransferApp->address3 = strtoupper(trim($request->address3, $charsToTrim));
            $baseTransferApp->postcode = $request->postcode;
            if($request->city == null || empty(trim($request->city, $charsToTrim)))
                $baseTransferApp->city = strtoupper($helper->getCodeMasterNameById($request->selOwnerDistrict));
            else
                $baseTransferApp->city = strtoupper(trim($request->city, $charsToTrim));
            $baseTransferApp->owner_state_id = $request->selOwnerState;
            $baseTransferApp->owner_district_id = $request->selOwnerDistrict;
            
            $baseTransferApp->ori_state_id = $request->oriState;
            $baseTransferApp->ori_district_id = $request->oriDistrict;
            $baseTransferApp->ori_base_id = $request->oriBase;
            
            $baseTransferApp->transfer_state_id = $request->selState;
            $baseTransferApp->transfer_district_id = $request->selDistrict;
            $baseTransferApp->transfer_base_id = $request->selBase;

            $baseTransferApp->reason = strtoupper(trim($request->reason));

            $baseTransferApp->created_by = Auth::id();
            $baseTransferApp->updated_by = Auth::id();
            $baseTransferApp->save();

            $audit_details = json_encode([
                'application_type_id' => $appTypeId,
                'user_id' => $vessel->user_id,
                'vessel_id' => $request->selVessel,
                'base_transfer_status_id' => $statusId,
                'address1' => $request->address1,
                'address2' => $request->address2,
                'address3' => $request->address3,
                'postcode' => $request->postcode,
                'city' => $request->city,
                'owner_state_id' => $request->selOwnerState,
                'owner_district_id' => $request->selOwnerDistrict,

                'ori_state_id' => $request->oriState,
                'ori_district_id' => $request->oriDistrict,
                'ori_base_id' => $request->oriBase,
                'transfer_state_id' => $request->selState,
                'transfer_district_id' => $request->selDistrict,
                'transfer_base_id' => $request->selBase,
                'reason' => $request->reason,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01Application', 'store', $audit_details);

            DB::commit();

            return redirect()->route('basetransfer.application.editB',$application->id)->with('alert', 'Permohonan Berjaya Disimpan !!');
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                // 'base_transfer_type_id' => $transferTypeId,
                // 'user_id' => Auth::id(),
                'vessel_id' => $request->selVessel,
                // 'base_transfer_status_id' => $statusId,
                'address1' => $request->address1,
                'address2' => $request->address2,
                'address3' => $request->address3,
                'postcode' => $request->postcode,
                'city' => $request->city,
                'owner_state_id' => $request->selOwnerState,
                'owner_district_id' => $request->selOwnerDistrict,

                'ori_state_id' => $request->oriState,
                'ori_district_id' => $request->oriDistrict,
                'ori_base_id' => $request->oriBase,
                'transfer_state_id' => $request->selState,
                'transfer_district_id' => $request->selDistrict,
                'transfer_base_id' => $request->selBase,
                'reason' => $request->reason,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01Application', 'store', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan Gagal Disimpan !!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $helper = new Helper();
        $app = Application::find($id);
        $baseTransferApp = BaseTransferApp::where('application_id',$id)->first();
        $vessels = Vessel::leftJoin('landing_bases','landing_bases.id','vessels.main_landing_base_id')
            ->leftJoin('code_masters as district','district.id','landing_bases.district_id')
            ->leftJoin('code_masters as state','state.id','district.parent_id')
            ->where('user_id', Auth::id())
            ->select(
                'vessels.id',
                'vessels.registration_no',
                'landing_bases.id as landing_base_id',
                'landing_bases.district_id',
                'landing_bases.state_id'
            )
            ->get();
        
        $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
        $districts = CodeMaster::where('type', 'district')->get();
        $bases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->orderBy('name')->get();
        
        $ownerDistricts = collect();
        if($baseTransferApp->owner_state_id != null){
            $ownerDistricts = CodeMaster::where('parent_id', $baseTransferApp->owner_state_id)->orderBy('name')->get();
        }

        $oriState = null;
        $oriDistrict = null;
        $oriBase = null;
        if($app->vessel_id){
            if($baseTransferApp->ori_base_id) $oriBase = LandingBase::find($baseTransferApp->ori_base_id);
            if($oriBase!=null && $oriBase->district_id) $oriDistrict = CodeMaster::find($oriBase->district_id);
            if($oriDistrict!=null && $oriDistrict->parent_id) $oriState = CodeMaster::find($oriDistrict->parent_id);
        }
        $transferDistricts = collect();
        if($baseTransferApp->transfer_state_id != null){
            $transferDistricts = CodeMaster::where('parent_id', $baseTransferApp->transfer_state_id)->orderBy('name')->get();
        }
        $transferBases = collect();
        if($baseTransferApp->transfer_district_id != null){
            $transferBases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->where('district_id', $baseTransferApp->transfer_district_id)->orderBy('name')->get();
        }

        $docs = BaseTransferDoc::where('application_id',$id)->get();

        $applicationType = CodeMaster::where('type','application_type')->where('code',BaseTransferApp::CODEPK01)->first();
        $owner = User::select('id','name','username as ic_no','email')->find($app->user_id);
        $vessel = Vessel::find($app->vessel_id);

        
        $incompleteStatus = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_TDKLNGKP->value);
        $incompleteLog = null;
        if($app->application_status_id == $incompleteStatus){
            $districtReviewStatus = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_SEMAKANDAERAH->value);
            $incompleteLog = BaseTransferLog::where('application_id',$id)->where('application_status_id',$districtReviewStatus)->where('action','Tidak Lengkap')->where('is_editing',false)->latest()->first()->remark;
        }
        return view('app.base_transfer.pk01.application.show', [
            'id' => $id,
            'app' => $app,
            'baseTransferApp' => $baseTransferApp,
            'applicationType' => $applicationType,
            'owner' => $owner,
            'vessel' => $vessel,

            'ownerDistricts' => $ownerDistricts,

            'vessels' => $vessels,
            'states' => $states,
            'districts' => $districts,
            'bases' => $bases,

            'transferDistricts' => $transferDistricts,
            'transferBases' => $transferBases,
            
            'oriStateId' => optional($oriState)->id,
            'oriDistrictId' => optional($oriDistrict)->id,
            'oriBaseId' => optional($oriBase)->id,

            'docs' => $docs,

            'statusTidakLengkapId' => $incompleteStatus,
            'incompleteLog' => $incompleteLog,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $app = Application::find($id);
        $baseTransferApp = BaseTransferApp::where('application_id',$id)->first();
        $vessels = Vessel::leftJoin('landing_bases','landing_bases.id','vessels.main_landing_base_id')
            ->leftJoin('code_masters as district','district.id','landing_bases.district_id')
            ->leftJoin('code_masters as state','state.id','district.parent_id')
            ->where('user_id', Auth::id())
            ->select(
                'vessels.id',
                'vessels.registration_no',
                'landing_bases.id as landing_base_id',
                'landing_bases.district_id',
                'landing_bases.state_id'
            )
            ->get();
        
        $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
        $districts = CodeMaster::where('type', 'district')->get();
        $bases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->orderBy('name')->get();
        
        $ownerDistricts = collect();
        if($baseTransferApp->owner_state_id != null){
            $ownerDistricts = CodeMaster::where('parent_id', $baseTransferApp->owner_state_id)->orderBy('name')->get();
        }

        $oriState = null;
        $oriDistrict = null;
        $oriBase = null;
        if($app->vessel_id){
            $vessel = Vessel::leftJoin('landing_bases','landing_bases.id','vessels.main_landing_base_id')
            ->where('vessels.id', $app->vessel_id)
            ->select('landing_bases.id as landing_base_id')->first();

            if($vessel->landing_base_id) $oriBase = LandingBase::find($vessel->landing_base_id);
            if($oriBase!=null && $oriBase->district_id) $oriDistrict = CodeMaster::find($oriBase->district_id);
            if($oriDistrict!=null && $oriDistrict->parent_id) $oriState = CodeMaster::find($oriDistrict->parent_id);
        }
        $transferDistricts = collect();
        if($baseTransferApp->transfer_state_id != null){
            $transferDistricts = CodeMaster::where('parent_id', $baseTransferApp->transfer_state_id)->orderBy('name')->get();
        }
        $transferBases = collect();
        if($baseTransferApp->transfer_district_id != null){
            $transferBases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->where('district_id', $baseTransferApp->transfer_district_id)->orderBy('name')->get();
        }
        return view('app.base_transfer.pk01.application.edit', [
            'id' => $id,
            'vesselId' => $app->vessel_id,
            'app' => $baseTransferApp,

            'ownerDistricts' => $ownerDistricts,

            'vessels' => $vessels,
            'states' => $states,
            'districts' => $districts,
            'bases' => $bases,

            'transferDistricts' => $transferDistricts,
            'transferBases' => $transferBases,
            
            'oriStateId' => optional($oriState)->id,
            'oriDistrictId' => optional($oriDistrict)->id,
            'oriBaseId' => optional($oriBase)->id,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function editB(Request $request, string $id)
    {
        $app = Application::find($id);
        $baseTransferApp = BaseTransferApp::where('application_id',$id)->first();

        $supportLetter1 = BaseTransferDoc::where('application_id',$app->id)->where('description',BaseTransferDoc::DOC_ORIGIN_BASE_SUP_LETTER)->latest()->first();
        $supportLetter2 = BaseTransferDoc::where('application_id',$app->id)->where('description',BaseTransferDoc::DOC_NEW_BASE_SUP_LETTER)->latest()->first();
        $docExtra = BaseTransferDoc::where('application_id',$app->id)->whereNotIn('description',BaseTransferDoc::DOC_ALL)->latest()->get();
        
        return view('app.base_transfer.pk01.application.editB', [
            'id' => $id,
            'app' => $baseTransferApp,

            'supportLetter1' => $supportLetter1,
            'supportLetter2' => $supportLetter2,
            'docExtra' => $docExtra,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function editC(string $id)
    {
        $helper = new Helper();
        $app = Application::find($id);
        $statusIncompleteId = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_TDKLNGKP->value);

        return view('app.base_transfer.pk01.application.editC', [
            'id' => $id,
            'app' => $app,
            'statusIncompleteId' => $statusIncompleteId,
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
            $charsToTrim = " \n\r\t\v\0,";

            $app = Application::find($id);
            $app->vessel_id = $request->selVessel;
            $app->updated_by = Auth::id();
            $app->save();

            $baseTransferApp = BaseTransferApp::where('application_id',$id)->first();
            $baseTransferApp->address1 = strtoupper(trim($request->address1, $charsToTrim));
            $baseTransferApp->address2 = strtoupper(trim($request->address2, $charsToTrim));
            $baseTransferApp->address3 = strtoupper(trim($request->address3, $charsToTrim));
            $baseTransferApp->postcode = $request->postcode;
            if($request->city == null || empty(trim($request->city, $charsToTrim)))
                $baseTransferApp->city = strtoupper($helper->getCodeMasterNameById($request->selOwnerDistrict));
            else
                $baseTransferApp->city = strtoupper(trim($request->city, $charsToTrim));
            $baseTransferApp->owner_state_id = $request->selOwnerState;
            $baseTransferApp->owner_district_id = $request->selOwnerDistrict;
            
            $baseTransferApp->ori_state_id = $request->oriState;
            $baseTransferApp->ori_district_id = $request->oriDistrict;
            $baseTransferApp->ori_base_id = $request->oriBase;
            
            $baseTransferApp->transfer_state_id = $request->selState;
            $baseTransferApp->transfer_district_id = $request->selDistrict;
            $baseTransferApp->transfer_base_id = $request->selBase;

            $baseTransferApp->reason = strtoupper(trim($request->reason));

            $baseTransferApp->updated_by = Auth::id();
            $baseTransferApp->save();

            $audit_details = json_encode([
                'id' => $id,
                'vessel_id' => $request->selVessel,
                'address1' => $request->address1,
                'address2' => $request->address2,
                'address3' => $request->address3,
                'postcode' => $request->postcode,
                'city' => $request->city,
                'owner_state_id' => $request->selOwnerState,
                'owner_district_id' => $request->selOwnerDistrict,

                'ori_state_id' => $request->oriState,
                'ori_district_id' => $request->oriDistrict,
                'ori_base_id' => $request->oriBase,
                'transfer_state_id' => $request->selState,
                'transfer_district_id' => $request->selDistrict,
                'transfer_base_id' => $request->selBase,
                'reason' => $request->reason,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01Application', 'update', $audit_details);

            DB::commit();

            return redirect()->route('basetransfer.application.editB',$id)->with('alert', 'Permohonan berjaya disimpan !!');
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'id' => $id,
                'vessel_id' => $request->selVessel,
                'address1' => $request->address1,
                'address2' => $request->address2,
                'address3' => $request->address3,
                'postcode' => $request->postcode,
                'city' => $request->city,
                'owner_state_id' => $request->selOwnerState,
                'owner_district_id' => $request->selOwnerDistrict,

                'ori_state_id' => $request->oriState,
                'ori_district_id' => $request->oriDistrict,
                'ori_base_id' => $request->oriBase,
                'transfer_state_id' => $request->selState,
                'transfer_district_id' => $request->selDistrict,
                'transfer_base_id' => $request->selBase,
                'reason' => $request->reason,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01Application', 'update', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan Gagal !!');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateB(Request $request, string $id)
    {
        DB::beginTransaction();

        try{
            $helper = new Helper();

            $app = Application::find($id);
            $app->updated_by = Auth::id();
            $app->save();
            // $baseTransferApp = BaseTransferApp::where('application_id',$id)->first();
            // $baseTransferApp->updated_by = Auth::id();
            // $baseTransferApp->save();

            if ($request->file('supportLetter1')) {

                $file = $request->file('supportLetter1');
                $file_replace = str_replace(' ', '', $file->getClientOriginalName());
                $filename = $file_replace;
                $path = $request->file('supportLetter1')->store('public/basetransfer');

                $doc = new BaseTransferDoc();
                $doc->application_id = $app->id;
                $doc->file_name = $filename;
                $doc->file_path = $path;
                $doc->description = BaseTransferDoc::DOC_ORIGIN_BASE_SUP_LETTER;
				$doc->created_by = $request->user()->id;
                $doc->updated_by = $request->user()->id;
                $doc->save();
            }

            if ($request->file('supportLetter2')) {

                $file = $request->file('supportLetter2');
                $file_replace = str_replace(' ', '', $file->getClientOriginalName());
                $filename = $file_replace;
                $path = $request->file('supportLetter2')->store('public/basetransfer');

                $doc = new BaseTransferDoc();
                $doc->application_id = $app->id;
                $doc->file_name = $filename;
                $doc->file_path = $path;
                $doc->description = BaseTransferDoc::DOC_NEW_BASE_SUP_LETTER;
				$doc->created_by = $request->user()->id;
                $doc->updated_by = $request->user()->id;
                $doc->save();
            }
            
            if ($request->file('extraDoc')) {
                if($request->description == null){
                    return redirect()->back()->with('alert', 'Dokumen Tambahan Perlu Keterangan !!');
                }

                $file = $request->file('extraDoc');
                $file_replace = str_replace(' ', '', $file->getClientOriginalName());
                $filename = $file_replace;
                $path = $request->file('extraDoc')->store('public/basetransfer');

                $doc = new BaseTransferDoc();
                $doc->application_id = $app->id;
                $doc->file_name = $filename;
                $doc->file_path = $path;
                $doc->description = strtoupper($request->description);
				$doc->created_by = $request->user()->id;
                $doc->updated_by = $request->user()->id;
                $doc->save();
            }

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01Application', 'updateB', $audit_details);

            DB::commit();

            if($request->action=='save'){
                return redirect()->back()->with('alert', 'Dokumen berjaya disimpan !!');
            }elseif($request->action=='submit'){
                return redirect()->route('basetransfer.application.editC',$id)->with('alert', 'Permohonan berjaya disimpan !!');
            }
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01Application', 'updateB', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan Gagal Disimpan !!');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateC(Request $request, string $id)
    {
        DB::beginTransaction();

        try{
            $helper = new Helper();
            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_SEMAKANDAERAH->value);

            $app = Application::find($id);
            $app->application_status_id = $statusId;

            $baseTransferApp = BaseTransferApp::where('application_id',$id)->first();
            $oriBase = LandingBase::find($baseTransferApp->ori_base_id);
            $baseTransferApp->ori_entity_id  = $oriBase->entity_id;
            $transferBase = LandingBase::find($baseTransferApp->transfer_base_id);
            $baseTransferApp->transfer_entity_id  = $transferBase->entity_id;
            $baseTransferApp->updated_by = Auth::id();
            $baseTransferApp->save();

            if($app->reference_no == null){
                $refNum = new ReferenceNumber();
                $app->reference_no = $refNum->generateReferenceNumber(Auth::id());
            }
            if($app->submitted_at == null){
                $app->submitted_at = Carbon::now();
            }
            $app->entity_id = $baseTransferApp->ori_entity_id;
            $app->submitted_by = Auth::id();
            $app->updated_by = Auth::id();
            $app->save();

            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status',BaseTransferStatus::STA_DIHANTAR->value);
            $transferLog = new BaseTransferLog();
            $transferLog->application_id = $app->id;
            $transferLog->application_status_id = $statusId;
            if($request->filled('remark')){
                $transferLog->remark = $request->remark;
            }
            $transferLog->created_by = Auth::id();
            $transferLog->updated_by = Auth::id();
            $transferLog->save();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01Application', 'updateC', $audit_details);

            DB::commit();

            return redirect()->route('basetransfer.application.index')->with('alert', 'Permohonan berjaya dihantar !!');
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk01Application', 'updateC', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan Gagal Dihantar !!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
