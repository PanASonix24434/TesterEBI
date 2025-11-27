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
                            {{-- <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ optional($moduleName)->name }}</small> --}}
                            <h3 class="mb-0">Senarai Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C</h3>
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Zon C(Terpakai Tempatan) - Pemohon</small>
                        </div>
                        <button class="btn btn-primary col-md-1" onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.create', ['mode' => 'new']) }}'">MOHON
                        </button>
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
        @php
            $actionStatusCodes = ['203','221','239', '240', '250', '241', '212', '242', '215', '247','230'];
            $pinStatusCodes = ['238', '222', '223', '224', '248', '225', '226', '227'];
        @endphp
        <th>Tindakan</th>
    </tr>
</thead>
<tbody>
                                                {{-- <tr>
                                                    <td>1</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-warning col-md" style="pointer-events: none; cursor: default;">
                                                            Tidak Lengkap
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-warning"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.permohonan.reject') }}'"> <i
                                                                class="fa fa-edit"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>2</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-danger col-md" style="pointer-events: none; cursor: default;">
                                                            Tidak Lulus
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-danger"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.permohonan.appeal') }}'"> <i
                                                                class="fa fa-redo"> </button></td>

                                                </tr> --}}

                                                {{-- <tr>
                                                    <td>2</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Mohon Tarikh Pemeriksaan
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.applyDate') }}'"> <i
                                                                class="fa fa-search"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>3</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Penerimaan Nombor Vesel
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.agreeVesselNumber') }}'"> <i
                                                                class="fa fa-search"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>4</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Penetukaran Tarikh HOB 
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.registerInspection') }}'"> <i
                                                                class="fa fa-search"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>5</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Muat Naik GA Baharu
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.uploadNewGA') }}'"> <i
                                                                class="fa fa-search"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>5</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Tarikh Periksa LPI
                                                        </span>
                                                    </td>

                                                    <td><button class="btn btn-success"
                                                            onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.registerInspectionLpi') }}'"> <i
                                                                class="fa fa-search"> </button></td>

                                                </tr>

                                                <tr>
                                                    <td>6</td>
                                                    <td>ABCD1234</td>
                                                    <td>V001</td>
                                                    <td>C</td>
                                                    <td>PENDAFTARAN VESEL DAN PERALATAN MENANGKAP IKAN ZON C - TERPAKAI TEMPATAN</td>
                                                    <td>21/08/2025</td>
                                                    <td><span class="btn btn-success col-md" style="pointer-events: none; cursor: default;">
                                                            Diproses Daerah
                                                        </span>
                                                    </td>

                                                    <td> (PIN)</td>

                                                </tr> --}}
                                                @php
    $dynamicRowOffset = 6;
@endphp

@if ($applications->isNotEmpty())
    @foreach ($applications as $i => $row)
        @php

        
    $refNo = $row->reference_no
        ?? $row->no_rujukan
        ?? optional($row->fetchPin)->pin
        ?? '-';

    // Vessel no from your schema
    $vesselNo = optional($row->vessel)->vessel_no
        ?? optional($row->vessel)->no_pendaftaran
        ?? '-';

    // Zone (prefer DB, fallback to Zon C)
    $zon = optional($row->vessel)->zone ?? optional($row->vessel)->zon ?? 'Zon C';

    $appName = optional($row->applicationType)->name
        ?? optional($row->applicationType)->name_ms
        ?? 'Pendaftaran Vesel & Peralatan Menangkap Ikan (PP-PPV-04-B)';

    $tarikh = optional($row->created_at)?->format('d/m/Y') ?? '-';

    // status info
    $statusText = optional($row->applicationStatus)->name
        ?? optional($row->applicationStatus)->name_ms
        ?? $row->status
        ?? '-';
    $statusCode = optional($row->applicationStatus)->code ?? null;

    // pin
    $pinCode = optional($row->noPin)->pin_code;

    // --- route rules (extend as needed) ---
    $routeName   = 'PP-PPV-04-B.Permohonan.applyDate';
    $routeParams = ['application' => $row->id]; // default for detail pages

    if ($statusCode === '212') {
        $routeName = 'PP-PPV-04-B.Permohonan.registerInspectionhob';
    } elseif (in_array($statusCode, ['242', '215'], true)) {
        $routeName = 'PP-PPV-04-B.Permohonan.uploadNewGA';
    // } elseif (in_array($statusCode, ['288','288'], true)) {//page ini kosong, JGN masuk
    //     $routeName = 'PP-PPV-04-B.Permohonan.registerInspection';
    // } elseif ($statusCode === '235') {
    } elseif (in_array($statusCode, ['247', '230'], true)) {
        // Pemohon Daftar Pemeriksaan LPI
        $routeName = 'PP-PPV-04-B.Permohonan.registerInspectionLpi';
    } elseif ($statusCode === '221') {
        $routeName = 'PP-PPV-04-B.Permohonan.agreeVesselNumber';
    } elseif (in_array($statusCode, ['203', '250', '241'], true)) {
        // Explicitly keep apply date form accessible for these states
        $routeName = 'PP-PPV-04-B.Permohonan.applyDate';
    } elseif (in_array($statusCode, ['239', '240'], true)) {
        // Re-enter create page to refill
        $routeName   = 'PP-PPV-04-B.Permohonan.create';
        $routeParams = [203,239,240]; // create route has NO {application} param
    }

    // --- status color mapping ---
    $statusClass  = 'bg-secondary';
    $successCodes = ['228','299'];
    $warningCodes = [
        '201','202','203','204','205','206','207','208','209','210','211','212','213','214','215','216',
        '217','218','219','220','221','222','223','224','225','226','227','229','230','231','232','233','234',
        '235','236','237','238','239','240','241','242','243','244','245','246','247','248','249','250'
    ];

    if (in_array($statusCode, $successCodes, true)) {
        $statusClass = 'bg-success';
    } elseif (in_array($statusCode, $warningCodes, true)) {
        $statusClass = 'bg-warning';
    }
