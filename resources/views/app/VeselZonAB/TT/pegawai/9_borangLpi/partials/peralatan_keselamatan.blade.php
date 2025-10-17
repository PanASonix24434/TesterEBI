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
                                            <td>Jaket keselamatan</td>
                                            <td>
                                                <select name="jacket_status" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Ada</option>
                                                    <option value="0">Tiada</option>
                                                </select>
                                            </td>
                                            <td><input type="number" name="jacket_quantity" class="form-control"
                                                    placeholder="">
                                            </td>
                                            <td>
                                                <select name="jacket_condition" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Baik</option>
                                                    <option value="0">Rosak</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Boya keselamatan</td>
                                            <td>
                                                <select name="bouya_status" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Ada</option>
                                                    <option value="0">Tiada</option>
                                                </select>
                                            </td>
                                            <td><input type="number" name="bouya_quantity" class="form-control"
                                                    placeholder="">
                                            </td>
                                            <td>
                                                <select name="bouya_condition" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Baik</option>
                                                    <option value="0">Rosak</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Alat pemadam api</td>
                                            <td>
                                                <select name="fire_extinguisher_status" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Ada</option>
                                                    <option value="0">Tiada</option>
                                                </select>
                                            </td>
                                            <td><input type="number" name="fire_extinguisher_quantity" class="form-control"
                                                    placeholder="">
                                            </td>
                                            <td>
                                                <select name="fire_extinguisher_condition" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Baik</option>
                                                    <option value="0">Rosak</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Radio Wireless</td>
                                            <td>
                                                <select name="wireless_radio_status" class="form-select">
                                                    <option value="">Sila Pilih</option>
                                                    <option value="1">Ada</option>
                                                    <option value="0">Tiada</option>
                                                </select>
                                            </td>
                                            <td><input type="number" name="wireless_radio_quantity" class="form-control"
                                                    placeholder="">
                                            </td>
                                            <td>
                                                <select name="wireless_radio_condition" class="form-select">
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
                                            <td style="width: 23%;">Gambar Jaket Keselamatan</td>
                                            <td>
                                                <input type="file" name="jacket_picture_path" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Alat Pemadam Api</td>
                                            <td>
                                                <input type="file" name="fire_extinguisher_picture_path" class="form-control">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
    <!-- Add similar blocks for Fire Extinguisher, Raft, etc. as per your original form -->
    <!-- Action Button -->
    <div class="d-flex justify-content-center gap-2 mt-8">
        <button type="button" class="btn btn-dark" id="kembaliBtn4">
            <i class="fa fa-arrow-left"></i> Kembali
        </button>
        <button type="submit" class="btn btn-custom">
            <i class="fa fa-save"></i> Simpan</button>
        <button type="button" class="btn btn-primary" id="seterusnyaBtn5">
            Seterusnya <i class="fa fa-arrow-right"></i>
        </button>
    </div>
</div> 
