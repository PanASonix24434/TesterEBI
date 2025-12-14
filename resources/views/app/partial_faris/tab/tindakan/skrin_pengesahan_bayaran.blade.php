<input type="hidden" name="current_tab" value="SEMAKAN BAYARAN">

<h5 class="fw-bold mb-0">Tindakan: Pengesahan Resit Pembayaran</h5>
<small class="text-muted">Semakan & Pengesahan Resit Pembayaran</small>
<hr>

@forelse($receipts as $idx => $r)
    @php
        $fileName = $r->attachment_path ? basename($r->attachment_path) : null;
        $total = $r->total_amount ?? ($r->items?->sum('amount') ?? 0);
    @endphp

    <h5 class="fw-bold mb-1">Butiran Resit #{{ $idx + 1 }}</h5>
    <div class="mb-3 rounded border p-2">
        <table class="table-borderless mb-0 table">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">No. Resit</td>
                    <td>{{ $r->receipt_no ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="table-primary">Tarikh Resit</td>
                    <td>{{ optional($r->receipt_date)->format('Y-m-d') ?? \Illuminate\Support\Carbon::parse($r->receipt_date)->format('Y-m-d') }}
                    </td>
                </tr>
                <tr>
                    <td class="table-primary">Lampiran Resit</td>
                    <td>
                        <a href="{{ route('public.receipts.view', $r->id) }}" class="btn btn-sm btn-primary col-md-2"
                            onclick="window.open(this.href,'receiptPreview','width=900,height=700,scrollbars=yes,resizable=yes'); return false;">
                            <i class="fa fa-file"></i> Lihat
                        </a>

                    </td>
                </tr>
                <tr>
                    <td class="table-primary">Jumlah (RM)</td>
                    <td>{{ number_format($total, 2, '.', ',') }}</td>
                </tr>
            </tbody>
        </table>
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
                    @forelse($r->items as $i => $it)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $it->description }}</td>
                            <td>{{ number_format($it->amount, 2, '.', ',') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-muted text-center">Tiada item.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($idx + 1 < $receipts->count())
        <hr class="mb-3">
    @endif
@empty
    <div class="alert alert-warning mb-3">Tiada resit untuk dipapar.</div>
@endforelse

@if ($receipts->count())
    <div class="d-flex justify-content-end mb-3">
        <div class="text-end">
            <div class="fw-bold">Jumlah Semua Resit (RM)</div>
            <input type="text" class="form-control text-end" value="{{ number_format($grandTotal, 2, '.', ',') }}" readonly>
        </div>
    </div>
@endif

<hr class="mb-3">

<!-- ========== SEMAKAN, PENGESAHAN BAYARAN & ULASAN (REPLACEMENT) ========== -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>
<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="support_review_flag" id="semakanLengkap_sokongan" value="1" required>
        <label class="form-check-label" for="semakanLengkap_sokongan">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="support_review_flag" id="semakanTidakLengkap_sokongan" value="0">
        <label class="form-check-label" for="semakanTidakLengkap_sokongan">Tidak Lengkap</label>
    </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>
