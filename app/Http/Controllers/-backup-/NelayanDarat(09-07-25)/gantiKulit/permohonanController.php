<?php
namespace App\Http\Controllers\NelayanDarat\gantiKulit;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_base_jetties;
use App\Models\darat_equipment_list;
use App\Models\darat_user_equipment;
use App\Models\darat_user_fisherman_info;
use App\Models\darat_vessel;
use App\Models\darat_vessel_disposals;
use App\Models\Helper;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\NelayanDarat\Jetty;
use App\Models\NelayanDarat\River;
use App\Models\ProfileUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class permohonanController extends Controller
{
    protected $applicationTypeCode = ['6', '6-1', '6-2'];

    protected $appealRemark = ['611-2', '604-2'];

    protected $appealBack = ['609'];

    protected $negativeRemark = ['601-1'];

    public function index(Request $request)
    {

        $userId = auth()->id();

        $applicationTypeIds = CodeMaster::where('type', 'application_type')
            ->whereIn('code', $this->applicationTypeCode)
            ->pluck('id');

        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
            ->whereIn('application_type_id', $applicationTypeIds)
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        $negativeFeedback = ['601-1', '604-1'];

        $draftFeedback = ['0'];

        $appealFeedback = $this->appealRemark;

        $user = Auth::user();

        $roleName = $user->roles()->pluck('name')->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $roleName = $user->roles()->pluck('name')->first();

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);

        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $temp = darat_application_temp::where('user_id', $user->id)
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $disposeTemp = $formTemp['tab7_disposal_info'] ?? [];

        $disposeType = $disposeTemp['application_type'] ?? [];

        return view('app.NelayanDarat.gantiKulit.pemohon.index', compact('applications', 'draftFeedback', 'negativeFeedback', 'appealFeedback', 'applicationType', 'moduleName', 'roleName', 'disposeType'));
    }

    public function create()
    {
        $user = Auth::user();

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');
        $engineBrand         = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states          = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts       = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes       = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties         = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers          = River::where('is_active', true)->pluck('name', 'id');
        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');
        $equipmentList   = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail      = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();
        $baseDetail      = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain       = $equipmentDetail->where('type', 'UTAMA');
        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id')
            ->first();

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);
        $hull             = $vesselHullEngine->hull ?? null;
        $engine           = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        $disposeTemp = $formTemp['tab7_disposal_info'] ?? [];

        $helper = new Helper();

        $approvedId = $helper->getCodeMasterIdByTypeName('landing_status', 'DISAHKAN DAERAH');

        $landings = LandingDeclarationMonthly::where('user_id', $user->id)
            ->where('landing_status_id', $approvedId)
            ->orderByDesc('year')->orderByDesc('month')->get();

        $kaedahSungai = CodeMaster::where('type', 'kaedah_sungai')
            ->pluck('name');

        return view('app.NelayanDarat.gantiKulit.pemohon.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',
            'districts',
            'jetties',
            'rivers',
            'aidAgencies',
            'hullTypes',
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',
            'engineBrandList',
            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',
            'disposeTemp',
            'landings',
            'kaedahSungai'
        ));
    }

    public function create2()
    {
        $user = Auth::user();

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');
        $engineBrand         = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states          = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts       = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes       = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties         = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers          = River::where('is_active', true)->pluck('name', 'id');
        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');
        $equipmentList   = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail      = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();
        $baseDetail      = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain       = $equipmentDetail->where('type', 'UTAMA');
        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id')
            ->first();

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);
        $hull             = $vesselHullEngine->hull ?? null;
        $engine           = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        $disposeTemp = $formTemp['tab7_disposal_info'] ?? [];

        $hullEngineTemp = $formTemp['tab5_vessel_info'] ?? [];

        return view('app.NelayanDarat.gantiKulit.pemohon.create2', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',
            'districts',
            'jetties',
            'rivers',

            'aidAgencies',
            'hullTypes',

            // LATEST
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',
            // 'equipmentData',
            // 'mainEquipment',
            // 'additionalEquipments',
            'engineBrandList',
            // 'vesselTemp',
            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',

            'disposeTemp',
            'hullEngineTemp'
        ));
    }

    public function negativeFeedback($id)
    {

        $application = darat_application::findOrFail($id);

        $user = $application->user;

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');
        $engineBrand         = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states          = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts       = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes       = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties         = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers          = River::where('is_active', true)->pluck('name', 'id');
        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');
        $equipmentList   = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail      = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();
        $baseDetail      = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain       = $equipmentDetail->where('type', 'UTAMA');
        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id')
            ->first();

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);
        $hull             = $vesselHullEngine->hull ?? null;
        $engine           = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        $disposeTemp = $formTemp['tab7_disposal_info'] ?? [];

        $hullEngineTemp = $formTemp['tab5_vessel_info'] ?? [];

        // dd(  $hullEngineTemp  );

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', $this->negativeRemark);
            })
            ->latest()
            ->first();

        return view('app.NelayanDarat.gantiKulit.pemohon.negative', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',
            'districts',
            'jetties',
            'rivers',
            'aidAgencies',
            'hullTypes',
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',

            'engineBrandList',

            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',

            'disposeTemp',
            'application',
            'applicationLogs',
            'hullEngineTemp'
        ));
    }

    public function negativeFeedbackDocument($id)
    {

        $application = darat_application::findOrFail($id);

        $user = $application->user;

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');
        $engineBrand         = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states          = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts       = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes       = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties         = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers          = River::where('is_active', true)->pluck('name', 'id');
        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');
        $equipmentList   = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail      = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();
        $baseDetail      = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain       = $equipmentDetail->where('type', 'UTAMA');
        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id')
            ->first();

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);
        $hull             = $vesselHullEngine->hull ?? null;
        $engine           = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        $disposeTemp = $formTemp['tab7_disposal_info'] ?? [];

        $hullEngineTemp = $formTemp['tab5_vessel_info'] ?? [];

        // dd(  $hullEngineTemp  );

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', $this->negativeRemark);
            })
            ->latest()
            ->first();

        return view('app.NelayanDarat.gantiKulit.pemohon.negativeFeedbackDocument', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',
            'districts',
            'jetties',
            'rivers',
            'aidAgencies',
            'hullTypes',
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',

            'engineBrandList',

            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',

            'disposeTemp',
            'application',
            'applicationLogs',
            'hullEngineTemp'
        ));
    }

    public function negativeFeedback2($id)
    {

        $application = darat_application::findOrFail($id);

        $user = $application->user;

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');
        $engineBrand         = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states          = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts       = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes       = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties         = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers          = River::where('is_active', true)->pluck('name', 'id');
        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');
        $equipmentList   = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail      = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();
        $baseDetail      = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain       = $equipmentDetail->where('type', 'UTAMA');
        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id')
            ->first();

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);
        $hull             = $vesselHullEngine->hull ?? null;
        $engine           = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        $disposeTemp = $formTemp['tab7_disposal_info'] ?? [];

        $hullEngineTemp = $formTemp['tab5_vessel_info'] ?? [];

        // dd(  $hullEngineTemp  );

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', $this->negativeRemark);
            })
            ->latest()
            ->first();

        return view('app.NelayanDarat.gantiKulit.pemohon.negative2', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',
            'districts',
            'jetties',
            'rivers',
            'aidAgencies',
            'hullTypes',
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',

            'engineBrandList',

            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',

            'disposeTemp',
            'application',
            'applicationLogs',
            'hullEngineTemp'
        ));
    }

    public function negativeFeedbackDocument2($id)
    {

        $application = darat_application::findOrFail($id);

        $user = $application->user;

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');
        $engineBrand         = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states          = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts       = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes       = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties         = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers          = River::where('is_active', true)->pluck('name', 'id');
        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');
        $equipmentList   = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail      = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();
        $baseDetail      = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain       = $equipmentDetail->where('type', 'UTAMA');
        $equipmentDetailAdditional = $equipmentDetail->where('type', 'TAMBAHAN');

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id')
            ->first();

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('application_id');

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);
        $hull             = $vesselHullEngine->hull ?? null;
        $engine           = $vesselHullEngine->engine ?? null;

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formTemp = json_decode($temp->form_data ?? '{}', true);

        $documentsTemp = $formTemp['tab6_document'] ?? [];

        $disposeTemp = $formTemp['tab7_disposal_info'] ?? [];

        $hullEngineTemp = $formTemp['tab5_vessel_info'] ?? [];

        // dd(  $hullEngineTemp  );

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', $this->negativeRemark);
            })
            ->latest()
            ->first();

        return view('app.NelayanDarat.gantiKulit.pemohon.negativeFeedbackDocument2', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',
            'equipmentList',
            'states',
            'districts',
            'jetties',
            'rivers',
            'aidAgencies',
            'hullTypes',
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',

            'engineBrandList',

            'documentsTemp',
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',

            'disposeTemp',
            'application',
            'applicationLogs',
            'hullEngineTemp'
        ));
    }

    public function appealFeedback($id)
    {
        $application = darat_application::with('fetchApplicationLog', 'applicationStatus')->findOrFail($id);
        $user        = $application->user->load('fishermanInfo.aidAgencies');

        $roleName        = Auth::user()->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $jetty = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $vessel = darat_vessel::where('user_id', $user->id)->where('is_active', true)->latest()->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', $this->appealRemark);
            })
            ->first();

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        return view('app.NelayanDarat.gantiKulit.pemohon.appeal', compact(
            'application',
            'user',
            'roleName',
            'segment1',
            'segment2',
            'currentUrlPath',
            'moduleName',
            'jetty',
            'vessel',
            'applicationLogs',
            'userDetail',
            'applicationType'
        ));
    }

    // public function storeAppeal(Request $request)
    // {
    //     DB::beginTransaction();

    //     try {

    //         $applicationID = $request->query('applicationID');

    //         $application = darat_application::findOrFail($applicationID);

    //         $userId = $application->user_id;
    //         $now = now()->toDateTimeString();

    //         // Validate user input from Blade
    //         $request->validate([
    //             'appeal_text' => 'required|string|max:1000',
    //             'appeal_attachment' => 'nullable|file|max:5120',
    //         ], [
    //             'appeal_text.required' => 'Sila nyatakan alasan rayuan.',
    //             '*.file' => 'Fail tidak sah atau melebihi had saiz.',
    //         ]);

    //         $status = 'pending';

    //         // Get or create temp
    //         $temp = darat_application_temp::firstOrCreate(
    //             ['user_id' => $userId, 'status' => $status],
    //             ['form_data' => json_encode([]), 'created_by' => $userId, 'updated_by' => $userId]
    //         );

    //         $data = json_decode($temp->form_data, true) ?? [];
    //         $documentsData = $data['tab6_document'] ?? [];

    //         if ($request->hasFile('appeal_attachment')) {
    //             $file = $request->file('appeal_attachment');
    //             $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    //             $extension = $file->getClientOriginalExtension();
    //             $finalName = "{$originalName}_" . now()->format('Ymd_His') . ".{$extension}";
    //             $path = $file->storeAs('documents', $finalName, 'public');

    //             $documentsData[] = [
    //                 'application_type' => $this->applicationTypeCode ?? 'default',
    //                 'title'            => 'Dokumen Sokongan Rayuan',
    //                 'file_path'        => $path,
    //                 'original_name'    => $finalName,
    //                 'uploaded_at'      => now()->toDateTimeString(),
    //                 'type'             => 'optional',
    //             ];
    //         }

    //         $data['tab6_document'] = $documentsData;
    //         $temp->form_data = json_encode($data);
    //         $temp->updated_by = $userId;
    //         $temp->save();

    //         // Update temp to link to application
    //         darat_application_temp::where('user_id', $userId)
    //             ->where('status', 'pending')
    //             ->latest()
    //             ->update([
    //                 'application_id' =>  $applicationID,
    //                 'updated_by' => $userId,
    //             ]);

    //         $statusId = CodeMaster::where('type', 'application_status')->where('code', $this->appealBack)->value('id');

    //         $application->update([
    //             'application_status_id' => $statusId,
    //             'updated_by'            => auth()->id(),
    //         ]);

    //         darat_application_log::create([
    //             'application_id' =>  $applicationID,
    //             'application_status_id' => $statusId,
    //             'remarks' => $request->appeal_text,
    //             'created_by' => $userId,
    //         ]);

    //         DB::commit();

    //         return redirect()->route('gantiKulit.permohonan-06.index')->with('success', 'Rayuan berjaya dihantar.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
    //     }
    // }

    public function storeAppeal(Request $request)
    {
        DB::beginTransaction();

        try {
            $applicationID = $request->query('applicationID');
            $application   = darat_application::findOrFail($applicationID);
            $userId        = $application->user_id;

            // ✅ Validate user input
            $request->validate([
                'appeal_text'       => 'required|string|max:1000',
                'appeal_attachment' => 'nullable|file|max:5120',
            ], [
                'appeal_text.required' => 'Sila nyatakan alasan rayuan.',
                '*.file'               => 'Fail tidak sah atau melebihi had saiz.',
            ]);

            // ✅ Find or create temp record safely
            $temp = darat_application_temp::where('user_id', $userId)
                ->where('application_id', $applicationID)
                ->first();

            if (! $temp) {
                $temp = darat_application_temp::create([
                    'user_id'        => $userId,
                    'application_id' => $applicationID,
                    'form_data'      => json_encode([]),
                    'created_by'     => $userId,
                    'updated_by'     => $userId,
                ]);
            }

            // ✅ Load form_data as array
            $data = json_decode($temp->form_data ?? '{}', true);

            // ✅ Get existing documents or initialize
            $documentsData = isset($data['tab6_document']) && is_array($data['tab6_document']) ? $data['tab6_document'] : [];

            // ✅ If there's a file, append it to tab6_document
            if ($request->hasFile('appeal_attachment')) {
                $file         = $request->file('appeal_attachment');
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension    = $file->getClientOriginalExtension();
                $finalName    = "{$originalName}_" . now()->format('Ymd_His') . ".{$extension}";
                $path         = $file->storeAs('documents', $finalName, 'public');

                $documentsData[] = [
                    'application_type' => $this->applicationTypeCode ?? 'default',
                    'title'            => 'Dokumen Sokongan Rayuan',
                    'file_path'        => $path,
                    'original_name'    => $finalName,
                    'uploaded_at'      => now()->toDateTimeString(),
                    'type'             => 'optional',
                ];
            }

            // ✅ Reassign tab6_document
            $data['tab6_document'] = $documentsData;

            // ✅ Save back to temp
            $temp->form_data  = json_encode($data);
            $temp->updated_by = $userId;
            $temp->save();

            // ✅ Update application status
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', $this->appealBack)
                ->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
            ]);

            // ✅ Log appeal
            darat_application_log::create([
                'application_id'        => $applicationID,
                'application_status_id' => $statusId,
                'remarks'               => $request->appeal_text,
                'created_by'            => $userId,
            ]);

            DB::commit();

            return redirect()->route('gantiKulit.permohonan-06.index')->with('success', 'Rayuan berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store_tab5(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'new_hull_type'         => 'nullable|string|max:255',
                'new_hull_length'       => 'nullable|numeric|min:0',
                'new_hull_width'        => 'nullable|numeric|min:0',
                'new_hull_depth'        => 'nullable|numeric|min:0',
                'new_engine_brand'      => 'nullable|string|max:255',
                'new_engine_model'      => 'nullable|string|max:255',
                'new_engine_horsepower' => 'nullable|string|max:255',
            ]);

            $userId        = auth()->id();
            $applicationID = $request->input('applicationID');
            $status        = $applicationID ? 'pending' : 'draft';

            // Fetch or create application temp record
            $temp = $applicationID
            ? darat_application_temp::where('application_id', $applicationID)->where('user_id', $userId)->latest()->first()
            : darat_application_temp::firstOrNew([
                'user_id'        => $userId,
                'status'         => $status,
                'application_id' => null,
            ]);

            if (! $temp) {
                throw new \Exception('Rekod permohonan sementara tidak dijumpai.');
            }

            if (! $temp->exists) {
                $temp->form_data  = '{}';
                $temp->created_by = $userId;
            }

            // Decode existing form_data
            $existingData = json_decode($temp->form_data ?? '{}', true) ?? [];

            // Prepare vessel info
            $vesselInfo = $existingData['tab5_vessel_info'] ?? [];

            // Update hull info
            $vesselInfo['hull_type'] = $request->new_hull_type;
            $vesselInfo['length']    = $request->new_hull_length;
            $vesselInfo['width']     = $request->new_hull_width;
            $vesselInfo['depth']     = $request->new_hull_depth;

            // Update engine info
            $vesselInfo['engine_brand'] = $request->new_engine_brand;
            $vesselInfo['engine_model'] = $request->new_engine_model;
            $vesselInfo['horsepower']   = $request->new_engine_horsepower;
            $vesselInfo['has_engine']   = ! empty($request->new_engine_brand) || ! empty($request->new_engine_model) || ! empty($request->new_engine_horsepower) ? 'yes' : 'no';

            // Save into form_data JSON
            $existingData['tab5_vessel_info'] = $vesselInfo;

            $temp->form_data  = json_encode($existingData);
            $temp->updated_by = $userId;
            $temp->status     = $status;
            $temp->save();

            DB::commit();
            return redirect()->back()->with('success', 'Maklumat disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store_tab6(Request $request)
    {
        DB::beginTransaction();

        $applicationType = $request->query('applicationType');

        $rules = [];

        if ($applicationType === 'PELUPUSAN') {
            $rules['vesselOld'] = 'required|file|max:5120';
        } else {
            $rules['vesselOld'] = 'required|file|max:5120';
            $rules['vesselNew'] = 'required|file|max:5120';
        }

        $messages = [
            'vesselOld.required' => 'Sila muat naik gambar vesel asal.',
            'vesselOld.file'     => 'Fail vesel asal mestilah dalam format fail yang sah.',
            'vesselOld.max'      => 'Saiz fail vesel asal tidak boleh melebihi 5MB.',

            'vesselNew.required' => 'Sila muat naik gambar vesel baharu.',
            'vesselNew.file'     => 'Fail vesel baharu mestilah dalam format fail yang sah.',
            'vesselNew.max'      => 'Saiz fail vesel baharu tidak boleh melebihi 5MB.',
        ];

        $request->validate($rules, $messages);

        $request->validate($rules);

        try {
            $userId        = auth()->id();
            $applicationID = $request->query('applicationID');
            $now           = now()->toDateTimeString();

            $filesToUpload = [
                'vesselOld' => 'Gambar Vesel Asal',
                'vesselNew' => 'Gambar Vesel Baharu',
            ];

            // Update
            if (! empty($applicationID)) {
                $temp = darat_application_temp::where('application_id', $applicationID)
                    ->where('user_id', $userId)
                    ->whereIn('status', ['draft', 'pending'])
                    ->latest()
                    ->firstOrFail(); // throw 404 if not found

                $data      = json_decode($temp->form_data ?? '{}', true);
                $documents = $data['tab6_document'] ?? [];

                foreach ($filesToUpload as $field => $title) {
                    if ($request->hasFile($field)) {
                        $file     = $request->file($field);
                        $filename = time() . "_" . $file->getClientOriginalName();
                        $path     = $file->storeAs('documents', $filename, 'public');

                        $found = false;
                        foreach ($documents as &$doc) {
                            if ($doc['title'] === $title && $doc['type'] === 'required') {
                                $doc = array_merge($doc, [
                                    'file_path'        => $path,
                                    'original_name'    => $filename,
                                    'uploaded_at'      => $now,
                                    'application_type' => $this->applicationTypeCode,
                                    'type'             => 'required',
                                ]);
                                $found = true;
                                break;
                            }
                        }

                        if (! $found) {
                            $documents[] = [
                                'application_type' => $this->applicationTypeCode,
                                'title'            => $title,
                                'file_path'        => $path,
                                'original_name'    => $filename,
                                'uploaded_at'      => $now,
                                'type'             => 'required',
                            ];
                        }
                    }
                }

                $data['tab6_document'] = $documents;
                $temp->form_data       = json_encode($data);
                $temp->status          = 'pending';
                $temp->updated_by      = $userId;
                $temp->save();
            }

            // Create or update draft
            else {
                $temp = darat_application_temp::firstOrCreate(
                    ['user_id' => $userId, 'status' => 'draft'],
                    ['form_data' => json_encode([]), 'created_by' => $userId, 'updated_by' => $userId]
                );

                $data      = json_decode($temp->form_data ?? '{}', true);
                $documents = $data['tab6_document'] ?? [];

                foreach ($filesToUpload as $field => $title) {
                    if ($request->hasFile($field)) {
                        $file     = $request->file($field);
                        $filename = time() . "_" . $file->getClientOriginalName();
                        $path     = $file->storeAs('documents', $filename, 'public');

                        $index = collect($documents)->search(
                            fn($doc) =>
                            $doc['title'] === $title && $doc['type'] === 'required'
                        );

                        $docData = [
                            'application_type' => $this->applicationTypeCode,
                            'title'            => $title,
                            'file_path'        => $path,
                            'original_name'    => $filename,
                            'uploaded_at'      => $now,
                            'type'             => 'required',
                        ];

                        if ($index !== false) {
                            $documents[$index] = $docData;
                        } else {
                            $documents[] = $docData;
                        }
                    }
                }

                $data['tab6_document'] = $documents;
                $temp->form_data       = json_encode($data);
                $temp->updated_by      = $userId;
                $temp->save();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store_tab7(Request $request)
    {
        DB::beginTransaction();

        try {
            // =================== VALIDATION ===================
            $request->validate([
                'main_disposal_action' => 'required|string',
                'disposal_type'        => 'required_if:main_disposal_action,jual|string|nullable',
                'new_owner_name'       => 'required_if:main_disposal_action,jual|string|max:255|nullable',
                'new_owner_phone'      => 'required_if:main_disposal_action,jual|string|max:20|nullable',
                'new_owner_ic'         => 'required_if:main_disposal_action,jual|string|max:20|nullable',
                'sales_proof'          => 'required_if:main_disposal_action,jual|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            ]);

            $user            = auth()->user();
            $userId          = $user->id;
            $applicationID   = $request->query('applicationID');
            $applicationType = $request->query('applicationType');
            $status          = $applicationID ? 'pending' : 'draft';
            $now             = now()->toDateTimeString();

            $data = [];

            // =================== NEGATIVE FLOW ===================
            if (! empty($applicationID)) {
                $temp = darat_application_temp::where('application_id', $applicationID)
                    ->latest()
                    ->first();

                if (! $temp) {
                    throw new \Exception('Rekod sementara tidak dijumpai.');
                }

                $data            = json_decode($temp->form_data ?? '{}', true);
                $applicationType = $data['tab7_disposal_info']['application_type'] ?? null;
            }

            // =================== POSITIVE FLOW ===================
            else {
                $temp = darat_application_temp::firstOrCreate(
                    ['user_id' => $userId, 'status' => $status],
                    ['form_data' => json_encode([]), 'created_by' => $userId, 'updated_by' => $userId]
                );

                $data = json_decode($temp->form_data ?? '{}', true);
            }

            // =================== FILE UPLOAD (SALES PROOF) ===================
            if ($request->hasFile('sales_proof')) {
                $file      = $request->file('sales_proof');
                $extension = $file->getClientOriginalExtension();
                $filename  = 'sales_proof_' . now()->format('Ymd_His') . '.' . $extension;

                // Save to public/nelayaDarat/pelupusan/dokumen
                $path = $file->storeAs('nelayaDarat/pelupusan/dokumen', $filename, 'public');

                $docEntry = [
                    'file_path'        => $path,
                    'original_name'    => $filename,
                    'uploaded_at'      => $now,
                    'application_type' => $applicationType,
                    'title'            => 'Bukti Jualan',
                    'type'             => 'optional',
                ];

                // Add to tab6_document (append, don’t replace)
                $existingDocs          = $data['tab6_document'] ?? [];
                $existingDocs[]        = $docEntry;
                $data['tab6_document'] = $existingDocs;
            }

            // =================== ARRAY MERGE ===================
            $data['tab7_disposal_info'] = [
                'application_type'     => $applicationType,
                'main_disposal_action' => $request->main_disposal_action,
                'disposal_type'        => $request->disposal_type,
                'new_owner_name'       => $request->new_owner_name,
                'new_owner_phone'      => $request->new_owner_phone,
                'new_owner_ic'         => $request->new_owner_ic,
                'receipt_path'         => $path ?? null,
            ];

            // =================== SAVE TEMP RECORD ===================
            $temp->form_data  = json_encode($data);
            $temp->status     = $status;
            $temp->updated_by = $userId;
            $temp->save();

            DB::commit();
            return redirect()->back()->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    // public function store(Request $request)
    // {
    //     DB::beginTransaction();

    //     try {
    //         $userId          = auth()->id();
    //         $applicationID   = $request->query('applicationID');
    //         $applicationType = $request->query('applicationType');

    //         $status = $applicationID ? 'pending' : 'draft';

    //         $temp = darat_application_temp::where('user_id', $userId)
    //             ->where('status', 'draft')
    //             ->latest()
    //             ->first();

    //         $formTemp     = json_decode($temp->form_data ?? '{}', true);
    //         $disposeTemp  = $formTemp['tab7_disposal_info'] ?? [];

    //         $disposeDoc  = $formTemp['tab6_document'] ?? [];

    //         $jenisJual    = $disposeTemp['disposal_type'] ?? null;

    //         if ($applicationType === 'PELUPUSAN' && $jenisJual === 'dalam_industri') {
    //             $code = '613';

    //             darat_vessel_disposals::updateOrCreate(
    //                 ['user_id'                => $userId],
    //                 [
    //                     'application_id'           => $application_id,
    //                     'jenis_jualan'           => $disposeTemp['disposal_type'],
    //                     'jenis_permohonan'       => true,
    //                     'owner_name'             => $disposeTemp['new_owner_name'],
    //                     'owner_phone'            => $disposeTemp['new_owner_phone'],
    //                     'owner_ic'               => $disposeTemp['new_owner_ic'],
    //                     'resit_file_path'        => $disposeTemp['receipt_path'],
    //                     'is_active'              => true,
    //                     'is_approved'            => false,
    //                     'created_by'             => $userId,
    //                     'updated_by'             => $userId,
    //                 ]
    //             );

    //             // $temp->update([
    //             //     'status' => 'approved',
    //             //     'updated_by' => $userId,
    //             // ]);

    //             // $vessels = darat_vessel::where('user_id', $userId)->get();

    //             // foreach ($vessels as $vessel) {
    //             //     darat_vessel_hull::where('user_id', $userId)->delete();
    //             //     darat_vessel_engine::where('user_id', $userId)->delete();
    //             //     $vessel->delete();
    //             // }

    //         } elseif ($applicationType === 'PELUPUSAN') {
    //             $code = '614';
    //         } else {
    //             $code = '601';
    //         }

    //         $statusId = CodeMaster::where('type', 'application_status')
    //             ->where('code', $code)
    //             ->value('id');

    //         // =================== NEGATIVE FLOW (Update existing application) ===================
    //         if (!empty($applicationID)) {
    //             $application = darat_application::findOrFail($applicationID);

    //             // Update temp data
    //             darat_application_temp::where('application_id', $application->id)
    //                 ->whereIn('status', ['draft', 'pending'])
    //                 ->latest()
    //                 ->limit(1)
    //                 ->update([
    //                     'updated_by' => $userId,
    //                 ]);

    //             // Update main application
    //             $application->update([
    //                 'application_status_id' => $statusId,
    //                 'updated_by'            => $userId,
    //             ]);

    //             // Log update
    //             darat_application_log::create([
    //                 'application_id'        => $application->id,
    //                 'application_status_id' => $statusId,
    //                 'remarks'               => 'Permohonan Telah Dikemaskini',
    //                 'created_by'            => $userId,
    //                 'is_active'             => true,
    //             ]);

    //             DB::commit();
    //             return redirect()->route('gantiKulit.permohonan-06.index')
    //                 ->with('success', 'Permohonan berjaya dikemas kini.');
    //         }

    //         // =================== POSITIVE FLOW (Create new application) ===================
    //         $applicationTypeId = CodeMaster::where('type', 'application_type')
    //             ->where('code', $this->applicationTypeCode)
    //             ->value('id');

    //         // ✅ Generate unique reference number
    //         do {
    //             $noRujukan = strtoupper(Str::random(6));
    //         } while (darat_application::where('no_rujukan', $noRujukan)->exists());

    //         // Create main application
    //         $application = darat_application::create([
    //             'user_id'               => $userId,
    //             'application_type_id'   => $applicationTypeId,
    //             'application_status_id' => $statusId,
    //             'no_rujukan'            => $noRujukan,
    //             'is_approved'           => false,
    //             'is_active'             => true,
    //             'created_by'            => $userId,
    //             'updated_by'            => $userId,
    //         ]);

    //         // Link temp to newly created application

    //         darat_application_temp::where('user_id', $userId)
    //             ->where('status', $status)
    //             ->latest()
    //             ->limit(1)
    //             ->update([
    //                 'application_id' => $application->id,
    //                 'status'         => 'pending',
    //                 'updated_by'     => $userId,
    //             ]);

    //         // Log creation
    //         darat_application_log::create([
    //             'application_id'        => $application->id,
    //             'application_status_id' => $statusId,
    //             'remarks'               => null,
    //             'created_by'            => $userId,
    //             'is_active'             => true,
    //         ]);

    //         DB::commit();
    //         return redirect()->route('gantiKulit.permohonan-06.index')
    //             ->with('success', 'Permohonan berjaya dihantar.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
    //     }
    // }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $userId          = auth()->id();
            $applicationID   = $request->query('applicationID');
            $applicationType = $request->query('applicationType');
            $status          = $applicationID ? 'pending' : 'draft';

            // ========== Get Latest Temp Record ==========
            $temp = darat_application_temp::where('user_id', $userId)
                ->where('status', 'draft')
                ->latest()
                ->first();

            $formTemp    = json_decode($temp->form_data ?? '{}', true);
            $disposeTemp = $formTemp['tab7_disposal_info'] ?? [];
            $disposeDoc  = $formTemp['tab6_document'] ?? [];

            $jenisJual       = $disposeTemp['disposal_type'] ?? null;
            $applicationType = $disposeTemp['application_type'] ?? null;

            $this->applicationTypeCode = $applicationType === 'GANTI KULIT & LUPUS'
            ? '6-1'
            : ($applicationType === 'PELUPUSAN' ? '6-2' : null);

            $applicationTypeId = CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationTypeCode)
                ->value('id');

            // ========== Determine Application Status Code ==========
            if ($applicationType === 'PELUPUSAN' && $jenisJual === 'dalam_industri') {
                $code = '613';
            } elseif ($applicationType === 'PELUPUSAN') {
                $code = '614';
            } else {
                $code = '601';
            }

            if (filled($applicationID)) {
                $application       = darat_application::findOrFail($applicationID);
                $currentStatusCode = Codemaster::where('id', $application->application_status_id)->value('code');

                if ($currentStatusCode == '604-1') {
                    $code = '604';
                }
            }

            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', $code)
                ->value('id');

            // ========== NEGATIVE FLOW ==========
            if (! empty($applicationID)) {
                $application = darat_application::findOrFail($applicationID);

                darat_application_temp::where('application_id', $application->id)
                    ->whereIn('status', ['draft', 'pending'])
                    ->latest()
                    ->limit(1)
                    ->update([
                        'updated_by' => $userId,
                    ]);

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by'            => $userId,
                ]);

                darat_application_log::create([
                    'application_id'        => $application->id,
                    'application_status_id' => $statusId,
                    'remarks'               => 'Permohonan Telah Dikemaskini',
                    'created_by'            => $userId,
                    'is_active'             => true,
                ]);

                DB::commit();
                return redirect()->route('gantiKulit.permohonan-06.index')
                    ->with('success', 'Permohonan berjaya dikemas kini.');
            }

            // ========== POSITIVE FLOW ==========
            // $applicationTypeId = CodeMaster::where('type', 'application_type')
            //     ->where('code', $this->applicationTypeCode)
            //     ->value('id');

            do {
                $noRujukan = strtoupper(Str::random(6));
            } while (darat_application::where('no_rujukan', $noRujukan)->exists());

            $application = darat_application::create([
                'user_id'               => $userId,
                'application_type_id'   => $applicationTypeId,
                'application_status_id' => $statusId,
                'no_rujukan'            => $noRujukan,
                'is_approved'           => false,
                'is_active'             => true,
                'created_by'            => $userId,
                'updated_by'            => $userId,
            ]);

            // ========== Link Application ID to Temp ==========
            darat_application_temp::where('user_id', $userId)
                ->where('status', $status)
                ->latest()
                ->limit(1)
                ->update([
                    'application_id' => $application->id,
                    'status'         => 'pending',
                    'updated_by'     => $userId,
                ]);

            // ========== Log ==========
            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'remarks'               => null,
                'created_by'            => $userId,
                'is_active'             => true,
            ]);

            // ========== Vessel Disposal Record   ==========

            darat_vessel_disposals::updateOrCreate(
                ['user_id' => $userId],
                [
                    'application_id'   => $application->id,
                    'jenis_jualan'     => $disposeTemp['disposal_type'],
                    'jenis_permohonan' => $disposeTemp['application_type'],
                    'owner_name'       => $disposeTemp['new_owner_name'],
                    'owner_phone'      => $disposeTemp['new_owner_phone'],
                    'owner_ic'         => $disposeTemp['new_owner_ic'],
                    'resit_file_path'  => $disposeTemp['receipt_path'] ?? null,
                    'is_active'        => true,
                    'is_approved'      => false,
                    'created_by'       => $userId,
                    'updated_by'       => $userId,
                ]
            );

            DB::commit();
            return redirect()->route('gantiKulit.permohonan-06.index')
                ->with('success', 'Permohonan berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    // new ================================================================================================================

    public function viewEquipment(Request $request)
    {
        $equipmentId = $request->query('id');

        $equipment = darat_user_equipment::findOrFail($equipmentId);
        $filePath  = $equipment->file_path;

        if (empty($filePath)) {
            abort(404, 'Fail tidak dijumpai.');
        }

        $filePath = ltrim($filePath, '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        $response = new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            while (! feof($stream)) {
                echo fread($stream, 1024 * 1024); // 1MB chunks
                flush();
            }
            fclose($stream);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $response;
    }

    public function viewTempDocument(Request $request)
    {
        $title         = $request->query('title');
        $applicationId = $request->query('applicationId');
        $userId        = auth()->id();

        if (empty($title)) {
            abort(400, 'Parameter title diperlukan.');
        }

        // Retrieve the draft application either by applicationId or by userId
        if (! empty($applicationId)) {
            $temp = darat_application_temp::where('application_id', $applicationId)
                ->whereIn('status', ['draft', 'pending'])
                ->first();
        } else {
            $temp = darat_application_temp::where('user_id', $userId)
                ->whereIn('status', ['draft', 'pending'])
                ->latest()
                ->first();
        }

        if (! $temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData  = json_decode($temp->form_data, true);
        $documents = $formData['tab6_document'] ?? [];

        $doc = collect($documents, )->firstWhere('title', $title);

        if (! $doc || empty($doc['file_path'])) {
            abort(404, 'Dokumen tidak dijumpai.');
        }

        $filePath = ltrim($doc['file_path'], '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        $response = new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            while ($chunk = fread($stream, 1024 * 1024)) {
                echo $chunk;
                flush();
            }
            fclose($stream);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $response;
    }

    // new ================================================================================================================

}
