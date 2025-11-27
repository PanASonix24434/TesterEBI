@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .timeline {
            position: relative;
            padding-left: 50px;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 30px;
        }

        .timeline-item:before {
            content: '';
            position: absolute;
            left: -35px;
            top: 5px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: #007bff;
            border: 3px solid #fff;
            box-shadow: 0 0 0 3px #007bff;
        }

        .timeline-item:after {
            content: '';
            position: absolute;
            left: -29px;
            top: 20px;
            width: 3px;
            height: calc(100% - 15px);
            background: #ddd;
        }

        .timeline-item:last-child:after {
            display: none;
        }

        .timeline-item.current:before {
            background: #28a745;
            box-shadow: 0 0 0 3px #28a745;
        }

        .timeline-item.pending:before {
            background: #ffc107;
            box-shadow: 0 0 0 3px #ffc107;
        }

        .timeline-item.rejected:before {
            background: #dc3545;
            box-shadow: 0 0 0 3px #dc3545;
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
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }} - {{ $roleName }}</small>
                        </div>
                    </div>
                    <div class="col-md-3 align-content-center">
                        <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                            <ol class="breadcrumb text-center">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('pindahMilik.permohonan-01.index') }}">{{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Status Permohonan</li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary card-tabs mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Status Permohonan: {{ $application->no_rujukan }}</h5>
                            </div>

                            <div class="card-body">
                                <!-- Application Summary -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="40%"><strong>No. Rujukan</strong></td>
                                                <td>: {{ $application->no_rujukan }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tarikh Permohonan</strong></td>
                                                <td>: {{ $application->created_at->format('d/m/Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Status Semasa</strong></td>
                                                <td>: <span class="badge bg-info text-white">{{ $application->applicationStatus->name ?? 'TIDAK DIKETAHUI' }}</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Pemilik Asal</strong></td>
                                                <td>: {{ $application->pindahMilikOwnership->old_owner_name ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pemilik Baharu</strong></td>
                                                <td>: {{ $application->pindahMilikOwnership->new_owner_name ?? '-' }}
                                                    @if($application->pindahMilikOwnership && $application->pindahMilikOwnership->requires_hebahan)
                                                        <span class="badge bg-warning text-dark">HEBAHAN</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>No. Pendaftaran Kapal</strong></td>
                                                <td>: {{ $application->pindahMilikOwnership->vessel_no_pendaftaran ?? '-' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <hr>

                                <!-- Application Timeline -->
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-3">Sejarah Permohonan</h5>

                                    <div class="timeline">
                                        @forelse($applicationLogs as $log)
                                            <div class="timeline-item {{ $loop->first ? 'current' : '' }}">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <h6 class="mb-1">{{ $log->applicationStatus->name ?? 'STATUS TIDAK DIKETAHUI' }}</h6>
                                                                <p class="mb-1 text-muted">{{ $log->remarks ?? '-' }}</p>
                                                                <small class="text-muted">
                                                                    <i class="fa fa-user"></i> {{ $log->creator->name ?? 'SISTEM' }}
                                                                </small>
                                                            </div>
                                                            <div class="text-end">
                                                                <small class="text-muted">
                                                                    <i class="fa fa-calendar"></i> {{ $log->created_at->format('d/m/Y') }}<br>
                                                                    <i class="fa fa-clock"></i> {{ $log->created_at->format('h:i A') }}
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="alert alert-info">
                                                Tiada sejarah permohonan
                                            </div>
                                        @endforelse
                                    </div>
                                </div>

                                <!-- Transfer Details -->
                                @if($application->pindahMilikOwnership)
                                <hr>
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-3">Butiran Pindah Milik</h5>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td width="40%"><strong>Sebab Pindah Milik</strong></td>
                                                    <td>: {{ $application->pindahMilikOwnership->transfer_reason ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tarikh Pindah Milik</strong></td>
                                                    <td>: {{ $application->pindahMilikOwnership->transfer_date ? \Carbon\Carbon::parse($application->pindahMilikOwnership->transfer_date)->format('d/m/Y') : '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Nilai Pindah Milik</strong></td>
                                                    <td>: RM {{ number_format($application->pindahMilikOwnership->transfer_amount ?? 0, 2) }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td width="40%"><strong>Status Bumiputera</strong></td>
                                                    <td>: {{ $application->pindahMilikOwnership->new_owner_status ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Nama Kapal</strong></td>
                                                    <td>: {{ $application->pindahMilikOwnership->vessel_nama ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Zon Operasi</strong></td>
                                                    <td>: {{ $application->pindahMilikOwnership->vessel_zone ?? '-' }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                    @if($application->pindahMilikOwnership->transfer_details)
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <strong>Butiran Tambahan:</strong>
                                            <p class="mt-2">{{ $application->pindahMilikOwnership->transfer_details }}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                @endif

                                <!-- Hebahan Info if required -->
                                @if($application->pindahMilikOwnership && $application->pindahMilikOwnership->requires_hebahan)
                                <hr>
                                <div class="alert alert-warning">
                                    <h6 class="fw-bold"><i class="fa fa-info-circle"></i> PERMOHONAN MEMERLUKAN HEBAHAN</h6>
                                    <p class="mb-0">Permohonan ini melibatkan pemindahan kepada pemilik BUKAN BUMIPUTERA dan memerlukan proses hebahan selama 6 bulan sebelum kelulusan muktamad.</p>
                                </div>
                                @endif

                                <!-- ATF Info if applicable -->
                                @if($application->pindahMilikOwnership && in_array($application->pindahMilikOwnership->vessel_zone, ['B', 'C', 'C2', 'C3', 'MPPI']))
                                <hr>
                                <div class="alert alert-info">
                                    <h6 class="fw-bold"><i class="fa fa-info-circle"></i> PERMOHONAN MEMERLUKAN ATF</h6>
                                    <p class="mb-0">Kapal dalam zon {{ $application->pindahMilikOwnership->vessel_zone }} memerlukan Authorization To Fish (ATF) sebelum lesen baharu boleh dikeluarkan.</p>
                                </div>
                                @endif

                            </div>

                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('pindahMilik.permohonan-01.index') }}" class="btn btn-secondary">
                                        <i class="fa fa-arrow-left"></i> Kembali ke Senarai
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            // Auto uppercase
            $("input[type=text], textarea").each(function() {
                const currentVal = $(this).val();
                if (currentVal && typeof currentVal === "string") {
                    $(this).val(currentVal.toUpperCase());
                }
            });

            $(document).on('input', "input[type=text], textarea", function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });
        });
    </script>
@endpush
