@extends('layouts.app')

@push('styles')
    <style type="text/css">
    .nav-tabs .nav-link.disabled {
            color: var(--bs-gray-500);
            pointer-events: none;
            cursor: not-allowed;
        }

        .nav-tabs .nav-link.visited:not(.active) {
            color: var(--bs-primary);
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms ?? 'Pendaftaran Vesel & Peralatan Menangkap Ikan (PP-PPV-04-B)' }}</h3>
                            <small>{{ $moduleName->name ?? 'KCSPT Jana Surat HOB 1' }}</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Semakan Pegawai
                                </div>

                <div class="card-body">
                                    <form id="janaSuratHobForm" method="POST" action="{{ route('PP-PPV-04-B.JanaSuratHOB.store') }}">
                                        @csrf

                            @php
                                            $ppv04bHiddenId = old('ppv04b_id', $ppv04bId ?? optional($application)->id);
                                        @endphp

                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @include('app.application.PP_PPV_04_B.partial.basicInfo')

                                        <input type="hidden" name="ppv04b_id" value="{{ $ppv04bHiddenId }}">
                                        @error('ppv04b_id')
                                            <div class="alert alert-danger mt-3">{{ $message }}</div>
                                        @enderror

                                    <!---->
                                    <div class="mb-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                                                    aria-controls="pemohon" aria-selected="true">Pemohon</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                                    aria-controls="vesel" aria-selected="true">Vesel</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                                                    aria-controls="permohonan" aria-selected="true">Permohonan</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab"
                                                    aria-controls="dokumen" aria-selected="false">Dokumen</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab"
                                                    aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi"
                                                    aria-selected="false">Laporan LPI</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="laporanPemeriksaan-tab" data-bs-toggle="tab" href="#laporanPemeriksaan"
                                                    role="tab" aria-controls="laporanPemeriksaan" aria-selected="false">Laporan Pemeriksaan Vesel</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab"
                                                    aria-controls="status" aria-selected="false">Status Permohonan</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                                    aria-controls="tindakan" aria-selected="false">Tindakan</a>
                                            </li>
                                        </ul>

                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabPemohon')
                                            </div>
                                            <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabVesel')
                                            </div>
                                            <div class="tab-pane fade show" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabPermohonan')
                                            </div>
                                            <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabDokumen')
                                            </div>
                                            <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabRekodKesalahan')
                                            </div>
                                            <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabRekodLpi')
                                            </div>
                                            <div class="tab-pane fade" id="laporanPemeriksaan" role="tabpanel"
                                                aria-labelledby="laporanPemeriksaan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabLaporanPemeriksaan')
                                            </div>
                                            <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabStatusPermohonan')
                                            </div>
                                            <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-PindaTarikhHOB236', [
                                                    'pindaHob'         => $pindaHob,
                                                    'kdp'              => $kdp,
                                                    'janaSuratConfig'  => $janaSuratConfig ?? [],
                                                ])
                                            </div>

                                        </div>

                                    </div>

                                    <div class="card-footer bg-white">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </button>
                                            <button type="button" id="btnNextTab" class="btn btn-light">
                                                Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                            </button>
                                            <button type="submit" id="btnSubmit" class="btn btn-success d-none">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {

            $("input[type=text], textarea").each(function() {
                const currentVal = $(this).val();
                if (currentVal && typeof currentVal === "string") {
                    $(this).val(currentVal.toUpperCase());
                }
            });

            $(document).on('input', "input[type=text], textarea", function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ====== Controller messages ======
            const msgSuccess = @json(Session::get('success'));
            const msgError = @json(Session::get('error'));

            // ====== TAB NAV CORE ======
            const TAB_ID = 'myTab';
            const tabContainer = document.getElementById(TAB_ID);
            if (!tabContainer) return;

            const btnPrev = document.getElementById('btnPrevTab'); // Kembali
            const btnNext = document.getElementById('btnNextTab'); // Seterusnya
            const btnSend = document.getElementById('btnSubmit'); // Hantar

            // sessionStorage keys (namespaced)
            const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
            const VISITED_KEY = `tabs:${TAB_ID}:visited`;
            const UNLOCK_KEY = `tabs:${TAB_ID}:unlocked`;

            // query helpers
            const TAB_LINK_SELECTOR = '[data-bs-toggle="tab"]';
            const getTabLinks = () => tabContainer.querySelectorAll(TAB_LINK_SELECTOR);
            const getActiveIndex = () => Array.from(getTabLinks()).findIndex(link => link.classList.contains('active'));
            const safeParse = (rawValue, fallback = []) => {
                try {
                    return rawValue ? JSON.parse(rawValue) : fallback;
                } catch (error) {
                    console.warn('Tab session state reset due to parse error:', error);
                    return fallback;
                }
            };

            const normalizeIndexes = (value) => {
                if (Array.isArray(value)) return value;
                if (value && typeof value === 'object') {
                    return Object.keys(value)
                        .filter((key) => value[key])
                        .map((key) => Number(key))
                        .filter((num) => Number.isFinite(num));
                }

                return [];
            };

            const safeGetItem = (key) => {
                try {
                    return sessionStorage.getItem(key);
                } catch (error) {
                    console.warn('Unable to access sessionStorage.', error);
                    return null;
                }
            };

            const safeSetItem = (key, value) => {
                try {
                    sessionStorage.setItem(key, value);
                } catch (error) {
                    console.warn('Unable to persist sessionStorage value.', error);
                }
            };

            const getVisited = () => normalizeIndexes(safeParse(safeGetItem(VISITED_KEY)));
            const getUnlocked = () => normalizeIndexes(safeParse(safeGetItem(UNLOCK_KEY)));

            const setVisited = (indexes) => safeSetItem(VISITED_KEY, JSON.stringify(indexes));
            const setUnlocked = (indexes) => safeSetItem(UNLOCK_KEY, JSON.stringify(indexes));

            const activateTab = (index) => {
                const links = Array.from(getTabLinks());
                const targetLink = links[index];
                if (!targetLink || targetLink.classList.contains('disabled')) return;

                const nextTab = new bootstrap.Tab(targetLink);
                nextTab.show();
            };

            const preventTabClick = (event) => {
                event.preventDefault();
                event.stopPropagation();
            };

            const syncTabAccessibility = () => {
                const unlocked = getUnlocked();

                Array.from(getTabLinks()).forEach((link, index) => {
                    const isUnlocked = index === 0 || unlocked.includes(index);

                    if (isUnlocked) {
                        link.classList.remove('disabled');
                        link.removeAttribute('aria-disabled');
                        link.removeAttribute('tabindex');
                        link.removeEventListener('click', preventTabClick, true);
                    } else {
                        link.classList.add('disabled');
                        link.setAttribute('aria-disabled', 'true');
                        link.setAttribute('tabindex', '-1');
                        link.addEventListener('click', preventTabClick, true);
                    }
                });
            };

            const showToast = (message, type = 'success') => {
                if (!message) return;

                const toastId = `toast-${Math.random().toString(36).slice(2)}`;
                const toastEl = document.createElement('div');
                toastEl.className = `toast align-items-center text-bg-${type} border-0`;
                toastEl.id = toastId;
                toastEl.role = 'alert';
                toastEl.ariaLive = 'assertive';
                toastEl.ariaAtomic = 'true';

                toastEl.innerHTML = `
                    <div class="d-flex">
                        <div class="toast-body">${message}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                `;

                let container = document.getElementById('toast-container');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'toast-container';
                    container.className = 'toast-container position-fixed top-0 end-0 p-3';
                    document.body.appendChild(container);
                }

                container.appendChild(toastEl);
                const toast = new bootstrap.Toast(toastEl);
                toast.show();
            };

            if (msgSuccess) {
                showToast(msgSuccess, 'success');
            }

            if (msgError) {
                showToast(msgError, 'danger');
            }

            // Lock/unlock logic
            const unlockTab = (index) => {
                const unlocked = getUnlocked();
                if (!unlocked.includes(index)) {
                    unlocked.push(index);
                    setUnlocked(unlocked);
                }

                syncTabAccessibility();
            };

            const markVisited = (index) => {
                const visited = getVisited();
                if (!visited.includes(index)) {
                    visited.push(index);
                    setVisited(visited);
                }
            };

            const updateButtons = () => {
                const links = Array.from(getTabLinks());
                const activeIdx = getActiveIndex();

                if (!btnPrev || !btnNext || !btnSend) return;

                btnPrev.classList.toggle('d-none', activeIdx <= 0);
                btnNext.classList.toggle('d-none', activeIdx >= links.length - 1);
                btnSend.classList.toggle('d-none', activeIdx < links.length - 1);
            };

            // Persist visited/unlocked state across reloads
            const initialActive = safeGetItem(ACTIVE_KEY);
            const visited = getVisited();
            const unlocked = getUnlocked();

            syncTabAccessibility();

            if (initialActive) {
                unlockTab(Number(initialActive));
                activateTab(Number(initialActive));
            }

            getTabLinks().forEach((link, index) => {
                link.addEventListener('shown.bs.tab', function() {
                    safeSetItem(ACTIVE_KEY, index);
                    markVisited(index);
                    link.classList.add('visited');
                    unlockTab(index + 1);
                    updateButtons();
                });

                if (visited.includes(index)) {
                    link.classList.add('visited');
                }

                if (!unlocked.includes(index) && index !== 0) {
                    link.classList.add('disabled');
                }
            });

            if (btnPrev) {
                btnPrev.addEventListener('click', function() {
                    const currentIndex = getActiveIndex();
                    if (currentIndex > 0) {
                        activateTab(currentIndex - 1);
                    }
                });
            }

            if (btnNext) {
                btnNext.addEventListener('click', function() {
                    const currentIndex = getActiveIndex();
                    const links = Array.from(getTabLinks());
                    if (currentIndex < links.length - 1) {
                        unlockTab(currentIndex + 1);
                        activateTab(currentIndex + 1);
                    }
                });
            }

            updateButtons();
        });
    </script>
@endpush
