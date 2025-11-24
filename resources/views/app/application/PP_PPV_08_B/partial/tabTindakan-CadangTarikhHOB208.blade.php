@php
    $cadangHob = $cadangHob ?? null;
    $inspectionDateValue = old(
        'inspection_date',
        optional(optional($cadangHob)->inspection_date)->format('Y-m-d')
    );
    $inspectionTimeValue = old('inspection_time', optional($cadangHob)->inspection_time);
    $inspectionLocationValue = old('inspection_location', optional($cadangHob)->inspection_location);
    $reviewRemarksValue = old('review_remarks', optional($cadangHob)->review_remarks);
@endphp

<h5 class="fw-bold mb-0">Tindakan: Cadang Tarikh Pemeriksaan HOB</h5>
<small class="text-muted">
    Bahagian ini membolehkan anda memilih dan mengemaskini status
    semakan dokumen permohonan yang telah diterima.
</small>
<hr>

{{-- BEGIN: Semakan (disabled)
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="review_flag" id="semakan_1" value="1" onchange="handleSemakanChange()">
        <label class="form-check-label" for="semakan_1">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="review_flag" id="semakan_2" value="0" onchange="handleSemakanChange()">
        <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
    </div>
</div>
@error('review_flag')
    <div class="text-danger small mb-3">{{ $message }}</div>
@enderror
END: Semakan --}}

<div class="card-body">
    <h5 class="fw-bold mb-0">Cadangan Tarikh Pemeriksaan HOB</h5>
    <small class="text-muted">Sila pilih tarikh/massa serta lokasi pemeriksaan HOB yang dicadangkan dan masukkan ulasan.</small>
    <hr class="mb-3">

    <div class="row">
        <!-- Tarikh -->
        <div class="col-md mb-3">
            <label for="inspectionDate" class="form-label fw-bold mb-0">
                Tarikh Pemeriksaan <span class="text-danger">*</span>
            </label>
            <div class="small text-muted mb-1">Pilih tarikh pemeriksaan yang dicadangkan.</div>
            <input
                type="date"
                id="inspectionDate"
                name="inspection_date"
                class="form-control"
                value="{{ $inspectionDateValue }}"
                min="{{ \Carbon\Carbon::now()->toDateString() }}"
                required
            >
            @error('inspection_date')
                <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
        </div>

        <!-- Masa -->
        <div class="col-md mb-3">
            <label for="inspectionTime" class="form-label fw-bold mb-0">Masa Pemeriksaan</label>
            <div class="small text-muted mb-1">Nyatakan masa pemeriksaan.</div>
            <input
                type="time"
                id="inspectionTime"
                name="inspection_time"
                class="form-control"
                value="{{ $inspectionTimeValue }}"
            >
            @error('inspection_time')
                <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Lokasi -->
    <div class="col-md mb-3">
        <label for="inspectionLocation" class="form-label fw-bold mb-0">
            Lokasi Pemeriksaan <span class="text-danger">*</span>
        </label>
        <div class="small text-muted mb-1">Masukkan lokasi pemeriksaan.</div>
        <input
            type="text"
            id="inspectionLocation"
            name="inspection_location"
            class="form-control"
            value="{{ $inspectionLocationValue }}"
            required
        >
        @error('inspection_location')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
    </div>

    <!-- Ulasan -->
    <div class="mb-3">
        <label class="form-label fw-bold mb-0">Ulasan <span class="text-danger">*</span></label>
        <div class="small text-muted mb-1">Masukkan ulasan berkenaan cadangan pemeriksaan HOB.</div>
        <textarea name="review_remarks" class="form-control" rows="3" required>{{ $reviewRemarksValue }}</textarea>
        @error('review_remarks')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
    </div>
</div>

{{--  BEGIN: Penugasan Pegawai Pemeriksa (disbled) 
@php
  $usersList = collect($usersList ?? $users ?? []);
@endphp

<div class="mb-3">
  <h5 class="fw-bold mb-0">Penugasan Pegawai Pemeriksa</h5>
  <small class="text-muted">...</small>
  <hr>
  <div class="rounded p-2 border">
    <!-- table & selects removed -->
  </div>
</div>
END: Penugasan Pegawai Pemeriksa --}}




