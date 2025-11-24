@php
    $payment           = $payment ?? null;
    $printLicenseGrant = $printLicenseGrant ?? null;
    $receiptSource     = $payment ?? $printLicenseGrant;

    $decodeReceiptItems = function ($value) {
        if ($value instanceof \Illuminate\Contracts\Support\Arrayable) {
            $value = $value->toArray();
        }

        if ($value instanceof \Illuminate\Support\Collection) {
            $value = $value->toArray();
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            } else {
                $value = [];
            }
        }

        if (is_object($value) && method_exists($value, 'toArray')) {
            $value = $value->toArray();
        }

        return is_array($value) ? array_values($value) : [];
    };

    $formatReceiptDate = function ($value) {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        if (is_string($value) && trim($value) !== '') {
            try {
                return \Illuminate\Support\Carbon::parse($value)->format('Y-m-d');
            } catch (\Throwable $exception) {
                return null;
            }
        }

        return null;
    };

    $resolveReceiptFileUrl = function ($path) {
        if (! filled($path)) {
            return null;
        }

        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        if (\Illuminate\Support\Str::startsWith($normalized, 'storage/')) {
            return asset($normalized);
        }

        if (\Illuminate\Support\Str::startsWith($path, '/')) {
            return asset($normalized);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
    };

    $receiptItems         = $decodeReceiptItems(optional($receiptSource)->receipt_items ?? []);
    $receiptNumber        = optional($receiptSource)->receipt_number;
    $receiptDateFormatted = $formatReceiptDate(optional($receiptSource)->receipt_date);
    $receiptFileUrl       = $resolveReceiptFileUrl(optional($receiptSource)->receipt_file_path);
    $receiptTotalAmount   = optional($receiptSource)->receipt_total_amount;

    $oldSupportFlag = old('support_review_flag', is_null(optional($printLicenseGrant)->support_review_flag)
        ? null
        : ((bool) $printLicenseGrant->support_review_flag ? '1' : '0'));
    $oldPaymentFlag = old('payment_confirmation', is_null(optional($printLicenseGrant)->payment_confirmation_flag)
        ? null
        : ((bool) $printLicenseGrant->payment_confirmation_flag ? '1' : '0'));
    $oldRemarks = old('support_remarks', $printLicenseGrant->support_remarks ?? '');
@endphp

@error('ppv04b_id')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<!-- ========== TINDAKAN: REKOD RESIT (READONLY DISPLAY) ========== -->

<h5 class="fw-bold mb-0">Tindakan: Pengesahana Resit Pembayaran</h5>
<small class="text-muted">Semakan & Pengesahan Resit Pembayaran</small>
<hr>

<!-- BUTIRAN RESIT (READONLY) — kept -->
<h5 class="fw-bold mb-1">Butiran Resit</h5>

<div class="mb-3 rounded border p-2">
    <table class="table-borderless mb-0 table">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">No. Resit</td>
                <td>{{ $receiptNumber ?? '—' }}</td>
            </tr>
            <tr>
                <td class="table-primary">Tarikh Resit</td>
                <td>{{ $receiptDateFormatted ?? '—' }}</td>
            </tr>
            <tr>
                <td class="table-primary">Lampiran Resit</td>
                <td>
                    @if ($receiptFileUrl)
                        <a href="{{ $receiptFileUrl }}" class="btn btn-sm btn-primary" target="_blank">
                            <i class="fa fa-file"></i> Lihat
                        </a>
                    @else
                        <span class="text-muted">Tiada lampiran</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="table-primary">Jumlah (RM)</td>
                <td>{{ number_format((float) ($receiptTotalAmount ?? 0), 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- SENARAI ITEM (READONLY) — kept -->
<div class="d-flex align-items-center justify-content-between">
    <h5 class="fw-bold mb-1">Senarai Item</h5>
</div>

<div class="mb-3 rounded border p-2">
    <div class="table-responsive">
        <table class="table-borderless mb-0 table align-middle">
            <thead class="table-primary">
                <tr>
                    <th style="width:60px;">Bil.</th>
                    <th>Item / Perihal</th>
                    <th style="width:200px;">Amaun (RM)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($receiptItems as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item['description'] ?? $item['desc'] ?? '-' }}</td>
                        <td>{{ number_format((float) ($item['amount'] ?? 0), 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Tiada item direkodkan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<hr class="mb-3">

<!-- ========== SEMAKAN, PENGESAHAN BAYARAN & ULASAN (REPLACEMENT) ========== -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>
<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="support_review_flag" id="semakanLengkap_sokongan" value="1" required
            @checked($oldSupportFlag === '1')>
        <label class="form-check-label" for="semakanLengkap_sokongan">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="support_review_flag" id="semakanTidakLengkap_sokongan" value="0"
            @checked($oldSupportFlag === '0')>
        <label class="form-check-label" for="semakanTidakLengkap_sokongan">Tidak Lengkap</label>
    </div>
</div>
@error('support_review_flag')
    <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<!-- Pengesahan Bayaran (muncul hanya jika Semakan = Lengkap) -->
<div id="pengesahanSection" style="display:none;">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Pengesahan Bayaran <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila pilih status pengesahan bayaran</small>
    </div>

    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="payment_confirmation" id="sah" value="1"
                @checked($oldPaymentFlag === '1')>
            <label class="form-check-label" for="sah">Sah</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="payment_confirmation" id="tidak_sah" value="0"
                @checked($oldPaymentFlag === '0')>
            <label class="form-check-label" for="tidak_sah">Tidak Sah</label>
        </div>
    </div>
    @error('payment_confirmation')
        <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="support_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required>{{ $oldRemarks }}</textarea>
@error('support_remarks')
    <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<script>
    (function() {
        const rLengkap = document.getElementById('semakanLengkap_sokongan');
        const rTidak = document.getElementById('semakanTidakLengkap_sokongan');
        const section = document.getElementById('pengesahanSection');
        const pengesahanRadios = document.querySelectorAll('input[name="payment_confirmation"]');

        function setPengesahanRequired(on) {
            pengesahanRadios.forEach(r => {
                if (on) {
                    r.setAttribute('required', 'required');
                } else {
                    r.removeAttribute('required');
                    r.checked = false;
                }
            });
        }

        function sync() {
            const show = !!rLengkap && rLengkap.checked;
            if (section) {
                section.style.display = show ? '' : 'none';
                setPengesahanRequired(show);
            }
        }

        rLengkap?.addEventListener('change', sync);
        rTidak?.addEventListener('change', sync);
        sync(); // init on load
    })();
</script>
