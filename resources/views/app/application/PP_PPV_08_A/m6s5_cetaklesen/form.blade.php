@extends('layouts.app')

@push('styles')
<style type="text/css">
    /* Layout helpers */
    .form-row { display: flex; justify-content: space-between; gap: 20px; }
    .form-group { flex: 1; }
    .form-label { font-weight: 600; }

    /* Applicant info */
    .applicant-info-item { margin-bottom: 15px; }
    .info-label { font-weight: 600; color: #495057; margin-bottom: 5px; }
    .info-value { color: #212529; margin-bottom: 0; }

    .cetakan-section .history-table td,
    .cetakan-section .history-table th {
        white-space: nowrap;
    }

    .cetakan-section .serial-input.disabled,
    .cetakan-section .serial-input[readonly] {
        background-color: #f8f9fa;
    }
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            

            <!-- Page Header -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-5">
                        <h3 class="mb-0">Cetakan Kad Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - FA(D)</small>
                    </div>
                </div>
            </div>

            <!-- Applicant Information Card -->
            @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

            <!-- Main Content Card with Tabs -->
            <div class="card shadow-sm">
                <div class="card-body">
                    @php
                        $activeTab = old('active_tab', $activeTab ?? 'pemohon');
                    @endphp

                    <ul class="nav nav-tabs" id="pengesahanGATabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'pemohon' ? 'active' : '' }}" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab" aria-controls="pemohon" aria-selected="{{ $activeTab === 'pemohon' ? 'true' : 'false' }}">Pemohon</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'vesel' ? 'active' : '' }}" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab" aria-controls="vesel" aria-selected="{{ $activeTab === 'vesel' ? 'true' : 'false' }}">Vesel</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'permohonan' ? 'active' : '' }}" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab" aria-controls="permohonan" aria-selected="{{ $activeTab === 'permohonan' ? 'true' : 'false' }}">Permohonan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'dokumen' ? 'active' : '' }}" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab" aria-controls="dokumen" aria-selected="{{ $activeTab === 'dokumen' ? 'true' : 'false' }}">Dokumen</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'kesalahan' ? 'active' : '' }}" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab" aria-controls="kesalahan" aria-selected="{{ $activeTab === 'kesalahan' ? 'true' : 'false' }}">Rekod Kesalahan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'lpi' ? 'active' : '' }}" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi" aria-selected="{{ $activeTab === 'lpi' ? 'true' : 'false' }}">Laporan LPI</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'laporanKejuruteraan' ? 'active' : '' }}" id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan" role="tab" aria-controls="laporanKejuruteraan" aria-selected="{{ $activeTab === 'laporanKejuruteraan' ? 'true' : 'false' }}">Laporan Kejuruteraan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'status' ? 'active' : '' }}" id="status-tab" data-bs-toggle="tab" href="#status" role="tab" aria-controls="status" aria-selected="{{ $activeTab === 'status' ? 'true' : 'false' }}">Status Permohonan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'tindakan' ? 'active' : '' }}" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan" aria-selected="{{ $activeTab === 'tindakan' ? 'true' : 'false' }}">Tindakan</a>
                        </li>
                    </ul>

                    <div id="reviewForm">
                        <input type="hidden" id="activeTabInput" name="active_tab" value="{{ $activeTab }}">

                        <div class="tab-content mt-3" id="pengesahanGATabContent">
                            <div class="tab-pane fade {{ $activeTab === 'pemohon' ? 'show active' : '' }}" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.pemilik.skrin_1')

                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="button" class="btn btn-primary" onclick="goToTab('vesel')">
                                            <i class="fa fa-arrow-right"></i> Seterusnya
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'vesel' ? 'show active' : '' }}" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.vesel.skrin_1')

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="goToTab('pemohon')">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-primary" onclick="goToTab('permohonan')">
                                            <i class="fa fa-arrow-right"></i> Seterusnya
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'permohonan' ? 'show active' : '' }}" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.permohonan.skrin_1')

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="goToTab('vesel')">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-primary" onclick="goToTab('dokumen')">
                                            <i class="fa fa-arrow-right"></i> Seterusnya
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'dokumen' ? 'show active' : '' }}" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.dokumen.skrin_1')

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="goToTab('permohonan')">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-primary" onclick="goToTab('kesalahan')">
                                            <i class="fa fa-arrow-right"></i> Seterusnya
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'kesalahan' ? 'show active' : '' }}" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodKesalahan.skrin_1')

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="goToTab('dokumen')">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-primary" onclick="goToTab('lpi')">
                                            <i class="fa fa-arrow-right"></i> Seterusnya
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'lpi' ? 'show active' : '' }}" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodLPI.skrin_1')

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="goToTab('kesalahan')">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-primary" onclick="goToTab('laporanKejuruteraan')">
                                            <i class="fa fa-arrow-right"></i> Seterusnya
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'laporanKejuruteraan' ? 'show active' : '' }}" id="laporanKejuruteraan" role="tabpanel" aria-labelledby="laporanKejuruteraan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodGA.skrin_1')

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="goToTab('lpi')">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-primary" onclick="goToTab('status')">
                                            <i class="fa fa-arrow-right"></i> Seterusnya
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'status' ? 'show active' : '' }}" id="status" role="tabpanel" aria-labelledby="status-tab">
                                <div class="card-body">
                                    @if(isset($logs) && $logs->count())
                                        @foreach($logs as $log)
                                            <div class="mb-4">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <th colspan="2" class="bg-light">
                                                            {{ $log->applicationStatus->name ?? '-' }}
                                                            <span class="float-end text-muted" style="font-weight:normal;">
                                                                {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '' }}
                                                            </span>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%;"><strong>Status:</strong></td>
                                                        <td>
                                                            @php
                                                                $status = null;
                                                                $label = null;
                                                                $value = null;
                                                                if (!is_null($log->review_flag)) {
                                                                    $status = $log->review_flag;
                                                                    $label = 'Semakan';
                                                                    $value = $status == 1 ? 'Lengkap' : 'Tidak Lengkap';
                                                                } elseif (!is_null($log->confirmation_flag)) {
                                                                    $status = $log->confirmation_flag;
                                                                    $label = 'Pengesahan';
                                                                    $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                                } elseif (!is_null($log->support_flag)) {
                                                                    $status = $log->support_flag;
                                                                    $label = 'Sokongan';
                                                                    $value = $status == 1 ? 'Sokong' : 'Tidak Sokong';
                                                                } elseif (!is_null($log->decision_flag)) {
                                                                    $status = $log->decision_flag;
                                                                    $label = 'Keputusan';
                                                                    $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                                }
                                                            @endphp
                                                            @if($label)
                                                                <span class="badge {{ $status == 1 ? 'bg-success' : 'bg-danger' }}">
                                                                    {{ $label }}: {{ $value }}
                                                                </span>
                                                            @else
                                                                <span class="badge bg-secondary">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Staf:</strong></td>
                                                        <td>{{ $log->creator->name ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Ulasan:</strong></td>
                                                        <td>
                                                            <div class="border rounded p-2 bg-light">{{ $log->remarks ?? '-' }}</div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="alert alert-info">Tiada log permohonan ditemui.</div>
                                    @endif

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="goToTab('laporanKejuruteraan')">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-primary" onclick="goToTab('tindakan')">
                                            <i class="fa fa-arrow-right"></i> Seterusnya
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'tindakan' ? 'show active' : '' }}" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                <div class="card-body">
                                    <form id="tindakanForm" method="POST" action="{{ route('special-vessel-application-new.lesen-geran-fizikal.store', $application->id) }}">
                                        @csrf
                                        <input type="hidden" name="application_id" value="{{ $application->id }}">
                                        <div id="ssdAttemptsContainer"></div>

                                        @php
                                            $refSource = $application->ref_no ?? $application->id ?? '000000';
                                            $cleanRef = strtoupper(preg_replace('/[^A-Z0-9]/i', '', $refSource));
                                            $refTail = substr($cleanRef, -6);
                                            if (strlen($refTail) < 6) {
                                                $refTail = str_pad($refTail, 6, '0', STR_PAD_LEFT);
                                            }
                                            $licenseNumber = $application->approval_no
                                                ?? data_get($application->vessel, 'registration_no')
                                                ?? ('LIC-' . $refTail);
                                            $grantNumber = data_get($application->vessel, 'grant_no')
                                                ?? ('GRN-' . $refTail);
                                        @endphp

                                        @include('app.application.PP_PPV_08_A.partials.tab.tindakan.skrin_cetak', [
                                            'licenseWrapId' => 'lesen-main',
                                            'licenseNumber' => $licenseNumber,
                                            'grantWrapId'   => 'geran-main',
                                            'grantNumber'   => $grantNumber,
                                            'pinFieldName'  => 'pin_no',
                                            'pinInputId'    => 'pin_no',
                                            'verifyButtonId'=> 'verify-pin-btn',
                                            'pinErrorId'    => 'pin-error',
                                            'pinSuccessId'  => 'pin-success',
                                            'pinAlertId'    => 'pin-success-alert',
                                            'pinValue'      => old('pin_no'),
                                            'verifyPinUrl'  => route('special-vessel-application-new.lesen-geran-fizikal.verify-pin', $application->id),
                                        ])

                                        @if (session('error'))
                                            <div class="alert alert-danger mt-3" role="alert">
                                                {{ session('error') }}
                                            </div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger mt-3" role="alert">
                                                <p class="mb-1">Sila semak ralat berikut sebelum meneruskan:</p>
                                                <ul class="mb-0 ps-3">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @php
                                            $hasOldSuccessfulAttempt = collect(old('ssd_attempts', []))->contains(function ($attempt) {
                                                return strtolower(data_get($attempt, 'status', '')) === 'success';
                                            });
                                        @endphp

                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" class="btn btn-secondary" onclick="goToTab('status')">
                                                <i class="fa fa-arrow-left"></i> Kembali
                                            </button>
                                            <button type="submit" class="btn btn-primary" id="selesaiButton" {{ $hasOldSuccessfulAttempt ? '' : 'disabled' }}>
                                                <i class="fa fa-check"></i> Selesai
                                            </button>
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
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabLinks = Array.from(document.querySelectorAll('#pengesahanGATabs .nav-link'));
    const activeTabInput = document.getElementById('activeTabInput');

    const tindakanForm = document.getElementById('tindakanForm');
    const selesaiButton = document.getElementById('selesaiButton');
    const attemptsContainer = document.getElementById('ssdAttemptsContainer');
    const fallbackAttempts = @json(array_values((array) old('ssd_attempts', [])));

    const gatherCetakanAttempts = () => {
        const cetakan = window.Cetakan || {};
        const states = cetakan.states || {};
        const attempts = [];

        Object.values(states).forEach((state) => {
            const stateAttempts = state?.attempts || [];
            stateAttempts.forEach((attempt) => {
                attempts.push({
                    wrapId: state?.wrapId || null,
                    type: state?.type || null,
                    number: state?.number || null,
                    ssd_no: attempt?.ssd_no || '',
                    status: attempt?.status || '',
                    attempt: attempt?.attempt || null,
                    timestamp: attempt?.timestamp || null,
                    reason: attempt?.reason || null,
                    note: attempt?.note || null,
                });
            });
        });

        if (!attempts.length && fallbackAttempts.length) {
            fallbackAttempts.forEach((attempt) => {
                attempts.push({
                    ssd_no: attempt?.ssd_no || '',
                    status: attempt?.status || '',
                });
            });
        }

        return attempts;
    };

    const hasSuccessfulAttempt = () =>
        gatherCetakanAttempts().some((attempt) => (attempt.status || '').toLowerCase() === 'success');

    const updateSelesaiState = () => {
        if (selesaiButton) {
            selesaiButton.disabled = !hasSuccessfulAttempt();
        }
    };

    document.addEventListener('cetakan:state-changed', updateSelesaiState);
    updateSelesaiState();

    if (tindakanForm && attemptsContainer) {
        tindakanForm.addEventListener('submit', function (event) {
            const attempts = gatherCetakanAttempts();
            const hasSuccess = attempts.some((attempt) => (attempt.status || '').toLowerCase() === 'success');

            if (!attempts.length || !hasSuccess) {
                event.preventDefault();
                window.alert('Sila rekod percubaan cetakan yang berjaya sebelum menghantar.');
                if (selesaiButton) {
                    selesaiButton.disabled = true;
                    selesaiButton.focus();
                }
                return;
            }

            attemptsContainer.innerHTML = '';

            attempts.forEach((attempt, index) => {
                ['ssd_no', 'status'].forEach((field) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `ssd_attempts[${index}][${field}]`;
                    input.value = attempt[field] ?? '';
                    attemptsContainer.appendChild(input);
                });
            });
        });
    }

    tabLinks.forEach(link => {
        link.addEventListener('shown.bs.tab', function (event) {
            const href = event.target.getAttribute('href');
            if (href && activeTabInput) {
                activeTabInput.value = href.replace('#', '');
            }
        });
    });

    window.goToTab = function (tabId) {
        const targetLink = document.querySelector(`#pengesahanGATabs .nav-link[href="#${tabId}"]`);
        if (targetLink) {
            const tab = new bootstrap.Tab(targetLink);
            tab.show();
        }
    };
});
</script>
@endpush




