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
                        <h3 class="mb-2">Permohonan Penggantian Lesen/Geran</h3>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary">
                        <h5 class="card-title mb-0">Laporan Pemeriksaan Vesel</h5>
                    </div>
                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs" id="custom-content-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="butiran-enjin-tab" data-toggle="tab" href="#butiran-enjin" role="tab" aria-controls="butiran-enjin" aria-selected="true">Butiran Enjin</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="udv-tab" data-toggle="tab" href="#udv" role="tab" aria-controls="udv" aria-selected="false">Ukuran Dimensi Vesel (UDV)</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="ugv-tab" data-toggle="tab" href="#ugv" role="tab" aria-controls="ugv" aria-selected="false">Ukuran Geometri Vesel (UGV)</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tangki-minyak-tab" data-toggle="tab" href="#tangki-minyak" role="tab" aria-controls="tangki-minyak" aria-selected="false">Tangki Minyak</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="janakuasa-tab" data-toggle="tab" href="#janakuasa" role="tab" aria-controls="janakuasa" aria-selected="false">Janakuasa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="ga-tab" data-toggle="tab" href="#ga" role="tab" aria-controls="ga" aria-selected="false">General Arrangement (GA)</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="butiran-pemeriksaan-tab" data-toggle="tab" href="#butiran-pemeriksaan" role="tab" aria-controls="butiran-pemeriksaan" aria-selected="false">Butiran Pemeriksaan</a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body pb-0">
                        <div class="tab-content" id="custom-content-tabContent">
                            
                            <!-- Butiran Enjin -->
                            <div class="tab-pane fade show active" id="butiran-enjin" role="tabpanel" aria-labelledby="butiran-enjin-tab">
                              <form method="POST" action="{{ route('licenseReplacement.hantarKejuruteraan', $replacement->id) }}">@csrf
                                <input type="hidden" name="active_tab" value="butiran-enjin">
                                <div>
                                  <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered align-middle mb-0">
                                      <thead class="bg-white">
                                        <tr>
                                          <th class="w-5">BIL.</th>
                                          <th class="w-75">PERKARA</th>
                                          <th class="w-20">NILAI</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <!-- Jenama -->
                                        <tr>
                                          <td>
                                            1.
                                          </td>
                                          <td>
                                            <label for="jenama" class="fw-semibold mb-0">Jenama</label>
                                          </td>
                                          <td>
                                            <input type="text" name="jenama" id="jenama" class="form-control" placeholder="Enter..." value="{{ old('jenama', $engineeringExams->jenama ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Model -->
                                        <tr>
                                          <td>
                                            2.
                                          </td>
                                          <td>
                                            <label for="model" class="fw-semibold mb-0">Model</label>
                                          </td>
                                          <td>
                                            <input type="text" name="model" id="model" class="form-control" placeholder="Enter..." value="{{ old('model', $engineeringExams->model ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- No. Enjin -->
                                        <tr>
                                          <td>
                                            3.
                                          </td>
                                          <td>
                                            <label for="no_enjin" class="fw-semibold mb-0">No. Enjin</label>
                                          </td>
                                          <td>
                                            <input type="text" name="no_enjin" id="no_enjin" class="form-control" placeholder="Enter..." value="{{ old('no_enjin', $engineeringExams->no_enjin ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Turbo -->
                                        <tr>
                                          <td>
                                            4.
                                          </td>
                                          <td>
                                            <label for="turbo" class="fw-semibold mb-0">Turbo</label>
                                          </td>
                                          <td>
                                            <select class="form-control" name="turbo" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <option>Please Choose</option>
                                                <option value="1" {{ old('turbo', $engineeringExams->turbo ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                <option value="0" {{ old('turbo', $engineeringExams->turbo ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                            </select>
                                          </td>
                                        </tr>
                                        <!-- Keadaan Enjin -->
                                        <tr>
                                          <td>
                                            5.
                                          </td>
                                          <td>
                                            <label for="keadaan_enjin" class="fw-semibold mb-0">Keadaan Enjin</label>
                                          </td>
                                          <td>
                                            <select class="form-control" name="keadaan_enjin" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <option>Please Choose</option>
                                                <option value="1" {{ old('keadaan_enjin', $engineeringExams->keadaan_enjin ?? '') == '1' ? 'selected' : '' }}>Baik</option>
                                                <option value="0" {{ old('keadaan_enjin', $engineeringExams->keadaan_enjin ?? '') == '0' ? 'selected' : '' }}>Rosak</option>
                                            </select>
                                          </td>
                                        </tr>
                                        <!-- PEV -->
                                        <tr>
                                          <td>
                                            6.
                                          </td>
                                          <td>
                                            <label for="pev" class="fw-semibold mb-0">PEV</label>
                                          </td>
                                          <td>
                                            <select class="form-control" name="pev" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                                <option>Please Choose</option>
                                                <option value="1" {{ old('pev', $engineeringExams->pev ?? '') == '1' ? 'selected' : '' }}>Ada</option>
                                                <option value="0" {{ old('pev', $engineeringExams->pev ?? '') == '0' ? 'selected' : '' }}>Tiada</option>
                                            </select>
                                          </td>
                                        </tr>
                                        <!-- Kuasa Kuda (hp) -->
                                        <tr>
                                          <td>
                                            7.
                                          </td>
                                          <td>
                                            <label for="hp_enjin" class="fw-semibold mb-0">Kuasa Kuda (hp)</label>
                                          </td>
                                          <td>
                                            <input type="number" name="hp_enjin" id="hp_enjin" class="form-control" placeholder="Enter..." step="0.01" min="0" value="{{ old('hp_enjin', $engineeringExams->hp_enjin ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Isipadu Tangki -->
                                        <tr>
                                          <td>
                                            8.
                                          </td>
                                          <td>
                                            <label for="isipadu_enjin" class="fw-semibold mb-0">Isipadu Tangki (l)</label>
                                          </td>
                                          <td>
                                            <input type="number" name="isipadu_enjin" id="isipadu_enjin" class="form-control" placeholder="Enter..." step="0.01" min="0" value="{{ old('isipadu_tangki_enjin', $engineeringExams->isipadu_tangki_enjin ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                                <div class="form-group text-right">
                                  @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())" name="action" value="simpan">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                  @endif
                                    <button type="button" class="btn btn-secondary" data-target-tab="#udv-tab">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                              </form>
                            </div>

                            <!-- UDV -->
                            <div class="tab-pane fade" id="udv" role="tabpanel" aria-labelledby="udv-tab">
                              <form method="POST" action="{{ route('licenseReplacement.hantarKejuruteraan', $replacement->id) }}">@csrf
                                <input type="hidden" name="active_tab" value="udv">
                                <div>
                                  <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered align-middle mb-0">
                                      <thead class="bg-white">
                                        <tr>
                                          <th class="w-5">BIL.</th>
                                          <th class="w-75">PERKARA</th>
                                          <th class="w-20">NILAI</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <!-- Panjang -->
                                        <tr>
                                          <td>
                                            1.
                                          </td>
                                          <td>
                                            <label for="panjang" class="fw-semibold mb-0">Panjang (m)</label>
                                          </td>
                                          <td>
                                            <input type="number" name="panjang" id="panjang" class="form-control" placeholder="Enter..." step="0.01" min="0" value="{{ old('panjang', $engineeringExams->panjang ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Lebar -->
                                        <tr>
                                          <td>
                                            2.
                                          </td>
                                          <td>
                                            <label for="lebar" class="fw-semibold mb-0">Lebar (m)</label>
                                          </td>
                                          <td>
                                            <input type="number" name="lebar" id="lebar" class="form-control" placeholder="Enter..." step="0.01" min="0" value="{{ old('lebar', $engineeringExams->lebar ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Dalam -->
                                        <tr>
                                          <td>
                                            3.
                                          </td>
                                          <td>
                                            <label for="dalam" class="fw-semibold mb-0">Dalam (m)</label>
                                          </td>
                                          <td>
                                            <input type="number" name="dalam" id="dalam" class="form-control" placeholder="Enter..." step="0.01" min="0" value="{{ old('dalam', $engineeringExams->dalam ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Tanan -->
                                        <tr>
                                          <td>
                                            4.
                                          </td>
                                          <td>
                                            <label for="tanan" class="fw-semibold mb-0">Tanan (GRT)</label>
                                          </td>
                                          <td>
                                            <select class="form-control" name="tanan" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                              <option value="">Please Choose</option>
                                              <option value="<15" {{ old('tanan', $engineeringExams->tanan ?? '') == '<15' ? 'selected' : '' }}>&lt; 15 GRT</option>
                                              <option value="15-50" {{ old('tanan', $engineeringExams->tanan ?? '') == '15-50' ? 'selected' : '' }}>15 – 50 GRT</option>
                                              <option value="50-100" {{ old('tanan', $engineeringExams->tanan ?? '') == '50-100' ? 'selected' : '' }}>50 – 100 GRT</option>
                                              <option value="100-200" {{ old('tanan', $engineeringExams->tanan ?? '') == '100-200' ? 'selected' : '' }}>100 – 200 GRT</option>
                                              <option value="200-500" {{ old('tanan', $engineeringExams->tanan ?? '') == '200-500' ? 'selected' : '' }}>200 – 500 GRT</option>
                                              <option value=">500" {{ old('tanan', $engineeringExams->tanan ?? '') == '>500' ? 'selected' : '' }}>&gt; 500 GRT</option>
                                            </select>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                                <div class="form-group text-right">
                                  @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())" name="action" value="simpan">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                  @endif
                                    <button type="button" class="btn btn-secondary" data-target-tab="#ugv-tab">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                              </form>
                            </div>

                            <!-- UGV -->
                            <div class="tab-pane fade" id="ugv" role="tabpanel" aria-labelledby="ugv-tab">
                              <form method="POST" action="{{ route('licenseReplacement.hantarKejuruteraan', $replacement->id) }}">@csrf
                                <input type="hidden" name="active_tab" value="ugv">
                                <div>
                                  <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered align-middle mb-0">
                                      <thead class="bg-white">
                                        <tr>
                                          <th class="w-5">BIL.</th>
                                          <th class="w-75">PERKARA</th>
                                          <th class="w-20">NILAI</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <!-- A -->
                                        <tr>
                                          <td>
                                            1.
                                          </td>
                                          <td>
                                            <label for="ugv_a" class="fw-semibold mb-0">A</label>
                                          </td>
                                          <td>
                                            <input type="text" name="ugv_a" id="ugv_a" class="form-control" placeholder="Enter..." value="{{ old('ugv_a', $engineeringExams->ugv_a ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- B -->
                                        <tr>
                                          <td>
                                            2.
                                          </td>
                                          <td>
                                            <label for="ugv_b" class="fw-semibold mb-0">B</label>
                                          </td>
                                          <td>
                                            <input type="text" name="ugv_b" id="ugv_b" class="form-control" placeholder="Enter..." value="{{ old('ugv_b', $engineeringExams->ugv_b ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- C -->
                                        <tr>
                                          <td>
                                            3.
                                          </td>
                                          <td>
                                            <label for="ugv_c" class="fw-semibold mb-0">C</label>
                                          </td>
                                          <td>
                                            <input type="text" name="ugv_c" id="ugv_c" class="form-control" placeholder="Enter..." value="{{ old('ugv_c', $engineeringExams->ugv_c ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- D -->
                                        <tr>
                                          <td>
                                            4.
                                          </td>
                                          <td>
                                            <label for="ugv_d" class="fw-semibold mb-0">D</label>
                                          </td>
                                          <td>
                                            <input type="text" name="ugv_d" id="ugv_d" class="form-control" placeholder="Enter..." value="{{ old('ugv_d', $engineeringExams->ugv_d ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- E -->
                                        <tr>
                                          <td>
                                            5.
                                          </td>
                                          <td>
                                            <label for="ugv_e" class="fw-semibold mb-0">E</label>
                                          </td>
                                          <td>
                                            <input type="text" name="ugv_e" id="ugv_e" class="form-control" placeholder="Enter..." value="{{ old('ugv_e', $engineeringExams->ugv_e ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- F -->
                                        <tr>
                                          <td>
                                            6.
                                          </td>
                                          <td>
                                            <label for="ugv_f" class="fw-semibold mb-0">F</label>
                                          </td>
                                          <td>
                                            <input type="text" name="ugv_f" id="ugv_f" class="form-control" placeholder="Enter..." value="{{ old('ugv_f', $engineeringExams->ugv_f ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                                <div class="form-group text-right">
                                  @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())" name="action" value="simpan">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                  @endif
                                    <button type="button" class="btn btn-secondary" data-target-tab="#tangki-minyak-tab">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                              </form>
                            </div>

                            <!-- Tangki Minyak -->
                            <div class="tab-pane fade" id="tangki-minyak" role="tabpanel" aria-labelledby="tangki-minyak-tab">
                              <form method="POST" action="{{ route('licenseReplacement.hantarKejuruteraan', $replacement->id) }}">@csrf
                                <input type="hidden" name="active_tab" value="tangki-minyak">
                                <div>
                                  <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered align-middle mb-0">
                                      <thead class="bg-white">
                                        <tr>
                                          <th class="w-5">BIL.</th>
                                          <th class="w-75">PERKARA</th>
                                          <th class="w-20">NILAI</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <!-- Bilangan Unit -->
                                        <tr>
                                          <td>
                                            1.
                                          </td>
                                          <td>
                                            <label for="bilangan_unit" class="fw-semibold mb-0">Bilangan (unit)</label>
                                          </td>
                                          <td>
                                            <input type="number" name="bilangan_unit" id="bilangan_unit" class="form-control" placeholder="Enter..." step="1" min="0" value="{{ old('bilangan_unit', $engineeringExams->bilangan_unit ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Isipadu -->
                                        <tr>
                                          <td>
                                            2.
                                          </td>
                                          <td>
                                            <label for="isipadu_tangki" class="fw-semibold mb-0">Isipadu (l)</label>
                                          </td>
                                          <td>
                                            <input type="number" name="isipadu_tangki" id="isipadu_tangki" class="form-control" placeholder="Enter..." step="0.01" min="0" value="{{ old('isipadu_tangki_minyak', $engineeringExams->isipadu_tangki_minyak ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                                <div class="form-group text-right">
                                  @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())" name="action" value="simpan">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                    @endif
                                    <button type="button" class="btn btn-secondary" data-target-tab="#janakuasa-tab">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                              </form>
                            </div>

                            <!-- Janakuasa -->
                            <div class="tab-pane fade" id="janakuasa" role="tabpanel" aria-labelledby="janakuasa-tab">
                              <form method="POST" action="{{ route('licenseReplacement.hantarKejuruteraan', $replacement->id) }}">@csrf
                                <input type="hidden" name="active_tab" value="janakuasa">
                                <div>
                                  <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered align-middle mb-0">
                                      <thead class="bg-white">
                                        <tr>
                                          <th class="w-5">BIL.</th>
                                          <th class="w-75">PERKARA</th>
                                          <th class="w-20">NILAI</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <!-- Kuasa Kuda -->
                                        <tr>
                                          <td>
                                            1.
                                          </td>
                                          <td>
                                            <label for="hp_janakuasa" class="fw-semibold mb-0">Kuasa Kuda (hp)</label>
                                          </td>
                                          <td>
                                            <input type="number" name="hp_janakuasa" id="hp_janakuasa" class="form-control" placeholder="Enter..." step="0.01" min="0" value="{{ old('hp_janakuasa', $engineeringExams->hp_janakuasa ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- kW -->
                                        <tr>
                                          <td>
                                            2.
                                          </td>
                                          <td>
                                            <label for="kw" class="fw-semibold mb-0">kW</label>
                                          </td>
                                          <td>
                                            <input type="number" name="kw" id="kw" class="form-control" placeholder="Enter..." step="0.01" min="0" value="{{ old('kw', $engineeringExams->kw ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                                <div class="form-group text-right">
                                  @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())" name="action" value="simpan">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                    @endif
                                    <button type="button" class="btn btn-secondary" data-target-tab="#ga-tab">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                              </form>
                            </div>

                            <!-- General Arrangement -->
                            <div class="tab-pane fade" id="ga" role="tabpanel" aria-labelledby="ga-tab">
                              <form method="POST" action="{{ route('licenseReplacement.hantarKejuruteraan', $replacement->id) }}">@csrf
                                <input type="hidden" name="active_tab" value="ga">
                                <div>
                                  <div class="table-responsive">
                                  <div class="card-body p-4">
                                    <table class="table table-bordered align-middle mb-0">
                                      <thead class="bg-white">
                                        <tr>
                                          <th class="w-5">BIL.</th>
                                          <th class="w-75">PERKARA</th>
                                          <th class="w-20">NILAI</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <!-- No. GA -->
                                        <tr>
                                          <td>
                                            1.
                                          </td>
                                          <td>
                                            <label for="ga_no" class="fw-semibold mb-0">No. GA</label>
                                          </td>
                                          <td>
                                            <input type="text" name="ga_no" id="ga_no" class="form-control" placeholder="Enter..." value="{{ old('ga_no', $engineeringExams->ga_no ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                        <!-- Tarikh GA -->
                                        <tr>
                                          <td>
                                            2.
                                          </td>
                                          <td>
                                            <label for="tarikh_ga" class="fw-semibold mb-0">Tarikh GA</label>
                                          </td>
                                          <td>
                                            <input type="date" name="tarikh_ga" id="tarikh_ga" class="form-control" value="{{ old('tarikh_ga', $engineeringExams->tarikh_ga ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>

                                <div class="form-group text-right">
                                  @if(!($disabled ?? false))
                                    <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())" name="action" value="simpan">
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
                              <form method="POST" action="{{ route('licenseReplacement.hantarKejuruteraan', $replacement->id) }}">@csrf
                                <input type="hidden" name="active_tab" value="butiran-pemeriksaan">
                                <div>
                                    <div class="table-responsive">
                                    <div class="card-body p-4">
                                      <table class="table table-bordered align-middle mb-0">
                                        <thead class="bg-white">
                                          <tr>
                                            <th class="w-5">BIL.</th>
                                            <th class="w-75">PERKARA</th>
                                            <th class="w-20">NILAI</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                          <!-- Tarikh -->
                                          <tr>
                                            <td>
                                              1.
                                            </td>
                                            <td>
                                              <label for="tarikh_periksa" class="fw-semibold mb-0">Tarikh</label>
                                            </td>
                                            <td>
                                              <input type="date" name="tarikh_periksa" id="tarikh_periksa" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('tarikh_periksa', $engineeringExams->tarikh_periksa ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                            </td>
                                          </tr>
                                          <!-- Masa -->
                                          <tr>
                                            <td>
                                              2.
                                            </td>
                                            <td>
                                              <label for="masa_periksa" class="fw-semibold mb-0">Masa</label>
                                            </td>
                                            <td>
                                              <input type="time" name="masa_periksa" id="masa_periksa" class="form-control" value="{{ old('masa_periksa', $engineeringExams->masa_periksa ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                            </td>
                                          </tr>
                                          <!-- Lokasi -->
                                          <tr>
                                            <td>
                                              3.
                                            </td>
                                            <td>
                                              <label for="lokasi" class="fw-semibold mb-0">Lokasi</label>
                                            </td>
                                            <td>
                                              <input type="text" name="lokasi" id="lokasi" class="form-control" placeholder="Enter..." value="{{ old('lokasi', $engineeringExams->lokasi ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                            </td>
                                          </tr>
                                          <!-- Pangkalan -->
                                          <tr>
                                            <td>
                                              4.
                                            </td>
                                            <td>
                                              <label for="pangkalan" class="fw-semibold mb-0">Pangkalan</label>
                                            </td>
                                            <td>
                                              <input type="text" name="pangkalan" id="pangkalan" class="form-control" placeholder="Enter..." value="{{ old('pangkalan', $engineeringExams->pangkalan ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                            </td>
                                          </tr>
                                          <!-- Pegawai -->
                                          <tr>
                                            <td>
                                              5.
                                            </td>
                                            <td>
                                              <label for="pegawai" class="fw-semibold mb-0">Pegawai</label>
                                            </td>
                                            <td>
                                              <input type="text" name="pegawai" id="pegawai" class="form-control" placeholder="Enter..." value="{{ old('pegawai', $engineeringExams->pegawai ?? '') }}" {{ ($disabled ?? false) ? 'disabled' : '' }}>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </div>
                                  </div>
                                </div>

                                <!-- Button -->
                                <div class="form-group text-right">
                                  @if(!($disabled ?? false))
                                  <button type="submit" class="btn btn-primary me-2"
                                            onclick="return confirm($('<span>Simpan Dokumen ?</span>').text())" name="action" value="simpan">
                                            <i class="fa fa-save"></i> Simpan
                                    </button>
                                  <button type="submit" class="btn btn-success"
                                      onclick="return confirm($('<span>Hantar Dokumen ?</span>').text())" name="action" value="hantar">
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

            // Format number inputs to 2 decimal places
            function formatToTwoDecimals(input) {
                let value = parseFloat(input.value);
                if (!isNaN(value)) {
                    input.value = value.toFixed(2);
                }
            }

            // Apply formatting to specific decimal number fields
            const decimalFields = [
                '#hp_enjin', '#hp_janakuasa', '#isipadu_enjin', '#isipadu_tangki',
                '#panjang', '#lebar', '#dalam', '#kw'
            ];

            decimalFields.forEach(function(selector) {
                $(document).on('blur', selector, function() {
                    formatToTwoDecimals(this);
                });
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
