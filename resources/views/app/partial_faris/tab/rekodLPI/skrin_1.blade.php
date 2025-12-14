{{-- Rekod Pemeriksaan Vesel --}}
<h5 class="fw-bold mb-0">Rekod Pemeriksaan Vesel</h5>
<small class="text-muted">Senarai rekod pemeriksaan teknikal dan keselamatan vesel</small>
<hr>

<div class="rounded border p-1">
    <table class="table-borderless table align-middle">
        <thead class="table-primary">
            <tr>
                <th>Bil.</th>
                <th>No. Pendaftaran Vesel</th>
                <th>Tarikh Pemeriksaan</th>
                <th>Tarikh Sah Pemeriksaan</th>
                <th>Pegawai Pemeriksa</th>
                <th>Status</th>
                <th>Laporan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($inspections as $ins)
                @php
                    $app = $ins->application ?? null;
                    $vessel = $app?->vessel ?? null;
                    $lpi = $ins->lpiInspection ?? null;
                    $regNo = $vessel?->registration_no ?? '-';
                    $date = $lpi?->inspection_date;
                    $validUntil = $lpi?->inspection_valid_until;
                    $inspector = $lpi?->user?->name ?? '-';
                    $dateStr = $date ? $date->format('d-m-y') : '-';
                    $validUntilStr = $validUntil ? $validUntil->format('d-m-y') : '-';
                    $isExpired = $validUntil ? $validUntil->isPast() : null; // null => unknown
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $regNo }}</td>
                    <td>{{ $dateStr }}</td>
                    <td>{{ $validUntilStr }}</td>
                    <td>{{ $inspector }}</td>
                    <td>
                        @if ($isExpired === true)
                            <span class="badge bg-danger">Tidak Sah</span>
                        @elseif ($isExpired === false)
                            <span class="badge bg-success">Sah</span>
                        @else
                            <span class="badge bg-secondary">Tidak Pasti</span>
                        @endif
                    </td>
                    <td>
                        <a class="btn btn-primary btn-sm" {{-- href="{{ route('inspections.show', $ins->id) }}" --}} target="_blank" rel="noopener">
                            <i class="fa fa-search"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-muted text-center">Tiada rekod pemeriksaan ditemui.</td>
                </tr>
            @endforelse
        </tbody>

    </table>
</div>
