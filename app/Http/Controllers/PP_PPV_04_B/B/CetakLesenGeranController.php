<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bNoPin;
use App\Models\PP_PPV_04_B\Ppv04bPrintLicenseGrant;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CetakLesenGeranController extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    // public function index()
    // {
    //     $user     = Auth::user();
    //     $roleName = $user->roles()->pluck('name')->first();

    //     $positiveFeedback = $this->positiveFeedback;
    //     $negativeFeedback = $this->negativeFeedback;
    //     $statusCodes      = array_merge($positiveFeedback, $negativeFeedback);

    //     $statusIds = CodeMaster::where('type', 'application_status')
    //         ->whereIn('code', $statusCodes)
    //         ->pluck('id');

    //     $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
    //         ->whereIn('application_status_id', $statusIds)
    //         ->whereHas('applicationType', function ($query) {
    //             $query->where('code', $this->applicationType);
    //         })
    //         ->whereHas('user', function ($query) {
    //             $query->where('entity_id', auth()->user()->entity_id);
    //         })
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     $segment1       = request()->segment(1);
    //     $segment2       = request()->segment(2);
    //     $currentUrlPath = '/' . $segment1 . '/' . $segment2;

    //     $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

    //     $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.CetakLesenGeran.index', compact(
    //         'applications',
    //         'positiveFeedback',
    //         'negativeFeedback',
    //         'applicationType',
    //         'moduleName',
    //         'roleName',

    //     ));
    // }

    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // CodeMaster::seed('ppv04b-TT', '227', 'KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227);

        // $status227Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '227')
        //     ->value('id');

        // $applications = collect();

        // if ($applicationTypeId && $status227Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel', 'printLicenseGrant'])
        //         ->where('application_type_cm_id', $applicationTypeId)
        //         ->where('application_status_cm_id', $status227Id)
        //         ->whereHas('user', function ($query) use ($user) {
        //             $query->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();




        // Ensure status 227 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '227', 'KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227);
        $status227Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '227')
            ->pluck('id');

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();

        if ($applicationTypeId && $status227Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel', 'printLicenseGrant'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status227Ids);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            $applications = $query->orderBy('created_at', 'desc')->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        return view('app.application.PP_PPV_04_B.B.Pegawai.CetakLesenGeran.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',

        ));
    }

    public function create()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $ppv04bId = (string) (request()->query('ppv04b_id')
            ?? request()->query('application', ''));

        $application = $ppv04bId
            ? Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel', 'printLicenseGrant'])
                ->find($ppv04bId)
            : null;

        if ($ppv04bId && !$application) {
            abort(404);
        }

        $printLicenseGrant = optional($application)->printLicenseGrant
            ?? new Ppv04bPrintLicenseGrant();

        return view('app.application.PP_PPV_04_B.B.Pegawai.CetakLesenGeran.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'printLicenseGrant',

        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'pin_reference_last4' => ['nullable', 'string', 'max:10'],
            'pin_verified' => ['nullable', 'in:0,1'],
            'license_serial_number' => ['nullable', 'string', 'max:100'],
            'license_status' => ['required', 'in:pending,success,defect'],
            'license_defect_reason' => ['nullable', 'string', 'max:255'],
            'license_defect_notes' => ['nullable', 'string', 'max:2000'],
            'license_print_history' => ['nullable', 'string'],
            'grant_serial_number' => ['nullable', 'string', 'max:100'],
            'grant_status' => ['required', 'in:pending,success,defect'],
            'grant_defect_reason' => ['nullable', 'string', 'max:255'],
            'grant_defect_notes' => ['nullable', 'string', 'max:2000'],
            'grant_print_history' => ['nullable', 'string'],
        ]);

        $decodeHistory = function (?string $json, string $field) {
            if (blank($json)) {
                return [];
            }

            $decoded = json_decode($json, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                throw ValidationException::withMessages([
                    $field => __('Format rekod cetakan tidak sah.'),
                ]);
            }

            return array_values($decoded);
        };

        $ppv04bId = (string) $data['ppv04b_id'];
        $pinReference = filled($data['pin_reference_last4']) ? Str::upper(trim($data['pin_reference_last4'])) : null;
        $pinVerified = (int) ($data['pin_verified'] ?? 0) === 1;
        $licenseSerial = filled($data['license_serial_number']) ? Str::upper(trim($data['license_serial_number'])) : null;
        $licenseStatus = $data['license_status'];
        $licenseHistory = $decodeHistory($data['license_print_history'] ?? null, 'license_print_history');
        $licenseDefectReason = filled($data['license_defect_reason']) ? trim($data['license_defect_reason']) : null;
        $licenseDefectNotes = filled($data['license_defect_notes']) ? trim($data['license_defect_notes']) : null;
        $grantSerial = filled($data['grant_serial_number']) ? Str::upper(trim($data['grant_serial_number'])) : null;
        $grantStatus = $data['grant_status'];
        $grantHistory = $decodeHistory($data['grant_print_history'] ?? null, 'grant_print_history');
        $grantDefectReason = filled($data['grant_defect_reason']) ? trim($data['grant_defect_reason']) : null;
        $grantDefectNotes = filled($data['grant_defect_notes']) ? trim($data['grant_defect_notes']) : null;

        $user = Auth::user();
        $userId = (string) $user->getAuthIdentifier();

        CodeMaster::seed('ppv04b-TT', '228', 'KDP Cetak Lesen & Geran', 'KDP cetak lesen dan geran', 228);

        $status = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '228')
            ->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        try {
            DB::transaction(function () use ($ppv04bId, $pinReference, $pinVerified, $licenseSerial, $licenseStatus, $licenseHistory, $licenseDefectReason, $licenseDefectNotes, $grantSerial, $grantStatus, $grantHistory, $grantDefectReason, $grantDefectNotes, $userId, $status, $applicationType) {
                $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

                $creatorId = (string) ($application->created_by ?? $userId);

                $printLicenseGrant = Ppv04bPrintLicenseGrant::where('ppv04b_id', $ppv04bId)
                    ->lockForUpdate()
                    ->first();

                if (!$printLicenseGrant) {
                    $printLicenseGrant = new Ppv04bPrintLicenseGrant();
                    $printLicenseGrant->ppv04b_id = $ppv04bId;
                    $printLicenseGrant->created_by = $creatorId;
                }

                $printLicenseGrant->pin_reference_last4 = $pinReference;
                if ($pinVerified) {
                    $printLicenseGrant->pin_verified_at = now();
                    $printLicenseGrant->pin_verified_by = $userId;
                } else {
                    $printLicenseGrant->pin_verified_at = null;
                    $printLicenseGrant->pin_verified_by = null;
                }

                $printLicenseGrant->license_serial_number = $licenseSerial;
                $printLicenseGrant->license_status = $licenseStatus;
                $printLicenseGrant->license_print_history = $licenseHistory;
                $printLicenseGrant->license_defect_reason = $licenseDefectReason;
                $printLicenseGrant->license_defect_notes = $licenseDefectNotes;

                if ($licenseStatus === 'pending') {
                    $printLicenseGrant->license_printed_by = null;
                    $printLicenseGrant->license_printed_at = null;
                } else {
                    $printLicenseGrant->license_printed_by = $userId;
                    $printLicenseGrant->license_printed_at = now();
                }

                $printLicenseGrant->grant_serial_number = $grantSerial;
                $printLicenseGrant->grant_status = $grantStatus;
                $printLicenseGrant->grant_print_history = $grantHistory;
                $printLicenseGrant->grant_defect_reason = $grantDefectReason;
                $printLicenseGrant->grant_defect_notes = $grantDefectNotes;

                if ($grantStatus === 'pending') {
                    $printLicenseGrant->grant_printed_by = null;
                    $printLicenseGrant->grant_printed_at = null;
                } else {
                    $printLicenseGrant->grant_printed_by = $userId;
                    $printLicenseGrant->grant_printed_at = now();
                }

                $printLicenseGrant->updated_by = $userId;
                $printLicenseGrant->save();

                $application->application_type_cm_id = $applicationType->id;
                $application->application_status_cm_id = $status->id;
                $application->status = Ppv04b::STATUS_PENDING;
                $application->updated_by = $userId;
                $application->save();
            }, 5);
        } catch (\Throwable $exception) {
            Log::error('PPV-04B: gagal menyimpan rekod cetak lesen & geran.', [
                'exception_class' => get_class($exception),
                'exception_message' => $exception->getMessage(),
                'ppv04b_id' => $ppv04bId,
                'user_id' => $userId,
                'payload' => $request->except(['_token']),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan maklumat cetakan. Sila cuba lagi.');
        }

        return redirect()
            ->route('PP-PPV-04-B.CetakLesenGeran.index', ['ppv04b_id' => $ppv04bId])
            ->with('success', 'Maklumat cetakan lesen dan geran berjaya disimpan.');
    }


    // public function verifyPin(Request $request, string $ppv04bId)
    // {
    //     $payload = $request->validate([
    //         'pin' => ['required', 'string'],
    //     ]);

    //     $user = Auth::user();

    //     // 🔧 QUICK FIX: simpler, less strict lookup
    //     $application = Ppv04b::with('user')->findOrFail($ppv04bId);

    //     $pinRecord = Ppv04bNoPin::where('ppv04b_id', $application->id)->first();

    //     if (!$pinRecord || blank($pinRecord->pin_code)) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'PIN belum dijana untuk permohonan ini.',
    //         ], 422);
    //     }

    //     $submittedPin = trim($payload['pin']);

    //     if (!hash_equals($pinRecord->pin_code, $submittedPin)) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'PIN tidak sah.',
    //         ], 422);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'PIN disahkan.',
    //         'pin' => $pinRecord->pin_code,
    //         'generated_at' => optional($pinRecord->pin_generated_at)->format('Y-m-d H:i:s'),
    //     ]);
    // }

    public function verifyPin(Request $request, string $ppv04bId)
    {
        // 1) Validate input
        $payload = $request->validate([
            'pin' => ['required', 'string'],
        ]);

        $user = Auth::user();

        // 2) Find application safely (NO fail exception)
        $application = Ppv04b::with('user')->find($ppv04bId);

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan tidak ditemui atau telah dipadam.',
            ], 404);
        }

        // 3) Entity ownership check (still safe)
        // if ($application->user && $application->user->entity_id !== $user->entity_id) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Anda tidak mempunyai akses ke permohonan ini.',
        //     ], 403);
        // }

        // 4) Load PIN record
        $pinRecord = Ppv04bNoPin::where('ppv04b_id', $application->id)->first();

        if (!$pinRecord || blank($pinRecord->pin_code)) {
            return response()->json([
                'success' => false,
                'message' => 'PIN belum dijana untuk permohonan ini.',
            ], 422);
        }

        // 5) Compare PIN securely
        $submittedPin = trim($payload['pin']);

        if (!hash_equals($pinRecord->pin_code, $submittedPin)) {
            return response()->json([
                'success' => false,
                'message' => 'PIN tidak sah.',
            ], 422);
        }

        // 6) Success
        return response()->json([
            'success' => true,
            'message' => 'PIN disahkan.',
            'pin' => $pinRecord->pin_code,
            'generated_at' => optional($pinRecord->pin_generated_at)->format('Y-m-d H:i:s'),
        ]);
    }


}


