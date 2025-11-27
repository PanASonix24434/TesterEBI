<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_payment_receipt;
use App\Models\darat_vessel_inspection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class semakanBayaranController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications with payment submitted, waiting for confirmation
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '312'); // Payment submitted
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['312'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.9_semakanBayaran.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }

    public function create(Request $request, $id)
    {
        $application = darat_application::with(['user', 'pindahMilikOwnership', 'applicationStatus'])
            ->findOrFail($id);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Get payment receipt
        $receipt = darat_payment_receipt::with('items')
            ->where('application_id', $application->id)
            ->where('is_active', true)
            ->first();

        // Get inspection record
        $inspection = darat_vessel_inspection::where('application_id', $application->id)
            ->latest()
            ->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.9_semakanBayaran.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'receipt',
            'inspection',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'decision' => 'required|in:APPROVE,REJECT',
            'remarks' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $decision = $request->input('decision');
            $remarks = $request->input('remarks');

            if ($decision === 'APPROVE') {
                // Payment confirmed - move to license printing
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '313') // Payment confirmed, ready for license printing
                    ->value('id');

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by' => $userId,
                ]);

                darat_application_log::create([
                    'application_id' => $application->id,
                    'application_status_id' => $statusId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'remarks' => 'Pembayaran disahkan. Sedia untuk cetakan lesen. ' . ($remarks ?? ''),
                ]);

            } else {
                // Reject payment - return to applicant
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '311') // Back to waiting for payment
                    ->value('id');

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by' => $userId,
                ]);

                // Deactivate the receipt
                $receipt = darat_payment_receipt::where('application_id', $application->id)->first();
                if ($receipt) {
                    $receipt->update(['is_active' => false]);
                    $receipt->items()->update(['is_active' => false]);
                }

                darat_application_log::create([
                    'application_id' => $application->id,
                    'application_status_id' => $statusId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'remarks' => 'Pembayaran ditolak. Sila kemaskini dan hantar semula. Sebab: ' . ($remarks ?? 'Tidak dinyatakan'),
                ]);
            }

            DB::commit();

            return redirect()->route('pindahMilik.semakanBayaran-01.index')
                ->with('success', 'Keputusan telah disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function viewReceipt(Request $request)
    {
        try {
            $applicationId = $request->query('application_id');
            $receipt = darat_payment_receipt::with('items')
                ->where('application_id', $applicationId)
                ->first();

            return response()->json([
                'success' => true,
                'receipt' => $receipt,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving receipt data',
            ], 500);
        }
    }

    public function viewInspection(Request $request)
    {
        try {
            $applicationId = $request->query('application_id');
            $inspection = darat_vessel_inspection::where('application_id', $applicationId)
                ->latest()
                ->first();

            return response()->json([
                'success' => true,
                'inspection' => $inspection,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving inspection data',
            ], 500);
        }
    }
}
