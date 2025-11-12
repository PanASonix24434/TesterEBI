<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bInspectionReportOne;
use Illuminate\Support\Arr;
use Throwable;

class LaporanPemeriksaanController extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    private const TAB_DATA_FIELDS = [
        'vesel' => [
            'udv_length',
            'udv_width',
            'udv_depth',
            'udv_tonnage',
            'ugv_a',
            'ugv_b',
            'ugv_c',
            'ugv_d',
            'ugv_e',
            'ugv_f',
        ],
        'enjin' => [
            'engine_brand',
            'engine_model',
            'horsepower',
            'engine_no',
            'has_turbo',
            'is_brand_new',
            'engine_pev',
            'engine_pev_no',
            'fueltank_unit',
            'fueltank_capacity',
            'generator_hp',
            'generator_power',
        ],
    ];

    private const TAB_FILE_FIELDS = [
        'vesel' => [
            'vessel_picture_right_path',
            'vessel_picture_left_path',
            'vessel_picture_front_path',
            'vessel_picture_back_path',
            'vessel_picture_overall_path',
        ],
        'enjin' => [
            'engine_pic_path',
            'engine_no_pic_path',
            'engine_pev_no_pic_path',
            'engine_turbo_pic_path',
            'engine_generator_pic_path',
        ],
    ];

    private const REQUIRED_FILE_MAP = [
        'vesel' => [
            'vessel_picture_left_path' => 'Sila muat naik gambar sisi kiri vesel.',
        ],
        'enjin' => [
            'engine_pic_path' => 'Sila muat naik gambar enjin.',
            'engine_no_pic_path' => 'Sila muat naik gambar nombor enjin.',
        ],
    ];

    private const FIELD_TAB_OVERRIDES = [
        'submit_action' => 'enjin',
        'active_tab' => 'enjin',
    ];

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        CodeMaster::seed('ppv04b-TT', '205', 'KDP Panggil Pegawai', 'KDP keluarkan surat panggilan pemeriksaan', 205);
        $status205Id = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '205')
            ->value('id');

        $applications = collect();
        if ($applicationTypeId && $status205Id) {
            $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id',  $applicationTypeId)
                ->where('application_status_cm_id', $status205Id)
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanPemeriksaan.index', compact(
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
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationId = $request->input('application');
        $application   = $applicationId ? Ppv04b::find($applicationId) : null;

        $report = $application ? Ppv04bInspectionReportOne::where('ppv04b_id', $application->id)->first() : null;

        return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanPemeriksaan.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'report'
        ));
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
        if (! array_key_exists($tab, self::TAB_DATA_FIELDS)) {
            abort(404);
        }

        $user        = Auth::user();
        $actionType  = $request->input('submit_action', 'save');
        $actionType  = in_array($actionType, ['save', 'submit'], true) ? $actionType : 'save';
        $actionType  = $tab === 'enjin' ? $actionType : 'save';
        $shouldSubmit = $tab === 'enjin' && $actionType === 'submit';

        $ppv04bId       = $request->input('ppv04b_id');
        $existingReport = $ppv04bId ? Ppv04bInspectionReportOne::where('ppv04b_id', $ppv04bId)->first() : null;

        $fileKeys = array_keys($request->allFiles());
        $safePayload = Arr::except($request->all(), $fileKeys);

        $validator = Validator::make($request->all(), $this->buildRulesForTab($tab));
        $this->appendFilePresenceChecks($validator, $tab, $request, $existingReport);

        $validated = $validator->validate();

        $fileFields = $this->fileFieldsForTab($tab);
        $dataFields = $this->dataFieldsForTab($tab);
        $reportData = Arr::only($validated, $dataFields);

        if ($tab === 'enjin') {
            foreach (['has_turbo', 'is_brand_new', 'engine_pev'] as $booleanField) {
                if (array_key_exists($booleanField, $reportData)) {
                    $reportData[$booleanField] = $validated[$booleanField] === null ? null : (bool) $validated[$booleanField];
                }
            }
        }

        DB::beginTransaction();

        try {
            $report = Ppv04bInspectionReportOne::firstOrNew([
                'ppv04b_id' => $validated['ppv04b_id'],
            ]);

            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $reportData[$field] = $request->file($field)->store('ppv04b/inspection-report-one', 'public');
                } elseif ($report->exists && $report->{$field}) {
                    $reportData[$field] = $report->{$field};
                }
            }

            if (! $report->exists) {
                $report->created_by = $user->id;
            }

            $report->fill($reportData);
            $report->updated_by = $user->id;
            $report->save();

            if ($shouldSubmit) {
                $this->ensureAllTabsComplete($report);
                $this->progressApplicationStatus($validated['ppv04b_id'], $user->id);
            }

            DB::commit();

            if ($shouldSubmit) {
                return redirect()
                    ->route('PP-PPV-04-B.LaporanPemeriksaan.index')
                    ->with('success', 'Laporan pemeriksaan berjaya dihantar.');
            }

            return redirect()
                ->route('PP-PPV-04-B.LaporanPemeriksaan.create', ['application' => $validated['ppv04b_id']])
                ->with('success', 'Data telah disimpan.')
                ->with('active_tab', $tab);
        } catch (ValidationException $exception) {
            DB::rollBack();

            $targetTab = $this->determineTabFromErrors($exception->errors(), $tab);
            session()->flash('active_tab', $targetTab);

            Log::warning('Laporan pemeriksaan validation failed', [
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

            Log::error('Laporan pemeriksaan submission error', [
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
                ->with('error', 'Tidak dapat menghantar laporan pemeriksaan. Sila cuba lagi.');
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
                'udv_length' => 'nullable|numeric|min:0',
                'udv_width' => 'nullable|numeric|min:0',
                'udv_depth' => 'nullable|numeric|min:0',
                'udv_tonnage' => 'nullable|numeric|min:0',
                'ugv_a' => 'nullable|numeric|min:0',
                'ugv_b' => 'nullable|numeric|min:0',
                'ugv_c' => 'nullable|numeric|min:0',
                'ugv_d' => 'nullable|numeric|min:0',
                'ugv_e' => 'nullable|numeric|min:0',
                'ugv_f' => 'nullable|numeric|min:0',
                'vessel_picture_right_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'vessel_picture_left_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'vessel_picture_front_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'vessel_picture_back_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'vessel_picture_overall_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            ];
        }

        return $baseRules + [
            'engine_brand' => 'nullable|string|max:255',
            'engine_model' => 'nullable|string|max:255',
            'horsepower' => 'nullable|numeric|min:0',
            'engine_no' => 'nullable|string|max:255',
            'has_turbo' => 'nullable|boolean',
            'is_brand_new' => 'nullable|boolean',
            'engine_pev' => 'nullable|boolean',
            'engine_pev_no' => 'nullable|string|max:255',
            'fueltank_unit' => 'nullable|integer|min:0',
            'fueltank_capacity' => 'nullable|numeric|min:0',
            'generator_hp' => 'nullable|numeric|min:0',
            'generator_power' => 'nullable|numeric|min:0',
            'engine_pic_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_no_pic_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_pev_no_pic_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_turbo_pic_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_generator_pic_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ];
    }

    protected function appendFilePresenceChecks($validator, string $tab, Request $request, ?Ppv04bInspectionReportOne $existingReport = null): void
    {
        $requiredFiles = self::REQUIRED_FILE_MAP[$tab] ?? [];

        $validator->after(function ($validator) use ($requiredFiles, $request, $existingReport) {
            foreach ($requiredFiles as $field => $message) {
                $hasExisting = $existingReport && $existingReport->{$field};
                if (! $request->hasFile($field) && ! $hasExisting) {
                    $validator->errors()->add($field, $message);
                }
            }
        });
    }

    protected function dataFieldsForTab(string $tab): array
    {
        return self::TAB_DATA_FIELDS[$tab];
    }

    protected function determineTabFromErrors(array $errors, string $fallback): string
    {
        foreach (array_keys($errors) as $field) {
            foreach (self::TAB_DATA_FIELDS as $tabName => $fields) {
                if (in_array($field, $fields, true)) {
                    return $tabName;
                }
            }

            foreach (self::TAB_FILE_FIELDS as $tabName => $fields) {
                if (in_array($field, $fields, true)) {
                    return $tabName;
                }
            }

            if (isset(self::FIELD_TAB_OVERRIDES[$field])) {
                return self::FIELD_TAB_OVERRIDES[$field];
            }
        }

        return $fallback;
    }

    protected function fileFieldsForTab(string $tab): array
    {
        return self::TAB_FILE_FIELDS[$tab];
    }

    protected function ensureAllTabsComplete(Ppv04bInspectionReportOne $report): void
    {
        $missing = [];

        foreach (self::REQUIRED_FILE_MAP['vesel'] as $field => $message) {
            if (! $report->{$field}) {
                $missing[$field] = $message;
            }
        }

        foreach (self::REQUIRED_FILE_MAP['enjin'] as $field => $message) {
            if (! $report->{$field}) {
                $missing[$field] = $message;
            }
        }

        if ($missing) {
            throw ValidationException::withMessages($missing);
        }
    }

    protected function progressApplicationStatus($ppv04bId, $userId): void
    {
        CodeMaster::seed('ppv04b-TT', '206', 'PKEJ Laporan Pemeriksaan', 'PKEJ sediakan laporan pemeriksaan', 206);

        $status206Id = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '206')
            ->value('id');

        if (! $status206Id) {
            return;
        }

        $application = Ppv04b::find($ppv04bId);
        if (! $application) {
            return;
        }

        $application->application_status_cm_id = $status206Id;
        $application->updated_by = $userId;
        $application->save();
    }
}
