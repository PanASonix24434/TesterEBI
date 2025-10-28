@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Serahan Stok kepada KDP</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            Serahan Stok SSD kepada KDP
                        </div>
                        <div class="card-body">
                            <!-- Filter by year -->
                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun:</label>
                                <select class="form-control" id="tahun" onchange="window.location.href='?tahun=' + this.value;">
                                    <option value="">-- Pilih Tahun --</option>
                                    @for ($y = date('Y'); $y >= 2010; $y--)
                                        <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Tabs navigation -->
                            <ul class="nav nav-tabs mb-3" id="statusTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="senarai-stok-tab" data-bs-toggle="tab" data-bs-target="#senarai-stok" type="button" role="tab" aria-controls="senarai-stok" aria-selected="true">Senarai Stok</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="status-permohonan-tab" data-bs-toggle="tab" data-bs-target="#status-permohonan" type="button" role="tab" aria-controls="status-permohonan" aria-selected="false">Status Permohonan</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="statusTabContent">
                                <!-- Tab 1: Senarai Stok -->
                                <div class="tab-pane fade show active" id="senarai-stok" role="tabpanel" aria-labelledby="senarai-stok-tab">
                                    <div class="mb-2 fw-bold pb-1" style="color: #3C2387; border-bottom: 3px solid #3C2387;">
                                        Senarai Stok yang Diterima untuk Diserahkan kepada KDP
                                    </div>
                                    <div class="table-responsive">
                                        <style>
                                            .grouped-table {
                                                border-collapse: collapse;
                                            }
                                            .grouped-table th {
                                                background-color: #3C2387;
                                                color: white;
                                                text-align: center;
                                                padding: 12px 8px;
                                                font-weight: bold;
                                            }
                                            .grouped-table td {
                                                padding: 10px 8px;
                                                vertical-align: middle;
                                            }
                                            .fish-type-header {
                                                background-color: #f5f5f5;
                                                font-weight: bold;
                                                color: #3C2387;
                                            }
                                            .fma-cell {
                                                background-color: #f5f5f5;
                                                text-align: center;
                                                font-weight: bold;
                                                color: #424242;
                                            }
                                            .stock-cell {
                                                text-align: center;
                                                font-weight: 500;
                                            }
                                            .row-number {
                                                background-color: #f8f9fa;
                                                text-align: center;
                                                font-weight: bold;
                                                color: #495057;
                                            }
                                        </style>
                                        <table class="table table-bordered grouped-table">
                                            <thead>
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>Kumpulan Ikan</th>
                                                    <th>FMA</th>
                                                    <th>Bilangan Stok</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tableBody">
                                                @php $rowNumber = 1; @endphp
                                                @forelse($groupedStatusStocks as $fishTypeId => $stocks)
                                                    @php 
                                                        $validStocks = $stocks->filter(function($stock) {
                                                            return $stock && $stock->fishType && $stock->fma;
                                                        });
                                                        $firstStock = $validStocks->first();
                                                    @endphp
                                                    @if($firstStock && $firstStock->fishType && $validStocks->count() > 0)
                                                        @php $stockCount = $validStocks->count(); @endphp
                                                        @foreach($validStocks as $index => $stock)
                                                            <tr data-id="{{ $stock->id }}">
                                                                @if($index === 0)
                                                                    <td rowspan="{{ $stockCount }}" class="row-number">
                                                                        {{ $rowNumber }}
                                                                    </td>
                                                                    <td rowspan="{{ $stockCount }}" class="fish-type-header">
                                                                        {{ $stock->fishType->name ?? '-' }}
                                                                    </td>
                                                                @endif
                                                                <td class="fma-cell">
                                                                    {{ $stock->fma }}
                                                                </td>
                                                                <td class="stock-cell">
                                                                    {{ number_format($stock->bilangan_stok) }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        @php $rowNumber++; @endphp
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center">Tiada stok yang diterima untuk diserahkan kepada KDP pada masa ini.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Tab 2: Status Permohonan -->
                                <div class="tab-pane fade" id="status-permohonan" role="tabpanel" aria-labelledby="status-permohonan-tab">
                                    @php 
                                        $firstGroup = $groupedStatusStocks->first();
                                        $validStocks = $firstGroup ? $firstGroup->filter(function($stock) {
                                            return $stock && $stock->fishType && $stock->fma;
                                        }) : collect();
                                        $firstStock = $validStocks->first();
                                    @endphp
                                    @if($firstStock && $firstStock->fishType)
                                        <!-- Status Semasa -->
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Status Semasa:</label>
                                            <span class="text-muted ms-2">
                                                Diterima oleh KCSPT (Sedia untuk diserahkan kepada KDP)
                                            </span>
                                        </div>

                                        <!-- Sejarah Status -->
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Sejarah Status</label>
                                            <div class="table-responsive">
                                                <style>
                                                    .history-table {
                                                        border-collapse: collapse;
                                                        width: 100%;
                                                    }
                                                    .history-table thead tr {
                                                        background-color: #3C2387;
                                                        color: white;
                                                    }
                                                    .history-table th,
                                                    .history-table td {
                                                        padding: 10px 12px;
                                                        border: 1px solid #dee2e6;
                                                        text-align: left;
                                                    }
                                                    .history-table tbody tr:nth-child(odd) {
                                                        background-color: #f8f9fa;
                                                    }
                                                    .history-table tbody tr:nth-child(even) {
                                                        background-color: white;
                                                    }
                                                </style>
                                                <table class="history-table">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 20%;">Tarikh</th>
                                                            <th style="width: 70%;">Status</th>
                                                            <th style="width: 10%;">Oleh</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if($firstStock->status == 'diterima_oleh_kcstp')
                                                            <tr>
                                                                <td>{{ $firstStock->created_at ? $firstStock->created_at->format('d/m/Y H:i') : '-' }}</td>
                                                                <td>Dibuat (KDP)</td>
                                                                <td>-</td>
                                                            </tr>
                                                            @if($firstStock->updated_at && $firstStock->updated_at != $firstStock->created_at)
                                                            <tr>
                                                                <td>{{ $firstStock->updated_at->format('d/m/Y H:i') }}</td>
                                                                <td>Disokong (KCSPT)</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>{{ $firstStock->updated_at->format('d/m/Y H:i') }}</td>
                                                                <td>Diluluskan (PPL)</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>{{ $firstStock->updated_at->format('d/m/Y H:i') }}</td>
                                                                <td>Diserahkan kepada PPN (FA(HQ))</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>{{ $firstStock->updated_at->format('d/m/Y H:i') }}</td>
                                                                <td>Diterima (KCSPT)</td>
                                                                <td>-</td>
                                                            </tr>
                                                            @endif
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> Tiada maklumat permohonan untuk dipaparkan pada masa ini.
                                        </div>
                                    @endif
                                </div>

                                <!-- Tab 3: Tindakan -->
                                <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                    <div class="mb-3">
                                        <h5 class="mb-2" style="color: #3C2387;">Tindakan: Serahan Stok SSD kepada KDP</h5>
                                        <p class="text-muted mb-3">
                                            Bahagian ini membolehkan anda merekodkan serahan stok SSD kepada KDP.
                                        </p>
                                    </div>

                                    @php
                                        $firstStock = $statusStocks->first();
                                    @endphp
                                    @if($firstStock && $firstStock->fishType && $firstStock->fma)
                                        <div class="card mb-4" style="border: 1px solid #dee2e6; border-radius: 8px;">
                                            <div class="card-body">
                                                <!-- Serah Section -->
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Serah <span class="text-danger">*</span></label>
                                                    <p class="text-muted small mb-2">Sila pilih status serahan untuk permohonan ini</p>
                                                    <div class="d-flex gap-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input radio-action" type="radio" name="serah_{{ $firstStock->id }}" id="serah_{{ $firstStock->id }}" value="serah" data-item-id="{{ $firstStock->id }}">
                                                            <label class="form-check-label fw-bold" for="serah_{{ $firstStock->id }}" style="color: #28a745;">
                                                                Serah
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input radio-action" type="radio" name="serah_{{ $firstStock->id }}" id="tidak_serah_{{ $firstStock->id }}" value="tidak_serah" data-item-id="{{ $firstStock->id }}">
                                                            <label class="form-check-label fw-bold" for="tidak_serah_{{ $firstStock->id }}" style="color: #dc3545;">
                                                                Tidak Serah
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <hr style="border-color: #dc3545;">

                                                <!-- Ulasan Section -->
                                                <div class="mb-2">
                                                    <label for="ulasan_{{ $firstStock->id }}" class="form-label fw-bold">Ulasan <span class="text-danger">*</span></label>
                                                    <p class="text-muted small mb-2">Sila nyatakan ulasan berkaitan dengan serahan ini</p>
                                                    <textarea class="form-control" id="ulasan_{{ $firstStock->id }}" name="ulasan_{{ $firstStock->id }}" rows="3" placeholder="Masukkan ulasan..." required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> Tiada stok untuk diserahkan pada masa ini.
                                        </div>
                                    @endif

                                    <!-- Action Buttons -->
                                    <div class="d-flex justify-content-end gap-2 mt-3">
                                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                            <i class="fas fa-times"></i> Batal
                                        </button>
                                        <button type="button" class="btn btn-primary" id="btnHantar" style="background-color: #3C2387;">
                                            <i class="fas fa-paper-plane"></i> Hantar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('app.ssd_stock.partials.confirmation_modal')
<script>
$(document).ready(function() {
    console.log('Document ready');
    console.log('Radio buttons found:', $('.radio-action').length);
    console.log('Button exists:', $('#btnHantar').length);
    
    // Initialize button as enabled by default
    $('#btnHantar').prop('disabled', false);
    
    // Handle radio button and textarea changes
    $(document).on('change', '.radio-action', function() {
        console.log('Radio button changed');
        updateHantarButton();
    });
    
    $(document).on('input', 'textarea', function() {
        console.log('Textarea changed');
        updateHantarButton();
    });

    // Update Hantar button based on completeness
    function updateHantarButton() {
        console.log('updateHantarButton called');
        let allComplete = true;
        
        // Check if we have any radio buttons and textareas
        const radioCount = $('.radio-action').length;
        const textareaCount = $('#tindakan textarea').length;
        
        console.log('Radio count:', radioCount, 'Textarea count:', textareaCount);
        
        if (radioCount === 0 && textareaCount === 0) {
            // No items to process
            console.log('No items to process, disabling button');
            $('#btnHantar').prop('disabled', true);
            return;
        }
        
        // Check each radio button group has a selection
        const uniqueRadioGroups = [];
        $('.radio-action').each(function() {
            const name = $(this).attr('name');
            if (uniqueRadioGroups.indexOf(name) === -1) {
                uniqueRadioGroups.push(name);
                const checked = $(`input[name="${name}"]:checked`).length > 0;
                console.log('Radio group:', name, 'Checked:', checked);
                
                if (!checked) {
                    allComplete = false;
                    return false;
                }
            }
        });
        
        // Check all textareas in tindakan tab have content
        $('#tindakan textarea').each(function() {
            const value = $(this).val().trim();
            console.log('Textarea value:', value);
            if (value === '') {
                allComplete = false;
                return false;
            }
        });
        
        console.log('All complete:', allComplete);
        
        if (allComplete) {
            $('#btnHantar').prop('disabled', false);
        } else {
            $('#btnHantar').prop('disabled', true);
        }
    }

    // Initialize button state after a short delay to ensure DOM is ready
    setTimeout(function() {
        updateHantarButton();
    }, 100);
    
    // Attach event listener to Hantar button
    $(document).on('click', '#btnHantar', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Hantar button clicked via event listener');
        
        // Check if button is disabled
        if ($(this).prop('disabled')) {
            console.log('Button is disabled, cannot proceed');
            if (typeof Swal !== 'undefined') {
                Swal.fire('Ralat', 'Sila lengkapkan semua maklumat terlebih dahulu', 'error');
            } else {
                alert('Sila lengkapkan semua maklumat terlebih dahulu');
            }
            return;
        }
        
        prosesSerahan();
    });
});

