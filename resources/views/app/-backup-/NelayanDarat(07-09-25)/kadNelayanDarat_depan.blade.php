{{-- FRONT — scoped CSS, no <html>/<body>, no @page --}}
<style>
    .front-card {
        /* design tokens */
        --brand-1: #1a6cff;
        --brand-2: #0ea5e9;
        --text-strong: #0f172a;
        --text-muted: #64748b;
        --surface: #ffffff;
        --line: #e2e8f0;

        /* stronger screen shadow */
        --shadow: 0 10px 28px rgba(0, 0, 0, .18), 0 2px 6px rgba(0, 0, 0, .08);
    }
    .front-card * { box-sizing: border-box; }

    .front-card .id-card {
        width: 85.6mm; height: 54mm;
        background: var(--surface);
        border-radius: 4mm;
        overflow: hidden;
        display: flex; flex-direction: column;
        margin: 0 auto; /* horizontal centering fallback */

        /* shadow + hairline border (screen) */
        box-shadow:
            var(--shadow),                              /* outer drop shadow */
            0 0 0 0.35mm rgba(226, 232, 240, .95),      /* hairline border */
            inset 0 0 0 0.25mm rgba(255, 255, 255, .6); /* subtle inner bevel */
    }

    .front-card .topbar {
        background: linear-gradient(90deg, var(--brand-1), var(--brand-2));
        color: #fff; padding: 2mm 5mm; line-height: 1.4; text-align: center;
    }
    .front-card .topbar .h1 { font-size: 4mm; font-weight: 800; }
    .front-card .topbar .h2 { font-size: 2.4mm; font-weight: 600; opacity: .95; }

    .front-card .content {
        display: grid; grid-template-columns: 24mm 1fr; gap: 2mm;
        padding: 3mm 5mm; flex: 1; align-items: start;
    }

    .front-card .photo {
        width: 24mm; height: 32mm; border: 0.4mm solid var(--line);
        border-radius: 2mm; overflow: hidden; background: #e5e7eb;
    }
    .front-card .photo img { width: 100%; height: 100%; object-fit: cover; }

    .front-card .details { display: flex; flex-direction: column; font-size: 2mm; line-height: 1.8; }
    .front-card .details .row { display: flex; }
    .front-card .details .label { min-width: 18mm; font-weight: 600; color: var(--text-muted); }
    .front-card .details .value { flex: 1; font-weight: 600; color: var(--text-strong); font-size: 1.8mm; }

    .front-card .name { font-size: 3.0mm; font-weight: 800; margin-bottom: 1.2mm; }
    .front-card .chip { display: inline-block; padding: .6mm 2mm; border-radius: 3mm; font-size: 2.2mm; font-weight: 700; border: .3mm solid currentColor; }

    /* Print: no shadows; keep a clean visible border */
    @media print {
        .front-card .id-card {
            box-shadow: none;
            border: 0.35mm solid #e2e8f0;
        }
    }
</style>

@php
    use Illuminate\Support\Arr;
    use Illuminate\Support\Facades\Date;

    // Null-safe display variables
    $displayName     = strtoupper($applicant->name ?? '-');
    $displayUserId   = strtoupper($applicant->username ?? '-');

    // License: set to NULL if empty so the whole row can be hidden
    $rawLicense      = data_get($latestLicense, 'license_number');
    $displayLicense  = filled($rawLicense) ? strtoupper($rawLicense) : null;
    $showLicenseRow  = filled($displayLicense);

    $displayJetty    = strtoupper(data_get($activeJetty, 'jetty.name', '-'));

    // Status: prefer relation name_ms if available; else fallback to IDs; else '-'
    $statusNameMs    = data_get($activeFishermanInfo, 'fisherManType.name_ms');
    $statusId        = data_get($activeFishermanInfo, 'fisherman_type_id',
                        data_get($applicant, 'fishermanInfo.fisherman_type_id'));
    $displayStatus   = strtoupper($statusNameMs ?? $statusId ?? '-');

    // Expiry date -> date only (d/m/Y)
    $expiryRaw       = data_get($latestCard, 'card_expiry_date');
    try {
        $displayExpiry = $expiryRaw ? \Illuminate\Support\Carbon::parse($expiryRaw)->format('d/m/Y') : '-';
    } catch (\Throwable $e) {
        $displayExpiry = '-';
    }

    // Address: join only non-empty parts; use $districtName if provided, else raw district
     $displayAddress = strtoupper(
        collect([
            data_get($activeProfile, 'address1'),
            data_get($activeProfile, 'address2'),
            data_get($activeProfile, 'address3'),
            data_get($activeProfile, 'poskod'),

            data_get($activeProfile, 'state_name'), // ← from accessor
        ])->filter()->implode(', ')
    );
@endphp

<section class="front-card" aria-label="Kad — Bahagian Depan">
    <div class="id-card">
        <header class="topbar">
            <div class="h1">JABATAN PERIKANAN MALAYSIA</div>
            <div class="h2">Kad Pendaftaran Nelayan Darat</div>
        </header>

        <div class="content">
            <div class="photo" aria-label="Foto">
                {{-- Replace with real image if available --}}
                <svg viewBox="0 0 300 400" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Profile placeholder">
                    <defs>
                        <linearGradient id="g" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#e5e7eb" />
                            <stop offset="100%" stop-color="#cbd5e1" />
                        </linearGradient>
                    </defs>
                    <rect width="300" height="400" fill="url(#g)" />
                    <circle cx="150" cy="150" r="70" fill="#94a3b8" />
                    <rect x="80" y="250" width="140" height="90" rx="18" fill="#99a7b9" />
                    <text x="150" y="365" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="22" fill="#788599">PHOTO</text>
                </svg>
            </div>

            <div class="details">
                <div class="name">{{ $displayName }}</div>

                <div class="row">
                    <div class="label">No. ID :</div>
                    <div class="value">{{ $displayUserId }}</div>
                </div>

                @if($showLicenseRow)
                <div class="row">
                    <div class="label">No. Lesen:</div>
                    <div class="value">{{ $displayLicense }}</div>
                </div>
                @endif

                <div class="row">
                    <div class="label">Alamat:</div>
                    <div class="value">{{ $displayAddress }}</div>
                </div>

                <div class="row">
                    <div class="label">Pangkalan:</div>
                    <div class="value">{{ $displayJetty }}</div>
                </div>

                <div class="row">
                    <div class="label">Status:</div>
                    <div class="value">{{ $displayStatus }}</div>
                </div>

                <div class="row">
                    <div class="label">Tarikh Khas:</div>
                    <div class="value">{{ $displayExpiry }}</div>
                </div>
            </div>
        </div>
    </div>
</section>
