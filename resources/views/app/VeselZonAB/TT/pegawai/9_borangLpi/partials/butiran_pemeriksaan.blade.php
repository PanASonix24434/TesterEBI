<div class="card-body">
    <h5>Butiran Pemeriksaan</h5>
    <table class="table table-bordered mt-3">
        <tbody>
            <tr>
                <td style="width: 25%;">Keadaan vesel</td>
                <td>
                    <select name="keadaan_vesel" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="baik">Baik</option>
                        <option value="sederhana">Sederhana</option>
                        <option value="buruk">Buruk</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Ketulienan Vesel</td>
                <td>
                    <select name="ketulinan_vesel" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="asal">Asal</option>
                        <option value="bukanasal">Bukan Asal</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Jenis kulit</td>
                <td>
                    <select name="jenis_kulit" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="kayu">Kayu</option>
                        <option value="keluli">Keluli</option>
                        <option value="gentiankaca">Gentian Kaca</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Status Kulit</td>
                <td>
                    <select name="jenis_vesel" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="binabarutempatan">Bina Baru Tempatan</option>
                        <option value="binabaruluar">Bina Baru Luar Negara</option>
                        <option value="terpakaitempatan">Terpakai Temapatan</option>
                        <option value="terpakailuar">Terpakai Luar Negara</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Tarikh pemeriksaan</td>
                <td>
                    <input type="date" name="tarikh_pemeriksaan" class="form-control">
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Lokasi Pemeriksaan Vesel</td>
                <td>
                    <input type="text" name="lokasi" class="form-control" placeholder="Lokasi Pemeriksaan">
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Borang kehadiran</td>
                <td>
                    <input type="file" name="borang_kehadiran" class="form-control">
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Gambar Vesel Semasa Pemeriksaan</td>
                <td>
                    <input type="file" name="gambar_vesel_semak" class="form-control">
                </td>
            </tr>
            <tr>
                <td style="width: 25%;">Gambar Pemeriksa dan Pemilik</td>
                <td>
                    <input type="file" name="gambar_pemeriksa_pemilik" class="form-control">
                </td>
            </tr>
        </tbody>
    </table>
    <!-- Action Button-->
    <div class="d-flex justify-content-center gap-2 mt-8">
        <button type="button" class="btn btn-dark" id="kembaliBtn5">
            <i class="fa fa-arrow-left"></i> Kembali
        </button>
        <button type="submit" class="btn btn-custom">
            <i class="fa fa-save"></i> Simpan</button>
        <button type="submit" class="btn btn-success"> <i class="fa fa-paper-plane"></i>
            Hantar</button>
    </div>
</div> 
