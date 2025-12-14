<!DOCTYPE html>
<html lang="ms">

    <head>
        <meta charset="UTF-8">
        <title>Keputusan Kebenaran Pendaftaran</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                background-color: #f4f4f4;
                font-family: Arial, sans-serif;
                font-size: 14px;
                color: #333333;
            }

            .email-wrapper {
                width: 100%;
                padding: 20px 0;
            }

            .email-container {
                max-width: 720px;
                margin: 0 auto;
                background-color: #ffffff;
                border-radius: 4px;
                overflow: hidden;
                border: 1px solid #e2e2e2;
            }

            .email-header {
                padding: 15px 25px;
                background-color: #0b5394;
                color: #ffffff;
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .email-header img {
                max-height: 50px;
            }

            .email-header-title {
                font-size: 16px;
                font-weight: bold;
                margin: 0;
            }

            .email-body {
                padding: 20px 25px 25px 25px;
            }

            .email-footer {
                padding: 10px 25px 20px 25px;
                font-size: 12px;
                color: #777777;
            }

            .table-info {
                width: 100%;
                border-collapse: collapse;
                margin: 15px 0;
            }

            .table-info th,
            .table-info td {
                border: 1px solid #cccccc;
                padding: 6px 8px;
                vertical-align: top;
            }

            .table-info th {
                background-color: #f2f2f2;
                text-align: left;
            }

            .btn-primary {
                display: inline-block;
                padding: 8px 14px;
                background-color: #0b5394;
                color: #ffffff !important;
                text-decoration: none;
                border-radius: 4px;
                font-size: 13px;
            }

            .text-muted {
                color: #777777;
            }
        </style>
    </head>

    <body>
        <div class="email-wrapper">
            <div class="email-container">

                {{-- HEADER DENGAN LOGO (TUKAR SRC IKUT LOKASI LOGO ANDA) --}}
                <div class="email-header">
                    <img src="/images/logo.png" alt="Logo Jabatan">
                    <div>
                        <p class="email-header-title">Jabatan Perikanan Malaysia</p>
                        <span style="font-size: 12px;">Keputusan Kebenaran Pendaftaran Vesel</span>
                    </div>
                </div>

                {{-- KANDUNGAN EMEL --}}
                <div class="email-body">
                    <p>Assalamualaikum dan salam sejahtera,</p>

                    <p>
                        Tuan/Puan <strong>ALI BIN ABU</strong>,<br>
                        Makluman berkenaan <strong>keputusan kebenaran pendaftaran vesel</strong> tuan/puan adalah seperti berikut:
                    </p>

                    {{-- MAKLUMAT PERMOHONAN & VESEL --}}
                    <table class="table-info">
                        <thead>
                            <tr>
                                <th colspan="2">Maklumat Permohonan & Vesel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>No. Rujukan Permohonan</td>
                                <td>REF-2025-0001</td>
                            </tr>
                            <tr>
                                <td>Nama Pemohon</td>
                                <td>ALI BIN ABU</td>
                            </tr>
                            <tr>
                                <td>No. KP Pemohon</td>
                                <td>900101-01-1234</td>
                            </tr>
                            <tr>
                                <td>Jenis Permohonan</td>
                                <td>Kebenaran Pendaftaran Vesel Perikanan</td>
                            </tr>
                            <tr>
                                <td>Tarikh Keputusan</td>
                                <td>18-11-2025</td>
                            </tr>
                            <tr>
                                <td>No. Pendaftaran Vesel</td>
                                <td>JH 0001</td>
                            </tr>
                            <tr>
                                <td>Status Keputusan</td>
                                <td>DILULUSKAN</td>
                            </tr>
                            <tr>
                                <td>No. PIN</td>
                                <td>123456</td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- MAKLUMAT PEGAWAI & PEJABAT --}}
                    <table class="table-info">
                        <thead>
                            <tr>
                                <th colspan="2">Maklumat Pegawai & Pejabat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Nama Pegawai</td>
                                <td>PN. SITI AMINAH BINTI AHMAD</td>
                            </tr>
                            <tr>
                                <td>No. Telefon Pegawai</td>
                                <td>03-8888 8888</td>
                            </tr>
                            <tr>
                                <td>Pejabat</td>
                                <td>Pejabat Perikanan Negeri Johor</td>
                            </tr>
                            <tr>
                                <td>Alamat Pejabat</td>
                                <td>
                                    Pejabat Perikanan Negeri Johor,<br>
                                    Jalan Contoh 1,<br>
                                    80000 Johor Bahru,<br>
                                    Johor.
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <p class="text-muted">
                        Tuan/puan dikehendaki hadir ke pejabat yang dinyatakan bersama dokumen asal yang berkaitan
                        bagi urusan pendaftaran dan pengeluaran dokumen rasmi seterusnya.
                    </p>

                    <p class="text-muted">
                        Sila pastikan semua syarat dan peraturan yang ditetapkan oleh Jabatan dipatuhi sepanjang tempoh
                        pendaftaran dan pengoperasian vesel.
                    </p>

                    <p>
                        <a href="#" class="btn-primary">Lihat Maklumat Kebenaran</a>
                    </p>

                    <p>
                        Sekian, terima kasih.
                    </p>
                </div>

                {{-- FOOTER --}}
                <div class="email-footer">
                    Emel ini dijana secara automatik oleh sistem. Sila jangan balas emel ini.
                </div>
            </div>
        </div>
    </body>

</html>
