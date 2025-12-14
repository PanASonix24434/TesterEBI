@extends('layouts.app')

@section('title', 'Sokongan Permohonan KDP - Permohonan Perolehan Vesel SKL (Terpakai)')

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
                            <h3 class="mb-0">Sokongan Permohonan KDP - Permohonan Perolehan Vesel SKL (Terpakai)</h3>
                            <p class="text-muted">Senarai permohonan terpakai yang memerlukan sokongan oleh KDP</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Sokongan KDP</li>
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
                                <h5 class="mb-0 text-white">KDP - Permohonan Menunggu Sokongan</h5>
                            </div>
                            <div class="card-body">
                                <!-- Officer Assignment Button -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <a href="{{ route('permohonanperolehanveselskl.terpakai.kdp.borang-lpi.index') }}"
                                           class="btn btn-warning">
                                            <i class="fas fa-calendar-check me-2"></i>
                                            Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai
                                        </a>
                                    </div>
                                </div>

                                @if($applications->count() > 0)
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
                                                @foreach($applications as $index => $application)
                                                    @php
                                                        $daysElapsed = $application->submitted_at ? now()->diffInDays($application->submitted_at) : 0;
                                                        $statusClass = 'status-grey';
                                                        if ($daysElapsed >= 15) {
                                                            $statusClass = 'status-red';
                                                        } elseif ($daysElapsed >= 8) {
                                                            $statusClass = 'status-yellow';
                                                        }
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            <span class="status-indicator {{ $statusClass }}"></span>
                                                            {{ $applications->firstItem() + $index }}
                                                        </td>
                                                        <td>{{ $application->no_rujukan ?: '-' }}</td>
                                                        <td>{{ $application->no_pendaftaran_vesel_1 ?: '-' }}</td>
                                                        <td>C</td>
                                                        <td>Permohonan Perolehan Vesel SKL (Terpakai)</td>
                                                        <td>{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                        <td>
                                                            <button class="status-btn status-green">Menunggu Sokongan</button>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex gap-2 justify-content-center">
                                                                <a href="{{ route('kdp-sokongan-terpakai.semakan', $application->id) }}"
                                                                   class="btn btn-success btn-icon" title="Semakan Dokumen">
                                                                    <i class="fas fa-search"></i>
                                                                </a>
                                                                <a href="{{ route('terpakai.cetak-status-permohonan', $application->id) }}"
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
                                        {{ $applications->links() }}
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Tiada permohonan untuk sokongan</h5>
                                        <p class="text-muted">Permohonan yang telah lulus semakan FAD akan muncul di sini untuk sokongan KDP.</p>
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
});
</script>
@endpush
