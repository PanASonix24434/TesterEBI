@php
    $licenseWrapId   = $licenseWrapId   ?? 'lesen-1';
    $licenseNumber   = $licenseNumber   ?? 'LIC-2025-000123';
    $grantWrapId     = $grantWrapId     ?? 'geran-1';
    $grantNumber     = $grantNumber     ?? 'GRN-2025-000123';
    $pinFieldName    = $pinFieldName    ?? 'pin_no';
    $pinInputId      = $pinInputId      ?? 'pin_no';
    $verifyButtonId  = $verifyButtonId  ?? 'verify-pin-btn';
    $pinErrorId      = $pinErrorId      ?? 'pin-error';
    $pinSuccessId    = $pinSuccessId    ?? 'pin-success';
    $pinAlertId      = $pinAlertId      ?? 'pin-success-alert';
    $pinValue        = $pinValue        ?? '';
    $verifyPinUrl    = $verifyPinUrl    ?? null;
@endphp

<h5 class="fw-bold mb-0">Tindakan: Cetak Lesen &amp; Geran</h5>
<small class="text-muted">
    Sahkan PIN, masukkan Siri Kertas Lesen, dan cetak. Rekod keputusan (Lulus/Rosak); jika rosak, nyatakan sebab dan cetak semula dengan siri baharu.
</small>
<hr class="mb-3">

{{-- ====== PIN VERIFICATION ====== --}}
<div class="row mb-3">
    <div class="col-md-6">
        <label for="{{ $pinInputId }}" class="form-label fw-bold">No. PIN</label>
        <div class="input-group">
            <input type="password" class="form-control" id="{{ $pinInputId }}" name="{{ $pinFieldName }}" value="{{ $pinValue }}" placeholder="Masukkan PIN" required>
            <button class="btn btn-outline-secondary" type="button" id="{{ $verifyButtonId }}">Sahkan PIN</button>
        </div>
        <div id="{{ $pinErrorId }}" class="text-danger d-none mt-1">PIN tidak sah.</div>
        <div id="{{ $pinSuccessId }}" class="text-success d-none mt-1">PIN disahkan.</div>
        @if(!empty($pinFieldName))
            @error($pinFieldName)
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        @endif
    </div>
</div>

{{-- ====== ALERT placeholder (shown after PIN correct) ====== --}}
<div id="{{ $pinAlertId }}" class="mb-3 d-none"></div>

{{-- ====== CETAKAN PARTIALS (unique wrapIds) ====== --}}
@include('app.application.PP_PPV_04_A.partials.tab.tindakan.skrin_cetak_lesen', [
    'wrapId'    => $licenseWrapId,
    'licenseNo' => $licenseNumber,
])


<script>
document.addEventListener('DOMContentLoaded', function() {
    const pinInputId = @json($pinInputId);
    const verifyButtonId = @json($verifyButtonId);
    const pinErrorId = @json($pinErrorId);
    const pinSuccessId = @json($pinSuccessId);
    const pinAlertId = @json($pinAlertId);
    const licenseWrapId = @json($licenseWrapId);
    const grantWrapId = @json($grantWrapId);
    const verifyUrl = @json($verifyPinUrl);
    const csrfToken = @json(csrf_token());

    const pinInput   = document.getElementById(pinInputId);
    const verifyBtn  = document.getElementById(verifyButtonId);
    const pinErrorEl = document.getElementById(pinErrorId);
    const pinOkEl    = document.getElementById(pinSuccessId);
    const alertWrap  = document.getElementById(pinAlertId);

    const defaultButtonHtml = verifyBtn ? verifyBtn.innerHTML : '';
    const defaultButtonClass = verifyBtn ? verifyBtn.className : '';

    let isVerifying = false;

    if (!pinInput || !verifyBtn || !pinErrorEl || !pinOkEl || !alertWrap) {
        return;
    }

    function setPinState(ok, message) {
        if (!pinErrorEl || !pinOkEl) {
            return;
        }

        pinErrorEl.textContent = ok ? '' : (message || 'PIN tidak sah.');
        pinOkEl.textContent = ok ? (message || 'PIN disahkan.') : '';

        pinErrorEl.classList.toggle('d-none', ok);
        pinOkEl.classList.toggle('d-none', !ok);
    }

    function setLoading(state) {
        if (!verifyBtn) {
            return;
        }

        isVerifying = state;

        if (state) {
            verifyBtn.disabled = true;
            verifyBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengesahkan...';
        }
    }

    function resetButton() {
        if (!verifyBtn) {
            return;
        }

        verifyBtn.disabled = false;
        verifyBtn.innerHTML = defaultButtonHtml || 'Sahkan PIN';
        verifyBtn.className = defaultButtonClass || verifyBtn.className;
    }

    async function verifyPin() {
        if (!pinInput || !verifyBtn || isVerifying) {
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
                alertWrap.innerHTML = `
                <div class="alert alert-primary d-flex align-items-center fade show" role="alert">
                    <i class="fa fa-shield-alt me-2"></i>
                    <div>Setiap siri kertas lesen dan geran adalah unik dan akan direkod untuk setiap cubaan cetakan.</div>
                </div>
            `;
                alertWrap.classList.remove('d-none');
            }

            pinInput.value = pinValue;

            if (licenseWrapId) {
                window.Cetakan?.unlock(licenseWrapId);
            }
            if (grantWrapId) {
                window.Cetakan?.unlock(grantWrapId);
            }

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
            resetButton();
        } finally {
            setLoading(false);
        }
    }

    verifyBtn.addEventListener('click', verifyPin);

    pinInput.addEventListener('keydown', function(e) {
        if (verifyBtn.disabled && verifyBtn.classList.contains('btn-success')) {
            return;
        }

        if (e.key === 'Enter') {
            e.preventDefault();
            verifyPin();
        }
    });
});
</script>
