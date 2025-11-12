<fieldset disabled>

    <div class="disable">
        <div class="mb-3">
            <div class="row mb-3">
                <div class="col-md-6">
                    @if (!$application->vessel_id)
                        <label class="form-label fw-bold">No. Perolehan</label>
                        <input type="text" class="form-control fs-2 fw-bold" value="{{ $application->procurement->procurement_reference_no ?? '-' }}" readonly>
                    @else
                        <label class="form-label fw-bold">No. Pendaftaran Vesel</label>
                        <input type="text" class="form-control fs-2 fw-bold" value="{{ $vessel->registration_no ?? '-' }}" readonly>
                    @endif

                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Di Mohon Oleh</label>
                    <input type="text" class="form-control fs-5"
                        value="{{ ($vessel->user_id ?? null) === ($application->user_id ?? null)
                            ? 'PEMILIK: ' . ($vessel->user->name ?? ($vessel->owner_name ?? '—'))
                            : 'BUKAN PEMILIK: ' . ($application->user->name ?? '—') }}"
                        readonly>
                </div>

            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Nama Pemilik</label>
                    <input type="text" class="form-control fs-5" value="{{ $user->name ?? '-' }}" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">No. Kad Pengenalan / No. Pendaftaran Syarikat</label>
                    <input type="text" class="form-control fs-5" value="{{ $user->username ?? '-' }}" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">No. Rujukan</label>
                    <input type="text" class="form-control fs-5" value="{{ $application->reference_no ?? '-' }}" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Tarikh Permohonan</label>
                    <input type="text" class="form-control fs-5" value="{{ $application->created_at ?? '-' }}" readonly>
                </div>
            </div>

        </div>
    </div>
    <br>
</fieldset>
