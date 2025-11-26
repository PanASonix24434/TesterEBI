<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting;
use App\Models\PP_PPV_04_A\ppv04aVesselMeetingAttendance;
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

use App\Models\PP_PPV_04_A\ppv04aVesselPemantauan;
use Illuminate\Support\Facades\Storage;

class LaporanPembinaanVesel5004AController extends Controller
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
            return view('app.application.PP_PPV_04_A.m3s4_kemajuan.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '110')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m3s4_kemajuan.index', compact('applications'));
    }

    public function vesselreport_50($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $pemantauan = ppv04aVesselPemantauan::where('application_id', $id)->first();

        return view('app.application.PP_PPV_04_A.laporanpembinaanvesel_50', compact('application', 'logs','pemantauan'));
    }

    public function save($id, Request $request)
    {
        $application = ppv04aVesselApplication::findOrFail($id);
        $pemantauan = ppv04aVesselPemantauan::where('application_id', $id)->first();

        $request->validate($this->pemantauanRules());

        $this->persistPemantauan($application, $request, false, $pemantauan);

        return redirect()
            ->route('permohonan-vesel.kemajuan-50.vesselreport_50', $application->id)
            ->with([
                'success' => 'Laporan berjaya disimpan sebagai draf.',
                'active_tab' => $request->input('active_tab', 'pemeriksa'),
            ]);
    }

    public function submit($id, Request $request)
    {
        $application = ppv04aVesselApplication::findOrFail($id);
        $pemantauan = ppv04aVesselPemantauan::where('application_id', $id)->first();

        $request->validate($this->pemantauanRules(true));

        $missingFiles = $this->missingRequiredFiles($request, $pemantauan);
        if (!empty($missingFiles)) {
            return back()
                ->withErrors(['missing_files' => 'Sila muat naik fail berikut sebelum menghantar: ' . implode(', ', $missingFiles)])
                ->withInput();
        }

        $pemantauan = $this->persistPemantauan($application, $request, true, $pemantauan);

        $this->markApplicationAsConfirmed($application);

        return redirect()
            ->route('permohonan-vesel.kemajuan-50.index')
            ->with('success', 'Laporan berjaya dihantar.');
    }

    protected function pemantauanRules(bool $isFinal = false): array
    {
        $required = $isFinal ? 'required' : 'nullable';

        $rules = [
            'inspection_date' => [$required, 'date'],
            'inspection_time' => [$required, 'date_format:H:i'],
            'inspection_place' => [$required, 'string', 'max:255'],
            'base_id' => [$required, 'string', 'max:255'],
            'inspector_name' => [$required, 'string', 'max:255'],
            'inspector_workplace' => [$required, 'string', 'max:255'],
            'inspector_position' => [$required, 'string', 'max:255'],
            'engine_brand' => [$required, 'string', 'max:255'],
            'engine_model' => [$required, 'string', 'max:255'],
            'horsepower' => [$required, 'string', 'max:255'],
            'engine_no' => [$required, 'string', 'max:255'],
            'has_turbo' => [$isFinal ? 'required' : 'nullable', 'in:0,1'],
            'engine_pev' => [$isFinal ? 'required' : 'nullable', 'in:0,1'],
            'engine_pev_no' => ['nullable', 'string', 'max:255'],
            'is_brand_new' => [$isFinal ? 'required' : 'nullable', 'in:0,1'],
            'fueltank_unit' => ['nullable', 'integer', 'min:0'],
            'fueltank_capacity' => ['nullable', 'numeric', 'min:0'],
            'generator_hp' => ['nullable', 'numeric', 'min:0'],
            'generator_power' => ['nullable', 'numeric', 'min:0'],
            'udv_length' => ['nullable', 'numeric', 'min:0'],
            'udv_width' => ['nullable', 'numeric', 'min:0'],
            'udv_depth' => ['nullable', 'numeric', 'min:0'],
            'udv_tonnage' => ['nullable', 'numeric', 'min:0'],
            'ugv_a' => ['nullable', 'numeric', 'min:0'],
            'ugv_b' => ['nullable', 'numeric', 'min:0'],
            'ugv_c' => ['nullable', 'numeric', 'min:0'],
            'ugv_d' => ['nullable', 'numeric', 'min:0'],
            'ugv_e' => ['nullable', 'numeric', 'min:0'],
            'ugv_f' => ['nullable', 'numeric', 'min:0'],
            'engine_pev_no_pic_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'engine_turbo_pic_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'engine_generator_pic_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'engine_pic_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'engine_no_pic_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vessel_picture_1_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vessel_picture_2_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vessel_picture_3_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vessel_picture_front_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'vessel_picture_back_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'remarks' => ['nullable', 'string'],
            'confirmation_flag' => [$isFinal ? 'accepted' : 'nullable'],
        ];

        if ($isFinal) {
            $rules['engine_pev_no'][] = 'required_if:engine_pev,1';
        }

        return $rules;
    }

    protected function persistPemantauan(ppv04aVesselApplication $application, Request $request, bool $isFinal, ?ppv04aVesselPemantauan $pemantauan = null): ppv04aVesselPemantauan
    {
        if (!$pemantauan) {
            $pemantauan = new ppv04aVesselPemantauan([
                'application_id' => $application->id,
                'user_id' => Auth::id(),
                'created_by' => Auth::id(),
            ]);
        }

        $pemantauan->application_id = $application->id;
        $pemantauan->user_id = $pemantauan->user_id ?? Auth::id();
        $pemantauan->inspection_date = $request->filled('inspection_date') ? $request->input('inspection_date') : null;
        $pemantauan->inspection_time = $request->filled('inspection_time') ? $request->input('inspection_time') : null;
        $pemantauan->inspection_place = $request->filled('inspection_place') ? $request->input('inspection_place') : null;
        $pemantauan->base_id = $request->filled('base_id') ? $request->input('base_id') : null;
        $pemantauan->inspector_name = $request->filled('inspector_name') ? $request->input('inspector_name') : null;
        $pemantauan->inspector_workplace = $request->filled('inspector_workplace') ? $request->input('inspector_workplace') : null;
        $pemantauan->inspector_position = $request->filled('inspector_position') ? $request->input('inspector_position') : null;
        $pemantauan->engine_brand = $request->input('engine_brand');
        $pemantauan->engine_model = $request->input('engine_model');
        $pemantauan->horsepower = $request->input('horsepower');
        $pemantauan->engine_no = $request->input('engine_no');
        $pemantauan->has_turbo = $request->input('has_turbo') === '1';
        $pemantauan->engine_pev = $request->input('engine_pev') === '1';
        $pemantauan->engine_pev_no = $pemantauan->engine_pev ? $request->input('engine_pev_no') : null;
        $pemantauan->is_brand_new = $request->input('is_brand_new') === '1';
        $pemantauan->fueltank_unit = $request->filled('fueltank_unit') ? (int) $request->input('fueltank_unit') : null;
        $pemantauan->fueltank_capacity = $request->filled('fueltank_capacity') ? (float) $request->input('fueltank_capacity') : null;
        $pemantauan->generator_hp = $request->filled('generator_hp') ? (float) $request->input('generator_hp') : null;
        $pemantauan->generator_power = $request->filled('generator_power') ? (float) $request->input('generator_power') : null;
        $pemantauan->udv_length = $request->filled('udv_length') ? (float) $request->input('udv_length') : null;
        $pemantauan->udv_width = $request->filled('udv_width') ? (float) $request->input('udv_width') : null;
        $pemantauan->udv_depth = $request->filled('udv_depth') ? (float) $request->input('udv_depth') : null;
        $pemantauan->udv_tonnage = $request->filled('udv_tonnage') ? (float) $request->input('udv_tonnage') : null;
        $pemantauan->ugv_a = $request->filled('ugv_a') ? (float) $request->input('ugv_a') : null;
        $pemantauan->ugv_b = $request->filled('ugv_b') ? (float) $request->input('ugv_b') : null;
        $pemantauan->ugv_c = $request->filled('ugv_c') ? (float) $request->input('ugv_c') : null;
        $pemantauan->ugv_d = $request->filled('ugv_d') ? (float) $request->input('ugv_d') : null;
        $pemantauan->ugv_e = $request->filled('ugv_e') ? (float) $request->input('ugv_e') : null;
        $pemantauan->ugv_f = $request->filled('ugv_f') ? (float) $request->input('ugv_f') : null;
        $pemantauan->remarks = $request->input('remarks');
        $pemantauan->is_confirm = $isFinal;
        $pemantauan->updated_by = Auth::id();

        foreach ($this->pemantauanFileFields() as $field) {
            if ($request->hasFile($field)) {
                $this->deleteExistingFile($pemantauan->{$field});
                $pemantauan->{$field} = $request->file($field)->store('ppv04a/pemantauan', 'public');
            }
        }

        if (!$pemantauan->engine_pev && empty($request->file('engine_pev_no_pic_path'))) {
            if ($pemantauan->engine_pev_no_pic_path) {
                $this->deleteExistingFile($pemantauan->engine_pev_no_pic_path);
                $pemantauan->engine_pev_no_pic_path = null;
            }
        }

        if (!$pemantauan->has_turbo && empty($request->file('engine_turbo_pic_path'))) {
            if ($pemantauan->engine_turbo_pic_path) {
                $this->deleteExistingFile($pemantauan->engine_turbo_pic_path);
                $pemantauan->engine_turbo_pic_path = null;
            }
        }

        if (!$pemantauan->created_by) {
            $pemantauan->created_by = Auth::id();
        }

        $pemantauan->save();

        return $pemantauan;
    }

    protected function missingRequiredFiles(Request $request, ?ppv04aVesselPemantauan $pemantauan): array
    {
        $missing = [];

        $fields = [
            'vessel_picture_1_path' => 'Gambar Keseluruhan Vesel',
            'vessel_picture_2_path' => 'Gambar Sisi Kiri Vesel',
            'vessel_picture_3_path' => 'Gambar Sisi Kanan Vesel',
        ];
        $requiresPeV = $request->input('engine_pev', $pemantauan?->engine_pev ? '1' : '0') === '1';
        if ($requiresPeV) {
            $fields['engine_pev_no_pic_path'] = 'Gambar Penanda Enjin Vesel (PEV)';
        }

        $requiresTurbo = $request->input('has_turbo', $pemantauan?->has_turbo ? '1' : '0') === '1';
        if ($requiresTurbo) {
            $fields['engine_turbo_pic_path'] = 'Gambar Turbo';
        }

        foreach ($fields as $field => $label) {
            $hasNew = $request->hasFile($field);
            $hasExisting = $pemantauan && !empty($pemantauan->{$field});
            if (!$hasNew && !$hasExisting) {
                $missing[] = $label;
            }
        }

        return $missing;
    }

    protected function pemantauanFileFields(): array
    {
        return [
            'vessel_picture_1_path',
            'vessel_picture_2_path',
            'vessel_picture_3_path',
            'vessel_picture_front_path',
            'vessel_picture_back_path',
            'engine_pic_path',
            'engine_no_pic_path',
            'engine_pev_no_pic_path',
            'engine_turbo_pic_path',
            'engine_generator_pic_path',
        ];
    }

    protected function deleteExistingFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    protected function markApplicationAsConfirmed(ppv04aVesselApplication $application): void
    {
        $statusId = CodeMaster::where('type', 'ppv04a-BDN')->where('code', '111')->value('id');

        $update = [
            'sequence_no' => '111',
            'status' => 'Laporan 50% Disahkan',
            'updated_at' => now(),
        ];

        if ($statusId) {
            $update['application_status_id'] = $statusId;
        }

        $application->update($update);

    }

    /**
     * Get attendance records for a specific meeting
     */
    public function getAttendance($meetingId)
    {
        $meeting = ppv04aVesselMinuteMeeting::with(['attendance.user'])->findOrFail($meetingId);

        return response()->json([
            'meeting' => $meeting,
            'attendance' => $meeting->attendance->map(function ($attendance) {
                return [
                    'user_name' => $attendance->user->name,
                    'position' => $attendance->position,
                    'is_present' => $attendance->is_present,
                ];
            })
        ]);
    }
}

