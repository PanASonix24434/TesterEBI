<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Lesen_Surat Tawaran Persetujuan Perolehan MPPI Terpakai Tempatan</title>
    <style>
        @page {
            margin: 2.5cm 2cm;
            /* Hide page numbers, date, URL, and title */
            @top-left { content: ""; }
            @top-center { content: ""; }
            @top-right { content: ""; }
            @bottom-left { content: ""; }
            @bottom-center { content: ""; }
            @bottom-right { content: ""; }
        }

        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 0; }
            /* Additional header/footer removal */
            header, footer { display: none !important; }
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #000;
        }

        .page-1 {
            position: relative;
            min-height: 24cm;
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 14px;
            z-index: 1000;
        }

        .print-btn:hover {
            background: #218838;
        }

        /* Page 1 styles */
        .header-table {
            width: 100%;
            margin-bottom: 5px;
        }

        .logo-cell {
            width: 110px;
            vertical-align: top;
            padding-right: 10px;
        }

        .logo-img {
            width: 100px;
            height: auto;
        }

        .header-text {
            vertical-align: top;
            font-size: 9.5pt;
            line-height: 1.3;
        }

        .contact-cell {
            width: 180px;
            vertical-align: top;
            text-align: left;
            font-size: 9pt;
            line-height: 1.4;
        }

        .dotted-line {
            border-bottom: 1px dotted #000;
            margin: 3px 0 10px 0;
        }

        .ref-section {
            text-align: right;
            margin: 15px 0 10px 0;
            font-size: 11pt;
        }

        .motto-right {
            text-align: right;
            font-style: italic;
            font-size: 10pt;
            margin: 10px 0 20px 0;
        }

        .addressee {
            margin: 20px 0;
            line-height: 1.4;
        }

        .subject {
            font-weight: bold;
            text-align: center;
            margin: 25px 0 20px 0;
            line-height: 1.5;
        }

        .content-text {
            text-align: justify;
            margin: 12px 0;
        }

        .approval-details {
            margin: 15px 0 15px 40px;
        }

        .footer-motto {
            text-align: center;
            position: absolute;
            bottom: 50px;
            left: 0;
            right: 0;
        }

        .mydof-logo {
            color: red;
            font-weight: bold;
            font-size: 16pt;
            font-style: italic;
            margin: 5px 0;
        }

        /* Page 2 styles */
        .signature-motto {
            text-align: center;
            font-weight: bold;
            margin: 40px 0 30px 0;
        }

        .signature-text {
            margin: 30px 0 10px 0;
        }

        .signature-name {
            margin: 60px 0 5px 0;
        }

        .sk-section {
            margin-top: 40px;
            line-height: 1.8;
        }

        /* Page 3 - Lampiran styles */
        .lampiran-header {
            text-align: right;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .lampiran-title {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 15px;
            font-size: 11pt;
        }

        .lampiran-content {
            font-size: 10pt;
            line-height: 1.4;
            text-align: justify;
        }

        .lampiran-content p {
            margin: 8px 0;
        }

        .lampiran-list {
            margin-left: 30px;
        }

        .lampiran-sublist {
            margin-left: 20px;
            list-style-type: none;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">
        Cetak Surat
    </button>

    <!-- PAGE 1 -->
    <div class="page-1">
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="logo-cell">
                <img src="{{ asset('images/jata.png') }}" alt="Jata Negara" class="logo-img">
            </td>
            <td class="header-text">
                <strong>JABATAN PERIKANAN MALAYSIA<br>
                KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN MALAYSIA</strong><br>
                <em>(Department of Fisheries Malaysia<br>
                Ministry of Agriculture & Food Security Malaysia)</em><br>
                <strong>BAHAGIAN SUMBER PERIKANAN TANGKAPAN<br>
                WISMA TANI, ARAS 1, BLOK 4G2,<br>
                NO. 30, PERSIARAN PERDANA, PRESINT 4<br>
                PUSAT PENTADBIRAN KERAJAAN PERSEKUTUAN<br>
                62628 PUTRAJAYA.</strong>
            </td>
            <td class="contact-cell">
                <br><br>
                Tel &nbsp;&nbsp;&nbsp;: 03-8870 4435<br>
                Faks &nbsp;: 03-8889 1233<br>
                Portal rasmi : HYPERLINK
            </td>
        </tr>
    </table>

    <div class="dotted-line"></div>

    <div class="ref-section">
        Ruj. Kami &nbsp;: {{ $application->surat_keputusan_number ?? 'Prk.ML.41/53/11 Jld. ( )' }}<br>
        Tarikh &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $application->surat_keputusan_generated_at ? $application->surat_keputusan_generated_at->format('F Y') : now()->format('F Y') }}
    </div>

    <div class="motto-right">
        PERIKANAN PRODUKTIF MENJANA TRANSFORMASI
    </div>

    <div class="addressee">
        @if($application->jenis_pemilikan === 'syarikat')
        <strong>Pengarah Urusan,</strong><br>
        @endif
        <strong>
        @if($application->jenis_pemilikan === 'syarikat')
            {{ strtoupper($application->nama_syarikat) }} ({{ $application->no_pendaftaran_syarikat }})<br>
            {{ $application->alamat_semasa_syarikat }}<br>
            {{ $application->poskod_syarikat }} {{ strtoupper($application->daerah_syarikat) }}
        @else
            {{ strtoupper($application->applicant_name) }}<br>
            {{ $application->alamat_1 }}<br>
            @if($application->alamat_2){{ $application->alamat_2 }}<br>@endif
            {{ $application->poskod }} {{ strtoupper($application->daerah) }}
        @endif
        </strong>
    </div>

    <p>Tuan,</p>

    <div class="subject">
        PERMOHONAN PEROLEHAN UNIT BAHARU LESEN VESEL<br>
        MENUNGGU PERANTI PENGUMPUL IKAN (MPPI) BAGI VESEL INDUK<br>
        PUKAT JERUT IKAN {{ strtoupper($application->nama_vesel_1 ?? 'XXXXXXXX') }}
    </div>

    <p class="content-text">Dengan segala hormatnya permohonan tuan <strong>No. Ruj.: {{ $application->no_rujukan }}</strong> adalah berkaitan.</p>

    <p class="content-text">2. &nbsp;&nbsp;&nbsp;Sukacita dimaklumkan bahawa permohonan tuan untuk perolehan unit baharu lesen vesel MPPI kepada Vesel Induk <strong>{{ $application->nama_vesel_1 ?? 'xxxxxx' }}</strong> adalah <strong><u>DILULUSKAN</u></strong> oleh Ketua Pengarah Perikanan Malaysia seperti berikut:</p>

    <div class="approval-details">
        <strong>Bil. Vesel Diluluskan</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;&nbsp;Satu (1)<br><br>
        <strong>Syarat Perolehan<br>Vesel</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;&nbsp;Terpakai tempatan
    </div>

    <p class="content-text">3. &nbsp;&nbsp;&nbsp;Syarat-syarat kelulusan permohonan seperti di <strong>Lampiran 1</strong>.</p>

    <div class="footer-motto">
        <p style="margin: 0;">PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</p>
        <p class="mydof-logo">myDOF</p>
        <p style="font-size: 9pt; font-style: italic; margin: 0;">Pengaruh Perikanan</p>
    </div>
    </div>

    <!-- PAGE 2 -->
    <div style="page-break-before: always;"></div>

    <p class="content-text">4. &nbsp;&nbsp;&nbsp;Sehubungan itu, tuan adalah dimohon untuk mematuhi semua syarat-syarat kelulusan ini.</p>

    <p class="content-text">Sekian, terima kasih.</p>

    <div class="signature-motto">
        "MALAYSIA MADANI"<br>
        "BERKHIDMAT UNTUK NEGARA"
    </div>

    <div class="signature-text">
        Saya yang menjalankan amanah,
    </div>

    <div class="signature-name">
        <strong>({{ $application->pkSptReviewer->name ?? 'xxxxxxxxxxxxxxxx' }})</strong><br>
        Pengarah Kanan<br>
        Bahagian Sumber Perikanan Tangkapan<br>
        Jabatan Perikanan Malaysia<br>
        <strong>PUTRAJAYA</strong>
    </div>

    <div class="sk-section">
        s.k.:<br><br>
        YBhg. Dato' Ketua Pengarah Perikanan Malaysia<br><br>
        YBrs. Timbalan Ketua Pengarah Perikanan (Pengurusan)<br><br>
        Pengarah Perikanan <strong>{{ $application->negeri ?? 'Negeri Vesel Berpangkalan' }}</strong>
    </div>

    <!-- PAGE 3 - LAMPIRAN 1 -->
    <div style="page-break-before: always; page-break-after: always;"></div>

    <div class="lampiran-header">LAMPIRAN 1</div>

    <div class="lampiran-title">
        <strong>SYARAT-SYARAT KELULUSAN PEROLEHAN LESEN VESEL MENUNGGU<br>
        PERANTI PENGUMPUL IKAN (MPPI) – VESEL TERPAKAI TEMPATAN</strong>
    </div>

    <div class="lampiran-content">
        <p>1. &nbsp;Syarat – syarat Kelulusan Perolehan :</p>

        <div class="lampiran-list">
            <p>1.1 &nbsp;Lesen Vesel hendaklah dibatalkan terlebih dahulu sebelum vesel tersebut boleh dilesenkan sebagai vesel MPPI kepada vesel induk (<strong>*{{ $application->no_pendaftaran_vesel_1 ?? 'No.Vesel Induk' }}</strong>);</p>

            <p>1.2 &nbsp;Vesel tersebut mestilah diperiksa dan diukur semula mengikut tatacara pengukuran vesel penangkapan ikan dan disahkan bahawa vesel berkenaan adalah vesel asal. Vesel hendaklah bermuatan tidak melebihi <strong>40.0 GRT</strong> dan menggunakan enjin berkuasa kuda tidak melebihi <strong>250 kk</strong>;</p>

            <p>1.3 &nbsp;Vesel tersebut mestilah bebas daripada sebarang tuntutan oleh mana-mana pihak dan adalah menjadi tanggungjawab sepenuhnya oleh pemilik vesel berkenaan untuk menyelesaikan sebarang tuntutan (jika ada) ke atas vesel tersebut;</p>

            <p>1.4 &nbsp;Jabatan Perikanan tidak bertanggungjawab ke atas apa-apa jua risiko yang dihadapi berhubung dengan pembelian vesel tersebut dan adalah menjadi tanggungjawab sepenuhnya oleh pembeli selepas mengambil alih dan mengusahakan vesel berkenaan;</p>

            <p>1.5 &nbsp;Vesel MPPI tersebut <strong>TIDAK DIBENARKAN</strong> dilengkapi atau membawa sebarang peralatan untuk tujuan menangkap ikan. Vesel berkenaan hanya berfungsi sebagai vesel bantuan kepada vesel induk (<strong>*{{ $application->no_pendaftaran_vesel_1 ?? 'No. Pendaftaran vesel induk' }}</strong>) sahaja;</p>

            <p>1.6 &nbsp;Vesel MPPI tersebut <strong>TIDAK DIBENARKAN</strong> ditukar fungsinya kepada vesel penangkapan ikan di kemudian hari kelak selaras dengan Dasar dan Prosedur Pelesenan DOF;</p>

            <p>1.7 &nbsp;Vesel MPPI yang diluluskan ini hendaklah berpangkalan dan beroperasi dari pangkalan yang telah diluluskan oleh DOF;</p>

            <p>1.8 &nbsp;Vesel MPPI hendaklah beroperasi mengikut zon vesel induk iaitu:</p>

            <div class="lampiran-sublist">
                <p>1.8.1 &nbsp;Zon C Pantai Timur &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;– 12 batu nautika dan ke atas<br>
                1.8.2 &nbsp;Zon C2 Pantai Timur &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;– 30 batu nautika dan ke atas<br>
                1.8.3 &nbsp;Zon C dan C2 Pantai Barat &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;– 15 batu nautika dan ke atas</p>
            </div>

            <p>1.9 &nbsp;Pemasangan dan penggunaan lampu <strong>dihadkan ke 30kw</strong> kuasa generator sahaja dan pemasangan lampu hanya dibenarkan di kawasan operasi vesel induk;</p>

            <p>1.10 Kedudukan unjam/peranti pengumpul ikan yang dipasang hendaklah direkodkan mengikut saiz serta nilainya dan memastikan ianya tidak mengganggu laluan pelayaran/perkapalan;</p>

            <p>1.11 Tempoh sah lesen vesel MPPI tersebut <strong>hendaklah sama</strong> dengan tempoh sah lesen vesel induk dan pendaftaran vesel MPPI yang dibenarkan adalah <strong>tidak melebihi SATU (1) unit bagi Zon C dan DUA (2) unit bagi Zon C2</strong>;</p>

            <p>1.12 Tempoh sah kelulusan ini adalah <strong>enam (6) bulan</strong> daripada tarikh surat kelulusan ini; dan</p>

            <p>1.13 Proses pendaftaran vesel perlu dimohon di dalam sistem eLesen. Kegagalan pemilik memohon pendaftaran di dalam sistem eLesen, boleh menyebabkan pendaftaran vesel terpakai tersebut tidak dipertimbangkan.</p>
        </div>
    </div>

</body>
</html>
