<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_B;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\{Mail, Auth, DB};

use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog,
    SendsInspectionEmails,
    GeneratesLicenseNumber
};

use App\Models\{
    Application,
    ApplicationDocument,
    Codemaster,
    Vessel,
    ApplicationLog,
    ApplicationAppointment,
    ApplicationLicensePrint,
    Role,
    User_Roles,
    Inspection,
    ApplicationLegacy,
    PP_PVP_Application,
    ApplicationReceipt,
    ApplicationPin,
    ApplicationLicense
};



class CetakLesen extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected string $applicationType = 'PP-GE-01-B';
    protected array $negativeFeedback = ['26'];
    protected array $positiveFeedback = ['13'];
    protected array $appealFeedback = [];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = Codemaster::where('type', 'application_status_flow') // adjust 'type' if needed
            ->whereIn('code', $statusCodes)
            ->pluck('id')
            ->all();

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = "/{$segment1}/{$segment2}";

        $applicationType = Codemaster::getApplicationTypeByCode($this->applicationType);
        abort_if(!$applicationType, 404, 'Application type not found');

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applications = Application::query()
            ->where('application_type_id', $applicationType->id)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['vessel', 'status_application', 'type'])
            ->latest('updated_at')
            ->get();

        $sets = [
            // 'appeal'   => $this->appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        return view('app.PP_GE_01.PP_GE_01_B.Pegawai.CetakLesen.index', compact(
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
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $application = Application::find(request()->query('application_id'));

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_B.Pegawai.CetakLesen.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',

        ));
    }

    public function verifyPin(Request $request)
    {
        $request->validate([
            'application_id' => 'required|string',
            'pin' => 'required|string',
        ]);

        $applicationId = $request->input('application_id');
        $inputPin = $request->input('pin');

        $application = Application::with('pin')->find($applicationId);

        if (!$application) {
            return response()->json(['valid' => false, 'message' => 'Permohonan tidak dijumpai.'], 404);
        }

        if (!$application->pin) {
            return response()->json(['valid' => false, 'message' => 'PIN tidak wujud untuk permohonan ini.']);
        }

        // Verify using Hash::check
        $isValid = \Hash::check($inputPin, $application->pin->pin_hash);

        return response()->json([
            'valid' => $isValid,
            'message' => $isValid ? 'PIN sah' : 'PIN tidak sah'
        ]);
    }

    public function recordPrint(Request $request)
    {
        $data = $request->validate([
            'application_id' => 'required|string',
            'type' => 'required|in:lesen,geran',
            'serial_no' => 'required|string|max:100',
            'result' => 'required|in:ok,defect',
            'defect_reason' => 'required_if:result,defect|nullable|string|max:255',
            'note' => 'nullable|string|max:1000',
        ]);

        $application = Application::findOrFail($data['application_id']);
        $type = $data['type'];
        $isSuccess = $data['result'] === 'ok';

        DB::beginTransaction();
        try {
            // Ensure serial exists in inventory
            $serialInventory = \App\Models\LicenseSerialInventory::ensureInInventory(
                $data['serial_no'],
                null,
                $type === 'lesen' ? 'license' : 'grant'
            );

            if ($type === 'lesen') {
                if ($isSuccess) {
                    // Success: Save to application_licenses
                    ApplicationLicense::updateOrCreate(
                        ['application_id' => $application->id],
                        [
                            'license_no' => $data['serial_no'],
                            'created_by' => auth()->id(),
                            'updated_by' => auth()->id(),
                        ]
                    );

                    // Mark serial as used
                    $serialInventory->markUsed();
                }

                // Always record print attempt (success or fail)
                ApplicationLicensePrint::create([
                    'application_id' => $application->id,
                    'license_serial_inventory_id' => $serialInventory->id,
                    'result' => $isSuccess ? 'ok' : 'defect',
                    'defect_reason' => $data['defect_reason'] ?? null,
                    'note' => $data['note'] ?? null,
                    'printed_at' => now(),
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
            } else {
                // Geran: Only save if failed
                if (!$isSuccess) {
                    ApplicationLicensePrint::create([
                        'application_id' => $application->id,
                        'license_serial_inventory_id' => $serialInventory->id,
                        'result' => 'defect',
                        'defect_reason' => $data['defect_reason'] ?? null,
                        'note' => $data['note'] ?? null,
                        'printed_at' => now(),
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $isSuccess ? 'Cetakan berjaya direkod.' : 'Kecacatan direkod. Sila cuba semula.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal merekod cetakan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = $application->user;

        try{

            $applicationStatusCode = '14';
            $applicationStatus = CodeMaster::where('type', 'application_status_flow')->where('code', $applicationStatusCode)->value('id');

            $application->update([
                'application_status_id' => $applicationStatus->id,
                'updated_by' => auth()->id(),
            ]);
            
            DB::commit();
            return to_route('PP-GE-01-B.CetakLesen.index')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());    
        }
    }
}
