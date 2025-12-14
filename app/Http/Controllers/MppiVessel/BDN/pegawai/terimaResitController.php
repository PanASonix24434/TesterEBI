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

class terimaResitController extends Controller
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
            ->where('sequence_no', '124')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.BDN.pegawai.20_resitBayaran.index', compact('reviews'));
    }

    public function create($id)
    {
        $application = MppiVesselApplication::find($id);

        $meeting = MppiVesselMinuteMeeting::where('application_id', $id)->first();

        $message = MppiVesselMinuteMessage::where('minute_meeting_id', $meeting->id)->get();

        $discussion = MppiVesselMinuteDiscussion::where('minute_meeting_id', $meeting->id)->get();

        $otherMatters = MppiVesselMinuteOtherMatters::where('minute_meeting_id', $meeting->id)->get();

        $pemantauan = MppiVesselPemantauan::where('application_id', $id)->get();

        $laporan = MppiVesselLaporan::where('application_id', $id)->get();

        $lpi = MppiVesselLpi::where('application_id', $id)->first();

        $logs = MppiVesselLog::where('application_id', $id)->orderBy('created_at', 'desc')->get();

        $paymentItems = [
            'Yuran Pendaftaran' => 'Yuran Pendaftaran',
            'Yuran Pemeriksaan' => 'Yuran Pemeriksaan',
            'Yuran Lesen' => 'Yuran Lesen',
            'Yuran Lain-lain' => 'Yuran Lain-lain',
        ];

        return view('app.mppiVessel.BDN.pegawai.20_resitBayaran.test', compact('application',
            'meeting', 'message', 'discussion', 'otherMatters', 'pemantauan', 'laporan', 'lpi', 'logs', 'paymentItems'));
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::find($id);

        $validated = $request->validate([
            'paymentReceiptNo' => 'required|string|max:255',
            'paymentReceipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:16384',
            'item_id' => 'required|array',
            'item_id.*' => 'required|string',
            'amount' => 'required|array',
            'amount.*' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Handle file upload
            $receiptPath = $request->file('paymentReceipt')->store('payment_receipts', 'public');

            // Save to MppiVesselPayment
            $payment = MppiVesselPayment::create([
                'application_id' => $application->id,
                'resit_no' => $validated['paymentReceiptNo'],
                'resit_pic_path' => $receiptPath,
                'created_by' => Auth::id(),
            ]);

            // Save to MppiVesselPaymentInfo
            foreach ($validated['item_id'] as $index => $itemId) {
                MppiVesselPaymentInfo::create([
                    'payment_id' => $payment->id,
                    'item' => $itemId,
                    'amount' => $validated['amount'][$index],
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            $application->update([
                'application_status_id' => CodeMaster::where('code', '125')->where('type', 'MPPI-BDN')->first()->id,
                'updated_at' => now(),
                'sequence_no' => '125',
                'status' => 'Terimaan Bayaran Berjaya',
            ]);

            return redirect()->route('mppi-vessel-application-bdn.payment-filling.index')->with('success', 'Maklumat bayaran berjaya dihantar.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error submitting payment: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar maklumat bayaran. Sila cuba lagi.')->withInput();
        }
    }
}