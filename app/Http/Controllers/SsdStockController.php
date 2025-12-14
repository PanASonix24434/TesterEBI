<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
<<<<<<< HEAD
use App\Models\Ssd;
=======
use App\Models\FishType;
use App\Models\StatusStock;
>>>>>>> testerebi/pali_MS04&MS05_2

class SsdStockController extends Controller
{
    /**
<<<<<<< HEAD
     * Display the SSD stock application form.
     */
    public function index()
    {
        return view('app.ssd_stock.permohonan');
    }

    /**
     * Display SSD inventory.
     */
    public function inventory()
    {
        $ssds = Ssd::with(['createdByUser', 'updatedByUser'])->get();
        return view('app.ssd_stock.inventory', compact('ssds'));
    }

    /**
     * Display SSD stock requests.
     */
    public function request()
    {
        return view('app.ssd_stock.request');
    }

    /**
     * Display key-in SSD form.
     */
    public function keyIn()
    {
        return view('app.ssd_stock.key_in');
    }

    /**
     * Display key-out SSD form.
     */
    public function keyOut()
    {
        return view('app.ssd_stock.key_out');
    }

    /**
     * Display SSD transfer management.
     */
    public function transfer()
    {
        return view('app.ssd_stock.transfer');
    }

    /**
     * Display monthly transfer.
     */
    public function monthlyTransfer()
    {
        return view('app.ssd_stock.monthly_transfer');
    }

    /**
     * Display SSD disposal management.
     */
    public function disposal()
    {
        return view('app.ssd_stock.disposal');
    }

    /**
     * Display SSD assignment.
     */
    public function assignment()
    {
        return view('app.ssd_stock.assignment');
    }

    /**
     * Display SSD reports.
     */
    public function reports()
    {
        return view('app.ssd_stock.reports');
    }

    /**
     * Display semakan sokongan page.
     */
    public function semakanSokongan()
    {
        return view('app.ssd_stock.semakan_sokongan');
    }

    /**
     * Display semakan keputusan page.
     */
    public function semakanKeputusan()
    {
        return view('app.ssd_stock.semakan_keputusan');
    }

    /**
     * Display semakan key out page.
     */
    public function semakanKeyOut()
    {
        return view('app.ssd_stock.semakan_key_out');
    }

    /**
     * Display semakan key in page.
     */
    public function semakanKeyIn()
    {
        return view('app.ssd_stock.semakan_key_in');
    }

    /**
     * Display semakan key in KDP page.
     */
    public function semakanKeyInKdp()
    {
        return view('app.ssd_stock.semakan_key_in_kdp');
    }

    /**
     * Display pelupusan SSD KDP page.
     */
    public function pelupusanSsdKdp()
    {
        return view('app.ssd_stock.pelupusan_ssd_kdp');
    }

    /**
     * Store SSD stock application.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tarikh_permohonan' => 'required|date',
            'kuantiti' => 'required|array',
            'kuantiti.*' => 'required|integer|min:0'
        ]);

        // Process the form data
        $data = [
            'tarikh_permohonan' => $request->tarikh_permohonan,
            'kuantiti' => $request->kuantiti,
            'created_by' => auth()->id(),
        ];

        // Add your business logic here
        // For example, save to database, send notifications, etc.

        return redirect()->back()->with('success', 'Permohonan Stok SSD berjaya disimpan!');
    }

    /**
     * Submit SSD stock application.
     */
    public function submit(Request $request)
    {
        $request->validate([
            'tarikh_permohonan' => 'required|date',
            'kuantiti' => 'required|array',
            'kuantiti.*' => 'required|integer|min:0'
        ]);

        // Process the form submission
        $data = [
            'tarikh_permohonan' => $request->tarikh_permohonan,
            'kuantiti' => $request->kuantiti,
            'status' => 'submitted',
            'submitted_by' => auth()->id(),
            'submitted_at' => now(),
        ];

        // Add your business logic here
        // For example, save to database, send notifications, etc.

        return redirect()->back()->with('success', 'Permohonan Stok SSD berjaya dihantar!');
    }

    /**
     * Display the Semakan Key Out KCSPT page
     */
    public function semakanKeyOutKcspt()
    {
        return view('app.ssd_stock.semakan_key_out_kcspt');
    }

