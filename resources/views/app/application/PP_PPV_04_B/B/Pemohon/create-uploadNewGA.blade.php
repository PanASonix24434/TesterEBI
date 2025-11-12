@extends('layouts.app')

@push('styles')
<style type="text/css">
  .d-none { display: none !important; }
</style>
@endpush

@section('content')
@php
    $prefilledApplicationId = optional($selectedApplication)->id ?? (request()->query('ppv04b') ?? request()->query('application'));
    $applicationId = old('ppv04b_id', $prefilledApplicationId);

    if (! isset($gaDocument) || optional($gaDocument)->ppv04b_id !== $applicationId) {
        $gaDocument = $applicationId
            ? \App\Models\PP_PPV_04_B\Ppv04bCheckGaDocument::where('ppv04b_id', $applicationId)->first()
            : null;
    }
@endphp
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

              {{-- @if ($shouldShowRemarksStage2 ?? false)
                <div class="alert alert-warning mb-0 rounded-0 border-0">
                  <div class="fw-semibold text-uppercase small text-warning">Ulasan Semakan Pegawai</div>
                  <div class="text-dark">{!! nl2br(e($remarksStage2)) !!}</div>
                  <small class="text-muted">Sila rujuk ulasan di atas sebelum memuat naik GA baharu.</small>
                </div>
              @endif --}}

              <div class="card-header bg-primary text-white">
                Tindakan: Muat Naik Dokumen GA
              </div>

              <form method="POST" action="{{ route('PP-PPV-04-B.Permohonan.storeuploadga') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="ppv04b_id" value="{{ $applicationId }}">

                <div class="card-body">
                  @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                      <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                    </div>
                  @endif

                  @if ($shouldShowRemarksStage2 ?? false)
                <div class="alert alert-warning mb-0 rounded-0 border-0">
                  <div class="fw-semibold text-uppercase small text-warning">Ulasan Semakan Pegawai</div>
                  <div class="text-dark">{!! nl2br(e($remarksStage2)) !!}</div>
                  <small class="text-muted">Sila rujuk ulasan di atas sebelum memuat naik GA baharu.</small>
                </div>
              @endif

                  @if (!$applicationId)
                    <div class="alert alert-warning" role="alert">
                      Sila pilih permohonan daripada senarai sebelum memuat naik dokumen GA.
                    </div>
                  @endif

                  <!-- GA Upload (no validation) -->
                  <div class="mb-3">
                    <div class="mb-2 pl-0">
                      <label class="fw-bold mb-0">Dokumen GA <span class="text-danger">*</span></label><br>
                      <small class="text-muted">Sila pilih fail dokumen GA yang terkini untuk dimuat naik.</small>
                    </div>

                    {{-- No accept attribute, no JS validation --}}
                    <input type="file" class="form-control" id="ga_file" name="ga_file" required accept=".pdf,.jpg,.jpeg,.png" @disabled(!$applicationId)>

                    @error('ga_file')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror

                    @if ($gaDocument?->ga_file)
                      <small class="d-block mt-2">
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('ppv04b/' . $gaDocument->ppv04b_id . '/ga/' . $gaDocument->ga_file) }}" target="_blank">
                          Lihat dokumen GA terdahulu
                        </a>
                      </small>
                    @endif

                    <!-- Info sentence -->
                    <small class="text-muted d-block mt-2">
                      Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum: 5MB setiap fail.
                    </small>
                  </div>

                  <hr>

                  <!-- Perakuan + Button (exact style you provided) -->
                  <div class="form-check mb-4 mt-4 text-center">
                    <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration" value="1" @checked(old('declaration', $gaDocument?->declaration)) @disabled(!$applicationId)>
                    <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
                      Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                      Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                      undang-undang boleh dikenakan ke atas saya.
                    </label>
                    @error('declaration')
                      <div><small class="text-danger">{{ $message }}</small></div>
                    @enderror
                  </div>
                  <div class="text-center">
                    <button type="submit" id="submitBtn" class="btn btn-success px-4" @disabled(!$applicationId || !old('declaration', $gaDocument?->declaration))>
                      <i class="fa fa-paper-plane"></i> Hantar
                    </button>
                  </div>
                  <script>
                    document.addEventListener('DOMContentLoaded', function () {
                      const checkbox = document.getElementById('declarationCheckbox');
                      const submitBtn = document.getElementById('submitBtn');

                      if (!checkbox || !submitBtn) {
                        return;
                      }

                      const hasApplication = Boolean(@json((bool) $applicationId));

                      if (!hasApplication) {
                        submitBtn.disabled = true;
                        checkbox.disabled = true;
                        return;
                      }

                      submitBtn.disabled = !checkbox.checked;

                      checkbox.addEventListener('change', function () {
                        submitBtn.disabled = !this.checked;
                      });
                    });
                  </script>
                  <!-- /Perakuan + Button -->
                </div>
                

              <div class="card-footer">
                  <!-- (kosong) -->
                </div>
              </form>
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
