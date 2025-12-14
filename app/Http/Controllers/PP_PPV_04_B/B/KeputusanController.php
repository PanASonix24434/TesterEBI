<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bCheckDocumentTwo;
use App\Models\PP_PPV_04_B\Ppv04bInspectionReportOne;
use App\Models\PP_PPV_04_B\Ppv04bInspectionReportTwo;
use App\Models\PP_PPV_04_B\Ppv04bNoPin;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

use App\Mail\ppv04b\JanaSuratKeputusanppv04b;

class KeputusanController extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        // Resolve application type (PP-PPV-04-B)
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // // Ensure status 220 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '220', 'KCPL Sokongan', 'Sokongan oleh KCPL', 220);
        // $status220Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '220')
        //     ->value('id');

        // // Query PPV04B using CM id columns (type/status) + entity scoping
        // $applications = collect();
        // if ($applicationTypeId && $status220Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status220Id)
        //         ->whereHas('user', function ($q) use ($user) {
        //             $q->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();



        // Ensure status 220 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '220', 'KCPL Sokongan', 'Sokongan oleh KCPL', 220);
        $status220Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '220')
            ->pluck('id');

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();
        if ($applicationTypeId && $status220Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status220Ids);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            $applications = $query->orderBy('created_at', 'desc')->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.Keputusan.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }


    public function create(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationId = (string) $request->query('application', '');
        $application = $applicationId
            ? Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])->find($applicationId)
            : null;

        if ($applicationId && !$application) {
            abort(404);
        }

        $stage4DecisionReview = $application
            ? Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->getKey())->first()
            : null;

        return view('app.application.PP_PPV_04_B.B.Pegawai.Keputusan.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'stage4DecisionReview'

        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'decision_review_flag_stage4' => ['required', 'in:0,1'],
            'decision_flag_stage4' => [
                Rule::requiredIf(fn() => (int) $request->input('decision_review_flag_stage4', 0) === 1),
                'nullable',
                'in:0,1',
            ],
            'decision_remarks_stage4' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();
        $userId = (string) $user->getAuthIdentifier();
        $ppv04bId = (string) $data['ppv04b_id'];

        // Ensure statuses exist
        CodeMaster::seed('ppv04b-TT', '221', 'PKSPT Keputusan (Positif)', 'Keputusan oleh PKSPT', 221);
        CodeMaster::seed('ppv04b-TT', '246', 'PKSPT Keputusan (Negatif)', 'Keputusan oleh PKSPT (negatif)', 246);

        $status221 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '221')->firstOrFail();
        $status246 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '246')->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        $generatedPin = null;

        try {
            DB::transaction(function () use ($ppv04bId, $data, $userId, $status221, $status246, $applicationType, &$generatedPin) {
                // Lock application row
                $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

                // Upsert the stage-4 review record
                $decisionReview = Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->getKey())
                    ->lockForUpdate()
                    ->first();

                $creatorId = (string) ($decisionReview->created_by
                    ?? $application->created_by
                    ?? $userId);

                $reviewFlag = (bool) ((int) $data['decision_review_flag_stage4']);
                $decisionFlag = $reviewFlag && array_key_exists('decision_flag_stage4', $data)
                    ? ($data['decision_flag_stage4'] === null ? null : (bool) ((int) $data['decision_flag_stage4']))
                    : null;

                Ppv04bCheckDocumentTwo::updateOrCreate(
                    ['ppv04b_id' => (string) $application->getKey()],
                    [
                        'decision_review_flag_stage4' => $reviewFlag,
                        'decision_flag_stage4' => $decisionFlag,
                        'decision_remarks_stage4' => trim($data['decision_remarks_stage4']),
                        'decision_reviewer_id_stage4' => $userId,
                        'decision_reviewed_at_stage4' => now(),
                        'created_by' => $creatorId,
                        'updated_by' => $userId,
                    ]
                );

                // === PIN handling (same approach as Stage 1) ===
                // Keep PIN in Ppv04bNoPin for this application
                $pinRecord = Ppv04bNoPin::where('ppv04b_id', $ppv04bId)
                    ->lockForUpdate()
                    ->first();

                if (!$pinRecord) {
                    $pinRecord = new Ppv04bNoPin();
                    $pinRecord->ppv04b_id = $ppv04bId;
                    $pinRecord->created_by = $creatorId;
                }

                // Only generate PIN when semakan lengkap and keputusan lulus
                $shouldGeneratePin = $reviewFlag && $decisionFlag === true;

                if ($shouldGeneratePin) {
                    // Generate a new 6-digit PIN; avoid repeating the last one
                    $previousPin = $pinRecord->pin_code;
                    do {
                        $generatedPin = $this->generatePin();
                    } while ($previousPin && hash_equals($previousPin, $generatedPin));

                    $pinRecord->pin_code = $generatedPin;
                    $pinRecord->pin_generated_at = now();
                } else {
                    // Negative path clears the PIN
                    $generatedPin = null;
                    $pinRecord->pin_code = null;
                    $pinRecord->pin_generated_at = null;
                }

                $pinRecord->updated_by = $userId;
                $pinRecord->save();

                // === FLOW: reviewFlag true => 221 (positif), false => 246 (negatif)
                $statusToApply = $reviewFlag ? $status221 : $status246;

                $application->application_type_cm_id = $applicationType->id;
                $application->application_status_cm_id = $statusToApply->id;
                $application->status = Ppv04b::STATUS_PENDING;
                $application->updated_by = $userId;
                $application->save();
            });
        } catch (\Throwable $exception) {
            Log::error('Failed to store PKSPT keputusan (Stage 4)', [
                'error' => $exception->getMessage(),
                'ppv04b_id' => $ppv04bId,
                'requestData' => $request->except(['_token']),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Ralat berlaku semasa menyimpan keputusan. Sila cuba lagi.');
        }

        // Optional: notify after commit
        $application = Ppv04b::with(['user', 'vessel'])->find($ppv04bId);
        $decisionReview = $application
            ? Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->getKey())->first()
            : null;

        if ($application && $decisionReview && $decisionReview->decision_review_flag_stage4 !== null) {
            $this->sendApproveNotification($application, $decisionReview);
        }

        return redirect()
            ->route('PP-PPV-04-B.Keputusan.index')
            ->with('success', 'Keputusan berjaya disimpan.');
        // ->with('generated_pin', $generatedPin); // so the UI can display it
    }

    /**
     * Generate a 6-digit numeric PIN as a zero-padded string.
     * Uses cryptographically secure random_int().
     */
    protected function generatePin(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }


    //     public function store(Request $request)
