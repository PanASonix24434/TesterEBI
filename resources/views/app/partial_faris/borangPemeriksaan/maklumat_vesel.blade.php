<div class="mb-3">
    <h5 class="mb-0">Ukuran Dimensi Vesel (UDV)</h5>
    <small class="text-muted">Sila masukkan ukuran vesel di bawah.</small>
    <hr>

    <table class="table-bordered muted mb-0 mt-3 table align-middle">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">Panjang (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" name="udv_length" placeholder="Panjang">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Lebar (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" name="udv_width" placeholder="Lebar">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Dalam (m)</td>
                <td>
                    <input class="form-control" type="number" step="0.01" name="udv_depth" placeholder="Dalam">
                </td>
            </tr>
            <tr>
                <td class="table-primary">Muatan (GRT)</td>
                <td>
                    <input class="form-control" type="text" name="udv_tonnage" placeholder="Tanan" readonly>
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
                <td><input class="form-control" type="number" step="0.01" name="ugv_a" placeholder="Ukuran A"></td>
            </tr>
            <tr>
                <td class="table-primary">B (m)</td>
                <td><input class="form-control" type="number" step="0.01" name="ugv_b" placeholder="Ukuran B"></td>
            </tr>
            <tr>
                <td class="table-primary">C (m)</td>
                <td><input class="form-control" type="number" step="0.01" name="ugv_c" placeholder="Ukuran C"></td>
            </tr>
            <tr>
                <td class="table-primary">D (m)</td>
                <td><input class="form-control" type="number" step="0.01" name="ugv_d" placeholder="Ukuran D"></td>
            </tr>
            <tr>
                <td class="table-primary">E (m)</td>
                <td><input class="form-control" type="number" step="0.01" name="ugv_e" placeholder="Ukuran E"></td>
            </tr>
            <tr>
                <td class="table-primary">F (m)</td>
                <td><input class="form-control" type="number" step="0.01" name="ugv_f" placeholder="Ukuran F"></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-3">
    <h5 class="mb-0">Gambar Vesel</h5>
    <small class="text-muted">Sila muat naik gambar vesel mengikut sudut yang ditetapkan.</small>
    <hr>

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            <tr>
                <td class="table-primary">Gambar Keseluruhan <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_overall_path" accept=".jpg,.jpeg,.png,.pdf" required>
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Sisi Kiri <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_left_path" accept=".jpg,.jpeg,.png,.pdf" required>
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                </td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">Gambar Sisi Kanan</td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_right_path" accept=".jpg,.jpeg,.png,.pdf">
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                </td>
            </tr>

            <tr>
                <td class="table-primary">Gambar Hadapan</td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_front_path" accept=".jpg,.jpeg,.png,.pdf">
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Belakang</td>
                <td>
                    <input type="file" class="form-control" name="vessel_picture_back_path" accept=".jpg,.jpeg,.png,.pdf">
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                </td>
            </tr>

        </tbody>
    </table>
</div>
