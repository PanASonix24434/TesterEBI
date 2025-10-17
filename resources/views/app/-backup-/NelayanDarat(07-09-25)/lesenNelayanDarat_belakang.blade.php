{{-- resources/views/licenses/license_back.blade.php --}}
<div class="page license-back">
  <style>
    /* Scoped styles for the back page only */
    .license-back * { box-sizing: border-box; }
    .license-back {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 13px;
      color: #000;
      line-height: 1.45;
    }
    .license-back .heading {
      text-align: center;
      font-weight: bold;
      text-transform: uppercase;
      margin-bottom: 14px;
      text-decoration: underline;
    }
    .license-back ol {
      margin: 0;
      padding-left: 22px;  /* neat numbering indent */
    }
    .license-back li { margin: 6px 0; }
    .license-back .footer-note {
      margin-top: 40px;
      text-align: center;
      font-size: 12px;
    }

    /* When printing, each .page becomes its own sheet */
    @media print {
      .page { page-break-after: always; }
    }
  </style>

  <div class="heading">Syarat-Syarat Umum Pelesenan</div>

  <ol>
    <li>Pemegang lesen hendaklah mematuhi maklumat di dalam butiran yang telah ditetapkan. Kegagalan mematuhi merupakan satu kesalahan di bawah syarat lesen.</li>
    <li>Tiada sesiapa pun boleh menangkap mana-mana ikan yang dikategorikan dalam Jadual XX sebagai ikan yang dilindungi.</li>
    <li>Tiada sesiapa pun boleh melepaskan semula ikan asing yang ditangkap ke mana-mana perairan umum.</li>
    <li>Tiada sesiapa pun boleh menjalankan aktiviti menangkap ikan di kawasan yang diwartakan sebagai kawasan yang dilarang / dilindungi (santuari).</li>
    <li>Tiada sesiapa pun boleh menjalankan aktiviti menangkap ikan pada musim tertutup bagi spesies dan / atau kawasan yang dimaklumkan melalui notis pemberitahuan awam.</li>
    <li>Semua pemilik lesen perlu mengemukakan data, maklumat dan statistik berhubung dengan aktiviti perikanan apabila diminta oleh pihak berkuasa.</li>
    <li>Bilangan peralatan tambahan bagi seorang pemilik lesen hanya terhad kepada <strong>5</strong> peralatan sahaja.</li>
  </ol>

  <div class="footer-note">
    Dokumen ini adalah milik Jabatan Perikanan Malaysia<br>
    Sekiranya terjumpa, sila serahkan kepada Pejabat Perikanan Negeri atau Balai Polis terdekat
  </div>
</div>
