<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselMinuteDiscussion;
use App\Models\VeselZonAB\ZonABVesselMinuteMessage;
use App\Models\VeselZonAB\ZonABVesselMinuteMeeting;
use App\Models\VeselZonAB\ZonABVesselMinuteOtherMatters;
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

class cetakanKadController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'PPV05B' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        // Handle case where 'PPV05B' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV05B' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            $applications = ZonABVesselApplication::where('sequence_no', 126)->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '126')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.22_cetakanKad.index', compact('reviews'));
    }

    public function create($id)
    {
        // Load application with related data
        $application = ZonABVesselApplication::with([
            'user',
            'vessel',
            'applicationStatus',
            'applicationType'
        ])->findOrFail($id);

        // Get the current draft log
        $log = ZonABVesselLog::where('application_id', $id)
            ->where('application_status_id', $application->application_status_id)
            ->where('is_active', 0)
            ->orderBy('created_at', 'desc')
            ->first();

        // Load laporan and lpi for the tabs
        $laporan = ZonABVesselLaporan::where('application_id', $id)->first();
        $lpi = ZonABVesselLpi::where('application_id', $id)->first();

        // Get all logs for status history
        $logs = ZonABVesselLog::with(['applicationStatus', 'creator'])
            ->where('application_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.VeselMppi.TT.pegawai.22_cetakanKad.create', compact('application', 'log', 'laporan', 'lpi', 'logs'));
    }

    public function verifyPin(Request $request, $id)
    {


        try {
            $request->validate([
                'pin' => 'required|string',
            ]);

            $application = ZonABVesselApplication::findOrFail($id);

            if ($application->pin_no === $request->pin) {
                return response()->json(['success' => true]);
            }

            return response()->json(['success' => false, 'message' => 'Pin tidak sah.'], 422);

        } catch (\Exception $e) {
            Log::error('PIN Verification Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat pada pelayan: ' . $e->getMessage()], 500);
        }
    }

    public function submit(Request $request, $id)
    {
        $request->validate([
            'pin_no' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $application = ZonABVesselApplication::findOrFail($id);

            // Double-check PIN for security
            if ($application->pin_no !== $request->pin_no) {
                return redirect()->back()->with('error', 'Pin tidak sah. Sila sahkan semula.');
            }

            // Note: The card printing system with serial numbers is handled by the partial
            // The successful print is tracked in the frontend before submission
            // The vessel's card has been printed and this submission confirms the completion

            // Update application status to 'Kad Telah Dicetak'
            $nextStatus = CodeMaster::where('code', '126')
                ->where('type', 'PPV05B')
                ->first();
            
            if ($nextStatus) {
                $application->application_status_id = $nextStatus->id;
                $application->sequence_no = '127'; // Next sequence after card printing
                $application->status = 'Kad Telah Dicetak';
                $application->save();

                // Create log entry
                ZonABVesselLog::create([
                    'application_id' => $application->id,
                    'application_status_id' => $nextStatus->id,
                    'sequence_no' => '127',
                    'created_by' => Auth::id(),
                    'is_active' => 1,
                    'remarks' => 'Kad telah berjaya dicetak dan direkodkan.',
                    'created_at' => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('ppv-mppi-tt.generate-card.index')
                ->with('success', 'Cetakan kad telah berjaya direkodkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Card Generation Submit Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal merekodkan cetakan kad. Sila cuba lagi.');
        }
    }

    public function printCard(Request $request, $id)
    {
        $ssd_no = $request->query('ssd_no_baru');

        $application = ZonABVesselApplication::with(['user', 'vessel'])->findOrFail($id);

        $lpi = ZonABVesselLpi::where('application_id', $id)->first();

        $laporan = ZonABVesselLaporan::where('application_id', $id)->first();
        
        // Manually update the vessel's ssd_no for the print view
        if ($application->vessel) {
            $application->vessel->ssd_no = $ssd_no;
        }

        return view('app.VeselMppi.TT.pegawai.22_cetakanKad.test', compact('application', 'lpi', 'laporan', 'ssd_no'));
    }
}






