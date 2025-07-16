<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kad SSD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }
        h2 {
            text-align: center;
        }
        .card {
            border: 2px solid #333;
            padding: 30px;
            margin: auto;
            width: 500px;
        }
    </style>
</head>
<body>
    <h2>Kad Lesen SSD</h2>
    <div class="card">
        <p><strong>Nama Pemohon:</strong> {{ $application->pemilik->nama ?? '-' }}</p>
        <p><strong>Nombor PIN:</strong> {{ $application->pin_number ?? '-' }}</p>
        <p><strong>No SSD Baru:</strong> {{ $application->new_ssd_number ?? '-' }}</p>
        <p><strong>No Permohonan:</strong> {{ $application->id }}</p>
    </div>

    <script>
      window.print();
    </script>
</body>
</html>
