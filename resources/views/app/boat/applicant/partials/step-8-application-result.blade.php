<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Keputusan Permohonan
</h6>

@php
    switch ($application->status) {
        case 12:
            $statusText = 'Diluluskan';
            $messageText = 'sukacita';
            break;
        case 13:
            $statusText = 'Ditolak';
            $messageText = 'dukacita';
            break;
        case 14:
            $statusText = 'Diluluskan sebagai Simpanan';
            $messageText = 'sukacita';
            break;
        default:
            $statusText = 'Dalam Proses';
            $messageText = 'dimaklumkan';
            break;
    }

    $interview = $application->interview;
@endphp

<p class="mb-4 leading-relaxed">
    Dengan {{ $messageText }} dimaklumkan bahawa status permohonan anda bagi
    <strong>Permohonan Perolehan Lesen Sampan ({{ $application->ref_no }})</strong>
    telah <strong>{{ $statusText }}</strong> mengikut syarat yang telah ditetapkan.
</p>

<p class="leading-relaxed">Untuk butiran dan maklumat lanjut, sila rujuk:</p>

@if (in_array($application->status, [12, 14]) && $application->app_approval_letter)
    <p>
        <i class="fa fa-file-alt me-1"></i>
        <a href="{{ asset('storage/' . $application->app_approval_letter) }}" target="_blank">
            Surat Keputusan Permohonan
        </a>
    </p>
@endif
<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Maklumat Permohonan
</h6>

<table class="table table-bordered mb-4">
    <thead>
        <tr>
            <th>Bil</th>
            <th>No Rujukan Permohonan</th>
            <th>Nama Pemohon</th>
            <th>No Kad Pengenalan</th>
            <th>Tarikh Temuduga</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>{{ $application->ref_no }}</td>
            <td>{{ $application->owner_name }}</td>
            <td>{{ $application->owner_ic }}</td>
            <td>{{ $interview?->interview_date?->format('d/m/Y H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
