@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color: #0d6efd !important;
  }

  .btn-secondary {
    background-color: #6c757d !important;
    color: white;
    border: 0;
  }

  .nav-tabs .nav-link {
    color: white;
    border: 0;
  }

  .nav-tabs .nav-link.active {
    background-color: white;
    color: blue;
    border: 0;
  }

  .tab-header {
    padding: 2px 0;
  }

  .nav-tabs {
    border-bottom: none;
  }

  .form-label {
    font-weight: normal !important;
  }

  .full-width-input {
    width: 100%;
  }

  .my-native-select {
    display: block !important;
  }

  .timeline-ul {
    list-style-type: disc;
    padding-left: 1.5rem;
  }

  .timeline-ul li {
    margin-bottom: 0.5rem;
  }

  


</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card shadow mb-4">
            <div class="card-header tab-header bg-primary">
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="permohonan-tab" data-bs-toggle="tab" data-bs-target="#permohonan" type="button" role="tab">Maklumat Permohonan (PKSPT)</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab">Status</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab">Tindakan</button>
                </li>
              </ul>
            </div>

            <div class="card-body text-start">
              <div class="tab-content">
                <!-- Tab 1: Maklumat Permohonan -->
                <div class="tab-pane fade show active" id="permohonan" role="tabpanel">
                  <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white text-center">
                      <h3 class="mb-0 text-white">Borang Maklumat Semakan Dokumen dan Ulasan</h3>
                    </div>
                    <div class="card-body">
                      <h5>Maklumat Permohonan</h5>
                      <ul>
                        <li>Panjang: {{ $application->panjang ?? '-' }}</li>
                        <li>Lebar: {{ $application->lebar ?? '-' }}</li>
                        <li>Dalam: {{ $application->dalam ?? '-' }}</li>
                        <li>Tanan: {{ $application->tanan ?? '-' }}</li>
                        <li>Jenama: {{ $application->jenama ?? '-' }}</li>
                        <li>Model: {{ $application->model ?? '-' }}</li>
                        <li>Kuasa Kuda: {{ $application->kuasa_kuda ?? '-' }}</li>
                        <li>No Enjin: {{ $application->no_enjin ?? '-' }}</li>
                        <li>Turbo: {{ $application->turbo ?? '-' }}</li>
                        <li>Keadaan Enjin: {{ $application->keadaan_enjin ?? '-' }}</li>
                        <li>Penandaan PEV: {{ $application->penandaan_pev ?? '-' }}</li>
                        <li>No PEV: {{ $application->no_pev ?? '-' }}</li>
                        <li>Tangki Minyak (Unit): {{ $application->tangki_minyak_unit ?? '-' }}</li>
                        <li>Tangki Minyak (Liter): {{ $application->tangki_minyak_liter ?? '-' }}</li>
                        <li>Generator (KK): {{ $application->generator_kk ?? '-' }}</li>
                        <li>Generator (KW): {{ $application->generator_kw ?? '-' }}</li>
                      </ul>

                      <h5>Dokumen Dimuat Naik</h5>
                      <ul>
                        @if ($application->resit_pembelian_enjin)
                          <li><a href="{{ Storage::url($application->resit_pembelian_enjin) }}" target="_blank">Resit Pembelian Enjin</a></li>
                        @endif
                        @if ($application->resit_pembelian_bot)
                          <li><a href="{{ Storage::url($application->resit_pembelian_bot) }}" target="_blank">Resit Pembelian Bot</a></li>
                        @endif
                        @if ($application->dokumen_jual_beli)
                          <li><a href="{{ Storage::url($application->dokumen_jual_beli) }}" target="_blank">Dokumen Jual Beli</a></li>
                        @endif
                      </ul>

                      <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-primary" onclick="nextTab('status-tab')">Seterusnya</button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Tab 2: Status -->
                @php
                    use App\Enums\SampanApplication\ApplicationStatus;

                    $currentStatus = $application->status ?? 0;
                    $statusList = [];

                    foreach (ApplicationStatus::all() as $code => $label) {
                        if ($code <= $currentStatus) {
                            $statusList[] = $label;
                        }
                    }

                    $statusList = array_reverse($statusList); // Show current status on top
                @endphp

                <div class="tab-pane fade" id="status" role="tabpanel">
                  <div class="mt-3">
                    <h5 class="fw-bold mb-3">Status Permohonan</h5>

                    <ul class="timeline-ul">
                      @foreach ($statusList as $index => $label)
                        <li class="{{ $index === 0 ? 'fw-bold text-primary' : '' }}">
                          {{ $label }}
                        </li>
                      @endforeach
                    </ul>

                    <div class="d-flex justify-content-center gap-2 mt-4">
                      <button type="button" class="btn btn-secondary" onclick="prevTab('dokumen-tab')">
                        <i class="fas fa-arrow-left"></i> Kembali
                      </button>
                      <button type="button" class="btn btn-primary" onclick="nextTab('tindakan-tab')">Seterusnya</button>
                    </div>
                  </div>
                </div>


                <!-- Tab 3: Tindakan -->
                <div class="tab-pane fade" id="tindakan" role="tabpanel">
                  <form method="POST" action="{{ route('sampan-application.kdp.review_support.store') }}" id="applicationForm">
                    @csrf
                    <input type="hidden" name="application_id" value="{{ $application->id }}">

                    <h5 class="fw-bold">Tindakan</h5>
                    <hr>

                    <div class="mb-3">
                      <label class="form-label">Semakan</label>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="semakan" value="1" id="semakan_lengkap">
                        <label class="form-check-label" for="semakan_lengkap">Lengkap</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="semakan" value="0" id="semakan_tidak_lengkap">
                        <label class="form-check-label" for="semakan_tidak_lengkap">Tidak Lengkap</label>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Sokongan</label>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="sokongan" value="1" id="sokongan_sokong">
                        <label class="form-check-label" for="sokongan_sokong">Sokong</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="sokongan" value="0" id="sokongan_tidak_sokong">
                        <label class="form-check-label" for="sokongan_tidak_sokong">Tidak Sokong</label>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Ulasan</label>
                      <textarea class="form-control full-width-input" name="ulasan" placeholder="Ulasan"></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                      <button type="button" class="btn btn-secondary" onclick="prevTab('status-tab')">
                        <i class="fas fa-arrow-left"></i>
                      </button>
                      <button type="button" class="btn btn-light" onclick="saveTabData('tindakan')">Simpan</button>
                      <button type="submit" class="btn btn-primary">Hantar</button>
                    </div>
                  </form>
                </div>

              </div> <!-- tab-content -->
            </div> <!-- card-body -->
          </div> <!-- card -->
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function nextTab(tabId) {
    new bootstrap.Tab(document.getElementById(tabId)).show();
  }

  function prevTab(tabId) {
    new bootstrap.Tab(document.getElementById(tabId)).show();
  }

  function saveTabData(tabId) {
    const inputs = document.querySelectorAll(`#${tabId} input, #${tabId} select, #${tabId} textarea`);
    const formData = {};
    inputs.forEach(input => {
      if (input.name) {
        if (input.type === 'radio') {
          if (input.checked) {
            formData[input.name] = input.value;
          }
        } else {
          formData[input.name] = input.value;
        }
      }
    });
    localStorage.setItem(`applicationForm_${tabId}`, JSON.stringify(formData));
    alert('Data telah disimpan ke localStorage!');
  }

  function loadTabData() {
    ['permohonan', 'status', 'tindakan'].forEach(tabId => {
      const saved = localStorage.getItem(`applicationForm_${tabId}`);
      if (saved) {
        const data = JSON.parse(saved);
        const inputs = document.querySelectorAll(`#${tabId} input, #${tabId} select, #${tabId} textarea`);
        inputs.forEach(input => {
          if (data[input.name]) {
            if (input.type === 'radio') {
              input.checked = input.value === data[input.name];
            } else {
              input.value = data[input.name];
            }
          }
        });
      }
    });
  }

  document.addEventListener('DOMContentLoaded', loadTabData);
</script>
@endsection

@push('scripts')
  @include('inc.sweetalert')
@endpush
