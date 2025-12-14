<div class="mb-3">
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Pendaftaran Vesel</label>
            <input type="text" class="form-control fs-2 fw-bold" value="{{ $application->ref_no }}" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Di Mohon Oleh</label>
            <input type="text" class="form-control fs-5"  value="{{ $application->user->name }}" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Nama Pemilik</label>
            <input type="text" class="form-control fs-5" value="{{ $application->owner_name }}" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">No. Kad Pengenalan / No. Pendaftaran Syarikat</label>
            <input type="text" class="form-control fs-5" value="{{ $application->owner_ic }}" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Rujukan</label>
            <input type="text" class="form-control fs-5" value="{{ $application->ref_no }}" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Tarikh Permohonan</label>
            <input type="text" class="form-control fs-5" value={{ $application->created_at->format('d/m/y') }} readonly>
        </div>
    </div>
</div>
<br>
