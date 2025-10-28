ce{{-- 
    Main wrapper for License Printing with PIN Verification
    Props: $application (ApplicationSampan model instance)
--}}

{{-- Header --}}
<h5 class="fw-bold mb-0">Tindakan: Cetak Lesen</h5>
<small class="text-muted">
    Sahkan PIN, masukkan Siri Kertas Lesen, dan cetak. Rekod keputusan (Lulus/Rosak); jika rosak, nyatakan sebab dan cetak semula dengan siri baharu.
</small>
<hr class="mb-3">

{{-- PIN field --}}
<div class="row g-2 align-items-end mb-2">
    <div class="col-md-6">
        <label for="pin_no" class="form-label fw-bold">No. PIN</label>
        <div class="input-group">
            <input id="pin_no" type="password" class="form-control" placeholder="Masukkan PIN" required>
            <button id="verify-pin-btn" type="button" class="btn btn-primary">Sahkan PIN</button>
        </div>
        <div id="pin-msg" class="text-danger d-none mt-2"></div>
    </div>
</div>
<hr class="my-5">

{{-- Partial rendered now but hidden; only shown after success --}}
<div id="partial-wrap" class="d-none mt-3">
    @include('app.partial.tab.tindakan.skrin_cetak_lesen', ['application' => $application])
</div>

<script>
    (function() {
        const pin = document.getElementById('pin_no');
        const btn = document.getElementById('verify-pin-btn');
        const msg = document.getElementById('pin-msg');
        const partial = document.getElementById('partial-wrap');

        // Configuration
        const VERIFY_URL = @json(route('sampan-application.kdp.card_print.check_pin'));
        const APP_ID = @json($application->id ?? '');

        async function verify() {
            msg.classList.add('d-none');

            if (!pin.value.trim()) {
                msg.textContent = 'Sila masukkan PIN.';
                msg.classList.remove('d-none');
                return;
            }
            if (!APP_ID) {
                msg.textContent = 'Rujukan permohonan tiada.';
                msg.classList.remove('d-none');
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Menyahkan...';

            try {
                const res = await fetch(VERIFY_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        permohonan_id: APP_ID,
                        pin: pin.value.trim()
                    })
                });

                const data = await res.json().catch(() => ({}));

                if (res.ok && data.status === 'success') {
                    pin.readOnly = true;
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-success');
                    btn.textContent = '✓ Disahkan';
                    partial.classList.remove('d-none'); // show the partial
                } else {
                    msg.textContent = 'PIN tidak sah atau tidak sepadan.';
                    msg.classList.remove('d-none');
                    btn.disabled = false;
                    btn.textContent = 'Sahkan PIN';
                }
            } catch (err) {
                console.error('PIN verification error:', err);
                msg.textContent = 'Ralat rangkaian. Cuba lagi.';
                msg.classList.remove('d-none');
                btn.disabled = false;
                btn.textContent = 'Sahkan PIN';
            }
        }

        btn.addEventListener('click', verify);
        pin.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                verify();
            }
        });
    })();
</script>

