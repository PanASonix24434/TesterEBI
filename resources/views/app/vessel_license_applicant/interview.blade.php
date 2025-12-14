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
                                    <li class="breadcrumb-item"><a href="{{ route('kpv0102.permohonanLesenVesel.index') }}" style="color:white;">Senarai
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
                                    <form method="POST"
                                        action="{{ route('kpv0102.permohonanLesenVesel.interview.update', ['id' => $id]) }}"
                                        id="applicationForm" novalidate>
                                        @csrf
                                        @include('app.vessel_license_applicant.partials.interview')
                                        <div class="row">
                                            <div class="col-lg-12 text-lg-center mt-3 mt-lg-0">
                                                <a href="{{ route('kpv0102.permohonanLesenVesel.index') }}"
                                                    class="btn btn-info btn-sm">
                                                    Kembali</a>
                                                <button type="submit" class="btn btn-secondary btn-sm" id="btnSave">
                                                    Hantar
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

    @include('app.vessel_license_applicant.partials.toast')
    @include('app.vessel_license_applicant.partials.confirm-modal')
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('applicationForm');
            const submitButton = document.getElementById('btnSave');
            const radioButtons = document.querySelectorAll('input[name="is_accept"]');
            const confirmModalEl = document.getElementById('confirmModal');
            const confirmModal = new bootstrap.Modal(confirmModalEl);
            const modalBody = confirmModalEl.querySelector('.modal-body');
            const confirmBtn = document.getElementById('modalConfirmBtn');

            $(document).on('input', 'input[type=text]', function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });

            function clearValidation() {
                form.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                    const feedback = el.closest('.mb-3')?.querySelector('.invalid-feedback');
                    if (feedback) feedback.textContent = '';
                });
            }

            function validateForm() {
                clearValidation();
                let valid = true;

                const isAccept = form.querySelector('input[name="is_accept"]:checked');
                if (!isAccept) {
                    valid = false;
                    const container = form.querySelector('input[name="is_accept"]')?.closest('.mb-3');
                    if (container) {
                        const feedback = container.querySelector('.invalid-feedback');
                        if (feedback) feedback.textContent = 'Sila pilih sama ada terima atau tolak sesi temuduga.';
                    }
                }

                return valid;
            }

            submitButton.addEventListener('click', function(e) {
                e.preventDefault();

                if (!validateForm()) {
                    const firstInvalid = form.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstInvalid.focus();
                    }

                    const isAcceptSelected = [...radioButtons].some(rb => rb.checked);
                    if (!isAcceptSelected) {
                        const errorToastEl = document.getElementById('errorToast');
                        const errorToastMsg = document.getElementById('errorToastMessage');
                        errorToastMsg.textContent = 'Sila pilih salah satu pilihan sebelum menghantar.';
                        new bootstrap.Toast(errorToastEl, {
                            delay: 5000
                        }).show();
                    }

                    return;
                }

                const selected = document.querySelector('input[name="is_accept"]:checked');
                modalBody.textContent = selected.value === '1' ?
                    'Adakah anda pasti untuk menerima tawaran sesi temuduga ini?' :
                    'Adakah anda pasti untuk menolak tawaran sesi temuduga ini?';

                confirmModal.show();

                const newConfirmBtn = confirmBtn.cloneNode(true);
                confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

                newConfirmBtn.addEventListener('click', function() {
                    confirmModal.hide();
                    form.submit();
                });
            });

            form.querySelectorAll('input[name="is_accept"]').forEach(radio => {
                radio.addEventListener('change', () => {
                    radio.classList.remove('is-invalid');
                    const container = radio.closest('.mb-3');
                    const feedback = container?.querySelector('.invalid-feedback');
                    if (feedback) feedback.textContent = '';
                });
            });

            const showToast = (id, msg, delay = 3000) => {
                const toastEl = document.getElementById(id);
                const toastMsg = toastEl?.querySelector('.toast-body');
                if (toastMsg) toastMsg.textContent = msg;
                new bootstrap.Toast(toastEl, {
                    delay
                }).show();
            };

            @if (session()->has('alert'))
                showToast('alertToast', @json(session('alert')));
            @endif

            @if (session()->has('error'))
                showToast('errorToast', @json(session('error')), 5000);
            @endif

            @if (session()->has('success'))
                showToast('successToast', @json(session('success')));
            @endif
        });
    </script>
@endpush
