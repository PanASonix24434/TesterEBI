<?php

namespace App\Http\Controllers;

use App\Models\CodeMaster;
use App\Models\CulturedShell;
use App\Models\CulturedShellHistory;
use App\Models\ShellsQuota;
use App\Models\Vessel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Audit;

class CulturedController extends Controller
{
    public function formlist()
{
    $form = CulturedShell::with('user')
        ->where('created_by', auth()->user()->id)
        ->latest()
        ->get()
        ->map(function ($item) {
            $item->url = route('culture.formview', ['id' => $item->id]);

            // Check expiry
            $item->is_expired = $item->skl_expiry_date && \Carbon\Carbon::parse($item->skl_expiry_date)->isPast();

            return $item;
        });

    // Check if user has already reapplied (any application not expired or still in process)
    $alreadyApplied = $form->where('is_expired', false)->isNotEmpty();

    $data = [
        'form' => $form,
        'alreadyApplied' => $alreadyApplied,
    ];

    return view('app.cultured.list', $data);
}

    public function form()
    {
        $form = CulturedShell::where('created_by', auth()->user()->id)->first();

        $canedit = $this->getCulturedStatus(["USER_DRAF", "FA_TIDAK_LENGKAP"]);

        $status_id = $form?->status_id;

        $completed = !(is_null($status_id) || in_array($status_id, $canedit));

        $vessels = Vessel::where('is_active', 1)->orderBy('vessel_no')->get();

        if ($vessels->isEmpty()) {
            return back()->with('error', 'Info Vessel Tidak Ditemui. Sila Lakukan Pendaftaran Vesel Terlebih Dahulu.');
        }

        $data = [
            'form' => $form,
            'completed' => $completed,
            'vessels' => $vessels,
        ];

        return view('app.cultured.form', $data);
    }

    public function saveform(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable',
            'vessel' => 'required',
            'shell_type' => 'required',
            'item_type' => 'required|string',
            'kawasan_pendaratan' => 'required|string',
            'nomborlesen' => 'required|string',
            'tarikhlesen' => 'required|date_format:d/m/Y',
            'tariktamat' => 'required|date_format:d/m/Y',
            'lesentol' => 'required|string',
            'salinanlesen' => 'nullable|file|required_if:id,null|mimes:pdf,jpg,png',
            'longitud' => 'nullable|array',
            'longitud.*' => 'nullable|string',
            'latitud' => 'nullable|array',
            'latitud.*' => 'nullable|string',
            'keluasan' => 'nullable',
            'perakuan' => 'nullable',
        ], [
            'vessel.required' => 'Sila pilih vesel.',
            'shell_type.required' => 'Sila pilih jenis kerang.',
            'item_type.required' => 'Sila pilih jenis Peralatan.',
            'nomborlesen.required' => 'Sila masukkan nombor lesen.',
            'tarikhlesen.required' => 'Sila masukkan tarikh lesen.',
            'kawasan_pendaratan.required' => "Sila Masukkan Kawasan Pendaratan Kerang.",
            'tarikhlesen.date_format' => 'Format tarikh lesen tidak sah. (cth: 01/01/2024)',
            'tariktamat.required' => 'Sila masukkan tarikh tamat lesen.',
            'tariktamat.date_format' => 'Format tarikh tamat tidak sah. (cth: 01/01/2024)',
            'lesentol.required' => 'Sila masukkan nombor lesen TOL.',
            'salinanlesen.required_if' => 'Sila muat naik salinan lesen.',
            'salinanlesen.file' => 'Salinan lesen mesti fail.',
            'salinanlesen.mimes' => 'Salinan lesen mesti dalam format PDF, JPG, atau PNG.',
        ]);

        $completed = false;

        if ($request->hasFile('salinanlesen')) {
            $file = $request->file('salinanlesen');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('skl_cultured_shells', $fileName, 'public');
            $validated['salinanlesen'] = $fileName;
        } else {
            $validated['salinanlesen'] = null;
        }

        $longitudes = $validated['longitud'] ?? [];
        $latitudes = $validated['latitud'] ?? [];
        $location = [];

        foreach ($longitudes as $index => $longitude) {
            $location[$index] = [
                'longitude' => $longitude,
                'latitude' => $latitudes[$index] ?? null,
            ];
        }

        $dataToUpdate = [
            'vessel_no' => $validated['vessel'],
            'shell_type' => $validated['shell_type'],
            'item_type' => $validated['item_type'],
            'skl_license_no' => $validated['nomborlesen'],
            'skl_license_date' => Carbon::createFromFormat('d/m/Y', $validated['tarikhlesen'])->format('Y-m-d'),
            'skl_expiry_date' => Carbon::createFromFormat('d/m/Y', $validated['tariktamat'])->format('Y-m-d'),
            'license_tol' => $validated['lesentol'],
            'status_id' => CodeMaster::getSingleCodeMasterId('cultured_application', 'USER_DRAF'),
            'created_by' => auth()->user()->id,
            'location' => $location,
            'land_area' => $validated['keluasan'],
            'kawasan_pendaratan' => $validated['kawasan_pendaratan'],
        ];

        if (!empty($validated['salinanlesen'])) {
            $dataToUpdate['license_file'] = $validated['salinanlesen'];
        }

        if (!empty($validated['perakuan'])) {
            $dataToUpdate['acknowledgment'] = $validated['perakuan'];
        }

        if ($request->input('actionType') == "submit") {
            $dataToUpdate['status_id'] = $this->getCulturedStatus('USER_HANTAR');
            $completed = true;
        }

        $record = CulturedShell::updateOrCreate(
            ['id' => $validated['id']],
            $dataToUpdate
        );

        if (empty($record->ref_no)) {
            $record->ref_no = 'PKK-' . date('Y') . '-' . auth()->user()->username . '-' . ShellsQuota::where('user_id', auth()->user()->id)->count();
            $record->save();
        }

        if ($request->input('actionType') == "submit") {
            CulturedShellHistory::create([
                'cultured_shells_id' => $record->id,
                'status_id' => $record->status_id,
                'review' => "-",
                'created_by' => auth()->user()->id,
            ]);
        }

        if ($validated['id'] == null) {
            CulturedShellHistory::create([
                'cultured_shells_id' => $record->id,
                'status_id' => $record->status_id,
                'review' => "-",
                'created_by' => auth()->user()->id,
            ]);

            Audit::log('cultured_application', 'create', $dataToUpdate);
        } else {
            Audit::log('cultured_application', 'update', $dataToUpdate);
        }

        return response()->json([
            'success' => true,
            'id' => $record->id,
            'completed' => $completed
        ]);
    }

    public function formview($id)
    {
        $form = CulturedShell::where('id', $id)
            ->where('created_by', auth()->user()->id)
            ->with('user', 'status', 'history', 'vessel')
            ->firstOrFail();

        $data = [
            'form' => $form,
        ];

        return view('app.cultured.formview', $data);
    }

   protected function getCulturedStatus($code)
{
    if (is_array($code)) {
        // If array passed, map each code to its ID and return array of IDs
        return collect($code)->map(fn($c) => CodeMaster::getSingleCodeMasterId('cultured_application', $c))->toArray();
    }
    return CodeMaster::getSingleCodeMasterId('cultured_application', $code);
}
}
