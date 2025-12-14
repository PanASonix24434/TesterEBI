<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\Entity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bApplyDateLpi;
use Illuminate\Support\Facades\Log;


use App\Mail\ppv04b\JanaSuratKickoffMeetingppv04b;

class PindaLpi2Controller extends Controller
{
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

        // // Ensure status 238 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '238', 'FA Sah Tarikh LPI (2)', 'FA sahkan tarikh pemeriksaan LPI (2)', 238);
        // $status238Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '238')
        //     ->value('id');

        // // Query PPV04B using CM id columns (type/status) + entity scoping
        // $applications = collect();
        // if ($applicationTypeId && $status238Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status238Id)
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


        // Ensure status 238 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '238', 'FA Sah Tarikh LPI (2)', 'FA sahkan tarikh pemeriksaan LPI (2)', 238);
        CodeMaster::seed('ppv04b-TT', '235', 'Pemohon Daftar Pemeriksaan LPI', 'Pemohon mendaftar pemeriksaan vesel LPI', 235);

        $status235Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '235')
            ->pluck('id');

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();
        if ($applicationTypeId && $status235Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status235Ids);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            // If you must restrict applicants to their own records, keep this role-gated scope:
            // if (in_array($roleName, ['Pemohon', 'Applicant'], true)) {
            //     $query->where('user_id', $user->id);
            // }

            $applications = $query->orderBy('created_at', 'desc')->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.PindaTarikhLPI2.index', compact(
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
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $ppv04bId = request()->query('ppv04b_id') ?: request()->query('application');

        $applyDateLpi = null;
        $application = null;

        $usersList = User::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();

        if ($ppv04bId) {
            $applyDateLpi = Ppv04bApplyDateLpi::where('ppv04b_id', $ppv04bId)->first();
            $application = Ppv04b::with(['user', 'vessel'])->find($ppv04bId);
        }

        $kdp = collect();
        $kdpfa = collect();
        $pemohon = collect();

        $entitiesLevel4 = Entity::select('id')
            ->where('entity_level', 4)
            ->get();

        $kdpCollections = [];
        foreach ($entitiesLevel4 as $entity) {
            $usersLevel4 = User::select('id', 'name')
                ->where('entity_id', $entity->id)
                ->get();

            if ($usersLevel4->isNotEmpty()) {
                $kdpCollections[] = $usersLevel4;
            }
        }
        $kdp = collect($kdpCollections)->collapse()->values();

        $vessel = optional($application)->vessel;
        $entityLevel = null;

        if ($vessel && $vessel->entity_id) {
            $entityLevel = Entity::select('id', 'parent_id', 'entity_level')
                ->find($vessel->entity_id);

            if (!$entityLevel || (int) $entityLevel->entity_level !== 4) {
                $current = $entityLevel;
                $hops = 0;

                while ($current && (int) $current->entity_level !== 4 && $hops < 8) {
                    $current = $current && $current->parent_id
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

        if ($level4UsersForVessel->isNotEmpty()) {
            $kdpfa = $level4UsersForVessel;
        } else {
            $kdpfa = $kdp;
        }

        if ($vessel) {
            $pemohon = User::select('id', 'name')
                ->where('id', $vessel->user_id)
                ->get();
        }

        return view('app.application.PP_PPV_04_B.B.Pegawai.PindaTarikhLPI2.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'ppv04bId',
            'applyDateLpi',
            'usersList',
            'kdp',
            'kdpfa',
            'pemohon',

        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'inspection_confirm_flag_two' => ['nullable', 'in:sah,pinda'],
            'inspection_date_new_two' => ['nullable', 'date', 'after_or_equal:today'],
            'inspection_time_new_two' => ['nullable', 'date_format:H:i'],
            'inspection_location_new_two' => ['nullable', 'string', 'max:255'],
            'inspection_officer_one' => ['nullable', 'uuid', 'exists:users,id'],
            'inspection_officer_two' => ['nullable', 'uuid', 'exists:users,id'],
            'inspection_officer_three' => ['nullable', 'uuid', 'exists:users,id'],
            'inspection_change_remarks_two' => ['required', 'string', 'max:1000'],
        ]);

        if (($validated['inspection_confirm_flag_two'] ?? null) !== 'pinda') {
            $validated['inspection_date_new_two'] = null;
            $validated['inspection_time_new_two'] = null;
            $validated['inspection_location_new_two'] = null;
            $validated['inspection_officer_one'] = null;
            $validated['inspection_officer_two'] = null;
            $validated['inspection_officer_three'] = null;
        }

        $userId = (string) Auth::id();

        CodeMaster::seed('ppv04b-TT', '222', 'KDP Sah Laporan', 'KDP sahkan laporan (LPI-2)', 222);

        $status222 = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '222')
            ->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        $application = null;
        $applyDateLpi = null;

        try {
            DB::transaction(function () use ($validated, $userId, $status222, $applicationType, &$application, &$applyDateLpi) {
                $applyDateLpi = Ppv04bApplyDateLpi::where('ppv04b_id', $validated['ppv04b_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$applyDateLpi) {
                    $applyDateLpi = new Ppv04bApplyDateLpi();
                    $applyDateLpi->ppv04b_id = $validated['ppv04b_id'];
                    $applyDateLpi->created_by = $userId;
                }

                $applyDateLpi->fill([
                    'inspection_confirm_flag_two' => $validated['inspection_confirm_flag_two'],
                    'inspection_date_new_two' => $validated['inspection_date_new_two'],
                    'inspection_time_new_two' => $validated['inspection_time_new_two'],
                    'inspection_location_new_two' => $validated['inspection_location_new_two'],
                    'inspection_officer_one' => $validated['inspection_officer_one'],
                    'inspection_officer_two' => $validated['inspection_officer_two'],
                    'inspection_officer_three' => $validated['inspection_officer_three'],
                    'inspection_change_remarks_two' => $validated['inspection_change_remarks_two'],
                    'updated_by' => $userId,
                ]);

                $applyDateLpi->save();

                $application = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);
                $application->application_type_cm_id = $applicationType->id;
                $application->application_status_cm_id = $status222->id;
                $application->status = Ppv04b::STATUS_PENDING;
                $application->updated_by = $userId;
                $application->save();
            });
        } catch (\Throwable $e) {
            Log::error('PPV04B Pinda Tarikh LPI 2 submission failed', [
                'user_id' => $userId,
                'ppv04b_id' => $validated['ppv04b_id'] ?? null,
                'request_method' => $request->method(),
                'request_url' => $request->fullUrl(),
                'request_ip' => $request->ip(),
                'session_id' => optional($request->session())->getId(),
                'request_payload' => $request->except(['_token']),
                'user_agent' => $request->userAgent(),
                'exception' => $e,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Maklumat pindaan tarikh LPI gagal disimpan. Sila cuba lagi.');
        }

        if ($application && $applyDateLpi) {
            $application = $application->fresh(['user', 'vessel']);
            $applyDateLpi = $applyDateLpi->fresh();

            if ($application && $applyDateLpi) {
                $this->sendInspectionNotification($application, $applyDateLpi);
            }
        }

        return redirect()
            ->route('PP-PPV-04-B.PindaLpi-2.index', [
                'ppv04b_id' => $validated['ppv04b_id'],
                'application' => $validated['ppv04b_id'],
            ])
            ->with('success', 'Surat Jemputan LPI berjaya dijana.');
    }

    public function sendInspectionNotification(Ppv04b $application, Ppv04bApplyDateLpi $applyDateLpi): void
    {
        $authUser = Auth::user();
        $fallbackEmail = optional($authUser)->email;

        $applyDateLpi = $applyDateLpi->fresh();

        $recipientIds = collect([
            optional($applyDateLpi)->inspection_officer_one,
            optional($applyDateLpi)->inspection_officer_two,
            optional($applyDateLpi)->inspection_officer_three,
        ])->filter()->unique()->values();

        $recipients = collect();
        if ($recipientIds->isNotEmpty()) {
            $recipients = User::query()
                ->select(['id', 'name', 'email'])
                ->whereIn('id', $recipientIds)
                ->get();
        }

        $missingRecipients = $recipientIds->diff($recipients->pluck('id'));
        if ($missingRecipients->isNotEmpty()) {
            Log::warning('PPV04B LPI 2 inspection email recipients missing from database', [
                'ppv04b_id' => $application->getKey(),
                'missing_recipient_id' => $missingRecipients->all(),
            ]);
        }

        $recipientEmails = $recipients
            ->pluck('email', 'id')
            ->filter()
            ->unique()
            ->values();

        if ($recipientEmails->isEmpty() && $fallbackEmail) {
            $recipientEmails = collect([$fallbackEmail]);
        }

        if ($recipientEmails->isEmpty()) {
            Log::warning('PPV04B LPI 2 inspection email skipped: missing recipient email', [
                'ppv04b_id' => $application->getKey(),
                'auth_user_id' => optional($authUser)->getKey(),
                'recipient_ids' => $recipientIds->all(),
            ]);

            return;
        }

        $meetingDate = optional($applyDateLpi)->inspection_date_new_two
            ?? optional($applyDateLpi)->inspection_date_new_one;

        $meetingTime = optional($applyDateLpi)->inspection_time_new_two
            ?? optional($applyDateLpi)->inspection_time_new_one;

        $meetingPlace = optional($applyDateLpi)->inspection_location_new_two
            ?? optional($applyDateLpi)->inspection_location_one;

        if (!$meetingDate || !$meetingTime || !$meetingPlace) {
            Log::warning('PPV04B LPI 2 inspection email skipped: incomplete meeting details', [
                'ppv04b_id' => $application->getKey(),
                'meeting_date' => $meetingDate,
                'meeting_time' => $meetingTime,
                'meeting_place' => $meetingPlace,
            ]);

            return;
        }

        $data = [
            'meeting_title' => 'JEMPUTAN KE PEMERIKSAAN PENDAFTARAN',
            'meeting_date' => $meetingDate,
            'meeting_time' => $meetingTime,
            'meeting_place' => $meetingPlace,
            'vessel' => optional($application->vessel)->no_pendaftaran ?? '-',
            'staff' => optional($authUser)->name ?? 'Jabatan Perikanan Malaysia',
            'ref_no' => $application->reference_no ?? '-',
            'date' => now()->format('d/m/Y'),
        ];

        try {
            Mail::to($recipientEmails->all())->send(new JanaSuratKickoffMeetingppv04b($data));
        } catch (\Throwable $e) {
            Log::error('PPV04B LPI 2 inspection email failed to send', [
                'ppv04b_id' => $application->getKey(),
                'auth_user_id' => optional($authUser)->getKey(),
                'emails' => $recipientEmails->all(),
                'exception' => $e,
            ]);
        }
    }
}
