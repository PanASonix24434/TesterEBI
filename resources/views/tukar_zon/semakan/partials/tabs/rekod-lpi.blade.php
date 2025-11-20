<div class="tab-section">
    <h5 class="fw-bold mb-0">Rekod Pemeriksaan Vesel</h5>
    <small class="text-muted">Senarai rekod pemeriksaan teknikal dan keselamatan vesel</small>
    <hr>

    <div class="border rounded p-1 bg-white">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">Bil.</th>
                        <th scope="col">No. Pendaftaran Vesel</th>
                        <th scope="col">Tarikh Pemeriksaan</th>
                        <th scope="col">Tarikh Sah Pemeriksaan</th>
                        <th scope="col">Pegawai Pemeriksa</th>
                        <th scope="col">Status</th>
                        <th scope="col">Laporan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekodLpi as $index => $rekod)
                        @php
                            $status = $rekod['status'] ?? 'Dalam Proses';
                            $statusClass = [
                                'Lulus' => 'bg-success',
                                'Gagal' => 'bg-danger',
                                'Dalam Proses' => 'bg-warning text-dark',
                            ][$status] ?? 'bg-secondary';
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $rekod['no_pendaftaran'] ?? '—' }}</td>
                            <td>{{ $rekod['tarikh_pemeriksaan'] ?? '—' }}</td>
                            <td>{{ $rekod['tarikh_sah'] ?? '—' }}</td>
                            <td>{{ $rekod['pegawai'] ?? '—' }}</td>
                            <td><span class="badge {{ $statusClass }}">{{ $status }}</span></td>
                            <td>
                                <div class="d-inline-flex">
                                    <a href="{{ route('tukar_zon.semakan.laporanlpi', $permohonan->id) }}" class="btn btn-primary btn-sm" target="_blank">
                                        <i class="fa fa-search"></i>
                                    </a>
                                    <a href="{{ route('tukar_zon.semakan.laporanlpi', ['permohonan' => $permohonan->id, 'download' => 'true']) }}" class="btn btn-success btn-sm ms-1">
                                        <i class="fa fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">
                                Tiada rekod pemeriksaan LPI direkodkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

