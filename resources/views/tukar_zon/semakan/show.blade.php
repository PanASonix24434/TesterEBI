@extends('layouts.app_new_ui')

@php
    $tabDefinitions = [
        ['id' => 'pemohon', 'label' => 'Pemohon'],
        ['id' => 'vesel', 'label' => 'Vesel'],
        ['id' => 'permohonan', 'label' => 'Permohonan'],
        ['id' => 'dokumen', 'label' => 'Dokumen'],
        ['id' => 'rekod-kesalahan', 'label' => 'Rekod Kesalahan'],
        ['id' => 'rekod-lpi', 'label' => 'Laporan LPI'],
        ['id' => 'laporan-kejuruteraan', 'label' => 'Laporan Kejuruteraan'],
        ['id' => 'status-permohonan', 'label' => 'Status Permohonan'],
        ['id' => 'tindakan', 'label' => 'Tindakan'],
    ];

    $currentTab = old('target_tab', $activeTab ?? '#tab-pemohon');
@endphp

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0">Semakan Permohonan</h3>
                    <small>Permohonan Tukar Zon</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    Semakan Pegawai
                </div>
                <div class="card-body">
                    @include('tukar_zon.semakan.partials.basic-info', [
                        'permohonan' => $permohonan,
                        'rayuan' => $rayuan ?? null,
                        'isRayuanFlow' => $isRayuanFlow ?? false,
                    ])

                    <div class="mb-4">
                        <ul class="nav nav-tabs nav-tabs--permohonan" id="semakanTabs" role="tablist" data-initial-target="{{ $currentTab }}">
                            @foreach ($tabDefinitions as $index => $tab)
                                @php
                                    $tabTarget = '#tab-' . $tab['id'];
                                    $isActive = $currentTab === $tabTarget;
                                @endphp
                                <li class="nav-item" role="presentation">
                                    <button
                                        type="button"
                                        class="nav-link {{ $isActive ? 'active' : '' }}"
                                        data-target="{{ $tabTarget }}"
                                        role="tab"
                                        aria-controls="tab-{{ $tab['id'] }}"
                                        aria-selected="{{ $isActive ? 'true' : 'false' }}"
                                    >
                                        {{ $tab['label'] }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content p-4 border border-top-0 rounded-bottom" id="semakanTabContent">
                            <div class="tab-pane fade {{ $currentTab === '#tab-pemohon' ? 'show active' : '' }}" id="tab-pemohon" role="tabpanel">
                                @include('tukar_zon.semakan.partials.tabs.pemohon', ['permohonan' => $permohonan])
                            </div>
                            <div class="tab-pane fade {{ $currentTab === '#tab-vesel' ? 'show active' : '' }}" id="tab-vesel" role="tabpanel">
                                @include('tukar_zon.semakan.partials.tabs.vesel', ['permohonan' => $permohonan])
                            </div>
                            <div class="tab-pane fade {{ $currentTab === '#tab-permohonan' ? 'show active' : '' }}" id="tab-permohonan" role="tabpanel">
                                @include('tukar_zon.semakan.partials.tabs.permohonan', [
                                    'permohonan' => $permohonan,
                                    'rayuan' => $rayuan ?? null,
                                    'isRayuanFlow' => $isRayuanFlow ?? false,
                                ])
                            </div>
                            <div class="tab-pane fade {{ $currentTab === '#tab-dokumen' ? 'show active' : '' }}" id="tab-dokumen" role="tabpanel">
                                @include('tukar_zon.semakan.partials.tabs.dokumen', [
                                    'permohonan' => $permohonan,
                                    'documents' => $documents,
                                    'rayuanDocuments' => $rayuanDocuments ?? collect(),
                                    'rayuan' => $rayuan ?? null,
                                    'isRayuanFlow' => $isRayuanFlow ?? false,
                                ])
                            </div>
                            <div class="tab-pane fade {{ $currentTab === '#tab-rekod-kesalahan' ? 'show active' : '' }}" id="tab-rekod-kesalahan" role="tabpanel">
                                @include('tukar_zon.semakan.partials.tabs.rekod-kesalahan')
                            </div>
                            <div class="tab-pane fade {{ $currentTab === '#tab-rekod-lpi' ? 'show active' : '' }}" id="tab-rekod-lpi" role="tabpanel">
                                @include('tukar_zon.semakan.partials.tabs.rekod-lpi')
                            </div>
                            <div class="tab-pane fade {{ $currentTab === '#tab-laporan-kejuruteraan' ? 'show active' : '' }}" id="tab-laporan-kejuruteraan" role="tabpanel">
                                @include('tukar_zon.semakan.partials.tabs.laporan-kejuruteraan')
                            </div>
                            <div class="tab-pane fade {{ $currentTab === '#tab-status-permohonan' ? 'show active' : '' }}" id="tab-status-permohonan" role="tabpanel">
                                @include('tukar_zon.semakan.partials.tabs.status-permohonan', [
                                    'permohonan' => $permohonan,
                                    'rayuan' => $rayuan ?? null,
                                    'rayuanSubmittedAt' => $rayuanSubmittedAt ?? null,
                                ])
                            </div>
                            <div class="tab-pane fade {{ $currentTab === '#tab-tindakan' ? 'show active' : '' }}" id="tab-tindakan" role="tabpanel">
                                @include('tukar_zon.semakan.partials.tabs.tindakan', [
                                    'permohonan' => $permohonan,
                                    'reviewHistory' => $reviewHistory,
                                    'rayuan' => $rayuan ?? null,
                                    'isRayuanFlow' => $isRayuanFlow ?? false,
                                ])
                            </div>
                        </div>

                        @if (session('tindakan_saved'))
                            <div class="modal fade" id="tindakanSavedModal" tabindex="-1" aria-labelledby="tindakanSavedModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="tindakanSavedModalLabel">Berjaya</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            Semakan dokumen berjaya disimpan.
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" id="btnPrevTab" class="btn btn-step btn-step-dark d-none">
                            <i class="fa fa-arrow-left me-1"></i> Kembali
                        </button>
                        <button type="button" id="btnSaveTab" class="btn btn-step btn-step-secondary d-none" disabled>
                            <i class="fa fa-save me-1"></i> Simpan
                        </button>
                        <button type="button" id="btnNextTab" class="btn btn-step btn-step-primary">
                            Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                        </button>
                        <button type="button" id="btnSubmit" class="btn btn-step btn-step-success d-none" disabled>
                            <i class="fa fa-paper-plane me-1"></i> Hantar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <style>
        .application-summary .form-label {
            font-size: 0.85rem;
            color: #64748b;
        }

        .application-summary .form-control {
            font-weight: 600;
        }

        .tab-section {
            margin-top: 2rem;
        }

        .tab-section:first-of-type {
            margin-top: 0;
        }

        .tab-section h5 {
            color: #212529;
        }

        .tab-section small {
            color: #6c757d;
        }

        .semakan-detail-container {
            margin-top: 1rem;
        }

        .nav-tabs--permohonan .nav-link {
            pointer-events: none;
        }

        .semakan-detail-container .table td {
            vertical-align: middle;
        }

        .semakan-timeline {
            position: relative;
            padding-left: 1.5rem;
            margin: 0;
            list-style: none;
        }

        .semakan-timeline::before {
            content: '';
            position: absolute;
            left: 0.4rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #e2e8f0;
        }

        .semakan-timeline li {
            position: relative;
            padding-bottom: 1.5rem;
        }

        .semakan-timeline li::before {
            content: '';
            position: absolute;
            left: -0.1rem;
            top: 0.2rem;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #0d6efd;
        }

        .semakan-timeline li:last-child {
            padding-bottom: 0;
        }

        .semakan-timeline li:last-child::before {
            background-color: #198754;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = Array.from(document.querySelectorAll('#semakanTabs button[data-target]'));
            const panes = Array.from(document.querySelectorAll('#semakanTabContent .tab-pane'));
            const prevButton = document.getElementById('btnPrevTab');
            const saveButton = document.getElementById('btnSaveTab');
            const nextButton = document.getElementById('btnNextTab');
            const submitButton = document.getElementById('btnSubmit');
            const tindakanTarget = '#tab-tindakan';

            if (tabs.length === 0) {
                return;
            }

            const activateTab = (target, { store = true } = {}) => {
                tabs.forEach((button) => {
                    const isActive = button.dataset.target === target;
                    button.classList.toggle('active', isActive);
                    button.setAttribute('aria-selected', String(isActive));
                });

                panes.forEach((pane) => {
                    const isActive = `#${pane.id}` === target;
                    pane.classList.toggle('show', isActive);
                    pane.classList.toggle('active', isActive);
                });

                if (store) {
                    fetch('{{ route('tukar_zon.semakan.set-active-tab') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ active_tab: target })
                    }).catch(err => console.error('Failed to save active tab:', err));
                }

                updateButtons();
            };

            const currentIndex = () => {
                const activeButton = tabs.find((button) => button.classList.contains('active'));
                if (!activeButton) {
                    return -1;
                }
                return tabs.indexOf(activeButton);
            };

            const updateButtons = () => {
                const index = currentIndex();
                const lastIndex = tabs.length - 1;
                const target = getTargetByIndex(index);
                const hasTindakanForm = Boolean(window.semakanTindakan?.hasForm);
                const onTindakanTab = target === tindakanTarget;

                prevButton?.classList.toggle('d-none', index <= 0);
                if (saveButton) {
                    saveButton.classList.toggle('d-none', !onTindakanTab);
                    saveButton.disabled = !onTindakanTab || !hasTindakanForm;
                }

                nextButton?.classList.toggle('d-none', index >= lastIndex);
                if (submitButton) {
                    submitButton.classList.toggle('d-none', !onTindakanTab);
                    submitButton.disabled = !onTindakanTab || !hasTindakanForm;
                }
            };
            window.semakanUpdateButtons = updateButtons;

            const getTargetByIndex = (idx) => {
                if (idx < 0 || idx >= tabs.length) {
                    return null;
                }
                return tabs[idx].dataset.target;
            };

            tabs.forEach((button) => {
                button.addEventListener('click', () => activateTab(button.dataset.target));
            });

            prevButton?.addEventListener('click', () => {
                const index = currentIndex();
                if (index > 0) {
                    activateTab(tabs[index - 1].dataset.target);
                }
            });

            saveButton?.addEventListener('click', () => {
                const index = currentIndex();
                const target = getTargetByIndex(index);
                if (target === tindakanTarget && window.semakanTindakan?.save) {
                    window.semakanTindakan.save('{{ route('tukar_zon.semakan.tindakan', $permohonan) }}');
                }
            });

            nextButton?.addEventListener('click', () => {
                const index = currentIndex();
                if (index < tabs.length - 1) {
                    activateTab(tabs[index + 1].dataset.target);
                }
            });

            submitButton?.addEventListener('click', () => {
                const index = currentIndex();
                const target = getTargetByIndex(index);
                if (target === tindakanTarget && window.semakanTindakan?.showConfirm) {
                    window.semakanTindakan.showConfirm('{{ route('tukar_zon.semakan.tindakan', $permohonan) }}');
                }
            });

            activateTab(document.querySelector('#semakanTabs button.active')?.dataset.target ?? tabs[0].dataset.target, { store: false });
        });
    </script>
@endpush

