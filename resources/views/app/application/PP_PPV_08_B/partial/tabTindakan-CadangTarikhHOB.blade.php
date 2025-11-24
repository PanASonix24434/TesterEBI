

<h5 class="fw-bold mb-0">Tindakan: Cadang Tarikh Pemeriksaan HOB</h5>
<small class="text-muted">
    Bahagian ini membolehkan anda memilih dan mengemaskini status
    semakan dokumen permohonan yang telah diterima.
</small>
<hr>

<!-- Semakan -->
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

<!-- Cadangan Tarikh Pemeriksaan Vesel (only when 'Lengkap') -->
<div id="inspectionDateSection" style="display:none;">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">
            Cadangan Tarikh Pemeriksaan HOB <span class="text-danger">*</span>
        </label><br>
        <small class="text-muted">Masukkan tarikh cadangan untuk pemeriksaan HOB</small>
    </div>

    <input type="date" name="inspection_date" id="dateCadang" class="form-control mb-4" min="{{ \Carbon\Carbon::now()->toDateString() }}">
</div>


<!-- Pengesahan Lokasi -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Pengesahan Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sahkan lokasi cadangan atau pilih untuk meminda lokasi pemeriksaan vesel.</small>
</div>
<div class="d-flex mb-4 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="lokasi_confirm_flag" id="lokasi_sah" value="sah" required>
    <label class="form-check-label" for="lokasi_sah">Sah</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="lokasi_confirm_flag" id="lokasi_pinda" value="pinda">
    <label class="form-check-label" for="lokasi_pinda">Pinda</label>
  </div>
</div>

<!-- Penugasan Pegawai Pemeriksa -->
<div class="mb-3">
  <h5 class="fw-bold mb-0">Penugasan Pegawai Pemeriksa</h5>
  <small class="text-muted">Pilih pegawai berdasarkan peranan yang disenaraikan. Hanya pegawai tersenarai boleh dipilih.</small>
  <hr>
  <div class="rounded p-2 border">
    <table class="table table-borderless align-middle mb-0">
      <thead class="table-primary">
        <tr>
          <th class="col-md-3">Peranan</th>
          <th>Pegawai (mengikut peranan)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="table-primary">Ketua Pemeriksa <span class="text-danger">*</span></td>
          <td>
            <select class="form-select" name="assigned_officers[ketua]" required>
              <option selected disabled>Sila pilih pegawai</option>
              <option value="PEG001">Encik Ahmad</option>
              <option value="PEG002">Puan Zainab</option>
            </select>
          </td>
        </tr>
        <tr>
          <td class="table-primary">Pemeriksa (Teknikal) <span class="text-danger">*</span></td>
          <td>
            <select class="form-select" name="assigned_officers[teknikal]" required>
              <option selected disabled>Sila pilih pegawai</option>
              <option value="PEG003">Tuan Rahman</option>
              <option value="PEG004">Encik Faizal</option>
            </select>
          </td>
        </tr>
        <tr>
          <td class="table-primary">Pemeriksa (Keselamatan) <span class="text-danger">*</span></td>
          <td>
            <select class="form-select" name="assigned_officers[keselamatan]" required>
              <option selected disabled>Sila pilih pegawai</option>
              <option value="PEG005">Cik Nurul</option>
              <option value="PEG006">Encik Hafiz</option>
            </select>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..."></textarea>

<script>
    function handleSemakanChange() {
        const selected = document.querySelector('input[name="review_flag"]:checked');
        const show = selected && selected.value === '1'; // '1' = Lengkap
        const section = document.getElementById('inspectionDateSection');
        const dateInput = document.getElementById('dateCadang');

        section.style.display = show ? 'block' : 'none';
        if (!show && dateInput) dateInput.value = '';
    }

    // Fallback: ensure min date is today even if Blade not applied
    (function ensureMinToday() {
        const dateInput = document.getElementById('dateCadang');
        if (!dateInput) return;
        const today = new Date().toISOString().split('T')[0];
        if (!dateInput.getAttribute('min')) dateInput.setAttribute('min', today);
    })();

    // If page loads with a preselected value (e.g., when editing), reflect it:
    handleSemakanChange();
</script>
