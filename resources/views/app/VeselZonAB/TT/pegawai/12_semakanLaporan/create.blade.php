@extends('layouts.app')

@push('styles')
<style>
    .card-header.bg-primary, .bg-primary {
        background: #0984f4 !important;
    }
    .text-white {
        color: #fff!important;
    }
    .sticky-header {
        position: sticky;
        top: 0;
        z-index: 99;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">

            <!-- Static Pemohon Detail -->
            <div class="card mb-4 sticky-header">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Laporan 100% Pembinaan Vesel</h3>
                </div>
                <div class="card-body pb-2 pt-2">
                    <div class="row">
                        <div class="col-md-3">
                            <b>Nama Pemohon:</b><br>
                            <input class="form-control" id="nama" type="text" value="{{ $applications->user->name ?? 'Autofilled' }}" disabled>
                        </div>
                        <div class="col-md-3">
                            <b>No KP:</b><br>
                            <input class="form-control" id="no_ic" type="text" value="{{ $applications->user->username ?? 'Autofilled' }}" disabled>
                        </div>
                        <div class="col-md-3">
                            <b>No Telefon:</b><br>
                            <input class="form-control" id="no_telefon" type="text" value="{{ $applications->user->mobile_contact_number ?? 'Autofilled' }}" disabled>
                        </div>
                        <div class="col-md-3">
                            <b>Alamat:</b><br>
                            <textarea class="form-control" id="address1" rows="1" disabled>{{ $applications->user->address1 ?? 'Autofilled' }}</textarea>
                            <textarea class="form-control" id="address2" rows="1" disabled>{{ $applications->user->address2 ?? '' }}</textarea>
                            <textarea class="form-control" id="address3" rows="1" disabled>{{ $applications->user->postcode ?? '' }}, {{ $application->user->district ?? ''}}, {{ $application->user->state ?? ''}}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form Card -->
            <div class="card mb-4">
                <div class="card-body" style="margin-left:10px; margin-right:10px;">

                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs mb-3" id="mainTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-pemeriksa" data-bs-toggle="tab" data-bs-target="#pane-pemeriksa" type="button" role="tab">Maklumat Pemeriksa</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-vesel" data-bs-toggle="tab" data-bs-target="#pane-vesel" type="button" role="tab">Maklumat Vesel</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-perakuan" data-bs-toggle="tab" data-bs-target="#pane-perakuan" type="button" role="tab">Perakuan</button>
                        </li>
                    </ul>

                        <form action="{{ route('vessel-application-veselzonab-tt.review-doc.submit', $applications->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="tab-content" id="mainTabContent">
                            <!-- Tab 1: Maklumat Pemeriksa -->
                            <div class="tab-pane fade show active" id="pane-pemeriksa" role="tabpanel">
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Butiran Pemeriksa</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="row mb-2">
                                            <div class="col-md-6 mb-2">
                                                <label>Tarikh</label>
                                                <input type="date" class="form-control" name="date_meeting" value="{{ $laporan->date_meeting ?? 'Autofilled' }}" disabled>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label>Masa</label>
                                                <input type="time" class="form-control" name="time_meeting" value="{{ isset($laporan) && $laporan->time_meeting ? \Carbon\Carbon::parse($laporan->time_meeting)->format('H:i') : '' }}" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-6 mb-2">
                                                <label>Lokasi</label>
                                                <input type="text" class="form-control" name="location" placeholder="Lokasi" value="{{ $laporan->location ?? 'Autofilled' }}" disabled>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label>Pangkalan</label>
                                                <input type="text" class="form-control" name="base" placeholder="Pangkalan" value="{{ $laporan->base ?? 'Autofilled' }}" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-6 mb-2">
                                                <label>Pegawai</label>
                                                <input type="text" class="form-control" name="officer_incharge" placeholder="Pegawai" value="{{ $laporan->officer_incharge ?? 'Autofilled' }}" disabled>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label>Tempat Bertugas</label>
                                                <input type="text" class="form-control" name="place_incharge" placeholder="Tempat Pegawai Bertugas" value="{{ $laporan->place_incharge ?? 'Autofilled' }}" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary" onclick="nextTab('pane-vesel')">Seterusnya</button>
                                </div>
                            </div>

                            <!-- Tab 2: Maklumat Vesel -->
                            <div class="tab-pane fade" id="pane-vesel" role="tabpanel">
                                <div class="mb-3">
                                    <b>Laporan <i>Ship Surveyor</i></b>
                                    &emsp; <a href="#" class="text-primary">Dokumen Laporan <i>Ship Surveyor</i></a>
                                </div>
                                <ul class="nav nav-tabs mb-3" id="subTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="sub-tab-vesel" data-bs-toggle="tab" data-bs-target="#sub-pane-vesel" type="button" role="tab">Vesel</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="sub-tab-enjin" data-bs-toggle="tab" data-bs-target="#sub-pane-enjin" type="button" role="tab">Enjin</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="sub-tab-gambar" data-bs-toggle="tab" data-bs-target="#sub-pane-gambar" type="button" role="tab">Gambar</button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="subTabContent">

                                    {{-- SUB: Vesel --}}
                                    <div class="tab-pane fade show active" id="sub-pane-vesel" role="tabpanel">
                                        <div class="card mb-3">
                                            <div class="card-header bg-primary text-white">Ukuran Dimensi Vesel (UDV)</div>
                                            <div class="card-body" style="background: #f6f8fa;">
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Panjang (m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" name="udv_length" value="{{ $laporan->udv_length ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Lebar (m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" name="udv_width" value="{{ $laporan->udv_width ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Dalam (m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" name="udv_depth" value="{{ $laporan->udv_depth ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Tanan (GRT)</label></div>
                                                    <div class="col-md-9"><input class="form-control" name="udv_tonnage" value="{{ $laporan->udv_tonnage ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                            </div>
                                            <a href="{{ route('vessel-application-veselzonab-tt.100-vessel-construction-report.view.pdf', ['file' => 'UGV.pdf']) }}" target="_blank">Panduan Ukuran UGV</a>
                                            <div class="card-header bg-primary text-white">Ukuran Geometri Vesel (UGV)</div>
                                                <div class="card-body" style="background: #f6f8fa;">
                                                    <div class="row mb-2">
                                                        <div class="col-md-3"><label>A(m)</label></div>
                                                        <div class="col-md-9"><input class="form-control" name="ugv_a" value="{{ $laporan->ugv_a ?? 'Autofilled' }}" disabled></div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-3"><label>B(m)</label></div>
                                                        <div class="col-md-9"><input class="form-control" name="ugv_b" value="{{ $laporan->ugv_b ?? 'Autofilled' }}" disabled></div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-3"><label>C(m)</label></div>
                                                        <div class="col-md-9"><input class="form-control" name="ugv_c" value="{{ $laporan->ugv_c ?? 'Autofilled' }}" disabled></div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-3"><label>D(m)</label></div>
                                                        <div class="col-md-9"><input class="form-control" name="ugv_d" value="{{ $laporan->ugv_d ?? 'Autofilled' }}" disabled></div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-3"><label>E(m)</label></div>
                                                        <div class="col-md-9"><input class="form-control" name="ugv_e" value="{{ $laporan->ugv_e ?? 'Autofilled' }}" disabled></div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-3"><label>F(m)</label></div>
                                                        <div class="col-md-9"><input class="form-control" name="ugv_f" value="{{ $laporan->ugv_f ?? 'Autofilled' }}" disabled></div>
                                                    </div>
                                                </div>    
                                            </div>
                                            <div class="card-header bg-primary text-white">Dokumen <i>General Arragement</i> (GA)</div>
                                                <div class="card-body" style="background: #f6f8fa;">
                                                    <div class="row mb-2">
                                                        <div class="col-md-3"><label>Dokumen</label></div>
                                                        <div class="col-md-9"><input class="form-control" name="GA_no" value="{{ $laporan->GA_no ?? 'Autofilled' }}" disabled></div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-3"><label>Tarikh GA</label></div>
                                                        <div class="col-md-9">
                                                            <input type="date" class="form-control" id="meeting_date" name="GA_date" value="{{ $laporan->GA_date ?? 'Autofilled' }}" disabled>
                                                        </div>
                                                    </div>
                                                </div>    
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-primary" onclick="prevTab('pane-pemeriksa')">Sebelumnya</button>
                                            <button type="button" class="btn btn-primary" onclick="nextTab('pane-perakuan')">Seterusnya</button>
                                        </div>
                                    </div>

                                    {{-- SUB: Enjin --}}
                                    <div class="tab-pane fade" id="sub-pane-enjin" role="tabpanel">
                                        <div class="card mb-3">
                                            <div class="card-header bg-primary text-white">Butiran Enjin</div>
                                            <div class="card-body" style="background: #f6f8fa;">
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Jenama</label></div>
                                                    <div class="col-md-9"><input class="form-control" name="engine_brand" value="{{ $laporan->engine_brand ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Model</label></div>
                                                    <div class="col-md-9"><input class="form-control" name="engine_model" value="{{ $laporan->engine_model ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Kuasa Kuda</label></div>
                                                    <div class="col-md-9"><input class="form-control" name="horsepower" value="{{ $laporan->horsepower ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>No. Enjin</label></div>
                                                    <div class="col-md-9"><input class="form-control" name="engine_no" value="{{ $laporan->engine_no ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Turbo</label></div>
                                                    <div class="col-md-9">
                                                        <label>
                                                            <input type="radio" name="has_turbo" value="1" id="turbo_ada"
                                                                {{ (isset($laporan) && $laporan->has_turbo == 1) ? 'checked' : '' }}>
                                                            Ada
                                                        </label>
                                                        <label style="margin-left:15px">
                                                            <input type="radio" name="has_turbo" value="0" id="turbo_tiada"
                                                                {{ (isset($laporan) && $laporan->has_turbo == 0) ? 'checked' : '' }}>
                                                            Tiada
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Keadaan Enjin</label></div>
                                                    <div class="col-md-9">
                                                        <label>
                                                            <input type="radio" name="is_brand_new" value="1" id="turbo_ada"
                                                                {{ (isset($laporan) && $laporan->is_brand_new == 1) ? 'checked' : '' }}>
                                                            Ada
                                                        </label>
                                                        <label style="margin-left:15px">
                                                            <input type="radio" name="is_brand_new" value="0" id="turbo_tiada"
                                                                {{ (isset($laporan) && $laporan->is_brand_new == 0) ? 'checked' : '' }}>
                                                            Tiada
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Penandaan Enjin Vesel (PEV)</label></div>
                                                    <div class="col-md-9">
                                                        <label>
                                                            <input type="radio" name="engine_pev" value="1" id="turbo_ada"
                                                                {{ (isset($laporan) && $laporan->engine_pev == 1) ? 'checked' : '' }}>
                                                            Ada
                                                        </label>
                                                        <label style="margin-left:15px">
                                                            <input type="radio" name="engine_pev" value="0" id="turbo_tiada"
                                                                {{ (isset($laporan) && $laporan->engine_pev == 0) ? 'checked' : '' }}>
                                                            Tiada
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>No. PEV</label></div>
                                                    <div class="col-md-9"><input class="form-control" id="engine_pev_no" name="engine_pev_no" value="{{ $laporan->engine_pev_no ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Tangki Minyak</label></div>
                                                    <div class="col-md-4"><input class="form-control" name="fueltank_unit" value="{{ $laporan->fueltank_unit ?? 'Autofilled' }}" disabled></div>
                                                    <div class="col-md-5"><input class="form-control" name="fueltank_capacity" value="{{ $laporan->fueltank_capacity ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Generator</label></div>
                                                    <div class="col-md-4"><input class="form-control" name="generator_hp" value="{{ $laporan->generator_hp ?? 'Autofilled' }}" disabled></div>
                                                    <div class="col-md-5"><input class="form-control" name="generator_power" value="{{ $laporan->engine_power ?? 'Autofilled' }}" disabled></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- SUB: Gambar --}}
                                    <div class="tab-pane fade" id="sub-pane-gambar" role="tabpanel">
                                        <div class="card mb-3">
                                            <div class="card-header bg-primary text-white">Gambar Vesel</div>
                                            <div class="card-body" style="background: #f6f8fa;">
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar Sisi Kanan</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->vessel_picture_right_path)
                                                            <img src="{{ asset('storage/' . $laporan->vessel_picture_right_path) }}" alt="Gambar Sisi Kanan" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar Sisi Kiri</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->vessel_picture_left_path)
                                                            <img src="{{ asset('storage/' . $laporan->vessel_picture_left_path) }}" alt="Gambar Sisi Kiri" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar Hadapan</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->vessel_picture_front_path)
                                                            <img src="{{ asset('storage/' . $laporan->vessel_picture_front_path) }}" alt="Gambar Hadapan" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar Belakang</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->vessel_picture_back_path)
                                                            <img src="{{ asset('storage/' . $laporan->vessel_picture_back_path) }}" alt="Gambar Belakang" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar Keseluruhan</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->vessel_picture_overall_path)
                                                            <img src="{{ asset('storage/' . $laporan->vessel_picture_overall_path) }}" alt="Gambar Keseluruhan" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-header bg-primary text-white">Gambar Enjin</div>
                                            <div class="card-body" style="background: #f6f8fa;">
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar Enjin</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->engine_pic_path)
                                                            <img src="{{ asset('storage/' . $laporan->engine_pic_path) }}" alt="Gambar Enjin" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar No. Enjin</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->engine_no_pic_path)
                                                            <img src="{{ asset('storage/' . $laporan->engine_no_pic_path) }}" alt="Gambar No. Enjin" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar Penanda Enjin Vesel (PEV)</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->engine_pev_no_pic_path)
                                                            <img src="{{ asset('storage/' . $laporan->engine_pev_no_pic_path) }}" alt="Gambar Penanda Enjin Vesel (PEV)" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar Turbo</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->engine_turbo_pic_path)
                                                            <img src="{{ asset('storage/' . $laporan->engine_turbo_pic_path) }}" alt="Gambar Turbo" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-3"><label>Gambar Generator</label></div>
                                                    <div class="col-md-6 mb-2">
                                                        @if(isset($laporan) && $laporan->engine_generator_pic_path)
                                                            <img src="{{ asset('storage/' . $laporan->engine_generator_pic_path) }}" alt="Gambar Generator" style="max-width:200px; max-height:200px;">
                                                        @else
                                                            <p>Tiada gambar tersedia.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-primary" onclick="prevTab('pane-pemeriksa')">Sebelumnya</button>
                                    <button type="button" class="btn btn-primary" onclick="nextTab('pane-perakuan')">Seterusnya</button>
                                </div>
                            </div>

                            <!-- Tab 3: Perakuan -->
                            <div class="tab-pane fade" id="pane-perakuan" role="tabpanel">
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Perakuan</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="mb-3">
                                            <label class="form-label">Status Semakan:</label>
                                                <div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="review_status" id="statusLengkap" value="1" {{ old('review_status', $application->review_flag ?? '') == '1' ? 'checked' : '' }} required>
                                                        <label class="form-check-label" for="statusLengkap">Lengkap</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="review_status" id="statusTidakLengkap" value="0" {{ old('review_status', $application->review_flag ?? '') == '0' ? 'checked' : '' }} required>
                                                        <label class="form-check-label" for="statusTidakLengkap">Tidak Lengkap</label>
                                                    </div>
                                                </div>
                                        <div class="form-group mb-3">
                                            <label for="ulasan">Ulasan</label>
                                            <textarea class="form-control" name="remarks" id="remarks" rows="4" placeholder="Ulasan..."></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-primary" onclick="prevTab('pane-vesel')">Sebelumnya</button>
                                    <button type="submit" class="btn btn-success">Hantar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function nextTab(paneId) {
    const pane = document.querySelector(`#${paneId}`);
    const tabButton = document.querySelector(`[data-bs-target="#${paneId}"]`);

    if (!pane || !tabButton) return;

    document.querySelectorAll('.tab-pane').forEach(p => {
        p.classList.remove('show', 'active');
    });

    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });

    pane.classList.add('show', 'active');
    tabButton.classList.add('active');

    console.log('Navigated to pane:', paneId);
}

function prevTab(paneId) {
    const pane = document.querySelector(`#${paneId}`);
    const tabButton = document.querySelector(`[data-bs-target="#${paneId}"]`);

    if (!pane || !tabButton) return;

    document.querySelectorAll('.tab-pane').forEach(p => {
        p.classList.remove('show', 'active');
    });

    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });

    pane.classList.add('show', 'active');
    tabButton.classList.add('active');

    console.log('Navigated back to pane:', paneId);
}

    document.addEventListener('DOMContentLoaded', function () {
    function togglePEVNo() {
        var isPEVAda = document.getElementById('pev_ada').checked;
        document.getElementById('engine_pev_no').disabled = !isPEVAda;
        document.getElementById('engine_pev_no_pic_path').disabled = !isPEVAda;
        if (!isPEVAda) {
            document.getElementById('engine_pev_no').value = "";
            document.getElementById('engine_pev_no_pic_path').value = "";
        }
        
        // Turbo logic
        var isTurboAda = document.getElementById('turbo_ada').checked;
        document.getElementById('engine_turbo_pic_path').disabled = !isTurboAda;
        if (!isTurboAda) {
            document.getElementById('engine_turbo_pic_path').value = "";
        }
    }

    // Initial run
    togglePEVNo();

    // Listen for changes
    document.getElementById('pev_ada').addEventListener('change', togglePEVNo);
    document.getElementById('pev_tiada').addEventListener('change', togglePEVNo);
    document.getElementById('turbo_ada').addEventListener('change', togglePEVNo);
    document.getElementById('turbo_tiada').addEventListener('change', togglePEVNo);
});
    document.addEventListener('DOMContentLoaded', function() {
        const lengthInput = document.querySelector('input[name="udv_length"]');
        const widthInput = document.querySelector('input[name="udv_width"]');
        const depthInput = document.querySelector('input[name="udv_depth"]');
        const tonnageInput = document.querySelector('input[name="udv_tonnage"]');

        function calculateTonnage() {
            const length = parseFloat(lengthInput.value) || 0;
            const width = parseFloat(widthInput.value) || 0;
            const depth = parseFloat(depthInput.value) || 0;

            // Simple volume calculation
            const volume = length * width * depth * 0.8;

            // Example tonnage calculation (replace with actual formula)
            const tonnage = volume / 2.83 ; // Adjust this factor based on your needs

            tonnageInput.value = tonnage.toFixed(2);
        }

        lengthInput.addEventListener('input', calculateTonnage);
        widthInput.addEventListener('input', calculateTonnage);
        depthInput.addEventListener('input', calculateTonnage);
    });

</script>
@endsection
