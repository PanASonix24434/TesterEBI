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

class terimaResitController extends Controller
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
            ->where('sequence_no', '124')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.BDN.pegawai.20_resitBayaran.index', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::find($id);

        // $meeting = ZonABVesselMinuteMeeting::where('application_id', $id)->first();

        // $message = ZonABVesselMinuteMessage::where('minute_meeting_id', $meeting->id)->get();

        // $discussion = ZonABVesselMinuteDiscussion::where('minute_meeting_id', $meeting->id)->get();

        // $otherMatters = MppiVesselMinuteOtherMatters::where('minute_meeting_id', $meeting->id)->get();

        $pemantauan = ZonABVesselPemantauan::where('application_id', $id)->get();

        $laporan = ZonABVesselLaporan::where('application_id', $id)->get();

        $lpi = ZonABVesselLpi::where('application_id', $id)->first();

        $logs = ZonABVesselLog::where('application_id', $id)->orderBy('created_at', 'desc')->get();

        $paymentItems = [
            'Yuran Pendaftaran' => 'Yuran Pendaftaran',
            'Yuran Pemeriksaan' => 'Yuran Pemeriksaan',
            'Yuran Lesen' => 'Yuran Lesen',
            'Yuran Lain-lain' => 'Yuran Lain-lain',
        ];

        return view('app.VeselZonAB.BDN.pegawai.20_resitBayaran.test', compact('application','pemantauan', 'laporan', 'lpi', 'logs', 'paymentItems'));
            //  'meeting', 'message', 'discussion', 'otherMatters',
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::find($id);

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

            // Save to ZonABVesselPayment
            $payment = ZonABVesselPayment::create([
                'application_id' => $application->id,
                'resit_no' => $validated['paymentReceiptNo'],
                'resit_pic_path' => $receiptPath,
                'created_by' => Auth::id(),
            ]);

            // Save to ZonABVesselPaymentInfo
            foreach ($validated['item_id'] as $index => $itemId) {
                ZonABVesselPaymentInfo::create([
                    'payment_id' => $payment->id,
                    'item' => $itemId,
                    'amount' => $validated['amount'][$index],
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            $application->update([
                'application_status_id' => CodeMaster::where('code', '125')->where('type', 'VeselZonAB-BDN')->first()->id,
                'updated_at' => now(),
                'sequence_no' => '125',
                'status' => 'Terimaan Bayaran Berjaya',
            ]);

            return redirect()->route('mppi-vessel-application-veselzonab.payment-filling.index')->with('success', 'Maklumat bayaran berjaya dihantar.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error submitting payment: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar maklumat bayaran. Sila cuba lagi.')->withInput();
        }
    }
}
