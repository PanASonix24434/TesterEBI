<<<<<<< HEAD
<h6 class="text-primary font-weight-bold mb-3" style="border-bottom:1px solid #007bff;">Perakuan</h6>

<div class="form-group">
    <label class="font-weight-bold d-block">Saya mengakui bahawa: <span class="text-danger">*</span></label>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="perakuan_checkbox" name="perakuan" value="1" {{ old('perakuan', isset($perakuan) && $perakuan->perakuan ? 'checked' : '') }}>
        <label class="form-check-label" for="perakuan_checkbox">
            Saya mengakui bahawa maklumat yang diberikan adalah benar dan lengkap. Saya memahami bahawa memberikan maklumat palsu adalah satu kesalahan di bawah undang-undang.
        </label>
    </div>
    @error('perakuan')
        <div class="text-danger small mt-2">{{ $message }}</div>
    @enderror
</div>

<!-- Navigation Buttons -->
<div class="text-center mt-4">
    <button type="button" class="btn btn-sm me-3" style="background-color: #282c34; color: #fff; border: 1px solid #282c34; border-radius: 8px;" onclick="previousTab('dokumen-tab')">
        <i class="fas fa-arrow-left me-2" style="color: #fff;"></i> Kembali
    </button>
    <button type="button" id="hantar-permohonan-btn" class="btn btn-sm" style="background-color: #28a745; color: #fff; border: 1px solid #28a745; border-radius: 8px;" disabled onclick="showSubmitModal(submitForm)">
        <i class="fas fa-paper-plane me-2" style="color: #fff;"></i> Hantar Permohonan
    </button>
=======
<div id="perakuan-section" class="mt-4">
    <h6 class="fw-bold text-primary">Perakuan</h6>
    <div class="form-group">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="perakuan_checkbox" name="perakuan" value="1">
            <label class="form-check-label" for="perakuan_checkbox">
                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar. Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan undang-undang boleh dikenakan ke atas saya.
            </label>
        </div>
    </div>
>>>>>>> testerebi/pali_MS04&MS05_2
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
<<<<<<< HEAD
    const perakuanCheckbox = document.getElementById('perakuan_checkbox');
    const hantarBtn = document.getElementById('hantar-permohonan-btn');
    
    function toggleHantarButton() {
        if (hantarBtn && perakuanCheckbox) {
            hantarBtn.disabled = !perakuanCheckbox.checked;
        }
    }
    
    if (perakuanCheckbox) {
        perakuanCheckbox.addEventListener('change', toggleHantarButton);
        toggleHantarButton(); // Set initial state
=======
    var checkbox = document.getElementById('perakuan_checkbox');
    var hantarBtn = document.getElementById('hantar-btn');
    if (checkbox && hantarBtn) {
        checkbox.addEventListener('change', function() {
            hantarBtn.disabled = !this.checked;
        });
>>>>>>> testerebi/pali_MS04&MS05_2
    }
});
</script>
@endpush
<<<<<<< HEAD

=======
>>>>>>> testerebi/pali_MS04&MS05_2
