@php
    $inspectionReportTwo = $reportTwo ?? null;
@endphp

<div class="mb-3">
    <h5 class="mb-0">Ukuran Dimensi Vesel (UDV)</h5>
    <small class="text-muted">Sila masukkan ukuran vesel di bawah.</small>
    <hr>

    <table class="table-bordered muted mb-0 mt-3 table align-middle">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">Panjang (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="udv_length_two"
                        id="udv_length_two"
                        placeholder="Panjang"
                        data-shift-decimal="true"
                        value="{{ old('udv_length_two', optional($inspectionReportTwo)->udv_length_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Lebar (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="udv_width_two"
                        id="udv_width_two"
                        placeholder="Lebar"
                        data-shift-decimal="true"
                        value="{{ old('udv_width_two', optional($inspectionReportTwo)->udv_width_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Dalam (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="udv_depth_two"
                        id="udv_depth_two"
                        placeholder="Dalam"
                        data-shift-decimal="true"
                        value="{{ old('udv_depth_two', optional($inspectionReportTwo)->udv_depth_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Muatan (GRT)</td>
                <td>
                    <input
                        class="form-control"
                        type="text"
                        name="udv_tonnage_two"
                        id="udv_tonnage_two"
                        placeholder="Tanan"
                        readonly
                        value="{{ old('udv_tonnage_two', optional($inspectionReportTwo)->udv_tonnage_two) }}"
                    >
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-3">
    <h5 class="mb-0">Ukuran Geometri Vesel (UGV)</h5>
    <small class="text-muted">Sila masukkan ukuran geometri vesel di bawah.</small>
    <hr>

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">A (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="ugv_a_two"
                        id="ugv_a_two"
                        placeholder="Ukuran A"
                        data-shift-decimal="true"
                        value="{{ old('ugv_a_two', optional($inspectionReportTwo)->ugv_a_two) }}"
                    >
                </td>            </tr>
            <tr>
                <td class="table-primary">B (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="ugv_b_two"
                        id="ugv_b_two"
                        placeholder="Ukuran B"
                        data-shift-decimal="true"
                        value="{{ old('ugv_b_two', optional($inspectionReportTwo)->ugv_b_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">C (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="ugv_c_two"
                        id="ugv_c_two"
                        placeholder="Ukuran C"
                        data-shift-decimal="true"
                        value="{{ old('ugv_c_two', optional($inspectionReportTwo)->ugv_c_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">D (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="ugv_d_two"
                        id="ugv_d_two"
                        placeholder="Ukuran D"
                        data-shift-decimal="true"
                        value="{{ old('ugv_d_two', optional($inspectionReportTwo)->ugv_d_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">E (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="ugv_e_two"
                        id="ugv_e_two"
                        placeholder="Ukuran E"
                        data-shift-decimal="true"
                        value="{{ old('ugv_e_two', optional($inspectionReportTwo)->ugv_e_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">F (m)</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="ugv_f_two"
                        id="ugv_f_two"
                        placeholder="Ukuran F"
                        data-shift-decimal="true"
                        value="{{ old('ugv_f_two', optional($inspectionReportTwo)->ugv_f_two) }}"
                    >
                </td>
            </tr>
        </tbody>
    </table>
</div>

@push('scripts')
    <script>
        (function () {
            function initUDVForm() {
                const decimalInputs = document.querySelectorAll('[data-shift-decimal="true"]');
                const tonnageInput = document.getElementById('udv_tonnage_two');
                const lengthInput = document.getElementById('udv_length_two');
                const widthInput = document.getElementById('udv_width_two');
                const depthInput = document.getElementById('udv_depth_two');

                function formatWithShift(value) {
                    const digits = value.replace(/\D/g, '');
                    if (!digits) {
                        return '';
                    }

                    const numeric = (parseInt(digits, 10) / 100).toFixed(2);
                    return numeric;
                }

                function placeCursorAtEnd(element) {
                    if (typeof element.setSelectionRange !== 'function') {
                        return;
                    }

                    const length = element.value.length;
                    element.setSelectionRange(length, length);
                }

                function handleDecimalInput(event) {
                    const { target } = event;
                    const formatted = formatWithShift(target.value);

                    if (formatted === '') {
                        target.value = '';
                    } else {
                        target.value = formatted;
                        placeCursorAtEnd(target);
                    }

                    updateGRT();
                }

                function updateGRT() {
                    if (!tonnageInput) {
                        return;
                    }

                    const length = parseFloat(lengthInput?.value);
                    const width = parseFloat(widthInput?.value);
                    const depth = parseFloat(depthInput?.value);

                    if (Number.isFinite(length) && Number.isFinite(width) && Number.isFinite(depth)) {
                        const grt = (length * width * depth * 0.8) / 2.83;
                        tonnageInput.value = grt ? grt.toFixed(2) : '';
                    } else {
                        tonnageInput.value = '';
                    }
                }

                decimalInputs.forEach((input) => {
                    input.addEventListener('input', handleDecimalInput);
                });

                updateGRT();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initUDVForm, { once: true });
            } else {
                initUDVForm();
            }
        })();
    </script>
@endpush

<div class="mb-3">
    <h5 class="mb-0">Gambar Vesel</h5>
    <small class="text-muted">Sila muat naik gambar vesel mengikut sudut yang ditetapkan.</small>
    <hr>
    @php
        $vesselFilesTwo = [
            'vessel_picture_overall_path_two' => 'Gambar Keseluruhan',
            'vessel_picture_left_path_two' => 'Gambar Sisi Kiri',
            'vessel_picture_right_path_two' => 'Gambar Sisi Kanan',
            'vessel_picture_front_path_two' => 'Gambar Hadapan',
            'vessel_picture_back_path_two' => 'Gambar Belakang',
        ];
    @endphp

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            @foreach ($vesselFilesTwo as $field => $label)
                @php
                    $existingPath = optional($inspectionReportTwo)->{$field};
                    $isRequired = in_array($field, ['vessel_picture_overall_path_two', 'vessel_picture_left_path_two']) && ! $existingPath;
                @endphp
                <tr>
                    <td class="col-md-4 table-primary">
                        {{ $label }}
                        @if (in_array($field, ['vessel_picture_overall_path_two', 'vessel_picture_left_path_two']))
                            <span class="text-danger">*</span>
                        @endif
                    </td>
                    <td>
                        <input
                            type="file"
                            class="form-control"
                            name="{{ $field }}"
                            id="{{ $field }}"
                            accept=".jpg,.jpeg,.png,.pdf"
                            @if ($isRequired) required @endif
                        >
                        <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                        @if ($existingPath)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $existingPath) }}" target="_blank">Lihat fail yang dimuat naik</a>
                            </div>
                        @endif
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
</div>
