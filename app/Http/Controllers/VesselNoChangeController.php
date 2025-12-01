<?php

namespace App\Http\Controllers;

use App\Models\ProfileUser;
use App\Models\VesselChangeApp;
use App\Models\VesselChangeAppStatus;
use Illuminate\Http\Request;
use App\States\VesselChangeAppStatus\Submitted;
use App\States\VesselChangeAppStatus\ReviewedByPPL;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use App\Models\VesselIkan;
use App\Models\PredefinedVessel;
use Barryvdh\DomPDF\Facade\Pdf;

class VesselNoChangeController extends Controller
{
    public function vesselChangeRequest()
    {
        $profile = ProfileUser::where('user_id', auth()->id())->first();
        $applications = collect();
        $userRole = \App\Models\User::where('id', auth()->id())->first();
        $role = \DB::table('user_role')->where('user_id', $userRole->id)->first();
        $role = \DB::table('roles')->where('id', $role->role_id)->first();
        if ($role->name === 'Pemohon') {
            // Show all applications for this user
            $applications = VesselChangeApp::where('no_kp', $profile->icno)
                ->with(['statuses' => function ($q) {
                    $q->select('id', 'vessel_change_app_id', 'created_at');
                }])
                ->get();
        } else {
            $steps = [];
            if (in_array($role->name, ['PPL', 'PPT', 'PPLD'], true)) {
                $steps = ['reviewed_by_ppl'];
            } elseif (in_array($role->name, ['KCL', 'KCLD', 'KCT'], true)) {
                $steps = ['reviewed_by_kcl'];
            } elseif ($role->name === 'PK(SPT)') {
                $steps = ['reviewed_by_pk'];
            } elseif ($role->name === 'KDP') {
                $steps = ['tarikh_periksa_lpi', 'review_lpi', 'input_ssd_lama', 'input_review_ssd', 'input_ssd_cetak_lesen'];
            } elseif ($role->name === 'FA (D)') {
                $steps = ['sahkan_tarikh_lpi', 'laporan_lpi', 'input_resit'];
            }

            if (!empty($steps)) {
                $applications = VesselChangeApp::whereIn('workflow_step', $steps)
                    ->with(['statuses' => function ($q) {
                        $q->select('id', 'vessel_change_app_id', 'created_at');
                    }])
                    ->get();
            }
        }
        return view('app.vessel.vessel_no_change_request.vessel-change-request', compact('applications', 'userRole', 'role'));
    }

    /**
     * Cari Vesel page for Tukar Pendaftaran Vesel.
     * Allows users to search existing applications by vessel number, reference, IC, or owner name
     * and navigate to the application view page.
     */
    public function search(Request $request)
    {
        $applications = collect();
        $search = trim((string) $request->input('q', $request->input('vessel_number', '')));

        if ($search !== '') {
            $applications = VesselChangeApp::query()
                ->where(function ($q) use ($search) {
                    $q->where('no_pendaftaran_vesel', 'like', "%{$search}%")
                      ->orWhere('no_vesel', 'like', "%{$search}%")
                      ->orWhere('no_rujukan', 'like', "%{$search}%")
                      ->orWhere('no_kp', 'like', "%{$search}%")
                      ->orWhere('nama_pemilik', 'like', "%{$search}%");
                })
                ->orderBy('created_at', 'desc')
                ->paginate(15)
                ->appends(['q' => $search]);
        }

        return view('app.vessel.vessel_no_change_request.search', [
            'applications' => $applications,
            'search' => $search,
        ]);
    }

    public function createVesselChangeRequest()
    {
        // Fetch Pemohon-owned vessels and predefined available-for-sale vessels
        $profile = ProfileUser::where('user_id', auth()->id())->first();
        $myVessels = VesselIkan::where('owner_profile_user_id', $profile->id)
            ->active()
            ->orderBy('vessel_no')
            ->get(['id','vessel_no','zone']);

        // Predefined vessels: pull from predefined_vessels table (active only)
        $predefinedVessels = PredefinedVessel::query()
            ->where('is_active', true)
            ->orderBy('vessel_no')
            ->get(['id','vessel_no','negeri']);

        return view(
            'app.vessel.vessel_no_change_request.vessel-change-request-create',
            compact('myVessels', 'predefinedVessels')
        );
    }

