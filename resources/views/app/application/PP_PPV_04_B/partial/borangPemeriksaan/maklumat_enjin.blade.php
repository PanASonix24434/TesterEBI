  <div class="mb-3">
      <h5 class="mb-0">Butiran Enjin</h5>
      <small class="text-muted">Sila lengkapkan maklumat enjin vesel di bawah.</small>
      <hr>

      @php
          $engineBrand = old('engine_brand', optional($report)->engine_brand);
          $hasTurbo = old('has_turbo', optional($report)->has_turbo);
          $isBrandNew = old('is_brand_new', optional($report)->is_brand_new);
          $enginePev = old('engine_pev', optional($report)->engine_pev);
      @endphp

      <table class="table-bordered mb-0 table align-middle">
          <tbody>
              <tr>
                  <td class="col-md-3 table-primary">Jenama</td>
                  <td>
                      <select name="engine_brand" class="form-control">
                          <option disabled {{ $engineBrand ? '' : 'selected' }}>Sila pilih</option>
                          <option value="Honda" {{ $engineBrand === 'Honda' ? 'selected' : '' }}>Honda</option>
                          <option value="Yamaha" {{ $engineBrand === 'Yamaha' ? 'selected' : '' }}>Yamaha</option>
                          <option value="Others" {{ $engineBrand === 'Others' ? 'selected' : '' }}>Lain-lain</option>
                      </select>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Model</td>
                  <td><input class="form-control" type="text" name="engine_model" placeholder="Model" value="{{ old('engine_model', optional($report)->engine_model) }}"></td>
              </tr>
              <tr>
                  <td class="table-primary">Kuasa Kuda</td>
                  <td><input class="form-control" type="number" step="0.01" name="horsepower" placeholder="Kuasa Kuda" value="{{ old('horsepower', optional($report)->horsepower) }}"></td>
              </tr>
              <tr>
                  <td class="table-primary">No. Enjin</td>
                  <td><input class="form-control" type="text" name="engine_no" placeholder="No. Enjin" value="{{ old('engine_no', optional($report)->engine_no) }}"></td>
              </tr>
              <tr>
                  <td class="table-primary">Turbo</td>
                  <td>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="turbo_ada" name="has_turbo" value="1" class="form-check-input" {{ (string) $hasTurbo === '1' ? 'checked' : '' }}>
                          <label class="form-check-label" for="turbo_ada">Ada</label>
                      </div>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="turbo_tiada" name="has_turbo" value="0" class="form-check-input" {{ (string) $hasTurbo === '0' ? 'checked' : '' }}>
                          <label class="form-check-label" for="turbo_tiada">Tiada</label>
                      </div>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Keadaan Enjin</td>
                  <td>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="brand_new" name="is_brand_new" value="1" class="form-check-input" {{ (string) $isBrandNew === '1' ? 'checked' : '' }}>
                          <label class="form-check-label" for="brand_new">Baru</label>
                      </div>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="brand_used" name="is_brand_new" value="0" class="form-check-input" {{ (string) $isBrandNew === '0' ? 'checked' : '' }}>
                          <label class="form-check-label" for="brand_used">Terpakai</label>
                      </div>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Penandaan Enjin Vesel (PEV)</td>
                  <td>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="pev_ada" name="engine_pev" value="1" class="form-check-input" {{ (string) $enginePev === '1' ? 'checked' : '' }}>
                          <label class="form-check-label" for="pev_ada">Ada</label>
                      </div>
                      <div class="form-check form-check-inline">
                          <input type="radio" id="pev_tiada" name="engine_pev" value="0" class="form-check-input" {{ (string) $enginePev === '0' ? 'checked' : '' }}>
                          <label class="form-check-label" for="pev_tiada">Tiada</label>
                      </div>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">No. PEV</td>
                  <td><input class="form-control" type="text" id="engine_pev_no" name="engine_pev_no" placeholder="No. PEV" value="{{ old('engine_pev_no', optional($report)->engine_pev_no) }}"></td>
              </tr>
              <tr>
                  <td class="table-primary">Tangki Minyak</td>
                  <td>
                      <div class="row">
                          <div class="col-md-4"><input class="form-control" type="number" step="1" name="fueltank_unit" placeholder="Unit" value="{{ old('fueltank_unit', optional($report)->fueltank_unit) }}">
                          </div>
                          <div class="col-md-8"><input class="form-control" type="number" step="0.01" name="fueltank_capacity"
                                  placeholder="Liter" value="{{ old('fueltank_capacity', optional($report)->fueltank_capacity) }}"></div>
                      </div>
                  </td>
              </tr>
              <tr>
                  <td class="table-primary">Generator</td>
                  <td>
                      <div class="row">
                          <div class="col-md-4"><input class="form-control" type="number" step="0.01" name="generator_hp" placeholder="k.k" value="{{ old('generator_hp', optional($report)->generator_hp) }}">
                          </div>
                          <div class="col-md-8"><input class="form-control" type="number" step="0.01" name="generator_power"
                                  placeholder="kW" value="{{ old('generator_power', optional($report)->generator_power) }}"></div>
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

      @php
          $engineFiles = [
              'engine_pic_path' => 'Gambar Enjin',
              'engine_no_pic_path' => 'Gambar No. Enjin',
              'engine_pev_no_pic_path' => 'Gambar Penanda Enjin Vesel (PEV)',
              'engine_turbo_pic_path' => 'Gambar Turbo',
              'engine_generator_pic_path' => 'Gambar Generator',
          ];
      @endphp

      <table class="table-bordered mb-0 table align-middle">
          <tbody>
              @foreach ($engineFiles as $field => $label)
                  @php
                      $existingPath = optional($report)->{$field};
                      $isRequired = in_array($field, ['engine_pic_path', 'engine_no_pic_path']) && ! $existingPath;
                  @endphp
                  <tr>
                      <td class="col-md-4 table-primary">{{ $label }}
                          @if (in_array($field, ['engine_pic_path', 'engine_no_pic_path']))
                              <span class="text-danger">*</span>
                          @endif
                      </td>
                      <td>
                          <input type="file" class="form-control" name="{{ $field }}"
                              accept=".jpg,.jpeg,.png,.pdf" @if($isRequired) required @endif>
                          <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                          @if ($existingPath)
                              <div class="mt-2">
                                  <a href="{{ asset('storage/' . $existingPath) }}" target="_blank">Lihat fail yang dimuat naik</a>
                              </div>
                          @endif
                      </td>
                  </tr>
              @endforeach
          </tbody>
      </table>
  </div>
