<?php
namespace App\Http\Controllers\PP_PPV_08_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

use App\Models\PP_PPV_08_B\ppv04b_apply_date;
use App\Models\PP_PPV_08_B\Ppv04b;
use Illuminate\Support\Facades\Log;


class PindaLpiController extends Controller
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

    //     return view('app.application.PP_PPV_08_B.B.Pegawai.PindaTarikhLPI.index', compact(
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

        // Resolve application type (PP-PPV-04-B)
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // Ensure status 229 exists, then resolve its id
        CodeMaster::seed('ppv08b-TT', '229', 'Pemohon Mohon Tarikh Pemeriksaan', 'Pemohon mengisi tarikh pemeriksaan dicadangkan', 229);
        $status229Id = CodeMaster::where('type', 'ppv08b-TT')
            ->where('code', '229')
            ->value('id');

        // Pull PPV04B applications using CM id columns (type/status)
        $applications = collect();
        if ($applicationTypeId && $status229Id) {
            $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->where('application_status_cm_id', $status229Id)
                // ->where('user_id', $user->id) // keep user scoping like your original
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_08_B.B.Pegawai.PindaTarikhLPI.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
        ));
    }



    public function create(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $selectedPpv04bId = $request->query('application') ?? $request->query('ppv04b');
        $applyDate = null;

        if ($selectedPpv04bId) {
            $applyDate = ppv04b_apply_date::where('ppv04b_id', $selectedPpv04bId)
                ->latest('updated_at')
                ->first();
        }

        return view('app.application.PP_PPV_08_B.B.Pegawai.PindaTarikhLPI.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'applyDate',
            'selectedPpv04bId',

        ));
    }



    public function store(Request $request)
    {
        // 1) Validate
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'inspection_confirm_flag' => ['required', 'in:sah,pinda'],
            'inspection_date_new' => ['nullable', 'date', 'after_or_equal:today', 'required_if:inspection_confirm_flag,pinda'],
            'inspection_time_new' => ['nullable', 'date_format:H:i', 'required_if:inspection_confirm_flag,pinda'], // 24h
            'inspection_location_new' => ['nullable', 'string', 'max:255', 'required_if:inspection_confirm_flag,pinda'],
            'inspection_change_remarks' => ['required', 'string', 'max:1000'],
        ]);

        // If SAH, clear pinda-specific fields
        if ($validated['inspection_confirm_flag'] !== 'pinda') {
            $validated['inspection_date_new'] = null;
            $validated['inspection_time_new'] = null;
            $validated['inspection_location_new'] = null;
        }

        $userId = (string) Auth::id();

        // 2) Resolve CodeMaster (ensure 204 exists)
        CodeMaster::seed('ppv08b-TT', '204', 'Pinda / Sah Tarikh Pemeriksaan', 'FAD input & sah tarikh pemeriksaan', 204);

        $status204 = CodeMaster::where('type', 'ppv08b-TT')->where('code', '204')->firstOrFail();
        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        $existingApplyDate = ppv04b_apply_date::where('ppv04b_id', $validated['ppv04b_id'])
            ->latest('created_at')
            ->first();

        if (!$existingApplyDate) {
            return back()
                ->withInput()
                ->withErrors([
                    'ppv04b_id' => 'Maklumat tarikh pemeriksaan asal tidak ditemui untuk permohonan ini.',
                ]);
        }

        try {
            DB::transaction(function () use ($validated, $userId, $status204, $applicationType, $existingApplyDate) {
                // a) Lock app
                $app = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);

                // b) Update existing apply_date row with officer decision
                $applyDate = ppv04b_apply_date::whereKey($existingApplyDate->getKey())
                    ->lockForUpdate()
                    ->first();

                if (!$applyDate) {
                    throw ValidationException::withMessages([
                        'ppv04b_id' => 'Maklumat tarikh pemeriksaan asal tidak ditemui untuk permohonan ini.',
                    ]);
                }

                $applyDate->inspection_confirm_flag = $validated['inspection_confirm_flag'];
                $applyDate->inspection_date_new = $validated['inspection_date_new'];
                $applyDate->inspection_time_new = $validated['inspection_time_new'];
                $applyDate->inspection_location_new = $validated['inspection_location_new'];
                $applyDate->inspection_change_remarks = $validated['inspection_change_remarks'];

                if ($validated['inspection_confirm_flag'] === 'pinda') {
                    $applyDate->inspection_date = $validated['inspection_date_new'];
                    $applyDate->inspection_time = $validated['inspection_time_new'];
                    $applyDate->inspection_location = $validated['inspection_location_new'];
                }

                $applyDate->updated_by = $userId;
                $applyDate->save();

                // c) Update app status -> 204
                $app->application_type_cm_id = $applicationType->id;
                $app->application_status_cm_id = $status204->id;
                $app->status = Ppv04b::STATUS_PENDING;
                $app->updated_by = $userId;
                $app->save();
            });
        } catch (\Throwable $e) {
            Log::error('PPV04B Pinda/Sah Tarikh submission failed', [
                'user_id' => $userId,
                'ppv04b_id' => $validated['ppv04b_id'] ?? null,
                'request_method' => $request->method(),
                'request_url' => $request->fullUrl(),
                'request_ip' => $request->ip(),
                'session_id' => optional($request->session())->getId(),
                'request_payload' => $request->except(['_token']),
                'user_agent' => $request->userAgent(),
                'exception' => $e,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Maklumat pindaan/sah tarikh pemeriksaan gagal disimpan. Sila cuba lagi.');
        }

        // 3) Redirect
        return redirect()
            ->route('PP-PPV-04-B.PindaTarikh.index')
            ->with('success', 'Maklumat pindaan/sah tarikh pemeriksaan berjaya disimpan.');
    }

}
