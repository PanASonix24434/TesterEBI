@extends('layouts.app_new')

@push('styles')
    @include('inc.datatables_css')
@endpush

@section('content')
@auth
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <!-- Page header -->
                   <div class="mb-5 d-flex justify-content-between align-items-center">
    <h3 class="mb-0">Permohonan Lesen Membeli Benih Kerang Semulajadi</h3>

   @php
    // Filter approved permohonans with status_pengesahan_kebun == 'lulus'
    $approvedPermohonans = $permohonans->filter(fn($item) => $item->status_pengesahan_kebun === 'lulus');
    
    // Latest approved baki kerang
    $latestApproved = $approvedPermohonans->sortByDesc('created_at')->first();
    $latestBakiKerang = $latestApproved ? $latestApproved->jumlah_baki_kerang : 0;
    
    // Check if user already submitted "guna baki" application
    $alreadyUsedBaki = $permohonans->contains('jenis_permohonan', 'guna_baki');
    
    // Check if user has any pending or undecided permohonan (e.g. keputusan not 'lulus' or empty)
    $hasPending = $permohonans->contains(function($item) {
        return empty($item->keputusan) || $item->keputusan !== 'lulus';
    });
@endphp

@if ($latestBakiKerang > 0 && !$alreadyUsedBaki && !$hasPending)
    <a href="{{ route('application-kerang.form-kerang.create-guna-baki') }}" 
       class="btn text-white" 
       style="background-color: #432889;">
        <i class="fas fa-plus-circle"></i> Mohon Guna Baki
    </a>
@elseif ($latestBakiKerang > 0 && $alreadyUsedBaki)
    <button class="btn btn-secondary" disabled>
        Mohon Guna Baki Tidak Aktif<br>
        <small class="d-block">Anda telah guna baki kerang.</small>
    </button>
@elseif ($hasPending)
    <button class="btn btn-warning" disabled>
        Permohonan Tertunda<br>
        <small class="d-block">Sila tunggu keputusan permohonan sebelum membuat permohonan baru.</small>
    </button>
@endif
</div>
                </div>
            </div>

            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- content -->
                        <div class="card card-primary">
                            <div class="card-header text-white fw-bold"
                                 style="background-color: #432889; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                                Senarai Permohonan
                            </div>
                            <div class="card-body">
                                <!-- content card -->
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Bil.</th>
                                                <th>Nama Permohonan</th>
                                                <th>Keputusan</th>
                                                <th>Semakan</th>
                                                <th>Baki Kerang (KG)</th>
                                                <th>Surat Keputusan</th>
                                                <th style="width: 120px;">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($permohonans as $index => $permohonan)
                                                <tr>
                                                    <td>{{ $index + 1 }}.</td>
                                                    <td>{{ $permohonan->user_name }}</td>

                                                    {{-- Keputusan --}}
                                                    <td>
                                                        @if ($permohonan->keputusan === 'lulus')
                                                            <span class="badge bg-success">Lulus</span>
                                                        @elseif ($permohonan->keputusan === 'tidak lulus')
                                                            <span class="badge bg-danger mb-1 d-block">Tidak Lulus</span>
                                                            @if (!empty($permohonan->ulasan_keputusan))
                                                                <div class="alert alert-warning p-2 mt-1 mb-0" role="alert">
                                                                    <strong>Ulasan Keputusan:</strong> {{ $permohonan->ulasan_keputusan }}
                                                                </div>
                                                            @endif
                                                        @else
                                                            <span class="badge bg-secondary">Tiada Keputusan</span>
                                                        @endif
                                                    </td>

                                                    {{-- Semakan --}}
                                                    <td>
                                                        @if ($permohonan->status_semakan === 'lengkap')
                                                            <span class="badge bg-success">Disemak</span>
                                                        @elseif ($permohonan->status_semakan === 'tidak_lengkap')
                                                            <span class="badge bg-danger mb-1 d-block">Tidak Lengkap</span>
                                                            @if (!empty($permohonan->ulasan))
                                                                <div class="alert alert-warning p-2 mt-1 mb-0" role="alert">
                                                                    <strong>Ulasan Semakan:</strong> {{ $permohonan->ulasan }}
                                                                </div>
                                                            @endif
                                                        @else
                                                            <span class="badge bg-secondary">Belum Disemak</span>
                                                        @endif
                                                    </td>

                                                    {{-- Baki Kerang --}}
                                                    <td>{{ number_format($permohonan->jumlah_baki_kerang ?? 0, 2) }}</td>

                                                    {{-- Surat Keputusan --}}
                                                    <td class="text-center">
                                                        @if ($permohonan->keputusan === 'lulus' && $permohonan->status_semakan === 'lengkap' && isset($permohonan->permohonan_id))
                                                            <a href="{{ route('application-kerang.form-kerang.download-keputusan', $permohonan->permohonan_id) }}" class="btn btn-sm btn-outline-primary" title="Muat Turun PDF">
                                                                <i class="fas fa-file-pdf"></i> PDF
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>

                                                    {{-- Tindakan --}}
                                                    <td class="text-center">
                                                        <a href="{{ route('application-kerang.form-kerang.create') }}" class="text-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <!-- content card -->
                            </div>
                        </div>
                        <!-- content -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@else
<div class="container mt-5">
    <div class="alert alert-warning text-center">
        Sila <a href="{{ route('login') }}">log masuk</a> untuk melihat kandungan ini.
    </div>
</div>
@endauth
@endsection

@push('scripts')
    @include('inc.datatables_js')
@endpush