// {
//     $data = $request->validate([
//         'ppv04b_id'                   => ['required', 'uuid', 'exists:ppv04bs,id'],
//         'decision_review_flag_stage4' => ['required', 'in:0,1'],
//         'decision_flag_stage4'        => [
//             Rule::requiredIf(fn () => (int) $request->input('decision_review_flag_stage4', 0) === 1),
//             'nullable',
//             'in:0,1',
//         ],
//         'decision_remarks_stage4'     => ['required', 'string', 'max:2000'],
//     ]);

    //     $user   = Auth::user();
//     $userId = (string) $user->getAuthIdentifier();
//     $ppv04bId = (string) $data['ppv04b_id'];

    //     // Ensure both statuses exist
//     CodeMaster::seed('ppv04b-TT', '221', 'PKSPT Keputusan (Positif)', 'Keputusan oleh PKSPT', 221);
//     CodeMaster::seed('ppv04b-TT', '246', 'PKSPT Keputusan (Negatif)', 'Keputusan oleh PKSPT (negatif)', 246);

    //     $status221 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '221')->firstOrFail();
//     $status246 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '246')->firstOrFail();

    //     $applicationType = CodeMaster::where('type', 'application_type')
//         ->where('code', $this->applicationType)
//         ->firstOrFail();

    //     try {
//         DB::transaction(function () use ($ppv04bId, $data, $userId, $status221, $status246, $applicationType) {
//             $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

    //             $decisionReview = Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->getKey())->first();
//             $creatorId      = (string) ($decisionReview->created_by
//                 ?? $application->created_by
//                 ?? $userId);

    //             $reviewFlag   = (bool) ((int) $data['decision_review_flag_stage4']);
//             $decisionFlag = $reviewFlag && array_key_exists('decision_flag_stage4', $data)
//                 ? ($data['decision_flag_stage4'] === null ? null : (bool) ((int) $data['decision_flag_stage4']))
//                 : null;

    //             Ppv04bCheckDocumentTwo::updateOrCreate(
