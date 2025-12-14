@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #28a745;
        color: white;
    }

    .btn-custom:hover {
        background-color: #218838;
    }

    .form-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 20px;
    }

    .form-group {
        flex: 1;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }

    .table textarea {
        resize: vertical;
        min-height: 80px;
    }

    .nav-link {
        border-bottom: none !important;
    }

    .nav-link.active {
        background-color: white !important;
    }

    /* Allow navigation between tabs */
    .nav-tabs .nav-link {
        cursor: pointer;
    }

    .applicant-info-item {
        margin-bottom: 15px;
    }
    .info-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 5px;
    }
    .info-value {
        color: #212529;
        margin-bottom: 0;
    }
    
    .file-upload-container {
        position: relative;
    }
    
    .file-view-link {
        margin-left: 10px;
        font-size: 0.9em;
    }
    
    .file-view-link a {
        color: #007bff;
        text-decoration: none;
    }
    
    .file-view-link a:hover {
        text-decoration: underline;
    }
    
    .file-status {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.8em;
        font-weight: 500;
    }
    
    .file-status.uploaded {
        background-color: #d4edda;
        color: #155724;
    }
    
    .file-status.not-uploaded {
        background-color: #f8d7da;
        color: #721c24;
    }
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <!-- Header Section -->
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Laporan LPI 1B/95</h3>
                        <small>Laporan LPI - FA(D)</small>
                    </div>
                </div>
            </div>

            <!-- Applicant Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="javascript:void(0);" enctype="multipart/form-data" id="lpiForm">
                @csrf
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Borang Laporan LPI</h4>
                </div>

                <div class="card-body">

                    <!-- Tab headers -->
                    <ul class="nav nav-tabs" id="LPITab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="maklumatveselLPI-tab" data-bs-toggle="tab" data-bs-target="#maklumatveselLPI"
                                type="button" aria-controls="maklumatveselLPI" aria-selected="true">
                                Maklumat Vesel
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="maklumatenjin-tab" data-bs-toggle="tab" data-bs-target="#maklumatenjin" type="button"
                                aria-controls="maklumatenjin" aria-selected="false">
                                Maklumat Enjin
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="maklumatperalatan-tab" data-bs-toggle="tab" data-bs-target="#maklumatperalatan" type="button"
                                aria-controls="maklumatperalatan" aria-selected="false">
                                Maklumat Peralatan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="alatpelayaran-tab" data-bs-toggle="tab" data-bs-target="#alatpelayaran" type="button"
                                aria-controls="alatpelayaran" aria-selected="false">
                                Peralatan Pelayaran
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="alatkeselamatan-tab" data-bs-toggle="tab" data-bs-target="#alatkeselamatan"
                                type="button" aria-controls="alatkeselamatan" aria-selected="false">
                                Peralatan Keselamatan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="kelengkapan-tab" data-bs-toggle="tab" data-bs-target="#kelengkapan" type="button"
                                aria-controls="kelengkapan" aria-selected="false">
                                Kelengkapan Menangkap Ikan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="butiranpemeriksaan-tab" data-bs-toggle="tab" data-bs-target="#butiranpemeriksaan"
                                type="button" aria-controls="butiranpemeriksaan" aria-selected="false">
                                Butiran Pemeriksaan
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content mt-3" id="LPITabContent">

                        <!-- Include all tab partials -->
                        @include('app.sampan_application.staff.fad_kdp.partials.maklumat-vesel')
                        @include('app.sampan_application.staff.fad_kdp.partials.maklumat-enjin')
                        @include('app.sampan_application.staff.fad_kdp.partials.maklumat-peralatan')
                        @include('app.sampan_application.staff.fad_kdp.partials.peralatan-pelayaran')
                        @include('app.sampan_application.staff.fad_kdp.partials.peralatan-keselamatan')
                        @include('app.sampan_application.staff.fad_kdp.partials.kelengkapan-menangkap-ikan')
                        @include('app.sampan_application.staff.fad_kdp.partials.butiran-pemeriksaan')

                    </div>

                </div>
            </form>
        </div>
                </div>
            </div>

<!-- File View Modal -->
<div class="modal fade" id="fileViewModal" tabindex="-1" aria-labelledby="fileViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fileViewModalLabel">Lihat Fail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="fileViewContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="#" id="downloadFileLink" class="btn btn-primary" target="_blank">
                    <i class="fa fa-download"></i> Muat Turun
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imagePreviewModalLabel">Lihat Gambar</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body text-center">
        <img id="imagePreviewModalImg" src="" alt="Gambar" class="img-fluid" style="max-height: 500px;">
      </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal for Save -->
<div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-labelledby="confirmSaveModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #007BFF;">
        <h5 class="modal-title text-white" id="confirmSaveModalLabel">
          <i class="fa fa-save"></i> Pengesahan Simpan
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <i class="fa fa-question-circle fa-3x text-primary mb-3"></i>
        <p class="mb-0">Adakah anda pasti untuk menyimpan maklumat ini sebagai draf?</p>
        <small class="text-muted">Anda boleh kemaskini maklumat ini kemudian.</small>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="confirmSaveBtn" style="background-color: #007BFF;">Ya, Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Confirmation Modal for Submit -->
