<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Kelulusan GA</title>
</head>
<body style="font-family: 'Times New Roman', serif; font-size:14pt; color:#000; margin: 30px;">

    <!-- Jata Negara -->
    <div style="text-align: center; margin-bottom: 20px;">
 <img src="{{ asset('images/jata.png') }}" alt="Jata Negara" style="width: 200px; height: auto;">    </div>

    <!-- Header -->
    <div style="text-align: center; margin-bottom: 30px;">
        <strong>PERIKANAN PRODUKTIF MENJANA TRANSFORMASI</strong><br>
        <strong>JABATAN PERIKANAN MALAYSIA</strong><br>
        KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN<br>
        <em>(Department of Fisheries Malaysia, Ministry of Agriculture and Food Security)</em><br>
        <strong>BAHAGIAN KEJURUTERAAN</strong><br>
        WISMA TANI, ARAS 4, 4G1, NO. 30, PERSIARAN PERDANA, PRESINT 4<br>
        62628 PUTRAJAYA
    </div>

    <!-- Ref Info -->
    <div style="margin-bottom: 20px;">
        <p><strong>Ruj. Kami:</strong> {{ $application->ref_no ?? '-' }}</p>
        <p><strong>Tarikh:</strong> {{ $date }}</p>
    </div>

    <!-- Body -->
    <div style="margin-bottom: 20px;">
        <p><strong>Tuan,</strong></p>
        <p><strong>KEPUTUSAN PELAN LAKARAN VESEL (SGA) BAGI PERMOHONAN PENDAFTARAN VESEL MENUNGGU PERANTI PENGUMPUL IKAN BAGI VESEL INDUK PUKAT JERUT IKAN NO. PENDAFTARAN {{ $application->vessel->no_pendaftaran ?? '-' }}</strong> | {{ $application->user->name ?? '-' }}</p>
        <p>Dengan segala hormatnya merujuk kepada perkara di atas dan permohonan tuan bernombor rujukan {{ $application->ref_no ?? '-' }} bertarikh {{ $date }} adalah berkaitan.</p>
        <p>2. Dimaklumkan bahawa pelan GA seperti butiran di bawah telah diterima dan disemak untuk proses selanjutnya. Butiran pelan GA adalah seperti berikut:</p>
    </div>

    <!-- Table -->
    <table border="1" cellpadding="6" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 20px;">
        <tr>
            <th align="left">Tajuk Pelan GA</th>
            <td>PELAN LAKARAN VESEL BAGI VESEL MENUNGGU PERANTI PENGUMPUL IKAN - {{ $application->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <th align="left">No. Rujukan</th>
            <td>{{ $ga_no ?? '-' }}</td>
        </tr>
        <tr>
            <th align="left">Nama Limbungan</th>
            <td>{{ $application->shipyard ?? '-' }}</td>
        </tr>
        <tr>
            <th align="left">Tarikh Diterima</th>
            <td>{{ $application->created_at ? $application->created_at->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <th align="left">Keputusan</th>
            <td><strong>{{ $status }}</strong></td>
        </tr>
        <tr>
            <th align="left">Tarikh Keputusan</th>            
            <td>{{ $date }}</td>
        </tr>
        <tr>
            <th align="left">Salinan Pelan GA</th>
            <td>Seperti di lampiran</td>
        </tr>
    </table>

    @if($status == 'TIDAK LULUS' && $ulasan)
    <div style="margin-bottom: 20px;">
        <p><strong>Ulasan:</strong></p>
        <p style="padding: 10px; border-left: 3px solid #dc3545; background-color: #f8f9fa; margin-left: 20px;">
            {{ $ulasan }}
        </p>
    </div>
    @endif

    <p><b>"BERKHIDMAT UNTUK NEGARA"</b></p>

    <p>Sekian, Terima Kasih.</p>

    <div class="signature">
        <p>Daripada,</p>
        <div class="signature-name">
            {{ $staff_name }}
        </div>
        <div class="signature-title">
            Pengarah Kanan Bahagian Kejuruteraan,<br>
            Jabatan Perikanan Malaysia,<br>
            Aras 1-6, Blok Menara 4G2,<br>
            Presint 4, 62628 Putrajaya.
        </div>
    </div>

    <div class="disclaimer">
        Nota: Ini adalah maklum balas automatik. Anda tidak perlu membalas emel ini.
    </div>

</body>
</html>
