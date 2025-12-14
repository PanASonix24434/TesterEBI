@extends('layouts.app')

@push('styles')
    <style type="text/css"></style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-5">
                            <h3 class="mb-0">Bakul Temuduga</h3>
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
                                                    <th>Nama Pemohon</th>
                                                    <th>No. K/P Pemilik</th>
                                                    <th>No Giliran</th>
                                                    <th>Tarikh Permohonan</th>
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
                                                            <td>{{ $i->application->owner_name }}</td>
                                                            <td>{{ $i->application->owner_ic ?? '-' }}</td>
                                                            <td>{{ $i->interview_no ?? '-' }}
                                                            <td>{{ $i->created_at ?? '-' }}
                                                            <td>
                                                                @if (!empty($i->interview_date))
                                                                    {{ \Carbon\Carbon::parse($i->interview_date)->format('d-m-Y H:i') }}
                                                                @else
                                                                    <form id="form-date-{{ $i->id }}"
                                                                        action="{{ route('permohonanLesenSampan.interview.update', ['id' => $i->id]) }}"
                                                                        method="POST" class="d-flex flex-column">
                                                                        @csrf
                                                                        <input type="hidden" name="interview_id"
                                                                            value="{{ $i->id }}">
                                                                        <input type="datetime-local" name="date"
                                                                            class="form-control form-control-sm mb-2"
                                                                            required>
                                                                    </form>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a class="btn btn-sm btn-warning"
                                                                    href="{{ route('permohonanLesenSampan.internal.view-step-1', $i->application->id) }}">
                                                                    <i class="fas fa-search"></i>
                                                                </a>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-info btn-submit-date"
                                                                    data-form-id="form-date-{{ $i->id }}">
                                                                    <i class="fas fa-file"></i>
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
            document.querySelectorAll('.btn-submit-date').forEach(button => {
                button.addEventListener('click', function() {
                    const formId = this.getAttribute('data-form-id');
                    const form = document.getElementById(formId);
                    if (!form) return;

                    const dateInput = form.querySelector('input[name="date"]');
                    if (!dateInput.value.trim()) {
                        dateInput.classList.add('is-invalid');
                        return;
                    } else {
                        dateInput.classList.remove('is-invalid');
                    }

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
