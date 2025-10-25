<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lesen Vesel dan Peralatan Menangkap Ikan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            @page {
                size: A5 portrait;
                margin: 3mm;
            }
            body {
                -webkit-print-color-adjust: exact; /* Chrome, Safari */
                color-adjust: exact; /* Firefox */
                font-size: 10px;
            }
        }

        body {
            font-size: 10px;
            margin: 0;
            padding: 5px;
        }

        .license-header {
            text-align: center;
            margin-bottom: 10px;
        }

        .license-number {
            color: red;
            font-weight: bold;
            font-size: 1em;
            text-align: right;
            margin-bottom: 5px;
        }

        .license-table {
            border-collapse: collapse;
            width: 100%;
            font-size: 9px;
            border-spacing: 0;
            margin: 0;
        }

        .license-table th,
        .license-table td {
            border: 1px solid #000;
            padding: 1px 3px;
            vertical-align: top;
            margin: 0;
            line-height: 1.2;
        }

        .license-table tr {
            margin: 0;
            padding: 0;
        }

        .license-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .header-row {
            background-color: #000;
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
        }

        .label-cell {
            background-color: #d3d3d3;
            font-weight: bold;
            width: 120px;
            font-size: 8px;
        }

        .sub-label {
            background-color: #e6e6e6;
            font-size: 8px;
        }

        .logo-section {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }

        .logo-text {
            margin-left: 15px;
            text-align: center;
            font-size: 10px;
        }

        .logo img {
            width: 80px;
            height: 80px;
        }

        .container-fluid {
            padding: 5px;
        }

        h4 {
            font-size: 12px;
            margin: 5px 0;
        }

        p {
            font-size: 9px;
            margin: 3px 0;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="license-header">
            <div class="logo-section">
                <div class="logo">
                    <!-- Malaysian Coat of Arms -->
                    <img src="{{ asset('images/jata.png') }}" alt="Malaysian Coat of Arms" width="80" height="80">
                </div>
                <div class="logo-text">
                    <strong>KEMENTERIAN PERTANIAN<br>
                    DAN KETERJAMINAN MAKANAN<br>
                    JABATAN PERIKANAN MALAYSIA</strong>
                </div>
            </div>

            <!-- License Number -->
            <div class="license-number">
                {{ $license_number ?? $application->reference_no ?? '-' }}
            </div>

            <h4><strong>LESEN VESEL DAN PERALATAN MENANGKAP IKAN</strong></h4>
            <p>Dikeluarkan di bawah Peruntukan Akta Perikanan 1985</p>
        </div>

        <!-- License Details Table -->
        <table class="license-table">
            <tr class="header-row">
                <td colspan="4"><strong>BUTIRAN LESEN</strong></td>
            </tr>

            <tr>
                <td class="label-cell">No. Tetap<br>Pendaftaran Lesen<br>Vesel</td>
                <td><strong>{{ $vessel->no_pendaftaran ?? '-' }}</strong></td>
                <td class="label-cell">Zon Operasi</td>
                <td><strong>Zon {{ $vessel->zon ?? $vessel->zone ?? '-' }}</strong></td>
            </tr>

            <tr>
                <td class="label-cell">Tempoh Sah Lesen</td>
                <td>
                    <table style="width: 100%; border: none; font-size: 8px; border-spacing: 0; margin: 0;">
                        <tr style="border: none; margin: 0; padding: 0;">
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Dari</strong></td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>{{ $license_start ?? date('d.m.Y') }}</strong></td>
                        </tr>
                    </table>
                </td>
                <td>
                    <table style="width: 100%; border: none; font-size: 8px; border-spacing: 0; margin: 0;">
                        <tr style="border: none; margin: 0; padding: 0;">
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Hingga</strong></td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>{{ $license_end ?? date('d.m.Y', strtotime('+1 year')) }}</strong></td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr>
                <td class="label-cell">Nama Pemunya<br>(Individu / Syarikat)</td>
                <td colspan="3"><strong>{{ $applicant->name ?? '-' }}</strong></td>
            </tr>

            <tr>
                <td class="label-cell">No. Kad Pengenalan /<br>No. Pendaftaran Syarikat</td>
                <td>{{ $applicant->icno ?? $applicant->ic_no ?? '-' }}</td>
                <td class="label-cell">No. Kad Pendaftaran<br>Nelayan</td>
                <td>{{ $applicant->fisherman_card_no ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label-cell">Alamat</td>
                <td colspan="3">{{ $applicant->address ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label-cell">Jenis Kulit Vesel</td>
                <td>{{ $vessel_details->vessel_skin_type ?? '-' }}</td>
                <td class="label-cell">Bil. Kru<br>Maksimum</td>
                <td>{{ $vessel_details->max_crew ?? '2' }} Orang</td>
            </tr>

            <tr>
                <td class="label-cell">No. Siri <em>Tin Plate</em></td>
                <td>{{ $vessel_details->tin_plate_no ?? '-' }}</td>
                <td class="label-cell">Cop Tukul</td>
                <td>{{ $vessel_details->hammer_stamp ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label-cell">Ukuran Vesel</td>
                <td>
                    <table style="width: 100%; border: none; font-size: 8px; border-spacing: 0; margin: 0;">
                        <tr style="border: none; margin: 0; padding: 0;">
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Panjang (m)</strong></td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Lebar (m)</strong></td>
                        </tr>
                        <tr style="border: none; margin: 0; padding: 0;">
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $vessel_details->length ?? '-' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $vessel_details->width ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
                <td>
                    <table style="width: 100%; border: none; font-size: 8px; border-spacing: 0; margin: 0;">
                        <tr style="border: none; margin: 0; padding: 0;">
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Dalam (m)</strong></td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Muatan (GRT)</strong></td>
                        </tr>
                        <tr style="border: none; margin: 0; padding: 0;">
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $vessel_details->depth ?? '-' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $vessel_details->grt_total ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr>
                <td class="label-cell" rowspan="2">Enjin</td>
                <td>
                    <table style="width: 100%; border: none; font-size: 8px; border-spacing: 0; margin: 0;">
                        <tr style="border: none; margin: 0; padding: 0;">
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Jenis</strong></td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Jenama</strong></td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Model</strong></td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>Kuasa Kuda</strong></td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;"><strong>No. Siri</strong></td>
                        </tr>
                        <tr style="border: none; margin: 0; padding: 0;">
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->engine_type ?? 'Enjin Dalam' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->engine_brand ?? '-' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->engine_model ?? '-' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->horsepower ?? '-' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->engine_serial_no ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr>
                <td>
                    <table style="width: 100%; border: none; font-size: 8px; border-spacing: 0; margin: 0;">
                        <tr style="border: none; margin: 0; padding: 0;">
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->engine_type_2 ?? '-' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->engine_brand_2 ?? '-' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->engine_model_2 ?? '-' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->horsepower_2 ?? '-' }}</td>
                            <td style="border: none; text-align: center; margin: 0; padding: 1px;">{{ $engine_details->engine_serial_no_2 ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr>
                <td class="label-cell">Pangkalan Vesel</td>
                <td>{{ $vessel->pangkalan ?? '-' }}</td>
                <td class="label-cell">Negeri</td>
                <td>{{ $vessel->negeri ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label-cell">Pangkalan<br>Tambahan</td>
                <td>{{ $vessel_details->additional_base ?? '-' }}</td>
                <td class="label-cell">Negeri</td>
                <td>{{ $vessel_details->additional_base_state ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label-cell" rowspan="2">Peralatan Menangkap Ikan /<br>Fungsi Vesel</td>
                <td class="sub-label">Utama</td>
                <td colspan="2">{{ $equipment_details->main_equipment ?? $equipment_type ?? '-' }}</td>
            </tr>

            <tr>
                <td class="sub-label">Tambahan</td>
                <td colspan="2">{{ $equipment_details->additional_equipment ?? $equipment_label ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label-cell">Jenis Vesel</td>
                <td colspan="3"><strong>{{ $vessel_details->vessel_type ?? 'Menunggu Peranti Pengumpul Ikan' }}</strong></td>
            </tr>
        </table>

        <!-- Footer information -->
        <div style="margin-top: 10px; font-size: 8px; text-align: center;">
            <p><strong>PIN: {{ $application->pin_number ?? '-' }}</strong></p>
            <p>Tarikh Dikeluarkan: {{ $issue_date ?? date('d.m.Y') }}</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>