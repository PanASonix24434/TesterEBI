<!-- Status Permohonan (Boxes + collapsible, ALL CAPS) -->
<div class="w-100 d-flex justify-content-between align-items-start">
  <div>
    <h5 class="fw-bold mb-0">Status Permohonan</h5>
    <small class="text-muted">
      Perjalanan status permohonan dari mula dihantar sehingga keputusan dibuat
    </small>
  </div>

  <div class="no-print">
    <button type="button" class="btn btn-primary">
      <i class="fa fa-print me-1 "></i> Cetak
    </button>
  </div>
</div>
<hr class="mt-2">


@php
    // Dummy contoh (buang di production)
    if (!isset($timeline)) {
        $timeline = [
            [
                'title' => 'Hantar Permohonan',
                'status' => 'Dihantar',
                'ulasan' => 'Permohonan diterima sistem.',
                'pelaku' => 'Ali Bin Abu',
                'peranan' => 'Pemohon',
                'negeri' => 'Perak',
                'pejabat' => null,

                'datetime' => '2025-08-21 09:15:00',
            ],
            [
                'title' => 'Semakan Dokumen',
                'status' => 'Lengkap',
                'ulasan' => 'Semua dokumen lengkap & sah.',
                'pelaku' => 'Pn. Siti Binti Omar',
                'peranan' => 'Pembantu Perikanan Daerah',
                'pejabat' => 'Baling',
                'negeri' => 'Perak',
                'datetime' => '2025-08-22 14:30:00',
            ],
            [
                'title' => 'Jadual Pemeriksaan',
                'status' => 'Dijadualkan',
                'ulasan' => 'Pemeriksaan 12 Sep 2025, 10:00 pagi.',
                'pelaku' => 'En. Ahmad Bin Ali',
                'pejabat' => 'Baling',
                'negeri' => 'Perak',
                'peranan' => 'Ketua Daerah Perikanan',
                'datetime' => '2025-08-25 08:00:00',
            ],
        ];
    }
@endphp

@if (empty($timeline))
    <div class="alert alert-light border">Tiada rekod status buat masa ini.</div>
@else
    @foreach ($timeline as $item)
        @php
            $dtRaw = $item['datetime'] ?? ($item['date_time'] ?? ($item['tarikh'] ?? ($item['created_at'] ?? null)));
            try {
                $dtLabel = $dtRaw ? \Carbon\Carbon::parse($dtRaw)->format('d M Y, h:i A') : '-';
            } catch (\Throwable $e) {
                $dtLabel = $dtRaw ?: '-';
            }
            $cid = 'statusDetails' . $loop->index; // id unik untuk collapse
        @endphp

        <div class="status-box status-box--caps rounded-3 mb-3 border">
            <!-- Header: Title (kiri) & Date (kanan) + Arrow -->
            <div class="status-box__header d-flex justify-content-between align-items-center border-bottom px-3 py-2">
                <h6 class="mb-0">
                    {{ $item['title'] ?? 'Tanpa Tajuk' }}
                    <small class="text-muted">
                        oleh {{ $item['peranan'] ?? '' }} ({{ $item['pejabat']?? '' }} , {{ $item['negeri'] }})
                    </small>
                </h6>

                <div class="d-flex align-items-center gap-3">
                    <small class="text-muted">{{ $dtLabel }}</small>
                    <button class="btn btn-sm btn-outline-secondary status-toggle collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#{{ $cid }}" aria-expanded="false" aria-controls="{{ $cid }}">
                        <i class="fa fa-chevron-right chev"></i>
                    </button>
                </div>
            </div>

            <!-- Body: sentiasa papar Status & Ulasan -->
            <div class="status-box__body p-3">
                <div class="kv-row">
                    <div class="kv-label">Status</div>
                    <div class="kv-colon">:</div>
                    <div class="kv-value">{{ $item['status'] ?? '-' }}</div>
                </div>

                <div class="kv-row">
                    <div class="kv-label">Ulasan</div>
                    <div class="kv-colon">:</div>
                    <div class="kv-value">{{ $item['ulasan'] ?? '-' }}</div>
                </div>

                <!-- Collapse: Pelaku & Peranan (default: tersembunyi) -->
                <div id="{{ $cid }}" class="collapse mt-1">
                    <div class="kv-row">
                        <div class="kv-label">Nama</div>
                        <div class="kv-colon">:</div>
                        <div class="kv-value">{{ $item['pelaku'] ?? '-' }}</div>
                    </div>

                    {{-- <div class="kv-row">
                        <div class="kv-label">Peranan</div>
                        <div class="kv-colon">:</div>
                        <div class="kv-value">{{ $item['peranan'] ?? '-' }}</div>
                    </div> --}}
                </div>
            </div>
        </div>
    @endforeach
@endif

<!-- Styles -->
<style>
    .status-box__header h6 {
        font-weight: 600;
    }

    .status-box__body .kv-row {
        display: grid;
        grid-template-columns: 180px 16px 1fr;
        /* Label · : · Value */
        gap: .5rem;
        padding: .35rem 0;
        align-items: start;
        border-bottom: 1px solid var(--bs-border-color);
    }

    .status-box__body .kv-row:last-child {
        border-bottom: 0;
    }

    /* ROTATE arrow when expanded */
    .status-toggle .chev {
        transition: transform .2s ease;
    }

    .status-toggle:not(.collapsed) .chev {
        transform: rotate(90deg);
    }

    /* >>> ALL CAPS for title, date, and ALL values <<< */
    .status-box--caps .status-box__header h6,
    .status-box--caps .status-box__header small,
    .status-box--caps .kv-value {
        text-transform: uppercase;
    }

    /* Responsif: kecilkan label di skrin kecil */
    @media (max-width: 576px) {
        .status-box__body .kv-row {
            grid-template-columns: 130px 16px 1fr;
        }
    }
</style>
