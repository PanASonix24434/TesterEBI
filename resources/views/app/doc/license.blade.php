<!DOCTYPE html>

@php
    use App\Models\Helper;
@endphp

<html lang="ms">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Butiran Lesen – Dummy Data</title>
        <style>
            body {
                font-family: Arial, Helvetica, sans-serif;
                font-size: 8pt;
                margin: 0;
                color: #000
            }

            .page-container {
                width: 120mm;
                height: 200mm;
                margin: 0 auto;
                position: relative
            }

            .header-section {
                height: 20mm;
                border-bottom: 1px solid #ccc;
                margin-bottom: 5mm
            }

            .content-section {
                height: 175mm;
                overflow: hidden
            }

            .licence-table {
                width: 100%;
                border-collapse: collapse;
                border: 1px solid #000;
                font-size: 6pt
            }

            .licence-table td {
                border: 1px solid #000;
                padding: 4px 6px;
                vertical-align: middle;
                text-align: left
            }

            .header-main {
                background: #000;
                color: #fff;
                font-weight: bold;
                font-size: 12pt;
                text-align: center;
                padding: 3px;
                border: 1px solid #000
            }

            .header-sub {
                font-size: 7pt;
                font-weight: normal
            }

            .bg-orange {
                background: #fce5cd !important
            }

            .bg-green {
                background: #d9ead3 !important
            }

            .bg-blue {
                background: #cfe2f3 !important
            }

            .bg-grey {
                background: #d9d9d9 !important
            }

            .center {
                text-align: center
            }

            .value {
                font-weight: 700
            }

            .value-lg {
                font-weight: 800;
                font-size: 12pt;
                letter-spacing: .3px;
                text-align: center
            }

            .qr-section {
                margin-top: 5mm;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 2mm 0
            }

            .qr-placeholder {
                width: 25mm;
                height: 25mm;
                border: 1px dashed #999;
                margin: 3mm
            }

            @media print {
                body {
                    -webkit-print-color-adjust: exact;
                    color-adjust: exact
                }
            }
        </style>
    </head>

    <body>
        <div class="page-container">
            <div class="header-section"></div>

            <div class="content-section">
                <div class="header-main">
                    BUTIRAN LESEN
                    <div class="header-sub">(Licence Details)</div>
                </div>

                <table class="licence-table">
                    <tbody>
                        <!-- Row 1 -->
                        <tr>
                            <td class="bg-orange" style="width:25%">No. Pendaftaran Lesen Vesel</td>
                            <td class="value-lg" style="width:35%" colspan="2">{{ $vessel->registration_no ?? '-' }}</td>
                            <td class="bg-orange center" style="width:15%">Zon Operasi</td>
                            <td class="value-lg center" style="width:25%" colspan="2">{{ $vessel->zone ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td class="bg-orange center">No. Lesen</td>
                            <td class="value" colspan="5">{{ $license->license_no ?? '-' }}</td>
                        </tr>

                        <!-- Row 2 -->
                        <tr>
                            <td class="bg-orange">Tempoh Sah Lesen</td>
                            <td class="bg-grey center">Dari</td>
                            <td class="value center">{{ $license->issued_at->format('d/m/y') ?? '-' }}</td>
                            <td class="bg-grey center">Hingga</td>
                            <td class="value center" colspan="2">{{ $license->expires_at->format('d/m/y') ?? '-' }}</td>
                        </tr>

                        <!-- Row 3 -->
                        <tr>
                            <td>Nama Pemunya (Individu / Syarikat)</td>
                            <td class="value" colspan="5">{{ strtoupper($profileUser->name) ?? '-' }}</td>
                        </tr>

                        <!-- Row 4 -->
                        <tr>
                            <td class="bg-green">No. Kad Pengenalan / No. Pendaftaran Syarikat</td>
                            <td class="value" colspan="2">{{ $profileUser->icno ?? '-' }}</td>
                            <td class="bg-green">No. Kad Pendaftaran Nelayan</td>
                            <td class="value" colspan="2">{{ strtoupper('-' ?? '-') }}</td>
                        </tr>

                        <!-- Row 5 -->
                        <tr>
                            <td>Alamat</td>
                            <td class="value" colspan="5">{{ strtoupper($profileUser->address1) ?? '-' }},
                                {{ strtoupper($profileUser->address2) ?? '-' }},
                                {{ strtoupper($profileUser->address3) ?? '' }}</td>
                        </tr>

                        <!-- Row 6 -->
                        <tr>
                            <td class="bg-blue">Jenis Kulit Vesel</td>
                            <td class="value" colspan="2">{{ strtoupper($latestInspection->lpiInspections->hull_type) }}</td>
                            <td class="bg-blue">Bil. Kru Maksimum</td>
                            <td class="value" colspan="2">{{ strtoupper('-' ?? '-') }}</td>
                        </tr>

                        <!-- Row 7 -->
                        <tr>
                            <td class="bg-blue">No. Siri Tin Plate</td>
                            <td class="value" colspan="2">{{ $latestInspection->lpiInspections->vesselDetail->tinplate_no ?? '-' }}</td>
                            <td class="bg-blue">Cop Tukul</td>
                            <td class="value" colspan="2">{{ $latestInspection->lpiInspections->vesselDetail->iron_hammer_alphabet ?? '-' }}</td>
                        </tr>

                        <!-- Row 8 (headers) -->
                        <tr>
                            <td class="bg-blue" rowspan="2">Ukuran Vesel</td>
                            <td class="bg-grey center">Panjang (m)</td>
                            <td class="bg-grey center">Lebar (m)</td>
                            <td class="bg-grey center">Dalam (m)</td>
                            <td class="bg-grey center" colspan="2">Muatan (GRT)</td>
                        </tr>
                        <!-- Row 9 (values) -->
                        <tr>
                            <td class="value center">{{ $latestInspection->lpiInspections->vesselDetail->length_udv ?? '-' }}</td>
                            <td class="value center">{{ $latestInspection->lpiInspections->vesselDetail->width_udv ?? '-' }}</td>
                            <td class="value center">{{ $latestInspection->lpiInspections->vesselDetail->depth_udv ?? '-' }}</td>
                            <td class="value center" colspan="2">{{ $latestInspection->lpiInspections->vesselDetail->grt_total ?? '-' }}</td>
                        </tr>

                        <!-- Row 10 (engine headers) -->
                        <tr>
                            <td class="bg-blue" rowspan="3">Enjin</td>
                            <td class="bg-grey center">Jenis</td>
                            <td class="bg-grey center">Jenama</td>
                            <td class="bg-grey center">Model</td>
                            <td class="bg-grey center">Kuasa Kuda</td>
                            <td class="bg-grey center">No. Siri</td>
                        </tr>
                        <!-- Row 11 (engine 1) -->
                        <tr>
                            <td class="value">{{ strtoupper('-' ?? '-') }}</td>
                            <td class="value">{{ strtoupper($latestInspection->lpiInspections->engineDetail->engine_brand ?? '-') }}</td>
                            <td class="value center">{{ strtoupper($latestInspection->lpiInspections->engineDetail->engine_model ?? '-') }}</td>
                            <td class="value center">{{ strtoupper($latestInspection->lpiInspections->engineDetail->turbo_hp ?? '-') }}</td>
                            <td class="value center">{{ strtoupper($latestInspection->lpiInspections->engineDetail->engine_no ?? '-') }}</td>
                        </tr>
                        <!-- Row 12 (engine 2) -->
                        <tr>
                            {{-- <td class="center">-</td>
                            <td class="center">-</td>
                            <td class="center">-</td>
                            <td class="center">-</td>
                            <td class="center">-</td> --}}
                        </tr>

                        <!-- Row 13 -->
                        <tr>
                            <td class="bg-blue">Pangkalan Vesel</td>
                            <td class="value" colspan="3">{{ strtoupper(Helper::getLandingBasedNameById($mainLandingBaseId) ?? '-') }}
                            </td>
                            <td class="bg-grey">Negeri</td>
                            <td class="value">{{ strtoupper(Helper::getLandingBaseStateNameById($mainLandingBaseId) ?? '-') }}</td>
                        </tr>

                        <!-- Row 14 -->
                        <tr>
                            <td class="bg-blue">Pangkalan Tambahan</td>
                            <td class="value" colspan="5">{{ strtoupper(Helper::getLandingBasedNameById($addtionalLandingBaseId) ?? '-') }}</td>
                        </tr>

                        <!-- Row 15 & 16 -->
                        <tr>
                            <td class="bg-blue" rowspan="2">Peralatan Menangkap Ikan / Fungsi Vesel</td>
                            <td class="bg-grey">Utama</td>
                            <td class="value" colspan="4">
                                {{ strtoupper(Helper::getCodeMasterNameById($mainEquipment) ?? '-') }}</td>
                        </tr>
                        <tr>
                            <td class="bg-grey">Tambahan</td>
                            <td class="value" colspan="4">
                                {{ strtoupper(Helper::getCodeMasterNameById($additionalEquipment) ?? '-') }}</td>

                        </tr>
                    </tbody>
                </table>

                <!-- QR placeholders -->
                <div class="qr-section">
                    <div class="qr-placeholder"></div>
                    <div class="qr-placeholder"></div>
                    <div class="qr-placeholder"></div>
                </div>
            </div>
        </div>
    </body>

</html>
