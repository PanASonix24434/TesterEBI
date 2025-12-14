<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Keputusan - {{ $app->reference_no }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
        }
        .letter-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .letter-header img {
            height: 100px;
            margin-bottom: 15px;
        }
        .letter-header h4 {
            margin: 10px 0;
            font-size: 14pt;
            font-weight: bold;
        }
        .letter-header h5 {
            margin: 5px 0;
            font-size: 12pt;
            font-weight: bold;
        }
        .letter-header hr {
            margin: 15px 0;
            border: none;
            border-top: 2px solid #000;
        }
        .letter-body {
            margin-top: 20px;
        }
        .letter-body p {
            margin-bottom: 12px;
            text-align: justify;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table td {
            padding: 5px 0;
            border: none;
        }
        .page-break {
            page-break-before: always;
        }
        .mt-3 { margin-top: 15px; }
        .mt-4 { margin-top: 20px; }
        .mt-5 { margin-top: 25px; }
        .mb-2 { margin-bottom: 10px; }
        .mb-3 { margin-bottom: 15px; }
        .mb-4 { margin-bottom: 20px; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10pt;
            font-weight: bold;
        }
        .bg-danger { background-color: #dc3545; color: white; }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-warning {
            background-color: #fff3cd;
            border-color: #ffecb5;
            color: #856404;
        }
        .alert-info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
        }
        .alert h6 {
            margin-top: 0;
            margin-bottom: 10px;
            font-weight: bold;
        }
        ol {
            padding-left: 20px;
        }
        ol li {
            margin-bottom: 8px;
            text-align: justify;
        }
    </style>
