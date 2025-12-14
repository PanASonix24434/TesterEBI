<?php

namespace App\Http\Controllers\MppiVessel\BDN\pegawai;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselMinuteDiscussion;
use App\Models\MPPI_Vessel\MppiVesselMinuteMessage;
use App\Models\MPPI_Vessel\MppiVesselMinuteMeeting;
use App\Models\MPPI_Vessel\MppiVesselMinuteOtherMatters;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
use App\Models\MPPI_Vessel\MppiVesselPemantauan;
use App\Models\MPPI_Vessel\MppiVesselLpi;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\MPPI_Vessel\MppiVesselPayment;
use App\Models\MPPI_Vessel\MppiVesselPaymentInfo;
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
        // 1. Get the ID for the 'MPPI-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('name', 'Vesel MPPI (Bina Dalam Negara)')->first()->id;

        // Handle case where 'MPPI-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'MPPI-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return MppiVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '125')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.BDN.pegawai.21_semakBayaran.index', compact('reviews'));
    }

    public function create($encrypted_id)
    {
        try {
            // Decrypt the ID
            $id = decrypt($encrypted_id);
            
            $application = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

            $log = MppiVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

            $payment = MppiVesselPayment::with(['creator'])->where('application_id', $id)->first();

            $paymentInfo = MppiVesselPaymentInfo::where('payment_id', $payment->id)->get();

            return view('app.mppiVessel.BDN.pegawai.21_semakBayaran.create', compact('application', 'log', 'payment', 'paymentInfo'));
        } catch (\Exception $e) {
            Log::error('Error decrypting ID in semakanBayaranController: ' . $e->getMessage());
            return redirect()->route('mppi-vessel-application-bdn.payment-confirm.index')
                ->with('error', 'Invalid or corrupted link. Please try again.');
        }
    }

    public function save(Request $request)
    {
        $request->validate([
            'review_status' => 'required|boolean',
            'ulasan' => 'required_if:review_status,0|string|nullable',
        ]);

        $application = MppiVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $log = MppiVesselLog::updateOrCreate(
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

        return redirect()->route('mppi-vessel-application-bdn.payment-confirm.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request)
    {

        $application = MppiVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $log = MppiVesselLog::where([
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
            $log = MppiVesselLog::create([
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
                'application_status_id' => CodeMaster::where('code', '126')->where('type', 'MPPI-BDN')->first()->id,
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

        return redirect()->route('mppi-vessel-application-bdn.payment-confirm.index')->with('success', 'Semakan berjaya disimpan!');
    }
}