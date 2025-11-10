<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Tawaran Sesi Temuduga
</h6>

<p class="mb-4 ml-4 leading-relaxed">
    Dengan sukacitanya dimaklumkan bahawa anda ditawarkan
    <strong>(1) SATU</strong> sesi temuduga bagi
    <strong>Permohonan Perolehan Lesen Vesel Dan Peralatan Menangkap Ikan C2/C3/Angkut</strong>.
    Kehadiran anda adalah penting bagi proses penilaian lanjut terhadap permohonan yang telah dibuat.
</p>
<p class="mb-4 ml-4 leading-relaxed">
    Sila ambil perhatian bahawa anda perlu membuat keputusan sama ada untuk menerima atau menolak tawaran sesi temuduga
    ini. Butiran sesi temuduga adalah seperti berikut:
</p>

<div class="ml-5">
    <div class="d-flex align-items-center mb-2">
        <p class="fw-bold mb-0" style="width: 100px;">Tempat</p>
        <span class="fw-bold mx-1" style="width: 10px;">:</span>
        <p class="fw-bold mb-0 flex-grow-1">{{ ucwords(strtolower($interview->location)) }}</p>
    </div>
    <div class="d-flex align-items-center mb-2">
        <p class="fw-bold mb-0" style="width: 100px;">Tarikh</p>
        <span class="fw-bold mx-1" style="width: 10px;">:</span>
        <p class="fw-bold mb-0 flex-grow-1">{{ $interview->date->format('d-m-Y') }}</p>
    </div>
    <div class="d-flex align-items-center mb-2">
        <p class="fw-bold mb-0" style="width: 100px;">Masa</p>
        <span class="fw-bold mx-1" style="width: 10px;">:</span>
        <p class="fw-bold mb-0 flex-grow-1">{{ $interview->date->format('h:i A') }}</p>
    </div>
</div>

<p class="mb-2 text-sm leading-relaxed">
    Untuk butiran dan maklumat lanjut, sila muat turun surat tawaran temuduga melalui
    pautan di bawah:
</p>
@if ($interview->interview_letter)
    <a href="{{ url('/storage/' . ltrim($interview->interview_letter, '/')) }}"
        class="inline-flex items-center text-blue-600 text-sm font-medium mb-6 hover:underline" target="_blank"
        download>
        <i class="fas fa-download mr-1"></i> Muat turun surat tawaran temuduga
    </a>
@endif

<h6 class="section-title mt-5"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Pengesahan Tawaran Temuduga
</h6>
<div class="mb-3">
    <label class="form-label d-block fw-bold">
        Sila pilih salah satu pilihan di bawah berdasarkan tawaran sesi temuduga pada tarikh yang telah ditetapkan
    </label>
    <div>
        <div class="form-check d-flex align-items-center mb-2">
            <input class="form-check-input" type="radio" name="is_accept" id="is_accept_true" value="1"
                {{ $interview->is_accept == 1 ? 'checked' : 'disabled' }}>
            <label class="form-check-label mb-0 ms-1" for="is_accept_true">
                Saya menerima dan bersetuju untuk menghadiri sesi temuduga pada tarikh yang telah ditetapkan
            </label>
        </div>
        <div class="form-check d-flex align-items-center">
            <input class="form-check-input" type="radio" name="is_accept" id="is_accept_false" value="0"
                {{ $interview->is_accept == 0 ? 'checked' : 'disabled' }}>
            <label class="form-check-label mb-0 ms-1" for="is_accept_false">
                Saya menolak tawaran ini
            </label>
        </div>
    </div>

    @if ($interview->is_accept == 0)
        <div id="reason-container" class="mt-3">
            <label for="reason" class="form-label fw-bold">Sila nyatakan sebab penolakan anda</label>
            <textarea id="reason" name="reason" class="form-control" rows="5" readonly>{{ $interview->reason }}</textarea>
        </div>
    @endif
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const acceptTrue = document.getElementById("is_accept_true");
        const acceptFalse = document.getElementById("is_accept_false");
        const reasonContainer = document.getElementById("reason-container");

        function toggleReasonField() {
            if (acceptFalse.checked) {
                reasonContainer.style.display = "block";
            } else {
                reasonContainer.style.display = "none";
            }
        }

        acceptTrue.addEventListener("change", toggleReasonField);
        acceptFalse.addEventListener("change", toggleReasonField);
    });
</script>
