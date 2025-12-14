<?php

namespace App\Http\Controllers\NelayanDarat\tukarPeralatan;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_base_jetties;
use App\Models\darat_document;
use App\Models\darat_equipment_list;
use App\Models\darat_temporary_pin;
use App\Models\darat_fault_record;
use App\Models\darat_user_equipment;
use App\Models\darat_user_fisherman_info;
use App\Models\darat_vessel;
use App\Models\darat_vessel_inspection;
use App\Models\Entity;
use App\Models\ProfileUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ApplicationResultNotification;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\Helper;

class keputusanRController extends Controller
{

    protected $applicationTypeCode = '4';

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = ['411'];
        $negativeFeedback = [''];
        $statusCodes      = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = CodeMaster::where('type', 'application_status')
            ->whereIn('code', $statusCodes)
            ->pluck('id');

        $userEntity = Entity::find($user->entity_id);
        $childEntityIds = $userEntity ? $userEntity->getChildEntities() : [];

        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
            ->whereIn('application_status_id', $statusIds)
            ->whereHas('applicationType', function ($query) {
                $query->where('code', $this->applicationTypeCode);
            })
            ->whereHas('user', function ($query) use ($childEntityIds) {
                $query->whereIn('entity_id', $childEntityIds);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.tukarPeralatan.pegawai.10_keputusan.index', compact(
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
        $user = $application->user->load('fishermanInfo.aidAgencies');

        $roleName = Auth::user()->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $jetty = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $vessel = darat_vessel::where('user_id', $user->id)->where('is_active', true)->latest()->first();

        $faultRecord = darat_fault_record::where('user_id', $user->id)->where('is_active', true)->orderBy('fault_date', 'desc')->get();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();

        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentList = darat_equipment_list::where('is_active', true)->pluck('name', 'id');

        $temp = darat_application_temp::where('application_id', $application->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        $equipmentTemp = $formData['tab4_equipment_info'] ?? [];

        $documents = $formData['tab6_document'] ?? [];

        $mainTempt = collect($equipmentTemp)
            ->where('type', 'UTAMA')
            ->values()
            ->all();

        $additionalTempt = collect($equipmentTemp)
            ->where('type', 'TAMBAHAN')
            ->values()
            ->all();

        $inspectionOff = darat_vessel_inspection::where('user_id', $user->id)
            ->where('is_active', 1)
            ->latest()
            ->first();

        $fishermanInfoOff = darat_user_fisherman_info::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $aidAgencyOff = $user->fishermanInfo?->aidAgencies ?? collect();
        $jettyOff = darat_base_jetties::with(['state', 'district', 'jetty', 'river'])->where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        $equipmentOff = darat_user_equipment::where('user_id', $user->id)->where('is_active', 1)->get();
        $vesselOff = darat_vessel::where('user_id', $user->id)->where('is_active', 1)->latest()->first();
        $documentOff = darat_document::where('user_id', $user->id)->where('application_type', $this->applicationTypeCode)->where('is_active', 1)->get();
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

        $mainEquipments = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->where('application_id', $latestApplicationId)
            ->where('type', 'UTAMA')
            ->get();

        $additionalEquipments = darat_user_equipment::where('user_id', $user->id)
            ->where('is_active', 1)
            ->where('application_id', $latestApplicationId)
            ->where('type', 'TAMBAHAN')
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

        $hull = $vesselHullEngine->hull ?? null;

        $engine = $vesselHullEngine->engine ?? null;

        $helper = new Helper();

        $approvedId = $helper->getCodeMasterIdByTypeName('landing_status', 'DISAHKAN DAERAH');

       $landings   = LandingDeclarationMonthly::where('user_id', $user->id)
            ->where('landing_status_id', $approvedId)
            ->orderByDesc('year')->orderByDesc('month')->get();

$kaedahSungai = CodeMaster::where('type', 'kaedah_sungai')
            ->pluck('name');
        return view('app.NelayanDarat.tukarPeralatan.pegawai.10_keputusan.create', compact(
            'application',
            'roleName',
            'applicationType',
            'moduleName',
            'userDetail',
            'applicationLogs',
            'faultRecord',
            'jetty',

            'equipmentList',
            'mainEquipments',
            'additionalEquipments',
            'vesselHullEngine',
            'inspection',
            'equipmentGrouped',
            'latestEquipmentGroup',
            'fishermanInfoOff',
            'aidAgencyOff',
            'jettyOff',
            'equipmentOff',
            'receiptItems',
            'vesselHullEngine',
            'vesselHullEngine',
            'hull',
            'engine',
            'vessel',
            'documents',
            'additionalTempt',
            'mainTempt',
            'equipmentTemp',
            'landings',
            'kaedahSungai'
        ));
    }

    public function store(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'review_flag'    => 'required|boolean',
                'decision_flag'  => 'nullable|string|required_if:review_flag,1',
                'remarks'        => 'required|string',
            ]);

            $application = darat_application::with(['applicationType', 'user'])->findOrFail($id);
            $user        = $application->user;
            $userDetails = $user->userDetail;
            $entityName  = $user->entityUser->entity_name ?? 'Pejabat';

            // Determine application status code
            $reviewFlag   = $request->input('review_flag');
            $decisionFlag = $request->input('decision_flag');

            $statusCode = match ([$reviewFlag, $decisionFlag]) {
                ['1', '1']     => '405',
                ['1', '0']     => '411-2',
                ['0', null]    => '411-1',
                default        => throw new \Exception('Kombinasi semakan dan keputusan tidak sah.'),
            };

            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', $statusCode)
                ->value('id');

            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
                'updated_at'            => now(),
            ]);

            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'remarks'               => $request->remarks,
                'review_flag'           => $reviewFlag,
                'decision_flag'         => $decisionFlag ?? null,
                'created_by'            => auth()->id(),
                'is_active'             => true,
            ]);

            $uniquePin = null;

            if ($decisionFlag === '1') {
                $uniquePin = $this->generateUniquePin();
                darat_temporary_pin::create([
                    'application_id' => $application->id,
                    'pin_number'     => $uniquePin,
                    'expires_at'     => now()->addDays(7),
                    'created_by'     => auth()->id(),
                ]);
            }

            if ($reviewFlag === '1') {
                $resultMessage = match ($statusCode) {
                    '405' => 'PERMOHONAN ANDA TELAH DI LULUSKAN.',
                    '411-2' => 'PERMOHONAN TIDAK LULUS, SILA LAKUKAN RAYUAN.',
                    default => 'STATUS PERMOHONAN TIDAK DIKETAHUI.',
                };

                $resultDetails = [
                    'no_rujukan'       => $application->no_rujukan,
                    'applicant_icno'   => $userDetails->identity_card_number ?? $user->username,
                    'application_type' => $application->applicationType->name ?? 'Tidak Diketahui',
                    'generate_date'    => now()->format('d-m-Y'),
                    'ulasan'           => $resultMessage,
                    'pin_number'       => $uniquePin,
                    'applicant_name'   => $userDetails->name ?? $user->name ?? 'Pemohon',
                    'phone_number'     => $userDetails->phone_number ?? '-',
                    'address'          => $userDetails->address ?? '-',
                    'office_address'   => $entityName,
                ];

                try {
                    Mail::to($user->email)->send(new ApplicationResultNotification($resultDetails));
                } catch (\Exception $e) {
                    Log::error('Email sending failed: ' . $e->getMessage());
                }
            }

            DB::commit();

            return redirect()->route('tukarPeralatan.keputusanR-04.index')
                ->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    private function generateUniquePin()
    {
        do {
            $pin = mt_rand(100000, 999999);
            $exists = darat_temporary_pin::where('pin_number', $pin)->exists();
        } while ($exists);

        return $pin;
    }

    // NEW ---------------------------------------------------------------------------------------------------

    public function viewFaultRecord(Request $request)
    {
        $recordId = $request->query('id');

        // Get the fault record
        $record = darat_fault_record::where('id', $recordId)
            ->where('is_active', true)
            ->first();

        if (!$record || empty($record->document_path)) {
            abort(404, 'Dokumen kes tidak dijumpai.');
        }

        $filePath = ltrim($record->document_path, '/');

        if (!Storage::disk('public')->exists($filePath)) {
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
        $filePath = $equipment->file_path;

        if (empty($filePath)) {
            abort(404, 'Fail tidak dijumpai.');
        }

        $filePath = ltrim($filePath, '/');

        if (!Storage::disk('public')->exists($filePath)) {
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
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function viewTempDocument(Request $request)
    {
        $applicationId = $request->query('application_id');
        $index = $request->query('index');

        if (!is_numeric($index) || $index < 0) {
            abort(400, 'Index tidak sah.');
        }

        $temp = darat_application_temp::where('application_id', $applicationId)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData = json_decode($temp->form_data, true);
        $documents = $formData['tab6_document'] ?? [];

        if (!isset($documents[$index]) || empty($documents[$index]['file_path'])) {
            abort(404, 'Dokumen tidak dijumpai.');
        }

        $filePath = ltrim($documents[$index]['file_path'], '/');

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        $response = new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            while (!feof($stream)) {
                echo fread($stream, 1024 * 1024); // Stream in 1MB chunks
                flush();
            }
            fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $response;
    }

    public function viewTempEquipment(Request $request)
    {
        $applicationId = $request->query('application_id');
        $index = (int) $request->query('index');
        $type = $request->query('type'); // 'UTAMA' or 'TAMBAHAN'

        if ($index < 0) {
            abort(404, 'Index tidak sah.');
        }

        $temp = darat_application_temp::where('application_id', $applicationId)
            ->whereIn('status', ['pending', 'draft'])
            ->latest()
            ->first();

        if (!$temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData = json_decode($temp->form_data ?? '{}', true);
        $equipmentList = $formData['tab4_equipment_info'] ?? [];

        // Filter by type (UTAMA or TAMBAHAN), reindexing the array
        $filteredList = collect($equipmentList)
            ->filter(function ($item) use ($type) {
                return is_array($item) && ($item['type'] ?? null) === $type;
            })
            ->values(); // reindex numerically

        $equipment = $filteredList[$index] ?? null;

        if (!$equipment) {
            abort(404, 'Peralatan tidak dijumpai.');
        }

        $filePath = $equipment['file_path'] ?? null;

        if (!$filePath) {
            abort(404, 'Tiada fail tersedia.');
        }

        $filePath = ltrim($filePath, '/');

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $mimeType = Storage::disk('public')->mimeType($filePath);
        $fileName = basename($filePath);

        $response = new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            while ($chunk = fread($stream, 1024 * 1024)) {
                echo $chunk;
                flush();
            }
            fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $response;
    }

    public function viewInspection(Request $request)
    {
        $inspectionId = $request->query('id');
        $field = $request->query('field');

        if (!$inspectionId || !$field) {
            abort(400, 'Parameter tidak lengkap.');
        }

        $inspection = darat_vessel_inspection::findOrFail($inspectionId);
        $filePath = ltrim($inspection->{$field}, '/');

        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            abort(404, 'Fail tidak dijumpai dalam storan.');
        }

        $fullPath = Storage::disk('public')->path($filePath);
        $mimeType = Storage::disk('public')->mimeType($filePath);
        $filename = basename($filePath);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return new StreamedResponse(function () use ($fullPath) {
            $stream = fopen($fullPath, 'rb');
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Content-Length' => filesize($fullPath),
        ]);
    }

    // NEW ---------------------------------------------------------------------------------------------------
}
