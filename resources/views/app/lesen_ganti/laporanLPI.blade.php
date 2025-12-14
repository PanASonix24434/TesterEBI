@extends('layouts.app')

@push('styles')
    <style type="text/css">
      .select2-container {
        width: 100% !important;
      }
      .nav-tabs .nav-link {
        background-color: #007bff;
        color: white;
        border: 1px solid #dee2e6;
        border-bottom: none;
      }

      .nav-tabs .nav-link:hover {
        background-color: #0056b3;
        color: white;
      }

      .nav-tabs .nav-link.active {
        background-color: white;
        color: black;
        border-color: #dee2e6 #dee2e6 white;
      }

      #gambar-pemeriksaan th {
        color: white;
        background-color: #007bff;
      }
    </style>
@endpush

@section('content')

    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <h3 class="mb-2">Laporan LPI 1B/95</h3>
                    </div>
                </div>

                <div class="card">

                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs" id="custom-content-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="maklumat-pemilik-tab" data-toggle="tab" href="#maklumat-pemilik" role="tab" aria-controls="maklumat-pemilik" aria-selected="true">Maklumat Pemilik</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="maklumat-vesel-tab" data-toggle="tab" href="#maklumat-vesel" role="tab" aria-controls="maklumat-vesel" aria-selected="false">Maklumat Vesel</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="maklumat-enjin-tab" data-toggle="tab" href="#maklumat-enjin" role="tab" aria-controls="maklumat-enjin" aria-selected="false">Maklumat Enjin</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="peralatan-tab" data-toggle="tab" href="#peralatan" role="tab" aria-controls="peralatan" aria-selected="false">Peralatan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="butiran-pemeriksaan-tab" data-toggle="tab" href="#butiran-pemeriksaan" role="tab" aria-controls="butiran-pemeriksaan" aria-selected="false">Butiran Pemeriksaan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="gambar-pemeriksaan-tab" data-toggle="tab" href="#gambar-pemeriksaan" role="tab" aria-controls="gambar-pemeriksaan" aria-selected="false">Gambar Pemeriksaan</a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body pb-0">
                        <div class="tab-content" id="custom-content-tabContent">
                            
                            <!-- Maklumat Pemilik -->
                            <div class="tab-pane fade show active" id="maklumat-pemilik" role="tabpanel" aria-labelledby="maklumat-pemilik-tab">
                              <form method="POST" action="{{ route('licenseReplacement.hantarMaklumatPemilik', $replacement->id) }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="maklumat-pemilik">
                                <div class="form-row mb-3">
                                  <div class="col-md-6">
                                    <label for="noVesel">No. Pendaftaran Vesel</label>
                                    <input type="text" class="form-control" id="noVesel" value="{{ $replacement->vessel->vessel_no }}" readonly>
                                  </div>
                                  <div class="col-md-6">
                                    <label for="pangkalan">Pangkalan</label>
                                    <input type="text" class="form-control" id="pangkalan" value="{{ $replacement->vessel->zone }}" readonly>
                                  </div>
                                </div>

                                <div class="form-row mb-4">
                                  <div class="col-md-6">
                                    <label for="pemilikVesel">Nama Empunya Vesel</label>
                                    <input type="text" class="form-control" id="pemilikVesel" value="{{ $replacement->vessel->owner->name }}" readonly>
                                  </div>
                                  <div class="col-md-6">
                                    <label for="noKP-syarikat">No. K/P / No. Pendaftaran Syarikat</label>
                                    <input type="text" class="form-control" id="noKP-syarikat" value="{{ $replacement->vessel->owner->icno }}" readonly>
                                  </div>
                                </div>

                                <div class="form-group text-right">
                                    <button type="button" class="btn btn-secondary" data-target-tab="#maklumat-vesel-tab">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                              </form>
                            </div>

                            <!-- Maklumat Vesel -->
                            <div class="tab-pane fade" id="maklumat-vesel" role="tabpanel" aria-labelledby="maklumat-vesel-tab">
                              <form method="POST" action="{{ route('licenseReplacement.hantarMaklumatVesel', $replacement->id) }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="maklumat-vesel">
                                <!-- Paku Penanda Lebar -->
                                <div>
                                  <h5 class="mb-3">Paku Penanda Lebar</h5>
                                  <hr class="my-4 mb-0">

                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                      <table class="table table-bordered align-middle mb-0">
                                      <tbody>
                                        <!-- Paku Penanda Lebar -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="status_paku" class="fw-semibold mb-0">Paku Penanda Lebar</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="status_paku" id="status_paku" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('status_paku', $maklumatVesel->status_paku ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                              <option value="0" {{ old('status_paku', $maklumatVesel->status_paku ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                            </select>
                                          </td>
                                        </tr>
                                        <tr>
                                          <td colspan="2">
                                            <textarea name="ulasan_paku" id="ulasan_paku" class="form-control" rows="4" placeholder="Masukkan ulasan di sini..." {{ ($disabled ?? false) ? 'disabled' : '' }}>{{ old('ulasan_paku', $maklumatVesel->ulasan_paku ?? '') }}</textarea>
                                          </td>
                                        </tr>
                                      </tbody>
                                      </table>
                                    </div>
                                  </div> 
                                </div>

                                <!-- Rumah Kemudi -->
                                <div>
                                  <h5 class="mb-3 mt-5">Rumah Kemudi</h5>
                                  <hr class="my-4 mb-0">

                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                      <table class="table table-bordered align-middle mb-0">
                                      <tbody>
                                        <!-- Dicat dengan betul -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="rumah_cat_betul" class="mb-0 fw-semibold">Dicat dengan betul</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="rumah_cat_betul" id="rumah_cat_betul" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                            <option value="">Please Choose</option>
                                            <option value="1" {{ old('rumah_cat_betul', $maklumatVesel->rumah_cat_betul ?? '') == '1' ? 'selected' : '' }}>Ya</option>
                                            <option value="0" {{ old('rumah_cat_betul', $maklumatVesel->rumah_cat_betul ?? '') == '0' ? 'selected' : '' }}>Tidak</option>
                                          </select>
                                          </td>
                                        </tr>

                                        <!-- Dicat dengan terang -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="rumah_cat_terang" class="mb-0 fw-semibold">Dicat dengan terang</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="rumah_cat_terang" id="rumah_cat_terang" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('rumah_cat_terang', $maklumatVesel->rumah_cat_terang ?? '') == '1' ? 'selected' : '' }}>Ya</option>
                                              <option value="0" {{ old('rumah_cat_terang', $maklumatVesel->rumah_cat_terang ?? '') == '0' ? 'selected' : '' }}>Tidak</option>
                                            </select>
                                          </td>
                                        </tr>
                                        
                                        <!-- Kod Zon -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="kod_zon" class="mb-0 fw-semibold">Kod Zon</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="kod_zon" id="kod_zon" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="A" {{ old('kod_zon', $maklumatVesel->kod_zon ?? '') == 'A' ? 'selected' : '' }}>A</option>
                                              <option value="B" {{ old('kod_zon', $maklumatVesel->kod_zon ?? '') == 'B' ? 'selected' : '' }}>B</option>
                                              <option value="C" {{ old('kod_zon', $maklumatVesel->kod_zon ?? '') == 'C' ? 'selected' : '' }}>C</option>
                                              <option value="C2" {{ old('kod_zon', $maklumatVesel->kod_zon ?? '') == 'C2' ? 'selected' : '' }}>C2</option>
                                              <option value="C3" {{ old('kod_zon', $maklumatVesel->kod_zon ?? '') == 'C3' ? 'selected' : '' }}>C3</option>
                                              <option value="SKL" {{ old('kod_zon', $maklumatVesel->kod_zon ?? '') == 'SKL' ? 'selected' : '' }}>SKL</option>
                                              <option value="P" {{ old('kod_zon', $maklumatVesel->kod_zon ?? '') == 'P' ? 'selected' : '' }}>P</option>                                        
                                            </select>
                                          </td>
                                        </tr>
                                        
                                        <!-- Di atas Bumbung -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="atas_bumbung" class="mb-0 fw-semibold">Di atas Bumbung</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="atas_bumbung" id="atas_bumbung" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('atas_bumbung', $maklumatVesel->atas_bumbung ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                              <option value="0" {{ old('atas_bumbung', $maklumatVesel->atas_bumbung ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                            </select>
                                          </td>
                                        </tr>
                                        
                                        <tr>
                                          <td colspan="2">
                                            <textarea name="ulasan_kemudi" id="ulasan_kemudi" class="form-control" rows="4" placeholder="Masukkan ulasan di sini..." {{ ($disabled ?? false) ? 'disabled' : '' }}>{{ old('ulasan_kemudi', $maklumatVesel->ulasan_kemudi ?? '') }}</textarea>
                                          </td>
                                        </tr>
                                      </tbody>
                                      </table>
                                    </div>
                                  </div> 
                                </div>

                                <!-- Tanda Penukul Besi -->
                                <div>
                                  <h5 class="mb-3 mt-5">Tanda Penukul Besi</h5>
                                  <hr class="my-4 mb-0">

                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                      <table class="table table-bordered align-middle mb-0">
                                      <tbody>
                                        <!-- Tanda di Bahagian Laluan -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="tanda_laluan" class="mb-0 fw-semibold">Tanda di Bahagian Laluan</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="tanda_laluan" id="tanda_laluan" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('tanda_laluan', $maklumatVesel->tanda_laluan ?? '') == '1' ? 'selected' : '' }}>Ya</option>
                                              <option value="0" {{ old('tanda_laluan', $maklumatVesel->tanda_laluan ?? '') == '0' ? 'selected' : '' }}>Tidak</option>
                                            </select>
                                          </td>
                                        </tr>

                                        <!-- Huruf Kod Tanda -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="huruf_kod" class="mb-0 fw-semibold">Huruf Kod Tanda</label>
                                          </td>
                                          <td class="w-30">
                                            <input type="text" class="form-control" name="huruf_kod" value="{{ old('huruf_kod', $maklumatVesel->huruf_kod ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        
                                        <tr>
                                          <td colspan="2">
                                            <textarea name="ulasan_tanda" id="ulasan_tanda" class="form-control" rows="4" placeholder="Masukkan ulasan di sini..." {{ ($disabled ?? false) ? 'disabled' : '' }}>{{ old('ulasan_tanda', $maklumatVesel->ulasan_tanda ?? '') }}</textarea>
                                          </td>
                                        </tr>
                                      </tbody>
                                      </table>
                                    </div>
                                  </div> 
                                </div>

                                <!-- No. Pendaftaran Vesel -->
                                <div>
                                  <h5 class="mb-3 mt-5">No. Pendaftaran Vesel</h5>
                                  <hr class="my-4 mb-0">

                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                      <table class="table table-bordered align-middle mb-0">
                                      <tbody>
                                        <!-- Ditebuk -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="ditebuk" class="mb-0 fw-semibold">Ditebuk</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="ditebuk" id="ditebuk" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('ditebuk', $maklumatVesel->ditebuk ?? '') == '1' ? 'selected' : '' }}>Ya</option>
                                              <option value="0" {{ old('ditebuk', $maklumatVesel->ditebuk ?? '') == '0' ? 'selected' : '' }}>Tidak</option>
                                            </select>
                                          </td>
                                        </tr>

                                        <!-- Dicat dengan terang -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="no_daftar_terang" class="mb-0 fw-semibold">
                                              Dicat Dengan Terang
                                            </label>
                                          </td>
                                          <td class="w-30">
                                            <select name="no_daftar_terang" id="no_daftar_terang" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('no_daftar_terang', $maklumatVesel->no_daftar_terang ?? '') == '1' ? 'selected' : '' }}>Ya</option>
                                              <option value="0" {{ old('no_daftar_terang', $maklumatVesel->no_daftar_terang ?? '') == '0' ? 'selected' : '' }}>Tidak</option>
                                            </select>
                                          </td>
                                        </tr>
                                        
                                        <tr>
                                          <td colspan="2">
                                            <textarea name="ulasan_no_vesel" id="ulasan_no_vesel" class="form-control" rows="4" placeholder="Masukkan ulasan di sini..." {{ ($disabled ?? false) ? 'disabled' : '' }}>{{ old('ulasan_no_vesel', $maklumatVesel->ulasan_no_vesel ?? '') }}</textarea>
                                          </td>
                                        </tr>
                                      </tbody>
                                      </table>
                                    </div>
                                  </div> 
                                </div>

                                <!-- Quick Response(QR) Code -->
                                <div>
                                  <h5 class="mb-3 mt-5">Quick Response(QR) Code</h5>
                                  <hr class="my-4 mb-0">

                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                      <table class="table table-bordered align-middle mb-0">
                                      <tbody>
                                        <!-- Dipasang -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="dipasang" class="mb-0 fw-semibold">Dipasang</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="dipasang" id="dipasang" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('dipasang', $maklumatVesel->dipasang ?? '') == '1' ? 'selected' : '' }}>Ya</option>
                                              <option value="0" {{ old('dipasang', $maklumatVesel->dipasang ?? '') == '0' ? 'selected' : '' }}>Tidak</option>
                                            </select>
                                          </td>
                                        </tr>

                                        <!-- Imbasan -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="imbasan" class="mb-0 fw-semibold">
                                              Imbasan
                                            </label>
                                          </td>
                                          <td class="w-30">
                                            <select name="imbasan" id="imbasan" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('imbasan', $maklumatVesel->imbasan ?? '') == '1' ? 'selected' : '' }}>Berfungsi</option>
                                              <option value="0" {{ old('imbasan', $maklumatVesel->imbasan ?? '') == '0' ? 'selected' : '' }}>Tidak Berfungsi</option>
                                            </select>
                                          </td>
                                        </tr>
                                        
                                        <tr>
                                          <td colspan="2">
                                            <textarea name="ulasan_qr" id="ulasan_qr" class="form-control" rows="4" placeholder="Masukkan ulasan di sini..." {{ ($disabled ?? false) ? 'disabled' : '' }}>{{ old('ulasan_qr', $maklumatVesel->ulasan_qr ?? '') }}</textarea>
                                          </td>
                                        </tr>
                                      </tbody>
                                      </table>
                                    </div>
                                  </div> 
                                </div>

                                <!-- Vesel Pukat Tunda -->
                                <div>
                                  <h5 class="mb-3 mt-5">(Untuk vesel pukat tunda berlesen sahaja)</h5>
                                  <hr class="my-4 mb-0">

                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                      <table class="table table-bordered align-middle mb-0">
                                      <tbody>
                                        <!-- Jalur Putih -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="jalur_putih" class="mb-0 fw-semibold">
                                              Jalur Putih di rumah kemudi
                                            </label>
                                          </td>
                                          <td class="w-30">
                                            <select name="jalur_putih" id="jalur_putih" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('jalur_putih', $maklumatVesel->jalur_putih ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                              <option value="0" {{ old('jalur_putih', $maklumatVesel->jalur_putih ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                            </select>
                                          </td>
                                        </tr>

                                        <!-- Dicat dengan terang -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="vesel_pukat_terang" class="mb-0 fw-semibold">
                                              Dicat Dengan Terang
                                            </label>
                                          </td>
                                          <td class="w-30">
                                            <select name="vesel_pukat_terang" id="vesel_pukat_terang" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('vesel_pukat_terang', $maklumatVesel->vesel_pukat_terang ?? '') == '1' ? 'selected' : '' }}>Ya</option>
                                              <option value="0" {{ old('vesel_pukat_terang', $maklumatVesel->vesel_pukat_terang ?? '') == '0' ? 'selected' : '' }}>Tidak</option>
                                            </select>
                                          </td>
                                        </tr>

                                        <!-- Petak Ikan -->
                                        <tr>
                                          <td class="w-70 align-middle">
                                            <label for="petak_ikan" class="mb-0 fw-semibold">Petak Ikan</label>
                                          </td>
                                          <td class="w-30">
                                            <input type="text" class="form-control" id="petak_ikan" value="{{ old('petak_ikan', $maklumatVesel->petak_ikan ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        
                                        <tr>
                                          <td colspan="2">
                                            <textarea name="ulasan_vesel_pukat" id="ulasan_vesel_pukat" class="form-control" rows="4" placeholder="Masukkan ulasan di sini..." {{ ($disabled ?? false) ? 'disabled' : '' }}>{{ old('ulasan_vesel_pukat', $maklumatVesel->ulasan_vesel_pukat ?? '') }}</textarea>
                                          </td>
                                        </tr>
                                      </tbody>
                                      </table>
                                    </div>
                                  </div> 
                                </div>

                                <!-- Ukuran Vesel -->
                                <div>
                                  <h5 class="mb-3 mt-5">Ukuran Vesel</h5>
                                  <hr class="my-4">
                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                        <table class="table table-bordered align-middle mb-0">
                                          <thead class="bg-white">
                                            <tr>
                                              <th class="text-center w-50">Saiz</th>
                                              <th class="text-center w-50">Semasa Diperiksa</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <!-- Panjang -->
                                            <tr>
                                              <td>
                                                <label for="panjang_vesel" class="fw-semibold mb-0">Panjang (m)</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="panjang_vesel" placeholder="Enter ..." value="{{ old('panjang_vesel', $maklumatVesel->panjang_vesel ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- Lebar -->
                                            <tr>
                                              <td>
                                                <label for="lebar_vesel" class="fw-semibold mb-0">Lebar (m)</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="lebar_vesel" placeholder="Enter ..." value="{{ old('lebar_vesel', $maklumatVesel->lebar_vesel ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- Dalam -->
                                            <tr>
                                              <td>
                                                <label for="dalam_vesel" class="fw-semibold mb-0">Dalam (m)</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="dalam_vesel" placeholder="Enter ..." value="{{ old('dalam_vesel', $maklumatVesel->dalam_vesel ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- Muatan -->
                                            <tr>
                                              <td>
                                                <label for="muatan_vesel" class="fw-semibold mb-0">Muatan (GRT)</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="muatan_vesel" placeholder="Enter ..." value="{{ old('muatan_vesel', $maklumatVesel->muatan_vesel ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>
                                          </tbody>
                                        </table>
                                    </div>
                                  </div>
                                </div>

                                <!-- Ukuran Geometri Vesel (UGV) -->
                                <div>
                                  <h5 class="mb-3 mt-5">Ukuran Geometri Vesel (UGV)</h5>
                                  <hr class="my-4">
                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                        <table class="table table-bordered align-middle mb-0">
                                          <thead class="bg-white">
                                            <tr>
                                              <th class="text-center w-50">Saiz</th>
                                              <th class="text-center w-50">Semasa Diperiksa</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <!-- A -->
                                            <tr>
                                              <td>
                                                <label for="ukuran_a" class="fw-semibold mb-0">A</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="ukuran_a" placeholder="Enter ..." value="{{ old('ukuran_a', $maklumatVesel->ukuran_a ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- B -->
                                            <tr>
                                              <td>
                                                <label for="ukuran_b" class="fw-semibold mb-0">B</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="ukuran_b" placeholder="Enter ..." value="{{ old('ukuran_b', $maklumatVesel->ukuran_b ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- C -->
                                            <tr>
                                              <td>
                                                <label for="ukuran_c" class="fw-semibold mb-0">C</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="ukuran_c" placeholder="Enter ..." value="{{ old('ukuran_c', $maklumatVesel->ukuran_c ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- D -->
                                            <tr>
                                              <td>
                                                <label for="ukuran_d" class="fw-semibold mb-0">D</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="ukuran_d" placeholder="Enter ..." value="{{ old('ukuran_d', $maklumatVesel->ukuran_d ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- E -->
                                            <tr>
                                              <td>
                                                <label for="ukuran_e" class="fw-semibold mb-0">E</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="ukuran_e" placeholder="Enter ..." value="{{ old('ukuran_e', $maklumatVesel->ukuran_e ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- F -->
                                            <tr>
                                              <td>
                                                <label for="ukuran_f" class="fw-semibold mb-0">F</label>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="ukuran_f" placeholder="Enter ..." value="{{ old('ukuran_f', $maklumatVesel->ukuran_f ?? '') }}" step="0.01" min="0" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>
                                          </tbody>
                                        </table>
                                    </div>
                                  </div>
                                </div>

                                <!-- Button -->
                                <div class="form-group text-right">
                                  <button type="button" class="btn btn-dark me-2" data-target-tab="#maklumat-pemilik-tab">
                                      <i class="fa fa-arrow-left"></i> Kembali
                                  </button>
                                  @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                    @endif
                                    <button type="button" class="btn btn-secondary" data-target-tab="#maklumat-enjin-tab">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                              </form>
                            </div>

                            <!-- Maklumat Enjin -->
                            <div class="tab-pane fade" id="maklumat-enjin" role="tabpanel" aria-labelledby="maklumat-enjin-tab">
                                <form method="POST" action="{{ route('licenseReplacement.hantarMaklumatEnjin', $replacement->id) }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="maklumat-enjin">
                                <div>
                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                        <table class="table table-bordered align-middle mb-0">
                                          <thead class="bg-white">
                                            <tr>
                                              <th class="text-center w-50">Spesifikasi</th>
                                              <th class="text-center w-50">Semasa Diperiksa</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <!-- Jenama -->
                                            <tr>
                                              <td>
                                                <label for="jenama_enjin" class="fw-semibold mb-0">Jenama</label>
                                              </td>
                                              <td>
                                                <select name="jenama_enjin" id="jenama_enjin" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="Yamaha" {{ old('jenama_enjin', $maklumatEnjin->jenama_enjin ?? '') == 'Yamaha' ? 'selected' : '' }}>Yamaha</option>
                                                  <option value="Suzuki" {{ old('jenama_enjin', $maklumatEnjin->jenama_enjin ?? '') == 'Suzuki' ? 'selected' : '' }}>Suzuki</option>
                                                  <option value="Honda" {{ old('jenama_enjin', $maklumatEnjin->jenama_enjin ?? '') == 'Honda' ? 'selected' : '' }}>Honda</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Model Enjin -->
                                            <tr>
                                              <td>
                                                <label for="model_enjin" class="fw-semibold mb-0">Model Enjin</label>
                                              </td>
                                              <td>
                                                <input type="text" class="form-control" name="model_enjin" placeholder="Enter ..." value="{{ old('model_enjin', $maklumatEnjin->model_enjin ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- Turbo -->
                                            <tr>
                                              <td>
                                                <label for="turbo_enjin" class="fw-semibold mb-0">Turbo</label>
                                              </td>
                                              <td>
                                                <select name="turbo_enjin" id="turbo_enjin" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('turbo_enjin', $maklumatEnjin->turbo_enjin ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('turbo_enjin', $maklumatEnjin->turbo_enjin ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Kuasa Kuda -->
                                            <tr>
                                              <td>
                                                <label for="hp_enjin" class="fw-semibold mb-0">Kuasa Kuda (hp)</label>
                                              </td>
                                              <td>
                                                <input type="text" class="form-control" name="hp_enjin" placeholder="Enter ..." value="{{ old('hp_enjin', $maklumatEnjin->hp_enjin ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- No. Enjin -->
                                            <tr>
                                              <td>
                                                <label for="no_enjin" class="fw-semibold mb-0">No. Enjin</label>
                                              </td>
                                              <td>
                                                <input type="text" class="form-control" name="no_enjin" placeholder="Enter ..." value="{{ old('no_enjin', $maklumatEnjin->no_enjin ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                            </tr>

                                            <!-- Penandaan Enjin Vesel (PEV) / Cetakan Enjin -->
                                            <tr>
                                              <td>
                                                <label for="tanda_enjin" class="fw-semibold mb-0">Penandaan Enjin Vesel (PEV) / Cetakan Enjin</label>
                                              </td>
                                              <td>
                                                <select name="tanda_enjin" id="tanda_enjin" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('tanda_enjin', $maklumatEnjin->tanda_enjin ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('tanda_enjin', $maklumatEnjin->tanda_enjin ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                            </tr>
                                          </tbody>
                                        </table>
                                    </div>
                                  </div>
                                </div>

                                <!-- Button -->
                                <div class="form-group text-right">
                                  <button type="button" class="btn btn-dark me-2" data-target-tab="#maklumat-vesel-tab">
                                      <i class="fa fa-arrow-left"></i> Kembali
                                  </button>
                                  @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                    @endif
                                    <button type="button" class="btn btn-secondary" data-target-tab="#peralatan-tab">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                                </form>
                            </div>

                            <!-- Peralatan -->
                            <div class="tab-pane fade" id="peralatan" role="tabpanel" aria-labelledby="peralatan-tab">
                              <form method="POST" action="{{ route('licenseReplacement.hantarPeralatan', $replacement->id) }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="peralatan">
                                <!-- Pelayaran -->
                                <div>
                                  <h5 class="mb-3">Pelayaran</h5>
                                  <hr class="my-4">
                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                      <table class="table table-bordered align-middle mb-0">
                                          <thead class="bg-white">
                                            <tr>
                                              <th class="text-center w-40">Alatan</th>
                                              <th class="text-center w-25">Status</th>
                                              <th class="text-center w-10">Kuantiti</th>
                                              <th class="text-center w-25">Keadaan</th>
                                            </tr>
                                          </thead>
                                          <tbody>

                                            <!-- Lampu Pelayaran -->
                                            <tr>
                                              <td>
                                                <label for="lampu_pelayaran" class="fw-semibold mb-0">Lampu Pelayaran (hijau/merah)</label>
                                              </td>
                                              <td>
                                                <select name="status_lampu" id="status_lampu" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_lampu', $peralatan->status_lampu ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_lampu', $peralatan->status_lampu ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="kuantiti_lampu" value="{{ old('kuantiti_lampu', $peralatan->kuantiti_lampu ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                              <td>
                                                <select name="keadaan_lampu" id="keadaan_lampu" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('keadaan_lampu', $peralatan->keadaan_lampu ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                                  <option value="0" {{ old('keadaan_lampu', $peralatan->keadaan_lampu ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- MTU -->
                                            <tr>
                                              <td>
                                                <label for="mtu" class="fw-semibold mb-0">MTU</label>
                                              </td>
                                              <td>
                                                <select name="status_mtu" id="status_mtu" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_mtu', $peralatan->status_mtu ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_mtu', $peralatan->status_mtu ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="kuantiti_mtu" value="{{ old('kuantiti_mtu', $peralatan->kuantiti_mtu ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                              <td>
                                                <select name="keadaan_mtu" id="keadaan_mtu" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('keadaan_mtu', $peralatan->keadaan_mtu ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                                  <option value="0" {{ old('keadaan_mtu', $peralatan->keadaan_mtu ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- AIS -->
                                            <tr>
                                              <td>
                                                <label for="ais" class="fw-semibold mb-0">AIS</label>
                                              </td>
                                              <td>
                                                <select name="status_ais" id="status_ais" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_ais', $peralatan->status_ais ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_ais', $peralatan->status_ais ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="kuantiti_ais" value="{{ old('kuantiti_ais', $peralatan->kuantiti_ais ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                              <td>
                                                <select name="keadaan_ais" id="keadaan_ais" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('keadaan_ais', $peralatan->keadaan_ais ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                                  <option value="0" {{ old('keadaan_ais', $peralatan->keadaan_ais ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- GPS -->
                                            <tr>
                                              <td>
                                                <label for="gps" class="fw-semibold mb-0">GPS</label>
                                              </td>
                                              <td>
                                                <select name="status_gps" id="status_gps" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_gps', $peralatan->status_gps ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_gps', $peralatan->status_gps ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="kuantiti_gps" value="{{ old('kuantiti_gps', $peralatan->kuantiti_gps ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                              <td>
                                                <select name="keadaan_gps" id="keadaan_gps" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('keadaan_gps', $peralatan->keadaan_gps ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                                  <option value="0" {{ old('keadaan_gps', $peralatan->keadaan_gps ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                                </select>
                                              </td>
                                            </tr>
                                          </tbody>
                                      </table>
                                    </div>
                                  </div>
                                </div>

                                <!-- Keselamatan -->
                                <div>
                                  <h5 class="mb-3 mt-5">Dan Keselamatan</h5>
                                  <hr class="my-4">
                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                        <table class="table table-bordered align-middle mb-0">
                                          <thead class="bg-white">
                                            <tr>
                                              <th class="text-center w-40">Alatan</th>
                                              <th class="text-center w-25">Status</th>
                                              <th class="text-center w-10">Kuantiti</th>
                                              <th class="text-center w-25">Keadaan</th>
                                            </tr>
                                          </thead>
                                          <tbody>

                                            <!-- Pelampung Keselamatan -->
                                            <tr>
                                              <td>
                                                <label for="pelampung" class="fw-semibold mb-0">Pelampung Keselamatan</label>
                                              </td>
                                              <td>
                                                <select name="status_pelampung" id="status_pelampung" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_pelampung', $peralatan->status_pelampung ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_pelampung', $peralatan->status_pelampung ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="kuantiti_pelampung" value="{{ old('kuantiti_pelampung', $peralatan->kuantiti_pelampung ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                              <td>
                                                <select name="keadaan_pelampung" id="keadaan_pelampung" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('keadaan_pelampung', $peralatan->keadaan_pelampung ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                                  <option value="0" {{ old('keadaan_pelampung', $peralatan->keadaan_pelampung ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Boya -->
                                            <tr>
                                              <td>
                                                <label for="boya" class="fw-semibold mb-0">Boya Keselamatan</label>
                                              </td>
                                              <td>
                                                <select name="status_boya" id="status_boya" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_boya', $peralatan->status_boya ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_boya', $peralatan->status_boya ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="kuantiti_boya" value="{{ old('kuantiti_boya', $peralatan->kuantiti_boya ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                              <td>
                                                <select name="keadaan_boya" id="keadaan_boya" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('keadaan_boya', $peralatan->keadaan_boya ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                                  <option value="0" {{ old('keadaan_boya', $peralatan->keadaan_boya ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Alat Pemadam Api -->
                                            <tr>
                                              <td>
                                                <label for="pemadam_api" class="fw-semibold mb-0">Alat Pemadam Api</label>
                                              </td>
                                              <td>
                                                <select name="status_pemadam_api" id="status_pemadam_api" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_pemadam_api', $peralatan->status_pemadam_api ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_pemadam_api', $peralatan->status_pemadam_api ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="kuantiti_pemadam_api" value="{{ old('kuantiti_pemadam_api', $peralatan->kuantiti_pemadam_api ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                              <td>
                                                <select name="keadaan_pemadam_api" id="keadaan_pemadam_api" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('keadaan_pemadam_api', $peralatan->keadaan_pemadam_api ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                                  <option value="0" {{ old('keadaan_pemadam_api', $peralatan->keadaan_pemadam_api ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Rakit Keselamatan -->
                                            <tr>
                                              <td>
                                                <label for="rakit" class="fw-semibold mb-0">Rakit Keselamatan</label>
                                              </td>
                                              <td>
                                                <select name="status_rakit" id="status_rakit" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_rakit', $peralatan->status_rakit ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_rakit', $peralatan->status_rakit ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="number" class="form-control" name="kuantiti_rakit" value="{{ old('kuantiti_rakit', $peralatan->kuantiti_rakit ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              </td>
                                              <td>
                                                <select name="keadaan_rakit" id="keadaan_rakit" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('keadaan_rakit', $peralatan->keadaan_rakit ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                                  <option value="0" {{ old('keadaan_rakit', $peralatan->keadaan_rakit ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                                </select>
                                              </td>
                                            </tr>
                                          </tbody>
                                        </table>
                                    </div>
                                  </div>
                                </div>

                                <!-- Kelengkapan Penangkapan Ikan -->
                                <div>
                                  <h5 class="mb-3 mt-5">Kelengkapan Penangkapan Ikan</h5>
                                  <hr class="my-4">
                                  <div class="table-responsive">
                                    <div class="card-body p-4">
                                        <table class="table table-bordered align-middle mb-0">
                                          <thead class="bg-white">
                                            <tr>
                                              <th class="text-center w-70">Alatan</th>
                                              <th class="text-center w-30">Status</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <!-- Echo Sounder -->
                                            <tr>
                                              <td>
                                                <label for="echo_sounder" class="fw-semibold mb-0">Echo Sounder</label>
                                              </td>
                                              <td>
                                                <select name="status_echo_sounder" id="status_echo_sounder" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_echo_sounder', $peralatan->status_echo_sounder ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_echo_sounder', $peralatan->status_echo_sounder ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Sonar -->
                                            <tr>
                                              <td>
                                                <label for="sonar" class="fw-semibold mb-0">Sonar</label>
                                              </td>
                                              <td>
                                                <select name="status_sonar" id="status_sonar" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_sonar', $peralatan->status_sonar ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_sonar', $peralatan->status_sonar ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Radio Wireless -->
                                            <tr>
                                              <td>
                                                <label for="radio_wireless" class="fw-semibold mb-0">Radio Wireless</label>
                                              </td>
                                              <td>
                                                <select name="status_radio_wireless" id="status_radio_wireless" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_radio_wireless', $peralatan->status_radio_wireless ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_radio_wireless', $peralatan->status_radio_wireless ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Net Hauler -->
                                            <tr>
                                              <td>
                                                <label for="net_hauler" class="fw-semibold mb-0">Net Hauler</label>
                                              </td>
                                              <td>
                                                <select name="status_net_hauler" id="status_net_hauler" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_net_hauler', $peralatan->status_net_hauler ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_net_hauler', $peralatan->status_net_hauler ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Power Block -->
                                            <tr>
                                              <td>
                                                <label for="power_block" class="fw-semibold mb-0">Power Block</label>
                                              </td>
                                              <td>
                                                <select name="status_power_block" id="status_power_block" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_power_block', $peralatan->status_power_block ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_power_block', $peralatan->status_power_block ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- Net Drum -->
                                            <tr>
                                              <td>
                                                <label for="net_drum" class="fw-semibold mb-0">Net Drum</label>
                                              </td>
                                              <td>
                                                <select name="status_net_drum" id="status_net_drum" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_net_drum', $peralatan->status_net_drum ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_net_drum', $peralatan->status_net_drum ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                            </tr>

                                            <!-- RSW -->
                                            <tr>
                                              <td>
                                                <label for="rsw" class="fw-semibold mb-0">RSW</label>
                                              </td>
                                              <td>
                                                <select name="status_rsw" id="status_rsw" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                  <option value="">Please Choose</option>
                                                  <option value="1" {{ old('status_rsw', $peralatan->status_rsw ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                  <option value="0" {{ old('status_rsw', $peralatan->status_rsw ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                                </select>
                                              </td>
                                            </tr>

                                          </tbody>
                                        </table>
                                    </div>
                                  </div>
                                </div>

                                <!-- Button -->
                                <div class="form-group text-right">
                                  <button type="button" class="btn btn-dark me-2" data-target-tab="#maklumat-enjin-tab">
                                      <i class="fa fa-arrow-left"></i> Kembali
                                  </button>
                                  @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                    @endif
                                    <button type="button" class="btn btn-secondary" data-target-tab="#butiran-pemeriksaan-tab">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                              </form>
                            </div>

                            <!-- Butiran Pemeriksaan -->
                            <div class="tab-pane fade" id="butiran-pemeriksaan" role="tabpanel" aria-labelledby="butiran-pemeriksaan-tab">
                              <form method="POST" enctype="multipart/form-data" action="{{ route('licenseReplacement.hantarButiranPemeriksaan', $replacement->id) }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="butiran-pemeriksaan">
                              <div>
                                <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered align-middle mb-0">
                                      <tbody>
                                        <!-- Keadaan Vesel -->
                                        <tr>
                                          <td class="w-70">
                                            <label for="keadaan_vesel" class="fw-semibold mb-0">Keadaan Vesel</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="keadaan_vesel" id="keadaan_vesel" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="1" {{ old('keadaan_vesel', $butiranPemeriksaan->keadaan_vesel ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                              <option value="0" {{ old('keadaan_vesel', $butiranPemeriksaan->keadaan_vesel ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                            </select>
                                          </td>
                                        </tr>
                                        <!-- Asal Vesel -->
                                        <tr>
                                          <td class="w-70">
                                            <label for="asal_vesel" class="fw-semibold mb-0">Asal Vesel</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="asal_vesel" id="asal_vesel" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value=" baru" {{ old('asal_vesel', $butiranPemeriksaan->asal_vesel ?? '') == 'baru' ? 'selected' : '' }}>Baru</option>
                                              <option value="terpakai" {{ old('asal_vesel', $butiranPemeriksaan->asal_vesel ?? '') == 'terpakai' ? 'selected' : '' }}>Terpakai</option>
                                            </select>
                                          </td>
                                        </tr>
                                        <!-- Jenis Kulit -->
                                        <tr>
                                          <td class="w-70">
                                            <label for="jenis_kulit" class="fw-semibold mb-0">Jenis Kulit</label>
                                          </td>
                                          <td class="w-30">
                                            <select name="jenis_kulit" id="jenis_kulit" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="kayu" {{ old('jenis_kulit', $butiranPemeriksaan->jenis_kulit ?? '') == 'kayu' ? 'selected' : '' }}>Kayu</option>
                                              <option value="keluli" {{ old('jenis_kulit', $butiranPemeriksaan->jenis_kulit ?? '') == 'keluli' ? 'selected' : '' }}>Keluli</option>
                                              <option value="hdpe" {{ old('jenis_kulit', $butiranPemeriksaan->jenis_kulit ?? '') == 'hdpe' ? 'selected' : '' }}>HDPE</option>
                                              <option value="fiber" {{ old('jenis_kulit', $butiranPemeriksaan->jenis_kulit ?? '') == 'fiber' ? 'selected' : '' }}>Fiber</option>
                                            </select>
                                          </td>
                                        </tr>
                                        <!-- Vesel (Jenis Vesel) -->
                                        <tr>
                                          <td class="w-70">
                                            <label for="jenis_vesel" class="fw-semibold mb-0">Vesel (Jenis Vesel)<label>
                                          </td>
                                          <td class="w-30">
                                            <select name="jenis_vesel" id="jenis_vesel" class="form-control" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="tidak_berjenera" {{ old('jenis_vesel', $butiranPemeriksaan->jenis_vesel ?? '') == 'tidak_berjenera' ? 'selected' : '' }}>Vesel Tidak Berjenera</option>
                                              <option value="bot_injin_sangkut" {{ old('jenis_vesel', $butiranPemeriksaan->jenis_vesel ?? '') == 'bot_injin_sangkut' ? 'selected' : '' }}>Bot Berjenera Sangkut</option>
                                              <option value="berjenera_dalam" {{ old('jenis_vesel', $butiranPemeriksaan->jenis_vesel ?? '') == 'berjenera_dalam' ? 'selected' : '' }}>Vesel Berjenera Dalam</option>
                                            </select>
                                          </td>
                                        </tr>
                                        <!-- Tarikh Pemeriksaan -->
                                        <tr>
                                          <td class="w-70">
                                            <label for="tarikh_periksa" class="fw-semibold mb-0">Tarikh Pemeriksaan<label>
                                          </td>
                                          <td class="w-30">
                                            <input type="date" class="form-control" name="tarikh_periksa" value="{{ old('tarikh_periksa', $butiranPemeriksaan->tarikh_periksa ?? '') }}" min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Lokasi -->
                                        <tr>
                                          <td class="w-70">
                                            <label for="lokasi" class="fw-semibold mb-0">Lokasi</label>
                                          </td>
                                          <td class="w-30">
                                            <input type="text" class="form-control" name="lokasi" placeholder="Lokasi" value="{{ old('lokasi', $butiranPemeriksaan->lokasi ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Borang Kehadiran -->
                                        <tr>
                                          <td class="w-70">
                                            <label for="borang_hadir" class="fw-semibold mb-0">Borang Kehadiran</label>
                                          </td>
                                          <td class="w-30">
                                            @if(!isset($butiranPemeriksaan->borang_hadir))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="borang_hadir" name="borang_hadir" required {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="borang_hadir">Pilih Fail</label>
                                            </div>
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="borang_hadir" name="borang_hadir" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="borang_hadir">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                            <div class="mt-2">
                                              @php
                                                  $fileExtension = strtolower(pathinfo($butiranPemeriksaan->borang_hadir, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $butiranPemeriksaan->borang_hadir) }}" alt="Borang Hadir" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                              <!-- Button -->
                              <div class="form-group text-right">
                                <button type="button" class="btn btn-dark me-2" data-target-tab="#peralatan-tab">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                    @endif
                                  <button type="button" class="btn btn-secondary" data-target-tab="#gambar-pemeriksaan-tab">
                                      Seterusnya <i class="fa fa-arrow-right"></i>
                                  </button>
                              </div>
                              </form>
                            </div>

                            <!-- Gambar Pemeriksaan -->
                            <div class="tab-pane fade" id="gambar-pemeriksaan" role="tabpanel" aria-labelledby="gambar-pemeriksaan-tab">
                              <form method="POST" enctype="multipart/form-data" action="{{ route('licenseReplacement.hantarGambarPemeriksaan', $replacement->id) }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="gambar-pemeriksaan">
                              <!-- Gambar Vesel -->
                              <div>
                                <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered table-striped align-middle mb-0">
                                      <thead class="bg-primary text-white">
                                        <tr>
                                          <th class="w-100" colspan="2">Gambar Vesel</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <!-- Gambar Sisi Kiri -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="sisi_kiri" class="fw-semibold mb-0">Gambar Sisi Kiri<span class="text-danger">*</span></label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->sisi_kiri))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="sisi_kiri" name="sisi_kiri" required {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="sisi_kiri">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="sisi_kiri" name="sisi_kiri" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="sisi_kiri">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->sisi_kiri) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->sisi_kiri) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->sisi_kiri, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->sisi_kiri) }}" alt="Sisi Kiri" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar Keseluruhan -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="keseluruhan" class="fw-semibold mb-0">Gambar Keseluruhan<span class="text-danger">*</span><label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->keseluruhan))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="keseluruhan"name="keseluruhan" required {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="keseluruhan">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="keseluruhan" name="keseluruhan" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="keseluruhan">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->keseluruhan) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->keseluruhan) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->keseluruhan, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->keseluruhan) }}" alt="Keseluruhan" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar Sisi Kanan -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="sisi_kanan" class="fw-semibold mb-0">Gambar Sisi Kanan</label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->keseluruhan))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="sisi_kanan" name="sisi_kanan" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="sisi_kanan">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="sisi_kanan" name="sisi_kanan" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="sisi_kanan">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->sisi_kanan) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->sisi_kanan) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->sisi_kanan, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->sisi_kanan) }}" alt="Sisi Kanan" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar Hadapan -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="hadapan" class="fw-semibold mb-0">Gambar Hadapan</label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->hadapan))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="hadapan" name="hadapan" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="hadapan">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="hadapan" name="hadapan" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="hadapan">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->hadapan) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->hadapan) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->hadapan, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->hadapan) }}" alt="Hadapan" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar Belakang -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="belakang" class="fw-semibold mb-0">Gambar Belakang</label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->belakang))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="belakang" name="belakang" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="belakang">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="belakang" name="belakang" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="belakang">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->belakang) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->belakang) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->belakang, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->belakang) }}" alt="Belakang" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                              <!-- Gambar Enjin -->
                              <div>
                                <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered align-middle mb-0">
                                      <thead class="bg-primary text-white">
                                        <tr>
                                          <th class="w-100" colspan="2">Gambar Enjin</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <!-- Gambar Enjin -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="enjin" class="fw-semibold mb-0">Gambar Enjin<span class="text-danger">*</span></label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->enjin))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="enjin" name="enjin" required {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="enjin">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="enjin" name="enjin" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="enjin">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->enjin) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->enjin) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->enjin, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->enjin) }}" alt="Enjin" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar No. Enjin -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="no_enjin" class="fw-semibold mb-0">Gambar No. Enjin<span class="text-danger">*</span></label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->no_enjin))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="no_enjin" name="no_enjin" required {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="no_enjin">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="no_enjin" name="no_enjin" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="no_enjin">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->no_enjin) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->no_enjin) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->no_enjin, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->no_enjin) }}" alt="No. Enjin" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar Penanda Enjin Vesel -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="pev" class="fw-semibold mb-0">Gambar Penanda Enjin Vesel (PEV)</label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->pev))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="pev" name="pev" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="pev">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="pev" name="pev" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="pev">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->pev) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->pev) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->pev, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->pev) }}" alt="PEV" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar Turbo -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="turbo" class="fw-semibold mb-0">Gambar Turbo</label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->turbo))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="turbo" name="turbo" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="turbo">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="turbo" name="turbo" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="turbo">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->turbo) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->turbo) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->turbo, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->turbo) }}" alt="Turbo" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar Generator -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="generator" class="fw-semibold mb-0">Gambar Generator</label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->generator))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="generator" name="generator" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="generator">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="generator" name="generator" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="generator">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->generator) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->generator) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->generator, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->generator) }}" alt="Generator" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                              <!-- Gambar Alat Keselamatan -->
                              <div>
                                <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered align-middle mb-0">
                                      <thead class="bg-primary text-white">
                                        <tr>
                                          <th class="w-100" colspan="2">Gambar Alat Keselamatan</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <!-- Gambar Alat Keselamatan -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="alat_keselamatan" class="fw-semibold mb-0">Gambar Alat Keselamatan<span class="text-danger">*</span><br><span class="text-danger">Kumpul alat setempat dan tangkap gambar</span></label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->alat_keselamatan))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="alat_keselamatan" name="alat_keselamatan" required {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="alat_keselamatan">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="alat_keselamatan" name="alat_keselamatan" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="alat_keselamatan">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->alat_keselamatan) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->alat_keselamatan) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->alat_keselamatan, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->alat_keselamatan) }}" alt="Alat Keselamatan" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar MTU -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="mtu" class="fw-semibold mb-0">Gambar MTU<span class="text-danger">*</span></label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->mtu))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="mtu" name="mtu" required {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="mtu">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="mtu" name="mtu" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="mtu">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->mtu) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->mtu) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->mtu, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->mtu) }}" alt="MTU" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar AIS -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="ais" class="fw-semibold mb-0">Gambar AIS<span class="text-danger">*</span></label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->ais))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="ais" name="ais" required {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="ais">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="ais" name="ais" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="ais">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->ais) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->ais) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->ais, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->ais) }}" alt="AIS" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                        <!-- Gambar QR Code -->
                                        <tr>
                                          <td class="w-40">
                                            <label for="qr_code" class="fw-semibold mb-0">Gambar QR Code<span class="text-danger">*</span></label>
                                          </td>
                                          <td class="w-60">
                                            @if(!isset($gambarPemeriksaan->qr_code))
                                            <div class="custom-file">
                                              <input type="file" class="custom-file-input" id="qr_code" name="qr_code" required {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <label class="custom-file-label" for="qr_code">Pilih Fail</label>
                                            </div>
                                            @else
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="qr_code" name="qr_code" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="qr_code">Pilih Fail (untuk gantian)</label>
                                            </div>
                                            <div class="mt-2">
                                              <a href="{{ asset('storage/' . $gambarPemeriksaan->qr_code) }}" target="_blank">
                                                  {{ basename($gambarPemeriksaan->qr_code) }}
                                              </a>
                                              @php
                                                  $fileExtension = strtolower(pathinfo($gambarPemeriksaan->qr_code, PATHINFO_EXTENSION));
                                                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                              @endphp
                                              @if(in_array($fileExtension, $imageExtensions))
                                                  <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $gambarPemeriksaan->qr_code) }}" alt="QR Code" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                                  </div>
                                              @endif
                                            </div>
                                            @endif
                                            <small class="form-text text-muted">
                                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                            </small>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                              <!-- Button -->
                              <div class="form-group text-right">
                                <button type="button" class="btn btn-dark me-2" data-target-tab="#butiran-pemeriksaan-tab">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                @if(!($disabled ?? false))
                                    <button type="submit" name="action" value="simpan" class="btn btn-primary me-2" onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())">
                                      <i class="fa fa-save"></i> Simpan
                                    </button>
                                    <button type="submit" name="action" value="hantar" class="btn btn-success" onclick="return confirm(('<span>Hantar Dokumen ?</span>').text())">
                                      <i class="fa fa-paper-plane"></i> Hantar
                                    </button>
                                @endif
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
<script type="text/javascript">

    $(document).on('input', "input[type=text]", function () {
      $(this).val(function (_, val) {
        return val.toUpperCase();
      });
    });

    $('[data-target-tab]').on('click', function () {
        const targetTab = $(this).data('target-tab');
        $(targetTab).tab('show');
    });

    $(document).ready(function () {
        $('.custom-file-input').on('change', function (e) {
            var fileName = e.target.files[0]?.name;
            $(this).next('.custom-file-label').text(fileName);
        });
    });

    // Tab state management
    $(document).ready(function() {
        // Check if there's an active tab from old input
        @if(old('tab'))
            var activeTab = '{{ old("tab") }}';
            if (activeTab) {
                // Remove active class from all tabs
                $('.nav-link').removeClass('active');
                $('.tab-pane').removeClass('show active');
                
                // Activate the target tab
                $('#' + activeTab + '-tab').addClass('active');
                $('#' + activeTab).addClass('show active');
            }
        @endif

        // Update hidden input when tab changes
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            var targetTab = $(e.target).attr('href').substring(1); // remove #
            $('input[name="active_tab"]').val(targetTab);
        });

        // Image preview functionality for all file inputs
        $('.custom-file-input').on('change', function(e) {
            var file = e.target.files[0];
            var $container = $(this).closest('td');

            // If not in a table cell, try to find the closest form group or div container
            if ($container.length === 0) {
                $container = $(this).closest('.form-group, .col, div');
            }

            // Remove existing preview if any
            $container.find('.image-preview').remove();

            if (file && file.type.startsWith('image/')) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var preview = $('<div class="image-preview mt-2"><img src="' + e.target.result + '" alt="Preview" class="img-thumbnail" style="max-width: 300px; max-height: 200px;"></div>');
                    $container.append(preview);
                };
                reader.readAsDataURL(file);
            }
        });
    });

</script>   

@if (session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
@if (session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif
@if (session('error_alert'))
<script>
    alert(@json(session('error_alert')));
</script>
@endif
@endpush
