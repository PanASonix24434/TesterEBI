<?php
namespace App\Http\Controllers\NelayanDarat\kadPendaftaran;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_base_jetties;
use App\Models\darat_equipment_list;
use App\Models\darat_vessel;
use App\Models\Entity;
use App\Models\NelayanDarat\Jetty;
use App\Models\NelayanDarat\River;
use App\Models\NelayanDarat\state_office_mapping;
use App\Models\ProfileUsers;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class permohonanController extends Controller
{
    protected $applicationTypeCode = '8';

    protected $appealRemark = ['807-2', '804-2'];

    protected $appealBack = ['812'];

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

        $negativeFeedback = ['801-1', '804-1'];
        $draftFeedback    = ['0'];
        $appealFeedback   = ['808-2', '814-2', '807-2'];

        $user     = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')
            ->where('url', $currentUrlPath)
            ->first();

        $landingRequirementMet = User::hasMinimumLanding($userId);

        return view('app.NelayanDarat.kadPendaftaran.pemohon.index', compact(
            'applications',
            'draftFeedback',
            'negativeFeedback',
            'appealFeedback',
            'applicationType',
            'moduleName',
            'roleName',
            'landingRequirementMet'
        ));
    }

    public function create()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationTypeCode;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $engineBrand = CodeMaster::where('type', 'engine_brand')->pluck('name', 'id');

        $states        = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts     = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes     = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties       = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers        = River::where('is_active', true)->pluck('name', 'id');
        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail        = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $fishermanData = $formData['tab2_fisherman_info'] ?? [];
        $jettyData     = $formData['tab3_jetty_info'] ?? [];
        $equipmentData = $formData['tab4_equipment_info'] ?? [];
        $vesselData    = $formData['tab5_vessel_info'] ?? [];
        $documentsData = $formData['tab6_document'] ?? [];

        $agencyData = $fishermanData['financial_aid_agencyData'] ?? [];

        $mainEquipment = collect($equipmentData)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentData)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();

        $signedDocumentsData = array_filter($documentsData, fn($doc) => ($doc['type'] ?? null) === 'required');

        return view('app.NelayanDarat.kadPendaftaran.pemohon.create', compact(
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
            'mainEquipment',
            'additionalEquipments',
            'aidAgencies',
            'hullTypes',
            'signedDocumentsData',

            'engineBrand',

            'fishermanData',
            'jettyData',
            'vesselData',
            'documentsData',
            'agencyData',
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

        $states        = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts     = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes     = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties       = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers        = River::where('is_active', true)->pluck('name', 'id');
        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail        = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $fishermanData = $formData['tab2_fisherman_info'] ?? [];
        $jettyData     = $formData['tab3_jetty_info'] ?? [];
        $equipmentData = $formData['tab4_equipment_info'] ?? [];
        $vesselData    = $formData['tab5_vessel_info'] ?? [];
        $documentsData = $formData['tab6_document'] ?? [];

        $agencyData = $fishermanData['financial_aid_agencyData'] ?? [];

        $mainEquipment = collect($equipmentData)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentData)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['801-1']);
            })
            ->latest()
            ->first();

        $signedDocumentsData = array_filter($documentsData, fn($doc) => ($doc['type'] ?? null) === 'required');

        return view('app.NelayanDarat.kadPendaftaran.pemohon.negativeFeedback', compact(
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
            'mainEquipment',
            'additionalEquipments',
            'aidAgencies',
            'hullTypes',
            'signedDocumentsData',
            'engineBrand',
            'fishermanData',
            'jettyData',
            'vesselData',
            'documentsData',
            'agencyData',
            'applicationLogs',
            'application'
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

        $states        = CodeMaster::where('type', 'state')->pluck('name', 'id');
        $districts     = CodeMaster::where('type', 'district')->pluck('name', 'id');
        $hullTypes     = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
        $jetties       = Jetty::where('is_active', true)->pluck('name', 'id');
        $rivers        = River::where('is_active', true)->pluck('name', 'id');
        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $userDetail        = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $userWithFisherman = $user->load('fishermanInfo.aidAgencies');
        $aidAgencies       = $userWithFisherman->fishermanInfo?->aidAgencies ?? collect();

        $temp = darat_application_temp::where('application_id', $application->id)
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $fishermanData = $formData['tab2_fisherman_info'] ?? [];
        $jettyData     = $formData['tab3_jetty_info'] ?? [];
        $equipmentData = $formData['tab4_equipment_info'] ?? [];
        $vesselData    = $formData['tab5_vessel_info'] ?? [];
        $documentsData = $formData['tab6_document'] ?? [];

        $agencyData = $fishermanData['financial_aid_agencyData'] ?? [];

        $mainEquipment = collect($equipmentData)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentData)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['801-1']);
            })
            ->latest()
            ->first();

        $signedDocumentsData = array_filter($documentsData, fn($doc) => ($doc['type'] ?? null) === 'required');

        return view('app.NelayanDarat.kadPendaftaran.pemohon.negativeFeedbackDocument', compact(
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
            'mainEquipment',
            'additionalEquipments',
            'aidAgencies',
            'hullTypes',
            'signedDocumentsData',

            'engineBrand',

            'fishermanData',
            'jettyData',
            'vesselData',
            'documentsData',
            'agencyData',
            'applicationLogs',
            'application'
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

        return view('app.NelayanDarat.kadPendaftaran.pemohon.appeal', compact(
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

            return redirect()->route('kadPendaftaran.permohonan-08.index')->with('success', 'Rayuan berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store_tab2(Request $request)
    {
        DB::beginTransaction();

        try {
            // =================== VALIDATION ===================
            $request->validate([
                'year_become_fisherman'            => 'required|date',
                'becoming_fisherman_duration'      => 'nullable|integer',
                'working_days_fishing_per_month'   => 'required|integer',
                'estimated_income_yearly_fishing'  => 'required|numeric',
                'estimated_income_other_job'       => 'nullable|numeric',
                'days_working_other_job_per_month' => 'nullable|integer',
                'receive_pension'                  => 'required|boolean',
                'receive_financial_aid'            => 'required|boolean',
                'epf_type'                         => 'nullable|string',
                'financial_aid_agency'             => 'nullable|array',
                'financial_aid_agency.*'           => 'nullable|string|max:255',
                'epf_contributor'                  => 'nullable|boolean',
                'status'                           => 'nullable|string|max:255',
            ]);

            $userId        = auth()->id();
            $applicationID = $request->query('applicationID');
            $status        = $applicationID ? 'pending' : 'draft';

            // =================== PREPARE TAB2 DATA ===================
            $tab2Data = [
                'year_become_fisherman'            => $request->year_become_fisherman,
                'becoming_fisherman_duration'      => $request->becoming_fisherman_duration,
                'working_days_fishing_per_month'   => $request->working_days_fishing_per_month,
                'estimated_income_yearly_fishing'  => $request->estimated_income_yearly_fishing,
                'estimated_income_other_job'       => $request->estimated_income_other_job,
                'days_working_other_job_per_month' => $request->days_working_other_job_per_month,
                'epf_type'                         => $request->epf_type,
                'receive_pension'                  => $request->receive_pension,
                'receive_financial_aid'            => $request->receive_financial_aid,
                'financial_aid_agencyData'         => array_values(array_filter($request->financial_aid_agency ?? [])),
                'epf_contributor'                  => $request->epf_contributor,
            ];

            // =================== NEGATIVE FLOW ===================
            if ($applicationID) {
                $temp = darat_application_temp::where('application_id', $applicationID)
                    ->where('user_id', $userId)
                    ->latest()
                    ->first();

                if (! $temp) {
                    throw new \Exception('Rekod sementara tidak dijumpai.');
                }

                $existingData = json_decode($temp->form_data ?? '{}', true) ?? [];

                // Update only tab2 data
                $existingData['tab2_fisherman_info'] = $tab2Data;

                $temp->form_data  = json_encode($existingData);
                $temp->status     = 'pending';
                $temp->updated_by = $userId;
                $temp->save();
            }

            // =================== POSITIVE FLOW ===================
            else {
                $temp = darat_application_temp::firstOrNew([
                    'user_id'        => $userId,
                    'status'         => $status,
                    'application_id' => null,
                ]);

                if (! $temp->exists) {
                    $temp->form_data  = '{}';
                    $temp->created_by = $userId;
                }

                $existingData = json_decode($temp->form_data ?? '{}', true) ?? [];

                // Update only tab2 data
                $existingData['tab2_fisherman_info'] = $tab2Data;

                $temp->form_data  = json_encode($existingData);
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

    public function store_tab3(Request $request)
    {
        DB::beginTransaction();

        try {
            // =================== VALIDATION ===================
            $request->validate([
                'state_id'    => 'required|string',
                'district_id' => 'required|string',
                'jetty_id'    => 'required|string',
                'river_id'    => 'required|string',
            ]);

            $userId        = auth()->id();
            $applicationID = $request->query('applicationID');
            $status        = $applicationID ? 'pending' : 'draft';

            // =================== ENTITY VALIDATION ===================
            $entityMapping = state_office_mapping::where('state_id', $request->state_id)
                ->where('district_id', $request->district_id)
                ->first();

            if (! $entityMapping || ! Entity::find($entityMapping->office_id)) {
                throw new \Exception('Padanan negeri dan daerah tidak dijumpai.');
            }

            // =================== UPDATE USER ENTITY ===================
            auth()->user()->update([
                'entity_id'  => $entityMapping->office_id,
                'updated_by' => $userId,
            ]);

            // =================== PREPARE TAB3 DATA ===================
            $tab3Data = [
                'state_id'    => $request->state_id,
                'district_id' => $request->district_id,
                'jetty_id'    => $request->jetty_id,
                'river_id'    => $request->river_id,
            ];

            // =================== NEGATIVE FLOW ===================
            if ($applicationID) {
                $temp = darat_application_temp::where('application_id', $applicationID)
                    ->where('user_id', $userId)
                    ->latest()
                    ->first();

                if (! $temp) {
                    throw new \Exception('Rekod sementara tidak dijumpai.');
                }

                $existingData                    = json_decode($temp->form_data ?? '{}', true) ?? [];
                $existingData['tab3_jetty_info'] = $tab3Data;

                $temp->form_data  = json_encode($existingData);
                $temp->status     = 'pending';
                $temp->updated_by = $userId;
                $temp->save();
            }

            // =================== POSITIVE FLOW ===================
            else {
                $temp = darat_application_temp::firstOrNew([
                    'user_id'        => $userId,
                    'status'         => $status,
                    'application_id' => null,
                ]);

                if (! $temp->exists) {
                    $temp->form_data  = '{}';
                    $temp->created_by = $userId;
                }

                $existingData                    = json_decode($temp->form_data ?? '{}', true) ?? [];
                $existingData['tab3_jetty_info'] = $tab3Data;

                $temp->form_data  = json_encode($existingData);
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

    public function store_tab4(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'needItem'              => 'nullable|string',

                'main'                  => 'nullable|required_if:needItem,""|array',
                'main.*.name'           => 'nullable|required_if:needItem,""|string|max:255',
                'main.*.quantity'       => 'nullable|required_if:needItem,""|integer|min:1',
                'main.*.file'           => 'nullable|file|max:5120',

                'additional'            => 'nullable|array|max:5',
                'additional.*.name'     => 'nullable|string|max:255',
                'additional.*.quantity' => 'nullable|integer|min:1|required_with:additional.*.name',
                'additional.*.file'     => 'nullable|file|max:5120|required_with:additional.*.name',
            ], [
                '*.required' => 'Sila isi semua maklumat yang diperlukan.',
                '*.max'      => 'Sila isi semua maklumat yang diperlukan.',
                '*.integer'  => 'Sila isi semua maklumat yang diperlukan.',
                '*.file'     => 'Fail tidak sah atau melebihi had saiz.',
            ]);

            $userId        = auth()->id();
            $applicationID = $request->input('applicationID');
            $status        = $applicationID ? 'pending' : 'draft';

            // Build equipment array
            $equipment = [];
            foreach (['main' => 'UTAMA', 'additional' => 'TAMBAHAN'] as $group => $type) {
                foreach ($request->input($group, []) as $i => $item) {
                    if (! empty($item['name']) && ! empty($item['quantity'])) {
                        $entry = [
                            'name'        => $item['name'],
                            'quantity'    => $item['quantity'],
                            'type'        => $type,
                            'file_path'   => null,
                            'uploaded_at' => null,
                        ];

                        if ($request->hasFile("{$group}.{$i}.file")) {
                            $file                 = $request->file("{$group}.{$i}.file");
                            $filename             = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                            $ext                  = $file->getClientOriginalExtension();
                            $finalName            = "{$filename}_" . now()->format('Ymd_His') . ".{$ext}";
                            $entry['file_path']   = $file->storeAs('equipment', $finalName, 'public');
                            $entry['uploaded_at'] = now()->toDateTimeString();
                        }

                        $equipment[] = $entry;
                    }
                }
            }

            // Common logic
            $tabKey = 'tab4_equipment_info';
            $temp   = $applicationID
            ? darat_application_temp::where('application_id', $applicationID)
                ->where('user_id', $userId)
                ->latest()
                ->first()
            : darat_application_temp::firstOrNew([
                'user_id'        => $userId,
                'status'         => $status,
                'application_id' => null,
            ]);

            if (! $temp) {
                throw new \Exception('Rekod sementara tidak dijumpai.');
            }

            if (! $temp->exists) {
                $temp->form_data  = '{}';
                $temp->created_by = $userId;
            }

            $existingData  = json_decode($temp->form_data ?? '{}', true) ?? [];
            $existingEquip = $existingData[$tabKey] ?? [];

            // Retain previous file if not re-uploaded
            foreach ($equipment as &$newEq) {
                if (! $newEq['file_path']) {
                    foreach ($existingEquip as $oldEq) {
                        if (
                            $oldEq['type'] === $newEq['type'] &&
                            $oldEq['name'] === $newEq['name']
                        ) {
                            $newEq['file_path']   = $oldEq['file_path'] ?? null;
                            $newEq['uploaded_at'] = $oldEq['uploaded_at'] ?? null;
                            break;
                        }
                    }
                }
            }

            // Merge into form_data
            $existingData[$tabKey] = $equipment;
            $temp->form_data       = json_encode($existingData);
            $temp->updated_by      = $userId;
            $temp->status          = $status;
            $temp->save();

            DB::commit();
            return redirect()->back()->with('success', 'Berjaya disimpan.');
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
                'has_vessel'                 => 'required|in:yes,no',
                'transport_type'             => 'nullable|required_if:has_vessel,no|string|max:255',

                'vessel_registration_number' => 'nullable|string|max:255',
                'hull_type'                  => 'nullable|required_if:has_vessel,yes|string|max:255',
                'length'                     => 'nullable|required_if:has_vessel,yes|numeric',
                'width'                      => 'nullable|required_if:has_vessel,yes|numeric',
                'depth'                      => 'nullable|required_if:has_vessel,yes|numeric',

                'has_engine'                 => 'nullable|required_if:has_vessel,yes|in:yes,no',
                'engine_model'               => 'nullable|required_if:has_engine,yes|string|max:255',
                'engine_power'               => 'nullable|required_if:has_engine,yes|string|max:255',
                'engine_brand'               => 'nullable|string|max:255',
            ]);

            $userId        = auth()->id();
            $applicationID = $request->input('applicationID');
            $status        = $applicationID ? 'pending' : 'draft';

            // =================== PREPARE TAB5 DATA ===================
            $vesselData = ['has_vessel' => $request->has_vessel];

            if ($request->has_vessel === 'no') {
                $vesselData['transport_type'] = $request->transport_type;
            } else {
                $vesselData = array_merge($vesselData, [
                    'vessel_registration_number' => $request->vessel_registration_number,
                    'hull_type'                  => $request->hull_type,
                    'length'                     => $request->length,
                    'width'                      => $request->width,
                    'depth'                      => $request->depth,
                    'has_engine'                 => $request->has_engine,
                ]);

                if ($request->has_engine === 'yes') {
                    $vesselData = array_merge($vesselData, [
                        'engine_model' => $request->engine_model,
                        'horsepower'   => $request->engine_power,
                        'engine_brand' => $request->engine_brand,
                    ]);
                }
            }

            // Common logic
            $tabKey = 'tab5_vessel_info';
            $temp   = $applicationID
            ? darat_application_temp::where('application_id', $applicationID)
                ->where('user_id', $userId)
                ->latest()
                ->first()
            : darat_application_temp::firstOrNew([
                'user_id'        => $userId,
                'status'         => $status,
                'application_id' => null,
            ]);

            if (! $temp) {
                throw new \Exception('Rekod sementara tidak dijumpai.');
            }

            if (! $temp->exists) {
                $temp->form_data  = '{}';
                $temp->created_by = $userId;
            }

            $existingData          = json_decode($temp->form_data ?? '{}', true) ?? [];
            $existingData[$tabKey] = $vesselData;

            $temp->form_data  = json_encode($existingData);
            $temp->updated_by = $userId;
            $temp->status     = $status;
            $temp->save();

            DB::commit();
            return redirect()->back()->with('success', 'Berjaya disimpan');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store_tab6(Request $request)
    {
        DB::beginTransaction();

        try {
            // =================== VALIDATION ===================
            $request->validate(
                [
                    'signed_application'       => 'nullable|file|max:5120',
                    'landing_declaration_form' => 'nullable|file|max:5120',
                ],
                [
                    'signed_application.file'       => 'Fail permohonan bertandatangan mesti dalam format fail yang sah.',
                    'signed_application.max'        => 'Fail permohonan bertandatangan tidak boleh melebihi 5MB.',

                    'landing_declaration_form.file' => 'Fail borang perisytiharan pendaratan mesti dalam format fail yang sah.',
                    'landing_declaration_form.max'  => 'Fail borang perisytiharan pendaratan tidak boleh melebihi 5MB.',
                ]
            );

            $userId        = auth()->id();
            $applicationID = $request->input('applicationID');
            $status        = $applicationID ? 'pending' : 'draft';
            $now           = now()->toDateTimeString();

            // =================== CONFIGS ===================
            $documentConfigs = [
                [
                    'field' => 'signed_application',
                    'title' => 'Borang Pengesahan Penghulu/Ketua Kampung/JKKK/JKOA/MyKP',
                ],
                [
                    'field' => 'landing_declaration_form',
                    'title' => 'Borang Pengisytiharan Pendaratan',
                ],
            ];

            $documentsData = [];

            // =================== FIND OR CREATE TEMP ===================
            $temp = $applicationID
            ? darat_application_temp::where('application_id', $applicationID)
                ->where('user_id', $userId)
                ->latest()
                ->first()
            : darat_application_temp::firstOrNew([
                'user_id'        => $userId,
                'status'         => $status,
                'application_id' => null,
            ]);

            if (! $temp) {
                throw new \Exception('Rekod sementara tidak dijumpai.');
            }

            if (! $temp->exists) {
                $temp->form_data  = '{}';
                $temp->created_by = $userId;
            }

            $existingData  = json_decode($temp->form_data ?? '{}', true) ?? [];
            $documentsData = $existingData['tab6_document'] ?? [];

            foreach ($documentConfigs as $config) {
                if ($request->hasFile($config['field'])) {
                    $file         = $request->file($config['field']);
                    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension    = $file->getClientOriginalExtension();
                    $finalName    = "{$originalName}_" . now()->format('Ymd_His') . ".{$extension}";
                    $path         = $file->storeAs('documents', $finalName, 'public');

                    $updated = false;
                    foreach ($documentsData as &$doc) {
                        if (($doc['title'] ?? '') === $config['title']) {
                            $doc = array_merge($doc, [
                                'file_path'        => $path,
                                'original_name'    => $finalName,
                                'uploaded_at'      => $now,
                                'application_type' => $this->applicationTypeCode,
                                'type'             => 'required',
                            ]);
                            $updated = true;
                            break;
                        }
                    }

                    if (! $updated) {
                        $documentsData[] = [
                            'application_type' => $this->applicationTypeCode,
                            'title'            => $config['title'],
                            'file_path'        => $path,
                            'original_name'    => $finalName,
                            'uploaded_at'      => $now,
                            'type'             => 'required',
                        ];
                    }
                }
            }

            // =================== MERGE & SAVE ===================
            $existingData['tab6_document'] = $documentsData;

            $temp->form_data  = json_encode($existingData);
            $temp->updated_by = $userId;
            $temp->status     = $status;
            $temp->save();

            DB::commit();
            return redirect()->back()->with('success', 'Dokumen berjaya dimuat naik.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $userId           = auth()->id();
            $applicationID    = $request->query('applicationID');
            $negativeFeedback = $request->query('negativeFeedback');

            $statusCode = filled($negativeFeedback) ? '804' : '801';

            // Get status ID (submitted) and application type ID
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', $statusCode)
                ->value('id');

            $applicationTypeId = CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationTypeCode)
                ->value('id');

            // =============== NEGATIVE FLOW: Update existing application ===============
            if (! empty($applicationID)) {
                $application = darat_application::findOrFail($applicationID);

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by'            => $userId,
                ]);

                // Update corresponding temp record
                darat_application_temp::where('user_id', $userId)
                    ->where('application_id', $applicationID)
                    ->latest()
                    ->update([
                        'status'     => 'pending',
                        'updated_by' => $userId,
                    ]);
            }

            // =============== POSITIVE FLOW: Create new application ===============
            else {
                // Generate unique reference number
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

                // Attach draft temp record
                darat_application_temp::where('user_id', $userId)
                    ->whereNull('application_id')
                    ->latest()
                    ->update([
                        'application_id' => $application->id,
                        'status'         => 'pending',
                        'updated_by'     => $userId,
                    ]);
            }

            // =============== Insert application log ===============
            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'created_by'            => $userId,
                'is_active'             => true,
            ]);

            DB::commit();

            return redirect()
                ->route('kadPendaftaran.permohonan-08.index')
                ->with('success', 'Berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function printApplication(Request $request)
    {
        $userId = auth()->id();

        $applicationID = $request->query('applicationID');

        $status = $applicationID ? 'pending' : 'draft';

        $temp = darat_application_temp::where('user_id', $userId)
            ->where('status', $status)
            ->latest()
            ->first();

        if (! $temp) {
            return redirect()->back()->with('error', 'Tiada data permohonan untuk dicetak.');
        }

        $userDetail = ProfileUsers::where('user_id', $userId)
            ->where('is_active', 1)
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        // Validation for completeness
        if (
            empty($formData['tab3_jetty_info']) ||
            empty($formData['tab2_fisherman_info']) ||
            empty($formData['tab4_equipment_info']) ||
            empty($formData['tab5_vessel_info'])
        ) {
            return redirect()->back()->with('error', 'Sila lengkapkan semua maklumat permohonan sebelum mencetak borang.');
        }

        // Convert jetty info IDs to names
        $jettyDataRaw = $formData['tab3_jetty_info'] ?? [];

        $jettyData = [
            'state'      => CodeMaster::find($jettyDataRaw['state_id'])->name ?? '-',
            'district'   => CodeMaster::find($jettyDataRaw['district_id'])->name ?? '-',
            'jetty_name' => Jetty::find($jettyDataRaw['jetty_id'])->name ?? '-',
            'river'      => River::find($jettyDataRaw['river_id'])->name ?? '-',
        ];

        // Split equipment by type
        $equipmentList = collect($formData['tab4_equipment_info'] ?? []);

        $mainEquipment = $equipmentList
            ->filter(fn($item) => ($item['type'] ?? '') === 'main')
            ->values()
            ->all();

        $additionalEquipments = $equipmentList
            ->filter(fn($item) => ($item['type'] ?? '') === 'additional')
            ->values()
            ->all();

        // Generate random 6-digit document print number
        $documentPrintNumber = rand(100000, 999999);

        // Build data array for PDF
        $data = [
            'documentPrintNumber'  => $documentPrintNumber,
            'personalInfo'         => [
                'name'                   => $userDetail->name ?? '-',
                'identity_card_number'   => $userDetail->icno ?? '-',
                'phone_number'           => $userDetail->no_phone ?? '-',
                'secondary_phone_number' => $userDetail->secondary_phone_number ?? '-',
                'address'                => implode(', ', array_filter([
                    $userDetail->address1 ?? null,
                    $userDetail->address2 ?? null,
                    $userDetail->address3 ?? null,
                ])) ?: '-',
                'postcode'               => $userDetail->poskod ?? '-',
                'district'               => $userDetail->district_name ?? '-',
                'state'                  => $userDetail->state_name ?? '-',
            ],
            'jettyData'            => $jettyData,
            'fishermanInfo'        => $formData['tab2_fisherman_info'],
            'mainEquipments'       => $mainEquipment,
            'additionalEquipments' => $additionalEquipments,
            'vesselData'           => $formData['tab5_vessel_info'],
        ];

        // Generate PDF
        $pdf = Pdf::loadView('app.NelayanDarat.kadPendaftaran.pemohon.print-application', $data)
            ->setPaper('A4', 'portrait');

        return $pdf->stream('Borang Permohonan.pdf');
    }

    public function getDistricts($state_id)
    {
        $districts = CodeMaster::where('type', 'district')
            ->where('parent_id', $state_id)
            ->pluck('name', 'id');

        return response()->json($districts);
    }

    public function getJetties($district_id)
    {
        $jetties = Jetty::where('district_id', $district_id)->pluck('name', 'id');
        return response()->json($jetties);
    }
    public function getRivers($district_id)
    {
        $rivers = River::where('district_id', $district_id)->pluck('name', 'id');
        return response()->json($rivers);
    }

    // NEW -------------------------------------------------------------------------------------------------

    // public function viewTempEquipment(Request $request)
    // {
    //     $userId = auth()->id();
    //     $type = strtoupper($request->query('type'));
    //     $index = (int) $request->query('index');

    //     if (!in_array($type, ['UTAMA', 'TAMBAHAN'])) {
    //         abort(400, 'Jenis peralatan tidak sah.');
    //     }

    //     $temp = darat_application_temp::where('user_id', $userId)
    //         ->where('status', 'draft')
    //         ->latest()
    //         ->first();

    //     if (!$temp) {
    //         abort(404, 'Permohonan tidak dijumpai.');
    //     }

    //     $formData = json_decode($temp->form_data, true);
    //     $equipmentList = collect($formData['tab4_equipment_info'] ?? [])
    //         ->filter(fn($item) => is_array($item))
    //         ->values();

    //     $filePath = null;

    //     if ($type === 'UTAMA') {
    //         $filePath = $equipmentList->firstWhere('type', 'UTAMA')['file_path'] ?? null;
    //     } elseif ($type === 'TAMBAHAN') {
    //         $additionalItems = $equipmentList->filter(fn($item) => $item['type'] === 'TAMBAHAN')->values();
    //         $filePath = $additionalItems[$index]['file_path'] ?? null;
    //     }

    //     if (!$filePath) {
    //         abort(404, 'Tiada fail tersedia.');
    //     }

    //     $fullPath = storage_path('app/public/' . ltrim($filePath, '/'));

    //     if (!file_exists($fullPath)) {
    //         abort(404, 'Fail tidak dijumpai.');
    //     }

    //     return response()->file($fullPath, [
    //         'Content-Type' => mime_content_type($fullPath),
    //         'Content-Disposition' => 'inline; filename="' . basename($fullPath) . '"',
    //     ]);
    // }

    public function viewTempEquipment(Request $request)
    {
        $userId = auth()->id();
        $type   = strtoupper($request->query('type'));
        $index  = (int) $request->query('index');

        if (! in_array($type, ['UTAMA', 'TAMBAHAN'])) {
            abort(400, 'Jenis peralatan tidak sah.');
        }

        if ($index < 0) {
            abort(400, 'Index tidak sah.');
        }

        $temp = darat_application_temp::where('user_id', $userId)
            ->where('status', 'draft')
            ->latest()
            ->first();

        if (! $temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData      = json_decode($temp->form_data, true);
        $equipmentList = collect($formData['tab4_equipment_info'] ?? [])
            ->filter(fn($item) => is_array($item))
            ->values();

        $filePath = null;

        if ($type === 'UTAMA') {
            $filePath = $equipmentList->firstWhere('type', 'UTAMA')['file_path'] ?? null;
        } elseif ($type === 'TAMBAHAN') {
            $additionalItems = $equipmentList->filter(fn($item) => $item['type'] === 'TAMBAHAN')->values();
            $filePath        = $additionalItems[$index]['file_path'] ?? null;
        }

        if (! $filePath) {
            abort(404, 'Tiada fail tersedia.');
        }

        $filePath = ltrim($filePath, '/');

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

    // NEW -------------------------------------------------------------------------------------------------
}
