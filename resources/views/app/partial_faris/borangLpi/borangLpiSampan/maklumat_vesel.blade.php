  <input type="hidden" name="current_tab" id="current_tab" value="vessel">


<!-- Maklumat Vesel -->
<section id="maklumat-vesel" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Vesel</h5>
    <small class="text-muted">Butiran vesel pemohon (nama, no. pendaftaran, dll.)</small>
    <hr class="mb-0 mt-2">
</section>

<!-- No. Pendaftaran Vesel -->
<div class="mt-8 mb-3">
    <h10>1. No. Pendaftaran Vesel</h10>
</div>
<div class="responsive m-0 rounded border p-0 ">
    <table class="table-borderless table mb-0 ">
        <tbody>
            <tr>
                <td style="width: 23%;" class="table-primary">Ditebuk <span class="text-danger">*</span></td>
                <td>
                    <select class="form-select" name="registration_number_is_punch" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;" class="table-primary">Dicat Dengan Terang <span class="text-danger">*</span></td>
                <td>
                    <select class="form-select" name="registration_number_is_paint" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td style="width: 23%;" class="table-primary">Ulasan <span class="text-danger">*</span></td>
                <td>
                    <textarea name="registration_number_comment" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Ukuran Dimensi Vesel (UDV) -->
<div class="mt-8 mb-3">
    <h10>2. Ukuran Dimensi Vesel (UDV)</h10>
</div>
<div class="responsive m-0 rounded border p-0">
    <table class="table-borderless table mb-0 ">
        <tr class="table-primary">
            <td style="width: 23%;"> Saiz </td>
            <td> Semasa Diperiksa </td>
            {{-- <td> Dilesenkan </td> --}}
        </tr>
        </thead>
        <tbody>
            <tr>
                <td class="table-primary"> Panjang (m)<span class="text-danger">*</span></td>
                <td><input type="number" step="0.01" class="form-control" name="length_udv" placeholder="Panjang (m)"></td>

            </tr>
            <tr>
                <td class="table-primary"> Lebar (m)<span class="text-danger">*</span> </td>
                <td><input type="number" step="0.01" class="form-control" name="width_udv" placeholder="Lebar (m)"></td>
            </tr>
            <tr>
                <td class="table-primary"> Dalam (m)<span class="text-danger">*</span> </td>
                <td><input type="number" step="0.01" class="form-control" name="depth_udv" placeholder="Dalam (m)"></td>
            </tr>
            <tr>
                <td class="table-primary"> Muatan (GRT)<span class="text-danger">*</span> </td>
                <td><input type="number" step="0.01" class="form-control" name="grt_total" id="grt_total" placeholder="Muatan (GRT)" readonly>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Gambar Vesel -->
<div class="mt-8 mb-3">
    <h10>3. Gambar Vesel</h10>
</div>

<div class="responsive rounded border">
    <table class="table-borderless table m-0">
        <tbody>
            <tr>
                <td style="width: 23%;" class="table-primary">Gambar Sisi Kiri</td>
                <td>
                    <input type="file" name="vessel_picture_left_path" class="form-control">
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;" class="table-primary">Gambar Sisi Kanan</td>
                <td>
                    <input type="file" name="vessel_picture_right_path" class="form-control">
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            </tr>

            <tr>
                <td style="width: 23%;" class="table-primary">Gambar Keseluruhan<span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="vessel_picture_overall_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            </tr>
        </tbody>
    </table>
</div>
<!-- Action Button-->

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
</script>
