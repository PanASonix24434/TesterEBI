<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
// use App\Models\PP_PPV_04_A\permohonan_04a;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteDiscussion;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMessage;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteOtherMatters;
use App\Models\PP_PPV_04_A\ppv04aVesselLaporan;
use App\Models\PP_PPV_04_A\ppv04aVesselPemantauan;
use App\Models\PP_PPV_04_A\ppv04aVesselLpi;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselPayment;
use App\Models\PP_PPV_04_A\ppv04aVesselPaymentInfo;
use App\Mail\JanaSuratKickoffMeetingppv04a;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Carbon\Carbon;


class SemakanPengesahan04AController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m6s4_semakanbayaran.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '125')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m6s4_semakanbayaran.index', compact('applications'));
    }

    public function form($encrypted_id)
    {
        try {
            // Decrypt the ID
            $id = decrypt($encrypted_id);

            $application = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

            $log = ppv04aVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

                $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


            $payments = ppv04aVesselPayment::with(['creator', 'lineItems'])
                ->where('application_id', $id)
                ->get();

            $primaryPayment = $payments->first();
            $primaryPaymentInfo = $primaryPayment?->lineItems ?? collect();

            return view('app.application.PP_PPV_04_A.m6s4_semakanbayaran.form', [
                'application' => $application,
                'log' => $log,
                'receipts' => $payments,
                'payment' => $primaryPayment,
                'paymentInfo' => $primaryPaymentInfo,
                'logs' => $logs,
            ]);
        } catch (\Exception $e) {
            Log::error('Error decrypting ID in semakanBayaranController: ' . $e->getMessage());
            return redirect()->route('permohonan-vesel.semakan-pengesahan.index')
                ->with('error', 'Invalid or corrupted link. Please try again.');
        }
    }

    public function save(Request $request)
    {
        $request->validate([
            'review_status' => 'required|boolean',
            'ulasan' => 'required_if:review_status,0|string|nullable',
        ]);

        $application = $this->findApplication($request);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
            'uuid' => 'nullable|string',
        ]);

        $reviewFlag = (int) $validated['review_status'];
        $isPositiveFeedback = $reviewFlag === 1;

        $log = ppv04aVesselLog::updateOrCreate(
            [
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Only one draft per user per application
            ],
            [
                'application_status_id' => $application->application_status_id,
                'review_flag' => $reviewFlag,
                'sequence_no' => '125',
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]
        );

        $feedbackMessage = $isPositiveFeedback
            ? 'Maklum balas positif direkodkan untuk semakan ini.'
            : 'Maklum balas negatif direkodkan untuk semakan ini.';

        return redirect()->route('permohonan-vesel.semakan-pengesahan.index')
            ->with('success', 'Draf berjaya disimpan!')
            ->with('info', $feedbackMessage);
    }

    public function store(Request $request, $id = null)
    {
        if ($id !== null && !$request->filled('id')) {
            $request->merge(['id' => $id]);
        }

        return $this->handleSubmission($request);
    }

    public function submit(Request $request)
    {
        return $this->handleSubmission($request);
    }

    protected function handleSubmission(Request $request)
    {

        $application = $this->findApplication($request);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
            'uuid' => 'nullable|string',
        ]);

        $reviewFlag = (int) $validated['review_status'];
        $isPositiveFeedback = $reviewFlag === 1;

        $codeMaster126 = CodeMaster::where('code', '126')
            ->where('type', 'ppv04a-BDN')
            ->first();

        $codeMaster141 = CodeMaster::where('code', '141')
            ->where('type', 'ppv04a-BDN')
            ->first();

        $log = ppv04aVesselLog::where([
            'application_id' => $application->id,
            'sequence_no' => '125',
            'is_active' => 0,
        ])->first();

        if ($log) {
            $log->update([
                'application_status_id' => $application->application_status_id,
                'review_flag' => $reviewFlag,
                'remarks' => $validated['ulasan'],
                'is_active' => 1,
                'created_at' => now(),
                'sequence_no' => '125',
            ]);
        } else {
            $log = ppv04aVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 1,
                'application_status_id' => $application->application_status_id,
                'review_flag' => $reviewFlag,
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
                'sequence_no' => '125',
            ]);
        }

        if ($isPositiveFeedback) {
            $updateData = [
                'updated_at' => now(),
                'sequence_no' => '126',
                'status' => 'Semakan Berjaya',
            ];

            if ($codeMaster126) {
                $updateData['application_status_id'] = $codeMaster126->id;
            } else {
                Log::warning("CodeMaster entry for code 126 and type ppv04a-BDN not found.");
            }

            $application->update($updateData);
        } else {
            $updateData = [
                'updated_at' => now(),
                'sequence_no' => '141', // or your chosen value for 'incomplete'
                'status' => 'Tidak Lengkap',
            ];

            if ($codeMaster141) {
                $updateData['application_status_id'] = $codeMaster141->id;
            } else {
                Log::warning("CodeMaster entry for code 141 and type ppv04a-BDN not found.");
            }

            $application->update($updateData);
        }

        $feedbackMessage = $isPositiveFeedback
            ? 'Maklum balas positif direkodkan dan permohonan dikemas kini sebagai Semakan Berjaya.'
            : 'Maklum balas negatif direkodkan dan permohonan dikemas kini sebagai Tidak Lengkap.';

        return redirect()->route('permohonan-vesel.semakan-pengesahan.index')
            ->with('success', 'Semakan berjaya disimpan!')
            ->with('info', $feedbackMessage);
    }

    protected function findApplication(Request $request)
    {
        if ($request->filled('id')) {
            return ppv04aVesselApplication::findOrFail($request->id);
        }

        if ($request->filled('uuid')) {
            return ppv04aVesselApplication::where('uuid', $request->uuid)->firstOrFail();
        }

        abort(404, 'Application not found.');
    }
}







