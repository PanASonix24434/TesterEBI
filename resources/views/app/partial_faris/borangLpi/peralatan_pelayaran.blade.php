<input type="hidden" name="current_tab" id="current_tab" value="FULL_LPI">

<section id="maklumat-peralatan-pelayaran" class="mb-4">
  <h5 class="fw-bold mb-0">Maklumat Peralatan Pelayaran</h5>
  <small class="text-muted">Peralatan navigasi/pelayaran di atas vesel</small>
  <hr class="mb-0 mt-2">
</section>

<table class="table-borderless mt-3 table border">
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
      <td><input type="number" name="shipping_lights_quantity" class="form-control"></td>
      <td>
        <select name="shipping_lights_condition" class="form-select">
          <option value="">Sila Pilih</option>
          <option value="1">Baik</option>
          <option value="0">Rosak</option>
        </select>
      </td>
    </tr>

    <tr>
      <td class="table-primary">EMS/CCTV <br><small class="text-muted">Vesel C3 sahaja</small></td>
      <td>
        <select name="ems_status" class="form-select">
          <option value="">Sila Pilih</option>
          <option value="1">Ada</option>
          <option value="0">Tiada</option>
        </select>
      </td>
      <td><input type="number" name="ems_quantity" class="form-control"></td>
      <td>
        <select name="ems_condition" class="form-select">
          <option value="">Sila Pilih</option>
          <option value="1">Baik</option>
          <option value="0">Rosak</option>
        </select>
      </td>
    </tr>
  </tbody>
</table>

<table class="table-borderless mt-3 table border">
  <thead class="table-primary">
    <tr>
      <td style="width: 8.95%;">Alatan</td>
      <td style="width: 10%;">Status</td>
      <td style="width: 10%;">No.Siri</td>
      <td style="width: 10%;">Keaktifan</td>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td class="table-primary">MTU</td>
      <td>
        <select name="mtu_status" class="form-select">
          <option value="">Sila Pilih</option>
          <option value="1">Ada</option>
          <option value="0">Tiada</option>
        </select>
      </td>
      <td><input type="text" name="mtu_serial_no" class="form-control"></td>
      <td>
        <select name="mtu_active" class="form-select">
          <option value="">Sila Pilih</option>
          <option value="1">Aktif</option>
          <option value="0">Tidak Aktif</option>
        </select>
      </td>
    </tr>

    <tr>
      <td class="table-primary">AIS</td>
      <td>
        <select name="ais_status" class="form-select">
          <option value="">Sila Pilih</option>
          <option value="1">Ada</option>
          <option value="0">Tiada</option>
        </select>
      </td>
      <td><input type="text" name="ais_serial_no" class="form-control"></td>
      <td>
        <select name="ais_active" class="form-select">
          <option value="">Sila Pilih</option>
          <option value="1">Aktif</option>
          <option value="0">Tidak Aktif</option>
        </select>
      </td>
    </tr>

    <tr>
      <td class="table-primary">GPS</td>
      <td>
        <select name="gps_status" class="form-select">
          <option value="">Sila Pilih</option>
          <option value="1">Ada</option>
          <option value="0">Tiada</option>
        </select>
      </td>
      <td>
            <input type="text" name="gps_serial_no" class="form-control">

  
      </td>
      <td>
        <select name="gps_condition" class="form-select">
          <option value="">Sila Pilih</option>
          <option value="1">Aktif</option>
          <option value="0">Tidak Aktif</option>
        </select>
      </td>
    </tr>
  </tbody>
</table>

<table class="table-borderless table border">
  <tbody>
    <tr>
      <td style="width: 23%;" class="table-primary">
        Gambar AIS <small class="text-danger">*</small>
        <br><small class="text-muted">(Hanya vesel zon B dan ke atas sahaja)</small>
      </td>
      <td>
        <input type="file" name="ais_picture_path" class="form-control" required>
        <small class="text-muted">Format: PDF, JPG, JPEG, PNG. Maks 10MB.</small>
      </td>
    </tr>
    <tr>
      <td style="width: 23%;" class="table-primary">
        Gambar MTU <small class="text-danger">*</small>
        <br><small class="text-muted">(Hanya vesel zon B dan ke atas sahaja)</small>
      </td>
      <td>
        <input type="file" name="mtu_picture_path" class="form-control" required>
        <small class="text-muted">Format: PDF, JPG, JPEG, PNG. Maks 10MB.</small>
      </td>
    </tr>
    <tr>
      <td style="width: 23%;" class="table-primary">Gambar Lampu Pelayaran</td>
      <td>
        <input type="file" name="shipping_lights_picture_path" class="form-control">
        <small class="text-muted">Format: PDF, JPG, JPEG, PNG. Maks 10MB.</small>
      </td>
    </tr>
    <tr>
      <td style="width: 23%;" class="table-primary">Gambar EMS/CCTV</td>
      <td>
        <input type="file" name="ems_picture_path" class="form-control">
        <small class="text-muted">Format: PDF, JPG, JPEG, PNG. Maks 10MB.</small>
      </td>
    </tr>
  </tbody>
</table>
