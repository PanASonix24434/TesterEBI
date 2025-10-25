<div class="mb-3">
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Pendaftaran Vesel</label>
            <input type="text" class="form-control fs-2 fw-bold" value="{{ $vessel_no ?? 'N/A' }}" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Di Mohon Oleh</label>
            <input type="text" class="form-control fs-5" value="{{ $applicant_name ?? '-' }}" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Nama Pemilik</label>
            <input type="text" class="form-control fs-5" value="{{ $owner_name ?? '-' }}" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">No. Kad Pengenalan / No. Pendaftaran Syarikat</label>
            <input type="text" class="form-control fs-5" value="{{ $owner_ic ?? '-' }}" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Rujukan</label>
            <input type="text" class="form-control fs-5" value="{{ $reference_no ?? 'Belum dijana' }}" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Tarikh Permohonan</label>
            <input type="text" class="form-control fs-5" value="{{ $application_date ?? '-' }}" readonly>
        </div>
    </div>

    @if(isset($approval_no))
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Kelulusan</label>
            <input type="text" class="form-control fs-5" value="{{ $approval_no }}" readonly>
        </div>
    </div>
    @endif
</div>
<br>
