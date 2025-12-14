<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StatusStock;
use App\Models\FishType;

class StatusStokSemasaController extends Controller
{
    /**
     * Display PPL - Key-in Keputusan KPP page
     */
    public function pplKeyInKeputusan(Request $request)
    {
        $selectedYear = $request->get('tahun');
        
        // Get all items for PPL to key in KPP decisions
        // Only show records when year is selected
        if ($selectedYear) {
            $allStatusStocks = StatusStock::with('fishType')
                ->where('tahun', $selectedYear)
                ->whereNotNull('fish_type_id')
                ->get();
            
            // Keep all records for processing
            $statusStocks = $allStatusStocks;
            
            // Filter to only show unique fish type + FMA combinations for display
            $groupedStatusStocks = $statusStocks->unique(function ($stock) {
                return $stock->fish_type_id . '_' . $stock->fma;
            })->groupBy('fish_type_id');
        } else {
            // Return empty collections when no year is selected
            $statusStocks = collect();
            $groupedStatusStocks = collect();
        }
        
        $fishTypes = FishType::orderBy('name')->get();
        
        return view('app.status_stok_semasa.ppl.key_in_keputusan', compact('statusStocks', 'groupedStatusStocks', 'fishTypes', 'selectedYear'));
    }

    /**
     * Add new item for PPL
     */
    public function addItem(Request $request)
    {
        \Log::info('Status Stok Semasa addItem called');
        
        $request->validate([
            'tahun' => 'required',
            'fish_type_id' => 'required|exists:fish_types,id',
            'fma' => 'required|string',
            'bilangan_stok' => 'required|numeric|min:0',
        ]);

        $statusStock = StatusStock::create([
            'tahun' => $request->tahun,
            'fish_type_id' => $request->fish_type_id,
            'fma' => $request->fma,
            'bilangan_stok' => $request->bilangan_stok,
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Item telah berjaya ditambah.',
                'data' => $statusStock
            ]);
        }

