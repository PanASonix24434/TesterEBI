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
                            <h3 class="mb-0">Surat Keputusan Pemeriksaan Fizikal Vesel </h3>
                            <small>Permohonan Pendaftaran Vesel MPPI (Terpakai Tempatan) - PK(SPT)</small>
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

                                    @include('app.VeselMppi.TT.pegawai.basicInfo', [])

                                </div>

                                <!-- Main Review Card -->

                                <div class="card-header bg-primary">
                                    <h4 class="mb-0" style="color:white;">Keputusan</h4>
                                </div>
                                <div class="card-body">
                                    <ul class="nav nav-tabs unclickable-tabs" id="reviewTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="laporanfizikal-tab" data-bs-toggle="tab"
                                                data-bs-target="#laporanfizikal" type="button" role="tab"
                                                aria-selected="true">Laporan Pemeriksaan Fizikal</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="status-tab" data-bs-toggle="tab"
                                                data-bs-target="#status" type="button" role="tab"
                                                aria-selected="false">Status</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab"
                                                data-bs-target="#tindakan" type="button" role="tab"
                                                aria-selected="false">Tindakan</button>
                                        </li>
                                    </ul>
                                    <form id="reviewForm" method="POST"
                                        action="{{ route('ppv-mppi-tt.result-letter-generation.submit', $application->id) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="action" value="hantar" id="actionInput">
                                        <div class="tab-content mt-3" id="reviewTabContent">
                                            <!-- Laporan Pemeriksaan Fizikal Tab -->
                                            <div class="tab-pane fade show active" id="laporanfizikal" role="tabpanel"
                                                aria-labelledby="laporanfizikal-tab">
                                                @if ($laporan)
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
                                                                            <td class="fw-bold" style="width: 350px;">
                                                                                Tarikh</td>
                                                                            <td><input type="date" class="form-control"
                                                                                    value="{{ $laporan->date_meeting ?? '' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Masa</td>
                                                                            <td><input type="time" class="form-control"
                                                                                    value="{{ $laporan->time_meeting ? \Carbon\Carbon::parse($laporan->time_meeting)->format('H:i') : '' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Lokasi</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->location ?? '-' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Pangkalan</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->base ?? '-' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Nama Pegawai Pemeriksa</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->officer_incharge ?? '-' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Tempat Bertugas</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->place_incharge ?? '-' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Jawatan</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->officer_position ?? '-' }}"
                                                                                    readonly></td>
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
                                                                <h6 class="fw-bold"
                                                                    style="font-size: 15px; text-decoration: underline;">
                                                                    Ukuran Dimensi Vesel (UDV)</h6>
                                                                <div class="table-responsive">
                                                                    <table
                                                                        class="table table-borderless align-middle mb-0">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="fw-bold" style="width: 350px;">
                                                                                    Panjang (m)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->udv_length ?? '-' }}"
                                                                                        readonly></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Lebar (m)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->udv_width ?? '-' }}"
                                                                                        readonly></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Dalam (m)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->udv_depth ?? '-' }}"
                                                                                        readonly></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Tanan (GRT)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->udv_tonnage ?? '-' }}"
                                                                                        readonly></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>

                                                            <!-- Ukuran Geometri Vesel (UGV) -->
                                                            <div class="mb-3">
                                                                <h6 class="fw-bold"
                                                                    style="font-size: 15px; text-decoration: underline;">
                                                                    Ukuran Geometri Vesel (UGV)</h6>
                                                                <div class="table-responsive">
                                                                    <table
                                                                        class="table table-borderless align-middle mb-0">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="fw-bold" style="width: 350px;">
                                                                                    A(m)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->ugv_a ?? '-' }}"
                                                                                        readonly></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">B(m)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->ugv_b ?? '-' }}"
                                                                                        readonly></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">C(m)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->ugv_c ?? '-' }}"
                                                                                        readonly></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">D(m)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->ugv_d ?? '-' }}"
                                                                                        readonly></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">E(m)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->ugv_e ?? '-' }}"
                                                                                        readonly></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">F(m)</td>
                                                                                <td><input class="form-control"
                                                                                        value="{{ $laporan->ugv_f ?? '-' }}"
                                                                                        readonly></td>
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
                                                                            <td class="fw-bold" style="width: 350px;">
                                                                                Jenama</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->engine_brand ?? '-' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Model</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->engine_model ?? '-' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Kuasa Kuda</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->horsepower ?? '-' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">No. Enjin</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->engine_no ?? '-' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Turbo</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->has_turbo == '1' ? 'Ada' : ($laporan->has_turbo == '0' ? 'Tiada' : '-') }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Keadaan Enjin</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->is_brand_new == '1' ? 'Baru' : ($laporan->is_brand_new == '0' ? 'Terpakai' : '-') }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Penandaan Enjin Vesel (PEV)
                                                                            </td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->engine_pev == '1' ? 'Ada' : ($laporan->engine_pev == '0' ? 'Tiada' : '-') }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">No. PEV</td>
                                                                            <td><input class="form-control"
                                                                                    value="{{ $laporan->engine_pev_no ?? '-' }}"
                                                                                    readonly></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Tangki Minyak</td>
                                                                            <td>
                                                                                <div class="row">
                                                                                    <div class="col-md-6"><input
                                                                                            class="form-control"
                                                                                            value="{{ $laporan->fueltank_unit ?? '-' }}"
                                                                                            readonly placeholder="Unit">
                                                                                    </div>
                                                                                    <div class="col-md-6"><input
                                                                                            class="form-control"
                                                                                            value="{{ $laporan->fueltank_capacity ?? '-' }}"
                                                                                            readonly placeholder="Liter">
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Generator</td>
                                                                            <td>
                                                                                <div class="row">
                                                                                    <div class="col-md-6"><input
                                                                                            class="form-control"
                                                                                            value="{{ $laporan->generator_hp ?? '-' }}"
                                                                                            readonly placeholder="k.k">
                                                                                    </div>
                                                                                    <div class="col-md-6"><input
                                                                                            class="form-control"
                                                                                            value="{{ $laporan->generator_power ?? '-' }}"
                                                                                            readonly placeholder="kW">
                                                                                    </div>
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
                                                                <h6 class="fw-bold"
                                                                    style="font-size: 15px; text-decoration: underline;">
                                                                    Gambar Vesel</h6>
                                                                <div class="table-responsive">
                                                                    <table
                                                                        class="table table-borderless align-middle mb-0">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="fw-bold" style="width: 350px;">
                                                                                    Gambar Keseluruhan</td>
                                                                                <td>
                                                                                    @if ($laporan->vessel_picture_overall_path)
                                                                                        @php $ext = pathinfo($laporan->vessel_picture_overall_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->vessel_picture_overall_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Gambar Sisi Kiri</td>
                                                                                <td>
                                                                                    @if ($laporan->vessel_picture_left_path)
                                                                                        @php $ext = pathinfo($laporan->vessel_picture_left_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->vessel_picture_left_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Gambar Sisi Kanan</td>
                                                                                <td>
                                                                                    @if ($laporan->vessel_picture_right_path)
                                                                                        @php $ext = pathinfo($laporan->vessel_picture_right_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->vessel_picture_right_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Gambar Hadapan</td>
                                                                                <td>
                                                                                    @if ($laporan->vessel_picture_front_path)
                                                                                        @php $ext = pathinfo($laporan->vessel_picture_front_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->vessel_picture_front_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Gambar Belakang</td>
                                                                                <td>
                                                                                    @if ($laporan->vessel_picture_back_path)
                                                                                        @php $ext = pathinfo($laporan->vessel_picture_back_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->vessel_picture_back_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>

                                                            <!-- Gambar Enjin -->
                                                            <div class="mb-3">
                                                                <h6 class="fw-bold"
                                                                    style="font-size: 15px; text-decoration: underline;">
                                                                    Gambar Enjin</h6>
                                                                <div class="table-responsive">
                                                                    <table
                                                                        class="table table-borderless align-middle mb-0">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="fw-bold" style="width: 350px;">
                                                                                    Gambar Enjin</td>
                                                                                <td>
                                                                                    @if ($laporan->engine_pic_path)
                                                                                        @php $ext = pathinfo($laporan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->engine_pic_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Gambar No. Enjin</td>
                                                                                <td>
                                                                                    @if ($laporan->engine_no_pic_path)
                                                                                        @php $ext = pathinfo($laporan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->engine_no_pic_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Gambar Penanda Enjin
                                                                                    Vesel (PEV)</td>
                                                                                <td>
                                                                                    @if ($laporan->engine_pev_no_pic_path)
                                                                                        @php $ext = pathinfo($laporan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->engine_pev_no_pic_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Gambar Turbo</td>
                                                                                <td>
                                                                                    @if ($laporan->engine_turbo_pic_path)
                                                                                        @php $ext = pathinfo($laporan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->engine_turbo_pic_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Gambar Generator</td>
                                                                                <td>
                                                                                    @if ($laporan->engine_generator_pic_path)
                                                                                        @php $ext = pathinfo($laporan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                                                                                        <button type="button"
                                                                                            class="btn btn-outline-primary btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#filePreviewModal"
                                                                                            data-url="{{ Storage::url($laporan->engine_generator_pic_path) }}"
                                                                                            data-ext="{{ $ext }}">Lihat
                                                                                            Dokumen</button>
                                                                                    @else
                                                                                        <input class="form-control"
                                                                                            value="Tiada fail" readonly>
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
                                                    <button type="button" class="btn btn-dark" id="toStatusBtn">
                                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Status Tab -->
                                            <div class="tab-pane fade" id="status" role="tabpanel"
                                                aria-labelledby="status-tab">
                                                <div class="card card-body shadow-sm bg-light">
                                                    <h5>Status Permohonan</h5>
                                                    @if (isset($logs) && $logs->count())
                                                        @foreach ($logs as $log)
                                                            <div class="mb-4">
                                                                <table class="table table-bordered">
                                                                    <tr>
                                                                        <th colspan="2" class="bg-light">
                                                                            {{ $log->applicationStatus->name ?? '-' }}
                                                                            <span class="float-end text-muted"
                                                                                style="font-weight:normal;">
                                                                                {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '' }}
                                                                            </span>
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%;"><strong>Status:</strong>
                                                                        </td>
                                                                        <td>
                                                                            @php
                                                                                $status = null;
                                                                                $label = null;
                                                                                $value = null;
                                                                                if (!is_null($log->review_flag)) {
                                                                                    $status = $log->review_flag;
                                                                                    $label = 'Semakan';
                                                                                    $value =
                                                                                        $status == 1
                                                                                            ? 'Lengkap'
                                                                                            : 'Tidak Lengkap';
                                                                                } elseif (
                                                                                    !is_null($log->confirmation_flag)
                                                                                ) {
                                                                                    $status = $log->confirmation_flag;
                                                                                    $label = 'Pengesahan';
                                                                                    $value =
                                                                                        $status == 1
                                                                                            ? 'Sah'
                                                                                            : 'Tidak Sah';
                                                                                } elseif (
                                                                                    !is_null($log->support_flag)
                                                                                ) {
                                                                                    $status = $log->support_flag;
                                                                                    $label = 'Sokongan';
                                                                                    $value =
                                                                                        $status == 1
                                                                                            ? 'Sokong'
                                                                                            : 'Tidak Sokong';
                                                                                } elseif (
                                                                                    !is_null($log->decision_flag)
                                                                                ) {
                                                                                    $status = $log->decision_flag;
                                                                                    $label = 'Keputusan';
                                                                                    $value =
                                                                                        $status == 1
                                                                                            ? 'Sah'
                                                                                            : 'Tidak Sah';
                                                                                }
                                                                            @endphp
                                                                            @if ($label)
                                                                                <span
                                                                                    class="badge {{ $status == 1 ? 'bg-success' : 'bg-danger' }}">
                                                                                    {{ $label }}:
                                                                                    {{ $value }}
                                                                                </span>
                                                                            @else
                                                                                <span class="badge bg-secondary">-</span>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><strong>Ulasan:</strong></td>
                                                                        <td>
                                                                            <div class="border rounded p-2 bg-light">
                                                                                {{ $log->remarks ?? '-' }}</div>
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
                                                    <button type="button" class="btn btn-dark" id="toLaporanfizikalBtn">
                                                        <i class="fa fa-arrow-left"></i> Kembali
                                                    </button>
                                                    <button type="button" class="btn btn-dark" id="toTindakanBtn">
                                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Tindakan Tab -->
                                            <div class="tab-pane fade" id="tindakan" role="tabpanel"
                                                aria-labelledby="tindakan-tab">
                                                <div class="card-body">
                                                    <!-- Tindakan Status -->
                                                    <div class="mb-3 mt-3">
                                                        <label class="form-label fw-bold">Tindakan <span
                                                                class="text-danger">*</span></label>
                                                        <div class="mt-2">
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio"
                                                                    name="decision_status" id="decision_approved"
                                                                    value="1"
                                                                    {{ old('decision_flag', $newlog->decision_flag ?? '') == '1' ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="decision_approved">
                                                                    Lulus
                                                                </label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio"
                                                                    name="decision_status" id="decision_rejected"
                                                                    value="0"
                                                                    {{ old('decision_flag', $newlog->decision_flag ?? '') == '0' ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="decision_rejected">
                                                                    Tidak Lulus
                                                                </label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio"
                                                                    name="decision_status" id="decision_incomplete"
                                                                    value="-1"
                                                                    {{ old('decision_flag', $newlog->decision_flag ?? '') == '2' ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="decision_incomplete">
                                                                    Tidak Lengkap
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Ulasan -->
                                                    <div class="mb-4" id="ulasanDiv">
                                                        <label for="ulasan" class="form-label fw-bold">Ulasan <span
                                                                class="text-danger">*</span></label>
                                                        <textarea class="form-control" id="ulasan" name="ulasan" rows="4"
                                                            placeholder="Masukkan ulasan anda di sini...">{{ old('ulasan', $newlog->remarks ?? '') }}</textarea>
                                                    </div>
                                                    <br>
                                                    <hr>

                                                    <!-- Action Buttons -->
                                                    <div class="d-flex justify-content-end gap-2 mt-4">
                                                        <button type="button" class="btn btn-dark" id="toStatusBackBtn">
                                                            <i class="fa fa-arrow-left"></i> Kembali
                                                        </button>
                                                        <button type="button" class="btn btn-success"
                                                            onclick="submitFinal()">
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
                    <div class="modal fade" id="validationModal" tabindex="-1" aria-labelledby="validationModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-primary">
                                    <h5 class="modal-title text-white" id="validationModalLabel">
                                        <i class="fas fa-exclamation-triangle"></i> Maklumat Tidak Lengkap
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-3">Sila lengkapkan semua maklumat yang diperlukan sebelum menghantar
                                        tindakan:</p>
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
                    <div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="filePreviewModalLabel">Pratonton Fail</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body" id="filePreviewModalBody"
                                    style="min-height:500px; display:flex; align-items:center; justify-content:center;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Approval Document Modal -->
                    <div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
                            <div class="modal-content" style="border: none; box-shadow: none;">
                                <div class="modal-header" style="border: none; background: #f8f9fa;">
                                    <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Perolehan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body p-0" id="approvalModalBody"
                                    style="height: calc(100vh - 120px); background: #f8f9fa;">
                                    <div class="text-center d-flex align-items-center justify-content-center"
                                        style="height: 100%;">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2 ms-2">Memuatkan dokumen...</p>
                                    </div>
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
    function validateTindakanForm() {
        const errors = [];
        const decisionInputs = document.querySelectorAll('input[name="decision_status"]');
        const remarksInput = document.getElementById('ulasan');

        if (!Array.from(decisionInputs).some(input => input.checked)) {
            errors.push('Tindakan');
        }

        if (!remarksInput || !remarksInput.value || remarksInput.value.trim() === '') {
            errors.push('Ulasan');
        }

        return errors;
    }

    function showValidationModal(errors) {
        const validationErrors = document.getElementById('validationErrors');
        if (!validationErrors) {
            return;
        }

        validationErrors.innerHTML = '';

        errors.forEach(error => {
            const li = document.createElement('li');
            li.innerHTML = `<i class="fas fa-times-circle text-danger me-2"></i>${error}`;
            li.className = 'mb-2';
            validationErrors.appendChild(li);
        });

        const validationModalEl = document.getElementById('validationModal');
        if (!validationModalEl) {
            return;
        }
        const validationModal = new bootstrap.Modal(validationModalEl);
        validationModal.show();
    }

    function submitFinal() {
        const errors = validateTindakanForm();
        if (errors.length > 0) {
            showValidationModal(errors);
            return;
        }

        const form = document.getElementById('reviewForm');
        if (form) {
            form.submit();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const tabContainer = document.getElementById('reviewTab');
        const laporanfizikalTabLink = document.querySelector('#laporanfizikal-tab');
        const statusTabLink = document.querySelector('#status-tab');
        const tindakanTabLink = document.querySelector('#tindakan-tab');

        const toStatusBtn = document.getElementById('toStatusBtn');
        const toLaporanfizikalBtn = document.getElementById('toLaporanfizikalBtn');
        const toTindakanBtn = document.getElementById('toTindakanBtn');
        const toStatusBackBtn = document.getElementById('toStatusBackBtn');

        const showTab = (tabLink) => {
            if (tabLink) {
                new bootstrap.Tab(tabLink).show();
            }
        };

        if (toStatusBtn) {
            toStatusBtn.addEventListener('click', () => showTab(statusTabLink));
        }

        if (toLaporanfizikalBtn) {
            toLaporanfizikalBtn.addEventListener('click', () => showTab(laporanfizikalTabLink));
        }

        if (toTindakanBtn) {
            toTindakanBtn.addEventListener('click', () => showTab(tindakanTabLink));
        }

        if (toStatusBackBtn) {
            toStatusBackBtn.addEventListener('click', () => showTab(statusTabLink));
        }

        if (tabContainer) {
            tabContainer.addEventListener('shown.bs.tab', function (event) {
                if (event.target && event.target.id === 'tindakan-tab') {
                    tabContainer.classList.remove('unclickable-tabs');
                }
            });
        }

        const filePreviewModal = document.getElementById('filePreviewModal');
        const filePreviewModalBody = document.getElementById('filePreviewModalBody');

        if (filePreviewModal && filePreviewModalBody) {
            filePreviewModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) {
                    return;
                }

                const url = button.getAttribute('data-url') || '';
                const ext = (button.getAttribute('data-ext') || '').toLowerCase();
                let content = '';

                if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(ext)) {
                    content = `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
                } else if (['pdf', 'html', 'htm'].includes(ext)) {
                    content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
                } else if (url) {
                    content = `<a href="${url}" target="_blank">Muat turun fail</a>`;
                } else {
                    content = '<p class="text-muted mb-0">Tiada fail untuk dipaparkan.</p>';
                }

                filePreviewModalBody.innerHTML = content;
            });

            filePreviewModal.addEventListener('hidden.bs.modal', function () {
                filePreviewModalBody.innerHTML = '';
            });
        }

        const approvalModal = document.getElementById('approvalModal');
        const approvalModalBody = document.getElementById('approvalModalBody');
        const approvalNoLinks = document.querySelectorAll('.approval-no-link');

        if (approvalModal && approvalModalBody && approvalNoLinks.length) {
            approvalNoLinks.forEach(link => {
                link.addEventListener('click', function () {
                    const documentUrl = this.getAttribute('data-document-url');

                    if (documentUrl) {
                        approvalModalBody.innerHTML = `
                            <div class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2">Memuatkan dokumen...</p>
                            </div>
                        `;

                        setTimeout(() => {
                            approvalModalBody.innerHTML = `
                                <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Perolehan"></iframe>
                            `;
                        }, 500);
                    } else {
                        approvalModalBody.innerHTML = `
                            <div class="text-center">
                                <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Tiada dokumen kelulusan perolehan tersedia</p>
                            </div>
                        `;
                    }
                });
            });

            approvalModal.addEventListener('hidden.bs.modal', function () {
                approvalModalBody.innerHTML = `
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuatkan dokumen...</p>
                    </div>
                `;
            });
        }
    });
</script>
@endpush
