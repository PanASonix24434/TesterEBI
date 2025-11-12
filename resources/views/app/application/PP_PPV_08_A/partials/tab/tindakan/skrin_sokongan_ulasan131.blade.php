@php
    $currentReviewStatus = (string) old('review_status', $log->review_flag ?? '');
    $currentSupportFlag = old('support_flag', is_null($log->support_flag ?? null) ? '' : ($log->support_flag ? '1' : '0'));
    $currentRemarks = old('remarks', $log->remarks ?? '');
@endphp

<!-- Sokongan & Ulasan (OLD DESIGN) -->
<div class="card-header mb-3 pl-0">
  <h5 class="fw-bold mb-0">Tindakan: Sokongan &amp; Ulasan</h5>
  <small class="text-muted">
    Pilih keputusan semakan dan, jika lengkap, nyatakan sokongan beserta ulasan.
  </small>
</div>

<!-- Semakan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-2 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="review_status" id="semakanLengkap_sokongan" value="1" required @checked($currentReviewStatus === '1')>
    <label class="form-check-label" for="semakanLengkap_sokongan">Lengkap</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="review_status" id="semakanTidakLengkap_sokongan" value="0" required @checked($currentReviewStatus === '0')>
    <label class="form-check-label" for="semakanTidakLengkap_sokongan">Tidak Lengkap</label>
  </div>
</div>
@error('review_status')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<!-- Sokongan (muncul hanya jika Semakan = Lengkap) -->
<div id="sokonganSection" style="display: none;">
  <div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
  </div>

  <div class="d-flex mb-2 gap-4">
    <div class="form-check">
      <input class="form-check-input" type="radio" name="support_flag" id="sokong_ya" value="1" @checked($currentSupportFlag === '1')>
      <label class="form-check-label" for="sokong_ya">Sokong</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="support_flag" id="sokong_tidak" value="0" @checked($currentSupportFlag === '0')>
      <label class="form-check-label" for="sokong_tidak">Tidak Sokong</label>
    </div>
  </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan</label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan...">{{ $currentRemarks }}</textarea>
@error('remarks')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<script>
  (function () {
    const semakanLengkap = document.getElementById('semakanLengkap_sokongan');
    const semakanTidak   = document.getElementById('semakanTidakLengkap_sokongan');
    const section        = document.getElementById('sokonganSection');
    const sokongYa       = document.getElementById('sokong_ya');
    const sokongTidak    = document.getElementById('sokong_tidak');
    const sokonganRadios = [sokongYa, sokongTidak];

    function syncSokonganVisibility() {
      const lengkap = semakanLengkap.checked;
      section.style.display = lengkap ? 'block' : 'none';

      // Jadikan "Sokongan" wajib hanya bila Semakan = Lengkap
      sokonganRadios.forEach(r => {
        r.required = lengkap;
        if (!lengkap) {
          r.checked = false; // kosongkan pilihan bila tidak lengkap
        }
      });
    }

    [semakanLengkap, semakanTidak].forEach(function (radio) {
      if (radio) {
        radio.addEventListener('change', syncSokonganVisibility);
      }
    });

    // Init on load (jika ada nilai sedia ada)
    syncSokonganVisibility();
  })();
</script>
