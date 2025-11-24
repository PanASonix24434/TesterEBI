<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bApplyDateHobOne;

use Illuminate\Support\Facades\Log;


class CadangHOBController extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        // Keep existing feedback arrays for the view
        $positiveFeedback = $this->positiveFeedback ?? [];
        $negativeFeedback = $this->negativeFeedback ?? [];

        /**
         * 1) Resolve application type (e.g. "PP-PPV-04-B") to its CodeMaster id
         */
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        /**
         * 2) Ensure status 208 exists under ppv04b-TT, then resolve its id
         *    208: PPN/JPLS Semakan — "Semakan oleh PPN/JPLS"
         */
        // CodeMaster::seed('ppv04b-TT', '208', 'PPN/JPLS Semakan', 'Semakan oleh PPN/JPLS', 208);
        // $status208Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '208')
        //     ->value('id');

        // /**
        //  * 3) Pull PPV04B applications using CM id columns (fast & unambiguous).
        //  *    IMPORTANT: Do NOT filter by user_id here (officer views would miss rows).
        //  *    We gently scope by the same entity when users.entity_id exists.
        //  */
        // $applications = collect();

        // if ($applicationTypeId && $status208Id) {
        //     $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status208Id);

        //     // If your users table has entity scoping, apply it (prevents showing other entities)
        //     if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
        //         $query->whereHas('user', function ($q) use ($user) {
        //             $q->where('entity_id', $user->entity_id);
        //         });
        //     }

        //     $applications = $query->orderBy('created_at', 'desc')->get();
        // }

        // // Resolve module for current URL (unchanged)
        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        // $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();





        // Ensure status 208 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '208', 'PPN/JPLS Semakan', 'Semakan oleh PPN/JPLS', 208);
        $status208Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '208')
            ->pluck('id');

        /**
         * Pull PPV04B applications using CM id columns (fast & unambiguous).
         * IMPORTANT: Do NOT blanket-filter by user_id here (officer views would miss rows).
         * We gently scope by the same entity when users.entity_id exists.
         */
        $applications = collect();

        if ($applicationTypeId && $status208Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status208Ids);

            // If your users table has entity scoping, apply it (prevents showing other entities)
            // if (Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            // If you must restrict *applicants* to their own records, keep this role-gated scope:
            // if (in_array($roleName, ['Pemohon', 'Applicant'], true)) {
            //     $query->where('user_id', $user->id);
            // }

            $applications = $query->orderBy('created_at', 'desc')->get();
        }

        // Resolve module for current URL (unchanged)
        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        return view('app.application.PP_PPV_04_B.B.Pegawai.CadangHOB.index', compact(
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

        $usersList = User::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();

        $ppv04bId = request()->query('ppv04b_id') ?: request()->query('application');

        $cadangHob = null;

        if ($ppv04bId) {
            $cadangHob = Ppv04bApplyDateHobOne::where('ppv04b_id', $ppv04bId)->first();
        }

        return view('app.application.PP_PPV_04_B.B.Pegawai.CadangHOB.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'ppv04bId',
            'cadangHob',
            'usersList',

        ));
    }

    //store


    public function store(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'inspection_date' => ['required', 'date', 'after_or_equal:today'],
            'inspection_time' => ['nullable', 'date_format:H:i'],
            'inspection_location' => ['required', 'string', 'max:255'],
            'review_remarks' => ['required', 'string', 'max:1000'],
        ]);

        $userId = (string) Auth::id();

        $payload = [
            'inspection_date' => $validated['inspection_date'],
            'inspection_time' => $validated['inspection_time'] ?? null,
            'inspection_location' => $validated['inspection_location'],
            'review_remarks' => $validated['review_remarks'],
            'updated_by' => $userId,
        ];

        // Ensure CodeMaster 209 exists and resolve IDs
        CodeMaster::seed('ppv04b-TT', '209', 'KCSPT Input Pemeriksaan HOB', 'KCSPT cadang/susun HOB', 209);
        $status209 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '209')->firstOrFail();
        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        try {
            DB::transaction(function () use ($validated, $payload, $userId, $status209, $applicationType): void {
                // a) Update/create HOB record
                $record = Ppv04bApplyDateHobOne::firstOrNew([
                    'ppv04b_id' => $validated['ppv04b_id'],
                ]);

                if (!$record->exists) {
                    $record->created_by = $userId;
                }

                $record->fill($payload);
                $record->save();

                // b) Update the application status → 209
                $app = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);
                $app->application_type_cm_id = $applicationType->id;
                $app->application_status_cm_id = $status209->id;
                $app->status = Ppv04b::STATUS_PENDING;
                $app->updated_by = $userId;
                $app->save();
            });
        } catch (\Throwable $e) {
            Log::error('PPV04B HOB scheduling submission failed', [
                'user_id' => $userId,
                'ppv04b_id' => $validated['ppv04b_id'],
                'exception' => $e,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Maklumat cadangan tarikh pemeriksaan HOB gagal disimpan. Sila cuba lagi.');
        }

        return redirect()
            ->route('PP-PPV-04-B.CadangHOB.index', [
                'ppv04b_id' => $validated['ppv04b_id'],
                'application' => $validated['ppv04b_id'],
            ])
            ->with('success', 'Maklumat cadangan tarikh pemeriksaan HOB berjaya disimpan.');
    }



}
