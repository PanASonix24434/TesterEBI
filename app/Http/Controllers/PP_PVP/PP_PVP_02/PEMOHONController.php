<?php

namespace App\Http\Controllers\PP_PVP\PP_PVP_02;

use App\Http\Controllers\Controller;
use App\Models\PantasCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Support\{CreatesApplicationLog, HasStatusBadge};
use App\Models\{Application, ApplicationDocument, ApplicationLicense, CodeMaster, Vessel, ApplicationLog, PP_PVP_Application};
use Illuminate\Http\UploadedFile;

class PEMOHONController extends Controller
{

    use CreatesApplicationLog, HasStatusBadge;

    protected $applicationType = 'PP-PVP-02';

    protected $negativeFeedback = ['3', '8', '12', '17', '19', '20', '22', '24', '26', '28', '30', '32', '34', '36', '38', '40', '42', '44', '46', '48', '50', '52', '55', '57', '59', '61', '63', '65', '67', '69', '71', '73', '75', '77', '79', '81', '83', '86'];

    protected $positiveFeedback = ['1', '2', '4', '5', '6', '10', '11', '13', '14', '15', '16', '18', '21', '23', '25', '27', '29', '31', '33', '35', '37', '39', '41', '43', '45', '47', '49', '51', '53', '54', '56', '58', '60', '62', '64', '66', '68', '70', '72', '74', '78', '80', '82', '84', '85', '87', '88', '89'];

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

