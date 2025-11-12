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
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $ins->application->vessel->registration_no }}</td>
                    <td>{{ $ins->lpiInspection->inspection_date->format('d-m-y') }}</td>
                    <td>{{ $ins->lpiInspection->inspection_valid_until->format('d-m-y') }}</td>
                    <td>{{ $ins->lpiInspection->user->name }}</td>
                    <td>
                        @if ($ins->inspection_valid_until && $ins->inspection_valid_until->isPast())
                            <span class="badge bg-danger">Tidak Sah</span>
                        @else
                            <span class="badge bg-success">Sah</span>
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
