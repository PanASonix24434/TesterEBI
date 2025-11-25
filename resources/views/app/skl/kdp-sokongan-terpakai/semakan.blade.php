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

        /* KDP Tindakan Tab Styles */
        .kdp-info-box {
            background-color: #e1dbff;
            padding: 15px 20px;
            border-radius: 4px;
        }
        .kdp-info-label {
            font-size: 12px;
            color: #666;
            font-weight: 500;
            margin-bottom: 5px;
            display: block;
        }
        .kdp-info-value {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }
        .kdp-section-title {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .kdp-section-subtitle {
            font-size: 12px;
            color: #999;
            margin-bottom: 15px;
        }
        .kdp-officer-table {
            border: 1px solid #dee2e6;
            margin-bottom: 15px;
        }
        .kdp-officer-table thead th {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            padding: 12px 15px;
            border: none;
        }
        .kdp-table-internal thead {
            background-color: #e1dbff;
        }
        .kdp-table-external thead {
            background-color: #fef5e1;
        }
        .kdp-officer-table tbody td {
            padding: 10px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
        }
        .kdp-officer-table tbody tr.fixed-row {
            background-color: #f8f9fa;
        }
        .kdp-officer-table .form-select-sm {
            font-size: 13px;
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
                                    Semakan Rayuan Sokongan Permohonan KDP
                                @else
                                    Sokongan Permohonan KDP
                                @endif
                            </h3>
                            <p class="text-muted">ID Permohonan: <code>{{ $application->id }}</code></p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('kdp-sokongan-terpakai.senarai-tindakan') }}">Senarai Tindakan</a></li>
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
                                        {{ $application->applicant_name ?? ($application->jenis_pemilikan === 'individu' ? $application->applicant_name : $application->nama_syarikat) }}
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
                                        <div class="semakan-info-value">{{ $application->applicant_name ?? ($application->jenis_pemilikan === 'individu' ? $application->applicant_name : $application->nama_syarikat) }}</div>
                                    </div>
                                </div>
                                <div class="semakan-info-row">
                                    <div class="semakan-info-item">
                                        <div class="semakan-info-label">Nama Pemilik</div>
                                        <div class="semakan-info-value">{{ $application->jenis_pemilikan === 'individu' ? $application->applicant_name : $application->nama_syarikat }}</div>
                                    </div>
                                    <div class="semakan-info-item">
                                        <div class="semakan-info-label">No. Kad Pengenalan / No. Pendaftaran Syarikat</div>
                                        <div class="semakan-info-value">{{ $application->jenis_pemilikan === 'individu' ? $application->ic : $application->no_pendaftaran_syarikat }}</div>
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
                                            <div class="field-value">{{ $application->applicant_name }}</div>
                                        </div>
                                        <div class="field-row">
                                            <div class="field-label">No. Kad Pengenalan</div>
                                            <div class="field-value">{{ $application->ic }}</div>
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
                                            <div class="field-value">{{ $application->email }}</div>
                                        </div>
                                    </div>

                                    <div class="section-header">
                                        Maklumat Perhubungan
                                        <div class="section-subtitle">Nombor telefon dan maklumat hubungan</div>
                                    </div>

                                    <div class="field-group-container">
                                        <div class="field-row">
                                            <div class="field-label">No. Telefon</div>
                                            <div class="field-value">{{ $application->phone ?? '-' }}</div>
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
                                        <a href="{{ route('kdp-sokongan-terpakai.senarai-tindakan') }}" class="btn-kembali">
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
                                                <div class="info-value">{{ $application->nama_syarikat }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">No. Pendaftaran</div>
                                                <div class="info-value">{{ $application->no_pendaftaran_syarikat ?? 'Tiada' }}</div>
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
                                                <div class="info-value">{{ $application->email_syarikat }}</div>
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
                                                <div class="info-value">{{ $application->telefon_syarikat }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Telefon Pejabat</div>
                                                <div class="info-value">{{ $application->telefon_syarikat }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">No. Faks</div>
                                                <div class="info-value">{{ $application->faks_syarikat ?? 'Tiada' }}</div>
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
                                            <div class="info-value">{{ $application->jenis_kulit_1 ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Panjang Vesel</div>
                                            <div class="info-value">{{ $application->panjang_vesel_1 ? $application->panjang_vesel_1 . ' m' : 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Lebar Vesel</div>
                                            <div class="info-value">{{ $application->lebar_vesel_1 ? $application->lebar_vesel_1 . ' m' : 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Dalam Vesel</div>
                                            <div class="info-value">{{ $application->kedalaman_vesel_1 ? $application->kedalaman_vesel_1 . ' m' : 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Muatan Vesel</div>
                                            <div class="info-value">{{ $application->muatan_vesel_1 ? $application->muatan_vesel_1 . ' GRT' : 'Tiada' }}</div>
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
                                            <div class="info-value">{{ $application->jenama_enjin_1 ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Jenis Enjin</div>
                                            <div class="info-value">{{ $application->jenis_enjin_1 ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Model Enjin</div>
                                            <div class="info-value">{{ $application->model_enjin_1 ?? 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Kuasa Kuda</div>
                                            <div class="info-value">{{ $application->kuasa_kuda_1 ? $application->kuasa_kuda_1 . ' HP' : 'Tiada' }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">No. Enjin</div>
                                            <div class="info-value">{{ $application->no_enjin_1 ?? 'Tiada' }}</div>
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
                                                    <td>{{ $application->dokumen_surat_jual_beli ? basename($application->dokumen_surat_jual_beli) : '-' }}</td>
                                                    <td>{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                    <td class="text-center">
                                                        @if($application->dokumen_surat_jual_beli)
                                                            <a href="{{ asset('storage/' . $application->dokumen_surat_jual_beli) }}"
                                                               class="btn btn-sm"
                                                               style="background-color: #3C2387; color: white; width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                               target="_blank"
                                                               title="Lihat">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ asset('storage/' . $application->dokumen_surat_jual_beli) }}"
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
                                                    <td>{{ $application->dokumen_salinan_lesen_skl ? basename($application->dokumen_salinan_lesen_skl) : '-' }}</td>
                                                    <td>{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                    <td class="text-center">
                                                        @if($application->dokumen_salinan_lesen_skl)
                                                            <a href="{{ Storage::url($application->dokumen_salinan_lesen_skl) }}"
                                                               class="btn btn-sm"
                                                               style="background-color: #3C2387; color: white; width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                               target="_blank"
                                                               title="Lihat">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ Storage::url($application->dokumen_salinan_lesen_skl) }}"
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
                                                    <td>{{ $application->dokumen_buku_lesen_geran ? basename($application->dokumen_buku_lesen_geran) : '-' }}</td>
                                                    <td>{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                    <td class="text-center">
                                                        @if($application->dokumen_buku_lesen_geran)
                                                            <a href="{{ Storage::url($application->dokumen_buku_lesen_geran) }}"
                                                               class="btn btn-sm"
                                                               style="background-color: #3C2387; color: white; width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                               target="_blank"
                                                               title="Lihat">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ Storage::url($application->dokumen_buku_lesen_geran) }}"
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
                                                                <p class="text-muted mb-1">{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y H:i') : '-' }}</p>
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
                                                                <p class="text-muted mb-1">{{ $application->reviewed_at ? $application->reviewed_at->format('d/m/Y H:i') : '-' }}</p>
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
                                                                <p class="text-muted mb-1">{{ $application->kdp_reviewed_at ? $application->kdp_reviewed_at->format('d/m/Y H:i') : '-' }}</p>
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
                                                                <p class="text-muted mb-1">{{ $application->ppw_reviewed_at ? $application->ppw_reviewed_at->format('d/m/Y H:i') : '-' }}</p>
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
                                @include('app.skl.terpakai._partials.laporan-lpi-tab', ['application' => $application, 'readOnly' => true])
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
                                @php
                                    // Check if this is second review (after LPI completion)
                                    $lpiRecord = \App\Models\BorangLpiTerpakai::where('application_id', $application->id)->first();
                                    $isSecondReview = $lpiRecord && $lpiRecord->status === 'completed' && $lpiRecord->inspection_result === 'lulus';

                                    // Get tracking data for displaying previous confirmation
                                    $tracking = \App\Models\InspectionDateTracking::where('application_id', $application->id)->first();
                                @endphp

                                <!-- KDP Tindakan Section -->
                                @if($isSecondReview)
                                    <h5 class="text-dark mb-2" style="font-weight: 600;">Tindakan: Semakan Kedua Selepas Pemeriksaan LPI</h5>
                                    <p class="text-muted small mb-4">Pemeriksaan vesel telah selesai dengan keputusan LULUS. Sila beri sokongan dan ulasan.</p>
                                @else
                                    <h5 class="text-dark mb-2" style="font-weight: 600;">Tindakan: Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai</h5>
                                    <p class="text-muted small mb-4">Sahkan atau pinda tarikh dan cadangan lokasi pemeriksaan, serta tetapkan pegawai mengikut peranan.</p>
                                @endif

                                <form id="kdp-confirmation-form" action="{{ route('permohonanperolehanveselskl.terpakai.kdp.borang-lpi.submit-confirmation', $application->id) }}" method="POST">
                                    @csrf

                                    <!-- Display FA's Proposed Date & Location -->
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="kdp-info-box">
                                                <label class="kdp-info-label">Tarikh & Masa Cadangan</label>
                                                <div class="kdp-info-value">{{ $application->lpi_1_inspection_date ? \Carbon\Carbon::parse($application->lpi_1_inspection_date)->format('d M Y, H:i A') : 'Tidak ditetapkan' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="kdp-info-box">
                                                <label class="kdp-info-label">Lokasi Cadangan</label>
                                                <div class="kdp-info-value">{{ $application->inspection_location ?? 'Tidak ditetapkan' }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pengesahan Tarikh -->
                                    @if($isSecondReview)
                                        {{-- Read-only display for second review --}}
                                        <div class="mb-4">
                                            <label class="form-label"><strong>Pengesahan Tarikh (Terdahulu)</strong></label>
                                            <div class="kdp-info-box" style="background-color: #e8f5e9;">
                                                <div class="d-flex justify-content-between">
                                                    <span><strong>Status:</strong> {{ $tracking->date_confirmation_status === 'sah' ? 'Sah' : 'Pinda' }}</span>
                                                    <span><strong>Tarikh:</strong> {{ $tracking->kdp_confirmed_date ? \Carbon\Carbon::parse($tracking->kdp_confirmed_date)->format('d M Y, H:i A') : '-' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        {{-- Editable for first review --}}
                                        <div class="mb-4">
                                            <label class="form-label"><strong>Pengesahan Tarikh <span class="text-danger">*</span></strong></label>
                                            <p class="text-muted small mb-2">Sahkan tarikh cadangan ataupun pilih untuk meminda tarikh pemeriksaan vesel</p>
                                            <div class="d-flex gap-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="date_confirmation" id="date_sah" value="sah" checked>
                                                    <label class="form-check-label" for="date_sah">Sah</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="date_confirmation" id="date_pinda" value="pinda">
                                                    <label class="form-check-label" for="date_pinda">Pinda</label>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if(!$isSecondReview)
                                    <!-- Pinda Tarikh (Hidden by default) -->
                                    <div id="pinda-tarikh-section" class="mb-4" style="display: none;">
                                        <label class="form-label"><strong>Pinda Tarikh Pemeriksaan <span class="text-danger">*</span></strong></label>
                                        <p class="text-muted small mb-2">Pilih tarikh baharu pemeriksaan</p>
                                        <input type="datetime-local" class="form-control" name="inspection_date_new" id="inspection_date_new">
                                    </div>

                                    <!-- Hidden field for actual inspection date -->
                                    <input type="hidden" name="inspection_date" id="inspection_date" value="{{ $application->lpi_1_inspection_date }}">
                                    @endif

                                    <!-- Pengesahan Lokasi -->
                                    @if($isSecondReview)
                                        {{-- Read-only display for second review --}}
                                        <div class="mb-4">
                                            <label class="form-label"><strong>Pengesahan Lokasi (Terdahulu)</strong></label>
                                            <div class="kdp-info-box" style="background-color: #e8f5e9;">
                                                <div class="d-flex justify-content-between">
                                                    <span><strong>Status:</strong> {{ $tracking->location_confirmation_status === 'sah' ? 'Sah' : 'Pinda' }}</span>
                                                    <span><strong>Lokasi:</strong> {{ $application->inspection_location ?? '-' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        {{-- Editable for first review --}}
                                        <div class="mb-4">
                                            <label class="form-label"><strong>Pengesahan Lokasi Pemeriksaan <span class="text-danger">*</span></strong></label>
                                            <p class="text-muted small mb-2">Sahkan lokasi cadangan ataupun pilih untuk meminda lokasi pemeriksaan vesel</p>
                                            <div class="d-flex gap-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="location_confirmation" id="location_sah" value="sah" checked>
                                                    <label class="form-check-label" for="location_sah">Sah</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="location_confirmation" id="location_pinda" value="pinda">
                                                    <label class="form-check-label" for="location_pinda">Pinda</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Pinda Lokasi (Hidden by default) -->
                                        <div id="pinda-lokasi-section" class="mb-4" style="display: none;">
                                            <label class="form-label"><strong>Pinda Lokasi Pemeriksaan <span class="text-danger">*</span></strong></label>
                                            <p class="text-muted small mb-2">Pilih lokasi baharu pemeriksaan</p>
                                            <select class="form-select" name="inspection_location" id="inspection_location">
                                                <option value="">Sila pilih tempat pemeriksaan</option>
                                                <option value="Pelabuhan Klang">Pelabuhan Klang</option>
                                                <option value="Pelabuhan Pulau Pinang">Pelabuhan Pulau Pinang</option>
                                                <option value="Pelabuhan Tanjung Pelepas">Pelabuhan Tanjung Pelepas</option>
                                                <option value="Pelabuhan Kuantan">Pelabuhan Kuantan</option>
                                                <option value="Pelabuhan Kemaman">Pelabuhan Kemaman</option>
                                                <option value="Pelabuhan Kuching">Pelabuhan Kuching</option>
                                                <option value="Pelabuhan Bintulu">Pelabuhan Bintulu</option>
                                                <option value="Pelabuhan Miri">Pelabuhan Miri</option>
                                                <option value="Pelabuhan Kota Kinabalu">Pelabuhan Kota Kinabalu</option>
                                                <option value="Pelabuhan Sandakan">Pelabuhan Sandakan</option>
                                                <option value="Pelabuhan Tawau">Pelabuhan Tawau</option>
                                            </select>
                                        </div>
                                    @endif

                                    <!-- Penetapan Pegawai -->
                                    @if($isSecondReview)
                                        {{-- Read-only display for second review --}}
                                        <div class="mb-4">
                                            <h6 class="kdp-section-title">A. Penugasan (Dalam Sistem) - Terdahulu</h6>
                                            <div class="kdp-info-box" style="background-color: #e8f5e9;">
                                                <table class="table table-sm mb-0">
                                                    <thead style="background-color: #c8e6c9;">
                                                        <tr>
                                                            <th>Peranan</th>
                                                            <th>Pegawai</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if($tracking && $tracking->assigned_officers)
                                                            @foreach($tracking->assigned_officers ?? [] as $officer)
                                                                @if($officer['type'] === 'internal')
                                                                <tr>
                                                                    <td>{{ $officer['peranan'] }}</td>
                                                                    <td>{{ \App\Models\User::find($officer['pegawai_id'])->name ?? '-' }}</td>
                                                                </tr>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <tr><td colspan="2" class="text-muted">Tiada data</td></tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <h6 class="kdp-section-title">B. Penugasan (Luar Sistem) - Terdahulu</h6>
                                            <div class="kdp-info-box" style="background-color: #fff9e6;">
                                                <table class="table table-sm mb-0">
                                                    <thead style="background-color: #fff3cd;">
                                                        <tr>
                                                            <th>Peranan</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Emel</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if($tracking && $tracking->assigned_officers)
                                                            @php
                                                                $externalOfficers = collect($tracking->assigned_officers ?? [])->where('type', 'external');
                                                            @endphp
                                                            @if($externalOfficers->count() > 0)
                                                                @foreach($externalOfficers as $officer)
                                                                <tr>
                                                                    <td>{{ $officer['peranan'] }}</td>
                                                                    <td>{{ $officer['nama'] }}</td>
                                                                    <td>{{ $officer['email'] }}</td>
                                                                </tr>
                                                                @endforeach
                                                            @else
                                                                <tr><td colspan="3" class="text-muted">Tiada data</td></tr>
                                                            @endif
                                                        @else
                                                            <tr><td colspan="3" class="text-muted">Tiada data</td></tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        {{-- Editable for first review --}}
                                        <div class="mb-4">
                                            <!-- A. Penugasan (Dalam Sistem) -->
                                            <div class="mb-4">
                                                <h6 class="kdp-section-title">A. Penugasan (Dalam Sistem)</h6>
                                                <p class="kdp-section-subtitle">Dua baris tetap untuk Pegawai Pemeriksa, diikuti baris dinamik untuk peranan lain.</p>

                                                <table class="table kdp-officer-table kdp-table-internal">
                                                    <thead>
                                                        <tr>
                                                            <th width="30%">Peranan</th>
                                                            <th width="60%">Pegawai</th>
                                                            <th width="10%">Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="internal-officers-tbody">
                                                        <tr class="fixed-row">
                                                            <td><strong>Pegawai Pemeriksa 1 <span class="text-danger">*</span></strong></td>
                                                            <td>
                                                                <select class="form-select form-select-sm" name="officer_pegawai[]" required>
                                                                    <option value="">Sila pilih pegawai</option>
                                                                    @foreach($officers ?? [] as $officer)
                                                                        <option value="{{ $officer->id }}">{{ $officer->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <input type="hidden" name="officer_peranan[]" value="Pegawai Pemeriksa 1">
                                                                <input type="hidden" name="officer_type[]" value="internal">
                                                            </td>
                                                            <td><button type="button" class="btn btn-sm btn-danger" disabled><i class="fas fa-trash"></i></button></td>
                                                        </tr>
                                                        <tr class="fixed-row">
                                                            <td><strong>Pegawai Pemeriksa 2 <span class="text-danger">*</span></strong></td>
                                                            <td>
                                                                <select class="form-select form-select-sm" name="officer_pegawai[]" required>
                                                                    <option value="">Sila pilih pegawai</option>
                                                                    @foreach($officers ?? [] as $officer)
                                                                        <option value="{{ $officer->id }}">{{ $officer->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <input type="hidden" name="officer_peranan[]" value="Pegawai Pemeriksa 2">
                                                                <input type="hidden" name="officer_type[]" value="internal">
                                                            </td>
                                                            <td><button type="button" class="btn btn-sm btn-danger" disabled><i class="fas fa-trash"></i></button></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <button type="button" id="btn-add-internal" class="btn btn-sm btn-outline-primary"><i class="fas fa-plus"></i> Tambah Peranan (Dalam Sistem)</button>
                                            </div>

                                        <!-- B. Penugasan (Luar Sistem) -->
                                        <div class="mb-4">
                                            <h6 class="kdp-section-title">B. Penugasan (Luar Sistem)</h6>
                                            <p class="kdp-section-subtitle">Pilih peranan — pilih nama pegawai — masukkan emel. Semua baris adalah dinamik.</p>

                                            <table class="table kdp-officer-table kdp-table-external">
                                                <thead>
                                                    <tr>
                                                        <th width="25%">Peranan</th>
                                                        <th width="35%">Nama Pegawai</th>
                                                        <th width="30%">Emel Pegawai</th>
                                                        <th width="10%">Tindakan</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="external-officers-tbody">
                                                    <!-- Dynamic rows will be added here -->
                                                </tbody>
                                            </table>
                                            <button type="button" id="btn-add-external" class="btn btn-sm btn-outline-warning"><i class="fas fa-plus"></i> Tambah Peranan (Luar Sistem)</button>
                                        </div>
                                        </div>
                                    @endif

                                    @if($isSecondReview)
                                        <!-- Sokongan for second review -->
                                        <div class="mb-4">
                                            <label class="form-label"><strong>Sokongan <span class="text-danger">*</span></strong></label>
                                            <p class="text-muted small mb-2">Nyatakan sokongan KDP terhadap permohonan ini selepas pemeriksaan LPI</p>
                                            <div class="d-flex gap-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="kdp_sokongan" id="sokongan_lulus" value="lulus" required>
                                                    <label class="form-check-label" for="sokongan_lulus">Sokong untuk Lulus</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="kdp_sokongan" id="sokongan_tolak" value="tolak" required>
                                                    <label class="form-check-label" for="sokongan_tolak">Tidak Sokong</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Ulasan for second review -->
                                        <div class="mb-4">
                                            <label for="kdp_notes_second" class="form-label"><strong>Ulasan <span class="text-danger">*</span></strong></label>
                                            <p class="text-muted small mb-2">Sila nyatakan ulasan berkaitan dengan sokongan KDP</p>
                                            <textarea class="form-control" id="kdp_notes_second" name="kdp_notes_second" rows="4" placeholder="Masukkan ulasan..." required></textarea>
                                        </div>
                                    @else
                                        <!-- Ulasan for first review -->
                                        <div class="mb-4">
                                            <label for="kdp_notes" class="form-label"><strong>Ulasan <span class="text-danger">*</span></strong></label>
                                            <p class="text-muted small mb-2">Sila nyatakan ulasan berkaitan dengan pengesahan/pindaan tarikh/lokasi ini</p>
                                            <textarea class="form-control" id="kdp_notes" name="kdp_notes" rows="4" placeholder="Masukkan ulasan...">{{ $application->kdp_notes ?? '' }}</textarea>
                                        </div>
                                    @endif

                                    <!-- Buttons -->
                                    <div class="btn-action-container">
                                        <a href="{{ route('kdp-sokongan-terpakai.senarai-tindakan') }}" class="btn-kembali">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                        @if(!$isSecondReview)
                                        <button type="submit" name="action" value="save_draft" class="btn-simpan">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                        @endif
                                        <button type="submit" name="action" value="submit" class="btn-hantar">
                                            <i class="fas fa-paper-plane"></i> {{ $isSecondReview ? 'Hantar Sokongan' : 'Hantar Pengesahan' }}
                                        </button>
                                    </div>
                                </form>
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
        var applicationId = '{{ $application->id }}';
        var action = e.originalEvent.submitter.value;
        
        if (action === 'save_draft') {
            $.ajax({
                url: '/pp-kpv-04-b/update-status/' + applicationId,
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
                    url: '/pp-kpv-04-b/update-status/' + applicationId,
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
                            window.location.href = '{{ route("kdp-sokongan-terpakai.senarai-tindakan") }}';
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

    // ===== KDP TINDAKAN TAB FUNCTIONALITY =====

    // Toggle Pinda Tarikh section
    $('input[name="date_confirmation"]').on('change', function() {
        if ($(this).val() === 'pinda') {
            $('#pinda-tarikh-section').slideDown(300);
            $('#inspection_date_new').attr('required', true);
        } else {
            $('#pinda-tarikh-section').slideUp(300);
            $('#inspection_date_new').removeAttr('required');
        }
    });

    // Toggle Pinda Lokasi section
    $('input[name="location_confirmation"]').on('change', function() {
        if ($(this).val() === 'pinda') {
            $('#pinda-lokasi-section').slideDown(300);
            $('#inspection_location').attr('required', true);
        } else {
            $('#pinda-lokasi-section').slideUp(300);
            $('#inspection_location').removeAttr('required');
        }
    });

    // Add Internal Officer Row
    var internalRowCount = 2; // Start after 2 fixed rows
    $('#btn-add-internal').on('click', function() {
        var officersOptions = '';
        @foreach($officers ?? [] as $officer)
            officersOptions += '<option value="{{ $officer->id }}">{{ $officer->name }}</option>';
        @endforeach

        var newRow = `
            <tr class="dynamic-row">
                <td>
                    <select class="form-select form-select-sm" name="officer_peranan[]" required>
                        <option value="">Sila pilih peranan</option>
                        <option value="Ketua Daerah Perikanan">Ketua Daerah Perikanan</option>
                        <option value="Pembantu Perikanan Daerah">Pembantu Perikanan Daerah</option>
                        <option value="Pegawai Pemeriksa">Pegawai Pemeriksa</option>
                    </select>
                    <input type="hidden" name="officer_type[]" value="internal">
                </td>
                <td>
                    <select class="form-select form-select-sm" name="officer_pegawai[]" required>
                        <option value="">Sila pilih pegawai</option>
                        ${officersOptions}
                    </select>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger btn-remove-internal">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#internal-officers-tbody').append(newRow);
        internalRowCount++;
    });

    // Remove Internal Officer Row
    $(document).on('click', '.btn-remove-internal', function() {
        $(this).closest('tr').remove();
        internalRowCount--;
    });

    // Add External Officer Row
    var externalRowCount = 0;
    $('#btn-add-external').on('click', function() {
        var newRow = `
            <tr class="dynamic-row">
                <td>
                    <select class="form-select form-select-sm" name="external_officer_peranan[]" required>
                        <option value="">Sila pilih peranan</option>
                        <option value="Ketua Pemeriksa">Ketua Pemeriksa</option>
                        <option value="Pembantu Pemeriksa">Pembantu Pemeriksa</option>
                        <option value="Pegawai Teknikal">Pegawai Teknikal</option>
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" name="external_officer_nama[]" placeholder="Nama pegawai" required>
                </td>
                <td>
                    <input type="email" class="form-control form-control-sm" name="external_officer_email[]" placeholder="contoh@domain.com" required>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger btn-remove-external">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#external-officers-tbody').append(newRow);
        externalRowCount++;
    });

    // Remove External Officer Row
    $(document).on('click', '.btn-remove-external', function() {
        $(this).closest('tr').remove();
        externalRowCount--;
    });

    // Handle KDP Form Submission
    $('#kdp-confirmation-form').on('submit', function(e) {
        e.preventDefault();

        var action = $(document.activeElement).val();
        var formData = $(this).serialize();

        // Update inspection_date based on confirmation choice
        var dateConfirmation = $('input[name="date_confirmation"]:checked').val();
        if (dateConfirmation === 'pinda') {
            var newDate = $('#inspection_date_new').val();
            if (!newDate) {
                alert('Sila masukkan tarikh pemeriksaan baharu.');
                return;
            }
            $('#inspection_date').val(newDate);
        }

        // Validation
        if (!$('input[name="date_confirmation"]:checked').val()) {
            alert('Sila pilih pengesahan tarikh.');
            return;
        }
        if (!$('input[name="location_confirmation"]:checked').val()) {
            alert('Sila pilih pengesahan lokasi.');
            return;
        }
        if (!$('#kdp_notes').val().trim()) {
            alert('Sila masukkan ulasan.');
            return;
        }

        // Confirm submission
        if (action === 'submit') {
            if (!confirm('Adakah anda pasti untuk menghantar pengesahan ini?')) {
                return;
            }
        }

        // Submit via AJAX
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize() + '&action=' + action,
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    window.location.href = '{{ route("kdp-sokongan-terpakai.senarai-tindakan") }}';
                }
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var errorMsg = Object.values(errors).flat().join('\n');
                    alert('Ralat validasi:\n' + errorMsg);
                } else {
                    alert('Ralat: ' + (xhr.responseJSON?.message || 'Sila cuba lagi.'));
                }
            }
        });
    });
});
</script>
@endpush