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
                                                <a class="nav-link active" id="document-tab" data-bs-toggle="tab"
                                                    href="#document-tab" role="tab" aria-controls="document-tab"
                                                    aria-selected="true" tabindex="-1" aria-disabled="true">Dokumen</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" id="application-info-tab" data-bs-toggle="tab"
                                                    href="#application-info" role="tab" aria-controls="application-info"
                                                    aria-selected="false" tabindex="-1" aria-disabled="true">Perakuan</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="application" role="tabpanel"
                                                aria-labelledby="document-tab">
                                                @php
                                                    $id = request()->get('id');
                                                @endphp
                                                <form method="POST"
                                                    action="{{ route('kpv0102.permohonanLesenVesel.step-3.document', ['id' => $id]) }}"
                                                    id="applicationForm" novalidate enctype="multipart/form-data">
                                                    @csrf
                                                    @include('app.vessel_license_applicant.partials.dokumen')
                                                    <div class="row">
                                                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                                            <a href="{{ route('kpv0102.permohonanLesenVesel.step2', ['id' => $id]) }}"
                                                                class="btn btn-info btn-sm">
                                                                Kembali
                                                            </a>
                                                            <button type="button" class="btn btn-secondary btn-sm"
                                                                id="btnSave">
                                                                <i class="fas fa-save"></i> Simpan
                                                            </button>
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
            const maxSize = 5 * 1024 * 1024;

            function clearValidation() {
                const inputs = form.querySelectorAll('input[type="file"]');
                inputs.forEach(input => {
                    input.classList.remove('is-invalid');
                    const feedback = input.parentElement.querySelector('.invalid-feedback');
                    if (feedback) feedback.textContent = '';
                });
            }

            function hasOldFile(input) {
                const oldFileLink = input.parentElement.querySelector('a.btn-outline-primary');
                return oldFileLink !== null;
            }

            function validateFileInputs() {
                clearValidation();
                let valid = true;
                let invalidFiles = [];
                const maxSize = 5 * 1024 * 1024;

                // Required fields with special logic
                const requiredFileIds = [
                    'project_paper_work', // always required
                ];

                // Check if latest bank statements already exist
                const hasLatestBankStatements =
                    document.querySelector('#latestBankStatementsWrapper a.btn-outline-primary') !== null;

                if (!hasLatestBankStatements) {
                    requiredFileIds.push('latest_bank_statements'); // only required if no old file
                }

                // Loop required fields
                requiredFileIds.forEach(id => {
                    const input = document.getElementById(id) || form.querySelector(
                    `input[name="${id}[]"]`);
                    if (input && !hasOldFile(input) && (!input.files || input.files.length === 0)) {
                        valid = false;
                        invalidFiles.push(id);
                        input.classList.add('is-invalid');
                        let feedback = input.parentElement.querySelector('.invalid-feedback');
                        if (!feedback) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            input.parentElement.appendChild(feedback);
                        }
                        feedback.textContent = 'Ruangan ini diperlukan.';
                    }
                });

                // Validate file size
                const allFileInputs = form.querySelectorAll('input[type="file"]');
                allFileInputs.forEach(input => {
                    if (input.files && input.files.length > 0) {
                        if (input.files[0].size > maxSize) {
                            valid = false;
                            invalidFiles.push(input.id);
                            input.classList.add('is-invalid');
                            let feedback = input.parentElement.querySelector('.invalid-feedback');
                            if (!feedback) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                input.parentElement.appendChild(feedback);
                            }
                            feedback.textContent =
                                'Saiz fail melebihi 5MB. Sila pilih fail yang lebih kecil.';
                        }
                    }
                });

                return valid;
            }

            submitButton.addEventListener('click', function(e) {
                e.preventDefault();
                if (validateFileInputs()) {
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

            const fileInputs = form.querySelectorAll('input[type="file"]');
            fileInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (input.files.length > 0 && input.files[0].size > maxSize) {
                        input.classList.add('is-invalid');
                        let feedback = input.parentElement.querySelector('.invalid-feedback');
                        if (!feedback) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            input.parentElement.appendChild(feedback);
                        }
                        feedback.textContent =
                            'Saiz fail melebihi 5MB. Sila pilih fail yang lebih kecil.';
                        input.value = '';
                    } else {
                        input.classList.remove('is-invalid');
                        const feedback = input.parentElement.querySelector('.invalid-feedback');
                        if (feedback) feedback.textContent = '';
                    }
                });
            });
        });
    </script>
@endpush
