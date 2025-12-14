<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\CodeMaster;
use App\Models\ShellsQuota;
use app\Models\User;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\DataTypes\Text;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pengesahan;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use SimpleSoftwareIO\QrCode\Generator;
use App\Mail\KeputusanLulusMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Audit;  // or the correct namespace of your Audit class
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Mail\PengesahanQrMail;
use App\Mail\PengesahanKebunMail;
use App\Http\Controllers\SuratController;




class PermohonanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $userId = auth()->id();

    $permohonans = DB::table('shells_quota')
        ->join('users', 'shells_quota.user_id', '=', 'users.id')
        ->leftJoin('permohonans', 'permohonans.user_id', '=', 'users.id')
        ->leftJoin('pengesahan', 'pengesahan.permohonan_id', '=', 'permohonans.id') // ✅ singular table if that's correct
        ->where('shells_quota.user_id', $userId)
        ->whereNotNull('shells_quota.ssd_kpn')
        ->orderBy('shells_quota.created_at', 'desc')
        ->select(
            'shells_quota.id as quota_id',
            'permohonans.id as permohonan_id',
            'permohonans.status_semakan',
            'permohonans.ulasan',
            'users.name as user_name',
            'permohonans.keputusan',
            'permohonans.ulasan_keputusan',
            'permohonans.jumlah_baki_kerang',
            'pengesahan.status_pengesahan_kebun' // ✅ Correct reference
        )
        ->get();

    return view('app.PP-PVP-04-D.index', compact('permohonans'));
}


public function createGunaBaki()
{
    $userId = auth()->id();

    // Fetch all user's permohonans with related pengesahan
    $permohonans = Permohonan::with('pengesahan')
        ->where('user_id', $userId)
        ->get();

    // Filter those with status_pengesahan_kebun == 'lulus'
    $filtered = $permohonans->filter(function ($item) {
        return optional($item->pengesahan)->status_pengesahan_kebun === 'lulus';
    });

    // Find latest permohonan by created_at descending (or fallback to id)
    $latestPermohonan = $filtered->sortByDesc('created_at')->first() ?? $filtered->sortByDesc('id')->first();

    // Get latest jumlah_baki_kerang, or default 0
    $latestBakiKerang = $latestPermohonan ? $latestPermohonan->jumlah_baki_kerang : 0;

    // Other existing data for view
    $form = null;
    $completed = false;
    $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
    $districts = CodeMaster::where('type', 'district')->orderBy('name')->get();
    $shellQuota = \App\Models\ShellsQuota::where('user_id', $userId)->first();
    $vesselNo = $shellQuota?->vessel_no ?? '';
    $sklLicenseNo = $shellQuota?->skl_license_no ?? '';
    $sklLicenseDate = $shellQuota?->skl_license_date;
    $sklExpiryDate = $shellQuota?->skl_expiry_date;
    $totalShell = $shellQuota ? $shellQuota->calculateTotalShell() : 0;
    $seeds_size = $shellQuota?->seeds_size ?? '';

    // Pass the latest baki, NOT the sum
    return view('app.PP-PVP-04-D.create-guna-baki', compact(
        'form',
        'completed',
        'states',
        'districts',
        'vesselNo',
        'sklLicenseNo',
        'sklLicenseDate',
        'sklExpiryDate',
        'totalShell',
        'seeds_size',
        'latestBakiKerang'  // <--- pass this variable
    ));
}