//                 ['ppv04b_id' => (string) $application->getKey()],
//                 [
//                     'decision_review_flag_stage4' => $reviewFlag,
//                     'decision_flag_stage4'        => $decisionFlag,
//                     'decision_remarks_stage4'     => trim($data['decision_remarks_stage4']),
//                     'decision_reviewer_id_stage4' => $userId,
//                     'decision_reviewed_at_stage4' => now(),
//                     'created_by'                  => $creatorId,
//                     'updated_by'                  => $userId,
//                 ]
//             );

    //             // === FLOW: 1 => 221 (positif), 0 => 246 (negatif)
//             $statusToApply = $reviewFlag ? $status221 : $status246;

    //             $application->application_type_cm_id   = $applicationType->id;
//             $application->application_status_cm_id = $statusToApply->id;
//             $application->status                   = Ppv04b::STATUS_PENDING;
//             $application->updated_by               = $userId;
//             $application->save();
//         });
//     } catch (\Throwable $exception) {
//         Log::error('Failed to store PKSPT keputusan (Stage 4)', [
//             'error'       => $exception->getMessage(),
//             'ppv04b_id'   => $ppv04bId,
//             'requestData' => $request->except(['_token']),
//         ]);

    //         return back()
//             ->withInput()
//             ->with('error', 'Ralat berlaku semasa menyimpan keputusan. Sila cuba lagi.');
//     }

    //     $application = Ppv04b::with(['user', 'vessel'])->find($ppv04bId);
//     $decisionReview = $application
//         ? Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->getKey())->first()
//         : null;

    //     if ($application && $decisionReview && $decisionReview->decision_review_flag_stage4 !== null) {
//         // NOTE: This still runs for both positive/negative since condition checks "!== null".
//         // If you want to notify only on positive decisions, change the condition to "=== true".
//         $this->sendApproveNotification($application, $decisionReview);
//     }

    //     return redirect()
