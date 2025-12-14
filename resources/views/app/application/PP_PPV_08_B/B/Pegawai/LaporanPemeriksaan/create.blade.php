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
                            {{-- {{-- <small>{{ $moduleName->name }} - {{ $roleName }}</small> --}}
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
                                   Tindakan: Laporan Pemeriksaan Vesel
                                </div>

                                <div class="card-body">
                                     @include('app.application.PP_PPV_04_B.partial.basicInfo')

                                    @if (session('success'))
                                        <div class="alert alert-success">{{ session('success') }}</div>
                                    @endif
                                    @if (session('error'))
                                        <div class="alert alert-danger">{{ session('error') }}</div>
                                    @endif
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0 ps-3">
                                                @foreach ($errors->all() as $message)
                                                    <li>{{ $message }}</li>
                                                @endforeach

                                            </ul>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link  " id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                                    aria-controls="vesel" aria-selected="true">Maklumat Vesel</a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link" id="enjin-tab" data-bs-toggle="tab" href="#enjin" role="tab"
                                                    aria-controls="enjin" aria-selected="true">Maklumat Enjin</a>
                                            </li>

                                        </ul>

                                        <div class="tab-content p-4" id="myTabContent">

                                            <div class="tab-pane fade    " id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                                <form
                                                    action="{{ route('PP-PPV-04-B.LaporanPemeriksaan.store1') }}"
                                                    method="POST"
                                                    id="form_maklumat_vesel"
                                                    enctype="multipart/form-data"
                                                >
                                                    @csrf
                                                    <input
                                                        type="hidden"
                                                        name="ppv04b_id"
                                                        value="{{ old('ppv04b_id', optional($application)->id) }}"
                                                    >
                                                    <input type="hidden" name="submit_action" value="save">
                                                    @include('app.application.PP_PPV_04_B.partial.borangPemeriksaan.maklumat_vesel')
                                                </form>
                                            </div>

                                            <div class="tab-pane fade" id="enjin" role="tabpanel" aria-labelledby="enjin-tab">
                                                <form
                                                    action="{{ route('PP-PPV-04-B.LaporanPemeriksaan.store2') }}"
                                                    method="POST"
                                                    id="form-maklumat_enjin"
                                                    enctype="multipart/form-data"
                                                >
                                                    @csrf
                                                    <input
                                                        type="hidden"
                                                        name="ppv04b_id"
                                                        value="{{ old('ppv04b_id', optional($application)->id) }}"
                                                    >
                                                    <input type="hidden" name="submit_action" value="save">
                                                    @include('app.application.PP_PPV_04_B.partial.borangPemeriksaan.maklumat_enjin')
                                                </form>
                                            </div>

                                                </div>

                                    </div>

                                    <div class="card-footer bg-white">
                                        <div class="d-flex justify-content-end gap-2 flex-wrap">
                                            <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </button>

                                            <button type="submit" id="btnSaveActive" class="btn btn-primary d-none">
                                                <i class="fa fa-save me-1"></i> <span class="btn-label">Simpan</span>
                                            </button>

                                            <button type="button" id="btnNextTab" class="btn btn-light">
                                                Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                            </button>

                                            <button type="button" id="btnSubmit" class="btn btn-success d-none">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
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
                        const serverActiveTab = @json(session('active_tab'));

                        // (Opsyenal) peta id pane -> id form (diguna sebagai fallback)
                        const TAB_FORM_MAP = {
                            vesel: 'form_maklumat_vesel',
                            enjin: 'form-maklumat_enjin',
                            pelayaran: 'form_peralatan_pelayaran',
                            keselamatan: 'form_peralatan_keselamatan',
                            kelengkapan: 'form_kelengkapan',
                            pemeriksaan: 'form_butiran_pemeriksaan',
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

                            // 1b) dari server (flash / old input)
                            if (!restored && serverActiveTab) {
                                const serverTarget = `#${serverActiveTab}`;
                                const serverTab = tabContainer.querySelector(`.nav-link[href="${serverTarget}"], .nav-link[data-bs-target="${serverTarget}"]`);
                                if (serverTab) {
                                    new bootstrap.Tab(serverTab).show();
                                    sessionStorage.setItem(ACTIVE_KEY, serverTarget);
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

                        btnSend && btnSend.addEventListener('click', (event) => {
                            event.preventDefault();
                            const activePane = document.querySelector('.tab-pane.show.active') || document.querySelector('.tab-pane.active');
                            if (!activePane) return;
                            const form = activePane.querySelector('form');
                            if (!form) return;
                            const submitInput = form.querySelector('input[name="submit_action"]');
                            if (submitInput) {
                                submitInput.value = 'submit';
                            }
                            form.requestSubmit();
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

                        btnSave.addEventListener('click', () => {
                            const formId = btnSave.getAttribute('form');
                            if (!formId) return;
                            const form = document.getElementById(formId);
                            if (!form) return;
                            const submitInput = form.querySelector('input[name="submit_action"]');
                            if (submitInput) {
                                submitInput.value = 'save';
                            }
                        });
                    });
                </script>

                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            @endpush









{{-- @extends('layouts.app')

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
                            {{-- {{-- <small>{{ $moduleName->name }} - {{ $roleName }}</small> --}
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
                                   Tindakan: Laporan Pemeriksaan Vesel
                                </div>

                                <div class="card-body">
                                    <form id="laporan-pemeriksaan-form" method="POST"
                                        action="{{ route('PP-PPV-04-B.LaporanPemeriksaan.store1') }}"
                                        data-route-vesel="{{ route('PP-PPV-04-B.LaporanPemeriksaan.store1') }}"
                                        data-route-enjin="{{ route('PP-PPV-04-B.LaporanPemeriksaan.store2') }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="ppv04b_id" value="{{ old('ppv04b_id', optional($application)->id) }}">
                                        <input type="hidden" name="submit_action" id="submit_action" value="save">
                                        <input type="hidden" name="active_tab" id="active_tab" value="{{ session('active_tab', old('active_tab')) }}">

                                        @include('app.application.PP_PPV_04_B.partial.basicInfo')

                                        <!---->
                                        <div class="mb-3">
                                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link  " id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                                        aria-controls="vesel" aria-selected="true">Maklumat Vesel</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link" id="enjin-tab" data-bs-toggle="tab" href="#enjin" role="tab"
                                                        aria-controls="enjin" aria-selected="true">Maklumat Enjin</a>
                                                </li>

                                            </ul>

                                            <div class="tab-content p-4" id="myTabContent">

                                                <div class="tab-pane fade    " id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                                    <div id="form_maklumat_vesel" data-form-section="vesel">
                                                        @include('app.application.PP_PPV_04_B.partial.borangPemeriksaan.maklumat_vesel')
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="enjin" role="tabpanel" aria-labelledby="enjin-tab">
                                                    <div id="form-maklumat_enjin" data-form-section="enjin">
                                                        @include('app.application.PP_PPV_04_B.partial.borangPemeriksaan.maklumat_enjin')
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="card-footer bg-white">
                                            <div class="d-flex flex-column flex-lg-row align-items-start justify-content-between gap-3">
                                                <div class="flex-grow-1 w-100">
                                                    @if (session('error'))
                                                        <div class="alert alert-danger mb-2">{{ session('error') }}</div>
                                                    @endif
                                                    @if (session('success'))
                                                        <div class="alert alert-success mb-2">{{ session('success') }}</div>
                                                    @endif
                                                    @if ($errors->any())
                                                        <div class="alert alert-danger mb-2">
                                                            <ul class="mb-0 ps-3">
                                                                @foreach ($errors->all() as $message)
                                                                    <li>{{ $message }}</li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex justify-content-end gap-2 flex-wrap">
                                                    <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                        <i class="fa fa-arrow-left me-1"></i> Kembali
                                                    </button>

                                                    <button type="submit" id="btnSaveActive" class="btn btn-primary d-none">
                                                        <i class="fa fa-save me-1"></i> <span class="btn-label">Simpan</span>
                                                    </button>

                                                    <button type="button" id="btnNextTab" class="btn btn-light">
                                                        Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                                    </button>

                                                    <button type="submit" id="btnSubmit" class="btn btn-success d-none">
                                                        <i class="fa fa-paper-plane me-1"></i> Hantar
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
                        const btnSave = document.getElementById('btnSaveActive');
                        const mainForm = document.getElementById('laporan-pemeriksaan-form');
                        const submitActionInput = document.getElementById('submit_action');
                        const activeTabInput = document.getElementById('active_tab');
                        const serverActiveTab = @json(session('active_tab', old('active_tab')));

                        const formRoutes = mainForm ? {
                            vesel: mainForm.dataset.routeVesel || mainForm.getAttribute('action'),
                            enjin: mainForm.dataset.routeEnjin || mainForm.getAttribute('action'),
                        } : {};
                        const defaultFormAction = mainForm ? (formRoutes.vesel || mainForm.getAttribute('action')) : '';

                        // (Opsyenal) peta id pane -> id form (diguna sebagai fallback)
                        const TAB_FORM_MAP = {
                            vesel: 'form_maklumat_vesel',
                            enjin: 'form-maklumat_enjin',
                            pelayaran: 'form_peralatan_pelayaran',
                            keselamatan: 'form_peralatan_keselamatan',
                            kelengkapan: 'form_kelengkapan',
                            pemeriksaan: 'form_butiran_pemeriksaan',
                        };

                        // sessionStorage keys
                        const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
                        const VISITED_KEY = `tabs:${TAB_ID}:visited`;
                        const UNLOCK_KEY = `tabs:${TAB_ID}:unlocked`;

                        // ===== HELPERS =====
                        const getTarget = (el) => el.getAttribute('data-bs-target') || el.getAttribute('href');
                        const getTabs = () => Array.from(tabContainer.querySelectorAll('.nav-link'));
                        const getActivePane = () => document.querySelector('.tab-pane.show.active') || document.querySelector('.tab-pane.active');
                        const getActivePaneId = () => {
                            const pane = getActivePane();
                            return pane ? pane.id : '';
                        };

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
                            //const allSaveBtns = document.querySelectorAll('button[type="submit"][form]');
                            //allSaveBtns.forEach(b => b.classList.add('d-none'));

                            // 2) cari pane aktif
                            const activePane = getActivePane();
                            // if (!activePane) return;

                            // // 3) dapatkan id form dalam pane aktif
                            // const formInPane = activePane.querySelector('form[id]');
                            // const fid = formInPane?.id || TAB_FORM_MAP[activePane.id] || null;
                            // if (!fid) return;

                            // // 4) tunjuk butang yang form="fid"
                            // const btn = document.querySelector(`button[type="submit"][form="${fid}"]`);
                            // if (btn) {
                            //     btn.classList.remove('d-none');
                            //     btn.disabled = false;
                            // }
                            // // console.debug('[SaveBtn Sync]', { paneId: activePane.id, formId: fid, foundBtn: !!btn });
                            if (!activePane || !btnSave) return;

                            if (mainForm) {
                                const nextAction = resolveFormAction('save', activePane.id);
                                if (nextAction) {
                                    mainForm.setAttribute('action', nextAction);
                                }
                            }

                            btnSave.classList.remove('d-none');
                            btnSave.disabled = false;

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
                        // document.querySelectorAll('form').forEach(form => {
                        //     form.addEventListener('submit', () => {
                        if (mainForm) {
                            const tabForms = document.querySelectorAll('[data-form-section]');
                            tabForms.forEach(section => {
                                section.querySelectorAll('input, select, textarea').forEach((field) => {
                                    field.setAttribute('form', mainForm.id);
                                });
                            });

                            mainForm.addEventListener('submit', () => {

                                const tabs = getTabs();
                                const idx = activeIndex();
                                const tgt = idx >= 0 ? getTarget(tabs[idx]) : null;
                                if (tgt) sessionStorage.setItem(ACTIVE_KEY, tgt);
                            }, {
                                capture: true
                            });
                        }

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

                            // 1b) dari server (flash / old input)
                            if (!restored && serverActiveTab) {
                                const serverTarget = `#${serverActiveTab}`;
                                const serverTab = tabContainer.querySelector(`.nav-link[href="${serverTarget}"], .nav-link[data-bs-target="${serverTarget}"]`);
                                if (serverTab) {
                                    new bootstrap.Tab(serverTab).show();
                                    sessionStorage.setItem(ACTIVE_KEY, serverTarget);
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
                            setTimeout(() => {
                                syncSaveButtonsWithActiveTab();
                                if (activeTabInput) {
                                    activeTabInput.value = getActivePaneId();
                                }
                            }, 0);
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
                                                                if (activeTabInput) {
                                    activeTabInput.value = target.replace('#', '');
                                }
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

                        function resolveFormAction(action, activeId) {
                            if (!mainForm) return '';
                            const tabId = activeId || getActivePaneId();
                            if (action === 'save') {
                                if (tabId && formRoutes[tabId]) {
                                    return formRoutes[tabId];
                                }
                                return defaultFormAction;
                            }
                            if (action === 'submit') {
                                if (formRoutes.enjin) {
                                    return formRoutes.enjin;
                                }
                                if (tabId && formRoutes[tabId]) {
                                    return formRoutes[tabId];
                                }
                                return defaultFormAction;
                            }
                            return defaultFormAction;
                        }

                        function prepareFormSubmission(action) {
                            if (submitActionInput) submitActionInput.value = action;
                            const activeId = getActivePaneId();
                            if (activeTabInput) activeTabInput.value = activeId;
                            if (mainForm) {
                                const nextAction = resolveFormAction(action, activeId);
                                if (nextAction) {
                                    mainForm.setAttribute('action', nextAction);
                                } else if (defaultFormAction) {
                                    mainForm.setAttribute('action', defaultFormAction);
                                }
                            }
                        }

                        if (mainForm) {
                            mainForm.addEventListener('submit', () => {
                                if (submitActionInput && !submitActionInput.value) {
                                    submitActionInput.value = 'submit';
                                }
                                if (activeTabInput && !activeTabInput.value) {
                                    activeTabInput.value = getActivePaneId();
                                }
                            }, {
                                capture: true
                            });
                        }
                        if (btnSend && mainForm) {
                            btnSend.addEventListener('click', (event) => {
                                event.preventDefault();
                                prepareFormSubmission('submit');
                                mainForm.requestSubmit();
                            });
                        }
                        if (btnSave && mainForm) {
                            btnSave.addEventListener('click', (event) => {
                                event.preventDefault();
                                prepareFormSubmission('save');
                                mainForm.requestSubmit();
                            });
                        }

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
                                // btnSave.removeAttribute('form');
                                return;
                            }
                            
                            btnSave.classList.remove('d-none');
                            if (labelSpan) {
                                labelSpan.textContent = LABEL_MAP[pane.id] || 'Simpan';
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
            @endpush --}}
