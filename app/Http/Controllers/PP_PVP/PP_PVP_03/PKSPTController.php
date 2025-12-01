<?php
namespace App\Http\Controllers\PP_PVP\PP_PVP_03;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

use App\Mail\ApplicationResultNotification;

use Illuminate\Support\Facades\{
    DB,
    Storage,
    Auth,
    Mail
};

use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog
};

use App\Models\LPI\{
    LpiInspection,
    LpiEquipment,
    LpiEquipmentItem,
    LpiEngine,
    LpiFishingGear,
    LpiFishingEquipment,
    LpiInlandFishingEquipment,
    LpiInlandFishingEquipmentItem,
    LpiVessel,
    LpiSafetyEquipment,
    LpiInspectionItem,
    LpiNavigationEquipment
};

use App\Models\{
    User,
    Application,
    ApplicationDocument,
    CodeMaster,
    Vessel,
    ApplicationLog,
    Inspection,
    FishingEquipmentLpi,
    ApplicationReceipt,
    ApplicationReceiptItem,
    ApplicationPin
};

class PKSPTController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PVP-03';
    protected array $negativeFeedback = ['69'];
    protected array $positiveFeedback = ['49', '66', '70', '82', '99', '101'];
    protected array $appealFeedback = [];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = CodeMaster::query()
            ->where('type', 'application_status_flow')
            ->whereIn('code', $statusCodes)
            ->pluck('id')
            ->all();

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationTypeCodes = ['PP-PVP-03-A', 'PP-PVP-03-B'];

        $applicationTypes = CodeMaster::query()
            ->where('type', 'application_type')
            ->whereIn('code', $applicationTypeCodes)
            ->get();

        abort_if($applicationTypes->isEmpty(), 404, 'Application type not found');

        $applicationTypeIds = $applicationTypes->pluck('id')->all();

        $applications = Application::query()
            ->whereIn('application_type_id', $applicationTypeIds)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['vessel', 'status_application', 'type'])
            ->latest('updated_at')
            ->get();

        $sets = [
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];
        $applications->each->withStatusSets($sets);

        $generalApplicationType = CodeMaster::getApplicationTypeByCode($this->applicationType); // single type

        return view('app.PP-PVP.PP_PVP_03.PKSPT.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationTypes',
            'moduleName',
            'roleName',
            'user',
            'generalApplicationType'
        ));
    }

    public function show(Request $request)
    {
       $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = $application->user;
        $roleName = $user->roles->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::where('id', $application->vessel_id)->latest()->first();

        $vessels = Vessel::where('id', $application->vessel_id)->get();

        $documents = ApplicationDocument::where('application_id', $applicationId)->get();

        $timeline = $this->buildApplicationTimeline($applicationId);


        $statusCode = CodeMaster::query()
            ->whereKey($application->application_status_id)
            ->where('type', 'application_status_flow')
            ->value('code');

        $code = trim(($statusCode ?? ''));

        $screenKey = match (true) {

            in_array($code, ['66'], true) => 'skrin_sokongan_ulasan',
            in_array($code, ['101'], true) => 'skrin_sokongan_semakan_atf',
            in_array($code, ['99'], true) => 'skrin_keputusan',
            in_array($code, ['82'], true) => $vessel->zone === 'A' ? 'skrin_keputusan' : 'skrin_cetak_surat_rayuan',
            default => 'skrin_pinda_penetapan_pemeriksaan',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP-PVP.PP_PVP_03.PKSPT.show', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'vessel',
            'vessels',
            'documents',
            'timeline',
            'screenKey',
            'inspections'
        ));
    }

    public function store(Request $request)
    {

        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $vessel = $application->vessel;

        $user = $application->user;

        $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

        DB::beginTransaction();

        try {

            $tab = $request->input('current_tab');

            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

            if ($tab === 'SOKONGAN ULASAN') {

                $data = $request->validate([
                    'support_review_flag' => ['required', 'in:0,1'],
                    'support_flag' => ['required_if:support_review_flag,1', 'nullable', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'support_review_flag.required' => 'Sila pilih status semakan.',
                    'support_flag.required_if' => 'Sila pilih sokongan apabila semakan lengkap.',
                    'remarks.required' => 'Sila nyatakan ulasan.',
                ]);

                $reviewComplete = $data['support_review_flag'] === '1';
                $supportFlag = isset($data['support_flag']) ? $data['support_flag'] : null;

                // $applicationStatusCode = $application->is_appeal
                //     ? ($reviewComplete ? '68' : '67')
                //     : ($reviewComplete ? '51' : '50');

                $applicationStatusCode = $reviewComplete ? '51' : '48';

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($supportFlag === '1'
                        ? ApplicationLog::ACT_SOKONG
                        : ApplicationLog::ACT_TIDAK_SOKONG);

            } elseif ($tab === 'SOKONGAN ATF') {

                $data = $request->validate([
                    'support_review_flag' => ['required', 'in:0,1'],
                    'support_flag' => ['required_if:support_review_flag,1', 'nullable', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'support_review_flag.required' => 'Sila pilih status semakan.',
                    'support_flag.required_if' => 'Sila pilih sokongan apabila semakan lengkap.',
                    'remarks.required' => 'Sila nyatakan ulasan.',
                ]);

                $applicationStatusCode = '85';

                $reviewComplete = $data['support_review_flag'] === '1';
                $supportFlag = isset($data['support_flag']) ? $data['support_flag'] : null;

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($supportFlag === '1'
                        ? ApplicationLog::ACT_SOKONG
                        : ApplicationLog::ACT_TIDAK_SOKONG);

            } elseif ($tab === 'KEPUTUSAN') {

                $data = $request->validate([
                    'decision_review_flag' => ['required', 'in:0,1'],
                    'decision_flag' => ['required_if:decision_review_flag,1', 'nullable', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'decision_review_flag.required' => 'Sila pilih status semakan.',
                    'decision_flag.required_if' => 'Sila pilih keputusan apabila semakan lengkap.',
                    'remarks.required' => 'Sila nyatakan ulasan.',
                ]);

                $reviewComplete = $data['decision_review_flag'] === '1';
                $decisionFlag = isset($data['decision_flag']) ? $data['decision_flag'] : null;

                // if ($application->is_appeal) {
                //     $applicationStatusCode = $reviewComplete ? ($decisionFlag ? '21' : '9') : '81';
                // }

                $applicationStatusCode = $reviewComplete ? ($decisionFlag ? '21' : '9') : '98';

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($decisionFlag === '1'
                        ? ApplicationLog::ACT_LULUS
                        : ApplicationLog::ACT_TIDAK_LULUS);

                if ($reviewComplete && $decisionFlag === '1') {
                    $resultMessage = 'DILULUSKAN.';

                    $pin = ApplicationPin::setRandomPinForApplication($application, 6, now()->addDays(7));
                } else {
                    $resultMessage = $reviewComplete
                        ? 'TIDAK LULUS.'
                        : 'Semakan tidak lengkap. Sila lengkapkan maklumat yang diperlukan.';
                    $pin = null; // no PIN
                }

                if ($application->is_appeal) {
                    $entityName = $user->entityUser->entity_name ?? 'Pejabat';

                    $officerDetails = auth()->user();

                    $resultDetails = [
                        'no_rujukan' => $application->reference_no,
                        'applicant_icno' => $user->username,
                        'application_type' => $application->applicationType->name ?? 'Tidak Diketahui',
                        'generate_date' => now()->format('d-m-Y'),
                        'ulasan' => $resultMessage,
                        'pin_number' => $pin,
                        'applicant_name' => $application->user->name ?? 'Pemohon',
                        'phone_number' => $officerDetails->contact_number ?? '-',
                        'address' => $userDetails->address ?? '-',
                        'office_address' => $entityName,
                    ];

                    try {
                        Mail::to($user->email)->send(new ApplicationResultNotification($resultDetails));
                    } catch (\Throwable $e) {
                        return back()->withInput()->with('error', 'Email gagal dihantar. ' . $e->getMessage());
                    }

                }

            } elseif ($tab === 'KEPUTUSAN RAYUAN + CETAK') {

                $data = $request->validate([
                    'kpp_signature_doc' => ['required', 'file', 'max:10240', 'mimetypes:application/pdf,image/jpeg,image/png'],

                    'decision_flag' => ['required_if:decision_review_flag,1', 'nullable', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [

                    'decision_flag.required_if' => 'Sila pilih keputusan apabila semakan lengkap.',
                    'remarks.required' => 'Sila nyatakan ulasan.',
                    'kpp_signature_doc.required' => 'Sila muatnaik dokumen yang diperlukan.',
                ]);

                $decisionFlag = isset($data['decision_flag']) ? $data['decision_flag'] : null;

                $applicationStatusCode = $decisionFlag ? '21' : '9';

                if ($request->hasFile('kpp_signature_doc')) {
                    [$storedPath, $originalName] = $this->storeUpload($request->file('kpp_signature_doc'), 'application/documents', 'ship_report');
                    $this->createDocument($application->id, 'Laporan Keputusan Rayuan ', $storedPath);
                }

                $reviewStatusFinal = $decisionFlag
                    ? ApplicationLog::ACT_LULUS
                    : ApplicationLog::ACT_TIDAK_LULUS;

                if ($decisionFlag === '1') {
                    $resultMessage = 'DILULUSKAN.';

                    $pin = ApplicationPin::setRandomPinForApplication($application, 6, now()->addDays(7));
                } else {
                    $resultMessage = $decisionFlag
                        ? 'TIDAK LULUS.'
                        : 'Semakan tidak lengkap. Sila lengkapkan maklumat yang diperlukan.';
                    $pin = null; // no PIN
                }

                if ($application->is_appeal) {
                    $entityName = $user->entityUser->entity_name ?? 'Pejabat';

                    $officerDetails = auth()->user();

                    $resultDetails = [
                        'no_rujukan' => $application->reference_no,
                        'applicant_icno' => $user->username,
                        'application_type' => $application->applicationType->name ?? 'Tidak Diketahui',
                        'generate_date' => now()->format('d-m-Y'),
                        'ulasan' => $resultMessage,
                        'pin_number' => $pin,
                        'applicant_name' => $application->user->name ?? 'Pemohon',
                        'phone_number' => $officerDetails->contact_number ?? '-',
                        'address' => $userDetails->address ?? '-',
                        'office_address' => $entityName,
                    ];

                    try {
                        Mail::to($user->email)->send(new ApplicationResultNotification($resultDetails));
                    } catch (\Throwable $e) {
                        return back()->withInput()->with('error', 'Email gagal dihantar. ' . $e->getMessage());
                    }

                }

            } else {
                throw new \Exception('Tab tidak dikenali.');
            }

            $applicationStatusId = CodeMaster::where('type', 'application_status_flow')->where('code', $applicationStatusCode)->value('id');

            $application->update([
                'application_status_id' => $applicationStatusId,
                'updated_by' => auth()->id(),
            ]);

            $this->createApplicationLog(
                application: $applicationId,
                applicationStatusId: $applicationStatusId,
                remarks: $request->input('remarks') ?? null,
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();

            return to_route('PP-PVP-03.PKSPT.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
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
