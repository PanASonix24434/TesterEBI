@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Semakan Perakuan KPP</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            <i class="fas fa-search me-2"></i> Semakan Perakuan KPP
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
                                    <button class="nav-link active" id="senarai-tab" data-bs-toggle="tab" data-bs-target="#senarai" type="button" role="tab" aria-controls="senarai" aria-selected="true">Senarai Keputusan</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="statusTabContent">
                                <!-- Tab 1: Senarai Keputusan -->
                                <div class="tab-pane fade show active" id="senarai" role="tabpanel" aria-labelledby="senarai-tab">
                                    <div class="mb-2 fw-bold pb-1" style="color: #3C2387; border-bottom: 3px solid #3C2387;">
                                        Senarai Keputusan KPP yang Memerlukan Semakan
                                    </div>
                                    <div class="table-responsive">
                                        <style>
                                            .grouped-table {
                                                border-collapse: collapse;
                                                width: 100%;
                                                background-color: white;
                                            }
                                            .grouped-table th {
                                                background-color: #3C2387;
                                                color: white;
                                                text-align: center;
                                                padding: 12px 8px;
                                                font-weight: bold;
                                                border: 1px solid #3C2387;
                                            }
                                            .grouped-table td {
                                                padding: 10px 8px;
                                                vertical-align: middle;
                                                border: 1px solid #dee2e6;
                                                background-color: white;
                                                text-align: center;
                                            }
                                            .grouped-table tbody tr:hover {
                                                background-color: #f8f9fa;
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
                                                        $firstStock = $stocks->first(); 
                                                        $stockCount = $stocks->count();
                                                    @endphp
                                                    @if($firstStock && $firstStock->fishType)
                                                        @foreach($stocks as $index => $stock)
                                                            <tr data-id="{{ $stock->id }}">
                                                                @if($index === 0)
                                                                    <td rowspan="{{ $stockCount }}" style="text-align: center; vertical-align: middle;">{{ $rowNumber }}</td>
                                                                    <td rowspan="{{ $stockCount }}" style="text-align: center; vertical-align: middle;">{{ $stock->fishType->name ?? '-' }}</td>
                                                                @endif
                                                                <td style="text-align: center;">{{ $stock->fma }}</td>
                                                                <td style="text-align: center;">{{ number_format($stock->bilangan_stok, 0, '', ',') }}</td>
                                                            </tr>
                                                        @endforeach
                                                        @php $rowNumber++; @endphp
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center">Tiada keputusan KPP untuk disemak pada masa ini.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Tab 2: Tindakan -->
                                <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                    <div class="mb-3">
                                        <h5 class="mb-2" style="color: #3C2387;">Tindakan: Semakan Perakuan KPP</h5>
                                        <p class="text-muted mb-3">
                                            Sila semak dan setujui atau tolak perakuan KPP ini.
                                        </p>
                                    </div>

                                    @php $firstStock = $statusStocks->first(); @endphp
                                    @if($firstStock)
                                        <div class="card mb-4">
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Tindakan <span class="text-danger">*</span></label>
                                                    <div class="d-flex gap-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input radio-action" type="radio" name="tindakan_{{ $firstStock->id }}" id="setuju_{{ $firstStock->id }}" value="setuju" data-item-id="{{ $firstStock->id }}">
                                                            <label class="form-check-label fw-bold" for="setuju_{{ $firstStock->id }}" style="color: #28a745;">Setuju</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input radio-action" type="radio" name="tindakan_{{ $firstStock->id }}" id="tolak_{{ $firstStock->id }}" value="tolak" data-item-id="{{ $firstStock->id }}">
                                                            <label class="form-check-label fw-bold" for="tolak_{{ $firstStock->id }}" style="color: #dc3545;">Tolak</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <hr>

                                                <div class="mb-2">
                                                    <label for="ulasan" class="form-label fw-bold">Ulasan <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="ulasan" name="ulasan" rows="3" placeholder="Masukkan ulasan" required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> Tiada keputusan untuk disemak pada masa ini.
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-center gap-2 mt-3">
                                        <button type="button" class="btn text-white" style="background-color: #1E293B;" onclick="window.history.back()">
                                            <i class="fas fa-arrow-left me-2"></i> Kembali
                                        </button>
                                        <button type="button" class="btn text-white" style="background-color: #198754;" id="btnHantar">
                                            <i class="fas fa-check me-2"></i> Hantar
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
    $('#btnHantar').on('click', function(e) {
        e.preventDefault();
        
        const selectedRadio = $('.radio-action:checked');
        if (selectedRadio.length === 0) {
            showErrorModal('Sila pilih tindakan (Setuju atau Tolak)');
            return;
        }
        
        const action = selectedRadio.val();
        const comment = $('#ulasan').val();
        
        if (!comment) {
            showErrorModal('Sila masukkan ulasan');
            return;
        }
        
        const items = [];
        $('#tableBody tr[data-id]').each(function() {
            items.push({
                id: $(this).data('id'),
                action: action,
                comment: comment
            });
        });
        
        if (items.length === 0) {
            showErrorModal('Tiada item untuk diproses');
            return;
        }
        
        const actionText = action === 'setuju' ? 'menyetujui' : 'menolak';
        showConfirmationModal(
            `<p>Anda akan ${actionText} ${items.length} item keputusan KPP</p>`,
            function() {
                $.ajax({
                    url: '{{ route("status-stok-semasa.kcl.semakan-perakuan.store") }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    data: { 
                        items: items,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        showSuccessModal('Semakan perakuan telah dihantar', function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terdapat masalah semasa menghantar semakan';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        showErrorModal(errorMessage);
                    }
                });
            }
        );
    });
});
</script>
@endpush