    /**
     * Display the Semakan Key Out PPN page
     */
    public function semakanKeyOutPpn()
    {
        return view('app.ssd_stock.semakan_key_out_ppn');
    }
}
=======
     * Display the SSD stock support page for KCSPT
     */
    public function sokonganStok(Request $request)
    {
        $selectedYear = $request->get('tahun');
        
        // Get items with status 'menunggu_sokongan' (waiting for KCSPT support)
        $statusStocks = $selectedYear
            ? StatusStock::with('fishType', 'createdByUser')
                ->where('tahun', $selectedYear)
                ->where('status', 'menunggu_sokongan')
                ->whereNotNull('fish_type_id')
                ->get()
            : StatusStock::with('fishType', 'createdByUser')
                ->where('status', 'menunggu_sokongan')
                ->whereNotNull('fish_type_id')
                ->get();
        
        // Group status stocks by fish type
        $groupedStatusStocks = $statusStocks->groupBy('fish_type_id')->filter(function ($stocks, $fishTypeId) {
            return $stocks->first() && $stocks->first()->fishType;
        });
        
        // Sort groups by fish type name
        $groupedStatusStocks = $groupedStatusStocks->sortBy(function ($stocks, $fishTypeId) {
            return $stocks->first()->fishType->name;
        });
        
        // Remove duplicate FMA entries (keep only one entry per fish type + FMA combination)
        foreach ($groupedStatusStocks as $fishTypeId => $stocks) {
            $uniqueStocks = $stocks->unique('fma');
            $groupedStatusStocks[$fishTypeId] = $uniqueStocks;
        }
        
        return view('app.ssd_stock.kcstp.sokongan_stok', compact('statusStocks', 'groupedStatusStocks', 'selectedYear'));
    }

    /**
     * Display the SSD stock request page for KDP
     */
    public function index(Request $request)
    {
        $fishTypes = FishType::all();
        $selectedYear = $request->get('tahun');
        
        // Get status stocks filtered by year and status='draft' (only show draft items for editing)
        $statusStocks = $selectedYear
            ? StatusStock::with('fishType')
                ->where('tahun', $selectedYear)
                ->where('status', 'draft')
                ->whereNotNull('fish_type_id')
                ->get()
            : StatusStock::with('fishType')
                ->where('status', 'draft')
                ->whereNotNull('fish_type_id')
                ->get();
        
        // Group status stocks by fish type
        $groupedStatusStocks = $statusStocks->groupBy('fish_type_id')->filter(function ($stocks, $fishTypeId) {
            return $stocks->first() && $stocks->first()->fishType;
        });
        
        // Sort groups by fish type name
        $groupedStatusStocks = $groupedStatusStocks->sortBy(function ($stocks, $fishTypeId) {
            return $stocks->first()->fishType->name;
        });
        
        // Remove duplicate FMA entries (keep only one entry per fish type + FMA combination)
        foreach ($groupedStatusStocks as $fishTypeId => $stocks) {
            $uniqueStocks = $stocks->unique('fma');
            $groupedStatusStocks[$fishTypeId] = $uniqueStocks;
        }
        
        return view('app.ssd_stock.kdp.mohon_stok', compact('fishTypes', 'statusStocks', 'groupedStatusStocks', 'selectedYear'));
    }

    /**
     * Add item to SSD stock request
     */
    public function addItem(Request $request)
    {
        \Log::info('SSD Stock addItem called');
        \Log::info('Request data: ' . json_encode($request->all()));

        try {
            $request->validate([
                'tahun' => 'required|integer',
                'kumpulanIkan' => 'required|string',
                'fma' => 'required|string',
                'bilanganStok' => 'required|integer|min:1',
                'dokumenSenaraiStok' => 'nullable|file|mimes:xlsx,xls,pdf|max:10240',
            ]);

            // Handle file upload if present
            $dokumenPath = null;
            if ($request->hasFile('dokumenSenaraiStok')) {
                $file = $request->file('dokumenSenaraiStok');
                $dokumenPath = $file->store('senarai_stok', 'public');
            }

            // Create status stock entry
            $statusStock = StatusStock::create([
                'fish_type_id' => $request->kumpulanIkan,
                'fma' => $request->fma,
                'bilangan_stok' => $request->bilanganStok,
                'tahun' => $request->tahun,
                'status' => 'draft', // Status: draft
                'dokumen_senarai_stok' => $dokumenPath,
                'created_by' => auth()->id(),
            ]);

            \Log::info('Status stock created: ' . $statusStock->id);

            return response()->json([
                'success' => true,
                'message' => 'Item berjaya ditambah',
                'data' => $statusStock->load('fishType')
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error in addItem: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store/Submit SSD stock request
     */
    public function store(Request $request)
    {
        \Log::info('SSD Stock store called');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $request->validate([
            'tahun' => 'required|integer',
            'items' => 'required|array',
        ]);

        // Update status for all items in the request
        // Status flow: 'draft' -> 'menunggu_sokongan' (waiting for KCSPT support)
        $updatedCount = 0;
        foreach ($request->items as $item) {
            if (isset($item['id'])) {
                $updated = StatusStock::where('id', $item['id'])->update([
                    'status' => 'menunggu_sokongan', // This status will be shown at sokongan-stok page
                    'updated_by' => auth()->id(),
                ]);
                if ($updated) {
                    $updatedCount++;
                }
            }
        }

        \Log::info("Updated {$updatedCount} items to status: menunggu_sokongan");

        // Return JSON response for AJAX calls
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Permohonan stok SSD telah dihantar untuk sokongan.',
                'updated_count' => $updatedCount
            ]);
        }

        // Otherwise redirect (for non-AJAX requests)
        return redirect()->route('ssd-stock.kdp.mohon-stok', ['tahun' => $request->tahun])
            ->with('success', 'Permohonan stok SSD telah dihantar untuk sokongan.');
    }

    /**
     * Store KCSPT support/rejection decisions
     */
    public function storeSokongan(Request $request)
    {
        \Log::info('SSD Stock storeSokongan called');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $request->validate([
            'actions' => 'required|array',
        ]);

        $updatedCount = 0;
        $sokongCount = 0;
        $tolakCount = 0;

        foreach ($request->actions as $action) {
            if (isset($action['id'])) {
                $statusStock = StatusStock::find($action['id']);
                
                if ($statusStock) {
                    // Determine new status based on action
                    $newStatus = $action['action'] === 'sokong' 
                        ? 'menunggu_kelulusan' 
                        : 'ditolak_kcstp';
                    
                    // Store comment if available
                    $updateData = [
                        'status' => $newStatus,
                        'updated_by' => auth()->id(),
                    ];
                    
                    // Add comment to a notes field (if exists) or create one
                    if (isset($action['comment']) && !empty($action['comment'])) {
                        // Store comment in updated_at note or a separate field
                        // For now, we'll use a placeholder approach
                    }
                    
                    $statusStock->update($updateData);
                    
                    if ($action['action'] === 'sokong') {
                        $sokongCount++;
                    } else {
                        $tolakCount++;
                    }
                    
                    $updatedCount++;
                }
            }
        }

        \Log::info("Updated {$updatedCount} items. Sokong: {$sokongCount}, Tolak: {$tolakCount}");

        // Return JSON response for AJAX calls
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tindakan sokongan telah dihantar.',
                'updated_count' => $updatedCount,
                'sokong_count' => $sokongCount,
                'tolak_count' => $tolakCount
            ]);
        }

        return redirect()->route('ssd-stock.kcstp.sokongan-stok')
            ->with('success', 'Tindakan sokongan telah dihantar.');
    }

    /**
     * Display the SSD stock approval page for PPL
     */
    public function kelulusanStok(Request $request)
    {
        $selectedYear = $request->get('tahun');
        
        // Get items with status 'menunggu_kelulusan' (waiting for PPL approval)
        $statusStocks = $selectedYear
            ? StatusStock::with('fishType', 'createdByUser')
                ->where('tahun', $selectedYear)
                ->where('status', 'menunggu_kelulusan')
                ->whereNotNull('fish_type_id')
                ->get()
            : StatusStock::with('fishType', 'createdByUser')
                ->where('status', 'menunggu_kelulusan')
                ->whereNotNull('fish_type_id')
                ->get();
        
        // Group status stocks by fish type
        $groupedStatusStocks = $statusStocks->groupBy('fish_type_id')->filter(function ($stocks, $fishTypeId) {
            return $stocks->first() && $stocks->first()->fishType;
        });
        
        // Sort groups by fish type name
        $groupedStatusStocks = $groupedStatusStocks->sortBy(function ($stocks, $fishTypeId) {
            return $stocks->first()->fishType->name;
        });
        
        // Remove duplicate FMA entries
        foreach ($groupedStatusStocks as $fishTypeId => $stocks) {
            $uniqueStocks = $stocks->unique('fma');
            $groupedStatusStocks[$fishTypeId] = $uniqueStocks;
        }
        
        return view('app.ssd_stock.ppl.kelulusan_stok', compact('statusStocks', 'groupedStatusStocks', 'selectedYear'));
    }

    /**
     * Store PPL approval/rejection decisions
     */
    public function storeKelulusan(Request $request)
    {
        \Log::info('SSD Stock storeKelulusan called');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $request->validate([
            'actions' => 'required|array',
        ]);

        $updatedCount = 0;
        $lulusCount = 0;
        $tidakLulusCount = 0;

        foreach ($request->actions as $action) {
            if (isset($action['id'])) {
                $statusStock = StatusStock::find($action['id']);
                
                if ($statusStock) {
                    // Determine new status based on action
                    $newStatus = $action['action'] === 'lulus' 
                        ? 'diluluskan' 
                        : 'ditolak_ppl';
                    
                    // Store comment if available
                    $updateData = [
                        'status' => $newStatus,
                        'updated_by' => auth()->id(),
                    ];
                    
                    $statusStock->update($updateData);
                    
                    if ($action['action'] === 'lulus') {
                        $lulusCount++;
                    } else {
                        $tidakLulusCount++;
                    }
                    
                    $updatedCount++;
                }
            }
        }

        \Log::info("Updated {$updatedCount} items. Lulus: {$lulusCount}, Tidak Lulus: {$tidakLulusCount}");

        // Return JSON response for AJAX calls
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tindakan kelulusan telah dihantar.',
                'updated_count' => $updatedCount,
                'lulus_count' => $lulusCount,
                'tidak_lulus_count' => $tidakLulusCount
            ]);
        }

        return redirect()->route('ssd-stock.ppl.kelulusan-stok')
            ->with('success', 'Tindakan kelulusan telah dihantar.');
    }

    /**
     * Display the SSD stock handover page for FA(HQ) to PPN
     */
    public function serahanStokPpn(Request $request)
    {
        $selectedYear = $request->get('tahun');
        
        // Get items with status 'diluluskan' (approved by PPL - ready to be handed over to PPN)
        $statusStocks = $selectedYear
            ? StatusStock::with('fishType', 'createdByUser')
                ->where('tahun', $selectedYear)
                ->where('status', 'diluluskan')
                ->whereNotNull('fish_type_id')
                ->get()
            : StatusStock::with('fishType', 'createdByUser')
                ->where('status', 'diluluskan')
                ->whereNotNull('fish_type_id')
                ->get();
        
        // Group status stocks by fish type
        $groupedStatusStocks = $statusStocks->groupBy('fish_type_id')->filter(function ($stocks, $fishTypeId) {
            return $stocks->first() && $stocks->first()->fishType;
        });
        
        // Sort groups by fish type name
        $groupedStatusStocks = $groupedStatusStocks->sortBy(function ($stocks, $fishTypeId) {
            return $stocks->first()->fishType->name;
        });
        
        // Remove duplicate FMA entries
        foreach ($groupedStatusStocks as $fishTypeId => $stocks) {
            $uniqueStocks = $stocks->unique('fma');
            $groupedStatusStocks[$fishTypeId] = $uniqueStocks;
        }
        
        return view('app.ssd_stock.fa_hq.serahan_stok_ppn', compact('statusStocks', 'groupedStatusStocks', 'selectedYear'));
    }

    /**
     * Store FA(HQ) handover to PPN
     */
    public function storeSerahanPpn(Request $request)
    {
        \Log::info('SSD Stock storeSerahanPpn called');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $request->validate([
            'items' => 'required|array',
        ]);

        $updatedCount = 0;
        $serahCount = 0;
        $tidakSerahCount = 0;

        foreach ($request->items as $item) {
            if (isset($item['id'])) {
                $statusStock = StatusStock::find($item['id']);
                
                if ($statusStock) {
                    // Determine new status based on action
                    $newStatus = $item['action'] === 'serah' 
                        ? 'diserah_kepada_ppn' 
                        : 'tidak_diserah_kepada_ppn';
                    
                    // Store comment if available
                    $updateData = [
                        'status' => $newStatus,
                        'updated_by' => auth()->id(),
                    ];
                    
                    $statusStock->update($updateData);
                    
                    if ($item['action'] === 'serah') {
                        $serahCount++;
                    } else {
                        $tidakSerahCount++;
                    }
                    
                    $updatedCount++;
                }
            }
        }

        \Log::info("Updated {$updatedCount} items. Serah: {$serahCount}, Tidak Serah: {$tidakSerahCount}");

        // Return JSON response for AJAX calls
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tindakan serahan telah dihantar.',
                'updated_count' => $updatedCount,
                'serah_count' => $serahCount,
                'tidak_serah_count' => $tidakSerahCount
            ]);
        }

        return redirect()->route('ssd-stock.fa-hq.serahan-stok-ppn')
            ->with('success', 'Tindakan serahan telah dihantar.');
    }

    /**
     * Display the SSD stock receive page for KCSPT
     */
    public function terimaStok(Request $request)
    {
        $selectedYear = $request->get('tahun');
        
        // Get items with status 'diserah_kepada_ppn' (handed over by FA(HQ) to PPN)
        $statusStocks = $selectedYear
            ? StatusStock::with('fishType', 'createdByUser')
                ->where('tahun', $selectedYear)
                ->where('status', 'diserah_kepada_ppn')
                ->whereNotNull('fish_type_id')
                ->get()
            : StatusStock::with('fishType', 'createdByUser')
                ->where('status', 'diserah_kepada_ppn')
                ->whereNotNull('fish_type_id')
                ->get();
        
        // Group status stocks by fish type
        $groupedStatusStocks = $statusStocks->groupBy('fish_type_id')->filter(function ($stocks, $fishTypeId) {
            return $stocks->first() && $stocks->first()->fishType;
        });
        
        // Sort groups by fish type name
        $groupedStatusStocks = $groupedStatusStocks->sortBy(function ($stocks, $fishTypeId) {
            return $stocks->first()->fishType->name;
        });
        
        // Remove duplicate FMA entries
        foreach ($groupedStatusStocks as $fishTypeId => $stocks) {
            $uniqueStocks = $stocks->unique('fma');
            $groupedStatusStocks[$fishTypeId] = $uniqueStocks;
        }
        
        return view('app.ssd_stock.kcstp.terima_stok', compact('statusStocks', 'groupedStatusStocks', 'selectedYear'));
    }

    /**
     * Store KCSPT receive stock
     */
    public function storeTerimaStok(Request $request)
    {
        \Log::info('SSD Stock storeTerimaStok called');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $request->validate([
            'items' => 'required|array',
        ]);

        $updatedCount = 0;
        $terimaCount = 0;
        $tidakTerimaCount = 0;

        foreach ($request->items as $item) {
            if (isset($item['id'])) {
                $statusStock = StatusStock::find($item['id']);
                
                if ($statusStock) {
                    // Determine new status based on action
                    $newStatus = $item['action'] === 'terima' 
                        ? 'diterima_oleh_kcstp' 
                        : 'tidak_diterima_oleh_kcstp';
                    
                    // Store comment if available
                    $updateData = [
                        'status' => $newStatus,
                        'updated_by' => auth()->id(),
                    ];
                    
                    $statusStock->update($updateData);
                    
                    if ($item['action'] === 'terima') {
                        $terimaCount++;
                    } else {
                        $tidakTerimaCount++;
                    }
                    
                    $updatedCount++;
                }
            }
        }

        \Log::info("Updated {$updatedCount} items. Terima: {$terimaCount}, Tidak Terima: {$tidakTerimaCount}");

        // Return JSON response for AJAX calls
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tindakan terima telah dihantar.',
                'updated_count' => $updatedCount,
                'terima_count' => $terimaCount,
                'tidak_terima_count' => $tidakTerimaCount
            ]);
        }

        return redirect()->route('ssd-stock.kcstp.terima-stok')
            ->with('success', 'Tindakan terima telah dihantar.');
    }

    /**
     * Display the SSD stock handover page for KCSPT to KDP
     */
    public function serahanStokKdp(Request $request)
    {
        $selectedYear = $request->get('tahun');
        
        // Get items with status 'diterima_oleh_kcstp' (received by KCSPT - ready to be handed over to KDP)
        $statusStocks = $selectedYear
            ? StatusStock::with('fishType', 'createdByUser')
                ->where('tahun', $selectedYear)
                ->where('status', 'diterima_oleh_kcstp')
                ->whereNotNull('fish_type_id')
                ->get()
            : StatusStock::with('fishType', 'createdByUser')
                ->where('status', 'diterima_oleh_kcstp')
                ->whereNotNull('fish_type_id')
                ->get();
        
        // Group status stocks by fish type
        $groupedStatusStocks = $statusStocks->groupBy('fish_type_id')->filter(function ($stocks, $fishTypeId) {
            return $stocks->first() && $stocks->first()->fishType;
        });
        
        // Sort groups by fish type name
        $groupedStatusStocks = $groupedStatusStocks->sortBy(function ($stocks, $fishTypeId) {
            return $stocks->first()->fishType->name;
        });
        
        // Remove duplicate FMA entries
        foreach ($groupedStatusStocks as $fishTypeId => $stocks) {
            $uniqueStocks = $stocks->unique('fma');
            $groupedStatusStocks[$fishTypeId] = $uniqueStocks;
        }
        
        return view('app.ssd_stock.kcstp.serahan_stok_kdp', compact('statusStocks', 'groupedStatusStocks', 'selectedYear'));
    }

    /**
     * Store KCSPT handover to KDP
     */
    public function storeSerahanKdp(Request $request)
    {
        \Log::info('SSD Stock storeSerahanKdp called');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $request->validate([
            'items' => 'required|array',
        ]);

        $updatedCount = 0;
        $serahCount = 0;
        $tidakSerahCount = 0;

        foreach ($request->items as $item) {
            if (isset($item['id'])) {
                $statusStock = StatusStock::find($item['id']);
                
                if ($statusStock) {
                    // Determine new status based on action
                    $newStatus = $item['action'] === 'serah' 
                        ? 'diserah_kepada_kdp' 
                        : 'tidak_diserah_kepada_kdp';
                    
                    // Store comment if available
                    $updateData = [
                        'status' => $newStatus,
                        'updated_by' => auth()->id(),
                    ];
                    
                    $statusStock->update($updateData);
                    
                    if ($item['action'] === 'serah') {
                        $serahCount++;
                    } else {
                        $tidakSerahCount++;
                    }
                    
                    $updatedCount++;
                }
            }
        }

        \Log::info("Updated {$updatedCount} items. Serah: {$serahCount}, Tidak Serah: {$tidakSerahCount}");

        // Return JSON response for AJAX calls
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tindakan serahan telah dihantar.',
                'updated_count' => $updatedCount,
                'serah_count' => $serahCount,
                'tidak_serah_count' => $tidakSerahCount
            ]);
        }

        return redirect()->route('ssd-stock.kcstp.serahan-stok-kdp')
            ->with('success', 'Tindakan serahan telah dihantar.');
    }

    /**
     * Display the KDP receive stock page
     */
    public function kdpTerimaStok(Request $request)
    {
        $selectedYear = $request->get('tahun');
        
        // Get items with status 'diserah_kepada_kdp' (handed over by KCSPT to KDP)
        $statusStocks = $selectedYear
            ? StatusStock::with('fishType', 'createdByUser')
                ->where('tahun', $selectedYear)
                ->where('status', 'diserah_kepada_kdp')
                ->whereNotNull('fish_type_id')
                ->get()
            : StatusStock::with('fishType', 'createdByUser')
                ->where('status', 'diserah_kepada_kdp')
                ->whereNotNull('fish_type_id')
                ->get();
        
        // Group status stocks by fish type
        $groupedStatusStocks = $statusStocks->groupBy('fish_type_id')->filter(function ($stocks, $fishTypeId) {
            return $stocks->first() && $stocks->first()->fishType;
        });
        
        // Sort groups by fish type name
        $groupedStatusStocks = $groupedStatusStocks->sortBy(function ($stocks, $fishTypeId) {
            return $stocks->first()->fishType->name;
        });
        
        // Remove duplicate FMA entries
        foreach ($groupedStatusStocks as $fishTypeId => $stocks) {
            $uniqueStocks = $stocks->unique('fma');
            $groupedStatusStocks[$fishTypeId] = $uniqueStocks;
        }
        
        return view('app.ssd_stock.kdp.terima_stok', compact('statusStocks', 'groupedStatusStocks', 'selectedYear'));
    }

    /**
     * Store KDP receive stock
     */
    public function storeKdpTerimaStok(Request $request)
    {
        \Log::info('SSD Stock storeKdpTerimaStok called');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $request->validate([
            'items' => 'required|array',
        ]);

        $updatedCount = 0;
        $terimaCount = 0;
        $tidakTerimaCount = 0;

        foreach ($request->items as $item) {
            if (isset($item['id'])) {
                $statusStock = StatusStock::find($item['id']);
                
                if ($statusStock) {
                    // Determine new status based on action
                    $newStatus = $item['action'] === 'terima' 
                        ? 'completed' 
                        : 'ditolak_kdp';
                    
                    // Store comment if available
                    $updateData = [
                        'status' => $newStatus,
                        'updated_by' => auth()->id(),
                    ];
                    
                    $statusStock->update($updateData);
                    
                    if ($item['action'] === 'terima') {
                        $terimaCount++;
                    } else {
                        $tidakTerimaCount++;
                    }
                    
                    $updatedCount++;
                }
            }
        }

        \Log::info("Updated {$updatedCount} items. Terima: {$terimaCount}, Tidak Terima: {$tidakTerimaCount}");

        // Return JSON response for AJAX calls
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tindakan terima telah dihantar.',
                'updated_count' => $updatedCount,
                'terima_count' => $terimaCount,
                'tidak_terima_count' => $tidakTerimaCount
            ]);
        }

        return redirect()->route('ssd-stock.kdp.terima-stok')
            ->with('success', 'Tindakan terima telah dihantar.');
    }

    /**
     * Display KDP receive handover from nelayan page
     */
    public function kdpTerimaPenyerahan(Request $request)
    {
        $fishTypes = \App\Models\FishType::orderBy('name')->get();
        return view('app.ssd_stock.kdp.terima_penyerahan', compact('fishTypes'));
    }

    /**
     * Store KDP receive handover from nelayan
     */
    public function storeKdpTerimaPenyerahan(Request $request)
    {
        \Log::info('SSD Stock storeKdpTerimaPenyerahan called');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        // Validation will be added when proper table structure is determined
        // For now, this is a placeholder that returns success
        
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Maklumat penyerahan telah berjaya disimpan.'
            ]);
        }

        return redirect()->route('ssd-stock.kdp.terima-penyerahan')
            ->with('success', 'Maklumat penyerahan telah berjaya disimpan.');
    }

    /**
     * Display KDP key in serahan page
     */
    public function kdpKeyInSerahan(Request $request)
    {
        $fishTypes = \App\Models\FishType::orderBy('name')->get();
        return view('app.ssd_stock.kdp.key_in_serahan', compact('fishTypes'));
    }

    /**
     * Store KDP key in serahan
     */
    public function storeKdpKeyInSerahan(Request $request)
    {
        \Log::info('SSD Stock storeKdpKeyInSerahan called');
        
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Maklumat serahan telah berjaya disimpan.'
            ]);
        }

        return redirect()->route('ssd-stock.kdp.key-in-serahan')
            ->with('success', 'Maklumat serahan telah berjaya disimpan.');
    }

    /**
     * Display KDP key out bulanan page
     */
    public function kdpKeyOutBulanan(Request $request)
    {
        $fishTypes = \App\Models\FishType::orderBy('name')->get();
        return view('app.ssd_stock.kdp.key_out_bulanan', compact('fishTypes'));
    }

    /**
     * Store KDP key out bulanan
     */
    public function storeKdpKeyOutBulanan(Request $request)
    {
        \Log::info('SSD Stock storeKdpKeyOutBulanan called');
        
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data key-out bulanan telah berjaya dihantar.'
            ]);
        }

        return redirect()->route('ssd-stock.kdp.key-out-bulanan')
            ->with('success', 'Data key-out bulanan telah berjaya dihantar.');
    }

    /**
     * Display KCSPT key out pelupusan page
     */
    public function kcstpKeyOutPelupusan(Request $request)
    {
        return view('app.ssd_stock.kcstp.key_out_pelupusan');
    }

    /**
     * Display KCSPT terima data bulanan page
     */
    public function kcstpTerimaDataBulanan(Request $request)
    {
        return view('app.ssd_stock.kcstp.terima_data_bulanan');
    }

    /**
     * Display KCSPT senarai pelupusan page
     */
    public function kcstpSenaraiPelupusan(Request $request)
    {
        return view('app.ssd_stock.kcstp.senarai_pelupusan');
    }

    /**
     * Display PPN pengesahan pelupusan page
     */
    public function ppnPengesahanPelupusan(Request $request)
    {
        return view('app.ssd_stock.ppn.pengesahan_pelupusan');
    }
}

>>>>>>> testerebi/pali_MS04&MS05_2
