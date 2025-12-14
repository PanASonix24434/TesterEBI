@php
    $timeline = collect($statusTimeline ?? [])
        ->map(function ($item) {
            $title = (string) data_get($item, 'title', '');
            $status = (string) data_get($item, 'status', '');
            $ulasan = data_get($item, 'ulasan');
            $peranan = (string) data_get($item, 'peranan', '');
            $pelaku = (string) data_get($item, 'pelaku', '');
            $datetime = data_get($item, 'datetime') ?? data_get($item, 'happened_at');

            if ($datetime instanceof \DateTimeInterface) {
                $datetime = $datetime->format('Y-m-d H:i:s');
            } elseif (! $datetime) {
                $datetime = now()->toDateTimeString();
            }

            return [
                'title' => $title,
                'title_lc' => strtolower($title),
                'status' => $status,
                'status_lc' => strtolower($status),
                'ulasan' => $ulasan,
                'peranan' => $peranan,
                'role_lc' => strtolower($peranan),
                'pelaku' => $pelaku,
                'datetime' => $datetime,
            ];
        })
        ->sortBy('datetime')
        ->values();

    $findMatch = function (array $rules) use ($timeline) {
        foreach ($rules as $rule) {
            $titleContains = isset($rule['title_contains']) ? strtolower($rule['title_contains']) : null;
            $roleContains = isset($rule['role_contains']) ? strtolower($rule['role_contains']) : null;

            $match = $timeline->first(function ($entry) use ($titleContains, $roleContains) {
                $titleMatch = $titleContains === null || str_contains($entry['title_lc'], $titleContains);
                $roleMatch = $roleContains === null || str_contains($entry['role_lc'], $roleContains);

                return $titleMatch && $roleMatch;
            });

            if ($match) {
                return $match;
            }
        }

        return null;
    };

    $rayuan = $rayuan ?? null;

    $stageDefinitions = [
        [
            'label' => 'Permohonan Dihantar',
            'status_label' => 'Permohonan Dihantar',
            'matches' => [
                ['title_contains' => 'permohonan dihantar', 'role_contains' => 'pemohon'],
                ['title_contains' => 'hantar permohonan', 'role_contains' => 'pemohon'],
            ],
            'actor_fallback' => $permohonan->pemohon_nama ?? 'Pemohon',
            'fallback' => function ($timeline, $permohonan) {
                return [
                    'status' => 'Permohonan Dihantar',
                    'ulasan' => $permohonan->reasons ?? '-',
                    'pelaku' => $permohonan->pemohon_nama ?? 'Pemohon',
                    'datetime' => optional($permohonan->submitted_at ?? $permohonan->created_at)->toDateTimeString() ?? now()->toDateTimeString(),
                ];
            },
        ],
        [
            'label' => 'Permohonan Diterima',
            'status_label' => 'Permohonan Diterima',
            'matches' => [
                ['title_contains' => 'semakan dokumen', 'role_contains' => 'fa(d)'],
            ],
            'fallback_matches' => [
                ['title_contains' => 'serahan kepada kdp', 'role_contains' => 'fa(d)'],
            ],
        ],
        [
            'label' => 'Semakan Dokumen - Daerah',
            'status_label' => 'Semakan Dokumen - Daerah',
            'matches' => [
                ['title_contains' => 'semakan dokumen', 'role_contains' => 'kdp'],
            ],
        ],
        [
            'label' => 'Pemeriksaan Vesel - Daerah',
            'status_label' => 'Pemeriksaan Vesel - Daerah',
            'matches' => [
                ['title_contains' => 'pemeriksaan dijadualkan', 'role_contains' => 'kdp'],
                ['title_contains' => 'pemeriksaan semula', 'role_contains' => 'kdp'],
            ],
        ],
        [
            'label' => 'Pemeriksaan Selesai',
            'status_label' => 'Pemeriksaan Selesai',
            'matches' => [
                ['title_contains' => 'pemeriksaan selesai', 'role_contains' => 'fa(d)'],
            ],
        ],
        [
            'label' => 'Semakan Sokongan - PPW',
            'status_label' => 'Semakan Sokongan - PPW',
            'matches' => [
                ['title_contains' => 'keputusan ppw', 'role_contains' => 'ppw'],
            ],
            'fallback_matches' => [
                ['title_contains' => 'rujukan kepada ppw', 'role_contains' => 'kdp'],
            ],
            'actor_fallback' => 'Pegawai KDP',
        ],
        [
            'label' => 'Semakan Sokongan - FA(N)',
            'status_label' => 'Semakan Sokongan - FA(N)',
            'matches' => [
                ['title_contains' => 'keputusan fa(n)', 'role_contains' => 'fa(n)'],
            ],
            'fallback_matches' => [
                ['title_contains' => 'rujukan kepada fa(n)', 'role_contains' => 'kdp'],
            ],
            'actor_fallback' => 'Pegawai KDP',
        ],
        [
            'label' => 'Semakan Sokongan - KCSPT(N)',
            'status_label' => 'Semakan Sokongan - KCSPT(N)',
            'matches' => [
                ['title_contains' => 'keputusan kcspt', 'role_contains' => 'kcspt'],
            ],
            'fallback_matches' => [
                ['title_contains' => 'rujukan kepada kcspt', 'role_contains' => 'ppw'],
                ['title_contains' => 'rujukan kepada kcspt', 'role_contains' => 'fa(n)'],
            ],
            'actor_fallback' => 'Pegawai Sokongan',
        ],
        [
            'label' => 'Semakan Sokongan - PPN/JPLS',
            'status_label' => 'Semakan Sokongan - PPN/JPLS',
            'matches' => [
                ['title_contains' => 'keputusan ppn/jpls', 'role_contains' => 'ppn/jpls'],
            ],
            'fallback_matches' => [
                ['title_contains' => 'rujukan kepada ppn/jpls', 'role_contains' => 'kcspt'],
            ],
            'actor_fallback' => 'Pegawai Sokongan',
        ],
        [
            'label' => 'Semakan Sokongan - PPL/PPLD/PPT',
            'status_label' => 'Semakan Sokongan - PPL/PPLD/PPT',
            'matches' => [
                ['title_contains' => 'keputusan ppl', 'role_contains' => 'ppl'],
                ['title_contains' => 'makluman ppl', 'role_contains' => 'ppl'],
            ],
            'fallback_matches' => [
                ['title_contains' => 'rujukan kepada ppl', 'role_contains' => 'ppn/jpls'],
            ],
            'actor_fallback' => 'Pegawai Sokongan',
        ],
        [
            'label' => 'Semakan Sokongan - KCL/KCLD/KCT',
            'status_label' => 'Semakan Sokongan - KCL/KCLD/KCT',
            'matches' => [
                ['title_contains' => 'keputusan kcl', 'role_contains' => 'kcl'],
            ],
            'fallback_matches' => [
                ['title_contains' => 'rujukan kepada kcl', 'role_contains' => 'ppl'],
            ],
            'actor_fallback' => 'Pegawai Sokongan',
        ],
        [
            'label' => 'Semakan Keputusan - PK(SPT)',
            'status_label' => 'Semakan Keputusan - PK(SPT)',
            'matches' => [
                ['title_contains' => 'keputusan pk(spt)', 'role_contains' => 'pk(spt)'],
            ],
            'fallback_matches' => [
                ['title_contains' => 'rujukan kepada pk(spt)', 'role_contains' => 'kcl'],
            ],
            'actor_fallback' => 'Pegawai Sokongan',
        ],
        [
            'label' => 'Permohonan Diluluskan',
            'status_label' => 'Permohonan Diluluskan',
            'matches' => [
                ['title_contains' => 'permohonan diluluskan', 'role_contains' => 'pk(spt)'],
            ],
        ],
        [
            'label' => 'Permohonan Tidak Diluluskan',
            'status_label' => 'Permohonan Tidak Diluluskan',
            'matches' => [
                ['title_contains' => 'permohonan tidak diluluskan', 'role_contains' => 'pk(spt)'],
            ],
        ],
        [
            'label' => 'Permohonan Tidak Disokong',
            'status_label' => 'Permohonan Tidak Disokong',
            'matches' => [
                ['title_contains' => 'permohonan tidak disokong', 'role_contains' => 'ppw'],
                ['title_contains' => 'permohonan tidak disokong', 'role_contains' => 'fa(n)'],
                ['title_contains' => 'permohonan tidak disokong', 'role_contains' => 'ppn/jpls'],
                ['title_contains' => 'permohonan tidak disokong', 'role_contains' => 'kcl'],
            ],
        ],
    ];

    if ($rayuan && in_array($rayuan->status, ['Submitted', 'In Review'], true)) {
        $stageDefinitions[] = [
            'label' => 'Rayuan Dihantar',
            'status_label' => 'Rayuan Dihantar',
            'matches' => [
                ['title_contains' => 'rayuan pemohon', 'role_contains' => 'pemohon'],
            ],
            'actor_fallback' => $permohonan->pemohon_nama ?? 'Pemohon',
            'fallback' => function ($timeline, $application) use ($rayuan) {
                $timestamp = $rayuan->submitted_at ?? $rayuan->created_at;
                $datetime = $timestamp instanceof \DateTimeInterface
                    ? $timestamp->format('Y-m-d H:i:s')
                    : now()->toDateTimeString();

                return [
                    'status' => 'Rayuan Dihantar',
                    'ulasan' => $rayuan->justification ?? '-',
                    'pelaku' => $application->pemohon_nama ?? 'Pemohon',
                    'datetime' => $datetime,
                ];
            },
        ];

        $stageDefinitions[] = [
            'label' => 'Rayuan Diterima',
            'status_label' => 'Rayuan Diterima',
            'matches' => [
                ['title_contains' => 'rayuan pemohon', 'role_contains' => 'pemohon'],
            ],
            'actor_fallback' => 'Sistem',
            'fallback' => function ($timeline) use ($rayuan) {
                $timestamp = $rayuan->submitted_at ?? $rayuan->created_at;
                $datetime = $timestamp instanceof \DateTimeInterface
                    ? $timestamp->format('Y-m-d H:i:s')
                    : now()->toDateTimeString();

                return [
                    'status' => 'Rayuan Diterima',
                    'ulasan' => $rayuan->justification ?? '-',
                    'pelaku' => 'Sistem',
                    'datetime' => $datetime,
                ];
            },
        ];
    }

    $groupedTimeline = collect();

    foreach ($stageDefinitions as $stage) {
        $matches = $stage['matches'] ?? [];
        $fallbackMatches = $stage['fallback_matches'] ?? [];

        $entry = $matches ? $findMatch($matches) : null;

        if (! $entry && $fallbackMatches) {
            $entry = $findMatch($fallbackMatches);
        }

        if (! $entry && isset($stage['fallback']) && is_callable($stage['fallback'])) {
            $entry = $stage['fallback']($timeline, $permohonan);
        }

        if (! $entry) {
            continue;
        }

        $actorName = trim(data_get($entry, 'pelaku', '')) ?: data_get($stage, 'actor_fallback', '-');
        $datetime = data_get($entry, 'datetime') ?? now()->toDateTimeString();

        $groupedTimeline->push([
            'title' => $stage['label'],
            'status' => data_get($stage, 'status_label', data_get($entry, 'status', $stage['label'])),
            'ulasan' => data_get($entry, 'ulasan', '-') ?: '-',
            'actor_caption' => 'Oleh ' . ($actorName ?: '-'),
            'actor_name' => $actorName ?: '-',
            'datetime' => $datetime,
        ]);
    }

    $groupedTimeline = $groupedTimeline->values();
