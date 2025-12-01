@extends('layouts.app')
@include('layouts.page_title')

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Permohonan No. Tukar Pendaftaran Vesel</h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-end">
                        <a href="{{ route('vessel.vessel-change-request.search') }}" class="btn btn-primary">
                            <i class="fa fa-search me-1"></i> Cari Vesel
                        </a>
                    </div>
                </div>
            </div>
            <div>
                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Senarai Permohonan</h4>
                            </div>
                            <div class="card-body" style="margin-left:30px;">
                                <br/>
                                <div class="table-responsive table-card">
                                    @if(($role->name ?? '') !== 'Pemohon')
                                    <div class="mb-2" style="font-size:14px;">
                                        <span class="me-2"><b>Petunjuk:</b></span>
                                        <span class="d-inline-flex align-items-center me-3">
                                            <span class="rounded-circle d-inline-block bg-secondary me-1" style="width:10px;height:10px;"></span>
                                            <span>0–4 hari</span>
                                        </span>
                                        <span class="d-inline-flex align-items-center me-3">
                                            <span class="rounded-circle d-inline-block bg-warning me-1" style="width:10px;height:10px;"></span>
                                            <span>≥ 5 hari</span>
                                        </span>
                                        <span class="d-inline-flex align-items-center">
                                            <span class="rounded-circle d-inline-block bg-danger me-1" style="width:10px;height:10px;"></span>
                                            <span>≥ 10 hari</span>
                                        </span>
                                    </div>
                                    @endif
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th class="text-sm-center"><b>Bil</b></th>
                                                <th class="text-sm-center"><b>No. Rujukan</b></th>
                                                <th class="text-sm-center"><b>No. Vesel</b></th>
                                                <th class="text-sm-center"><b>Zon Vesel</b></th>
                                                <th class="text-sm-center"><b>Nama Permohonan</b></th>
                                                <th class="text-sm-center"><b>Tarikh Permohonan</b></th>
                                                <th class="text-sm-center"><b>Status</b></th>
                                                <!-- only pemohon can see no. pin -->
                                                @if($role->name === 'Pemohon')
                                                <th class="text-sm-center"><b>No. PIN</b></th>
                                                @endif
                                                <th class="text-sm-center"><b>Tindakan</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
@php
    // Role-aware labels: Applicant vs Officer views
    $labelsApplicant = [
        'submitted'               => 'Dihantar',
        'reviewed_by_ppl'         => 'Diproses Daerah',
        'reviewed_by_kcl'         => 'Diproses Negeri',
        'reviewed_by_pk'          => 'Diproses PK(SPT)',
        'set_tarikh_lpi'          => 'Cadangan Tarikh Pemeriksaan',
        'sahkan_tarikh_lpi'       => 'Menunggu Pengesahan Tarikh',
        'tarikh_periksa_lpi'      => 'Mohon Tarikh Pemeriksaan',
        'laporan_lpi'             => 'Laporan LPI',
        'review_lpi'              => 'Semakan LPI',
        'input_ssd_lama'          => 'Input SSD (Lama)',
        'input_resit'             => 'Terimaan Bayaran',
        'input_ssd_cetak_lesen'   => 'Cetak Lesen',
    ];
    $labelsOfficer = [
        'submitted'               => 'Permohonan Baharu',
        'reviewed_by_ppl'         => 'Semakan Dokumen',
        'reviewed_by_kcl'         => 'Semakan Negeri',
        'reviewed_by_pk'          => 'Semakan PK(SPT)',
        'set_tarikh_lpi'          => 'Cadang Tarikh Pemeriksaan (Pemohon)',
        'sahkan_tarikh_lpi'       => 'Sahkan Tarikh Pemeriksaan',
        'tarikh_periksa_lpi'      => 'Tetapkan Tarikh Pemeriksaan',
        'laporan_lpi'             => 'Laporan LPI',
        'review_lpi'              => 'Semakan LPI',
        'input_ssd_lama'          => 'Input SSD (Lama)',
        'input_resit'             => 'Terimaan Bayaran',
        'input_ssd_cetak_lesen'   => 'Cetak Lesen',
    ];
    $isOfficer = (($role->name ?? '') !== 'Pemohon');
    $statusLabels = $isOfficer ? $labelsOfficer : $labelsApplicant;
@endphp
@forelse ($applications as $i => $app)
    <tr>
        <td class="text-sm-center">
            @php
                $lastChangedAt = $app->last_workflow_at ?? $app->last_status_at ?? $app->updated_at ?? $app->tarikh_mohon;
                $daysSince     = \Carbon\Carbon::parse($lastChangedAt)->diffInDays(now());
                $dotBgClass    = $daysSince >= 10 ? 'bg-danger' : ($daysSince >= 5 ? 'bg-warning' : 'bg-secondary');
            @endphp
            <span class="d-inline-flex align-items-center justify-content-center">
                <span>{{ $i + 1 }}</span>
                @if(($role->name ?? '') !== 'Pemohon')
                    <span class="rounded-circle d-inline-block ms-2 {{ $dotBgClass }}" style="width:10px;height:10px;"></span>
                @endif
            </span>
        </td>
        <td class="text-sm-center">{{ $app->no_rujukan }}</td>
        <td class="text-sm-center">{{ $app->no_vesel }}</td>
        <td class="text-sm-center">{{ $app->pangkalan }}</td>
        <td class="text-sm-center">{{ $app->nama_permohonan }}</td>
        <!-- format DD/MM/YYYY -->
        <td class="text-sm-center">{{ \Carbon\Carbon::parse($app->tarikh_mohon)->format('d/m/Y') }}</td>
        <td class="text-sm-center">
            @php
                $currentKey = $app->workflow_step ?: $app->status;
                $isNegative = (int)($app->workflow_negative ?? 0) === 1;
                // Only officers see red; applicants always green
                $bgClass = ($isOfficer && $isNegative) ? 'bg-danger' : 'bg-success';
                $baseLabel = $statusLabels[$currentKey] ?? strtoupper(str_replace('_',' ',$currentKey));
                // Don't show "Tidak Lengkap" for Pemohon role
                $displayLabel = ($isNegative && $isOfficer) ? 'Tidak Lengkap - ' . $baseLabel : $baseLabel;
            @endphp
            <span class="d-inline-flex align-items-center justify-content-center text-white fw-bold rounded text-wrap {{ $bgClass }}" style="min-width:260px; white-space: normal; padding:.375rem .75rem; pointer-events:none; cursor: default;">
                {{ $displayLabel }}
            </span>
        </td>
        @if($role->name === 'Pemohon')
        <td class="text-sm-center">{{ $app->cetakan_pin ?? '(PIN)' }}</td>
        @endif
        <td class="text-sm-center">
            @php $btnIsNegative = (int)($app->workflow_negative ?? 0) === 1; @endphp
            <a href="{{ route('vessel.vessel-change-request.view', $app->id) }}" class="btn {{ ($isOfficer && $btnIsNegative) ? 'btn-danger' : 'btn-success' }} fw-bold d-inline-flex align-items-center justify-content-center">
                <i class="fa fa-search"></i>
            </a>
        </td>
    </tr>
@empty
    <tr>
        <td class="text-center" colspan="9">Tiada permohonan.</td>
    </tr>
@endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <br/>
                                <!-- if user role is Pemohon, show button mohon -->
                                @if($role->name === 'Pemohon')
                                <a href="{{ route('vessel.vessel-change-request.create') }}" class="btn btn-secondary" title="Tambah Permohonan">
                                    <i class="fa fa-plus me-1"></i> Mohon
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
@endsection 