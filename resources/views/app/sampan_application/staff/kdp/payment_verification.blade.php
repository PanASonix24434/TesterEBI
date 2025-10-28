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
              <h5 class="mb-0 text-white">Pengesahan Resit Bayaran</h5>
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
                        <h6 class="mb-0">Pengesahan Resit Bayaran (KDP)</h6>
                      </div>
                      <div class="card-body">
                        <form method="POST" action="{{ route('sampan-application.kdp.payment_verification.store') }}">
                          @csrf
                          <input type="hidden" name="application_id" value="{{ $application->id }}">

                          <!-- ========== TINDAKAN: REKOD RESIT (READONLY DISPLAY) ========== -->
                          <h5 class="fw-bold mb-0">Tindakan: Pengesahan Resit Pembayaran</h5>
                          <small class="text-muted">Semakan & Pengesahan Resit Pembayaran</small>
                          <hr>

                          <!-- BUTIRAN RESIT (READONLY) -->
                          <h5 class="fw-bold mb-1">Butiran Resit</h5>

                          <div class="mb-3 rounded border p-2">
                              <table class="table-borderless mb-0 table">
                                  <tbody>
                                      <tr>
                                          <td class="col-md-4 table-primary">No. Resit</td>
                                          <td>{{ $application->payment_receipt_no ?? '-' }}</td>
                                      </tr>
                                      <tr>
                                          <td class="table-primary">Tarikh Resit</td>
                                          <td>{{ $application->created_at ? $application->created_at->format('d/m/Y') : '-' }}</td>
                                      </tr>
                                      <tr>
                                          <td class="table-primary">Lampiran Resit</td>
                                          <td>
                                              @if($application->payment_receipt_path)
                                                  @php
                                                      $receiptPath = str_replace('public/', '', $application->payment_receipt_path);
                                                  @endphp
                                                  <a href="{{ asset('storage/' . $receiptPath) }}" class="btn btn-sm btn-primary" target="_blank">
                                                      <i class="fa fa-file"></i> Lihat
                                                  </a>
                                              @else
                                                  <span class="text-muted">-</span>
                                              @endif
                                          </td>
                                      </tr>
                                      <tr>
                                          <td class="table-primary">Jumlah (RM)</td>
                                          <td>
                                              @php
                                                  $total = $application->paymentReceiptItems->sum('item_cost');
                                              @endphp
                                              {{ number_format($total, 2) }}
                                          </td>
                                      </tr>
                                  </tbody>
                              </table>
                          </div>

                          <!-- SENARAI ITEM (READONLY) -->
                          <div class="d-flex align-items-center justify-content-between">
                              <h5 class="fw-bold mb-1">Senarai Item</h5>
                          </div>

                          <div class="mb-3 rounded border p-2">
                              <div class="table-responsive">
                                  <table class="table-borderless mb-0 table align-middle">
                                      <thead class="table-primary">
                                          <tr>
                                              <th style="width:60px;">Bil.</th>
                                              <th>Item / Perihal</th>
                                              <th style="width:200px;">Amaun (RM)</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                          @forelse($application->paymentReceiptItems as $index => $item)
                                          <tr>
                                              <td class="text-center">{{ $index + 1 }}</td>
                                              <td>{{ strtoupper($item->item_name) }}</td>
                                              <td>{{ number_format($item->item_cost, 2) }}</td>
                                          </tr>
                                          @empty
                                          <tr>
                                              <td colspan="3" class="text-center text-muted">Tiada item</td>
                                          </tr>
                                          @endforelse
                                      </tbody>
                                  </table>
                              </div>
                          </div>

                          <hr class="mb-3">

                          <!-- ========== SEMAKAN, PENGESAHAN BAYARAN & ULASAN ========== -->
                          <div class="mb-3 pl-0">
                              <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                              <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                          </div>
                          <div class="d-flex mb-4 gap-4">
                              <div class="form-check">
                                  <input class="form-check-input" type="radio" name="support_review_flag" id="semakanLengkap_sokongan" value="1" required>
                                  <label class="form-check-label" for="semakanLengkap_sokongan">Lengkap</label>
                              </div>
                              <div class="form-check">
                                  <input class="form-check-input" type="radio" name="support_review_flag" id="semakanTidakLengkap_sokongan" value="0">
                                  <label class="form-check-label" for="semakanTidakLengkap_sokongan">Tidak Lengkap</label>
                              </div>
                          </div>

                          <!-- Pengesahan Bayaran (muncul hanya jika Semakan = Lengkap) -->
                          <div id="pengesahanSection" style="display:none;">
                              <div class="mb-3 pl-0">
                                  <label class="fw-bold mb-0">Pengesahan Bayaran <span class="text-danger">*</span></label><br>
                                  <small class="text-muted">Sila pilih status pengesahan bayaran</small>
                              </div>

                              <div class="d-flex mb-4 gap-4">
                                  <div class="form-check">
                                      <input class="form-check-input" type="radio" name="payment_confirmation" id="sah" value="1">
                                      <label class="form-check-label" for="sah">Sah</label>
                                  </div>
                                  <div class="form-check">
                                      <input class="form-check-input" type="radio" name="payment_confirmation" id="tidak_sah" value="0">
                                      <label class="form-check-label" for="tidak_sah">Tidak Sah</label>
                                  </div>
                              </div>
                          </div>

                          <!-- Ulasan -->
                          <div class="mb-3 pl-0">
                              <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                              <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
                          </div>
                          <textarea name="support_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

                          <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success" style="background-color: #198754; border-color: #198754;">
                              <i class="fas fa-paper-plane"></i> Hantar
                            </button>
                          </div>
                        </form>

                        <script>
                            (function() {
                                const rLengkap = document.getElementById('semakanLengkap_sokongan');
                                const rTidak = document.getElementById('semakanTidakLengkap_sokongan');
                                const section = document.getElementById('pengesahanSection');
                                const pengesahanRadios = document.querySelectorAll('input[name="payment_confirmation"]');

                                function setPengesahanRequired(on) {
                                    pengesahanRadios.forEach(r => {
                                        if (on) {
                                            r.setAttribute('required', 'required');
                                        } else {
                                            r.removeAttribute('required');
                                            r.checked = false;
                                        }
                                    });
                                }

                                function sync() {
                                    const show = !!rLengkap && rLengkap.checked;
                                    if (section) {
                                        section.style.display = show ? '' : 'none';
                                        setPengesahanRequired(show);
                                    }
                                }

                                rLengkap?.addEventListener('change', sync);
                                rTidak?.addEventListener('change', sync);
                                sync(); // init on load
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
