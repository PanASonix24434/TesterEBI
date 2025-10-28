@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
    <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Mohon Stok SSD</h2>
            <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            Kemaskini Status Semasa Stok
                </div>
                <div class="card-body">
                            <!-- Main form for Tahun and Dokumen Kelulusan KPP -->
                            <fieldset class="border p-3 mb-4">
                                <legend class="w-auto px-2 font-weight-bold" style="font-size: 1rem;">Maklumat Status Stok Semasa</legend>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="tahun" class="form-label">Tahun:</label>
                                        <select class="form-control" id="tahun" required onchange="window.location.href='?tahun=' + this.value;">
                                            <option value="">-- Pilih Tahun --</option>
                                            @for ($y = date('Y'); $y >= 2010; $y--)
                                                <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                            @endfor
                                        </select>
                    </div>
                            <div class="col-md-6">
                                        <label for="dokumen_kpp_visible" class="form-label">Dokumen Kelulusan KPP: <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="file" class="form-control" id="dokumen_kpp_visible" accept=".jpg,.jpeg,.png,.pdf" required>
                                            <button class="btn btn-outline-secondary" type="button">Pilih Fail</button>
                                </div>
                                </div>
                            </div>
                            </fieldset>

                            <!-- Senarai Status as tab navigation -->
                            <ul class="nav nav-tabs mb-3" id="statusTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="senarai-status-tab" data-bs-toggle="tab" data-bs-target="#senarai-status" type="button" role="tab" aria-controls="senarai-status" aria-selected="true">Senarai Status</button>
                                </li>
                            </ul>
                            <div class="tab-content mb-3" id="statusTabContent">
                                <div class="tab-pane fade show active " id="senarai-status" role="tabpanel" aria-labelledby="senarai-status-tab">
                                    <!-- Content for Senarai Status tab -->
                                </div>
                            </div>
                            <div class="mb-2 fw-bold pb-1" style="color: #3C2387; border-bottom: 3px solid #3C2387;">
                                Senarai Status Stok Semasa
                            </div>
                            <div class="d-flex justify-content-end mb-2">
                                <button type="button" class="btn btn-primary" id="tambahItemBtn" style="background-color: #3C2387;">
                                    <i class="fa fa-plus"></i> Tambah Item
                                </button>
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
                                                <td colspan="4" class="text-center">Tiada data</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                        </div>
                            <div class="d-flex justify-content-center mt-4 mb-3">
                                <button type="button" class="btn btn-white border border-primary fa fa-arrow-left me-2">Kembali</button>
                                <button type="button" class="btn btn-white border-primary fa fa-save me-2">Simpan</button>
                                <!-- Hantar button -->
                                <button type="button" class="btn btn-primary" style="background-color: #3C2387;" id="hantarBtn"><i class="fa fa-paper-plane"></i> Hantar</button>
                            </div>
                        </div> <!-- end card-body -->
                                </div>
                            </div>
                        </div>
                                </div>
                            </div>
                        </div>

<!-- Tambah Item Modal -->
<div class="modal fade" id="tambahItemModal" tabindex="-1" aria-labelledby="tambahItemModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tambahItemModalLabel">Tambah Item Stok</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tambahItemForm" enctype="multipart/form-data" method="POST">
            @csrf
            <input type="hidden" name="tahun" id="modalTahun">
            
            <div class="mb-3">
                <label for="kumpulanIkan" class="form-label">Kumpulan Ikan</label>
                <select class="form-select" id="kumpulanIkan" name="kumpulanIkan" required>
                    <option value="">-- Pilih Kumpulan Ikan --</option>
                    @foreach($fishTypes as $fishType)
                        <option value="{{ $fishType->id }}">{{ $fishType->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="fma" class="form-label">FMA</label>
                <select class="form-select" id="fma" name="fma" required>
                    <option value="">-- Pilih FMA --</option>
                    <option value="FMA01">FMA01 - Perlis, Kedah, Pulau Pinang, Perak & Selangor</option>
                    <option value="FMA02">FMA02 - Negeri Sembilan, Melaka & Johor Barat</option>
                    <option value="FMA03">FMA03 - Kelantan & Terengganu</option>
                    <option value="FMA04">FMA04 - Pahang & Johor Timur</option>
                    <option value="FMA05">FMA05 - Sarawak</option>
                    <option value="FMA06">FMA06 - Limbang Lawas</option>
                    <option value="FMA07">FMA07 - Labuan</option>
                </select>
                                </div>
            
            <div class="mb-3">
                <label for="bilanganStok" class="form-label">Bilangan Stok</label>
                <input type="number" class="form-control" id="bilanganStok" name="bilanganStok" required min="1" placeholder="Masukkan nombor sahaja">
                            </div>
            
            <div class="mb-3">
                <a href="#" class="text-primary" style="text-decoration: underline;">Muat Naik Borang Excel</a>
                        </div>

            <div class="mb-3">
                <label for="dokumenSenaraiStok" class="form-label">Dokumen Senarai Stok Semasa</label>
                <div class="input-group">
                    <input type="file" class="form-control" id="dokumenSenaraiStok" name="dokumenSenaraiStok" accept=".xlsx,.xls,.pdf">
                    <button class="btn btn-outline-secondary" type="button">Pilih Fail</button>
                            </div>
                        </div>
                    </form>
                </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-primary" id="saveItemBtn" style="background-color: #3C2387;">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('app.ssd_stock.partials.confirmation_modal')
<script>
// Test if jQuery is available immediately
console.log('jQuery available:', typeof jQuery !== 'undefined');

// Wait for document to be ready
$(document).ready(function() {
    console.log('Document ready');
    console.log('jQuery version:', typeof jQuery !== 'undefined' ? jQuery().jquery : 'Not available');
    console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
    console.log('Button exists:', $('#tambahItemBtn').length > 0);
    console.log('Modal exists:', $('#tambahItemModal').length > 0);
    
    // Get selected year
    const urlParams = new URLSearchParams(window.location.search);
    const tahun = urlParams.get('tahun');
    
    if (tahun) {
        const modalTahunEl = document.getElementById('modalTahun');
        if (modalTahunEl) {
            modalTahunEl.value = tahun;
        }
    }

    // Function to handle modal opening
    function openTambahItemModal() {
        console.log('openTambahItemModal function called');
        
        const tahunEl = document.getElementById('tahun');
        const tahun = tahunEl ? tahunEl.value : '';
        
        console.log('Year value:', tahun);
        
        if (!tahun) {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Ralat', 'Sila pilih tahun terlebih dahulu sebelum menambah item.', 'error');
            } else {
                alert('Sila pilih tahun terlebih dahulu sebelum menambah item.');
            }
            if (tahunEl) tahunEl.focus();
            return;
        }
        
        // Set the hidden input value in the modal
        const modalTahunEl = document.getElementById('modalTahun');
        if (modalTahunEl) {
            modalTahunEl.value = tahun;
        }
        
        // Try to get or create modal instance
        const modalElement = document.getElementById('tambahItemModal');
        if (!modalElement) {
            console.error('Modal element not found');
            alert('Modal not found. Please refresh the page.');
            return;
        }
        
        try {
            let modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (!modalInstance) {
                console.log('Creating new modal instance');
                modalInstance = new bootstrap.Modal(modalElement);
            }
            
            console.log('Showing modal...');
            modalInstance.show();
            console.log('Modal should be showing now');
        } catch (error) {
            console.error('Error showing modal:', error);
            // Fallback: show the modal using jQuery/Bootstrap classes
            if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                jQuery(modalElement).modal('show');
            } else {
                // Last resort: manually show with CSS
                modalElement.classList.add('show');
                modalElement.style.display = 'block';
                document.body.classList.add('modal-open');
            }
        }
    }
    
    // Attach click handler using jQuery
    $(document).on('click', '#tambahItemBtn', function(e) {
        e.preventDefault();
        console.log('Tambah Item button clicked via jQuery');
        openTambahItemModal();
    });
    
    // Also attach using vanilla JavaScript as fallback
    const tambahItemBtn = document.getElementById('tambahItemBtn');
    if (tambahItemBtn) {
        tambahItemBtn.addEventListener('click', function(e) {
        e.preventDefault();
            console.log('Tambah Item button clicked via vanilla JS');
            openTambahItemModal();
        });
    }

    // Function to handle save button click
    function saveItem() {
        console.log('saveItem function called');
        const form = document.getElementById('tambahItemForm');
        
        if (!form) {
            console.error('Form not found');
            return;
        }
        
        // Validate form
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        
        // Get form data using FormData for file upload
        const formDataObj = new FormData();
        const token = document.querySelector('input[name="_token"]');
        if (token) {
            formDataObj.append('_token', token.value);
        }
        formDataObj.append('tahun', document.getElementById('modalTahun').value);
        formDataObj.append('kumpulanIkan', document.getElementById('kumpulanIkan').value);
        formDataObj.append('fma', document.getElementById('fma').value);
        formDataObj.append('bilanganStok', document.getElementById('bilanganStok').value);
        
        // Add file if selected
        const fileInput = document.getElementById('dokumenSenaraiStok');
        if (fileInput && fileInput.files.length > 0) {
            formDataObj.append('dokumenSenaraiStok', fileInput.files[0]);
        }

        console.log('Submitting form data');

        // Use jQuery AJAX if available, otherwise fetch
        if (typeof jQuery !== 'undefined' && jQuery.ajax) {
            jQuery.ajax({
                url: '{{ route("ssd-stock.kdp.mohon-stok.add-item") }}',
                method: 'POST',
                data: formDataObj,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log('Response:', response);
                    if (response.success) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Berjaya', 'Item berjaya ditambah', 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            alert('Item berjaya ditambah');
                            location.reload();
                        }
                    } else {
                        const message = response.message || 'Terdapat masalah semasa menambah item';
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Ralat', message, 'error');
                        } else {
                            alert('Ralat: ' + message);
                        }
                    }
                },
                error: function(xhr) {
                    console.error('Error:', xhr);
                    let errorMessage = 'Terdapat masalah semasa menambah item';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            const errors = Object.values(xhr.responseJSON.errors).flat();
                            errorMessage = errors.join('\n');
                        }
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Ralat', errorMessage, 'error');
                    } else {
                        alert('Ralat: ' + errorMessage);
                    }
                }
            });
        } else {
            fetch('{{ route("ssd-stock.kdp.mohon-stok.add-item") }}', {
                method: 'POST',
                body: formDataObj,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Item berjaya ditambah');
                    location.reload();
                } else {
                    alert('Ralat: ' + (data.message || 'Terdapat masalah'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terdapat masalah semasa menambah item');
            });
        }
    }
    
    // Attach click handler using jQuery
    $(document).on('click', '#saveItemBtn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Save button clicked via jQuery');
        saveItem();
    });
    
    // Also attach using vanilla JavaScript as fallback
    const saveItemBtn = document.getElementById('saveItemBtn');
    if (saveItemBtn) {
        saveItemBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Save button clicked via vanilla JS');
            saveItem();
        });
    }

    // Kembali button click handler
    $('.btn-white.border.border-primary.me-2').first().on('click', function() {
        window.history.back();
    });

    // Hantar button
    $('#hantarBtn').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const tahun = $('#tahun').val();
        
        if (!tahun) {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Ralat', 'Sila pilih tahun terlebih dahulu', 'error');
            } else {
                alert('Sila pilih tahun terlebih dahulu');
            }
            return;
        }
        
        // Count existing items
        const itemCount = $('#tableBody tr[data-id]').length;
        if (itemCount === 0) {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Ralat', 'Sila tambah item terlebih dahulu', 'error');
            } else {
                alert('Sila tambah item terlebih dahulu');
            }
            return;
        }
        
        // Check if SweetAlert2 is available
        if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Adakah anda pasti?',
            text: 'Anda akan menghantar permohonan stok SSD',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hantar',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Collect all item IDs
                const items = [];
                $('#tableBody tr[data-id]').each(function() {
                    items.push({ id: $(this).data('id') });
                });

                $.ajax({
                    url: '{{ route("ssd-stock.kdp.mohon-stok.store") }}',
                    method: 'POST',
                    data: {
                        tahun: tahun,
                        items: items,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire('Berjaya', response.message || 'Permohonan stok SSD telah dihantar untuk sokongan.', 'success').then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terdapat masalah semasa menghantar permohonan';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Ralat', errorMessage, 'error');
                        } else {
                            alert('Ralat: ' + errorMessage);
                        }
                    }
                });
            }
        });
        } else {
            // Fallback to standard confirm
            const confirmMessage = 'Adakah anda pasti?\n\nAnda akan menghantar permohonan stok SSD';
            if (confirm(confirmMessage)) {
                // Collect all item IDs
                const items = [];
                $('#tableBody tr[data-id]').each(function() {
                    items.push({ id: $(this).data('id') });
                });

                $.ajax({
                    url: '{{ route("ssd-stock.kdp.mohon-stok.store") }}',
                    method: 'POST',
                    data: {
                        tahun: tahun,
                        items: items,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alert(response.message || 'Permohonan stok SSD telah dihantar untuk sokongan.');
                        location.reload();
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terdapat masalah semasa menghantar permohonan';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        alert('Ralat: ' + errorMessage);
                    }
                });
            }
        }
    });
});
</script>
@endpush

