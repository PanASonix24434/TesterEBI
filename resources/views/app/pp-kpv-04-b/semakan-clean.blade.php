@extends('layouts.app')

@push('styles')
    <style>
        .nav-tabs .nav-link.active {
            background-color: #007bff;
            border-color: #007bff #007bff #fff;
            color: white;
        }
        .nav-tabs .nav-link {
            border: 1px solid #dee2e6;
            color: #007bff;
        }
        .nav-tabs .nav-link:hover {
            border-color: #007bff #007bff #dee2e6;
            color: #0056b3;
        }
        .form-control[readonly] {
            background-color: #f8f9fa;
        }
        .review-section {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        .radio-group {
            display: flex;
            gap: 2rem;
            margin: 1rem 0;
        }
        .radio-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.75rem;
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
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
                            <h3 class="mb-0">Semakan Permohonan Perolehan Vesel SKL</h3>
                            <p class="text-muted">Senarai permohonan terpakai yang memerlukan semakan oleh FA</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('pp-kpv-04-b.senarai-tindakan') }}">Senarai Tindakan</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Semakan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Applications Table -->
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">Permohonan Untuk Semakan</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th width="4%">Bil.</th>
                                                <th width="12%">No. Rujukan</th>
                                                <th width="12%">No. Tetap Vesel</th>
                                                <th width="18%">Nama Pemohon</th>
                                                <th width="12%">Tarikh Hantar</th>
                                                <th width="14%">Status</th>
                                                <th width="28%">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>
                                                    <strong class="text-primary">{{ $application->no_rujukan ?: '-' }}</strong>
                                                </td>
                                                <td>
                                                    <span class="text-info">{{ $application->no_pendaftaran_vesel_1 ?: '-' }}</span>
                                                </td>
                                                <td>
                                                    <strong>{{ $application->jenis_pemilikan == 'individu' ? $application->applicant_name : $application->nama_syarikat }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $application->jenis_pemilikan == 'individu' ? $application->email : $application->email_syarikat }}</small>
                                                </td>
                                                <td>
                                                    {{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}
                                                    <br>
                                                    <small class="text-muted">{{ $application->submitted_at ? $application->submitted_at->format('H:i') : '' }}</small>
                                                </td>
                                                <td>
                                                    @if($application->fa_status === 'lengkap')
                                                        <span class="badge bg-info status-badge">Update Tarikh Pemeriksaan</span>
                                                    @else
                                                        <span class="badge bg-warning status-badge">Menunggu Semakan</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($application->fa_status === 'lengkap')
                                                        <button type="button" class="btn btn-warning btn-sm mb-1" onclick="navigateToLpi()">
                                                            <i class="fas fa-calendar-alt"></i> Input Tarikh Pemeriksaan
                                                        </button>
                                                        <br>
                                                    @endif
                                                    <a href="{{ route('pp-kpv-04-b.semakan', $application->id) }}" class="btn btn-primary btn-sm mb-1">
                                                        <i class="fas fa-eye"></i> Semak Detail
                                                    </a>
                                                    <br>
                                                    <a href="{{ route('pp-kpv-04-b.cetak-permohonan', $application->id) }}" class="btn btn-secondary btn-sm" target="_blank">
                                                        <i class="fas fa-print"></i> Status Permohonan
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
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
<script>
// Navigate to LPI index page for inspection date input
function navigateToLpi() {
    const url = '{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.index") }}';
    console.log('Navigating to LPI index page for inspection date selection');
    window.location.href = url;
}
</script>
@endpush