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

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <div class="mb-5">
                            <h3 class="mb-0" style="color: white;">Permohonan Perolehan Lesen Vesel Dan Peralatan Menangkap Ikan C2/C3/Angkut</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('kpv0102.permohonanLesenVesel.index') }}" style="color: white;">Senarai
                                            Permohonan</a></li>
                                    <li class="breadcrumb-item active" aria-current="page" style="color: white;">Permohonan Baru</li>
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
                                                <a class="nav-link disabled" id="application-tab" data-bs-toggle="tab"
                                                    href="#application" role="tab" aria-controls="application"
                                                    aria-selected="false">Maklumat Pemohon</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info-tab" role="tab"
                                                    aria-controls="application-info" aria-selected="false" tabindex="-1"
                                                    aria-disabled="true">Maklumat
                                                    Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="document-tab" data-bs-toggle="tab"
                                                    href="#document-tab" role="tab" aria-controls="document-tab"
                                                    aria-selected="true" tabindex="-1" aria-disabled="true">Dokumen</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Perakuan</a>
                                            </li>
                                            <?php if (!in_array($application->status, [0, 1, 2, 3])): ?>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Temuduga</a>
                                            </li>
                                            <?php endif; ?>
                                            <?php if (in_array($application->status, [11,12, 19])): ?>
                                            <li class="nav-item">
                                                <a class="nav-link active" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Keputusan
                                                    Temuduga</a>
                                            </li>
                                            <?php endif; ?>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="application" role="tabpanel"
                                                aria-labelledby="document-tab">
                                                <form method="POST"
                                                    action="{{ route('kpv0102.permohonanLesenVesel.application.result.update', ['id' => $id]) }}"
                                                    id="applicationForm" novalidate enctype="multipart/form-data">
                                                    @csrf
                                                    @include('app.vessel_license_applicant.partials.interview-result-update')
                                                    <div class="row">
                                                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                                            <a href="{{ route('kpv0102.permohonanLesenVesel.interview.view', ['id' => $id]) }}"
                                                                class="btn btn-info btn-sm">
                                                                Kembali
                                                            </a>
                                                            @if ($application->status == 13 || $application->status == 14)
                                                                <a href="{{ route('kpv0102.permohonanLesenVesel.index') }}"
                                                                    class="btn btn-info btn-sm">
                                                                    Seterusnya
                                                                </a>
                                                            @else
                                                                <button type="button" class="btn btn-secondary btn-sm"
                                                                    id="btnSave">
                                                                    </i> Hantar
                                                                </button>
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

            function validateDecisionRadio() {
                const radios = form.querySelectorAll('input[name="check_is_accepted"]');
                const isChecked = Array.from(radios).some(radio => radio.checked);

                radios.forEach(radio => {
                    radio.classList.remove('is-invalid');
                    let feedback = radio.closest('.form-check')?.querySelector('.invalid-feedback');
                    if (feedback) feedback.remove();
                });

                if (!isChecked) {
                    radios.forEach(radio => {
                        radio.classList.add('is-invalid');
                        let feedback = radio.closest('.form-check').querySelector('.invalid-feedback');
                        if (!feedback) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            feedback.textContent = 'Sila pilih salah satu pilihan ini.';
                            radio.closest('.form-check').appendChild(feedback);
                        }
                    });
                }

                return isChecked;
            }

            function validateRejectionDetails() {
                let isValid = true;
                const selectedRejection = document.querySelector('input[name="check_is_accepted"]:checked');
                if (selectedRejection && selectedRejection.value === '0') {
                    const vesselRows = document.querySelectorAll('#rejection-details tbody tr');

                    vesselRows.forEach((row, index) => {
                        const changeRadios = row.querySelectorAll(
                            `input[name="vessels[${index}][change_option]"]`);
                        const selectedRadio = Array.from(changeRadios).find(r => r.checked);

                        changeRadios.forEach(radio => {
                            radio.classList.remove('is-invalid');
                            const existingFeedback = radio.closest('.form-check')?.querySelector(
                                '.invalid-feedback');
                            if (existingFeedback) existingFeedback.remove();
                        });

                        if (!selectedRadio) {
                            isValid = false;
                            const firstRadio = changeRadios[0];
                            const feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            feedback.textContent = 'Sila pilih satu perubahan syarat.';
                            firstRadio.closest('.form-check').appendChild(feedback);
                            firstRadio.classList.add('is-invalid');
                            return;
                        }

                        const changeType = selectedRadio.value;
                        const ulasanField = row.querySelector(
                            `textarea[name="vessels[${index}][ulasan_${changeType}]"]`);

                        if (ulasanField) {
                            ulasanField.classList.remove('is-invalid');
                            const existingFeedback = ulasanField.parentNode.querySelector(
                                '.invalid-feedback');
                            if (existingFeedback) existingFeedback.remove();

                            if (!ulasanField.value.trim()) {
                                isValid = false;
                                ulasanField.classList.add('is-invalid');
                                const feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                feedback.textContent = 'Sila isi ulasan untuk perubahan ini.';
                                ulasanField.parentNode.appendChild(feedback);
                            }
                        }
                    });
                }

                return isValid;
            }

            submitButton.addEventListener('click', function(e) {
                e.preventDefault();

                const isDecisionValid = validateDecisionRadio();
                const isRejectionValid = validateRejectionDetails();

                if (isDecisionValid && isRejectionValid) {
                    const confirmModalEl = document.getElementById('confirmModal');
                    const confirmModal = new bootstrap.Modal(confirmModalEl);
                    confirmModal.show();

                    const confirmBtn = document.getElementById('modalConfirmBtn');
                    const newConfirmBtn = confirmBtn.cloneNode(true);
                    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

                    newConfirmBtn.addEventListener('click', function() {
                        confirmModal.hide();
                        form.submit();
                    });
                } else {
                    const errorField = form.querySelector('.is-invalid');
                    if (errorField) {
                        errorField.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        errorField.focus();
                    }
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
    </script>
@endpush
