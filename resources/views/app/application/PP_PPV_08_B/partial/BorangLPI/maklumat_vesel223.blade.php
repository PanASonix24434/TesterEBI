@php
    /** @var \App\Models\PP_PPV_04_B\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn (string $field) => old($field, optional($inspectionLpi)->{$field});
@endphp

<!-- Maklumat Vesel -->
<section id="maklumat-vesel" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Vesel</h5>
    <small class="text-muted">Butiran vesel pemohon (nama, no. pendaftaran, dll.)</small>
    <hr class="mb-0 mt-2">
</section>

<!-- Paku Penanda Lebar -->
<h10>1. Paku Penanda Lebar</h10>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Paku Penanda Lebar</td>
            <td>
                <select id="width_marker_nail" name="width_marker_nail" class="form-select" required>
                    <option value="">Silih Pilih</option>
                    <option value="1" @selected((string) $getValue('width_marker_nail') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('width_marker_nail') === '0')>Tiada</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="table-primary">
                <textarea id="width_marker_nail_comment" name="width_marker_nail_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('width_marker_nail_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Rumah Kemudi -->
<div class="mt-8">
    <h10>2. Rumah Kemudi</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Dicat dengan betul <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_paint_true" name="pilot_house_paint_true" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('pilot_house_paint_true') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('pilot_house_paint_true') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Dicat dengan terang <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_paint_bright" name="pilot_house_paint_bright" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('pilot_house_paint_bright') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('pilot_house_paint_bright') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Kod Zon <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_has_zone_code" name="pilot_house_has_zone_code" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('pilot_house_has_zone_code') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('pilot_house_has_zone_code') === '0')>Tiada</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Huruf Kod Zon <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="pilot_house_alphabet" name="pilot_house_alphabet" class="form-control" placeholder="Huruf Kod Zon" value="{{ $getValue('pilot_house_alphabet') }}">
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Di atas bumbung <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_on_roof" name="pilot_house_on_roof" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('pilot_house_on_roof') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('pilot_house_on_roof') === '0')>Tiada</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="table-primary">
                <textarea id="pilot_house_comment" name="pilot_house_comment" class="form-control" placeholder="Ulasan...">{{ $getValue('pilot_house_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Tanda Penukul Besi -->
<div class="mt-8">
    <h10>3. Tanda Penukul Besi</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Tanda di Bahagian Haluan <span class="text-danger">*</span></td>
            <td>
                <select id="iron_hammer_marker" name="iron_hammer_marker" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('iron_hammer_marker') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('iron_hammer_marker') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Huruf Kod Tanda <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="iron_hammer_alphabet" name="iron_hammer_alphabet" class="form-control" placeholder="Huruf Kod Tanda" value="{{ $getValue('iron_hammer_alphabet') }}">
            </td>
        </tr>
        <tr>
            <td colspan="2" class="table-primary">
                <textarea id="iron_hammer_comment" name="iron_hammer_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('iron_hammer_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- No. Pendaftaran Vesel -->
<div class="mt-8">
    <h10>4. No. Pendaftaran Vesel</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Ditebuk <span class="text-danger">*</span></td>
            <td>
                <select class="form-select" name="registration_number_is_punch" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('registration_number_is_punch') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('registration_number_is_punch') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Dicat Dengan Terang <span class="text-danger">*</span></td>
            <td>
                <select class="form-select" name="registration_number_is_paint" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('registration_number_is_paint') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('registration_number_is_paint') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="table-primary">
                <textarea name="registration_number_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('registration_number_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<div class="mt-8">
    <h10>5. Tinplate</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Tinplate <span class="text-danger">*</span></td>
            <td>
                <select id="tinplate" name="tinplate" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('tinplate') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('tinplate') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">No. Tinplate <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="tinplate_no" name="tinplate_no" class="form-control" placeholder="Nombor Tinplate" value="{{ $getValue('tinplate_no') }}">
            </td>
        </tr>
    </tbody>
</table>

<!-- Quick Response (QR) Code -->
<div class="mt-8">
    <h10>6. Quick Response(QR) Code</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Dipasang</td>
            <td>
                <select class="form-select" name="has_qr_code" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('has_qr_code') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('has_qr_code') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Imbasan</td>
            <td>
                <select class="form-select" name="qr_code_is_working" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('qr_code_is_working') === '1')>Berfungsi</option>
                    <option value="0" @selected((string) $getValue('qr_code_is_working') === '0')>Tidak Berfungsi</option>
                </select>
            </td>
        </tr>
        @php
            $qrPicturePath = optional($inspectionLpi)->qr_picture_path;
            $qrPictureRequired = empty($qrPicturePath);
        @endphp
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar QR<span class="text-danger">*</span></td>
            <td>
                <input type="file" name="qr_picture_path" class="form-control" @if($qrPictureRequired) required @endif>
                @if ($qrPicturePath)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $qrPicturePath) }}" target="_blank">Lihat fail yang dimuat naik</a>
                    </div>
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" class="table-primary">
                <textarea name="qr_picture_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('qr_picture_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Untuk vesel pukat tunda berlesen sahaja -->
<div class="mt-8">
    <h10>7. (Untuk vesel pukat tunda berlesen sahaja)</h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Jalur Putih di rumah kemudi</td>
            <td>
                <select class="form-select" name="has_white_stripes" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('has_white_stripes') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('has_white_stripes') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Dicat Dengan Terang</td>
            <td>
                <select class="form-select" name="white_stripes_is_bright" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('white_stripes_is_bright') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('white_stripes_is_bright') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Bilangan <em>Net Drum</em></td>
            <td>
                <input type="number" name="net_drum_quantity" class="form-control" placeholder="Bilangan Net Drum" value="{{ $getValue('net_drum_quantity') }}">
            </td>
        </tr>
        <tr>
            <td colspan="2" class="table-primary">
                <textarea name="pukat_tunda_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('pukat_tunda_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Ukuran Dimensi Vesel (UDV) -->
<div class="mt-8">
    <h10>8. Ukuran Dimensi Vesel (UDV)</h10>
</div>
<table class="table-borderless border mt-3 table">
    <thead class="table-primary">
        <tr>
            <td style="width: 23%;">Saiz</td>
            <td>Semasa Diperiksa</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="table-primary"> Panjang (m)<span class="text-danger">*</span></td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="length_udv" placeholder="Panjang (m)" value="{{ $getValue('length_udv') }}" data-implied-decimal="2"></td>
        </tr>
        <tr>
            <td class="table-primary"> Lebar (m)<span class="text-danger">*</span> </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="width_udv" placeholder="Lebar (m)" value="{{ $getValue('width_udv') }}" data-implied-decimal="2"></td>
        </tr>
        <tr>
            <td class="table-primary"> Dalam (m)<span class="text-danger">*</span> </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="depth_udv" placeholder="Dalam (m)" value="{{ $getValue('depth_udv') }}" data-implied-decimal="2"></td>
        </tr>
        <tr>
            <td class="table-primary"> Muatan (GRT)<span class="text-danger">*</span> </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="grt_total" id="grt_total" placeholder="Muatan (GRT)" value="{{ $getValue('grt_total') }}" readonly></td>
        </tr>
        <tr>
            <td class="table-primary"> Muatan (GT) <br> <small class="text-muted">Sila rujuk GA (General Arrangement)</small><span class="text-danger">*</span> </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="gt_total" placeholder="Muatan (GT)" value="{{ $getValue('gt_total') }}" data-implied-decimal="2"></td>
        </tr>
    </tbody>
</table>

<!-- Ukuran Geometri Vesel (UGV) -->
<div class="mt-8">
    <h10>9. Ukuran Geometri Vesel (UGV)</h10>
</div>
<table class="table-borderless border mt-3 table">
    <thead class="table-primary">
        <tr>
            <td style="width: 23%;" class="table-primary">Saiz</td>
            <td class="table-primary">Semasa Diperiksa</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="table-primary"> A </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="ugv_a" placeholder="Ukuran A" value="{{ $getValue('ugv_a') }}" data-implied-decimal="2"></td>
        </tr>
        <tr>
            <td class="table-primary"> B </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="ugv_b" placeholder="Ukuran B" value="{{ $getValue('ugv_b') }}" data-implied-decimal="2"></td>
        </tr>
        <tr>
            <td class="table-primary"> C </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="ugv_c" placeholder="Ukuran C" value="{{ $getValue('ugv_c') }}" data-implied-decimal="2"></td>
        </tr>
        <tr>
            <td class="table-primary"> D </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="ugv_d" placeholder="Ukuran D" value="{{ $getValue('ugv_d') }}" data-implied-decimal="2"></td>
        </tr>
        <tr>
            <td class="table-primary"> E </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="ugv_e" placeholder="Ukuran E" value="{{ $getValue('ugv_e') }}" data-implied-decimal="2"></td>
        </tr>
        <tr>
            <td class="table-primary"> F </td>
            <td><input type="number" step="0.01" min="0" class="form-control" name="ugv_f" placeholder="Ukuran F" value="{{ $getValue('ugv_f') }}" data-implied-decimal="2"></td>
        </tr>
    </tbody>
</table>

<!-- Gambar Vesel -->
<div class="mt-8">
    <h10>10. Gambar Vesel</h10>
</div>
@php
    $vesselPictures = [
        'tinplate_path' => ['label' => 'Gambar Tinplate', 'required' => true],
        'vessel_picture_left_path' => ['label' => 'Gambar Sisi Kiri', 'required' => true],
        'vessel_picture_right_path' => ['label' => 'Gambar Sisi Kanan', 'required' => false],
        'vessel_picture_front_path' => ['label' => 'Gambar Hadapan', 'required' => false],
        'vessel_picture_back_path' => ['label' => 'Gambar Belakang', 'required' => false],
        'vessel_picture_overall_path' => ['label' => 'Gambar Keseluruhan', 'required' => true],
    ];
@endphp
<table class="table-borderless border mt-3 table">
    <tbody>
        @foreach ($vesselPictures as $field => $config)
            @php
                $path = optional($inspectionLpi)->{$field};
                $requireUpload = $config['required'] && empty($path);
            @endphp
            <tr>
                <td style="width: 23%;" class="table-primary">
                    {{ $config['label'] }}
                    @if ($config['required'])
                        <span class="text-danger">*</span>
                    @endif
                </td>
                <td>
                    <input type="file" name="{{ $field }}" class="form-control" @if($requireUpload) required @endif>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                    @if ($path)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $path) }}" target="_blank">Lihat fail yang dimuat naik</a>
                        </div>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lengthInput = document.querySelector('input[name="length_udv"]');
        const widthInput = document.querySelector('input[name="width_udv"]');
        const depthInput = document.querySelector('input[name="depth_udv"]');
        const grtInput = document.querySelector('input[name="grt_total"]');
        const impliedDecimalInputs = document.querySelectorAll('[data-implied-decimal]');

        function calculateGRT() {
            const length = parseFloat(lengthInput.value) || 0;
            const width = parseFloat(widthInput.value) || 0;
            const depth = parseFloat(depthInput.value) || 0;
            const volume = length * width * depth * 0.8;
            const grt = volume / 2.83;
            grtInput.value = grt ? grt.toFixed(2) : '';
        }

        if (lengthInput && widthInput && depthInput && grtInput) {
            lengthInput.addEventListener('input', calculateGRT);
            widthInput.addEventListener('input', calculateGRT);
            depthInput.addEventListener('input', calculateGRT);
        }

        const applyImpliedDecimalInput = (input) => {
            const decimalPlaces = Number.parseInt(input.dataset.impliedDecimal ?? '2', 10);

            if (!Number.isFinite(decimalPlaces) || decimalPlaces < 0) {
                return;
            }

            const normaliseDigits = (value) => value.replace(/\D/g, '');

            const setValueFromDigits = (rawDigits) => {
                const digits = normaliseDigits(rawDigits);

                if (!digits) {
                    input.value = '';
                    input.dataset.impliedDecimalDigits = '';
                    return;
                }

                if (decimalPlaces === 0) {
                    const normalised = digits.replace(/^0+(?=\d)/, '') || '0';
                    input.value = normalised;
                    input.dataset.impliedDecimalDigits = normalised;
                    return;
                }

                const paddedDigits = digits.padStart(decimalPlaces + 1, '0');
                const integerPart = paddedDigits.slice(0, -decimalPlaces);
                const fractionPart = paddedDigits.slice(-decimalPlaces);
                const normalisedInteger = integerPart.replace(/^0+(?=\d)/, '') || '0';

                input.value = `${normalisedInteger}.${fractionPart}`;
                input.dataset.impliedDecimalDigits = digits.replace(/^0+(?=\d)/, '') || '0';
            };

            const initialiseFromCurrentValue = () => {
                const rawValue = String(input.value ?? '').trim();

                if (rawValue === '') {
                    return;
                }

                const numericValue = Number.parseFloat(rawValue.replace(/,/g, ''));

                if (!Number.isNaN(numericValue)) {
                    const multiplier = Math.pow(10, decimalPlaces);
                    const digits = Math.round(numericValue * multiplier).toString();
                    setValueFromDigits(digits);
                    return;
                }

                setValueFromDigits(rawValue);
            };

            input.addEventListener('input', (event) => {
                const digits = normaliseDigits(event.target.value);
                setValueFromDigits(digits);
            });

            input.addEventListener('blur', () => {
                if (input.value === '') {
                    return;
                }

                const digits = normaliseDigits(input.value);
                setValueFromDigits(digits);
            });

            initialiseFromCurrentValue();
        };

        if (impliedDecimalInputs.length) {
            impliedDecimalInputs.forEach((input) => applyImpliedDecimalInput(input));
        }
    });
</script>








{{-- @php
    /** @var \App\Models\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn (string $field) => old($field, optional($inspectionLpi)->{$field});
@endphp

<!-- Paku Penanda Lebar -->
<h5>1. Paku Penanda Lebar</h5>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td style="width: 23%;">Paku Penanda Lebar</td>
            <td>
                <select id="width_marker_nail" name="width_marker_nail" class="form-select" required>
                    <option value="">Silih Pilih</option>
                    <option value="1" @selected((string) $getValue('width_marker_nail') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('width_marker_nail') === '0')>Tiada</option>
                </select>
            </td>
        </tr>
    </tbody>
</table>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td>
                <textarea id="width_marker_nail_comment" name="width_marker_nail_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('width_marker_nail_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Rumah Kemudi -->
<div class="mt-8">
    <h5>2. Rumah Kemudi</h5>
</div>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td style="width: 23%;">Dicat dengan betul <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_paint_true" name="pilot_house_paint_true" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('pilot_house_paint_true') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('pilot_house_paint_true') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;">Dicat dengan terang <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_paint_bright" name="pilot_house_paint_bright" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('pilot_house_paint_bright') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('pilot_house_paint_bright') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;">Kod Zon <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_has_zone_code" name="pilot_house_has_zone_code" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('pilot_house_has_zone_code') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('pilot_house_has_zone_code') === '0')>Tiada</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;">Huruf Kod Zon <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="pilot_house_alphabet" name="pilot_house_alphabet" class="form-control" placeholder="Huruf Kod Zon" value="{{ $getValue('pilot_house_alphabet') }}">
            </td>
        </tr>
        <tr>
            <td style="width: 23%;">Di atas bumbung <span class="text-danger">*</span></td>
            <td>
                <select id="pilot_house_on_roof" name="pilot_house_on_roof" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('pilot_house_on_roof') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('pilot_house_on_roof') === '0')>Tiada</option>
                </select>
            </td>
        </tr>
    </tbody>
</table>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td>
                <textarea id="pilot_house_comment" name="pilot_house_comment" class="form-control" placeholder="Ulasan...">{{ $getValue('pilot_house_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Tanda Penukul Besi -->
<div class="mt-8">
    <h5>3. Tanda Penukul Besi</h5>
</div>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td style="width: 23%;">Tanda di Bahagian Laluan <span class="text-danger">*</span></td>
            <td>
                <select id="iron_hammer_marker" name="iron_hammer_marker" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('iron_hammer_marker') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('iron_hammer_marker') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;">Huruf Kod Tanda <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="iron_hammer_alphabet" name="iron_hammer_alphabet" class="form-control" placeholder="Huruf Kod Tanda" value="{{ $getValue('iron_hammer_alphabet') }}">
            </td>
        </tr>
    </tbody>
</table>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td>
                <textarea id="iron_hammer_comment" name="iron_hammer_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('iron_hammer_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- No. Pendaftaran Vesel -->
<div class="mt-8">
    <h5>4. No. Pendaftaran Vesel</h5>
</div>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td style="width: 23%;">Ditebuk <span class="text-danger">*</span></td>
            <td>
                <select class="form-select" name="registration_number_is_punch" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('registration_number_is_punch') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('registration_number_is_punch') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;">Dicat Dengan Terang <span class="text-danger">*</span></td>
            <td>
                <select class="form-select" name="registration_number_is_paint" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('registration_number_is_paint') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('registration_number_is_paint') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
    </tbody>
</table>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td>
                <textarea name="registration_number_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('registration_number_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Quick Response (QR) Code -->
<div class="mt-8">
    <h5>5. Quick Response(QR) Code</h5>
</div>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td style="width: 23%;">Dipasang</td>
            <td>
                <select class="form-select" name="has_qr_code" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('has_qr_code') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('has_qr_code') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;">Imbasan</td>
            <td>
                <select class="form-select" name="qr_code_is_working" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('qr_code_is_working') === '1')>Berfungsi</option>
                    <option value="0" @selected((string) $getValue('qr_code_is_working') === '0')>Tidak Berfungsi</option>
                </select>
            </td>
        </tr>
        @php
            $qrPicturePath = optional($inspectionLpi)->qr_picture_path;
            $qrPictureRequired = empty($qrPicturePath);
        @endphp
        <tr>
            <td style="width: 23%;">Gambar QR<span class="text-danger">*</span></td>
            <td>
                <input type="file" name="qr_picture_path" class="form-control" @if($qrPictureRequired) required @endif>
                @if ($qrPicturePath)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $qrPicturePath) }}" target="_blank">Lihat fail yang dimuat naik</a>
                    </div>
                @endif
            </td>
        </tr>
    </tbody>
</table>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td>
                <textarea name="qr_picture_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('qr_picture_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Untuk vesel pukat tunda berlesen sahaja -->
<div class="mt-8">
    <h5>6. (Untuk vesel pukat tunda berlesen sahaja)</h5>
</div>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td style="width: 23%;">Jalur Putih di rumah kemudi</td>
            <td>
                <select class="form-select" name="has_white_stripes" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('has_white_stripes') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('has_white_stripes') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;">Dicat Dengan Terang</td>
            <td>
                <select class="form-select" name="white_stripes_is_bright" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('white_stripes_is_bright') === '1')>Ya</option>
                    <option value="0" @selected((string) $getValue('white_stripes_is_bright') === '0')>Tidak</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;">Bilangan <em>Net Drum</em></td>
            <td>
                <input type="number" name="net_drum_quantity" class="form-control" placeholder="Bilangan Net Drum" value="{{ $getValue('net_drum_quantity') }}">
            </td>
        </tr>
    </tbody>
</table>
<table class="table table-bordered mt-3">
    <tbody>
        <tr>
            <td>
                <textarea name="pukat_tunda_comment" class="form-control" rows="3" placeholder="Ulasan...">{{ $getValue('pukat_tunda_comment') }}</textarea>
            </td>
        </tr>
    </tbody>
</table>

<!-- Ukuran Dimensi Vesel (UDV) -->
<div class="mt-8">
    <h5>7. Ukuran Dimensi Vesel (UDV)</h5>
</div>
<table class="table table-bordered mt-3">
    <thead class="table-primary">
        <tr>
            <td style="width: 23%;">Saiz</td>
            <td>Semasa Diperiksa</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Panjang (m)<span class="text-danger">*</span></td>
            <td><input type="number" step="0.01" class="form-control" name="length_udv" placeholder="Panjang (m)" value="{{ $getValue('length_udv') }}"></td>
        </tr>
        <tr>
            <td>Lebar (m)<span class="text-danger">*</span></td>
            <td><input type="number" step="0.01" class="form-control" name="width_udv" placeholder="Lebar (m)" value="{{ $getValue('width_udv') }}"></td>
        </tr>
        <tr>
            <td>Dalam (m)<span class="text-danger">*</span></td>
            <td><input type="number" step="0.01" class="form-control" name="depth_udv" placeholder="Dalam (m)" value="{{ $getValue('depth_udv') }}"></td>
        </tr>
        <tr>
            <td>Muatan (GRT)<span class="text-danger">*</span></td>
            <td><input type="number" step="0.01" class="form-control" name="grt_total" id="grt_total" placeholder="Muatan (GRT)" value="{{ $getValue('grt_total') }}" readonly></td>
        </tr>
    </tbody>
</table>

<!-- Ukuran Geometri Vesel (UGV) -->
<div class="mt-8">
    <h5>8. Ukuran Geometri Vesel (UGV)</h5>
</div>
<table class="table table-bordered mt-3">
    <thead class="table-primary">
        <tr>
            <td style="width: 23%;">Saiz</td>
            <td>Semasa Diperiksa</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>A</td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_a" placeholder="Ukuran A" value="{{ $getValue('ugv_a') }}"></td>
        </tr>
        <tr>
            <td>B</td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_b" placeholder="Ukuran B" value="{{ $getValue('ugv_b') }}"></td>
        </tr>
        <tr>
            <td>C</td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_c" placeholder="Ukuran C" value="{{ $getValue('ugv_c') }}"></td>
        </tr>
        <tr>
            <td>D</td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_d" placeholder="Ukuran D" value="{{ $getValue('ugv_d') }}"></td>
        </tr>
        <tr>
            <td>E</td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_e" placeholder="Ukuran E" value="{{ $getValue('ugv_e') }}"></td>
        </tr>
        <tr>
            <td>F</td>
            <td><input type="number" step="0.01" class="form-control" name="ugv_f" placeholder="Ukuran F" value="{{ $getValue('ugv_f') }}"></td>
        </tr>
    </tbody>
</table>

<!-- Gambar Vesel -->
<div class="mt-8">
    <h5>9. Gambar Vesel</h5>
</div>
@php
    $vesselPictures = [
        'vessel_picture_left_path' => ['label' => 'Gambar Sisi Kiri', 'required' => true],
        'vessel_picture_right_path' => ['label' => 'Gambar Sisi Kanan', 'required' => false],
        'vessel_picture_front_path' => ['label' => 'Gambar Hadapan', 'required' => false],
        'vessel_picture_back_path' => ['label' => 'Gambar Belakang', 'required' => false],
        'vessel_picture_overall_path' => ['label' => 'Gambar Keseluruhan', 'required' => true],
    ];
@endphp
<table class="table table-bordered mt-3">
    <tbody>
        @foreach ($vesselPictures as $field => $config)
            @php
                $path = optional($inspectionLpi)->{$field};
                $requireUpload = $config['required'] && empty($path);
            @endphp
            <tr>
                <td style="width: 23%;">
                    {{ $config['label'] }}
                    @if ($config['required'])
                        <span class="text-danger">*</span>
                    @endif
                </td>
                <td>
                    <input type="file" name="{{ $field }}" class="form-control" @if($requireUpload) required @endif>
                    @if ($path)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $path) }}" target="_blank">Lihat fail yang dimuat naik</a>
                        </div>
                    @endif
                </td>
            </tr>
        @endforeach
        
        </tbody>
</table>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lengthInput = document.querySelector('input[name="length_udv"]');
        const widthInput = document.querySelector('input[name="width_udv"]');
        const depthInput = document.querySelector('input[name="depth_udv"]');
        const grtInput = document.querySelector('input[name="grt_total"]');

        function calculateGRT() {
            const length = parseFloat(lengthInput.value) || 0;
            const width = parseFloat(widthInput.value) || 0;
            const depth = parseFloat(depthInput.value) || 0;
            const volume = length * width * depth * 0.8;
            const grt = volume / 2.83;
            grtInput.value = grt ? grt.toFixed(2) : '';
        }

        if (lengthInput && widthInput && depthInput && grtInput) {
            lengthInput.addEventListener('input', calculateGRT);
            widthInput.addEventListener('input', calculateGRT);
            depthInput.addEventListener('input', calculateGRT);
        }
    });
</script> --}}
