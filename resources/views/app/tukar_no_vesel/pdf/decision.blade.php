<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Keputusan - Permohonan Tukar No. Vesel</title>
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
        .decision-box { border: 2px solid #000; padding: 15px; margin: 25px 0; text-align: center; background-color: #f8f9fa; }
        .decision-box h3 { font-size: 14px; font-weight: bold; margin: 0 0 10px 0; text-transform: uppercase; }
        .signature-section { margin-top: 40px; text-align: right; }
        .footer { position: fixed; bottom: 1cm; left: 0; right: 0; font-size: 10px; color: #666; border-top: 1px solid #ccc; padding-top: 10px; }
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
        <h2>Permohonan Tukar No. Vesel</h2>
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
            <p style="text-align: justify;">Dengan hormatnya merujuk kepada permohonan tukar nombor vesel yang telah dikemukakan oleh tuan/puan. Adalah dimaklumkan bahawa permohonan tersebut telah dipertimbangkan dan keputusan adalah seperti berikut:</p>
        </div>

        @php
            $isLulus = (int)($application->keputusan ?? 0) === 1;
            $decisionText = $isLulus ? 'DILULUSKAN' : 'TIDAK LULUS';
            $decisionColor = $isLulus ? '#155724' : '#721c24';
        @endphp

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
        </div>

        <div class="decision-box">
            <h3 style="color: {{ $decisionColor }};">KEPUTUSAN: {{ $decisionText }}</h3>
            <p style="margin: 0; font-weight: bold; color: {{ $decisionColor }};">
                Permohonan tukar nombor vesel adalah <u>{{ $decisionText }}</u>.
            </p>
        </div>

        <p style="text-align: justify; margin: 20px 0;">Sebarang pertanyaan lanjut berkenaan keputusan ini boleh dikemukakan kepada pejabat yang berkaitan atau melalui sistem e-Lesen Vesel.</p>
        <p>Sekian untuk makluman dan tindakan tuan/puan.</p>
        <p style="margin-top: 15px;"><strong>Yang benar,</strong></p>
    </div>

    <div class="signature-section">
        <div style="margin-top: 50px; border-top: 1px solid #000; width: 200px; margin-left: auto;">
            <p style="margin: 10px 0 0 0; text-align: center; font-size: 11px;">
                <strong>PENGARAH<br>JABATAN PERIKANAN MALAYSIA</strong>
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


