<?php

namespace App\Http\Controllers\VeselZonAB\BDN\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselMinuteDiscussion;
use App\Models\VeselZonAB\ZonABVesselMinuteMessage;
use App\Models\VeselZonAB\ZonABVesselMinuteMeeting;
use App\Models\VeselZonAB\MppiVesselMinuteOtherMatters;
use App\Models\VeselZonAB\ZonABVesselLaporan;
use App\Models\VeselZonAB\ZonABVesselPemantauan;
use App\Models\VeselZonAB\ZonABVesselLpi;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselPayment;
use App\Models\VeselZonAB\ZonABVesselPaymentInfo;
use App\Mail\JanaSuratKickoffMeeting;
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

class semakanBayaranController extends Controller
{
    public function index()
    {
        // 1. Get the ID for the 'VeselZonAB-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'VeselZonAB-BDN')->value('id');

        // Handle case where 'VeselZonAB-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'VeselZonAB-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '125')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.BDN.pegawai.21_semakBayaran.index', compact('reviews'));
    }

    public function create($encrypted_id)
    {
        try {
            // Decrypt the ID
            $id = decrypt($encrypted_id);
            
            $application = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

            $log = ZonABVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

            $payment = ZonABVesselPayment::with(['creator'])->where('application_id', $id)->first();

            $paymentInfo = collect(); // Initialize as empty collection
            if ($payment) {
                $paymentInfo = ZonABVesselPaymentInfo::where('payment_id', $payment->id)->get();
            }

            $laporan = ZonABVesselLaporan::where('application_id', $id)->first();

            $lpi = ZonABVesselLpi::where('application_id', $id)->first();

            $logs = ZonABVesselLog::with(['applicationStatus', 'creator'])
                ->where('application_id', $id)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('app.VeselZonAB.BDN.pegawai.21_semakBayaran.create', compact('application', 'log', 'payment', 'paymentInfo', 'laporan', 'lpi', 'logs'));
        } catch (\Exception $e) {
            Log::error('Error decrypting ID in semakanBayaranController: ' . $e->getMessage());
            return redirect()->route('mppi-vessel-application-veselzonab.payment-confirm.index')
                ->with('error', 'Invalid or corrupted link. Please try again.');
        }
    }

    public function save(Request $request)
    {
        $request->validate([
            'review_status' => 'required|boolean',
            'ulasan' => 'required_if:review_status,0|string|nullable',
        ]);

        $application = ZonABVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $log = ZonABVesselLog::updateOrCreate(
            [
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Only one draft per user per application
            ],
            [
                'application_status_id' => $application->application_status_id,
                'review_flag' => $validated['review_status'],
                'sequence_no' => '125',
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]
        );

        return redirect()->route('mppi-vessel-application-veselzonab.payment-confirm.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request)
    {

        $application = ZonABVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $log = ZonABVesselLog::where([
            'application_id' => $application->id,
            'sequence_no' => '125',
            'is_active' => 0,
        ])->first();
        
        if ($log) {
            $log->update([
                'application_status_id' => $application->application_status_id,
                'review_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'is_active' => 1,
                'created_at' => now(),
            ]);
        } else {
            $log = ZonABVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 1,
                'application_status_id' => $application->application_status_id,
                'review_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        }

        if ($validated['review_status'] == '1') {
            $application->update([
                'application_status_id' => CodeMaster::where('code', '126')->where('type', 'VeselZonAB-BDN')->first()->id,
                'updated_at' => now(),
                'sequence_no' => '126',
                'status' => 'Semakan Berjaya',
            ]);
        } else {
            $application->update([
                // Do NOT update application_status_id
                'updated_at' => now(),
                'sequence_no' => '100', // or your chosen value for 'incomplete'
                'status' => 'Tidak Lengkap',
            ]);
        }

        return redirect()->route('mppi-vessel-application-veselzonab.payment-confirm.index')->with('success', 'Semakan berjaya disimpan!');
    }
}
