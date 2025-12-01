@extends('layouts.app')

@push('styles')
    <style type="text/css">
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
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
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

                                    @include('app.partial.basicInfo', [])

                                    <!---->
                                    <div class="mb-3">
                                        {{-- Tabs --}}
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            {{-- 1) Maklumat Pemeriksa --}}
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" id="maklumat_pemeriksa-tab" data-bs-toggle="tab" href="#maklumat_pemeriksa"
                                                    role="tab" aria-controls="maklumat_pemeriksa" aria-selected="true">
                                                    Maklumat Pemeriksa
                                                </a>
                                            </li>

                                            {{-- 2) Maklumat Enjin --}}
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="maklumat_enjin-tab" data-bs-toggle="tab" href="#maklumat_enjin" role="tab"
                                                    aria-controls="maklumat_enjin" aria-selected="false">
                                                    Maklumat Enjin
                                                </a>
                                            </li>

                                            {{-- 3) Maklumat Vesel --}}
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="maklumat_vesel-tab" data-bs-toggle="tab" href="#maklumat_vesel" role="tab"
                                                    aria-controls="maklumat_vesel" aria-selected="false">
                                                    Maklumat Vesel
                                                </a>
                                            </li>

                                            {{-- 4) Maklumat Perakuan --}}
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="maklumat_perakuan-tab" data-bs-toggle="tab" href="#maklumat_perakuan"
                                                    role="tab" aria-controls="maklumat_perakuan" aria-selected="false">
                                                    Maklumat Perakuan
                                                </a>
                                            </li>
                                        </ul>

                                        {{-- Tab panes --}}
                                        <div class="tab-content p-4" id="myTabContent">
                                            {{-- Pane: Maklumat Pemeriksa --}}
                                            <div class="tab-pane fade show active" id="maklumat_pemeriksa" role="tabpanel"
                                                aria-labelledby="maklumat_pemeriksa-tab">
                                                <form id="form_maklumat_pemeriksa" method="POST"
                                                    action="{{ route('PP-PPV-02.PKEJ.100_INSPECTION_STORE', ['application_id' => $application->id]) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <input type="hidden" name="application_id" value="{{ $application->id }}">
                                                    @include('app.partial.borangPemeriksaan.maklumat_pemeriksa')
                                                </form>
                                            </div>

                                            {{-- Pane: Maklumat Enjin --}}
                                            <div class="tab-pane fade" id="maklumat_enjin" role="tabpanel" aria-labelledby="maklumat_enjin-tab">
                                                <form id="form_maklumat_enjin" method="POST"
                                                    action="{{ route('PP-PPV-02.PKEJ.100_INSPECTION_STORE', ['application_id' => $application->id]) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @include('app.partial.borangPemeriksaan.maklumat_enjin')
                                                </form>
                                            </div>

                                            {{-- Pane: Maklumat Vesel --}}
                                            <div class="tab-pane fade" id="maklumat_vesel" role="tabpanel" aria-labelledby="maklumat_vesel-tab">
                                                <form id="form_maklumat_vesel" method="POST"
                                                    action="{{ route('PP-PPV-02.PKEJ.100_INSPECTION_STORE', ['application_id' => $application->id]) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @include('app.partial.borangPemeriksaan.maklumat_vesel')
                                                </form>
                                            </div>

                                            {{-- Pane: Maklumat Perakuan --}}
                                            <div class="tab-pane fade" id="maklumat_perakuan" role="tabpanel" aria-labelledby="maklumat_perakuan-tab">
                                                <form id="form_maklumat_perakuan" method="POST"
                                                    action="{{ route('PP-PPV-02.PKEJ.100_INSPECTION_STORE', ['application_id' => $application->id]) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @include('app.partial.borangPemeriksaan.maklumat_perakuan')
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer bg-white">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </button>

                                            <button type="submit" id="btnSaveActive" class="btn btn-primary d-none">
                                                <i class="fa fa-save me-1"></i> Simpan
                                            </button>

                                            <button type="button" id="btnNextTab" class="btn btn-light">
                                                Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                            </button>

                                            {{-- <button id="btnSubmit" form="form_inspection_submit" class="btn btn-success d-none">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button> --}}

                                            <button id="btnSubmit" form="form_inspection_submit" class="btn btn-success d-none" disabled>
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>

                                            <script>
                                                (function() {
                                                    const chk = document.getElementById('confirmInspection');
                                                    const btn = document.getElementById('btnSubmit');

                                                    function toggle() {
                                                        btn.disabled = !chk.checked;
                                                        btn.setAttribute('aria-disabled', String(!chk.checked));
                                                    }

                                                    chk.addEventListener('change', toggle);
                                                    document.addEventListener('DOMContentLoaded', toggle);
                                                    toggle();
                                                })();
                                            </script>

                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <form id="form_inspection_submit" method="POST" class="d-none"
                    action="{{ route('PP-PPV-02.PKEJ.100_INSPECTION_STORE', ['application_id' => $application->id]) }}">
                    @csrf
                    <input type="hidden" name="inspection_tab" value="inspection_submit">
                </form>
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

                <!-- Skrip gabungan: Tab + Butang Simpan Dinamik + Restore + Mesej -->
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // ===== Controller messages =====
                        const msgSuccess = @json(Session::get('success'));
                        const msgError = @json(Session::get('error'));

                        // ===== KONFIG =====
                        const TAB_ID = 'myTab';
                        const tabContainer = document.getElementById(TAB_ID);
                        if (!tabContainer) return;

                        const btnPrev = document.getElementById('btnPrevTab'); // Kembali
                        const btnNext = document.getElementById('btnNextTab'); // Seterusnya
                        const btnSend = document.getElementById('btnSubmit'); // Hantar

                        // (Opsyenal) peta id pane -> id form (diguna sebagai fallback)
                        const TAB_FORM_MAP = {
                            pemeriksa: 'form_maklumat_pemeriksa',
                            enjin: 'form_maklumat_enjin',
                            vesel: 'form_maklumat_vesel',
                            perakuan: 'form_maklumat_perakuan',
                        };

                        // sessionStorage keys
                        const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
                        const VISITED_KEY = `tabs:${TAB_ID}:visited`;
                        const UNLOCK_KEY = `tabs:${TAB_ID}:unlocked`;

                        // ===== HELPERS =====
                        const getTarget = (el) => el.getAttribute('data-bs-target') || el.getAttribute('href');
                        const getTabs = () => Array.from(tabContainer.querySelectorAll('.nav-link'));

                        let visited = new Set(JSON.parse(sessionStorage.getItem(VISITED_KEY) || '[]'));
                        let unlocked = sessionStorage.getItem(UNLOCK_KEY) === '1';

                        function activeIndex() {
                            return getTabs().findIndex(t => t.classList.contains('active'));
                        }

                        function showIndex(i) {
                            const tabs = getTabs();
                            if (i < 0 || i >= tabs.length) return;
                            new bootstrap.Tab(tabs[i]).show();
                        }

                        function toggleHeaderClicks(lock) {
                            getTabs().forEach((t) => {
                                const isActive = t.classList.contains('active');
                                if (lock && !isActive) {
                                    t.classList.add('disabled');
                                    t.setAttribute('aria-disabled', 'true');
                                } else {
                                    t.classList.remove('disabled');
                                    t.setAttribute('aria-disabled', 'false');
                                }
                            });
                        }

                        function updateNavButtons() {
                            const tabs = getTabs();
                            const i = activeIndex();
                            const isFirst = i <= 0;
                            const isLast = i >= tabs.length - 1;

                            if (btnPrev) {
                                btnPrev.classList.toggle('d-none', isFirst);
                                btnPrev.disabled = isFirst;
                            }
                            if (btnNext) {
                                btnNext.classList.toggle('d-none', isLast);
                                btnNext.disabled = isLast;
                            }
                            if (btnSend) {
                                btnSend.classList.toggle('d-none', !isLast);
                            }

                            if (tabs.length === 1) {
                                btnPrev && btnPrev.classList.add('d-none');
                                btnNext && btnNext.classList.add('d-none');
                                btnSend && btnSend.classList.remove('d-none');
                            }
                        }

                        // === BUTANG SIMPAN DINAMIK: ikut form dalam tab aktif (tanpa bergantung pada mapping)
                        function syncSaveButtonsWithActiveTab() {
                            // 1) sembunyi SEMUA butang submit yang ada attribute form
                            const allSaveBtns = document.querySelectorAll('button[type="submit"][form]');
                            allSaveBtns.forEach(b => b.classList.add('d-none'));

                            // 2) cari pane aktif
                            const activePane = document.querySelector('.tab-pane.show.active') || document.querySelector('.tab-pane.active');
                            if (!activePane) return;

                            // 3) dapatkan id form dalam pane aktif
                            const formInPane = activePane.querySelector('form[id]');
                            const fid = formInPane?.id || TAB_FORM_MAP[activePane.id] || null;
                            if (!fid) return;

                            // 4) tunjuk butang yang form="fid"
                            const btn = document.querySelector(`button[type="submit"][form="${fid}"]`);
                            if (btn) {
                                btn.classList.remove('d-none');
                                btn.disabled = false;
                            }
                            // console.debug('[SaveBtn Sync]', { paneId: activePane.id, formId: fid, foundBtn: !!btn });
                        }

                        // Halang klik header tab bila disabled
                        tabContainer.addEventListener('click', (e) => {
                            const link = e.target.closest('.nav-link');
                            if (link && link.classList.contains('disabled')) {
                                e.preventDefault();
                                e.stopPropagation();
                            }
                        });

                        // Simpan tab aktif SEBELUM submit (kekal di tab sama bila error)
                        document.querySelectorAll('form').forEach(form => {
                            form.addEventListener('submit', () => {
                                const tabs = getTabs();
                                const idx = activeIndex();
                                const tgt = idx >= 0 ? getTarget(tabs[idx]) : null;
                                if (tgt) sessionStorage.setItem(ACTIVE_KEY, tgt);
                            }, {
                                capture: true
                            });
                        });

                        // Pulihkan tab aktif (atau default ke tab pertama)
                        (function restoreOrDefault() {
                            let restored = false;

                            // 1) dari sessionStorage
                            const saved = sessionStorage.getItem(ACTIVE_KEY);
                            if (saved) {
                                const savedTab = tabContainer.querySelector(`.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
                                if (savedTab) {
                                    new bootstrap.Tab(savedTab).show();
                                    restored = true;
                                }
                            }

                            // 2) default tab pertama
                            if (!restored) {
                                const tabs = getTabs();
                                if (tabs.length > 0) {
                                    new bootstrap.Tab(tabs[0]).show();
                                    const target0 = getTarget(tabs[0]);
                                    if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
                                }
                            }

                            // beri masa microtask untuk kelas .show.active digunakan, kemudian sync butang
                            setTimeout(syncSaveButtonsWithActiveTab, 0);
                        })();

                        // Kunci header ikut state & sync UI awal
                        toggleHeaderClicks(!unlocked);
                        updateNavButtons();

                        // Event: tab bertukar
                        tabContainer.addEventListener('shown.bs.tab', (e) => {
                            const target = getTarget(e.target);
                            if (target) {
                                sessionStorage.setItem(ACTIVE_KEY, target);
                                visited.add(target);
                                sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
                            }

                            const totalTabs = getTabs().length;
                            if (!unlocked && visited.size >= totalTabs) {
                                unlocked = true;
                                sessionStorage.setItem(UNLOCK_KEY, '1');
                                toggleHeaderClicks(false);
                            } else if (!unlocked) {
                                toggleHeaderClicks(true);
                            }

                            updateNavButtons();
                            syncSaveButtonsWithActiveTab();
                        });

                        // Prev/Next/Hantar
                        btnPrev && btnPrev.addEventListener('click', () => showIndex(activeIndex() - 1));
                        btnNext && btnNext.addEventListener('click', () => showIndex(activeIndex() + 1));
                        btnSend && btnSend.addEventListener('click', () => {
                            console.log('Hantar ditekan');
                        });

                        // Jejak perubahan DOM tabs
                        const mo = new MutationObserver(() => {
                            const saved = sessionStorage.getItem(ACTIVE_KEY);
                            const stillExists = saved && tabContainer.querySelector(
                                `.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`
                            );
                            if (!stillExists) {
                                const tabs = getTabs();
                                if (tabs.length > 0) {
                                    new bootstrap.Tab(tabs[0]).show();
                                    const target0 = getTarget(tabs[0]);
                                    if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
                                }
                            }

                            const total = getTabs().length;
                            if (visited.size < total) {
                                unlocked = false;
                                sessionStorage.removeItem(UNLOCK_KEY);
                                toggleHeaderClicks(true);
                            }

                            updateNavButtons();
                            syncSaveButtonsWithActiveTab();
                        });
                        mo.observe(tabContainer, {
                            childList: true,
                            subtree: true
                        });

                        // Papar messages selepas semua restore/sync siap
                        setTimeout(() => {
                            if (msgSuccess) alert(msgSuccess);
                            if (msgError) alert(msgError);
                        }, 0);
                    });
                </script>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const tabContainer = document.getElementById('myTab');
                        const btnSave = document.getElementById('btnSaveActive');
                        if (!tabContainer || !btnSave) return;

                        // (Opsyenal) label berbeza ikut tab
                        const LABEL_MAP = {
                            vesel: 'Simpan Maklumat Vesel',
                            enjin: 'Simpan Maklumat Enjin',
                            pelayaran: 'Simpan Peralatan Pelayaran',
                            keselamatan: 'Simpan Peralatan Keselamatan',
                            kelengkapan: 'Simpan Kelengkapan',
                            pemeriksaan: 'Simpan Butiran Pemeriksaan'
                        };
                        const labelSpan = btnSave.querySelector('.btn-label');

                        function syncUnifiedSaveButton() {
                            // Cari pane aktif
                            const pane = document.querySelector('.tab-pane.show.active') || document.querySelector('.tab-pane.active');
                            if (!pane) {
                                btnSave.classList.add('d-none');
                                btnSave.removeAttribute('form');
                                return;
                            }
                            // Cari borang dalam pane aktif
                            const form = pane.querySelector('form[id]');
                            if (form && form.id) {
                                btnSave.setAttribute('form', form.id);
                                btnSave.classList.remove('d-none');
                                if (labelSpan) labelSpan.textContent = LABEL_MAP[pane.id] || 'Simpan';
                            } else {
                                btnSave.classList.add('d-none');
                                btnSave.removeAttribute('form');
                            }
                        }

                        // Init + event bila tab bertukar
                        syncUnifiedSaveButton();
                        tabContainer.addEventListener('shown.bs.tab', syncUnifiedSaveButton);
                        // Pastikan sync selepas microtask (kelas .show/.active kadang2 set sedikit lewat)
                        setTimeout(syncUnifiedSaveButton, 0);
                    });
                </script>

                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            @endpush
