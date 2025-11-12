<section id="maklumat-peralatan-pelayaran" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Peralatan Pelayaran</h5>
    <small class="text-muted">Peralatan navigasi/pelayaran di atas vesel</small>
    <hr class="mb-0 mt-2">
</section>

<div class="responsive mb-3 rounded border p-0">
    <table class="table-borderless table p-0">
        <thead class="table-primary">
            <tr>
                <td style="width: 8.95%;">Alatan</td>
                <td style="width: 10%;">Status</td>
                <td style="width: 10%;">Kuantiti</td>
                <td style="width: 10%;">Keadaan</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Lampu Pelayaran (hijau/merah) </td>
                <td>
                    <select name="shipping_lights_status" class="form-select" required>
                        <option value="">Sila Pilih</option>
                        <option value="1">Ada</option>
                        <option value="0">Tiada</option>
                    </select>
                </td>
                <td><input type="number" name="shipping_lights_quantity" class="form-control" placeholder="">
                </td>
                <td>
                    <select name="shipping_lights_condition" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1">Baik</option>
                        <option value="0">Rosak</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>GPS</td>
                <td>
                    <select name="gps_status" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1">Ada</option>
                        <option value="0">Tiada</option>
                    </select>
                </td>
                <td><input type="number" name="gps_quantity" class="form-control" placeholder="">
                </td>
                <td>
                    <select name="gps_condition" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1">Baik</option>
                        <option value="0">Rosak</option>
                    </select>;
                </td>
            </tr>

            <tr>
                <td style="width: 23%;">Gambar Lampu Pelayaran</td>
                <td colspan="3">
                    <input type="file" name="shipping_lights_picture_path" class="form-control">
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            </tr>
        </tbody>
    </table>
</div>
