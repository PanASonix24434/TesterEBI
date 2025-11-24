  <div class="mb-3">
      <h5 class="mb-0">Butiran Struktur Binaan</h5>
      <small class="text-muted">Sila lengkapkan butiran struktur binaan di bawah.</small>
      <hr>

      <table class="  mt-3 table">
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
                  <td><strong>Pelan susun atur vesel (<em>General Arrangement</em> / GA) yang
                          telah diperakui oleh Bhg. Kejuruteraan DOF</strong></td>
                  <td>
                      <textarea name="patuh_11" class="form-control" placeholder="Kepatuhan GA" required>{{ old('patuh_11', optional($hobReport)->patuh_11) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_11" class="form-control" placeholder="Catatan GA">{{ old('catat_11', optional($hobReport)->catat_11) }}</textarea>
                  </td>
              </tr>

              <!-- Row 2 -->
              <tr>
                  <td>2.</td>
                  <td><strong>Tandas</strong></td>
                  <td>
                      <textarea name="patuh_12" class="form-control" placeholder="Kepatuhan Tandas" required>{{ old('patuh_12', optional($hobReport)->patuh_12) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_12" class="form-control" placeholder="Catatan Tandas">{{ old('catat_12', optional($hobReport)->catat_12) }}</textarea>
                  </td>
              </tr>

              <!-- Row 3 -->
              <tr>
                  <td>3.</td>
                  <td><strong>Sinki</strong> <br><em>(First Old Kit)</em></td>
                  <td>
                      <textarea name="patuh_13" class="form-control" placeholder="Kepatuhan Sinki" required>{{ old('patuh_13', optional($hobReport)->patuh_13) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_13" class="form-control" placeholder="Catatan Sinki">{{ old('catat_13', optional($hobReport)->catat_13) }}</textarea>
                  </td>
              </tr>

              <!-- Row 4 -->
              <tr>
                  <td>4.</td>
                  <td><strong>Ruang tidur/rehat berdasarkan Pekeliling Pelesenan Bil. 9 Tahun
                          2021 bertarikh 22.10.2021.</strong></td>
                  <td>
                      <textarea name="patuh_14" class="form-control" placeholder="Kepatuhan Tidur/Rehat" required>{{ old('patuh_14', optional($hobReport)->patuh_14) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_14" class="form-control" placeholder="Catatan Tidur/Rehat">{{ old('catat_14', optional($hobReport)->catat_14) }}</textarea>
                  </td>
              </tr>

              <!-- Row 5 -->
              <tr>
                  <td>5.</td>
                  <td><strong>Petak Ikan dicat dengan cat ‘<em>epoxy food grade</em>’ atau cat
                          ‘<em>suitable for drinking water</em>’</strong></td>
                  <td>
                      <textarea name="patuh_15" class="form-control" placeholder="Kepatuhan Petak Ikan" required>{{ old('patuh_15', optional($hobReport)->patuh_15) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_15" class="form-control" placeholder="Catatan Petak Ikan">{{ old('catat_15', optional($hobReport)->catat_15) }}</textarea>
                  </td>
              </tr>

              <!-- Row 6 -->
              <tr>
                  <td>6.</td>
                  <td><strong>Sistem Penyejuk Ikan </strong> <br>(RSW / <em>flake Ice</em> /
                      <em>deep freezer)</em>
                  </td>
                  <td>
                      <textarea name="patuh_16" class="form-control" placeholder="Kepatuhan Sistem Penyejuk Ikan" required>{{ old('patuh_16', optional($hobReport)->patuh_16) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_16" class="form-control" placeholder="Catatan Sistem Penyejuk Ikan">{{ old('catat_16', optional($hobReport)->catat_16) }}</textarea>
                  </td>
              </tr>

              <!-- Row 7 -->
              <tr>
                  <td>7.</td>
                  <td><strong>Kawasan Pengendalian Ikan dicat dengan cat ‘<em>epoxy food
                              grade</em>’ atau cat ‘<em>suitable for drinking water</em>’ dan
                          dilengkapi dengan struktur pelindung </strong></td>
                  <td>
                      <textarea name="patuh_17" class="form-control" placeholder="Kepatuhan Kawasan Pengendalian Ikan" required>{{ old('patuh_17', optional($hobReport)->patuh_17) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_17" class="form-control" placeholder="Catatan Kawasan Pengendalian Ikan">{{ old('catat_17', optional($hobReport)->catat_17) }}</textarea>
                  </td>
              </tr>

              <!-- Row 8 -->
              <tr>
                  <td>8.</td>
                  <td><strong>Pengasingan di antara kawasan petak ikan dan dek kemudi / enjin
                      </strong> <br>(bendul / <em>coaming)</em></td>
                  <td>
                      <textarea name="patuh_18" class="form-control" placeholder="Kepatuhan Pengasingan" required>{{ old('patuh_18', optional($hobReport)->patuh_18) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_18" class="form-control" placeholder="Catatan Pengasingan">{{ old('catat_18', optional($hobReport)->catat_18) }}</textarea>
                  </td>
              </tr>

              <!-- Row 9 -->
              <tr>
                  <td>9.</td>
                  <td><strong>Tempat Penyimpanan peralatan dan bahan kimia</strong></td>
                  <td>
                      <textarea name="patuh_19" class="form-control" placeholder="Kepatuhan Tempat Penyimpanan" required>{{ old('patuh_19', optional($hobReport)->patuh_19) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_19" class="form-control" placeholder="Catatan Tempat Penyimpanan">{{ old('catat_19', optional($hobReport)->catat_19) }}</textarea>
                  </td>
              </tr>

              <!-- Row 10 -->
              <tr>
                  <td>10.</td>
                  <td><strong>Kemudahan bekalan simpanan air tawar</strong></td>
                  <td>
                      <textarea name="patuh_110" class="form-control" placeholder="Kepatuhan Kemudahan" required>{{ old('patuh_110', optional($hobReport)->patuh_110) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_110" class="form-control" placeholder="Catatan Kemudahan">{{ old('catat_110', optional($hobReport)->catat_110) }}</textarea>
                  </td>
              </tr>

              <!-- Row 11 -->
              <tr>
                  <td>11.</td>
                  <td><strong>Ruang Memasak</strong></td>
                  <td>
                      <textarea name="patuh_111" class="form-control" placeholder="Kepatuhan Ruang Memasak" required>{{ old('patuh_111', optional($hobReport)->patuh_111) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_111" class="form-control" placeholder="Catatan Ruang Memasak">{{ old('catat_111', optional($hobReport)->catat_111) }}</textarea>
                  </td>
              </tr>

              <!-- Row 12 -->
              <tr>
                  <td>12.</td>
                  <td><strong>Papan Tunda yang tidak mudah berkarat</strong></td>
                  <td>
                      <textarea name="patuh_112" class="form-control" placeholder="Kepatuhan Papan Tunda" required>{{ old('patuh_112', optional($hobReport)->patuh_112) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_112" class="form-control" placeholder="Catatan Papan Tunda">{{ old('catat_112', optional($hobReport)->catat_112) }}</textarea>
                  </td>
              </tr>

              <!-- Row 13 -->
              <tr>
                  <td>13.</td>
                  <td><strong>Lampu yang bertutup</strong></td>
                  <td>
                      <textarea name="patuh_113" class="form-control" placeholder="Kepatuhan Lampu" required>{{ old('patuh_113', optional($hobReport)->patuh_113) }}</textarea>
                  </td>
                  <td>
                      <textarea name="catat_113" class="form-control" placeholder="Catatan Lampu">{{ old('catat_113', optional($hobReport)->catat_113) }}</textarea>
                  </td>
              </tr>

          </tbody>
      </table>
  </div>
