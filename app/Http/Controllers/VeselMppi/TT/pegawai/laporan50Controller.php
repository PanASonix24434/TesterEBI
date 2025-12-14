<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselPemantauan;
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

class laporan50Controller extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'PPV05B' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        // Handle case where 'PPV05B' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV05B' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '110')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.9_laporan50.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $pemantauan = ZonABVesselPemantauan::where('application_id', $id)->first();

        $log = ZonABVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();

        return view('app.VeselMppi.TT.pegawai.9_laporan50.create1', compact('application', 'pemantauan', 'log'));
    }

    public function save($id, Request $request)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $request->validate([
            'engine_brand' => 'required',
            'engine_model' => 'required',
            'horsepower' => 'required',
            'engine_no' => 'required',
            'has_turbo' => 'required',
            'engine_pev' => 'required',
            'engine_pev_no' => 'nullable',

            'vessel_picture_1_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'vessel_picture_2_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'vessel_picture_3_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

            'engine_pic_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'engine_no_pic_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'engine_pev_no_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'engine_generator_pic_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'engine_turbo_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

            'confirmation_flag' => 'required',
            'ulasan' => 'required',
        ]);


        $files = [
            'vessel_picture_1_path' => 'vessel_picture_1_path',
            'vessel_picture_2_path' => 'vessel_picture_2_path',
            'vessel_picture_3_path' => 'vessel_picture_3_path',

            'engine_pic_path' => 'engine_pic_path',
            'engine_no_pic_path' => 'engine_no_pic_path',
            'engine_pev_no_pic_path' => 'engine_pev_no_pic_path',
            'engine_generator_pic_path' => 'engine_generator_pic_path',
            'engine_turbo_pic_path' => 'engine_turbo_pic_path',
        ];
        $filePaths = [];

        foreach ($files as $dbField => $formField) {
            if ($request->hasFile($formField)) {
                $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
            } else {
                $filePaths[$dbField] = null;
            }
        }


        $existingDraft = ZonABVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '110',
                'confirmation_flag' => $request->confirmation_flag,
                'remarks' => $request->ulasan,
                'created_at' => now(),
            ]);
        } else {
            ZonABVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $request->confirmation_flag,
                'sequence_no' => '110',
                'remarks' => $request->ulasan,
                'created_at' => now(),
            ]);
        }

        $existingPemantauan = ZonABVesselPemantauan::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_confirm' => 0,
        ])->latest('created_at')->first();

        if ($existingPemantauan) {
            $existingPemantauan->update([
                'engine_brand' => $request->engine_brand,
                'engine_model' => $request->engine_model,
                'horsepower' => $request->horsepower,
                'engine_no' => $request->engine_no,
                'has_turbo' => $request->has_turbo,
                'engine_pev' => $request->engine_pev,
                'engine_pev_no' => $request->engine_pev_no,

                'vessel_picture_1_path' => $filePaths['vessel_picture_1_path'],
                'vessel_picture_2_path' => $filePaths['vessel_picture_2_path'],
                'vessel_picture_3_path' => $filePaths['vessel_picture_3_path'],

                'engine_pic_path' => $filePaths['engine_pic_path'],
                'engine_no_pic_path' => $filePaths['engine_no_pic_path'],
                'engine_pev_no_pic_path' => $filePaths['engine_pev_no_pic_path'],
                'engine_generator_pic_path' => $filePaths['engine_generator_pic_path'],
                'engine_turbo_pic_path' => $filePaths['engine_turbo_pic_path'],

                'is_confirm' => 0,
                'created_at' => now(),
            ]);
        } else {
            ZonABVesselPemantauan::create([
                'application_id' => $application->id,
                'user_id' => $application->user_id,

                'engine_brand' => $request->engine_brand,
                'engine_model' => $request->engine_model,
                'horsepower' => $request->horsepower,
                'engine_no' => $request->engine_no,
                'has_turbo' => $request->has_turbo,
                'engine_pev' => $request->engine_pev,
                'engine_pev_no' => $request->engine_pev_no,

                'vessel_picture_1_path' => $filePaths['vessel_picture_1_path'],
                'vessel_picture_2_path' => $filePaths['vessel_picture_2_path'],
                'vessel_picture_3_path' => $filePaths['vessel_picture_3_path'],

                'engine_pic_path' => $filePaths['engine_pic_path'],
                'engine_no_pic_path' => $filePaths['engine_no_pic_path'],
                'engine_pev_no_pic_path' => $filePaths['engine_pev_no_pic_path'],
                'engine_generator_pic_path' => $filePaths['engine_generator_pic_path'],
                'engine_turbo_pic_path' => $filePaths['engine_turbo_pic_path'],

                'created_by' => Auth::user()->id,
                'is_confirm' => 0,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('ppv-mppi-tt.50-vessel-construction-report.index')->with('success', 'Laporan 50% berjaya disimpan.');

    }

    public function submit($id, Request $request)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $request->validate([
            'engine_brand' => 'required',
            'engine_model' => 'required',
            'horsepower' => 'required',
            'engine_no' => 'required',
            'has_turbo' => 'required',
            'engine_pev' => 'required',
            'engine_pev_no' => 'nullable',

            'vessel_picture_1_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'vessel_picture_2_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'vessel_picture_3_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',

            'engine_pic_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'engine_no_pic_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'engine_pev_no_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'engine_generator_pic_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'engine_turbo_pic_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',

            'confirmation_flag' => 'required',
            'ulasan' => 'required',
        ]);


        $files = [
            'vessel_picture_1_path' => 'vessel_picture_1_path',
            'vessel_picture_2_path' => 'vessel_picture_2_path',
            'vessel_picture_3_path' => 'vessel_picture_3_path',

            'engine_pic_path' => 'engine_pic_path',
            'engine_no_pic_path' => 'engine_no_pic_path',
            'engine_pev_no_pic_path' => 'engine_pev_no_pic_path',
            'engine_generator_pic_path' => 'engine_generator_pic_path',
            'engine_turbo_pic_path' => 'engine_turbo_pic_path',
        ];
        $filePaths = [];

        $existingPemantauan = ZonABVesselPemantauan::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_confirm' => 0,
        ])->latest('created_at')->first();

        foreach ($files as $dbField => $formField) {
            if ($request->hasFile($formField)) {
                $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
            } else {
                $filePaths[$dbField] = $existingPemantauan ? $existingPemantauan->$dbField : null;
            }
        }

        if ($existingPemantauan) {
            $existingPemantauan->update([
                'engine_brand' => $request->engine_brand,
                'engine_model' => $request->engine_model,
                'horsepower' => $request->horsepower,
                'engine_no' => $request->engine_no,
                'has_turbo' => $request->has_turbo,
                'engine_pev' => $request->engine_pev,
                'engine_pev_no' => $request->engine_pev_no,

                'vessel_picture_1_path' => $filePaths['vessel_picture_1_path'],
                'vessel_picture_2_path' => $filePaths['vessel_picture_2_path'],
                'vessel_picture_3_path' => $filePaths['vessel_picture_3_path'],

                'engine_pic_path' => $filePaths['engine_pic_path'],
                'engine_no_pic_path' => $filePaths['engine_no_pic_path'],
                'engine_pev_no_pic_path' => $filePaths['engine_pev_no_pic_path'],
                'engine_generator_pic_path' => $filePaths['engine_generator_pic_path'],
                'engine_turbo_pic_path' => $filePaths['engine_turbo_pic_path'],

                'is_confirm' => 1,
                'created_at' => now(),
            ]);
        } else {
            ZonABVesselPemantauan::create([
                'application_id' => $application->id,
                'user_id' => $application->user_id,

                'engine_brand' => $request->engine_brand,
                'engine_model' => $request->engine_model,
                'horsepower' => $request->horsepower,
                'engine_no' => $request->engine_no,
                'has_turbo' => $request->has_turbo,
                'engine_pev' => $request->engine_pev,
                'engine_pev_no' => $request->engine_pev_no,

                'vessel_picture_1_path' => $filePaths['vessel_picture_1_path'],
                'vessel_picture_2_path' => $filePaths['vessel_picture_2_path'],
                'vessel_picture_3_path' => $filePaths['vessel_picture_3_path'],

                'engine_pic_path' => $filePaths['engine_pic_path'],
                'engine_no_pic_path' => $filePaths['engine_no_pic_path'],
                'engine_pev_no_pic_path' => $filePaths['engine_pev_no_pic_path'],
                'engine_generator_pic_path' => $filePaths['engine_generator_pic_path'],
                'engine_turbo_pic_path' => $filePaths['engine_turbo_pic_path'],

                'created_by' => Auth::user()->id,
                'is_confirm' => 1,
                'created_at' => now(),
            ]);
        }

        $existingDraft = ZonABVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '110',
                'confirmation_flag' => $request->confirmation_flag,
                'remarks' => $request->ulasan,
                'is_active' => 1,
                'created_at' => now(),
            ]);
        } else {
            ZonABVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 1, 
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $request->confirmation_flag,
                'sequence_no' => '110',
                'remarks' => $request->ulasan,
                'created_at' => now(),
            ]);
        }

        if ($request->confirmation_flag == 1) {
            // Sah
            $application->update([
                'application_status_id' => CodeMaster::where('code', '111')->where('type', 'PPV05B')->first()->id,
                'sequence_no' => '111',
                'status' => 'Sila Isi Tarikh Mesyuarat 100%',
                'updated_at' => now(),
            ]);
        } elseif ($request->confirmation_flag == -1) {
            // Tidak Sah
            $application->update([
                'application_status_id' => CodeMaster::where('code', '100')->where('type', 'PPV05B')->first()->id,
                'sequence_no' => '100',
                'status' => 'Tidak Sah',
                'updated_at' => now(),
            ]);
        } elseif ($request->confirmation_flag == 0) {
            // Tidak Lengkap
            $application->update([
                'application_status_id' => CodeMaster::where('code', '111')->where('type', 'PPV05B')->first()->id,
                'sequence_no' => '111',
                'status' => 'Laporan 50% Tidak Lengkap',
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('ppv-mppi-tt.50-vessel-construction-report.index')->with('success', 'Semakan berjaya disimpan!');
    }
}






