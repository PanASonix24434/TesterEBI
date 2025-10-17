@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan Aktiviti Sijil Laluan Pelayaran (SLP)</h3>
                        <small>Permohonan Vesel MPPI (Bina Baru Dalam Negara) - FA(D)</small>
                    </div>
                </div>
                <div class="col-md-6"></div>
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
                <form method="POST" action="{{ route('mppi-vessel-application-bdn.slp-activity-review.submit', $application->id) }}" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Review Decision -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Memerlukan SLP?</label>
                        <div class="mt-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="review_status" id="lulus" value="1" 
                                    {{ old('review_status', $log->review_flag ?? '') == '1' ? 'checked' : '' }} onclick="toggleUlasan()" required>
                                <label class="form-check-label" for="lulus">
                                    Ya
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="review_status" id="tidak_lulus" value="0" 
                                    {{ old('review_status', $log->review_flag ?? '') == '0' ? 'checked' : '' }} onclick="toggleUlasan()" required>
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
                    <div class="form-group mb-4" id="ulasanDiv" style="display: none;">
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
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-check"></i> Hantar
                        </button>
                    </div>
                </form>
                
                <!-- Hidden form for save draft -->
                <form id="saveForm" method="POST" action="{{ route('mppi-vessel-application-bdn.slp-activity-review.save', $application->id) }}" style="display: none;">
                    @csrf
                    <input type="hidden" name="review_status" id="save_review_status">
                    <input type="hidden" name="ulasan" id="save_ulasan">
                </form>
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
// Toggle ulasan field visibility
function toggleUlasan() {
    const ulasanDiv = document.getElementById("ulasanDiv");
    const tidakLulus = document.getElementById("tidak_lulus").checked;

    if (tidakLulus) {
        ulasanDiv.style.display = "block";
        document.getElementById("ulasan").required = true;
    } else {
        ulasanDiv.style.display = "none";
        document.getElementById("ulasan").required = false;
        document.getElementById("ulasan").value = "";
    }
}

// Copy form data to save form before submission
document.getElementById('saveForm').addEventListener('submit', function(e) {
    const reviewStatus = document.querySelector('input[name="review_status"]:checked');
    const ulasan = document.getElementById('ulasan').value;
    
    if (reviewStatus) {
        document.getElementById('save_review_status').value = reviewStatus.value;
    }
    document.getElementById('save_ulasan').value = ulasan;
});

// Form validation before submit
document.querySelector('form').addEventListener('submit', function(e) {
    const reviewStatus = document.querySelector('input[name="review_status"]:checked');
    
    if (!reviewStatus) {
        e.preventDefault();
        alert('Sila pilih semakan.');
        return false;
    }
    
    if (reviewStatus.value === '0') {
        const ulasan = document.getElementById("ulasan").value.trim();
        
        if (!ulasan) {
            e.preventDefault();
            alert('Sila masukkan ulasan untuk semakan tidak lengkap.');
            return false;
        }
    }
});

// Initialize the state when the page loads
document.addEventListener('DOMContentLoaded', function() {
    toggleUlasan(); // Initialize ulasan field visibility based on current selection
});
</script>
@endpush
