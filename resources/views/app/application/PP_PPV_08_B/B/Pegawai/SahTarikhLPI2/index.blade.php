@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms ?? 'Pendaftaran Vesel & Peralatan Menangkap Ikan (PP-PPV-04-B)' }}</h3>
                            <small>{{ $moduleName->name ?? 'FA Sah Tarikh LPI (2)' }}</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                Senarai Permohonan
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table-borderless table-hover table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Bil</th>
                                                <th>No. Rujukan</th>
                                                <th>No. Vesel</th>
                                                <th>Zon</th>
                                                <th>Nama Permohonan</th>
                                                <th>Tarikh Permohonan</th>
                                                <th>Status</th>
                                                <th>Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- @php
                                                $dynamicRowOffset = 6;
                                                $applicationItems = collect($applications ?? []);
                                                $statusLabel = $statusInfo['label'] ?? 'Sedia untuk pengesahan tarikh';
                                            @endphp
                                            @if ($applicationItems->isNotEmpty())
                                                @foreach ($applicationItems as $i => $row)
                                                    @php
                                                        $refNo = $row->reference_no
                                                            ?? $row->no_rujukan
                                                            ?? optional($row->fetchPin)->pin
                                                            ?? '-';
                                                        $vesselNo = optional($row->vessel)->registration_no
                                                            ?? optional($row->vessel)->no
                                                            ?? optional($row->vessel)->registrationNo
                                                            ?? '-';
                                                        $zon = optional($row->vessel)->zone ?? '-';
                                                        $appName = optional($row->applicationType)->name
                                                            ?? optional($row->applicationType)->name_ms
                                                            ?? 'Pendaftaran Vesel & Peralatan Menangkap Ikan (PP-PPV-04-B)';
                                                        $tarikh = optional($row->created_at)?->format('d/m/Y') ?? '-';
                                                        $statusText = optional($row->applicationStatus)->name
                                                            ?? optional($row->applicationStatus)->name_ms
                                                            ?? $statusLabel;
                                                        $statusCode = optional($row->applicationStatus)->code ?? null;
                                                    @endphp --}}
                                            @php
    $dynamicRowOffset = 6;
    $applicationItems = collect($applications ?? []);
@endphp
@if ($applicationItems->isNotEmpty())
@forelse ($applications as $i => $row)
    @php
        $refNo = $row->reference_no
            ?? $row->no_rujukan
            ?? optional($row->fetchPin)->pin
            ?? '-';

        $vesselNo = optional($row->vessel)->vessel_no
            ?? optional($row->vessel)->no_pendaftaran
            ?? '-';

        $zon = optional($row->vessel)->zone
            ?? optional($row->vessel)->zon
            ?? 'Zon C';

        $appName = optional($row->applicationType)->name
            ?? optional($row->applicationType)->name_ms
            ?? 'Pendaftaran Vesel & Peralatan Menangkap Ikan (PP-PPV-04-B)';

        $tarikh = optional($row->created_at)?->format('d/m/Y') ?? '-';

        $statusText = optional($row->applicationStatus)->name
            ?? optional($row->applicationStatus)->name_ms
            ?? $row->status
            ?? '-';
        $statusCode = optional($row->applicationStatus)->code ?? null;
    @endphp

    
                                                        


                                                    <tr data-status-code="{{ $statusCode }}">
                                                        <td>{{ $loop->iteration + $dynamicRowOffset }}</td>
                                                        <td>{{ $refNo }}</td>
                                                        <td>{{ $vesselNo }}</td>
                                                        <td>{{ $zon }}</td>
                                                        <td>{{ $appName }}</td>
                                                        <td>{{ $tarikh }}</td>
                                                        <td>
                                                            <span class="badge bg-primary px-3 py-2" style="pointer-events:none;cursor:default;">
                                                                Sah Tarikh LPI
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-primary"
                                                                onclick="window.location.href='{{ route('PP-PPV-04-B.SahTarikhLPI-2.create', ['ppv04b_id' => $row->id]) }}'">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted">Tiada data.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection