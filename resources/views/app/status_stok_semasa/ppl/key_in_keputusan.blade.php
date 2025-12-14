@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Key-In Keputusan KPP</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            <i class="fas fa-file-signature me-2"></i> Key-In Keputusan KPP dan Muatnaik Surat Kelulusan
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle me-2"></i> Maklumat</h5>
                                Key-in keputusan KPP dan muatnaik surat kelulusan untuk tahun yang dipilih.
                            </div>

                            <!-- Filter by year and Add Item button -->
                            <div class="mb-3 d-flex justify-content-between align-items-end">
                                <div style="flex: 1; margin-right: 20px;">
                                    <label for="tahun" class="form-label">Tahun:</label>
                                    <select class="form-control" id="tahun" onchange="window.location.href='?tahun=' + this.value;">
                                        <option value="">-- Pilih Tahun --</option>
                                        @for ($y = date('Y'); $y >= 2010; $y--)
                                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div>
                                    <button type="button" class="btn text-white" style="background-color: #007BFF;" id="tambahItemBtn">
                                        <i class="fas fa-plus me-2"></i> Tambah Item
                                    </button>
                                </div>
                            </div>

                            <!-- Tabs navigation -->
                            <ul class="nav nav-tabs mb-3" id="statusTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="senarai-tab" data-bs-toggle="tab" data-bs-target="#senarai" type="button" role="tab" aria-controls="senarai" aria-selected="true">Senarai Keputusan</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="key-in-tab" data-bs-toggle="tab" data-bs-target="#key-in" type="button" role="tab" aria-controls="key-in" aria-selected="false">Key-In Keputusan</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="statusTabContent">
                                <!-- Tab 1: Senarai Keputusan -->
                                <div class="tab-pane fade show active" id="senarai" role="tabpanel" aria-labelledby="senarai-tab">
                                    <div class="mb-2 fw-bold pb-1" style="color: #3C2387; border-bottom: 3px solid #3C2387;">
                                        Senarai Keputusan KPP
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
                                                            <tr data-fish-type="{{ $firstStock->fish_type_id }}">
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
                                                        <td colspan="4" class="text-center">Tiada rekod keputusan KPP pada masa ini.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Tab 2: Key-In Keputusan -->
                                <div class="tab-pane fade" id="key-in" role="tabpanel" aria-labelledby="key-in-tab">
                                    <div class="mb-3">
                                        <h5 class="mb-2" style="color: #3C2387;">Key-In Keputusan KPP</h5>
                                        <p class="text-muted mb-3">
                                            Sila pilih item dan tambah keputusan KPP.
                                        </p>
                                    </div>

                                    @php $firstStock = $statusStocks->first(); @endphp
                                    @if($firstStock)
                                        <div class="card mb-4">
                                            <div class="card-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="fish_type_id" class="form-label fw-bold">Kumpulan Ikan <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="fish_type_id" required>
                                                            <option value="">-- Pilih Kumpulan Ikan --</option>
                                                            @foreach($fishTypes as $fishType)
                                                                <option value="{{ $fishType->id }}">{{ $fishType->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="keputusan" class="form-label fw-bold">Keputusan KPP <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="keputusan" required>
                                                            <option value="">-- Pilih Keputusan --</option>
                                                            <option value="Lulus">Lulus</option>
                                                            <option value="Tidak Lulus">Tidak Lulus</option>
                                                            <option value="Tangguh">Tangguh</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="surat_kelulusan" class="form-label fw-bold">Muatnaik Surat Kelulusan</label>
                                                    <input type="file" class="form-control" id="surat_kelulusan" accept=".pdf,.jpg,.jpeg,.png">
                                                    <small class="form-text text-muted">Format: PDF, JPG, PNG (Saiz maksimum: 10MB)</small>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> Tiada rekod untuk dikunci pada masa ini.
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-center gap-2 mt-3">
                                        <button type="button" class="btn text-white" style="background-color: #1E293B;" onclick="window.history.back()">
                                            <i class="fas fa-arrow-left me-2"></i> Kembali
                                        </button>
                                        <button type="button" class="btn text-white" style="background-color: #007BFF;" id="btnSimpan">
                                            <i class="fas fa-save me-2"></i> Simpan
                                        </button>
                                        <button type="button" class="btn text-white" style="background-color: #198754;" id="btnHantar">
                                            <i class="fas fa-paper-plane me-2"></i> Hantar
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

<!-- Modal for Add Item -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #3C2387;">
                <h5 class="modal-title" id="addItemModalLabel"><i class="fas fa-plus me-2"></i>Tambah Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addItemForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="modal_fish_type_id" class="form-label">Kumpulan Ikan <span class="text-danger">*</span></label>
                            <select class="form-control" id="modal_fish_type_id" required>
                                <option value="">-- Pilih Kumpulan Ikan --</option>
                                @foreach($fishTypes as $fishType)
                                    <option value="{{ $fishType->id }}">{{ $fishType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="modal_fma" class="form-label">FMA <span class="text-danger">*</span></label>
                            <select class="form-control" id="modal_fma" required>
                                <option value="">-- Pilih FMA --</option>
                                <option value="FMA01">FMA01</option>
                                <option value="FMA02">FMA02</option>
                                <option value="FMA03">FMA03</option>
                                <option value="FMA04">FMA04</option>
                                <option value="FMA05">FMA05</option>
                                <option value="FMA06">FMA06</option>
                                <option value="FMA07">FMA07</option>
                                <option value="FMA08">FMA08</option>
                                <option value="FMA09">FMA09</option>
                                <option value="FMA10">FMA10</option>
                                <option value="FMA11">FMA11</option>
                                <option value="FMA12">FMA12</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="modal_bilangan_stok" class="form-label">Bilangan Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="modal_bilangan_stok" placeholder="Contoh: 100" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="modal_tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                            <select class="form-control" id="modal_tahun" required>
                                <option value="">-- Pilih Tahun --</option>
                                @for ($y = date('Y'); $y >= 2010; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn text-white" style="background-color: #007BFF;" id="addItemBtn">
                    <i class="fas fa-save me-2"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
@include('app.ssd_stock.partials.confirmation_modal')
<script>
$(document).ready(function() {
    const tahun = '{{ request('tahun') }}';
    
    // Open modal when "Tambah Item" is clicked
    $('#tambahItemBtn').on('click', function() {
        // Set current year in modal if year is already selected
        if (tahun) {
            $('#modal_tahun').val(tahun);
        }
        const modal = new bootstrap.Modal(document.getElementById('addItemModal'));
        modal.show();
    });
    
    // Handle Add Item submission
    $('#addItemBtn').on('click', function() {
        const fishTypeId = $('#modal_fish_type_id').val();
        const fma = $('#modal_fma').val();
        const bilanganStok = $('#modal_bilangan_stok').val();
        const tahunSelected = $('#modal_tahun').val();
        
        if (!fishTypeId || !fma || !bilanganStok || !tahunSelected) {
            showErrorModal('Sila lengkapkan semua maklumat');
            return;
        }
        
        $.ajax({
            url: '{{ route("status-stok-semasa.ppl.add-item") }}',
            method: 'POST',
            data: {
                fish_type_id: fishTypeId,
                fma: fma,
                bilangan_stok: bilanganStok,
                tahun: tahunSelected,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                bootstrap.Modal.getInstance(document.getElementById('addItemModal')).hide();
                showSuccessModal('Item telah berjaya ditambah', function() {
                    location.reload();
                });
            },
            error: function(xhr) {
                let errorMessage = 'Terdapat masalah semasa menambah item';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                showErrorModal(errorMessage);
            }
        });
    });
    
    // Simpan button - just save without changing status
    $('#btnSimpan').on('click', function(e) {
        e.preventDefault();
        
        if (!tahun) {
            showErrorModal('Sila pilih tahun terlebih dahulu');
            return;
        }
        
        const fishTypeId = $('#fish_type_id').val();
        const keputusan = $('#keputusan').val();
        const file = $('#surat_kelulusan')[0].files[0];
        
        if (!fishTypeId || !keputusan) {
            showErrorModal('Sila lengkapkan semua maklumat');
            return;
        }
        
        const formData = new FormData();
        formData.append('tahun', tahun);
        formData.append('fish_type_id', fishTypeId);
        formData.append('keputusan', keputusan);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        
        if (file) {
            formData.append('surat_kelulusan', file);
        }
        
        showConfirmationModal(
            '<p>Adakah anda pasti ingin menyimpan keputusan KPP ini?</p>',
            function() {
                $.ajax({
                    url: '{{ route("status-stok-semasa.ppl.key-in-keputusan.store") }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        showSuccessModal('Keputusan KPP telah berjaya disimpan', function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terdapat masalah semasa menyimpan keputusan';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        showErrorModal(errorMessage);
                    }
                });
            }
        );
    });
    
    // Hantar button - save and submit for KCL review
    $('#btnHantar').on('click', function(e) {
        e.preventDefault();
        
        if (!tahun) {
            showErrorModal('Sila pilih tahun terlebih dahulu');
            return;
        }
        
        const fishTypeId = $('#fish_type_id').val();
        const keputusan = $('#keputusan').val();
        const file = $('#surat_kelulusan')[0].files[0];
        
        if (!fishTypeId || !keputusan) {
            showErrorModal('Sila lengkapkan semua maklumat');
            return;
        }
        
        // Collect all unique fish type IDs from the table
        const items = [];
        const seenFishTypes = new Set();
        
        $('#tableBody tr[data-fish-type]').each(function() {
            const fishType = $(this).data('fish-type');
            if (!seenFishTypes.has(fishType)) {
                seenFishTypes.add(fishType);
                items.push({
                    fish_type_id: fishType
                });
            }
        });
        
        if (items.length === 0) {
            showErrorModal('Tiada item untuk dihantar');
            return;
        }
        
        const formData = new FormData();
        formData.append('tahun', tahun);
        formData.append('fish_type_id', fishTypeId);
        formData.append('keputusan', keputusan);
        formData.append('items', JSON.stringify(items));
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        
        if (file) {
            formData.append('surat_kelulusan', file);
        }
        
        showConfirmationModal(
            '<p>Anda akan menghantar ' + items.length + ' item keputusan KPP untuk semakan KCL. Adakah anda pasti?</p>',
            function() {
                $.ajax({
                    url: '{{ route("status-stok-semasa.ppl.key-in-keputusan.store") }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        showSuccessModal('Keputusan KPP telah dihantar untuk semakan KCL', function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terdapat masalah semasa menghantar keputusan';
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
