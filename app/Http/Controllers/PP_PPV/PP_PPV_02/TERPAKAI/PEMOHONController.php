<?php

namespace App\Http\Controllers\PP_PPV\PP_PPV_02\TERPAKAI;

use App\Http\Controllers\Controller;
use App\Models\PantasCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Support\{CreatesApplicationLog, HasStatusBadge};
use App\Models\{Application, ApplicationDocument, Codemaster, Vessel, ApplicationLog, Procurement, PP_PPV_Application, SLP};
use Illuminate\Http\UploadedFile;

class PEMOHONController extends Controller
{

    use CreatesApplicationLog, HasStatusBadge;

    protected $applicationType = 'PP-PPV-02';

    protected $negativeFeedback = ['3', '8', '12', '17', '19', '20', '22', '24', '26', '28', '30', '32', '34', '36', '38', '40', '42', '44', '46', '48', '50', '52', '55', '57', '59', '61', '63', '65', '67', '69', '71', '73', '75', '77', '79', '81', '83', '86'];

    protected $positiveFeedback = ['1', '2', '4', '5', '6', '10', '11', '13', '14', '15', '16', '18', '21', '23', '25', '27', '29', '31', '33', '35', '37', '39', '41', '43', '45', '47', '49', '51', '53', '54', '56', '58', '60', '62', '64', '66', '68', '70', '72', '74', '78', '80', '82', '84', '85', '87', '88', '89', '103', '53', '113', '121', '122', '123', '124', '133', '140', '147'];

    protected $appealFeedback = ['9'];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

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

