@php
  /** @var \App\Models\PP_PPV_04_B\Ppv04bApplyDateHobOne|null $pindaHob */
  $inspectionConfirm         = old('inspection_confirm_flag', optional($pindaHob)->inspection_confirm_flag);
  $inspectionDateRaw         = optional($pindaHob)->inspection_date;
  $inspectionDate            = $inspectionDateRaw ? \Carbon\Carbon::parse($inspectionDateRaw)->format('d M Y') : null;
  $inspectionTimeRaw         = optional($pindaHob)->inspection_time;
  $inspectionTime            = $inspectionTimeRaw ? \Carbon\Carbon::parse($inspectionTimeRaw)->format('h:i A') : null;
  $inspectionLocation        = optional($pindaHob)->inspection_location;
  $inspectionDateNewRaw      = optional($pindaHob)->inspection_date_new;
  $inspectionTimeNewRaw      = optional($pindaHob)->inspection_time_new;
  $inspectionLocationNewRaw  = optional($pindaHob)->inspection_location_new;
  $dateNew                   = old('inspection_date_new', $inspectionDateNewRaw ? \Carbon\Carbon::parse($inspectionDateNewRaw)->format('Y-m-d') : null);
  $timeNew                   = old('inspection_time_new', $inspectionTimeNewRaw ? \Carbon\Carbon::parse($inspectionTimeNewRaw)->format('H:i') : null);
  $locationNew               = old('inspection_location_new', $inspectionLocationNewRaw ?? null);
  // $kcBioSelected            = old('kc_bio_id', optional($pindaHob)->kc_bio_id);
  $finalRemarks             = old('final_remarks', optional($pindaHob)->final_remarks);
@endphp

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
        <td>
          @php
            $dateTimeDisplay = trim(collect([$inspectionDate, $inspectionTime])->filter()->implode(', '));
          @endphp
          {{ $dateTimeDisplay !== '' ? $dateTimeDisplay : 'Tiada maklumat' }}
        </td>
      </tr>
      <tr>
        <td class="col-md-4 table-primary ">Lokasi Pemeriksaan</td>
        <td>{{ $inspectionLocation ?: 'Tiada maklumat' }}</td>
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
    <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_sah" value="sah" {{ $inspectionConfirm === 'sah' ? 'checked' : '' }} required>
    <label class="form-check-label" for="tarikh_sah">Sah</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_pinda" value="pinda" {{ $inspectionConfirm === 'pinda' ? 'checked' : '' }}>
    <label class="form-check-label" for="tarikh_pinda">Pinda</label>
  </div>
</div>
@error('inspection_confirm_flag')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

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
             value="{{ $dateNew }}"
             min="{{ \Carbon\Carbon::now()->toDateString() }}">
      @error('inspection_date_new')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror

    </div>
    <div class="col-md-6">
      <input type="time"
             class="form-control"
             id="inspection_time_new"
             name="inspection_time_new"
             value="{{ $timeNew }}">
      @error('inspection_time_new')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror

    </div>
  </div>
<!-- Lokasi Pemeriksaan (baru) -->
  <div class="row mb-3">
    <div class="col-md-12">
      <input type="text"
             class="form-control"
             id="inspection_location_new"
             name="inspection_location_new"
             value="{{ $locationNew }}"
             placeholder="Masukkan lokasi pemeriksaan baharu (cth: Jeti Nelayan Kuala Perlis)">
      @error('inspection_location_new')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror

    </div>
  </div>
</div>

{{-- list senarai pegawai pemeriksaan  --}}
<!-- Senarai Pegawai Pemeriksaan (safe to render without $users) -->
{{-- @php
  /**
   * @var \Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Collection|array|null $usersList
   * @var \Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Collection|array|null $users
   */
  $usersList = collect($usersList ?? $users ?? []);
@endphp

<div class="mt-3">
  <label class="form-label fw-bold d-block mb-2">Senarai Jemputan</label>

  <table class="table" style="table-layout: fixed; width: 100%;">
    <tbody>
      <tr>
        <th colspan="2" class="table-primary">Pengerusi:</th>
      </tr>
      <tr>
        <td style="width: 30%;">
          <label for="kc_bio_select" class="mb-0">KC BIO</label>
        </td>
        <td style="width: 70%;">
          <select name="kc_bio_id" id="kc_bio_select" class="form-control">

            @if($usersList->isEmpty())
              <option value="" selected>Tiada pilihan tersedia</option>
            @else
              <option value="">Pilihan Nama</option>
              @foreach($usersList as $user)
                <option value="{{ $user->id }}" {{ $kcBioSelected == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>              @endforeach
            @endif
          </select>
          @error('kc_bio_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
          
        </td>
      </tr>
    </tbody>
  </table>
</div> --}}

<!-- Ulasan Tambahan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan Tambahan</label><br>
  <small class="text-muted">Ruangan tambahan sekiranya terdapat catatan lanjut berkaitan tindakan pinda tarikh HOB.</small>
</div>
<textarea name="final_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan tambahan...">{{ $finalRemarks }}</textarea>
@error('final_remarks')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror



<script>
(function () {
  const rSah                  = document.getElementById('tarikh_sah');
  const rPinda                = document.getElementById('tarikh_pinda');
  const wrap                  = document.getElementById('pindaTarikhSection');
  const dateInput             = document.getElementById('inspection_date_new');
  const timeInput             = document.getElementById('inspection_time_new');
  const locationInput         = document.getElementById('inspection_location_new');
  const defaultInspectionDate = @json($inspectionDateRaw ?? null);
  const defaultInspectionTime = @json($inspectionTimeRaw ?? null);
  const defaultInspectionLocation = @json($inspectionLocation ?? null);

  function pad(n) { return String(n).padStart(2, '0'); }
  function todayForInput() {
    const d = new Date();
    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
  }
  function setMinDate() {
    if (dateInput) dateInput.min = todayForInput();
  }
  function formatTimeForInput(value) {
    if (!value) return '';
    const [hours = '', minutes = ''] = String(value).split(':');
    if (!hours) return '';
    return `${pad(hours)}:${pad(minutes || '00')}`;
  }
  function applyConfirmedValues() {
    if (dateInput) {
      dateInput.value = defaultInspectionDate ?? '';
    }
    if (timeInput) {
      timeInput.value = formatTimeForInput(defaultInspectionTime);
    }
    if (locationInput) {
      locationInput.value = defaultInspectionLocation ?? '';
    }
  }
  function sync() {
    const isPinda = Boolean(rPinda && rPinda.checked);
    if (wrap) wrap.style.display = isPinda ? 'block' : 'none';

    if (dateInput) dateInput.required = isPinda;
    if (timeInput) timeInput.required = isPinda;
    if (!isPinda) {
      applyConfirmedValues();
    }
  }

  if (rSah)   rSah.addEventListener('change', sync);
  if (rPinda) rPinda.addEventListener('change', sync);

  setMinDate();
  sync();
})();
</script>
