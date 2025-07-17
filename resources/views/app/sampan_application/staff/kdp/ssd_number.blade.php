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
  .nav-tabs {
    border-bottom: 2px solid #dee2e6;
  }
  .nav-tabs .nav-link {
    color: #0d6efd !important;
    border: 1px solid transparent;
    border-top-left-radius: 0.25rem;
    border-top-right-radius: 0.25rem;
  }
  .nav-tabs .nav-link.active {
    background-color: white;
    color: #000 !important;
    border-color: #dee2e6 #dee2e6 white;
  }
  .tab-header {
    padding: 10px 0;
  }
  .full-width-input {
    width: 100%;
  }
  .card-header h5 {
    padding-left: 15px;
  }
  .required-asterisk {
    color: red;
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
            <div class="card-header tab-header bg-primary text-start">
              <h5 class="mb-0 text-white">Permohonan Tukar Peralatan Menangkap Ikan Utama - Tradisi</h5>
            </div>
            <div class="card-body text-start">

              <!-- Two Column Form (5 fields) -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">Nama Pemilik Vesel</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $application->applicant->name }}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">No. Kad Pengenalan</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $noKp }}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">No. Rujukan Permohonan</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $noRujukan }}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">Tarikh Permohonan</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $tarikhPermohonan->format('Y-m-d H:i:s') }}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">No. Pendaftaran Vesel</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $application->generated_vessel_no ?? '-' }}">
                </div>
              </div>

              <!-- Tabs -->
              <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab">Status Permohonan</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab">Tindakan</button>
                </li>
              </ul>

              <div class="tab-content">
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
                  <!-- status -->
                  <div class="tab-pane fade show active" id="status" role="tabpanel">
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

                <!-- Tindakan Tab -->
                <div class="tab-pane fade" id="tindakan" role="tabpanel">
                <form method="POST" action="{{ route('sampan-application.kdp.ssd_number.store') }}" id="ssdForm">
                    @csrf
                    <input type="hidden" name="application_id" value="{{ $application->id }}">

                    <h5 class="fw-bold mt-3" style="color:#0d6efd;">Serah SSD Lama</h5>
                    <hr style="border: 2px solid #0d6efd;">

                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">No SSD Lesen <span class="required-asterisk">*</span></label>
                        <input type="text" name="ssd_lesen" id="ssd_lesen" class="form-control" required>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">No SSD Geran <span class="required-asterisk">*</span></label>
                        <input type="text" name="ssd_geran" id="ssd_geran" class="form-control" required>
                      </div>
                    </div>

                    <div class="d-flex justify-content-center gap-2 mt-5">
                        <button type="button" class="btn btn-light" onclick="prevTab('status-tab')">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </button>
                        <button type="button" class="btn btn-light" onclick="saveSSDData()">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-share-square"></i> Hantar
                        </button>
                        </div>

                  </form>
                </div>
              </div>

            </div> <!-- card-body -->
          </div> <!-- card -->
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function nextTab(tabId) {
    var nextTab = new bootstrap.Tab(document.getElementById(tabId));
    nextTab.show();
  }

  function prevTab(tabId) {
    var prevTab = new bootstrap.Tab(document.getElementById(tabId));
    prevTab.show();
  }

  function saveSSDData() {
    const lesen = document.getElementById('ssd_lesen').value;
    const geran = document.getElementById('ssd_geran').value;

    localStorage.setItem('ssd_lesen', lesen);
    localStorage.setItem('ssd_geran', geran);

    alert('Data SSD telah disimpan ke localStorage!');
  }

  // Load saved data if exists
  document.addEventListener('DOMContentLoaded', function () {
    const lesen = localStorage.getItem('ssd_lesen');
    const geran = localStorage.getItem('ssd_geran');

    if (lesen) {
      document.getElementById('ssd_lesen').value = lesen;
    }
    if (geran) {
      document.getElementById('ssd_geran').value = geran;
    }
  });
</script>
@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush
