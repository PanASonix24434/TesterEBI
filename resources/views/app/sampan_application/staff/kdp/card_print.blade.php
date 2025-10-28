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
              <h5 class="mb-0 text-white">Cetak Lesen & Geran</h5>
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
                        <h6 class="mb-0">Cetak Lesen & Geran (KDP)</h6>
                      </div>
                      <div class="card-body">
                        
                        {{-- License Printing with PIN and History --}}
                        @include('app.partial.tab.tindakan.skrin_cetak_lesen_main', ['application' => $application])

                        <hr class="my-5">

                        {{-- Grant Printing (future implementation) --}}
                        @if(View::exists('app.partial.tab.tindakan.skrin_cetak_geran_main'))
                            @include('app.partial.tab.tindakan.skrin_cetak_geran_main', ['application' => $application])
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Cetak Geran akan dilaksanakan tidak lama lagi.
                            </div>
                        @endif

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
