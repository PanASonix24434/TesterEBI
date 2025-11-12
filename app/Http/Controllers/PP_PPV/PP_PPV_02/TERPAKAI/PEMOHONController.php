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

    protected $positiveFeedback = ['1', '2', '4', '5', '6', '10', '11', '13', '14', '15', '16', '18', '21', '23', '25', '27', '29', '31', '33', '35', '37', '39', '41', '43', '45', '47', '49', '51', '53', '54', '56', '58', '60', '62', '64', '66', '68', '70', '72', '74', '78', '80', '82', '84', '85', '87', '88', '89', '103', '53', '113', '121', '122', '123', '124'];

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

        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode)->pluck('id');
        ;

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

    // public function declaration(Request $request)
    // {
    //     $applicationId = $request->query('application_id');

    //     $application = Application::findOrFail($applicationId);

    //     $user = Auth::user();
    //     $roleName = $user->roles()->pluck('name')->first();

    //     $applicationTypeCode = $this->applicationType;
    //     $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
    //     $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

    //     $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
    //     $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

    //     return view('app.PP_PPV_02.TERPAKAI.PEMOHON.declaration', compact(
    //         'roleName',
    //         'applicationType',
    //         'applicationTypeId',
    //         'moduleName',

    //         'application'
    //     ));
    // }

    // public function appeal(Request $request)
    // {
    //     $applicationId = $request->query('application_id');

    //     $application = Application::findOrFail($applicationId);

    //     $user = Auth::user();
    //     $roleName = $user->roles()->pluck('name')->first();

    //     $applicationTypeCode = $this->applicationType;
    //     $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
    //     $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

    //     $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
    //     $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

    //     $certificate = PantasCertificate::where('user_id', $user->id)->latest()->first();

    //     $statusIds = CodeMaster::getApplicationStatusFlowByCode($this->appealFeedback, 'array');

    //     $applicationLog = ApplicationLog::with('creator.roles')->where('application_id', $applicationId)->whereIn('application_status_id', $statusIds)->latest()->first();

    //     $officerLog = $applicationLog?->creator?->roles->first();

    //     return view('app.PP_PPV_02.TERPAKAI.PEMOHON.appeal', compact(
    //         'user',
    //         'roleName',
    //         'applicationTypeId',
    //         'applicationType',
    //         'moduleName',
    //         'certificate',
    //         'applicationLog',
    //         'officerLog',
    //         'application'
    //     ));
    // }

    public function store(Request $request)
    {

        $user = auth()->user();

        $currentForm = $request->input('current_form');

        $allowedForms = ['TDN_TLN', 'SHIP_SURVEYOR', 'ACTIVITY_SLP_FORM', 'INSPECTION_100_SET_DATE'];
        if (!in_array($currentForm, $allowedForms, true)) {
            abort(422, 'Tab tidak sah.');
        }

        // Validation map
        $rules = [
            'TDN_TLN' => [
                'ship_surveyor' => 'required',
                'ga' => 'required|file|max:10240',
                'lesen_atf' => 'required|file|max:10240',
                'sijil_pendaftaran_vesel' => 'required|file|max:10240',
            ],

            'SHIP_SURVEYOR' => [
                'report_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            ],
            'ACTIVITY_SLP_FORM' => [
                'slp_required' => 'required|in:0,1',
                'activity_reason' => 'required_if:slp_required,1|string|max:500',
                'from_location' => 'required_if:slp_required,1|string|max:255',
                'to_location' => 'required_if:slp_required,1|different:from_location|string|max:255',
            ],

            'INSPECTION_100_SET_DATE' => [
                'inspection_date' => ['required'],
                'inspection_time' => ['required'],
                'inspection_place' => ['required'],
            ],

        ];
        $messages = [
            // Required
            'application_id.required' => 'Rujukan permohonan diperlukan.',
            'remarks.required' => 'Ulasan diperlukan.',
            'ship_surveyor.required' => 'Nama Ship Surveyor diperlukan.',
            'ga.required' => 'Dokumen GA diperlukan.',
            'lesen_atf.required' => 'Dokumen Lesen/ATF diperlukan.',
            'sijil_pendaftaran_vesel.required' => 'Sijil Pendaftaran Vesel diperlukan.',
            'report_file.required' => 'Laporan Pemeriksaan Vesel diperlukan.',

            'ga.max' => 'Dokumen GA melebihi had 10MB.',
            'report_file.max' => 'Laporan Pemeriksaan Vesel  melebihi had 10MB.',
            'lesen_atf.max' => 'Dokumen Lesen/ATF melebihi had 10MB.',
            'sijil_pendaftaran_vesel.max' => 'Sijil Pendaftaran Vesel melebihi had 10MB.',

            'slp_required.in' => 'Sila pilih Ya atau Tidak.',
            'activity_reason.required_if' => 'Tujuan aktiviti diperlukan apabila SLP dipilih.',
            'from_location.required_if' => 'Lokasi asal diperlukan apabila SLP dipilih.',
            'to_location.required_if' => 'Destinasi diperlukan apabila SLP dipilih.',
            'to_location.different' => 'Destinasi tidak boleh sama dengan lokasi asal.',

            'inspection_date.required' => 'Tarikh diperlukan.',
            'inspection_time.required' => 'Masa diperlukan.',
            'inspection_place.required' => 'Lokasi diperlukan.'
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

                    $test = Slp::updateOrCreate(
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
                default: {
                    throw new \RuntimeException('Tab tidak sah.');
                }
            }

            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($statusCode, 'single');

            if ($currentForm === 'ACTIVITY_SLP_FORM' || $currentForm === 'SHIP_SURVEYOR' || $currentForm === 'INSPECTION_100_SET_DATE') {

                $application->update([
                    'application_status_id' => $applicationStatus->id,
                    'updated_by' => auth()->id(),
                ]);
            }

            $this->createApplicationLog(
                application: $application->id,
                applicationStatusId: $applicationStatus->id,
                remarks: null,
                reviewStatus: null,
            );

            DB::commit();
            return to_route('PP-PPV-02.PEMOHON.INDEX')->with('success', 'Berjaya disimpan.');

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
