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
      
      <!-- Card 1: Borang Maklumat Semakan Dokumen dan Ulasan -->
      <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white text-center">
        <h3 class="mb-0 text-white">Borang Maklumat Semakan Dokumen dan Ulasan</h3>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6 mb-3">
              <label for="no_fail_ga" class="form-label">Nombor Fail General Arrangement (GA)</label>
              <input type="text" class="form-control" id="no_fail_ga" name="no_fail_ga" value="123456" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label for="ship_surveyor" class="form-label">Ship Surveyor yang dilantik</label>
              <input type="text" class="form-control" id="ship_surveyor" name="ship_surveyor" value="Encik Ahmad Bin Ali" readonly>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6 mb-3">
              <label for="surat_tempahan" class="form-label">Surat Tempahan Shipyard</label>
              <input type="text" class="form-control" id="surat_tempahan" name="surat_tempahan" value="Surat Tempahan #001" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label for="cadangan_shipyard" class="form-label">Cadangan Shipyard / Ship Builder</label>
              <input type="text" class="form-control" id="cadangan_shipyard" name="cadangan_shipyard" value="ABC Ship Builders Sdn Bhd" readonly>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2: Ulasan Pengawai -->
      <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white text-center">
        <h3 class="mb-0 text-white">Ulasan Pengawai</h3>
        </div>
        <div class="card-body">
          <form method="POST" action="#">
            @csrf
            <div class="mb-3">
              <!-- <label class="form-label d-block">Status</label> -->
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status" id="lengkap" value="Lengkap" required>
                <label class="form-check-label" for="lengkap">Lengkap</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status" id="tidak_lengkap" value="Tidak Lengkap">
                <label class="form-check-label" for="tidak_lengkap">Tidak Lengkap</label>
              </div>
            </div>

            <div class="mb-3">
              <label for="ulasan" class="form-label">Ulasan</label>
              <textarea class="form-control" id="ulasan" name="ulasan" rows="4" placeholder="Ulasan"></textarea>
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
</div></div>
@endsection
