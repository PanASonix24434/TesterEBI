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
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-5">
                            <h3 class="mb-0" style="color:white;">Bakul Temuduga</h3>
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
                                        <table class="table mb-0 table-centered table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>No. Rujukan</th>
                                                    <th>Pangkalan</th>
                                                    <th>Tarikh Permohonan</th>
                                                    <th>Tempat Temuduga</th>
                                                    <th>Tarikh Temuduga</th>
                                                    <th>Tindakan</th>
                                                </tr>
                                            </thead>
                                            @if ($interviews->isNotEmpty())
                                                <tbody>
                                                    @foreach ($interviews as $index => $i)
                                                        <tr>
                                                            <td>{{ $interviews->firstItem() + $index }}</td>
                                                            <td>{{ $i->application->ref_no ?? '-' }}</td>
                                                            <td>{{ $i->application->vessel_base_name }}</td>
                                                            <td>{{ $i->application->application_date->format('d-m-Y H:i:s') ?? '-' }}
                                                            </td>
                                                            <td>
                                                                <input type="text" name="location-{{ $i->id }}"
                                                                    class="form-control form-control-sm mb-2"
                                                                    placeholder="Masukkan lokasi"
                                                                    value="{{ $i->location }}">
                                                            </td>
                                                            <td>
                                                                <input type="datetime-local" name="date-{{ $i->id }}"
                                                                    class="form-control form-control-sm mb-2"
                                                                    value="{{ $i->date ? \Carbon\Carbon::parse($i->date)->format('Y-m-d\TH:i') : '' }}">
                                                            </td>
                                                            <td>

                                                                <a class="btn btn-sm btn-warning"
                                                                    href="{{ route('kpv0102.permohonanLesenVesel.internal.review.pemohon', $i->application->id) }}">
                                                                    <i class="fas fa-search"></i>
                                                                </a>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success btn-save"
                                                                    data-id="{{ $i->id }}">
                                                                    <i class="fas fa-save"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            @else
                                                <tbody>
                                                    <tr>
                                                        <td colspan="7" class="text-center">
                                                            {{ __('app.no_record_found') }}</td>
                                                    </tr>
                                                </tbody>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                                @if ($interviews->isNotEmpty())
                                    <div class="card-footer d-md-flex justify-content-between align-items-center">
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
                            </div>
                        </div>
                    </div>
                    <!-- Back Button -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm d-flex align-items-center">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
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
        document.addEventListener('DOMContentLoaded', function() {
            $(document).on('input', "input[type=text]", function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });

            $('.btn-save').on('click', function() {
                const id = $(this).data('id');
                const locationInput = $(`input[name="location-${id}"]`);
                const dateInput = $(`input[name="date-${id}"]`);
                let isValid = true;

                if (!locationInput.val().trim()) {
                    locationInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    locationInput.removeClass('is-invalid');
                }

                if (!dateInput.val().trim()) {
                    dateInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    dateInput.removeClass('is-invalid');
                }

                if (!isValid) return;

                const confirmModalEl = document.getElementById('confirmModal');
                const confirmModal = new bootstrap.Modal(confirmModalEl);
                confirmModal.show();

                const confirmBtn = document.getElementById('modalConfirmBtn');
                const newConfirmBtn = confirmBtn.cloneNode(true);
                confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

                newConfirmBtn.addEventListener('click', function() {
                    confirmModal.hide();
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = "{{ route('kpv0102.bakulTemuduga.internal.update', 'PLACEHOLDER_ID') }}".replace('PLACEHOLDER_ID', id);
                    form.innerHTML = `
                @csrf
                <input type="hidden" name="location" value="${locationInput.val()}">
                <input type="hidden" name="date" value="${dateInput.val()}">
            `;
                    document.body.appendChild(form);
                    form.submit();
                });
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
