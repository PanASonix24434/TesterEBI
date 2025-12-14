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
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class laporanperiksaVeselController extends Controller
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
            ->where('sequence_no', '106')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pegawai.4_laporanVesel.index', compact('reviews'));
    }

    public function create($id)
    {

        $application = ZonABVesselApplication::with([
            'user', // Applicant details
            'vessel', // Vessel details
            'applicationStatus', // Current status name
            // Add any other relationships needed to display files or other form data
            // e.g., 'uploadedDocuments', 'reviewDetails' if review is a separate model
        ])->findOrFail($id);

        return view('app.VeselZonAB.TT.pegawai.4_laporanVesel.create',['id'=>$id, 'today' => now()->toDateString()], compact('application'));
    }

    public function submit(Request $request, $id)
    {
        $userId = Auth::id();

        $application = ZonABVesselApplication::findOrFail($id);

        $userID = $application->user_id;

        $validated = $request->validate([

        'date_meeting' => 'nullable',
        'time_meeting' => 'nullable',
        'location' => 'nullable',
        'base' => 'nullable',
        'officer_incharge' => 'nullable',
        'officer_position' => 'nullable',
        'place_incharge' => 'nullable',

        'udv_length' => 'nullable',
        'udv_width' => 'nullable',
        'udv_depth' => 'nullable',
        'udv_tonnage' => 'nullable',

        'ugv_a' => 'nullable',
        'ugv_b' => 'nullable',
        'ugv_c' => 'nullable',
        'ugv_d' => 'nullable',
        'ugv_e' => 'nullable',
        'ugv_f' => 'nullable',

        'engine_brand' => 'nullable',
        'engine_model' => 'nullable',
        'horsepower' => 'nullable',
        'engine_no' => 'nullable',
        'has_turbo' => 'nullable',
        'is_brand_new' => 'nullable',
        'engine_pev' => 'nullable',
        'engine_pev_no' => 'nullable|required_if:engine_pev,1',
        'fueltank_unit' => 'nullable',
        'fueltank_capacity' => 'nullable',
        'generator_hp' => 'nullable',
        'generator_power' => 'nullable',

        'vessel_picture_right_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'vessel_picture_left_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'vessel_picture_front_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'vessel_picture_back_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'vessel_picture_overall_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',

        'engine_pic_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'engine_no_pic_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'engine_pev_no_pic_path' => 'nullable|required_if:engine_pev,1|file|mimes:jpg,jpeg,png|max:20480',
        'engine_turbo_pic_path' => 'nullable|required_if:has_turbo,1|file|mimes:jpg,jpeg,png|max:20480',
        'engine_generator_pic_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',

        'remarks' => 'required',
        'is_confirm' => 'required',
        ]);

        $files = [
        'vessel_picture_right_path' => 'vessel_picture_right_path',
        'vessel_picture_left_path' => 'vessel_picture_left_path',
        'vessel_picture_front_path' => 'vessel_picture_front_path',
        'vessel_picture_back_path' => 'vessel_picture_back_path',
        'vessel_picture_overall_path' => 'vessel_picture_overall_path',

        'engine_pic_path' => 'engine_pic_path',
        'engine_no_pic_path' => 'engine_no_pic_path',
        'engine_pev_no_pic_path' => 'engine_pev_no_pic_path',
        'engine_turbo_pic_path' => 'engine_turbo_pic_path',
        'engine_generator_pic_path' => 'engine_generator_pic_path',
    ];
    $filePaths = [];

    foreach ($files as $dbField => $formField) {
        if ($request->hasFile($formField)) {
            $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
        } else {
            $filePaths[$dbField] = null;
        }
    }

    $laporan = ZonABVesselLaporan::create([
            'user_id' => $userID,
            'application_id' => $id,
            'date_meeting' => $request->input('date_meeting'),
            'time_meeting' => $request->input('time_meeting'),
            'location' => $request->input('location'),
            'base' => $request->input('base'),
            'officer_incharge' => $request->input('officer_incharge'),
            'officer_position' => $request->input('officer_position'),
            'place_incharge' => $request->input('place_incharge'),
            'udv_length' => $request->input('udv_length'),
            'udv_width' => $request->input('udv_width'),
            'udv_depth' => $request->input('udv_depth'),
            'udv_tonnage' => $request->input('udv_tonnage'),

            'ugv_a' => $request->input('ugv_a'),
            'ugv_b' => $request->input('ugv_b'),
            'ugv_c' => $request->input('ugv_c'),
            'ugv_d' => $request->input('ugv_d'),
            'ugv_e' => $request->input('ugv_e'),
            'ugv_f' => $request->input('ugv_f'),

            'engine_brand' => $request->input('engine_brand'),
            'engine_model' => $request->input('engine_model'),
            'horsepower' => $request->input('horsepower'),
            'engine_no' => $request->input('engine_no'),
            'has_turbo' => $request->input('has_turbo'),
            'is_brand_new' => $request->input('is_brand_new'),
            'engine_pev' => $request->input('engine_pev'),
            'engine_pev_no' => $request->input('engine_pev_no'),
            'fueltank_unit' => $request->input('fueltank_unit'),
            'fueltank_capacity' => $request->input('fueltank_capacity'),
            'generator_hp' => $request->input('generator_hp'),
            'generator_power' => $request->input('generator_power'),

            'vessel_picture_right_path' => $filePaths['vessel_picture_right_path'],
            'vessel_picture_left_path' => $filePaths['vessel_picture_left_path'],
            'vessel_picture_front_path' => $filePaths['vessel_picture_front_path'],
            'vessel_picture_back_path' =>$filePaths['vessel_picture_back_path'],
            'vessel_picture_overall_path' => $filePaths['vessel_picture_overall_path'],

            'engine_pic_path' => $filePaths['engine_pic_path'],
            'engine_no_pic_path' => $filePaths['engine_no_pic_path'],
            'engine_pev_no_pic_path' => $filePaths['engine_pev_no_pic_path'],
            'engine_turbo_pic_path' => $filePaths['engine_turbo_pic_path'],
            'engine_generator_pic_path' => $filePaths['engine_generator_pic_path'],

            'created_by' => $userId,

        ]);

        $log = ZonABVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $request->input('remarks'),
            'sequence_no'           => $application->sequence_no,        // match form input name
            'confirmation_flag'     => $request->input('is_confirm'), // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);

        $application->update([
            'sequence_no' => $application->sequence_no + 1,
            'status' => 'Laporan Periksa Vesel',
        ]);
        $application->save();

        return redirect()->route('mppi-vessel-application-veselzonab-tt.vessel-inspection-report.index')->with('success', 'Laporan Periksa Vesel Berjaya Disimpan.');

    }

}
