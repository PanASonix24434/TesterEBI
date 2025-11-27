<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sijil Pindah Milik - {{ $application->no_rujukan }}</title>
    <style>
        @page {
            margin: 2cm;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
        }
        .certificate-border {
            border: 3px double #000;
            padding: 30px;
            position: relative;
        }
        .letter-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .letter-header img {
            height: 80px;
            margin-bottom: 10px;
        }
        .letter-header h3 {
            margin: 5px 0;
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .letter-header h4 {
            margin: 10px 0;
            font-size: 14pt;
            font-weight: bold;
        }
        .letter-header p {
            margin: 3px 0;
            font-size: 11pt;
        }
        .letter-header hr {
            margin: 15px 0;
            border: none;
            border-top: 2px solid #000;
        }
        .certificate-title {
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
            margin: 30px 0;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .reference-number {
            text-align: right;
            margin-bottom: 20px;
            font-size: 11pt;
        }
        .letter-body {
            margin-top: 20px;
            text-align: justify;
        }
        .letter-body p {
            margin-bottom: 15px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .info-table td {
            padding: 8px 10px;
            border: 1px solid #000;
            vertical-align: top;
        }
        .info-table td.label {
            width: 40%;
            font-weight: bold;
            background-color: #f0f0f0;
        }
        .info-table td.value {
            width: 60%;
        }
        .conditions-box {
            border: 1px solid #000;
            padding: 15px;
            margin: 20px 0;
            background-color: #f9f9f9;
        }
        .conditions-box h5 {
            margin: 0 0 10px 0;
            font-size: 12pt;
            font-weight: bold;
        }
        .conditions-box ul {
            margin: 5px 0;
            padding-left: 25px;
        }
        .conditions-box li {
            margin-bottom: 5px;
        }
        .signature-section {
            margin-top: 60px;
        }
        .signature-block {
            width: 45%;
            display: inline-block;
            vertical-align: top;
        }
        .signature-block.left {
            margin-right: 8%;
        }
        .signature-block p {
            margin: 3px 0;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 60px;
            padding-top: 5px;
        }
        .footer-note {
            margin-top: 40px;
            font-size: 10pt;
            text-align: center;
            font-style: italic;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100pt;
            color: rgba(200, 200, 200, 0.15);
            z-index: -1;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="certificate-border">
        <!-- Header -->
        <div class="letter-header">
            {{-- <img src="{{ public_path('images/jata_negara.png') }}" alt="Jata Negara"> --}}
            <h3>Jabatan Perikanan Malaysia</h3>
            <h4>Kementerian Pertanian dan Keterjaminan Makanan</h4>
            <p>Level 1-7, Tower Block 4G2</p>
            <p>Precinct 4, 62100 Putrajaya</p>
            <hr>
        </div>

        <!-- Certificate Title -->
        <div class="certificate-title">
            Sijil Pindah Milik Vesel
        </div>

        <!-- Reference Number -->
        <div class="reference-number">
            <strong>No. Rujukan:</strong> {{ $application->no_rujukan }}<br>
            <strong>Tarikh Kelulusan:</strong> {{ \Carbon\Carbon::parse($application->updated_at)->format('d F Y') }}
        </div>

        <!-- Letter Body -->
        <div class="letter-body">
            <p>Adalah dengan ini disahkan bahawa:</p>

            <!-- Owner Information -->
            <table class="info-table">
                <tr>
                    <td class="label">Nama Pemilik Asal</td>
                    <td class="value">{{ strtoupper($application->pindahMilikOwnership->original_owner_name ?? 'N/A') }}</td>
                </tr>
                <tr>
                    <td class="label">No. Kad Pengenalan Pemilik Asal</td>
                    <td class="value">{{ $application->pindahMilikOwnership->original_owner_ic ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Nama Pemilik Baru</td>
                    <td class="value">{{ strtoupper($application->pindahMilikOwnership->new_owner_name ?? 'N/A') }}</td>
                </tr>
                <tr>
                    <td class="label">No. Kad Pengenalan Pemilik Baru</td>
                    <td class="value">{{ $application->pindahMilikOwnership->new_owner_ic ?? 'N/A' }}</td>
                </tr>
            </table>

            <p>Telah berjaya melaksanakan <strong>Pindah Milik</strong> bagi vesel berikut:</p>

            <!-- Vessel Information -->
            <table class="info-table">
                <tr>
                    <td class="label">No. Pendaftaran Vesel</td>
                    <td class="value">{{ $application->pindahMilikOwnership->vessel_no_pendaftaran ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Nama Vesel</td>
                    <td class="value">{{ strtoupper($application->pindahMilikOwnership->vessel_name ?? 'N/A') }}</td>
                </tr>
                <tr>
                    <td class="label">Jenis Vesel</td>
                    <td class="value">{{ $application->pindahMilikOwnership->vessel_type ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Panjang Vesel</td>
                    <td class="value">{{ $application->pindahMilikOwnership->vessel_length ?? 'N/A' }} meter</td>
                </tr>
                <tr>
                    <td class="label">Tonaj Bersih</td>
                    <td class="value">{{ $application->pindahMilikOwnership->gross_tonnage ?? 'N/A' }} tan</td>
                </tr>
            </table>

            <!-- Conditions (if any) -->
            @if(isset($atfCondition) && $atfCondition)
            <div class="conditions-box">
                <h5>SYARAT-SYARAT AUTHORIZATION TO FISH (ATF):</h5>
                <p>{{ $atfCondition->final_conditions ?? $atfCondition->conditions }}</p>
                @if($atfCondition->validity_period_months)
                <p><strong>Tempoh Sah:</strong> {{ $atfCondition->validity_period_months }} bulan dari tarikh kelulusan</p>
                @endif
            </div>
            @endif

            @if(isset($hebahanNotice) && $hebahanNotice)
            <div class="conditions-box">
                <h5>NOTA HEBAHAN AWAM:</h5>
                <p>Hebahan awam telah diterbitkan pada {{ \Carbon\Carbon::parse($hebahanNotice->publication_date)->format('d/m/Y') }}.</p>
                @if($hebahanNotice->has_objection)
                    <p>Bilangan bantahan diterima: {{ $hebahanNotice->objection_count ?? 0 }}</p>
                @else
                    <p>Tiada bantahan diterima dalam tempoh yang ditetapkan.</p>
                @endif
            </div>
            @endif

            <!-- General Conditions -->
            <div class="conditions-box">
                <h5>SYARAT-SYARAT AM:</h5>
                <ul>
                    <li>Pemilik baru hendaklah mematuhi semua undang-undang dan peraturan perikanan yang berkuat kuasa.</li>
                    <li>Vesel ini hendaklah digunakan untuk tujuan perikanan sahaja.</li>
                    <li>Pemilik hendaklah memastikan vesel sentiasa dalam keadaan selamat dan layak berlayar.</li>
                    <li>Pemilik hendaklah melaporkan sebarang perubahan kepada pihak berkuasa.</li>
                    <li>Sijil ini hendaklah dipamerkan di lokasi yang mudah dilihat di dalam vesel.</li>
                </ul>
            </div>

            <p>Sijil ini dikeluarkan di bawah kuasa Akta Perikanan 1985 dan Peraturan Perikanan (Kawalan Vesel Perikanan) 2006.</p>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-block left">
                <p>Disahkan oleh:</p>
                <div class="signature-line">
                    <p><strong>{{ $approver->name ?? 'PEGAWAI PERIKANAN' }}</strong></p>
                    <p>{{ $approver->position ?? 'Pengarah Perikanan Negeri' }}</p>
                    <p>{{ $approver->department ?? 'Jabatan Perikanan' }}</p>
                </div>
            </div>

            <div class="signature-block">
                <p>Cop Rasmi:</p>
                <div class="signature-line">
                    <p style="text-align: center;">
                        <strong>[COP JABATAN]</strong>
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="footer-note">
            <p>Sijil ini dijana secara elektronik dan sah tanpa tandatangan jika disahkan melalui kod QR di bawah.</p>
            <p>Untuk pengesahan, sila imbas kod QR atau layari: {{ config('app.url') }}/verify/{{ $application->no_rujukan }}</p>
        </div>
    </div>

    <!-- Watermark -->
    <div class="watermark">SAH</div>
</body>
</html>
