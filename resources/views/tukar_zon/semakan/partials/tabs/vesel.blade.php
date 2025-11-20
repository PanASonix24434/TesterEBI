@php
    $maklumatVesel = [
        'No. Pendaftaran Vesel' => $permohonan->vessel_no ?? '—',
        'Jenis Vesel' => data_get($permohonan, 'vessel_type', 'Tidak tersedia'),
        'Kelas Vesel' => data_get($permohonan, 'vessel_class', 'Tidak tersedia'),
    ];

    $maklumatOperasi = [
        'Zon Semasa' => data_get($permohonan, 'vessel.zone', $permohonan->zone ?? '—'),
        'Zon Dimohon' => $permohonan->zone_requested ?? '—',
        'Status Lesan' => data_get($permohonan, 'vessel_license_status', 'Tidak tersedia'),
    ];
@endphp

<div class="tab-section">
    <h5 class="fw-bold mb-0">Maklumat Vesel</h5>
    <small class="text-muted">Senarai vesel yang dimiliki oleh pemohon</small>
    <hr>
    <div class="border rounded p-1 bg-white">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">Bil.</th>
                        <th scope="col">No. Pendaftaran Vesel</th>
                        <th scope="col">Nama Vesel</th>
                        <th scope="col">Jenis Vesel</th>
                        <th scope="col">Tahun Dibina</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($veselSenarai as $index => $vesel)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $vesel['no_pendaftaran'] ?? '—' }}</td>
                            <td>{{ $vesel['nama'] ?? '—' }}</td>
                            <td>{{ $vesel['jenis'] ?? '—' }}</td>
                            <td>{{ $vesel['tahun'] ?? '—' }}</td>
                            <td>
                                @php
                                    $status = $vesel['status'] ?? 'Tidak Aktif';
                                    $statusClass = $status === 'Aktif' ? 'bg-success' : 'bg-secondary';
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ $status }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('tukar_zon.semakan.vessel', $permohonan) }}" target="_blank" class="btn btn-primary btn-sm">
                                    <i class="fa fa-search"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Tiada rekod vesel didaftarkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


