<input type="hidden" name="inspection_tab" value="inspection_vessel">
<div class="mb-3">
    <h5 class="mb-0">Ukuran Dimensi Vesel (UDV)</h5>
    <small class="text-muted">Sila masukkan ukuran vesel di bawah.</small>
    <hr>

    <table class="table-bordered mb-0 table align-middle">
        <thead class="table-primary">
            <tr>
                <th style="width: 23%;">Saiz</th>
                <th>Semasa Diperiksa</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="table-primary">Panjang (m)</td>
                <td>
                    <input class="form-control @error('udv_length') is-invalid @enderror" type="number" step="0.01" min="0"
                        name="udv_length" placeholder="Panjang (m)" value="{{ old('udv_length') }}" required>
                    @error('udv_length')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">Lebar (m)</td>
                <td>
                    <input class="form-control @error('udv_width') is-invalid @enderror" type="number" step="0.01" min="0" name="udv_width"
                        placeholder="Lebar (m)" value="{{ old('udv_width') }}" required>
                    @error('udv_width')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">Dalam (m)</td>
                <td>
                    <input class="form-control @error('udv_depth') is-invalid @enderror" type="number" step="0.01" min="0" name="udv_depth"
                        placeholder="Dalam (m)" value="{{ old('udv_depth') }}" required>
                    @error('udv_depth')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">Muatan (GRT)</td>
                <td>
                    <input class="form-control" type="text" name="udv_tonnage" id="udv_tonnage" placeholder="Muatan (GRT)"
                        value="{{ old('udv_tonnage') }}" readonly>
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
                <td><input class="form-control @error('ugv_a') is-invalid @enderror" type="number" step="0.01" name="ugv_a"
                        placeholder="Ukuran A" value="{{ old('ugv_a') }}">
                    @error('ugv_a')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">B (m)</td>
                <td><input class="form-control @error('ugv_b') is-invalid @enderror" type="number" step="0.01" name="ugv_b"
                        placeholder="Ukuran B" value="{{ old('ugv_b') }}">
                    @error('ugv_b')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">C (m)</td>
                <td><input class="form-control @error('ugv_c') is-invalid @enderror" type="number" step="0.01" name="ugv_c"
                        placeholder="Ukuran C" value="{{ old('ugv_c') }}">
                    @error('ugv_c')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">D (m)</td>
                <td><input class="form-control @error('ugv_d') is-invalid @enderror" type="number" step="0.01" name="ugv_d"
                        placeholder="Ukuran D" value="{{ old('ugv_d') }}">
                    @error('ugv_d')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">E (m)</td>
                <td><input class="form-control @error('ugv_e') is-invalid @enderror" type="number" step="0.01" name="ugv_e"
                        placeholder="Ukuran E" value="{{ old('ugv_e') }}">
                    @error('ugv_e')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">F (m)</td>
                <td><input class="form-control @error('ugv_f') is-invalid @enderror" type="number" step="0.01" name="ugv_f"
                        placeholder="Ukuran F" value="{{ old('ugv_f') }}">
                    @error('ugv_f')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-3">
    <h5 class="mb-0">Gambar Vesel</h5>
    <small class="text-muted">Sila muat naik gambar vesel mengikut sudut yang ditetapkan.</small>
    <hr>

    {{-- <table class="table-bordered mb-0 table align-middle">
        <tbody>
            <tr>
                <td class="table-primary">Gambar Keseluruhan <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control @error('vessel_picture_overall_path') is-invalid @enderror"
                        name="vessel_picture_overall_path" accept=".jpg,.jpeg,.png,.pdf" required>
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                    @error('vessel_picture_overall_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Sisi Kiri <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control @error('vessel_picture_left_path') is-invalid @enderror"
                        name="vessel_picture_left_path" accept=".jpg,.jpeg,.png,.pdf" required>
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                    @error('vessel_picture_left_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">Gambar Sisi Kanan</td>
                <td>
                    <input type="file" class="form-control @error('vessel_picture_right_path') is-invalid @enderror"
                        name="vessel_picture_right_path" accept=".jpg,.jpeg,.png,.pdf">
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                    @error('vessel_picture_right_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Hadapan</td>
                <td>
                    <input type="file" class="form-control @error('vessel_picture_front_path') is-invalid @enderror"
                        name="vessel_picture_front_path" accept=".jpg,.jpeg,.png,.pdf">
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                    @error('vessel_picture_front_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Belakang</td>
                <td>
                    <input type="file" class="form-control @error('vessel_picture_back_path') is-invalid @enderror"
                        name="vessel_picture_back_path" accept=".jpg,.jpeg,.png,.pdf">
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                    @error('vessel_picture_back_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
        </tbody>
    </table> --}}

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            {{-- Overall --}}
            <tr>
                <td class="table-primary">Gambar Keseluruhan <span class="text-danger">*</span></td>
                <td>
                    <input type="file" id="vessel_picture_overall_path"
                        class="form-control @error('vessel_picture_overall_path') is-invalid @enderror" name="vessel_picture_overall_path"
                        accept=".jpg,.jpeg,.png,.pdf" required>
                    <input type="hidden" name="vessel_picture_overall_name" id="vessel_picture_overall_name"
                        value="{{ old('vessel_picture_overall_name') }}">
                    <small class="text-muted d-block">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>

                    <small class="text-muted d-block" id="vessel_picture_overall_live" aria-live="polite"></small>
                    <small class="text-danger small d-block" id="vessel_picture_overall_err" style="display:none;"></small>

                    @if (old('vessel_picture_overall_name'))
                        <small class="text-muted d-block">Fail dimuatnaik: <em>{{ old('vessel_picture_overall_name') }}</em></small>
                    @endif

                    @error('vessel_picture_overall_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            {{-- Left --}}
            <tr>
                <td class="table-primary">Gambar Sisi Kiri <span class="text-danger">*</span></td>
                <td>
                    <input type="file" id="vessel_picture_left_path"
                        class="form-control @error('vessel_picture_left_path') is-invalid @enderror" name="vessel_picture_left_path"
                        accept=".jpg,.jpeg,.png,.pdf" required>
                    <input type="hidden" name="vessel_picture_left_name" id="vessel_picture_left_name"
                        value="{{ old('vessel_picture_left_name') }}">
                    <small class="text-muted d-block">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>

                    <small class="text-muted d-block" id="vessel_picture_left_live" aria-live="polite"></small>
                    <small class="text-danger small d-block" id="vessel_picture_left_err" style="display:none;"></small>

                    @if (old('vessel_picture_left_name'))
                        <small class="text-muted d-block">Fail dimuatnaik: <em>{{ old('vessel_picture_left_name') }}</em></small>
                    @endif

                    @error('vessel_picture_left_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            {{-- Right (optional) --}}
            <tr>
                <td class="col-md-4 table-primary">Gambar Sisi Kanan</td>
                <td>
                    <input type="file" id="vessel_picture_right_path"
                        class="form-control @error('vessel_picture_right_path') is-invalid @enderror" name="vessel_picture_right_path"
                        accept=".jpg,.jpeg,.png,.pdf">
                    <input type="hidden" name="vessel_picture_right_name" id="vessel_picture_right_name"
                        value="{{ old('vessel_picture_right_name') }}">
                    <small class="text-muted d-block">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>

                    <small class="text-muted d-block" id="vessel_picture_right_live" aria-live="polite"></small>
                    <small class="text-danger small d-block" id="vessel_picture_right_err" style="display:none;"></small>

                    @if (old('vessel_picture_right_name'))
                        <small class="text-muted d-block">Fail dimuatnaik: <em>{{ old('vessel_picture_right_name') }}</em></small>
                    @endif

                    @error('vessel_picture_right_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            {{-- Front (optional) --}}
            <tr>
                <td class="table-primary">Gambar Hadapan</td>
                <td>
                    <input type="file" id="vessel_picture_front_path"
                        class="form-control @error('vessel_picture_front_path') is-invalid @enderror" name="vessel_picture_front_path"
                        accept=".jpg,.jpeg,.png,.pdf">
                    <input type="hidden" name="vessel_picture_front_name" id="vessel_picture_front_name"
                        value="{{ old('vessel_picture_front_name') }}">
                    <small class="text-muted d-block">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>

                    <small class="text-muted d-block" id="vessel_picture_front_live" aria-live="polite"></small>
                    <small class="text-danger small d-block" id="vessel_picture_front_err" style="display:none;"></small>

                    @if (old('vessel_picture_front_name'))
                        <small class="text-muted d-block">Fail dimuatnaik: <em>{{ old('vessel_picture_front_name') }}</em></small>
                    @endif

                    @error('vessel_picture_front_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            {{-- Back (optional) --}}
            <tr>
                <td class="table-primary">Gambar Belakang</td>
                <td>
                    <input type="file" id="vessel_picture_back_path"
                        class="form-control @error('vessel_picture_back_path') is-invalid @enderror" name="vessel_picture_back_path"
                        accept=".jpg,.jpeg,.png,.pdf">
                    <input type="hidden" name="vessel_picture_back_name" id="vessel_picture_back_name"
                        value="{{ old('vessel_picture_back_name') }}">
                    <small class="text-muted d-block">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>

                    <small class="text-muted d-block" id="vessel_picture_back_live" aria-live="polite"></small>
                    <small class="text-danger small d-block" id="vessel_picture_back_err" style="display:none;"></small>

                    @if (old('vessel_picture_back_name'))
                        <small class="text-muted d-block">Fail dimuatnaik: <em>{{ old('vessel_picture_back_name') }}</em></small>
                    @endif

                    @error('vessel_picture_back_path')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </td>
            </tr>
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const MAX_BYTES = 10 * 1024 * 1024; // 10MB

            const wiring = [
                ['vessel_picture_overall_path', 'vessel_picture_overall_live', 'vessel_picture_overall_name', 'vessel_picture_overall_err'],
                ['vessel_picture_left_path', 'vessel_picture_left_live', 'vessel_picture_left_name', 'vessel_picture_left_err'],
                ['vessel_picture_right_path', 'vessel_picture_right_live', 'vessel_picture_right_name', 'vessel_picture_right_err'],
                ['vessel_picture_front_path', 'vessel_picture_front_live', 'vessel_picture_front_name', 'vessel_picture_front_err'],
                ['vessel_picture_back_path', 'vessel_picture_back_live', 'vessel_picture_back_name', 'vessel_picture_back_err'],
            ];

            function showFileName(inputEl, liveEl, hiddenEl, errEl) {
                errEl.style.display = 'none';
                errEl.textContent = '';

                const f = inputEl.files && inputEl.files[0] ? inputEl.files[0] : null;
                const name = f ? f.name : '';

                // client-side size check
                if (f && f.size > MAX_BYTES) {
                    inputEl.value = '';
                    liveEl.textContent = '';
                    hiddenEl.value = '';
                    errEl.textContent = 'Fail melebihi 10MB. Sila pilih fail yang lebih kecil.';
                    errEl.style.display = 'block';
                    return;
                }

                // liveEl.textContent = name ? `Dipilih: ${name}` : '';
                hiddenEl.value = name; // persist for old()
            }

            for (const [inputId, liveId, hiddenId, errId] of wiring) {
                const input = document.getElementById(inputId);
                const live = document.getElementById(liveId);
                const hidden = document.getElementById(hiddenId);
                const err = document.getElementById(errId);
                if (!input) continue;

                input.addEventListener('change', function() {
                    showFileName(input, live, hidden, err);
                });

                // init (clears any stale UI)
                live.textContent = '';
                if (hidden.value) {
                    // show previous filename hint inline if you want, otherwise keep as "Fail dimuatnaik" above
                }
            }
        });
    </script>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const L = document.querySelector('input[name="udv_length"]');
        const B = document.querySelector('input[name="udv_width"]');
        const D = document.querySelector('input[name="udv_depth"]');
        const GRT = document.getElementById('udv_tonnage');

        const HULL_COEFF = 0.8;
        const M3_PER_REGISTER_TON = 2.83168;

        [L, B, D].forEach(el => {
            el.addEventListener('input', () => {
                if (el.value.includes(',')) el.value = el.value.replace(',', '.');
                const v = parseFloat(el.value);
                if (!Number.isFinite(v) || v < 0) el.value = '';
            });
        });

        const toNum = el => {
            const v = parseFloat((el?.value || '').replace(',', '.'));
            return Number.isFinite(v) && v >= 0 ? v : NaN;
        };

        const calc = () => {
            const l = toNum(L),
                b = toNum(B),
                d = toNum(D);
            if ([l, b, d].some(isNaN) || l === 0 || b === 0 || d === 0) {
                GRT.value = '';
                return;
            }
            const volumeM3 = l * b * d * HULL_COEFF;
            const grt = volumeM3 / M3_PER_REGISTER_TON;
            GRT.value = grt.toFixed(2);
        };

        ['input', 'change'].forEach(evt => [L, B, D].forEach(el => el && el.addEventListener(evt, calc)));
        calc(); // compute using old() values on first paint
    });
</script>
