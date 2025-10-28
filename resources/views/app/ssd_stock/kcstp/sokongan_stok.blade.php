@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Sokongan Stok SSD</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            Sokongan Permohonan Stok SSD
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
                                    <button class="nav-link active" id="senarai-status-tab" data-bs-toggle="tab" data-bs-target="#senarai-status" type="button" role="tab" aria-controls="senarai-status" aria-selected="true">Senarai Status</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="status-permohonan-tab" data-bs-toggle="tab" data-bs-target="#status-permohonan" type="button" role="tab" aria-controls="status-permohonan" aria-selected="false">Status Permohonan</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="statusTabContent">
                                <!-- Tab 1: Senarai Status -->
                                <div class="tab-pane fade show active" id="senarai-status" role="tabpanel" aria-labelledby="senarai-status-tab">
                                    <div class="mb-2 fw-bold pb-1" style="color: #3C2387; border-bottom: 3px solid #3C2387;">
                                        Senarai Permohonan Stok SSD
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
                                                <td colspan="4" class="text-center">Tiada permohonan untuk disokong pada masa ini.</td>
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
                                                @if($firstStock->status == 'menunggu_sokongan')
                                                    Menunggu Sokongan (KCSPT)
                                                @elseif($firstStock->status == 'draft')
                                                    Draf (KDP)
                                                @else
                                                    {{ ucfirst(str_replace('_', ' ', $firstStock->status)) }}
                                                @endif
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
                                                        @if($firstStock->status == 'menunggu_sokongan')
                                                            <tr>
                                                                <td>{{ $firstStock->created_at ? $firstStock->created_at->format('d/m/Y H:i') : '-' }}</td>
                                                                <td>Dibuat (KDP)</td>
                                                                <td>-</td>
                                                            </tr>
                                                        @endif
                                                        @if($firstStock->updated_at && $firstStock->status == 'menunggu_sokongan')
                                                            <tr>
                                                                <td>{{ $firstStock->updated_at->format('d/m/Y H:i') }}</td>
                                                                <td>Permohonan Dihantar (KDP)</td>
                                                                <td>-</td>
                                                            </tr>
                                                        @endif
                                                        @if(!$firstStock->updated_at && $firstStock->status == 'draft')
                                                            <tr>
                                                                <td>{{ $firstStock->created_at ? $firstStock->created_at->format('d/m/Y H:i') : '-' }}</td>
                                                                <td>Dibuat (KDP)</td>
                                                                <td>-</td>
                                                            </tr>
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
                                        <h5 class="mb-2" style="color: #3C2387;">Tindakan: Semakan Permohonan Stok SSD</h5>
                                        <p class="text-muted mb-3">
                                            Bahagian ini membolehkan anda merekodkan status permohonan stok SSD yang diterima dan nyatakan ulasan berkaitan dengan permohonan ini.
                                        </p>
                                    </div>

                                    @php
                                        $firstStock = $statusStocks->first();
                                    @endphp
                                    @if($firstStock && $firstStock->fishType && $firstStock->fma)
                                        <div class="card mb-4" style="border: 1px solid #dee2e6; border-radius: 8px;">
                                            <div class="card-body">
                                                <!-- Sokongan Section -->
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Sokongan <span class="text-danger">*</span></label>
                                                    <p class="text-muted small mb-2">Sila pilih sokongan untuk permohonan ini</p>
                                                    <div class="d-flex gap-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input radio-action" type="radio" name="sokongan_{{ $firstStock->id }}" id="sokong_{{ $firstStock->id }}" value="sokong" data-item-id="{{ $firstStock->id }}">
                                                            <label class="form-check-label fw-bold" for="sokong_{{ $firstStock->id }}" style="color: #28a745;">
                                                                Sokong
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input radio-action" type="radio" name="sokongan_{{ $firstStock->id }}" id="tolak_{{ $firstStock->id }}" value="tolak" data-item-id="{{ $firstStock->id }}">
                                                            <label class="form-check-label fw-bold" for="tolak_{{ $firstStock->id }}" style="color: #dc3545;">
                                                                Tidak Disokong
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <hr style="border-color: #dc3545;">

                                                <!-- Ulasan Section -->
                                                <div class="mb-2">
                                                    <label for="ulasan_{{ $firstStock->id }}" class="form-label fw-bold">Ulasan <span class="text-danger">*</span></label>
                                                    <p class="text-muted small mb-2">Sila nyatakan ulasan berkaitan dengan semakan ini</p>
                                                    <textarea class="form-control" id="ulasan_{{ $firstStock->id }}" name="ulasan_{{ $firstStock->id }}" rows="3" placeholder="Masukkan ulasan..." required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> Tiada permohonan untuk disokong pada masa ini.
                                        </div>
                                    @endif

                                    <!-- Action Buttons -->
                                    <div class="d-flex justify-content-end gap-2 mt-3">
                                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                            <i class="fas fa-times"></i> Batal
                                        </button>
                                        <button type="button" class="btn btn-success" id="btnHantar">
                                            <i class="fas fa-check"></i> Hantar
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
        
        prosesTindakan();
    });
});

function prosesTindakan() {
    console.log('prosesTindakan function called');
    
    // Get the selected action from the radio button (only one in Tindakan tab)
    const selectedRadio = $('.radio-action:checked');
    if (selectedRadio.length === 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire('Ralat', 'Sila pilih tindakan (Sokong atau Tidak Disokong)', 'error');
        } else {
            alert('Sila pilih tindakan (Sokong atau Tidak Disokong)');
        }
        return;
    }
    
    const selectedAction = selectedRadio.val(); // sokong or tolak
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
    const actions = [];
    $('#tableBody tr[data-id]').each(function() {
        actions.push({
            id: $(this).data('id'),
            action: selectedAction, // Apply the same action to all items
            comment: comment // Use the same comment for all items
        });
    });
    
    if (actions.length === 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire('Ralat', 'Tiada item untuk diproses', 'error');
        } else {
            alert('Tiada item untuk diproses');
        }
        return;
    }
    
    console.log('Actions to submit:', actions);

    // Count items
    const totalCount = actions.length;
    const actionText = selectedAction === 'sokong' ? 'memberikan sokongan kepada' : 'menolak';
    
    let summaryText = `Anda akan ${actionText} ${totalCount} item permohonan`;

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
                submitActions(actions);
            }
        });
    } else {
        // Fallback to standard confirm dialog
        const confirmMessage = `Adakah anda pasti?\n\n${summaryText}`;
        if (confirm(confirmMessage)) {
            submitActions(actions);
        }
    }
}

function submitActions(actions) {
    console.log('submitActions called with:', actions);
    
    const url = '{{ route("ssd-stock.kcstp.sokongan-stok.store") }}';
    const data = { actions: actions };
    
    // Use the reusable AJAX submission
    submitWithAjax(url, data, function(response) {
        // Success - redirect to kelulusan-stok page
        const tahun = new URLSearchParams(window.location.search).get('tahun');
        window.location.href = '{{ route("ssd-stock.ppl.kelulusan-stok") }}?tahun=' + tahun;
    });
}
</script>
@endpush

