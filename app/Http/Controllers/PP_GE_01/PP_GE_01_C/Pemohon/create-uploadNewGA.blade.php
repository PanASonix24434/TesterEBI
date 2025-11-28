@extends('layouts.app')

@push('styles')
<style type="text/css">
  .d-none { display: none !important; }
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">

      <div class="row">
        <div class="d-flex justify-content-between align-items-center mb-5">
          <!-- Page header -->
          <div>
            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
            <small>{{ $moduleName->name }}</small>
          </div>
        </div>
      </div>

      <div>
        <!-- row -->
        <div class="row">
          <div class="col-12">
            <div class="card mb-4">
              <div class="card-header bg-primary text-white">
                Tindakan: Muat Naik Dokumen GA
              </div>

              <div class="card-body">
                <!-- GA Upload (no validation) -->
                <div class="mb-3">
                  <div class="mb-2 pl-0">
                    <label class="fw-bold mb-0">Dokumen GA <span class="text-danger">*</span></label><br>
                    <small class="text-muted">Sila pilih fail dokumen GA yang terkini untuk dimuat naik.</small>
                  </div>

                  {{-- No accept attribute, no JS validation --}}
                  <input type="file" class="form-control" id="ga_file" name="ga_file">

                  <!-- Info sentence -->
                  <small class="text-muted d-block mt-2">
                    Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum: 5MB setiap fail.
                  </small>
                </div>

                <hr>

                <!-- Perakuan + Button (exact style you provided) -->
                <div class="form-check mb-4 mt-4 text-center">
                  <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration">
                  <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
                    Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                    Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                    undang-undang boleh dikenakan ke atas saya.
                  </label>
                </div>
                <div class="text-center">
                  <button type="submit" id="submitBtn" class="btn btn-success px-4" disabled>
                    <i class="fa fa-paper-plane"></i> Hantar
                  </button>
                </div>
                <script>
                  const checkbox = document.getElementById('declarationCheckbox');
                  const submitBtn = document.getElementById('submitBtn');

                  checkbox.addEventListener('change', function() {
                    submitBtn.disabled = !this.checked;
                  });
                </script>
                <!-- /Perakuan + Button -->
              </div>

              <div class="card-footer">
                <!-- (kosong) -->
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
{{-- No file validation scripts --}}
@endpush
