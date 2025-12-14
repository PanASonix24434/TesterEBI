<?php

namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Mail\ppv04b\JanaSuratKickoffMeetingppv04b;
use App\Models\CodeMaster;
use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\User;
use App\Models\PP_PPV_04_B\Ppv04bMailInspectionOne;
use App\Models\Entity;
use App\Models\Vessel;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;

use App\Models\PP_PPV_04_B\Ppv04bApplyDateHobOne;

class JanaSuratHobController extends Controller
{
    protected string $applicationType = 'PP-PPV-04-B';

    protected array $negativeFeedback = [];

    protected array $positiveFeedback = [];

    protected array $appealFeedback = [];

    public function index()
    {
        $user = Auth::user();
        $roleName = $user?->roles()->pluck('name')->first();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // CodeMaster::seed('ppv04b-TT', '210', 'KCBIO Sah Tarikh HOB', 'KCBIO sahkan tarikh HOB', 210);

        // $status210Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '210')
        //     ->value('id');

        // $applications = collect();
        // if ($applicationTypeId && $status210Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id', $applicationTypeId)
        //         ->where('application_status_cm_id', $status210Id)
        //         ->whereHas('user', function ($query) use ($user) {
        //             if (! $user) {
        //                 return;
        //             }

        //             $query->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // $positiveFeedback = $this->positiveFeedback;
        // $negativeFeedback = $this->negativeFeedback;

        // $statusInfo = $this->resolveStatusInfo('210', 'KCBIO Sah Tarikh HOB', 'KCBIO sahkan tarikh HOB');




        // Ensure status 210 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '210', 'KCBIO Sah Tarikh HOB', 'KCBIO sahkan tarikh HOB', 210);
        $status210Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '210')
            ->pluck('id');

        $applications = collect();
        if ($applicationTypeId && $status210Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status210Ids);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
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

        $statusInfo = $this->resolveStatusInfo('210', 'KCBIO Sah Tarikh HOB', 'KCBIO sahkan tarikh HOB');


