@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .form-label { font-weight: 600; margin-bottom: 0.5rem; }
        .readonly { background-color: #f8f9fa; }
        .status-badge { font-size: 1.1rem; padding: 0.5rem 1rem; }
        .timeline-item { border-left: 3px solid #007bff; padding-left: 1rem; margin-bottom: 1.5rem; }
        .timeline-item.current { border-left-color: #28a745; }
        .timeline-item.completed { border-left-color: #6c757d; }
    </style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-9">
                    <div class="mb-5">
                        <h3 class="mb-0">Butiran Status Permohonan</h3>
                    </div>
                </div>
            </div>
            <div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-10">

                            <!-- Header Summary -->
                            <div class="p-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Pemohon</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->user->name ?? '-' }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">No. Kad Pengenalan</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->user->username ?? '-' }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">No. Rujukan Permohonan</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->reference_number ?? '—' }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Status Semasa</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->current_stage ?? 'PEMOHON' }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Details -->
                            <div class="p-3">
                                <h4 class="mb-4">Butiran Status: {{ $statusHistory->status }}</h4>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Status</label>
                                        <div>
                                            <span class="badge bg-primary status-badge">{{ $statusHistory->status }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tarikh & Masa</label>
                                        <input type="text" class="form-control readonly" value="{{ \Carbon\Carbon::parse($statusHistory->created_at)->format('d/m/Y H:i:s') }}" readonly>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Ulasan / Keterangan</label>
                                        <textarea class="form-control readonly" rows="4" readonly>{{ $statusHistory->remarks ?: 'Tiada ulasan' }}</textarea>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="row mt-4 mb-4">
                                    <a href="{{ route('slp-luar-negara.permohonan.show', $application->id) }}#tab-status" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali ke Semakan
                                    </a>
                                </div>
                            </div>

                            <!-- Timeline Context -->
                            <div class="p-3 border-top">
                                <h5 class="mb-3">Sejarah Status Permohonan</h5>
                                
                                @foreach($allHistory as $item)
                                    <div class="timeline-item {{ $item->id === $statusHistory->id ? 'current' : ($item->created_at < $statusHistory->created_at ? 'completed' : '') }}">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    <span class="badge bg-{{ $item->id === $statusHistory->id ? 'success' : 'secondary' }}">
                                                        {{ $item->status }}
                                                    </span>
                                                </h6>
                                                <p class="mb-1 text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i:s') }}</p>
                                                @if($item->remarks)
                                                    <p class="mb-0">{{ $item->remarks }}</p>
                                                @endif
                                            </div>
                                            @if($item->id === $statusHistory->id)
                                                <span class="badge bg-success">Status Dipilih</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

