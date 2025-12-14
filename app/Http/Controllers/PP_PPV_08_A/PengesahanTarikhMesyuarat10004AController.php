<?php

namespace App\Http\Controllers\PP_PPV_08_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Log;

// use App\Models\PP_PPV_08_A\mesyuarat_100_04a;
// use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_08_A\ppv04aVesselApplication;
use App\Models\PP_PPV_08_A\ppv04aVesselLog;
use App\Models\PP_PPV_08_A\ppv04aVesselKickoff;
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

use App\Models\PP_PPV_08_A\mesyuarat_100_04a;
use App\Models\PP_PPV_08_A\permohonan_04a;

use App\Models\Entity;

class PengesahanTarikhMesyuarat10004AController extends Controller
{

    private function ensureLegacyPermohonan(ppv04aVesselApplication $application): permohonan_04a
    {
        $permohonan = permohonan_04a::firstOrNew(['uuid' => $application->id]);

        $syncData = [
            'user_id' => $application->user_id,
            'vessel_id' => $application->vessel_id,
            'ref_no' => $application->ref_no,
            'sequence_no' => $application->sequence_no,
            'status' => $application->status,
            'is_ganti_kulit' => $application->is_ganti_kulit,
            'is_appeal' => $application->is_appeal,
            'is_complete' => $application->is_complete,
            'is_approved' => $application->is_approved,
            'is_active' => $application->is_active,
        ];

        if (is_numeric($application->application_type_id)) {
            $syncData['application_type_id'] = (int) $application->application_type_id;
        }

        if (is_numeric($application->application_status_id)) {
            $syncData['application_status_id'] = (int) $application->application_status_id;
        }

        $syncData = array_filter($syncData, static fn($value) => !is_null($value));

        $permohonan->fill($syncData);

        if (!$permohonan->exists || $permohonan->isDirty()) {
            $permohonan->save();
        }

        return $permohonan;
    }

    public function index()
    {
        // 1. Get the ID for the 'ppv08a-BDN' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv08a-BDN')->value('id');

        // Handle case where 'ppv08a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv08a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_08_A.m4s2_surat.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '112')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_08_A.m4s2_surat.index', compact('applications'));
    }

