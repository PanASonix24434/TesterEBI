@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0dac50;
        color: white;
    }

    .btn-custom:hover {
        background-color: #1dbc60;
    }

    .table th, .table td {
        vertical-align: middle;
    }

    /* Custom Pagination Style */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
    }

    .pagination .page-item {
        margin: 0;
    }

    .pagination .page-link {
        background-color: #ffffff;
        color: #495057;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 8px 12px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .pagination .page-link:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }

    .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
        font-weight: 600;
    }

    .pagination .page-item.disabled .page-link {
        background-color: #f8f9fa;
        color: #6c757d;
        border-color: #dee2e6;
        cursor: not-allowed;
    }

    /* Page info text */
    .pagination-info {
        text-align: center;
        color: #6c757d;
        font-size: 14px;
        margin-top: 10px;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Senarai Pemeriksaan Vesel </h3>
                        <small>Permohonan Vesel MPPI (Terpakai Tempatan) - FA (D)</small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:white;">Senarai Pemeriksaan Vesel</h4>
                </div>

                <div class="card-body">
    {{-- Display success/error messages if you have them here --}}
    @if(session('success'))
        <div class="alert alert-success mt-3" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mt-3" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Bil.</th>
                    <th>No. Rujukan</th>
                    <th>No. Pendaftaran Vesel Induk</th>
                    <th>Zona</th>
                    <th>Pemohon</th>
                    <th>Tarikh Permohonan</th>
                    <th>Tarikh Pemeriksaan Vesel</th>
                    <th>Paparan Permohonan</th>
                </tr>
            </thead>
            <tbody>
                            @forelse ($reviews as $index => $review)
                            <tr>
                                <td>{{ $reviews->firstItem() + $index }}</td>
                                <td>{{ $review->no_rujukan }}</td>
                                <td>{{ $review->no_pendaftaran_vesel_1 ?? '-' }}</td>
                                <td>{{ $review->negeri_asal_vesel_1 ?? '-' }}</td>
                                <td>{{ $review->applicant_name ?? $review->nama_syarikat ?? '-' }}</td>
                                <td>{{ $review->submitted_at ? $review->submitted_at->format('d/m/Y H:i:s') : '-' }}</td>
                                <td>
                                    @if($review->lpi_1_inspection_date)
                                        {{ $review->lpi_1_inspection_date->format('d/m/Y H:i') }}
                                        @if($review->lpi_1_status == 'pending_kdp_confirmation')
                                            <br><small class="text-warning"><i class="fas fa-clock"></i> Menunggu Pengesahan KDP</small>
                                        @elseif($review->lpi_1_status == 'confirmed')
                                            <br><small class="text-success"><i class="fas fa-check-circle"></i> Disahkan KDP</small>
                                        @endif
                                    @else
                                        <span class="text-muted">Belum ditetapkan</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('permohonanperolehanveselskl.terpakai.fa.borang-lpi.create', $review->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tiada data semakan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if($reviews->hasPages())
                    <div class="mt-4">
                        <div class="d-flex justify-content-center">
                            {{ $reviews->links() }}
                        </div>
                        <div class="pagination-info">
                            Memaparkan {{ $reviews->firstItem() }} - {{ $reviews->lastItem() }} daripada {{ $reviews->total() }} rekod
                        </div>
                    </div>
                    @endif
</div>
            </div>
        </div>
    </div>
</div>
@endsection

