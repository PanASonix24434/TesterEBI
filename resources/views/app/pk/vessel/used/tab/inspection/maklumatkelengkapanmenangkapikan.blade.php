<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="inspection-kelengkapan" role="tabpanel" aria-labelledby="inspection-kelengkapan-tab">
    

    <form id="maklumat_kelengkapan" action="POST">
        <input type="hidden" name="form_type" value="maklumat_kelengkapan">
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
                            <tr>
                                <th>Alatan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Echo Sounder</td>
                                <td>
                                    <select class="form-select select2bs5" name="echo_sounder" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->echo_sounder == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->echo_sounder == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="echo_sounder_error" class="text-danger" role="alert">
                                        @error('echo_sounder')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>Sonar</td>
                                <td>
                                    <select class="form-select select2bs5" name="sonar" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->sonar == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->sonar == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="sonar_error" class="text-danger" role="alert">
                                        @error('sonar')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>Radio Wireless</td>
                                <td>
                                    <select class="form-select select2bs5" name="radio_wireless" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->radio_wireless == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->radio_wireless == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="radio_wireless_error" class="text-danger" role="alert">
                                        @error('radio_wireless')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>Net Hauler</td>
                                <td>
                                    <select class="form-select select2bs5" name="net_hauler" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->net_hauler == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->net_hauler == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="net_hauler_error" class="text-danger" role="alert">
                                        @error('net_hauler')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>Power block</td>
                                <td>
                                    <select class="form-select select2bs5" name="power_block" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->power_block == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->power_block == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="power_block_error" class="text-danger" role="alert">
                                        @error('power_block')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>Petak Ikan</td>
                                <td>
                                    <select class="form-select select2bs5" name="petak_ikan" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->petak_ikan == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->petak_ikan == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="petak_ikan_error" class="text-danger" role="alert">
                                        @error('petak_ikan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>RSW</td>
                                <td>
                                    <select class="form-select select2bs5" name="rsw" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionItem?->rsw == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionItem?->rsw == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="rsw_error" class="text-danger" role="alert">
                                        @error('rsw')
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
    @if(!$readonly)
        <div class="d-flex justify-content-center gap-3 mt-4">
            <button type="button" class="btn btn-info btn-sm" onclick="nextTab('inspection-keselamatan-tab')">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('inspection-butiran-tab')"> 
                    Teruskan <i class="fas fa-arrow-right"></i>                    
            </button>
            
        </div>
    @endif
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

