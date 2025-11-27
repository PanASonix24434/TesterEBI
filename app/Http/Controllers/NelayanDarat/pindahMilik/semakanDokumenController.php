<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_document;
use App\Models\PindahMilikOwnershipTransfer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class semakanDokumenController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications for FA(D) to review
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->whereIn('code', ['301', '305']); // New applications or resubmitted
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['301', '305'];
        $negativeFeedback = ['301-1'];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.1_semakanDokumen.index', compact(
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

        // Get documents from darat_documents table
        $documents = darat_document::where('application_id', $application->id)
            ->where('is_active', true)
            ->get();

        // Get application logs
        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.1_semakanDokumen.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'documents',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $decision = $request->input('decision'); // APPROVE or REJECT
            $remarks = $request->input('remarks');

            if ($decision === 'APPROVE') {
                // Move to next stage - Schedule Inspection
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '302') // Waiting for inspection scheduling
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
                    'remarks' => 'Dokumen disemak dan diterima oleh FA(D). ' . ($remarks ?? ''),
                ]);

                DB::commit();
                return redirect()->route('pindahMilik.semakanDokumen-01.index')
                    ->with('success', 'Permohonan telah diluluskan untuk pemeriksaan.');

            } else {
                // Reject - return to applicant
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '301-1') // Document incomplete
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
                    'remarks' => 'Dokumen tidak lengkap. ' . ($remarks ?? 'Sila kemaskini dan hantar semula.'),
                ]);

                DB::commit();
                return redirect()->route('pindahMilik.semakanDokumen-01.index')
                    ->with('success', 'Permohonan dikembalikan kepada pemohon untuk kemaskini dokumen.');
            }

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
