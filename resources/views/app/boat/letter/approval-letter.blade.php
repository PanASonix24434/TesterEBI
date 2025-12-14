<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8" />
    <title>Kelulusan Permohonan Lesen Sampan Khas</title>
    <style>
        @page {
            size: A4;
            margin: 20mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        .page {
            width: 100%;
        }

        .header-table td {
            vertical-align: top;
        }

        .reference {
            margin-top: 15px;
            font-size: 12pt;
            text-align: right;
        }

        .address {
            margin-top: 20px;
            font-size: 12pt;
        }

        .salutation {
            margin-top: 15px;
        }

        .subject {
            margin-top: 20px;
            text-decoration: underline;
            font-weight: bold;
        }

        .content {
            margin-top: 15px;
        }

        .tabbed {
            margin-left: 25px;
            text-indent: -25px;
            padding-left: 25px;
        }

        .closing {
            margin-top: 30px;
        }

        .motto {
            text-align: center;
            font-weight: bold;
            margin-top: 15px;
        }

        .signature {
            margin-top: 50px;
        }

        .cc {
            margin-top: 40px;
            font-size: 11pt;
        }
    </style>
</head>

<body>

    <div class="page">
        <table width="100%" class="header-table">
            <tr>
                <td width="75%">
                    <table>
                        <tr>
                            <td style="padding-right: 10px;">
                                <img src="{{ public_path('images/jata.png') }}" height="70">
                            </td>
                            <td style="font-size: 10pt; line-height: 1.3;">
                                <strong>
                                    JABATAN PERIKANAN MALAYSIA<br>
                                    KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN
                                </strong><br>
                                <span style="font-size: 8pt; font-style: italic;">
                                    (Department of Fisheries Malaysia Ministry of Agriculture & Food Security)
                                </span><br>
                                <span style="font-size: 9pt;">
                                    BAHAGIAN SUMBER PERIKANAN TANGKAPAN<br>
                                    WISMA TANI, ARAS 1, BLOK 4G2<br>
                                    NO. 30, PERSIARAN PERDANA, PRESINT 4<br>
                                    62628 PUTRAJAYA
                                </span>
                            </td>
                        </tr>
                    </table>
                </td>

                <td width="25%" align="right" style="font-size: 9pt; line-height: 1.3;">
                    <strong>Telefon:</strong> 03-8870 4406<br>
                    <strong>Faks:</strong> 03-8889 1233<br>
                    <strong>Laman Web:</strong> www.dof.gov.my
                </td>
            </tr>
        </table>

        <div class="reference">
            Ruj. Kami: Prk. Ml. {{ $application->app_ref_no ?? '' }}<br>
            Tarikh: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </div>

        <div class="address">
            Pengarah<br>
            Pejabat Perikanan Negeri Johor,<br>
            Kompleks Jabatan Perikanan Negeri Johor,<br>
            Jalan Pendas Laut,<br>
            81550, Gelang Patah,<br>
            <strong>JOHOR DARUL TA'ZIM</strong>
        </div>

        <p class="salutation">Tuan,</p>

        <p class="subject">KELULUSAN PERMOHONAN LESEN SAMPAN KHAS 2023 NEGERI JOHOR</p>

        <div class="content">
            <p style="text-indent: 0.5in;">
                Dengan segala hormatnya saya merujuk perkara di atas dan surat daripada Pejabat Perikanan Negeri (PPN)
                Johor
                dengan rujukan Prk.XXXX/2025 Jld 11 (86) bertarikh Jun 2023 adalah berkaitan.
            </p>
        </div>

        <div class="content">
            <p>
                2. Sukacita dimaklumkan bahawa permohonan Lesen Sampan Khas 2023 negeri Johor adalah
                <strong>DILULUSKAN</strong>. Sebanyak lima belas (15) orang nelayan baru yang telah ditemuduga dan
                disiasat
                untuk permohonan kelulusan lesen sampan khas bagi menggantikan kuota lesen sedia ada di Negeri Johor.
                Permohonan sebanyak 15 orang ini adalah <strong>diluluskan dengan syarat-syarat pengeluaran lesen sampan
                    khas</strong>
                seperti berikut:-
            </p>

            <p class="tabbed">2.1&nbsp;&nbsp;&nbsp;Nelayan tulen dan pendapatan utama adalah daripada hasil menangkap
                ikan;</p>
            <p class="tabbed">2.2&nbsp;&nbsp;&nbsp;Ahli Persatuan Nelayan Kawasan (PNK) dan memiliki Kad Pendaftaran
                Nelayan. Tempoh sah Kad Pendaftaran Nelayan (KPN) hendaklah sama dengan tarikh sah lesen dikeluarkan dan
                dicop dengan perkataan 'KELULUSAN KHAS' di muka depan KPN;</p>
            <p class="tabbed">2.3&nbsp;&nbsp;&nbsp;Sampan hendaklah berukuran tidak melebihi 15 meter (m) panjang, tidak
                berenjin atau berenjin sangkut tidak melebihi 200 kuasa kuda (hp);</p>
            <p class="tabbed">2.4&nbsp;&nbsp;&nbsp;Di usaha sendiri oleh pemilik;</p>
            <p class="tabbed">2.5&nbsp;&nbsp;&nbsp;Dilesenkan bagi peralatan tradisional bergerak sahaja;</p>
            <p class="tabbed">2.6&nbsp;&nbsp;&nbsp;Dilarang dipindah milik kecuali atas kes kematian kepada anak sahaja
                yang merupakan nelayan tulen (Rujuk surat Prk.ML. 08/35-22 Jld.3 (29)/9.11/2019 – Pindaan Dasar dan
                Prosedur Pelesenan Lesen Sampan Khas bagi Pindah Milik kepada anak Bagi Kes Kematian);</p>
            <p class="tabbed">2.7&nbsp;&nbsp;&nbsp;Lesen perlu dikeluarkan dalam tempoh tiga (3) bulan daripada tarikh
                kelulusan ini dan kegagalan berbuat demikian akan mengakibatkan kelulusan ini terbatal dengan
                sendirinya. Segala hal ehwal melesenkan sampan khas adalah di bawah proses negeri setelah mendapat
                kelulusan ketua pengarah dan tidak perlu diisi dalam sistem elesen untuk tindakan Ibu Pejabat;</p>
            <p class="tabbed">2.8&nbsp;&nbsp;&nbsp;Tempoh pembaharuan lesen sampan adalah selama satu (1) tahun sahaja
                (Rujuk surat Prk.ML. JLD.2 (6)/16.1.2017 – Pindaan Dasar Tempoh Pembaharuan Lesen Vesel Peralatan
                Menangkap Ikan);</p>
            <p class="tabbed">2.9&nbsp;&nbsp;&nbsp;Pemilik lesen perlu memaklumkan kepada Jabatan sekiranya bukan lagi
                seorang nelayan tulen bagi tujuan pembatalan lesen;</p>
            <p class="tabbed">2.10&nbsp;&nbsp;Pertimbangan kelayakan Elaun Sara Hidup, Subsidi Petrol dan Insentif
                Pendaratan Ikan dan lain-lain insentif tertakluk kepada prestasi dan laporan pendaratan selama satu (1)
                tahun daripada tarikh lesen dikeluarkan;</p>
            <p class="tabbed">2.11&nbsp;&nbsp;Diwajibkan mengemukakan laporan pendaratan ke pihak Lembaga Kemajuan Ikan
                Malaysia (LKIM) setiap bulan; dan</p>
            <p class="tabbed">2.12&nbsp;&nbsp;Jabatan berhak membatalkan lesen sekiranya didapati melanggar
                syarat-syarat lesen dan bukan lagi nelayan tulen.</p>
        </div>
    </div>

    <div class="page">
        <div class="content">
            <p>
                3. Sehubungan itu, pihak tuan hendaklah memaklumkan keputusan ini kepada pemilik vesel berkenaan dan
                memastikan semua peraturan, prosedur serta syarat-syarat pelesenan dipatuhi sebelum vesel tersebut
                dilesenkan sebagai vesel sampan khas.
            </p>
        </div>

        <div class="closing">
            <p>Sekian, terima kasih.</p>

            <div class="motto">"MALAYSIA MADANI"</div>
            <div class="motto">"BERKHIDMAT UNTUK NEGARA"</div>

            <p style="margin-top: 25px;">Saya yang menjalankan amanah,</p>

            <div class="signature">
                <p><strong>(DATO' HAJI ADNAN BIN HUSSAIN)</strong></p>
                <p>Ketua Pengarah</p>
                <p>Jabatan Perikanan Malaysia</p>
                <p><strong>PUTRAJAYA</strong></p>
            </div>
        </div>

        <div class="cc">
            <p><strong>s.k:</strong></p>
            <p>
                YBrs. Timbalan Ketua Pengarah Perikanan (Pengurusan)<br>
                Pengarah Kanan Bahagian Sumber Perikanan Tangkapan<br>
                Ketua Cawangan Pelesenan
            </p>

            <p style="margin-top: 15px;">
                Ketua Pengarah<br>
                Lembaga Kemajuan Ikan Malaysia (LKIM)<br>
                Wisma LKIM, Jalan Desaria, Pulau Meranti,<br>
                47120, Puchong Selangor
            </p>
        </div>
    </div>

</body>

</html>
