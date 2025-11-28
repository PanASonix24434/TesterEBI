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
    @include('app.partial_faris.tab.tindakan.skrin_cetak_lesen', [])
</div>

<script>
    (function() {
        const pin = document.getElementById('pin_no');
        const btn = document.getElementById('verify-pin-btn');
        const msg = document.getElementById('pin-msg');
        const partial = document.getElementById('partial-wrap');

        // Direct config (no hidden inputs)
        const VERIFY_URL = @json(route('public.verify.pin'));
        const APP_ID = @json($application->id ?? ($application_id ?? ''));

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

            try {
                const u = new URL(VERIFY_URL, location.origin);
                u.searchParams.set('app', APP_ID);
                u.searchParams.set('pin', pin.value.trim());

                const res = await fetch(u, {
                    headers: {
                        Accept: 'application/json'
                    }
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok && data.ok) {
                    pin.readOnly = true;
                    btn.classList.replace('btn-outline-primary', 'btn-primary');
                    btn.textContent = 'Disahkan';
                    partial.classList.remove('d-none'); // show the partial
                } else {
                    msg.textContent = (data && data.message) ? data.message : 'PIN tidak sah.';
                    msg.classList.remove('d-none');
                    btn.disabled = false;
                }
            } catch {
                msg.textContent = 'Ralat rangkaian. Cuba lagi.';
                msg.classList.remove('d-none');
                btn.disabled = false;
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
