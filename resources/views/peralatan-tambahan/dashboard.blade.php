@extends('layouts.app_new_ui')

@push('styles')
    <style>
        #app-content {
            background-color: #3c2387 !important;
        }

        .corporate-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .corporate-card-header {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            border-bottom: none;
            padding: 1.75rem 2.25rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1.25rem;
        }

        .card-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: .35rem;
        }

        .card-subtitle {
            color: rgba(255, 255, 255, 0.8);
            margin: 0;
        }

        .header-meta {
            text-align: right;
        }

        .search-box {
            width: 260px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            padding: .55rem 1rem;
            border-radius: 999px;
            outline: none;
        }

        .search-box::placeholder {
            color: rgba(255, 255, 255, 0.8);
        }

        .access-badges {
            margin-bottom: .75rem;
        }

        .badge-access {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 600;
            padding: .4rem .85rem;
            margin-left: .35rem;
        }

        .badge-role {
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 999px;
            font-size: .7rem;
            font-weight: 600;
            padding: .35rem .7rem;
            margin-right: .35rem;
        }

        .corporate-table thead tr {
            background: #f1f5f9;
        }

        .corporate-table th {
            text-transform: uppercase;
            letter-spacing: .06em;
            font-size: .72rem;
            color: #475569;
            border-bottom: none !important;
        }

        .corporate-table td {
            vertical-align: middle;
            padding: 1.25rem 1.5rem;
            border-color: #e2e8f0 !important;
        }

        .corporate-table tbody tr:hover {
            background: #f8fafc;
        }

        .btn-action {
            background-color: #1d4ed8;
            color: #fff;
            border: none;
            border-radius: 999px;
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-action:hover {
            background-color: #1e40af;
            color: #fff;
        }

        .empty-state {
            padding: 3rem 2rem;
        }

        @media (max-width: 992px) {
            .corporate-card-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-meta {
                width: 100%;
                text-align: left;
            }

            .search-box {
                width: 100%;
                max-width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $hasActions = count($actions ?? []) > 0;
    @endphp
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="corporate-card">
                            <div class="corporate-card-header">
                                <div>
                                    <h2 class="card-title">Senarai Tindakan Modul - Permohonan Lesen Peralatan Tambahan</h2>
                                    <p class="card-subtitle">Pilih tindakan mengikut kebenaran akaun anda.</p>
                                </div>
                                <div class="header-meta">
                                    <div class="access-badges">
                                        @if(!empty($accessLabels))
                                            @foreach($accessLabels as $label)
                                                <span class="badge-access">{{ $label }}</span>
                                            @endforeach
                                        @else
                                            <span class="badge bg-warning text-dark">Tiada peranan ditemui</span>
                                        @endif
                                    </div>
                                    @if($hasActions)
                                        <input type="search" class="search-box" placeholder="Cari tindakan..." id="searchInput">
                                    @endif
                                </div>
                            </div>
                            <div class="card-body p-0">
                                @if(session('error'))
                                    <div class="alert alert-danger m-3 mb-0">{{ session('error') }}</div>
                                @endif

                                @if(!$hasActions)
                                    <div class="empty-state text-center text-muted">
                                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                                        <p class="mb-1 fw-semibold">Tiada tindakan tersedia buat masa ini.</p>
                                        <p class="mb-0">Sila hubungi pentadbir sistem untuk mengaktifkan akses yang berkaitan.</p>
                                    </div>
                                @else
                                    <div class="table-responsive">
                                        <table class="corporate-table w-100" id="peralatan-dashboard">
                                            <thead>
                                                <tr>
                                                    <th style="width: 80px;">Bil</th>
                                                    <th>Nama Tindakan</th>
                                                    <th class="text-center" style="width: 120px;">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($actions as $index => $action)
                                                    @php
                                                        $searchText = trim(($action['label'] ?? '') . ' ' . ($action['description'] ?? '') . ' ' . implode(' ', $action['access_labels'] ?? []));
                                                    @endphp
                                                    <tr data-search="{{ $searchText }}">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>
                                                            <div class="fw-semibold mb-1">{{ $action['label'] ?? '-' }}</div>
                                                            @if(!empty($action['description']))
                                                                <div class="text-muted small">{{ $action['description'] }}</div>
                                                            @endif
                                                            @if(!empty($action['visible_labels']))
                                                                <div class="mt-2">
                                                                    @foreach($action['visible_labels'] as $label)
                                                                        <span class="badge-role">{{ $label }}</span>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if(!empty($action['route']))
                                                                <a href="{{ $action['route'] }}" class="btn btn-action btn-sm" title="Buka modul">
                                                                    <i class="fas fa-external-link-alt"></i>
                                                                </a>
                                                            @else
                                                                <span class="text-muted small">Tidak tersedia</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <tr id="noResultsRow" class="d-none">
                                                    <td colspan="3" class="text-center text-muted py-4">Tiada tindakan ditemui.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if($hasActions)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('searchInput');
                const rows = Array.from(document.querySelectorAll('#peralatan-dashboard tbody tr[data-search]'));
                const noResultsRow = document.getElementById('noResultsRow');

                if (!searchInput) {
                    return;
                }

                const filterRows = () => {
                    const term = searchInput.value.trim().toLowerCase();
                    let visible = 0;

                    rows.forEach(row => {
                        const haystack = (row.getAttribute('data-search') || '').toLowerCase();
                        if (!term || haystack.includes(term)) {
                            row.style.display = '';
                            visible++;
                        } else {
                            row.style.display = 'none';
                        }
                    });

                    if (noResultsRow) {
                        if (visible === 0) {
                            noResultsRow.classList.remove('d-none');
                        } else {
                            noResultsRow.classList.add('d-none');
                        }
                    }
                };

                filterRows();
                ['input', 'keyup', 'search'].forEach(evt => searchInput.addEventListener(evt, filterRows));
            });
        </script>
    @endif
@endpush

