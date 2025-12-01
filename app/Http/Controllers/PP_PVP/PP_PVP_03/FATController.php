<?php

namespace App\Http\Controllers\PP_PVP\PP_PVP_03;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationResultNotification;
use App\Mail\ApprovalLetter;
use App\Support\BuildsApplicationTimeline;
use App\Support\CreatesApplicationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use App\Models\{
    User,
    Application,
    ApplicationDocument,
    CodeMaster,
    Vessel,
    ApplicationLog,
    Inspection,
    ApplicationReceipt,
    ApplicationReceiptItem,
    ApplicationPin,
    PP_PVP_Application
};

class FATController extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PVP-03';

    protected array $negativeFeedback = [];

    protected array $positiveFeedback = ['89'];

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

        return view('app.PP-PVP.PP_PVP_03.FAT.index', compact(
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

        $code = $statusCode ?? '';

        $screenKey = match (true) {

            in_array($code, ['89'], true) => 'skrin_resit_bayaran_atf',

            default => 'skrin_pinda_penetapan_pemeriksaan',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP-PVP.PP_PVP_03.FAT.show', compact(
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

        DB::beginTransaction();

        try {

            $tab = strtoupper($request->input('current_tab'));

            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

            if ($tab === 'KEPUTUSAN') {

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

                if ($application->is_appeal) {
                    $applicationStatusCode = $reviewComplete ? ($decisionFlag ? '21' : '9') : '69';
                } else {

                    $applicationStatusCode = $reviewComplete ? '53' : '9';

                }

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

                } else {

                    try {
                        Mail::to($user->email)->send(new ApprovalLetter());
                    } catch (\Throwable $e) {
                        return back()->withInput()->with('error', 'Email gagal dihantar. ' . $e->getMessage());
                    }

                }

            } elseif ($tab === 'RESIT BAYARAN ATF') {

                $data = $request->validate([
                    'rfmo_registration_no' => ['nullable'],
                    'certificate_submission_date' => ['nullable'],

                ]);

                $this->processReceipts($request, $application);

                PP_PVP_Application::updateOrCreate(
                    ['application_id' => $application->id],
                    [
                        'rfmo_registration_no' => $request->input('rfmo_registration_no'),
                        'certificate_submission_date' => $request->input('certificate_submission_date'),
                        'updated_by' => auth()->id(),
                    ]
                );

                $applicationStatusCode = '14';
                $reviewStatusFinal = ApplicationLog::ACT_REKOD_RESIT;

            }
            elseif ($tab === 'RESIT BAYARAN ATF') {

                $data = $request->validate([
                    'rfmo_registration_no' => ['nullable'],
                    'certificate_submission_date' => ['nullable'],

                ]);

                $this->processReceipts($request, $application);

                PP_PVP_Application::updateOrCreate(
                    ['application_id' => $application->id],
                    [
                        'rfmo_registration_no' => $request->input('rfmo_registration_no'),
                        'certificate_submission_date' => $request->input('certificate_submission_date'),
                        'updated_by' => auth()->id(),
                    ]
                );

                $applicationStatusCode = '14';
                $reviewStatusFinal = ApplicationLog::ACT_REKOD_RESIT;

            }
             else {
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

            return to_route('PP-PVP-03.FAT.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

    private function processReceipts(Request $request, Application $application): array
    {
        $data = $request->validate([
            'receipts' => ['required', 'array', 'min:1'],
            'receipts.*.id' => ['nullable', 'uuid'],
            'receipts.*.no' => ['required', 'max:100'],
            'receipts.*.date' => ['required', 'date'],
            'receipts.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],

            'receipts.*.items' => ['required', 'array', 'min:1'],
            'receipts.*.items.*.desc' => ['required', 'max:255'],
            'receipts.*.items.*.amount' => ['required'],

        ], [
            'receipts.required' => 'Sila tambah sekurang-kurangnya satu resit.',
            'receipts.*.no.required' => 'No. resit diperlukan.',
            'receipts.*.date.required' => 'Tarikh resit diperlukan.',
            'receipts.*.items.required' => 'Sila tambah sekurang-kurangnya satu item.',
            'receipts.*.items.*.desc.required' => 'Perihal item diperlukan.',
            'receipts.*.items.*.amount.required' => 'Amaun item diperlukan.',

        ]);

        $keptIds = [];
        $grandTotal = 0.0;

        foreach ($data['receipts'] as $idx => $rcp) {
            // Upsert header
            $receipt = !empty($rcp['id'])
                ? ApplicationReceipt::firstOrNew([
                    'id' => $rcp['id'],
                    'application_id' => $application->id,
                ])
                : new ApplicationReceipt([
                    'id' => Str::uuid(),
                    'application_id' => $application->id,
                    'created_by' => auth()->id(),
                ]);

            $receipt->receipt_no = $rcp['no'];
            $receipt->receipt_date = $rcp['date'] ?? null;
            $receipt->updated_by = auth()->id();

            // Optional file
            if ($request->hasFile("receipts.$idx.file")) {
                $file = $request->file("receipts.$idx.file");
                $path = $file->store("applications/{$application->id}/receipts", 'public');
                $receipt->attachment_path = $path;
            }

            $receipt->save();

            // Replace items
            ApplicationReceiptItem::where('application_receipt_id', $receipt->id)->delete();

            $total = 0.0;
            foreach ($rcp['items'] as $it) {
                $amount = $it['amount'];
                $total += $amount;

                ApplicationReceiptItem::create([
                    'id' => Str::uuid(),
                    'application_receipt_id' => $receipt->id,
                    'description' => $it['desc'],
                    'amount' => $amount,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
            }

            $receipt->total_amount = $total;
            $receipt->save();

            $keptIds[] = $receipt->id;
            $grandTotal += $total;
        }

        // Prune removed receipts
        if (!empty($keptIds)) {
            ApplicationReceipt::where('application_id', $application->id)
                ->whereNotIn('id', $keptIds)
                ->delete();
        }

        return [
            'kept_ids' => $keptIds,
            'grand_total' => $grandTotal,

        ];
    }
}
