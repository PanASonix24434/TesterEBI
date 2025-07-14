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
              <button class="nav-link active" id="permohonan-tab" data-bs-toggle="tab" data-bs-target="#permohonan" type="button" role="tab">Maklumat Permohonan</button>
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
              <h5 class="fw-bold">Maklumat Permohonan</h5>
              <hr>
              <p>Content for Maklumat Permohonan tab will be added later.</p>

              <div class="d-flex justify-content-end gap-2">
                <!-- <button type="button" class="btn btn-light" onclick="saveTabData('permohonan')">Simpan</button> -->
                <button type="button" class="btn btn-primary" onclick="nextTab('status-tab')">Seterusnya</button>
              </div>
            </div>

            <!-- Tab 2: Status -->
            <div class="tab-pane fade" id="status" role="tabpanel">
              <h5 class="fw-bold">Status</h5>
              <hr>
              <p>Content for Status tab will be added later.</p>

              <div class="d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary" onclick="prevTab('permohonan-tab')">
                  <i class="fas fa-arrow-left"></i>
                </button>
                <!-- <button type="button" class="btn btn-light" onclick="saveTabData('status')">Simpan</button> -->
                <button type="button" class="btn btn-primary" onclick="nextTab('tindakan-tab')">Seterusnya</button>
              </div>
            </div>

            <!-- Tab 3: Tindakan -->
            <div class="tab-pane fade" id="tindakan" role="tabpanel">
              <form method="POST" action="{{ route('sampan-application.kdp.review_support.store') }}" id="applicationForm">
                  @csrf

                  <!-- ADD hidden input for application id -->
                  <input type="hidden" name="application_id" value="{{ $application->id }}">

                <h5 class="fw-bold">Tindakan</h5>
                <hr>

                <div class="mb-3">
                  <label class="form-label" for="semakan">Semakan</label>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="semakan" id="semakan_lengkap" value="1">
                    <label class="form-check-label" for="semakan_lengkap">Lengkap</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="semakan" id="semakan_tidak_lengkap" value="T0">
                    <label class="form-check-label" for="semakan_tidak_lengkap">Tidak Lengkap</label>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label" for="sokongan">Sokongan</label>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="sokongan" id="sokongan_sokong" value="1">
                    <label class="form-check-label" for="sokongan_sokong">Sokong</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="sokongan" id="sokongan_tidak_sokong" value="0">
                    <label class="form-check-label" for="sokongan_tidak_sokong">Tidak Sokong</label>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label" for="ulasan">Ulasan</label>
                  <textarea class="form-control full-width-input" id="ulasan" name="ulasan" placeholder="Ulasan"></textarea>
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
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
</div></div>

<script>
  function nextTab(tabId) {
    var nextTab = new bootstrap.Tab(document.getElementById(tabId));
    nextTab.show();
  }

  function prevTab(tabId) {
    var prevTab = new bootstrap.Tab(document.getElementById(tabId));
    prevTab.show();
  }

  function saveTabData(tabId) {
    const form = document.getElementById('applicationForm');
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
    const tabs = ['permohonan', 'status', 'tindakan'];
    tabs.forEach(tabId => {
      const savedData = localStorage.getItem(`applicationForm_${tabId}`);
      if (savedData) {
        const formData = JSON.parse(savedData);
        const inputs = document.querySelectorAll(`#${tabId} input, #${tabId} select, #${tabId} textarea`);
        inputs.forEach(input => {
          if (formData[input.name]) {
            if (input.type === 'radio') {
              if (input.value === formData[input.name]) {
                input.checked = true;
              }
            } else {
              input.value = formData[input.name];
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