// m6s4_semakanbayaran
// app.application.PP_PPV_04_A.m6s4_semakanbayaran.index
// app.application.PP_PPV_04_A.m6s4_semakanbayaran.form

// public function index() {

//     return view('app.application.PP_PPV_04_A.pengesahanbayaran.index', []);
// }

//  public function show() {

//     return view('app.application.PP_PPV_04_A.pengesahanbayaran.show', []);
// }

/**
 * List applications for Step 4 (Semakan & Pengesahan)
 * Routes:
 * - GET no-pin-bayaran/semakan-pengesahan -> index
 * View expects: uuid, no_kelulusan_perolehan, no_pendaftaran_vesel, no_rujukan,
 *               status_permohonan, jenis_permohonan, tarikh_permohonan
 */
//     public function index() {
//         try {
//             $applications = permohonan_04a::latest()->get();
//         } catch (\Throwable $e) {
//             Log::warning('permohonan_04a table not ready. Using stub data for semakan index(): ' . $e->getMessage());
//             $applications = collect($this->fakeApplications());
//         }
//         return view('app.application.PP_PPV_04_A.m6s4_semakanbayaran.index', compact('applications'));
//     }


//     /**
//      * Show Step 4 form by UUID.
//      * Routes:
//      * - GET no-pin-bayaran/semakan-pengesahan/form/{uuid}
//      *
//      * Supplies stub $payment and $paymentInfo when DB is not ready so the page renders.
//      *
//      * Expected future DB design (commented for planning):
//      * - Table: payments (parent) with id, application_id, resit_no, resit_pic_path, created_by
//      * - Table: payment_infos (child) with id, payment_id, item, amount
//      * - Table: logs (or application_logs) for review_flag, remarks, sequence_no, created_by
//      */
//     public function form($uuid) {
//         $application = null;
//         try {
//             if ($uuid) {
//                 $application = permohonan_04a::where('uuid', $uuid)->first();
//             }
//         } catch (\Throwable $e) {
//             Log::warning('permohonan_04a lookup failed in semakan form(): ' . $e->getMessage());
//             $application = null;
//         }

//         if (empty($application)) {
//             $application = $this->makeFakeApplication($uuid);
//         }

