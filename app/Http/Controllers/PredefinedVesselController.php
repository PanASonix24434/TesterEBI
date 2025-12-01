<?php

namespace App\Http\Controllers;

use App\Models\VesselIkan;
use App\Models\PredefinedVessel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class PredefinedVesselController extends Controller
{
    public function index()
    {
        // For sale numbers: pull from predefined_vessels table
        $vessels = PredefinedVessel::query()
            ->orderBy('vessel_no')
            ->get(['id','vessel_no','negeri','is_active']);

        return view('app.vessel.predefined_vessels.index', compact('vessels'));
    }

    public function create()
    {
        return view('app.vessel.predefined_vessels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'negeri' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1|max:1000',
        ]);

        $state = $validated['negeri'];
        $qty = (int) $validated['quantity'];

        // Negeri to abbreviation mapping (adjust as needed)
        $abbrMap = [
            'Johor' => 'JHR',
            'Kedah' => 'KDH',
            'Kelantan' => 'KTN',
            'Melaka' => 'MLK',
            'Negeri Sembilan' => 'NSN',
            'Pahang' => 'PHG',
            'Perak' => 'PRK',
            'Perlis' => 'PLS',
            'Pulau Pinang' => 'PNG',
            'Sabah' => 'SBH',
            'Sarawak' => 'SWK',
            'Selangor' => 'SGR',
            'Terengganu' => 'TGG',
            'W.P. Kuala Lumpur' => 'WPKL',
            'W.P. Labuan' => 'WPL',
            'W.P. Putrajaya' => 'WPP',
        ];

        $prefix = $abbrMap[$state] ?? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $state), 0, 3));

        // Determine the current max running number for this negeri/prefix
        $last = PredefinedVessel::where('negeri', $state)
            ->where('vessel_no', 'like', $prefix . '-%')
            ->orderBy('vessel_no', 'desc')
            ->first();

        $current = 0;
        if ($last) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '-(\d{5})$/', $last->vessel_no, $m)) {
                $current = (int) $m[1];
            }
        }

        $created = 0;
        $attempts = 0;
        $maxAttempts = max(50, $qty * 20); // generous cap to avoid infinite loop
        while ($created < $qty && $attempts < $maxAttempts) {
            $attempts++;
            $current++;
            $num = str_pad((string) $current, 5, '0', STR_PAD_LEFT);
            $vesselNo = $prefix . '-' . $num;

            try {
                // Fast path: try insert, let DB enforce uniqueness
                PredefinedVessel::create([
                    'vessel_no' => $vesselNo,
                    'negeri' => $state,
                    'is_active' => true,
                ]);
                $created++;
            } catch (QueryException $e) {
                // Duplicate key -> another process created it; continue to next number
                // 23000 is SQLSTATE for integrity constraint violation
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                continue;
            }
        }

        return redirect()->route('vessel.predefined-vessels.index')
            ->with('success', $created . ' nombor vesel dijana untuk ' . $state . '.');
    }

    public function deactivate($id)
    {
        $vessel = PredefinedVessel::findOrFail($id);
        $vessel->is_active = false;
        $vessel->save();
        return redirect()->route('vessel.predefined-vessels.index')->with('success', 'Vessel deactivated.');
    }

    public function destroy($id)
    {
        $vessel = PredefinedVessel::findOrFail($id);
        $vessel->delete();
        return redirect()->route('vessel.predefined-vessels.index')->with('success', 'Vessel deleted.');
    }
}


