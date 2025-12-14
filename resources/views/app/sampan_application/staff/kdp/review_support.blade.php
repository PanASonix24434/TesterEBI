@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .bg-primary {
            background-color: #3C2387 !important;
        }
        .nav-tabs .nav-link.active {
            background-color: #3C2387;
            color: white;
        }
    </style>
@endpush

@section('content')
<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

          <!-- Main Card -->
          <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0 text-white">Semakan dan Sokongan</h5>
            </div>
            
            @include('app.partial.basicInfo', ['application' => $application])

            <div class="card-body">
              <!--Tabs-->
              <div class="mb-3">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                      aria-controls="pemohon" aria-selected="true">Pemohon</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                      aria-controls="vesel" aria-selected="false">Vesel</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                      aria-controls="permohonan" aria-selected="false">Permohonan</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab"
                      aria-controls="dokumen" aria-selected="false">Dokumen</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab"
                      aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi"
                      aria-selected="false">Laporan LPI</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan"
                      role="tab" aria-controls="laporanKejuruteraan" aria-selected="false">Laporan Kejuruteraan</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab"
                      aria-controls="status" aria-selected="false">Status Permohonan</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                      aria-controls="tindakan" aria-selected="false">Tindakan</a>
                  </li>
                </ul>

                <div class="tab-content p-4 border border-top-0" id="myTabContent">
                  <div class="tab-pane fade show active" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                    @include('app.partial.tab.pemilik.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                    @include('app.partial.tab.vesel.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                    @include('app.partial.tab.permohonan.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                    @include('app.partial.tab.dokumen.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                    @include('app.partial.tab.rekodKesalahan.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                    @include('app.partial.tab.rekodLPI.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel"
                    aria-labelledby="laporanKejuruteraan-tab">
                    @include('app.partial.tab.rekodGA.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                    @include('app.partial.tab.statusPermohonan.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                    {{-- Tindakan Tab Content --}}
                    <div class="card">
                      <div class="card-header bg-light">
                        <h6 class="mb-0">Semakan dan Sokongan (KDP)</h6>
                      </div>
                      <div class="card-body">
                        <form method="POST" action="{{ route('sampan-application.kdp.review_support.store') }}">
                          @csrf
                          <input type="hidden" name="application_id" value="{{ $application->id }}">

                          <!-- Sokongan & Ulasan -->
                          <div class="mb-3 pl-0">
                            <h5 class="fw-bold mb-0">Tindakan: Sokongan &amp; Ulasan</h5>
                            <small class="text-muted">
                              Pilih keputusan semakan dan, jika lengkap, nyatakan sokongan beserta ulasan.
                            </small>
                          </div>
                          <hr>

                          <!-- Semakan -->
                          <div class="mb-3 pl-0">
                            <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                            <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                          </div>

                          <div class="d-flex mb-4 gap-4">
                            <div class="form-check">
                              <input class="form-check-input" type="radio" name="semakan" id="semakanLengkap_sokongan" value="1" required>
                              <label class="form-check-label" for="semakanLengkap_sokongan">Lengkap</label>
                            </div>
                            <div class="form-check">
                              <input class="form-check-input" type="radio" name="semakan" id="semakanTidakLengkap_sokongan" value="0">
                              <label class="form-check-label" for="semakanTidakLengkap_sokongan">Tidak Lengkap</label>
                            </div>
                          </div>

                          <!-- Sokongan (muncul hanya jika Semakan = Lengkap) -->
                          <div id="sokonganSection" style="display: none;">
                            <div class="mb-3 pl-0">
                              <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
                              <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
                            </div>

                            <div class="d-flex mb-4 gap-4">
                              <div class="form-check">
                                <input class="form-check-input" type="radio" name="sokongan" id="sokong_ya" value="1">
                                <label class="form-check-label" for="sokong_ya">Sokong</label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="radio" name="sokongan" id="sokong_tidak" value="0">
                                <label class="form-check-label" for="sokong_tidak">Tidak Sokong</label>
                              </div>
                            </div>
                          </div>

                          <!-- Ulasan -->
                          <div class="mb-3 pl-0">
                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
                          </div>
                          <textarea name="ulasan" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

                          <div class="text-center">
                            <button type="submit" class="btn btn-success" style="background-color: #198754; border-color: #198754;">
                              <i class="fas fa-paper-plane"></i> Hantar
                            </button>
                          </div>
                        </form>

                        <script>
                          (function () {
                            const semakanLengkap = document.getElementById('semakanLengkap_sokongan');
                            const semakanTidak   = document.getElementById('semakanTidakLengkap_sokongan');
                            const section        = document.getElementById('sokonganSection');
                            const sokongYa       = document.getElementById('sokong_ya');
                            const sokongTidak    = document.getElementById('sokong_tidak');
                            const sokonganRadios = [sokongYa, sokongTidak];

                            function syncSokonganVisibility() {
                              const lengkap = semakanLengkap.checked;
                              section.style.display = lengkap ? 'block' : 'none';

                              // Jadikan "Sokongan" wajib hanya bila Semakan = Lengkap
                              sokonganRadios.forEach(r => {
                                r.required = lengkap;
                                if (!lengkap) r.checked = false; // kosongkan pilihan bila tidak lengkap
                              });
                            }

                            semakanLengkap.addEventListener('change', syncSokonganVisibility);
                            semakanTidak.addEventListener('change', syncSokonganVisibility);

                            // Init on load (jika ada nilai sedia ada)
                            syncSokonganVisibility();
                          })();
                        </script>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  @include('inc.sweetalert')
@endpush
