<?php

namespace App\Http\Controllers\PP_SLP\PP_SLP_01;

use App\Http\Controllers\Controller;
use App\Models\SlpDomestik\SlpDomestikApplication;
use App\Models\SlpDomestik\BuktiVesel;
use App\Models\CodeMaster;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\SlpDomestikApproval;
use Illuminate\Support\Facades\Log;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $statusDisimpan = CodeMaster::where('type', 'application_status')
            ->where('code', '0')
            ->first();

        // Determine user's stage based on role
        $userId = auth()->id();
        $roleNames = DB::table('user_role')
            ->join('roles','roles.id','=','user_role.role_id')
            ->where('user_role.user_id',$userId)
            ->pluck('roles.name')
            ->toArray();

        $stage = null;
        // Prefer more specific stages first (KDP before FAD)
        if (collect($roleNames)->contains(fn($n)=> stripos($n,'KDP')!==false)) {
            $stage = 'KDP';
        } elseif (collect($roleNames)->contains(fn($n)=> stripos($n,'FAD(')!==false)) {
            // FAD user group
            $stage = 'FAD';
        } elseif (collect($roleNames)->contains(fn($n)=> stripos($n,'PENGARAH PERIKANAN NEGERI')!==false || $n==='PPN')) {
            $stage = 'PPN';
        } elseif (collect($roleNames)->contains(fn($n)=> in_array($n, ['PPL','PPLD','PPT']))) {
            $stage = 'STAGE6';
        } elseif (collect($roleNames)->contains(fn($n)=> in_array($n, ['KCL','KCLD','KCT']))) {
            $stage = 'STAGE7';
        } elseif (collect($roleNames)->contains(fn($n)=> stripos($n,'PK(SPT)')!==false)) {
            $stage = 'STAGE8';
        } elseif (collect($roleNames)->contains(fn($n)=> stripos($n,'PEMBANTU PERIKANAN NEGERI')!==false
                || stripos($n,'KCSPT')!==false
                || stripos($n,'FA NEGERI')!==false
            )) {
            $stage = 'NEGERI';
        }

        $applications = SlpDomestikApplication::with(['user', 'vessel', 'status'])
            ->when($stage, function($q) use ($stage,$userId){
                $q->where(function($w) use ($stage,$userId){
                    if ($stage === 'FAD') {
                        $w->where('current_stage','FAD')
                          ->orWhere('current_stage','FAD_PANGKALAN_MULA')
                          ->orWhere('current_stage','FAD_PANGKALAN_AKHIR');
                    } elseif ($stage === 'KDP') {
                        $w->where('current_stage','LIKE','KDP%');
                    } elseif ($stage === 'PPN') {
                        $w->where('current_stage','PPN');
                    } elseif ($stage === 'STAGE6') {
                        $w->where('current_stage','STAGE6');
                    } elseif ($stage === 'STAGE7') {
                        $w->where('current_stage','STAGE7');
                    } elseif ($stage === 'STAGE8') {
                        $w->where('current_stage','STAGE8');
                    } elseif ($stage === 'NEGERI') {
                        $w->where('current_stage','NEGERI');
                    }
                    // Always include records assigned directly to this user regardless of stage
                    $w->orWhere('current_assignee_id', $userId);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $statusDisimpanId = $statusDisimpan?->id;

        return view('app.PP_SLP.PP_SLP_01.pegawai.index', compact('applications', 'statusDisimpanId'));
    }

    public function show($id)
    {
        $application = SlpDomestikApplication::with(['user', 'vessel', 'status'])
            ->findOrFail($id);

        $equipment = \App\Models\VesselEquipment::where('vessel_id', $application->vessel_id)->get();
        $crewData = $application->crew_data ? json_decode($application->crew_data, true) : [];
        $buktiVesel = BuktiVesel::where('application_id', $application->id)->get();

        // Determine current stage for the logged-in user
        $user = auth()->user();
        $userRoles = $user->roles->pluck('name')->toArray();
        
        $isFad = false;
        $isKdp = false;
        $isNegeri = false; // NEGERI stage (4- group)
        $isPpn = false;
        $isStage6 = false; // PPL/PPLD/PPT stage
        $isStage7 = false; // KCL/KCLD/KCT stage
        $isStage8 = false; // PK(SPT) stage
        $isFadPangkalanMula = false; // FAD Pangkalan Mula stage
        $isKdpPangkalanMula = false; // KDP Pangkalan Mula stage
        $isFadPangkalanAkhir = false; // FAD Pangkalan Akhir stage
        $isKdpPangkalanAkhir = false; // KDP Pangkalan Akhir stage
        
        foreach ($userRoles as $role) {
            if (stripos($role, 'FAD(D)') !== false) {
                $isFad = true;
                // Check if this application is in FAD_PANGKALAN_MULA stage
                if ($application->current_stage === 'FAD_PANGKALAN_MULA') {
                    $isFadPangkalanMula = true;
                }
                // Check if this application is in FAD_PANGKALAN_AKHIR stage
                if ($application->current_stage === 'FAD_PANGKALAN_AKHIR') {
                    $isFadPangkalanAkhir = true;
                }
            } elseif (stripos($role, 'KDP') !== false) {
                $isKdp = true;
                // Check if this application is in KDP_PANGKALAN_MULA stage
                if ($application->current_stage === 'KDP_PANGKALAN_MULA') {
                    $isKdpPangkalanMula = true;
                }
                // Check if this application is in KDP_PANGKALAN_AKHIR stage
                if ($application->current_stage === 'KDP_PANGKALAN_AKHIR') {
                    $isKdpPangkalanAkhir = true;
                }
            } elseif (stripos($role, 'PPN') !== false || stripos($role, 'PENGARAH PERIKANAN NEGERI') !== false) {
                $isPpn = true;
            } elseif (stripos($role, 'PEMBANTU PERIKANAN NEGERI') !== false
                || stripos($role, 'FA NEGERI') !== false
                || stripos($role, 'KCSPT') !== false) {
                $isNegeri = true;
            } elseif (stripos($role, 'PPL') !== false || stripos($role, 'PPLD') !== false || stripos($role, 'PPT') !== false) {
                $isStage6 = true;
            } elseif (stripos($role, 'KCL') !== false || stripos($role, 'KCLD') !== false || stripos($role, 'KCT') !== false) {
                $isStage7 = true;
            } elseif (stripos($role, 'PK(SPT)') !== false) {
                $isStage8 = true;
            }
        }

        return view('app.PP_SLP.PP_SLP_01.pegawai.show', compact('application', 'equipment', 'crewData', 'buktiVesel', 'isFad', 'isKdp', 'isNegeri', 'isPpn', 'isStage6', 'isStage7', 'isStage8', 'isFadPangkalanMula', 'isKdpPangkalanMula', 'isFadPangkalanAkhir', 'isKdpPangkalanAkhir'));
    }

    // Simpan/Hantar semakan oleh pegawai FAD(D)
    public function semakan(Request $request, $id)
    {
        // Debug logging
        Log::info('Semakan request received', [
            'id' => $id,
            'data' => $request->all(),
            'user_id' => auth()->id()
        ]);
        
        $request->validate([
            'status' => 'required|in:LENGKAP,TIDAK_LENGKAP,SOKONG,TIDAK_SOKONG,DILULUSKAN,TIDAK_DILULUSKAN,1,2',
            'remarks' => 'nullable|string',
            'action' => 'nullable|in:save,submit',
            'stage' => 'nullable|in:FAD,KDP,NEGERI,PPN,STAGE6,STAGE7,STAGE8,FAD_PANGKALAN_MULA,KDP_PANGKALAN_MULA,FAD_PANGKALAN_AKHIR,KDP_PANGKALAN_AKHIR',
        ]);

        $application = SlpDomestikApplication::with(['user', 'vessel'])->findOrFail($id);

        DB::beginTransaction();
        try {
            if ($request->stage === 'FAD') {
                // FAD(D) actions
                if (Schema::hasTable('slp_domestik_step_history')) {
                    DB::table('slp_domestik_step_history')->insert([
                        'id' => (string) Str::uuid(),
                        'application_id' => $application->id,
                        'status' => $request->status === 'LENGKAP' ? 'SEMAKAN FAD(D)' : 'DIKEMBALIKAN KEPADA PEMOHON',
                        'remarks' => $request->remarks,
                        'actor_user_id' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($request->status === 'LENGKAP') {
                    $kdp = DB::table('users')->where('username', '780000000003')->first();
                    $application->current_assignee_id = $kdp?->id;
                    $application->current_stage = 'KDP';
                    $status = CodeMaster::where('type','application_status')->where('code','DISEMAK')->first();
                    if ($status) { $application->status_id = $status->id; }
                } else {
                    $application->current_assignee_id = $application->user_id;
                    $application->current_stage = 'PEMOHON';
                    $draft = CodeMaster::where('type','application_status')->where('code','0')->first();
                    if ($draft) { $application->status_id = $draft->id; }
                }
            } elseif ($request->stage === 'KDP') {
                // KDP actions
                if ($request->status === 'SOKONG') {
                    if (Schema::hasTable('slp_domestik_step_history')) {
                        DB::table('slp_domestik_step_history')->insert([
                            'id' => (string) Str::uuid(),
                            'application_id' => $application->id,
                            'status' => 'SOKONG KDP',
                            'remarks' => $request->remarks,
                            'actor_user_id' => auth()->id(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    // Route to NEGERI stage (4- group: FA NEGERI, KCSPT, etc.)
                    $application->current_assignee_id = null;
                    $application->current_stage = 'NEGERI';
                } else {
                    if (Schema::hasTable('slp_domestik_step_history')) {
                        DB::table('slp_domestik_step_history')->insert([
                            'id' => (string) Str::uuid(),
                            'application_id' => $application->id,
                            'status' => 'DIKEMBALIKAN KEPADA FAD(D)',
                            'remarks' => $request->remarks,
                            'actor_user_id' => auth()->id(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    $application->current_assignee_id = null;
                    $application->current_stage = 'FAD';
                }
            } elseif ($request->stage === 'NEGERI') {
                // NEGERI stage (4- group: FA NEGERI, KCSPT, PEMBANTU PERIKANAN NEGERI)
                if ($request->status === 'LENGKAP') {
                    if (Schema::hasTable('slp_domestik_step_history')) {
                        DB::table('slp_domestik_step_history')->insert([
                            'id' => (string) Str::uuid(),
                            'application_id' => $application->id,
                            'status' => 'SOKONG FA NEGERI',
                            'remarks' => $request->remarks,
                            'actor_user_id' => auth()->id(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    // Route to PPN stage (5- group)
                    $application->current_assignee_id = null;
                    $application->current_stage = 'PPN';
                } else {
                    if (Schema::hasTable('slp_domestik_step_history')) {
                        DB::table('slp_domestik_step_history')->insert([
                            'id' => (string) Str::uuid(),
                            'application_id' => $application->id,
                            'status' => 'DIKEMBALIKAN KEPADA KDP',
                            'remarks' => $request->remarks,
                            'actor_user_id' => auth()->id(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    $application->current_assignee_id = null;
                    $application->current_stage = 'KDP';
                }
            } elseif ($request->stage === 'PPN') {
                // PPN final decision
                $finalStatus = $request->status === 'DILULUSKAN' ? 'DILULUSKAN' : ($request->status === 'TIDAK_DILULUSKAN' ? 'TIDAK DILULUSKAN' : 'DIKEMBALIKAN UNTUK LENGKAPKAN');
                if (Schema::hasTable('slp_domestik_step_history')) {
                    DB::table('slp_domestik_step_history')->insert([
                        'id' => (string) Str::uuid(),
                        'application_id' => $application->id,
                        'status' => $finalStatus,
                        'remarks' => $request->remarks,
                        'actor_user_id' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // Route after PPN decision
                if ($request->status === 'DILULUSKAN') {
                    // Move to stage 6 group
                    $application->current_assignee_id = null;
                    $application->current_stage = 'STAGE6';
                } else {
                    // Return to 4- group (NEGERI)
                    $application->current_assignee_id = null;
                    $application->current_stage = 'NEGERI';
                }
            } elseif ($request->stage === 'STAGE6') {
                // PPL/PPLD/PPT final review
                $finalStatus = $request->status === 'LENGKAP' ? 'LENGKAP PPL/PPLD/PPT' : 'TIDAK LENGKAP PPL/PPLD/PPT';
                if (Schema::hasTable('slp_domestik_step_history')) {
                    DB::table('slp_domestik_step_history')->insert([
                        'id' => (string) Str::uuid(),
                        'application_id' => $application->id,
                        'status' => $finalStatus,
                        'remarks' => $request->remarks,
                        'actor_user_id' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // Route after STAGE6 decision
                if ($request->status === 'LENGKAP') {
                    // Move to stage 7 group (KCL/KCLD/KCT)
                    $application->current_assignee_id = null;
                    $application->current_stage = 'STAGE7';
                } else {
                    // Return to PPN for review
                    $application->current_assignee_id = null;
                    $application->current_stage = 'PPN';
                }
            } elseif ($request->stage === 'STAGE7') {
                // KCL/KCLD/KCT final review
                $finalStatus = $request->status === 'SOKONG' ? 'SOKONG KCL/KCLD/KCT' : ($request->status === 'TIDAK_SOKONG' ? 'TIDAK SOKONG KCL/KCLD/KCT' : 'TIDAK LENGKAP KCL/KCLD/KCT');
                if (Schema::hasTable('slp_domestik_step_history')) {
                    DB::table('slp_domestik_step_history')->insert([
                        'id' => (string) Str::uuid(),
                        'application_id' => $application->id,
                        'status' => $finalStatus,
                        'remarks' => $request->remarks,
                        'actor_user_id' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // Route after STAGE7 decision
                if ($request->status === 'SOKONG') {
                    // Move to stage 8 group (PK(SPT))
                    $application->current_assignee_id = null;
                    $application->current_stage = 'STAGE8';
                } else {
                    // Return to STAGE6 for review
                    $application->current_assignee_id = null;
                    $application->current_stage = 'STAGE6';
                }
            } elseif ($request->stage === 'STAGE8') {
                // PK(SPT) final decision
                $finalStatus = $request->status === 'DILULUSKAN' ? 'DILULUSKAN PK(SPT)' : ($request->status === 'TIDAK_DILULUSKAN' ? 'TIDAK DILULUSKAN PK(SPT)' : 'DIKEMBALIKAN UNTUK LENGKAPKAN PK(SPT)');
                if (Schema::hasTable('slp_domestik_step_history')) {
                    DB::table('slp_domestik_step_history')->insert([
                        'id' => (string) Str::uuid(),
                        'application_id' => $application->id,
                        'status' => $finalStatus,
                        'remarks' => $request->remarks,
                        'actor_user_id' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                
                // Send email to pemohon (applicant) after PK(SPT) decision
                try {
                    $applicant = $application->user;
                    $vessel = $application->vessel;
                    
                    $emailData = [
                        'reference_number' => $application->reference_number,
                        'applicant_name' => $applicant->name ?? '-',
                        'vessel_no' => $vessel->no_pendaftaran ?? $vessel->vessel_no ?? '-',
                        'pangkalan_mula' => $application->pangkalan_mula ?? '-',
                        'pangkalan_akhir' => $application->pangkalan_akhir ?? '-',
                        'tarikh_dijangka_tiba' => $application->tarikh_dijangka_tiba ? $application->tarikh_dijangka_tiba->format('d/m/Y') : '-',
                        'application_date' => $application->created_at ? $application->created_at->format('d/m/Y') : now()->format('d/m/Y'),
                        'application_type' => $application->application_type ?? 'BAHARU',
                        'status' => $request->status === 'DILULUSKAN' ? 'DILULUSKAN' : 'TIDAK DILULUSKAN',
                        'remarks' => $request->remarks,
                        'date' => now()->format('d/m/Y'),
                        'officer_name' => auth()->user()->name ?? 'Pegawai Bertugas',
                        'officer_title' => 'Pengarah Kanan Bahagian Kejuruteraan',
                    ];
                    
                    if ($applicant && $applicant->email) {
                        Mail::to($applicant->email)->send(new SlpDomestikApproval($emailData));
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to send SLP Domestik approval email: ' . $e->getMessage());
                }
                
                // Route after STAGE8 decision
                if ($request->status === 'DILULUSKAN') {
                    // Move to FAD(D) for FA(D) Pangkalan Mula
                    $fadUser = DB::table('users')->where('username', '780000000002')->first();
                    $application->current_assignee_id = $fadUser?->id;
                    $application->current_stage = 'FAD_PANGKALAN_MULA';
                } else {
                    // Return to STAGE7 for review
                    $application->current_assignee_id = null;
                    $application->current_stage = 'STAGE7';
                }
            } elseif ($request->stage === 'FAD_PANGKALAN_MULA') {
                // FAD Pangkalan Mula final processing
                $finalStatus = $request->status === 'LENGKAP' ? 'LENGKAP FAD PANGKALAN MULA' : 'TIDAK LENGKAP FAD PANGKALAN MULA';
                if (Schema::hasTable('slp_domestik_step_history')) {
                    DB::table('slp_domestik_step_history')->insert([
                        'id' => (string) Str::uuid(),
                        'application_id' => $application->id,
                        'status' => $finalStatus,
                        'remarks' => $request->remarks,
                        'actor_user_id' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                
                // Save bukti vesel files if uploaded (FAD Pangkalan Mula)
                if ($request->has('bukti_files')) {
                    $files = $request->file('bukti_files');
                    $keteranganArray = $request->input('bukti_keterangan', []);
                    
                    foreach ($files as $index => $file) {
                        if ($file && $file->isValid()) {
                            // Store file in storage/app/public/slp_domestik/bukti_vesel
                            $path = $file->store('slp_domestik/bukti_vesel', 'public');
                            
                            BuktiVesel::create([
                                'application_id' => $application->id,
                                'file_name' => $file->getClientOriginalName(),
                                'file_path' => $path,
                                'keterangan' => $keteranganArray[$index] ?? '',
                                'file_size' => $file->getSize(),
                                'uploaded_by' => auth()->id(),
                            ]);
                        }
                    }
                }
                
                // Save bukti vesel masuk files if uploaded (FAD Pangkalan Akhir)
                if ($request->has('bukti_masuk_files')) {
                    $files = $request->file('bukti_masuk_files');
                    $keteranganArray = $request->input('bukti_masuk_keterangan', []);
                    
                    foreach ($files as $index => $file) {
                        if ($file && $file->isValid()) {
                            $path = $file->store('slp_domestik/bukti_vesel_masuk', 'public');
                            
                            BuktiVesel::create([
                                'application_id' => $application->id,
                                'file_name' => $file->getClientOriginalName(),
                                'file_path' => $path,
                                'keterangan' => $keteranganArray[$index] ?? '',
                                'file_size' => $file->getSize(),
                                'uploaded_by' => auth()->id(),
                            ]);
                        }
                    }
                }
                
                // Route after FAD Pangkalan Mula decision
                if ($request->status === 'LENGKAP') {
                    // Move to KDP for KDP Pangkalan Akhir (as requested)
                    $kdpUser = DB::table('users')->where('username', '780000000003')->first();
                    $application->current_assignee_id = $kdpUser?->id;
                    $application->current_stage = 'KDP_PANGKALAN_AKHIR';
                } else {
                    // Return to STAGE8 for review
                    $application->current_assignee_id = null;
                    $application->current_stage = 'STAGE8';
                }
            } elseif ($request->stage === 'KDP_PANGKALAN_MULA') {
                // KDP Pangkalan Mula processing
                $finalStatus = $request->status === '1' ? 'LENGKAP KDP PANGKALAN MULA' : 'TIDAK LENGKAP KDP PANGKALAN MULA';
                if (Schema::hasTable('slp_domestik_step_history')) {
                    DB::table('slp_domestik_step_history')->insert([
                        'id' => (string) Str::uuid(),
                        'application_id' => $application->id,
                        'status' => $finalStatus,
                        'remarks' => $request->remarks,
                        'actor_user_id' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // Route after KDP Pangkalan Mula decision
                if ($request->status === '1') {
                    // Move to FAD for FA(D) Pangkalan Akhir
                    $fadUser = DB::table('users')->where('username', '780000000002')->first();
                    $application->current_assignee_id = $fadUser?->id;
                    $application->current_stage = 'FAD_PANGKALAN_AKHIR';
                } else {
                    // Return to FAD Pangkalan Mula for review
                    $fadUser = DB::table('users')->where('username', '780000000002')->first();
                    $application->current_assignee_id = $fadUser?->id;
                    $application->current_stage = 'FAD_PANGKALAN_MULA';
                }
            } elseif ($request->stage === 'FAD_PANGKALAN_AKHIR') {
                // FAD Pangkalan Akhir processing
                $finalStatus = $request->status === 'LENGKAP' ? 'LENGKAP FAD PANGKALAN AKHIR' : 'TIDAK LENGKAP FAD PANGKALAN AKHIR';
                if (Schema::hasTable('slp_domestik_step_history')) {
                    DB::table('slp_domestik_step_history')->insert([
                        'id' => (string) Str::uuid(),
                        'application_id' => $application->id,
                        'status' => $finalStatus,
                        'remarks' => $request->remarks,
                        'actor_user_id' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // Route after FAD Pangkalan Akhir decision
                if ($request->status === 'LENGKAP') {
                    // Move to KDP for KDP Pangkalan Akhir
                    $kdpUser = DB::table('users')->where('username', '780000000003')->first();
                    $application->current_assignee_id = $kdpUser?->id;
                    $application->current_stage = 'KDP_PANGKALAN_AKHIR';
                } else {
                    // Return to KDP Pangkalan Mula for review
                    $kdpUser = DB::table('users')->where('username', '780000000003')->first();
                    $application->current_assignee_id = $kdpUser?->id;
                    $application->current_stage = 'KDP_PANGKALAN_MULA';
                }
            } elseif ($request->stage === 'KDP_PANGKALAN_AKHIR') {
                // KDP Pangkalan Akhir processing
                $finalStatus = $request->status === '1' ? 'LENGKAP KDP PANGKALAN AKHIR' : 'TIDAK LENGKAP KDP PANGKALAN AKHIR';
                if (Schema::hasTable('slp_domestik_step_history')) {
                    DB::table('slp_domestik_step_history')->insert([
                        'id' => (string) Str::uuid(),
                        'application_id' => $application->id,
                        'status' => $finalStatus,
                        'remarks' => $request->remarks,
                        'actor_user_id' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // Route after KDP Pangkalan Akhir decision
                if ($request->status === '1') {
                    // Application completed
                    $application->current_assignee_id = null;
                    $application->current_stage = 'COMPLETED';
                } else {
                    // Return to FAD Pangkalan Akhir for review
                    $fadUser = DB::table('users')->where('username', '780000000002')->first();
                    $application->current_assignee_id = $fadUser?->id;
                    $application->current_stage = 'FAD_PANGKALAN_AKHIR';
                }
            }

            $application->updated_by = auth()->id();
            $application->save();

            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Semakan error', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}


