<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lesen Tukar Zon - {{ $license_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            @page {
                size: A5 portrait;
                margin: 3mm;
            }
            body {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
                font-size: 10px;
            }
        }

        body {
            font-size: 10px;
            margin: 0;
            padding: 5px;
        }

        .license-number {
            color: #d32f2f;
            font-weight: bold;
            font-size: 1.1em;
            text-align: right;
            margin-bottom: 5px;
        }

        .logo-text {
            text-align: center;
            font-size: 10px;
        }

        .logo-text .bold {
            font-weight: bold;
            font-size: 11px;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            margin: 10px 0;
        }

        .license-table {
            border-collapse: collapse;
            width: 100%;
            font-size: 9px;
        }

        .license-table th,
        .license-table td {
            border: 1px solid #000;
            padding: 2px 4px;
            vertical-align: top;
        }

        .header-row {
            background-color: #000;
            color: #fff;
            text-align: center;
            font-weight: bold;
        }

        .label-cell {
            background-color: #f1f1f1;
            font-weight: bold;
            width: 140px;
        }

        .footer-text {
            font-size: 7px;
            text-align: justify;
            margin-top: 6px;
        }
    </style>
</head>
<body>
    <div class="license-number">
        {{ $license_number }}
    </div>

    <div class="logo-text mb-2">
        <div class="bold">JABATAN PERIKANAN MALAYSIA</div>
        <div class="bold">KEMENTERIAN PERTANIAN DAN KETERJAMINAN MAKANAN</div>
        <div>DEPARTMENT OF FISHERIES MALAYSIA</div>
        <div>MINISTRY OF AGRICULTURE AND FOOD SECURITY</div>
    </div>

    <div class="title">
        LESEN TUKAR ZON
    </div>

    <table class="license-table">
        <tr class="header-row">
            <td colspan="2">MAKLUMAT PEMOHON / APPLICANT INFORMATION</td>
        </tr>
        <tr>
            <td class="label-cell">NAMA / NAME</td>
            <td>{{ $applicant->name }}</td>
        </tr>
        <tr>
            <td class="label-cell">NO. K/P / I.C. NO.</td>
            <td>{{ $applicant->icno }}</td>
        </tr>
        <tr>
            <td class="label-cell">ALAMAT / ADDRESS</td>
            <td>{{ $applicant->address }}</td>
        </tr>

        <tr class="header-row">
            <td colspan="2">MAKLUMAT VESEL / VESSEL INFORMATION</td>
        </tr>
        <tr>
            <td class="label-cell">NO. PENDAFTARAN / REGISTRATION NO.</td>
            <td>{{ $vessel->no_pendaftaran }}</td>
        </tr>
        <tr>
            <td class="label-cell">PANGKALAN / BASE</td>
            <td>{{ $vessel->pangkalan }}</td>
        </tr>
        <tr>
            <td class="label-cell">NEGERI / STATE</td>
            <td>{{ $vessel->negeri }}</td>
        </tr>

        <tr class="header-row">
            <td colspan="2">MAKLUMAT PERTUKARAN ZON / ZONE CHANGE INFORMATION</td>
        </tr>
        <tr>
            <td class="label-cell">ZON ASAL / CURRENT ZONE</td>
            <td>{{ $zone_change->from }}</td>
        </tr>
        <tr>
            <td class="label-cell">ZON BAHARU / NEW ZONE</td>
            <td>{{ $zone_change->to }}</td>
        </tr>
        <tr>
            <td class="label-cell">TARIKH DILULUSKAN / APPROVED DATE</td>
            <td>{{ $zone_change->approved_date }}</td>
        </tr>

        <tr class="header-row">
            <td colspan="2">TEMPOH SAH LESEN / LICENSE VALIDITY</td>
        </tr>
        <tr>
            <td class="label-cell">TARIKH MULA / START DATE</td>
            <td>{{ $license_start }}</td>
        </tr>
        <tr>
            <td class="label-cell">TARIKH TAMAT / END DATE</td>
            <td>{{ $license_end }}</td>
        </tr>
        <tr>
            <td class="label-cell">TARIKH Dikeluarkan / ISSUE DATE</td>
            <td>{{ $issue_date }}</td>
        </tr>
    </table>

    <div class="footer-text">
        Lesen ini dikeluarkan selaras dengan peruntukan Akta Perikanan 1985 dan tertakluk kepada syarat-syarat yang dinyatakan.
        Sebarang pelanggaran terhadap syarat lesen boleh menyebabkan lesen dibatalkan tanpa notis. Sila simpan dokumen ini dengan selamat.
    </div>
</body>
</html>
