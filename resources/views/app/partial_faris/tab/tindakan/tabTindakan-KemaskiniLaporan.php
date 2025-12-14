<!-- Tindakan: Muat Naik Dokumen (OLD DESIGN, CONTENT ONLY) -->
<div class="card-header mb-3 pl-0">
  <h5 class="fw-bold mb-0">Tindakan: Muat Naik Dokumen</h5>
  <small class="text-muted">
    Sila muat naik Gambar Enjin Baharu serta dokumen sokongan (Surat Pengakuan &amp; Laporan).
  </small>
</div>

<!-- Gambar Enjin Baharu -->
<div class="mb-4 pl-0">
  <label class="fw-bold mb-1">Gambar Enjin Baharu <span class="text-danger">*</span></label>
  <input type="file"
         id="gambar_enjin_baharu"
         name="gambar_enjin_baharu[]"
         class="form-control"
         accept=".jpg,.jpeg,.png"
         multiple
         required>
  <div class="form-text text-muted mt-1">
     Format dibenarkan: JPG, JPEG, PNG. Saiz maksimum setiap fail: 5MB.
  </div>
</div>

<!-- Surat Pengakuan -->
<div class="mb-4 pl-0">
  <label class="fw-bold mb-1">Surat Pengakuan <span class="text-danger">*</span></label>
  <input type="file"
         id="surat_pengakuan"
         name="surat_pengakuan"
         class="form-control"
         accept=".pdf"
         required>
  <div class="form-text text-muted mt-1">
    Format dibenarkan: PDF sahaja. Saiz maksimum: 10MB.
  </div>
</div>

<!-- Laporan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-1">Laporan <span class="text-danger">*</span></label>
  <input type="file"
         id="laporan"
         name="laporan"
         class="form-control"
         accept=".pdf"
         required>
  <div class="form-text text-muted mt-1">
    Format dibenarkan: PDF sahaja. Saiz maksimum: 10MB.
  </div>
</div>
