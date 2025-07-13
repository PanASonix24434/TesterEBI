@extends('layouts.app')

@section('content')
<style>
  .btn-block {
    display: block;
    width: 100%;
  }
  .alert-warning {
    background-color: #fff3cd;
    border-color: #ffeeba;
    color: #856404;
  }
  hr.hr-blue {
    border: 2px solid #0d6efd;
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12 col-md-12">
          <div class="card shadow mb-4">

            <div class="card-body text-start">

            <h5 class="fw-bold text-blue">Cetakan</h5>
              <hr class="hr-blue">

              <!-- Nombor Pin -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">Nombor Pin</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $nomborPin }}" value="{{ $nomborPin }}">
                </div>
              </div>

              <!-- Semak Button -->
              <button type="button" class="btn btn-primary mb-3">Semak</button>

              <!-- Cetak Button -->
              <button type="button" class="btn btn-primary btn-block mb-3">Cetak</button>

              <!-- Alert / Notice -->
              <div class="alert alert-warning">
                <h3><i class="fas fa-exclamation-triangle"></i> Perhatian!</h3>
                <p>*Pastikan cetakan berjaya dahulu sebelum memasukkan no SSD</p>
              </div>



              <!-- Simpan Button -->
              <form method="POST" action="{{ route('sampan-application.kdp.card_print.ssd.save') }}">
                @csrf
                <input type="hidden" name="permohonan_id" value="{{ $permohonanId }}">

              <!-- No SSD Baru -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">No. SSD Baru</label>
                  <input type="text" name="new_ssd_no" class="form-control">
                </div>
              </div>

                <button type="submit" class="btn btn-primary mb-4">Simpan</button>
              </form>

              <!-- Kembali & Selesai Permohonan Buttons -->
              <form method="POST" action="{{ route('sampan-application.kdp.card_print.finish_application') }}">
                @csrf
                <input type="hidden" name="permohonan_id" value="{{ $permohonanId }}">
                <div class="d-flex justify-content-center gap-2">
                  <button type="button" class="btn btn-light">Kembali</button>
                  <button type="submit" class="btn btn-primary">Selesai Permohonan</button>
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