        $applicationTypeCode = ['PP-PVP-02-A', 'PP-PVP-02-B', 'PP-PVP-02-C', 'PP-PVP-02-D'];

        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode)->pluck('id');;

        $applications = Application::query()
            ->whereIn('application_type_id', $applicationType)
            ->where('user_id', $user->id)
            ->whereHas('vessel', fn($q) => $q->where('zone', '!=', 'SAMPAN'))
            ->with(['vessel', 'status_application', 'pin'])
            ->latest()
            ->get();

        $sets = [
            'appeal' => $appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        $generalApplicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

        return view('app.PP-PVP.PP_PVP_02.PEMOHON.index', compact(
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

        $vessels = Vessel::where('user_id', $user->id)
            ->where(fn($q) => $q->where('zone', '!=', 'SAMPAN')->orWhereNull('zone'))
            ->whereDoesntHave('applicationHas', function ($q) {
                $q->where('status', '!=', 'approved');
            })
            ->where('is_active', '1')
            ->with('license')
            ->latest()
            ->get();

            

        return view('app.PP-PVP.PP_PVP_02.PEMOHON.show', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',

            'vessels',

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
            'A' => 'FORM_A',
            'B' => 'FORM_B',
            'C2', 'C', 'MPPI', 'SKL' => 'FORM_C',
            'C3' => 'FORM_D',
            default => throw new \RuntimeException('Ralat Berlaku'),
        };

        $certificate = PantasCertificate::where('user_id', $user->id)->latest()->first();

        return view('app.PP-PVP.PP_PVP_02.PEMOHON.form', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'formScreen',
            'vessel',
            'certificate'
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

        return view('app.PP-PVP.PP_PVP_02.PEMOHON.shipSuveyorReport', compact(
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

        return view('app.PP-PVP.PP_PVP_02.PEMOHON.declaration', compact(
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

        return view('app.PP-PVP.PP_PVP_02.PEMOHON.appeal', compact(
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

    // public function store(Request $request)
    // {

    //     $applicationId = $request->query('application_id');
    //     $vesselId = $request->input('vessel_id');
    //     $vessel = Vessel::where('id', $vesselId)->latest('created_at')->first();
    //     $application = Application::where('id', $applicationId)->latest('created_at')->first();

    //     $user = auth()->user();
    //     $userId = $user->id;

    //     $currentForm = $request->input('current_form');
    //     $allowedForms = ['formA', 'formB', 'formC', 'formD', 'SHIP_SURVEYOR', 'RAYUAN', 'formDeclaration'];
    //     if (!in_array($currentForm, $allowedForms, true)) {
    //         abort(422, 'Tab tidak sah.');
    //     }

    //     // Validation map
    //     $rules = [
    //         'formA' => [
    //             'perakuan' => ['required', 'string', 'max:100'],
    //             'pemeriksaan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
    //         ],
    //         'formB' => [
    //             'perakuan' => ['required', 'string', 'max:100'],
    //             'pemeriksaan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
    //         ],
    //         'formC' => [
    //             'perakuan' => ['required', 'string', 'max:100'],
    //             'pemeriksaan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
    //         ],
    //         'formD' => [
    //             'perakuan' => ['required', ' '],
    //             'pemeriksaan' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'], // 10MB
    //             'kawasan_tangkapan' => ['required', 'string', 'max:100'],
    //             'spesies_ikan' => ['required', 'string', 'max:100'],
    //             'file_description' => ['array'],
    //             'file_description.*' => ['required_with:dokumen_sokongan.*', 'string', 'max:255'],
    //             'dokumen_sokongan' => ['array'],
    //             'dokumen_sokongan.*' => ['required_with:file_description.*', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'], // 5MB
    //         ],
    //         'SHIP_SURVEYOR' => [
    //             'report_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
    //         ],
    //         'RAYUAN' => [
    //             'application_id' => ['required'],
    //             'remarks' => ['required', 'string', 'max:5000'],
    //             'file_descriptions' => ['array'],
    //             'file_descriptions.*' => ['nullable', 'string', 'max:255'],
    //             'attachments' => ['array'],
    //             'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // 5MB
    //         ],
    //         'formDeclaration' => [],
    //     ];
    //     $messages = [
    //         'perakuan.required' => 'Perakuan diperlukan.',
    //         'pemeriksaan.required' => 'Fail pemeriksaan kesihatan diperlukan.',
    //         'kawasan_tangkapan.required' => 'Kawasan tangkapan diperlukan.',
    //         'spesies_ikan.required' => 'Spesies ikan diperlukan.',
    //         'file_description.*.required_with' => 'Keterangan dokumen diperlukan untuk setiap fail yang dimuat naik.',
    //         'dokumen_sokongan.*.required_with' => 'Fail dokumen diperlukan apabila keterangan diberikan.',
    //         'application_id.required' => 'Rujukan permohonan diperlukan.',
    //         'remarks.required' => 'Ulasan diperlukan.',
    //         'file_descriptions.*.max' => 'Keterangan dokumen melebihi 255 aksara.',
    //         'attachments.*.mimes' => 'Format lampiran tidak sah (hanya PDF/JPG/PNG).',
    //         'attachments.*.max' => 'Saiz lampiran melebihi 5MB.',
    //     ];

    //     $validated = $request->validate($rules[$currentForm], $messages);

    //     DB::beginTransaction();
    //     try {
    //         switch ($currentForm) {
    //             // -------------------- FORMS A–C --------------------
    //             case 'formA':
    //             case 'formB':
    //             case 'formC': {

    //                     $applicationType = CodeMaster::where('code', 'PP-PVP-02-A');
    //                     if (!$applicationType) {
    //                         throw new \RuntimeException('Ralat Berlaku (jenis permohonan).');
    //                     }

    //                     // Status code 1 for A–C
    //                     $applicationStatus = CodeMaster::getApplicationStatusFlowByCode('1', 'single');
    //                     if (!$applicationStatus || !$applicationStatus->id) {
    //                         throw new \RuntimeException('Ralat Berlaku (status).');
    //                     }

    //                     $application = $this->createApplication(
    //                         $userId,
    //                         $vessel->id,
    //                         $applicationType->id,
    //                         $applicationStatus->id
    //                     );

    //                     if ($request->hasFile('pemeriksaan')) {
    //                         [$storedPath, $originalName] = $this->storeUpload($request->file('pemeriksaan'), 'application/documents', 'pemeriksaan');
    //                         $this->createDocument($application->id, $originalName, $storedPath);
    //                     }

    //                     PP_PVP_Application::updateOrCreate(
    //                         ['application_id' => $application->id],
    //                         [
    //                             'health_declaration' => $request->input('perakuan'),
    //                             'atf_area' => null,
    //                             'atf_species' => null,
    //                             'created_by' => $userId,
    //                             'updated_by' => $userId,
    //                         ]
    //                     );

    //                     break;
    //                 }

    //                 // -------------------- FORM D --------------------
    //             case 'formD': {

    //                     $applicationTypeId = CodeMaster::where('code', 'PP-PVP-02-A')->value('id'); // change if needed
    //                     if (!$applicationTypeId) {
    //                         throw new \RuntimeException('Ralat Berlaku (jenis permohonan).');
    //                     }

    //                     // Status code 1
    //                     $statusObj = CodeMaster::getApplicationStatusFlowByCode('1', 'single');
    //                     if (!$statusObj || !$statusObj->id) {
    //                         throw new \RuntimeException('Ralat Berlaku (status).');
    //                     }

    //                     $application = $this->createApplication(
    //                         $userId,
    //                         $vessel->id,
    //                         $applicationTypeId,
    //                         $statusObj->id
    //                     );

    //                     // Required pemeriksaan (display name: human-friendly)
    //                     [$pemeriksaanPath, $pemeriksaanOriginal] = $this->storeUpload(
    //                         $request->file('pemeriksaan'),
    //                         'application/documents',
    //                         'pemeriksaan'
    //                     );
    //                     $this->createDocument($application->id, 'Laporan Pemeriksaan Kesihatan Nelayan', $pemeriksaanPath);

    //                     // Supporting docs: description as stored name
    //                     $descs = $request->input('file_description', []);
    //                     $docs = $request->file('dokumen_sokongan', []);
    //                     if (is_array($docs)) {
    //                         foreach ($docs as $i => $doc) {
    //                             if (!$doc)
    //                                 continue;
    //                             [$path, $original] = $this->storeUpload($doc, 'application/documents', 'dokumen');
    //                             $name = trim($descs[$i] ?? '') !== '' ? $descs[$i] : $original;
    //                             $this->createDocument($application->id, $name, $path);
    //                         }
    //                     }

    //                     PP_PVP_Application::updateOrCreate(
    //                         ['application_id' => $application->id],
    //                         [
    //                             'health_declaration' => $request->input('perakuan'),
    //                             'atf_area' => $request->input('kawasan_tangkapan'),
    //                             'atf_species' => $request->input('spesies_ikan'),
    //                             'created_by' => $userId,
    //                             'updated_by' => $userId,
    //                         ]
    //                     );

    //                     $finalReviewStatus = null;

    //                     break;
    //                 }

    //                 // -------------------- SHIP SURVEYOR REPORT --------------------
    //             case 'SHIP_SURVEYOR': {

    //                     if ($request->hasFile('report_file')) {
    //                         [$storedPath, $originalName] = $this->storeUpload($request->file('report_file'), 'application/documents', 'ship_report');
    //                         $this->createDocument($application->id, 'Laporan Pemeriksa Kapal', $storedPath);
    //                     }

    //                     // Status code 54
    //                     $statusObj = CodeMaster::getApplicationStatusFlowByCode('54', 'single');
    //                     if (!$statusObj || !$statusObj->id) {
    //                         throw new \RuntimeException('Ralat Berlaku (status).');
    //                     }

    //                     $application->update([
    //                         'application_status_id' => $statusObj->id,
    //                         'updated_by' => $userId,
    //                     ]);

    //                     $finalReviewStatus = null;

    //                     break;
    //                 }

    //                 // -------------------- ATF Declaration --------------------
    //             case 'formDeclaration': {

    //                     $applicationStatus = CodeMaster::getApplicationStatusFlowByCode('89', 'single');

    //                     if (!$applicationStatus || !$applicationStatus->id) {
    //                         throw new \RuntimeException('Ralat Berlaku (status).');
    //                     }

    //                     $application->update([
    //                         'application_status_id' => $applicationStatus->id,
    //                         'updated_by' => $userId,
    //                     ]);

    //                     $finalremarks = 'Perakuan telah dilakukan';

    //                     $finalReviewStatus = null;

    //                     break;
    //                 }

    //                 // -------------------- RAYUAN --------------------
    //             case 'RAYUAN': {

    //                     // Upload attachments (each => its own document row)
    //                     $descs = $validated['file_descriptions'] ?? [];
    //                     $files = $request->file('attachments', []);
    //                     foreach ($files as $idx => $file) {
    //                         if (!$file)
    //                             continue;
    //                         [$storedPath, $originalName] = $this->storeUpload($file, 'application/documents', 'document');
    //                         $displayName = isset($descs[$idx]) && trim($descs[$idx]) !== '' ? $descs[$idx] : $originalName;
    //                         $this->createDocument($application->id, $displayName, $storedPath);
    //                     }

    //                     // Sarawak (code 13) => status 23, else 25
    //                     $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

    //                     $statusCode = (isset($vessel->state_id) && $vessel->state_id === $sarawakId) ? '23' : '25';

    //                     switch ($vessel->zone) {
    //                         case 'A':
    //                             $statusCode = $vessel->state === $sarawakId ? '23' : '25';
    //                             break;
    //                         case 'B':
    //                         case 'C':
    //                         case 'C2':
    //                         case 'SKL':
    //                         case 'MPPI':
    //                             $statusCode = $vessel->state === $sarawakId ? '23' : '58';
    //                             break;
    //                         default: //C3
    //                             $statusCode = '60';
    //                     }

    //                     $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($statusCode, 'single');
    //                     if (!$applicationStatus || !$applicationStatus->id) {
    //                         throw new \RuntimeException('Kod status tidak sah.');
    //                     }

    //                     $application->update([
    //                         'application_status_id' => $applicationStatus->id,
    //                         'is_appeal' => true,
    //                         'updated_by' => $userId,
    //                     ]);

    //                     break;
    //                 }
    //         }

    //         $this->createApplicationLog(
    //             application: $application->id,
    //             applicationStatusId: $applicationStatus->id,
    //             remarks: $validated['remarks'] ?? $finalremarks,
    //             reviewStatus: $finalReviewStatus ?? null,
    //         );

    //         DB::commit();
    //         return to_route('PP-PVP-02.PEMOHON.INDEX')->with('success', 'Berjaya disimpan.');
    //     } catch (\Throwable $e) {
    //         DB::rollBack();
    //         return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
    //     }
    // }

    public function store(Request $request)
    {
        $applicationId = $request->query('application_id');
        $vesselId      = $request->input('vessel_id');

        $userId = auth()->id();

        $currentForm  = $request->input('current_form');
        $allowedForms = ['formA', 'formB', 'formC', 'formD', 'SHIP_SURVEYOR', 'RAYUAN', 'formDeclaration'];

        if (!in_array($currentForm, $allowedForms, true)) {
            abort(422, 'Tab tidak sah.');
        }

        // Load models properly
        $vessel      = Vessel::findOrFail($vesselId);
        $application = $applicationId ? Application::findOrFail($applicationId) : null;

        // -------- Validation rules --------
        $commonABC = [
            'perakuan'    => ['required', 'string', 'max:100'],
            'pemeriksaan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
        ];

        $rules = [
            'formA' => $commonABC,
            'formB' => $commonABC,
            'formC' => $commonABC,

            'formD' => [
                'perakuan'          => ['required', 'string', 'max:100'],
                'pemeriksaan'       => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'kawasan_tangkapan' => ['required', 'string', 'max:100'],
                'spesies_ikan'      => ['required', 'string', 'max:100'],
                'file_description'  => ['array'],
                'file_description.*' => ['required_with:dokumen_sokongan.*', 'string', 'max:255'],
                'dokumen_sokongan'  => ['array'],
                'dokumen_sokongan.*' => ['required_with:file_description.*', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            ],

            'SHIP_SURVEYOR' => [
                'report_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            ],

            'RAYUAN' => [
                'application_id'    => ['required'],
                'remarks'           => ['required', 'string', 'max:5000'],
                'file_descriptions' => ['array'],
                'file_descriptions.*' => ['nullable', 'string', 'max:255'],
                'attachments'       => ['array'],
                'attachments.*'     => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            ],

            'formDeclaration' => [],
        ];

        $messages = [
            'perakuan.required' => 'Perakuan diperlukan.',
            'pemeriksaan.required' => 'Fail pemeriksaan kesihatan diperlukan.',
            'kawasan_tangkapan.required' => 'Kawasan tangkapan diperlukan.',
            'spesies_ikan.required' => 'Spesies ikan diperlukan.',
            'file_description.*.required_with' => 'Keterangan dokumen diperlukan untuk setiap fail yang dimuat naik.',
            'dokumen_sokongan.*.required_with' => 'Fail dokumen diperlukan apabila keterangan diberikan.',
            'application_id.required' => 'Rujukan permohonan diperlukan.',
            'remarks.required' => 'Ulasan diperlukan.',
            'file_descriptions.*.max' => 'Keterangan dokumen melebihi 255 aksara.',
            'attachments.*.mimes' => 'Format lampiran tidak sah (hanya PDF/JPG/PNG).',
            'attachments.*.max' => 'Saiz lampiran melebihi 5MB.',
        ];

        $validated = $request->validate($rules[$currentForm], $messages);

        DB::beginTransaction();

        try {
            // defaults for logging
            $finalRemarks      = $validated['remarks'] ?? null;
            $finalReviewStatus = null;
            $applicationStatus = null;

            // helper: create new application with status code
            $createNewApplication = function (string $typeCode, string $statusCode) use ($userId, $vessel) {
                $typeId = CodeMaster::where('code', $typeCode)->value('id');
                if (!$typeId) throw new \RuntimeException('Ralat Berlaku (jenis permohonan).');

                $status = CodeMaster::getApplicationStatusFlowByCode($statusCode, 'single');
                if (!$status?->id) throw new \RuntimeException('Ralat Berlaku (status).');

                return [$this->createApplication($userId, $vessel->id, $typeId, $status->id), $status];
            };

            switch ($currentForm) {

                // -------- FORMS A–C --------
                case 'formA':
                case 'formB':
                case 'formC': {
                        [$application, $applicationStatus] = $createNewApplication('PP-PVP-02-A', '1');

                        if ($request->hasFile('pemeriksaan')) {
                            [$path, $original] = $this->storeUpload(
                                $request->file('pemeriksaan'),
                                'application/documents',
                                'pemeriksaan'
                            );
                            $this->createDocument($application->id, $original, $path);
                        }

                        PP_PVP_Application::updateOrCreate(
                            ['application_id' => $application->id],
                            [
                                'health_declaration' => $validated['perakuan'],
                                'atf_area'           => null,
                                'atf_species'        => null,
                                'created_by'         => $userId,
                                'updated_by'         => $userId,
                            ]
                        );

                        $finalReviewStatus = ApplicationLog::ACT_PERMOHONAN_BARU;

                        break;
                    }

                    // -------- FORM D --------
                case 'formD': {
                        [$application, $applicationStatus] = $createNewApplication('PP-PVP-02-A', '1');

                        [$pemeriksaanPath] = $this->storeUpload(
                            $request->file('pemeriksaan'),
                            'application/documents',
                            'pemeriksaan'
                        );
                        $this->createDocument(
                            $application->id,
                            'Laporan Pemeriksaan Kesihatan Nelayan',
                            $pemeriksaanPath
                        );

                        $descs = $validated['file_description'] ?? [];
                        $docs  = $request->file('dokumen_sokongan', []);

                        foreach ((array) $docs as $i => $doc) {
                            if (!$doc) continue;
                            [$path, $original] = $this->storeUpload($doc, 'application/documents', 'dokumen');
                            $name = trim($descs[$i] ?? '') ?: $original;
                            $this->createDocument($application->id, $name, $path);
                        }

                        PP_PVP_Application::updateOrCreate(
                            ['application_id' => $application->id],
                            [
                                'health_declaration' => $validated['perakuan'],
                                'atf_area'           => $validated['kawasan_tangkapan'],
                                'atf_species'        => $validated['spesies_ikan'],
                                'created_by'         => $userId,
                                'updated_by'         => $userId,
                            ]
                        );

                        $finalReviewStatus = 'Permohonan Baru';

                        break;
                    }

                    // -------- SHIP SURVEYOR --------
                case 'SHIP_SURVEYOR': {

                        if ($request->hasFile('report_file')) {
                            [$path] = $this->storeUpload(
                                $request->file('report_file'),
                                'application/documents',
                                'ship_report'
                            );
                            $this->createDocument($application->id, 'Laporan Pemeriksa Kapal', $path);
                        }

                        $applicationStatus = CodeMaster::getApplicationStatusFlowByCode('54', 'single');
                        if (!$applicationStatus?->id) throw new \RuntimeException('Ralat Berlaku (status).');

                        $application->update([
                            'application_status_id' => $applicationStatus->id,
                            'updated_by'            => $userId,
                        ]);

                        break;
                    }

                    // -------- DECLARATION --------
                case 'formDeclaration': {

                        $applicationStatus = CodeMaster::getApplicationStatusFlowByCode('89', 'single');
                        if (!$applicationStatus?->id) throw new \RuntimeException('Ralat Berlaku (status).');

                        $application->update([
                            'application_status_id' => $applicationStatus->id,
                            'updated_by'            => $userId,
                        ]);

                        $finalRemarks = $finalRemarks ?? 'Perakuan telah dilakukan';

                        break;
                    }

                    // -------- RAYUAN --------
                case 'RAYUAN': {

                        $descs = $validated['file_descriptions'] ?? [];
                        $files = $request->file('attachments', []);

                        foreach ((array) $files as $idx => $file) {
                            if (!$file) continue;
                            [$path, $original] = $this->storeUpload($file, 'application/documents', 'document');
                            $display = trim($descs[$idx] ?? '') ?: $original;
                            $this->createDocument($application->id, $display, $path);
                        }

                        $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

                        $isSarawak = isset($vessel->state_id) && (int)$vessel->state_id === (int)$sarawakId;

                        $statusCode = match ($vessel->zone) {
                            'A' => $isSarawak ? '23' : '25',
                            'B', 'C', 'C2', 'SKL', 'MPPI' => $isSarawak ? '23' : '58',
                            default => '60',
                        };

                        $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($statusCode, 'single');
                        if (!$applicationStatus?->id) throw new \RuntimeException('Kod status tidak sah.');

                        $application->update([
                            'application_status_id' => $applicationStatus->id,
                            'is_appeal'             => true,
                            'updated_by'            => $userId,
                        ]);

                        break;
                    }
            }

            // -------- Centralized logging --------
            if (!$applicationStatus?->id) {
                throw new \RuntimeException('Status tidak ditetapkan untuk log.');
            }

            $this->createApplicationLog(
                application: $application->id,
                applicationStatusId: $applicationStatus->id,
                remarks: $finalRemarks,
                reviewStatus: $finalReviewStatus
            );

            DB::commit();
            return to_route('PP-PVP-02.PEMOHON.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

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

    private function storeUpload(UploadedFile $file, string $dir, string $fallbackBase = 'document'): array
    {
        $original = $file->getClientOriginalName();
        $base = Str::slug(pathinfo($original, PATHINFO_FILENAME)) ?: $fallbackBase;
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = sprintf('%s_%s_%s.%s', $base, now()->format('Ymd_His'), Str::random(6), $ext);

        $storedPath = $file->storeAs($dir, $filename, 'public');
        return [$storedPath, $original];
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
