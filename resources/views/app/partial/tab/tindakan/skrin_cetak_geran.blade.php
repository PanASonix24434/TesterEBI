{{-- 
    Partial: Cetak Geran
    Props: 
    - $wrapId (unique ID for this section)
    - $grantNo (Grant number to display)
    - $application (Application model instance)
--}}
<div id="{{ $wrapId }}" class="mb-4 p-3 border rounded" style="background-color: #f8f9fa;">
    <h6 class="fw-bold mb-3">
        <i class="fas fa-certificate text-success me-2"></i> Cetak Geran
    </h6>

    <div class="mb-3 rounded border p-2 bg-white">
        <table class="table-borderless mb-0 table">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">No. Geran</td>
                    <td><strong>{{ $grantNo }}</strong></td>
                </tr>
                <tr>
                    <td class="table-primary">Nama Pemilik</td>
                    <td>{{ $application->applicant->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="table-primary">No. Vesel</td>
                    <td>{{ $application->generated_vessel_no ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Siri Kertas Geran <span class="text-danger">*</span></label>
            <input type="text" class="form-control siri-input" data-section="{{ $wrapId }}" placeholder="Contoh: GRN-2025-001" disabled>
            <small class="text-muted">Masukkan siri kertas sebelum mencetak</small>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="button" class="btn btn-success cetak-btn" data-section="{{ $wrapId }}" data-type="geran" disabled>
            <i class="fas fa-print me-1"></i> Cetak Geran
        </button>
    </div>

    {{-- Status Cetakan (shown after print) --}}
    <div class="status-cetakan mt-3 d-none" data-section="{{ $wrapId }}">
        <hr>
        <h6 class="fw-bold">Status Cetakan</h6>
        <div class="d-flex gap-4 mb-3">
            <div class="form-check">
                <input class="form-check-input status-radio" type="radio" name="status_{{ $wrapId }}" id="lulus_{{ $wrapId }}" value="lulus" data-section="{{ $wrapId }}">
                <label class="form-check-label" for="lulus_{{ $wrapId }}">Lulus</label>
            </div>
            <div class="form-check">
                <input class="form-check-input status-radio" type="radio" name="status_{{ $wrapId }}" id="rosak_{{ $wrapId }}" value="rosak" data-section="{{ $wrapId }}">
                <label class="form-check-label" for="rosak_{{ $wrapId }}">Rosak</label>
            </div>
        </div>

        {{-- Sebab Rosak (shown if rosak selected) --}}
        <div class="sebab-rosak d-none" data-section="{{ $wrapId }}">
            <label class="form-label fw-bold">Sebab Rosak</label>
            <textarea class="form-control sebab-input" data-section="{{ $wrapId }}" rows="2" placeholder="Nyatakan sebab cetakan rosak"></textarea>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapId = '{{ $wrapId }}';
    const section = document.getElementById(wrapId);
    
    // Cetak button handler
    const cetakBtn = section.querySelector('.cetak-btn');
    const siriInput = section.querySelector('.siri-input');
    
    cetakBtn.addEventListener('click', function() {
        const siri = siriInput.value.trim();
        
        if (!siri) {
            alert('Sila masukkan Siri Kertas Geran terlebih dahulu.');
            siriInput.focus();
            return;
        }
        
        // Open print window
        const printUrl = '{{ route("sampan-application.kdp.card_print.print_card", ["id" => $application->id]) }}?type=geran&siri=' + encodeURIComponent(siri);
        window.open(printUrl, '_blank');
        
        // Show status section
        section.querySelector('.status-cetakan').classList.remove('d-none');
    });
    
    // Status radio handlers
    section.querySelectorAll('.status-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const sebabSection = section.querySelector('.sebab-rosak');
            
            if (this.value === 'rosak') {
                sebabSection.classList.remove('d-none');
            } else {
                sebabSection.classList.add('d-none');
                // Clear lulus - record success
                console.log('Geran printed successfully with siri: ' + siriInput.value);
            }
        });
    });
});
</script>

