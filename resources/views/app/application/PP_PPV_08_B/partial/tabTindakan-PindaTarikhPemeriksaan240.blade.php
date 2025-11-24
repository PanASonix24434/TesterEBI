@php
    $faLpiConfig = $faLpiConfig ?? null;
@endphp

@if ($faLpiConfig)
    @php
        $meeting = $faLpiConfig['meetingDetails'] ?? [];
        $meetingDateRaw = $meeting['date'] ?? null;
        $meetingTimeRaw = $meeting['time'] ?? null;
        $meetingLocation = $meeting['location'] ?? null;

        $meetingDate = $meetingDateRaw ? \Illuminate\Support\Carbon::parse($meetingDateRaw) : null;
        $meetingTime = $meetingTimeRaw ? \Illuminate\Support\Carbon::parse($meetingTimeRaw) : null;

        $displayDate = $meetingDate ? $meetingDate->format('d/m/Y') : '-';
        $displayTime = $meetingTime ? $meetingTime->format('h:i A') : ($meetingTimeRaw ?: '-');

        $statusChoices = collect($faLpiConfig['statusOptions'] ?? [])
            ->map(function ($option) {
                if (is_array($option)) {
                    return $option;
                }

                return [
                    'code'  => $option->code ?? null,
                    'label' => $option->label
                        ?? $option->name_ms
                        ?? $option->name
                        ?? $option->code,
                ];
            })
            ->filter(fn ($option) => ! empty($option['code']))
            ->values();

        $applyDateRecord = $faLpiConfig['applyDateRecord'] ?? null;

        $selectedStatus = old(
            'next_status_code',
            $faLpiConfig['defaultNextStatusCode']
                ?? optional($statusChoices->first())['code']
        );

        $selectedConfirmation = old(
            'confirmation',
            optional($applyDateRecord)->inspection_confirm_flag_two ?? 'sah'
        );

        $remarksValue = old(
            'remarks',
            optional($applyDateRecord)->inspection_change_remarks_two
        );

        $statusInfo = $faLpiConfig['statusInfo'] ?? [];
        $statusDescription = $statusInfo['label']
            ?? ($statusInfo['name_ms'] ?? null)
            ?? null;

        $inspectionOfficers = collect($faLpiConfig['inspectionOfficers'] ?? [])->filter()->values();
        $submitLabel = $faLpiConfig['submitLabel'] ?? 'Simpan Keputusan';
    @endphp

    <h5 class="fw-bold mb-0">Tindakan: Sahkan Tarikh Pemeriksaan LPI</h5>
    <small class="text-muted">Pengesahan diperlukan bagi memuktamadkan jadual pemeriksaan LPI siri kedua.</small>
    <hr>

    @if (! $meetingDateRaw || ! $meetingTimeRaw || ! $meetingLocation)
        <div class="alert alert-warning">
            Maklumat tarikh, masa atau lokasi pemeriksaan tidak lengkap. Sila semak semula sebelum mengesahkan.
        </div>
    @endif

    <div class="p-1 mb-3 rounded border">
        <table class="table table-borderless mb-0">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">Tarikh Pemeriksaan</td>
                    <td>{{ $displayDate }}</td>
                </tr>
                <tr>
                    <td class="col-md-4 table-primary">Masa Pemeriksaan</td>
                    <td>{{ $displayTime }}</td>
                </tr>
                <tr>
                    <td class="col-md-4 table-primary">Lokasi Pemeriksaan</td>
                    <td>{{ $meetingLocation ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    @if ($inspectionOfficers->isNotEmpty())
        <div class="mb-4">
            <h6 class="fw-bold mb-1">Senarai Pegawai Pemeriksa</h6>
            <ul class="mb-0 ps-3">
                @foreach ($inspectionOfficers as $officer)
                    <li>{{ $officer }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($statusDescription)
        <p class="text-muted small mb-4">Status semasa: <strong>{{ $statusDescription }}</strong></p>
    @endif

    <div class="mb-3">
        <label class="fw-bold mb-0">Keputusan Pengesahan Tarikh <span class="text-danger">*</span></label><br>
        <small class="text-muted">Pilih sama ada tarikh yang dicadangkan disahkan atau perlu pindaan.</small>
    </div>

    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="confirmation" id="confirmation_sah" value="sah" {{ $selectedConfirmation === 'sah' ? 'checked' : '' }}>
            <label class="form-check-label" for="confirmation_sah">Sah</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="confirmation" id="confirmation_pinda" value="pinda" {{ $selectedConfirmation === 'pinda' ? 'checked' : '' }}>
            <label class="form-check-label" for="confirmation_pinda">Pinda</label>
        </div>
    </div>
    @error('confirmation')
        <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror

    <div class="mb-3" id="remarksWrapper" style="display: {{ $selectedConfirmation === 'pinda' ? 'block' : 'none' }};">
        <label for="remarks" class="form-label fw-bold">Ulasan</label>
        <div class="small text-muted mb-1">Nyatakan sebab pindaan atau maklumat tambahan berkaitan pemeriksaan.</div>
        <textarea name="remarks" id="remarks" rows="4" class="form-control" placeholder="Masukkan ulasan...">{{ $remarksValue }}</textarea>
        @error('remarks')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="next_status_code" class="form-label fw-bold">Status Seterusnya</label>
        <div class="small text-muted mb-1">Pilih status selepas pengesahan dibuat.</div>
        <select name="next_status_code" id="next_status_code" class="form-select">
            @foreach ($statusChoices as $option)
                <option value="{{ $option['code'] }}" {{ $selectedStatus === $option['code'] ? 'selected' : '' }}>
                    {{ $option['label'] ?? $option['code'] }}
                </option>
            @endforeach
        </select>
        @error('next_status_code')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save me-1"></i> {{ $submitLabel }}
        </button>
    </div>

    <script>
        (function () {
            const radioSah = document.getElementById('confirmation_sah');
            const radioPinda = document.getElementById('confirmation_pinda');
            const remarksWrapper = document.getElementById('remarksWrapper');

            if (!radioSah || !radioPinda || !remarksWrapper) {
                return;
            }

            function toggleRemarks() {
                remarksWrapper.style.display = radioPinda.checked ? 'block' : 'none';
            }

            radioSah.addEventListener('change', toggleRemarks);
            radioPinda.addEventListener('change', toggleRemarks);
            toggleRemarks();
        })();
    </script>
@else
    <!-- Pinda Tarikh Pemeriksaan Vesel -->
    <h5 class="fw-bold mb-0">Tindakan: Pinda Tarikh Pemeriksaan Vesel &amp; Peralatan</h5>
    <small class="text-muted">Semak tarikh cadangan dan, jika perlu, lakukan pindaan tarikh pemeriksaan vesel.</small>
    <hr>



    <!-- Paparan: Tarikh Cadangan (readonly dummy) -->
    <div class="p-1 mb-3 rounded border">
      <table class="table table-borderless mb-0">
        <tbody>
          <tr>
            <td class="col-md-4 table-primary">Tarikh &amp; Masa Cadangan</td>
            <td>15 Sept 2025, 10:30 AM</td>
          </tr>
          <tr>
            <td class="col-md-4 table-primary">Lokasi Pemeriksaan</td>
            <td>Jeti Nelayan Kuala Perlis</td>
          </tr>
        </tbody>
      </table>
    </div>





    <!-- Pengesahan Tarikh -->
    <div class="mb-3 pl-0">
      <label class="fw-bold mb-0">Pengesahan Tarikh Sah/Pindaan <span class="text-danger">*</span></label><br>
      <small class="text-muted">Sahkan tarikh cadangan atau pilih untuk meminda tarikh pemeriksaan vesel.</small>
    </div>

    <div class="d-flex mb-4 gap-4">
      <div class="form-check">
        <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_sah" value="sah" {{ old('inspection_confirm_flag') === 'sah' ? 'checked' : '' }} required>
        <label class="form-check-label" for="tarikh_sah">Sah</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_pinda" value="pinda" {{ old('inspection_confirm_flag') === 'pinda' ? 'checked' : '' }}>
        <label class="form-check-label" for="tarikh_pinda">Pindaan</label>
      </div>
    </div>

    <!-- Pinda Tarikh Pemeriksaan Vesel Baharu (muncul jika 'Pinda') -->
    <div id="pindaTarikhSection" style="display: none;">
      <div class="mb-2 pl-0">
        <label class="fw-bold mb-0">Pinda Tarikh Pemeriksaan Vesel &amp; Peralatan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Pilih tarikh &amp; masa baharu untuk pemeriksaan. Tarikh lampau tidak dibenarkan.</small>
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
      const rSah    = document.getElementById('tarikh_sah');
      const rPinda  = document.getElementById('tarikh_pinda');
      const wrap    = document.getElementById('pindaTarikhSection');

      const dateInput = document.getElementById('inspection_date_new');
      const timeInput = document.getElementById('inspection_time_new');
      const locInput  = document.getElementById('inspection_location_new'); // NEW
      const remarks   = document.getElementById('inspection_change_remarks');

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
        if (locInput)  locInput.required  = isPinda; // NEW

        if (!isPinda) {
          if (dateInput) dateInput.value = '';
          if (timeInput) timeInput.value = '';
          if (locInput)  locInput.value  = ''; // NEW
          // if (remarks)  remarks.value   = ''; // keep/comment as needed
        }
      }

      if (rSah)   rSah.addEventListener('change', sync);
      if (rPinda) rPinda.addEventListener('change', sync);

      setMinDate();
      sync();
    })();
    </script>
@endif