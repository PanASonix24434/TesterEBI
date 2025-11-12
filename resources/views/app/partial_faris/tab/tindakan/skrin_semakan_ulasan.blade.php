<input type="hidden" name="current_tab" value="SEMAKAN ULASAN"></input> 
 
<div class="card-header mb-3 pl-0">
  <h5 class="fw-bold mb-0">Tindakan: Semakan Ulasan</h5>
  <small class="text-muted">
    Bahagian ini membolehkan anda memilih dan mengemaskini status
    semakan dokumen permohonan yang telah diterima.
  </small>
</div>

<!-- Semakan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="review_flag" id="semakan_1" value="1" required>
    <label class="form-check-label" for="semakan_1">Lengkap</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="review_flag" id="semakan_2" value="0" >
    <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
  </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>
