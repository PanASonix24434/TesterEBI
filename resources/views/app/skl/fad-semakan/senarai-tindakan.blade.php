@extends('layouts.app')

@push('styles')
    <style>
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
    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Semakan FAD - Permohonan Perolehan Vesel SKL</h3>
                            <p class="text-muted">Senarai permohonan yang memerlukan semakan oleh FAD dan permohonan yang telah lulus</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Semakan FAD</li>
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
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">Permohonan Menunggu Semakan FAD</h5>
                            </div>
                            <div class="card-body">
                                
                                <!-- Filters -->
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" id="search-pending" placeholder="Cari nama pemohon atau ID permohonan...">
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-select" id="type-filter-pending">
                                            <option value="">Semua Jenis</option>
                                            <option value="individu">Individu</option>
                                            <option value="syarikat">Syarikat</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="date" class="form-control" id="date-filter-pending" placeholder="Tarikh Hantar">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-warning" id="reset-filters-pending">
                                            <i class="fas fa-refresh"></i> Reset
                                        </button>
                                    </div>
                                </div>

                                @if($pending_applications->count() > 0)
                                    <!-- Table -->
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th width="5%">Bil.</th>
                                                    <th width="15%">ID Permohonan</th>
                                                    <th width="20%">Nama Pemohon</th>
                                                    <th width="10%">Jenis</th>
                                                    <th width="15%">Tarikh Hantar</th>
                                                    <th width="15%">Status</th>
                                                    <th width="20%">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($pending_applications as $index => $application)
                                                    <tr>
                                                        <td>{{ $pending_applications->firstItem() + $index }}</td>
                                                        <td>
                                                            <code>{{ $application->application_id }}</code>
                                                        </td>
                                                        <td>
                                                            <strong>{{ $application->applicant_name }}</strong>
                                                            <br>
                                                            <small class="text-muted">{{ $application->applicant_email }}</small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $application->jenis_pemilikan === 'individu' ? 'primary' : 'info' }}">
                                                                {{ ucfirst($application->jenis_pemilikan) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            {{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ $application->submitted_at ? $application->submitted_at->format('H:i') : '' }}
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-warning status-badge">
                                                                Menunggu Semakan
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="{{ url('/fad-semakan/semakan/' . $application->application_id) }}" 
                                                                   class="btn btn-success btn-sm">
                                                                    <i class="fas fa-eye"></i> Semakan
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <div>
                                            <p class="text-muted mb-0">
                                                Menunjukkan {{ $pending_applications->firstItem() }} hingga {{ $pending_applications->lastItem() }} 
                                                daripada {{ $pending_applications->total() }} rekod
                                            </p>
                                        </div>
                                        <div>
                                            {{ $pending_applications->links() }}
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Tiada Permohonan Menunggu Semakan</h5>
                                        <p class="text-muted">Semua permohonan telah disemak atau tiada permohonan baru.</p>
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
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0 text-white">Permohonan Lulus dengan Surat Keputusan</h5>
                            </div>
                            <div class="card-body">
                                
                                <!-- Filters -->
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" id="search-approved" placeholder="Cari nama pemohon atau ID permohonan...">
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-select" id="type-filter-approved">
                                            <option value="">Semua Jenis</option>
                                            <option value="individu">Individu</option>
                                            <option value="syarikat">Syarikat</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="date" class="form-control" id="date-filter-approved" placeholder="Tarikh Lulus">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-success" id="reset-filters-approved">
                                            <i class="fas fa-refresh"></i> Reset
                                        </button>
                                    </div>
                                </div>

                                @if($approved_applications->count() > 0)
                                    <!-- Table -->
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th width="5%">Bil.</th>
                                                    <th width="15%">ID Permohonan</th>
                                                    <th width="15%">Nama Pemohon</th>
                                                    <th width="10%">Jenis</th>
                                                    <th width="15%">No. Surat Keputusan</th>
                                                    <th width="15%">Tarikh Jana</th>
                                                    <th width="10%">Status</th>
                                                    <th width="15%">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($approved_applications as $index => $application)
                                                    <tr>
                                                        <td>{{ $approved_applications->firstItem() + $index }}</td>
                                                        <td>
                                                            <code>{{ $application->application_id }}</code>
                                                        </td>
                                                        <td>
                                                            <strong>{{ $application->applicant_name }}</strong>
                                                            <br>
                                                            <small class="text-muted">{{ $application->applicant_email }}</small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $application->jenis_pemilikan === 'individu' ? 'primary' : 'info' }}">
                                                                {{ ucfirst($application->jenis_pemilikan) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <strong>{{ $application->surat_keputusan_number }}</strong>
                                                        </td>
                                                        <td>
                                                            {{ $application->surat_keputusan_generated_at ? $application->surat_keputusan_generated_at->format('d/m/Y') : '-' }}
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ $application->surat_keputusan_generated_at ? $application->surat_keputusan_generated_at->format('H:i') : '' }}
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-success status-badge">
                                                                Lulus
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <button type="button" class="btn btn-success btn-sm" onclick="downloadSuratKeputusanFAD('{{ $application->application_id }}')">
                                                                    <i class="fas fa-download"></i> Muat Turun
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <div>
                                            <p class="text-muted mb-0">
                                                Menunjukkan {{ $approved_applications->firstItem() }} hingga {{ $approved_applications->lastItem() }} 
                                                daripada {{ $approved_applications->total() }} rekod
                                            </p>
                                        </div>
                                        <div>
                                            {{ $approved_applications->links() }}
                                        </div>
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
    // Download Surat Keputusan function for FAD
    function downloadSuratKeputusanFAD(applicationId) {
        if (confirm('Adakah anda ingin memuat turun Surat Keputusan untuk permohonan ini?')) {
            // Create a temporary form to submit the download request
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = '/pk-spt/download-surat-keputusan-daerah/' + applicationId;
            form.target = '_blank'; // Open in new tab
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
    }

    // Search and filter functionality for pending applications
    $(document).ready(function() {
        // Search for pending applications
        $('#search-pending').on('keyup', function() {
            filterTable('pending', $(this).val(), $('#type-filter-pending').val(), $('#date-filter-pending').val());
        });

        $('#type-filter-pending').on('change', function() {
            filterTable('pending', $('#search-pending').val(), $(this).val(), $('#date-filter-pending').val());
        });

        $('#date-filter-pending').on('change', function() {
            filterTable('pending', $('#search-pending').val(), $('#type-filter-pending').val(), $(this).val());
        });

        $('#reset-filters-pending').on('click', function() {
            $('#search-pending').val('');
            $('#type-filter-pending').val('');
            $('#date-filter-pending').val('');
            filterTable('pending', '', '', '');
        });

        // Search for approved applications
        $('#search-approved').on('keyup', function() {
            filterTable('approved', $(this).val(), $('#type-filter-approved').val(), $('#date-filter-approved').val());
        });

        $('#type-filter-approved').on('change', function() {
            filterTable('approved', $('#search-approved').val(), $(this).val(), $('#date-filter-approved').val());
        });

        $('#date-filter-approved').on('change', function() {
            filterTable('approved', $('#search-approved').val(), $('#type-filter-approved').val(), $(this).val());
        });

        $('#reset-filters-approved').on('click', function() {
            $('#search-approved').val('');
            $('#type-filter-approved').val('');
            $('#date-filter-approved').val('');
            filterTable('approved', '', '', '');
        });
    });

    function filterTable(type, search, typeFilter, dateFilter) {
        // This is a basic client-side filter - in production, you'd want server-side filtering
        // Implementation would filter the visible table rows based on the criteria
        console.log('Filtering ' + type + ' table:', search, typeFilter, dateFilter);
    }
</script>
@endpush