@php
    $isRayuanFlow = $isRayuanFlow ?? false;
    $rayuan = $rayuan ?? null;

    $rayuanStatusLabel = match (true) {
        ! $rayuan => '—',
        $rayuan->status === 'Submitted' => 'Rayuan Dihantar',
        $rayuan->status === 'In Review' => 'Rayuan Diterima',
        $rayuan->status === 'Completed' => 'Rayuan Diselesaikan',
        $rayuan->status === 'Rejected' => 'Rayuan Tidak Diterima',
        default => \Illuminate\Support\Str::headline($rayuan->status ?? '—'),
    };

    $rayuanButiran = [
        'Tarikh Rayuan' => optional($rayuan?->submitted_at ?? $rayuan?->created_at)->format('d/m/Y H:i') ?? '—',
        'Status Rayuan' => $rayuanStatusLabel,
    ];

    $butiranPermohonan = [
        'Tarikh Permohonan' => optional($permohonan->submitted_at ?? $permohonan->application_date)->format('d/m/Y') ?? '—',
        'Zon Asal' => data_get($permohonan, 'vessel.zone', $permohonan->zone ?? '—'),
        'Zon Dimohon' => $permohonan->zone_requested ?? '—',
    ];
@endphp

@if ($isRayuanFlow && $rayuan)
    <div class="tab-section">
        <h5 class="fw-bold mb-0">Butiran Rayuan</h5>
        <small class="text-muted">Maklumat ringkas rayuan terkini yang diterima</small>
        <hr>
        <div class="semakan-detail-container p-2 border rounded bg-white">
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0 semakan-detail-table">
                    <tbody>
                        @foreach ($rayuanButiran as $label => $value)
                            <tr>
                                <td class="col-md-4 table-primary">{{ $label }}</td>
                                <td>{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-section">
        <h5 class="fw-bold mb-0">Alasan Rayuan</h5>
        <small class="text-muted">Justifikasi yang dikemukakan pemohon untuk rayuan</small>
        <hr>
        <div class="semakan-detail-container p-2 border rounded bg-white">
            <div class="p-3">
                <p class="mb-0">{{ $rayuan->justification ?? 'Tiada alasan rayuan dinyatakan.' }}</p>
            </div>
        </div>
    </div>

    <div class="tab-section">
        <h5 class="fw-bold mb-0">Ringkasan Permohonan Asal</h5>
        <small class="text-muted">Maklumat rujukan permohonan sebelum rayuan</small>
        <hr>
        <div class="semakan-detail-container p-2 border rounded bg-white">
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0 semakan-detail-table">
                    <tbody>
                        @foreach ($butiranPermohonan as $label => $value)
                            <tr>
                                <td class="col-md-4 table-primary">{{ $label }}</td>
                                <td>{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-section">
        <h5 class="fw-bold mb-0">Alasan Permohonan Asal</h5>
        <small class="text-muted">Maklumat asal yang dikemukakan semasa permohonan</small>
        <hr>
        <div class="semakan-detail-container p-2 border rounded bg-white">
            <div class="p-3">
                <p class="mb-0">{{ $permohonan->reasons ?? 'Tiada alasan dinyatakan.' }}</p>
            </div>
        </div>
    </div>
@else
    <div class="tab-section">
        <h5 class="fw-bold mb-0">Butiran Permohonan</h5>
        <small class="text-muted">Maklumat ringkas permohonan yang diterima</small>
        <hr>
        <div class="semakan-detail-container p-2 border rounded bg-white">
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0 semakan-detail-table">
                    <tbody>
                        @foreach ($butiranPermohonan as $label => $value)
                            <tr>
                                <td class="col-md-4 table-primary">{{ $label }}</td>
                                <td>{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-section">
        <h5 class="fw-bold mb-0">Alasan Permohonan</h5>
        <small class="text-muted">Justifikasi pemohon untuk pertukaran zon</small>
        <hr>
        <div class="semakan-detail-container p-2 border rounded bg-white">
            <div class="p-3">
                <p class="mb-0">{{ $permohonan->reasons ?? 'Tiada alasan dinyatakan.' }}</p>
            </div>
        </div>
    </div>
@endif

