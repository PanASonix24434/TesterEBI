<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Surat Kelulusan Permohonan (Dummy)</title>
  </head>

  <body style="margin:0;padding:0;background:#f2f4f7;font-family:Arial,Helvetica,sans-serif;color:#111;">
    <?php
      // Keep CID embedding for email client compatibility (image path must exist)
      $imageUrl = public_path('images/logo_jata_dof.jpeg');
      $cid = $message->embed($imageUrl);
    ?>

    <!-- Wrapper -->
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background:#f2f4f7;">
      <tr>
        <td align="center" style="padding:24px 12px;">
          <!-- Card -->
          <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width:640px;background:#ffffff;border-radius:8px;border:1px solid #e5e7eb;">
            <!-- Header / Logo -->
            <tr>
              <td align="center" style="padding:24px 24px 8px 24px;">
                <img src="{{ $cid }}" alt="Jabatan Perikanan Malaysia" width="160" height="104" style="display:block;border:0;outline:none;text-decoration:none;">
              </td>
            </tr>

            <!-- Title -->
            <tr>
              <td align="center" style="padding:8px 24px 0 24px;">
                <h1 style="margin:0;font-size:20px;line-height:28px;color:#111;">Surat Kelulusan Permohonan</h1>
              </td>
            </tr>

            <!-- Divider -->
            <tr>
              <td style="padding:16px 24px 0 24px;">
                <hr style="border:none;border-top:1px solid #e5e7eb;margin:0;">
              </td>
            </tr>

            <!-- Body -->
            <tr>
              <td style="padding:16px 24px 0 24px;">
                <p style="margin:0 0 12px 0;line-height:1.55;"><strong>Assalamualaikum &amp; Salam Sejahtera,</strong></p>
                <p style="margin:0 0 12px 0;line-height:1.55;">ALI BIN CONTOH,</p>

                <p style="margin:0 0 12px 0;line-height:1.55;">
                  Dengan segala hormatnya perkara di atas adalah dirujuk. Dimaklumkan bahawa permohonan tuan/puan melalui
                  <strong>Sistem e-Lesen 2.0 Jabatan Perikanan Malaysia</strong> telah <strong>DITERIMA / DILULUSKAN</strong>.
                </p>
                <p style="margin:0 0 16px 0;line-height:1.55;">
                  Kelulusan adalah tertakluk kepada syarat-syarat yang dinyatakan dan keperluan hadir ke pejabat bagi tindakan lanjut.
                </p>
              </td>
            </tr>

            <!-- Details block -->
            <tr>
              <td style="padding:0 24px 0 24px;">
                <p style="margin:0 0 8px 0;font-weight:bold;">Butiran Kelulusan:</p>

                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse:collapse;">
                  <tr>
                    <td style="padding:6px 0;width:40%;color:#555;">No. Rujukan</td>
                    <td style="padding:6px 0;width:60%;font-weight:bold;color:#111;">EL2-ABCD-123456</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">Jenis Permohonan</td>
                    <td style="padding:6px 0;color:#111;"><strong>PERMOHONAN LESEN NELAYAN</strong></td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">Tarikh Kelulusan</td>
                    <td style="padding:6px 0;color:#111;">28/10/2025</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">No. Siri / Lesen</td>
                    <td style="padding:6px 0;color:#111;">LESEN-000999</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">Tempoh Sah</td>
                    <td style="padding:6px 0;color:#111;">01/01/2025 — 31/12/2025</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">Bayaran Diperlukan</td>
                    <td style="padding:6px 0;color:#111;">RM 25.00</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">Status Nelayan</td>
                    <td style="padding:6px 0;color:#111;">NELAYAN KELAS A</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">No. Pin</td>
                    <td style="padding:6px 0;color:#111;">1234-5678</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;vertical-align:top;">Pejabat Perikanan</td>
                    <td style="padding:6px 0;color:#111;white-space:pre-line;">
JABATAN PERIKANAN MALAYSIA
PEJABAT PERIKANAN NEGERI CONTOH
ARAS 1-6, BLOK MENARA 4G2
PRESINT 4, 62628 PUTRAJAYA
                    </td>
                  </tr>
                </table>
              </td>
            </tr>

            <!-- Conditions -->
            <tr>
              <td style="padding:16px 24px 0 24px;">
                <p style="margin:0 0 8px 0;font-weight:bold;">Syarat-Syarat (Dummy):</p>
                <ul style="margin:0 0 16px 20px;padding:0;line-height:1.55;">
                  <li>Serahan dokumen asal pengenalan diri &amp; bukti alamat terkini.</li>
                  <li>Pembayaran fi pemprosesan dan caj berkaitan (jika ada).</li>
                  <li>Pematuhan semua peraturan di bawah Akta Perikanan 1985.</li>
                </ul>
              </td>
            </tr>

            <!-- CTA -->
            <tr>
              <td align="center" style="padding:8px 24px 0 24px;">
                <a href="https://example.test/approval/EL2-ABCD-123456"
                   style="display:inline-block;background:#2563eb;color:#fff;text-decoration:none;padding:10px 16px;border-radius:6px;font-weight:600;">
                  Lihat Kelulusan di Portal
                </a>
              </td>
            </tr>

            <!-- Callout -->
            <tr>
              <td style="padding:16px 24px 0 24px;">
                <p style="margin:0 0 12px 0;line-height:1.55;">
                  Sila hadir ke pejabat yang dinyatakan atau rujuk portal untuk melengkapkan proses pengeluaran lesen.
                </p>
              </td>
            </tr>

            <!-- Sign-off -->
            <tr>
              <td style="padding:8px 24px 0 24px;">
                <p style="margin:0 0 12px 0;line-height:1.55;">Sekian, terima kasih.</p>
                <p style="margin:0 0 0 0;line-height:1.55;">
                  Pentadbir Sistem e-Lesen Perikanan,<br>
                  Jabatan Perikanan Malaysia,<br>
                  Aras 1-6, Blok Menara 4G2,<br>
                  Presint 4, 62628 Putrajaya.
                </p>
              </td>
            </tr>

            <!-- Footer -->
            <tr>
              <td style="padding:20px 24px 24px 24px;">
                <p style="margin:0;font-size:12px;line-height:1.5;color:#6b7280;">
                  <strong><em>Nota: Ini adalah maklum balas automatik. Anda tidak perlu membalas emel ini.</em></strong>
                </p>
              </td>
            </tr>
          </table>
          <!-- /Card -->
        </td>
      </tr>
    </table>
    <!-- /Wrapper -->
  </body>
</html>
