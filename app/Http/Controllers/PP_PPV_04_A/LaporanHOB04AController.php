<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselHob;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\CodeMaster;
use Illuminate\Support\Facades\Log;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class LaporanHOB04AController extends Controller
{

    private const STATUS_NAME_PERMOHONAN_LULUS = 'Permohonan Lulus';
    private const STATUS_NAME_LAPORAN_HOB = 'Laporan HOB Disimpan';

    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aBdnCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aBdnCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");

            // Return an empty paginated collection to prevent errors on the view
            // $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
$applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m4s4_hob.index', compact('applications'));
        }

        // Ensure the required statuses exist before filtering records
        $this->getCodeMasterStatus('130', self::STATUS_NAME_PERMOHONAN_LULUS, 130);
        $this->getCodeMasterStatus('131', self::STATUS_NAME_LAPORAN_HOB, 131);

        // 2. Build the main query, chaining all filters and eager loads before calling paginate()
        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aBdnCodeId)
            ->where('sequence_no', '114')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.application.PP_PPV_04_A.m4s4_hob.index', compact('applications'));

    }
    public function HOBreport($uuid)
    {
        // Pastikan permohonan wujud berdasarkan UUID yang diberi
        // $application = ppv04aVesselApplication::where('uuid', $uuid)->firstOrFail();
        $application = ppv04aVesselApplication::findOrFail($uuid);    
        
            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();

        

        // Wujudkan rekod mesyuarat_100_04a jika tiada dengan nilai lalai selamat
        $hobReport = ppv04aVesselHob::firstOrCreate(
            ['uuid' => $uuid],
            [
                'user_id' => $application->user_id,
                // Tetapan boolean yang mungkin tiada default dalam DB sedia ada
                'akuan_permohon' => 0,
                'akuan_pkej' => 0,
                'ulasan_hob' => 0,
                'ulasan_kcspt' => 0,
                'ulasan_ppl' => 0,
                'ulasan_kcpl' => 0,
                'ulasan_pkspt' => 0,
                'is_active' => 1,

                // Medan berkaitan HOB yang tidak wajib
                'lapor_100' => null,
                'Lapor_HOB' => null,
                'semakan_hob' => null,

                // Medan lain yang optional
                'ulasan_kcbio' => null,
                'akuan_kcbio' => null,
            ]
        );

        // Jika persetujuan pegawai belum dibuat, hanya beri peringatan tetapi benarkan paparan UI
        if (!$hobReport->akuan_pkej) {
            session()->flash('warning', 'Peringatan: Persetujuan pegawai belum dilengkapkan.');
        }

        return view('app.application.PP_PPV_04_A.laporanHOB', compact('application','logs', 'hobReport'));
    }

    public function submit1(Request $request)
    {
        $request->validate([
            'uuid' => ['required', 'string', Rule::exists(ppv04aVesselHob::TABLE, 'uuid')],
            'patuh_11' => 'required|string',
            'catat_11' => 'required|string',
            'patuh_12' => 'required|string',
            'catat_12' => 'required|string',
            'patuh_13' => 'required|string',
            'catat_13' => 'required|string',
            'patuh_14' => 'required|string',
            'catat_14' => 'required|string',
            'patuh_15' => 'required|string',
            'catat_15' => 'required|string',
            'patuh_16' => 'required|string',
            'catat_16' => 'required|string',
            'patuh_17' => 'required|string',
            'catat_17' => 'required|string',
            'patuh_18' => 'required|string',
            'catat_18' => 'required|string',
            'patuh_19' => 'required|string',
            'catat_19' => 'required|string',
            'patuh_110' => 'required|string',
            'catat_110' => 'required|string',
            'patuh_111' => 'required|string',
            'catat_111' => 'required|string',
            'patuh_112' => 'required|string',
            'catat_112' => 'required|string',
            'patuh_113' => 'required|string',
            'catat_113' => 'required|string',
        ]);
        $hobReport = ppv04aVesselHob::where('uuid', $request->uuid)->firstOrFail();
        $hobReport->loadMissing('application');
        $hobReport->patuh_11 = $request->patuh_11;
        $hobReport->catat_11 = $request->catat_11;
        $hobReport->patuh_12 = $request->patuh_12;
        $hobReport->catat_12 = $request->catat_12;
        $hobReport->patuh_13 = $request->patuh_13;
        $hobReport->catat_13 = $request->catat_13;
        $hobReport->patuh_14 = $request->patuh_14;
        $hobReport->catat_14 = $request->catat_14;
        $hobReport->patuh_15 = $request->patuh_15;
        $hobReport->catat_15 = $request->catat_15;
        $hobReport->patuh_16 = $request->patuh_16;
        $hobReport->catat_16 = $request->catat_16;
        $hobReport->patuh_17 = $request->patuh_17;
        $hobReport->catat_17 = $request->catat_17;
        $hobReport->patuh_18 = $request->patuh_18;
        $hobReport->catat_18 = $request->catat_18;
        $hobReport->patuh_19 = $request->patuh_19;
        $hobReport->catat_19 = $request->catat_19;
        $hobReport->patuh_110 = $request->patuh_110;
        $hobReport->catat_110 = $request->catat_110;
        $hobReport->patuh_111 = $request->patuh_111;
        $hobReport->catat_111 = $request->catat_111;
        $hobReport->patuh_112 = $request->patuh_112;
        $hobReport->catat_112 = $request->catat_112;
        $hobReport->patuh_113 = $request->patuh_113;
        $hobReport->catat_113 = $request->catat_113;
        $hobReport->save();

        

        return back()->with('success', 'Butiran enjin disimpan.');
    }

    public function submit2(Request $request)
    {
        $request->validate([
            'uuid' => ['required', 'string', Rule::exists(ppv04aVesselHob::TABLE, 'uuid')],
            'patuh_21' => 'required|string',
            'catat_21' => 'required|string',
            'patuh_22' => 'required|string',
            'catat_22' => 'required|string',
            'patuh_23' => 'required|string',
            'catat_23' => 'required|string',
            'patuh_24' => 'required|string',
            'catat_24' => 'required|string',
            'patuh_25' => 'required|string',
            'catat_25' => 'required|string',
            'patuh_26' => 'required|string',
            'catat_26' => 'required|string',
            'patuh_27' => 'required|string',
            'catat_27' => 'required|string',
            'patuh_28' => 'required|string',
            'catat_28' => 'required|string',
        ]);
        $hobReport = ppv04aVesselHob::where('uuid', $request->uuid)->firstOrFail();
        $hobReport->loadMissing('application');
        $hobReport->patuh_21 = $request->patuh_21;
        $hobReport->catat_21 = $request->catat_21;
        $hobReport->patuh_22 = $request->patuh_22;
        $hobReport->catat_22 = $request->catat_22;
        $hobReport->patuh_23 = $request->patuh_23;
        $hobReport->catat_23 = $request->catat_23;
        $hobReport->patuh_24 = $request->patuh_24;
        $hobReport->catat_24 = $request->catat_24;
        $hobReport->patuh_25 = $request->patuh_25;
        $hobReport->catat_25 = $request->catat_25;
        $hobReport->patuh_26 = $request->patuh_26;
        $hobReport->catat_26 = $request->catat_26;
        $hobReport->patuh_27 = $request->patuh_27;
        $hobReport->catat_27 = $request->catat_27;
        $hobReport->patuh_28 = $request->patuh_28;
        $hobReport->catat_28 = $request->catat_28;
        $hobReport->save();

        

        return back()->with('success', 'Butiran enjin disimpan.');
    }

    public function submit3(Request $request)
    {
        $action = $request->input('action', 'save');

        $validationRules = [
            'uuid' => ['required', 'string', Rule::exists(ppv04aVesselHob::TABLE, 'uuid')],
            'ulasan_kcbio' => [$action === 'submit' ? 'required' : 'nullable', 'string', 'max:255'],
            'akuan_kcbio' => $action === 'submit'
                ? ['accepted']
                : ['nullable', 'boolean'],
        ];

        $validated = $request->validate($validationRules);

        $hobReport = ppv04aVesselHob::where('uuid', $request->uuid)->firstOrFail();
        $hobReport->ulasan_kcbio = $validated['ulasan_kcbio'] ?? null;
        $hobReport->akuan_kcbio = $request->boolean('akuan_kcbio');
        $hobReport->save();

        // Preload the associated application so status updates can be applied reliably.
        $hobReport->loadMissing('application');

        $application = $this->resolveApplication($hobReport);

        if ($action === 'submit') {
            if (!$application) {
                Log::warning('Permohonan tidak ditemui untuk kemaskini status HOB.', [
                    'code' => '131',
                    'status' => self::STATUS_NAME_LAPORAN_HOB,
                    'hob_report_uuid' => $hobReport->uuid,
                ]);

                return back()->with('error', 'Permohonan tidak ditemui untuk dikemaskini.');
            }

            $status = CodeMaster::where('type', 'ppv04a-BDN')
                ->where('code', '131')
                ->first();

            if (!$status) {
                $status = $this->getCodeMasterStatus('131', self::STATUS_NAME_LAPORAN_HOB, 131);
            }

            if (!$status) {
                Log::error('Status Laporan HOB Disimpan tidak ditemui di CodeMaster.');

                return back()->with('error', 'Status Laporan HOB tidak wujud.');
            }

            ppv04aVesselLog::create([
                'application_id' => $application->id,
                'application_status_id' => $status->id,
                'remarks' => $hobReport->ulasan_kcbio,
                'sequence_no' => (string) $status->code,
                'created_by' => Auth::id(),
                'is_active' => 1,
            ]);

            $application->update([
                'application_status_id' => $status->id,
                'sequence_no' => (string) $status->code,
                'status' => $status->name,
                'updated_at' => now(),
            ]);

            return redirect()->route('permohonan-vesel.laporan-hob.index')
                ->with('success', 'Laporan HOB berjaya dihantar.');
        }

        return back()->with('success', 'Butiran perakuan pegawai disimpan.');
    }

    private function getCodeMasterStatus(string $code, string $name, int $order): ?CodeMaster
    {
        $status = CodeMaster::where('type', 'ppv04a-BDN')
            ->where('code', $code)
            ->first();

        if (!$status) {
            CodeMaster::seed('ppv04a-BDN', $code, $name, $name, $order);
            $status = CodeMaster::where('type', 'ppv04a-BDN')
                ->where('code', $code)
                ->first();
        }

        return $status;
    }

    private function resolveApplication(ppv04aVesselHob $hobReport): ?ppv04aVesselApplication
    {
        if ($hobReport->relationLoaded('application') && $hobReport->application) {
            return $hobReport->application;
        }

        if ($hobReport->application) {
            return $hobReport->application;
        }

        return ppv04aVesselApplication::find($hobReport->uuid);
    }

    private function updateApplicationStatus(?ppv04aVesselApplication $application, string $code, string $statusName, int $order, bool $force = false): void
    {
        if (!$application) {
            Log::warning('Permohonan tidak ditemui untuk kemaskini status HOB.', [
                'code' => $code,
                'status' => $statusName,
            ]);
            return;
        }

        if (!$force && $code !== '130') {
            $finalStatus = $this->getCodeMasterStatus('130', self::STATUS_NAME_PERMOHONAN_LULUS, 130);
            if ($finalStatus && $application->application_status_id === $finalStatus->id) {
                return;
            }
        }

        $status = $this->getCodeMasterStatus($code, $statusName, $order);

        if (!$status) {
            Log::warning('Status CodeMaster tidak ditemui untuk kemaskini HOB.', [
                'code' => $code,
                'name' => $statusName,
            ]);
            return;
        }

        if ($application->application_status_id === $status->id && $application->sequence_no === $code) {
            return;
        }

        $application->update([
            'application_status_id' => $status->id,
            'sequence_no' => $code,
            'status' => $statusName,
        ]);
    }

}
