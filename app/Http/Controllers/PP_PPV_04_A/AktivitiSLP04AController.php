<?php

namespace App\Http\Controllers\PP_PPV_04_A;


use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class AktivitiSLP04AController extends Controller
{
    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aBdnCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where the application type code might not exist (important for robustness)
        if (is_null($ppv04aBdnCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m5s1_borang-aktiviti.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aBdnCodeId)
            ->whereIn('sequence_no', ['117', '129'])
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m5s1_borang-aktiviti.index', compact('applications'));
    }

    public function register_SLP(string $uuid)
    {
        $application = ppv04aVesselApplication::with('slp')->findOrFail($uuid);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $slp = $application->slp;

        return view('app.application.PP_PPV_04_A.aktivitiSLP', compact('application','logs', 'slp'));
    }

    // public function store(Request $request)
    public function store(Request $request, string $uuid)
    {
        $application = ppv04aVesselApplication::findOrFail($uuid);
        $request->validate([
            // 'uuid' => 'required|exists:ppv04a_vessel_application,id',
            'perlu_SLP' => 'required|in:Perlu,Tidak Perlu',
            'tujuan_aktiviti' => 'nullable|string|max:255',
            'destinasi_dari' => 'nullable|string|max:255',
            'destinasi_ke' => 'nullable|string|max:255',
        ]);

        // $application = ppv04aVesselApplication::findOrFail($request->uuid);

        // Additional validation for fields when SLP is required
        if ($request->perlu_SLP === 'Perlu') {
            $request->validate([
                'tujuan_aktiviti' => 'required|string|max:255',
                'destinasi_dari' => 'required|string|max:255',
                'destinasi_ke' => 'required|string|max:255',
            ]);
        }

        try {
            DB::beginTransaction();

            $needSlp = $request->perlu_SLP === 'Perlu';

            ppv04aVesselSlp::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'need_slp' => $needSlp,
                    'activity_name' => $needSlp ? $request->tujuan_aktiviti : null,
                    'place_from' => $needSlp ? $request->destinasi_dari : null,
                    'place_to' => $needSlp ? $request->destinasi_ke : null,
                    'created_by' => Auth::id(),
                ]
            );

            if ($needSlp) {
                $status = CodeMaster::where('code', '118')->where('type', 'ppv04a-BDN')->first();
                $application->update([
                    'application_status_id' => optional($status)->id,
                    'sequence_no' => '118',
                    'status' => 'Aktiviti SLP Didaftarkan',
                    'updated_at' => now(),
                ]);
                } else {
                $status = CodeMaster::where('code', '119')->where('type', 'ppv04a-BDN')->first();
                $application->update([
                    'application_status_id' => optional($status)->id,
                    'sequence_no' => '119',
                    'status' => 'Aktiviti SLP Diisi',
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('permohonan-vesel.permohonan.index')
                ->with('success', 'Deklarasi aktiviti SLP telah berjaya dihantar.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error submitting SLP activity declaration: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', 'Ralat berlaku semasa menghantar deklarasi aktiviti SLP. Sila cuba lagi.');
        }
    }
}

