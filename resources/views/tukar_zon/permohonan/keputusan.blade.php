@extends('layouts.app_new_ui')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
@php
    $profile = $profile ?? $permohonan->pemohonProfile;
    $vessel = $vessel ?? $permohonan->vessel;
    $decisionMeta = $decisionMeta ?? [];
    $decisionDate = $decisionMeta['decision_date'] ?? $permohonan->updated_at;
    $isApproved = ($decisionMeta['tone'] ?? 'danger') === 'success';
    $remarks = $decisionMeta['remarks'] ?? null;
    $signatory = $decisionMeta['officer'] ?? 'Pegawai Bertanggungjawab';
    $signatoryRole = $decisionMeta['role'] ?? 'Jabatan Perikanan Malaysia';

    $zoneOptions = [
        'A' => 'Zon A',
        'B' => 'Zon B',
        'C' => 'Zon C',
    ];

    $requestedZoneLabel = $zoneOptions[$permohonan->zone_requested] ?? $permohonan->zone_requested ?? '-';
    $currentZoneLabel = $zoneOptions[$vessel->zone ?? ''] ?? ($vessel->zone ?? '-');

    $addressLines = collect([
        $profile->pemohon_nama ?? null,
        $profile->pemohon_alamat_surat ?? $profile->pemohon_alamat ?? null,
        $profile->pemohon_poskod_surat && $profile->pemohon_daerah_surat
            ? $profile->pemohon_poskod_surat.' '.$profile->pemohon_daerah_surat
            : ($profile->pemohon_poskod_surat ?? null),
        $profile->pemohon_negeri_surat ?? null,
    ])->filter();

    $decisionSummary = $isApproved
        ? 'Dengan sukacitanya dimaklumkan bahawa permohonan tukar zon tuan/puan telah diluluskan tertakluk kepada syarat-syarat Jabatan.'
        : 'Dukacita dimaklumkan bahawa permohonan tukar zon tuan/puan tidak dapat diluluskan pada masa ini.';
@endphp

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <img src="{{ asset('images/logo_jata_dof.jpeg') }}" alt="Jabatan Perikanan Malaysia" height="90">
                        <h4 class="mt-3 mb-0 text-uppercase">Jabatan Perikanan Malaysia</h4>
                        <h5 class="text-uppercase text-muted">Surat Keputusan Permohonan Tukar Zon</h5>
                        <hr class="mt-4">
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            @forelse ($addressLines as $line)
                                <div class="fw-semibold">{{ strtoupper($line) }}</div>
                            @empty
                                <div class="text-muted">Maklumat pemohon tidak lengkap.</div>
                            @endforelse
                        </div>
                        <div class="col-md-6 text-md-end mt-4 mt-md-0">
                            <div><strong>Ruj. Kami:</strong> {{ $permohonan->reference_no ?? '—' }}</div>
                            <div><strong>Tarikh:</strong> {{ optional($decisionDate)->format('d F Y') ?? now()->format('d F Y') }}</div>
                        </div>
                    </div>

                    <p class="mb-2">Tuan/Puan,</p>
                    <p class="fw-semibold text-uppercase mb-3">Per: Permohonan Tukar Zon</p>

                    <p>2. {{ $decisionSummary }}</p>
                    @if ($remarks)
                        <p>3. Ulasan rasmi: {{ $remarks }}</p>
                    @endif

                    <p>Butiran permohonan disenaraikan seperti berikut:</p>

                    <table class="table table-bordered table-sm mb-4">
                        <tbody>
                            <tr>
                                <th style="width:30%;">No. Permohonan</th>
                                <td>{{ $permohonan->reference_no ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>No. Vesel</th>
                                <td>{{ $vessel->registration_no ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Zon Semasa</th>
                                <td>{{ $currentZoneLabel }}</td>
                            </tr>
                            <tr>
                                <th>Zon Dipohon</th>
                                <td>{{ $requestedZoneLabel }}</td>
                            </tr>
                        </tbody>
                    </table>

                    @if ($isApproved)
                        <p>
                            4. Kelulusan ini sah tertakluk kepada syarat-syarat lain yang ditetapkan oleh Jabatan Perikanan Malaysia.
                            Sila berhubung dengan Pejabat Perikanan Daerah yang berhampiran untuk proses selanjutnya.
                        </p>
                    @else
                        <p>
                            4. Tuan/Puan boleh menghubungi Pejabat Perikanan Daerah sekiranya memerlukan penjelasan lanjut berkaitan keputusan ini.
                        </p>
                    @endif

                    <p class="mt-4">Sekian, terima kasih.</p>

                    <div class="mt-5">
                        <p class="mb-0">Saya yang menurut perintah,</p>
                        <p class="mb-0 mt-4 fw-semibold text-uppercase">{{ $signatory }}</p>
                        <p class="mb-0 text-uppercase">{{ $signatoryRole }}</p>
                    </div>

                    <p class="text-muted mt-5 mb-0 small">
                        Surat ini adalah cetakan komputer dan tidak memerlukan tandatangan.
                    </p>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection

