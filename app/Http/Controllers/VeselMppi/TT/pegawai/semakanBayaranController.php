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

class semakanBayaranController extends Controller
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
            ->where('sequence_no', '125')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.21_semakBayaran.index', compact('reviews'));
    }

    public function create($encrypted_id)
    {
        try {
            // Decrypt the ID
            $id = decrypt($encrypted_id);
            
            // Load application with related data
            $application = ZonABVesselApplication::with([
                'user', 
                'vessel', 
                'applicationStatus',
                'applicationType'
            ])->findOrFail($id);

            // Get the current active log
            $log = ZonABVesselLog::where('application_id', $id)
                ->where('application_status_id', $application->application_status_id)
                ->where('is_active', 0)
                ->orderBy('created_at', 'desc')
                ->first();

            // Load payment with items and creator
            $payment = ZonABVesselPayment::with(['creator', 'items'])
                ->where('application_id', $id)
                ->first();

            // Get payment items (for backward compatibility)
            $paymentInfo = collect(); // Initialize as empty collection
            if ($payment) {
                $paymentInfo = $payment->items;
            }

            // Load laporan and lpi
            $laporan = ZonABVesselLaporan::where('application_id', $id)->first();
            $lpi = ZonABVesselLpi::where('application_id', $id)->first();

            // Get all logs for status history
            $logs = ZonABVesselLog::with(['applicationStatus', 'creator'])
                ->where('application_id', $id)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('app.VeselMppi.TT.pegawai.21_semakBayaran.create', compact('application', 'log', 'payment', 'paymentInfo', 'laporan', 'lpi', 'logs'));
        } catch (\Exception $e) {
            Log::error('Error in semakanBayaranController@create: ' . $e->getMessage());
            return redirect()->route('ppv-mppi-tt.payment-confirm.index')
                ->with('error', 'Invalid or corrupted link. Please try again.');
        }
    }

    public function save(Request $request, $id)
    {
        $request->validate([
            'review_status' => 'required|boolean',
            'ulasan' => 'required_if:review_status,0|string|nullable',
        ]);

        $application = ZonABVesselApplication::findOrFail($id);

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

        return redirect()->route('ppv-mppi-tt.payment-confirm.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        // Validate based on review_status
        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'payment_confirmation' => 'required_if:review_status,1|in:1,0|nullable',
            'ulasan' => 'required|string|max:1000',
        ]);

        // Check if there's an existing draft log
        $log = ZonABVesselLog::where([
            'application_id' => $application->id,
            'sequence_no' => '125',
            'is_active' => 0,
        ])->first();
        
        // Prepare log data
        $logData = [
            'application_status_id' => $application->application_status_id,
            'review_flag' => $validated['review_status'],
            'remarks' => $validated['ulasan'],
            'is_active' => 1,
            'updated_at' => now(),
        ];

        // Add payment_flag if review_status is 1 (Lengkap)
        if ($validated['review_status'] == '1') {
            $logData['payment_flag'] = $validated['payment_confirmation'];
        }
        
        if ($log) {
            $log->update($logData);
        } else {
            $logData['application_id'] = $application->id;
            $logData['created_by'] = Auth::user()->id;
            $logData['sequence_no'] = '125';
            $logData['created_at'] = now();
            $log = ZonABVesselLog::create($logData);
        }

        // Update application status based on review and payment confirmation
        if ($validated['review_status'] == '1') {
            // If review is complete, check payment confirmation
            if ($validated['payment_confirmation'] == '1') {
                // Payment confirmed - move to next sequence
                $nextStatus = CodeMaster::where('code', '126')->where('type', 'PPV05B')->first();
                $application->update([
                    'application_status_id' => $nextStatus ? $nextStatus->id : $application->application_status_id,
                    'updated_at' => now(),
                    'sequence_no' => '126',
                    'status' => 'Pembayaran Disahkan',
                ]);
            } else {
                // Payment not confirmed - return to payment submission
                $application->update([
                    'updated_at' => now(),
                    'sequence_no' => '124', // Back to payment submission
                    'status' => 'Pembayaran Tidak Sah',
                ]);
            }
        } else {
            // Review not complete - return to earlier stage
            $application->update([
                'updated_at' => now(),
                'sequence_no' => '100', // or your chosen value for 'incomplete'
                'status' => 'Tidak Lengkap',
            ]);
        }

        return redirect()->route('ppv-mppi-tt.payment-confirm.index')->with('success', 'Semakan bayaran berjaya disimpan!');
    }
}






