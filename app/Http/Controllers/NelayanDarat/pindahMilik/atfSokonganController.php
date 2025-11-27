<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\PindahMilikAtfCondition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class atfSokonganController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications waiting for ATF support
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '331'); // ATF - Waiting for support
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['331'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.atf.2_sokongan.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }

    public function create(Request $request, $id)
    {
        $application = darat_application::with(['user', 'pindahMilikOwnership', 'applicationStatus'])
            ->findOrFail($id);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Get ATF condition
        $atfCondition = PindahMilikAtfCondition::where('application_id', $application->id)
            ->where('is_active', 1)
            ->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.atf.2_sokongan.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'atfCondition',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'decision' => 'required|in:SUPPORT,NOT_SUPPORT',
            'support_remarks' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $decision = $request->input('decision');
            $supportRemarks = $request->input('support_remarks');
            $remarks = $request->input('remarks');

            if ($decision === 'SUPPORT') {
                // Move to ATF keputusan
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '332') // ATF - Waiting for final decision
                    ->value('id');

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by' => $userId,
                ]);

                // Update ATF condition
                $atfCondition = PindahMilikAtfCondition::where('application_id', $application->id)
                    ->where('is_active', 1)
                    ->first();

                if ($atfCondition) {
                    $atfCondition->update([
                        'atf_status' => 'SUPPORTED',
                        'support_remarks' => $supportRemarks,
                        'supported_by' => $userId,
                        'supported_at' => now(),
                    ]);
                }

                darat_application_log::create([
                    'application_id' => $application->id,
                    'application_status_id' => $statusId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'remarks' => 'Sokongan ATF diberikan. Menunggu keputusan muktamad. ' . ($remarks ?? ''),
                ]);

            } else {
                // Not supported - back to PPW
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '307') // Back to PPW review
                    ->value('id');

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by' => $userId,
                ]);

                // Deactivate ATF condition
                $atfCondition = PindahMilikAtfCondition::where('application_id', $application->id)
                    ->where('is_active', 1)
                    ->first();

                if ($atfCondition) {
                    $atfCondition->update([
                        'atf_status' => 'NOT_SUPPORTED',
                        'support_remarks' => $supportRemarks,
                        'is_active' => 0,
                    ]);
                }

                darat_application_log::create([
                    'application_id' => $application->id,
                    'application_status_id' => $statusId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'remarks' => 'Sokongan ATF tidak diberikan. Dikembalikan kepada PPW. Sebab: ' . ($remarks ?? 'Tidak dinyatakan'),
                ]);
            }

            DB::commit();

            return redirect()->route('pindahMilik.atf.sokongan-01.index')
                ->with('success', 'Keputusan telah disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }
}
