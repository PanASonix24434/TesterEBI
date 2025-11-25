<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Permohonan - {{ $application->no_rujukan }}</title>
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
            padding: 8px 12px;
            margin-bottom: 15px;
            font-weight: bold;
            text-transform: uppercase;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-primary { background: #007bff; color: white; }
        .badge-success { background: #28a745; color: white; }
        .badge-info { background: #17a2b8; color: white; }
        .badge-warning { background: #ffc107; color: #212529; }
        .badge-secondary { background: #6c757d; color: white; }
    </style>
</head>
<body>
    <!-- Include Watermark Partial -->
    @include('partials.print-watermark', ['type' => ($isOfficialReview ?? false) ? 'official' : 'general'])

    <button class="print-btn no-print" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak Dokumen
    </button>

    <!-- Header -->
    <div class="header">
        <h1>Jabatan Perikanan Malaysia</h1>
        <h2>{{ $application->application_type }}</h2>
        <p><strong>No. Rujukan: {{ $application->no_rujukan }}</strong></p>
    </div>

    <!-- Application Summary -->
    <div class="application-info">
        <div class="info-row">
            <div class="info-label">No. Rujukan Permohonan:</div>
            <div class="info-value"><strong>{{ $application->no_rujukan }}</strong></div>
        </div>
        <div class="info-row">
            <div class="info-label">No. Tetap Vesel:</div>
            <div class="info-value">{{ $application->vessel_no }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Zon:</div>
            <div class="info-value"><span class="badge badge-secondary">{{ $application->zone }}</span></div>
        </div>
        <div class="info-row">
            <div class="info-label">Tarikh Permohonan:</div>
            <div class="info-value">{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y H:i') : '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Status Semasa:</div>
            <div class="info-value">
                @if(isset($currentStatus))
                    <span class="badge badge-primary">{{ $currentStatus['stage'] }} - {{ $currentStatus['status'] }}</span>
                @else
                    <span class="badge badge-secondary">{{ $application->status ?? 'Dalam Proses' }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Applicant Information -->
    <div class="section">
        <div class="section-title">Maklumat Pemohon</div>

        @if($application->jenis_pemilikan === 'individu')
            <div class="info-row">
                <div class="info-label">Jenis Pemilikan:</div>
                <div class="info-value"><span class="badge badge-info">Individu</span></div>
            </div>
            <div class="info-row">
                <div class="info-label">Nama Penuh:</div>
                <div class="info-value">{{ $application->nama_pemilik_individu }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">No. Kad Pengenalan:</div>
                <div class="info-value">{{ $application->no_kad_pengenalan }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Umur:</div>
                <div class="info-value">{{ $application->umur }} tahun</div>
            </div>
            <div class="info-row">
                <div class="info-label">Jantina:</div>
                <div class="info-value">{{ $application->jantina }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Alamat:</div>
                <div class="info-value">
                    {{ $application->alamat_1 }}<br>
                    @if($application->alamat_2){{ $application->alamat_2 }}<br>@endif
                    {{ $application->poskod }} {{ $application->daerah }}, {{ $application->negeri }}
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Telefon Bimbit:</div>
                <div class="info-value">{{ $application->telefon_bimbit }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Telefon Pejabat:</div>
                <div class="info-value">{{ $application->telefon_pejabat ?: '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Emel:</div>
                <div class="info-value">{{ $application->alamat_emel_individu }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status Bumiputera:</div>
                <div class="info-value">
                    <span class="badge badge-{{ $application->status_bumiputera === 'ya' ? 'success' : 'secondary' }}">
                        {{ $application->status_bumiputera === 'ya' ? 'Ya' : 'Tidak' }}
                    </span>
                </div>
            </div>
        @else
            <div class="info-row">
                <div class="info-label">Jenis Pemilikan:</div>
                <div class="info-value"><span class="badge badge-info">Syarikat</span></div>
            </div>
            <div class="info-row">
                <div class="info-label">Nama Syarikat:</div>
                <div class="info-value">{{ $application->nama_pemilik_vesel_syarikat }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Kategori Pemilikan:</div>
                <div class="info-value">{{ ucwords(str_replace('_', ' ', $application->kategori_pemilikan)) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Alamat Syarikat:</div>
                <div class="info-value">
                    {{ $application->alamat_semasa_syarikat }}<br>
                    {{ $application->poskod_syarikat }} {{ $application->daerah_syarikat }}, {{ $application->negeri_syarikat }}
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Telefon Bimbit:</div>
                <div class="info-value">{{ $application->no_telefon_bimbit_syarikat }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Telefon Pejabat:</div>
                <div class="info-value">{{ $application->no_telefon_pejabat_syarikat }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">No. Faks:</div>
                <div class="info-value">{{ $application->no_faks_syarikat ?: '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Emel Pejabat:</div>
                <div class="info-value">{{ $application->alamat_emel_pejabat_syarikat }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status Bumiputera:</div>
                <div class="info-value">
                    <span class="badge badge-{{ $application->status_bumiputera_syarikat === 'ya' ? 'success' : 'secondary' }}">
                        {{ $application->status_bumiputera_syarikat === 'ya' ? 'Ya' : 'Tidak' }}
                    </span>
                </div>
            </div>
        @endif
    </div>

    <!-- Vessel Information -->
    <div class="section">
        <div class="section-title">Maklumat Vesel</div>

        <div class="info-row">
            <div class="info-label">No. Lesen SKL:</div>
            <div class="info-value">{{ $application->no_lesen_skl ?: '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Jenis Vesel:</div>
            <div class="info-value">{{ $application->jenis_vesel ?: '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Dimensi Vesel:</div>
            <div class="info-value">
                Panjang: {{ $application->panjang_vesel }} m |
                Lebar: {{ $application->lebar_vesel }} m |
                Dalam: {{ $application->dalam_vesel }} m
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">Muatan Vesel (GRT):</div>
            <div class="info-value">{{ $application->muatan_vesel }} GRT</div>
        </div>
        <div class="info-row">
            <div class="info-label">Anggaran Kos Projek:</div>
            <div class="info-value">RM {{ number_format($application->anggaran_kos_projek, 2) }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Punca Kewangan:</div>
            <div class="info-value">{{ ucwords(str_replace('_', ' ', $application->punca_kewangan)) }}</div>
        </div>
    </div>

    <!-- Engine Information -->
    @if($application->jenama_enjin)
    <div class="section">
        <div class="section-title">Maklumat Enjin</div>

        <div class="info-row">
            <div class="info-label">Jenama Enjin:</div>
            <div class="info-value">{{ $application->jenama_enjin }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Jenis Enjin:</div>
            <div class="info-value">{{ ucwords(str_replace('_', ' ', $application->jenis_enjin)) }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Model Enjin:</div>
            <div class="info-value">{{ $application->model_enjin ?: '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">No. Siri Enjin:</div>
            <div class="info-value">{{ $application->no_siri_enjin ?: '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Kuasa Enjin:</div>
            <div class="info-value">{{ $application->kuasa_enjin ?: '-' }} HP</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tahun Dibuat:</div>
            <div class="info-value">{{ $application->tahun_dibuat_enjin ?: '-' }}</div>
        </div>
    </div>
    @endif

    <!-- Jetty Information -->
    @if($application->nama_limbungan)
    <div class="section">
        <div class="section-title">Maklumat Limbungan</div>

        <div class="info-row">
            <div class="info-label">Nama Limbungan:</div>
            <div class="info-value">{{ $application->nama_limbungan }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Alamat Limbungan:</div>
            <div class="info-value">
                {{ $application->alamat_limbungan }}<br>
                {{ $application->poskod_limbungan }} {{ $application->daerah_limbungan }}, {{ $application->negeri_limbungan }}
            </div>
        </div>
    </div>
    @endif

    <!-- Footer -->
    <div style="margin-top: 50px; text-align: center; border-top: 1px solid #ddd; padding-top: 20px; color: #666;">
        <p>Dokumen ini dijana secara automatik pada {{ now()->format('d/m/Y H:i:s') }}</p>
        <p><strong>Jabatan Perikanan Malaysia</strong></p>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); };

        // Print function
        function printDocument() {
            window.print();
        }
    </script>
</body>
</html>