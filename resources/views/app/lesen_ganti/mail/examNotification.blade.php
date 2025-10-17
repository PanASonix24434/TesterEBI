<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Notis Pemakluman Ujian LPI bagi Penggantian Lesen</title>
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
            font-size: 11px;
            line-height: 1.3;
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
        .header .ref-no {
            font-size: 12px;
            font-weight: bold;
            margin: 10px 0;
        }
        .content {
            margin: 20px 0;
        }
        .info-section {
            margin-bottom: 25px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 4px;
            border: 1px solid #000;
            vertical-align: top;
            font-size: 10px;
        }
        .info-table td:first-child {
            font-weight: bold;
            background-color: #f8f9fa;
            width: 35%;
        }
        .notification-box {
            border: 2px solid #000;
            padding: 10px;
            margin: 15px 0;
            background-color: #f8f9fa;
            page-break-inside: avoid;
        }
        .notification-box h3 {
            font-size: 13px;
            font-weight: bold;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            text-align: center;
        }
        .action-box {
            border: 1px solid #666;
            padding: 8px;
            margin: 10px 0;
            background-color: #fff;
            page-break-inside: avoid;
        }
        .action-box h4 {
            font-size: 12px;
            font-weight: bold;
            margin: 0 0 8px 0;
            text-decoration: underline;
        }
        .page-break-before {
            page-break-before: always;
        }
        .avoid-break {
            page-break-inside: avoid;
        }
        .letterhead {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 15px;
        }
        .letterhead h1 {
            font-size: 14px;
            margin: 0;
            font-weight: bold;
        }
        .letterhead h2 {
            font-size: 12px;
            margin: 5px 0;
            font-weight: normal;
        }
        .date-section {
            text-align: right;
            margin: 20px 0;
        }
        .signature-section {
            margin-top: 40px;
            text-align: right;
        }
        .footer {
            position: fixed;
            bottom: 1cm;
            left: 0;
            right: 0;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        ol, ul {
            padding-left: 18px;
            margin: 5px 0;
        }
        li {
            margin-bottom: 2px;
            text-align: justify;
            font-size: 10px;
            line-height: 1.2;
        }
    </style>
</head>
<body>
    <div class="letterhead">
        <h1>JABATAN PERIKANAN MALAYSIA</h1>
        <h2>SISTEM e-LESEN VESEL</h2>
        <p style="margin: 0; font-size: 10px;">Wisma Tani, Aras 1-6, Blok Menara 4G2, Presint 4, Pusat Pentadbiran Kerajaan Persekutuan, 62628 PUTRAJAYA</p>
    </div>

    <div class="header">
        <h1>NOTIS PEMAKLUMAN UJIAN LPI</h1>
        <h2>Permohonan Penggantian Lesen</h2>
        <div class="ref-no">No. Rujukan: {{ $replacement->reference_number }}</div>
    </div>

    <div class="date-section">
        <strong>Tarikh: {{ now()->format('d/m/Y') }}</strong>
    </div>

    <div class="content">
        <div class="info-section">
            <p><strong>Kepada:</strong><br>
            <strong>{{ strtoupper($recipientRole) }}</strong><br>
            (Penerima Notis Pemakluman)
            </p>

            <p style="margin-top: 20px;"><strong>Tuan/Puan,</strong></p>

            <p style="text-align: justify;">
                Dengan hormatnya adalah dimaklumkan bahawa permohonan penggantian lesen
                telah disemak oleh pihak yang berkuasa. Notis ini dikeluarkan untuk makluman 
                dan tindakan seterusnya iaitu menghadiri Ujian LPI. Maklumat lanjut boleh didapati di bawah.
            </p>
        </div>

        <div class="info-section">
            <h3 style="font-size: 12px; margin: 15px 0 10px 0; text-decoration: underline;">MAKLUMAT UJIAN LPI</h3>
            <table class="info-table">
                <tr>
                    <td>No. Rujukan Permohonan</td>
                    <td>{{ $replacement->reference_number }}</td>
                </tr>
                <tr>
                    <td>No. Vesel</td>
                    <td>{{ $replacement->vessel->vessel_no }}</td>
                </tr>
                <tr>
                    <td>Tarikh Permohonan</td>
                    <td>{{ $replacement->created_at->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>Tarikh Ujian</td>
                    <td>{{ $replacement->latestExam->exam_date->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>Masa Ujian</td>
                    <td>{{ $replacement->latestExam->exam_time->format('H:i') }}</td>
                </tr>
            </table>
        </div>

        <div class="info-section avoid-break">
            <h3 style="font-size: 12px; margin: 15px 0 10px 0; text-decoration: underline;">MAKLUMAT TAMBAHAN</h3>
            <ul style="text-align: justify;">
                <li>Sila hadir di ujian tersebut pada tarikh dan masa yang telah ditetapkan</li>
                <li>Sebarang pertanyaan boleh dirujuk kepada unit yang berkaitan</li>
                <li>Notis ini dikeluarkan untuk tindakan dan makluman segera</li>
            </ul>
        </div>

        <p style="text-align: justify; margin: 20px 0;">
            Kerjasama dan tindakan segera daripada pihak tuan/puan dalam melaksanakan keputusan ini 
            amat dihargai untuk memastikan kelancaran proses pentadbiran.
        </p>

        <p>Sekian untuk makluman dan tindakan.</p>

        <p style="margin-top: 15px;"><strong>Yang benar,</strong></p>
    </div>

    <div class="signature-section">
        <div style="margin-top: 50px; border-top: 1px solid #000; width: 200px; margin-left: auto;">
            <p style="margin: 10px 0 0 0; text-align: center; font-size: 11px;">
                <strong>PENGARAH<br>
                JABATAN PERIKANAN MALAYSIA</strong>
            </p>
        </div>
    </div>

    <div class="footer">
        <table style="width: 100%; font-size: 10px;">
            <tr>
                <td style="text-align: left;">Rujukan: {{ $replacement->reference_number }}</td>
                <td style="text-align: center;">Sistem e-Lesen Vesel - Notis Pemakluman</td>
                <td style="text-align: right;">Tarikh: {{ now()->format('d/m/Y') }} {{ now()->format('H:i') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>