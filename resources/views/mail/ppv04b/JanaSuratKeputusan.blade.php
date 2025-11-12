<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $mail_title }}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #ffffff;
        }
        .email-header {
            margin-bottom: 30px;
        }
        .email-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        .email-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 14px;
            color: #666;
        }
        .email-from, .email-to {
            flex: 1;
        }
        .email-date {
            text-align: right;
        }
        .coat-of-arms {
            text-align: center;
            margin: 30px 0;
        }
        .coat-of-arms img {
            width: 192px;
            height: auto;
        }
        .ministry-name {
            text-align: center;
            font-weight: bold;
            margin: 10px 0;
            color: #333;
        }
        .content { 
            margin-top: 30px; 
        }
        .salutation {
            margin-bottom: 20px;
        }
        .application-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            margin-bottom: 10px;
        }
        .detail-label {
            font-weight: bold;
            width: 200px;
            color: #333;
        }
        .detail-value {
            flex: 1;
            color: #333;
        }
        .instructions {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .signature { 
            margin-top: 50px; 
        }
        .signature-name {
            font-weight: bold;
            margin-top: 30px;
        }
        .signature-title {
            margin-top: 5px;
            color: #666;
        }
        .disclaimer {
            font-style: italic;
            color: #666;
            font-size: 12px;
            margin-top: 30px;
            text-align: center;
        }
        .highlight {
            background-color: #ffffcc;
            padding: 2px 4px;
            border-radius: 3px;
        }
    </style>
</head>
<body>

    <div class="coat-of-arms">
        {{-- <img src="/images/jata.png" alt="Jata DOF"> --}}
        <img src="{{ $message->embed(resource_path('images/jata.png')) }}" alt="Jata DOF">
    </div>

        <!-- Header -->
    <div style="text-align: center; margin-bottom: 30px;">
        <strong>JABATAN PERIKANAN MALAYSIA</strong><br>
        KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN<br>
        <em>(Department of Fisheries Malaysia, Ministry of Agriculture and Food Security)</em><br>
    </div>

    <div style="margin-bottom: 20px;">
        <p><strong>Ruj. Kami:</strong> {{ $application->ref_no ?? '-' }}</p>
        <p><strong>Tarikh:</strong> {{ $date }}</p>
    </div>



    

    <div style="margin-bottom: 20px;">
        <p><strong>Tuan,</strong></p>
        {{-- <p><strong>KEPUTUSAN MENDAFTAR DAN MELESEN VESEL ZON A/B TERPAKAI TEMPATAN BAGI OPERASI VESEL INDUK{{ $application->vessel->no_pendaftaran ?? '-' }} ({{ $laporan->udv_tonnage ?? '-' }} GRT - Zon {{ $application->vessel->zon ?? '-' }})</strong></p>
        <p>Dengan segala hormatnya perkara di atas adalah dirujuk.</p> --}}
        <p><strong>KEPUTUSAN MENDAFTAR VESEL DAN PERALATAN PENANGKAPAN IKAN ZON C TERPAKAI TEMPATAN BAGI OPERASI VESEL INDUK TM 34/45/R {{ $application->vessel->no_pendaftaran ?? '-' }} 40({{ $laporan->udv_tonnage ?? '-' }} GRT - Zon C {{ $application->vessel->zon ?? '-' }})</strong></p>
        <p>Dengan segala hormatnya perkara di atas adalah dirujuk.</p>
    </div>

        <p>2.   Adalah dimaklumkan bahawa <strong>Permohonan Pendaftaran Vesel Zon A/B</strong> melalui <strong>Sistem eLesen Perikanan Jabatan Perikanan Malaysia</strong> telah diproses dan keputusan adalah seperti berikut.</p>

        <div class="application-details">
            <h4 style="margin-top: 0; color: #333;">Maklumat Permohonan:</h4>
            <div class="detail-row">
                <div class="detail-label">Nombor Rujukan:</div>
                <div class="detail-value"><strong>{{ $ref_no }}</strong></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">No. Vesel:</div>
                <div class="detail-value"><strong>{{ $vessel_no }}</strong></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Nama Pemilik Vesel:</div>
                <div class="detail-value"><strong>{{ $name }}</strong></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">No. Kelulusan Perolehan:</div>
                <div class="detail-value"><strong>{{ $approval_no }}</strong></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Tarikh Keputusan:</div>
                <div class="detail-value"><strong>{{ $date }}</strong></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Keputusan:</div>
                <div class="detail-value">
                    <strong class="highlight">{{ $result }}</strong>
                </div>
            </div>
            @if(in_array($result, ['TIDAK LULUS', 'TIDAK LENGKAP']) && !empty($remarks))
            <div class="detail-row">
                <div class="detail-label">Ulasan:</div>
                <div class="detail-value">{{ $remarks }}</div>
            </div>
            @endif
        </div>

        @if($result === 'LULUS')
        <div class="instructions">
            <p>3.   Untuk makluman tuan, satu pemeriksaan fizikal ke atas Vesel Dan Peralatan Penangkapan Ikan Zon C bagi vesel induk pukat jerut ikan {{ $application->vessel->no_pendaftaran ?? '-' }} telah dijalankan oleh Bahagian Kejuruteraan Ibu Pejabat Perikanan bersama Pejabat Perikanan {{ $negeri ?? 'Negeri' }} dan Pejabat Perikanan {{ $daerah ?? 'Daerah' }} pada {{ $tarikh ?? $date }}.<br></p>
            <p>4.   Sehubungan dengan itu, kelulusan ini tertakluk pada syarat-syarat seperti berikut:</p>
                <ul>
                    <li>4.1 Keputusan pemeriksaan fizikal vesel yang perlu dicatat dalam buku lesen yang akan dikeluarkan oleh pihak tuan adalah seperti berikut:</li>
                    
                    <div style="margin: 20px 0; border: 1px solid #dee2e6; border-radius: 5px; overflow: hidden;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <th style="width: 50%; background-color: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; font-weight: bold; text-align: center;">Ukuran Vesel</th>
                                <th style="width: 50%; background-color: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; font-weight: bold; text-align: center;">Butiran Enjin</th>
                            </tr>
                            <tr>
                                <td style="padding: 0; border: 1px solid #dee2e6;">
                                    <table style="width: 100%; border-collapse: collapse;">
                                        <tr>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6; font-weight: bold; background-color: #f8f9fa; width: 40%;">Panjang</td>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6; width: 60%;">{{ $laporan->length_udv ?? 'xx' }} meter</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6; font-weight: bold; background-color: #f8f9fa;">Lebar</td>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6;">{{ $laporan->width_udv ?? 'xx' }} meter</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6; font-weight: bold; background-color: #f8f9fa;">Dalam</td>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6;">{{ $laporan->depth_udv ?? 'xx' }} meter</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px; font-weight: bold; background-color: #f8f9fa;">Muatan</td>
                                            <td style="padding: 10px;">{{ $laporan->grt_total ?? 'xx' }} GRT</td>
                                        </tr>
                                    </table>
                                </td>
                                <td style="padding: 0; border: 1px solid #dee2e6;">
                                    <table style="width: 100%; border-collapse: collapse;">
                                        <tr>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6; font-weight: bold; background-color: #f8f9fa; width: 40%;">Jenama</td>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6; width: 60%;">{{ $laporan->engine_brand ?? 'XX' }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6; font-weight: bold; background-color: #f8f9fa;">Model</td>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6;">{{ $laporan->engine_model ?? 'XX' }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6; font-weight: bold; background-color: #f8f9fa;">Kuasa Kuda<br>(kk)</td>
                                            <td style="padding: 10px; border-bottom: 1px solid #dee2e6;">{{ $laporan->turbo_hp ?? 'XX' }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px; font-weight: bold; background-color: #f8f9fa;">No. Enjin</td>
                                            <td style="padding: 10px;">{{ $laporan->engine_no ?? 'XX' }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <li>4.2 <strong>Cop Tukul Jabatan </strong> hendaklah diketuk dengan jelas di haluan vesel.</li>
                    <li>4.3 Nombor pendaftaran vesel hendaklah <strong>diukir</strong> (ditebuk) di sebelah kiri dan kanan hadapan vesel dan dicat dengan cat pantul cahaya warna putih supaya <br> 
                    mudah dilihat pada waktu malam dan saiz nombor pendaftaran vesel hendaklah mematuhi spesifikasi yang ditetapkan Jabatan.</li>
                    <li>4.4 Huruf Kod Zon ({{ $application->vessel->zon ?? '-' }}) hendaklah dicat dengan jelas di bahagian kiri dan kanan rumah kemudi dengan cat berwarna merah jambu (cat memantul cahaya) dan berlatar belakang bulatan hitam serta mematuhi spesifikasi yang ditetapkan. Huruf Kod Zon ({{ $application->vessel->zon ?? '-' }}) hendaklah dicat di atas bumbung rumah kemudi dengan jelas.</li>
                    <li>4.5 Pemasangan dan penggunaan lampu dihadkan ke 30kW kuasa generator.</li>
                    <li>4.6 Tidak dibenarkan dilengkapi atau membawa sebarang peralatan untuk menangkap ikan.
                    <li>4.7 Tidak dibenarkan memasang peralatan dek seperti power block, net drum dan lain-lain.</li>
                    <li>4.8 Vesel MPPI yang diluluskan ini hendaklah beroperasi dan berpangkalan di <strong>pangkalan yang telah didaftarkan</strong> dan <strong>tidak boleh berpangkalan di tempat lain</strong>.</li>
                    <li>4.9 Tempoh sah lesen vesel MPPI tersebut hendaklah sama dengan tempoh sah lesen vesel induk <strong> {{ $application->vessel->no_pendaftaran ?? '-' }} </strong>.</li>
                    <li>4.10 Vesel hendaklah dilengkapi peralatan pelayaran dan keselamatan seperti jaket keselamatan yang berkeadaan baik dan mencukupi, pemadam api, boya keselamatan, dan kelengkapan peralatan keselamatan yang lain.</li>
                    <li>4.11 Semua alat radio komunikasi di dalam vesel hendaklah berdaftar dengan Suruhanjaya Komunikasi dan Multimedia Malaysia (SKMM).</li>
                    <li>4.12 No. Kulit Asal hendak dilupuskan dan memohon module pelupusan.</li>
                </ul>
            <p>5.   Sehubungan itu, kerjasama pihak tuan adalah dipohon untuk memaklumkan perkara ini kepada pemilik vesel untuk tindakan selanjutnya.</p>
        </div>
        @else
        <div class="instructions">
            <p>3.0 Jika masih berminat dengan permohonan ini, tuan boleh mengemukakan permohonan rayuan dengan log masuk ke dalam sistem eLesen.</p>
        </div>
        @endif

        <p>Sekian, Terima Kasih.</p>

        <div class="signature">
            <p>Daripada,</p>
            <div class="signature-name">
                {{ $staff_name }}
            </div>
            <div class="signature-title">
                Pentadbir Sistem eLesen Perikanan,<br>
                Jabatan Perikanan Malaysia,<br>
                Aras 1-6, Blok Menara 4G2,<br>
                Presint 4, 62628 Putrajaya.
            </div>
        </div>

        <div class="disclaimer">
            Nota: Ini adalah maklum balas automatik. Anda tidak perlu membalas emel ini.
        </div>
    </div>
</body>
</html>
