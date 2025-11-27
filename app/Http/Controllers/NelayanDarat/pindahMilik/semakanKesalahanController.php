<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_fault_record;
use App\Models\darat_vessel_inspection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class semakanKesalahanController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications ready for violation check (after LPI inspection)
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '306'); // After LPI inspection completed
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['306'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.4_semakanKesalahan.index', compact(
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

        // Get fault records for the old owner
        $faultRecords = darat_fault_record::where('user_id', $application->user_id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.4_semakanKesalahan.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'inspection',
            'faultRecords',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $hasFault = $request->input('has_fault'); // YES or NO
            $remarks = $request->input('remarks');

            // Move to next stage regardless - KDP just records the findings
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '307') // Ready for PPW decision
                ->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'updated_by' => $userId,
            ]);

            $remarksText = $hasFault === 'YES'
                ? 'Rekod kesalahan ditemui. ' . ($remarks ?? '')
                : 'Tiada rekod kesalahan ditemui. ' . ($remarks ?? '');

            darat_application_log::create([
                'application_id' => $application->id,
                'application_status_id' => $statusId,
                'created_by' => $userId,
                'is_active' => true,
                'remarks' => $remarksText,
            ]);

            DB::commit();

            return redirect()->route('pindahMilik.semakanKesalahan-01.index')
                ->with('success', 'Semakan kesalahan telah disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function createFaultRecord(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:darat_applications,id',
            'fault_type' => 'required|string',
            'fault_description' => 'required|string',
            'fault_date' => 'required|date',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($request->input('application_id'));
            $userId = auth()->id();

            darat_fault_record::create([
                'user_id' => $application->user_id,
                'application_id' => $application->id,
                'fault_type' => $request->input('fault_type'),
                'description' => $request->input('fault_description'),
                'fault_date' => $request->input('fault_date'),
                'is_active' => 1,
                'created_by' => $userId,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rekod kesalahan berjaya ditambah',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ralat: ' . $e->getMessage(),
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
