<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Storage;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// // Note: Other PP_PPV_04_A models removed for clarity; not required in this controller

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
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Throwable;

class ResitPemasangan04AController extends Controller
{


    // public function index()
    // {
    //     // Fetch the CodeMaster entry representing completed SSD submissions (code 124 under ppv04a-BDN)
    //     $currentStepStatus = CodeMaster::where('code', '124')
    //         ->where('type', 'ppv04a-BDN')
    //         ->first();

    //     if (is_null($currentStepStatus)) {
    //         Log::error("CodeMaster entry for code '124' and type 'ppv04a-BDN' not found. Cannot filter applications.");
    //         $reviews = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
    //     } else {
    //         // Build the main query, chaining all filters and eager loads
    //         // before calling paginate()
    //         $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
    //             ->where('application_status_id', $currentStepStatus->id)
    //             // ->where('sequence_no', '124')
    //             ->whereIn('sequence_no', ['124', '141'])
    //             ->orderBy('created_at', 'desc')
    //             ->paginate(10);
    //     }


    //     return view('app.application.PP_PPV_04_A.m6s3_terimabayaran.index', compact('reviews'));
    // }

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
            return view('app.application.PP_PPV_04_A.m6s3_terimabayaran.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            // ->where('sequence_no', '113')
            ->whereIn('sequence_no', ['124', '141'])
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m6s3_terimabayaran.index', compact('applications'));
    }

    public function create($id)
    {
        return $this->form($id);
    }

    public function form(string $uuid)
    {
        $application = ppv04aVesselApplication::with(['user', 'vessel'])->findOrFail($uuid);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $meeting = ppv04aVesselMinuteMeeting::where('application_id', $application->id)->first();

        $message = $meeting
            ? ppv04aVesselMinuteMessage::where('minute_meeting_id', $meeting->id)->get()
            : collect();

        $discussion = $meeting
            ? ppv04aVesselMinuteDiscussion::where('minute_meeting_id', $meeting->id)->get()
            : collect();

        $otherMatters = $meeting
            ? ppv04aVesselMinuteOtherMatters::where('minute_meeting_id', $meeting->id)->get()
            : collect();

        $pemantauan = ppv04aVesselPemantauan::where('application_id', $application->id)->get();

        $laporan = ppv04aVesselLaporan::where('application_id', $application->id)->get();

        $lpi = ppv04aVesselLpi::where('application_id', $application->id)->first();

        // $logs = ppv04aVesselLog::where('application_id', $application->id)
        //     ->orderBy('created_at', 'desc')
        //     ->get();

        // $log = ppv04aVesselLog::where('application_id', $application->id)
        //     ->where('application_status_id', $application->application_status_id)
        //     ->where('is_active', 0)
        //     ->first();

        $negativeFeedbackLog = ppv04aVesselLog::where('application_id', $application->id)
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->whereIn('review_flag', ['0', 0])
                    ->orWhereIn('support_flag', ['0', 0]);
            })
            ->latest('created_at')
            ->first();

        $paymentItems = [
            'Yuran Pendaftaran' => 'Yuran Pendaftaran',
            'Yuran Pemeriksaan' => 'Yuran Pemeriksaan',
            'Yuran Lesen' => 'Yuran Lesen',
            'Yuran Lain-lain' => 'Yuran Lain-lain',
        ];

        return view('app.application.PP_PPV_04_A.m6s3_terimabayaran.form', compact(
            'application',
            'meeting',
            'message',
            'discussion',
            'otherMatters',
            'pemantauan',
            'laporan',
            'lpi',
            'logs',
            'paymentItems',
            'log',
            'negativeFeedbackLog'
        ));
    }

    public function store(Request $request, $id = null)
    {
        $validated = $request->validate([
            'uuid' => 'nullable|exists:ppv04a_vessel_application,id',
            'paymentReceiptNo' => 'required|string|max:255',
            'paymentReceipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:16384',
            'item_id' => 'required|array',
            'item_id.*' => 'required|string',
            'amount' => 'required|array',
            'amount.*' => 'required|numeric|min:0',
        ]);

        $applicationId = $id ?? $validated['uuid'] ?? null;

        if (is_null($applicationId)) {
            return redirect()->back()->with('error', 'Permohonan tidak dijumpai.')->withInput();
        }

        $application = ppv04aVesselApplication::find($applicationId);

        if (is_null($application)) {
            return redirect()->back()->with('error', 'Permohonan tidak dijumpai.')->withInput();
        }

        $nextStatus = CodeMaster::where('code', '125')
            ->where('type', 'ppv04a-BDN')
            ->first();

        if (is_null($nextStatus)) {
            Log::error("CodeMaster entry for code '125' and type 'ppv04a-BDN' not found. Cannot update application status.");

            return redirect()
                ->back()
                ->with('error', 'Status permohonan tidak dapat dikemaskini kerana rujukan tidak ditemui. Sila hubungi pentadbir.')
                ->withInput();
        }

        $applicationTypeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        if (is_null($applicationTypeId)) {
            Log::error("CodeMaster entry for code 'ppv04a-BDN' not found. Cannot update application type.");

            return redirect()
                ->back()
                ->with('error', 'Jenis permohonan tidak dapat dikemaskini kerana rujukan tidak ditemui. Sila hubungi pentadbir.')
                ->withInput();
        }

        $receiptPath = null;

        try {
            $receiptPath = $request->file('paymentReceipt')->store('payment_receipts', 'public');

            DB::transaction(function () use ($application, $applicationTypeId, $validated, $nextStatus, $receiptPath) {
                $payment = ppv04aVesselPayment::create([
                    'application_id' => $application->id,
                    'resit_no' => $validated['paymentReceiptNo'],
                    'resit_pic_path' => $receiptPath,
                    'created_by' => Auth::id(),
                ]);

                foreach ($validated['item_id'] as $index => $itemId) {
                    ppv04aVesselPaymentInfo::create([
                        'payment_id' => $payment->id,
                        'item' => $itemId,
                        'amount' => $validated['amount'][$index],
                        'created_by' => Auth::id(),
                    ]);
                }

                $application->update([
                    'application_type_id' => $applicationTypeId,
                    'application_status_id' => $nextStatus->id,
                    'updated_at' => now(),
                    'sequence_no' => '125',
                    'status' => 'Terimaan Bayaran Berjaya',
                ]);
            });

            return redirect()->route('permohonan-vesel.resit-pemasangan-tinplate.index')->with('success', 'Maklumat bayaran berjaya dihantar.');

        } catch (Throwable $e) {
            if ($receiptPath) {
                Storage::disk('public')->delete($receiptPath);
            }

            Log::error('Error submitting payment receipt.', [
                'message' => $e->getMessage(),
                'application_id' => $applicationId,
                'user_id' => Auth::id(),
                'request_inputs' => $request->except(['paymentReceipt']),
            ]);

            return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar maklumat bayaran. Sila cuba lagi.')->withInput();
        }
    }
}