@endphp
<tr data-status-code="{{ $statusCode }}">
    <td>{{ $loop->iteration + $dynamicRowOffset }}</td>
    <td>{{ $refNo }}</td>
    <td>{{ $vesselNo }}</td>
    <td>{{ $zon }}</td>
    <td>{{ $appName }}</td>
    <td>{{ $tarikh }}</td>

    {{-- STATUS --}}
    <td>
        @switch((string) $statusCode)
            @case('201')
                <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
            @break

            @case('202')
                <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
            @break
        @case('203')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Maklumat Tarikh Pemeriksaan Laporan</span>
        @break
        @case('204')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('205')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Sila Hadir Pemeriksaan Vesel</span>
        @break
        @case('206')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Negeri</span>
        @break
        @case('207')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Negeri</span>
        @break
        @case('208')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Negeri</span>
        @break
        @case('209')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Negeri</span>
        @break
        @case('210')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Negeri</span>
        @break
        @case('211')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('212')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('213')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('214')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('215')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Muat Naik Pengesahan GA</span>
        @break
        @case('216')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Negeri</span>
        @break
        @case('217')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Negeri</span>
        @break
        @case('218')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Negeri</span>
        @break
        @case('219')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Ibu Pejabat</span>
        @break
        @case('220')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Ibu Pejabat</span>
        @break
        @case('221')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Persetujuan No Vesel</span>
        @break
        @case('222')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Sila Hadir Pemeriksaan LPI</span>
        @break
        @case('223')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('224')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('225')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('226')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Ibu Pejabat</span>
        @break
        @case('227')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Cetakan Kad</span>
        @break
        @case('228')
            <span class="btn col-md bg-success" style="pointer-events:none;cursor:default;">Permohonan Diluluskan</span>
        @break
        @case('229')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('230')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Sila Cadang Tarikh Pemeriksaan LPI</span>
        @break
        @case('231')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Pemohon Daftar Pemeriksaan</span>
        @break
        @case('232')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Pemohon Muat Naik GA Baharu</span>
        @break
        @case('233')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Pemohon Tukar Tarikh Hob 2</span>
        @break
        @case('234')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Negeri</span>
        @break
        @case('235')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Daftar Pemeriksaan LPI</span>
        @break
        @case('236')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Sila Hadir Pemeriksaan HOB</span>
        @break
        @case('237')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Sila Hadir Pemeriksaan Vesel</span>
        @break
        @case('238')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">FA Sah Tarikh LPI (2)</span>
        @break
        @case('239')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Permohonan Tidak Lengkap</span>
        @break
        @case('240')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Permohonan Tidak Lengkap</span>
        @break
        @case('241')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Pemeriksaan Vesel Tidak Lengkap</span>
        @break
        @case('242')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Pengesahan GA Tidak Lengkap</span>
        @break
        @case('243')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Semakan Tidak Lengkap</span>
        @break
        @case('244')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Semakan Tidak Lengkap</span>
        @break
        @case('245')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Semakan Tidak Lengkap</span>
        @break
        @case('246')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Keputusan Tidak Lengkap</span>
        @break
        @case('247')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Pemeriksaan LPI Tidak Lengkap</span>
        @break
        @case('248')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Resit Pembayaran Tidak Lengkap</span>
        @break
        @case('249')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Permohonan Tidak Lengkap</span>
        @break
        @case('250')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Pemeriksaan Vesel Tidak Lengkap</span>
        @break
        @case('299')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Selesai</span>
        @break

        @default
            <span class="btn col-md bg-secondary" style="pointer-events:none;cursor:default;">{{ $statusText }}</span>
    @endswitch
</td>
            {{-- TINDAKAN / NO PIN --}}
<td class="text-left">
    @php
        $normalizedStatusCode = $statusCode !== null ? (string) $statusCode : null;
        $shouldShowPin = $normalizedStatusCode && in_array($normalizedStatusCode, $pinStatusCodes, true) && !empty($pinCode);
        $shouldShowAction = $normalizedStatusCode && in_array($normalizedStatusCode, $actionStatusCodes, true);
    @endphp


    @if ($shouldShowPin)
        <div class="border rounded p-2 text-center bg-primary text-white">
            <span class="font-monospace">{{ $pinCode }}</span>
        </div>
    @elseif ($shouldShowAction)
        @php
            // safety: ensure $routeParams exists (create route may set it to [])
            $routeParams = $routeParams ?? ['application' => $row->id];
        @endphp
        <a href="{{ route($routeName, $routeParams) }}" class="col-md btn btn-primary">
            <i class="fas fa-search"></i>
        </a>
    @else
        &nbsp;
    @endif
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
