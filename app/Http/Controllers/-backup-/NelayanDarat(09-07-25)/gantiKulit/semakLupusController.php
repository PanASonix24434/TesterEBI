<?php
namespace App\Http\Controllers\NelayanDarat\gantiKulit;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_base_jetties;
use App\Models\darat_document;
use App\Models\darat_equipment_list;
use App\Models\darat_fault_record;
use App\Models\darat_user_equipment;
use App\Models\darat_user_fisherman_info;
use App\Models\darat_vessel;
use App\Models\darat_vessel_disposals;
use App\Models\darat_vessel_engine;
use App\Models\darat_vessel_hull;
use App\Models\darat_vessel_inspection;
use App\Models\ProfileUsers;
use App\Models\User;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class semakLupusController extends Controller
{

    protected $applicationTypeCode = ['6', '6-1', '6-2'];

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = ['613'];
        $negativeFeedback = ['0'];
        $statusCodes      = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = CodeMaster::where('type', 'application_status')
            ->whereIn('code', $statusCodes)
            ->pluck('id');
        $applicationTypeIds = CodeMaster::where('type', 'application_type')
            ->whereIn('code', $this->applicationTypeCode)
            ->pluck('id');

        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
            ->whereIn('application_status_id', $statusIds)
            ->whereHas('applicationType', function ($q) use ($applicationTypeIds) {
                $q->whereIn('id', $applicationTypeIds);
            })
            ->whereHas('user', function ($q) {
                $q->where('entity_id', auth()->user()->entity_id);
            })
            ->orderByDesc('created_at')
            ->get();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.gantiKulit.pegawai.7_semakLupus.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }

    public function create($id)
    {
        $application = darat_application::findOrFail($id);
        $user        = $application->user->load('fishermanInfo.aidAgencies');

        $roleName        = Auth::user()->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $jetty = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $vessel = darat_vessel::where('user_id', $user->id)->where('is_active', true)->latest()->first();

        $faultRecord = darat_fault_record::where('user_id', $user->id)->where('is_active', true)->orderBy('fault_date', 'desc')->get();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $mainEquipment = collect($equipmentList)
            ->filter(fn($item) => is_array($item) && ($item['type'] ?? '') === 'UTAMA')
            ->values()
            ->all();

        $additionalEquipments = collect($equipmentList)
            ->filter(fn($item) => is_array($item) && ($item['type'] ?? '') === 'TAMBAHAN')
            ->values()
            ->all();

        $temp = darat_application_temp::where('application_id', $application->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $documents = $formData['tab6_document'] ?? [];

        $disposeTemp = $formData['tab7_disposal_info'] ?? [];

        $hullEngineTemp = $formData['tab5_vessel_info'] ?? [];

        $inspectionOff = darat_vessel_inspection::where('user_id', $user->id)
            ->where('is_active', 1)
            ->latest()
            ->first();

        $fishermanInfoOff = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $aidAgencyOff     = $user->fishermanInfo?->aidAgencies ?? collect();
        $jettyOff         = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentOff  = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();
        $vesselOff     = darat_vessel::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $documentOff   = darat_document::where('user_id', $user->id)->where('application_type', $this->applicationTypeCode)->where('is_active', 1)->get();
        $vesselInfoOff = darat_vessel::with(['hull', 'engine'])
            ->where('user_id', $user->id)
            ->where('is_active', 1)
            ->latest()
            ->first();
        $inspection = darat_vessel_inspection::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        $latestApplicationId = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->value('application_id');

        $latestEquipmentGroup = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->where('application_id', $latestApplicationId)
            ->get();

        $equipmentGrouped = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('application_id')
            ->sortKeysDesc()
            ->slice(1);

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);

        $hull   = $vesselHullEngine->hull ?? null;
        $engine = $vesselHullEngine->engine ?? null;

        $disposeInfo = darat_vessel_disposals::where('application_id', $application->id)->latest()->first();

        $helper = new Helper();

        $approvedId = $helper->getCodeMasterIdByTypeName('landing_status', 'DISAHKAN DAERAH');

        $landings   = LandingDeclarationMonthly::where('user_id', $user->id)
            ->where('landing_status_id', $approvedId)
            ->orderByDesc('year')->orderByDesc('month')->get();

        return view('app.NelayanDarat.gantiKulit.pegawai.7_semakLupus.create', compact(
            'application',
            'roleName',
            'applicationType',
            'moduleName',
            'userDetail',
            'applicationLogs',
            'faultRecord',
            'jetty',
            'equipmentList',
            'inspection',
            'equipmentGrouped',
            'latestEquipmentGroup',
            'fishermanInfoOff',
            'aidAgencyOff',
            'jettyOff',
            'equipmentOff',
            'vesselOff',
            'documentOff',
            'vesselHullEngine',
            'hull',
            'engine',
            'vessel',
            'documents',
            'disposeTemp',
            'hullEngineTemp',
            'disposeInfo',
            'landings',
            'kaedahSungai'

        ));
    }

    public function store(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $user        = $application->user;

            $request->validate([
                'review_flag'       => 'required|in:0,1',
                'confirmation_flag' => 'required|in:0,1',
                'remarks'           => 'required|string',
            ]);

            $temp = darat_application_temp::where('user_id', $user->id)
                ->where('status', 'pending')
                ->latest()
                ->first();

            $formData  = json_decode($temp->form_data ?? '{}', true);
            $jettyInfo = $formData['tab7_disposal_info'] ?? [];

            $jenisLupus = $jettyInfo['main_disposal_action'] ?? null;

            $jenisJual = $jettyInfo['disposal_type'] ?? null;

            $jenisPermohonan = $jettyInfo['application_type'] ?? null;

            // ✅ Ternary version
            $statusCode = (strtolower($jenisLupus) === 'jual' && strtoupper($jenisPermohonan) === 'PELUPUSAN') ? '608' : '605';

            // Get status ID
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', $statusCode)
                ->value('id');

            // Update application
            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
            ]);

            if ($request->confirmation_flag == 1) {
                $vessels = darat_vessel::where('user_id', $user->id)->get();

                foreach ($vessels as $vessel) {
                    darat_vessel_hull::where('user_id', $user->id)->delete();
                    darat_vessel_engine::where('user_id', $user->id)->delete();
                    $vessel->delete();
                }
            }

            if ($jenisPermohonan === 'PELUPUSAN' && $jenisJual === 'dalam_industri') {

                $temp->update([
                    'status'     => 'approved',
                    'updated_by' => Auth::user()->id,
                ]);
            }

            // Create application log
            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'remarks'               => $request->remarks,
                'review_flag'           => $request->review_flag,
                'confirmation_flag'     => $request->confirmation_flag,
                'created_by'            => auth()->id(),
                'is_active'             => true,
            ]);

            DB::commit();

            return redirect()->route('gantiKulit.semakanLupus-06.index')
                ->with('success', 'Berjaya dihantar.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function updateFault(Request $request)
    {

        DB::beginTransaction();

        try {

            $request->validate([
                'case_number'    => 'nullable|string|max:255',
                'fault_type'     => 'required|string|max:255',
                'fault_date'     => 'required|date',
                'method'         => 'nullable|string',
                'method_section' => 'nullable|string|max:255',
                'decision'       => 'nullable|string',
                'case_document'  => 'nullable|file|max:5120',
            ]);

            $applicationId = $request->query('application_id');

            $application = darat_application::findOrFail($applicationId);
            $userId      = $application->user_id;

            $documentPath = null;
            if ($request->hasFile('case_document')) {
                $documentPath = $request->file('case_document')->store('documents/fault_cases', 'public');
            }

            darat_fault_record::create([
                'user_id'        => $userId,
                'case_number'    => $request->case_number,
                'fault_type'     => $request->fault_type,
                'fault_date'     => $request->fault_date,
                'method'         => $request->method,
                'method_section' => $request->method_section,
                'decision'       => $request->decision,
                'document_path'  => $documentPath,
                'is_active'      => true,
                'created_by'     => auth()->id(),
                'updated_by'     => auth()->id(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function viewInspectionDisposal(Request $request)
    {
        $applicationID = $request->query('id');
        $field         = $request->query('field'); // expects a valid column name

        $inspection = darat_vessel_disposals::findOrFail($applicationID);
        $filePath   = $inspection->{$field};

        if (! $filePath) {
            abort(404, 'Fail tidak dijumpai.');
        }

        $fullPath = storage_path('app/public/' . ltrim($filePath, '/'));

        if (! file_exists($fullPath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = mime_content_type($fullPath);
        $fileName = basename($fullPath);

        // Clear any existing output buffering
        if (ob_get_level()) {
            ob_end_clean();
        }

        return new StreamedResponse(function () use ($fullPath) {
            readfile($fullPath);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Content-Length'      => filesize($fullPath),
        ]);
    }

    // NEW ---------------------------------------------------------------------------------------------------

    public function viewFaultRecord(Request $request)
    {
        $recordId = $request->query('id');

        // Get the fault record
        $record = darat_fault_record::where('id', $recordId)
            ->where('is_active', true)
            ->first();

        if (! $record || empty($record->document_path)) {
            abort(404, 'Dokumen kes tidak dijumpai.');
        }

        $filePath = ltrim($record->document_path, '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $fullPath = Storage::disk('public')->path($filePath);
        $mimeType = File::mimeType($fullPath);
        $fileName = basename($fullPath);

        // Prevent output buffering from corrupting the stream
        if (ob_get_level()) {
            ob_end_clean();
        }

        return new StreamedResponse(function () use ($fullPath) {
            readfile($fullPath);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Content-Length'      => filesize($fullPath),
        ]);
    }

    public function viewEquipment(Request $request)
    {
        $equipmentId = $request->query('id');

        $equipment = darat_user_equipment::findOrFail($equipmentId);
        $filePath  = $equipment->file_path;

        if (empty($filePath)) {
            abort(404, 'Fail tidak dijumpai.');
        }

        $filePath = ltrim($filePath, '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function viewTempDocument(Request $request)
    {
        $applicationId = $request->query('application_id');
        $index         = $request->query('index');

        if (! is_numeric($index) || $index < 0) {
            abort(400, 'Index tidak sah.');
        }

        // Retrieve the latest pending application temp data by user_id (application_id is user_id here)
        $temp = darat_application_temp::where('application_id', $applicationId)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (! $temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData  = json_decode($temp->form_data, true);
        $documents = $formData['tab6_document'] ?? [];

        if (! isset($documents[$index]) || empty($documents[$index]['file_path'])) {
            abort(404, 'Dokumen tidak dijumpai.');
        }

        $filePath = ltrim($documents[$index]['file_path'], '/');

        // Use Laravel's Storage facade
        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        return response()->file(
            Storage::disk('public')->path($filePath),
            [
                'Content-Type'        => Storage::disk('public')->mimeType($filePath),
                'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            ]
        );
    }

    public function viewInspection(Request $request)
    {
        $inspectionId = $request->query('id');
        $field        = $request->query('field');

        if (! $inspectionId || ! $field) {
            abort(400, 'Parameter tidak lengkap.');
        }

        $inspection = darat_vessel_inspection::findOrFail($inspectionId);
        $filePath   = ltrim($inspection->{$field}, '/');

        if (! $filePath || ! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $fullPath = Storage::disk('public')->path($filePath);
        $mimeType = Storage::disk('public')->mimeType($filePath);
        $filename = basename($filePath);

        if (ob_get_level()) {
            ob_end_clean(); // Prevent buffer corruption
        }

        return new StreamedResponse(function () use ($fullPath) {
            $stream = fopen($fullPath, 'rb');
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Content-Length'      => filesize($fullPath),
        ]);
    }

    // NEW ---------------------------------------------------------------------------------------------------
}
