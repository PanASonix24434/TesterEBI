<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Pemberitahuan Pemeriksaan Vesel</title>
  </head>

  <body style="margin:0;padding:0;background:#f2f4f7;font-family:Arial,Helvetica,sans-serif;color:#111;">
    <?php
      $imageUrl = public_path('images/logo_jata_dof.jpeg');
      $message->embed($imageUrl, 'DOF Logo');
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
                <img src="{{ $message->embed($imageUrl) }}" alt="Jabatan Perikanan Malaysia" width="160" height="104" style="display:block;border:0;outline:none;text-decoration:none;">
              </td>
            </tr>

            <!-- Title -->
            <tr>
              <td align="center" style="padding:8px 24px 0 24px;">
                <h1 style="margin:0;font-size:20px;line-height:28px;color:#111;">Pemberitahuan Pemeriksaan Vesel</h1>
              </td>
            </tr>

            <!-- Divider -->
            <tr>
              <td style="padding:16px 24px 0 24px;">
                <hr style="border:none;border-top:1px solid #e5e7eb;margin:0;">
              </td>
            </tr>

            <!-- Intro -->
            <tr>
              <td style="padding:16px 24px 0 24px;">
                <p style="margin:0 0 12px 0;line-height:1.55;"><strong>Assalamualaikum &amp; Salam Sejahtera,</strong></p>
                <p style="margin:0 0 12px 0;line-height:1.55;">
                  Permohonan anda sedang diproses dan memerlukan pemeriksaan vesel.
                </p>
                <!-- Notis: officer will contact to arrange appointment -->
                <p style="margin:0 0 12px 0;line-height:1.55;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:6px;padding:10px;">
                  <strong>Notis:</strong> Pegawai kami akan menghubungi anda untuk proses penetapan temujanji pemeriksaan yang lebih lanjut.
                </p>
              </td>
            </tr>

            <!-- Details block (same arrangement style as Keputusan Permohonan) -->
            <tr>
              <td style="padding:0 24px 0 24px;">
                <p style="margin:0 0 8px 0;font-weight:bold;">Butiran Permohonan</p>

                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse:collapse;">
                  <tr>
                    <td style="padding:6px 0;width:40%;color:#555;">No. Rujukan</td>
                    <td style="padding:6px 0;width:60%;font-weight:bold;color:#111;">{{ $resultDetails['no_rujukan'] }}</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">Nama Pemohon</td>
                    <td style="padding:6px 0;color:#111;">{{ strtoupper($resultDetails['applicant_name']) }}</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">No. K/P</td>
                    <td style="padding:6px 0;color:#111;">{{ $resultDetails['applicant_icno'] }}</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;">Jenis Permohonan</td>
                    <td style="padding:6px 0;color:#111;">
                      <strong>{{ $resultDetails['application_type'] }}</strong>
                      @if (!empty($resultDetails['jenis_pindah']))
                        <span style="color:#555;">( {{ $resultDetails['jenis_pindah'] }} )</span>
                      @endif
                    </td>
                  </tr>
                </table>
              </td>
            </tr>

            <!-- Inspection details block -->
            <tr>
              <td style="padding:16px 24px 0 24px;">
                <p style="margin:0 0 8px 0;font-weight:bold;">Maklumat Pemeriksaan</p>
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse:collapse;">
                  <tr>
                    <td style="padding:6px 0;width:40%;color:#555;vertical-align:top;">Alamat Pejabat</td>
                    <td style="padding:6px 0;width:60%;color:#111;white-space:pre-line;">
                      {{ strtoupper($resultDetails['office_address']) }}
                    </td>
                  </tr>
                  @if (!empty($resultDetails['inspection_date']))
                    <tr>
                      <td style="padding:6px 0;color:#555;">Tarikh Pemeriksaan</td>
                      <td style="padding:6px 0;color:#111;">{{ $resultDetails['inspection_date'] }}</td>
                    </tr>
                  @endif
                </table>
              </td>
            </tr>

            <!-- Notes / contact -->
            <tr>
              <td style="padding:16px 24px 0 24px;">
                <p style="margin:0 0 12px 0;line-height:1.55;">
                  Sila pastikan anda membawa semua dokumen yang diperlukan seperti yang telah dimaklumkan.
                </p>
                <p style="margin:0 0 12px 0;line-height:1.55;">
                  Untuk pertanyaan lanjut, sila hubungi kami di
                  <a href="mailto{{ '@' }}:{{ config('app.support_email', 'support@example.com') }}" style="color:#0b5ed7;text-decoration:underline;">
                    {{ config('app.support_email', 'support@example.com') }}
                  </a>.
                </p>
                <p style="margin:0 0 12px 0;line-height:1.55;">Sekian, terima kasih.</p>
              </td>
            </tr>

            <!-- Sign-off -->
            <tr>
              <td style="padding:0 24px 0 24px;">
                <p style="margin:0 0 0 0;line-height:1.55;">
                  Pentadbir Sistem e-Lesen 2.0,<br>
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
