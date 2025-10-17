<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Keputusan Permohonan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            background: #fff;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .email-header {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .email-body {
            font-size: 15px;
            line-height: 1.7;
        }
        ul {
            padding-left: 18px;
        }
        ul li {
            margin-bottom: 8px;
        }
        .footer {
            margin-top: 25px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    
    <?php
        // Use the public path instead of asset() to ensure images are accessible outside the app.
        $imageUrl = public_path('images/logo_jata_dof.jpeg');
    ?>

    <div style="text-align: center;">
        <img src="{{ $message->embed($imageUrl) }}" alt="DOF Logo" height="130" width="200">
    </div>
    <div class="email-container">
        <div class="email-header">
            <strong>Assalamualaikum & Salam Sejahtera,</strong>
        </div>
        <div class="email-body">
            <p>{{ strtoupper($data['application']->name ?? '-') }},</p>

            <?php
                $jenisPeralatan = ($data['application']->jenis_peralatan == 1) ? 'Tradisi' : 'Moden';
                switch ($data['application']->status_permohonan) {
                    case 5:
                        $statusText = 'DILULUSKAN';
                        break;
                    case 14:
                        $statusText = 'LULUS RAYUAN';
                        break;
                    case 15:
                        $statusText = 'TIDAK LULUS RAYUAN';
                        break;
                    default:
                        $statusText = 'TIDAK DILULUSKAN';
                }
            ?>
            <p>Dimaklumkan bahawa keputusan permohonan pertukaran peralatan utama ({{ $jenisPeralatan }}) anda <strong>{{ $statusText }}</strong>.</p>

            @if($data['application']->status_permohonan == 5 || $data['application']->status_permohonan == 14)
                <ul>
                    <li><strong>No. Rujukan:</strong> {{ $data['application']->no_rujukan ?? '-' }}</li>
                    <li><strong>Jenis Permohonan:</strong> Pertukaran Peralatan Utama Menangkap Ikan</li>
                    <li><strong>Tarikh Kelulusan:</strong> {{ isset($data['application']->approval_at) ? \Carbon\Carbon::parse($data['application']->approval_at)->format('d/m/Y') : '-' }}</li>
                    <li><strong>Ulasan:</strong> {{ $data['application']->ulasan_pegawai_penggesahan ?? 'Tiada ulasan diberikan.' }}</li>
                    @if(!empty($data['no_pin']))
                        <li><strong>No. PIN:</strong> {{ $data['no_pin'] }}</li>
                    @endif
                </ul>

                <p>Anda boleh hadir ke pejabat untuk tindakan selanjutnya.</p>
            @elseif($data['application']->status_permohonan == 14)
                <ul>
                    <li><strong>No. Rujukan:</strong> {{ $data['application']->no_rujukan ?? '-' }}</li>
                    <li><strong>Jenis Permohonan:</strong> Pertukaran Peralatan Utama Menangkap Ikan</li>
                    <li><strong>Tarikh Kelulusan Rayuan:</strong> {{ isset($data['application']->approval_at) ? \Carbon\Carbon::parse($data['application']->approval_at)->format('d/m/Y') : '-' }}</li>
                    <li><strong>Ulasan:</strong> {{ $data['application']->ulasan_pegawai_penggesahan ?? 'Tiada ulasan diberikan.' }}</li>
                    @if(!empty($data['no_pin']))
                        <li><strong>No. PIN:</strong> {{ $data['no_pin'] }}</li>
                    @endif
                </ul>

                <p>Anda boleh hadir ke pejabat untuk tindakan selanjutnya.</p>
            @else
                <ul>
                    <li><strong>No. Rujukan:</strong> {{ $data['application']->no_rujukan ?? '-' }}</li>
                    <li><strong>Jenis Permohonan:</strong> Pertukaran Peralatan Utama Menangkap Ikan</li>
                    <li><strong>Tarikh Diputuskan:</strong> {{ isset($data['application']->approval_at) ? \Carbon\Carbon::parse($data['application']->approval_at)->format('d/m/Y') : '-' }}</li>
                    <li><strong>Ulasan:</strong> {{ $data['application']->ulasan_pegawai_penggesahan ?? 'Tiada ulasan diberikan.' }}</li>
                </ul>
            @endif

            <div class="footer">
                Terima kasih.<br>
                <strong>Sistem e-Lesen 2.0</strong><br>
                Jabatan Perikanan Malaysia
            </div>
        </div>
    </div>
</body>
</html>
