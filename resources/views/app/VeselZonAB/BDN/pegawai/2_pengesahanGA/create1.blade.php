@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0077ff;
        color: white;
    }

    .btn-custom:hover {
        background-color: #0077ff;
    }

    .form-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    .form-group {
        flex: 1;
    }

    .form-label {
        font-weight: bold;
    }

    .form-control {
        border-radius: 5px;
    }

    /* Change the font color of inactive tabs to white without affecting other areas */
    .nav-tabs .nav-link:not(.active) {
        color: white !important;
    }

    .nav-link {
        border-bottom: none !important;
    }

    .nav.nav-tabs {
        border-bottom: none !important;
    }

    .nav-link.active {
        background-color: white !important;
    }

    /* Change the background color of the active tab to a subtle grey */
    .nav-tabs-2 .nav-link.active {
        background-color: #f0f0f0 !important;
        /* Light grey color */
        color: #333 !important;
        /* Darker text color for the active tab */
    }

    /* Remove the pointer cursor on hover */
    .nav-tabs .nav-link:not(.active) {
        pointer-events: none;
        /* Disable any mouse interaction */
    }
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Pengesahan Dokumen Pelan Lakaran Vesel</h3>
                        <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - P(KEJ)</small>
                    </div>
                </div>
                <!-- <div class="col-md-3 align-content-center">
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item"><a href="#">Pengesahan Dokumen</a></li>
                            <li class="breadcrumb-item active" aria-current="page">General Arrangement (GA)</li>
                        </ol>
                    </nav>
                </div> -->
            </div>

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
                            <p class="info-label">Vesel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Kelulusan Ganti Kulit:</p>
                            <p class="info-value">
                                <b class="approval-no-link" style="cursor: pointer; color: #007bff; text-decoration: underline;" 
                                   data-bs-toggle="modal" data-bs-target="#approvalModal" 
                                   data-document-url="{{ isset($application->general_arrangement_path) && $application->general_arrangement_path ? Storage::url($application->general_arrangement_path) : '' }}">
                                    {{ $application->approval_no ?? '-' }}
                                </b>
                            </p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab headers -->
            <div class="card card-primary">
                <div class="card-header bg-primary pb-0">

                    <ul class="nav nav-tabs" id="pengesahanGATab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="pengesahandokumen-tab" data-bs-toggle="tab" href="#pengesahandokumen" role="tab" aria-controls="pengesahandokumen" aria-selected="true">
                                Pengesahan Dokumen
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="perakuan-tab" data-bs-toggle="tab" href="#perakuan" role="tab" aria-controls="perakuan" aria-selected="false">
                                Perakuan
                            </a>
                        </li>
                    </ul>

                </div>

                <!-- Tab Content -->
                <div class="tab-content mt-3" id="pengesahanGATabContent">

                    <!-- 1.Pengesahan Dokumen Tab-->
                    <div class="tab-pane fade show active" id="pengesahandokumen" role="tabpanel"
                        aria-labelledby="pengesahandokumen-tab">

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold" style="width: 350px;">Dokumen Pelan Lakaran Vesel</td>
                                            <td>
                                                @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                                                    @php
                                                        $ext = pathinfo($application->general_arrangement_path, PATHINFO_EXTENSION);
                                                        $filePath = Storage::url($application->general_arrangement_path);
                                                    @endphp
                                                    @if(in_array(strtolower($ext), ['pdf']))
                                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#sgaModalPdf">Lihat Dokumen</button>
                                                        <!-- PDF Modal -->
                                                        <div class="modal fade" id="sgaModalPdf" tabindex="-1" aria-labelledby="sgaModalPdfLabel" aria-hidden="true">
                                                          <div class="modal-dialog modal-xl">
                                                            <div class="modal-content">
                                                              <div class="modal-header">
                                                                <h5 class="modal-title" id="sgaModalPdfLabel">Dokumen Pelan Lakaran Vesel</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                              </div>
                                                              <div class="modal-body">
                                                                <iframe src="{{ $filePath }}" width="100%" height="600px"></iframe>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                    @elseif(in_array(strtolower($ext), ['jpg','jpeg','png','gif','bmp','webp']))
                                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#sgaModalImage">Lihat Dokumen</button>
                                                        <!-- Image Modal -->
                                                        <div class="modal fade" id="sgaModalImage" tabindex="-1" aria-labelledby="sgaModalImageLabel" aria-hidden="true">
                                                          <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                              <div class="modal-header">
                                                                <h5 class="modal-title" id="sgaModalImageLabel">Dokumen Pelan Lakaran Vesel</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                              </div>
                                                              <div class="modal-body text-center">
                                                                <img src="{{ $filePath }}" alt="SGA" style="max-width:100%;height:auto;" />
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                    @else
                                                        <a href="{{ $filePath }}" target="_blank" class="btn btn-primary btn-sm">Lihat Dokumen</a>
                                                    @endif
                                                @else
                                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Dokumen Surat Tempahan Limbungan</td>
                                            <td>
                                                @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                                                    @php
                                                        $ext = pathinfo($application->appointment_shipyard_letter_path, PATHINFO_EXTENSION);
                                                        $filePath = Storage::url($application->appointment_shipyard_letter_path);
                                                    @endphp
                                                    @if(in_array(strtolower($ext), ['pdf']))
                                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#suratModalPdf">Lihat Dokumen</button>
                                                        <!-- PDF Modal -->
                                                        <div class="modal fade" id="suratModalPdf" tabindex="-1" aria-labelledby="suratModalPdfLabel" aria-hidden="true">
                                                          <div class="modal-dialog modal-xl">
                                                            <div class="modal-content">
                                                              <div class="modal-header">
                                                                <h5 class="modal-title" id="suratModalPdfLabel">Dokumen Surat Tempahan Limbungan</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                              </div>
                                                              <div class="modal-body">
                                                                <iframe src="{{ $filePath }}" width="100%" height="600px"></iframe>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                    @elseif(in_array(strtolower($ext), ['jpg','jpeg','png','gif','bmp','webp']))
                                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#suratModalImage">Lihat Dokumen</button>
                                                        <!-- Image Modal -->
                                                        <div class="modal fade" id="suratModalImage" tabindex="-1" aria-labelledby="suratModalImageLabel" aria-hidden="true">
                                                          <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                              <div class="modal-header">
                                                                <h5 class="modal-title" id="suratModalImageLabel">Dokumen Surat Tempahan Limbungan</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                              </div>
                                                              <div class="modal-body text-center">
                                                                <img src="{{ $filePath }}" alt="Surat Tempahan" style="max-width:100%;height:auto;" />
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                    @else
                                                        <a href="{{ $filePath }}" target="_blank" class="btn btn-primary btn-sm">Lihat Dokumen</a>
                                                    @endif
                                                @else
                                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Cadangan Limbungan</td>
                                            <td>
                                                <span>{{ $application->shipyard ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h4 class="mb-4 mt-5">Dokumen Tambahan</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">Bil.</th>
                                            <th>Nama Fail</th>
                                            <th>Fail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($extraFiles) && $extraFiles->count() > 0)
                                            @foreach($extraFiles as $index => $file)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $file->file_name }}</td>
                                                    <td>
                                                        @php
                                                            $ext = pathinfo($file->file_path, PATHINFO_EXTENSION);
                                                            $filePath = Storage::url($file->file_path);
                                                        @endphp
                                                        @if(in_array(strtolower($ext), ['pdf']))
                                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#extraFileModalPdf{{ $index }}">
                                                                Lihat Dokumen
                                                            </button>
                                                            <!-- PDF Modal -->
                                                            <div class="modal fade" id="extraFileModalPdf{{ $index }}" tabindex="-1" aria-labelledby="extraFileModalPdfLabel{{ $index }}" aria-hidden="true">
                                                                <div class="modal-dialog modal-xl">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="extraFileModalPdfLabel{{ $index }}">{{ $file->file_name }}</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <iframe src="{{ $filePath }}" width="100%" height="600px"></iframe>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @elseif(in_array(strtolower($ext), ['jpg','jpeg','png','gif','bmp','webp']))
                                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#extraFileModalImage{{ $index }}">
                                                                Lihat Dokumen
                                                            </button>
                                                            <!-- Image Modal -->
                                                            <div class="modal fade" id="extraFileModalImage{{ $index }}" tabindex="-1" aria-labelledby="extraFileModalImageLabel{{ $index }}" aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="extraFileModalImageLabel{{ $index }}">{{ $file->file_name }}</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body text-center">
                                                                            <img src="{{ $filePath }}" alt="{{ $file->file_name }}" style="max-width:100%;height:auto;" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <a href="{{ $filePath }}" target="_blank" class="btn btn-primary btn-sm">Lihat Dokumen</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">Tiada dokumen tambahan</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-primary" id="seterusnyaBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 1.Perakuan Tab-->
                    <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">

                        <div class="card-body">
                            <form id="reviewForm" method="POST">
                                @csrf
                                
                                <!-- Semakan Radio Button -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Semakan <span class="text-danger">*</span></label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="review_status" id="sah" value="1"
                                            {{ $log && $log->confirmation_flag == 1 ? 'checked' : '' }} onclick="toggleFields()">
                                        <label class="form-check-label" for="sah">Sah</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="review_status" id="tidaksah"
                                            value="-1" {{ $log && $log->confirmation_flag == -1 ? 'checked' : '' }} onclick="toggleFields()">
                                        <label class="form-check-label" for="tidaksah">Tidak Sah</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="review_status" id="tidakLengkap"
                                            value="0" {{ $log && $log->confirmation_flag == 0 ? 'checked' : '' }} onclick="toggleFields()">
                                        <label class="form-check-label" for="tidakLengkap">Tidak Lengkap</label>
                                    </div>
                                </div>

                                <!-- Ulasan -->
                                <div class="mb-3 mt-7" id="ulasanDiv">
                                    <label for="ulasan" class="form-label fw-bold">Ulasan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="ulasan" name="ulasan" rows="4"
                                        placeholder="Sila berikan ulasan" required>{{ $log && $log->remarks ? $log->remarks : '' }}</textarea>
                                </div>

                                <!-- No. Pengesahan Dokumen -->
                                <div class="mb-3 mt-7" id="nopengesahanDiv">
                                    <label for="approval_no" class="form-label fw-bold">Nombor Pengesahan
                                        Dokumen <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="approval_no"
                                        name="approval_no" placeholder="Nombor Pengesahan Dokumen" 
                                        value="{{ $application->approval_ga_no ?? '' }}" required>
                                </div>

                                <!-- Action Button-->
                                <div class="d-flex justify-content-end gap-2 mt-8">
                                    <button type="button" class="btn btn-dark" id="kembaliBtn">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-custom" onclick="submitDraft()">
                                        Simpan
                                    </button>
                                    <button type="button" class="btn btn-success" onclick="submitFinal()">
                                        Hantar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Approval Document Modal -->
