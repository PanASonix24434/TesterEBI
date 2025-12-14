@php
use Carbon\Carbon;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>NOTIFIKASI TARIKH <b>{{ $meeting_title }}</b></title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-size: 14pt;
            color: #000;
            margin: 30px;
        }
        .coat-of-arms {
            text-align: center;
            margin: 30px 0;
        }
        .coat-of-arms img {
            width: 192px;
            height: auto;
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
        }
        .disclaimer {
            font-style: italic;
            color: #666;
            font-size: 12px;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Jata Negara -->
    <div class="coat-of-arms">
        <img src="{{ $message->embed(resource_path('images/jata.png')) }}" alt="Jata DOF">
        {{-- <img src="{{ $message->embed(resource_path('/images/logo_jata_dof.png')) }}" alt="Jata DOF"> --}}
    </div>

    <!-- Header -->
    <div style="text-align: center; margin-bottom: 30px;">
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
                <p>Assalamualaikum & Salam Sejahtera YBhg. Dato/Dr./Tuan/Puan,</p>

                <p><strong>{{ $meeting_title }} BAGI PERMOHONAN PENDAFTARAN VESEL ZON C ( NO. PENDAFTARAN {{ $vessel }} )</strong></p>

                <p>Dengan segala hormatnya perkara di atas adalah dirujuk.</p>
                <p>Sukacita dimaklumkan bahawa YBhg. Dato/Dr./Tuan/Puan adalah dijemput untuk menghadiri {{ $meeting_title }} BAGI PERMOHONAN PENDAFTARAN VESEL ZON A/B ( NO. PENDAFTARAN {{ $vessel }} ) yang akan diadakan mengikut ketetapan seperti berikut:</p>
                <p style="margin-left:20px;"><b>Tarikh:</b> {{ Carbon::parse($meeting_date)->format('d/m/Y') }}</p>
                <p style="margin-left:20px;"><b>Masa:</b> {{ Carbon::parse($meeting_time)->format('h:i A') }} </p>
                <p style="margin-left:20px;"><b>Tempat :</b> Limbungan {{ $meeting_place }}</p>
                <br />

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
