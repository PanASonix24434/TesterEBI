<h6 class="fw-bold fs-6 text-primary border-bottom border-2 pb-1 mb-3" style="border-color: #1070d5;">
    Jadual Semula Temuduga
</h6>
<div class="mb-3">
    <label for="review" class="form-label">Ulasan Penolakan Temuduga</label>
    <textarea class="form-control" rows="7" required readonly>{{ $interview->reason }}</textarea>
    <div class="invalid-feedback d-block"></div>
</div>
<h6 class="fw-bold fs-6 text-primary border-bottom border-2 pb-1 mb-3" style="border-color: #1070d5;">
    Penetapan Semula Tarikh Temuduga
</h6>
<div class="row mb-3">
    <div class="col-md-6">
        <label for="location" class="form-label">Lokasi Temuduga</label>
        <input type="text" id="location" name="location" class="form-control form-control-sm mb-2"
            placeholder="Masukkan lokasi temuduga" required>
        <div id="locationError" class="invalid-feedback d-block"></div>
    </div>

    <div class="col-md-6">
        <label for="date" class="form-label">Tarikh & Masa Temuduga</label>
        <input type="datetime-local" id="date" name="date" class="form-control form-control-sm mb-2" required>
        <div id="dateError" class="invalid-feedback d-block"></div>
    </div>
</div>
