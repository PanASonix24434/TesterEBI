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
            <p>{{ strtoupper($data['applicant_name'] ?? '-') }},</p>

            <p>Dimaklumkan bahawa keputusan permohonan lesen anda telah <strong>LULUS</strong>.</p>

            <ul>
                <li><strong>No. Rujukan:</strong> {{ $data['no_rujukan'] ?? '-' }}</li>
                <li><strong>Jenis Permohonan:</strong> {{ $data['application_type'] ?? '-' }}</li>
                <li><strong>Daerah:</strong> {{ $data['daerah'] ?? '-' }}</li>
                <li><strong>Saiz:</strong> {{ $data['saiz'] ?? '-' }}</li>
                <li><strong>Kuantiti:</strong> {{ $data['kuantiti'] ?? '-' }}</li>
                <li><strong>Tarikh Diputuskan:</strong> {{ $data['tarikh_diputuskan'] ?? '-' }}</li>
                @if(!empty($data['ulasan']))
                    <li><strong>Ulasan:</strong> {{ $data['ulasan'] }}</li>
                @endif
                @if(!empty($data['pin_number']))
                    <li><strong>No. PIN:</strong> {{ $data['pin_number'] }}</li>
                @endif
                <li><strong>Alamat Pejabat:</strong> {{ $data['office_address'] ?? '-' }}</li>
            </ul>

            <p>Anda boleh hadir ke pejabat untuk tindakan selanjutnya.</p>

            <div class="footer">
                Terima kasih.<br>
                <strong>Sistem e-Lesen 2.0</strong><br>
                Jabatan Perikanan Malaysia
            </div>
        </div>
    </div>
</body>
</html>
