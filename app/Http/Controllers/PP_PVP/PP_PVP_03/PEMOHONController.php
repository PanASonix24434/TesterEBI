<?php

namespace App\Http\Controllers\PP_PVP\PP_PVP_03;

use App\Http\Controllers\Controller;
use App\Models\PantasCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Support\{CreatesApplicationLog, HasStatusBadge};
use App\Models\{Application, ApplicationDocument, CodeMaster, Vessel, ApplicationLog, PP_PVP_Application};
use Illuminate\Http\UploadedFile;

class PEMOHONController extends Controller
{

    use CreatesApplicationLog, HasStatusBadge;

    protected $applicationType = 'PP-PVP-03';

    protected $negativeFeedback = ['3', '8', '12', '17', '19', '20', '22', '24', '26', '28', '30', '32', '34', '36', '38', '40', '42', '44', '46', '48', '50', '52', '55', '57', '59', '61', '63', '65', '67', '69', '71', '73', '75', '77', '79', '81', '83', '86'];

    protected $positiveFeedback = ['1', '2', '4', '5', '6', '10', '11', '13', '14', '15', '16', '18', '21', '23', '25', '27', '29', '31', '33', '35', '37', '39', '41', '43', '45', '47', '49', '51', '53', '54', '56', '58', '60', '62', '64', '66', '68', '70', '72', '74', '78', '80', '82', '84', '85', '87', '88', '89', '103'];