public function storeBakiKerang(Request $request)
{
    $validated = $request->validate([
        'kuantiti' => 'required|numeric|min:0.01',
        'state' => 'required|exists:code_masters,id',
        'daerah' => 'required|exists:code_masters,id',
        'totalShell' => 'required|numeric|min:0', // total shell used from form
    ]);

    // Get latest baki kerang from latest permohonan
    $latestPermohonan = \App\Models\Permohonan::where('user_id', auth()->user()->id)
        ->latest('created_at')
        ->first();

    if (!$latestPermohonan) {
        return redirect()->back()->withErrors(['error' => 'Permohonan pertama tidak dijumpai.']);
    }

    $bakiKerang = $latestPermohonan->jumlah_baki_kerang;

    // Validate if kuantiti exceeds baki kerang
    if ($validated['totalShell'] > $bakiKerang) {
        return redirect()->back()->withErrors(['error' => 'Jumlah melebihi Baki Kerang.']);
    }

    // Get Negeri & Daerah
    $state = CodeMaster::where('type', 'state')->find($validated['state']);
    $district = CodeMaster::where('type', 'district')->find($validated['daerah']);

    $stateName = $state ? $state->name : null;
    $districtName = $district ? $district->name : null;

    // Seed size from latest permohonan
    $seedSize = $latestPermohonan->saiz;

    // Total kuota kekal dari permohonan pertama
    $totalQuotaAvailable = $latestPermohonan->jumlah_baki_kerang;

    // Calculate baki selepas tolak permohonan kedua
    $bakiKerangSelepasMohon = max($bakiKerang - $validated['totalShell'], 0);

    // Simpan permohonan baru
    $permohonan = Permohonan::create([
        'user_id' => auth()->user()->id,
        'name' => auth()->user()->name,
        'saiz' => $seedSize,
        'kuantiti' => $validated['kuantiti'],
        'negeri' => $stateName,
        'daerah' => $districtName,
        'tarikh' => now(),
        'status_semakan' => "belum disemak",
        'ulasan' => null,
        'keputusan' => null,
        'jumlah_kuota' => $totalQuotaAvailable,
        'jumlah_baki_kerang' => $bakiKerangSelepasMohon,
    ]);

    Audit::log('permohonan', 'create', $permohonan->toArray());

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Permohonan berjaya dihantar menggunakan baki kerang.',
            'redirect_url' => route('application-kerang.form-kerang.index')
        ]);
    }

    return redirect()->route('application-kerang.form-kerang.index')
        ->with('success', 'Permohonan berjaya dihantar menggunakan baki kerang.');
}





public function create()
{
    $userId = auth()->user()->id;

    $form = Permohonan::where('user_id', $userId)->first();

    // ? Fix: get IDs for status codes '1' and '5'
    $canedit = CodeMaster::where('type', 'permohonan_status')
        ->whereIn('code', ['1', '5'])
        ->pluck('id')
        ->toArray();

    $completed = false;

    if ($form) {
        // If form status is NOT editable, redirect to "show" page (read-only)
        if (!in_array($form->status_id, $canedit)) {
            return redirect()->route('application-kerang.form-kerang.edit-mohon', $form->id);
        }
        // Else, form is editable
        $completed = false;
    }

    $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
    $districts = CodeMaster::where('type', 'district')->orderBy('name')->get();

    $shellQuota = \App\Models\ShellsQuota::where('user_id', $userId)->first();

    $vesselNo = $shellQuota?->vessel_no ?? '';
    $sklLicenseNo = $shellQuota?->skl_license_no ?? '';
    $sklLicenseDate = $shellQuota?->skl_license_date;
    $sklExpiryDate = $shellQuota?->skl_expiry_date;

    $totalShell = $shellQuota ? $shellQuota->calculateTotalShell() : 0;

    // ? Assign seeds_size from shellQuota if available
    $seeds_size = $shellQuota?->seeds_size ?? '';

    return view('app.PP-PVP-04-D.create', compact(
        'form',
        'completed',
        'states',
        'districts',
        'vesselNo',
        'sklLicenseNo',
        'sklLicenseDate',
        'sklExpiryDate',
        'totalShell',
        'seeds_size'
    ));
}


