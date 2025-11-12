@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Pengesahan Aktiviti Sijil Laluan Pelayaran (SLP)</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - FAD(D)</small>
                    </div>
                </div>
            </div>

            <!-- SLP Data Display Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Maklumat Aktiviti SLP yang Didaftarkan</h4>
                </div>
                <div class="card-body">
                    @if($application->slp)
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Perlu Sijil Laluan Pelayaran (SLP)?</label>
                                    <div class="mt-2">
                                        @if($application->slp->need_slp == 1)
                                            <span class="badge bg-success">Perlu</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Perlu</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($application->slp->need_slp == 1)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">Tujuan Aktiviti:</label>
                                        <p class="form-control-static">{{ $application->slp->activity_name ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">Destinasi Dari:</label>
                                        <p class="form-control-static">{{ $application->slp->place_from ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">Destinasi Ke:</label>
                                        <p class="form-control-static">{{ $application->slp->place_to ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i>
                            Tiada maklumat aktiviti SLP yang didaftarkan untuk permohonan ini.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Review Form Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Tindakan</h4>
                </div>
                <div class="card-body">
                    <form id="mainForm" method="POST" action="{{ route('special-vessel-application-new.semakan-aktiviti.submit') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="uuid" value="{{ $application->id }}">

                        <!-- Review Decision -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Memerlukan SLP? <span class="text-danger">*</span></label>
                            <div class="mt-2">
                                @php
                                    $selectedReviewStatus = old('review_status', isset($log->review_flag) ? (string) $log->review_flag : (isset($application->slp->need_slp) ? (string) $application->slp->need_slp : ''));
                                @endphp
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="review_status" id="lulus" value="1"
                                        {{ $selectedReviewStatus === '1' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="lulus">
                                        Ya
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="review_status" id="tidak_lulus" value="0"
                                        {{ $selectedReviewStatus === '0' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="tidak_lulus">
                                        Tidak
                                    </label>
                                </div>
                            </div>
                            @error('review_status')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Comments -->
                        <div class="form-group mb-4" id="ulasanDiv">
                            <label for="ulasan" class="form-label fw-bold">Ulasan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('ulasan') is-invalid @enderror"
                                id="ulasan" name="ulasan" rows="4"
                                placeholder="Ulasan....">{{ old('ulasan', $log->remarks ?? '') }}</textarea>
                            @error('ulasan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="submit" form="saveForm" class="btn btn-secondary">
                                Simpan
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Hantar
                            </button>
                        </div>
                    </form>

                    <!-- Hidden form for save draft -->
                    <form id="saveForm" method="POST" action="{{ route('special-vessel-application-new.semakan-aktiviti.save') }}" style="display: none;">
                        @csrf
                        <input type="hidden" name="uuid" value="{{ $application->id }}">
                        <input type="hidden" name="review_status" id="save_review_status">
                        <input type="hidden" name="ulasan" id="save_ulasan">
                    </form>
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
        <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Perolehan</h5>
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

<!-- Validation Modal -->
<div class="modal fade" id="validationModal" tabindex="-1" aria-labelledby="validationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="validationModalLabel">
                    <i class="fas fa-exclamation-triangle"></i> Maklumat Tidak Lengkap
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Sila lengkapkan semua maklumat yang diperlukan sebelum menghantar semakan:</p>
                <ul id="validationErrors" class="list-unstyled mb-0">
                    <!-- Validation errors will be populated here -->
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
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
.form-check-inline {
    margin-right: 20px;
}
.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
.form-control-static {
    padding: 0.375rem 0.75rem;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    min-height: 38px;
    display: flex;
    align-items: center;
}
.badge {
    font-size: 0.875rem;
    padding: 0.5rem 1rem;
}
</style>
@endpush

@push('scripts')
<script>
// Form validation function
function validateForm() {
    const errors = [];
    const fieldMappings = {
        'review_status': 'Memerlukan SLP?',
        'ulasan': 'Ulasan'
    };

    Object.keys(fieldMappings).forEach(fieldName => {
        if (fieldName === 'review_status') {
            const radioButtons = document.querySelectorAll(`input[name="${fieldName}"]`);
            const isChecked = Array.from(radioButtons).some(radio => radio.checked);
            if (!isChecked) {
                errors.push(fieldMappings[fieldName]);
            }
        } else {
            const input = document.querySelector(`input[name="${fieldName}"], select[name="${fieldName}"], textarea[name="${fieldName}"]`);
            if (!input || !input.value || input.value.trim() === '') {
                errors.push(fieldMappings[fieldName]);
            }
        }
    });

    return errors;
}

function showValidationModal(errors) {
    const validationErrors = document.getElementById('validationErrors');
    validationErrors.innerHTML = '';

    errors.forEach(error => {
        const li = document.createElement('li');
        li.innerHTML = `<i class="fas fa-times-circle text-danger me-2"></i>${error}`;
        li.className = 'mb-2';
        validationErrors.appendChild(li);
    });

    const validationModal = new bootstrap.Modal(document.getElementById('validationModal'));
    validationModal.show();
}

// Initialize everything when the page loads
document.addEventListener('DOMContentLoaded', function() {
    // Form validation before submit (main form)
    const mainForm = document.getElementById('mainForm');
    if (mainForm) {
        mainForm.addEventListener('submit', function(e) {
            const errors = validateForm();
            if (errors.length > 0) {
                e.preventDefault();
                showValidationModal(errors);
                return false;
            }
        });
    }

    // Save form validation
    const saveForm = document.getElementById('saveForm');
    if (saveForm) {
        saveForm.addEventListener('submit', function(e) {
            const errors = validateForm();
            if (errors.length > 0) {
                e.preventDefault();
                showValidationModal(errors);
                return false;
            }

            const reviewStatus = document.querySelector('input[name="review_status"]:checked');
            const ulasan = document.getElementById('ulasan').value;

            if (reviewStatus) {
                document.getElementById('save_review_status').value = reviewStatus.value;
            }
            document.getElementById('save_ulasan').value = ulasan;
        });
    }

    // Approval Modal functionality
    const approvalModal = document.getElementById('approvalModal');
    const approvalModalBody = document.getElementById('approvalModalBody');
    const approvalNoLinks = document.querySelectorAll('.approval-no-link');

    approvalNoLinks.forEach(link => {
        link.addEventListener('click', function() {
            const documentUrl = this.getAttribute('data-document-url');

            if (documentUrl && documentUrl !== '') {
                approvalModalBody.innerHTML = `
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuatkan dokumen...</p>
                    </div>
                `;

                setTimeout(() => {
                    approvalModalBody.innerHTML = `
                        <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Perolehan"></iframe>
                    `;
                }, 500);
            } else {
                approvalModalBody.innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tiada dokumen kelulusan perolehan tersedia</p>
                    </div>
                `;
            }
        });
    });

    if (approvalModal) {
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
    }
});
</script>
@endpush
