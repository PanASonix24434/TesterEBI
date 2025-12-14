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
                            <h3 class="mb-0" style="color:white;">Permohonan Perolehan Lesen Vesel Dan Peralatan Menangkap Ikan C2/C3/Angkut</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('kpv0102.permohonanLesenVesel.internal.index') }}" style="color:white;">Senarai
                                            Permohonan</a></li>
                                            <li class="breadcrumb-item active" aria-current="page" style="color:white;">Semakan Permohonan</li>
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
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="true" tabindex="-1" aria-disabled="false">Maklumat
                                                    Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link active" id="application-info-tab" data-bs-toggle="tab"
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
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Tindakan</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            @include('app.vessel_license_reviewer.partials.document')
                                            <div class="row">
                                                <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                                    <a href="{{ route('kpv0102.permohonanLesenVesel.internal.review.permohonan', ['id' => $id]) }}"
                                                        class="btn btn-info btn-sm">
                                                        Kembali
                                                    </a>
                                                    <a href="{{ route('kpv0102.permohonanLesenVesel.internal.review.status', ['id' => $id]) }}"
                                                        class="btn btn-info btn-sm">
                                                        Seterusnya
                                                    </a>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('applicationForm');
            const submitButton = document.getElementById('btnSave');
            let currentDocumentField = '';
            let currentVerificationStatus = '';

            document.querySelectorAll('.verify-btn').forEach(button => {
                button.addEventListener('click', function() {
                    currentDocumentField = this.getAttribute('data-doc');
                    currentVerificationStatus = this.getAttribute('data-status');

                    const confirmModalEl = document.getElementById('confirmModal');
                    const modalTitle = confirmModalEl.querySelector('#confirmModalLabel');
                    const modalBody = confirmModalEl.querySelector('.modal-body');

                    if (currentVerificationStatus === 'true') {
                        modalTitle.textContent = 'Sahkan Pengesahan Dokumen';
                        modalBody.textContent =
                            'Adakah anda pasti ingin mengesahkan dokumen ini sebagai lengkap dan betul?';
                    } else {
                        modalTitle.textContent = 'Sahkan Penolakan Dokumen';
                        modalBody.textContent =
                            'Adakah anda pasti ingin menolak dokumen ini sebagai tidak lengkap atau tidak betul?';
                    }

                    const confirmModal = new bootstrap.Modal(confirmModalEl);
                    confirmModal.show();
                });
            });

            submitButton.addEventListener('click', function(e) {
                e.preventDefault();

                const confirmModalEl = document.getElementById('confirmModal');
                const modalTitle = confirmModalEl.querySelector('#confirmModalLabel');
                const modalBody = confirmModalEl.querySelector('.modal-body');

                modalTitle.textContent = 'Sahkan Penyimpanan';
                modalBody.textContent = 'Adakah anda pasti ingin menyimpan maklumat ini?';

                const confirmModal = new bootstrap.Modal(confirmModalEl);
                confirmModal.show();

                currentDocumentField = '';
                currentVerificationStatus = 'save';
            });

            document.getElementById('modalConfirmBtn').addEventListener('click', function() {
                if (currentVerificationStatus === 'save') {
                    form.submit();
                } else {
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'verification_data[' + currentDocumentField + ']';
                    hiddenInput.value = currentVerificationStatus;
                    form.appendChild(hiddenInput);

                    form.submit();
                }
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
