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
            /* Nested table styling */
            .nested-table {
                width: 100%;
                border-collapse: collapse;
                margin: 5px 0;
            }
            .nested-table td {
                border: none;
                padding: 2px 5px;
                font-size: inherit;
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
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">2.3</td>
                    <td style="width:90%; border: none;">Syarikat perlu menghantar laporan kemajuan pembinaan vesel bina baru setiap 3 bulan kepada Jabatan Perikanan Malaysia bersama pelan am vesel (GA Plan).</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">2.4</td>
                    <td style="width:90%; border: none;">Dalam proses pembinaan vesel secara bina baru, tanda pengenalan vesel dan Tin Plate harus dipasang dihaluan vesel atau tiang sari.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">2.5</td>
                    <td style="width:90%; border: none;">Sebelum pemasangan dek vesel, pemohon hendaklah memaklumkan kepada Jabatan Perikanan Malaysia. </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">2.6</td>
                    <td style="width:90%; border: none;">Syarikat hendaklah menghantar laporan pembinaan vesel setiap 3 bulan.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">2.7</td>
                    <td style="width:90%; border: none;">Pemantauan hendaklah dipertanggungjawabkan kepada PPN di mana vesel akan dilesenkan atau mendapatkan kerjasama PPN di mana vesel dibina.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">2.8</td>
                    <td style="width:90%; border: none;">Pemeriksaan vesel hendaklah dijalankan oleh pegawai Jabatan Perikanan Malaysia dan/atau oleh pemeriksa vesel bertauliah (Ship Surveyor).</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">2.9</td>
                    <td style="width:90%; border: none;">Vesel hendaklah didaftarkan vesel bendera Malaysia di bawah Jabatan Laut Malaysia dan mengemukakan Sijil Pendaftaran Vesel Malaysia.</td>
                </tr>
            </tbody>
        </table>
        <!-- Page break if needed for page 3 content -->
        {{-- <div class="page-break"></div> --}}
        <table class="form-table2">
            <tbody>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b>3.</b></td>
                    <td colspan="2" style="width:95%; border: none;"><b>SYARAT PEROLEHAN VESEL TERPAKAI</b></td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.1</td>
                    <td style="width:90%; border: none;">Sebelum perolehan vesel dilaksanakan, syarikat hendaklah mempunyai Sijil Kelulusan Perolehan Vesel dan Peralatan Menangkap Ikan Tuna Zon C3 yang sah.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.2</td>
                    <td style="width:90%; border: none;">Ukuran muatan vesel adalah mengikut kiraan berat semasa yang diamalkan oleh Jabatan Perikanan Malaysia dengan formula Panjang (m) x Lebar (m) x Dalam (m) x 0.283 = Muatan (GRT) dan berdasarkan muatan GT daripada Pelan Am Vesel (GA Plan)</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.3</td>
                    <td style="width:90%; border: none;">Vesel hendaklah bebas dari sebarang aktiviti Illegal, Unreported and Unregulated (IUU Fishing). Pengesahan daripada negara vesel dibina (bina baru) dan negara asal sebelum vesel didaftarkan sebagai vesel Malaysia mestilah diperolehi.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.4</td>
                    <td style="width:90%; border: none;">Pembelian vesel mestilah dibuat secara teratur dengan menyediakan <b>perjanjian jual beli yang sah serta diperakukan sah oleh Kedutaan/Suruhanjaya Tinggi/Konsulat Malaysia di negara asal vesel atau disahkan oleh Kedutaan/Suruhanjaya Tinggi/Konsulat negara asal vesel di Malaysia.</b> Dokumen perjanjian jual beli <b>mestilah ditandatangani dan disaksikan di hadapan peguam / Pesuruhjaya Sumpah serta di mati setem (stamping).</b></td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.5</td>
                    <td style="width:90%; border: none;">Pembayaran pembelian vesel mestilah di buat melalui <b>pinjaman dari mana-mana institusi kewangan atau pembayaran terus ke dalam akaun bank penjual melalui bank dalam bentuk tunai/cek/arahan pindahan/kiriman luar negeri yang diuruskan melalui peguam</b> samada bagi bayaran penuh atau bayaran secara ansuran (installment). </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.6</td>
                    <td style="width:90%; border: none;">Slip pembayaran dan akuan terimaan pembayaran hendaklah dikemukakan kepada Jabatan Perikanan sebagai bukti pembayaran ke atas pembelian vesel dan hendaklah disahkan oleh Kedutaan/Suruhanjaya Tinggi/Konsulat Malaysia di negara asal vesel atau disahkan oleh Kedutaan/Suruhanjaya Tinggi/Konsulat negara asal vesel di Malaysia.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.7</td>
                    <td style="width:90%; border: none;">Syarikat hendaklah bertanggungjawab sepenuhnya untuk <b>mematuhi segala prosedur dan peraturan yang ditetapkan oleh Bank Negara Malaysia</b> berhubung dengan pengaliran keluar mata wang Malaysia ke luar negara bagi tujuan pembelian vesel ini.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.8</td>
                    <td style="width:90%; border: none;">Syarikat hendaklah bertanggungjawab untuk <b>menjelaskan sebarang bentuk cukai yang ditetapkan</b> oleh Jabatan/Agensi yang berkaitan ke atas perolehan vesel dari luar negara dan hendaklah menunjukkan resit pembayaran kepada Jabatan Perikanan.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.9</td>
                    <td style="width:90%; border: none;">Vesel mestilah <b>bebas daripada sebarang tuntutan hakmilik oleh mana-mana pihak.</b> Adalah menjadi tanggungjawab sepenuhnya syarikat untuk menyelesaikan sebarang tuntutan ke atas vesel tersebut.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.10</td>
                    <td style="width:90%; border: none;">Vesel tersebut mestilah <b>diperakukan dan disahkan tentang keupayaan serta layak layar</b> oleh satu badan yang sah dan diiktiraf oleh negara asal vesel atau negara Malaysia.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.11</td>
                    <td style="width:90%; border: none;">Vesel hendaklah mengikut serta memenuhi spesifikasi dan kriteria piawai antarabangsa seperti yang telah ditetapkan oleh Jabatan Perikanan Malaysia.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.12</td>
                    <td style="width:90%; border: none;">Sebelum vesel boleh dibawa masuk untuk pemeriksaan, syarikat hendaklah mengemukakan permohonan Sijil Laluan Pelayaran dan mengemukakan dokumen-dokumen vesel negara asal seperti berikut:
                        <table class="form-table">
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">i.</td>
                            <td style="width:95%; border: none; padding: 5px;">Sijil Pendaftaran Vesel,</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px; ">ii.</td>
                            <td style="width:95%; border: none; padding: 5px;">Lesen Penangkapan Ikan,</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">iii.</td>
                            <td style="width:95%; border: none; padding: 5px;">Authorisation to Fish,</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">iv.</td>
                            <td style="width:95%; border: none; padding: 5px;">Sijil Pembatalan Pendaftaran Vesel,</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">v.</td>
                            <td style="width:95%; border: none; padding: 5px;">Pelan Am Vesel (GA Plan)</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">vi.</td>
                            <td style="width:95%; border: none; padding: 5px;">Sijil Pemeriksaan Vesel (layak layar) </td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">vii.</td>
                            <td style="width:95%; border: none; padding: 5px;">Certificate of Classification</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">viii.</td>
                            <td style="width:95%; border: none; padding: 5px;">Safety equipment certificate</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">ix.</td>
                            <td style="width:95%; border: none; padding: 5px;">International Tonnage Certificate</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">x.</td>
                            <td style="width:95%; border: none; padding: 5px;">International Oil Pollution Certificate</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">xi.</td>
                            <td style="width:95%; border: none; padding: 5px;">Senarai Kru vesel</td>
                        </tr>
                        <tr>
                            <td style="width:5%; text-align: center; border: none; vertical-align: top; padding: 5px;">xii.</td>
                            <td style="width:95%; border: none; padding: 5px;">Kebenaran Pelabuhan (Port Clearance) terakhir </td>
                        </tr>
                    </table>
                    </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.13</td>
                    <td style="width:90%; border: none;">Jabatan Perikanan Malaysia <b>tidak akan bertanggungjawab ke atas apa-apa juga risiko yang dihadapi</b> berhubung dengan pembelian vesel ini dan adalah menjadi tanggungjawab sepenuhnya pihak syarikat selepas mengambil alih dan mengusahakan vesel ini.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.14</td>
                    <td style="width:90%; border: none;">Vesel hendaklah mengikut serta memenuhi spesifikasi dan kriteria piawaian antarabangsa berkaitan <b>Hygeine On board (HOB)</b> seperti yang telah ditetapkan oleh Jabatan Perikanan Malaysia.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.15</td>
                    <td style="width:90%; border: none;"><b>Pemeriksaan vesel untuk tujuan pendaftaran dan pelesenan kali pertama</b> mestilah dilakukan di Pulau Pinang atau Langkawi, Kedah atau mana-mana pelabuhan perikanan yang dibenarkan oleh Jabatan Perikanan Malaysia dan hendaklah diperakui dan disahkan oleh pegawai dari Jabatan Perikanan Malaysia. </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.16</td>
                    <td style="width:90%; border: none;">Pemeriksaan vesel hendaklah dijalankan oleh pegawai Jabatan Perikanan Malaysia dan/atau oleh pemeriksa vesel bertauliah (Ship Surveyor).</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">3.17</td>
                    <td style="width:90%; border: none;">Vesel hendaklah didaftarkan vesel bendera Malaysia di bawah Jabatan Laut Malaysia dan mengemukakan Sijil Pendaftaran Vesel Malaysia.</td>
                </tr>
            </tbody>
        </table>
        <!-- Page break if needed for page 4 content -->
        {{-- <div class="page-break"></div> --}}
        <table class="form-table2">
            <tbody>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b>4.</b></td>
                    <td colspan="2" style="width:95%; border: none;"><b>SYARAT PENGOPERASIAN VESEL</b></td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.1</td>
                    <td style="width:90%; border: none;">Kawasan operasi yang dibenarkan adalah di Lautan Hindi sahaja.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.2</td>
                    <td style="width:90%; border: none;">Vesel perlu mendapat kebenaran bertulis Ketua Pengarah Perikanan Malaysia iaitu Authorization to Fish Outside The Malaysian EEZ (ATF) dan mematuhi terma dan syarat yang ditetapkan. </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.3</td>
                    <td style="width:90%; border: none;"><b>Tempoh sah ATF</b> adalah <b>dua belas bulan</b> dari tarikh vesel dilesenkan.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.4</td>
                    <td style="width:90%; border: none;">Vesel tidak dibenarkan terlibat dengan sebarang aktiviti Ilegal, Unreported, Unregulated Fishing (IUU).</b></td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.5</td>
                    <td style="width:90%; border: none;"><b>Alat Mobile Transceiver Unit, (MTU)</b> hendaklah terlebih dahulu dipasang pada vesel sebelum vesel boleh didaftar dan dilesenkan. <b>Syarikat juga perlu membiayai fi pendaftaran, fi akses, airtime dan lain-lain kos berkaitan MTU.</b></td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.6</td>
                    <td style="width:90%; border: none;">Alat MTU mestilah sentiasa berfungsi dan aktif sepanjang masa, sebarang <b>pengubahsuaian / pemindahan alat MTU</b> adalah <b>dilarang.</b></td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.7</td>
                    <td style="width:90%; border: none;">Vesel hendaklah dilengkapi dengan peralatan pelayaran dan keselamatan sebagaimana yang telah ditetapkan oleh <b>Ordinan Perkapalan Saudagar 1985</b> (MSO 1985) dan mempunyai sijil keselamatan vesel. </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.8</td>
                    <td style="width:90%; border: none;"><b>Semua alat Radio Komunikasi di dalam vesel hendaklah berdaftar dengan Suruhanjaya Komunikasi dan Multimedia Malaysia (SKMM)</b> bagi mendapatkan <b>Sijil Penguntukan Radas</b> (Apparatus Assignment). </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.9</td>
                    <td style="width:90%; border: none;">Vesel hendaklah <b>berpangkalan, mendaratkan dan memasarkan 100% hasil tangkapan di Pelabuhan Pulau Pinang</b> atau mana-mana pelabuhan tempatan atau antarabangsa (Designated Tuna Port) dengan kebenaran bertulis Jabatan Perikanan Malaysia. </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.10</td>
                    <td style="width:90%; border: none;"><b>Pengisytiharaan maklumat operasi penangkapan ikan tuna</b> (tarikh, lokasi, jumlah, berat dan saiz frekuensi hasil tangkapan mengikut spesies) melalui <b>National Logbook</b> atau <b>e-Logbook</b> perlu dihantar kepada Jabatan Perikanan Malaysia <b>setiap minggu</b> secara elektronik. Pengisytiharaan operasi termasuk juga tangkapan secara tidak sengaja (bycatch) bagi spesies terancam (sharks, rays, marine turtle, cetacean, seabirds). </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.11</td>
                    <td style="width:90%; border: none;">Syarikat hendaklah menempatkan <b>Observer On Board</b> di atas vesel dan segala kos adalah dibawah tanggungan pihak syarikat.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.12</td>
                    <td style="width:90%; border: none;"><b>Permohonan kemasukan vesel ke pelabuhan</b> (entry into port), <b>permohonan kebenaran mendarat ikan tuna, pengisytiharaan pendaratan ikan tuna</b> (spesies, jenis produk, kawasan tangkapan dan kuantiti) dan <b>pemasaran ikan tuna</b> perlu dihantar kepada Jabatan Perikanan Malaysia dalam tempoh <b>2 minggu</b> sebelum tarikh permohonan.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.13</td>
                    <td style="width:90%; border: none;"><b>Pengambilan keperluan asas dan bahan input operasi vesel</b> seperti bekalan makanan, bahan api, air dan umpan hendaklah diperolehi daripada syarikat pembekal yang berdaftar di <b>Pelabuhan Pulau Pinang</b> atau mana-mana pelabuhan tempatan atau antarabangsa (Designated Tuna Port) dengan kebenaran bertulis Jabatan Perikanan Malaysia. </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.14</td>
                    <td style="width:90%; border: none;"><b>Vesel dilarang untuk menyimpan bahan api atau bekas simpanan bahan api di dalam petak simpanan ikan.</b></td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.15</td>
                    <td style="width:90%; border: none;"><b>Pemunggahan ikan di tengah laut adalah tidak dibenarkan</b> kecuali dengan kebenaran Jabatan Perikanan Malaysia.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.16</td>
                    <td style="width:90%; border: none;">Sekiranya hasil tangkapan hendak dieksport, ia hendaklah mematuhi prosedur eksport yang telah ditetapkan oleh Jabatan/Agensi yang berkaitan serta disokong dengan dokumen yang sah.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.17</td>
                    <td style="width:90%; border: none;"><b>Penyelenggaraan dan pembaikian vesel hendaklah dilakukan di dalam negara.</b> Jika penyelenggaraan dan pembaikan vesel perlu dilakukan di luar negara syarikat perlu mendapatkan kebenaran bertulis daripada Jabatan Perikanan Malaysia.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.18</td>
                    <td style="width:90%; border: none;">Sekiranya didapati mana-mana dokumen tidak sah/palsu atau apa-apa maklumat yang diberikan adalah tidak sah, tindakan pembatalan lesen akan dibuat serta-merta.</td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">4.19</td>
                    <td style="width:90%; border: none;">Vesel hendaklah mematuhi <b>semua syarat pelesenan</b> vesel dan peralatan menangkap ikan tuna sedia ada, <b>mematuhi Akta Perikanan 1985 dan Peraturan-Peraturan di bawahnya</b> serta <b>mematuhi peraturan, terma dan syarat-syarat yang ditetapkan oleh RFMO</b> dari semasa ke semasa. </td>
                </tr>
            </tbody>
        </table>
        <!-- Page break if needed for page 5 content -->
        {{-- <div class="page-break"></div> --}}
        <table class="form-table2">
            <tbody>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b>5.</b></td>
                    <td colspan="2" style="width:95%; border: none;"><b>SYARAT PENGGUNAAN KRU DI ATAS VESEL </b></td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">5.1</td>
                    <td style="width:90%; border: none;">Syarikat adalah digalakkan untuk menggunakan kru warga tempatan walaubagaimanapun penggunaan kru warga asing yang telah melepasi tapisan keselamatan adalah dibenarkan sehingga 100%. </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">5.2</td>
                    <td style="width:90%; border: none;">Semua kru warga asing hendaklah mempunyai dokumen pengenalan diri (Passport Antarabangsa) yang sah. </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">5.3</td>
                    <td style="width:90%; border: none;">Syarikat hendaklah mengemukakan senarai terkini kru yang bekerja di atas vesel kepada Jabatan setiap tahun atau sekiranya berlakunya pertukaran kru. </td>
                </tr>
                <tr>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;"><b></b></td>
                    <td style="width:5%; text-align: center; border: none; vertical-align: top;">5.4</td>
                    <td style="width:90%; border: none;">Nakhoda vesel hendaklah mempunyai kelayakan atau sijil kompetensi membawa vesel. </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
