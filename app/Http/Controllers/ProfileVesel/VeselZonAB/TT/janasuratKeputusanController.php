<?php

namespace App\Http\Controllers\VeselZonAB\TT;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselLaporan;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class janasuratKeputusanController extends Controller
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
            ->where('sequence_no', '109')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pegawai.7_suratKeputusan.index', compact('reviews'));
    }

    public function create($id)
    {
        $applications = ZonABVesselApplication::findOrFail($id);

        $applicationLogs = ZonABVesselLog::where('application_id', $id)->get();
        
        // Get laporan data for the inspection report tab
        $laporan = ZonABVesselLaporan::where('application_id', $id)->first();

        return view('app.VeselZonAB.TT.pegawai.7_suratKeputusan.create', compact('applications', 'applicationLogs', 'laporan'));
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);  

        $recipient_email = $application->user->email ?? null;
        $name           = $application->user->name;;
        $mail_title  = 'Pendaftaran Vesel MPPI'; // Change to dynamic if needed
        $today_date = date('d F Y');
        $staff_name        = auth()->user()->name;

        $approval_no = $application->vessel->approval_no;
        $vessel_no = $application->vessel->no_pendaftaran;
        $ref_no = $application->ref_no;

        $validated = $request->validate([
            'review_status' => 'required',
            'ulasan' => 'required',
        ]);

        $log = ZonABVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'review_flag'           => $request->input('review_status'), // match form input name
            'remarks'               => $request->input('remarks'),
            'sequence_no'           => $application->sequence_no, // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);

        if (!$recipient_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel pemohon.');
        }

        if ($request->input('review_status') == '1') {
            $result = "LULUS";
            $log = ZonABVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $validated['ulasan'],
            'sequence_no'           => $application->sequence_no,        // match form input name
            'confirmation_flag'     => $validated['review_status'], // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
            ]);
            $application->sequence_no++;
            $application->status = 'Penjanaan Surat Keputusan';
            $application->is_approved = 1;
            $application->save();
        } elseif ($request->input('review_status') == '0') {
            $result = "TIDAK LULUS";     
            $remarks  = $request->input('ulasan');
            $log = ZonABVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $validated['ulasan'],
            'sequence_no'           => $application->sequence_no,        // match form input name
            'confirmation_flag'     => $validated['review_status'], // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);
            $application->sequence_no++;
            $application->is_approved = 0;
            $application->status = 'Ditolak';
            $application->save();
        } else{
            $result = "TIDAK LENGKAP";
            $remarks  = $request->input('ulasan');
            $log = ZonABVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $validated['ulasan'],
            'sequence_no'           => $application->sequence_no,        // match form input name
            'confirmation_flag'     => $validated['review_status'], // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
            ]);
            $application->sequence_no++;
            $application->status = 'Penjanaan Surat Keputusan';
            $application->is_approved = 1;
            $application->save();
        }

        $data = [
            'name' => $name,
            'mail_title' => $mail_title,
            'date' => $today_date,
            'staff_name' => $staff_name,
            'approval_no' => $approval_no,
            'vessel_no' => $vessel_no,
            'ref_no' => $ref_no,
            'result' => $result,
            'remarks' => in_array($result, ['TIDAK LULUS', 'TIDAK LENGKAP']) ? $remarks : null,
            'negeri' => 'Negeri', // You can make this dynamic based on application data
            'daerah' => 'Daerah', // You can make this dynamic based on application data
            'tarikh' => $today_date,
            'application' => $application,
            'laporan' => ZonABVesselLaporan::where('application_id', $id)->first(),
        ];

        // dd($data);

        Mail::to($recipient_email)->send(
            new \App\Mail\JanaSuratKeputusan($data)
        );

        return redirect()->route('mppi-vessel-application-veselzonab-tt.result-letter-generation.index')->with('success', 'Penjanaan Surat Keputusan Berjaya');
    }
}
