<!-- Maklumat Vesel -->
<h5 class="fw-bold mb-0">Maklumat Vesel</h5>
<small class="text-muted">Senarai vesel yang dimiliki oleh pemohon</small>
<hr>

<div class="rounded border p-1">
    <table class="table-borderless table">
        <thead class="table-primary">
            <tr>
                <th scope="col">Bil.</th>
                <th scope="col">No. Pendaftaran Vesel</th>
                <th scope="col">Zone</th>
                <th scope="col">Tarikh Daftar</th>
                <th scope="col">Status</th>
                <th scope="col">Tindakan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($vessels as $vessel)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $vessel->registration_no ?? '—' }}</td>
                    <td>{{ $vessel->zone ?? '—' }}</td>
                    <td>{{ $vessel->created_at?->format('d-m-Y') ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $vessel->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $vessel->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-primary btn-sm" {{-- onclick="window.open('{{ route('vessels.show', $vessel) }}', '_blank')" --}}>
                            <i class="fa fa-search"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-muted text-center">Tiada rekod.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- If you switch to paginate() --}}
    {{-- <div class="px-3">{{ $vessels->links() }}</div> --}}
</div>
