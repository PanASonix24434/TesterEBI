@extends('layouts.app')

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
                        <h3 class="mb-0">Senarai Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - Pemohon </small>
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
                    <h2>tutup page</h2>
                    {{-- <table class="table">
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
                                        {{-- No. --}
                                        <td>{{ $index + 1 }}</td>
                                        {{-- No. Kelulusan Perolehan --}
                                        <td>{{ $app->no_kelulusan_perolehan }}</td>
                                        {{-- No. Pendaftaran Vesel --}
                                        <td>{{ $app->no_pendaftaran_vesel }}</td>
                                        {{-- No. Rujukan --}
                                        <td>{{ $app->no_rujukan }}</td>
                                        {{-- Status --}
                                        <td>
                                            <span class="btn col-md bg-warning"
                                                style="pointer-events: none; cursor: default;">
                                                {{ $app->status_permohonan }}
                                            </span>
                                        </td>
                                        {{-- Jenis Permohonan --}
                                        <td>{{ $app->jenis_permohonan }}</td>
                                        {{-- Tarikh Permohonan --}
                                        <td>{{ \Carbon\Carbon::parse($app->tarikh_permohonan)->format('d/m/Y') }}</td>
                                <td>
                                    {{-- 1. 'no-pin-bayaran.butiran.form
                                    2.'no-pin-bayaran.no-ssd-geran.form
                                    3.'no-pin-bayaran.resit-tinplate.form
                                    4.'no-pin-bayaran.semakan-pengesahan.form
                                    5.'no-pin-bayaran.lesen-fizikal.form
                                     --}
                               <a href="{{ route('no-pin-bayaran.butiran.form', ['uuid' => $app->uuid]) }}" class="btn btn-primary"> <i class="fa fa-search"></i> </a>
                                </td>
                             </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tiada permohonan ditemui.</td>
                                    </tr>
                                @endforelse
                        </tbody>
                    </table> --}}

                    <!-- Pagination Footer -->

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
@endpush
