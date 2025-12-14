<div class="mb-3">
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Pendaftaran Vesel</label>
            <input type="text" class="form-control fs-2 fw-bold" value="{{ $application->vessel->no_pendaftaran }}" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Di Mohon Oleh</label>
            <input type="text" class="form-control fs-5"
                value="{{ ($vessels->user_id ?? null) === ($application->user_id ?? null)
                    ? 'PEMILIK: ' . ($vessels->user->name ?? ($vessels->owner_name ?? 'â€”'))
                    : 'BUKAN PEMILIK: ' . ($application->user->name ?? 'â€”') }}"
                readonly>
        </div>

    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Nama Pemilik</label>
            <input type="text" class="form-control fs-5" value="{{ $application->user->name }}" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">No. Kad Pengenalan / No. Pendaftaran Syarikat</label>
            <input type="text" class="form-control fs-5" value="{{ $application->user->username }}" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Rujukan</label>
            <input type="text" class="form-control fs-5" value="{{ $application->ref_no }}" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Tarikh Permohonan</label>
            <input type="text" class="form-control fs-5" value="{{ $application->created_at->format('d-m-Y') }}" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">No. Kelulusan Ganti Kulit</label>
            <div class="input-group">
                <input type="text" class="form-control fs-5" value="{{ $application->approval_no ?? '-' }}" readonly>
                <button type="button" class="btn btn-outline-primary approval-no-link" 
                        data-bs-toggle="modal" 
                        data-bs-target="#approvalModal" 
                        data-document-url="{{ isset($application->general_arrangement_path) && $application->general_arrangement_path ? Storage::url($application->general_arrangement_path) : '' }}"
                        title="Lihat Dokumen Kelulusan Ganti Kulit">
                    <i class="fa fa-eye"></i> 
                </button>
            </div>
        </div>
    </div>


</div>
<br>
