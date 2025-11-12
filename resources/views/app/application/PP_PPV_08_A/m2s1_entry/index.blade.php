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
                        <h3 class="mb-0">Maklumat Tarikh Mesyuarat Kick-off Pembinaan Vesel Khas</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - Pemohon</small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:white;">Senarai Semakan</h4>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif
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
                            @forelse ($reviews as $index => $review)
                            <tr>
                                <td>{{ $reviews->firstItem() + $index }}</td>
                                <td>{{ $review->vessel->approval_no ?? 'N/A' }}</td>
                                <td>{{ $review->ref_no ?? 'N/A' }}</td> <!-- Displaying reference_number -->
                                <td>{{ $review->created_at->format('d-m-Y') }}</td>
                                <td>
                                    <span class="badge badge-warning">Isi Tarikh Mesyuarat Kickoff </span>
                                </td>
                                <td>
                                    {{-- <a href="{{ route('special-vessel-application-new.tarikh-kickoff-entry.date_kickoff', $review->id) }}" class="col-md btn btn-primary"> --}}
                                    <a href="{{ route('special-vessel-application-new.permohonan.date_kickoff.show', $review->id) }}" class="col-md btn btn-primary"></a>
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




{{-- @extends('layouts.app')

@push('styles')
    <style type="text/css">
        .btn-custom {
            background-color: #0dac50;
            color: white;
        }

        .btn-custom:hover {
            background-color: #1dbc60;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .pagination {
            justify-content: flex-end;
            margin-top: 20px;
        }

        .pagination .page-item {
            margin: 0;
        }

        .pagination .page-link {
            background-color: white;
            color: black;
            border: 1px solid #dee2e6;
            border-radius: 0;
        }

        .pagination .page-link:hover {
            background-color: #f0f0f0;
        }

        .pagination .page-item.active .page-link {
            background-color: #e9ecef;
            color: black;
            border-color: #dee2e6;
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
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
                            <h3 class="mb-0">Senarai Permohonan Pendaftaran Vesel</h3>
                            <small>terima notifkasi dan tarikh input kick off - Pemohon</small>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                        <h4 class="mb-0" style="color:white;">Senarai Semakan</h4>
                        <a href="{{ route('tarikh-kickoff.entry.preview') }}" class="btn btn-light btn-sm">
                            Buka Borang
                        </a>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>No. Kelulusan</th>
                                    <th>No. Rujukan Permohonan</th>
                                    <th>Tarikh</th>
                                    <th>Semakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reviews as $index => $review)
                                    <tr>
                                        <td>{{ $reviews->firstItem() + $index }}</td>
                                        <td>{{ $review->vessel->approval_no ?? 'N/A' }}</td>
                                        <td>{{ $review->ref_no ?? 'N/A' }}</td>
                                        <td>{{ optional($review->created_at)->format('d-m-Y') }}</td>
                                        <td>
                                            <a href="{{ route('pppv04a.kickoff.create', $review->id) }}"
                                                class="col-md btn btn-primary">
                                                <i class="fas fa-search"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Tiada data
                                            <div class="mt-2">
                                                <a href="{{ route('tarikh-kickoff.entry.preview') }}" class="btn btn-primary btn-sm">
                                                    
                                                </a>
                                            </div>
                                        </td>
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
        // Any custom JS
    </script>
@endpush --}}
