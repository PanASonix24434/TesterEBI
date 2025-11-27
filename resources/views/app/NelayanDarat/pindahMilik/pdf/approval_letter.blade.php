<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Kelulusan Pindah Milik - {{ $application->no_rujukan }}</title>
    <style>
        @page {
            margin: 2.5cm;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12pt;
            line-height: 1.8;
            color: #000;
        }
        .letter-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .letter-header img {
            height: 80px;
            margin-bottom: 10px;
        }
        .letter-header h4 {
            margin: 5px 0;
            font-size: 14pt;
            font-weight: bold;
        }
        .letter-header p {
            margin: 3px 0;
            font-size: 10pt;
        }
        .letter-header hr {
            margin: 15px 0;
            border: none;
            border-top: 2px solid #000;
        }
        .reference-info {
            margin: 20px 0;
        }
        .reference-info table {
            width: 100%;
            border-collapse: collapse;
        }
        .reference-info td {
            padding: 3px 0;
            vertical-align: top;
        }
        .reference-info td:first-child {
            width: 30%;
        }
        .subject {
            margin: 30px 0;
            font-weight: bold;
        }
        .recipient {
            margin: 20px 0;
        }
        .letter-body {
            margin-top: 20px;
            text-align: justify;
        }
        .letter-body p {
            margin-bottom: 15px;
        }
        .info-box {
            border: 1px solid #000;
            padding: 15px;
            margin: 20px 0;
            background-color: #f9f9f9;
        }
        .info-box table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-box td {
            padding: 5px;
            border: none;
        }
        .info-box td:first-child {
            width: 40%;
            font-weight: bold;
        }
        .numbered-list {
            margin: 15px 0;
            padding-left: 30px;
        }
        .numbered-list li {
            margin-bottom: 10px;
        }
        .signature-section {
            margin-top: 60px;
        }
        .signature-block {
            margin-top: 80px;
        }
        .signature-block p {
            margin: 3px 0;
        }
        .copy-to {
            margin-top: 40px;
            font-size: 10pt;
        }
        .copy-to h5 {
            margin-bottom: 10px;
        }
        .copy-to ol {
            margin: 0;
            padding-left: 20px;
        }
        .footer-note {
            margin-top: 30px;
            font-size: 9pt;
            font-style: italic;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <!-- Letter Header -->
    <div class="letter-header">
        {{-- <img src="{{ public_path('images/jata_negara.png') }}" alt="Jata Negara"> --}}
        <h4>JABATAN PERIKANAN MALAYSIA</h4>
        <h4>KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN</h4>
        <p>Level 1-7, Tower Block 4G2, Precinct 4</p>
        <p>62100 Putrajaya, Malaysia</p>
        <p>Tel: 03-8870 4000 | Faks: 03-8889 1233</p>
        <hr>
    </div>

    <!-- Reference Information -->
    <div class="reference-info">
        <table>
            <tr>
                <td>Ruj. Kami</td>
                <td>: {{ $application->no_rujukan }}</td>
            </tr>
            <tr>
                <td>Tarikh</td>
                <td>: {{ \Carbon\Carbon::now()->format('d F Y') }}</td>
            </tr>
        </table>
    </div>

    <!-- Recipient -->
    <div class="recipient">
        <p>
            <strong>{{ strtoupper($application->user->name ?? 'TUAN/PUAN') }}</strong><br>
            {{ $application->user->address ?? 'ALAMAT TIDAK DIKETAHUI' }}<br>
            {{ $application->user->postcode ?? '' }} {{ $application->user->city ?? '' }}<br>
            {{ $application->user->state ?? '' }}
        </p>
    </div>

    <!-- Subject -->
    <div class="subject">
        <p><u>SURAT KELULUSAN PERMOHONAN PINDAH MILIK VESEL</u></p>
    </div>

    <!-- Salutation -->
    <p>Tuan/Puan,</p>

    <!-- Letter Body -->
    <div class="letter-body">
        <p>
            Dengan segala hormatnya perkara di atas adalah dirujuk.
        </p>

        <p>
            2. Sukacita dimaklumkan bahawa permohonan Tuan/Puan untuk <strong>Pindah Milik Vesel</strong>
            dengan butiran seperti berikut telah <strong>DILULUSKAN</strong>:
        </p>

        <!-- Application Details -->
        <div class="info-box">
            <table>
                <tr>
                    <td>No. Rujukan Permohonan</td>
                    <td>: {{ $application->no_rujukan }}</td>
                </tr>
                <tr>
                    <td>Tarikh Permohonan</td>
                    <td>: {{ $application->created_at->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Pemilik Asal</td>
                    <td>: {{ strtoupper($application->pindahMilikOwnership->original_owner_name ?? 'N/A') }}</td>
                </tr>
                <tr>
                    <td>Pemilik Baru</td>
                    <td>: {{ strtoupper($application->pindahMilikOwnership->new_owner_name ?? 'N/A') }}</td>
                </tr>
                <tr>
                    <td>No. Pendaftaran Vesel</td>
                    <td>: {{ $application->pindahMilikOwnership->vessel_no_pendaftaran ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Nama Vesel</td>
                    <td>: {{ strtoupper($application->pindahMilikOwnership->vessel_name ?? 'N/A') }}</td>
                </tr>
                <tr>
                    <td>Jenis Vesel</td>
                    <td>: {{ $application->pindahMilikOwnership->vessel_type ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>

        <p>
            3. Kelulusan ini adalah tertakluk kepada syarat-syarat berikut:
        </p>

        <ol class="numbered-list">
            <li>Pemilik baru hendaklah mendaftar vesel dalam tempoh 30 hari dari tarikh surat ini.</li>
            <li>Vesel hendaklah digunakan untuk tujuan perikanan yang sah sahaja.</li>
            <li>Pemilik hendaklah mematuhi semua undang-undang dan peraturan perikanan yang berkuat kuasa.</li>
            <li>Vesel hendaklah sentiasa dalam keadaan selamat dan layak berlayar.</li>
            <li>Pemilik hendaklah melaporkan sebarang perubahan kepada pihak berkuasa dalam tempoh 14 hari.</li>
            @if(isset($atfCondition) && $atfCondition)
            <li>Vesel ini tertakluk kepada syarat-syarat Authorization To Fish (ATF) seperti yang ditetapkan.</li>
            @endif
            @if(isset($hebahanNotice) && $hebahanNotice && $hebahanNotice->has_objection)
            <li>Pindah milik ini telah melalui proses hebahan awam dan semua bantahan telah dipertimbangkan.</li>
            @endif
        </ol>

        @if(isset($atfCondition) && $atfCondition)
        <p>
            4. <strong>Syarat-syarat Khas Authorization To Fish (ATF):</strong>
        </p>
        <div class="info-box">
            <p>{{ $atfCondition->final_conditions ?? $atfCondition->conditions }}</p>
            @if($atfCondition->validity_period_months)
            <p><strong>Tempoh Sah ATF:</strong> {{ $atfCondition->validity_period_months }} bulan dari tarikh kelulusan ini</p>
            @endif
        </div>
        @endif

        <p>
            {{ isset($atfCondition) ? '5.' : '4.' }} Sila dapatkan sijil pindah milik dan dokumen berkaitan di
            {{ $office->name ?? 'Pejabat Perikanan Daerah' }} dalam tempoh 30 hari dari tarikh surat ini.
        </p>

        <p>
            {{ isset($atfCondition) ? '6.' : '5.' }} Sekiranya terdapat sebarang pertanyaan, sila hubungi
            {{ $officer->name ?? 'pegawai bertugas' }} di talian {{ $officer->phone ?? '03-XXXX XXXX' }}
            atau emel {{ $officer->email ?? 'fisheries@dof.gov.my' }}.
        </p>

        <p>
            Sekian, terima kasih.
        </p>
    </div>

    <!-- Signature Section -->
    <div class="signature-section">
        <p><strong>"BERKHIDMAT UNTUK NEGARA"</strong></p>

        <div class="signature-block">
            <p>Saya yang menurut perintah,</p>
            <br><br>
            <p>......................................................</p>
            <p><strong>{{ $approver->name ?? 'PEGAWAI PERIKANAN' }}</strong></p>
            <p>{{ $approver->position ?? 'Pengarah Perikanan Negeri' }}</p>
            <p>{{ $approver->department ?? 'Jabatan Perikanan Malaysia' }}</p>
            <p>b.p. Ketua Pengarah Perikanan Malaysia</p>
        </div>
    </div>

    <!-- Copy To -->
    <div class="copy-to">
        <h5><u>s.k.</u></h5>
        <ol>
            <li>Ketua Pengarah Perikanan Malaysia</li>
            <li>Pengarah Perikanan Negeri {{ $application->user->state ?? '[NEGERI]' }}</li>
            <li>Penolong Pengarah Perikanan Daerah {{ $application->user->district ?? '[DAERAH]' }}</li>
            <li>Fail Permohonan</li>
        </ol>
    </div>

    <!-- Footer Note -->
    <div class="footer-note">
        <p>
            Surat ini dijana secara elektronik. Untuk pengesahan, sila hubungi pejabat perikanan berkenaan
            atau layari {{ config('app.url') }}/verify/{{ $application->no_rujukan }}
        </p>
    </div>
</body>
</html>
