<div class="mb-3">
    <h5 class="mb-0">Peralatan</h5>
    <small class="text-muted">Sila lengkapkan butiran peralatan di bawah.</small>
    <hr>

    <table class="  mt-3 table table-borderless">
        <thead class="table-primary">
            <tr>
                <th style="width: 5%;">Bil.</th>
                <th style="width: 25%;">Keperluan</th>
                <th style="width: 35%;">Kepatuhan</th>
                <th style="width: 35%;">Catatan</th>
            </tr>
        </thead>
        <tbody>

            <!-- Row 1 -->
            <tr>
                <td>1.</td>
                <td><strong>Alat MTU Bertauliah yang berfungsi dan aktif</strong></td>
                <td>
                    <textarea name="patuh_21" class="form-control" placeholder="Kepatuhan Alat MTU" required>{{ old('patuh_21', optional($hobReport)->patuh_21) }}</textarea>
                </td>
                <td>
                    <textarea name="catat_21" class="form-control" placeholder="Catatan Alat MTU">{{ old('catat_21', optional($hobReport)->catat_21) }}</textarea>
                </td>
            </tr>

            <!-- Row 2 -->
            <tr>
                <td>2.</td>
                <td><strong>Peralatan Pengendalian Ikan yang tidak mudah berkarat</strong>
                    <br>(seperti penyodok, pisau, tong ikan)
                </td>
                <td>
                    <textarea name="patuh_22" class="form-control" placeholder="Kepatuhan Peralatan Pengendalian Ikan" required>{{ old('patuh_22', optional($hobReport)->patuh_22) }}</textarea>
                </td>
                <td>
                    <textarea name="catat_22" class="form-control" placeholder="Catatan Peralatan Pengendalian Ikan">{{ old('catat_22', optional($hobReport)->catat_22) }}</textarea>
                </td>
            </tr>

            <!-- Row 3 -->
            <tr>
                <td>3.</td>
                <td><strong>Tong Sampah</strong></td>
                <td>
                    <textarea name="patuh_23" class="form-control" placeholder="Kepatuhan Tong Sampah" required>{{ old('patuh_23', optional($hobReport)->patuh_23) }}</textarea>
                </td>
                <td>
                    <textarea name="catat_23" class="form-control" placeholder="Catatan Tong Sampah">{{ old('catat_23', optional($hobReport)->catat_23) }}</textarea>
                </td>
            </tr>

            <!-- Row 4 -->
            <tr>
                <td>4.</td>
                <td><strong>Alat Pemadam Api</strong></td>
                <td>
                    <textarea name="patuh_24" class="form-control" placeholder="Kepatuhan Alat Pemadam Api" required>{{ old('patuh_24', optional($hobReport)->patuh_24) }}</textarea>
                </td>
                <td>
                    <textarea name="catat_24" class="form-control" placeholder="Catatan Alat Pemadam Api">{{ old('catat_24', optional($hobReport)->catat_24) }}</textarea>
                </td>
            </tr>

            <!-- Row 5 -->
            <tr>
                <td>5.</td>
                <td><strong>Jaket Keselamatan yang mencukupi</strong></td>
                <td>
                    <textarea name="patuh_25" class="form-control" placeholder="Kepatuhan Jaket Keselamatan" required>{{ old('patuh_25', optional($hobReport)->patuh_25) }}</textarea></td>
                </td>
                <td>
                    <textarea name="catat_25" class="form-control" placeholder="Catatan Jaket Keselamatan">{{ old('catat_25', optional($hobReport)->catat_25) }}</textarea>
                </td>
            </tr>

            <!-- Row 6 -->
            <tr>
                <td>6.</td>
                <td><strong>Peti Kecemasan</strong> <br><em>(First Aidt)</em></td>
                <td>
                    <textarea name="patuh_26" class="form-control" placeholder="Kepatuhan Peti Kecemasan" required>{{ old('patuh_26', optional($hobReport)->patuh_26) }}</textarea>
                </td>
                <td>
                    <textarea name="catat_26" class="form-control" placeholder="Catatan Peti Kecemasan">{{ old('catat_26', optional($hobReport)->catat_26) }}</textarea>
                </td>
            </tr>

            <!-- Row 7 -->
            <tr>
                <td>7.</td>
                <td><strong>Pam Air yang berasingan dengan <em>Bilges Water
                            Pump</em></strong></td>
                <td>
                    <textarea name="patuh_27" class="form-control" placeholder="Kepatuhan Pam Air" required>{{ old('patuh_27', optional($hobReport)->patuh_27) }}</textarea>
                </td>
                <td>
                    <textarea name="catat_27" class="form-control" placeholder="Catatan Pam Air">{{ old('catat_27', optional($hobReport)->catat_27) }}</textarea>
                </td>
            </tr>

            <!-- Row 8 -->
            <tr>
                <td>8.</td>
                <td><strong>Apron / Sarung Tangan / Kasut But dan lain-lain keperluan bagi
                        pengedalian ikan</strong></td>
                <td>
                    <textarea name="patuh_28" class="form-control" placeholder="Kepatuhan Keperluan" required>{{ old('patuh_28', optional($hobReport)->patuh_28) }}</textarea>
                </td>
                <td>
                    <textarea name="catat_28" class="form-control" placeholder="Catatan Keperluan" required>{{ old('catat_28', optional($hobReport)->catat_28) }}</textarea>
                </td>
            </tr>
        </tbody>
    </table>
</div>
