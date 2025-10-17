<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;

class SuratController extends Controller
{
    public function show($id)
    {
        $permohonan = Permohonan::with('pengesahan')->findOrFail($id);

        if ($permohonan->keputusan !== 'lulus') {
            abort(403, 'Surat hanya tersedia untuk permohonan yang diluluskan.');
        }

        if (!$permohonan->pengesahan) {
            abort(404, 'Maklumat pengesahan tidak dijumpai.');
        }

        return view('surat.show', [
            'permohonan' => $permohonan,
            'pengesahan' => $permohonan->pengesahan,
        ]);
    }
}

