<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-white">Maklumat Pemohon</h5>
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
            <div class="col-12 text-center mt-3">
                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#vesselPicModal">
                    Lihat Gambar Vesel
                </button>
            </div>
        </div>
    </div>
</div>


{{-- <div class="mb-3">
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Pendaftaran Vesel</label>
            <input type="text" class="form-control fs-2 fw-bold" value="VES1234" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Di Mohon Oleh</label>
            <input type="text" class="form-control fs-5" {{-- value="Pemilik "  --} value=" Pengurus Vesel : ALI BIN ABU" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Nama Pemilik</label>
            <input type="text" class="form-control fs-5" value="ABC Marine Sdn Bhd" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">No. Kad Pengenalan / No. Pendaftaran Syarikat</label>
            <input type="text" class="form-control fs-5" value="900101-14-5678" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Rujukan</label>
            <input type="text" class="form-control fs-5" value="RUJ-2025-001" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Tarikh Permohonan</label>
            <input type="text" class="form-control fs-5" value="2025-08-21 10:30:00" readonly>
        </div>
    </div>

    <!-- Hanya untuk modul Perolehan & Pendaftaran-->
    {{-- <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Kelulusan /Perolehan</label>
            <input type="text" class="form-control fs-5" value="RUJ-2025-001" readonly>
        </div>

    </div> --}
</div>
<br> --}}
