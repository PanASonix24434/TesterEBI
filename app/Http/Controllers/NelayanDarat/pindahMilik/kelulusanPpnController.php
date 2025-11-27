<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_vessel_inspection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class kelulusanPpnController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications approved by KCSPT, waiting for PPN final approval
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '310'); // Approved by KCSPT, waiting for PPN
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['310'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.8_kelulusanPpn.index', compact(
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

        // Get inspection record
        $inspection = darat_vessel_inspection::where('application_id', $application->id)
            ->latest()
            ->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.8_kelulusanPpn.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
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
                // Final approval - move to payment stage
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '311') // Approved by PPN - Waiting for payment
                    ->value('id');

                $application->update([
                    'application_status_id' => $statusId,
                    'is_approved' => 1,
                    'updated_by' => $userId,
                ]);

                darat_application_log::create([
                    'application_id' => $application->id,
                    'application_status_id' => $statusId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'remarks' => 'Diluluskan oleh PPN/JPLS. Permohonan berjaya diluluskan. ' . ($remarks ?? ''),
                ]);

            } else {
                // Reject application
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '304') // Rejected
                    ->value('id');

                $application->update([
                    'application_status_id' => $statusId,
                    'is_approved' => 0,
                    'updated_by' => $userId,
                ]);

                darat_application_log::create([
                    'application_id' => $application->id,
                    'application_status_id' => $statusId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'remarks' => 'Ditolak oleh PPN/JPLS. Sebab: ' . ($remarks ?? 'Tidak dinyatakan'),
                ]);
            }

            DB::commit();

            return redirect()->route('pindahMilik.kelulusanPpn-01.index')
                ->with('success', 'Keputusan telah disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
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

    public function viewTempDocument(Request $request)
    {
        try {
            $filePath = $request->query('path');

            if (!Storage::disk('public')->exists($filePath)) {
                abort(404, 'File not found');
            }

            $file = Storage::disk('public')->get($filePath);
            $mimeType = Storage::disk('public')->mimeType($filePath);

            return response($file, 200)->header('Content-Type', $mimeType);
        } catch (\Exception $e) {
            abort(500, 'Error retrieving file');
        }
    }
}