@endphp

<div class="tab-section">
    <div class="w-100 d-flex justify-content-between align-items-start">
        <div>
            <h5 class="fw-bold mb-0">Status Permohonan</h5>
            <small class="text-muted">Perjalanan status permohonan</small>
        </div>

        <div class="no-print">
            <button type="button" class="btn btn-primary" id="btnPrintStatusPermohonan" data-print-target="statusPermohonanSection">
                <i class="fa fa-print me-1"></i> Cetak
            </button>
        </div>
    </div>
    <hr class="mt-2">

    <div id="statusPermohonanSection">
        @forelse ($groupedTimeline as $index => $item)
            @php
                $cid = 'collapse-status-' . $index;
                $dt = \Illuminate\Support\Carbon::parse($item['datetime']);
                $dtLabel = $dt->format('d M Y, h:i A');
            @endphp
            <div class="status-box status-box--caps rounded-3 mb-3 border">
                <div class="status-box__header border-bottom px-3 py-2">
                    <div class="status-box__title d-flex align-items-center flex-wrap gap-2">
                        <h6 class="mb-0">{{ $item['title'] }}</h6>
                        <small class="status-meta text-muted">{{ $item['actor_caption'] ?? '' }}</small>
                    </div>
                    <div class="status-box__controls d-flex align-items-center gap-3 no-print">
                        <small class="text-muted">{{ $dtLabel }}</small>
                        <button class="btn btn-sm btn-outline-secondary status-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $cid }}" aria-expanded="false" aria-controls="{{ $cid }}">
                            <i class="fa fa-chevron-right chev"></i>
                        </button>
                    </div>
                </div>
                <div id="{{ $cid }}" class="collapse">
                    <div class="status-box__body p-3 border-top">
                        <div class="kv-row">
                            <div class="kv-label">Status</div>
                            <div class="kv-colon">:</div>
                            <div class="kv-value">{{ $item['status'] ?? '' }}</div>
                        </div>
                        <div class="kv-row">
                            <div class="kv-label">Ulasan</div>
                            <div class="kv-colon">:</div>
                            <div class="kv-value">{{ $item['ulasan'] ?? '-' }}</div>
                        </div>
                        <div class="kv-row">
                            <div class="kv-label">Nama</div>
                            <div class="kv-colon">:</div>
                            <div class="kv-value">{{ $item['actor_name'] ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                Tiada status untuk dipaparkan buat masa ini.
            </div>
        @endforelse
    </div>
</div>

@push('styles')
    <style>
        .status-box__header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .status-box__title h6 {
            font-weight: 600;
        }

        .status-meta {
            font-size: 0.85rem;
            font-weight: 400;
        }

        .status-box__body .kv-row {
            display: grid;
            grid-template-columns: 180px 16px 1fr;
            gap: .5rem;
            padding: .35rem 0;
            align-items: start;
            border-bottom: 1px solid var(--bs-border-color);
        }

        .status-toggle .chev {
            transition: transform .2s ease;
        }

        .status-toggle[aria-expanded="true"] .chev {
            transform: rotate(90deg);
        }

        .status-box--caps .status-box__header h6,
        .status-box--caps .status-meta,
        .status-box--caps .kv-value {
            text-transform: uppercase;
        }

        @media (max-width: 576px) {
            .status-box__body .kv-row {
                grid-template-columns: 130px 16px 1fr;
            }

            .status-box__header {
                align-items: flex-start;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 20mm;
            }

            body {
                background: #fff;
                color: #000;
            }

            header,
            .app-menu-wrapper,
            .no-print,
            #semakanTabs,
            #semakanTabContent > .tab-pane:not(#tab-status-permohonan),
            .card-header,
            .card-footer {
                display: none !important;
            }

            #page-content,
            #page-content .container-fluid,
            #tab-status-permohonan,
            #statusPermohonanSection {
                display: block !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            #statusPermohonanSection .status-toggle {
                display: none !important;
            }

            #statusPermohonanSection .collapse {
                display: block !important;
                visibility: visible !important;
                height: auto !important;
            }
        }
    </style>
@endpush

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var printButton = document.getElementById('btnPrintStatusPermohonan');
                if (! printButton) {
                    return;
                }

                printButton.addEventListener('click', function () {
                    window.print();
                });

                document.querySelectorAll('.status-toggle').forEach(function (button) {
                    var targetSelector = button.getAttribute('data-bs-target');
                    if (! targetSelector) {
                        return;
                    }

                    var target = document.querySelector(targetSelector);
                    if (! target) {
                        return;
                    }

                    target.addEventListener('shown.bs.collapse', function () {
                        button.setAttribute('aria-expanded', 'true');
                    });

                    target.addEventListener('hidden.bs.collapse', function () {
                        button.setAttribute('aria-expanded', 'false');
                    });
                });
            });
        </script>
    @endpush
@endonce