        return redirect()->route('status-stok-semasa.ppl.key-in-keputusan')
            ->with('success', 'Item telah berjaya ditambah.');
    }

    /**
     * Store PPL - Key-in Keputusan KPP
     */
    public function storePplKeyInKeputusan(Request $request)
    {
        \Log::info('Status Stok Semasa storePplKeyInKeputusan called');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $request->validate([
            'tahun' => 'required',
            'keputusan' => 'required|string',
            'surat_kelulusan' => 'nullable|file|max:10240',
        ]);

        // Store the decision and upload file
        $filePath = null;
        if ($request->hasFile('surat_kelulusan')) {
            $file = $request->file('surat_kelulusan');
            $fileName = time() . '_surat_kelulusan_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('keputusan_kpp', $fileName, 'public');
        }

        $updateData = [
            'keputusan_kpp' => $request->keputusan,
            'keputusan_kpp_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ];

        // Add file path if uploaded
        if ($filePath) {
            $updateData['surat_kelulusan'] = $filePath;
        }

        // If items are provided (Hantar button), update ALL records with the same combinations
        if ($request->has('items') && $request->items) {
            $items = json_decode($request->items, true);
            $updatedCount = 0;
            
            // Get unique combinations from the items
            $combinations = [];
            foreach ($items as $item) {
                $key = $item['fish_type_id'] . '_' . $request->tahun;
                if (!isset($combinations[$key])) {
                    $combinations[$key] = [
                        'fish_type_id' => $item['fish_type_id'],
                        'tahun' => $request->tahun
                    ];
                }
            }
            
            // Update ALL records matching each combination to pending_kcl_review
            foreach ($combinations as $combo) {
                $updateData['status'] = 'pending_kcl_review'; // Submit for KCL review
                
                $updated = StatusStock::where('tahun', $combo['tahun'])
                    ->where('fish_type_id', $combo['fish_type_id'])
                    ->update($updateData);
                
                $updatedCount += $updated;
            }
        } else {
            // If no items (Simpan button), update by year and fish_type
            $updateData['status'] = 'draft_ppl_keputusan'; // Save as draft
            
            $updatedCount = StatusStock::where('tahun', $request->tahun)
                ->where('fish_type_id', $request->fish_type_id)
                ->update($updateData);
        }

        if ($request->expectsJson() || $request->ajax()) {
            $message = $request->has('items') 
                ? 'Keputusan KPP telah dihantar untuk semakan KCL.'
                : 'Keputusan KPP telah berjaya disimpan.';
                
            return response()->json([
                'success' => true,
                'message' => $message,
                'updated_count' => $updatedCount
            ]);
        }

        return redirect()->route('status-stok-semasa.ppl.key-in-keputusan')
            ->with('success', 'Keputusan KPP telah berjaya disimpan.');
    }

    /**
     * Display KCL - Semakan Perakuan KPP page
     */
    public function kclSemakanPerakuan(Request $request)
    {
        $selectedYear = $request->get('tahun');
        
        // Get items pending KCL review
        // Only show records when year is selected
        if ($selectedYear) {
            $statusStocks = StatusStock::with('fishType')
                ->where('tahun', $selectedYear)
                ->where('status', 'pending_kcl_review')
                ->whereNotNull('fish_type_id')
                ->get();
            
            // Filter to only show unique fish type + FMA combinations
            $statusStocks = $statusStocks->unique(function ($stock) {
                return $stock->fish_type_id . '_' . $stock->fma;
            });
            
            // Group by fish type
            $groupedStatusStocks = $statusStocks->groupBy('fish_type_id');
        } else {
            // Return empty collections when no year is selected
            $statusStocks = collect();
            $groupedStatusStocks = collect();
        }
        
        return view('app.status_stok_semasa.kcl.semakan_perakuan', compact('statusStocks', 'groupedStatusStocks', 'selectedYear'));
    }

    /**
     * Store KCL - Semakan Perakuan KPP
     */
    public function storeKclSemakan(Request $request)
    {
        \Log::info('Status Stok Semasa storeKclSemakan called');
        
        $request->validate([
            'items' => 'required|array',
        ]);

        $updatedCount = 0;
        
        foreach ($request->items as $item) {
            if (isset($item['id'])) {
                $statusStock = StatusStock::find($item['id']);
                
                if ($statusStock) {
                    $newStatus = $item['action'] === 'setuju' 
                        ? 'pending_pk_spt_approval' 
                        : 'ditolak_kcl';
                    
                    $statusStock->update([
                        'status' => $newStatus,
                        'kcl_review' => $item['comment'] ?? null,
                        'updated_by' => auth()->id(),
                    ]);
                    
                    $updatedCount++;
                }
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Semakan perakuan telah dihantar.',
                'updated_count' => $updatedCount
            ]);
        }

        return redirect()->route('status-stok-semasa.kcl.semakan-perakuan')
            ->with('success', 'Semakan perakuan telah dihantar.');
    }

    /**
     * Display PK(SPT) - Peraku Keputusan KPP page
     */
    public function pkSptPerakuKeputusan(Request $request)
    {
        $selectedYear = $request->get('tahun');
        
        // Get items pending PK(SPT) approval
        // Only show records when year is selected
        if ($selectedYear) {
            $statusStocks = StatusStock::with('fishType')
                ->where('tahun', $selectedYear)
                ->where('status', 'pending_pk_spt_approval')
                ->whereNotNull('fish_type_id')
                ->get();
            
            // Filter to only show unique fish type + FMA combinations
            $statusStocks = $statusStocks->unique(function ($stock) {
                return $stock->fish_type_id . '_' . $stock->fma;
            });
            
            // Group by fish type
            $groupedStatusStocks = $statusStocks->groupBy('fish_type_id');
        } else {
            // Return empty collections when no year is selected
            $statusStocks = collect();
            $groupedStatusStocks = collect();
        }
        
        return view('app.status_stok_semasa.pk_spt.peraku_keputusan', compact('statusStocks', 'groupedStatusStocks', 'selectedYear'));
    }

    /**
     * Store PK(SPT) - Peraku Keputusan KPP
     */
    public function storePkSptPeraku(Request $request)
    {
        \Log::info('Status Stok Semasa storePkSptPeraku called');
        
        $request->validate([
            'items' => 'required|array',
        ]);

        $updatedCount = 0;
        
        foreach ($request->items as $item) {
            if (isset($item['id'])) {
                $statusStock = StatusStock::find($item['id']);
                
                if ($statusStock) {
                    $newStatus = $item['action'] === 'peraku' 
                        ? 'diputuskan' 
                        : 'ditolak_pk_spt';
                    
                    $statusStock->update([
                        'status' => $newStatus,
                        'pk_spt_decision' => $item['comment'] ?? null,
                        'final_decision' => $newStatus,
                        'final_decision_by' => auth()->id(),
                        'final_decision_at' => now(),
                        'updated_by' => auth()->id(),
                    ]);
                    
                    $updatedCount++;
                }
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Perakuan keputusan telah dihantar.',
                'updated_count' => $updatedCount
            ]);
        }

        return redirect()->route('status-stok-semasa.pk-spt.peraku-keputusan')
            ->with('success', 'Perakuan keputusan telah dihantar.');
    }
}

