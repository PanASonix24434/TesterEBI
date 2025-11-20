<div class="application-summary mb-4">
    <div class="row g-3 mb-2">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Pendaftaran Vesel</label>
            <input type="text" class="form-control fs-2 fw-bold" value="{{ $permohonan->vessel_no ?? '—' }}" readonly>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold">Di Mohon Oleh</label>
            <input type="text" class="form-control fs-5" value="{{ data_get($permohonan, 'pengurus_nama', data_get($permohonan, 'pemohon_nama', 'Pemohon')) }}" readonly>
        </div>
    </div>

    <div class="row g-3 mb-2">
        <div class="col-md-6">
            <label class="form-label fw-bold">Nama Pemilik</label>
            <input type="text" class="form-control fs-5" value="{{ data_get($permohonan, 'pemilik_nama', data_get($permohonan, 'pemohon_nama', 'Tidak tersedia')) }}" readonly>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Kad Pengenalan / No. Pendaftaran Syarikat</label>
            <input type="text" class="form-control fs-5" value="{{ data_get($permohonan, 'pemilik_nokp', data_get($permohonan, 'pemohon_nokp', 'Tidak tersedia')) }}" readonly>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Rujukan</label>
            <input type="text" class="form-control fs-5" value="{{ $permohonan->reference_no ?? '—' }}" readonly>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold">Tarikh Permohonan</label>
            <input type="text" class="form-control fs-5"
                value="{{ optional($permohonan->application_date ?? $permohonan->submitted_at)->format('d/m/Y') ?? '—' }}" readonly>
        </div>
    </div>
</div>

