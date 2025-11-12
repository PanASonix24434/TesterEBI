<h5 class="fw-bold mb-0">Tindakan: Cetak Lesen & Geran</h5>
<small class="text-muted">
    Sahkan PIN, masukkan Siri Kertas Lesen, dan cetak. Rekod keputusan (Lulus/Rosak); jika rosak, nyatakan sebab dan cetak semula dengan siri baharu.
</small>
<hr class="mb-3">

{{-- ====== PIN VERIFICATION ====== --}}
<div class="row mb-3">
    <div class="col-md-6">
        <label for="pin_no" class="form-label fw-bold">No. PIN</label>
        <div class="input-group">
            <input type="password" class="form-control" id="pin_no" placeholder="Masukkan PIN" required>
            <button class="btn btn-outline-secondary" type="button" id="verify-pin-btn">Sahkan PIN</button>
        </div>
        <div id="pin-error" class="text-danger d-none mt-1">PIN tidak sah.</div>
        <div id="pin-success" class="text-success d-none mt-1">PIN disahkan.</div>
    </div>
</div>

{{-- ====== ALERT placeholder (shown after PIN correct) ====== --}}
<div id="pin-success-alert" class="mb-3 d-none"></div>

{{-- ====== CETAKAN PARTIALS (unique wrapIds) ====== --}}
@include('app.application.PP_PPV_04_B.partial.tabTindakan-CetakLesen', [
    'wrapId'     => 'lesen-1',
    'licenseNo'  => 'LIC-2025-000123',
])

<br>

@include('app.application.PP_PPV_04_B.partial.tabTindakan-CetakGeran', [
    'wrapId'   => 'geran-1',
    'grantNo'  => 'GRN-2025-000123',
])

<script>
document.addEventListener('DOMContentLoaded', function() {
    const pinInput   = document.getElementById('pin_no');
    const verifyBtn  = document.getElementById('verify-pin-btn');
    const pinErrorEl = document.getElementById('pin-error');
    const pinOkEl    = document.getElementById('pin-success');
    const alertWrap  = document.getElementById('pin-success-alert');

    function setPinState(ok) {
        pinErrorEl.classList.toggle('d-none', ok);
        pinOkEl.classList.toggle('d-none', !ok);
    }

    function verifyPin() {
        const ok = (pinInput.value || '').trim() === '1234'; // demo rule
        setPinState(ok);

        if (ok) {
            // show the alert message
            alertWrap.innerHTML = `
                <div class="alert alert-primary d-flex align-items-center fade show" role="alert">
                    <i class="fa fa-shield-alt me-2"></i>
                    <div>Setiap siri kertas lesen dan geran adalah unik dan akan direkod untuk setiap cubaan cetakan.</div>
                </div>
            `;
            alertWrap.classList.remove('d-none');

            // unlock cetakan sections
            window.Cetakan?.unlock('lesen-1');
            window.Cetakan?.unlock('geran-1');

            // freeze PIN UI
            pinInput.setAttribute('readonly', 'readonly');
            verifyBtn.classList.replace('btn-outline-secondary', 'btn-success');
            verifyBtn.innerHTML = '<i class="fa fa-check me-1"></i> Disahkan';
            verifyBtn.disabled = true;
        }
    }

    verifyBtn.addEventListener('click', verifyPin);

    pinInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            verifyPin();
        }
    });
});
</script>