<div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
    <div class="modal-content" style="border: none; box-shadow: none;">
      <div class="modal-header" style="border: none; background: #f8f9fa;">
        <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Ganti Kulit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0" id="approvalModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;">
        <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2 ms-2">Memuatkan dokumen...</p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleFields() {
        const sah = document.getElementById("sah").checked;
        const tidaksah = document.getElementById("tidaksah").checked;
        const tidakLengkap = document.getElementById("tidakLengkap").checked;

        // Show the "No. Pengesahan Dokumen" when 'Sah' is selected
        document.getElementById("nopengesahanDiv").style.display = sah ? "block" : "none";

        // Ulasan box is always visible - no need to toggle
    }

    // Initialize the state when the page loads
    window.onload = function() {
        toggleFields();
    };

    // Event listener for Seterusnya button to go to Status Semakan tab
    document.addEventListener('DOMContentLoaded', function() {
        var seterusnyaBtn = document.getElementById('seterusnyaBtn');
        if (seterusnyaBtn) {
            seterusnyaBtn.addEventListener('click', function() {
                var nextTab = document.querySelector('a[href="#perakuan"]');
                if (nextTab) {
                    var tab = new bootstrap.Tab(nextTab);
                    tab.show();
                }
            });
        }
    });

    // Event listener for Kembali button to go to Semakan Dokumen tab
    document.getElementById('kembaliBtn').addEventListener('click', function() {
        // Switch back to the Semakan Dokumen tab
        var pengesahanDokumenTab = new bootstrap.Tab(document.getElementById('pengesahandokumen-tab'));
        pengesahanDokumenTab.show();
    });

    function submitDraft() {
        var form = document.getElementById('reviewForm');
        form.action = "{{ route('mppi-vessel-application-veselzonab.ga-review.save', $application->id) }}";
        form.submit();
    }
    function submitFinal() {
        // Validate required fields
        var reviewStatus = document.querySelector('input[name="review_status"]:checked');
        var ulasan = document.getElementById('ulasan').value.trim();
        var approvalNo = document.getElementById('approval_no').value.trim();
        
        var errorMessages = [];
        
        if (!reviewStatus) {
            errorMessages.push('Semakan');
        }
        
        if (!ulasan) {
            errorMessages.push('Ulasan');
        }
        
        // Check approval number if "Sah" is selected
        if (reviewStatus && reviewStatus.value == '1' && !approvalNo) {
            errorMessages.push('Nombor Pengesahan Dokumen');
        }
        
        if (errorMessages.length > 0) {
            showValidationError(errorMessages);
            return false;
        }
        
        var form = document.getElementById('reviewForm');
        form.action = "{{ route('mppi-vessel-application-veselzonab.ga-review.submit', $application->id) }}";
        form.submit();
    }

    function showValidationError(missingFields) {
        var fieldList = missingFields.join(', ');
        var message = '<strong>Sila isi ' + fieldList + '</strong>';
        
        // Create and show custom modal
        var modalHtml = `
            <div class="modal fade" id="validationModal" tabindex="-1" aria-labelledby="validationModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title" id="validationModalLabel">
                                <i class="fas fa-exclamation-triangle"></i> Ralat
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">${message}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-warning" data-bs-dismiss="modal">OK</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal if any
        var existingModal = document.getElementById('validationModal');
        if (existingModal) {
            existingModal.remove();
        }
        
        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        
        // Show modal
        var modal = new bootstrap.Modal(document.getElementById('validationModal'));
        modal.show();
    }

    // Approval Modal functionality
    const approvalModal = document.getElementById('approvalModal');
    const approvalModalBody = document.getElementById('approvalModalBody');
    const approvalNoLinks = document.querySelectorAll('.approval-no-link');

    approvalNoLinks.forEach(link => {
        link.addEventListener('click', function() {
            const documentUrl = this.getAttribute('data-document-url');
            
            if (documentUrl && documentUrl !== '') {
                // Show loading spinner
                approvalModalBody.innerHTML = `
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuatkan dokumen...</p>
                    </div>
                `;
                
                // Load PDF document
                setTimeout(() => {
                    approvalModalBody.innerHTML = `
                        <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Ganti Kulit"></iframe>
                    `;
                }, 500);
            } else {
                // Show no document message
                approvalModalBody.innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tiada dokumen kelulusan ganti kulit tersedia</p>
                    </div>
                `;
            }
        });
    });

    // Reset modal content when closed
    approvalModal.addEventListener('hidden.bs.modal', function () {
        approvalModalBody.innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memuatkan dokumen...</p>
            </div>
        `;
    });
</script>
@endpush
