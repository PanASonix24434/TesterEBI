<?php
namespace App\Http\Controllers\NelayanDarat\kadPendaftaran;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationResultNotification;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\darat_application_temp;
use App\Models\darat_base_jetties;
use App\Models\darat_fault_record;
use App\Models\darat_temporary_pin;
use App\Models\darat_user_fisherman_info;
use App\Models\darat_vessel;
use App\Models\darat_vessel_inspection;
use App\Models\Entity;
use App\Models\NelayanDarat\Jetty;
use App\Models\NelayanDarat\River;
use App\Models\ProfileUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

use Carbin\carbon;
use Carbon\Carbon as CarbonCarbon;
use Illuminate\Support\Carbon as SupportCarbon;

class keputusanController extends Controller
{

    protected $applicationTypeCode = '8';

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = ['807', '814'];
        $negativeFeedback = ['0'];
        $statusCodes      = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = CodeMaster::where('type', 'application_status')
            ->whereIn('code', $statusCodes)
            ->pluck('id');

        $userEntity     = Entity::find($user->entity_id);
        $childEntityIds = $userEntity ? $userEntity->getChildEntities() : [];

        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
            ->whereIn('application_status_id', $statusIds)
            ->whereHas('applicationType', function ($query) {
                $query->where('code', $this->applicationTypeCode);
            })
        // ->whereHas('user', function ($query) use ($childEntityIds) {
        //     $query->whereIn('entity_id', $childEntityIds);
        // })
            ->orderBy('created_at', 'desc')
            ->get();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.kadPendaftaran.pegawai.8_keputusan.index', compact(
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
        $user        = $application->user;

        $roleName        = Auth::user()->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $jetty = darat_base_jetties::where('user_id', $user->id)
            ->where('is_active', true)
            ->latest()
            ->first();

        $vessel = darat_vessel::where('user_id', $user->id)
            ->where('is_active', true)
            ->latest()
            ->first();

        $faultRecord = darat_fault_record::where('user_id', $user->id)
            ->where('is_active', true)
            ->orderBy('fault_date', 'desc')
            ->get();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();

        // Get the user details
        $userDetail = ProfileUsers::where('user_id', $user->id)->where('is_active', 1)->latest()->first();

        //
        // Retrieve the temporary application data (form data)
        $temp = darat_application_temp::where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        $formData = json_decode($temp->form_data ?? '{}', true);

        // Retrieve the specific data from the form_data
        $fishermanInfo = $formData['tab2_fisherman_info'] ?? [];

        $jettyInfoRaw = $formData['tab3_jetty_info'] ?? [];

        $jettyInfo = [
            'state'      => CodeMaster::find($jettyInfoRaw['state_id'])->name ?? 'Tidak Diketahui',
            'district'   => CodeMaster::find($jettyInfoRaw['district_id'])->name ?? 'Tidak Diketahui',
            'jetty_name' => Jetty::find($jettyInfoRaw['jetty_id'])->name ?? 'Tidak Diketahui',
            'river'      => River::find($jettyInfoRaw['river_id'])->name ?? 'Tidak Diketahui',
        ];

        $equipmentList = $formData['tab4_equipment_info'] ?? [];

        $mainEquipment = collect($formData['tab4_equipment_info'] ?? [])
            ->filter(fn($item) => is_array($item) && ($item['type'] ?? '') === 'main')
            ->values()
            ->all();

        $additionalEquipments = collect($formData['tab4_equipment_info'] ?? [])
            ->filter(fn($item) => is_array($item) && ($item['type'] ?? '') === 'additional')
            ->values()
            ->all();

        $vesselInfo = $formData['tab5_vessel_info'] ?? [];

        $documents = $formData['tab6_document'] ?? [];

        $fishermanType = CodeMaster::where('type', 'fisherman_type')->pluck('id', 'name');

        $inspection = darat_vessel_inspection::where('user_id', $user->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc') // sort by created_at descending
            ->get();

        return view('app.NelayanDarat.kadPendaftaran.pegawai.8_keputusan.create', compact(
            'application',
            'roleName',
            'applicationType',
            'moduleName',
            'vessel',
            'userDetail',
            'applicationLogs',
            'faultRecord',
            'jetty',

            'fishermanInfo',
            'jettyInfo',
            'equipmentList',
            'mainEquipment',
            'additionalEquipments',
            'vesselInfo',
            'documents',

            'fishermanType',
            'inspection'
        ));
    }

