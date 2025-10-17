@extends('layouts.app')
@php use Illuminate\Support\Facades\Storage; @endphp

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
    <div class="container-fluid py-4">
        <div class="app-content-area">
            <div class="mb-5">
                <h3 class="mb-0">Penjanaan Surat Keputusan </h3>
                <small>Permohonan Vesel MPPI (Terpakai Tempatan) - PK(SPT)</small>
            </div>

        {{-- Pemohon General Details --}}
        <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $applications->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $applications->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $applications->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $applications->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $applications->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

        {{-- Tabs --}}
        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
            <li class="nav-item"><button class="nav-link active" id="tab1-link" data-bs-toggle="tab" data-bs-target="#content-tab1" type="button" role="tab">Dokumen Pemohon</button></li>
            <li class="nav-item"><button class="nav-link" id="tab2-link" data-bs-toggle="tab" data-bs-target="#content-tab2" type="button" role="tab">Laporan Pemeriksaan</button></li>
            <li class="nav-item"><button class="nav-link" id="tab3-link" data-bs-toggle="tab" data-bs-target="#content-tab3" type="button" role="tab">Status</button></li>
            <li class="nav-item"><button class="nav-link" id="tab4-link" data-bs-toggle="tab" data-bs-target="#content-tab4" type="button" role="tab">Tindakan</button></li>
        </ul>

        <div class="tab-content" id="myTabContent">

            {{-- Dokumen Pemohon Tab --}}
            <div class="tab-pane fade show active" id="content-tab1" role="tabpanel" aria-labelledby="tab1-link">
                <div class="card card-body shadow-sm">
                    <h6 class="fw-bold mb-4 text-primary">Dokumen Pemohon</h6>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Geran Vesel (Vesel Terpakai Pelesenan)</label>
                            <div>
                                @if(isset($applications->general_arrangement_path) && $applications->general_arrangement_path)
                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($applications->general_arrangement_path) }}', 'Geran Vesel (Vesel Terpakai Pelesenan)')">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Dokumen
                                    </button>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Surat jual beli vessel terpakai dan enjin/ akuan sumpah</label>
                            <div>
                                @if(isset($applications->ship_surveyor_path) && $applications->ship_surveyor_path)
                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($applications->ship_surveyor_path) }}', 'Surat jual beli vessel terpakai dan enjin/ akuan sumpah')">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Dokumen
                                    </button>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Surat Tempahan shipyard</label>
                            <div>
                                @if(isset($applications->appointment_shipyard_letter_path) && $applications->appointment_shipyard_letter_path)
                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($applications->appointment_shipyard_letter_path) }}', 'Surat Tempahan shipyard')">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Dokumen
                                    </button>
                                @else
                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                @endif
                            </div>
                        </div> 
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Limbungan</label>
                            <div>
                                <input class="form-control" id="shipyard" type="text" value="{{ $applications->shipyard ?? 'Autofilled' }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Tab --}}
            {{-- Laporan Pemeriksaan Tab --}}
            <div class="tab-pane fade" id="content-tab2" role="tabpanel" aria-labelledby="tab2-link">
                <div class="card card-body shadow-sm">
                    <h6 class="fw-bold mb-4 text-primary">Laporan Pemeriksaan Vesel</h6>
                    
                    @if($laporan)
                        {{-- Vesel Information --}}
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Ukuran Dimensi Vesel (UDV)</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">Panjang (m)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->udv_length ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">Lebar (m)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->udv_width ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">Dalam (m)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->udv_depth ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">Tanan (GRT)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->udv_tonnage ?? '-' }}" readonly></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Ukuran Geometri Vesel (UGV)</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">A(m)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->ugv_a ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">B(m)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->ugv_b ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">C(m)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->ugv_c ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">D(m)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->ugv_d ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">E(m)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->ugv_e ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">F(m)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->ugv_f ?? '-' }}" readonly></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Gambar Vesel</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar Sisi Kanan</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->vessel_picture_right_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->vessel_picture_right_path) }}', 'Gambar Sisi Kanan')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar Sisi Kiri</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->vessel_picture_left_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->vessel_picture_left_path) }}', 'Gambar Sisi Kiri')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar Hadapan</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->vessel_picture_front_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->vessel_picture_front_path) }}', 'Gambar Hadapan')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar Belakang</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->vessel_picture_back_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->vessel_picture_back_path) }}', 'Gambar Belakang')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar Keseluruhan</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->vessel_picture_overall_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->vessel_picture_overall_path) }}', 'Gambar Keseluruhan')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Butiran Enjin</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">Jenis Enjin</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->engine_type ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">Kuasa Enjin (HP)</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->engine_power ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">No. Enjin</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->engine_no ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">No. PEV</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->engine_pev_no ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">No. Turbo</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->engine_turbo_no ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-3"><label class="form-label">No. Generator</label></div>
                                            <div class="col-md-9"><input class="form-control" type="text" value="{{ $laporan->engine_generator_no ?? '-' }}" readonly></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar Enjin</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->engine_pic_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->engine_pic_path) }}', 'Gambar Enjin')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar No. Enjin</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->engine_no_pic_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->engine_no_pic_path) }}', 'Gambar No. Enjin')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar No. PEV</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->engine_pev_no_pic_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->engine_pev_no_pic_path) }}', 'Gambar No. PEV')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar No. Turbo</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->engine_turbo_pic_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->engine_turbo_pic_path) }}', 'Gambar No. Turbo')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4"><label class="form-label">Gambar No. Generator</label></div>
                                            <div class="col-md-8">
                                                @if($laporan->engine_generator_pic_path)
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="openDocumentModal('{{ Storage::url($laporan->engine_generator_pic_path) }}', 'Gambar No. Generator')">
                                                        <i class="bi bi-file-earmark-image"></i> Lihat Gambar
                                                    </button>
                                                @else
                                                    <span class="text-muted">Tiada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Tiada laporan pemeriksaan tersedia untuk permohonan ini.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Status Tab --}}
            <div class="tab-pane fade" id="content-tab3" role="tabpanel" aria-labelledby="tab3-link">
                <div class="card card-body shadow-sm bg-light">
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

            {{-- Tindakan Tab --}}
            <div class="tab-pane fade" id="content-tab4" role="tabpanel" aria-labelledby="tab4-link">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0 fw-bold">Tindakan Keputusan</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('mppi-vessel-application-veselzonab-tt.result-letter-generation.submit', $applications->id) }}" method="POST" autocomplete="off">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Keputusan</label>
                                <div class="mt-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="review_status" id="statusDiluluskan" value="1" {{ old('review_status', $log->review_flag ?? '') == '1' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusDiluluskan">Diluluskan</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="review_status" id="statusTidakDiluluskan" value="0" {{ old('review_status', $log->review_flag ?? '') == '0' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusTidakDiluluskan">Tidak Diluluskan</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="review_status" id="statusTidakLengkapOption" value="2" {{ old('review_status', $log->review_flag ?? '') == '2' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusTidakLengkapOption">Tidak Lengkap</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold" for="ulasanPegawai">Ulasan</label>
                                <textarea name="ulasan" id="ulasanPegawai" class="form-control" rows="4" placeholder="Sila masukkan ulasan anda...">{{ old('ulasan', $logs->ulasan ?? '') }}</textarea>
                            </div>
                            
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-primary px-4" type="submit">
                                    <i class="fas fa-paper-plane me-2"></i>Hantar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

<!-- Document Viewer Modal -->
<div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="documentModalLabel">Lihat Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div id="documentContainer">
                        <iframe id="documentViewer" src="" width="100%" height="600px" style="border: none;"></iframe>
                    </div>
                    <div id="documentError" class="alert alert-warning" style="display: none;">
                        <i class="fas fa-exclamation-triangle"></i>
                        Dokumen tidak dapat dipaparkan. <a id="downloadLink" href="" target="_blank" class="btn btn-primary btn-sm ms-2">Muat Turun</a>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a id="downloadBtn" href="" target="_blank" class="btn btn-primary">
                    <i class="fas fa-download"></i> Muat Turun
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function toggleDetails(detailsId, button) {
    const details = document.getElementById(detailsId);
    if (details.style.display === "none") {
        details.style.display = "block";
        button.innerHTML = 'Detail <i class="fas fa-angle-up"></i>';
    } else {
        details.style.display = "none";
        button.innerHTML = 'Detail <i class="fas fa-angle-down"></i>';
    }
}

function openDocumentModal(documentUrl, documentTitle) {
    // Set the modal title
    document.getElementById('documentModalLabel').textContent = documentTitle;
    
    // Set the iframe source
    const iframe = document.getElementById('documentViewer');
    const downloadBtn = document.getElementById('downloadBtn');
    const downloadLink = document.getElementById('downloadLink');
    
    // Set download links
    downloadBtn.href = documentUrl;
    downloadLink.href = documentUrl;
    
    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('documentModal'));
    modal.show();
    
    // Set iframe source after modal is shown
    iframe.onload = function() {
        document.getElementById('documentContainer').style.display = 'block';
        document.getElementById('documentError').style.display = 'none';
    };
    
    iframe.onerror = function() {
        document.getElementById('documentContainer').style.display = 'none';
        document.getElementById('documentError').style.display = 'block';
    };
    
    // Set the iframe source
    iframe.src = documentUrl;
}
</script>
@endsection
