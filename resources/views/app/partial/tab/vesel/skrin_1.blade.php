{{-- Tab Vesel --}}
<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0">Maklumat Vesel</h6>
    </div>
    <div class="card-body">
        <h6 class="text-primary">Ukuran Dimensi Vesel (UDV)</h6>
        <table class="table table-bordered mb-3">
            <tr>
                <th width="30%">Panjang (m)</th>
                <td>{{ $application->panjang ?? '-' }}</td>
            </tr>
            <tr>
                <th>Lebar (m)</th>
                <td>{{ $application->lebar ?? '-' }}</td>
            </tr>
            <tr>
                <th>Dalam (m)</th>
                <td>{{ $application->dalam ?? '-' }}</td>
            </tr>
            <tr>
                <th>Muatan (GRT)</th>
                <td>
                    @php
                        $grt = $application->tanan;
                        // Calculate if not set but dimensions are available
                        if (empty($grt) && $application->panjang && $application->lebar && $application->dalam) {
                            $grt = number_format(($application->panjang * $application->lebar * $application->dalam) / 2.83, 2);
                        }
                    @endphp
                    {{ $grt ?? '-' }}
                </td>
            </tr>
        </table>

        <h6 class="text-primary mt-4">Butiran Enjin</h6>
        <table class="table table-bordered">
            <tr>
                <th width="30%">Jenama</th>
                <td>{{ $application->jenama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Model</th>
                <td>{{ $application->model ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kuasa Kuda</th>
                <td>{{ $application->kuasa_kuda ?? '-' }}</td>
            </tr>
            <tr>
                <th>No. Enjin</th>
                <td>{{ $application->no_enjin ?? '-' }}</td>
            </tr>
            <tr>
                <th>Turbo</th>
                <td>{{ $application->turbo ?? '-' }}</td>
            </tr>
            <tr>
                <th>Keadaan Enjin</th>
                <td>{{ $application->keadaan_enjin ?? '-' }}</td>
            </tr>
            <tr>
                <th>Penandaan PEV</th>
                <td>{{ $application->penandaan_pev ?? '-' }}</td>
            </tr>
            <tr>
                <th>No. PEV</th>
                <td>{{ $application->no_pev ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tangki Minyak (Unit)</th>
                <td>{{ $application->tangki_minyak_unit ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tangki Minyak (Liter)</th>
                <td>{{ $application->tangki_minyak_liter ?? '-' }}</td>
            </tr>
            <tr>
                <th>Generator (k.k.)</th>
                <td>{{ $application->generator_kk ?? '-' }}</td>
            </tr>
            <tr>
                <th>Generator (kW)</th>
                <td>{{ $application->generator_kw ?? '-' }}</td>
            </tr>
        </table>
    </div>
</div>
