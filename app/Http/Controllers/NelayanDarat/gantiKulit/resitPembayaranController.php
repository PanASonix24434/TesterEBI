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
use App\Models\darat_payment_receipt;
use App\Models\darat_payment_receipt_item;
use App\Models\darat_user_equipment;
use App\Models\darat_user_fisherman_info;
use App\Models\darat_vessel;
use App\Models\darat_vessel_disposals;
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

class resitPembayaranController extends Controller
{

    protected $applicationTypeCode = ['6', '6-1', '6-2'];

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = ['605'];
        $negativeFeedback = ['606-1'];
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

        return view('app.NelayanDarat.gantiKulit.pegawai.8_resitPembayaran.index', compact(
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

        $vesselTemp = $formData['tab5_vessel_info'] ?? [];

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

        $receipt = darat_payment_receipt::where('application_id', $application->id)
            ->where('is_active', false)->first();

        $receiptItems = $receipt ? $receipt->items : collect();

        $vessel = darat_vessel::where('user_id', $user->id)->latest()->first();

        $vesselHullEngine = User::with(['hull', 'engine'])->find($user->id);

        $hull        = $vesselHullEngine->hull ?? null;
        $engine      = $vesselHullEngine->engine ?? null;
        $disposeInfo = darat_vessel_disposals::where('application_id', $application->id)->latest()->first();

        $helper = new Helper();

        $approvedId = $helper->getCodeMasterIdByTypeName('landing_status', 'DISAHKAN DAERAH');

        $landings   = LandingDeclarationMonthly::where('user_id', $user->id)
            ->where('landing_status_id', $approvedId)
            ->orderByDesc('year')->orderByDesc('month')->get();

        return view('app.NelayanDarat.gantiKulit.pegawai.8_resitPembayaran.create', compact(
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
            'receipt',
            'receiptItems',
            'vesselHullEngine',
            'hull',
            'engine',
            'vessel',
            'documents',
            'vesselTemp',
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

            $request->validate([
                'receipt_number' => 'required|string|max:255',
                'date'           => 'required|date',
                'total_amount'   => 'required|numeric|min:0',
                'receipt_file'   => 'nullable|file|max:5120',
                'item_name'      => 'nullable|array|min:1',
                'item_name.*'    => 'nullable|string|max:255',
                'price'          => 'nullable|array',
                'price.*'        => 'nullable|numeric|min:0',
            ]);

            // Handle file upload (if present)
            $filePath = null;
            if ($request->hasFile('receipt_file')) {
                $file     = $request->file('receipt_file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('receipts', $filename, 'public');
            }

            // Prepare update data
            $updateData = [
                'receipt_number' => $request->receipt_number,
                'payment_date'   => $request->date,
                'amount'         => $request->total_amount,
                'created_by'     => auth()->id(),
                'is_active'      => false,
            ];

            // Only update file path if a new file was uploaded
            if ($filePath) {
                $updateData['uploaded_file_path'] = $filePath;
            }

            // Create or update the receipt record
            $receipt = darat_payment_receipt::updateOrCreate(
                ['application_id' => $application->id],
                $updateData
            );

            // Remove old items and insert new ones
            $receipt->items()->delete();

            if (is_array($request->item_name)) {
                foreach ($request->item_name as $index => $name) {
                    $price = $request->price[$index] ?? 0;

                    if (! empty($name)) {
                        darat_payment_receipt_item::updateOrCreate(
                            [
                                'receipt_id' => $receipt->id,
                                'item_name'  => $name,
                            ],
                            [
                                'price'      => $price,
                                'created_by' => auth()->id(),
                                'is_active'  => false,
                            ]
                        );
                    }
                }
            }

            DB::commit();

            return redirect()->back()->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function submit($id)
    {
        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);

            $receipt = darat_payment_receipt::where('application_id', $application->id)->first();

            // If receipt exists, activate it and its items
            if ($receipt) {
                $receipt->update(['is_active' => true]);
                $receipt->items()->update(['is_active' => true]);
            }

            // Update application status
            $statusCode = '606';

            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', $statusCode)
                ->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
            ]);

            // Log submission
            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'created_by'            => auth()->id(),
                'is_active'             => true,
            ]);

            DB::commit();

            return redirect()->route('gantiKulit.resitBayaran-06.index')
                ->with('success', 'Berjaya dihantar');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function viewReceipt(Request $request)
    {
        $receiptId = $request->query('receipt_id');

        $receiptFile = darat_payment_receipt::where('id', $receiptId)->latest()->first();

        if (! $receiptFile || empty($receiptFile->uploaded_file_path)) {
            abort(404, 'Resit tidak dijumpai atau fail tiada.');
        }

        $filePath = ltrim($receiptFile->uploaded_file_path, '/');

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $fullPath = Storage::disk('public')->path($filePath);
        $mimeType = mime_content_type($fullPath);
        $fileName = basename($fullPath);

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

        if (! Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        // Clear any active output buffers before streaming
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
            'Cache-Control'       => 'no-cache, must-revalidate',
        ]);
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
}
