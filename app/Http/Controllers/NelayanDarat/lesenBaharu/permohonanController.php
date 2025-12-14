<?php
namespace App\Http\Controllers\NelayanDarat\lesenBaharu;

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
use App\Models\darat_vessel_inspection;
use App\Models\NelayanDarat\Jetty;
use App\Models\NelayanDarat\River;
use App\Models\ProfileUsers;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class permohonanController extends Controller
{
    protected $applicationTypeCode = '1';

    protected $appealRemark = ['108-2', '116-2'];

    protected $appealBack = ['113'];

    public function index()
    {
        $userId = auth()->id();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
            ->where('application_type_id', $applicationTypeId)
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $negativeFeedback = ['101-1', '105-1'];
        $draftFeedback    = [' '];
        $appealFeedback   = ['108-2', '116-2'];

        $user     = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();

        $latestLpi = darat_vessel_inspection::where('user_id', $userId)
            ->latest()
            ->value('valid_date');

        $lpiPast = $latestLpi ? Carbon::parse($latestLpi)->isPast() : false;

        // true →if the date is already past .

        // false →if the date is today or in thefuture .

        return view('app.NelayanDarat.lesenBaharu.pemohon.index', compact(
            'applications',
            'draftFeedback',
            'negativeFeedback',
            'appealFeedback',
            'applicationType',
            'moduleName',
            'roleName',
            'lpiPast'

        ));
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

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $equipmentData = $formData['tab4_equipment_info'] ?? [];
        $vesselData    = $formData['tab5_vessel_info'] ?? [];
        $documentsData = $formData['tab6_document'] ?? [];
        $agencyData    = $formData['financial_aid_agencyData'] ?? [];

        $mainEquipment = collect($equipmentData)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentData)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // get newest records first
            ->get()
            ->groupBy('application_id')
            ->first(); // take only the latest application_id group

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // latest records appear first within each group
            ->get()
            ->groupBy('application_id');

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        return view('app.NelayanDarat.lesenBaharu.pemohon.create', compact(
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
            'equipmentData',
            'mainEquipment',
            'additionalEquipments',
            'engineBrandList',
            'vesselData',
            'documentsData',
            'equipmentGroupLatest',
            'equipmentAllGroup',
            'vessel',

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

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $equipmentData = $formData['tab4_equipment_info'] ?? [];
        $vesselData    = $formData['tab5_vessel_info'] ?? [];
        $documentsData = $formData['tab6_document'] ?? [];
        $agencyData    = $formData['financial_aid_agencyData'] ?? [];

        $mainEquipment = collect($equipmentData)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentData)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // get newest records first
            ->get()
            ->groupBy('application_id')
            ->first(); // take only the latest application_id group

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // latest records appear first within each group
            ->get()
            ->groupBy('application_id');

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        return view('app.NelayanDarat.lesenBaharu.pemohon.create2', compact(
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
            'equipmentData',
            'mainEquipment',
            'additionalEquipments',
            'engineBrandList',
            'vesselData',
            'documentsData',
            'equipmentGroupLatest',
            'equipmentAllGroup',
            'vessel',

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

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $equipmentData = $formData['tab4_equipment_info'] ?? [];
        $vesselData    = $formData['tab5_vessel_info'] ?? [];
        $documentsData = $formData['tab6_document'] ?? [];
        $agencyData    = $formData['financial_aid_agencyData'] ?? [];

        $mainEquipment = collect($equipmentData)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentData)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // get newest records first
            ->get()
            ->groupBy('application_id')
            ->first(); // take only the latest application_id group

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // latest records appear first within each group
            ->get()
            ->groupBy('application_id');

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['101-1']);
            })
            ->first();

        return view('app.NelayanDarat.lesenBaharu.pemohon.negative', compact(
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

            // LATEST
            'fishermanDetail',
            'baseDetail',
            'equipmentDetail',
            'equipmentDetailMain',
            'equipmentDetailAdditional',
            'equipmentData',
            'mainEquipment',
            'additionalEquipments',
            'engineBrandList',
            'vesselData',
            'documentsData',
            'equipmentGroupLatest',
            'equipmentAllGroup',
            'vessel',
            'applicationLogs'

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

        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $equipmentData = $formData['tab4_equipment_info'] ?? [];
        $vesselData    = $formData['tab5_vessel_info'] ?? [];
        $documentsData = $formData['tab6_document'] ?? [];
        $agencyData    = $formData['financial_aid_agencyData'] ?? [];

        $mainEquipment = collect($equipmentData)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentData)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();

        $equipmentGroupLatest = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // get newest records first
            ->get()
            ->groupBy('application_id')
            ->first(); // take only the latest application_id group

        $equipmentAllGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // latest records appear first within each group
            ->get()
            ->groupBy('application_id');

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['101-1']);
            })
            ->first();

        return view('app.NelayanDarat.lesenBaharu.pemohon.negativeFeedbackDocument', compact(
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
            'equipmentData',
            'mainEquipment',
            'additionalEquipments',
            'engineBrandList',
            'vesselData',
            'documentsData',
            'equipmentGroupLatest',
            'equipmentAllGroup',
            'vessel',
            'applicationLogs'

        ));
    }

    public function appealFeedback($id)
    {
        $application = darat_application::with('fetchApplicationLog', 'applicationStatus')->findOrFail($id);
        $user        = $application->user->load('fishermanInfo.aidAgencies'); // Load related info here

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

        return view('app.NelayanDarat.lesenBaharu.pemohon.appeal', compact(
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

    public function storeAppeal(Request $request)
    {
        DB::beginTransaction();

        try {

            $applicationID = $request->query('applicationID');

            $application = darat_application::findOrFail($applicationID);

            $userId = $application->user_id;
            $now    = now()->toDateTimeString();

            // Validate user input from Blade
            $request->validate([
                'appeal_text'       => 'required|string|max:1000',
                'appeal_attachment' => 'nullable|file|max:5120',
            ], [
                'appeal_text.required' => 'Sila nyatakan alasan rayuan.',
                '*.file'               => 'Fail tidak sah atau melebihi had saiz.',
            ]);

            $status = 'pending';

            // Get or create temp
            $temp = darat_application_temp::firstOrCreate(
                ['user_id' => $userId, 'status' => $status],
                ['form_data' => json_encode([]), 'created_by' => $userId, 'updated_by' => $userId]
            );

            $data          = json_decode($temp->form_data, true) ?? [];
            $documentsData = $data['tab6_document'] ?? [];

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

            $data['tab6_document'] = $documentsData;
            $temp->form_data       = json_encode($data);
            $temp->updated_by      = $userId;
            $temp->save();

            // Update temp to link to application
            darat_application_temp::where('user_id', $userId)
                ->where('status', 'pending')
                ->latest()
                ->update([
                    'application_id' => $applicationID,
                    'updated_by'     => $userId,
                ]);

            $statusId = CodeMaster::where('type', 'application_status')->where('code', $this->appealBack)->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
            ]);

            darat_application_log::create([
                'application_id'        => $applicationID,
                'application_status_id' => $statusId,
                'remarks'               => $request->appeal_text,
                'created_by'            => $userId,
            ]);

            DB::commit();

            return redirect()->route('lesenBaharu.permohonan-01.index')->with('success', 'Rayuan berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store_tab6(Request $request)
    {
        DB::beginTransaction();

        try {
            // =================== VALIDATION ===================
            $request->validate([
                'vessel_picture' => 'required|file|max:5120',
                'engine_picture' => 'required|file|max:5120',
            ], [
                'vessel_picture.required' => 'Sila muat naik gambar vesel.',
                'vessel_picture.file'     => 'Fail gambar vesel mestilah dalam format yang sah.',
                'vessel_picture.max'      => 'Saiz maksimum fail gambar vesel ialah 5MB.',

                'engine_picture.required' => 'Sila muat naik gambar enjin.',
                'engine_picture.file'     => 'Fail gambar enjin mestilah dalam format yang sah.',
                'engine_picture.max'      => 'Saiz maksimum fail gambar enjin ialah 5MB.',
            ]);

            $userId        = auth()->id();
            $applicationID = $request->query('applicationID');
            $status        = $applicationID ? 'pending' : 'draft';
            $now           = now()->toDateTimeString();

            $uploads = [
                'vessel_picture' => 'Gambar Vesel',
                'engine_picture' => 'Gambar Enjin',
            ];

            $documentsData = [];

            // =================== NEGATIVE FLOW ===================
            if ($applicationID) {
                $temp = darat_application_temp::where('application_id', $applicationID)
                    ->where('user_id', $userId)
                    ->latest()
                    ->first();

                if (! $temp) {
                    throw new \Exception('Temporary data not found.');
                }

                $existingData  = json_decode($temp->form_data ?? '{}', true) ?? [];
                $documentsData = $existingData['tab6_document'] ?? [];

                foreach ($uploads as $fieldName => $title) {
                    if ($request->hasFile($fieldName)) {
                        $file         = $request->file($fieldName);
                        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                        $extension    = $file->getClientOriginalExtension();
                        $finalName    = "{$originalName}_" . now()->format('Ymd_His') . ".{$extension}";
                        $path         = $file->storeAs('documents', $finalName, 'public');

                        $found = false;
                        foreach ($documentsData as &$doc) {
                            if (($doc['title'] ?? '') === $title) {
                                $doc = array_merge($doc, [
                                    'file_path'        => $path,
                                    'original_name'    => $finalName,
                                    'uploaded_at'      => $now,
                                    'application_type' => $this->applicationTypeCode,
                                    'type'             => 'required',
                                ]);
                                $found = true;
                                break;
                            }
                        }

                        if (! $found) {
                            $documentsData[] = [
                                'application_type' => $this->applicationTypeCode,
                                'title'            => $title,
                                'file_path'        => $path,
                                'original_name'    => $finalName,
                                'uploaded_at'      => $now,
                                'type'             => 'required',
                            ];
                        }
                    }
                }

                $mergedData       = array_merge($existingData, ['tab6_document' => $documentsData]);
                $temp->form_data  = json_encode($mergedData);
                $temp->status     = 'pending';
                $temp->updated_by = $userId;
                $temp->save();
            }

            // =================== POSITIVE FLOW ===================
            else {
                $documentsData = [];

                foreach ($uploads as $fieldName => $title) {
                    if ($request->hasFile($fieldName)) {
                        $file         = $request->file($fieldName);
                        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                        $extension    = $file->getClientOriginalExtension();
                        $finalName    = "{$originalName}_" . now()->format('Ymd_His') . ".{$extension}";
                        $path         = $file->storeAs('documents', $finalName, 'public');

                        $documentsData[] = [
                            'application_type' => $this->applicationTypeCode,
                            'title'            => $title,
                            'file_path'        => $path,
                            'original_name'    => $finalName,
                            'uploaded_at'      => $now,
                            'type'             => 'required',
                        ];
                    }
                }

                $temp = darat_application_temp::updateOrCreate(
                    [
                        'user_id'        => $userId,
                        'status'         => 'draft',
                        'application_id' => null,
                    ],
                    [
                        'form_data'  => '{}',
                        'created_by' => $userId,
                        'updated_by' => $userId,
                    ]
                );

                $existingData = json_decode($temp->form_data ?? '{}', true) ?? [];
                $mergedData   = array_merge($existingData, ['tab6_document' => $documentsData]);

                $temp->form_data  = json_encode($mergedData);
                $temp->updated_by = $userId;
                $temp->save();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Berjaya Disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Validate the input (no need for user_statement validation anymore)
            $request->validate([
                // Removed user_statement validation
            ]);

            $userId        = auth()->id();
            $applicationID = $request->query('applicationID'); // optional, determines flow

            // Get the status and application type ID
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '101') // status code for the application
                ->value('id');

            $applicationTypeId = CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationTypeCode) // Assuming $this->applicationTypeCode is defined
                ->value('id');

            // ===================== NEGATIVE FLOW (UPDATE) ====================
            if ($applicationID) {
                // Retrieve the application and update its status
                $application = darat_application::findOrFail($applicationID);

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by'            => $userId,
                ]);

                // Update the associated temporary record for this application
                darat_application_temp::where('user_id', $userId)
                    ->where('application_id', $applicationID)
                    ->latest()
                    ->update([
                        'status'     => 'pending',
                        'updated_by' => $userId,
                    ]);

                // Insert log entry with fixed text "Permohonan di hantar"
                darat_application_log::create([
                    'application_id'        => $application->id,
                    'application_status_id' => $statusId,
                    'remarks'               => 'Permohonan di kemaskini',
                    'created_by'            => $userId,
                    'is_active'             => true,
                ]);

                DB::commit();

                return redirect()->route('lesenBaharu.permohonan-01.index')
                    ->with('success', 'Permohonan berjaya dikemaskini.');
            }

            // ===================== POSITIVE FLOW (CREATE NEW APPLICATION) ====================
            // Generate unique no_rujukan for new application
            do {
                $noRujukan = strtoupper(Str::random(6));
            } while (darat_application::where('no_rujukan', $noRujukan)->exists());

            // Create new application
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

            // Update temporary record with the new application ID
            darat_application_temp::where('user_id', $userId)
                ->whereNull('application_id')
                ->latest()
                ->update([
                    'application_id' => $application->id,
                    'status'         => 'pending',
                    'updated_by'     => $userId,
                ]);

            // Create log entry for the new application with fixed text "Permohonan di hantar"
            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'remarks'               => null,
                'created_by'            => $userId,
                'is_active'             => true,
            ]);

            DB::commit();

            return redirect()->route('lesenBaharu.permohonan-01.index')
                ->with('success', 'Permohonan baru berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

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
        $title  = $request->query('title');
        $userId = auth()->id();

        if (empty($title)) {
            abort(400, 'Parameter title diperlukan.');
        }

        $temp = darat_application_temp::where('user_id', $userId)
            ->whereIn('status', ['draft', 'pending'])
            ->latest()
            ->first();

        if (! $temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData  = json_decode($temp->form_data, true);
        $documents = $formData['tab6_document'] ?? [];

        $doc = collect($documents)->firstWhere('title', $title);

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
}
