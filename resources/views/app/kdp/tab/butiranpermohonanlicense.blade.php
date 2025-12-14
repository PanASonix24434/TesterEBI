 <div class="tab-pane fade show active" id="user" role="tabpanel" aria-labelledby="user-tab">
    <form id="form1">
        @csrf
        <input type="hidden" name="id" value="{{$form?->id}}">
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Butir-butir Pengambilan *Benih Kerang / Kerang Dewasa</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="mb-6">
                    <label for="vessel" class="form-label">Vessel:</label>
                    <select class="form-select select2bs5" id="vessel" name="vessel" autocomplete="off" required height="100%" disabled> 
                        <option value="">{{ __('app.please_select')}}</option> 
                      
                        <option value="{{ $form->vessel->vessel_no }}" selected>                 
                                {{ $form->vessel->vessel_no }}
                        </option>
                        
                    </select>
                    <span id="vessel_error" class="text-danger" role="alert">
                        @error('vessel')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>
                </div>
                
            </div>
            

            <hr>

            <div class="row">
                <div class="col-6">
                    <div class="mb-3">
                        <label for="shell_type" class="form-label">Jenis Kerang Yang Diambil</label>
                        <div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="shell_type" id="benih_kerang_semulajadi" value="benih_kerang_semulajadi" 
                                    {{ old('shell_type', $form?->shell_type) == 'benih_kerang_semulajadi' ? 'checked' : '' }} disabled>
                                <label class="form-check-label" for="benih_kerang_semulajadi">
                                    Benih Kerang Semulajadi
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="shell_type" id="kerang_dewasa_semulajadi" value="kerang_dewasa_semulajadi" 
                                    {{ old('shell_type', $form?->shell_type) == 'kerang_dewasa_semulajadi' ? 'checked' : '' }} disabled>
                                <label class="form-check-label" for="kerang_dewasa_semulajadi">
                                    Kerang Dewasa Semulajadi
                                </label>
                            </div>
                        </div>
                        <span id="shell_type_error" class="text-danger" role="alert">
                            @error('shell_type')
                                    <strong>{{ $message }}</strong>
                            @enderror  
                        </span>
                    </div>
                </div>
                
                <div class="col-6">
                    <div class="mb-3">
                        <label for="peralatan" class="form-label">Jenis Peralatan </label>
                        <div class="input-group">
                            <select name="peralatan" class="form-select select2bs5" id="peralatan" disabled>
                                <option value="">{{ __('app.please_select') }}</option>
                                
                                <option value="{{ $form->sample_area_items_id }}" selected>
                                    {{ $form->item->name}}
                                </option>
                            </select>
                        </div>
                        <span id="peralatan_error" class="text-danger" role="alert">
                            @error('peralatan')
                                    <strong>{{ $message }}</strong>
                            @enderror  
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-6">
                    <label for="lokasi" class="form-label">Lokasi Tapak Kerang</label>
                    <select class="form-select select2bs5" id="lokasi" name="lokasi" autocomplete="off" required height="100%" disabled>
                        <option value="">{{ __('app.please_select')}}</option> 
                       
                        <option value="{{ $form->sample_area_location_id }}" selected>
                            {{ $form->lokasi->name }}
                    </select>
                    <span id="lokasi_error" class="text-danger" role="alert">
                        @error('lokasi')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>
                </div>
                
            </div>
            <div class="col-6">
                <div class="mb-6">
                    <label for="kawasan" class="form-label">Kawasan Pendaratan Kerang</label>
                    <select class="form-select select2bs5" id="kawasan" name="kawasan" autocomplete="off" required height="100%" disabled>
                        <option value="">{{ __('app.please_select')}}</option> 
                        <option value="{{ $form?->hub->name }}" selected>
                                {{ $form?->hub->name }}
                        </option>
                    </select>
                    <span id="kawasan_error" class="text-danger" role="alert">
                        @error('kawasan')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>
                </div>
                
            </div>
        </div>
        <div class="d-flex justify-content-center gap-3 mt-4">
            <button type="button" class="btn btn-info btn-sm" onclick="window.history.back()">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('status-tab')"> 
                    Teruskan <i class="fas fa-arrow-right"></i>                    
            </button>
        </div>
    </form>
</div>