<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\PindahMilikHebahanNotice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class hebahanSemakanController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications requiring Hebahan
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '320'); // Hebahan process
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['320'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.hebahan.1_semakan.index', compact(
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

        // Get Hebahan notice
        $hebahanNotice = PindahMilikHebahanNotice::where('application_id', $application->id)
            ->where('is_active', 1)
            ->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.hebahan.1_semakan.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'hebahanNotice',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'decision' => 'required|in:APPROVE,REJECT',
            'hebahan_period_days' => 'nullable|integer|min:1|max:90',
            'hebahan_details' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $decision = $request->input('decision');
            $hebahanPeriod = $request->input('hebahan_period_days');
            $hebahanDetails = $request->input('hebahan_details');
            $remarks = $request->input('remarks');

            if ($decision === 'APPROVE') {
                // Move to Hebahan publication
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '321') // Hebahan - Waiting for publication
                    ->value('id');

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by' => $userId,
                ]);

                // Update or create Hebahan notice
                $hebahanNotice = PindahMilikHebahanNotice::where('application_id', $application->id)
                    ->where('is_active', 1)
                    ->first();

                if ($hebahanNotice) {
                    $hebahanNotice->update([
                        'hebahan_status' => 'REVIEWED',
                        'hebahan_period_days' => $hebahanPeriod,
                        'hebahan_details' => $hebahanDetails,
                        'reviewed_by' => $userId,
                        'reviewed_at' => now(),
                    ]);
                } else {
                    PindahMilikHebahanNotice::create([
                        'application_id' => $application->id,
                        'hebahan_status' => 'REVIEWED',
                        'hebahan_period_days' => $hebahanPeriod,
                        'hebahan_details' => $hebahanDetails,
                        'reviewed_by' => $userId,
                        'reviewed_at' => now(),
                        'is_active' => 1,
                        'created_by' => $userId,
                    ]);
                }

                darat_application_log::create([
                    'application_id' => $application->id,
                    'application_status_id' => $statusId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'remarks' => 'Semakan Hebahan diluluskan. Tempoh hebahan: ' . ($hebahanPeriod ?? 'N/A') . ' hari. Menunggu penerbitan. ' . ($remarks ?? ''),
                ]);

            } else {
                // Reject - back to PPW
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '307') // Back to PPW review
                    ->value('id');

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by' => $userId,
                ]);

                // Deactivate Hebahan notice
                $hebahanNotice = PindahMilikHebahanNotice::where('application_id', $application->id)
                    ->where('is_active', 1)
                    ->first();

                if ($hebahanNotice) {
                    $hebahanNotice->update([
                        'hebahan_status' => 'REJECTED',
                        'is_active' => 0,
                    ]);
                }

                darat_application_log::create([
                    'application_id' => $application->id,
                    'application_status_id' => $statusId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'remarks' => 'Semakan Hebahan ditolak. Dikembalikan kepada PPW. Sebab: ' . ($remarks ?? 'Tidak dinyatakan'),
                ]);
            }

            DB::commit();

            return redirect()->route('pindahMilik.hebahan.semakan-01.index')
                ->with('success', 'Keputusan telah disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }
}
