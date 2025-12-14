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
                        <h3 class="mb-0">Pengesahan Dokumen Pelan Lakaran Vesel </h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - P(KEJ)</small>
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
                            {{-- @forelse ($reviews as $index => $review)
                            <tr>
                                <td>{{ $reviews->firstItem() + $index }}</td>
                                <td>{{ $review->vessel->approval_no ?? 'N/A' }}</td>
                                <td>{{ $review->ref_no ?? 'N/A' }}</td> <!-- Displaying reference_number -->
                                <td>{{ $review->created_at->format('d-m-Y') }}</td> --}}
                            @forelse ($applications as $app)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $app->approval_no ?? ($app->vessel->kelulusan_no ?? '-') }}</td>
                                <td>{{ $app->ref_no ?? 'N/A' }}</td> <!-- Displaying the reference number -->
                                <td>{{ $app->created_at->format('d-m-Y') }}</td>
                                <td>
                                    <span class="badge bg-warning">Pengesahan Permohonan</span>
                                </td>

                                <td>
                                    {{-- <a href="{{ route('special-vessel-application-new.pengesahan-ga.verify', $review->id) }}" class="col-md btn btn-primary"> --}}
                                    <a href="{{ route('special-vessel-application-new.pengesahan-ga.verify', $app->id) }}" class="col-md btn btn-primary">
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
                        {{-- {{ $reviews->links() }} --}}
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




