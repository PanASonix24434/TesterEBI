{{-- resources/views/licenses/license_print.blade.php --}}
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Lesen Perikanan – Cetak</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    html, body { margin: 0; padding: 0; }
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 13px;
      color: #000;
      line-height: 1.4;
    }
    .sheet { margin: 16px; page-break-after: always; }
    .sheet:last-of-type { page-break-after: auto; }
    @page { size: A4; margin: 12mm; }
    @media print { .no-print { display: none !important; } }
    table { page-break-inside: auto; }
    tr, td, th { page-break-inside: avoid; page-break-after: auto; }
  </style>
</head>
<body>

  <div class="sheet">
    {{-- FRONT SIDE --}}
    @include('app.NelayanDarat.lesenNelayanDarat_depan')
  </div>

  <div class="sheet">
    {{-- BACK SIDE --}}
    @include('app.NelayanDarat.lesenNelayanDarat_belakang')
  </div>

  <div class="no-print" style="position: fixed; bottom: 16px; right: 16px; display: flex; gap: 8px;">
    <button onclick="window.print()" class="btn btn-primary" style="padding:8px 12px;cursor:pointer;">
      Cetak
    </button>
    <button onclick="window.close()" class="btn btn-light" style="padding:8px 12px;cursor:pointer;">
      Tutup
    </button>
  </div>

</body>
</html>