public function getDistricts(Request $request)
    {
        // Get the state_id from the query parameters
        $stateId = $request->input('state_id');

        // Fetch districts where 'parent_id' refers to the selected state
        $districts = CodeMaster::where('type', 'district')
            ->where('parent_id', $stateId) // 'parent_id' is assumed to relate to the state
            ->orderBy('name')
            ->get();

        return response()->json(['districts' => $districts]);

        
    }


    
  public function store(Request $request)
{
    $validated = $request->validate([
        'kuantiti' => 'required|numeric|min:1',
        'state' => 'required|exists:code_masters,id',
        'daerah' => 'required|exists:code_masters,id',
        'totalShell' => 'required|numeric|min:0', // total used shell
    ]);

    $shellQuota = \App\Models\ShellsQuota::where('user_id', auth()->user()->id)->first();
    if (!$shellQuota) {
        return redirect()->back()->withErrors(['error' => 'Maklumat Shell Quota tidak dijumpai.']);
    }

    $state = CodeMaster::where('type', 'state')->find($validated['state']);
    $stateName = $state ? $state->name : null;

    $district = CodeMaster::where('type', 'district')->find($validated['daerah']);
    $districtName = $district ? $district->name : null;

    $seedSize = $shellQuota->seeds_size;

    // Total quota assigned (e.g. 10000 kg)
    $totalQuotaAvailable = $shellQuota->calculateTotalShell() ?? 0;

    // Total usage sent from form (kuantiti * kgPerHektar)
    $totalUsed = $validated['totalShell'];

    // Calculate remaining quota (baki_kerang)
    $bakiKerang = max($totalQuotaAvailable - $totalUsed, 0);

    $permohonan = Permohonan::create([
        'user_id' => auth()->user()->id,
        'name' => auth()->user()->name,
        'saiz' => $seedSize,
        'kuantiti' => $validated['kuantiti'],
        'negeri' => $stateName,
        'daerah' => $districtName,
        'tarikh' => now(),
        'status_semakan' => "belum disemak",
        'ulasan' => null,
        'keputusan' => null,
        'jumlah_kuota' => $totalQuotaAvailable,    // total quota
        'jumlah_baki_kerang' => $bakiKerang,       // remaining quota
    ]);

    Audit::log('permohonan', 'create', $permohonan->toArray());

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Permohonan berjaya dihantar.',
            'redirect_url' => route('application-kerang.form-kerang.index')
        ]);
    }
}



public function downloadKeputusan($id)
{
    // Get permohonan with relationship
    $permohonan = Permohonan::with('pengesahan')->findOrFail($id);

    // Only allow download if keputusan is 'lulus' and semakan is 'lengkap'
    if ($permohonan->keputusan !== 'lulus' || $permohonan->status_semakan !== 'lengkap') {
        abort(403, 'Tidak dibenarkan muat turun.');
    }

    // Ensure pengesahan exists
    $pengesahan = $permohonan->pengesahan;
    if (!$pengesahan) {
        abort(404, 'Maklumat pengesahan tidak dijumpai.');
    }

    // Load PDF view
    $pdf = Pdf::loadView('pdf.keputusan-kerang', [
        'permohonan' => $permohonan,
        'pengesahan' => $pengesahan,
    ]);

    return $pdf->download('Surat_Keputusan_' . ($permohonan->name ?? 'tanpa_nama') . '.pdf');
}
    
