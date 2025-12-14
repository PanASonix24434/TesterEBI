<input type="hidden" name="current_tab" value="SEMAKAN_AKTIVITI">

{{-- ===== Ringkasan SLP Pemohon ===== --}}
@php
    // Support either $slp (single) or $slps (collection)
    $slp = $slp ?? (isset($slps) && $slps instanceof \Illuminate\Support\Collection ? $slps->first() : null);
@endphp

{{-- ===== Tindakan: Semakan Ulasan (tanpa "Semakan") ===== --}}

<div class="mb-0">
    <h5 class="fw-bold">Tindakan: Semakan Ulasan</h5>
    <small class="text-muted">
        Bahagian ini membolehkan anda mengemaskini keputusan SLP dan ulasan berkaitan permohonan.
    </small>
</div>

<hr>
{{-- ===== Ringkasan SLP Pemohon (single table, no status) ===== --}}
<label class="fw-bold">Ringkasan Aktiviti SLP Pemohon<span class="text-danger">*</span></label><br>
@if ($slp)
    <div class="alert alert-primary mb-3 p-2">
        <table class="table-borderless mb-0 table">
            <tbody>
                <tr>
                    <td class="col-md-1 table-primary">Tujuan Aktiviti</td>
                    <td colspan="3">{{ $slp->reason }}</td>
                </tr>
                <tr>
                    <td class="table-primary">Dari</td>
                    <td class="col-md-5">{{ $slp->from_location }}</td>
                </tr>
                <tr>

                    <td class="table-primary">Ke</td>
                    <td class="col-md-5">{{ $slp->to_location }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@else
    <div class="alert alert-primary" role="alert">
        <span>Pemohon Memilih Tidak Memerlukan Sijil SLP.</span>
    </div>
@endif

{{-- Keputusan Pegawai: Keperluan SLP --}}
<div class="mb-3">
    <label class="fw-bold mb-0">Keperluan SLP <span class="text-danger">*</span></label><br>
    <small class="text-muted">Pilih keputusan SLP untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="officer_slp_required" id="slp_need_yes" value="1" required>
        <label class="form-check-label" for="slp_need_yes">Perlu</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="officer_slp_required" id="slp_need_no" value="0">
        <label class="form-check-label" for="slp_need_no">Tidak Perlu</label>
    </div>
</div>

{{-- Ulasan --}}
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required>{{ old('remarks') }}</textarea>
