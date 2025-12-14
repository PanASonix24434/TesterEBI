<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="inspection-enjin" role="tabpanel" aria-labelledby="inspection-enjin-tab">
    

    <form id="maklumat_enjin" action="POST">
        <input type="hidden" name="form_type" value="maklumat_enjin">
        <div class="row">

            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">Maklumat Enjin</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Spesifikasi</th>
                                <th>Semasa Diperiksa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="table-primary"> Jenama<span class="text-danger">*</span> </td>
                                <td>
                                    <select class="form-select select2bs5" id="jenama_enjin" name="maklumat_enjin[jenama]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Test" {{ ($inspection?->Engine?->maklumat_enjin['jenama']) == 'Test' ? 'selected' : '' }}>Test</option>
                                    </select>
                                    <span id="maklumat_enjin_jenama_error" class="text-danger" role="alert">
                                        @error('maklumat_enjin.jenama')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Model<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" id="model_enjin" name="maklumat_enjin[model]" value="{{ $inspection?->Engine?->maklumat_enjin['model'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="maklumat_enjin_model_error" class="text-danger" role="alert">
                                        @error('maklumat_enjin.model')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Turbo<span class="text-danger">*</span></td>
                                <td>
                                    <select class="form-select select2bs5" id="turbo_enjin" name="maklumat_enjin[turbo]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ ($inspection?->Engine?->maklumat_enjin['turbo']) == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ ($inspection?->Engine?->maklumat_enjin['turbo']) == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="maklumat_enjin_turbo_error" class="text-danger" role="alert">
                                        @error('maklumat_enjin.turbo')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Kuasa Kuda (hp)<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" id="kuasa_kuda" name="maklumat_enjin[kuasa_kuda]" value="{{ $inspection?->Engine?->maklumat_enjin['kuasa_kuda'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="maklumat_enjin_kuasa_kuda_error" class="text-danger" role="alert">
                                        @error('maklumat_enjin.kuasa_kuda')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">No. Enjin<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" id="no_enjin" name="maklumat_enjin[no_enjin]" value="{{ $inspection?->Engine?->maklumat_enjin['no_enjin'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="maklumat_enjin_no_enjin_error" class="text-danger" role="alert">
                                        @error('maklumat_enjin.no_enjin')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Penandaaan Enjin Vesel (PEV)<span class="text-danger">*</span></td>
                                <td>
                                    <select class="form-select select2bs5" id="penandaan_enjin_vesel" name="maklumat_enjin[penandaan_enjin_vesel]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ ($inspection?->Engine?->maklumat_enjin['penandaan_enjin_vesel'] ) == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ ($inspection?->Engine?->maklumat_enjin['penandaan_enjin_vesel']) == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="maklumat_enjin_penandaan_enjin_vesel_error" class="text-danger" role="alert">
                                        @error('maklumat_enjin.penandaan_enjin_vesel')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">No. Pev<span class="text-danger">*</span></td>
                                <td>
                                    <input type="text" class="form-control" id="no_pev" name="maklumat_enjin[no_pev]" value="{{ $inspection?->Engine?->maklumat_enjin['no_pev'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="maklumat_enjin_no_pev_error" class="text-danger" role="alert">
                                        @error('maklumat_enjin.no_pev')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">Gambar Enjin</label>
                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered align-middle">
                        <tbody>
                            <tr>
                                <td style="width: 30%;" class="table-primary">Gambar Enjin<span class="text-danger">*</span></td>
                                <td style="width: 70%;">
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_enjin[enjin]','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_enjin[enjin]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_enjin_enjin" class="file-label">Pilih Fail</label>
                                        <span id="gambar_enjin_enjin_text" class="file-text">Tiada Fail Dipilih</span>
                                        <small class="text-muted d-block">
                                            Format dibenarkan: JPG, PNG. Maksimum 10MB.
                                        </small>
                                        <input type="file" id="gambar_enjin_enjin" name="gambar_enjin[enjin]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_enjin_enjin_error" class="text-danger" role="alert">
                                            @error('gambar_enjin.enjin')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Gambar No Enjin<span class="text-danger">*</span></td>
                                <td>
                                     @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_enjin[no_enjin]','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_enjin[no_enjin]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_enjin_no_enjin" class="file-label">Pilih Fail</label>
                                        <span id="gambar_enjin_no_enjin_text" class="file-text">Tiada Fail Dipilih</span>
                                        <small class="text-muted d-block">
                                            Format dibenarkan: JPG, PNG. Maksimum 10MB.
                                        </small>
                                        <input type="file" id="gambar_enjin_no_enjin" name="gambar_enjin[no_enjin]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_enjin_no_enjin_error" class="text-danger" role="alert">
                                            @error('gambar_enjin.no_enjin')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Gambar Penandaan Enjin Vesel (PEV)<span class="text-danger">*</span></td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_enjin[penandaan_enjin_vesel]','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_enjin[penandaan_enjin_vesel]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_enjin_penandaan_enjin_vesel" class="file-label">Pilih Fail</label>
                                        <span id="gambar_enjin_penandaan_enjin_vesel_text" class="file-text">Tiada Fail Dipilih</span>
                                        <small class="text-muted d-block">
                                            Format dibenarkan: JPG, PNG. Maksimum 10MB.
                                        </small>
                                        <input type="file" id="gambar_enjin_penandaan_enjin_vesel" name="gambar_enjin[penandaan_enjin_vesel]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_enjin_penandaan_enjin_vesel_error" class="text-danger" role="alert">
                                            @error('gambar_enjin.penandaan_enjin_vesel')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif  
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Gambar Turbo<span class="text-danger">*</span></td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_enjin[gambar_turbo]','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_enjin[gambar_turbo]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_enjin_gambar_turbo" class="file-label">Pilih Fail</label>
                                        <span id="gambar_enjin_gambar_turbo_text" class="file-text">Tiada Fail Dipilih</span>
                                        <small class="text-muted d-block">
                                            Format dibenarkan:  JPG, PNG. Maksimum 10MB.
                                        </small>
                                        <input type="file" id="gambar_enjin_gambar_turbo" name="gambar_enjin[gambar_turbo]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_enjin_gambar_turbo_error" class="text-danger" role="alert">
                                            @error('gambar_enjin.gambar_turbo')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">Gambar Generator<span class="text-danger">*</span></td>
                                <td>
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_enjin[gambar_generator]','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_enjin[gambar_generator]']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_enjin_gambar_generator" class="file-label">Pilih Fail</label>
                                        <span id="gambar_enjin_gambar_generator_text" class="file-text">Tiada Fail Dipilih</span>
                                        <small class="text-muted d-block">
                                            Format dibenarkan: JPG, PNG. Maksimum 10MB.
                                        </small>
                                        <input type="file" id="gambar_enjin_gambar_generator" name="gambar_enjin[gambar_generator]" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_enjin_gambar_generator_error" class="text-danger" role="alert">
                                            @error('gambar_enjin.gambar_generator')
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
