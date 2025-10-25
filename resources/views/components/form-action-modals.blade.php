@php
    use Illuminate\Support\Str;

    $formId = $formId ?? null;
    if (empty($formId)) {
        throw new InvalidArgumentException('The [formId] attribute is required when including form-action-modals component.');
    }

    $modalPrefix = $prefix ?? $formId;
    $modalPrefix = Str::slug($modalPrefix, '-');

    $successUrl = $successUrl ?? null;
    $failureUrl = $failureUrl ?? null;
@endphp

<div
    class="form-action-modals"
    data-form-id="{{ $formId }}"
    data-modal-prefix="{{ $modalPrefix }}"
    @if($successUrl) data-success-url="{{ $successUrl }}" @endif
    @if($failureUrl) data-failure-url="{{ $failureUrl }}" @endif
>
    {{-- Save Confirmation --}}
    <div class="modal fade" id="{{ $modalPrefix }}-save-modal" tabindex="-1" aria-labelledby="{{ $modalPrefix }}-save-modal-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalPrefix }}-save-modal-label">Simpan Perubahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Adakah anda pasti mahu menyimpan perubahan ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #6f787f !important; border-color: #6f787f !important; color: white !important; box-shadow: none !important;">Batal</button>
                    <button type="button" class="btn btn-primary modal-confirm-save" data-form-id="{{ $formId }}" style="background-color: #007BFF !important; border-color: #007BFF !important; color: white !important; box-shadow: none !important;">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Submit Confirmation --}}
    <div class="modal fade" id="{{ $modalPrefix }}-submit-modal" tabindex="-1" aria-labelledby="{{ $modalPrefix }}-submit-modal-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalPrefix }}-submit-modal-label">Hantar Maklumat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Adakah anda pasti mahu menghantar maklumat ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #6f787f !important; border-color: #6f787f !important; color: white !important; box-shadow: none !important;">Batal</button>
                    <button type="button" class="btn btn-success modal-confirm-submit" data-form-id="{{ $formId }}" style="background-color: #198754 !important; border-color: #198754 !important; color: white !important; box-shadow: none !important;">
                        Hantar
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Failure Notification --}}
    <div class="modal fade" id="{{ $modalPrefix }}-failure-modal" tabindex="-1" aria-labelledby="{{ $modalPrefix }}-failure-modal-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalPrefix }}-failure-modal-label">Maklumat Tidak Lengkap</h5>
                </div>
                <div class="modal-body">
                    <p class="mb-0 modal-failure-text">Maaf, penghantaran gagal. Sila cuba lagi.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modal-retry-action" data-bs-dismiss="modal" data-form-id="{{ $formId }}" style="background-color: #6f787f !important; border-color: #6f787f !important; color: white !important; box-shadow: none !important;">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Success Notification --}}
    <div class="modal fade" id="{{ $modalPrefix }}-success-modal" tabindex="-1" aria-labelledby="{{ $modalPrefix }}-success-modal-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalPrefix }}-success-modal-label">Berjaya!</h5>
                </div>
                <div class="modal-body">
                    <p class="mb-0 modal-success-text">Tindakan anda telah berjaya diselesaikan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modal-success-close" data-bs-dismiss="modal" style="background-color: #6f787f !important; border-color: #6f787f !important; color: white !important; box-shadow: none !important;">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
