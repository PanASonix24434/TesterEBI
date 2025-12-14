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

        /* Static display input look */
        .form-control-static {
            padding: 0.375rem 0.75rem;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            min-height: 38px;
            display: flex;
            align-items: center;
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
                            <h3 class="mb-0">Semakan Bayaran Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Khas</h3>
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
                            $activeTab = $activeTab ?? 'pemohon';
                        @endphp
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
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
                                    <div class="card-body">
                                        @php
                                            $reviewStatus = old('review_status', optional($log)->review_flag);
                                            $isReviewLengkap = (string) $reviewStatus === '1';
                                            $isReviewTidakLengkap = (string) $reviewStatus === '0';
                                            $ulasanValue = old('ulasan', optional($log)->remarks);
                                        @endphp

                                        <form method="POST"
                                            action="{{ route('special-vessel-application-new.semakan-pengesahan.submit') }}">
                                            @csrf
                                            <input type="hidden" name="uuid" value="{{ $application->uuid }}">
                                            <input type="hidden" name="id" value="{{ $application->id }}">

                                            <h5 class="fw-bold mb-0 text-primary">Tindakan: Pengesahan Resit Pembayaran</h5>
                                            <small class="text-muted">Semakan &amp; Pengesahan Resit Pembayaran</small>
                                            <hr class="border-primary">

                                            @php
                                                $receiptRecords = collect($receipts ?? [])
                                                    ->filter()
                                                    ->flatten(1)
                                                    ->values();

                                                if ($receiptRecords->isEmpty() && isset($payment)) {
                                                    $receiptRecords = collect([$payment]);
                                                }

                                                $totalAmount = $receiptRecords->reduce(function ($carry, $receipt) {
                                                    $items = collect($receipt->lineItems ?? $receipt->items ?? $receipt->paymentInfo ?? []);

                                                    return $carry + $items->sum(function ($item) {
                                                        return (float) ($item->amount ?? 0);
                                                    });
                                                }, 0);
                                            @endphp

                                            @php
                                                $receiptCount = $receiptRecords->count();
                                            @endphp

                                            @if($receiptRecords->isEmpty())
                                                <div class="alert alert-info mb-3">Tiada maklumat resit yang direkodkan.</div>
                                            @else
                                                @if($receiptCount > 1)
                                                    <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                                            id="prevReceiptBtn" disabled>
                                                            <i class="fa fa-chevron-left"></i> Resit Sebelumnya
                                                        </button>
                                                        <div class="fw-semibold text-center flex-grow-1">
                                                            Resit <span id="receiptPositionLabel">1</span> / {{ $receiptCount }}
                                                        </div>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                                            id="nextReceiptBtn">
                                                            Resit Seterusnya <i class="fa fa-chevron-right"></i>
                                                        </button>
                                                    </div>
                                                @endif

                                                <div id="receiptViewer">
                                                    @foreach($receiptRecords as $receiptIndex => $receipt)
                                                        @php
                                                            $lineItems = collect($receipt->lineItems ?? $receipt->items ?? $receipt->paymentInfo ?? []);
                                                            $receiptTotal = $lineItems->sum(function ($item) {
                                                                return (float) ($item->amount ?? 0);
                                                            });

                                                            $rawDate = $receipt->receipt_date ?? $receipt->created_at ?? null;
                                                            $resitDateFormatted = '-';

                                                            if ($rawDate) {
                                                                try {
                                                                    $resitDateFormatted = \Illuminate\Support\Carbon::parse($rawDate)->format('d/m/Y');
                                                                } catch (\Throwable $th) {
                                                                    $resitDateFormatted = is_string($rawDate) ? $rawDate : '-';
                                                                }
                                                            }

                                                            $resitUrl = $receipt->resit_pic_path ? Storage::url($receipt->resit_pic_path) : null;
                                                            $receiptOwner = optional($receipt->creator)->name ?? '-';
                                                        @endphp

                                                        <div class="mb-3 rounded border receipt-entry {{ $receiptCount > 1 && $receiptIndex !== 0 ? 'd-none' : '' }}"
                                                            data-receipt-index="{{ $receiptIndex }}">
                                                            <div class="bg-light border-bottom px-3 py-2">
                                                                <strong>Butiran Resit #{{ $receiptIndex + 1 }}</strong>
                                                            </div>
                                                            <div class="p-3">
                                                                <table class="table table-borderless mb-0">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td class="table-primary col-md-4">No. Resit</td>
                                                                            <td>{{ $receipt->resit_no ?? '-' }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-primary">Tarikh Resit</td>
                                                                            <td>{{ $resitDateFormatted }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-primary">Nama Penerima Bayaran</td>
                                                                            <td>{{ $receiptOwner }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-primary">Lampiran Resit</td>
                                                                            <td>
                                                                                @if($resitUrl)
                                                                                    <a href="{{ $resitUrl }}"
                                                                                        class="btn btn-sm btn-primary" target="_blank">
                                                                                        <i class="fa fa-file"></i> Lihat
                                                                                    </a>
                                                                                @else
                                                                                    <span class="text-muted">Tiada lampiran.</span>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="table-primary">Jumlah (RM)</td>
                                                                            <td>{{ number_format($receiptTotal, 2) }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div class="border-top px-3 py-2">
                                                                <h6 class="fw-bold mb-0">Senarai Item</h6>
                                                            </div>
                                                            <div class="p-3 pt-0">
                                                                <div class="table-responsive">
                                                                    <table class="table table-borderless align-middle mb-0">
                                                                        <thead class="table-primary">
                                                                            <tr>
                                                                                <th style="width: 60px;">Bil.</th>
                                                                                <th>Item / Perihal</th>
                                                                                <th style="width: 200px;">Amaun (RM)</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @forelse($lineItems as $item)
                                                                                <tr>
                                                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                                                    <td>{{ $item->items ?? $item->item ?? '-' }}</td>
                                                                                    <td>{{ number_format((float) ($item->amount ?? 0), 2) }}
                                                                                    </td>
                                                                                </tr>
                                                                            @empty
                                                                                <tr>
                                                                                    <td colspan="3" class="text-center text-muted">Tiada
                                                                                        maklumat bayaran.</td>
                                                                                </tr>
                                                                            @endforelse
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="d-flex justify-content-end mb-3">
                                                    <div class="text-end">
                                                        <div class="fw-bold">Jumlah Keseluruhan (RM)</div>
                                                        <div>{{ number_format($totalAmount, 2) }}</div>
                                                    </div>
                                                </div>
                                            @endif

                                            <hr class="mb-3">

                                            <div class="mb-3">
                                                <label class="fw-bold mb-0">Semakan <span
                                                        class="text-danger">*</span></label><br>
                                                <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                                            </div>
                                            <div class="d-flex flex-wrap gap-4 mb-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="review_status"
                                                        id="review_status_complete" value="1" {{ $isReviewLengkap ? 'checked' : '' }} required>
                                                    <label class="form-check-label"
                                                        for="review_status_complete">Lengkap</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="review_status"
                                                        id="review_status_incomplete" value="0" {{ $isReviewTidakLengkap ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="review_status_incomplete">Tidak
                                                        Lengkap</label>
                                                </div>
                                            </div>

                                            {{-- <div id="reviewFeedbackIndicator"
                                                class="alert {{ $isReviewLengkap ? 'alert-success' : ($isReviewTidakLengkap ? 'alert-danger' : 'alert-secondary') }} py-2 px-3 mb-4"
                                                role="alert">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span
                                                        class="badge {{ $isReviewLengkap ? 'bg-success' : ($isReviewTidakLengkap ? 'bg-danger' : 'bg-secondary') }}"
                                                        id="reviewFeedbackBadge">
                                                        {{ $isReviewLengkap ? 'Positif' : ($isReviewTidakLengkap ? 'Negatif'
                                                        : 'Maklum Balas') }}
                                                    </span>
                                                    <span id="reviewFeedbackMessage">
                                                        {{ $isReviewLengkap ? 'Semakan lengkap menandakan maklum balas
                                                        positif.' : ($isReviewTidakLengkap ? 'Semakan tidak lengkap
                                                        menandakan maklum balas negatif.' : 'Pilih salah satu status untuk
                                                        melihat maklum balas.') }}
                                                    </span>
                                                </div>
                                            </div> --}}
                                            <div id="pengesahanSection"
                                                style="display: {{ $isReviewLengkap ? 'block' : 'none' }};">
                                                <div class="mb-3">
                                                    <label class="fw-bold mb-0">Pengesahan Bayaran <span
                                                            class="text-danger">*</span></label><br>
                                                    <small class="text-muted">Sila pilih status pengesahan bayaran</small>
                                                </div>
                                                <div class="d-flex flex-wrap gap-4 mb-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="payment_confirmation" id="payment_confirmation_valid"
                                                            value="1" {{ old('payment_confirmation') === '1' ? 'checked' : '' }} {{ $isReviewLengkap ? 'required' : '' }}>
                                                        <label class="form-check-label"
                                                            for="payment_confirmation_valid">Sah</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="payment_confirmation" id="payment_confirmation_invalid"
                                                            value="0" {{ old('payment_confirmation') === '0' ? 'checked' : '' }} {{ $isReviewLengkap ? 'required' : '' }}>
                                                        <label class="form-check-label"
                                                            for="payment_confirmation_invalid">Tidak Sah</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3" id="ulasan-container"
                                                style="display: {{ $isReviewTidakLengkap ? 'block' : 'none' }};">
                                                <label for="ulasan" class="fw-bold mb-0">Ulasan <span
                                                        class="text-danger">*</span></label><br>
                                                <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan
                                                    ini</small>
                                                <textarea class="form-control mt-2" id="ulasan" name="ulasan" rows="3" {{ $isReviewTidakLengkap ? 'required' : '' }}>{{ $ulasanValue }}</textarea>
                                            </div>

                                            <div class="d-flex justify-content-between mt-4">
                                                <button type="button" class="btn btn-secondary" onclick="goToTab('status')">
                                                    <i class="fa fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fa fa-check"></i> Hantar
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
            const receiptViewer = document.getElementById('receiptViewer');
            const receiptEntries = receiptViewer ? Array.from(receiptViewer.querySelectorAll('.receipt-entry')) : [];
            const prevReceiptBtn = document.getElementById('prevReceiptBtn');
            const nextReceiptBtn = document.getElementById('nextReceiptBtn');
            const receiptPositionLabel = document.getElementById('receiptPositionLabel');
            let activeReceiptIndex = 0;

            function updateReceiptNavigation() {
                if (!receiptEntries.length) {
                    return;
                }

                receiptEntries.forEach((entry, index) => {
                    if (index === activeReceiptIndex) {
                        entry.classList.remove('d-none');
                    } else {
                        entry.classList.add('d-none');
                    }
                });

                if (receiptPositionLabel) {
                    receiptPositionLabel.textContent = activeReceiptIndex + 1;
                }

                if (prevReceiptBtn) {
                    prevReceiptBtn.disabled = activeReceiptIndex === 0;
                }

                if (nextReceiptBtn) {
                    nextReceiptBtn.disabled = activeReceiptIndex === receiptEntries.length - 1;
                }
            }

            if (receiptEntries.length > 0) {
                updateReceiptNavigation();
            }

            if (prevReceiptBtn && nextReceiptBtn && receiptEntries.length > 1) {
                prevReceiptBtn.addEventListener('click', function () {
                    if (activeReceiptIndex > 0) {
                        activeReceiptIndex -= 1;
                        updateReceiptNavigation();
                    }
                });

                nextReceiptBtn.addEventListener('click', function () {
                    if (activeReceiptIndex < receiptEntries.length - 1) {
                        activeReceiptIndex += 1;
                        updateReceiptNavigation();
                    }
                });
            }

            const hiddenInput = document.getElementById('activeTabInput');
            const tabLinks = document.querySelectorAll('#myTab .nav-link');

            tabLinks.forEach(link => {
                link.addEventListener('shown.bs.tab', function (event) {
                    const tabId = event.target.getAttribute('href').replace('#', '');
                    if (hiddenInput) {
                        hiddenInput.value = tabId;
                    }
                });
            });

            window.goToTab = function (tabId) {
                const tabLink = document.querySelector(`#myTab .nav-link[href="#${tabId}"]`);
                if (tabLink) {
                    const tab = new bootstrap.Tab(tabLink);
                    tab.show();
                }
            };

            const ulasanContainer = document.getElementById('ulasan-container');
            const ulasanTextarea = document.getElementById('ulasan');
            const radioLengkap = document.getElementById('review_status_complete');
            const radioTidakLengkap = document.getElementById('review_status_incomplete');
            const pengesahanSection = document.getElementById('pengesahanSection');
            const pengesahanRadios = document.querySelectorAll('input[name="payment_confirmation"]');

            const feedbackIndicator = document.getElementById('reviewFeedbackIndicator');
            const feedbackBadge = document.getElementById('reviewFeedbackBadge');
            const feedbackMessage = document.getElementById('reviewFeedbackMessage');

            function setPengesahanRequired(isRequired) {
                pengesahanRadios.forEach(radio => {
                    if (isRequired) {
                        radio.setAttribute('required', 'required');
                    } else {
                        radio.removeAttribute('required');
                        radio.checked = false;
                    }
                });
            }

            function syncReviewState() {
                const isLengkap = radioLengkap ? radioLengkap.checked : false;
                const isTidakLengkap = radioTidakLengkap ? radioTidakLengkap.checked : false;

                if (pengesahanSection) {
                    pengesahanSection.style.display = isLengkap ? 'block' : 'none';
                    setPengesahanRequired(isLengkap);
                }

                if (ulasanContainer && ulasanTextarea) {
                    ulasanContainer.style.display = isTidakLengkap ? 'block' : 'none';
                    ulasanTextarea.required = isTidakLengkap;
                }

                if (feedbackIndicator && feedbackBadge && feedbackMessage) {
                    if (isLengkap) {
                        feedbackIndicator.classList.remove('alert-danger', 'alert-secondary');
                        feedbackIndicator.classList.add('alert-success');
                        feedbackBadge.classList.remove('bg-danger', 'bg-secondary');
                        feedbackBadge.classList.add('bg-success');
                        feedbackBadge.textContent = 'Positif';
                        feedbackMessage.textContent = 'Semakan lengkap menandakan maklum balas positif.';
                    } else if (isTidakLengkap) {
                        feedbackIndicator.classList.remove('alert-success', 'alert-secondary');
                        feedbackIndicator.classList.add('alert-danger');
                        feedbackBadge.classList.remove('bg-success', 'bg-secondary');
                        feedbackBadge.classList.add('bg-danger');
                        feedbackBadge.textContent = 'Negatif';
                        feedbackMessage.textContent = 'Semakan tidak lengkap menandakan maklum balas negatif.';
                    } else {
                        feedbackIndicator.classList.remove('alert-success', 'alert-danger');
                        feedbackIndicator.classList.add('alert-secondary');
                        feedbackBadge.classList.remove('bg-success', 'bg-danger');
                        feedbackBadge.classList.add('bg-secondary');
                        feedbackBadge.textContent = 'Maklum Balas';
                        feedbackMessage.textContent = 'Pilih salah satu status untuk melihat maklum balas.';
                    }
                }
            }

            if (radioLengkap) {
                radioLengkap.addEventListener('change', syncReviewState);
            }

            if (radioTidakLengkap) {
                radioTidakLengkap.addEventListener('change', syncReviewState);
            }

            syncReviewState();
        });
    </script>
@endpush