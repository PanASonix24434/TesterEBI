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

              <form method="POST" action="#">
                @csrf

                <!-- No. Resit Bayaran -->
                <div class="mb-3">
                  <label class="form-label fw-bold">No. Resit Bayaran <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" readonly value="{{ $paymentReceiptNo }}">
                </div>

                <!-- Status Resit Bayaran -->
                <div class="mb-3">
                  <label class="form-label fw-bold">Status Resit Bayaran:</label>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="status_resit" id="lengkap" value="Lengkap" required>
                    <label class="form-check-label" for="lengkap">Lengkap</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="status_resit" id="tidak_lengkap" value="Tidak Lengkap" required>
                    <label class="form-check-label" for="tidak_lengkap">Tidak Lengkap</label>
                  </div>
                </div>

                <!-- No. SSD Lesen Baru -->
                <div class="mb-4">
                  <label class="form-label fw-bold">Input No. SSD Lesen Baru <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="ssd_lesen_baru" required>
                </div>

                <!-- Cetak Lesen Button -->
                <div class="text-center mb-4">
                  <button type="button" class="btn btn-primary">
                    <i class="fas fa-print"></i> Cetak Lesen
                  </button>
                </div>

                <!-- Bottom Buttons -->
                <div class="d-flex justify-content-center gap-2">
                  <button type="button" class="btn btn-light" disabled>
                    <i class="fas fa-arrow-left"></i> Kembali
                  </button>
                  <button type="submit" class="btn btn-light">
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
