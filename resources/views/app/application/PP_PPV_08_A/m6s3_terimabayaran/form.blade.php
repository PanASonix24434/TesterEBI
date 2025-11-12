@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Layout helpers */
        .form-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .form-group {
            flex: 1;
        }

        .form-label {
            font-weight: 600;
        }

        /* Applicant info */
        .applicant-info-item {
            margin-bottom: 15px;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }

        .info-value {
            color: #212529;
            margin-bottom: 0;
        }

        /* File input label alignment */
        .custom-file-label {
            overflow: hidden;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-6">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Maklumat Resit Bayaran Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - FA(D)</small>
                        </div>
                    </div>


                    <div class="col-md-6"></div>
                </div>

                <!-- Applicant Information Card -->
                @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                <!-- Main Content Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Resit Bayaran</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $activeTab = $activeTab ?? 'pemohon';
                        @endphp

                        <!-- Tab headers -->
                        <ul class="nav nav-tabs" id="reviewTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'pemohon' ? 'active' : '' }}" id="pemohon-tab"
                                    data-bs-toggle="tab" href="#pemohon" role="tab" aria-controls="pemohon"
                                    aria-selected="{{ $activeTab === 'pemohon' ? 'true' : 'false' }}">Pemohon</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'vesel' ? 'active' : '' }}" id="vesel-tab"
                                    data-bs-toggle="tab" href="#vesel" role="tab" aria-controls="vesel"
                                    aria-selected="{{ $activeTab === 'vesel' ? 'true' : 'false' }}">Vesel</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'permohonan' ? 'active' : '' }}" id="permohonan-tab"
                                    data-bs-toggle="tab" href="#permohonan" role="tab" aria-controls="permohonan"
                                    aria-selected="{{ $activeTab === 'permohonan' ? 'true' : 'false' }}">Permohonan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'dokumen' ? 'active' : '' }}" id="dokumen-tab"
                                    data-bs-toggle="tab" href="#dokumen" role="tab" aria-controls="dokumen"
                                    aria-selected="{{ $activeTab === 'dokumen' ? 'true' : 'false' }}">Dokumen</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'kesalahan' ? 'active' : '' }}" id="kesalahan-tab"
                                    data-bs-toggle="tab" href="#kesalahan" role="tab" aria-controls="kesalahan"
                                    aria-selected="{{ $activeTab === 'kesalahan' ? 'true' : 'false' }}">Rekod Kesalahan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'lpi' ? 'active' : '' }}" id="lpi-tab"
                                    data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi"
                                    aria-selected="{{ $activeTab === 'lpi' ? 'true' : 'false' }}">Laporan LPI</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'laporanKejuruteraan' ? 'active' : '' }}"
                                    id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan" role="tab"
                                    aria-controls="laporanKejuruteraan"
                                    aria-selected="{{ $activeTab === 'laporanKejuruteraan' ? 'true' : 'false' }}">Laporan
                                    Kejuruteraan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'status' ? 'active' : '' }}" id="status-tab"
                                    data-bs-toggle="tab" href="#status" role="tab" aria-controls="status"
                                    aria-selected="{{ $activeTab === 'status' ? 'true' : 'false' }}">Status Permohonan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'tindakan' ? 'active' : '' }}" id="tindakan-tab"
                                    data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan"
                                    aria-selected="{{ $activeTab === 'tindakan' ? 'true' : 'false' }}">Tindakan</a>
                            </li>
                        </ul>

                        <div id="reviewForm">
                            <input type="hidden" id="activeTabInput" name="active_tab" form="form" value="{{ $activeTab }}">

                            <div class="tab-content mt-3" id="pengesahanGATabContent">
                                <div class="tab-pane fade {{ $activeTab === 'pemohon' ? 'show active' : '' }}" id="pemohon"
                                    role="tabpanel" aria-labelledby="pemohon-tab">
                                    <div class="card-body">
                                        @include('app.application.PP_PPV_08_A.partials.tab.pemilik.skrin_1')

                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="button" class="btn btn-primary" onclick="goToTab('vesel')">
                                                <i class="fa fa-arrow-right"></i> Seterusnya
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade {{ $activeTab === 'vesel' ? 'show active' : '' }}" id="vesel"
                                    role="tabpanel" aria-labelledby="vesel-tab">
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

                                <div class="tab-pane fade {{ $activeTab === 'permohonan' ? 'show active' : '' }}"
                                    id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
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

                                <div class="tab-pane fade {{ $activeTab === 'dokumen' ? 'show active' : '' }}" id="dokumen"
                                    role="tabpanel" aria-labelledby="dokumen-tab">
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

                                <div class="tab-pane fade {{ $activeTab === 'kesalahan' ? 'show active' : '' }}"
                                    id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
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

                                <div class="tab-pane fade {{ $activeTab === 'lpi' ? 'show active' : '' }}" id="lpi"
                                    role="tabpanel" aria-labelledby="lpi-tab">
                                    <div class="card-body">
                                        @include('app.application.PP_PPV_08_A.partials.tab.rekodLPI.skrin_1')

                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" class="btn btn-secondary" onclick="goToTab('kesalahan')">
                                                <i class="fa fa-arrow-left"></i> Kembali
                                            </button>
                                            <button type="button" class="btn btn-primary"
                                                onclick="goToTab('laporanKejuruteraan')">
                                                <i class="fa fa-arrow-right"></i> Seterusnya
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade {{ $activeTab === 'laporanKejuruteraan' ? 'show active' : '' }}"
                                    id="laporanKejuruteraan" role="tabpanel" aria-labelledby="laporanKejuruteraan-tab">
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

                                <div class="tab-pane fade {{ $activeTab === 'status' ? 'show active' : '' }}" id="status"
                                    role="tabpanel" aria-labelledby="status-tab">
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
                                                                <div class="border rounded p-2 bg-light">{{ $log->remarks ?? '-' }}
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="alert alert-info">Tiada log permohonan ditemui.</div>
                                        @endif

                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" class="btn btn-secondary"
                                                onclick="goToTab('laporanKejuruteraan')">
                                                <i class="fa fa-arrow-left"></i> Kembali
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="goToTab('tindakan')">
                                                <i class="fa fa-arrow-right"></i> Seterusnya
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade {{ $activeTab === 'tindakan' ? 'show active' : '' }}"
                                    id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                    {{-- <div class="card-body">
                                        <h6 class="section-title text-primary fw-bold mb-3">Terimaan Bayaran</h6> --}}
                                        <form id="form" method="POST" enctype="multipart/form-data"
                                            action="{{ route('special-vessel-application-new.resit-pemasangan-tinplate.submit') }}">
                                            @csrf
                                            <input type="hidden" name="uuid" value="{{ $application->id }}">
                                            <div class="card-body p-0">
                                                @include('app.application.PP_PPV_08_A.partials.tab.tindakan.skrin_resit_bayaran', ['paymentItems' => $paymentItems])

                                                @php
                                                    $currentSequence = (string) ($application->sequence_no ?? '');
                                                @endphp

                                                @if($currentSequence === '141' && !empty($negativeFeedbackLog?->remarks))
                                                    <div class="alert alert-warning mt-4" role="alert">
                                                        {{-- <h6 class="alert-heading mb-2">Ulasan Semakan &amp; Sokongan</h6>
                                                        --}}
                                                        <h6 class="alert-heading mb-2">Ulasan Pengesahan Bayaran</h6>
                                                        <p class="mb-0">{{ $negativeFeedbackLog->remarks }}</p>
                                                    </div>
                                                @endif

                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div
                                                            class="d-flex justify-content-between align-items-start gap-2 mt-3 flex-wrap">
                                                            <button type="button" class="btn btn-secondary btn-sm"
                                                                onclick="goToTab('status')">
                                                                <i class="fa fa-arrow-left"></i> Kembali
                                                            </button>
                                                            <div
                                                                class="d-flex flex-column align-items-end gap-2 flex-grow-1 flex-md-grow-0">
                                                                @if (session('success'))
                                                                    <div class="alert alert-success mb-0 w-100 text-start">
                                                                        {{ session('success') }}
                                                                    </div>
                                                                @endif

                                                                @if (session('error'))
                                                                    <div class="alert alert-danger mb-0 w-100 text-start">
                                                                        {{ session('error') }}
                                                                    </div>
                                                                @endif

                                                                @if ($errors->any())
                                                                    <div class="alert alert-danger mb-0 w-100 text-start">
                                                                        <ul class="mb-0 ps-3">
                                                                            @foreach ($errors->all() as $error)
                                                                                <li>{{ $error }}</li>
                                                                            @endforeach
                                                                        </ul>
                                                                    </div>
                                                                @endif

                                                                <div class="d-flex gap-2 flex-wrap justify-content-end">
                                                                    <a href="{{ route('special-vessel-application-new.resit-pemasangan-tinplate.index') }}"
                                                                        class="btn btn-info btn-sm"><i
                                                                            class="fas fa-arrow-left"></i> Kembali</a>
                                                                    <button id="btnSubmit" type="submit" name="action"
                                                                        value="submit" class="btn btn-secondary btn-sm"
                                                                        onclick="return confirm('Hantar Maklumat Bayaran?')">
                                                                        <i class="fas fa-paper-plane"></i> Hantar
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        {{--
                                    </div> --}}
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
    <script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
    <script type="text/javascript">
        window.goToTab = function (tabId) {
            if (typeof bootstrap === 'undefined' || !bootstrap.Tab) {
                return;
            }

            var tabTrigger = document.querySelector('#reviewTabs a[href="#' + tabId + '"]');
            if (tabTrigger) {
                var tab = new bootstrap.Tab(tabTrigger);
                tab.show();
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('#reviewTabs a[data-bs-toggle="tab"]').forEach(function (tabEl) {
                tabEl.addEventListener('shown.bs.tab', function (event) {
                    var targetId = event.target.getAttribute('href');
                    if (!targetId) {
                        return;
                    }
                    var activeInput = document.getElementById('activeTabInput');
                    if (activeInput) {
                        activeInput.value = targetId.replace('#', '');
                    }
                });
            });

            var form = document.getElementById('form');
            var submitButton = document.getElementById('btnSubmit');
            if (!form) {
                console.error('Borang resit pemasangan tidak dijumpai semasa inisialisasi skrip.');
                return;
            }

            if (submitButton) {
                submitButton.addEventListener('click', function () {
                    console.debug('Butang "Hantar" ditekan untuk borang resit pemasangan.', {
                        timestamp: new Date().toISOString()
                    });
                });
            } else {
                console.warn('Butang "Hantar" untuk borang resit pemasangan tidak dijumpai.');
            }

            form.addEventListener('submit', function (event) {
                var errors = [];
                var receiptNo = document.getElementById('paymentReceiptNo');
                var receiptFile = document.getElementById('paymentReceipt');
                var receiptItems = form.querySelectorAll('input[name="item_id[]"]');

                if (!receiptNo || receiptNo.value.trim() === '') {
                    errors.push('No. resit perlu diisi.');
                }

                if (!receiptFile || !receiptFile.value) {
                    errors.push('Fail resit perlu dipilih.');
                }

                if (!receiptItems.length) {
                    errors.push('Sekurang-kurangnya satu item resit perlu direkodkan.');
                }

                if (errors.length) {
                    event.preventDefault();
                    console.error('Penghantaran borang resit dibatalkan kerana maklumat tidak lengkap.', {
                        errors: errors
                    });
                    alert('Maklumat resit belum lengkap:\n- ' + errors.join('\n- '));
                    return;
                }

                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                    var invalidElements = Array.prototype.slice.call(form.querySelectorAll(':invalid')).map(function (el) {
                        return {
                            name: el.getAttribute('name') || el.id || el.tagName,
                            validationMessage: el.validationMessage
                        };
                    });
                    console.error('Penghantaran borang resit dibatalkan kerana medan tidak sah.', {
                        invalidElements: invalidElements
                    });
                    return;
                }

                console.info('Borang resit bayaran lulus semakan awal dan sedang dihantar.', {
                    itemsCount: receiptItems.length
                });

                try {
                    sessionStorage.removeItem('draft:receipts:v2');
                } catch (error) {
                    console.warn('Gagal mengosongkan draf resit selepas penghantaran.', error);
                }
            }, true);
        });

        bsCustomFileInput.init();

        var msg = '{{ Session::get('alert') }}';
        var exist = '{{ Session::has('alert') }}';
        if (exist) {
            alert(msg);
        }
        var msg2 = '{{ Session::get('alert2') }}';
        var exist2 = '{{ Session::has('alert2') }}';
        if (exist2) {
            alert(msg2);
        }

    </script>
@endpush