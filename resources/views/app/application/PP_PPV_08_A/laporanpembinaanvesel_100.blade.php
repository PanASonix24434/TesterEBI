@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .nav-link {
            border-bottom: none !important;
        }

        .nav.nav-tabs {
            border-bottom: none !important;
        }

        .nav-link.active {
            background-color: #ffffff !important;
        }

        .unclickable-tabs .nav-link {
            pointer-events: none;
            user-select: none;
            opacity: 0.7;
        }

        .unclickable-tabs .nav-link.active {
            pointer-events: auto;
            user-select: auto;
            opacity: 1;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <!-- Header Section -->
                <div class="row">
                    <div class="col-md">
                        <div class="mb-5">
                            <h3 class="mb-0">Laporan Pemantauan Kemajuan 100% Pembinaan Vesel</h3>
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - P(KEJ)</small>
                        </div>
                    </div>
                    <div class="col-md-6"></div>
                </div>

                @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                <!-- Laporan Card -->
                <div class="card mb-4">
                    <div class="card-header bg-primary">
                        <h4 class="mb-0 text-white">Laporan Akhir Pembinaan Vesel</h4>
                    </div>

                    <div class="card-body">
                        @php
                            $activeTab = session('activeTab', request('tab', 'pemeriksa'));
                        @endphp
                        <ul class="nav nav-tabs unclickable-tabs" id="laporanTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $activeTab === 'pemeriksa' ? 'active' : '' }}" id="pemeriksa-tab"
                                    data-bs-toggle="tab" data-bs-target="#pemeriksa" type="button" role="tab" tabindex="-1"
                                    aria-selected="{{ $activeTab === 'pemeriksa' ? 'true' : 'false' }}">Maklumat
                                    Pemeriksa</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $activeTab === 'vesel' ? 'active' : '' }}" id="vesel-tab"
                                    data-bs-toggle="tab" data-bs-target="#vesel" type="button" role="tab" tabindex="-1"
                                    aria-selected="{{ $activeTab === 'vesel' ? 'true' : 'false' }}">Maklumat Vesel</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $activeTab === 'enjin' ? 'active' : '' }}" id="enjin-tab"
                                    data-bs-toggle="tab" data-bs-target="#enjin" type="button" role="tab" tabindex="-1"
                                    aria-selected="{{ $activeTab === 'enjin' ? 'true' : 'false' }}">Maklumat Enjin</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $activeTab === 'perakuan' ? 'active' : '' }}" id="perakuan-tab"
                                    data-bs-toggle="tab" data-bs-target="#perakuan" type="button" role="tab" tabindex="-1"
                                    aria-selected="{{ $activeTab === 'perakuan' ? 'true' : 'false' }}">Perakuan</button>
                            </li>
                        </ul>

                        <form id="laporanForm" method="POST"
                            action="{{ route('special-vessel-application-new.kemajuan-100.save', $application->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="active_tab" id="activeTabInput" value="{{ $activeTab }}">
                            <div class="tab-content mt-3" id="laporanTabContent">
                                <!-- Maklumat Pemeriksa Tab -->
                                <div class="tab-pane fade {{ $activeTab === 'pemeriksa' ? 'show active' : '' }}"
                                    id="pemeriksa" role="tabpanel" aria-labelledby="pemeriksa-tab">
                                    @include('app.application.PP_PPV_08_A.partials.borangPemeriksaan.maklumat_pemeriksa113', ['laporan' => $laporan])

                                    <div class="d-flex justify-content-end gap-2 mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="submitDraft('pemeriksa')">
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="button" class="btn btn-primary" id="toVeselBtn">
                                            Seterusnya <i class="fa fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Maklumat Vesel Tab -->
                                <div class="tab-pane fade {{ $activeTab === 'vesel' ? 'show active' : '' }}" id="vesel"
                                    role="tabpanel" aria-labelledby="vesel-tab">
                                    @include('app.application.PP_PPV_08_A.partials.borangPemeriksaan.maklumat_vesel113', ['laporan' => $laporan])

                                    <div class="d-flex justify-content-end gap-2 mt-4">
                                        <button type="button" class="btn btn-outline-primary" id="toPemeriksaBtn">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="submitDraft('vesel')">
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="button" class="btn btn-primary" id="toEnjinBtn">
                                            Seterusnya <i class="fa fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Maklumat Enjin Tab -->
                                <div class="tab-pane fade {{ $activeTab === 'enjin' ? 'show active' : '' }}" id="enjin"
                                    role="tabpanel" aria-labelledby="enjin-tab">
                                    @include('app.application.PP_PPV_08_A.partials.borangPemeriksaan.maklumat_enjin113', ['laporan' => $laporan])

                                    <div class="d-flex justify-content-end gap-2 mt-4">
                                        <button type="button" class="btn btn-outline-primary" id="toVeselBackBtn">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="submitDraft('enjin')">
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="button" class="btn btn-primary" id="toPerakuanBtn">
                                            Seterusnya <i class="fa fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Perakuan Tab -->
                                <div class="tab-pane fade {{ $activeTab === 'perakuan' ? 'show active' : '' }}"
                                    id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
                                    @include('app.application.PP_PPV_08_A.partials.borangPemeriksaan.maklumat_perakuan113', ['laporan' => $laporan, 'log' => $log])

                                    @php
                                        $currentSequence = (string) ($application->sequence_no ?? '');
                                    @endphp

                                    @if($currentSequence === '143' && !empty($negativeFeedbackLog?->remarks))
                                        <div class="alert alert-warning mt-4" role="alert">
                                            <h6 class="alert-heading mb-2">Ulasan Semakan &amp; Sokongan</h6>
                                            <p class="mb-0">{{ $negativeFeedbackLog->remarks }}</p>
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-end gap-2 mt-4">
                                        <button type="button" class="btn btn-outline-primary" id="toEnjinBackBtn">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="submitDraft('perakuan')">
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="button" class="btn btn-primary" onclick="submitFinal()">
                                            <i class="fa fa-paper-plane"></i> Hantar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- File Preview Modal -->
    <div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filePreviewModalLabel">Pratonton Fail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="filePreviewModalBody"
                    style="min-height:500px; display:flex; align-items:center; justify-content:center;"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function submitDraft(activeTab) {
            const form = document.getElementById('laporanForm');
            const activeTabInput = document.getElementById('activeTabInput');

            if (activeTabInput && activeTab) {
                activeTabInput.value = activeTab;
            }

            form.action = "{{ route('special-vessel-application-new.kemajuan-100.save', $application->id) }}";
            form.submit();
        }

        function submitFinal() {
            const form = document.getElementById('laporanForm');
            const activeTabInput = document.getElementById('activeTabInput');

            if (activeTabInput) {
                activeTabInput.value = 'perakuan';
            }

            form.action = "{{ route('special-vessel-application-new.kemajuan-100.submit', $application->id) }}";
            form.submit();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const activeTabInput = document.getElementById('activeTabInput');
            const tabButtons = {
                toVeselBtn: 'vesel-tab',
                toPemeriksaBtn: 'pemeriksa-tab',
                toEnjinBtn: 'enjin-tab',
                toVeselBackBtn: 'vesel-tab',
                toPerakuanBtn: 'perakuan-tab',
                toEnjinBackBtn: 'enjin-tab',
            };

            Object.entries(tabButtons).forEach(([buttonId, targetTabId]) => {
                const button = document.getElementById(buttonId);
                const tabTrigger = document.getElementById(targetTabId);

                if (button && tabTrigger) {
                    button.addEventListener('click', function () {
                        const tab = new bootstrap.Tab(tabTrigger);
                        tab.show();

                        if (activeTabInput && tabTrigger.dataset.bsTarget) {
                            activeTabInput.value = tabTrigger.dataset.bsTarget.replace('#', '');
                        }
                    });
                }
            });

            const pevAda = document.getElementById('pev_ada');
            const pevTiada = document.getElementById('pev_tiada');
            const turboAda = document.getElementById('turbo_ada');
            const turboTiada = document.getElementById('turbo_tiada');
            const enginePevNo = document.getElementById('engine_pev_no');
            const enginePevPic = document.getElementById('engine_pev_no_pic_path');
            const turboPic = document.getElementById('engine_turbo_pic_path');

            function togglePEVNo() {
                if (enginePevNo && enginePevPic) {
                    const isPEVAvailable = pevAda && pevAda.checked;
                    enginePevNo.disabled = !isPEVAvailable;
                    enginePevPic.disabled = !isPEVAvailable;

                    if (!isPEVAvailable) {
                        enginePevNo.value = '';
                        enginePevPic.value = '';
                    }
                }

                if (turboPic) {
                    const isTurboAvailable = turboAda && turboAda.checked;
                    turboPic.disabled = !isTurboAvailable;

                    if (!isTurboAvailable) {
                        turboPic.value = '';
                    }
                }
            }

            togglePEVNo();

            [pevAda, pevTiada, turboAda, turboTiada].forEach(function (input) {
                if (input) {
                    input.addEventListener('change', togglePEVNo);
                }
            });

            const lengthInput = document.querySelector('input[name="udv_length"]');
            const widthInput = document.querySelector('input[name="udv_width"]');
            const depthInput = document.querySelector('input[name="udv_depth"]');
            const tonnageInput = document.querySelector('input[name="udv_tonnage"]');

            if (lengthInput && widthInput && depthInput && tonnageInput) {
                const calculateTonnage = () => {
                    const length = parseFloat(lengthInput.value) || 0;
                    const width = parseFloat(widthInput.value) || 0;
                    const depth = parseFloat(depthInput.value) || 0;

                    const volume = length * width * depth * 0.8;
                    const tonnage = volume / 2.83;

                    tonnageInput.value = tonnage ? tonnage.toFixed(2) : '';
                };

                [lengthInput, widthInput, depthInput].forEach((input) => {
                    input.addEventListener('input', calculateTonnage);
                });

                calculateTonnage();
            }
        });

        const filePreviewModal = document.getElementById('filePreviewModal');
        const filePreviewModalBody = document.getElementById('filePreviewModalBody');

        if (filePreviewModal) {
            filePreviewModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) {
                    return;
                }

                const url = button.getAttribute('data-url');
                const ext = (button.getAttribute('data-ext') || '').toLowerCase();
                let content = '';

                if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(ext)) {
                    content = `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
                } else if (ext === 'pdf') {
                    content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
                } else {
                    content = `<a href="${url}" target="_blank">Muat turun fail</a>`;
                }

                filePreviewModalBody.innerHTML = content;
            });

            filePreviewModal.addEventListener('hidden.bs.modal', function () {
                filePreviewModalBody.innerHTML = '';
            });
        }
    </script>
@endpush