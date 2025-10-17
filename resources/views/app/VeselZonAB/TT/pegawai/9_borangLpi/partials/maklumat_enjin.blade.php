<div class="card-body">
    <table class="table table-bordered mt-3">
        <thead class="table-primary">
            <tr>
                <td style="width: 23%;">Spesifikasi</td>
                <td>Semasa Diperiksa</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td> Jenama<span class="text-danger">*</span> </td>
                <td>
                    <select name="engine_brand" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="Cummins">CUMMINS</option>
                        <option value="Nissan">NISSAN</option>
                        <option value="Hino">HINO</option>
                        <option value="Mitsubishi">MITSUBISHI</option>
                        <option value="Weichai">WEICHAI</option>
                        <option value="Yanmar">YANMAR</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td> Model<span class="text-danger">*</span> </td>
                <td>
                    <input type="text" name="engine_model" class="form-control" placeholder="Model">
                </td>
            </tr>
            <tr>
                <td> Turbo<span class="text-danger">*</span> </td>
                <td>
                    <select name="engine_has_turbo" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1">Ada</option>
                        <option value="0">Tiada</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td> Kuasa Kuda (hp)<span class="text-danger">*</span> </td>
                <td>
                    <input type="number" name="turbo_hp" class="form-control" placeholder="Kuasa Kuda (hp)">
                </td>
            </tr>
            <tr>
                <td> No. Enjin<span class="text-danger">*</span> </td>
                <td>
                    <input type="text" name="engine_no" class="form-control" placeholder="No. Enjin">
                </td>
            </tr>
            <tr>
                <td> Penandaan Enjin Vesel (PEV) </td>
                <td>
                    <select name="has_pev" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1">Ada</option>
                        <option value="0">Tiada</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td> No. PEV<span class="text-danger">*</span> </td>
                <td>
                    <input type="text" name="pev_no" class="form-control" placeholder="No. PEV">
                </td>
            </tr>
        </tbody>
    </table>
    <!-- Gambar Enjin -->
    <div class="mt-8">
        <h5 class="mt-5">Gambar Enjin</h5>
    </div>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td style="width: 23%;">Gambar Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="engine_picture_path" class="form-control" required>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Gambar No. Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="engine_no_picture_path" class="form-control" required>
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Gambar Penanda Enjin Vesel (PEV)</td>
                <td>
                    <input type="file" name="pev_no_picture_comment" class="form-control">
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Gambar Turbo</td>
                <td>
                    <input type="file" name="turbo_picture_path" class="form-control">
                </td>
            </tr>
            <tr>
                <td style="width: 23%;">Gambar Generator</td>
                <td>
                    <input type="file" name="generator_picture_path" class="form-control">
                </td>
            </tr>
        </tbody>
    </table>
    <!-- Action Button-->
    <div class="d-flex justify-content-center gap-2 mt-8">
        <button type="button" class="btn btn-dark" id="kembaliBtn2">
            <i class="fa fa-arrow-left"></i> Kembali
        </button>
        <button type="submit" class="btn btn-custom">
            <i class="fa fa-save"></i> Simpan</button>
        <button type="button" class="btn btn-primary" id="seterusnyaBtn3">
            Seterusnya <i class="fa fa-arrow-right"></i>
        </button>
    </div>
</div> 
