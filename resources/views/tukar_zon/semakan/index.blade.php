@extends('layouts.app_new_ui')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0">{{ $pageTitle }}</h3>
                    <small>{{ $moduleName }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
                    <span>Senarai Permohonan</span>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center small mb-3 gap-3 flex-wrap">
                        <span class="fw-semibold">Petunjuk:</span>
                        @foreach ($legend as $item)
                            <span class="d-inline-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: {{ $item['color'] }};" aria-hidden="true"></span>
                                {{ $item['label'] }}
                            </span>
                        @endforeach
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 table-permohonan">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>Bil</th>
                                    <th>No. Rujukan</th>
                                    <th>No. Vesel</th>
                                    <th>Zon</th>
                                    <th>Nama Permohonan</th>
                                    <th>Tarikh Permohonan</th>
                                    <th>Status</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($applications as $application)
                                    <tr class="text-center">
                                        <td>
                                            {{ $loop->iteration }}
                                            <span class="legend-dot" style="background-color: {{ $application['indicator_color'] }};"
                                                aria-hidden="true"></span>
                                        </td>
                                        <td>{{ $application['reference_no'] }}</td>
                                        <td>{{ $application['vessel_no'] }}</td>
                                        <td>{{ $application['zone'] }}</td>
                                        <td>{{ $application['name'] }}</td>
                                        <td>{{ optional($application['submitted_at'])->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge {{ $application['status_class'] }}">
                                                {{ $application['status_label'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-inline-flex gap-2">
                                                <a href="{{ route('tukar_zon.semakan.show', $application['id']) }}" class="btn-action btn-sm" title="Semak Permohonan">
                                                    <i class="fa fa-search"></i>
                                                    <span class="visually-hidden">Semak Permohonan</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="text-center">
                                        <td colspan="8" class="text-muted py-4">
                                            Tiada permohonan untuk disemak buat masa ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <small class="text-muted">Kemaskini terakhir: {{ now()->format('d/m/Y H:i') }}</small>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <style>
        .legend-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            vertical-align: middle;
        }
    </style>
@endpush

@if (session('tindakan_success'))
    <div class="modal fade" id="tindakanSuccessModal" tabindex="-1" aria-labelledby="tindakanSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tindakanSuccessModalLabel">Berjaya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    {{ session('tindakan_success') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modalElement = document.getElementById('tindakanSuccessModal');
                if (modalElement) {
                    var modalInstance = new bootstrap.Modal(modalElement);
                    modalInstance.show();
                }
            });
        </script>
    @endpush
@endif

