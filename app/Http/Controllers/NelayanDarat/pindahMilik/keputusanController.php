<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\PindahMilikHebahanRecord;
use App\Models\PindahMilikAtfCondition;
use App\Models\darat_vessel_inspection;
use App\Models\darat_fault_record;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class keputusanController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications ready for PPW decision
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '307'); // Ready for PPW decision
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['307'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.5_keputusan.index', compact(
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

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.5_keputusan.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'decision' => 'required|in:APPROVE,REJECT,HEBAHAN,ATF',
            'remarks' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::with('pindahMilikOwnership')->findOrFail($id);
            $userId = auth()->id();

            $decision = $request->input('decision');
            $remarks = $request->input('remarks');

            switch ($decision) {
                case 'APPROVE':
                    // Direct approval - move to national level review
                    $statusId = CodeMaster::where('type', 'application_status')
                        ->where('code', '308') // Approved by PPW, waiting for FA(N)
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
                        'remarks' => 'Diluluskan oleh PPW. ' . ($remarks ?? ''),
                    ]);
                    break;

                case 'REJECT':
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
                        'remarks' => 'Ditolak oleh PPW. Sebab: ' . ($remarks ?? 'Tidak dinyatakan'),
                    ]);
                    break;

                case 'HEBAHAN':
                    // Requires Hebahan process (6 months)
                    $statusId = CodeMaster::where('type', 'application_status')
                        ->where('code', '320') // Hebahan process
                        ->value('id');

                    $application->update([
                        'application_status_id' => $statusId,
                        'updated_by' => $userId,
                    ]);

                    // Create Hebahan record
                    $hebahanStartDate = now();
                    $hebahanEndDate = now()->addMonths(6);

                    PindahMilikHebahanRecord::create([
                        'application_id' => $application->id,
                        'hebahan_start_date' => $hebahanStartDate,
                        'hebahan_end_date' => $hebahanEndDate,
                        'hebahan_status' => 'ACTIVE',
                        'vessel_no_pendaftaran' => $application->pindahMilikOwnership->vessel_no_pendaftaran,
                        'vessel_nama' => $application->pindahMilikOwnership->vessel_nama,
                        'vessel_zone' => $application->pindahMilikOwnership->vessel_zone,
                        'is_active' => 1,
                        'created_by' => $userId,
                    ]);

                    darat_application_log::create([
                        'application_id' => $application->id,
                        'application_status_id' => $statusId,
                        'created_by' => $userId,
                        'is_active' => true,
                        'remarks' => 'Permohonan memerlukan proses Hebahan selama 6 bulan. ' . ($remarks ?? ''),
                    ]);
                    break;

                case 'ATF':
                    // Requires ATF approval
                    $statusId = CodeMaster::where('type', 'application_status')
                        ->where('code', '330') // ATF process
                        ->value('id');

                    $application->update([
                        'application_status_id' => $statusId,
                        'updated_by' => $userId,
                    ]);

                    // Create ATF condition record
                    PindahMilikAtfCondition::create([
                        'application_id' => $application->id,
                        'atf_status' => 'PENDING',
                        'is_active' => 1,
                        'created_by' => $userId,
                    ]);

                    darat_application_log::create([
                        'application_id' => $application->id,
                        'application_status_id' => $statusId,
                        'created_by' => $userId,
                        'is_active' => true,
                        'remarks' => 'Permohonan memerlukan Authorization To Fish (ATF). ' . ($remarks ?? ''),
                    ]);
                    break;
            }

            DB::commit();

            return redirect()->route('pindahMilik.keputusan-01.index')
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

    public function viewFaultRecord(Request $request)
    {
        try {
            $userId = $request->query('user_id');
            $faultRecords = darat_fault_record::where('user_id', $userId)
                ->where('is_active', 1)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'fault_records' => $faultRecords,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving fault records',
            ], 500);
        }
    }
}
