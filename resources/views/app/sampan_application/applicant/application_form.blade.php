@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color: #3C2387 !important;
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
            @php
              $type = request()->get('type', 'bina_baru');
            @endphp

            <!-- Display selected type as header -->
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0" style="color: white;">
                @if($type == 'bina_baru')
                  Permohonan Bina Baru
                @else
                  Permohonan Terpakai Tempatan
                @endif
              </h5>
            </div>

            <div class="card-body">
              <form method="POST" action="{{ route('sampan-application.pemohon.application_form.store')}}" enctype="multipart/form-data">
                @csrf

                <!-- Show only the selected type content -->
                @if($type == 'bina_baru')
                  <!-- Bina Baru section -->
                  <div class="mb-4">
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
                @else
                  <!-- Terpakai section -->
                  <div class="mb-4">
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
                @endif

                <!-- Ukuran Dimensi Vessel (UDV) -->
                <div class="card mb-4">
                  <div class="card-header bg-primary text-white">
                    Ukuran Dimensi Vesel (UDV)
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                      <thead>
                        <tr style="border-bottom: 2px solid #999;">
                          <th style="background-color: #E6E6FA; width: 50%; border-bottom: 2px solid #999;">Saiz</th>
                          <th style="background-color: #FFFFFF; width: 50%; border-bottom: 2px solid #999;">Semasa Diperiksa</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td style="background-color: #E6E6FA;">Panjang (m) <span class="text-danger">*</span></td>
                          <td><input type="text" class="form-control" name="panjang" placeholder="Panjang (m)" required></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Lebar (m) <span class="text-danger">*</span></td>
                          <td><input type="text" class="form-control" name="lebar" placeholder="Lebar (m)" required></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Dalam (m) <span class="text-danger">*</span></td>
                          <td><input type="text" class="form-control" name="dalam" placeholder="Dalam (m)" required></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Muatan (GRT) <span class="text-danger">*</span></td>
                          <td><input type="text" class="form-control" name="tanan" placeholder="Muatan (GRT)" disabled></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                

                <!-- Butiran Enjin -->
                <div class="card mb-4">
                  <div class="card-header bg-primary text-white">
                    Butiran Enjin
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                      <thead>
                        <tr style="border-bottom: 2px solid #999;">
                          <th style="background-color: #E6E6FA; width: 50%; border-bottom: 2px solid #999;">Saiz</th>
                          <th style="background-color: #FFFFFF; width: 50%; border-bottom: 2px solid #999;">Semasa Diperiksa</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td style="background-color: #E6E6FA;">Jenama</td>
                          <td><input type="text" class="form-control" name="jenama" placeholder="Jenama"></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Model</td>
                          <td><input type="text" class="form-control" name="model" placeholder="Model"></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Kuasa Kuda</td>
                          <td><input type="text" class="form-control" name="kuasa_kuda" placeholder="Kuasa Kuda"></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">No. Enjin</td>
                          <td><input type="text" class="form-control" name="no_enjin" placeholder="No. Enjin"></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Turbo</td>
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
                          <td style="background-color: #E6E6FA;">Keadaan Enjin</td>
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
                          <td style="background-color: #E6E6FA;">Penandaan Enjin Vessel (PEV)</td>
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
                          <td style="background-color: #E6E6FA;">No. PEV</td>
                          <td><input type="text" class="form-control" name="no_pev" placeholder="No. PEV"></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Tangki Minyak (Unit)</td>
                          <td><input type="text" class="form-control" name="tangki_minyak_unit" placeholder="Unit"></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Isi Padu Tangki Minyak (Liter)</td>
                          <td><input type="text" class="form-control" name="tangki_minyak_liter" placeholder="Liter"></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Generator (k.k.)</td>
                          <td><input type="text" class="form-control" name="generator_kk" placeholder="k.k."></td>
                        </tr>
                        <tr>
                          <td style="background-color: #E6E6FA;">Generator (kW)</td>
                          <td><input type="text" class="form-control" name="generator_kw" placeholder="kW"></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="p-3 text-center">
                  <button type="submit" class="btn btn-success" style="background-color: #198754;">Hantar</button>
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


@endsection

@push('scripts')
    @include('inc.sweetalert')
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const panjangInput = document.querySelector('input[name="panjang"]');
        const lebarInput = document.querySelector('input[name="lebar"]');
        const dalamInput = document.querySelector('input[name="dalam"]');
        const muatanInput = document.querySelector('input[name="tanan"]');
        
        function calculateMuatan() {
            const panjang = parseFloat(panjangInput.value) || 0;
            const lebar = parseFloat(lebarInput.value) || 0;
            const dalam = parseFloat(dalamInput.value) || 0;
            
            if (panjang > 0 && lebar > 0 && dalam > 0) {
                // GRT formula: (L × B × D) / 2.83
                // where L = length, B = breadth (width), D = depth
                const grt = (panjang * lebar * dalam) / 2.83;
                muatanInput.value = grt.toFixed(2);
            } else {
                muatanInput.value = '';
            }
        }
        
        // Add event listeners to calculate on input
        panjangInput.addEventListener('input', calculateMuatan);
        lebarInput.addEventListener('input', calculateMuatan);
        dalamInput.addEventListener('input', calculateMuatan);
    });
    </script>
@endpush
