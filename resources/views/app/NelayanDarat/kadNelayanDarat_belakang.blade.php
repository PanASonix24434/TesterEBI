{{-- BACK — scoped CSS, no <html>/<body>, no @page --}}
<style>
  .back-card {
    /* design tokens */
    --brand-1:#1a6cff; --brand-2:#0ea5e9;
    --text-strong:#0f172a; --text-muted:#64748b;
    --surface:#ffffff; --line:#e2e8f0;

    /* stronger screen shadow */
    --shadow: 0 10px 28px rgba(0,0,0,.18), 0 2px 6px rgba(0,0,0,.08);
  }
  .back-card * { box-sizing: border-box; }

  .back-card .id-card {
    width: 85.6mm; height: 54mm;
    background: var(--surface);
    border-radius: 4mm;
    overflow: hidden;
    display: flex; flex-direction: column; justify-content: space-between;
    margin: 0 auto;

    /* shadow + hairline border (screen) */
    box-shadow:
      var(--shadow),                          /* outer drop shadow */
      0 0 0 0.35mm rgba(226,232,240,.95),     /* hairline border */
      inset 0 0 0 0.25mm rgba(255,255,255,.6);/* subtle inner bevel */
  }

  .back-card .header {
    background: linear-gradient(90deg, var(--brand-1), var(--brand-2));
    color:#fff; padding: 2.5mm 3mm; line-height:1.1; text-align:center;
  }
  .back-card .header .h1 { font-size: 3.6mm; font-weight: 800; }

  .back-card .rules {
    flex: 1;
    padding: 2mm 2.5mm;
    font-size: 1.6mm;
    line-height: 1.5;
    color: #334155;

  }
  .back-card .rules ol { margin: 0; padding-left: 3mm; }

  .back-card .footer {
    display: flex; justify-content: space-between; align-items: flex-end;
    padding: 5mm 4mm 6mm;
    font-size: 2mm; color: #334155;
  }
  .back-card .siri { font-weight: 650; }

  .back-card .sign {
    text-align: center;
    display: flex; flex-direction: column; align-items: center; justify-content: flex-end;
    position: relative;
  }
  .back-card .sig-line {
    margin-top: 2mm; width: 28mm; position: relative;
    border-top: 0.3mm solid #94a3b8;
  }
  .back-card img.signature {
    position: absolute; top: -6mm; left: 50%; transform: translateX(-50%);
    max-height: 6mm; object-fit: contain;
  }
  .back-card .sig-caption { font-size: 1.8mm; color: #475569; margin-top: 1mm; }

  /* Print: no shadows; keep a clean visible border */
  @media print {
    .back-card .id-card { box-shadow: none; border: 0.35mm solid #e2e8f0; }
  }
</style>

<section class="back-card" aria-label="Kad — Bahagian Belakang">
  <div class="id-card">
    <header class="header">
      <div class="h1">Syarat Kad Pendaftaran Nelayan</div>
    </header>

    <div class="rules">
      <ol>
        <li>Penama ini adalah pemegang Kad pendaftaran Nelayan Darat (KPND) yang berdaftar secara sah dengan Jabatan Perikanan Malaysia.</li>
        <li>Tempoh sah laku KPND adalah selama satu tahun. KPN boleh diperbaharui seawal 60 hari sebelum tamat tempoh melalui sistem eLesen.</li>
        <li>KPND ini tidak boleh dipindah milik dan perlu diserahkan kembali kepada Pejabat Perikanan Daerah sekiranya berlaku kematian penama atau keluar dari industri.</li>
        <li>KPND perlu dibawa bersama semasa berada di kawasan operasi untuk semakan dan pengesahan oleh mana-mana Agensi Penguatkuasa.</li>
        <li>Sebarang kesalahan butiran KPND ini perlu dirujuk kepada Pejabat Perikanan Daerah terdekat untuk pembetulan.</li>
        <li>Kad ini adalah milik Jabatan Perikanan Malaysia. Sekiranya terjumpa, sila pulangkan ke Balai Polis atau Pejabat Perikanan terdekat.</li>
      </ol>
    </div>

    <div class="footer">
      <div class="siri">No. Siri: {{ $latestCard->card_number }}</div>
      <div class="sign">
        <div class="sig-line">
          {{-- Replace with your real signature asset --}}
          <img src="{{ asset('images/signature.png') }}" alt="Tandatangan" class="signature">
        </div>
        <div class="sig-caption">Pengarah Perikanan Negeri</div>
      </div>
    </div>
  </div>
</section>
