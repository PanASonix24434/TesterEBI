<!DOCTYPE html>
<html>
<head>
    <title>Surat Kelulusan KPP - {{ $application->application_id }}</title>
    <style>
        @page {
            margin: 2cm;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            width: 100px;
            height: auto;
            margin: 0 auto 10px;
            display: block;
        }
        .ministry-name {
            font-weight: bold;
            font-size: 12px;
            margin: 3px 0;
        }
        .document-title {
            font-weight: bold;
            font-size: 16px;
            margin: 15px 0 5px 0;
            text-decoration: underline;
        }
        .section-title {
            font-weight: bold;
            margin: 20px 0 10px 0;
            font-size: 13px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 12px;
        }
        .info-table .label {
            font-weight: bold;
            width: 30%;
            background-color: #f5f5f5;
        }
        .keputusan-box {
            border: 1px solid #000;
            padding: 15px;
            min-height: 50px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
            font-weight: bold;
        }
        .ulasan-box {
            border: 1px solid #000;
            padding: 15px;
            min-height: 80px;
            margin-bottom: 20px;
            font-size: 12px;
        }
        .signature-section {
            margin-top: 40px;
        }
        .signature-line {
            border-bottom: 1px solid #000;
            width: 200px;
            margin: 30px 0 5px 0;
        }
        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
        }
        .print-btn:hover {
            background: #218838;
        }
        .footer-note {
            margin-top: 30px;
            font-size: 10px;
            font-style: italic;
            text-align: center;
        }
        @media print {
            .print-btn { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak
    </button>

    <div class="header">
        <img src="{{ asset('images/jata.png') }}" alt="Jata Negara" class="logo">
        <div class="ministry-name">KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN</div>
        <div class="ministry-name">JABATAN PERIKANAN MALAYSIA</div>
        <div class="document-title">Surat Kelulusan KPP</div>
    </div>

    <!-- 1. Laporan Permohonan -->
    <div class="section-title">1. Laporan Permohonan</div>
    <table class="info-table">
        <tr>
            <td class="label">No. Rujukan</td>
            <td>{{ $application->kpp_ref_no ?? $application->application_id }}</td>
        </tr>
        <tr>
            <td class="label">Tarikh Permohonan</td>
            <td>{{ $application->created_at ? $application->created_at->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="label">Nama Pemohon</td>
            <td>{{ $application->applicant_name ?? ($application->jenis_pemilikan === 'individu' ? $application->nama_pemilik_individu : $application->nama_pemilik_vesel_syarikat) }}</td>
        </tr>
        <tr>
            <td class="label">No. KP / Pendaftaran</td>
            <td>{{ $application->jenis_pemilikan === 'individu' ? $application->no_kad_pengenalan : $application->no_pendaftaran_perniagaan_syarikat }}</td>
        </tr>
        <tr>
            <td class="label">Jenis Permohonan</td>
            <td>Lesen Vesel SKL (Bina Baru)</td>
        </tr>
    </table>

    <!-- 2. Keputusan KPP -->
    <div class="section-title">2. Keputusan KPP</div>
    <div class="keputusan-box">
        @if($application->pk_spt_status === 'disokong')
            <span style="color: #28a745;">✓ LULUS</span>
        @elseif($application->pk_spt_status === 'tidak_disokong')
            <span style="color: #dc3545;">✗ TIDAK LULUS</span>
        @else
            <span style="color: #6c757d;">- BELUM DIPUTUSKAN -</span>
        @endif
    </div>

    <!-- 3. Ulasan KPP -->
    <div class="section-title">3. Ulasan KPP</div>
    <div class="ulasan-box">
        {{ $application->pk_spt_notes ?? '' }}
    </div>

    <!-- 4. Tandatangan KPP -->
    <div class="section-title">4. Tandatangan KPP</div>
    <div class="signature-section">
        <div class="signature-line"></div>
        <div style="margin-top: 10px;">
            <strong>Jawatan:</strong>
            <div style="border-bottom: 1px solid #000; width: 300px; display: inline-block; margin-left: 10px;"></div>
        </div>
        <div style="margin-top: 10px;">
            <strong>Tarikh:</strong>
            <span style="border-bottom: 1px solid #000; padding: 0 20px;">____</span> /
            <span style="border-bottom: 1px solid #000; padding: 0 20px;">____</span> /
            <span style="border-bottom: 1px solid #000; padding: 0 40px;">________</span>
        </div>
    </div>

    <div class="footer-note">
        Laporan ini dijana secara automatik oleh Sistem eLesen. Tiada tandatangan diperlukan bagi tujuan pengesahan elektronik.
    </div>
</body>
</html>
