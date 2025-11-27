<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\PindahMilikOwnershipTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class pindaTarikhController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications ready for inspection scheduling
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '302'); // Waiting for inspection scheduling
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['302'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.2_pindaTarikh.index', compact(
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

        return view('app.NelayanDarat.pindahMilik.pegawai.2_pindaTarikh.create', compact(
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
            'inspection_date' => 'required|date|after:today',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $inspectionDate = $request->input('inspection_date');

            // Update application with inspection date
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', '303') // Inspection scheduled
                ->value('id');

            $application->update([
                'inspection_date' => $inspectionDate,
                'application_status_id' => $statusId,
                'updated_by' => $userId,
            ]);

            darat_application_log::create([
                'application_id' => $application->id,
                'application_status_id' => $statusId,
                'created_by' => $userId,
                'is_active' => true,
                'remarks' => 'Tarikh pemeriksaan ditetapkan: ' . \Carbon\Carbon::parse($inspectionDate)->format('d/m/Y'),
            ]);

            DB::commit();

            return redirect()->route('pindahMilik.pindaLpi-01.index')
                ->with('success', 'Tarikh pemeriksaan telah ditetapkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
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

    public function viewOwnershipTransfer(Request $request)
    {
        try {
            $applicationId = $request->query('application_id');
            $ownership = PindahMilikOwnershipTransfer::where('application_id', $applicationId)->first();

            return response()->json([
                'success' => true,
                'ownership' => $ownership,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving ownership data',
            ], 500);
        }
    }
}
