<?php

namespace App\Http\Controllers\MppiVessel\TT;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
use App\Models\MPPI_Vessel\MppiVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class mengisiSLPController extends Controller
{
        public function index()
    {

        // 1. Get the ID for the 'MPPI-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'MPPI-TT')->value('id');

        // Handle case where 'MPPI-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'MPPI-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return MppiVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '108')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.TT.pemohon.3_slp.index', compact('reviews'));
    }

    public function create($id)
    {
        $applications = MppiVesselApplication::findOrFail($id);

        return view('app.mppiVessel.TT.pemohon.3_slp.create', compact('applications'));
    }

    public function submit(Request $request, $id)
    {
        $applications = MppiVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'keperluan_SLP'   => 'required',
            'tujuan_aktiviti' => 'required_if:keperluan_SLP,Perlu|max:255',
            'destinasi_dari'  => 'required_if:keperluan_SLP,Perlu|max:255',
            'destinasi_ke'    => 'required_if:keperluan_SLP,Perlu|max:255',
        ], [
            'tujuan_aktiviti.required_if' => 'Wajib diisi jika SLP diperlukan.',
            'destinasi_dari.required_if' => 'Wajib diisi jika SLP diperlukan.',
            'destinasi_ke.required_if' => 'Wajib diisi jika SLP diperlukan.',
        ]);

        // dd($validated);

        $need_slp = $validated['keperluan_SLP'] === 'Perlu';

        MppiVesselSlp::create([
            'application_id' => $id,
            'need_slp'       => $need_slp,
            'activity_name'  => $need_slp ? $validated['tujuan_aktiviti'] : null,
            'place_from'     => $need_slp ? $validated['destinasi_dari'] : null,
            'place_to'       => $need_slp ? $validated['destinasi_ke'] : null,
            'created_by'     => auth()->id(),
        ]);

            $applications->status = 'Mengisi SLP';
            $applications->sequence_no++;
            $applications->save();

            return redirect()->route('mppi-vessel-application-tt.slp-activity-declaration.index')->with('success', 'Mengisi SLP Berjaya!');
    }

}