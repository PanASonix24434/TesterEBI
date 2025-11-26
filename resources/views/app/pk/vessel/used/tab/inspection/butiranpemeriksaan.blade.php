<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="inspection-butiran" role="tabpanel" aria-labelledby="inspection-butiran-tab">
    

    <form id="maklumat_butiran" action="POST">
        <input type="hidden" name="form_type" value="maklumat_butiran">
        <div class="row">

            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">Peralatan keselamatan</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td>Keadaan Vesel</td>
                                <td>
                                    <select class="form-select select2bs5" name="keadaan_vesel" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $form?->InspectionItem?->keadaan_vesel == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Tidak Baik" {{ $form?->InspectionItem?->keadaan_vesel == 'Tidak Baik' ? 'selected' : '' }}>Tidak Baik</option>
                                    </select>
                                    <span id="keadaan_vesel_error" class="text-danger" role="alert">
                                        @error('keadaan_vesel')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Asal Vesel</td>
                                <td>
                                    <select class="form-select select2bs5" name="asal_vesel" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->asal_vesel == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->asal_vesel == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="asal_vesel_error" class="text-danger" role="alert">
                                        @error('asal_vesel')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Jenis Kulit</td>
                                <td>
                                    <select class="form-select select2bs5" name="jenis_kulit" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->jenis_kulit == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->jenis_kulit == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="jenis_kulit_error" class="text-danger" role="alert">
                                        @error('jenis_kulit')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Vesel (Jenis Vesel)</td>
                                <td>
                                    <select class="form-select select2bs5" name="jenis_vesel" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->jenis_vesel == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->jenis_vesel == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="jenis_vesel_error" class="text-danger" role="alert">
                                        @error('jenis_vesel')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Tarikh Pemeriksaan</td>
                                <td>
                                    <input type="text" class="form-control datepicker" name="tarikh_pemeriksaan" value="{{ $form?->InspectionItem?->tarikh_pemeriksaan ?? now()->format('d/m/Y') }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="tarikh_pemeriksaan_error" class="text-danger" role="alert">
                                        @error('tarikh_pemeriksaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Lokasi</td>
                                <td>
                                    <input type="text" class="form-control" name="lokasi" value="{{ $form?->InspectionItem?->lokasi }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="lokasi_error" class="text-danger" role="alert">
                                        @error('lokasi')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Borang Kehadiran</td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'borang_kehadiran','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'borang_kehadiran']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="borang_kehadiran" class="file-label">Pilih Fail</label>
                                        <span id="borang_kehadiran_text" class="file-text">Tiada Fail Dipilih</span>
                                        <input type="file" id="borang_kehadiran" name="borang_kehadiran" accept="image/*" onchange="showFileName(this)">
                                        <span id="borang_kehadiran_error" class="text-danger" role="alert">
                                            @error('borang_kehadiran')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                    
                                </td>
                            </tr>
                            <tr>
                                <td>Gambar Vesel Semasa Pemeriksaan</td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_vesel','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_vesel']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_vesel" class="file-label">Pilih Fail</label>
                                        <span id="gambar_vesel_text" class="file-text">Tiada Fail Dipilih</span>
                                        <input type="file" id="gambar_vesel" name="gambar_vesel" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_vesel_error" class="text-danger" role="alert">
                                            @error('gambar_vesel')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Gambar Pemeriksaan Dan Pemilik</td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'borang_kehadiran','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'borang_kehadiran']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_pemeriksa" class="file-label">Pilih Fail</label>
                                        <span id="gambar_pemeriksa_text" class="file-text">Tiada Fail Dipilih</span>
                                        <input type="file" id="gambar_pemeriksa" name="gambar_pemeriksa" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_pemeriksa_error" class="text-danger" role="alert">
                                            @error('gambar_pemeriksa')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Keputusan Pemeriksaan</td>
                                <td>
                                    <select class="form-select select2bs5" name="keputusan_pemeriksaan" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="FA_PATUH_SYARAT" {{ $form?->InspectionItem?->keputusan_pemeriksaan == 'FA_PATUH_SYARAT' ? 'selected' : '' }}>Mematuhi Syarat</option>
                                        <option value="FA_TIDAK_PATUH_SYARAT" {{ $form?->InspectionItem?->keputusan_pemeriksaan == 'FA_TIDAK_PATUH_SYARAT' ? 'selected' : '' }}>Tidak Mematuhi Syarat</option>
                                    </select>
                                    <span id="keputusan_pemeriksaan_error" class="text-danger" role="alert">
                                        @error('keputusan_pemeriksaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
   
        @if(!$readonly)
            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="button" class="btn btn-info btn-sm" onclick="nextTab('inspection-keselamatan-tab')">
                    <i class="fas fa-arrow-left"></i> Kembali
                </button>
                
                <button type="submit" class="btn btn-secondary btn-sm" onclick="submitForm(event)" value="3">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <button type="submit" class="btn btn-success btn-sm" onclick="submitForm(event,'submit')" value="3">
                    <i class="fas fa-save"></i> Simpan & Hantar
                </button>          
            </div>
        @endif
    </form>
</div>