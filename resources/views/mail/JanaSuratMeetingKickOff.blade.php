<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>NOTIFIKASI TARIKH <b>{{ $meeting_title }} </b></title>
</head>
<body style="font-family: 'Times New Roman', serif; font-size:14pt; color:#000; margin: 30px;">

    <!-- Jata Negara -->
    <div style="text-align: center; margin-bottom: 20px;">
        <img src="/images/jata.png" alt="Jata Negara" style="width: 80px; height: auto;">
    </div>

    <!-- Header -->
    <div style="text-align: center; margin-bottom: 30px;">
        <strong>PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</strong><br>
        <strong>JABATAN PERIKANAN MALAYSIA</strong><br>
        KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN<br>
        <em>(Department of Fisheries Malaysia, Ministry of Agriculture and Food Security)</em><br>
    </div>

    <!-- Ref Info -->
    <div style="margin-bottom: 20px;">
        <p><strong>Ruj. Kami:</strong> {{ $ref_no }}</p>
        <p><strong>Tarikh:</strong> {{ $date }}</p>
    </div>


        <table cellspacing="0" cellpadding="0" border="0">
            <tr>
                <td>
                    <!-- Email content here -->
                    <p>Assalamualaikum & Salam Sejahtera YBhg. Dato/Dr./Tuan/Puan {{ $name }},</p>

                    <p><strong>{{ $meeting_title }} BAGI PERMOHONAN PENDAFTARAN VESEL MENUNGGU PERANTI PENGUMPUL IKAN BAGI VESEL INDUK PUKAT JERUT IKAN NO. PENDAFTARAN {{ $vessel }}</strong> | {{ $name }}</p>

                    <p>Dengan segala hormatnya perkara di atas adalah dirujuk.</p>
                    <p>Sukacita dimaklumkan bahawa YBhg. Dato/Dr./Tuan/Puan adalah dijemput untuk menghadiri <b>{{ $meeting_title }} </b>  yang akan diadakan mengikut ketetapan seperti berikut:</p>
                    <p style="margin-left:20px;"><b>Tarikh:</b>  {{ Carbon\Carbon::parse($meeting_date)->format('d/m/Y') }}</p>
                    <p style="margin-left:20px;"><b>Masa:</b> {{ \Carbon\Carbon::parse($meeting_time)->format('h:i A') }} </p>
                    <p style="margin-left:20px;"><b>Tempat :</b> {{ $meeting_place }}</p>
                    <br/>

                    <p>Kerjasama dan perhatian dari pihak YBhg. Dato/Dr./Tuan/Puan didahului dengan ucapan terima kasih. </p>
                    <p>Sekian, Terima Kasih.</p>
                    <br>


                    <p><b>"MALAYSIA MADANI"</b></p>
                    <p><b>"BERKHIDMAT UNTUK NEGARA"</b></p>
                    
                    <p>Sekian, Terima Kasih.</p>

                    <div class="signature">
                        <p>Daripada,</p>
                        <div class="signature-name">
                            {{ $staff }}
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
                </td>
            </tr>
        </table>

    </body>
    </html>
