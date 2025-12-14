<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Surat Tawaran Temuduga</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }
        .section-title {
            font-weight: bold;
            font-size: 0.9rem;
            color: #1070d5;
            border-bottom: 2px solid #1070d5;
            padding-bottom: 5px;
            margin-bottom: 2%;
        }
        .ml-4 { margin-left: 1.5rem; }
        .ml-5 { margin-left: 3rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mb-0 { margin-bottom: 0; }
        .fw-bold { font-weight: bold; }
        .d-flex { display: flex; }
        .align-items-center { align-items: center; }
        .mx-1 { margin-left: 0.25rem; margin-right: 0.25rem; }
        .flex-grow-1 { flex: 1; }
    </style>
</head>
<body>

<h6 class="section-title">Tawaran Sesi Temuduga</h6>

<p class="mb-4 ml-4">
    Dengan sukacitanya dimaklumkan bahawa anda ditawarkan <strong>(1) SATU</strong> sesi temuduga bagi
    <strong>Permohonan Perolehan Lesen Vesel Dan Peralatan Menangkap Ikan C2/C3/Angkut</strong>.
    Kehadiran anda adalah penting bagi proses penilaian lanjut terhadap permohonan yang telah dibuat.
</p>

<p class="mb-4 ml-4">
    Sila ambil perhatian bahawa anda perlu membuat keputusan sama ada untuk menerima atau menolak tawaran sesi temuduga ini.
    Butiran sesi temuduga adalah seperti berikut:
</p>

<div class="ml-5">
    <div class="d-flex align-items-center mb-2">
        <p class="fw-bold mb-0" style="width: 100px;">Tempat</p>
        <span class="fw-bold mx-1">:</span>
        <p class="fw-bold mb-0 flex-grow-1">{{ ucwords(strtolower($interview->location)) }}</p>
    </div>
    <div class="d-flex align-items-center mb-2">
        <p class="fw-bold mb-0" style="width: 100px;">Tarikh</p>
        <span class="fw-bold mx-1">:</span>
        <p class="fw-bold mb-0 flex-grow-1">{{ $interview->date->format('d-m-Y') }}</p>
    </div>
    <div class="d-flex align-items-center mb-2">
        <p class="fw-bold mb-0" style="width: 100px;">Masa</p>
        <span class="fw-bold mx-1">:</span>
        <p class="fw-bold mb-0 flex-grow-1">{{ $interview->date->format('h:i A') }}</p>
    </div>
</div>

</body>
</html>