    public function store(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            // ====== 1. Retrieve Inputs ======
            $incomplete   = $request->input('incomplete');
            $reviewFlag   = $request->input('review_flag');
            $decisionFlag = $request->input('decision_flag');

            // ====== 2. Validate ======
            $request->validate([
                'review_flag'    => 'required|boolean',
                'decision_flag'  => 'nullable|string|required_if:review_flag,1',
                'remarks'        => 'required|string',
                'fisherman_type' => 'nullable|string',
                'incomplete'     => 'nullable|string|required_if:review_flag,0',
            ]);

            $fishermanType = CodeMaster::where('id', $request->fisherman_type)->value('name');

            // ====== 3. Fetch Application & Related ======
            $application = darat_application::with(['applicationType', 'user'])->findOrFail($id);
            $user        = $application->user;
            $userDetails = $user->userDetail;
            $entity      = $user->entityUser;
            $entityName  = $entity->entity_name ?? 'Pejabat';

            // ====== 4. Determine Status Code ======
            if ($reviewFlag == '0' && $decisionFlag === null) {
                $statusCode = match ($incomplete) {
                    'document' => '807-1',
                    'lpi' => '807-3',
                    default => throw new \Exception('Jenis tidak lengkap tidak sah.'),
                };
            } else {
                if ($application->is_appeal == true) {
                    $statusCode = match ([$reviewFlag, $decisionFlag]) {
                        ['1', '1'] => '808',
                        ['1', '0'] => '814-2',
                        ['0', null] => '814-1',
                        default => throw new \Exception('Kombinasi semakan dan keputusan tidak sah.'),
                    };
                } else {
                    $statusCode = match (true) {
                        $reviewFlag == '1' && $decisionFlag == '1' => '808',
                        $reviewFlag == '1' && $decisionFlag == '0' => '807-2',
                        default => throw new \Exception('Kombinasi semakan dan keputusan tidak sah.'),
                    };
                }
            }

            // ====== 5. Get Status ID ======
            $statusId = CodeMaster::where('type', 'application_status')
                ->where('code', $statusCode)
                ->value('id');

            // ====== 6. Update Application ======
            $application->update([
                'application_status_id' => $statusId,
                'updated_by'            => auth()->id(),
                'is_appeal'             => $statusCode == '807-2', // flag if rejected with appeal
                'updated_at'            => now(),
            ]);

            // ====== 7. Update Temp Fisherman Info ======
            $temp = darat_application_temp::where('application_id', $application->id)
                ->where('status', 'pending')
                ->latest()
                ->first();

            $formData = json_decode($temp->form_data ?? '{}', true);

            // Fisherman Info
            $fishermanInfo = $formData['tab2_fisherman_info'] ?? [];
            $yearOnly      = ! empty($fishermanInfo['year_become_fisherman'])
            ? SupportCarbon::parse($fishermanInfo['year_become_fisherman'])->format('Y')
            : null;

             $test = darat_user_fisherman_info::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'receive_approval'                 => $fishermanInfo['receive_approval'] ?? null,
                    'fisherman_type_id'                => $request->fisherman_type ?? null,
                ]
            );

              $jettyInfo = $formData['tab3_jetty_info'] ?? null;
            if ($jettyInfo) {
                $jettyRecord = darat_base_jetties::updateOrCreate(
                    [
                        'user_id'  => $user->id,
                        'jetty_id' => $jettyInfo['jetty_id'] ?? null,
                    ],
                    [
                        'state_id'    => $jettyInfo['state_id'] ?? null,
                        'district_id' => $jettyInfo['district_id'] ?? null,
                        'river_id'    => $jettyInfo['river_id'] ?? null,
                        'is_active'   => true,
                        'created_by'  => auth()->id(),
                        'updated_by'  => auth()->id(),
                    ]
                );
            }

            // ====== 8. Log Application Change ======
            darat_application_log::create([
                'application_id'        => $application->id,
                'application_status_id' => $statusId,
                'remarks'               => $request->remarks,
                'review_flag'           => $reviewFlag,
                'decision_flag'         => $decisionFlag ?? null,
                'created_by'            => auth()->id(),
                'is_active'             => true,
            ]);

            // ====== 9. Generate Unique Pin (if approved) ======
            $uniquePin = null;
            if ($decisionFlag == '1') {
                $uniquePin = $this->generateUniquePin();
                darat_temporary_pin::create([
                    'application_id' => $application->id,
                    'pin_number'     => $uniquePin,
                    'expires_at'     => now()->addDays(7),
                    'created_by'     => auth()->id(),
                ]);
            }

            // ====== 10. Result Message (General) ======
            $resultMessage = match ($statusCode) {
                '808' => 'PERMOHONAN DI LULUSKAN.',
                '807-2' => 'PERMOHONAN TIDAK LULUS, SILA LAKUKAN RAYUAN.',
                default => 'STATUS PERMOHONAN TIDAK DIKETAHUI.',
            };

            // ====== 11. Override Message if Appeal ======

            if ($application->is_appeal == true) {
                $resultMessage = match ($statusCode) {
                    '808' => 'PERMOHONAN DI LULUSKAN.',
                    '814-2' => 'PERMOHONAN TIDAK LULUS, SILA LAKUKAN RAYUAN.',
                    default => $resultMessage, // keep whatever was set earlier
                };
            }

            // ====== 12. Email Result ======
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
                'fisherman_type'   => $fishermanType,
            ];

            try {
                Mail::to($user->email)->send(new ApplicationResultNotification($resultDetails));
            } catch (\Exception $e) {
                Log::error('Email sending failed: ' . $e->getMessage());
            }

            DB::commit();

            return redirect()->route('kadPendaftaran.keputusan-08.index')
                ->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    private function generateUniquePin()
    {
        do {
            $pin    = mt_rand(100000, 999999);
            $exists = darat_temporary_pin::where('pin_number', $pin)->exists();
        } while ($exists);

        return $pin;
    }

    // new---------------------------------------------------------------------------------------------------

    public function createFaultRecord(Request $request)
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

    public function viewFaultRecord(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = darat_application::findOrFail($applicationId);
        $userId      = $application->user_id;

        $record = darat_fault_record::where('user_id', $userId)
            ->where('is_active', true)
            ->latest()
            ->first();

        if (! $record || empty($record->document_path)) {
            abort(404, 'Dokumen kes tidak dijumpai.');
        }

        $filePath = ltrim($record->document_path, '/');

        if (! Storage::disk('public')->exists($filePath)) {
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
            'Content-Type'        => $mimeType,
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
        $field        = $request->query('field');

        if (! $inspectionId || ! $field) {
            abort(400, 'Parameter tidak lengkap.');
        }

        $inspection = darat_vessel_inspection::findOrFail($inspectionId);
        $filePath   = ltrim($inspection->{$field}, '/');

        if (! $filePath || ! Storage::disk('public')->exists($filePath)) {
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
            'Content-Type'        => $mimeType,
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
        $index         = (int) $request->query('index');

        if ($index < 0) {
            abort(404, 'Index tidak sah.');
        }

        $temp = darat_application_temp::where('application_id', $applicationId)
            ->whereIn('status', ['pending', 'draft'])
            ->latest()
            ->first();

        if (! $temp) {
            abort(404, 'Permohonan tidak dijumpai.');
        }

        $formData      = json_decode($temp->form_data, true);
        $equipmentList = collect($formData['tab4_equipment_info'] ?? [])
            ->filter(fn($item) => is_array($item))
            ->values();

        $equipment = $equipmentList[$index] ?? null;
        $filePath  = $equipment['file_path'] ?? null;

        if (! $filePath) {
            abort(404, 'Tiada fail tersedia.');
        }

        $filePath = ltrim($filePath, '/');

        if (! Storage::disk('public')->exists($filePath)) {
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
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $response;
    }

    public function viewTempDocument(Request $request)
    {
        $applicationId = $request->query('application_id');
        $index         = $request->query('index');

        if (! is_numeric($index) || $index < 0) {
            abort(400, 'Index tidak sah.');
        }

        // Treat application_id as user_id if that's intended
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

        $response = new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('public')->readStream($filePath);
            while ($chunk = fread($stream, 1024 * 1024)) {
                echo $chunk;
                flush();
            }
            fclose($stream);
        }, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $response;
    }

    // new---------------------------------------------------------------------------------------------------
}
