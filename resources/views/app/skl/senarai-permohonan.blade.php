@extends('layouts.app')

@section('title', 'Senarai Permohonan Bina Baru')

@push('styles')
<style>
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        max-width: 100%;
    }

    /* Fix table to fit screen */
    .table td, .table th {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }

    .table td:nth-child(5), .table th:nth-child(5) {
        max-width: 300px;
    }

    .page-header-purple {
        background-color: #3b2287;
        color: white;
        padding: 20px;
        border-radius: 8px 8px 0 0;
        margin-bottom: 0;
    }

    .page-header-purple h3 {
        color: white;
        margin: 0;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 14px;
        text-align: center;
        min-width: 150px;
    }
    .status-lulus {
        background-color: #198754;
        color: white;
    }
    .status-dalam-semakan {
        background-color: #198754;
        color: white;
    }
    .status-tidak-lulus {
        background-color: #DC3545;
        color: white;
    }
    .status-tidak-lengkap {
        background-color: #DC3545;
        color: white;
    }
    .btn-action-view {
        background-color: #198754;
        border-color: #198754;
        color: white;
    }
    .btn-action-view:hover {
        background-color: #157347;
        border-color: #146c43;
        color: white;
    }
</style>
@endpush

@section('content')

    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
        <div class="container-fluid">

            @if(request()->has('skl_id'))
            {{-- NEW: Filtered by SKL ID --}}
            <div class="row">
                <div class="col-12">
                    <!-- SKL Info Section -->
                    <div class="mb-3">
                        @if(isset($selected_skl))
                            <h3 class="mb-2">Senarai Permohonan Vessel SKL ({{ $selected_skl->no_lesen_skl }})</h3>
                        @else
                            <h3 class="mb-2">Senarai Permohonan Vessel SKL</h3>
                        @endif

                        @if(isset($selected_skl))
                        <div class="alert alert-info">
                            <strong>No. Lesen SKL:</strong> {{ $selected_skl->no_lesen_skl }}
                            <span class="ms-3"><strong>Baki Kuota:</strong> {{ $selected_skl->getCurrentVesselCount() }}/{{ $selected_skl->kuota_maksimum }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Table Container -->
                    <div class="card mb-4">
                        <div class="card-header page-header-purple">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="mb-0">Senarai Permohonan</h3>
                                <button type="button" class="btn btn-light btn-sm" onclick="window.location.href='/permohonanperolehanveselskl/permohonan/create?skl_id={{ request('skl_id') }}'">
                                    <i class="fas fa-plus"></i> Permohonan Baru
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                                @if(isset($skl_applications) && $skl_applications->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead style="background-color: #3b2287; color: white;">
                                                <tr>
                                                    <th style="padding: 15px;">Bil</th>
                                                    <th style="padding: 15px;">No. Rujukan</th>
                                                    <th style="padding: 15px;">No. Vesel</th>
                                                    <th style="padding: 15px;">Zon</th>
                                                    <th style="padding: 15px;">Nama Permohonan</th>
                                                    <th style="padding: 15px;">Tarikh Permohonan</th>
                                                    <th style="padding: 15px;">Status</th>
                                                    <th style="padding: 15px;">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($skl_applications as $key => $application)
                                                    <tr>
                                                        <td style="padding: 15px;">{{ $skl_applications->firstItem() + $key }}</td>
                                                        <td style="padding: 15px;">{{ $application->no_rujukan ?? '-' }}</td>
                                                        <td style="padding: 15px;">{{ $application->no_vesel ?? '-' }}</td>
                                                        <td style="padding: 15px;">{{ $application->zon ?? '-' }}</td>
                                                        <td style="padding: 15px;">PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON {{ $application->zon ?? '' }} - BINA BARU</td>
                                                        <td style="padding: 15px;">{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                        <td style="padding: 15px;">
                                                            @php
                                                                // Check if any stage has tidak_lengkap status
                                                                $hasIncompleteStatus = false;
                                                                $statusesToCheck = [
                                                                    $application->fa_status,
                                                                    $application->kdp_status,
                                                                    $application->ppw_status,
                                                                    $application->ppn_jpls_status,
                                                                    $application->kcspt_status,
                                                                    $application->ppl_status,
                                                                    $application->kcl_status
                                                                ];
                                                                foreach($statusesToCheck as $status) {
                                                                    if($status === 'tidak_lengkap') {
                                                                        $hasIncompleteStatus = true;
                                                                        break;
                                                                    }
                                                                }
                                                            @endphp

                                                            @if($application->pk_spt_status === 'disokong')
                                                                <span class="status-badge status-lulus">Lulus</span>
                                                            @elseif($application->pk_spt_status === 'tidak_disokong')
                                                                <span class="status-badge status-tidak-lulus">Tidak Lulus</span>
                                                            @elseif($hasIncompleteStatus)
                                                                <span class="status-badge status-tidak-lengkap">Tidak Lengkap</span>
                                                            @else
                                                                <span class="status-badge status-dalam-semakan">Dalam Semakan</span>
                                                            @endif
                                                        </td>
                                                        <td style="padding: 15px;">
                                                            <button class="btn btn-action-view btn-sm" title="Lihat" onclick="window.location.href='/skl/show/{{ $application->id }}'">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    @if(isset($skl_applications) && $skl_applications->hasPages())
                                        <div class="d-flex justify-content-center p-3">
                                            {{ $skl_applications->appends(['skl_id' => request('skl_id')])->links() }}
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center py-5">
                                        <h4 class="text-muted">Tiada Permohonan</h4>
                                        <p class="text-muted">Tiada permohonan untuk lesen SKL ini.</p>
                                    </div>
                                @endif
                        </div>
                    </div>
                </div>
            </div>
            @else
            {{-- OLD: Show all applications --}}
            <div class="row">
                <div class="col-12">
                    <!-- Table Container -->
                    <div class="card mb-4">
                        <div class="card-header page-header-purple">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="mb-0">Senarai Permohonan (Semua)</h3>
                            </div>
                        </div>
                        <div class="card-body p-0">
                                @if(isset($all_applications) && $all_applications->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead style="background-color: #3b2287; color: white;">
                                                <tr>
                                                    <th style="padding: 15px;">Bil</th>
                                                    <th style="padding: 15px;">No. Rujukan</th>
                                                    <th style="padding: 15px;">No. Vesel</th>
                                                    <th style="padding: 15px;">Zon</th>
                                                    <th style="padding: 15px;">Nama Permohonan</th>
                                                    <th style="padding: 15px;">Tarikh Permohonan</th>
                                                    <th style="padding: 15px;">Status</th>
                                                    <th style="padding: 15px;">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($all_applications as $key => $application)
                                                    <tr>
                                                        <td style="padding: 15px;">{{ $all_applications->firstItem() + $key }}</td>
                                                        <td style="padding: 15px;">{{ $application->no_rujukan ?? '-' }}</td>
                                                        <td style="padding: 15px;">{{ $application->no_vesel ?? '-' }}</td>
                                                        <td style="padding: 15px;">{{ $application->zon ?? '-' }}</td>
                                                        <td style="padding: 15px;">PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON {{ $application->zon ?? '' }} - BINA BARU</td>
                                                        <td style="padding: 15px;">{{ $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-' }}</td>
                                                        <td style="padding: 15px;">
                                                            @php
                                                                // Check if any stage has tidak_lengkap status
                                                                $hasIncompleteStatus = false;
                                                                $statusesToCheck = [
                                                                    $application->fa_status,
                                                                    $application->kdp_status,
                                                                    $application->ppw_status,
                                                                    $application->ppn_jpls_status,
                                                                    $application->kcspt_status,
                                                                    $application->ppl_status,
                                                                    $application->kcl_status
                                                                ];
                                                                foreach($statusesToCheck as $status) {
                                                                    if($status === 'tidak_lengkap') {
                                                                        $hasIncompleteStatus = true;
                                                                        break;
                                                                    }
                                                                }
                                                            @endphp

                                                            @if($application->pk_spt_status === 'disokong')
                                                                <span class="status-badge status-lulus">Lulus</span>
                                                            @elseif($application->pk_spt_status === 'tidak_disokong')
                                                                <span class="status-badge status-tidak-lulus">Tidak Lulus</span>
                                                            @elseif($hasIncompleteStatus)
                                                                <span class="status-badge status-tidak-lengkap">Tidak Lengkap</span>
                                                            @else
                                                                <span class="status-badge status-dalam-semakan">Dalam Semakan</span>
                                                            @endif
                                                        </td>
                                                        <td style="padding: 15px;">
                                                            <button class="btn btn-action-view btn-sm" title="Lihat" onclick="window.location.href='/skl/show/{{ $application->id }}'">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    @if(isset($all_applications) && $all_applications->hasPages())
                                        <div class="d-flex justify-content-center p-3">
                                            {{ $all_applications->links() }}
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center py-5">
                                        <h4 class="text-muted">Tiada Permohonan</h4>
                                        <p class="text-muted">Anda belum membuat sebarang permohonan.</p>
                                    </div>
                                @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
            {{-- END of conditional rendering --}}

        </div>
    </div>
    </div>

@endsection

@section('scripts')
<script>
    // Auto dismiss alerts after 5 seconds
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
</script>
@endsection