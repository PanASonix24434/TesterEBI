<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Notis Serah Lesen dan Geran Lama - Permohonan Tukar No. Vesel</title>
    <style>
        @page { margin: 2cm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; line-height: 1.4; color: #000; margin: 0; padding: 0; }
        .letterhead { text-align: center; margin-bottom: 30px; border-bottom: 1px solid #ccc; padding-bottom: 15px; }
        .letterhead h1 { font-size: 14px; margin: 0; font-weight: bold; }
        .letterhead h2 { font-size: 12px; margin: 5px 0; font-weight: normal; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 15px; }
        .header h1 { font-size: 16px; font-weight: bold; margin: 0 0 5px 0; text-transform: uppercase; }
        .header h2 { font-size: 14px; font-weight: bold; margin: 0 0 10px 0; }
        .header .ref-no { font-size: 12px; font-weight: bold; margin: 10px 0; }
        .date-section { text-align: right; margin: 20px 0; }
        .content { margin: 20px 0; }
        .info-section { margin-bottom: 25px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table td { padding: 6px; border: 1px solid #000; vertical-align: top; }
        .info-table td:first-child { font-weight: bold; background-color: #f8f9fa; width: 35%; }
        .notice-box { border: 2px solid #000; padding: 15px; margin: 25px 0; text-align: center; background-color: #fff3cd; }
        .notice-box h3 { font-size: 14px; font-weight: bold; margin: 0 0 10px 0; text-transform: uppercase; color: #856404; }
        .signature-section { margin-top: 40px; text-align: right; }
        .footer { position: fixed; bottom: 1cm; left: 0; right: 0; font-size: 10px; color: #666; border-top: 1px solid #ccc; padding-top: 10px; }
        .instruction-list { margin: 15px 0; padding-left: 20px; }
        .instruction-list li { margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="letterhead">
        <img src="{{ public_path('images/jata.png') }}" alt="Jata" style="height:80px;" />
        <h1>JABATAN PERIKANAN MALAYSIA</h1>
        <h2>SISTEM e-LESEN VESEL</h2>
        <p style="margin: 0; font-size: 10px;">Wisma Tani, Aras 1-6, Blok Menara 4G2, Presint 4, Pusat Pentadbiran Kerajaan Persekutuan, 62628 PUTRAJAYA</p>
    </div>

    <div class="header">
        <h2>Notis Serah Lesen dan Geran Lama</h2>
        <div class="ref-no">No. Rujukan: {{ $application->no_rujukan }}</div>
    </div>

    <div class="date-section">
        <strong>Tarikh: {{ now()->format('d/m/Y') }}</strong>
    </div>

    <div class="content">
        <div class="info-section">
            <p><strong>Kepada:</strong><br>
            {{ $application->nama_pemilik ?? 'Pemilik Vesel' }}<br>
            (Pemilik Vesel No. {{ $application->no_pendaftaran_vesel }})
            </p>
            <p style="margin-top: 20px;"><strong>Tuan/Puan,</strong></p>
            <p style="text-align: justify;">Dengan hormatnya merujuk kepada permohonan tukar nombor vesel yang telah dikemukakan oleh tuan/puan. Adalah dimaklumkan bahawa permohonan tersebut telah disemak dan dinyatakan LENGKAP. Sehubungan dengan itu, tuan/puan dikehendaki menyerahkan dokumen asal berikut:</p>
        </div>

        <div class="info-section">
            <h3 style="font-size: 12px; margin: 15px 0 10px 0; text-decoration: underline;">MAKLUMAT PERMOHONAN</h3>
            <table class="info-table">
                <tr>
                    <td>No. Rujukan Permohonan</td>
                    <td>{{ $application->no_rujukan }}</td>
                </tr>
                <tr>
                    <td>No. Vesel Semasa</td>
                    <td>{{ $application->no_pendaftaran_vesel }}</td>
                </tr>
                <tr>
                    <td>No. Vesel Baharu</td>
                    <td>{{ $application->no_vesel }}</td>
                </tr>
                <tr>
                    <td>Tarikh Permohonan</td>
                    <td>{{ optional($application->tarikh_mohon)->format('d/m/Y') ?? now()->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>Tarikh Notis</td>
                    <td>{{ now()->format('d/m/Y') }}</td>
                </tr>
            </table>
        </div>

        <div class="notice-box">
            <h3>DOKUMEN YANG PERLU DISERAHKAN</h3>
            <p style="margin: 0; font-weight: bold; color: #856404;">
                Sila serahkan dokumen asal berikut:
            </p>
        </div>

        <div class="info-section">
            <h3 style="font-size: 12px; margin: 15px 0 10px 0; text-decoration: underline;">SENARAI DOKUMEN</h3>
            <ol class="instruction-list">
                <li><strong>Lesen Vesel Asal</strong> - Dokumen asal lesen vesel dengan nombor {{ $application->no_pendaftaran_vesel }}</li>
                <li><strong>Geran Vesel Asal</strong> - Dokumen asal geran vesel dengan nombor {{ $application->no_pendaftaran_vesel }}</li>
                <li><strong>Kad Pendaftaran Nelayan</strong> - Kad pendaftaran nelayan yang masih sah</li>
                <li><strong>Dokumen Pengenalan Diri</strong> - Salinan kad pengenalan (MyKad)</li>
            </ol>
        </div>

        <div class="info-section">
            <h3 style="font-size: 12px; margin: 15px 0 10px 0; text-decoration: underline;">CARA PENYERAHAN</h3>
            <p style="text-align: justify;">Dokumen-dokumen tersebut hendaklah diserahkan kepada pejabat Jabatan Perikanan Malaysia yang terdekat dalam tempoh <strong>14 hari kerja</strong> dari tarikh notis ini dikeluarkan.</p>
            <p style="text-align: justify;">Selepas penyerahan dokumen, proses pengeluaran lesen dan geran baharu akan dimulakan.</p>
        </div>

        <p style="text-align: justify; margin: 20px 0;">Sebarang pertanyaan lanjut berkenaan notis ini boleh dikemukakan kepada pejabat yang berkaitan atau melalui sistem e-Lesen Vesel.</p>
        <p>Sekian untuk makluman dan tindakan tuan/puan.</p>
        <p style="margin-top: 15px;"><strong>Yang benar,</strong></p>
    </div>

    <div class="signature-section">
        <div style="margin-top: 50px; border-top: 1px solid #000; width: 200px; margin-left: auto;">
            <p style="margin: 10px 0 0 0; text-align: center; font-size: 11px;">
                <strong>KETUA DAERAH PERIKANAN<br>JABATAN PERIKANAN MALAYSIA</strong>
            </p>
        </div>
    </div>

    <div class="footer">
        <table style="width: 100%; font-size: 10px;">
            <tr>
                <td style="text-align: left;">Rujukan: {{ $application->no_rujukan }}</td>
                <td style="text-align: center;">Sistem e-Lesen Vesel</td>
                <td style="text-align: right;">Tarikh: {{ now()->format('d/m/Y') }} {{ now()->format('H:i') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
