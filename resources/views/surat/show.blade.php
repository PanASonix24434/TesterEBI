<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 18px;
            margin-bottom: 20mm;
        }

        .content {
            font-size: 18px;
            margin-left: 50px;
            margin-right: 50px;
            margin-top: 10px;
            width: 100%;
            text-align: justify;
            page-break-inside: avoid;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .border-table {
            width: 100%;
            border: 1px solid black;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .border-table td, .border-table th {
            border: 1px solid black;
            padding: 8px;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            text-align: center;
            margin-top: 80px;
        }

        /* Updated signature-line: align left */
        .signature-line {
            margin-top: 60px;
            text-align: left;
        }

        .underline {
            display: inline-block;
            border-bottom: 1px solid #000;
            width: 80%;
            min-height: 24px;
        }
    </style>
</head>
<body>

    {{-- Logo section --}}
    <div class="header">
        <img src="{{ public_path('images/jata - Copy.png') }}" height="70" style="margin-right: 30px;">
        <img src="{{ public_path('images/dof-logo.png') }}" height="70" style="margin-left: 30px;">
        <h3>JABATAN PERIKANAN MALAYSIA</h3>
        <p>
            Akta Perikanan 1985 – Peraturan Perikanan (Kultur Kerang) 2002
        </p>
    </div>

    {{-- Content section --}}
    <div class="content">
        <h3 class="text-center" style="margin-bottom: 0;">SURAT PENGESAHAN LESEN MEMBELI BENIH KERANG</h3>
        <p class="text-center" style="margin-top: 0;">Rujukan: {{ $pengesahan->no_rujukan }}</p>

        <table class="border-table">
            <tr>
                <th>Nama Pemohon</th>
                <td class="underline">{{ $permohonan->name }}</td>
            </tr>
            <tr>
                <th>Jenis Permohonan</th>
                <td>Pengesahan Lesen Membeli Benih Kerang</td>
            </tr>
            <tr>
                <th>Daerah</th>
                <td>{{ $permohonan->daerah }}</td>
            </tr>
            <tr>
                <th>Saiz</th>
                <td>{{ $permohonan->saiz }}</td>
            </tr>
            <tr>
                <th>Kuantiti</th>
                <td>{{ $permohonan->kuantiti }}</td>
            </tr>
            <tr>
                <th>Tempoh Pergerakan</th>
                <td>
                    Dari: {{ \Carbon\Carbon::parse($pengesahan->tarikh_pergerakan_dari)->format('d/m/Y') }}<br>
                    Hingga: {{ \Carbon\Carbon::parse($pengesahan->tarikh_pergerakan_hingga)->format('d/m/Y') }}
                </td>
            </tr>
            <tr>
                <th>Jenis Kenderaan</th>
                <td>{{ ucfirst($pengesahan->jenis_kenderaan) }}</td>
            </tr>
            <tr>
                <th>No. Pendaftaran Kenderaan</th>
                <td>{{ $pengesahan->no_pendaftaran_kenderaan ?? '-' }}</td>
            </tr>
            <tr>
                <th>No. PIN</th>
                <td>{{ $pengesahan->no_pin }}</td>
            </tr>
        </table>

        {{-- Footer --}}
        <div class="signature-line">
            <p>Tarikh: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
            <p style="margin-top: 90px;">
                .................................................<br>
                Ketua Pengarah Perikanan<br>
                Malaysia
            </p>
        </div>
    </div>

</body>
</html>