public function edit(string $id)
{
    $permohonan = Permohonan::findOrFail($id);

    $canedit = CodeMaster::where('type', 'permohonan_status')
        ->whereIn('code', ['1', '5'])
        ->pluck('id')
        ->toArray();

    $completed = !in_array($permohonan->status_id, $canedit);

    $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
    $districts = CodeMaster::where('type', 'district')->orderBy('name')->get();

    $shellQuota = \App\Models\ShellsQuota::where('user_id', $permohonan->user_id)->first();

    $vesselNo = $shellQuota?->vessel_no ?? '';
    $sklLicenseNo = $shellQuota?->skl_license_no ?? '';
    $sklLicenseDate = $shellQuota?->skl_license_date;
    $sklExpiryDate = $shellQuota?->skl_expiry_date;

    $totalShell = $shellQuota?->calculateTotalShell() ?? 0;

    $jumlah_baki_kerang = (float) ($permohonan->jumlah_baki_kerang ?? $shellQuota?->jumlah_baki_kerang ?? 0);
    $jumlah_kuota = (float) ($shellQuota?->jumlah_kuota ?? 0);

    $jumlah_diambil = $jumlah_kuota - $jumlah_baki_kerang;
    if ($jumlah_diambil < 0) {
        $jumlah_diambil = 0;
    }

    $saiz = $permohonan->saiz;
    $kuantiti = $permohonan->kuantiti;
    $negeri = $permohonan->negeri;
    $daerah = $permohonan->daerah;

    $location = is_string($permohonan->location) ? json_decode($permohonan->location, true) : $permohonan->location;

    return view('app.PP-PVP-04-D.edit', compact(
        'permohonan',
        'completed',
        'states',
        'districts',
        'vesselNo',
        'sklLicenseNo',
        'sklLicenseDate',
        'sklExpiryDate',
        'totalShell',
        'saiz',
        'kuantiti',
        'negeri',
        'daerah',
        'location',
        'jumlah_kuota',
        'jumlah_baki_kerang',
        'jumlah_diambil'
    ));
}

public function updateSemakan(Request $request, $id)
{
    $permohonan = Permohonan::findOrFail($id);

    $validated = $request->validate([
        'status_semakan' => 'required|in:belum_disemak,lengkap,tidak_lengkap',
        'ulasan' => 'nullable|string|max:1000',
    ]);

    $permohonan->status_semakan = $validated['status_semakan'];
    $permohonan->ulasan = $validated['status_semakan'] === 'tidak_lengkap' ? $validated['ulasan'] : null;
    $permohonan->tarikh_disemak = now();
    $permohonan->save();

    return response()->json([
        'message' => 'Permohonan telah disemak',
        'redirect_url' => route('application-kerang.semakan-daerah-kebun.indexSemakan')
    ]);
}


public function editMohon($id)
{
    $permohonan = Permohonan::findOrFail($id);

    // Set completed flag based on status_id
    $canedit = CodeMaster::getSingleCodeMasterId('permohonan_status', ['1', '5']);
    $completed = !in_array($permohonan->status_id, $canedit);

    $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
    $districts = CodeMaster::where('type', 'district')->orderBy('name')->get();

    $shellQuota = \App\Models\ShellsQuota::where('user_id', auth()->user()->id)->first();

    $vesselNo = $shellQuota?->vessel_no ?? '';
    $sklLicenseNo = $shellQuota?->skl_license_no ?? '';
    $sklLicenseDate = $shellQuota?->skl_license_date;
    $sklExpiryDate = $shellQuota?->skl_expiry_date;

    $totalShell = $shellQuota?->calculateTotalShell() ?? 0;

    // Optional: Extract for easier usage in Blade
    $saiz = $permohonan->saiz;
    $kuantiti = $permohonan->kuantiti;
    $negeri = $permohonan->negeri;
    $daerah = $permohonan->daerah;

    

    return view('app.PP-PVP-04-D.edit-mohon', compact(
        'permohonan',
        'completed',
        'states',
        'districts',
        'vesselNo',
        'sklLicenseNo',
        'sklLicenseDate',
        'sklExpiryDate',
        'totalShell',
        'saiz',
        'kuantiti',
        'negeri',
        'daerah'
    ));
}


    public function update(Request $request, $id)
    {
        $permohonan = Permohonan::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'saiz' => 'required|string|max:255',
            'kuantiti' => 'required|numeric|min:1',
            'state' => 'required|string',
            'daerah' => 'required|string',
            'wilayah' => 'nullable|string',
        ]);

        // Get state name from id
        $state = CodeMaster::where('type', 'state')->find($request->state);
        $stateName = $state ? $state->name : null;

        // Get district name from id
        $district = CodeMaster::where('type', 'district')->find($request->daerah);
        $districtName = $district ? $district->name : null;

        $permohonan->update([
            'name' => $request->name,
            'saiz' => $request->saiz,
            'kuantiti' => $request->kuantiti,
            'negeri' => $stateName,
            'daerah' => $districtName,
            'wilayah' => $request->wilayah,
        ]);

        return redirect()->route('application-kerang.form-kerang.index')->with('success', 'Permohonan berjaya dikemaskini.');
    }

    public function destroy(string $id)
    {
        // Logic to delete permohonan
    }

