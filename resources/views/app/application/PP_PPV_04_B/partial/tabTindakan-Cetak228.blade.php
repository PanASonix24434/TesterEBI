@php
    $printLicenseGrant = $printLicenseGrant ?? null;
    $application = $application ?? null;

    $decodeHistoryForView = function ($value) {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return array_values($decoded);
            }

            return [];
        }

        if (is_object($value) && method_exists($value, 'toArray')) {
            $value = $value->toArray();
        }

        return is_array($value) ? array_values($value) : [];
    };

    $ppv04bId = old(
        'ppv04b_id',
        request()->query('ppv04b_id')
        ?? request()->query('application')
        ?? optional($printLicenseGrant)->ppv04b_id
        ?? optional($application)->id
        ?? ''
    );

    $verifyPinUrl = filled($ppv04bId)
        ? route('PP-PPV-04-B.CetakLesenGeran.verify-pin', $ppv04bId)
        : null;

    $pinVerifiedExisting = filled($printLicenseGrant?->pin_verified_at);
    $pinVerifiedInput = old('pin_verified', $pinVerifiedExisting ? '1' : '0');
    $pinVerified = $pinVerifiedInput === '1';
    $pinVerifiedAt = optional($printLicenseGrant?->pin_verified_at)->format('Y-m-d H:i');
    $pinInputValue = old('pin_reference_last4', $printLicenseGrant?->pin_reference_last4 ?? '');
    $pinSuccessMessage = $pinVerified
        ? ($pinVerifiedAt ? "PIN disahkan pada {$pinVerifiedAt}." : 'PIN disahkan.')
        : 'PIN disahkan.';
    $pinButtonClass = $pinVerified ? 'btn btn-success' : 'btn btn-outline-secondary';
    $pinButtonIcon = $pinVerified ? '<i class="fa fa-check me-1"></i>' : '';
    $pinButtonLabel = $pinVerified ? 'Disahkan' : 'Sahkan PIN';
    $pinButtonDisabled = $pinVerified ? 'disabled' : (!$verifyPinUrl ? 'disabled' : '');
    $pinInputAttr = $pinVerified ? 'readonly' : '';
    $pinAlertHtml = '<div class="alert alert-primary d-flex align-items-center fade show" role="alert">'
        . '<i class="fa fa-shield-alt me-2"></i>'
        . '<div>Setiap siri kertas lesen dan geran adalah unik dan akan direkod untuk setiap cubaan cetakan.</div>'
        . '</div>';
    $pinUrlMissingMessage = !$verifyPinUrl
        ? 'PIN permohonan tidak tersedia kerana ID permohonan tidak dibekalkan.'
        : null;

    $licenseHistoryData = $decodeHistoryForView($printLicenseGrant?->license_print_history ?? []);
    if (!is_null(old('license_print_history'))) {
        $licenseHistoryData = $decodeHistoryForView(old('license_print_history'));
    }

    $licenseStatusValue = old('license_status', $printLicenseGrant?->license_status ?? 'pending');
    $licenseSerialValue = old('license_serial_number', $printLicenseGrant?->license_serial_number ?? '');
    $licenseDefectReasonValue = old('license_defect_reason', $printLicenseGrant?->license_defect_reason ?? '');
    $licenseDefectNotesValue = old('license_defect_notes', $printLicenseGrant?->license_defect_notes ?? '');
    $licenseHistoryJson = old('license_print_history', json_encode($licenseHistoryData, JSON_UNESCAPED_UNICODE) ?: '[]');

    $grantHistoryData = $decodeHistoryForView($printLicenseGrant?->grant_print_history ?? []);
    if (!is_null(old('grant_print_history'))) {
        $grantHistoryData = $decodeHistoryForView(old('grant_print_history'));
    }

    $grantStatusValue = old('grant_status', $printLicenseGrant?->grant_status ?? 'pending');
    $grantSerialValue = old('grant_serial_number', $printLicenseGrant?->grant_serial_number ?? '');
    $grantDefectReasonValue = old('grant_defect_reason', $printLicenseGrant?->grant_defect_reason ?? '');
    $grantDefectNotesValue = old('grant_defect_notes', $printLicenseGrant?->grant_defect_notes ?? '');
    $grantHistoryJson = old('grant_print_history', json_encode($grantHistoryData, JSON_UNESCAPED_UNICODE) ?: '[]');

    $licenseInclude = [
        'wrapId' => 'lesen-1',
        'licenseNo' => $printLicenseGrant?->license_number ?? '—',
        'serialValue' => $licenseSerialValue,
        'status' => $licenseStatusValue,
        'history' => $licenseHistoryData,
        'historyJson' => $licenseHistoryJson,
        'defectReason' => $licenseDefectReasonValue,
        'defectNotes' => $licenseDefectNotesValue,
    ];

    $grantInclude = [
        'wrapId' => 'geran-1',
        'grantNo' => $printLicenseGrant?->grant_number ?? '—',
        'serialValue' => $grantSerialValue,
        'status' => $grantStatusValue,
        'history' => $grantHistoryData,
        'historyJson' => $grantHistoryJson,
        'defectReason' => $grantDefectReasonValue,
        'defectNotes' => $grantDefectNotesValue,
    ];
