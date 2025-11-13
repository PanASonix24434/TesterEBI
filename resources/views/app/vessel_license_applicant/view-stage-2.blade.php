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
                                                    aria-selected="true">Maklumat Pemohon</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link active" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Maklumat
                                                    Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Dokumen</a>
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
                                            <?php if (in_array($application->status, [11,12])): ?>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Keputusan
                                                    Temuduga</a>
                                            </li>
                                            <?php endif; ?>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="application" role="tabpanel"
                                                aria-labelledby="application-tab">
                                                @include('app.vessel_license_applicant.partials.view-maklumat-permohonan')
                                                <div class="row">
                                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                                        <a href="{{ route('kpv0102.permohonanLesenVesel.index') }}"
                                                            class="btn btn-info btn-sm">
                                                            Kembali</a>
                                                        <a href="{{ route('kpv0102.permohonanLesenVesel.step-3.view', ['id' => $id]) }}"
                                                            class="btn btn-info btn-sm">
                                                            Seterusnya</a>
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
        </div>
    </div>
    </div>

    @include('app.vessel_license_applicant.partials.toast')
    @include('app.vessel_license_applicant.partials.confirm-modal')
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('applicationForm');
            const submitButton = document.getElementById('btnSave');

            function clearValidation() {
                const inputs = form.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    input.classList.remove('is-invalid');
                    const parent = input.parentElement;
                    if (!parent) return;
                    const invalidFeedback = parent.querySelector('.invalid-feedback');
                    if (invalidFeedback) invalidFeedback.textContent = '';
                    const duplicatedFeedback = parent.querySelector('.duplicated-feedback');
                    if (duplicatedFeedback) duplicatedFeedback.textContent = '';
                });
            }

            function validateForm() {
                clearValidation();
                let valid = true;

                const requiredFields = form.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    if (!field.value || field.value.trim() === '') {
                        valid = false;
                        field.classList.add('is-invalid');
                        const parent = field.parentElement;
                        if (!parent) return;
                        const feedback = parent.querySelector('.invalid-feedback');
                        if (feedback) {
                            feedback.textContent = 'Ruangan ini diperlukan.';
                        }
                    }
                });

                const month1 = form.querySelector('#current_account_statement_1').value;
                const month2 = form.querySelector('#current_account_statement_2').value;
                const month3 = form.querySelector('#current_account_statement_3').value;

                const monthSelections = [month1, month2, month3];

                if (monthSelections.includes("") === false) {
                    const duplicates = monthSelections.filter((item, index) => monthSelections.indexOf(item) !==
                        index);

                    if (duplicates.length > 0) {
                        valid = false;
                        monthSelections.forEach((month, idx) => {
                            if (duplicates.includes(month)) {
                                const select = form.querySelector(`#current_account_statement_${idx + 1}`);
                                select.classList.add('is-invalid');
                                const parent = select.parentElement;
                                if (!parent) return;
                                const duplicatedFeedback = parent.querySelector('.duplicated-feedback');
                                if (duplicatedFeedback) {
                                    duplicatedFeedback.textContent = 'Sila pilih bulan yang berbeza.';
                                }
                            }
                        });
                    }
                }

                return valid;
            }

            submitButton.addEventListener('click', function(e) {
                e.preventDefault();
                if (validateForm()) {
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
                    const firstError = form.querySelector('.is-invalid');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstError.focus();
                    }
                }
            });

            form.querySelectorAll('[required]').forEach(field => {
                field.addEventListener('input', () => {
                    if (field.value.trim() !== '') {
                        field.classList.remove('is-invalid');
                        const feedback = field.nextElementSibling;
                        if (feedback && feedback.classList.contains('invalid-feedback')) {
                            feedback.textContent = '';
                        }
                    }
                });
            });

            document.querySelectorAll('.nav-link.disabled').forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    alert('Sila lengkapkan maklumat pemohon terlebih dahulu.');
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
