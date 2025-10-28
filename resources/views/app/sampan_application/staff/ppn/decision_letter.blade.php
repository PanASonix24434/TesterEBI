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
              <h5 class="mb-0 text-white">Keputusan Permohonan</h5>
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
                        <h6 class="mb-0">Keputusan (PPN)</h6>
                      </div>
                      <div class="card-body">
                        <form method="POST" action="{{ route('sampan-application.ppn.generate_decision_letter.submit') }}">
                          @csrf
                          <input type="hidden" name="application_id" value="{{ $application->id }}">

                          <!-- Keputusan -->
                          <h5 class="fw-bold mb-0">Tindakan: Keputusan</h5>
                          <small class="text-muted">
                            Pilih hasil semakan dan nyatakan ulasan. Keputusan hanya diperlukan jika semakan adalah lengkap.
                          </small>
                          <hr class="mb-3">

                          <!-- Semakan -->
                          <div class="mb-3 pl-0">
                            <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                            <small class="text-muted">Sila pilih status semakan untuk permohonan ini</small>
                          </div>

                          <div class="d-flex mb-4 gap-4">
                            <div class="form-check">
                              <input class="form-check-input" type="radio" name="semakan" id="semakanLengkap_keputusan" value="1" required>
                              <label class="form-check-label" for="semakanLengkap_keputusan">Lengkap</label>
                            </div>
                            <div class="form-check">
                              <input class="form-check-input" type="radio" name="semakan" id="semakanTidakLengkap_keputusan" value="0">
                              <label class="form-check-label" for="semakanTidakLengkap_keputusan">Tidak Lengkap</label>
                            </div>
                          </div>

                          <!-- Keputusan (muncul hanya jika Semakan = Lengkap) -->
                          <div id="keputusanSection" style="display: none;">
                            <div class="mb-3 pl-0">
                              <label class="fw-bold mb-0">Keputusan <span class="text-danger">*</span></label><br>
                              <small class="text-muted">Sila pilih keputusan untuk permohonan ini</small>
                            </div>

                            <div class="d-flex mb-4 gap-4">
                              <div class="form-check">
                                <input class="form-check-input" type="radio" name="keputusan" id="keputusan_lulus" value="1">
                                <label class="form-check-label" for="keputusan_lulus">Lulus</label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="radio" name="keputusan" id="keputusan_tidak" value="0">
                                <label class="form-check-label" for="keputusan_tidak">Tidak Lulus</label>
                              </div>
                            </div>
                          </div>

                          <!-- Ulasan -->
                          <div class="mb-3 pl-0">
                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                            <small class="text-muted">Sila nyatakan ulasan berkaitan keputusan ini</small>
                          </div>
                          <textarea name="ulasan" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

                          <div class="text-center">
                            <button type="submit" class="btn btn-success" style="background-color: #198754; border-color: #198754;">
                              <i class="fas fa-save"></i> Simpan
                            </button>
                            <button type="button" 
                              id="hantarCetakBtn"
                              class="btn btn-primary {{ $application->ppn_decision === null ? 'disabled' : '' }}"
                              {{ $application->ppn_decision === null ? 'disabled' : '' }}
                              style="background-color: #3C2387; border-color: #3C2387;">
                              <i class="fas fa-paper-plane"></i> Hantar & Cetak Surat
                            </button>
                          </div>
                        </form>

                        <!-- Hidden form for sending email -->
                        <form id="sendEmailForm" method="POST" action="{{ route('sampan-application.ppn.decision_letter.send') }}" style="display: none;">
                          @csrf
                          <input type="hidden" name="application_id" value="{{ $application->id }}">
                        </form>

                        <script>
                          (function () {
                            const semakanLengkap = document.getElementById('semakanLengkap_keputusan');
                            const semakanTidak   = document.getElementById('semakanTidakLengkap_keputusan');
                            const section        = document.getElementById('keputusanSection');
                            const keputusanYa    = document.getElementById('keputusan_lulus');
                            const keputusanTidak = document.getElementById('keputusan_tidak');
                            const keputusanRadios = [keputusanYa, keputusanTidak];

                            function syncKeputusanVisibility() {
                              const lengkap = semakanLengkap.checked;
                              section.style.display = lengkap ? 'block' : 'none';

                              // Jadikan "Keputusan" wajib hanya bila Semakan = Lengkap
                              keputusanRadios.forEach(r => {
                                r.required = lengkap;
                                if (!lengkap) r.checked = false; // kosongkan pilihan bila tidak lengkap
                              });
                            }

                            semakanLengkap.addEventListener('change', syncKeputusanVisibility);
                            semakanTidak.addEventListener('change', syncKeputusanVisibility);

                            // Init on load (untuk kes edit / reload)
                            syncKeputusanVisibility();

                            // Handle "Hantar & Cetak Surat" button
                            const hantarCetakBtn = document.getElementById('hantarCetakBtn');
                            if (hantarCetakBtn) {
                              hantarCetakBtn.addEventListener('click', function() {
                                if (confirm('Adakah anda pasti untuk menghantar surat keputusan kepada pemohon?')) {
                                  // Submit the email form
                                  const sendForm = document.getElementById('sendEmailForm');
                                  
                                  // Open print window in new tab
                                  const printUrl = '{{ route("sampan-application.ppn.decision_letter.print", ["id" => $application->id]) }}';
                                  const printWindow = window.open(printUrl, '_blank');
                                  
                                  // Trigger print dialog when window loads
                                  if (printWindow) {
                                    printWindow.onload = function() {
                                      printWindow.print();
                                    };
                                  }
                                  
                                  // Submit form to send email
                                  sendForm.submit();
                                }
                              });
                            }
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
