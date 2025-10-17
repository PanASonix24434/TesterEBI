<div class="row">
    <div class="col-6">
        <div class="mb-3">
            <label for="name" class="form-label">Nama Pemilik Vesel</label>
            <input type="text" id="name" name="name" class="form-control" style="text-transform: uppercase" value="{{ $form?->user?->name ?? '' }}" readonly />
        </div>
    </div>
    <div class="col-6">
        <div class="mb-3">
            <label for="nokp" class="form-label">No Kad Pengenalan</label>
            <div class="input-group">
                <input type="text" name="nokp" class="form-control" id="nokp" value="{{ $form?->user?->username ?? '' }}" readonly>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-6">
        <div class="mb-3">
            <label for="created_at" class="form-label">Tarikh Permohonan</label>
            <input type="text" id="created_at" name="created_at" class="form-control" style="text-transform: uppercase" value="{{ $form?->created_at ? $form->created_at->format('d-m-Y H:i:s') : '' }}" readonly />
        </div>
    </div>
    <div class="col-6">
        <div class="mb-3">
            <label for="norujukan" class="form-label">No. Rujukan Permohonan</label>
            <div class="input-group">
                <input type="text" name="norujukan" class="form-control" id="norujukan" value="{{ $form?->ref_no ?? '' }}" readonly>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-6">
        <div class="mb-3">
            <label for="vessel_no" class="form-label">No Pendaftaran Vessel</label>
            <input type="text" id="vessel_no" name="vessel_no" class="form-control" style="text-transform: uppercase" value="{{ $form?->vessel?->vessel_no ?? '' }}"  readonly />
        </div>
    </div>
</div>
