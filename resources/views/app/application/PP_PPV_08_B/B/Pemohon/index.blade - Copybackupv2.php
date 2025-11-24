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

                        <button class="btn btn-primary col-md-1" onclick="window.location.href='{{ route('PP-PPV-04-B.Permohonan.create') }}'">MOHON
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
            // compute once for dynamic header like your template
            $pinStatusCodes = ['224', '225', '226', '227'];
            $applicationItems = collect($applications ?? []);
            $showPinHeader = $applicationItems->contains(function ($app) use ($pinStatusCodes) {
                return in_array(optional($app->applicationStatus)->code, $pinStatusCodes, true);
            });
        @endphp
        <th>{{ $showPinHeader ? 'No PIN' : 'Tindakan' }}</th>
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

@if ($applicationItems->isNotEmpty())
    @foreach ($applicationItems as $i => $row)
        @php
            $refNo = $row->reference_no
                ?? $row->no_rujukan
                ?? optional($row->fetchPin)->pin
                ?? '-';
            
            // Your table uses `vessel_no` (and optionally `no_pendaftaran`).
    $vesselNo = optional($row->vessel)->vessel_no
        ?? optional($row->vessel)->no_pendaftaran
        ?? '-';

    // You asked to hardcode Zon C on the list
    // $zon = 'Zon C';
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

            // route rules (extend as needed)
            $routeName = 'PP-PPV-04-B.Permohonan.applyDate';
            if ($statusCode === '212') {
                $routeName = 'PP-PPV-04-B.Permohonan.registerInspectionhob';
            } elseif ($statusCode === '215') {
                $routeName = 'PP-PPV-04-B.Permohonan.uploadNewGA';
            } elseif ($statusCode === '230') {
                $routeName = 'PP-PPV-04-B.Permohonan.registerInspectionLpi';
            } elseif ($statusCode === '221') {
                $routeName = 'PP-PPV-04-B.Permohonan.agreeVesselNumber';
            }
            elseif (in_array($statusCode, ['239','240'], true)) {
                // ✅ re-enter create page to refill
                $routeName   = 'PP-PPV-04-B.Permohonan.create';
                $routeParams = ['application' => $row->id]; // create route has no {application} param
            }

            // map statusCode -> badge color (template-like)
            // success: selesai/dilulus/cetak/keputusan; warning: in-progress; danger: rejected (none listed now)
            $statusClass = 'bg-secondary';
            $successCodes = ['228'];
            $warningCodes = [
                '202','203','204','205','206','207','208','209','210','211','212','213','214','215','216',
                '217','218','219','220','221','222','223','224','225','226','227','229','230','231','232','233',
                '234','235','236','237','238','201','221','239','240','299'
            ];
            if (in_array($statusCode, $successCodes, true)) {
                $statusClass = 'bg-success';
            } elseif (in_array($statusCode, $warningCodes, true)) {
                $statusClass = 'bg-warning';
            } // else keep secondary
        @endphp

        <tr data-status-code="{{ $statusCode }}">
            <td>{{ $loop->iteration + $dynamicRowOffset }}</td>
            <td>{{ $refNo }}</td>
            <td>{{ $vesselNo }}</td>
            <td>{{ $zon }}</td>
            <td>{{ $appName }}</td>
            <td>{{ $tarikh }}</td>

            {{-- STATUS (template-like rendering) --}}
            <td>
    @switch((string) $statusCode)
        {{-- IMPORTANT: per your request, 201 shows "Semakan Permohonan" --}}
        @case('201')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Semakan Peringkat Daerah</span>
        @break

        @case('202')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Semakan Peringkat Daerah  </span>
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
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">KCBIO HOB 1</span>
        @break
        @case('212')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">KCSPT Semakan 2</span>
        @break
        @case('213')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">PKEJ Sah Tarikh HOB</span>
        @break
        @case('214')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">PKEJ Laporan Vessel (GA)</span>
        @break
        @case('215')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">PKEJ Pengesahan GA</span>
        @break
        @case('216')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">PKEJ Semakan</span>
        @break
        @case('217')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">KCBIO HOB 2</span>
        @break
        @case('218')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">PPN/JPLS Semakan (2)</span>
        @break
        @case('219')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">PPL Semakan</span>
        @break
        @case('220')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">KCPL Sokongan</span>
        @break
        @case('221')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">PKSPT Keputusan</span>
        @break
        @case('222')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">KDP Sah Laporan (LPI-2)</span>
        @break
        @case('223')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">FAD Laporan LPI</span>
        @break
        @case('224')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">KDP Semakan (2)</span>
        @break
        @case('225')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">FAN Nombor Lesen &amp; Geran Lama</span>
        @break
        @case('226')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">FAD Resit Bayaran</span>
        @break
        @case('227')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">KDP Pengesahan Bayaran</span>
        @break
        @case('228')
            <span class="btn col-md bg-success" style="pointer-events:none;cursor:default;">Permohonan Diluluskan</span>
        @break
        @case('229')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Diproses Peringkat Daerah</span>
        @break
        @case('230')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Pemohon Setuju Nombor Vesel</span>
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
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">KCSPT Lengkap Semakan 2</span>
        @break
        @case('235')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Pemohon Daftar Pemeriksaan LPI</span>
        @break
        @case('236')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Sila Hadir Pemeriksaan HOB</span>
        @break
        @case('237')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">KCSPT Jana Surat HOB 2</span>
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
        @case('299')
            <span class="btn col-md bg-warning" style="pointer-events:none;cursor:default;">Selesai</span>
        @break

        @default
            {{-- fallback to DB label if unknown/new code appears --}}
            <span class="btn col-md bg-secondary" style="pointer-events:none;cursor:default;">{{ $statusText }}</span>
    @endswitch
</td>
            {{-- TINDAKAN / NO PIN (template-like logic) --}}
            <td class="text-left">
                @if ($statusCode && in_array((string) $statusCode, $pinStatusCodes, true))
                    <div class="border rounded p-2 text-center bg-primary text-white">
                        <strong></strong>
                        <span class="font-monospace">{{ $pinCode ?? '-' }}</span>
                    </div>                    
                    {{-- @if ($statusCode === '201')
    $routeName = 'PP-PPV-04-B.Permohonan.someRouteFor201';
@endif --}}
                @if
                <a href="{{ route($routeName, $routeParams) }}" class="col-md btn btn-primary">
                    <i class="fas fa-search"></i>
                </a>    
                @else
                    <a href="{{ route($routeName, ['application' => $row->id]) }}" class="col-md btn btn-primary">
                        <i class="fas fa-search"></i>
                    </a>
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
