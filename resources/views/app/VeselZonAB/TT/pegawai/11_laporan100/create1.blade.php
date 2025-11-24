@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* You can add custom styles here if needed */
        /* Example: .some-custom-class { color: red; } */
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Pengesahan Tarikh Mesyuarat 100% Pembinaan Vesel</h3>
                            <small>Permohonan Vesel Zon A/B (Terpakai Tempatan) - P(KEJ)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                @php
                    $today = \Carbon\Carbon::now()->toDateString();
                @endphp


                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                Maklumat Pemohon
                            </div>

                            <div class="card-body">

                                @include('app.VeselZonAB.TT.pegawai.basicInfo', [])

                            </div>

                            <!-- Laporan Card -->
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Laporan Mesyuarat 100% Pembinaan Vesel</h4>
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-tabs unclickable-tabs" id="laporanTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pemeriksa-tab" data-bs-toggle="tab"
                                            data-bs-target="#pemeriksa" type="button" role="tab"
                                            tabindex="-1">Maklumat Pemeriksa</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="vesel-tab" data-bs-toggle="tab" data-bs-target="#vesel"
                                            type="button" role="tab" tabindex="-1">Maklumat Vesel</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="enjin-tab" data-bs-toggle="tab" data-bs-target="#enjin"
                                            type="button" role="tab" tabindex="-1">Maklumat Enjin</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="perakuan-tab" data-bs-toggle="tab"
                                            data-bs-target="#perakuan" type="button" role="tab"
                                            tabindex="-1">Perakuan</button>
                                    </li>
                                </ul>
                                <form id="laporanForm" method="POST"
                                    action="{{ route('ppv-ab-tt.100-vessel-construction-report.submit', $application->id) }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="tab-content mt-3" id="laporanTabContent">
                                        <!-- Maklumat Pemeriksa Tab -->
                                        <div class="tab-pane fade show active" id="pemeriksa" role="tabpanel"
                                            aria-labelledby="pemeriksa-tab">
                                            <div class="table-responsive">
                                                <table class="table table-borderless align-middle mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td class="fw-bold" style="width: 350px;">Tarikh <span
                                                                    class="text-danger">*</span></td>
                                                            <td><input type="date" class="form-control"
                                                                    name="date_meeting"
                                                                    value="{{ old('date_meeting', $laporan->date_meeting ?? '') }}"
                                                                    required></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-bold">Masa <span class="text-danger">*</span></td>
                                                            <td><input type="time" class="form-control"
                                                                    name="time_meeting"
                                                                    value="{{ old('time_meeting', $laporan->time_meeting ?? '') }}"
                                                                    required></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-bold">Tempat <span class="text-danger">*</span>
                                                            </td>
                                                            <td><input type="text" class="form-control" name="location"
                                                                    placeholder="Lokasi"
                                                                    value="{{ old('location', $laporan->location ?? '') }}"
                                                                    required></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-bold">Pangkalan <span class="text-danger">*</span>
                                                            </td>
                                                            <td><input type="text" class="form-control" name="base"
                                                                    placeholder="Pangkalan"
                                                                    value="{{ old('base', $laporan->base ?? '') }}"
                                                                    required></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-bold">Nama Pegawai Pemeriksa</td>
                                                            <td><input type="text" class="form-control"
                                                                    name="officer_incharge" placeholder="Nama Pegawai"
                                                                    value="{{ old('officer_incharge', $laporan->officer_incharge ?? ($user->name ?? '')) }}"
                                                                    readonly required></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-bold">Tempat Bertugas</td>
                                                            <td><input type="text" class="form-control"
                                                                    name="place_incharge"
                                                                    placeholder="Tempat Pegawai Bertugas"
                                                                    value="{{ old('place_incharge', $laporan->entity_id->entityname ?? ($userEntityName ?? '')) }}"
                                                                    readonly required></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-bold">Jawatan</td>
                                                            <td><input type="text" class="form-control"
                                                                    name="officer_position" placeholder="Jawatan Pegawai"
                                                                    value="Pegawai Kejuruteraan Daerah" readonly required>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <hr>
                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-primary" onclick="submitDraft()">
                                                    <i class="fa fa-save me-1"></i> Simpan
                                                </button>
                                                <button type="button" class="btn btn-dark" id="toVeselBtn">
                                                    Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                                </button>
                                            </div>
                                        </div>



                                        <!-- Maklumat Vesel Tab -->
                                        <div class="tab-pane fade" id="vesel" role="tabpanel"
                                            aria-labelledby="vesel-tab">
                                            <!-- Ukuran Dimensi Vesel (UDV) -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-black">
                                                    <h6 class="mb-0 mt-2 text-black">Ukuran Dimensi Vesel (UDV)</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold" style="width: 350px;">Panjang (m)
                                                                        <span class="text-danger">*</span></td>
                                                                    <td><input class="form-control udv-input"
                                                                            name="udv_length" placeholder="Panjang"
                                                                            step="0.01" min="0"
                                                                            value="{{ old('udv_length', $laporan->udv_length ?? '') }}">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Lebar (m) <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control udv-input"
                                                                            name="udv_width" placeholder="Lebar"
                                                                            step="0.01" min="0"
                                                                            value="{{ old('udv_width', $laporan->udv_width ?? '') }}">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Dalam (m) <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control udv-input"
                                                                            name="udv_depth" placeholder="Dalam"
                                                                            step="0.01" min="0"
                                                                            value="{{ old('udv_depth', $laporan->udv_depth ?? '') }}">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Muatan (GRT)</td>
                                                                    <td><input class="form-control" name="udv_tonnage"
                                                                            placeholder="GRT"
                                                                            value="{{ old('udv_tonnage', $laporan->udv_tonnage ?? '') }}"
                                                                            readonly></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Ukuran Geometri Vesel (UGV) -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-black">
                                                    <h6 class="mb-0 text-black">Ukuran Geometri Vesel (UGV)</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#ugvGuideModal"
                                                                style="color: #007bff; text-decoration: underline;">Panduan
                                                                Ukuran UGV</a>
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold" style="width: 350px;">A(m) <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control ugv-input"
                                                                            name="ugv_a" placeholder="Ukuran A"
                                                                            value="{{ old('ugv_a', $laporan->ugv_a ?? '') }}"
                                                                            step="0.01" min="0"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">B(m) <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control ugv-input"
                                                                            name="ugv_b" placeholder="Ukuran B"
                                                                            value="{{ old('ugv_b', $laporan->ugv_b ?? '') }}"
                                                                            step="0.01" min="0"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">C(m) <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control ugv-input"
                                                                            name="ugv_c" placeholder="Ukuran C"
                                                                            value="{{ old('ugv_c', $laporan->ugv_c ?? '') }}"
                                                                            step="0.01" min="0"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">D(m) <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control ugv-input"
                                                                            name="ugv_d" placeholder="Ukuran D"
                                                                            value="{{ old('ugv_d', $laporan->ugv_d ?? '') }}"
                                                                            step="0.01" min="0"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">E(m) <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control ugv-input"
                                                                            name="ugv_e" placeholder="Ukuran E"
                                                                            value="{{ old('ugv_e', $laporan->ugv_e ?? '') }}"
                                                                            step="0.01" min="0"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">F(m) <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control ugv-input"
                                                                            name="ugv_f" placeholder="Ukuran F"
                                                                            value="{{ old('ugv_f', $laporan->ugv_f ?? '') }}"
                                                                            step="0.01" min="0"></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Gambar Vesel -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-black">
                                                    <h6 class="mb-0 text-black">Gambar Vesel</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Keseluruhan<span
                                                                            class="text-danger">*</span></td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            name="vessel_picture_overall_path"
                                                                            accept="image/*">
                                                                        @if ($laporan && $laporan->vessel_picture_overall_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_overall_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->vessel_picture_overall_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Sisi Kiri<span
                                                                            class="text-danger">*</span></td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            name="vessel_picture_left_path"
                                                                            accept="image/*">
                                                                        @if ($laporan && $laporan->vessel_picture_left_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_left_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->vessel_picture_left_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold" style="width: 350px;">Gambar Sisi
                                                                        Kanan</td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            name="vessel_picture_right_path"
                                                                            accept="image/*">
                                                                        @if ($laporan && $laporan->vessel_picture_right_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_right_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->vessel_picture_right_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Hadapan</td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            name="vessel_picture_front_path"
                                                                            accept="image/*">
                                                                        @if ($laporan && $laporan->vessel_picture_front_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_front_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->vessel_picture_front_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Belakang</td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            name="vessel_picture_back_path"
                                                                            accept="image/*">
                                                                        @if ($laporan && $laporan->vessel_picture_back_path)
                                                                            @php $ext = pathinfo($laporan->vessel_picture_back_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->vessel_picture_back_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>

                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" id="toPemeriksaBtn">
                                                    <i class="fa fa-arrow-left me-1"></i> Kembali
                                                </button>
                                                <button type="button" class="btn btn-primary" onclick="submitDraft()">
                                                    <i class="fa fa-save me-1"></i> Simpan
                                                </button>
                                                <button type="button" class="btn btn-dark" id="toEnjinBtn">
                                                    Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Maklumat Enjin Tab -->
                                        <div class="tab-pane fade" id="enjin" role="tabpanel"
                                            aria-labelledby="enjin-tab">
                                            <!-- Maklumat Enjin -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-black">
                                                    <h6 class="mb-0 text-black">Maklumat Enjin</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold" style="width: 350px;">Jenama <span
                                                                            class="text-danger">*</span></td>
                                                                    <td>
                                                                        <select name="engine_brand" class="form-control">
                                                                            <option value=""
                                                                                {{ old('engine_brand', $laporan->engine_brand ?? '') == '' ? 'selected' : '' }}>
                                                                                Sila pilih</option>
                                                                            <option value="Cummins"
                                                                                {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Cummins' ? 'selected' : '' }}>
                                                                                Cummins</option>
                                                                            <option value="Nissan"
                                                                                {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Nissan' ? 'selected' : '' }}>
                                                                                Nissan</option>
                                                                            <option value="Hino"
                                                                                {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Hino' ? 'selected' : '' }}>
                                                                                Hino</option>
                                                                            <option value="Mitsubishi"
                                                                                {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Mitsubishi' ? 'selected' : '' }}>
                                                                                Mitsubishi</option>
                                                                            <option value="Meichai"
                                                                                {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Meichai' ? 'selected' : '' }}>
                                                                                Meichai</option>
                                                                            <option value="Yanmar"
                                                                                {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Yanmar' ? 'selected' : '' }}>
                                                                                Yanmar</option>
                                                                            <option value="Honda"
                                                                                {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Honda' ? 'selected' : '' }}>
                                                                                Honda</option>
                                                                            <option value="Yamaha"
                                                                                {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Yamaha' ? 'selected' : '' }}>
                                                                                Yamaha</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Model <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control" name="engine_model"
                                                                            placeholder="Model"
                                                                            value="{{ old('engine_model', $laporan->engine_model ?? '') }}">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Kuasa Kuda <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control" name="horsepower"
                                                                            placeholder="Kuasa Kuda"
                                                                            value="{{ old('horsepower', $laporan->horsepower ?? '') }}">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">No. Enjin <span
                                                                            class="text-danger">*</span></td>
                                                                    <td><input class="form-control" name="engine_no"
                                                                            placeholder="No. Enjin"
                                                                            value="{{ old('engine_no', $laporan->engine_no ?? '') }}">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Turbo <span
                                                                            class="text-danger">*</span></td>
                                                                    <td>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="has_turbo" value="1"
                                                                                id="turbo_ada"
                                                                                {{ old('has_turbo', $laporan->has_turbo ?? '') == '1' ? 'checked' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="turbo_ada">Ada</label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="has_turbo" value="0"
                                                                                id="turbo_tiada"
                                                                                {{ old('has_turbo', $laporan->has_turbo ?? '') == '0' ? 'checked' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="turbo_tiada">Tiada</label>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Keadaan Enjin <span
                                                                            class="text-danger">*</span></td>
                                                                    <td>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="is_brand_new" value="1"
                                                                                {{ old('is_brand_new', $laporan->is_brand_new ?? '') == '1' ? 'checked' : '' }}>
                                                                            <label class="form-check-label">Baru</label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="is_brand_new" value="0"
                                                                                {{ old('is_brand_new', $laporan->is_brand_new ?? '') == '0' ? 'checked' : '' }}>
                                                                            <label
                                                                                class="form-check-label">Terpakai</label>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Penandaan Enjin Vesel (PEV) <span
                                                                            class="text-danger">*</span></td>
                                                                    <td>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="engine_pev" value="1"
                                                                                id="pev_ada"
                                                                                {{ old('engine_pev', $laporan->engine_pev ?? '') == '1' ? 'checked' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="pev_ada">Ada</label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="engine_pev" value="0"
                                                                                id="pev_tiada"
                                                                                {{ old('engine_pev', $laporan->engine_pev ?? '') == '0' ? 'checked' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="pev_tiada">Tiada</label>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">No. PEV</td>
                                                                    <td><input class="form-control" id="engine_pev_no"
                                                                            name="engine_pev_no" placeholder="No. PEV"
                                                                            value="{{ old('engine_pev_no', $laporan->engine_pev_no ?? '') }}">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Tangki Minyak <span
                                                                            class="text-danger">*</span></td>
                                                                    <td>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="input-group">
                                                                                    <input class="form-control"
                                                                                        name="fueltank_unit"
                                                                                        placeholder="Masukkan nilai"
                                                                                        value="{{ old('fueltank_unit', $laporan->fueltank_unit ?? '') }}">
                                                                                    <span
                                                                                        class="input-group-text">Unit</span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="input-group">
                                                                                    <input class="form-control"
                                                                                        name="fueltank_capacity"
                                                                                        placeholder="Masukkan nilai"
                                                                                        value="{{ old('fueltank_capacity', $laporan->fueltank_capacity ?? '') }}">
                                                                                    <span
                                                                                        class="input-group-text">Liter</span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Generator <span
                                                                            class="text-danger">*</span></td>
                                                                    <td>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="input-group">
                                                                                    <input class="form-control"
                                                                                        name="generator_hp"
                                                                                        placeholder="Masukkan nilai"
                                                                                        value="{{ old('generator_hp', $laporan->generator_hp ?? '') }}">
                                                                                    <span
                                                                                        class="input-group-text">k.k</span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="input-group">
                                                                                    <input class="form-control"
                                                                                        name="generator_power"
                                                                                        placeholder="Masukkan nilai"
                                                                                        value="{{ old('generator_power', $laporan->generator_power ?? '') }}">
                                                                                    <span
                                                                                        class="input-group-text">kW</span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Gambar Enjin -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-light text-black">
                                                    <h6 class="mb-0 text-black">Gambar Enjin</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold" style="width: 350px;">Gambar
                                                                        Enjin<span class="text-danger">*</span></td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            name="engine_pic_path" accept="image/*">
                                                                        @if ($laporan && $laporan->engine_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->engine_pic_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar No. Enjin<span
                                                                            class="text-danger">*</span></td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            name="engine_no_pic_path" accept="image/*">
                                                                        @if ($laporan && $laporan->engine_no_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->engine_no_pic_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Penanda Enjin Vesel (PEV)
                                                                    </td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            id="engine_pev_no_pic_path"
                                                                            name="engine_pev_no_pic_path"
                                                                            accept="image/*">
                                                                        @if ($laporan && $laporan->engine_pev_no_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->engine_pev_no_pic_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Turbo</td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            id="engine_turbo_pic_path"
                                                                            name="engine_turbo_pic_path" accept="image/*">
                                                                        @if ($laporan && $laporan->engine_turbo_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->engine_turbo_pic_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Gambar Generator</td>
                                                                    <td>
                                                                        <input type="file" class="form-control"
                                                                            name="engine_generator_pic_path"
                                                                            accept="image/*">
                                                                        @if ($laporan && $laporan->engine_generator_pic_path)
                                                                            @php $ext = pathinfo($laporan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                                                                            <button type="button"
                                                                                class="btn btn-link ms-2 p-0"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#filePreviewModal"
                                                                                data-url="{{ asset('storage/' . $laporan->engine_generator_pic_path) }}"
                                                                                data-ext="{{ $ext }}">Lihat
                                                                                Fail</button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>

                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" id="toEnjinBackBtn">
                                                    <i class="fa fa-arrow-left me-1"></i> Kembali
                                                </button>
                                                <button type="button" class="btn btn-primary" onclick="submitDraft()">
                                                    <i class="fa fa-save me-1"></i> Simpan
                                                </button>
                                                <button type="button" class="btn btn-dark" id="toPerakuanBtn">
                                                    Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Perakuan Tab -->
                                        <div class="tab-pane fade" id="perakuan" role="tabpanel"
                                            aria-labelledby="perakuan-tab">
                                            <div class="card-body">
                                                <!-- Ulasan -->
                                                <div class="mb-3 mt-3" id="ulasanDiv">
                                                    <label for="ulasan" class="form-label fw-bold">Ulasan <span
                                                            class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="ulasan" name="remarks" rows="4" placeholder="Sila berikan ulasan">{{ old('remarks', $log->remarks ?? '') }}</textarea>
                                                </div>
                                                <!-- Confirmation Checkbox -->
                                                <div class="mb-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="confirmation_flag" id="confirmation_flag"
                                                            value="1"
                                                            {{ old('confirmation_flag', $log->confirmation_flag ?? '') == '1' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="confirmation_flag">
                                                            Disahkan maklumat adalah seperti pemeriksaan dijalankan <span
                                                                class="text-danger">*</span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <hr>
                                                <br>

                                                <!-- Action Buttons -->
                                                <div class="d-flex justify-content-end gap-2 mt-4">
                                                    <button type="button" class="btn btn-dark" id="toEnjinBackBtn">
                                                        <i class="fa fa-arrow-left me-1"></i> Kembali
                                                    </button>
                                                    <button type="button" class="btn btn-primary"
                                                        onclick="submitDraft()">
                                                        <i class="fa fa-save me-1"></i> Simpan
                                                    </button>
                                                    <button type="button" class="btn btn-success"
                                                        onclick="submitFinal()">
                                                        <i class="fa fa-paper-plane me-1"></i> Hantar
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
                            style="min-height:500px; display:flex; align-items:center; justify-content:center;"></div>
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

            <!-- UGV Guide Modal -->
            <div class="modal fade" id="ugvGuideModal" tabindex="-1" aria-labelledby="ugvGuideModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
                    <div class="modal-content" style="border: none; box-shadow: none;">
                        <div class="modal-header" style="border: none; background: #f8f9fa;">
                            <h5 class="modal-title" id="ugvGuideModalLabel">Panduan Ukuran UGV</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body p-0" id="ugvGuideModalBody"
                            style="height: calc(100vh - 120px); background: #f8f9fa;">
                            <div class="text-center d-flex align-items-center justify-content-center"
                                style="height: 100%;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2 ms-2">Memuatkan panduan...</p>
                            </div>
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
                            <p class="mb-3">Sila lengkapkan semua maklumat yang diperlukan sebelum menghantar laporan:
                            </p>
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
        </div>
    </div>
@endsection
@push('styles')
    <style>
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

        /* Readonly field styling */
        input[readonly] {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #6c757d;
            cursor: not-allowed;
        }
    </style>
@endpush
@push('scripts')
    <script>
        // Form validation function
        function validateForm() {
            const errors = [];
            const fieldMappings = {
                // Maklumat Pemeriksa
                'date_meeting': 'Tarikh',
                'time_meeting': 'Masa',
                'location': 'Tempat',
                'base': 'Pangkalan',

                // Maklumat Vesel - UDV
                'udv_length': 'Panjang (m)',
                'udv_width': 'Lebar (m)',
                'udv_depth': 'Dalam (m)',

                // Maklumat Vesel - UGV
                'ugv_a': 'A(m)',
                'ugv_b': 'B(m)',
                'ugv_c': 'C(m)',
                'ugv_d': 'D(m)',
                'ugv_e': 'E(m)',
                'ugv_f': 'F(m)',

                // Maklumat Vesel - Gambar
                'vessel_picture_overall_path': 'Gambar Keseluruhan',
                'vessel_picture_left_path': 'Gambar Sisi Kiri',

                // Maklumat Enjin
                'engine_brand': 'Jenama',
                'engine_model': 'Model',
                'horsepower': 'Kuasa Kuda',
                'engine_no': 'No. Enjin',
                'has_turbo': 'Turbo',
                'is_brand_new': 'Keadaan Enjin',
                'engine_pev': 'Penandaan Enjin Vesel (PEV)',
                'fueltank_unit': 'Tangki Minyak - Unit',
                'fueltank_capacity': 'Tangki Minyak - Liter',
                'generator_hp': 'Generator - k.k',
                'generator_power': 'Generator - kW',
                'engine_pic_path': 'Gambar Enjin',
                'engine_no_pic_path': 'Gambar No. Enjin',

                // Perakuan
                'remarks': 'Ulasan',
                'confirmation_flag': 'Pengesahan'
            };

            Object.keys(fieldMappings).forEach(fieldName => {
                if (fieldName === 'confirmation_flag') {
                    const checkbox = document.querySelector(`input[name="${fieldName}"]`);
                    if (!checkbox || !checkbox.checked) {
                        errors.push(fieldMappings[fieldName]);
                    }
                } else if (fieldName.startsWith('vessel_picture_') || (fieldName.startsWith('engine_') && fieldName
                        .endsWith('_path') && fieldName !== 'engine_pev_no_pic_path' && fieldName !==
                        'engine_turbo_pic_path' && fieldName !== 'engine_generator_pic_path')) {
                    const fileInput = document.querySelector(`input[name="${fieldName}"]`);
                    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                        errors.push(fieldMappings[fieldName]);
                    }
                } else if (fieldName !== 'engine_pev_no' && fieldName !== 'engine_pev_no_pic_path' && fieldName !==
                    'engine_turbo_pic_path' && fieldName !== 'engine_generator_pic_path') {
                    const input = document.querySelector(
                        `input[name="${fieldName}"], select[name="${fieldName}"], textarea[name="${fieldName}"]`
                        );
                    if (!input || !input.value || input.value.trim() === '') {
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

        // Form submission logic
        function submitDraft() {
            const errors = validateForm();
            if (errors.length > 0) {
                showValidationModal(errors);
                return;
            }

            const form = document.getElementById('laporanForm');
            form.action = "{{ route('ppv-ab-tt.100-vessel-construction-report.save', $application->id) }}";
            form.submit();
        }

        function submitFinal() {
            const errors = validateForm();
            if (errors.length > 0) {
                showValidationModal(errors);
                return;
            }

            const form = document.getElementById('laporanForm');
            form.action = "{{ route('ppv-ab-tt.100-vessel-construction-report.submit', $application->id) }}";
            form.submit();
        }

        // Enable/disable fields logic (PEV, Turbo)
        document.addEventListener('DOMContentLoaded', function() {
            // Tab navigation
            const toVeselBtn = document.getElementById('toVeselBtn');
            const toPemeriksaBtn = document.getElementById('toPemeriksaBtn');
            const toEnjinBtn = document.getElementById('toEnjinBtn');
            const toPerakuanBtn = document.getElementById('toPerakuanBtn');
            const toEnjinBackBtn = document.getElementById('toEnjinBackBtn');

            if (toVeselBtn && toPemeriksaBtn && toEnjinBtn && toPerakuanBtn && toEnjinBackBtn) {
                toVeselBtn.addEventListener('click', function() {
                    var veselTab = new bootstrap.Tab(document.querySelector('#vesel-tab'));
                    veselTab.show();
                });
                toPemeriksaBtn.addEventListener('click', function() {
                    var pemeriksaTab = new bootstrap.Tab(document.querySelector('#pemeriksa-tab'));
                    pemeriksaTab.show();
                });
                toEnjinBtn.addEventListener('click', function() {
                    var enjinTab = new bootstrap.Tab(document.querySelector('#enjin-tab'));
                    enjinTab.show();
                });
                toPerakuanBtn.addEventListener('click', function() {
                    var perakuanTab = new bootstrap.Tab(document.querySelector('#perakuan-tab'));
                    perakuanTab.show();
                });
                toEnjinBackBtn.addEventListener('click', function() {
                    var enjinTab = new bootstrap.Tab(document.querySelector('#enjin-tab'));
                    enjinTab.show();
                });
            }

            // Tab unlocking functionality
            const tabContainer = document.getElementById('laporanTab');
            const tabLinks = tabContainer.querySelectorAll('.nav-link');

            // Listen for tab changes
            tabContainer.addEventListener('shown.bs.tab', function(event) {
                const activeTabId = event.target.getAttribute('data-bs-target');

                // Check if the Perakuan tab is now active
                if (activeTabId === '#perakuan') {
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

            function togglePEVNo() {
                var isPEVAda = document.getElementById('pev_ada').checked;
                document.getElementById('engine_pev_no').disabled = !isPEVAda;
                document.getElementById('engine_pev_no_pic_path').disabled = !isPEVAda;
                if (!isPEVAda) {
                    document.getElementById('engine_pev_no').value = "";
                    document.getElementById('engine_pev_no_pic_path').value = "";
                }

                var isTurboAda = document.getElementById('turbo_ada').checked;
                document.getElementById('engine_turbo_pic_path').disabled = !isTurboAda;
                if (!isTurboAda) {
                    document.getElementById('engine_turbo_pic_path').value = "";
                }
            }

            togglePEVNo();
            document.getElementById('pev_ada').addEventListener('change', togglePEVNo);
            document.getElementById('pev_tiada').addEventListener('change', togglePEVNo);
            document.getElementById('turbo_ada').addEventListener('change', togglePEVNo);
            document.getElementById('turbo_tiada').addEventListener('change', togglePEVNo);

            // Automatic tonnage calculation
            const lengthInput = document.querySelector('input[name="udv_length"]');
            const widthInput = document.querySelector('input[name="udv_width"]');
            const depthInput = document.querySelector('input[name="udv_depth"]');
            const tonnageInput = document.querySelector('input[name="udv_tonnage"]');

            function calculateTonnage() {
                const length = parseFloat(lengthInput.value) || 0;
                const width = parseFloat(widthInput.value) || 0;
                const depth = parseFloat(depthInput.value) || 0;

                // Volume calculation
                const volume = length * width * depth * 0.8;

                // Tonnage calculation
                const tonnage = volume / 2.83;

                tonnageInput.value = tonnage.toFixed(2);
            }

            lengthInput.addEventListener('input', calculateTonnage);
            widthInput.addEventListener('input', calculateTonnage);
            depthInput.addEventListener('input', calculateTonnage);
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
                content =
                    `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
            } else if (ext === 'pdf') {
                content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
            } else {
                content = `<a href="${url}" target="_blank">Muat turun fail</a>`;
            }
            filePreviewModalBody.innerHTML = content;
        });

        filePreviewModal.addEventListener('hidden.bs.modal', function() {
            filePreviewModalBody.innerHTML = '';
        });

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



        // Reset UGV modal content when closed
        ugvGuideModal.addEventListener('hidden.bs.modal', function() {
            ugvGuideModalBody.innerHTML = `
        <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 ms-2">Memuatkan panduan...</p>
        </div>
    `;
        });

        // UGV Input validation for two decimal places
        document.addEventListener('DOMContentLoaded', function() {
            const ugvInputs = document.querySelectorAll('.ugv-input');

            ugvInputs.forEach(input => {
                input.addEventListener('input', function() {
                    let value = this.value;

                    // Remove any non-numeric characters except decimal point
                    value = value.replace(/[^0-9.]/g, '');

                    // Ensure only one decimal point
                    const parts = value.split('.');
                    if (parts.length > 2) {
                        value = parts[0] + '.' + parts.slice(1).join('');
                    }

                    // Limit to two decimal places
                    if (parts.length === 2 && parts[1].length > 2) {
                        value = parts[0] + '.' + parts[1].substring(0, 2);
                    }

                    this.value = value;
                });

                input.addEventListener('blur', function() {
                    let value = parseFloat(this.value);
                    if (!isNaN(value)) {
                        // Round to 2 decimal places
                        this.value = value.toFixed(2);
                    }
                });
            });

            // UDV Input validation for two decimal places
            const udvInputs = document.querySelectorAll('.udv-input');

            udvInputs.forEach(input => {
                input.addEventListener('input', function() {
                    let value = this.value;

                    // Remove any non-numeric characters except decimal point
                    value = value.replace(/[^0-9.]/g, '');

                    // Ensure only one decimal point
                    const parts = value.split('.');
                    if (parts.length > 2) {
                        value = parts[0] + '.' + parts.slice(1).join('');
                    }

                    // Limit to two decimal places
                    if (parts.length === 2 && parts[1].length > 2) {
                        value = parts[0] + '.' + parts[1].substring(0, 2);
                    }

                    this.value = value;
                });

                input.addEventListener('blur', function() {
                    let value = parseFloat(this.value);
                    if (!isNaN(value)) {
                        // Round to 2 decimal places
                        this.value = value.toFixed(2);
                    }
                });
            });
        });
    </script>
@endpush
