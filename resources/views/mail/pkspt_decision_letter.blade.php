<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keputusan Rayuan Permohonan Sampan</title>

    <style>
        body {
            background-color: #ddd;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        table {
            background-color: #fff;
            width: 100%;
            max-width: 80%;
            margin: auto;
            padding: 0;
        }
    </style>
</head>
<body>
    <div style="text-align: center;">
        <img src="{{ asset('images/logo_jata_dof.jpeg') }}" alt="DOF Logo" height="130" width="200">
    </div>

    <table cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td>
                <p style="margin: 30px;">Assalamualaikum & Salam Sejahtera YBhg. Dato/Dr./Tuan/Puan,</p>
                <p style="margin: 30px;">Perkara di atas adalah dirujuk.</p>

                <p style="margin: 30px;">
                    Dengan segala hormatnya dimaklumkan bahawa keputusan bagi <strong>rayuan permohonan sampan</strong> anda adalah:
                </p>

                @if($application->pkspt_decision === 1)
                    <p style="margin: 30px;"><strong>Rayuan Diluluskan</strong></p>
                    <p style="margin: 30px;">
                        Nombor PIN 6 digit anda ialah: <strong>{{ $application->pin_number ?? '-' }}</strong>
                    </p>
                @elseif($application->pkspt_decision === 0)
                    <p style="margin: 30px;"><strong>Rayuan Tidak Diluluskan</strong></p>
                    <p style="margin: 30px;">
                        Rayuan anda telah diteliti dan ditolak atas pertimbangan pihak Jabatan.
                    </p>
                @else
                    <p style="margin: 30px;"><strong>Status Rayuan Tidak Lengkap</strong></p>
                    <p style="margin: 30px;">Sila hubungi pihak pentadbir sistem untuk maklumat lanjut.</p>
                @endif

                <p style="margin: 30px;">Sekian, terima kasih.</p>

                <p style="margin: 30px;">Pentadbir Sistem e-Lesen 2.0,<br>
                Jabatan Perikanan Malaysia,<br>
                Aras 1-6, Blok Menara 4G2,<br>
                Presint 4, 62628 Putrajaya.</p>

                <p style="margin: 30px;"><b><i>Nota: Ini adalah maklum balas automatik. Anda tidak perlu membalas emel ini.</i></b></p>
            </td>
        </tr>
    </table>
</body>
</html>
