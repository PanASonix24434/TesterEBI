@extends('layouts.app_new_ui')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid py-4 px-3 px-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                {{-- Header --}}
                <div class="card-header text-white fw-semibold rounded-top" style="background-color: #3C2387;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-list me-2"></i>
                            Senarai Permohonan Rayuan
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('appeals.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-2"></i>
                                Buat Permohonan Baharu
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-arrow-left me-2"></i>
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Table --}}
                <div class="card-body p-0">
                    @if($appeals && $appeals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th class="text-center" style="width: 60px;">Bil</th>
                                        <th>No. Rujukan</th>
                                        <th>Jenis Permohonan</th>
                                        <th>Status</th>
                                        <th>Tarikh Hantar</th>
                                        <th class="text-center" style="width: 150px;">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($appeals as $index => $appeal)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>
                                                <span class="fw-semibold text-primary">{{ $appeal->ref_number ?? 'N/A' }}</span>
                                            </td>
                                            <td>
                                                @if($appeal->perakuan && $appeal->perakuan->type === 'kvp07')
                                                    <span class="badge bg-info">Rayuan Pindaan Syarat (KPV-07)</span>
                                                @elseif($appeal->perakuan && $appeal->perakuan->type === 'kvp08')
                                                    <span class="badge bg-warning text-dark">Lanjut Tempoh (KPV-08)</span>
                                                @else
                                                    <span class="badge bg-secondary">Lain-lain</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($appeal->status === 'submitted')
                                                    <span class="badge bg-primary">Dihantar</span>
                                                @elseif($appeal->status === 'under_review')
                                                    <span class="badge bg-warning text-dark">Dalam Semakan</span>
                                                @elseif($appeal->status === 'approved')
                                                    <span class="badge bg-success">Diluluskan</span>
                                                @elseif($appeal->status === 'rejected')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($appeal->status) }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $appeal->created_at ? $appeal->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('appeals.show', $appeal->id) }}" 
                                                       class="btn btn-outline-primary" 
                                                       title="Lihat">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('appeals.status', $appeal->id) }}" 
                                                       class="btn btn-outline-info" 
                                                       title="Status">
                                                        <i class="fas fa-info-circle"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tiada permohonan rayuan dijumpai.</p>
                            <a href="{{ route('appeals.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                Buat Permohonan Baharu
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table th, .table td {
        padding: 14px 16px;
        font-size: 14px;
        vertical-align: middle;
    }
    
    .table tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    @media (max-width: 575.98px) {
        .table th, .table td {
            font-size: 12px;
            padding: 8px 6px;
        }
    }
</style>
@endsection

