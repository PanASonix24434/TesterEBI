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
use App\Models\VeselZonAB\ZonABVesselPaymentItem;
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
use Illuminate\Support\Str;

class terimaResitController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'PPV05B' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        // Handle case where 'PPV05B' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV05B' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '124')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.20_resitBayaran.index', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::find($id);

        if (!$application) {
            return redirect()->route('ppv-mppi-tt.payment-filling.index')
                ->with('error', 'Permohonan tidak dijumpai.');
        }

        // Get vessel data for BasicInfo
        $vessels = Vessel::find($application->vessel_id);

        // $meeting = ZonABVesselMinuteMeeting::where('application_id', $id)->first();

        // $message = ZonABVesselMinuteMessage::where('minute_meeting_id', $meeting->id)->get();

        // $discussion = ZonABVesselMinuteDiscussion::where('minute_meeting_id', $meeting->id)->get();

        // $otherMatters = ZonABVesselMinuteOtherMatters::where('minute_meeting_id', $meeting->id)->get();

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

        return view('app.VeselMppi.TT.pegawai.20_resitBayaran.create1', compact('application', 'vessels', 'pemantauan', 'laporan', 'lpi', 'logs', 'paymentItems'));
            //  'meeting', 'message', 'discussion', 'otherMatters',
    }

    public function save(Request $request, $id)
    {
        $application = ZonABVesselApplication::find($id);

        if (!$application) {
            return redirect()->route('ppv-mppi-tt.payment-filling.index')
                ->with('error', 'Permohonan tidak dijumpai.');
        }

        DB::beginTransaction();
        try {
            // Process all receipts using the helper method
            $result = $this->processReceipts($request, $application);

            // Get the next status code
            $nextStatus = CodeMaster::where('code', '125')->where('type', 'PPV05B')->first();
            
            if (!$nextStatus) {
                throw new \Exception('Status code 125 tidak dijumpai dalam CodeMaster.');
            }

            // Update application status
            $application->update([
                'application_status_id' => $nextStatus->id,
                'updated_at' => now(),
                'sequence_no' => '125',
                'status' => 'Terimaan Bayaran Berjaya',
            ]);

            DB::commit();

            $receiptCount = count($result['saved_ids']);
            $grandTotal = number_format($result['grand_total'], 2);

            return redirect()->route('ppv-mppi-tt.payment-filling.index')
                ->with('success', "{$receiptCount} resit bayaran berjaya disimpan. Jumlah keseluruhan: RM {$grandTotal}");

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e; // Let Laravel handle validation errors
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving payment receipts: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Ralat berlaku semasa menyimpan maklumat resit bayaran. Sila cuba lagi.')
                ->withInput();
        }
    }

    public function submit(Request $request, $id)
    {
        // Redirect to save method for backward compatibility
        return $this->save($request, $id);
    }

    /**
     * Process receipts with validation and custom error messages
     * Enhanced version with better error handling
     */
    private function processReceipts(Request $request, ZonABVesselApplication $application): array
    {
        $data = $request->validate([
            'receipts' => ['required', 'array', 'min:1'],
            'receipts.*.no' => ['required', 'string', 'max:100'],
            'receipts.*.date' => ['required', 'date'],
            'receipts.*.file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'receipts.*.items' => ['required', 'array', 'min:1'],
            'receipts.*.items.*.desc' => ['required', 'string', 'max:255'],
            'receipts.*.items.*.amount' => ['required', 'numeric', 'min:0'],
        ], [
            'receipts.required' => 'Sila tambah sekurang-kurangnya satu resit.',
            'receipts.*.no.required' => 'No. resit diperlukan.',
            'receipts.*.date.required' => 'Tarikh resit diperlukan.',
            'receipts.*.file.required' => 'Lampiran resit diperlukan.',
            'receipts.*.items.required' => 'Sila tambah sekurang-kurangnya satu item.',
            'receipts.*.items.*.desc.required' => 'Perihal item diperlukan.',
            'receipts.*.items.*.amount.required' => 'Amaun item diperlukan.',
        ]);

        $savedReceiptIds = [];
        $grandTotal = 0.0;

        foreach ($data['receipts'] as $idx => $receiptData) {
            // Handle file upload
            $receiptPath = null;
            if ($request->hasFile("receipts.{$idx}.file")) {
                $file = $request->file("receipts.{$idx}.file");
                $receiptPath = $file->store("payment_receipts/{$application->id}", 'public');
            }

            // Calculate total for this receipt
            $receiptTotal = 0.0;
            foreach ($receiptData['items'] as $item) {
                $receiptTotal += (float) $item['amount'];
            }

            // Save to ZonABVesselPayment (Header)
            $payment = ZonABVesselPayment::create([
                'application_id' => $application->id,
                'receipt_no' => $receiptData['no'],
                'receipt_date' => $receiptData['date'],
                'attachment_path' => $receiptPath,
                'total_amount' => $receiptTotal,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // Save each item for this receipt
            foreach ($receiptData['items'] as $item) {
                ZonABVesselPaymentItem::create([
                    'payment_id' => $payment->id,
                    'item' => $item['desc'],
                    'amount' => $item['amount'],
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
            }

            $savedReceiptIds[] = $payment->id;
            $grandTotal += $receiptTotal;
        }

        return [
            'saved_ids' => $savedReceiptIds,
            'grand_total' => $grandTotal,
        ];
    }
}






