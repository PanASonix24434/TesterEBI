<?php

namespace App\Http\Controllers\PP_PPV_04_A;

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
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;


class LesenGeranFizikal04AController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // $applications = ppv04aVesselApplication::where('sequence_no', 126)->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m6s5_cetaklesen.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '126')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m6s5_cetaklesen.index', compact('applications'));
    }

    public function form($id)
    {
        $application = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $log = ppv04aVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        return view('app.application.PP_PPV_04_A.m6s5_cetaklesen.form', compact('application', 'logs'));
    }

    public function verifyPin(Request $request, $id)
    {


        try {
            $request->validate([
                'pin' => 'required|string',
            ]);

            $application = ppv04aVesselApplication::findOrFail($id);

            if ($application->pin_no === $request->pin) {
                return response()->json(['success' => true]);
            }

            return response()->json(['success' => false, 'message' => 'Pin tidak sah.'], 422);

        } catch (\Exception $e) {
            Log::error('PIN Verification Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat pada pelayan: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request, ?string $id = null)
    {
        $validated = $request->validate([
            'pin_no' => 'required|string',
            'application_id' => 'nullable|string',
            'ssd_attempts' => 'required|array|min:1',
            'ssd_attempts.*.ssd_no' => 'required|string',
            'ssd_attempts.*.status' => 'nullable|string',
        ]);

        $applicationId = $id ?? $validated['application_id'] ?? null;

        if (empty($applicationId)) {
            Log::error('LesenGeranFizikal04AController@store called without an application identifier.');
            return redirect()->back()->with('error', 'Permohonan tidak ditemui.')->withInput();
        }

        $application = ppv04aVesselApplication::with('vessel')->find($applicationId);

        if (is_null($application)) {
            Log::error('Application not found for Cetakan Kad submission.', [
                'application_id' => $applicationId,
            ]);
            return redirect()->back()->with('error', 'Permohonan tidak ditemui.')->withInput();
        }

        if ($application->pin_no !== $validated['pin_no']) {
            return redirect()->back()->with('error', 'Pin tidak sah. Sila sahkan semula.')->withInput();
        }

        $attempts = collect($validated['ssd_attempts'])->map(function ($attempt) {
            return [
                'ssd_no' => $attempt['ssd_no'],
                'status' => strtolower($attempt['status'] ?? 'pending'),
            ];
        });

        $successfulAttempt = $attempts->firstWhere('status', 'success');

        if (is_null($successfulAttempt)) {
            return redirect()->back()->with('error', 'Sila pilih percubaan cetakan yang berjaya sebelum menghantar.')->withInput();
        }

        try {
            DB::transaction(function () use ($application, $successfulAttempt) {
                $vessel = $application->vessel;

                if (is_null($vessel)) {
                    throw new \RuntimeException('Vessel not found for this application.');
                }

                //dont ever give no ssd to vesel
                // $vessel->ssd_no = $successfulAttempt['ssd_no'];
                // $vessel->save();

                $status = CodeMaster::where('type', 'ppv04a-BDN')
                    ->where('code', '140')
                    ->first();

                if (is_null($status)) {
                    throw new \RuntimeException("Kod status 'ppv04a-BDN' dengan kod '140' tidak dikonfigurasi.");
                }

                if (Schema::hasColumn($application->getTable(), 'ssd_no')) {
                    $application->ssd_no = $successfulAttempt['ssd_no'];
                } else {
                    Log::warning('Column ssd_no is missing from ppv04a_vessel_application table. Skipping assignment.');
                }
                $application->application_status_id = $status->id;
                $application->sequence_no = '140';
                $application->status = 'Kad Telah Dicetak';
                $application->updated_by = Auth::id();
                $application->save();

                ppv04aVesselLog::create([
                    'application_id' => $application->id,
                    'application_status_id' => $status->id,
                    'sequence_no' => '140',
                    'remarks' => 'Cetakan kad berjaya dengan No SSD Baru: ' . $successfulAttempt['ssd_no'],
                    'created_by' => Auth::id(),
                    'is_active' => 1,
                ]);
            });

            return redirect()->route('permohonan-vesel.lesen-geran-fizikal.index')->with('success', 'Cetakan kad telah berjaya direkodkan.');

        } catch (\Throwable $e) {
            Log::error('Card Generation Submit Error', [
                'error' => $e->getMessage(),
                'application_id' => $application->id ?? $applicationId,
                'request_context' => [
                    'application_id' => $request->input('application_id'),
                    'user_id' => Auth::id(),
                    'attempts' => $attempts->toArray(),
                    'url' => $request->fullUrl(),
                    'ip' => $request->ip(),
                ],
                'exception' => $e,
            ]);

            return redirect()->back()->with('error', 'Gagal merekodkan cetakan kad. Sila cuba lagi.')->withInput();
        }
    }

    public function printCard(Request $request, $id)
    {
        $ssd_no = $request->query('ssd_no_baru');

        $application = ppv04aVesselApplication::with(['user', 'vessel'])->findOrFail($id);

        $lpi = ppv04aVesselLpi::where('application_id', $id)->first();

        $laporan = ppv04aVesselLaporan::where('application_id', $id)->first();

        // Manually update the vessel's ssd_no for the print view
        if ($application->vessel) {
            $application->vessel->ssd_no = $ssd_no;
        }

        return view('app.application.PP_PPV_04_A.m6s5_cetaklesen.form', compact('application', 'lpi', 'laporan', 'ssd_no'));
    }
}



// class LesenGeranFizikal04AController extends Controller {

//     public function index()
//     {
//         // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
//         $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

//         // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
//         if (is_null($ppv04aTtCodeId)) {
//             Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
//             // Return an empty paginated collection to prevent errors on the view
//             $applications = ppv04aVesselApplication::where('sequence_no', 126)->paginate(10); // Return empty paginator
//         }

//         // 2. Build the main query, chaining all filters and eager loads
//         // before calling paginate()
//         $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
//             ->where('application_type_id', $ppv04aTtCodeId)
//             ->where('sequence_no', '126')
//             ->orderBy('created_at', 'desc')
//             ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

//         return view('app.application.PP_PPV_04_A.m6s5_cetaklesen.index', compact('reviews'));
//     }

//     public function form($id)
//     {
//         $application = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

//         $log = ppv04aVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

//         return view('app.application.PP_PPV_04_A.m6s5_cetaklesen.form', compact('application', 'log'));
//     }

//     public function verifyPin(Request $request, $id)
//     {


//         try {
//             $request->validate([
//                 'pin' => 'required|string',
//             ]);

//             $application = ppv04aVesselApplication::findOrFail($id);

//             if ($application->pin_no === $request->pin) {
//                 return response()->json(['success' => true]);
//             }

//             return response()->json(['success' => false, 'message' => 'Pin tidak sah.'], 422);

//         } catch (\Exception $e) {
//             Log::error('PIN Verification Error: ' . $e->getMessage());
//             return response()->json(['success' => false, 'message' => 'Ralat pada pelayan: ' . $e->getMessage()], 500);
//         }
//     }

//     public function store(Request $request, ?string $id = null)
//     {
//         $validated = $request->validate([
//             'pin_no' => 'required|string',
//             'application_id' => 'nullable|string',
//             'ssd_attempts' => 'required|array|min:1',
//             'ssd_attempts.*.ssd_no' => 'required|string',
//             'ssd_attempts.*.status' => 'nullable|string',
//         ]);

//         $applicationId = $id ?? $validated['application_id'] ?? null;

//         if (empty($applicationId)) {
//             Log::error('LesenGeranFizikal04AController@store called without an application identifier.');
//             return redirect()->back()->with('error', 'Permohonan tidak ditemui.')->withInput();
//         }

//         $application = ppv04aVesselApplication::with('vessel')->find($applicationId);

//         if (is_null($application)) {
//             Log::error('Application not found for Cetakan Kad submission.', [
//                 'application_id' => $applicationId,
//             ]);
//             return redirect()->back()->with('error', 'Permohonan tidak ditemui.')->withInput();
//         }

//         if ($application->pin_no !== $validated['pin_no']) {
//             return redirect()->back()->with('error', 'Pin tidak sah. Sila sahkan semula.')->withInput();
//         }

//         $attempts = collect($validated['ssd_attempts'])->map(function ($attempt) {
//             return [
//                 'ssd_no' => $attempt['ssd_no'],
//                 'status' => strtolower($attempt['status'] ?? 'pending'),
//             ];
//         });

//         $successfulAttempt = $attempts->firstWhere('status', 'success');

//         if (is_null($successfulAttempt)) {
//             return redirect()->back()->with('error', 'Sila pilih percubaan cetakan yang berjaya sebelum menghantar.')->withInput();
//         }

//         DB::beginTransaction();
//         try {
//             $vessel = $application->vessel;

//             if (is_null($vessel)) {
//                 throw new \RuntimeException('Vessel not found for this application.');
//             }

//             // $vessel->ssd_no = $successfulAttempt['ssd_no'];
//             // $vessel->save();

//             // $status = CodeMaster::where('code', 'ppv04a-BDN-140')->first();

//             // if (is_null($status)) {
//             //     throw new \RuntimeException("Kod status 'ppv04a-BDN-140' tidak dikonfigurasi.");
//             // }

//             $vessel->ssd_no = $successfulAttempt['ssd_no'];
//             $vessel->save();

//             $status = CodeMaster::where('type', 'ppv04a-BDN')
//                 ->where('code', '140')
//                 ->first();

//             if (is_null($status)) {
//                 throw new \RuntimeException("Kod status 'ppv04a-BDN' dengan kod '140' tidak dikonfigurasi.");
//             }

//             $application->application_status_id = $status->id;
//             $application->sequence_no = '140';
//             $application->status = 'Kad Telah Dicetak';
//             $application->updated_by = Auth::id();
//             $application->save();

//             ppv04aVesselLog::create([
//                 'application_id' => $application->id,
//                 'application_status_id' => $status->id,
//                 'sequence_no' => '140',
//                 'remarks' => 'Cetakan kad berjaya dengan No SSD Baru: ' . $successfulAttempt['ssd_no'],
//                 'created_by' => Auth::id(),
//                 'is_active' => 1,
//             ]);

//             DB::commit();

//             return redirect()->route('permohonan-vesel.lesen-geran-fizikal.index')->with('success', 'Cetakan kad telah berjaya direkodkan.');

//         } catch (\Throwable $e) {
//             DB::rollBack();

//             Log::error('Card Generation Submit Error', [
//                 'error' => $e->getMessage(),
//                 'application_id' => $application->id ?? $applicationId,
//             ]);

//             return redirect()->back()->with('error', 'Gagal merekodkan cetakan kad. Sila cuba lagi.')->withInput();
//         }
//     }

//     public function printCard(Request $request, $id)
//     {
//         $ssd_no = $request->query('ssd_no_baru');

//         $application = ppv04aVesselApplication::with(['user', 'vessel'])->findOrFail($id);

//         $lpi = ppv04aVesselLpi::where('application_id', $id)->first();

//         $laporan = ppv04aVesselLaporan::where('application_id', $id)->first();

//         // Manually update the vessel's ssd_no for the print view
//         if ($application->vessel) {
//             $application->vessel->ssd_no = $ssd_no;
//         }

//         return view('app.application.PP_PPV_04_A.m6s5_cetaklesen.form', compact('application', 'lpi', 'laporan', 'ssd_no'));
//     }
// }

