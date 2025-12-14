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
        justify-content: space-between;
        align-items: center;
    }

    .pagination .page-item {
        margin: 0 5px;
    }

    .pagination .page-link {
        background-color: #ffffff;
        color: black;
        border: none;
    }

    .pagination .page-link:hover {
        background-color: #f0f0f0;
    }

    .pagination .page-item.active .page-link {
        background-color: #f0f0f0;
        color: black;
        border: none;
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
                        <h3 class="mb-0">Semakan Laporan Akhir Pembinaan Vesel Ikan Khas</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - PPL/PPLD</small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:white;">Senarai Semakan</h4>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No. Kelulusan</th>
                                <th>No. Rujukan Permohonan</th> <!-- New column -->
                                <th>Tarikh</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                             @forelse ($applications as $app)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $app->approval_no ?? ($app->vessel->kelulusan_no ?? '-') }}</td>
                                <td>{{ $app->ref_no ?? 'N/A' }}</td> <!-- Displaying the reference number -->
                                <td>{{ $app->created_at->format('d-m-Y') }}</td>
                                <td>
                                    {{-- @if ($review->is_complete == 0)
                                    <span class="badge badge-danger">Semakan: Tidak Lengkap</span>
                                    @else
                                    <span class="badge badge-success">Semakan</span>
                                    @endif --}}
                                    @if ($app->is_complete == 136)
                                    <span class="badge bg-warning">Semakan Laporan</span>
                                    @elseif ($app->is_complete == 131)
                                    <span class="badge bg-warning">Semakan Tidak Lengkap</span>
                                    @else
                                    <span class="badge bg-warning">Semakan</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('special-vessel-application-new.semakan-ulasan-fa.review_support', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tiada data semakan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $applications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Add JS if needed
</script>
@endpush

