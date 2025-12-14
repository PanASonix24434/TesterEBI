  <input type="hidden" name="inspection_tab" value="inspection_engine">

  <div class="mb-3">
      <h5 class="mb-0">Butiran Enjin</h5>
      <small class="text-muted">Sila lengkapkan maklumat enjin vesel di bawah.</small>
      <hr>

      <table class="table-bordered mb-0 table align-middle">
          <tbody>
              <tr>
                  <td class="col-md-3 table-primary">Jenama</td>
                  <td>
                      <select name="engine_brand" class="form-control">
                          <option selected disabled>Sila pilih</option>
                          <option value="Honda">Honda</option>
                          <option value="Yamaha">Yamaha</option>
                          <option value="Others">Lain-lain</option>
                      </select>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Model</td>
                  <td><input class="form-control" type="text" name="engine_model" placeholder="Model"></td>
              </tr>
              <tr>
                  <td class="table-primary">Kuasa Kuda</td>
                  <td><input class="form-control" type="number" step="0.01" name="horsepower" placeholder="Kuasa Kuda"></td>
              </tr>
              <tr>
                  <td class="table-primary">No. Enjin</td>
                  <td><input class="form-control" type="text" name="engine_no" placeholder="No. Enjin"></td>
              </tr>
              <tr>
                  <td class="table-primary">Turbo</td>
                  <td>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="turbo_ada" name="has_turbo" value="1" class="form-check-input">
                          <label class="form-check-label" for="turbo_ada">Ada</label>
                      </div>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="turbo_tiada" name="has_turbo" value="0" class="form-check-input">
                          <label class="form-check-label" for="turbo_tiada">Tiada</label>
                      </div>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Keadaan Enjin</td>
                  <td>
                      <div class="form-check form-check-inline">
                          <input type="radio" name="is_brand_new" value="1" class="form-check-input">
                          <label class="form-check-label">Baru</label>
                      </div>
                      <div class="form-check form-check-inline">
                          <input type="radio" name="is_brand_new" value="0" class="form-check-input">
                          <label class="form-check-label">Terpakai</label>
                      </div>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Penandaan Enjin Vesel (PEV)</td>
                  <td>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="pev_ada" name="engine_pev" value="1" class="form-check-input">
                          <label class="form-check-label" for="pev_ada">Ada</label>
                      </div>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="pev_tiada" name="engine_pev" value="0" class="form-check-input">
                          <label class="form-check-label" for="pev_tiada">Tiada</label>
                      </div>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">No. PEV</td>
                  <td><input class="form-control" type="text" id="engine_pev_no" name="engine_pev_no" placeholder="No. PEV"></td>
              </tr>
              <tr>
                  <td class="table-primary">Tangki Minyak</td>
                  <td>
                      <div class="row">
                          <div class="col-md-4"><input class="form-control" type="number" step="1" name="fueltank_unit" placeholder="Unit">
                          </div>
                          <div class="col-md-8"><input class="form-control" type="number" step="0.01" name="fueltank_capacity"
                                  placeholder="Liter"></div>
                      </div>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Generator</td>
                  <td>
                      <div class="row">
                          <div class="col-md-4"><input class="form-control" type="number" step="0.01" name="generator_hp" placeholder="k.k">
                          </div>
                          <div class="col-md-8"><input class="form-control" type="number" step="0.01" name="generator_power"
                                  placeholder="kW"></div>
                      </div>
                  </td>
              </tr>
          </tbody>
      </table>
  </div>

  <div class="mb-3">
      <h5 class="mb-0">Gambar Enjin</h5>
      <small class="text-muted">Sila muat naik gambar enjin dan komponen berkaitan.</small>
      <hr>

      <table class="table-bordered mb-0 table align-middle">
          <tbody>
              <tr>
                  <td class="col-md-4 table-primary">Gambar Enjin <span class="text-danger">*</span></td>
                  <td>
                      <input type="file" class="form-control" name="engine_pic_path" accept=".jpg,.jpeg,.png,.pdf" required>
                      <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Gambar No. Enjin <span class="text-danger">*</span></td>
                  <td>
                      <input type="file" class="form-control" name="engine_no_pic_path" accept=".jpg,.jpeg,.png,.pdf" required>
                      <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                  </td>
              </tr>
              <tr id="pev_pic_group">
                  <td class="table-primary">Gambar Penanda Enjin Vesel (PEV)</td>
                  <td>
                      <input type="file" class="form-control" id="engine_pev_no_pic_path" name="engine_pev_no_pic_path"
                          accept=".jpg,.jpeg,.png,.pdf">
                      <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                  </td>
              </tr>
              <tr id="turbo_pic_group">
                  <td class="table-primary">Gambar Turbo</td>
                  <td>
                      <input type="file" class="form-control" id="engine_turbo_pic_path" name="engine_turbo_pic_path"
                          accept=".jpg,.jpeg,.png,.pdf">
                      <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Gambar Generator</td>
                  <td>
                      <input type="file" class="form-control" name="engine_generator_pic_path" accept=".jpg,.jpeg,.png,.pdf">
                      <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                  </td>
              </tr>
          </tbody>
      </table>
  </div>
