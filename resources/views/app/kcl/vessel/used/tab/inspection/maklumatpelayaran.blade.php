<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="inspection-pelayaran" role="tabpanel" aria-labelledby="inspection-pelayaran-tab">
    

    <form id="maklumat_pelayaran" action="POST">
        <input type="hidden" name="form_type" value="maklumat_pelayaran">
        <div class="row">

            <div class="row">
                <div class="col-12 mb-2">
                    <label class="form-label text-primary">Pelayaran</label>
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
                                <th>Kuantiti</th>
                                <th>Keadaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Lampu Pelayaran (hijau/merah)</td>
                                <td>
                                    <select class="form-select select2bs5" name="lampu_pelayaran[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionVoyage?->lampu_pelayaran['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionVoyage?->lampu_pelayaran['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="lampu_pelayaran_status_error" class="text-danger" role="alert">
                                        @error('lampu_pelayaran.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="lampu_pelayaran[kuantiti]" min="0" value="{{ $form?->InspectionVoyage?->lampu_pelayaran['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="lampu_pelayaran_kuantiti_error" class="text-danger" role="alert">
                                        @error('lampu_pelayaran.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="lampu_pelayaran[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $form?->InspectionVoyage?->lampu_pelayaran['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $form?->InspectionVoyage?->lampu_pelayaran['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="lampu_pelayaran_keadaan_error" class="text-danger" role="alert">
                                        @error('lampu_pelayaran.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>MTU</td>
                                <td>
                                    <select class="form-select select2bs5" name="mtu[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionVoyage?->mtu['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionVoyage?->mtu['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="mtu_status_error" class="text-danger" role="alert">
                                        @error('mtu.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="mtu[kuantiti]" min="0" value="{{ $form?->InspectionVoyage?->mtu['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="mtu_kuantiti_error" class="text-danger" role="alert">
                                        @error('mtu.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="mtu[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $form?->InspectionVoyage?->mtu['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $form?->InspectionVoyage?->mtu['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="mtu_keadaan_error" class="text-danger" role="alert">
                                        @error('mtu.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>AIS</td>
                                <td>
                                    <select class="form-select select2bs5" name="ais[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionVoyage?->ais['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionVoyage?->ais['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="ais_status_error" class="text-danger" role="alert">
                                        @error('ais.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="ais[kuantiti]" min="0" value="{{ $form?->InspectionVoyage?->ais['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ais_kuantiti_error" class="text-danger" role="alert">
                                        @error('ais.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="ais[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $form?->InspectionVoyage?->ais['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $form?->InspectionVoyage?->ais['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="ais_keadaan_error" class="text-danger" role="alert">
                                        @error('ais.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>GPS</td>
                                <td colspan="3">
                                    <select class="form-select select2bs5" name="gps" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $form?->InspectionVoyage?->gps == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $form?->InspectionVoyage?->gps == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="gps_error" class="text-danger" role="alert">
                                        @error('gps')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>Gambar MTU/AIS</td>
                                <td colspan="3">
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_mtu','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_mtu']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_mtu" class="file-label">Pilih Fail</label>
                                        <span id="gambar_mtu_text" class="file-text">Tiada Fail Dipilih</span>
                                        <input type="file" id="gambar_mtu" name="gambar_mtu" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_mtu_error" class="text-danger" role="alert">
                                            @error('gambar_mtu')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td>Gambar Lampu Pelayaran</td>
                                <td colspan="3">
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_lampu_pelayaran','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_lampu_pelayaran']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_lampu_pelayaran" class="file-label">Pilih Fail</label>
                                        <span id="gambar_lampu_pelayaran_text" class="file-text">Tiada Fail Dipilih</span>
                                        <input type="file" id="gambar_lampu_pelayaran" name="gambar_lampu_pelayaran" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_lampu_pelayaran_error" class="text-danger" role="alert">
                                            @error('gambar_lampu_pelayaran')
                                                <strong>{{ $message }}</strong>
                                            @enderror
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td>Gambar QR Code</td>
                                <td colspan="3">
                                    @if ($readonly)
                                        <a href="{{ route($prefix_route.'license-file', ['id' => $form?->id,'type'=>'gambar_qr_code','download'=>'1'])  }}" 
                                        class="btn btn-primary btn-sm">
                                            <i class="fas fa-download"></i> Muat Turun
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#licenseModal"
                                            onclick="viewLicense('{{ route($prefix_route.'file', ['id' => $form?->id , 'type'=>'gambar_qr_code']) }}',this)">
                                            <i class="fas fa-search"></i> Lihat
                                        </button>
                                    @else
                                        <label for="gambar_qr_code" class="file-label">Pilih Fail</label>
                                        <span id="gambar_qr_code_text" class="file-text">Tiada Fail Dipilih</span>
                                        <input type="file" id="gambar_qr_code" name="gambar_qr_code" accept="image/*" onchange="showFileName(this)">
                                        <span id="gambar_qr_code_error" class="text-danger" role="alert">
                                            @error('gambar_qr_code')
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
            <button type="button" class="btn btn-info btn-sm" onclick="nextTab('inspection-enjin-tab')">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('inspection-keselamatan-tab')"> 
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