//     // m6s3_terimabayaran
//     // app.application.PP_PPV_04_A.m6s3_terimabayaran.index
//     // app.application.PP_PPV_04_A.m6s3_terimabayaran.form

//     // public function index() {

//     //     return view('app.application.PP_PPV_04_A.index123', []);
//     // }

//     //  public function show() {

//     //     return view('app.application.PP_PPV_04_A.show123', []);
//     // }

//    /**
//     * List applications for Step 3 (Resit Bayaran & Pemasangan Tinplate)
//     * Routes:
//     * - GET no-pin-bayaran/resit-tinplate -> index
//     * View expects: uuid, no_kelulusan_perolehan, no_pendaftaran_vesel, no_rujukan,
//     *               status_permohonan, jenis_permohonan, tarikh_permohonan
//     * Falls back to stub data if DB not ready so UI keeps rendering.
//     */
//    public function index() {
//         try {
//             $applications = permohonan_04a::latest()->get();
//         } catch (\Throwable $e) {
//             Log::warning('permohonan_04a table not ready. Using stub data for resit index(): ' . $e->getMessage());
//             $applications = collect($this->fakeApplications());
//         }
//         return view('app.application.PP_PPV_04_A.m6s3_terimabayaran.index', compact('applications'));
//     }

//     /**
//      * Show Step 3 form by UUID.
//      * Routes:
//      * - GET no-pin-bayaran/resit-tinplate/form/{uuid}
//      *
//      * Provides stub application and payment items if DB not ready.
//      *
//      * Expected future DB design (commented):
//      * - Table: payments (or mppi_vessel_payments) with fields id, application_id, resit_no, resit_pic_path
//      * - Table: payment_infos (or mppi_vessel_payment_infos) with fields id, payment_id, item, amount
//      */
//     public function form($uuid) {
//         $application = null;
//         try {
//             if ($uuid) {
//                 $application = permohonan_04a::where('uuid', $uuid)->first();
//             }
//         } catch (\Throwable $e) {
//             Log::warning('permohonan_04a lookup failed in resit form(): ' . $e->getMessage());
//             $application = null;
//         }

