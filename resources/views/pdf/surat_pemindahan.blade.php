<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8" />
    <title>Surat Pengesahan Lesen Membeli Benih Kerang</title>
    <style>
        /* Body & fonts */
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            margin: 0 40px 40px 40px;
            color: #000;
        }

        /* Header section with logos */
        .header {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 30px;
        }
        .header img {
            height: 70px;
            vertical-align: middle;
            margin: 0 25px;
        }
        .header h3 {
            margin: 10px 0 5px;
            font-weight: bold;
            font-size: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            margin: 0;
            font-size: 13px;
            font-style: italic;
            line-height: 1.3;
        }

        /* Title & reference */
        .main-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 3px;
            text-transform: uppercase;
        }
        .reference {
            text-align: center;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px 12px;
            vertical-align: top;
        }
        th {
            background-color: #f7f7f7;
            width: 30%;
            font-weight: bold;
            text-align: left;
        }
        td {
            font-weight: normal;
        }

        /* Signature block */
        .signature-block {
            margin-top: 60px;
            width: 100%;
        }
        .signature-date {
            margin-bottom: 80px;
            font-size: 14px;
        }
        .signature-text {
            font-weight: bold;
            line-height: 1.6;
            text-align: left;
        }

        /* Underline style for empty/important fields */
        .underline {
            border-bottom: 1px solid #000;
            min-height: 20px;
            display: inline-block;
            width: 100%;
        }
    </style>
</head>
<body>

    {{-- Header with logos --}}
    <div class="header">
        <img src="{{ public_path('images/jata - Copy.png') }}" alt="Logo Jata">
        <img src="{{ public_path('images/dof-logo.png') }}" alt="Logo DOF">
         <h3>KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN<br>JABATAN PERIKANAN MALAYSIA</h3>
        <p>
            Akta Perikanan 1985 – Peraturan Perikanan (Kultur Kerang) 2002
        </p>
    </div>

    {{-- Document Title and Reference --}}
    <div class="main-title">Surat Pengesahan Lesen Membeli Benih Kerang</div>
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
        <tr>
            <th>Status Pengesahan Kebun</th>
            <td>{{ ucfirst($pengesahan->status_pengesahan_kebun ?? '-') }}</td>
        </tr>
        <tr>
            <th>Tarikh Pengesahan Kebun</th>
            <td>{{ optional(\Carbon\Carbon::parse($pengesahan->tarikh_pengesahan_kebun))->format('d/m/Y') ?? '-' }}</td>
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

</body>
</html>