public function indexSemakan()
{
    // Get only rows where status_semakan equals 'belum_disemak'
    $permohonan = \App\Models\Permohonan::where('status_semakan', 'belum disemak')->get();

    return view('app.PP-PVP-04-D.semakan-daerah-kebun', compact('permohonan'));
}


     public function IndexkeputusanDaerahKebun()
    {
        $permohonan = Permohonan::whereNull('keputusan')
            ->where('status_semakan', 'lengkap')
            ->get();

        return view('app.PP-PVP-04-D.keputusan-daerah-kebun', compact('permohonan'));
    }


public function indexpengesahanDaerahBenih()
{
    $permohonan = Permohonan::with('pengesahan')
        ->whereHas('pengesahan', function ($query) {
            $query->where('status_semakan', 'lengkap')
                  ->where('keputusan', 'lulus')
                  ->where(function ($q) {
                      $q->whereNull('status_pengesahan_benih')
                        ->orWhere('status_pengesahan_benih', '!=', 'lulus');
                  });
        })
        ->get();

    return view('app.PP-PVP-04-D.pengesahan-daerah-benih', compact('permohonan'));
}





public function editPengesahanDaerahBenih($id)
{
    $permohonan = Permohonan::findOrFail($id);

    $canedit = CodeMaster::where('type', 'permohonan_status')
        ->whereIn('code', ['1', '5'])
        ->pluck('id')
        ->toArray();
    $completed = !in_array($permohonan->status_id, $canedit);

    $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
    $districts = CodeMaster::where('type', 'district')->orderBy('name')->get();

    $shellQuota = \App\Models\ShellsQuota::where('user_id', $permohonan->user_id)->first();

    $vesselNo = $shellQuota?->vessel_no ?? '';
    $sklLicenseNo = $shellQuota?->skl_license_no ?? '';
    $sklLicenseDate = $shellQuota?->skl_license_date;
    $sklExpiryDate = $shellQuota?->skl_expiry_date;

    $totalShell = $shellQuota?->calculateTotalShell() ?? 0;

    $bakiKerang = (float) ($permohonan->jumlah_baki_kerang ?? $shellQuota?->jumlah_baki_kerang ?? 0);
    $jumlah_kuota = (float) ($shellQuota?->jumlah_kuota ?? 0);

    $jumlah_diambil = $jumlah_kuota - $bakiKerang;
    if ($jumlah_diambil < 0) {
        $jumlah_diambil = 0;
    }

    $saiz = $permohonan->saiz;
    $kuantiti = $permohonan->kuantiti;
    $negeri = $permohonan->negeri;
    $daerah = $permohonan->daerah;

    return view('app.PP-PVP-04-D.edit-pengesahan-daerah-benih', compact(
        'permohonan',
        'completed',
        'states',
        'districts',
        'vesselNo',
        'sklLicenseNo',
        'sklLicenseDate',
        'sklExpiryDate',
        'totalShell',
        'saiz',
        'kuantiti',
        'negeri',
        'daerah',
        'jumlah_kuota',
        'bakiKerang',
        'jumlah_diambil'
    ));
}




