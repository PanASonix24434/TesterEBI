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

use App\Models\PP_PPV_04_B\Ppv04bPayment;
use App\Models\PP_PPV_04_B\Ppv04bPrintLicenseGrant;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\BackupGlobals;

class PengesahanBayaranController extends Controller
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

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.PengesahanBayaran.index', compact(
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

        // CodeMaster::seed('ppv04b-TT', '226', 'FAD Resit Bayaran', 'Rekod resit bayaran oleh FAD', 226);

        // $status226Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '226')
        //     ->value('id');

        // $applications = collect();
        // if ($applicationTypeId && $status226Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id', $applicationTypeId)
        //         ->where('application_status_cm_id', $status226Id)
        //         ->whereHas('user', function ($query) use ($user) {
        //             $query->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1 = request()->segment(1);
        // $segment2 = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();



        // Ensure status 226 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '226', 'FAD Resit Bayaran', 'Rekod resit bayaran oleh FAD', 226);
        $status226Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '226')
            ->pluck('id');

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();
        if ($applicationTypeId && $status226Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status226Ids);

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


        return view('app.application.PP_PPV_04_B.B.Pegawai.PengesahanBayaran.index', compact(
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

        $payment = $ppv04bId
            ? Ppv04bPayment::where('ppv04b_id', $ppv04bId)->first()
            : null;

        if ($ppv04bId && !$application) {
            abort(404);
        }

        $printLicenseGrant = optional($application)->printLicenseGrant
            ?? new Ppv04bPrintLicenseGrant();

        return view('app.application.PP_PPV_04_B.B.Pegawai.PengesahanBayaran.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'printLicenseGrant',
            'payment',

        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'support_review_flag' => ['required', 'in:0,1'],
            'payment_confirmation' => [
                Rule::requiredIf(fn() => (int) $request->input('support_review_flag', 0) === 1),
                'nullable',
                'in:0,1',
            ],
            'support_remarks' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();
        $userId = (string) $user->getAuthIdentifier();

        $ppv04bId = (string) $data['ppv04b_id'];
        $supportFlagBool = (bool) ((int) $data['support_review_flag']);
        $requiresPayment = $supportFlagBool === true;
        $paymentFlagInput = array_key_exists('payment_confirmation', $data)
            ? $data['payment_confirmation']
            : null;
        $paymentFlagBool = $requiresPayment && $paymentFlagInput !== null
            ? (bool) ((int) $paymentFlagInput)
            : null;
        $supportRemarks = Str::upper(trim($data['support_remarks']));

        CodeMaster::seed('ppv04b-TT', '227', 'KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227);
        CodeMaster::seed('ppv04b-TT', '248', 'KDP Pengesahan Bayaran (Negatif)', 'KDP sahkan bayaran (negatif)', 248);

        // $status = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '227')
        //     ->firstOrFail();

        $status227 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '227')->firstOrFail();

        $status248 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '248')->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        try {
            DB::transaction(function () use ($ppv04bId, $supportFlagBool, $paymentFlagBool, $supportRemarks, $userId, $status227, $status248, $applicationType, $requiresPayment) {
                $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

                $creatorId = $application->wasRecentlyCreated
                    ? $userId
                    : (string) ($application->created_by ?? $userId);

                $printLicenseGrant = Ppv04bPrintLicenseGrant::where('ppv04b_id', $ppv04bId)
                    ->lockForUpdate()
                    ->first();

                if (!$printLicenseGrant) {
                    $printLicenseGrant = new Ppv04bPrintLicenseGrant();
                    $printLicenseGrant->ppv04b_id = $ppv04bId;
                    $printLicenseGrant->created_by = $creatorId;
                }

                $printLicenseGrant->support_review_flag = $supportFlagBool;
                $printLicenseGrant->support_remarks = $supportRemarks;
                $printLicenseGrant->support_reviewed_by = $userId;
                $printLicenseGrant->support_reviewed_at = now();

                if ($requiresPayment) {
                    $printLicenseGrant->payment_confirmation_flag = $paymentFlagBool;
                    $printLicenseGrant->payment_confirmed_by = $paymentFlagBool === null ? null : $userId;
                    $printLicenseGrant->payment_confirmed_at = $paymentFlagBool === null ? null : now();
                } else {
                    $printLicenseGrant->payment_confirmation_flag = null;
                    $printLicenseGrant->payment_confirmed_by = null;
                    $printLicenseGrant->payment_confirmed_at = null;
                }

                $printLicenseGrant->updated_by = $userId;
                $printLicenseGrant->save();

                // Decide flow: support_review_flag == 1 => 227 (positive), else => 248 (negative)
                $statusToApply = $supportFlagBool ? $status227 : $status248;

                $application->application_type_cm_id = $applicationType->id;
                $application->application_status_cm_id = $statusToApply->id;
                $application->status = Ppv04b::STATUS_PENDING;
                $application->updated_by = $userId;
                $application->save();
            }, 5);
        } catch (\Throwable $exception) {
            Log::error('PPV-04B: gagal mengesahkan bayaran.', [
                'exception_class' => get_class($exception),
                'exception_message' => $exception->getMessage(),
                'ppv04b_id' => $ppv04bId,
                'user_id' => $userId,
                'request' => [
                    'method' => $request->method(),
                    'path' => $request->path(),
                    'url' => $request->fullUrl(),
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ],
                'payload' => $request->except(['_token']),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Sistem menghadapi ralat semasa menyimpan pengesahan bayaran. Sila cuba sekali lagi.');
        }

        return redirect()
            ->route('PP-PPV-04-B.PengesahanBayaran.index')
            ->with('success', 'Pengesahan bayaran berjaya disimpan.');
    }
}












// Backup
// public function store(Request $request)
//     {
//         $data = $request->validate([
//             'ppv04b_id'           => ['required', 'uuid', 'exists:ppv04bs,id'],
//             'support_review_flag' => ['required', 'in:0,1'],
//             'payment_confirmation' => [
//                 Rule::requiredIf(fn () => (int) $request->input('support_review_flag', 0) === 1),
//                 'nullable',
//                 'in:0,1',
//             ],
//             'support_remarks'     => ['required', 'string', 'max:2000'],
//         ]);

//         $user   = Auth::user();
//         $userId = (string) $user->getAuthIdentifier();

//         $ppv04bId         = (string) $data['ppv04b_id'];
//         $supportFlagBool  = (bool) ((int) $data['support_review_flag']);
//         $requiresPayment  = $supportFlagBool === true;
//         $paymentFlagInput = array_key_exists('payment_confirmation', $data)
//             ? $data['payment_confirmation']
//             : null;
//         $paymentFlagBool = $requiresPayment && $paymentFlagInput !== null
//             ? (bool) ((int) $paymentFlagInput)
//             : null;
//         $supportRemarks = Str::upper(trim($data['support_remarks']));

//         CodeMaster::seed('ppv04b-TT', '227', 'KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227);

//         $status = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '227')
//             ->firstOrFail();

//         $applicationType = CodeMaster::where('type', 'application_type')
//             ->where('code', $this->applicationType)
//             ->firstOrFail();

//         try {
//             DB::transaction(function () use (
//                 $ppv04bId,
//                 $supportFlagBool,
//                 $paymentFlagBool,
//                 $supportRemarks,
//                 $userId,
//                 $status,
//                 $applicationType,
//                 $requiresPayment
//             ) {
//                 $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

//                 $creatorId = $application->wasRecentlyCreated
//                     ? $userId
//                     : (string) ($application->created_by ?? $userId);

//                 $printLicenseGrant = Ppv04bPrintLicenseGrant::where('ppv04b_id', $ppv04bId)
//                     ->lockForUpdate()
//                     ->first();

//                 if (! $printLicenseGrant) {
//                     $printLicenseGrant             = new Ppv04bPrintLicenseGrant();
//                     $printLicenseGrant->ppv04b_id  = $ppv04bId;
//                     $printLicenseGrant->created_by = $creatorId;
//                 }

//                 $printLicenseGrant->support_review_flag = $supportFlagBool;
//                 $printLicenseGrant->support_remarks     = $supportRemarks;
//                 $printLicenseGrant->support_reviewed_by = $userId;
//                 $printLicenseGrant->support_reviewed_at = now();

//                 if ($requiresPayment) {
//                     $printLicenseGrant->payment_confirmation_flag = $paymentFlagBool;
//                     $printLicenseGrant->payment_confirmed_by      = $paymentFlagBool === null ? null : $userId;
//                     $printLicenseGrant->payment_confirmed_at      = $paymentFlagBool === null ? null : now();
//                 } else {
//                     $printLicenseGrant->payment_confirmation_flag = null;
//                     $printLicenseGrant->payment_confirmed_by      = null;
//                     $printLicenseGrant->payment_confirmed_at      = null;
//                 }

//                 $printLicenseGrant->updated_by = $userId;
//                 $printLicenseGrant->save();

//                 $application->application_type_cm_id   = $applicationType->id;
//                 $application->application_status_cm_id = $status->id;
//                 $application->status                   = Ppv04b::STATUS_PENDING;
//                 $application->updated_by               = $userId;
//                 $application->save();
//             }, 5);
//         } catch (\Throwable $exception) {
//             Log::error('PPV-04B: gagal mengesahkan bayaran.', [
//                 'exception_class'   => get_class($exception),
//                 'exception_message' => $exception->getMessage(),
//                 'ppv04b_id'         => $ppv04bId,
//                 'user_id'           => $userId,
//                 'request'           => [
//                     'method' => $request->method(),
//                     'path'   => $request->path(),
//                     'url'    => $request->fullUrl(),
//                     'ip'     => $request->ip(),
//                     'user_agent' => $request->userAgent(),
//                 ],
//                 'payload' => $request->except(['_token']),
//             ]);

//             return back()
//                 ->withInput()
//                 ->with('error', 'Sistem menghadapi ralat semasa menyimpan pengesahan bayaran. Sila cuba sekali lagi.');
//         }

//         return redirect()
//             ->route('PP-PPV-04-B.PengesahanBayaran.index')
//             ->with('success', 'Pengesahan bayaran berjaya disimpan.');
//     }