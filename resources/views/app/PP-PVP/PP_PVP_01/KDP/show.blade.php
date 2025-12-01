@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            {{-- {{-- <small>{{ $moduleName->name }} - {{ $roleName }}</small> --}}
                            <small>{{ $moduleName->name }}</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Semakan Pegawai
                                </div>

                                <div class="card-body">

                                    @include('app.partial_faris.basicInfo', [])

                                    <!---->
                                    <div class="mb-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                                                    aria-controls="pemohon" aria-selected="true">Pemohon</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                                    aria-controls="vesel" aria-selected="true">Vesel</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                                                    aria-controls="permohonan" aria-selected="true">Permohonan</a>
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

                                        <div class="tab-content p-4" id="myTabContent">
                                                                                       <div class="tab-pane fade show active" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                                                @include('app.partial_faris.tab.pemilik.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                                @include('app.partial_faris.tab.vesel.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                                @include('app.partial_faris.tab.permohonan.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                                @include('app.partial_faris.tab.dokumen.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                                                @include('app.partial_faris.tab.rekodKesalahan.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                                                @include('app.partial_faris.tab.rekodLPI.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel"
                                                aria-labelledby="laporanKejuruteraan-tab">
                                                @include('app.partial_faris.tab.rekodGA.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                                @include('app.partial_faris.tab.statusPermohonan.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">

                                                <form method="POST" id="submitSemakan"
                                                    action="{{ route('PP-PVP-01.kdp.store', ['application_id' => $application->id]) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf

                                                    @includeWhen(
                                                        $screenKey === 'skrin_keputusan',
                                                        'app.partial_faris.tab.tindakan.skrin_keputusan')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_kesihatan',
                                                        'app.partial_faris.tab.tindakan.skrin_kesihatan')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_serah_lesen_kesihatan',
                                                        'app.partial_faris.tab.tindakan.skrin_serah_lesen_kesihatan')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_pengesahan_bayaran',
                                                        'app.partial_faris.tab.tindakan.skrin_pengesahan_bayaran')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_cetak_lesen_main',
                                                        'app.partial_faris.tab.tindakan.skrin_cetak_lesen_main')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_resit_bayaran',
                                                        'app.partial_faris.tab.tindakan.skrin_resit_bayaran')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_sokongan_ulasan',
                                                        'app.partial_faris.tab.tindakan.skrin_sokongan_ulasan')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_pinda_penetapan_pemeriksaan',
                                                        'app.partial_faris.tab.tindakan.skrin_pinda_penetapan_pemeriksaan')

                                                    {{-- Optional fallback (only useful if you ever set $screenKey = null) --}}
                                                    @if (blank($screenKey))
                                                        <div class="alert alert-light mt-2 border">
                                                            Tiada skrin yang sepadan (kod: {{ $statusCode ?? '-' }}).
                                                        </div>
                                                    @endif

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="card-footer bg-white">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </button>
                                            <button type="button" id="btnNextTab" class="btn btn-light">
                                                Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                            </button>
                                            <button type="submit" id="btnSubmit" form="submitSemakan" class="btn btn-success d-none">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endsection

           @push('scripts')
                <script src="{{ asset('js/tab-wizard.js') }}"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        window.initTabWizard({
                            tabId: 'myTab',
                            defaultTabSelector: '#pemohon-tab'
                        });
                    });
                </script>
            @endpush
