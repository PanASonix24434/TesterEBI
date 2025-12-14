@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .nav-tabs .nav-link.disabled {
            color: #6c757d;
            pointer-events: none;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .card-header.bg-primary {
            color: white;
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $title }}</h3>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ $backRoute ?? route('permohonanLesenVesel.index') }}">
                                            Senarai Permohonan
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb }}</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Maklumat Permohonan
                                </div>
                                <div class="card-body">
                                    @php
                                        $internal = $internal ?? false;
                                    @endphp
                                    @if ($internal == true)
                                        @include('app.boat.applicant.partials.basic-info' , ['application' => $application])
                                    @endif
                                    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                        @foreach ($steps as $key => $step)
                                            <li class="nav-item">
                                                <a class="nav-link {{ $activeStep === $key ? 'active' : ($step['enabled'] ? '' : 'disabled') }}"
                                                    data-bs-toggle="tab" href="#{{ $key }}" role="tab"
                                                    aria-controls="{{ $key }}"
                                                    aria-selected="{{ $activeStep === $key ? 'true' : 'false' }}"
                                                    @if (!$step['enabled']) tabindex="-1" aria-disabled="true" @endif>
                                                    {{ $step['label'] }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <div class="tab-content">
                                        <div class="tab-pane fade show active">
                                            <form method="POST" action="{{ $formAction }}" id="applicationForm"
                                                novalidate enctype="multipart/form-data">
                                                @csrf
                                                @include($formPartial)

                                                <div class="text-end mt-4">
                                                    <a href="{{ $backRoute }}" class="btn btn-info btn-sm">
                                                        <i class="fas fa-arrow-left"></i> Kembali
                                                    </a>
                                                    @if ($viewOnly ?? false)
                                                        <a href="{{ $nextRoute ?? '#' }}" class="btn btn-primary btn-sm">
                                                            <i class="fas fa-arrow-right"></i> Seterusnya
                                                        </a>
                                                    @else
                                                        <button type="button" id="btnSave"
                                                            class="btn btn-secondary btn-sm">
                                                            <i class="fas fa-save"></i> Simpan
                                                        </button>
                                                    @endif
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer"></div>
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
            const viewOnly = @json($viewOnly ?? false);

            if (viewOnly) {
                form.querySelectorAll('input, select, textarea, button').forEach(el => {
                    if (el.type !== 'hidden') el.setAttribute('disabled', true);
                });
            }

            function clearValidation() {
                form.querySelectorAll('input, select, textarea').forEach(input => {
                    input.classList.remove('is-invalid');
                    let parent = input.parentElement;
                    if (parent) {
                        let invalidFeedback = parent.querySelector('.invalid-feedback');
                        if (invalidFeedback) invalidFeedback.textContent = '';
                        let duplicatedFeedback = parent.querySelector('.duplicated-feedback');
                        if (duplicatedFeedback) duplicatedFeedback.textContent = '';
                    }
                });
            }

            function validateForm() {
                clearValidation();
                let valid = true;
                form.querySelectorAll('[required]').forEach(field => {
                    if (!field.value.trim()) {
                        valid = false;
                        field.classList.add('is-invalid');
                        let parent = field.parentElement;
                        if (parent) {
                            let feedback = parent.querySelector('.invalid-feedback');
                            if (feedback) feedback.textContent = 'Ruangan ini diperlukan.';
                        }
                    }
                });
                return valid;
            }

            if (submitButton) {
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
            }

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

            var alertMsg = @json(session('alert'));
            var hasAlert = @json(session()->has('alert'));
            if (hasAlert && alertMsg) {
                var toastEl = document.getElementById('alertToast');
                var toastBody = document.getElementById('toastMessage');
                toastBody.textContent = alertMsg;
                new bootstrap.Toast(toastEl, {
                    delay: 3000
                }).show();
            }

            var errorMsg = @json(session('error'));
            var hasError = @json(session()->has('error'));
            if (hasError && errorMsg) {
                var errorToastEl = document.getElementById('errorToast');
                var errorToastMsg = document.getElementById('errorToastMessage');
                errorToastMsg.textContent = errorMsg;
                new bootstrap.Toast(errorToastEl, {
                    delay: 5000
                }).show();
            }

            var successMsg = @json(session('success'));
            var hasSuccess = @json(session()->has('success'));
            if (hasSuccess && successMsg) {
                var successToastEl = document.getElementById('successToast');
                var successToastMsg = document.getElementById('successToastMessage');
                successToastMsg.textContent = successMsg;
                new bootstrap.Toast(successToastEl, {
                    delay: 3000
                }).show();
            }
        });
    </script>
@endpush
