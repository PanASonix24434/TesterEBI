<section id="maklumat-peralatan-pelayaran" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Peralatan Pelayaran</h5>
    <small class="text-muted">Peralatan navigasi/pelayaran di atas vesel</small>
    <hr class="mb-0 mt-2">
</section>

<table class="table-borderless border mt-3 table">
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
            <td class="table-primary">Lampu Pelayaran (hijau/merah)</td>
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
            <td class="table-primary">MTU</td>
            <td>
                <select name="mtu_status" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1">Ada</option>
                    <option value="0">Tiada</option>
                </select>
            </td>
            <td><input type="number" name="shipping_lights_quantity" class="form-control" placeholder="">
            </td>
            <td>
                <select name="mtu_condition" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1">Baik</option>
                    <option value="0">Rosak</option>
                </select>
            </td>
        </tr>

        <!-- MTU Section -->
        <td colspan="4"  >
            <div class="input-group input-group-sm">
                <input type="text" id="mtuInput" class="form-control form-control-sm" placeholder="Masukkan no. MMSI MTU">
                <button type="button" id="addMtuBtn" class="btn btn-primary btn-sm">+ Tambah</button>
            </div>
            <input type="text" id="MTU_no" name="MTU_no" class="form-control form-control-sm mt-2"
                placeholder="Senarai MTU akan muncul di sini" readonly>
        </td>

        <tr>
            <td class="table-primary">AIS</td>
            <td>
                <select name="ais_status" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1">Ada</option>
                    <option value="0">Tiada</option>
                </select>
            </td>
            <td><input type="number" name="ais_quantity" class="form-control" placeholder="">

            </td>
            <td>
                <select name="ais_condition" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1">Baik</option>
                    <option value="0">Rosak</option>
                </select>
            </td>
        </tr>
        <!-- AIS Section -->
        <td colspan="4"  >
            <div class="input-group input-group-sm">
                <input type="text" id="aisInput" class="form-control form-control-sm"  placeholder="Masukkan no. MMSI AIS">
                <button type="button" id="addAisBtn" class="btn btn-primary btn-sm">+ Tambah</button>
            </div>
            <input type="text" id="ais_no" name="ais_no" class="form-control form-control-sm mt-2"
                placeholder="Senarai AIS akan muncul di sini" readonly>
        </td>
        <tr>
            <td class="table-primary">GPS</td>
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
                </select>
            </td>
        </tr>
        <tr>
            <td class="table-primary">EMS/CCTV <br><small class="text-muted">Vesel C3 sahaja</small></td>
            <td>
                <select name="EMS_status" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1">Ada</option>
                    <option value="0">Tiada</option>
                </select>
            </td>
            <td><input type="number" name="EMS_quantity" class="form-control" placeholder="">
            </td>
            <td>
                <select name="EMS_condition" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1">Baik</option>
                    <option value="0">Rosak</option>
                </select>
            </td>
        </tr>
    </tbody>
</table>

<script>
    $(document).ready(function() {
        // AIS add
        $('#addAisBtn').click(function() {
            let newAis = $('#aisInput').val().trim();
            let current = $('#ais_no').val().trim();

            if (newAis !== '') {
                if (current === '') {
                    $('#ais_no').val(newAis);
                } else {
                    $('#ais_no').val(current + ',' + newAis);
                }
                $('#aisInput').val('');
            }
        });

        $('#aisInput').keypress(function(e) {
            if (e.which === 13) {
                $('#addAisBtn').click();
                return false;
            }
        });

        // MTU add
        $('#addMtuBtn').click(function() {
            let newMtu = $('#mtuInput').val().trim();
            let current = $('#MTU_no').val().trim();

            if (newMtu !== '') {
                if (current === '') {
                    $('#MTU_no').val(newMtu);
                } else {
                    $('#MTU_no').val(current + ',' + newMtu);
                }
                $('#mtuInput').val('');
            }
        });

        $('#mtuInput').keypress(function(e) {
            if (e.which === 13) {
                $('#addMtuBtn').click();
                return false;
            }
        });
    });
</script>

<table class="table-borderless border table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar MTU/AIS <small class="text-danger">*</small> <br> <small class="text-muted">(Hanya vesel zon B dan keatas sahaja)</small></td>
            <td>
                <input type="file" name="mtu_ais_picture_path" class="form-control" required>
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Lampu Pelayaran</td>
            <td>
                <input type="file" name="shipping_lights_picture_path" class="form-control">
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar EMS/CCTV</td>
            <td>
                <input type="file" name="EMS_picture_path" class="form-control">
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
            </td>
        </tr>
    </tbody>
</table>
