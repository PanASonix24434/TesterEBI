@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color: #0d6efd !important;
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

          <!-- Card: LPI Date Verification -->
          <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white text-center">
              <h3 class="mb-0 text-white">Semakan Tarikh LPI & Penetapan Pegawai</h3>
            </div>
            <div class="card-body">

              <ul>
                <li><strong>Nama Pemohon:</strong> {{ $application->applicant->name }}</li>
                <li>
                  <strong>Jenis Permohonan:</strong>
                  @if ($application->resit_pembelian_enjin && $application->resit_pembelian_bot && $application->nama_limbungan)
                    Bina Baru
                  @else
                    Terpakai
                  @endif
                </li>
                <li><strong>Tarikh LPI Dicadangkan:</strong> {{ $application->lpi_set_date ? \Carbon\Carbon::parse($application->lpi_set_date)->format('d/m/Y') : '-' }}</li>
              </ul>

              <form method="POST" action="{{ route('sampan-application.fad_kdp.lpi_date_verification.store') }}">
                @csrf

                <input type="hidden" name="application_id" value="{{ $application->id }}">

                <div class="mb-3">
                  <label class="form-label">Pilihan Tarikh LPI</label><br>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="date_option" id="proceed_date" value="proceed" checked>
                    <label class="form-check-label" for="proceed_date">Gunakan Tarikh Ditentukan</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="date_option" id="override_date" value="override">
                    <label class="form-check-label" for="override_date">Tetapkan Tarikh Baru</label>
                  </div>
                </div>

                <div class="mb-3" id="override_date_input" style="display: none;">
                  <label for="new_lpi_date" class="form-label">Tarikh LPI Baru</label>
                  <input type="date" class="form-control" id="new_lpi_date" name="new_lpi_date" min="{{ \Carbon\Carbon::today()->toDateString() }}">
                </div>

                <div class="mb-3">
                  <label for="assigned_fad_id" class="form-label">Pilih Pegawai FAD</label>
                  <select class="form-select notSelect2" name="assigned_fad_id" id="assigned_fad_id" required>
                    <option value="">-- Sila Pilih Pegawai --</option>
                    @foreach ($fadUsers as $user)
                      <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Hantar</button>
                </div>

              </form>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const proceedRadio = document.getElementById('proceed_date');
  const overrideRadio = document.getElementById('override_date');
  const overrideInput = document.getElementById('override_date_input');
  const newLpiDate = document.getElementById('new_lpi_date');

  function toggleDateInput() {
    if (overrideRadio.checked) {
      overrideInput.style.display = 'block';
      newLpiDate.setAttribute('required', 'required');
    } else {
      overrideInput.style.display = 'none';
      newLpiDate.removeAttribute('required');
      newLpiDate.value = ''; // clear value if hiding
    }
  }

  proceedRadio.addEventListener('change', toggleDateInput);
  overrideRadio.addEventListener('change', toggleDateInput);

  // Initial run in case page is reloaded with state
  toggleDateInput();
</script>

@endsection

@push('scripts')
  @include('inc.sweetalert')
@endpush
