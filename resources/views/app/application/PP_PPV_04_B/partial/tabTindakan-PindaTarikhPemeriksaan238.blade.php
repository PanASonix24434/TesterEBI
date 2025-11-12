@php
  /** @var \App\Models\Ppv04bApplyDateLpi|null $applyDateLpi */
  $applyDateLpi        = $applyDateLpi ?? null;
  $inspectionConfirm   = old('inspection_confirm_flag_two', optional($applyDateLpi)->inspection_confirm_flag_two);
  $dateNewTwo          = old('inspection_date_new_two', optional(optional($applyDateLpi)->inspection_date_new_two)->format('Y-m-d'));
  $timeNewTwo          = old('inspection_time_new_two', optional($applyDateLpi)->inspection_time_new_two);
  $locationNewTwo      = old('inspection_location_new_two', optional($applyDateLpi)->inspection_location_new_two);
  $remarksTwo          = old('inspection_change_remarks_two', optional($applyDateLpi)->inspection_change_remarks_two);
  // /** @var \Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Collection|array|null $usersList */
  // $usersList = collect($usersList ?? []);
  // $inspectionOfficerOne   = old('inspection_officer_one', optional($applyDateLpi)->inspection_officer_one);
  // $inspectionOfficerTwo   = old('inspection_officer_two', optional($applyDateLpi)->inspection_officer_two);
  // $inspectionOfficerThree = old('inspection_officer_three', optional($applyDateLpi)->inspection_officer_three);

  $proposedDateOne     = optional(optional($applyDateLpi)->inspection_date_new_one)->format('d M Y');
  $proposedTimeOne     = optional($applyDateLpi)->inspection_time_new_one
      ? \Carbon\Carbon::parse($applyDateLpi->inspection_time_new_one)->format('h:i A')
      : null;
  $proposedLocationOne = optional($applyDateLpi)->inspection_location_one;

  $proposedDateTimeOne = $proposedDateOne || $proposedTimeOne
      ? trim(($proposedDateOne ?? '') . ($proposedTimeOne ? ($proposedDateOne ? ', ' : '') . $proposedTimeOne : ''))
      : '-';
@endphp

<!-- Pinda Tarikh Pemeriksaan Vesel -->
<h5 class="fw-bold mb-0">Tindakan: Pinda Tarikh Pemeriksaan Vesel & Peralatan</h5>
<small class="text-muted">Semak tarikh cadangan dan, jika perlu, lakukan pindaan tarikh pemeriksaan vesel.</small>
<hr>

<!-- Paparan: Tarikh Cadangan (readonly dummy) -->
<div class="p-1 mb-3 rounded border">
  <table class="table table-borderless mb-0">
    <tbody>
      <tr>
        <td class="col-md-4 table-primary">Tarikh & Masa Cadangan</td>
        <td>{{ $proposedDateTimeOne }}</td>
      </tr>
      <tr>
        <td class="col-md-4 table-primary">Lokasi Pemeriksaan</td>
        <td>{{ $proposedLocationOne ?? '-' }}</td>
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
    <input class="form-check-input" type="radio" name="inspection_confirm_flag_two" id="inspection_confirm_flag_two_sah" value="sah" {{ $inspectionConfirm === 'sah' ? 'checked' : '' }} required>
    <label class="form-check-label" for="inspection_confirm_flag_two_sah">Sah</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="inspection_confirm_flag_two" id="inspection_confirm_flag_two_pinda" value="pinda" {{ $inspectionConfirm === 'pinda' ? 'checked' : '' }}>
    <label class="form-check-label" for="inspection_confirm_flag_two_pinda">Pinda</label>
  </div>
</div>
@error('inspection_confirm_flag_two')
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
             id="inspection_date_new_two"
             name="inspection_date_new_two"
             value="{{ $dateNewTwo }}"
             min="{{ \Carbon\Carbon::now()->toDateString() }}">
      @error('inspection_date_new_two')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>
    <div class="col-md-6">
      <input type="time"
             class="form-control"
             id="inspection_time_new_two"
             name="inspection_time_new_two"
             value="{{ $timeNewTwo }}">
      @error('inspection_time_new_two')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>
  </div>
