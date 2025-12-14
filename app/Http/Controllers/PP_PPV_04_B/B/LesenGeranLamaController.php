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

class LesenGeranLamaController extends Controller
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

        // // Ensure status 224 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '224', 'KDP Semakan (2)', 'Semakan susulan oleh KDP', 224);
        // $status224Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '224')
        //     ->value('id');

        // // Query PPV04B using CM id columns (type/status) + entity scoping
        // $applications = collect();
        // if ($applicationTypeId && $status224Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status224Id)
        //         ->whereHas('user', function ($q) use ($user) {
        //             $q->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();



        // Ensure status 224 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '224', 'KDP Semakan (2)', 'Semakan susulan oleh KDP', 224);
        $status224Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '224')
            ->pluck('id');

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();
        if ($applicationTypeId && $status224Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status224Ids);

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

        return view('app.application.PP_PPV_04_B.B.Pegawai.LesenGeranLama.index', compact(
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

        return view('app.application.PP_PPV_04_B.B.Pegawai.LesenGeranLama.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'ppv04bNoPin',

        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'old_license_no_stage2' => ['required', 'string', 'max:255'],
            'old_grant_no_stage2' => ['required', 'string', 'max:255'],
        ]);

        $userId = (string) Auth::id();
        $ppv04bId = (string) $validated['ppv04b_id'];

        CodeMaster::seed('ppv04b-TT', '225', 'FAN Nombor Lesen & Geran Lama', 'Rekod nombor lesen & geran lama', 225);

        $status = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '225')
            ->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        DB::transaction(function () use ($validated, $userId, $ppv04bId, $status, $applicationType) {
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

            $record->old_license_no_stage2 = $validated['old_license_no_stage2'];
            $record->old_grant_no_stage2 = $validated['old_grant_no_stage2'];
            $record->updated_by = $userId;
            $record->save();

            $application->application_type_cm_id = $applicationType->id;
            $application->application_status_cm_id = $status->id;
            $application->status = Ppv04b::STATUS_PENDING;
            $application->updated_by = $userId;
            $application->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.LesenGeranLama.index')
            ->with('success', 'Maklumat lesen dan geran lama berjaya disimpan.');
    }

}
