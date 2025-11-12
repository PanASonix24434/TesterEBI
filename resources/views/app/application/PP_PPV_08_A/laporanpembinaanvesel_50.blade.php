{{-- @extends('layouts.app')

@php
    $activeTab = session('active_tab', old('active_tab', 'pemeriksa'));
    $tabOrder = ['pemeriksa', 'enjin', 'vesel', 'perakuan'];
    $activeIndex = array_search($activeTab, $tabOrder, true) ?? 0;
@endphp

@push('styles')
<style type="text/css">
    .nav-link { border-bottom: none !important; }
    .nav.nav-tabs { border-bottom: none !important; }
    .nav-link.active { background-color: #ffffff !important; }
    .nav-tabs .nav-link.disabled {
        pointer-events: none;
        user-select: none;
        opacity: 0.6;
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
                <div class="col-md"> --}}

@extends('layouts.app_new_ui')


@php
    $activeTab = session('active_tab', old('active_tab', 'pemeriksa'));
    $tabOrder = ['pemeriksa', 'enjin', 'vesel', 'perakuan'];
    $activeIndex = array_search($activeTab, $tabOrder, true) ?? 0;
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">

<style>
    .btn-custom {
        background-color: #0dac50;
        color: #fff;
    }
    .btn-custom:hover {
        background-color: #1dbc60;
    }
    .form-preview-disabled {
        pointer-events: none;
        opacity: 0.7;
    }
    .btn-custom { background-color: #0077ff; color: white; }
        .btn-custom:hover { background-color: #0077ff; }
        .form-row { display: flex; justify-content: space-between; gap: 20px; }
        .form-group { flex: 1; }
        .form-label { font-weight: bold; }
        .form-control { border-radius: 5px; }

        .nav-tabs .nav-link:not(.active) { color: white !important; }
        .nav-link { border-bottom: none !important; }
        .nav.nav-tabs { border-bottom: none !important; }
        .nav-link.active { background-color: white !important; }
        .nav-tabs-2 .nav-link.active { background-color: #f0f0f0 !important; color: #333 !important; }
        .nav-link { border-bottom: none !important; }
    .nav.nav-tabs { border-bottom: none !important; }
    .nav-link.active { background-color: #ffffff !important; }
    .nav-tabs .nav-link.disabled {
        pointer-events: none;
        user-select: none;
        opacity: 0.6;
    }
</style>
@endpush

@section('content')
<div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="row mb-3 justify-content-center">
                    <div class="col-10"></div>

    <div class="d-flex justify-content-between align-items-center mb-5">                    
                    <div class="mb-5">
                        <h3 class="mb-0">Laporan Pemantauan Kemajuan 50% Pembinaan Vesel</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - P(KEJ)</small>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>

            @php
                $today = \Carbon\Carbon::now()->toDateString();
            @endphp

            @include('app.application.PP_PPV_08_A.partials.basicInfo')

            <!-- Laporan Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Laporan Pemantauan Kemajuan</h4>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="laporanTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'pemeriksa' ? 'active' : '' }}"
                                    id="pemeriksa-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#pemeriksa"
                                    type="button"
                                    role="tab"
                                    aria-controls="pemeriksa"
                                    aria-selected="{{ $activeTab === 'pemeriksa' ? 'true' : 'false' }}"
                                    {{ $activeIndex < 0 ? 'disabled' : '' }}>
                                Maklumat Pemeriksa
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'enjin' ? 'active' : '' }} {{ $activeIndex < 1 ? 'disabled' : '' }}"
                                    id="enjin-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#enjin"
                                    type="button"
                                    role="tab"
                                    aria-controls="enjin"
                                    aria-selected="{{ $activeTab === 'enjin' ? 'true' : 'false' }}">
                                Maklumat Enjin
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'vesel' ? 'active' : '' }} {{ $activeIndex < 2 ? 'disabled' : '' }}"
                                    id="vesel-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#vesel"
                                    type="button"
                                    role="tab"
                                    aria-controls="vesel"
                                    aria-selected="{{ $activeTab === 'vesel' ? 'true' : 'false' }}">
                                Maklumat Vesel
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'perakuan' ? 'active' : '' }} {{ $activeIndex < 3 ? 'disabled' : '' }}"
                                    id="perakuan-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#perakuan"
                                    type="button"
                                    role="tab"
                                    aria-controls="perakuan"
                                    aria-selected="{{ $activeTab === 'perakuan' ? 'true' : 'false' }}">
                                Perakuan
                            </button>
                        </li>
                    </ul>
                    <form id="laporanForm"
                          method="POST"
                          action="{{ route('special-vessel-application-new.kemajuan-50.submit', $application->id) }}"
                          enctype="multipart/form-data">
                        @csrf

                        @if(session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->has('missing_files'))
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first('missing_files') }}
                            </div>
                        @endif

                        @php
                            $totalErrors = count($errors->all());
                            $hasMissingError = $errors->has('missing_files');
                        @endphp
                        @if ($totalErrors > ($hasMissingError ? 1 : 0))
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        @if (!($hasMissingError && $error === $errors->first('missing_files')))
                                            <li>{{ $error }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <input type="hidden" name="active_tab" id="activeTabInput" value="{{ $activeTab }}">

                        <div class="tab-content mt-3" id="laporanTabContent">
                            <div class="tab-pane fade {{ $activeTab === 'pemeriksa' ? 'show active' : '' }}"
                                 id="pemeriksa"
                                 role="tabpanel"
                                 aria-labelledby="pemeriksa-tab">
                                @include('app.application.PP_PPV_08_A.partials.borangPemeriksaan.maklumat_pemeriksa110', [
                                    'pemantauan' => $pemantauan,
                                ])
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                    <button type="button" class="btn btn-primary" data-next-tab="enjin">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'enjin' ? 'show active' : '' }}"
                                 id="enjin"
                                 role="tabpanel"
                                 aria-labelledby="enjin-tab">
                                @include('app.application.PP_PPV_08_A.partials.borangPemeriksaan.maklumat_enjin110', [
                                    'pemantauan' => $pemantauan,
                                ])
                                <div class="d-flex justify-content-between gap-2 mt-4">
                                    <div>
                                        <button type="button" class="btn btn-dark" data-prev-tab="pemeriksa">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="button" class="btn btn-primary" data-next-tab="vesel">
                                            Seterusnya <i class="fa fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'vesel' ? 'show active' : '' }}"
                                 id="vesel"
                                 role="tabpanel"
                                 aria-labelledby="vesel-tab">
                                @include('app.application.PP_PPV_08_A.partials.borangPemeriksaan.maklumat_vesel110', [
                                    'pemantauan' => $pemantauan,
                                ])
                                <div class="d-flex justify-content-between gap-2 mt-4">
                                    <div>
                                        <button type="button" class="btn btn-dark" data-prev-tab="enjin">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="button" class="btn btn-primary" data-next-tab="perakuan">
                                            Seterusnya <i class="fa fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'perakuan' ? 'show active' : '' }}"
                                 id="perakuan"
                                 role="tabpanel"
                                 aria-labelledby="perakuan-tab">
                                @include('app.application.PP_PPV_08_A.partials.borangPemeriksaan.maklumat_perakuan110', [
                                    'pemantauan' => $pemantauan,
                                ])
                                <div class="d-flex justify-content-between gap-2 mt-4">
                                    <div>
                                        <button type="button" class="btn btn-dark" data-prev-tab="vesel">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                            <i class="fa fa-save"></i> Simpan
                                        </button>
                                        <button type="button" class="btn btn-primary" id="submitFinalBtn">
                                            <i class="fa fa-paper-plane"></i> Hantar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </form>
                </div>
                
            </div>
            <div class="row">
                                                {{-- <div class="col-lg-12 text-lg-left mt-3 mt-lg-0" style="margin-top:-10px;">
                                                        <a href="{{ route('memu_PermohonanPendaftaranVeselAngkutC3') }}">
                                                            <button type="button" class="btn btn-dark">
                                                                <i class="fa fa-arrow-left"></i> Kembali ke Menu Utama
                                                            </button>
                                                        </a>
                                                        {{-- <button type="button" class="btn btn-primary" id="saveBtn">
                                                            <i class="fa fa-save"></i> Simpan
                                                        </button>
                                                        <button type="button" class="btn btn-success" id="sentBtn">
                                                            <i class="fa fa-paper-plane"></i> Hantar
                                                        </button> --}
                                                
                                                    <br/>
                                                </div>
                                            </div> --}}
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
      <div class="modal-body" id="filePreviewModalBody" style="min-height:500px; display:flex; align-items:center; justify-content:center;"></div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const tabOrder = ['pemeriksa', 'enjin', 'vesel', 'perakuan'];
const activeTabInput = document.getElementById('activeTabInput');
const laporanTabEl = document.getElementById('laporanTab');
const navButtons = laporanTabEl.querySelectorAll('button[data-bs-toggle="tab"]');

function enableTab(tabId) {
    const button = document.querySelector(`#${tabId}-tab`);
    if (button) {
        button.classList.remove('disabled');
        button.removeAttribute('aria-disabled');
    }
}

function showTab(tabId) {
    enableTab(tabId);
    const button = document.querySelector(`#${tabId}-tab`);
    if (!button) return;
    const tab = new bootstrap.Tab(button);
    tab.show();
}

function submitDraft() {
    const form = document.getElementById('laporanForm');
    const activePane = document.querySelector('#laporanTabContent .tab-pane.active');
    if (activePane) {
        activeTabInput.value = activePane.id;
    }
    form.action = "{{ route('special-vessel-application-new.kemajuan-50.save', $application->id) }}";
    form.submit();
}

function submitFinal() {
    const form = document.getElementById('laporanForm');
    const activePane = document.querySelector('#laporanTabContent .tab-pane.active');
    if (activePane) {
        activeTabInput.value = activePane.id;
    }
    form.action = "{{ route('special-vessel-application-new.kemajuan-50.submit', $application->id) }}";
    form.submit();
}

document.querySelectorAll('[data-next-tab]').forEach(button => {
    button.addEventListener('click', () => {
        const target = button.getAttribute('data-next-tab');
        if (!target) return;
        showTab(target);
    });
});

document.querySelectorAll('[data-prev-tab]').forEach(button => {
    button.addEventListener('click', () => {
        const target = button.getAttribute('data-prev-tab');
        if (!target) return;
        showTab(target);
    });
});

const submitFinalBtn = document.getElementById('submitFinalBtn');
if (submitFinalBtn) {
    submitFinalBtn.addEventListener('click', () => {
        activeTabInput.value = 'perakuan';
        submitFinal();
    });
}

if (laporanTabEl) {
    laporanTabEl.addEventListener('shown.bs.tab', event => {
        const targetSelector = event.target.getAttribute('data-bs-target');
        const tabId = targetSelector ? targetSelector.replace('#', '') : null;
        if (!tabId) return;
        activeTabInput.value = tabId;
        const currentIndex = Math.max(tabOrder.indexOf(tabId), 0);
        navButtons.forEach((button, index) => {
            if (index <= currentIndex) {
                button.classList.remove('disabled');
                button.removeAttribute('aria-disabled');
            } else {
                button.classList.add('disabled');
                button.setAttribute('aria-disabled', 'true');
            }
        });
    });
}

const initialIndex = Math.max(tabOrder.indexOf(activeTabInput.value), 0);
navButtons.forEach((button, index) => {
    if (index <= initialIndex) {
        button.classList.remove('disabled');
        button.removeAttribute('aria-disabled');
    } else {
        button.classList.add('disabled');
        button.setAttribute('aria-disabled', 'true');
    }
});

const filePreviewModal = document.getElementById('filePreviewModal');
const filePreviewModalBody = document.getElementById('filePreviewModalBody');
filePreviewModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const url = button.getAttribute('data-url');
    const ext = (button.getAttribute('data-ext') || '').toLowerCase();
    let content = '';
    if(['jpg','jpeg','png','gif','bmp','webp'].includes(ext)) {
        content = `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
    } else if(ext === 'pdf') {
        content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
    } else {
        content = `<a href="${url}" target="_blank">Muat turun fail</a>`;
    }
    filePreviewModalBody.innerHTML = content;
});
filePreviewModal.addEventListener('hidden.bs.modal', function () {
    filePreviewModalBody.innerHTML = '';
});

// Toggle PEV and Turbo supporting fields
function toggleEngineConditionalFields() {
    const pevTiada = document.getElementById('pev_tiada');
    const turboTiada = document.getElementById('turbo_tiada');
    const pevNo = document.getElementById('engine_pev_no');
    const pevPic = document.getElementById('engine_pev_no_pic_path');
    const turboPic = document.getElementById('engine_turbo_pic_path');

    if (pevNo && pevPic) {
        const isPeVTiada = !!(pevTiada && pevTiada.checked);
        pevNo.disabled = isPeVTiada;
        pevPic.disabled = isPeVTiada;

        if (isPeVTiada) {
            pevNo.value = '';
            pevPic.value = '';
        }
    }

    if (turboPic) {
        const isTurboTiada = !!(turboTiada && turboTiada.checked);
        turboPic.disabled = isTurboTiada;

        if (isTurboTiada) {
            turboPic.value = '';
        }
    }
}

document.querySelectorAll('#pev_ada, #pev_tiada, #turbo_ada, #turbo_tiada').forEach(input => {
    input.addEventListener('change', toggleEngineConditionalFields);
});

document.addEventListener('DOMContentLoaded', toggleEngineConditionalFields);
toggleEngineConditionalFields();
</script>
@endpush