    public function storeVesselChangeRequest(Request $request)
    {
        $profile = ProfileUser::where('user_id', auth()->user()->id)->first();

        $validated = $request->validate([
            'current_vessel_id' => ['required','uuid','exists:vessels_ikan,id'],
            'new_vessel_id' => ['nullable','uuid','exists:predefined_vessels,id'],
            'justifikasi' => ['required','string'],
            'ulasan' => 'nullable|string',
        ]);

        // Fetch vessels and perform ownership/availability checks
        $currentVessel = VesselIkan::active()->where('id', $validated['current_vessel_id'])->firstOrFail();
        $newVessel = null;
        $isBuyNew = trim(strtolower($validated['justifikasi'])) === 'beli';
        if ($isBuyNew) {
            if (empty($validated['new_vessel_id'])) {
                return back()->withErrors(['new_vessel_id' => 'Sila pilih Nombor Khas.'])->withInput();
            }
            $newVessel = PredefinedVessel::where('is_active', true)->where('id', $validated['new_vessel_id'])->firstOrFail();
        } else {
            // find from predefined vessels
            $newVessel = PredefinedVessel::where('is_active', true)->inRandomOrder()->first();
        }

        // Ensure current belongs to Pemohon
        if ($currentVessel->owner_profile_user_id !== $profile->id) {
            return back()->withErrors(['current_vessel_id' => 'Vesel terpilih bukan milik anda.'])->withInput();
        }

        // No ownership checks needed for predefined numbers table

        // Determine if this is a draft or submission
        $isDraft = $request->input('status') === 'draft';
        $workflowStep = $isDraft ? null : 'reviewed_by_ppl';
        $status = $isDraft ? 'draft' : 'submitted';

        // dd($profile);

        if ($newVessel) {
            $newNumber = $newVessel->vessel_no;
        } else {
            try {
                $newNumber = $this->generateUniqueVesselNo($currentVessel);
            } catch (\RuntimeException $e) {
                return back()->withErrors(['justifikasi' => 'Gagal jana nombor rawak. Sila cuba lagi.'])->withInput();
            }
        }

        $vesselChangeApp = VesselChangeApp::create([
            'pangkalan' => $currentVessel->zone,
            'no_pendaftaran_vesel' => $currentVessel->vessel_no,
            'justifikasi' => $validated['justifikasi'],
            'ulasan' => $validated['ulasan'] ?? null,
            'jenis_permohonan' => 'Tukar No. Vesel',
            'no_vesel' => $newNumber,
            'status' => $status,
            'workflow_step' => $workflowStep,
            'no_rujukan' => uniqid('VCR-'),
            'nama_pemilik' =>  $profile->name,
            'no_kp' => $profile->icno,
            'nama_permohonan' => 'Permohonan No. Tukar Vesel',
            'tarikh_mohon' => now(),
            'dokumen' => null,
            'pengesahan' => false,
        ]);

        if (!$isDraft) {
            VesselChangeAppStatus::create([
                'vessel_change_app_id' => $vesselChangeApp->id,
                'keputusan' => 'submitted',
                'ulasan' => 'Permohonan dihantar oleh ' . $profile->name,
            ]);
        }

        return redirect()->route('vessel.vessel-change-request')->with('success', $isDraft ? 'Permohonan disimpan sebagai draf.' : 'Permohonan berjaya dihantar.');
    }

    public function viewVesselChangeRequest($id)
    {
        $application = VesselChangeApp::findOrFail($id);
        $statuses = $application->statuses()->orderBy('created_at')->get();
        $lpiReport = \App\Models\VesselLpiReport::where('vessel_change_app_id', $application->id)->first();
        $roleUser = \DB::table('user_role')->where('user_id', auth()->id())->first();
        $role = \DB::table('roles')->where('id', $roleUser->role_id)->first();
        return view('app.vessel.vessel_no_change_request.vessel-change-request-view', compact('application', 'statuses', 'role', 'lpiReport'));
    }

    /**
     * Allow applicant to re-submit after corrections when workflow is negative and at 'submitted'.
     */
    public function resubmit(Request $request, $id)
    {
        $application = VesselChangeApp::findOrFail($id);
        // Only applicant of this application can resubmit
        $profile = ProfileUser::where('user_id', auth()->id())->first();
        if (!$profile || $profile->icno !== $application->no_kp) {
            abort(403);
        }
        // Only allowed when currently marked negative and still at 'submitted'
        if ((int)($application->workflow_negative ?? 0) !== 1 || ($application->workflow_step ?? 'submitted') !== 'submitted') {
            return back()->with('error', 'Permohonan tidak boleh dihantar semula pada masa ini.');
        }

        // Clear negative flag and move to next workflow step
        $application->workflow_negative = 0;
        $application->workflow_step = 'reviewed_by_ppl';
        $application->status = 'submitted';
        $application->save();

        // Log status
        $application->statuses()->create([
            'keputusan' => 'submitted',
            'ulasan' => 'Permohonan dihantar semula oleh pemohon selepas pembetulan.',
        ]);

        return redirect()->route('vessel.vessel-change-request.view', $application->id)
            ->with('success', 'Permohonan telah dihantar semula.');
    }

