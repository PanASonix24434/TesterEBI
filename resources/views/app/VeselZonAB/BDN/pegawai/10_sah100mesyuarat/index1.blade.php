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
                        <h3 class="mb-0">Pengesahan Tarikh Mesyuarat 100% Pembinaan Vesel Zon A/B</h3>
                        <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - P(KEJ)</small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:white;">Senarai Semakan</h4>
                </div>

                <div class="card-body">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Bil.</th>
                                <th>No. Rujukan Permohonan</th>
                                <th>No. Vesel</th>
                                <th>Zon Vesel</th>
                                <th>Nama Permohonan</th>
                                <th>Tarikh Permohonan</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reviews as $index => $review)
                            <tr>
                                <td>{{ $reviews->firstItem() + $index }}</td>
                                <td>{{ $review->ref_no ?? 'N/A' }}</td>
                                <td>{{ $review->vessel->no_pendaftaran ?? 'N/A' }}</td>
                                <td>{{ $review->vessel->zon ?? 'N/A' }}</td>
                                <td>Permohonan Pendaftaran Vesel Zon A/B (Bina Baru dalam Negara)</td>
                                <td>{{ $review->created_at->format('d-m-Y') }}</td>
                                <td>
                                    @if($review->sequence_no == '112')
                                        <span class="btn btn-warning btn-sm" style="pointer-events: none; cursor: default;">Sahkan Tarikh Mesyuarat 100%</span>
                                    @else
                                        <span class="btn btn-secondary btn-sm" style="pointer-events: none; cursor: default;">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('mppi-vessel-application-veselzonab.100-vessel-construction-confirmation.create', $review->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Tiada data semakan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $reviews->links() }}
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
