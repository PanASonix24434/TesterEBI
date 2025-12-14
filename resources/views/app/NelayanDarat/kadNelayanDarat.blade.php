{{-- resources/views/licenses/license_print.blade.php --}}
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Lesen Perikanan – Cetak</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root { --preview-zoom: 3; } /* ← 3× on-screen zoom */

    html, body { margin: 0; padding: 0; }
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 13px;
      color: #000;
      line-height: 1.4;
    }

    /* Each sheet = one A4 page */
    .sheet {
      margin: 16px;                 /* preview margin */
      page-break-after: always;
      display: grid;                /* center contents on screen */
      place-items: center;          /* horizontal + vertical centering */
      min-height: 100vh;            /* nice preview height */
      overflow: auto;               /* allow scroll if zoom overflows */
    }
    .sheet:last-of-type { page-break-after: auto; }

    /* On-screen zoom (does NOT affect print) */
    @media screen {
      .preview-zoom {
        transform: scale(var(--preview-zoom));
        transform-origin: center center;
      }
    }

    /* Print setup: A4 with 12mm margins around the page */
    @page { size: A4; margin: 12mm; }

    @media print {
      .no-print { display: none !important; }
      .sheet {
        margin: 0;
        height: calc(297mm - 24mm); /* page height minus top+bottom margins */
        display: grid;
        place-items: center;
        overflow: visible;          /* no scrollbars in print */
      }
      /* Reset any preview transforms for accurate CR80 size */
      .preview-zoom { transform: none !important; }

      /* keep gradients/solid colors */
      * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }

    table { page-break-inside: auto; }
    tr, td, th { page-break-inside: avoid; page-break-after: auto; }
  </style>
</head>
<body>

  <div class="sheet">
    <div class="preview-zoom">
      {{-- FRONT SIDE --}}
      @include('app.NelayanDarat.kadNelayanDarat_depan')
    </div>
  </div>

  <div class="sheet">
    <div class="preview-zoom">
      {{-- BACK SIDE --}}
      @include('app.NelayanDarat.kadNelayanDarat_belakang')
    </div>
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