    public function date_approval100($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $legacyApplication = $this->ensureLegacyPermohonan($application);

        $mesyuarat100 = mesyuarat_100_04a::firstOrCreate(
            ['uuid' => $legacyApplication->uuid],
            [
                'akuan_permohon' => false,
                'akuan_pkej' => false,
                'ulasan_hob' => false,
                'ulasan_ppn_jlps' => false,
                'ulasan_kcspt' => false,
                'ulasan_ppl' => false,
                'ulasan_kcpl' => false,
                'ulasan_pkspt' => false,
                'is_active' => true,
            ]
        );

        $kickoff = ppv04aVesselKickoff::firstOrCreate(
            [
                'application_id' => $id,
                'type_meeting' => '100% Pembinaan',
            ],
            [
                'application_type_id' => $application->application_type_id,
                'meeting_place' => 'Jabatan Perikanan Malaysia',
                'suggested_date' => $mesyuarat100->cadangan_tarikh_mesyuarat,
                'shipyard_suggestion' => $mesyuarat100->lokasi_maju ?? null,
                'vessel_pic_1_path' => $mesyuarat100->Gam_Sis_Kir,
                'vessel_pic_2_path' => $mesyuarat100->Gam_Kes,
                'vessel_pic_3_path' => $mesyuarat100->Gam_Sis_Kan,
            ]
        );

        if (empty($kickoff->meeting_place)) {
            $kickoff->meeting_place = 'Jabatan Perikanan Malaysia';
        }

        if (empty($kickoff->application_type_id) && !empty($application->application_type_id)) {
            $kickoff->application_type_id = $application->application_type_id;
        }

        if ($kickoff->isDirty()) {
            $kickoff->save();
        }

        //     $today = date('Y-m-d');

        //     $users = User::all();

        //     return view('app.application.PP_PPV_08_A.pengesahantarikh_100', compact('application', 'kickoff', 'today', 'users', 'mesyuarat100'));
        // }

        $today = date('Y-m-d');

        // Always pass a concrete object for `$users` so header.blade.php doesn't crash
        $users = User::select('id', 'name')->whereKey($application->user_id)->first();

        if (!$users) {
            // fallback to authenticated user if available
            $users = auth()->user();
        }

        if (!$users) {
            // final fallback: a stub user so $users->name exists
            $users = new \stdClass();
            $users->id = 0;
            $users->name = 'Guest'; // or '—'
        }

        // Ensure Auth::user() is never null for the layout
        if (!Auth::check()) {
            // Try to use the application owner as the "current" user for this page
            $owner = User::select('id', 'name')->find($application->user_id);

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
        $entity_vessel = Vessel::findOrFail($application->vessel_id); // safer than ->first()

        $entity_level = Entity::select('id', 'parent_id', 'entity_level')
            ->find($entity_vessel->entity_id);

        if (!$entity_level || (int) $entity_level->entity_level !== 4) {
            $current = $entity_level;
            $hops = 0;
            while ($current && (int) $current->entity_level !== 4 && $hops < 8) {
                $current = $current->parent_id
                    ? Entity::select('id', 'parent_id', 'entity_level')->find($current->parent_id)
                    : null;
                $hops++;
            }
            $entity_level = $current;
        }

        $level4UsersForVessel = $entity_level
            ? User::select('id', 'name')->where('entity_id', $entity_level->id)->get()
            : collect();

        // ===== KDP/FA, PK(KEJ), KC/P(KEJ) =====
        $kdpfa = $level4UsersForVessel->isNotEmpty() ? $level4UsersForVessel : $kdp;
        $pkkej = $kdpfa;
        $kcpkej = $kdpfa;

        // ===== PEMOHON =====
        $vesel = Vessel::findOrFail($application->vessel_id);
        $pemohon = User::select('id', 'name')
            ->where('id', $vesel->user_id)
            ->get();

        return view(
            'app.application.PP_PPV_08_A.pengesahantarikh_100',
            compact('application', 'kickoff', 'today', 'mesyuarat100', 'users', 'allUsers', 'kdp', 'kdpfa', 'pkkej', 'kcpkej', 'pemohon')
        );
    }

    public function save($id, Request $request)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $this->ensureLegacyPermohonan($application);

        $kickoff = ppv04aVesselKickoff::firstOrCreate(
            [
                'application_id' => $id,
                'type_meeting' => '100% Pembinaan',
            ],
            [
                'application_type_id' => $application->application_type_id,
                'meeting_place' => 'Jabatan Perikanan Malaysia',
            ]
        );

        if (empty($kickoff->meeting_place)) {
            $kickoff->meeting_place = 'Jabatan Perikanan Malaysia';
        }

        if (empty($kickoff->application_type_id) && !empty($application->application_type_id)) {
            $kickoff->application_type_id = $application->application_type_id;
        }

        if ($kickoff->isDirty()) {
            $kickoff->save();
        }
        $request->validate([
            'persetujuan' => 'required|in:ya,tidak',
            'newdate' => 'nullable|date',
            'new_meeting_time' => 'nullable|date_format:H:i',
            'new_shipyard_suggestion' => 'nullable|string|max:255',
        ]);

        $kickoff->update([
            'new_date' => $request->newdate,
            'new_meeting_time' => $request->new_meeting_time,
            'new_shipyard_suggestion' => $request->new_shipyard_suggestion,
        ]);

        // dd($kickoff);

        $kickoff->save();

        return redirect()->route('special-vessel-application-new.surat-jemputan-100.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini.');
    }

    public function submit(Request $request, string $uuid)
    {
        if ($request->isMethod('post')) {
            return $this->store($request, $uuid);
        }

        if ($request->isMethod('delete')) {
            return redirect()
                ->route('special-vessel-application-new.surat-jemputan-100.index')
                ->with('error', 'Permintaan untuk memadam jemputan tidak disokong.');
        }

        return redirect()->route('special-vessel-application-new.surat-jemputan-100.date_approval100', $uuid);
    }

