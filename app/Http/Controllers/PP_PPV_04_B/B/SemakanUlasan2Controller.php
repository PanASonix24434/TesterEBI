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
use PHPUnit\Framework\Attributes\BackupGlobals;

class SemakanUlasan2Controller extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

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

        // Ensure status 223 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '223', 'FAD Laporan LPI', 'FAD hasilkan laporan LPI', 223);
        $status223Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '223')
            ->pluck('id');

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();
        if ($applicationTypeId && $status223Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status223Ids);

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


        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.SemakanUlasan2.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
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
            ? Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])->find($ppv04bId)
            : null;

        if ($ppv04bId && !$application) {
            abort(404);
        }

        $ppv04bNoPin = $application
            ? Ppv04bNoPin::where('ppv04b_id', $application->id)->first()
            : null;

        $pelupusanBadgeClassStage1 = 'bg-success text-white';

        return view('app.application.PP_PPV_04_B.B.Pegawai.SemakanUlasan2.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'ppv04bNoPin',
            'pelupusanBadgeClassStage1',

        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'review_flag_stage1' => ['required', 'in:0,1'],
            'pelupusan_status_stage1' => ['nullable', 'in:selesai,belum_selesai,tiada_data'],
            'remarks_stage1' => ['required', 'string', 'max:2000'],
        ]);

        $userId = (string) Auth::id();
        $ppv04bId = (string) $validated['ppv04b_id'];

        // Ensure both statuses exist
        CodeMaster::seed('ppv04b-TT', '224', 'KDP Semakan (2) - Positif', 'Semakan susulan oleh KDP', 224);
        CodeMaster::seed('ppv04b-TT', '247', 'KDP Semakan (2) - Negatif', 'Semakan susulan oleh KDP (negatif)', 247);

        $status224 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '224')->firstOrFail();
        $status247 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '247')->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        $generatedPin = null;

        DB::transaction(function () use ($validated, $userId, $ppv04bId, $status224, $status247, $applicationType, &$generatedPin) {
            $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

            $record = Ppv04bNoPin::where('ppv04b_id', $ppv04bId)
                ->lockForUpdate()
                ->first();

            $creatorId = $record?->created_by
                ?? (string) ($application->created_by ?? $userId);

            if (!$record) {
                $record = new Ppv04bNoPin();
                $record->ppv04b_id = $ppv04bId;
                $record->created_by = $creatorId;
            }

            $isPositive = (int) $validated['review_flag_stage1'] === 1;

            $record->review_flag_stage1 = $isPositive;
            $record->pelupusan_status_stage1 = $validated['pelupusan_status_stage1'] ?? $record->pelupusan_status_stage1;
            $record->remarks_stage1 = $validated['remarks_stage1'];
            $record->updated_by = $userId;

            // if ($isPositive) {
            //     $previousPin = $record->pin_code;
            //     do {
            //         $generatedPin = $this->generatePin();
            //     } while ($previousPin && hash_equals($previousPin, $generatedPin));

            //     $record->pin_code         = $generatedPin;
            //     $record->pin_generated_at = now();
            // } else {
            //     $generatedPin             = null;
            //     $record->pin_code         = null;
            //     $record->pin_generated_at = null;
            // }

            $record->save();

            // === FLOW: 1 => 224, 0 => 247 ===
            $statusToApply = $isPositive ? $status224 : $status247;

            $application->application_type_cm_id = $applicationType->id;
            $application->application_status_cm_id = $statusToApply->id;
            $application->status = Ppv04b::STATUS_PENDING;
            $application->updated_by = $userId;
            $application->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.SemakanUlasan-2.index', ['application' => $ppv04bId])
            ->with('success', 'Maklumat semakan pelupusan berjaya disimpan.');
        // ->with('generated_pin', $generatedPin);
    }


    // protected function generatePin(): string
    // {
    //     return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    // }

}