    public function rejectDocument($id)
    {
        $application = VesselChangeApp::findOrFail($id);
        
        // Delete the file if it exists
        if ($application->dokumen && Storage::disk('public')->exists($application->dokumen)) {
            Storage::disk('public')->delete($application->dokumen);
        }
        
        // Clear the document field and set pengesahan to false
        $application->dokumen = null;
        $application->pengesahan = false;
        $application->save();

        // Log the rejection in the status timeline
        $application->statuses()->create([
            'keputusan' => $application->status,
            'ulasan' => 'Dokumen ditolak dan perlu dimuat naik semula.',
        ]);

        return redirect()
            ->route('vessel.vessel-change-request.view', $application->id)
            ->with('success', 'Dokumen telah ditolak.');
    }

    public function uploadVesselChangeDocument(Request $request, $id)
    {
        $request->validate([
            'docs' => 'required|array|min:1',
            'docs.*.name' => 'required|string|max:255',
            'docs.*.file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $application = VesselChangeApp::findOrFail($id);

        $stored = [];
        foreach ($request->file('docs') as $index => $doc) {
            $name = $request->input("docs.$index.name");
            $file = $doc['file'] ?? null;
            if (!$file) { continue; }
            $path = $file->store('vessel_documents', 'public');
            $stored[] = [
                'name' => $name,
                'path' => $path,
                'uploaded_at' => now()->toDateTimeString(),
            ];
        }

        // Merge with existing
        $existing = [];
        if (!empty($application->support_documents)) {
            $decoded = json_decode($application->support_documents, true);
            if (is_array($decoded)) { $existing = $decoded; }
        }
        $application->support_documents = json_encode(array_merge($existing, $stored));
        $application->pengesahan = false;
        $application->save();

        $application->statuses()->create([
            'keputusan' => $application->status,
            'ulasan' => 'Dokumen sokongan dimuat naik.',
        ]);

        return redirect()->route('vessel.vessel-change-request.view', $application->id)
            ->with('success', 'Dokumen berjaya dimuat naik.');
        }

    public function updatetindakan(Request $request, $id)
    {
        $request->validate([
            'semakan' => 'required|in:lengkap,tidak_lengkap,bukan_asal',
            'ulasan'  => 'nullable|string',
        ]);

        $application = VesselChangeApp::findOrFail($id);

        $workflow = [
            'submitted',
            'reviewed_by_ppl',
            'reviewed_by_kcl',
            'reviewed_by_pk',
            'set_tarikh_lpi',      // Pemohon set proposed date
            'sahkan_tarikh_lpi',   // FA (D) confirm date
            'tarikh_periksa_lpi',
            'laporan_lpi',
            'review_lpi',
            'input_ssd_lama',
            'input_resit',
            'input_ssd_cetak_lesen'
        ];

        $currentStep = $application->workflow_step;
        $currentIndex  = array_search($currentStep, $workflow, true);

        if ($currentIndex === false) {
            return back()->withErrors(['workflow_step' => 'Langkah semasa tidak sah.']);
        }

        // Special handling for review_lpi when KDP marks 'bukan_asal' (end process + notify BKOPP)
        if ($currentStep === 'review_lpi' && $request->semakan === 'bukan_asal') {
            $application->workflow_step = 'selesai';
            $application->workflow_negative = 1;
            $application->save();

            $application->statuses()->create([
                'keputusan' => 'review_lpi',
                'ulasan'    => $request->ulasan,
            ]);

            $this->sendBukanAsalNotification($application);

            return redirect()->route('vessel.vessel-change-request.view', $application->id)
                ->with('success', 'Status dikemas kini sebagai Bukan Vesel Asal dan proses ditamatkan.');
        }

        // Special handling for review_lpi when KDP marks 'lengkap' (send Serah Lesen Geran Lama notification)
        if ($currentStep === 'review_lpi' && $request->semakan === 'lengkap') {
            // Send notification to Pemohon to surrender old license and grant
            $this->sendSerahLesenGeranLamaNotification($application);
            
            // Move to next step
            $nextIndex = $currentIndex + 1;
            $nextStep = $workflow[$nextIndex];
            $application->workflow_step = $nextStep;
            $application->workflow_negative = 0;
            $application->save();
            
            $application->statuses()->create([
                'keputusan' => $currentStep,
                'ulasan' => $request->ulasan,
            ]);

            return redirect()->route('vessel.vessel-change-request.view', $application->id)
                ->with('success', 'Notis Serah Lesen dan Geran Lama telah dihantar kepada Pemohon.');
        }

        // Determine next index based on semakan
        $nextIndex = $currentIndex;
        if ($request->semakan === 'lengkap' && $currentIndex < count($workflow) - 1) {
            $nextIndex++;
        } elseif ($request->semakan === 'tidak_lengkap' && $currentIndex > 0) {
            $nextIndex--;
            $application->workflow_negative = 1;
        }

        $nextStep = $workflow[$nextIndex];
        if ($nextStep !== $currentStep) {
            $application->workflow_step = $nextStep;
            // Mark negative if officer selected tidak_lengkap; clear if lengkap
            if ($request->semakan === 'tidak_lengkap') {
                $application->workflow_negative = 1;
            } elseif ($request->semakan === 'lengkap') {
                $application->workflow_negative = 0;
            }
            $application->save();
        }

        if ($request->sokongan) {
            $application->sokongan = $request->sokongan === 'sokong' ? 1 : 0;
            $application->save();
        }

        if ($request->keputusan !== null) {
            $application->keputusan = $request->keputusan == '1' ? 1 : 0;
            $application->save();
        }

        $application->statuses()->create([
            'keputusan' => $currentStep,
            'ulasan'    => $request->ulasan,
        ]);

        // If transitioning from reviewed_by_pk, send notifications to specified roles
        if ($currentStep === 'reviewed_by_pk') {
            $statusText = $application->keputusan === 1 ? 'Lulus' : 'Tidak Lulus';
            // Generate a 6-digit PIN for Pemohon if not exists yet
            if (empty($application->cetakan_pin)) {
                $application->cetakan_pin = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $application->save();
            }
            // $this->sendStatusNotifications($application, $statusText);
            // send result to Pemohon
            $this->sendResultToPemohon($application);
        }

        return redirect()->route('vessel.vessel-change-request.view', $application->id)
            ->with('success', 'Status permohonan berjaya dikemas kini.');
    }

    /**
     * Send notification to BKOPP when KDP marks review_lpi as Bukan Vesel Asal.
     */
    private function sendBukanAsalNotification(VesselChangeApp $application): void
    {
        try {
            $subject = "[Vessel No Change] Bukan Vesel Asal ({$application->no_rujukan})";
            $testEmail = env('TEST_NOTIFY_EMAIL');
            $recipients = \DB::table('user_role')
                ->join('roles', 'roles.id', '=', 'user_role.role_id')
                ->join('users', 'users.id', '=', 'user_role.user_id')
                ->where('roles.name', 'BKOPP')
                ->select('users.email')
                ->get();
            foreach ($recipients as $rcp) {
                if (empty($rcp->email)) { continue; }
                \Mail::send('emails.vessel_change.status', [
                    'statusText' => 'Bukan Vesel Asal',
                    'application' => $application,
                    'recipientRole' => 'BKOPP',
                    'pin' => null,
                ], function ($message) use ($rcp, $subject, $testEmail) {
                    $message->to($rcp->email);
                    if (!empty($testEmail)) { $message->bcc($testEmail); }
                    $message->subject($subject);
                });
            }
        } catch (\Throwable $e) {
            \Log::error('Failed to send Bukan Asal notification', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send notification to Pemohon to surrender old license and grant documents.
     */
    private function sendSerahLesenGeranLamaNotification(VesselChangeApp $application): void
    {
        try {
            // Fetch Pemohon (owner) email via IC number
            $pemohon = DB::table('profile_users')
                ->join('users', 'users.id', '=', 'profile_users.user_id')
                ->where('profile_users.icno', $application->no_kp)
                ->select('users.email', 'profile_users.name')
                ->first();

            if (!$pemohon || empty($pemohon->email)) {
                \Log::warning('Pemohon email not found for vessel change application', [
                    'application_id' => $application->id,
                    'no_kp' => $application->no_kp,
                ]);
                return;
            }

            $subject = '[Vessel No Change] Notis Serah Lesen dan Geran Lama (' . $application->no_rujukan . ')';
            $testEmail = env('TEST_NOTIFY_EMAIL');

            $data = [
                'application' => $application,
            ];

            // Generate PDF in memory using serah_lesen_geran_lama template
            $pdf = Pdf::loadView('app.tukar_no_vesel.pdf.serah_lesen_geran_lama', $data);
            $pdf->setPaper('A4', 'portrait');
            $pdfContent = $pdf->output();

            // Send email with attachment
            Mail::send('app.tukar_no_vesel.mail.serah_lesen_geran_lama', $data, function ($message) use ($pemohon, $subject, $testEmail, $pdfContent, $application) {
                $message->to($pemohon->email);
                if (!empty($testEmail)) { $message->bcc($testEmail); }
                $message->subject($subject);
                $message->attachData($pdfContent, 'Notis_Serah_Lesen_Geran_Lama_' . $application->no_rujukan . '.pdf', [
                    'mime' => 'application/pdf'
                ]);
            });

        } catch (\Throwable $e) {
            \Log::error('Failed to send Serah Lesen Geran Lama notification', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function deleteSupportDocument(Request $request, $id, $index)
    {
        $application = VesselChangeApp::findOrFail($id);
        $profile = ProfileUser::where('user_id', auth()->id())->first();
        // Only applicant can delete their own docs
        if (!$profile || $profile->icno !== $application->no_kp) {
            abort(403);
        }

        $docs = [];
        if (!empty($application->support_documents)) {
            $decoded = json_decode($application->support_documents, true);
            if (is_array($decoded)) { $docs = $decoded; }
        }
        $index = (int) $index;
        if (!isset($docs[$index])) {
            return back()->with('error', 'Dokumen tidak ditemui.');
        }
        $path = $docs[$index]['path'] ?? null;
        unset($docs[$index]);
        $docs = array_values($docs);
        $application->support_documents = json_encode($docs);
        $application->save();

        if ($path && \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
        }

        return back()->with('success', 'Dokumen telah dipadam.');
    }

    /**
     * Send status notifications to Pemohon and relevant roles
     */
    private function sendStatusNotifications(VesselChangeApp $application, string $statusText): void
    {
        try {
            $subject = "[Vessel No Change] Keputusan Permohonan: {$statusText} ({$application->no_rujukan})";
            $testEmail = env('TEST_NOTIFY_EMAIL');

            // 1) Pemohon (owner) - customized email with PIN
            $pemohon = DB::table('profile_users')
                ->join('users', 'users.id', '=', 'profile_users.user_id')
                ->where('profile_users.icno', $application->no_kp)
                ->select('users.email', 'profile_users.name')
                ->first();
            if ($pemohon && !empty($pemohon->email)) {
                Mail::send('emails.vessel_change.status', [
                    'statusText' => $statusText,
                    'application' => $application,
                    'recipientRole' => 'Pemohon',
                    'pin' => $application->cetakan_pin,
                ], function ($message) use ($pemohon, $subject, $testEmail) {
                    $message->to($pemohon->email);
                    if (!empty($testEmail)) { $message->bcc($testEmail); }
                    $message->subject($subject);
                });
            }

            // 2) Other roles: FA (D), KDP, PPN, JPLS, BKOPP, PUU
            $roleNames = ['FA (D)', 'KDP', 'PPN', 'JPLS', 'BKOPP', 'PUU'];
            $recipients = DB::table('user_role')
                ->join('roles', 'roles.id', '=', 'user_role.role_id')
                ->join('users', 'users.id', '=', 'user_role.user_id')
                ->whereIn('roles.name', $roleNames)
                ->select('users.email', 'roles.name as role')
                ->get();

            foreach ($recipients as $rcp) {
                if (empty($rcp->email)) continue;
                Mail::send('emails.vessel_change.status', [
                    'statusText' => $statusText,
                    'application' => $application,
                    'recipientRole' => $rcp->role,
                    'pin' => null,
                ], function ($message) use ($rcp, $subject, $testEmail) {
                    $message->to($rcp->email);
                    if (!empty($testEmail)) { $message->bcc($testEmail); }
                    $message->subject($subject);
                });
            }
        } catch (\Throwable $e) {
            \Log::error('Failed to send vessel change notifications', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function toggleVerification($id)
    {
        $application = VesselChangeApp::findOrFail($id);
        $application->pengesahan = !$application->pengesahan;
        $application->save();

        // Log the verification status change
        $application->statuses()->create([
            'keputusan' => $application->status,
            'ulasan' => $application->pengesahan 
                ? 'Dokumen telah diterima.' 
                : 'Dokumen telah ditolak. Sila muat naik dokumen baharu.',
        ]);

        $message = $application->pengesahan 
            ? 'Dokumen telah diterima.' 
            : 'Dokumen telah ditolak.';

        return redirect()
            ->route('vessel.vessel-change-request.view', $application->id)
            ->with('success', $message);
    }

    // create notification and notify user
    public function createNotification($message)
    {
        // notify user
        $user = \App\Models\User::where('id', auth()->id())->first();
        $user->notify(new \App\Notifications\VesselChangeRequestNotification($message));
    }

    public function updatetarikhpemeriksaan(Request $request, $id)
    {
        $request->validate([
            'tarikh_pemeriksaan' => 'required|date',
            'keputusan' => 'required|in:lulus,tidak_lulus',
            'ulasan' => 'nullable|string',
        ], [
            'tarikh_pemeriksaan.required' => 'Tarikh pemeriksaan diperlukan.',
            'tarikh_pemeriksaan.date' => 'Tarikh pemeriksaan mestilah format tarikh yang sah.',
            'keputusan.required' => 'Keputusan diperlukan.',
            'keputusan.in' => 'Keputusan mestilah Lulus atau Tidak Lulus.',
        ]);

        $application = VesselChangeApp::findOrFail($id);
        $application->tarikh_periksa_lpi = $request->tarikh_pemeriksaan;
        if ($request->keputusan === 'lulus') {
            // proceed to Laporan LPI
            $application->workflow_step = 'laporan_lpi';
            $application->workflow_negative = 0;
        } else {
            // send back to Pemohon to propose again
            $application->workflow_step = 'set_tarikh_lpi';
            $application->workflow_negative = 1;
        }
        $application->save();

        $application->statuses()->create([
            'keputusan' => 'tarikh_periksa_lpi',
            'ulasan' => $request->ulasan,
        ]);

        return redirect()->route('vessel.vessel-change-request.view', $application->id)
            ->with('success', 'Keputusan tarikh pemeriksaan dikemas kini.');
    }

    // Pemohon sets proposed date -> workflow set_tarikh_lpi
    public function setTarikhLpi(Request $request, $id)
    {
        $request->validate([
            'tarikh_cadangan' => 'required|date|after:today',
        ], [
            'tarikh_cadangan.required' => 'Tarikh cadangan diperlukan.',
            'tarikh_cadangan.date' => 'Tarikh cadangan mestilah format tarikh yang sah.',
            'tarikh_cadangan.after' => 'Tarikh cadangan mestilah selepas hari ini.',
        ]);
        $application = VesselChangeApp::findOrFail($id);
        $profile = ProfileUser::where('user_id', auth()->id())->first();
        if (!$profile || $profile->icno !== $application->no_kp) {
            abort(403);
        }
        $application->tarikh_periksa_lpi = $request->tarikh_cadangan;
        $application->workflow_step = 'sahkan_tarikh_lpi';
        $application->workflow_negative = 0;
        $application->save();
        $application->statuses()->create([
            'keputusan' => 'set_tarikh_lpi',
            'ulasan' => 'Tarikh cadangan dihantar oleh Pemohon',
        ]);
        return back()->with('success', 'Tarikh cadangan berjaya dihantar.');
    }

    // FA(D) confirms or sends back
    public function sahkanTarikhLpi(Request $request, $id)
    {
        $request->validate([
            'tarikh_pemeriksaan' => 'required|date',
            'keputusan' => 'required|in:lulus,tidak_lulus',
            'ulasan' => 'nullable|string',
        ], [
            'tarikh_pemeriksaan.required' => 'Tarikh pemeriksaan diperlukan.',
            'tarikh_pemeriksaan.date' => 'Tarikh pemeriksaan mestilah format tarikh yang sah.',
            'keputusan.required' => 'Keputusan diperlukan.',
            'keputusan.in' => 'Keputusan mestilah Lulus atau Tidak Lulus.',
        ]);
        $application = VesselChangeApp::findOrFail($id);
        // Only FA (D)
        $roleUser = \DB::table('user_role')->where('user_id', auth()->id())->first();
        $role = \DB::table('roles')->where('id', $roleUser->role_id)->first();
        if (($role->name ?? '') !== 'FA (D)') { abort(403); }

        // Update the examination date
        $application->tarikh_periksa_lpi = $request->tarikh_pemeriksaan;

        if ($request->keputusan === 'lulus') {
            // proceed to next step
            $application->workflow_step = 'tarikh_periksa_lpi';
            $application->workflow_negative = 0;
            $application->save();
        } else {
            // send back to Pemohon
            $application->workflow_step = 'set_tarikh_lpi';
            $application->workflow_negative = 1;
            $application->save();
        }
        $application->statuses()->create([
            'keputusan' => 'sahkan_tarikh_lpi',
            'ulasan' => $request->ulasan,
        ]);

        return back()->with('success', 'Keputusan tarikh pemeriksaan direkod.');
    }

    public function updatessdlama(Request $request, $id)
    {
        $validated = $request->validate([
            'ssd_lesen_lama' => 'nullable|string|max:255',
            'ssd_geran_lama' => 'nullable|string|max:255',
        ]);

        $application = VesselChangeApp::findOrFail($id);
        // Persist fields if columns exist; otherwise store temporarily in JSON column if any.
        // For now, set attributes dynamically; if columns don't exist, this will be ignored by DB on save.
        $application->ssd_lesen_lama = $validated['ssd_lesen_lama'] ?? null;
        $application->ssd_geran_lama = $validated['ssd_geran_lama'] ?? null;

        // Advance workflow to next step
        $application->workflow_step = 'input_resit';
        $application->save();

        // Log timeline/status
        $application->statuses()->create([
            'keputusan' => 'input_ssd_lama',
            'ulasan' => 'Maklumat SSD lama telah dihantar.',
        ]);

        return redirect()
            ->route('vessel.vessel-change-request.view', $application->id)
            ->with('success', 'Maklumat SSD lama berjaya dihantar.');
    }

    public function updateResit(Request $request, $id)
    {
        $application = VesselChangeApp::findOrFail($id);
        
        // Make file optional if already exists
        $fileValidation = empty($application->resit_file) ? 'required|file|mimes:pdf,jpg,jpeg,png|max:4096' : 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096';
        
        $validated = $request->validate([
            'resit_no' => 'required|string|max:255',
            'resit_date' => 'required|date',
            'resit_file' => $fileValidation,
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.amount' => 'required|numeric|min:0',
        ]);

        // store receipt file
        if ($request->hasFile('resit_file')) {
            if ($application->resit_file && \Illuminate\Support\Facades\Storage::disk('public')->exists($application->resit_file)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($application->resit_file);
            }
            $path = $request->file('resit_file')->store('vessel_receipts', 'public');
            $application->resit_file = $path;
        }

        $application->resit_no = $validated['resit_no'];
        $application->resit_date = $validated['resit_date'];
        $application->resit_items = json_encode($validated['items']);
        // Move forward when explicitly requested (from Tindakan tab)
        if ($request->input('action') === 'hantar') {
            $application->workflow_step = 'input_ssd_cetak_lesen';
        } else {
            $application->workflow_step = 'input_resit';
        }
        $application->save();

        $application->statuses()->create([
            'keputusan' => $request->input('action') === 'hantar' ? 'input_ssd_cetak_lesen' : 'input_resit',
            'ulasan' => 'Maklumat resit dikemaskini.',
        ]);

        return back()->with('success', 'Resit berjaya disimpan.');
    }

    public function updatePengesahanBayaran(Request $request, $id)
    {
        $application = VesselChangeApp::findOrFail($id);

        $validated = $request->validate([
            'pengesahan' => 'required|in:lengkap,tidak_lengkap',
            'ulasan' => 'nullable|string',
            'ssd_lesen_baru' => 'nullable|string|max:255',
            'ssd_geran_baru' => 'nullable|string|max:255',
            'cetakan_pin' => [
                'nullable',
                'string',
                'regex:/^\d{6}$/',
                Rule::requiredIf(function () use ($request) { return $request->pengesahan === 'lengkap'; }),
                function ($attribute, $value, $fail) use ($request, $application) {
                    if ($request->pengesahan === 'lengkap' && $value !== ($application->cetakan_pin ?? '')) {
                        $fail('Nombor PIN tidak sah.');
                    }
                },
            ],
            'ssd_kad_nelayan_baru' => 'nullable|string|max:255',
        ], [
            'cetakan_pin.regex' => 'Nombor PIN mesti 6 digit.',
            'cetakan_pin.required' => 'Nombor PIN diperlukan.',
        ]);

        if ($validated['pengesahan'] === 'lengkap') {
            $application->pengesahan_bayaran = 1;
            $application->ssd_lesen_baru = $validated['ssd_lesen_baru'] ?? $application->ssd_lesen_baru;
            $application->ssd_geran_baru = $validated['ssd_geran_baru'] ?? $application->ssd_geran_baru;
            // Do not overwrite stored cetakan_pin; it's generated when keputusan issued
            $application->ssd_kad_nelayan_baru = $validated['ssd_kad_nelayan_baru'] ?? $application->ssd_kad_nelayan_baru;
            $application->workflow_step = 'selesai';
            $application->workflow_negative = 0;

            // After input_ssd_cetak_lesen is approved: relinquish old vessel ownership and create new vessel entry
            try {
                DB::transaction(function () use ($application) {
                    // 1) Remove owner from old vessel (no_pendaftaran_vesel)
                    $oldVessel = VesselIkan::where('vessel_no', $application->no_pendaftaran_vesel)->first();
                    if ($oldVessel) {
                        $oldVessel->owner_profile_user_id = null;
                        // Optionally mark end_date to indicate transfer moment
                        if (empty($oldVessel->end_date)) {
                            $oldVessel->end_date = now();
                        }
                        $oldVessel->save();
                    }

                    // 2) Ensure a new vessel record exists for the new number (no_vesel) and assign owner
                    $existingNew = VesselIkan::where('vessel_no', $application->no_vesel)->first();
                    if (!$existingNew) {
                        $ownerProfile = ProfileUser::where('icno', $application->no_kp)->first();
                        $ownerProfileId = $ownerProfile->id ?? null;
                        $newVessel = new VesselIkan();
                        $newVessel->vessel_no = $application->no_vesel;
                        $newVessel->zone = $application->pangkalan; // keep same zone as application
                        $newVessel->negeri = $oldVessel->negeri ?? null;
                        $newVessel->owner_profile_user_id = $ownerProfileId; // can be null if not found
                        $newVessel->start_date = now();
                        $newVessel->is_active = true;
                        $newVessel->status = $oldVessel->status ?? null;
                        $newVessel->save();
                    } else {
                        // If exists, ensure ownership is set to applicant
                        if (is_null($existingNew->owner_profile_user_id)) {
                            $ownerProfile = ProfileUser::where('icno', $application->no_kp)->first();
                            $existingNew->owner_profile_user_id = $ownerProfile->id ?? null;
                            $existingNew->save();
                        }
                    }
                });
            } catch (\Throwable $e) {
                \Log::error('Failed to transfer vessel ownership after input_ssd_cetak_lesen approval', [
                    'application_id' => $application->id,
                    'error' => $e->getMessage(),
                ]);
            }
        } else {
            $application->pengesahan_bayaran = 0;
            $application->workflow_step = 'input_resit';
            $application->workflow_negative = 1;
        }

        $application->save();

        $application->statuses()->create([
            'keputusan' => $validated['pengesahan'] === 'lengkap' ? 'selesai' : 'input_resit',
            'ulasan' => $validated['ulasan'] ?? null,
        ]);

        return redirect()->route('vessel.vessel-change-request.view', $application->id)
            ->with('success', 'Pengesahan bayaran dikemas kini.');
    }

    private function generateRunningVesselNo(VesselIkan $currentVessel): string
    {
        // Simple running number generator: prefix by state/zone initials if available, append date and random
        $prefix = '';
        if (!empty($currentVessel->zone)) {
            $prefix = strtoupper(preg_replace('/[^A-Z]/', '', $currentVessel->zone));
        }
        if ($prefix === '') {
            $prefix = 'VS';
        }
        $date = now()->format('Ymd');
        $rand = strtoupper(substr(md5(uniqid('', true)), 0, 4));
        return $prefix . '-' . $date . '-' . $rand;
    }

    private function generateUniqueVesselNo(VesselIkan $currentVessel, int $maxAttempts = 20): string
    {
        for ($i = 0; $i < $maxAttempts; $i++) {
            $number = $this->generateRunningVesselNo($currentVessel);
            if (!$this->isVesselNoTaken($number)) {
                return $number;
            }
        }
        throw new \RuntimeException('Unable to generate unique vessel number');
    }

    private function isVesselNoTaken(string $number): bool
    {
        return \App\Models\VesselIkan::where('vessel_no', $number)->exists()
            || \App\Models\VesselChangeApp::where('no_vesel', $number)->exists();
    }

    /**
     * Send decision result to Pemohon with PDF attachment. Includes generated PIN.
     */
    private function sendResultToPemohon(VesselChangeApp $application): void
    {
        try {
            // Fetch Pemohon (owner) email via IC number
            $pemohon = DB::table('profile_users')
                ->join('users', 'users.id', '=', 'profile_users.user_id')
                ->where('profile_users.icno', $application->no_kp)
                ->select('users.email', 'profile_users.name')
                ->first();

            if (!$pemohon || empty($pemohon->email)) {
                \Log::warning('Pemohon email not found for vessel change application', [
                    'application_id' => $application->id,
                    'no_kp' => $application->no_kp,
                ]);
                return;
            }

            // Ensure PIN exists (generated earlier at reviewed_by_pk)
            if (empty($application->cetakan_pin)) {
                $application->cetakan_pin = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $application->save();
            }

            $noPin = $application->cetakan_pin;

            $data = [
                'application' => $application,
                'noPin' => $noPin,
            ];

            // Generate PDF in memory using tukar_no_vesel template
            $pdf = Pdf::loadView('app.tukar_no_vesel.pdf.decision', $data);
            $pdf->setPaper('A4', 'portrait');
            $pdfContent = $pdf->output();

            $subject = '[Vessel No Change] Keputusan Permohonan: ' . (($application->keputusan === 1) ? 'Lulus' : 'Tidak Lulus') . ' (' . $application->no_rujukan . ')';
            $testEmail = env('TEST_NOTIFY_EMAIL');

            // Send email with attachment
            Mail::send('app.tukar_no_vesel.mail.decision', $data, function ($message) use ($pemohon, $subject, $testEmail, $pdfContent, $application) {
                $message->to($pemohon->email);
                if (!empty($testEmail)) { $message->bcc($testEmail); }
                $message->subject($subject);
                $message->attachData($pdfContent, 'Surat_Keputusan_' . $application->no_rujukan . '.pdf', [
                    'mime' => 'application/pdf'
                ]);
            });

        } catch (\Throwable $e) {
            \Log::error('Failed to send result to Pemohon (vessel no change)', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Print status history of vessel change application
     */
    public function printStatus($id)
    {
        $application = VesselChangeApp::with([
            'statuses' => function($query) {
                $query->orderBy('created_at', 'asc');
            }
        ])->findOrFail($id);

        // Get current user for "printed by" section
        $currentUser = auth()->user();
        $roleUser = \DB::table('user_role')->where('user_id', $currentUser->id)->first();
        $role = \DB::table('roles')->where('id', $roleUser->role_id)->first();
        $currentRole = $role->name ?? 'N/A';
        $currentDateTime = now()->format('d/m/Y H:i');

        $data = compact('application', 'currentUser', 'currentRole', 'currentDateTime');

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.vessel-change-request.status-history', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Status-History-' . $application->no_rujukan . '-' . now()->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }
}
