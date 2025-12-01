<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Status Permohonan - Tukar Nombor Vesel</title>
    <style>
        @page {
            margin: 2cm;
            @bottom-center {
                content: "Halaman " counter(page) " dari " counter(pages);
                font-size: 10px;
                color: #666;
            }
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }
        .header h2 {
            font-size: 14px;
            font-weight: bold;
            margin: 0 0 10px 0;
        }
        .vessel-info {
            margin-bottom: 25px;
            padding: 15px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        .vessel-info h3 {
            font-size: 14px;
            margin: 0 0 10px 0;
            color: #333;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 3px 0;
            font-size: 11px;
        }
        .info-table .label {
            font-weight: bold;
            width: 30%;
        }
        .status-section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .status-header {
            padding: 10px 0;
        }
        .status-title {
            font-size: 12px;
            font-weight: bold;
            display: inline;
        }
        .status-meta {
            font-size: 10px;
            color: #666;
            display: inline;
            margin-left: 8px;
        }
        .status-body {
            padding: 0;
        }
        .status-body .row {
            margin-bottom: 8px;
        }
        .status-body .label {
            font-weight: bold;
            font-size: 10px;
            color: #666;
            width: 35%;
            display: inline-block;
        }
        .status-body .value {
            font-size: 11px;
            color: #333;
            font-weight: 500;
        }
        .divider {
            height: 2px;
            background-color: #e9ecef;
            margin: 15px 0;
        }
        .printed-by {
            margin-top: 30px;
        }
        .printed-by .header-section {
            padding: 10px 0;
        }
        .printed-by .header-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .printed-by .body-section {
            padding: 0;
        }
        .printed-by .info-row {
            margin-bottom: 8px;
        }
        .printed-by .info-label {
            font-weight: bold;
            font-size: 10px;
            color: #666;
            width: 35%;
            display: inline-block;
        }
        .printed-by .info-value {
            font-size: 11px;
            color: #333;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM e-LESEN VESEL</h1>
        <h2>Status Permohonan - Tukar Nombor Vesel</h2>
    </div>

    <!-- Vessel Information -->
    <div class="vessel-info">
        <h3>Maklumat Vesel</h3>
        <table class="info-table">
            <tr>
                <td class="label">No. Pendaftaran Vesel (Lama):</td>
                <td>{{ $application->no_pendaftaran_vesel ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">No. Vesel Baru:</td>
                <td>{{ $application->no_vesel ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Nama Pemilik:</td>
                <td>{{ $application->nama_pemilik ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">No. Kad Pengenalan:</td>
                <td>{{ $application->no_kp ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">No. Rujukan:</td>
                <td>{{ $application->no_rujukan ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Pangkalan:</td>
                <td>{{ $application->pangkalan ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Justifikasi:</td>
                <td>{{ $application->justifikasi == 'beli' ? 'Beli Nombor Baharu' : 'Keselamatan' }}</td>
            </tr>
            <tr>
                <td class="label">Tarikh Permohonan:</td>
                <td>{{ $application->created_at ? $application->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <!-- Status History -->
    <h3 style="font-size: 14px; margin-bottom: 20px; color: #333;">Perjalanan Status Permohonan</h3>

    @php
        $statusLabels = [
            'submitted' => 'HANTAR PERMOHONAN',
            'reviewed_by_ppl' => 'SEMAKAN DOKUMEN',
            'reviewed_by_kcl' => 'SEMAKAN DOKUMEN',
            'reviewed_by_pk' => 'SEMAKAN DOKUMEN',
            'set_tarikh_lpi' => 'TETAPKAN TARIKH PEMERIKSAAN LPI',
            'sahkan_tarikh_lpi' => 'SAHKAN TARIKH PEMERIKSAAN LPI',
            'tarikh_periksa_lpi' => 'JADUAL PEMERIKSAAN',
            'laporan_lpi' => 'LAPORAN PEMERIKSAAN LPI',
            'review_lpi' => 'SEMAKAN LAPORAN LPI',
            'input_ssd_lama' => 'INPUT MAKLUMAT LESEN & GERAN (LAMA)',
            'input_resit' => 'TERIMAAN BAYARAN',
            'input_ssd_cetak_lesen' => 'PENGESAHAN BAYARAN',
            'selesai' => 'SELESAI PERMOHONAN',
        ];
        
        $roleLabels = [
            'submitted' => 'OLEH PEMOHON',
            'reviewed_by_ppl' => 'OLEH PPL/PPT/PPLD',
            'reviewed_by_kcl' => 'OLEH KCL/KCLD/KCT',
            'reviewed_by_pk' => 'OLEH PK(SPT)',
            'set_tarikh_lpi' => 'OLEH PEMOHON',
            'sahkan_tarikh_lpi' => 'OLEH FA (D)',
            'tarikh_periksa_lpi' => 'OLEH KDP',
            'laporan_lpi' => 'OLEH FA (D)',
            'review_lpi' => 'OLEH KDP',
            'input_ssd_lama' => 'OLEH KDP',
            'input_resit' => 'OLEH FA (D)',
            'input_ssd_cetak_lesen' => 'OLEH KDP',
            'selesai' => 'OLEH SISTEM',
        ];
    @endphp

    @foreach($application->statuses as $status)
        @php
            $statusKey = is_string($status->keputusan)
                ? strtolower(class_basename($status->keputusan))
                : $status->keputusan;
            $statusLabel = $statusLabels[$statusKey] ?? strtoupper(str_replace('_', ' ', $statusKey));
            $roleLabel = $roleLabels[$statusKey] ?? '';
        @endphp

        <div class="status-section">
            <div class="status-header">
                <div class="status-title">{{ $statusLabel }}</div>
                @if($roleLabel)
                    <span class="status-meta">{{ $roleLabel }} - {{ $status->created_at ? $status->created_at->format('d/m/Y H:i') : 'N/A' }}</span>
                @else
                    <span class="status-meta">{{ $status->created_at ? $status->created_at->format('d/m/Y H:i') : 'N/A' }}</span>
                @endif
            </div>
            <div class="status-body">
                <div class="row">
                    <span class="label">Status:</span>
                    <span class="value">{{ $statusLabel }}</span>
                </div>
                <div class="row">
                    <span class="label">Ulasan:</span>
                    <span class="value">{{ $status->ulasan ?: '-' }}</span>
                </div>
                <div class="row">
                    <span class="label">Nama:</span>
                    <span class="value">{{ $status->user->name ?? '-' }}</span>
                </div>
            </div>
        </div>

        <div class="divider"></div>
    @endforeach

    <!-- Current Status (if application is not completed) -->
    @if($application->workflow_step !== 'selesai')
        @php
            $currentStatusKey = $application->workflow_step;
            $currentStatusLabel = $statusLabels[$currentStatusKey] ?? strtoupper(str_replace('_', ' ', $currentStatusKey));
            $currentRoleLabel = $roleLabels[$currentStatusKey] ?? '';
        @endphp

        <div class="status-section">
            <div class="status-header">
                <div class="status-title">{{ $currentStatusLabel }}</div>
                @if($currentRoleLabel)
                    <span class="status-meta">{{ $currentRoleLabel }} - {{ $application->updated_at ? $application->updated_at->format('d/m/Y H:i') : 'N/A' }}</span>
                @else
                    <span class="status-meta">{{ $application->updated_at ? $application->updated_at->format('d/m/Y H:i') : 'N/A' }}</span>
                @endif
            </div>
            <div class="status-body">
                <div class="row">
                    <span class="label">Status:</span>
                    <span class="value">SEDANG DIPROSES</span>
                </div>
                <div class="row">
                    <span class="label">Ulasan:</span>
                    <span class="value">-</span>
                </div>
                <div class="row">
                    <span class="label">Nama:</span>
                    <span class="value">-</span>
                </div>
            </div>
        </div>
    @endif

    <div class="divider"></div>
    <div class="divider"></div>

    <!-- Printed By Section -->
    <div class="printed-by">
        <div class="header-section">
            <div class="header-title">MAKLUMAT DICETAK OLEH</div>
        </div>
        <div class="body-section">
            <div class="info-row">
                <span class="info-label">Nama Pegawai:</span>
                <span class="info-value">{{ $currentUser->name ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nama Jawatan:</span>
                <span class="info-value">{{ $currentRole }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tarikh & Masa:</span>
                <span class="info-value">{{ $currentDateTime }}</span>
            </div>
        </div>
    </div>
</body>
</html>