//         // Provide payment summary and items (stubbed for now)
//         $payment = (object) [
//             'resit_no' => 'RESIT-'.mt_rand(10000, 99999),
//             'creator'  => (object) ['name' => 'Pegawai Penerima'],
//         ];
//         $paymentInfo = [
//             (object) ['items' => 'Yuran Pendaftaran', 'amount' => 50.00],
//             (object) ['items' => 'Yuran Pemeriksaan', 'amount' => 100.00],
//         ];

//         return view('app.application.PP_PPV_04_A.m6s4_semakanbayaran.form', compact('application', 'payment', 'paymentInfo'));
//     }

//     /**
//      * Persist review result (Lengkap/Tidak Lengkap) and remarks.
//      * Routes:
//      * - POST no-pin-bayaran/semakan-pengesahan/submit -> store(Request)
//      * - POST no-pin-bayaran/semakan-pengesahan/store/{id} -> store(Request, $id)
//      *
//      * Attempts DB writes when available; otherwise logs and continues.
//      */
//     public function store(Request $request, $id = null)
//     {
//         $validated = $request->validate([
//             'uuid'          => 'nullable|string',
//             'review_status' => 'required|in:1,0',
//             'ulasan'        => 'nullable|string|max:255',
//         ]);

//         $uuid = $validated['uuid'] ?? null;

//         try {
//             DB::beginTransaction();

//             try {
//                 $application = null;
//                 if ($id) {
//                     $application = permohonan_04a::find($id);
//                 } elseif ($uuid) {
//                     $application = permohonan_04a::where('uuid', $uuid)->first();
//                 }

//                 if ($application) {
//                     // Example: store review log and optionally advance workflow once tables are ready
//                     // Log::create([
//                     //   'application_id' => $application->id,
//                     //   'review_flag'    => (int) $validated['review_status'],
//                     //   'remarks'        => $validated['ulasan'],
//                     //   'sequence_no'    => 'M6S4',
//                     //   'created_by'     => Auth::id(),
//                     // ]);

//                     // if ((int)$validated['review_status'] === 1) {
//                     //     $application->sequence_no = 'M6S5';
//                     //     $application->status = 'Semakan Berjaya';
//                     // }
//                     $application->save();
//                 }

//                 DB::commit();
//             } catch (\Throwable $e) {
//                 DB::rollBack();
//                 Log::warning('Skipping DB writes for semakan; tables/columns may be missing: ' . $e->getMessage());
//             }

//             // Next step: Lesen & Geran Fizikal
//             if ($uuid) {
//                 return redirect()
//                     ->route('no-pin-bayaran.lesen-fizikal.form', ['uuid' => $uuid])
//                     ->with('success', 'Semakan bayaran disimpan (stub).');
//             }

//             return back()->with('success', 'Semakan bayaran disimpan (stub).');
//         } catch (\Throwable $e) {
//             Log::error('Error in SemakanPengesahan04AController@store: ' . $e->getMessage());
//             return back()->with('error', 'Ralat semasa menyimpan semakan.')->withInput();
//         }
//     }

//     // --- Helpers ---------------------------------------------------------

//     protected function makeFakeApplication($uuid = null)
//     {
//         return (object) [
//             'uuid' => $uuid ?: 'DUMMY-UUID',
//             'no_kelulusan_perolehan' => 'APP-'.mt_rand(1000, 9999),
//             'no_pendaftaran_vesel'   => 'VES-'.mt_rand(1000, 9999),
//             'no_rujukan'             => 'RUJ-'.mt_rand(1000, 9999),
//             'status_permohonan'      => 'Dalam Proses',
//             'jenis_permohonan'       => 'Permohonan Baru',
//             'tarikh_permohonan'      => now()->toDateString(),
//             'approval_no'            => 'APPROVAL-'.mt_rand(10000, 99999),
//             'user'                   => (object) [ 'name' => 'Nama Pemohon', 'username' => '900101-01-0101' ],
//             'vessel'                 => (object) [ 'no_pendaftaran' => 'TR-1234', 'zon' => 'A' ],
//         ];
//     }

//     protected function fakeApplications($count = 5)
//     {
//         $items = [];
//         for ($i = 0; $i < $count; $i++) {
//             $items[] = $this->makeFakeApplication('UUID-'.mt_rand(100000, 999999));
//         }
//         return $items;
//     }

// }
