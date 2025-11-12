<div class="mb-3">

    <h5 class="fw-bold mb-0">Tindakan: Perakuan Pegawai</h5>
    <small class="text-muted">
        Nyatakan ulasan anda terhadap pemeriksaan ini.
    </small>
    <hr class="mb-3">

    <!-- Ulasan -->
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila nyatakan ulasan berkaitan keputusan ini</small>
    </div>
    <textarea name="declaration_1" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required>{{ old('declaration_1', optional($hobReport)->declaration_1) }}</textarea>

    <hr class="mb-3">

    <!-- Checkbox for Agreement -->
    @php
        $isDeclarationChecked = old('declaration_2', optional($hobReport)->declaration_2);
    @endphp
    <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration_2" value="1" {{ $isDeclarationChecked ? 'checked' : '' }}>
    <label class="form-check-label fw-semibold text-secondary mb-3" for="declarationCheckbox">
        Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
        Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
        undang-undang boleh dikenakan ke atas saya.
    </label>

    <div class="text-center">
        {{-- <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>Hantar Permohonan</button> --}}
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkbox = document.getElementById('declarationCheckbox');
        const submitBtn = document.getElementById('btnSubmit');

        if (!checkbox || !submitBtn) return;

        const toggleSubmit = () => {
            submitBtn.disabled = !checkbox.checked;
        };

        checkbox.addEventListener('change', toggleSubmit);
        toggleSubmit();
    });
</script>
