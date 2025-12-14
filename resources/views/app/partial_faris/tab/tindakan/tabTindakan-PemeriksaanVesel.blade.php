<!-- Tindakan: hanya butang di tengah -->
<div class="d-flex flex-column align-items-center justify-content-center py-5 text-center" style="min-height:40vh;">
    <button type="button" id="btnBuatPemeriksaan" class="btn btn-primary btn-lg px-4">
        <i class="fa fa-ship me-2"></i> Buat Pemeriksaan Vesel
    </button>
</div>

<script>
    // (Opsyenal) aksi klik — ganti dengan logik anda
    document.getElementById('btnBuatPemeriksaan')?.addEventListener('click', () => {
        // contoh: buka modal / redirect
        console.log('Buat Pemeriksaan Vesel');
        window.location.href = "{{ route('inspection.create', $application->id ?? null) }}";
    });
</script>
