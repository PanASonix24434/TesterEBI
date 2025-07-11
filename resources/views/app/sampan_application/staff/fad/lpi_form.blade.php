@extends('layouts.app')

@section('content')
<!--The select inputs for this page is wrongly rendered due to the app layout's select2 initialization on all select fields-->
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
  /* Override Bootstrap's default bold form-label */
  .form-label {
    font-weight: normal !important;
  }
  /* Style for section tables */
  .section-table {
    width: 100%;
    margin-bottom: 1rem;
  }
  .ratio-two-one-table td:first-child {
    width: 67%; /* Label column */
    padding: 0.5rem;
  }
  .ratio-two-one-table td:last-child {
    width: 33%; /* Input column */
    padding: 0.5rem;
  }
  .full-width-input {
    width: 100%;
  }
  .my-native-select {
  display: block !important;
}
</style>

<div class="container my-5 pt-10 text-center">
  <div class="row justify-content-center">
    <div class="col-12 col-md-12">
      <div class="card shadow mb-4">
        <!-- Tab navigation as card header -->
        <div class="card-header tab-header bg-primary">
          <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="pemilik-tab" data-bs-toggle="tab" data-bs-target="#pemilik" type="button" role="tab">Maklumat Pemilik</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="vesel-tab" data-bs-toggle="tab" data-bs-target="#vesel" type="button" role="tab">Maklumat Vesel</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="enjin-tab" data-bs-toggle="tab" data-bs-target="#enjin" type="button" role="tab">Maklumat Enjin</button>
            </li>
            <!-- Add other 5 tabs here later -->
          </ul>
        </div>

        <div class="card-body text-start">
          <div class="tab-content">
            
            <!-- Tab 1: Maklumat Pemilik -->
            <div class="tab-pane fade show active" id="pemilik" role="tabpanel">
              <form method="POST" action="#">
                @csrf
                <div class="row mb-3">
                  <div class="col-md-6 mb-3">
                    <label for="no_pendaftaran_vesel" class="form-label">No. Pendaftaran Vesel</label>
                    <input type="text" class="form-control" id="no_pendaftaran_vesel" name="no_pendaftaran_vesel" value="{{ $no_pendaftaran_vesel ?? '' }}" readonly>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="pangkalan" class="form-label">Pangkalan</label>
                    <input type="text" class="form-control" id="pangkalan" name="pangkalan" value="{{ $pangkalan ?? '' }}" readonly>
                  </div>
                </div>
                <div class="row mb-3">
                  <div class="col-md-6 mb-3">
                    <label for="nama_pemilik" class="form-label">Nama Pemilik Vesel</label>
                    <input type="text" class="form-control" id="nama_pemilik" name="nama_pemilik" value="{{ $nama_pemilik ?? '' }}" readonly>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="no_kp" class="form-label">No. K/P / No. Pendaftaran Syarikat</label>
                    <input type="text" class="form-control" id="no_kp" name="no_kp" value="{{ $no_kp ?? '' }}" readonly>
                  </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                  <button type="submit" class="btn btn-light">Simpan</button>
                  <button type="button" class="btn btn-primary" onclick="nextTab('vesel-tab')">Seterusnya</button>
                </div>
              </form>
            </div>

            <!-- Tab 2: Maklumat Vesel -->
            <div class="tab-pane fade" id="vesel" role="tabpanel">
              <form method="POST" action="#">
                @csrf

                <!-- Paku Penanda Lebar -->
                <h5 class="fw-bold">Paku Penanda Lebar</h5>
                <hr>
                <table class="table table-bordered section-table ratio-two-one-table">
                  <tr>
                    <td><label for="paku_penanda">Paku Penanda Lebar</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input my-native-select " id="paku_penanda" name="paku_penanda">
                        <option value="">-- Pilih --</option>
                        <option value="Ada">Ada</option>
                        <option value="Tiada">Tiada</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      <label for="paku_penanda_remarks">Ulasan</label>
                      <textarea class="form-control full-width-input" id="paku_penanda_remarks" name="paku_penanda_remarks" placeholder="Ulasan"></textarea>
                    </td>
                  </tr>
                </table>

                <!-- Rumah Kemudi -->
                <div class="mt-5">
                  <h5 class="fw-bold">Rumah Kemudi</h5>
                </div>
                <hr>
                <table class="table table-bordered section-table ratio-two-one-table">
                  <tr>
                    <td><label for="dicat_betul">Dicat dengan betul</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="dicat_betul" name="dicat_betul">
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="dicat_terang">Dicat dengan terang</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="dicat_terang" name="dicat_terang">
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="kod_zon">Kod Zon</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="kod_zon" name="kod_zon">
                        <option value="">-- Pilih --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="C2">C2</option>
                        <option value="C3">C3</option>
                        <option value="SKL">SKL</option>
                        <option value="P">P</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="diatas_bumbung">Di atas Bumbung</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="diatas_bumbung" name="diatas_bumbung">
                        <option value="">-- Pilih --</option>
                        <option value="Ada">Ada</option>
                        <option value="Tiada">Tiada</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      <label for="rumah_kemudi_remarks">Ulasan</label>
                      <textarea class="form-control full-width-input" id="rumah_kemudi_remarks" name="rumah_kemudi_remarks" placeholder="Ulasan"></textarea>
                    </td>
                  </tr>
                </table>

                <!-- Tanda Penukul Besi -->
                <div class="mt-5">
                  <h5 class="fw-bold">Tanda Penukul Besi</h5>
                </div>
                <hr>
                <table class="table table-bordered section-table ratio-two-one-table">
                  <tr>
                    <td><label for="tanda_laluan">Tanda di Bahagian Laluan</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="tanda_laluan" name="tanda_laluan">
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="huruf_kod">Huruf Kod Tanda</label></td>
                    <td>
                      <input type="text" class="form-control full-width-input" id="huruf_kod" name="huruf_kod" placeholder="Enter...">
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      <label for="tanda_penukul_remarks">Ulasan</label>
                      <textarea class="form-control full-width-input" id="tanda_penukul_remarks" name="tanda_penukul_remarks" placeholder="Ulasan"></textarea>
                    </td>
                  </tr>
                </table>

                <!-- No. Pendaftaran Vesel -->
                <div class="mt-5">
                  <h5 class="fw-bold">No. Pendaftaran Vesel</h5>
                </div>
                <hr>
                <table class="table table-bordered section-table ratio-two-one-table">
                  <tr>
                    <td><label for="ditebuk">Ditebuk</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="ditebuk" name="ditebuk">
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="dicat_terang_pendaftaran">Dicat dengan terang</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="dicat_terang_pendaftaran" name="dicat_terang_pendaftaran">
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      <label for="no_pendaftaran_remarks">Ulasan</label>
                      <textarea class="form-control full-width-input" id="no_pendaftaran_remarks" name="no_pendaftaran_remarks" placeholder="Ulasan"></textarea>
                    </td>
                  </tr>
                </table>

                <!-- QR Code -->
                <div class="mt-5">
                  <h5 class="fw-bold">Quick Response (QR) Code</h5>
                </div>
                <hr>
                <table class="table table-bordered section-table ratio-two-one-table">
                  <tr>
                    <td><label for="qr_dipasang">Dipasang</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="qr_dipasang" name="qr_dipasang">
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="qr_imbasan">Imbasan</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="qr_imbasan" name="qr_imbasan">
                        <option value="">-- Pilih --</option>
                        <option value="Berfungsi">Berfungsi</option>
                        <option value="Tidak Berfungsi">Tidak Berfungsi</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      <label for="qr_remarks">Ulasan</label>
                      <textarea class="form-control full-width-input" id="qr_remarks" name="qr_remarks" placeholder="Ulasan"></textarea>
                    </td>
                  </tr>
                </table>

                <!-- Untuk vesel pukat tunda -->
                <div class="mt-5">
                  <h5 class="fw-bold">(Untuk vesel pukat tunda berlesen sahaja)</h5>
                </div>
                <hr>
                <table class="table table-bordered section-table ratio-two-one-table">
                  <tr>
                    <td><label for="jalur_putih">Jalur Putih di Rumah Kemudi</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="jalur_putih" name="jalur_putih">
                        <option value="">-- Pilih --</option>
                        <option value="Ada">Ada</option>
                        <option value="Tiada">Tiada</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="dicat_terang_jalur">Dicat dengan terang</label></td>
                    <td>
                      <select class="notSelect2 form-select my-native-select full-width-input" id="dicat_terang_jalur" name="dicat_terang_jalur">
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td><label for="bilangan_net_drum">Bilangan Net Drum</label></td>
                    <td>
                      <input type="number" class="form-control full-width-input" id="bilangan_net_drum" name="bilangan_net_drum" placeholder="Net Drum">
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      <label for="pukat_tunda_remarks">Ulasan</label>
                      <textarea class="form-control full-width-input" id="pukat_tunda_remarks" name="pukat_tunda_remarks" placeholder="Ulasan"></textarea>
                    </td>
                  </tr>
                </table>

                <!-- Ukuran Dimensi Vesel (UDV) -->
                <div class="mt-5">
                  <h5 class="fw-bold">Ukuran Dimensi Vesel (UDV)</h5>
                </div>
                <hr>
                <table class="table table-bordered section-table ratio-two-one-table">
                  <tr>
                    <td><label>Panjang (m)</label></td>
                    <td><input type="number" class="form-control full-width-input" name="udv_panjang" placeholder="Enter..."></td>
                  </tr>
                  <tr>
                    <td><label>Lebar (m)</label></td>
                    <td><input type="number" class="form-control full-width-input" name="udv_lebar" placeholder="Enter..."></td>
                  </tr>
                  <tr>
                    <td><label>Dalam (m)</label></td>
                    <td><input type="number" class="form-control full-width-input" name="udv_dalam" placeholder="Enter..."></td>
                  </tr>
                  <tr>
                    <td><label>Muatan (GRT)</label></td>
                    <td><input type="number" class="form-control full-width-input" name="udv_muatan" placeholder="Enter..."></td>
                  </tr>
                </table>

                <!-- Ukuran Geometri Vesel (UGV) -->
                <div class="mt-5">
                  <h5 class="fw-bold">Ukuran Geometri Vesel (UGV)</h5>
                </div>
                <hr>
                <table class="table table-bordered section-table ratio-two-one-table">
                  <tr>
                    <td><label>A</label></td>
                    <td><input type="number" class="form-control full-width-input" name="ugv_a" placeholder="Enter..."></td>
                  </tr>
                  <tr>
                    <td><label>B</label></td>
                    <td><input type="number" class="form-control full-width-input" name="ugv_b" placeholder="Enter..."></td>
                  </tr>
                  <tr>
                    <td><label>C</label></td>
                    <td><input type="number" class="form-control full-width-input" name="ugv_c" placeholder="Enter..."></td>
                  </tr>
                  <tr>
                    <td><label>D</label></td>
                    <td><input type="number" class="form-control full-width-input" name="ugv_d" placeholder="Enter..."></td>
                  </tr>
                  <tr>
                    <td><label>E</label></td>
                    <td><input type="number" class="form-control full-width-input" name="ugv_e" placeholder="Enter..."></td>
                  </tr>
                  <tr>
                    <td><label>F</label></td>
                    <td><input type="number" class="form-control full-width-input" name="ugv_f" placeholder="Enter..."></td>
                  </tr>
                </table>

                               <!-- Ukuran Geometri Vesel (UGV) -->
                <div class="mt-5">
                  <h5 class="fw-bold">Gambar Vesel</h5>
                </div>
                <hr>
                <table class="table table-bordered section-table">
                  <tr>
                    <td><label>Gambar Sisi Kiri<span class="text-danger">*</span></label></td>
                    <td><input type="file" class="form-control"  name="vessel_pic_leftside" required></td>
                  </tr>
                  <tr>
                    <td><label>Gambar Keseluruhan<span class="text-danger">*</span></label></td>
                    <td><input type="file" class="form-control" name="vessel_pic_overall" required></td>
                  </tr>
                  <tr>
                    <td><label>Gambar Sisi Kanan</label></td>
                    <td><input type="file" class="form-control" name="vessel_pic_rightside"></td>
                  </tr>
                  <tr>
                    <td><label>Gambar Hadapan</label></td>
                    <td><input type="file" class="form-control" name="vessel_pic_front"></td>
                  </tr>
                  <tr>
                    <td><label>Gambar Belakang</label></td>
                    <td><input type="file" class="form-control" name="vessel_pic_back"></td>
                  </tr>
                </table>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">
                  <button type="button" class="btn btn-secondary" onclick="prevTab('pemilik-tab')">
                    <i class="fas fa-arrow-left"></i>
                  </button>
                  <button type="submit" class="btn btn-light">Simpan</button>
                  <button type="button" class="btn btn-primary" onclick="nextTab('enjin-tab')">Seterusnya</button>
                </div>

              </form>
            </div>

             <!-- Tab 3: Maklumat Enjin -->
                <div class="tab-pane fade" id="enjin" role="tabpanel">
                <form method="POST" action="#" enctype="multipart/form-data">
                    @csrf

                    <h5 class="fw-bold">Maklumat Enjin</h5>
                    <hr>
                    <table class="table table-bordered section-table ">
                      <colgroup>
                        <col style="width: 50%;">
                        <col style="width: 50%;">
                      </colgroup>
                    <thead class='text-center'>
                        <tr>
                        <th>Spesifikasi</th>
                        <th>Semasa Diperiksa</th>
                        </tr>
                    </thead>
                    <tbody class='text-left'>
                        <tr>
                        <td><label for="jenama">Jenama</label></td>
                        <td>
                            <select id="jenama" name="jenama" class="notSelect2 form-select my-native-select full-width-input">
                                <option value="">-- Pilih Jenama --</option>
                                @foreach($brands as $brand)
                                <option value="{{ $brand }}">{{ $brand }}</option>
                                @endforeach

                            </select>
                        </td>

                        </tr>
                        <tr>
                        <td><label for="model">Model</label></td>
                        <td>
                            <input type="text" id="model" name="model" class="form-control full-width-input" placeholder="Model">
                        </td>
                        </tr>
                        <tr>
                        <td><label for="turbo">Turbo</label></td>
                        <td>
                            <select id="turbo" name="turbo" class="notSelect2 form-select my-native-select full-width-input">
                            <option value="">-- Pilih --</option>
                            <option value="Ada">Ada</option>
                            <option value="Tiada">Tiada</option>
                            </select>
                        </td>
                        </tr>
                        <tr>
                        <td><label for="kuasa_kuda">Kuasa Kuda (hp)</label></td>
                        <td>
                            <input type="text" id="kuasa_kuda" name="kuasa_kuda" class="form-control full-width-input" placeholder="Kuasa Kuda">
                        </td>
                        </tr>
                        <tr>
                        <td><label for="no_enjin">No. Enjin</label></td>
                        <td>
                            <input type="text" id="no_enjin" name="no_enjin" class="form-control full-width-input" placeholder="No. Enjin">
                        </td>
                        </tr>
                        <tr>
                        <td><label for="penandaan_pev">Penandaan Enjin Vesel (PEV)</label></td>
                        <td>
                            <select id="penandaan_pev" name="penandaan_pev" class="notSelect2 form-select my-native-select full-width-input">
                            <option value="">-- Pilih --</option>
                            <option value="Ada">Ada</option>
                            <option value="Tiada">Tiada</option>
                            </select>
                        </td>
                        </tr>
                    </table>
                    <br>
                    <h5 class="fw-bold">Gambar Enjin</h5>
                    <hr>
                    <table class="table table-bordered section-table">
                        
                      <colgroup>
                        <col style="width: 50%;">
                        <col style="width: 50%;">
                      </colgroup>
                    <thead>
                        <tr>
                        <td><label for="gambar_enjin">Gambar Enjin</label></td>
                        <td>
                            <input type="file" id="gambar_enjin" name="gambar_enjin" class="form-control full-width-input">
                        </td>
                        </tr>
                        <tr>
                        <td><label for="gambar_no_enjin">Gambar No. Enjin</label></td>
                        <td>
                            <input type="file" id="gambar_no_enjin" name="gambar_no_enjin" class="form-control full-width-input">
                        </td>
                        </tr>
                        <tr>
                        <td><label for="gambar_pev">Gambar Penandaan Enjin Vesel (PEV)</label></td>
                        <td>
                            <input type="file" id="gambar_pev" name="gambar_pev" class="form-control full-width-input">
                        </td>
                        </tr>
                        <tr>
                        <td><label for="gambar_turbo">Gambar Turbo</label></td>
                        <td>
                            <input type="file" id="gambar_turbo" name="gambar_turbo" class="form-control full-width-input">
                        </td>
                        </tr>
                        <tr>
                        <td><label for="gambar_generator">Gambar Generator</label></td>
                        <td>
                            <input type="file" id="gambar_generator" name="gambar_generator" class="form-control full-width-input">
                        </td>
                        </tr>
                    </tbody>
                    </table>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary" onclick="prevTab('vesel-tab')">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <button type="submit" class="btn btn-light">Simpan</button>
                    <button type="button" class="btn btn-primary" onclick="nextTab('peralatan-tab')">Seterusnya</button>
                    </div>

                </form>
                </div>
            </div>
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
  
</script>
@endsection