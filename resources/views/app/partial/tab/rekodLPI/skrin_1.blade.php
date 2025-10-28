{{-- Tab Laporan LPI --}}
<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0">Laporan LPI (Laporan Pemeriksaan Industri)</h6>
    </div>
    <div class="card-body">
        @if($application->lpi_date)
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Tarikh LPI Ditetapkan</th>
                    <td>{{ $application->lpi_set_date ? \Carbon\Carbon::parse($application->lpi_set_date)->format('d/m/Y') : '-' }}</td>
                </tr>
                <tr>
                    <th>Tarikh LPI Sebenar</th>
                    <td>{{ $application->lpi_date ? \Carbon\Carbon::parse($application->lpi_date)->format('d/m/Y') : '-' }}</td>
                </tr>
                <tr>
                    <th>Pegawai FAD Ditugaskan</th>
                    <td>{{ $application->assignedFad->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status LPI</th>
                    <td>
                        @if($application->status >= \App\Enums\SampanApplication\ApplicationStatus::LAPORAN_LPI_DIISI)
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-warning">Belum Selesai</span>
                        @endif
                    </td>
                </tr>
            </table>
        @else
            <p class="text-muted">Tarikh LPI belum ditetapkan.</p>
        @endif
    </div>
</div>

