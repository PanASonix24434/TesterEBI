<!-- Pinda Tarikh Pemeriksaan Vesel -->
<h5 class="fw-bold mb-0">Tindakan: Pinda Tarikh HOB</h5>
<small class="text-muted">Semak tarikh & masa cadangan dan, jika perlu, lakukan pindaan tarikh HOB.</small>
<hr>



<!-- Paparan: Tarikh Cadangan (readonly dummy) -->
<div class="p-1 mb-3 rounded border">
  <table class="table table-borderless mb-0">
    <tbody>
      <tr>
        <td class="col-md-4 table-primary ">Tarikh & Masa Cadangan</td>
        <td>15 Sept 2025, 10:30 AM</td>
      </tr>
    </tbody>
  </table>
</div>



<!-- Pengesahan Tarikh -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Pengesahan Tarikh <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sahkan tarikh cadangan atau pilih untuk meminda tarikh pemeriksaan vesel.</small>
</div>

<div class="d-flex mb-4 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_sah" value="sah" {{ old('inspection_confirm_flag') === 'sah' ? 'checked' : '' }} required>
    <label class="form-check-label" for="tarikh_sah">Sah</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_pinda" value="pinda" {{ old('inspection_confirm_flag') === 'pinda' ? 'checked' : '' }}>
    <label class="form-check-label" for="tarikh_pinda">Pinda</label>
  </div>
</div>

<!-- Pinda Tarikh Pemeriksaan Vesel Baharu (muncul jika 'Pinda') -->
<div id="pindaTarikhSection" style="display: none;">
  <div class="mb-2 pl-0">
    <label class="fw-bold mb-0">Pinda Tarikh Pemeriksaan Vesel & Peralatan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Pilih tarikh & masa baharu untuk pemeriksaan. Tarikh lampau tidak dibenarkan.</small>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
      <input type="date"
             class="form-control"
             id="inspection_date_new"
             name="inspection_date_new"
             value="{{ old('inspection_date_new') }}"
             min="">
    </div>
    <div class="col-md-6">
      <input type="time"
             class="form-control"
             id="inspection_time_new"
             name="inspection_time_new"
             value="{{ old('inspection_time_new') }}">
    </div>
  </div>
<!-- Lokasi Pemeriksaan (baru) -->
  <div class="row mb-3">
    <div class="col-md-12">
      <input type="text"
             class="form-control"
             id="inspection_location_new"
             name="inspection_location_new"
             value="{{ old('inspection_location_new') }}"
             placeholder="Masukkan lokasi pemeriksaan baharu (cth: Jeti Nelayan Kuala Perlis)">
    </div>
  </div>
</div>


<!-- Ulasan -->
<div class="mb-2 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan pengesahan/pindaan tarikh ini.</small>
</div>
<textarea name="inspection_change_remarks" id="inspection_change_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required>{{ old('inspection_change_remarks') }}</textarea>

<script>
(function () {
  const rSah   = document.getElementById('tarikh_sah');
  const rPinda = document.getElementById('tarikh_pinda');
  const wrap   = document.getElementById('pindaTarikhSection');
  const dateInput  = document.getElementById('inspection_date_new');
  const timeInput  = document.getElementById('inspection_time_new');
  const remarks    = document.getElementById('inspection_change_remarks');

  function pad(n) { return String(n).padStart(2, '0'); }
  function todayForInput() {
    const d = new Date();
    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
  }
  function setMinDate() {
    if (dateInput) dateInput.min = todayForInput();
  }

  function sync() {
    const isPinda = rPinda.checked;
    wrap.style.display = isPinda ? 'block' : 'none';

    if (dateInput) dateInput.required = isPinda;
    if (timeInput) timeInput.required = isPinda;
    if (!isPinda) {
      if (dateInput) dateInput.value = '';
      if (timeInput) timeInput.value = '';
    }
  }

  if (rSah)   rSah.addEventListener('change', sync);
  if (rPinda) rPinda.addEventListener('change', sync);

  setMinDate();
  sync();
})();
</script>