</head>
<body>
    {{-- Letter Header --}}
    <div class="letter-header">
        <img src="{{ public_path('images/logo_jata_dof.jpeg') }}" alt="DOF Logo">
        <h4>JABATAN PERIKANAN MALAYSIA</h4>
        <h5>SURAT KEPUTUSAN PERMOHONAN LESEN PERALATAN MENANGKAP IKAN TAMBAHAN</h5>
        <hr>
    </div>

    {{-- Letter Content --}}
    <div class="letter-body">
        <table style="width: 100%; margin-bottom: 20px;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <strong>{{ $app->applicant_name }}</strong><br>
                    <strong>{{ $app->applicant_address_1 }}, {{ $app->applicant_address_2 }}</strong><br>
                    <strong>{{ $app->applicant_address_3 }}</strong><br>
                </td>
                <td style="width: 50%; text-align: right; vertical-align: top;">
                    <strong>Ruj.Kami:</strong> {{ $app->reference_no }}<br>
                    <strong>Tarikh:</strong> {{ \Carbon\Carbon::parse($app->updated_at)->format('d F Y') }}
                </td>
            </tr>
        </table>

        <p>Tuan,</p>

        <h6 style="font-weight: bold; margin-bottom: 15px;">
            PERMOHONAN LESEN PERALATAN MENANGKAP IKAN TAMBAHAN
        </h6>

        <p>Dengan hormatnya perkara di atas adalah dirujuk.</p>
        <p>1. Keputusan permohonan adalah seperti berikut :-</p>

        <table>
            <tr>
                <td style="width: 40%;">1.1 No. Permohonan</td>
                <td>: {{ $app->reference_no }}</td>
            </tr>
            <tr>
                <td>1.2 No. Kad Pendaftaran Nelayan</td>
                <td>: Tidak berkenaan</td>
            </tr>
            <tr>
                <td>1.3 No Tetap Vesel</td>
                <td>: {{ $app->vessel_no }}</td>
            </tr>
            <tr>
                <td>1.4 Keputusan</td>
                @if($app->status === 'APPROVED' || $app->workflow_status === 'APPROVED')
                    <td>: LULUS</td>
                @else
                    <td>: TIDAK LULUS</td>
                @endif
            </tr>
            @if($app->status === 'APPROVED' || $app->workflow_status === 'APPROVED')
                <tr>
                    <td>1.5 Syarat Kelulusan(jika ada)</td>
                    <td>: Sila rujuk pada lampiran yang disertakan</td>
                </tr>
                <tr>
                    <td>1.6 Sila hubungi Pejabat Perikanan Daerah KUALA TERENGGANU UTARA untuk tindakan selanjutnya.</td>
                    <td></td>
                </tr>
                <tr>
                    <td>1.7 No Pin</td>
                    <td>: {{ $app->pin_number }}</td>
                </tr>
            @else
                @if($latestReview && $latestReview->remarks)
                <tr>
                    <td>1.5 Sebab Penolakan</td>
                    <td>: {{ $latestReview->remarks }}</td>
                </tr>
                @else
                <tr>
                    <td>1.5 Sebab Penolakan</td>
                    <td>: Tiada ulasan diberikan.</td>
                </tr>
                @endif
            @endif
        </table>

        <p class="mt-4">Sekian, terima kasih.</p>

        <p class="mt-5">Saya yang menurut perintah,</p>

        <div class="mt-5">
            <p style="margin-bottom: 5px;">(MOHD ZURAIDI BIN ZAKARIA)</p>
            <p style="margin-bottom: 5px;"><strong>KETUA DAERAH PERIKANAN KUALA TERENGGANU</strong></p>
            <p style="margin-bottom: 5px;">UTARA</p>
            <p style="margin-bottom: 5px;">TERENGGANU</p>
        </div>

        <div class="mt-5">
            <p style="margin-bottom: 5px;">s.k.</p>
            <p>Pengarah Perikanan Negeri - makluman</p>
        </div>

        <div class="mt-5 text-center">
            <p style="margin-bottom: 5px;">Surat ini cetakan komputer dan tidak perlu ditandatangan</p>
            <p>PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</p>
        </div>

        @if($app->status === 'APPROVED' || $app->workflow_status === 'APPROVED')
            <div class="page-break"></div>

            <div class="letter-header">
                <h4 class="mt-3">LAMPIRAN</h4>
                <hr>
            </div>

            <table style="width: 100%; margin-bottom: 20px;">
                <tr>
                    <td style="width: 50%;"></td>
                    <td style="width: 50%; text-align: right;">
                        <strong>Ruj.Kami:</strong> {{ $app->reference_no }}<br>
                        <strong>Tarikh:</strong> {{ \Carbon\Carbon::parse($app->updated_at)->format('d F Y') }}
                    </td>
                </tr>
            </table>

            <p>1. Syarat-syarat kelulusan</p>
            <p>1.1 Peralatan tambahan yang diluluskan ialah {{ $payload['equipment_type_label'] ?? '-' }}</p>
            <p>1.2 Kelulusan ini sah untuk tempoh satu (1) bulan dari tarikh surat ini dikeluarkan dan selepas tempoh tersebut kelulusan ini terbatal dengan sendirinya.</p>
            <p>1.3 Kelulusan ini sah setelah dicatat didalam buku lesen.</p>
            <p>1.4 Fi lesen dijelaskan.</p>
            <p>1.5 Mematuhi semua syarat kelulusan yang ditetapkan. Sebarang kegagalan untuk mematuhi syarat-syarat yang dikenakan akan membolehkan Jabatan menarik balik kelulusan yang dikeluarkan. Jabatan tidak akan bertanggungjawab ke atas sebarang masalah yang dihadapi.</p>

            <div class="mt-5 text-center">
                <p>PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</p>
            </div>
        @else
            <div class="page-break"></div>

            <div class="letter-header">
                <h4 class="mt-3">MAKLUMAT KEPUTUSAN TIDAK LULUS</h4>
                <hr>
            </div>

            <table style="width: 100%; margin-bottom: 20px;">
                <tr>
                    <td style="width: 50%; vertical-align: top;">
                        <strong>No. Permohonan:</strong> {{ $app->reference_no }}<br>
                        <strong>No. Vesel:</strong> {{ $app->vessel_no ?? '-' }}
                    </td>
                    <td style="width: 50%; text-align: right; vertical-align: top;">
                        <strong>Tarikh Keputusan:</strong> {{ \Carbon\Carbon::parse($app->updated_at)->format('d F Y') }}<br>
                        <strong>Status:</strong> <span class="badge bg-danger">Tidak Lulus</span>
                    </td>
                </tr>
            </table>

            @php
                $rejectionReason = trim($latestReview->remarks ?? '') !== ''
                    ? $latestReview->remarks
                    : 'Tiada ulasan rasmi direkodkan.';
            @endphp

            <div class="alert alert-warning">
                <h6>Sebab Penolakan</h6>
                <p style="margin-bottom: 0;">{{ $rejectionReason }}</p>
            </div>

            <p class="mt-4">
                Permohonan lesen peralatan menangkap ikan tambahan tuan/puan tidak dapat diluluskan pada masa ini.
                Keputusan ini dibuat setelah semakan terperinci oleh pihak Jabatan Perikanan Malaysia terhadap maklumat dan
                dokumen yang dikemukakan.
            </p>

            <p>Bagi memastikan proses seterusnya berjalan lancar, sila ambil perhatian terhadap langkah-langkah berikut:</p>
            <ol>
                <li>Semak semula maklumat permohonan dan dokumen sokongan supaya memenuhi kriteria yang ditetapkan.</li>
                <li>Kemaskini atau sediakan dokumen tambahan (jika perlu) sebelum membuat rayuan atau permohonan baharu.</li>
                <li>Hubungi Pejabat Perikanan Daerah yang berkenaan untuk mendapatkan penerangan lanjut berhubung keputusan ini.</li>
            </ol>

            <p>
                Jika tuan/puan tidak bersetuju dengan keputusan ini, rayuan boleh dikemukakan dalam tempoh 14 hari dari tarikh surat.
            </p>

            <div class="alert alert-info mt-4">
                <h6>Maklumat Sokongan</h6>
                <p style="margin-bottom: 5px;">Pejabat Perikanan Daerah KUALA TERENGGANU UTARA</p>
                <p style="margin-bottom: 5px;">Telefon: 09-000 0000</p>
                <p style="margin-bottom: 0;">Emel: dof.ktu@example.gov.my</p>
            </div>

            <p class="mt-4">
                Jabatan komited untuk membantu tuan/puan dalam memastikan permohonan seterusnya menepati syarat-syarat yang ditetapkan.
            </p>

            <div class="mt-5 text-center">
                <p>PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</p>
            </div>
        @endif
    </div>
</body>
</html>
