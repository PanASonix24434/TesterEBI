@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .form-label { font-weight: 600; margin-bottom: 0.5rem; }
        .readonly { background-color: #f8f9fa; }
        .document-item { border: 1px solid #dee2e6; border-radius: 0.375rem; padding: 1rem; margin-bottom: 1rem; }
        .document-preview { max-width: 100%; max-height: 400px; border: 1px solid #dee2e6; }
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
                        <h3 class="mb-0">Dokumen Status: {{ $statusHistory->status }}</h3>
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
                                        <label class="form-label">No. Rujukan Permohonan</label>
                                        <input type="text" class="form-control readonly" value="{{ $application->reference_number ?? '—' }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Status</label>
                                        <input type="text" class="form-control readonly" value="{{ $statusHistory->status }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tarikh</label>
                                        <input type="text" class="form-control readonly" value="{{ \Carbon\Carbon::parse($statusHistory->created_at)->format('d/m/Y H:i:s') }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Documents Section -->
                            <div class="p-3">
                                <h4 class="mb-4">Dokumen Berkaitan</h4>
                                
                                @if($documents->count() > 0)
                                    @foreach($documents as $document)
                                        <div class="document-item">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <h6 class="mb-2">{{ $document->file_name }}</h6>
                                                    <p class="text-muted mb-2">{{ $document->keterangan ?: 'Tiada keterangan' }}</p>
                                                    <small class="text-muted">
                                                        Dimuat naik pada: {{ \Carbon\Carbon::parse($document->created_at)->format('d/m/Y H:i:s') }}
                                                    </small>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    @if($document->file_path && $document->file_name && file_exists(storage_path('app/public/' . $document->file_path)))
                                                        <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" class="btn btn-primary btn-sm">
                                                            <i class="fas fa-eye"></i> Lihat Dokumen
                                                        </a>
                                                        <a href="{{ asset('storage/' . $document->file_path) }}" download class="btn btn-outline-primary btn-sm">
                                                            <i class="fas fa-download"></i> Muat Turun
                                                        </a>
                                                    @elseif($document->file_path && $document->file_name)
                                                        <span class="text-warning">
                                                            <i class="fas fa-exclamation-triangle"></i> Fail tidak wujud di pelayan
                                                        </span>
                                                        <small class="d-block text-muted">Fail mungkin telah dipadam atau dipindahkan</small>
                                                    @else
                                                        <span class="text-warning">
                                                            <i class="fas fa-exclamation-triangle"></i> Fail tidak dimuat naik dengan betul
                                                        </span>
                                                        <small class="d-block text-muted">Tiada maklumat fail</small>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <!-- Document Preview -->
                                            @if($document->file_path)
                                                @php
                                                    $extension = strtolower(pathinfo($document->file_name, PATHINFO_EXTENSION));
                                                @endphp
                                                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                                                    <div class="mt-3">
                                                        <img src="{{ asset('storage/' . $document->file_path) }}" alt="{{ $document->file_name }}" class="document-preview">
                                                    </div>
                                                @elseif($extension === 'pdf')
                                                    <div class="mt-3">
                                                        <iframe src="{{ asset('storage/' . $document->file_path) }}" width="100%" height="400px" style="border: 1px solid #dee2e6;"></iframe>
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> Tiada dokumen berkaitan dengan status ini.
                                    </div>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="p-3 border-top">
                                <a href="{{ route('slp-luar-negara.permohonan.show', $application->id) }}#tab-status" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali ke Semakan
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
