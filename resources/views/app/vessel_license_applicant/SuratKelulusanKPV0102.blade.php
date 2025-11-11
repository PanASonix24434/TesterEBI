<!DOCTYPE html>
<html lang="en">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Surat Kelulusan KPV0102</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 12pt; /* Changed from 10.5pt to 12pt */
            }
            .container {
                border: 1px solid black;
                padding: 10px;
            }
            .container-2 {
                margin: 50px;
            }
            .header {
                text-align: center;
                font-style: italic;
            }
            .section-title {
                text-align: center;
            }
            /* Font Size Classes */
            .font-small {
                font-size: 9pt;
            }
            .font-medium {
                font-size: 11pt;
            }
            .font-large {
                font-size: 14pt;
            }
            .font-extra-large {
                font-size: 16pt;
            }
            .form-table {
                width: 100%;
                border-collapse: collapse;
            }
            .form-table th {
                border: 1px solid black;
                padding: 5px;
            }
            .form-table td {
                border: 1px solid black;
                padding: 5px;
            }
            .form-table2 {
                width: 100%;
                border-collapse: collapse;
            }
            .form-table2 th {
                border: 1px solid black;
                padding: 15px;
            }
            .form-table2 td {
                border: 1px solid black;
                padding: 15px;
            }
            .input-line {
                display: inline-block;
                border-bottom: 1px dotted black;
                height: 12px;
            }
            .input-line-2 {
                display: inline-block;
                border-bottom: 1px dotted black;
                width: 100%;
                height: 12px;
            }
            .input-line-3 {
                display: inline-block;
                border-bottom: 1px dotted black;
                height: 12px;
            }
            .side-note {
                font-size: 9px;
                position: absolute;
                left: 0;
                top: 50px;
                width: 150px;
                text-align: left;
            }
            .main-content {
                text-align: left;
            }
            .page-break {
                page-break-after: always;
            }
            .input-line-4 {
                display: inline-block;
                border-bottom: 1px solid black;
                height: 12px;
            }
            .img_center {
                display: block;
                margin-left: auto;
                margin-right: auto;
            }

            .invisible-border {
            border: none !important;
            }

            footer { 
                position: fixed; 
                bottom: -60px; 
                left: 0px; 
                right: 0px; 
                height: 50px; 
                text-align: center;
            }

            /* Header for page 2 and beyond */
            @page {
                margin-top: 60px; /* Space for header */
            }

            @page :first {
                margin-top: 20px; /* Normal margin for first page */
            }

            header {
                position: fixed;
                top: -70px;
                left: 0px;
                right: 0px;
                height: 40px;
                text-align: center;
                padding: 10px;
                background-color: white;
            }

            /* Hide header on first page */
            .first-page header {
                display: none;
            }
        </style>
    </head>
    <body>

        <!-- Header (appears on page 2 and beyond) -->
        <header>
            <div class="font-small">
                <p style="text-align: right;">{{ $application->appr_letter_ref_no }}</p>
            </div>
        </header>

        <!--Page 1-->
        <div class="first-page">
        <table class="form-table">
            <tbody>
                <tr>
                    <td rowspan="2" style="width:15%; border: none;"><img src="{{ ('images/jata - Copy.png') }}" width="120" height="100"></td>
                    <td colspan="3" class="font-small" style="border: none; padding: 0; vertical-align: top;"><b>JABATAN PERIKANAN MALAYSIA</b><br>
                    <b>KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN MALAYSIA</b><br>
                    <i>(Department of Fisheries Malaysia<br>Ministry of Agriculture & Food Security Malaysia)</i>
                    </td>
                </tr>
                <tr>
                    <td class="font-small" style="width:55%; border: none; padding: 0; vertical-align: top;"><b>BAHAGIAN SUMBER PERIKANAN TANGKAPAN<br>
                    WISMA TANI, ARAS 1, BLOK 4G2,<br>
                    No. 30, PERSIARAN PERDANA, PRESINT 4<br>
                    PUSAT PENTADBIRAN KERAJAAN PERSEKUTUAN<br>
                    62628 PUTRAJAYA.</b><br></td>
                    <td class="font-small" style="width:10%; border: none; padding: 0; vertical-align: top;">Tel.<br>
                    Faks<br>
                    Portal rasmi<br>
                    E-mel
                    </td>
                    <td class="font-small" style="width:20%; border: none; padding: 0; vertical-align: top;">: 03-8870 4435<br>
                    : 03-8889 1233<br>
                    : <a href="https://www.dof.gov.my/" rel="noopener" target="_blank">www.dof.gov.my</a><br>
                    : pro@dof.gov.my
                    </td>
                </tr>
            </tbody>
        </table>
        <hr>
        <table class="form-table">
            <tbody>
                <tr>
                    <td style="width:50%; border: none; text-align: right;"></td>
                    <td style="width:20%; border: none; text-align: right;">Ruj. </td>
                    <td style="width:30%; border: none;">: {{ $application->appr_letter_ref_no }}</td>
                </tr>
                <tr>
                    <td style="width:50%; border: none; text-align: left;"><b><u>SEGERA DENGAN FAKS DAN POS</u></b></td>
                    <td style="width:20%; border: none; text-align: right;">Tarikh</td>
                    <td style="width:30%; border: none;">: {{ $date }}</td>
                </tr>
            </tbody>
        </table>
        <p><b>Pengarah Urusan</b><br>
        <b>{{ $application->vessel_company_name }} ({{ $application->company_reg_no }})</b><br>
        {{ $application->company_address }}<br>
        {{ $application->company_postcode }} {{ $application->company_district }} <b>{{ $application->company_city }}</b>
        </p>
        <p>Tuan,</p>
        <p><b>KEPUTUSAN PERMOHONAN DAN TAWARAN KELULUSAN PEROLEHAN VESEL DAN PERALATAN MENANGKAP IKAN (ZON {{ strtoupper($application->type_zone) }}) UNIT BAHARU JABATAN PERIKANAN MALAYSIA</b></p>
        <p>Dengan segala hormatnya, adalah saya diarah merujuk kepada perkara tersebut dan surat rayuan permohonan tuan APSB/DOF/02082023/AQL/0012 bertarikh {{ $date }}.</p>
        <p>2.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Dimaklumkan bahawa Mesyuarat Jawatankuasa Penilaian Pelesenan Laut Dalam/Tuna (JPPLD/T) Bil. 2/2023 pada {{ $date }} telah menilai dan menimbang dengan teliti permohonan perolehan vesel dan peralatan menangkap ikan unit baharu Zon {{ $application->type_zone }} oleh syarikat tuan.</p>
        <p>3.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sukacita dimaklumkan bahawa permohonan pihak tuan adalah <b><u>DILULUSKAN</u></b> seperti berikut:</p>
        <table class="form-table">
            <tbody>
                <tr>
                    <td style="width:33%; text-align:center;">No. Rujukan</td>
                    <td style="width:33%; text-align:center;">Jenis Perolehan</td>
                    <td style="width:33%; text-align:center;">Pangkalan</td>
                    @if($application->type_zone == 'C3/Angkut')
                    <td style="width:33%; text-align:center;">Kawasan Operasi</td>
                    @endif
                </tr>
                @if(!empty($vessels))
                @foreach($vessels as $vessel)
                <tr>
                    <td style="width:33%; text-align:center;">{{ $application->ref_no }} ({{ $loop->iteration }})</td>
                    @if(!empty($vessel->new_acquisition_type))
                    <td style="width:33%; text-align:center;">{{ $vessel->new_acquisition_type }}</td>
                    @else
                    <td style="width:33%; text-align:center;">{{ $vessel->acquisition_type }}</td>
                    @endif
                    @if(!empty($vessel->new_location))
                    <td style="width:33%; text-align:center;">{{ $vessel->new_location }}</td>
                    @else
                    <td style="width:33%; text-align:center;">{{ $vessel->location }}</td>
                    @endif
                    @if($application->type_zone == 'C3/Angkut')
                    <td style="width:33%; text-align:center;">{{ $vessel->fishing_area }}</td>
                    @endif
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
        <p>4.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Surat tawaran kelulusan ini adalah tertakluk kepada persetujuan pihak syarikat ke atas syarat-syarat kelulusan permohonan seperti di <b>Lampiran 1</b>.</p>
        <p>5.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sehubungan itu, pihak tuan dimohon untuk mengemukakan maklum balas Akuan Setuju Terima Tawaran dan Syarat-Syarat Kelulusan Perolehan Vesel dan Peralatan Menangkap Ikan (Zon {{ $application->type_zone }}) Unit Baharu seperti di Lampiran 2 dalam tempoh dua (2) minggu dari tarikh surat ini dikeluarkan. Tawaran ini akan ditarik balik dan dibatalkan sekiranya pihak tuan tidak memberikan maklum balas dalam tempoh masa yang ditetapkan. </p>
        <p>6.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mohon kerjasama pihak tuan untuk melengkapkan Borang Kepuasan Pelanggan bagi mematuhi Sistem Pengurusan Kualiti</p>
        <p>7.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Jabatan merakamkan ucapan tahniah atas usaha syarikat tuan untuk memajukan industri perikanan tuna negara.</p>
        <p>Sekian, terima kasih.</p>
        <p><b>"MALAYSIA MADANI"<br>
        "BERKHIDMAT UNTUK NEGARA"</b></p>
        <p>Saya yang menjalankan amanah,,</p>
        <br>
        <p></p>
        <p><b>(HAJI BAKRI BIN MISWAN)</b>
        <br>
        Timbalan Pengarah
        <br>
        b.p. Pengarah Kanan
        <br>
        Bahagian Sumber Perikanan Tangkapan
        <br>
        Jabatan Perikanan Malaysia
        <br>
        <b>PUTRAJAYA</b>
        </p>
        <p>
            s.k.:<br><br>
            YBhg. Dato Ketua Pengarah Perikanan Malaysia<br><br>
            YBrs. Timbalan Ketua Pengarah Perikanan (Pengurusan)<br><br>
            YBrs. Timbalan Ketua Pengarah Perikanan (Pembangunan)<br><br>
            Pengarah Kanan Bahagian Sumber Perikanan Tangkapan<br><br>
            Pengarah {{ Helper::getEntityNameById($application->app_entities_id) }}<br>
        </p>
        </div> <!-- End of first page -->
        
        <!-- Page break if needed for page 2 content -->
        <div class="page-break"></div>
        <p style="text-align: right;"><b>LAMPIRAN 1</b></p>
        <p style="text-align: center;"><b>SYARAT-SYARAT KELULUSAN PEROLEHAN VESEL DAN PERALATAN<br>MENANGKAP IKAN (ZON {{ strtoupper($application->type_zone) }}) UNIT BAHARU<br>JABATAN PERIKANAN MALAYSIA</b></p>
        <table class="form-table2">
            <tbody>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b>1.</b></td>
                    <td colspan="2" style="width:95%; border: none;">Kelulusan ini adalah khusus kepada <b>{{ $application->vessel_company_name }}</b> sahaja. Kelulusan ini tidak dibenarkan dijual/sewa/pajak/subpajak kepada individu atau syarikat lain.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b>2.</b></td>
                    <td colspan="2" style="width:95%; border: none;"><b>SYARAT PEROLEHAN VESEL BINA BAHARU</b></td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">2.1</td>
                    <td style="width:90%; border: none;">Sebelum perolehan vesel dilaksanakan, syarikat hendaklah mempunyai Sijil Kelulusan Perolehan Vesel dan Peralatan Menangkap Ikan Tuna Zon C3 yang sah.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">2.2</td>
                    <td style="width:90%; border: none;">Ukuran muatan vesel adalah mengikut kiraan berat semasa yang diamalkan oleh Jabatan Perikanan Malaysia dengan formula Panjang (m) x Lebar (m) x Dalam (m) x 0.283 = Muatan (GRT) dan berdasarkan muatan GT daripada Pelan Am Vesel (GA Plan)</td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
