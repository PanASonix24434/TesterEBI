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
                        <h3 class="mb-0">Surat Keputusan Pembinaan Vesel</h3>
                        <small>Permohonan Pendaftaran Vesel MPPI (Bina Baru Dalam Negara) - PK(SPT)</small>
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

                                @include('app.VeselMppi.BDN.pegawai.basicInfo', [])

                            </div>

                            <!-- Main Review Card -->

                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Keputusan</h4>
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-tabs unclickable-tabs" id="reviewTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen" type="button" role="tab" tabindex="-1">Dokumen Permohonan</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="mesyuarat-tab" data-bs-toggle="tab" data-bs-target="#mesyuarat" type="button" role="tab" tabindex="-1">Minit Mesyuarat Kick Off</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="laporan50-tab" data-bs-toggle="tab" data-bs-target="#laporan50" type="button" role="tab" tabindex="-1">Laporan 50%</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="laporan100-tab" data-bs-toggle="tab" data-bs-target="#laporan100" type="button" role="tab" tabindex="-1">Laporan Akhir</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab" tabindex="-1">Status</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" tabindex="-1">Tindakan</button>
                                    </li>
                                </ul>
                                <form id="reviewForm" method="POST" action="{{ route('ppv-mppi.result-letter-generation.submit', $application->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="action" value="hantar" id="actionInput">
                                    <div class="tab-content mt-3" id="reviewTabContent">
                                        <!-- Dokumen Permohonan Tab -->
                                        <div class="tab-pane fade show active" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                            <div class="table-responsive">
                                                <table class="table table-borderless align-middle mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td class="fw-bold" style="width: 350px;">Dokumen Pelan Lakaran Vesel</td>
                                                            <td>
                                                                @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                                                                @php $ext = pathinfo($application->general_arrangement_path, PATHINFO_EXTENSION); @endphp
                                                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->general_arrangement_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                @else
                                                                <input class="form-control" value="Tiada fail" readonly>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-bold">Dokumen Surat Tempahan Limbungan</td>
                                                            <td>
                                                                @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                                                                @php $ext = pathinfo($application->appointment_shipyard_letter_path, PATHINFO_EXTENSION); @endphp
                                                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->appointment_shipyard_letter_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                @else
                                                                <input class="form-control" value="Tiada fail" readonly>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-bold">Cadangan Limbungan</td>
                                                            <td><input class="form-control" value="{{ $application->shipyard ?? '-' }}" readonly></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-bold">Nombor Pengesahan Pelan Lakaran Vesel</td>
                                                            <td><input class="form-control" value="{{ $application->approval_ga_no ?? '-' }}" readonly></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" id="toMesyuaratBtn">
                                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Minit Mesyuarat Kick Off Tab -->
                                        <div class="tab-pane fade" id="mesyuarat" role="tabpanel" aria-labelledby="mesyuarat-tab">
                                            <div class="mb-4 text-center">
                                                <span class="fw-bold">Minit Mesyuarat Kick-off</span>
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-primary" id="kickoffSearchBtn">
                                                        <i class="fas fa-search me-2"></i>Semak
                                                    </button>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" id="toDokumenBtn">
                                                    <i class="fa fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="button" class="btn btn-dark" id="toLaporan50Btn">
                                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Laporan 50% Tab -->
                                        <div class="tab-pane fade" id="laporan50" role="tabpanel" aria-labelledby="laporan50-tab">
                                            @if($pemantauan)
                                            <!-- Maklumat Vesel -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-dark">
                                                    <h6 class="mb-0 text-dark">Maklumat Vesel</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold" style="width: 350px;">Jenama Enjin</td>
                                                                    <td><input class="form-control" value="{{ $pemantauan->engine_brand ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Model Enjin</td>
                                                                    <td><input class="form-control" value="{{ $pemantauan->engine_model ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Kuasa Kuda</td>
                                                                    <td><input class="form-control" value="{{ $pemantauan->horsepower ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">No. Enjin</td>
                                                                    <td><input class="form-control" value="{{ $pemantauan->engine_no ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Turbo</td>
                                                                    <td><input class="form-control" value="{{ $pemantauan->has_turbo == '1' ? 'Ada' : ($pemantauan->has_turbo == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Penandaan Enjin Vesel (PEV)</td>
                                                                    <td><input class="form-control" value="{{ $pemantauan->engine_pev == '1' ? 'Ada' : ($pemantauan->engine_pev == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">No. PEV</td>
                                                                    <td><input class="form-control" value="{{ $pemantauan->engine_pev_no ?? '-' }}" readonly></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Gambar -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-dark">
                                                    <h6 class="mb-0 text-dark">Gambar</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold" style="width: 350px;">Gambar Semasa Vesel (1)</td>
                                                                    <td>
                                                                        @if($pemantauan->vessel_picture_1_path)
                                                                        @php $ext = pathinfo($pemantauan->vessel_picture_1_path, PATHINFO_EXTENSION); @endphp
                                                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_1_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                        @else
                                                                        <input class="form-control" value="Tiada fail" readonly>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Semasa Vesel (2)</td>
                                                                    <td>
                                                                        @if($pemantauan->vessel_picture_2_path)
                                                                        @php $ext = pathinfo($pemantauan->vessel_picture_2_path, PATHINFO_EXTENSION); @endphp
                                                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_2_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                        @else
                                                                        <input class="form-control" value="Tiada fail" readonly>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Semasa Vesel (3)</td>
                                                                    <td>
                                                                        @if($pemantauan->vessel_picture_3_path)
                                                                        @php $ext = pathinfo($pemantauan->vessel_picture_3_path, PATHINFO_EXTENSION); @endphp
                                                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_3_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                        @else
                                                                        <input class="form-control" value="Tiada fail" readonly>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Enjin</td>
                                                                    <td>
                                                                        @if($pemantauan->engine_pic_path)
                                                                        @php $ext = pathinfo($pemantauan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                        @else
                                                                        <input class="form-control" value="Tiada fail" readonly>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar No. Enjin</td>
                                                                    <td>
                                                                        @if($pemantauan->engine_no_pic_path)
                                                                        @php $ext = pathinfo($pemantauan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                        @else
                                                                        <input class="form-control" value="Tiada fail" readonly>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Penanda Enjin Vesel (PEV)</td>
                                                                    <td>
                                                                        @if($pemantauan->engine_pev_no_pic_path)
                                                                        @php $ext = pathinfo($pemantauan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_pev_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                        @else
                                                                        <input class="form-control" value="Tiada fail" readonly>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Turbo</td>
                                                                    <td>
                                                                        @if($pemantauan->engine_turbo_pic_path)
                                                                        @php $ext = pathinfo($pemantauan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                                                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_turbo_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                        @else
                                                                        <input class="form-control" value="Tiada fail" readonly>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Generator</td>
                                                                    <td>
                                                                        @if($pemantauan->engine_generator_pic_path)
                                                                        @php $ext = pathinfo($pemantauan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                                                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_generator_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                        @else
                                                                        <input class="form-control" value="Tiada fail" readonly>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            @else
                                            <div class="alert alert-info">
                                                Tiada data laporan 50%
                                            </div>
                                            @endif
                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" id="toMesyuaratBackBtn">
                                                    <i class="fa fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="button" class="btn btn-dark" id="toLaporan100Btn">
                                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Laporan 100% Tab -->
                                        <div class="tab-pane fade" id="laporan100" role="tabpanel" aria-labelledby="laporan100-tab">
                                            @if($laporan)
                                            <!-- Maklumat Pemeriksa -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-dark">
                                                    <h6 class="mb-0 text-dark">Maklumat Pemeriksa</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold" style="width: 350px;">Tarikh</td>
                                                                    <td><input type="date" class="form-control" value="{{ $laporan->date_meeting ?? '' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Masa</td>
                                                                    <td><input type="time" class="form-control" value="{{ $laporan->time_meeting ? \Carbon\Carbon::parse($laporan->time_meeting)->format('H:i') : '' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Lokasi</td>
                                                                    <td><input class="form-control" value="{{ $laporan->location ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Pangkalan</td>
                                                                    <td><input class="form-control" value="{{ $laporan->base ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Nama Pegawai Pemeriksa</td>
                                                                    <td><input class="form-control" value="{{ $laporan->officer_incharge ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Tempat Bertugas</td>
                                                                    <td><input class="form-control" value="{{ $laporan->place_incharge ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Jawatan</td>
                                                                    <td><input class="form-control" value="{{ $laporan->officer_position ?? '-' }}" readonly></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Maklumat Vesel -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-dark">
                                                    <h6 class="mb-0 text-dark">Maklumat Vesel</h6>
                                                </div>
                                                <div class="card-body">
                                                    <!-- Ukuran Dimensi Vesel (UDV) -->
                                                    <div class="mb-3">
                                                        <h6 class="fw-bold" style="font-size: 15px; text-decoration: underline;">Ukuran Dimensi Vesel (UDV)</h6>
                                                        <div class="table-responsive">
                                                            <table class="table table-borderless align-middle mb-0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="fw-bold" style="width: 350px;">Panjang (m)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->udv_length ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Lebar (m)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->udv_width ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Dalam (m)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->udv_depth ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Tanan (GRT)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->udv_tonnage ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <!-- Ukuran Geometri Vesel (UGV) -->
                                                    <div class="mb-3">
                                                        <h6 class="fw-bold" style="font-size: 15px; text-decoration: underline;">Ukuran Geometri Vesel (UGV)</h6>
                                                        <div class="table-responsive">
                                                            <table class="table table-borderless align-middle mb-0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="fw-bold" style="width: 350px;">A(m)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->ugv_a ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">B(m)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->ugv_b ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">C(m)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->ugv_c ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">D(m)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->ugv_d ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">E(m)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->ugv_e ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">F(m)</td>
                                                                        <td><input class="form-control" value="{{ $laporan->ugv_f ?? '-' }}" readonly></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Maklumat Enjin -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-dark">
                                                    <h6 class="mb-0 text-dark">Maklumat Enjin</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold" style="width: 350px;">Jenama</td>
                                                                    <td><input class="form-control" value="{{ $laporan->engine_brand ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Model</td>
                                                                    <td><input class="form-control" value="{{ $laporan->engine_model ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Kuasa Kuda</td>
                                                                    <td><input class="form-control" value="{{ $laporan->horsepower ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">No. Enjin</td>
                                                                    <td><input class="form-control" value="{{ $laporan->engine_no ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Turbo</td>
                                                                    <td><input class="form-control" value="{{ $laporan->has_turbo == '1' ? 'Ada' : ($laporan->has_turbo == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Keadaan Enjin</td>
                                                                    <td><input class="form-control" value="{{ $laporan->is_brand_new == '1' ? 'Baru' : ($laporan->is_brand_new == '0' ? 'Terpakai' : '-') }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Penandaan Enjin Vesel (PEV)</td>
                                                                    <td><input class="form-control" value="{{ $laporan->engine_pev == '1' ? 'Ada' : ($laporan->engine_pev == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">No. PEV</td>
                                                                    <td><input class="form-control" value="{{ $laporan->engine_pev_no ?? '-' }}" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Tangki Minyak</td>
                                                                    <td>
                                                                        <div class="row">
                                                                            <div class="col-md-6"><input class="form-control" value="{{ $laporan->fueltank_unit ?? '-' }}" readonly placeholder="Unit"></div>
                                                                            <div class="col-md-6"><input class="form-control" value="{{ $laporan->fueltank_capacity ?? '-' }}" readonly placeholder="Liter"></div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Generator</td>
                                                                    <td>
                                                                        <div class="row">
                                                                            <div class="col-md-6"><input class="form-control" value="{{ $laporan->generator_hp ?? '-' }}" readonly placeholder="k.k"></div>
                                                                            <div class="col-md-6"><input class="form-control" value="{{ $laporan->generator_power ?? '-' }}" readonly placeholder="kW"></div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Gambar -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-dark">
                                                    <h6 class="mb-0 text-dark">Gambar</h6>
                                                </div>
                                                <div class="card-body">
                                                    <!-- Gambar Vesel -->
                                                    <div class="mb-3">
                                                        <h6 class="fw-bold" style="font-size: 15px; text-decoration: underline;">Gambar Vesel</h6>
                                                        <div class="table-responsive">
                                                            <table class="table table-borderless align-middle mb-0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="fw-bold" style="width: 350px;">Gambar Keseluruhan</td>
                                                                        <td>
                                                                            @if($laporan->vessel_picture_overall_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_overall_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_overall_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Gambar Sisi Kiri</td>
                                                                        <td>
                                                                            @if($laporan->vessel_picture_left_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_left_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_left_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Gambar Sisi Kanan</td>
                                                                        <td>
                                                                            @if($laporan->vessel_picture_right_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_right_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_right_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Gambar Hadapan</td>
                                                                        <td>
                                                                            @if($laporan->vessel_picture_front_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_front_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_front_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Gambar Belakang</td>
                                                                        <td>
                                                                            @if($laporan->vessel_picture_back_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_back_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_back_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <!-- Gambar Enjin -->
                                                    <div class="mb-3">
                                                        <h6 class="fw-bold" style="font-size: 15px; text-decoration: underline;">Gambar Enjin</h6>
                                                        <div class="table-responsive">
                                                            <table class="table table-borderless align-middle mb-0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="fw-bold" style="width: 350px;">Gambar Enjin</td>
                                                                        <td>
                                                                            @if($laporan->engine_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Gambar No. Enjin</td>
                                                                        <td>
                                                                            @if($laporan->engine_no_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Gambar Penanda Enjin Vesel (PEV)</td>
                                                                        <td>
                                                                            @if($laporan->engine_pev_no_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_pev_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Gambar Turbo</td>
                                                                        <td>
                                                                            @if($laporan->engine_turbo_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_turbo_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="fw-bold">Gambar Generator</td>
                                                                        <td>
                                                                            @if($laporan->engine_generator_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_generator_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                                            @else
                                                                            <input class="form-control" value="Tiada fail" readonly>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @else
                                            <div class="alert alert-info">
                                                Tiada data laporan 100%
                                            </div>
                                            @endif
                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" id="toLaporan50BackBtn">
                                                    <i class="fa fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="button" class="btn btn-dark" id="toStatusBtn">
                                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Status Tab -->
                                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                            <div class="card card-body shadow-sm bg-light">
                                                <h5>Status Permohonan</h5>
                                                @if(isset($logs) && $logs->count())
                                                @foreach($logs as $log)
                                                <div class="mb-4">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <th colspan="2" class="bg-light">
                                                                {{ $log->applicationStatus->name ?? '-' }}
                                                                <span class="float-end text-muted" style="font-weight:normal;">
                                                                    {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '' }}
                                                                </span>
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%;"><strong>Status:</strong></td>
                                                            <td>
                                                                @php
                                                                $status = null;
                                                                $label = null;
                                                                $value = null;
                                                                if (!is_null($log->review_flag)) {
                                                                $status = $log->review_flag;
                                                                $label = 'Semakan';
                                                                $value = $status == 1 ? 'Lengkap' : 'Tidak Lengkap';
                                                                } elseif (!is_null($log->confirmation_flag)) {
                                                                $status = $log->confirmation_flag;
                                                                $label = 'Pengesahan';
                                                                $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                                } elseif (!is_null($log->support_flag)) {
                                                                $status = $log->support_flag;
                                                                $label = 'Sokongan';
                                                                $value = $status == 1 ? 'Sokong' : 'Tidak Sokong';
                                                                } elseif (!is_null($log->decision_flag)) {
                                                                $status = $log->decision_flag;
                                                                $label = 'Keputusan';
                                                                $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                                }
                                                                @endphp
                                                                @if($label)
                                                                <span class="badge {{ $status == 1 ? 'bg-success' : 'bg-danger' }}">
                                                                    {{ $label }}: {{ $value }}
                                                                </span>
                                                                @else
                                                                <span class="badge bg-secondary">-</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Ulasan:</strong></td>
                                                            <td>
                                                                <div class="border rounded p-2 bg-light">{{ $log->remarks ?? '-' }}</div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Nama Pegawai:</strong></td>
                                                            <td>{{ $log->creator->name ?? '-' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                @endforeach
                                                @else
                                                <div class="alert alert-info">Tiada log permohonan ditemui.</div>
                                                @endif
                                            </div>
                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" id="toLaporan100BackBtn">
                                                    <i class="fa fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="button" class="btn btn-dark" id="toTindakanBtn">
                                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Tindakan Tab -->
                                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                            <div class="card-body">
                                                <!-- Tindakan Status -->
                                                <div class="mb-3 mt-3">
                                                    <label class="form-label fw-bold">Tindakan <span class="text-danger">*</span></label>
                                                    <div class="mt-2">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="decision_status" id="decision_approved" value="1" {{ old('decision_flag', $newlog->decision_flag ?? '') == '1' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="decision_approved">
                                                                Lulus
                                                            </label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="decision_status" id="decision_rejected" value="0" {{ old('decision_flag', $newlog->decision_flag ?? '') == '0' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="decision_rejected">
                                                                Tidak Lulus
                                                            </label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="decision_status" id="decision_incomplete" value="-1" {{ old('decision_flag', $newlog->decision_flag ?? '') == '2' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="decision_incomplete">
                                                                Tidak Lengkap
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Ulasan -->
                                                <div class="mb-4" id="ulasanDiv">
                                                    <label for="ulasan" class="form-label fw-bold">Ulasan <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="ulasan" name="ulasan" rows="4" placeholder="Masukkan ulasan anda di sini...">{{ old('ulasan', $newlog->remarks ?? '') }}</textarea>
                                                </div>
                                                <hr>

                                                <!-- Action Buttons -->
                                                <div class="d-flex justify-content-end gap-2 mt-4">
                                                    <button type="button" class="btn btn-dark" id="toStatusBackBtn">
                                                        <i class="fa fa-arrow-left"></i> Kembali
                                                    </button>
                                                    <button type="button" class="btn btn-success" onclick="submitFinal()">
                                                        <i class="fa fa-paper-plane"></i> Hantar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Validation Modal -->
                <div class="modal fade" id="validationModal" tabindex="-1" aria-labelledby="validationModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-primary">
                                <h5 class="modal-title text-white" id="validationModalLabel">
                                    <i class="fas fa-exclamation-triangle"></i> Maklumat Tidak Lengkap
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-3">Sila lengkapkan semua maklumat yang diperlukan sebelum menghantar tindakan:</p>
                                <ul id="validationErrors" class="list-unstyled mb-0">
                                    <!-- Validation errors will be populated here -->
                                </ul>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- File Preview Modal -->
                <div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="filePreviewModalLabel">Pratonton Fail</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body" id="filePreviewModalBody" style="min-height:500px; display:flex; align-items:center; justify-content:center;"></div>
                        </div>
                    </div>
                </div>

                <!-- Approval Document Modal -->
                <div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
                        <div class="modal-content" style="border: none; box-shadow: none;">
                            <div class="modal-header" style="border: none; background: #f8f9fa;">
                                <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Perolehan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body p-0" id="approvalModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;">
                                <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-2 ms-2">Memuatkan dokumen...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Minute Meeting Template Modal -->
                <div class="modal fade" id="minuteMeetingModal" tabindex="-1" aria-labelledby="minuteMeetingModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-fullscreen">
                        <div class="modal-content">
                            <div class="modal-header bg-light">
                                <h5 class="modal-title text-dark" id="minuteMeetingModalLabel">
                                    <i class="fas fa-file-alt me-2"></i> Minit Mesyuarat Kick-off
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body p-0" id="minuteMeetingModalBody" style="background: #f8f9fa; overflow-y: auto;">
                                <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%; min-height: 500px;">
                                    <div>
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Memuatkan minit mesyuarat...</p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i> Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endsection
                @push('styles')
                <style>
                    .applicant-info-item {
                        margin-bottom: 15px;
                    }

                    .info-label {
                        font-weight: 600;
                        color: #495057;
                        margin-bottom: 5px;
                    }

                    .info-value {
                        color: #212529;
                        margin-bottom: 0;
                    }

                    .unclickable-tabs .nav-link {
                        pointer-events: none;
                        user-select: none;
                        opacity: 0.7;
                    }

                    .unclickable-tabs .nav-link.active {
                        pointer-events: auto;
                        user-select: auto;
                        opacity: 1;
                    }

                </style>
                @endpush
                @push('scripts')
                <script>
                    // Form submission logic
                    function submitFinal() {
                        const form = document.getElementById('reviewForm');
                        form.action = "{{ route('ppv-mppi.result-letter-generation.submit', $application->id) }}";
                        form.submit();
                    }

                    // Tab navigation
                    document.addEventListener('DOMContentLoaded', function() {
                        // Tab navigation buttons
                        const toMesyuaratBtn = document.getElementById('toMesyuaratBtn');
                        const toDokumenBtn = document.getElementById('toDokumenBtn');
                        const toLaporan50Btn = document.getElementById('toLaporan50Btn');
                        const toMesyuaratBackBtn = document.getElementById('toMesyuaratBackBtn');
                        const toLaporan100Btn = document.getElementById('toLaporan100Btn');
                        const toLaporan50BackBtn = document.getElementById('toLaporan50BackBtn');
                        const toStatusBtn = document.getElementById('toStatusBtn');
                        const toLaporan100BackBtn = document.getElementById('toLaporan100BackBtn');
                        const toTindakanBtn = document.getElementById('toTindakanBtn');
                        const toStatusBackBtn = document.getElementById('toStatusBackBtn');

                        // Set up tab navigation event listeners
                        if (toMesyuaratBtn) {
                            toMesyuaratBtn.addEventListener('click', function() {
                                var mesyuaratTab = new bootstrap.Tab(document.querySelector('#mesyuarat-tab'));
                                mesyuaratTab.show();
                            });
                        }

                        if (toDokumenBtn) {
                            toDokumenBtn.addEventListener('click', function() {
                                var dokumenTab = new bootstrap.Tab(document.querySelector('#dokumen-tab'));
                                dokumenTab.show();
                            });
                        }

                        if (toLaporan50Btn) {
                            toLaporan50Btn.addEventListener('click', function() {
                                var laporan50Tab = new bootstrap.Tab(document.querySelector('#laporan50-tab'));
                                laporan50Tab.show();
                            });
                        }

                        if (toMesyuaratBackBtn) {
                            toMesyuaratBackBtn.addEventListener('click', function() {
                                var mesyuaratTab = new bootstrap.Tab(document.querySelector('#mesyuarat-tab'));
                                mesyuaratTab.show();
                            });
                        }

                        if (toLaporan100Btn) {
                            toLaporan100Btn.addEventListener('click', function() {
                                var laporan100Tab = new bootstrap.Tab(document.querySelector('#laporan100-tab'));
                                laporan100Tab.show();
                            });
                        }

                        if (toLaporan50BackBtn) {
                            toLaporan50BackBtn.addEventListener('click', function() {
                                var laporan50Tab = new bootstrap.Tab(document.querySelector('#laporan50-tab'));
                                laporan50Tab.show();
                            });
                        }

                        if (toStatusBtn) {
                            toStatusBtn.addEventListener('click', function() {
                                var statusTab = new bootstrap.Tab(document.querySelector('#status-tab'));
                                statusTab.show();
                            });
                        }

                        if (toLaporan100BackBtn) {
                            toLaporan100BackBtn.addEventListener('click', function() {
                                var laporan100Tab = new bootstrap.Tab(document.querySelector('#laporan100-tab'));
                                laporan100Tab.show();
                            });
                        }

                        if (toTindakanBtn) {
                            toTindakanBtn.addEventListener('click', function() {
                                var tindakanTab = new bootstrap.Tab(document.querySelector('#tindakan-tab'));
                                tindakanTab.show();
                            });
                        }

                        if (toStatusBackBtn) {
                            toStatusBackBtn.addEventListener('click', function() {
                                var statusTab = new bootstrap.Tab(document.querySelector('#status-tab'));
                                statusTab.show();
                            });
                        }
                    });

                    // File preview modal logic
                    const filePreviewModal = document.getElementById('filePreviewModal');
                    const filePreviewModalBody = document.getElementById('filePreviewModalBody');

                    filePreviewModal.addEventListener('show.bs.modal', function(event) {
                        const button = event.relatedTarget;
                        const url = button.getAttribute('data-url');
                        const ext = (button.getAttribute('data-ext') || '').toLowerCase();
                        let content = '';

                        if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(ext)) {
                            content = `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
                        } else if (ext === 'pdf') {
                            content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
                        } else if (ext === 'html' || ext === 'htm') {
                            content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
                        } else {
                            content = `<a href="${url}" target="_blank">Muat turun fail</a>`;
                        }
                        filePreviewModalBody.innerHTML = content;
                    });

                    filePreviewModal.addEventListener('hidden.bs.modal', function() {
                        filePreviewModalBody.innerHTML = '';
                    });

                    // Toggle details function for status timeline
                    function toggleDetails(elementId, button) {
                        const detailsElement = document.getElementById(elementId);
                        const icon = button.querySelector('i');

                        if (detailsElement.style.display === 'none') {
                            detailsElement.style.display = 'block';
                            icon.className = 'fas fa-angle-up';
                        } else {
                            detailsElement.style.display = 'none';
                            icon.className = 'fas fa-angle-down';
                        }
                    }

                    // Approval Modal functionality
                    const approvalModal = document.getElementById('approvalModal');
                    const approvalModalBody = document.getElementById('approvalModalBody');
                    const approvalNoLinks = document.querySelectorAll('.approval-no-link');

                    approvalNoLinks.forEach(link => {
                        link.addEventListener('click', function() {
                            const documentUrl = this.getAttribute('data-document-url');

                            if (documentUrl && documentUrl !== '') {
                                // Show loading spinner
                                approvalModalBody.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuatkan dokumen...</p>
                </div>
            `;

                                // Load PDF document
                                setTimeout(() => {
                                    approvalModalBody.innerHTML = `
                    <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Perolehan"></iframe>
                `;
                                }, 500);
                            } else {
                                // Show no document message
                                approvalModalBody.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Tiada dokumen kelulusan perolehan tersedia</p>
                </div>
            `;
                            }
                        });
                    });

                    // Reset modal content when closed
                    approvalModal.addEventListener('hidden.bs.modal', function() {
                        approvalModalBody.innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Memuatkan dokumen...</p>
        </div>
    `;
                    });

                    // Tab unlocking functionality
                    document.addEventListener('DOMContentLoaded', function() {
                        const tabContainer = document.getElementById('reviewTab');
                        const tabLinks = tabContainer.querySelectorAll('.nav-link');

                        // Listen for tab changes
                        tabContainer.addEventListener('shown.bs.tab', function(event) {
                            const activeTabId = event.target.getAttribute('data-bs-target');

                            // Check if the Tindakan tab (last tab) is now active
                            if (activeTabId === '#tindakan') {
                                // Unlock all tabs by removing the unclickable-tabs class
                                tabContainer.classList.remove('unclickable-tabs');

                                // Add visual indication that tabs are now clickable
                                tabLinks.forEach(link => {
                                    link.style.opacity = '1';
                                    link.style.pointerEvents = 'auto';
                                    link.style.userSelect = 'auto';
                                    link.style.cursor = 'pointer';
                                });

                                // Optional: Add a subtle animation or indicator
                                tabLinks.forEach(link => {
                                    link.style.transition = 'opacity 0.3s ease';
                                });
                            }
                        });
                    });

                    // Form validation function
                    function validateTindakanForm() {
                        const errors = [];
                        const fieldMappings = {
                            'decision_status': 'Tindakan'
                            , 'ulasan': 'Ulasan'
                        };

                        Object.keys(fieldMappings).forEach(fieldName => {
                            if (fieldName === 'decision_status') {
                                const radioButtons = document.querySelectorAll('input[name="decision_status"]');
                                const isChecked = Array.from(radioButtons).some(radio => radio.checked);
                                if (!isChecked) {
                                    errors.push(fieldMappings[fieldName]);
                                }
                            } else if (fieldName === 'ulasan') {
                                const textarea = document.querySelector(`textarea[name="${fieldName}"]`);
                                if (!textarea || !textarea.value || textarea.value.trim() === '') {
                                    errors.push(fieldMappings[fieldName]);
                                }
                            }
                        });

                        return errors;
                    }

                    function showValidationModal(errors) {
                        const validationErrors = document.getElementById('validationErrors');
                        validationErrors.innerHTML = '';

                        errors.forEach(error => {
                            const li = document.createElement('li');
                            li.innerHTML = `<i class="fas fa-times-circle text-danger me-2"></i>${error}`;
                            li.className = 'mb-2';
                            validationErrors.appendChild(li);
                        });

                        const validationModal = new bootstrap.Modal(document.getElementById('validationModal'));
                        validationModal.show();
                    }

                    function submitFinal() {
                        const errors = validateTindakanForm();
                        if (errors.length > 0) {
                            showValidationModal(errors);
                            return;
                        }

                        const form = document.getElementById('reviewForm');
                        form.submit();
                    }

                    // Kickoff Minute Search Button functionality
                    const kickoffSearchBtn = document.getElementById('kickoffSearchBtn');

                    kickoffSearchBtn.addEventListener('click', function() {
                        console.log('Kickoff search button clicked'); // Debug log

                        // Show loading state
                        const originalContent = kickoffSearchBtn.innerHTML;
                        kickoffSearchBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memuatkan...';
                        kickoffSearchBtn.disabled = true;

                        // Get modal elements
                        const minuteMeetingModal = new bootstrap.Modal(document.getElementById('minuteMeetingModal'));
                        const minuteMeetingModalBody = document.getElementById('minuteMeetingModalBody');

                        // Show modal with loading state
                        minuteMeetingModal.show();
                        minuteMeetingModalBody.innerHTML = `
                            <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%; min-height: 500px;">
                                <div>
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-2">Memuatkan minit mesyuarat...</p>
                                </div>
                            </div>
                        `;

                        const url = `{{ route('ppv-mppi.kickoff-minute-files.template', $application->id) }}`;
                        console.log('Fetching URL:', url); // Debug log

                        // Fetch minute meeting template HTML
                        fetch(url)
                            .then(response => {
                                console.log('Response status:', response.status); // Debug log
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                console.log('Response data:', data); // Debug log

                                if (data.success && data.html) {
                                    // Set modal content with the HTML template
                                    minuteMeetingModalBody.innerHTML = data.html;
                                    console.log('Modal content loaded'); // Debug log
                                } else {
                                    // Show error message if no template found
                                    console.log('No template found:', data.message); // Debug log
                                    minuteMeetingModalBody.innerHTML = `
                                        <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%; min-height: 500px;">
                                            <div>
                                                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                                                <p class="text-muted">${data.message || 'Tiada minit mesyuarat ditemui untuk permohonan ini.'}</p>
                                            </div>
                                        </div>
                                    `;
                                }
                            })
                            .catch(error => {
                                console.error('Error fetching minute meeting template:', error);
                                minuteMeetingModalBody.innerHTML = `
                                    <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%; min-height: 500px;">
                                        <div>
                                            <i class="fas fa-exclamation-circle fa-3x text-danger mb-3"></i>
                                            <p class="text-muted">Ralat memuatkan minit mesyuarat. Sila cuba lagi.</p>
                                        </div>
                                    </div>
                                `;
                            })
                            .finally(() => {
                                // Restore button state
                                kickoffSearchBtn.innerHTML = originalContent;
                                kickoffSearchBtn.disabled = false;
                            });
                    });

                    // Reset modal content when closed
                    const minuteMeetingModal = document.getElementById('minuteMeetingModal');
                    minuteMeetingModal.addEventListener('hidden.bs.modal', function() {
                        const minuteMeetingModalBody = document.getElementById('minuteMeetingModalBody');
                        minuteMeetingModalBody.innerHTML = `
                            <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%; min-height: 500px;">
                                <div>
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-2">Memuatkan minit mesyuarat...</p>
                                </div>
                            </div>
                        `;
                    });

                </script>
                @endpush
