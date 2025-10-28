{{-- Tab Permohonan --}}
<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0">Maklumat Permohonan</h6>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="30%">Jenis Permohonan</th>
                <td>
                    @if ($application->resit_pembelian_enjin && $application->resit_pembelian_bot && $application->nama_limbungan)
                        Bina Baru
                    @else
                        Terpakai Tempatan
                    @endif
                </td>
            </tr>
            @if($application->nama_limbungan)
            <tr>
                <th>Nama Limbungan</th>
                <td>{{ $application->nama_limbungan }}</td>
            </tr>
            @endif
            @if($application->nombor_vesel_terpakai)
            <tr>
                <th>Nombor Vesel Terpakai</th>
                <td>{{ $application->nombor_vesel_terpakai }}</td>
            </tr>
            @endif
            <tr>
                <th>Tarikh Permohonan</th>
                <td>{{ $application->created_at ? $application->created_at->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>@include('partials.sampan_application_status', ['application' => $application])</td>
            </tr>
            <tr>
                <th>Dibuat Oleh</th>
                <td>{{ $application->creator->name ?? '-' }}</td>
            </tr>
        </table>
    </div>
</div>

