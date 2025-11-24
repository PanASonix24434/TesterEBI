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
                                <div class="card-header">
                                    {{ $moduleName->name }}
                                </div>

                                <div class="card-body">

                                    @include('app.PP_GE_01.partial.basicInfo', [])

                                    <!---->
                                    <div class="mb-3 rounded border">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                                                    aria-controls="pemohon" aria-selected="true">Umum</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                                                    aria-controls="permohonan" aria-selected="true">Maklumat Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                                    aria-controls="vesel" aria-selected="false">Maklumat Vesel</a>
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
                                                    aria-selected="false">Rekod LPI</a>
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

                                                @include('app.PP_GE_01.partial.BorangLPI.butiran_pemeriksaan', [])
                                            </div>

                                            <div class="tab-pane fade show" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                                @include('app.PP_GE_01.partial.tabPermohonan', [])
                                            </div>

                                            <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                                @include('app.PP_GE_01.partial.tabVesel', [])

                                            </div>

                                            <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                                @include('app.PP_GE_01.partial.tabDokumen', [])

                                            </div>
                                            <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                                                @include('app.PP_GE_01.partial.tabRekodKesalahan', [])

                                            </div>
                                            <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                                                @include('app.PP_GE_01.partial.tabRekodLpi', [])
                                            </div>

                                            <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                                @include('app.PP_GE_01.partial.tabStatusPermohonan', [])
                                            </div>

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.PP_GE_01.partial.tabTindakan-Semakan_Dokumen', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.PP_GE_01.partial.tabTindakan-PindaTarikhPemeriksaan', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.PP_GE_01.partial.tabTindakan-PindaTarikhPemeriksaan', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.PP_GE_01.partial.tabTindakan-Semakan_Ulasan', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.PP_GE_01.partial.tabTindakan-Sokongan_Ulasan', [])
                                            </div> --}}

                                            {{-- <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.PP_GE_01.partial.tabTindakan-Keputusan', [])
                                            </div> --}}

                                            <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                @include('app.PP_GE_01.partial.tabTindakan-PemeriksaanVesel', [])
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
                    document.addEventListener("DOMContentLoaded", function() {

                        var msgSuccess = @json(Session::get('success'));
                        if (msgSuccess) {
                            alert(msgSuccess);
                        }

                        var msgError = @json(Session::get('error'));
                        if (msgError) {
                            alert(msgError);
                        }
                    });
                </script>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // === KONFIGURASI / PEMILIH ASAS ===
                        const TAB_ID = 'myTab';
                        const tabContainer = document.getElementById(TAB_ID);
                        if (!tabContainer) return;

                        const btnPrev = document.getElementById('btnPrevTab'); // Kembali
                        const btnNext = document.getElementById('btnNextTab'); // Seterusnya
                        const btnSend = document.getElementById('btnSubmit'); // Hantar

                        // sessionStorage keys (nama diprefix ikut TAB_ID supaya tidak bercampur)
                        const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
                        const VISITED_KEY = `tabs:${TAB_ID}:visited`;
                        const UNLOCK_KEY = `tabs:${TAB_ID}:unlocked`;

                        // === HELPER ===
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

                            // Sembunyi / papar guna d-none (konsisten)
                            if (btnPrev) {
                                btnPrev.classList.toggle('d-none', isFirst); // sembunyi di tab pertama
                                btnPrev.disabled = isFirst; // optional: juga disable
                            }
                            if (btnNext) {
                                btnNext.classList.toggle('d-none', isLast); // sembunyi di tab terakhir
                                btnNext.disabled = isLast; // optional: juga disable
                            }
                            if (btnSend) {
                                btnSend.classList.toggle('d-none', !isLast); // Hantar hanya di tab terakhir
                            }

                            // Jika hanya ada 1 tab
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

                        // === PULIH / DEFAULT TAB AKTIF ===
                        (function restoreOrDefault() {
                            const saved = sessionStorage.getItem(ACTIVE_KEY);
                            let restored = false;

                            if (saved) {
                                const savedTab = tabContainer.querySelector(`.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
                                if (savedTab) {
                                    new bootstrap.Tab(savedTab).show();
                                    restored = true;
                                }
                            }

                            if (!restored) {
                                const tabs = getTabs();
                                if (tabs.length > 0) {
                                    new bootstrap.Tab(tabs[0]).show(); // default ke tab pertama
                                    const target0 = getTarget(tabs[0]);
                                    if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
                                }
                            }
                        })();

                        // Lock/Unlock header ikut state sedia ada
                        toggleHeaderClicks(!unlocked);
                        updateButtons();

                        // === EVENT: bila tab bertukar ===
                        tabContainer.addEventListener('shown.bs.tab', (e) => {
                            const target = getTarget(e.target);
                            if (target) {
                                // simpan tab aktif
                                sessionStorage.setItem(ACTIVE_KEY, target);
                                // tanda tab sebagai sudah dilawati
                                visited.add(target);
                                sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
                            }

                            // unlock header bila SEMUA tab sudah dilawati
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

                        // === BUTANG NAVIGASI ===
                        btnPrev && btnPrev.addEventListener('click', () => showIndex(activeIndex() - 1));
                        btnNext && btnNext.addEventListener('click', () => showIndex(activeIndex() + 1));
                        btnSend && btnSend.addEventListener('click', () => {
                            // TODO: gantikan dengan submit form / API / modal pengesahan
                            console.log('Hantar ditekan');
                        });

                        // === JEJAK PERUBAHAN TAB (tambah/buang tab) ===
                        const mo = new MutationObserver(() => {
                            // Pastikan tab aktif yang tersimpan masih wujud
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

                            // Jika ada tab baharu (belum dilawati), kunci semula header sampai semua dilawati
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
                    });
                </script>

                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            @endpush
