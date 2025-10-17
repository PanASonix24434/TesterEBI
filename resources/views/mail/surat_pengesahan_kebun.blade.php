<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8" />
    <title>Surat Pengesahan Kebun</title>
    <style>
        /* General Body */
        body {
            font-family: Arial, sans-serif;
            font-size: 16px;
            margin: 0 40px 40px 40px;
            color: #000;
        }

        /* Header */
        .header {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 30px;
        }

        .header img {
            height: 70px;
            vertical-align: middle;
        }

        .header .title {
            font-weight: bold;
            font-size: 20px;
            margin-top: 8px;
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header .subtitle {
            font-size: 14px;
            font-style: italic;
            line-height: 1.3;
        }

        /* Main title & reference */
        .main-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .reference {
            text-align: center;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px 12px;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            width: 30%;
            text-align: left;
        }

        /* Underline style for empty data */
        .underline {
            border-bottom: 1px solid #000;
            min-height: 20px;
            display: inline-block;
            width: 100%;
        }

        /* Signature block */
        .signature-block {
            margin-top: 60px;
            width: 100%;
        }

        .signature-date {
            margin-bottom: 80px;
        }

        .signature-text {
            margin-left: 0;
            line-height: 1.6;
            font-weight: bold;
        }

        /* Footer note */
        .footer-note {
            font-size: 12px;
            color: #555;
            margin-top: 80px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
    <?php
        // Use the public path instead of asset() to ensure images are accessible outside the app.
        $imageUrl = public_path('images/logo_jata_dof.jpeg');
    ?>
        <div class="title">KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN<br>JABATAN PERIKANAN MALAYSIA</div>
        <div class="subtitle">
            Jabatan Perikanan Malaysia<br>
            Akta Perikanan 1985 – Peraturan Perikanan (Kultur Kerang) 2002
        </div>
    </div>

    {{-- Document Title and Reference --}}
    <div class="main-title">Surat Pemindahan Lesen Membeli Benih Kerang</div>
    <div class="reference">Rujukan: {{ $pengesahan->no_rujukan ?? '-' }}</div>

    {{-- Details Table --}}
    <table>
        <tr>
            <th>Nama Pemohon</th>
            <td>{{ $permohonan->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Jenis Permohonan</th>
            <td>Pengesahan Lesen Membeli Benih Kerang</td>
        </tr>
        <tr>
            <th>Daerah</th>
            <td>{{ $permohonan->daerah ?? '-' }}</td>
        </tr>
        <tr>
            <th>Saiz</th>
            <td>{{ $permohonan->saiz ?? '-' }}</td>
        </tr>
        <tr>
            <th>Kuantiti</th>
            <td>{{ $permohonan->kuantiti ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tempoh Pergerakan</th>
            <td>
                Dari: {{ optional(\Carbon\Carbon::parse($pengesahan->tarikh_pergerakan_dari))->format('d/m/Y') ?? '-' }}<br>
                Hingga: {{ optional(\Carbon\Carbon::parse($pengesahan->tarikh_pergerakan_hingga))->format('d/m/Y') ?? '-' }}
            </td>
        </tr>
        <tr>
            <th>Jenis Kenderaan</th>
            <td>{{ ucfirst($pengesahan->jenis_kenderaan ?? '-') }}</td>
        </tr>
        <tr>
            <th>No. Pendaftaran Kenderaan</th>
            <td>{{ $pengesahan->no_pendaftaran_kenderaan ?? '-' }}</td>
        </tr>
        <tr>
            <th>No. PIN</th>
            <td>{{ $pengesahan->no_pin ?? '-' }}</td>
        </tr>
    </table>

    {{-- Signature section --}}
    <div class="signature-block">
        <div class="signature-date">
            Tarikh: {{ \Carbon\Carbon::now()->format('d/m/Y') }}
        </div>
        <div class="signature-text">
            ..................................................<br>
            Ketua Pengarah Perikanan<br>
            Malaysia
        </div>
    </div>

    {{-- Optional footer note --}}
    <div class="footer-note">
        Dokumen ini dijana secara elektronik dan tidak memerlukan tandatangan bertulis.
    </div>

</body>
</html>
