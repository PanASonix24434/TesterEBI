@php
    $janaSuratConfig = $janaSuratConfig ?? null;
@endphp

@if ($janaSuratConfig)
    @php
        $meeting = $janaSuratConfig['meetingDetails'] ?? [];
        $meetingDateRaw = $meeting['date'] ?? null;
        $meetingTimeRaw = $meeting['time'] ?? null;
        $meetingLocation = $meeting['location'] ?? null;

        $meetingDate = $meetingDateRaw ? \Illuminate\Support\Carbon::parse($meetingDateRaw) : null;
        $meetingTime = $meetingTimeRaw ? \Illuminate\Support\Carbon::parse($meetingTimeRaw) : null;

        $displayDate = $meetingDate ? $meetingDate->format('d/m/Y') : '-';
        $displayTime = $meetingTime ? $meetingTime->format('h:i A') : ($meetingTimeRaw ?: '-');

        $statusChoices = collect($janaSuratConfig['statusOptions'] ?? [])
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

        $selectedStatus = old(
            'next_status_code',
            $janaSuratConfig['defaultNextStatusCode']
                ?? optional($statusChoices->first())['code']
        );

        $stageLabel = $janaSuratConfig['stageLabel'] ?? 'HOB';
        $statusInfo = $janaSuratConfig['statusInfo'] ?? [];
        $statusDescription = $statusInfo['label']
            ?? ($statusInfo['name_ms'] ?? null)
            ?? null;
        $submitLabel = $janaSuratConfig['submitLabel'] ?? 'Hantar Surat Jemputan';
    @endphp

    <h5 class="fw-bold mb-0">Tindakan: Jana Surat Jemputan {{ $stageLabel }}</h5>
    <small class="text-muted">Sahkan maklumat tarikh, masa dan lokasi sebelum menghantar surat jemputan pemeriksaan {{ $stageLabel }}.</small>
    <hr>

    @if (! $meetingDateRaw || ! $meetingTimeRaw || ! $meetingLocation)
        <div class="alert alert-warning">
            Maklumat jemputan tidak lengkap. Pastikan tarikh, masa dan lokasi pemeriksaan telah dikemas kini sebelum menghantar surat.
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

    @if ($statusDescription)
        <p class="text-muted small mb-4">Status semasa: <strong>{{ $statusDescription }}</strong></p>
    @endif

    <div class="mb-3">
        <label for="recipient_email" class="form-label fw-bold">Emel Penerima Tambahan</label>
        <div class="small text-muted mb-1">Surat turut dihantar ke emel pegawai yang sedang log masuk. Isi emel ini jika mahu menyalin kepada penerima lain.</div>
        <input type="email" name="recipient_email" id="recipient_email" value="{{ old('recipient_email') }}" class="form-control" placeholder="contoh: pengguna@dof.gov.my">
        @error('recipient_email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="next_status_code" class="form-label fw-bold">Status Seterusnya</label>
        <div class="small text-muted mb-1">Pilih status selepas surat dihantar.</div>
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
            <i class="fa fa-paper-plane me-1"></i> {{ $submitLabel }}
        </button>
    </div>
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
      <label class="fw-bold mb-0">Pengesahan Tarikh <span class="text-danger">*</span></label><br>
      <small class="text-muted">Sahkan tarikh cadangan atau pilih untuk meminda tarikh pemeriksaan vesel.</small>
    </div>

    <div class="d-flex mb-4 gap-4">
      <div class="form-check">
        <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_sah" value="sah" required>
        <label class="form-check-label" for="tarikh_sah">Sah</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_pinda" value="pinda">
        <label class="form-check-label" for="tarikh_pinda">Pinda</label>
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
                 min="">
        </div>
        <div class="col-md-6">
          <input type="time"
                 class="form-control"
                 id="inspection_time_new"
                 name="inspection_time_new">
        </div>
      </div>

      <!-- NEW: Lokasi Pemeriksaan -->
      <div class="mb-3">
        <label for="inspection_location_new" class="form-label fw-bold mb-0">Lokasi Pemeriksaan <span class="text-danger">*</span></label>
        <div class="small text-muted mb-1">Nyatakan lokasi pemeriksaan (cth: Jeti Nelayan Kuala Perlis).</div>
        <input type="text"
               class="form-control"
               id="inspection_location_new"
               name="inspection_location_new"
               placeholder="Contoh: Jeti Nelayan Kuala Perlis">
      </div>
    </div>


    {{-- list senarai pegawai pemeriksaan  --}}
    <!-- Senarai Pegawai Pemeriksaan (safe to render without $users) -->
    @php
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
            <td style="width: 30%;"><label for="pk_spt_select" class="mb-0">PK(SPT)</label></td>
            <td style="width: 70%;">
              <select name="pk_spt_id" id="pk_spt_select" class="form-control">
                @if($usersList->isEmpty())
                  <option value="" selected>Tiada pilihan tersedia</option>
                @else
                  <option value="">Pilihan Nama</option>
                  @foreach($usersList as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                  @endforeach
                @endif
              </select>
            </td>
          </tr>

          <tr>
      <th colspan="2" class="table-primary">Ahli Mesyuarat:</th>
    </tr>

    <tr>
      <td><label for="fa_d_select" class="mb-0">FA(D)</label></td>
      <td>
        <select name="fa_d_id" id="fa_d_select" class="form-control">
          @if($usersList->isEmpty())
            <option value="" selected>Tiada pilihan tersedia</option>
          @else
            <option value="">Pilihan Nama</option>
            @foreach($usersList as $user)
              <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
          @endif
        </select>
      </td>
    </tr>

    <tr>
      <td><label for="kdp_select" class="mb-0">KDP</label></td>
      <td>
        <select name="kdp_id" id="kdp_select" class="form-control">
          @if($usersList->isEmpty())
            <option value="" selected>Tiada pilihan tersedia</option>
          @else
            <option value="">Pilihan Nama</option>
            @foreach($usersList as $user)
              <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
          @endif
        </select>
      </td>
    </tr>

    <tr>
      <td><label for="pkej_select" class="mb-0">P(KEJ)</label></td>
      <td>
        <select name="pkej_id" id="pkej_select" class="form-control">
          @if($usersList->isEmpty())
            <option value="" selected>Tiada pilihan tersedia</option>
          @else
            <option value="">Pilihan Nama</option>
            @foreach($usersList as $user)
              <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
          @endif
        </select>
      </td>
    </tr>

    <tr>
      <td><label for="ppn_jpls_select" class="mb-0">PPN/JPLS</label></td>
      <td>
        <select name="ppn_jpls_id" id="ppn_jpls_select" class="form-control">
          @if($usersList->isEmpty())
            <option value="" selected>Tiada pilihan tersedia</option>
          @else
            <option value="">Pilihan Nama</option>
            @foreach($usersList as $user)
              <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
          @endif
        </select>
      </td>
    </tr>

        </tbody>
      </table>
    </div>

    <script>
    (function () {
      const rSah   = document.getElementById('tarikh_sah');
      const rPinda = document.getElementById('tarikh_pinda');
      const wrap   = document.getElementById('pindaTarikhSection');
      const dateInput      = document.getElementById('inspection_date_new');
      const timeInput      = document.getElementById('inspection_time_new');
      const locationInput  = document.getElementById('inspection_location_new');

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
        if (locationInput) locationInput.required = isPinda;
        if (!isPinda) {
          if (dateInput) dateInput.value = '';
          if (timeInput) timeInput.value = '';
          if (locationInput) locationInput.value = '';
        }
      }

      if (rSah)   rSah.addEventListener('change', sync);
      if (rPinda) rPinda.addEventListener('change', sync);

      setMinDate();
      sync();
    })();
    </script>
@endif