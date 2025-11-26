<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="maklumat" role="tabpanel" aria-labelledby="maklumat-tab">
    <div class="row">
        <div class="col-12 mb-2">
            <label class="form-label text-primary">Butiran Projek & Vesel</label>
            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
        </div>
    </div>

    <form id="maklumat_pemohon" action="POST">
        <input type="hidden" name="form_type" value="maklumat_pemohon">
        <div class="row">
            <div class="row">
                <div class="col-6">
                    <label for="reg_no" class="form-label me-3">No Pendaftaran Vesel Induk:</label>
                    <input type="text" class="form-control" name="reg_no" id="reg_no" value="{{$vessel->vessel_no}}" disabled >
                    <span id="reg_no_error" class="text-danger" role="alert">
                        @error('reg_no')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <label for="estimate_cost" class="form-label me-3 mt-4">Anggaran Jumlah Kos Projek Yang Dicadangkan (RM):</label>
                    <input type="number" class="form-control" name="estimate_cost" id="estimate_cost" step="0.01" min="0" value="{{$form?->information?->estimate_cost }}" @if(!empty($readonly)) disabled @endif>
                    <span id="estimate_cost_error" class="text-danger" role="alert">
                        @error('estimate_cost')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>
                </div>
            </div>
            <div class="col-12">
                <div class="mb-6">
                    <div class="mb-3">
                        <div class="mt-4">
                            <label class="form-label">Punca Kewangan Untuk Membiayai Projek:</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="financial_source" id="source_pinjaman" value="Pinjaman"
                                {{  $form?->information?->financial_source  == 'Pinjaman' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                            <label class="form-check-label" for="source_pinjaman">Pinjaman</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="financial_source" id="source_sendiri" value="Sendiri"
                                {{ $form?->information?->financial_source  == 'Sendiri' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                            <label class="form-check-label" for="source_sendiri">Sendiri</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="financial_source" id="source_pinjaman_sendiri" value="Pinjaman & Sendiri"
                                {{  $form?->information?->financial_source == 'Pinjaman & Sendiri' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
                            <label class="form-check-label" for="source_pinjaman_sendiri">Pinjaman & Sendiri</label>
                        </div>
                         <span id="financial_source_error" class="text-danger" role="alert">
                            @error('financial_source')
                                <strong>{{ $message }}</strong>
                            @enderror
                        </span>
                    </div>
                </div>    
            </div>
            
        </div>
        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Butiran Projek & Vesel</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>
            <div class="col-12 mt-2">
                <label class="form-label">Nama Limbungan :</label>
                <select class="form-select select2bs5" name="shipyard_name" id="shipyard_name" @if(!empty($readonly)) disabled @endif>
                    <option value="">-- Sila Pilih Nama Limbungan --</option>
                    @foreach($nama_limbungan as $nl)
                        <option value="{{ $nl->id }}" {{ ($form?->information?->shipyard_name ?? '') == $nl->id ? 'selected' : '' }}>
                            {{ $nl->name }}
                        </option>
                    @endforeach
                    <option value="lain-lain" {{ old('shipyard_name', $form?->information?->shipyard_name ?? '') == 'lain-lain' ? 'selected' : '' }}>
                        Lain-Lain
                    </option>
                </select>
                <span id="shipyard_name_error" class="text-danger" role="alert">
                    @error('shipyard_name')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
                <div id="lainLainNameInput" style="display: none;" class="mt-2">
                    <input type="text" class="form-control" name="shipyard_other_name" placeholder="Sila nyatakan nama limbungan" value="{{ $form?->information?->shipyard_other_name}}" @if(!empty($readonly)) disabled @endif>
                    <span id="shipyard_other_name_error" class="text-danger" role="alert">
                        @error('shipyard_other_name')
                            <strong>{{ $message }}</strong>
                        @enderror
                    </span>
                </div>     
            </div>
            <div class="col-6 mt-2">
                
                <label class="form-label">Negeri Limbungan :</label>
                <select class="form-select select2bs5" name="shipyard_state_id" id="shipyard_state_id" @if(!empty($readonly)) disabled @endif>
                    <option value="">-- Sila Pilih Negeri --</option>
                    @foreach($states as $state)
                        <option value="{{ $state->id }}" {{ old('shipyard_state_id', $form?->information?->shipyard_state_id ?? '') == $state->id ? 'selected' : '' }}>
                            {{ $state->name }}
                        </option>
                    @endforeach
                </select>
                
                <span id="shipyard_state_id_error" class="text-danger" role="alert">
                    @error('shipyard_state_id')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </div>
            
            <div class="col-6 mt-2">
                <label class="form-label">Daerah :</label>
                <select class="form-select select2bs5" name="shipyard_district_id" id="shipyard_district_id" @if(!empty($readonly)) disabled @endif>
                    <option value="">-- Sila Pilih Daerah --</option>
                    @foreach($district as $d)
                        <option value="{{ $d->id }}" {{ old('shipyard_district_id', $form?->information?->shipyard_district_id ?? '') == $d->id ? 'selected' : '' }}>
                            {{ $d->name }}
                        </option>
                    @endforeach
                </select>
                <span id="shipyard_district_id_error" class="text-danger" role="alert">
                    @error('shipyard_district_id')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </div>
            <div class="col-6 mt-2">
                <label class="form-label">Alamat Limbungan :</label>
                <textarea class="form-control" name="shipyard_address" id="shipyard_address" rows="3" @if(!empty($readonly)) disabled @endif>{{ old('shipyard_address', $form?->information?->shipyard_address ?? '') }}</textarea>
                
                <span id="shipyard_address_error" class="text-danger" role="alert">
                    @error('shipyard_address')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </div>
            <div class="col-6 mt-2">
                <label class="form-label">Poskod :</label>
                <input type="text" class="form-control" name="shipyard_postcode" placeholder="" value="{{ $form?->information?->shipyard_postcode}}" @if(!empty($readonly)) disabled @endif>

                <span id="shipyard_postcode_error" class="text-danger" role="alert">
                    @error('shipyard_postcode')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </div>
        </div>

        <div class="row">
            <div class="col-12 mb-2">
                <label class="form-label text-primary">Butir-butir Vesel Dipohon</label>
                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
            </div>

            
            <div class="col-12 mt-2">
                <label class="form-label">Jenis Kulit :</label>
                <select class="form-select select2bs5" name="skin_type" id="skin_type" @if(!empty($readonly)) disabled @endif>
                    <option value="">-- Sila Pilih Jenis Kulit --</option>
                    @foreach($skin_type as $sk)
                        <option value="{{ $sk->id }}" {{ old('skin_type', $form?->information?->skin_type ?? '') == $sk->id ? 'selected' : '' }}>
                            {{ $sk->name }}
                        </option>
                    @endforeach
                </select>
                <span id="skin_type_error" class="text-danger" role="alert">
                    @error('skin_type')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </div>
            <div class="row">
                <div class="col-6">
                    <label class="form-label">Ukuran Vesel :</label>

                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td>Panjang (m)</td>
                                <td>
                                    <input type="number" step="0.01" min="0" class="form-control" name="panjang" id="panjang" value="{{  $form?->information?->panjang  }}" oninput="calculateMuatan()" @if(!empty($readonly)) disabled @endif>
                                    <span id="panjang_error" class="text-danger" role="alert">
                                        @error('panjang')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                    
                                </td>
                            </tr>
                            <tr>
                                <td>Lebar (m)</td>
                                <td>
                                    <input type="number" step="0.01" min="0" class="form-control" name="lebar" id="lebar" value="{{  $form?->information?->lebar  }}" oninput="calculateMuatan()" @if(!empty($readonly)) disabled @endif>
                                    <span id="lebar_error" class="text-danger" role="alert">
                                        @error('lebar')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Dalam (m)</td>
                                <td>
                                    <input type="number" step="0.01" min="0" class="form-control" name="dalam" id="dalam" value="{{ $form?->information?->dalam }}" oninput="calculateMuatan()" @if(!empty($readonly)) disabled @endif>
                                    <span id="dalam_error" class="text-danger" role="alert">
                                        @error('dalam')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Muatan (GRT)</td>
                                <td>
                                    <input type="number" step="0.01" min="0" class="form-control" name="muatan" id="muatan" value="{{$form?->information?->muatan }}" readonly>
                                    <span id="muatan_error" class="text-danger" role="alert">
                                        @error('muatan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-6">
                    <label class="form-label">Maklumat Enjin :</label>

                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td>Jenama Enjin</td>
                                <td>
                                    <select class="form-select select2bs5" name="jenama_enjin_id" id="jenama_enjin_id" @if(!empty($readonly)) disabled @endif>
                                        <option value="">-- Sila Pilih Jenama Enjin --</option>
                                        @foreach($engine_brand as $brand)
                                            <option value="{{ $brand->id }}" {{ old('jenama_enjin_id', $form?->information?->jenama_enjin_id ) == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span id="jenama_enjin_id_error" class="text-danger" role="alert">
                                        @error('jenama_enjin_id')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>Jenis Enjin</td>
                                <td>
                                    <select class="form-select select2bs5" name="jenis_enjin_id" id="jenis_enjin_id" @if(!empty($readonly)) disabled @endif>
                                        <option value="">-- Sila Pilih Jenis Enjin --</option>
                                        @foreach($engine_type as $type)
                                            <option value="{{ $type->id }}" {{ old('jenis_enjin_id', $form?->information?->jenis_enjin_id) == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span id="jenis_enjin_id_error" class="text-danger" role="alert">
                                        @error('jenis_enjin_id')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>Model Enjin</td>
                                <td>
                                    <input type="text" class="form-control" name="model_enjin" id="model_enjin" value="{{ old('model_enjin', $form?->information?->model_enjin ) }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="model_enjin_error" class="text-danger" role="alert">
                                        @error('model_enjin')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>Kuasa Kuda (KK)</td>
                                <td>
                                    <input type="text" class="form-control" name="kuasa_kuda" id="kuasa_kuda" value="{{ old('kuasa_kuda', $form?->information?->kuasa_kuda ) }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="kuasa_kuda_error" class="text-danger" role="alert">
                                        @error('kuasa_kuda')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>No. Enjin</td>
                                <td>
                                    <input type="text" class="form-control" name="no_enjin" id="no_enjin" value="{{ old('no_enjin', $form?->information?->no_enjin ) }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="no_enjin_error" class="text-danger" role="alert">
                                        @error('no_enjin')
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
    </form>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('user-tab')">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('dokumen-tab')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
        
    </div>
</div>
<script>
    function toggleForm(selectedId) {
        document.getElementById('individu_form').style.display = 'none';
        document.getElementById('syarikat_form').style.display = 'none';

        if (selectedId === 'type_individu') {
            document.getElementById('individu_form').style.display = 'flex';
        } else if (selectedId === 'type_syarikat') {
            document.getElementById('syarikat_form').style.display = 'flex';
        }
    }

    function calculateMuatan() {
        let panjang = parseFloat(document.getElementById("panjang").value) || 0;
        let lebar   = parseFloat(document.getElementById("lebar").value) || 0;
        let dalam   = parseFloat(document.getElementById("dalam").value) || 0;

        document.getElementById("panjang").value = panjang.toFixed(2);
        document.getElementById("lebar").value   = lebar.toFixed(2);
        document.getElementById("dalam").value   = dalam.toFixed(2);

        let muatan = (panjang * lebar * dalam * 0.8) / 2.83;

        document.getElementById("muatan").value = muatan.toFixed(2);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const lainNameInput = document.getElementById('lainLainNameInput');

        function toggleLainInput(value) {
            
            lainNameInput.style.display = (value === 'lain-lain') ? 'block' : 'none';
        }

        $('#shipyard_name').on('change', function () {
            toggleLainInput(this.value);
            let value = this.value;
            if(this.value !== 'lain-lain'){
                $.ajax({
                    url: "{{ route($prefix_route.'limbungan', ['id' => ':id']) }}".replace(':id', value),
                    type: "GET",
                    success: function (response) {
                        $("#shipyard_state_id")
                            .val(response.state_id)
                            .trigger("change"); 

                        $("#shipyard_district_id")
                            .val(response.district_id)
                            .trigger("change");

                        $("#shipyard_address").val(response.address);

                        $("input[name='shipyard_postcode']").val(response.postcode);
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ralat',
                            text: 'Gagal memuat data. Cuba lagi.'
                        });
                    }
                });
            }
            else{
                $("#shipyard_state_id")
                            .val('')
                            .trigger("change"); 

                $("#shipyard_district_id")
                    .val('')
                    .trigger("change");

                $("#shipyard_address").val('');

                $("input[name='shipyard_postcode']").val('');
            }
        });

        toggleLainInput(document.getElementById('shipyard_name').value);
    });
</script>

