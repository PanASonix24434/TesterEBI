@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        #app-content {
            background-color: #3c2387!important;
        }
        .corporate-navbar {
            margin-bottom: 0 !important;
        }

        /* Breadcrumb separator styling */
        .breadcrumb-item + .breadcrumb-item::before {
            color: white !important;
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
    </style>
@endpush

@php
    $id = request()->route('id');
@endphp
@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <div class="mb-5">
                            <h3 class="mb-0" style="color:white;">Permohonan Perolehan Lesen Vesel Dan Peralatan Menangkap Ikan C2/C3/Angkut</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('kpv0102.permohonanLesenVesel.internal.index') }}" style="color:white;">Senarai
                                            Permohonan</a></li>
                                    <li class="breadcrumb-item active" aria-current="page" style="color:white;">Permohonan Baru</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card mb-10">
                                <div class="tab-content p-4">
                                    <div class="tab-pane fade show active">
                                        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="/" aria-disabled="true" aria-selected="false"role="tab"
                                                    aria-controls="application-info">
                                                    Maklumat Pemohon
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Maklumat
                                                    Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Dokumen
                                                    Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Status
                                                    Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link active" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Tindakan</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="application" role="tabpanel"
                                                aria-labelledby="document-tab">
                                                <form method="POST"
                                                    action="{{ route('kpv0102.permohonanLesenVesel.internal.interview.result.update', $id) }}"
                                                    id="applicationForm" novalidate enctype="multipart/form-data">
                                                    @csrf
                                                    @include('app.vessel_license_reviewer.partials.interview_result')
                                                    <div class="row">
                                                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                                            <a href="{{ route('kpv0102.permohonanLesenVesel.internal.review.status', ['id' => $id]) }}"
                                                                class="btn btn-info btn-sm me-4">
                                                                Kembali
                                                            </a>
                                                            @if ($application->status != 9)
                                                                <button type="button" class="btn btn-secondary btn-sm"
                                                                    id="btnSave">
                                                                    Hantar
                                                                </button>
                                                            @else
                                                                <a href="{{ route('kpv0102.permohonanLesenVesel.internal.index') }}"
                                                                    class="btn btn-info btn-sm me-4">
                                                                    Simpan
                                                                </a>
                                                            @endif
                                                        </div>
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
        </div>
    </div>

    @include('app.vessel_license_applicant.partials.toast')
    @include('app.vessel_license_applicant.partials.confirm-modal')
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('applicationForm');
            const submitButton = document.getElementById('btnSave');

            function clearValidation() {
                form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                form.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
            }

            function validateForm() {
                clearValidation();
                let valid = true;

                const othersFile = document.getElementById('meeting_result');
                const existingFile = {{ !empty($document?->others) ? 'true' : 'false' }};
                if (!othersFile.value && !existingFile) {
                    valid = false;
                    othersFile.classList.add('is-invalid');
                    const feedback = othersFile.closest('.mb-3')?.querySelector('.invalid-feedback');
                    if (feedback) feedback.textContent = 'Sila muat naik fail keputusan mesyuarat.';
                }

                const vesselRadios = form.querySelectorAll('.decision-radio');
                const vesselIds = new Set();
                vesselRadios.forEach(radio => vesselIds.add(radio.dataset.vesselId));

                vesselIds.forEach(vesselId => {
                    const selected = form.querySelector(`input[name="is_passed_${vesselId}"]:checked`);
                    if (!selected) {
                        valid = false;
                        const radios = form.querySelectorAll(`input[name="is_passed_${vesselId}"]`);
                        radios.forEach(r => r.classList.add('is-invalid'));
                    } else if (selected.value === 'false') {
                        const ulasan = document.getElementById(`ulasan_text_${vesselId}`);
                        if (!ulasan.value.trim()) {
                            valid = false;
                            ulasan.classList.add('is-invalid');
                            const feedback = ulasan.nextElementSibling;
                            if (feedback && feedback.classList.contains('invalid-feedback')) {
                                feedback.textContent =
                                    'Sila masukkan ulasan bagi keputusan Tidak Diluluskan.';
                            }
                        }
                    }
                });

                return valid;
            }

            submitButton.addEventListener('click', function(e) {
                e.preventDefault();
                if (validateForm()) {
                    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
                    const modalText = document.querySelector('#confirmModal .modal-body');
                    modalText.textContent = 'Adakah anda pasti untuk menyimpan keputusan temuduga ini?';
                    const confirmBtn = document.getElementById('modalConfirmBtn');
                    const newConfirmBtn = confirmBtn.cloneNode(true);
                    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);
                    newConfirmBtn.addEventListener('click', function() {
                        modal.hide();
                        form.submit();
                    });
                    modal.show();
                } else {
                    const firstInvalid = form.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstInvalid.focus();
                    }
                }
            });

            form.querySelectorAll('.decision-radio, textarea[id^="ulasan_text_"], #others').forEach(field => {
                field.addEventListener('input', () => {
                    field.classList.remove('is-invalid');
                    const feedback = field.closest('.mb-3')?.querySelector('.invalid-feedback') ||
                        field.nextElementSibling;
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.textContent = '';
                    }
                });
            });

            @if (session('step1_completed'))
                const tab2 = document.getElementById('application-info-tab');
                if (tab2) {
                    tab2.classList.remove('disabled');
                    tab2.removeAttribute('tabindex');
                    tab2.setAttribute('aria-disabled', 'false');
                }
                const bootstrapTab = new bootstrap.Tab(tab2);
                bootstrapTab.show();
            @endif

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
    </script>
@endpush