public function updatePengesahanDaerahBenih(Request $request, $id)
{
    // Validate input
    $request->validate([
        'no_pin' => 'required',
        'status_pengesahan_benih' => 'required',
        'tarikh_pergerakan_dari' => 'required|date',
        'tarikh_pergerakan_hingga' => 'required|date|after_or_equal:tarikh_pergerakan_dari',
        'jenis_kenderaan' => 'required|in:lori,kereta 4x4,van',
        'no_pendaftaran_kenderaan' => 'required|string|max:255',
    ]);

    $permohonan = Permohonan::findOrFail($id);
    $pengesahan = Pengesahan::firstOrNew(['permohonan_id' => $permohonan->id]);

    $pengesahan->no_pin = $request->no_pin;
    $pengesahan->status_pengesahan_benih = $request->status_pengesahan_benih;
    $pengesahan->tarikh_disemak = Carbon::now();
    $pengesahan->tarikh_pergerakan_dari = $request->tarikh_pergerakan_dari;
    $pengesahan->tarikh_pergerakan_hingga = $request->tarikh_pergerakan_hingga;
    $pengesahan->jenis_kenderaan = $request->jenis_kenderaan;
    $pengesahan->no_pendaftaran_kenderaan = $request->no_pendaftaran_kenderaan;

    $pengesahan->save();

    // Generate PDF from Blade view (surat.show)
    $pdf = Pdf::loadView('surat.show', [
        'permohonan' => $permohonan,
        'pengesahan' => $pengesahan,
    ]);

    $pdfContent = $pdf->output();
    $pdfContentBase64 = base64_encode($pdfContent);

    Mail::to($permohonan->user->email)
        ->queue(new PengesahanQrMail($permohonan, null, $pdfContentBase64));

    return redirect()->route('application-kerang.pengesahan-daerah-benih.indexpengesahanDaerahBenih')
        ->with('success', 'Pengesahan berjaya disimpan dan surat telah dihantar ke email.');
}
public function verifyPin(Request $request)
{
    $request->validate([
        'no_pin' => 'required|string',
    ]);

    $pin = $request->no_pin;

    try {
        $validPin = DB::table('pengesahan')->where('no_pin', $pin)->exists();
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ], 500);
    }

    if ($validPin) {
        return response()->json(['status' => 'valid']);
    } else {
        return response()->json(['status' => 'invalid']);
    }
}

public function downloadSuratButiranBenih($id)
{
    $permohonan = Permohonan::with('pengesahan')->findOrFail($id);
    $pdf = Pdf::loadView('pdf.surat-butiran-benih', compact('permohonan'));
    return $pdf->download('surat-butiran-pembelian-benih.pdf');
}


  public function indexPengesahanDaerahKebun()
{
    $permohonans = Permohonan::where('status_semakan', 'lengkap')
        ->where('keputusan', 'lulus')
        ->whereDoesntHave('pengesahan', function ($query) {
            $query->where('status_pengesahan_kebun', 'lulus');
        })
        ->with('pengesahan')
        ->get();

    return view('app.PP-PVP-04-D.pengesahan-daerah-kebun', compact('permohonans'));
}


