<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Butiran Lesen - {{ $licence->registration_no ?? 'KNS 7968' }}</title>
    <style>
        /* A5 Size: 148mm x 210mm */
        /* @page {
            size: A5 portrait;
            margin: 5mm;
        } */

        body {
            font-family: Arial, sans-serif;
            font-size: 8pt;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .page-container {
            width: 138mm;
            
            margin: 0 auto;
            position: relative;
        }

        .header-section {
            /* height: 20mm; */
            border-bottom: 1px solid #ccc;
            margin-bottom: 5mm;
        }

        .content-section {
            overflow: hidden;
        }

        .qr-section {
            margin-top: 3mm;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2mm 0;
        }

        .qr-placeholder {
            width: 20mm;
            height: 20mm;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4pt;
            color: #999;
        }

        .licence-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid black;
            font-size: 6pt;
        }

        .licence-table td {
            border: 1px solid black;
            padding: 1px 2px;
            vertical-align: top;
            text-align: left;
        }

        .header-main {
            background-color: #000000;
            color: #ffffff;
            font-weight: bold;
            font-size: 12pt;
            text-align: center;
            padding: 3px;
            border: 1px solid black;
        }

        .header-sub {
            font-size: 7pt;
            font-weight: normal;
        }
        
        .label {
            font-weight: bold;
            font-size: 5pt;
        }

        .sub-label {
            display: block;
            font-style: italic;
            font-weight: normal;
            font-size: 4pt;
        }

        .data {
            font-weight: bold;
            font-size: 6pt;
        }
        
        .data-large {
            font-weight: bold;
            font-size: 12pt;
            text-align: center;
            vertical-align: middle;
        }

        /* Background Colors */
        .bg-orange { background-color: #ffffff !important; }
        .bg-green { background-color: #ffffff !important; }
        .bg-blue { background-color: #ffffff !important; }
        .bg-grey { background-color: #ffffff !important; }

        .text-center { text-align: center; }
        .text-center .sub-label { text-align: center; }
        .v-middle { vertical-align: middle; }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
        }
    </style>
</head>
<body onload="window.print()">
<!-- <body> -->
    <div class="page-container">
        <!-- Header Section (Blank) -->
        <div class="header-section">
            <!-- Header content will be added later -->
        </div>

        <!-- Content Section -->
        <div class="content-section">
            <div class="header-main">
                BUTIRAN LESEN
                <div class="header-sub">(Licence Details)</div>
            </div>

            <table class="licence-table">
            <tbody>
                <!-- Row 1: Registration No & Zone -->
                <tr>
                    <td class="bg-orange v-middle" style="width: 25%;">
                        <span class="label">No. Pendaftaran Lesen Vesel</span>
                        <span class="sub-label">(Vessel Licence Registration Number)</span>
                    </td>
                    <td class="data-large" style="width: 35%;" colspan="2">
                        {{ $licence->registration_no ?? (strtoupper(Str::random(3, 'abcdefghijklmnopqrstuvwxyz')) . ' ' . rand(1000, 9999)) }}
                    </td>
                    <td class="bg-orange text-center v-middle" style="width: 15%;">
                        <span class="label">Zon Operasi</span>
                        <span class="sub-label">(Zone of Operation)</span>
                    </td>
                    <td class="data-large" style="width: 25%;" colspan="2">
                        {{ $applications->zon ?? 'Zon A' }}
                    </td>
                </tr>
                <!-- Row 2: Validity Period -->
                <tr>
                    <td class="bg-orange v-middle" style="width: 25%;">
                        <span class="label">Tempoh Sah Lesen</span>
                        <span class="sub-label">(Licence Validity Period)</span>
                    </td>
                    <td class="bg-grey" style="width: 8%;">
                        <span class="label">Dari</span><span class="sub-label">(From)</span>
                    </td>
                    <td class="data" style="width: 17%;">{{ $licence->valid_from ?? \Carbon\Carbon::now()->format('d.m.Y') }}</td>
                    <td class="bg-grey" style="width: 8%;">
                        <span class="label">Hingga</span><span class="sub-label">(To)</span>
                    </td>
                    <td class="data" colspan="2" style="width: 42%;">{{ $licence->valid_to ?? \Carbon\Carbon::now()->addMonths(6)->format('d.m.Y') }}</td>
                </tr>
                <!-- Row 3: Owner Name -->
                <tr>
                    <td>
                        <span class="label">Nama Pemunya (Individu / Syarikat)</span>
                        <span class="sub-label">(Owner's Name (Individual / Company Name))</span>
                    </td>
                    <td colspan="5" class="data v-middle">
                        {{ $licence->owner_name ?? $applications->user_name }}
                    </td>
                </tr>
                <!-- Row 4: IC / Fisherman ID -->
                <tr>
                    <td class="bg-green">
                        <span class="label">No. Kad Pengenalan / <br>No. Pendaftaran Syarikat</span>
                        <span class="sub-label">(Identification Card No. / Company Registration No. )</span>
                    </td>
                    <td class="data" colspan="2">
                        {{ $licence->owner_id ?? $applications->nokp }}
                    </td>
                    <td class="bg-green">
                        <span class="label">No. Kad Pendaftaran Nelayan</span>
                        <span class="sub-label">(Fisherman's Identification Card No.)</span>
                    </td>
                     <td class="data" colspan="2">
                        {{ $licence->fisherman_id ?? '-' }}
                    </td>
                </tr>
                <!-- Row 5: Address -->
                <tr>
                    <td>
                        <span class="label">Alamat</span>
                        <span class="sub-label">(Address)</span>
                    </td>
                    <td colspan="5" class="data">
                        {{ $licence->address ?? $profileUser->address1 . ', ' . $profileUser->address2 . ', ' . $profileUser->address2 . ' ' . $profileUser->poskod . ', ' . $profileUser->district_name . ', ' . $profileUser->state_name }}
                    </td>
                </tr>
                <!-- Row 6: Hull & Crew -->
                <tr>
                    <td class="bg-blue">
                        <span class="label">Jenis Kulit Vesel</span>
                        <span class="sub-label">(Hull Material)</span>
                    </td>
                    <td class="data" colspan="2">
                        {{ $licence->hull_material ?? 'Kayu' }}
                    </td>
                    <td class="bg-blue">
                        <span class="label">Bil. Kru Maksimum</span>
                        <span class="sub-label">(Maximum Number of Crews)</span>
                    </td>
                    <td class="data" colspan="2">
                        {{ $licence->max_crew ?? '2 orang' }}
                    </td>
                </tr>
                <!-- Row 7: Tin Plate & Hammer Stamp -->
                <tr>
                    <td class="bg-blue">
                        <span class="label">No. Siri <i>Tin Plate</i></span>
                        <span class="sub-label">(Tin Plate Serial No.)</span>
                    </td>
                    <td class="data" colspan="2">
                        {{ $licence->tin_plate_no ?? '1234' }}
                    </td>
                    <td class="bg-blue">
                        <span class="label">Cop Tukul</span>
                        <span class="sub-label">(Hammer Stamp)</span>
                    </td>
                    <td class="data" colspan="2">
                        {{ $licence->hammer_stamp ?? $vesselSpec->iron_hammer_alphabet ?? '-' }}
                    </td>
                </tr>
                <!-- Row 8 & 9: Vessel Measurement -->
                <tr>
                    <td class="bg-blue v-middle text-center" rowspan="2">
                        <span class="label">Ukuran Vesel</span>
                        <span class="sub-label">(Vessel Measurement)</span>
                    </td>
                    <td class="bg-grey text-center">
                        <span class="label">Panjang (m)</span>
                        <span class="sub-label">(Length)</span>
                    </td>
                    <td class="bg-grey text-center">
                        <span class="label">Lebar (m)</span>
                        <span class="sub-label">(Breadth)</span>
                    </td>
                    <td class="bg-grey text-center">
                        <span class="label">Dalam (m)</span>
                        <span class="sub-label">(Depth)</span>
                    </td>
                    <td class="bg-grey text-center" colspan="2">
                        <span class="label">Muatan (GRT)</span>
                        <span class="sub-label">(Gross Registered Tonnage)</span>
                    </td>
                </tr>
                <tr>
                    <td class="data text-center">{{ $licence->length ?? $vesselSpec->length_udv ?? '-'}}</td>
                    <td class="data text-center">{{ $licence->breadth ?? $vesselSpec->width_udv ?? '-' }}</td>
                    <td class="data text-center">{{ $licence->depth ?? $vesselSpec->depth_udv ?? '-' }}</td>
                    <td class="data text-center" colspan="2">{{ $licence->grt ?? $vesselSpec->grt_total ?? '-' }}</td>
                </tr>
                <!-- Row 10, 11, 12: Engines -->
                <tr>
                    <td class="bg-blue v-middle text-center" rowspan="3">
                        <span class="label">Enjin</span>
                        <span class="sub-label">(Engines)</span>
                    </td>
                    <td class="bg-grey text-center"><span class="label">Jenis</span><span class="sub-label">(Type)</span></td>
                    <td class="bg-grey text-center"><span class="label">Jenama</span><span class="sub-label">(Brand)</span></td>
                    <td class="bg-grey text-center"><span class="label">Model</span><span class="sub-label">(Model)</span></td>
                    <td class="bg-grey text-center"><span class="label">Kuasa Kuda</span><span class="sub-label">(Horse Power)</span></td>
                    <td class="bg-grey text-center"><span class="label">No. Siri</span><span class="sub-label">(Serial No.)</span></td>
                </tr>
                <tr>
                    <td class="data v-middle">{{ $licence->engine_1_type ?? 'Enjin Dalam' }}</td>
                    <td class="data v-middle">{{ $licence->engine_1_brand ?? $vesselSpec->brand ?? '-' }}</td>
                    <td class="data text-center v-middle">{{ $licence->engine_1_model ?? $vesselSpec->model ?? '-' }}</td>
                    <td class="data text-center v-middle">{{ $licence->engine_1_hp ?? $vesselSpec->power_hp ?? '-' }}</td>
                    <td class="data text-center v-middle">{{ $licence->engine_1_serial ?? $vesselSpec->serial_no ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="data text-center v-middle">{{ $licence->engine_2_type ?? '-' }}</td>
                    <td class="data text-center v-middle">{{ $licence->engine_2_brand ?? '-' }}</td>
                    <td class="data text-center v-middle">{{ $licence->engine_2_model ?? '-' }}</td>
                    <td class="data text-center v-middle">{{ $licence->engine_2_hp ?? '-' }}</td>
                    <td class="data text-center v-middle">{{ $licence->engine_2_serial ?? '-' }}</td>
                </tr>
                <!-- Row 13: Vessel Base -->
                <tr>
                    <td class="bg-blue">
                        <span class="label">Pangkalan Vesel</span>
                        <span class="sub-label">(Vessel Base)</span>
                    </td>
                    <td class="data" colspan="3">
                        {{ $licence->vessel_base ?? '-' }}
                    </td>
                    <td class="bg-grey">
                        <span class="label">Negeri</span>
                        <span class="sub-label">(State)</span>
                    </td>
                    <td class="data">
                        {{ $licence->state ?? '-' }}
                    </td>
                </tr>
                <!-- Row 14: Additional Base -->
                <tr>
                    <td class="bg-blue">
                        <span class="label">Pangkalan Tambahan</span>
                        <span class="sub-label">(Additional Base)</span>
                    </td>
                    <td class="data" colspan="5">
                        {{ $licence->additional_base ?? '-' }}
                    </td>
                </tr>
                <!-- Row 15 & 16: Fishing Appliance -->
                <tr>
                    <td class="bg-blue v-middle text-center" rowspan="2">
                        <span class="label">Peralatan Menangkap Ikan /<br>Fungsi Vesel</span>
                        <span class="sub-label">(Fishing Appliance / Vessel Function)</span>
                    </td>
                    <td class="bg-grey">
                        <span class="label">Utama</span><span class="sub-label">(Main)</span>
                    </td>
                    <td class="data" colspan="4">
                        {{ $licence->main_appliance ?? $applications->peralatan_ditukar_name ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <td class="bg-grey">
                        <span class="label">Tambahan</span><span class="sub-label">(Additional)</span>
                    </td>
                    <td class="data" colspan="4">
                        {{ $licence->additional_appliance ?? '-' }}
                    </td>
                </tr>
            </tbody>
        </table>
        
        <!-- QR Codes Section -->
        <div class="text-center qr-section" style="justify-content: center;">
            <div style="border:1px solid #000; padding:6px; border-radius:4px; display:flex; flex-direction:column; align-items:center; width:170px; box-sizing:border-box; margin:0 8px;">
                <img width="140" height="140" src="{{ $qrImage }}" alt="QR Code" style="display:block;" />
                <button class="btn" style="margin-top:8px; padding:8px 14px; font-size:12px; background:#fff; color:#000; border:1px solid #000; border-radius:4px; cursor:pointer;">Gambar Vesel</button>
            </div>
            <div style="border:1px solid #000; padding:6px; border-radius:4px; display:flex; flex-direction:column; align-items:center; width:170px; box-sizing:border-box; margin:0 8px;">
                <img width="140" height="140" src="{{ $qrImage }}" alt="QR Code" style="display:block;" />
                <button class="btn" style="margin-top:8px; padding:8px 14px; font-size:12px; background:#fff; color:#000; border:1px solid #000; border-radius:4px; cursor:pointer;">Gambar Pemilik</button>
            </div>
            <div style="border:1px solid #000; padding:6px; border-radius:4px; display:flex; flex-direction:column; align-items:center; width:170px; box-sizing:border-box; margin:0 8px;">
                <img width="140" height="140" src="{{ $qrImage }}" alt="QR Code" style="display:block;" />
                <button class="btn" style="margin-top:8px; padding:8px 14px; font-size:12px; background:#fff; color:#000; border:1px solid #000; border-radius:4px; cursor:pointer;">Rekod Kesalahan</button>
            </div>
        </div>
        
        <br><br>

        <div class="text-center">
            <img src="{{ asset('images/sign_sample.jpg') }}" alt="DOF Logo" width="110" height="60" />
            <p style="font-size: 12px;"><strong>DATO’ HAJI ADNAN BIN HUSSAIN</strong></p>
            <p style="font-size: 12px; margin-top: -10px;"><strong>Ketua Pengarah Perikanan</strong></p>
            <p style="font-size: 12px;">LESEN INI ADALAH HAK MILIK JABATAN PERIKANAN MALAYSIA</p>

        </div>
    </div>

</body>
</html>