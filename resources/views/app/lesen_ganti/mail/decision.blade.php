<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Keputusan - Permohonan Penggantian Lesen</title>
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
        .header h1 {
            color: #007bff;
            margin-bottom: 10px;
        }
        .content {
            margin-bottom: 30px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        .info-table td:first-child {
            font-weight: bold;
            width: 30%;
        }
        .decision-box {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SURAT KEPUTUSAN</h1>
        <h2>Permohonan Penggantian Lesen</h2>
        <p><strong>No. Rujukan: {{ $replacement->reference_number }}</strong></p>
    </div>

    <div class="content">
        <p>Kepada Tuan/Puan,</p>

        <p>Dengan hormatnya merujuk kepada permohonan penggantian lesen yang telah dikemukakan. Adalah dimaklumkan bahawa permohonan tersebut telah dipertimbangkan dan keputusan adalah seperti berikut:</p>

        <table class="info-table">
            <tr>
                <td>No. Rujukan Permohonan:</td>
                <td>{{ $replacement->reference_number }}</td>
            </tr>
            <tr>
                <td>No. Vesel:</td>
                <td>{{ $replacement->vessel->vessel_no }}</td>
            </tr>
            <tr>
                <td>Jenis Permohonan:</td>
                <td>
                    {{ $replacement->replacement_type === 'rosak'
                        ? 'Permohonan Lesen Rosak'
                        : 'Permohonan Lesen Hilang' }}
                </td>
            </tr>
            <tr>
                <td>Tarikh Keputusan:</td>
                <td>{{ $replacement->approved_at ? $replacement->approved_at->format('d/m/Y') : now()->format('d/m/Y') }}</td>
            </tr>
        </table>

        @php
            $decision = $replacement->approved_at;
            $isLulus  = $decision !== null;
            $decisionText = $isLulus ? 'DILULUSKAN' : 'GAGAL';
            $decisionColor = $isLulus ? '#155724' : '#721c24';

            $boxBgColor = $isLulus ? '#d4edda' : '#f8d7da'; // green bg vs red bg
            $boxBorderColor = $isLulus ? '#c3e6cb' : '#f5c6cb'; // green border vs red border
        @endphp

        <div class="decision-box" style="background-color: {{ $boxBgColor }}; border-color: {{ $boxBorderColor }};">
            <h3 style="margin-top: 0; color: {{ $decisionColor }};">
                KEPUTUSAN: {{ $decisionText }}
            </h3>
            <p>
                Permohonan permohonan penggantian lesen adalah 
                <strong style="color: {{ $decisionColor }};">{{ $decisionText }}</strong> 
                berdasarkan pertimbangan yang telah dibuat oleh pihak yang berkuasa.
            </p>
        </div>

        @if ($replacement->replacement_type === 'hilang' && $decision === 'tidak_lulus')
            <p>Pihak tuan/puan boleh kemukakan rayuan di SISTEM e-Lesen Vesel setelah menerima keputusan ini.</p>
        @endif

        <p>Surat keputusan rasmi dalam bentuk PDF telah dilampirkan bersama e-mel ini untuk rujukan tuan/puan.</p>

        <p>Sebarang pertanyaan lanjut boleh dikemukakan melalui sistem atau menghubungi pejabat yang berkaitan.</p>

        <p>Sekian, terima kasih.</p>

        <p><strong>Yang benar,<br>
        Sistem e-Lesen Vesel</strong></p>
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