public function editPengesahanDaerahKebun($id)
{
    $permohonan = Permohonan::with('pengesahan')->findOrFail($id);

    $canedit = CodeMaster::where('type', 'permohonan_status')
        ->whereIn('code', ['1', '5'])
        ->pluck('id')
        ->toArray();
    $completed = !in_array($permohonan->status_id, $canedit);

    $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
    $districts = CodeMaster::where('type', 'district')->orderBy('name')->get();

    $shellQuota = \App\Models\ShellsQuota::where('user_id', $permohonan->user_id)->first();

    $vesselNo = $shellQuota?->vessel_no ?? '';
    $sklLicenseNo = $shellQuota?->skl_license_no ?? '';
    $sklLicenseDate = $shellQuota?->skl_license_date;
    $sklExpiryDate = $shellQuota?->skl_expiry_date;

    $totalShell = $shellQuota?->calculateTotalShell() ?? 0;

    $bakiKerang = (float) ($permohonan->jumlah_baki_kerang ?? $shellQuota?->jumlah_baki_kerang ?? 0);
    $jumlah_kuota = (float) ($shellQuota?->jumlah_kuota ?? 0);

    $jumlah_diambil = $jumlah_kuota - $bakiKerang;
    if ($jumlah_diambil < 0) {
        $jumlah_diambil = 0;
    }

    $saiz = $permohonan->saiz;
    $kuantiti = $permohonan->kuantiti;
    $negeri = $permohonan->negeri;
    $daerah = $permohonan->daerah;

    $noPendaftaranKenderaan = $permohonan->pengesahan->no_pendaftaran_kenderaan ?? '';

    return view('app.PP-PVP-04-D.edit-pengesahan-kebun', compact(
        'permohonan',
        'completed',
        'states',
        'districts',
        'vesselNo',
        'sklLicenseNo',
        'sklLicenseDate',
        'sklExpiryDate',
        'totalShell',
        'saiz',
        'kuantiti',
        'negeri',
        'daerah',
        'jumlah_kuota',
        'bakiKerang',
        'jumlah_diambil',
        'noPendaftaranKenderaan'
    ));
}
public function updatePengesahanDaerahKebun(Request $request, $id)
{
    $request->validate([
        'no_pin' => 'required|string',
        'status_pengesahan_kebun' => 'required|string',
    ]);

    $permohonan = Permohonan::findOrFail($id);

    $pengesahan = Pengesahan::firstOrNew(['permohonan_id' => $permohonan->id]);
    $pengesahan->no_pin = $request->no_pin;
    $pengesahan->status_pengesahan_kebun = $request->status_pengesahan_kebun;
    $pengesahan->tarikh_pengesahan_kebun = now();
    $pengesahan->save();

    if ($pengesahan->status_pengesahan_kebun === 'lulus') {
        Mail::to($permohonan->user->email)
            ->queue(new PengesahanKebunMail($permohonan, $pengesahan));
    }

    return redirect()->route('application-kerang.pengesahan-daerah-kebun.indexPengesahanDaerahKebun')
        ->with('success', 'Pengesahan Kebun berjaya disimpan.');
}


public function verifyPinPengesahan(Request $request)
{
    $request->validate([
        'no_pin' => 'required|string',
    ]);

    try {
        $validPin = DB::table('pengesahan')->where('no_pin', $request->no_pin)->exists();
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ], 500);
    }

    return response()->json(['status' => $validPin ? 'valid' : 'invalid']);
}

public function downloadSuratPemindahan($id)
{
    $permohonan = Permohonan::with('pengesahan')->findOrFail($id);

    if (($permohonan->pengesahan->status_pengesahan_kebun ?? null) !== 'lulus') {
        abort(403, 'Surat hanya boleh dimuat turun apabila status disahkan lulus.');
    }

    $pengesahan = $permohonan->pengesahan;

    $pdf = PDF::loadView('pdf.surat_pemindahan', compact('permohonan', 'pengesahan'))
        ->setPaper('a4', 'portrait');

    return $pdf->download('Surat_Pemindahan_Benih_Kerang_' . $permohonan->id . '.pdf');
}

