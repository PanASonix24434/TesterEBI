<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bInspectionReportTwo;

class LaporanGA2Controller extends Controller
{
    private const TAB_DATA_FIELDS = [
        'vesel' => [
            'ppv04b_id',
            'udv_length_two',
            'udv_width_two',
            'udv_depth_two',
            'udv_tonnage_two',
            'ugv_a_two',
            'ugv_b_two',
            'ugv_c_two',
            'ugv_d_two',
            'ugv_e_two',
            'ugv_f_two',
            'vessel_picture_right_path_two',
            'vessel_picture_left_path_two',
            'vessel_picture_front_path_two',
            'vessel_picture_back_path_two',
            'vessel_picture_overall_path_two',
        ],
        'enjin' => [
            'ppv04b_id',
            'engine_brand_two',
            'engine_model_two',
            'horsepower_two',
            'engine_no_two',
            'has_turbo_two',
            'is_brand_new_two',
            'engine_pev_two',
            'engine_pev_no_two',
            'fueltank_unit_two',
            'fueltank_capacity_two',
            'generator_hp_two',
            'generator_power_two',
            'engine_pic_path_two',
            'engine_no_pic_path_two',
            'engine_pev_no_pic_path_two',
            'engine_turbo_pic_path_two',
            'engine_generator_pic_path_two',
        ],
    ];

    private const TAB_FILE_FIELDS = [
        'vesel' => [
            'vessel_picture_right_path_two',
            'vessel_picture_left_path_two',
            'vessel_picture_front_path_two',
            'vessel_picture_back_path_two',
            'vessel_picture_overall_path_two',
        ],
        'enjin' => [
            'engine_pic_path_two',
            'engine_no_pic_path_two',
            'engine_pev_no_pic_path_two',
            'engine_turbo_pic_path_two',
            'engine_generator_pic_path_two',
        ],
    ];

    private const REQUIRED_FILE_MAP = [
        'vesel' => [
            'vessel_picture_overall_path_two' => 'Gambar keseluruhan perlu dimuat naik.',
            'vessel_picture_left_path_two' => 'Gambar sisi kiri perlu dimuat naik.',
        ],
        'enjin' => [
            'engine_pic_path_two' => 'Gambar enjin perlu dimuat naik.',
            'engine_no_pic_path_two' => 'Gambar nombor enjin perlu dimuat naik.',
        ],
    ];

    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        // Resolve application type (PP-PPV-04-B)
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // // Ensure status 237 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '237', 'KCSPT Jana Surat HOB 2', 'KCSPT jana surat HOB 2', 237);
        // $status237Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '237')
        //     ->value('id');

        // // Query Ppv04b using CM id columns (type/status) + entity scoping
        // $applications = collect();
        // if ($applicationTypeId && $status237Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status237Id)
        //         ->whereHas('user', function ($q) use ($user) {
        //             $q->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();



