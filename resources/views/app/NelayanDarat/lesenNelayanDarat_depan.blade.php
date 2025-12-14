<div class="license-front">

    {{-- ===== Header: two logos centered, side-by-side ===== --}}
    <div class="license-header">
        <img src="{{ asset('images/jata - Copy.png') }}" alt="Jata Negara" class="header-logo">
       {{-- State crest --}}
 

{{-- State crest --}}
@if (!empty($imagename))
    <img src="{{ asset('images/Jata_Negeri/' . $imagename) }}" 
         alt="Jata {{ $stateName }}" 
         style="width:120px; height:auto;">
@endif


    </div>

    <div class="license-title">
        <div class="title-big">LESEN VESEL DAN PERALATAN MENANGKAP IKAN</div>
        <div class="title-small">(PERIKANAN DARAT)</div>
    </div>

    {{-- ===== Maklumat Pemilik Lesen ===== --}}
    <div class="section-title">Maklumat Pemilik Lesen</div>
    <table class="kv">
        <tr>
            <td>No. Lesen</td>
            <td>{{ $latestLicense->license_number }}</td>
        </tr>
        <tr>
            <td>Nama</td>
            <td>{{ strtoupper($applicant->name ?? '-') }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>
                {{ strtoupper(
                    collect([$activeProfile->address1 ?? null, $activeProfile->address2 ?? null, $activeProfile->address3 ?? null])->filter()->implode(', ') ?:
                    'TIDAK DIKETAHUI',
                ) }}
            </td>
        </tr>
        <tr>
            <td>No Kad Pengenalan</td>
            <td>{{ $applicant->username ?? '-' }}</td>
        </tr>
        <tr>
            <td>No Kad Pendaftaran Nelayan</td>
            <td>{{ $latestCard->card_number }}</td>
        </tr>
        <tr>
            <td>Daerah</td>
            <td>{{ strtoupper($activeJetty->district->name ?? '-') }}</td>
        </tr>
        <tr>
            <td>Negeri</td>
            <td>{{ strtoupper($activeJetty->state->name ?? '-') }}</td>
        </tr>
        <tr>
            <td>Pangkalan</td>
            <td>{{ strtoupper($activeJetty->jetty->name ?? '-') }}</td>
        </tr>
    </table>

    {{-- ===== Maklumat Peralatan ===== --}}
    <div class="section-title">Maklumat Peralatan</div>
    <table class="equip">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Nama Peralatan</th>
                <th>Unit</th>
            </tr>
        </thead>
        <tbody>
            {{-- UTAMA --}}
            @if ($mainEquipment)
                <tr>
                    <td>UTAMA</td>
                    <td>{{ strtoupper($mainEquipment->name ?? '-') }}</td>
                    <td class="tc">{{ $mainEquipment->quantity ?? 0 }}</td>
                </tr>
            @endif

            {{-- TAMBAHAN (can have many) --}}
            @foreach ($additionalEquipments as $item)
                <tr>
                    <td>{{ $loop->first ? 'TAMBAHAN' : '' }}</td>
                    <td>{{ strtoupper($item->name ?? '-') }}</td>
                    <td class="tc">{{ $item->quantity ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ===== Maklumat Vesel & Enjin ===== --}}
    <div class="row">
        <div class="col">
            <div class="section-title">Maklumat Vesel</div>
            <table class="kv">
                <tr>
                    <td>No Vesel</td>
                    <td>{{ strtoupper($latestVessel->registration_number ?? '-') }}</td>
                </tr>
                <tr>
                    <td>Kulit Vesel</td>
                    <td>{{ strtoupper($vesselHull->hull_type ?? '-') }}</td>
                </tr>
                <tr>
                    <td>Panjang</td>
                    <td>{{ $vesselHull->length ?? '-' }} m</td>
                </tr>
                <tr>
                    <td>Lebar</td>
                    <td>{{ $vesselHull->width ?? '-' }} m</td>
                </tr>
                <tr>
                    <td>Dalam</td>
                    <td>{{ $vesselHull->depth ?? '-' }} m</td>
                </tr>

            </table>
        </div>
        <div class="col">
            <div class="section-title">Maklumat Enjin</div>
            <table class="kv">
                <tr>
                    <td>Jenama</td>
                    <td>{{ strtoupper($vesselEngine->brand ?? '-') }}</td>
                </tr>
                <tr>
                    <td>Model</td>
                    <td>{{ strtoupper($vesselEngine->model ?? '-') }}</td>
                </tr>
                <tr>
                    <td>Kuasa Kuda</td>
                    <td>{{ $vesselEngine->horsepower ?? '-' }} KK</td>
                </tr>
                <tr>
                    <td>No. Enjin</td>
                    <td>{{ strtoupper($vesselEngine->engine_number ?? '-') }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ===== Tempoh Sah Lesen ===== --}}
    <div class="section-title">Tempoh Sah Lesen</div>
    <table class="kv">
        <tr>
            <td>Mula</td>
            <td>{{ $latestLicense->issued_at ? \Carbon\Carbon::parse($latestLicense->issued_at)->format('d/m/Y') : '-' }}</td>
        </tr>
        <tr>
            <td>Tamat</td>
            <td>{{ $latestLicense->license_expiry_date ? \Carbon\Carbon::parse($latestLicense->license_expiry_date)->format('d/m/Y') : '-' }}</td>
        </tr>
    </table>

</div>

{{-- ===== Scoped styles for the FRONT only ===== --}}
<style>
    .license-front {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        color: #000;
    }

    .license-front * {
        box-sizing: border-box;
    }

    .license-header {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 40px;
        margin-bottom: 8px;
        margin-top: 6px;
    }

    .header-logo {
        max-width: 120px;
        max-height: 80px;
    }

    .license-title {
        text-align: center;
        margin-bottom: 12px;
    }

    .title-big {
        font-weight: 700;
        font-size: 16px;
        letter-spacing: .2px;
    }

    .title-small {
        font-size: 12px;
        text-transform: uppercase;
    }

    .section-title {
        text-align: center;
        font-weight: 700;
        text-transform: uppercase;
        background: #f3f3f3;
        border: 1px solid #000;
        padding: 6px;
        margin-top: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 6px 8px;
        vertical-align: top;
    }

    th {
        background: #f7f7f7;
        text-transform: uppercase;
        font-weight: 700;
    }

    .tc {
        text-align: center;
    }

    .kv td:first-child {
        width: 35%;
        font-weight: 700;
        text-transform: uppercase;
    }

    .kv td:nth-child(2) {
        width: 65%;
    }

    .equip th:nth-child(1) {
        width: 20%;
    }

    .equip th:nth-child(3) {
        width: 12%;
    }

    .equip td:nth-child(3) {
        text-align: center;
    }

    .row {
        display: flex;
        gap: 14px;
    }

    .col {
        flex: 1;
    }

    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>
