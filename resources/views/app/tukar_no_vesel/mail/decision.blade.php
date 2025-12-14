<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Keputusan - Permohonan Tukar No. Vesel</title>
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
        .decision-box { border-radius: 5px; padding: 15px; margin: 20px 0; }
        .footer { margin-top: 30px; font-size: 12px; color: #666; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
    <?php /** @var \App\Models\VesselChangeApp $application */ ?>
</head>
<body>
    <div class="header">
        <img src="{{ $message->embed(public_path('images/jata.png')) }}" alt="Jata" style="height:80px;" />
        <h1>JABATAN PERIKANAN MALAYSIA</h1>
        <h2>Permohonan Tukar No. Vesel</h2>
        <p><strong>No. Rujukan: {{ $application->no_rujukan }}</strong></p>
    </div>

    <div class="content">
        <p>Kepada Tuan/Puan,</p>

        <p>Dengan hormatnya merujuk kepada permohonan tukar nombor vesel yang telah dikemukakan. Adalah dimaklumkan bahawa permohonan tersebut telah dipertimbangkan dan keputusan adalah seperti berikut:</p>

        @php
            $isLulus = (int)($application->keputusan ?? 0) === 1;
            $decisionText = $isLulus ? 'DILULUSKAN' : 'TIDAK LULUS';
            $decisionColor = $isLulus ? '#155724' : '#721c24';
            $boxBgColor = $isLulus ? '#d4edda' : '#f8d7da';
            $boxBorderColor = $isLulus ? '#c3e6cb' : '#f5c6cb';
        @endphp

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
                <td>Tarikh Keputusan</td>
                <td>{{ now()->format('d/m/Y') }}</td>
            </tr>
            @if (!empty($noPin) && $isLulus)
            <tr>
                <td>No Pin.</td>
                <td>{{ $noPin }}</td>
            </tr>
            @endif
        </table>

        <div class="decision-box" style="background-color: {{ $boxBgColor }}; border: 1px solid {{ $boxBorderColor }};">
            <h3 style="margin-top: 0; color: {{ $decisionColor }};">KEPUTUSAN: {{ $decisionText }}</h3>
            <p>
                Permohonan tukar nombor vesel adalah
                <strong style="color: {{ $decisionColor }};">{{ $decisionText }}</strong>.
            </p>
        </div>

        <p>Surat keputusan rasmi dalam bentuk PDF telah dilampirkan bersama e-mel ini untuk rujukan tuan/puan.</p>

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


