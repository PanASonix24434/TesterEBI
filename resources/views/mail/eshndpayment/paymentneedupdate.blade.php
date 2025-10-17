<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Keputusan Elaun Sara Hidup Nelayan Darat</title>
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
                <h1 style="margin:0;font-size:20px;line-height:28px;color:#111;">Keputusan Elaun Sara Hidup Nelayan Darat</h1>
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
                <p style="margin:0 0 12px 0;line-height:1.55;">{{ strtoupper($user['name']) }},</p>

                <p style="margin:0 0 12px 0;line-height:1.55;">Dengan segala hormatnya perkara di atas adalah dirujuk.</p>
                <p style="margin:0 0 16px 0;line-height:1.55;">
                  Adalah dimaklumkan bahawa anda menerima mesej hebahan ini dari
                  <strong>Sistem e-Lesen 2.0 Jabatan Perikanan Malaysia</strong>.
                </p>
              </td>
            </tr>

            <!-- Details block -->
            <tr>
              <td style="padding:0 24px 0 24px;">
                <p style="margin:0 0 8px 0;font-weight:bold;">Butiran Pendaratan:</p>

                <!-- Use a details table for tidy alignment -->
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse:collapse;">
                    {{--
                  <tr>
                    <td style="padding:6px 0;width:40%;color:#555;">No. Rujukan</td>
                    <td style="padding:6px 0;width:60%;font-weight:bold;color:#111;">{{ $resultDetails['no_rujukan'] }}</td>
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

                  @if (!empty($resultDetails['fisherman_type']))
                  <tr>
                    <td style="padding:6px 0;color:#555;">Status Nelayan</td>
                    <td style="padding:6px 0;color:#111;">

                      {{ $resultDetails['fisherman_type'] }}
                    </td>
                  </tr>
                  @endif

                  @if (!empty($resultDetails['pin_number']))
                  <tr>
                    <td style="padding:6px 0;color:#555;">No. Pin</td>
                    <td style="padding:6px 0;color:#111;">{{ $resultDetails['pin_number'] }}</td>
                  </tr>
                  @endif

                  <tr>
                    <td style="padding:6px 0;color:#555;">Nota</td>
                    <td style="padding:6px 0;color:#111;">{{ $resultDetails['ulasan'] }}</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;vertical-align:top;">Alamat</td>
                    <td style="padding:6px 0;color:#111;white-space:pre-line;">{{ strtoupper($resultDetails['office_address']) }}</td>
                  </tr>
                  --}}
                  <tr>
                    <td style="padding:6px 0;color:#555;vertical-align:top;">Tahun</td>
                    <td style="padding:6px 0;color:#111;white-space:pre-line;">{{ $landing['year'] }}</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#555;vertical-align:top;">Bulan</td>
                    <td style="padding:6px 0;color:#111;white-space:pre-line;">{{ $landing['month'] }}</td>
                  </tr>
                  <tr>
                    <td style="padding:6px 0;color:#111;" colspan="2">
                        <div>Adalah dimaklumkan bahawa Pembayaran Elaun Sara Hidup Nelayan Darat dalam <b>Sistem eLesen Perikanan Jabatan Perikanan Malaysia</b> tidak berjaya dibayar.</div>
                        <div>Sila Kemaskini Butiran Akaun Bank dalam <b>Sistem eLesen Perikanan Jabatan Perikanan Malaysia</b> di bahagian pengishtiharan pendaratan untuk bulan tersebut.</div>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>

            <!-- Callout -->
            <!-- <tr>
              <td style="padding:16px 24px 0 24px;">
                <p style="margin:0 0 12px 0;line-height:1.55;">
                  Sila hadir ke alamat pejabat di atas untuk melengkapkan urusan permohonan anda.
                </p>
              </td>
            </tr> -->

            <!-- Sign-off -->
            <tr>
              <td style="padding:8px 24px 0 24px;">
                <p style="margin:0 0 12px 0;line-height:1.55;">Sekian, terima kasih.</p>
                <p style="margin:0 0 0 0;line-height:1.55;">
                  Pentadbir Sistem eLesen Perikanan,<br>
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
