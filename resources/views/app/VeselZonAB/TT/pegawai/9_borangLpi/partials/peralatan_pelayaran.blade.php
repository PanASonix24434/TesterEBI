<div class="card-body">

                                <table class="table table-bordered mt-3">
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
                                            <td>Lampu Pelayaran (hijau/merah)</td>
                                            <td>
                                                <select name="shipping_lights_status" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Ada</option>
                                                    <option value="0">Tiada</option>
                                                </select>
                                            </td>
                                            <td><input type="number" name="shipping_lights_quantity" class="form-control"
                                                    placeholder="">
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
                                            <td>MTU</td>
                                            <td>
                                                <select name="mtu_status" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Ada</option>
                                                    <option value="0">Tiada</option>
                                                </select>
                                            </td>
                                            <td><input type="number" name="mtu_quantity" class="form-control"
                                                    placeholder="">
                                            </td>
                                            <td>
                                                <select name="mtu_condition" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Baik</option>
                                                    <option value="0">Rosak</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>AIS</td>
                                            <td>
                                                <select name="ais_status" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Ada</option>
                                                    <option value="0">Tiada</option>
                                                </select>
                                            </td>
                                            <td><input type="number" name="ais_quantity" class="form-control"
                                                    placeholder="">
                                            </td>
                                            <td>
                                                <select name="ais_condition" class="form-select">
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
                                            <td><input type="number" name="gps_quantity" class="form-control"
                                                    placeholder="">
                                            </td>
                                            <td>
                                                <select name="gps_condition" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Baik</option>
                                                    <option value="0">Rosak</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Gambar MTU/AIS</td>
                                            <td>
                                                <input type="file" name="mtu_ais_picture_path" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Lampu Pelayaran</td>
                                            <td>
                                                <input type="file" name="shipping_lights_picture_path" class="form-control">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table> 
    <!-- Add similar blocks for MTU, Radio, Lamp, Buoy, etc. as per your original form -->
    <!-- Action Button -->
    <div class="d-flex justify-content-center gap-2 mt-8">
        <button type="button" class="btn btn-dark" id="kembaliBtn3">
            <i class="fa fa-arrow-left"></i> Kembali
        </button>
        <button type="submit" class="btn btn-custom">
            <i class="fa fa-save"></i> Simpan</button>
        <button type="button" class="btn btn-primary" id="seterusnyaBtn4">
            Seterusnya <i class="fa fa-arrow-right"></i>
        </button>
    </div>
</div> 
