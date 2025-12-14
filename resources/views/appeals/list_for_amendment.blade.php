<<<<<<< HEAD
@extends('layouts.app_new_ui')
=======
@extends('layouts.app')
>>>>>>> testerebi/pali_MS04&MS05_2

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid py-4 px-3 px-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                {{-- Header --}}
<<<<<<< HEAD
                <div class="card-header text-white fw-semibold rounded-top" style="background-color: #3C2387;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if(isset($reviewType) && $reviewType === 'ppl')
                                @if($applicationType === 'kvp07')
                                    Semakan PPL - Permohonan Rayuan Pindaan Syarat
                                @elseif($applicationType === 'kvp08')
                                    Semakan PPL - Permohonan Lanjut Tempoh Sah Kelulusan Perolehan
                                @else
                                    Semakan PPL - Lain-lain Permohonan
                                @endif
                            @elseif(isset($reviewType) && $reviewType === 'kcl')
                                @if($applicationType === 'kvp07')
                                    Semakan KCL - Permohonan Rayuan Pindaan Syarat
                                @elseif($applicationType === 'kvp08')
                                    Semakan KCL - Permohonan Lanjut Tempoh Sah Kelulusan Perolehan
                                @else
                                    Semakan KCL - Lain-lain Permohonan
                                @endif
                            @elseif(isset($reviewType) && $reviewType === 'pk')
                                @if($applicationType === 'kvp07')
                                    Semakan PK - Permohonan Rayuan Pindaan Syarat
                                @elseif($applicationType === 'kvp08')
                                    Semakan PK - Permohonan Lanjut Tempoh Sah Kelulusan Perolehan
                                @else
                                    Semakan PK - Lain-lain Permohonan
                                @endif
                            @else
                                @if($applicationType === 'kvp07')
                                    Senarai Permohonan Rayuan Pindaan Syarat
                                @elseif($applicationType === 'kvp08')
                                    Senarai Permohonan Lanjut Tempoh Sah Kelulusan Perolehan
                                @else
                                    Lain-lain Permohonan
                                @endif
                            @endif
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            @if(!isset($reviewType))
                                <a href="{{ route('appeals.create', ['type' => $applicationType ?? null]) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus me-2"></i>
                                    Tambah Permohonan
                                </a>
                            @endif
=======
                <div class="card-header text-white fw-semibold rounded-top" style="background-color: #007bff;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if($applicationType === 'kvp07')
                                Senarai Permohonan Rayuan Pindaan Syarat (KPV-07)
                            @elseif($applicationType === 'kvp08')
                                Senarai Permohonan Lanjut Tempoh Sah Kelulusan Perolehan (KPV-08)
                            @else
                                Lain-lain Permohonan
                            @endif
                        </div>
                        @if($applicationType)
>>>>>>> testerebi/pali_MS04&MS05_2
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-arrow-left me-2"></i>
                                Kembali ke Laman Utama
                            </a>
<<<<<<< HEAD
                        </div>
                    </div>
                </div>

                {{-- Legend Section --}}
                <div class="card-body py-3" style="background-color: #f8f9fa;">
                    <div class="d-flex align-items-center gap-4">
                        <span class="fw-bold text-dark">Petunjuk:</span>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle" style="width: 12px; height: 12px; background-color: #6c757d;"></div>
                            <span class="text-muted small">0-7 hari</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle" style="width: 12px; height: 12px; background-color: #ffc107;"></div>
                            <span class="text-muted small">8-14 hari</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle" style="width: 12px; height: 12px; background-color: #dc3545;"></div>
                            <span class="text-muted small">>14 hari</span>
                        </div>
=======
                        @endif
>>>>>>> testerebi/pali_MS04&MS05_2
                    </div>
                </div>

                {{-- Table --}}
                <div class="card-body p-0">
                    <div id="amendment-list">
                        @include('appeals.list_for_amendment_table', ['appeals' => $applications])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table th, .table td {
        padding: 14px 16px;
        font-size: 14px;
    }
    @media (max-width: 575.98px) {
        .table th, .table td {
            font-size: 12px;
            padding: 8px 6px;
        }
        .card-header {
            font-size: 14px;
        }
    }
    .hover-row:hover {
        background-color: #f8f9fc;
        transition: background-color 0.2s ease;
    }
    .card-header {
        font-size: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    .btn-light:hover {
        background-color: #e2e6ea;
    }
    .pagination .page-link {
        border-radius: 6px;
    }
    .table td i {
        font-size: 14px;
    }
</style>

<script>
    window.Echo.channel('amendments')
        .listen('AppealUpdated', (e) => {
<<<<<<< HEAD
            fetch('{{ url("/amendments/list") }}')
=======
            fetch('/amendments/list')
>>>>>>> testerebi/pali_MS04&MS05_2
                .then(response => response.text())
                .then(html => {
                    document.getElementById('amendment-list').innerHTML = html;
                });
        });
</script>

@endsection