public function EditKeputusan($id)
{
    $permohonan = Permohonan::findOrFail($id);

    $canedit = CodeMaster::where('type', 'permohonan_status')
        ->whereIn('code', ['1', '5'])
        ->pluck('id')
        ->toArray();

    $completed = !in_array($permohonan->status_id, $canedit);

    $states = CodeMaster::where('type', 'state')->orderBy('name')->get();
    $districts = CodeMaster::where('type', 'district')->orderBy('name')->get();

    $shellQuota = \App\Models\ShellsQuota::where('user_id', $permohonan->user_id)->first();

    $vesselNo = $shellQuota?->vessel_no ?? '';
    $sklLicenseNo = $shellQuota?->skl_license_no ?? '';
    $sklLicenseDate = $shellQuota?->skl_license_date;
    $sklExpiryDate = $shellQuota?->skl_expiry_date;

    $totalShell = $shellQuota?->calculateTotalShell() ?? 0;

    $jumlah_baki_kerang = (float) ($permohonan->jumlah_baki_kerang ?? $shellQuota?->jumlah_baki_kerang ?? 0);
    $jumlah_kuota = (float) ($shellQuota?->jumlah_kuota ?? 0);

    $jumlah_diambil = $jumlah_kuota - $jumlah_baki_kerang;
    if ($jumlah_diambil < 0) {
        $jumlah_diambil = 0;
    }

    $saiz = $permohonan->saiz;
    $kuantiti = $permohonan->kuantiti;
    $negeri = $permohonan->negeri;
    $daerah = $permohonan->daerah;

    $location = is_string($permohonan->location) ? json_decode($permohonan->location, true) : $permohonan->location;

    return view('app.PP-PVP-04-D.edit-keputusan-form', compact(
        'permohonan',
        'completed',
        'states',
        'districts',
        'vesselNo',
        'sklLicenseNo',
        'sklLicenseDate',
        'sklExpiryDate',
        'totalShell',
        'saiz',
        'kuantiti',
        'negeri',
        'daerah',
        'location',
        'jumlah_kuota',
        'jumlah_baki_kerang',
        'jumlah_diambil'
    ));
}



public function UpdateKeputusan(Request $request, $id)
{
    $permohonan = Permohonan::with(['user', 'pengesahan'])->findOrFail($id);

    // Validation
    $validated = $request->validate([
        'keputusan' => 'required|in:lulus,tidak lulus',
        'ulasan_keputusan' => $request->input('keputusan') === 'lulus' 
            ? 'required|string|max:1000' 
            : 'nullable|string|max:1000',
    ]);

    $permohonan->keputusan = $validated['keputusan'];
    $permohonan->ulasan_keputusan = $validated['ulasan_keputusan'] ?? null;
    $permohonan->tarikh_diputuskan = now()->toDateString();
    $permohonan->save();

    if ($permohonan->keputusan === 'lulus' && $permohonan->status_semakan === 'lengkap') {
        if (!$permohonan->pengesahan) {
            $permohonan->pengesahan()->create([
                'no_pin' => str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT),
                'no_rujukan' => 'RUJ-' . strtoupper(Str::random(10)),
            ]);
            $permohonan->refresh();
        }

        $data = [
           'applicant_name' => $permohonan->user->name ?? '-',
            'no_rujukan' => $permohonan->pengesahan->no_rujukan,
            'application_type' => 'Lesen Membeli Benih Kerang',
            'pin_number' => $permohonan->pengesahan->no_pin,
            'office_address' => 'Pejabat Perikanan Negeri/Daerah',
            'ulasan' => $permohonan->ulasan_keputusan,
            'daerah' => $permohonan->daerah,
            'saiz' => $permohonan->saiz,
            'kuantiti' => $permohonan->kuantiti,
            'tarikh_diputuskan' => $permohonan->tarikh_diputuskan,
        ];

        Mail::to($permohonan->user->email)->queue(new KeputusanLulusMail($data));
    }

    $redirectUrl = route('application-kerang.keputusan-daerah-kebun.IndexkeputusanDaerahKebun');

    if ($request->ajax()) {
        return response()->json([
            'status' => 'success',
            'message' => 'Keputusan berjaya dikemaskini.',
            'redirect_url' => $redirectUrl,
        ]);
    }

    return redirect()->route('application-kerang.keputusan-daerah-kebun.IndexkeputusanDaerahKebun')
        ->with('success', 'Keputusan berjaya dikemaskini.');
}


}
