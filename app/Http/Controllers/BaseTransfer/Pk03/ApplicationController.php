<?php

namespace App\Http\Controllers\BaseTransfer\Pk03;

use App\Http\Controllers\Controller;
use App\Models\BaseTransfer\BaseTransferApp;
use App\Models\BaseTransfer\BaseTransferDoc;
use App\Models\BaseTransfer\BaseTransferLog;
use App\Models\BaseTransfer\BaseTransferType;
use App\Models\CodeMaster;
use App\Models\Helper;
use App\Models\LandingBase;
use App\Models\ProfileUser;
use App\Models\ReferenceNumber;
use App\Models\Systems\AuditLog;
use App\Models\User;
use App\Models\Vessel;
use App\Models\VesselLandingBase;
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
        $transferType = BaseTransferType::where('code',BaseTransferType::CODEPK03)->first();
        $applications = BaseTransferApp::leftJoin('vessels','vessels.id','base_transfer_apps.vessel_id')
        ->leftJoin('base_transfer_types','base_transfer_types.id','base_transfer_apps.base_transfer_type_id')
        ->leftJoin('code_masters','code_masters.id','base_transfer_apps.base_transfer_status_id')
        ->where('base_transfer_type_id',$transferType->id)
        ->where('base_transfer_apps.user_id',Auth::id())
        ->select(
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

        //extra data
        $statusDisimpanId = $helper->getCodeMasterIdByTypeName('base_transfer_status','DISIMPAN');
        $statusTidakLengkapId = $helper->getCodeMasterIdByTypeName('base_transfer_status','TIDAK LENGKAP');

        return view('app.base_transfer.pk03.application.index', [
            'applications' => $applications->orderBy('base_transfer_apps.created_at','desc')->paginate(10),
            'applicationType' => $applicationType,
            'moduleName' => $moduleName,
            'statusDisimpanId' => $statusDisimpanId,
            'statusTidakLengkapId' => $statusTidakLengkapId,
        ]);
    }

    public function create()
    {
        $user = User::find(Auth::id());
        $profileUser = ProfileUser::where('user_id',$user->id)->first();

        $transferType = BaseTransferType::where('code',BaseTransferType::CODEPK03)->first();

        $vessels = Vessel::leftJoin('vessel_landing_bases','vessel_landing_bases.vessel_id','vessels.id')
            ->leftJoin('landing_bases','landing_bases.id','vessel_landing_bases.landing_base_id')
            ->leftJoin('code_masters as district','district.id','landing_bases.district_id')
            ->leftJoin('code_masters as state','state.id','district.parent_id')
            ->where('user_id', Auth::id())
            ->where('vessel_landing_bases.base_type', VesselLandingBase::BASETYPE_MAIN)
            ->select(
                'vessels.id',
                'vessels.registration_no',
                'landing_bases.id as landing_base_id',
                'landing_bases.district_id',
                'landing_bases.state_id'
            )
            ->get();

        $applicationType = $transferType;

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();
        
        $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
        $ownerDistricts = collect();
        if($profileUser){
            $ownerDistricts = CodeMaster::where('type', 'district')->where('parent_id',$profileUser->state)->orderBy('code')->get();
        }
        $districts = CodeMaster::where('type', 'district')->orderBy('parent_id')->orderBy('code')->get();
        $bases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->orderBy('name')->get();
        return view('app.base_transfer.pk03.application.create', [
            'profileUser' => $profileUser,

            'applicationType' => $applicationType,
            'moduleName' => $moduleName,
            
            'vessels' => $vessels,
            'states' => $states,
            'ownerDistricts' => $ownerDistricts,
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
            $transferTypeId = BaseTransferType::where('code',BaseTransferType::CODEPK03)->first()->id;
            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status','DISIMPAN');

            $transferApplication = new BaseTransferApp();
            $transferApplication->base_transfer_type_id  = $transferTypeId;
            $transferApplication->user_id = Auth::id();
            // $transferApplication->reference_number  = '';
            $transferApplication->vessel_id = $request->selVessel;
            $transferApplication->base_transfer_status_id  = $statusId;
            
            $transferApplication->address1 = strtoupper(trim($request->address1, $charsToTrim));
            $transferApplication->address2 = strtoupper(trim($request->address2, $charsToTrim));
            $transferApplication->address3 = strtoupper(trim($request->address3, $charsToTrim));
            $transferApplication->postcode = $request->postcode;
            if($request->city == null || empty(trim($request->city, $charsToTrim)))
                $transferApplication->city = strtoupper($helper->getCodeMasterNameById($request->selOwnerDistrict));
            else
                $transferApplication->city = strtoupper(trim($request->city, $charsToTrim));
            $transferApplication->owner_state_id = $request->selOwnerState;
            $transferApplication->owner_district_id = $request->selOwnerDistrict;
            
            $transferApplication->ori_state_id = $request->oriState;
            $transferApplication->ori_district_id = $request->oriDistrict;
            $transferApplication->ori_base_id = $request->oriBase;
            // $transferApplication->ori_entity_id   = $request->ori_entity_id  ;
            
            // $transferApplication->transfer_state_id = $request->selState;
            // $transferApplication->transfer_district_id = $request->selDistrict;
            $transferApplication->transfer_base_id = $request->selBase;
            // $transferApplication->transfer_entity_id   = $request->transfer_entity_id  ;

            $transferApplication->reason = $request->reason;

            $transferApplication->created_by = Auth::id();
            $transferApplication->updated_by = Auth::id();
            // $transferApplication->ref_num = now()->format('Ymd') . '-' . mt_rand(100000, 999999); //'REF-' . 
            $transferApplication->save();

            $audit_details = json_encode([
                'base_transfer_type_id' => $transferTypeId,
                'user_id' => Auth::id(),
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
            $auditLog->log('pk01', 'store', $audit_details);

            DB::commit();

            if($request->action == 'save')
                return redirect()->route('basetransferadditional.application.edit',$transferApplication->id)->with('alert', 'Permohonan Berjaya Disimpan !!');
            elseif($request->action == 'next')
                return redirect()->route('basetransferadditional.application.editB',$transferApplication->id)->with('alert', 'Permohonan Berjaya Disimpan !!');
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'base_transfer_type_id' => $transferTypeId,
                'user_id' => Auth::id(),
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
            $auditLog->log('pk03application', 'store', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Permohonan Gagal Disimpan !!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $app = BaseTransferApp::find($id);
        $vessels = Vessel::leftJoin('vessel_landing_bases','vessel_landing_bases.vessel_id','vessels.id')
            ->leftJoin('landing_bases','landing_bases.id','vessel_landing_bases.landing_base_id')
            ->leftJoin('code_masters as district','district.id','landing_bases.district_id')
            ->leftJoin('code_masters as state','state.id','district.parent_id')
            ->where('user_id', Auth::id())
            ->where('vessel_landing_bases.base_type', VesselLandingBase::BASETYPE_MAIN)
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
        if($app->owner_state_id != null){
            $ownerDistricts = CodeMaster::where('parent_id', $app->owner_state_id)->orderBy('name')->get();
        }

        $oriState = null;
        $oriDistrict = null;
        $oriBase = null;
        if($app->vessel_id){
            // $vessel = Vessel::leftJoin('vessel_landing_bases','vessel_landing_bases.vessel_id','vessels.id')
            // ->leftJoin('landing_bases','landing_bases.id','vessel_landing_bases.landing_base_id')
            // ->where('vessels.id', $app->vessel_id)
            // ->where('vessel_landing_bases.base_type', VesselLandingBase::BASETYPE_MAIN)
            // ->select('landing_bases.id as landing_base_id')->first();

            // if($vessel->landing_base_id) $oriBase = LandingBase::find($vessel->landing_base_id);
            if($app->ori_base_id) $oriBase = LandingBase::find($app->ori_base_id);
            if($oriBase!=null && $oriBase->district_id) $oriDistrict = CodeMaster::find($oriBase->district_id);
            if($oriDistrict!=null && $oriDistrict->parent_id) $oriState = CodeMaster::find($oriDistrict->parent_id);
        }
        $transferDistricts = collect();
        if($app->transfer_state_id != null){
            $transferDistricts = CodeMaster::where('parent_id', $app->transfer_state_id)->orderBy('name')->get();
        }
        $transferBases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->orderBy('name')->get();
        // if($app->transfer_district_id != null){
        //     $transferBases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->where('district_id', $app->transfer_district_id)->orderBy('name')->get();
        // }

        $docs = BaseTransferDoc::where('base_transfer_app_id',$id)->get();

        $applicationType = BaseTransferType::where('code',BaseTransferType::CODEPK03)->first();
        $owner = User::select('id','name','username as ic_no','email')->find($app->user_id);
        $vessel = Vessel::find($app->vessel_id);
        
        $transferType = BaseTransferType::where('code',BaseTransferType::CODEPK03)->first();
        $applicationType = $transferType;

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();

        return view('app.base_transfer.pk03.application.show', [
            'id' => $id,
            'app' => $app,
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

            'applicationType' => $applicationType,
            'moduleName' => $moduleName,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transferType = BaseTransferType::where('code',BaseTransferType::CODEPK03)->first();

        $app = BaseTransferApp::find($id);
        $vessels = Vessel::leftJoin('vessel_landing_bases','vessel_landing_bases.vessel_id','vessels.id')
            ->leftJoin('landing_bases','landing_bases.id','vessel_landing_bases.landing_base_id')
            ->leftJoin('code_masters as district','district.id','landing_bases.district_id')
            ->leftJoin('code_masters as state','state.id','district.parent_id')
            ->where('user_id', Auth::id())
            ->where('vessel_landing_bases.base_type', VesselLandingBase::BASETYPE_MAIN)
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
        if($app->owner_state_id != null){
            $ownerDistricts = CodeMaster::where('parent_id', $app->owner_state_id)->orderBy('name')->get();
        }

        $oriState = null;
        $oriDistrict = null;
        $oriBase = null;
        if($app->vessel_id){
            $vessel = Vessel::leftJoin('vessel_landing_bases','vessel_landing_bases.vessel_id','vessels.id')
            ->leftJoin('landing_bases','landing_bases.id','vessel_landing_bases.landing_base_id')
            ->where('vessels.id', $app->vessel_id)
            ->where('vessel_landing_bases.base_type', VesselLandingBase::BASETYPE_MAIN)
            ->select('landing_bases.id as landing_base_id')->first();

            if($vessel->landing_base_id) $oriBase = LandingBase::find($vessel->landing_base_id);
            if($oriBase!=null && $oriBase->district_id) $oriDistrict = CodeMaster::find($oriBase->district_id);
            if($oriDistrict!=null && $oriDistrict->parent_id) $oriState = CodeMaster::find($oriDistrict->parent_id);
        }
        $transferDistricts = collect();
        if($app->transfer_state_id != null){
            $transferDistricts = CodeMaster::where('parent_id', $app->transfer_state_id)->orderBy('name')->get();
        }
        $transferBases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->orderBy('name')->get();
        // if($app->transfer_district_id != null){
        //     $transferBases = LandingBase::where('fishery_type',LandingBase::FISHERYTYPE_MARINE)->where('district_id', $app->transfer_district_id)->orderBy('name')->get();
        // }

        $applicationType = $transferType;

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();

        return view('app.base_transfer.pk03.application.edit', [
            'id' => $id,
            'app' => $app,

            'applicationType' => $applicationType,
            'moduleName' => $moduleName,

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
        $app = BaseTransferApp::find($id);

        $supportLetter1 = BaseTransferDoc::where('base_transfer_app_id',$app->id)->where('description',BaseTransferDoc::DOC_ADD_BASE_JUSTIFICATION_LETTER)->latest()->first();
        $supportLetter2 = BaseTransferDoc::where('base_transfer_app_id',$app->id)->where('description',BaseTransferDoc::DOC_ADD_BASE_PERMISSION_LETTER)->latest()->first();
        $docExtra = BaseTransferDoc::where('base_transfer_app_id',$app->id)->whereNotIn('description',BaseTransferDoc::DOC_ALL)->latest()->get();

        $transferType = BaseTransferType::where('code',BaseTransferType::CODEPK03)->first();
        $applicationType = $transferType;

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();

        return view('app.base_transfer.pk03.application.editB', [
            'id' => $id,
            'app' => $app,

            'applicationType' => $applicationType,
            'moduleName' => $moduleName,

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
        $app = BaseTransferApp::find($id);
        $statusIncompleteId = $helper->getCodeMasterIdByTypeName('base_transfer_status','TIDAK LENGKAP');
        
        $transferType = BaseTransferType::where('code',BaseTransferType::CODEPK03)->first();
        $applicationType = $transferType;

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();

        return view('app.base_transfer.pk03.application.editC', [
            'id' => $id,
            'app' => $app,

            'applicationType' => $applicationType,
            'moduleName' => $moduleName,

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

            $transferApplication = BaseTransferApp::find($id);
            $transferApplication->vessel_id = $request->selVessel;
            
            $transferApplication->address1 = strtoupper(trim($request->address1, $charsToTrim));
            $transferApplication->address2 = strtoupper(trim($request->address2, $charsToTrim));
            $transferApplication->address3 = strtoupper(trim($request->address3, $charsToTrim));
            $transferApplication->postcode = $request->postcode;
            if($request->city == null || empty(trim($request->city, $charsToTrim)))
                $transferApplication->city = strtoupper($helper->getCodeMasterNameById($request->selOwnerDistrict));
            else
                $transferApplication->city = strtoupper(trim($request->city, $charsToTrim));
            $transferApplication->owner_state_id = $request->selOwnerState;
            $transferApplication->owner_district_id = $request->selOwnerDistrict;
            
            $transferApplication->ori_state_id = $request->oriState;
            $transferApplication->ori_district_id = $request->oriDistrict;
            $transferApplication->ori_base_id = $request->oriBase;
            
            // $transferApplication->transfer_state_id = $request->selState;
            // $transferApplication->transfer_district_id = $request->selDistrict;
            $transferApplication->transfer_base_id = $request->selBase;

            $transferApplication->reason = $request->reason;

            $transferApplication->updated_by = Auth::id();
            $transferApplication->save();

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
                // 'transfer_state_id' => $request->selState,
                // 'transfer_district_id' => $request->selDistrict,
                'transfer_base_id' => $request->selBase,
                'reason' => $request->reason,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk03application', 'update', $audit_details);

            DB::commit();

            if($request->action == 'save')
                return redirect()->back()->with('alert', 'Permohonan berjaya disimpan !!');
            elseif($request->action == 'next')
                return redirect()->route('basetransferadditional.application.editB',$transferApplication->id)->with('alert', 'Permohonan berjaya disimpan !!');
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
                // 'transfer_state_id' => $request->selState,
                // 'transfer_district_id' => $request->selDistrict,
                'transfer_base_id' => $request->selBase,
                'reason' => $request->reason,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk03application', 'update', $audit_details, $e->getMessage());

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

            $transferApplication = BaseTransferApp::find($id);
            $transferApplication->updated_by = Auth::id();
            $transferApplication->save();

            if ($request->file('supportLetter1')) {

                $file = $request->file('supportLetter1');
                $file_replace = str_replace(' ', '', $file->getClientOriginalName());
                $filename = $file_replace;
                $path = $request->file('supportLetter1')->store('public/basetransfer');

                $doc = new BaseTransferDoc();
                $doc->base_transfer_app_id = $transferApplication->id;
                $doc->file_name = $filename;
                $doc->file_path = $path;
                $doc->description = BaseTransferDoc::DOC_ADD_BASE_JUSTIFICATION_LETTER;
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
                $doc->base_transfer_app_id = $transferApplication->id;
                $doc->file_name = $filename;
                $doc->file_path = $path;
                $doc->description = BaseTransferDoc::DOC_ADD_BASE_PERMISSION_LETTER;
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
                $doc->base_transfer_app_id = $transferApplication->id;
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
            $auditLog->log('pk03application', 'updateB', $audit_details);

            DB::commit();

            if($request->action=='save'){
                return redirect()->back()->with('alert', 'Dokumen berjaya disimpan !!');
            }elseif($request->action=='submit'){
                return redirect()->route('basetransferadditional.application.editC',$transferApplication->id)->with('alert', 'Permohonan berjaya disimpan !!');
            }
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk03application', 'updateB', $audit_details, $e->getMessage());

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
            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status','SEMAKAN HQ');

            $transferApplication = BaseTransferApp::find($id);
            $transferApplication->base_transfer_status_id = $statusId;

            $oriBase = LandingBase::find($transferApplication->ori_base_id);
            $transferApplication->ori_entity_id  = $oriBase->entity_id;
            
            $transferBase = LandingBase::find($transferApplication->transfer_base_id);
            // $transferApplication->transfer_entity_id  = $transferBase->entity_id;

            if($transferApplication->reference_number == null){
                $refNum = new ReferenceNumber();
                $transferApplication->reference_number = $refNum->generateReferenceNumber(Auth::id());
            }
            if($transferApplication->submitted_at == null){
                $transferApplication->submitted_at = Carbon::now();
            }
            $transferApplication->submitted_by = Auth::id();
            $transferApplication->updated_by = Auth::id();
            $transferApplication->save();

            $statusId = $helper->getCodeMasterIdByTypeName('base_transfer_status','DIHANTAR');
            $transferLog = new BaseTransferLog();
            $transferLog->base_transfer_app_id = $transferApplication->id;
            $transferLog->base_transfer_status_id = $statusId;
            $transferLog->created_by = Auth::id();
            $transferLog->updated_by = Auth::id();
            $transferLog->save();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk03application', 'updateC', $audit_details);

            DB::commit();

            return redirect()->route('basetransferadditional.application.index')->with('alert', 'Permohonan berjaya dihantar !!');
        }
        catch(Exception $e){
            DB::rollback();

            $audit_details = json_encode([
                'id' => $id,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('pk03application', 'updateC', $audit_details, $e->getMessage());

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
