<section id="butiran-pemeriksaan" class="mb-4">
    <h5 class="fw-bold mb-0">Butiran Pemeriksaan</h5>
    <small class="text-muted">Ringkasan dan keputusan pemeriksaan</small>
    <hr class="mb-0 mt-2">
</section>

<table class="table-bordered mt-3 table">
    <tbody>
         <tr>
            <td style="width: 25%;">Keadaan pemilik <span class="text-danger">*</span></td>
            <td>
                <select name="keadaan_pemilik" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="sihat">Sihat</option>
                    <option value="tidahSuhat">Tidak Sihat</option>

                </select>
            </td>
        </tr>
    </tbody>
</table>

<table class="table-bordered mt-3 table"> required
    <tbody>

        <tr>
            <td style="width: 25%;">Keadaan vesel <span class="text-danger">*</span></td>
            <td>
                <select name="keadaan_vesel" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="baik">Baik</option>
                    <option value="sederhana">Sederhana</option>
                    <option value="buruk">Buruk</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Ketulenan Vesel <span class="text-danger">*</span></td>
            <td>
                <select name="ketulinan_vesel" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="asal">Asal</option>
                    <option value="bukanasal">Bukan Asal</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Jenis kulit <span class="text-danger">*</span></td>
            <td>
                <select name="jenis_kulit" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="kayu">Kayu</option>
                    <option value="keluli">Keluli</option>
                    <option value="gentiankaca">Gentian Kaca</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Status Kulit <span class="text-danger">*</span></td>
            <td>
                <select name="jenis_vesel" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="binabarutempatan">Bina Baru Tempatan</option>
                    <option value="binabaruluar">Bina Baru Luar Negara</option>
                    <option value="terpakaitempatan">Terpakai Temapatan</option>
                    <option value="terpakailuar">Terpakai Luar Negara</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Tarikh pemeriksaan <span class="text-danger">*</span></td>
            <td>
                <input type="date" name="tarikh_pemeriksaan" class="form-control" required>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Lokasi Pemeriksaan Vesel <span class="text-danger">*</span></td>
            <td>
                <input type="text" name="lokasi" class="form-control" placeholder="Lokasi Pemeriksaan" required>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Borang kehadiran <span class="text-danger">*</span></td>
            <td>
                <input type="file" name="borang_kehadiran" class="form-control" required>
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Gambar Vesel Semasa Pemeriksaan <span class="text-danger">*</span></td>
            <td>
                <input type="file" name="gambar_vesel_semak" class="form-control" required>
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
            </td>
        </tr>
        <tr>
            <td style="width: 25%;">Gambar Pemeriksa dan Pemilik <span class="text-danger">*</span></td>
            <td> 
                <input type="file" name="gambar_pemeriksa_pemilik" class="form-control" required>
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
            </td>
        </tr>
    </tbody>
</table>
