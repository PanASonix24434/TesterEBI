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

                                    <form id="semakan-ulasan-form" action="{{ route('PP-PPV-04-B.SemakanUlasan.store') }}" method="POST">
                                        @csrf

                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <input type="hidden" name="ppv04b_id" value="{{ old('ppv04b_id', optional($application)->id) }}">

                                    @include('app.application.PP_PPV_04_B.partial.basicInfo')

                                     <!---->
                                        <div class="mb-3 ">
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
                                                <a class="nav-link" id="laporanPemeriksaan-tab" data-bs-toggle="tab" href="#laporanPemeriksaan" role="tab" aria-controls="laporanPemeriksaan"
                                                    aria-selected="false">Laporan Pemeriksaan Vesel</a>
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

                                            <div class="tab-pane fade" id="laporanPemeriksaan" role="tabpanel" aria-labelledby="laporanPemeriksaan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabLaporanPemeriksaan')
                                            </div>

                                            <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabStatusPermohonan')
                                            </div>

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-Semakan_Dokumen', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-PindaTarikhPemeriksaan', [])
                                            </div> --}}

                                            <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-Semakan_Ulasan212')
                                            </div>

                                            @php
                                                $renderableNegativeBlocks = array_filter($negativeRemarkBlocks ?? [], function ($block) {
                                                    return ! empty($block['shouldRender']);
                                                });

                                                if (! empty($activeNegativeCode ?? null)) {
                                                    $renderableNegativeBlocks = array_filter($renderableNegativeBlocks, function ($block) use ($activeNegativeCode) {
                                                        return isset($block['code']) && $block['code'] === $activeNegativeCode;
                                                    });
                                                }
                                            @endphp

                                            @if (! empty($renderableNegativeBlocks))
                                                <div class="mt-4">
                                                    <div class="card border-danger">
                                                        <div class="card-header bg-warning text-white">
                                                            Ulasan Semakan
                                                        </div>
                                                        <div class="card-body">
                                                            @foreach ($renderableNegativeBlocks as $block)
                                                                <div class="mb-4">
                                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                                        <h6 class="mb-0">{{ $block['title'] }}</h6>
                                                                        {{-- <span class="badge bg-light text-danger border border-danger">Kod {{ $block['code'] }}</span> --}}
                                                                    </div>
                                                                    <p class="mb-0 text-muted">{{ $block['remarks'] }}</p>
                                                                </div>
                                                                @if (! $loop->last)
                                                                    <hr class="text-danger opacity-50">
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-Sokongan_Ulasan', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.application.PP_PPV_04_B.partial.tabTindakan-Keputusan', [])
                                            </div> --}}

                                        </div>

                                    </div>

                                    </form>

                                    <div class="card-footer bg-white">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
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
                        const form    = document.getElementById('semakan-ulasan-form');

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
                            // console.log('Hantar ditekan');
                            if (form) {
                                form.requestSubmit();
                            }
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
