{{-- Tab Tindakan - For FAD Review Comment --}}
<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0">Ulasan Pegawai FAD</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('sampan-application.fad.review_comment.store') }}">
            @csrf

            <!-- Hidden Application ID -->
            <input type="hidden" name="application_id" value="{{ $application->id }}">

            <div class="mb-3">
                <label class="form-label"><strong>Semakan Dokumen:</strong></label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="fad_approval" id="lengkap" value="1" required
                        {{ $application->fad_approval === 1 ? 'checked' : '' }}
                        {{ $application->fad_approval !== null ? 'disabled' : '' }}>
                    <label class="form-check-label" for="lengkap">
                        Lengkap
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="fad_approval" id="tidak_lengkap" value="0"
                        {{ $application->fad_approval === 0 ? 'checked' : '' }}
                        {{ $application->fad_approval !== null ? 'disabled' : '' }}>
                    <label class="form-check-label" for="tidak_lengkap">
                        Tidak Lengkap
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <label for="fad_comment" class="form-label"><strong>Ulasan:</strong></label>
                <textarea class="form-control" id="fad_comment" name="fad_comment" rows="4" 
                    placeholder="Masukkan ulasan anda di sini..."
                    {{ $application->fad_approval !== null ? 'readonly' : '' }}>{{ $application->fad_comment }}</textarea>
            </div>

            @if($application->fad_approval === null)
                <div class="text-center">
                    <button type="submit" class="btn btn-success" style="background-color: #198754; border-color: #198754;">
                        <i class="fas fa-save"></i> Hantar Ulasan
                    </button>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Ulasan telah dihantar pada {{ $application->updated_at->format('d/m/Y H:i') }}
                </div>
            @endif
        </form>
    </div>
</div>

