@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color: #0d6efd !important;
  }
  .btn-secondary {
    background-color: #6c757d !important;
    color: white;
    border: 0;
  }
  .nav-tabs {
    border-bottom: 2px solid #dee2e6; /* Add bottom border to tab header */
  }
  .nav-tabs .nav-link {
    color: #0d6efd !important; /* Blue text by default */
    border: 1px solid transparent;
    border-top-left-radius: 0.25rem;
    border-top-right-radius: 0.25rem;
  }
  .nav-tabs .nav-link.active {
    background-color: white;
    color: #000 !important; /* Black when active */
    border-color: #dee2e6 #dee2e6 white; /* Top, left, right border only */
  }
  .tab-header {
    padding: 10px 0;
  }
  .full-width-input {
    width: 100%;
  }
  .card-header h5 {
    padding-left: 15px;
  }

  .timeline-ul {
  list-style-type: disc;
  padding-left: 1.5rem;
}

.timeline-ul li {
  margin-bottom: 0.5rem;
}

</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card shadow mb-4">
            <div class="card-header tab-header bg-primary text-start">
              <h5 class="mb-0 text-white">Keputusan Permohonan</h5>
            </div>
            <div class="card-body text-start">

              <!-- Two Column Form -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">Nama Pemilik Vesel</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $application->applicant->name }}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">No. Kad Pengenalan</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $noKp }}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">Nama Permohonan</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $namaPermohonan }}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">No. Rujukan Permohonan</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $noRujukan }}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">Tarikh Permohonan</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $tarikhPermohonan->format('Y-m-d H:i:s') }}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">No. Pendaftaran Vesel</label>
                  <input type="text" class="form-control" readonly placeholder="{{ $application->generated_vessel_no ?? '-' }}">
                </div>
              </div>

              <!-- Tabs -->
              <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen" type="button" role="tab">Dokumen Permohonan</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab">Status Permohonan</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab">Tindakan</button>
                </li>
              </ul>

              <div class="tab-content">
                <!-- Tab 1 -->
                <div class="tab-pane fade show active" id="dokumen" role="tabpanel">
                  <div class="mt-3">
                    <h5 class="fw-bold">Dokumen Dimuat Naik</h5>
                    <ul>
                      {{-- Static application file fields --}}
                      @if ($application->resit_pembelian_enjin)
                        <li>
                          <a href="{{ Storage::url($application->resit_pembelian_enjin) }}" target="_blank">
                            Resit Pembelian Enjin
                          </a>
                        </li>
                      @endif

                      @if ($application->resit_pembelian_bot)
                        <li>
                          <a href="{{ Storage::url($application->resit_pembelian_bot) }}" target="_blank">
                            Resit Pembelian Bot
                          </a>
                        </li>
                      @endif

                      @if ($application->dokumen_jual_beli)
                        <li>
                          <a href="{{ Storage::url($application->dokumen_jual_beli) }}" target="_blank">
                            Dokumen Jual Beli
                          </a>
                        </li>
                      @endif

                      {{-- Dynamic LPI file fields --}}
                      @php
                        $lpi = $application->lpiReport;
                        $lpiPaths = [
                          'qr_picture_path' => 'QR Picture',
                          'vessel_picture_left_path' => 'Vessel Picture (Left)',
                          'vessel_picture_right_path' => 'Vessel Picture (Right)',
                          'vessel_picture_front_path' => 'Vessel Picture (Front)',
                          'vessel_picture_back_path' => 'Vessel Picture (Back)',
                          'vessel_picture_overall_path' => 'Vessel Picture (Overall)',
                          'engine_picture_path' => 'Engine Picture',
                          'engine_no_picture_path' => 'Engine No Picture',
                          'turbo_picture_path' => 'Turbo Picture',
                          'generator_picture_path' => 'Generator Picture',
                          'mtu_ais_picture_path' => 'MTU/AIS Picture',
                          'shipping_lights_picture_path' => 'Shipping Lights Picture',
                          'jacket_picture_path' => 'Jacket Picture',
                          'fire_extinguisher_picture_path' => 'Fire Extinguisher Picture',
                          'inspection_form_path' => 'Inspection Form',
                          'vessel_picture_during_path' => 'Vessel Picture (During)',
                          'inspector_owner_picture_path' => 'Inspector/Owner Picture',
                        ];
                      @endphp
                      @foreach ($lpiPaths as $field => $label)
                        @if (!empty($lpi?->$field))
                          <li>
                            <a href="{{ Storage::url($lpi->$field) }}" target="_blank">
                              {{ $label }}
                            </a>
                          </li>
                        @endif
                      @endforeach
                    </ul>

                    <div class="d-flex justify-content-center gap-2 mt-4">
                      <button type="button" class="btn btn-primary" onclick="nextTab('status-tab')">Seterusnya</button>
                    </div>
                  </div>
                </div>


                  <!-- Tab 2 -->
                   @php
                    use App\Enums\SampanApplication\ApplicationStatus;

                    // Eager load logs in controller to avoid N+1 queries
                    $logs = $application->logs->sortByDesc('created_at');

                @endphp

                <div class="tab-pane fade" id="status" role="tabpanel">
                  <div class="mt-3">
                    <h5 class="fw-bold mb-3">Status Permohonan</h5>

                  <ul class="timeline-ul">
                    @foreach ($logs as $index => $log)
                      <li class="{{ $loop->first ? 'fw-bold text-primary' : '' }}">
                        {{ ApplicationStatus::toString($log->status) }} <b>({{ $log->created_at->format('d/m/Y h:i A') }})</b>
                      </li>
                    @endforeach
                  </ul>


                    <div class="d-flex justify-content-center gap-2 mt-4">
                      <button type="button" class="btn btn-secondary" onclick="prevTab('dokumen-tab')">
                        <i class="fas fa-arrow-left"></i> Kembali
                      </button>
                      <button type="button" class="btn btn-primary" onclick="nextTab('tindakan-tab')">Seterusnya</button>
                    </div>
                  </div>
                </div>



               <!-- Tab 3 -->
              <div class="tab-pane fade" id="tindakan" role="tabpanel">
                <form method="POST" action="{{ route('sampan-application.ppn.generate_decision_letter.submit') }}">
                  @csrf
                  <input type="hidden" name="application_id" value="{{ $application->id }}">
                  <h5 class="fw-bold mt-3" style="color:#0d6efd;">Keputusan Permohonan</h5>
                  <hr style="border: 2px solid #0d6efd;">

                  <label class="form-label fw-bold">Keputusan bagi permohonan ini adalah:</label>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="keputusan" id="approved" value="1" required>
                    <label class="form-check-label" for="approved">Diluluskan</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="keputusan" id="rejected" value="0" required>
                    <label class="form-check-label" for="rejected">Tidak Diluluskan</label>
                  </div>
                  <div class="form-check mb-4">
                    <input class="form-check-input" type="radio" name="keputusan" id="incomplete" value="-1" required>
                    <label class="form-check-label" for="incomplete">Tidak Lengkap</label>
                  </div>

                  <div class="d-flex justify-content-center gap-2 mt-5">
                    <button type="button" class="btn btn-light" onclick="prevTab('status-tab')">Kembali</button>
                    <button type="submit" class="btn btn-primary">Simpan</button><!-- Cetak & Hantar Surat Button -->
                    <a href="{{ route('sampan-application.ppn.decision_letter.print', ['id' => $application->id]) }}"
                      target="_blank"
                      class="btn btn-secondary {{ $application->ppn_decision === null ? 'disabled' : '' }}">
                      Cetak Surat
                    </a>

                  </div>
                </form>
              </div>


            </div> <!-- card-body -->
          </div> <!-- card -->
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


@push('scripts')
    @include('inc.sweetalert')
@endpush
