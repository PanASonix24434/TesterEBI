<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
            line-height: 1.4;
        }

        .content {
            margin-top: 10px;
            text-align: justify;
        }

        .header {
            text-align: center;
            width: 100%;
            margin-bottom: 10px;
        }

        .header img {
            display: inline-block;
            margin: 0 20px;
        }

        .border-table {
            width: 100%;
            border: 1px solid black;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .border-table th,
        .border-table td {
            border: 1px solid black;
            padding: 8px;
            font-size: 15px;
        }

        h3 {
            margin: 0;
            padding: 0;
            font-size: 20px;
        }

        h4.section-title {
            font-size: 17px;
            font-weight: bold;
            text-decoration: underline;
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .signature {
            margin-top: 60px;
            text-align: center;
        }

        .radio-line {
            display: flex;
            align-items: center;
            margin-bottom: 6px;
        }

        .radio-line strong {
            font-size: 15px;
            margin-left: 8px;
        }

        .input-area {
            border: 1px solid #000;
            height: 90px;
            margin-top: 5px;
        }

        .footer {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 11px;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
    </style>
</head>

<body>

    <div class="header">
        <img height="70" src="{{ public_path('images/jata.png') }}">
        <img height="70" src="{{ public_path('images/dof-logo.png') }}">
    </div>

    <h3 style="text-align:center;">LAPORAN PERMOHONAN</h3>
    <p style="text-align:center; margin-top:3px;">Untuk Rujukan Ketua Pengarah Perikanan</p>

    <div class="content">

        <h4 class="section-title">1. Laporan Permohonan</h4>

        <table class="border-table">
            <tr>
                <th style="width:30%">No. Permohonan</th>
                <td>{{ $app_no ?? '---' }}</td>
            </tr>
            <tr>
                <th>Tarikh Permohonan</th>
                <td>{{ $application_date ?? '---' }}</td>
            </tr>
            <tr>
                <th>Nama Pemohon</th>
                <td>{{ strtoupper($user->name ?? '---') }}</td>
            </tr>
            <tr>
                <th>No. KP / Pendaftaran</th>
                <td>{{ strtoupper($user->username ?? '---') }}</td>
            </tr>
            <tr>
                <th>Jenis Permohonan</th>
                <td>{{ strtoupper($application_type ?? '---') }}</td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td>{{ strtoupper($description ?? '---') }}</td>
            </tr>
        </table>

        <h4 class="section-title">2. Keputusan KPP</h4>

        <div class="radio-line">
            <input type="radio"> <strong>LULUS</strong>
        </div>
        <div class="radio-line">
            <input type="radio"> <strong>TIDAK LULUS</strong>
        </div>

        <h4 class="section-title">3. Ulasan KPP</h4>
        <div class="input-area"></div>

        <h4 class="section-title">4. Tandatangan KPP</h4>
        <div class="signature">
            ..................................................<br>
            (Nama KP)<br>
            Jawatan<br>
            Tarikh: ___ / ___ / ______
        </div>

    </div>

    <div class="footer">
        Laporan ini dijana secara automatik oleh Sistem eLesen.<br>
        Tiada tandatangan diperlukan bagi tujuan pengesahan elektronik.
    </div>

</body>

</html>
