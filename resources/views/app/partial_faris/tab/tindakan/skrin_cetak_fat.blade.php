<input type="hidden" name="current_tab" value="SOKONGAN ATF">


<div class="w-100 d-flex justify-content-between align-items-start">
    <div>
        <h5 class="fw-bold mb-1">Tindakan : Cetak & Muatnaik Surat Kelulusan & Sijil ATF</h5>
        <small class="text-muted d-block">
            Sila lengkapkan maklumat di bawah untuk tujuan keputusan rayuan.
        </small>
    </div>

    <div>
        <button type="button" class="btn btn-primary"
            onclick="window.open('{{ route('public.atf.print') }}','printWin','width=980,height=700,scrollbars=yes,resizable=yes');">
            <i class="fa fa-print me-1"></i> Cetak  Sijil ATF
        </button>

    </div>
</div>

<hr class="my-3">

{{-- Upload File + File/Letter Number (side by side) --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="sijil_atf_bertandatangan" class="form-label mb-1">
            Sijil ATF <small class="text-muted"> (Bertandatangan)</small><span class="text-danger">*</span>
        </label>
        <input type="file" class="form-control" id="sijil_atf_bertandatangan" name="signed_atf_certificate" accept=".pdf,.jpg,.jpeg,.png" required>
        {{-- NOTE: file type + max size placed BELOW input as requested --}}
        <small class="text-muted d-block mt-2">Format dibenarkan: PDF, JPG, JPEG, PNG,Saiz maksimum: 10MB</small>
        <small class="text-muted d-block"></small>
    </div>

</div>

{{-- Keputusan (horizontal) --}}
<div class="mb-4">
    <label class="form-label d-block mb-1">
        Keputusan <span class="text-danger">*</span>
    </label>
    <small class="text-muted d-block mb-2">Pilih keputusan muktamad untuk permohonan ini.</small>
    <div class="d-flex align-items-center gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="decision_flag" id="keputusan_lulus" value="1" required>
            <label class="form-check-label" for="keputusan_lulus">Lulus</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="decision_flag" id="keputusan_tidak_lulus" value="0" required>
            <label class="form-check-label" for="keputusan_tidak_lulus">Tidak Lulus</label>
        </div>
    </div>
</div>

{{-- Ulasan (5 lines) --}}
<div class="mb-4">
    <label for="ulasan" class="form-label mb-1">Ulasan</label>
    <small class="text-muted d-block mb-2">Masukkan ulasan ringkas (jika ada).</small>
    <textarea id="remarks" name="remarks" class="form-control" rows="5" placeholder="Ulasan ringkas..."></textarea>
</div>
