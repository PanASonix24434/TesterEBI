<!-- Status Permohonan (Zon C) -->
<div class="w-100 d-flex justify-content-between align-items-start">
    <div>
        <h5 class="fw-bold mb-0">Status Permohonan</h5>
        <small class="text-muted">
            Perjalanan status permohonan dari mula dihantar sehingga keputusan dibuat
        </small>
    </div>

    <div class="no-print">
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fa fa-print me-1"></i> Cetak
        </button>
    </div>
</div>
<hr class="mt-2">

@if(isset($logs) && $logs->count())
    @foreach($logs as $log)
        @php
            // === Sama konsep dengan Zon A/B ===
            $statusFlag  = null;
            $statusLabel = null;
            $statusValue = null;

            if (!is_null($log->review_flag ?? null)) {
                $statusFlag  = $log->review_flag;
                $statusLabel = 'Semakan';
                $statusValue = $statusFlag == 1 ? 'Lengkap' : 'Tidak Lengkap';
            } elseif (!is_null($log->confirmation_flag ?? null)) {
                $statusFlag  = $log->confirmation_flag;
                $statusLabel = 'Pengesahan';
                $statusValue = $statusFlag == 1 ? 'Sah' : ($statusFlag == -1 ? 'Tidak Sah' : 'Tidak Lengkap');
            } elseif (!is_null($log->support_flag ?? null)) {
                $statusFlag  = $log->support_flag;
                $statusLabel = 'Sokongan';
                $statusValue = $statusFlag == 1 ? 'Sokong' : 'Tidak Sokong';
            } elseif (!is_null($log->decision_flag ?? null)) {
                $statusFlag  = $log->decision_flag;
                $statusLabel = 'Keputusan';
                $statusValue = $statusFlag == 1 ? 'Lulus' : 'Tidak Lulus'; // <- ikut Zon A/B
            } elseif (!is_null($log->sequence_no ?? null)) {
                // fallback bila tiada flag lain
                $statusLabel = 'Sequence';
                $statusValue = $log->sequence_no;
            }

            // kelas badge (hijau/merah/kelabu)
            if ($statusLabel) {
                $statusClass = ($statusFlag == 1 || $statusFlag > 0) ? 'bg-success' : 'bg-danger';
            } else {
                $statusClass = 'bg-secondary';
            }

            // format tarikh
            $dtLabel = $log->created_at
                ? $log->created_at->format('d/m/Y H:i')
                : '-';

            // id unik untuk collapse
            $cid = 'statusDetails' . $loop->index;
        @endphp

        <div class="status-box status-box--caps rounded-3 mb-3 border">
            <!-- Header -->
            <div class="status-box__header d-flex justify-content-between align-items-center border-bottom px-3 py-2">
                <h6 class="mb-0">
                    {{ $log->applicationStatus->name ?? 'Status Tidak Diketahui' }}
                    <small class="text-muted d-block">
                        oleh {{ $log->creator->name ?? '-' }}
                    </small>
                </h6>

                <div class="d-flex align-items-center gap-3">
                    <small class="text-muted">{{ $dtLabel }}</small>
                    <button class="btn btn-sm btn-outline-secondary status-toggle collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $cid }}"
                            aria-expanded="false"
                            aria-controls="{{ $cid }}">
                        <i class="fa fa-chevron-right chev"></i>
                    </button>
                </div>
            </div>

            <!-- Body -->
            <div class="status-box__body p-3">
                <div class="kv-row">
                    <div class="kv-label">Status</div>
                    <div class="kv-colon">:</div>
                    <div class="kv-value">
                        @if($statusLabel)
                            <span class="badge {{ $statusClass }}">
                                {{ $statusLabel }}: {{ $statusValue }}
                            </span>
                        @else
                            <span class="badge bg-secondary">-</span>
                        @endif
                    </div>
                </div>

                <div class="kv-row">
                    <div class="kv-label">Ulasan</div>
                    <div class="kv-colon">:</div>
                    <div class="kv-value">{{ $log->remarks ?? '-' }}</div>
                </div>

                <div id="{{ $cid }}" class="collapse mt-1">
                    <div class="kv-row">
                        <div class="kv-label">Nama Pegawai</div>
                        <div class="kv-colon">:</div>
                        <div class="kv-value">{{ $log->creator->name ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@else
    <div class="alert alert-light border">
        <i class="fa fa-info-circle me-2"></i> Tiada log permohonan ditemui.
    </div>
@endif

<style>
    .status-box__header h6 {
        font-weight: 600;
    }

    .status-box__body .kv-row {
        display: grid;
        grid-template-columns: 180px 16px 1fr;
        gap: .5rem;
        padding: .35rem 0;
        align-items: start;
        border-bottom: 1px solid var(--bs-border-color);
    }

    .status-box__body .kv-row:last-child {
        border-bottom: 0;
    }

    .status-toggle .chev {
        transition: transform .2s ease;
    }
    .status-toggle:not(.collapsed) .chev {
        transform: rotate(90deg);
    }

    .status-box--caps .status-box__header h6,
    .status-box--caps .status-box__header small,
    .status-box--caps .kv-value {
        text-transform: uppercase;
    }

    @media (max-width: 576px) {
        .status-box__body .kv-row {
            grid-template-columns: 130px 16px 1fr;
        }
    }
</style>



{{-- <!-- Status Permohonan (Boxes + collapsible, ALL CAPS) -->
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
    $timeline = $timeline ?? null;

    if ((is_null($timeline) || empty($timeline)) && isset($logs) && $logs->count()) {
        $timeline = [];

        foreach ($logs as $log) {
            $statusFlag = null;
            $statusLabel = null;
            $statusValue = null;

            if (!is_null($log->review_flag)) {
                $statusFlag = $log->review_flag;
                $statusLabel = 'Semakan';
                $statusValue = $statusFlag == 1 ? 'Lengkap' : 'Tidak Lengkap';
            } elseif (!is_null($log->confirmation_flag)) {
                $statusFlag = $log->confirmation_flag;
                $statusLabel = 'Pengesahan';
                $statusValue = $statusFlag == 1 ? 'Sah' : 'Tidak Sah';
            } elseif (!is_null($log->support_flag)) {
                $statusFlag = $log->support_flag;
                $statusLabel = 'Sokongan';
                $statusValue = $statusFlag == 1 ? 'Sokong' : 'Tidak Sokong';
            } elseif (!is_null($log->decision_flag)) {
                $statusFlag = $log->decision_flag;
                $statusLabel = 'Keputusan';
                $statusValue = $statusFlag == 1 ? 'Sah' : 'Tidak Sah';
            }

            $timeline[] = [
                'title' => $log->applicationStatus->name ?? 'Tanpa Tajuk',
                'status' => $statusLabel ? sprintf('%s: %s', $statusLabel, $statusValue) : '-',
                'status_class' => $statusLabel ? ($statusFlag == 1 ? 'bg-success' : 'bg-danger') : 'bg-secondary',
                'ulasan' => $log->remarks ?? '-',
                'pelaku' => $log->creator->name ?? null,
                'peranan' => null,
                'pejabat' => null,
                'negeri' => null,
                'datetime' => optional($log->created_at)->toDateTimeString(),
            ];
        }
    }

    $timeline = $timeline ?? [];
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
                    @php
                        $metaPieces = array_filter([
                            $item['peranan'] ?? null,
                            $item['pejabat'] ?? null,
                            $item['negeri'] ?? null,
                        ]);
                    @endphp
                    <small class="text-muted">
                        @if (!empty($item['pelaku']))
                            oleh {{ $item['pelaku'] }}
                        @endif
                        @if (!empty($metaPieces))
                            ({{ implode(' · ', $metaPieces) }})
                        @endif
                        @if (empty($item['pelaku']) && empty($metaPieces))
                            -
                        @endif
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
                    <div class="kv-value">
                        @if (!empty($item['status_class']))
                            <span class="badge {{ $item['status_class'] }}">{{ $item['status'] ?? '-' }}</span>
                        @else
                            {{ $item['status'] ?? '-' }}
                        @endif
                    </div>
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
                    </div> --}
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
</style> --}}


