@extends('layouts.app')

@push('styles')
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <div class="d-flex justify-content-between align-items-center">
                                    Senarai Vesel Berdaftar

                                    <div class="input-group" style="max-width:360px;">
                                        <span class="input-group-text"><i class="fa fa-search fa-sm"></i></span>
                                        <input id="searchInput" type="text" class="form-control form-control-sm"
                                               placeholder="Cari No. Pendaftaran / Zon / LPI">
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                
                                <div class="table-responsive rounded border">
 <table id="vesselTable" class="table-borderless table align-middle">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Bil.</th>
                                                <th>No. Pendaftaran</th>
                                                <th>Zon</th>
                                                <th>No. Lesen</th>
                                                <th>Tarikh Mula Lesen</th>
                                                <th>Tarikh Akhir Lesen</th>
                                               
                                                <th>Status Lesen</th>
                                                <th style="width:120px;">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($vessels as $i => $vessel)
                                                @php
                                                    // Pick latest license across the vessel's applications
                                                $latestLicense = $vessel->applications
                                                    ->pluck('license') // each app's current license (may be null)
                                                        ->filter() // remove nulls
                                                        ->sortByDesc('issued_at')
                                                        ->first();

                                                    $licenseNo = $latestLicense?->license_no;
                                                    $ssdNo = $latestLicense?->ssd_no ?? null;
                                                    $startDate = $latestLicense?->issued_at;
                                                    $endDate = $latestLicense?->expires_at;

                                                    $now = \Illuminate\Support\Carbon::now();
                                                    $lesenActive = $endDate ? $endDate->gte($now) : false;

                                                    $fmt = fn($d) => $d ? $d->format('d/m/Y') : '—';

                                                    $regNo = $vessel->registration_no ?? ($vessel->no_pendaftaran ?? ($vessel->plate_no ?? '—'));
                                                @endphp

                                                <tr>
                                                    <td>{{ $i + 1 }}</td>
                                                    <td>{{ $regNo }}</td>
                                                    <td>{{ $vessel->zone ?? '—' }}</td>

                                                    {{-- License info --}}
                                                    <td>{{ $licenseNo ?? '—' }}</td>
                                                    <td>{{ $fmt($startDate) }}</td>
                                                    <td>{{ $fmt($endDate) }}</td>

                                                    <td>
                                                        @if ($lesenActive)
                                                            <span class="badge bg-success">Aktif</span>
                                                        @else
                                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                                        @endif
                                                    </td>

                                                    <td class="text-end">
                                                        @if (!$lesenActive)
                                                            <a href="{{ route('PP-PVP-02.PEMOHON.FORM', ['vessel_id' => $vessel->id]) }}"
                                                                class="btn btn-primary btn-sm" title="Perbaharui">
                                                                Perbaharui
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-muted py-4 text-center">Tiada vessel.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>

                                    </table>



                                    
                                    {{-- <table id="vesselTable" class="table-borderless table align-middle">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Bil.</th>
                                                <th>No. Pendaftaran</th>
                                                <th>Zon</th>
                                                <th>Tarikh Mula Lesen</th>
                                                <th>Tarikh Akhir Lesen</th>
                                                <th>Status LPI</th>
                                                <th>Status Lesen</th>
                                                <th style="width:120px;">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($vessels as $i => $vessel)
                                                @php
                                                    // Use singleton chain: latestInspection → latestLpiInspection (ensure eager-loaded)
                                                    $ins = $vessel->latestInspection;
                                                    $lpi = $ins?->latestLpiInspection;

                                                    // Dates
                                                    $startDate = $lpi?->inspection_date; // Tarikh Mula Lesen
                                                    $rawEnd    = $lpi?->end_date ?? $lpi?->vesselDetail?->end_date; // Tarikh Akhir Lesen

                                                    // Normalize end date to Carbon (if string)
                                                    $endDate = $rawEnd instanceof \Illuminate\Support\Carbon
                                                        ? $rawEnd
                                                        : ($rawEnd ? \Illuminate\Support\Carbon::parse($rawEnd) : null);

                                                    // LPI validity (6 months accessor or fallback)
                                                    $validUntil = $lpi?->inspection_valid_until ?? ($startDate?->copy()->addMonthsNoOverflow(6));
                                                    $now = \Illuminate\Support\Carbon::now();

                                                    $lpiActive   = $lpi && $validUntil && $validUntil->gte($now);
                                                    $lesenActive = $endDate ? $endDate->gte($now) : false;

                                                    // Helpers
                                                    $fmt = fn($d) => $d ? $d->format('d/m/Y') : '—';

                                                    $regNo = $vessel->registration_no
                                                        ?? $vessel->no_pendaftaran
                                                        ?? $vessel->plate_no
                                                        ?? '—';

                                                    // Show action when license is NOT active
                                                    $renewable = $lesenActive;
                                                @endphp

                                                <tr>
                                                    <td>{{ $i + 1 }}</td>
                                                    <td>{{ $regNo }}</td>
                                                    <td>{{ $vessel->zone ?? '—' }}</td>
                                                    <td>{{ $fmt($startDate) }}</td>
                                                    <td>{{ $fmt($endDate) }}</td>

                                                    <td>
                                                        @if ($lpiActive)
                                                            <span class="btn btn-success col-md" style="pointer-events:none;cursor:default;">Aktif</span>
                                                        @else
                                                            <span class="btn btn-danger col-md" style="pointer-events:none;cursor:default;">Tidak Aktif</span>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        @if ($lesenActive)
                                                            <span class="btn btn-success col-md" style="pointer-events:none;cursor:default;">Aktif</span>
                                                        @else
                                                            <span class="btn btn-danger col-md" style="pointer-events:none;cursor:default;">Tidak Aktif</span>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        @if ($renewable)
                                                    
                                                            <a href="{{ route('PP-PVP-02.PEMOHON.FORM', ['vessel_id' => $vessel->id]) }}"
                                                               class="btn btn-primary col-md" title="Perbaharui">
                                                                <i class="fa fa-search"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-muted py-4 text-center">Tiada vessel.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table> --}}
                                </div>

                            </div>

                        </div> <!-- /.card -->
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(function () {
            // Client-side search
            $('#searchInput').on('keyup', function () {
                const term = $(this).val().toLowerCase();
                $('#vesselTable tbody tr').each(function () {
                    const text = $(this).text().toLowerCase();
                    $(this).toggle(text.indexOf(term) > -1);
                });
            });

            // Uppercase text inputs/textarea
            $('input[type=text], textarea').each(function () {
                const v = $(this).val();
                if (typeof v === 'string') $(this).val(v.toUpperCase());
            });
            $(document).on('input', 'input[type=text], textarea', function () {
                this.value = this.value.toUpperCase();
            });

            // Optional session alerts
            const msgSuccess = @json(session('success'));
            if (msgSuccess) alert(msgSuccess);
            const msgError = @json(session('error'));
            if (msgError) alert(msgError);
        });
    </script>
@endpush
