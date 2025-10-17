@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Laporan Akhir Pembinaan Vesel MPPI</h3>
                        <small>Permohonan Vesel MPPI (Bina Baru Dalam Negara) - P(KEJ)</small>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>
            @php
                $today = \Carbon\Carbon::now()->toDateString();
            @endphp

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary">
                <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 applicant-info-item">
                        <p class="info-label">Nama Pemohon/ Syarikat:</p>
                        <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                    </div>
                    <div class="col-md-6 applicant-info-item">
                        <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                        <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                    </div>
                    <div class="col-md-6 applicant-info-item">
                        <p class="info-label">Vesel:</p>
                        <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                    </div>
                    <div class="col-md-6 applicant-info-item">
                        <p class="info-label">No Perolehan:</p>
                        <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                    </div>
                    <div class="col-md-6 applicant-info-item">
                        <p class="info-label">Zon Tangkapan:</p>
                        <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Laporan Card -->
        <div class="card mb-4">
            <div class="card-header bg-primary">
                <h4 class="mb-0" style="color:white;">Laporan Akhir Pembinaan Vesel</h4>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs unclickable-tabs" id="laporanTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pemeriksa-tab" data-bs-toggle="tab" data-bs-target="#pemeriksa" type="button" role="tab" tabindex="-1">Maklumat Pemeriksa</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="vesel-tab" data-bs-toggle="tab" data-bs-target="#vesel" type="button" role="tab" tabindex="-1">Maklumat Vesel</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="enjin-tab" data-bs-toggle="tab" data-bs-target="#enjin" type="button" role="tab" tabindex="-1">Maklumat Enjin</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="perakuan-tab" data-bs-toggle="tab" data-bs-target="#perakuan" type="button" role="tab" tabindex="-1">Perakuan</button>
                    </li>
                </ul>
                <form id="laporanForm" method="POST" action="{{ route('mppi-vessel-application-bdn.100-vessel-construction-report.submit', $application->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="tab-content mt-3" id="laporanTabContent">
                        <!-- Maklumat Pemeriksa Tab -->
                        <div class="tab-pane fade show active" id="pemeriksa" role="tabpanel" aria-labelledby="pemeriksa-tab">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold" style="width: 350px;">Tarikh</td>
                                            <td><input type="date" class="form-control" name="date_meeting" value="{{ old('date_meeting', $laporan->date_meeting ?? '') }}" required></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Masa</td>
                                            <td><input type="time" class="form-control" name="time_meeting" value="{{ old('time_meeting', $laporan->time_meeting ?? '') }}" required></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Tempat</td>
                                            <td><input type="text" class="form-control" name="location" placeholder="Lokasi" value="{{ old('location', $laporan->location ?? '') }}" required></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Pangkalan</td>
                                            <td><input type="text" class="form-control" name="base" placeholder="Pangkalan" value="{{ old('base', $laporan->base ?? '') }}" required></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Nama Pegawai Pemeriksa</td>
                                            <td><input type="text" class="form-control" name="officer_incharge" placeholder="Nama Pegawai" value="{{ old('officer_incharge', $laporan->officer_incharge ?? '') }}" required></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Tempat Bertugas</td>
                                            <td><input type="text" class="form-control" name="place_incharge" placeholder="Tempat Pegawai Bertugas" value="{{ old('place_incharge', $laporan->place_incharge ?? '') }}" required></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Jawatan</td>
                                            <td><input type="text" class="form-control" name="officer_position" placeholder="Jawatan Pegawai" value="{{ old('officer_position', $laporan->officer_position ?? '') }}" required></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-primary" id="toVeselBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Maklumat Vesel Tab -->
                        <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                            <!-- Ukuran Dimensi Vesel (UDV) -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Ukuran Dimensi Vesel (UDV)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Panjang (m)</td>
                                                    <td><input class="form-control" name="udv_length" placeholder="Panjang" value="{{ old('udv_length', $laporan->udv_length ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Lebar (m)</td>
                                                    <td><input class="form-control" name="udv_width" placeholder="Lebar" value="{{ old('udv_width', $laporan->udv_width ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Dalam (m)</td>
                                                    <td><input class="form-control" name="udv_depth" placeholder="Dalam" value="{{ old('udv_depth', $laporan->udv_depth ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Muatan (GRT)</td>
                                                    <td><input class="form-control" name="udv_tonnage" placeholder="GRT" value="{{ old('udv_tonnage', $laporan->udv_tonnage ?? '') }}" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Ukuran Geometri Vesel (UGV) -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Ukuran Geometri Vesel (UGV)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <!-- <a href="" target="_blank">Panduan Ukuran UGV</a> -->
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">A(m)</td>
                                                    <td><input class="form-control" name="ugv_a" placeholder="Ukuran A" value="{{ old('ugv_a', $laporan->ugv_a ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">B(m)</td>
                                                    <td><input class="form-control" name="ugv_b" placeholder="Ukuran B" value="{{ old('ugv_b', $laporan->ugv_b ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">C(m)</td>
                                                    <td><input class="form-control" name="ugv_c" placeholder="Ukuran C" value="{{ old('ugv_c', $laporan->ugv_c ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">D(m)</td>
                                                    <td><input class="form-control" name="ugv_d" placeholder="Ukuran D" value="{{ old('ugv_d', $laporan->ugv_d ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">E(m)</td>
                                                    <td><input class="form-control" name="ugv_e" placeholder="Ukuran E" value="{{ old('ugv_e', $laporan->ugv_e ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">F(m)</td>
                                                    <td><input class="form-control" name="ugv_f" placeholder="Ukuran F" value="{{ old('ugv_f', $laporan->ugv_f ?? '') }}"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Gambar Vesel -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Gambar Vesel</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                            <tr>
                                                <td class="fw-bold">Gambar Keseluruhan<span class="text-danger">*</span></td>
                                                    <td>
                                                        <input type="file" class="form-control" name="vessel_picture_overall_path" accept="image/*">
                                                        @if($laporan && $laporan->vessel_picture_overall_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_overall_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_overall_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Sisi Kiri<span class="text-danger">*</span></td>
                                                    <td>
                                                        <input type="file" class="form-control" name="vessel_picture_left_path" accept="image/*">
                                                        @if($laporan && $laporan->vessel_picture_left_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_left_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_left_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Gambar Sisi Kanan</td>
                                                    <td>
                                                        <input type="file" class="form-control" name="vessel_picture_right_path" accept="image/*">
                                                        @if($laporan && $laporan->vessel_picture_right_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_right_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_right_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Hadapan</td>
                                                    <td>
                                                        <input type="file" class="form-control" name="vessel_picture_front_path" accept="image/*">
                                                        @if($laporan && $laporan->vessel_picture_front_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_front_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_front_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Belakang</td>
                                                    <td>
                                                        <input type="file" class="form-control" name="vessel_picture_back_path" accept="image/*">
                                                        @if($laporan && $laporan->vessel_picture_back_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_back_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_back_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark btn-primary" id="toPemeriksaBtn">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-primary" id="toEnjinBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Maklumat Enjin Tab -->
                        <div class="tab-pane fade" id="enjin" role="tabpanel" aria-labelledby="enjin-tab">
                            <!-- Maklumat Enjin -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Maklumat Enjin</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Jenama</td>
                                                    <td>
                                                        <select name="engine_brand" class="form-control">
                                                            <option value="" {{ old('engine_brand', $laporan->engine_brand ?? '') == '' ? 'selected' : '' }}>Sila pilih</option>
                                                            <option value="Honda" {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Honda' ? 'selected' : '' }}>Honda</option>
                                                            <option value="Yamaha" {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Yamaha' ? 'selected' : '' }}>Yamaha</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Model</td>
                                                    <td><input class="form-control" name="engine_model" placeholder="Model" value="{{ old('engine_model', $laporan->engine_model ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Kuasa Kuda</td>
                                                    <td><input class="form-control" name="horsepower" placeholder="Kuasa Kuda" value="{{ old('horsepower', $laporan->horsepower ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. Enjin</td>
                                                    <td><input class="form-control" name="engine_no" placeholder="No. Enjin" value="{{ old('engine_no', $laporan->engine_no ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Turbo</td>
                                                    <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="has_turbo" value="1" id="turbo_ada" {{ old('has_turbo', $laporan->has_turbo ?? '') == '1' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="turbo_ada">Ada</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="has_turbo" value="0" id="turbo_tiada" {{ old('has_turbo', $laporan->has_turbo ?? '') == '0' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="turbo_tiada">Tiada</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Keadaan Enjin</td>
                                                    <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="is_brand_new" value="1" {{ old('is_brand_new', $laporan->is_brand_new ?? '') == '1' ? 'checked' : '' }}>
                                                            <label class="form-check-label">Baru</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="is_brand_new" value="0" {{ old('is_brand_new', $laporan->is_brand_new ?? '') == '0' ? 'checked' : '' }}>
                                                            <label class="form-check-label">Terpakai</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Penandaan Enjin Vesel (PEV)</td>
                                                    <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="engine_pev" value="1" id="pev_ada" {{ old('engine_pev', $laporan->engine_pev ?? '') == '1' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="pev_ada">Ada</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="engine_pev" value="0" id="pev_tiada" {{ old('engine_pev', $laporan->engine_pev ?? '') == '0' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="pev_tiada">Tiada</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. PEV</td>
                                                    <td><input class="form-control" id="engine_pev_no" name="engine_pev_no" placeholder="No. PEV" value="{{ old('engine_pev_no', $laporan->engine_pev_no ?? '') }}"></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tangki Minyak</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-6"><input class="form-control" name="fueltank_unit" placeholder="Unit" value="{{ old('fueltank_unit', $laporan->fueltank_unit ?? '') }}"></div>
                                                            <div class="col-md-6"><input class="form-control" name="fueltank_capacity" placeholder="Liter" value="{{ old('fueltank_capacity', $laporan->fueltank_capacity ?? '') }}"></div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Generator</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-6"><input class="form-control" name="generator_hp" placeholder="k.k" value="{{ old('generator_hp', $laporan->generator_hp ?? '') }}"></div>
                                                            <div class="col-md-6"><input class="form-control" name="generator_power" placeholder="kW" value="{{ old('generator_power', $laporan->generator_power ?? '') }}"></div>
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
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Gambar Enjin</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Gambar Enjin<span class="text-danger">*</span></td>
                                                    <td>
                                                        <input type="file" class="form-control" name="engine_pic_path" accept="image/*">
                                                        @if($laporan && $laporan->engine_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar No. Enjin<span class="text-danger">*</span></td>
                                                    <td>
                                                        <input type="file" class="form-control" name="engine_no_pic_path" accept="image/*">
                                                        @if($laporan && $laporan->engine_no_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Penanda Enjin Vesel (PEV)</td>
                                                    <td>
                                                        <input type="file" class="form-control" id="engine_pev_no_pic_path" name="engine_pev_no_pic_path" accept="image/*">
                                                        @if($laporan && $laporan->engine_pev_no_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_pev_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Turbo</td>
                                                    <td>
                                                        <input type="file" class="form-control" id="engine_turbo_pic_path" name="engine_turbo_pic_path" accept="image/*">
                                                        @if($laporan && $laporan->engine_turbo_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_turbo_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Generator</td>
                                                    <td>
                                                        <input type="file" class="form-control" name="engine_generator_pic_path" accept="image/*">
                                                        @if($laporan && $laporan->engine_generator_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_generator_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark btn-primary" id="toEnjinBackBtn">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-primary" id="toPerakuanBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Perakuan Tab -->
                        <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
                            <div class="card-body">
                                <!-- Ulasan -->
                                <div class="mb-3 mt-3" id="ulasanDiv">
                                    <label for="ulasan" class="form-label fw-bold">Ulasan</label>
                                    <textarea class="form-control" id="ulasan" name="remarks" rows="4" placeholder="Sila berikan ulasan">{{ old('remarks', $log->remarks ?? '') }}</textarea>
                                </div>
                                <!-- Confirmation Checkbox -->
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="confirmation_flag" id="confirmation_flag" value="1" {{ old('confirmation_flag', $log->confirmation_flag ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="confirmation_flag">
                                            Disahkan maklumat adalah seperti pemeriksaan dijalankan
                                        </label>
                                    </div>
                                </div>
                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark btn-primary" id="toEnjinBackBtn">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="submitFinal()">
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
</style>
@endpush
@push('scripts')
<script>
// Form submission logic
function submitDraft() {
    const form = document.getElementById('laporanForm');
    form.action = "{{ route('mppi-vessel-application-bdn.100-vessel-construction-report.save', $application->id) }}";
    form.submit();
}

function submitFinal() {
    console.log('submitFinal function called!');
    const form = document.getElementById('laporanForm');
    console.log('Form action before:', form.action);
    form.action = "{{ route('mppi-vessel-application-bdn.100-vessel-construction-report.submit', $application->id) }}";
    console.log('Form action after:', form.action);
    form.submit();
}

// Enable/disable fields logic (PEV, Turbo)
document.addEventListener('DOMContentLoaded', function () {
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

filePreviewModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const url = button.getAttribute('data-url');
    const ext = (button.getAttribute('data-ext') || '').toLowerCase();
    let content = '';
    
    if(['jpg','jpeg','png','gif','bmp','webp'].includes(ext)) {
        content = `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
    } else if(ext === 'pdf') {
        content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
    } else {
        content = `<a href="${url}" target="_blank">Muat turun fail</a>`;
    }
    filePreviewModalBody.innerHTML = content;
});

filePreviewModal.addEventListener('hidden.bs.modal', function () {
    filePreviewModalBody.innerHTML = '';
});
</script>
@endpush
