<?php

namespace App\Http\Controllers;

use App\Models\CodeMaster;
use App\Models\ShellsQuota;
use App\Models\ShellsQuotaHistory;
use App\Models\Systems\AuditLog;
use App\Models\Vessel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Audit;  

class ShellQuotaController extends Controller
{
    public function formlist()
    {
        $form = ShellsQuota::with('user')
            ->where('user_id', auth()->user()->id)
            ->sortable()
            ->paginate(10)
            ->through(function ($item) {
                $item->url = route('shellquota.formview', ['id' => $item->id]);
                return $item;
            });

        return view('app.shellquota.list', [
            'form' => $form,
        ]);
    }

    public function form()
{
    $form = ShellsQuota::where('user_id', auth()->user()->id)->first();

   $canedit = [
    CodeMaster::getSingleCodeMasterId('shell_quota_status', '1'),
    CodeMaster::getSingleCodeMasterId('shell_quota_status', '5'),
];
    $completed = false;

    if ($form && in_array($form->status_id, $canedit)) {
        $completed = false;
    }

    // Get active vessels
    $vessels = Vessel::where('is_active', 1)->orderBy('vessel_no')->get();

    return view('app.shellquota.form', [
        'form' => $form,
        'completed' => $completed,
        'vessels' => $vessels, // pass to view
    ]);
}


    public function saveform(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable',
            'vessel' => 'required',
            'nomborlesen' => 'required|string',
            'tarikhlesen' => 'required|date_format:d/m/Y',
            'tariktamat' => 'required|date_format:d/m/Y|after:today',
            'lesentol' => 'required|string',
            'saizbenih' => 'required|numeric|min:4|max:10',
            'salinanlesen' => 'nullable|file|required_if:id,null|mimes:pdf,jpg,png',
            'longitud' => 'nullable|array',
            'longitud.*' => 'nullable|string',
            'latitud' => 'nullable|array',
            'latitud.*' => 'nullable|string',
            'keluasan' => 'nullable',
            'perakuan' => 'nullable',
        ], [
            'vessel.required' => 'No. vesel wajib diisi.',
            'nomborlesen.required' => 'Nombor lesen wajib diisi.',
            'tarikhlesen.required' => 'Tarikh lesen wajib diisi.',
            'tarikhlesen.date_format' => 'Format tarikh lesen tidak sah. (cth: 01/01/2024)',
            'tariktamat.required' => 'Tarikh tamat lesen wajib diisi.',
            'tariktamat.date_format' => 'Format tarikh tamat tidak sah. (cth: 01/01/2024)',
            'tariktamat.after' => 'Tarikh tamat lesen tamat tempoh',
            'lesentol.required' => 'No. lesen TOL wajib diisi.',
            'saizbenih.required' => 'Saiz benih wajib diisi.',
            'saizbenih.numeric' => 'Saiz benih mesti dalam nombor.',
            'saizbenih.min' => 'Saiz benih minimum adalah 4mm.',
            'saizbenih.max' => 'Saiz benih maksimum adalah 10mm.',
            'salinanlesen.required_if' => 'Salinan lesen wajib dimuat naik.',
            'salinanlesen.mimes' => 'Salinan lesen mesti dalam format PDF, JPG, atau PNG.',
        ]);

        $completed = false;

        if ($request->hasFile('salinanlesen')) {
            $file = $request->file('salinanlesen');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('skl_shells_quota', $fileName, 'public');
            $validated['salinanlesen'] = $fileName;
        } else {
            $validated['salinanlesen'] = null;
        }

        $location = [];
        $longitudes = $validated['longitud'] ?? [];
        $latitudes = $validated['latitud'] ?? [];

        foreach ($longitudes as $index => $longitude) {
            if (!is_null($longitude) || !empty($latitudes[$index] ?? null)) {
                $location[] = [
                    'longitude' => $longitude,
                    'latitude' => $latitudes[$index] ?? null,
                ];
            }
        }

        $dataToUpdate = [
            'vessel_no' => $validated['vessel'],
            'user_id' => auth()->user()->id,
            'skl_license_no' => $validated['nomborlesen'],
            'skl_license_date' => Carbon::createFromFormat('d/m/Y', $validated['tarikhlesen'])->format('Y-m-d'),
            'skl_expiry_date' => Carbon::createFromFormat('d/m/Y', $validated['tariktamat'])->format('Y-m-d'),
            'license_tol' => $validated['lesentol'],
            'seeds_size' => $validated['saizbenih'],
            'status_id' => CodeMaster::getSingleCodeMasterId('shell_quota_status', '1'),
            'created_by' => auth()->user()->id,
            'location' => $location,
            'land_area' => $validated['keluasan'],
        ];

        if (!empty($validated['salinanlesen'])) {
            $dataToUpdate['license_file'] = $validated['salinanlesen'];
        }

        if (!empty($validated['perakuan'])) {
            $dataToUpdate['acknowledgment'] = $validated['perakuan'];
        }
       
        if($request->input('actionType') == 'submit'){
            $dataToUpdate['status_id'] = CodeMaster::getSingleCodeMasterId('shell_quota_status', '2');
            $completed = true;
        }

        $record = ShellsQuota::updateOrCreate(
            ['id' => $validated['id']],
            $dataToUpdate
        );

        if (empty($record->ref_no)) {
            $record->ref_no = 'KK-' . date('Y') . '-' . auth()->user()->username . '-' .
                ShellsQuota::where('user_id', auth()->user()->id)->count();
            $record->save();
        }

        if ($validated['id'] == null) {
            ShellsQuotaHistory::create([
                'shells_quota_id' => $record->id,
                'status_id' => $record->status_id,
                'review' => "-",
                'created_by' => auth()->user()->id,
            ]);
            Audit::log('shells_quota', 'create', $dataToUpdate);
        } else {
            Audit::log('shells_quota', 'update', $dataToUpdate);
        }

        if($request->input('actionType') == 'submit'){
             ShellsQuotaHistory::create([
                    'shells_quota_id' => $record->id,
                    'status_id' => $record->status_id,
                    'review' => "-",
                    'created_by' => auth()->user()->id,
                ]);
        }

        return response()->json([
            'success' => true,
            'id' => $record->id,
            'completed' => $completed,
        ]);
    }

    public function formview($id)
    {
        $form = ShellsQuota::with('user', 'status', 'history')
            ->where('user_id', auth()->user()->id)
            ->findOrFail($id);

        return view('app.shellquota.formview', [
            'form' => $form,
        ]);
    }
}