        return view('app.application.PP_PPV_04_B.B.Pegawai.JanaSuratHOB.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
            'statusInfo'
        ));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $roleName = $user?->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $ppv04bId = (string) ($request->query('ppv04b_id') ?: $request->query('application', ''));

        $application = $ppv04bId
            ? Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])->find($ppv04bId)
            : null;

        if ($ppv04bId && !$application) {
            abort(404);
        }

        $applyDate = $application
            ? Ppv04bApplyDateHobOne::where('ppv04b_id', $application->getKey())->first()
            : null;

        $meetingDetails = $this->extractHobOneMeetingDetails($applyDate);

        $pindaHob = $applyDate;

        $applicationUserId = $application?->user_id;

        // Always pass a concrete object for `$users` so header.blade.php doesn't crash
        $users = User::select('id', 'name')
            ->whereKey($applicationUserId)
            ->first();

        if (!$users) {
            $users = auth()->user();
        }

        if (!$users) {
            $users = new \stdClass();
            $users->id = 0;
            $users->name = 'Guest';
        }

        // Ensure Auth::user() is never null for the layout
        if (!Auth::check()) {
            // Try to use the application owner as the "current" user for this page
            $owner = $applicationUserId
                ? User::select('id', 'name')->find($applicationUserId)
                : null;

            if ($owner) {
                // Log in for this request (no "remember me")
                Auth::login($owner, false);
            } else {
                // Last-resort: set a temporary in-memory user so Auth::user()->name exists
                $guest = new User();
                $guest->id = 0;
                $guest->name = 'Guest';
                Auth::setUser($guest);
            }
        }

        // ===== Entities level 2 -> $allUsers =====
        $entitiesLevel2 = Entity::select('id')
            ->where('entity_level', 2)
            ->get();

        $userCollections = [];
        foreach ($entitiesLevel2 as $entity) {
            $users2 = User::select('id', 'name')
                ->where('entity_id', $entity->id)
                ->get();

            if ($users2->isNotEmpty()) {
                $userCollections[] = $users2;
            }
        }
        $allUsers = collect($userCollections)->collapse()->values();

        // ===== KDP (entities level 4) -> $kdp =====
        $entitiesLevel4 = Entity::select('id')
            ->where('entity_level', 4)
            ->get();

        $kdpUserCollections = [];
        foreach ($entitiesLevel4 as $entity) {
            $users4 = User::select('id', 'name')
                ->where('entity_id', $entity->id)
                ->get();

            if ($users4->isNotEmpty()) {
                $kdpUserCollections[] = $users4;
            }
        }
        $kdp = collect($kdpUserCollections)->collapse()->values();

        // ===== Resolve vessel & its level-4 entity =====
        $entityVessel = $application
            ? Vessel::findOrFail($application->vessel_id)
            : null;

        $entityLevel = $entityVessel
            ? Entity::select('id', 'parent_id', 'entity_level')->find($entityVessel->entity_id)
            : null;

        if (!$entityLevel || (int) $entityLevel->entity_level !== 4) {
            $current = $entityLevel;
            $hops = 0;
            while ($current && (int) $current->entity_level !== 4 && $hops < 8) {
                $current = $current->parent_id
                    ? Entity::select('id', 'parent_id', 'entity_level')->find($current->parent_id)
                    : null;
                $hops++;
            }
            $entityLevel = $current;
        }

        $level4UsersForVessel = $entityLevel
            ? User::select('id', 'name')->where('entity_id', $entityLevel->id)->get()
            : collect();

        // ===== KDP/FA, PK(KEJ), KC/P(KEJ) =====
        $kdpfa = $level4UsersForVessel->isNotEmpty() ? $level4UsersForVessel : $kdp;
        $pkkej = $kdpfa;
        $kcpkej = $kdpfa;

        // ===== PEMOHON =====
        $vesel = $application ? Vessel::findOrFail($application->vessel_id) : null;
        $pemohon = $vesel
            ? User::select('id', 'name')
                ->where('id', $vesel->user_id)
                ->get()
            : collect();

        $meetingDisplayDate = null;
        if (!empty($meetingDetails['date'])) {
            try {
                $meetingDisplayDate = \Carbon\Carbon::parse($meetingDetails['date'])->translatedFormat('d M Y');
            } catch (\Throwable $exception) {
                $meetingDisplayDate = $meetingDetails['date'];
            }
        }

        $meetingDisplayTime = null;
        if (!empty($meetingDetails['time'])) {
            try {
                $meetingDisplayTime = \Carbon\Carbon::parse($meetingDetails['time'])->format('h:i A');
            } catch (\Throwable $exception) {
                $meetingDisplayTime = $meetingDetails['time'];
            }
        }

        $meetingDisplayLocation = $meetingDetails['location'] ?? null;

        $statusOptions = $this->resolveStatusOptions([
            '236' => ['KCSPT Jana Surat HOB 1', 'KCSPT jana surat HOB 1'],
        ]);

        $statusInfo = $this->resolveStatusInfo('236', 'KCSPT Jana Surat HOB 1', 'KCSPT jana surat HOB 1');

        $janaSuratConfig = [
            'stageLabel' => 'HOB 1',
            'meetingDetails' => $meetingDetails,
            'displayDate' => $meetingDisplayDate,
            'displayTime' => $meetingDisplayTime,
            'displayLocation' => $meetingDisplayLocation,
            'statusOptions' => $statusOptions,
            'defaultNextStatusCode' => '236',
            'statusInfo' => $statusInfo,
            'submitLabel' => 'Hantar Surat Jemputan',
        ];

        return view('app.application.PP_PPV_04_B.B.Pegawai.JanaSuratHOB.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'ppv04bId',
            'application',
            'applyDate',
            'meetingDetails',
            'statusOptions',
            'statusInfo',
            'janaSuratConfig',
            'pindaHob',
            'users',
            'allUsers',
            'kdp',
            'kdpfa',
            'pkkej',
            'kcpkej',
            'pemohon'
        ));
    }

    public function store(Request $request)
    {
        $request->merge([
            'next_status_code' => $request->input('next_status_code', '236'),
        ]);


        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'recipient_email' => ['nullable', 'email'],
            'next_status_code' => ['required', Rule::in(['236'])],
            'kc_bio_id' => ['nullable', 'uuid', 'exists:users,id'],
            'final_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = Auth::user();
        $userId = (string) $user?->getAuthIdentifier();

        CodeMaster::seed('ppv04b-TT', '236', 'KCSPT Jana Surat HOB 1', 'KCSPT jana surat HOB 1', 236);

        $application = Ppv04b::with(['user', 'vessel'])->findOrFail($validated['ppv04b_id']);

        $applyDate = Ppv04bApplyDateHobOne::where('ppv04b_id', $application->getKey())->first();
        $meetingDetail = $this->extractHobOneMeetingDetails($applyDate);

        if (!$meetingDetail['date'] || !$meetingDetail['time'] || !$meetingDetail['location']) {
            return back()
                ->withInput()
                ->with('error', 'Maklumat tarikh, masa atau lokasi HOB 1 tidak lengkap. Sila lengkapkan dahulu sebelum menjana surat.');
        }

        $recipients = collect([
            $validated['recipient_email'] ?? null,
            optional($user)->email,
        ])->filter()->unique()->values();

        if ($recipients->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Tiada alamat emel penerima yang sah. Sila isikan emel secara manual.');
        }

        $primaryRecipient = $recipients->shift();
        $bccRecipients = $recipients->all();

        $data = [
            'meeting_title' => 'JEMPUTAN PEMERIKSAAN HOB 1',
            'meeting_date' => $meetingDetail['date'],
            'meeting_time' => $meetingDetail['time'],
            'meeting_place' => $meetingDetail['location'],
            'vessel' => optional($application->vessel)->registration_no
                ?? optional($application->vessel)->no
                ?? optional($application->vessel)->registrationNo
                ?? '-',
            'staff' => optional($user)->name ?? 'Jabatan Perikanan Malaysia',
            'ref_no' => $application->reference_no
                ?? $application->no_rujukan
                ?? optional($application->fetchPin)->pin
                ?? '-',
            'date' => now()->format('d/m/Y'),
        ];

        try {
            Mail::to($primaryRecipient)
                ->bcc($bccRecipients)
                ->send(new JanaSuratKickoffMeetingppv04b($data));
        } catch (\Throwable $exception) {
            Log::error('PPV04B HOB1 letter email failed', [
                'ppv04b_id' => $application->getKey(),
                'user_id' => $userId,
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Surat tidak dapat dihantar melalui emel. Sila cuba lagi.');
        }

        $nextStatus = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', $validated['next_status_code'])
            ->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        DB::transaction(function () use ($application, $applyDate, $meetingDetail, $userId, $nextStatus, $applicationType, $validated): void {
            $mailRecord = Ppv04bMailInspectionOne::lockForUpdate()
                ->where('ppv04b_id', $application->getKey())
                ->first();

            if (!$mailRecord) {
                $mailRecord = new Ppv04bMailInspectionOne([
                    'ppv04b_id' => $application->getKey(),
                ]);
                $mailRecord->created_by = $userId;
            }

            $mailRecord->fill([
                'inspection_confirm_flag' => 'sah',
                'inspection_date_new' => $meetingDetail['date'],
                'inspection_time_new' => $meetingDetail['time'],
                'inspection_location_new' => $meetingDetail['location'],
                'updated_by' => $userId,
            ]);
            $mailRecord->save();

            if ($applyDate) {
                $applyDate->inspection_confirm_flag = 'sah';
                $applyDate->kc_bio_id = $validated['kc_bio_id'] ?? $applyDate->kc_bio_id;
                $applyDate->final_remarks = $validated['final_remarks'] ?? $applyDate->final_remarks;
                $applyDate->updated_by = $userId;
                $applyDate->save();
            }

            $app = Ppv04b::lockForUpdate()->findOrFail($application->getKey());
            $app->application_type_cm_id = $applicationType->id;
            $app->application_status_cm_id = $nextStatus->id;
            $app->status = Ppv04b::STATUS_PENDING;
            $app->updated_by = $userId;
            $app->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.JanaSuratHOB.index')
            ->with('success', 'Surat jemputan pemeriksaan HOB 1 berjaya dihantar.');
    }

    protected function extractHobOneMeetingDetails(?Ppv04bApplyDateHobOne $applyDate): array
    {
        $rawDate = $applyDate?->inspection_date_new ?? $applyDate?->inspection_date;
        if ($rawDate instanceof \Carbon\CarbonInterface) {
            $rawDate = $rawDate->toDateString();
        }

        $rawTime = $applyDate?->inspection_time_new;
        if ($rawTime instanceof \Carbon\CarbonInterface) {
            $rawTime = $rawTime->toTimeString();
        }

        $location = $applyDate?->inspection_location_new;

        return [
            'date' => $rawDate ?: null,
            'time' => $rawTime ?: null,
            'location' => $location ?: null,
        ];
    }

    protected function resolveStatusOptions(array $definitions): Collection
    {
        foreach ($definitions as $code => $definition) {
            [$name, $nameMs] = Arr::wrap($definition) + [1 => $definition[0]];
            CodeMaster::seed('ppv04b-TT', (string) $code, $name, $nameMs, (int) $code);
        }

        return CodeMaster::where('type', 'ppv04b-TT')
            ->whereIn('code', array_keys($definitions))
            ->get()
            ->map(function (CodeMaster $cm) {
                return [
                    'code' => $cm->code,
                    'label' => $cm->name_ms ?? $cm->name ?? $cm->code,
                ];
            });
    }

    protected function resolveStatusInfo(string $code, string $name, string $nameMs): array
    {
        CodeMaster::seed('ppv04b-TT', $code, $name, $nameMs, (int) $code);

        $record = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', $code)
            ->first();

        return [
            'code' => $record?->code ?? $code,
            'label' => $record?->name_ms ?? $record?->name ?? $nameMs,
        ];
    }
}
