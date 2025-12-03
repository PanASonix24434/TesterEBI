<?php

namespace App\Http\Controllers\MppiVessel\BDN\pegawai;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
use App\Mail\JanaSuratKickoffMeeting;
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

class laporan100Controller extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'MPPI-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('name', 'Vesel MPPI (Bina Dalam Negara)')->first()->id;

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
            ->where('sequence_no', '113')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.BDN.pegawai.11_laporan100.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $laporan = MppiVesselLaporan::where('application_id', $id)->first();

        $log = MppiVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();

        return view('app.mppiVessel.BDN.pegawai.11_laporan100.create1', compact('application', 'laporan', 'log'));
    }

    public function save(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $validated = $request->validate([
            // Maklumat Pemeriksa
            'date_meeting' => 'nullable',
            'time_meeting' => 'nullable',
            'location' => 'nullable',
            'base' => 'nullable',
            'officer_incharge' => 'nullable',
            'place_incharge' => 'nullable',
            'officer_position' => 'nullable',

            // Maklumat Vesel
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

            'vessel_picture_right_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'vessel_picture_left_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'vessel_picture_front_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'vessel_picture_back_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'vessel_picture_overall_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',

            // Maklumat Enjin
            'engine_brand' => 'nullable',
            'engine_model' => 'nullable',
            'horsepower' => 'nullable',
            'engine_no' => 'nullable',
            'has_turbo' => 'nullable',
            'is_brand_new' => 'nullable',
            'engine_pev' => 'nullable',
            'engine_pev_no' => 'nullable',
            'fueltank_unit' => 'nullable',
            'fueltank_capacity' => 'nullable',
            'generator_hp' => 'nullable',
            'generator_power' => 'nullable',

            'engine_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'engine_no_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'engine_pev_no_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'engine_turbo_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'engine_generator_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',

            // Perakuan
            'remarks' => 'nullable',
            'confirmation_flag' => 'nullable',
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
                // Preserve existing file path if no new file uploaded
                $existingLaporan = MppiVesselLaporan::where('application_id', $application->id)->first();
                $filePaths[$dbField] = $existingLaporan ? $existingLaporan->$dbField : null;
            }
        }

        $existingDraft = MppiVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '113',
                'confirmation_flag' => $request->confirmation_flag,
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        } else {
            MppiVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $request->confirmation_flag,
                'sequence_no' => '113',
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        }

        $existingLaporan = MppiVesselLaporan::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_confirm' => 0,
        ])->latest('created_at')->first();

        if ($existingLaporan) {
            $updateData = [
                'date_meeting' => $request->date_meeting,
                'time_meeting' => $request->time_meeting,
                'location' => $request->location,
                'base' => $request->base,
                'officer_incharge' => $request->officer_incharge,
                'place_incharge' => $request->place_incharge,
                // 'officer_position' => $request->officer_position,

                'udv_length' => $request->udv_length,
                'udv_width' => $request->udv_width,
                'udv_depth' => $request->udv_depth,
                'udv_tonnage' => $request->udv_tonnage,

                'ugv_a' => $request->ugv_a,
                'ugv_b' => $request->ugv_b,
                'ugv_c' => $request->ugv_c,
                'ugv_d' => $request->ugv_d,
                'ugv_e' => $request->ugv_e,
                'ugv_f' => $request->ugv_f,

                'engine_brand' => $request->engine_brand,
                'engine_model' => $request->engine_model,
                'horsepower' => $request->horsepower,
                'engine_no' => $request->engine_no,
                'has_turbo' => $request->has_turbo,
                'is_brand_new' => $request->is_brand_new,
                'engine_pev' => $request->engine_pev,
                'engine_pev_no' => $request->engine_pev_no,
                'fueltank_unit' => $request->fueltank_unit,
                'fueltank_capacity' => $request->fueltank_capacity,
                'generator_hp' => $request->generator_hp,
                'generator_power' => $request->generator_power,

                'is_confirm' => 0,
                'created_by' => Auth::user()->id,
                'updated_at' => now(),
            ];

            // Only update file paths if new files are uploaded
            foreach ($files as $dbField => $formField) {
                if ($request->hasFile($formField)) {
                    $updateData[$dbField] = $filePaths[$dbField];
                }
            }

            $existingLaporan->update($updateData);
        }else{
            $createData = [
                'application_id' => $application->id,
                'user_id' => $application->user_id,

                'date_meeting' => $request->date_meeting,
                'time_meeting' => $request->time_meeting,
                'location' => $request->location,
                'base' => $request->base,
                'officer_incharge' => $request->officer_incharge,
                'place_incharge' => $request->place_incharge,
                // 'officer_position' => $request->officer_position,

                'udv_length' => $request->udv_length,
                'udv_width' => $request->udv_width,
                'udv_depth' => $request->udv_depth,
                'udv_tonnage' => $request->udv_tonnage,

                'ugv_a' => $request->ugv_a,
                'ugv_b' => $request->ugv_b,
                'ugv_c' => $request->ugv_c,
                'ugv_d' => $request->ugv_d,
                'ugv_e' => $request->ugv_e,
                'ugv_f' => $request->ugv_f,

                'engine_brand' => $request->engine_brand,
                'engine_model' => $request->engine_model,
                'horsepower' => $request->horsepower,
                'engine_no' => $request->engine_no,
                'has_turbo' => $request->has_turbo,
                'is_brand_new' => $request->is_brand_new,
                'engine_pev' => $request->engine_pev,
                'engine_pev_no' => $request->engine_pev_no,
                'fueltank_unit' => $request->fueltank_unit,
                'fueltank_capacity' => $request->fueltank_capacity,
                'generator_hp' => $request->generator_hp,
                'generator_power' => $request->generator_power,

                'is_confirm' => 0,
                'created_by' => Auth::user()->id,
                'created_at' => now(),
            ];

            // Only include file paths if files are uploaded
            foreach ($files as $dbField => $formField) {
                if ($request->hasFile($formField)) {
                    $createData[$dbField] = $filePaths[$dbField];
                }
            }

            MppiVesselLaporan::create($createData);
        }

        return redirect()->route('mppi-vessel-application-bdn.100-vessel-construction-report.index')->with('success', 'Laporan 100% Pembinaan Vesel berjaya disimpan.');
            
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);
        
        // dd($request);

        $validated = $request->validate([
                // Maklumat Pemeriksa
            'date_meeting' => 'nullable',
            'time_meeting' => 'nullable',
            'location' => 'nullable',
            'base' => 'nullable',
            'officer_incharge' => 'nullable',
            'place_incharge' => 'nullable',
            'officer_position' => 'nullable',

            // Maklumat Vesel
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

            // 'vessel_picture_right_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            // 'vessel_picture_left_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            // 'vessel_picture_front_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            // 'vessel_picture_back_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            // 'vessel_picture_overall_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',

            // Maklumat Enjin
            'engine_brand' => 'nullable',
            'engine_model' => 'nullable',
            'horsepower' => 'nullable',
            'engine_no' => 'nullable',
            'has_turbo' => 'nullable',
            'is_brand_new' => 'nullable',
            'engine_pev' => 'nullable',
            'engine_pev_no' => 'nullable',
            'fueltank_unit' => 'nullable',
            'fueltank_capacity' => 'nullable',
            'generator_hp' => 'nullable',
            'generator_power' => 'nullable',

            // 'engine_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            // 'engine_no_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            // 'engine_pev_no_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            // 'engine_turbo_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            // 'engine_generator_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',

            // Perakuan
            'remarks' => 'nullable',
            'confirmation_flag' => 'nullable',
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
                // Preserve existing file path if no new file uploaded
                $existingLaporan = MppiVesselLaporan::where('application_id', $application->id)->first();
                $filePaths[$dbField] = $existingLaporan ? $existingLaporan->$dbField : null;
            }
        }

        $existingDraft = MppiVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '113',
                'confirmation_flag' => $request->confirmation_flag,
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        } else {
            MppiVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 1, 
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $request->confirmation_flag,
                'sequence_no' => '113',
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        }

        // Update or create laporan with final confirmation
        $existingLaporan = MppiVesselLaporan::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
        ])->latest('created_at')->first();

        if ($existingLaporan) {
            $updateData = [
                'date_meeting' => $request->date_meeting,
                'time_meeting' => $request->time_meeting,
                'location' => $request->location,
                'base' => $request->base,
                'officer_incharge' => $request->officer_incharge,
                'place_incharge' => $request->place_incharge,
                // 'officer_position' => $request->officer_position,

                'udv_length' => $request->udv_length,
                'udv_width' => $request->udv_width,
                'udv_depth' => $request->udv_depth,
                'udv_tonnage' => $request->udv_tonnage,

                'ugv_a' => $request->ugv_a,
                'ugv_b' => $request->ugv_b,
                'ugv_c' => $request->ugv_c,
                'ugv_d' => $request->ugv_d,
                'ugv_e' => $request->ugv_e,
                'ugv_f' => $request->ugv_f,

                'engine_brand' => $request->engine_brand,
                'engine_model' => $request->engine_model,
                'horsepower' => $request->horsepower,
                'engine_no' => $request->engine_no,
                'has_turbo' => $request->has_turbo,
                'is_brand_new' => $request->is_brand_new,
                'engine_pev' => $request->engine_pev,
                'engine_pev_no' => $request->engine_pev_no,
                'fueltank_unit' => $request->fueltank_unit,
                'fueltank_capacity' => $request->fueltank_capacity,
                'generator_hp' => $request->generator_hp,
                'generator_power' => $request->generator_power,

                'is_confirm' => 1, // Final confirmation
                'created_by' => Auth::user()->id,
                'updated_at' => now(),
            ];

            // Only update file paths if new files are uploaded
            foreach ($files as $dbField => $formField) {
                if ($request->hasFile($formField)) {
                    $updateData[$dbField] = $filePaths[$dbField];
                }
            }

            $existingLaporan->update($updateData);
        } else {
            $createData = [
                'application_id' => $application->id,
                'user_id' => $application->user_id,

                'date_meeting' => $request->date_meeting,
                'time_meeting' => $request->time_meeting,
                'location' => $request->location,
                'base' => $request->base,
                'officer_incharge' => $request->officer_incharge,
                'place_incharge' => $request->place_incharge,
                // 'officer_position' => $request->officer_position,

                'udv_length' => $request->udv_length,
                'udv_width' => $request->udv_width,
                'udv_depth' => $request->udv_depth,
                'udv_tonnage' => $request->udv_tonnage,

                'ugv_a' => $request->ugv_a,
                'ugv_b' => $request->ugv_b,
                'ugv_c' => $request->ugv_c,
                'ugv_d' => $request->ugv_d,
                'ugv_e' => $request->ugv_e,
                'ugv_f' => $request->ugv_f,

                'engine_brand' => $request->engine_brand,
                'engine_model' => $request->engine_model,
                'horsepower' => $request->horsepower,
                'engine_no' => $request->engine_no,
                'has_turbo' => $request->has_turbo,
                'is_brand_new' => $request->is_brand_new,
                'engine_pev' => $request->engine_pev,
                'engine_pev_no' => $request->engine_pev_no,
                'fueltank_unit' => $request->fueltank_unit,
                'fueltank_capacity' => $request->fueltank_capacity,
                'generator_hp' => $request->generator_hp,
                'generator_power' => $request->generator_power,

                'is_confirm' => 1, // Final confirmation
                'created_by' => Auth::user()->id,
                'created_at' => now(),
            ];

            // Only include file paths if files are uploaded
            foreach ($files as $dbField => $formField) {
                if ($request->hasFile($formField)) {
                    $createData[$dbField] = $filePaths[$dbField];
                }
            }

            MppiVesselLaporan::create($createData);
        }

        $application->update([
            'application_status_id' => CodeMaster::where('code', '114')->where('type', 'MPPI-BDN')->first()->id,
            'sequence_no' => '114',
            'status' => 'Laporan 100% Pembinaan Vesel',
            'updated_at' => now(),
        ]);

        return redirect()->route('mppi-vessel-application-bdn.100-vessel-construction-report.index')->with('success', 'Laporan 100% Pembinaan Vesel berjaya dihantar.');
    }
}