// rekomen using this method 
// public function verifyPin(Request $request, string $ppv04bId)
// {
//     // 1) Validate input
//     $payload = $request->validate([
//         'pin' => ['required', 'string'],
//     ]);

//     $user = Auth::user();

//     // 2) Find application safely (NO fail exception)
//     $application = Ppv04b::with('user')->find($ppv04bId);

//     if (!$application) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Permohonan tidak ditemui atau telah dipadam.',
//         ], 404);
//     }

//     // 3) Entity ownership check (still safe)
//     if ($application->user && $application->user->entity_id !== $user->entity_id) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Anda tidak mempunyai akses ke permohonan ini.',
//         ], 403);
//     }

//     // 4) Load PIN record
//     $pinRecord = Ppv04bNoPin::where('ppv04b_id', $application->id)->first();

//     if (!$pinRecord || blank($pinRecord->pin_code)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'PIN belum dijana untuk permohonan ini.',
//         ], 422);
//     }

//     // 5) Compare PIN securely
//     $submittedPin = trim($payload['pin']);

//     if (!hash_equals($pinRecord->pin_code, $submittedPin)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'PIN tidak sah.',
//         ], 422);
//     }

//     // 6) Success
//     return response()->json([
//         'success'      => true,
//         'message'      => 'PIN disahkan.',
//         'pin'          => $pinRecord->pin_code,
//         'generated_at' => optional($pinRecord->pin_generated_at)->format('Y-m-d H:i:s'),
//     ]);
// }


// public function verifyPin(Request $request, string $ppv04bId)
// {
//     $payload = $request->validate([
//         'pin' => ['required', 'string'],
//     ]);

//     $user = Auth::user();

//     $application = Ppv04b::query()
//         ->with('user')
//         ->where('id', $ppv04bId)
//         ->whereHas('user', function ($query) use ($user) {
//             $query->where('entity_id', $user->entity_id);
//         })
//         ->firstOrFail();

//     $pinRecord = Ppv04bNoPin::where('ppv04b_id', $application->id)->first();

//     if (!$pinRecord || blank($pinRecord->pin_code)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'PIN belum dijana untuk permohonan ini.',
//         ], 422);
//     }

//     $submittedPin = trim($payload['pin']);

//     if (!hash_equals($pinRecord->pin_code, $submittedPin)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'PIN tidak sah.',
//         ], 422);
//     }

//     return response()->json([
//         'success' => true,
//         'message' => 'PIN disahkan.',
//         'pin' => $pinRecord->pin_code,
//         'generated_at' => optional($pinRecord->pin_generated_at)->format('Y-m-d H:i:s'),
//     ]);
// }

