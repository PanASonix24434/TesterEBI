@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        #app-content {
            background-color: #3c2387!important;
        }
        .corporate-navbar {
            margin-bottom: 0 !important;
        }

        /* Equal height cards */
        .row {
            display: flex;
            flex-wrap: wrap;
        }

        .row > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }

        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-body ul {
            flex: 1;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .table {
                font-size: 12px;
            }
        }
    </style>
@endpush
@php
    $date = \App\Http\Controllers\Vessel\VesselLicenseInterviewController::getDateDropdown();
@endphp
@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-5">
                            <h3 class="mb-0" style="color: white;">Senarai Temuduga</h3>
                        </div>
                    </div>
                </div>

                <div class="row mb-3 no-print">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form method="GET" action="{{ route('kpv0102.permohonanLesenVesel.internal.interview.list') }}">
                                    <div class="row align-items-end">
                                        <div class="col-md-4">
                                            <label for="date" class="form-label">Pilih Tarikh Temuduga:</label>
                                            <select class="form-select" id="date" name="date">
                                                <option value="">-- Semua Tarikh --</option>
                                                @foreach ($date as $d)
                                                    <option value="{{ $d['value'] }}"
                                                        {{ request('date') == $d['value'] ? 'selected' : '' }}>
                                                        {{ $d['label'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i> Tapis
                                            </button>
                                            <a href="{{ route('kpv0102.permohonanLesenVesel.internal.interview.list') }}"
                                                class="btn btn-secondary">
                                                <i class="fas fa-refresh"></i> Reset
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header"></div>
                                <div class="card-body" style="padding: 0%;">
                                    <div class="table-responsive">
                                        <table class="table mb-0 table-centered table-hover" id="interviewTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>No. Rujukan</th>
                                                    <th>Nama Syarikat/Enterprise</th>
                                                    <th>No. KP/Milik</th>
                                                    <th class="text-center">Tarikh Temuduga</th>
                                                    <th class="text-center">Masa Temuduga</th>
                                                    <th>Status</th>
                                                    <th>Ulasan</th>
                                                    <th class="no-print">Tindakan</th>
                                                </tr>
                                            </thead>
                                            @if ($interviews->isNotEmpty())
                                                <tbody>
                                                    @foreach ($interviews as $index => $i)
                                                        <tr>
                                                            <td>{{ $interviews->firstItem() + $index }}</td>
                                                            <td>{{ $i->application->ref_no ?? '-' }}</td>
                                                            <td>{{ $i->application->vessel_owner_name ?? '-' }}</td>
                                                            <td>{{ $i->application->user->profile->icno ?? '-' }}</td>
                                                            <td class="text-center">{{ $i->date->format('d-m-Y') ?? '-' }}
                                                            </td>
                                                            <td class="text-center">{{ $i->date->format('H:i') ?? '-' }}
                                                            </td>
                                                            <td>
                                                                {!! $i->application::renderStatusBadgeApplicant($i->application->status) !!}
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control ulasan-input"
                                                                    data-id="{{ $i->id }}"
                                                                    value="{{ $i->confirm_remarks ?? ($i->ulasan ?? '') }}"
                                                                    placeholder="Masukkan ulasan...">
                                                            </td>
                                                            <td class="no-print">
                                                                <div class="d-flex gap-1">
                                                                    @if (is_null($i->is_confirm))
                                                                        <form id="form-confirm-yes-{{ $i->id }}"
                                                                            action="{{ route('kpv0102.permohonanLesenVesel.internal.interview.confirm', ['id' => $i->id]) }}"
                                                                            method="POST" class="confirm-form">
                                                                            @csrf
                                                                            <input type="hidden" name="id"
                                                                                value="{{ $i->id }}">
                                                                            <input type="hidden" name="is_confirm"
                                                                                value="1">
                                                                            <button type="submit"
                                                                                class="btn btn-sm btn-success confirm-btn"
                                                                                data-message="Adakah anda pasti untuk mengesahkan temuduga ini?"
                                                                                data-button="Ya, Sahkan">
                                                                                <i class="fas fa-check"></i>
                                                                            </button>
                                                                        </form>

                                                                        <form id="form-confirm-no-{{ $i->id }}"
                                                                            action="{{ route('kpv0102.permohonanLesenVesel.internal.interview.confirm', ['id' => $i->id]) }}"
                                                                            method="POST" class="confirm-form">
                                                                            @csrf
                                                                            <input type="hidden" name="id"
                                                                                value="{{ $i->id }}">
                                                                            <input type="hidden" name="is_confirm"
                                                                                value="0">
                                                                            <button type="submit"
                                                                                class="btn btn-sm btn-danger confirm-btn"
                                                                                data-message="Adakah anda pasti untuk membatalkan temuduga ini?"
                                                                                data-button="Ya, Batalkan">
                                                                                <i class="fas fa-times"></i>
                                                                            </button>
                                                                        </form>
                                                                    @endif

                                                                    <a class="btn btn-sm btn-warning"
                                                                        href="{{ route('kpv0102.permohonanLesenVesel.internal.review.pemohon', $i->application->id) }}">
                                                                        <i class="fas fa-search"></i>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            @else
                                                <tbody>
                                                    <tr>
                                                        <td colspan="9" class="text-center">
                                                            {{ __('app.no_record_found') }}</td>
                                                    </tr>
                                                </tbody>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                                @if ($interviews->isNotEmpty())
                                    <div class="card-footer d-md-flex justify-content-between align-items-center no-print">
                                        <div class="col-md-8">
                                            <div class="table-responsive">
                                                {!! $interviews->appends(Request::except('page'))->render() !!}
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <span class="float-md-right">
                                                {{ __('app.table_info', ['first' => $interviews->firstItem(), 'last' => $interviews->lastItem(), 'total' => $interviews->total()]) }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                                <div class="card-footer no-print">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button type="button" class="btn btn-secondary" onclick="goBack()">Kembali</button>
                                        <button type="button" class="btn btn-primary"
                                            onclick="confirmUlasanSubmission()">Hantar</button>
                                        <button type="button" class="btn btn-info" onclick="printTable()"><i
                                                class="fas fa-print"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('app.vessel_license_applicant.partials.toast')
    @include('app.vessel_license_applicant.partials.confirm-modal')
@endsection

@push('scripts')
    <script type="text/javascript">
        let currentForm = null;
        let isUlasanSubmission = false;

        document.addEventListener('DOMContentLoaded', function() {
            $(document).on('input', "input[type=text]", function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });

            document.querySelectorAll('.confirm-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    currentForm = this.closest('form');
                    isUlasanSubmission = false;
                    const message = this.getAttribute('data-message') ||
                        'Adakah anda pasti ingin menyimpan maklumat ini?';
                    const btnText = this.getAttribute('data-button') || 'Ya, Simpan';
                    const modalBody = document.querySelector('#confirmModal .modal-body');
                    const modalBtn = document.getElementById('modalConfirmBtn');
                    if (modalBody) modalBody.textContent = message;
                    if (modalBtn) modalBtn.textContent = btnText;
                    const confirmModal = new bootstrap.Modal(document.getElementById(
                        'confirmModal'));
                    confirmModal.show();
                });
            });

            document.getElementById('modalConfirmBtn').addEventListener('click', function() {
                const confirmModal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
                confirmModal.hide();
                if (isUlasanSubmission) {
                    submitAllUlasan();
                    isUlasanSubmission = false;
                } else if (currentForm) {
                    currentForm.submit();
                    currentForm = null;
                }
            });

            var alertMsg = @json(session('alert'));
            var hasAlert = @json(session()->has('alert'));
            if (hasAlert && alertMsg) {
                var toastEl = document.getElementById('alertToast');
                var toastBody = document.getElementById('toastMessage');
                toastBody.textContent = alertMsg;
                var toast = new bootstrap.Toast(toastEl, {
                    delay: 3000
                });
                toast.show();
            }

            var errorMsg = @json(session('error'));
            var hasError = @json(session()->has('error'));
            if (hasError && errorMsg) {
                var errorToastEl = document.getElementById('errorToast');
                var errorToastMsg = document.getElementById('errorToastMessage');
                errorToastMsg.textContent = errorMsg;
                var errorToast = new bootstrap.Toast(errorToastEl, {
                    delay: 5000
                });
                errorToast.show();
            }

            var successMsg = @json(session('success'));
            var hasSuccess = @json(session()->has('success'));
            if (hasSuccess && successMsg) {
                var successToastEl = document.getElementById('successToast');
                var successToastMsg = document.getElementById('successToastMessage');
                successToastMsg.textContent = successMsg;
                var successToast = new bootstrap.Toast(successToastEl, {
                    delay: 3000
                });
                successToast.show();
            }
        });

        function goBack() {
            window.history.back();
        }

        function confirmUlasanSubmission() {
            isUlasanSubmission = true;
            const modalBody = document.querySelector('#confirmModal .modal-body');
            const modalBtn = document.getElementById('modalConfirmBtn');
            if (modalBody) modalBody.textContent = 'Adakah anda pasti ingin menyimpan semua ulasan ini?';
            if (modalBtn) modalBtn.textContent = 'Ya, Simpan';
            const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
            confirmModal.show();
        }

        function submitAllUlasan() {
            const ulasanInputs = document.querySelectorAll('.ulasan-input');
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('kpv0102.permohonanLesenVesel.internal.interview.ulasan') }}';
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);
            ulasanInputs.forEach(function(input) {
                const id = input.getAttribute('data-id');
                const ulasan = input.value;
                const inputField = document.createElement('input');
                inputField.type = 'hidden';
                inputField.name = `ulasan[${id}]`;
                inputField.value = ulasan;
                form.appendChild(inputField);
            });
            document.body.appendChild(form);
            form.submit();
        }

        function printTable() {
            window.print();
        }
    </script>
@endpush
