@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                Semakan Pegawai
                            </div>
                            <div class="card-body">
                                @include('app.base_transfer.partial.basicInfo', ['app' => $app, 'owner' => $owner, 'vessel' => $vessel,'applicationType'=>$applicationType])
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Tarikh Pemeriksaan</label>
                                            <input type="text" class="form-control fs-5 " value="{{ optional($baseTransferApp->check_date_locked)->format('d/m/Y') ?? '' }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Masa Pemeriksaan</label>
                                            <input type="text" class="form-control fs-5" value="{{ $baseTransferApp->check_time_locked ?? '' }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Lokasi Pemeriksaan</label>
                                            <input type="text" class="form-control fs-5" value="{{ $baseTransferApp->check_location_locked ?? '' }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <br/>
                                <!---->
                                <div class="mb-3">
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                                aria-controls="vesel" aria-selected="true">Maklumat Vesel</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="enjin-tab" data-bs-toggle="tab" href="#enjin" role="tab"
                                                aria-controls="enjin" aria-selected="true">Maklumat Enjin</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="peralatan-tab" data-bs-toggle="tab" href="#peralatan" role="tab"
                                                aria-controls="peralatan" aria-selected="true">Peralatan</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="pelayaran-tab" data-bs-toggle="tab" href="#pelayaran" role="tab"
                                                aria-controls="pelayaran" aria-selected="false">Peralatan Pelayaran</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="keselamatan-tab" data-bs-toggle="tab" href="#keselamatan" role="tab"
                                                aria-controls="keselamatan" aria-selected="false">Peralatan Keselamatan</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="kelengkapan-tab" data-bs-toggle="tab" href="#kelengkapan" role="tab"
                                                aria-controls="kelengkapan" aria-selected="false">Kelengkapan Menangkap Ikan</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="pemeriksaan-tab" data-bs-toggle="tab" href="#pemeriksaan" role="tab"
                                                aria-controls="pemeriksaan" aria-selected="false">Butiran Pemeriksaan</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content p-4" id="myTabContent">

                                        <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                            <form method="POST" action="{{ route('basetransfer.vesselinspection.updatevessel',$id) }}" enctype="multipart/form-data" id="form_maklumat_vesel">
                                                @csrf
                                                @include('app.base_transfer.partial.borangLpi.maklumat_vesel', ['lpiVessel' => $lpiVessel])
                                            </form>
                                            @if ($lpiVessel)
                                                @if (!empty($lpiVessel->qr_picture_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiVessel->qr_picture_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiVesselDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiVessel->id }}">
                                                        <input type="hidden" name="filetype" value="qr_picture_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiVessel->tinplate_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiVessel->tinplate_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiVesselDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiVessel->id }}">
                                                        <input type="hidden" name="filetype" value="tinplate_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiVessel->vessel_picture_left_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiVessel->vessel_picture_left_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiVesselDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiVessel->id }}">
                                                        <input type="hidden" name="filetype" value="vessel_picture_left_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiVessel->vessel_picture_right_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiVessel->vessel_picture_right_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiVesselDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiVessel->id }}">
                                                        <input type="hidden" name="filetype" value="vessel_picture_right_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiVessel->vessel_picture_front_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiVessel->vessel_picture_front_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiVesselDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiVessel->id }}">
                                                        <input type="hidden" name="filetype" value="vessel_picture_front_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiVessel->vessel_picture_back_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiVessel->vessel_picture_back_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiVesselDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiVessel->id }}">
                                                        <input type="hidden" name="filetype" value="vessel_picture_back_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiVessel->vessel_picture_overall_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiVessel->vessel_picture_overall_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiVesselDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiVessel->id }}">
                                                        <input type="hidden" name="filetype" value="vessel_picture_overall_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                            @endif
                                        </div>

                                        <div class="tab-pane fade" id="enjin" role="tabpanel" aria-labelledby="enjin-tab">
                                            <form method="POST" action="{{ route('basetransfer.vesselinspection.updateengine',$id) }}" enctype="multipart/form-data" id="form-maklumat_enjin">
                                                @csrf
                                                @include('app.base_transfer.partial.borangLpi.maklumat_enjin', ['lpiEngine' => $lpiEngine])
                                            </form>
                                            @if ($lpiEngine)
                                                @if (!empty($lpiEngine->engine_picture_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiEngine->engine_picture_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiEngineDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiEngine->id }}">
                                                        <input type="hidden" name="filetype" value="engine_picture_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiEngine->engine_no_picture_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiEngine->engine_no_picture_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiEngineDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiEngine->id }}">
                                                        <input type="hidden" name="filetype" value="engine_no_picture_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiEngine->pev_no_picture_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiEngine->pev_no_picture_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiEngineDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiEngine->id }}">
                                                        <input type="hidden" name="filetype" value="pev_no_picture_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiEngine->turbo_picture_path))
                                                    @php
                                                        $lpifilename = pathinfo($lpiEngine->turbo_picture_path, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiEngineDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiEngine->id }}">
                                                        <input type="hidden" name="filetype" value="turbo_picture_path">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiEngine->engine_picture_path_additional))
                                                    @php
                                                        $lpifilename = pathinfo($lpiEngine->engine_picture_path_additional, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiEngineDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiEngine->id }}">
                                                        <input type="hidden" name="filetype" value="engine_picture_path_additional">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiEngine->engine_no_picture_path_additional))
                                                    @php
                                                        $lpifilename = pathinfo($lpiEngine->engine_no_picture_path_additional, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiEngineDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiEngine->id }}">
                                                        <input type="hidden" name="filetype" value="engine_no_picture_path_additional">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiEngine->pev_no_picture_path_additional))
                                                    @php
                                                        $lpifilename = pathinfo($lpiEngine->pev_no_picture_path_additional, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiEngineDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiEngine->id }}">
                                                        <input type="hidden" name="filetype" value="pev_no_picture_path_additional">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                                @if (!empty($lpiEngine->turbo_picture_path_additional))
                                                    @php
                                                        $lpifilename = pathinfo($lpiEngine->turbo_picture_path_additional, PATHINFO_BASENAME);
                                                    @endphp
                                                    <form id="delete-file-form-{{ $lpifilename }}" action="{{route('basetransferhelper.deleteLpiEngineDoc',$lpifilename)}}" method="POST">
                                                        <input type="hidden" name="id" value="{{ $lpiEngine->id }}">
                                                        <input type="hidden" name="filetype" value="turbo_picture_path_additional">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                @endif
                                            @endif
                                        </div>

                                        <div class="tab-pane fade" id="peralatan" role="tabpanel" aria-labelledby="peralatan-tab">
                                            <form method="POST" action="{{ route('basetransfer.vesselinspection.updateequipment',$id) }}" id="form-peralatan">
                                                @csrf
                                                @include('app.base_transfer.partial.borangLpi.peralatan', ['lpiEquipment' => $lpiEquipment])
                                            </form>
                                        </div>

                                        <div class="tab-pane fade" id="pelayaran" role="tabpanel" aria-labelledby="pelayaran-tab">
                                            <form action="" id="form_peralatan_pelayaran">
                                                @include('app.base_transfer.partial.borangLpi.peralatan_pelayaran', [])
                                            </form>
                                        </div>

                                        <div class="tab-pane fade" id="keselamatan" role="tabpanel" aria-labelledby="keselamatan-tab">
                                            <form method="POST" action="{{ route('basetransfer.vesselinspection.updatesafetyequipment',$id) }}" enctype="multipart/form-data" id="form_peralatan_keselamatan">
                                                @csrf
                                                @include('app.base_transfer.partial.borangLpi.peralatan_keselamatan', [])
                                            </form>
                                        </div>

                                        <div class="tab-pane fade" id="kelengkapan" role="tabpanel" aria-labelledby="kelengkapan-tab">
                                            <form action="" id="form_kelengkapan">
                                                @include('app.base_transfer.partial.borangLpi.kelengkapan', [])
                                            </form>
                                        </div>

                                        <div class="tab-pane fade" id="pemeriksaan" role="tabpanel" aria-labelledby="pemeriksaan-tab">
                                            <form action="" id="form_butiran_pemeriksaan">
                                                @include('app.base_transfer.partial.borangLpi.butiran_pemeriksaan', [])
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
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
@endpush