//         if (empty($application)) {
//             $application = $this->makeFakeApplication($uuid);
//         }

//         // Static payment items for now; could be from CodeMaster later
//         $paymentItems = [
//             'Yuran Pendaftaran' => 'Yuran Pendaftaran',
//             'Yuran Pemeriksaan' => 'Yuran Pemeriksaan',
//             'Yuran Lesen'       => 'Yuran Lesen',
//             'Yuran Lain-lain'   => 'Yuran Lain-lain',
//         ];

//         return view('app.application.PP_PPV_04_A.m6s3_terimabayaran.form', compact('application', 'paymentItems'));
//     }

//     /**
//      * Handle payment receipt submission with dynamic line items.
//      * Routes:
//      * - POST no-pin-bayaran/resit-tinplate/submit -> store(Request)
//      * - POST no-pin-bayaran/resit-tinplate/store/{id} -> store(Request, $id)
//      *
//      * Validates and attempts file save + DB writes if available; otherwise acts as stub and redirects.
//      */
//     public function store(Request $request, $id = null)
//     {
//         $validated = $request->validate([
//             'uuid'             => 'nullable|string',
//             'paymentReceiptNo' => 'required|string|max:255',
//             'paymentReceipt'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:16384',
//             'item_id'          => 'required|array',
//             'item_id.*'        => 'required|string',
//             'amount'           => 'required|array',
//             'amount.*'         => 'required|numeric|min:0',
//         ]);

//         $uuid = $validated['uuid'] ?? null;
//         $receiptPath = null;

//         // Try to store file; ignore failures in migration phase
//         try {
//             if ($request->hasFile('paymentReceipt')) {
//                 $receiptPath = $request->file('paymentReceipt')->store('payment_receipts', 'public');
//             }
//         } catch (\Throwable $e) {
//             Log::warning('Skipping file save for paymentReceipt; storage may not be ready: ' . $e->getMessage());
//         }

//         try {
//             DB::beginTransaction();

//             // Attempt to persist to permohonan_04a-related tables when available
//             try {
//                 $application = null;
//                 if ($id) {
//                     $application = permohonan_04a::find($id);
//                 } elseif ($uuid) {
//                     $application = permohonan_04a::where('uuid', $uuid)->first();
//                 }

//                 if ($application) {
//                     // Example: Save into your payment tables once created
//                     // $payment = Payment::create([
//                     //     'application_id' => $application->id,
//                     //     'resit_no'       => $validated['paymentReceiptNo'],
//                     //     'resit_pic_path' => $receiptPath,
//                     //     'created_by'     => Auth::id(),
//                     // ]);
//                     // foreach ($validated['item_id'] as $i => $item) {
//                     //     PaymentInfo::create([
//                     //         'payment_id' => $payment->id,
//                     //         'item'       => $item,
//                     //         'amount'     => $validated['amount'][$i],
//                     //         'created_by' => Auth::id(),
//                     //     ]);
//                     // }

//                     // Optional: advance workflow fields on application
//                     // $application->sequence_no = 'M6S3';
//                     // $application->status = 'Terimaan Bayaran Berjaya';
//                     $application->save();
//                 }

//                 DB::commit();
//             } catch (\Throwable $e) {
//                 DB::rollBack();
//                 Log::warning('Skipping DB writes for resit; tables/columns may be missing: ' . $e->getMessage());
//             }

//             // Next step: Semakan & Pengesahan
//             if ($uuid) {
//                 return redirect()
//                     ->route('no-pin-bayaran.semakan-pengesahan.form', ['uuid' => $uuid])
//                     ->with('success', 'Maklumat bayaran diterima (stub).');
//             }

//             return back()->with('success', 'Maklumat bayaran diterima (stub).');
//         } catch (\Throwable $e) {
//             Log::error('Error in ResitPemasangan04AController@store: ' . $e->getMessage());
//             return back()->with('error', 'Ralat semasa menghantar maklumat.')->withInput();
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
