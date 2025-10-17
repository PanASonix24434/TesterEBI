<?php
namespace App\Http\Controllers\NelayanDarat\gantiKulit;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_base_jetties;
use App\Models\darat_equipment_list;
use App\Models\darat_item_found;
use App\Models\darat_user_equipment;
use App\Models\darat_user_fisherman_info;
use App\Models\darat_vessel;
use App\Models\darat_vessel_disposals;
use App\Models\darat_vessel_inspection;
use App\Models\ProfileUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class laporanLpiLupusController extends Controller
{

    protected $applicationTypeCode = ['6', '6-1', '6-2'];

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = ['612'];
        $negativeFeedback = [''];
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

        return view('app.NelayanDarat.gantiKulit.pegawai.6_laporanLpiLupus.index', compact(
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

        $user     = $application->user;
        $roleName = Auth::user()->roles()->pluck('name')->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);

        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $jenisKeadaan = CodeMaster::where('type', 'keadaan')->pluck('name', 'id');

        $jenisKulit = CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');

        $inspection = darat_vessel_inspection::where('user_id', $user->id)->where('is_active', false)->first();

        $foundEquipments = collect();

        if ($inspection) {
            $foundEquipments = darat_item_found::where('inspection_id', $inspection->id)->get();
        }

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $jenisPeralatan = darat_equipment_list::where('is_active', true)->pluck('name', 'name');

        $fishermanInfoOff = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $aidAgencyOff     = $user->fishermanInfo?->aidAgencies ?? collect();
        $jettyOff         = darat_base_jetties::where('user_id', $user->id)->where('is_active', 1)->first();
        $equipmentOff     = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();
        $vessel           = darat_vessel::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $vesselInfoOff = darat_vessel::with(['hull', 'engine'])
            ->where('user_id', $user->id)
            ->where('is_active', 1)
            ->latest()
            ->first();

        $dispose = darat_vessel_disposals::where('application_id', $application->id)
            ->where('is_active', false)
            ->latest()
            ->first();

            

        return view('app.NelayanDarat.gantiKulit.pegawai.6_laporanLpiLupus.create', compact(
            'application',
            'user',
            'jenisPeralatan',
            'jenisKulit',
            'jenisKeadaan',
            'applicationType',
            'moduleName',
            'roleName',
            'inspection',
            'userDetail',
            'foundEquipments',
            'vessel',
            'dispose'
        ));
    }

    public function store_tab1(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $user        = $application->user;

            $request->validate([
                'disposal_date'       => 'required|date',
                'disposal_location'   => 'required|string|max:255',
                'disposal_method'     => 'required|in:BAKAR,POTONG,TANAM,TENGGELAM,JUAL',

                'attendance_form'     => 'required_unless:disposal_method,JUAL|file|max:5120',
                'vessel_image_before' => 'required_unless:disposal_method,JUAL|file|max:5120',
                'vessel_image_after'  => 'required_unless:disposal_method,JUAL|file|max:5120',
            ]);

            // === Upload Logic ===
            $uploadedPaths = [];

            $filesToUpload = [
                'attendance_form'     => 'documents',
                'vessel_image_before' => 'images',
                'vessel_image_after'  => 'images',
            ];

            foreach ($filesToUpload as $inputName => $folder) {
                if ($request->hasFile($inputName) && $request->file($inputName)->isValid()) {
                    $file                      = $request->file($inputName);
                    $filename                  = time() . '_' . $file->getClientOriginalName();
                    $uploadedPaths[$inputName] = $file->storeAs($folder, $filename, 'public');
                }
            }

            // === Update or Create ===
            darat_vessel_disposals::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'user_id'               => $user->id,
                    'disposal_time'         => $request->disposal_date,
                    'disposal_location'     => $request->disposal_location,
                    'disposal_method'       => $request->disposal_method,
                    'attendance_form_image' => $uploadedPaths['attendance_form'] ?? null,
                    'before_disposal_image' => $uploadedPaths['vessel_image_before'] ?? null,
                    'after_disposal_image'  => $uploadedPaths['vessel_image_after'] ?? null,
                    'is_active'             => false,
                    'is_approved'           => false,
                    'created_by'            => $user->id,
                    'updated_by'            => $user->id,
                ]
            );

            DB::commit();
            return back()->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function store($id)
    {
        DB::beginTransaction();

        try {

            // Find the application by ID
            $application = darat_application::findOrFail($id);
            $user        = $application->user;

            // Set the status code for the application
            $statusCode = '613';
            $statusId   = CodeMaster::where('type', 'application_status')
                ->where('code', $statusCode)
                ->value('id');

            // Update the application status
            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
            ]);

            $disposal = darat_vessel_disposals::where('user_id', $user->id)->latest()->first();

            if ($disposal) {
                $disposal->update([
                    'is_active' => true,
                ]);
            }

            // Log the action
            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'created_by'            => auth()->id(),
                'is_active'             => true,
            ]);

            DB::commit();

            return redirect()->route('gantiKulit.laporanLpiLupus-06.index')
                ->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function viewEquipmentFile(Request $request)
    {
        $applicationId = $request->query('application_id');
        $type          = $request->query('type'); // 'main' or 'additional'
        $index         = $request->query('index');

        if (! in_array($type, ['main', 'additional']) || ! is_numeric($index)) {
            abort(400, 'Parameter tidak sah.');
        }

        $temp = darat_application_temp::where('application_id', $applicationId)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (! $temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData      = json_decode($temp->form_data, true);
        $equipmentList = collect($formData['tab4_equipment_info'] ?? [])
            ->filter(fn($item) => is_array($item) && isset($item['type']))
            ->values();

        $filteredItems = $equipmentList->filter(fn($item) => $item['type'] === strtoupper($type))->values();

        if (! isset($filteredItems[$index]) || empty($filteredItems[$index]['file_path'])) {
            abort(404, 'Fail tidak dijumpai.');
        }

        $filePath = ltrim($filteredItems[$index]['file_path'], '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak wujud dalam storan.');
        }

        $fullPath = Storage::disk('public')->path($filePath);
        $mimeType = mime_content_type($fullPath);
        $fileName = basename($filePath);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return new StreamedResponse(function () use ($fullPath) {
            readfile($fullPath);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Content-Length'      => filesize($fullPath),
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
            'Pragma'              => 'no-cache',
        ]);
    }

    public function viewInspectionDocument(Request $request)
    {
        $disposalId = $request->query('id');
        $field      = $request->query('field');

        // Validate input
        if (empty($disposalId) || empty($field)) {
            abort(400, 'Parameter ID dan nama medan diperlukan.');
        }

        // Get the disposal record
        $inspection = darat_vessel_disposals::findOrFail($disposalId);

        // Retrieve the file path dynamically based on the field
        $filePath = $inspection->{$field} ?? null;

        if (empty($filePath)) {
            abort(404, 'Fail tidak dijumpai.');
        }

        $cleanedPath = ltrim($filePath, '/');

        if (! Storage::disk('public')->exists($cleanedPath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $fullPath = Storage::disk('public')->path($cleanedPath);
        $mimeType = File::mimeType($fullPath);
        $fileName = basename($fullPath);

        // Clear output buffer to avoid corruption
        if (ob_get_level()) {
            ob_end_clean();
        }

        return new StreamedResponse(function () use ($fullPath) {
            readfile($fullPath);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Content-Length'      => filesize($fullPath),
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
            'Pragma'              => 'no-cache',
        ]);
    }
}