<!-- Lokasi Pemeriksaan (baru) -->
  <div class="row mb-3">
    <div class="col-md-12">
      <input type="text"
             class="form-control"
             id="inspection_location_new_two"
             name="inspection_location_new_two"
             value="{{ $locationNewTwo }}"
             placeholder="Masukkan lokasi pemeriksaan baharu (cth: Jeti Nelayan Kuala Perlis)">
             @error('inspection_location_new_two')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>
  </div>

  {{-- <div class="row g-3 mb-3">
    <div class="col-md-4">
      <label for="inspection_officer_one" class="form-label fw-bold">Nama Pegawai Pemeriksa 1 <span class="text-danger">*</span></label>
      <select class="form-select"
              id="inspection_officer_one"
              name="inspection_officer_one">
        @if($usersList->isEmpty())
          <option value="" selected>Tiada pilihan tersedia</option>
        @else
          <option value="">Pilihan Nama</option>
          @foreach($usersList as $user)
            <option value="{{ $user->id }}" {{ (string) $inspectionOfficerOne === (string) $user->id ? 'selected' : '' }}>
              {{ $user->name }}
            </option>
          @endforeach
        @endif
      </select>
      @error('inspection_officer_one')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-md-4">
      <label for="inspection_officer_two" class="form-label fw-bold">Nama Pegawai Pemeriksa 2 <span class="text-danger">*</span></label>
      <select class="form-select"
              id="inspection_officer_two"
              name="inspection_officer_two">
        @if($usersList->isEmpty())
          <option value="" selected>Tiada pilihan tersedia</option>
        @else
          <option value="">Pilihan Nama</option>
          @foreach($usersList as $user)
            <option value="{{ $user->id }}" {{ (string) $inspectionOfficerTwo === (string) $user->id ? 'selected' : '' }}>
              {{ $user->name }}
            </option>
          @endforeach
        @endif
      </select>
      @error('inspection_officer_two')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-md-4">
      <label for="inspection_officer_three" class="form-label fw-bold">Nama Pegawai Pemeriksa 3 <span class="text-danger">*</span></label>
      <select class="form-select"
              id="inspection_officer_three"
              name="inspection_officer_three">
        @if($usersList->isEmpty())
          <option value="" selected>Tiada pilihan tersedia</option>
        @else
          <option value="">Pilihan Nama</option>
          @foreach($usersList as $user)
            <option value="{{ $user->id }}" {{ (string) $inspectionOfficerThree === (string) $user->id ? 'selected' : '' }}>
              {{ $user->name }}
            </option>
          @endforeach
        @endif
      </select>
      @error('inspection_officer_three')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>
  </div> --}}
</div>


<!-- Ulasan -->
<div class="mb-2 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan pengesahan/pindaan tarikh ini.</small>
</div>
<textarea name="inspection_change_remarks_two" id="inspection_change_remarks_two" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required>{{ $remarksTwo }}</textarea>
@error('inspection_change_remarks_two')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<script>
(function () {
  const rSah    = document.getElementById('inspection_confirm_flag_two_sah');
  const rPinda  = document.getElementById('inspection_confirm_flag_two_pinda');
  const wrap    = document.getElementById('pindaTarikhSection');

  const dateInput = document.getElementById('inspection_date_new_two');
  const timeInput = document.getElementById('inspection_time_new_two');
  const locInput  = document.getElementById('inspection_location_new_two');
  const officerOneInput   = document.getElementById('inspection_officer_one');
  const officerTwoInput   = document.getElementById('inspection_officer_two');
  const officerThreeInput = document.getElementById('inspection_officer_three');

  function pad(n) { return String(n).padStart(2, '0'); }
  function todayForInput() {
    const d = new Date();
    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
  }
  function setMinDate() {
    if (dateInput) dateInput.min = todayForInput();
  }

  function sync() {
    const isPinda = !!(rPinda && rPinda.checked);

    if (wrap) wrap.style.display = isPinda ? 'block' : 'none';

    if (dateInput) dateInput.required = isPinda;
    if (timeInput) timeInput.required = isPinda;
    if (locInput)  locInput.required  = isPinda;
    if (officerOneInput)   officerOneInput.required   = isPinda;
    if (officerTwoInput)   officerTwoInput.required   = isPinda;
    if (officerThreeInput) officerThreeInput.required = isPinda;
  }

  if (rSah)   rSah.addEventListener('change', sync);
  if (rPinda) rPinda.addEventListener('change', sync);

  setMinDate();
  sync();
})();
</script>