        $applicationTypeCode = ['PP-PPV-02-C', 'PP-PPV-02-D'];

        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode)->pluck('id');;

        $applications = Application::query()
            ->whereIn('application_type_id', $applicationType)
            ->where('user_id', $user->id)
            ->with(['vessel', 'status_application', 'procurement'])
            ->latest()
            ->get();

        $sets = [
            'appeal' => $appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        $generalApplicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.index', compact(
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

    public function declaration(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.declaration', compact(
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',

            'application'
        ));
    }

    public function show()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $procurements = Procurement::with('application', 'applicationHas')
            ->where('zone', 'C3')
            ->whereDoesntHave('applicationHas')
            ->whereHas('application', function ($q) use ($user) {
                $q->where('status', 'approved')
                    ->where('user_id', $user->id);   // adjust column if different
            })
            ->get();

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.show', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'procurements'
        ));
    }

    public function form(Request $request)
    {

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $procurement = Procurement::find($request->query('procurement_id'));

        $procurementCode = $procurement->procurementTypeCodemaster->code;

        $formScreen = match ($procurementCode) {
            'TDN' => 'TDN',
            'TLN' => 'TLN',
            default => throw new \RuntimeException('Ralat Berlaku'),
        };

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.form', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'formScreen',
            'procurement'

        ));
    }

    public function upload_document(Request $request)
    {

        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.upload_document', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application'

        ));
    }

    public function registration_no_approval(Request $request)
    {

        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $vessel = $application->vessel;

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.registration_no_approval', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'vessel'
        ));
    }

    public function inspection_set_100(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::find($request->query('vessel_id'));

        $vesselZone = $vessel?->zone;

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.inspection_set_100', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'vessel',
            'application'
        ));
    }

    public function inspection_set_date(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::find($request->query('vessel_id'));

        $vesselZone = $vessel?->zone;

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.inspection_set_date', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'vessel',
            'application'
        ));
    }

    public function shipSuveyorReport(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::find($request->query('vessel_id'));

        $vesselZone = $vessel?->zone;

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.shipSuveyorReport', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'vessel',
            'application'
        ));
    }

    public function activityForm(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::find($request->query('vessel_id'));

        $vesselZone = $vessel?->zone;

        return view('app.PP_PPV_02.TERPAKAI.PEMOHON.activityForm', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'vessel',
            'application'
        ));
    }

    public function store(Request $request)
    {

        $user = auth()->user();

        $currentForm = $request->input('current_form');

        $allowedForms = ['TDN_TLN', 'SHIP_SURVEYOR', 'ACTIVITY_SLP_FORM', 'INSPECTION_100_SET_DATE', 'UPLOAD_DOCUMENT', 'REGISTRATION_NO_APPROVAL', 'INSPECTION_SET_DATE', 'formDeclaration'];
        if (!in_array($currentForm, $allowedForms, true)) {
            abort(422, 'Tab tidak sah.');
        }

        $defaultSuccessMessage = 'Berjaya Simpan';

        // Validation map
        $rules = [
            // Tab: Permohonan Perolehan (TDN_TLN)
            'TDN_TLN' => [
                'ship_surveyor' => ['required'],
                'ga' => ['required', 'file', 'max:10240'],
                'lesen_atf' => ['required', 'file', 'max:10240'],
                'sijil_pendaftaran_vesel' => ['required', 'file', 'max:10240'],
            ],

            // Tab: Ship Surveyor upload
            'SHIP_SURVEYOR' => [
                'report_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            ],

            // Tab: Aktiviti SLP
            'ACTIVITY_SLP_FORM' => [
                'slp_required' => ['required', 'in:0,1'],
                'activity_reason' => ['required_if:slp_required,1', 'string', 'max:500'],
                'from_location' => ['required_if:slp_required,1', 'string', 'max:255'],
                'to_location' => ['required_if:slp_required,1', 'different:from_location', 'string', 'max:255'],
            ],

            // Tab: Tetapan Tarikh Pemeriksaan
            'INSPECTION_100_SET_DATE' => [
                'inspection_date' => ['required'],
                'inspection_time' => ['required'],
                'inspection_place' => ['required'],
            ],

            'INSPECTION_SET_DATE' => [
                'inspection_date' => ['required'],
                'inspection_time' => ['required'],
                'inspection_place' => ['required'],
            ],

            'formDeclaration' => [],

            // Tab: Muat Naik Dokumen Pemeriksaan
            'UPLOAD_DOCUMENT' => [
                'dokumen_jual_beli' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'acm_report' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'ga_plan' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'kru_list' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'Register_vms' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'sijil_asal' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'sijil_pendaftaran_jabatan_laut' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'sijil_imo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'stability_booklet' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'capacity_plan' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'international_tonnage_certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'fishing_safety_certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'oil_pollution_certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'sijil_penghutukan_radas' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'lesen_atf' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'port_clear' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],

                // OPTIONAL
                'dokumen_lain_lain' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            ],

            // Tab: Muat Naik Dokumen Pemeriksaan
            'REGISTRATION_NO_APPROVAL' => [
                'vessel_number_confirmation' => ['required', 'in:0,1'],
            ],
        ];

        $messages = [
            // Generic
            'application_id.required' => 'Rujukan permohonan diperlukan.',
            'remarks.required' => 'Ulasan diperlukan.',

            // TDN_TLN
            'ship_surveyor.required' => 'Nama Ship Surveyor diperlukan.',
            'ga.required' => 'Dokumen GA diperlukan.',
            'lesen_atf.required' => 'Dokumen Lesen/ATF diperlukan.',
            'sijil_pendaftaran_vesel.required' => 'Sijil Pendaftaran Vesel diperlukan.',
            'ga.max' => 'Dokumen GA melebihi had 10MB.',
            'lesen_atf.max' => 'Dokumen Lesen/ATF melebihi had 10MB.',
            'sijil_pendaftaran_vesel.max' => 'Sijil Pendaftaran Vesel melebihi had 10MB.',

            // SHIP_SURVEYOR
            'report_file.required' => 'Laporan Pemeriksaan Vesel diperlukan.',
            'report_file.max' => 'Laporan Pemeriksaan Vesel melebihi had 10MB.',

            // ACTIVITY_SLP_FORM
            'slp_required.in' => 'Sila pilih Ya atau Tidak.',
            'activity_reason.required_if' => 'Tujuan aktiviti diperlukan apabila SLP dipilih.',
            'from_location.required_if' => 'Lokasi asal diperlukan apabila SLP dipilih.',
            'to_location.required_if' => 'Destinasi diperlukan apabila SLP dipilih.',
            'to_location.different' => 'Destinasi tidak boleh sama dengan lokasi asal.',

            // INSPECTION_100_SET_DATE
            'inspection_date.required' => 'Tarikh diperlukan.',
            'inspection_time.required' => 'Masa diperlukan.',
            'inspection_place.required' => 'Lokasi diperlukan.',

            // File validations (semua dokumen upload)
            '*.required' => 'Dokumen ini wajib dimuat naik.',
            '*.file' => 'Dokumen yang dimuat naik tidak sah.',
            '*.mimes' => 'Format fail tidak sah. Sila muat naik fail dalam format PDF/JPG/PNG.',
            '*.max' => 'Saiz fail melebihi 10MB.',
        ];

        DB::beginTransaction();

        try {
            $request->validate($rules[$currentForm], $messages);

            switch ($currentForm) {
                // -------------------- TDN --------------------

                case 'TDN_TLN': {
                        $procurement = Procurement::findOrFail($request->input('procurement_id'));

                        $procurementTypeName = $procurement->procurementTypeCodemaster->name;

                        $applicationTypeCode = $procurementTypeName === 'TDN' ? 'PP-PPV-02-C' : 'PP-PPV-02-D';

                        $applicationTypeId = Codemaster::where('code', $applicationTypeCode)->value('id');

                        $statusObj = CodeMaster::getApplicationStatusFlowByCode('1', 'single');

                        $application = $this->createApplication(
                            $user->id,
                            null,
                            $procurement->id,
                            $applicationTypeId,

                            $statusObj->id,
                            $procurement->entity_id,
                        );

                        $fileFields = [
                            'sijil_pendaftaran_vesel' => 'Sijil Pendaftaran Vesel',
                            'lesen_atf' => 'Lesen Authorization to Fish (ATF)',
                            'ga' => 'General Arrangement (GA)',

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

                case 'SHIP_SURVEYOR': {

                        $applicationId = $request->query('application_id');
                        $application = Application::findOrFail($applicationId);

                        $user = $application->user;

                        if ($request->hasFile('report_file')) {
                            [$storedPath, $originalName] = $this->storeUpload($request->file('report_file'), 'application/documents', 'ship_report');
                            $this->createDocument($application->id, 'Laporan Pemeriksa Kapal', $storedPath);
                        }

                        $statusCode = '122';

                        break;
                    }

                case 'ACTIVITY_SLP_FORM': {

                        $applicationId = $request->query('application_id');
                        $application = Application::findOrFail($applicationId);

                        Slp::updateOrCreate(
                            ['application_id' => $applicationId],
                            [
                                'reason' => $request->input('activity_reason'),
                                'from_location' => $request->input('from_location'),
                                'to_location' => $request->input('to_location'),
                                'is_active' => true,
                                'created_by' => auth()->id(),
                            ]
                        );

                        $statusCode = '122';

                        break;
                    }
                case 'INSPECTION_100_SET_DATE': {

                        $applicationId = $request->query('application_id');
                        $application = Application::findOrFail($applicationId);

                        $application->appointments()->create([
                            'appointment_type' => 'PEMERIKSAAN 100%',
                            'appointment_date' => $request->date('inspection_date'),
                            'appointment_time' => $request->input('inspection_time'),
                            'location' => $request->input('inspection_place'),
                            'created_by' => auth()->id(),
                        ]);

                        $statusCode = '124';

                        break;
                    }

                case 'INSPECTION_SET_DATE': {

                        $applicationId = $request->query('application_id');
                        $application = Application::findOrFail($applicationId);

                        $application->appointments()->create([
                            'appointment_type' => 'PEMERIKSAAN LPI',
                            'appointment_date' => $request->date('inspection_date'),
                            'appointment_time' => $request->input('inspection_time'),
                            'location' => $request->input('inspection_place'),
                            'created_by' => auth()->id(),
                        ]);

                        $statusCode = '4';

                        break;
                    }

                case 'UPLOAD_DOCUMENT': {

                        $applicationId = $request->query('application_id') ?? $request->input('application_id');
                        $application = Application::findOrFail($applicationId);

                        $fileFields = [
                            'dokumen_jual_beli' => 'Dokumen Jual Beli',
                            'acm_report' => 'Laporan Ship Surveyor',
                            'ga_plan' => 'Susunan AM vesel (GA Plan)',
                            'kru_list' => 'Senarai KRU',
                            'Register_vms' => 'Pendaftaran VMS',
                            'sijil_asal' => 'Sijil Pembatalan Vesel Negara Asal',
                            'sijil_pendaftaran_jabatan_laut' => 'Sijil Pendaftaran Jabatan Laut',
                            'sijil_imo' => 'Sijil IMO',
                            'stability_booklet' => 'Stability Booklet',
                            'capacity_plan' => 'Capacity Plan',
                            'international_tonnage_certificate' => 'International Tonnage Certificate',
                            'fishing_safety_certificate' => 'Fishing Vessel & Safety Certificate',
                            'oil_pollution_certificate' => 'Oil Pollution Certificate',
                            'sijil_penghutukan_radas' => 'Sijil Penghutukan Radas',
                            'port_clear' => 'Port Clearance',
                            'lesen_atf' => 'Lesen ATF (mengandungi Port of Registry, Period of Validity, Area of Operation & Target Species)',
                            'dokumen_lain_lain' => 'Dokumen Lain-lain',
                        ];

                        foreach ($fileFields as $field => $label) {
                            if (!$request->hasFile($field)) {
                                continue;
                            }

                            [$storedPath, $originalName] = $this->storeUpload(
                                $request->file($field),
                                "application/{$application->id}/documents/",
                                $field
                            );

                            $this->createDocument(
                                $application->id,
                                $label,
                                $storedPath
                            );
                        }

                        $statusCode = '134';

                        break;
                    }

                case 'REGISTRATION_NO_APPROVAL': {

                        $applicationId = $request->query('application_id');

                        $NewApplication = Application::with(['user', 'vessel'])->findOrFail($applicationId);

                        $application = Application::with(['user', 'vessel'])->findOrFail($applicationId);

                        $NewUser = $NewApplication->user;
                        $NewVessel = $NewApplication->vessel;

                        $NewConfirmation = $request->input('vessel_number_confirmation');

                        $statusCode = $NewConfirmation ? '147' : '148';

                        $NewApplicationTypeId = CodeMaster::where('code', 'PP-LVP-03')
                            ->value('id');

                        if (!$NewApplicationTypeId) {
                            throw new \RuntimeException('Application type for registration change is not configured.');
                        }

                        // Initial status for the *new* application (code '1')
                        $NewInitialStatus = CodeMaster::getApplicationStatusFlowByCode('1', 'single');

                        if ($statusCode === '148') {
                            $test = Application::create([
                                'user_id' => $NewUser->id,
                                'vessel_id' => $NewApplication->vessel_id,
                                'procurement_id' => null,
                                'application_type_id' => $NewApplicationTypeId,
                                'application_status_id' => $NewInitialStatus->id,
                                'entity_id' => $NewVessel?->entity_id,
                                'status' => 'pending',
                                'updated_by' => $NewUser->id,
                            ]);

                            $this->createApplicationLog(
                                application: $NewApplication->id,
                                applicationStatusId: $NewInitialStatus->id,
                                remarks: null,
                                reviewStatus: null,
                            );

                            // keep this name if your controller expects it later
                            $defaultSuccessMessage = 'Permohonan tukar no. pendaftaran berjaya dihantar.';
                        }

                        break;
                    }
                case 'formDeclaration': {

                        $applicationId = $request->query('application_id') ?? $request->input('application_id');
                        $application = Application::findOrFail($applicationId);

                        $statusCode = '89';

                        break;
                    }

                default: {
                        throw new \RuntimeException('Tab tidak sah.');
                    }
            }

            if (!$statusCode) {
                throw new \RuntimeException('Ralat Berlaku (status).');
            }

            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($statusCode, 'single');

            $updateForm = [
                'ACTIVITY_SLP_FORM',
                'SHIP_SURVEYOR',
                'INSPECTION_100_SET_DATE',
                'UPLOAD_DOCUMENT',
                'REGISTRATION_NO_APPROVAL',
                'INSPECTION_SET_DATE',
                'formDeclaration'
            ];

            if (in_array($currentForm, $updateForm)) {
                $application->update([
                    'application_status_id' => $applicationStatus->id,
                    'updated_by'           => auth()->id(),
                ]);
            }

            $this->createApplicationLog(
                application: $application->id,
                applicationStatusId: $applicationStatus->id,
                remarks: null,
                reviewStatus: null,
            );

            DB::commit();
            return to_route('PP-PPV-02.PEMOHON.INDEX')->with('success', $defaultSuccessMessage);
        } catch (\Throwable $e) {

            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

    private function createApplication($userId, $vesselId, $procurementId, $typeId, $statusId, $entityId): Application
    {
        return Application::create([
            'user_id' => $userId,
            'vessel_id' => $vesselId,
            'procurement_id' => $procurementId,
            'application_type_id' => $typeId,
            'application_status_id' => $statusId,
            'entity_id' => $entityId,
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
