<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Surat Butiran Pembelian Benih Kerang</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12pt;
            color: #000;
            margin: 40px 50px;
        }

        .header-container {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .header-container img {
            width: 220px;
            height: auto;
            margin-right: 20px;
        }

        .header-text {
            font-size: 11pt;
        }

        .header-text p {
            margin: 2px 0;
        }

        .header-text strong {
            font-size: 12pt;
        }

        .contact-info {
            font-size: 10pt;
            margin-top: 5px;
        }

        .line {
            border-top: 2px solid #000;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        h2, h4 {
            text-align: center;
            margin: 0;
        }

        h2 {
            font-size: 16pt;
            font-weight: bold;
            text-decoration: underline;
        }

        h4 {
            font-size: 14pt;
            margin-bottom: 25px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .info-table td {
            padding: 10px;
            vertical-align: top;
            border: 1px solid #000;
        }

        .info-table .label {
            width: 35%;
            font-weight: bold;
            background-color: #f0f0f0;
        }

        .signature-section {
            margin-top: 60px;
            text-align: right;
        }

        .signature-section p {
            margin: 3px 0;
        }

        .footer {
            position: fixed;
            bottom: 30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10pt;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="header-container">
        <div class="header-text">
            <p><strong>JABATAN PERIKANAN MALAYSIA</strong></p>
            <p><strong>KEMENTERIAN PERTANIAN DAN INDUSTRI MAKANAN MALAYSIA</strong></p>
            <p><i>(Department of Fisheries Malaysia, Ministry of Agriculture & Food Industry Malaysia)</i></p>
            <p><strong>BAHAGIAN BIOSEKURITI PERIKANAN</strong></p>
            <p>ARAS 3, PODIUM 2-4G2, WISMA TANI, NO. 30, PERSIARAN PERDANA, PRESINT 4, 62628 PUTRAJAYA.</p>
            <div class="contact-info">
                <p>Tel: 03-88704000 &nbsp;&nbsp; Faks: 03-88903794</p>
                <p>Portal rasmi: www.dof.gov.my &nbsp;&nbsp; E-mel: hqhelp@dof.gov.my</p>
            </div>
        </div>
    </div>

    <div class="line"></div>

    <h2>SURAT BUTIRAN PEMBELIAN</h2>
    <h4>Benih Kerang Semulajadi</h4>

    <table class="info-table">
        <tr>
            <td class="label">Nama Pemohon</td>
            <td>{{ $permohonan->name }}</td>
        </tr>
        <tr>
            <td class="label">Saiz Benih Kerang</td>
            <td>{{ $permohonan->saiz ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Kuantiti (Unit)</td>
            <td>{{ $permohonan->kuantiti ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Negeri</td>
            <td>{{ $permohonan->negeri ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Daerah</td>
            <td>{{ $permohonan->daerah ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Status Pengesahan</td>
            <td>Lulus</td>
        </tr>
        <tr>
            <td class="label">Tarikh Disemak</td>
            <td>{{ optional($permohonan->pengesahan)->tarikh_disemak ? \Carbon\Carbon::parse($permohonan->pengesahan->tarikh_disemak)->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tarikh Permohonan</td>
            <td>{{ \Carbon\Carbon::parse($permohonan->created_at)->format('d/m/Y') }}</td>
        </tr>
    </table>

    <div class="signature-section">
        <p>__________________________</p>
        <p><strong>Penolong Pengarah Perikanan Daerah</strong></p>
        <p>Tarikh: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
    </div>

    <div class="footer">
        Dicetak secara automatik melalui sistem. Tiada tandatangan diperlukan.
    </div>

</body>
</html>
