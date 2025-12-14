<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="inspection-keselamatan" role="tabpanel" aria-labelledby="inspection-keselamatan-tab">
    

    <form id="maklumat_keselamatan" action="POST">
        <input type="hidden" name="form_type" value="maklumat_keselamatan">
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
                        <thead>
                            <tr class="table-primary">
                                <th>Alatan</th>
                                <th>Status</th>
                                <th>Kuantiti</th>
                                <th>Keadaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="table-primary">Jaket keselamatan</td>
                                <td>
                                    <select class="form-select select2bs5" name="jaket_keselamatan[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionSecurity?->jaket_keselamatan['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionSecurity?->jaket_keselamatan['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="jaket_keselamatan_status_error" class="text-danger" role="alert">
                                        @error('jaket_keselamatan.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="jaket_keselamatan[kuantiti]" min="0" value="{{ $form?->InspectionSecurity?->jaket_keselamatan['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="jaket_keselamatan_kuantiti_error" class="text-danger" role="alert">
                                        @error('jaket_keselamatan.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="jaket_keselamatan[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $form?->InspectionSecurity?->jaket_keselamatan['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $form?->InspectionSecurity?->jaket_keselamatan['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="jaket_keselamatan_keadaan_error" class="text-danger" role="alert">
                                        @error('jaket_keselamatan.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">Boya keselamatan</td>
                                <td>
                                    <select class="form-select select2bs5" name="boya_keselamatan[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionSecurity?->boya_keselamatan['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionSecurity?->boya_keselamatan['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="boya_keselamatan_status_error" class="text-danger" role="alert">
                                        @error('boya_keselamatan.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="boya_keselamatan[kuantiti]" min="0" value="{{ $form?->InspectionSecurity?->boya_keselamatan['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="boya_keselamatan_kuantiti_error" class="text-danger" role="alert">
                                        @error('boya_keselamatan.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="boya_keselamatan[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $form?->InspectionSecurity?->boya_keselamatan['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $form?->InspectionSecurity?->boya_keselamatan['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="boya_keselamatan_keadaan_error" class="text-danger" role="alert">
                                        @error('boya_keselamatan.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">Alat pemadam api</td>
                                <td>
                                    <select class="form-select select2bs5" name="alat_pemadam_api[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionSecurity?->alat_pemadam_api['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionSecurity?->alat_pemadam_api['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="alat_pemadam_api_status_error" class="text-danger" role="alert">
                                        @error('alat_pemadam_api.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="alat_pemadam_api[kuantiti]" min="0" value="{{ $form?->InspectionSecurity?->alat_pemadam_api['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="alat_pemadam_api_kuantiti_error" class="text-danger" role="alert">
                                        @error('alat_pemadam_api.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="alat_pemadam_api[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $form?->InspectionSecurity?->alat_pemadam_api['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $form?->InspectionSecurity?->alat_pemadam_api['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="alat_pemadam_api_keadaan_error" class="text-danger" role="alert">
                                        @error('alat_pemadam_api.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">Raket keselamatan<br><small>(Untuk Vesel Zon C3 sahaja)</td>
                                <td>
                                    <select class="form-select select2bs5" name="rakit_keselamatan[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionSecurity?->rakit_keselamatan['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionSecurity?->rakit_keselamatan['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="rakit_keselamatan_status_error" class="text-danger" role="alert">
                                        @error('rakit_keselamatan.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="rakit_keselamatan[kuantiti]" min="0" value="{{ $form?->InspectionSecurity?->rakit_keselamatan['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="rakit_keselamatan_kuantiti_error" class="text-danger" role="alert">
                                        @error('rakit_keselamatan.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="rakit_keselamatan[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $form?->InspectionSecurity?->rakit_keselamatan['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $form?->InspectionSecurity?->rakit_keselamatan['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="rakit_keselamatan_keadaan_error" class="text-danger" role="alert">
                                        @error('rakit_keselamatan.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">Radio Wireless</td>
                                <td>
                                    <select class="form-select select2bs5" name="radio_wireless[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionSecurity?->radio_wireless['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionSecurity?->radio_wireless['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="radio_wireless_status_error" class="text-danger" role="alert">
                                        @error('radio_wireless.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="radio_wireless[kuantiti]" min="0" value="{{ $form?->InspectionSecurity?->radio_wireless['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="radio_wireless_kuantiti_error" class="text-danger" role="alert">
                                        @error('radio_wireless.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="radio_wireless[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $form?->InspectionSecurity?->radio_wireless['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $form?->InspectionSecurity?->radio_wireless['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="radio_wireless_keadaan_error" class="text-danger" role="alert">
                                        @error('radio_wireless.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">Gambar Jaket Keselamatan</td>
                                <td colspan="3">
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_jaket_keselamatan','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_jaket_keselamatan']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_jaket_keselamatan" class="file-label">Pilih Fail</label>
                                        <span id="gambar_jaket_keselamatan_text" class="file-text">Tiada Fail Dipilih</span>
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
                                        <input type="file" id="gambar_jaket_keselamatan" name="gambar_jaket_keselamatan" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_jaket_keselamatan_error" class="text-danger" role="alert">
                                            @error('gambar_jaket_keselamatan')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Gambar Raket Keselamatan<br><small>(Untuk Vesel Zon C3 sahaja)</small></td>
                                <td colspan="3">
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_raket_keselamatan','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_raket_keselamatan']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_raket_keselamatan" class="file-label">Pilih Fail</label>
                                        <span id="gambar_raket_keselamatan_text" class="file-text">Tiada Fail Dipilih</span>
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
                                        <input type="file" id="gambar_raket_keselamatan" name="gambar_raket_keselamatan" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_raket_keselamatan_error" class="text-danger" role="alert">
                                            @error('gambar_raket_keselamatan')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Gambar Alat Pemadam Api</td>
                                <td colspan="3">
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_alat_pemadam_api','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_alat_pemadam_api']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_alat_pemadam_api" class="file-label">Pilih Fail</label>
                                        <span id="gambar_alat_pemadam_api_text" class="file-text">Tiada Fail Dipilih</span>
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
                                        <input type="file" id="gambar_alat_pemadam_api" name="gambar_alat_pemadam_api" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_alat_pemadam_api_error" class="text-danger" role="alert">
                                            @error('gambar_alat_pemadam_api')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </form>
    @if(!$readonly)
        <div class="d-flex justify-content-center gap-3 mt-4">
            <button type="button" class="btn btn-info btn-sm" onclick="nextTab('{{$prevtab}}')">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')"> 
                    Teruskan <i class="fas fa-arrow-right"></i>                    
            </button>
            
        </div>
    @endif
</div>
