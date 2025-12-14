<?php

namespace App\Http\Controllers\VeselZonAB\TT;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselLaporan;
use App\Models\VeselZonAB\ZonABVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class mengisiSLPController extends Controller
{
        public function index()
    {

        // 1. Get the ID for the 'VeselZonAB-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'VeselZonAB-TT')->value('id');

        // Handle case where 'VeselZonAB-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'VeselZonAB-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '110')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pemohon.3_slp.index', compact('reviews'));
    }

    public function create($id)
    {
        $applications = ZonABVesselApplication::findOrFail($id);

        return view('app.VeselZonAB.TT.pemohon.3_slp.create', compact('applications'));
    }

    public function submit(Request $request, $id)
    {
        $applications = ZonABVesselApplication::findOrFail($id);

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

        ZonABVesselSlp::create([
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

            return redirect()->route('mppi-vessel-application-veselzonab-tt.slp-activity-declaration.index')->with('success', 'Mengisi SLP Berjaya!');
    }

}
