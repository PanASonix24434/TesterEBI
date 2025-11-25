<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Permohonan - {{ $application->no_rujukan }}</title>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 20px; }
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            position: relative;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 18px;
            margin: 0;
            text-transform: uppercase;
        }

        .header h2 {
            font-size: 16px;
            margin: 5px 0;
            color: #666;
        }

        .application-info {
            background: #f8f9fa;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            background: #007bff;
            color: white;
            padding: 10px 12px;
            margin-bottom: 15px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
        }

        .info-row {
            display: flex;
            margin-bottom: 8px;
            border-bottom: 1px dotted #ccc;
            padding-bottom: 5px;
        }

        .info-label {
            font-weight: bold;
            width: 200px;
            flex-shrink: 0;
        }

        .info-value {
            flex: 1;
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        .print-btn:hover {
            background: #218838;
        }

        .review-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .review-table th,
        .review-table td {
            border: 1px solid #ddd;
            padding: 12px 8px;
            text-align: left;
            vertical-align: top;
        }

        .review-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            text-align: center;
        }

        .review-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }

        .badge-success { background: #28a745; color: white; }
        .badge-danger { background: #dc3545; color: white; }
        .badge-warning { background: #ffc107; color: #212529; }
        .badge-info { background: #17a2b8; color: white; }
        .badge-primary { background: #007bff; color: white; }
        .badge-secondary { background: #6c757d; color: white; }

        .stage-column {
            width: 25%;
            font-weight: bold;
        }

        .officer-column {
            width: 20%;
        }

        .status-column {
            width: 15%;
            text-align: center;
        }

        .notes-column {
            width: 25%;
        }

        .date-column {
            width: 15%;
            text-align: center;
        }

        .no-reviews {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }

        .current-status {
            background: #e9f7ff;
            border: 1px solid #007bff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .current-status h3 {
            margin: 0 0 10px 0;
            color: #007bff;
        }
    </style>
</head>
<body>
    <!-- Include Watermark Partial -->
    @include('partials.print-watermark', ['type' => 'official'])

    <button class="print-btn no-print" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak Status
    </button>

    <!-- Header -->
    <div class="header">
        <h1>Jabatan Perikanan Malaysia</h1>
        <h2>Status Permohonan Perolehan Vesel SKL</h2>
        <p><strong>No. Rujukan: {{ $application->no_rujukan }}</strong></p>
    </div>

    <!-- Application Summary -->
    <div class="application-info">
        <div class="info-row">
            <div class="info-label">No. Rujukan Permohonan:</div>
            <div class="info-value"><strong>{{ $application->no_rujukan }}</strong></div>
        </div>
        <div class="info-row">
            <div class="info-label">Nama Pemohon:</div>
            <div class="info-value">{{ $application->applicant_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Jenis Permohonan:</div>
            <div class="info-value">{{ $application->application_type }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tarikh Permohonan:</div>
            <div class="info-value">{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y H:i') : '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">No. Tetap Vesel:</div>
            <div class="info-value">{{ $application->vessel_no }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Zon:</div>
            <div class="info-value"><span class="badge badge-secondary">{{ $application->zone }}</span></div>
        </div>
    </div>

    <!-- Current Status -->
    <div class="current-status">
        @php
            // Determine current stage and status
            if ($application->status === 'draft') {
                $currentStage = 'FAD';
                $currentStatus = 'Draf';
                $statusClass = 'secondary';
            } elseif ($application->pk_spt_status === 'disokong') {
                $currentStage = 'PK-SPT';
                $currentStatus = 'Diluluskan';
                $statusClass = 'success';
            } elseif ($application->pk_spt_status === 'tidak_disokong') {
                $currentStage = 'PK-SPT';
                $currentStatus = 'Tidak Diluluskan';
                $statusClass = 'danger';
            } elseif (!$application->fa_status || $application->fa_status === 'pending') {
                $currentStage = 'FAD';
                $currentStatus = 'Dalam Proses';
                $statusClass = 'info';
            } elseif ($application->fa_status === 'disokong' && !$application->kdp_status) {
                $currentStage = 'KDP';
                $currentStatus = 'Dalam Proses';
                $statusClass = 'info';
            } elseif ($application->kdp_status === 'disokong' && !$application->ppw_status && !$application->ppn_status) {
                $currentStage = 'PPW/PPN';
                $currentStatus = 'Dalam Proses';
                $statusClass = 'info';
            } elseif (($application->ppw_status === 'disokong' || $application->ppn_status === 'disokong') && !$application->kcspt_status) {
                $currentStage = 'KC(SPT)';
                $currentStatus = 'Dalam Proses';
                $statusClass = 'info';
            } elseif ($application->kcspt_status === 'disokong' && !$application->jpls_status) {
                $currentStage = 'JPLS';
                $currentStatus = 'Dalam Proses';
                $statusClass = 'info';
            } elseif ($application->jpls_status === 'disokong' && !$application->ppl_status) {
                $currentStage = 'PPL';
                $currentStatus = 'Dalam Proses';
                $statusClass = 'info';
            } elseif ($application->ppl_status === 'disokong' && !$application->kcl_status) {
                $currentStage = 'KCL';
                $currentStatus = 'Dalam Proses';
                $statusClass = 'info';
            } elseif ($application->kcl_status === 'disokong' && !$application->pk_spt_status) {
                $currentStage = 'PK-SPT';
                $currentStatus = 'Dalam Proses';
                $statusClass = 'info';
            } else {
                $currentStage = 'PK-SPT';
                $currentStatus = 'Dalam Proses';
                $statusClass = 'info';
            }
        @endphp
        <h3>Status Semasa</h3>
        <p><strong>Tahap:</strong> {{ $currentStage }}</p>
        <p><strong>Status:</strong> <span class="badge badge-{{ $statusClass }}">{{ $currentStatus }}</span></p>
        @if($application->appeal_count > 0)
            <p><strong>Catatan:</strong> <em>Permohonan Rayuan ({{ $application->appeal_count }} kali)</em></p>
        @endif
    </div>

    <!-- Review History -->
    <div class="section">
        <div class="section-title">Sejarah Permohonan</div>

        @if(count($reviewHistory) > 0)
            <table class="review-table">
                <thead>
                    <tr>
                        <th class="stage-column">Peringkat Semakan</th>
                        <th class="officer-column">Nama Pegawai</th>
                        <th class="status-column">Status Sokongan</th>
                        <th class="notes-column">Ulasan</th>
                        <th class="date-column">Tarikh Rekod</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviewHistory as $review)
                        <tr>
                            <td class="stage-column">{{ $review['stage'] }}</td>
                            <td class="officer-column">{{ $review['officer'] }}</td>
                            <td class="status-column">
                                @php
                                    $badgeClass = 'secondary';
                                    if (in_array($review['status'], ['Disokong', 'Lulus', 'Lengkap'])) {
                                        $badgeClass = 'success';
                                    } elseif (in_array($review['status'], ['Tidak Disokong', 'Ditolak'])) {
                                        $badgeClass = 'danger';
                                    } elseif ($review['status'] === 'Tidak Lengkap') {
                                        $badgeClass = 'warning';
                                    } elseif ($review['status'] === 'Dalam Semakan') {
                                        $badgeClass = 'info';
                                    }
                                @endphp
                                <span class="badge badge-{{ $badgeClass }}">{{ $review['status'] }}</span>
                            </td>
                            <td class="notes-column">{{ $review['notes'] }}</td>
                            <td class="date-column">{{ $review['date'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-reviews">
                <p>Belum ada sejarah semakan untuk permohonan ini.</p>
                <p>Permohonan masih dalam peringkat awal proses.</p>
            </div>
        @endif
    </div>

    <!-- Appeal Information -->
    @if($application->appeal_status)
        <div class="section">
            <div class="section-title">Maklumat Rayuan</div>

            <div class="info-row">
                <div class="info-label">Status Rayuan:</div>
                <div class="info-value">
                    <span class="badge badge-warning">{{ ucfirst($application->appeal_status) }}</span>
                </div>
            </div>

            @if($application->appeal_submitted_at)
                <div class="info-row">
                    <div class="info-label">Tarikh Rayuan:</div>
                    <div class="info-value">{{ $application->appeal_submitted_at->format('d/m/Y H:i') }}</div>
                </div>
            @endif

            @if($application->appeal_justification)
                <div class="info-row">
                    <div class="info-label">Justifikasi Rayuan:</div>
                    <div class="info-value">{{ $application->appeal_justification }}</div>
                </div>
            @endif

            @if($application->pk_spt_appeal_original_status)
                <div class="info-row">
                    <div class="info-label">Keputusan Asal PK-SPT:</div>
                    <div class="info-value">
                        <span class="badge badge-danger">{{ ucfirst(str_replace('_', ' ', $application->pk_spt_appeal_original_status)) }}</span>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Final Decision -->
    @if($application->pk_spt_reviewed_at)
        <div class="section">
            <div class="section-title">Keputusan Akhir</div>

            <div class="info-row">
                <div class="info-label">Keputusan PK-SPT:</div>
                <div class="info-value">
                    @php
                        $finalStatus = $application->pk_spt_status;
                        $badgeClass = in_array($finalStatus, ['disokong', 'diluluskan']) ? 'success' : 'danger';
                    @endphp
                    <span class="badge badge-{{ $badgeClass }}">
                        {{ $finalStatus === 'disokong' ? 'Disokong' : ($finalStatus === 'tidak_disokong' ? 'Tidak Disokong' : ucfirst($finalStatus)) }}
                    </span>
                </div>
            </div>

            @if($application->surat_keputusan_number)
                <div class="info-row">
                    <div class="info-label">No. Surat Keputusan:</div>
                    <div class="info-value"><strong>{{ $application->surat_keputusan_number }}</strong></div>
                </div>
            @endif

            @if($application->surat_keputusan_generated_at)
                <div class="info-row">
                    <div class="info-label">Tarikh Surat Keputusan:</div>
                    <div class="info-value">{{ $application->surat_keputusan_generated_at->format('d/m/Y H:i') }}</div>
                </div>
            @endif
        </div>
    @endif

    <!-- Footer -->
    <div style="margin-top: 50px; text-align: center; border-top: 1px solid #ddd; padding-top: 20px; color: #666;">
        <p>Status Permohonan dijana pada {{ now()->format('d/m/Y H:i:s') }}</p>
        <p><strong>Jabatan Perikanan Malaysia</strong></p>
        <p><em>Dokumen ini mengandungi maklumat SULIT</em></p>
    </div>

    <script>
        function printDocument() {
            window.print();
        }
    </script>
</body>
</html>