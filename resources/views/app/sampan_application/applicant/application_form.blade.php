@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color: #0d6efd !important;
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
    padding: 2px 0; /* Reduced height by lowering padding */
  }
  .nav-tabs {
    border-bottom: none; /* Removes the white line underneath the ul */
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
      <div class="card shadow mb-4">
        <div class="card-header bg-primary text-center">
          <h3 class="mb-0 text-white">Permohonan Sampan</h3>
        </div>
        <div class="card-body">
          <div class="card">
            <!-- Tabs -->
            <div class="card-header tab-header bg-primary">
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="baru-tab" data-bs-toggle="tab" data-bs-target="#baru" type="button" role="tab" aria-controls="baru" aria-selected="true">Bina Baru</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="terpakai-tab" data-bs-toggle="tab" data-bs-target="#terpakai" type="button" role="tab" aria-controls="terpakai" aria-selected="false">Terpakai</button>
                </li>
              </ul>
            </div>

            <div class="card-body">
              <form method="POST" action="{{ route('sampan-application.pemohon.application_form.store')}}" enctype="multipart/form-data">
                @csrf

                <!-- Tabs content -->
                <div class="tab-content" id="permohonanTabsContent">
                  <!-- Bina Baru tab -->
                  <div class="tab-pane fade show active" id="baru" role="tabpanel" aria-labelledby="baru-tab">
                    <div class="row mb-3">
                      <div class="col-md-6 mb-3">
                        <label for="resit_pembelian_enjin" class="form-label">
                          Resit Pembelian Enjin <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" id="resit_pembelian_enjin" name="resit_pembelian_enjin" required>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label for="resit_pembelian_bot" class="form-label">
                          Resit Pembelian Bot <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" id="resit_pembelian_bot" name="resit_pembelian_bot" required>
                      </div>
                    </div>
                    <div class="mb-4">
                      <label for="nama_limbungan" class="form-label">
                        Nama Limbungan <span class="text-danger">*</span>
                      </label>
                      <input type="text" class="form-control" id="nama_limbungan" name="nama_limbungan" placeholder="Nama Limbungan" required>
                    </div>
                  </div>

                  <!-- Terpakai tab -->
                  <div class="tab-pane fade" id="terpakai" role="tabpanel" aria-labelledby="terpakai-tab">
                    <div class="row mb-3">
                      <span class="text-danger mb-1">*Resit mestilah mempunyai setem mati</span>
                      <div class="mb-3">
                        <label for="dokumen_jual_beli" class="form-label">
                          Dokumen Jual Beli <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" id="dokumen_jual_beli" name="dokumen_jual_beli" required>
                      </div>
                    </div>
                    <div class="row mb-3">
                      <div class="mb-3">
                        <label for="nombor_vesel_terpakai" class="form-label">
                          Nombor Vesel Terpakai <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nombor_vesel_terpakai" name="nombor_vesel_terpakai" placeholder="Nombor Vesel Terpakai" required>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Ukuran Dimensi Vessel (UDV) -->
                <div class="card mb-4">
                  <div class="card-header bg-primary text-white">
                    Ukuran Dimensi Vessel (UDV)
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                      <tr>
                        <td>Panjang (m)</td>
                        <td><input type="text" class="form-control" name="panjang" placeholder="Panjang"></td>
                      </tr>
                      <tr>
                        <td>Lebar (m)</td>
                        <td><input type="text" class="form-control" name="lebar" placeholder="Lebar"></td>
                      </tr>
                      <tr>
                        <td>Dalam</td>
                        <td><input type="text" class="form-control" name="dalam" placeholder="Dalam"></td>
                      </tr>
                      <tr>
                        <td>Tanan (GRT)</td>
                        <td><input type="text" class="form-control" name="tanan" placeholder="Tanan"></td>
                      </tr>
                    </table>
                  </div>
                </div>

                

                <!-- Butiran Enjin -->
                <div class="card mb-4">
                  <div class="card-header bg-primary text-white">
                    Butiran Enjin
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                      <colgroup>
                        <col style="width: 33%;">
                        <col style="width: 67%;">
                      </colgroup>
                      <tr>
                        <td>Jenama</td>
                        <td><input type="text" class="form-control" name="jenama" placeholder="Jenama"></td>
                      </tr>
                      <tr>
                        <td>Model</td>
                        <td><input type="text" class="form-control" name="model" placeholder="Model"></td>
                      </tr>
                      <tr>
                        <td>Kuasa Kuda</td>
                        <td><input type="text" class="form-control" name="kuasa_kuda" placeholder="Kuasa Kuda"></td>
                      </tr>
                      <tr>
                        <td>No. Enjin</td>
                        <td><input type="text" class="form-control" name="no_enjin" placeholder="No. Enjin"></td>
                      </tr>
                      <tr>
                        <td>Turbo</td>
                        <td>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="turbo" value="Ada"> Ada
                          </div>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="turbo" value="Tiada"> Tiada
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Keadaan Enjin</td>
                        <td>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="keadaan_enjin" value="Baru"> Baru
                          </div>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="keadaan_enjin" value="Terpakai"> Terpakai
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Penandaan Enjin Vessel (PEV)</td>
                        <td>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="penandaan_pev" value="Ada"> Ada
                          </div>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="penandaan_pev" value="Tiada"> Tiada
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>No. PEV</td>
                        <td><input type="text" class="form-control" name="no_pev" placeholder="No. PEV"></td>
                      </tr>
                      <tr>
                        <td>Tangki Minyak (Unit)</td>
                        <td><input type="text" class="form-control" name="tangki_minyak_unit" placeholder="Unit"></td>
                      </tr>
                      <tr>
                        <td>Isi Padu Tangki Minyak (Liter)</td>
                        <td><input type="text" class="form-control" name="tangki_minyak_liter" placeholder="Liter"></td>
                      </tr>
                      <tr>
                        <td>Generator (k.k.)</td>
                        <td><input type="text" class="form-control" name="generator_kk" placeholder="k.k."></td>
                      </tr>
                      <tr>
                        <td>Generator (kW)</td>
                        <td><input type="text" class="form-control" name="generator_kw" placeholder="kW"></td>
                      </tr>
                    </table>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="p-3 text-center">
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
  document.addEventListener('DOMContentLoaded', () => {
    const baruTab = document.getElementById('baru-tab');
    const terpakaiTab = document.getElementById('terpakai-tab');

    function toggleFields(active) {
      // Bina Baru tab
      document.querySelectorAll('#baru input').forEach(el => {
        el.disabled = active !== 'baru';
      });

      // Terpakai tab
      document.querySelectorAll('#terpakai input').forEach(el => {
        el.disabled = active !== 'terpakai';
      });
    }

    // Init
    toggleFields('baru');

    baruTab.addEventListener('click', () => toggleFields('baru'));
    terpakaiTab.addEventListener('click', () => toggleFields('terpakai'));
  });
</script>

@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush
