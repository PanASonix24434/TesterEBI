@extends('layouts.app')

@push('styles')
    <style>
        .semakan-pegawai-header {
            background-color: #3C2387;
            color: white;
            padding: 15px 20px;
            border-radius: 8px 8px 0 0;
            font-weight: 600;
            font-size: 16px;
        }
        .semakan-pegawai-content {
            border: none;
            padding: 20px;
            background-color: white;
            margin-bottom: 0;
        }
        .semakan-info-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }
        .semakan-info-item {
            display: flex;
            flex-direction: column;
        }
        .semakan-info-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .semakan-info-value {
            background-color: #E8E8E8;
            padding: 10px 15px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        /* White Card Container */
        .white-card-container {
            background-color: white;
            border-radius: 8px 8px 0 0;
            overflow: visible;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        /* Tabs Styling */
        .tabs-container {
            margin-bottom: 0;
            border-left: none;
            border-right: none;
        }
        .tabs-container .nav-tabs {
            background-color: white;
            border-bottom: 1px solid #dee2e6;
            gap: 0;
            padding: 0;
            margin: 0;
        }
        .tabs-container .nav-tabs .nav-link {
            border: none;
            border-bottom: 2px solid transparent;
            border-radius: 0;
            color: #7c6fd6;
            padding: 12px 24px;
            font-size: 14px;
            background-color: white;
            margin: 0;
            font-weight: 500;
        }
        .tabs-container .nav-tabs .nav-link.active {
            background-color: #E8E8E8;
            border: none;
            border-bottom: 2px solid #E8E8E8;
            color: #333;
            font-weight: 600;
        }
        .tabs-container .nav-tabs .nav-link:hover {
            background-color: #f5f5f5;
            color: #5a4db8;
        }

        /* Tab Content */
        .tab-content {
            background-color: white;
            padding: 30px;
            min-height: 400px;
            border-left: none;
            border-right: none;
            border-bottom: none;
            border-radius: 0 0 8px 8px;
        }

        /* Info Sections */
        .info-section {
            margin-bottom: 30px;
        }
        .info-section-title {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .info-section-subtitle {
            font-size: 12px;
            color: #999;
            margin-bottom: 15px;
        }
        .info-grid {
            display: flex;
            flex-direction: column;
            border: 1px solid #E5E5E5;
            border-radius: 4px;
            overflow: hidden;
        }
        .info-item {
            display: grid;
            grid-template-columns: 200px 1fr;
            border-bottom: 1px solid #E5E5E5;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            background-color: #e1dbff;
            padding: 12px 20px;
            font-size: 13px;
            color: #333;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        .info-label.required::after {
            content: '';
            display: inline-block;
            width: 6px;
            height: 6px;
            background-color: #dc3545;
            border-radius: 50%;
            margin-left: 4px;
            vertical-align: middle;
        }
        .info-value {
            background-color: white;
            padding: 12px 15px;
            font-size: 13px;
            color: #333;
            display: flex;
            align-items: center;
        }

        /* Field Row (for individual tab redesigns) */
        .field-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            margin-bottom: 0;
        }
        .field-group-container {
            border: 1px solid #E5E5E5;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .field-group-container .field-row {
            border-bottom: 1px solid #E5E5E5;
        }
        .field-group-container .field-row:last-child {
            border-bottom: none;
        }
        .field-label {
            background-color: #e1dbff;
            padding: 12px 20px;
            font-size: 13px;
            color: #333;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        .field-value {
            background-color: white;
            padding: 12px 15px;
            font-size: 13px;
            color: #333;
            display: flex;
            align-items: center;
        }
        .section-header {
            background-color: white;
            padding: 15px 0 5px 0;
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }
        .section-subtitle {
            font-size: 12px;
            color: #999;
            font-weight: normal;
            padding-bottom: 10px;
        }

        /* Buttons */
        .btn-action-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            padding: 20px 0;
        }
        .btn-kembali {
            background-color: #1E293B;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-kembali:hover {
            background-color: #0f172a;
            color: white;
        }
        .btn-simpan {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-simpan:hover {
            background-color: #0056b3;
            color: white;
        }
        .btn-hantar {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-hantar:hover {
            background-color: #1e7e34;
            color: white;
        }

        /* Radio Group */
        .radio-group {
            display: flex;
            gap: 2rem;
            margin: 1rem 0;
        }
        .radio-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Table - No Borders for Dokumen */
        .table-no-border {
            border: none !important;
            border-collapse: separate;
            border-spacing: 0;
        }
        .table-no-border td,
        .table-no-border th {
            border: none !important;
            padding: 12px 15px;
        }
        .table-no-border thead th {
            background-color: #e1dbff;
            font-weight: 600;
            color: #333;
        }
        .table-no-border tbody td {
            background-color: white;
            color: #333;
            font-size: 13px;
        }
        .table-no-border tbody tr {
            border-bottom: 1px solid #f0f0f0;
        }
        .table-no-border tbody tr:last-child {
            border-bottom: none;
        }

        /* Textarea */
        textarea.field-value,
        textarea.form-control {
            background-color: white;
            border: 1px solid #dee2e6;
            min-height: 120px;
            resize: vertical;
        }

        /* Form Labels with Required Indicator */
        .form-label.required::after {
            content: '';
            display: inline-block;
            width: 6px;
            height: 6px;
            background-color: #dc3545;
            border-radius: 50%;
            margin-left: 6px;
            vertical-align: middle;
        }

        /* Review Section */
        .review-section {
            background-color: white;
            padding: 0;
            border: none;
        }

        /* Status Cards */
        .status-card {
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            margin-bottom: 15px;
            overflow: hidden;
        }
        .status-card-header {
            background-color: #f5f5f5;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
        }
        .status-card-title {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            text-transform: uppercase;
        }
        .status-card-date {
            font-size: 12px;
            color: #666;
            display: flex;
            align-items: center;
        }
        .status-card-date i {
            color: #999;
            font-size: 10px;
        }
        .status-card-body {
            padding: 15px 20px;
            background-color: white;
        }
        .status-card-row {
            display: grid;
            grid-template-columns: 100px 20px 1fr;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .status-card-row:last-child {
            margin-bottom: 0;
        }
        .status-card-label {
            color: #666;
        }
        .status-card-colon {
            color: #666;
        }
        .status-card-value {
            color: #333;
            font-weight: 500;
        }
        .btn-seterusnya {
            background-color: white;
            color: #333;
            border: 1px solid #ddd;
            padding: 10px 30px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-seterusnya:hover {
            background-color: #f8f9fa;
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <div class="mb-5">
                            <h3 class="mb-0">
                                @if($application->appeal_status === 'pending')
                                    Semakan Rayuan Kelulusan Permohonan PK(SPT)
                                @else
                                    Kelulusan Permohonan PK(SPT)
                                @endif
                            </h3>
                            <p class="text-muted">ID Permohonan: <code>{{ $application->application_id }}</code></p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('pk-spt.senarai-tindakan') }}">Senarai Tindakan</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Semakan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12">
                        @if($application->appeal_status === 'pending')
                        <!-- Appeal Information Section -->
                        <div class="card mb-4 border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0 text-dark">
                                    <i class="fas fa-gavel"></i> Justifikasi Rayuan
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Nama:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        {{ $application->applicant_name ?? ($application->jenis_pemilikan === 'individu' ? $application->nama_pemilik_individu : $application->nama_pemilik_vesel_syarikat) }}
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <strong>Peranan:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        Pemohon
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <strong>Status:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        <span class="badge bg-warning">PERMOHONAN RAYUAN</span>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <strong>Justifikasi Rayuan:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        <p class="text-muted mb-0">{{ $application->appeal_justification ?? 'Tiada justifikasi disediakan.' }}</p>
                                    </div>
                                </div>
                                @if($application->appeal_submitted_at)
                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <strong>Tarikh Rayuan:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        {{ $application->appeal_submitted_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- White Card Container - Combined Section -->
                        <div class="white-card-container">
                            <!-- Semakan Pegawai Section -->
                            <div class="semakan-pegawai-header">
                                Semakan Pegawai
                            </div>
                            <div class="semakan-pegawai-content">
                                <div class="semakan-info-row">
                                    <div class="semakan-info-item">
                                        <div class="semakan-info-label">No. Pendaftaran Vesel</div>
                                        <div class="semakan-info-value">{{ $application->vessel_no ?? 'VES1234' }}</div>
                                    </div>
                                    <div class="semakan-info-item">
                                        <div class="semakan-info-label">Di Mohon Oleh</div>
                                        <div class="semakan-info-value">{{ $application->applicant_name ?? ($application->jenis_pemilikan === 'individu' ? $application->nama_pemilik_individu : $application->nama_pemilik_vesel_syarikat) }}</div>
                                    </div>
                                </div>
                                <div class="semakan-info-row">
                                    <div class="semakan-info-item">
                                        <div class="semakan-info-label">Nama Pemilik</div>
                                        <div class="semakan-info-value">{{ $application->jenis_pemilikan === 'individu' ? $application->nama_pemilik_individu : $application->nama_pemilik_vesel_syarikat }}</div>
                                    </div>
                                    <div class="semakan-info-item">
                                        <div class="semakan-info-label">No. Kad Pengenalan / No. Pendaftaran Syarikat</div>
                                        <div class="semakan-info-value">{{ $application->jenis_pemilikan === 'individu' ? $application->no_kad_pengenalan : $application->no_pendaftaran_perniagaan_syarikat }}</div>
                                    </div>
                                </div>
                                <div class="semakan-info-row">
                                    <div class="semakan-info-item">
                                        <div class="semakan-info-label">No. Rujukan</div>
                                        <div class="semakan-info-value">{{ $application->no_rujukan ?? 'RUJ-2025-001' }}</div>
                                    </div>
                                    <div class="semakan-info-item">
                                        <div class="semakan-info-label">Tarikh Permohonan</div>
                                        <div class="semakan-info-value">{{ $application->submitted_at ? $application->submitted_at->format('Y-m-d H:i:s') : '-' }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Tabs Container -->
                            <div class="tabs-container">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" id="applicationTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" data-bs-target="#pemohon" type="button" role="tab">
                                        Pemohon
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="vesel-tab" data-bs-toggle="tab" data-bs-target="#vesel" type="button" role="tab">
                                        Vesel
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="permohonan-tab" data-bs-toggle="tab" data-bs-target="#permohonan" type="button" role="tab">
                                        Permohonan
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen" type="button" role="tab">
                                        Dokumen
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="rekod-kesalahan-tab" data-bs-toggle="tab" data-bs-target="#rekod-kesalahan" type="button" role="tab">
                                        Rekod Kesalahan
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="laporan-lpi-tab" data-bs-toggle="tab" data-bs-target="#laporan-lpi" type="button" role="tab">
                                        Laporan LPI
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="laporan-kelulusan-tab" data-bs-toggle="tab" data-bs-target="#laporan-kelulusan" type="button" role="tab">
                                        Laporan Kelulusan
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="status-permohonan-tab" data-bs-toggle="tab" data-bs-target="#status-permohonan" type="button" role="tab">
                                        Status Permohonan
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab">
                                        Tindakan
                                    </button>
                                </li>
                            </ul>
                            </div>

                            <!-- Tab content -->
                            <div class="tab-content" id="applicationTabContent">
                            <!-- Pemohon Tab -->
                            <div class="tab-pane fade show active" id="pemohon" role="tabpanel">
                                @if($application->jenis_pemilikan === 'individu')
                                    <div class="section-header">
                                        Maklumat Peribadi
                                        <div class="section-subtitle">Maklumat peribadi pemohon</div>
                                    </div>

                                    <div class="field-group-container">
                                        <div class="field-row">
                                            <div class="field-label">Nama</div>
                                            <div class="field-value">{{ $application->nama_pemilik_individu }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">No. Kad Pengenalan</div>
                                            <div class="field-value">{{ $application->no_kad_pengenalan }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Umur</div>
                                            <div class="field-value">{{ $application->umur ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Jantina</div>
                                            <div class="field-value">{{ ucfirst($application->jantina ?? '-') }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Agama</div>
                                            <div class="field-value">{{ $application->agama ? (\App\Models\CodeMaster::find($application->agama)->name_ms ?? $application->agama) : '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Bangsa</div>
                                            <div class="field-value">{{ $application->bangsa ? (\App\Models\CodeMaster::find($application->bangsa)->name_ms ?? $application->bangsa) : '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Status Perkahwinan</div>
                                            <div class="field-value">{{ ucfirst($application->status_perkahwinan ?? '-') }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Status OKU</div>
                                            <div class="field-value">{{ ucfirst($application->status_oku ?? 'Tidak') }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Status Bumiputera</div>
                                            <div class="field-value">{{ ucfirst($application->status_bumiputera ?? '-') }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Email</div>
                                            <div class="field-value">{{ $application->alamat_emel_individu }}</div>
                                        </div>
                                    </div>

                                    <div class="section-header">
                                        Maklumat Perhubungan
                                        <div class="section-subtitle">Nombor telefon dan maklumat hubungan</div>
                                    </div>

                                    <div class="field-group-container">
                                        <div class="field-row">
                                            <div class="field-label">No. Telefon</div>
                                            <div class="field-value">{{ $application->telefon_bimbit ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">No. Telefon (Kedua)</div>
                                            <div class="field-value">{{ $application->telefon_kedua ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">No. Telefon Pejabat</div>
                                            <div class="field-value">{{ $application->telefon_pejabat ?? '-' }}</div>
                                        </div>
                                    </div>

                                    <div class="section-header">
                                        Alamat Kediaman
                                        <div class="section-subtitle">Alamat lengkap tempat tinggal</div>
                                    </div>

                                    <div class="field-group-container">
                                        <div class="field-row">
                                            <div class="field-label">Alamat</div>
                                            <div class="field-value">{{ $application->alamat_1 }}{{ $application->alamat_2 ? ', ' . $application->alamat_2 : '' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Poskod</div>
                                            <div class="field-value">{{ $application->poskod ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Daerah</div>
                                            <div class="field-value">{{ $application->daerah ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Negeri</div>
                                            <div class="field-value">{{ $application->negeri ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Parlimen</div>
                                            <div class="field-value">{{ $application->parlimen ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Kawasan Parlimen</div>
                                            <div class="field-value">{{ $application->kawasan_parlimen ?? '-' }}</div>
                                        </div>
                                    </div>

                                    @if($application->alamat_surat_menyurat)
                                    <div class="section-header">
                                        Alamat Surat-Menyurat
                                        <div class="section-subtitle">Alamat untuk tujuan surat menyurat</div>
                                    </div>

                                    <div class="field-group-container">
                                        <div class="field-row">
                                            <div class="field-label">Alamat Surat-Menyurat</div>
                                            <div class="field-value">{{ $application->alamat_surat_menyurat ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Poskod</div>
                                            <div class="field-value">{{ $application->poskod_surat ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Daerah</div>
                                            <div class="field-value">{{ $application->daerah_surat ?? '-' }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">Negeri</div>
                                            <div class="field-value">{{ $application->negeri_surat ?? '-' }}</div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="btn-action-container">
                                        <a href="{{ route('pk-spt.senarai-tindakan') }}" class="btn-kembali">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                        <button type="button" class="btn-simpan">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                        <button type="button" class="btn-hantar" data-next-tab="vesel-tab">
                                            <i class="fas fa-paper-plane"></i> Hantar
                                        </button>
                                    </div>
                                @else
                                    <!-- Maklumat Syarikat -->
                                    <div class="info-section">
                                        <h6 class="info-section-title">Maklumat Syarikat</h6>
                                        <p class="info-section-subtitle">Butiran pendaftaran syarikat</p>
                                        <div class="info-grid">
                                            <div class="info-item">
                                                <div class="info-label">Nama Syarikat</div>
                                                <div class="info-value">{{ $application->nama_pemilik_vesel_syarikat }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">No. Pendaftaran</div>
                                                <div class="info-value">{{ $application->no_pendaftaran_perniagaan_syarikat ?? 'Tiada' }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Kategori</div>
                                                <div class="info-value">{{ ucfirst($application->kategori_pemilikan ?? 'Tiada') }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Status Bumiputera</div>
                                                <div class="info-value">{{ ucfirst($application->status_bumiputera_syarikat ?? 'Tiada') }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Tarikh Pendaftaran</div>
                                                <div class="info-value">{{ $application->tarikh_pendaftaran_syarikat ? date('d/m/Y', strtotime($application->tarikh_pendaftaran_syarikat)) : 'Tiada' }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Tarikh Luput</div>
                                                <div class="info-value">{{ $application->tarikh_luput_pendaftaran ? date('d/m/Y', strtotime($application->tarikh_luput_pendaftaran)) : 'Tiada' }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Status Perniagaan</div>
                                                <div class="info-value">{{ ucfirst($application->status_perniagaan_semasa ?? 'Tiada') }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Email</div>
                                                <div class="info-value">{{ $application->alamat_emel_pejabat_syarikat }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Maklumat Perhubungan -->
                                    <div class="info-section">
                                        <h6 class="info-section-title">Maklumat Perhubungan</h6>
                                        <p class="info-section-subtitle">Nombor telefon dan maklumat hubungan</p>
                                        <div class="info-grid">
                                            <div class="info-item">
                                                <div class="info-label">Telefon Bimbit</div>
                                                <div class="info-value">{{ $application->no_telefon_bimbit_syarikat }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Telefon Pejabat</div>
                                                <div class="info-value">{{ $application->no_telefon_pejabat_syarikat }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">No. Faks</div>
                                                <div class="info-value">{{ $application->no_faks_syarikat ?? 'Tiada' }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Alamat Syarikat -->
                                    <div class="info-section">
                                        <h6 class="info-section-title">Alamat Syarikat</h6>
                                        <p class="info-section-subtitle">Alamat lengkap syarikat</p>
                                        <div class="info-grid">
                                            <div class="info-item">
                                                <div class="info-label">Alamat</div>
                                                <div class="info-value">{{ $application->alamat_semasa_syarikat }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Poskod</div>
                                                <div class="info-value">{{ $application->poskod_syarikat ?? '-' }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Daerah</div>
                                                <div class="info-value">{{ $application->daerah_syarikat ?? '-' }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Negeri</div>
                                                <div class="info-value">{{ $application->negeri_syarikat ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($application->pemegang_saham || $application->pengarah_syarikat || $application->pemunya_benefisial)
                                    <!-- Senarai Pemegang Saham, Pengarah & Pemilik Benefisial -->
                                    <div class="info-section">
                                        <h6 class="info-section-title">Senarai Pemegang Saham, Pengarah & Pemilik Benefisial</h6>
                                        <p class="info-section-subtitle">Senarai individu berkepentingan</p>

                                        @if($application->pemegang_saham)
                                            <div class="mb-3">
                                                <strong>Pemegang Saham:</strong>
                                                <div class="table-responsive mt-2">
                                                    <table class="table table-sm table-bordered">
                                                        <thead style="background-color: #E8E3F3;">
                                                            <tr>
                                                                <th>Nama</th>
                                                                <th>No. K/P</th>
                                                                <th>Peratusan (%)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach(is_array($application->pemegang_saham) ? $application->pemegang_saham : (json_decode($application->pemegang_saham, true) ?? []) as $saham)
                                                                <tr>
                                                                    <td>{{ $saham['nama'] ?? '-' }}</td>
                                                                    <td>{{ $saham['no_kad'] ?? '-' }}</td>
                                                                    <td>{{ $saham['peratus'] ?? '-' }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif

                                        @if($application->pengarah_syarikat)
                                            <div class="mb-3">
                                                <strong>Pengarah Syarikat:</strong>
                                                <div class="table-responsive mt-2">
                                                    <table class="table table-sm table-bordered">
                                                        <thead style="background-color: #E8E3F3;">
                                                            <tr>
                                                                <th>Nama</th>
                                                                <th>No. K/P</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach(is_array($application->pengarah_syarikat) ? $application->pengarah_syarikat : (json_decode($application->pengarah_syarikat, true) ?? []) as $pengarah)
                                                                <tr>
                                                                    <td>{{ $pengarah['nama'] ?? '-' }}</td>
                                                                    <td>{{ $pengarah['no_kad'] ?? '-' }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif

                                        @if($application->pemunya_benefisial)
                                            <div class="mb-3">
                                                <strong>Pemilik Benefisial:</strong>
                                                <div class="table-responsive mt-2">
                                                    <table class="table table-sm table-bordered">
                                                        <thead style="background-color: #E8E3F3;">
                                                            <tr>
                                                                <th>Nama</th>
                                                                <th>No. K/P</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach(is_array($application->pemunya_benefisial) ? $application->pemunya_benefisial : (json_decode($application->pemunya_benefisial, true) ?? []) as $benefisial)
                                                                <tr>
                                                                    <td>{{ $benefisial['nama'] ?? '-' }}</td>
                                                                    <td>{{ $benefisial['no_kad'] ?? '-' }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    @endif

                                    @if($application->aset_syarikat || $application->nama_bank || $application->penyata_untung_rugi || $application->bulan_1 || $application->bulan_2 || $application->bulan_3)
                                    <!-- Butiran Kewangan -->
                                    <div class="info-section">
                                        <h6 class="info-section-title">Butiran Kewangan</h6>
                                        <p class="info-section-subtitle">Maklumat kewangan syarikat</p>
                                        <div class="info-grid">
                                            @if($application->aset_syarikat)
                                            <div class="info-item">
                                                <div class="info-label">Aset Syarikat</div>
                                                <div class="info-value">RM {{ number_format($application->aset_syarikat, 2) }}</div>
                                            </div>
                                            @endif

                                            @if($application->nama_bank)
                                            <div class="info-item">
                                                <div class="info-label">Bank-bank</div>
                                                <div class="info-value">
                                                    @if(is_array($application->nama_bank))
                                                        {{ implode(', ', $application->nama_bank) }}
                                                    @else
                                                        {{ $application->nama_bank }}
                                                    @endif
                                                </div>
                                            </div>
                                            @endif

                                            @if($application->penyata_untung_rugi)
                                            <div class="info-item">
                                                <div class="info-label">Penyata Untung Rugi</div>
                                                <div class="info-value">
                                                    @if(is_array($application->penyata_untung_rugi))
                                                        {{ implode(', ', $application->penyata_untung_rugi) }}
                                                    @else
                                                        {{ $application->penyata_untung_rugi }}
                                                    @endif
                                                </div>
                                            </div>
                                            @endif

                                            @if($application->bulan_1 && $application->penyata_akaun_1)
                                            <div class="info-item">
                                                <div class="info-label">{{ $application->bulan_1 }}</div>
                                                <div class="info-value">RM {{ number_format($application->penyata_akaun_1, 2) }}</div>
                                            </div>
                                            @endif

                                            @if($application->bulan_2 && $application->penyata_akaun_2)
                                            <div class="info-item">
                                                <div class="info-label">{{ $application->bulan_2 }}</div>
                                                <div class="info-value">RM {{ number_format($application->penyata_akaun_2, 2) }}</div>
                                            </div>
                                            @endif

                                            @if($application->bulan_3 && $application->penyata_akaun_3)
                                            <div class="info-item">
                                                <div class="info-label">{{ $application->bulan_3 }}</div>
                                                <div class="info-value">RM {{ number_format($application->penyata_akaun_3, 2) }}</div>
                                            </div>
                                            @endif

                                            @if($application->rekod_transaksi_bulanan)
                                            <div class="info-item">
                                                <div class="info-label">Rekod Transaksi Bulanan</div>
                                                <div class="info-value">{{ $application->rekod_transaksi_bulanan }}</div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                @endif
                            </div>

                            <!-- Vesel Tab -->
                            <div class="tab-pane fade" id="vesel" role="tabpanel">
                                <!-- Butiran Vesel -->
                                <div class="info-section">
                                    <h6 class="info-section-title">Butiran Vesel</h6>
                                    <p class="info-section-subtitle">Maklumat dimensi dan spesifikasi vesel</p>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-label">Jenis Kulit</div>
                                            <div class="info-value">{{ $application->jenis_kulit ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Panjang Vesel</div>
                                            <div class="info-value">{{ $application->panjang_vesel ? $application->panjang_vesel . ' m' : 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Lebar Vesel</div>
                                            <div class="info-value">{{ $application->lebar_vesel ? $application->lebar_vesel . ' m' : 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Dalam Vesel</div>
                                            <div class="info-value">{{ $application->dalam_vesel ? $application->dalam_vesel . ' m' : 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Muatan Vesel</div>
                                            <div class="info-value">{{ $application->muatan_vesel ? $application->muatan_vesel . ' GRT' : 'Tiada' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Butiran Enjin -->
                                <div class="info-section">
                                    <h6 class="info-section-title">Butiran Enjin</h6>
                                    <p class="info-section-subtitle">Maklumat enjin vesel</p>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-label">Jenama Enjin</div>
                                            <div class="info-value">{{ $application->jenama_enjin ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Jenis Enjin</div>
                                            <div class="info-value">{{ $application->jenis_enjin ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Model Enjin</div>
                                            <div class="info-value">{{ $application->model_enjin ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Kuasa Kuda</div>
                                            <div class="info-value">{{ $application->kuasa_kuda ? $application->kuasa_kuda . ' HP' : 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">No. Enjin</div>
                                            <div class="info-value">{{ $application->no_enjin ?? 'Tiada' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="btn-action-container">
                                    <button type="button" class="btn-kembali" data-prev-tab="pemohon-tab">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn-simpan">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                    <button type="button" class="btn-hantar" data-next-tab="permohonan-tab">
                                        <i class="fas fa-paper-plane"></i> Hantar
                                    </button>
                                </div>
                            </div>

                            <!-- Permohonan Tab -->
                            <div class="tab-pane fade" id="permohonan" role="tabpanel">
                                <!-- Butiran Permohonan -->
                                <div class="info-section">
                                    <h6 class="info-section-title">Butiran Permohonan</h6>
                                    <p class="info-section-subtitle">Maklumat permohonan dan kewangan</p>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-label">No. Lesen SKL</div>
                                            <div class="info-value">{{ $application->no_lesen_skl ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Anggaran Kos Projek</div>
                                            <div class="info-value">{{ $application->anggaran_kos_projek ? 'RM ' . number_format($application->anggaran_kos_projek, 2) : 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Punca Kewangan</div>
                                            <div class="info-value">{{ $application->punca_kewangan ?? 'Tiada' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Maklumat Limbungan -->
                                <div class="info-section">
                                    <h6 class="info-section-title">Maklumat Limbungan</h6>
                                    <p class="info-section-subtitle">Lokasi dan butiran limbungan</p>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-label">Nama Limbungan</div>
                                            <div class="info-value">{{ $application->nama_limbungan ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Negeri Limbungan</div>
                                            <div class="info-value">{{ $application->negeri_limbungan ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Daerah Limbungan</div>
                                            <div class="info-value">{{ $application->daerah_limbungan ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Poskod Limbungan</div>
                                            <div class="info-value">{{ $application->poskod_limbungan ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item" style="grid-column: span 2;">
                                            <div class="info-label">Alamat Limbungan</div>
                                            <div class="info-value">{{ $application->alamat_limbungan ?? 'Tiada' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="btn-action-container">
                                    <button type="button" class="btn-kembali" data-prev-tab="vesel-tab">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn-simpan">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                    <button type="button" class="btn-hantar" data-next-tab="dokumen-tab">
                                        <i class="fas fa-paper-plane"></i> Hantar
                                    </button>
                                </div>
                            </div>

                            <!-- Dokumen Tab -->
                            <div class="tab-pane fade" id="dokumen" role="tabpanel">
                                <div class="info-section">
                                    <h6 class="info-section-title">Maklumat Dokumen</h6>
                                    <p class="info-section-subtitle">Senarai dokumen sokongan yang dimuat naik oleh pemohon</p>
                                    <div class="table-responsive">
                                        <table class="table table-no-border">
                                            <thead style="background-color: #e1dbff;">
                                                <tr>
                                                    <th width="5%" style="padding: 12px 15px; font-weight: 600; color: #333;">Bil</th>
                                                    <th width="40%" style="padding: 12px 15px; font-weight: 600; color: #333;">Jenis Dokumen</th>
                                                    <th width="30%" style="padding: 12px 15px; font-weight: 600; color: #333;">Nama Fail</th>
                                                    <th width="15%" style="padding: 12px 15px; font-weight: 600; color: #333;">Tarikh Muat Naik</th>
                                                    <th width="10%" style="padding: 12px 15px; font-weight: 600; color: #333;">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Geran Vesel</td>
                                                    <td>{{ $application->dokumen_surat_pengesahan_pembinaan ? basename($application->dokumen_surat_pengesahan_pembinaan) : '-' }}</td>
                                                    <td>{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                    <td class="text-center">
                                                        @if($application->dokumen_surat_pengesahan_pembinaan)
                                                            <a href="{{ asset('storage/' . $application->dokumen_surat_pengesahan_pembinaan) }}"
                                                               class="btn btn-sm"
                                                               style="background-color: #3C2387; color: white; width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                               target="_blank"
                                                               title="Lihat">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ asset('storage/' . $application->dokumen_surat_pengesahan_pembinaan) }}"
                                                               class="btn btn-sm btn-success"
                                                               style="width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                               download
                                                               title="Muat Turun">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>Surat Kelulusan Pembelian Lesen</td>
                                                    <td>{{ $application->dokumen_lesen_pendudukan_sementara ? basename($application->dokumen_lesen_pendudukan_sementara) : '-' }}</td>
                                                    <td>{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                    <td class="text-center">
                                                        @if($application->dokumen_lesen_pendudukan_sementara)
                                                            <a href="{{ Storage::url($application->dokumen_lesen_pendudukan_sementara) }}"
                                                               class="btn btn-sm"
                                                               style="background-color: #3C2387; color: white; width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                               target="_blank"
                                                               title="Lihat">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ Storage::url($application->dokumen_lesen_pendudukan_sementara) }}"
                                                               class="btn btn-sm btn-success"
                                                               style="width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                               download
                                                               title="Muat Turun">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>Surat Jual Beli / Akuan Sumpah</td>
                                                    <td>{{ $application->dokumen_lesen_skl ? basename($application->dokumen_lesen_skl) : '-' }}</td>
                                                    <td>{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                    <td class="text-center">
                                                        @if($application->dokumen_lesen_skl)
                                                            <a href="{{ Storage::url($application->dokumen_lesen_skl) }}"
                                                               class="btn btn-sm"
                                                               style="background-color: #3C2387; color: white; width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                               target="_blank"
                                                               title="Lihat">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ Storage::url($application->dokumen_lesen_skl) }}"
                                                               class="btn btn-sm btn-success"
                                                               style="width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                               download
                                                               title="Muat Turun">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="btn-action-container">
                                    <button type="button" class="btn-kembali" data-prev-tab="permohonan-tab">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn-simpan">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                    <button type="button" class="btn-hantar" data-next-tab="rekod-kesalahan-tab">
                                        <i class="fas fa-paper-plane"></i> Hantar
                                    </button>
                                </div>
                            </div>

                                    <!-- Sejarah Permohonan Tab -->
                                    <div class="tab-pane fade" id="sejarah" role="tabpanel">
                                        <div class="card">
                                            <div class="card-header bg-secondary text-white">
                                                <h6 class="mb-0 text-white">Kronologi Permohonan</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="timeline">
                                                    <!-- Application Submitted -->
                                                    <div class="timeline-item mb-4">
                                                        <div class="d-flex">
                                                            <div class="flex-shrink-0">
                                                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                    <i class="fas fa-paper-plane"></i>
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3">
                                                                <h6 class="mb-1">Permohonan Diserahkan</h6>
                                                                <p class="text-muted mb-1">{{ $application->submitted_at->format('d/m/Y H:i') }}</p>
                                                                <small class="text-muted">Oleh: {{ $application->applicant_name ?? 'Pemohon' }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- FAD Review -->
                                                    @if($application->reviewed_at)
                                                    <div class="timeline-item mb-4">
                                                        <div class="d-flex">
                                                            <div class="flex-shrink-0">
                                                                <div class="bg-{{ $application->status === 'approved' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'warning') }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                    <i class="fas fa-{{ $application->status === 'approved' ? 'check' : ($application->status === 'rejected' ? 'times' : 'clock') }}"></i>
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3">
                                                                <h6 class="mb-1">Semakan FAD - {{ $application->status === 'approved' ? 'Lulus' : ($application->status === 'rejected' ? 'Ditolak' : 'Dalam Semakan') }}</h6>
                                                                <p class="text-muted mb-1">{{ $application->reviewed_at->format('d/m/Y H:i') }}</p>
                                                                <small class="text-muted">Oleh: {{ $application->reviewer->name ?? 'Pegawai FAD' }}</small>
                                                                @if($application->review_notes)
                                                                    <div class="mt-2">
                                                                        <strong>Ulasan:</strong>
                                                                        <div class="bg-light p-2 rounded mt-1">{{ $application->review_notes }}</div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    
                                                    <!-- KDP Review (if exists) -->
                                                    @if($application->kdp_reviewed_at ?? false)
                                                    <div class="timeline-item mb-4">
                                                        <div class="d-flex">
                                                            <div class="flex-shrink-0">
                                                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                    <i class="fas fa-users"></i>
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3">
                                                                <h6 class="mb-1">Sokongan KDP - {{ ($application->kdp_status ?? 'pending') === 'disokong' ? 'Disokong' : (($application->kdp_status ?? 'pending') === 'tidak_disokong' ? 'Tidak Disokong' : 'Menunggu') }}</h6>
                                                                <p class="text-muted mb-1">{{ $application->kdp_reviewed_at->format('d/m/Y H:i') }}</p>
                                                                <small class="text-muted">Oleh: {{ $application->kdp_reviewer->name ?? 'Pegawai KDP' }}</small>
                                                                @if($application->kdp_notes ?? false)
                                                                    <div class="mt-2">
                                                                        <strong>Ulasan:</strong>
                                                                        <div class="bg-light p-2 rounded mt-1">{{ $application->kdp_notes }}</div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    
                                                    <!-- PPW Review (if exists) -->
                                                    @if($application->ppw_reviewed_at ?? false)
                                                    <div class="timeline-item mb-4">
                                                        <div class="d-flex">
                                                            <div class="flex-shrink-0">
                                                                <div class="bg-purple text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                    <i class="fas fa-gavel"></i>
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3">
                                                                <h6 class="mb-1">Semakan PPW - {{ ($application->ppw_status ?? 'pending') === 'lulus' ? 'Lulus' : (($application->ppw_status ?? 'pending') === 'ditolak' ? 'Ditolak' : 'Menunggu') }}</h6>
                                                                <p class="text-muted mb-1">{{ $application->ppw_reviewed_at->format('d/m/Y H:i') }}</p>
                                                                <small class="text-muted">Oleh: {{ $application->ppw_reviewer->name ?? 'Pegawai PPW' }}</small>
                                                                @if($application->ppw_notes ?? false)
                                                                    <div class="mt-2">
                                                                        <strong>Ulasan:</strong>
                                                                        <div class="bg-light p-2 rounded mt-1">{{ $application->ppw_notes }}</div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                            </div>

                            <!-- Rekod Kesalahan Tab -->
                            <div class="tab-pane fade" id="rekod-kesalahan" role="tabpanel">
                                <div class="card">
                                    <div class="card-header bg-danger text-white">
                                        <h6 class="mb-0 text-white">Rekod Kesalahan</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted">Tiada rekod kesalahan bagi permohonan ini.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Laporan LPI Tab -->
                            <div class="tab-pane fade" id="laporan-lpi" role="tabpanel">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0 text-white">Laporan Lawatan Pemeriksaan dan Inspeksi (LPI)</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted">Laporan LPI akan dipaparkan di sini setelah pemeriksaan vesel dilakukan.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Laporan Kelulusan Tab -->
                            <div class="tab-pane fade" id="laporan-kelulusan" role="tabpanel">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0 text-white">Laporan Kelulusan</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted">Laporan kelulusan akan dijana setelah permohonan diluluskan.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Permohonan Tab -->
                            <div class="tab-pane fade" id="status-permohonan" role="tabpanel">
                                <div class="info-section">
                                    <h6 class="info-section-title">Status Permohonan</h6>
                                    <p class="info-section-subtitle">Penjejakan status permohonan dari awal sehingga keputusan dibuat</p>

                                    <div class="d-flex justify-content-end mb-3">
                                        <button class="btn btn-sm" style="background-color: #3C2387; color: white; padding: 8px 20px;">
                                            <i class="fas fa-print"></i> Cetak
                                        </button>
                                    </div>

                                    <!-- HANTAR PERMOHONAN -->
                                    <div class="status-card">
                                        <div class="status-card-header">
                                            <div class="status-card-title">HANTAR PERMOHONAN OLEH PEMOHON ( , PERAK)</div>
                                            <div class="status-card-date">
                                                {{ $application->submitted_at ? $application->submitted_at->format('d M Y, h:i A') : '21 AUG 2025, 09:15 AM' }}
                                                <i class="fas fa-chevron-right ms-2"></i>
                                            </div>
                                        </div>
                                        <div class="status-card-body">
                                            <div class="status-card-row">
                                                <span class="status-card-label">Status</span>
                                                <span class="status-card-colon">:</span>
                                                <span class="status-card-value">DIHANTAR</span>
                                            </div>
                                            <div class="status-card-row">
                                                <span class="status-card-label">Ulasan</span>
                                                <span class="status-card-colon">:</span>
                                                <span class="status-card-value">PERMOHONAN DITERIMA SISTEM.</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SEMAKAN DOKUMEN -->
                                    @if($application->reviewed_at)
                                    <div class="status-card">
                                        <div class="status-card-header">
                                            <div class="status-card-title">SEMAKAN DOKUMEN OLEH PEMBANTU PERIKANAN DAERAH (BALING , PERAK)</div>
                                            <div class="status-card-date">
                                                {{ $application->reviewed_at->format('d M Y, h:i A') }}
                                                <i class="fas fa-chevron-right ms-2"></i>
                                            </div>
                                        </div>
                                        <div class="status-card-body">
                                            <div class="status-card-row">
                                                <span class="status-card-label">Status</span>
                                                <span class="status-card-colon">:</span>
                                                <span class="status-card-value">{{ $application->status === 'approved' ? 'LENGKAP' : 'TIDAK LENGKAP' }}</span>
                                            </div>
                                            <div class="status-card-row">
                                                <span class="status-card-label">Ulasan</span>
                                                <span class="status-card-colon">:</span>
                                                <span class="status-card-value">{{ $application->review_notes ?? 'SEMUA DOKUMEN LENGKAP & SAH.' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- JADUAL PEMERIKSAAN -->
                                    @if($application->kdp_reviewed_at ?? false)
                                    <div class="status-card">
                                        <div class="status-card-header">
                                            <div class="status-card-title">JADUAL PEMERIKSAAN OLEH KETUA DAERAH PERIKANAN (BALING , PERAK)</div>
                                            <div class="status-card-date">
                                                {{ $application->kdp_reviewed_at->format('d M Y, h:i A') }}
                                                <i class="fas fa-chevron-right ms-2"></i>
                                            </div>
                                        </div>
                                        <div class="status-card-body">
                                            <div class="status-card-row">
                                                <span class="status-card-label">Status</span>
                                                <span class="status-card-colon">:</span>
                                                <span class="status-card-value">DIJADUALKAN</span>
                                            </div>
                                            <div class="status-card-row">
                                                <span class="status-card-label">Ulasan</span>
                                                <span class="status-card-colon">:</span>
                                                <span class="status-card-value">{{ $application->kdp_notes ?? 'PEMERIKSAAN 12 SEP 2025, 10:00 PAGI.' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="btn-action-container">
                                        <button type="button" class="btn-kembali" data-prev-tab="laporan-kelulusan-tab">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn-seterusnya" data-next-tab="tindakan-tab">
                                            Seterusnya <i class="fas fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Tindakan Tab -->
                            <div class="tab-pane fade" id="tindakan" role="tabpanel">
                                <!-- FAD Review Section -->
                                <div class="review-section">
                                    <h5 class="text-primary mb-3">
                                        @if($application->appeal_status === 'pending')
                                            Semakan Rayuan FAD
                                        @else
                                            Semakan FAD
                                        @endif
                                    </h5>
                                    <form id="review-form">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label required">
                                                <strong>
                                                    @if($application->appeal_status === 'pending')
                                                        Semakan
                                                    @else
                                                        Semakan
                                                    @endif
                                                </strong>
                                            </label>
                                            <p class="text-muted small mb-2">Sila pilih semakan untuk permohonan ini</p>
                                            <div class="radio-group">
                                                <div class="radio-option">
                                                    <input type="radio" id="lengkap" name="review_status" value="lengkap" class="form-check-input" {{ $application->status === 'approved' ? 'checked' : '' }}>
                                                    <label for="lengkap" class="form-check-label">Lengkap</label>
                                                </div>
                                                <div class="radio-option">
                                                    <input type="radio" id="tidak_lengkap" name="review_status" value="tidak_lengkap" class="form-check-input" {{ $application->status === 'rejected' ? 'checked' : '' }}>
                                                    <label for="tidak_lengkap" class="form-check-label">Tidak Lengkap</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="review_notes" class="form-label required"><strong>Ulasan</strong></label>
                                            <p class="text-muted small mb-2">Sila nyatakan ulasan berkaitan dengan semakan ini</p>
                                            <textarea class="form-control" id="review_notes" name="review_notes" rows="4" placeholder="Masukkan ulasan atau komen...">{{ $application->review_notes }}</textarea>
                                        </div>

                                        <!-- Jana Surat Kelulusan KPP Section -->
                                        <div class="mb-4 p-3" style="background-color: #f8f9fa; border-left: 4px solid #3C2387; border-radius: 4px;">
                                            <h6 class="mb-2" style="color: #3C2387; font-weight: 600;">
                                                <i class="fas fa-file-alt"></i> Surat Kelulusan KPP
                                            </h6>
                                            <p class="text-muted small mb-3">
                                                Jana dan cetak surat kelulusan berserta laporan untuk dihantar kepada KPP.
                                                Sistem akan menjana nombor rujukan secara automatik.
                                            </p>
                                            @if($application->letter_generated_at)
                                                <div class="alert alert-success mb-3" style="font-size: 13px;">
                                                    <i class="fas fa-check-circle"></i>
                                                    <strong>Surat telah dijana</strong> pada {{ $application->letter_generated_at->format('d/m/Y H:i') }}
                                                    @if($application->kpp_ref_no)
                                                        <br>No. Rujukan: <strong>{{ $application->kpp_ref_no }}</strong>
                                                    @endif
                                                </div>
                                            @endif
                                            <div class="d-flex gap-2">
                                                <button type="button" id="btn-jana-cetak-surat" class="btn btn-primary" style="background-color: #3C2387; border-color: #3C2387;">
                                                    <i class="fas fa-print"></i> Jana dan Cetak Surat Beserta Laporan
                                                </button>
                                                @if($application->kpp_ref_no)
                                                    <a href="{{ route('pk-spt.cetak-surat', $application->id) }}"
                                                       target="_blank"
                                                       class="btn btn-outline-secondary">
                                                        <i class="fas fa-file-pdf"></i> Cetak Semula Surat
                                                    </a>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="btn-action-container">
                                            <a href="{{ route('pk-spt.senarai-tindakan') }}" class="btn-kembali">
                                                <i class="fas fa-arrow-left"></i> Kembali
                                            </a>
                                            <button type="submit" name="action" value="save_draft" class="btn-simpan">
                                                <i class="fas fa-save"></i> Simpan
                                            </button>
                                            <button type="submit" name="action" value="submit" class="btn-hantar">
                                                <i class="fas fa-paper-plane"></i> Hantar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- End White Card Container -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Tab navigation for buttons
    $('[data-next-tab]').on('click', function() {
        var nextTab = $(this).data('next-tab');
        $('#' + nextTab).tab('show');
    });

    $('[data-prev-tab]').on('click', function() {
        var prevTab = $(this).data('prev-tab');
        $('#' + prevTab).tab('show');
    });

    // Handle Simpan button
    $('.btn-simpan').on('click', function() {
        alert('Data disimpan!');
        // Add your save logic here
    });

    $('#review-form').submit(function(e) {
        e.preventDefault();
        
        var reviewStatus = $('input[name="review_status"]:checked').val();
        var reviewNotes = $('textarea[name="review_notes"]').val();
        var applicationId = '{{ $application->application_id }}';
        var action = e.originalEvent.submitter.value;
        
        if (action === 'save_draft') {
            $.ajax({
                url: '/pp-kpv-04-a/update-status/' + applicationId,
                method: 'POST',
                data: {
                    status: 'under_review',
                    review_notes: reviewNotes,
                    review_status: reviewStatus,
                    action: 'save_draft',
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        alert('Ulasan berjaya disimpan sebagai draf.');
                        location.reload();
                    }
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON?.errors;
                    if (errors) {
                        var errorMsg = Object.values(errors).flat().join('\n');
                        alert('Ralat validasi:\n' + errorMsg);
                    } else {
                        alert('Ralat berlaku. Sila cuba lagi.');
                    }
                }
            });
        } else if (action === 'submit') {
            if (!reviewStatus) {
                alert('Sila pilih status semakan (Lengkap atau Tidak Lengkap).');
                return;
            }
            
            var confirmMessage = '';
            var status = '';
            
            if (reviewStatus === 'lengkap') {
                confirmMessage = 'Adakah anda pasti untuk menghantar permohonan ini ke KDP?';
                status = 'approved';
            } else if (reviewStatus === 'tidak_lengkap') {
                confirmMessage = 'Adakah anda pasti untuk menghantar semula permohonan ini kepada pemohon?';
                status = 'rejected';
            }
            
            if (confirm(confirmMessage)) {
                $.ajax({
                    url: '/pp-kpv-04-a/update-status/' + applicationId,
                    method: 'POST',
                    data: {
                        status: status,
                        review_notes: reviewNotes,
                        review_status: reviewStatus,
                        action: 'submit',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            if (reviewStatus === 'lengkap') {
                                alert('Permohonan berjaya dihantar ke KDP untuk tindakan selanjutnya.');
                            } else {
                                alert('Permohonan berjaya dihantar semula kepada pemohon untuk pembetulan.');
                            }
                            window.location.href = '{{ route("pk-spt.senarai-tindakan") }}';
                        }
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON?.errors;
                        if (errors) {
                            var errorMsg = Object.values(errors).flat().join('\n');
                            alert('Ralat validasi:\n' + errorMsg);
                        } else {
                            alert('Ralat berlaku. Sila cuba lagi.');
                        }
                    }
                });
            }
        }
    });

    // Handle Jana dan Cetak Surat Beserta Laporan button
    $('#btn-jana-cetak-surat').on('click', function() {
        var applicationId = '{{ $application->id }}';
        var btnJanaCetak = $(this);

        // Disable button to prevent double-click
        btnJanaCetak.prop('disabled', true);
        btnJanaCetak.html('<i class="fas fa-spinner fa-spin"></i> Menjana surat...');

        // First, call janaSurat API to mark letter as generated
        $.ajax({
            url: '/pk-spt/jana-surat/' + applicationId,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Open print window with surat and laporan
                    var printUrl = '/pk-spt/cetak-surat/' + applicationId;
                    window.open(printUrl, '_blank');

                    // Show success message
                    alert('Surat dan laporan berjaya dijana.\n\n' +
                          'No. Rujukan: ' + (response.kpp_ref_no || 'akan dijana secara automatik') + '\n' +
                          'Tarikh: ' + (response.generated_at || new Date().toLocaleString('ms-MY')));

                    // Reload page to show updated status
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    alert('Ralat: ' + (response.message || 'Gagal menjana surat'));
                    btnJanaCetak.prop('disabled', false);
                    btnJanaCetak.html('<i class="fas fa-print"></i> Jana dan Cetak Surat Beserta Laporan');
                }
            },
            error: function(xhr) {
                var errorMsg = 'Ralat berlaku semasa menjana surat.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                alert(errorMsg);

                // Re-enable button
                btnJanaCetak.prop('disabled', false);
                btnJanaCetak.html('<i class="fas fa-print"></i> Jana dan Cetak Surat Beserta Laporan');
            }
        });
    });
});
</script>
@endpush