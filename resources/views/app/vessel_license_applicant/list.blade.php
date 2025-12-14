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
                            <h3 class="mb-0" style="color: white;">Senarai Permohonan Perolehan Lesen Vesel Dan Peralatan Menangkap Ikan
                                C2/C3/Angkut</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-5 text-right">
                            <a href="{{ route('kpv0102.permohonanLesenVesel.create.vessel.license') }}"
                                class="btn btn-secondary btn-sm">
                                <i class="fas fa-plus"></i> <span class="hidden-xs"> Permohonan Baru</span>
                            </a>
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
                                                    <th>#</th>
                                                    <th>Tarikh Permohonan</th>
                                                    <th>No. Rujukan</th>
                                                    <th>Jumlah Vesel</th>
                                                    <th>Kategori Perniagaan</th>
                                                    <th>Jenis Zon</th>
                                                    <th>Status</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            @if ($applications->isNotEmpty())
                                                <tbody>
                                                    @foreach ($applications as $index => $a)
                                                        <tr>
                                                            <td>{{ $applications->firstItem() + $index }}</td>
                                                            <td>{{ $a->created_at->format('d/m/Y') }}</td>
                                                            <td>{{ $a->ref_no ?? '-Tiada-' }}</td>
                                                            <td>{{ $a->registered_vessels_count  ?? 0 }}</td>
                                                            <td>{{ strtoupper($a->business_type ?? '-') }}</td>
                                                            <td>{{ $a->type_zone ?? '-' }}</td>
                                                            <td>{!! $a::renderStatusBadgeApplicant($a->status) !!}</td>
                                                            <td>
                                                                <a class="btn btn-sm btn-warning"
                                                                    href="{{ in_array($a->status, [0, 3]) ? route($a->getStageRouteName(), ['id' => $a->id]) : route($a->getApplicantRouteName(), ['id' => $a->id]) }}">
                                                                    <i class="fas fa-search"></i>
                                                                </a>
                                                                @if($a->status == 12)
                                                                <a class="btn btn-sm btn-success btn-save"
                                                                    href="{{ route('kpv0102.permohonanLesenVesel.suratKelulusanKPV0102', $a->id) }}" title="Surat Kelulusan" target="_blank">
                                                                    <i class="fas fa-save"></i>
                                                                </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            @else
                                                <tbody>
                                                    <tr>
                                                        <td colspan="8" class="text-center">
                                                            {{ __('app.no_record_found') }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                                @if ($applications->isNotEmpty())
                                    <div class="card-footer d-md-flex justify-content-between align-items-center">
                                        <div class="col-md-8">
                                            <div class="table-responsive">
                                                {!! $applications->appends(Request::except('page'))->render() !!}
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <span class="float-md-right">
                                                {{ __('app.table_info', ['first' => $applications->firstItem(), 'last' => $applications->lastItem(), 'total' => $applications->total()]) }}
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
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).on('input', "input[type=text]", function() {
            $(this).val(function(_, val) {
                return val.toUpperCase();
            });
        });

        var msg = '{{ Session::get('alert') }}';
        var exist = '{{ Session::has('alert') }}';
        if (exist) {
            alert(msg);
        }
        document.addEventListener('DOMContentLoaded', function() {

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