        // Ensure status 237 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '237', 'KCSPT Jana Surat HOB 2', 'KCSPT jana surat HOB 2', 237);
        $status237Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '237')
            ->pluck('id');

        // Query Ppv04b using CM id columns (type/status) + entity scoping
        $applications = collect();
        if ($applicationTypeId && $status237Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status237Ids);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            $applications = $query->orderBy('created_at', 'desc')->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanGA2.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }


    public function create(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationId = $request->input('application');
        $application = $applicationId ? Ppv04b::find($applicationId) : null;
        $reportTwo = $application ? Ppv04bInspectionReportTwo::where('ppv04b_id', $application->id)->first() : null;

        return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanGA2.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'reportTwo'

        ));
    }

    public function store(Request $request)
    {
        return $this->handleTabStore($request, 'vesel');
    }

    public function store1(Request $request)
    {
        return $this->handleTabStore($request, 'vesel');
    }

    public function store2(Request $request)
    {
        return $this->handleTabStore($request, 'enjin');
    }

    protected function handleTabStore(Request $request, string $tab)
    {
        if (!array_key_exists($tab, self::TAB_DATA_FIELDS)) {
            abort(404);
        }

        $user = Auth::user();
        $actionType = $request->input('submit_action', 'save');
        $actionType = in_array($actionType, ['save', 'submit'], true) ? $actionType : 'save';
        $shouldSubmit = $tab === 'enjin' && $actionType === 'submit';

        $ppv04bId = $request->input('ppv04b_id');
        $existingReport = $ppv04bId ? Ppv04bInspectionReportTwo::where('ppv04b_id', $ppv04bId)->first() : null;

        $fileKeys = array_keys($request->allFiles());
        $safePayload = Arr::except($request->all(), $fileKeys);

        $validator = Validator::make($request->all(), $this->buildRulesForTab($tab));
        $this->appendFilePresenceChecks($validator, $tab, $request, $existingReport);

        $validated = $validator->validate();

        $fileFields = $this->fileFieldsForTab($tab);
        $dataFields = $this->dataFieldsForTab($tab);
        $reportData = Arr::only($validated, $dataFields);

        if ($tab === 'enjin') {
            foreach (['has_turbo_two', 'is_brand_new_two', 'engine_pev_two'] as $booleanField) {
                if (array_key_exists($booleanField, $reportData)) {
                    $reportData[$booleanField] = $validated[$booleanField] === null ? null : (bool) $validated[$booleanField];
                }
            }
        }

        DB::beginTransaction();

        try {
            $report = Ppv04bInspectionReportTwo::firstOrNew([
                'ppv04b_id' => $validated['ppv04b_id'],
            ]);

            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $reportData[$field] = $request->file($field)->store('ppv04b/inspection-report-two', 'public');
                } elseif ($report->exists && $report->{$field}) {
                    $reportData[$field] = $report->{$field};
                }
            }

            if (!$report->exists) {
                $report->created_by = optional($user)->id;
            }

            $report->fill($reportData);
            $report->updated_by = optional($user)->id;
            $report->save();

            if ($shouldSubmit) {
                $this->ensureAllTabsComplete($report);
                $this->progressApplicationStatus($validated['ppv04b_id'], optional($user)->id);
            }

            DB::commit();

            if ($shouldSubmit) {
                return redirect()
                    ->route('PP-PPV-04-B.LaporanGA-2.index')
                    ->with('success', 'Maklumat berjaya disimpan.');
            }

            return redirect()
                ->route('PP-PPV-04-B.LaporanGA-2.create', ['application' => $validated['ppv04b_id']])
                ->with('success', 'Data telah disimpan.')
                ->with('active_tab', $tab);
        } catch (ValidationException $exception) {
            DB::rollBack();

            $targetTab = $this->determineTabFromErrors($exception->errors(), $tab);
            session()->flash('active_tab', $targetTab);

            Log::warning('Laporan GA2 validation failed', [
                'tab' => $tab,
                'target_tab' => $targetTab,
                'action' => $actionType,
                'ppv04b_id' => $ppv04bId,
                'user_id' => optional($user)->id,
                'errors' => $exception->errors(),
                'payload' => $safePayload,
            ]);

            throw $exception;
        } catch (Throwable $exception) {
            DB::rollBack();

            Log::error('Laporan GA2 submission error', [
                'tab' => $tab,
                'action' => $actionType,
                'ppv04b_id' => $ppv04bId,
                'user_id' => optional($user)->id,
                'message' => $exception->getMessage(),
                'payload' => $safePayload,
            ]);

            report($exception);

            return back()
                ->withInput()
                ->with('active_tab', $tab)
                ->with('error', 'Tidak dapat menyimpan maklumat. Sila cuba lagi.');
        }
    }

    protected function buildRulesForTab(string $tab): array
    {
        $baseRules = [
            'ppv04b_id' => 'required|exists:ppv04bs,id',
            'submit_action' => 'nullable|string|in:save,submit',
        ];

        if ($tab === 'vesel') {
            return $baseRules + [
                'udv_length_two' => 'nullable|numeric|min:0',
                'udv_width_two' => 'nullable|numeric|min:0',
                'udv_depth_two' => 'nullable|numeric|min:0',
                'udv_tonnage_two' => 'nullable|numeric|min:0',
                'ugv_a_two' => 'nullable|numeric|min:0',
                'ugv_b_two' => 'nullable|numeric|min:0',
                'ugv_c_two' => 'nullable|numeric|min:0',
                'ugv_d_two' => 'nullable|numeric|min:0',
                'ugv_e_two' => 'nullable|numeric|min:0',
                'ugv_f_two' => 'nullable|numeric|min:0',
                'vessel_picture_right_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'vessel_picture_left_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'vessel_picture_front_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'vessel_picture_back_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'vessel_picture_overall_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            ];
        }

        return $baseRules + [
            'engine_brand_two' => 'nullable|string|max:255',
            'engine_model_two' => 'nullable|string|max:255',
            'horsepower_two' => 'nullable|numeric|min:0',
            'engine_no_two' => 'nullable|string|max:255',
            'has_turbo_two' => 'nullable|boolean',
            'is_brand_new_two' => 'nullable|boolean',
            'engine_pev_two' => 'nullable|boolean',
            'engine_pev_no_two' => 'nullable|string|max:255',
            'fueltank_unit_two' => 'nullable|integer|min:0',
            'fueltank_capacity_two' => 'nullable|numeric|min:0',
            'generator_hp_two' => 'nullable|numeric|min:0',
            'generator_power_two' => 'nullable|numeric|min:0',
            'engine_pic_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_no_pic_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_pev_no_pic_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_turbo_pic_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_generator_pic_path_two' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ];
    }

    protected function appendFilePresenceChecks($validator, string $tab, Request $request, ?Ppv04bInspectionReportTwo $existingReport = null): void
    {
        $requiredFiles = self::REQUIRED_FILE_MAP[$tab] ?? [];

        $validator->after(function ($validator) use ($requiredFiles, $request, $existingReport) {
            foreach ($requiredFiles as $field => $message) {
                $hasExisting = $existingReport && $existingReport->{$field};
                if (!$request->hasFile($field) && !$hasExisting) {
                    $validator->errors()->add($field, $message);
                }
            }
        });
    }

    protected function dataFieldsForTab(string $tab): array
    {
        return self::TAB_DATA_FIELDS[$tab] ?? [];
    }

    protected function fileFieldsForTab(string $tab): array
    {
        return self::TAB_FILE_FIELDS[$tab] ?? [];
    }

    protected function determineTabFromErrors(array $errors, string $fallback): string
    {
        $fieldTabMap = [];

        foreach (self::TAB_DATA_FIELDS as $tabName => $fields) {
            foreach ($fields as $field) {
                $fieldTabMap[$field] = $tabName;
            }
        }

        foreach (self::TAB_FILE_FIELDS as $tabName => $fields) {
            foreach ($fields as $field) {
                $fieldTabMap[$field] = $tabName;
            }
        }

        foreach (array_keys($errors) as $field) {
            if (isset($fieldTabMap[$field])) {
                return $fieldTabMap[$field];
            }
        }

        return $fallback;
    }

    protected function ensureAllTabsComplete(Ppv04bInspectionReportTwo $report): void
    {
        $missing = [];

        foreach (self::REQUIRED_FILE_MAP['vesel'] as $field => $message) {
            if (!$report->{$field}) {
                $missing[$field] = $message;
            }
        }

        foreach (self::REQUIRED_FILE_MAP['enjin'] as $field => $message) {
            if (!$report->{$field}) {
                $missing[$field] = $message;
            }
        }

        if ($missing) {
            throw ValidationException::withMessages($missing);
        }
    }

    protected function progressApplicationStatus($ppv04bId, $userId): void
    {
        CodeMaster::seed('ppv04b-TT', '214', 'PKEJ Laporan Vessel', 'PKEJ sediakan laporan vesel (GA)', 214);

        $status214Id = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '214')
            ->value('id');

        if (!$status214Id) {
            return;
        }

        $application = Ppv04b::find($ppv04bId);
        if (!$application) {
            return;
        }

        $application->application_status_cm_id = $status214Id;
        $application->updated_by = $userId;
        $application->save();
    }

}
