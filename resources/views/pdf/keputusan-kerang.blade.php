<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
    </style>
</head>
<body>
    <div style="text-align: center;">
        <img src="{{ public_path('images/jata.png') }}" height="70"><br>
        <strong>KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN<br>JABATAN PERIKANAN MALAYSIA</strong>
    </div>
    <br>
    <p>Assalamualaikum & Salam Sejahtera,</p>
    <p><strong>{{ strtoupper($permohonan->name) }}</strong>,</p>
    <p>Dengan segala hormatnya perkara di atas adalah dirujuk.</p>

    <p>Adalah dimaklumkan bahawa anda menerima mesej hebahan ini dari Sistem e-Lesen 2.0 Jabatan Perikanan Malaysia.</p>

    <p><strong>Butiran Permohonan:</strong></p>
   <ul>
    <li><strong>No. Rujukan:</strong> {{ $pengesahan->no_rujukan }}</li>
    <li><strong>Jenis Permohonan:</strong> Permohonan Lesen Membeli Benih Kerang Semulajadi</li>
    <li><strong>Nota:</strong> PERMOHONAN ANDA TELAH DILULUSKAN.</li>
    <li><strong>No. Pin:</strong> {{ $pengesahan->no_pin }}</li>
    <li><strong>Alamat Pejabat:</strong> Pejabat Perikanan Daerah {{ $permohonan->daerah }}</li>
    </ul>

    <p>Sila hadir ke alamat pejabat di atas untuk melengkapkan urusan permohonan anda.</p>

    <p>Sekian, Terima Kasih.</p>

    <p>Daripada,<br>
    Pentadbir Sistem e-Lesen 2.0,<br>
    Jabatan Perikanan Malaysia,<br>
    Aras 1-6, Blok Menara 4G2,<br>
    Presint 4, 62628 Putrajaya.</p>

    <p><i>Nota: Ini adalah maklum balas automatik. Anda tidak perlu membalas emel ini.</i></p>
</body>
</html>