@endphp

<form id="cetak-form" method="POST" action="{{ route('PP-PPV-04-B.CetakLesenGeran.store') }}">
    @csrf
    <input type="hidden" name="ppv04b_id" value="{{ $ppv04bId }}">
    <input type="hidden" name="pin_verified" id="pin_verified_field" value="{{ $pinVerified ? '1' : '0' }}">

    @error('ppv04b_id')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <h5 class="fw-bold mb-0">Tindakan: Cetak Lesen & Geran</h5>
    <small class="text-muted">
        Sahkan PIN, masukkan Siri Kertas Lesen, dan cetak. Rekod keputusan (Lulus/Rosak); jika rosak, nyatakan sebab dan
        cetak semula dengan siri baharu.
    </small>
    <hr class="mb-3">

    {{-- ====== PIN VERIFICATION ====== --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="pin_no" class="form-label fw-bold">No. PIN</label>
            <div class="input-group">
                <input type="password" class="form-control" id="pin_no" name="pin_reference_last4"
                    placeholder="Masukkan PIN" value="{{ $pinInputValue }}" required {{ $pinInputAttr }}>
                <button class="{{ $pinButtonClass }}" type="button" id="verify-pin-btn" {{ $pinButtonDisabled }}>{!! $pinButtonIcon !!}{{ $pinButtonLabel }}</button>
            </div>
            <div id="pin-error" class="text-danger d-none mt-1">PIN tidak sah.</div>
            <div id="pin-success" class="text-success mt-1 {{ $pinVerified ? '' : 'd-none' }}">{{ $pinSuccessMessage }}
            </div>
            @error('pin_reference_last4')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            @if ($pinUrlMissingMessage)
                <div class="text-muted small mt-1">{{ $pinUrlMissingMessage }}</div>
            @endif
        </div>

    </div>

    {{-- ====== ALERT placeholder (shown after PIN correct) ====== --}}
    <div id="pin-success-alert" class="mb-3 {{ $pinVerified ? '' : 'd-none' }}">
        {!! $pinVerified ? $pinAlertHtml : '' !!}
    </div>

    {{-- ====== CETAKAN PARTIALS (unique wrapIds) ====== --}}
    @include('app.application.PP_PPV_04_B.partial.tabTindakan-CetakLesen228', $licenseInclude)

    <br>

    @include('app.application.PP_PPV_04_B.partial.tabTindakan-CetakGeran228', $grantInclude)
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pinInput = document.getElementById('pin_no');
        const verifyBtn = document.getElementById('verify-pin-btn');
        const pinErrorEl = document.getElementById('pin-error');
        const pinOkEl = document.getElementById('pin-success');
        const alertWrap = document.getElementById('pin-success-alert');
        const pinAlertHtml = @json($pinAlertHtml);
        const prefilledMessage = @json($pinSuccessMessage);
        let alreadyVerified = Boolean(@json($pinVerified));
        const pinVerifiedField = document.getElementById('pin_verified_field');
        const verifyUrl = @json($verifyPinUrl);
        const csrfToken = @json(csrf_token());
        const defaultButtonHtml = verifyBtn ? verifyBtn.innerHTML : '';
        const defaultButtonClass = verifyBtn ? verifyBtn.className : '';

        function setPinState(ok, message) {
            if (!pinErrorEl || !pinOkEl) {
                return;
            }

            if (ok) {
                pinErrorEl.classList.add('d-none');
                pinOkEl.classList.remove('d-none');
                pinOkEl.textContent = message || 'PIN disahkan.';
                if (pinVerifiedField) {
                    pinVerifiedField.value = '1';
                }
                alreadyVerified = true;
            } else {
                pinErrorEl.classList.remove('d-none');
                pinErrorEl.textContent = message || 'PIN tidak sah.';
                pinOkEl.classList.add('d-none');
                if (pinVerifiedField) {
                    pinVerifiedField.value = '0';
                }
                alreadyVerified = false;
            }
        }

        function setLoading(isLoading) {
            if (!verifyBtn) {
                return;
            }

            if (isLoading) {
                verifyBtn.disabled = true;
                verifyBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengesahkan...';
            } else if (!alreadyVerified) {
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = defaultButtonHtml;
                verifyBtn.className = defaultButtonClass;
            }
        }

        async function handleVerify() {
            if (!pinInput || !verifyBtn) {
                return;
            }

            const pinValue = (pinInput.value || '').trim();

            if (!pinValue) {
                setPinState(false, 'Sila masukkan PIN.');
                return;
            }

            if (!verifyUrl) {
                setPinState(false, 'PIN permohonan tidak tersedia.');
                return;
            }

            setLoading(true);

            try {
                const response = await fetch(verifyUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ pin: pinValue }),
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'PIN tidak sah.');
                }

                setPinState(true, data.message || 'PIN disahkan.');
                if (alertWrap) {
                    alertWrap.innerHTML = pinAlertHtml;
                    alertWrap.classList.remove('d-none');
                }

                window.Cetakan?.unlock('lesen-1');
                window.Cetakan?.unlock('geran-1');

                pinInput.value = data.pin || pinValue;
                pinInput.setAttribute('readonly', 'readonly');

                verifyBtn.classList.remove('btn-outline-secondary');
                verifyBtn.classList.add('btn-success');
                verifyBtn.innerHTML = '<i class="fa fa-check me-1"></i> Disahkan';
                verifyBtn.disabled = true;
            } catch (error) {
                setPinState(false, error.message);
                if (alertWrap) {
                    alertWrap.classList.add('d-none');
                    alertWrap.innerHTML = '';
                }
                pinInput.removeAttribute('readonly');
            } finally {
                setLoading(false);
            }
        }

        verifyBtn?.addEventListener('click', function () {
            if (!alreadyVerified) {
                handleVerify();
            }
        });

        pinInput?.addEventListener('keydown', function (event) {
            if (alreadyVerified) {
                return;
            }

            if (event.key === 'Enter') {
                event.preventDefault();
                handleVerify();
            }
        });

        if (alreadyVerified) {
            setPinState(true, prefilledMessage);
            if (alertWrap) {
                alertWrap.innerHTML = pinAlertHtml;
                alertWrap.classList.remove('d-none');
            }
            pinInput?.setAttribute('readonly', 'readonly');
            // verifyBtn?.classList.remove('btn-outline-secondary');
            // verifyBtn?.classList.add('btn-success');
            // verifyBtn?.innerHTML = '<i class="fa fa-check me-1"></i> Disahkan';
            // verifyBtn?.setAttribute('disabled', 'disabled');
            if (verifyBtn) {
                verifyBtn.classList.remove('btn-outline-secondary');
                verifyBtn.classList.add('btn-success');
                verifyBtn.innerHTML = '<i class="fa fa-check me-1"></i> Disahkan';
                verifyBtn.setAttribute('disabled', 'disabled');
            }



            window.Cetakan?.unlock('lesen-1');
            window.Cetakan?.unlock('geran-1');
        }
    });
</script>