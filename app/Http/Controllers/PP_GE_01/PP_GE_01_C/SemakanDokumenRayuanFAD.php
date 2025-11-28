<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_C;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\Application;
use App\Models\ApplicationLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Support\BuildsApplicationTimeline;
use App\Support\CreatesApplicationLog;

class SemakanDokumenRayuanFAD extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected $applicationType = 'PP-GE-01-C';

    protected $negativeFeedback = ['32'];

    protected $positiveFeedback = ['1'];

    protected $draftFeedback = [];

    protected $appealFeedback = [];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $appealFeedback = $this->appealFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback, $appealFeedback);

        $statusIds = CodeMaster::where('type', 'application_status_flow')
            ->whereIn('code', $statusCodes)
            ->pluck('id');

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applications = Application::where('application_type_id', $applicationType->id)
            ->where('user_id', $user->id)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['status_application'])
            ->latest()
            ->get();

        $sets = [
            'appeal' => $appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.SemakanDokumenRayuanFAD.index', compact(
            'applications',
            'positiveFeedback',
            'appealFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));

    }

    public function create()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');
        $application         = Application::find(request()->query('application_id'));

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.SemakanDokumenRayuanFAD.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'application',
            'moduleName',

        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $application = Application::find($request->application_id);

        $applicationId = $request->query('application_id');

        DB::beginTransaction();

        try {

            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

                $request->validate([
                    'review_flag' => ['required'],
                    'inspection_date' => ['exclude_unless:review_flag,1', 'required'],
                    'inspection_time' => ['exclude_unless:review_flag,1', 'required'],
                    'inspection_place' => ['exclude_unless:review_flag,1', 'required'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'inspection_date.required' => 'Tarikh diperlukan.',
                    'inspection_time.required' => 'Masa diperlukan.',
                    'inspection_place.required' => 'Lokasi diperlukan.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $applicationStatusCode = $request->boolean('review_flag') ? '5' : '3';

                $reviewStatusFinal = $request->reviewFlag === '1' ? ApplicationLog::ACT_LENGKAP : ApplicationLog::ACT_TIDAK_LENGKAP;

                if ($request->review_flag === '1') {
                    $application->appointments()->create([
                        'appointment_type' => 'LPI_Marine',
                        'appointment_date' => $request->date('inspection_date'),
                        'appointment_time' => $request->input('inspection_time'),
                        'location' => $request->string('inspection_place'),
                        'created_by' => auth()->id(),
                    ]);
                }


            $applicationStatusId = Codemaster::where('type', 'application_status_flow')->where('code', $applicationStatusCode)->value('id');

            $application->update([
                'application_status_id' => $applicationStatusId,
                'updated_by' => auth()->id(),
            ]);

            $this->createApplicationLog(
                application: $applicationId,
                applicationStatusId: $applicationStatusId,
                remarks: $request->input('remarks') ?? null,
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();

            return to_route('PP-GE-01-C.SemakanDokumenRayuanFAD.index')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }


        
        
    }
}
