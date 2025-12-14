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
                            <h3 class="mb-0">Senarai Tindakan - Permohonan Perolehan Vesel SKL (Terpakai)</h3>
                            <p class="text-muted">Senarai permohonan terpakai yang memerlukan semakan oleh FA</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Senarai Tindakan</li>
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
                                <h5 class="mb-0 text-white">FA - Permohonan Menunggu Semakan</h5>
                            </div>
                            <div class="card-body">
                                @if($pending_applications->count() > 0)
                                    <!-- Petunjuk -->
                                    <div class="petunjuk-text">
                                        <strong>Petunjuk:</strong>
                                        <span style="margin-right: 15px;">
                                            <span class="status-indicator status-grey"></span> 0-7
                                        </span>
                                        <span style="margin-right: 15px;">
                                            <span class="status-indicator status-yellow"></span> 8-14
                                        </span>
                                        <span>
                                            <span class="status-indicator status-red"></span> 15 hari ke atas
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
                                                        <td>{{ $application->no_pendaftaran_vesel_1 ?: '-' }}</td>
                                                        <td>C</td>
                                                        <td>PERMOHONAN GANTI ENJIN</td>
                                                        <td>{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                        <td>
                                                            @if($application->fa_status === 'lengkap' && $application->lpi_1_status === 'pending_kdp_confirmation')
                                                                <button class="status-btn status-green">Menunggu Pengesahan KDP</button>
                                                            @elseif($application->fa_status === 'lengkap')
                                                                <button class="status-btn status-green">Lengkap - Sila Semak & Hantar</button>
                                                            @elseif($application->fa_status === 'tidak_lengkap')
                                                                <button class="status-btn status-red-btn">Tidak Lengkap - Semakan Dokumen</button>
                                                            @else
                                                                <button class="status-btn status-green">Menunggu Semakan</button>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="d-flex gap-2 justify-content-center">
                                                                <a href="{{ route('pp-kpv-04-b.semakan', $application->id) }}"
                                                                   class="btn btn-success btn-icon" title="Semakan Dokumen">
                                                                    <i class="fas fa-search"></i>
                                                                </a>
                                                                <a href="{{ url('/permohonanperolehanveselskl/terpakai/fa/borang-lpi') }}"
                                                                   class="btn btn-info btn-icon" target="_blank" title="Rujukan Borang LPI">
                                                                    <i class="fas fa-file-alt"></i>
                                                                </a>
                                                                <a href="{{ route('pp-kpv-04-b.cetak-permohonan', $application->id) }}"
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
                                        <h5 class="text-muted">Tiada permohonan untuk semakan</h5>
                                        <p class="text-muted">Permohonan yang diserahkan akan muncul di sini untuk semakan.</p>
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
                                <h5 class="mb-0 text-white">FA - Permohonan Lulus dengan Surat Keputusan</h5>
                            </div>
                            <div class="card-body">
                                @if($approved_applications->count() > 0)
                                    <!-- Petunjuk -->
                                    <div class="petunjuk-text">
                                        <strong>Petunjuk:</strong>
                                        <span style="margin-right: 15px;">
                                            <span class="status-indicator status-grey"></span> 0-7
                                        </span>
                                        <span style="margin-right: 15px;">
                                            <span class="status-indicator status-yellow"></span> 8-14
                                        </span>
                                        <span>
                                            <span class="status-indicator status-red"></span> 15 hari ke atas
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
                                                        <td>{{ $application->no_pendaftaran_vesel_1 ?: '-' }}</td>
                                                        <td>C</td>
                                                        <td>PERMOHONAN TAMBAH ENJIN</td>
                                                        <td>{{ $application->pk_spt_reviewed_at ? $application->pk_spt_reviewed_at->format('d/m/Y') : '-' }}</td>
                                                        <td>
                                                            <button class="status-btn status-green">Lulus</button>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex gap-2 justify-content-center">
                                                                <button type="button" class="btn btn-success btn-icon" onclick="downloadSuratKeputusanFA('{{ $application->id }}')" title="Muat Turun">
                                                                    <i class="fas fa-download"></i>
                                                                </button>
                                                                <a href="{{ route('pp-kpv-04-b.cetak-permohonan', $application->id) }}"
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
// Download Surat Keputusan function for FA
function downloadSuratKeputusanFA(applicationId) {
    if (confirm('Adakah anda ingin memuat turun Surat Keputusan untuk permohonan ini?')) {
        // Create a temporary form to submit the download request
        const form = document.createElement('form');
        form.method = 'GET';
        form.action = '/pp-kpv-04-b/download-surat-keputusan-daerah/' + applicationId;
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

// Navigate to LPI index page where FA can select inspection dates
function navigateToLpiForApplication(applicationId) {
    const url = '{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.index") }}';
    console.log('Navigating to LPI index page for inspection date selection');
    window.location.href = url;
}

// Navigate to LPI index page
function navigateToLpi() {
    const url = '{{ route("permohonanperolehanveselskl.terpakai.fa.borang-lpi.index") }}';
    console.log('Navigating to:', url);
    window.location.href = url;
}
</script>
@endpush