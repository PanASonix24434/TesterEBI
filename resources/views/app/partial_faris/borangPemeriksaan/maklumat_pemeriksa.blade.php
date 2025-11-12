<div class="mb-3">
    <h5 class="mb-0">Maklumat Pemeriksaan</h5>
    <small class="text-muted">Sila lengkapkan maklumat pemeriksaan vesel di bawah.</small>
    <hr>

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            <!-- Tarikh -->
            <tr>
                <td class="col-md-3 table-primary">Tarikh <span class="text-danger">*</span></td>
                <td>
                    <input type="date" name="inspection_date" class="form-control" min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" required>

                </td>
            </tr>

            <!-- Masa -->
            <tr>
                <td class="table-primary">Masa <span class="text-danger">*</span></td>
                <td>
                    <input type="time" name="inspection_time" class="form-control" required>
                </td>
            </tr>

            <!-- Tempat -->
            <tr>
                <td class="table-primary">Tempat <span class="text-danger">*</span></td>
                <td>
                    <select name="inspection_place" class="form-select" required>
                        <option selected disabled>Sila pilih</option>
                        <option value="LIMBUNGAN_ABC">Limbungan ABC</option>
                        <option value="LIMBUNGAN_DEF">Limbungan DEF</option>
                        <option value="LIMBUNGAN_GHI">Limbungan GHI</option>
                    </select>
                </td>
            </tr>

            <!-- Pangkalan -->
            <tr>
                <td class="table-primary">Pangkalan <span class="text-danger">*</span></td>
                <td>
                    <select name="base_id" class="form-select" required>
                        <option selected disabled>Sila pilih</option>
                        <option value="PKL">Pelabuhan Klang</option>
                        <option value="KTN">Kuantan</option>
                        <option value="JHR">Johor</option>
                    </select>
                </td>
            </tr>

            <!-- Nama Pegawai Pemeriksa -->
            <tr>
                <td class="table-primary">Nama Pegawai Pemeriksa <span class="text-danger">*</span></td>
                <td>
                    <select name="inspector_name" class="form-control" required>
                        <option selected disabled>Sila pilih</option>
                        <option selected value="PEG001">ENCIK AHMAD</option>
                        <option value="PEG002">Puan Zainab</option>
                        <option value="PEG003">Tuan Rahman</option>
                    </select>
                </td>
            </tr>

            <!-- Tempat Bertugas (dummy readonly) -->
            <tr>
                <td class="table-primary">Tempat Bertugas</td>
                <td>
                    <input type="text" class="form-control" value="Pejabat Perikanan Selangor" readonly>
                </td>
            </tr>

            <!-- Jawatan (dummy readonly) -->
            <tr>
                <td class="table-primary">Jawatan</td>
                <td>
                    <input type="text" class="form-control" value="Pegawai Laut Kanan" readonly>
                </td>
            </tr>
        </tbody>
    </table>
</div>