    public function store(Request $request, string $uuid)
    {
        $validated = $request->validate([
            'Setuju_pkej' => 'required|string|in:Ya,Tidak',
            'cadangan_tarikh_mesyuarat_baru' => 'nullable|date|required_if:Setuju_pkej,Tidak',
            'new_meeting_time' => 'nullable|date_format:H:i|required_with:cadangan_tarikh_mesyuarat_baru',
            'new_shipyard_suggestion' => 'nullable|string|max:255|required_if:Setuju_pkej,Tidak',
            'pk_spt_id' => 'required|exists:users,id',
            'kcld_kcl_id' => 'required|exists:users,id',
            'ppn_id' => 'required|exists:users,id',
            'kdp_fa_daerah_id' => 'required|exists:users,id',
            'kdp_fa_limbungan_id' => 'required|exists:users,id',
            'kc_kej_daerah_id' => 'required|exists:users,id',
            'kc_kej_limbungan_id' => 'required|exists:users,id',
        ]);


        $application = ppv04aVesselApplication::findOrFail($uuid);
        $legacyApplication = $this->ensureLegacyPermohonan($application);

        $mesyuarat100 = mesyuarat_100_04a::firstOrCreate(
            ['uuid' => $legacyApplication->uuid],
            [
                'akuan_permohon' => false,
                'akuan_pkej' => false,
                'ulasan_hob' => false,
                'ulasan_ppn_jlps' => false,
                'ulasan_kcspt' => false,
                'ulasan_ppl' => false,
                'ulasan_kcpl' => false,
                'ulasan_pkspt' => false,
                'is_active' => true,
            ]
        );

        $kickoff = ppv04aVesselKickoff::firstOrCreate(
            [
                'application_id' => $uuid,
                'type_meeting' => '100% Pembinaan',
            ],
            [
                'application_type_id' => $application->application_type_id,
                'meeting_place' => 'Jabatan Perikanan Malaysia',
            ]
        );

        if (empty($kickoff->meeting_place)) {
            $kickoff->meeting_place = 'Jabatan Perikanan Malaysia';
        }

        if (empty($kickoff->application_type_id) && !empty($application->application_type_id)) {
            $kickoff->application_type_id = $application->application_type_id;
        }

        if ($kickoff->isDirty()) {
            $kickoff->save();
        }

        $mesyuarat100->Setuju_pkej = $validated['Setuju_pkej'];
        if ($validated['Setuju_pkej'] === 'Ya') {
            $mesyuarat100->cadangan_tarikh_mesyuarat_baru = $mesyuarat100->cadangan_tarikh_mesyuarat;
        } else {
            $mesyuarat100->cadangan_tarikh_mesyuarat_baru = $validated['cadangan_tarikh_mesyuarat_baru'];
        }


        if ($kickoff) {
            if ($validated['Setuju_pkej'] === 'Tidak') {
                $kickoff->new_date = $validated['cadangan_tarikh_mesyuarat_baru'];
                $kickoff->new_shipyard_suggestion = $validated['new_shipyard_suggestion'];
                $kickoff->new_meeting_time = !empty($validated['new_meeting_time'])
                    ? Carbon::createFromFormat('Y-m-d H:i', $validated['cadangan_tarikh_mesyuarat_baru'] . ' ' . $validated['new_meeting_time'])
                    : null;
            } else {
                $kickoff->new_date = null;
                $kickoff->new_meeting_time = null;
                $kickoff->new_shipyard_suggestion = null;
            }
            $kickoff->save();
        }

        $recipientIds = array_unique(array_filter([
            $validated['pk_spt_id'],
            $validated['kcld_kcl_id'],
            $validated['ppn_id'],
            $validated['kdp_fa_daerah_id'],
            $validated['kdp_fa_limbungan_id'],
            $validated['kc_kej_daerah_id'],
            $validated['kc_kej_limbungan_id'],
        ]));

        $recipients = $recipientIds
            ? User::whereIn('id', $recipientIds)->get()->keyBy('id')
            : collect();

        $formatNames = static function (array $ids) use ($recipients) {
            return collect($ids)
                ->map(fn($id) => optional($recipients->get($id))->name)
                ->filter()
                ->implode(', ');
        };

        $mesyuarat100->pk_kej_Pen = optional($recipients->get($validated['pk_spt_id'] ?? null))->name;
        $mesyuarat100->kcl = optional($recipients->get($validated['kcld_kcl_id'] ?? null))->name;
        $mesyuarat100->ppn = optional($recipients->get($validated['ppn_id'] ?? null))->name;
        $mesyuarat100->kdp_fa = $formatNames([
            $validated['kdp_fa_daerah_id'] ?? null,
            $validated['kdp_fa_limbungan_id'] ?? null,
        ]);
        $mesyuarat100->kc_kej_p_kej = $formatNames([
            $validated['kc_kej_daerah_id'] ?? null,
            $validated['kc_kej_limbungan_id'] ?? null,
        ]);
        $mesyuarat100->save();
        $applicant = $application->user;

        $meetingTitle = 'JEMPUTAN KE MESYUARAT 100% PEMBINAAN';
        $meetingDate = $kickoff->new_date ?? $kickoff->suggested_date ?? $mesyuarat100->cadangan_tarikh_mesyuarat_baru ?? $mesyuarat100->cadangan_tarikh_mesyuarat;
        $meetingTimeValue = $kickoff->new_meeting_time ?? $kickoff->meeting_time ?? null;
        $meetingPlace = $kickoff->new_shipyard_suggestion ?? $kickoff->shipyard_suggestion ?? 'Jabatan Perikanan Malaysia';
        $staff = Auth::user()->name;
        $refNo = $application->ref_no ?? '-';
        $today = Carbon::now();

        DB::beginTransaction();
        try {
            $status113 = CodeMaster::where('code', '113')->where('type', 'ppv08a-BDN')->value('id');

            ppv04aVesselLog::where('application_id', $application->id)
                ->where('is_active', 1)
                ->update([
                    'is_active' => 0,
                    'updated_at' => now(),
                    'updated_by' => Auth::id(),
                ]);

            ppv04aVesselLog::create([
                'application_id' => $application->id,
                'application_status_id' => $status113,
                'sequence_no' => '113',
                'remarks' => null,
                'is_active' => 1,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            $update = [
                'sequence_no' => '113',
                'status' => 'Surat Jemputan Mesyuarat Dihantar',
                'updated_at' => now(),
            ];
            if ($status113) {
                $update['application_status_id'] = $status113;
            }
            $application->update($update);
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error submitting 100% meeting confirmation', [
                'application_id' => $application->id,
                'request' => $request->all(),
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Terdapat ralat semasa menghantar.')->withInput();
        }

        $meetingTimeFormatted = null;
        if ($meetingTimeValue instanceof Carbon) {
            $meetingTimeFormatted = $meetingTimeValue->format('h:i A');
        } elseif (!empty($meetingTimeValue)) {
            try {
                $meetingTimeFormatted = Carbon::parse($meetingTimeValue)->format('h:i A');
            } catch (\Throwable $e) {
                $meetingTimeFormatted = $meetingTimeValue;
            }
        }

        $meetingDateFormatted = null;
        if (!empty($meetingDate)) {
            try {
                $meetingDateFormatted = Carbon::parse($meetingDate)->format('d/m/Y');
            } catch (\Throwable $e) {
                $meetingDateFormatted = $meetingDate;
            }
        }

        try {
            $recipientEmails = $recipients->filter(fn($user) => !empty($user->email));
            foreach ($recipientEmails as $recipient) {
                try {
                    Mail::to($recipient->email)->send(new JanaSuratKickoffMeetingppv04a([
                        'name' => $recipient->name,
                        'vessel' => optional($application->vessel)->no_pendaftaran,
                        'meeting_title' => $meetingTitle,
                        'meeting_date' => $meetingDateFormatted,
                        'meeting_time' => $meetingTimeFormatted,
                        'meeting_place' => $meetingPlace,
                        'staff' => $staff,
                        'ref_no' => $refNo,
                        'date' => $today->format('d/m/Y'),
                    ]));
                    Log::info('Sent meeting invite (100%) to participant', ['email' => $recipient->email]);
                } catch (\Throwable $e) {
                    Log::warning('Failed sending meeting invite (100%) to participant', ['email' => $recipient->email, 'error' => $e->getMessage()]);
                }
            }

            if ($applicant && !empty($applicant->email) && !in_array($applicant->id, $recipientIds, true)) {
                try {
                    Mail::to($applicant->email)->send(new JanaSuratKickoffMeetingppv04a([
                        'name' => $applicant->name,
                        'vessel' => optional($application->vessel)->no_pendaftaran,
                        'meeting_title' => $meetingTitle,
                        'meeting_date' => $meetingDateFormatted,
                        'meeting_time' => $meetingTimeFormatted,
                        'meeting_place' => $meetingPlace,
                        'staff' => $staff,
                        'ref_no' => $refNo,
                        'date' => $today->format('d/m/Y'),
                    ]));
                    Log::info('Sent meeting invite (100%) to applicant', ['email' => $applicant->email]);
                } catch (\Throwable $e) {
                    Log::warning('Failed sending meeting invite (100%) to applicant', ['email' => $applicant->email, 'error' => $e->getMessage()]);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Post-commit email dispatch error (100%)', ['error' => $e->getMessage()]);
        }

        return redirect()
            ->route('special-vessel-application-new.surat-jemputan-100.index')
            ->with('success', 'Tarikh mesyuarat berjaya dikemaskini dan emel telah dihantar.');

    }
}



//     public function index()
//     {
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\CodeMaster::class)) {
//             $mppiTypeId = \App\Models\CodeMaster::where('code', 'MPPI-BDN')->value('id');
//             if (is_null($mppiTypeId)) {
//                 Log::error("Code 'MPPI-BDN' not found in CodeMaster.");
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::whereRaw('0=1')->paginate(10);
//             } else {
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::with(['user','vessel','applicationStatus'])
//                     ->where('application_type_id', $mppiTypeId)
//                     ->where('sequence_no', '112')
//                     ->orderBy('created_at','desc')
//                     ->paginate(10);
//             }
//             return view('app.mppiVessel.BDN.pegawai.10_sah100mesyuarat.index1', compact('reviews'));
//         }

//         $applications = permohonan_04a::latest()->get();
//         return view('app.application.PP_PPV_08_A.m4s2_surat.index', compact('applications'));
//     }

//     public function date_approval100($uuid) {
//     //     return view('app.application.PP_PPV_08_A.pengesahantarikh_100', []);
//     // }

//      $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $uuid)->firstOrFail();

//         if (!$mesyuarat100->cadangan_tarikh_mesyuarat) {
//             return redirect()->route('tarikh-100.mesyuarat-gambar.index')
//                 ->with('error', 'Sila lengkapkan Cadangan Tarikh Mesyuarat terlebih dahulu.');
//         }
//         // Build a faux kickoff object for blade compatibility
//         $kickoff = (object) [
//             'suggested_date' => $mesyuarat100->cadangan_tarikh_mesyuarat,
//             'meeting_time' => null,
//             'shipyard_suggestion' => null,
//             'vessel_pic_1_path' => $mesyuarat100->Gam_Sis_Kir ?? null,
//             'vessel_pic_2_path' => $mesyuarat100->Gam_Kes ?? null,
//             'vessel_pic_3_path' => $mesyuarat100->Gam_Sis_Kan ?? null,
//             'new_date' => $mesyuarat100->cadangan_tarikh_mesyuarat_baru ?? null,
//             'new_meeting_time' => null,
//             'new_shipyard_suggestion' => null,
//         ];

//         $users = class_exists(\App\Models\User::class) ? \App\Models\User::all() : collect();

//         return view('app.application.PP_PPV_08_A.pengesahantarikh_100', compact('application', 'mesyuarat100', 'kickoff', 'users'));
//     }

//      public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'Setuju_pkej' => 'required|string|in:Ya,Tidak',
//             'cadangan_tarikh_mesyuarat_baru' => 'nullable|date',
//             'pk_kej_Pen' => 'required|string|in:pkej_1,pkej_2',
//             'ppn' => 'required|string|in:ppn_1,ppn_2',
//             'kcl' => 'required|string|in:kcl_1,kcl_2',
//             'kc_bio_n' => 'required|string|in:kcbio_1,kcbio_2',
//             'kdp_fa' => 'required|string|in:kdp_fa_1,kdp_fa_2',
//             'kc_kej_p_kej' => 'required|string|in:kc_kej_pkej_1,kc_kej_pkej_2',
//         ]);

//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();

//         $mesyuarat100->Setuju_pkej = $request->Setuju_pkej;
//         $mesyuarat100->pk_kej_Pen = $request->pk_kej_Pen;
//         $mesyuarat100->ppn = $request->ppn;
//         $mesyuarat100->kcl = $request->kcl;
//         $mesyuarat100->kc_bio_n = $request->kc_bio_n;
//         $mesyuarat100->kdp_fa = $request->kdp_fa;
//         $mesyuarat100->kc_kej_p_kej = $request->kc_kej_p_kej;

//         if ($request->Setuju_pkej === 'Ya') {
//             // ✅ Copy cadangan_tarikh_mesyuarat → cadangan_tarikh_mesyuarat_baru
//             $mesyuarat100->cadangan_tarikh_mesyuarat_baru = $mesyuarat100->cadangan_tarikh_mesyuarat;
//         } else {
//             // ✅ Save the new user-proposed date
//             $mesyuarat100->cadangan_tarikh_mesyuarat_baru = $request->cadangan_tarikh_mesyuarat_baru;
//         }

//         $mesyuarat100->save();

//         return redirect()->route('tarikh-100.surat-jemputan.index')
//             ->with('success', 'Maklumat pengesahan tarikh mesyuarat berjaya disimpan.');
//     }


// }
