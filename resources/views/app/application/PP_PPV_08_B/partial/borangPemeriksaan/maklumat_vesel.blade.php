<div class="mb-3">
    <h5 class="mb-0">Ukuran Vesel</h5>
    <small class="text-muted">Sila masukkan ukuran vesel di bawah.</small>
    <hr>

    <table class="table-bordered muted mb-0 mt-3 table align-middle">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">Panjang (m)</td>
                <td>
                    <input class="form-control js-auto-shift-decimal" type="number" step="0.01" name="udv_length" placeholder="Panjang" value="{{ old('udv_length', optional($report)->udv_length) }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Lebar (m)</td>
                <td>
                    <input class="form-control js-auto-shift-decimal" type="number" step="0.01" name="udv_width" placeholder="Lebar" value="{{ old('udv_width', optional($report)->udv_width) }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Dalam (m)</td>
                <td>
                    <input class="form-control js-auto-shift-decimal" type="number" step="0.01" name="udv_depth" placeholder="Dalam" value="{{ old('udv_depth', optional($report)->udv_depth) }}">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Tanan (GRT)</td>
                <td>
                    <input class="form-control" type="text" name="udv_tonnage" placeholder="Tanan" value="{{ old('udv_tonnage', optional($report)->udv_tonnage) }}" readonly>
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
                <td><input class="form-control js-auto-shift-decimal" type="number" step="0.01" name="ugv_a" placeholder="Ukuran A" value="{{ old('ugv_a', optional($report)->ugv_a) }}"></td>
            </tr>
            <tr>
                <td class="table-primary">B (m)</td>
                <td><input class="form-control js-auto-shift-decimal" type="number" step="0.01" name="ugv_b" placeholder="Ukuran B" value="{{ old('ugv_b', optional($report)->ugv_b) }}"></td>
            </tr>
            <tr>
                <td class="table-primary">C (m)</td>
                <td><input class="form-control js-auto-shift-decimal" type="number" step="0.01" name="ugv_c" placeholder="Ukuran C" value="{{ old('ugv_c', optional($report)->ugv_c) }}"></td>
            </tr>
            <tr>
                <td class="table-primary">D (m)</td>
                <td><input class="form-control js-auto-shift-decimal" type="number" step="0.01" name="ugv_d" placeholder="Ukuran D" value="{{ old('ugv_d', optional($report)->ugv_d) }}"></td>
            </tr>
            <tr>
                <td class="table-primary">E (m)</td>
                <td><input class="form-control js-auto-shift-decimal" type="number" step="0.01" name="ugv_e" placeholder="Ukuran E" value="{{ old('ugv_e', optional($report)->ugv_e) }}"></td>
            </tr>
            <tr>
                <td class="table-primary">F (m)</td>
                <td><input class="form-control js-auto-shift-decimal" type="number" step="0.01" name="ugv_f" placeholder="Ukuran F" value="{{ old('ugv_f', optional($report)->ugv_f) }}"></td>
            </tr>
        </tbody>
    </table>
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const DECIMAL_PLACES = 2;
                const shiftInputs = document.querySelectorAll('.js-auto-shift-decimal');
                const lengthInput = document.querySelector('[name="udv_length"]');
                const widthInput = document.querySelector('[name="udv_width"]');
                const depthInput = document.querySelector('[name="udv_depth"]');
                const tonnageInput = document.querySelector('[name="udv_tonnage"]');
                const GRT_FACTOR = 0.8 / 2.83;

                const formatDigits = (digits) => {
                    const padded = digits.padStart(DECIMAL_PLACES + 1, '0');
                    const integerPart = padded.slice(0, padded.length - DECIMAL_PLACES);
                    const decimalPart = padded.slice(-DECIMAL_PLACES);
                    const sanitizedInteger = integerPart.replace(/^0+/, '') || '0';
                    return `${sanitizedInteger}.${decimalPart}`;
                };

                const reformatInput = (input) => {
                    const digits = (input.value || '').toString().replace(/\D/g, '');
                    if (!digits) {
                        input.value = '';
                        return;
                    }
                    input.value = formatDigits(digits);
                };

                const updateTonnage = () => {
                    if (!tonnageInput) {
                        return;
                    }

                    const length = parseFloat(lengthInput?.value ?? '');
                    const width = parseFloat(widthInput?.value ?? '');
                    const depth = parseFloat(depthInput?.value ?? '');

                    const hasValues = [length, width, depth].every((value) => !Number.isNaN(value));

                    if (!hasValues) {
                        tonnageInput.value = '';
                        return;
                    }

                    const grt = length * width * depth * GRT_FACTOR;
                    tonnageInput.value = Number.isFinite(grt) ? grt.toFixed(2) : '';
                };

                shiftInputs.forEach((input) => {
                    reformatInput(input);

                    input.addEventListener('input', (event) => {
                        const insertedIsDigit = event.data ? /\d/.test(event.data) : false;
                        if (event.inputType === 'insertText' && !insertedIsDigit) {
                            reformatInput(input);
                            return;
                        }
                        reformatInput(input);
                        updateTonnage();
                    });
                });

                updateTonnage();

                [lengthInput, widthInput, depthInput].forEach((input) => {
                    input?.addEventListener('input', updateTonnage);
                    input?.addEventListener('change', updateTonnage);
                });
            });
        </script>
    @endpush
@endonce

<div class="mb-3">
    <h5 class="mb-0">Gambar Vesel</h5>
    <small class="text-muted">Sila muat naik gambar vesel mengikut sudut yang ditetapkan.</small>
    <hr>

    @php
        $vesselFiles = [
            'vessel_picture_right_path' => 'Gambar Sisi Kanan',
            'vessel_picture_left_path' => 'Gambar Sisi Kiri',
            'vessel_picture_front_path' => 'Gambar Hadapan',
            'vessel_picture_back_path' => 'Gambar Belakang',
            'vessel_picture_overall_path' => 'Gambar Keseluruhan',
        ];
    @endphp

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            @foreach ($vesselFiles as $field => $label)
                @php
                    $existingPath = optional($report)->{$field};
                    $isRequired = $field === 'vessel_picture_left_path' && ! $existingPath;
                @endphp
                <tr>
                    <td class="col-md-4 table-primary">
                        {{ $label }}
                        @if ($field === 'vessel_picture_left_path')
                            <span class="text-danger">*</span>
                        @endif
                    </td>
                    <td>
                        <input type="file" class="form-control" name="{{ $field }}" accept=".jpg,.jpeg,.png,.pdf" @if($isRequired) required @endif>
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
