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

class cetakanKadController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'VeselZonAB-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'VeselZonAB-BDN')->value('id');

        // Handle case where 'VeselZonAB-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'VeselZonAB-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            $applications = ZonABVesselApplication::where('sequence_no', 126)->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '126')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.BDN.pegawai.22_cetakanKad.index', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $log = ZonABVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

        return view('app.VeselZonAB.BDN.pegawai.22_cetakanKad.create', compact('application', 'log'));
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
            'successful_ssd' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $application = ZonABVesselApplication::findOrFail($id);

            // Double-check PIN for security
            if ($application->pin_no !== $request->pin_no) {
                return redirect()->back()->with('error', 'Pin tidak sah. Sila sahkan semula.');
            }

            // Find and update the vessel with the new SSD number
            $vessel = MppiVessel::find($application->vessel_id);
            if ($vessel) {
                $vessel->ssd_no = $request->ssd_no_baru; // Assuming the column is 'ssd_no'
                $vessel->save();
            } else {
                throw new \Exception('Vessel not found for this application.');
            }

            // Update application status to 'Kad Telah Dicetak'
            $status = CodeMaster::where('code', 'VeselZonAB-BDN-140')->firstOrFail();
            $application->application_status_id = $status->id;
            $application->sequence_no = 140;
            $application->save();

            // Create log entry
            ZonABVesselLog::create([
                'application_id' => $application->id,
                'application_status_id' => $status->id,
                'created_by' => Auth::id(),
                'ulasan' => 'Kad telah dicetak dengan No SSD Baru: ' . $request->ssd_no_baru,
            ]);

            DB::commit();

            return redirect()->route('mppi-vessel-application-veselzonab.generate-card.index')->with('success', 'Cetakan kad telah berjaya direkodkan.');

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

        return view('app.VeselZonAB.BDN.pegawai.22_cetakanKad.test', compact('application', 'lpi', 'laporan', 'ssd_no'));
    }
}