<div class="modal fade" id="confirmSubmitModal" tabindex="-1" aria-labelledby="confirmSubmitModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #198754;">
        <h5 class="modal-title text-white" id="confirmSubmitModalLabel">
          <i class="fa fa-paper-plane"></i> Pengesahan Hantar
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <i class="fa fa-exclamation-triangle fa-3x text-warning mb-3"></i>
        <p class="mb-0"><strong>Adakah anda pasti untuk menghantar borang ini?</strong></p>
        <small class="text-muted">Setelah dihantar, anda tidak boleh mengubah maklumat ini.</small>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success" id="confirmSubmitBtn" style="background-color: #198754;">Ya, Hantar</button>
      </div>
    </div>
  </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center p-5">
        <div class="success-animation mb-4">
          <i class="fa fa-check-circle fa-5x text-success"></i>
        </div>
        <h4 class="mb-2" id="successTitle">Berjaya!</h4>
        <p class="text-muted" id="successMessage"></p>
      </div>
      <div class="modal-footer justify-content-center border-0">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal" style="background-color: #3c2387;">OK</button>
      </div>
    </div>
  </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center p-5">
        <div class="error-animation mb-4">
          <i class="fa fa-times-circle fa-5x text-danger"></i>
        </div>
        <h4 class="mb-2">Ralat!</h4>
        <p class="text-muted" id="errorMessage"></p>
      </div>
      <div class="modal-footer justify-content-center border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<style>
.success-animation i {
    animation: scaleIn 0.5s ease-in-out;
}
.error-animation i {
    animation: shake 0.5s ease-in-out;
}
@keyframes scaleIn {
    0% { transform: scale(0); opacity: 0; }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); opacity: 1; }
}
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Show success modal
    function showSuccessModal(title, message) {
        $('#successTitle').text(title);
        $('#successMessage').text(message);
        $('#successModal').modal('show');
    }

    // Show error modal
    function showErrorModal(message) {
        $('#errorMessage').text(message);
        $('#errorModal').modal('show');
    }

    // Save draft function (actual save)
    function performSave() {
        const form = document.getElementById('lpiForm');
        const formData = new FormData(form);

        $.ajax({
            url: '{{ route("sampan-application.fad_kdp.lpi_form.store", ["id" => $application->id]) }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Close confirmation modal
                $('#confirmSaveModal').modal('hide');
                
                // Wait for modal to close, then show success
                setTimeout(function() {
                    if (response.success) {
                        showSuccessModal('Berjaya!', 'Data berjaya disimpan sebagai draf!');
                    } else {
                        showErrorModal(response.message || 'Gagal menyimpan data');
                    }
                }, 300);
            },
            error: function(xhr) {
                $('#confirmSaveModal').modal('hide');
                
                setTimeout(function() {
                    const errorMsg = xhr.responseJSON?.message || xhr.statusText || 'Ralat tidak diketahui';
                    showErrorModal('Gagal menyimpan borang: ' + errorMsg);
                }, 300);
                console.error('Save error:', xhr);
            }
        });
    }

    // Submit form function (actual submit)
    function performSubmit() {
        const form = document.getElementById('lpiForm');
        const formData = new FormData(form);

        $.ajax({
            url: '{{ route("sampan-application.fad_kdp.lpi_form.store", ["id" => $application->id]) }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Close confirmation modal
                $('#confirmSubmitModal').modal('hide');
                
                setTimeout(function() {
                    if (response.success) {
                        showSuccessModal('Berjaya!', 'Borang berjaya dihantar!');
                        
                        // Redirect after 2 seconds
                        setTimeout(function() {
                            window.location.href = '{{ route("sampan-application.fad_kdp.lpi_form.index") }}';
                        }, 2000);
                    } else {
                        showErrorModal(response.message || 'Gagal menghantar borang');
                    }
                }, 300);
            },
            error: function(xhr) {
                $('#confirmSubmitModal').modal('hide');
                
                setTimeout(function() {
                    const errorMsg = xhr.responseJSON?.message || xhr.statusText || 'Ralat tidak diketahui';
                    showErrorModal('Gagal menghantar borang: ' + errorMsg);
                }, 300);
                console.error('Submit error:', xhr);
            }
        });
    }

    // Prevent form from being submitted normally
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('lpiForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form submit prevented - use JavaScript buttons instead');
            });
        }

        // Handle all "Simpan" buttons - Show confirmation modal
        document.querySelectorAll('.btn[style*="007BFF"]').forEach(btn => {
            if (btn.textContent.includes('Simpan')) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    $('#confirmSaveModal').modal('show');
                });
            }
        });

        // Confirm save button in modal
        document.getElementById('confirmSaveBtn').addEventListener('click', function() {
            performSave();
        });

        // Confirm submit button in modal
        document.getElementById('confirmSubmitBtn').addEventListener('click', function() {
            performSubmit();
        });

        // Handle "Next" buttons (go to next tab)
        document.querySelectorAll('.nextBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                const currentTrigger = document.querySelector('.nav-tabs .nav-link.active');
                const nextTrigger = currentTrigger.parentElement.nextElementSibling?.querySelector('.nav-link');
                if (nextTrigger) {
                    const nextTab = new bootstrap.Tab(nextTrigger);
                    nextTab.show();
                }
            });
        });

        // Handle "Prev" buttons (go to previous tab)
        document.querySelectorAll('.prevBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                const currentTrigger = document.querySelector('.nav-tabs .nav-link.active');
                const prevTrigger = currentTrigger.parentElement.previousElementSibling?.querySelector('.nav-link');
                if (prevTrigger) {
                    const prevTab = new bootstrap.Tab(prevTrigger);
                    prevTab.show();
                }
            });
        });
    });

    // Global submitForm function for Hantar button
    function submitForm(action) {
        if (action === 'submit') {
            $('#confirmSubmitModal').modal('show');
        } else if (action === 'save') {
            $('#confirmSaveModal').modal('show');
        }
    }
</script>
@endsection

