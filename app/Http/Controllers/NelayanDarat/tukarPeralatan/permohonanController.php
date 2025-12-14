<?php

namespace App\Http\Controllers\NelayanDarat\tukarPeralatan;

use App\Http\Controllers\Controller;
use App\Models\darat_vessel_inspection;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\File;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_base_jetties;
use App\Models\darat_document;
use App\Models\darat_equipment_set;
use App\Models\darat_user_detail;
use App\Models\darat_user_equipment;
use App\Models\darat_user_fisherman_info;
use App\Models\darat_vessel;
use App\Models\darat_vessel_engine;
use App\Models\darat_vessel_hull;
use App\Models\User;
use App\Models\darat_equipment_list;
use App\Models\darat_application_temp;
use App\Models\LandingDeclaration\LandingDeclaration;
use App\Models\LandingDeclaration\LandingInfo;
use App\Models\NelayanDarat\Jetty;

use App\Models\NelayanDarat\River;
use App\Models\ProfileUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\Helper;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class permohonanController extends Controller
{
    protected $applicationTypeCode = '4';

    protected $appealRemark = ['404-2', '411-2'];

    protected $appealBack = ['409'];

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

        $negativeFeedback = ['401-1', '404-1'];

        $draftFeedback = [];

        $appealFeedback = ['411-2', '404-2'];

        $user = Auth::user();

        $roleName = $user->roles()->pluck('name')->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $roleName = $user->roles()->pluck('name')->first();

        // Get the segments of the URL path
        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);

        // Combine the first two segments to create the URL path you want to compare with the slug
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // Fetch the row based on your condition (e.g., `url`)
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Return the view with the necessary data
        return view('app.NelayanDarat.tukarPeralatan.pemohon.index', compact('applications', 'draftFeedback', 'negativeFeedback', 'appealFeedback', 'applicationType', 'moduleName', 'roleName'));
    }

    public function create()
    {
        $user = Auth::user();

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;

        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);

        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $engineBrand = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states        = CodeMaster::where('type', 'state')->pluck('name', 'id');

        $districts     = CodeMaster::where('type', 'district')->pluck('name', 'id');

        $hullTypes     = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');

        $jetties       = Jetty::where('is_active', true)->pluck('name', 'id');

        $rivers        = River::where('is_active', true)->pluck('name', 'id');

        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();

        $baseDetail = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain = $equipmentDetail->where('type', 'UTAMA');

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

        $aidAgencies = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest()
            ->first();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);

        $hull = $vesselHullEngine->hull ?? null;

        $engine = $vesselHullEngine->engine ?? null;

        $formData = json_decode($temp->form_data ?? '{}', true);

        $equipmentData     = $formData['tab4_equipment_info'] ?? [];

        $vesselData        = $formData['tab5_vessel_info'] ?? [];

        $documentsData         = $formData['tab6_document'] ?? [];

        $agencyData            = $formData['financial_aid_agencyData'] ?? [];

        $mainEquipment = collect($equipmentData)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentData)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();
        $inspection = darat_vessel_inspection::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get();

         $helper = new Helper();

        $approvedId = $helper->getCodeMasterIdByTypeName('landing_status', 'DISAHKAN DAERAH');

       $landings   = LandingDeclarationMonthly::where('user_id', $user->id)
            ->where('landing_status_id', $approvedId)
            ->orderByDesc('year')->orderByDesc('month')->get();

$kaedahSungai = CodeMaster::where('type', 'kaedah_sungai')
            ->pluck('name');
        return view('app.NelayanDarat.tukarPeralatan.pemohon.create', compact(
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
            'equipmentAllGroup',
            'equipmentGroupLatest',
            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',
            'landings',
            'kaedahSungai'
        ));
    }

    public function negativeFeedback($id)
    {

        $application = darat_application::findOrFail($id);

        $user = $application->user;

        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');
        $engineBrand = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $states        = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts     = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes     = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties       = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers        = River::where('is_active', true)->pluck('name', 'id');
        $engineBrandList = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');
        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $fishermanDetail = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->first();
        $baseDetail = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentDetail = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();

        $equipmentDetailMain = $equipmentDetail->where('type', 'UTAMA');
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
        $aidAgencies = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);
         $hull = $vesselHullEngine->hull ?? null;

        $engine = $vesselHullEngine->engine ?? null;

         $helper = new Helper();

        $approvedId = $helper->getCodeMasterIdByTypeName('landing_status', 'DISAHKAN DAERAH');

       $landings   = LandingDeclarationMonthly::where('user_id', $user->id)
            ->where('landing_status_id', $approvedId)
            ->orderByDesc('year')->orderByDesc('month')->get();