    protected $appealFeedback = ['9'];

    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $appealFeedback = $this->appealFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback, $appealFeedback);

        $statusIds = CodeMaster::where('type', 'application_status')
            ->whereIn('code', $statusCodes)
            ->pluck('id');

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationTypeCode = ['PP-PVP-03-A', 'PP-PVP-03-B'];

        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode)->pluck('id');;

        $applications = Application::query()
            ->whereIn('application_type_id', $applicationType)
            ->where('user_id', $user->id)
            ->whereHas('vessel', fn($q) => $q->where('zone', '!=', 'SAMPAN'))
            ->with(['vessel', 'status_application'])
            ->latest()
            ->get();

        $sets = [
            'appeal' => $appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        $generalApplicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

        return view('app.PP-PVP.PP_PVP_03.PEMOHON.index', compact(
            'applications',
            'positiveFeedback',
            'appealFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
            'generalApplicationType'
        ));
    }

    public function show()
    {
        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $certificate = PantasCertificate::where('user_id', $user->id)->latest()->first();

        // $vessels = Vessel::query()
        //     ->where('user_id', $user->id)
        //     ->where(fn($q) => $q->where('zone', '!=', 'SAMPAN')->orWhereNull('zone'))
        //     ->with([
        //         'latestInspection.latestLpiInspection.vesselDetail',
        //         'latestInspection.latestLpiInspection.engineDetail',
        //         'applications.licenses'
        //     ])
        //     ->latest()
        //     ->get();

        $vessels = Vessel::where('user_id', $user->id)
            ->where(fn($q) => $q->where('zone', '!=', 'SAMPAN')->orWhereNull('zone'))
            ->whereDoesntHave('applicationHas', function ($q) {
                $q->where('status', '!=', 'approved');
            })
            ->with('license')
            ->latest()
            ->get();

        return view('app.PP-PVP.PP_PVP_03.PEMOHON.show', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'certificate',
            'vessels'
        ));
    }

    public function form(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::find($request->query('vessel_id'));

        $vesselZone = $vessel?->zone;

        $formScreen = match ($vesselZone) {
            'A', 'B', 'C', 'C2', 'MPPI', 'SKL' => 'FORM_A',
            'C3' => 'FORM_B',
            default => throw new \RuntimeException('Ralat Berlaku'),
        };

        return view('app.PP-PVP.PP_PVP_03.PEMOHON.form', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'formScreen',
            'vessel'
        ));
    }

    public function shipSuveyorReport(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::find($request->query('vessel_id'));

        $vesselZone = $vessel?->zone;

        return view('app.PP-PVP.PP_PVP_03.PEMOHON.shipSuveyorReport', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'vessel',
            'application'
        ));
    }

    public function declaration(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP-PVP.PP_PVP_03.PEMOHON.declaration', compact(
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',

            'application'
        ));
    }

    public function appeal(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $certificate = PantasCertificate::where('user_id', $user->id)->latest()->first();

        $statusIds = CodeMaster::getApplicationStatusFlowByCode($this->appealFeedback, 'array');

        $applicationLog = ApplicationLog::with('creator.roles')->where('application_id', $applicationId)->whereIn('application_status_id', $statusIds)->latest()->first();

        $officerLog = $applicationLog?->creator?->roles->first();

        return view('app.PP-PVP.PP_PVP_03.PEMOHON.appeal', compact(
            'user',
            'roleName',
            'applicationTypeId',
            'applicationType',
            'moduleName',
            'certificate',
            'applicationLog',
            'officerLog',
            'application'
        ));
    }

    public function store(Request $request)
    {

        $user = auth()->user();
        $userId = $user->id;

        $currentForm = $request->input('current_form');
        $allowedForms = ['formA', 'formB', 'RAYUAN', 'SHIP_SURVEYOR'];
        if (!in_array($currentForm, $allowedForms, true)) {
            abort(422, 'Tab tidak sah.');
        }

        // Validation map
        $rules = [
            'formA' => [

                'owner_name' => ['nullable', 'string', 'max:255'],
                'owner_identifier' => ['nullable', 'string', 'max:100'],
                'doc_fisher_card_zon_b' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'doc_declaration' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'doc_company_reg_sdn' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'doc_form_49' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'doc_form_24' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'doc_form_44' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'doc_business_reg_ent' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'declaration' => ['accepted'],

            ],
            'formB' => [
                'orig_area' => ['nullable', 'string', 'max:255'],
                'orig_species' => ['nullable', 'string', 'max:255'],

                'new_catch_area' => ['required', 'string', 'max:255'],
                'new_species' => ['required', 'string', 'max:255'],

                'doc_show_cause' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'doc_supporting' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            ],
            'RAYUAN' => [
                'application_id' => ['required'],
                'remarks' => ['required', 'string', 'max:5000'],
                'file_descriptions' => ['array'],
                'file_descriptions.*' => ['nullable', 'string', 'max:255'],
                'attachments' => ['array'],
                'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'], // 5MB
            ],
            'SHIP_SURVEYOR' => [
                'report_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            ],

        ];
        $messages = [
            'file_description.*.required_with' => 'Keterangan dokumen diperlukan untuk setiap fail yang dimuat naik.',
            'application_id.required' => 'Rujukan permohonan diperlukan.',
            'remarks.required' => 'Ulasan diperlukan.',
            'file_descriptions.*.max' => 'Keterangan dokumen melebihi 255 aksara.',
            'attachments.*.mimes' => 'Format lampiran tidak sah (hanya PDF/JPG/PNG).',
            'attachments.*.max' => 'Saiz lampiran melebihi 5MB.',
        ];

        $validated = $request->validate($rules[$currentForm], $messages);

        $vesselId = $request->input('vessel_id');

        $vessel = Vessel::where('id', $vesselId)->latest('created_at')->first();

        DB::beginTransaction();
        try {
            switch ($currentForm) {
                // -------------------- FORMS A --------------------

                case 'formA': {

                        // 1) Resolve app type & status (as per your current pattern)
                        $applicationTypeId = CodeMaster::where('code', 'PP-PVP-03-A')->value('id');
                        if (!$applicationTypeId) {
                            throw new \RuntimeException('Ralat Berlaku (jenis permohonan).');
                        }

                        $statusObj = CodeMaster::getApplicationStatusFlowByCode('1', 'single');
                        if (!$statusObj || !$statusObj->id) {
                            throw new \RuntimeException('Ralat Berlaku (status).');
                        }

                        // 2) Create the application
                        $application = $this->createApplication(
                            $userId,
                            $vessel->id,
                            $applicationTypeId,
                            $statusObj->id
                        );

                        // 4) Handle all FormA uploads based on your validation map
                        //    Keys below must match the validated field names.
                        $fileFields = [
                            'doc_fisher_card_zon_b' => 'Kad Pendaftaran Nelayan',
                            'doc_declaration' => 'Pengisytiharan Pendaratan (C2)',
                            'doc_company_reg_sdn' => 'Dokumen Pendaftaran Syarikat',
                            'doc_form_49' => 'Borang 49 (Maklumat Pengarah)',
                            'doc_form_24' => 'Borang 24 (Pemegang Saham)',
                            'doc_form_44' => 'Borang 44 (Alamat Berdaftar)',
                            'doc_business_reg_ent' => 'Dokumen Pendaftaran Perniagaan',
                        ];

                        foreach ($fileFields as $field => $label) {
                            if ($request->hasFile($field)) {
                                // Store under a per-application folder to keep things tidy
                                [$storedPath, $originalName] = $this->storeUpload(
                                    $request->file($field),
                                    "application/documents/",
                                    $field
                                );

                                $this->createDocument(
                                    $application->id,
                                    $label,
                                    $storedPath
                                );
                            }
                        }
                        $statusCode = '1';
                        break;
                    }

                    // -------------------- FORM B --------------------
                case 'formB': {

                        // 1) Resolve app type & status
                        $applicationTypeId = CodeMaster::where('code', 'PP-PVP-03-B')->value('id'); // <- formB code
                        if (!$applicationTypeId) {
                            throw new \RuntimeException('Ralat Berlaku (jenis permohonan).');
                        }

                        $statusObj = CodeMaster::getApplicationStatusFlowByCode('1', 'single');
                        if (!$statusObj || !$statusObj->id) {
                            throw new \RuntimeException('Ralat Berlaku (status).');
                        }

                        // 2) Create the application
                        $application = $this->createApplication(
                            $userId,
                            $vessel->id,
                            $applicationTypeId,
                            $statusObj->id
                        );

                        // 3) Save meta (ATF + declaration if you track it)
                        if (method_exists($this, 'saveApplicationMeta')) {
                            $this->saveApplicationMeta($application->id, [
                                'orig_area' => $request->input('orig_area'),
                                'orig_species' => $request->input('orig_species'),
                                'new_catch_area' => $request->input('new_catch_area'),
                                'new_species' => $request->input('new_species'),
                                'declaration' => $request->boolean('declaration'),
                            ]);
                        }

                        $fileFields = [
                            'doc_show_cause' => 'Surat Tunjuk Sebab',
                            'doc_supporting' => 'Dokumen Sokongan',
                        ];

                        foreach ($fileFields as $field => $label) {
                            if ($request->hasFile($field)) {
                                // Save the file
                                [$storedPath, $clientName, $disk] = $this->storeUpload(
                                    $request->file($field),
                                    "application/documents/{$application->id}",
                                    $field
                                );

                                $this->createDocument(
                                    $application->id,
                                    $label,
                                    $storedPath
                                );
                            }
                        }

                        PP_PVP_Application::updateOrCreate(
                            ['application_id' => $application->id],
                            [
                                'new_catch_area' => $request->input('new_catch_area'),
                                'new_species' => $request->input('new_species'),
                                'created_by' => $userId,
                                'updated_by' => $userId,
                            ]
                        );

                        $statusCode = '1';

                        break;
                    }
                case 'SHIP_SURVEYOR': {

                        $applicationId = $request->query('application_id');
                        $application = Application::findOrFail($applicationId);

                        if ($request->hasFile('report_file')) {
                            [$storedPath, $originalName] = $this->storeUpload($request->file('report_file'), 'application/documents', 'ship_report');
                            $this->createDocument($application->id, 'Laporan Pemeriksa Kapal', $storedPath);
                        }

                        // Status code 54
                        $statusObj = CodeMaster::getApplicationStatusFlowByCode('54', 'single');
                        if (!$statusObj || !$statusObj->id) {
                            throw new \RuntimeException('Ralat Berlaku (status).');
                        }

                        $application->update([
                            'application_status_id' => $statusObj->id,
                            'updated_by' => $userId,
                        ]);

                        $this->createApplicationLog(
                            application: $application->id,
                            applicationStatusId: $statusObj->id,
                            remarks: null,
                            reviewStatus: null,
                        );
                        break;
                    }

                    // -------------------- RAYUAN --------------------
                case 'RAYUAN': {

                        $applicationId = $request->query('application_id');
                        $application = Application::findOrFail($applicationId);
                        $vessel = $application->vessel;

                        // Upload attachments (each => its own document row)
                        $descs = $validated['file_descriptions'] ?? [];
                        $files = $request->file('attachments', []);
                        foreach ($files as $idx => $file) {
                            if (!$file)
                                continue;
                            [$storedPath, $originalName] = $this->storeUpload($file, 'application/documents', 'document');
                            $displayName = isset($descs[$idx]) && trim($descs[$idx]) !== '' ? $descs[$idx] : $originalName;
                            $this->createDocument($application->id, $displayName, $storedPath);
                        }

                        // Sarawak (code 13) => status 23, else 25
                        $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

                        switch ($vessel->zone) {
                            case 'A':
                            case 'B':
                            case 'C':
                            case 'C2':
                            case 'SKL':
                            case 'MPPI':
                                $statusCode = $vessel->state === $sarawakId ? '23' : '103';
                                break;
                            default: //C3
                                $statusCode = '60';
                        }
                    }

                    $statusObj = CodeMaster::getApplicationStatusFlowByCode($statusCode, 'single');
                    if (!$statusObj || !$statusObj->id) {
                        throw new \RuntimeException('Kod status tidak sah.');
                    }

                    $application->update([
                        'application_status_id' => $statusObj->id,
                        'status' => 'appeal',
                        'updated_by' => $userId,
                    ]);

                    $this->createApplicationLog(
                        application: $application->id,
                        applicationStatusId: $statusObj->id,
                        remarks: $validated['remarks'],
                        reviewStatus: null,
                    );
                    break;
            }

            DB::commit();
            return to_route('PP-PVP-03.PEMOHON.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

    /* ==================== Helpers ==================== */

    private function createApplication($userId, $vesselId, $typeId, $statusId): Application
    {
        return Application::create([
            'user_id' => $userId,
            'vessel_id' => $vesselId,
            'application_type_id' => $typeId,
            'application_status_id' => $statusId,
            'status' => 'pending',
            'updated_by' => $userId,
        ]);
    }

    private function storeUpload(UploadedFile $file, string $dir, string $fallbackBase = 'document', string $disk = 'public'): array
    {
        $original = $file->getClientOriginalName();
        $base = Str::slug(pathinfo($original, PATHINFO_FILENAME)) ?: Str::slug($fallbackBase);
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');

        $filename = sprintf('%s_%s_%s.%s', $base, now()->format('Ymd_His'), Str::random(6), $ext);
        $storedPath = $file->storeAs($dir, $filename, $disk);

        // Return [stored_path, client_original_name, disk] to match the caller
        return [$storedPath, $original, $disk];
    }

    private function createDocument($applicationId, $displayName, $storedPath): void
    {
        ApplicationDocument::create([
            'application_id' => $applicationId,
            'name' => $displayName,
            'path' => $storedPath,
        ]);
    }
}