function prosesSerahan() {
    console.log('prosesSerahan function called');
    
    // Get the selected action from the radio button (only one in Tindakan tab)
    const selectedRadio = $('.radio-action:checked');
    if (selectedRadio.length === 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire('Ralat', 'Sila pilih tindakan (Serah atau Tidak Serah)', 'error');
        } else {
            alert('Sila pilih tindakan (Serah atau Tidak Serah)');
        }
        return;
    }
    
    const selectedAction = selectedRadio.val(); // serah or tidak_serah
    const firstStockId = selectedRadio.data('item-id');
    
    // Get the comment from the textarea
    const comment = $(`textarea[name="ulasan_${firstStockId}"]`).val().trim();
    
    if (!comment) {
        if (typeof Swal !== 'undefined') {
            Swal.fire('Ralat', 'Sila masukkan ulasan', 'error');
        } else {
            alert('Sila masukkan ulasan');
        }
        return;
    }
    
    // Collect ALL item IDs from the Senarai Status table
    const items = [];
    $('#tableBody tr[data-id]').each(function() {
        items.push({
            id: $(this).data('id'),
            action: selectedAction, // Apply the same action to all items
            comment: comment // Use the same comment for all items
        });
    });
    
    if (items.length === 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire('Ralat', 'Tiada item untuk diproses', 'error');
        } else {
            alert('Tiada item untuk diproses');
        }
        return;
    }
    
    console.log('Items to submit:', items);

    // Count items
    const totalCount = items.length;
    const actionText = selectedAction === 'serah' ? 'menyerahkan' : 'tidak menyerahkan';
    
    let summaryText = `Anda akan ${actionText} ${totalCount} item stok`;
    
    // Check if SweetAlert2 is available
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Adakah anda pasti?',
            html: `<p>${summaryText}</p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hantar',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                submitSerahan(items);
            }
        });
    } else {
        // Fallback to standard confirm dialog
        const confirmMessage = `Adakah anda pasti?\n\n${summaryText}`;
        if (confirm(confirmMessage)) {
            submitSerahan(items);
        }
    }
}

function submitSerahan(items) {
    console.log('submitSerahan called with:', items);
    
    const url = '{{ route("ssd-stock.kcstp.serahan-stok-kdp.store") }}';
    const data = { items: items };
    
    // Use the reusable AJAX submission (default behavior: reload on success)
    submitWithAjax(url, data);
}
</script>
@endpush
