@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Aktiviti Sijil Laluan Pelayaran (SLP)</h3>
                        <small>Permohonan Vesel MPPI (Bina Baru Dalam Negara) - Pemohon</small>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>

        <!-- Main Form Card -->
        <div class="card mb-4">
            <div class="card-header bg-primary">
                <h4 class="mb-0" style="color:white;">Borang Aktiviti SLP</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('mppi-vessel-application-bdn.slp-activity-declaration.submit', $application->id) }}" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Sijil Laluan Pelayaran (SLP) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Perlu Sijil Laluan Pelayaran (SLP)? <span class="text-danger">*</span></label>
                        <div class="mt-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="keperluan_SLP" id="perlu" value="Perlu" 
                                    {{ old('keperluan_SLP') == 'Perlu' ? 'checked' : '' }} onclick="toggleFormFields()" required>
                                <label class="form-check-label" for="perlu">
                                    Perlu
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="keperluan_SLP" id="tidakperlu" value="Tidak Perlu" 
                                    {{ old('keperluan_SLP') == 'Tidak Perlu' ? 'checked' : '' }} onclick="toggleFormFields()" required>
                                <label class="form-check-label" for="tidakperlu">
                                    Tidak Perlu
                                </label>
                            </div>
                        </div>
                        @error('keperluan_SLP')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tujuan Aktiviti -->
                    <div class="form-group mb-4" id="tujuanAktivitiDiv" style="display: none;">
                        <label for="tujuan_aktiviti" class="form-label fw-bold">1. Tujuan Aktiviti</label>
                        <input type="text" class="form-control @error('tujuan_aktiviti') is-invalid @enderror" 
                            id="tujuan_aktiviti" name="tujuan_aktiviti" 
                            value="{{ old('tujuan_aktiviti') }}" 
                            placeholder="Masukkan tujuan aktiviti">
                        @error('tujuan_aktiviti')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Destinasi -->
                    <div class="mb-4" id="destinasiDiv" style="display: none;">
                        <h5 class="fw-bold mb-3">2. Destinasi</h5>
                        <div class="row" id="destinasiFields">
                            <!-- Dari -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="destinasi_dari" class="form-label fw-bold">Dari</label>
                                    <input type="text" class="form-control @error('destinasi_dari') is-invalid @enderror" 
                                        id="destinasi_dari" name="destinasi_dari" 
                                        value="{{ old('destinasi_dari') }}" 
                                        placeholder="Masukkan lokasi asal">
                                    @error('destinasi_dari')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Ke -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="destinasi_ke" class="form-label fw-bold">Ke</label>
                                    <input type="text" class="form-control @error('destinasi_ke') is-invalid @enderror" 
                                        id="destinasi_ke" name="destinasi_ke" 
                                        value="{{ old('destinasi_ke') }}" 
                                        placeholder="Masukkan lokasi destinasi">
                                    @error('destinasi_ke')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-paper-plane"></i> Hantar
                        </button>
                    </div>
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
</style>
@endpush

@push('scripts')
<script>
function toggleFormFields() {
    const tujuanAktivitiDiv = document.getElementById("tujuanAktivitiDiv");
    const destinasiDiv = document.getElementById("destinasiDiv");
    const destinasiFields = document.getElementById("destinasiFields");

    const perlu = document.getElementById("perlu").checked;
    const tidakPerlu = document.getElementById("tidakperlu").checked;

    // Show the form fields only if 'Perlu' is selected
    if (perlu) {
        tujuanAktivitiDiv.style.display = "block";
        destinasiDiv.style.display = "block";
        destinasiFields.style.display = "block";
        
        // Make fields required when shown
        document.getElementById("tujuan_aktiviti").required = true;
        document.getElementById("destinasi_dari").required = true;
        document.getElementById("destinasi_ke").required = true;
    } else {
        tujuanAktivitiDiv.style.display = "none";
        destinasiDiv.style.display = "none";
        destinasiFields.style.display = "none";
        
        // Remove required when hidden and clear values
        document.getElementById("tujuan_aktiviti").required = false;
        document.getElementById("destinasi_dari").required = false;
        document.getElementById("destinasi_ke").required = false;
        
        // Clear the values when hidden
        document.getElementById("tujuan_aktiviti").value = "";
        document.getElementById("destinasi_dari").value = "";
        document.getElementById("destinasi_ke").value = "";
    }
}

// Form validation before submit
document.querySelector('form').addEventListener('submit', function(e) {
    const keperluanSLP = document.querySelector('input[name="keperluan_SLP"]:checked');
    
    if (!keperluanSLP) {
        e.preventDefault();
        alert('Sila pilih sama ada perlu atau tidak perlu Sijil Laluan Pelayaran (SLP).');
        return false;
    }
    
    if (keperluanSLP.value === 'Perlu') {
        const tujuanAktiviti = document.getElementById("tujuan_aktiviti").value.trim();
        const destinasiDari = document.getElementById("destinasi_dari").value.trim();
        const destinasiKe = document.getElementById("destinasi_ke").value.trim();
        
        if (!tujuanAktiviti || !destinasiDari || !destinasiKe) {
            e.preventDefault();
            alert('Sila isi semua maklumat yang diperlukan untuk aktiviti SLP.');
            return false;
        }
    }
});

// Initialize the state when the page loads
document.addEventListener('DOMContentLoaded', function() {
    toggleFormFields(); // Hide form fields if no option is selected by default
});
</script>
@endpush
