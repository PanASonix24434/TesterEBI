<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\Entity;
use App\Models\User;
use App\Models\Vessel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bMailInspectionOne;
use App\Models\PP_PPV_04_B\ppv04b_apply_date;

use App\Mail\ppv04b\JanaSuratKickoffMeetingppv04b;


class SuratPemeriksaanController extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    public function index()
{
    $user     = Auth::user();
    $roleName = $user->roles()->pluck('name')->first();

    // Resolve application type (PP-PPV-04-B)
    $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
    $applicationTypeId = optional($applicationType)->id
        ?? CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->value('id');

    // Ensure status 204 exists and capture *all* matching IDs (seed keeps creating duplicates)
    CodeMaster::seed('ppv04b-TT', '204', 'Pinda / Sah Tarikh Pemeriksaan', 'FAD input & sah tarikh pemeriksaan', 204);
    $status204Ids = CodeMaster::where('type', 'ppv04b-TT')
        ->where('code', '204')
        ->pluck('id');

    // Pull PPV04B applications using CM id columns (type/status)
    $applications = collect();
    if ($applicationTypeId && $status204Ids->isNotEmpty()) {
        $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
            ->where('application_type_cm_id',  $applicationTypeId)
            ->whereIn('application_status_cm_id', $status204Ids);

        // Officers should see applications within their entity, not only their own submissions.
        if (Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('entity_id', $user->entity_id);
            });
        }

        $applications = $query
            ->orderBy('created_at', 'desc')
            ->get();
    }

    $segment1       = request()->segment(1);
    $segment2       = request()->segment(2);
    $currentUrlPath = '/' . $segment1 . '/' . $segment2;

    $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

    $positiveFeedback = $this->positiveFeedback;
    $negativeFeedback = $this->negativeFeedback;

    return view('app.application.PP_PPV_04_B.B.Pegawai.SuratPemeriksaanController.index', compact(
        'applications',
        'positiveFeedback',
        'negativeFeedback',
        'applicationType',
        'moduleName',
        'roleName'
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

        $selectedPpv04bId = request()->query('application') ?? request()->query('ppv04b');
        $application      = $selectedPpv04bId
            ? Ppv04b::with(['vessel'])->find($selectedPpv04bId)
            : null;
        $applyDate        = null;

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
            $applyDate = ppv04b_apply_date::where('ppv04b_id', $selectedPpv04bId)
                ->latest('updated_at')
                ->first();
        }

        return view('app.application.PP_PPV_04_B.B.Pegawai.SuratPemeriksaanController.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'users',
            'applyDate',
            'selectedPpv04bId',
            'application',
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
            'ppv04b_id'               => ['required', 'uuid', 'exists:ppv04bs,id'],
            // 'inspection_confirm_flag' => ['required', 'in:sah,pinda'],
            'inspection_confirm_flag' => ['nullable', 'in:sah,pinda'],
            // 'inspection_date_new'     => ['nullable', 'date', 'after_or_equal:today', 'required_if:inspection_confirm_flag,pinda'],
            'inspection_date_new'     => ['nullable', 'date', 'after_or_equal:today'],
            // 'inspection_time_new'     => ['nullable', 'date_format:H:i', 'required_if:inspection_confirm_flag,pinda'],
            'inspection_time_new'     => ['nullable', 'date_format:H:i'],
            // 'inspection_location_new' => ['nullable', 'string', 'max:255', 'required_if:inspection_confirm_flag,pinda'],
            'inspection_location_new' => ['nullable', 'string', 'max:255'],
            'pk_spt_id'               => ['nullable', 'uuid', 'exists:users,id'],
            'fa_d_id'                 => ['nullable', 'uuid', 'exists:users,id'],
            'kdp_id'                  => ['nullable', 'uuid', 'exists:users,id'],
            'pkej_id'                 => ['nullable', 'uuid', 'exists:users,id'],
            'ppn_jpls_id'             => ['nullable', 'uuid', 'exists:users,id'],
        ]);

        if (($validated['inspection_confirm_flag'] ?? null) !== 'pinda') {
            $validated['inspection_date_new']     = null;
            $validated['inspection_time_new']     = null;
            $validated['inspection_location_new'] = null;
        }

        $userId = (string) Auth::id();

        CodeMaster::seed('ppv04b-TT', '205', 'KDP Panggil Pegawai', 'KDP keluarkan surat panggilan pemeriksaan', 205);

        $status205 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '205')->firstOrFail();
        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        $app = null;
        $mailInspection = null;

        try {
            DB::transaction(function () use ($validated, $userId, $status205, $applicationType, &$app, &$mailInspection) {
                $app = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);

                $mailInspection = Ppv04bMailInspectionOne::where('ppv04b_id', $validated['ppv04b_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $mailInspection) {
                    $mailInspection             = new Ppv04bMailInspectionOne();
                    $mailInspection->ppv04b_id  = $validated['ppv04b_id'];
                    $mailInspection->created_by = $userId;
                }

                $mailInspection->fill([
                    'inspection_confirm_flag' => $validated['inspection_confirm_flag'] ?? null,
                    'inspection_date_new'     => $validated['inspection_date_new'] ?? null,
                    'inspection_time_new'     => $validated['inspection_time_new'] ?? null,
                    'inspection_location_new' => $validated['inspection_location_new'] ?? null,
                    'pk_spt_id'               => $validated['pk_spt_id'] ?? null,
                    'fa_d_id'                 => $validated['fa_d_id'] ?? null,
                    'kdp_id'                  => $validated['kdp_id'] ?? null,
                    'pkej_id'                 => $validated['pkej_id'] ?? null,
                    'ppn_jpls_id'             => $validated['ppn_jpls_id'] ?? null,
                    'updated_by'              => $userId,
                ]);

                $mailInspection->save();

                $app->application_type_cm_id   = $applicationType->id;
                $app->application_status_cm_id = $status205->id;
                $app->status                   = Ppv04b::STATUS_PENDING;
                $app->updated_by               = $userId;
                $app->save();
            });
        } catch (\Throwable $e) {
            Log::error('PPV04B Surat Pemeriksaan submission failed', [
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
                ->with('error', 'Maklumat surat pemeriksaan gagal disimpan. Sila cuba lagi.');
        }

        if ($app && $mailInspection) {
            $app = $app->fresh(['user', 'vessel']);
            $mailInspection = $mailInspection->fresh();

            if ($app && $mailInspection) {
                $this->sendInspectionNotification($app, $mailInspection);
            }
        }

        return redirect()
            ->route('PP-PPV-04-B.SuratPemeriksaan.index')
            ->with('success', 'Surat pemeriksaan telah dijana dan maklumat berjaya disimpan.');
    }

    public function sendInspectionNotification(Ppv04b $application, Ppv04bMailInspectionOne $mailInspection): void
    {
        $authUser      = Auth::user();
        $fallbackEmail = optional($authUser)->email;

        $recipientIds = collect([
            $mailInspection->pk_spt_id,
            $mailInspection->fa_d_id,
            $mailInspection->kdp_id,
            $mailInspection->pkej_id,
            $mailInspection->ppn_jpls_id,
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
            Log::warning('PPV04B inspection email skipped: missing recipient email', [
                'ppv04b_id'     => $application->getKey(),
                'auth_user_id'  => optional($authUser)->getKey(),
                'recipient_ids' => $recipientIds->all(),
            ]);

            return;
        }

        $applyDate = ppv04b_apply_date::where('ppv04b_id', $application->getKey())->first();

        $meetingDate = $mailInspection->inspection_date_new
            ?? optional($applyDate)->inspection_date_new
            ?? optional($applyDate)->inspection_date;

        $meetingTime = $mailInspection->inspection_time_new
            ?? optional($applyDate)->inspection_time_new
            ?? optional($applyDate)->inspection_time;

        $meetingPlace = $mailInspection->inspection_location_new
            ?? optional($applyDate)->inspection_location_new
            ?? optional($applyDate)->inspection_location;

        if (! $meetingDate || ! $meetingTime || ! $meetingPlace) {
            Log::warning('PPV04B inspection email skipped: incomplete meeting details', [
                'ppv04b_id'     => $application->getKey(),
                'meeting_date'  => $meetingDate,
                'meeting_time'  => $meetingTime,
                'meeting_place' => $meetingPlace,
            ]);

            return;
        }

        $data = [
            'meeting_title' => 'JEMPUTAN KE PEMERIKSAAN VESEL',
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
            Log::error('PPV04B inspection email failed to send', [
                'ppv04b_id'     => $application->getKey(),
                'auth_user_id'  => optional($authUser)->getKey(),
                'emails'        => $recipientEmails->all(),
                'exception'     => $e,
            ]);
        }
    }
}
