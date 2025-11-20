@php
    $isApproved = ($decisionMeta['tone'] ?? 'danger') === 'success';
    $statusText = $isApproved ? 'DILULUSKAN' : 'TIDAK LULUS';
    $statusToneClass = $isApproved ? 'text-success' : 'text-danger';
    $canSubmitRayuan = $canSubmitRayuan ?? false;
@endphp

<div class="tab-pane fade {{ $isActive ? 'show active' : '' }}" id="keputusan" role="tabpanel">
    <h6 class="section-title">Keputusan Permohonan</h6>

    @if ($isApproved)
        <p class="mb-4">
            Dengan sukacitanya dimaklumkan bahawa status permohonan anda bagi
            <strong>Permohonan Tukar Zon</strong> telah
            <strong class="{{ $statusToneClass }}">{{ $statusText }}</strong>
            mengikut syarat yang telah ditetapkan.
        </p>
    @else
        <p class="mb-4">
            Dukacita dimaklumkan bahawa status permohonan anda bagi
            <strong>Permohonan Tukar Zon</strong> telah
            <strong class="{{ $statusToneClass }}">{{ $statusText }}</strong>
            setelah semakan terperinci dibuat oleh pihak Jabatan Perikanan Malaysia.
        </p>
    @endif

    <p class="mt-4 mb-2">Untuk butiran dan maklumat lanjut, sila rujuk:</p>
    <p class="mt-3 mb-4">
        <a
            href="{{ route('tukar_zon.permohonan.keputusan.show', $permohonan) }}"
            target="_blank"
            rel="noopener"
            class="surat-keputusan-link d-inline-flex align-items-center fw-semibold text-decoration-none text-primary"
        >
            <i class="fas fa-file-pdf me-2"></i>
            Surat Keputusan Permohonan
        </a>
    </p>

    @if (! $isApproved && $canSubmitRayuan)
        <div class="button-group-center mt-4">
            <a href="{{ route('tukar_zon.permohonan.rayuan.create', $permohonan) }}" target="_blank" rel="noopener" class="btn btn-warning">
                <i class="fa fa-undo me-1"></i> Rayuan
            </a>
        </div>
    @endif
</div>

