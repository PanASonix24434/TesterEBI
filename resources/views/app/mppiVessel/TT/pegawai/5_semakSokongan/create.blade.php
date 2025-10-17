@extends('layouts.app')

@push('styles')
<style>
    /* Custom primary color based on the provided image */
    .card-header.bg-primary, .bg-primary {
        background: #4F3B84 !important; /* Deep purple from the image */
    }
    .text-white {
        color: #fff !important;
    }

    /* Apply the new primary color to Bootstrap's default btn-primary */
    .btn-primary {
        background-color: #4F3B84; /* Deep purple */
        border-color: #4F3B84;
        color: white;
    }
    .btn-primary:hover {
        background-color: #402D6E; /* Slightly darker hover state */
        border-color: #402D6E;
    }
    /* Note: The final "Hantar" button uses btn-success. Keeping its default green
             unless explicitly told to change it to purple like the list page's action button. */


    /* Sticky header for pemohon details */
    .sticky-header {
        position: sticky;
        top: 0;
        z-index: 99;
        background-color: #fff; /* Ensure background to cover content when sticky */
        border-bottom: 1px solid #dee2e6; /* Optional: a subtle border */
    }
    /* Padding adjustments for sticky header card body */
    .sticky-header .card-body {
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    .sticky-header .form-control {
        background-color: #e9ecef; /* Light grey background for disabled inputs */
        cursor: default; /* Not clickable */
        border: 1px solid #ced4da; /* Ensure default border */
    }
    .sticky-header b {
        color: #495057; /* Darker grey for labels */
    }

    /* General card and section header styles for consistency */
    .card .card-header {
        padding: 1rem 1.25rem; /* Standard Bootstrap card header padding */
    }
    .card .card-body {
        padding: 1.25rem; /* Standard Bootstrap card body padding */
    }
    h4.section-title {
        background-color: #f8f9fa; /* Light background for section titles */
        padding: 1rem; /* Padding around the text */
        margin-top: 1.5rem; /* Space above */
        margin-bottom: 1.5rem; /* Space below */
        border-bottom: 1px solid #e9ecef; /* Subtle line below */
        text-align: center; /* Center the text */
        font-weight: 500; /* Medium font weight */
    }

    /* Custom button for document links (Keeping this blue, as it's not a primary action button) */
    .btn-document {
        background-color: #17a2b8; /* Info blue */
        color: white;
        border-color: #17a2b8;
        padding: 0.25rem 0.75rem; /* Smaller padding */
        font-size: 0.875rem; /* Smaller font */
        display: inline-flex; /* Align text vertically */
        align-items: center;
        justify-content: center;
    }
    .btn-document:hover {
        background-color: #138496;
        border-color: #138496;
    }

    /* Style for the "Tiada file dimuatnaik" placeholder */
    .empty-file-placeholder {
        background-color: #f8f9fa; /* Light grey background */
        border: 1px solid #c9b1f2; /* Light purple border from image */
        border-radius: 0.25rem; /* Standard Bootstrap border-radius */
        padding: 0.375rem 0.75rem; /* Standard Bootstrap form-control padding */
        color: #6c757d; /* Muted text color */
        cursor: default; /* Indicate it's not editable */
        resize: none; /* Prevent manual resizing */
        min-height: calc(1.5em + 0.75rem + 2px); /* Match default form-control height */
        line-height: 1.5; /* Match default form-control line-height */
        display: flex; /* For vertical alignment */
        align-items: center; /* For vertical alignment */
        width: 100%; /* Take full width */
    }

    /* Small text for explanations */
    small {
        color: #6c757d;
    }

    /* Adjust nav-tabs for better appearance */
    .nav-tabs .nav-item .nav-link {
        color: #495057; /* Default tab text color */
    }
    .nav-tabs .nav-item .nav-link.active {
        color: #4F3B84; /* Active tab text color to match primary */
        border-color: #dee2e6 #dee2e6 #fff; /* Bootstrap default border for active tab */
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan dan Sokongan</h3>
                        <small>Permohonan Vesel MPPI (Terpakai Tempatan) - KCL/KCLD</small>
                    </div>
                </div>
            </div>

            <!-- Static Pemohon Detail -->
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
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('mppi-vessel-application-tt.review-and-support.submit', $application->id) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                <!-- Main Form Card -->
                <div class="card mb-4">
                    <div class="card-body">
                        <!-- Tabs Navigation -->
                        <ul class="nav nav-tabs mb-3" id="mainTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-pemeriksa" data-bs-toggle="tab" data-bs-target="#pane-pemeriksa" type="button" role="tab" aria-controls="pane-pemeriksa" aria-selected="true">Maklumat Pemeriksa</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-vesel" data-bs-toggle="tab" data-bs-target="#pane-vesel" type="button" role="tab" aria-controls="pane-vesel" aria-selected="false">Maklumat Vesel</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-status" data-bs-toggle="tab" data-bs-target="#pane-status" type="button" role="tab" aria-controls="pane-status" aria-selected="false">Status</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-perakuan" data-bs-toggle="tab" data-bs-target="#pane-perakuan" type="button" role="tab" aria-controls="pane-perakuan" aria-selected="false">Tindakan</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="mainTabContent">
                            <!-- Tab 1: Maklumat Pemeriksa -->
                            <div class="tab-pane fade show active" id="pane-pemeriksa" role="tabpanel" aria-labelledby="tab-pemeriksa">
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Butiran Pemeriksa</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Tarikh</label>
                                                {{-- Changed '-' to '' for type="date" value, as it expects empty string for no value --}}
                                                <input type="date" class="form-control" name="date_meeting" value="{{ optional($laporan->date_meeting)->format('Y-m-d') ?? '' }}" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Masa</label>
                                                <input type="time" class="form-control" name="time_meeting" value="{{ optional($laporan->time_meeting)->format('H:i') ?? '' }}" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Lokasi</label>
                                                <input type="text" class="form-control" name="location" placeholder="Lokasi" value="{{ $laporan->location ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Pangkalan</label>
                                                <input type="text" class="form-control" name="base" placeholder="Pangkalan" value="{{ $laporan->base ?? '-' }}" readonly >
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Nama Pegawai Pemeriksa</label>
                                                {{-- Corrected value to officer_name to match input name --}}
                                                <input type="text" class="form-control" name="officer_name" placeholder="Nama Pegawai" value="{{ $laporan->officer_incharge ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Tempat Bertugas</label>
                                                <small class="text-muted">(Tempat Pegawai Bertugas)</small>
                                                <input type="text" class="form-control" name="place_incharge" placeholder="Tempat Pegawai Bertugas" value="{{ $laporan->place_incharge ?? '-' }}" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Jawatan</label>
                                                <input type="text" class="form-control" name="officer_position" placeholder="Jawatan Pegawai" value="{{ $laporan->officer_position ?? '-' }}" readonly >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="button" class="btn btn-primary" onclick="activateTab('pane-vesel')">Seterusnya</button>
                                </div>
                            </div>

                            <!-- Tab 2: Maklumat Vesel -->
                            <div class="tab-pane fade" id="pane-vesel" role="tabpanel" aria-labelledby="tab-vesel">
                                <ul class="nav nav-tabs mb-3" id="subTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="sub-tab-vesel" data-bs-toggle="tab" data-bs-target="#sub-pane-vesel" type="button" role="tab" aria-controls="sub-pane-vesel" aria-selected="true">Vesel</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="sub-tab-enjin" data-bs-toggle="tab" data-bs-target="#sub-pane-enjin" type="button" role="tab" aria-controls="sub-pane-enjin" aria-selected="false">Enjin</button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="subTabContent">

                                    {{-- SUB: Vesel --}}
                                    <div class="tab-pane fade show active" id="sub-pane-vesel" role="tabpanel" aria-labelledby="sub-tab-vesel">
                                        <div class="card mb-3">
                                            <div class="card-header bg-primary text-white">Ukuran Dimensi Vesel (UDV)</div>
                                            <div class="card-body" style="background: #f6f8fa;">
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Panjang (m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="udv_length" placeholder="Panjang" value="{{ $laporan->udv_length ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Lebar (m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="udv_width" placeholder="Lebar" value="{{ $laporan->udv_width ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Dalam (m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="udv_depth" placeholder="Dalam" value="{{ $laporan->udv_depth ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Tanan (GRT)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="text" name="udv_tonnage" placeholder="Tanan"  value="{{ $laporan->udv_tonnage ?? '-' }}"readonly></div>
                                                </div>
                                            </div>
                                            @if(true) {{-- Replace 'true' with a condition if you have a path for this PDF --}}
                                                <a href="{{ route('vessel-application-bic.100-vessel-construction-report.view.pdf', ['file' => 'UGV.pdf']) }}" target="_blank" class="btn btn-document m-3">Panduan Ukuran UGV</a>
                                            @endif
                                            <div class="card-header bg-primary text-white">Ukuran Geometri Vesel (UGV)</div>
                                            <div class="card-body" style="background: #f6f8fa;">
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">A(m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="ugv_a" placeholder="Ukuran A" value="{{ $laporan->ugv_a ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">B(m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="ugv_b" placeholder="Ukuran B" value="{{ $laporan->ugv_b ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">C(m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="ugv_c" placeholder="Ukuran C" value="{{ $laporan->ugv_c ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">D(m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="ugv_d" placeholder="Ukuran D" value="{{ $laporan->ugv_d ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">E(m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="ugv_e" placeholder="Ukuran E" value="{{ $laporan->ugv_e ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">F(m)</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="ugv_f" placeholder="Ukuran F" value="{{ $laporan->ugv_f ?? '-' }}"readonly></div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Moved Gambar Vesel here --}}
                                        <div class="card mb-3">
                                            <div class="card-header bg-primary text-white">Gambar Vesel</div>
                                            <div class="card-body" style="background: #f6f8fa;">
                                                <div class="row mb-3">
                                                    <div class="col-md-4"><label class="form-label">Gambar Sisi Kanan</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->vessel_picture_right_path) && $laporan->vessel_picture_right_path)
                                                        <a href="{{ Storage::url($laporan->vessel_picture_right_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4"><label class="form-label">Gambar Sisi Kiri*</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->vessel_picture_left_path) && $laporan->vessel_picture_left_path)
                                                        <a href="{{ Storage::url($laporan->vessel_picture_left_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4"><label class="form-label">Gambar Hadapan</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->vessel_picture_front_path) && $laporan->vessel_picture_front_path)
                                                        <a href="{{ Storage::url($laporan->vessel_picture_front_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4"><label class="form-label">Gambar Belakang</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->vessel_picture_back_path) && $laporan->vessel_picture_back_path)
                                                        <a href="{{ Storage::url($laporan->vessel_picture_back_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4"><label class="form-label">Gambar Keseluruhan</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->vessel_picture_overall_path) && $laporan->vessel_picture_overall_path)
                                                        <a href="{{ Storage::url($laporan->vessel_picture_overall_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-3">
                                            <button type="button" class="btn btn-primary" onclick="activateTab('pane-pemeriksa')">Sebelumnya</button>
                                            <button type="button" class="btn btn-primary" onclick="activateTab('pane-perakuan')">Seterusnya</button>
                                        </div>
                                    </div>

                                    {{-- SUB: Enjin --}}
                                    <div class="tab-pane fade" id="sub-pane-enjin" role="tabpanel" aria-labelledby="sub-tab-enjin">
                                        <div class="card mb-3">
                                            <div class="card-header bg-primary text-white">Butiran Enjin</div>
                                            <div class="card-body" style="background: #f6f8fa;">
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Jenama</label></div>
                                                        <div class="col-md-9"><input class="form-control" type="text" name="engine_brand" placeholder="Jenama"  value="{{ $laporan->engine_brand ?? '-' }}"readonly></div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Model</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="text" name="engine_model" placeholder="Model"  value="{{ $laporan->engine_model ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Kuasa Kuda</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="number" step="0.01" name="horsepower" placeholder="Kuasa Kuda"  value="{{ $laporan->horsepower ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">No. Enjin</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="text" name="engine_no" placeholder="No. Enjin"  value="{{ $laporan->engine_no ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Turbo</label></div>
                                                    <div class="col-md-9">
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="turbo_ada" name="has_turbo" value="1" class="form-check-input" {{ optional($laporan)->has_turbo == 1 ? 'checked' : '' }} readonly>
                                                            <label class="form-check-label" for="turbo_ada">Ada</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="turbo_tiada" name="has_turbo" value="0" class="form-check-input" {{ optional($laporan)->has_turbo == 0 ? 'checked' : '' }} readonly>
                                                            <label class="form-check-label" for="turbo_tiada">Tiada</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Keadaan Enjin</label></div>
                                                    <div class="col-md-9">
                                                        <div class="form-check form-check-inline">
                                                            {{-- Changed id to unique 'is_brand_new_baru' --}}
                                                            <input type="radio" id="is_brand_new_baru" name="is_brand_new" value="1" class="form-check-input" {{ optional($laporan)->is_brand_new == 1 ? 'checked' : '' }} readonly>
                                                            <label class="form-check-label" for="is_brand_new_baru">Baru</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            {{-- Changed id to unique 'is_brand_new_terpakai' --}}
                                                            <input type="radio" id="is_brand_new_terpakai" name="is_brand_new" value="0" class="form-check-input" {{ optional($laporan)->is_brand_new == 0 ? 'checked' : '' }} readonly>
                                                            <label class="form-check-label" for="is_brand_new_terpakai">Terpakai</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Penandaan Enjin Vesel (PEV)</label></div>
                                                    <div class="col-md-9">
                                                        <div class="form-check form-check-inline">
                                                            {{-- Changed id to unique 'engine_pev_ada' --}}
                                                            <input type="radio" id="engine_pev_ada" name="engine_pev" value="1" class="form-check-input" {{ optional($laporan)->engine_pev == 1 ? 'checked' : '' }} readonly>
                                                            <label class="form-check-label" for="engine_pev_ada">Ada</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            {{-- Changed id to unique 'engine_pev_tiada' --}}
                                                            <input type="radio" id="engine_pev_tiada" name="engine_pev" value="0" class="form-check-input" {{ optional($laporan)->engine_pev == 0 ? 'checked' : '' }} readonly>
                                                            <label class="form-check-label" for="engine_pev_tiada">Tiada</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3" id="pev_no_group">
                                                    <div class="col-md-3"><label class="form-label">No. PEV</label></div>
                                                    <div class="col-md-9"><input class="form-control" type="text" id="engine_pev_no" name="engine_pev_no" placeholder="No. PEV" value="{{ $laporan->engine_pev_no ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Tangki Minyak</label></div>
                                                    <div class="col-md-4"><input class="form-control" type="number" step="1" name="fueltank_unit" placeholder="Unit" value="{{ $laporan->fueltank_unit ?? '-' }}"readonly></div>
                                                    <div class="col-md-5"><input class="form-control" type="number" step="0.01" name="fueltank_capacity" placeholder="Liter" value="{{ $laporan->fueltank_capacity ?? '-' }}"readonly></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3"><label class="form-label">Generator</label></div>
                                                    <div class="col-md-4"><input class="form-control" type="number" step="0.01" name="generator_hp" placeholder="k.k" value="{{ $laporan->generator_hp ?? '-' }}"readonly></div>
                                                    <div class="col-md-5"><input class="form-control" type="number" step="0.01" name="generator_power" placeholder="kW" value="{{ $laporan->generator_power ?? '-' }}"readonly></div>
                                                </div>
                                            </div>
                                        {{-- Moved Gambar Enjin here --}}
                                        <div class="card mb-3">
                                            <div class="card-header bg-primary text-white">Gambar Enjin</div>
                                            <div class="card-body" style="background: #f6f8fa;">
                                                <div class="row mb-3">
                                                    <div class="col-md-4"><label class="form-label">Gambar Enjin*</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->engine_pic_path) && $laporan->engine_pic_path)
                                                        <a href="{{ Storage::url($laporan->engine_pic_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4"><label class="form-label">Gambar No. Enjin*</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->engine_no_pic_path) && $laporan->engine_no_pic_path)
                                                        <a href="{{ Storage::url($laporan->engine_no_pic_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                                <div class="row mb-3" id="pev_pic_group">
                                                    <div class="col-md-4"><label class="form-label">Gambar Penanda Enjin Vesel (PEV)</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->engine_pev_no_pic_path) && $laporan->engine_pev_no_pic_path)
                                                        <a href="{{ Storage::url($laporan->engine_pev_no_pic_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                                <div class="row mb-3" id="turbo_pic_group">
                                                    <div class="col-md-4"><label class="form-label">Gambar Turbo</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->engine_turbo_pic_path) && $laporan->engine_turbo_pic_path)
                                                        <a href="{{ Storage::url($laporan->engine_turbo_pic_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4"><label class="form-label">Gambar Generator</label></div>
                                                    <div class="col-md-8">
                                                        @if(isset($laporan->engine_generator_pic_path) && $laporan->engine_generator_pic_path)
                                                        <a href="{{ Storage::url($laporan->engine_generator_pic_path) }}" target="_blank">
                                                        Lihat Dokumen
                                                        </a>
                                                        @else
                                                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                                        @endif                                                
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-3">
                                            <button type="button" class="btn btn-primary" onclick="activateTab('pane-pemeriksa')">Sebelumnya</button>
                                            <button type="button" class="btn btn-primary" onclick="activateTab('pane-perakuan')">Seterusnya</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Tab Status -->
                            <div class="tab-pane fade" id="pane-status" role="tabpanel" aria-labelledby="tab-status">
                                <div class="card mb-3">
                                    <h6 class="fw-bold mb-1 text-primary">Status Permohonan</h6>
                                    <small class="text-muted">
                                        Status semasa permohonan, termasuk tarikh penghantaran, semakan, dan kelulusan.
                                    </small>
                                    <hr>
                                    <div class="timeline">
                                    @if ($applicationLogs->isEmpty())
                                        <div class="text-muted text-center">
                                            <i class="bi bi-exclamation-circle"></i>
                                            <p>Tiada Rekod</p>
                                        </div>
                                     @else
                                        @php $prevDate = null; $count = 0; @endphp
                                        @foreach ($applicationLogs as $log)
                                        @php $count++; @endphp
                                        @if ($log->created_at->format('d/m/Y') !== $prevDate)
                                            @php $prevDate = $log->created_at->format('d/m/Y'); @endphp
                                            <div class="time-label my-2">
                                                <span class="badge rounded-pill bg-secondary">{{ $prevDate }}</span>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="card mb-2 border-0 shadow-xs">
                                                <div class="card-body py-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <span class="text-muted me-3">
                                                            <i class="fas fa-clock"></i> {{ $log->created_at->format('h:i:s A') }}
                                                        </span>
                                                        <span class="fw-bold" style="color:#1f2d3d">
                                                            Status: 
                                                            <span class="ms-1">{{ $log->application->name_ms ?? 'Tidak Diketahui' }}</span>
                                                        </span>
                                                    </div>
                                                    {{-- Flags --}}
                                                    @php $flagBadges = []; @endphp
                                                    @if (!is_null($log->review_flag))
                                                        @php $flagBadges[] =
                                                        '<span class="badge '.($log->review_flag ? 'bg-success' : 'bg-danger').'">'.($log->review_flag? 'LENGKAP':'TIDAK LENGKAP').'</span>'; @endphp
                                                    @endif
                                                    @if (!is_null($log->support_flag))
                                                        @php $flagBadges[] =
                                                        '<span class="badge '.($log->support_flag ? 'bg-success' : 'bg-danger').'">'.($log->support_flag? 'DISOKONG':'TIDAK DISOKONG').'</span>'; @endphp
                                                    @endif
                                                    @if (!is_null($log->decision_flag))
                                                        @php $flagBadges[] =
                                                        '<span class="badge '.($log->decision_flag ? 'bg-success' : 'bg-danger').'">'.($log->decision_flag? 'LULUS':'TIDAK LULUS').'</span>'; @endphp
                                                    @endif
                                                    @if (!is_null($log->confirmation_flag))
                                                        @php $flagBadges[] =
                                                        '<span class="badge '.($log->confirmation_flag ? 'bg-success' : 'bg-danger').'">'.($log->confirmation_flag? 'DISAHKAN':'TIDAK DISAHKAN').'</span>'; @endphp
                                                    @endif
                                                    @if(count($flagBadges))
                                                        <div class="mb-2">{!! implode(' <span>/</span> ', $flagBadges) !!}</div>
                                                    @endif

                                                    {{-- Ulasan --}}
                                                    @if (!empty($log->remarks))
                                                        <div class="mb-2">
                                                            <span class="fw-bold me-1">Ulasan:</span>
                                                            <span class="text-dark">{!! nl2br(e($log->remarks)) !!}</span>
                                                        </div>
                                                    @endif

                                                    {{-- Details toggle --}}
                                                    <div>
                                                        <a href="javascript:void(0)" onclick="toggleDetails('details{{ $count }}', this)" class="btn btn-sm btn-outline-primary">
                                                            Detail <i class="fas fa-angle-down"></i>
                                                        </a>
                                                    </div>
                                                     <div id="details{{ $count }}" class="mt-2" style="display: none;">
                                                        <div class="card card-body bg-secondary bg-opacity-10 border-0">
                                                            <div><strong>Pelaku:</strong> {{ strtoupper($log->creator->name ?? 'Tidak Diketahui') }}</div>
                                                            <div><strong>Jawatan:</strong>
                                                                @if($log->creator && optional($log->creator->userRoles)->isNotEmpty())
                                                                    {{ $log->creator->userRoles->pluck('name')->join(', ') }}
                                                                @else
                                                                    Tidak Diketahui
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @endif
                                        <div class="text-center my-3">
                                            <i class="fas fa-clock text-secondary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 3: Perakuan -->
                            <div class="tab-pane fade" id="pane-perakuan" role="tabpanel" aria-labelledby="tab-perakuan">
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Tindakan</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Semakan:</label>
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
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Sokong:</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="support_flag" id="statusLengkap" value="1" {{ old('support_flag', $application->support_flag ?? '') == '1' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="statusLengkap">Sokong</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="support_flag" id="statusTidakLengkap" value="0" {{ old('support_flag', $application->support_flag     ?? '') == '0' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="statusTidakLengkap">Tidak Sokong</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="remarks" class="form-label">Ulasan</label>
                                            <textarea class="form-control" name="remarks" id="remarks" rows="4" placeholder="Ulasan..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <button type="submit" class="btn btn-primary">Hantar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Unified tab navigation function
    function activateTab(paneId) {
        const pane = document.getElementById(paneId);
        const tabButton = document.querySelector(`[data-bs-target="#${paneId}"]`);

        if (!pane || !tabButton) {
            console.error('Target pane or tab button not found for:', paneId);
            return;
        }

        // Hide all tab panes
        document.querySelectorAll('.tab-content .tab-pane').forEach(p => {
            p.classList.remove('show', 'active');
        });

        // Deactivate all tab buttons
        document.querySelectorAll('.nav-tabs .nav-link').forEach(link => {
            link.classList.remove('active');
            link.setAttribute('aria-selected', 'false');
        });

        // Show the target pane
        pane.classList.add('show', 'active');
        // Activate the target tab button
        tabButton.classList.add('active');
        tabButton.setAttribute('aria-selected', 'true');

        // Optional: Scroll to top of the card when switching tabs
        const mainCard = document.querySelector('.card.mb-4');
        if (mainCard) {
            mainCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Function to toggle details in the timeline
    function toggleDetails(id, button) {
        const detailsDiv = document.getElementById(id);
        if (detailsDiv.style.display === 'none' || detailsDiv.style.display === '') {
            detailsDiv.style.display = 'block';
            button.querySelector('i').classList.remove('fa-angle-down');
            button.querySelector('i').classList.add('fa-angle-up');
        } else {
            detailsDiv.style.display = 'none';
            button.querySelector('i').classList.remove('fa-angle-up');
            button.querySelector('i').classList.add('fa-angle-down');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // --- Conditional Visibility for PEV No. and Turbo Picture ---
        // These IDs correspond to the *actual* radio buttons for turbo (Ada/Tiada)
        const turboAdaRadio = document.getElementById('turbo_ada');
        const turboTiadaRadio = document.getElementById('turbo_tiada');
        const engineTurboPicPathInput = document.getElementById('engine_turbo_pic_path');
        const turboPicGroup = document.getElementById('turbo_pic_group'); // Group for Gambar Turbo

        // These IDs correspond to the *new, unique* radio buttons for PEV (Ada/Tiada)
        const pevAdaRadio = document.getElementById('engine_pev_ada'); // Updated ID
        const pevTiadaRadio = document.getElementById('engine_pev_tiada'); // Updated ID
        const enginePevNoInput = document.getElementById('engine_pev_no');
        const pevNoPicPathInput = document.getElementById('engine_pev_no_pic_path');
        const pevNoGroup = document.getElementById('pev_no_group');
        const pevPicGroup = document.getElementById('pev_pic_group'); // Group for Gambar Penanda Enjin Vesel


        function togglePEVFields() {
            if (pevAdaRadio && pevAdaRadio.checked) { // Added null check for robustness
                pevNoGroup.style.display = 'flex';
                enginePevNoInput.removeAttribute('disabled');
                // If you want it required when 'Ada', uncomment the next line:
                // enginePevNoInput.setAttribute('required', 'required');

                pevPicGroup.style.display = 'flex';
                pevNoPicPathInput.removeAttribute('disabled');
            } else if (pevTiadaRadio && pevTiadaRadio.checked) { // Added null check for robustness
                pevNoGroup.style.display = 'none';
                enginePevNoInput.setAttribute('disabled', 'disabled');
                // If you added 'required', uncomment the next line:
                // enginePevNoInput.removeAttribute('required');
                enginePevNoInput.value = '';

                pevPicGroup.style.display = 'none';
                pevNoPicPathInput.setAttribute('disabled', 'disabled');
                pevNoPicPathInput.value = '';
            } else {
                // Default state if neither is checked (e.g., on page load, if data not present)
                pevNoGroup.style.display = 'none';
                enginePevNoInput.setAttribute('disabled', 'disabled');
                // enginePevNoInput.removeAttribute('required');
                enginePevNoInput.value = '';

                pevPicGroup.style.display = 'none';
                pevNoPicPathInput.setAttribute('disabled', 'disabled');
                pevNoPicPathInput.value = '';
            }
        }

        function toggleTurboPicField() {
            if (turboAdaRadio && turboAdaRadio.checked) { // Added null check for robustness
                turboPicGroup.style.display = 'flex';
                engineTurboPicPathInput.removeAttribute('disabled');
                // If you want it required when 'Ada', uncomment the next line:
                // engineTurboPicPathInput.setAttribute('required', 'required');
            } else if (turboTiadaRadio && turboTiadaRadio.checked) { // Added null check for robustness
                turboPicGroup.style.display = 'none';
                engineTurboPicPathInput.setAttribute('disabled', 'disabled');
                // If you added 'required', uncomment the next line:
                // engineTurboPicPathInput.removeAttribute('required');
                engineTurboPicPathInput.value = '';
            } else {
                // Default state if neither is checked (e.g., on page load, if data not present)
                turboPicGroup.style.display = 'none';
                engineTurboPicPathInput.setAttribute('disabled', 'disabled');
                // engineTurboPicPathInput.removeAttribute('required');
                engineTurboPicPathInput.value = '';
            }
        }

        // Add event listeners for PEV
        if (pevAdaRadio) pevAdaRadio.addEventListener('change', togglePEVFields);
        if (pevTiadaRadio) pevTiadaRadio.addEventListener('change', togglePEVFields);

        // Add event listeners for Turbo
        if (turboAdaRadio) turboAdaRadio.addEventListener('change', toggleTurboPicField);
        if (turboTiadaRadio) turboTiadaRadio.addEventListener('change', toggleTurboPicField);

        // Initial run to set state on page load
        togglePEVFields();
        toggleTurboPicField();


        // --- Tonnage Calculation Logic ---
        const lengthInput = document.querySelector('input[name="udv_length"]');
        const widthInput = document.querySelector('input[name="udv_width"]');
        const depthInput = document.querySelector('input[name="udv_depth"]');
        const tonnageInput = document.querySelector('input[name="udv_tonnage"]');

        function calculateTonnage() {
            const length = parseFloat(lengthInput.value) || 0;
            const width = parseFloat(widthInput.value) || 0;
            const depth = parseFloat(depthInput.value) || 0;

            // Simple volume calculation (adjust 0.8 factor as per naval architecture norms)
            const volume = length * width * depth * 0.8;

            // Example tonnage calculation (adjust 2.83 factor based on your needs, or use proper formula)
            // GRT often approximates volume / 2.83, but a proper formula is more complex.
            const tonnage = volume / 2.83;

            tonnageInput.value = tonnage.toFixed(2); // Format to 2 decimal places
        }

        // Only add listeners if the inputs exist (they have readonly, so probably exist)
        if (lengthInput) lengthInput.addEventListener('input', calculateTonnage);
        if (widthInput) widthInput.addEventListener('input', calculateTonnage);
        if (depthInput) depthInput.addEventListener('input', calculateTonnage);

        // Initial calculation on page load if values are pre-filled
        // Only call if elements exist and are not readonly, or if you still want to calculate for display
        if (lengthInput && widthInput && depthInput && tonnageInput && !tonnageInput.readOnly) {
             calculateTonnage();
        }
    });
</script>
@endpush