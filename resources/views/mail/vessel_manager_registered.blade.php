<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hebahan</title>

    <style>

        body {
            background-color: #ddd;
            font-family: Arial;
            padding-left : 20px;
            padding-right : 20px;
            padding-top : 15px;
            padding-bottom : 15px;
        }

        table {
            background-color: #fff;
            width: 100%;
            max-width: 80%;
            margin: auto;
            padding:0px;
        }

    </style>

</head>
<body>

    <?php
        // Use the public path instead of asset() to ensure images are accessible outside the app.
        $imageUrl = public_path('images/logo_jata_dof.jpeg');
        $message->embed($imageUrl, 'Acra Logo');
    ?>

    <div style="text-align: center;">
        <img src="{{ $message->embed($imageUrl) }}" alt="DOF Logo" height="130" width="200">
    </div>

    <table cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td>
                <p style="margin: 20px 30px;">Assalamualaikum & Salam Sejahtera YBhg. Dato/Dr./Tuan/Puan,</p>
                <p style="margin: 0 30px;">Dengan segala hormatnya perkara di atas adalah dirujuk.</p><br>
                @if ($type === 'manager')
                <p style="margin: 0 30px;">Adalah dimaklumkan bahawa pendaftaran anda sebagai pengurus vesel telah <b>BERJAYA</b> dalam Sistem e-Lesen Perikanan.</p><br>
                <p style="margin: 0 30px;"><b>Maklumat Pengguna:</b></p>
                <p style="margin: 0 30px;">1. Nama : <b>{{ $name }}</b></p>
                <p style="margin: 0 30px;">2. No. Kad Pengenalan : <b>{{ $icno }}</b></p>
                <p style="margin: 0 30px;">3. No. Pendaftaran Vesel yang Diuruskan : <b>{{ $vessel_no }}</b></p>
                <p style="margin: 0 30px;">4. Kata Laluan Sementara : <b>{{ $password }}</b></p>
                <br/>
                <p style="margin: 0 30px;">Sila log masuk menggunakan No. Kad Pengenalan dan Kata Laluan diatas:</p>
                <p style="margin: 0 30px;"><a href="https://elesen2dev.dof.gov.my/elesen2/public/welcome">Log Masuk ke e-Lesen</a></p>

                 @elseif ($type === 'owner')
                    <p style="margin: 0 30px;">Adalah dimaklumkan bahawa pengurus vesel baru telah <b>BERJAYA</b> didaftarkan dalam Sistem e-Lesen Perikanan.</p><br>
                    <p style="margin: 0 30px;"><b>Maklumat Pengurus Vesel:</b></p><br>
                    <p style="margin: 0 30px;">1. Nama : <b>{{ $name }}</b></p>
                    <p style="margin: 0 30px;">2. No. Kad Pengenalan : <b>{{ $icno }}</b></p>
                    <p style="margin: 0 30px;">3. No. Pendaftaran Vesel yang Diuruskan : <b>{{ $vessel_no }}</b></p>
                    <br/>
                    <p style="margin: 0 30px;">Anda kini boleh log masuk ke sistem melalui pautan berikut:</p>
                    <p style="margin: 0 30px;"><a href="https://elesen2dev.dof.gov.my/elesen2/public/welcome">Log Masuk ke e-Lesen</a></p>
                @endif

                <br>
                <p style="margin: 0 30px;">Sekian, Terima Kasih.</p><br>

                <p style="margin: 0 30px;">Daripada,</p><br>
                <br>
                <p style="margin: 0 30px;">
                Pentadbir Sistem e-Lesen 2.0, <br>
                Jabatan Perikanan Malaysia, <br>
                Aras 1-6, Blok Menara 4G2, <br>
                Presint 4, 62628 Putrajaya.
                </p>

                <br>
                <p style="margin: 0 30px; margin-bottom:20px;"><b><i>Nota : Ini adalah maklum balas automatik. Anda tidak perlu membalas emel ini.</i></b></p>
            </td>
        </tr>
    </table>

</body>
</html>
