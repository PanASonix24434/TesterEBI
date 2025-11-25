@extends('layouts.app')

@push('styles')
    <style>
        .table th {
            background-color: #f8f9fa;
            color: #000;
            font-weight: 600;
        }
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .status-grey {
            background-color: #6c757d;
        }
        .status-yellow {
            background-color: #ffc107;
        }
        .status-red {
            background-color: #dc3545;
        }
        .petunjuk-text {
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        .card-header-custom {
            background-color: #3C2387;
            color: white;
        }
        .status-btn {
            width: 100%;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            font-weight: 500;
            text-align: center;
            display: block;
        }
        .status-green {
            background-color: #198754;
        }
        .status-red-btn {
            background-color: #DC3545;
        }
        .btn-icon {
            width: 35px;
            height: 35px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }
    </style>
@endpush

@section('title', 'KCSPT(N) - Senarai Tindakan')

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Semakan Permohonan KCSPT(N) - Permohonan Perolehan Vesel SKL</h3>
                            <p class="text-muted">Senarai permohonan yang memerlukan semakan dan kelulusan KCSPT(N)</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Semakan KCSPT(N)</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Pending Applications Section -->
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <!-- Card -->
                        <div class="card mb-4">
                            <div class="card-header card-header-custom">
                                <h5 class="mb-0 text-white">KCSPT(N) - Permohonan Menunggu Semakan</h5>
                            </div>
                            <div class="card-body">
                                @if($pending_applications->count() > 0)
                                    <!-- Petunjuk -->
                                    <div class="petunjuk-text">
                                        <strong>Petunjuk:</strong>
                                        <span style="margin-right: 15px;">
                                            <span class="status-indicator status-grey"></span> 0-4 hari
                                        </span>
                                        <span style="margin-right: 15px;">
                                            <span class="status-indicator status-yellow"></span> 5-9 hari
                                        </span>
                                        <span>
                                            <span class="status-indicator status-red"></span> 10 hari keatas
                                        </span>
                                    </div>
                                    <!-- Table -->
                                    <div class="table-responsive">
                                        <table class="table" id="pending_applications">
                                            <thead>
                                                <tr>
                                                    <th width="4%">Bil</th>
                                                    <th width="10%">No. Rujukan</th>
                                                    <th width="10%">No. Vesel</th>
                                                    <th width="6%">Zon</th>
                                                    <th width="16%">Nama Permohonan</th>
                                                    <th width="10%">Tarikh Permohonan</th>
                                                    <th width="8%">Status</th>
                                                    <th width="12%">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($pending_applications as $index => $application)
                                                    @php
                                                        $daysElapsed = $application->submitted_at ? now()->diffInDays($application->submitted_at) : 0;
                                                        $statusClass = 'status-grey';
                                                        if ($daysElapsed >= 10) {
                                                            $statusClass = 'status-red';
                                                        } elseif ($daysElapsed >= 5) {
                                                            $statusClass = 'status-yellow';
                                                        }
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            <span class="status-indicator {{ $statusClass }}"></span>
                                                            {{ $pending_applications->firstItem() + $index }}
                                                        </td>
                                                        <td>{{ $application->no_rujukan ?: '-' }}</td>
                                                        <td>{{ $application->vessel_no }}</td>
                                                        <td>{{ $application->zone }}</td>
                                                        <td>{{ $application->application_type }}</td>
                                                        <td>{{ $application->submitted_at->format('d/m/Y') }}</td>
                                                        <td>
                                                            <button class="status-btn status-green">Menunggu Semakan</button>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex gap-2 justify-content-center">
                                                                <a href="{{ route('kcspt-semakan.semakan', $application->application_id) }}"
                                                                   class="btn btn-success btn-icon" title="Semakan Dokumen">
                                                                    <i class="fas fa-search"></i>
                                                                </a>
                                                                <a href="{{ route('pp-kpv-04-a.cetak-permohonan', $application->application_id) }}"
                                                                   class="btn btn-secondary btn-icon" target="_blank" title="Cetak">
                                                                    <i class="fas fa-print"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    <div class="d-flex justify-content-center mt-4">
                                        {{ $pending_applications->links() }}
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Tiada permohonan untuk semakan KCSPT(N)</h5>
                                        <p class="text-muted">Semua permohonan telah disemak atau tiada permohonan baharu.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Approved Applications Section -->
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <!-- Card -->
                        <div class="card mb-4">
                            <div class="card-header card-header-custom">
                                <h5 class="mb-0 text-white">KCSPT(N) - Permohonan Lulus dengan Surat Keputusan</h5>
                            </div>
                            <div class="card-body">
                                @if($approved_applications->count() > 0)
                                    <!-- Petunjuk -->
                                    <div class="petunjuk-text">
                                        <strong>Petunjuk:</strong>
                                        <span style="margin-right: 15px;">
                                            <span class="status-indicator status-grey"></span> 0-4 hari
                                        </span>
                                        <span style="margin-right: 15px;">
                                            <span class="status-indicator status-yellow"></span> 5-9 hari
                                        </span>
                                        <span>
                                            <span class="status-indicator status-red"></span> 10 hari keatas
                                        </span>
                                    </div>
                                    <!-- Table -->
                                    <div class="table-responsive">
                                        <table class="table" id="approved_applications">
                                            <thead>
                                                <tr>
                                                    <th width="4%">Bil</th>
                                                    <th width="10%">No. Rujukan</th>
                                                    <th width="10%">No. Vesel</th>
                                                    <th width="6%">Zon</th>
                                                    <th width="16%">Nama Permohonan</th>
                                                    <th width="10%">Tarikh Permohonan</th>
                                                    <th width="8%">Status</th>
                                                    <th width="12%">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($approved_applications as $index => $application)
                                                    @php
                                                        $daysElapsed = $application->pk_spt_reviewed_at ? now()->diffInDays($application->pk_spt_reviewed_at) : 0;
                                                        $statusClass = 'status-grey';
                                                        if ($daysElapsed >= 10) {
                                                            $statusClass = 'status-red';
                                                        } elseif ($daysElapsed >= 5) {
                                                            $statusClass = 'status-yellow';
                                                        }
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            <span class="status-indicator {{ $statusClass }}"></span>
                                                            {{ $approved_applications->firstItem() + $index }}
                                                        </td>
                                                        <td>{{ $application->no_rujukan ?: '-' }}</td>
                                                        <td>{{ $application->vessel_no }}</td>
                                                        <td>{{ $application->zone }}</td>
                                                        <td>{{ $application->application_type }}</td>
                                                        <td>{{ $application->pk_spt_reviewed_at ? $application->pk_spt_reviewed_at->format('d/m/Y') : '-' }}</td>
                                                        <td>
                                                            <button class="status-btn status-green">Lulus</button>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex gap-2 justify-content-center">
                                                                <button type="button" class="btn btn-success btn-icon" onclick="downloadSuratKeputusanKCSPT('{{ $application->application_id }}')" title="Muat Turun">
                                                                    <i class="fas fa-download"></i>
                                                                </button>
                                                                <a href="{{ route('pp-kpv-04-a.cetak-permohonan', $application->application_id) }}"
                                                                   class="btn btn-secondary btn-icon" target="_blank" title="Cetak">
                                                                    <i class="fas fa-print"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    <div class="d-flex justify-content-center mt-4">
                                        {{ $approved_applications->links() }}
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Tiada Surat Keputusan Tersedia</h5>
                                        <p class="text-muted">Belum ada permohonan yang mencapai tahap PK-SPT dan menjana Surat Keputusan.</p>
                                    </div>
                                @endif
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
// Download Surat Keputusan function for KCSPT
function downloadSuratKeputusanKCSPT(applicationId) {
    if (confirm('Adakah anda ingin memuat turun Surat Keputusan untuk permohonan ini?')) {
        // Create a temporary form to submit the download request
        const form = document.createElement('form');
        form.method = 'GET';
        form.action = '/kcspt-semakan/download-surat-keputusan-negeri/' + applicationId;
        form.target = '_blank'; // Open in new tab

        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }
}

$(document).ready(function() {
    // Search functionality for pending applications
    $('#search-pending').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#pending_applications tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Type filter for pending applications
    $('#type-filter-pending').on('change', function() {
        var selectedType = $(this).val();
        if (selectedType === '') {
            $('#pending_applications tbody tr').show();
        } else {
            $('#pending_applications tbody tr').hide();
            $('#pending_applications tbody tr').each(function() {
                var type = $(this).find('.badge.bg-info').text().toLowerCase();
                if (type.includes(selectedType)) {
                    $(this).show();
                }
            });
        }
    });

    // Reset filters for pending applications
    $('#reset-filters-pending').click(function() {
        $('#search-pending').val('');
        $('#type-filter-pending').val('');
        $('#date-filter-pending').val('');
        $('#pending_applications tbody tr').show();
    });

    // Search functionality for approved applications
    $('#search-approved').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#approved_applications tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Type filter for approved applications
    $('#type-filter-approved').on('change', function() {
        var selectedType = $(this).val();
        if (selectedType === '') {
            $('#approved_applications tbody tr').show();
        } else {
            $('#approved_applications tbody tr').hide();
            $('#approved_applications tbody tr').each(function() {
                var type = $(this).find('.badge.bg-info').text().toLowerCase();
                if (type.includes(selectedType)) {
                    $(this).show();
                }
            });
        }
    });

    // Reset filters for approved applications
    $('#reset-filters-approved').click(function() {
        $('#search-approved').val('');
        $('#type-filter-approved').val('');
        $('#date-filter-approved').val('');
        $('#approved_applications tbody tr').show();
    });
});
</script>
@endpush
