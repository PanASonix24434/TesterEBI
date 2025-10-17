<div class="tab-pane fade show active" id="user" role="tabpanel" aria-labelledby="user-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Butiran Permohonan Untuk Mendapatkan Lesen Bagi Membeli Benih Kerang</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="mb-6">
                <label for="vessel" class="form-label">Vessel:</label>         
                <input type="text" class="form-control"
                    value="{{ optional($form)->vessel->vessel_no }}"
                    name="vessel" id="vessel" readonly>

            </div>    
        </div>
        <div class="col-6">
            <div class="mb-3">
                <label for="shell_type" class="form-label">1. Jenis Kerang Yang Diambik : </label>
                <div>
                    <div class="form-check form-check">
                        <input class="form-check-input" type="radio" name="shell_type" id="benih_kerang_kultur" value="benih_kerang_kultur" 
                            {{ old('shell_type', $form?->shell_type) == 'benih_kerang_kultur' ? 'checked' : '' }} disabled>
                        <label class="form-check-label" for="benih_kerang_kultur">Benih Kerang Kultur</label>
                    </div>
                    <div class="form-check form-check">
                        <input class="form-check-input" type="radio" name="shell_type" id="kerang_dewasa_kultur" value="kerang_dewasa_kultur" 
                            {{ old('shell_type', $form?->shell_type) == 'kerang_dewasa_kultur' ? 'checked' : '' }} disabled>
                        <label class="form-check-label" for="kerang_dewasa_kultur">Kerang Dewasa Kultur</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="mb-3">
                <label for="item_type" class="form-label">2. Jenis Peralatan : </label>
                <div >
                    <div class="form-check form-check">
                        <input class="form-check-input" type="radio" name="item_type" id="item_type_mekanikal" value="mekanikal"
                            {{ old('item_type', $form?->item_type) == 'mekanikal' ? 'checked' : '' }} disabled>
                        <label class="form-check-label" for="item_type_mekanikal">Peralatan Mekanikal</label>
                    </div>
                    <div class="form-check form-check">
                        <input class="form-check-input" type="radio" name="item_type" id="item_type_tangguk_bergalah" value="tangguk_bergalah"
                            {{ old('item_type', $form?->item_type) == 'tangguk_bergalah' ? 'checked' : '' }} disabled>
                        <label class="form-check-label" for="item_type_tangguk_bergalah">Tangguk Bergalah</label>
                    </div>
                </div>
                <span id="item_type_error" class="text-danger" role="alert">
                    @error('item_type')
                            <strong>{{ $message }}</strong>
                    @enderror  
                </span>
            </div>
        </div>
        <div class="col-6">
            <!-- User FullName -->
            <div class="mb-3">
                <label for="name" class="form-label">3. Nama Pemilik Sistem Kultur Laut (SKL) : </label>
                <input type="text" id="name" name="name" class="form-control" style="text-transform: uppercase" value="{{$form->user->name}}" readonly />
                <span id="name_error" class="text-danger" role="alert">
                    @error('name')
                        <strong>{{ $message }}</strong>
                    @enderror   
                </span>
            </div>
                                             
        </div>
        <div class="col-6">
            <!-- ICNo -->
            <div class="mb-3">
                <label for="nomborkp" class="form-label">4. Nombor KP / Pendaftaran Syarikat : </label>
                <input type="text" id="name" name="nomborkp" class="form-control" style="text-transform: uppercase" value="{{$form->user->username}}" readonly />
                <span id="nomborkp_error" class="text-danger" role="alert">
                    @error('nomborkp')
                            <strong>{{ $message }}</strong>
                    @enderror  
                </span>
            </div>
        </div>
        <div class="col-12">                                                
            <div class="mb-3">
                <label for="kawasan_pendaratan" class="form-label">5. Kawasan Pendaratan Kerang : </label>
                <input type="text" id="name" name="kawasan_pendaratan" class="form-control" style="text-transform: uppercase" value="{{$form?->kawasan_pendaratan}}" disabled/>
                <span id="kawasan_pendaratan_error" class="text-danger" role="alert">
                    @error('kawasan_pendaratan')
                            <strong>{{ $message }}</strong>
                    @enderror  
                </span>
            </div>
        </div>

        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Butiran Maklumat Sistem Kultur Laut (SKL)</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="mb-3">
                    <label for="nomborlesen" class="form-label">6. No Lesen SKL : </label>
                    <input type="text" id="nomborlesen" name="nomborlesen" class="form-control" style="text-transform: uppercase" value="{{$form?->skl_license_no}}" disabled />
                    <span id="nomborlesen_error" class="text-danger" role="alert">
                        @error('nomborlesen')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-3">
                    <label for="tarikhlesen" class="form-label">7. Tarikh Lesen Dikeluarkan : </label>
                    <div class="input-group " >
                        <input type="text" name="tarikhlesen" class="form-control datepicker" id="tarikhlesen" value="{{$form?->skl_license_date->format('d/m/Y')}}" placeholder="DD/MM/YYYY" disabled>
                        <label class="input-group-text" for="tarikhlesen"><i class="bi bi-calendar"></i></label>
                    </div>
                    <span id="tarikhlesen_error" class="text-danger" role="alert">
                        @error('tarikhlesen')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                <div class="mb-3">
                    <label for="tariktamat" class="form-label">8. Tarikh Tamat SKL : </label>
                    <div class="input-group" >
                        <input type="text" name="tariktamat" class="form-control datepicker" id="tariktamat" placeholder="DD/MM/YYYY" value="{{$form?->skl_expiry_date->format('d/m/Y')}}" disabled>
                        <label class="input-group-text" for="tariktamat"><i class="bi bi-calendar"></i></label>
                    </div>   
                    <span id="tariktamat_error" class="text-danger" role="alert">
                        @error('tariktamat')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span>                                                             
                </div>
            </div>
            <div class="col-6">
                <div class="mb-3">
                    <label for="lesentol" class="form-label">9. Lesen Tol : </label>
                    <input type="text" id="lesentol" name="lesentol" class="form-control" style="text-transform: uppercase" value="{{$form?->license_tol}}" disabled />
                    <span id="lesentol_error" class="text-danger" role="alert">
                        @error('lesentol')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-info btn-sm" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
       
        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('project-tab')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
        
    </div>
</div>