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
                        <h3 class="mb-0">Minit Mesyuarat Kick-off Pembinaan Vesel Khas</h3>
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
                                    @php
                                        $labels = [
                                            '105' => 'Minit Mesyuarat',
                                            '134' => 'Tidak Lengkap - Semakan Ulasan',
                                            '135' => 'Tidak Sah - Pengesahan Minit Mesyuarat',
                                        ];
                                        $normalized = preg_replace('/\D/', '', (string)($app->sequence_no ?? ''));
                                        $label = $labels[$normalized] ?? ($normalized ?: 'N/A');
                                    @endphp
                                    <span class="badge badge-warning">{{ $label }}</span>
                                </td>

                                {{-- <td class="text-end">
                                    <a class="btn btn-primary btn-sm" href="{{ route('special-vessel-application-new.keputusan-minit-mesyuarat.result_kickoff', $review->id) }}">
                                        Keputusan Kickoff
                                    </a>
                                </td> --}}
                                <td>
                                    <a href="{{ route('special-vessel-application-new.keputusan-minit-mesyuarat.result_kickoff', $app->id) }}" class="col-md btn btn-primary">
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





{{-- @extends('layouts.app')

@push('styles')
<style type="text/css">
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
                        <small>Keputusan Minit Mesyuarat - FA(N)</small>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-white">Senarai Permohonan</h4>
                </div>

                <div class="card-body">
                    <!-- Table -->
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>No. Kelulusan Perolehan</th>
                                <th>No. Pendaftaran Vesel</th>
                                <th>No. Rujukan</th>
                                <th>Status Permohonan</th>
                                <th>Jenis Permohonan</th>
                                <th>Tarikh Permohonan</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($applications as $index => $app)
                                    <tr>
                                        {{-- No. -}}
                                        <td>{{ $index + 1 }}</td>
                                        {{-- No. Kelulusan Perolehan -}}
                                        <td>{{ $app->no_kelulusan_perolehan }}</td>
                                        {{-- No. Pendaftaran Vesel -}}
                                        <td>{{ $app->no_pendaftaran_vesel }}</td>
                                        {{-- No. Rujukan -}}
                                        <td>{{ $app->no_rujukan }}</td>
                                        {{-- Status -}}
                                        <td>
                                            <span class="btn col-md bg-warning"
                                                style="pointer-events: none; cursor: default;">
                                                {{ $app->status_permohonan }}
                                            </span>
                                        </td>
                                        {{-- Jenis Permohonan -}}
                                        <td>{{ $app->jenis_permohonan }}</td>
                                        {{-- Tarikh Permohonan --}
                                        <td>{{ \Carbon\Carbon::parse($app->tarikh_permohonan)->format('d/m/Y') }}</td>
                                <td>
                               <a href="{{ route('tarikh-kickoff.keputusan-minit.result_kickoff', ['uuid' => $app->uuid]) }}" class="btn btn-primary"> <i class="fa fa-search"></i> </a>

                                </td>
                             </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tiada permohonan ditemui.</td>
                                    </tr>
                                @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination Footer --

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
