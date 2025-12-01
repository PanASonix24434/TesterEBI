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
                                    Semakan Pegawai
                                </div>

                                <div class="card-body">

                                    @include('app.partial_faris.basicInfo', [])

                                    <!---->
                                    <div class="mb-3">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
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
                                                <a class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan"
                                                    role="tab" aria-controls="laporanKejuruteraan" aria-selected="false">Laporan Kejuruteraan</a>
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
                                            <div class="tab-pane fade" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                                                @include('app.partial_faris.tab.pemilik.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                                @include('app.partial_faris.tab.vesel.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                                @include('app.partial_faris.tab.permohonan.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                                @include('app.partial_faris.tab.dokumen.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                                                @include('app.partial_faris.tab.rekodKesalahan.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                                                @include('app.partial_faris.tab.rekodLPI.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel"
                                                aria-labelledby="laporanKejuruteraan-tab">
                                                @include('app.partial_faris.tab.rekodGA.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                                @include('app.partial_faris.tab.statusPermohonan.skrin_1', [])
                                            </div>

                                            <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">

                                                <form method="POST" id="submitSemakan"
                                                    action="{{ route('PP-PPV-02.KDP.STORE', ['application_id' => $application->id]) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf

                                                    @includeWhen(
                                                        $screenKey === 'skrin_keputusan',
                                                        'app.partial_faris.tab.tindakan.skrin_keputusan')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_serah_lesen_sahaja',
                                                        'app.partial_faris.tab.tindakan.skrin_serah_lesen_sahaja')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_pengesahan_bayaran',
                                                        'app.partial_faris.tab.tindakan.skrin_pengesahan_bayaran')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_cetak_lesen_main',
                                                        'app.partial_faris.tab.tindakan.skrin_cetak_lesen_main')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_resit_bayaran',
                                                        'app.partial_faris.tab.tindakan.skrin_resit_bayaran')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_sokongan_ulasan',
                                                        'app.partial_faris.tab.tindakan.skrin_sokongan_ulasan')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_pinda_penetapan_pemeriksaan',
                                                        'app.partial_faris.tab.tindakan.skrin_pinda_penetapan_pemeriksaan')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_semakan_ulasan',
                                                        'app.partial_faris.tab.tindakan.skrin_semakan_ulasan')

                                                    @includeWhen(
                                                        $screenKey === 'skrin_serah_lesen_ATF',
                                                        'app.partial_faris.tab.tindakan.skrin_serah_lesen_ATF')

                                                    {{-- Optional fallback (only useful if you ever set $screenKey = null) --}}
                                                    @if (blank($screenKey))
                                                        <div class="alert alert-light mt-2 border">
                                                            Tiada skrin yang sepadan (kod: {{ $statusCode ?? '-' }}).
                                                        </div>
                                                    @endif

                                                </form>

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
                                            <button type="submit" id="btnSubmit" form="submitSemakan" class="btn btn-success d-none">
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
                            // Kunci semua header kecuali tab aktif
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

                        function updateButtons() {
                            const tabs = getTabs();
                            const i = activeIndex();
                            const isFirst = i <= 0;
                            const isLast = i >= tabs.length - 1;

                            if (btnPrev) {
                                btnPrev.classList.toggle('d-none', isFirst); // sembunyi di tab pertama
                                btnPrev.disabled = isFirst;
                            }
                            if (btnNext) {
                                btnNext.classList.toggle('d-none', isLast); // sembunyi di tab terakhir
                                btnNext.disabled = isLast;
                            }
                            if (btnSend) {
                                btnSend.classList.toggle('d-none', !isLast); // Hantar hanya di tab terakhir
                            }

                            if (tabs.length === 1) {
                                btnPrev && btnPrev.classList.add('d-none');
                                btnNext && btnNext.classList.add('d-none');
                                btnSend && btnSend.classList.remove('d-none');
                            }
                        }

                        // Halang klik pada header tab jika disabled
                        tabContainer.addEventListener('click', (e) => {
                            const link = e.target.closest('.nav-link');
                            if (link && link.classList.contains('disabled')) {
                                e.preventDefault();
                                e.stopPropagation();
                            }
                        });

                        // ====== Keep current tab across submissions (CRITICAL) ======
                        // Save active tab right before any form submit (extra safety on validation error)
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

                        // ====== Restore active tab (from storage or URL hash), else default to first ======
                        (function restoreOrDefault() {
                            let restored = false;

                            // 1) sessionStorage (preferred)
                            const saved = sessionStorage.getItem(ACTIVE_KEY);
                            if (saved) {
                                const savedTab = tabContainer.querySelector(`.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
                                if (savedTab) {
                                    new bootstrap.Tab(savedTab).show();
                                    restored = true;
                                }
                            }

                            // 2) URL hash fallback (e.g., /page#permohonan)
                            if (!restored && location.hash) {
                                const hashTab = tabContainer.querySelector(
                                    `.nav-link[href="${location.hash}"], .nav-link[data-bs-target="${location.hash}"]`);
                                if (hashTab) {
                                    new bootstrap.Tab(hashTab).show();
                                    sessionStorage.setItem(ACTIVE_KEY, location.hash);
                                    restored = true;
                                }
                            }

                            // 3) Otherwise default to first tab
                            if (!restored) {
                                const tabs = getTabs();
                                if (tabs.length > 0) {
                                    new bootstrap.Tab(tabs[0]).show();
                                    const target0 = getTarget(tabs[0]);
                                    if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
                                }
                            }
                        })();

                        // Lock/Unlock header ikut state sedia ada
                        toggleHeaderClicks(!unlocked);
                        updateButtons();

                        // ====== On tab change ======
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

                            updateButtons();
                        });

                        // ====== Prev/Next/Hantar ======
                        btnPrev && btnPrev.addEventListener('click', () => showIndex(activeIndex() - 1));
                        btnNext && btnNext.addEventListener('click', () => showIndex(activeIndex() + 1));
                        btnSend && btnSend.addEventListener('click', () => {
                            // TIP: jika butang ini submit form, pastikan type="submit" pada butang di dalam <form>
                            // Atau: document.getElementById('yourFormId')?.submit();
                            console.log('Hantar ditekan');
                        });

                        // ====== Observe tab DOM changes (add/remove) ======
                        const mo = new MutationObserver(() => {
                            const saved = sessionStorage.getItem(ACTIVE_KEY);
                            const stillExists = saved && tabContainer.querySelector(
                                `.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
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

                            updateButtons();
                        });
                        mo.observe(tabContainer, {
                            childList: true,
                            subtree: true
                        });

                        // ====== Finally, show messages (AFTER tab is restored) ======
                        if (msgSuccess) alert(msgSuccess);
                        if (msgError) alert(msgError); // On error, we did not reset the tab; it stays where it was.
                    });
                </script>

                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            @endpush
