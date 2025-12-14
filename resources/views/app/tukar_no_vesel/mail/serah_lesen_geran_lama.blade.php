<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notis Serah Lesen dan Geran Lama - Permohonan Tukar No. Vesel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .header h1 { color: #007bff; margin-bottom: 10px; }
        .content { margin-bottom: 30px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table td { padding: 8px; border-bottom: 1px solid #eee; }
        .info-table td:first-child { font-weight: bold; width: 30%; }
        .notice-box { border-radius: 5px; padding: 15px; margin: 20px 0; background-color: #fff3cd; border: 1px solid #ffeaa7; }
        .notice-box h3 { margin-top: 0; color: #856404; }
        .footer { margin-top: 30px; font-size: 12px; color: #666; border-top: 1px solid #eee; padding-top: 20px; }
        .instruction-list { margin: 15px 0; padding-left: 20px; }
        .instruction-list li { margin-bottom: 8px; }
    </style>
    <?php /** @var \App\Models\VesselChangeApp $application */ ?>
</head>
<body>
    <div class="header">
        <img src="{{ $message->embed(public_path('images/jata.png')) }}" alt="Jata" style="height:80px;" />
        <h1>JABATAN PERIKANAN MALAYSIA</h1>
        <h2>Notis Serah Lesen dan Geran Lama</h2>
        <p><strong>No. Rujukan: {{ $application->no_rujukan }}</strong></p>
    </div>

    <div class="content">
        <p>Kepada Tuan/Puan,</p>

        <p>Dengan hormatnya merujuk kepada permohonan tukar nombor vesel yang telah dikemukakan. Adalah dimaklumkan bahawa permohonan tersebut telah disemak dan dinyatakan <strong>LENGKAP</strong>. Sehubungan dengan itu, tuan/puan dikehendaki menyerahkan dokumen asal berikut:</p>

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
                <td>Tarikh Notis</td>
                <td>{{ now()->format('d/m/Y') }}</td>
            </tr>
        </table>

        <div class="notice-box">
            <h3>DOKUMEN YANG PERLU DISERAHKAN</h3>
            <p>Sila serahkan dokumen asal berikut:</p>
            <ol class="instruction-list">
                <li><strong>Lesen Vesel Asal</strong> - Dokumen asal lesen vesel dengan nombor {{ $application->no_pendaftaran_vesel }}</li>
                <li><strong>Geran Vesel Asal</strong> - Dokumen asal geran vesel dengan nombor {{ $application->no_pendaftaran_vesel }}</li>
                <li><strong>Kad Pendaftaran Nelayan</strong> - Kad pendaftaran nelayan yang masih sah</li>
                <li><strong>Dokumen Pengenalan Diri</strong> - Salinan kad pengenalan (MyKad)</li>
            </ol>
        </div>

        <h3>CARA PENYERAHAN</h3>
        <p>Dokumen-dokumen tersebut hendaklah diserahkan kepada pejabat Jabatan Perikanan Malaysia yang terdekat dalam tempoh <strong>14 hari kerja</strong> dari tarikh notis ini dikeluarkan.</p>
        <p>Selepas penyerahan dokumen, proses pengeluaran lesen dan geran baharu akan dimulakan.</p>

        <p>Surat notis rasmi dalam bentuk PDF telah dilampirkan bersama e-mel ini untuk rujukan tuan/puan.</p>

        <p>Sebarang pertanyaan lanjut boleh dikemukakan melalui sistem atau menghubungi pejabat yang berkaitan.</p>

        <p>Sekian, terima kasih.</p>

        <p><strong>Yang benar,<br>Sistem e-Lesen Vesel</strong></p>
    </div>

    <div class="footer">
        <p><strong>MAKLUMAN:</strong></p>
        <ul style="margin: 5px 0; padding-left: 20px;">
            <li>E-mel ini dijana secara automatik dari Sistem e-Lesen Vesel</li>
            <li>Sila jangan membalas e-mel ini</li>
            <li>Untuk sebarang pertanyaan, sila log masuk ke dalam sistem</li>
        </ul>
    </div>
</body>
</html>
