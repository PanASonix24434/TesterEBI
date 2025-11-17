<h6 class="fw-bold fs-6 text-primary border-bottom border-2 pb-1 mb-3" style="border-color: #1070d5;">
    Keputusan Mesyuarat JK-JPPLDT
</h6>
<div class="mb-3">
    <label class="form-label">Keputusan Mesyuarat JK-JPPLDT :</label>
    <div>
        @if (!empty($interview?->meeting_result))
            <div class="d-flex align-items-center mb-2" style="max-width: 40%;">
                <input type="text" class="form-control me-2" value="{{ basename($interview->meeting_result) }}" readonly
                    style="background-color: #e9ecef;">
                <a href="{{ asset('/storage/'.$interview->meeting_result) }}" target="_blank"
                    class="btn btn-outline-primary btn-sm" title="Lihat / Muat Turun">
                    <i class="fas fa-search"></i>
                </a>
            </div>
        @else
            <input type="file" id="meeting_result" name="meeting_result" class="form-control mb-2"
                accept=".pdf,.jpg,.jpeg,.png" style="max-width: 40%;">
        @endif
    </div>
    <div class="invalid-feedback"></div>
</div>
@if (!empty($vessels) && count($vessels) > 0)
    @foreach ($vessels as $index => $vessel)
        <table class="table table-bordered mb-4">
            <thead>
                <tr>
                    <th>Bil</th>
                    <th>Jenis Perolehan</th>
                    <th>Pangkalan</th>
                    <th>Peralatan</th>
                    <th>Keputusan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $vessel['acquisition_type'] ?? '-' }}</td>
                    <td>{{ $vessel['location'] ?? '-' }}</td>
                    <td>{{ $vessel['request_equipment_group'] ?? '-' }}</td>
                    <td>
                        @php
                            $isReviewed = isset($vessel['is_passed']);
                            $isPassed = $vessel['is_passed'] ?? null;
                            $remarks = $vessel['remarks'] ?? '';
                        @endphp

                        <div class="form-check">
                            <input class="form-check-input decision-radio" type="radio"
                                name="is_passed_{{ $vessel['id'] }}" id="pass_{{ $vessel['id'] }}" value="1"
                                data-vessel-id="{{ $vessel['id'] }}" {{ $isPassed == 1 ? 'checked' : '' }}
                                {{ $isReviewed && $isPassed != 1 ? 'disabled' : '' }}>
                            <label class="form-check-label" for="pass_{{ $vessel['id'] }}">Diluluskan</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input decision-radio" type="radio"
                                name="is_passed_{{ $vessel['id'] }}" id="fail_{{ $vessel['id'] }}" value="0"
                                data-vessel-id="{{ $vessel['id'] }}" {{ $isPassed == 0 ? 'checked' : '' }}
                                {{ $isReviewed && $isPassed != 0 ? 'disabled' : '' }}>
                            <label class="form-check-label" for="fail_{{ $vessel['id'] }}">Tidak Diluluskan</label>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    @endforeach
@else
    <p>Tiada data kapal untuk dipaparkan.</p>
@endif
<div class="mb-3">
    <label class="form-label">Ulasan</label>
    <textarea class="form-control" rows="5"
        placeholder="Sila tulis ulasan anda di sini..." {{ !empty($interview->remarks) ? 'readonly' : '' }} required>{{ $interview->remarks ?? '' }}</textarea>
    <div class="invalid-feedback"></div>
</div>
<h6 class="fw-bold fs-6 text-primary border-bottom border-2 pb-1 mb-3" style="border-color: #1070d5;">
    Semakan Keputusan Mesyuarat
</h6>
<div class="mb-3">
    <label class="form-label"><strong>Setelah menyemak maklumat dan butiran diatas, keputusan mesyuarat JK-JPPLDT :</strong></label>
    <div class="form-check">
        <input class="form-check-input decision-radio" type="radio" name="check_is_passed" id="check_is_passed_1"
            value="1" data-vessel-id="check_is_passed" {{ $interview->check_is_passed === 1 ? 'checked' : '' }}
            {{ !is_null($interview->check_is_passed) && $interview->check_is_passed !== 1 ? 'disabled' : '' }}>
        <label class="form-check-label" for="check_is_passed_1">Lengkap</label>
    </div>

    <div class="form-check">
        <input class="form-check-input decision-radio" type="radio" name="check_is_passed" id="check_is_passed_0"
            value="0" data-vessel-id="check_is_passed" {{ $interview->check_is_passed === 0 ? 'checked' : '' }}
            {{ !is_null($interview->check_is_passed) && $interview->check_is_passed !== 0 ? 'disabled' : '' }}>
        <label class="form-check-label" for="check_is_passed_0">Tidak Lengkap</label>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Ulasan</label>
    <textarea class="form-control" id="check_remarks" name="check_remarks" rows="5"
        placeholder="Sila tulis ulasan anda di sini..." {{ !empty($interview->check_remarks) ? 'readonly' : '' }} required>{{ $interview->check_remarks ?? '' }}</textarea>
    <div class="invalid-feedback"></div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const decisionRadios = document.querySelectorAll('.decision-radio');

        decisionRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const vesselId = this.getAttribute('data-vessel-id');
                const ulasanContainer = document.getElementById(`ulasan_${vesselId}`);

                if (this.value === 'false' && this.checked) {
                    ulasanContainer.style.display = 'block';
                } else if (this.value === 'true' && this.checked) {
                    ulasanContainer.style.display = 'none';
                    ulasanContainer.querySelector('textarea').value = '';
                }
            });

            if (radio.checked) {
                radio.dispatchEvent(new Event('change'));
            }
        });
    });
</script>
