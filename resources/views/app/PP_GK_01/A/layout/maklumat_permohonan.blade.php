<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="maklumat_permohonan" role="tabpanel" aria-labelledby="maklumat_permohonan-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Alasan  Permohonan </label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>
    
    <form id="form_lainlain" action="POST">
        <input type="hidden" name="form_type" value="form_maklumat_permohonan">

        <div class="row">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Alasan Permohonan</th>
                        <th>Sila Pilih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reasons as $reason)
                        <tr>
                            <td>{{ $reason->name }}</td>
                            <td>
                                <input type="radio" name="reason" value="{{ $reason->code }}"
                                    {{ ($form?->reason ?? '') == $reason->code ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td>Lain-lain</td>
                        <td>
                            <input type="radio" name="reason" value="lain" {{ ($form?->reason ?? '') == 'lain' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                            <textarea id="reason_other" name="reason_other" rows="2" class="form-control" style="display:none;" placeholder="Sila nyatakan" @if(!empty($readonly)) disabled @endif>{{ $form?->reason_other }}</textarea>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Maklumat  Permohonan </label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
        </div>

        <div class="row">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <td style="width: 70%">Jenis Vesel</td>
                        <td>
                            <select class="form-select select2bs5" name="vessel_type" 
                                id="vessel_type" 
                                onchange="toggleFormVessel(this)" 
                                @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                @foreach($vessel_type as $vt)
                                    <option value="{{ $vt->id }}" 
                                        data-info="{{$vt->code}}"
                                        {{  $form?->vessel_type  == $vt->id ? 'selected' : '' }} >
                                        {{ $vt->name }}
                                    </option>
                                @endforeach
                            </select>
                            <span id="vessel_type_error" class="text-danger" role="alert">
                                @error('vessel_type')
                                    <strong>{{ $message }}</strong>
                                @enderror
                            </span>
                            <input type="hidden" name="vessel_type_info" id="vessel_type_info">
                        </td>
                    </tr>
                    <tr>
                        <td>Jenis Kulit</td>
                        <td>
                            <select class="form-select select2bs5" name="hull_type" @if(!empty($readonly)) disabled @endif>
                                <option value="">Sila Pilih</option>
                                @foreach($skin_type as $ht)
                                    <option value="{{ $ht->id }}" {{  $form?->hull_type  == $ht->id ? 'selected' : '' }}>
                                        {{ $ht->name }}
                                    </option>
                                @endforeach
                            </select>
                            <span id="hull_type_error" class="text-danger" role="alert">
                                @error('hull_type')
                                    <strong>{{ $message }}</strong>
                                @enderror
                            </span>
                        </td>
                    </tr>      
                </tbody>
            </table>
        </div>
        <div class="row">
            <div class="col-12 mt-2">
                <label class="form-label"></label>
                <div class="d-flex align-items-center mb-3">
                    <label for="has_grant" class="form-label me-3 mb-0">Adakah Ada Geran ? </label>
                    <div class="form-check me-3">
                        <input class="form-check-input" type="radio" name="has_grant" id="has_grant_ya" value="1" onchange="toggleForm(this.id)"
                            {{  ($form?->has_grant ) == '1' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                        <label class="form-check-label" for="has_grant_ya">Ya</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="has_grant" id="has_grant_tidak" value="0" onchange="toggleForm(this.id)"
                            {{  $form?->has_grant  == '0' ? 'checked' : '' }}  @if(!empty($readonly)) disabled @endif>
                        <label class="form-check-label" for="has_grant_tidak">Tidak</label>
                    </div>
                </div>
                <span id="has_grant_error" class="text-danger" role="alert">
                    @error('has_grant')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>   
            </div>
            <div class="col-12" id="div_has_grant_ya" style="display: none">
                <div class="mb-3">
                    <label for="grant_serial_number" class="form-label">No Siri Geran : </label> <span class="text-danger">*</span>
                    <input class="form-control" name="grant_serial_number" value="{{$form?->grant_serial_number }}" @if(!empty($readonly)) disabled @endif >
                    <span id="grant_serial_number_error" class="text-danger" role="alert">
                        @error('grant_serial_number')
                                <strong>{{ $message }}</strong>
                        @enderror  
                    </span>
                </div>
            </div>
            <div class="col-12" id="div_has_grant_tidak"  style="display: none">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td style="width: 50%">Cara Pelupusan Kulit Asal <br> (Sila isi Jika Tiada Geran)</td>
                            <td>
                                <div>
                                    <select class="form-select select2bs5" name="grant_disposal_hull" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        @foreach($vessel_type as $vt)
                                            <option value="{{ $vt->id }}" {{  $form?->grant_disposal_hull  == $vt->id ? 'selected' : '' }}>
                                                {{ $vt->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span id="grant_disposal_hull_error" class="text-danger" role="alert">
                                        @error('grant_disposal_hull')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <label for="grant_vessel_number" class="form-label">No Vesel : </label> <span class="text-danger">*</span>
                                    <input class="form-control" name="grant_vessel_number" value="{{$form?->grant_vessel_number }}" @if(!empty($readonly)) disabled @endif >
                                    <span id="grant_vessel_number_error" class="text-danger" role="alert">
                                        @error('grant_vessel_number')
                                                <strong>{{ $message }}</strong>
                                        @enderror  
                                    </span>
                                </div>
                            </td>
                        </tr>
                             
                    </tbody>
                </table>
            </div>
            <div id="div_vessel_baru" style="display: none">
                <label for="has_grant" class="form-label me-3 mb-0">Bina Baru </label>

                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td style="width: 50%">Negeri </td>
                            <td>
                                <div>
                                    <select class="form-select select2bs5" name="state_id" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        @foreach($states as $st)
                                            <option value="{{ $st->id }}" {{  $form?->state_id  == $st->id ? 'selected' : '' }}>
                                                {{ $st->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span id="state_id_error" class="text-danger" role="alert">
                                        @error('state_id')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%">Senarai Limbungan </td>
                            <td>
                                <div>
                                    <select class="form-select select2bs5" name="shipyard_id" id="shipyard_id" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        @foreach($nama_limbungan as $nl)
                                            <option value="{{ $nl->id }}" {{  $form?->shipyard_id  == $nl->id ? 'selected' : '' }}>
                                                {{ $nl->name }}
                                            </option>
                                        @endforeach
                                        <option value="lain-lain" {{  $form?->shipyard_id  == 'lain-lain' ? 'selected' : '' }}>
                                            Lain-Lain
                                        </option>
                                    </select>
                                    <span id="shipyard_id_error" class="text-danger" role="alert">
                                        @error('shipyard_id')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </div>
                                <div id="lainLainNameInput" style="display: none;" class="mt-2">
                                    <input type="text" class="form-control" name="shipyard_other_name" placeholder="Sila nyatakan nama limbungan" value="{{ $form?->shipyard_other_name}}" @if(!empty($readonly)) disabled @endif>
                                    <span id="shipyard_other_name_error" class="text-danger" role="alert">
                                        @error('shipyard_other_name')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </div> 
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%">Kos Pembinaan </td>
                            <td>
                                <div>
                                    <input class="form-control" name="build_cost" value="{{$form?->build_cost }}" @if(!empty($readonly)) disabled @endif >
                                    <span id="build_cost_error" class="text-danger" role="alert">
                                        @error('build_cost')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div id="div_vessel_terpakai" style="display: none">
                <label for="has_grant" class="form-label me-3 mb-0">Terpakai </label>

                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td style="width: 50%">No. Pendaftaran Vesel </td>
                            <td>
                                <div>
                                    <input class="form-control" name="vessel_reg_no" value="{{$form?->vessel_reg_no }}" @if(!empty($readonly)) disabled @endif >
                                    <span id="vessel_reg_no_error" class="text-danger" role="alert">
                                        @error('vessel_reg_no')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
    </form>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('{{$prevtab}}')">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
        
    </div>
</div>
@push('scripts')
<script>

    function toggleForm(id) {
        
        if (id === "has_grant_ya") {
            document.getElementById("div_has_grant_ya").style.display = "block";
            document.getElementById("div_has_grant_tidak").style.display = "none";

        } else if (id === "has_grant_tidak") {
            document.getElementById("div_has_grant_tidak").style.display = "block";
            document.getElementById("div_has_grant_ya").style.display = "none";
        }
    
    }

    function toggleFormVessel(id) {
        let opt = id.options[id.selectedIndex];
        let custom = opt.dataset.info;

        if(custom === "Terpakai"){
            document.getElementById("div_vessel_terpakai").style.display = "block";
            document.getElementById("div_vessel_baru").style.display = "none";
        }
        else if(custom === "Baru"){
            document.getElementById("div_vessel_baru").style.display = "block";
            document.getElementById("div_vessel_terpakai").style.display = "none";
        }
            
        document.getElementById('vessel_type_info').value = custom;
    
    }

    window.addEventListener("DOMContentLoaded", function () {
        const checked = document.querySelector('input[name="has_grant"]:checked');
        if (checked) {
            toggleForm(checked.id);
        }

        let select = document.querySelector("select[name='vessel_type']");
        if (select) {
            toggleFormVessel(select); 
        }
        
        const lainNameInput = document.getElementById('lainLainNameInput');

        function toggleLainInput(value) {
            lainNameInput.style.display = (value === 'lain-lain') ? 'block' : 'none';
        }

        $('#shipyard_id').on('change', function () {
            toggleLainInput(this.value);
        });

        toggleLainInput(document.getElementById('shipyard_id').value);
        toggleFormVessel(document.getElementById('vessel_type')); 

       
        const radios = document.querySelectorAll('input[name="reason"]');
        const textArea = document.getElementById('reason_other');
            
        if (!radios.length) {
            console.log('No radios found for name=reason');
            return;
        }
        if (!textArea) {
            console.log('No textarea found with id=reason_other');
            return;
        }

        function updateTextarea() {
            const selected = document.querySelector('input[name="reason"]:checked');
            console.log(selected);
            if (selected && selected.value === 'lain') {
                textArea.style.display = 'block';
            } else {
                textArea.style.display = 'none';
            }
        }

        radios.forEach(radio => {
            radio.addEventListener('change', updateTextarea);
        });

        updateTextarea();

    });
    
</script>

@endpush