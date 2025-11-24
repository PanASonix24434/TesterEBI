@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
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
                                                            // $statusText = optional($row->applicationStatus)->name
                                                            //     ?? optional($row->applicationStatus)->name_ms
                                                            //     ?? $row->status
                                                            //     ?? '-';
                                                            $statusCode = optional($row->applicationStatus)->code ?? null;


                                                            // $statusClass = 'btn-secondary';
                                                            // if (stripos($statusText, 'lengkap') !== false) {
                                                            //     $statusClass = 'btn-success';
                                                            // }
                                                            // elseif (stripos($statusText, 'tidak lengkap') !== false) {
                                                            //     $statusClass = 'btn-warning';
                                                            // }
                                                            // elseif (stripos($statusText, 'ditolak') !== false) {
                                                            //     $statusClass = 'btn-danger';
                                                            // }
                                                            // elseif (stripos($statusText, 'semakan') !== false || stripos($statusText, 'diterima') !== false) {
                                                            //     $statusClass = 'btn-success';
                                                            // }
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
                                                                <span class="badge bg-warning text-dark px-3 py-2" style="pointer-events:none;cursor:default;">
                                                                    Isi Tarikh Pemeriksaan HOB
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <button class="btn btn-primary"
                                                                    onclick="window.location.href='{{ route('PP-PPV-04-B.CadangHOB.create', ['application' => $row->id]) }}'">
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
                                                {{-- <tr>
                                                    <td>1</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Semakan Dokumen Ulasan
                                                        </span></td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.CadangHOB.create') }}'"> <i
                                                                class="fa fa-search"> </button></td>
                                                </tr> --}}

                                                {{-- <tr>
                                                    <td>1</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-warning col-md" style="pointer-events: none; cursor: default;">
                                                            Tidak Lengkap - Semakan Dokumen Ulasan
                                                        </span></td>

                                                    <td><button class="btn btn-warning"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.SemakanDokumen.create') }}'"> <i
                                                                class="fa fa-edit"> </button></td>
                                                </tr> --}}

                                            </tbody>

                                        </table>

                                    </div>

                                </div>
                                <div class="card-footer"></div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {

                $("input[type=text], textarea").each(function() {
                    const currentVal = $(this).val();
                    if (currentVal && typeof currentVal === "string") {
                        $(this).val(currentVal.toUpperCase());
                    }
                });

                $(document).on('input', "input[type=text], textarea", function() {
                    $(this).val(function(_, val) {
                        return val.toUpperCase();
                    });
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {

                var msgSuccess = @json(Session::get('success'));
                if (msgSuccess) {
                    alert(msgSuccess);
                }

                var msgError = @json(Session::get('error'));
                if (msgError) {
                    alert(msgError);
                }
            });
        </script>
    @endpush
