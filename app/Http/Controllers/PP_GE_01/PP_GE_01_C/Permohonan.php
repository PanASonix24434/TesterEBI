<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_C;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationAppointment;
use App\Models\GE\GeEngineInfo;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\ApplicationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog,
    SendsInspectionEmails,
    GeneratesReferenceNumber,
    HasStatusBadge
};

class Permohonan extends Controller
{

    use CreatesApplicationLog, HasStatusBadge, GeneratesReferenceNumber;

    protected $applicationType = 'PP-GE-01-C';

    protected $negativeFeedback = ['32'];

    protected $positiveFeedback = ['1', '2', '5', '4', '6', '10', '11', '13','14','16','21','23','25','26','27','35','37','38','39','56', '90', '123','125'];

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
            // ->whereHas('vessel', fn($q) => $q->where('zone', 'SAMPAN'))
            ->with(['status_application', 'pin'])
            ->latest()
            ->get();

        $sets = [
            'appeal' => $appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        // dd($applications);

        return view('app.PP_GE_01.PP_GE_01_C.Pemohon.index', compact(
            'applications',
            'positiveFeedback',
            'appealFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));

    }

    public function create(Request $request)
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_C.Pemohon.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',

        ));
    }

    public function store(Request $request)
    {

        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = Codemaster::where('code', $this->applicationType)->value('id');
        $applicationStatusId = CodeMaster::getApplicationStatusFlowByCode('1', 'single');

        $tab = strtoupper((string) $request->input('current_tab'));
        $user = auth()->user();



        DB::beginTransaction();


        $request->validate([
            'vesselSelect' => 'nullable',
            'mainBrand' => 'nullable',
            'mainModel' => 'nullable',
            'mainHP' => 'nullable',
            'mainNo' => 'nullable',
            'extraBrand' => 'nullable',
            'extraModel' => 'nullable',
            'extraHP' => 'nullable',
            'extraNo' => 'nullable',
            'proofPayment' => 'nullable|file|max:10240',
        ]);

        try {
            $application = Application::create([
                'application_type_id' => $applicationTypeId,
                'application_status_id' => $applicationStatusId->id,
                'user_id' => $user->id,
                'vessel_id' => $request->vesselSelect,

                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $geEngineInfo = GeEngineInfo::create([
                'ge_application_id' => $application->id,
                'engine_brand' => $request->mainBrand,
                'engine_model' => $request->mainModel,
                'engine_no' => $request->mainNo,
                'engine_hp' => $request->mainHP,
            ]);

            if ($request->extraBrand && $request->extraModel && $request->extraHP && $request->extraNo) {
                $geEngineInfo = GeEngineInfo::create([
                    'ge_application_id' => $application->id,
                    'engine_brand' => $request->extraBrand,
                    'engine_model' => $request->extraModel,
                    'engine_no' => $request->extraNo,
                    'engine_hp' => $request->extraHP,
                ]);
            }

            if ($request->proofPayment) {
                $proofPayment = $request->proofPayment->store('proof_payment', 'public');
                $savedProofPayment = ApplicationDocument::create([
                    'application_id' => $application->id,
                    'name' => 'Resit Pembayaran Enjin',
                    'path' => $proofPayment,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);
            }

            DB::commit();

            return redirect()->route('PP-GE-01-C.Permohonan.index')->with('success', 'Berjaya disimpan.');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function suggestInspecttionDate100(Request $request)
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $application = Application::where('id', $request->query('application_id'))
            ->where('user_id', $user->id)
            ->with('status_application')
            ->firstOrFail();

        if (optional($application->status_application)->code !== '123') {
            return to_route('PP-GE-01-C.Permohonan.index')
                ->with('error', 'Permohonan ini tidak berada pada status yang betul untuk mencadangkan tarikh pemeriksaan.');
        }

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_C.Pemohon.create_suggestInspecttionDate100', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
        ));
    }

    public function appeal()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $application = Application::find(request()->query('application_id'));

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_C.Pemohon.appeal', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
        ));
    }

    public function storeAppeal(Request $request)
    {
        $tab = strtoupper((string) $request->input('current_tab'));
        $user = auth()->user();

        DB::beginTransaction();

        // dd('1',$request->all());

        try {
            $data = $request->validate([
                'application_id' => ['required'],
                'remarks' => ['required', 'string', 'max:5000'],
                'file_descriptions' => ['array'],
                'file_descriptions.*' => ['nullable', 'string', 'max:255'],
                'attachments' => ['array'],
                'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            ]);

            $application = Application::findOrFail($data['application_id']);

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

            // $statusCode = $vessel->id != $sarawakId ? '25' : '23';

            $statusCode = '25';

            $applicationStatusId = CodeMaster::getApplicationStatusFlowByCode($statusCode, 'single');

            $application->update([
                'application_status_id' => $applicationStatusId->id,
                'updated_by' => $user->id,
            ]);

            $this->createApplicationLog(
                application: $applicationId,
                applicationStatusId: $applicationStatusId->id,
                remarks: $remarks,
                reviewStatus: null,
            );

            DB::commit();

            return to_route('PP-GE-01-C.Permohonan.index')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi.' . $e->getMessage());
        }     
    }

    public function storeDate(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'application_id' => ['required', 'uuid'],
            'inspection_date' => ['required', 'date', 'after_or_equal:' . now()->toDateString()],
            'inspection_time' => ['required', 'date_format:H:i'],
            'nama_pangkalan' => ['required', 'string', 'max:255'],
            'inspection_images' => ['required', 'array', 'min:3', 'max:3'],
            'inspection_images.*' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $application = Application::where('id', $data['application_id'])
            ->where('user_id', $user->id)
            ->with('status_application')
            ->firstOrFail();

        if (optional($application->status_application)->code !== '123') {
            return back()->withInput()->with('error', 'Permohonan ini tidak berada pada status yang betul untuk mencadangkan tarikh pemeriksaan.');
        }

        DB::beginTransaction();

        $storedFiles = [];

        try {
            $appointment = $application->appointments()
                ->where('appointment_type', 'Inspection100')
                ->first();

            $appointmentData = [
                'appointment_date' => $data['inspection_date'],
                'appointment_time' => $data['inspection_time'],
                'location' => $data['nama_pangkalan'],
                'updated_by' => $user->id,
            ];

            if ($appointment) {
                $appointment->update($appointmentData);
            } else {
                $application->appointments()->create(array_merge($appointmentData, [
                    'appointment_type' => 'Inspection100',
                    'created_by' => $user->id,
                ]));
            }

            foreach ($request->file('inspection_images', []) as $index => $file) {
                if (!$file) {
                    continue;
                }

                $originalName = $file->getClientOriginalName();
                $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'inspection-image';
                $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                $filename = sprintf('%s_%s_%s.%s', $base, now()->format('Ymd_His'), Str::random(6), $ext);

                $path = $file->storeAs('inspection/100', $filename, 'public');
                $storedFiles[] = $path;

                ApplicationDocument::create([
                    'application_id' => $application->id,
                    'name' => 'Gambar Pemeriksaan 100% #' . ($index + 1),
                    'path' => $path,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);
            }

            $nextStatus = CodeMaster::getApplicationStatusFlowByCode('4', 'single');
            if ($nextStatus) {
                $application->update([
                    'application_status_id' => $nextStatus->id,
                    'updated_by' => $user->id,
                ]);

                $this->createApplicationLog(
                    application: $application->id,
                    applicationStatusId: $nextStatus->id,
                    remarks: 'Cadangan tarikh pemeriksaan 100% dihantar oleh pemohon.',
                    reviewStatus: null,
                );
            }

            DB::commit();

            return to_route('PP-GE-01-C.Permohonan.index')
                ->with('success', 'Cadangan tarikh pemeriksaan berjaya dihantar.');
        } catch (\Throwable $e) {
            DB::rollBack();

            foreach ($storedFiles as $filePath) {
                Storage::disk('public')->delete($filePath);
            }

            return back()->withInput()->with('error', 'Gagal menghantar cadangan tarikh pemeriksaan. ' . $e->getMessage());
        }
    }

}