//         ->route('PP-PPV-04-B.Keputusan.index')
//         ->with('success', 'Keputusan berjaya disimpan.');
// }




    // backup store controler feedback fileowner
    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'ppv04b_id'                   => ['required', 'uuid', 'exists:ppv04bs,id'],
    //         'decision_review_flag_stage4' => ['required', 'in:0,1'],
    //         'decision_flag_stage4'        => [
    //             Rule::requiredIf(fn () => (int) $request->input('decision_review_flag_stage4', 0) === 1),
    //             'nullable',
    //             'in:0,1',
    //         ],
    //         'decision_remarks_stage4'     => ['required', 'string', 'max:2000'],
    //     ]);

    //     $user   = Auth::user();
    //     $userId = (string) $user->getAuthIdentifier();

    //     $ppv04bId = (string) $data['ppv04b_id'];

    //     CodeMaster::seed('ppv04b-TT', '221', 'PKSPT Keputusan', 'Keputusan oleh PKSPT', 221);

    //     $status221 = CodeMaster::where('type', 'ppv04b-TT')
    //         ->where('code', '221')
    //         ->firstOrFail();

    //     $applicationType = CodeMaster::where('type', 'application_type')
    //         ->where('code', $this->applicationType)
    //         ->firstOrFail();

    //     try {
    //         DB::transaction(function () use ($ppv04bId, $data, $userId, $status221, $applicationType) {
    //             $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

    //             $decisionReview = Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->getKey())->first();
    //             $creatorId      = (string) ($decisionReview->created_by
    //                 ?? $application->created_by
    //                 ?? $userId);

    //             $reviewFlag   = (bool) ((int) $data['decision_review_flag_stage4']);
    //             $decisionFlag = $reviewFlag && array_key_exists('decision_flag_stage4', $data)
    //                 ? ($data['decision_flag_stage4'] === null
    //                     ? null
    //                     : (bool) ((int) $data['decision_flag_stage4']))
    //                 : null;

    //             Ppv04bCheckDocumentTwo::updateOrCreate(
    //                 ['ppv04b_id' => (string) $application->getKey()],
    //                 [
    //                     'decision_review_flag_stage4' => $reviewFlag,
    //                     'decision_flag_stage4'        => $decisionFlag,
    //                     'decision_remarks_stage4'     => trim($data['decision_remarks_stage4']),
    //                     'decision_reviewer_id_stage4' => $userId,
    //                     'decision_reviewed_at_stage4' => now(),
    //                     'created_by'                  => $creatorId,
    //                     'updated_by'                  => $userId,
    //                 ]
    //             );

    //             $application->application_type_cm_id   = $applicationType->id;
    //             $application->application_status_cm_id = $status221->id;
    //             $application->status                   = Ppv04b::STATUS_PENDING;
    //             $application->updated_by               = $userId;
    //             $application->save();
    //         });
    //     } catch (\Throwable $exception) {
    //         Log::error('Failed to store PKSPT keputusan (Stage 4)', [
    //             'error'       => $exception->getMessage(),
    //             'ppv04b_id'   => $ppv04bId,
    //             'requestData' => $request->except(['_token']),
    //         ]);

    //         return back()
    //             ->withInput()
    //             ->with('error', 'Ralat berlaku semasa menyimpan keputusan. Sila cuba lagi.');
    //     }

    //     $application = Ppv04b::with(['user', 'vessel'])->find($ppv04bId);
    //     $decisionReview = $application
    //         ? Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->getKey())->first()
    //         : null;

    //     if ($application && $decisionReview && $decisionReview->decision_review_flag_stage4 !== null) {
    //         $this->sendApproveNotification($application, $decisionReview);
    //     }

    //     return redirect()
    //         // ->route('PP-PPV-04-B.Keputusan.create', ['application' => $ppv04bId])
    //         ->route('PP-PPV-04-B.Keputusan.index')
    //         ->with('success', 'Keputusan berjaya disimpan.');
    // }

    public function sendApproveNotification(Ppv04b $application, Ppv04bCheckDocumentTwo $decisionReview): void
    {
        $application->loadMissing(['user', 'vessel']);

        $recipientEmail = optional($application->user)->email;

        if (!$recipientEmail) {
            Log::warning('PPV04B decision email skipped: missing recipient email', [
                'ppv04b_id' => $application->getKey(),
                'user_id' => optional($application->user)->getKey(),
            ]);

            return;
        }

        $reviewFlag = $decisionReview->decision_review_flag_stage4;

        if ($reviewFlag === null) {
            Log::info('PPV04B decision email skipped: review flag not finalised', [
                'ppv04b_id' => $application->getKey(),
            ]);

            return;
        }

        $decisionFlag = $decisionReview->decision_flag_stage4;

        $result = match (true) {
            $reviewFlag === false => 'TIDAK LENGKAP',
            $decisionFlag === true => 'LULUS',
            $decisionFlag === false => 'TIDAK LULUS',
            default => 'DALAM PROSES',
        };

        $remarks = $decisionReview->decision_remarks_stage4;
        $remarks = is_string($remarks) ? trim($remarks) : null;
        $remarks = $remarks === '' ? null : $remarks;

        $laporan = $this->resolveLatestInspectionReport((string) $application->getKey());

        if (!$application->getAttribute('ref_no')) {
            $application->setAttribute('ref_no', $application->reference_no);
        }

        $vessel = $application->vessel;

        if ($vessel) {
            if (!$vessel->getAttribute('no_pendaftaran')) {
                $noPendaftaran = $vessel->getAttribute('no_pendaftaran')
                    ?? $vessel->getAttribute('vessel_no')
                    ?? $vessel->getAttribute('registration_no');

                $vessel->setAttribute('no_pendaftaran', $noPendaftaran);
            }

            if (!$vessel->getAttribute('zon')) {
                $vessel->setAttribute('zon', $vessel->getAttribute('zon') ?? $vessel->getAttribute('zone'));
            }
        }

        $refNo = $application->getAttribute('reference_no')
            ?? $application->getAttribute('ref_no')
            ?? '-';

        $vesselNo = data_get($application, 'vessel.no_pendaftaran')
            ?? data_get($application, 'vessel.vessel_no')
            ?? data_get($application, 'vessel.registration_no')
            ?? '-';

        $ownerName = data_get($application, 'user.name', '-');

        $approvalNo = data_get($application, 'approval_no')
            ?? data_get($application, 'vessel.approval_no')
            ?? data_get($application, 'vessel.kelulusan_no')
            ?? '-';

        $inspectionDate = data_get($laporan, 'tarikh_pemeriksaan');
        $formattedInspectionDate = $inspectionDate instanceof \DateTimeInterface
            ? $inspectionDate->format('d/m/Y')
            : null;

        $location = trim((string) data_get($laporan, 'lokasi', ''));
        $negeri = null;
        $daerah = null;

        if ($location !== '') {
            $segments = preg_split('/[,|\-]+/', $location) ?: [];
            $negeri = trim($segments[0] ?? '') ?: null;
            $daerah = trim($segments[1] ?? '') ?: null;
        }

        $staffName = optional(Auth::user())->name ?? 'Jabatan Perikanan Malaysia';

        $mailTitle = sprintf(
            'Surat Keputusan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C - %s',
            $vesselNo !== '-' ? $vesselNo : ($refNo ?: '-')
        );

        $data = [
            'mail_title' => $mailTitle,
            'application' => $application,
            'laporan' => $laporan,
            'ref_no' => $refNo,
            'vessel_no' => $vesselNo,
            'name' => $ownerName,
            'approval_no' => $approvalNo,
            'date' => now()->format('d/m/Y'),
            'result' => $result,
            'remarks' => $remarks,
            'staff_name' => $staffName,
            'negeri' => $negeri,
            'daerah' => $daerah,
            'tarikh' => $formattedInspectionDate,
        ];

        try {
            Mail::to($recipientEmail)->send(new JanaSuratKeputusanppv04b($data));
        } catch (\Throwable $exception) {
            Log::error('PPV04B decision email failed to send', [
                'ppv04b_id' => $application->getKey(),
                'email' => $recipientEmail,
                'auth_user_id' => optional(Auth::user())->getKey(),
                'exception' => $exception,
            ]);
        }
    }

    protected function resolveLatestInspectionReport(string $ppv04bId): object
    {
        $reportTwo = Ppv04bInspectionReportTwo::where('ppv04b_id', $ppv04bId)->first();

        if (
            $this->reportHasFilledData($reportTwo, [
                'udv_length_two',
                'udv_width_two',
                'udv_depth_two',
                'udv_tonnage_two',
                'engine_brand_two',
                'engine_model_two',
                'horsepower_two',
                'engine_no_two',
            ])
        ) {
            return $this->mapReportTwoToMailData($reportTwo);
        }

        $reportOne = Ppv04bInspectionReportOne::where('ppv04b_id', $ppv04bId)->first();

        if (
            $this->reportHasFilledData($reportOne, [
                'udv_length',
                'udv_width',
                'udv_depth',
                'udv_tonnage',
                'engine_brand',
                'engine_model',
                'horsepower',
                'engine_no',
            ])
        ) {
            return $this->mapReportOneToMailData($reportOne);
        }

        return $this->emptyInspectionReportObject();
    }

    protected function reportHasFilledData($report, array $fields): bool
    {
        if (!$report) {
            return false;
        }

        foreach ($fields as $field) {
            $value = $report->{$field} ?? null;

            if ($value !== null && $value !== '') {
                return true;
            }
        }

        return false;
    }

    protected function mapReportTwoToMailData(Ppv04bInspectionReportTwo $report): object
    {
        $data = $this->emptyInspectionReportData();

        $data['udv_tonnage'] = $report->udv_tonnage_two;
        $data['length_udv'] = $report->udv_length_two;
        $data['width_udv'] = $report->udv_width_two;
        $data['depth_udv'] = $report->udv_depth_two;
        $data['grt_total'] = $report->udv_tonnage_two;
        $data['engine_brand'] = $report->engine_brand_two;
        $data['engine_model'] = $report->engine_model_two;
        $data['turbo_hp'] = $report->horsepower_two;
        $data['engine_no'] = $report->engine_no_two;

        return (object) $data;
    }

    protected function mapReportOneToMailData(Ppv04bInspectionReportOne $report): object
    {
        $data = $this->emptyInspectionReportData();

        $data['udv_tonnage'] = $report->udv_tonnage;
        $data['length_udv'] = $report->udv_length;
        $data['width_udv'] = $report->udv_width;
        $data['depth_udv'] = $report->udv_depth;
        $data['grt_total'] = $report->udv_tonnage;
        $data['engine_brand'] = $report->engine_brand;
        $data['engine_model'] = $report->engine_model;
        $data['turbo_hp'] = $report->horsepower;
        $data['engine_no'] = $report->engine_no;

        return (object) $data;
    }

    protected function emptyInspectionReportObject(): object
    {
        return (object) $this->emptyInspectionReportData();
    }

    protected function emptyInspectionReportData(): array
    {
        return [
            'udv_tonnage' => null,
            'length_udv' => null,
            'width_udv' => null,
            'depth_udv' => null,
            'grt_total' => null,
            'engine_brand' => null,
            'engine_model' => null,
            'turbo_hp' => null,
            'engine_no' => null,
            'tarikh_pemeriksaan' => null,
            'lokasi' => null,
        ];
    }
}
