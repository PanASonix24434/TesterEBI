<?php

namespace App\Http\Controllers\PP_PVP\PP_PVP_01;

use App\Http\Controllers\Controller;
use App\Models\PantasCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Support\{CreatesApplicationLog, HasStatusBadge};
use App\Models\{Application, ApplicationDocument, CodeMaster, Vessel, ApplicationLog, PP_PVP_Application};

class PemohonController extends Controller
{

    use CreatesApplicationLog, HasStatusBadge;

    protected $applicationType = 'PP-PVP-01';

    protected $negativeFeedback = ['22', '12'];

    protected $positiveFeedback = ['1', '2', '5', '4', '6', '10', '11', '13', '16', '23', '25', '26', '27', '14'];

    protected $appealFeedback = ['9'];

    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $appealFeedback = $this->appealFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback, $appealFeedback);

        $statusIds = CodeMaster::where('type', 'application_status')
            ->whereIn('code', $statusCodes)
            ->pluck('id');

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applications = Application::where('application_type_id', $applicationType->id)
            ->where('user_id', $user->id)
            ->whereHas('vessel', fn($q) => $q->where('zone', 'SAMPAN'))
            ->with(['vessel', 'status_application'])
            ->latest()
            ->get();

        $sets = [
            'appeal' => $appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        $vessel = Vessel::where('user_id', auth()->id())->where('zone', 'SAMPAN')->latest()->first();

        return view('app.PP-PVP.PP_PVP_01.Pemohon.index', compact(
            'applications',
            'positiveFeedback',
            'appealFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
            'vessel'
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

        $certificate = PantasCertificate::where('user_id', $user->id)->latest()->first();

        return view('app.PP-PVP.PP_PVP_01.Pemohon.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'certificate',
        ));
    }

    public function appeal(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $certificate = PantasCertificate::where('user_id', $user->id)->latest()->first();

        $statusIds = CodeMaster::getApplicationStatusFlowByCode($this->appealFeedback, 'array');

        $applicationLog = ApplicationLog::with('creator.roles')->where('application_id', $applicationId)->whereIn('application_status_id', $statusIds)->latest()->first();

        $officerLog = $applicationLog?->creator?->roles->first();

        return view('app.PP-PVP.PP_PVP_01.Pemohon.appeal', compact(
            'user',
            'roleName',

            'applicationTypeId',
            'moduleName',
            'certificate',
            'applicationLog',
            'officerLog',
            'application'
        ));
    }

    public function store(Request $request)
    {
        $tab = strtoupper((string) $request->input('current_tab'));
        $user = auth()->user();

        DB::beginTransaction();

        try {
            // Vars for final log
            $applicationId = null;
            $applicationStatusId = null;
            $remarks = null;

            switch ($tab) {
                case 'PERMOHONAN': {

                        // Validate
                        $request->validate([
                            'perakuan' => 'required|string|max:100',
                            'pemeriksaan' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
                        ]);

                        // Resolve references
                        $vessel = Vessel::where('user_id', $user->id)->where('zone', 'SAMMPAN')->latest('created_at')->firstOrFail();

                        $applicationTypeId = CodeMaster::where('code', $this->applicationType)->value('id');
                        $applicationStatusId = CodeMaster::getApplicationStatusFlowByCode('1', 'single');

                        if (!$applicationTypeId || !$applicationStatusId->id) {
                            throw new \RuntimeException('Ralat Berlaku');
                        }

                        $application = Application::create([
                            'user_id' => $user->id,
                            'vessel_id' => $vessel->id,
                            'application_type_id' => $applicationTypeId,
                            'application_status_id' => $applicationStatusId->id, // if this is a model; else just $applicationStatusId
                            'entity_id' =>  $vessel->entity_id ?? null,
                            'status' => 'pending',
                            'updated_by' => $user->id,
                        ]);

                        $applicationId = $application->id;

                        // Single optional document
                        $storedPath = null;
                        $originalName = null;

                        if ($request->hasFile('pemeriksaan')) {
                            $file = $request->file('pemeriksaan');
                            $originalName = $file->getClientOriginalName();

                            $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'document';
                            $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
                            $filename = sprintf('%s_%s_%s.%s', $base, now()->format('Ymd_His'), Str::random(6), $ext);

                            $storedPath = $file->storeAs('application/documents', $filename, 'public');
                        }

                        ApplicationDocument::updateOrCreate(
                            ['application_id' => $applicationId],
                            ['name' => $originalName, 'path' => $storedPath]
                        );

                        PP_PVP_Application::updateOrCreate(
                            ['application_id' => $applicationId],
                            [
                                'health_declaration' => $request->input('perakuan'),
                                'created_by' => $user->id,
                            ]
                        );

                        break;
                    }

                case 'RAYUAN': {

                        $data = $request->validate([
                            'application_id' => ['required'],
                            'remarks' => ['required', 'string', 'max:5000'],
                            'file_descriptions' => ['array'],
                            'file_descriptions.*' => ['nullable', 'string', 'max:255'],
                            'attachments' => ['array'],
                            'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                        ]);

                        $application = Application::findOrFail($data['application_id']);

                        $vessel = Vessel::where('id', $application->vessel_id)->latest()->first();

                        $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->first('id');

                        $applicationId = $application->id;
                        $remarks = $data['remarks'];

                        // Files (each -> its own row)
                        $descs = $data['file_descriptions'] ?? [];
                        $files = $request->file('attachments', []);

                        foreach ($files as $idx => $file) {
                            if (!$file)
                                continue;

                            $originalName = $file->getClientOriginalName();
                            $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'document';
                            $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
                            $filename = sprintf('%s_%s_%s.%s', $base, now()->format('Ymd_His'), Str::random(6), $ext);
                            $path = $file->storeAs('application/documents', $filename, 'public');

                            ApplicationDocument::create([
                                'application_id' => $applicationId,
                                'name' => $originalName,
                                'path' => $path,
                                // add 'description' => $descs[$idx] ?? null, if your table has this column
                            ]);
                        }

                        $statusCode = $vessel->id != $sarawakId ? '25' : '23';

                        $applicationStatusId = CodeMaster::getApplicationStatusFlowByCode($statusCode, 'single');

                        $application->update([
                            'application_status_id' => $applicationStatusId->id,
                            'updated_by' => $user->id,
                        ]);

                        break;
                    }

                default: {
                        abort(422, 'Tab tidak sah.');
                    }
            }

            // Final log (safe if PERMOHONAN/RAYUAN ran)
            $this->createApplicationLog(
                application: $applicationId,
                applicationStatusId: $applicationStatusId->id,
                remarks: $remarks,
                reviewStatus: null,
            );

            DB::commit();

            return to_route('PP-PVP-01.pemohon.index')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi.' . $e->getMessage());
        }
    }
}
