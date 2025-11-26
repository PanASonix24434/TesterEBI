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
                            <tr class="table-primary">
                                <th >Alatan</th>
                                <th>Status</th>
                                <th>Kuantiti</th>
                                <th>Keadaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="table-primary">Lampu Pelayaran (hijau/merah)</td>
                                <td>
                                    <select class="form-select select2bs5" name="lampu_pelayaran[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $inspection?->Voyage?->lampu_pelayaran['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $inspection?->Voyage?->lampu_pelayaran['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="lampu_pelayaran_status_error" class="text-danger" role="alert">
                                        @error('lampu_pelayaran.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="lampu_pelayaran[kuantiti]" min="0" value="{{ $inspection?->Voyage?->lampu_pelayaran['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="lampu_pelayaran_kuantiti_error" class="text-danger" role="alert">
                                        @error('lampu_pelayaran.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="lampu_pelayaran[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $inspection?->Voyage?->lampu_pelayaran['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $inspection?->Voyage?->lampu_pelayaran['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="lampu_pelayaran_keadaan_error" class="text-danger" role="alert">
                                        @error('lampu_pelayaran.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">MTU</td>
                                <td>
                                    <select class="form-select select2bs5" name="mtu[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $inspection?->Voyage?->mtu['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $inspection?->Voyage?->mtu['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="mtu_status_error" class="text-danger" role="alert">
                                        @error('mtu.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="mtu[kuantiti]" min="0" value="{{ $inspection?->Voyage?->mtu['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="mtu_kuantiti_error" class="text-danger" role="alert">
                                        @error('mtu.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="mtu[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $inspection?->Voyage?->mtu['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $inspection?->Voyage?->mtu['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="mtu_keadaan_error" class="text-danger" role="alert">
                                        @error('mtu.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    @if (!$readonly)
                                        <div class="input-group input-group-sm">
                                            <input type="text" id="mtuInput" class="form-control form-control-sm" placeholder="Masukkan no. MMSI MTU">
                                            <button type="button" id="addMtuBtn" class="btn btn-primary btn-sm">+ Tambah</button>
                                        </div>
                                    @endif
                                    <input type="text" id="mtu_no" name="mtu[no]" class="form-control form-control-sm mt-2"  value="{{ $inspection?->Voyage?->mtu['no'] }}"
                                        placeholder="Senarai MTU akan muncul di sini" readonly>
                                    <span id="mtu_no_error" class="text-danger" role="alert">
                                        @error('mtu.no')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">AIS</td>
                                <td>
                                    <select class="form-select select2bs5" name="ais[status]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $inspection?->Voyage?->ais['status'] == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $inspection?->Voyage?->ais['status'] == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="ais_status_error" class="text-danger" role="alert">
                                        @error('ais.status')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="ais[kuantiti]" min="0" value="{{ $inspection?->Voyage?->ais['kuantiti'] }}" @if(!empty($readonly)) disabled @endif>
                                    <span id="ais_kuantiti_error" class="text-danger" role="alert">
                                        @error('ais.kuantiti')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select select2bs5" name="ais[keadaan]" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Baik" {{ $inspection?->Voyage?->ais['keadaan'] == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Rosak" {{ $inspection?->Voyage?->ais['keadaan'] == 'Rosak' ? 'selected' : '' }}>Rosak</option>
                                    </select>
                                    <span id="ais_keadaan_error" class="text-danger" role="alert">
                                        @error('ais.keadaan')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4"  >
                                    @if (!$readonly)
                                        <div class="input-group input-group-sm">
                                            <input type="text" id="aisInput" class="form-control form-control-sm"  placeholder="Masukkan no. MMSI AIS">
                                            <button type="button" id="addAisBtn" class="btn btn-primary btn-sm">+ Tambah</button>
                                        </div>
                                    @endif
                                    <input type="text" id="ais_no" name="ais[no]" class="form-control form-control-sm mt-2"  value="{{ $inspection?->Voyage?->ais['no'] }}"
                                        placeholder="Senarai AIS akan muncul di sini" readonly>
                                    <span id="ais_no_error" class="text-danger" role="alert">
                                        @error('ais.no')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="table-primary">GPS</td>
                                <td colspan="3">
                                    <select class="form-select select2bs5" name="gps" @if(!empty($readonly)) disabled @endif>
                                        <option value="">Sila Pilih</option>
                                        <option value="Ada" {{ $inspection?->Voyage?->gps == 'Ada' ? 'selected' : '' }}>Ada</option>
                                        <option value="Tiada" {{ $inspection?->Voyage?->gps == 'Tiada' ? 'selected' : '' }}>Tiada</option>
                                    </select>
                                    <span id="gps_error" class="text-danger" role="alert">
                                        @error('gps')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-primary">Gambar MTU/AIS</td>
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
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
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
                                <td class="table-primary">Gambar Lampu Pelayaran</td>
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
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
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
                                <td class="table-primary">Gambar QR Code</td>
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
                                        <small class="text-muted d-block">Format dibenarkan: JPG, PNG. Maksimum 10MB.</small>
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
            <button type="button" class="btn btn-info btn-sm" onclick="nextTab('{{$prevtab}}')">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')"> 
                    Teruskan <i class="fas fa-arrow-right"></i>                    
            </button>
            
        </div>
        @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // AIS add
        $('#addAisBtn').click(function() {
            let newAis = $('#aisInput').val().trim();
            let current = $('#ais_no').val().trim();

            if (newAis !== '') {
                if (current === '') {
                    $('#ais_no').val(newAis);
                } else {
                    $('#ais_no').val(current + ',' + newAis);
                }
                $('#aisInput').val('');
            }
        });

        $('#aisInput').keypress(function(e) {
            if (e.which === 13) {
                $('#addAisBtn').click();
                return false;
            }
        });

        // MTU add
        $('#addMtuBtn').click(function() {
            let newMtu = $('#mtuInput').val().trim();
            let current = $('#mtu_no').val().trim();

            if (newMtu !== '') {
                if (current === '') {
                    $('#mtu_no').val(newMtu);
                } else {
                    $('#mtu_no').val(current + ',' + newMtu);
                }
                $('#mtuInput').val('');
            }
        });

        $('#mtuInput').keypress(function(e) {
            if (e.which === 13) {
                $('#addMtuBtn').click();
                return false;
            }
        });
    });
</script>