<?php

namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Mail\ppv04b\JanaSuratKickoffMeetingppv04b;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bApplyDateTwo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;



use App\Models\User;
use App\Models\Entity;
use App\Models\Vessel;

class JanaSuratHob2Controller extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // CodeMaster::seed('ppv04b-TT', '213', 'PKEJ Sah Tarikh HOB', 'PKEJ sahkan/susun tarikh HOB', 213);

        // $status213Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '213')
        //     ->value('id');

        // $applications = collect();
        // if ($applicationTypeId && $status213Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id', $applicationTypeId)
        //         ->where('application_status_cm_id', $status213Id)
        //         ->whereHas('user', function ($query) use ($user) {
        //             $query->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();






        // Ensure status 213 exists and capture *all* matching IDs (seed may create duplicates)
CodeMaster::seed('ppv04b-TT', '213', 'PKEJ Sah Tarikh HOB', 'PKEJ sahkan/susun tarikh HOB', 213);
$status213Ids = CodeMaster::where('type', 'ppv04b-TT')
    ->where('code', '213')
    ->pluck('id');

// Pull PPV04B applications using CM id columns (type/status)
$applications = collect();
if ($applicationTypeId && $status213Ids->isNotEmpty()) {
    $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        ->where('application_type_cm_id', $applicationTypeId)
        ->whereIn('application_status_cm_id', $status213Ids);

    // Scope by user's entity when available (avoid cross-entity leakage)
    if (Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
        $query->whereHas('user', function ($q) use ($user) {
            $q->where('entity_id', $user->entity_id);
        });
    }

    $applications = $query->orderBy('created_at', 'desc')->get();
}

$segment1       = request()->segment(1);
$segment2       = request()->segment(2);
$currentUrlPath = '/' . $segment1 . '/' . $segment2;

$moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        $statusInfo = $this->resolveStatusInfo('233', 'Pemohon Tukar Tarikh Hob 2', 'Surat Jemputan HOB');

        return view('app.application.PP_PPV_04_B.B.Pegawai.JanaSuratHOB2.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
            'statusInfo'
        ));
    }

    public function create()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $selectedPpv04bId = request()->query('application')
            ?? request()->query('ppv04b')
            ?? request()->query('ppv04b_id');

        $ppv04bId   = $selectedPpv04bId;
        $application = $selectedPpv04bId
            ? Ppv04b::with(['vessel'])->find($selectedPpv04bId)
            : null;
        $applyDate   = null;
        $pindaHobTwo = null;

        // Always pass a concrete object for `$users` so header.blade.php doesn't crash
        $users = $application
            ? User::select('id', 'name')->whereKey($application->user_id)->first()
            : null;

        if (! $users) {
            $users = auth()->user();
        }

        if (! $users) {
            $users       = new \stdClass();
            $users->id   = 0;
            $users->name = 'Guest';
        }

        // Ensure Auth::user() is never null for the layout
        if (! Auth::check()) {
            // Try to use the application owner as the "current" user for this page
            $owner = $application
                ? User::select('id', 'name')->find($application->user_id)
                : null;

            if ($owner) {
                // Log in for this request (no "remember me")
                Auth::login($owner, false);
            } else {
                // Last-resort: set a temporary in-memory user so Auth::user()->name exists
                $guest      = new User();
                $guest->id  = 0;
                $guest->name = 'Guest';
                Auth::setUser($guest);
            }
        }

        // ===== Entities level 2 -> $allUsers =====
        $allUsers = collect();
        $kdp      = collect();
        $kdpfa    = collect();
        $pkkej    = collect();
        $kcpkej   = collect();
        $pemohon  = collect();

        if ($application) {
            $entities = Entity::select('id')
                ->where('entity_level', 2)
                ->get();

            $userCollections = [];
            foreach ($entities as $entity) {
                $users2 = User::select('id', 'name')
                    ->where('entity_id', $entity->id)
                    ->get();

                if ($users2->isNotEmpty()) {
                    $userCollections[] = $users2;
                }
            }
            $allUsers = collect($userCollections)->collapse()->values();

            // ===== KDP (entities level 4) -> $kdp =====
            $entities = Entity::select('id')
                ->where('entity_level', 4)
                ->get();

            $kdpUserCollections = [];
            foreach ($entities as $entity) {
                $users4 = User::select('id', 'name')
                    ->where('entity_id', $entity->id)
                    ->get();

                if ($users4->isNotEmpty()) {
                    $kdpUserCollections[] = $users4;
                }
            }
            $kdp = collect($kdpUserCollections)->collapse()->values();

            // ===== Resolve vessel & its level-4 entity =====
            $vessel = $application->vessel_id ? Vessel::find($application->vessel_id) : null;
            $entityLevel = null;

            if ($vessel && $vessel->entity_id) {
                $entityLevel = Entity::select('id', 'parent_id', 'entity_level')
                    ->find($vessel->entity_id);

                if (! $entityLevel || (int) $entityLevel->entity_level !== 4) {
                    $current = $entityLevel;
                    $hops    = 0;

                    while ($current && (int) $current->entity_level !== 4 && $hops < 8) {
                        $current = $current->parent_id
                            ? Entity::select('id', 'parent_id', 'entity_level')->find($current->parent_id)
                            : null;
                        $hops++;
                    }

                    $entityLevel = $current;
                }
            }

            $level4UsersForVessel = $entityLevel
                ? User::select('id', 'name')->where('entity_id', $entityLevel->id)->get()
                : collect();

            // ===== KDP/FA, PK(KEJ), KC/P(KEJ) =====
            $kdpfa  = $level4UsersForVessel->isNotEmpty() ? $level4UsersForVessel : $kdp;
            $pkkej  = $kdpfa;
            $kcpkej = $kdpfa;

            // ===== PEMOHON =====
            if ($vessel) {
                $pemohon = User::select('id', 'name')
                    ->where('id', $vessel->user_id)
                    ->get();
            }
        }

        if ($selectedPpv04bId) {
            $pindaHobTwo = Ppv04bApplyDateTwo::where('ppv04b_id', $selectedPpv04bId)
                ->latest('updated_at')
                ->first();
            $applyDate = $pindaHobTwo;
        }

        return view('app.application.PP_PPV_04_B.B.Pegawai.JanaSuratHOB2.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'ppv04bId',
            'pindaHobTwo',
            'applyDate',
            'selectedPpv04bId',
            'application',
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
        $validated = $request->validate([
            'ppv04b_id'   => ['required', 'uuid', 'exists:ppv04bs,id'],
            'pk_spt_id'   => ['nullable', 'uuid', 'exists:users,id'],
            'fa_d_id'     => ['nullable', 'uuid', 'exists:users,id'],
            'kdp_id'      => ['nullable', 'uuid', 'exists:users,id'],
            'pkej_id'     => ['nullable', 'uuid', 'exists:users,id'],
            'ppn_jpls_id' => ['nullable', 'uuid', 'exists:users,id'],
        ]);

        $userId = (string) Auth::id();

        CodeMaster::seed('ppv04b-TT', '237', 'PKEJ Sah Tarikh HOB', 'PKEJ sahkan/susun tarikh HOB', 237);

        $status237 = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '237')
            ->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        $application = null;
        $pindaHobTwoRecord = null;

        try {
            DB::transaction(function () use ($validated, $userId, $status237, $applicationType, &$application, &$pindaHobTwoRecord) {
                $record = Ppv04bApplyDateTwo::where('ppv04b_id', $validated['ppv04b_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $record) {
                    $record             = new Ppv04bApplyDateTwo();
                    $record->ppv04b_id  = $validated['ppv04b_id'];
                    $record->created_by = $userId;
                }

                $record->fill([
                    'pk_spt_id'                     => $validated['pk_spt_id'] ?? null,
                    'fa_d_id'                       => $validated['fa_d_id'] ?? null,
                    'kdp_id'                        => $validated['kdp_id'] ?? null,
                    'pkej_id'                       => $validated['pkej_id'] ?? null,
                    'ppn_jpls_id'                   => $validated['ppn_jpls_id'] ?? null,
                    'updated_by'                    => $userId,
                ]);

                $record->save();

                $app = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);
                $app->application_type_cm_id   = $applicationType->id;
                $app->application_status_cm_id = $status237->id;
                $app->status                   = Ppv04b::STATUS_PENDING;
                $app->updated_by               = $userId;
                $app->save();

                $application       = $app;
                $pindaHobTwoRecord = $record;
            });
        } catch (\Throwable $e) {
            Log::error('PPV04B Pinda Tarikh HOB 2 submission failed', [
                'user_id'         => $userId,
                'ppv04b_id'       => $validated['ppv04b_id'] ?? null,
                'request_method'  => $request->method(),
                'request_url'     => $request->fullUrl(),
                'request_ip'      => $request->ip(),
                'session_id'      => optional($request->session())->getId(),
                'request_payload' => $request->except(['_token']),
                'user_agent'      => $request->userAgent(),
                'exception'       => $e,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Maklumat pindaan tarikh HOB gagal disimpan. Sila cuba lagi.');
        }

        if ($application && $pindaHobTwoRecord) {
            $application       = $application->fresh(['user', 'vessel']);
            $pindaHobTwoRecord = $pindaHobTwoRecord->fresh();

            if ($application && $pindaHobTwoRecord) {
                $this->sendInspectionNotification($application, $pindaHobTwoRecord);
            }
        }

        return redirect()
            ->route('PP-PPV-04-B.JanaSuratHOB-2.index', [
                'ppv04b_id'   => $validated['ppv04b_id'],
                'application' => $validated['ppv04b_id'],
            ])
            ->with('success', 'Maklumat pindaan tarikh HOB berjaya disimpan.');
    }


    public function sendInspectionNotification(Ppv04b $application, Ppv04bApplyDateTwo $pindaHobTwo): void
    {
        $authUser      = Auth::user();
        $fallbackEmail = optional($authUser)->email;

        $recipientIds = collect([
            $pindaHobTwo->pk_spt_id,
            $pindaHobTwo->fa_d_id,
            $pindaHobTwo->kdp_id,
            $pindaHobTwo->pkej_id,
            $pindaHobTwo->ppn_jpls_id,
        ])->filter();

        $recipientEmails = collect();

        if ($recipientIds->isNotEmpty()) {
            $recipientEmails = User::query()
                ->whereIn('id', $recipientIds)
                ->pluck('email')
                ->filter()
                ->unique()
                ->values();
        }

        if ($recipientEmails->isEmpty() && $fallbackEmail) {
            $recipientEmails = collect([$fallbackEmail]);
        }

        if ($recipientEmails->isEmpty()) {
            Log::warning('PPV04B HOB 2 inspection email skipped: missing recipient email', [
                'ppv04b_id'     => $application->getKey(),
                'auth_user_id'  => optional($authUser)->getKey(),
                'recipient_ids' => $recipientIds->all(),
            ]);

            return;
        }

        $meetingDate = $pindaHobTwo->inspection_date_new_two
            ?? $pindaHobTwo->inspection_date_new_one;

        $meetingTime = $pindaHobTwo->inspection_time_new_two
            ?? $pindaHobTwo->inspection_time_new_one;

        $meetingPlace = $pindaHobTwo->inspection_location_new_two
            ?? $pindaHobTwo->inspection_location_one;

        if (! $meetingDate || ! $meetingTime || ! $meetingPlace) {
            Log::warning('PPV04B HOB 2 inspection email skipped: incomplete meeting details', [
                'ppv04b_id'     => $application->getKey(),
                'meeting_date'  => $meetingDate,
                'meeting_time'  => $meetingTime,
                'meeting_place' => $meetingPlace,
            ]);

            return;
        }

        $data = [
            'meeting_title' => 'JEMPUTAN KE PEMERIKSAAN VESEL DAN HOB',
            'meeting_date'  => $meetingDate,
            'meeting_time'  => $meetingTime,
            'meeting_place' => $meetingPlace,
            'vessel'        => optional($application->vessel)->no_pendaftaran ?? '-',
            'staff'         => optional($authUser)->name ?? 'Jabatan Perikanan Malaysia',
            'ref_no'        => $application->reference_no ?? '-',
            'date'          => now()->format('d/m/Y'),
        ];

        try {
            Mail::to($recipientEmails->all())->send(new JanaSuratKickoffMeetingppv04b($data));
        } catch (\Throwable $e) {
            Log::error('PPV04B HOB 2 inspection email failed to send', [
                'ppv04b_id'    => $application->getKey(),
                'auth_user_id' => optional($authUser)->getKey(),
                'emails'       => $recipientEmails->all(),
                'exception'    => $e,
            ]);
        }
    }
    protected function resolveStatusInfo(string $code, string $name, string $label): array
    {
        $status = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', $code)
            ->first();

        if (! $status) {
            return [
                'code'  => $code,
                'name'  => $name,
                'label' => $label,
            ];
        }

        return [
            'code'    => $status->code,
            'name'    => $status->name ?? $name,
            'name_ms' => $status->name_ms ?? $name,
            'label'   => $label,
        ];
    }
}
