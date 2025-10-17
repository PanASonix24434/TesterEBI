<div class="card-body">
    <!-- Paku Penanda Lebar -->
    <h5>1. Paku Penanda Lebar</h5>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td style="width: 23%;">Paku Penanda Lebar</td>
                <td>
                    <select id="width_marker_nail" name="width_marker_nail" class="form-select" required>
                        <option value="">Silih Pilih</option>
                        <option value="1">Ada</option>
                        <option value="0">Tiada</option>
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td>
                    <textarea id="width_marker_nail_comment" name="width_marker_nail_comment" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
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
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Dicat dengan terang <span class="text-danger">*</span></td>
                <td>
                    <select id="pilot_house_paint_bright" name="pilot_house_paint_bright" class="form-select" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Kod Zon <span class="text-danger">*</span></td>
                <td>
                    <select id="pilot_house_has_zone_code" name="pilot_house_has_zone_code" class="form-select" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Ada</option>
                        <option value="0">Tiada</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Huruf Kod Zon <span class="text-danger">*</span></td>
                <td>
                    <input type="text" id="pilot_house_alphabet" name="pilot_house_alphabet" class="form-control" placeholder="Huruf Kod Zon">
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Di atas bumbung <span class="text-danger">*</span></td>
                <td>
                    <select id="pilot_house_on_roof" name="pilot_house_on_roof" class="form-select" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Ada</option>
                        <option value="0">Tiada</option>
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td>
                    <textarea id="pilot_house_comment" name="pilot_house_comment" class="form-control" placeholder="Ulasan..."></textarea>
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
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Huruf Kod Tanda <span class="text-danger">*</span></td>
                <td>
                    <input type="text" id="iron_hammer_alphabet" name="iron_hammer_alphabet" class="form-control" placeholder="Huruf Kod Tanda">
                </td>
            </tr>
        </tbody>
    </table>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td>
                    <textarea id="iron_hammer_comment" name="iron_hammer_comment" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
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
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Dicat Dengan Terang <span class="text-danger">*</span></td>
                <td>
                    <select class="form-select" name="registration_number_is_paint" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td>
                    <textarea name="registration_number_comment" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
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
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Imbasan</td>
                <td>
                    <select class="form-select" name="qr_code_is_working" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Berfungsi</option>
                        <option value="0">Tidak Berfungsi</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Gambar QR<span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="qr_picture_path" class="form-control" required>
                </td>
            </tr>
        </tbody>
    </table>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td>
                    <textarea name="qr_picture_comment" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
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
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Dicat Dengan Terang</td>
                <td>
                    <select class="form-select" name="white_stripes_is_bright" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Bilangan <em>Net Drum</em></td>
                <td>
                    <input type="number" name="net_drum_quantity" class="form-control" placeholder="Bilangan Net Drum">
                </td>
            </tr>
        </tbody>
    </table>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td>
                    <textarea name="pukat_tunda_comment" class="form-control" rows="3" placeholder="Ulasan..."></textarea>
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
                <td> Panjang (m)<span class="text-danger">*</span></td>
                <td><input type="number" step="0.01" class="form-control" name="length_udv" placeholder="Panjang (m)"></td>
            </tr>
            <tr>
                <td> Lebar (m)<span class="text-danger">*</span> </td>
                <td><input type="number" step="0.01" class="form-control" name="width_udv" placeholder="Lebar (m)"></td>
            </tr>
            <tr>
                <td> Dalam (m)<span class="text-danger">*</span> </td>
                <td><input type="number" step="0.01" class="form-control" name="depth_udv" placeholder="Dalam (m)"></td>
            </tr>
            <tr>
                <td> Muatan (GRT)<span class="text-danger">*</span> </td>
                <td><input type="number" step="0.01" class="form-control" name="grt_total" id="grt_total" placeholder="Muatan (GRT)" readonly></td>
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
                <td> A </td>
                <td><input type="number" step="0.01" class="form-control" name="ugv_a" placeholder="Ukuran A"></td>
            </tr>
            <tr>
                <td> B </td>
                <td><input type="number" step="0.01" class="form-control" name="ugv_b" placeholder="Ukuran B"></td>
            </tr>
            <tr>
                <td> C </td>
                <td><input type="number" step="0.01" class="form-control" name="ugv_c" placeholder="Ukuran C"></td>
            </tr>
            <tr>
                <td> D </td>
                <td><input type="number" step="0.01" class="form-control" name="ugv_d" placeholder="Ukuran D"></td>
            </tr>
            <tr>
                <td> E </td>
                <td><input type="number" step="0.01" class="form-control" name="ugv_e" placeholder="Ukuran E"></td>
            </tr>
            <tr>
                <td> F </td>
                <td><input type="number" step="0.01" class="form-control" name="ugv_f" placeholder="Ukuran F"></td>
            </tr>
        </tbody>
    </table>
    <!-- Gambar Vesel -->
    <div class="mt-8">
        <h5>9. Gambar Vesel</h5>
    </div>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td style="width: 23%;">Gambar Sisi Kiri<span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="vessel_picture_left_path" class="form-control" required>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Gambar Sisi Kanan<span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="vessel_picture_right_path" class="form-control">
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Gambar Hadapan</td>
                <td>
                    <input type="file" name="vessel_picture_front_path" class="form-control">
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Gambar Belakang</td>
                <td>
                    <input type="file" name="vessel_picture_back_path" class="form-control">
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Gambar Keseluruhan</td>
                <td>
                    <input type="file" name="vessel_picture_overall_path" class="form-control" required>
                </td>
            </tr>
        </tbody>
    </table>
    <!-- Action Button-->
    <div class="d-flex justify-content-center gap-2 mt-8">
        <button type="button" class="btn btn-dark" id="kembaliBtn1">
            <i class="fa fa-arrow-left"></i> Kembali
        </button>
        <button type="submit" class="btn btn-custom">
            <i class="fa fa-save"></i> Simpan</button>
        <button type="button" class="btn btn-primary" id="seterusnyaBtn2">
            Seterusnya <i class="fa fa-arrow-right"></i>
        </button>
    </div>
</div>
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
