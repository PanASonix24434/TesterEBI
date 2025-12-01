<?php

namespace App\Http\Controllers;

use App\Models\VesselLpiReport;
use App\Models\VesselChangeApp;
use App\Models\VesselDiscard;
use Illuminate\Http\Request;

class VesselLpiReportController extends Controller
{
    public function store(Request $request, $vesselChangeAppId)
    {
        // dd($request->all());
        // $validated = $request->validate([
        //     // Add validation rules as needed
        // ]);
        $data = $request->except(['_token']);
        // Handle file uploads
        foreach ([
            'borang_kehadiran',
            'gambar_sisi_kiri', 'gambar_keseluruhan', 'gambar_sisi_kanan', 'gambar_hadapan', 'gambar_belakang',
            'gambar_enjin', 'gambar_no_enjin', 'gambar_pev', 'gambar_turbo', 'gambar_generator',
            'gambar_alat_keselamatan', 'gambar_mtu', 'gambar_ais', 'gambar_qr_code',
        ] as $fileField) {
            if ($request->hasFile($fileField)) {
                $data[$fileField] = $request->file($fileField)->store('vessel_lpi_reports', 'public');
            }
        }
        $data['vessel_change_app_id'] = $vesselChangeAppId;
        VesselLpiReport::create($data);
        // if hantar action, update workflow step
        if ($request->input('action') === 'hantar') {
            $app = VesselChangeApp::find($vesselChangeAppId);
            if ($app) {
                $app->workflow_step = 'review_lpi';
                $app->save();
            }
        }
        return redirect()->back()->with('success', 'Laporan LPI berjaya disimpan.');
    }

    public function storeForDiscard(Request $request, $vesselDiscardId)
    {
        $data = $request->except(['_token']);
        foreach ([
            'borang_kehadiran',
            'gambar_sisi_kiri', 'gambar_keseluruhan', 'gambar_sisi_kanan', 'gambar_hadapan', 'gambar_belakang',
            'gambar_enjin', 'gambar_no_enjin', 'gambar_pev', 'gambar_turbo', 'gambar_generator',
            'gambar_alat_keselamatan', 'gambar_mtu', 'gambar_ais', 'gambar_qr_code',
        ] as $fileField) {
            if ($request->hasFile($fileField)) {
                $data[$fileField] = $request->file($fileField)->store('vessel_lpi_reports', 'public');
            }
        }
        $data['vessel_discard_id'] = $vesselDiscardId;
        $report = VesselLpiReport::create($data);

        if ($request->input('action') === 'hantar') {
            $app = VesselDiscard::find($vesselDiscardId);
            if ($app) {
                $app->workflow_step = 'review_lpi';
                $app->save();
            }
        }

        return redirect()->back()->with('success', 'Laporan LPI (Pelupusan) berjaya disimpan.');
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $report = VesselLpiReport::findOrFail($id);
        // $validated = $request->validate([
        //     // Add validation rules as needed
        // ]);
        $data = $request->except(['_token', '_method']);
        foreach ([
            'borang_kehadiran',
            'gambar_sisi_kiri', 'gambar_keseluruhan', 'gambar_sisi_kanan', 'gambar_hadapan', 'gambar_belakang',
            'gambar_enjin', 'gambar_no_enjin', 'gambar_pev', 'gambar_turbo', 'gambar_generator',
            'gambar_alat_keselamatan', 'gambar_mtu', 'gambar_ais', 'gambar_qr_code',
        ] as $fileField) {
            if ($request->hasFile($fileField)) {
                $data[$fileField] = $request->file($fileField)->store('vessel_lpi_reports', 'public');
            }
        }
        $report->update($data);
        // in update method after $report->update($data);
        if ($request->input('action') === 'hantar') {
            $app = $report->vesselChangeApp;
            if ($app) {
                $app->workflow_step = 'review_lpi';
                $app->save();
            }
        }
        return redirect()->back()->with('success', 'Laporan LPI berjaya dikemaskini.');
    }
} 