$kaedahSungai = CodeMaster::where('type', 'kaedah_sungai')
            ->pluck('name');
        $formData = json_decode($temp->form_data ?? '{}', true);

        $equipmentData     = $formData['tab4_equipment_info'] ?? [];
        $vesselData        = $formData['tab5_vessel_info'] ?? [];
        $documentsData         = $formData['tab6_document'] ?? [];
        $agencyData            = $formData['financial_aid_agencyData'] ?? [];

        $mainEquipment = collect($equipmentData)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentData)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();
        $inspection = darat_vessel_inspection::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['401-1']);
            })
            ->latest()
            ->first();

        return view('app.NelayanDarat.tukarPeralatan.pemohon.negative', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'userDetail',            'equipmentList',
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
            'equipmentAllGroup',
            'equipmentGroupLatest',            'vesselHullEngine',
            'engine',
            'hull',
            'vessel',
            'application',
            'applicationLogs'
        ));
    }

    public function appealFeedback($id)
    {
        $application = darat_application::with('fetchApplicationLog', 'applicationStatus')->findOrFail($id);
        $user = $application->user->load('fishermanInfo.aidAgencies');

        $roleName = Auth::user()->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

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

        return view('app.NelayanDarat.tukarPeralatan.pemohon.appeal', compact(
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
            $now = now()->toDateTimeString();

            // Validate user input from Blade
            $request->validate([
                'appeal_text' => 'required|string|max:1000',
                'appeal_attachment' => 'nullable|file|max:5120',
            ], [
                'appeal_text.required' => 'Sila nyatakan alasan rayuan.',
                '*.file' => 'Fail tidak sah atau melebihi had saiz.',
            ]);

            $status = 'pending';

            // Get or create temp
            $temp = darat_application_temp::firstOrCreate(
                ['user_id' => $userId, 'status' => $status],
                ['form_data' => json_encode([]), 'created_by' => $userId, 'updated_by' => $userId]
            );

            $data = json_decode($temp->form_data, true) ?? [];
            $documentsData = $data['tab6_document'] ?? [];

            if ($request->hasFile('appeal_attachment')) {
                $file = $request->file('appeal_attachment');
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();
                $finalName = "{$originalName}_" . now()->format('Ymd_His') . ".{$extension}";
                $path = $file->storeAs('documents', $finalName, 'public');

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
            $temp->form_data = json_encode($data);
            $temp->updated_by = $userId;
            $temp->save();

            // Update temp to link to application
            darat_application_temp::where('user_id', $userId)
                ->where('status', 'pending')
                ->latest()
                ->update([
                    'application_id' => $applicationID,
                    'updated_by' => $userId,
                ]);

            $statusId = CodeMaster::where('type', 'application_status')->where('code', $this->appealBack)->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
            ]);

            darat_application_log::create([
                'application_id' => $applicationID,
                'application_status_id' => $statusId,
                'remarks' => $request->appeal_text,
                'created_by' => $userId,
            ]);

            DB::commit();

            return redirect()->route('tukarPeralatan.permohonan-04.index')->with('success', 'Rayuan berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    // public function store_tab4(Request $request)
    // {

    //     DB::beginTransaction();
    //     $userId = auth()->id();

    //     try {
    //         // Validation rules
    //         $request->validate([
    //             // Main equipment validation (expects array with one item)
    //             'main' => 'nullable|array',
    //             'main.*.name' => 'nullable|string|max:255',
    //             'main.*.quantity' => 'nullable|integer|min:1',
    //             'main.*.file' => 'nullable|file|max:5120',
    //             'status' => 'nullable|string',

    //             // Additional equipment validation (up to 5 items)
    //             'additional' => 'nullable|array|max:5',
    //             'additional.*.name' => 'nullable|string|max:255',
    //             'additional.*.quantity' => 'nullable|integer|min:1|required_if:additional.*.name,!=,',
    //             'additional.*.file' => 'nullable|file|max:5120|required_if:additional.*.name,!=,',
    //         ]);

    //         $status = $request->status ? 'pending' : 'draft';

    //         // Retrieve or create draft temporary data
    //         $temp = darat_application_temp::firstOrCreate(
    //             ['user_id' => $userId, 'status' => $status],
    //             ['form_data' => json_encode([]), 'created_by' => $userId, 'updated_by' => $userId]
    //         );

    //         $data = json_decode($temp->form_data ?? '{}', true);
    //         $existingEquipment = $data['tab4_equipment_info'] ?? [];
    //         $equipment = [];

    //         // MAIN
    //         foreach ($request->input('main', []) as $index => $item) {
    //             if (!empty($item['name']) && !empty($item['quantity'])) {
    //                 $existing = collect($existingEquipment)->firstWhere(
    //                     fn($old) => ($old['type'] === 'UTAMA' || $old['type'] === 'main') && $old['name'] === $item['name']
    //                 );

    //                 $entry = [
    //                     'name'     => $item['name'],
    //                     'quantity' => $item['quantity'] ?? $existing['quantity'] ?? 1,
    //                     'type'     => 'UTAMA',
    //                     'file_path'     => $existing['file_path'] ?? null,
    //                     'original_name' => $existing['original_name'] ?? null,
    //                     'uploaded_at'   => $existing['uploaded_at'] ?? null,
    //                 ];

    //                 if ($request->hasFile("main.{$index}.file")) {
    //                     $file = $request->file("main.{$index}.file");
    //                     $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    //                     $ext = $file->getClientOriginalExtension();
    //                     $timestamp = now()->format('Ymd_His');
    //                     $finalName = $original . '_' . $timestamp . '.' . $ext;

    //                     $entry['file_path']     = $file->storeAs('equipment', $finalName, 'public');
    //                     $entry['original_name'] = $finalName;
    //                     $entry['uploaded_at']   = now()->toDateTimeString();
    //                 }

    //                 $equipment[] = $entry;
    //             }
    //         }

    //         foreach ($request->input('additional', []) as $index => $item) {
    //             if (!empty($item['name']) && !empty($item['quantity'])) {
    //                 $existing = collect($existingEquipment)->firstWhere(
    //                     fn($old) => ($old['type'] === 'TAMBAHAN' || $old['type'] === 'additional') && $old['name'] === $item['name']
    //                 );

    //                 $entry = [
    //                     'name'     => $item['name'],
    //                     'quantity' => $item['quantity'] ?? $existing['quantity'] ?? 1,
    //                     'type'     => 'TAMBAHAN',
    //                     'file_path'     => $existing['file_path'] ?? null,
    //                     'original_name' => $existing['original_name'] ?? null,
    //                     'uploaded_at'   => $existing['uploaded_at'] ?? null,
    //                 ];

    //                 if ($request->hasFile("additional.{$index}.file")) {
    //                     $file = $request->file("additional.{$index}.file");
    //                     $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    //                     $ext = $file->getClientOriginalExtension();
    //                     $timestamp = now()->format('Ymd_His');
    //                     $finalName = $original . '_' . $timestamp . '.' . $ext;

    //                     $entry['file_path']     = $file->storeAs('equipment', $finalName, 'public');
    //                     $entry['original_name'] = $finalName;
    //                     $entry['uploaded_at']   = now()->toDateTimeString();
    //                 }

    //                 $equipment[] = $entry;
    //             }
    //         }

    //         if (!empty($equipment)) {
    //             $data['tab4_equipment_info'] = $equipment;
    //             $temp->form_data = json_encode($data);
    //             $temp->updated_by = $userId;
    //             $temp->save();
    //         }

    //         DB::commit();
    //         return redirect()->back()->with('success', 'Berjaya disimpan.');
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
    //     }
    // }

    public function store_tab4(Request $request)
    {
        DB::beginTransaction();
        $userId = auth()->id();

        try {
            // Validation rules
            $request->validate([
                'main' => 'nullable|array',
                'main.*.name' => 'nullable|string|max:255',
                'main.*.quantity' => 'nullable|integer|min:1',
                'main.*.file' => 'nullable|file|max:5120',
                'status' => 'nullable|string',

                'additional' => 'nullable|array|max:5',
                'additional.*.name' => 'nullable|string|max:255',
                'additional.*.quantity' => 'nullable|integer|min:1|required_if:additional.*.name,!=,',
                'additional.*.file' => 'nullable|file|max:5120|required_if:additional.*.name,!=,',
            ]);

            // Determine the flow (positive or negative) based on the applicationID
            $applicationID = $request->query('applicationID');
            $status = $applicationID ? 'pending' : 'draft';

            // ===================== NEGATIVE FLOW =====================
            if ($applicationID) {
                // Retrieve the existing temporary data for the application
                $temp = darat_application_temp::where('application_id', $applicationID)->first();
                if (!$temp) {
                    throw new \Exception('Temporary data not found.');
                }

                $data = json_decode($temp->form_data ?? '{}', true);
                $existingEquipment = $data['tab4_equipment_info'] ?? [];
                $equipment = [];

                // Process the main equipment
                foreach ($request->input('main', []) as $index => $item) {
                    if (!empty($item['name']) && !empty($item['quantity'])) {
                        $existing = collect($existingEquipment)->firstWhere(
                            fn($old) => $old['type'] === 'UTAMA' && $old['name'] === $item['name']
                        );

                        $entry = [
                            'name'     => $item['name'],
                            'quantity' => $item['quantity'] ?? $existing['quantity'] ?? 1,
                            'type'     => 'UTAMA',
                            'file_path' => $existing['file_path'] ?? null,
                            'original_name' => $existing['original_name'] ?? null,
                            'uploaded_at'   => $existing['uploaded_at'] ?? null,
                        ];

                        if ($request->hasFile("main.{$index}.file")) {
                            $file = $request->file("main.{$index}.file");
                            $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                            $ext = $file->getClientOriginalExtension();
                            $timestamp = now()->format('Ymd_His');
                            $finalName = $original . '_' . $timestamp . '.' . $ext;

                            $entry['file_path'] = $file->storeAs('equipment', $finalName, 'public');
                            $entry['original_name'] = $finalName;
                            $entry['uploaded_at'] = now()->toDateTimeString();
                        }

                        $equipment[] = $entry;
                    }
                }

                // Process additional equipment
                foreach ($request->input('additional', []) as $index => $item) {
                    if (!empty($item['name']) && !empty($item['quantity'])) {
                        $existing = collect($existingEquipment)->firstWhere(
                            fn($old) => $old['type'] === 'TAMBAHAN' && $old['name'] === $item['name']
                        );

                        $entry = [
                            'name'     => $item['name'],
                            'quantity' => $item['quantity'] ?? $existing['quantity'] ?? 1,
                            'type'     => 'TAMBAHAN',
                            'file_path' => $existing['file_path'] ?? null,
                            'original_name' => $existing['original_name'] ?? null,
                            'uploaded_at'   => $existing['uploaded_at'] ?? null,
                        ];

                        if ($request->hasFile("additional.{$index}.file")) {
                            $file = $request->file("additional.{$index}.file");
                            $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                            $ext = $file->getClientOriginalExtension();
                            $timestamp = now()->format('Ymd_His');
                            $finalName = $original . '_' . $timestamp . '.' . $ext;

                            $entry['file_path'] = $file->storeAs('equipment', $finalName, 'public');
                            $entry['original_name'] = $finalName;
                            $entry['uploaded_at'] = now()->toDateTimeString();
                        }

                        $equipment[] = $entry;
                    }
                }

                if (!empty($equipment)) {
                    $data['tab4_equipment_info'] = $equipment;
                    $temp->form_data = json_encode($data);
                    $temp->updated_by = $userId;
                    $temp->save();
                }

                DB::commit();
                return redirect()->back()->with('success', 'Permohonan berjaya dikemaskini.');
            }

            // ===================== POSITIVE FLOW =====================
            // Create new temporary data if applicationID is not present
            $temp = darat_application_temp::firstOrCreate(
                ['user_id' => $userId, 'status' => $status],
                ['form_data' => json_encode([]), 'created_by' => $userId, 'updated_by' => $userId]
            );

            $data = json_decode($temp->form_data ?? '{}', true);
            $equipment = [];

            // Process the main equipment
            foreach ($request->input('main', []) as $index => $item) {
                if (!empty($item['name']) && !empty($item['quantity'])) {
                    $entry = [
                        'name'     => $item['name'],
                        'quantity' => $item['quantity'],
                        'type'     => 'UTAMA',
                        'file_path' => null,
                        'original_name' => null,
                        'uploaded_at' => null,
                    ];

                    if ($request->hasFile("main.{$index}.file")) {
                        $file = $request->file("main.{$index}.file");
                        $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                        $ext = $file->getClientOriginalExtension();
                        $timestamp = now()->format('Ymd_His');
                        $finalName = $original . '_' . $timestamp . '.' . $ext;

                        $entry['file_path'] = $file->storeAs('equipment', $finalName, 'public');
                        $entry['original_name'] = $finalName;
                        $entry['uploaded_at'] = now()->toDateTimeString();
                    }

                    $equipment[] = $entry;
                }
            }

            // Process additional equipment
            foreach ($request->input('additional', []) as $index => $item) {
                if (!empty($item['name']) && !empty($item['quantity'])) {
                    $entry = [
                        'name'     => $item['name'],
                        'quantity' => $item['quantity'],
                        'type'     => 'TAMBAHAN',
                        'file_path' => null,
                        'original_name' => null,
                        'uploaded_at' => null,
                    ];

                    if ($request->hasFile("additional.{$index}.file")) {
                        $file = $request->file("additional.{$index}.file");
                        $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                        $ext = $file->getClientOriginalExtension();
                        $timestamp = now()->format('Ymd_His');
                        $finalName = $original . '_' . $timestamp . '.' . $ext;

                        $entry['file_path'] = $file->storeAs('equipment', $finalName, 'public');
                        $entry['original_name'] = $finalName;
                        $entry['uploaded_at'] = now()->toDateTimeString();
                    }

                    $equipment[] = $entry;
                }
            }

            if (!empty($equipment)) {
                $data['tab4_equipment_info'] = $equipment;
                $temp->form_data = json_encode($data);
                $temp->updated_by = $userId;
                $temp->save();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $applicationID = $request->query('applicationID');
            $userId        = auth()->id();

            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '401')
                ->value('id');

            $applicationTypeId = CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationTypeCode)
                ->value('id');

            // =================== NEGATIVE FLOW (UPDATE EXISTING) ===================
            if (!empty($applicationID)) {
                $application = darat_application::findOrFail($applicationID);

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by'            => $userId,
                ]);

                darat_application_temp::where('user_id', $userId)
                    ->where('application_id', $applicationID)
                    ->latest()
                    ->update([
                        'status'     => 'pending',
                        'updated_by' => $userId,
                    ]);
            }

            // =================== POSITIVE FLOW (CREATE NEW) ===================
            else {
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

                darat_application_temp::where('user_id', $userId)
                    ->whereNull('application_id')
                    ->latest()
                    ->update([
                        'application_id' => $application->id,
                        'status'         => 'pending',
                        'updated_by'     => $userId,
                    ]);
            }

            // =================== LOG STATUS ===================
            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'created_by'            => $userId,
            ]);

            DB::commit();

            return redirect()->route('tukarPeralatan.permohonan-04.index')
                ->with('success', 'Berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function viewOffEquipment(Request $request)
    {
        $equipmentId = $request->query('equipment_id');

        if (!$equipmentId) {
            abort(400, 'Perlatan Tidak Dijumpai.');
        }

        $equipment = darat_user_equipment::where('id', $equipmentId)
            ->where('is_active', true)
            ->first();

        if (!$equipment) {
            abort(404, 'Peralatan tidak dijumpai.');
        }

        $filePath = $equipment->file_path ?? null;

        if (!$filePath) {
            abort(404, 'Tiada fail tersedia.');
        }

        $fullPath = storage_path('app/public/' . ltrim($filePath, '/'));

        if (!file_exists($fullPath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        return response()->file($fullPath, [
            'Content-Type' => mime_content_type($fullPath),
            'Content-Disposition' => 'inline; filename="' . basename($fullPath) . '"',
        ]);
    }

    public function viewTempEquipment(Request $request)
    {
        $userId = auth()->id();
        $type = $request->query('type');
        $index = $request->query('index');

        $temp = darat_application_temp::where('user_id', $userId)
            ->whereIn('status', ['draft', 'pending'])
            ->latest()
            ->first();

        if (!$temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData = json_decode($temp->form_data, true);
        $equipmentList = collect($formData['tab4_equipment_info'] ?? [])
            ->filter(fn($item) => is_array($item))
            ->values();

        $filePath = null;

        if ($type === 'UTAMA') {
            $filePath = $equipmentList->firstWhere('type', 'UTAMA')['file_path'] ?? null;
        } elseif ($type === 'TAMBAHAN' && is_numeric($index)) {
            $additionalItems = $equipmentList->filter(fn($item) => $item['type'] === 'TAMBAHAN')->values();
            $filePath = $additionalItems[$index]['file_path'] ?? null;
        }

        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai.');
        }

        $filePath = ltrim($filePath, '/');
        $fullPath = Storage::disk('public')->path($filePath);
        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        // Stream the file safely
        if (ob_get_level()) {
            ob_end_clean();
        }

        return new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            if ($stream === false) {
                abort(500, 'Gagal membuka fail.');
            }
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
            'Pragma'              => 'no-cache',
        ]);
    }
}
