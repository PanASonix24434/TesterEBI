<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// // Note: Other model imports removed for clarity as they are not used here

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLpi;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Mail\JanaSuratKickoffMeetingppv04a;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NoSsdGeran04AController extends Controller
{
    public function index()
    {
        $currentStepStatus = $this->getCodeMasterStatus('123', 'Semakan Berjaya', 123);

        if (!$currentStepStatus) {
            Log::error("CodeMaster entry for code '123' and type 'ppv04a-BDN' not found. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // $reviews = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m6s2_nossd.index', compact('applications'));
        } else {
            // Build the main query, chaining all filters and eager loads before calling paginate()
            $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
                ->where('application_status_id', $currentStepStatus->id)
                ->where('sequence_no', '123')
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }
        return view('app.application.PP_PPV_04_A.m6s2_nossd.index', compact('applications'));
    }

    public function form($id)
    {
        $application = ppv04aVesselApplication::find($id);

        // $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        //     ->where('application_id', $application->id)
        //     ->orderBy('created_at', 'desc') // <-- This ensures newest first!
        //     ->get();

                $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        return view('app.application.PP_PPV_04_A.m6s2_nossd.form', compact('application', 'logs'));
    }

    public function store(Request $request, $id = null)
    {
        $validated = $request->validate([
            'no_ssd_lesen' => 'required|string|max:255',
            'no_ssd_geran' => 'required|string|max:255',
            'uuid' => 'nullable|string',
        ]);

        $applicationId = $id ?? ($validated['uuid'] ?? null);

        if (empty($applicationId)) {
            Log::error('No application identifier provided when submitting old SSD details.');
            return redirect()->back()->with('error', 'Permohonan tidak ditemui.')->withInput();
        }

        $application = ppv04aVesselApplication::find($applicationId);

        if (is_null($application)) {
            Log::error('ppv04aVesselApplication not found for SSD submission.', [
                'application_id' => $applicationId,
            ]);

            return redirect()->back()->with('error', 'Permohonan tidak ditemui.')->withInput();
        }

        $nextStepStatus = $this->getCodeMasterStatus('124', 'Maklumat SSD Lama Telah Diterima', 124);

        if (!$nextStepStatus) {
            Log::error("CodeMaster entry for code '124' and type 'ppv04a-BDN' not found during SSD submission.");

            return redirect()->back()->with('error', 'Konfigurasi status permohonan tidak lengkap.')->withInput();
        }

        DB::beginTransaction();

        try {
            $application->update([
                'old_ssd_license' => $validated['no_ssd_lesen'],
                'old_ssd_grant' => $validated['no_ssd_geran'],
                'application_status_id' => $nextStepStatus->id,
                'sequence_no' => '124',
                'status' => 'Maklumat SSD Lama Telah Diterima',
                'updated_by' => Auth::id(),
            ]);

            ppv04aVesselLog::create([
                'application_id' => $application->id,
                'application_status_id' => $nextStepStatus->id,
                'sequence_no' => '124',
                'remarks' => 'Maklumat SSD lama telah dikemas kini.',
                'created_by' => Auth::id(),
                'is_active' => 1,
            ]);

            DB::commit();

            return redirect()
                ->route('permohonan-vesel.no-ssd-geran.index', $application->id)
                ->with('success', 'Maklumat SSD lama berjaya dihantar.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Error submitting old SSD details.', [
                'error' => $e->getMessage(),
                'application_id' => $application->id,
            ]);

            return redirect()
                ->back()
                ->with('error', 'Ralat berlaku semasa menghantar maklumat. Sila cuba lagi.')
                ->withInput();
        }
    }

    private function getCodeMasterStatus(string $code, string $name, ?int $order = null): ?CodeMaster
    {
        $status = CodeMaster::where('type', 'ppv04a-BDN')
            ->where('code', $code)
            ->first();

        if (!$status) {
            CodeMaster::seed('ppv04a-BDN', $code, $name, $name, $order);
            $status = CodeMaster::where('type', 'ppv04a-BDN')
                ->where('code', $code)
                ->first();
        }

        return $status;
    }
}



