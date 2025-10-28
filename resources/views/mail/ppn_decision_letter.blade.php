<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keputusan Permohonan Pendaftaran Sampan</title>

    <style>
        @media print {
            @page {
                size: A4;
                margin: 2cm;
            }
            body {
                background-color: white !important;
                padding: 0 !important;
            }
            .letter-container {
                max-width: 100% !important;
                box-shadow: none !important;
            }
        }

        body {
            background-color: #f5f5f5;
            font-family: 'Times New Roman', Times, serif;
            padding: 20px;
            margin: 0;
            line-height: 1.6;
        }

        .letter-container {
            background-color: #ffffff;
            max-width: 210mm;
            margin: 0 auto;
            padding: 40px 50px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .letterhead {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px double #000;
            padding-bottom: 20px;
        }

        .letterhead img {
            height: 80px;
            margin-bottom: 10px;
        }

        .letterhead h3 {
            margin: 5px 0;
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .letterhead p {
            margin: 3px 0;
            font-size: 11pt;
        }

        .reference-section {
            margin: 25px 0;
            font-size: 11pt;
        }

        .reference-section table {
            width: 100%;
            border-collapse: collapse;
        }

        .reference-section td {
            padding: 3px 0;
            vertical-align: top;
        }

        .reference-section td:first-child {
            width: 120px;
            font-weight: bold;
        }

        .recipient-address {
            margin: 25px 0;
            font-size: 11pt;
        }

        .greeting {
            margin: 20px 0;
            font-size: 11pt;
        }

        .subject {
            margin: 20px 0;
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
            text-align: center;
        }

        .content {
            margin: 20px 0;
            font-size: 11pt;
            text-align: justify;
        }

        .content p {
            margin: 15px 0;
            text-indent: 50px;
        }

        .decision-box {
            background-color: #f8f9fa;
            border: 2px solid #000;
            padding: 20px;
            margin: 25px 0;
            text-align: center;
        }

        .decision-box h4 {
            margin: 10px 0;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .decision-box p {
            margin: 10px 0;
            font-size: 11pt;
            text-indent: 0;
        }

        .closing {
            margin: 30px 0;
            font-size: 11pt;
        }

        .signature-section {
            margin-top: 40px;
            font-size: 11pt;
        }

        .signature-section p {
            margin: 5px 0;
        }

        .footer-note {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ccc;
            font-size: 9pt;
            font-style: italic;
            color: #666;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 11pt;
        }

        .info-table td {
            padding: 8px;
            border: 1px solid #000;
        }

        .info-table td:first-child {
            background-color: #f0f0f0;
            font-weight: bold;
            width: 35%;
        }

        .print-button {
            text-align: center;
            margin: 20px 0;
        }

        .print-button button {
            background-color: #3C2387;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        .print-button button:hover {
            background-color: #2d1a65;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="print-button">
        <button onclick="window.print()">📄 Cetak Surat</button>
    </div>

    <div class="letter-container">
        <!-- Letterhead -->
        <div class="letterhead">
            <img src="{{ asset('images/logo_jata_dof.jpeg') }}" alt="Jata Negara">
            <h3>Jabatan Perikanan Malaysia</h3>
            <p>Department of Fisheries Malaysia</p>
            <p>Aras 1-6, Blok Menara 4G2, Presint 4, 62628 Putrajaya</p>
            <p>Tel: 03-8870 4000 | Faks: 03-8889 1233</p>
        </div>

        <!-- Reference Section -->
        <div class="reference-section">
            <table>
                <tr>
                    <td>Ruj. Kami</td>
                    <td>: {{ $application->no_rujukan ?? 'JPM/' . date('Y') . '/' . str_pad($application->id, 6, '0', STR_PAD_LEFT) }}</td>
                </tr>
                <tr>
                    <td>Tarikh</td>
                    <td>: {{ \Carbon\Carbon::now()->format('d F Y') }}</td>
                </tr>
            </table>
        </div>

        <!-- Recipient Address -->
        <div class="recipient-address">
            <strong>{{ $application->applicant->name ?? '-' }}</strong><br>
            {{ $application->applicant->ic_no ?? '-' }}<br>
            @if($application->applicant)
                {{ $application->applicant->alamat_1 ?? '' }}<br>
                @if($application->applicant->alamat_2)
                    {{ $application->applicant->alamat_2 }}<br>
                @endif
                {{ $application->applicant->poskod ?? '' }} {{ $application->applicant->bandar ?? '' }}<br>
                {{ $application->applicant->negeri ?? '' }}
            @endif
        </div>

        <!-- Greeting -->
        <div class="greeting">
            Tuan/Puan,
        </div>

        <!-- Subject -->
        <div class="subject">
            KEPUTUSAN PERMOHONAN PENDAFTARAN SAMPAN
        </div>

        <!-- Content -->
        <div class="content">
            <p>Dengan segala hormatnya dimaklumkan bahawa permohonan Tuan/Puan untuk mendaftarkan sampan dengan maklumat berikut telah diproses:</p>
        </div>

        <!-- Application Info Table -->
        <table class="info-table">
            <tr>
                <td>No. Rujukan Permohonan</td>
                <td>{{ $application->no_rujukan ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tarikh Permohonan</td>
                <td>{{ $application->created_at ? $application->created_at->format('d/m/Y') : '-' }}</td>
            </tr>
            <tr>
                <td>Jenis Permohonan</td>
                <td>{{ $application->type == 'bina_baru' ? 'Bina Baru' : 'Terpakai Tempatan' }}</td>
            </tr>
            @if($application->generated_vessel_no)
            <tr>
                <td>No. Pendaftaran Vesel</td>
                <td><strong>{{ $application->generated_vessel_no }}</strong></td>
            </tr>
            @endif
        </table>

        <!-- Decision Box -->
        <div class="decision-box">
            @if($application->ppn_decision == 1)
                <h4 style="color: #198754;">✓ Permohonan Diluluskan</h4>
                <p>Sukacita dimaklumkan bahawa permohonan Tuan/Puan telah <strong>DILULUSKAN</strong>.</p>
                @if($application->pin_number)
                <p style="margin-top: 20px;">
                    <strong>Nombor PIN 6 Digit:</strong><br>
                    <span style="font-size: 20pt; font-weight: bold; letter-spacing: 3px;">{{ $application->pin_number }}</span>
                </p>
                <p style="font-size: 9pt; color: #666; margin-top: 10px;">
                    Sila simpan nombor PIN ini dengan selamat untuk tujuan rujukan.
                </p>
                @endif
            @elseif($application->ppn_decision == 0)
                <h4 style="color: #dc3545;">✗ Permohonan Tidak Diluluskan</h4>
                <p>Dengan ini dimaklumkan bahawa permohonan Tuan/Puan <strong>TIDAK DILULUSKAN</strong>.</p>
                <p style="margin-top: 15px;">
                    Tuan/Puan dibenarkan untuk membuat <strong>RAYUAN</strong> bagi permohonan ini melalui sistem e-Lesen 2.0.
                </p>
            @else
                <h4 style="color: #ffc107;">⚠ Permohonan Tidak Lengkap</h4>
                <p>Permohonan Tuan/Puan adalah <strong>TIDAK LENGKAP</strong>.</p>
                <p style="margin-top: 15px;">
                    Sila lengkapkan dokumen yang diperlukan dan kemukakan semula permohonan.
                </p>
            @endif
        </div>

        @if($application->ppn_decision == 1)
        <!-- Additional Instructions (if approved) -->
        <div class="content">
            <p>Tuan/Puan dikehendaki untuk:</p>
            <ol style="margin-left: 50px; text-align: left;">
                <li>Mematuhi semua syarat dan peraturan yang ditetapkan di bawah Akta Perikanan 1985.</li>
                <li>Memastikan sampan didaftarkan dengan Pihak Berkuasa Maritim Malaysia (Marine Department).</li>
                <li>Menggunakan nombor PIN yang diberikan untuk urusan berkaitan lesen perikanan.</li>
            </ol>
        </div>
        @endif

        <!-- Closing -->
        <div class="closing">
            <p>Sekian untuk makluman dan tindakan Tuan/Puan.</p>
            <p style="margin-top: 20px;">"<em>BERKHIDMAT UNTUK NEGARA</em>"</p>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <p>Yang benar,</p>
            <p style="margin-top: 60px;">
                <strong>_______________________</strong><br>
                (KETUA PENGARAH PERIKANAN)<br>
                Bahagian Pengurusan Perikanan<br>
                Jabatan Perikanan Malaysia
            </p>
        </div>

        <!-- Footer Note -->
        <div class="footer-note">
            <p><strong>Nota Penting:</strong></p>
            <ul style="margin: 5px 0; padding-left: 20px;">
                <li>Ini adalah surat rasmi yang dijana secara automatik melalui Sistem e-Lesen 2.0.</li>
                <li>Sebarang pertanyaan boleh dirujuk ke Jabatan Perikanan Malaysia di talian 03-8870 4000.</li>
                <li>Surat ini tidak memerlukan tandatangan rasmi kerana dijana secara elektronik.</li>
            </ul>
        </div>
    </div>
</body>
</html>
