<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Route as RouteFacade;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_100_04a;
// use Faker\Factory as Faker;
// use Symfony\Component\HttpFoundation\StreamedResponse;
// use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselLaporan;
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

use Illuminate\Support\Facades\File;

class LaporanPembinaanVesel10004AController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m4s3_kemajuan.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aTtCodeId)
            // ->where('sequence_no', '113')
            ->whereIn('sequence_no', ['113', '143'])
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m4s3_kemajuan.index', compact('applications'));
    }

    public function vesselreport_100($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $laporan = ppv04aVesselLaporan::where('application_id', $id)->first();

        // $log = ppv04aVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();

        // return view('app.application.PP_PPV_04_A.laporanpembinaanvesel_100', compact('application', 'laporan', 'log'));

        // $log = ppv04aVesselLog::where('application_id', $id)
        //     ->where('application_status_id', $application->application_status_id)
        //     ->where('is_active', 0)
        //     ->first();

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $negativeFeedbackLog = ppv04aVesselLog::where('application_id', $id)
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->whereIn('review_flag', ['0', 0])
                    ->orWhereIn('support_flag', ['0', 0]);
            })
            ->latest('created_at')
            ->first();

        return view('app.application.PP_PPV_04_A.laporanpembinaanvesel_100', compact('application', 'laporan', 'logs', 'negativeFeedbackLog'));
    }

    public function save(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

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
                $existingLaporan = ppv04aVesselLaporan::where('application_id', $application->id)->first();
                $filePaths[$dbField] = $existingLaporan ? $existingLaporan->$dbField : null;
            }
        }

        $existingDraft = ppv04aVesselLog::where([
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
            ppv04aVesselLog::create([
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

        $existingLaporan = ppv04aVesselLaporan::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_confirm' => 0,
        ])->latest('created_at')->first();

        $booleanFields = ['has_turbo', 'is_brand_new', 'engine_pev'];
        $booleanValues = $this->resolveBooleanFields($request, $booleanFields, $existingLaporan);

        if ($existingLaporan) {
            $updateData = [
                'date_meeting' => $request->date_meeting,
                'time_meeting' => $request->time_meeting,
                'location' => $request->location,
                'base' => $request->base,
                'officer_incharge' => $request->officer_incharge,
                'place_incharge' => $request->place_incharge,
                'officer_position' => $request->officer_position,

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
                'has_turbo' => $booleanValues['has_turbo'],
                'is_brand_new' => $booleanValues['is_brand_new'],
                'engine_pev' => $booleanValues['engine_pev'],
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
                'officer_position' => $request->officer_position,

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
                'has_turbo' => $booleanValues['has_turbo'],
                'is_brand_new' => $booleanValues['is_brand_new'],
                'engine_pev' => $booleanValues['engine_pev'],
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

            ppv04aVesselLaporan::create($createData);
        }

        return redirect()
            ->route('permohonan-vesel.kemajuan-100.vesselreport_100', ['uuid' => $application->id])
            ->with('success', 'Laporan 100% Pembinaan Vesel berjaya disimpan.')
            ->with('activeTab', $request->input('active_tab', 'pemeriksa'));

    }

    public function viewPdf($file)
    {
        $safeFile = basename($file);

        if (strtolower(pathinfo($safeFile, PATHINFO_EXTENSION)) !== 'pdf') {
            abort(403, 'Fail tidak sah.');
        }

        $locations = [
            storage_path('app/public/panduan/' . $safeFile),
            public_path('panduan/' . $safeFile),
            resource_path('docs/panduan/' . $safeFile),
        ];

        foreach ($locations as $path) {
            if (File::exists($path)) {
                return response()->file($path);
            }
        }

        abort(404, 'Fail panduan tidak dijumpai.');

    }

    public function submit(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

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
                $existingLaporan = ppv04aVesselLaporan::where('application_id', $application->id)->first();
                $filePaths[$dbField] = $existingLaporan ? $existingLaporan->$dbField : null;
            }
        }

        $existingDraft = ppv04aVesselLog::where([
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
            ppv04aVesselLog::create([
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
        $existingLaporan = ppv04aVesselLaporan::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
        ])->latest('created_at')->first();

        $booleanFields = ['has_turbo', 'is_brand_new', 'engine_pev'];
        $booleanValues = $this->resolveBooleanFields($request, $booleanFields, $existingLaporan);

        if ($existingLaporan) {
            $updateData = [
                'date_meeting' => $request->date_meeting,
                'time_meeting' => $request->time_meeting,
                'location' => $request->location,
                'base' => $request->base,
                'officer_incharge' => $request->officer_incharge,
                'place_incharge' => $request->place_incharge,
                'officer_position' => $request->officer_position,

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
                'has_turbo' => $booleanValues['has_turbo'],
                'is_brand_new' => $booleanValues['is_brand_new'],
                'engine_pev' => $booleanValues['engine_pev'],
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
                'officer_position' => $request->officer_position,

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
                'has_turbo' => $booleanValues['has_turbo'],
                'is_brand_new' => $booleanValues['is_brand_new'],
                'engine_pev' => $booleanValues['engine_pev'],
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

            ppv04aVesselLaporan::create($createData);
        }

        $application->update([
            'application_status_id' => CodeMaster::where('code', '114')->where('type', 'ppv04a-BDN')->first()->id,
            'sequence_no' => '114',
            'status' => 'Laporan 100% Pembinaan Vesel',
            'updated_at' => now(),
        ]);

        return redirect()->route('permohonan-vesel.kemajuan-100.index')->with('success', 'Laporan 100% Pembinaan Vesel berjaya dihantar.');
    }

    private function castBooleanInput($value): int
    {
        if (is_null($value)) {
            return 0;
        }

        if (is_bool($value)) {
            return $value ? 1 : 0;
        }

        $normalized = strtolower((string) $value);

        return in_array($normalized, ['1', 'true', 'on', 'yes'], true) ? 1 : 0;
    }

    private function resolveBooleanFields(Request $request, array $fields, ?ppv04aVesselLaporan $existing = null): array
    {
        $resolved = [];

        foreach ($fields as $field) {
            $default = $existing?->{$field} ?? 0;

            if ($request->has($field)) {
                $resolved[$field] = $this->castBooleanInput($request->input($field));
            } else {
                $resolved[$field] = $default ? 1 : 0;
            }
        }

        return $resolved;
    }
}


//     public function index()
//     {
//         // Prefer MPPI models + view when available; fallback to existing 04A list view
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\CodeMaster::class)) {
//             $mppiTypeId = \App\Models\CodeMaster::where('code', 'MPPI-BDN')->value('id');
//             if (is_null($mppiTypeId)) {
//                 Log::error("Code 'MPPI-BDN' not found in CodeMaster.");
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::whereRaw('0=1')->paginate(10);
//             } else {
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::with(['user','vessel','applicationStatus'])
//                     ->where('application_type_id', $mppiTypeId)
//                     ->where('sequence_no', '113')
//                     ->orderBy('created_at', 'desc')
//                     ->paginate(10);
//             }
//             return view('app.mppiVessel.BDN.pegawai.11_laporan100.index1', compact('reviews'));
//         }

//         $applications = permohonan_04a::latest()->get();
//         return view('app.application.PP_PPV_04_A.m4s3_kemajuan.index', compact('applications'));
//     }

//     /**
//      * MPPI flow: render create page; fall back to 04A render if models absent.
//      */
//     public function create($id)
//     {
//         $application = null; $laporan = null; $log = null;
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)) {
//             $application = \App\Models\MPPI_Vessel\MppiVesselApplication::with(['user','vessel','applicationStatus'])->find($id);
//             if (class_exists(\App\Models\MPPI_Vessel\MppiVesselLaporan::class)) {
//                 $laporan = \App\Models\MPPI_Vessel\MppiVesselLaporan::where('application_id', $id)->first();
//             }
//             if (class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class) && $application) {
//                 $log = \App\Models\MPPI_Vessel\MppiVesselLog::where('application_id', $id)
//                     ->where('application_status_id', $application->application_status_id)
//                     ->where('is_active', 0)->first();
//             }
//         }

//         if ($application && view()->exists('app.mppiVessel.BDN.pegawai.11_laporan100.create1')) {
//             return view('app.mppiVessel.BDN.pegawai.11_laporan100.create1', compact('application','laporan','log'));
//         }

//         // Fallback placeholders to keep page renderable
//         $application = $application ?: (object) [
//             'id' => $id,
//             'user' => (object) ['name' => '—'],
//             'vessel' => (object) ['no_pendaftaran' => '—'],
//         ];
//         $mesyuarat100 = (object) ['uuid' => ''];
//         return view('app.application.PP_PPV_04_A.laporanpembinaanvesel_100', compact('application','mesyuarat100'));
//     }
//     public function vesselreport_100($uuid)
//     {

//         //     return view('app.application.PP_PPV_04_A.laporanpembinaanvesel_100', []);
//         // }
//         $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $uuid)->firstOrFail();

//         if (!$mesyuarat100->akuan_permohon) {
//             return redirect()->route('tarikh-100.surat-jemputan.index')
//                 ->with('error', 'Sila lengkapkan Persetujuan terlebih dahulu.');
//         }

//         return view('app.application.PP_PPV_04_A.laporanpembinaanvesel_100', compact('application', 'mesyuarat100'));
//     }
//     public function submit1(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'tarikh_maju' => 'required|string',
//             'masa_maju' => 'required|date_format:H:i', 
//             'lokasi_maju' => 'required|string',
//             'pan_maju' => 'required|string',
//             'pegawai' => 'required|string',
//             'tem_ber' => 'required|string',

//         ]);
//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//         $mesyuarat100->tarikh_maju = $request->tarikh_maju;
//         $mesyuarat100->masa_maju = $request->masa_maju;
//         $mesyuarat100->lokasi_maju = $request->lokasi_maju;
//         $mesyuarat100->pan_maju = $request->pan_maju;
//         $mesyuarat100->pegawai = $request->pegawai;
//         $mesyuarat100->tem_ber = $request->tem_ber;
//         $mesyuarat100->save();

//         return back()->with('success', 'Butiran enjin disimpan.');
//     }
//     public function submit2(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'panjang' => 'required|string',
//             'lebar' => 'required|string',
//             'dalam' => 'required|string',
//             'tanan' => 'required|string',
//             'ukuran_a' => 'required|numeric',
//             'ukuran_b' => 'required|numeric',
//             'ukuran_c' => 'required|numeric',
//             'ukuran_d' => 'required|numeric',
//             'ukuran_e' => 'required|numeric',
//             'ukuran_f' => 'required|numeric',
//             'nom_ga' => 'required|integer',         // if nom_ga is also int
//             'tarikh_ga' => 'required|date',
//         ]);

//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//         $mesyuarat100->panjang = $request->panjang;
//         $mesyuarat100->lebar = $request->lebar;
//         $mesyuarat100->dalam = $request->dalam;
//         $mesyuarat100->tanan = $request->tanan;
//         $mesyuarat100->ukuran_a = $request->ukuran_a;
//         $mesyuarat100->ukuran_b = $request->ukuran_b;
//         $mesyuarat100->ukuran_c = $request->ukuran_c;
//         $mesyuarat100->ukuran_d = $request->ukuran_d;
//         $mesyuarat100->ukuran_e = $request->ukuran_e;
//         $mesyuarat100->ukuran_f = $request->ukuran_f;
//         $mesyuarat100->nom_ga = $request->nom_ga;
//         $mesyuarat100->tarikh_ga = $request->tarikh_ga;
//         $mesyuarat100->save();

//         return back()->with('success', 'Butiran Gambar Vesel disimpan.');
//     }
//     public function submit3(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'jenama' => 'required|string|in:jenama_Cummins,jenama_Nissan,jenama_Hino,jenama_Mitsubishi,jenama_Weichai,jenama_Yanmar',
//             'model' => 'required|string',
//             'kua_kuda' => 'required|integer|min:0', // for UNSIGNED int(10)
//             'no_enj' => 'required|string',
//             'turbo' => 'required|string|in:Ada,Tiada',
//             'kea_enj' => 'required|string|in:Baru,Terpakai',
//             'pen_enj_ves' => 'required|string',
//             'no_PEV' => 'required|string',
//             'tan_min_unit' => 'required|string',
//             'tan_min_liter' => 'required|string',
//             'gen_kk' => 'required|string',
//             'gen_kw' => 'required|string',
//         ]);

//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//         $mesyuarat100->jenama = $request->jenama;
//         $mesyuarat100->model = $request->model;
//         $mesyuarat100->kua_kuda = $request->kua_kuda;
//         $mesyuarat100->no_enj = $request->no_enj;
//         $mesyuarat100->turbo = $request->turbo;
//         $mesyuarat100->kea_enj = $request->kea_enj;
//         $mesyuarat100->pen_enj_ves = $request->pen_enj_ves;
//         $mesyuarat100->no_PEV = $request->no_PEV;
//         $mesyuarat100->tan_min_unit = $request->tan_min_unit;
//         $mesyuarat100->tan_min_liter = $request->tan_min_liter;
//         $mesyuarat100->gen_kk = $request->gen_kk;
//         $mesyuarat100->gen_kw = $request->gen_kw;
//         $mesyuarat100->save();

//         return back()->with('success', 'Butiran Gambar Enjin disimpan.');
//     }
//     // public function submit4(Request $request)
//     // {
//     //     $request->validate([
//     //         'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//     //         'gam_sis_kir_maju' => 'required|file|mimes:pdf,jpg,png',
//     //         'gam_kes_maju' => 'required|file|mimes:pdf,jpg,png',
//     //         'gam_sis_kan_maju' => 'required|file|mimes:pdf,jpg,png',
//     //         'gam_had_maju' => 'required|file|mimes:pdf,jpg,png',
//     //         'gam_bel_maju' => 'required|file|mimes:pdf,jpg,png',

//     //     ]);

//     //     $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//     //     $mesyuarat100->gam_sis_kir_maju = $request->gam_sis_kir_maju;
//     //     $mesyuarat100->gam_kes_maju = $request->gam_kes_maju;
//     //     $mesyuarat100->gam_sis_kan_maju = $request->gam_sis_kan_maju;
//     //     $mesyuarat100->gam_had_maju = $request->gam_had_maju;
//     //     $mesyuarat100->save();

//     //     return back()->with('success', 'Butiran Gambar Enjin disimpan.');

//     // }

//     public function submit4(Request $request)
// {
//     $request->validate([
//         'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//         'gam_sis_kir_maju' => 'required|file|mimes:pdf,jpg,png',
//         'gam_kes_maju' => 'required|file|mimes:pdf,jpg,png',
//         'gam_sis_kan_maju' => 'required|file|mimes:pdf,jpg,png',
//         'gam_had_maju' => 'required|file|mimes:pdf,jpg,png',
//         'gam_bel_maju' => 'required|file|mimes:pdf,jpg,png',
//     ]);

//     $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();

//     $mesyuarat100->gam_sis_kir_maju = $request->file('gam_sis_kir_maju')->store('mesyuarat_100_04a', 'public');
//     $mesyuarat100->gam_kes_maju = $request->file('gam_kes_maju')->store('mesyuarat_100_04a', 'public');
//     $mesyuarat100->gam_sis_kan_maju = $request->file('gam_sis_kan_maju')->store('mesyuarat_100_04a', 'public');
//     $mesyuarat100->gam_had_maju = $request->file('gam_had_maju')->store('mesyuarat_100_04a', 'public');
//     $mesyuarat100->gam_bel_maju = $request->file('gam_bel_maju')->store('mesyuarat_100_04a', 'public');

//     $mesyuarat100->save();

//     return back()->with('success', 'Butiran Gambar Vesel berjaya disimpan.');
// }


//     // public function submit5(Request $request)
//     // {
//     //     $request->validate([
//     //         'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//     //         'gam_enj_maju' => 'required|file|mimes:pdf,jpg,png',
//     //         'gam_no_enj_maju' => 'required|file|mimes:pdf,jpg,png',
//     //         'gam_pen_enj_ves_maju' => 'required|file|mimes:pdf,jpg,png',
//     //         'gam_turbo_maju' => 'required|file|mimes:pdf,jpg,png',
//     //         'gam_generator_maju' => 'required|file|mimes:pdf,jpg,png',

//     //     ]);

//     //     $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//     //     $mesyuarat100->gam_enj_maju = $request->gam_enj_maju;
//     //     $mesyuarat100->gam_no_enj_maju = $request->gam_no_enj_maju;
//     //     $mesyuarat100->gam_pen_enj_ves_maju = $request->gam_pen_enj_ves_maju;
//     //     $mesyuarat100->gam_turbo_maju = $request->gam_turbo_maju;
//     //     $mesyuarat100->gam_generator_maju = $request->gam_generator_maju;
//     //     $mesyuarat100->save();

//     //     return redirect()->route('tarikh-100.kemajuan.index')
//     //         ->with('success', 'Butiran Perakuan dan penghantaran berjaya.');

//     // }

//     public function submit5(Request $request)
// {
//     $request->validate([
//         'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//         'gambar_enjin' => 'required|file|mimes:pdf,jpg,png',
//         'gambar_no_enjin' => 'required|file|mimes:pdf,jpg,png',
//         'gambar_pev' => 'required|file|mimes:pdf,jpg,png',
//         'gambar_turbo' => 'required|file|mimes:pdf,jpg,png',
//         'gambar_generator' => 'required|file|mimes:pdf,jpg,png',
//     ]);

//     $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();

//     $mesyuarat100->gam_enj_maju = $request->file('gambar_enjin')->store('mesyuarat_100_04a', 'public');
//     $mesyuarat100->gam_no_enj_maju = $request->file('gambar_no_enjin')->store('mesyuarat_100_04a', 'public');
//     $mesyuarat100->gam_pen_enj_ves_maju = $request->file('gambar_pev')->store('mesyuarat_100_04a', 'public');
//     $mesyuarat100->gam_turbo_maju = $request->file('gambar_turbo')->store('mesyuarat_100_04a', 'public');
//     $mesyuarat100->gam_generator_maju = $request->file('gambar_generator')->store('mesyuarat_100_04a', 'public');

//     $mesyuarat100->save();


//         return back()->with('success', 'Butiran Gambar Enjin disimpan.');
// }

// public function submit6(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'ulasan_pkej' => 'required|string|max:255',
//             'akuan_pkej' => 'required|boolean',
//         ]);

//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//         $mesyuarat100->ulasan_pkej = $request-> ulasan_pkej ;
//         $mesyuarat100->akuan_pkej = $request-> akuan_pkej ;
//         $mesyuarat100->save();

//         // return back()->with('success', 'Butiran Gambar Enjin disimpan.');
//             return redirect()->route('tarikh-100.kemajuan.index')
//         ->with('success', 'Gambar Enjin dan Komponen berjaya dimuat naik.');
//     }

//     public function previewFile(Request $request)
// {
//     $uuid = $request->query('uuid');
//     $field = $request->query('field');

//     if (!$uuid || !$field) {
//         abort(400, 'Parameter tidak lengkap.');
//     }

//     $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
//     $filePath = ltrim($application->{$field}, '/'); // Remove leading slash

//     if (!$filePath || !Storage::disk('public')->exists($filePath)) {
//         abort(404, 'Fail tidak dijumpai dalam storan.');
//     }

//     $mimeType = Storage::disk('public')->mimeType($filePath);
//     $fileName = basename($filePath);

//     $response = new StreamedResponse(function () use ($filePath) {
//         $stream = Storage::disk('public')->readStream($filePath);
//         while ($chunk = fread($stream, 1024 * 1024)) {
//             echo $chunk;
//             flush();
//         }
//         fclose($stream);
//     }, 200, [
//         'Content-Type' => $mimeType,
//         'Content-Disposition' => 'inline; filename="' . $fileName . '"',
//     ]);

//     if (ob_get_level()) {
//         ob_end_clean();
//     }

//     return $response;
// }


//     // View file in browser
//     public function viewDocument(Request $request)
//     {
//         // TEMP: simulate view
//         return "Simulated: viewing document with ID = " . $request->query('id');
//     }

//     // Download file
//     public function downloadDocument(Request $request)
//     {
//         // TEMP: simulate download
//         return "Simulated: downloading document with ID = " . $request->query('id');
//     }

//     // Save as draft
//     public function saveDraft(Request $request)
//     {
//         // TEMP: simulate save
//         return response()->json(['success' => true, 'message' => 'Draft saved (placeholder)']);
//     }

//     /**
//      * MPPI flow: save draft of laporan (works only when MPPI tables exist).
//      */
//     public function save(Request $request, $id)
//     {
//         if (!(class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\MPPI_Vessel\MppiVesselLaporan::class)
//             && class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class))) {
//             return back()->with('success', 'Draf disimpan (stub). Model MPPI belum dimigrasikan.');
//         }

//         $application = \App\Models\MPPI_Vessel\MppiVesselApplication::findOrFail($id);

//         // Collect file uploads
//         $fileFields = [
//             'vessel_picture_right_path','vessel_picture_left_path','vessel_picture_front_path','vessel_picture_back_path','vessel_picture_overall_path',
//             'engine_pic_path','engine_no_pic_path','engine_pev_no_pic_path','engine_turbo_pic_path','engine_generator_pic_path',
//         ];
//         $filePaths = [];
//         foreach ($fileFields as $field) {
//             if ($request->hasFile($field)) {
//                 $filePaths[$field] = $request->file($field)->store('permohonan_documents', 'public');
//             }
//         }

//         // Upsert laporan in draft mode
//         $existing = \App\Models\MPPI_Vessel\MppiVesselLaporan::where([
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_confirm' => 0,
//         ])->latest('created_at')->first();

//         $payload = [
//             // Basic fields (nullable in draft)
//             'date_meeting' => $request->input('date_meeting'),
//             'time_meeting' => $request->input('time_meeting'),
//             'location' => $request->input('location'),
//             'base' => $request->input('base'),
//             'officer_incharge' => $request->input('officer_incharge'),
//             'place_incharge' => $request->input('place_incharge'),
//             'officer_position' => $request->input('officer_position'),
//             'udv_length' => $request->input('udv_length'),
//             'udv_width' => $request->input('udv_width'),
//             'udv_depth' => $request->input('udv_depth'),
//             'udv_tonnage' => $request->input('udv_tonnage'),
//             'ugv_a' => $request->input('ugv_a'),
//             'ugv_b' => $request->input('ugv_b'),
//             'ugv_c' => $request->input('ugv_c'),
//             'ugv_d' => $request->input('ugv_d'),
//             'ugv_e' => $request->input('ugv_e'),
//             'ugv_f' => $request->input('ugv_f'),
//             'engine_brand' => $request->input('engine_brand'),
//             'engine_model' => $request->input('engine_model'),
//             'horsepower' => $request->input('horsepower'),
//             'engine_no' => $request->input('engine_no'),
//             'has_turbo' => $request->input('has_turbo'),
//             'is_brand_new' => $request->input('is_brand_new'),
//             'engine_pev' => $request->input('engine_pev'),
//             'engine_pev_no' => $request->input('engine_pev_no'),
//             'fueltank_unit' => $request->input('fueltank_unit'),
//             'fueltank_capacity' => $request->input('fueltank_capacity'),
//             'generator_hp' => $request->input('generator_hp'),
//             'generator_power' => $request->input('generator_power'),
//             'is_confirm' => 0,
//             'created_by' => Auth::id(),
//             'updated_at' => now(),
//         ] + $filePaths;

//         if ($existing) { $existing->update($payload); }
//         else {
//             \App\Models\MPPI_Vessel\MppiVesselLaporan::create($payload + [
//                 'application_id' => $application->id,
//                 'user_id' => $application->user_id,
//                 'created_at' => now(),
//             ]);
//         }

//         // Log draft
//         $draft = \App\Models\MPPI_Vessel\MppiVesselLog::where([
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_active' => 0,
//         ])->latest('created_at')->first();
//         $logPayload = [
//             'application_status_id' => $application->application_status_id,
//             'sequence_no' => '113',
//             'confirmation_flag' => $request->input('confirmation_flag'),
//             'remarks' => $request->input('remarks'),
//             'created_at' => now(),
//         ];
//         if ($draft) { $draft->update($logPayload); }
//         else { \App\Models\MPPI_Vessel\MppiVesselLog::create($logPayload + [
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_active' => 0,
//         ]); }

//         if (RouteFacade::has('mppi-vessel-application-bdn.100-vessel-construction-report.index')) {
//             return redirect()->route('mppi-vessel-application-bdn.100-vessel-construction-report.index')->with('success', 'Draf Laporan 100% disimpan.');
//         }
//         return back()->with('success', 'Draf Laporan 100% disimpan.');
//     }

//     /**
//      * MPPI flow: final submit (confirm laporan + optionally update status).
//      */
//     public function submit(Request $request, $id)
//     {
//         if (!(class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\MPPI_Vessel\MppiVesselLaporan::class)
//             && class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class))) {
//             return back()->with('success', 'Laporan 100% (stub) dihantar. Model MPPI belum dimigrasikan.');
//         }

//         $application = \App\Models\MPPI_Vessel\MppiVesselApplication::findOrFail($id);

//         // Close draft log as active
//         $draft = \App\Models\MPPI_Vessel\MppiVesselLog::where([
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_active' => 0,
//         ])->latest('created_at')->first();
//         if ($draft) {
//             $draft->update([
//                 'is_active' => 1,
//                 'created_at' => now(),
//             ]);
//         }

//         // Confirm laporan
//         $laporan = \App\Models\MPPI_Vessel\MppiVesselLaporan::where([
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//         ])->latest('created_at')->first();
//         if ($laporan) {
//             $laporan->update(['is_confirm' => 1, 'updated_at' => now()]);
//         }

//         // Optionally advance status when CodeMaster exists
//         if (class_exists(\App\Models\CodeMaster::class)) {
//             $st = \App\Models\CodeMaster::where('code','114')->where('type','MPPI-BDN')->first();
//             if ($st) { $application->update(['application_status_id' => $st->id, 'sequence_no' => '114', 'status' => 'Laporan 100% Pembinaan Vesel', 'updated_at' => now()]); }
//         }

//         if (RouteFacade::has('mppi-vessel-application-bdn.100-vessel-construction-report.index')) {
//             return redirect()->route('mppi-vessel-application-bdn.100-vessel-construction-report.index')->with('success', 'Laporan 100% Pembinaan Vesel berjaya dihantar.');
//         }
//         return back()->with('success', 'Laporan 100% Pembinaan Vesel berjaya dihantar.');
//     }
// }
