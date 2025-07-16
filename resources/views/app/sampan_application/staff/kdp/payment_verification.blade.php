@extends('layouts.app')

@section('content')
<style>
  .text-blue {
    color: #0d6efd !important;
  }
  hr.hr-blue {
    border: 2px solid #0d6efd;
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="card shadow mb-4">
            <div class="card-body text-start">

              <h5 class="fw-bold text-blue">Pengesahan Bayaran</h5>
              <hr class="hr-blue">

              <form method="POST" action="{{ route('sampan-application.kdp.payment_verification.store') }}">
                @csrf

                <input type="hidden" name="application_id" value="{{ $application->id }}">

                <!-- No. Resit Bayaran -->
                <div class="mb-3">
                  <label class="form-label fw-bold">No. Resit Bayaran <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" readonly value="{{ $application->payment_receipt_no ?? '-' }}">
                </div>

                <!-- Status Resit Bayaran -->
                <div class="mb-3">
                  <label class="form-label fw-bold">Status Resit Bayaran:</label>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_receipt_status" id="lengkap" value="1" required>
                    <label class="form-check-label" for="lengkap">Lengkap</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_receipt_status" id="tidak_lengkap" value="0" required>
                    <label class="form-check-label" for="tidak_lengkap">Tidak Lengkap</label>
                  </div>
                </div>

                <!-- No. SSD Lesen Baru -->
                <div class="mb-4">
                  <label class="form-label fw-bold">Input No. SSD Lesen Baru <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="new_ssd_license_no" required>
                </div>

                <!-- Cetak Lesen Button -->
                <!-- <div class="text-center mb-4">
                  <button type="button" class="btn btn-primary {{$application->payment_receipt_complete_status ? '' : 'disabled'}}">
                    <i class="fas fa-print"></i> Cetak Lesen
                  </button>
                </div> -->

                <!-- Bottom Buttons -->
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('sampan-application.kdp.payment_verification.index') }}">
                    <button type="button" class="btn btn-light" disabled>
                      <i class="fas fa-arrow-left"></i> Kembali
                    </button>
                  </a>
                  <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                  </button>
                </div>

              </form>

            </div> <!-- card-body -->
          </div> <!-- card -->
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush

